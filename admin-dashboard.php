
<?php
session_start();
require_once "config.php";

if (!isset($_SESSION['user_id']) || ($_SESSION['user_role'] ?? '') !== 'admin') {
    header("Location: login.php");
    exit;
}

// Dashboard statistics
$totalBooks = mysqli_fetch_assoc(mysqli_query(
    $conn,
    "SELECT COALESCE(SUM(total_copies), 0) AS total FROM books"
))['total'];

$totalUsers = mysqli_fetch_assoc(mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM users WHERE role = 'user'"
))['total'];

$borrowedBooks = mysqli_fetch_assoc(mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM borrowings WHERE status = 'borrowed'"
))['total'];

$pendingRequests = mysqli_fetch_assoc(mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM borrowings WHERE status = 'pending'"
))['total'];

// Recent borrow requests
$recentBorrowings = mysqli_query(
    $conn,
    "SELECT borrowings.*, users.full_name, books.title
     FROM borrowings
     INNER JOIN users ON borrowings.user_id = users.id
     INNER JOIN books ON borrowings.book_id = books.id
     ORDER BY borrowings.requested_at DESC
     LIMIT 5"
);

// Recent registered members
$recentMembers = mysqli_query(
    $conn,
    "SELECT full_name, email
     FROM users
     WHERE role = 'user'
     ORDER BY id DESC
     LIMIT 5"
);

// Book inventory
$dashboardBooks = mysqli_query(
    $conn,
    "SELECT books.title, books.author, categories.name AS category,
            books.total_copies, books.available_copies
     FROM books
     LEFT JOIN categories ON books.category_id = categories.id
     ORDER BY books.id DESC"
);

// Dashboard categories
$dashboardCategories = mysqli_query(
    $conn,
    "SELECT name, icon FROM categories ORDER BY id DESC"
);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard | BookNest</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <link rel="stylesheet" href="admin-dashboard.css">
</head>

<body class="dashboard-page">

<div class="dashboard-wrapper">

    <!-- ADMIN SIDEBAR -->
    <aside class="dashboard-sidebar" id="dashboardSidebar">

        <a href="index.php" class="logo dashboard-logo">
            <i class="fa-solid fa-book-open-reader"></i>
            BookNest<span>.</span>
        </a>

        <div class="sidebar-label">ADMIN MENU</div>

        <nav class="dashboard-nav">

            <a href="#adminOverview" class="side-link active">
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

            <a href="manage-categories.php" class="side-link">
    <i class="fa-solid fa-layer-group"></i>
    <span>Categories</span>
</a>

            <a href="manage-reviews.php" class="side-link">
                <i class="fa-solid fa-star"></i>
                <span>Website Reviews</span>
            </a>
<a href="admin-reports.php" class="side-link">
    <i class="fa-solid fa-chart-line"></i>
    <span>Reports & Analytics</span>
</a>
<a href="admin-settings.php" class="side-link">
    <i class="fa-solid fa-gear"></i>
    <span>Settings</span>
</a>

        </nav>


        <div class="sidebar-bottom">

            <div class="sidebar-help">
                <i class="fa-solid fa-shield-halved"></i>
                <h4>Administrator</h4>
                <p>Manage your library operations from one place.</p>
            </div>

            <a href="index.php" class="side-link logout-link">
                <i class="fa-solid fa-right-from-bracket"></i>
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
                    <h2>Admin Dashboard</h2>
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


        <!-- ADMIN CONTENT -->
        <div class="dashboard-content">


            <!-- WELCOME BANNER -->
            <section class="admin-welcome" id="adminOverview">

                <div>
                    <span>ADMINISTRATION PANEL</span>

                    <h1>Welcome, Administrator!</h1>

                    <p>
                        Manage books, members and library activities
                        through your BookNest control panel.
                    </p>
                </div>

                <div class="admin-welcome-icon">
                    <i class="fa-solid fa-book-open-reader"></i>
                </div>

            </section>


           
<!-- STATISTICS -->
<section class="admin-stats">

    <div class="admin-stat-card">
        <div class="admin-stat-top">
            <span>Total Books</span>
            <i class="fa-solid fa-book"></i>
        </div>
        <h2><?php echo number_format($totalBooks); ?></h2>
        <small>Total book copies</small>
    </div>

    <div class="admin-stat-card">
        <div class="admin-stat-top">
            <span>Registered Users</span>
            <i class="fa-solid fa-users"></i>
        </div>
        <h2><?php echo number_format($totalUsers); ?></h2>
        <small>Library members</small>
    </div>

    <div class="admin-stat-card">
        <div class="admin-stat-top">
            <span>Borrowed Books</span>
            <i class="fa-solid fa-book-open"></i>
        </div>
        <h2><?php echo number_format($borrowedBooks); ?></h2>
        <small>Currently borrowed</small>
    </div>

    <div class="admin-stat-card">
        <div class="admin-stat-top">
            <span>Pending Requests</span>
            <i class="fa-solid fa-clock"></i>
        </div>
        <h2 id="pendingCount"><?php echo number_format($pendingRequests); ?></h2>
        <small>Waiting for approval</small>
    </div>

