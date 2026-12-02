<?php
// phpcs:ignore
if (! defined('ABSPATH') ) {
    exit;
}
/**
 * Title: Content part for the page template without a title.
 * Description: A page template content area with the page body and the title or header elements specified in the title. Use this pattern to display page content in a streamlined template without a page title, with the header elements set by the variant.
 * Slug: icecubo/template-page-notitle
 * Categories: hidden
 * Inserter:false
 */
?>
<!-- wp:template-part {"slug":"header","tagName":"header","className":"site-header"} /-->
<!-- wp:group {"tagName":"main","style":{"spacing":{"padding":{"bottom":"3.5rem"},"margin":{"top":"0px"}}}} -->
<main class="wp-block-group" style="margin-top:0px;padding-bottom:3.5rem">
    <!-- wp:post-content {"layout":{"type":"constrained"}} /-->
    <!-- wp:pattern {"slug":"icecubo/comments"} /-->
</main>
<!-- /wp:group -->
<!-- wp:template-part {"slug":"footer","tagName":"footer","className":"site-footer"} /-->