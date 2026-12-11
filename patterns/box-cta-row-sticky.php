<?php
// phpcs:ignore
if (! defined('ABSPATH') ) {
    exit;
}
/**
 * Title: Sticky row - with a call to action
 * Description: A grouped content area with action buttons, with spacing, borders, and background styling. Use this pattern to focus attention on one offer and encourage visitors to inquire, sign up, or take another next step.
 * Slug: icecubo/box-sticky-row
 * Categories: icecubo-box
 */
?>
<!-- wp:group {"align":"full","style":{"position":{"type":"sticky","top":"0px"},"elements":{"link":{"color":{"text":"var:preset|color|darko-down-bottom"}}},"spacing":{"padding":{"top":"0","bottom":"0"}}},"backgroundColor":"white-ice","textColor":"darko-down-bottom","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-darko-down-bottom-color has-white-ice-background-color has-text-color has-background has-link-color" style="padding-top:0;padding-bottom:0"><!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|medium","bottom":"var:preset|spacing|medium"}}},"className":"is-style-default with-text-alignment","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"center"}} -->
<div class="wp-block-group is-style-default with-text-alignment" style="padding-top:var(--wp--preset--spacing--medium);padding-bottom:var(--wp--preset--spacing--medium)"><!-- wp:group {"style":{"spacing":{"blockGap":"5px"},"layout":{"selfStretch":"fixed","flexSize":"75%"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:paragraph -->
<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center","flexWrap":"nowrap","orientation":"horizontal"},"style":{"layout":{"selfStretch":"fill","flexSize":null}}} -->
<div class="wp-block-buttons"><!-- wp:button {"backgroundColor":"darko-transit","textColor":"white-ice","style":{"elements":{"link":{"color":{"text":"var:preset|color|white-ice"}}}}} -->
<div class="wp-block-button"><a class="wp-block-button__link has-white-ice-color has-darko-transit-background-color has-text-color has-background has-link-color wp-element-button">Get it now</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->