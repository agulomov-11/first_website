<?php
// ===== Data =====

// All picture links come from one file
$images = require "includes/images.php";

// Carousel slides
$slides = [
    [
        "title"  => "Welcome to Finland",
        "text"   => "The land of a thousand lakes, the midnight sun and the northern lights.",
        "button" => "See travel map",
        "link"   => "https://claude.ai/artifact/XCdFHFaJoENMEEtfaGoGLC", // my trip plan with the route map
        "align"  => "text-start",
        "image"  => $images["helsinki"],
    ],
    [
        "title"  => "Northern lights in Lapland",
        "text"   => "On a clear winter night the sky above Lapland turns green and purple.",
        "button" => "See the tours",
        "link"   => "prices.php",
        "align"  => "",
        "image"  => $images["aurora"],
    ],
    [
        "title"  => "Lakes everywhere",
        "text"   => "Finland has about 188,000 lakes. Lake Saimaa is the biggest of them.",
        "button" => "About this trip",
        "link"   => "about.php",
        "align"  => "text-end",
        "image"  => $images["saimaa"],
    ],
];

// Three round pictures below the carousel
$columns = [
    ["title" => "Helsinki",  "text" => "The capital by the sea: the white cathedral, the market square and cozy cafes.", "image" => $images["harbour"]],
    ["title" => "Lapland",   "text" => "Snow, reindeer, the northern lights and Santa Claus Village in Rovaniemi.",      "image" => $images["santa"]],
    ["title" => "Sauna",     "text" => "Finland has about 3 million saunas. A sauna by a lake is a must for every visitor.", "image" => $images["sauna"]],
];

// Big blocks with a picture
$features = [
    ["title" => "Suomenlinna.",    "subtitle" => "A fortress on the sea.",  "text" => "A short ferry ride from Helsinki takes you to Suomenlinna, an old sea fortress on six islands. It is a UNESCO World Heritage Site and a great place for a walk and a picnic.", "image" => $images["suomenlinna"]],
    ["title" => "Koli National Park.", "subtitle" => "The famous view.",    "text" => "From the top of Koli hill you can see the forests and the islands of Lake Pielinen. Many Finns call it the most beautiful view in the country.", "image" => $images["koli"]],
    ["title" => "Turku Castle.",   "subtitle" => "700 years of history.",   "text" => "Turku is the oldest city in Finland. Its medieval castle stands by the river and today it is a museum about life in old times.", "image" => $images["turku"]],
];

// Settings for header.php
$pageTitle  = "Finland Travel";
$activePage = "home";

// Header and navbar from the "includes" folder
require "includes/header.php";
?>

    <main>

        <!-- ===== Carousel ===== -->
        <div id="myCarousel" class="carousel slide" data-bs-ride="carousel">

            <!-- Indicator dots -->
            <div class="carousel-indicators">
                <?php foreach ($slides as $i => $slide): ?>
                    <button type="button" data-bs-target="#myCarousel" data-bs-slide-to="<?= $i ?>"
                        class="<?= $i === 0 ? 'active' : '' ?>"></button>
                <?php endforeach; ?>
            </div>

            <!-- Slides -->
            <div class="carousel-inner">
                <?php foreach ($slides as $i => $slide): ?>
                    <div class="carousel-item <?= $i === 0 ? 'active' : '' ?>">
                        <!-- Picture of the slide -->
                        <img src="<?= $slide["image"] ?>" alt="<?= $slide["title"] ?>" class="carousel-photo">

                        <div class="container">
                            <div class="carousel-caption <?= $slide["align"] ?>">
                                <h1><?= $slide["title"] ?></h1>
                                <p><?= $slide["text"] ?></p>
                                <?php
                                // Links to other websites open in a new tab
                                $isExternal = str_starts_with($slide["link"], "http");
                                ?>
                                <p>
                                    <a class="btn btn-lg btn-primary" href="<?= $slide["link"] ?>"
                                        <?= $isExternal ? 'target="_blank" rel="noopener"' : '' ?>><?= $slide["button"] ?></a>
                                </p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Previous / next buttons -->
            <button class="carousel-control-prev" type="button" data-bs-target="#myCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#myCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>
        </div>

        <div class="container marketing">

            <!-- ===== Three columns ===== -->
            <div class="row">
                <?php foreach ($columns as $column): ?>
                    <div class="col-lg-4">
                        <img src="<?= $column["image"] ?>" alt="<?= $column["title"] ?>"
                            class="rounded-circle mb-3" width="140" height="140" style="object-fit: cover;">
                        <h2><?= $column["title"] ?></h2>
                        <p><?= $column["text"] ?></p>
                        <p><a class="btn btn-secondary" href="blog.php">Read more &raquo;</a></p>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- ===== Featurettes ===== -->
            <?php foreach ($features as $i => $feature): ?>
                <hr class="featurette-divider">

                <div class="row featurette align-items-center">
                    <!-- On odd indexes the picture moves to the left -->
                    <div class="col-md-7 <?= $i % 2 === 1 ? 'order-md-2' : '' ?>">
                        <h2 class="featurette-heading"><?= $feature["title"] ?> <span class="text-muted"><?= $feature["subtitle"] ?></span></h2>
                        <p class="lead"><?= $feature["text"] ?></p>
                    </div>
                    <div class="col-md-5 <?= $i % 2 === 1 ? 'order-md-1' : '' ?>">
                        <img src="<?= $feature["image"] ?>" alt="<?= $feature["title"] ?>"
                            class="img-fluid rounded shadow mx-auto d-block" style="width: 100%; aspect-ratio: 1; object-fit: cover;">
                    </div>
                </div>
            <?php endforeach; ?>

            <hr class="featurette-divider">
        </div>

    </main>

    <!-- Footer from a separate file -->
    <?php require "includes/footer.php"; ?>
