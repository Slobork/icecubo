<?php
// phpcs:ignore
if (! defined('ABSPATH') ) {
    exit;
}
/**
 * Title: Testimonial in the box (with image).
 * Description: A testimonial layout with an image and a quote block, arranged with the image and quote placement described in the title. Use this pattern to showcase customer feedback and build confidence in the service or product.
 * Slug: icecubo/testimonials-box-with-image
 * Categories: icecubo-testimonials
 */
?>
<!-- wp:group {"metadata":{"categories":["icecubo-testimonials"],"patternName":"icecubo/testimonials-box-with-image","name":"Testimonial in the box (with image)."},"style":{"elements":{"link":{"color":{"text":"var:preset|color|darko-down"}}},"spacing":{"padding":{"right":"var:preset|spacing|medium","left":"var:preset|spacing|medium","top":"var:preset|spacing|medium","bottom":"var:preset|spacing|medium"},"blockGap":"var:preset|spacing|small"}},"backgroundColor":"white-ice","textColor":"darko-down"} -->
<div class="wp-block-group has-darko-down-color has-white-ice-background-color has-text-color has-background has-link-color" style="padding-top:var(--wp--preset--spacing--medium);padding-right:var(--wp--preset--spacing--medium);padding-bottom:var(--wp--preset--spacing--medium);padding-left:var(--wp--preset--spacing--medium)"><!-- wp:image {"aspectRatio":"3/2","scale":"cover","className":"is-style-default"} -->
<figure class="wp-block-image is-style-default"><img alt="" style="aspect-ratio:3/2;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"align":"center","style":{"elements":{"link":{"color":{"text":"#ffb71c"}}},"color":{"text":"#ffb71c"},"layout":{"selfStretch":"fit","flexSize":null}}} -->
<p class="has-text-align-center has-text-color has-link-color" style="color:#ffb71c">★★★★★</p>
<!-- /wp:paragraph -->

<!-- wp:quote {"className":"is-style-plain"} -->
<blockquote class="wp-block-quote is-style-plain"><!-- wp:paragraph {"className":"is-style-default"} -->
<p class="is-style-default">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Viverra justo nec ultrices dui sapien. Bibendum ut tristique et egestas quis. Nulla posuere sollicitudin aliquam ultrices. Consequat id porta nibh venenatis. Vitae purus faucibus ornare suspendisse sed nisi. Pharetra pharetra massa massa ultricies mi quis hendrerit. </p>
<!-- /wp:paragraph --></blockquote>
<!-- /wp:quote -->

<!-- wp:paragraph {"align":"center","className":"is-style-default","fontSize":"extra-small"} -->
<p class="has-text-align-center is-style-default has-extra-small-font-size"><strong>— John Doe, Founder</strong></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->