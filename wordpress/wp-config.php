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
define( 'DB_NAME', 'mysite5' );

/** Database username */
define( 'DB_USER', 'Eldar' );

/** Database password */
define( 'DB_PASSWORD', '2008' );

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
define( 'AUTH_KEY',         'xjTX7E0L;)`<&8&z=%}4HV~??Y}ns]xI*gfPS{:1F<m0E)(qr2s|4[S3c~Jf6&DD' );
define( 'SECURE_AUTH_KEY',  '+|.&x<+9ogGBL9 vOZ-;Cfcg*wR!>dbU}oV]Ql+.CReg<qhw (q?92fFoNow)F|j' );
define( 'LOGGED_IN_KEY',    '>=4<9)5~C=D,tf2)rqjUFmjNS|HBcD9[j[NF2Y%7ICxxWod2Z1K+1pQh+G(8$6a@' );
define( 'NONCE_KEY',        '`KCp4$814Tz^29cuEt77M}mK4vsmHC1I6whPS.(y_l)Ut`Wb72T|bx0bC/j:7LyH' );
define( 'AUTH_SALT',        '>A|nwW]Dwny53?kslz.T9U_<esTy&cpr2e|6WU|6uq3*JU.!x/wH+6}!$?q7e>vU' );
define( 'SECURE_AUTH_SALT', 'RGALWiRU.Jp,8Y)jZe7cK~sws]D.JH9QJ>:jsSQDTtVr<>ql.%M?Ui fmbfrSADE' );
define( 'LOGGED_IN_SALT',   'k7R9%~.dsD]Ye=@$yN9fdBYrqDG3IJjN&5%Uu)Qs[3TZt1[Tlni2!NTN?GnT@?~Y' );
define( 'NONCE_SALT',       '8+aLa}17i$_+TF|7}%j<Yrc22(:.Js%[,1ZZ&fKijBtwIS0Py<K|q|%?o7r >kRZ' );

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
