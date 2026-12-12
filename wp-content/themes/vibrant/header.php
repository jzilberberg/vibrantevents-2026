<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package ENGIE
 */

$googleAnalytics = get_field('google_analytics', 'options');
if ($googleAnalytics) {
    $includeGoogleAnalytics = $googleAnalytics['include_google_analytics'];
    $googleAnalyticsIDDev   = $googleAnalytics['google_analytics_id_dev'];
    $googleAnalyticsIDProd  = $googleAnalytics['google_analytics_id_prod'];
    $googleTagManagerIDDev  = $googleAnalytics['google_tag_manager_id_dev'];
    $googleTagManagerIDProd = $googleAnalytics['google_tag_manager_id_prod'];
}

if($_SERVER['HTTP_HOST'] == 'vibrantevents.net' || $_SERVER['HTTP_HOST'] == 'www.vibrantevents.net') {
    $googleAnalyticsID = $googleAnalyticsIDProd;
    $googleTagManagerID = $googleTagManagerIDProd;
} else {
    $googleAnalyticsID = $googleAnalyticsIDDev;
    $googleTagManagerID = $googleTagManagerIDDev;
}
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=5, user-scalable=yes, shrink-to-fit=no">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preload" href="https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700;900&display=swap" as="style" onload="this.onload=null;this.rel='stylesheet'">

    <?php if(isset($includeGoogleAnalytics) && $includeGoogleAnalytics == 'ga') { ?>
    <!-- Global site tag (gtag.js) - Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo $googleAnalyticsID;?>"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());

        gtag('config', '<?php echo $googleAnalyticsID;?>');
    </script>
    <?php } else if(isset($includeGoogleAnalytics) && $includeGoogleAnalytics == 'gtm') { ?>
        <!-- Google Tag Manager -->
        <script>
        (function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
                new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
            j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
            'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
        })(window,document,'script','dataLayer','<?php echo $googleTagManagerID; ?>');
        </script>
        <!-- End Google Tag Manager -->

        <!-- Start Enable Consent Mode v2-->
<!--        <script>-->
<!--        const revokeListeners = [];-->
<!--        window.addRevokeListener = (callback) => {-->
<!--            revokeListeners.push(callback);-->
<!--        };-->
<!--        document.addEventListener("cmplz_revoke", function (e) {-->
<!--            cmplz_set_cookie('cmplz_consent_mode', 'revoked', false );-->
<!--            revokeListeners.forEach((callback) => {-->
<!--                callback();-->
<!--            });-->
<!--        });-->
<!--    -->
<!--        const consentListeners = [];-->
<!--        /**-->
<!--         * Called from GTM template to set callback to be executed when user consent is provided.-->
<!--         * @param callback-->
<!--         */-->
<!--        window.addConsentUpdateListener = (callback) => {-->
<!--            consentListeners.push(callback);-->
<!--        };-->
<!--        document.addEventListener("cmplz_fire_categories", function (e) {-->
<!--            var consentedCategories = e.detail.categories;-->
<!--            const consent = {-->
<!--                'security_storage': "granted",-->
<!--                'functionality_storage': "granted",-->
<!--                'personalization_storage':  cmplz_in_array( 'preferences', consentedCategories ) ? 'granted' : 'denied',-->
<!--                'analytics_storage':  cmplz_in_array( 'statistics', consentedCategories ) ? 'granted' : 'denied',-->
<!--                'ad_storage': cmplz_in_array( 'marketing', consentedCategories ) ? 'granted' : 'denied',-->
<!--                'ad_user_data': cmplz_in_array( 'marketing', consentedCategories ) ? 'granted' : 'denied',-->
<!--                'ad_personalization': cmplz_in_array( 'marketing', consentedCategories ) ? 'granted' : 'denied',-->
<!--            };-->
<!--    -->
<!--            //don't use automatic prefixing, as the TM template needs to be sure it's cmplz_.-->
<!--            let consented = [];-->
<!--            for (const [key, value] of Object.entries(consent)) {-->
<!--                if (value === 'granted') {-->
<!--                    consented.push(key);-->
<!--                }-->
<!--            }-->
<!--            cmplz_set_cookie('cmplz_consent_mode', consented.join(','), false );-->
<!--            consentListeners.forEach((callback) => {-->
<!--                callback(consent);-->
<!--            });-->
<!--        });-->
<!--        </script>-->
        <!-- End Enable Consent Mode v2-->
    <?php } ?>

    <?php wp_head(); ?>

    <link rel="icon" type="image/png" href="/favicon-96x96.png" sizes="96x96" />
    <link rel="icon" type="image/svg+xml" href="/favicon.svg" />
    <link rel="shortcut icon" href="/favicon.ico" />
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png" />
    <link rel="manifest" href="/site.webmanifest" />
</head>

