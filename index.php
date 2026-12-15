<?php
require_once "config.php";

// Fetch featured books from database
$booksQuery = mysqli_query(
    $conn,
    "SELECT books.*, categories.name AS category_name
     FROM books
     LEFT JOIN categories ON books.category_id = categories.id
     ORDER BY books.id ASC
     LIMIT 4"
);

// Fetch all categories
$categoriesQuery = mysqli_query(
    $conn,
    "SELECT name FROM categories ORDER BY name ASC"
);

// Existing book detail slugs
$bookSlugs = [
    2 => "the-alchemist",
    3 => "atomic-habits",
    4 => "deep-work",
    5 => "brief-history"
];

$coverClasses = [
    "cover-green",
    "cover-orange",
    "cover-blue",
    "cover-purple"
];

// Category icons
function getCategoryIcon($name) {
    $name = strtolower($name);

    if (strpos($name, 'fiction') !== false) {
        return 'fa-feather-pointed';
    }

    if (strpos($name, 'science') !== false) {
        return 'fa-flask';
    }

    if (strpos($name, 'self help') !== false) {
        return 'fa-brain';
    }

    if (strpos($name, 'mystery') !== false) {
        return 'fa-magnifying-glass';
    }

    if (strpos($name, 'fantasy') !== false) {
        return 'fa-wand-magic-sparkles';
    }

    return 'fa-book-open';
}

