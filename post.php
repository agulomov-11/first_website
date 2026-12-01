<?php
// ===== Show one post =====
//   post.php?id=3  -> show the post with id 3
require "database.php";

$id   = (int) ($_GET["id"] ?? 0);
$post = findPost($id);

// Wrong id - go back to the blog
if ($post === null) {
    header("Location: blog.php");
    exit;
}

// Settings for header.php
$pageTitle  = $post["title"];
$activePage = "blog";

require "includes/header.php";
?>

<main>
    <section class="py-5 container">
        <div class="row py-lg-4">
            <div class="col-lg-8 col-md-10 mx-auto">

                <a href="blog.php" class="btn btn-link px-0 mb-3">&laquo; Back to blog</a>

                <?php if (!empty($post["image"])): ?>
                    <img src="<?= htmlspecialchars(imageSrc($post["image"])) ?>" alt="<?= htmlspecialchars($post["title"]) ?>"
                        class="img-fluid rounded mb-4 w-100" style="max-height: 400px; object-fit: cover;">
                <?php endif; ?>

                <h1 class="fw-light"><?= htmlspecialchars($post["title"]) ?></h1>
                <p class="text-muted"><?= $post["date"] ?></p>

                <!-- nl2br keeps the new lines the user typed -->
                <p class="lead"><?= nl2br(htmlspecialchars($post["text"])) ?></p>

                <div class="d-flex gap-2 mt-4">
                    <a href="post-edit.php?id=<?= $post["id"] ?>" class="btn btn-outline-secondary">Edit</a>

                    <!-- Delete is done by blog.php -->
                    <form method="POST" action="blog.php" onsubmit="return confirm('Delete this post?');">
                        <input type="hidden" name="delete_id" value="<?= $post["id"] ?>">
                        <button type="submit" class="btn btn-outline-danger">Delete</button>
                    </form>
                </div>

            </div>
        </div>
    </section>
</main>

<?php require "includes/footer.php"; ?>
