<?php
if(!$block){
    return;
}

$hide_section = $block['hide_section'];
$bgColor = $block['background_color'];
$topPadding = $block['top_padding'];
$portfolio_gallery = $block['portfolio_gallery'];
?>
<?php if($hide_section==false) { ?>
    <section id="portfolio-gallery" class="container" style="background-color: <?php echo $bgColor; ?>; padding-top: <?php echo $topPadding; ?>px;">
        <div class="row justify-content-center">
            <div class="col col-md-10">
                <div id="animated-portfolio-gallery" class="gallery-container justified-gallery wow fadeInUp" data-wow-delay="0.3s" style="visibility: hidden;">

                    <?php
                    foreach ($portfolio_gallery as $key=>$gallery_item) {

                    $img = '';
                    $imgAlt = '';
                    if(isset($gallery_item) && is_array($gallery_item)) {
                        $img = $gallery_item['url'];
                        $imgAlt = $gallery_item['alt'];
                    }
                    ?>
                        <a class="gallery-item" href="<?php echo $img; ?>" data-src="<?php echo $img; ?>" data-lg-size="1600-2400">
                            <img class="img-responsive" alt="<?php echo $imgAlt; ?>" title="<?php echo $imgAlt; ?>" src="<?php echo $img; ?>" />
                        </a>
                    <?php } ?>

                </div>
            </div>
        </div>
    </section>

    <?php
    wp_enqueue_style('lightgallery-core','https://cdn.jsdelivr.net/npm/lightgallery@2.8.3/css/lightgallery.css',[], '2.8.3');
    wp_enqueue_style('justified-gallery', 'https://cdn.jsdelivr.net/npm/justifiedGallery@3.8.1/dist/css/justifiedGallery.css', [],'6.5.0');
    wp_enqueue_style('zoom', 'https://cdn.jsdelivr.net/npm/lightgallery@2.8.3/css/lg-zoom.css', [],'2.8.3');
    wp_enqueue_style('thumbnail', 'https://cdn.jsdelivr.net/npm/lightgallery@2.8.3/css/lg-thumbnail.css', [],'2.8.3');
    wp_enqueue_style('share', 'https://cdn.jsdelivr.net/npm/lightgallery@2.8.3/css/lg-share.css', [],'2.8.3');
    wp_enqueue_style('rotate', 'https://cdn.jsdelivr.net/npm/lightgallery@2.8.3/css/lg-rotate.css', [],'2.8.3');
    wp_enqueue_style('fullscreen', 'https://cdn.jsdelivr.net/npm/lightgallery@2.8.3/css/lg-fullscreen.css', [],'2.8.3');
    wp_enqueue_style('autoplay', 'https://cdn.jsdelivr.net/npm/lightgallery@2.8.3/css/lg-autoplay.css', [],'2.8.3');

    wp_enqueue_script( 'lightgallery-js', 'https://cdnjs.cloudflare.com/ajax/libs/lightgallery/2.8.3/lightgallery.min.js',['jquery'], '2.8.3', true);
    wp_enqueue_script( 'justified-gallery-js', 'https://cdn.jsdelivr.net/npm/justifiedGallery@3.8.1/dist/js/jquery.justifiedGallery.js',['jquery'], '2.8.3', true);
    wp_enqueue_script( 'lg-zoom-js', 'https://cdn.jsdelivr.net/npm/lightgallery@2.8.3/plugins/zoom/lg-zoom.umd.js',['jquery'], '2.8.3', true);
    wp_enqueue_script( 'lg-thumbnail-js', 'https://cdn.jsdelivr.net/npm/lightgallery@2.8.3/plugins/thumbnail/lg-thumbnail.umd.js',['jquery'], '2.8.3', true);
    wp_enqueue_script( 'lg-share-js', 'https://cdn.jsdelivr.net/npm/lightgallery@2.8.3/plugins/share/lg-share.umd.js',['jquery'], '2.8.3', true);
    wp_enqueue_script( 'lg-rotate-js', 'https://cdn.jsdelivr.net/npm/lightgallery@2.8.3/plugins/rotate/lg-rotate.umd.js',['jquery'], '2.8.3', true);
    wp_enqueue_script( 'lg-fullscreen-js', 'https://cdn.jsdelivr.net/npm/lightgallery@2.8.3/plugins/fullscreen/lg-fullscreen.umd.js',['jquery'], '2.8.3', true);
    wp_enqueue_script( 'lg-autoplay-js', 'https://cdn.jsdelivr.net/npm/lightgallery@2.8.3/plugins/autoplay/lg-autoplay.umd.js',['jquery'], '2.8.3', true);
    wp_enqueue_script( 'portfolio-gallery', get_template_directory_uri() . '/assets/js/portfolio_gallery.js', [], time(), true);
    ?>

<?php } ?>