function getCategoryDescription($name) {
    $name = strtolower($name);

    if (strpos($name, 'fiction') !== false) return 'Stories & Novels';
    if (strpos($name, 'science') !== false) return 'Discover the World';
    if (strpos($name, 'self help') !== false) return 'Grow & Improve';
    if (strpos($name, 'mystery') !== false) return 'Mysteries & Adventures';
    if (strpos($name, 'fantasy') !== false) return 'Magic & Imagination';

    return 'Explore & Discover';
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>BookNest | Online Library</title>

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700;800&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- CSS -->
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
                <a href="index.php" class="active">Home</a>
                <a href="#books">Explore Books</a>
                <a href="#categories">Categories</a>
                <a href="#about">About Us</a>
                <a href="#reviews">Reviews</a>
            </nav>

            <div class="nav-actions">
                <a href="login.php" class="login-btn">Login</a>
                <a href="register.php" class="join-btn">
                    Join Now <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>

        </div>
    </header>


    <!-- HERO SECTION -->
    <section class="hero">

        <div class="container hero-container">

            <div class="hero-content">

                <span class="eyebrow">
                    <i class="fa-solid fa-book-open"></i>
                    YOUR DIGITAL LIBRARY
                </span>

                <h1>
                    A World of Books.<br>
                    A World of <span>Possibilities.</span>
                </h1>

                <p>
                    Discover your next favourite book, explore new
                    ideas and enjoy a wonderful reading experience.
                    Your journey starts here.
                </p>

                <form class="search-box" id="searchForm">

                    <i class="fa-solid fa-magnifying-glass"></i>

                    <input type="text"
                           id="searchInput"
                           placeholder="Search by book title or author...">

                    <button type="submit">Search Books</button>

                </form>

                <div class="hero-points">
                    <span><i class="fa-solid fa-circle-check"></i> Easy Book Discovery</span>
                    <span><i class="fa-solid fa-circle-check"></i> Friendly Reading Space</span>
                </div>

            </div>


            <!-- HERO BOOK DESIGN -->
            <div class="hero-visual">

                <div class="circle-shape"></div>

                <div class="hero-book book-one">
                    <small>THE ART OF</small>
                    <h2>READING<br>MORE</h2>
                    <i class="fa-solid fa-book-open"></i>
                    <span>KNOWLEDGE • GROWTH</span>
                </div>

                <div class="hero-book book-two">
                    <small>DISCOVER YOUR</small>
                    <h3>NEXT<br>STORY</h3>
                    <span>BOOKNEST COLLECTION</span>
                </div>

                <div class="floating-card">
                    <i class="fa-solid fa-bookmark"></i>
                    <div>
                        <strong>Find Your Story</strong>
                        <small>Start exploring today</small>
                    </div>
                </div>

            </div>

        </div>

    </section>


   


    <!-- FEATURED BOOKS -->
    <section class="books-section" id="books">

        <div class="container">

            <div class="section-heading">
                <div>
                    <span class="section-label">OUR COLLECTION</span>
                    <h2>Explore Featured Books</h2>
                    <p>Find stories and knowledge worth your time.</p>
                </div>

                <a href="books.php" class="outline-btn">
                    View All Books <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>


            <!-- FILTERS -->
<div class="filters">

    <button class="filter-btn active" data-filter="all">
        All Books
    </button>

    <?php
    if ($categoriesQuery && mysqli_num_rows($categoriesQuery) > 0):
        while ($category = mysqli_fetch_assoc($categoriesQuery)):
            $categorySlug = strtolower(
                preg_replace('/[^a-zA-Z0-9]/', '', $category['name'])
            );
    ?>
        <button class="filter-btn"
                data-filter="<?php echo htmlspecialchars($categorySlug); ?>">
            <?php echo htmlspecialchars($category['name']); ?>
        </button>
    <?php
        endwhile;
        mysqli_data_seek($categoriesQuery, 0);
    endif;
    ?>

</div>

<!-- BOOK CARDS -->
<div class="books-grid" id="booksGrid">

    <?php if ($booksQuery && mysqli_num_rows($booksQuery) > 0): ?>

        <?php $bookIndex = 0; ?>

        <?php while ($book = mysqli_fetch_assoc($booksQuery)): ?>

            <?php
            $bookId = (int)$book['id'];
            $title = $book['title'] ?? '';
            $author = $book['author'] ?? '';
            $categoryName = $book['category_name'] ?? 'Uncategorized';

            $categorySlug = strtolower(
                preg_replace('/[^a-zA-Z0-9]/', '', $categoryName)
            );

            $bookSlug = $bookSlugs[$bookId] ?? strtolower(
                trim(preg_replace('/[^a-zA-Z0-9]+/', '-', $title), '-')
            );

            $coverClass = $coverClasses[$bookIndex % count($coverClasses)];
            ?>

            <article class="book-card"
                     data-category="<?php echo htmlspecialchars($categorySlug); ?>">

                <div class="book-cover <?php echo $coverClass; ?>">

                    <span>DISCOVER THE STORY</span>

                    <h3><?php echo htmlspecialchars($title); ?></h3>

                    <div class="cover-icon">
                        <i class="fa-solid fa-book-open"></i>
                    </div>

                    <small><?php echo strtoupper(htmlspecialchars($author)); ?></small>

                </div>

                <div class="book-details">

                    <span class="category-tag">
                        <?php echo strtoupper(htmlspecialchars($categoryName)); ?>
                    </span>

                    <h3><?php echo htmlspecialchars($title); ?></h3>

                    <p><?php echo htmlspecialchars($author); ?></p>

                    <div class="book-footer">

                        <span>
                            <i class="fa-solid fa-book-open"></i>
                            <?php echo (int)$book['available_copies']; ?> Available
                        </span>

                        <a href="book-details.php?book=<?php echo urlencode($bookSlug); ?>&id=<?php echo $bookId; ?>"
                           aria-label="View <?php echo htmlspecialchars($title); ?>">
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>

                    </div>

                </div>

            </article>

            <?php $bookIndex++; ?>

        <?php endwhile; ?>

    <?php else: ?>

        <p>No books are currently available.</p>

    <?php endif; ?>

</div>



            <!-- BOOK CARDS -->
            <div class="books-grid" id="booksGrid">

            

            <p class="empty-message" id="emptyMessage" hidden>
                No books found. Try another search.
            </p>

        </div>

    </section>


   
<!-- CATEGORIES -->
<section class="categories-section" id="categories">

    <div class="container">

        <div class="section-heading centered">
            <div>
                <span class="section-label">FIND YOUR INTEREST</span>
                <h2>Explore Categories</h2>
                <p>Discover books from different categories.</p>
            </div>
        </div>

        <div class="category-grid">

            <?php
            if ($categoriesQuery && mysqli_num_rows($categoriesQuery) > 0):
                while ($category = mysqli_fetch_assoc($categoriesQuery)):

                    $categoryName = $category['name'];

                    $categorySlug = strtolower(
                        preg_replace('/[^a-zA-Z0-9]/', '', $categoryName)
                    );

                    $categoryIcon = getCategoryIcon($categoryName);
                    $categoryDescription = getCategoryDescription($categoryName);
            ?>

                <a href="books.php?category=<?php echo urlencode($categorySlug); ?>"
                   class="category-card">

                    <div class="category-icon">
                        <i class="fa-solid <?php echo $categoryIcon; ?>"></i>
                    </div>

                    <h3><?php echo htmlspecialchars($categoryName); ?></h3>

                    <p><?php echo htmlspecialchars($categoryDescription); ?></p>

                </a>

            <?php
                endwhile;
            endif;
            ?>

        </div>

    </div>

</section>



    <!-- ABOUT -->
    <section class="about-section" id="about">

        <div class="container about-container">

            <div class="about-illustration">
                <div class="about-symbol">
                    <i class="fa-solid fa-book-open-reader"></i>
                </div>
                <div class="about-small-card">
                    <i class="fa-solid fa-star"></i>
                    <span>Read. Learn. Grow.</span>
                </div>
            </div>

            <div class="about-content">
                <span class="section-label">ABOUT BOOKNEST</span>
                <h2>More Than a Library.<br>A Space to Grow.</h2>

                <p>
                    BookNest brings readers and knowledge together.
                    We aim to create a simple and enjoyable digital
                    library where everyone can discover books,
                    explore ideas and develop a love for reading.
                </p>

                <a href="about.php" class="join-btn">
                    Discover More <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>

        </div>

    </section>


    <!-- RATING & FEEDBACK -->
    <section class="reviews-section" id="reviews">

        <div class="container reviews-container">

            <div class="reviews-content">
                <span class="section-label">YOUR VOICE MATTERS</span>
                <h2>How Was Your<br>BookNest Experience?</h2>

                <p>
                    Your feedback helps us improve our library
                    and create a better reading experience.
                </p>
            </div>


            <div class="review-form">

                <h3>Rate Our Website</h3>
                <p>Choose your rating and share your thoughts.</p>

                <div class="rating-stars" id="ratingStars">
                    <button type="button" data-rating="1" aria-label="1 star">
                        <i class="fa-solid fa-star"></i>
                    </button>
                    <button type="button" data-rating="2" aria-label="2 stars">
                        <i class="fa-solid fa-star"></i>
                    </button>
                    <button type="button" data-rating="3" aria-label="3 stars">
                        <i class="fa-solid fa-star"></i>
                    </button>
                    <button type="button" data-rating="4" aria-label="4 stars">
                        <i class="fa-solid fa-star"></i>
                    </button>
                    <button type="button" data-rating="5" aria-label="5 stars">
                        <i class="fa-solid fa-star"></i>
                    </button>
                </div>

                <textarea id="reviewComment"
                          placeholder="Write your feedback here..."
                          rows="4"></textarea>

                <button type="button" class="submit-review" id="submitReview">
                    Submit Review <i class="fa-solid fa-paper-plane"></i>
                </button>

                <p class="review-message" id="reviewMessage"></p>

                

            </div>

        </div>

    </section>


    <!-- NEWSLETTER -->
    <section class="newsletter-section">

        <div class="container newsletter-content">

            <div>
                <span class="section-label">STAY CONNECTED</span>
                <h2>Keep Your Reading Journey Alive.</h2>
                <p>Discover new books and keep exploring knowledge.</p>
            </div>

            <a href="register.php" class="join-btn">
                Create Your Account <i class="fa-solid fa-arrow-right"></i>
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
                    A beautiful digital space for readers,
                    learners and curious minds.
                </p>

                <div class="social-links">
                    <a href="#about" aria-label="Facebook">
                        <i class="fa-brands fa-facebook-f"></i>
                    </a>
                    <a href="#about" aria-label="Instagram">
                        <i class="fa-brands fa-instagram"></i>
                    </a>
                    <a href="#about" aria-label="LinkedIn">
                        <i class="fa-brands fa-linkedin-in"></i>
                    </a>
                </div>

            </div>


            <div class="footer-column">
                <h4>Explore</h4>
                <a href="#books">Featured Books</a>
                <a href="books.php">All Books</a>
                <a href="#categories">Categories</a>
            </div>


            <div class="footer-column">
                <h4>Company</h4>
                <a href="about.php">About Us</a>
                <a href="contact.php">Contact Us</a>
                <a href="#reviews">Feedback</a>
            </div>


            <div class="footer-column">
                <h4>Account</h4>
                <a href="login.php">Login</a>
                <a href="register.php">Create Account</a>
            </div>

        </div>


        <div class="container footer-bottom">
            <p>© 2026 BookNest. All Rights Reserved.</p>
            <p>Made for People Who Love Reading <i class="fa-solid fa-heart"></i></p>
        </div>

    </footer>


    <!-- JavaScript -->
    <script src="script.js"></script>

</body>
</html>
