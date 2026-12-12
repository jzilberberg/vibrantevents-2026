<?php
/**
 * Site functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package ENGIE
 */

if ( ! defined( '_S_VERSION' ) ) {
    // Replace the version number of the theme on each release.
    define( '_S_VERSION', '1.0.0' );
}

// Disable WP Admin
function prevent_wp_login() {
    if(
        $_SERVER['HTTP_HOST'] == 'www.vibrantevents.net' ||
        $_SERVER['HTTP_HOST'] == 'vibrantevents.net'
    ) {
        // WP tracks the current page - global the variable to access it
        global $pagenow;
        // Check if a $_GET['action'] is set, and if so, load it into $action variable
        $action = (isset($_GET['action'])) ? $_GET['action'] : '';
        // Check if we're on the login page, and ensure the action is not 'logout'
        if( $pagenow == 'wp-login.php' && ( ! $action || ( $action && ! in_array($action, array('logout', 'lostpassword', 'rp', 'resetpass'))))) {
            // Load the home page url
            $page = get_bloginfo('url');
            // Redirect to the home page
            wp_redirect($page);
            // Stop execution to prevent the page loading for any reason
            exit();
        }
    }
}
//add_action('init','prevent_wp_login');

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */

// ENABLE COMPLIANZ DEBUG MODE
add_filter( 'cmplz_debug', '__return_true' );

function site_setup() {
    /*
    * Make theme available for translation.
    * Translations can be filed in the /languages/ directory.
    * If you're building a theme based on site-text-domain, use a find and replace
    * to change 'site-text-domain' to the name of your theme in all the template files.
    */
    // This line is needed if the value of 'site-text-domain' is different than the theme folder name
    load_theme_textdomain( 'site-text-domain', get_template_directory() . '/languages' );

    // Add default posts and comments RSS feed links to head.
    add_theme_support( 'automatic-feed-links' );

    /*
    * Let WordPress manage the document title.
    * By adding theme support, we declare that this theme does not use a
    * hard-coded <title> tag in the document head, and expect WordPress to
    * provide it for us.
    */
    add_theme_support( 'title-tag' );

    /*
    * Enable support for Post Thumbnails on posts and pages.
    *
    * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
    */
    add_theme_support( 'post-thumbnails' );

    // This theme uses wp_nav_menu() in one location.
    register_nav_menus(
        array(
            'menu-1' => esc_html__( 'Primary', 'site-text-domain' ),
        )
    );

    /*
    * Switch default core markup for search form, comment form, and comments to output valid HTML5.
    */
    add_theme_support(
        'html5',
        array(
            'search-form',
            'comment-form',
            'comment-list',
            'gallery',
            'caption',
            'style',
            'script',
        )
    );

    // Set up the WordPress core custom background feature. Add support for Custom Backgrounds defined by the user in the customizer.
    add_theme_support(
        'custom-background',
        apply_filters(
            'site_custom_background_args',
            array(
                'default-color' => 'ffffff',
                'default-image' => '',
            )
        )
    );

    // Add theme support for selective refresh for widgets. Gives users a faster, smoother preview when editing widgets.
    add_theme_support( 'customize-selective-refresh-widgets' );

    /*
    * Add support for core custom logo. Adds ability to set a custom logo in the customizer.
    *
    * @link https://codex.wordpress.org/Theme_Logo
    */
    add_theme_support(
        'custom-logo',
        array(
            'height'      => 250,
            'width'       => 250,
            'flex-width'  => true,
            'flex-height' => true,
        )
    );
}
add_action( 'after_setup_theme', 'site_setup' );

/*
* Register widget area.
* @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
*/
function site_widgets_init() {
    register_sidebar(
        array(
            'name'          => esc_html__( 'Sidebar', 'site-text-domain' ),
            'id'            => 'sidebar-1',
            'description'   => esc_html__( 'Add widgets here.', 'site-text-domain' ),
            'before_widget' => '<section id="%1$s" class="widget %2$s">',
            'after_widget'  => '</section>',
            'before_title'  => '<h2 class="widget-title">',
            'after_title'   => '</h2>',
        )
    );
}
add_action( 'widgets_init', 'site_widgets_init' );

