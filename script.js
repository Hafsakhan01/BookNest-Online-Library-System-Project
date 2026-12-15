/* MOBILE NAVIGATION */

const menuBtn = document.getElementById("menuBtn");
const navLinks = document.getElementById("navLinks");

if (menuBtn && navLinks) {
    menuBtn.addEventListener("click", function () {
        navLinks.classList.toggle("show");

        menuBtn.innerHTML = navLinks.classList.contains("show")
            ? '<i class="fa-solid fa-xmark"></i>'
            : '<i class="fa-solid fa-bars"></i>';
    });

    document.querySelectorAll(".nav-links a").forEach(function (link) {
        link.addEventListener("click", function () {
            navLinks.classList.remove("show");
            menuBtn.innerHTML = '<i class="fa-solid fa-bars"></i>';
        });
    });
}


/* BOOK SEARCH AND FILTER */

const filterButtons = document.querySelectorAll(".filter-btn");
const bookCards = document.querySelectorAll(".book-card");
const searchInput = document.getElementById("searchInput");
const searchForm = document.getElementById("searchForm");
const emptyMessage = document.getElementById("emptyMessage");

let selectedCategory = "all";

function updateBooks() {
    const searchValue = searchInput
        ? searchInput.value.toLowerCase().trim()
        : "";

    let visibleCount = 0;

    bookCards.forEach(function (card) {
        const category = card.dataset.category;
        const text = card.innerText.toLowerCase();

        const categoryMatch =
            selectedCategory === "all" ||
            selectedCategory === category;

        const searchMatch = text.includes(searchValue);

        if (categoryMatch && searchMatch) {
            card.style.display = "";
            visibleCount++;
        } else {
            card.style.display = "none";
        }
    });

    if (emptyMessage) {
        emptyMessage.hidden = visibleCount > 0;
    }
}


// FILTER BUTTONS

filterButtons.forEach(function (button) {
    button.addEventListener("click", function () {
        filterButtons.forEach(function (item) {
            item.classList.remove("active");
        });

        button.classList.add("active");
        selectedCategory = button.dataset.filter;
        updateBooks();
    });
});


// SEARCH FORM

if (searchForm) {
    searchForm.addEventListener("submit", function (event) {
        event.preventDefault();

        selectedCategory = "all";

        filterButtons.forEach(function (button) {
            button.classList.toggle(
                "active",
                button.dataset.filter === "all"
            );
        });

        updateBooks();

        const booksSection = document.getElementById("books");

        if (booksSection) {
            booksSection.scrollIntoView({ behavior: "smooth" });
        }
    });
}


/* FEEDBACK STAR RATING */

const feedbackStars = document.querySelectorAll("#ratingStars button");
const feedbackRatingInput = document.getElementById("selectedRating");
const feedbackRatingHint = document.getElementById("ratingHint");
const feedbackForm = document.getElementById("feedbackForm");

function updateFeedbackStars(rating) {
    if (!feedbackRatingInput) return;

    feedbackRatingInput.value = rating;

    feedbackStars.forEach(function (star) {
        const starValue = Number(star.dataset.rating);

        star.classList.toggle(
            "selected",
            starValue <= rating
        );
    });

    if (feedbackRatingHint) {
        const ratingLabels = {
            1: "Poor Experience",
            2: "Fair Experience",
            3: "Good Experience",
            4: "Very Good Experience",
            5: "Excellent Experience"
        };

        feedbackRatingHint.textContent =
            ratingLabels[rating] || "No rating selected";
    }
}


// Select rating when a star is clicked

feedbackStars.forEach(function (star) {
    star.addEventListener("click", function () {
        const rating = Number(this.dataset.rating);
        updateFeedbackStars(rating);
    });
});


// Display previously selected rating

if (feedbackRatingInput && Number(feedbackRatingInput.value) > 0) {
    updateFeedbackStars(Number(feedbackRatingInput.value));
}


// Validate feedback before submitting

if (feedbackForm) {
    feedbackForm.addEventListener("submit", function (event) {
        const rating = Number(feedbackRatingInput.value);

        if (rating < 1 || rating > 5) {
            event.preventDefault();

            if (feedbackRatingHint) {
                feedbackRatingHint.textContent =
                    "Please select a star rating first.";
            }
        }
    });
}


// LOGIN PAGE: SHOW / HIDE PASSWORD

const togglePassword = document.getElementById("togglePassword");
const loginPassword = document.getElementById("loginPassword");

if (togglePassword && loginPassword) {
    togglePassword.addEventListener("click", function () {
        const isHidden = loginPassword.type === "password";

        loginPassword.type = isHidden ? "text" : "password";

        togglePassword.innerHTML = isHidden
            ? '<i class="fa-regular fa-eye-slash"></i>'
            : '<i class="fa-regular fa-eye"></i>';

        togglePassword.setAttribute(
            "aria-label",
            isHidden ? "Hide password" : "Show password"
        );
    });
}


// LOGIN FORM VALIDATION

const loginForm = document.getElementById("loginForm");

if (loginForm) {
    loginForm.addEventListener("submit", function (event) {
        const email = document.getElementById("loginEmail").value.trim();
        const password = document.getElementById("loginPassword").value;

        if (!email || !password) {
            event.preventDefault();
            alert("Please enter your email and password.");
            return;
        }
    });
}


// REGISTRATION: SHOW / HIDE PASSWORD

function setupPasswordToggle(buttonId, inputId) {
    const button = document.getElementById(buttonId);
    const input = document.getElementById(inputId);

    if (!button || !input) return;

    button.addEventListener("click", function () {
        const isHidden = input.type === "password";

        input.type = isHidden ? "text" : "password";

        button.innerHTML = isHidden
            ? '<i class="fa-regular fa-eye-slash"></i>'
            : '<i class="fa-regular fa-eye"></i>';
    });
}

setupPasswordToggle("toggleRegisterPassword", "registerPassword");
setupPasswordToggle("toggleConfirmPassword", "confirmPassword");


