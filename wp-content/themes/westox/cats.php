<?php
$cat_icons = [
    'noi-that'   => '<svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M3 10.5L12 3l9 7.5"/><path d="M5 9.5V20h14V9.5"/><path d="M9 20v-6h6v6"/></svg>',
    'ngoai-that' => '<svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="3" width="16" height="18" rx="1"/><path d="M9 7h2M13 7h2M9 11h2M13 11h2M9 15h2M13 15h2M10 21v-3h4v3"/></svg>',
    'kim-loai'   => '<svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9c.26.604.852.997 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>',
    'go'         => '<svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="4" width="16" height="16" rx="2"/><path d="M9 4v16M15 4v16M4 12h5M15 9h5M15 16h5"/></svg>',
    'chong-tham' => '<svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"/></svg>',
    'son-lot'    => '<svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>',
    'chong-nong' => '<svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/></svg>',
    'chong-chay' => '<svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="M12 16a3 3 0 0 0 3-3c0-1.6-1.2-2.7-2.2-3.8-.3 1.1-1.3 1.7-1.3 1.7s-.3-.8-.3-1.4C9.9 10.6 9 11.8 9 13a3 3 0 0 0 3 3z"/></svg>',
];
$default_icon = '<svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 7h14v11a3 3 0 0 1-3 3H8a3 3 0 0 1-3-3V7z"/><ellipse cx="12" cy="7" rx="7" ry="2.5"/></svg>';
$cur_term_id = is_product_category() ? get_queried_object_id() : 0;
$terms = get_terms(['taxonomy' => 'product_cat', 'hide_empty' => false, 'orderby' => 'menu_order']);
global $wpdb;
$real_counts = $wpdb->get_results(
    "SELECT tt.term_id, COUNT(DISTINCT p.ID) AS cnt
     FROM {$wpdb->term_taxonomy} tt
     INNER JOIN {$wpdb->term_relationships} tr ON tr.term_taxonomy_id = tt.term_taxonomy_id
     INNER JOIN {$wpdb->posts} p ON p.ID = tr.object_id
     WHERE tt.taxonomy = 'product_cat' AND p.post_type = 'product' AND p.post_status = 'publish'
     GROUP BY tt.term_id",
    OBJECT_K
);
?>
<div class="cats"><?php
                    if (!is_wp_error($terms)) foreach ($terms as $t) {
                        if (in_array($t->slug, ['uncategorized', 'chua-phan-loai'], true)) continue;
                        $icon = $default_icon;
                        foreach ($cat_icons as $needle => $svg) {
                            if (strpos($t->slug, $needle) !== false) {
                                $icon = $svg;
                                break;
                            }
                        }
                        $cls = $cur_term_id === $t->term_id ? ' class="is-active"' : '';
                        $cnt = isset($real_counts[$t->term_id]) ? (int) $real_counts[$t->term_id]->cnt : 0;
                        printf(
                            '<a%s href="%s"><span class="cat-ico">%s</span><strong>%s</strong><small>%d sản phẩm</small></a>',
                            $cls,
                            esc_url(get_term_link($t)),
                            $icon,
                            esc_html($t->name),
                            $cnt
                        );
                    }
                    ?></div>