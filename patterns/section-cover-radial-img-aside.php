<?php
// phpcs:ignore
if (! defined('ABSPATH') ) {
    exit;
}
/**
 * Title: Cover - radial background, text and image aside in two columns.
 * Description: A section using image or cover blocks, columns, with overlap, alignment, and background styling. Use this pattern to pair a prominent visual with supporting information to draw attention to an important offering.
 * Slug: icecubo/section-cover-radial-img-aside
 * Categories: icecubo-section
 */
?>
<!-- wp:cover {"dimRatio":30,"isUserOverlayColor":true,"gradient":"white-to-primary-radial-gradual","isDark":false,"metadata":{"categories":["icecubo-section"],"patternName":"icecubo/section-cover-radial-gradient-img-aside","name":"Cover - radial background, text and image aside in two columns."},"align":"wide","className":"is-light","style":{"spacing":{"padding":{"top":"var:preset|spacing|large","bottom":"var:preset|spacing|large","right":"var:preset|spacing|large","left":"var:preset|spacing|large"}},"border":{"radius":"20px"},"elements":{"link":{"color":{"text":"var:preset|color|handle-contrast-2"}},"heading":{"color":{"text":"var:preset|color|classy-3"}}}},"textColor":"handle-contrast-2"} -->
<div class="wp-block-cover alignwide is-light has-handle-contrast-2-color has-text-color has-link-color" style="border-radius:20px;padding-top:var(--wp--preset--spacing--large);padding-right:var(--wp--preset--spacing--large);padding-bottom:var(--wp--preset--spacing--large);padding-left:var(--wp--preset--spacing--large)"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-30 has-background-dim has-background-gradient has-white-to-primary-radial-gradual-gradient-background"></span><div class="wp-block-cover__inner-container"><!-- wp:columns -->
<div class="wp-block-columns"><!-- wp:column {"verticalAlignment":"center","width":"55%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:55%"><!-- wp:heading {"style":{"spacing":{"margin":{"top":"var:preset|spacing|x-small"}}}} -->
<h2 class="wp-block-heading" style="margin-top:var(--wp--preset--spacing--x-small)">Lorem ipsum dolor sit amet consectetur!</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"var:preset|spacing|xxx-small"}}}} -->
<p style="margin-top:var(--wp--preset--spacing--xxx-small)">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:image -->
<figure class="wp-block-image"><img alt=""/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div></div>
<!-- /wp:cover -->