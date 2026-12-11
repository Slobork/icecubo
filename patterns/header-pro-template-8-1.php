<?php
// phpcs:ignore
if (! defined('ABSPATH') ) {
    exit;
}
/**
 * Title: Call To Action on the Left along the Image. Background glowing in the middle (Premium).
 * Description: A hero with a left-side headline, supporting text, feature list, and call-to-action buttons beside an image, over a softly glowing background. Use this pattern to introduce the site and its main offering, then direct visitors toward a clear next step.
 * Slug: icecubo/header-pro-template-8-1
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
        <!-- wp:pattern {"slug":"icecubo/prem-header-template-marketing-1"} /-->
    <?php
    }
}
