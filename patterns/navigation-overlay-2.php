<?php
// phpcs:ignore
if (! defined('ABSPATH') ) {
    exit;
}
/**
 * Title: Dark with Sub-menus Hidden. Border on the Left and Bottom. Aligned Right.
 * Description: A dark navigation overlay with a vertically stacked, right-aligned menu, hidden submenus, and a fade-in entrance. A border accents the left and bottom edges. Use this pattern to give visitors a focused overlay menu for navigating the site on mobile or desktop.
 * Slug: icecubo/navigation-overlay-2
 * Categories: icecubo-navigation-overlay
 * Block Types: core/template-part/navigation-overlay
 */
?>
<!-- wp:group {"metadata":{"patternName":"icecubo/navigation-overlay-2","name":"Dark with Sub-menus Hidden. Border on the Left and Bottom. Aligned Right.","categories":["icecubo-navigation-overlay"]},"style":{"elements":{"link":{"color":{"text":"var:preset|color|primary-light"}}},"border":{"radius":{"bottomLeft":"30%","bottomRight":"2px"},"bottom":{"width":"4px"},"top":[],"right":[],"left":{"width":"3px"}},"spacing":{"padding":{"bottom":"var:preset|spacing|x-large"}}},"backgroundColor":"darko-transit","textColor":"primary-light","layout":{"type":"flex","orientation":"vertical","justifyContent":"right","verticalAlignment":"center"}} -->
<div class="wp-block-group has-primary-light-color has-darko-transit-background-color has-text-color has-background has-link-color" style="border-bottom-left-radius:30%;border-bottom-right-radius:2px;border-bottom-width:4px;border-left-width:3px;padding-bottom:var(--wp--preset--spacing--x-large)"><!-- wp:navigation-overlay-close {"className":"is-style-icecubo-navigation-overlay-close-circled ice-anim anim-scale-in-hor-center","style":{"layout":{"selfStretch":"fit","flexSize":null},"elements":{"link":{"color":{"text":"var:preset|color|primary-light"}}}},"textColor":"primary-light"} /-->

<!-- wp:navigation {"submenuVisibility":"click","overlayMenu":"never","overlayBackgroundColor":"darko","overlayTextColor":"primary-light","className":"ice-anim anim-fadeIn slow del025","style":{"css":"\u0026 \u003e ul \u003e li \u003e ul {left: -50% !important; right: -50% !important;}\n\u0026 ul.wp-block-navigation__submenu-container {border-radius: 20px;}"},"layout":{"type":"flex","orientation":"vertical"}} /--></div>
<!-- /wp:group -->