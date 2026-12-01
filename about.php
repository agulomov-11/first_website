<?php
// ===== Data =====
$images = require "includes/images.php";

// Numbers about my trip
$stats = [
    ["number" => "14",    "label" => "Days in Finland"],
    ["number" => "6",     "label" => "Cities visited"],
    ["number" => "2,100", "label" => "Kilometres travelled"],
];

// Interesting facts about Finland (add a new line here to get a new card)
$facts = [
    ["title" => "188,000 lakes",       "text" => "That is why Finland is called the land of a thousand lakes.",              "image" => $images["saimaa2"]],
    ["title" => "3 million saunas",    "text" => "Finland has about 5.6 million people and around 3 million saunas.",       "image" => $images["sauna"]],
    ["title" => "Northern lights",     "text" => "In Lapland you can see them on about 200 nights a year.",                "image" => $images["aurora"]],
    ["title" => "Santa's home",        "text" => "Rovaniemi on the Arctic Circle is called the official home of Santa.",    "image" => $images["santa"]],
];

// Settings for header.php
$pageTitle  = "About this trip";
$activePage = "about";

require "includes/header.php";
?>

<main>

    <!-- ===== Intro with a photo ===== -->
    <section class="page-hero" style="background-image: url('<?= $images["koli"] ?>');">
        <div class="col-lg-7 col-md-9 mx-auto">
            <h1 class="fw-light">About this trip</h1>
            <p class="lead">Hi! I am Abdulloh. I am travelling around Finland and writing about everything I see: the cities, the lakes, the saunas and the snowy north. This site is also my PHP project.</p>
        </div>
    </section>

    <!-- ===== Stats ===== -->
    <div class="container my-5">
        <div class="row text-center">
            <?php foreach ($stats as $stat): ?>
                <div class="col-md-4 mb-3">
                    <h2 class="display-5 fw-bold text-primary"><?= $stat["number"] ?></h2>
                    <p class="text-muted"><?= $stat["label"] ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- ===== Facts about Finland ===== -->
    <div class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center fw-light mb-4">Facts about Finland</h2>
            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">
                <?php foreach ($facts as $fact): ?>
                    <div class="col">
                        <div class="card h-100 shadow-sm">
                            <img src="<?= $fact["image"] ?>" alt="<?= $fact["title"] ?>"
                                class="card-img-top" style="height: 160px; object-fit: cover;">
                            <div class="card-body">
                                <h5 class="card-title"><?= $fact["title"] ?></h5>
                                <p class="card-text text-muted"><?= $fact["text"] ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

</main>

<?php require "includes/footer.php"; ?>
