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
define( 'DB_NAME', 'celaf' );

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
define( 'AUTH_KEY',         '+G+U+v`>]l`)0-ZY*F->/)0/d)ai*iS]A#EFPy !<:^<N!;|cw[O,]SDo?uSBmIz' );
define( 'SECURE_AUTH_KEY',  ']hbIPey=&@<5? qKN_/4X=>Oa3k1|;GRbzVqO(>-`bbGB_xo+Sh>LWxam~})M/b=' );
define( 'LOGGED_IN_KEY',    'Ud(>2-4VfA8S=.u3z&)u91SYQ<YzN!}WMVv~[a#0h#{K}8MJ<n9 Drg56(orUJlX' );
define( 'NONCE_KEY',        '>KoX6<<;YQBFEMx=%zuqQl3U1Twya=LC|VP@~nj_g>L!/>_f{FBlk.jnk0a5U2Ty' );
define( 'AUTH_SALT',        'nXj14pK8s>E:%+FesRcitXx?t@Od_E2x6{UTg*MKD.@}`e{Jv0;N>#Xf=LnatR0y' );
define( 'SECURE_AUTH_SALT', '}^fEmxUp!0W~:&f;:q00cW|1Xt^W7oZ|h&43)SONC<,Y*` >t%t cuk%~fv=7^8<' );
define( 'LOGGED_IN_SALT',   'XP79V: b;V2_kt#}f#9lxnLDxnSj9p@Gm<c_zLT`9kO,%GnTY]o>f0?i %nd5Hj*' );
define( 'NONCE_SALT',       '`fS*:/%{z=*(lpE/8ZCLq1l|Y0+ 9%>_=ssjaAWU!|^E:5/^S[uca:sm@Yn`5b/8' );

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
define( 'WP_DEBUG', true );
define( 'WP_DEBUG_LOG', true );
define( 'WP_DEBUG_DISPLAY', false );

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
define( 'WP_MEMORY_LIMIT','512' );
