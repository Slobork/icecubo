<?php
// phpcs:ignore
if (! defined('ABSPATH') ) {
    exit;
}
/**
 * Title: Present a features in group. Columns with large image aside. CTA on the top and descriptions with star.
 * Description: A feature section with a large image, an action button, a two-column layout; supporting details follow the arrangement described in the title. Use this pattern to structure supporting page content so visitors can understand the offering and find relevant details.
 * Slug: icecubo/section-group-columns-large-img-aside-top-cta-feature-stars
 * Categories: icecubo-section
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0px","bottom":"0px"},"padding":{"top":"var:preset|spacing|xxx-large","bottom":"var:preset|spacing|xxx-large","right":"var:preset|spacing|medium","left":"var:preset|spacing|medium"}}},"backgroundColor":"tertiary","className":"is-style-default","layout":{"inherit":true,"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-default has-tertiary-background-color has-background" style="margin-top:0px;margin-bottom:0px;padding-top:var(--wp--preset--spacing--xxx-large);padding-right:var(--wp--preset--spacing--medium);padding-bottom:var(--wp--preset--spacing--xxx-large);padding-left:var(--wp--preset--spacing--medium)"><!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|x-large","left":"var:preset|spacing|x-large"},"margin":{"top":"0px","bottom":"0px"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center" style="margin-top:0px;margin-bottom:0px"><!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:group -->
<div class="wp-block-group"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|small"}},"layout":{"type":"constrained","justifyContent":"left"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"align":"center","style":{"spacing":{"padding":{"top":"10px","bottom":"10px","left":"var:preset|spacing|xx-small","right":"var:preset|spacing|xx-small"}},"typography":{"fontStyle":"normal","fontWeight":"700"},"elements":{"link":{"color":{"text":"var:preset|color|white"}}}},"backgroundColor":"primary","textColor":"white","className":"is-style-icecubo-highlight-p","fontSize":"small"} -->
<p class="has-text-align-center is-style-icecubo-highlight-p has-white-color has-primary-background-color has-text-color has-background has-link-color has-small-font-size" style="padding-top:10px;padding-right:var(--wp--preset--spacing--xx-small);padding-bottom:10px;padding-left:var(--wp--preset--spacing--xx-small);font-style:normal;font-weight:700">Built with IceCubo</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"style":{"spacing":{"margin":{"top":"var:preset|spacing|large","bottom":"var:preset|spacing|large"}}},"className":"is-style-icecubo-accent-text-huge-2"} -->
<h2 class="wp-block-heading is-style-icecubo-accent-text-huge-2" style="margin-top:var(--wp--preset--spacing--large);margin-bottom:var(--wp--preset--spacing--large)">Lorem ipsum dolor sit amet, consectetur adipiscing elit.</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button {"textColor":"white","gradient":"darko-to-primary-radial-gradual","width":50,"style":{"elements":{"link":{"color":{"text":"var:preset|color|white"}}}},"className":"is-style-icecubo-highlight-up-button"} -->
<div class="wp-block-button has-custom-width wp-block-button__width-50 is-style-icecubo-highlight-up-button"><a class="wp-block-button__link has-white-color has-darko-to-primary-radial-gradual-gradient-background has-text-color has-background has-link-color wp-element-button">Get Started Today</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:separator {"style":{"spacing":{"margin":{"top":"var:preset|spacing|large","bottom":"var:preset|spacing|large"}}},"backgroundColor":"tint-6","className":"is-style-wide"} -->
<hr class="wp-block-separator has-text-color has-tint-6-color has-alpha-channel-opacity has-tint-6-background-color has-background is-style-wide" style="margin-top:var(--wp--preset--spacing--large);margin-bottom:var(--wp--preset--spacing--large)"/>
<!-- /wp:separator -->

<!-- wp:columns -->
<div class="wp-block-columns"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|small"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"textColor":"primary","fontSize":"large"} -->
<p class="has-primary-color has-text-color has-large-font-size">★</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Bibendum ut tristique et egestas quis. Nulla posuere sollicitudin aliquam ultrices. Consequat id porta nibh venenatis. Vitae purus faucibus ornare.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|small"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"textColor":"primary","fontSize":"large"} -->
<p class="has-primary-color has-text-color has-large-font-size">★</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Bibendum ut tristique et egestas quis. Nulla posuere sollicitudin aliquam ultrices. Consequat id porta nibh venenatis. Vitae purus faucibus ornare.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->
 
<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:cover {"url":"<?php echo esc_url(get_theme_file_uri()); ?>/assets/img/ice-orange-straw.jpeg","dimRatio":0,"minHeight":830,"minHeightUnit":"px","isDark":false,"style":{"color":{"duotone":"unset"},"border":{"radius":"20px","width":"5px"}},"borderColor":"primary","className":"is-style-default"} -->
<div class="wp-block-cover is-light is-style-default has-border-color has-primary-border-color" style="border-width:5px;border-radius:20px;min-height:830px"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url(get_theme_file_uri('/assets/img/ice-orange-straw.jpeg')); ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container"><!-- wp:paragraph {"align":"center","placeholder":"Write title…","fontSize":"large"} -->
<p class="has-text-align-center has-large-font-size"></p>
<!-- /wp:paragraph --></div></div>
<!-- /wp:cover --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->