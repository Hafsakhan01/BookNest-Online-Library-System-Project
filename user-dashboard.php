
<?php
session_start();
include "config.php";

// Check whether user is logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION["user_id"];
$user_name = $_SESSION["user_name"];

// Get total books
$booksQuery = mysqli_query($conn, "SELECT COUNT(*) AS total FROM books");
$totalBooks = mysqli_fetch_assoc($booksQuery)["total"];

// Get user's borrowing count
$borrowQuery = mysqli_prepare($conn, "SELECT COUNT(*) AS total FROM borrowings WHERE user_id = ?");
mysqli_stmt_bind_param($borrowQuery, "i", $user_id);
mysqli_stmt_execute($borrowQuery);
$borrowResult = mysqli_stmt_get_result($borrowQuery);
$totalBorrowings = mysqli_fetch_assoc($borrowResult)["total"];

// Get user's active reservations
$reserveQuery = mysqli_prepare($conn, "SELECT COUNT(*) AS total FROM reservations WHERE user_id = ? AND status IN ('pending','approved')");
mysqli_stmt_bind_param($reserveQuery, "i", $user_id);
mysqli_stmt_execute($reserveQuery);
$reserveResult = mysqli_stmt_get_result($reserveQuery);
$totalReservations = mysqli_fetch_assoc($reserveResult)["total"];

// Get latest books
$latestBooks = mysqli_query($conn, "SELECT title, author, available_copies FROM books ORDER BY id DESC LIMIT 5");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard | BookNest</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="style.css">

    <style>
        .user-dashboard {
            min-height: 100vh;
            background: #f7f7f0;
            display: flex;
            font-family: 'DM Sans', sans-serif;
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

        .user-sidebar .logo {
            color: white;
            font-family: 'Playfair Display', serif;
            font-size: 25px;
            text-decoration: none;
            margin-bottom: 45px;
        }

        .user-sidebar .logo span {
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

        .user-topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 35px;
        }

        .user-topbar h2 {
            color: #173f35;
            font-family: 'Playfair Display', serif;
            font-size: 28px;
        }

        .user-topbar p {
            color: #777;
            margin-top: 5px;
            font-size: 14px;
        }

        .user-avatar {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: #d5b66b;
            color: #173f35;
            display: grid;
            place-items: center;
            font-weight: 800;
            font-size: 20px;
        }

        .welcome-card {
            background: linear-gradient(120deg, #173f35, #28634f);
            padding: 35px;
            border-radius: 18px;
            color: white;
            margin-bottom: 28px;
        }

        .welcome-card span {
            color: #e2c77f;
            font-size: 12px;
            letter-spacing: 2px;
            font-weight: 700;
        }

        .welcome-card h1 {
            font-family: 'Playfair Display', serif;
            font-size: 32px;
            margin: 12px 0;
        }

        .welcome-card p {
            color: #e1e9e3;
            font-size: 14px;
        }

        .user-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 35px;
        }

        .user-stat {
            background: white;
            padding: 23px;
            border-radius: 14px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.04);
        }

        .user-stat i {
            font-size: 22px;
            color: #b7984f;
            margin-bottom: 15px;
        }

        .user-stat h3 {
            color: #173f35;
            font-size: 28px;
        }

        .user-stat p {
            color: #777;
            font-size: 13px;
            margin-top: 5px;
        }

        .books-section {
            background: white;
            padding: 25px;
            border-radius: 14px;
        }

        .books-section h2 {
            color: #173f35;
            font-family: 'Playfair Display', serif;
            margin-bottom: 20px;
        }

        .user-books {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        .user-books th,
        .user-books td {
            padding: 15px 10px;
            border-bottom: 1px solid #eee;
            font-size: 13px;
        }

        .user-books th {
            color: #777;
            font-weight: 600;
        }

        .user-books td {
            color: #333;
        }

        .available {
            color: #24754d;
            font-weight: 700;
        }

        .unavailable {
            color: #b65b4d;
            font-weight: 700;
        }

        @media(max-width: 850px) {
            .user-dashboard {
                flex-direction: column;
            }

            .user-sidebar {
                width: 100%;
                box-sizing: border-box;
            }

            .user-sidebar .logo {
                margin-bottom: 20px;
            }

            .user-nav {
                display: flex;
                flex-wrap: wrap;
            }

            .user-nav a {
                margin-right: 5px;
            }

            .user-logout {
                margin-top: 10px;
            }

            .user-main {
                padding: 20px;
            }
        }

        @media(max-width: 550px) {
            .user-stats {
                grid-template-columns: 1fr;
            }

            .user-topbar h2 {
                font-size: 22px;
            }

            .welcome-card h1 {
                font-size: 25px;
            }

            .books-section {
                overflow-x: auto;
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
            <a href="user-dashboard.php" class="active">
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

            <a href="profile.php">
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

        <header class="user-topbar">
            <div>
                <h2>My Dashboard</h2>
                <p>Welcome to your personal reading space.</p>
            </div>

            <div class="user-avatar">
                <?php echo strtoupper(substr($user_name, 0, 1)); ?>
            </div>
        </header>

        <section class="welcome-card">
            <span>WELCOME TO BOOKNEST</span>

            <h1>Hello, <?php echo htmlspecialchars($user_name); ?>!</h1>

            <p>Explore new books and continue your reading journey.</p>
        </section>

        <section class="user-stats">

            <div class="user-stat">
                <i class="fa-solid fa-book"></i>
                <h3><?php echo $totalBooks; ?></h3>
                <p>Books in Library</p>
            </div>

            <div class="user-stat">
                <i class="fa-solid fa-book-open"></i>
                <h3><?php echo $totalBorrowings; ?></h3>
                <p>My Borrowing Records</p>
            </div>

            <div class="user-stat">
                <i class="fa-solid fa-bookmark"></i>
                <h3><?php echo $totalReservations; ?></h3>
                <p>Active Reservations</p>
            </div>

        </section>

        <section class="books-section">

            <h2>Recently Added Books</h2>

            <table class="user-books">
                <thead>
                    <tr>
                        <th>Book Title</th>
                        <th>Author</th>
                        <th>Availability</th>
                    </tr>
                </thead>

                <tbody>

                <?php if ($latestBooks && mysqli_num_rows($latestBooks) > 0): ?>

                    <?php while ($book = mysqli_fetch_assoc($latestBooks)): ?>

                        <tr>
                            <td><?php echo htmlspecialchars($book["title"]); ?></td>

                            <td><?php echo htmlspecialchars($book["author"]); ?></td>

                            <td class="<?php echo $book["available_copies"] > 0 ? 'available' : 'unavailable'; ?>">
                                <?php echo $book["available_copies"] > 0 ? 'Available' : 'Not Available'; ?>
                            </td>
                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="3">No books have been added yet.</td>
                    </tr>

                <?php endif; ?>

                </tbody>
            </table>

        </section>

    </main>

</div>

</body>
</html>
