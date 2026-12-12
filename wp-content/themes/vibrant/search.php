<?php
/**
 * The template for displaying search results pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#search-result
 *
 * @package ENGIE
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
        <div id="results-main">
            <div class="container">
                <section class="site-content">
                    <div id="content" role="main">

                        <?php if ( have_posts() ) : ?>
                            <h1>
                                <?php
                                /* translators: %s: search query. */
                                printf( esc_html__( 'Search Results for: %s', 'site-text-domain' ), '<span>' . get_search_query() . '</span>' );
                                ?>
                            </h1>
                            <div class="results-listing">
                                <?php
                                /* Start the Loop */
                                while ( have_posts() ) :
                                    the_post();

                                    /**
                                     * Run the loop for the search to output the results.
                                     * If you want to overload this in a child theme then include a file
                                     * called content-search.php and that will be used instead.
                                     */
                                    get_template_part( 'template-parts/content', 'search' );

                                endwhile;
                                ?>
                            </div>
                            <?php
                            the_posts_pagination( array(
                                'prev_text'          => __( 'Previous', 'site-text-domain' ),
                                'next_text'          => __( 'Next', 'site-text-domain' ),
                                'before_page_number' => '<span class="meta-nav screen-reader-text">' . __( 'Page', 'site-text-domain' ) . ' </span>',
                            ) );

                        else :

                            get_template_part( 'template-parts/content', 'none' );

                        endif;
                        ?>
                    </div>
                </section>
            </div>
        </div>
    </div>
</main>

<?php
get_footer();
