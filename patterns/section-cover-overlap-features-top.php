<?php
// phpcs:ignore
if (! defined('ABSPATH') ) {
    exit;
}
/**
 * Title: Cover - Overlapping section, features at the top.
 * Description: A section using image or cover blocks, with overlap, alignment, and background styling. Use this pattern to explain a key offering or benefit and lead visitors toward further details or action.
 * Slug: icecubo/section-cover-overlap-features-top
 * Categories: icecubo-section
 */
?>
<!-- wp:cover {"minHeightUnit":"px","gradient":"primary-transparent-sharp-stack","align":"full","style":{"spacing":{"blockGap":"0","padding":{"top":"var:preset|spacing|xxx-large","bottom":"3rem"}},"color":{"duotone":"unset"}},"layout":{"type":"default"}} -->
<div class="wp-block-cover alignfull" style="padding-top:var(--wp--preset--spacing--xxx-large);padding-bottom:3rem"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-100 has-background-dim has-background-gradient has-primary-transparent-sharp-stack-gradient-background"></span><div class="wp-block-cover__inner-container">
<!-- wp:group {"lock":{"remove":true,"move":true},"style":{"position":{"type":""}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group">
<!-- wp:pattern {"slug":"icecubo/features-basic-bg"} /-->
</div>
<!-- /wp:group -->

<!-- wp:group {"lock":{"remove":true,"move":true},"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:cover {"overlayColor":"primary-light","minHeight":100,"isDark":false,"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|xx-large","bottom":"var:preset|spacing|xx-large"}},"border":{"radius":"20px"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignwide is-light" style="border-radius:20px;padding-top:var(--wp--preset--spacing--xx-large);padding-bottom:var(--wp--preset--spacing--xx-large);min-height:100px"><span aria-hidden="true" class="wp-block-cover__background has-primary-light-background-color has-background-dim-100 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:heading {"textAlign":"center","style":{"spacing":{"margin":{"top":"0"}}}} -->
<h2 class="wp-block-heading has-text-align-center" style="margin-top:0">Note: Background's Overlapping Point Depends on the Content Height. Still, the Overlapping Point Can Be Trimmed by Adjusting the Padding on the Wrapper Cover Block.</h2>
<!-- /wp:heading --></div></div>
<!-- /wp:cover --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->