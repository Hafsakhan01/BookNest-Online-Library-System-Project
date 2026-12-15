<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Borrow Requests | BookNest Admin</title>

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

            <a href="borrow-requests.php" class="side-link active">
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
                <p>Manage all library borrowing activities.</p>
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
                    <h2>Borrow Requests</h2>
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
        <div class="dashboard-content borrow-page-content">


            <!-- WELCOME -->
            <section class="borrow-welcome">

                <div>
                    <span>LIBRARY TRANSACTIONS</span>

                    <h1>Manage Borrow Requests</h1>

                    <p>
                        Review student requests, approve borrowing,
                        reject requests and manage book returns.
                    </p>
                </div>

                <div class="borrow-welcome-icon">
                    <i class="fa-solid fa-book-open"></i>
                </div>

            </section>


            <!-- STATISTICS -->
            <section class="admin-stats">

                <div class="admin-stat-card">
                    <div class="admin-stat-top">
                        <span>Pending Requests</span>
                        <i class="fa-solid fa-clock"></i>
                    </div>

                    <h2 id="pendingRequests">3</h2>
                    <small>Waiting for approval</small>
                </div>


                <div class="admin-stat-card">
                    <div class="admin-stat-top">
                        <span>Approved Requests</span>
                        <i class="fa-solid fa-circle-check"></i>
                    </div>

                    <h2 id="approvedRequests">1</h2>
                    <small>Approved by admin</small>
                </div>


                <div class="admin-stat-card">
                    <div class="admin-stat-top">
                        <span>Currently Borrowed</span>
                        <i class="fa-solid fa-book-open-reader"></i>
                    </div>

                    <h2 id="borrowedRequests">2</h2>
                    <small>Books with members</small>
                </div>


                <div class="admin-stat-card">
                    <div class="admin-stat-top">
                        <span>Returned Books</span>
                        <i class="fa-solid fa-rotate-left"></i>
                    </div>

                    <h2 id="returnedRequests">2</h2>
                    <small>Successfully returned</small>
                </div>

            </section>


            <!-- REQUEST MANAGEMENT -->
            <section class="admin-panel borrow-request-panel">

                <div class="borrow-heading">

                    <div>
                        <span class="section-label">REQUEST MANAGEMENT</span>
                        <h2>All Borrow Requests</h2>

                        <p>
                            Review and manage book borrowing
                            requests from library members.
                        </p>
                    </div>

                    <span class="borrow-management-tag">
                        <i class="fa-solid fa-list-check"></i>
                        Request Records
                    </span>

                </div>


                <!-- SEARCH AND FILTER -->
                <div class="borrow-filters">

                    <div class="admin-table-search borrow-search">
                        <i class="fa-solid fa-magnifying-glass"></i>

                        <input
                            type="text"
                            id="borrowSearch"
                            placeholder="Search member or book..."
                        >
                    </div>

                    <select id="borrowStatusFilter" class="borrow-filter-select">

                        <option value="all">All Requests</option>
                        <option value="pending">Pending</option>
                        <option value="approved">Approved</option>
                        <option value="borrowed">Borrowed</option>
                        <option value="returned">Returned</option>
                        <option value="rejected">Rejected</option>

                    </select>

                </div>


                <!-- REQUEST TABLE -->
                <div class="admin-table-wrapper">

                    <table class="admin-table borrow-table">

                        <thead>
                            <tr>
                                <th>Member</th>
                                <th>Book Title</th>
                                <th>Request Date</th>
                                <th>Due Date</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody id="borrowTableBody"></tbody>

                    </table>

                    <p class="admin-empty-message" id="borrowEmptyMessage" hidden>
                        No matching borrowing requests found.
                    </p>

                </div>


                <div class="borrow-table-footer">
                    <span id="borrowCountText">Showing 8 requests</span>
                    <span>BookNest Transactions</span>
                </div>

            </section>


            <!-- BORROWING PROCESS INFORMATION -->
            <section class="borrow-process-section">

                <div class="admin-section-heading">

                    <div>
                        <span class="section-label">HOW IT WORKS</span>
                        <h2>Borrowing Process</h2>
                    </div>

                </div>


                <div class="borrow-process-grid">

                    <div class="borrow-process-card">
                        <div class="process-number">01</div>
                        <i class="fa-solid fa-file-circle-plus"></i>
                        <h3>Request Received</h3>
                        <p>Student submits a request for a book.</p>
                    </div>


                    <div class="borrow-process-card">
                        <div class="process-number">02</div>
                        <i class="fa-solid fa-clipboard-check"></i>
                        <h3>Admin Approval</h3>
                        <p>Admin reviews and approves the request.</p>
                    </div>


                    <div class="borrow-process-card">
                        <div class="process-number">03</div>
                        <i class="fa-solid fa-book-open-reader"></i>
                        <h3>Book Borrowed</h3>
                        <p>Approved book is issued to the student.</p>
                    </div>


                    <div class="borrow-process-card">
                        <div class="process-number">04</div>
                        <i class="fa-solid fa-rotate-left"></i>
                        <h3>Book Returned</h3>
                        <p>Admin records the returned book.</p>
                    </div>

                </div>

            </section>


            <!-- REQUEST DETAILS MODAL -->
            <div class="borrow-modal-overlay" id="borrowModal" hidden>

                <div class="borrow-modal">

                    <div class="borrow-modal-header">

                        <div>
                            <span class="section-label">TRANSACTION INFORMATION</span>
                            <h2>Request Details</h2>
                        </div>

                        <button type="button" id="closeBorrowModal" class="modal-close" aria-label="Close">
                            <i class="fa-solid fa-xmark"></i>
                        </button>

                    </div>


                    <div class="borrow-detail-list">

                        <div>
                            <span>Request ID</span>
                            <strong id="detailRequestId">#1</strong>
                        </div>

                        <div>
                            <span>Member Name</span>
                            <strong id="detailMember">Sarah Ahmed</strong>
                        </div>

                        <div>
                            <span>Book Title</span>
                            <strong id="detailBook">Atomic Habits</strong>
                        </div>

                        <div>
                            <span>Request Date</span>
                            <strong id="detailRequestDate">20 Nov 2026</strong>
                        </div>

                        <div>
                            <span>Due Date</span>
                            <strong id="detailDueDate">30 Nov 2026</strong>
                        </div>

                        <div>
                            <span>Current Status</span>
                            <strong id="detailStatus">Pending</strong>
                        </div>

                    </div>

                    <button type="button" class="borrow-modal-close-btn" id="doneBorrowModal">
                        Close Details
                    </button>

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
