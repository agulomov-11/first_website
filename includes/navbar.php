<?php
// Menu links (add a new line here to get a new menu item)
$menu = [
    ["key" => "blog",    "title" => "Blog",     "link" => "blog.php"],
    ["key" => "about",   "title" => "About us", "link" => "about.php"],
    ["key" => "prices",  "title" => "Prices",   "link" => "prices.php"],
    ["key" => "contact", "title" => "Contact",  "link" => "contact.php"],
];
?>
<!-- ===== Navbar (same on every page) ===== -->
<header>
    <nav class="navbar navbar-expand-md navbar-dark fixed-top bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">Home</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav me-auto mb-2 mb-md-0">
                    <?php foreach ($menu as $item): ?>
                        <li class="nav-item">
                            <a class="nav-link <?= $activePage === $item["key"] ? 'active' : '' ?>" href="<?= $item["link"] ?>"><?= $item["title"] ?></a>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <!-- Search: sends the word to blog.php as blog.php?q=word -->
                <form class="d-flex" action="blog.php" method="GET">
                    <input class="form-control me-2" type="search" name="q" placeholder="Search posts"
                        value="<?= htmlspecialchars($_GET["q"] ?? "") ?>">
                    <button class="btn btn-outline-success" type="submit">Search</button>
                </form>
            </div>
        </div>
    </nav>
</header>
