<?php
// phpcs:ignore
if (! defined('ABSPATH') ) {
    exit;
}
/**
 * Title: Present a feature. Columns wrapped with a group element. Large image aside and description on the other side. CTA at the end.
 * Description: A feature section with a large image, an action button, a two-column layout; supporting details follow the arrangement described in the title. Use this pattern to explain a key offering or benefit and lead visitors toward further details or action.
 * Slug: icecubo/section-group-columns-large-img-aside-feature-cta
 * Categories: icecubo-section
 */
?>
<!-- wp:group {"metadata":{"categories":["icecubo-section"],"patternName":"icecubo/section-group-columns-large-img-aside-feature-cta","name":"Present a feature. Columns wrapped with a group element. Large image aside and description on the other side. CTA at the end."},"align":"full","className":"is-style-default","style":{"spacing":{"margin":{"top":"0px","bottom":"0px"},"padding":{"top":"var:preset|spacing|xxx-large","bottom":"var:preset|spacing|xxx-large","right":"var:preset|spacing|medium","left":"var:preset|spacing|medium"}}},"backgroundColor":"tertiary","layout":{"inherit":true,"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-default has-tertiary-background-color has-background" style="margin-top:0px;margin-bottom:0px;padding-top:var(--wp--preset--spacing--xxx-large);padding-right:var(--wp--preset--spacing--medium);padding-bottom:var(--wp--preset--spacing--xxx-large);padding-left:var(--wp--preset--spacing--medium)"><!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|x-large","left":"var:preset|spacing|x-large"},"margin":{"top":"0px","bottom":"0px"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center" style="margin-top:0px;margin-bottom:0px"><!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:cover {"url":"<?php echo esc_url(get_theme_file_uri()); ?>/assets/img/ice-orange-straw.jpeg","dimRatio":0,"minHeight":600,"minHeightUnit":"px","isDark":false,"style":{"color":{"duotone":"var:preset|duotone|ice-cubo-iceish"},"border":{"radius":"20px","width":"10px"}},"borderColor":"tint-6"} -->
<div class="wp-block-cover is-light has-border-color has-tint-6-border-color" style="border-width:10px;border-radius:20px;min-height:600px"><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url(get_theme_file_uri('/assets/img/ice-orange-straw.jpeg')); ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:paragraph {"align":"center","placeholder":"Write title…","fontSize":"large"} -->
<p class="has-text-align-center has-large-font-size"></p>
<!-- /wp:paragraph --></div></div>
<!-- /wp:cover --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:group -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-icecubo-mix-colors-glow-3","style":{"spacing":{"padding":{"top":"5px","bottom":"5px","left":"var:preset|spacing|medium","right":"var:preset|spacing|medium"},"margin":{"right":"0","left":"0","bottom":"var:preset|spacing|xx-large"}},"typography":{"fontStyle":"normal","fontWeight":"700"}},"fontSize":"small"} -->
<p class="is-style-icecubo-mix-colors-glow-3 has-small-font-size" style="margin-right:0;margin-bottom:var(--wp--preset--spacing--xx-large);margin-left:0;padding-top:5px;padding-right:var(--wp--preset--spacing--medium);padding-bottom:5px;padding-left:var(--wp--preset--spacing--medium);font-style:normal;font-weight:700">Built with IceCubo</p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|small","padding":{"left":"var:preset|spacing|large"},"margin":{"top":"var:preset|spacing|xx-large","bottom":"var:preset|spacing|xx-large"}},"dimensions":{"minHeight":""}},"layout":{"type":"constrained","justifyContent":"left"}} -->
<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--xx-large);margin-bottom:var(--wp--preset--spacing--xx-large);padding-left:var(--wp--preset--spacing--large)"><!-- wp:heading {"className":"is-style-icecubo-mix-colors-glow"} -->
<h2 class="wp-block-heading is-style-icecubo-mix-colors-glow">Lorem ipsum dolor sit amet, consectetur adipiscing elit.</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Viverra justo nec ultrices dui sapien. Bibendum ut tristique et egestas quis. Nulla posuere sollicitudin aliquam ultrices. Consequat id porta nibh venenatis. Vitae purus faucibus.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"left"}} -->
<div class="wp-block-buttons"><!-- wp:button {"textColor":"white-ice","gradient":"primary-to-darko-gradual","className":"is-style-icecubo-highlight-up-button","style":{"elements":{"link":{"color":{"text":"var:preset|color|white-ice"}}}}} -->
<div class="wp-block-button is-style-icecubo-highlight-up-button"><a class="wp-block-button__link has-white-ice-color has-primary-to-darko-gradual-gradient-background has-text-color has-background has-link-color wp-element-button">Get Started Today </a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->