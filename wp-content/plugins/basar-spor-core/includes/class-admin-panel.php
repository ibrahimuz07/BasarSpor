<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * WordPress Admin Paneli: Koyu Lüks Neumorphic Tema, Animasyonlar ve Başar Spor Yönetim Merkezi
 */
class BS_Admin_Panel {

	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'register_menus' ) );
		add_action( 'admin_init', array( __CLASS__, 'guard_non_admin_wp_admin' ), 1 );
		add_action( 'admin_page_access_denied', array( __CLASS__, 'redirect_to_admin_login' ), 1 );
		add_filter( 'login_message', array( __CLASS__, 'admin_switch_login_message' ) );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'enqueue_admin_assets' ) );
		add_action( 'login_enqueue_scripts', array( __CLASS__, 'enqueue_login_assets' ) );
		add_action( 'admin_head', array( __CLASS__, 'print_early_theme_script' ) );
		add_action( 'login_head', array( __CLASS__, 'print_early_theme_script' ) );
		add_action( 'admin_bar_menu', array( __CLASS__, 'customize_admin_bar' ), 999 );
		add_filter( 'admin_footer_text', array( __CLASS__, 'custom_footer_text' ) );
	}

	public static function guard_non_admin_wp_admin() {
		if ( is_admin() && ! wp_doing_ajax() && is_user_logged_in() && ! current_user_can( 'edit_posts' ) ) {
			self::redirect_to_admin_login();
		}
	}

	public static function redirect_to_admin_login() {
		$target = admin_url( 'admin.php?page=basar-spor-dashboard' );
		$login  = add_query_arg( 'bs_admin_switch', '1', wp_login_url( $target, true ) );
		wp_safe_redirect( $login );
		exit;
	}

	public static function admin_switch_login_message( $message ) {
		if ( isset( $_GET['bs_admin_switch'] ) ) {
			$message .= '<p class="message">Yönetim paneline erişmek için yönetici hesabıyla (<strong>basar_admin</strong>) oturum açın.</p>';
		}
		return $message;
	}

	public static function register_menus() {
		add_menu_page(
			'Başar Spor Yönetim',
			'Başar Spor',
			'manage_options',
			'basar-spor-dashboard',
			array( __CLASS__, 'render_dashboard_page' ),
			'dashicons-superhero-alt',
			2
		);

		add_submenu_page(
			'basar-spor-dashboard',
			'Genel Bakış & Canlı Telemetri',
			'Canlı Genel Bakış',
			'manage_options',
			'basar-spor-dashboard',
			array( __CLASS__, 'render_dashboard_page' )
		);

		add_submenu_page(
			'basar-spor-dashboard',
			'Rezervasyonlar & Kombine Paketler',
			'Rezervasyonlar',
			'manage_options',
			'basar-spor-bookings',
			array( __CLASS__, 'render_bookings_page' )
		);

		add_submenu_page(
			'basar-spor-dashboard',
			'Bildirim & Hatırlatma Merkezi',
			'Bildirim Merkezi',
			'manage_options',
			'basar-spor-notifications',
			array( __CLASS__, 'render_notifications_page' )
		);

		add_submenu_page(
			'basar-spor-dashboard',
			'Git/Envato & Tesis Ayarları',
			'Tesis & Teslim Ayarları',
			'manage_options',
			'basar-spor-settings',
			array( __CLASS__, 'render_settings_page' )
		);
	}

	public static function enqueue_admin_assets() {
		$css_ver = (string) @filemtime( BS_CORE_PATH . 'assets/css/admin-luxury.css' );
		$js_ver  = (string) @filemtime( BS_CORE_PATH . 'assets/js/admin-luxury.js' );
		wp_enqueue_style( 'bs-admin-luxury', BS_CORE_URL . 'assets/css/admin-luxury.css', array(), $css_ver );
		wp_enqueue_script( 'bs-admin-luxury', BS_CORE_URL . 'assets/js/admin-luxury.js', array(), $js_ver, true );
		wp_localize_script(
			'bs-admin-luxury',
			'bsAdminConfig',
			array(
				'restUrl' => esc_url_raw( rest_url( 'basarspor/v1' ) ),
				'nonce'   => wp_create_nonce( 'wp_rest' ),
			)
		);
	}

	public static function enqueue_login_assets() {
		$css_ver = (string) @filemtime( BS_CORE_PATH . 'assets/css/admin-luxury.css' );
		wp_enqueue_style( 'bs-login-luxury', BS_CORE_URL . 'assets/css/admin-luxury.css', array(), $css_ver );
	}

	public static function customize_admin_bar( $wp_admin_bar ) {
		$wp_admin_bar->add_node(
			array(
				'id'    => 'basar-spor-live',
				'title' => '<span class="bs-admin-bar-dot"></span> Başar Spor Canlı Panel',
				'href'  => admin_url( 'admin.php?page=basar-spor-dashboard' ),
			)
		);
	}

	public static function print_early_theme_script() {
		echo '<script>try{if(localStorage.getItem("basarSporTheme")==="light"){document.documentElement.classList.add("bs-theme-light");}}catch(e){}</script>';
	}

	public static function custom_footer_text() {
		return '<span style="color:var(--bs-gold);font-weight:700;">Başar Spor</span> — Koyu &amp; Aydınlık Lüks Neumorphic Yönetim Altyapısı';
	}

	private static function render_admin_header( $title, $subtitle ) {
		?>
		<div class="bs-admin-wrap bs-neu-fade-in">
			<header class="bs-admin-hero bs-neu-card">
				<div class="bs-admin-brand">
					<svg width="42" height="42" viewBox="0 0 64 64" fill="none" aria-hidden="true">
						<rect x="2" y="2" width="60" height="60" rx="16" style="fill:var(--bs-inset);stroke:var(--bs-gold);" stroke-width="1.6"/>
						<path d="M20 44V20H33C38.5 20 42 23 42 27.5C42 30.8 39.8 33.2 36.5 34C40.5 34.8 43 37.5 43 41.2C43 46 39.2 49 33.5 49H20V44Z" style="stroke:var(--bs-gold);" stroke-width="2.2" stroke-linejoin="round"/>
						<path d="M16 32H48" style="stroke:var(--bs-gold);" stroke-opacity="0.4" stroke-width="1.4" stroke-linecap="round"/>
					</svg>
					<div>
						<span class="bs-admin-kicker">BAŞAR SPOR KULÜBÜ • KOYU LÜKS YÖNETİM</span>
						<h1><?php echo esc_html( $title ); ?></h1>
						<p><?php echo esc_html( $subtitle ); ?></p>
					</div>
				</div>
				<div class="bs-admin-hero-actions">
					<button type="button" id="bs-admin-theme-toggle" class="bs-neu-btn">Aydınlık / Koyu Lüks</button>
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" class="bs-neu-btn bs-neu-btn-gold">Siteyi Canlı Görüntüle</a>
					<a href="<?php echo esc_url( admin_url( 'admin.php?page=basar-spor-bookings' ) ); ?>" class="bs-neu-btn">Rezervasyonlar</a>
				</div>
			</header>
		<?php
	}

	public static function render_dashboard_page() {
		global $wpdb;
		$telemetry  = BS_Database::get_telemetry();
		$t_bookings = BS_Database::table( 'bookings' );
		$t_notifs   = BS_Database::table( 'notifications' );

		$total_bookings = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$t_bookings}" );
		$combo_count    = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$t_bookings} WHERE booking_type = 'combo_stay_pt' AND status != 'cancelled'" );
		$revenue        = (float) $wpdb->get_var( "SELECT COALESCE(SUM(total_price), 0) FROM {$t_bookings} WHERE status IN ('confirmed','completed')" );
		$unread_notifs  = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$t_notifs} WHERE is_read = 0" );
		$recent         = $wpdb->get_results( "SELECT * FROM {$t_bookings} ORDER BY id DESC LIMIT 6", ARRAY_A );

		self::render_admin_header(
			'Canlı Genel Bakış & Telemetri Merkezi',
			'Gerçek zamanlı salon doluluğu, otopark, kafe masaları, konaklama katı ve işbirlikçi üye hareketlerini anında yönetin.'
		);
		?>
			<section class="bs-admin-stats-grid">
				<div class="bs-neu-card bs-stat-card">
					<span class="bs-stat-label">Toplam Rezervasyon</span>
					<strong class="bs-stat-value"><?php echo esc_html( $total_bookings ); ?></strong>
					<span class="bs-stat-sub">Aktif ve geçmiş tüm işlemler</span>
				</div>
				<div class="bs-neu-card bs-stat-card">
					<span class="bs-stat-label">Kombine (Konaklama + Ders)</span>
					<strong class="bs-stat-value bs-gold"><?php echo esc_html( $combo_count ); ?></strong>
					<span class="bs-stat-sub">Tek seferde paket rezervasyonu</span>
				</div>
				<div class="bs-neu-card bs-stat-card">
					<span class="bs-stat-label">Onaylı Ciro</span>
					<strong class="bs-stat-value bs-emerald">₺<?php echo esc_html( number_format_i18n( $revenue, 0 ) ); ?></strong>
					<span class="bs-stat-sub">PT, salon, konaklama & kafe</span>
				</div>
				<div class="bs-neu-card bs-stat-card">
					<span class="bs-stat-label">Canlı Aktif İzleyici</span>
					<strong class="bs-stat-value" id="bs-admin-live-viewers">1</strong>
					<span class="bs-stat-sub">Okunmamış bildirim: <?php echo esc_html( $unread_notifs ); ?></span>
				</div>
			</section>

			<div class="bs-admin-two-col">
				<section class="bs-neu-card bs-admin-panel-box">
					<div class="bs-box-head">
						<h2>Gerçek Zamanlı Tesis Telemetri Kontrolü</h2>
						<span class="bs-live-pill"><span class="bs-pulse-dot"></span> Canlı Senkron</span>
					</div>
					<form id="bs-telemetry-form" class="bs-admin-form">
						<div class="bs-form-row">
							<label>Ana Salon Doluluk Oranı (%): <strong id="lbl-occ"><?php echo esc_html( $telemetry['gym_occupancy_pct'] ); ?>%</strong></label>
							<input type="range" min="0" max="100" name="gym_occupancy_pct" value="<?php echo esc_attr( $telemetry['gym_occupancy_pct'] ); ?>" oninput="document.getElementById('lbl-occ').textContent=this.value+'%'">
						</div>
						<div class="bs-form-grid-2">
							<div class="bs-form-row">
								<label>Salondaki Aktif Üye</label>
								<input type="number" class="bs-neu-input" name="gym_active_members" value="<?php echo esc_attr( $telemetry['gym_active_members'] ); ?>">
							</div>
							<div class="bs-form-row">
								<label>Fit Kafe Boş Masa (Toplam 14)</label>
								<input type="number" class="bs-neu-input" name="cafe_free_tables" value="<?php echo esc_attr( $telemetry['cafe_free_tables'] ); ?>">
							</div>
							<div class="bs-form-row">
								<label>Kapalı Otopark Boş Alan (Toplam 45)</label>
								<input type="number" class="bs-neu-input" name="parking_free_spots" value="<?php echo esc_attr( $telemetry['parking_free_spots'] ); ?>">
							</div>
							<div class="bs-form-row">
								<label>Konaklama Katı Müsait Süit</label>
								<input type="number" class="bs-neu-input" name="rooms_available" value="<?php echo esc_attr( $telemetry['rooms_available'] ); ?>">
							</div>
							<div class="bs-form-row">
								<label>Salondaki Aktif Eğitmen</label>
								<input type="number" class="bs-neu-input" name="active_trainers" value="<?php echo esc_attr( $telemetry['active_trainers'] ); ?>">
							</div>
						</div>
						<button type="submit" class="bs-neu-btn bs-neu-btn-gold">Canlı Telemetriyi Sitede Güncelle</button>
						<span id="bs-telemetry-msg" class="bs-inline-msg"></span>
					</form>
				</section>

				<section class="bs-neu-card bs-admin-panel-box">
					<div class="bs-box-head">
						<h2>Gerçek Zamanlı İşbirlikçi Hareket Akışı</h2>
						<span class="bs-muted-tag">3 sn otomatik yenileme</span>
					</div>
					<ul id="bs-admin-live-events" class="bs-event-feed">
						<li>Canlı veri bekleniyor...</li>
					</ul>
				</section>
			</div>

			<section class="bs-neu-card bs-admin-panel-box" style="margin-top:24px;">
				<div class="bs-box-head">
					<h2>Son Rezervasyonlar</h2>
					<a href="<?php echo esc_url( admin_url( 'admin.php?page=basar-spor-bookings' ) ); ?>" class="bs-neu-btn">Tümünü Yönet</a>
				</div>
				<div class="bs-table-scroll">
					<table class="bs-neu-table">
						<thead>
							<tr>
								<th>Kod</th>
								<th>Üye / Misafir</th>
								<th>Tür</th>
								<th>Tarih / Konaklama</th>
								<th>Tutar</th>
								<th>Durum</th>
							</tr>
						</thead>
						<tbody>
							<?php if ( empty( $recent ) ) : ?>
								<tr><td colspan="6">Henüz rezervasyon yok.</td></tr>
							<?php else : ?>
								<?php foreach ( $recent as $row ) : ?>
									<tr>
										<td><code><?php echo esc_html( $row['booking_code'] ); ?></code></td>
										<td><?php echo esc_html( $row['guest_name'] ); ?><br><small><?php echo esc_html( $row['guest_email'] ); ?></small></td>
										<td><?php echo esc_html( self::human_booking_type( $row['booking_type'] ) ); ?></td>
										<td>
											<?php
											if ( ! empty( $row['check_in_date'] ) ) {
												echo esc_html( $row['check_in_date'] . ' → ' . $row['check_out_date'] );
											}
											if ( ! empty( $row['booking_date'] ) ) {
												echo '<div>' . esc_html( $row['booking_date'] . ' ' . $row['booking_time'] ) . '</div>';
											}
											?>
										</td>
										<td><strong>₺<?php echo esc_html( number_format_i18n( $row['total_price'], 0 ) ); ?></strong></td>
										<td><span class="bs-badge bs-badge-<?php echo esc_attr( $row['status'] ); ?>"><?php echo esc_html( self::human_status( $row['status'] ) ); ?></span></td>
									</tr>
								<?php endforeach; ?>
							<?php endif; ?>
						</tbody>
					</table>
				</div>
			</section>
		</div>
		<?php
	}

	public static function render_bookings_page() {
		global $wpdb;
		$t_bookings = BS_Database::table( 'bookings' );
		$filter     = isset( $_GET['btype'] ) ? sanitize_key( wp_unslash( $_GET['btype'] ) ) : '';
		$where      = $filter ? $wpdb->prepare( 'WHERE booking_type = %s', $filter ) : '';
		$rows       = $wpdb->get_results( "SELECT * FROM {$t_bookings} {$where} ORDER BY id DESC LIMIT 100", ARRAY_A );

		self::render_admin_header(
			'Rezervasyonlar & Kombine Paket Yönetimi',
			'Tek seferde alınan Konaklama + Ders paketleri, PT randevuları, salon kiralama ve kafe kayıtlarını onaylayın veya iptal edin.'
		);
		?>
			<div class="bs-filter-pills">
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=basar-spor-bookings' ) ); ?>" class="bs-neu-btn <?php echo '' === $filter ? 'bs-neu-btn-gold' : ''; ?>">Tümü</a>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=basar-spor-bookings&btype=combo_stay_pt' ) ); ?>" class="bs-neu-btn <?php echo 'combo_stay_pt' === $filter ? 'bs-neu-btn-gold' : ''; ?>">Konaklama + Ders Kombine</a>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=basar-spor-bookings&btype=pt_individual' ) ); ?>" class="bs-neu-btn <?php echo 'pt_individual' === $filter ? 'bs-neu-btn-gold' : ''; ?>">Bireysel PT</a>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=basar-spor-bookings&btype=pt_group' ) ); ?>" class="bs-neu-btn <?php echo 'pt_group' === $filter ? 'bs-neu-btn-gold' : ''; ?>">Grupsal Ders</a>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=basar-spor-bookings&btype=hall_rental' ) ); ?>" class="bs-neu-btn <?php echo 'hall_rental' === $filter ? 'bs-neu-btn-gold' : ''; ?>">Salon Kiralama</a>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=basar-spor-bookings&btype=stay_only' ) ); ?>" class="bs-neu-btn <?php echo 'stay_only' === $filter ? 'bs-neu-btn-gold' : ''; ?>">Konaklama Katı</a>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=basar-spor-bookings&btype=cafe_table' ) ); ?>" class="bs-neu-btn <?php echo 'cafe_table' === $filter ? 'bs-neu-btn-gold' : ''; ?>">Fit Kafe</a>
			</div>

			<section class="bs-neu-card bs-admin-panel-box">
				<div class="bs-table-scroll">
					<table class="bs-neu-table">
						<thead>
							<tr>
								<th>Kod</th>
								<th>Üye</th>
								<th>Paket / Detay</th>
								<th>Tarih / Saat</th>
								<th>Ek Seçenekler</th>
								<th>Tutar</th>
								<th>Durum</th>
								<th>İşlemler</th>
							</tr>
						</thead>
						<tbody>
							<?php if ( empty( $rows ) ) : ?>
								<tr><td colspan="8">Bu filtreye ait kayıt bulunamadı.</td></tr>
							<?php else : ?>
								<?php foreach ( $rows as $r ) : ?>
									<?php
									$addons     = json_decode( (string) $r['addons_json'], true );
									$addon_list = array();
									if ( is_array( $addons ) ) {
										foreach ( $addons as $ad ) {
											if ( isset( $ad['label'] ) ) {
												$addon_list[] = $ad['label'];
											}
										}
									}
									?>
									<tr data-booking-row="<?php echo esc_attr( $r['id'] ); ?>">
										<td><code><?php echo esc_html( $r['booking_code'] ); ?></code></td>
										<td><strong><?php echo esc_html( $r['guest_name'] ); ?></strong><br><small><?php echo esc_html( $r['guest_email'] ); ?></small></td>
										<td>
											<strong><?php echo esc_html( self::human_booking_type( $r['booking_type'] ) ); ?></strong>
											<?php
											if ( $r['program_id'] ) {
												echo '<br><small>Program: ' . esc_html( get_the_title( $r['program_id'] ) ) . '</small>';
											}
											if ( $r['trainer_id'] ) {
												echo '<br><small>Antrenör: ' . esc_html( get_the_title( $r['trainer_id'] ) ) . '</small>';
											}
											if ( $r['room_id'] ) {
												echo '<br><small>Oda: ' . esc_html( get_the_title( $r['room_id'] ) ) . '</small>';
											}
											if ( $r['hall_id'] ) {
												echo '<br><small>Salon: ' . esc_html( get_the_title( $r['hall_id'] ) ) . '</small>';
											}
											?>
										</td>
										<td>
											<?php
											if ( $r['booking_date'] ) {
												echo esc_html( $r['booking_date'] . ' ' . $r['booking_time'] );
											}
											if ( $r['check_in_date'] ) {
												echo '<div>' . esc_html( $r['check_in_date'] . ' → ' . $r['check_out_date'] ) . ' (' . (int) $r['nights'] . ' gece)</div>';
											}
											?>
										</td>
										<td><small><?php echo ! empty( $addon_list ) ? esc_html( implode( ', ', $addon_list ) ) : '—'; ?></small></td>
										<td><strong>₺<?php echo esc_html( number_format_i18n( $r['total_price'], 0 ) ); ?></strong></td>
										<td><span class="bs-badge bs-badge-<?php echo esc_attr( $r['status'] ); ?>" data-status-badge><?php echo esc_html( self::human_status( $r['status'] ) ); ?></span></td>
										<td>
											<div class="bs-action-btns">
												<button type="button" class="bs-neu-btn bs-mini-btn bs-status-action" data-id="<?php echo esc_attr( $r['id'] ); ?>" data-status="confirmed">Onayla</button>
												<button type="button" class="bs-neu-btn bs-mini-btn bs-status-action" data-id="<?php echo esc_attr( $r['id'] ); ?>" data-status="completed">Tamamla</button>
												<button type="button" class="bs-neu-btn bs-mini-btn bs-danger-btn bs-status-action" data-id="<?php echo esc_attr( $r['id'] ); ?>" data-status="cancelled">İptal Et</button>
											</div>
										</td>
									</tr>
								<?php endforeach; ?>
							<?php endif; ?>
						</tbody>
					</table>
				</div>
			</section>
		</div>
		<?php
	}

	public static function render_notifications_page() {
		global $wpdb;
		$users   = get_users( array( 'fields' => array( 'ID', 'display_name', 'user_email', 'user_login' ) ) );
		$t_notif = BS_Database::table( 'notifications' );
		$logs    = $wpdb->get_results( "SELECT n.*, u.display_name FROM {$t_notif} n LEFT JOIN {$wpdb->users} u ON n.user_id = u.ID ORDER BY n.id DESC LIMIT 30", ARRAY_A );

		self::render_admin_header(
			'Bildirim & Yaklaşan Randevu Hatırlatma Merkezi',
			'Kayıtlı üyelere anlık bildirim gönderin ve yaklaşan randevular için otomatik hatırlatıcıları tetikleyin.'
		);
		?>
			<div class="bs-admin-two-col">
				<section class="bs-neu-card bs-admin-panel-box">
					<h2>Üyeye Anlık Bildirim Gönder</h2>
					<form id="bs-admin-notify-form" class="bs-admin-form">
						<div class="bs-form-row">
							<label>Hedef Üye</label>
							<select name="user_id" class="bs-neu-input">
								<?php foreach ( $users as $u ) : ?>
									<option value="<?php echo esc_attr( $u->ID ); ?>"><?php echo esc_html( $u->display_name . ' (' . $u->user_login . ' — ' . $u->user_email . ')' ); ?></option>
								<?php endforeach; ?>
							</select>
						</div>
						<div class="bs-form-row">
							<label>Bildirim Başlığı</label>
							<input type="text" name="title" class="bs-neu-input" placeholder="Örn: Özel PT Seansı Hatırlatması" required>
						</div>
						<div class="bs-form-row">
							<label>Mesaj İçeriği</label>
							<textarea name="message" rows="3" class="bs-neu-input" placeholder="Üyenin zil ikonunda ve panelinde anlık görünecek mesaj..." required></textarea>
						</div>
						<div style="display:flex;gap:12px;flex-wrap:wrap;align-items:center;">
							<button type="submit" class="bs-neu-btn bs-neu-btn-gold">Bildirim Gönder</button>
							<button type="button" id="bs-trigger-reminders-btn" class="bs-neu-btn">Yaklaşan Randevuları Şimdi Tara</button>
						</div>
						<span id="bs-notify-msg" class="bs-inline-msg"></span>
					</form>
				</section>

				<section class="bs-neu-card bs-admin-panel-box">
					<h2>Son Gönderilen Bildirimler</h2>
					<ul class="bs-event-feed">
						<?php foreach ( $logs as $l ) : ?>
							<li>
								<strong><?php echo esc_html( $l['title'] ); ?></strong>
								<span class="bs-muted-tag"><?php echo esc_html( $l['display_name'] ); ?> • <?php echo esc_html( $l['created_at'] ); ?></span>
								<div><small><?php echo esc_html( $l['message'] ); ?></small></div>
							</li>
						<?php endforeach; ?>
					</ul>
				</section>
			</div>
		</div>
		<?php
	}

	public static function render_settings_page() {
		if ( isset( $_POST['bs_save_settings'] ) && check_admin_referer( 'bs_settings_action', 'bs_settings_nonce' ) ) {
			$git_url = isset( $_POST['bs_git_url'] ) ? esc_url_raw( wp_unslash( $_POST['bs_git_url'] ) ) : '';
			$env_url = isset( $_POST['bs_envato_url'] ) ? esc_url_raw( wp_unslash( $_POST['bs_envato_url'] ) ) : '';
			update_option( 'bs_git_repo_url', $git_url );
			update_option( 'bs_envato_url', $env_url );
			echo '<div class="notice notice-success is-dismissible"><p>Ayarlar güncellendi.</p></div>';
		}

		$git_url = get_option( 'bs_git_repo_url', 'https://github.com/ibrahimuz060/BasarSpor-WordPress' );
		$env_url = get_option( 'bs_envato_url', 'https://themeforest.net/' );

		self::render_admin_header(
			'Tesis, Git/Envato & Teslim Ayarları',
			'Değerlendirme tablosundaki Git/Envato bağlantısını ve teslim belgelerini buradan yönetebilirsiniz.'
		);
		?>
			<div class="bs-admin-two-col">
				<section class="bs-neu-card bs-admin-panel-box">
					<h2>GitHub & Envato Market Hesap Linkleri</h2>
					<form method="post" class="bs-admin-form">
						<?php wp_nonce_field( 'bs_settings_action', 'bs_settings_nonce' ); ?>
						<div class="bs-form-row">
							<label>GitHub / Git Depo Bağlantısı</label>
							<input type="url" name="bs_git_url" class="bs-neu-input" value="<?php echo esc_attr( $git_url ); ?>">
						</div>
						<div class="bs-form-row">
							<label>Envato Market Profil / Referans Bağlantısı</label>
							<input type="url" name="bs_envato_url" class="bs-neu-input" value="<?php echo esc_attr( $env_url ); ?>">
						</div>
						<button type="submit" name="bs_save_settings" value="1" class="bs-neu-btn bs-neu-btn-gold">Bağlantıları Kaydet</button>
					</form>
				</section>

				<section class="bs-neu-card bs-admin-panel-box">
					<h2>Ödev & Sistem Teslim Belgeleri</h2>
					<ul class="bs-event-feed">
						<li><strong>WordPress Klasörü:</strong> <code>C:\xampp\htdocs\BasarSpor</code></li>
						<li><strong>Veritabanı SQL Yedeği:</strong> <code>teslim_dosyalari\basarspor_db.sql</code></li>
						<li><strong>WordPress WXR Dışa Aktarım (XML):</strong> <code>teslim_dosyalari\basarspor-wordpress-export.xml</code></li>
						<li><strong>Sistem Kullanım Kitapçığı:</strong> <code>teslim_dosyalari\Sistem_Kullanim_Kitapcigi.docx</code></li>
					</ul>
					<div style="margin-top:14px;">
						<a href="<?php echo esc_url( admin_url( 'export.php' ) ); ?>" class="bs-neu-btn">WordPress WXR Dışa Aktar Ekranını Aç</a>
					</div>
				</section>
			</div>
		</div>
		<?php
	}

	private static function human_booking_type( $type ) {
		$map = array(
			'pt_individual' => 'Bireysel PT',
			'pt_group'      => 'Grupsal Antrenman',
			'hall_rental'   => 'Salon Kiralama',
			'stay_only'     => 'Konaklama Katı',
			'combo_stay_pt' => 'Konaklama + Ders Kombine',
			'cafe_table'    => 'Fit Kafe Masa/Sipariş',
		);
		return isset( $map[ $type ] ) ? $map[ $type ] : $type;
	}

	private static function human_status( $status ) {
		$map = array(
			'pending'   => 'Beklemede',
			'confirmed' => 'Onaylı',
			'cancelled' => 'İptal',
			'completed' => 'Tamamlandı',
		);
		return isset( $map[ $status ] ) ? $map[ $status ] : $status;
	}
}
