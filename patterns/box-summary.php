<?php
// phpcs:ignore
if (! defined('ABSPATH') ) {
    exit;
}
/**
 * Title: Summary box
 * Description: A grouped content area with headings and supporting copy, with spacing, borders, and background styling. Use this pattern to surface the key points of a page or article for quick reference.
 * Slug: icecubo/box-summary
 * Categories: icecubo-box
 */
?>
<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|xx-small","left":"var:preset|spacing|medium","right":"var:preset|spacing|medium"}},"border":{"left":{"color":"var:preset|color|primary","width":"6px"}},"elements":{"link":{"color":{"text":"var:preset|color|primary-dark"}}}},"backgroundColor":"tint-very-light-1","textColor":"primary-dark","layout":{"type":"default"}} -->
<div class="wp-block-group has-primary-dark-color has-tint-very-light-1-background-color has-text-color has-background has-link-color" style="border-left-color:var(--wp--preset--color--primary);border-left-width:6px;padding-top:var(--wp--preset--spacing--xx-small);padding-right:var(--wp--preset--spacing--medium);padding-left:var(--wp--preset--spacing--medium)"><!-- wp:heading {"style":{"spacing":{"margin":{"top":"var:preset|spacing|xxx-small"}}},"fontSize":"large"} -->
<h2 class="wp-block-heading has-large-font-size" style="margin-top:var(--wp--preset--spacing--xxx-small)">Summary</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Diam sit amet nisl suscipit adipiscing bibendum est ultricies.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->