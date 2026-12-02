<?php
// phpcs:ignore
if (! defined('ABSPATH') ) {
    exit;
}
/**
 * Title: Byline.
 * Description: A post metadata or footer element arranged with the alignment and styling described in the title. Use this pattern to give readers context about the post’s author and publication details.
 * Slug: icecubo/post-byline-basic
 * Categories: hidden
 * Inserter: false
 */
?>
<!-- wp:group {"style":{"spacing":{"blockGap":".25rem"}},"layout":{"type":"flex"},"fontSize":"extra-small"} -->
<div class="wp-block-group has-extra-small-font-size"><!-- wp:post-date /-->

<!-- wp:paragraph -->
<p>·</p>
<!-- /wp:paragraph -->

<!-- wp:post-author {"showAvatar":false} /--></div>
<!-- /wp:group -->