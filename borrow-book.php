
<?php
session_start();
include "config.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: books.php");
    exit;
}

$user_id = (int) $_SESSION["user_id"];
$book_id = isset($_POST["book_id"]) ? (int) $_POST["book_id"] : 0;

$message = "";
$success = false;

// Validate book ID
if ($book_id <= 0) {
    $message = "Invalid book selected.";
} else {

    // Check book availability
    $stmt = mysqli_prepare(
        $conn,
        "SELECT id, available_copies FROM books WHERE id = ?"
    );

    mysqli_stmt_bind_param($stmt, "i", $book_id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $book = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    if (!$book) {
        $message = "The selected book could not be found.";

    } elseif ($book["available_copies"] <= 0) {
        $message = "Sorry! This book is currently unavailable.";

    } else {

        // Check existing active request
        $stmt = mysqli_prepare(
            $conn,
            "SELECT id FROM borrowings
             WHERE user_id = ? AND book_id = ?
             AND status IN ('pending', 'approved', 'borrowed')
             LIMIT 1"
        );

        mysqli_stmt_bind_param($stmt, "ii", $user_id, $book_id);
        mysqli_stmt_execute($stmt);

        $existing = mysqli_stmt_get_result($stmt);
        $already_requested = mysqli_num_rows($existing) > 0;

        mysqli_stmt_close($stmt);

        if ($already_requested) {
            $message = "You already have an active request for this book.";

        } else {

            // Save borrowing request
            $stmt = mysqli_prepare(
                $conn,
                "INSERT INTO borrowings (user_id, book_id, status)
                 VALUES (?, ?, 'pending')"
            );

            mysqli_stmt_bind_param($stmt, "ii", $user_id, $book_id);

            if (mysqli_stmt_execute($stmt)) {
                $success = true;
                $message = "Your borrow request has been submitted successfully! It is now waiting for admin approval.";
            } else {
                $message = "Unable to submit your request. Please try again.";
            }

            mysqli_stmt_close($stmt);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php echo $success ? "Request Submitted" : "Borrow Request"; ?> | BookNest</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            font-family: 'DM Sans', sans-serif;
            background: #f5f6f2;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
            color: #24382e;
        }

        .result-card {
            width: 100%;
            max-width: 520px;
            background: #ffffff;
            padding: 48px 40px;
            border-radius: 18px;
            text-align: center;
            box-shadow: 0 12px 40px rgba(23, 61, 48, 0.09);
        }

        .brand {
            font-family: 'Playfair Display', serif;
            font-size: 29px;
            font-weight: 700;
            color: #173d30;
            margin-bottom: 35px;
        }

        .brand span {
            color: #b38a52;
        }

        .status-icon {
            width: 82px;
            height: 82px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px;
            font-size: 34px;
        }

        .success-icon {
            background: #e7f3eb;
            color: #28794c;
        }

        .error-icon {
            background: #fcebea;
            color: #bd4545;
        }

        h1 {
            font-family: 'Playfair Display', serif;
            font-size: 30px;
            color: #173d30;
            margin-bottom: 15px;
        }

        .message {
            font-size: 15px;
            line-height: 1.8;
            color: #68766e;
            margin-bottom: 28px;
        }

        .status-note {
            background: #f5f6f2;
            border-radius: 10px;
            padding: 14px;
            margin-bottom: 28px;
            color: #42634f;
            font-size: 14px;
        }

        .btn {
            display: inline-block;
            width: 100%;
            padding: 15px 20px;
            background: #173d30;
            color: #ffffff;
            text-decoration: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn:hover {
            background: #285641;
            transform: translateY(-2px);
        }

        .secondary-link {
            display: inline-block;
            margin-top: 20px;
            color: #42634f;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
        }

        .secondary-link:hover {
            color: #173d30;
        }

        @media (max-width: 500px) {
            .result-card {
                padding: 38px 24px;
            }

            h1 {
                font-size: 25px;
            }
        }
    </style>
</head>

<body>

    <div class="result-card">

        <div class="brand">
            Book<span>Nest</span>
        </div>

        <div class="status-icon <?php echo $success ? 'success-icon' : 'error-icon'; ?>">
            <?php if ($success): ?>
                <i class="fa-solid fa-check"></i>
            <?php else: ?>
                <i class="fa-solid fa-circle-exclamation"></i>
            <?php endif; ?>
        </div>

        <h1>
            <?php echo $success ? "Request Submitted!" : "Request Not Completed"; ?>
        </h1>

        <p class="message">
            <?php echo htmlspecialchars($message); ?>
        </p>

        <?php if ($success): ?>

            <div class="status-note">
                <i class="fa-solid fa-clock"></i>
                Your request is pending admin approval.
            </div>

            <a href="user-dashboard.php" class="btn">
                <i class="fa-solid fa-house"></i>
                Go to Dashboard
            </a>

            <a href="books.php" class="secondary-link">
                Continue Exploring Books
            </a>

        <?php else: ?>

            <a href="books.php" class="btn">
                Back to Browse Books
            </a>

            <a href="user-dashboard.php" class="secondary-link">
                Go to Dashboard
            </a>

        <?php endif; ?>

    </div>

</body>
</html>