// REGISTRATION FORM VALIDATION

const registerForm = document.getElementById("registerForm");

if (registerForm) {
    registerForm.addEventListener("submit", function (event) {
        const fullName = document.getElementById("fullName").value.trim();
        const email = document.getElementById("registerEmail").value.trim();
        const phone = document.getElementById("phoneNumber").value.trim();
        const password = document.getElementById("registerPassword").value;
        const confirmPassword = document.getElementById("confirmPassword").value;
        const terms = document.getElementById("termsCheck").checked;
        const message = document.getElementById("registerMessage");

        function showError(text) {
            event.preventDefault();

            if (message) {
                message.textContent = text;
            }
        }

        if (fullName.length < 3) {
            showError("Please enter your full name.");
            return;
        }

        if (!email) {
            showError("Please enter your email address.");
            return;
        }

        if (!/^03[0-9]{9}$/.test(phone)) {
            showError("Please enter a valid Pakistani mobile number.");
            return;
        }

        if (password.length < 8) {
            showError("Password must contain at least 8 characters.");
            return;
        }

        if (password !== confirmPassword) {
            showError("Passwords do not match.");
            return;
        }

        if (!terms) {
            showError("Please accept the Terms and Conditions.");
            return;
        }
    });
}


// CONTACT FORM FRONTEND PREVIEW

const contactForm = document.getElementById("contactForm");

if (contactForm) {
    contactForm.addEventListener("submit", function (event) {
        event.preventDefault();

        const name = document.getElementById("contactName").value.trim();
        const email = document.getElementById("contactEmail").value.trim();
        const subject = document.getElementById("contactSubject").value.trim();
        const message = document.getElementById("contactMessage").value.trim();
        const response = document.getElementById("contactResponse");

        if (name.length < 3) {
            response.textContent = "Please enter your full name.";
            return;
        }

        if (!email) {
            response.textContent = "Please enter your email address.";
            return;
        }

        if (!subject || message.length < 10) {
            response.textContent = "Please complete your subject and message.";
            return;
        }

        response.textContent =
            "Thank you! Your message preview is ready. Backend connection will be added later.";

        console.log("Name:", name);
        console.log("Email:", email);
        console.log("Subject:", subject);
        console.log("Message:", message);
    });
}


// MANAGE BOOKS - DATABASE CONNECTED

const manageBookForm = document.getElementById("manageBookForm");

