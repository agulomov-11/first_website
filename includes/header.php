<?php
// Before including this file, a page sets:
//   $pageTitle  - text for the browser tab
//   $activePage - which menu link is highlighted ("blog", "about", ...)
$pageTitle  = $pageTitle ?? "My site";
$activePage = $activePage ?? "";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?></title>
    <!-- 1. Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <!-- 2. Our own styles (after Bootstrap) -->
    <link rel="stylesheet" href="assets/style.css">
</head>

<body>

    <?php require __DIR__ . "/navbar.php"; ?>
