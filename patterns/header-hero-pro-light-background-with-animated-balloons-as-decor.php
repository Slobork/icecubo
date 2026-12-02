<?php
// phpcs:ignore
if (! defined('ABSPATH') ) {
    exit;
}
/**
 * Title: Header With A Hero Section - Light Background With Animated Balloons as a Decor.  Clear Title and a Call To Action. (Premium).
 * Description: A hero with a light background, animated balloon decorations, a clear headline, and a call to action. Use this pattern to introduce the page’s main message and offering, then guide visitors toward a clear next step.
 * Slug: icecubo/header-hero-pro-light-background-with-animated-balloons-as-decor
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
        <!-- wp:pattern {"slug":"icecubo/prem-header-hero-light-background-with-animated-sharp-shapes-as-decor--content"} /-->
    <?php
    }
}