if (manageBookForm) {
    const bookTableBody = document.getElementById("bookTableBody");
    const bookModal = document.getElementById("bookModal");
    const modalTitle = document.getElementById("modalTitle");
    const addBookBtn = document.getElementById("addBookBtn");
    const closeBookModal = document.getElementById("closeBookModal");
    const cancelBook = document.getElementById("cancelBook");
    const searchField = document.getElementById("adminBookSearch");
    const categoryFilter = document.getElementById("categoryFilter");
    const bookFormMessage = document.getElementById("bookFormMessage");

    const bookName = document.getElementById("bookName");
    const bookAuthor = document.getElementById("bookAuthor");
    const bookCategory = document.getElementById("bookCategory");
    const bookISBN = document.getElementById("bookISBN");
    const bookCopies = document.getElementById("bookCopies");
    const bookDescription = document.getElementById("bookDescription");

    let books = [];
    let categories = [];
    let editingBookId = null;

    const API_URL = "manage-books.php";

    async function bookRequest(action, data = null) {
        const options = {
            method: data ? "POST" : "GET",
            credentials: "same-origin",
            headers: {}
        };

        if (data) {
            options.headers["Content-Type"] = "application/json";
            options.body = JSON.stringify(data);
        }

        const response = await fetch(
            API_URL + "?action=" + action,
            options
        );

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(result.message || "Something went wrong.");
        }

        return result.data;
    }

    async function loadBookCategories() {
        try {
            const data = await bookRequest("categories");

            categories = data.categories || [];

            bookCategory.replaceChildren();

            const defaultOption = document.createElement("option");
            defaultOption.value = "";
            defaultOption.textContent = "Select Category";
            bookCategory.appendChild(defaultOption);

            categoryFilter.replaceChildren();

            const allOption = document.createElement("option");
            allOption.value = "all";
            allOption.textContent = "All Categories";
            categoryFilter.appendChild(allOption);

            categories.forEach(function (category) {
                const formOption = document.createElement("option");
                formOption.value = category.id;
                formOption.textContent = category.name;
                bookCategory.appendChild(formOption);

                const filterOption = document.createElement("option");
                filterOption.value = category.id;
                filterOption.textContent = category.name;
                categoryFilter.appendChild(filterOption);
            });
        } catch (error) {
            console.error("Category loading error:", error);
            bookFormMessage.textContent = error.message;
        }
    }

    async function loadBooks() {
        try {
            const data = await bookRequest("list");

            books = data.books || [];

            renderBooks();
            updateBookStatistics(data.stats);
        } catch (error) {
            console.error("Book loading error:", error);

            bookTableBody.replaceChildren();

            document.getElementById("bookEmptyMessage").hidden = false;
            document.getElementById("bookEmptyMessage").textContent =
                error.message;
        }
    }

    function updateBookStatistics(stats) {
        if (!stats) return;

        document.getElementById("totalBooks").textContent =
            stats.total_books;

        document.getElementById("availableBooks").textContent =
            stats.available_copies;

        document.getElementById("totalCategories").textContent =
            stats.total_categories;

        document.getElementById("unavailableBooks").textContent =
            stats.unavailable_books;
    }

    function renderBooks() {
        bookTableBody.replaceChildren();

        const search = searchField.value.toLowerCase().trim();
        const selectedCategory = categoryFilter.value;

        const filteredBooks = books.filter(function (book) {
            const searchMatch =
                (book.title || "").toLowerCase().includes(search) ||
                (book.author || "").toLowerCase().includes(search) ||
                (book.isbn || "").toLowerCase().includes(search);

            const categoryMatch =
                selectedCategory === "all" ||
                String(book.category_id) === selectedCategory;

            return searchMatch && categoryMatch;
        });

        filteredBooks.forEach(function (book) {
            const row = document.createElement("tr");

            const detailsCell = document.createElement("td");
            const bookDetails = document.createElement("div");
            bookDetails.className = "book-table-title";

            const iconBox = document.createElement("div");
            iconBox.className = "book-table-icon";

            const icon = document.createElement("i");
            icon.className = "fa-solid fa-book";
            iconBox.appendChild(icon);

            const titleBox = document.createElement("div");

            const title = document.createElement("strong");
            title.textContent = book.title;

            const idText = document.createElement("small");
            idText.textContent = "Book ID: #" + book.id;

            titleBox.append(title, idText);
            bookDetails.append(iconBox, titleBox);
            detailsCell.appendChild(bookDetails);

            const authorCell = document.createElement("td");
            authorCell.textContent = book.author;

            const categoryCell = document.createElement("td");
            categoryCell.textContent = book.category_name || "Uncategorized";

            const isbnCell = document.createElement("td");
            isbnCell.textContent = book.isbn || "Not added";

            const copiesCell = document.createElement("td");
            copiesCell.textContent =
                book.available_copies + " / " + book.total_copies;

            const statusCell = document.createElement("td");
            const status = document.createElement("span");

            status.className = Number(book.available_copies) > 0
                ? "table-status available"
                : "table-status unavailable";

            status.textContent = Number(book.available_copies) > 0
                ? "Available"
                : "Out of Stock";

            statusCell.appendChild(status);

            const actionCell = document.createElement("td");
            const actions = document.createElement("div");
            actions.className = "book-action-buttons";

            const editButton = document.createElement("button");
            editButton.type = "button";
            editButton.className = "book-edit-btn";
            editButton.title = "Edit Book";
            editButton.innerHTML = '<i class="fa-solid fa-pen"></i>';
            editButton.addEventListener("click", function () {
                openEditForm(book);
            });

            const deleteButton = document.createElement("button");
            deleteButton.type = "button";
            deleteButton.className = "book-delete-btn";
            deleteButton.title = "Delete Book";
            deleteButton.innerHTML = '<i class="fa-solid fa-trash"></i>';
            deleteButton.addEventListener("click", function () {
                deleteBook(book.id);
            });

            actions.append(editButton, deleteButton);
            actionCell.appendChild(actions);

            row.append(
                detailsCell,
                authorCell,
                categoryCell,
                isbnCell,
                copiesCell,
                statusCell,
                actionCell
            );

            bookTableBody.appendChild(row);
        });

        document.getElementById("bookCountText").textContent =
            "Showing " + filteredBooks.length +
            " of " + books.length + " books";

        document.getElementById("bookEmptyMessage").hidden =
            filteredBooks.length !== 0;
    }

    function openAddForm() {
        manageBookForm.reset();
        editingBookId = null;

        modalTitle.textContent = "Add New Book";
        bookFormMessage.textContent = "";
        bookModal.hidden = false;
        bookName.focus();
    }

    function openEditForm(book) {
        editingBookId = Number(book.id);

        modalTitle.textContent = "Edit Book Details";
        bookName.value = book.title || "";
        bookAuthor.value = book.author || "";
        bookCategory.value = String(book.category_id);
        bookISBN.value = book.isbn || "";
        bookCopies.value = book.total_copies;
        bookDescription.value = book.description || "";

        bookFormMessage.textContent = "";
        bookModal.hidden = false;
    }

    function closeModal() {
        bookModal.hidden = true;
        manageBookForm.reset();
        editingBookId = null;
        bookFormMessage.textContent = "";
    }

    addBookBtn.addEventListener("click", openAddForm);
    closeBookModal.addEventListener("click", closeModal);
    cancelBook.addEventListener("click", closeModal);

    bookModal.addEventListener("click", function (event) {
        if (event.target === bookModal) {
            closeModal();
        }
    });

    manageBookForm.addEventListener("submit", async function (event) {
        event.preventDefault();

        const title = bookName.value.trim();
        const author = bookAuthor.value.trim();
        const category_id = Number(bookCategory.value);
        const isbn = bookISBN.value.trim();
        const total_copies = Number(bookCopies.value);
        const description = bookDescription.value.trim();

        if (
            !title ||
            !author ||
            !category_id ||
            !Number.isInteger(total_copies) ||
            total_copies < 1
        ) {
            bookFormMessage.textContent =
                "Please complete all required fields correctly.";
            return;
        }

        const bookData = {
            id: editingBookId,
            title,
            author,
            category_id,
            isbn,
            total_copies,
            description
        };

        const saveButton = manageBookForm.querySelector(
            'button[type="submit"]'
        );

        saveButton.disabled = true;
        saveButton.textContent = "Saving...";

        try {
            const result = await bookRequest("save", bookData);

            alert(result.message);
            closeModal();
            await loadBooks();
        } catch (error) {
            bookFormMessage.textContent = error.message;
        } finally {
            saveButton.disabled = false;
            saveButton.innerHTML =
                '<i class="fa-solid fa-check"></i> Save Book';
        }
    });

    async function deleteBook(id) {
        const confirmed = confirm(
            "Are you sure you want to delete this book?"
        );

        if (!confirmed) return;

        try {
            const result = await bookRequest("delete", { id: Number(id) });

            alert(result.message);
            await loadBooks();
        } catch (error) {
            alert(error.message);
        }
    }

    searchField.addEventListener("input", renderBooks);
    categoryFilter.addEventListener("change", renderBooks);

    async function initializeBookManagement() {
        await loadBookCategories();
        await loadBooks();
    }

    initializeBookManagement();
}


// =========================================
// MANAGE USERS - DATABASE CONNECTED
// =========================================

