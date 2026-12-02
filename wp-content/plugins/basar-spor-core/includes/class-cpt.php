<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Özel İçerik Türleri (CPT) ve Taksonomiler:
 * Antrenörler, PT Paketleri & Dersler, Salonlar, Konaklama Odaları, Tesis Olanakları
 */
class BS_CPT {

	public static function register() {
		// 1. Antrenörler (PT & Uzman Kadro)
		register_post_type(
			'bs_trainer',
			array(
				'labels'       => array(
					'name'          => 'Antrenörler',
					'singular_name' => 'Antrenör',
					'add_new_item'  => 'Yeni Antrenör Ekle',
					'edit_item'     => 'Antrenörü Düzenle',
				),
				'public'       => true,
				'has_archive'  => true,
				'menu_icon'    => 'dashicons-groups',
				'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
				'show_in_rest' => true,
				'rewrite'      => array( 'slug' => 'antrenor' ),
			)
		);

		// 2. PT Paketleri & Dersler (Bireysel / Grupsal)
		register_post_type(
			'bs_program',
			array(
				'labels'       => array(
					'name'          => 'PT Paketleri & Dersler',
					'singular_name' => 'PT Paketi / Ders',
					'add_new_item'  => 'Yeni Program veya PT Paketi Ekle',
					'edit_item'     => 'Programı Düzenle',
				),
				'public'       => true,
				'has_archive'  => true,
				'menu_icon'    => 'dashicons-awards',
				'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
				'show_in_rest' => true,
				'rewrite'      => array( 'slug' => 'program' ),
			)
		);

		register_taxonomy(
			'bs_program_type',
			'bs_program',
			array(
				'labels'       => array(
					'name'          => 'Antrenman Türleri',
					'singular_name' => 'Antrenman Türü',
				),
				'public'       => true,
				'hierarchical' => true,
				'show_in_rest' => true,
				'rewrite'      => array( 'slug' => 'antrenman-turu' ),
			)
		);

		// 3. Salonlar & Kiralama
		register_post_type(
			'bs_hall',
			array(
				'labels'       => array(
					'name'          => 'Salonlar',
					'singular_name' => 'Salon',
					'add_new_item'  => 'Yeni Salon Ekle',
					'edit_item'     => 'Salonu Düzenle',
				),
				'public'       => true,
				'has_archive'  => true,
				'menu_icon'    => 'dashicons-building',
				'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
				'show_in_rest' => true,
				'rewrite'      => array( 'slug' => 'salon' ),
			)
		);

		// 4. Konaklama Katı Odaları & Süitler
		register_post_type(
			'bs_room',
			array(
				'labels'       => array(
					'name'          => 'Konaklama Odaları',
					'singular_name' => 'Konaklama Odası',
					'add_new_item'  => 'Yeni Oda / Süit Ekle',
					'edit_item'     => 'Odayı Düzenle',
				),
				'public'       => true,
				'has_archive'  => true,
				'menu_icon'    => 'dashicons-admin-home',
				'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
				'show_in_rest' => true,
				'rewrite'      => array( 'slug' => 'konaklama-odasi' ),
			)
		);

		// 5. Tesis Olanakları & Kafe
		register_post_type(
			'bs_facility',
			array(
				'labels'       => array(
					'name'          => 'Tesis Olanakları',
					'singular_name' => 'Tesis Olanağı',
					'add_new_item'  => 'Yeni Tesis Olanağı Ekle',
					'edit_item'     => 'Olanağı Düzenle',
				),
				'public'       => true,
				'has_archive'  => false,
				'menu_icon'    => 'dashicons-coffee',
				'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
				'show_in_rest' => true,
			)
		);

		// Admin Meta Box Kayıtları
		add_action( 'add_meta_boxes', array( __CLASS__, 'add_meta_boxes' ) );
		add_action( 'save_post', array( __CLASS__, 'save_meta_boxes' ) );
	}

	public static function add_meta_boxes() {
		add_meta_box( 'bs_trainer_meta', 'Antrenör Uzmanlık, Sertifika ve Takvim Bilgileri', array( __CLASS__, 'render_trainer_meta' ), 'bs_trainer', 'normal', 'high' );
		add_meta_box( 'bs_program_meta', 'PT Paketi / Ders Ücret, Kapsam ve Gün Ayarları', array( __CLASS__, 'render_program_meta' ), 'bs_program', 'normal', 'high' );
		add_meta_box( 'bs_hall_meta', 'Salon Özellikleri ve Kiralama Ayarları', array( __CLASS__, 'render_hall_meta' ), 'bs_hall', 'normal', 'high' );
		add_meta_box( 'bs_room_meta', 'Konaklama Katı Oda ve Recovery Özellikleri', array( __CLASS__, 'render_room_meta' ), 'bs_room', 'normal', 'high' );
	}