</section>


            <!-- QUICK ACTIONS -->
            <section class="admin-quick-section">

                <div class="admin-section-heading">

                    <div>
                        <span class="section-label">QUICK MANAGEMENT</span>
                        <h2>Quick Actions</h2>
                    </div>

                </div>


                <div class="admin-actions-grid">

                    <a href="manage-books.php" class="admin-action-card">
                        <i class="fa-solid fa-plus"></i>
                        <span>Add New Book</span>
                        <small>Manage your collection</small>
                    </a>

                   <a href="manage-users.php" class="admin-action-card">
                        <i class="fa-solid fa-user-plus"></i>
                        <span>View Users</span>
                        <small>Manage library members</small>
                    </a>

                    <a href="borrow-requests.php" class="admin-action-card">
                        <i class="fa-solid fa-clipboard-check"></i>
                        <span>Review Requests</span>
                        <small>Check pending borrowing</small>
                    </a>

                    <a href="manage-reviews.php" class="side-link">
    <i class="fa-solid fa-star"></i>
    <span>Website Reviews</span>
</a>
                </div>

            </section>


            <!-- BOOK INVENTORY -->
            <section class="admin-panel" id="inventory">

                <div class="admin-section-heading">

                    <div>
                        <span class="section-label">LIBRARY COLLECTION</span>
                        <h2>Book Inventory</h2>
                    </div>

                    <button class="admin-add-btn" id="addBookBtn">
                        <i class="fa-solid fa-plus"></i>
                        Add Book
                    </button>

                </div>


                <div class="admin-table-search">
                    <i class="fa-solid fa-magnifying-glass"></i>

                    <input
                        type="text"
                        id="adminBookSearch"
                        placeholder="Search by book name or author..."
                    >
                </div>


                <div class="admin-table-wrapper">

                    <table class="admin-table" id="bookTable">

                        <thead>
                            <tr>
                                <th>Book Title</th>
                                <th>Author</th>
                                <th>Category</th>
                                <th>Copies</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                       
<tbody>
    <?php if ($dashboardBooks && mysqli_num_rows($dashboardBooks) > 0): ?>
        <?php while ($book = mysqli_fetch_assoc($dashboardBooks)): ?>
            <?php
                $available = (int)$book['available_copies'];
                $total = (int)$book['total_copies'];
                $statusClass = $available > 0 ? 'available' : 'unavailable';
                $statusText = $available > 0 ? 'Available' : 'Unavailable';
            ?>
            <tr>
                <td><?php echo htmlspecialchars($book['title']); ?></td>
                <td><?php echo htmlspecialchars($book['author']); ?></td>
                <td><?php echo htmlspecialchars($book['category'] ?? 'Uncategorized'); ?></td>
                <td><?php echo $available . ' / ' . $total; ?></td>
                <td>
                    <span class="table-status <?php echo $statusClass; ?>">
                        <?php echo $statusText; ?>
                    </span>
                </td>
            </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr>
            <td colspan="5" style="text-align:center;">No books found.</td>
        </tr>
    <?php endif; ?>
</tbody>


                    </table>

                    <p class="admin-empty-message" id="bookEmptyMessage" hidden>
                        No matching books found.
                    </p>

                </div>

            </section>


           
<!-- BORROW REQUESTS -->
<section class="admin-panel" id="requests">

    <div class="admin-section-heading">
        <div>
            <span class="section-label">USER ACTIVITY</span>
            <h2>Recent Borrow Requests</h2>
        </div>

        <span class="request-counter">
            <?php echo number_format($pendingRequests); ?> Pending
        </span>
    </div>

    <div class="admin-table-wrapper">

        <table class="admin-table" id="requestTable">

            <thead>
                <tr>
                    <th>Member</th>
                    <th>Book</th>
                    <th>Request Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>

                <?php if ($recentBorrowings && mysqli_num_rows($recentBorrowings) > 0): ?>

                    <?php while ($request = mysqli_fetch_assoc($recentBorrowings)): ?>

                        <?php
                        $status = $request['status'] ?? 'pending';
                        $statusClass = ($status === 'pending') ? 'pending-status' : '';
                        ?>

                        <tr>
                            <td>
                                <?php echo htmlspecialchars($request['full_name']); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($request['title']); ?>
                            </td>

                            <td>
                                <?php echo date('d M Y', strtotime($request['requested_at'])); ?>
                            </td>

                            <td>
                                <span class="table-status <?php echo $statusClass; ?>">
                                    <?php echo htmlspecialchars(ucfirst($status)); ?>
                                </span>
                            </td>

                            <td>
                                <a href="borrow-requests.php" class="dashboard-view-all">
                                    View
                                </a>
                            </td>
                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="5" style="text-align:center;">
                            No borrow requests found.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</section>



           
