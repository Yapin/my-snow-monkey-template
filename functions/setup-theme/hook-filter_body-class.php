<?php

/**
 * ページのスラッグを body タグの class に付与する
 * カスタム投稿タイプ用の class が必要な場合は、is_singular( array( 'your_post_type' ) ) を追加してください
 */
add_filter(
    'body_class',
    function ($classes) {
        if (is_page()) {
            $page = get_post();
            $classes[] = $page->post_name;
        }
        return $classes;
    }
);
