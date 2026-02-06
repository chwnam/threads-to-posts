<?php

if (!defined('ABSPATH')) {
    exit;
}

return [
    'isPlugin'             => true,  // 'true' for plugins, 'false' for themes.
    'removeOnDeactivation' => false, // 'true' if you want to delete all seed objects after the deactivation.
    'mainFile'             => TTP_MAIN, // Required if isPlugin=true.
    'comments'             => '', // Path or configuration array for comments/posts/terms/users.
    'posts'                => '',
    'terms'                => [
        // Bulit-in favorite tag.
        [
            'taxonomy'    => 'ttp_tag',
            'name'        => '[built-in] Favorite',
            'slug'        => TTP_SLUG_FAVORITE,
            'description' => 'Built-in tag of Threads to Posts plugin. this is used to mark your favorite posts',
        ]
    ],
    'users'                => '',
];
