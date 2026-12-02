<?php
// phpcs:ignore
if (! defined('ABSPATH') ) {
    exit;
}
/**
 * Title: Dark with Rotating Animation. Menu Aligned Left with Closer Button on the Right.
 * Description: A dark navigation overlay with a left-aligned vertical menu, a close control on the right, and a reverse rotating entrance. Use this pattern to give visitors a focused overlay menu for navigating the site on mobile or desktop.
 * Slug: icecubo/navigation-overlay-5
 * Categories: icecubo-navigation-overlay
 * Block Types: core/template-part/navigation-overlay
 */
?>
<!-- wp:group {"metadata":{"patternName":"icecubo/navigation-overlay-5","name":"Dark with Rotating Animation. Menu Aligned Left with Closer Button on the Right.","categories":["icecubo-navigation-overlay"]},"className":"ice-anim anim-rotaterev-right del025","style":{"border":{"radius":{"topLeft":"0px","topRight":"0px","bottomLeft":"0px","bottomRight":"150px"}},"spacing":{"padding":{"top":"var:preset|spacing|0","bottom":"var:preset|spacing|0","left":"var:preset|spacing|0","right":"var:preset|spacing|0"},"margin":{"bottom":"var:preset|spacing|xxx-small"}},"shadow":"var:preset|shadow|crisp-current","elements":{"link":{"color":{"text":"var:preset|color|darko-transit"}}}},"backgroundColor":"classy-3","textColor":"darko-transit","layout":{"type":"flex","orientation":"vertical","flexWrap":"wrap"}} -->
<div class="wp-block-group ice-anim anim-rotaterev-right del025 has-darko-transit-color has-classy-3-background-color has-text-color has-background has-link-color" style="border-top-left-radius:0px;border-top-right-radius:0px;border-bottom-left-radius:0px;border-bottom-right-radius:150px;margin-bottom:var(--wp--preset--spacing--xxx-small);padding-top:var(--wp--preset--spacing--0);padding-right:var(--wp--preset--spacing--0);padding-bottom:var(--wp--preset--spacing--0);padding-left:var(--wp--preset--spacing--0);box-shadow:var(--wp--preset--shadow--crisp-current)"><!-- wp:cover {"dimRatio":80,"isUserOverlayColor":true,"gradient":"darko-to-primary-linear-gradual","contentPosition":"center center","style":{"spacing":{"margin":{"top":"var:preset|spacing|0","bottom":"var:preset|spacing|0"},"padding":{"bottom":"var:preset|spacing|x-large"}},"css":"width:100%; border-radius: inherit;"},"layout":{"type":"default"}} -->
<div class="wp-block-cover has-custom-css" style="margin-top:var(--wp--preset--spacing--0);margin-bottom:var(--wp--preset--spacing--0);padding-bottom:var(--wp--preset--spacing--x-large)"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-80 has-background-dim has-background-gradient has-darko-to-primary-linear-gradual-gradient-background"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"layout":{"type":"flex","orientation":"vertical","justifyContent":"right"}} -->
<div class="wp-block-group"><!-- wp:navigation-overlay-close {"className":"ice-anim anim-scale-in-ver-center is-style-icecubo-navigation-overlay-close-circled","style":{"elements":{"link":{"color":{"text":"var:preset|color|white-ice"}}}},"textColor":"white-ice"} /-->

<!-- wp:navigation {"showSubmenuIcon":false,"submenuVisibility":"always","overlayMenu":"never","layout":{"type":"flex","orientation":"vertical","justifyContent":"left"}} /--></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover --></div>
<!-- /wp:group -->