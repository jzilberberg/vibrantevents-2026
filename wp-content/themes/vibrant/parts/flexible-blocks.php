<?php
if(!$blocks || !is_array($blocks) || count($blocks) < 0) {
	return;
}

$blockCount = count($blocks);
echo "<!-- Flexible Content Blocks: ".$blockCount." -->";

$blocksCounter = 1;
foreach ($blocks as $block) {
    $blockName = $block['acf_fc_layout'];
    if ($blocksCounter == 1 && ($blockName == 'hero_banner_for_landing_page' || $blockName == 'hero_banner_full_screen_height')) {
        echo "<!-- Block ".$blocksCounter." of ".$blockCount." : ".$block['acf_fc_layout']." -->";
        echo '<div id="hero">';
    } else if($blocksCounter == 2) {
        echo '<div id="main-content">';
    }

	$blockFilePath = get_template_directory() . '/parts/blocks/' . $block['acf_fc_layout'] . '.php';

	if (!file_exists($blockFilePath)):
		$myfile = fopen( get_template_directory()."/parts/blocks/".$block['acf_fc_layout'].".php", "w") or die("Unable to open file!");
		$txt = '<section id="'.$block['acf_fc_layout'].'"><div style="text-align: center; font-style: italic; border: 1px solid red; padding: 5px;">There is no block file with the name '.$block['acf_fc_layout'].'.<br>Please create one to display the entered content.</div></section>';
		fwrite($myfile, $txt);
		fclose($myfile);
	endif;

	if (file_exists($blockFilePath)) {
        echo "<!-- Block ".$blocksCounter." of ".$blockCount." : ".$block['acf_fc_layout']." -->";
        include $blockFilePath;
    }

    // Close hero wrapper ONLY if it was opened
    if ($blocksCounter == 1 && ($blockName == 'hero_banner_for_landing_page' || $blockName == 'hero_banner_full_screen_height')) {
        echo "</div>";
    }

    // Close main-content wrapper ONLY if it was opened
    if ($blocksCounter == $blockCount && $blockCount >= 2) {
        echo "</div>";
    }

    $blocksCounter++;
}
