<?php
// phpcs:ignore
if (! defined('ABSPATH') ) {
    exit;
}
/**
 * Title: Header With a Hero Section. Background transit gradually from dark to primary color. Mix colors on the title and a clear call to action.
 * Description: A hero with a gradual dark-to-primary background, a two-tone title, and a prominent call to action. Use this pattern to introduce the page’s main message and offering, then guide visitors toward a clear next step.
 * Slug: icecubo/header-hero-gradient-gradual-dark-primary
 * Categories: icecubo-headerhero
 * Block Types: core/template-part/header
 */
?>
<!-- wp:cover {"gradient":"darko-to-primary-linear-gradual","contentPosition":"center center","isDark":false,"align":"full","style":{"spacing":{"padding":{"bottom":"5rem","top":"var:preset|spacing|xxx-small"}},"elements":{"link":{"color":{"text":"var:preset|color|handle-contrast"}}}},"textColor":"handle-contrast"} -->
<div class="wp-block-cover alignfull is-light has-handle-contrast-color has-text-color has-link-color" style="padding-top:var(--wp--preset--spacing--xxx-small);padding-bottom:5rem"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-100 has-background-dim has-background-gradient has-darko-to-primary-linear-gradual-gradient-background"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"style":{"spacing":{"padding":{"bottom":"var:preset|spacing|x-small"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="padding-bottom:var(--wp--preset--spacing--x-small)">
<!-- wp:pattern {"slug":"icecubo/header-basic-wide-construct-menu-dark"} /-->
 <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|xxx-small"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"textAlign":"center","level":1,"className":"is-style-icecubo-mix-colors-glow-3","style":{"spacing":{"margin":{"top":"var:preset|spacing|medium"}}},"textColor":"highlight-2"} -->
<h1 class="wp-block-heading has-text-align-center is-style-icecubo-mix-colors-glow-3 has-highlight-2-color has-text-color" style="margin-top:var(--wp--preset--spacing--medium)">IceCubo WordPress Theme</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","fontSize":"large"} -->
<p class="has-text-align-center has-large-font-size">A block-based WordPress theme. Use it as a starting point, just like adding ice to the glass, then pour it over to create thrilling Websites!</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:media-text {"align":"","mediaType":"image","className":"has-media-on-the-right has-white-color has-text-color","style":{"spacing":{"margin":{"top":"var:preset|spacing|x-large"}},"elements":{"link":{"color":{"text":"var:preset|color|handle-contrast"}}}},"textColor":"handle-contrast"} -->
<div class="wp-block-media-text is-stacked-on-mobile has-media-on-the-right has-white-color has-text-color has-handle-contrast-color has-link-color" style="margin-top:var(--wp--preset--spacing--x-large)"><figure class="wp-block-media-text__media"><img src="<?php echo esc_url(get_theme_file_uri('/assets/img/ice-cubes.png')); ?>" alt="IceCubo placeholder image"/></figure><div class="wp-block-media-text__content"><!-- wp:heading {"textColor":"highlight-3"} -->
<h2 class="wp-block-heading has-highlight-3-color has-text-color">It's a Block Time!</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>It's the right time to start building Websites with blocks and predefined patterns.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"layout":{"type":"flex"}} -->
<div class="wp-block-buttons"><!-- wp:button {"backgroundColor":"primary-dark","textColor":"handle-contrast","className":"is-style-fill","style":{"elements":{"link":{"color":{"text":"var:preset|color|handle-contrast"}}}}} -->
<div class="wp-block-button is-style-fill"><a class="wp-block-button__link has-handle-contrast-color has-primary-dark-background-color has-text-color has-background has-link-color wp-element-button">Start Now!</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div></div>
<!-- /wp:media-text --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->