<?php
// phpcs:ignore
if (! defined('ABSPATH') ) {
    exit;
}
/**
 * Title: Boxes with small gap and arrow link. Set as columns with cover background (Optionally add a cover image).
 * Description: Cover-backed columns with image blocks, action buttons, arrow-style links, with spacing, borders, and background styling. Use this pattern to organize related information into clear, scannable groups and help visitors explore each offering.
 * Slug: icecubo/boxes-with-small-gap-arrow-link
 * Categories: icecubo-box
 */
?>
<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"3px"}}}} -->
<div class="wp-block-columns"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:cover {"dimRatio":80,"overlayColor":"white-ice","minHeight":250,"isDark":false,"align":"center","textColor":"darko-down-bottom"} -->
<div class="wp-block-cover aligncenter is-light has-darko-down-bottom-color has-text-color" style="min-height:250px"><span aria-hidden="true" class="wp-block-cover__background has-white-ice-background-color has-background-dim-80 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:paragraph {"align":"center","style":{"spacing":{"margin":{"top":"var:preset|spacing|small"}}},"fontSize":"large"} -->
<p class="has-text-align-center has-large-font-size" style="margin-top:var(--wp--preset--spacing--small)">Lorem ipsum dolor</p>
<!-- /wp:paragraph -->

<!-- wp:image {"align":"center","aspectRatio":"3/2","scale":"cover","className":"is-style-rounded"} -->
<figure class="wp-block-image aligncenter is-style-rounded"><img alt="" style="aspect-ratio:3/2;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center">Tip: You can add an image to the parent cover block or remove its opacity.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"right"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|xxx-small","bottom":"0"}}}} -->
<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--xxx-small);margin-bottom:0"><!-- wp:button {"backgroundColor":"primary-dark","style":{"border":{"radius":"50%"},"spacing":{"padding":{"left":"10px","right":"10px","top":"3px","bottom":"3px"}}}} -->
<div class="wp-block-button"><a class="wp-block-button__link has-primary-dark-background-color has-background wp-element-button" href="#" style="border-radius:50%;padding-top:3px;padding-right:10px;padding-bottom:3px;padding-left:10px">→</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div></div>
<!-- /wp:cover --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:cover {"dimRatio":80,"overlayColor":"white-ice","minHeight":250,"isDark":false,"align":"center","textColor":"darko-down-bottom"} -->
<div class="wp-block-cover aligncenter is-light has-darko-down-bottom-color has-text-color" style="min-height:250px"><span aria-hidden="true" class="wp-block-cover__background has-white-ice-background-color has-background-dim-80 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:paragraph {"align":"center","style":{"spacing":{"margin":{"top":"var:preset|spacing|small"}}},"fontSize":"large"} -->
<p class="has-text-align-center has-large-font-size" style="margin-top:var(--wp--preset--spacing--small)">Lorem ipsum dolor</p>
<!-- /wp:paragraph -->

<!-- wp:image {"align":"center","aspectRatio":"3/2","scale":"cover","className":"is-style-rounded"} -->
<figure class="wp-block-image aligncenter is-style-rounded"><img alt="" style="aspect-ratio:3/2;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center">Tip: You can add an image to the parent cover block or remove its opacity.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"right"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|xxx-small","bottom":"0"}}}} -->
<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--xxx-small);margin-bottom:0"><!-- wp:button {"backgroundColor":"primary-dark","style":{"border":{"radius":"50%"},"spacing":{"padding":{"left":"10px","right":"10px","top":"3px","bottom":"3px"}}}} -->
<div class="wp-block-button"><a class="wp-block-button__link has-primary-dark-background-color has-background wp-element-button" href="#" style="border-radius:50%;padding-top:3px;padding-right:10px;padding-bottom:3px;padding-left:10px">→</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div></div>
<!-- /wp:cover --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->