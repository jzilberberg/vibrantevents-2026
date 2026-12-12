<?php
/**
 * The template for displaying archive pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 * @package YourThemeName
 */

get_header();

$headerArea = get_field('header_area', 'options');
if ($headerArea) {
    $fixedHeader = $headerArea['fixed_header'];
    $headerHeight = $headerArea['header_height'];
}
?>

<main class="main" style="<?php echo $fixedHeader ? 'margin-top: '.$headerHeight.'px;' : ''; ?>">
    <div id="main-content">
        <?php if ( have_posts() ) : ?>

            <header class="page-header">
                <?php
                // Archive title (e.g. Category: News, Author: Jed)
                the_archive_title( '<h1 class="page-title">', '</h1>' );

                // Optional description (e.g. category description)
                the_archive_description( '<div class="archive-description">', '</div>' );
                ?>
            </header><!-- .page-header -->

            <div class="container">
                <?php
                // Start the Loop
                while ( have_posts() ) :
                    the_post();

                    /*
                     * Include the Post-Type-specific template for the content.
                     * Example: content-post.php, content-page.php, etc.
                     * If none exists, it falls back to content.php.
                     */
                    get_template_part( 'template-parts/content', get_post_type() );

                endwhile;

                // Pagination
                the_posts_navigation();
                ?>
            </div>

        <?php else : ?>

            <div class="container">
                <?php
                // If no posts found, load a "no content" template
                get_template_part( 'template-parts/content', 'none' );
                ?>
            </div>

        <?php endif; ?>
    </div>
</main>

<?php
get_footer();