	public static function render_trainer_meta( $post ) {
		wp_nonce_field( 'bs_meta_save', 'bs_meta_nonce' );
		$specialty  = get_post_meta( $post->ID, '_bs_specialty', true );
		$experience = get_post_meta( $post->ID, '_bs_experience_years', true );
		$education  = get_post_meta( $post->ID, '_bs_education', true );
		$rate       = get_post_meta( $post->ID, '_bs_session_rate', true );
		$certs      = get_post_meta( $post->ID, '_bs_certifications', true );
		$schedule   = get_post_meta( $post->ID, '_bs_weekly_schedule', true );
		?>
		<div class="bs-meta-grid">
			<p><label><strong>Uzmanlık Alanı:</strong></label><br><input type="text" name="_bs_specialty" value="<?php echo esc_attr( $specialty ); ?>" class="widefat"></p>
			<p><label><strong>Deneyim (Yıl):</strong></label><br><input type="number" name="_bs_experience_years" value="<?php echo esc_attr( $experience ); ?>" class="small-text"></p>
			<p><label><strong>Eğitim / Özgeçmiş Özeti:</strong></label><br><input type="text" name="_bs_education" value="<?php echo esc_attr( $education ); ?>" class="widefat"></p>
			<p><label><strong>Tekil Seans Ücreti (₺):</strong></label><br><input type="number" name="_bs_session_rate" value="<?php echo esc_attr( $rate ); ?>" class="regular-text"></p>
			<p><label><strong>Sertifika ve Belgeler (JSON):</strong></label><br><textarea name="_bs_certifications" rows="4" class="widefat"><?php echo esc_textarea( $certs ); ?></textarea></p>
			<p><label><strong>Online Haftalık Takvim (JSON):</strong></label><br><textarea name="_bs_weekly_schedule" rows="4" class="widefat"><?php echo esc_textarea( $schedule ); ?></textarea></p>
		</div>
		<?php
	}

	public static function render_program_meta( $post ) {
		wp_nonce_field( 'bs_meta_save', 'bs_meta_nonce' );
		$mode       = get_post_meta( $post->ID, '_bs_mode', true ); // bireysel | grupsal
		$price      = get_post_meta( $post->ID, '_bs_price', true );
		$sessions   = get_post_meta( $post->ID, '_bs_sessions', true );
		$duration   = get_post_meta( $post->ID, '_bs_duration', true );
		$days       = get_post_meta( $post->ID, '_bs_days', true );
		$time_slots = get_post_meta( $post->ID, '_bs_time_slots', true );
		$level      = get_post_meta( $post->ID, '_bs_level', true );
		$capacity   = get_post_meta( $post->ID, '_bs_capacity', true );
		$scope      = get_post_meta( $post->ID, '_bs_scope_items', true );
		?>
		<div class="bs-meta-grid">
			<p><label><strong>Antrenman Türü:</strong></label><br>
				<select name="_bs_mode">
					<option value="bireysel" <?php selected( $mode, 'bireysel' ); ?>>Bireysel Antrenman (PT)</option>
					<option value="grupsal" <?php selected( $mode, 'grupsal' ); ?>>Grupsal Antrenman</option>
				</select>
			</p>
			<p><label><strong>Paket / Seans Ücreti (₺):</strong></label><br><input type="number" name="_bs_price" value="<?php echo esc_attr( $price ); ?>" class="regular-text"></p>
			<p><label><strong>Seans Sayısı:</strong></label><br><input type="number" name="_bs_sessions" value="<?php echo esc_attr( $sessions ); ?>" class="small-text"></p>
			<p><label><strong>Süre (Dk):</strong></label><br><input type="text" name="_bs_duration" value="<?php echo esc_attr( $duration ); ?>" class="regular-text"></p>
			<p><label><strong>Eğitim Günleri:</strong></label><br><input type="text" name="_bs_days" value="<?php echo esc_attr( $days ); ?>" class="widefat"></p>
			<p><label><strong>Saat Dilimleri (Virgülle):</strong></label><br><input type="text" name="_bs_time_slots" value="<?php echo esc_attr( $time_slots ); ?>" class="widefat"></p>
			<p><label><strong>Seviye & Yoğunluk:</strong></label><br><input type="text" name="_bs_level" value="<?php echo esc_attr( $level ); ?>" class="regular-text"></p>
			<p><label><strong>Maksimum Kontenjan:</strong></label><br><input type="number" name="_bs_capacity" value="<?php echo esc_attr( $capacity ); ?>" class="small-text"></p>
			<p><label><strong>Eğitim Kapsamı Maddeleri (Her satır bir madde):</strong></label><br><textarea name="_bs_scope_items" rows="4" class="widefat"><?php echo esc_textarea( $scope ); ?></textarea></p>
		</div>
		<?php
	}

