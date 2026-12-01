<?php
require "database.php";

// ===== Delete =====
// The Delete button sends a hidden form with the post id
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["delete_id"])) {
    deletePost((int) $_POST["delete_id"]);

    // Reload the page, so pressing F5 does not send the form again
    header("Location: blog.php?message=deleted");
    exit;
}

// ===== Data =====

// Search word from the navbar (blog.php?q=word)
$search = trim($_GET["q"] ?? "");

// No search word - show all posts, otherwise only the found ones
$posts = $search === "" ? getPosts() : searchPosts($search);

// Message after create / edit / delete
$messages = [
    "created" => "The post was created.",
    "updated" => "The post was updated.",
    "deleted" => "The post was deleted.",
];
$message = $messages[$_GET["message"] ?? ""] ?? null;

// Picture for the top of the page
$images = require "includes/images.php";

// Settings for header.php
$pageTitle  = "Travel Blog";
$activePage = "blog";

require "includes/header.php";
?>

<main>

    <!-- ===== Intro with a photo ===== -->
    <section class="page-hero" style="background-image: url('<?= $images["saimaa"] ?>');">
        <div class="col-lg-6 col-md-8 mx-auto">
            <h1 class="fw-light">My Finland travel blog</h1>
            <p class="lead">Notes and photos from my trip around Finland: cities, lakes, saunas, Lapland and the northern lights. Add your own story with "Create post".</p>
            <p>
                <a href="post-create.php" class="btn btn-primary my-2">Create post</a>
                <a href="index.php" class="btn btn-secondary my-2">Back to home</a>
            </p>
        </div>
    </section>

    <!-- ===== Cards ===== -->
    <div class="album py-5 bg-light">
        <div class="container">

            <?php if ($message): ?>
                <div class="alert alert-success"><?= $message ?></div>
            <?php endif; ?>

            <?php if ($search !== ""): ?>
                <!-- Search result info -->
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0">
                        Search results for "<?= htmlspecialchars($search) ?>":
                        <span class="text-muted"><?= count($posts) ?> post(s)</span>
                    </h5>
                    <a href="blog.php" class="btn btn-sm btn-outline-secondary">Show all posts</a>
                </div>
            <?php endif; ?>

            <?php if (count($posts) === 0): ?>
                <?php if ($search !== ""): ?>
                    <p class="text-center text-muted">Nothing found. Try another word, for example "sauna" or "Helsinki".</p>
                <?php else: ?>
                    <p class="text-center text-muted">No posts yet. Press "Create post" to add the first one.</p>
                <?php endif; ?>
            <?php endif; ?>

            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-3">

                <?php foreach ($posts as $post): ?>
                    <div class="col">
                        <div class="card shadow-sm h-100">
                            <!-- Clicking the picture opens the full post -->
                            <a href="post.php?id=<?= $post["id"] ?>" class="text-decoration-none">
                                <?php if (!empty($post["image"])): ?>
                                    <!-- The post has a picture -->
                                    <img src="<?= htmlspecialchars(imageSrc($post["image"])) ?>" alt="<?= htmlspecialchars($post["title"]) ?>"
                                        class="card-img-top" style="height: 225px; object-fit: cover;">
                                <?php else: ?>
                                    <!-- No picture: grey box with the post title -->
                                    <div class="card-img-top d-flex align-items-center justify-content-center text-light p-3 text-center"
                                        style="height: 225px; background-color: #55595c;">
                                        <h5 class="mb-0"><?= htmlspecialchars($post["title"]) ?></h5>
                                    </div>
                                <?php endif; ?>
                            </a>

                            <div class="card-body d-flex flex-column">
                                <?php if (!empty($post["image"])): ?>
                                    <!-- With a picture the title goes here -->
                                    <h5 class="card-title">
                                        <a href="post.php?id=<?= $post["id"] ?>" class="text-reset text-decoration-none"><?= htmlspecialchars($post["title"]) ?></a>
                                    </h5>
                                <?php endif; ?>
                                <!-- nl2br keeps the new lines the user typed -->
                                <p class="card-text"><?= nl2br(htmlspecialchars($post["text"])) ?></p>

                                <div class="d-flex justify-content-between align-items-center mt-auto">
                                    <div class="d-flex gap-2">
                                        <a href="post-edit.php?id=<?= $post["id"] ?>" class="btn btn-sm btn-outline-secondary">Edit</a>

                                        <!-- confirm() asks "Are you sure?" before deleting -->
                                        <form method="POST" onsubmit="return confirm('Delete this post?');">
                                            <input type="hidden" name="delete_id" value="<?= $post["id"] ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                        </form>
                                    </div>
                                    <small class="text-muted"><?= $post["date"] ?></small>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>

            </div>
        </div>
    </div>

</main>

<!-- Footer from a separate file (same as on index.php) -->
<?php require "includes/footer.php"; ?>
