<?php
// phpcs:ignore
if (! defined('ABSPATH') ) {
    exit;
}
/**
 * Title: About page (3).
 * Description: A page composition combining the sections and layout described in the title. Use this pattern to tell the organization’s story, explain its values, and help visitors understand who is behind the work.
 * Slug: icecubo/page-about-3
 * Categories: icecubo-page-about
 */
?>
<!-- wp:cover {"url":"<?php echo esc_url(get_theme_file_uri()); ?>/assets/img/ice-cubes.png","alt":"IceCubo placeholder Image","dimRatio":20,"overlayColor":"primary-dark","isUserOverlayColor":true,"sizeSlug":"large","className":"alignfull is-light has-custom-content-position is-position-bottom-center","style":{"elements":{"heading":{"color":{"text":"var:preset|color|white"}}}}} -->
<div class="wp-block-cover alignfull is-light has-custom-content-position is-position-bottom-center"><img class="wp-block-cover__image-background size-large" alt="IceCubo placeholder Image" src="<?php echo esc_url(get_theme_file_uri('/assets/img/ice-cubes.png')); ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-primary-dark-background-color has-background-dim-20 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:heading {"textAlign":"center","style":{"typography":{"textTransform":"uppercase"}},"fontFamily":"cormorant"} -->
<h2 class="wp-block-heading has-text-align-center has-cormorant-font-family" style="text-transform:uppercase">ABOUT US</h2>
<!-- /wp:heading --></div></div>
<!-- /wp:cover -->

<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0"><!-- wp:columns {"verticalAlignment":"center"} -->
<div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"50%","style":{"spacing":{"padding":{"right":"0px","left":"0px"}}}} -->
<div class="wp-block-column is-vertically-aligned-center" style="padding-right:0px;padding-left:0px;flex-basis:50%"><!-- wp:cover {"url":"<?php echo esc_url(get_theme_file_uri('/assets/img/ice-orange-straw.jpeg')); ?>","alt":"IceCubo Placeholder Image","dimRatio":80,"overlayColor":"primary-dark","isUserOverlayColor":true,"minHeight":650,"sizeSlug":"large","style":{"spacing":{"padding":{"top":"0px","right":"0px","bottom":"0px","left":"0px"}}},"layout":{"type":"default"}} -->
<div class="wp-block-cover" style="padding-top:0px;padding-right:0px;padding-bottom:0px;padding-left:0px;min-height:650px"><img class="wp-block-cover__image-background size-large" alt="IceCubo Placeholder Image" src="<?php echo esc_url(get_theme_file_uri('/assets/img/ice-orange-straw.jpeg')); ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-primary-dark-background-color has-background-dim-80 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:paragraph {"align":"center","placeholder":"Write title…","fontSize":"large"} -->
<p class="has-text-align-center has-large-font-size"></p>
<!-- /wp:paragraph --></div></div>
<!-- /wp:cover --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"50%","style":{"spacing":{"padding":{"right":"var:preset|spacing|medium","left":"var:preset|spacing|medium"}}},"layout":{"type":"default"}} -->
<div class="wp-block-column is-vertically-aligned-center" style="padding-right:var(--wp--preset--spacing--medium);padding-left:var(--wp--preset--spacing--medium);flex-basis:50%"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|xx-small"},"dimensions":{"minHeight":""}},"layout":{"type":"flex","orientation":"vertical","verticalAlignment":"center"}} -->
<div class="wp-block-group"><!-- wp:heading {"textAlign":"left","style":{"typography":{"textTransform":"uppercase","lineHeight":"1"},"layout":{"selfStretch":"fit","flexSize":null}},"fontFamily":"cormorant"} -->
<h2 class="wp-block-heading has-text-align-left has-cormorant-font-family" style="line-height:1;text-transform:uppercase">Who we are</h2>
<!-- /wp:heading -->

<!-- wp:separator {"className":"is-style-default","style":{"layout":{"selfStretch":"fit","flexSize":null},"spacing":{"margin":{"top":"0","bottom":"var:preset|spacing|large"}}}} -->
<hr class="wp-block-separator has-alpha-channel-opacity is-style-default" style="margin-top:0;margin-bottom:var(--wp--preset--spacing--large)"/>
<!-- /wp:separator -->