<!-- REGISTERED USERS -->
<section class="admin-panel" id="members">

    <div class="admin-section-heading">

        <div>
            <span class="section-label">COMMUNITY</span>
            <h2>Recent Members</h2>
        </div>

        <span class="members-count">
            Total: <?php echo number_format($totalUsers); ?>
        </span>

    </div>

    <div class="member-list">

        <?php if ($recentMembers && mysqli_num_rows($recentMembers) > 0): ?>

            <?php while ($member = mysqli_fetch_assoc($recentMembers)): ?>

                <?php
                $memberName = $member['full_name'] ?? 'User';
                $initials = strtoupper(substr($memberName, 0, 2));
                ?>

                <div class="member-row">

                    <div class="member-avatar">
                        <?php echo htmlspecialchars($initials); ?>
                    </div>

                    <div class="member-info">
                        <strong>
                            <?php echo htmlspecialchars($memberName); ?>
                        </strong>

                        <small>
                            <?php echo htmlspecialchars($member['email']); ?>
                        </small>
                    </div>

                    <span class="member-status">Registered</span>

                </div>

            <?php endwhile; ?>

        <?php else: ?>

            <p class="admin-empty-message">
                No registered members found.
            </p>

        <?php endif; ?>

    </div>

</section>



            <!-- CATEGORY MANAGEMENT -->
            <section class="admin-panel" id="categories">

                <div class="admin-section-heading">

                    <div>
                        <span class="section-label">ORGANIZE COLLECTION</span>
                        <h2>Book Categories</h2>
                    </div>

                   <a href="manage-categories.php" class="side-link">
    <i class="fa-solid fa-layer-group"></i>
    <span>Add Categories</span>
</a>

                </div>


                <div class="admin-category-grid">

                    <div class="admin-category-card">
                        <i class="fa-solid fa-feather-pointed"></i>
                        <strong>Fiction</strong>
                    </div>

                    <div class="admin-category-card">
                        <i class="fa-solid fa-chart-line"></i>
                        <strong>Business</strong>
                    </div>

                    <div class="admin-category-card">
                        <i class="fa-solid fa-flask"></i>
                        <strong>Science</strong>
                    </div>

                    <div class="admin-category-card">
                        <i class="fa-solid fa-brain"></i>
                        <strong>Self Help</strong>
                    </div>

                </div>

            </section>


          
<!-- WEBSITE REVIEWS -->
<section class="admin-panel" id="reviews">

    <div class="admin-section-heading">

        <div>
            <span class="section-label">USER EXPERIENCE</span>
            <h2>Website Reviews</h2>
            <p>View and manage feedback submitted by library members.</p>
        </div>

        <a href="manage-reviews.php" class="dashboard-view-all">
            Manage All Reviews
            <i class="fa-solid fa-arrow-right"></i>
        </a>

    </div>

</section>


          
<!-- REPORTS -->
<section class="admin-panel" id="reports">

    <div class="admin-section-heading">

        <div>
            <span class="section-label">LIBRARY ANALYTICS</span>
            <h2>Library Overview</h2>
        </div>

        <i class="fa-solid fa-chart-pie panel-heading-icon"></i>

    </div>

    <div class="admin-report-grid">

        <div>
            <span>Total Inventory</span>
            <strong><?php echo number_format($totalBooks); ?></strong>
            <small>Total book copies in library</small>
        </div>

        <div>
            <span>Active Borrowings</span>
            <strong><?php echo number_format($borrowedBooks); ?></strong>
            <small>Currently issued books</small>
        </div>

        <div>
            <span>Registered Members</span>
            <strong><?php echo number_format($totalUsers); ?></strong>
            <small>Actual registered members</small>
        </div>

    </div>

</section>


            <!-- FOOTER -->
            <footer class="dashboard-footer">

                <p>© 2026 BookNest. All Rights Reserved.</p>

                <a href="index.php">
                    Visit Website <i class="fa-solid fa-arrow-up-right-from-square"></i>
                </a>

            </footer>

        </div>

    </main>

</div>


<script src="script.js"></script>

</body>
</html>
