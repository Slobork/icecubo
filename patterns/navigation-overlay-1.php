<?php
// phpcs:ignore
if (! defined('ABSPATH') ) {
    exit;
}
/**
 * Title: Light with Sub-menus Hidden. Aligned Left.
 * Description: A light navigation overlay with a vertically stacked, left-aligned menu, hidden submenus, and a fade-in entrance. It includes a close control and subtle curved edge. Use this pattern to give visitors a focused overlay menu for navigating the site on mobile or desktop.
 * Slug: icecubo/navigation-overlay-1
 * Categories: icecubo-navigation-overlay
 * Block Types: core/template-part/navigation-overlay
 */
?>
<!-- wp:group {"metadata":{"patternName":"icecubo/navigation-overlay-1","name":"Light with Sub-menus Hidden. Aligned Left.","categories":["icecubo-navigation-overlay"]},"className":"has-darko-color has-primary-light-background-color has-text-color has-background has-link-color","style":{"shadow":"12px 12px 50px rgba(0, 0, 0, 0.4)","spacing":{"margin":{"bottom":"var:preset|spacing|xx-small"}}}} -->
<div class="wp-block-group has-darko-color has-primary-light-background-color has-text-color has-background has-link-color" style="margin-bottom:var(--wp--preset--spacing--xx-small);box-shadow:12px 12px 50px rgba(0, 0, 0, 0.4)"><!-- wp:navigation-overlay-close {"className":"is-style-icecubo-navigation-overlay-close-circled ice-anim anim-scale-in-hor-center","style":{"layout":{"selfStretch":"fit","flexSize":null}}} /-->

<!-- wp:navigation {"submenuVisibility":"click","overlayMenu":"never","overlayBackgroundColor":"tint-1","className":"ice-anim anim-fadeIn slow","style":{"css":"\u0026 \u003e ul \u003e li \u003e ul {left: -50% !important; right: -50% !important;}\n\u0026 ul.wp-block-navigation__submenu-container {border-radius: 20px;}"},"layout":{"type":"flex","orientation":"vertical"}} /--></div>
<!-- /wp:group -->