<!-- wp:paragraph {"className":"is-style-default","style":{"typography":{"lineHeight":"1.5"}},"fontSize":"small"} -->
<p class="is-style-default has-small-font-size" style="line-height:1.5">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Fusce malesuada nulla a consectetur scelerisque. In consectetur maximus condimentum. Phasellus non nibh ut libero porta pellentesque sed sed libero. Nunc pellentesque ornare tincidunt. Curabitur tincidunt non eros at efficitur. Vestibulum eget nisi ac quam molestie faucibus nec quis purus. Orci varius natoque penatibus et magnis dis parturient montes, nascetur ridiculus mus. Phasellus venenatis mi ac semper cursus. Nam molestie rutrum tortor, a sollicitudin sem vehicula at. Quisque tincidunt porta metus consectetur ultricies. Curabitur rutrum odio eget dui laoreet, quis suscipit libero rutrum. Duis quis eros ut nunc ornare consectetur. Etiam feugiat tellus non nunc pretium ultrices. Donec rhoncus tristique sapien vitae ultricies. Cras sit amet enim tempor, iaculis neque et, tempus elit. Aliquam vitae bibendum dolor.</p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"margin":{"top":"var:preset|spacing|large"}},"layout":{"selfStretch":"fit","flexSize":null}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--large)"><!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-icecubo-highlight-up-button"} -->
<div class="wp-block-button is-style-icecubo-highlight-up-button"><a class="wp-block-button__link wp-element-button">Schedule consultation</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:paragraph -->
<p>Or call us: 555-555-555</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:cover {"url":"<?php echo esc_url(get_theme_file_uri('/assets/img/ice-cubes.png')); ?>","alt":"IceCubo Placeholder Image","dimRatio":80,"overlayColor":"primary-dark","isUserOverlayColor":true,"sizeSlug":"large","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|xx-large","bottom":"var:preset|spacing|xx-large"},"margin":{"top":"0px","bottom":"0px"}}},"layout":{"type":"constrained","contentSize":"800px"}} -->
<div class="wp-block-cover alignfull" style="margin-top:0px;margin-bottom:0px;padding-top:var(--wp--preset--spacing--xx-large);padding-bottom:var(--wp--preset--spacing--xx-large)"><img class="wp-block-cover__image-background size-large" alt="IceCubo Placeholder Image" src="<?php echo esc_url(get_theme_file_uri('/assets/img/ice-cubes.png')); ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-primary-dark-background-color has-background-dim-80 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"tagName":"section","layout":{"type":"default"}} -->
<section class="wp-block-group"><!-- wp:heading {"textAlign":"center","style":{"typography":{"textTransform":"uppercase"}}} -->
<h2 class="wp-block-heading has-text-align-center" style="text-transform:uppercase">How We can Help?</h2>
<!-- /wp:heading --></section>
<!-- /wp:group -->

<!-- wp:paragraph {"align":"center","fontSize":"small","fontFamily":"mulish"} -->
<p class="has-text-align-center has-mulish-font-family has-small-font-size">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Fusce malesuada nulla a consectetur scelerisque. In consectetur maximus condimentum. Phasellus non nibh ut libero porta pellentesque sed sed libero. Nunc pellentesque ornare tincidunt. Curabitur tincidunt non eros at efficitur. Vestibulum eget nisi ac quam molestie faucibus nec quis purus. Orci varius natoque penatibus et magnis dis parturient montes, nascetur ridiculus mus. Phasellus venenatis mi ac semper cursus. Nam molestie rutrum tortor, a sollicitudin sem vehicula at. Quisque tincidunt porta metus consectetur ultricies.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-icecubo-highlight-up-button"} -->
<div class="wp-block-button is-style-icecubo-highlight-up-button"><a class="wp-block-button__link wp-element-button">Schedule consultation</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div></div>
<!-- /wp:cover -->

