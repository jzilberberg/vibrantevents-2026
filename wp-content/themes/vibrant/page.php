<?php
/**
 * The template for displaying all pages - this is the default page template
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site may use a
 * different template.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package ENGIE
 */

get_header();
?>

<?php
$headerArea = get_field('header_area', 'options');
if ($headerArea) {
    $fixedHeader = $headerArea['fixed_header'];
    $headerHeight = $headerArea['header_height'];
}
?>

<main class="main" style="<?php echo $fixedHeader ? 'margin-top: '.$headerHeight.'px;' : ''; ?>">
    <?php
    $blocks = get_field('template_blocks');
    set_query_var('blocks', $blocks);
    get_template_part('parts/flexible-blocks');
    ?>
</main>

<?php
get_footer();
