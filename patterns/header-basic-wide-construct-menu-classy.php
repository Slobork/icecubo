<?php
// phpcs:ignore
if (! defined('ABSPATH') ) {
    exit;
}
/**
 * Title: Header inner: Spread elements: Logo - nav (Classy menu color).
 * Description: A site header centered on the logo and navigation, with the menu alignment and visual treatment described in the title. Use this pattern to identify the site and give visitors clear access to its main navigation.
 * Slug: icecubo/header-basic-wide-construct-menu-classy
 * Categories: hidden
 */
?>
<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|xxx-small"}},"layout":{"type":"flex","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|xx-small"}},"layout":{"type":"flex"}} -->
<div class="wp-block-group"><!-- wp:site-logo {"width":60} /-->

<!-- wp:group -->
<div class="wp-block-group"><!-- wp:site-title {"level":0,"fontSize":"large"} /-->

<!-- wp:site-tagline {"style":{"spacing":{"margin":{"top":"0"}}}} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:navigation {"textColor":"classy-3","overlayBackgroundColor":"classy-3","overlayTextColor":"tint-very-light-1","className":"is-style-icecubo-nav-hovers-standard ice-submenu-shade-mild ice-hover-transit-from-center ice-hov-slow ice-submenu-anim-pushRight ice-modal-button-round","style":{"spacing":{"margin":{"top":"0"},"blockGap":"var:preset|spacing|small"}},"layout":{"type":"flex","setCascadingProperties":true,"justifyContent":"right","orientation":"horizontal","flexWrap":"nowrap"}} /--></div>
<!-- /wp:group -->