const usersTableBody = document.getElementById("usersTableBody");

if (usersTableBody) {

    let users = [];

    const userSearch = document.getElementById("userSearch");
    const userStatusFilter = document.getElementById("userStatusFilter");
    const userEmptyMessage = document.getElementById("userEmptyMessage");
    const userModal = document.getElementById("userModal");

    async function userRequest(action, data = null) {

        const options = {
            method: data ? "POST" : "GET",
            credentials: "same-origin",
            headers: {}
        };

        if (data) {
            options.headers["Content-Type"] = "application/json";
            options.body = JSON.stringify(data);
        }

        const response = await fetch(
            "manage-users.php?action=" + action,
            options
        );

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(result.message || "Something went wrong.");
        }

        return result.data;
    }

    function getUserInitials(name) {
        return name
            .trim()
            .split(/\s+/)
            .slice(0, 2)
            .map(word => word.charAt(0).toUpperCase())
            .join("");
    }

    function formatUserDate(dateValue) {

        if (!dateValue) return "N/A";

        const date = new Date(dateValue.replace(" ", "T"));

        if (isNaN(date.getTime())) return "N/A";

        return date.toLocaleDateString("en-GB", {
            day: "2-digit",
            month: "short",
            year: "numeric"
        });
    }

    async function loadUsers() {

        try {

            const data = await userRequest("list");

            users = data.users.map(user => ({
                id: Number(user.id),
                name: user.full_name,
                email: user.email,
                joined: formatUserDate(user.created_at),
                borrowed: Number(user.borrowed_count),
                status: user.status,
                initials: getUserInitials(user.full_name)
            }));

            updateUserStats(data.stats);
            renderUsers();

        } catch (error) {

            console.error("Users loading error:", error);

            usersTableBody.replaceChildren();

            userEmptyMessage.hidden = false;
            userEmptyMessage.textContent = error.message;

            document.getElementById("usersCountText").textContent =
                "Unable to load members";
        }
    }

    function updateUserStats(stats) {

        document.getElementById("totalMembers").textContent =
            stats.totalMembers;

        document.getElementById("activeMembers").textContent =
            stats.activeMembers;

        document.getElementById("inactiveMembers").textContent =
            stats.inactiveMembers;

        document.getElementById("activeBorrowers").textContent =
            stats.activeBorrowers;
    }

    function renderUsers() {

        usersTableBody.replaceChildren();

        const searchText = userSearch.value.toLowerCase().trim();
        const selectedStatus = userStatusFilter.value;

        const filteredUsers = users.filter(function(user) {

            const matchesSearch =
                user.name.toLowerCase().includes(searchText) ||
                user.email.toLowerCase().includes(searchText);

            const matchesStatus =
                selectedStatus === "all" ||
                user.status === selectedStatus;

            return matchesSearch && matchesStatus;
        });

        filteredUsers.forEach(function(user, index) {

            const row = document.createElement("tr");

            const memberCell = document.createElement("td");
            const memberBox = document.createElement("div");
            memberBox.className = "user-table-member";

            const avatar = document.createElement("div");

            const avatarClasses = [
                "",
                "avatar-gold",
                "avatar-blue",
                "avatar-purple"
            ];

            avatar.className =
                "user-table-avatar " +
                avatarClasses[index % avatarClasses.length];

            avatar.textContent = user.initials;

            const nameBox = document.createElement("div");

            const name = document.createElement("strong");
            name.textContent = user.name;

            const id = document.createElement("small");
            id.textContent = "Member #" + user.id;

            nameBox.append(name, id);
            memberBox.append(avatar, nameBox);
            memberCell.appendChild(memberBox);

            const emailCell = document.createElement("td");
            emailCell.textContent = user.email;

            const dateCell = document.createElement("td");
            dateCell.textContent = user.joined;

            const borrowedCell = document.createElement("td");
            borrowedCell.textContent = user.borrowed;

            const statusCell = document.createElement("td");
            const statusBadge = document.createElement("span");

            statusBadge.className =
                user.status === "active"
                    ? "user-status-badge user-status-active"
                    : "user-status-badge user-status-inactive";

            statusBadge.textContent =
                user.status === "active" ? "Active" : "Inactive";

            statusCell.appendChild(statusBadge);

            const actionCell = document.createElement("td");
            const actionBox = document.createElement("div");
            actionBox.className = "user-action-buttons";

            const viewButton = document.createElement("button");
            viewButton.type = "button";
            viewButton.className = "view-user-btn";
            viewButton.title = "View Profile";
            viewButton.innerHTML = '<i class="fa-solid fa-eye"></i>';

            viewButton.addEventListener("click", function() {
                showUserProfile(user.id);
            });

            const toggleButton = document.createElement("button");
            toggleButton.type = "button";
            toggleButton.className = "toggle-user-btn";

            toggleButton.title =
                user.status === "active"
                    ? "Deactivate Account"
                    : "Activate Account";

            toggleButton.innerHTML =
                user.status === "active"
                    ? '<i class="fa-solid fa-user-slash"></i>'
                    : '<i class="fa-solid fa-user-check"></i>';

            toggleButton.addEventListener("click", function() {
                changeUserStatus(user.id);
            });

            actionBox.append(viewButton, toggleButton);
            actionCell.appendChild(actionBox);

            row.append(
                memberCell,
                emailCell,
                dateCell,
                borrowedCell,
                statusCell,
                actionCell
            );

            usersTableBody.appendChild(row);
        });

        userEmptyMessage.hidden = filteredUsers.length !== 0;
        userEmptyMessage.textContent = "No users found.";

        document.getElementById("usersCountText").textContent =
            "Showing " + filteredUsers.length +
            " of " + users.length + " members";
    }

    function showUserProfile(userId) {

        const user = users.find(item => item.id === userId);

        if (!user) return;

        document.getElementById("modalAvatar").textContent =
            user.initials;

        document.getElementById("modalUserName").textContent =
            user.name;

        document.getElementById("modalUserEmail").textContent =
            user.email;

        document.getElementById("modalUserId").textContent =
            "#" + user.id;

        document.getElementById("modalJoinDate").textContent =
            user.joined;

        document.getElementById("modalBorrowed").textContent =
            user.borrowed;

        document.getElementById("modalStatus").textContent =
            user.status === "active" ? "Active" : "Inactive";

        userModal.hidden = false;
    }

    async function changeUserStatus(userId) {

        const user = users.find(item => item.id === userId);

        if (!user) return;

        const newStatus =
            user.status === "active" ? "inactive" : "active";

        const confirmed = confirm(
            "Are you sure you want to " +
            (newStatus === "active" ? "activate " : "deactivate ") +
            user.name + "'s account?"
        );

        if (!confirmed) return;

        try {

            await userRequest("toggle", {
                id: user.id,
                status: newStatus
            });

            alert("Account status updated successfully.");
            await loadUsers();

        } catch (error) {

            console.error("Status update error:", error);
            alert(error.message);
        }
    }

    function closeUserProfile() {
        userModal.hidden = true;
    }

    document.getElementById("closeUserModal").addEventListener(
        "click",
        closeUserProfile
    );

    document.getElementById("doneUserModal").addEventListener(
        "click",
        closeUserProfile
    );

    userModal.addEventListener("click", function(event) {
        if (event.target === userModal) {
            closeUserProfile();
        }
    });

    userSearch.addEventListener("input", renderUsers);
    userStatusFilter.addEventListener("change", renderUsers);

    loadUsers();
}


