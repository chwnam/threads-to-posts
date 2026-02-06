<?php

// No direct access
if (!defined('ABSPATH')) {
    exit;
}

return [
    // 'ttp_tag' BEGIN
    [
        // Taxonomy name. Maximum 32 characters.
        TTP_TAX_TAG,

        // Object types. Required.
        [TTP_CPT_TREADS],

        // Arguments.
        [
            'labels'                => [
                'name'          => _x('Topic Tags', 'ttp_tag label', 'ttp'),
                'singular_name' => _x('Topic Tag', 'ttp_tag label', 'ttp'),
                // 'search_items'               => _x('', 'ttp_tag label', 'ttp'),
                // 'popular_items'              => _x('', 'ttp_tag label', 'ttp'),
                // 'all_items'                  => _x('', 'ttp_tag label', 'ttp'),
                // 'parent_item'                => _x('', 'ttp_tag label', 'ttp'),
                // 'parent_item_colon'          => _x('', 'ttp_tag label', 'ttp'),
                // 'name_field_description'     => _x('', 'ttp_tag label', 'ttp'),
                // 'slug_field_description'     => _x('', 'ttp_tag label', 'ttp'),
                // 'parent_field_description'   => _x('', 'ttp_tag label', 'ttp'),
                // 'desc_field_description'     => _x('', 'ttp_tag label', 'ttp'),
                // 'edit_item'                  => _x('', 'ttp_tag label', 'ttp'),
                // 'view_item'                  => _x('', 'ttp_tag label', 'ttp'),
                // 'update_item'                => _x('', 'ttp_tag label', 'ttp'),
                // 'add_new_item'               => _x('', 'ttp_tag label', 'ttp'),
                // 'new_item_name'              => _x('', 'ttp_tag label', 'ttp'),
                // 'template_name'              => _x('', 'ttp_tag label', 'ttp'),
                // 'separate_items_with_commas' => _x('', 'ttp_tag label', 'ttp'),
                // 'add_or_remove_items'        => _x('', 'ttp_tag label', 'ttp'),
                // 'choose_from_most_used'      => _x('', 'ttp_tag label', 'ttp'),
                // 'not_found'                  => _x('', 'ttp_tag label', 'ttp'),
                // 'no_terms'                   => _x('', 'ttp_tag label', 'ttp'),
                // 'filter_by_item'             => _x('', 'ttp_tag label', 'ttp'),
                // 'items_list_navigation'      => _x('', 'ttp_tag label', 'ttp'),
                // 'items_list'                 => _x('', 'ttp_tag label', 'ttp'),
                // 'most_used'                  => _x('', 'ttp_tag label', 'ttp'),
                // 'back_to_items'              => _x('', 'ttp_tag label', 'ttp'),
                // 'item_link'                  => _x('', 'ttp_tag label', 'ttp'),
                // 'item_link_description'      => _x('', 'ttp_tag label', 'ttp'),
            ],
            'description'           => 'Tag for storing and indexing \'topic_tag\' field.',
            'public'                => false,
            'publicly_queryable'    => false,
            'hierarchical'          => false,
            'show_ui'               => true,
            'show_in_menu'          => true,
            'show_in_nav_menus'     => false,
            'show_in_rest'          => false,
            'rest_base'             => TTP_TAX_TAG,
            'rest_namespace'        => 'wp/v2',
            'rest_controller_class' => \WP_REST_Terms_Controller::class,
            'show_tagcloud'         => false,
            'show_in_quick_edit'    => false,
            'show_admin_column'     => true,
            'meta_box_cb'           => null,
            'meta_box_sanitize_cb'  => null,
            'capabilities'          => [
                'manage_terms' => 'manage_ttp_tag',
                'edit_terms'   => 'edit_ttp_tag',
                'delete_terms' => 'delete_ttp_tag',
                'assign_terms' => 'assign_ttp_tag',
            ],
            'rewrite'               => [
                'slug'         => TTP_TAX_TAG,
                'with_front'   => true,
                'hierarchical' => false,
                'ep_mask'      => EP_NONE,
            ],
            'query_var'             => TTP_TAX_TAG,
            'update_count_callback' => null,
            'sort'                  => false,
            'args'                  => [],
        ],
    ] // 'ttp_tag' END
];
