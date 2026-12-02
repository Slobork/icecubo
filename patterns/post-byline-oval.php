<?php
// phpcs:ignore
if (! defined('ABSPATH') ) {
    exit;
}
/**
 * Title: Byline.
 * Description: A post metadata or footer element arranged with the alignment and styling described in the title. Use this pattern to give readers context about the post’s author and publication details.
 * Slug: icecubo/post-byline-oval
 * Categories: hidden
 * Inserter: false
 */
?>
<!-- wp:group {"style":{"spacing":{"blockGap":".25rem"},"elements":{"link":{"color":{"text":"var:preset|color|darko-down"}}}},"textColor":"darko-down","layout":{"type":"flex"},"fontSize":"extra-small"} -->
<div class="wp-block-group has-darko-down-color has-text-color has-link-color has-extra-small-font-size">
    <!-- wp:post-date {"backgroundColor":"white-ice","className":"is-style-icecubo-oval-post-byline"} /-->
    <!-- wp:paragraph -->
    <p>·</p>
    <!-- /wp:paragraph -->
    <!-- wp:post-author {"showAvatar":false,"backgroundColor":"white-ice","className":"is-style-icecubo-oval-post-byline"} /-->
</div>
<!-- /wp:group -->