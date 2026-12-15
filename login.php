<?php
session_start();
include "config.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["loginEmail"] ?? "");
    $password = $_POST["loginPassword"] ?? "";

    if ($email === "" || $password === "") {

        $message = "Please enter your email and password.";

    } else {

        $sql = "SELECT id, full_name, email, password_hash, role
                FROM users
                WHERE email = ?";

        $stmt = mysqli_prepare($conn, $sql);

        if ($stmt) {

            mysqli_stmt_bind_param($stmt, "s", $email);
            mysqli_stmt_execute($stmt);

            $result = mysqli_stmt_get_result($stmt);

            if ($user = mysqli_fetch_assoc($result)) {

                if (password_verify($password, $user["password_hash"])) {

                    session_regenerate_id(true);

                    $_SESSION["user_id"] = $user["id"];
                    $_SESSION["user_name"] = $user["full_name"];
                    $_SESSION["user_email"] = $user["email"];
                    $_SESSION["user_role"] = $user["role"];

                    if ($user["role"] === "admin") {
                        header("Location: admin-dashboard.php");
                        exit;
                    } else {
                        header("Location: user-dashboard.php");
                        exit;
                    }

                } else {
                    $message = "Incorrect email or password.";
                }

            } else {
                $message = "Incorrect email or password.";
            }

            mysqli_stmt_close($stmt);

        } else {
            $message = "Something went wrong. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | BookNest</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <link rel="stylesheet" href="style.css">
</head>

<body class="auth-page">

    <div class="auth-wrapper">

        <div class="auth-visual">

            <a href="index.php" class="logo auth-logo">
                <i class="fa-solid fa-book-open-reader"></i>
                BookNest<span>.</span>
            </a>

            <div class="auth-visual-content">

                <span class="auth-tag">WELCOME BACK, READER</span>

                <h1>Your Next Chapter<br>Starts <span>Here.</span></h1>

                <p>
                    Sign in to explore your favourite books,
                    manage your reading journey and discover
                    something new every day.
                </p>

                <div class="auth-illustration">
                    <div class="auth-book book-a">
                        <span>READ</span>
                        <i class="fa-solid fa-book-open"></i>
                        <small>DISCOVER</small>
                    </div>

                    <div class="auth-book book-b">
                        <i class="fa-solid fa-bookmark"></i>
                        <span>GROW</span>
                    </div>

                    <div class="auth-circle"></div>
                </div>

            </div>

            <div class="auth-visual-footer">
                <i class="fa-solid fa-quote-left"></i>
                <span>A good book is a new adventure.</span>
            </div>

        </div>

        <div class="auth-form-side">

            <div class="auth-form-container">

                <a href="index.php" class="back-home">
                    <i class="fa-solid fa-arrow-left"></i> Back to Home
                </a>

                <div class="auth-heading">
                    <span class="section-label">YOUR READING SPACE</span>
                    <h2>Welcome Back!</h2>
                    <p>Enter your details to access your account.</p>
                </div>

                <form id="loginForm" class="auth-form" method="POST" action="">

                    <div class="form-group">

                        <label for="loginEmail">Email Address</label>

                        <div class="input-wrapper">
                            <i class="fa-regular fa-envelope"></i>

                            <input
                                type="email"
                                id="loginEmail"
                                name="loginEmail"
                                placeholder="Enter your email address"
                                value="<?php echo htmlspecialchars($_POST['loginEmail'] ?? ''); ?>"
                                required
                            >
                        </div>

                    </div>

                    <div class="form-group">

                        <label for="loginPassword">Password</label>

                        <div class="input-wrapper">
                            <i class="fa-solid fa-lock"></i>

                            <input
                                type="password"
                                id="loginPassword"
                                name="loginPassword"
                                placeholder="Enter your password"
                                required
                            >

                            <button
                                type="button"
                                class="password-toggle"
                                id="togglePassword"
                                aria-label="Show password"
                            >
                                <i class="fa-regular fa-eye"></i>
                            </button>

                        </div>

                    </div>

                    <div class="form-options">

                        <label class="remember-option">
                            <input type="checkbox" id="rememberMe" name="rememberMe">
                            <span>Remember me</span>
                        </label>

                        <a href="#forgot" class="forgot-link">
                            Forgot Password?
                        </a>

                    </div>

                    <button type="submit" class="auth-submit">
                        Login to Your Account
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>

                    <?php if ($message !== ""): ?>
                        <p id="loginMessage" class="auth-message" style="color: red;">
                            <?php echo htmlspecialchars($message); ?>
                        </p>
                    <?php endif; ?>

                </form>

                <div class="auth-divider">
                    <span>OR</span>
                </div>

                <p class="auth-switch">
                    Don't have an account?
                    <a href="register.php">Create Account</a>
                </p>

                <div class="auth-bottom-note">
                    <i class="fa-solid fa-shield-halved"></i>
                    Your reading journey starts with BookNest.
                </div>

            </div>

        </div>

    </div>

    <script src="script.js"></script>

</body>
</html>
