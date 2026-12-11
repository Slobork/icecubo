<?php
// phpcs:ignore
if (! defined('ABSPATH') ) {
    exit;
}
/**
 * Title: Mix Matching and Primary Colors with Scaling Horizontal Animation. Aligned Center.
 * Description: A centered vertical navigation overlay with a horizontal scale-in entrance, a close control, and a blended matching-color gradient background. Use this pattern to give visitors a focused overlay menu for navigating the site on mobile or desktop.
 * Slug: icecubo/navigation-overlay-4
 * Categories: icecubo-navigation-overlay
 * Block Types: core/template-part/navigation-overlay
 */
?>
<!-- wp:group {"metadata":{"patternName":"icecubo/navigation-overlay-4","name":"Mix Matching and Primary Colors with Scaling Horizontal Animation. Aligned Center.","categories":["icecubo-navigation-overlay"]},"className":"ice-anim anim-scale-in-hor-center","style":{"border":{"radius":{"topLeft":"0px","topRight":"0px","bottomLeft":"50px","bottomRight":"50px"}},"spacing":{"padding":{"top":"var:preset|spacing|0","bottom":"var:preset|spacing|xxx-small","left":"var:preset|spacing|0","right":"var:preset|spacing|0"}}},"gradient":"matching-5-to-3-to-6","layout":{"type":"flex","orientation":"vertical","justifyContent":"left","flexWrap":"wrap"}} -->
<div class="wp-block-group ice-anim anim-scale-in-hor-center has-matching-5-to-3-to-6-gradient-background has-background" style="border-top-left-radius:0px;border-top-right-radius:0px;border-bottom-left-radius:50px;border-bottom-right-radius:50px;padding-top:var(--wp--preset--spacing--0);padding-right:var(--wp--preset--spacing--0);padding-bottom:var(--wp--preset--spacing--xxx-small);padding-left:var(--wp--preset--spacing--0)"><!-- wp:cover {"dimRatio":50,"isUserOverlayColor":true,"gradient":"darko-to-primary-radial-gradual","isDark":false,"style":{"spacing":{"margin":{"top":"var:preset|spacing|0","bottom":"var:preset|spacing|0"}},"elements":{"link":{"color":{"text":"var:preset|color|white"}}},"css":"width:100%; border-radius: inherit;"},"textColor":"white","layout":{"type":"default"}} -->
<div class="wp-block-cover is-light has-custom-css has-white-color has-text-color has-link-color" style="margin-top:var(--wp--preset--spacing--0);margin-bottom:var(--wp--preset--spacing--0)"><span aria-hidden="true" class="wp-block-cover__background has-background-dim has-background-gradient has-darko-to-primary-radial-gradual-gradient-background"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"layout":{"type":"flex","orientation":"vertical","justifyContent":"center"}} -->
<div class="wp-block-group"><!-- wp:navigation-overlay-close {"className":"ice-anim anim-flipY is-style-icecubo-navigation-overlay-close-circled","style":{"elements":{"link":{"color":{"text":"var:preset|color|white"}}}},"textColor":"white"} /-->

<!-- wp:navigation {"showSubmenuIcon":false,"submenuVisibility":"always","overlayMenu":"never","layout":{"type":"flex","orientation":"vertical","justifyContent":"center"}} /--></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover --></div>
<!-- /wp:group -->