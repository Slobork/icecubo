<?php
// phpcs:ignore
if (! defined('ABSPATH') ) {
    exit;
}
/**
 * Title: Features grid with Media & Text.
 * Description: A feature section using image or media blocks. Use this pattern to explain a key offering or benefit and lead visitors toward further details or action.
 * Slug: icecubo/section-media-text-grid
 * Categories: icecubo-section
 */
?>
<!-- wp:media-text {"mediaType":"image","className":"is-style-icecubo-media-text-solid-frame"} -->
<div class="wp-block-media-text is-stacked-on-mobile is-style-icecubo-media-text-solid-frame"><figure class="wp-block-media-text__media"><img src="<?php echo esc_url(get_theme_file_uri('/assets/img/ice-cubes.png')); ?>" alt=""/></figure><div class="wp-block-media-text__content"><!-- wp:paragraph {"placeholder":"Content…"} -->
<p>Lorem ipsum dolor sit amet consectetur adipiscing elit pellentesque. Sollicitudin ac orci phasellus egestas tellus rutrum. </p>
<!-- /wp:paragraph --></div></div>
<!-- /wp:media-text -->

<!-- wp:media-text {"mediaPosition":"right","mediaType":"image","className":"is-style-icecubo-media-text-solid-frame","style":{"spacing":{"margin":{"top":"0"}}}} -->
<div class="wp-block-media-text has-media-on-the-right is-stacked-on-mobile is-style-icecubo-media-text-solid-frame" style="margin-top:0"><div class="wp-block-media-text__content"><!-- wp:paragraph {"placeholder":"Content…"} -->
<p>Lorem ipsum dolor sit amet consectetur adipiscing elit pellentesque. Sollicitudin ac orci phasellus egestas tellus rutrum. </p>
<!-- /wp:paragraph --></div><figure class="wp-block-media-text__media"><img src="<?php echo esc_url(get_theme_file_uri('/assets/img/ice-cubes.png')); ?>" alt=""/></figure></div>
<!-- /wp:media-text -->