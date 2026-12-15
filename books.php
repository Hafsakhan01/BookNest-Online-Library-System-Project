
<?php
require_once "config.php";

// Fetch categories from database
$categoriesQuery = mysqli_query(
    $conn,
    "SELECT name FROM categories ORDER BY name ASC"
);

// Fetch books with their category names
$booksQuery = mysqli_query(
    $conn,
    "SELECT books.*, categories.name AS category_name
     FROM books
     LEFT JOIN categories ON books.category_id = categories.id
     ORDER BY books.id ASC"
);

// Cover styles
$coverClasses = [
    "cover-green",
    "cover-orange",
    "cover-blue",
    "cover-purple"
];

// Existing detail-page slugs for current database books
$bookSlugs = [
    2 => "the-alchemist",
    3 => "atomic-habits",
    4 => "deep-work",
    5 => "brief-history"
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Explore Books | BookNest</title>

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

<!-- PAGE HERO -->
<section class="catalog-hero">
    <div class="container">

        <span class="section-label">DISCOVER YOUR NEXT READ</span>

        <h1>Explore Our <span>Library.</span></h1>

        <p>
            Find your favourite books, discover new authors
            and explore a world full of knowledge.
        </p>

        <div class="catalog-breadcrumb">
            <a href="index.php">Home</a>
            <i class="fa-solid fa-angle-right"></i>
            <span>Explore Books</span>
        </div>

    </div>
</section>

<!-- BOOK COLLECTION -->
<section class="catalog-main">
    <div class="container">

        <div class="catalog-heading">
            <div>
                <span class="section-label">OUR COLLECTION</span>
                <h2>All Books</h2>
                <p>Explore our carefully selected book collection.</p>
            </div>
        </div>

        <!-- SEARCH -->
        <form class="catalog-search search-box" id="searchForm">
            <i class="fa-solid fa-magnifying-glass"></i>

            <input
                type="text"
                id="searchInput"
                placeholder="Search by book title or author..."
            >

            <button type="submit">Search</button>
        </form>

        <!-- CATEGORY FILTERS -->
        <div class="filters">

            <button class="filter-btn active" data-filter="all">
                All Books
            </button>

            <?php if ($categoriesQuery && mysqli_num_rows($categoriesQuery) > 0): ?>
                <?php while ($category = mysqli_fetch_assoc($categoriesQuery)): ?>

                    <?php
                    $categorySlug = strtolower(
                        preg_replace('/[^a-zA-Z0-9]/', '', $category['name'])
                    );
                    ?>

                    <button
                        class="filter-btn"
                        data-filter="<?php echo htmlspecialchars($categorySlug); ?>">
                        <?php echo htmlspecialchars($category['name']); ?>
                    </button>

                <?php endwhile; ?>
            <?php endif; ?>

        </div>

        <!-- BOOK GRID -->
        <div class="books-grid catalog-grid" id="booksGrid">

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

                    $coverClass = $coverClasses[$bookIndex % count($coverClasses)];

                    $bookSlug = $bookSlugs[$bookId] ?? strtolower(
                        trim(preg_replace('/[^a-zA-Z0-9]+/', '-', $title), '-')
                    );

                    $titleWords = htmlspecialchars($title);
                    $authorText = htmlspecialchars($author);
                    $categoryText = htmlspecialchars($categoryName);
                    ?>

                    <article class="book-card"
                        data-category="<?php echo htmlspecialchars($categorySlug); ?>">

                        <div class="book-cover <?php echo $coverClass; ?>">

                            <span>DISCOVER THE STORY</span>

                            <h3><?php echo $titleWords; ?></h3>

                            <div class="cover-icon">
                                <i class="fa-solid fa-book-open"></i>
                            </div>

                            <small><?php echo strtoupper($authorText); ?></small>

                        </div>

                        <div class="book-details">

                            <span class="category-tag">
                                <?php echo strtoupper($categoryText); ?>
                            </span>

                            <h3><?php echo $titleWords; ?></h3>

                            <p><?php echo $authorText; ?></p>

                            <div class="book-footer">

                                <span>
                                    <?php echo (int)$book['available_copies']; ?>
                                    copies available
                                </span>

                                <a
                                    href="book-details.php?book=<?php echo urlencode($bookSlug); ?>&id=<?php echo $bookId; ?>"
                                    aria-label="View <?php echo $titleWords; ?>">
                                    <i class="fa-solid fa-arrow-right"></i>
                                </a>

                            </div>

                        </div>

                    </article>

                    <?php $bookIndex++; ?>

                <?php endwhile; ?>

            <?php else: ?>

                <p>No books are currently available in the library.</p>

            <?php endif; ?>

        </div>

        <p class="empty-message" id="emptyMessage" hidden>
            No matching books found. Please try another search.
        </p>

    </div>
</section>

<!-- FOOTER -->
<footer class="footer">
    <div class="container">

        <div class="footer-grid">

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
                <a href="feedback.php">Feedback</a>
            </div>

            <div class="footer-column">
                <h4>Support</h4>
                <a href="contact.php">Contact Us</a>
                <a href="about.php">About BookNest</a>
            </div>

        </div>

        <div class="footer-bottom">
            <p>© 2026 BookNest. All Rights Reserved.</p>
            <p>Made for Book Lovers <i class="fa-solid fa-heart"></i></p>
        </div>

    </div>
</footer>

<script src="script.js"></script>

</body>
</html>
