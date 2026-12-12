<?php
if(!$block){
    return;
}

$hide_section = $block['hide_section'];
$width = $block['width'];
$max_width = $block['max_width'];
$section_top_padding = $block['section_top_padding'];
?>

<?php if($hide_section==false) { ?>
    <section class="full-line">
        <?php if($width == "container") { ?><div class="container"><?php } ?>
            <div class="divider" style="max-width: <?php echo $max_width; ?>px; padding-top: <?php echo $section_top_padding; ?>px;"></div>
        <?php if($width == "container") { ?></div><?php } ?>
    </section>
<?php } ?>