<?php
// phpcs:ignore
if (! defined('ABSPATH') ) {
    exit;
}
/**
 * Title: Common header group - Featured image at bottom.
 * Description: A post layout element combining the featured image with the placement and background treatment described in the title. Use this pattern to orient readers before the article and establish its title and featured imagery.
 * Slug: icecubo/post-header-basic
 * Categories: icecubo-post-header
 */
?>
<!-- wp:group {"style":{"spacing":{"padding":{"bottom":"var:preset|spacing|small"},"blockGap":"var:preset|spacing|xxx-small"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="padding-bottom:var(--wp--preset--spacing--small)">
    <!-- wp:pattern {"slug":"icecubo/breadcrumbs"} /-->
    <!-- wp:post-title {"level":1} /-->
    <!-- wp:pattern {"slug":"icecubo/post-byline-oval"} /-->
    <!-- wp:post-featured-image {"aspectRatio":"auto","width":"","height":"350px"} /-->
</div>
<!-- /wp:group -->