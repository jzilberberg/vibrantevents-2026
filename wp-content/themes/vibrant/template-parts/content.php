<?php
/**
 * Template part for displaying posts in index.php
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package MATEP
 */

?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
    <div class="post-thumbnail">
        <a href="<?php the_permalink(); ?>" tabindex="-1">
            <?php
            if(has_post_thumbnail()) {
                $img = get_the_post_thumbnail_url( get_the_ID(), 'large' );
                // Get the attachment ID of the featured image
                $thumb_id = get_post_thumbnail_id( get_the_ID() );

                // Get the alt text from the attachment meta
                $alt = get_post_meta( $thumb_id, '_wp_attachment_image_alt', true );
                $imgAlt = !empty( $alt ) ? $alt : get_the_title( $thumb_id );
            } else {
                $img = "/wp-content/uploads/Solar-Blue-Sky-iStock.jpg";
                $imgAlt = "Solar panels under blue sky";
            }
            ?>
            <div class="bg-img" style="background-image: url('<?php echo $img; ?>');" title="<?php echo esc_attr( $imgAlt ); ?>"></div>
        </a>
    </div>

    <div class="entry-content-wrapper">
        <header class="entry-header">
            <?php
            if ( is_singular() ) :
                the_title( '<h1 class="entry-title">', '</h1>' );
            else :
                the_title( '<h2 class="entry-title"><a href="' . esc_url( get_permalink() ) . '" rel="bookmark">', '</a></h2>' );
            endif;
            ?>
            <div class="entry-meta">
                <?php
                // Example: output date and author
                echo '<span class="posted-on">' . get_the_date() . '</span>';
                echo '<span class="byline"> by ' . get_the_author() . '</span>';
                ?>
            </div>
        </header><!-- .entry-header -->

        <div class="entry-content">
            <?php
            if ( is_singular() ) {
                the_content();
            } else {
                the_excerpt();
            }

            wp_link_pages( array(
                'before' => '<div class="page-links">' . __( 'Pages:', 'vibrantevents' ),
                'after'  => '</div>',
            ) );
            ?>
        </div><!-- .entry-content -->
    </div>
</article><!-- #post-<?php the_ID(); ?> -->

<?php
wp_enqueue_script( 'blog-content', get_template_directory_uri() . '/assets/js/blog.js', [], time(), true);
?>