
<?php
include "config.php";

$message = "";
$messageType = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $fullName = trim($_POST["fullName"] ?? "");
    $email = trim($_POST["registerEmail"] ?? "");
    $phone = trim($_POST["phoneNumber"] ?? "");
    $password = $_POST["registerPassword"] ?? "";
    $confirmPassword = $_POST["confirmPassword"] ?? "";
    $terms = isset($_POST["termsCheck"]);

    if (
        $fullName === "" ||
        $email === "" ||
        $phone === "" ||
        $password === "" ||
        $confirmPassword === ""
    ) {
        $message = "Please fill in all fields.";
        $messageType = "error";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email address.";
        $messageType = "error";

    } elseif (!preg_match("/^03[0-9]{9}$/", $phone)) {
        $message = "Please enter a valid Pakistani phone number.";
        $messageType = "error";

    } elseif (strlen($password) < 8) {
        $message = "Password must contain at least 8 characters.";
        $messageType = "error";

    } elseif ($password !== $confirmPassword) {
        $message = "Passwords do not match.";
        $messageType = "error";

    } elseif (!$terms) {
        $message = "Please accept the Terms and Conditions.";
        $messageType = "error";

    } else {

        $checkEmail = "SELECT id FROM users WHERE email = ?";
        $checkStmt = mysqli_prepare($conn, $checkEmail);

        mysqli_stmt_bind_param($checkStmt, "s", $email);
        mysqli_stmt_execute($checkStmt);
        mysqli_stmt_store_result($checkStmt);

        if (mysqli_stmt_num_rows($checkStmt) > 0) {
            $message = "This email is already registered.";
            $messageType = "error";

        } else {

            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $sql = "INSERT INTO users
                    (full_name, email, phone, password_hash)
                    VALUES (?, ?, ?, ?)";

            $stmt = mysqli_prepare($conn, $sql);

            mysqli_stmt_bind_param(
                $stmt,
                "ssss",
                $fullName,
                $email,
                $phone,
                $hashedPassword
            );

            if (mysqli_stmt_execute($stmt)) {
                $message = "Account created successfully! You can now login.";
                $messageType = "success";
            } else {
                $message = "Registration failed. Please try again.";
                $messageType = "error";
            }

            mysqli_stmt_close($stmt);
        }

        mysqli_stmt_close($checkStmt);
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Create Account | BookNest</title>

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

                <span class="auth-tag">JOIN OUR READING COMMUNITY</span>

                <h1>Begin Your<br><span>Reading Journey.</span></h1>

                <p>
                    Create your free account and discover a world
                    of books, knowledge and endless possibilities.
                    Your next favourite story is waiting for you.
                </p>

                <div class="auth-illustration">

                    <div class="auth-book book-a">
                        <span>LEARN</span>
                        <i class="fa-solid fa-book-open"></i>
                        <small>DISCOVER</small>
                    </div>

                    <div class="auth-book book-b">
                        <i class="fa-solid fa-graduation-cap"></i>
                        <span>GROW</span>
                    </div>

                    <div class="auth-circle"></div>

                </div>

            </div>

            <div class="auth-visual-footer">
                <i class="fa-solid fa-quote-left"></i>
                <span>Every great journey begins with a single page.</span>
            </div>

        </div>

        <div class="auth-form-side">

            <div class="auth-form-container">

                <a href="index.php" class="back-home">
                    <i class="fa-solid fa-arrow-left"></i> Back to Home
                </a>

                <div class="auth-heading">

                    <span class="section-label">CREATE YOUR ACCOUNT</span>

                    <h2>Join BookNest!</h2>

                    <p>Fill in your details to become a member of our library.</p>

                </div>

                <form id="registerForm" class="auth-form" method="POST" action="">

                    <div class="form-group">

                        <label for="fullName">Full Name</label>

                        <div class="input-wrapper">
                            <i class="fa-regular fa-user"></i>

                            <input
                                type="text"
                                id="fullName"
                                name="fullName"
                                placeholder="Enter your full name"
                                required
                                minlength="3"
                                value="<?php echo htmlspecialchars($_POST['fullName'] ?? ''); ?>"
                            >
                        </div>

                    </div>

                    <div class="form-group">

                        <label for="registerEmail">Email Address</label>

                        <div class="input-wrapper">
                            <i class="fa-regular fa-envelope"></i>

                            <input
                                type="email"
                                id="registerEmail"
                                name="registerEmail"
                                placeholder="Enter your email address"
                                required
                                value="<?php echo htmlspecialchars($_POST['registerEmail'] ?? ''); ?>"
                            >
                        </div>

                    </div>

                    <div class="form-group">

                        <label for="phoneNumber">Phone Number</label>

                        <div class="input-wrapper">
                            <i class="fa-solid fa-phone"></i>

                            <input
                                type="tel"
                                id="phoneNumber"
                                name="phoneNumber"
                                placeholder="e.g. 03XXXXXXXXX"
                                pattern="03[0-9]{9}"
                                title="Enter a valid Pakistani mobile number"
                                required
                                value="<?php echo htmlspecialchars($_POST['phoneNumber'] ?? ''); ?>"
                            >
                        </div>

                    </div>

                    <div class="form-group">

                        <label for="registerPassword">Password</label>

                        <div class="input-wrapper">
                            <i class="fa-solid fa-lock"></i>

                            <input
                                type="password"
                                id="registerPassword"
                                name="registerPassword"
                                placeholder="Create a password"
                                minlength="8"
                                required
                            >

                            <button
                                type="button"
                                class="password-toggle"
                                id="toggleRegisterPassword"
                                aria-label="Show password"
                            >
                                <i class="fa-regular fa-eye"></i>
                            </button>
                        </div>

                        <small class="field-hint">
                            Password must contain at least 8 characters.
                        </small>

                    </div>

                    <div class="form-group">

                        <label for="confirmPassword">Confirm Password</label>

                        <div class="input-wrapper">
                            <i class="fa-solid fa-lock"></i>

                            <input
                                type="password"
                                id="confirmPassword"
                                name="confirmPassword"
                                placeholder="Confirm your password"
                                required
                            >

                            <button
                                type="button"
                                class="password-toggle"
                                id="toggleConfirmPassword"
                                aria-label="Show confirm password"
                            >
                                <i class="fa-regular fa-eye"></i>
                            </button>

                        </div>

                    </div>

                    <label class="terms-option">

                        <input type="checkbox" id="termsCheck" name="termsCheck" required>

                        <span>
                            I agree to the
                            <a href="#terms">Terms & Conditions</a>
                            and
                            <a href="#privacy">Privacy Policy</a>.
                        </span>

                    </label>

                    <button type="submit" class="auth-submit">

                        Create My Account
                        <i class="fa-solid fa-arrow-right"></i>

                    </button>

                    <?php if ($message !== ""): ?>
                        <p class="auth-message" style="color: <?php echo $messageType === 'success' ? 'green' : 'red'; ?>;">
                            <?php echo htmlspecialchars($message); ?>
                        </p>
                    <?php endif; ?>

                </form>

                <div class="auth-divider">
                    <span>OR</span>
                </div>

                <p class="auth-switch">
                    Already have an account?
                    <a href="login.php">Login Here</a>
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
