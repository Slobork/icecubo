<?php
// phpcs:ignore
if (! defined('ABSPATH') ) {
    exit;
}
/**
 * Title: Two columns CTA above wide image as placeholder.
 * Description: An image-led header layout with a prominent image or cover area, a headline, call-to-action buttons. Use this pattern to make the page’s main message and offering clear and guide visitors toward an action.
 * Slug: icecubo/hero-two-columns-cta-above-wide-img
 * Categories: icecubo-hero
 */
?>
<!-- wp:cover {"gradient":"darko-to-primary-linear-gradual","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|xxx-large","bottom":"var:preset|spacing|x-large"},"margin":{"top":"0","bottom":"0"}}}} -->
<div class="wp-block-cover alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--xxx-large);padding-bottom:var(--wp--preset--spacing--x-large)"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-100 has-background-dim has-background-gradient has-darko-to-primary-linear-gradual-gradient-background"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"align":"full","className":"is-light","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-light"><!-- wp:group {"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|xxx-large"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="margin-bottom:var(--wp--preset--spacing--xxx-large)"><!-- wp:columns {"verticalAlignment":"center","align":"full"} -->
<div class="wp-block-columns alignfull are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"65%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:65%"><!-- wp:heading {"textColor":"highlight-2"} -->
<h2 class="wp-block-heading has-highlight-2-color has-text-color"></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"highlight-3"} -->
<p class="has-highlight-3-color has-text-color"><strong>Lorem ipsum dolor sit amet</strong></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button /-->

<!-- wp:button /--></div>
<!-- /wp:buttons -->

<!-- wp:paragraph {"textColor":"white","fontSize":"extra-small"} -->
<p class="has-white-color has-text-color has-extra-small-font-size">Lorem ipsum dolor sit amet, consectetur adipiscing elit</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"35%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:35%">
<!-- wp:group {"style":{"spacing":{"blockGap":"5px"}},"layout":{"type":"constrained","justifyContent":"left"}} -->
<div class="wp-block-group"><!-- wp:paragraph -->
<p><strong>Nunc egestas</strong></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Nullam tincidunt adipiscing enim. Morbi nec metus.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"5px"}},"layout":{"type":"constrained","justifyContent":"left"}} -->
<div class="wp-block-group"><!-- wp:paragraph -->
<p><strong>Nunc egestas</strong></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Nullam tincidunt adipiscing enim. Morbi nec metus.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"5px"}},"layout":{"type":"constrained","justifyContent":"left"}} -->
<div class="wp-block-group"><!-- wp:paragraph -->
<p><strong>Nunc egestas</strong></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Nullam tincidunt adipiscing enim. Morbi nec metus.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:image {"align":"wide"} -->
<figure class="wp-block-image alignwide"><img alt=""/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->