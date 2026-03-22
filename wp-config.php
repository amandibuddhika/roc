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
define( 'DB_NAME', 'roc' );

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
define( 'AUTH_KEY',         'CGhN]g8B]2T_QO!LnEkk5BZ,Jj}/d2R%g5B%LgJ;xGnca??|[s7AJI_FOW) h<Jb' );
define( 'SECURE_AUTH_KEY',  '8&&D4:YpTxztdjN =CiG9l^dDs.C.={A^]^ ;-sI{}hm&Q|4S ~;`M}L!afYOpXk' );
define( 'LOGGED_IN_KEY',    'Ov`wKW$k[t!U4Hmx0|-?I2eD1MUWLG.% `{,`en,=g|?2SG2%&u4b[e(<&]-F*i[' );
define( 'NONCE_KEY',        '><+X|qnj.V/Q7a{<2G W.$R_<hXOYTUPnQ`/aH66Os(iVitfa3SLp1fluUP:=B^6' );
define( 'AUTH_SALT',        'WJlcpJ+y)E;N[$k/@28L:-2(r&eEB/|a;R3I,%+V4v{]}<X:7UFBpAM)e{tA=XHO' );
define( 'SECURE_AUTH_SALT', 'D c,CYnHtlIXgn&~DPTid@Wv-&]kIVJV-Nj&<:.fH`o@yuCP{.1L#-u7@EfocOP]' );
define( 'LOGGED_IN_SALT',   '-aC}-|}oJ=)x(N@dz1xi|nT9X G!cxUI]u)C)pDuE}m+Qn]eO$a+4NV`EJA2LGZQ' );
define( 'NONCE_SALT',       'dHkgu7_a26_x++.I3+C@u-:mvFqp}.9EOYnTI;0/xmVyMO)UpBm5Y=Sr6YG}W*^)' );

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
