<?php
// phpcs:ignore
if (! defined('ABSPATH') ) {
    exit;
}
/**
 * Title: Rounded Image and a List of Features Aside, Centered Call To Action. Curvy Background of the Wrapper Section (Premium).
 * Description: A hero with a rounded image beside a feature list and centered call to action. Additional statistics sit below within a curved background section. Use this pattern to introduce the site and its main offering, then direct visitors toward a clear next step.
 * Slug: icecubo/header-pro-template-3-2
 * Categories: icecubo-headerhero
 * Block Types: core/template-part/header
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
        <!-- wp:pattern {"slug":"icecubo/prem-header-template-barber-2"} /-->
    <?php
    }
}
