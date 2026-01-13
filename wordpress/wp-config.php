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
define('WP_CACHE', true);
define( 'WPCACHEHOME', 'C:\xampp\htdocs\prueba-tecnica\wordpress\wp-content\plugins\wp-super-cache/' );
define( 'DB_NAME', 'wordpress_prueba' );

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
define( 'AUTH_KEY',         '^RZPoE<;QAf5i+]pe@ok`hGr235|Z7S!_F_tk*O2,U&L!T|7~Y7UtLdRwm,{0(`}' );
define( 'SECURE_AUTH_KEY',  '_i[hn~nR3,YVn#@CWk;x>kBAeMIzOS%FpJ^Vfu,g.1+&d<OKU.O+Gb%Vw%l>pWeC' );
define( 'LOGGED_IN_KEY',    'yW5fA{kNu?/a{ID KvgMKNykNR.&kob700UO+_MUXdp[NW&+=T:)~,e 6RGCVd<Y' );
define( 'NONCE_KEY',        'alEqf?epDC9R<pU>A@l0Q$7rzQ&b`w@T/,zu6V*>@j-H~W,Q#brTdJx]l^vM/b;e' );
define( 'AUTH_SALT',        'feyW<-u?,S$[2%0{=GU)9AKx~0cGC>Iaup]%UCO!S-:sgFZ;J]&n,1XJsW(B!=LG' );
define( 'SECURE_AUTH_SALT', '4Xp4}}|EJ@@OWS9>t5Ala+Bt=QWn63rFK_/8BABuVwBgdqOy);TBx){]_[h4g@<o' );
define( 'LOGGED_IN_SALT',   '!hv-Z#*{;<|n8RY4wyCWT5Uo)xLY$3,P6j1T#v%eO7[?r}j*dz5a3mIkf7*u*=UY' );
define( 'NONCE_SALT',       '~.R><F]ni#OAUL<HpL7xt3^DqeS4|rtR|(:RiZCl]]$SM/(9y7`T[Nq& oS9z)ae' );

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
