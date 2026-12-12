<?php
if(!$block){
    return;
}

$hide_section = $block['hide_section'];
$slider_height = $block['slider_height'];
$homepage_slider = $block['homepage_slider'];
?>

<?php if($hide_section==false) { ?>
    <section id="homepage-slider" class="splide" aria-label="Homepage carousel">
        <div class="splide__arrows">
            <button class="splide__arrow splide__arrow--prev">
                <span class="material-icons-outlined" role="presentation">arrow_back_ios</span>
            </button>
            <button class="splide__arrow splide__arrow--next">
                <span class="material-icons-outlined" role="presentation">arrow_forward_ios</span>
            </button>
        </div>
        <div class="splide__track">
            <div class="splide__list">

                <?php
                foreach ($homepage_slider as $slideKey=>$slide) {

                    $img = '';
                    $imgAlt = '';
                    if(isset($slide['slide_image']) && is_array($slide['slide_image'])) {
                        $img = $slide['slide_image']['url'];
                        $imgAlt = $slide['slide_image']['alt'];
                    }

                    ?>
                    <div class="splide__slide slide">
                        <div class="img" style="background-image: url(<?php echo $img; ?>)" title="<?php echo $imgAlt; ?>"></div>
                    </div>
                <?php } ?>

            </div>
        </div>

        <div class="splide__controls">
            <button class="splide__toggle" type="button">
                <svg
                        class="splide__toggle__play"
                        viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg"
                        role="none"
                >
                    <path d="m22 12-20 11v-22l10 5.5z"/>
                </svg>
                <svg
                        class="splide__toggle__pause"
                        viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg"
                        role="none"
                >
                    <path d="m2 1v22h7v-22zm13 0v22h7v-22z"/>
                </svg>
            </button>
        </div>

    </section>

    <?php
    wp_enqueue_script( 'functions-splide', get_template_directory_uri() . '/assets/js/functions_splide.js', [], time(), true);
    wp_enqueue_script( 'homepage-slider', get_template_directory_uri() . '/assets/js/homepage_slider.js', [], time(), true);
    ?>
<?php } ?>