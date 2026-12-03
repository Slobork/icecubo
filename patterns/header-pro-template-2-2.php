<?php
// phpcs:ignore
if (! defined('ABSPATH') ) {
    exit;
}
/**
 * Title: Background Image, Left Aligned Call To Action Encompassed in a Transparent Group (Premium).
 * Description: A full-background-image hero with a left-aligned headline, supporting text, and button inside a translucent content panel. Use this pattern to introduce the site and its main offering, then direct visitors toward a clear next step.
 * Slug: icecubo/header-pro-template-2-2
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
        <!-- wp:pattern {"slug":"icecubo/prem-header-template-attorney-2"} /-->
    <?php
    }
}
