
<?php
session_start();
include "config.php";

/* ADMIN ACCESS */
if (
    !isset($_SESSION["user_id"]) ||
    strtolower($_SESSION["user_role"] ?? "") !== "admin"
) {
    header("Location: login.php");
    exit;
}


/* TOTAL BOOKS */
$booksQuery = mysqli_query($conn, "
    SELECT COALESCE(SUM(total_copies), 0) AS total_books
    FROM books
");

if (!$booksQuery) {
    die("Books query error: " . mysqli_error($conn));
}

$totalBooks = mysqli_fetch_assoc($booksQuery)["total_books"];


/* REGISTERED USERS */
$usersQuery = mysqli_query($conn, "
    SELECT COUNT(*) AS total_users
    FROM users
    WHERE role = 'user'
");

if (!$usersQuery) {
    die("Users query error: " . mysqli_error($conn));
}

$totalUsers = mysqli_fetch_assoc($usersQuery)["total_users"];


/* CURRENTLY BORROWED BOOKS */
$borrowedQuery = mysqli_query($conn, "
    SELECT COUNT(*) AS total_borrowed
    FROM borrowings
    WHERE status = 'borrowed'
");

if (!$borrowedQuery) {
    die("Borrowings query error: " . mysqli_error($conn));
}

$totalBorrowed = mysqli_fetch_assoc($borrowedQuery)["total_borrowed"];


/* PENDING REQUESTS */
$pendingQuery = mysqli_query($conn, "
    SELECT COUNT(*) AS total_pending
    FROM borrowings
    WHERE status = 'pending'
");

if (!$pendingQuery) {
    die("Pending query error: " . mysqli_error($conn));
}

$totalPending = mysqli_fetch_assoc($pendingQuery)["total_pending"];


/* MONTHLY BOOK ISSUES */
$monthlyData = array_fill(1, 12, 0);

$monthlyQuery = mysqli_query($conn, "
    SELECT
        MONTH(borrowed_at) AS month_number,
        COUNT(*) AS issue_count
    FROM borrowings
    WHERE borrowed_at IS NOT NULL
    AND YEAR(borrowed_at) = YEAR(CURDATE())
    GROUP BY MONTH(borrowed_at)
    ORDER BY MONTH(borrowed_at)
");

if (!$monthlyQuery) {
    die("Monthly report error: " . mysqli_error($conn));
}

while ($month = mysqli_fetch_assoc($monthlyQuery)) {
    $monthlyData[(int)$month["month_number"]] =
        (int)$month["issue_count"];
}


/* CATEGORY-WISE BOOK DISTRIBUTION */
$categoryQuery = mysqli_query($conn, "
    SELECT
        categories.name,
        COUNT(books.id) AS book_count
    FROM categories
    LEFT JOIN books
        ON categories.id = books.category_id
    GROUP BY categories.id, categories.name
    ORDER BY book_count DESC
");

if (!$categoryQuery) {
    die("Category report error: " . mysqli_error($conn));
}


/* RECENT LIBRARY ACTIVITY */
$activityQuery = mysqli_query($conn, "

    SELECT *
    FROM (

        SELECT
            users.full_name AS member,
            'New Registration' AS activity,
            'New Member' AS details,
            users.created_at AS activity_date,
            'Completed' AS activity_status
        FROM users
        WHERE users.role = 'user'

        UNION ALL

        SELECT
            users.full_name AS member,

            CASE
                WHEN borrowings.status = 'borrowed'
                    THEN 'Book Borrowed'
                WHEN borrowings.status = 'returned'
                    THEN 'Book Returned'
                WHEN borrowings.status = 'approved'
                    THEN 'Borrow Approved'
                WHEN borrowings.status = 'rejected'
                    THEN 'Request Rejected'
                ELSE 'Borrow Request'
            END AS activity,

            books.title AS details,

            COALESCE(
                borrowings.borrowed_at,
                borrowings.requested_at
            ) AS activity_date,

            borrowings.status AS activity_status

        FROM borrowings

        INNER JOIN users
            ON borrowings.user_id = users.id

        INNER JOIN books
            ON borrowings.book_id = books.id

    ) AS recent_activities

    ORDER BY activity_date DESC
    LIMIT 10

");

if (!$activityQuery) {
    die("Activity query error: " . mysqli_error($conn));
}


/* MONTH NAMES */
$months = [
    "Jan", "Feb", "Mar", "Apr",
    "May", "Jun", "Jul", "Aug",
    "Sep", "Oct", "Nov", "Dec"
];

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Reports & Analytics | BookNest</title>

    <link rel="stylesheet" href="admin-dashboard.css">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>

<body>

<div class="rpt-layout">

    <!-- Sidebar -->
    <aside class="rpt-sidebar" id="rptSidebar">

        <div class="rpt-logo">
            <i class="fa-solid fa-book-open"></i>
            <span>BookNest</span>
        </div>

        <p class="rpt-menu-label">MAIN MENU</p>

        <a href="admin-dashboard.php" class="rpt-link">
            <i class="fa-solid fa-chart-pie"></i> Dashboard
        </a>

        <a href="manage-books.php" class="rpt-link">
            <i class="fa-solid fa-book"></i> Manage Books
        </a>

        <a href="manage-users.php" class="rpt-link">
            <i class="fa-solid fa-users"></i> Manage Users
        </a>

        <a href="borrow-requests.php" class="rpt-link">
            <i class="fa-solid fa-clock"></i> Borrow Requests
        </a>

        <a href="manage-categories.php" class="rpt-link">
            <i class="fa-solid fa-layer-group"></i> Add Categories
        </a>

        <a href="manage-reviews.php" class="rpt-link">
            <i class="fa-solid fa-star"></i> Website Reviews
        </a>

        <a href="admin-reports.php" class="rpt-link active">
            <i class="fa-solid fa-chart-line"></i> Reports & Analytics
        </a>

        <div class="rpt-sidebar-bottom">

            <a href="index.php" class="rpt-link">
                <i class="fa-solid fa-house"></i> View Website
            </a>

            <a href="logout.php" class="rpt-link">
                <i class="fa-solid fa-right-from-bracket"></i> Logout
            </a>

        </div>

    </aside>


    <!-- Main Content -->
    <main class="rpt-main">

        <header class="rpt-header">

            <button class="rpt-menu-btn" id="rptMenuBtn">
                <i class="fa-solid fa-bars"></i>
            </button>

            <div>
                <h2>Reports & Analytics</h2>
                <p>Track your library's performance and activities.</p>
            </div>

            <div class="rpt-admin">

                <div class="rpt-admin-icon">
                    <i class="fa-solid fa-user-shield"></i>
                </div>

                <div>
                    <strong>Admin</strong>
                    <small>Administrator</small>
                </div>

            </div>

        </header>


        <!-- Page Heading -->
        <section class="rpt-welcome">

            <div>
                <h1>Reports Overview</h1>
                <p>Here is a summary of your library's performance.</p>
            </div>

            <button class="rpt-print-btn" onclick="window.print()">
                <i class="fa-solid fa-print"></i> Print Report
            </button>

        </section>


        <!-- Statistics -->
        <section class="rpt-stats">

            <div class="rpt-stat-card">

                <div class="rpt-stat-icon green">
                    <i class="fa-solid fa-book"></i>
                </div>

                <div>
                    <p>Total Books</p>
                    <h2>
                        <?php echo number_format($totalBooks); ?>
                    </h2>
                    <small>Books in library</small>
                </div>

            </div>


            <div class="rpt-stat-card">

                <div class="rpt-stat-icon blue">
                    <i class="fa-solid fa-users"></i>
                </div>

                <div>
                    <p>Registered Users</p>
                    <h2>
                        <?php echo number_format($totalUsers); ?>
                    </h2>
                    <small>Library members</small>
                </div>

            </div>


            <div class="rpt-stat-card">

                <div class="rpt-stat-icon orange">
                    <i class="fa-solid fa-book-open-reader"></i>
                </div>

                <div>
                    <p>Books Issued</p>
                    <h2>
                        <?php echo number_format($totalBorrowed); ?>
                    </h2>
                    <small>Currently borrowed</small>
                </div>

            </div>


            <div class="rpt-stat-card">

                <div class="rpt-stat-icon purple">
                    <i class="fa-solid fa-hourglass-half"></i>
                </div>

                <div>
                    <p>Pending Requests</p>
                    <h2>
                        <?php echo number_format($totalPending); ?>
                    </h2>
                    <small>Awaiting approval</small>
                </div>

            </div>

        </section>


        <!-- Reports Tables -->
        <section class="rpt-charts">


            <!-- Monthly Book Issues -->
            <div class="rpt-panel">

                <div class="rpt-panel-heading">

                    <div>
                        <h3>Monthly Book Issues</h3>
                        <p>Books borrowed during the current year</p>
                    </div>

                    <span class="rpt-tag">
                        <?php echo date("Y"); ?>
                    </span>

                </div>


                <div class="rpt-table-wrap">

                    <table class="rpt-table">

                        <thead>
                            <tr>
                                <th>Month</th>
                                <th>Books Issued</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php foreach ($months as $index => $monthName): ?>

                                <tr>
                                    <td>
                                        <?php echo $monthName; ?>
                                    </td>

                                    <td>
                                        <?php echo $monthlyData[$index + 1]; ?>
                                    </td>
                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            </div>


            <!-- Category Distribution -->
            <div class="rpt-panel">

                <div class="rpt-panel-heading">

                    <div>
                        <h3>Book Categories</h3>
                        <p>Actual books in each category</p>
                    </div>

                </div>


                <div class="rpt-table-wrap">

                    <table class="rpt-table">

                        <thead>
                            <tr>
                                <th>Category</th>
                                <th>Number of Books</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php if (mysqli_num_rows($categoryQuery) > 0): ?>

                                <?php while ($category = mysqli_fetch_assoc($categoryQuery)): ?>

                                    <tr>

                                        <td>
                                            <?php echo htmlspecialchars($category["name"]); ?>
                                        </td>

                                        <td>
                                            <?php echo (int)$category["book_count"]; ?>
                                        </td>

                                    </tr>

                                <?php endwhile; ?>

                            <?php else: ?>

                                <tr>
                                    <td colspan="2">
                                        No categories available.
                                    </td>
                                </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </section>


        <!-- Recent Activity -->
        <section class="rpt-panel rpt-activity">

            <div class="rpt-panel-heading">

                <div>
                    <h3>Recent Library Activity</h3>
                    <p>Latest borrowing and registration records</p>
                </div>

            </div>


            <div class="rpt-table-wrap">

                <table class="rpt-table">

                    <thead>

                        <tr>
                            <th>Member</th>
                            <th>Activity</th>
                            <th>Book / Details</th>
                            <th>Date</th>
                            <th>Status</th>
                        </tr>

                    </thead>


                    <tbody>

                    <?php if (mysqli_num_rows($activityQuery) > 0): ?>

                        <?php while ($activity = mysqli_fetch_assoc($activityQuery)): ?>

                            <tr>

                                <td>
                                    <?php echo htmlspecialchars($activity["member"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($activity["activity"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($activity["details"]); ?>
                                </td>

                                <td>
                                    <?php
                                    echo date(
                                        "d M Y",
                                        strtotime($activity["activity_date"])
                                    );
                                    ?>
                                </td>

                                <td>

                                    <span class="rpt-status <?php

                                        $status = $activity["activity_status"];

                                        if ($status === "borrowed") {
                                            echo "issued";
                                        } elseif (
                                            $status === "pending" ||
                                            $status === "approved"
                                        ) {
                                            echo "pending";
                                        } elseif (
                                            $status === "returned" ||
                                            $status === "Completed"
                                        ) {
                                            echo "completed";
                                        } else {
                                            echo "pending";
                                        }

                                    ?>">

                                        <?php
                                        echo ucfirst(htmlspecialchars($status));
                                        ?>

                                    </span>

                                </td>

                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="5">
                                No recent library activity found.
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </section>


        <footer class="rpt-footer">
            © 2026 BookNest Library Management System. All rights reserved.
        </footer>

    </main>

</div>


<script src="./script.js"></script>

</body>
</html>
