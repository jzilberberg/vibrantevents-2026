<?php
if(!$block){
    return;
}

$hide_section = $block['hide_section'];
$img = '';
$imgAlt = '';
if(isset($block['background_image']) && is_array($block['background_image'])) {
    $img = $block['background_image']['url'];
    $imgAlt = $block['background_image']['alt'];
}
$width = $block['width'];
$background_image_vertical_position = $block['background_image_vertical_position']
?>

<?php if($hide_section==false) { ?>
    <section class="full-width-image">
        <?php if($width == "with-margins") { ?><div class="with-margins"><?php } ?>
            <div class="bg-image" style="background-image: url(<?php echo $img; ?>); background-position-y: <?php echo $background_image_vertical_position; ?>%;" title="<?php echo $imgAlt; ?>"></div>
        <?php if($width == "with-margins") { ?></div><?php } ?>
    </section>
<?php } ?>

<script>
    document.addEventListener('scroll', () => {
        document.querySelectorAll('.full-width-image .bg-image').forEach(bg => {
            const rect = bg.parentElement.getBoundingClientRect();
            const offset = rect.top * -0.2; // adjust speed
            bg.style.transform = `translateY(${offset}px)`;
        });
    });
</script>
