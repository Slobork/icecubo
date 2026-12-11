<?php
// phpcs:ignore
if (! defined('ABSPATH') ) {
    exit;
}
/**
 * Title: Basic layout front page (3). Header-Hero plus achievement in numbers, featured partners' logo, pricing, and testimonials sections.
 * Description: A page composition combining the sections and layout described in the title. Use this pattern to introduce the organization on its home page, highlight its main offerings, and direct visitors to key next steps.
 * Slug: icecubo/page-front-3-modal
 * Categories: hidden
 * Inserter: false
 * Template Types: front-page
 */
?>
<!-- wp:template-part {"slug":"header-hero-cover-cta-above-wide-img","tagName":"header"} /-->
<!-- wp:group {"metadata":{"name":"Main"},"tagName":"main","style":{"spacing":{"padding":{"bottom":"var:preset|spacing|x-large"}}},"layout":{"type":"constrained"}} -->
<main class="wp-block-group" style="padding-bottom:var(--wp--preset--spacing--x-large)">
    <!-- wp:pattern {"slug":"icecubo/page-front-3-main"} /-->
</main>
<!-- /wp:group -->
<!-- wp:template-part {"slug":"footer-2floors-primary-dark-bg-border-top","tagName":"footer"} /-->