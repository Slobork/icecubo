<?php
// phpcs:ignore
if (! defined('ABSPATH') ) {
    exit;
}
/**
 * Title: Header: Spread elements: Logo - nav. Transit background from dark to primary color.
 * Description: A wide site header that spreads the logo and navigation over a gradient background transitioning from dark to primary colors. Use this pattern to introduce the page’s main message and offering, then guide visitors toward a clear next step.
 * Slug: icecubo/header-basic-wide-cover-gradient
 * Categories: icecubo-header
 * Block Types: core/template-part/header
 */
?>
<!-- wp:group {"align":"full","className":"has-darko-to-primary-linear-gradual-background has-background","style":{"spacing":{"padding":{"top":"var:preset|spacing|xxx-small"}}},"gradient":"darko-to-primary-linear-gradual","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-darko-to-primary-linear-gradual-background has-background has-darko-to-primary-linear-gradual-gradient-background" style="padding-top:var(--wp--preset--spacing--xxx-small)">
<!-- wp:pattern {"slug":"icecubo/header-basic-wide-construct-menu-dark"} /-->
</div>
<!-- /wp:group -->