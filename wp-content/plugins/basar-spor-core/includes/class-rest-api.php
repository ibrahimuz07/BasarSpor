<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * REST API: Gerçek Zamanlı Telemetri, İşbirlikçi Senkronizasyon, Rezervasyon, Bildirim ve Üyelik
 */
class BS_REST_API {

	const NAMESPACE = 'basarspor/v1';

	public static function init() {
		add_action( 'rest_api_init', array( __CLASS__, 'register_routes' ) );
		// Priority 5: rest_cookie_check_errors (priority 100) öncesinde auth rotalarında X-WP-Nonce başlığını temizle
		add_filter( 'rest_authentication_errors', array( __CLASS__, 'strip_auth_nonce_early' ), 5 );
		// Priority 999: Eğer rest_cookie_invalid_nonce üretilmişse auth rotaları için hatayı temizle
		add_filter( 'rest_authentication_errors', array( __CLASS__, 'filter_rest_auth_errors' ), 999 );
	}

	public static function strip_auth_nonce_early( $errors ) {
		$uri   = isset( $_SERVER['REQUEST_URI'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '';
		$route = isset( $_GET['rest_route'] ) ? sanitize_text_field( wp_unslash( $_GET['rest_route'] ) ) : '';
		if ( strpos( $uri, '/basarspor/v1/auth/' ) !== false || strpos( $route, '/basarspor/v1/auth/' ) !== false ) {
			unset( $_SERVER['HTTP_X_WP_NONCE'] );
			unset( $_REQUEST['_wpnonce'] );
			unset( $_POST['_wpnonce'] );
			unset( $_GET['_wpnonce'] );
		}
		return $errors;
	}

	public static function filter_rest_auth_errors( $errors ) {
		if ( is_wp_error( $errors ) && 'rest_cookie_invalid_nonce' === $errors->get_error_code() ) {
			$uri   = isset( $_SERVER['REQUEST_URI'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '';
			$route = isset( $_GET['rest_route'] ) ? sanitize_text_field( wp_unslash( $_GET['rest_route'] ) ) : '';
			if ( strpos( $uri, '/basarspor/v1/auth/' ) !== false || strpos( $route, '/basarspor/v1/auth/' ) !== false ) {
				return null; // Genel giriş / kayıt uçlarında bayat oturum nonce'unu yok say ve devam et
			}
		}
		return $errors;
	}

	public static function register_routes() {
		register_rest_route(
			self::NAMESPACE,
			'/live-state',
			array(
				'methods'             => 'GET',
				'callback'            => array( __CLASS__, 'get_live_state' ),
				'permission_callback' => '__return_true',
			)
		);

		register_rest_route(
			self::NAMESPACE,
			'/presence',
			array(
				'methods'             => 'POST',
				'callback'            => array( __CLASS__, 'update_presence' ),
				'permission_callback' => '__return_true',
			)
		);

		register_rest_route(
			self::NAMESPACE,
			'/availability',
			array(
				'methods'             => 'GET',
				'callback'            => array( __CLASS__, 'check_availability' ),
				'permission_callback' => '__return_true',
			)
		);

		register_rest_route(
			self::NAMESPACE,
			'/book',
			array(
				'methods'             => 'POST',
				'callback'            => array( __CLASS__, 'create_booking' ),
				'permission_callback' => '__return_true',
			)
		);

		register_rest_route(
			self::NAMESPACE,
			'/booking/cancel',
			array(
				'methods'             => 'POST',
				'callback'            => array( __CLASS__, 'cancel_booking' ),
				'permission_callback' => function () {
					return is_user_logged_in();
				},
			)
		);

		register_rest_route(
			self::NAMESPACE,
			'/notifications/read',
			array(
				'methods'             => 'POST',
				'callback'            => array( __CLASS__, 'mark_notifications_read' ),
				'permission_callback' => function () {
					return is_user_logged_in();
				},
			)
		);

		register_rest_route(
			self::NAMESPACE,
			'/auth/login',
			array(
				'methods'             => 'POST',
				'callback'            => array( __CLASS__, 'ajax_login' ),
				'permission_callback' => '__return_true',
			)
		);

		register_rest_route(
			self::NAMESPACE,
			'/auth/register',
			array(
				'methods'             => 'POST',
				'callback'            => array( __CLASS__, 'ajax_register' ),
				'permission_callback' => '__return_true',
			)
		);

		register_rest_route(
			self::NAMESPACE,
			'/admin/telemetry',
			array(
				'methods'             => 'POST',
				'callback'            => array( __CLASS__, 'admin_update_telemetry' ),
				'permission_callback' => function () {
					return current_user_can( 'manage_options' );
				},
			)
		);

		register_rest_route(
			self::NAMESPACE,
			'/admin/booking-status',
			array(
				'methods'             => 'POST',
				'callback'            => array( __CLASS__, 'admin_update_booking_status' ),
				'permission_callback' => function () {
					return current_user_can( 'manage_options' );
				},
			)
		);

		register_rest_route(
			self::NAMESPACE,
			'/admin/notify-user',
			array(
				'methods'             => 'POST',
				'callback'            => array( __CLASS__, 'admin_notify_user' ),
				'permission_callback' => function () {
					return current_user_can( 'manage_options' );
				},
			)
		);

		register_rest_route(
			self::NAMESPACE,
			'/admin/trigger-reminders',
			array(
				'methods'             => 'POST',
				'callback'            => array( __CLASS__, 'admin_trigger_reminders' ),
				'permission_callback' => function () {
					return current_user_can( 'manage_options' );
				},
			)
		);

		register_rest_route(
			self::NAMESPACE,
			'/ai-chat',
			array(
				'methods'             => 'POST',
				'callback'            => array( __CLASS__, 'ai_chat' ),
				'permission_callback' => '__return_true',
			)
		);
	}

	public static function get_live_state( WP_REST_Request $request ) {
		global $wpdb;
		$t_presence = BS_Database::table( 'presence' );
		$t_events   = BS_Database::table( 'events' );

		// 25 saniyeden eski aktif oturumları temizle
		$cutoff = gmdate( 'Y-m-d H:i:s', current_time( 'timestamp' ) - 25 );
		$wpdb->query( $wpdb->prepare( "DELETE FROM {$t_presence} WHERE heartbeat_at < %s", $cutoff ) );

		$active_rows = $wpdb->get_results( "SELECT session_key, user_label, current_page, locked_slot FROM {$t_presence} ORDER BY heartbeat_at DESC LIMIT 20", ARRAY_A );
		$events      = $wpdb->get_results( "SELECT id, event_type, message, created_at FROM {$t_events} ORDER BY id DESC LIMIT 8", ARRAY_A );

		$locked_slots = array();
		foreach ( $active_rows as $r ) {
			if ( ! empty( $r['locked_slot'] ) ) {
				$locked_slots[] = array(
					'slot'  => $r['locked_slot'],
					'label' => $r['user_label'],
					'key'   => substr( $r['session_key'], 0, 8 ),
				);
			}
		}

		$user_id       = get_current_user_id();
		$notifications = array();
		$unread_count  = 0;

		if ( $user_id > 0 ) {
			BS_Notifications::process_upcoming_reminders_for_user( $user_id );
			$notifications = BS_Notifications::get_user_notifications( $user_id, 15 );
			$unread_count  = BS_Notifications::get_unread_count( $user_id );
		}

		return rest_ensure_response(
			array(
				'telemetry'      => BS_Database::get_telemetry(),
				'active_viewers' => max( 1, count( $active_rows ) ),
				'locked_slots'   => $locked_slots,
				'events'         => $events,
				'notifications'  => $notifications,
				'unread_count'   => $unread_count,
				'server_time'    => current_time( 'H:i:s' ),
			)
		);
	}

	public static function update_presence( WP_REST_Request $request ) {
		global $wpdb;
		$params      = $request->get_json_params();
		$session_key = isset( $params['session_key'] ) ? sanitize_key( $params['session_key'] ) : '';
		if ( empty( $session_key ) ) {
			return new WP_Error( 'invalid_session', 'Geçersiz oturum anahtarı.', array( 'status' => 400 ) );
		}

		$user        = wp_get_current_user();
		$user_id     = $user && $user->ID ? (int) $user->ID : 0;
		$user_label  = $user_id ? $user->display_name : 'Üye / Misafir';
		$page        = isset( $params['current_page'] ) ? sanitize_text_field( $params['current_page'] ) : '/';
		$locked_slot = isset( $params['locked_slot'] ) ? sanitize_text_field( $params['locked_slot'] ) : '';

		$t_presence = BS_Database::table( 'presence' );
		$prev_slot  = $wpdb->get_var( $wpdb->prepare( "SELECT locked_slot FROM {$t_presence} WHERE session_key = %s", $session_key ) );

		$wpdb->replace(
			$t_presence,
			array(
				'session_key'  => $session_key,
				'user_id'      => $user_id,
				'user_label'   => $user_label,
				'current_page' => $page,
				'locked_slot'  => $locked_slot,
				'heartbeat_at' => current_time( 'mysql' ),
			)
		);

		if ( ! empty( $locked_slot ) && $locked_slot !== $prev_slot ) {
			BS_Database::log_event( 'collab_select', $user_label . ' şu an bir slot inceliyor: ' . $locked_slot );
		}

		return rest_ensure_response( array( 'ok' => true ) );
	}

	public static function check_availability( WP_REST_Request $request ) {
		global $wpdb;
		$t_bookings = BS_Database::table( 'bookings' );
		$date       = sanitize_text_field( $request->get_param( 'date' ) );
		$trainer_id = (int) $request->get_param( 'trainer_id' );
		$hall_id    = (int) $request->get_param( 'hall_id' );
		$room_id    = (int) $request->get_param( 'room_id' );
		$check_in   = sanitize_text_field( $request->get_param( 'check_in' ) );
		$check_out  = sanitize_text_field( $request->get_param( 'check_out' ) );

		$booked_times = array();
		if ( ! empty( $date ) && ( $trainer_id > 0 || $hall_id > 0 ) ) {
			$where  = array( "status IN ('confirmed','pending')", $wpdb->prepare( 'booking_date = %s', $date ) );
			$or_sub = array();
			if ( $trainer_id > 0 ) {
				$or_sub[] = $wpdb->prepare( 'trainer_id = %d', $trainer_id );
			}
			if ( $hall_id > 0 ) {
				$or_sub[] = $wpdb->prepare( 'hall_id = %d', $hall_id );
			}
			if ( ! empty( $or_sub ) ) {
				$where[]      = '(' . implode( ' OR ', $or_sub ) . ')';
				$sql          = "SELECT booking_time FROM {$t_bookings} WHERE " . implode( ' AND ', $where );
				$booked_times = $wpdb->get_col( $sql );
			}
		}

		$room_available = true;
		if ( $room_id > 0 && ! empty( $check_in ) && ! empty( $check_out ) ) {
			$conflict = (int) $wpdb->get_var(
				$wpdb->prepare(
					"SELECT COUNT(*) FROM {$t_bookings}
					 WHERE room_id = %d
					   AND status IN ('confirmed','pending')
					   AND check_in_date < %s
					   AND check_out_date > %s",
					$room_id,
					$check_out,
					$check_in
				)
			);
			$room_available = ( 0 === $conflict );
		}

		return rest_ensure_response(
			array(
				'booked_times'   => array_values( array_filter( array_unique( $booked_times ) ) ),
				'room_available' => $room_available,
			)
		);
	}

	public static function get_addon_catalog() {
		return array(
			'breakfast'    => array( 'label' => 'Organik Sporcu Kahvaltısı', 'price' => 450 ),
			'recovery_spa' => array( 'label' => 'Recovery Sauna & Buz Banyosu', 'price' => 600 ),
			'cafe_macro'   => array( 'label' => 'Günlük Protein & Makro Kafe Paketi', 'price' => 380 ),
			'late_checkout'=> array( 'label' => 'Geç Çıkış (16:00 Late Check-Out)', 'price' => 500 ),
			'vip_parking'  => array( 'label' => 'VIP Vale & Ayrılmış Kapalı Otopark', 'price' => 250 ),
		);
	}

	public static function create_booking( WP_REST_Request $request ) {
		global $wpdb;
		$params = $request->get_json_params();
		if ( empty( $params ) ) {
			$params = $request->get_params();
		}

		$user_id      = get_current_user_id();
		$user         = $user_id ? wp_get_current_user() : null;
		$guest_name   = ! empty( $params['guest_name'] ) ? sanitize_text_field( $params['guest_name'] ) : ( $user ? $user->display_name : '' );
		$guest_email  = ! empty( $params['guest_email'] ) ? sanitize_email( $params['guest_email'] ) : ( $user ? $user->user_email : '' );
		$guest_phone  = ! empty( $params['guest_phone'] ) ? sanitize_text_field( $params['guest_phone'] ) : '';
		$booking_type = ! empty( $params['booking_type'] ) ? sanitize_key( $params['booking_type'] ) : 'pt_individual';

		if ( empty( $guest_name ) || empty( $guest_email ) ) {
			return new WP_Error( 'missing_contact', 'Lütfen ad soyad ve e-posta bilgilerinizi eksiksiz girin.', array( 'status' => 400 ) );
		}

		$program_id   = isset( $params['program_id'] ) ? (int) $params['program_id'] : 0;
		$trainer_id   = isset( $params['trainer_id'] ) ? (int) $params['trainer_id'] : 0;
		$hall_id      = isset( $params['hall_id'] ) ? (int) $params['hall_id'] : 0;
		$room_id      = isset( $params['room_id'] ) ? (int) $params['room_id'] : 0;
		$booking_date = ! empty( $params['booking_date'] ) ? sanitize_text_field( $params['booking_date'] ) : null;
		$booking_time = ! empty( $params['booking_time'] ) ? sanitize_text_field( $params['booking_time'] ) : '';
		$check_in     = ! empty( $params['check_in_date'] ) ? sanitize_text_field( $params['check_in_date'] ) : null;
		$check_out    = ! empty( $params['check_out_date'] ) ? sanitize_text_field( $params['check_out_date'] ) : null;
		$guests_count = isset( $params['guests_count'] ) ? max( 1, (int) $params['guests_count'] ) : 1;
		$notes        = isset( $params['notes'] ) ? sanitize_textarea_field( $params['notes'] ) : '';

		$t_bookings = BS_Database::table( 'bookings' );

		// Çakışma kontrolü (Antrenör veya Salon)
		if ( ! empty( $booking_date ) && ! empty( $booking_time ) && ( $trainer_id > 0 || $hall_id > 0 ) ) {
			$cond = array();
			if ( $trainer_id > 0 ) {
				$cond[] = $wpdb->prepare( 'trainer_id = %d', $trainer_id );
			}
			if ( $hall_id > 0 ) {
				$cond[] = $wpdb->prepare( 'hall_id = %d', $hall_id );
			}
			$conflict = (int) $wpdb->get_var(
				$wpdb->prepare(
					"SELECT COUNT(*) FROM {$t_bookings}
					 WHERE status IN ('confirmed','pending')
					   AND booking_date = %s
					   AND booking_time = %s
					   AND (" . implode( ' OR ', $cond ) . ')',
					$booking_date,
					$booking_time
				)
			);
			if ( $conflict > 0 && 'pt_group' !== $booking_type ) {
				return new WP_Error( 'slot_taken', 'Seçtiğiniz saat dilimi az önce doldu. Lütfen başka bir saat seçin.', array( 'status' => 409 ) );
			}
		}

		// Çakışma kontrolü (Konaklama Odası)
		$nights = 0;
		if ( $room_id > 0 && ! empty( $check_in ) && ! empty( $check_out ) ) {
			$t1 = strtotime( $check_in );
			$t2 = strtotime( $check_out );
			if ( ! $t1 || ! $t2 || $t2 <= $t1 ) {
				return new WP_Error( 'invalid_dates', 'Çıkış tarihi giriş tarihinden sonraki bir gün olmalıdır.', array( 'status' => 400 ) );
			}
			$nights = (int) round( ( $t2 - $t1 ) / DAY_IN_SECONDS );

			$room_conflict = (int) $wpdb->get_var(
				$wpdb->prepare(
					"SELECT COUNT(*) FROM {$t_bookings}
					 WHERE room_id = %d
					   AND status IN ('confirmed','pending')
					   AND check_in_date < %s
					   AND check_out_date > %s",
					$room_id,
					$check_out,
					$check_in
				)
			);
			if ( $room_conflict > 0 ) {
				return new WP_Error( 'room_unavailable', 'Seçtiğiniz tarihlerde bu süit/oda dolu. Lütfen başka bir tarih veya oda seçin.', array( 'status' => 409 ) );
			}
		}

		// Sunucu tarafı net fiyat hesaplama
		$total_price = 0.0;
		if ( $program_id > 0 ) {
			$p_price = (float) get_post_meta( $program_id, '_bs_price', true );
			$total_price += $p_price;
		} elseif ( $trainer_id > 0 && in_array( $booking_type, array( 'pt_individual', 'combo_stay_pt' ), true ) ) {
			$total_price += (float) get_post_meta( $trainer_id, '_bs_session_rate', true );
		}

		if ( $hall_id > 0 && 'hall_rental' === $booking_type ) {
			$total_price += (float) get_post_meta( $hall_id, '_bs_hourly_rate', true );
		}

		if ( $room_id > 0 && $nights > 0 ) {
			$nightly      = (float) get_post_meta( $room_id, '_bs_nightly_rate', true );
			$total_price += $nightly * $nights;
		}

		// Ek seçenekler
		$catalog        = self::get_addon_catalog();
		$selected_keys  = isset( $params['addons'] ) && is_array( $params['addons'] ) ? array_map( 'sanitize_key', $params['addons'] ) : array();
		$applied_addons = array();
		foreach ( $selected_keys as $ak ) {
			if ( isset( $catalog[ $ak ] ) ) {
				$applied_addons[ $ak ] = $catalog[ $ak ];
				$multiplier            = ( $nights > 1 && in_array( $ak, array( 'breakfast', 'cafe_macro' ), true ) ) ? $nights : 1;
				$total_price          += $catalog[ $ak ]['price'] * $multiplier;
			}
		}

		// Kafe siparişi varsa
		$cafe_items_raw = isset( $params['cafe_items'] ) && is_array( $params['cafe_items'] ) ? $params['cafe_items'] : array();
		$cafe_items     = array();
		foreach ( $cafe_items_raw as $ci ) {
			$title = isset( $ci['name'] ) ? sanitize_text_field( $ci['name'] ) : '';
			$price = isset( $ci['price'] ) ? (float) $ci['price'] : 0;
			$qty   = isset( $ci['qty'] ) ? max( 1, (int) $ci['qty'] ) : 1;
			if ( $title && $price > 0 ) {
				$cafe_items[] = array(
					'name'  => $title,
					'price' => $price,
					'qty'   => $qty,
				);
				$total_price += $price * $qty;
			}
		}

		// Tek Seferde Konaklama + Ders Kombine İndirimi (%12 avantaj)
		$combo_discount = 0;
		if ( 'combo_stay_pt' === $booking_type && $room_id > 0 && ( $program_id > 0 || $trainer_id > 0 ) ) {
			$combo_discount = round( $total_price * 0.12, 2 );
			$total_price    = max( 0, $total_price - $combo_discount );
		}

		$booking_code = BS_Database::generate_booking_code();

		$inserted = $wpdb->insert(
			$t_bookings,
			array(
				'booking_code'    => $booking_code,
				'user_id'         => $user_id,
				'guest_name'      => $guest_name,
				'guest_email'     => $guest_email,
				'guest_phone'     => $guest_phone,
				'booking_type'    => $booking_type,
				'program_id'      => $program_id,
				'trainer_id'      => $trainer_id,
				'hall_id'         => $hall_id,
				'room_id'         => $room_id,
				'booking_date'    => $booking_date,
				'booking_time'    => $booking_time,
				'check_in_date'   => $check_in,
				'check_out_date'  => $check_out,
				'nights'          => $nights,
				'guests_count'    => $guests_count,
				'addons_json'     => wp_json_encode( $applied_addons ),
				'cafe_order_json' => wp_json_encode( $cafe_items ),
				'total_price'     => $total_price,
				'status'          => 'confirmed',
				'notes'           => $notes,
				'created_at'      => current_time( 'mysql' ),
			)
		);

		if ( ! $inserted ) {
			return new WP_Error( 'db_error', 'Rezervasyon kaydedilirken bir hata oluştu.', array( 'status' => 500 ) );
		}

		$booking_id = (int) $wpdb->insert_id;

		// İşbirlikçi canlı akış kaydı
		$type_titles = array(
			'pt_individual' => 'Bireysel PT Randevusu',
			'pt_group'      => 'Grupsal Antrenman',
			'hall_rental'   => 'Özel Salon Kiralama',
			'stay_only'     => 'Konaklama Katı Rezervasyonu',
			'combo_stay_pt' => 'Konaklama + Ders Kombine Paketi',
			'cafe_table'    => 'Fit Kafe Masa & Menü',
		);
		$label = isset( $type_titles[ $booking_type ] ) ? $type_titles[ $booking_type ] : 'Rezervasyon';
		BS_Database::log_event( 'booking', $guest_name . ' için ' . $label . ' oluşturuldu (' . $booking_code . ').' );

		// Kayıtlı kullanıcıya bildirim gönder + yaklaşan kontrolü yap
		if ( $user_id > 0 ) {
			$date_text = $booking_date ? date_i18n( 'd.m.Y', strtotime( $booking_date ) ) . ( $booking_time ? ' ' . $booking_time : '' ) : ( $check_in ? date_i18n( 'd.m.Y', strtotime( $check_in ) ) : 'Belirlendi' );
			BS_Notifications::add(
				$user_id,
				$booking_id,
				'booking_created',
				'Randevunuz Onaylandı (' . $booking_code . ')',
				sprintf( '%s kaydınız (%s) başarıyla oluşturuldu. Toplam tutar: ₺%s', $label, $date_text, number_format_i18n( $total_price, 0 ) )
			);
			BS_Notifications::process_upcoming_reminders_for_user( $user_id );
		}

		return rest_ensure_response(
			array(
				'ok'             => true,
				'booking_id'     => $booking_id,
				'booking_code'   => $booking_code,
				'total_price'    => $total_price,
				'combo_discount' => $combo_discount,
				'status'         => 'confirmed',
				'message'        => 'Rezervasyonunuz (' . $booking_code . ') onaylandı.',
			)
		);
	}

	public static function cancel_booking( WP_REST_Request $request ) {
		global $wpdb;
		$params     = $request->get_json_params();
		$booking_id = isset( $params['booking_id'] ) ? (int) $params['booking_id'] : 0;
		$user_id    = get_current_user_id();
		$t_bookings = BS_Database::table( 'bookings' );

		$booking = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$t_bookings} WHERE id = %d", $booking_id ), ARRAY_A );
		if ( ! $booking ) {
			return new WP_Error( 'not_found', 'Rezervasyon bulunamadı.', array( 'status' => 404 ) );
		}
		if ( (int) $booking['user_id'] !== $user_id && ! current_user_can( 'manage_options' ) ) {
			return new WP_Error( 'forbidden', 'Bu rezervasyonu iptal etme yetkiniz yok.', array( 'status' => 403 ) );
		}

		$wpdb->update(
			$t_bookings,
			array( 'status' => 'cancelled' ),
			array( 'id' => $booking_id )
		);

		BS_Database::log_event( 'cancel', $booking['booking_code'] . ' numaralı rezervasyon iptal edildi; kontenjan yeniden açıldı.' );

		BS_Notifications::add(
			(int) $booking['user_id'],
			$booking_id,
			'booking_cancelled',
			'Randevu İptal Bildirimi (' . $booking['booking_code'] . ')',
			$booking['booking_code'] . ' numaralı rezervasyonunuz talebiniz üzerine iptal edildi. Dilediğiniz zaman yeni bir tarih seçebilirsiniz.'
		);

		return rest_ensure_response(
			array(
				'ok'      => true,
				'message' => 'Rezervasyon iptal edildi ve bildirim gönderildi.',
			)
		);
	}

	public static function mark_notifications_read( WP_REST_Request $request ) {
		global $wpdb;
		$user_id = get_current_user_id();
		$params  = $request->get_json_params();
		$notif_id = isset( $params['id'] ) ? (int) $params['id'] : 0;
		$t        = BS_Database::table( 'notifications' );

		if ( $notif_id > 0 ) {
			$wpdb->update( $t, array( 'is_read' => 1 ), array( 'id' => $notif_id, 'user_id' => $user_id ) );
		} else {
			$wpdb->update( $t, array( 'is_read' => 1 ), array( 'user_id' => $user_id ) );
		}

		return rest_ensure_response(
			array(
				'ok'           => true,
				'unread_count' => BS_Notifications::get_unread_count( $user_id ),
			)
		);
	}

	public static function ajax_login( WP_REST_Request $request ) {
		$params   = $request->get_json_params();
		$login    = isset( $params['username'] ) ? sanitize_text_field( $params['username'] ) : '';
		$password = isset( $params['password'] ) ? (string) $params['password'] : '';
		$remember = ! empty( $params['remember'] );

		if ( empty( $login ) || empty( $password ) ) {
			return new WP_Error( 'empty_creds', 'Kullanıcı adı/e-posta ve şifre gereklidir.', array( 'status' => 400 ) );
		}

		// Önceki bellek kullanıcısını sıfırla
		wp_set_current_user( 0 );

		// Kullanıcı bilgilerini doğrula
		$user = wp_authenticate( $login, $password );

		if ( is_wp_error( $user ) ) {
			return new WP_Error( 'login_failed', 'Giriş bilgileri hatalı. Lütfen kontrol edin.', array( 'status' => 401 ) );
		}

		// Yeni kullanıcı oturumunu ve çerezlerini temiz biçimde oluştur
		wp_set_current_user( $user->ID );
		wp_set_auth_cookie( $user->ID, $remember );
		do_action( 'wp_login', $user->user_login, $user );

		$redirect = in_array( 'administrator', (array) $user->roles, true )
			? admin_url( 'admin.php?page=basar-spor-dashboard' )
			: home_url( '/hesabim/' );

		return rest_ensure_response(
			array(
				'ok'       => true,
				'redirect' => $redirect,
				'user'     => $user->display_name,
			)
		);
	}

	public static function ajax_register( WP_REST_Request $request ) {
		$params   = $request->get_json_params();
		$username = isset( $params['username'] ) ? sanitize_user( $params['username'] ) : '';
		$email    = isset( $params['email'] ) ? sanitize_email( $params['email'] ) : '';
		$name     = isset( $params['full_name'] ) ? sanitize_text_field( $params['full_name'] ) : $username;
		$phone    = isset( $params['phone'] ) ? sanitize_text_field( $params['phone'] ) : '';
		$password = isset( $params['password'] ) ? (string) $params['password'] : '';

		if ( empty( $username ) || empty( $email ) || empty( $password ) ) {
			return new WP_Error( 'missing_fields', 'Tüm zorunlu alanları doldurunuz.', array( 'status' => 400 ) );
		}
		if ( username_exists( $username ) || email_exists( $email ) ) {
			return new WP_Error( 'user_exists', 'Bu kullanıcı adı veya e-posta zaten kayıtlı.', array( 'status' => 409 ) );
		}

		$user_id = wp_create_user( $username, $password, $email );
		if ( is_wp_error( $user_id ) ) {
			return new WP_Error( 'register_error', $user_id->get_error_message(), array( 'status' => 400 ) );
		}

		wp_update_user(
			array(
				'ID'           => $user_id,
				'display_name' => $name,
				'first_name'   => $name,
				'role'         => 'subscriber',
			)
		);
		update_user_meta( $user_id, 'bs_phone', $phone );

		BS_Notifications::add(
			$user_id,
			0,
			'admin_notice',
			'Başar Spor Kulübüne Hoş Geldiniz',
			'Üyelik kaydınız tamamlandı. PT dersleri, salon kiralama ve Konaklama + Ders kombine paketlerini tek seferde planlayabilirsiniz.'
		);

		wp_set_current_user( $user_id );
		wp_set_auth_cookie( $user_id, true );

		return rest_ensure_response(
			array(
				'ok'       => true,
				'redirect' => home_url( '/hesabim/' ),
				'message'  => 'Kaydınız oluşturuldu, üye paneline yönlendiriliyorsunuz...',
			)
		);
	}

	public static function admin_update_telemetry( WP_REST_Request $request ) {
		global $wpdb;
		$params = $request->get_json_params();
		$t      = BS_Database::table( 'telemetry' );

		$data = array(
			'gym_occupancy_pct'  => isset( $params['gym_occupancy_pct'] ) ? min( 100, max( 0, (int) $params['gym_occupancy_pct'] ) ) : 46,
			'gym_active_members' => isset( $params['gym_active_members'] ) ? max( 0, (int) $params['gym_active_members'] ) : 32,
			'cafe_free_tables'   => isset( $params['cafe_free_tables'] ) ? max( 0, (int) $params['cafe_free_tables'] ) : 9,
			'parking_free_spots' => isset( $params['parking_free_spots'] ) ? max( 0, (int) $params['parking_free_spots'] ) : 27,
			'rooms_available'    => isset( $params['rooms_available'] ) ? max( 0, (int) $params['rooms_available'] ) : 9,
			'active_trainers'    => isset( $params['active_trainers'] ) ? max( 0, (int) $params['active_trainers'] ) : 4,
		);

		$wpdb->update( $t, $data, array( 'id' => 1 ) );
		BS_Database::log_event( 'telemetry', 'Yönetim panelinden canlı tesis doluluk verileri güncellendi.' );

		return rest_ensure_response(
			array(
				'ok'        => true,
				'telemetry' => BS_Database::get_telemetry(),
			)
		);
	}

	public static function admin_update_booking_status( WP_REST_Request $request ) {
		global $wpdb;
		$params     = $request->get_json_params();
		$booking_id = isset( $params['booking_id'] ) ? (int) $params['booking_id'] : 0;
		$status     = isset( $params['status'] ) ? sanitize_key( $params['status'] ) : 'confirmed';
		$allowed    = array( 'pending', 'confirmed', 'cancelled', 'completed' );
		if ( ! in_array( $status, $allowed, true ) ) {
			return new WP_Error( 'invalid_status', 'Geçersiz durum.', array( 'status' => 400 ) );
		}

		$t_bookings = BS_Database::table( 'bookings' );
		$booking    = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$t_bookings} WHERE id = %d", $booking_id ), ARRAY_A );
		if ( ! $booking ) {
			return new WP_Error( 'not_found', 'Kayıt bulunamadı.', array( 'status' => 404 ) );
		}

		$wpdb->update( $t_bookings, array( 'status' => $status ), array( 'id' => $booking_id ) );

		$status_tr = array(
			'pending'   => 'Beklemede',
			'confirmed' => 'Onaylandı',
			'cancelled' => 'İptal Edildi',
			'completed' => 'Tamamlandı',
		);
		if ( (int) $booking['user_id'] > 0 ) {
			$notif_type = 'cancelled' === $status ? 'booking_cancelled' : 'booking_confirmed';
			BS_Notifications::add(
				(int) $booking['user_id'],
				$booking_id,
				$notif_type,
				'Rezervasyon Durumu Güncellendi (' . $booking['booking_code'] . ')',
				'Yönetim tarafından ' . $booking['booking_code'] . ' numaralı rezervasyonunuzun durumu "' . $status_tr[ $status ] . '" olarak güncellendi.'
			);
		}
		BS_Database::log_event( 'admin_status', $booking['booking_code'] . ' durumu "' . $status_tr[ $status ] . '" oldu.' );

		return rest_ensure_response( array( 'ok' => true, 'status' => $status ) );
	}

	public static function admin_notify_user( WP_REST_Request $request ) {
		$params  = $request->get_json_params();
		$user_id = isset( $params['user_id'] ) ? (int) $params['user_id'] : 0;
		$title   = isset( $params['title'] ) ? sanitize_text_field( $params['title'] ) : '';
		$message = isset( $params['message'] ) ? sanitize_textarea_field( $params['message'] ) : '';

		if ( $user_id <= 0 || empty( $title ) || empty( $message ) ) {
			return new WP_Error( 'invalid', 'Kullanıcı, başlık ve mesaj alanları zorunludur.', array( 'status' => 400 ) );
		}
		BS_Notifications::add( $user_id, 0, 'admin_notice', $title, $message );
		return rest_ensure_response( array( 'ok' => true ) );
	}

	public static function admin_trigger_reminders() {
		$count = BS_Notifications::process_upcoming_reminders();
		return rest_ensure_response(
			array(
				'ok'   => true,
				'sent' => $count,
			)
		);
	}

	/**
	 * Başar AI Asistan — Canlı kulüp verileriyle akıllı sohbet yanıtları.
	 */
	public static function ai_chat( WP_REST_Request $request ) {
		$params  = $request->get_json_params();
		$message = isset( $params['message'] ) ? trim( sanitize_textarea_field( (string) $params['message'] ) ) : '';

		if ( '' === $message ) {
			return new WP_Error( 'empty_message', 'Lütfen bir soru veya mesaj yazın.', array( 'status' => 400 ) );
		}

		$norm = function_exists( 'mb_strtolower' ) ? mb_strtolower( $message, 'UTF-8' ) : strtolower( $message );
		// Türkçe karakter sadeleştirme ile esnek eşleşme
		$ascii = strtr(
			$norm,
			array(
				'ç' => 'c',
				'ğ' => 'g',
				'ı' => 'i',
				'i̇' => 'i',
				'ö' => 'o',
				'ş' => 's',
				'ü' => 'u',
			)
		);

		$telemetry = BS_Database::get_telemetry();
		$trainers  = get_posts( array( 'post_type' => 'bs_trainer', 'posts_per_page' => -1, 'post_status' => 'publish', 'orderby' => 'menu_order date', 'order' => 'ASC' ) );
		$programs  = get_posts( array( 'post_type' => 'bs_program', 'posts_per_page' => -1, 'post_status' => 'publish', 'orderby' => 'menu_order date', 'order' => 'ASC' ) );
		$halls     = get_posts( array( 'post_type' => 'bs_hall', 'posts_per_page' => -1, 'post_status' => 'publish', 'orderby' => 'menu_order date', 'order' => 'ASC' ) );
		$rooms     = get_posts( array( 'post_type' => 'bs_room', 'posts_per_page' => -1, 'post_status' => 'publish', 'orderby' => 'menu_order date', 'order' => 'ASC' ) );

		$rez_url  = home_url( '/rezervasyon/' );
		$tr_url   = home_url( '/antrenorler/' );
		$pt_url   = home_url( '/pt-ve-dersler/' );
		$stay_url = home_url( '/salon-ve-konaklama/' );
		$fac_url  = home_url( '/tesis-olanaklari/' );

		$has_any = function ( array $keywords ) use ( $ascii ) {
			foreach ( $keywords as $kw ) {
				if ( false !== strpos( $ascii, $kw ) ) {
					return true;
				}
			}
			return false;
		};

		$actions     = array();
		$suggestions = array( 'Antrenör öner', 'PT paket fiyatları', 'Konaklama + Ders (%12)', 'Canlı doluluk & kafe' );

		// 1. Selamlama
		if ( $has_any( array( 'merhaba', 'selam', 'gunaydin', 'iyi aksamlar', 'iyi gunler', 'naber', 'nasilsin', 'kimsin' ) ) && strlen( $ascii ) < 45 ) {
			$reply = "Merhaba! Ben **Başar AI Asistan**.\n\nSize hedeflediğiniz antrenmana uygun antrenörü önerebilir, PT paket fiyatlarını karşılaştırabilir, **Konaklama + Ders (%12 indirimli)** kombine tutarını anlatabilir ve kulübün anlık doluluk bilgilerini paylaşabilirim.";
			$actions = array(
				array( 'label' => 'Kombine Rezervasyon', 'url' => $rez_url . '?mode=combo_stay_pt' ),
				array( 'label' => 'Antrenörleri Gör', 'url' => $tr_url ),
			);
			return rest_ensure_response( array( 'ok' => true, 'reply' => $reply, 'actions' => $actions, 'suggestions' => $suggestions ) );
		}

		// 2. Belirli antrenör adı veya uzmanlık hedefleri
		if ( $has_any( array( 'kerem', 'elif', 'mert', 'zeynep', 'antrenor', 'hoca', 'egitmen', 'koc', 'pilates', 'postur', 'bel ', 'skolyoz', 'hipertrofi', 'kas', 'hiit', 'kilo', 'yag yak', 'beslenme', 'recovery', 'mobilite', 'esnek' ) ) && ! $has_any( array( 'paket fiyat', 'kac para', 'ucretleri' ) ) ) {
			$matched = array();
			foreach ( $trainers as $tr ) {
				$t_name = strtr( mb_strtolower( $tr->post_title, 'UTF-8' ), array( 'ç' => 'c', 'ğ' => 'g', 'ı' => 'i', 'ö' => 'o', 'ş' => 's', 'ü' => 'u' ) );
				$t_spec = strtr( mb_strtolower( (string) get_post_meta( $tr->ID, '_bs_specialty', true ), 'UTF-8' ), array( 'ç' => 'c', 'ğ' => 'g', 'ı' => 'i', 'ö' => 'o', 'ş' => 's', 'ü' => 'u' ) );
				$hit    = false;
				if ( false !== strpos( $t_name, 'kerem' ) && $has_any( array( 'kerem', 'hipertrofi', 'kas', 'kuvvet', 'atletik', 'vucut', 'agirlik' ) ) ) {
					$hit = true;
				} elseif ( false !== strpos( $t_name, 'elif' ) && $has_any( array( 'elif', 'pilates', 'reformer', 'postur', 'durus', 'bel', 'skolyoz', 'omurga' ) ) ) {
					$hit = true;
				} elseif ( false !== strpos( $t_name, 'mert' ) && $has_any( array( 'mert', 'hiit', 'kondisyon', 'fonksiyonel', 'kilo', 'yag yak', 'dayaniklilik', 'metabolik' ) ) ) {
					$hit = true;
				} elseif ( false !== strpos( $t_name, 'zeynep' ) && $has_any( array( 'zeynep', 'recovery', 'beslenme', 'diyet', 'makro', 'mobilite', 'esnek', 'toparlanma' ) ) ) {
					$hit = true;
				}
				if ( $hit ) {
					$matched[] = $tr;
				}
			}

			if ( ! empty( $matched ) ) {
				$lines = array();
				foreach ( $matched as $tr ) {
					$spec = get_post_meta( $tr->ID, '_bs_specialty', true );
					$exp  = get_post_meta( $tr->ID, '_bs_experience_years', true );
					$rate = number_format_i18n( (float) get_post_meta( $tr->ID, '_bs_session_rate', true ), 0 );
					$edu  = get_post_meta( $tr->ID, '_bs_education', true );
					$lines[] = "• **{$tr->post_title}** ({$exp} yıl deneyim) — {$spec}\n  Eğitim: {$edu} • Bireysel Seans: **₺{$rate}**";
					$actions[] = array( 'label' => $tr->post_title . ' ile Randevu', 'url' => $rez_url . '?mode=pt_individual&trainer_id=' . $tr->ID );
				}
				$reply = "Hedefinize en uygun uzman antrenörlerimiz:\n\n" . implode( "\n\n", $lines ) . "\n\nTakvim ve sertifika detayları için doğrudan profiline geçebilirsiniz.";
				if ( 1 === count( $matched ) ) {
					$actions[] = array( 'label' => 'Özgeçmiş & Takvim', 'url' => $tr_url . '#trainer-' . $matched[0]->ID );
				}
				$suggestions = array( 'PT paket fiyatları', 'Konaklama + Ders (%12)', 'Canlı doluluk durumu' );
				return rest_ensure_response( array( 'ok' => true, 'reply' => $reply, 'actions' => $actions, 'suggestions' => $suggestions ) );
			}

			// Genel antrenör listesi
			$lines = array();
			foreach ( $trainers as $tr ) {
				$spec    = get_post_meta( $tr->ID, '_bs_specialty', true );
				$exp     = get_post_meta( $tr->ID, '_bs_experience_years', true );
				$rate    = number_format_i18n( (float) get_post_meta( $tr->ID, '_bs_session_rate', true ), 0 );
				$lines[] = "• **{$tr->post_title}** — {$spec} ({$exp} yıl • ₺{$rate}/seans)";
			}
			$reply = "Başar Spor kadromuzdaki aktif uzman antrenörler:\n\n" . implode( "\n", $lines ) . "\n\nHangi branşı (ör. Pilates, Hipertrofi, HIIT, Beslenme) hedeflediğinizi söylerseniz nokta atışı eşleştirme yapabilirim.";
			$actions = array(
				array( 'label' => 'Tüm Antrenörler & Takvim', 'url' => $tr_url ),
				array( 'label' => 'Bireysel PT Randevusu', 'url' => $rez_url . '?mode=pt_individual' ),
			);
			$suggestions = array( 'Pilates için kim uygun?', 'Kas geliştirme için antrenör', 'PT paket fiyatları' );
			return rest_ensure_response( array( 'ok' => true, 'reply' => $reply, 'actions' => $actions, 'suggestions' => $suggestions ) );
		}

		// 3. Konaklama & %12 Kombine Paket
		if ( $has_any( array( 'konaklama', 'oda', 'suit', 'penthouse', 'kalma', 'kombine', '%12', 'indirim', 'kamp', 'yatili', 'gece' ) ) ) {
			$lines = array();
			foreach ( $rooms as $rm ) {
				$rate    = number_format_i18n( (float) get_post_meta( $rm->ID, '_bs_nightly_rate', true ), 0 );
				$cap     = get_post_meta( $rm->ID, '_bs_capacity', true );
				$lines[] = "• **{$rm->post_title}** — **₺{$rate} / gece** (Maks. {$cap} kişi)";
			}
			$avail_rooms = isset( $telemetry['rooms_available'] ) ? (int) $telemetry['rooms_available'] : 9;
			$reply = "Üst kat sporcu konaklama katımızda şu an **{$avail_rooms} müsait oda/süit** bulunuyor:\n\n" . implode( "\n", $lines ) . "\n\n✨ **Kombine Avantaj:** Konaklama + PT/Grup Dersini **tek seferde** seçtiğinizde toplam tutar üzerinden otomatik **%12 indirim** uygulanır.";
			$actions = array(
				array( 'label' => 'Konaklama + Ders Al (%12)', 'url' => $rez_url . '?mode=combo_stay_pt' ),
				array( 'label' => 'Süitleri İncele', 'url' => $stay_url ),
			);
			$suggestions = array( 'PT paket fiyatları', 'Recovery & sauna eklentileri', 'Canlı doluluk & otopark' );
			return rest_ensure_response( array( 'ok' => true, 'reply' => $reply, 'actions' => $actions, 'suggestions' => $suggestions ) );
		}

		// 4. PT Paketleri & Fiyatlar
		if ( $has_any( array( 'paket', 'fiyat', 'ucret', 'ders', 'seans', 'pt', 'bireysel', 'grupsal', 'grup', 'kac tl', 'ne kadar' ) ) ) {
			$lines = array();
			foreach ( $programs as $p ) {
				$mode  = get_post_meta( $p->ID, '_bs_mode', true );
				$price = number_format_i18n( (float) get_post_meta( $p->ID, '_bs_price', true ), 0 );
				$sess  = get_post_meta( $p->ID, '_bs_sessions', true );
				$tag   = ( 'grupsal' === $mode ) ? 'Grup' : 'Bireysel';
				$lines[] = "• **{$p->post_title}** [{$tag} • {$sess} Seans] — **₺{$price}**";
			}
			$reply = "Güncel PT ve Grup Ders paketlerimiz:\n\n" . implode( "\n", $lines ) . "\n\nAyrıca tekil antrenör seansları (₺1.450 – ₺1.850) ile de rezervasyon yapabilirsiniz.";
			$actions = array(
				array( 'label' => 'Tüm Program Detayları', 'url' => $pt_url ),
				array( 'label' => 'Hemen Randevu Oluştur', 'url' => $rez_url . '?mode=pt_individual' ),
			);
			$suggestions = array( 'Antrenör öner', 'Konaklama + Ders (%12)', 'Salon kiralama fiyatları' );
			return rest_ensure_response( array( 'ok' => true, 'reply' => $reply, 'actions' => $actions, 'suggestions' => $suggestions ) );
		}

		// 5. Salon Kiralama
		if ( $has_any( array( 'salon', 'kirala', 'studyo', 'arena', 'cekim', 'ozel alan', 'box' ) ) ) {
			$lines = array();
			foreach ( $halls as $h ) {
				$rate    = number_format_i18n( (float) get_post_meta( $h->ID, '_bs_hourly_rate', true ), 0 );
				$area    = get_post_meta( $h->ID, '_bs_area', true );
				$cap     = get_post_meta( $h->ID, '_bs_capacity', true );
				$lines[] = "• **{$h->post_title}** ({$area} m² • {$cap} kişi) — **₺{$rate} / saat**";
			}
			$reply = "Saatlik kiralanabilir özel salonlarımız:\n\n" . implode( "\n", $lines ) . "\n\nÇekim, takım kampı veya izole antrenman için online saatinizi anında ayırtabilirsiniz.";
			$actions = array(
				array( 'label' => 'Salon Kirala', 'url' => $rez_url . '?mode=hall_rental' ),
				array( 'label' => 'Salon Detayları', 'url' => $stay_url ),
			);
			$suggestions = array( 'Canlı doluluk & otopark', 'Antrenör öner', 'Konaklama + Ders (%12)' );
			return rest_ensure_response( array( 'ok' => true, 'reply' => $reply, 'actions' => $actions, 'suggestions' => $suggestions ) );
		}

		// 6. Canlı Doluluk, Fit Kafe, Otopark, Duş, Recovery
		if ( $has_any( array( 'doluluk', 'canli', 'musait', 'kalabalik', 'kafe', 'cafe', 'kahve', 'shake', 'protein', 'yemek', 'menu', 'otopark', 'park', 'vale', 'dus', 'soyunma', 'sauna', 'buz', 'olanak', 'tesis' ) ) ) {
			$occ   = isset( $telemetry['gym_occupancy_pct'] ) ? (int) $telemetry['gym_occupancy_pct'] : 46;
			$cafe  = isset( $telemetry['cafe_free_tables'] ) ? (int) $telemetry['cafe_free_tables'] : 9;
			$park  = isset( $telemetry['parking_free_spots'] ) ? (int) $telemetry['parking_free_spots'] : 27;
			$rooms_free = isset( $telemetry['rooms_available'] ) ? (int) $telemetry['rooms_available'] : 9;

			$menu_str = '';
			if ( function_exists( 'bs_get_cafe_menu' ) ) {
				$menu_items = array_slice( bs_get_cafe_menu(), 0, 4 );
				$m_lines    = array();
				foreach ( $menu_items as $m ) {
					$m_lines[] = "• {$m['name']} ({$m['kcal']}) — **₺{$m['price']}**";
				}
				$menu_str = "\n\n🍽️ **Fit Kafe Öne Çıkanlar:**\n" . implode( "\n", $m_lines );
			}

			$reply = "Anlık tesis telemetri verilerimiz:\n• Salon Doluluğu: **%{$occ}**\n• Fit Kafe Boş Masa: **{$cafe} masa**\n• Kapalı Otopark Boş Yer: **{$park} araçlık**\n• Müsait Konaklama Odası: **{$rooms_free} süit**\n\nAyrıca akıllı soyunma dolapları, yağmur duşları, ozon hijyeni ve Recovery Sauna / Buz Banyosu (+₺600) hizmetleri aktiftir." . $menu_str;
			$actions = array(
				array( 'label' => 'Tesis Olanakları & Kafe', 'url' => $fac_url ),
				array( 'label' => 'Rezervasyon Yap', 'url' => $rez_url ),
			);
			$suggestions = array( 'Antrenör öner', 'Konaklama + Ders (%12)', 'PT paket fiyatları' );
			return rest_ensure_response( array( 'ok' => true, 'reply' => $reply, 'actions' => $actions, 'suggestions' => $suggestions ) );
		}

		// 7. Rezervasyon / Üyelik / Erişilebilirlik / Nasıl yapılır
		if ( $has_any( array( 'rezervasyon', 'randevu', 'nasil', 'kayit', 'uye', 'giris', 'hesabim', 'erisebilirlik', 'nes', 'tenis', 'oyun' ) ) ) {
			$reply = "Online randevu oluşturmak çok kolay:\n1. **Rezervasyon** sayfasında mod seçin (Kombine, Bireysel PT, Grupsal, Salon veya Sadece Konaklama).\n2. Antrenör, tarih ve canlı saat dilimini işaretleyin (altın çerçeveli saatler başka bir üyenin o an incelediği slotlardır).\n3. Dilerseniz Organik Kahvaltı, Recovery Spa veya VIP Vale ekleyin.\n\nAyrıca sağ alttaki **Erişilebilirlik (Alt+E)** butonundan yazı boyutu, kontrast, disleksi fontu ve koyu/aydınlık temayı anında değiştirebilirsiniz.";
			$actions = array(
				array( 'label' => 'Rezervasyon Sihirbazı', 'url' => $rez_url ),
				array( 'label' => 'Hesabım / Üyelik', 'url' => is_user_logged_in() ? home_url( '/hesabim/' ) : home_url( '/uyelik-giris/' ) ),
			);
			return rest_ensure_response( array( 'ok' => true, 'reply' => $reply, 'actions' => $actions, 'suggestions' => $suggestions ) );
		}

		// 8. Teşekkür / Kapanış
		if ( $has_any( array( 'tesekkur', 'sagol', 'eyvallah', 'super', 'harika', 'tamam' ) ) ) {
			$reply = "Rica ederim! Başka bir sorunuz olursa buradayım. Dilerseniz hemen rezervasyon sihirbazına geçip yerinizi ayırtabilirsiniz.";
			$actions = array(
				array( 'label' => 'Rezervasyon Yap', 'url' => $rez_url ),
			);
			return rest_ensure_response( array( 'ok' => true, 'reply' => $reply, 'actions' => $actions, 'suggestions' => $suggestions ) );
		}

		// 9. Genel Akıllı Yönlendirme (Fallback)
		$occ   = isset( $telemetry['gym_occupancy_pct'] ) ? (int) $telemetry['gym_occupancy_pct'] : 46;
		$reply = "\"{$message}\" hakkında size en doğru yönlendirmeyi yapabilmem için kulübümüzün canlı verilerini paylaşayım:\n\n• **4 Uzman Antrenör** (₺1.450 – ₺1.850 / seans)\n• **6 PT & Grup Programı** ve **3 Özel Salon**\n• **3 Recovery Konaklama Süiti** (Kombine alımda **%12 indirim**)\n• Şu anki salon doluluğu: **%{$occ}**\n\nAşağıdaki hazır konulardan birini seçebilir veya doğrudan sormak istediğiniz alanı yazabilirsiniz.";
		$actions = array(
			array( 'label' => 'Tek Seferde Kombine Al', 'url' => $rez_url . '?mode=combo_stay_pt' ),
			array( 'label' => 'Antrenörleri İncele', 'url' => $tr_url ),
		);

		return rest_ensure_response(
			array(
				'ok'          => true,
				'reply'       => $reply,
				'actions'     => $actions,
				'suggestions' => $suggestions,
			)
		);
	}
}
