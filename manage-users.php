<?php
session_start();
include "config.php";

// =========================================
// ADMIN ACCESS CHECK
// =========================================

if (
    !isset($_SESSION["user_id"]) ||
    !isset($_SESSION["user_role"]) ||
    strtolower($_SESSION["user_role"]) !== "admin"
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


// =========================================
// JSON RESPONSE FUNCTION
// =========================================

function userResponse($success, $message, $data = []) {
    header("Content-Type: application/json");

    echo json_encode([
        "success" => $success,
        "message" => $message,
        "data" => $data
    ]);

    exit;
}


// =========================================
// LOAD USERS
// =========================================

if (isset($_GET["action"]) && $_GET["action"] === "list") {

    // Get all registered library members
    $sql = "
        SELECT
            u.id,
            u.full_name,
            u.email,
            u.created_at,
            u.status,

            (
                SELECT COUNT(*)
                FROM borrowings b
                WHERE b.user_id = u.id
                AND b.status = 'borrowed'
            ) AS borrowed_count

        FROM users u
        WHERE u.role = 'user'
        ORDER BY u.id DESC
    ";

    $result = mysqli_query($conn, $sql);

    if (!$result) {
        userResponse(false, "Unable to load users: " . mysqli_error($conn));
    }

    $users = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $users[] = [
            "id" => (int)$row["id"],
            "full_name" => $row["full_name"],
            "email" => $row["email"],
            "created_at" => $row["created_at"],
            "status" => $row["status"],
            "borrowed_count" => (int)$row["borrowed_count"]
        ];
    }


    // Total members
    $totalQuery = mysqli_query(
        $conn,
        "SELECT COUNT(*) AS total FROM users WHERE role = 'user'"
    );

    $totalMembers = (int)mysqli_fetch_assoc($totalQuery)["total"];


    // Active and inactive accounts
    $activeQuery = mysqli_query(
        $conn,
        "SELECT
            SUM(status = 'active') AS active_count,
            SUM(status = 'inactive') AS inactive_count
         FROM users
         WHERE role = 'user'"
    );

    $statusStats = mysqli_fetch_assoc($activeQuery);

    $activeMembers = (int)($statusStats["active_count"] ?? 0);
    $inactiveMembers = (int)($statusStats["inactive_count"] ?? 0);


    // Active users who currently have borrowed books
    $borrowersQuery = mysqli_query(
        $conn,
        "SELECT COUNT(DISTINCT u.id) AS total
         FROM users u
         INNER JOIN borrowings b ON b.user_id = u.id
         WHERE u.role = 'user'
         AND u.status = 'active'
         AND b.status = 'borrowed'"
    );

    $activeBorrowers = (int)mysqli_fetch_assoc($borrowersQuery)["total"];


    userResponse(true, "Users loaded successfully.", [
        "users" => $users,
        "stats" => [
            "totalMembers" => $totalMembers,
            "activeMembers" => $activeMembers,
            "inactiveMembers" => $inactiveMembers,
            "activeBorrowers" => $activeBorrowers
        ]
    ]);
}


// =========================================
// CHANGE USER ACCOUNT STATUS
// =========================================

