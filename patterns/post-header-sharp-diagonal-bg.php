<?php
// phpcs:ignore
if (! defined('ABSPATH') ) {
    exit;
}
/**
 * Title: Group with sharp diagonal background - primary color.
 * Description: A post layout element combining the featured image with the placement and background treatment described in the title. Use this pattern to orient readers before the article and establish its title and featured imagery.
 * Slug: icecubo/post-header-group-sharp-diagonal-bg
 * Categories: icecubo-post-header
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|medium"},"blockGap":"var:preset|spacing|small"},"dimensions":{"minHeight":"900px"}},"gradient":"primary-to-transparent-linear-sharp-corner","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-primary-to-transparent-linear-sharp-corner-gradient-background has-background" style="min-height:900px;padding-top:var(--wp--preset--spacing--medium)"><!-- wp:post-title {"level":1,"style":{"spacing":{"margin":{"top":"var:preset|spacing|small"}}}} /-->

<!-- wp:group {"style":{"spacing":{"blockGap":"0.75rem"},"elements":{"link":{"color":{"text":"var:preset|color|darko-down"}}}},"textColor":"darko-down","layout":{"type":"flex"},"fontSize":"extra-small"} -->
<div class="wp-block-group has-darko-down-color has-text-color has-link-color has-extra-small-font-size"><!-- wp:post-date {"backgroundColor":"white-ice","className":"is-style-icecubo-oval-post-byline"} /-->

<!-- wp:post-author {"showAvatar":false,"backgroundColor":"white-ice","className":"is-style-icecubo-oval-post-byline"} /--></div>
<!-- /wp:group -->


<!-- wp:post-featured-image {"aspectRatio":"auto","height":"50vh"} /--></div>
<!-- /wp:group -->