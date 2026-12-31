
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Available Studies - ResearchConnect</title>
    <link rel="stylesheet" href="Views/style.css">
</head>

<body>

    <div class="layout">

        <aside class="sidebar pro">

            <div class="logo-row">
                <div class="logo-mark">RC</div>
                <span class="brand">ResearchConnect</span>
            </div>

            <p class="side-label">WORKSPACE</p>
            <span class="role-pill">Participant</span>

            <nav class="side-menu">
                <ul>
                    <li>
                        <a href="index.php?page=participant-studies" class="active">Available Studies</a>
                    </li>
                    <li>
                        <a href="index.php?page=my-applications">My Applications</a>
                    </li>
                    <li>
                        <a href="index.php?page=participant-account-settings">Account Settings</a>
                    </li>
                </ul>
            </nav>

            <div class="side-bottom">

                <p class="side-links">
                    <a href="#">Help &amp; support</a>
                    <a href="index.php?page=home">Back to website &nearr;</a>
                </p>

                <div class="user-box">
                    <span class="avatar">SH</span>
                    <div>
                        <strong>Md Sabbir Hossain</strong>
                        <span class="muted">Participant</span>
                    </div>
                </div>

                <a href="index.php?page=login">Log out</a>

            </div>

        </aside>

        <div class="content">

            <header class="page-top">
                <span class="muted">Participant workspace / Available Studies</span>
                <span class="muted">18 December 2026</span>
            </header>

            <main class="dash-main part-main">

                <h1>Find your next study</h1>

                <p class="muted intro">
                    Explore research that matches your interests, schedule and experience.
                </p>

                <div class="info-banner">
                    <span class="info-icon">i</span>
                    <div>
                        <strong>Welcome, Sabbir. Your perspective matters.</strong>
                        <p class="muted">
                            Review the details and eligibility before applying.
                            Taking part is always your choice.
                        </p>
                    </div>
                </div>

                <form id="filters" class="toolbar" novalidate>

                    <div class="search-box">
                        <span class="search-icon"></span>
                        <input
                            type="search"
                            id="filterSearch"
                            placeholder="Search studies by title, topic or researcher"
                        >
                    </div>

                    <select name="category" id="filterCategory">
                        <option>All categories</option>
                        <option>Psychology</option>
                        <option>Education</option>
                        <option>Social Sciences</option>
                        <option>Neuroscience</option>
                        <option>Health</option>
                        <option>Technology</option>
                    </select>

                    <select name="mode" id="filterMode">
                        <option>In person</option>
                        <option>Online</option>
                    </select>

                    <select name="compensation" id="filterCompensation">
                        <option>Compensation</option>
                        <option>Under ৳500</option>
                        <option>৳500–৳1,000</option>
                    </select>

                </form>

                <small class="error" id="filterSearchError"></small>

                <div class="count-row">

                    <strong id="countText">
                        <?= count($studies) ?> studies recruiting participants
                    </strong>

                    <select name="sort" id="sortSelect" form="filters" class="sort-select">
                        <option>Sort by: Most recent</option>
                        <option>Compensation</option>
                    </select>

                </div>

                <div class="study-grid">

                    <?php foreach ($studies as $s): ?>

                        <article class="study-card">

                            <div class="card-top">
                                <span class="badge cat">
                                    <?= htmlspecialchars($s['category']) ?>
                                </span>

                                <small class="mode">
                                    <?= htmlspecialchars($s['mode']) ?>
                                </small>
                            </div>

                            <h3>
                                <?= htmlspecialchars($s['title']) ?>
                            </h3>

                            <p class="muted study-desc">
                                <?= htmlspecialchars($s['description']) ?>
                            </p>

                            <p class="muted small study-by">
                                <?= htmlspecialchars($s['researcher']) ?>
                                · American International University-Bangladesh (AIUB)
                            </p>

                            <p class="study-meta">
                                <?= htmlspecialchars($s['duration']) ?>
                                · <?= htmlspecialchars($s['reward']) ?>
                                <br>
                                <?= htmlspecialchars($s['dates']) ?>
                                · <?= htmlspecialchars($s['location']) ?>
                            </p>

                            <div class="card-foot">

                                <span class="badge <?= htmlspecialchars($s['status_class']) ?>">
                                    <?= htmlspecialchars($s['status_label']) ?>
                                </span>

                                <a class="btn" href="index.php?page=study-details">
                                    <?= htmlspecialchars($s['action']) ?>
                                </a>

                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>

                <p id="noResult" style="display:none">
                    No studies found.
                </p>

                <div class="pager panel-foot">

                    <span class="muted">
                        Showing <?= count($studies) ?> studies
                    </span>

                    <div>
                        <button type="button">Previous</button>
                        <button type="button" class="primary">1</button>
                        <button type="button">Next</button>
                    </div>

                </div>

                <section class="feedback-section" id="feedback">

                    <h2>Feedback Studies</h2>

                    <p class="muted">
                        Share your experience and help us improve our research platform.
                    </p>

                    <?php if (isset($_GET['feedback']) && $_GET['feedback'] === '1'): ?>
                        <div class="info-banner">
                            <span class="info-icon">i</span>
                            <div>
                                <strong>Feedback submitted successfully!</strong>
                            </div>
                        </div>
                    <?php endif; ?>

                    <form
                        class="feedback-form"
                        id="feedbackForm"
                        action="index.php?page=participant-studies#feedback"
                        method="post"
                        novalidate
                    >

                        <div class="form-group">

                            <label for="feedbackStudy">Search Study</label>

                            <input
                                type="search"
                                id="feedbackStudy"
                                name="study"
                                placeholder="Search the study you participated in"
                            >

                            <small class="error" id="feedbackStudyError"></small>

                        </div>

                        <div class="form-group">

                            <label for="feedbackRating">
                                Rate Your Experience (1-10)
                            </label>

                            <input
                                type="range"
                                id="feedbackRating"
                                name="rating"
                                min="1"
                                max="10"
                                value="5"
                                oninput="document.getElementById('ratingValue').textContent = this.value"
                            >

                            <span>
                                Rating: <span id="ratingValue">5</span>
                            </span>

                        </div>

                        <div class="form-group">

                            <label for="feedbackComment">Comments</label>

                            <textarea
                                id="feedbackComment"
                                name="comment"
                                rows="4"
                                placeholder="Share your feedback"
                            ></textarea>

                            <small class="error" id="feedbackCommentError"></small>

                        </div>

                        <button type="submit" class="primary">
                            Submit Feedback
                        </button>

                    </form>

                </section>

                <footer>
                    &copy; 2026 ResearchConnect &middot;
                    American International University-Bangladesh (AIUB) &middot;
                    Md Sabbir Hossain &middot; ID: 24-58208-2 &middot;
                    <a href="#">Privacy</a> &middot;
                    <a href="#">Terms</a> &middot;
                    <a href="#">Support</a>
                </footer>

            </main>

        </div>

    </div>

    <div id="toast" class="toast"></div>

    <script src="Views/script.js"></script>

</body>
</html>