// =========================================
// BORROW REQUESTS - DATABASE CONNECTED
// =========================================

const borrowTableBody = document.getElementById("borrowTableBody");

if (borrowTableBody) {

    const borrowSearch = document.getElementById("borrowSearch");
    const borrowStatusFilter = document.getElementById("borrowStatusFilter");
    const borrowCountText = document.getElementById("borrowCountText");
    const borrowEmptyMessage = document.getElementById("borrowEmptyMessage");

    let borrowRequests = [];
    let borrowStats = {};

    async function borrowAPI(action, data = null) {

        const options = {
            method: data ? "POST" : "GET",
            headers: {}
        };

        const url = "borrow-actions.php?action=" + action;

        if (data) {
            options.headers["Content-Type"] = "application/json";
            options.body = JSON.stringify(data);
        }

        const response = await fetch(url, options);
        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(result.message || "Something went wrong.");
        }

        return result.data;
    }

    function formatBorrowDate(dateValue) {

        if (!dateValue) return "N/A";

        const date = new Date(
            dateValue.length === 10
                ? dateValue + "T00:00:00"
                : dateValue.replace(" ", "T")
        );

        if (isNaN(date.getTime())) return dateValue;

        return date.toLocaleDateString("en-GB", {
            day: "2-digit",
            month: "short",
            year: "numeric"
        });
    }

    function updateBorrowStatistics() {

        const pending = document.getElementById("pendingRequests");
        const approved = document.getElementById("approvedRequests");
        const borrowed = document.getElementById("borrowedRequests");
        const returned = document.getElementById("returnedRequests");

        if (pending) pending.textContent = borrowStats.pending || 0;
        if (approved) approved.textContent = borrowStats.approved || 0;
        if (borrowed) borrowed.textContent = borrowStats.borrowed || 0;
        if (returned) returned.textContent = borrowStats.returned || 0;
    }

    function renderBorrowRequests() {

        borrowTableBody.replaceChildren();

        const searchText = borrowSearch
            ? borrowSearch.value.toLowerCase().trim()
            : "";

        const selectedStatus = borrowStatusFilter
            ? borrowStatusFilter.value.toLowerCase()
            : "all";

        const filteredRequests = borrowRequests.filter(request => {

            const member = (request.full_name || "").toLowerCase();
            const email = (request.email || "").toLowerCase();
            const book = (request.title || "").toLowerCase();

            const matchesSearch =
                member.includes(searchText) ||
                email.includes(searchText) ||
                book.includes(searchText);

            const matchesStatus =
                selectedStatus === "all" ||
                selectedStatus === "" ||
                request.status === selectedStatus;

            return matchesSearch && matchesStatus;
        });

        filteredRequests.forEach(request => {

            const row = document.createElement("tr");

            const memberCell = document.createElement("td");
            const memberDiv = document.createElement("div");
            memberDiv.className = "borrow-member";

            const avatar = document.createElement("div");
            avatar.className = "borrow-member-avatar";

            const memberName = request.full_name || "Unknown User";

            avatar.textContent = memberName
                .split(" ")
                .map(part => part.charAt(0))
                .slice(0, 2)
                .join("")
                .toUpperCase();

            const nameDiv = document.createElement("div");
            nameDiv.className = "borrow-member-name";

            const nameStrong = document.createElement("strong");
            nameStrong.textContent = memberName;

            const emailSmall = document.createElement("small");
            emailSmall.textContent = request.email || "";

            nameDiv.append(nameStrong, emailSmall);
            memberDiv.append(avatar, nameDiv);
            memberCell.appendChild(memberDiv);

            const bookCell = document.createElement("td");
            bookCell.textContent = request.title || "Unknown Book";

            const requestDateCell = document.createElement("td");
            requestDateCell.textContent =
                formatBorrowDate(request.requested_at);

            const dueDateCell = document.createElement("td");
            dueDateCell.textContent =
                formatBorrowDate(request.due_date);

            const statusCell = document.createElement("td");
            const statusBadge = document.createElement("span");

            statusBadge.className =
                "request-status request-" + request.status;

            statusBadge.textContent =
                request.status.charAt(0).toUpperCase() +
                request.status.slice(1);

            statusCell.appendChild(statusBadge);

            const actionCell = document.createElement("td");
            actionCell.className = "borrow-actions";

            function createActionButton(label, status, className) {

                const button = document.createElement("button");

                button.type = "button";
                button.textContent = label;
                button.className = className;

                button.addEventListener("click", function() {
                    changeBorrowStatus(request.id, status);
                });

                actionCell.appendChild(button);
            }

            if (request.status === "pending") {
                createActionButton("Approve", "approved", "approve-btn");
                createActionButton("Reject", "rejected", "reject-btn");
            }

            if (request.status === "approved") {
                createActionButton("Issue Book", "borrowed", "issue-btn");
            }

            if (request.status === "borrowed") {
                createActionButton("Mark Returned", "returned", "return-btn");
            }

            row.append(
                memberCell,
                bookCell,
                requestDateCell,
                dueDateCell,
                statusCell,
                actionCell
            );

            borrowTableBody.appendChild(row);
        });

        if (borrowCountText) {
            borrowCountText.textContent =
                "Showing " + filteredRequests.length +
                " of " + borrowRequests.length + " requests";
        }

        if (borrowEmptyMessage) {
            borrowEmptyMessage.hidden = filteredRequests.length !== 0;
        }
    }

    async function changeBorrowStatus(requestId, newStatus) {

        const messages = {
            approved: "Approve this borrow request?",
            rejected: "Reject this borrow request?",
            borrowed: "Issue this book to the member?",
            returned: "Mark this book as returned?"
        };

        if (!confirm(messages[newStatus])) return;

        try {

            const result = await borrowAPI("update", {
                id: requestId,
                status: newStatus
            });

            alert(result.message || "Request updated successfully.");

            await loadBorrowRequests();

        } catch (error) {
            alert(error.message);
        }
    }

    async function loadBorrowRequests() {

        try {

            const data = await borrowAPI("list");

            borrowRequests = data.requests || [];
            borrowStats = data.stats || {};

            updateBorrowStatistics();
            renderBorrowRequests();

        } catch (error) {

            console.error("Borrow Requests Error:", error);

            borrowTableBody.replaceChildren();

            if (borrowEmptyMessage) {
                borrowEmptyMessage.hidden = false;
                borrowEmptyMessage.textContent = error.message;
            }

            if (borrowCountText) {
                borrowCountText.textContent = "Unable to load requests";
            }
        }
    }

    if (borrowSearch) {
        borrowSearch.addEventListener("input", renderBorrowRequests);
    }

    if (borrowStatusFilter) {
        borrowStatusFilter.addEventListener("change", renderBorrowRequests);
    }

    loadBorrowRequests();
}


