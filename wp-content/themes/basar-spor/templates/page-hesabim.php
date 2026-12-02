<?php
/**
 * Template Name: Üye Paneli Hesabım
 */
if ( ! is_user_logged_in() ) {
	wp_safe_redirect( bs_page_url( 'uyelik-giris' ) );
	exit;
}

get_header();

global $wpdb;
$user    = wp_get_current_user();
$user_id = (int) $user->ID;

if ( class_exists( 'BS_Notifications' ) ) {
	BS_Notifications::process_upcoming_reminders_for_user( $user_id );
	$notifications = BS_Notifications::get_user_notifications( $user_id, 25 );
} else {
	$notifications = array();
}

$t_bookings = class_exists( 'BS_Database' ) ? BS_Database::table( 'bookings' ) : $wpdb->prefix . 'bs_bookings';
$bookings   = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM {$t_bookings} WHERE user_id = %d ORDER BY id DESC", $user_id ), ARRAY_A );

$type_labels = array(
	'pt_individual' => 'Bireysel PT Antrenmanı',
	'pt_group'      => 'Grupsal Antrenman',
	'hall_rental'   => 'Özel Salon Kiralama',
	'stay_only'     => 'Konaklama Katı Rezervasyonu',
	'combo_stay_pt' => 'Konaklama + Ders Kombine Paketi',
	'cafe_table'    => 'Fit Kafe Masa & Menü',
);
$status_labels = array(
	'confirmed' => 'Onaylı',
	'pending'   => 'Beklemede',
	'cancelled' => 'İptal Edildi',
	'completed' => 'Tamamlandı',
);
?>

<section class="bs-section" style="padding-bottom:24px;">
	<div class="bs-container" style="display:flex;justify-content:space-between;align-items:flex-end;flex-wrap:wrap;gap:16px;">
		<div>
			<span class="bs-kicker">ÜYELİK PANELİ &amp; BİLDİRİM MERKEZİ</span>
			<h1 class="bs-h1">Hoş Geldin, <span class="bs-serif-italic"><?php echo esc_html( $user->display_name ); ?></span></h1>
			<p class="bs-lead">
				<?php echo esc_html( $user->user_email ); ?> • Tüm ders, salon, konaklama rezervasyonlarınız ve yaklaşan randevu bildirimleriniz aşağıdadır.
			</p>
		</div>
		<div style="display:flex;gap:10px;flex-wrap:wrap;">
			<a href="<?php echo esc_url( bs_page_url( 'rezervasyon' ) . '?mode=combo_stay_pt' ); ?>" data-transition-link class="bs-btn bs-btn-gold bs-btn-sm">+ Yeni Rezervasyon</a>
			<?php if ( current_user_can( 'manage_options' ) ) : ?>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=basar-spor-dashboard' ) ); ?>" class="bs-btn bs-btn-sm">WP Admin Paneli</a>
			<?php endif; ?>
			<a href="<?php echo esc_url( wp_logout_url( home_url( '/' ) ) ); ?>" class="bs-btn bs-btn-sm">Çıkış Yap</a>
		</div>
	</div>
</section>

