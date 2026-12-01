<?php
// ===== Database: functions for working with blog posts =====
// Posts are saved in data/posts.json, so they stay after the page is reloaded.

// Use Tashkent time for date()
date_default_timezone_set("Asia/Tashkent");

// Full path to the file with posts
const POSTS_FILE = __DIR__ . "/data/posts.json";

// Sample travel posts (used only the first time, when data/posts.json does not exist yet)
function samplePosts()
{
    $images = require __DIR__ . "/includes/images.php";

    return [
        [
            "id"    => 1,
            "title" => "Arrived in Helsinki",
            "text"  => "My trip started in Helsinki, the capital of Finland. The first place I visited was Senate Square with the big white cathedral. The city is clean, quiet and very easy to walk around.",
            "image" => $images["helsinki"],
            "date"  => "20.11.2026 18:30",
        ],
        [
            "id"    => 2,
            "title" => "A day on Suomenlinna",
            "text"  => "I took a 15-minute ferry from the Market Square to Suomenlinna, an old sea fortress on six islands. Old walls, cannons, small museums and the sea all around - a perfect place for a long walk.",
            "image" => $images["suomenlinna"],
            "date"  => "21.11.2026 20:10",
        ],
        [
            "id"    => 3,
            "title" => "My first Finnish sauna",
            "text"  => "In Finland a sauna is not a luxury, it is part of life. After a hot sauna people jump into a cold lake - even in winter! I tried it once. Cold, but I feel great.",
            "image" => $images["sauna"],
            "date"  => "23.11.2026 21:45",
        ],
        [
            "id"    => 4,
            "title" => "Meeting Santa in Rovaniemi",
            "text"  => "Rovaniemi is the capital of Lapland. Here is Santa Claus Village, right on the Arctic Circle. You can meet Santa, send a postcard from his post office and step over the Arctic Circle line.",
            "image" => $images["santa"],
            "date"  => "26.11.2026 16:20",
        ],
        [
            "id"    => 5,
            "title" => "Chasing the northern lights",
            "text"  => "We drove away from the city lights and waited in the snow. Around midnight the sky turned green and started to move. The best thing I have ever seen!",
            "image" => $images["aurora2"],
            "date"  => "28.11.2026 01:15",
        ],
        [
            "id"    => 6,
            "title" => "Lake Saimaa from above",
            "text"  => "Saimaa is the largest lake in Finland, with thousands of islands. It is also home to the rare Saimaa ringed seal, which lives only here.",
            "image" => $images["saimaa2"],
            "date"  => "30.11.2026 12:00",
        ],
    ];
}

// Read all posts from the file
function getPosts()
{
    // First time: the file does not exist yet - create it with sample posts
    if (!file_exists(POSTS_FILE)) {
        $posts = array_reverse(samplePosts()); // newest first
        savePosts($posts);
        return $posts;
    }

    // file_get_contents reads the file as text, json_decode turns it into a PHP array
    $json = file_get_contents(POSTS_FILE);
    return json_decode($json, true) ?? [];
}

