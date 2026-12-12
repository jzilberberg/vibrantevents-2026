<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @package ENGIE
 */

get_header();

$headerArea = get_field('header_area', 'options');
if ($headerArea) {
    $fixedHeader = $headerArea['fixed_header'];
    $headerHeight = $headerArea['header_height'];
}

$pageSettings = get_field('404_page_settings', 'options');
$heroHeight = $pageSettings['404_page_hero_height'];
$heroImgArr = $pageSettings['404_page_hero_image'];
$heroImg = '';
$heroImgAlt = '';
if(is_array($heroImgArr)) {
    $heroImg = $heroImgArr['url'];
    $heroImgAlt = $heroImgArr['alt'];
}
?>

<main class="main" style="<?php echo $fixedHeader ? 'margin-top: '.$headerHeight.'px;' : ''; ?>">
    <div id="hero">
        <!-- Hero banner section end here -->
        <section id="hero-banner-landing-page" style="height: <?php echo $heroHeight; ?>px;">
            <div class="background-img" style="background-image:url(<?php echo $heroImg; ?>); opacity: 100%;" title="<?php echo $heroImgAlt; ?>"></div>
        </section>
        <!-- Hero banner section ends here -->
    </div>

    <div id="main-content">
        <section id="page-not-found">
            <div class="container">
                <div class="banner-cont wow fadeInUp" style="visibility: hidden;">
                    <h1>404</h1>
                    <h2>Page Not Found!</h2>
                   <a class="btn-link " href="<?php echo site_url(); ?>" target="_self">Back to Home <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>
        </section>
    </div>
</main>

<?php
get_footer();
