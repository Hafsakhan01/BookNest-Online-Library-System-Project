
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Contact Us | BookNest</title>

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
            <a href="books.php">Explore Books</a>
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


<!-- CONTACT HERO -->
<section class="contact-hero">

    <div class="container">

        <span class="section-label">WE ARE HERE TO HELP</span>

        <h1>Let's Start a <span>Conversation.</span></h1>

        <p>
            Have a question, suggestion or need assistance?
            Send us a message and share what's on your mind.
        </p>

        <div class="contact-breadcrumb">
            <a href="index.php">Home</a>
            <i class="fa-solid fa-angle-right"></i>
            <span>Contact Us</span>
        </div>

    </div>

</section>


<!-- CONTACT INFORMATION -->
<section class="contact-info-section">

    <div class="container">

        <div class="contact-info-grid">

            <div class="contact-info-card">
                <div class="contact-info-icon">
                    <i class="fa-solid fa-envelope"></i>
                </div>

                <h3>Email Support</h3>

                <p>
                    Have questions about our library?
                    Contact our support team.
                </p>

                <a href="#contactForm">Send a message <i class="fa-solid fa-arrow-right"></i></a>
            </div>


            <div class="contact-info-card">
                <div class="contact-info-icon">
                    <i class="fa-solid fa-comments"></i>
                </div>

                <h3>General Enquiries</h3>

                <p>
                    Share your questions, ideas,
                    suggestions and concerns.
                </p>

                <a href="#contactForm">Write to us <i class="fa-solid fa-arrow-right"></i></a>
            </div>


            <div class="contact-info-card">
                <div class="contact-info-icon">
                    <i class="fa-solid fa-book-open"></i>
                </div>

                <h3>Library Assistance</h3>

                <p>
                    Need help with books, reservations
                    or your library account?
                </p>

                <a href="#contactForm">Get assistance <i class="fa-solid fa-arrow-right"></i></a>
            </div>

        </div>

    </div>

</section>


<!-- CONTACT FORM SECTION -->
<section class="contact-main-section">

    <div class="container contact-layout">


        <!-- LEFT CONTENT -->
        <div class="contact-left">

            <span class="section-label">GET IN TOUCH</span>

            <h2>We Would Love<br>To Hear From You.</h2>

            <p>
                Your thoughts and suggestions help us make
                BookNest better. Whether you need assistance
                or simply want to share an idea, feel free
                to reach out.
            </p>


            <div class="contact-points">

                <div class="contact-point">
                    <i class="fa-solid fa-circle-check"></i>
                    <span>Share your ideas and suggestions.</span>
                </div>

                <div class="contact-point">
                    <i class="fa-solid fa-circle-check"></i>
                    <span>Ask questions about library services.</span>
                </div>

                <div class="contact-point">
                    <i class="fa-solid fa-circle-check"></i>
                    <span>Get help with your library experience.</span>
                </div>

            </div>


            <div class="contact-decoration">
                <i class="fa-solid fa-book-open-reader"></i>

                <div>
                    <strong>BookNest Community</strong>
                    <small>Connecting readers with knowledge.</small>
                </div>
            </div>

        </div>


        <!-- RIGHT FORM -->
        <div class="contact-form-card">

            <div class="contact-form-heading">

                <span class="section-label">YOUR MESSAGE MATTERS</span>

                <h3>Send Us a Message</h3>

                <p>Fill out the form below and let us know how we can help.</p>

            </div>


            <form id="contactForm" class="contact-form">


                <!-- NAME -->
                <div class="contact-form-group">

                    <label for="contactName">Full Name</label>

                    <div class="contact-input">
                        <i class="fa-regular fa-user"></i>

                        <input
                            type="text"
                            id="contactName"
                            placeholder="Enter your full name"
                            minlength="3"
                            required
                        >
                    </div>

                </div>


                <!-- EMAIL -->
                <div class="contact-form-group">

                    <label for="contactEmail">Email Address</label>

                    <div class="contact-input">
                        <i class="fa-regular fa-envelope"></i>

                        <input
                            type="email"
                            id="contactEmail"
                            placeholder="Enter your email address"
                            required
                        >
                    </div>

                </div>


                <!-- SUBJECT -->
                <div class="contact-form-group">

                    <label for="contactSubject">Subject</label>

                    <div class="contact-input">
                        <i class="fa-solid fa-heading"></i>

                        <input
                            type="text"
                            id="contactSubject"
                            placeholder="What is your message about?"
                            required
                        >
                    </div>

                </div>


                <!-- MESSAGE -->
                <div class="contact-form-group">

                    <label for="contactMessage">Your Message</label>

                    <textarea
                        id="contactMessage"
                        rows="5"
                        placeholder="Write your message here..."
                        minlength="10"
                        required
                    ></textarea>

                </div>


                <!-- SUBMIT -->
                <button type="submit" class="contact-submit">

                    Send Message
                    <i class="fa-solid fa-paper-plane"></i>

                </button>

                <p id="contactResponse" class="contact-response"></p>

                <small class="contact-form-note">
                    <i class="fa-solid fa-shield-halved"></i>
                    Your information will be handled carefully.
                </small>

            </form>

        </div>

    </div>

</section>


<!-- FAQ SECTION -->
<section class="contact-faq">

    <div class="container">

        <div class="section-heading centered">

            <div>
                <span class="section-label">NEED QUICK HELP?</span>
                <h2>Frequently Asked Questions</h2>
                <p>Some helpful information about BookNest.</p>
            </div>

        </div>


        <div class="faq-grid">

            <div class="faq-card">
                <i class="fa-solid fa-book"></i>

                <h3>How can I find books?</h3>

                <p>
                    Visit the Explore Books section and use
                    the search and category filters to discover books.
                </p>
            </div>


            <div class="faq-card">
                <i class="fa-solid fa-user"></i>

                <h3>How can I create an account?</h3>

                <p>
                    Visit the Registration page and fill in
                    your details to create a library account.
                </p>
            </div>


            <div class="faq-card">
                <i class="fa-solid fa-bookmark"></i>

                <h3>Can I reserve a book?</h3>

                <p>
                    Registered users will be able to request
                    book reservations through their accounts.
                </p>
            </div>


            <div class="faq-card">
                <i class="fa-solid fa-star"></i>

                <h3>Can I share my feedback?</h3>

                <p>
                    Yes! Visit our Feedback page to rate
                    your experience and share suggestions.
                </p>
            </div>

        </div>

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
                <a href="#top" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                <a href="#top" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                <a href="#top" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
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
        <p>Made for Book Lovers <i class="fa-solid fa-heart"></i></p>
    </div>

</footer>


<script src="script.js"></script>

</body>
</html>
