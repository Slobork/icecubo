<?php
// phpcs:ignore
if (! defined('ABSPATH') ) {
    exit;
}
/**
 * Title: Magazine Style 1.
 * Description: A page composition combining the sections and layout described in the title. Use this pattern to present editorial content in a magazine-style layout and lead readers to featured stories.
 * Slug: icecubo/page-modal-magazine-1
 * Categories: hidden
 * Inserter: false
 * Template Types: index
 */
?>
<!-- wp:template-part {"slug":"header","tagName":"header"} /-->
<!-- wp:group {"tagName":"main","style":{"spacing":{"margin":{"top":"0"},"padding":{"top":"var:preset|spacing|small","bottom":"var:preset|spacing|x-large"}}},"layout":{"type":"constrained"}} -->
<main class="wp-block-group" style="margin-top:0;padding-top:var(--wp--preset--spacing--small);padding-bottom:var(--wp--preset--spacing--x-large)">
    <!-- wp:pattern {"slug":"icecubo/breadcrumbs"} /-->
    <!-- wp:pattern {"slug":"icecubo/query-magazine-intro-noofsset-1img-top-2img-aside-exp"} /-->
    <!-- wp:pattern {"slug":"icecubo/box-cta-row"} /-->
    <!-- wp:pattern {"slug":"icecubo/query-division-one-img-top"} /-->
    <!-- wp:pattern {"slug":"icecubo/query-division-one-img-top"} /-->
    <!-- wp:pattern {"slug":"icecubo/query-division-one-img-top"} /-->
</main>
<!-- /wp:group -->
<!-- wp:template-part {"slug":"footer","tagName":"footer"} /-->