// =========================================
// MANAGE CATEGORIES - DATABASE CONNECTED
// =========================================

const categoryGrid = document.getElementById("categoryGrid");

if (categoryGrid) {

    const categoryModal = document.getElementById("categoryModal");
    const categoryForm = document.getElementById("categoryForm");
    const categorySearch = document.getElementById("categorySearch");
    const categoryFormMessage = document.getElementById("categoryFormMessage");

    let categories = [];
    let editingCategoryId = null;

    const iconOptions = [
        "fa-book-open",
        "fa-feather-pointed",
        "fa-chart-line",
        "fa-flask",
        "fa-brain",
        "fa-landmark",
        "fa-laptop-code",
        "fa-user-pen",
        "fa-masks-theater"
    ];

    async function categoryRequest(action, data = null) {

        const options = {
            method: data ? "POST" : "GET",
            credentials: "same-origin",
            headers: {
                "Content-Type": "application/json"
            }
        };

        if (data) {
            options.body = JSON.stringify(data);
        }

        const response = await fetch(
            "manage-categories.php?action=" + action,
            options
        );

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(result.message || "Something went wrong.");
        }

        return result;
    }

    async function loadCategories() {

        try {

            const result = await categoryRequest("list");

            categories = result.data.categories.map(category => ({
                id: Number(category.id),
                name: category.name,
                description: category.description || "",
                icon: category.icon || "fa-book-open",
                books: Number(category.book_count)
            }));

            renderCategories();

            document.getElementById("totalCategoryCount").textContent =
                categories.length;

            document.getElementById("categoryBookCount").textContent =
                result.data.total_books;

            document.getElementById("emptyCategoryCount").textContent =
                result.data.empty_count;

            document.getElementById("popularCategory").textContent =
                result.data.popular;

        } catch (error) {

            categoryGrid.innerHTML = "";
            alert("Categories could not load: " + error.message);
        }
    }

    function renderCategories() {

        categoryGrid.replaceChildren();

        const searchText = categorySearch.value.toLowerCase().trim();

        const filteredCategories = categories.filter(category =>
            category.name.toLowerCase().includes(searchText) ||
            category.description.toLowerCase().includes(searchText)
        );

        filteredCategories.forEach(category => {

            const card = document.createElement("div");
            card.className = "managed-category-card";

            const iconBox = document.createElement("div");
            iconBox.className = "managed-category-icon";

            const icon = document.createElement("i");
            icon.className = "fa-solid " +
                (iconOptions.includes(category.icon)
                    ? category.icon
                    : "fa-book-open");

            iconBox.appendChild(icon);

            const title = document.createElement("h3");
            title.textContent = category.name;

            const description = document.createElement("p");
            description.textContent = category.description;

            const footer = document.createElement("div");
            footer.className = "category-card-info";

            const count = document.createElement("span");
            count.className = "category-book-count";
            count.textContent = category.books + " Books";

            const actions = document.createElement("div");
            actions.className = "category-card-actions";

            const editButton = document.createElement("button");
            editButton.type = "button";
            editButton.className = "edit-category-btn";
            editButton.title = "Edit Category";
            editButton.innerHTML = '<i class="fa-solid fa-pen"></i>';

            editButton.addEventListener("click", () => {
                editCategory(category.id);
            });

            const deleteButton = document.createElement("button");
            deleteButton.type = "button";
            deleteButton.className = "delete-category-btn";
            deleteButton.title = "Delete Category";
            deleteButton.innerHTML = '<i class="fa-solid fa-trash"></i>';

            deleteButton.addEventListener("click", () => {
                deleteCategory(category.id);
            });

            actions.append(editButton, deleteButton);
            footer.append(count, actions);
            card.append(iconBox, title, description, footer);

            categoryGrid.appendChild(card);
        });

        document.getElementById("categoryEmptyMessage").hidden =
            filteredCategories.length !== 0;

        document.getElementById("categoryResultCount").textContent =
            "Showing " + filteredCategories.length +
            " of " + categories.length + " categories";
    }

    function openAddCategory() {

        categoryForm.reset();
        editingCategoryId = null;

        document.getElementById("categoryModalTitle").textContent =
            "Add New Category";

        categoryFormMessage.textContent = "";
        categoryModal.hidden = false;

        document.getElementById("categoryName").focus();
    }

    function editCategory(id) {

        const category = categories.find(item => item.id === id);

        if (!category) return;

        editingCategoryId = id;

        document.getElementById("categoryModalTitle").textContent =
            "Edit Category";

        document.getElementById("categoryName").value =
            category.name;

        document.getElementById("categoryIcon").value =
            category.icon;

        document.getElementById("categoryDescription").value =
            category.description;

        categoryFormMessage.textContent = "";
        categoryModal.hidden = false;
    }

    function closeCategoryModal() {

        categoryModal.hidden = true;
        categoryForm.reset();
        editingCategoryId = null;
        categoryFormMessage.textContent = "";
    }

    document.getElementById("addCategoryBtn").addEventListener(
        "click",
        openAddCategory
    );

    document.getElementById("closeCategoryModal").addEventListener(
        "click",
        closeCategoryModal
    );

    document.getElementById("cancelCategory").addEventListener(
        "click",
        closeCategoryModal
    );

    categoryModal.addEventListener("click", function(event) {
        if (event.target === categoryModal) {
            closeCategoryModal();
        }
    });

    categoryForm.addEventListener("submit", async function(event) {

        event.preventDefault();

        const name = document.getElementById("categoryName").value.trim();
        const icon = document.getElementById("categoryIcon").value;

        const description =
            document.getElementById("categoryDescription").value.trim();

        if (!name) {
            categoryFormMessage.textContent =
                "Please enter a category name.";
            return;
        }

        const categoryData = {
            id: editingCategoryId || 0,
            name: name,
            icon: icon,
            description: description
        };

        try {

            categoryFormMessage.textContent = "Saving...";

            const result = await categoryRequest("save", categoryData);

            alert(result.message);

            closeCategoryModal();
            await loadCategories();

        } catch (error) {
            categoryFormMessage.textContent = error.message;
        }
    });

    async function deleteCategory(id) {

        const category = categories.find(item => item.id === id);

        if (!category) return;

        if (category.books > 0) {
            alert(
                "This category contains books. Move those books to another category before deleting it."
            );
            return;
        }

        const confirmed = confirm(
            "Are you sure you want to delete " + category.name + "?"
        );

        if (!confirmed) return;

        try {

            const result = await categoryRequest("delete", {
                id: id
            });

            alert(result.message);
            await loadCategories();

        } catch (error) {
            alert(error.message);
        }
    }

    categorySearch.addEventListener("input", renderCategories);

    loadCategories();
}
/* ===== MANAGE REVIEWS FUNCTIONALITY ===== */

