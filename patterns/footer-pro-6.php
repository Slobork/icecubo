<?php
// phpcs:ignore
if (! defined('ABSPATH') ) {
    exit;
}
/**
 * Title: Footer: Three floors with a pink stained background image (Premium).
 * Description: A footer arranged in the number of sections described in the title, with grouped footer content and its stated background or divider treatment. Use this pattern to close the page with useful site information and links that help visitors find their next destination.
 * Slug: icecubo/footer-pro-6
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
        <!-- wp:pattern {"slug":"icecubo/prem-footer-6-content"} /-->
    <?php
    }
}
