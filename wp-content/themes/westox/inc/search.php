<?php
defined('ABSPATH') || exit;

/**
 * Accurate product search: match against product title, SKU, and product categories
 * instead of noisy post_content / SEO tags.
 */
add_filter('posts_search', function ($search, $query) {
    if (is_admin() || !$query->is_main_query() || !$query->is_search()) return $search;
    $pt = $query->get('post_type');
    $is_product = ($pt === 'product') || (is_array($pt) && in_array('product', $pt, true));
    if (!$is_product) return $search;

    $raw = trim((string) $query->get('s'));
    if ($raw === '') return '';

    global $wpdb;
    $tokens = preg_split('/[\s,]+/u', $raw, -1, PREG_SPLIT_NO_EMPTY);
    if (!$tokens) return '';

    $pad_expr = function ($col) {
        return "CONCAT(' ', REPLACE(REPLACE(REPLACE(REPLACE(REPLACE($col, '-', ' '), '(', ' '), ')', ' '), '.', ' '), '/', ' '), ' ')";
    };

    $clauses = [];
    foreach ($tokens as $tok) {
        $is_short = mb_strlen($tok, 'UTF-8') <= 3 && !preg_match('/\d/', $tok);
        $like = $is_short
            ? '% ' . $wpdb->esc_like($tok) . ' %'
            : '%' . $wpdb->esc_like($tok) . '%';
        $title_col = $is_short ? $pad_expr("{$wpdb->posts}.post_title") : "{$wpdb->posts}.post_title";
        $cat_name_col = $is_short ? $pad_expr('t.name') : 't.name';
        $cat_slug_col = $is_short ? $pad_expr('t.slug') : 't.slug';

        $conds = [
            $wpdb->prepare("$title_col LIKE %s", $like),
            $wpdb->prepare("EXISTS (
                SELECT 1 FROM {$wpdb->postmeta} pm
                WHERE pm.post_id = {$wpdb->posts}.ID AND pm.meta_key = '_sku' AND pm.meta_value LIKE %s
            )", '%' . $wpdb->esc_like($tok) . '%'),
            $wpdb->prepare("EXISTS (
                SELECT 1 FROM {$wpdb->term_relationships} tr
                INNER JOIN {$wpdb->term_taxonomy} tt ON tt.term_taxonomy_id = tr.term_taxonomy_id
                INNER JOIN {$wpdb->terms} t ON t.term_id = tt.term_id
                WHERE tr.object_id = {$wpdb->posts}.ID
                  AND tt.taxonomy = 'product_cat'
                  AND ($cat_name_col LIKE %s OR $cat_slug_col LIKE %s)
            )", $like, $like),
        ];

        // Match codes with/without spaces or hyphens (e.g. "WX-CR25" -> "WX- CR25", "1Lít" -> "1 Lít").
        $compact = preg_replace('/[\s\-]+/u', '', $tok);
        if (($compact !== '' && $compact !== $tok) || preg_match('/[A-Za-z]\d|\d[A-Za-z]/', $tok)) {
            $compact_like = '%' . $wpdb->esc_like($compact) . '%';
            $conds[] = $wpdb->prepare("REPLACE(REPLACE({$wpdb->posts}.post_title, ' ', ''), '-', '') LIKE %s", $compact_like);
            $conds[] = $wpdb->prepare("EXISTS (
                SELECT 1 FROM {$wpdb->postmeta} pm
                WHERE pm.post_id = {$wpdb->posts}.ID AND pm.meta_key = '_sku'
                  AND REPLACE(REPLACE(pm.meta_value, ' ', ''), '-', '') LIKE %s
            )", $compact_like);
        }

        $clauses[] = '(' . implode(' OR ', $conds) . ')';
    }

    return ' AND (' . implode(' AND ', $clauses) . ') ';
}, 20, 2);
