<?php

//const APP_NAME = 'PHP Intro';

function get_posts(?string $search = null, $limit = 10): array
{
    $posts = include __DIR__ . '/../data/posts.php';
    $search = trim(strtolower($search));

    if (empty($search)) {
        return array_slice($posts, 0, $limit);
    }

    $results = array_filter(
        $posts,
        fn(array $post): bool => stripos($post['title'], $search) || stripos($post['content'], $search)
    );

    return array_slice($results, 0, $limit);
}
