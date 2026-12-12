<?php
if (!$block) {
    return;
}

$hide_section = $block['hide_section'];
$topPadding = $block['top_padding'];
$width = $block['width'];
$bgColor = $block['background_color'];
?>

<?php if ($hide_section == false) { ?>
    <section id="portfolio-grid" style="padding-top: <?php echo $topPadding; ?>px; background-color: <?php echo $bgColor; ?>;">
        <?php if ($width == "container") { ?><div class="container"><?php } ?>
            <div class="portfolio-grid-blocks">
                <?php
                // Get the parent page ID by slug
                $parent = get_page_by_path('portfolio');

                if ($parent) {

                    $args = [
                        'post_type'      => 'page',
                        'post_parent'    => $parent->ID,
                        'posts_per_page' => -1,
                        'orderby'        => 'menu_order',
                        'order'          => 'ASC'
                    ];

                    $portfolio_query = new WP_Query($args);

                    if ($portfolio_query->have_posts()) {
                        while ($portfolio_query->have_posts()) {
                            $portfolio_query->the_post();

                            // Get ALL ACF fields for this child page
                            $fields = get_fields(get_the_ID());
                            //echo '<pre>';
                            //print_r($fields);
                            //echo '</pre>';

                            // Get page slug
                            $pageSlug = get_post_field('post_name', get_the_ID());
                            $title = str_replace('Portfolio &#8211; ', '', get_the_title()); // remove 'Portfolio - '

                            $id  = get_post_thumbnail_id( get_the_ID() );
                            $featuredImg = get_the_post_thumbnail_url( get_the_ID(), 'full' );
                            $featuredImgAlt = get_post_meta( $id, '_wp_attachment_image_alt', true );
                ?>
                            <div class="portfolio-item wow fadeIn" style="visibility: hidden;">
                                <a href="<?php echo $pageSlug; ?>"></a>
                                <div class="portfolio-item-bg"
                                    style="background-image: url(<?php echo $featuredImg; ?>)"
                                    title="<?php echo $featuredImgAlt; ?>"></div>
                                <div class="details">
                                    <h2><?php echo $title; ?></h2>
                                    <div class="location"><?php echo $fields['template_blocks'][1]['location']; ?></div>
                                    <a href="<?php echo $pageSlug; ?>" class="link">View Gallery</a>
                                </div>
                            </div>

                <?php
                        }
                        wp_reset_postdata();
                    }
                }
                ?>

<!--                <div class="portfolio-item">-->
<!--                    <div class="portfolio-item-bg" style="background-image: url(/wp-content/uploads/hero-med-1.jpg)" title="Hero Med 1"></div>-->
<!--                    <div class="details">-->
<!--                        <h2>Chic Urban Luxe</h2>-->
<!--                        <div class="location">San Francisco, CA</div>-->
<!--                        <a href="portfolio-chic-urban-luxe" class="link">View Gallery</a>-->
<!--                    </div>-->
<!--                </div>-->
<!---->
<!--                <div class="portfolio-item">-->
<!--                    <div class="portfolio-item-bg" style="background-image: url(/wp-content/uploads/hero-med-1.jpg)" title="Hero Med 1"></div>-->
<!--                    <div class="details">-->
<!--                        <h2>Chic Urban Luxe</h2>-->
<!--                        <div class="location">San Francisco, CA</div>-->
<!--                        <a href="portfolio-chic-urban-luxe" class="link">View Gallery</a>-->
<!--                    </div>-->
<!--                </div>-->
<!--                <div class="portfolio-item">-->
<!--                    <div class="portfolio-item-bg" style="background-image: url(/wp-content/uploads/hero-med-1.jpg)" title="Hero Med 1"></div>-->
<!--                    <div class="details">-->
<!--                        <h2>Chic Urban Luxe</h2>-->
<!--                        <div class="location">San Francisco, CA</div>-->
<!--                        <a href="portfolio-chic-urban-luxe" class="link">View Gallery</a>-->
<!--                    </div>-->
<!--                </div>-->
<!--                <div class="portfolio-item">-->
<!--                    <div class="portfolio-item-bg" style="background-image: url(/wp-content/uploads/hero-med-1.jpg)" title="Hero Med 1"></div>-->
<!--                    <div class="details">-->
<!--                        <h2>Chic Urban Luxe</h2>-->
<!--                        <div class="location">San Francisco, CA</div>-->
<!--                        <a href="portfolio-chic-urban-luxe" class="link">View Gallery</a>-->
<!--                    </div>-->
<!--                </div>-->
<!--                <div class="portfolio-item">-->
<!--                    <div class="portfolio-item-bg" style="background-image: url(/wp-content/uploads/hero-med-1.jpg)" title="Hero Med 1"></div>-->
<!--                    <div class="details">-->
<!--                        <h2>Chic Urban Luxe</h2>-->
<!--                        <div class="location">San Francisco, CA</div>-->
<!--                        <a href="portfolio-chic-urban-luxe" class="link">View Gallery</a>-->
<!--                    </div>-->
<!--                </div><div class="portfolio-item">-->
<!--                    <div class="portfolio-item-bg" style="background-image: url(/wp-content/uploads/hero-med-1.jpg)" title="Hero Med 1"></div>-->
<!--                    <div class="details">-->
<!--                        <h2>Chic Urban Luxe</h2>-->
<!--                        <div class="location">San Francisco, CA</div>-->
<!--                        <a href="portfolio-chic-urban-luxe" class="link">View Gallery</a>-->
<!--                    </div>-->
<!--                </div>-->

            </div>

            <?php if ($width == "container") { ?>
            </div><?php } ?>
    </section>
<?php } ?>