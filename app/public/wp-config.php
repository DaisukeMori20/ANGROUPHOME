<?php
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
define( 'DB_NAME', 'local' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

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
define( 'AUTH_KEY',          'G}iBJ>Nx~|L4w`6~zY!~!M*;J85`V@4wthh;()T-4J;zI(m]*3H#}/7@,%EDd_$z' );
define( 'SECURE_AUTH_KEY',   '7#9o:x`ZyTj*d;Mn,+[d1_/@ .?`P!V_-NCR}9K+-eElG}s QzE(iwSb1j&oaCmu' );
define( 'LOGGED_IN_KEY',     'oD60H+6NTXmbAUAglI}]YYk*BGQAnH U$=V%7nyhF:vRJY;wbPz;yk;V*)jXx C-' );
define( 'NONCE_KEY',         'z/3.EiW~b![GJxuLf9D0,uQIK8A#7~6hTL3<:LW|<5c,tPd :9O2?Ln.WK}Ls74i' );
define( 'AUTH_SALT',         '4=/l@>&.r]{F3XaY-d@u:hQvI5;Jd(-wk#slj`C4p,69H;k5;:oC{4%%cr&qtx#/' );
define( 'SECURE_AUTH_SALT',  'gLV+%P{yGp~*hJ<L/~:%.RKo:U0Vz. ~Cd@V+0LRjP%=C~pn9{kHgngJ<|?}IQh1' );
define( 'LOGGED_IN_SALT',    'ko;u{0RKHE~EJKx-of+MFZr30|^:c[F*/(hH4rL?mb0>gIdyHSnbM)9/[&Z~tVy4' );
define( 'NONCE_SALT',        'liy7:u.S/>AEO+{s*3hZx`a_M3R<m@2;n}Fd4?%6D-Ix^m!!IW6tZ$CbQdtM/S]1' );
define( 'WP_CACHE_KEY_SALT', 'iT2piXx%[Iv W4iT]a+m5iu7`|k(N)ccl8v_g^44GRsG_3&<Xa#7g=n@<[d</UM*' );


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

define( 'WP_ENVIRONMENT_TYPE', 'local' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
