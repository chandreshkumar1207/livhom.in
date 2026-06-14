<?php
define( 'WP_CACHE', true );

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
 * * Localized language
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'u873202168_7WDtL' );

/** Database username */
define( 'DB_USER', 'u873202168_rTjPb' );

/** Database password */
define( 'DB_PASSWORD', 'qdHDhPT3bW' );

/** Database hostname */
define( 'DB_HOST', '127.0.0.1' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8' );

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
define( 'AUTH_KEY',          '}Ft1d;q*}:`gs<7urNeVxlx9R`@!d+O5.HRi|v{M<i~:ieW/_cKfHcU>x$EHHKK1' );
define( 'SECURE_AUTH_KEY',   '(;+fE3<`7=0LZNp=N$%37;#HzeVHW)Vu!L!I.A_,ukRN0y[MJtEFV}=`p+M3Mm h' );
define( 'LOGGED_IN_KEY',     'YZ>_IDnp+vKE>zm-iXz-qP%fpwLxSleKATH9;3ImKd)e$ZRL8%e@Qm-F:MOCMN!,' );
define( 'NONCE_KEY',         '/5BsO,&yVi8B.mXkdQ69Ewg{o*&{Y%_y?j`<wQam^t^FXyAZ1h<^fv<B!)Z}GhiK' );
define( 'AUTH_SALT',         'gvl!*eMM[rQ`] 9Gq9xYCl%F+l>UTx`hCL-~p3y|iYRhWWBm)A[e]j[I >n:f8ly' );
define( 'SECURE_AUTH_SALT',  '?W@1DdS}4vW4zi<RKEWP-bCXRh MPT?NKr[-?J~Q;-Csq9dMV,^q16{}WR-CXy8&' );
define( 'LOGGED_IN_SALT',    'ofBDNX;4^/z<r4g>DM[V-!%@TDPhyI_Q@25:9.d(kY}&2,f[|_P-/{(wBr!2HW1J' );
define( 'NONCE_SALT',        'Iy*UGRo-|h%Dtzd,?4mtWcS4,pV>QLkfuJL9L._Fn%:5cRP#Y%kOVw xtVt^&9@*' );
define( 'WP_CACHE_KEY_SALT', 'PzYfUw6 >F:[HR+{IM|j;%Z8T]-}I1G? %{Jt@LEprdr`2:]!K:)S@ccnR[TR&28' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';


/* Add any custom values between this line and the "stop editing" line. */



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
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
 */
if ( ! defined( 'WP_DEBUG' ) ) {
	define( 'WP_DEBUG', false );
}

define( 'FS_METHOD', 'direct' );
define( 'COOKIEHASH', '77cd84dc1422dbb7faf5d9a361df131b' );
define( 'WP_AUTO_UPDATE_CORE', 'minor' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
