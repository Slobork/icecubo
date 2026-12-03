<?php
// phpcs:ignore
if (! defined('ABSPATH') ) {
    exit;
}
/**
 * Title: Call To Action on top of the Testimonial and an Image. Curvy Ending Background of the Wrapper Section (Premium).
 * Description: A hero placing the headline, supporting text, and button above a testimonial and image, within a section with a curved lower edge. Use this pattern to introduce the site and its main offering, then direct visitors toward a clear next step.
 * Slug: icecubo/header-pro-template-7-2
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
        <!-- wp:pattern {"slug":"icecubo/prem-header-template-marketing-suit-2"} /-->
    <?php
    }
}
