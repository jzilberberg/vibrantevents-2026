<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package ENGIE
 */

$siteOptions = get_field('site_options', 'options');
$footerArea = get_field('footer_area', 'options');
if ($footerArea) {
    $footerLogo = $footerArea['footer_logo'];
    $tagline = $footerArea['tagline'];
    $copyright = $footerArea['copyright'];
    $socialLinks = $footerArea['social_links'];
}

$enableBackToTopButton = $siteOptions['enable_back_to_top_button'];
$post_slug = get_post_field( 'post_name', get_post() );
?>
	<footer role="contentinfo">
        <div class="container">
            <div class="footer-content">
                <div class="footer-content-block-top">
                    <div class="footer-content-block" id="footer-content-block-1">
                        <?php
                        if (!empty($footerLogo)) { ?>
                            <a href="<?php echo home_url(); ?>">
                                <figure role="none" id="logo">
                                    <img src="<?php echo $footerLogo['url']; ?>" alt="<?php echo $footerLogo['alt']; ?>" title="<?php echo $footerLogo['alt']; ?>">
                                </figure>
                            </a>
                        <?php } ?>
                    </div>

                    <div class="footer-content-block" id="footer-content-block-2">
                        <div id="tagline"><?php echo $tagline; ?></div>
                        <div id="social-links">
                            <?php foreach ($socialLinks as $key=>$socialLink) {
                                $social_link = $socialLink['social_link'];
                                $url = $social_link['url'];
                                $title = $social_link['title'];

                                //if key is the last one, don't add the separator
                                if ($key === array_key_last($socialLinks)) {
                                    echo '<a href="' . esc_url($url) . '" target="_blank" rel="noopener">' . esc_html($title) . '</a>';
                                } else {
                                    echo '<a href="' . esc_url($url) . '" target="_blank" rel="noopener">' . esc_html($title) . '</a>&nbsp;&nbsp;|&nbsp;&nbsp;';
                                }
                            }
                            ?>
                        </div>
                    </div>
                </div>

                <div id="footer-links" class="footer-content-block">
                    <div class="link-set">
                        <?php
                        // Get menu by name
                        $menu_name = 'Footer'; // or your menu slug
                        $menu = wp_get_nav_menu_object($menu_name);

                        if ($menu) {
                            $menu_items = wp_get_nav_menu_items($menu->term_id);
                            $aria_current = '';

                            foreach ($menu_items as $item) {
                                $aria_current = check_active_menu($item);
                        ?>
                                <div class="footer-link">
                                    <a href="<?php echo esc_url($item->url); ?>" target="<?php echo esc_url($item->alt); ?>" <?php echo $aria_current; ?>><?php echo esc_html($item->title); ?></a>
                                </div>
                        <?php
                            }
                        }
                        ?>
                    </div>
                    <div class="link-set">
                        <?php
                        // Get menu by name
                        $menu_name = 'Footer 2'; // or your menu slug
                        $menu = wp_get_nav_menu_object($menu_name);

                        if ($menu) {
                            $menu_items = wp_get_nav_menu_items($menu->term_id);
                            $aria_current = '';

                            foreach ($menu_items as $item) {
                                $aria_current = check_active_menu($item);
                            ?>
                                <div class="footer-link">
                                    <a href="<?php echo esc_url($item->url); ?>" target="<?php echo esc_url($item->alt); ?>" <?php echo $aria_current; ?>><?php echo esc_html($item->title); ?></a>
                                </div>
                            <?php
                            }
                        }
                        ?>
                    </div>
                </div>

                <div id="copyright" class="footer-content-block">
                    <div id="copyright-text"><?php echo $copyright; ?></div>
                </div>
            </div>
        </div>
	</footer>

    <?php if ($enableBackToTopButton) : ?>
	<div class="contentDiv" id="content">
		<button class="back-to-top" type="button"></button>
	</div>
    <?php endif; ?>

</div><!-- #page -->

<?php wp_footer(); ?>

<div id="youtube-video-overlay">
    <div id="youtube-video-overlay-inner">
        <div id="youtube-video"></div>
    </div>
</div>

<div id="lightbox">
    <div id="lightbox-content">
    </div>
</div>

<div id="announcement" aria-live="polite"></div>

</body>
</html>
