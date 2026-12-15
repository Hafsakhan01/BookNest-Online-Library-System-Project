
<?php
session_start();
include "config.php";

/* =========================================
   ADMIN ACCESS CHECK
========================================= */

if (
    !isset($_SESSION["user_id"]) ||
    !isset($_SESSION["user_role"]) ||
    $_SESSION["user_role"] !== "admin"
) {
    if (isset($_GET["action"])) {
        header("Content-Type: application/json");
        echo json_encode([
            "success" => false,
            "message" => "Admin access required."
        ]);
        exit;
    }

    header("Location: login.php");
    exit;
}

/* =========================================
   API RESPONSE
========================================= */

function bookResponse($success, $message, $data = []) {
    header("Content-Type: application/json");
    echo json_encode([
        "success" => $success,
        "message" => $message,
        "data" => $data
    ]);
    exit;
}

/* =========================================
   DATABASE API
========================================= */

if (isset($_GET["action"])) {

    $action = $_GET["action"];

    /* ---------- LOAD BOOKS AND STATISTICS ---------- */

    if ($action === "list") {

        $booksQuery = "
            SELECT
                b.id,
                b.category_id,
                b.title,
                b.author,
                b.isbn,
                b.description,
                b.cover_image,
                b.total_copies,
                b.available_copies,
                c.name AS category_name
            FROM books b
            LEFT JOIN categories c ON b.category_id = c.id
            ORDER BY b.id DESC
        ";

        $booksResult = mysqli_query($conn, $booksQuery);

        if (!$booksResult) {
            bookResponse(false, "Unable to load books.");
        }

        $books = [];

        while ($row = mysqli_fetch_assoc($booksResult)) {
            $books[] = $row;
        }

        $statsQuery = "
            SELECT
                COUNT(*) AS total_books,
                COALESCE(SUM(available_copies), 0) AS available_copies,
                COALESCE(SUM(CASE WHEN available_copies = 0 THEN 1 ELSE 0 END), 0) AS unavailable_books
            FROM books
        ";

        $statsResult = mysqli_query($conn, $statsQuery);
        $stats = mysqli_fetch_assoc($statsResult);

        $categoryResult = mysqli_query(
            $conn,
            "SELECT COUNT(*) AS total_categories FROM categories"
        );

        $categoryStats = mysqli_fetch_assoc($categoryResult);

        bookResponse(true, "Books loaded successfully.", [
            "books" => $books,
            "stats" => [
                "total_books" => (int)$stats["total_books"],
                "available_copies" => (int)$stats["available_copies"],
                "total_categories" => (int)$categoryStats["total_categories"],
                "unavailable_books" => (int)$stats["unavailable_books"]
            ]
        ]);
    }


    /* ---------- LOAD CATEGORIES ---------- */

    if ($action === "categories") {

        $result = mysqli_query(
            $conn,
            "SELECT id, name FROM categories ORDER BY name ASC"
        );

        if (!$result) {
            bookResponse(false, "Unable to load categories.");
        }

        $categories = [];

        while ($row = mysqli_fetch_assoc($result)) {
            $categories[] = $row;
        }

        bookResponse(true, "Categories loaded successfully.", [
            "categories" => $categories
        ]);
    }


    /* ---------- ADD OR UPDATE BOOK ---------- */

    if ($action === "save" && $_SERVER["REQUEST_METHOD"] === "POST") {

        $input = json_decode(file_get_contents("php://input"), true);

        if (!is_array($input)) {
            bookResponse(false, "Invalid form data.");
        }

        $id = (int)($input["id"] ?? 0);
        $title = trim($input["title"] ?? "");
        $author = trim($input["author"] ?? "");
        $category_id = (int)($input["category_id"] ?? 0);
        $isbn = trim($input["isbn"] ?? "");
        $description = trim($input["description"] ?? "");
        $total_copies = (int)($input["total_copies"] ?? 0);

        if (
            $title === "" ||
            $author === "" ||
            $category_id <= 0 ||
            $total_copies < 1
        ) {
            bookResponse(false, "Please fill all required fields correctly.");
        }

        /* Check category exists */

        $categoryCheck = mysqli_prepare(
            $conn,
            "SELECT id FROM categories WHERE id = ?"
        );

        mysqli_stmt_bind_param($categoryCheck, "i", $category_id);
        mysqli_stmt_execute($categoryCheck);

        $categoryResult = mysqli_stmt_get_result($categoryCheck);

        if (mysqli_num_rows($categoryResult) === 0) {
            bookResponse(false, "Please select a valid category.");
        }

        /* Convert empty ISBN to NULL */

        $isbnValue = ($isbn === "") ? null : $isbn;

        if ($id > 0) {

            /* Get existing book copies */

            $oldBookQuery = mysqli_prepare(
                $conn,
                "SELECT total_copies, available_copies FROM books WHERE id = ?"
            );

            mysqli_stmt_bind_param($oldBookQuery, "i", $id);
            mysqli_stmt_execute($oldBookQuery);

            $oldBookResult = mysqli_stmt_get_result($oldBookQuery);
            $oldBook = mysqli_fetch_assoc($oldBookResult);

            if (!$oldBook) {
                bookResponse(false, "Book not found.");
            }

            /* Keep already borrowed copies accounted for */

            $borrowedCopies =
                (int)$oldBook["total_copies"] -
                (int)$oldBook["available_copies"];

            $availableCopies = max(0, $total_copies - $borrowedCopies);

            $stmt = mysqli_prepare(
                $conn,
                "UPDATE books
                 SET category_id = ?,
                     title = ?,
                     author = ?,
                     isbn = ?,
                     description = ?,
                     total_copies = ?,
                     available_copies = ?
                 WHERE id = ?"
            );

            mysqli_stmt_bind_param(
                $stmt,
                "issssiii",
                $category_id,
                $title,
                $author,
                $isbnValue,
                $description,
                $total_copies,
                $availableCopies,
                $id
            );

            if (mysqli_stmt_execute($stmt)) {
                bookResponse(true, "Book updated successfully.");
            }

            bookResponse(false, "Unable to update book.");

        } else {

            $stmt = mysqli_prepare(
                $conn,
                "INSERT INTO books
                (category_id, title, author, isbn, description, total_copies, available_copies)
                VALUES (?, ?, ?, ?, ?, ?, ?)"
            );

            mysqli_stmt_bind_param(
                $stmt,
                "issssii",
                $category_id,
                $title,
                $author,
                $isbnValue,
                $description,
                $total_copies,
                $total_copies
            );

            if (mysqli_stmt_execute($stmt)) {
                bookResponse(true, "New book added successfully.");
            }

            bookResponse(false, "Unable to add book. Check whether the ISBN already exists.");
        }
    }


    /* ---------- DELETE BOOK ---------- */

    if ($action === "delete" && $_SERVER["REQUEST_METHOD"] === "POST") {

        $input = json_decode(file_get_contents("php://input"), true);
        $id = (int)($input["id"] ?? 0);

        if ($id <= 0) {
            bookResponse(false, "Invalid book ID.");
        }

        $stmt = mysqli_prepare(
            $conn,
            "DELETE FROM books WHERE id = ?"
        );

        mysqli_stmt_bind_param($stmt, "i", $id);

        if (mysqli_stmt_execute($stmt)) {

            if (mysqli_stmt_affected_rows($stmt) > 0) {
                bookResponse(true, "Book deleted successfully.");
            }

            bookResponse(false, "Book not found.");
        }

        bookResponse(
            false,
            "This book cannot be deleted because it may be linked to borrowing or reservation records."
        );
    }

    bookResponse(false, "Invalid action.");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Books | BookNest Admin</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <link rel="stylesheet" href="admin-dashboard.css">
</head>

<body class="dashboard-page">

<div class="dashboard-wrapper">

    <!-- SIDEBAR -->
    <aside class="dashboard-sidebar" id="dashboardSidebar">

        <a href="index.php" class="logo dashboard-logo">
            <i class="fa-solid fa-book-open-reader"></i>
            BookNest<span>.</span>
        </a>

        <div class="sidebar-label">ADMIN MENU</div>

        <nav class="dashboard-nav">

            <a href="admin-dashboard.php" class="side-link">
                <i class="fa-solid fa-table-columns"></i>
                <span>Dashboard</span>
            </a>

            <a href="manage-books.php" class="side-link active">
                <i class="fa-solid fa-book"></i>
                <span>Manage Books</span>
            </a>

            <a href="admin-dashboard.php#members" class="side-link">
                <i class="fa-solid fa-users"></i>
                <span>Manage Users</span>
            </a>

            <a href="admin-dashboard.php#requests" class="side-link">
                <i class="fa-solid fa-book-open"></i>
                <span>Borrow Requests</span>
            </a>

            <a href="admin-dashboard.php#categories" class="side-link">
                <i class="fa-solid fa-layer-group"></i>
                <span>Categories</span>
            </a>

            <a href="admin-dashboard.php#reviews" class="side-link">
                <i class="fa-solid fa-star"></i>
                <span>Website Reviews</span>
            </a>

            <a href="admin-dashboard.php#reports" class="side-link">
                <i class="fa-solid fa-chart-pie"></i>
                <span>Reports</span>
            </a>

        </nav>

        <div class="sidebar-bottom">

            <div class="sidebar-help">
                <i class="fa-solid fa-shield-halved"></i>
                <h4>Administrator</h4>
                <p>Manage your library collection easily.</p>
            </div>

            <a href="index.php" class="side-link logout-link">
                <i class="fa-solid fa-house"></i>
                <span>Back to Website</span>
            </a>

        </div>

    </aside>


    <!-- MAIN CONTENT -->
    <main class="dashboard-main">

        <!-- TOPBAR -->
        <header class="dashboard-topbar">

            <div class="dashboard-top-left">

                <button class="sidebar-toggle" id="sidebarToggle" aria-label="Toggle sidebar">
                    <i class="fa-solid fa-bars"></i>
                </button>

                <div>
                    <span class="dashboard-small">BOOKNEST MANAGEMENT</span>
                    <h2>Manage Books</h2>
                </div>

            </div>

            <div class="dashboard-top-right">

                <a href="index.php" class="top-explore">
                    <i class="fa-solid fa-globe"></i>
                    View Website
                </a>

                <div class="user-mini-profile">
                    <div class="user-avatar admin-avatar">A</div>
                    <div>
                        <strong>Administrator</strong>
                        <small>System Admin</small>
                    </div>
                </div>

            </div>

        </header>


        <!-- PAGE CONTENT -->
        <div class="dashboard-content manage-books-content">

            <!-- PAGE INTRO -->
            <section class="manage-books-welcome">

                <div>
                    <span class="section-label">LIBRARY COLLECTION</span>

                    <h1>Manage Your Books</h1>

                    <p>
                        Add new books, update existing records,
                        organize your collection and manage book availability.
                    </p>
                </div>

                <div class="manage-books-icon">
                    <i class="fa-solid fa-book-open"></i>
                </div>

            </section>


            <!-- STATISTICS -->
            <section class="admin-stats">

                <div class="admin-stat-card">
                    <div class="admin-stat-top">
                        <span>Total Books</span>
                        <i class="fa-solid fa-book"></i>
                    </div>

                    <h2 id="totalBooks">0</h2>
                    <small>Books in collection</small>
                </div>


                <div class="admin-stat-card">
                    <div class="admin-stat-top">
                        <span>Available Copies</span>
                        <i class="fa-solid fa-book-open"></i>
                    </div>

                    <h2 id="availableBooks">0</h2>
                    <small>Ready for borrowing</small>
                </div>


                <div class="admin-stat-card">
                    <div class="admin-stat-top">
                        <span>Categories</span>
                        <i class="fa-solid fa-layer-group"></i>
                    </div>

                    <h2 id="totalCategories">0</h2>
                    <small>Book categories</small>
                </div>


                <div class="admin-stat-card">
                    <div class="admin-stat-top">
                        <span>Unavailable Books</span>
                        <i class="fa-solid fa-circle-exclamation"></i>
                    </div>

                    <h2 id="unavailableBooks">0</h2>
                    <small>Currently out of stock</small>
                </div>

            </section>


            <!-- BOOK MANAGEMENT -->
            <section class="admin-panel manage-books-panel">

                <div class="manage-heading">

                    <div>
                        <span class="section-label">COLLECTION MANAGEMENT</span>
                        <h2>All Library Books</h2>
                        <p>View and manage all books in your collection.</p>
                    </div>

                    <button class="admin-add-btn" id="addBookBtn">
                        <i class="fa-solid fa-plus"></i>
                        Add New Book
                    </button>

                </div>


                <!-- SEARCH AND FILTER -->
                <div class="manage-filters">

                    <div class="admin-table-search manage-search">
                        <i class="fa-solid fa-magnifying-glass"></i>

                        <input
                            type="text"
                            id="adminBookSearch"
                            placeholder="Search by book title or author..."
                        >
                    </div>

                    <select id="categoryFilter" class="category-select">
                        <option value="all">All Categories</option>
                    </select>

                </div>


                <!-- BOOK TABLE -->
                <div class="admin-table-wrapper">

                    <table class="admin-table manage-book-table">

                        <thead>
                            <tr>
                                <th>Book Details</th>
                                <th>Author</th>
                                <th>Category</th>
                                <th>ISBN</th>
                                <th>Copies</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody id="bookTableBody"></tbody>

                    </table>

                    <p class="admin-empty-message" id="bookEmptyMessage" hidden>
                        No matching books found.
                    </p>

                </div>


                <!-- TABLE FOOTER -->
                <div class="manage-table-footer">
                    <span id="bookCountText">Showing 0 books</span>
                    <span>BookNest Collection</span>
                </div>

            </section>


            <!-- BOOK FORM MODAL -->
            <div class="book-modal-overlay" id="bookModal" hidden>

                <div class="book-modal">

                    <div class="book-modal-header">

                        <div>
                            <span class="section-label">BOOK MANAGEMENT</span>
                            <h2 id="modalTitle">Add New Book</h2>
                        </div>

                        <button type="button" class="modal-close" id="closeBookModal" aria-label="Close modal">
                            <i class="fa-solid fa-xmark"></i>
                        </button>

                    </div>


                    <form id="manageBookForm">

                        <div class="book-form-grid">

                            <div class="book-form-group full-width">
                                <label for="bookName">Book Title *</label>
                                <input
                                    type="text"
                                    id="bookName"
                                    placeholder="Enter book title"
                                    required
                                >
                            </div>


                            <div class="book-form-group">
                                <label for="bookAuthor">Author Name *</label>
                                <input
                                    type="text"
                                    id="bookAuthor"
                                    placeholder="Enter author name"
                                    required
                                >
                            </div>


                            <div class="book-form-group">
                                <label for="bookCategory">Category *</label>
                                <select id="bookCategory" required>
                                    <option value="">Select Category</option>
                                </select>
                            </div>


                            <div class="book-form-group">
                                <label for="bookISBN">ISBN Number</label>
                                <input
                                    type="text"
                                    id="bookISBN"
                                    placeholder="Enter ISBN number"
                                >
                            </div>


                            <div class="book-form-group">
                                <label for="bookCopies">Total Copies *</label>
                                <input
                                    type="number"
                                    id="bookCopies"
                                    min="1"
                                    value="1"
                                    required
                                >
                            </div>


                            <div class="book-form-group full-width">
                                <label for="bookDescription">Book Description</label>
                                <textarea
                                    id="bookDescription"
                                    rows="4"
                                    placeholder="Write a short description..."
                                ></textarea>
                            </div>

                        </div>


                        <p class="modal-feedback" id="bookFormMessage"></p>


                        <div class="book-form-actions">

                            <button type="button" class="cancel-book-btn" id="cancelBook">
                                Cancel
                            </button>

                            <button type="submit" class="save-book-btn">
                                <i class="fa-solid fa-check"></i>
                                Save Book
                            </button>

                        </div>

                    </form>

                </div>

            </div>


            <!-- FOOTER -->
            <footer class="dashboard-footer">
                <p>© 2026 BookNest. All Rights Reserved.</p>

                <a href="admin-dashboard.php">
                    Back to Dashboard <i class="fa-solid fa-arrow-right"></i>
                </a>
            </footer>

        </div>

    </main>

</div>


<script src="script.js"></script>

</body>
</html>
