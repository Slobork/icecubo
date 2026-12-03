<?php
// phpcs:ignore
if (! defined('ABSPATH') ) {
    exit;
}
/**
 * Title: Footer: Two floors - transit dark background color, separator line at the top with a balloon in the middle (Premium).
 * Description: A two-level transit-dark footer with a top divider and a balloon accent at its center, followed by columns for about text and service and privacy links. Use this pattern to close the page with useful site information and links that help visitors find their next destination.
 * Slug: icecubo/footer-pro-template-8-1
 * Categories: icecubo-footer
 * Block Types: core/template-part/footer
 */
if(!class_exists('IceCubo_Pro')) {
?>
    <!-- wp:pattern {"slug":"icecubo/get-pro-patterns"} /-->
<?php
} else {
    if(IceCubo_Pro::getLicense() === '') {
    ?>
        <!-- wp:pattern {"slug":"icecubo/get-pro-activate-license"} /-->
    <?php
    } else {
    ?>
        <!-- wp:pattern {"slug":"icecubo/prem-footer-template-marketing-2floors"} /-->
    <?php
    }
}
