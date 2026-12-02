<?php
// phpcs:ignore
if (! defined('ABSPATH') ) {
    exit;
}
/**
 * Title: Media and text as a call to action left aligned. Background from the top, transit gradual dark color to transparent.
 * Description: An image-led header layout with a prominent image or cover area, a headline, call-to-action buttons. Use this pattern to make the page’s main message and offering clear and guide visitors toward an action.
 * Slug: icecubo/hero-media-text-cta-aligned-left-bg-gradual
 * Categories: icecubo-hero
 */
?>
<!-- wp:cover {"gradient":"darko-to-primary-linear-gradual","isDark":false,"metadata":{"categories":["icecubo-hero"],"patternName":"icecubo/hero-media-text-cta-aligned-left-bg-gradual","name":"Media and text as a call to action left aligned. Background from the top, transit gradual dark color to transparent."},"align":"full","style":{"spacing":{"padding":{"bottom":"var:preset|spacing|x-large"},"margin":{"top":"0","bottom":"0"}},"elements":{"heading":{"color":{"text":"var:preset|color|highlight-2"}}}}} -->
<div class="wp-block-cover alignfull is-light" style="margin-top:0;margin-bottom:0;padding-bottom:var(--wp--preset--spacing--x-large)"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-100 has-background-dim has-background-gradient has-darko-to-primary-linear-gradual-gradient-background"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"align":"full","className":"is-light","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-light"><!-- wp:heading {"textAlign":"center"} -->
<h2 class="wp-block-heading has-text-align-center"></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","textColor":"white","fontSize":"large"} -->
<p class="has-text-align-center has-white-color has-text-color has-large-font-size">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
<!-- /wp:paragraph -->

<!-- wp:media-text {"align":"wide","mediaType":"image","className":"has-media-on-the-right has-white-color has-text-color","style":{"spacing":{"margin":{"top":"var:preset|spacing|xx-large"}}}} -->
<div class="wp-block-media-text alignwide is-stacked-on-mobile has-media-on-the-right has-white-color has-text-color" style="margin-top:var(--wp--preset--spacing--xx-large)"><figure class="wp-block-media-text__media"></figure><div class="wp-block-media-text__content"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"layout":{"type":"flex"}} -->
<div class="wp-block-buttons"><!-- wp:button {"backgroundColor":"primary-dark","textColor":"handle-contrast","style":{"elements":{"link":{"color":{"text":"var:preset|color|handle-contrast"}}}}} -->
<div class="wp-block-button"><a class="wp-block-button__link has-handle-contrast-color has-primary-dark-background-color has-text-color has-background has-link-color wp-element-button"></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div></div>
<!-- /wp:media-text --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->