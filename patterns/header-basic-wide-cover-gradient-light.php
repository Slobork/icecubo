<?php
// phpcs:ignore
if (! defined('ABSPATH') ) {
    exit;
}
/**
 * Title: Header: Spread elements: Logo - nav. Light background transit to transparent.
 * Description: A wide site header that spreads the logo and navigation over a light background that fades to transparent. Use this pattern to introduce the page’s main message and offering, then guide visitors toward a clear next step.
 * Slug: icecubo/header-basic-wide-cover-gradient-light
 * Categories: icecubo-header
 * Block Types: core/template-part/header
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|xxx-small"}}},"gradient":"primary-to-transparent-linear-gradual","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-primary-to-transparent-linear-gradual-gradient-background has-background" style="padding-top:var(--wp--preset--spacing--xxx-small)">
<!-- wp:pattern {"slug":"icecubo/header-basic-wide-construct-menu-light"} /-->
</div>
<!-- /wp:group -->