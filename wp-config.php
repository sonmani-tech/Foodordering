<?php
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
define( 'DB_NAME', 'food_ordering_system' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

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
define( 'AUTH_KEY',         '~Cge2Wg0Nok&wZ/{}K4_1]P#apn`rMj{L+O:S*p$*kj`R5SKU#$,W+X=fhmbcF9 ' );
define( 'SECURE_AUTH_KEY',  '(tW??;lN5K{(ks0d7iy&xrRj5{cfSNERY9t[u$8t{-)L8vrCqJf<NRkNi&ED q/9' );
define( 'LOGGED_IN_KEY',    'ewxG?LNdGFJ8hX>7c{sg!8L^u[df;!G7&oYA^yCttsUiGGz0=)Ho){$u~%iMzyZd' );
define( 'NONCE_KEY',        '=]7(@=nMelhkd-CwbI-XV~{t?;KV,4PG9Gkcl}nVd&8m2H}A,$Aj;{z;!%!(C] y' );
define( 'AUTH_SALT',        '#`7y89fzFt?J@?WFndEh-yRafwO^i5- >aG Fi=6H%I#1pIDFKzHlJ@7R]QG00nC' );
define( 'SECURE_AUTH_SALT', '-JJxMgvWky1+!|&YYs6/W)578TedSe%$+{;9(#{m&5;0#(|uG5UX)G9d`bLF^d8P' );
define( 'LOGGED_IN_SALT',   'o4)]btx4?[uFq1[5_RIaftZoUgri@k:SWFGaV%&Y*Dqp&KVTZ94GF&]~Jv7>6K}E' );
define( 'NONCE_SALT',       'w,kb/|n%]V{*-6uLLNyl~C0$+R2}aJhqH.Aglwj&NqU(g#cRvL)94Y0yd6PQN:of' );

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
