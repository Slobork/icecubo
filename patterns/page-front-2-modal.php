<?php
// phpcs:ignore
if (! defined('ABSPATH') ) {
    exit;
}
/**
 * Title: Basic Layout front page (2). Header-Hero plus features and testimonials sections.
 * Description: A page composition combining the sections and layout described in the title. Use this pattern to introduce the organization on its home page, highlight its main offerings, and direct visitors to key next steps.
 * Slug: icecubo/page-front-2-modal
 * Categories: hidden
 * Inserter: false
 * Template Types: front-page
 */
?>
<!-- wp:template-part {"slug":"header-hero-gradient-rushly-primary-transparent","tagName":"header"} /-->
<!-- wp:group {"metadata":{"name":"Main"},"tagName":"main","style":{"spacing":{"padding":{"bottom":"var:preset|spacing|x-large"}}},"layout":{"type":"constrained"}} -->
<main class="wp-block-group" style="padding-bottom:var(--wp--preset--spacing--x-large)">
    <!-- wp:pattern {"slug":"icecubo/page-front-2-main"} /-->
</main>
<!-- /wp:group -->
<!-- wp:template-part {"slug":"footer-2floors-gradual-glowing-bg","tagName":"footer"} /-->