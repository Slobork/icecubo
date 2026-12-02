<?php
// phpcs:ignore
if (! defined('ABSPATH') ) {
    exit;
}
/**
 * Title: Basic Layout front page (1). Header-Hero plus project sections with a call to action at the end.
 * Description: A page composition combining the sections and layout described in the title. Use this pattern to introduce the organization on its home page, highlight its main offerings, and direct visitors to key next steps.
 * Slug: icecubo/page-front-1-modal
 * Categories: hidden
 * Inserter: false
 * Template Types: front-page
 */
?>
<!-- wp:template-part {"slug":"header-hero-gradient-gradual-dark-primary","tagName":"header"} /-->
<!-- wp:group {"metadata":{"name":"Main"},"tagName":"main","style":{"spacing":{"padding":{"bottom":"3.5rem"}}},"layout":{"type":"constrained"}} -->
<main class="wp-block-group" style="padding-bottom:3.5rem">
    <!-- wp:pattern {"slug":"icecubo/page-front-1-main"} /-->
</main>
<!-- /wp:group -->
<!-- wp:template-part {"slug":"footer","tagName":"footer"} /-->