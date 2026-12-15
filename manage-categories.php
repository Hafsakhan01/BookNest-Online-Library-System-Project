<?php
session_start();
include "config.php";

if (isset($_GET["action"])) {
    header("Content-Type: application/json");
    

    function response($success, $message, $data = []) {
        echo json_encode([
            "success" => $success,
            "message" => $message,
            "data" => $data
        ]);
        exit;
    }

    if (
        !isset($_SESSION["user_id"]) ||
        !isset($_SESSION["user_role"]) ||
        $_SESSION["user_role"] !== "admin"
    ) {
        http_response_code(403);
        response(false, "Admin access required.");
    }

    $action = $_GET["action"];

    // LOAD CATEGORIES
    if ($action === "list") {
        $sql = "SELECT c.id, c.name, c.description, c.icon,
                COUNT(b.id) AS book_count
                FROM categories c
                LEFT JOIN books b ON c.id = b.category_id
                GROUP BY c.id, c.name, c.description, c.icon
                ORDER BY c.name ASC";

        $result = mysqli_query($conn, $sql);

        if (!$result) {
            http_response_code(500);
            response(false, "Unable to load categories.");
        }

        $categories = [];

        while ($row = mysqli_fetch_assoc($result)) {
            $categories[] = $row;
        }

        $totalBooksResult = mysqli_query(
            $conn,
            "SELECT COUNT(*) AS total FROM books"
        );

        $totalBooks = mysqli_fetch_assoc($totalBooksResult)["total"];

        $popular = null;
        $emptyCount = 0;

        foreach ($categories as $category) {
            if ((int)$category["book_count"] === 0) {
                $emptyCount++;
            }

            if (
                $popular === null ||
                (int)$category["book_count"] > (int)$popular["book_count"]
            ) {
                $popular = $category;
            }
        }

        response(true, "Categories loaded.", [
            "categories" => $categories,
            "total_books" => (int)$totalBooks,
            "empty_count" => $emptyCount,
            "popular" => $popular["name"] ?? "None"
        ]);
    }

    // ADD OR UPDATE CATEGORY
    if ($action === "save" && $_SERVER["REQUEST_METHOD"] === "POST") {
        $input = json_decode(file_get_contents("php://input"), true);

        if (!is_array($input)) {
            http_response_code(400);
            response(false, "Invalid request.");
        }

        $id = (int)($input["id"] ?? 0);
        $name = trim($input["name"] ?? "");
        $description = trim($input["description"] ?? "");
        $icon = trim($input["icon"] ?? "fa-book-open");

        if ($name === "") {
            http_response_code(400);
            response(false, "Category name is required.");
        }

        if ($id > 0) {
            $stmt = mysqli_prepare(
                $conn,
                "UPDATE categories
                 SET name = ?, description = ?, icon = ?
                 WHERE id = ?"
            );

            if (!$stmt) {
                http_response_code(500);
                response(false, "Unable to prepare update.");
            }

            mysqli_stmt_bind_param(
                $stmt,
                "sssi",
                $name,
                $description,
                $icon,
                $id
            );

            $message = "Category updated successfully.";

        } else {
            $stmt = mysqli_prepare(
                $conn,
                "INSERT INTO categories (name, description, icon)
                 VALUES (?, ?, ?)"
            );

            if (!$stmt) {
                http_response_code(500);
                response(false, "Unable to prepare insert.");
            }

            mysqli_stmt_bind_param(
                $stmt,
                "sss",
                $name,
                $description,
                $icon
            );

            $message = "Category added successfully.";
        }

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            response(true, $message);
        }

        $error = mysqli_stmt_errno($stmt);
        mysqli_stmt_close($stmt);

        if ($error === 1062) {
            http_response_code(400);
            response(false, "This category already exists.");
        }

        http_response_code(500);
        response(false, "Could not save category.");
    }

    // DELETE CATEGORY
    if ($action === "delete" && $_SERVER["REQUEST_METHOD"] === "POST") {
        $input = json_decode(file_get_contents("php://input"), true);
        $id = (int)($input["id"] ?? 0);

        if ($id < 1) {
            http_response_code(400);
            response(false, "Invalid category ID.");
        }

        $check = mysqli_prepare(
            $conn,
            "SELECT COUNT(*) AS total FROM books WHERE category_id = ?"
        );

        mysqli_stmt_bind_param($check, "i", $id);
        mysqli_stmt_execute($check);

        $checkResult = mysqli_stmt_get_result($check);
        $bookCount = mysqli_fetch_assoc($checkResult)["total"];

        mysqli_stmt_close($check);

        if ((int)$bookCount > 0) {
            http_response_code(400);
            response(false, "This category contains books. Move those books before deleting it.");
        }

        $stmt = mysqli_prepare(
            $conn,
            "DELETE FROM categories WHERE id = ?"
        );

        if (!$stmt) {
            http_response_code(500);
            response(false, "Unable to prepare delete.");
        }

        mysqli_stmt_bind_param($stmt, "i", $id);

        if (mysqli_stmt_execute($stmt)) {
            $deleted = mysqli_stmt_affected_rows($stmt);
            mysqli_stmt_close($stmt);

            if ($deleted > 0) {
                response(true, "Category deleted successfully.");
            }

            http_response_code(404);
            response(false, "Category not found.");
        }

        mysqli_stmt_close($stmt);
        http_response_code(400);
        response(false, "Could not delete category.");
    }

    http_response_code(400);
    response(false, "Invalid action.");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Categories | BookNest Admin</title>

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

            <a href="manage-books.php" class="side-link">
                <i class="fa-solid fa-book"></i>
                <span>Manage Books</span>
            </a>

            <a href="manage-users.php" class="side-link">
                <i class="fa-solid fa-users"></i>
                <span>Manage Users</span>
            </a>

            <a href="borrow-requests.php" class="side-link">
                <i class="fa-solid fa-book-open"></i>
                <span>Borrow Requests</span>
            </a>

            <a href="manage-categories.php" class="side-link active">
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
                <p>Organize and manage your library categories.</p>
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
                    <h2>Manage Categories</h2>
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
        <div class="dashboard-content categories-page-content">


            <!-- WELCOME BANNER -->
            <section class="categories-welcome">

                <div>
                    <span>LIBRARY ORGANIZATION</span>

                    <h1>Manage Book Categories</h1>

                    <p>
                        Organize your library collection into categories.
                        Add new categories, update details and manage
                        your book collection efficiently.
                    </p>
                </div>

                <div class="categories-welcome-icon">
                    <i class="fa-solid fa-layer-group"></i>
                </div>

            </section>


            <!-- STATISTICS -->
            <section class="admin-stats">

                <div class="admin-stat-card">
                    <div class="admin-stat-top">
                        <span>Total Categories</span>
                        <i class="fa-solid fa-layer-group"></i>
                    </div>

                    <h2 id="totalCategoryCount">8</h2>
                    <small>Library categories</small>
                </div>


                <div class="admin-stat-card">
                    <div class="admin-stat-top">
                        <span>Total Books</span>
                        <i class="fa-solid fa-book"></i>
                    </div>

                    <h2 id="categoryBookCount">35</h2>
                    <small>Books in collection</small>
                </div>


                <div class="admin-stat-card">
                    <div class="admin-stat-top">
                        <span>Most Popular</span>
                        <i class="fa-solid fa-star"></i>
                    </div>

                    <h2 id="popularCategory">Fiction</h2>
                    <small>By number of books</small>
                </div>


                <div class="admin-stat-card">
                    <div class="admin-stat-top">
                        <span>Empty Categories</span>
                        <i class="fa-solid fa-folder-open"></i>
                    </div>

                    <h2 id="emptyCategoryCount">1</h2>
                    <small>No books assigned</small>
                </div>

            </section>


            <!-- CATEGORY MANAGEMENT -->
            <section class="admin-panel category-management-panel">

                <div class="category-management-heading">

                    <div>
                        <span class="section-label">ORGANIZE YOUR COLLECTION</span>
                        <h2>All Categories</h2>
                        <p>Manage all available book categories.</p>
                    </div>

                    <button class="admin-add-btn" id="addCategoryBtn">
                        <i class="fa-solid fa-plus"></i>
                        Add Category
                    </button>

                </div>


                <!-- SEARCH -->
                <div class="category-search">

                    <div class="admin-table-search">
                        <i class="fa-solid fa-magnifying-glass"></i>

                        <input
                            type="text"
                            id="categorySearch"
                            placeholder="Search category by name..."
                        >
                    </div>

                </div>


                <!-- CATEGORY CARDS -->
                <div class="managed-category-grid" id="categoryGrid">

                </div>

                <p class="category-empty-message" id="categoryEmptyMessage" hidden>
                    No categories found.
                </p>


                <div class="category-footer">
                    <span id="categoryResultCount">Showing 8 categories</span>
                    <span>BookNest Library Collection</span>
                </div>

            </section>


            <!-- CATEGORY MODAL -->
            <div class="category-modal-overlay" id="categoryModal" hidden>

                <div class="category-modal">

                    <div class="category-modal-header">

                        <div>
                            <span class="section-label">CATEGORY MANAGEMENT</span>
                            <h2 id="categoryModalTitle">Add New Category</h2>
                        </div>

                        <button type="button" class="modal-close" id="closeCategoryModal" aria-label="Close">
                            <i class="fa-solid fa-xmark"></i>
                        </button>

                    </div>


                    <form id="categoryForm">

                        <div class="category-form-group">

                            <label for="categoryName">Category Name *</label>

                            <input
                                type="text"
                                id="categoryName"
                                placeholder="e.g. Fiction"
                                required
                                maxlength="100"
                            >

                        </div>


                        <div class="category-form-group">

                            <label for="categoryIcon">Choose Category Icon</label>

                            <select id="categoryIcon">

                                <option value="fa-book-open">General Books</option>
                                <option value="fa-feather-pointed">Fiction</option>
                                <option value="fa-chart-line">Business</option>
                                <option value="fa-flask">Science</option>
                                <option value="fa-brain">Self Help</option>
                                <option value="fa-landmark">History</option>
                                <option value="fa-laptop-code">Technology</option>
                                <option value="fa-user-pen">Biography</option>
                                <option value="fa-masks-theater">Poetry & Arts</option>

                            </select>

                        </div>


                        <div class="category-form-group">

                            <label for="categoryDescription">Category Description</label>

                            <textarea
                                id="categoryDescription"
                                rows="4"
                                placeholder="Write a short category description..."
                            ></textarea>

                        </div>


                        <p class="category-form-message" id="categoryFormMessage"></p>


                        <div class="category-form-actions">

                            <button type="button" class="cancel-category-btn" id="cancelCategory">
                                Cancel
                            </button>

                            <button type="submit" class="save-category-btn">
                                <i class="fa-solid fa-check"></i>
                                Save Category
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
