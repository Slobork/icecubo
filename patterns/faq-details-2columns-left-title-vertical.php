<?php
// phpcs:ignore
if (! defined('ABSPATH') ) {
    exit;
}
/**
 * Title: Columns - FAQ with details block - Large vertical title on the left
 * Description: A FAQ layout using expandable details items. Use this pattern to answer common questions and help visitors make an informed decision.
 * Slug: icecubo/faq-details-2columns-left-title-vertical
 * Categories: icecubo-faq
 */
?>
<!-- wp:columns {"verticalAlignment":null} -->
<div class="wp-block-columns"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"textAlign":"right","style":{"typography":{"writingMode":"vertical-rl","fontSize":"9rem"}}} -->
<h2 class="wp-block-heading has-text-align-right" style="font-size:9rem;writing-mode:vertical-rl">FAQ</h2>
<!-- /wp:heading -->
</div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:details {"showContent":true,"className":"is-style-icecubo-details-square"} -->
<details class="wp-block-details is-style-icecubo-details-square" open><summary>Lorem ipsum dolor sit amet?</summary><!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"0.5rem"}}}} -->
<p style="margin-top:0.5rem">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details {"className":"is-style-icecubo-details-square"} -->
<details class="wp-block-details is-style-icecubo-details-square"><summary>Lorem ipsum dolor sit amet?</summary><!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"0.5rem"}}}} -->
<p style="margin-top:0.5rem">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details {"className":"is-style-icecubo-details-square"} -->
<details class="wp-block-details is-style-icecubo-details-square"><summary>Lorem ipsum dolor sit amet?</summary><!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"0.5rem"}}}} -->
<p style="margin-top:0.5rem">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details {"className":"is-style-icecubo-details-square"} -->
<details class="wp-block-details is-style-icecubo-details-square"><summary>Lorem ipsum dolor sit amet?</summary><!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"0.5rem"}}}} -->
<p style="margin-top:0.5rem">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->