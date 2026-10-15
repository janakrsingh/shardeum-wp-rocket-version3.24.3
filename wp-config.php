<?php
if (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https') {
    $_SERVER['HTTPS'] = 'on';
}
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the website, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://wordpress.org/documentation/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', getenv('DB_NAME'));

/** Database username */
define( 'DB_USER', getenv('DB_USER'));

/** Database password */
define( 'DB_PASSWORD', getenv('DB_PASSWORD'));

/** Database hostname */
// DigitalOcean managed MySQL listens on a non-default port. WordPress has no
// separate DB_PORT setting, so it must be embedded in DB_HOST as "host:port".
// If DB_HOST is set without a port, default to DO's managed MySQL port.
$shardeum_db_host = getenv('DB_HOST');
if ( $shardeum_db_host && strpos( $shardeum_db_host, ':' ) === false ) {
	$shardeum_db_host .= ':25060';
}
define( 'DB_HOST', $shardeum_db_host );

/** DigitalOcean managed MySQL requires SSL */
define( 'MYSQL_CLIENT_FLAGS', MYSQLI_CLIENT_SSL );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8' );

/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

define('AUTOMATIC_UPDATER_DISABLED', true);
define('WP_AUTO_UPDATE_CORE', false);


/**#@+
 * Authentication unique keys and salts.
 *
 * Change these to different unique phrases! You can generate these using
 * the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}.
 *
 * You can change these at any point in time to invalidate all existing cookies.
 * This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
// define( 'AUTH_KEY',         'put your unique phrase here' );
// define( 'SECURE_AUTH_KEY',  'put your unique phrase here' );
// define( 'LOGGED_IN_KEY',    'put your unique phrase here' );
// define( 'NONCE_KEY',        'put your unique phrase here' );
// define( 'AUTH_SALT',        'put your unique phrase here' );
// define( 'SECURE_AUTH_SALT', 'put your unique phrase here' );
// define( 'LOGGED_IN_SALT',   'put your unique phrase here' );
// define( 'NONCE_SALT',       'put your unique phrase here' );

define('AUTH_KEY',         getenv('AUTH_KEY'));
define('SECURE_AUTH_KEY',  getenv('SECURE_AUTH_KEY'));
define('LOGGED_IN_KEY',    getenv('LOGGED_IN_KEY'));
define('NONCE_KEY',        getenv('NONCE_KEY'));
define('AUTH_SALT',        getenv('AUTH_SALT'));
define('SECURE_AUTH_SALT', getenv('SECURE_AUTH_SALT'));
define('LOGGED_IN_SALT',   getenv('LOGGED_IN_SALT'));
define('NONCE_SALT',       getenv('NONCE_SALT'));

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';

/**
 * For developers: WordPress debugging mode.
 *
 * Change this to true to enable the display of notices during development.
 * It is strongly recommended that plugin and theme developers use WP_DEBUG
 * in their development environments.
 *
 * For information on other constants that can be used for debugging,
 * visit the documentation.
 *
 * @link https://wordpress.org/documentation/article/debugging-in-wordpress/
 */
define('WP_DEBUG', true);
// SECURITY: WP_DEBUG_LOG=true writes wp-content/debug.log INSIDE the web root, where it is
// publicly downloadable (https://stg.shardeum.org/wp-content/debug.log). Keep debugging on
// but write the log to the system temp dir instead (not web-accessible).
define('WP_DEBUG_LOG', sys_get_temp_dir() . '/wp-debug.log');
define('WP_DEBUG_DISPLAY', false);
@ini_set('display_errors', 0);
//define('BREVO_API_KEY', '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');

define('BREVO_API_KEY', getenv('BREVO_API_KEY'));




/* Add any custom values between this line and the "stop editing" line. */
define( 'WP_MEMORY_LIMIT', '1024M' );
set_time_limit(600);

@ini_set('upload_max_filesize', '1024M' );
@ini_set( 'post_max_size', '1024M');
@ini_set( 'max_input_time', '1200');

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';

