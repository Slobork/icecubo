<?php
// phpcs:ignore
if (! defined('ABSPATH') ) {
    exit;
}
/**
 * Title: Call to action box - In a circled cover
 * Description: A grouped content area with action buttons, with spacing, borders, and background styling. Use this pattern to focus attention on one offer and encourage visitors to inquire, sign up, or take another next step.
 * Slug: icecubo/box-cta-circled-cover
 * Categories: icecubo-box
 */
?>
<!-- wp:cover {"minHeight":430,"minHeightUnit":"px","gradient":"transparent-to-primary-radial-sharp","style":{"color":{"duotone":"unset"},"elements":{"link":{"color":{"text":"var:preset|color|darko"}}},"spacing":{"margin":{"top":"var:preset|spacing|large","bottom":"var:preset|spacing|large"}}},"textColor":"darko","className":"is-style-default"} -->
<div class="wp-block-cover is-style-default has-darko-color has-text-color has-link-color" style="margin-top:var(--wp--preset--spacing--large);margin-bottom:var(--wp--preset--spacing--large);min-height:430px"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-100 has-background-dim has-background-gradient has-transparent-to-primary-radial-sharp-gradient-background"></span><div class="wp-block-cover__inner-container"><!-- wp:paragraph {"align":"center","placeholder":"Write title…","backgroundColor":"highlight-2","className":"is-style-icecubo-tearbox-right-p","fontSize":"large","fontFamily":"lato"} -->
<p class="has-text-align-center is-style-icecubo-tearbox-right-p has-highlight-2-background-color has-background has-lato-font-family has-large-font-size">Check availability for the next project.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button {"textColor":"white","style":{"elements":{"link":{"color":{"text":"var:preset|color|white"}}}},"className":"is-style-fill"} -->
<div class="wp-block-button is-style-fill"><a class="wp-block-button__link has-white-color has-text-color has-link-color wp-element-button">CALL US</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div></div>
<!-- /wp:cover -->