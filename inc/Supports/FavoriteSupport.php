<?php

namespace Chwnam\ThreadsToPosts\Supports;

use Chwnam\ThreadsToPosts\Vendor\Bojaghi\Contract\Support;
use WP_Post;

class FavoriteSupport implements Support
{
    public function setPostFavorite(WP_Post|string|int $id, bool $value): bool
    {
        $post = get_post($id);
        if (!$post || TTP_CPT_TREADS !== $post->post_type) {
            return false;
        }

        if ($value) {
            $return = wp_set_object_terms($post->ID, TTP_SLUG_FAVORITE, TTP_TAX_TAG);
        } else {
            $return = wp_remove_object_terms($post->ID, TTP_SLUG_FAVORITE, TTP_TAX_TAG);
        }

        if (is_wp_error($return) || !$return) {
            return false;
        }

        return true;
    }

    public function isPostFavorited(WP_Post|string|int $id): bool
    {
        $post = get_post($id);
        if (!$post || TTP_CPT_TREADS !== $post->post_type) {
            return false;
        }

        $terms = wp_get_object_terms($post->ID, TTP_TAX_TAG, ['fields' => 'slugs']);
        if (is_wp_error($terms) || !is_array($terms)) {
            return false;
        }

        return in_array(TTP_SLUG_FAVORITE, $terms, true);
    }
}
