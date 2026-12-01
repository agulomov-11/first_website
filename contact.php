<?php
// ===== Form handling =====

// Empty values at the start
$name    = "";
$email   = "";
$message = "";
$errors  = [];
$success = false;

// This part runs only after the user presses "Send"
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // trim() removes spaces at the start and end
    $name    = trim($_POST["name"] ?? "");
    $email   = trim($_POST["email"] ?? "");
    $message = trim($_POST["message"] ?? "");

    // Check every field
    if ($name === "") {
        $errors[] = "Please enter your name.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }
    if (strlen($message) < 10) {
        $errors[] = "The message must be at least 10 characters long.";
    }

    // No errors - the form is OK
    if (count($errors) === 0) {
        $success = true;
    }
}

// Contact details shown on the right side (example data)
$contacts = [
    ["label" => "Office",        "value" => "Helsinki, Finland"],
    ["label" => "Phone",         "value" => "+358 40 000 0000"],
    ["label" => "Email",         "value" => "hello@finland-travel.example"],
    ["label" => "Working hours", "value" => "Mon - Fri, 9:00 - 18:00 (Finland time)"],
];

// Picture for the top of the page
$images = require "includes/images.php";

// Settings for header.php
$pageTitle  = "Contact";
$activePage = "contact";

require "includes/header.php";
?>

<main>

    <!-- ===== Intro with a photo ===== -->
    <section class="page-hero" style="background-image: url('<?= $images["harbour"] ?>');">
        <div class="col-lg-7 col-md-9 mx-auto">
            <h1 class="fw-light">Contact</h1>
            <p class="lead">Want to book a tour or ask about travelling in Finland? Write to us and we will answer as soon as possible.</p>
        </div>
    </section>

    <div class="container my-5">
        <div class="row g-5">

            <!-- ===== Form ===== -->
            <div class="col-md-7">

                <?php if ($success): ?>
                    <!-- htmlspecialchars: show user text safely -->
                    <div class="alert alert-success">
                        Thank you, <b><?= htmlspecialchars($name) ?></b>! Your message has been sent.
                    </div>
                <?php endif; ?>

                <?php if (count($errors) > 0): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($errors as $error): ?>
                                <li><?= $error ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <!-- method="POST": data is sent hidden, not in the address bar -->
                <form method="POST" action="contact.php">
                    <div class="mb-3">
                        <label for="name" class="form-label">Name</label>
                        <!-- value keeps what the user typed if there was an error -->
                        <input type="text" class="form-control" id="name" name="name"
                            value="<?= $success ? '' : htmlspecialchars($name) ?>">
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email"
                            value="<?= $success ? '' : htmlspecialchars($email) ?>">
                    </div>
                    <div class="mb-3">
                        <label for="message" class="form-label">Message</label>
                        <textarea class="form-control" id="message" name="message" rows="5"><?= $success ? '' : htmlspecialchars($message) ?></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg">Send</button>
                </form>
            </div>

            <!-- ===== Contact details ===== -->
            <div class="col-md-5">
                <div class="p-4 bg-light rounded-3">
                    <h4 class="mb-3">Our contacts</h4>
                    <?php foreach ($contacts as $contact): ?>
                        <p class="mb-2">
                            <b><?= $contact["label"] ?>:</b><br>
                            <span class="text-muted"><?= $contact["value"] ?></span>
                        </p>
                    <?php endforeach; ?>
                </div>
            </div>

        </div>
    </div>

</main>

<?php require "includes/footer.php"; ?>
