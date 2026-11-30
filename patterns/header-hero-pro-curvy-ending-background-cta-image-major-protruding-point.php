<?php
// phpcs:ignore
if (! defined('ABSPATH') ) {
    exit;
}
/**
 * Title: Header With A Hero Section - Curvy Ending Background. Title, Call To Action, Image And Major Protruding Point. (Premium).
 * Description: An image-led header layout with a prominent headline and supporting content.
 * Slug: icecubo/header-hero-pro-curvy-ending-background-cta-image-major-protruding-point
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
        <!-- wp:pattern {"slug":"icecubo/prem-header-hero-curvy-ending-background-cta-image-major-protruding-point--content"} /-->
    <?php
    }
}
