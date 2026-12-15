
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

// Admin security check
if (
    !isset($_SESSION["user_id"]) ||
    !isset($_SESSION["user_role"]) ||
    $_SESSION["user_role"] !== "admin"
) {
    http_response_code(403);
    sendResponse(false, "Admin access required.");
}

$action = $_GET["action"] ?? "";

// LOAD BORROW REQUESTS
if ($action === "list") {

    $sql = "
        SELECT
            br.id,
            br.user_id,
            br.book_id,
            br.requested_at,
            br.approved_at,
            br.borrowed_at,
            br.due_date,
            br.returned_at,
            br.status,
            u.full_name,
            u.email,
            b.title
        FROM borrowings br
        INNER JOIN users u ON br.user_id = u.id
        INNER JOIN books b ON br.book_id = b.id
        ORDER BY br.requested_at DESC
    ";

    $result = mysqli_query($conn, $sql);

    if (!$result) {
        http_response_code(500);
        sendResponse(false, "Could not load borrowing requests.");
    }

    $requests = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $requests[] = $row;
    }

    $stats = [
        "pending" => 0,
        "approved" => 0,
        "borrowed" => 0,
        "returned" => 0,
        "rejected" => 0
    ];

    foreach ($requests as $request) {
        if (isset($stats[$request["status"]])) {
            $stats[$request["status"]]++;
        }
    }

    sendResponse(true, "Requests loaded successfully.", [
        "requests" => $requests,
        "stats" => $stats
    ]);
}


// UPDATE REQUEST STATUS
if ($action === "update") {

    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        http_response_code(405);
        sendResponse(false, "POST method required.");
    }

    $input = json_decode(file_get_contents("php://input"), true);

    $request_id = (int)($input["id"] ?? 0);
    $new_status = $input["status"] ?? "";

    $allowed_statuses = [
        "approved",
        "rejected",
        "borrowed",
        "returned"
    ];

    if (
        $request_id <= 0 ||
        !in_array($new_status, $allowed_statuses, true)
    ) {
        sendResponse(false, "Invalid request details.");
    }

    mysqli_begin_transaction($conn);

    try {

        // Lock the request while updating it
        $stmt = mysqli_prepare(
            $conn,
            "SELECT book_id, status
             FROM borrowings
             WHERE id = ?
             FOR UPDATE"
        );

        mysqli_stmt_bind_param($stmt, "i", $request_id);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $request = mysqli_fetch_assoc($result);

        mysqli_stmt_close($stmt);

        if (!$request) {
            throw new Exception("Borrow request not found.");
        }

        $current_status = $request["status"];
        $book_id = (int)$request["book_id"];

        // APPROVE
        if ($new_status === "approved") {

            if ($current_status !== "pending") {
                throw new Exception("Only pending requests can be approved.");
            }

            $stmt = mysqli_prepare(
                $conn,
                "UPDATE borrowings
                 SET status = 'approved', approved_at = NOW()
                 WHERE id = ?"
            );

            mysqli_stmt_bind_param($stmt, "i", $request_id);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
        }

        // REJECT
        elseif ($new_status === "rejected") {

            if ($current_status !== "pending") {
                throw new Exception("Only pending requests can be rejected.");
            }

            $stmt = mysqli_prepare(
                $conn,
                "UPDATE borrowings
                 SET status = 'rejected'
                 WHERE id = ?"
            );

            mysqli_stmt_bind_param($stmt, "i", $request_id);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
        }

        // ISSUE BOOK
        elseif ($new_status === "borrowed") {

            if ($current_status !== "approved") {
                throw new Exception("Only approved requests can be issued.");
            }

            $stmt = mysqli_prepare(
                $conn,
                "UPDATE books
                 SET available_copies = available_copies - 1
                 WHERE id = ? AND available_copies > 0"
            );

            mysqli_stmt_bind_param($stmt, "i", $book_id);
            mysqli_stmt_execute($stmt);

            if (mysqli_stmt_affected_rows($stmt) !== 1) {
                throw new Exception("No available copies of this book.");
            }

            mysqli_stmt_close($stmt);

            $stmt = mysqli_prepare(
                $conn,
                "UPDATE borrowings
                 SET status = 'borrowed',
                     borrowed_at = NOW(),
                     due_date = DATE_ADD(CURDATE(), INTERVAL 14 DAY)
                 WHERE id = ?"
            );

            mysqli_stmt_bind_param($stmt, "i", $request_id);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
        }

        // RETURN BOOK
        elseif ($new_status === "returned") {

            if ($current_status !== "borrowed") {
                throw new Exception("Only borrowed books can be returned.");
            }

            $stmt = mysqli_prepare(
                $conn,
                "UPDATE borrowings
                 SET status = 'returned', returned_at = NOW()
                 WHERE id = ?"
            );

            mysqli_stmt_bind_param($stmt, "i", $request_id);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);

            $stmt = mysqli_prepare(
                $conn,
                "UPDATE books
                 SET available_copies = available_copies + 1
                 WHERE id = ?"
            );

            mysqli_stmt_bind_param($stmt, "i", $book_id);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
        }

        mysqli_commit($conn);

        sendResponse(true, "Borrow request updated successfully.");

    } catch (Exception $error) {

        mysqli_rollback($conn);

        http_response_code(400);
        sendResponse(false, $error->getMessage());
    }
}

http_response_code(400);
sendResponse(false, "Invalid action.");
?>
