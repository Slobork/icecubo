<?php
// phpcs:ignore
if (! defined('ABSPATH') ) {
    exit;
}
/**
 * Title: Group with fading background.
 * Description: A post layout element combining the featured image with the placement and background treatment described in the title. Use this pattern to orient readers before the article and establish its title and featured imagery.
 * Slug: icecubo/post-header-group-fading-bg-title-byline-featured-img
 * Categories: icecubo-post-header
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|medium"},"blockGap":"var:preset|spacing|small"}},"gradient":"primary-to-transparent-rushly-radial","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-primary-to-transparent-rushly-radial-gradient-background has-background" style="padding-top:var(--wp--preset--spacing--medium)"><!-- wp:post-title {"level":1,"style":{"spacing":{"margin":{"top":"var:preset|spacing|small"}}}} /-->

    <!-- wp:pattern {"slug":"icecubo/post-byline-oval"} /-->

<!-- wp:post-featured-image {"aspectRatio":"auto","height":"50vh"} /--></div>
<!-- /wp:group -->