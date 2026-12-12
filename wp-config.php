<?php

/** WP 2FA plugin data encryption key. For more information please visit melapress.com */
if ($_SERVER['HTTP_HOST'] == 'jzilberberg@jedz3.sg-host.com') {
    define('WP2FA_ENCRYPT_KEY', 'h3r3jN7bY5fK3q4rIuZ5Q==');
} else if (
    $_SERVER['HTTP_HOST'] == 'www.vibrantevents.net' ||
    $_SERVER['HTTP_HOST'] == 'vibrantevents.net'
) {
    define('WP2FA_ENCRYPT_KEY', 'wqgagM4Uus4OPHzpE6AnWQ==');
}
/** WP 2FA plugin data encryption key. For more information please visit melapress.com */

define('WP_CACHE', true);

define('WP_ROCKET_EMAIL', 'jed@focaldimensions.net');
define('WP_ROCKET_KEY', '61973051');

// Addded to fix issue with UpdraftPlus scheduled backups not running and WP Rocket displaying error message saying the 'Scheduled Cache Purge' failed to run.
//define('DISABLE_WP_CRON', false);

/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the web site, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

//Using environment variables for memory limits
$wp_memory_limit = (getenv('WP_MEMORY_LIMIT') && preg_match("/^[0-9]+M$/", getenv('WP_MEMORY_LIMIT'))) ? getenv('WP_MEMORY_LIMIT') : '128M';
$wp_max_memory_limit = (getenv('WP_MAX_MEMORY_LIMIT') && preg_match("/^[0-9]+M$/", getenv('WP_MAX_MEMORY_LIMIT'))) ? getenv('WP_MAX_MEMORY_LIMIT') : '256M';

/** General WordPress memory limit for PHP scripts*/
define('WP_MEMORY_LIMIT', $wp_memory_limit);

/** WordPress memory limit for Admin panel scripts */
define('WP_MAX_MEMORY_LIMIT', $wp_max_memory_limit);

// ** MySQL settings - You can get this info from your web host ** //
if (
    $_SERVER['SERVER_NAME'] == 'vibrantevents.net' ||
    $_SERVER['SERVER_NAME'] == 'www.vibrantevents.net'
) {
    define('DB_NAME', 'vibrant_wp');
    define('DB_USER', 'vibrant');
    define('DB_PASSWORD', '=Ne$mlKoSavBB%S1');
    define('DB_HOST', 'localhost');
} else if ($_SERVER['SERVER_NAME'] == 'vibrantevents.events') {
    define('DB_NAME', 'vibrant_portfolio');
    define('DB_USER', 'jedtest');
    define('DB_PASSWORD', 'Welcome2015!');
    define('DB_HOST', 'localhost');
} else if ($_SERVER['SERVER_NAME'] == 'vibrantevents.kinsta.cloud') {
    define('DB_NAME', 'vibrantevents');
    define('DB_USER', 'vibrantevents');
    define('DB_PASSWORD', 'cZ6BT8rCmB5q63E');
    define('DB_HOST', 'localhost');
} else if ($_SERVER['SERVER_NAME'] == 'jedz3.sg-host.com') {
    // define('DB_NAME', 'dbgaazeau0wzzw');
    define('DB_NAME', 'db3kocdnf4f8c4');
    define('DB_USER', 'u3reupcx7dsje');
    define('DB_PASSWORD', 'Fre#dom99');
    define('DB_HOST', '127.0.0.1');
} else if (preg_match('/vibrantevents_portfolio/', $_SERVER['PHP_SELF'])) {
    define('DB_NAME', 'vibrant_portfolio_dev');
    define('DB_USER', 'jedtest');
    define('DB_PASSWORD', 'Welcome2015!');
    define('DB_HOST', 'localhost');
} else {
    define('DB_NAME', 'vibrant_wp_2023');
    define('DB_USER', 'jedtest');
    define('DB_PASSWORD', 'Welcome2015!');
    define('DB_HOST', 'localhost');
}

/** Database Charset to use in creating database tables. */
define('DB_CHARSET', 'utf8');

/** The Database Collate type. Don't change this if in doubt. */
define('DB_COLLATE', '');

// Disable all automatic updates
define('AUTOMATIC_UPDATER_DISABLED', true);

