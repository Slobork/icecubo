<?php
// phpcs:ignore
if (! defined('ABSPATH') ) {
    exit;
}
/**
 * Title: Common header group - Featured image at top.
 * Description: A post layout element combining the featured image with the placement and background treatment described in the title. Use this pattern to orient readers before the article and establish its title and featured imagery.
 * Slug: icecubo/post-header-basic-reverse
 * Categories: icecubo-post-header
 */
?>
<!-- wp:group {"style":{"spacing":{"margin":{"top":"0"},"blockGap":".25rem","padding":{"top":"var:preset|spacing|large","bottom":"var:preset|spacing|small"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="margin-top:0;padding-top:var(--wp--preset--spacing--large);padding-bottom:var(--wp--preset--spacing--small)">
    <!-- wp:post-featured-image {"aspectRatio":"auto","width":"","height":"350px"} /-->
    <!-- wp:post-title {"level":1,"style":{"spacing":{"margin":{"top":"var:preset|spacing|small"}}}} /-->
    <!-- wp:pattern {"slug":"icecubo/post-byline-oval"} /-->
</div>
<!-- /wp:group -->