{
    const revBody = document.getElementById("revTableBody");

    if (revBody) {

        const revSearch = document.getElementById("revSearch");
        const revStatusFilter = document.getElementById("revStatusFilter");
        const revRatingFilter = document.getElementById("revRatingFilter");
        const revEmpty = document.getElementById("revEmpty");

        const revTotal = document.getElementById("revTotal");
        const revPending = document.getElementById("revPending");
        const revApproved = document.getElementById("revApproved");

        function revUpdateStats() {

            const rows = Array.from(revBody.querySelectorAll("tr"));

            let pending = 0;
            let approved = 0;

            rows.forEach(row => {

                if (row.dataset.status === "pending") {
                    pending++;
                }

                if (row.dataset.status === "approved") {
                    approved++;
                }

            });

            revTotal.textContent = rows.length;
            revPending.textContent = pending;
            revApproved.textContent = approved;
        }

        function revFilterRows() {

            const searchValue = revSearch.value.toLowerCase();
            const statusValue = revStatusFilter.value;
            const ratingValue = revRatingFilter.value;

            let visibleCount = 0;

            revBody.querySelectorAll("tr").forEach(row => {

                const rowText = row.textContent.toLowerCase();
                const rowStatus = row.dataset.status;
                const rowRating = row.dataset.rating;

                const matchesSearch = rowText.includes(searchValue);

                const matchesStatus =
                    statusValue === "all" || rowStatus === statusValue;

                const matchesRating =
                    ratingValue === "all" || rowRating === ratingValue;

                const showRow =
                    matchesSearch && matchesStatus && matchesRating;

                row.style.display = showRow ? "" : "none";

                if (showRow) {
                    visibleCount++;
                }

            });

            revEmpty.style.display =
                visibleCount === 0 ? "block" : "none";
        }

        revSearch.addEventListener("input", revFilterRows);
        revStatusFilter.addEventListener("change", revFilterRows);
        revRatingFilter.addEventListener("change", revFilterRows);

        const revMenuBtn = document.getElementById("revMenuBtn");
        const revSidebar = document.getElementById("revSidebar");

        if (revMenuBtn && revSidebar) {

            revMenuBtn.addEventListener("click", function () {
                revSidebar.classList.toggle("show");
            });

        }

        revUpdateStats();
        revFilterRows();
    }
}


/* ===== ADMIN REPORTS MOBILE SIDEBAR ===== */

{
    const rptMenuBtn = document.getElementById("rptMenuBtn");
    const rptSidebar = document.getElementById("rptSidebar");

    if (rptMenuBtn && rptSidebar) {

        rptMenuBtn.addEventListener("click", function () {
            rptSidebar.classList.toggle("show");
        });

    }
}


