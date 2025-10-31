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
 * * ABSPATH
 *
 * @link https://wordpress.org/documentation/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'wp_dinesh' );

/** Database username */
define( 'DB_USER', 'dinesh' );

/** Database password */
define( 'DB_PASSWORD', 'Strongworld@3' );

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
define( 'AUTH_KEY',         ')L&TYh6Fs2Yws+T=w4#VRPqMHbQBT8Eb,0?i$<I%G1hW)$%~0Pk8wY<%#pA^G&c|' );
define( 'SECURE_AUTH_KEY',  '9 @,}$j?_r?*:?9^v??L{o_*84uMAsHn(R>BfK]oFPS3)=QJSQhW~<({Tb2I2WrE' );
define( 'LOGGED_IN_KEY',    'AJIFD.!nA/c`)xGl>67xoqU@&y!=IC)UP6Qitybqa?UX@p2WAe1!vojQ8.8U:nS2' );
define( 'NONCE_KEY',        'dwP;W`kU&5Pw~c]soQ)3:@Q3qESeSS@_+LG<m1<W0J23AH%g_q]%>6POOD[Tx`cU' );
define( 'AUTH_SALT',        'B}$=nW7E6M;^$^@RFT=M-]x/4t7-Z@Fj+6Hwo,p_t$X4o~4BF{5N(.}z)U,TD^:Z' );
define( 'SECURE_AUTH_SALT', '[}FeH6ItP_e=J(@Wf.M$Ig2U6,%)Okts,;$c~ZM;Cak?ECQ&/Y3m|0,`-~9UE2B>' );
define( 'LOGGED_IN_SALT',   'pWt2Y*v9y,N/.=</8]/4p~`C1IM.Bqm# <oomVIZ%kw`dVm)Z(.XfBcV^S_uEX2Z' );
define( 'NONCE_SALT',       '0VN{NvUahb`Q%r5HM4Aw8dPh]@=Jv5P;9qz]t; >h<i~ePb<N`#TGF^M/RsVt] `' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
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
 * @link https://wordpress.org/documentation/article/debugging-in-wordpress/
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

if (strpos($_SERVER['HTTP_X_FORWARDED_PROTO'], 'https') !== false)
        $_SERVER['HTTPS']='on';
