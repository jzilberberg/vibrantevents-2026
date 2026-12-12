<?php
if(!$block){
    return;
}

$hide_section = $block['hide_section'];
$bgColor = $block['free_form_section_background_color'];
$content = $block['free_form_section_content'];
$topPadding = $block['free_form_section_top_padding'];
$width = $block['width'];
?>

<?php if($hide_section==false) { ?>
    <section class="free-form-section" style="background-color: <?php echo $bgColor; ?>; padding-top: <?php echo $topPadding; ?>px;">
        <?php if($width == "container") { ?><div class="container"><?php } ?>
            <div class="free-form-content">
                <div class="wow fadeInUp" style="visibility: hidden;"><?php echo $content; ?></div>
            </div>
        <?php if($width == "container") { ?></div><?php } ?>
    </section>
<?php } ?>