/* ===== ADMIN SETTINGS MOBILE SIDEBAR ===== */

document.addEventListener("DOMContentLoaded", function () {

    const sidebar = document.querySelector(".settings-sidebar");

    if (!sidebar) {
        return;
    }

    const toggleBtn = document.createElement("button");

    toggleBtn.className = "settings-menu-toggle";
    toggleBtn.innerHTML = "☰";
    toggleBtn.setAttribute("aria-label", "Toggle settings menu");

    document.body.appendChild(toggleBtn);

    toggleBtn.addEventListener("click", function () {

        sidebar.classList.toggle("show");

        toggleBtn.innerHTML =
            sidebar.classList.contains("show") ? "✕" : "☰";

    });

    sidebar.querySelectorAll("a").forEach(link => {

        link.addEventListener("click", function () {

            sidebar.classList.remove("show");
            toggleBtn.innerHTML = "☰";

        });

    });

    document.addEventListener("click", function (event) {

        if (window.innerWidth <= 768) {

            if (
                !sidebar.contains(event.target) &&
                !toggleBtn.contains(event.target)
            ) {

                sidebar.classList.remove("show");
                toggleBtn.innerHTML = "☰";

            }

        }

    });

    window.addEventListener("resize", function () {

        if (window.innerWidth > 768) {

            sidebar.classList.remove("show");
            toggleBtn.innerHTML = "☰";

        }

    });

});


/* ===== ADMIN SETTINGS DATABASE FUNCTIONALITY ===== */

const settingsForm = document.getElementById("settingsForm");

if (settingsForm) {

    const adminName = document.getElementById("adminName");
    const adminEmail = document.getElementById("adminEmail");
    const adminPhone = document.getElementById("adminPhone");

    const currentPassword = document.getElementById("currentPassword");
    const newPassword = document.getElementById("newPassword");
    const confirmPassword = document.getElementById("confirmPassword");

    const libraryName = document.getElementById("libraryName");
    const libraryEmail = document.getElementById("libraryEmail");
    const libraryDescription = document.getElementById("libraryDescription");

    const registrationToggle = document.getElementById("registrationToggle");
    const reviewsToggle = document.getElementById("reviewsToggle");
    const notificationsToggle = document.getElementById("notificationsToggle");


    /* LOAD SETTINGS */

    async function loadAdminSettings() {

        try {

            const response = await fetch(
                "admin-settings.php?action=load",
                {
                    credentials: "same-origin"
                }
            );

            const result = await response.json();

            if (!response.ok || !result.success) {
                throw new Error(result.message || "Unable to load settings.");
            }

            const data = result.data;

            adminName.value = data.adminName || "";
            adminEmail.value = data.adminEmail || "";
            adminPhone.value = data.adminPhone || "";

            libraryName.value = data.libraryName || "";
            libraryEmail.value = data.libraryEmail || "";
            libraryDescription.value = data.libraryDescription || "";

            registrationToggle.checked =
                String(data.registrationEnabled) === "1";

            reviewsToggle.checked =
                String(data.reviewsEnabled) === "1";

            notificationsToggle.checked =
                String(data.notificationsEnabled) === "1";

        } catch (error) {

            console.error("Settings loading error:", error);

            alert("Unable to load settings. Please refresh the page.");

        }

    }


    /* SAVE SETTINGS */

    settingsForm.addEventListener("submit", async function (event) {

        event.preventDefault();

        const saveButton = settingsForm.querySelector(
            'button[type="submit"]'
        );

        const originalButtonText = saveButton
            ? saveButton.innerHTML
            : "";

        const settingsData = {

            adminName: adminName.value.trim(),
            adminEmail: adminEmail.value.trim(),
            adminPhone: adminPhone.value.trim(),

            currentPassword: currentPassword.value,
            newPassword: newPassword.value,
            confirmPassword: confirmPassword.value,

            libraryName: libraryName.value.trim(),
            libraryEmail: libraryEmail.value.trim(),
            libraryDescription: libraryDescription.value.trim(),

            registrationEnabled: registrationToggle.checked ? 1 : 0,
            reviewsEnabled: reviewsToggle.checked ? 1 : 0,
            notificationsEnabled: notificationsToggle.checked ? 1 : 0

        };


        if (!settingsData.adminName || !settingsData.adminEmail) {

            alert("Admin name and email are required.");
            return;

        }

        if (
            settingsData.newPassword &&
            settingsData.newPassword.length < 8
        ) {

            alert("New password must be at least 8 characters long.");
            return;

        }

        if (
            settingsData.newPassword !== settingsData.confirmPassword
        ) {

            alert("New password and confirm password do not match.");
            return;

        }


        try {

            if (saveButton) {

                saveButton.disabled = true;
                saveButton.innerHTML = "Saving...";

            }

            const response = await fetch(
                "admin-settings.php?action=save",
                {
                    method: "POST",

                    credentials: "same-origin",

                    headers: {
                        "Content-Type": "application/json"
                    },

                    body: JSON.stringify(settingsData)
                }
            );

            const result = await response.json();

            if (!response.ok || !result.success) {

                throw new Error(
                    result.message || "Unable to save settings."
                );

            }

            alert(result.message || "Settings saved successfully!");

            currentPassword.value = "";
            newPassword.value = "";
            confirmPassword.value = "";

            await loadAdminSettings();

        } catch (error) {

            console.error("Settings saving error:", error);

            alert(error.message || "Something went wrong.");

        } finally {

            if (saveButton) {

                saveButton.disabled = false;

                saveButton.innerHTML = originalButtonText;

            }

        }

    });


    /* RESET SETTINGS FORM */

    settingsForm.addEventListener("reset", function () {

        setTimeout(loadAdminSettings, 0);

    });


    loadAdminSettings();

}

