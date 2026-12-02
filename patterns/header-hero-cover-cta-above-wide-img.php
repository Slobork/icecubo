<?php
// phpcs:ignore
if (! defined('ABSPATH') ) {
    exit;
}
/**
 * Title: Header With a Hero Section. Two columns CTA above wide image as placeholder.
 * Description: A hero with a two-column call to action above a wide image area. Use this pattern to introduce the page’s main message and offering, then guide visitors toward a clear next step.
 * Slug: icecubo/header-hero-cover-cta-above-wide-img
 * Categories: icecubo-headerhero
 * Block Types: core/template-part/header
 */
?>
<!-- wp:cover {"gradient":"darko-to-primary-linear-gradual","contentPosition":"center center","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|xxx-small","bottom":"var:preset|spacing|x-large"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull" style="padding-top:var(--wp--preset--spacing--xxx-small);padding-bottom:var(--wp--preset--spacing--x-large)"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-100 has-background-dim has-background-gradient has-darko-to-primary-linear-gradual-gradient-background"></span><div class="wp-block-cover__inner-container">
<!-- wp:pattern {"slug":"icecubo/header-basic-wide-construct-menu-dark"} /-->
<!-- wp:group {"align":"full","className":"is-light","style":{"spacing":{"padding":{"top":"var:preset|spacing|medium"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-light" style="padding-top:var(--wp--preset--spacing--medium)"><!-- wp:group {"align":"wide","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|xxx-large"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignwide" style="margin-bottom:var(--wp--preset--spacing--xxx-large)"><!-- wp:columns {"align":"full","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|xx-large","left":"var:preset|spacing|xx-large"}}}} -->
<div class="wp-block-columns alignfull"><!-- wp:column {"verticalAlignment":"top","width":"65%","style":{"spacing":{"blockGap":"var:preset|spacing|xx-large"}}} -->
<div class="wp-block-column is-vertically-aligned-top" style="flex-basis:65%"><!-- wp:heading {"className":"is-style-icecubo-accent-text-huge-2","textColor":"highlight-2","fontSize":"xxxxl"} -->
<h2 class="wp-block-heading is-style-icecubo-accent-text-huge-2 has-highlight-2-color has-text-color has-xxxxl-font-size">IceCubo WordPress Theme<br></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"highlight-3","fontSize":"large"} -->
<p class="has-highlight-3-color has-text-color has-large-font-size">A block-based WordPress theme. Use it as a starting point, just like adding ice to the glass, then pour it over to create thrilling Websites!<br></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|medium"}}}} -->
<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--medium)"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button">Start now →</a></div>
<!-- /wp:button -->

<!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button">Learn more →</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:paragraph {"textColor":"white","fontSize":"medium"} -->
<p class="has-white-color has-text-color has-medium-font-size">Lorem ipsum dolor sit amet, consectetur adipiscing elit</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"35%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:35%"><!-- wp:group {"style":{"spacing":{"blockGap":"5px"}},"layout":{"type":"constrained","justifyContent":"left"}} -->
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