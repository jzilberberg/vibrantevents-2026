<?php
if(!$block){
    return;
}

$hideSection = $block['hide_section'];
$heading = $block['page_top_heading_text'];
$sectionBottomPadding = $block['page_top_heading_bottom_padding'];
$subheading = $block['page_top_subheading_text'];
$bgColor = $block['page_top_heading_background_color'];

if($sectionBottomPadding == '') {
    $sectionPaddingStyle = 'padding: 60px 0 0 0;';
} else {
    $sectionPaddingStyle = 'padding: 60px 0 '.$sectionBottomPadding.'px 0;';
}
?>

<?php if($hideSection == false){ ?>
    <section id="page-top-heading" class="wow fadeInUp" data-wow-delay="0.3s" style="visibility: hidden; background-color: <?php echo $bgColor; ?>; <?php echo $sectionPaddingStyle; ?>">
        <div class="container">
            <div class="heading"><?php echo $heading; ?></div> <!--TODO: Add H1 tag for SEO and accessibility-->
            <?php if($subheading != '') { ?>
                <div class="subheading"><?php echo $subheading; ?></div> <!--TODO: Add H2 tag for SEO and accessibility-->
            <?php } ?>
        </div>
    </section>
<?php } ?>