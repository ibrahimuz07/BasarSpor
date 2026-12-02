<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Veritabanı Şeması ve Telemetri / Rezervasyon İşlemleri
 */
class BS_Database {

	public static function table( $name ) {
		global $wpdb;
		return $wpdb->prefix . 'bs_' . $name;
	}

	public static function create_tables() {
		global $wpdb;
		$charset_collate = $wpdb->get_charset_collate();
		require_once ABSPATH . 'wp-admin/includes/upgrade.php';

		$t_bookings      = self::table( 'bookings' );
		$t_notifications = self::table( 'notifications' );
		$t_telemetry     = self::table( 'telemetry' );
		$t_presence      = self::table( 'presence' );
		$t_events        = self::table( 'events' );

		$sql_bookings = "CREATE TABLE {$t_bookings} (
			id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
			booking_code VARCHAR(32) NOT NULL,
			user_id BIGINT UNSIGNED NOT NULL DEFAULT 0,
			guest_name VARCHAR(120) NOT NULL DEFAULT '',
			guest_email VARCHAR(150) NOT NULL DEFAULT '',
			guest_phone VARCHAR(40) NOT NULL DEFAULT '',
			booking_type VARCHAR(40) NOT NULL DEFAULT 'pt_individual',
			program_id BIGINT UNSIGNED NOT NULL DEFAULT 0,
			trainer_id BIGINT UNSIGNED NOT NULL DEFAULT 0,
			hall_id BIGINT UNSIGNED NOT NULL DEFAULT 0,
			room_id BIGINT UNSIGNED NOT NULL DEFAULT 0,
			booking_date DATE NULL,
			booking_time VARCHAR(20) NOT NULL DEFAULT '',
			check_in_date DATE NULL,
			check_out_date DATE NULL,
			nights INT UNSIGNED NOT NULL DEFAULT 0,
			guests_count INT UNSIGNED NOT NULL DEFAULT 1,
			addons_json LONGTEXT NULL,
			cafe_order_json LONGTEXT NULL,
			total_price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
			status VARCHAR(25) NOT NULL DEFAULT 'confirmed',
			notes TEXT NULL,
			reminder_sent TINYINT(1) NOT NULL DEFAULT 0,
			created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
			updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
			PRIMARY KEY (id),
			UNIQUE KEY booking_code (booking_code),
			KEY idx_user_status (user_id, status),
			KEY idx_dates (booking_date, check_in_date)
		) {$charset_collate};";

