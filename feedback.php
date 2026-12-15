
<?php
session_start();
include "config.php";

$message = "";
$message_type = "";
$existing_rating = 0;
$existing_comment = "";

$user_id = isset($_SESSION["user_id"]) ? (int)$_SESSION["user_id"] : 0;


// SAVE FEEDBACK
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if ($user_id <= 0) {

        $message = "Please login before submitting feedback.";
        $message_type = "error";

    } else {

        $rating = (int)($_POST["rating"] ?? 0);
        $comment = trim($_POST["comment"] ?? "");

        if ($rating < 1 || $rating > 5) {

            $message = "Please select a star rating.";
            $message_type = "error";

        } else {

            // Check whether this user has already submitted feedback
            $check = mysqli_prepare(
                $conn,
                "SELECT id FROM website_reviews WHERE user_id = ? LIMIT 1"
            );

            if (!$check) {

                $message = "Database error: " . mysqli_error($conn);
                $message_type = "error";

            } else {

                mysqli_stmt_bind_param($check, "i", $user_id);
                mysqli_stmt_execute($check);
                $result = mysqli_stmt_get_result($check);
                $old_review = mysqli_fetch_assoc($result);

                if ($old_review) {

                    // Update existing review
                    $stmt = mysqli_prepare(
                        $conn,
                        "UPDATE website_reviews
                         SET rating = ?, comment = ?
                         WHERE user_id = ?"
                    );

                    if ($stmt) {
                        mysqli_stmt_bind_param(
                            $stmt,
                            "isi",
                            $rating,
                            $comment,
                            $user_id
                        );
                    }

                } else {

                    // Insert new review
                    $stmt = mysqli_prepare(
                        $conn,
                        "INSERT INTO website_reviews
                         (user_id, rating, comment)
                         VALUES (?, ?, ?)"
                    );

                    if ($stmt) {
                        mysqli_stmt_bind_param(
                            $stmt,
                            "iis",
                            $user_id,
                            $rating,
                            $comment
                        );
                    }
                }

                if (!isset($stmt) || !$stmt) {

                    $message = "Database error: " . mysqli_error($conn);
                    $message_type = "error";

                } elseif (mysqli_stmt_execute($stmt)) {

                    $message = "Thank you! Your feedback has been submitted successfully.";
                    $message_type = "success";

                    $existing_rating = $rating;
                    $existing_comment = $comment;

                } else {

                    $message = "Unable to save feedback: " . mysqli_stmt_error($stmt);
                    $message_type = "error";
                }
            }
        }
    }
}


