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
define( 'DB_NAME', 'local' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

/** Database hostname */
define( 'DB_HOST', 'localhost:10005' );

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
define( 'AUTH_KEY',         'Mg9I/sDTQaIl4CZaoEOy3T0SDlaqIr1eM1d+nFlEe1J5TcJWzTxThVgAt7fUAwx1' );
define( 'SECURE_AUTH_KEY',  '03e6LaciSudiBclFGuYxuxDvEo5e7GxrJYcXnOIve/TUqIsVa4KzEiRVpZB276T2' );
define( 'LOGGED_IN_KEY',    'WbHM2WH89LEtSyQkDLgw3ZvHK+5vOmbVq2at0XSmA43+8OVKS6FDkTpntqSzsT0X' );
define( 'NONCE_KEY',        'jh6PyceSXTr2WM5r3do+3yYGTI2bxnQb0iBNDJkvZRHf+vmE5cGmEV70m1YcngKk' );
define( 'AUTH_SALT',        'G6pnQUEsRABuWOiqaiv26WgqMfynvArXqTfdBDMOZpFYOHVo8qVLOLAolxwAy4Zs' );
define( 'SECURE_AUTH_SALT', 'F5JwmbFssrLvd7Vky32cswTx+58uVv/MEMB9hvb7J7L27jCwPBhUwQ9yXlCmbOTb' );
define( 'LOGGED_IN_SALT',   'plGbZBnQBwuGwtGqCGpfwjryWMjD2LdfrNaokUT9EeRLNjoKoeCr6R2qrFXUSfy5' );
define( 'NONCE_SALT',       'ACc8stvmkdLH/8kPvF0iWHNuKssVxbzNmoqJCGaZ0XPQmBM++NrE6S8OaQJTfbc2' );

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

