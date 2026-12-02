<?php
/**
 * Başar Spor — WordPress Yapılandırma Dosyası (XAMPP Localhost)
 */
define( 'DB_NAME', 'basarspor_db' );
define( 'DB_USER', 'root' );
define( 'DB_PASSWORD', '' );
define( 'DB_HOST', '127.0.0.1' );
define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );

define( 'AUTH_KEY',         'bs-auth-8f2a9c4d1e7b3a5f6c0d9e2a4b7c1d8e' );
define( 'SECURE_AUTH_KEY',  'bs-sauth-3c7d1a9e5b2f8d4c6a0e1b9d7f3a5c8e' );
define( 'LOGGED_IN_KEY',    'bs-login-6e1b9d4f2a8c7e3b5d0f9a2c4e6b8d1a' );
define( 'NONCE_KEY',        'bs-nonce-9a4c2e7f1b5d8a3c6e0b9d4f2a7c1e5b' );
define( 'AUTH_SALT',        'bs-asalt-2d8f4a1c9e6b3d7f0a5c8e2b4d9f1a6c' );
define( 'SECURE_AUTH_SALT', 'bs-ssalt-7b3e9d2f5a1c8e4b6d0f9a3c5e7b1d8a' );
define( 'LOGGED_IN_SALT',   'bs-lsalt-4f9a2c6e1b8d3f5a7c0e9b2d4f6a8c1e' );
define( 'NONCE_SALT',       'bs-nsalt-1c5e8a3f9b2d6c4e7a0f8b3d5e9a2c6f' );

$table_prefix = 'wp_';

define( 'WP_DEBUG', false );
define( 'WP_HOME', 'http://localhost/BasarSpor' );
define( 'WP_SITEURL', 'http://localhost/BasarSpor' );

if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

require_once ABSPATH . 'wp-settings.php';
