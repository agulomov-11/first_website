<?php
// ===== Edit a post =====
//   post-edit.php?id=3  -> edit the post with id 3
require "database.php";

// Take the id from the address and find the post
$id   = (int) ($_GET["id"] ?? 0);
$post = findPost($id);

// Wrong id - go back to the blog
if ($post === null) {
    header("Location: blog.php");
    exit;
}

// Put the current values into the form
$title  = $post["title"];
$text   = $post["text"];
$image  = $post["image"] ?? null; // old posts may have no "image" key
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

    $file = $_FILES["image"] ?? null;
    if ($file && imageWasChosen($file)) {
        $imageError = checkImage($file);
        if ($imageError !== null) {
            $errors[] = $imageError;
        }
    }

    if (count($errors) === 0) {
        $oldImage = $image;

        // "Remove picture" checkbox was ticked
        if (isset($_POST["remove_image"])) {
            $image = null;
        }

        // A new picture was chosen - save it (it replaces the old one)
        if ($file && imageWasChosen($file)) {
            $image = saveImage($file);
        }

        // The old picture is not used anymore - delete the file
        if ($oldImage !== null && $oldImage !== $image) {
            deleteImage($oldImage);
        }

        updatePost($id, $title, $text, $image);

        header("Location: blog.php?message=updated");
        exit;
    }
}

// Settings for header.php
$pageTitle  = "Edit post";
$activePage = "blog";

require "includes/header.php";
?>

<main>
    <section class="py-5 container">
        <div class="row py-lg-4">
            <div class="col-lg-7 col-md-9 mx-auto">

                <h1 class="fw-light mb-4">Edit post</h1>

                <?php if (count($errors) > 0): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($errors as $error): ?>
                                <li><?= $error ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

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

                        <?php if ($image): ?>
                            <!-- The post already has a picture -->
                            <div class="mb-2">
                                <img src="<?= htmlspecialchars(imageSrc($image)) ?>" alt="Current picture"
                                    class="rounded border" style="max-height: 150px;">
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" id="remove_image" name="remove_image">
                                <label class="form-check-label" for="remove_image">Remove picture</label>
                            </div>
                            <div class="form-text mb-1">Choose a new file to replace the picture.</div>
                        <?php endif; ?>

                        <input type="file" class="form-control" id="image" name="image" accept="image/*">
                    </div>

                    <button type="submit" class="btn btn-primary">Save changes</button>
                    <a href="blog.php" class="btn btn-secondary">Cancel</a>
                </form>

            </div>
        </div>
    </section>
</main>

<?php require "includes/footer.php"; ?>
