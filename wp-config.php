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
define( 'AUTH_KEY',         'rO(UF.J(v*&mY{|y!8{$-<^_mlqjw!01QtWzVwv+|2R6_-2,G.VA4F9mt0n JA^/' );
define( 'SECURE_AUTH_KEY',  'GtL.l<[ay _%bsTABphf@?K_lKk.u~BzFvIU3G-XG3)i}t#L0Old)|:`@s*7;Q+2' );
define( 'LOGGED_IN_KEY',    '5t/L?@ ]E#3KY!:Eh#aC1wiP9p&?ZRpfEgOa;;@V,X{8hrJtg*<zNM,+gYd{lwZx' );
define( 'NONCE_KEY',        'joJ9-kC<;J~&&L-8 qCZ8bHEA>v=O>e*df0)a?qT/wUA,|4_p!?C?>jJfxuP5z}3' );
define( 'AUTH_SALT',        'PQuy.v*_yQ]0)3P`*Z/GD=d~2J<,kj-Q1a2<*tpQLoCbI]$93mK4/<E8.C`.C~g&' );
define( 'SECURE_AUTH_SALT', 'T^0A9FF~pxjKtO/n5h G@ruvO,3#wnQn4L+Z(PCm%Uom<]wf2Q{J+Y1dhJQ>B!{F' );
define( 'LOGGED_IN_SALT',   'Nn^6$vJ~5a#o]O~_>Z-T~=QgTaPGNt.z,E:%TM}yM-J8j~gdF^g5W2Y.ZQf@*m5~' );
define( 'NONCE_SALT',       'zl= 2cTPmr+a|=Dp%Vl7<L M7Lm0R,?l~fX[%Uds{%:bbKf6J35|UDK.)JzEYoqy' );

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
