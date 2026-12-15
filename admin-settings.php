<?php
// =========================================
// BOOKNEST ADMIN SETTINGS - DATABASE BACKEND
// =========================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "config.php";

// Admin access protection
if (
    !isset($_SESSION['user_id']) ||
    !isset($_SESSION['user_role']) ||
    $_SESSION['user_role'] !== 'admin'
) {
    if (isset($_GET['action'])) {
        header("Content-Type: application/json");
        http_response_code(403);
        echo json_encode([
            "success" => false,
            "message" => "Admin access required."
        ]);
        exit;
    }

    header("Location: login.php");
    exit;
}

// JSON response helper
function settingsResponse($success, $message, $data = null) {
    header("Content-Type: application/json");
    echo json_encode([
        "success" => $success,
        "message" => $message,
        "data" => $data
    ]);
    exit;
}

// Create settings table automatically
$createTable = "
CREATE TABLE IF NOT EXISTS site_settings (
    setting_key VARCHAR(100) PRIMARY KEY,
    setting_value TEXT
)";

$conn->query($createTable);

// =========================================
// LOAD SETTINGS
// =========================================

if (isset($_GET['action']) && $_GET['action'] === 'load') {

    $adminId = (int) $_SESSION['user_id'];

    $stmt = $conn->prepare("
        SELECT id, full_name, email, phone, password_hash
        FROM users
        WHERE id = ? AND role = 'admin'
        LIMIT 1
    ");

    $stmt->bind_param("i", $adminId);
    $stmt->execute();

    $result = $stmt->get_result();
    $admin = $result->fetch_assoc();
    $stmt->close();

    if (!$admin) {
        settingsResponse(false, "Admin account not found.");
    }

    $settings = [];

    $result = $conn->query("
        SELECT setting_key, setting_value
        FROM site_settings
    ");

    while ($row = $result->fetch_assoc()) {
        $settings[$row['setting_key']] = $row['setting_value'];
    }

    settingsResponse(true, "Settings loaded successfully.", [
        "profile" => [
            "name" => $admin['full_name'],
            "email" => $admin['email'],
            "phone" => $admin['phone']
        ],
        "website" => [
            "libraryName" => $settings['libraryName'] ?? 'BookNest',
            "libraryEmail" => $settings['libraryEmail'] ?? 'info@booknest.com',
            "libraryDescription" => $settings['libraryDescription'] ?? 'BookNest is an online library where readers can explore and borrow books.'
        ],
        "preferences" => [
            "registration" => $settings['registration'] ?? '1',
            "reviews" => $settings['reviews'] ?? '1',
            "notifications" => $settings['notifications'] ?? '1'
        ]
    ]);
}

// =========================================
// SAVE SETTINGS
// =========================================

if (isset($_GET['action']) && $_GET['action'] === 'save') {

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        settingsResponse(false, "Invalid request method.");
    }

    $data = json_decode(file_get_contents("php://input"), true);

    if (!is_array($data)) {
        settingsResponse(false, "Invalid data received.");
    }

    $adminId = (int) $_SESSION['user_id'];

    $name = trim($data['adminName'] ?? '');
    $email = trim($data['adminEmail'] ?? '');
    $phone = trim($data['adminPhone'] ?? '');

    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        settingsResponse(false, "Please enter a valid name and email.");
    }

    // Update admin profile
    $stmt = $conn->prepare("
        UPDATE users
        SET full_name = ?, email = ?, phone = ?
        WHERE id = ? AND role = 'admin'
    ");

    $stmt->bind_param("sssi", $name, $email, $phone, $adminId);

    if (!$stmt->execute()) {
        $stmt->close();
        settingsResponse(false, "Could not update admin profile.");
    }

    $stmt->close();

    // Change password only if a new password was entered
    $newPassword = $data['newPassword'] ?? '';
    $currentPassword = $data['currentPassword'] ?? '';
    $confirmPassword = $data['confirmPassword'] ?? '';

    if ($newPassword !== '') {

        if ($currentPassword === '') {
            settingsResponse(false, "Enter your current password.");
        }

        if (strlen($newPassword) < 8) {
            settingsResponse(false, "New password must be at least 8 characters.");
        }

        if ($newPassword !== $confirmPassword) {
            settingsResponse(false, "New passwords do not match.");
        }

        $stmt = $conn->prepare("
            SELECT password_hash FROM users
            WHERE id = ? AND role = 'admin'
            LIMIT 1
        ");

        $stmt->bind_param("i", $adminId);
        $stmt->execute();

        $result = $stmt->get_result();
        $account = $result->fetch_assoc();
        $stmt->close();

        if (!$account || !password_verify($currentPassword, $account['password_hash'])) {
            settingsResponse(false, "Current password is incorrect.");
        }

        $newHash = password_hash($newPassword, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("
            UPDATE users SET password_hash = ?
            WHERE id = ? AND role = 'admin'
        ");

        $stmt->bind_param("si", $newHash, $adminId);
        $stmt->execute();
        $stmt->close();
    }

    // Save website information and preferences
    $values = [
        "libraryName" => trim($data['libraryName'] ?? 'BookNest'),
        "libraryEmail" => trim($data['libraryEmail'] ?? ''),
        "libraryDescription" => trim($data['libraryDescription'] ?? ''),
        "registration" => !empty($data['registrationToggle']) ? '1' : '0',
        "reviews" => !empty($data['reviewsToggle']) ? '1' : '0',
        "notifications" => !empty($data['notificationsToggle']) ? '1' : '0'
    ];

    $stmt = $conn->prepare("
        INSERT INTO site_settings (setting_key, setting_value)
        VALUES (?, ?)
        ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)
    ");

    foreach ($values as $key => $value) {
        $stmt->bind_param("ss", $key, $value);

        if (!$stmt->execute()) {
            $stmt->close();
            settingsResponse(false, "Could not save website settings.");
        }
    }

    $stmt->close();

    // Update session name
    $_SESSION['user_name'] = $name;
    $_SESSION['user_email'] = $email;

    settingsResponse(true, "Settings saved successfully.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BookNest | Admin Settings</title>

    <link rel="stylesheet" href="admin-settings.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>

<div class="settings-layout">

    <aside class="settings-sidebar" id="settingsSidebar">

        <div class="settings-brand">
            <i class="fa-solid fa-book-open"></i>
            <span>BookNest</span>
        </div>

        <div class="settings-admin">
            <div class="settings-avatar">A</div>
            <div>
                <h3>Administrator</h3>
                <p>Library Manager</p>
            </div>
        </div>

        <p class="settings-menu-title">MAIN MENU</p>

        <nav class="settings-navigation">
            <a href="admin-dashboard.php" class="settings-link">
                <i class="fa-solid fa-gauge-high"></i>
                <span>Dashboard</span>
            </a>

            <a href="manage-books.php" class="settings-link">
                <i class="fa-solid fa-book"></i>
                <span>Manage Books</span>
            </a>

            <a href="manage-users.php" class="settings-link">
                <i class="fa-solid fa-users"></i>
                <span>Manage Users</span>
            </a>

            <a href="borrow-requests.php" class="settings-link">
                <i class="fa-solid fa-hand-holding"></i>
                <span>Borrow Requests</span>
            </a>

            <a href="manage-categories.php" class="settings-link">
                <i class="fa-solid fa-layer-group"></i>
                <span>Add Categories</span>
            </a>

            <a href="manage-reviews.php" class="settings-link">
                <i class="fa-solid fa-star"></i>
                <span>Website Reviews</span>
            </a>

            <a href="admin-reports.php" class="settings-link">
                <i class="fa-solid fa-chart-pie"></i>
                <span>Reports & Analytics</span>
            </a>

            <a href="admin-settings.php" class="settings-link active">
                <i class="fa-solid fa-gear"></i>
                <span>Settings</span>
            </a>
        </nav>

        <a href="login.php" class="settings-logout">
            <i class="fa-solid fa-right-from-bracket"></i>
            Logout
        </a>

    </aside>


    <main class="settings-main">

        <header class="settings-header">
            <div class="settings-header-left">
                <button id="settingsMenuBtn" class="settings-menu-btn">
                    <i class="fa-solid fa-bars"></i>
                </button>

                <div>
                    <h1>Settings</h1>
                    <p>Manage your account and library preferences.</p>
                </div>
            </div>

            <div class="settings-header-profile">
                <div class="settings-small-avatar">A</div>
                <span>Admin</span>
            </div>
        </header>


        <section class="settings-welcome">
            <div>
                <span>BOOKNEST ADMIN PANEL</span>
                <h2>Account & Website Settings</h2>
                <p>Control your profile, security and library configuration.</p>
            </div>
            <i class="fa-solid fa-sliders"></i>
        </section>


        <form id="settingsForm">

            <!-- PROFILE SETTINGS -->
            <section class="settings-card">

                <div class="settings-card-heading">
                    <div class="settings-heading-icon">
                        <i class="fa-solid fa-user"></i>
                    </div>
                    <div>
                        <h2>Admin Profile</h2>
                        <p>Manage your administrator information.</p>
                    </div>
                </div>

                <div class="settings-form-grid">

                    <div class="settings-field">
                        <label for="adminName">Full Name</label>
                        <input type="text" id="adminName" value="Administrator" required>
                    </div>

                    <div class="settings-field">
                        <label for="adminEmail">Email Address</label>
                        <input type="email" id="adminEmail" value="admin@booknest.com" required>
                    </div>

                    <div class="settings-field">
                        <label for="adminPhone">Phone Number</label>
                        <input type="tel" id="adminPhone" placeholder="Enter phone number">
                    </div>

                    <div class="settings-field">
                        <label for="adminRole">Account Role</label>
                        <input type="text" id="adminRole" value="Administrator" readonly>
                    </div>

                </div>
            </section>


            <!-- PASSWORD SETTINGS -->
            <section class="settings-card">

                <div class="settings-card-heading">
                    <div class="settings-heading-icon">
                        <i class="fa-solid fa-lock"></i>
                    </div>
                    <div>
                        <h2>Change Password</h2>
                        <p>Update your account password.</p>
                    </div>
                </div>

                <div class="settings-form-grid">

                    <div class="settings-field full-width">
                        <label for="currentPassword">Current Password</label>
                        <input type="password" id="currentPassword"
                        placeholder="Enter current password">
                    </div>

                    <div class="settings-field">
                        <label for="newPassword">New Password</label>
                        <input type="password" id="newPassword"
                        placeholder="Enter new password">
                    </div>

                    <div class="settings-field">
                        <label for="confirmPassword">Confirm New Password</label>
                        <input type="password" id="confirmPassword"
                        placeholder="Confirm new password">
                    </div>

                </div>
            </section>


            <!-- WEBSITE SETTINGS -->
            <section class="settings-card">

                <div class="settings-card-heading">
                    <div class="settings-heading-icon">
                        <i class="fa-solid fa-globe"></i>
                    </div>
                    <div>
                        <h2>Website Information</h2>
                        <p>Manage basic library website details.</p>
                    </div>
                </div>

                <div class="settings-form-grid">

                    <div class="settings-field">
                        <label for="libraryName">Library Name</label>
                        <input type="text" id="libraryName" value="BookNest">
                    </div>

                    <div class="settings-field">
                        <label for="libraryEmail">Contact Email</label>
                        <input type="email" id="libraryEmail"
                        value="info@booknest.com">
                    </div>

                    <div class="settings-field full-width">
                        <label for="libraryDescription">Website Description</label>
                        <textarea id="libraryDescription" rows="3">BookNest is an online library where readers can explore and borrow books.</textarea>
                    </div>

                </div>
            </section>


            <!-- LIBRARY PREFERENCES -->
            <section class="settings-card">

                <div class="settings-card-heading">
                    <div class="settings-heading-icon">
                        <i class="fa-solid fa-sliders"></i>
                    </div>
                    <div>
                        <h2>Library Preferences</h2>
                        <p>Control general website options.</p>
                    </div>
                </div>

                <div class="settings-options">

                    <div class="settings-option">
                        <div>
                            <h3>New User Registration</h3>
                            <p>Allow new users to register on BookNest.</p>
                        </div>
                        <label class="settings-switch">
                            <input type="checkbox" id="registrationToggle" checked>
                            <span></span>
                        </label>
                    </div>

                    <div class="settings-option">
                        <div>
                            <h3>Website Reviews</h3>
                            <p>Allow visitors to submit website reviews.</p>
                        </div>
                        <label class="settings-switch">
                            <input type="checkbox" id="reviewsToggle" checked>
                            <span></span>
                        </label>
                    </div>

                    <div class="settings-option">
                        <div>
                            <h3>Email Notifications</h3>
                            <p>Enable email notification preferences.</p>
                        </div>
                        <label class="settings-switch">
                            <input type="checkbox" id="notificationsToggle" checked>
                            <span></span>
                        </label>
                    </div>

                </div>
            </section>


            <!-- BUTTONS -->
            <div class="settings-actions">
                <button type="reset" class="settings-reset">
                    <i class="fa-solid fa-rotate-left"></i>
                    Reset Changes
                </button>

                <button type="submit" class="settings-save">
                    <i class="fa-solid fa-floppy-disk"></i>
                    Save Settings
                </button>
            </div>

        </form>


        <footer class="settings-footer">
            © 2026 BookNest Library Management System. All Rights Reserved.
        </footer>

    </main>

</div>

<script src="script.js"></script>
</body>
</html>
