<?php
if(!$block){
    return;
}
$hide_section = $block['hide_section'];
$background_color = $block['background_color'];
$spacer = $block['spacer'];
?>

<?php if($hide_section==false) { ?>
    <section class="<?php echo $spacer; ?>" style="background-color: <?php echo 'var(--'.$background_color.')'; ?>;"></section>
<?php } ?>