<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0px","bottom":"-3.5em"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignfull" style="margin-top:0px;margin-bottom:-3.5em"><!-- wp:columns {"verticalAlignment":"center"} -->
<div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"50%","style":{"spacing":{"padding":{"right":"var:preset|spacing|medium","left":"var:preset|spacing|medium"}}},"layout":{"type":"default"}} -->
<div class="wp-block-column is-vertically-aligned-center" style="padding-right:var(--wp--preset--spacing--medium);padding-left:var(--wp--preset--spacing--medium);flex-basis:50%"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|xx-small"},"dimensions":{"minHeight":""}},"layout":{"type":"flex","orientation":"vertical","verticalAlignment":"center"}} -->
<div class="wp-block-group"><!-- wp:heading {"textAlign":"left","style":{"typography":{"textTransform":"uppercase","lineHeight":"1"},"layout":{"selfStretch":"fit","flexSize":null}},"fontFamily":"cormorant"} -->
<h2 class="wp-block-heading has-text-align-left has-cormorant-font-family" style="line-height:1;text-transform:uppercase">Our way</h2>
<!-- /wp:heading -->

<!-- wp:separator {"className":"is-style-default","style":{"layout":{"selfStretch":"fit","flexSize":null},"spacing":{"margin":{"top":"0","bottom":"var:preset|spacing|large"}}}} -->
<hr class="wp-block-separator has-alpha-channel-opacity is-style-default" style="margin-top:0;margin-bottom:var(--wp--preset--spacing--large)"/>
<!-- /wp:separator -->

<!-- wp:paragraph {"className":"is-style-default","style":{"typography":{"lineHeight":"1.5"}},"fontSize":"small"} -->
<p class="is-style-default has-small-font-size" style="line-height:1.5">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Fusce malesuada nulla a consectetur scelerisque. In consectetur maximus condimentum. Phasellus non nibh ut libero porta pellentesque sed sed libero. Nunc pellentesque ornare tincidunt. Curabitur tincidunt non eros at efficitur. Vestibulum eget nisi ac quam molestie faucibus nec quis purus. Orci varius natoque penatibus et magnis dis parturient montes, nascetur ridiculus mus. Phasellus venenatis mi ac semper cursus. Nam molestie rutrum tortor, a sollicitudin sem vehicula at. Quisque tincidunt porta metus consectetur ultricies. Curabitur rutrum odio eget dui laoreet, quis suscipit libero rutrum. Duis quis eros ut nunc ornare consectetur. Etiam feugiat tellus non nunc pretium ultrices. Donec rhoncus tristique sapien vitae ultricies. Cras sit amet enim tempor, iaculis neque et, tempus elit. Aliquam vitae bibendum dolor.</p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"margin":{"top":"var:preset|spacing|large"}},"layout":{"selfStretch":"fit","flexSize":null}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--large)"><!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-icecubo-highlight-up-button"} -->
<div class="wp-block-button is-style-icecubo-highlight-up-button"><a class="wp-block-button__link wp-element-button">Schedule consultation</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:paragraph -->
<p>Or call us: 555-555-555</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"50%","style":{"spacing":{"padding":{"right":"0px","left":"0px"}}}} -->
<div class="wp-block-column is-vertically-aligned-center" style="padding-right:0px;padding-left:0px;flex-basis:50%"><!-- wp:cover {"url":"<?php echo esc_url(get_theme_file_uri('/assets/img/ice-orange-shaker.jpeg')); ?>","alt":"IceCubo Placeholder Image","dimRatio":80,"overlayColor":"primary-dark","isUserOverlayColor":true,"minHeight":650,"sizeSlug":"large","style":{"spacing":{"padding":{"top":"0px","right":"0px","bottom":"0px","left":"0px"}}},"layout":{"type":"default"}} -->
<div class="wp-block-cover" style="padding-top:0px;padding-right:0px;padding-bottom:0px;padding-left:0px;min-height:650px"><img class="wp-block-cover__image-background size-large" alt="IceCubo Placeholder Image" src="<?php echo esc_url(get_theme_file_uri('/assets/img/ice-orange-shaker.jpeg')); ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-primary-dark-background-color has-background-dim-80 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:paragraph {"align":"center","placeholder":"Write title…","fontSize":"large"} -->
<p class="has-text-align-center has-large-font-size"></p>
<!-- /wp:paragraph --></div></div>
<!-- /wp:cover --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->