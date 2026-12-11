<?php
// phpcs:ignore
if (! defined('ABSPATH') ) {
    exit;
}
/**
 * Title: Footer: Three floors - transit-dark background, spear border at the top (Premium).
 * Description: A three-level footer with a transit-dark background and a pointed decorative top edge. It includes a callout row, multi-column information and links, and a separate bottom section. Use this pattern to close the page with useful site information and links that help visitors find their next destination.
 * Slug: icecubo/footer-pro-template-3-2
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
        <!-- wp:pattern {"slug":"icecubo/prem-footer-template-barber-3floors"} /-->
    <?php
    }
}
