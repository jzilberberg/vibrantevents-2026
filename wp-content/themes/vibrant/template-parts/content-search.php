<?php
/**
 * Template part for displaying results in search pages in search.php and jetpack.php
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package ENGIE
 */

?>

<div class="results-block">
    <?php if (has_post_thumbnail()) : ?>
        <div class="results-thumb">
            <figure role="none">
                <?php
                $post_id = get_the_ID();
                $img_url = get_the_post_thumbnail_url($post_id, 'medium');
                $img_alt = get_post_meta(get_post_thumbnail_id($post_id), '_wp_attachment_image_alt', true);
                ?>
                <div class="results-img" style="background-image: url('<?php echo esc_url($img_url); ?>');" role="img" aria-label="<?php echo esc_attr($img_alt); ?>" title="<?php echo esc_attr($img_alt); ?>"></div>
            </figure>
        </div>
    <?php endif; ?>
    <div class="results-desc">
        <div class="results-content">
            <a href="<?php echo get_permalink(); ?>"><h2><?php echo get_the_title(); ?></h2></a>
            <div class="excerpt">
                <?php
                $blocks = get_field('template_blocks');
                $excerpt_source = '';

                if ($blocks) {
                    foreach ($blocks as $block) {
                        // Example: pull text from a "text" subfield
                        if (!empty($block['banner_heading'])) {
                            $excerpt_source .= ' ' . $block['banner_heading'];
                        }
                        // Stop once you have enough text
                        if (str_word_count($excerpt_source) > 200) {
                            break;
                        }
                    }
                }

                echo wp_trim_words(wp_strip_all_tags($excerpt_source), 200, '...');
                ?>
            </div>
            <div class="date"><?php echo get_the_date('M j, Y'); ?></div>
        </div>
    </div>
</div>
