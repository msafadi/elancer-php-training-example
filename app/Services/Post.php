<?php

namespace App\Services;

use App\Models\Post as PostModel;

class Post
{

    public static function getPosts(string $search = '', int $limit = 10): array
    {
        $posts = include __DIR__ . '/../../data/posts.php';
        $search = trim(strtolower($search));

        $results = array_filter($posts, function ($post) use ($search): bool {
            return empty($search) || stripos($post['title'], $search) !== false || stripos($post['content'], $search) !== false;
        });

        return array_map(function ($post) {
            return new PostModel(
                title: $post['title'],
                content: $post['content'],
                tags: $post['tags']
            );
        }, $results);
    }
}
