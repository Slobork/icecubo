<?php
// phpcs:ignore
if (! defined('ABSPATH') ) {
    exit;
}
/**
 * Title: 404 error content (2 columns).
 * Slug: icecubo/404-2columns
 * Description: A 404 error page with two columns, one for the error message and one for a search form. Use this pattern to help visitors recover from a missing page and continue browsing or search the site.
 * Categories: icecubo-404
 */
?>
<!-- wp:group {"layout":{"type":"constrained"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"is-style-icecubo-text-subtitle","style":{"elements":{"link":{"color":{"text":"var:preset|color|handle-contrast-6"}}}},"textColor":"handle-contrast-6","fontSize":"large"} -->
<p class="is-style-icecubo-text-subtitle has-handle-contrast-6-color has-text-color has-link-color has-large-font-size">SORRY, YOU'VE HIT AN ERROR</p>
<!-- /wp:paragraph -->
<!-- wp:columns -->
<div class="wp-block-columns"><!-- wp:column {"style":{"spacing":{"blockGap":"var:preset|spacing|xxx-small"}}} -->
<div class="wp-block-column">

<!-- wp:heading {"level":1,"fontSize":"xl"} -->
<h1 class="wp-block-heading has-xl-font-size">PAGE NOT FOUND</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"right","style":{"typography":{"fontSize":"9rem","writingMode":"vertical-rl"},"spacing":{"margin":{"top":"var:preset|spacing|small"}}}} -->
<p class="has-text-align-right" style="margin-top:var(--wp--preset--spacing--small);font-size:9rem;writing-mode:vertical-rl">404</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:paragraph -->
<p>Oops, the page you are looking for does not exist or is no longer available. Please use the search form below to find your way out from here.</p>
<!-- /wp:paragraph -->

<!-- wp:search {"showLabel":false,"placeholder":"Search...","width":80,"widthUnit":"%","buttonText":"Search"} /--></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->