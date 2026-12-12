<?php
if(!$block){
    return;
}

$hide_section = $block['hide_section'];
$background_color = $block['background_color'];
$venue = $block['venue'];
$location = $block['location'];
?>

<?php if($hide_section==false) { ?>
    <section id="portfolio-top-heading" class="wow fadeInUp" data-wow-delay="0.3s" style="visibility: hidden; background-color: <?php echo $background_color; ?>;">
        <div class="container">
            <h2><?php echo $venue; ?>, <?php echo $location; ?></h2>
        </div>
    </section>
<?php } ?>