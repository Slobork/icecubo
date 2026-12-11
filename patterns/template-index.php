<?php
// phpcs:ignore
if (! defined('ABSPATH') ) {
    exit;
}
/**
 * Title: Classic Blog - post's title first.
 * Description: A post-query layout showing post titles in the arrangement described by the title. Use this pattern to surface relevant posts and make it easier for readers to discover more articles.
 * Slug: icecubo/template-index
 * Categories: hidden
 * Inserter: false
 */
?>
<!-- wp:group {"tagName":"main","style":{"spacing":{"padding":{"top":"var:preset|spacing|small","bottom":"3.5rem"},"margin":{"top":"0"}}},"layout":{"type":"constrained"}} -->
<main class="wp-block-group" style="margin-top:0;padding-top:var(--wp--preset--spacing--small);padding-bottom:3.5rem">
    <!-- wp:group {"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|medium"}}}} -->
    <div class="wp-block-group" style="margin-bottom:var(--wp--preset--spacing--medium)">
    <!-- wp:pattern {"slug":"icecubo/breadcrumbs"} /-->    
    <!-- wp:heading {"level":1,"style":{"spacing":{"margin":{"top":"var:preset|spacing|xx-small"}}}} -->
    <h1 class="wp-block-heading" style="margin-top:var(--wp--preset--spacing--xx-small)"><?php esc_html_e('The latest posts', 'icecubo');?></h1>
    <!-- /wp:heading --></div>
    <!-- /wp:group -->
    <!-- wp:pattern {"slug":"icecubo/query-classic-featured-img-beneath-title"} /-->
</main>
<!-- /wp:group -->