// Save all posts to the file
function savePosts($posts)
{
    // Create the "data" folder if it does not exist
    if (!is_dir(__DIR__ . "/data")) {
        mkdir(__DIR__ . "/data");
    }

    // array_values fixes the numbering after a post was deleted
    $json = json_encode(array_values($posts), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    file_put_contents(POSTS_FILE, $json);
}

// Find one post by its id (returns null if not found)
function findPost($id)
{
    foreach (getPosts() as $post) {
        if ($post["id"] === $id) {
            return $post;
        }
    }
    return null;
}

// Find posts that have the search word in the title or in the text
function searchPosts($query)
{
    // array_filter keeps only the posts for which the function returns true
    return array_filter(getPosts(), function ($post) use ($query) {
        // mb_stripos: finds text without caring about big/small letters
        // (and works with any language). It returns false if nothing is found.
        return mb_stripos($post["title"], $query) !== false
            || mb_stripos($post["text"], $query) !== false;
    });
}

// Add a new post
// $image is the saved file name (or null if the post has no picture)
function createPost($title, $text, $image = null)
{
    $posts = getPosts();

    // New id = biggest id + 1
    $ids   = array_column($posts, "id");
    $newId = count($ids) > 0 ? max($ids) + 1 : 1;

    // Put the new post at the beginning of the list
    array_unshift($posts, [
        "id"    => $newId,
        "title" => $title,
        "text"  => $text,
        "image" => $image,
        "date"  => date("d.m.Y H:i"),
    ]);

    savePosts($posts);
}

// Change the title, text and picture of a post
function updatePost($id, $title, $text, $image = null)
{
    $posts = getPosts();

    // & means we change the real post inside $posts, not a copy
    foreach ($posts as &$post) {
        if ($post["id"] === $id) {
            $post["title"] = $title;
            $post["text"]  = $text;
            $post["image"] = $image;
        }
    }
    unset($post);

    savePosts($posts);
}

// Delete a post (and its picture)
function deletePost($id)
{
    $post = findPost($id);
    if ($post !== null) {
        deleteImage($post["image"] ?? null);
    }

    // array_filter keeps only the posts whose id is NOT the one we delete
    $posts = array_filter(getPosts(), function ($post) use ($id) {
        return $post["id"] !== $id;
    });

    savePosts($posts);
}


// ===== Pictures =====
// Pictures are saved in the "uploads" folder

const UPLOADS_DIR = __DIR__ . "/uploads";

// Allowed picture types: real file type => file extension
const IMAGE_TYPES = [
    "image/jpeg" => "jpg",
    "image/png"  => "png",
    "image/gif"  => "gif",
    "image/webp" => "webp",
];

// Biggest allowed picture: 2 MB
const MAX_IMAGE_SIZE = 2 * 1024 * 1024;

// Did the user choose a file in the form?
function imageWasChosen($file)
{
    return isset($file["error"]) && $file["error"] !== UPLOAD_ERR_NO_FILE;
}

// Check the chosen file. Returns an error text, or null if everything is OK.
function checkImage($file)
{
    if ($file["error"] !== UPLOAD_ERR_OK) {
        return "The picture could not be uploaded. Try another file.";
    }
    if ($file["size"] > MAX_IMAGE_SIZE) {
        return "The picture is too big. Maximum size is 2 MB.";
    }

    // getimagesize looks inside the file, so a renamed .txt file will not pass
    $info = @getimagesize($file["tmp_name"]);
    if ($info === false || !isset(IMAGE_TYPES[$info["mime"]])) {
        return "Only JPG, PNG, GIF and WEBP pictures are allowed.";
    }

    return null;
}

// Move the uploaded file to the uploads folder. Returns the new file name.
function saveImage($file)
{
    if (!is_dir(UPLOADS_DIR)) {
        mkdir(UPLOADS_DIR);
    }

    $info      = getimagesize($file["tmp_name"]);
    $extension = IMAGE_TYPES[$info["mime"]];

    // Random name, so two pictures called "photo.jpg" do not overwrite each other
    $fileName = "post_" . bin2hex(random_bytes(8)) . "." . $extension;

    move_uploaded_file($file["tmp_name"], UPLOADS_DIR . "/" . $fileName);

    return $fileName;
}

// Is this picture a link to the internet (not a file in "uploads")?
function isImageLink($image)
{
    return str_starts_with($image, "http://") || str_starts_with($image, "https://");
}

// The address to put into <img src="...">
//   uploaded file  -> "uploads/post_123.jpg"
//   internet link  -> the link itself
function imageSrc($image)
{
    return isImageLink($image) ? $image : "uploads/" . $image;
}

// Remove a picture file from the uploads folder
function deleteImage($fileName)
{
    // Internet links are not our files - nothing to delete
    if ($fileName && isImageLink($fileName)) {
        return;
    }

    // basename() keeps only the file name, so nobody can delete files outside "uploads"
    if ($fileName && file_exists(UPLOADS_DIR . "/" . basename($fileName))) {
        unlink(UPLOADS_DIR . "/" . basename($fileName));
    }
}
