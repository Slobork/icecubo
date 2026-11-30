<?php
// phpcs:ignore
if (! defined('ABSPATH') ) {
    exit;
}
/**
 * Title: Content part for the page template without a title and site header.
 * Description: A page template content area with the page body and the title or header elements specified in the title.
 * Slug: icecubo/template-page-notitle-noheader
 * Categories: hidden
 * Inserter:false
 */
?>
<!-- wp:group {"style":{"spacing":{"padding":{"bottom":"3.5rem"}}}} -->
<div class="wp-block-group" style="padding-bottom:3.5rem">
    <!-- wp:post-content {"layout":{"type":"constrained"}} /-->
    <!-- wp:pattern {"slug":"icecubo/comments"} /-->
</div>
<!-- /wp:group -->
<!-- wp:template-part {"slug":"footer","tagName":"footer","className":"site-footer"} /-->