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
define( 'DB_NAME', 'Frost' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

/** Database hostname */
define( 'DB_HOST', 'MySQL-8.0' );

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
define( 'AUTH_KEY',         'uUD(j7w+h.@clzoZ5gQxVc(XG|;m nMW{n[}Js3Aq;fgLCZlBy9ox1p%pbD)9A-V' );
define( 'SECURE_AUTH_KEY',  'g2{z:g<t6miWYo.+hJCan@,v*kQt  `$(A,?u)1_G|wbaZ7(ojv]1_<(jS>(Ekjy' );
define( 'LOGGED_IN_KEY',    'Y:b#eIf$?zj,3]<(@!b#rCq,;Q)2oS/V~3*s}]SaX{E]C(f`tx/@NP?CaT>Q,iH[' );
define( 'NONCE_KEY',        '?kMwhdS_R~;:#jwXRb9IVHca~19vv3z/,9}ZtnhKXphT)mqKxlfUTt*)mu|rjXe&' );
define( 'AUTH_SALT',        'S>J6zM^2tSd!m>e1J%lSK~$az.Wk`Mc(.9]-9YU-,r5DBoKxjQBw^To.yh>KCPWi' );
define( 'SECURE_AUTH_SALT', '_+0G-^ gu#ift,oDWe]o#_!+B /Bzu&Oj5@m9cx7=_-+kL!WBxvLt&M;V%IBRom$' );
define( 'LOGGED_IN_SALT',   'p0=@v_0Gn4}%8!,j4.Vv/{z*>AlU8X>M59hx_rz[yXw+wQ$C=1s`g/8=tNdW[)Du' );
define( 'NONCE_SALT',       'LHNH6;zD7Tx_5Si2 ){zi13CyF>DFzpKG1%^&2O^[D[14_%9zu?S6PXwLa,MUHUL' );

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
