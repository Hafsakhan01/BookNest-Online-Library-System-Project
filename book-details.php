
<?php
require_once "config.php";

$bookId = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$book = null;
$relatedBooks = null;

if ($bookId > 0) {
    $bookQuery = mysqli_query(
        $conn,
        "SELECT books.*, categories.name AS category_name
         FROM books
         LEFT JOIN categories ON books.category_id = categories.id
         WHERE books.id = $bookId
         LIMIT 1"
    );

    if ($bookQuery) {
        $book = mysqli_fetch_assoc($bookQuery);
    }

    $relatedBooks = mysqli_query(
        $conn,
        "SELECT books.id, books.title, books.author,
                books.available_copies, categories.name AS category_name
         FROM books
         LEFT JOIN categories ON books.category_id = categories.id
         WHERE books.id != $bookId
         ORDER BY books.id DESC
         LIMIT 3"
    );
}

$coverClasses = ["cover-green", "cover-orange", "cover-blue", "cover-purple"];
$coverClass = $coverClasses[($bookId % count($coverClasses))];

function bookEscape($value) {
    return htmlspecialchars((string)($value ?? ""), ENT_QUOTES, "UTF-8");
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        <?php echo $book ? bookEscape($book['title']) . " | BookNest" : "Book Details | BookNest"; ?>
    </title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="style.css">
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
            <a href="books.php" class="active">Explore Books</a>
            <a href="index.php#categories">Categories</a>
            <a href="about.php">About Us</a>
            <a href="feedback.php">Reviews</a>
        </nav>

        <div class="nav-actions">
            <a href="login.php" class="login-btn">Login</a>
            <a href="register.php" class="join-btn">
                Join Now <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>

    </div>
</header>


<!-- BREADCRUMB -->
<section class="details-breadcrumb">
    <div class="container">
        <a href="index.php">Home</a>
        <i class="fa-solid fa-angle-right"></i>
        <a href="books.php">Explore Books</a>
        <i class="fa-solid fa-angle-right"></i>
        <span>Book Details</span>
    </div>
</section>


<?php if ($book): ?>

<!-- BOOK DETAILS -->
<section class="book-details-section">

    <div class="container">

        <div class="details-layout">

            <!-- BOOK COVER -->
            <div class="details-cover-area">

                <div class="details-cover <?php echo $coverClass; ?>" id="detailCover">

                    <span>BOOKNEST COLLECTION</span>

                    <h1 id="coverTitle">
                        <?php echo bookEscape($book['title']); ?>
                    </h1>

                    <div class="cover-icon">
                        <i class="fa-solid fa-book-open" id="coverIcon"></i>
                    </div>

                    <small>
                        <?php echo strtoupper(bookEscape($book['author'])); ?>
                    </small>

                </div>

                <div class="cover-caption">
                    <i class="fa-solid fa-book-open"></i>
                    <span>Explore. Read. Grow.</span>
                </div>

            </div>


            <!-- BOOK INFORMATION -->
            <div class="details-content">

                <span class="section-label" id="bookCategory">
                    <?php echo strtoupper(bookEscape($book['category_name'] ?? "Uncategorized")); ?>
                </span>

                <h1 id="bookTitle">
                    <?php echo bookEscape($book['title']); ?>
                </h1>

                <p class="details-author">
                    Written by
                    <strong id="bookAuthor">
                        <?php echo bookEscape($book['author']); ?>
                    </strong>
                </p>


                <!-- BOOK INFORMATION -->
                <div class="details-rating">
                    <span>Book information</span>
                    <span class="rating-separator">|</span>
                    <span>BookNest Library</span>
                </div>


                <!-- DESCRIPTION -->
                <div class="description-box">

                    <h3>About This Book</h3>

                    <p id="bookDescription">
                        <?php
                        echo !empty($book['description'])
                            ? nl2br(bookEscape($book['description']))
                            : "No description is available for this book yet.";
                        ?>
                    </p>

                </div>


                <!-- BOOK INFORMATION TABLE -->
                <div class="book-info-list">

                    <div class="info-item">
                        <span>
                            <i class="fa-solid fa-user-pen"></i> Author
                        </span>
                        <strong id="infoAuthor">
                            <?php echo bookEscape($book['author']); ?>
                        </strong>
                    </div>

                    <div class="info-item">
                        <span>
                            <i class="fa-solid fa-layer-group"></i> Category
                        </span>
                        <strong id="infoCategory">
                            <?php echo bookEscape($book['category_name'] ?? "Uncategorized"); ?>
                        </strong>
                    </div>

                    <div class="info-item">
                        <span>
                            <i class="fa-solid fa-barcode"></i> ISBN
                        </span>
                        <strong>
                            <?php echo !empty($book['isbn']) ? bookEscape($book['isbn']) : "Not provided"; ?>
                        </strong>
                    </div>

                    <div class="info-item">
                        <span>
                            <i class="fa-solid fa-copy"></i> Total Copies
                        </span>
                        <strong>
                            <?php echo (int)$book['total_copies']; ?>
                        </strong>
                    </div>

                </div>


                <!-- AVAILABILITY -->
                <div class="availability-box">

                    <div>
                        <?php if ((int)$book['available_copies'] > 0): ?>
                            <i class="fa-solid fa-circle-check"></i>
                            <strong>Available in Library</strong>
                        <?php else: ?>
                            <i class="fa-solid fa-circle-xmark"></i>
                            <strong>Currently Unavailable</strong>
                        <?php endif; ?>
                    </div>

                    <span>
                        <?php echo (int)$book['available_copies']; ?>
                        <?php echo (int)$book['available_copies'] === 1 ? "copy" : "copies"; ?>
                        available
                    </span>

                </div>


                <!-- ACTION BUTTON -->
                <div class="details-buttons">

                    <form action="borrow-book.php" method="POST">

                        <input
                            type="hidden"
                            name="book_id"
                            value="<?php echo (int)$book['id']; ?>"
                        >

                        <button
                            type="submit"
                            class="borrow-btn"
                            <?php echo (int)$book['available_copies'] <= 0 ? "disabled" : ""; ?>
                        >
                            <i class="fa-solid fa-book"></i>

                            <?php echo (int)$book['available_copies'] > 0
                                ? "Borrow This Book"
                                : "Book Unavailable"; ?>
                        </button>

                    </form>

                </div>

                <p class="details-note">
                    <i class="fa-solid fa-circle-info"></i>
                    Login is required to borrow a book.
                </p>

            </div>

        </div>

    </div>

</section>


<!-- RELATED BOOKS -->
<section class="related-books">

    <div class="container">

        <div class="section-heading">
            <div>
                <span class="section-label">KEEP EXPLORING</span>
                <h2>Discover More Books</h2>
                <p>There is always another great story to discover.</p>
            </div>

            <a href="books.php" class="outline-btn">
                View All Books <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>


        <div class="related-grid">

            <?php
            if ($relatedBooks && mysqli_num_rows($relatedBooks) > 0):

                $relatedIndex = 0;

                while ($related = mysqli_fetch_assoc($relatedBooks)):

                    $relatedCover = $coverClasses[$relatedIndex % count($coverClasses)];
                    $relatedIndex++;
            ?>

                <a href="book-details.php?id=<?php echo (int)$related['id']; ?>"
                   class="related-card">

                    <div class="related-cover <?php echo $relatedCover; ?>">

                        <span>BOOKNEST COLLECTION</span>

                        <h3><?php echo bookEscape($related['title']); ?></h3>

                        <i class="fa-solid fa-book-open"></i>

                        <small>
                            <?php echo strtoupper(bookEscape($related['author'])); ?>
                        </small>

                    </div>

                    <div class="related-info">

                        <span>
                            <?php echo strtoupper(bookEscape($related['category_name'] ?? "Uncategorized")); ?>
                        </span>

                        <h3><?php echo bookEscape($related['title']); ?></h3>

                        <p><?php echo bookEscape($related['author']); ?></p>

                    </div>

                </a>

            <?php
                endwhile;

            else:
            ?>

                <p>No other books are available at the moment.</p>

            <?php endif; ?>

        </div>

    </div>

</section>


<?php else: ?>

<section class="book-details-section">
    <div class="container">
        <div class="description-box">
            <h2>Book Not Found</h2>
            <p>
                The requested book does not exist or may have been removed
                from the library.
            </p>
            <a href="books.php" class="outline-btn">
                <i class="fa-solid fa-arrow-left"></i>
                Back to Explore Books
            </a>
        </div>
    </div>
</section>

<?php endif; ?>


<!-- FOOTER -->
<footer class="footer">

    <div class="container footer-grid">

        <div class="footer-about">

            <a href="index.php" class="logo footer-logo">
                <i class="fa-solid fa-book-open-reader"></i>
                BookNest<span>.</span>
            </a>

            <p>A digital space for readers, learners and curious minds.</p>

        </div>

        <div class="footer-column">
            <h4>Explore</h4>
            <a href="index.php">Home</a>
            <a href="books.php">All Books</a>
            <a href="about.php">About Us</a>
        </div>

        <div class="footer-column">
            <h4>Account</h4>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        </div>

        <div class="footer-column">
            <h4>Support</h4>
            <a href="contact.php">Contact Us</a>
            <a href="feedback.php">Feedback</a>
        </div>

    </div>

    <div class="container footer-bottom">
        <p>© 2026 BookNest. All Rights Reserved.</p>
        <p>Made for Book Lovers <i class="fa-solid fa-heart"></i></p>
    </div>

</footer>

<script src="script.js"></script>

</body>
</html>
