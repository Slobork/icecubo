<?php
// phpcs:ignore
if (! defined('ABSPATH') ) {
    exit;
}
/**
 * Title: Basic Layout used on the front page (2). Features and testimonials sections.
 * Description: A page composition combining the sections and layout described in the title. Use this pattern to introduce the organization on its home page, highlight its main offerings, and direct visitors to key next steps.
 * Slug: icecubo/page-front-2-main
 * Categories: icecubo-section
 */
?>
<!-- wp:group {"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:heading {"textAlign":"center"} -->
<h2 class="wp-block-heading has-text-align-center">Lorem <mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-classy-3-color">ipsum dolor sit amet</mark>, consectetur adipiscing elit, sed do eiusmod <mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-classy-3-color">tempor</mark></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. At risus viverra adipiscing at in. Tellus mauris a diam maecenas sed enim. Vitae elementum curabitur vitae nunc sed velit dignissim. Vitae proin sagittis nisl rhoncus mattis rhoncus urna neque. </p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"border":{"bottom":{"width":"1px"},"top":{"width":"1px"}},"spacing":{"padding":{"top":"var:preset|spacing|large","bottom":"var:preset|spacing|large"},"margin":{"top":"var:preset|spacing|xx-large","bottom":"var:preset|spacing|xx-large"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="border-top-width:1px;border-bottom-width:1px;margin-top:var(--wp--preset--spacing--xx-large);margin-bottom:var(--wp--preset--spacing--xx-large);padding-top:var(--wp--preset--spacing--large);padding-bottom:var(--wp--preset--spacing--large)">
<!-- wp:pattern {"slug":"icecubo/features-basic-1st"} /-->
<!-- wp:pattern {"slug":"icecubo/features-basic-1st"} /-->
</div>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"icecubo/numbers-in-cover-section"} /-->
<!-- wp:pattern {"slug":"icecubo/testimonials-1st"} /-->