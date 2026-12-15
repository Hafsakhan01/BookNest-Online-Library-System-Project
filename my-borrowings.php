
<?php
session_start();
include "config.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION["user_id"];
$user_name = $_SESSION["user_name"];

$sql = "SELECT borrowings.*, books.title, books.author
        FROM borrowings
        INNER JOIN books ON borrowings.book_id = books.id
        WHERE borrowings.user_id = ?
        ORDER BY borrowings.requested_at DESC";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

function statusClass($status) {
    switch ($status) {
        case "approved":
            return "approved";
        case "borrowed":
            return "borrowed";
        case "returned":
            return "returned";
        case "rejected":
            return "rejected";
        default:
            return "pending";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Borrowings | BookNest</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: #f7f7f0;
        }

        .user-dashboard {
            min-height: 100vh;
            display: flex;
        }

        .user-sidebar {
            width: 250px;
            background: #173f35;
            color: white;
            padding: 30px 20px;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
        }

        .logo {
            color: white;
            font-family: 'Playfair Display', serif;
            font-size: 25px;
            text-decoration: none;
            margin-bottom: 45px;
        }

        .logo span {
            color: #d5b66b;
        }

        .user-nav a {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 14px 15px;
            color: #dce7df;
            text-decoration: none;
            border-radius: 9px;
            margin-bottom: 8px;
            transition: 0.3s;
            font-size: 14px;
        }

        .user-nav a:hover,
        .user-nav a.active {
            background: #d5b66b;
            color: #173f35;
        }

        .user-nav a i {
            width: 18px;
        }

        .user-logout {
            margin-top: auto;
        }

        .user-logout a {
            color: #f5d0c8;
            text-decoration: none;
            padding: 14px;
            display: block;
        }

        .user-main {
            flex: 1;
            padding: 35px;
            min-width: 0;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 35px;
        }

        .topbar h1 {
            color: #173f35;
            font-family: 'Playfair Display', serif;
            font-size: 29px;
        }

        .topbar p {
            color: #777;
            margin-top: 6px;
            font-size: 14px;
        }

        .avatar {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: #d5b66b;
            color: #173f35;
            display: grid;
            place-items: center;
            font-size: 20px;
            font-weight: 800;
        }

        .page-intro {
            background: linear-gradient(120deg, #173f35, #28634f);
            padding: 30px;
            border-radius: 16px;
            color: white;
            margin-bottom: 28px;
        }

        .page-intro span {
            color: #e2c77f;
            font-size: 12px;
            letter-spacing: 2px;
            font-weight: 700;
        }

        .page-intro h2 {
            font-family: 'Playfair Display', serif;
            font-size: 28px;
            margin: 12px 0;
        }

        .page-intro p {
            color: #e1e9e3;
            font-size: 14px;
        }

        .borrow-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.04);
        }

        .borrow-card h2 {
            font-family: 'Playfair Display', serif;
            color: #173f35;
            margin-bottom: 22px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        th, td {
            padding: 16px 12px;
            text-align: left;
            border-bottom: 1px solid #eee;
            font-size: 13px;
        }

        th {
            color: #777;
            font-weight: 700;
        }

        td {
            color: #333;
        }

        .status {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            text-transform: capitalize;
        }

        .pending {
            background: #fff2d5;
            color: #9a6b12;
        }

        .approved {
            background: #e0f0e5;
            color: #287044;
        }

        .borrowed {
            background: #e1ebf8;
            color: #315d91;
        }

        .returned {
            background: #e8e8e8;
            color: #555;
        }

        .rejected {
            background: #f9e1df;
            color: #a33e37;
        }

        .empty-state {
            text-align: center;
            padding: 45px 15px;
            color: #777;
        }

        .empty-state i {
            font-size: 38px;
            color: #d5b66b;
            margin-bottom: 15px;
        }

        .empty-state h3 {
            color: #173f35;
            margin-bottom: 8px;
        }

        .browse-btn {
            display: inline-block;
            margin-top: 18px;
            background: #173f35;
            color: white;
            padding: 11px 20px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 13px;
        }

        .browse-btn:hover {
            background: #28634f;
        }

        @media(max-width: 850px) {
            .user-dashboard {
                flex-direction: column;
            }

            .user-sidebar {
                width: 100%;
            }

            .user-nav {
                display: flex;
                flex-wrap: wrap;
            }

            .user-logout {
                margin-top: 10px;
            }

            .user-main {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

<div class="user-dashboard">

    <aside class="user-sidebar">

        <a href="index.php" class="logo">
            <i class="fa-solid fa-book-open-reader"></i>
            BookNest<span>.</span>
        </a>

        <nav class="user-nav">

            <a href="user-dashboard.php">
                <i class="fa-solid fa-house"></i> Dashboard
            </a>

            <a href="books.php">
                <i class="fa-solid fa-book"></i> Browse Books
            </a>

            <a href="my-borrowings.php" class="active">
                <i class="fa-solid fa-book-open"></i> My Borrowings
            </a>

            <a href="my-reservations.php">
                <i class="fa-solid fa-bookmark"></i> My Reservations
            </a>

            <a href="feedback.php">
                <i class="fa-solid fa-star"></i> Website Review
            </a>

            <a href="profile.php">
                <i class="fa-solid fa-user"></i> My Profile
            </a>

        </nav>

        <div class="user-logout">
            <a href="logout.php">
                <i class="fa-solid fa-right-from-bracket"></i>
                Logout
            </a>
        </div>

    </aside>

    <main class="user-main">

        <header class="topbar">

            <div>
                <h1>My Borrowings</h1>
                <p>Keep track of your borrowed books and requests.</p>
            </div>

            <div class="avatar">
                <?php echo strtoupper(substr($user_name, 0, 1)); ?>
            </div>

        </header>

        <section class="page-intro">
            <span>YOUR READING ACTIVITY</span>
            <h2>Your Borrowing History</h2>
            <p>View all your book requests, borrowing status and return dates in one place.</p>
        </section>

        <section class="borrow-card">

            <h2>Borrowing Records</h2>

            <?php if ($result && mysqli_num_rows($result) > 0): ?>

                <div class="table-wrapper">

                    <table>

                        <thead>
                            <tr>
                                <th>Book Title</th>
                                <th>Author</th>
                                <th>Request Date</th>
                                <th>Due Date</th>
                                <th>Return Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php while ($row = mysqli_fetch_assoc($result)): ?>

                                <tr>
                                    <td><?php echo htmlspecialchars($row["title"]); ?></td>

                                    <td><?php echo htmlspecialchars($row["author"]); ?></td>

                                    <td><?php echo $row["requested_at"] ? date("d M Y", strtotime($row["requested_at"])) : "-"; ?></td>

                                    <td><?php echo $row["due_date"] ? date("d M Y", strtotime($row["due_date"])) : "-"; ?></td>

                                    <td><?php echo $row["returned_at"] ? date("d M Y", strtotime($row["returned_at"])) : "-"; ?></td>

                                    <td>
                                        <span class="status <?php echo statusClass($row["status"]); ?>">
                                            <?php echo htmlspecialchars($row["status"]); ?>
                                        </span>
                                    </td>
                                </tr>

                            <?php endwhile; ?>

                        </tbody>

                    </table>

                </div>

            <?php else: ?>

                <div class="empty-state">
                    <i class="fa-solid fa-book-open"></i>
                    <h3>No Borrowing Records Yet</h3>
                    <p>You haven't requested any books yet. Explore the library to find your next read.</p>

                    <a href="books.php" class="browse-btn">
                        Browse Books <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>

            <?php endif; ?>

        </section>

    </main>

</div>

</body>
</html>

