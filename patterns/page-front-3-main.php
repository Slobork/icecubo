<?php
// phpcs:ignore
if (! defined('ABSPATH') ) {
    exit;
}
/**
 * Title: Basic Layout used on the front page (3). Features and testimonials sections.
 * Description: A page composition combining the sections and layout described in the title. Use this pattern to introduce the organization on its home page, highlight its main offerings, and direct visitors to key next steps.
 * Slug: icecubo/page-front-3-main
 * Categories: icecubo-section
 */
?>
<!-- wp:group {"align":"wide","style":{"spacing":{"margin":{"top":"6em"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignwide" style="margin-top:6em"><!-- wp:heading {"textAlign":"center","className":"is-style-icecubo-mix-colors","fontSize":"xxxl"} -->
<h2 class="wp-block-heading has-text-align-center is-style-icecubo-mix-colors has-xxxl-font-size">Lorem ipsum sit amet, consectetur a adipiscing</h2>
<!-- /wp:heading -->

<!-- wp:columns {"align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|large","bottom":"var:preset|spacing|xx-large"}}}} -->
<div class="wp-block-columns alignwide" style="margin-top:var(--wp--preset--spacing--large);margin-bottom:var(--wp--preset--spacing--xx-large)"><!-- wp:column {"width":"50%"} -->
<div class="wp-block-column" style="flex-basis:50%"><!-- wp:paragraph {"className":"is-style-default"} -->
<p class="is-style-default">Lorem ipsum sit amet, consectetur a adipiscing. Nulla vitae lorem a neque imperdiet sagittis vivamus enim velit. Cursus in hac habitasse platea dictumst quisque.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"50%"} -->
<div class="wp-block-column" style="flex-basis:50%"><!-- wp:paragraph {"className":"is-style-default"} -->
<p class="is-style-default">Cursus in hac habitasse platea dictumst quisque. Senectus et netus et malesuada fames ac turpis. Nullam tincidunt adipiscing enim. Morbi nec metus.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
<!-- wp:pattern {"slug":"icecubo/numbers-basic"} /--></div>
<!-- /wp:group -->
<!-- wp:pattern {"slug":"icecubo/section-columns-features-img-grid"} /-->
<!-- wp:pattern {"slug":"icecubo/section-group-basic-galerry-logo"} /-->
<!-- wp:pattern {"slug":"icecubo/section-cover-overlap-pricing"} /-->
 <!-- wp:spacer {"height":"2em"} -->
<div style="height:2em" aria-hidden="true" class="wp-block-spacer"></div>
<!-- /wp:spacer -->
<!-- wp:pattern {"slug":"icecubo/testimonials-2nd"} /-->
<!-- wp:pattern {"slug":"icecubo/testimonials-2nd"} /-->
  <!-- wp:spacer {"height":"2em"} -->
<div style="height:2em" aria-hidden="true" class="wp-block-spacer"></div>
<!-- /wp:spacer -->