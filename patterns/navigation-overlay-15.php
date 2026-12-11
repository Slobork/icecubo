<?php
// phpcs:ignore
if (! defined('ABSPATH') ) {
    exit;
}
/**
 * Title: Generic Background Color with Sub-menus Hidden. Curved at the Bottom Left. Aligned Right.
 * Description: A right-aligned vertical navigation overlay with hidden submenus and a fade-in entrance. Its generic-color background has a curved lower-left edge and contrasting borders. Use this pattern to give visitors a focused overlay menu for navigating the site on mobile or desktop.
 * Slug: icecubo/navigation-overlay-15
 * Categories: icecubo-navigation-overlay
 * Block Types: core/template-part/navigation-overlay
 */
?>
<!-- wp:group {"metadata":{"patternName":"icecubo/navigation-overlay-15","name":"Generic Background Color with Sub-menus Hidden. Curved at the Bottom Left. Aligned Right.","categories":["icecubo-navigation-overlay"]},"style":{"elements":{"link":{"color":{"text":"var:preset|color|darko"}}},"border":{"radius":{"bottomLeft":"30%","bottomRight":"0px"},"left":{"color":"var:preset|color|generic-1","width":"6px"},"bottom":{"color":"var:preset|color|shade-3","width":"5px"}},"spacing":{"padding":{"bottom":"var:preset|spacing|large"}}},"backgroundColor":"generic-2","textColor":"darko","layout":{"type":"flex","orientation":"vertical","justifyContent":"right","verticalAlignment":"center"}} -->
<div class="wp-block-group has-darko-color has-generic-2-background-color has-text-color has-background has-link-color" style="border-bottom-left-radius:30%;border-bottom-right-radius:0px;border-bottom-color:var(--wp--preset--color--shade-3);border-bottom-width:5px;border-left-color:var(--wp--preset--color--generic-1);border-left-width:6px;padding-bottom:var(--wp--preset--spacing--large)"><!-- wp:navigation-overlay-close {"className":"is-style-icecubo-navigation-overlay-close-circled ice-anim anim-scale-in-hor-center","style":{"layout":{"selfStretch":"fit","flexSize":null}}} /-->

<!-- wp:navigation {"submenuVisibility":"click","overlayMenu":"never","overlayBackgroundColor":"tint-1","className":"ice-anim anim-fadeIn slow","style":{"css":"\u0026 \u003e ul \u003e li \u003e ul {left: -50% !important; right: -50% !important;}\n\u0026 ul.wp-block-navigation__submenu-container { border-radius: 20px;}"},"layout":{"type":"flex","orientation":"vertical"}} /--></div>
<!-- /wp:group -->