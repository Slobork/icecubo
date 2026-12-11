<?php
// phpcs:ignore
if (! defined('ABSPATH') ) {
    exit;
}
/**
 * Title: Posts wrapped in a group. Accent byline and terms.
 * Description: A post-query layout showing featured images, post titles in the arrangement described by the title. Use this pattern to surface relevant posts and make it easier for readers to discover more articles.
 * Slug: icecubo/query-division-one-accent-byline-terms
 * Categories: icecubo-query-division-one
 */
?>
<!-- wp:group {"metadata":{"categories":["icecubo-query-division-one"],"patternName":"icecubo/query-division-one-accent-byline-terms","name":"Posts wrapped in a group. Accent byline and terms."},"style":{"spacing":{"margin":{"top":"var:preset|spacing|xxx-large"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--xxx-large)"><!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:paragraph {"className":"is-style-icecubo-tearbox-left-p","style":{"spacing":{"margin":{"right":"0","left":"0","bottom":"var:preset|spacing|large"}}},"backgroundColor":"primary","textColor":"darko"} -->
<p class="is-style-icecubo-tearbox-left-p has-darko-color has-primary-background-color has-text-color has-background" style="margin-right:0;margin-bottom:var(--wp--preset--spacing--large);margin-left:0">TECHNOLOGY</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:query {"queryId":0,"query":{"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"exclude","type":"constrained","inherit":false,"perPage":"3"},"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-query alignwide"><!-- wp:post-template {"className":"is-style-default","layout":{"type":"grid","columnCount":3}} -->
<!-- wp:group {"className":"is-style-default","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|xx-large"}},"border":{"radius":"3px","width":"3px"},"elements":{"link":{"color":{"text":"var:preset|color|primary"}}}},"backgroundColor":"white","textColor":"darko-down-bottom","borderColor":"white-ice","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-default has-border-color has-white-ice-border-color has-darko-down-bottom-color has-white-background-color has-text-color has-background has-link-color" style="border-width:3px;border-radius:3px;margin-bottom:var(--wp--preset--spacing--xx-large)"><!-- wp:post-title {"isLink":true,"style":{"spacing":{"margin":{"top":"var:preset|spacing|medium"}}},"fontSize":"large"} /-->

<!-- wp:group {"style":{"spacing":{"blockGap":".25rem"}},"fontSize":"extra-small","layout":{"type":"flex","justifyContent":"space-between","orientation":"horizontal","verticalAlignment":"center","flexWrap":"nowrap"}} -->
<div class="wp-block-group has-extra-small-font-size"><!-- wp:post-date {"textAlign":"center","className":"is-style-icecubo-oval-post-byline","style":{"layout":{"selfStretch":"fill","flexSize":null}},"backgroundColor":"white-ice"} /-->

<!-- wp:post-author {"textAlign":"center","showAvatar":false,"className":"is-style-icecubo-oval-post-byline","style":{"layout":{"selfStretch":"fill","flexSize":null}},"backgroundColor":"white-ice"} /--></div>
<!-- /wp:group -->

<!-- wp:post-featured-image {"isLink":true,"height":"120px","style":{"border":{"width":"4px"}}} /-->

<!-- wp:post-excerpt {"showMoreOnNewLine":false,"excerptLength":20} /-->

<!-- wp:group {"className":"has-extra-small-font-size is-style-default","style":{"spacing":{"blockGap":".5rem"},"fontSize":"extra-small"},"layout":{"type":"flex","justifyContent":"left","flexWrap":"nowrap"}} -->
<div class="wp-block-group has-extra-small-font-size is-style-default"><!-- wp:post-terms {"term":"category","textAlign":"center","separator":"  ","className":"is-style-icecubo-oval-post-byline","style":{"layout":{"selfStretch":"fill","flexSize":null}},"backgroundColor":"white-ice"} /-->

<!-- wp:post-terms {"term":"post_tag","textAlign":"center","separator":" ","className":"is-style-icecubo-oval-post-byline","style":{"layout":{"selfStretch":"fill","flexSize":null}},"backgroundColor":"white-ice"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query -->

<!-- wp:paragraph {"align":"right"} -->
<p class="has-text-align-right">See more from <a href="#">TECHNOLOGY</a> →</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->