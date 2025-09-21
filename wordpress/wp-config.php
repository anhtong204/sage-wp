<?php

$protocol = ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? 'http') === 'https' ? 'https' : 'http';

if ($protocol === 'https') {
    $_SERVER['HTTPS'] = 'on';
}

require __DIR__ . '/vendor/autoload.php';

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
define( 'DB_USER', 'user' );

/** Database password */
define( 'DB_PASSWORD', 'password' );

/** Database hostname */
define( 'DB_HOST', 'db' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb4' );

/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

define( 'APP_ENV', 'development' );

define('EMPTY_TRASH_DAYS', 7);
define('WP_POST_REVISIONS', 5);
define('IMAGE_EDIT_OVERWRITE', true);
define('DISALLOW_FILE_EDIT', true);
define('WP_MEMORY_LIMIT', '64M');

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
define( 'AUTH_KEY',         'j24g<FG 4~jk=:GztG|ZywOXl~:-]F*(=E8w-do1lX7ao*`}JXXpQKtkdhEtG=^u' );
define( 'SECURE_AUTH_KEY',  '{a_CJ^28ST+{]kcCdO|zD*$4hZqp9w+|e=_QmJ[$9Kf_Ng{[Eg, 9JmH%k$^O`DE' );
define( 'LOGGED_IN_KEY',    'BS.2dsO Ck{5~U.;baxf&aY_%gs*kxA&C[:OQ0c_Bhit?DJ;w N-=5;,1eu^*fB>' );
define( 'NONCE_KEY',        'P~EwMz73vY|vriFyg3fv{MJIj>#Z9CR1sQ.W:;/^{|CqSz#MPh}?}jdAHo&rYQD}' );
define( 'AUTH_SALT',        ':t,d25}I3KYe4>6/9Jqd-MqI|^GGVA8!]X8BbF^xXNv)|N!rFzX+3B8(<$&.OG@I' );
define( 'SECURE_AUTH_SALT', '$kJGog4NU`2]kt0Z0pVTZysSWm%JpP_|Wl!$){fG_LdvQSId%|h8Db Qn!#d8hE&' );
define( 'LOGGED_IN_SALT',   ')ox.7/Sfi_Qh8C5Zxc;T5 MvPSSmE}W3E:1_mQK[zPKtEWP`=fVLVO8]+[nW.`EP' );
define( 'NONCE_SALT',       'NbBtRTCEu6$g[AR:~/~MyItL,zLYgL:.r<*Bm-R+.jzoX3(4@E  3|+.f?X<5Jb0' );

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
$table_prefix = 'wpsn_';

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
define( 'WP_DEBUG', true );
define( 'WP_DEBUG_LOG', true );
// Disable display of errors and warnings
define( 'WP_DEBUG_DISPLAY', false );
@ini_set( 'display_errors', 0 );

/* Add any custom values between this line and the "stop editing" line. */

/* Prevent installs/updates through the WordPress admin. */
define( 'DISALLOW_FILE_MODS', true );

/* URL fix for local development Next.js rewrite. */
if (
  APP_ENV === 'development' &&
  $_SERVER['SERVER_NAME'] === 'wordpress' &&
  isset($_SERVER['HTTP_X_FORWARDED_HOST']) &&
  (
    strpos($_SERVER['HTTP_X_FORWARDED_HOST'], 'localhost') !== false ||
    strpos($_SERVER['HTTP_X_FORWARDED_HOST'], '192.168') !== false
  )
) {
  $_SERVER['HTTP_HOST'] = $_SERVER['HTTP_X_FORWARDED_HOST'];
}

define('WP_HOME', $protocol . '://' . $_SERVER['HTTP_HOST']);
define('WP_SITEURL', $protocol . '://' . $_SERVER['HTTP_HOST']);

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';

