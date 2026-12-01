<?php
// ===== Create a new post =====
require "database.php";

// Start values for the form
$title  = "";
$text   = "";
$errors = [];

// The form was sent
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = trim($_POST["title"] ?? "");
    $text  = trim($_POST["text"] ?? "");

    if ($title === "") {
        $errors[] = "Please enter a title.";
    }
    if (strlen($text) < 10) {
        $errors[] = "The text must be at least 10 characters long.";
    }

    // Uploaded files are not in $_POST, they are in $_FILES
    $file = $_FILES["image"] ?? null;
    if ($file && imageWasChosen($file)) {
        $imageError = checkImage($file);
        if ($imageError !== null) {
            $errors[] = $imageError;
        }
    }

    if (count($errors) === 0) {
        // Save the picture only if one was chosen
        $image = null;
        if ($file && imageWasChosen($file)) {
            $image = saveImage($file);
        }

        createPost($title, $text, $image);

        // Go back to the blog and show a message there
        header("Location: blog.php?message=created");
        exit;
    }
}

// Settings for header.php
$pageTitle  = "Create post";
$activePage = "blog";

require "includes/header.php";
?>

<main>
    <section class="py-5 container">
        <div class="row py-lg-4">
            <div class="col-lg-7 col-md-9 mx-auto">

                <h1 class="fw-light mb-4">Create post</h1>

                <?php if (count($errors) > 0): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($errors as $error): ?>
                                <li><?= $error ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <!-- enctype="multipart/form-data" is required to send files -->
                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="title" class="form-label">Title</label>
                        <input type="text" class="form-control" id="title" name="title"
                            value="<?= htmlspecialchars($title) ?>">
                    </div>
                    <div class="mb-3">
                        <label for="text" class="form-label">Text</label>
                        <textarea class="form-control" id="text" name="text" rows="6"><?= htmlspecialchars($text) ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="image" class="form-label">Picture <span class="text-muted">(optional, JPG / PNG / GIF / WEBP, max 2 MB)</span></label>
                        <input type="file" class="form-control" id="image" name="image" accept="image/*">
                    </div>

                    <button type="submit" class="btn btn-primary">Create post</button>
                    <a href="blog.php" class="btn btn-secondary">Cancel</a>
                </form>

            </div>
        </div>
    </section>
</main>

<?php require "includes/footer.php"; ?>
