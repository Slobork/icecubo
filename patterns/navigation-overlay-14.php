<?php
// phpcs:ignore
if (! defined('ABSPATH') ) {
    exit;
}
/**
 * Title: Gradient Background with Scaling Animation from the Top. Aligned center.
 * Description: A centered vertical navigation overlay that scales in from the top over a radial gradient, with a rounded lower edge and outlined sides. Use this pattern to give visitors a focused overlay menu for navigating the site on mobile or desktop.
 * Slug: icecubo/navigation-overlay-14
 * Categories: icecubo-navigation-overlay
 * Block Types: core/template-part/navigation-overlay
 */
?>
<!-- wp:group {"metadata":{"patternName":"icecubo/navigation-overlay-14","name":"Gradient Background with Scaling Animation from the Top. Aligned center.","categories":["icecubo-navigation-overlay"]},"className":"ice-anim anim-scale-in-top del025","style":{"border":{"radius":{"topLeft":"0px","topRight":"0px","bottomLeft":"20%","bottomRight":"20%"},"bottom":{"color":"var:preset|color|generic-1","width":"5px"},"top":{},"right":{"color":"var:preset|color|generic-1","width":"3px"},"left":{"color":"var:preset|color|generic-1","width":"3px"}},"spacing":{"padding":{"top":"var:preset|spacing|0","bottom":"var:preset|spacing|0","left":"var:preset|spacing|0","right":"var:preset|spacing|0"}}},"backgroundColor":"generic-1","layout":{"type":"flex","orientation":"vertical","flexWrap":"wrap"}} -->
<div class="wp-block-group ice-anim anim-scale-in-top del025 has-generic-1-background-color has-background" style="border-top-left-radius:0px;border-top-right-radius:0px;border-bottom-left-radius:20%;border-bottom-right-radius:20%;border-right-color:var(--wp--preset--color--generic-1);border-right-width:3px;border-bottom-color:var(--wp--preset--color--generic-1);border-bottom-width:5px;border-left-color:var(--wp--preset--color--generic-1);border-left-width:3px;padding-top:var(--wp--preset--spacing--0);padding-right:var(--wp--preset--spacing--0);padding-bottom:var(--wp--preset--spacing--0);padding-left:var(--wp--preset--spacing--0)"><!-- wp:cover {"dimRatio":50,"isUserOverlayColor":true,"gradient":"radial-transparent-to-matching","contentPosition":"center center","isDark":false,"style":{"spacing":{"margin":{"top":"var:preset|spacing|0","bottom":"var:preset|spacing|0"},"padding":{"bottom":"var:preset|spacing|medium"}},"css":"width:100%; border-radius: inherit;"},"layout":{"type":"default"}} -->
<div class="wp-block-cover is-light has-custom-css" style="margin-top:var(--wp--preset--spacing--0);margin-bottom:var(--wp--preset--spacing--0);padding-bottom:var(--wp--preset--spacing--medium)"><span aria-hidden="true" class="wp-block-cover__background has-background-dim has-background-gradient has-radial-transparent-to-matching-gradient-background"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"layout":{"type":"flex","orientation":"vertical","justifyContent":"center"}} -->
<div class="wp-block-group"><!-- wp:navigation-overlay-close {"className":"ice-anim anim-scale-in-ver-center is-style-icecubo-navigation-overlay-close-circled"} /-->

<!-- wp:navigation {"showSubmenuIcon":false,"submenuVisibility":"always","overlayMenu":"never","layout":{"type":"flex","orientation":"vertical","justifyContent":"center"}} /--></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover --></div>
<!-- /wp:group -->