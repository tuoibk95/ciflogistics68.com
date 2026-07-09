<?php
define( 'WP_CACHE', true );

//Begin Really Simple SSL session cookie settings
@ini_set('session.cookie_httponly', true);
@ini_set('session.cookie_secure', true);
@ini_set('session.use_only_cookies', true);
//END Really Simple SSL cookie settings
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
 * @link https://wordpress.org/documentation/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'khuonghe_logistics' );

/** Database username */
//define( 'DB_USER', 'khuonghe_logistics' );
define( 'DB_USER', 'root' );
/** Database password */
//define( 'DB_PASSWORD', '48V)u[S6Dp' );
define( 'DB_PASSWORD', '' );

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
define( 'AUTH_KEY',         'xam1ooe5hhijfdqm5w4txxfvbv5o1e4an2yip20kv8ej1hwudcv3snt5ftz7fquv' );
define( 'SECURE_AUTH_KEY',  'ggf0y39zbhcdlfhpzxclatilwi41x3twnnvsemxmhm8kovgxncs2wqvf1amgdz7q' );
define( 'LOGGED_IN_KEY',    'mr01axorpdp2kku77u2rsd0xbkecy9haclyztvpfz3zdbfhcfoqax3oeajsfi2cw' );
define( 'NONCE_KEY',        'g3fnfy2r1cw4jryf2t64uf19syotnadscowv3xhtsdzuxk7jsozalgqypsiqc7ti' );
define( 'AUTH_SALT',        'yx4e2vlsjefbyilq3lcdywkxnoxsbcxxqqlcwo82jmuyhlse2s8qr73ulpr9hfgy' );
define( 'SECURE_AUTH_SALT', '7d7amdbtxmd4znbjwt4hllap00xovu6jljdmqhu0ocirllnvuaut38qpp9nyklll' );
define( 'LOGGED_IN_SALT',   'v1vqxzwvsgbbjbrpv6tg8jncudfithtlvmw6vubckzlw4abudclba58vn712xj9e' );
define( 'NONCE_SALT',       'l6p6cjwgkdiqe2vep3dqejmpfze3oi0yxf2gm78ucjcqzp7qslswb3l5es4xugv4' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'logis_';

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
 * @link https://wordpress.org/documentation/article/debugging-in-wordpress/
 */
define('WP_DEBUG', true);
define('WP_DEBUG_DISPLAY', false);
define('WP_DEBUG_LOG', true);
@ini_set('display_errors', 0);

/* Add any custom values between this line and the "stop editing" line. */



define('DISABLE_WP_CRON', true);
define('WP_HOME', 'http://localhost/ciflogistics68.com');
define('WP_SITEURL', 'http://localhost/ciflogistics68.com');
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
