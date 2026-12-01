<?php
// ===== Data =====
$images = require "includes/images.php";

// Tour packages (add a new line here to get a new tour)
$plans = [
    [
        "name"     => "Helsinki Weekend",
        "price"    => 390,
        "days"     => "3 days",
        "image"    => $images["helsinki"],
        "features" => ["Hotel in the city centre", "Ferry to Suomenlinna", "Walking tour of Helsinki", "Evening in a public sauna"],
        "popular"  => false,
    ],
    [
        "name"     => "Lapland Adventure",
        "price"    => 1290,
        "days"     => "7 days",
        "image"    => $images["aurora"],
        "features" => ["Northern lights hunting", "Santa Claus Village", "Husky and reindeer rides", "Warm winter clothes included"],
        "popular"  => true,
    ],
    [
        "name"     => "Lakes & Sauna",
        "price"    => 690,
        "days"     => "5 days",
        "image"    => $images["saimaa"],
        "features" => ["Cottage by Lake Saimaa", "Kayaking between islands", "Koli National Park hike", "Real smoke sauna"],
        "popular"  => false,
    ],
];

// Settings for header.php
$pageTitle  = "Tour prices";
$activePage = "prices";

require "includes/header.php";
?>

<main>

    <!-- ===== Intro with a photo ===== -->
    <section class="page-hero" style="background-image: url('<?= $images["aurora2"] ?>');">
        <div class="col-lg-7 col-md-9 mx-auto">
            <h1 class="fw-light">Tour prices</h1>
            <p class="lead">Choose a tour to Finland. Prices are per person and include the hotel, transport inside Finland and the activities in the list.</p>
        </div>
    </section>

    <!-- ===== Price cards ===== -->
    <div class="container my-5">
        <div class="row row-cols-1 row-cols-md-3 g-4 text-center">
            <?php foreach ($plans as $plan): ?>
                <div class="col">
                    <!-- The popular tour gets a blue border and a blue header -->
                    <div class="card h-100 shadow-sm <?= $plan["popular"] ? 'border-primary' : '' ?>">
                        <img src="<?= $plan["image"] ?>" alt="<?= $plan["name"] ?>"
                            class="card-img-top" style="height: 180px; object-fit: cover;">
                        <div class="card-header py-3 <?= $plan["popular"] ? 'text-bg-primary border-primary' : '' ?>">
                            <h4 class="my-0 fw-normal"><?= $plan["name"] ?></h4>
                            <?php if ($plan["popular"]): ?>
                                <small>Most popular</small>
                            <?php endif; ?>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <h1 class="card-title">
                                &euro;<?= number_format($plan["price"]) ?><small class="text-muted fw-light"> / person</small>
                            </h1>
                            <p class="text-muted"><?= $plan["days"] ?></p>

                            <!-- A loop inside a loop: what is included in this tour -->
                            <ul class="list-unstyled mt-2 mb-4">
                                <?php foreach ($plan["features"] as $feature): ?>
                                    <li class="mb-1"><?= $feature ?></li>
                                <?php endforeach; ?>
                            </ul>

                            <a href="contact.php" class="mt-auto w-100 btn btn-lg <?= $plan["popular"] ? 'btn-primary' : 'btn-outline-primary' ?>">
                                Book this tour
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

</main>

<?php require "includes/footer.php"; ?>
