<?php
// phpcs:ignore
if (! defined('ABSPATH') ) {
    exit;
}
/**
 * Title: Call to action box - Featured aside, in a gradient cover
 * Description: Cover-backed columns with headings and supporting copy, action buttons, with spacing, borders, and background styling. Use this pattern to focus attention on one offer and encourage visitors to inquire, sign up, or take another next step.
 * Slug: icecubo/box-cta-cover-featured-aside
 * Categories: icecubo-box
 */
?>
<!-- wp:cover {"dimRatio":30,"isUserOverlayColor":true,"gradient":"white-to-primary-radial-gradual","isDark":false,"metadata":{"categories":["icecubo-box"],"patternName":"icecubo/box-cta-cover-focus","name":"Call to action box - In a focused cover"},"align":"wide","className":"is-light","style":{"spacing":{"padding":{"top":"var:preset|spacing|large","bottom":"var:preset|spacing|large","right":"var:preset|spacing|large","left":"var:preset|spacing|large"}},"border":{"radius":"20px"},"elements":{"link":{"color":{"text":"var:preset|color|handle-contrast-2"}}}},"textColor":"handle-contrast-2"} -->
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
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:group {"style":{"spacing":{"padding":{"bottom":"var:preset|spacing|x-large","top":"var:preset|spacing|x-large","right":"var:preset|spacing|medium","left":"var:preset|spacing|medium"},"blockGap":"var:preset|spacing|large"},"border":{"radius":"20px","width":"2px"}},"borderColor":"primary","layout":{"type":"constrained"}} -->
<div class="wp-block-group has-border-color has-primary-border-color" style="border-width:2px;border-radius:20px;padding-top:var(--wp--preset--spacing--x-large);padding-right:var(--wp--preset--spacing--medium);padding-bottom:var(--wp--preset--spacing--x-large);padding-left:var(--wp--preset--spacing--medium)"><!-- wp:paragraph -->
<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"gradient":"darko-to-primary-linear-gradual-aside"} -->
<div class="wp-block-button"><a class="wp-block-button__link has-darko-to-primary-linear-gradual-aside-gradient-background has-background wp-element-button">Learn more →</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div></div>
<!-- /wp:cover -->