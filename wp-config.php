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
define( 'DB_NAME', 'helloshi_unique_wdp' );

/** Database username */
define( 'DB_USER', 'helloshi_unique_users' );

/** Database password */
define( 'DB_PASSWORD', 'aj-VWjDgOS4^2ld,' );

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
define( 'AUTH_KEY',         '|<5df++<?}^$0Q(7ur-J<rZ/Ty5Q{3+!z$H;P){*:~ `/SF):{R)n~qqhY,RJ+IO' );
define( 'SECURE_AUTH_KEY',  '/p4L6^[}&@?0#kREcP?qDEoluP5TG*g@*f>a?CKn$CuT]NmV7dRs~pMM Ylom=RY' );
define( 'LOGGED_IN_KEY',    'zFa)-qlwa,9lkga8%2X=IN){3CnTET9`o+8<x}}e)T:7[$#P7|f$c&P)#Vt3aRO4' );
define( 'NONCE_KEY',        'N<XM_>Dg,N5<L[*Qq<vC9V+1Fl94a#ph01$_o-Q`iE0KcyQw^8/=e28/5nZo?ss:' );
define( 'AUTH_SALT',        '(_Bd(RFuAn9.<]VyU ^7#OEF!u?R:LY]:@tK;j15 -[p#VjxD^%sn:bM,1[ziVL[' );
define( 'SECURE_AUTH_SALT', '{fR+)~*NZd]N]v~eU>^hg1c_%qb^$4g0{&Uu>ri4j}?9aG3n*SCd_[05XAXp.z(a' );
define( 'LOGGED_IN_SALT',   'F4+Iw}XRYdgPMVt9.m*t(C&3#?Ho]3Id6rj`$-j 7LD:x|z.&i1tJRV{x8sFYG-D' );
define( 'NONCE_SALT',       'QCCO9xVQIm&Rn,eAD-pUK%2Y#CHdL0LISD^U/Eo1=l*_~jkcT`]=fd6ntlGlg(d,' );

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
$table_prefix = 'wp_uni';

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
