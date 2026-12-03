<?php
// phpcs:ignore
if (! defined('ABSPATH') ) {
    exit;
}
/**
 * Title: Footer: Three floors - dark background, a horizontal line at the top of the bottom floor (Premium).
 * Description: A three-level footer with a dark transit-colored background and a separated bottom row. It combines a callout with a button, multi-column information and link lists, and a closing site and copyright row. Use this pattern to close the page with useful site information and links that help visitors find their next destination.
 * Slug: icecubo/footer-pro-template-1-2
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
        <!-- wp:pattern {"slug":"icecubo/prem-footer-template-agency-3floors"} /-->
    <?php
    }
}
