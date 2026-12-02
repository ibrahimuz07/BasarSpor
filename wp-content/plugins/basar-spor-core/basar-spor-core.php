<?php
/**
 * Plugin Name: Başar Spor Çekirdek & Rezervasyon Sistemi
 * Description: Başar Spor (Dark Luxury & Neumorphic) için PT paketleri, bireysel/grupsal antrenmanlar, antrenör takvim ve sertifikaları, salon kiralama, konaklama katı, kafe, tesis olanakları, gerçek zamanlı işbirlikçi telemetri, kombine rezervasyon ve akıllı bildirim altyapısı.
 * Version: 1.0.0
 * Author: Başar Spor Studio
 * Text Domain: basar-spor
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'BS_CORE_VERSION', '1.2.0' );
define( 'BS_CORE_PATH', plugin_dir_path( __FILE__ ) );
define( 'BS_CORE_URL', plugin_dir_url( __FILE__ ) );

require_once BS_CORE_PATH . 'includes/class-database.php';
require_once BS_CORE_PATH . 'includes/class-cpt.php';
require_once BS_CORE_PATH . 'includes/class-notifications.php';
require_once BS_CORE_PATH . 'includes/class-rest-api.php';
require_once BS_CORE_PATH . 'includes/class-admin-panel.php';

/**
 * Main Plugin Bootstrap
 */
class Basar_Spor_Core {

	private static $instance = null;

	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {
		register_activation_hook( __FILE__, array( $this, 'activate' ) );
		add_action( 'init', array( $this, 'init_components' ), 5 );
		add_action( 'init', array( 'BS_Notifications', 'maybe_schedule_cron' ) );
		add_action( 'bs_hourly_reminder_check', array( 'BS_Notifications', 'process_upcoming_reminders' ) );
		add_filter( 'login_redirect', array( $this, 'custom_login_redirect' ), 10, 3 );
		add_action( 'after_setup_theme', array( $this, 'hide_admin_bar_for_members' ) );
	}

	public function activate() {
		BS_Database::create_tables();
		BS_CPT::register();
		flush_rewrite_rules();
	}

	public function init_components() {
		BS_CPT::register();
		BS_REST_API::init();
		BS_Admin_Panel::init();
		BS_Notifications::init();
	}

	public function custom_login_redirect( $redirect_to, $request, $user ) {
		if ( isset( $user->roles ) && is_array( $user->roles ) ) {
			if ( in_array( 'administrator', $user->roles, true ) ) {
				return admin_url( 'admin.php?page=basar-spor-dashboard' );
			}
			return home_url( '/hesabim/' );
		}
		return $redirect_to;
	}

	public function hide_admin_bar_for_members() {
		if ( is_user_logged_in() && ! current_user_can( 'edit_posts' ) ) {
			show_admin_bar( false );
		}
	}
}

Basar_Spor_Core::instance();