<body <?php body_class(); ?>>
<?php
wp_body_open();

global $post;
$pageSlug = '';
if(isset($post->post_name)) {
    $pageSlug = $post->post_name;
}
//echo '<!-- Page Slug: '.$pageSlug.' -->';
?>

<?php
$siteOptions = get_field('site_options', 'options');
$headerLogo = $siteOptions['main_logo'];
$headerArea = get_field('header_area', 'options');
if ($headerArea) {
    $headerHeight = $headerArea['header_height'];
    $fixedHeader = $headerArea['fixed_header'];
    $headerLogoPosition = $headerArea['header_logo_position'];
    $headerBGColor = $headerArea['header_background_color'];
    $headerLinksPosition = $headerArea['header_links_position'];
    $headerLinksBGColor = $headerArea['header_links_background_color'];
}

if ($headerLogoPosition == 'center') {
    $headerLogoPositionClass = 'header-logo-center';
} elseif ($headerLogoPosition == 'right') {
    $headerLogoPositionClass = 'header-logo-right';
} else {
    $headerLogoPositionClass = 'header-logo-left';
}

if ($headerLinksPosition == 'center') {
    $headerLinksPositionClass = 'header-links-center';
} elseif ($headerLinksPosition == 'right') {
    $headerLinksPositionClass = 'header-links-right';
} else {
    $headerLinksPositionClass = 'header-links-left';
}
?>
<div id="page" class="site <?php echo $pageSlug; ?> <?php echo $fixedHeader ? 'fixed' : ''; ?>">
	<header style="background-color: <?php echo $headerBGColor; ?>; height: <?php echo esc_attr($headerHeight); ?>px; <?php echo $headerLogoPosition == 'center' ? "flex-direction: column;" : '' ?>">
        <a class="skip-link screen-reader-text" href="#main-content"><?php esc_html_e( 'Skip to content', 'site-text-domain' ); ?></a>
        <?php
        if ( !empty($headerLogo) && isset($headerLogo['url']) ): ?>
            <div class="header-logo <?php echo esc_attr($headerLogoPositionClass); ?>">
                <a href="<?php echo esc_url(home_url()); ?>" title="<?php echo esc_attr(get_bloginfo('name')); ?>" aria-label="<?php echo esc_attr(get_bloginfo('name')); ?>">
                    <figure role="none">
                        <img src="<?php echo esc_url($headerLogo['url']); ?>" alt="<?php echo esc_attr($headerLogo['alt'] ?: 'Site Logo'); ?>" title="<?php echo esc_attr($headerLogo['alt'] ?: 'Site Logo'); ?>" />
                    </figure>
                </a>
            </div>
        <?php endif; ?>

        <div id="top-nav" class="<?php echo esc_attr($headerLinksPositionClass); ?>" style="<?php echo $headerLinksBGColor ? 'background-color: '.esc_attr($headerLinksBGColor).';' : ''; ?>">
            <div role="navigation" <?php echo $headerLinksPosition == 'center' ? 'class="container"' : '' ?>>
                <?php
                wp_nav_menu([
                    'menu'            => 'Main Menu',  // Use the menu name here
                    'container'       => false,
                    'menu_class'      => 'header-links',
                    'fallback_cb'     => false,
                    //'walker'       => new Walker_Nav_Aria_Label()
                ]);

                $searchSettings = get_field('search_settings', 'options');
                $includeSearch = $searchSettings ? $searchSettings['include_search'] : false;

                if ($includeSearch) {
                ?>

                    <div class="search-icon" role="button" tabindex="0">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </div>
                    <div id="search">
                        <div class="search-input container">
                            <form role="search" method="get" id="searchform" class="searchform search-input-box" action="/">
                                <!-- Search input -->
                                <input type="search" name="s" value="" class="form-control ds-input" placeholder="Search Keyword...">

                                <!-- Hidden input to ensure only posts are searched -->
                                <input type="hidden" name="post_type" value="page">

                                <input type="submit" class="d-none" id="searchsubmit" value="Search" />
                            </form>
                        </div>
                    </div>

                <?php } ?>
            </div>
        </div>
        <div id="mobile-nav">
            <div class="enumenu_ul" style="display: none;" role="navigation">
                <?php
                wp_nav_menu([
                    'menu'            => 'Main Menu',  // Use the menu name here
                    'container'       => false,
                    'fallback_cb'     => false,
                    //'walker'       => new Walker_Nav_Aria_Label()
                ]);
                if ($includeSearch) {
                ?>
                    <div class="search-input">
                        <form action='/' id='search-form' method='get' target='_top'>
                            <input type="search" name='s' class="form-control ds-input"  placeholder="Search..." value="">
                            <button class="btn btn-blank-search mobile-search-submit" type='submit'></button>
                        </form>
                    </div>
                <?php } ?>
            </div>
        </div>
    </header>