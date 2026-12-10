<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse Studies - ResearchConnect</title>
    <link rel="stylesheet" href="assets/style.css">
</head>

<body>

    <header class="topbar">
        <div class="brand">ResearchConnect</div>

        <nav>
            <a href="index.php?page=home">Home</a>
            <a href="index.php?page=browse-studies" class="active">Browse Studies</a>
            <a href="index.php?page=home#about">About</a>
            <a href="index.php?page=home#contact">Contact</a>
        </nav>

        <div>
            <a class="btn" href="index.php?page=login">Log in</a>
            <a class="btn primary" href="index.php?page=register">Register</a>
        </div>
    </header>

    <main class="section">

        <h1>Find your next study</h1>
        <p class="muted intro">Explore research that matches your interests, schedule and experience.</p>

        <div class="info-banner">
            <span class="info-icon">i</span>
            <div>
                <strong>You are browsing as a guest.</strong>
                <p class="muted">
                    Review the details and eligibility of each study. To apply, please
                    <a href="index.php?page=login">log in</a> or <a href="index.php?page=register">create a participant account</a>.
                    Taking part is always your choice.
                </p>
            </div>
        </div>

        <form id="filters" class="toolbar" novalidate>
            <div class="search-box">
                <span class="search-icon"></span>
                <input type="search" id="filterSearch" name="q" placeholder="Search studies by title, topic or researcher" aria-label="Search studies by title, topic or researcher">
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
            </select>

            <select name="compensation" id="filterCompensation">
                <option>Compensation</option>
                <option>Under ৳500</option>
                <option>৳500–৳1,000</option>
            </select>
        </form>
        <small class="error" id="filterSearchError"></small>

        <div class="count-row">
            <strong id="countText">24 studies recruiting participants</strong>

            <select name="sort" id="sortSelect" form="filters" class="sort-select">
                <option>Sort by: Most recent</option>
                <option>Compensation</option>
            </select>
        </div>

        <div class="study-grid">

            <?php foreach ($studies as $s): ?>
                <article class="study-card">
                    <div class="card-top">
                        <span class="badge cat"><?= htmlspecialchars($s['category']) ?></span>
                        <small class="mode"><?= htmlspecialchars($s['mode']) ?></small>
                    </div>
                    <h3><?= htmlspecialchars($s['title']) ?></h3>
                    <p class="muted study-desc"><?= htmlspecialchars($s['description']) ?></p>
                    <p class="muted small study-by"><?= htmlspecialchars($s['researcher']) ?> · American International University-Bangladesh (AIUB)</p>
                    <p class="study-meta"><?= htmlspecialchars($s['duration']) ?> · <?= htmlspecialchars($s['reward']) ?><br><?= htmlspecialchars($s['dates']) ?> · <?= htmlspecialchars($s['location']) ?></p>
                    <div class="card-foot">
                        <span class="badge published"><?= htmlspecialchars($s['status']) ?></span>
                        <a class="btn" href="index.php?page=study-details">View study</a>
                    </div>
                </article>
            <?php endforeach; ?>

        </div>

        <p id="noResult" style="display:none">No studies found.</p>

        <div class="pager panel-foot">
            <span class="muted">Showing 1–6 of 24 results</span>
            <div>
                <button>Previous</button>
                <button class="primary">1</button>
                <button>2</button>
                <button>Next</button>
            </div>
        </div>

    </main>

    <footer>
        &copy; 2026 ResearchConnect. All rights reserved.
        <a href="#">Privacy Policy</a> &middot;
        <a href="#">Terms of Service</a> &middot;
        <a href="#">Accessibility</a>
    </footer>

    <script src="assets/script.js"></script>

</body>

</html>