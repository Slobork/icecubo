<?php
// phpcs:ignore
if (! defined('ABSPATH') ) {
    exit;
}
/**
 * Title: Mix Light Colors with Scaling Animation from the Top Right. Large Curved Left Edge. Aligned right.
 * Description: A light navigation overlay with a right-aligned vertical menu that scales in from the top right, framed by a large curved edge and radial gradient cover. Use this pattern to give visitors a focused overlay menu for navigating the site on mobile or desktop.
 * Slug: icecubo/navigation-overlay-11
 * Categories: icecubo-navigation-overlay
 * Block Types: core/template-part/navigation-overlay
 */
?>
<!-- wp:group {"metadata":{"patternName":"icecubo/navigation-overlay-11","name":"Mix Light Colors with Scaling Animation from the Top Right. Large Curved Left Edge. Aligned right.","categories":["icecubo-navigation-overlay"]},"className":"ice-anim anim-scale-in-tr del025","style":{"border":{"radius":{"topLeft":"0px","topRight":"0px","bottomLeft":"50%","bottomRight":"50px"}},"spacing":{"padding":{"top":"var:preset|spacing|0","left":"var:preset|spacing|0","right":"var:preset|spacing|0","bottom":"var:preset|spacing|0"},"margin":{"bottom":"var:preset|spacing|xx-small"}},"shadow":"var:preset|shadow|natural-current"},"backgroundColor":"primary-light","layout":{"type":"flex","orientation":"vertical","flexWrap":"wrap"}} -->
<div class="wp-block-group ice-anim anim-scale-in-tr del025 has-primary-light-background-color has-background" style="border-top-left-radius:0px;border-top-right-radius:0px;border-bottom-left-radius:50%;border-bottom-right-radius:50px;margin-bottom:var(--wp--preset--spacing--xx-small);padding-top:var(--wp--preset--spacing--0);padding-right:var(--wp--preset--spacing--0);padding-bottom:var(--wp--preset--spacing--0);padding-left:var(--wp--preset--spacing--0);box-shadow:var(--wp--preset--shadow--natural-current)"><!-- wp:cover {"dimRatio":50,"isUserOverlayColor":true,"gradient":"radial-transparent-to-classy","contentPosition":"center center","isDark":false,"style":{"css":"width:100%; border-radius: inherit;","spacing":{"padding":{"bottom":"var:preset|spacing|large"}}},"layout":{"type":"default"}} -->
<div class="wp-block-cover is-light has-custom-css" style="padding-bottom:var(--wp--preset--spacing--large)"><span aria-hidden="true" class="wp-block-cover__background has-background-dim has-background-gradient has-radial-transparent-to-classy-gradient-background"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"layout":{"type":"flex","orientation":"vertical","justifyContent":"right"}} -->
<div class="wp-block-group"><!-- wp:navigation-overlay-close {"className":"ice-anim anim-scale-in-ver-center is-style-icecubo-navigation-overlay-close-circled"} /-->

<!-- wp:navigation {"showSubmenuIcon":false,"submenuVisibility":"always","overlayMenu":"never","layout":{"type":"flex","orientation":"vertical","justifyContent":"right"}} /--></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover --></div>
<!-- /wp:group -->