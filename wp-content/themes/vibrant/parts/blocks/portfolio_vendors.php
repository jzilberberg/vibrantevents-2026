<?php
if(!$block){
    return;
}

$hide_section = $block['hide_section'];
$topPadding = $block['top_padding'];
$background_color = $block['background_color'];
$decor = $block['decor'];
$planner = $block['planner'];
$stationer = $block['stationer'];
$entertainment = $block['entertainment'];
?>

<?php if($hide_section==false) { ?>
    <section id="portfolio-vendors" style="padding-top: <?php echo $topPadding; ?>px; background-color: <?php echo $background_color; ?>;">
        <div class="container">
            <div class="vendors">
                <?php if(!empty($decor)) { ?>
                    <div class="vendor">
                        <h3>Decor</h3>
                        <div id="decor"><?php echo $decor; ?></div>
                    </div>
                <?php } ?>
                <?php if(!empty($planner)) { ?>
                    <div class="vendor">
                        <h3>Planner</h3>
                        <div id="planner"><?php echo $planner; ?></div>
                    </div>
                <?php } ?>
                <?php if(!empty($stationer)) { ?>
                    <div class="vendor">
                        <h3>Stationer</h3>
                        <div id="stationer"><?php echo $stationer; ?></div>
                    </div>
                <?php } ?>
                <?php if(!empty($entertainment)) { ?>
                    <div class="vendor">
                        <h3>Entertainment</h3>
                        <div id="entertainment"><?php echo $entertainment; ?></div>
                    </div>
                <?php } ?>
            </div>

        </div>
    </section>
<?php } ?>