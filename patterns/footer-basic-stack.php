<?php
// phpcs:ignore
if (! defined('ABSPATH') ) {
    exit;
}
/**
 * Title: Footer: Stack: Logo - title - social icons. Large border at the top.
 * Description: A footer arranged in the number of sections described in the title, with a site logo or title, social links and its stated background or divider treatment. Use this pattern to close the page with useful site information and links that help visitors find their next destination.
 * Slug: icecubo/footer-basic-stack
 * Categories: icecubo-footer
 * Block Types: core/template-part/footer
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"bottom":"var:preset|spacing|large","top":"var:preset|spacing|large"},"margin":{"top":"0","bottom":"0"}},"dimensions":{"minHeight":"40vh"},"border":{"top":{"color":"var:preset|color|friend-dark","width":"10px"},"right":{},"bottom":{},"left":{}}},"backgroundColor":"white-ice","textColor":"contrast","layout":{"type":"flex","orientation":"vertical","justifyContent":"center","verticalAlignment":"center"}} -->
<div class="wp-block-group alignfull has-contrast-color has-white-ice-background-color has-text-color has-background" style="border-top-color:var(--wp--preset--color--friend-dark);border-top-width:10px;min-height:40vh;margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--large);padding-bottom:var(--wp--preset--spacing--large)"><!-- wp:site-logo {"align":"center","style":{"spacing":{"margin":{"bottom":"6px"}}}} /-->

<!-- wp:site-title {"level":0,"style":{"typography":{"letterSpacing":"8px","textTransform":"uppercase"}},"fontSize":"large"} /-->

<!-- wp:social-links {"size":"has-normal-icon-size","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|xx-small","left":"var:preset|spacing|xxx-small"}}},"className":"is-style-logos-only","layout":{"type":"flex","flexWrap":"nowrap"}} -->
<ul class="wp-block-social-links has-normal-icon-size is-style-logos-only"><!-- wp:social-link {"url":"#","service":"facebook"} /-->

<!-- wp:social-link {"url":"#","service":"x"} /-->

<!-- wp:social-link {"url":"#","service":"wordpress"} /--></ul>
<!-- /wp:social-links --></div>
<!-- /wp:group -->