<div class="cta-btn">
    <?php
    $banner_buttons = get_query_var( 'banner_buttons' );
    $parent_name = (get_query_var( 'parent_name' ) && get_query_var( 'parent_name' ) != '') ? get_query_var( 'parent_name' ) : '';
    $parent_key = get_query_var( 'parent_key' );

    if($banner_buttons && is_array($banner_buttons) && count($banner_buttons) > 0):
        foreach ($banner_buttons['buttons'] as $key=>$button): ?>
            <?php
            $link = $button['button_link'];

            $button_icon = $button['button_icon'];
            $button_background_color       = normalizedFieldValue($button['button_background_color'], 'transparent');
            $button_hover_background_color = normalizedFieldValue($button['button_hover_background_color'], 'transparent');
            $button_outline_color          = normalizedFieldValue($button['button_outline_color'], 'transparent');
            $button_hover_outline_color    = normalizedFieldValue($button['button_hover_outline_color'], 'transparent');
            $button_text_color             = normalizedFieldValue($button['button_text_color'], 'transparent');
            $button_hover_text_color       = normalizedFieldValue($button['button_hover_text_color'], 'transparent');
            $modal_window_video = $button['modal_window_video'];
            $modal_window_text_and_images = $button['modal_window_for_text_and_images'];
            $modal_window_text_and_images_content = $button['modal_window_for_text_and_images_content'];

            if($link):
            ?>
                <a
                href="<?php echo $link['url']?>" target="<?php echo $link['target']; ?>"
                id="btn-wrap_<?php echo $parent_name; ?>_<?php echo $parent_key; ?>-<?php echo $key; ?>"
                class="btn btn-wrap test1 <?php echo $modal_window_video && !$modal_window_text_and_images ? 'popup-youtube' : ''; ?> <?php echo $modal_window_text_and_images && !$modal_window_video ? 'popup-text-and-images' : ''; ?> <?php if($button_background_color=='transparent') { ?>small-btn <?php } ?>">
                    <span role="button" tabindex="0"><?php echo $link['title']; ?> <?php echo ($button_icon) ? $button_icon : '';?></span>
                </a>

                <style>
                .cta-btn a#btn-wrap_<?php echo $parent_name; ?>_<?php echo $parent_key; ?>-<?php echo $key; ?> {
                    <?php if ($button_background_color !== 'transparent') : ?>
                        background-color: var(--<?php echo str_replace('bg-', '', $button_background_color); ?>);
                    <?php else: ?>
                        background-color: transparent;
                    <?php endif; ?>
                    <?php if ($button_text_color !== 'transparent') : ?>
                        color: var(--<?php echo str_replace('text-color-', '', $button_text_color); ?>);
                    <?php endif; ?>
                    <?php if ($button_outline_color !== 'transparent') : ?>
                        border-color: var(--<?php echo str_replace('border-', '', $button_outline_color); ?>);
                    <?php else: ?>
                        border-color: transparent;
                    <?php endif; ?>
                }
                .cta-btn a#btn-wrap_<?php echo $parent_name; ?>_<?php echo $parent_key; ?>-<?php echo $key; ?>:hover {
                    <?php if ($button_hover_background_color !== 'transparent') : ?>
                        background-color: var(--<?php echo str_replace('bg-', '', $button_hover_background_color); ?>);
                    <?php else: ?>
                        background-color: transparent;
                    <?php endif; ?>
                    <?php if ($button_hover_text_color !== 'transparent') : ?>
                        color: var(--<?php echo str_replace('hover-text-color-', '', $button_hover_text_color); ?>);
                    <?php endif; ?>
                    <?php if ($button_hover_outline_color !== 'transparent') : ?>
                        border-color: var(--<?php echo str_replace(['border-', '-hover'], '', $button_hover_outline_color); ?>);
                    <?php else: ?>
                        border-color: transparent;
                    <?php endif; ?>
                }
                </style>

                <?php if ($modal_window_text_and_images && !$modal_window_video): ?>
                    <div id="popup-text-and-images-content_<?php echo $parent_name; ?>_<?php echo $parent_key; ?>-<?php echo $key; ?>" class="mfp-hide popup-text-and-images-content">
                        <div id="popupContent">
                            <?php echo $modal_window_text_and_images_content; ?>
                        </div>
                    </div>
                <?php endif; ?>

            <?php endif; ?>
        <?php endforeach; ?>
    <?php endif; ?>
</div>