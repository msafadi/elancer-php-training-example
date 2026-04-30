<?php

namespace Root;

use App\Enums\Status;
use App\Services\Post as PostService;
use App\Models\Post;
use App\Models\User;

use function count;

include_once __DIR__ . '/autoload.php';
include_once __DIR__ . '/inc/functions.php';

// echo '<pre>';
// $post = new Post();
// $post->setStatus(Status::Draft);
// $status = $post->getStatus();

// var_dump($status->color()) . "\n";

// //$post->updateTimestamp();
// //$post->updateTime();
// echo '</pre>';
// die;

//use const APP_NAME as GLOBAL_APP_NAME;

define('APP_NAME', 'PHP');

const APP_NAME = 'ROOT PHP Intro';

echo APP_NAME . "\n";
//echo GLOBAL_APP_NAME;
echo count(get_posts(''));

$keyword = $_GET['search'] ?? '';

$posts = PostService::getPosts(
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
        <h2><?= $post ?></h2>
        <p><?= $post->summary ?></p>
        <p><?= strlen($post->content) ?> characters</p>
        <ul>
            <?php foreach ($post->tags as $tag) : ?>
                <li><?= $tag ?></li>
            <?php endforeach; ?>
        </ul>
        <hr>
    <?php endforeach; ?>
</body>

</html>