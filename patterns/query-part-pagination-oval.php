<?php
// phpcs:ignore
if (! defined('ABSPATH') ) {
    exit;
}
/**
 * Title: Query pagination.
 * Description: A post-query layout showing pagination in the arrangement described by the title. Use this pattern to help readers move through additional pages of posts.
 * Slug: icecubo/query-part-pagination-oval
 * Categories: hidden
 * Inserter: false
 */
?>
<!-- wp:group {"layout":{"inherit":false}} -->
<div class="wp-block-group"><!-- wp:query-pagination {"className":"is-style-icecubo-oval-post-byline"} -->
<!-- wp:query-pagination-previous /-->

<!-- wp:query-pagination-numbers /-->

<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination --></div>
<!-- /wp:group -->