if (isset($_GET["action"]) && $_GET["action"] === "toggle") {

    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        userResponse(false, "Invalid request method.");
    }

    $input = json_decode(file_get_contents("php://input"), true);

    $userId = (int)($input["id"] ?? 0);
    $newStatus = $input["status"] ?? "";

    if ($userId <= 0) {
        userResponse(false, "Invalid user ID.");
    }

    if (!in_array($newStatus, ["active", "inactive"], true)) {
        userResponse(false, "Invalid account status.");
    }


    // Only regular user accounts can be changed.
    // Administrator accounts are protected.
    $checkStmt = mysqli_prepare(
        $conn,
        "SELECT id FROM users WHERE id = ? AND role = 'user'"
    );

    mysqli_stmt_bind_param($checkStmt, "i", $userId);
    mysqli_stmt_execute($checkStmt);

    $checkResult = mysqli_stmt_get_result($checkStmt);

    if (mysqli_num_rows($checkResult) === 0) {
        userResponse(false, "User not found or cannot be modified.");
    }

    mysqli_stmt_close($checkStmt);


    // Update account status
    $updateStmt = mysqli_prepare(
        $conn,
        "UPDATE users SET status = ? WHERE id = ? AND role = 'user'"
    );

    mysqli_stmt_bind_param($updateStmt, "si", $newStatus, $userId);

    if (mysqli_stmt_execute($updateStmt)) {

        mysqli_stmt_close($updateStmt);

        userResponse(
            true,
            "User account status updated successfully."
        );

    } else {

        $error = mysqli_stmt_error($updateStmt);
        mysqli_stmt_close($updateStmt);

        userResponse(false, "Unable to update status: " . $error);
    }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Users | BookNest Admin</title>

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

            <a href="manage-users.php" class="side-link active">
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
                <p>Manage your library members and accounts.</p>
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
                    <h2>Manage Users</h2>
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
        <div class="dashboard-content manage-users-content">


            <!-- WELCOME BANNER -->
            <section class="manage-users-welcome">

                <div>
                    <span>MEMBER MANAGEMENT</span>

                    <h1>Manage Your Members</h1>

                    <p>
                        View registered users, check their library
                        activities and manage account status.
                    </p>
                </div>

                <div class="manage-users-icon">
                    <i class="fa-solid fa-users"></i>
                </div>

            </section>


            <!-- STATISTICS -->
            <section class="admin-stats">

                <div class="admin-stat-card">
                    <div class="admin-stat-top">
                        <span>Total Members</span>
                        <i class="fa-solid fa-users"></i>
                    </div>

                    <h2 id="totalMembers">6</h2>
                    <small>Registered library users</small>
                </div>


                <div class="admin-stat-card">
                    <div class="admin-stat-top">
                        <span>Active Accounts</span>
                        <i class="fa-solid fa-user-check"></i>
                    </div>

                    <h2 id="activeMembers">5</h2>
                    <small>Currently active</small>
                </div>


                <div class="admin-stat-card">
                    <div class="admin-stat-top">
                        <span>Inactive Accounts</span>
                        <i class="fa-solid fa-user-slash"></i>
                    </div>

                    <h2 id="inactiveMembers">1</h2>
                    <small>Currently inactive</small>
                </div>


                <div class="admin-stat-card">
                    <div class="admin-stat-top">
                        <span>Active Borrowers</span>
                        <i class="fa-solid fa-book-open"></i>
                    </div>

                    <h2 id="activeBorrowers">4</h2>
                    <small>Users with borrowed books</small>
                </div>

            </section>


            <!-- USERS TABLE -->
            <section class="admin-panel users-panel">

                <div class="manage-users-heading">

                    <div>
                        <span class="section-label">COMMUNITY MANAGEMENT</span>
                        <h2>Registered Members</h2>
                        <p>View and manage all library accounts.</p>
                    </div>

                    <span class="members-count">
                        <i class="fa-solid fa-users"></i>
                        Library Members
                    </span>

                </div>


                <!-- SEARCH AND FILTER -->
                <div class="users-filters">

                    <div class="admin-table-search users-search">
                        <i class="fa-solid fa-magnifying-glass"></i>

                        <input
                            type="text"
                            id="userSearch"
                            placeholder="Search by name or email..."
                        >
                    </div>

                    <select id="userStatusFilter" class="user-filter-select">
                        <option value="all">All Accounts</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>

                </div>


                <!-- TABLE -->
                <div class="admin-table-wrapper">

                    <table class="admin-table users-table">

                        <thead>
                            <tr>
                                <th>Member</th>
                                <th>Email Address</th>
                                <th>Join Date</th>
                                <th>Borrowed</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody id="usersTableBody"></tbody>

                    </table>

                    <p class="admin-empty-message" id="userEmptyMessage" hidden>
                        No users found.
                    </p>

                </div>


                <div class="users-table-footer">
                    <span id="usersCountText">Showing 6 members</span>
                    <span>BookNest Members</span>
                </div>

            </section>


            <!-- USER DETAILS MODAL -->
            <div class="user-modal-overlay" id="userModal" hidden>

                <div class="user-modal">

                    <div class="user-modal-header">

                        <div>
                            <span class="section-label">MEMBER INFORMATION</span>
                            <h2>User Profile</h2>
                        </div>

                        <button type="button" class="modal-close" id="closeUserModal" aria-label="Close">
                            <i class="fa-solid fa-xmark"></i>
                        </button>

                    </div>


                    <div class="user-profile-preview">

                        <div class="user-profile-avatar" id="modalAvatar">SA</div>

                        <div>
                            <h3 id="modalUserName">Sarah Ahmed</h3>
                            <p id="modalUserEmail">sarah@example.com</p>
                            <span class="profile-member-tag">Library Member</span>
                        </div>

                    </div>


                    <div class="user-details-grid">

                        <div>
                            <span>Member ID</span>
                            <strong id="modalUserId">#1</strong>
                        </div>

                        <div>
                            <span>Registration Date</span>
                            <strong id="modalJoinDate">10 Nov 2026</strong>
                        </div>

                        <div>
                            <span>Borrowed Books</span>
                            <strong id="modalBorrowed">2</strong>
                        </div>

                        <div>
                            <span>Account Status</span>
                            <strong id="modalStatus">Active</strong>
                        </div>

                    </div>


                    <button type="button" class="user-modal-close-btn" id="doneUserModal">
                        Close Profile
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