<section class="bs-section" style="padding-top:12px;">
	<div class="bs-container bs-cta-split" style="align-items:start;">
		<!-- RANDEVULARIM -->
		<div>
			<h2 class="bs-h2" style="font-size:1.5rem;margin-bottom:16px;">Randevularım ve Kombine Rezervasyonlarım</h2>
			<?php if ( empty( $bookings ) ) : ?>
				<div class="bs-neu bs-card-pad">
					<p style="color:var(--text-muted);margin:0;">Henüz bir rezervasyonunuz bulunmuyor. Sağ üstten yeni randevu oluşturabilirsiniz.</p>
				</div>
			<?php else : ?>
				<div style="display:flex;flex-direction:column;gap:16px;">
					<?php foreach ( $bookings as $b ) : ?>
						<?php
						$addons     = json_decode( (string) $b['addons_json'], true );
						$addon_names = array();
						if ( is_array( $addons ) ) {
							foreach ( $addons as $ad ) {
								if ( ! empty( $ad['label'] ) ) {
									$addon_names[] = $ad['label'];
								}
							}
						}
						?>
						<article class="bs-neu bs-card-pad" data-member-booking="<?php echo esc_attr( $b['id'] ); ?>">
							<div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;">
								<strong style="color:var(--gold-soft);"><?php echo esc_html( $type_labels[ $b['booking_type'] ] ?? $b['booking_type'] ); ?></strong>
								<span class="bs-pill" data-status-pill style="color:<?php echo 'cancelled' === $b['status'] ? 'var(--coral)' : 'var(--emerald)'; ?>;">
									<?php echo esc_html( $status_labels[ $b['status'] ] ?? $b['status'] ); ?>
								</span>
							</div>
							<div style="font-size:0.84rem;color:var(--text-muted);margin:8px 0;">
								Kod: <strong><?php echo esc_html( $b['booking_code'] ); ?></strong> •
								Tutar: <strong style="color:var(--text-main);">₺<?php echo esc_html( number_format_i18n( $b['total_price'], 0 ) ); ?></strong>
							</div>
							<div style="font-size:0.86rem;color:var(--text-muted);">
								<?php if ( $b['booking_date'] ) : ?>
									<div>Ders/Kiralama: <strong><?php echo esc_html( date_i18n( 'd.m.Y', strtotime( $b['booking_date'] ) ) . ' ' . $b['booking_time'] ); ?></strong></div>
								<?php endif; ?>
								<?php if ( $b['check_in_date'] ) : ?>
									<div>Konaklama Katı: <strong><?php echo esc_html( date_i18n( 'd.m.Y', strtotime( $b['check_in_date'] ) ) . ' → ' . date_i18n( 'd.m.Y', strtotime( $b['check_out_date'] ) ) ); ?></strong> (<?php echo (int) $b['nights']; ?> Gece)</div>
								<?php endif; ?>
								<?php if ( $b['trainer_id'] ) : ?>
									<div>Antrenör: <?php echo esc_html( get_the_title( $b['trainer_id'] ) ); ?></div>
								<?php endif; ?>
								<?php if ( $b['room_id'] ) : ?>
									<div>Süit: <?php echo esc_html( get_the_title( $b['room_id'] ) ); ?></div>
								<?php endif; ?>
								<?php if ( ! empty( $addon_names ) ) : ?>
									<div>Ek Seçenekler: <?php echo esc_html( implode( ', ', $addon_names ) ); ?></div>
								<?php endif; ?>
							</div>
							<?php if ( in_array( $b['status'], array( 'confirmed', 'pending' ), true ) ) : ?>
								<div style="margin-top:14px;">
									<button type="button" class="bs-btn bs-btn-sm bs-cancel-booking-btn" data-booking-id="<?php echo esc_attr( $b['id'] ); ?>" style="color:var(--coral);">
										Randevuyu İptal Et
									</button>
								</div>
							<?php endif; ?>
						</article>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>

		<!-- BİLDİRİM MERKEZİ -->
		<aside class="bs-neu bs-card-pad">
			<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
				<h2 class="bs-h3" style="margin:0;color:var(--gold-soft);">Bildirimler &amp; Hatırlatmalar</h2>
				<span class="bs-pill">Otomatik Takip</span>
			</div>
			<p style="font-size:0.82rem;color:var(--text-muted);margin:0 0 14px;">
				Randevu oluşturduğunuzda, iptal ettiğinizde ve randevu tarihinize 48 saatten az kaldığında otomatik bildirim alırsınız.
			</p>
			<div style="display:flex;flex-direction:column;gap:10px;">
				<?php if ( empty( $notifications ) ) : ?>
					<div class="bs-neu-inset" style="padding:14px;font-size:0.86rem;color:var(--text-muted);">Bildirim bulunmuyor.</div>
				<?php else : ?>
					<?php foreach ( $notifications as $n ) : ?>
						<div class="bs-neu-inset" style="padding:14px;border-left:3px solid <?php echo 'booking_reminder' === $n['type'] ? 'var(--amber)' : ( 'booking_cancelled' === $n['type'] ? 'var(--coral)' : 'var(--emerald)' ); ?>;">
							<strong style="display:block;font-size:0.9rem;color:var(--gold-soft);"><?php echo esc_html( $n['title'] ); ?></strong>
							<p style="margin:5px 0;font-size:0.84rem;color:var(--text-muted);"><?php echo esc_html( $n['message'] ); ?></p>
							<small style="font-size:0.75rem;color:var(--text-dim);"><?php echo esc_html( $n['created_at'] ); ?></small>
						</div>
					<?php endforeach; ?>
				<?php endif; ?>
			</div>
		</aside>
	</div>
</section>

<?php get_footer(); ?>
