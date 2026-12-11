<?php
// phpcs:ignore
if (! defined('ABSPATH') ) {
    exit;
}
/**
 * Title: Gradient Shading Background. Menu Left Alignment with Closer Button on the Right.
 * Description: A gradient-shaded navigation overlay with a left-aligned vertical menu and a close control on the right. The overlay fades in. Use this pattern to give visitors a focused overlay menu for navigating the site on mobile or desktop.
 * Slug: icecubo/navigation-overlay-3
 * Categories: icecubo-navigation-overlay
 * Block Types: core/template-part/navigation-overlay
 */
?>
<!-- wp:group {"metadata":{"patternName":"icecubo/navigation-overlay-3","name":"Gradient Shading Background. Menu Left Alignment with Closer Button on the Right.","categories":["icecubo-navigation-overlay"]},"className":"ice-anim anim-fadeIn del025","style":{"border":{"radius":{"topLeft":"0px","topRight":"0px","bottomLeft":"0px","bottomRight":"150px"}},"spacing":{"padding":{"top":"var:preset|spacing|0","bottom":"var:preset|spacing|0","left":"var:preset|spacing|0","right":"var:preset|spacing|0"},"margin":{"bottom":"var:preset|spacing|xxx-small"}},"shadow":"var:preset|shadow|crisp-current"},"layout":{"type":"flex","orientation":"vertical","flexWrap":"wrap"}} -->
<div class="wp-block-group ice-anim anim-fadeIn del025" style="border-top-left-radius:0px;border-top-right-radius:0px;border-bottom-left-radius:0px;border-bottom-right-radius:150px;margin-bottom:var(--wp--preset--spacing--xxx-small);padding-top:var(--wp--preset--spacing--0);padding-right:var(--wp--preset--spacing--0);padding-bottom:var(--wp--preset--spacing--0);padding-left:var(--wp--preset--spacing--0);box-shadow:var(--wp--preset--shadow--crisp-current)"><!-- wp:cover {"isUserOverlayColor":true,"gradient":"shade-2-to-primaryish-to-shade-4-diagonal","contentPosition":"center center","style":{"spacing":{"margin":{"top":"var:preset|spacing|0","bottom":"var:preset|spacing|0"},"padding":{"bottom":"var:preset|spacing|x-large"}},"css":"width:100%; border-radius: inherit;"},"layout":{"type":"default"}} -->
<div class="wp-block-cover has-custom-css" style="margin-top:var(--wp--preset--spacing--0);margin-bottom:var(--wp--preset--spacing--0);padding-bottom:var(--wp--preset--spacing--x-large)"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-100 has-background-dim has-background-gradient has-shade-2-to-primaryish-to-shade-4-diagonal-gradient-background"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"layout":{"type":"flex","orientation":"vertical","justifyContent":"right"}} -->
<div class="wp-block-group"><!-- wp:navigation-overlay-close {"className":"ice-anim anim-scale-in-ver-center is-style-icecubo-navigation-overlay-close-circled"} /-->

<!-- wp:navigation {"showSubmenuIcon":false,"submenuVisibility":"always","overlayMenu":"never","layout":{"type":"flex","orientation":"vertical","justifyContent":"left"}} /--></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover --></div>
<!-- /wp:group -->