		$sql_notifications = "CREATE TABLE {$t_notifications} (
			id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
			user_id BIGINT UNSIGNED NOT NULL,
			booking_id BIGINT UNSIGNED NOT NULL DEFAULT 0,
			type VARCHAR(40) NOT NULL DEFAULT 'info',
			title VARCHAR(200) NOT NULL,
			message TEXT NOT NULL,
			is_read TINYINT(1) NOT NULL DEFAULT 0,
			created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
			PRIMARY KEY (id),
			KEY idx_user_read (user_id, is_read)
		) {$charset_collate};";

		$sql_telemetry = "CREATE TABLE {$t_telemetry} (
			id INT UNSIGNED NOT NULL AUTO_INCREMENT,
			gym_occupancy_pct INT UNSIGNED NOT NULL DEFAULT 48,
			gym_active_members INT UNSIGNED NOT NULL DEFAULT 34,
			gym_capacity INT UNSIGNED NOT NULL DEFAULT 70,
			cafe_free_tables INT UNSIGNED NOT NULL DEFAULT 9,
			cafe_total_tables INT UNSIGNED NOT NULL DEFAULT 14,
			parking_free_spots INT UNSIGNED NOT NULL DEFAULT 28,
			parking_total_spots INT UNSIGNED NOT NULL DEFAULT 45,
			rooms_available INT UNSIGNED NOT NULL DEFAULT 8,
			rooms_total INT UNSIGNED NOT NULL DEFAULT 12,
			active_trainers INT UNSIGNED NOT NULL DEFAULT 4,
			updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
			PRIMARY KEY (id)
		) {$charset_collate};";

		$sql_presence = "CREATE TABLE {$t_presence} (
			session_key VARCHAR(64) NOT NULL,
			user_id BIGINT UNSIGNED NOT NULL DEFAULT 0,
			user_label VARCHAR(80) NOT NULL DEFAULT 'Ziyaretçi',
			current_page VARCHAR(120) NOT NULL DEFAULT '/',
			locked_slot VARCHAR(120) NOT NULL DEFAULT '',
			heartbeat_at DATETIME NOT NULL,
			PRIMARY KEY (session_key),
			KEY idx_heartbeat (heartbeat_at)
		) {$charset_collate};";

		$sql_events = "CREATE TABLE {$t_events} (
			id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
			event_type VARCHAR(40) NOT NULL DEFAULT 'pulse',
			message VARCHAR(255) NOT NULL,
			meta_json TEXT NULL,
			created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
			PRIMARY KEY (id),
			KEY idx_created (created_at)
		) {$charset_collate};";

		dbDelta( $sql_bookings );
		dbDelta( $sql_notifications );
		dbDelta( $sql_telemetry );
		dbDelta( $sql_presence );
		dbDelta( $sql_events );

		self::ensure_default_telemetry();
	}

	public static function ensure_default_telemetry() {
		global $wpdb;
		$t   = self::table( 'telemetry' );
		$row = $wpdb->get_row( "SELECT * FROM {$t} WHERE id = 1" );
		if ( ! $row ) {
			$wpdb->insert(
				$t,
				array(
					'id'                 => 1,
					'gym_occupancy_pct'  => 46,
					'gym_active_members' => 32,
					'gym_capacity'       => 70,
					'cafe_free_tables'   => 9,
					'cafe_total_tables'  => 14,
					'parking_free_spots' => 27,
					'parking_total_spots'=> 45,
					'rooms_available'    => 9,
					'rooms_total'        => 12,
					'active_trainers'    => 4,
				)
			);
		}
	}

	public static function get_telemetry() {
		global $wpdb;
		self::ensure_default_telemetry();
		$t   = self::table( 'telemetry' );
		$row = $wpdb->get_row( "SELECT * FROM {$t} WHERE id = 1", ARRAY_A );
		if ( ! $row ) {
			return array();
		}

		// Canlı rezervasyon sayılarıyla dinamik senkronizasyon
		$t_bookings   = self::table( 'bookings' );
		$today        = current_time( 'Y-m-d' );
		$today_count  = (int) $wpdb->get_var(
			$wpdb->prepare(
				"SELECT COUNT(*) FROM {$t_bookings} WHERE status IN ('confirmed','pending') AND (booking_date = %s OR (check_in_date <= %s AND check_out_date >= %s))",
				$today,
				$today,
				$today
			)
		);
		$stay_booked  = (int) $wpdb->get_var(
			$wpdb->prepare(
				"SELECT COUNT(*) FROM {$t_bookings} WHERE status IN ('confirmed','pending') AND room_id > 0 AND check_in_date <= %s AND check_out_date >= %s",
				$today,
				$today
			)
		);
		$cafe_booked  = (int) $wpdb->get_var(
			$wpdb->prepare(
				"SELECT COUNT(*) FROM {$t_bookings} WHERE status IN ('confirmed','pending') AND booking_type = 'cafe_table' AND booking_date = %s",
				$today
			)
		);

		$row['today_bookings']  = $today_count;
		$row['rooms_available'] = max( 1, (int) $row['rooms_total'] - $stay_booked );
		$row['cafe_free_tables'] = max( 1, (int) $row['cafe_free_tables'] - min( 4, $cafe_booked ) );
		return $row;
	}

	public static function log_event( $type, $message, $meta = array() ) {
		global $wpdb;
		$t = self::table( 'events' );
		$wpdb->insert(
			$t,
			array(
				'event_type' => sanitize_key( $type ),
				'message'    => sanitize_text_field( $message ),
				'meta_json'  => wp_json_encode( $meta ),
				'created_at' => current_time( 'mysql' ),
			)
		);
		// Eski eventleri sade tut
		$wpdb->query( "DELETE FROM {$t} WHERE id NOT IN (SELECT id FROM (SELECT id FROM {$t} ORDER BY id DESC LIMIT 30) x)" );
	}

	public static function generate_booking_code() {
		return 'BS-' . current_time( 'Y' ) . '-' . strtoupper( wp_generate_password( 5, false, false ) );
	}
}
