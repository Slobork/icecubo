<?php
// phpcs:ignore
if (! defined('ABSPATH') ) {
    exit;
}
/**
 * Title: Sticky column - with a call to action
 * Description: A multi-column layout with headings and supporting copy, action buttons, with spacing, borders, and background styling. Use this pattern to focus attention on one offer and encourage visitors to inquire, sign up, or take another next step.
 * Slug: icecubo/box-cta-sticky-column
 * Categories: icecubo-box
 */
?>
<!-- wp:columns -->
<div class="wp-block-columns"><!-- wp:column {"style":{"spacing":{"padding":{"right":"var:preset|spacing|medium","left":"var:preset|spacing|medium","bottom":"var:preset|spacing|medium"}}}} -->
<div class="wp-block-column" style="padding-right:var(--wp--preset--spacing--medium);padding-bottom:var(--wp--preset--spacing--medium);padding-left:var(--wp--preset--spacing--medium)"><!-- wp:group {"style":{"position":{"type":"sticky","top":"0px"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3,"className":"is-style-icecubo-underline-heading is-style-icecubo-underline-overline-heading is-style-icecubo-highlight-heading is-style-icecubo-accent-1-heading is-style-icecubo-mix-colors-focus"} -->
<h3 class="wp-block-heading is-style-icecubo-underline-heading is-style-icecubo-underline-overline-heading is-style-icecubo-highlight-heading is-style-icecubo-accent-1-heading is-style-icecubo-mix-colors-focus">Lorem ipsum</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-default"} -->
<p class="is-style-default">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"gradient":"darko-to-primary-radial-gradual"} -->
<div class="wp-block-button"><a class="wp-block-button__link has-darko-to-primary-radial-gradual-gradient-background has-background wp-element-button">Learn more</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"35%","style":{"spacing":{"padding":{"right":"var:preset|spacing|medium","bottom":"var:preset|spacing|medium","left":"var:preset|spacing|medium","top":"var:preset|spacing|medium"}},"elements":{"link":{"color":{"text":"var:preset|color|darko-down"}}}},"backgroundColor":"white-ice","textColor":"darko-down","className":"is-style-default"} -->
<div class="wp-block-column is-style-default has-darko-down-color has-white-ice-background-color has-text-color has-background has-link-color" style="padding-top:var(--wp--preset--spacing--medium);padding-right:var(--wp--preset--spacing--medium);padding-bottom:var(--wp--preset--spacing--medium);padding-left:var(--wp--preset--spacing--medium);flex-basis:35%"><!-- wp:paragraph {"className":"is-style-default"} -->
<p class="is-style-default">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->