	public static function render_hall_meta( $post ) {
		wp_nonce_field( 'bs_meta_save', 'bs_meta_nonce' );
		$area     = get_post_meta( $post->ID, '_bs_area', true );
		$capacity = get_post_meta( $post->ID, '_bs_capacity', true );
		$rate     = get_post_meta( $post->ID, '_bs_hourly_rate', true );
		$equip    = get_post_meta( $post->ID, '_bs_equipment', true );
		?>
		<div class="bs-meta-grid">
			<p><label><strong>Alan (m²):</strong></label><br><input type="text" name="_bs_area" value="<?php echo esc_attr( $area ); ?>" class="regular-text"></p>
			<p><label><strong>Kapasite (Kişi):</strong></label><br><input type="number" name="_bs_capacity" value="<?php echo esc_attr( $capacity ); ?>" class="small-text"></p>
			<p><label><strong>Saatlik Kiralama Ücreti (₺):</strong></label><br><input type="number" name="_bs_hourly_rate" value="<?php echo esc_attr( $rate ); ?>" class="regular-text"></p>
			<p><label><strong>Ekipman & Donanım Listesi:</strong></label><br><textarea name="_bs_equipment" rows="3" class="widefat"><?php echo esc_textarea( $equip ); ?></textarea></p>
		</div>
		<?php
	}

	public static function render_room_meta( $post ) {
		wp_nonce_field( 'bs_meta_save', 'bs_meta_nonce' );
		$floor    = get_post_meta( $post->ID, '_bs_floor', true );
		$capacity = get_post_meta( $post->ID, '_bs_capacity', true );
		$rate     = get_post_meta( $post->ID, '_bs_nightly_rate', true );
		$features = get_post_meta( $post->ID, '_bs_recovery_features', true );
		?>
		<div class="bs-meta-grid">
			<p><label><strong>Kat Bilgisi:</strong></label><br><input type="text" name="_bs_floor" value="<?php echo esc_attr( $floor ); ?>" class="regular-text"></p>
			<p><label><strong>Maksimum Kişi:</strong></label><br><input type="number" name="_bs_capacity" value="<?php echo esc_attr( $capacity ); ?>" class="small-text"></p>
			<p><label><strong>Gecelik Ücret (₺):</strong></label><br><input type="number" name="_bs_nightly_rate" value="<?php echo esc_attr( $rate ); ?>" class="regular-text"></p>
			<p><label><strong>Recovery & Oda Özellikleri (Her satır bir madde):</strong></label><br><textarea name="_bs_recovery_features" rows="4" class="widefat"><?php echo esc_textarea( $features ); ?></textarea></p>
		</div>
		<?php
	}

	public static function save_meta_boxes( $post_id ) {
		if ( ! isset( $_POST['bs_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['bs_meta_nonce'] ) ), 'bs_meta_save' ) ) {
			return;
		}
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		$fields = array(
			'_bs_specialty', '_bs_experience_years', '_bs_education', '_bs_session_rate', '_bs_certifications', '_bs_weekly_schedule',
			'_bs_mode', '_bs_price', '_bs_sessions', '_bs_duration', '_bs_days', '_bs_time_slots', '_bs_level', '_bs_capacity', '_bs_scope_items',
			'_bs_area', '_bs_hourly_rate', '_bs_equipment',
			'_bs_floor', '_bs_nightly_rate', '_bs_recovery_features',
		);

		foreach ( $fields as $key ) {
			if ( isset( $_POST[ $key ] ) ) {
				$raw = wp_unslash( $_POST[ $key ] );
				if ( in_array( $key, array( '_bs_certifications', '_bs_weekly_schedule', '_bs_scope_items', '_bs_equipment', '_bs_recovery_features' ), true ) ) {
					update_post_meta( $post_id, $key, wp_slash( sanitize_textarea_field( $raw ) ) );
				} else {
					update_post_meta( $post_id, $key, sanitize_text_field( $raw ) );
				}
			}
		}
	}
}
