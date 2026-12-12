<?php

/**
 * The main template file for the posts home page
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 * E.g., it puts together the home page when no home.php file exists.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package MATEP
 */

get_header();

$headerArea = get_field('header_area', 'options');
if ($headerArea) {
    $fixedHeader = $headerArea['fixed_header'];
    $headerHeight = $headerArea['header_height'];
}

$blogSettings = get_field('blog_settings', 'options');
$heroHeight = $blogSettings['blog_home_page_hero_height'];
$heroImgArr = $blogSettings['blog_home_page_hero_image'];
$heroImg = '';
$heroImgAlt = '';

$posts_page_id = get_option('page_for_posts');

if ($posts_page_id && has_post_thumbnail($posts_page_id)) {
    $heroImg = get_the_post_thumbnail_url($posts_page_id, 'large');

    // Get the attachment ID of the featured image
    $thumb_id = get_post_thumbnail_id($posts_page_id);

    // Get the alt text from the attachment meta
    $alt = get_post_meta($thumb_id, '_wp_attachment_image_alt', true);
    $heroImgAlt = !empty($alt) ? $alt : get_the_title($thumb_id);
} else if (is_array($heroImgArr)) {
    $heroImg = $heroImgArr['url'];
    $heroImgAlt = $heroImgArr['alt'];
}
?>

<main class="main" style="<?php echo $fixedHeader ? 'margin-top: ' . $headerHeight . 'px;' : ''; ?>">
    <!-- Hero banner section start here -->
    <section id="hero-section" style="height: <?php echo $heroHeight; ?>px; background-image: url(<?php echo $heroImg; ?>); background-position: center center" title="<?php echo $heroImgAlt; ?>">
        <div class="container">
            <h1 class="wow fadeInUp" style="visibility: hidden;">The Blog</h1>
        </div>
    </section>
    <!-- Hero banner section ends here -->

    <div id="main-content">
        <?php
        $posts_page_id = get_option('page_for_posts');
        $blocks = get_field('template_blocks', $posts_page_id);

        // Keep ONLY the first block (index 0)
        if (is_array($blocks) && isset($blocks[0])) {
            $blocks = [$blocks[0]];
        } else {
            $blocks = [];
        }

        set_query_var('blocks', $blocks);
        get_template_part('parts/flexible-blocks');
        ?>

        <div class="posts-list-outer wow fadeIn" style="visibility: hidden;">
            <div class="container">
                <?php if (have_posts()) : ?>
                    <div class="posts-list">
                        <?php
                        while (have_posts()) :
                            the_post();
                            // Loads the content.php template.
                            get_template_part('template-parts/content', get_post_format());
                        endwhile;
                        ?>
                    </div>

                    <nav class="pagination">
                        <?php
                        // Default WordPress pagination
                        the_posts_pagination(array(
                            'mid_size'  => 2,
                            'prev_text' => __('« Previous', 'vibrantevents'),
                            'next_text' => __('Next »', 'vibrantevents'),
                        ));
                        ?>
                    </nav>

                <?php else : ?>
                    <?php get_template_part('template-parts/content', 'none'); ?>
                <?php endif; ?>
            </div>
        </div>

        <?php
        $posts_page_id = get_option('page_for_posts');
        $blocks = get_field('template_blocks', $posts_page_id);

        // Remove the first block only if it exists
        if (is_array($blocks) && count($blocks) > 1) {
            $blocks = array_slice($blocks, 1);
        }

        set_query_var('blocks', $blocks);
        get_template_part('parts/flexible-blocks');
        ?>
    </div>
</main>

<?php
get_footer();
