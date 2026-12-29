<?php
define('WP_CACHE', true); // Added by SpeedyCache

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
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'epushtin_wp244' );

/** Database username */
define( 'DB_USER', 'epushtin_wp244' );

/** Database password */
define( 'DB_PASSWORD', '3J!mS8pv2@' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb4' );

/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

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
define( 'AUTH_KEY',         'axbceyhpzia5so0mpbspoz66fpila3sqe9ifpgvgx0m7hg6pi6ptzvhlplxwg9pz' );
define( 'SECURE_AUTH_KEY',  'svnh1tbkyybcraej9l2vfxqqaxcfm6n1oe5536vwzslzbe6j3fswy9jlgipqzsi8' );
define( 'LOGGED_IN_KEY',    '6nehno5acevuw9uc7b8b0uqibj8pmendorlpwrpdgvhjpd8kmem1b0jeqicrbmuw' );
define( 'NONCE_KEY',        'wni934sa2tjytnkvvwlpwuhnacek6vpldperimwjgqsyykjyrrma7g9wybniwwby' );
define( 'AUTH_SALT',        'spnlsrzvsxujhvdyn8ib7ueua0qhlzac2zy5jdzp2d5g8l9ivzdmj4ih0atccsv9' );
define( 'SECURE_AUTH_SALT', 'lwghjat54va1cpmocvxl41xotjzi4eh0svihmpdwlbwym07eix23u0gz7agcxq5y' );
define( 'LOGGED_IN_SALT',   '343wsobesi5kb2hx7a0v5u5exsqxmpprucjqmm4etwqxrq3d0kbfdydwoh9sovrx' );
define( 'NONCE_SALT',       'rxuvwngdukkbur8nuc0w51fwg26j29t6qfdyzrnzibtrdrqkzsaaf3xujtcekvyc' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 *
 * At the installation time, database tables are created with the specified prefix.
 * Changing this value after WordPress is installed will make your site think
 * it has not been installed.
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/#table-prefix
 */
$table_prefix = 'wp8g_';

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
 * @link https://developer.wordpress.org/advanced-administration/debug/debug-wordpress/
 */
define( 'WP_DEBUG', false );

/* Add any custom values between this line and the "stop editing" line. */

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
