<?php
if(!$block){
    return;
}

$hideSection = $block['hide_section'];
$bgColor = $block['section_heading_background_color'];
$section_top_padding = $block['section_top_padding'];
$section_bottom_padding = $block['section_bottom_padding'];
$heading = $block['section_heading_heading'];
$subHeading = $block['section_heading_subheading'];
$width = $block['width'];

?>

<?php if($hideSection==false){ ?>
    <section class="section-heading" style="padding-top: <?php echo $section_top_padding; ?>px; padding-bottom: <?php echo $section_bottom_padding; ?>px; background-color: <?php echo $bgColor; ?>;">
        <?php if($width == "container") { ?><div class="container"><?php } ?>
            <h2><?php echo $heading; ?></h2>
            <?php if($subHeading != "") { ?>
                <h3><?php echo $subHeading; ?></h3>
            <?php } ?>
        <?php if($width == "container") { ?></div><?php } ?>
    </section>
<?php } ?>