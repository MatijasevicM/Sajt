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
define( 'AUTH_KEY',         '9]vbY?^fy;(<vULH;+,13g}?*fv,>vw}]=G2B0H.bDSfA=TXYO7P-g8@w;|EfKXO' );
define( 'SECURE_AUTH_KEY',  '4#~+&pga$TDA6,>va12eaiaUv-6]rgmG38;@rSVYFiY|Um93_pt&Rn~EslX|:JK1' );
define( 'LOGGED_IN_KEY',    'dS xg{.3#0m-pf]61M=cNtS%%E}KyEl/ZGQ Hz>N_RwgL*P[]YPXO6XOZmS[,)Si' );
define( 'NONCE_KEY',        'xg!I.VP=-plfIP@An0j 6PT.}]Weg>+kL[1jypbL;6AIKSpOa[kzpng6/ xFp> g' );
define( 'AUTH_SALT',        'V,Xsgm/6]{IK>*~gTc&#(a(Nm{NTU]-srVRt[6{{xZuJ[8_yKF-Ot)nXx.jIH4Vh' );
define( 'SECURE_AUTH_SALT', 'QZT+,1el.=dH{*Q&yBfm2;X$a9W`lp_5=ijxb_#iVO~4`;E(~+P}k7dH3%{h`uJX' );
define( 'LOGGED_IN_SALT',   '$V</kq=nSy1e_Qqa=Br=n2/O*Z)>]uz$=E@Pf6!-,%;vA[i siSin]@dBqf>+fh~' );
define( 'NONCE_SALT',       'GC|[e?-WA.q5^3o7P5t$F|tQ6:z?f#bL2977h)PLCZ+r!Dji2)PU*AfMs8qX}3ZR' );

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
