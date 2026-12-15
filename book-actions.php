
<?php
session_start();
include "config.php";

header("Content-Type: application/json");

function sendResponse($success, $message, $data = []) {
    echo json_encode([
        "success" => $success,
        "message" => $message,
        "data" => $data
    ]);
    exit;
}

// Check admin login
if (
    !isset($_SESSION["user_id"]) ||
    !isset($_SESSION["user_role"]) ||
    $_SESSION["user_role"] !== "admin"
) {
    http_response_code(403);
    sendResponse(false, "Admin access required.");
}

$action = $_GET["action"] ?? "";


// =====================================
// GET BOOKS AND CATEGORIES
// =====================================

if ($action === "list") {

    $categories = [];

    $categoryQuery = mysqli_query(
        $conn,
        "SELECT id, name FROM categories ORDER BY name ASC"
    );

    if (!$categoryQuery) {
        http_response_code(500);
        sendResponse(false, "Unable to load categories.");
    }

    while ($category = mysqli_fetch_assoc($categoryQuery)) {
        $categories[] = $category;
    }

    $books = [];

    $bookQuery = mysqli_query(
        $conn,
        "SELECT books.id,
                books.category_id,
                books.title,
                books.author,
                books.isbn,
                books.description,
                books.total_copies,
                books.available_copies,
                categories.name AS category
         FROM books
         LEFT JOIN categories
         ON books.category_id = categories.id
         ORDER BY books.id DESC"
    );

    if (!$bookQuery) {
        http_response_code(500);
        sendResponse(false, "Unable to load books.");
    }

    while ($book = mysqli_fetch_assoc($bookQuery)) {
        $books[] = $book;
    }

    sendResponse(true, "Books loaded successfully.", [
        "books" => $books,
        "categories" => $categories
    ]);
}


// =====================================
// ADD OR UPDATE BOOK
// =====================================

if ($action === "save" && $_SERVER["REQUEST_METHOD"] === "POST") {

    $input = json_decode(file_get_contents("php://input"), true);

    if (!is_array($input)) {
        http_response_code(400);
        sendResponse(false, "Invalid request.");
    }

    $id = (int)($input["id"] ?? 0);
    $title = trim($input["title"] ?? "");
    $author = trim($input["author"] ?? "");
    $category_id = (int)($input["category_id"] ?? 0);
    $isbn = trim($input["isbn"] ?? "");
    $description = trim($input["description"] ?? "");
    $copies = (int)($input["copies"] ?? 0);

    if (
        $title === "" ||
        $author === "" ||
        $category_id < 1 ||
        $copies < 1
    ) {
        http_response_code(400);
        sendResponse(false, "Please complete all required fields.");
    }

    // Check category
    $checkCategory = mysqli_prepare(
        $conn,
        "SELECT id FROM categories WHERE id = ?"
    );

    mysqli_stmt_bind_param($checkCategory, "i", $category_id);
    mysqli_stmt_execute($checkCategory);

    $categoryResult = mysqli_stmt_get_result($checkCategory);
    $categoryExists = mysqli_fetch_assoc($categoryResult);

    mysqli_stmt_close($checkCategory);

    if (!$categoryExists) {
        http_response_code(400);
        sendResponse(false, "Please select a valid category.");
    }

    // Check duplicate ISBN
    if ($isbn !== "") {

        $duplicateSQL = "SELECT id FROM books WHERE isbn = ?";

        if ($id > 0) {
            $duplicateSQL .= " AND id != ?";
        }

        $duplicate = mysqli_prepare($conn, $duplicateSQL);

        if ($id > 0) {
            mysqli_stmt_bind_param($duplicate, "si", $isbn, $id);
        } else {
            mysqli_stmt_bind_param($duplicate, "s", $isbn);
        }

        mysqli_stmt_execute($duplicate);
        $duplicateResult = mysqli_stmt_get_result($duplicate);
        $duplicateBook = mysqli_fetch_assoc($duplicateResult);

        mysqli_stmt_close($duplicate);

        if ($duplicateBook) {
            http_response_code(400);
            sendResponse(false, "This ISBN already exists.");
        }
    }

    if ($id > 0) {

        // Get current copies and borrowed copies
        $oldSQL = mysqli_prepare(
            $conn,
            "SELECT total_copies, available_copies
             FROM books WHERE id = ?"
        );

        mysqli_stmt_bind_param($oldSQL, "i", $id);
        mysqli_stmt_execute($oldSQL);

        $oldResult = mysqli_stmt_get_result($oldSQL);
        $oldBook = mysqli_fetch_assoc($oldResult);

        mysqli_stmt_close($oldSQL);

        if (!$oldBook) {
            http_response_code(404);
            sendResponse(false, "Book not found.");
        }

        $borrowedCopies =
            (int)$oldBook["total_copies"] -
            (int)$oldBook["available_copies"];

        $availableCopies = $copies - $borrowedCopies;

        if ($availableCopies < 0) {
            http_response_code(400);
            sendResponse(
                false,
                "Total copies cannot be less than already borrowed copies."
            );
        }

        $sql = "UPDATE books
                SET category_id = ?,
                    title = ?,
                    author = ?,
                    isbn = ?,
                    description = ?,
                    total_copies = ?,
                    available_copies = ?
                WHERE id = ?";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "issssiii",
            $category_id,
            $title,
            $author,
            $isbn,
            $description,
            $copies,
            $availableCopies,
            $id
        );

        $successMessage = "Book updated successfully.";

    } else {

        $sql = "INSERT INTO books
                (category_id, title, author, isbn, description,
                 total_copies, available_copies)
                VALUES (?, ?, ?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "issssii",
            $category_id,
            $title,
            $author,
            $isbn,
            $description,
            $copies,
            $copies
        );

        $successMessage = "Book added successfully.";
    }

    if (!$stmt) {
        http_response_code(500);
        sendResponse(false, "Database query could not be prepared.");
    }

    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        sendResponse(true, $successMessage);
    }

    $error = mysqli_stmt_error($stmt);
    mysqli_stmt_close($stmt);

    http_response_code(500);
    sendResponse(false, "Database error: " . $error);
}


// =====================================
// DELETE BOOK
// =====================================

if ($action === "delete" && $_SERVER["REQUEST_METHOD"] === "POST") {

    $input = json_decode(file_get_contents("php://input"), true);
    $id = (int)($input["id"] ?? 0);

    if ($id < 1) {
        http_response_code(400);
        sendResponse(false, "Invalid book ID.");
    }

    $stmt = mysqli_prepare(
        $conn,
        "DELETE FROM books WHERE id = ?"
    );

    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {

        $deleted = mysqli_stmt_affected_rows($stmt);
        mysqli_stmt_close($stmt);

        if ($deleted > 0) {
            sendResponse(true, "Book deleted successfully.");
        }

        http_response_code(404);
        sendResponse(false, "Book not found.");
    }

    $error = mysqli_stmt_error($stmt);
    mysqli_stmt_close($stmt);

    http_response_code(500);
    sendResponse(
        false,
        "Book could not be deleted. It may have borrowing records."
    );
}

http_response_code(400);
sendResponse(false, "Invalid action.");
?>