// LOAD EXISTING REVIEW
if ($user_id > 0 && $_SERVER["REQUEST_METHOD"] !== "POST") {

    $stmt = mysqli_prepare(
        $conn,
        "SELECT rating, comment FROM website_reviews WHERE user_id = ? LIMIT 1"
    );

    if ($stmt) {

        mysqli_stmt_bind_param($stmt, "i", $user_id);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        if ($review = mysqli_fetch_assoc($result)) {
            $existing_rating = (int)$review["rating"];
            $existing_comment = $review["comment"];
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Feedback & Reviews | BookNest</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <link rel="stylesheet" href="style.css">

    <style>
        .feedback-stars button.selected,
        .feedback-stars button.selected i {
            color: #e5b94e;
        }

        .review-message {
            padding: 13px 16px;
            margin: 18px 0;
            border-radius: 8px;
            font-size: 14px;
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        .review-message.success {
            background: #e5f3e9;
            color: #24643b;
        }

        .review-message.error {
            background: #fdeaea;
            color: #a52b2b;
        }

        .rating-stars button {
            cursor: pointer;
        }
    </style>

</head>

<body>

<!-- NAVBAR -->

<header class="navbar">

    <div class="container nav-container">

        <a href="index.php" class="logo">
            <i class="fa-solid fa-book-open-reader"></i>
            BookNest<span>.</span>
        </a>

        <button class="menu-btn" id="menuBtn" aria-label="Open navigation">
            <i class="fa-solid fa-bars"></i>
        </button>

        <nav class="nav-links" id="navLinks">
            <a href="index.php">Home</a>
            <a href="books.php">Explore Books</a>
            <a href="index.php#categories">Categories</a>
            <a href="about.php">About Us</a>
            <a href="feedback.php" class="active">Reviews</a>
        </nav>

        <div class="nav-actions">

            <?php if ($user_id > 0): ?>

                <?php if (($_SESSION["user_role"] ?? "") === "admin"): ?>
                    <a href="admin-dashboard.php" class="login-btn">Dashboard</a>
                <?php else: ?>
                    <a href="user-dashboard.php" class="login-btn">My Dashboard</a>
                <?php endif; ?>

                <a href="logout.php" class="join-btn">
                    Logout <i class="fa-solid fa-arrow-right"></i>
                </a>

            <?php else: ?>

                <a href="login.php" class="login-btn">Login</a>

                <a href="register.php" class="join-btn">
                    Join Now <i class="fa-solid fa-arrow-right"></i>
                </a>

            <?php endif; ?>

        </div>

    </div>

</header>


<!-- FEEDBACK HERO -->

<section class="feedback-hero">

    <div class="container feedback-hero-content">

        <span class="section-label">YOUR OPINION MATTERS</span>

        <h1>Your Feedback Makes<br>BookNest <span>Better.</span></h1>

        <p>
            Every suggestion helps us improve.
            Share your experience, rate our website
            and help us create a better reading space.
        </p>

        <div class="feedback-breadcrumb">
            <a href="index.php">Home</a>
            <i class="fa-solid fa-angle-right"></i>
            <span>Feedback & Reviews</span>
        </div>

    </div>

</section>


<!-- FEEDBACK CONTENT -->

<section class="feedback-main">

    <div class="container">

        <div class="feedback-layout">


            <!-- LEFT INFORMATION -->

            <div class="feedback-intro">

                <span class="section-label">SHARE YOUR EXPERIENCE</span>

                <h2>We Value Every<br>Single Opinion.</h2>

                <p>
                    Your experience matters to us. Whether you
                    enjoyed exploring books or have ideas for
                    improvement, we would love to hear from you.
                </p>


                <div class="feedback-benefits">

                    <div class="benefit-item">

                        <div class="benefit-icon">
                            <i class="fa-solid fa-star"></i>
                        </div>

                        <div>
                            <h4>Rate Your Experience</h4>
                            <p>Give us a rating from 1 to 5 stars.</p>
                        </div>

                    </div>


                    <div class="benefit-item">

                        <div class="benefit-icon">
                            <i class="fa-solid fa-comment-dots"></i>
                        </div>

                        <div>
                            <h4>Share Your Thoughts</h4>
                            <p>Tell us what you liked or disliked.</p>
                        </div>

                    </div>


                    <div class="benefit-item">

                        <div class="benefit-icon">
                            <i class="fa-solid fa-lightbulb"></i>
                        </div>

                        <div>
                            <h4>Help Us Improve</h4>
                            <p>Your suggestions help us improve BookNest.</p>
                        </div>

                    </div>

                </div>


                <div class="feedback-quote">

                    <i class="fa-solid fa-quote-left"></i>

                    <p>
                        Your voice helps us build a better
                        digital library for everyone.
                    </p>

                    <span>— Team BookNest</span>

                </div>

            </div>


            <!-- RATING FORM -->

            <div class="feedback-form-card">

                <div class="feedback-form-heading">

                    <span class="section-label">RATE & REVIEW</span>

                    <h3>Share Your Feedback</h3>

                    <p>Please tell us about your experience with our website.</p>

                </div>


                <?php if (!empty($message)): ?>

                    <p class="review-message <?php echo $message_type; ?>">
                        <?php echo htmlspecialchars($message); ?>
                    </p>

                <?php endif; ?>


                <form method="POST" action="feedback.php" id="feedbackForm">

                    <input
                        type="hidden"
                        name="rating"
                        id="selectedRating"
                        value="<?php echo $existing_rating; ?>"
                    >


                    <div class="rating-question">

                        <h4>How would you rate BookNest?</h4>

                        <p>Select the number of stars below.</p>


                        <div class="rating-stars feedback-stars" id="ratingStars">

                            <?php for ($i = 1; $i <= 5; $i++): ?>

                                <button
                                    type="button"
                                    data-rating="<?php echo $i; ?>"
                                    aria-label="<?php echo $i; ?> star"
                                    class="<?php echo ($i <= $existing_rating) ? 'selected' : ''; ?>"
                                >
                                    <i class="fa-solid fa-star"></i>
                                </button>

                            <?php endfor; ?>

                        </div>


                        <span class="rating-hint" id="ratingHint">
                            <?php
                            echo $existing_rating > 0
                                ? $existing_rating . " out of 5 stars selected"
                                : "No rating selected";
                            ?>
                        </span>

                    </div>


                    <div class="feedback-divider"></div>


                    <div class="feedback-fields">

                        <label for="reviewComment">Your Feedback</label>

                        <textarea
                            id="reviewComment"
                            name="comment"
                            rows="5"
                            placeholder="Tell us about your experience with BookNest..."
                        ><?php echo htmlspecialchars($existing_comment); ?></textarea>


                        <div class="feedback-guidelines">

                            <i class="fa-solid fa-circle-info"></i>

                            <span>
                                You can share your suggestions,
                                experience and ideas for improvement.
                            </span>

                        </div>


                        <button
                            type="submit"
                            class="feedback-submit"
                            id="submitReview"
                        >
                            Submit Feedback
                            <i class="fa-solid fa-paper-plane"></i>
                        </button>


                        <small class="feedback-privacy">
                            <i class="fa-solid fa-shield-halved"></i>
                            Thank you for helping us improve.
                        </small>

                    </div>

                </form>

            </div>

        </div>

    </div>

</section>


<!-- WHAT YOU CAN RATE -->

<section class="rate-features">

    <div class="container">

        <div class="section-heading centered">

            <div>
                <span class="section-label">YOUR EXPERIENCE</span>

                <h2>What Can You Review?</h2>

                <p>
                    Share your thoughts about different aspects of BookNest.
                </p>
            </div>

        </div>


        <div class="rate-features-grid">

            <div class="rate-feature-card">

                <i class="fa-solid fa-palette"></i>

                <h3>Website Design</h3>

                <p>
                    Tell us whether you find our website
                    attractive and easy to use.
                </p>

            </div>


            <div class="rate-feature-card">

                <i class="fa-solid fa-magnifying-glass"></i>

                <h3>Book Discovery</h3>

                <p>
                    Share your experience with book searching
                    and category browsing.
                </p>

            </div>


            <div class="rate-feature-card">

                <i class="fa-solid fa-user-check"></i>

                <h3>User Experience</h3>

                <p>
                    Let us know how convenient the
                    website features are for you.
                </p>

            </div>


            <div class="rate-feature-card">

                <i class="fa-solid fa-lightbulb"></i>

                <h3>Suggestions</h3>

                <p>
                    Recommend new features that
                    could make BookNest better.
                </p>

            </div>

        </div>

    </div>

</section>


<!-- CTA -->

<section class="feedback-cta">

    <div class="container">

        <span class="section-label">THANK YOU FOR BEING HERE</span>

        <h2>Keep Exploring.<br>Keep Discovering.</h2>

        <p>
            Explore our collection and make your next
            reading experience memorable.
        </p>

        <a href="books.php" class="join-btn">
            Explore Books <i class="fa-solid fa-arrow-right"></i>
        </a>

    </div>

</section>


<!-- FOOTER -->

<footer class="footer">

    <div class="container footer-grid">

        <div class="footer-about">

            <a href="index.php" class="logo footer-logo">
                <i class="fa-solid fa-book-open-reader"></i>
                BookNest<span>.</span>
            </a>

            <p>
                A digital space for readers,
                learners and curious minds.
            </p>

            <div class="social-links">

                <a href="#top" aria-label="Facebook">
                    <i class="fa-brands fa-facebook-f"></i>
                </a>

                <a href="#top" aria-label="Instagram">
                    <i class="fa-brands fa-instagram"></i>
                </a>

                <a href="#top" aria-label="LinkedIn">
                    <i class="fa-brands fa-linkedin-in"></i>
                </a>

            </div>

        </div>


        <div class="footer-column">

            <h4>Explore</h4>

            <a href="index.php">Home</a>
            <a href="books.php">All Books</a>
            <a href="about.php">About Us</a>

        </div>


        <div class="footer-column">

            <h4>Company</h4>

            <a href="about.php">Our Story</a>
            <a href="contact.php">Contact Us</a>
            <a href="feedback.php">Feedback</a>

        </div>


        <div class="footer-column">

            <h4>Account</h4>

            <a href="login.php">Login</a>
            <a href="register.php">Register</a>

        </div>

    </div>


    <div class="container footer-bottom">

        <p>© 2026 BookNest. All Rights Reserved.</p>

        <p>
            Made for Book Lovers
            <i class="fa-solid fa-heart"></i>
        </p>

    </div>

</footer>


<script src="script.js"></script>
</body>
</html>
