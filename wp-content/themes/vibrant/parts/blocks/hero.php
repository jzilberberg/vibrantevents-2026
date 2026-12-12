<?php
if(!$block){
    return;
}

$hide_section = $block['hide_section'];
$height = $block['hero_height'];
$heading = $block['heading'];
$sub_heading = $block['sub_heading'];
$background_image = $block['background_image'];
$background_vertical_alignment = $block['background_vertical_alignment'];
$background_horizontal_alignment = $block['background_horizontal_alignment'];
$img = '';
$imgAlt = '';
if(isset($background_image) && is_array($background_image)) {
    $img = $background_image['url'];
    $imgAlt = $background_image['alt'];
}
?>

<?php if($hide_section==false) { ?>
    <section id="hero-section" style="height: <?php echo $height; ?>px; background-image: url(<?php echo $img; ?>); background-position: <?php echo $background_vertical_alignment; ?> <?php echo $background_horizontal_alignment; ?>" title="<?php echo $imgAlt; ?>">
        <div class="container">
            <h1 class="wow fadeInUp" style="visibility: hidden;"><?php echo $heading; ?></h1>
            <?php if(isset($sub_heading) && !empty($sub_heading)) { ?>
                <h2 class="wow fadeInUp" style="visibility: hidden;"><?php echo $sub_heading; ?></h2>
            <?php } ?>
        </div>
    </section>
<?php } ?>