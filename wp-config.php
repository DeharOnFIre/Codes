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
define( 'DB_NAME', 'wordpress' );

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
define( 'AUTH_KEY',         '>_=@_pl-y`;CnzJpHJAkg$rkU guFziB4-tlJX!}-LbpGZ-4wx3Cz <u5u8Ig/KR' );
define( 'SECURE_AUTH_KEY',  'Np9nuN}k`~7lRxt<kFMAct^5[9s>n6zJ$E$~4)uv|~72 ,:S%q;k:h{DrHI]Dzi;' );
define( 'LOGGED_IN_KEY',    'SlOv3B8NjW`mB#Ml$PP*j!sMAPY(iA2QAElCwkX$P&F*L.^xv!Ur3=Q3497N;=My' );
define( 'NONCE_KEY',        'S$1|bJ[<B1lpGG<30kQ+*K4p2L3q0nAt)f+3JAE|M bNk7n3N+Z2r;]m]}#1$f~]' );
define( 'AUTH_SALT',        'g}L{,A#V@J`KCk+Kf=$ME/`t6Rtb4 ~-~rhCdz.KyM38G)`%pVfVkH5IlCQ<V}(8' );
define( 'SECURE_AUTH_SALT', 'Lx3!d?{l[CSg40WVf-PFur%x}hs/$slG;ny@l[Fwbzhc%N66-`lq|Z@D$v^Hq7!d' );
define( 'LOGGED_IN_SALT',   '!oVzC.qE^Zp(sq8WFNEO6&2{|k.Vq?Am*^)2C8*Q)dF%qd#}5(<pg>7[LB ?(?7_' );
define( 'NONCE_SALT',       '.Opl~FgP#vyB,GHYQPC|zW9xlM%7Rh#1Y,6@(~@xABR@(Gogq|c<#7R-UsuBZ;C=' );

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