// DISABLE XML-RPC
add_filter('xmlrpc_enabled', '__return_false');

// Remove emojis js
remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('wp_print_styles', 'print_emoji_styles');

// Remove WP version number from being publicly available
remove_action('wp_head', 'wp_generator');

// REPLACE DEFAULT JQUERY WITH CDN VERSION
function modify_jquery() {
    if (!is_admin()) {
        // comment out the next two lines to load the local copy of jQuery
        wp_deregister_script('jquery');
        wp_register_script('jquery', 'https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js', false, '3.7.1', false);
        wp_enqueue_script('jquery');
    }
}
add_action('init', 'modify_jquery');

// Enqueue scripts and styles.
function this_site_scripts() {
    $rand = time();

    wp_enqueue_style('local_fonts', get_template_directory_uri() . '/assets/css/fonts-local.css', [], $rand, 'all');
    wp_enqueue_style('poppins', 'https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700&display=swap', array(), '1', 'all');
    wp_enqueue_style('header', get_template_directory_uri() . '/assets/css/header.css', [], $rand, 'all');
    wp_enqueue_style('blocks', get_template_directory_uri() . '/assets/css/blocks.css', [], $rand, 'all');
    wp_enqueue_style('blog', get_template_directory_uri() . '/assets/css/blog.css', [], $rand, 'all');
    wp_enqueue_style('complianz-style', get_template_directory_uri() . '/assets/css/complianz.css', [], $rand, 'all');
    wp_enqueue_style('font-awesome-cdn', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css', [],'6.5.0');
    wp_enqueue_style( 'material_icons_css', "https://fonts.googleapis.com/icon?family=Material+Icons&display=swap", array(), '1.0', 'all');
    wp_enqueue_style( 'material_icons_outlined_css', "https://fonts.googleapis.com/icon?family=Material+Icons+Outlined&display=swap", array(), '1.0', 'all');
    //wp_enqueue_style('font-awesome', get_template_directory_uri() . '/assets/css/all.css', [], $rand, 'all');
    wp_enqueue_style('animation-style', get_template_directory_uri() . '/assets/css/animate.css', [], $rand, 'all');
    wp_enqueue_style('magnific-popup', get_template_directory_uri() . '/assets/css/magnific-popup.css', [], '1.0');
    wp_enqueue_style('splide', 'https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/css/splide-core.min.css', [], '4.1.4', 'all');
    wp_enqueue_style('bootstrap','//cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css', [], '4.6.2');
    wp_enqueue_style('footer', get_template_directory_uri() . '/assets/css/footer.css', [], $rand, 'all');
    wp_enqueue_style('main-style', get_stylesheet_uri(), [], $rand, 'all');

    wp_enqueue_script( 'functions-not-deferred', get_template_directory_uri() . '/assets/js/functions_not_deferred.js', [], $rand, false);
    wp_enqueue_script('jquery.magnific-popup', get_template_directory_uri() . '/assets/js/magnific-popup.js', ['jquery'], '1.0', true );
    wp_enqueue_script( 'mobile-menu', get_template_directory_uri() . '/assets/js/mobile_menu.js', array(), _S_VERSION, true);
    wp_enqueue_script( 'wow-js', get_template_directory_uri() . '/assets/js/wow.min.js', ['jquery'], filemtime( get_template_directory() . '/assets/js/wow.min.js' ), true);
    wp_enqueue_script( 'splide_js', 'https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/js/splide.min.js', array ( 'jquery' ), '4.1.4', true);
    wp_enqueue_script( 'bootstrap', '//cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js', ['jquery'], '4.6.2', true);
    wp_enqueue_script( 'general', get_template_directory_uri() . '/assets/js/general.js', [], $rand, true);
    wp_enqueue_script( 'prefixfree', 'https://cdn.jsdelivr.net/npm/prefixfree@1.0.0/prefixfree.min.js', array ( 'jquery' ), '1.0.7', true);

}
add_action( 'wp_enqueue_scripts', 'this_site_scripts' );

// LOAD CUSTOM ADMIN STYLES FOR THE EDITOR
function load_admin_style() {
    $rand = time();
    wp_enqueue_style( 'admin_editor_styles_css', get_stylesheet_directory_uri() . '/assets/css/editor-style.css', false, '1.0' );
}
add_action( 'admin_enqueue_scripts', 'load_admin_style' );

// Implement the Custom Header feature.
require get_template_directory() . '/inc/custom-header.php';

// Customizer additions.
require get_template_directory() . '/inc/customizer.php';

// Load Jetpack compatibility file.
if ( defined( 'JETPACK__VERSION' ) ) {
    require get_template_directory() . '/inc/jetpack.php';

// Custom template tags for this theme.
require get_template_directory() . '/inc/template-tags.php';
}

// INCLUDE PAGES IN SEARCH RESULTS - ADD CUSTOM POST TYPES AS NEEDED HERE TOO
function types_to_include_in_search( $query ) {
    // Never modify admin queries
    if ( is_admin() || !$query->is_main_query() ) {
        return;
    }

    // Only modify frontend search results
    if ( $query->is_search()) {
        $query->set( 'post_type', ['post', 'page'] );
    }
}
add_action( 'pre_get_posts', 'types_to_include_in_search' );

// Customize search results to order by most recent posts first
function custom_search_order($query) {
    // Ensure we're only modifying the main query on search pages
    if ($query->is_search() && $query->is_main_query()) {
        // Order by post date (DESC for most recent first)
        $query->set('orderby', 'date');
        $query->set('order', 'DESC');
    }
}
add_action('pre_get_posts', 'custom_search_order');

// Add custom body classes
function site_body_classes( $classes ) {
    // Adds a class of hfeed to non-singular pages.
    if ( ! is_singular() ) {
        $classes[] = 'hfeed';
    }

    // Adds a class of no-sidebar when there is no sidebar present.
    if ( ! is_active_sidebar( 'sidebar-1' ) ) {
        $classes[] = 'no-sidebar';
    }

    return $classes;
}
add_filter( 'body_class', 'site_body_classes' );

// Add a pingback url auto-discovery header for single posts, pages, or attachments.
function site_pingback_header() {
    if ( is_singular() && pings_open() ) {
        printf( '<link rel="pingback" href="%s">', esc_url( get_bloginfo( 'pingback_url' ) ) );
    }
}
add_action( 'wp_head', 'site_pingback_header' );

// Allow SVG Uploads
function allow_svg_uploads($mimes) {
    $mimes['svg'] = 'image/svg+xml';
    return $mimes;
}
add_filter('upload_mimes', 'allow_svg_uploads');

// Optional: Fix media preview in admin area for SVGs
function fix_svg_display() {
    echo '<style>
        .attachment-266x266, .thumbnail img {
            width: 100% !important;
            height: auto !important;
        }
    </style>';
}
add_action('admin_head', 'fix_svg_display');

// DYNAMIC ROBOTS META TAG BASED ON ENVIRONMENT
add_filter('wp_robots', function($robots) {
    // Detect environment based on domain
    $host = parse_url(home_url(), PHP_URL_HOST);

    if (strpos($host, 'sg-host.com') !== false) {
        // DEV environment — discourage indexing
        $robots['noindex'] = true;
        $robots['nofollow'] = true;

        // Optional: remove other directives
        unset($robots['max-image-preview']);
        unset($robots['max-snippet']);
        unset($robots['max-video-preview']);
    } else {
        // PROD environment — allow indexing
        $robots['index'] = true;
        $robots['follow'] = true;
        $robots['max-image-preview'] = 'large';
        $robots['max-snippet'] = -1;
        $robots['max-video-preview'] = -1;
    }

    return $robots;
});

// REMOVE WIDTH AND HEIGHT ATTRIBUTES FOR NEW IMAGES BEING ADDED TO POSTS
add_filter( 'post_thumbnail_html', 'remove_width_attribute', 10 );
add_filter( 'image_send_to_editor', 'remove_width_attribute', 10 );
add_filter( 'get_image_tag', 'remove_width_attribute', 10 );

// REMOVE WIDTH AND HEIGHT ATTRIBUTES FOR EXISTING IMAGES IN POSTS THAT HAD ATTRIBUTES INCLUDED PRIOR TO ADDING THIS SCRIPT AND THE 3 CALLS DIRECTLY ABOVE THIS NOTE, TO ENSURE NEW IMAGES DO NOT HAVE ATTRIBUTES INCLUDED
add_filter('acf_the_content', 'remove_width_attribute', 10);
add_filter('the_content', 'remove_width_attribute', 10);
add_filter('get_avatar','remove_width_attribute', 10);

function remove_width_attribute( $html ) {
    // Loop through all <img> tags
    if (preg_match_all('/<img[^>]+>/ims', $html, $matches)) {
        foreach ($matches as $match) {
            // Replace all occurences of width/height
            $clean = preg_replace('/(width|height)=["\'\d%\s]+/ims', "", $match);
            // Replace with result within html
            $html = str_replace($match, $clean, $html);
            //error_log($match);
        }
    }
    return $html;
}

// INCLUDE TITLE ATTRIBUTE WHEN SELECTING AN IMAGE IN ANY WYSIWIG FIELD
add_action('admin_enqueue_scripts', function() {
    wp_add_inline_script('media-editor', <<<JS
    wp.media.editor.send.attachment = function(props, attachment) {
        var alt = attachment.alt;
        var title = attachment.title;
        var html = '<img src="' + attachment.url + '" alt="' + alt + '" title="' + title + '" />';
 
        window.send_to_editor(html);
    };
JS);
});
add_filter('render_block_core/image', function($content, $block) {
    if (!empty($block['attrs']['id'])) {
        $title = get_the_title($block['attrs']['id']);
        if (!preg_match('/title="[^"]*"/', $content)) {
            $content = preg_replace('/<img\s/', '<img title="' . esc_attr($title) . '" ', $content, 1);
        }
    }
    return $content;
}, 10, 2);
//

// CUSTOM WALKER TO ADD ARIA-LABELS TO MENU ITEMS
//class Walker_Nav_Aria_Label extends Walker_Nav_Menu {
//    function start_el(&$output, $item, $depth = 0, $args = [], $id = 0) {
//        $title = esc_attr($item->title);
//        $url = esc_url($item->url);
//        $target = !empty($item->target) ? ' target="' . esc_attr($item->target) . '"' : '';
//        $aria_label = $title;
//        if (preg_match('/blank/',$target)) {
//            $aria_label .= ' – link opens in a new tab';
//        }
//
//        $output .= sprintf(
//            '<li><a href="%s"%s aria-label="%s">%s</a></li>',
//            $url,
//            $target,
//            $aria_label,
//            esc_html($item->title)
//        );
//    }
//}

// TinyMCE CUSTOM STYLES - CHANGE BACKGROUND COLOR OF ADMIN EDITOR SO IT'S NOT WHITE SO TEXT COLORED WHITE INSIDE THE FIELD IS VISIBLE
function my_tinymce_settings($init) {
    // Inject custom CSS directly into the editor iframe
    $init['content_style'] = "body { background-color: #ddd !important; }";
    return $init;
}
add_filter('tiny_mce_before_init', 'my_tinymce_settings');

// SET NUMBER OF POSTS PER PAGE FOR POSTS AND SEARCH PAGES
function custom_posts_per_page( $query ) {
    if ( $query->is_home() && $query->is_main_query() ) {
        $blogSettings = get_field( 'blog_settings', 'option' );
        $blogPostsPerPage = $blogSettings['blog_posts_per_page'];
        if($blogPostsPerPage == '' || !is_numeric($blogPostsPerPage)) {
            $blogPostsPerPage = 6; // Fallback value if the ACF field is not set
        }
        $query->set( 'posts_per_page', $blogPostsPerPage );
    }
    if ( $query->is_search() && $query->is_main_query() ) {
        $searchSettings = get_field( 'search_settings', 'option' );
        $searchResultsPerPage = $searchSettings['search_posts_per_page'];
        if($searchResultsPerPage == '' || !is_numeric($searchResultsPerPage)) {
            $searchResultsPerPage = 12; // Fallback value if the ACF field is not set
        }
        $query->set( 'posts_per_page', $searchResultsPerPage );
    }
}
add_action( 'pre_get_posts', 'custom_posts_per_page' );

// NORMALIZE ACF FIELD VALUE
if ( ! function_exists( 'normalizedFieldValue' ) ) {
    function normalizedFieldValue( $field, $default = '' ) {
        if ( is_array( $field ) && ! empty( $field ) ) {
            return $field['value'] ?? $default;
        }
        return $default;
    }
}

// ENQUEUE SELECT2 SWATCH SCRIPT FOR ADMIN ONLY ACF SELECT FIELDS TO SHOW COLOR SWATCHES WITH COLOR NAMES
// IN THE THOSE SELECT FIELDS THAT HAVE THE COLOR VALUES THAT ARE LISTED IN THE colorMap OBJECT IN select2-swatch.js
add_action('acf/input/admin_enqueue_scripts', function() {
    wp_enqueue_script('acf-select2-swatch',get_template_directory_uri() . '/assets/js/select2-swatch.js', ['jquery'], null,true);
});

// ADD A COLUMN TO THE PAGES LISTING IN THE ADMIN TO SHOW WHICH ACF BLOCKS ARE USED ON EACH PAGE
function add_acf_blocks_column($columns) {
    $columns['acf_blocks_used'] = 'Blocks Used';
    return $columns;
}

// GET ACF FLEXIBLE CONTENT FIELD LAYOUT LABELS
function get_acf_layout_labels($flex_field) {
    $field = get_field_object($flex_field);

    if (!$field || empty($field['layouts'])) {
        return [];
    }

    $labels = [];

    foreach ($field['layouts'] as $layout) {
        $labels[$layout['name']] = $layout['label'];
    }

    return $labels;
}

// FILL THE ACF BLOCKS USED COLUMN WITH THE LIST OF BLOCKS USED ON THE PAGE
function render_acf_blocks_column($column, $post_id) {
    if ($column !== 'acf_blocks_used') {
        return;
    }

    // CHANGE THIS to your flexible field name
    $flex_field = 'template_blocks';

    $rows = get_field($flex_field, $post_id);

    if (empty($rows) || !is_array($rows)) {
        echo '<span style="color:#999;">—</span>';
        return;
    }

    $labels = get_acf_layout_labels($flex_field);

    $output = [];

    foreach ($rows as $row) {
        $key = $row['acf_fc_layout'] ?? null;
        if ($key && isset($labels[$key])) {
            $output[] = $labels[$key];
        }
    }

    echo implode(', ', $output);
}

// HOOK INTO THE PAGES LISTING TO ADD THE COLUMN AND RENDER THE CONTENT
add_filter('manage_pages_columns', 'add_acf_blocks_column');
add_action('manage_pages_custom_column', 'render_acf_blocks_column', 10, 2);

/* Function for post duplication. Dups appear as drafts. User is redirected to the edit screen */
function rd_duplicate_post_as_draft(){
    global $wpdb;
    if (! ( isset( $_GET['post']) || isset( $_POST['post'])  || ( isset($_REQUEST['action']) && 'rd_duplicate_post_as_draft' == $_REQUEST['action'] ) ) ) {
        wp_die('No post to duplicate has been supplied!');
    }
    /*
     * Nonce verification
     */
    if ( !isset( $_GET['duplicate_nonce'] ) || !wp_verify_nonce( $_GET['duplicate_nonce'], basename( __FILE__ ) ) )
        return;
    /*
     * get the original post id
     */
    $post_id = (isset($_GET['post']) ? absint( $_GET['post'] ) : absint( $_POST['post'] ) );
    /*
     * and all the original post data then
     */
    $post = get_post( $post_id );
    /*
     * if you don't want current user to be the new post author,
     * then change next couple of lines to this: $new_post_author = $post->post_author;
     */
    $current_user = wp_get_current_user();
    $new_post_author = $current_user->ID;
    /*
     * if post data exists, create the post duplicate
     */
    if (isset( $post ) && $post != null) {
        /*
         * new post data array
         */
        $args = array(
            'comment_status' => $post->comment_status,
            'ping_status'    => $post->ping_status,
            'post_author'    => $new_post_author,
            'post_content'   => $post->post_content,
            'post_excerpt'   => $post->post_excerpt,
            'post_name'      => $post->post_name,
            'post_parent'    => $post->post_parent,
            'post_password'  => $post->post_password,
            'post_status'    => 'draft',
            'post_title'     => $post->post_title,
            'post_type'      => $post->post_type,
            'to_ping'        => $post->to_ping,
            'menu_order'     => $post->menu_order
        );
        /*
         * insert the post by wp_insert_post() function
         */
        $new_post_id = wp_insert_post( $args );
        /*
         * get all current post terms ad set them to the new post draft
         */
        $taxonomies = get_object_taxonomies($post->post_type); // returns array of taxonomy names for post type, ex array("category", "post_tag");
        foreach ($taxonomies as $taxonomy) {
            $post_terms = wp_get_object_terms($post_id, $taxonomy, array('fields' => 'slugs'));
            wp_set_object_terms($new_post_id, $post_terms, $taxonomy, false);
        }
        /*
         * duplicate all post meta using parameterized inserts
         */
        $post_meta_infos = $wpdb->get_results(
            $wpdb->prepare(
                "SELECT meta_key, meta_value FROM $wpdb->postmeta WHERE post_id = %d",
                $post_id
            )
        );

        if ( ! empty( $post_meta_infos ) ) {
            foreach ( $post_meta_infos as $meta_info ) {
                $meta_key   = $meta_info->meta_key;
                if ( $meta_key === '_wp_old_slug' ) {
                    continue;
                }

                // IMPORTANT: do NOT addslashes here; let $wpdb handle escaping
                $meta_value = $meta_info->meta_value;

                $wpdb->insert(
                    $wpdb->postmeta,
                    array(
                        'post_id'    => $new_post_id,
                        'meta_key'   => $meta_key,
                        'meta_value' => $meta_value,
                    ),
                    array(
                        '%d',
                        '%s',
                        '%s',
                    )
                );
            }
        }
        /*
         * finally, redirect to the edit post screen for the new draft
         */
        wp_redirect( admin_url( 'post.php?action=edit&post=' . $new_post_id ) );
        exit;
    } else {
        wp_die('Post creation failed, could not find original post: ' . $post_id);
    }
}
add_action( 'admin_action_rd_duplicate_post_as_draft', 'rd_duplicate_post_as_draft' );
/*
 * Add the duplicate link to action list for post_row_actions
 */
function rd_duplicate_post_link( $actions, $post ) {
    if (current_user_can('edit_posts')) {
        $actions['duplicate'] = '<a href="' . wp_nonce_url('admin.php?action=rd_duplicate_post_as_draft&post=' . $post->ID, basename(__FILE__), 'duplicate_nonce' ) . '" title="Duplicate this item" rel="permalink">Duplicate</a>';
    }
    return $actions;
}
add_filter( 'post_row_actions', 'rd_duplicate_post_link', 10, 2 );
add_filter('page_row_actions', 'rd_duplicate_post_link', 10, 2);

// CHECK IF MENU ITEM IS THE CURRENT PAGE AND RETURN aria-current="page" IF IT IS
function check_active_menu($menu_item) {
    $actual_link = (isset($_SERVER['HTTPS']) ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
    if ($actual_link == $menu_item->url) {
        return 'aria-current="page"';
    }
    return '';
}

// Set the ACF JSON location so that field groups run off of the json files in the theme instead of the database, to allow for better syncing between environments and to make large field groups easier to manage
function my_acf_json_save_point( $path ) {
    return get_template_directory() . '/acf-json';
}
add_filter( 'acf/settings/save_json', 'my_acf_json_save_point' );