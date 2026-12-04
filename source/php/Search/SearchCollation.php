<?php

declare(strict_types=1);

namespace LidingoCustomisation\Search;

use WP_Query;

/**
 * Makes frontend search distinguish å, ä and ö from a and o.
 */
class SearchCollation
{
    /** Register the search collation hooks. */
    public function addHooks(): void
    {
        add_filter('posts_search', [$this, 'applySwedishCollation'], 10, 2);
        add_filter('posts_search_orderby', [$this, 'applySwedishCollation'], 10, 2);
    }

    /** Add a Swedish collation to each LIKE comparison in the search SQL. */
    public function applySwedishCollation(string $search, WP_Query $query): string
    {
        global $wpdb;

        if ($search === '' || is_admin()) {
            return $search;
        }

        $collation = $wpdb->charset . '_swedish_ci';

        return (string) preg_replace(
            "/(\sLIKE\s'(?:[^'\\\\]|\\\\.)*')/",
            '$1 COLLATE ' . $collation,
            $search
        );
    }
}
