<?php
// phpcs:ignore
if (! defined('ABSPATH') ) {
    exit;
}
/**
 * Title: Breadcrumbs conditional pattern.
 * Description: A conditional breadcrumb navigation element. Use this pattern to show visitors where the current page sits within the site hierarchy.
 * Slug: icecubo/breadcrumbs
 * Categories: hidden
 */

$breadcrumbs = get_option('icecubo_breadcrumbs_enable');
if (!empty($breadcrumbs)) {
    ?>
    <!-- wp:breadcrumbs /-->
    <?php
}
