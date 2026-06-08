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
define( 'AUTH_KEY',          'rPDGx@5L05-a<*U@I-4A!@z_<^/0v{5E[B%u#%pUWaXT$^Bc3IBC5&^PrE*KOHGD' );
define( 'SECURE_AUTH_KEY',   ';N1Kpao@:,!~ytiSC_M,ngS+_2WRuWhr%)J?+ihw>mnQS~Fkxq|*=Dk(cn1)5[dd' );
define( 'LOGGED_IN_KEY',     'II!3tZB;)&~E`&4fb1|pS~*zUb3m?snp4w)zK$&Mu,d QYy* 7y]Ges^Q4I=${ky' );
define( 'NONCE_KEY',         '>-%LI|F,LKj:eyMi}a8(v^W*lTf.u #e=SxV;SgSiiNm,~=y-*0`_&@C{{)D[7`,' );
define( 'AUTH_SALT',         'jkfM@g9ASUyuS(On7>uCgNiqv^7Y1Z=5*OcIc71%{ a;3s-Y*c#t;WEf5O<HKAsY' );
define( 'SECURE_AUTH_SALT',  'AZg8D6[,)u$GuW?zDoh wOs*#%EV;@s{Jh_@$-zv(1jk3^K*}xxQEh~F=J~3<y8)' );
define( 'LOGGED_IN_SALT',    'Mw%Y3hrMQOehSgfrF$2hsv&UV6r}|{e;{;E_E3bFGaiet4+ZYNQA?:{]!Q3Q%@[s' );
define( 'NONCE_SALT',        'Z>*~y#*LPHFNGo:0Q-Y+O)DJ}v4?;<&-t~j&MiRZ(<BJ.30q(0Z(D/;8KOei.)+L' );
define( 'WP_CACHE_KEY_SALT', 'KhB%[~vQ!dPO/0Rtq A.`2h55(k>fP>Ny`>OS!/ Dg*+`b~Tic2t%_D,yYC;8t/?' );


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
