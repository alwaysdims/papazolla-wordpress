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
define( 'DB_NAME', 'wp-papazolla' );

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
define( 'AUTH_KEY',         'B~%Di:FqYn72k;Izq_kk|Il3j5x=~].$L<u:pF=mIq]M$<`V2m;wlsK/okTc{o8h' );
define( 'SECURE_AUTH_KEY',  '5li:BKK+&+!Jz)eIZ?e:Q}g;r%5_w,,?:F03}tT qEH3~z:t-{*%Yp$4+_kbVkX)' );
define( 'LOGGED_IN_KEY',    'a]a~BQV_i,(x:A=]k(UH4+ef..Vbl{db^L`xxkqPtuukDz]O72GM7(4(W@etoFXo' );
define( 'NONCE_KEY',        'Y=I*N$e5u#d0(prO~Nf0g`&`i ?!OezL-i3u^q&4A+A=4[oMzk&1SEBuJwS%t!HR' );
define( 'AUTH_SALT',        'C+x<N!1<Bk?6o*m](.Zn-?ES}A.!hrMn_5$X4T__ ~U:r[OYH8EASB5#p&C@gc[.' );
define( 'SECURE_AUTH_SALT', 't ,X8oRNH>8rkVn7|rXhV6E`A.VU=so &af&q0U>h/rWI`3/=_Tq2}89U,qC#BR`' );
define( 'LOGGED_IN_SALT',   'y#e36p9pa#2IX:8,kH}fVc ?I]yw5./ivBMg`$&R8855M<d?GMKiuek6]_IC{.1V' );
define( 'NONCE_SALT',       'oK3U4{0O F)uM]n0&+ts+P+mu4t[{XY9sh4bQmP%poTmz|$}>X?Pq+v^IER9gx=H' );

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
$table_prefix = 'wp_papazolla';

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
