<?php
/**
 * The template for displaying all single posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package ENGIE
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
$heroAltTag = '';
if(is_array($heroImgArr)) {
    $heroImg = $heroImgArr['url'];
    $heroImgAlt = $heroImgArr['alt'];
}

$id  = get_post_thumbnail_id( get_the_ID() );
$featuredImgURL = get_the_post_thumbnail_url(get_the_ID());
$featuredImgAlt = get_post_meta( $id, '_wp_attachment_image_alt', true );
?>

<main class="main" style="<?php echo $fixedHeader ? 'margin-top: '.$headerHeight.'px;' : ''; ?>">
    <!-- Hero banner section start here -->
    <section id="hero-section" style="height: <?php echo $heroHeight; ?>px; background-image: url(<?php echo $heroImg; ?>); background-position: center center" title="<?php echo $heroImgAlt; ?>">
        <div class="container">
            <h1>The  Blog</h1>
        </div>
    </section>
    <!-- Hero banner section ends here -->

    <div id="main-content">
        <div id="blog-container" class="container">
            <div id="blog-left">
                <?php
                while ( have_posts() ) :
                    the_post();
                ?>

                    <!--<div id="blog-featured-image" style="background-image: url(<?php //echo $featuredImgURL; ?>)" title="<?php //echo $featuredImgAlt; ?>"></div>-->
                    <div id="blog-featured-image">
                        <img src="<?php echo $featuredImgURL; ?>" alt="<?php echo $featuredImgAlt; ?>" title="<?php echo $featuredImgAlt; ?>">
                    </div>

                    <h2 id="blog-title">
                        <?php echo the_title(); ?>
                    </h2>

                    <div id="blog-content">
                    <?php
                    //display the actual post content
                    the_content();
                    ?>
                    </div>

                <?php
                endwhile; // End of the loop.
                ?>
            </div>
            <div id="blog-right">
                RIGHT BAR
            </div>
        </div>

        <?php
        echo "<div id='blog-nav' class='container'>";
        the_post_navigation(
            array(
                'prev_text' => '<span class="nav-heading">' . esc_html__( '<< Read Previous', 'site-text-domain' ) . '</span> <span class="nav-btn">%title</span>',
                'next_text' => '<span class="nav-heading">' . esc_html__( 'Read Next >>', 'site-text-domain' ) . '</span> <span class="nav-btn">%title</span>',
            )
        );
        echo "</div>";
        ?>
    </div>
</main>

<?php
get_footer();
