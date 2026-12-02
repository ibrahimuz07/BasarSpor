<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Gerçek Zamanlı Bildirim & Yaklaşan Randevu Hatırlatma Motoru
 */
class BS_Notifications {

	public static function init() {
		// Kullanıcı oturum açtığında veya sayfa yüklediğinde yaklaşan randevu kontrolü
		add_action( 'wp_login', array( __CLASS__, 'check_user_upcoming_on_login' ), 10, 2 );
	}

	public static function maybe_schedule_cron() {
		if ( ! wp_next_scheduled( 'bs_hourly_reminder_check' ) ) {
			wp_schedule_event( time(), 'hourly', 'bs_hourly_reminder_check' );
		}
	}

	public static function check_user_upcoming_on_login( $user_login, $user ) {
		if ( $user && isset( $user->ID ) ) {
			self::process_upcoming_reminders_for_user( (int) $user->ID );
		}
	}

	public static function add( $user_id, $booking_id, $type, $title, $message ) {
		global $wpdb;
		if ( $user_id <= 0 ) {
			return false;
		}
		$t = BS_Database::table( 'notifications' );
		$wpdb->insert(
			$t,
			array(
				'user_id'    => (int) $user_id,
				'booking_id' => (int) $booking_id,
				'type'       => sanitize_key( $type ),
				'title'      => sanitize_text_field( $title ),
				'message'    => sanitize_textarea_field( $message ),
				'is_read'    => 0,
				'created_at' => current_time( 'mysql' ),
			)
		);
		return (int) $wpdb->insert_id;
	}

	/**
	 * Tüm kullanıcılar için yaklaşan randevuları kontrol et (WP-Cron / Admin tetiklemesi)
	 */
	public static function process_upcoming_reminders() {
		global $wpdb;
		$t_bookings = BS_Database::table( 'bookings' );
		$now_ts     = current_time( 'timestamp' );
		$limit_ts   = $now_ts + ( 48 * HOUR_IN_SECONDS );
		$today      = gmdate( 'Y-m-d', $now_ts );
		$limit_date = gmdate( 'Y-m-d', $limit_ts );

		$rows = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT * FROM {$t_bookings}
				 WHERE user_id > 0
				   AND reminder_sent = 0
				   AND status IN ('confirmed', 'pending')
				   AND (
					   (booking_date IS NOT NULL AND booking_date BETWEEN %s AND %s)
					   OR
					   (check_in_date IS NOT NULL AND check_in_date BETWEEN %s AND %s)
				   )",
				$today,
				$limit_date,
				$today,
				$limit_date
			),
			ARRAY_A
		);

		$sent = 0;
		foreach ( $rows as $b ) {
			if ( self::maybe_create_reminder_for_booking( $b ) ) {
				$sent++;
			}
		}
		return $sent;
	}

	/**
	 * Belirli bir kullanıcı için yaklaşan randevu hatırlatması üret (gerçek zamanlı kontrol)
	 */
	public static function process_upcoming_reminders_for_user( $user_id ) {
		global $wpdb;
		if ( $user_id <= 0 ) {
			return 0;
		}
		$t_bookings = BS_Database::table( 'bookings' );
		$now_ts     = current_time( 'timestamp' );
		$limit_ts   = $now_ts + ( 48 * HOUR_IN_SECONDS );
		$today      = date_i18n( 'Y-m-d', $now_ts );
		$limit_date = date_i18n( 'Y-m-d', $limit_ts );

		$rows = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT * FROM {$t_bookings}
				 WHERE user_id = %d
				   AND reminder_sent = 0
				   AND status IN ('confirmed', 'pending')
				   AND (
					   (booking_date IS NOT NULL AND booking_date BETWEEN %s AND %s)
					   OR
					   (check_in_date IS NOT NULL AND check_in_date BETWEEN %s AND %s)
				   )",
				$user_id,
				$today,
				$limit_date,
				$today,
				$limit_date
			),
			ARRAY_A
		);

		$sent = 0;
		foreach ( $rows as $b ) {
			if ( self::maybe_create_reminder_for_booking( $b ) ) {
				$sent++;
			}
		}
		return $sent;
	}

	private static function maybe_create_reminder_for_booking( $b ) {
		global $wpdb;
		$t_bookings = BS_Database::table( 'bookings' );

		$target_date = ! empty( $b['booking_date'] ) ? $b['booking_date'] : $b['check_in_date'];
		$target_time = ! empty( $b['booking_time'] ) ? $b['booking_time'] : '14:00';
		if ( empty( $target_date ) ) {
			return false;
		}

		$target_ts = strtotime( $target_date . ' ' . $target_time );
		$now_ts    = current_time( 'timestamp' );
		$diff_hrs  = ( $target_ts - $now_ts ) / 3600;

		if ( $diff_hrs >= -2 && $diff_hrs <= 48 ) {
			$label_map = array(
				'pt_individual' => 'Bireysel PT Antrenmanı',
				'pt_group'      => 'Grupsal Antrenman',
				'hall_rental'   => 'Özel Salon Kiralama',
				'stay_only'     => 'Konaklama Katı Rezervasyonu',
				'combo_stay_pt' => 'Konaklama + Ders Kombine Paketi',
				'cafe_table'    => 'Fit Kafe Masa Rezervasyonu',
			);
			$type_label = isset( $label_map[ $b['booking_type'] ] ) ? $label_map[ $b['booking_type'] ] : 'Randevu';
			$when_text  = $diff_hrs <= 24 ? '24 saatten az kaldı' : 'Yaklaşan randevunuz';

			self::add(
				(int) $b['user_id'],
				(int) $b['id'],
				'booking_reminder',
				'Yaklaşan Randevu Hatırlatması (' . $b['booking_code'] . ')',
				sprintf(
					'%s: %s tarih ve %s saatindeki %s rezervasyonunuz sizi bekliyor. Hazırlıklarınızı tamamlayabilirsiniz.',
					$when_text,
					date_i18n( 'd.m.Y', strtotime( $target_date ) ),
					$target_time,
					$type_label
				)
			);

			$wpdb->update(
				$t_bookings,
				array( 'reminder_sent' => 1 ),
				array( 'id' => (int) $b['id'] )
			);
			return true;
		}
		return false;
	}

	public static function get_user_notifications( $user_id, $limit = 20 ) {
		global $wpdb;
		if ( $user_id <= 0 ) {
			return array();
		}
		$t = BS_Database::table( 'notifications' );
		return $wpdb->get_results(
			$wpdb->prepare(
				"SELECT * FROM {$t} WHERE user_id = %d ORDER BY id DESC LIMIT %d",
				(int) $user_id,
				(int) $limit
			),
			ARRAY_A
		);
	}

	public static function get_unread_count( $user_id ) {
		global $wpdb;
		if ( $user_id <= 0 ) {
			return 0;
		}
		$t = BS_Database::table( 'notifications' );
		return (int) $wpdb->get_var(
			$wpdb->prepare(
				"SELECT COUNT(*) FROM {$t} WHERE user_id = %d AND is_read = 0",
				(int) $user_id
			)
		);
	}
}
