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
define( 'DB_NAME', 'NgocSonWp' );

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
define( 'AUTH_KEY',         'zKt@JRa2ejs(?A~Evm8.Pz}@ Ty}^Y09AS8K-F%qxl@wQ2mEN*`.k0]u.n&^eAUh' );
define( 'SECURE_AUTH_KEY',  'j3o#>])kFZ<%!!+IY4Gk< 5`7Ie#(kHI zcV !_Cl#l5H|pMfw^wXjRg~U[ETB}L' );
define( 'LOGGED_IN_KEY',    'Ca d +o&,{_f!Zdq/o=3p5A`E O@ltsl4g<#]aq<Z=r (%fnOVV)kbL`Nr!;<ts)' );
define( 'NONCE_KEY',        'ZKW]Qdv3_+9Yqy $X3+O;Pij%,9{b=l(Q#(t+4wz..ha!Cm%@H(!lJuMs@zqR$Z&' );
define( 'AUTH_SALT',        'B{%_V<!nSxvi1]%HmyIW0g1[|XWBqUq;]V3>B*>FH%L+:?)8IkM <QV@U96y77vE' );
define( 'SECURE_AUTH_SALT', '%hW@+@L{~[gtT*!B{b=|IJA|VDzTD`?8=R)r~wc+%>dXlr.%<Z#$NIP.5gG3S(SF' );
define( 'LOGGED_IN_SALT',   'yK.Lf(x!:OGmwuSf195$hPnG(klKA(u>O>vm{>RsFpwV16TXN(W*:~qxuLfRJ^S6' );
define( 'NONCE_SALT',       'I[+{#H6:+GcPcH>QpiML2?y=y1cX$7+e;*kPrvyj39HtL!eO|ZE: :B@m}_fwL!C' );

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
