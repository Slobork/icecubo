<?php
// phpcs:ignore
if (! defined('ABSPATH') ) {
    exit;
}
/**
 * Title: Call To Action and a Testimonial above the Image. Curvy Ending Background of the Wrapper Section (Premium).
 * Description: A hero with a headline, supporting text, and button alongside a testimonial above the image, framed by a curved section background. Use this pattern to introduce the site and its main offering, then direct visitors toward a clear next step.
 * Slug: icecubo/header-pro-template-7-1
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
        <!-- wp:pattern {"slug":"icecubo/prem-header-template-marketing-suit-1"} /-->
    <?php
    }
}
