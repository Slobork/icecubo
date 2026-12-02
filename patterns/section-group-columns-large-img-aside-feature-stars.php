<?php
// phpcs:ignore
if (! defined('ABSPATH') ) {
    exit;
}
/**
 * Title: Present a features in group. Columns with large image aside. Stars on the other side.
 * Description: A feature section with a large image, a two-column layout; supporting details follow the arrangement described in the title. Use this pattern to explain a key offering or benefit and lead visitors toward further details or action.
 * Slug: icecubo/section-group-columns-large-img-aside-feature-stars
 * Categories: icecubo-section
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|xxx-large","bottom":"var:preset|spacing|xxx-large","right":"var:preset|spacing|medium","left":"var:preset|spacing|medium"}}},"layout":{"inherit":true,"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--xxx-large);padding-right:var(--wp--preset--spacing--medium);padding-bottom:var(--wp--preset--spacing--xxx-large);padding-left:var(--wp--preset--spacing--medium)"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|x-large","left":"var:preset|spacing|x-large"},"margin":{"top":"0px","bottom":"0px"}}}} -->
<div class="wp-block-columns alignwide" style="margin-top:0px;margin-bottom:0px"><!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:cover {"url":"<?php echo esc_url(get_theme_file_uri()); ?>/assets/img/ice-orange-shaker.jpeg","dimRatio":0,"minHeight":680,"minHeightUnit":"px","contentPosition":"top center","isDark":false,"style":{"border":{"radius":"20px","width":"3px"}},"borderColor":"primary-dark"} -->
<div class="wp-block-cover is-light has-custom-content-position is-position-top-center has-border-color has-primary-dark-border-color" style="border-width:3px;border-radius:20px;min-height:680px"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url(get_theme_file_uri('/assets/img/ice-orange-shaker.jpeg')); ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container"><!-- wp:paragraph {"align":"center","placeholder":"Write title…","fontSize":"large"} -->
<p class="has-text-align-center has-large-font-size"></p>
<!-- /wp:paragraph --></div></div>
<!-- /wp:cover --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
<div class="wp-block-group"><!-- wp:group {"style":{"spacing":{"padding":{"top":"0px","bottom":"0px","left":"12px","right":"15px"}},"border":{"radius":"50%","width":"2px"},"elements":{"link":{"color":{"text":"var:preset|color|primary-dark"}}}},"textColor":"primary-dark","className":"is-style-default","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-default has-primary-dark-color has-text-color has-link-color" style="border-width:2px;border-radius:50%;padding-top:0px;padding-right:15px;padding-bottom:0px;padding-left:12px"><!-- wp:paragraph {"className":"is-style-default","fontSize":"large"} -->
<p class="is-style-default has-large-font-size">★</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|small"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"style":{"typography":{"fontStyle":"italic","fontWeight":"400"}},"fontSize":"large"} -->
<p class="has-large-font-size" style="font-style:italic;font-weight:400">Lorem ipsum sit amet</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Bibendum ut tristique et egestas quis. Nulla posuere sollicitudin aliquam ultrices. Consequat id porta nibh venenatis. Vitae purus faucibus ornare.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
<div class="wp-block-group"><!-- wp:group {"style":{"spacing":{"padding":{"top":"0px","bottom":"0px","left":"12px","right":"15px"}},"border":{"radius":"50%","width":"2px"},"elements":{"link":{"color":{"text":"var:preset|color|primary-dark"}}}},"textColor":"primary-dark","layout":{"type":"constrained"}} -->
<div class="wp-block-group has-primary-dark-color has-text-color has-link-color" style="border-width:2px;border-radius:50%;padding-top:0px;padding-right:15px;padding-bottom:0px;padding-left:12px"><!-- wp:paragraph {"className":"is-style-default","fontSize":"large"} -->
<p class="is-style-default has-large-font-size">★</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|small"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"style":{"typography":{"fontStyle":"italic","fontWeight":"400"}},"fontSize":"large"} -->
<p class="has-large-font-size" style="font-style:italic;font-weight:400">Nulla vitae lorem a neque</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-default"} -->
<p class="is-style-default">Lorem ipsum sit amet, consectetur a adipiscing. Nulla vitae lorem a neque imperdiet sagittis vivamus enim velit.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
<div class="wp-block-group"><!-- wp:group {"style":{"spacing":{"padding":{"top":"0px","bottom":"0px","left":"12px","right":"15px"}},"border":{"radius":"50%","width":"2px"},"elements":{"link":{"color":{"text":"var:preset|color|primary-dark"}}}},"textColor":"primary-dark","layout":{"type":"constrained"}} -->
<div class="wp-block-group has-primary-dark-color has-text-color has-link-color" style="border-width:2px;border-radius:50%;padding-top:0px;padding-right:15px;padding-bottom:0px;padding-left:12px"><!-- wp:paragraph {"className":"is-style-default","fontSize":"large"} -->
<p class="is-style-default has-large-font-size">★</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|small"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"style":{"typography":{"fontStyle":"italic","fontWeight":"400"}},"fontSize":"large"} -->
<p class="has-large-font-size" style="font-style:italic;font-weight:400">Aliquam id diam maecenas&nbsp;</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Bibendum ut tristique et egestas quis. Nulla posuere sollicitudin aliquam ultrices. Consequat id porta nibh venenatis. Vitae purus faucibus ornare</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->