// Allow Loopback connections to fix issue with UpdraftPlus scheduled backups
// Running the command below solves the issue where the scheduled backup does not run on sites that are not hit frequently.
// Having this active causes '?doing_wp_cron=...' being added on the end of URLs though.
// This has been deactivated to stop that adding of the '?doing_wp_cron=...' to the URL which causes issue with WP Rocket functionality.
// Instead a cron job run on https://console.cron-job.org/ has been set up to ensure the scheduled backup still runs, nothing is added to the URL and therefore no issue with WP Rocket is caused.
//define('ALTERNATE_WP_CRON', true);

/** Enabling support for connecting external MYSQL over SSL*/
$mysql_sslconnect = (getenv('DB_SSL_CONNECTION')) ? getenv('DB_SSL_CONNECTION') : 'true';
if (strtolower($mysql_sslconnect) != 'false' && !is_numeric(strpos($connectstr_dbhost, "127.0.0.1")) && !is_numeric(strpos(strtolower($connectstr_dbhost), "localhost"))) {
    define('MYSQL_CLIENT_FLAGS', MYSQLI_CLIENT_SSL);
}

//
//define('FORCE_SSL_ADMIN', true);

/**#@+
 * Authentication Unique Keys and Salts.
 *
 * Change these to different unique phrases!
 * You can generate these using the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}
 * You can change these at any point in time to invalidate all existing cookies. This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
define('AUTH_KEY',         'put your unique phrase here');
define('SECURE_AUTH_KEY',  'put your unique phrase here');
define('LOGGED_IN_KEY',    'put your unique phrase here');
define('NONCE_KEY',        'put your unique phrase here');
define('AUTH_SALT',        'put your unique phrase here');
define('SECURE_AUTH_SALT', 'put your unique phrase here');
define('LOGGED_IN_SALT',   'put your unique phrase here');
define('NONCE_SALT',       'put your unique phrase here');

/**#@-*/

/**
 * WordPress Database Table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix  = 'wp_';

/**
 * For developers: WordPress debugging mode.
 *
 * Change this to true to enable the display of notices during development.
 * It is strongly recommended that plugin and theme developers use WP_DEBUG
 * in their development environments.
 *
 * For information on other constants that can be used for debugging,
 * visit the Codex.
 *
 * @link https://codex.wordpress.org/Debugging_in_WordPress
 */
if (isset($_GET['debug']) && $_GET['debug'] == 'true') {
    define('WP_DEBUG', true);
    define('WP_DEBUG_LOG', true);
    define('SCRIPT_DEBUG', true);
    define('SAVEQUERIES', true);
    error_reporting(E_ALL);
    ini_set("display_errors", "On");
}
if (
    $_SERVER['SERVER_NAME'] == 'vibrantevents.net' ||
    $_SERVER['SERVER_NAME'] == 'www.vibrantevents.net'
) {
    define('DISALLOW_FILE_EDIT', true);
}

//set_time_limit(60);

// Uncomment to not require a password to update plugins
//define('FS_METHOD', 'direct');

//define('WP_MEMORY_LIMIT', '256M');

/* That's all, stop editing! Happy blogging. */
/**https://developer.wordpress.org/reference/functions/is_ssl/ */
if (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] == 'https')
    $_SERVER['HTTPS'] = 'on';

$http_protocol = 'http://';
if (!preg_match("/^localhost(:[0-9])*/", $_SERVER['HTTP_HOST']) && !preg_match("/^127\.0\.0\.1(:[0-9])*/", $_SERVER['HTTP_HOST'])) {
    $http_protocol = 'https://';
}

//Relative URLs for swapping across app service deployment slots
define('WP_HOME', $http_protocol . $_SERVER['HTTP_HOST']);
define('WP_SITEURL', $http_protocol . $_SERVER['HTTP_HOST']);
define('WP_CONTENT_URL', '/wp-content');
define('DOMAIN_CURRENT_SITE', $_SERVER['HTTP_HOST']);

/** Absolute path to the WordPress directory. */
if (! defined('ABSPATH')) {
    define('ABSPATH', __DIR__ . '/');
}


/** Sets up WordPress vars and included files. */
require_once(ABSPATH . 'wp-settings.php');

// Set cookies to secure
@ini_set('session.cookie_httponly', 1);
@ini_set('session.cookie_secure', 1);
@ini_set('session.use_only_cookies', 1);
