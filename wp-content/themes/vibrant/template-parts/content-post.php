<?php
/**
 * Template part for displaying posts in single.php
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package ENGIE
 */

?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	<?php
    $blocks = get_field('template_blocks');
    set_query_var('blocks', $blocks);
    get_template_part('parts/flexible-blocks');
    ?>
</article><!-- #post-<?php the_ID(); ?> -->
