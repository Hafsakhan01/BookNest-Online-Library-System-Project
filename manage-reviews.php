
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

/* APPROVE OR DELETE REVIEW */
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $action = $_POST["action"] ?? "";
    $review_id = (int)($_POST["review_id"] ?? 0);

    if ($review_id > 0 && $action === "approve") {

        $stmt = mysqli_prepare(
            $conn,
            "UPDATE website_reviews SET status = 'approved' WHERE id = ?"
        );

        mysqli_stmt_bind_param($stmt, "i", $review_id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        header("Location: manage-reviews.php?message=approved");
        exit;
    }

    if ($review_id > 0 && $action === "delete") {

        $stmt = mysqli_prepare(
            $conn,
            "DELETE FROM website_reviews WHERE id = ?"
        );

        mysqli_stmt_bind_param($stmt, "i", $review_id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        header("Location: manage-reviews.php?message=deleted");
        exit;
    }
}

/* REVIEW STATISTICS */
$statsQuery = mysqli_query($conn, "
    SELECT
        COUNT(*) AS total_reviews,
        SUM(status = 'pending') AS pending_reviews,
        SUM(status = 'approved') AS approved_reviews,
        AVG(rating) AS average_rating
    FROM website_reviews
");

if (!$statsQuery) {
    die("Statistics error: " . mysqli_error($conn));
}

$stats = mysqli_fetch_assoc($statsQuery);

$totalReviews = $stats["total_reviews"] ?? 0;
$pendingReviews = $stats["pending_reviews"] ?? 0;
$approvedReviews = $stats["approved_reviews"] ?? 0;

$averageRating = $stats["average_rating"] !== null
    ? number_format((float)$stats["average_rating"], 1)
    : "0.0";


/* FETCH ALL REVIEWS */
$reviewsQuery = mysqli_query($conn, "
    SELECT
        website_reviews.id,
        website_reviews.rating,
        website_reviews.comment,
        website_reviews.status,
        website_reviews.created_at,
        users.full_name,
        users.email
    FROM website_reviews
    INNER JOIN users
        ON website_reviews.user_id = users.id
    ORDER BY website_reviews.created_at DESC
");

if (!$reviewsQuery) {
    die("Reviews error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Reviews | BookNest</title>

    <link rel="stylesheet" href="admin-dashboard.css">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>

<body>

<div class="rev-layout">

    <!-- Sidebar -->
    <aside class="rev-sidebar" id="revSidebar">

        <div class="rev-logo">
            <i class="fa-solid fa-book-open"></i>
            <span>BookNest</span>
        </div>

        <p class="rev-menu-title">MAIN MENU</p>

        <a href="admin-dashboard.php" class="rev-link">
            <i class="fa-solid fa-chart-pie"></i>
            <span>Dashboard</span>
        </a>

        <a href="manage-books.php" class="rev-link">
            <i class="fa-solid fa-book"></i>
            <span>Manage Books</span>
        </a>

        <a href="manage-users.php" class="rev-link">
            <i class="fa-solid fa-users"></i>
            <span>Manage Users</span>
        </a>

        <a href="borrow-requests.php" class="rev-link">
            <i class="fa-solid fa-clock"></i>
            <span>Borrow Requests</span>
        </a>

        <a href="manage-categories.php" class="rev-link">
            <i class="fa-solid fa-layer-group"></i>
            <span>Add Categories</span>
        </a>

        <a href="manage-reviews.php" class="rev-link active">
            <i class="fa-solid fa-star"></i>
            <span>Website Reviews</span>
        </a>

        <a href="admin-reports.php" class="rev-link">
            <i class="fa-solid fa-chart-line"></i>
            <span>Reports & Analytics</span>
        </a>

        <div class="rev-sidebar-bottom">

            <a href="index.php" class="rev-link">
                <i class="fa-solid fa-house"></i>
                <span>View Website</span>
            </a>

            <a href="logout.php" class="rev-link">
                <i class="fa-solid fa-right-from-bracket"></i>
                <span>Logout</span>
            </a>

        </div>

    </aside>


    <!-- Main Area -->
    <main class="rev-main">

        <header class="rev-header">

            <button class="rev-menu-btn" id="revMenuBtn">
                <i class="fa-solid fa-bars"></i>
            </button>

            <div class="rev-header-title">
                <h2>Website Reviews</h2>
                <p>Manage feedback shared by library members.</p>
            </div>

            <div class="rev-admin">

                <div class="rev-admin-icon">
                    <i class="fa-solid fa-user-shield"></i>
                </div>

                <div>
                    <strong>Admin</strong>
                    <small>Administrator</small>
                </div>

            </div>

        </header>


        <!-- Page Heading -->
        <section class="rev-welcome">

            <div>
                <h1>Manage Reviews</h1>
                <p>View, approve and manage user feedback.</p>
            </div>

        </section>


        <!-- Messages -->
        <?php if (isset($_GET["message"])): ?>

            <?php if ($_GET["message"] === "approved"): ?>

                <p class="review-message">
                    Review approved successfully!
                </p>

            <?php elseif ($_GET["message"] === "deleted"): ?>

                <p class="review-message">
                    Review deleted successfully!
                </p>

            <?php endif; ?>

        <?php endif; ?>


        <!-- Statistics -->
        <section class="rev-stats">

            <div class="rev-stat-card">

                <div class="rev-stat-icon green">
                    <i class="fa-solid fa-comments"></i>
                </div>

                <div>
                    <p>Total Reviews</p>
                    <h2 id="revTotal">
                        <?php echo $totalReviews; ?>
                    </h2>
                </div>

            </div>


            <div class="rev-stat-card">

                <div class="rev-stat-icon orange">
                    <i class="fa-solid fa-hourglass-half"></i>
                </div>

                <div>
                    <p>Pending Reviews</p>
                    <h2 id="revPending">
                        <?php echo $pendingReviews; ?>
                    </h2>
                </div>

            </div>


            <div class="rev-stat-card">

                <div class="rev-stat-icon blue">
                    <i class="fa-solid fa-circle-check"></i>
                </div>

                <div>
                    <p>Approved Reviews</p>
                    <h2 id="revApproved">
                        <?php echo $approvedReviews; ?>
                    </h2>
                </div>

            </div>


            <div class="rev-stat-card">

                <div class="rev-stat-icon purple">
                    <i class="fa-solid fa-star"></i>
                </div>

                <div>
                    <p>Average Rating</p>
                    <h2>
                        <?php echo $averageRating; ?>/5
                    </h2>
                </div>

            </div>

        </section>


        <!-- Review Management -->
        <section class="rev-panel">

            <div class="rev-panel-heading">

                <div>
                    <h3>Customer Feedback</h3>
                    <p>All reviews submitted by website users</p>
                </div>

            </div>


            <!-- Filters -->
            <div class="rev-filters">

                <div class="rev-search">

                    <i class="fa-solid fa-magnifying-glass"></i>

                    <input
                        type="text"
                        id="revSearch"
                        placeholder="Search by name or comment..."
                    >

                </div>


                <select id="revStatusFilter">

                    <option value="all">All Reviews</option>
                    <option value="approved">Approved</option>
                    <option value="pending">Pending</option>

                </select>


                <select id="revRatingFilter">

                    <option value="all">All Ratings</option>
                    <option value="5">5 Stars</option>
                    <option value="4">4 Stars</option>
                    <option value="3">3 Stars</option>
                    <option value="2">2 Stars</option>
                    <option value="1">1 Star</option>

                </select>

            </div>


            <!-- Reviews Table -->
            <div class="rev-table-wrap">

                <table class="rev-table">

                    <thead>

                        <tr>
                            <th>Member</th>
                            <th>Review</th>
                            <th>Rating</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>

                    </thead>


                    <tbody id="revTableBody">

                    <?php if (mysqli_num_rows($reviewsQuery) > 0): ?>

                        <?php while ($review = mysqli_fetch_assoc($reviewsQuery)): ?>

                            <?php

                            $name = $review["full_name"] ?? "Unknown User";
                            $email = $review["email"] ?? "";
                            $comment = $review["comment"] ?? "";

                            $rating = (int)$review["rating"];
                            $status = $review["status"];

                            $nameParts = explode(" ", trim($name));
                            $initials = "";

                            foreach (array_slice($nameParts, 0, 2) as $part) {
                                $initials .= substr($part, 0, 1);
                            }

                            $initials = strtoupper($initials);

                            ?>

                            <tr
                                data-status="<?php echo htmlspecialchars($status); ?>"
                                data-rating="<?php echo $rating; ?>"
                            >

                                <!-- Member -->
                                <td>

                                    <div class="rev-member">

                                        <div class="rev-avatar">
                                            <?php echo htmlspecialchars($initials); ?>
                                        </div>

                                        <div>

                                            <strong>
                                                <?php echo htmlspecialchars($name); ?>
                                            </strong>

                                            <small>
                                                <?php echo htmlspecialchars($email); ?>
                                            </small>

                                        </div>

                                    </div>

                                </td>


                                <!-- Review -->
                                <td class="rev-comment">

                                    <?php

                                    echo $comment !== ""
                                        ? nl2br(htmlspecialchars($comment))
                                        : "No comment provided.";

                                    ?>

                                </td>


                                <!-- Rating -->
                                <td>

                                    <span class="rev-stars">

                                        <?php
                                        echo str_repeat("★", $rating);
                                        echo str_repeat("☆", 5 - $rating);
                                        ?>

                                    </span>

                                </td>


                                <!-- Date -->
                                <td>

                                    <?php
                                    echo date(
                                        "d M Y",
                                        strtotime($review["created_at"])
                                    );
                                    ?>

                                </td>


                                <!-- Status -->
                                <td>

                                    <span class="rev-status <?php echo htmlspecialchars($status); ?>">
                                        <?php echo ucfirst(htmlspecialchars($status)); ?>
                                    </span>

                                </td>


                                <!-- Actions -->
                                <td>

                                    <?php if ($status === "pending"): ?>

                                        <form method="POST" action="manage-reviews.php">

                                            <input
                                                type="hidden"
                                                name="review_id"
                                                value="<?php echo (int)$review["id"]; ?>"
                                            >

                                            <input
                                                type="hidden"
                                                name="action"
                                                value="approve"
                                            >

                                            <button
                                                type="submit"
                                                class="rev-action approve"
                                                title="Approve"
                                            >
                                                <i class="fa-solid fa-check"></i>
                                            </button>

                                        </form>

                                    <?php endif; ?>


                                    <form
                                        method="POST"
                                        action="manage-reviews.php"
                                        onsubmit="return confirm('Are you sure you want to delete this review?');"
                                    >

                                        <input
                                            type="hidden"
                                            name="review_id"
                                            value="<?php echo (int)$review["id"]; ?>"
                                        >

                                        <input
                                            type="hidden"
                                            name="action"
                                            value="delete"
                                        >

                                        <button
                                            type="submit"
                                            class="rev-action delete"
                                            title="Delete"
                                        >
                                            <i class="fa-solid fa-trash"></i>
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="6">
                                No reviews have been submitted yet.
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>


                <p class="rev-empty" id="revEmpty" style="display:none;">
                    No reviews found.
                </p>

            </div>

        </section>


        <footer class="rev-footer">
            © 2026 BookNest Library Management System. All rights reserved.
        </footer>

    </main>

</div>


<script src="script.js"></script>

</body>
</html>
