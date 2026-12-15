
<?php
session_start();
include "config.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION["user_id"];
$message = "";
$messageType = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $fullName = trim($_POST["full_name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");

    if ($fullName === "" || $email === "" || $phone === "") {
        $message = "Please fill in all fields.";
        $messageType = "error";

    } elseif (strlen($fullName) < 3) {
        $message = "Name must contain at least 3 characters.";
        $messageType = "error";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email address.";
        $messageType = "error";

    } elseif (!preg_match("/^03[0-9]{9}$/", $phone)) {
        $message = "Please enter a valid Pakistani phone number.";
        $messageType = "error";

    } else {

        $check = mysqli_prepare(
            $conn,
            "SELECT id FROM users WHERE email = ? AND id != ?"
        );

        mysqli_stmt_bind_param($check, "si", $email, $user_id);
        mysqli_stmt_execute($check);
        $checkResult = mysqli_stmt_get_result($check);

        if (mysqli_num_rows($checkResult) > 0) {

            $message = "This email is already used by another account.";
            $messageType = "error";

        } else {

            $update = mysqli_prepare(
                $conn,
                "UPDATE users SET full_name = ?, email = ?, phone = ? WHERE id = ?"
            );

            mysqli_stmt_bind_param(
                $update,
                "sssi",
                $fullName,
                $email,
                $phone,
                $user_id
            );

            if (mysqli_stmt_execute($update)) {

                $_SESSION["user_name"] = $fullName;
                $_SESSION["user_email"] = $email;

                $message = "Profile updated successfully!";
                $messageType = "success";

            } else {

                $message = "Unable to update profile. Please try again.";
                $messageType = "error";
            }

            mysqli_stmt_close($update);
        }

        mysqli_stmt_close($check);
    }
}

// Get current user information
$stmt = mysqli_prepare(
    $conn,
    "SELECT full_name, email, phone, role, created_at FROM users WHERE id = ?"
);

mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

if (!$user) {
    session_destroy();
    header("Location: login.php");
    exit;
}

mysqli_stmt_close($stmt);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Profile | BookNest</title>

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

        .profile-intro {
            background: linear-gradient(120deg, #173f35, #28634f);
            padding: 30px;
            border-radius: 16px;
            color: white;
            margin-bottom: 28px;
        }

        .profile-intro span {
            color: #e2c77f;
            font-size: 12px;
            letter-spacing: 2px;
            font-weight: 700;
        }

        .profile-intro h2 {
            font-family: 'Playfair Display', serif;
            font-size: 28px;
            margin: 12px 0;
        }

        .profile-intro p {
            color: #e1e9e3;
            font-size: 14px;
        }

        .profile-card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.04);
            max-width: 850px;
        }

        .profile-card h2 {
            color: #173f35;
            font-family: 'Playfair Display', serif;
            margin-bottom: 25px;
        }

        .profile-form {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 22px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 9px;
        }

        .form-group label {
            color: #333;
            font-size: 13px;
            font-weight: 700;
        }

        .form-group input {
            width: 100%;
            padding: 14px;
            border: 1px solid #e4e5dc;
            border-radius: 8px;
            outline: none;
            font-family: inherit;
            font-size: 14px;
            background: #fff;
        }

        .form-group input:focus {
            border-color: #b7984f;
        }

        .form-group input[readonly] {
            background: #f3f3ed;
            color: #777;
        }

        .full-width {
            grid-column: 1 / -1;
        }

        .save-btn {
            border: none;
            background: #173f35;
            color: white;
            padding: 14px 24px;
            border-radius: 8px;
            cursor: pointer;
            font-family: inherit;
            font-weight: 700;
            font-size: 14px;
            transition: 0.3s;
        }

        .save-btn:hover {
            background: #28634f;
        }

        .message {
            padding: 13px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .success {
            background: #e0f0e5;
            color: #287044;
        }

        .error {
            background: #f9e1df;
            color: #a33e37;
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

        @media(max-width: 550px) {
            .profile-form {
                grid-template-columns: 1fr;
            }

            .full-width {
                grid-column: auto;
            }

            .profile-card {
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

            <a href="my-borrowings.php">
                <i class="fa-solid fa-book-open"></i> My Borrowings
            </a>

            <a href="my-reservations.php">
                <i class="fa-solid fa-bookmark"></i> My Reservations
            </a>

            <a href="feedback.php">
                <i class="fa-solid fa-star"></i> Website Review
            </a>

            <a href="profile.php" class="active">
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
                <h1>My Profile</h1>
                <p>View and update your personal information.</p>
            </div>

            <div class="avatar">
                <?php echo strtoupper(substr($user["full_name"], 0, 1)); ?>
            </div>
        </header>

        <section class="profile-intro">
            <span>YOUR ACCOUNT</span>
            <h2>Personal Information</h2>
            <p>Keep your BookNest account details up to date.</p>
        </section>

        <section class="profile-card">

            <h2>Account Details</h2>

            <?php if ($message !== ""): ?>
                <div class="message <?php echo $messageType; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="" class="profile-form">

                <div class="form-group">
                    <label>Full Name</label>
                    <input
                        type="text"
                        name="full_name"
                        value="<?php echo htmlspecialchars($user["full_name"]); ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Email Address</label>
                    <input
                        type="email"
                        name="email"
                        value="<?php echo htmlspecialchars($user["email"]); ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Phone Number</label>
                    <input
                        type="tel"
                        name="phone"
                        value="<?php echo htmlspecialchars($user["phone"]); ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Account Role</label>
                    <input
                        type="text"
                        value="<?php echo htmlspecialchars(ucfirst($user["role"])); ?>"
                        readonly
                    >
                </div>

                <div class="form-group full-width">
                    <label>Account Created</label>
                    <input
                        type="text"
                        value="<?php echo date("d F Y", strtotime($user["created_at"])); ?>"
                        readonly
                    >
                </div>

                <div class="full-width">
                    <button type="submit" class="save-btn">
                        <i class="fa-solid fa-floppy-disk"></i>
                        Save Changes
                    </button>
                </div>

            </form>

        </section>

    </main>

</div>

</body>
</html>
