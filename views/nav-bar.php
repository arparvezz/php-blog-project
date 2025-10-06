<nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container-fluid">
        <a class="navbar-brand" href="/blog/index.php"><code>blog_project</code></a>
        <button
        class="navbar-toggler"
        type="button"
        data-bs-toggle="collapse"
        data-bs-target="#navbarNav"
        aria-controls="navbarNav"
        aria-expanded="false"
        aria-label="Toggle navigation"
        >
        <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="ms-auto navbar-nav">
            <li class="nav-item">
            <a class="nav-link" href="/blog/index.php">Home</a>
            </li>
            <li class="nav-item">
            <?php if($_SESSION["user"] == "visitor"): ?>
                <a class="nav-link" href="#">Login</a>
            <?php elseif($_SESSION["user"] == "admin"): ?>
                <a class="nav-link" href="/blog/dashboard.php">Dashboard</a>
            <?php endif; ?>
            </li>
        </ul>
        </div>
    </div>
</nav>