<?php

include_once __DIR__ . '/inc/functions.php';

$keyword = $_GET['search'] ?? null;

$posts = get_posts(
    search: $keyword,
    limit: $_GET['limit'] ?? 5
);

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php if ($keyword) : ?>
        <h3>Search for: <?= $keyword ?></h3>
    <?php endif ?>

    <?php if (empty($posts)) : ?>
        <p>No posts found.</p>
    <?php else : ?>
        <p><?= count($posts) ?> posts found.</p>
    <?php endif; ?>


    <?php foreach ($posts as $post) : ?>
        <h2><?= $post['title'] ?></h2>
        <p><?= substr($post['content'], 0, 20) ?>...</p>
        <p><?= strlen($post['content']) ?> characters</p>
        <ul>
            <?php foreach ($post['tags'] as $tag) : ?>
                <li><?= $tag ?></li>
            <?php endforeach; ?>
        </ul>
        <hr>
    <?php endforeach; ?>
</body>

</html>