<?php
/**
 * Template Name: Tesis Olanakları & Fit Kafe
 */
get_header();

$telemetry = class_exists( 'BS_Database' ) ? BS_Database::get_telemetry() : array(
	'cafe_free_tables'   => 9,
	'cafe_total_tables'  => 14,
	'parking_free_spots' => 27,
	'parking_total_spots'=> 45,
	'rooms_available'    => 9,
);
$menu      = bs_get_cafe_menu();
$user      = wp_get_current_user();
$img_base  = get_template_directory_uri() . '/assets/images/';
$today     = current_time( 'Y-m-d' );
?>

<section class="bs-section" style="padding-bottom:24px;">
	<div class="bs-container">
		<span class="bs-kicker">TESİS OLANAKLARI • SOYUNMA, DUŞ, OTOPARK, KAFE &amp; KONAKLAMA</span>
		<h1 class="bs-h1">Kulüp Konforu, <span class="bs-serif-italic">Fit Kafe</span> ve Wellness Olanakları</h1>
		<p class="bs-lead">
			Antrenman öncesi vale otoparktan başlayıp akıllı soyunma odaları, spa yağmur duşları, makro hesaplı Başar Fit Kafe ve üst kat konaklama süitlerine kadar her detay canlı olarak takip edilir.
		</p>
	</div>
</section>

<section class="bs-section" style="padding-top:14px;">
	<div class="bs-container">
		<div class="bs-grid-3">
			<article class="bs-neu bs-neu-interactive bs-card-pad">
				<span class="bs-kicker">HİJYEN &amp; KONFOR</span>
				<h2 class="bs-h3">Soyunma Odaları &amp; Spa Duşları</h2>
				<p style="font-size:0.9rem;color:var(--text-muted);">
					Üye bilekliği ile temassız açılan ısıtmalı dolaplar, yüksek basınçlı yağmur duşları, ozonlu hava sterilizasyonu, soğuk dalış kabini ve organik bakım ürünleri.
				</p>
				<ul class="bs-feature-list">
					<li>120 adet akıllı NFC kilitli VIP dolap</li>
					<li>Özel kabinli yağmur duşları &amp; buhar odası</li>
					<li>Havlular, saç kurutma &amp; bakım istasyonları</li>
				</ul>
			</article>

			<article class="bs-neu bs-neu-interactive bs-card-pad">
				<span class="bs-kicker">VALE &amp; GÜVENLİ PARK</span>
				<h2 class="bs-h3">Kapalı Otopark (45 Araçlık)</h2>
				<p style="font-size:0.9rem;color:var(--text-muted);">
					Plaka tanımalı kapalı garaj, 7/24 güvenlik kamerası, elektrikli araçlar için 22kW hızlı şarj istasyonları ve konaklama misafirlerine ayrılmış vale bölümü.
				</p>
				<div class="bs-neu-inset" style="padding:14px;margin-top:14px;display:flex;justify-content:space-between;align-items:center;">
					<span>Anlık Boş Park Alanı</span>
					<strong style="color:var(--emerald);font-size:1.25rem;" id="tel-parking-card"><?php echo esc_html( $telemetry['parking_free_spots'] ); ?> / <?php echo esc_html( $telemetry['parking_total_spots'] ); ?></strong>
				</div>
			</article>

			<article class="bs-neu bs-neu-interactive bs-card-pad">
				<span class="bs-kicker">ÜST KAT SÜİTLER</span>
				<h2 class="bs-h3">Konaklama Katı &amp; Recovery</h2>
				<p style="font-size:0.9rem;color:var(--text-muted);">
					Kulübümüzün üst katında yer alan ses yalıtımlı sporcu süitleri, uyku kalitesi aydınlatması, opsiyonel organik kahvaltı ve recovery sauna hizmetleri.
				</p>
				<div class="bs-neu-inset" style="padding:14px;margin-top:14px;display:flex;justify-content:space-between;align-items:center;">
					<span>Müsait Süit Sayısı</span>
					<strong style="color:var(--gold-soft);font-size:1.25rem;"><?php echo esc_html( $telemetry['rooms_available'] ); ?> Oda</strong>
				</div>
				<a href="<?php echo esc_url( bs_page_url( 'rezervasyon' ) . '?mode=combo_stay_pt' ); ?>" data-transition-link class="bs-btn bs-btn-gold bs-btn-sm" style="width:100%;margin-top:12px;">Konaklama + Ders Planla</a>
			</article>
		</div>
	</div>
</section>

<!-- BAŞAR FİT KAFE MENÜ & MASA REZERVASYONU -->
<section class="bs-section" style="padding-top:16px;">
	<div class="bs-container">
		<div class="bs-neu bs-card-pad bs-cta-split" style="padding:28px;align-items:start;">
			<div>
				<img src="<?php echo esc_url( $img_base . 'kafe-lounge.jpg' ); ?>" alt="Başar Fit Kafe" style="width:100%;height:300px;object-fit:cover;border-radius:18px;margin-bottom:18px;">
				<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
					<h2 class="bs-h2" style="margin:0;">Başar Fit Kafe Menüsü</h2>
					<span class="bs-pill" style="color:var(--emerald);">Boş Masa: <?php echo esc_html( $telemetry['cafe_free_tables'] ); ?></span>
				</div>
				<p style="font-size:0.9rem;color:var(--text-muted);margin-bottom:16px;">
					İstediğiniz ürünleri işaretleyerek antrenman sonrası için masanızı ve siparişinizi tek tıkla hazırlatabilirsiniz.
				</p>

				<div style="display:flex;flex-direction:column;gap:10px;">
					<?php foreach ( $menu as $item ) : ?>
						<label class="bs-addon-card">
							<span style="display:flex;align-items:center;gap:10px;">
								<input type="checkbox" form="bs-cafe-booking-form" name="cafe_item[]" data-name="<?php echo esc_attr( $item['name'] ); ?>" data-price="<?php echo esc_attr( $item['price'] ); ?>">
								<span>
									<strong style="display:block;font-size:0.92rem;"><?php echo esc_html( $item['name'] ); ?></strong>
									<small style="color:var(--text-muted);font-size:0.78rem;"><?php echo esc_html( $item['category'] . ' • ' . $item['kcal'] ); ?></small>
								</span>
							</span>
							<strong style="color:var(--gold-soft);">₺<?php echo esc_html( $item['price'] ); ?></strong>
						</label>
					<?php endforeach; ?>
				</div>
			</div>

			<div class="bs-neu-inset" style="padding:24px;">
				<span class="bs-kicker">CANLI MASA &amp; ÖN SİPARİŞ</span>
				<h3 class="bs-h3">Fit Kafe Masanı Ayırt</h3>
				<form id="bs-cafe-booking-form" style="display:flex;flex-direction:column;gap:14px;margin-top:14px;" novalidate>
					<div>
						<label style="display:block;font-size:0.8rem;color:var(--text-muted);margin-bottom:5px;">Tarih</label>
						<input type="date" name="booking_date" class="bs-input" value="<?php echo esc_attr( $today ); ?>" min="<?php echo esc_attr( $today ); ?>" required>
					</div>
					<div>
						<label style="display:block;font-size:0.8rem;color:var(--text-muted);margin-bottom:5px;">Saat</label>
						<select name="booking_time" class="bs-select">
							<option value="10:30">10:30</option>
							<option value="13:00">13:00</option>
							<option value="16:30">16:30</option>
							<option value="19:30">19:30</option>
						</select>
					</div>
					<div>
						<label style="display:block;font-size:0.8rem;color:var(--text-muted);margin-bottom:5px;">Kişi Sayısı</label>
						<input type="number" name="guests_count" class="bs-input" value="1" min="1" max="6">
					</div>
					<div>
						<label style="display:block;font-size:0.8rem;color:var(--text-muted);margin-bottom:5px;">Ad Soyad</label>
						<input type="text" name="guest_name" class="bs-input" value="<?php echo esc_attr( $user && $user->ID ? $user->display_name : '' ); ?>" required>
					</div>
					<div>
						<label style="display:block;font-size:0.8rem;color:var(--text-muted);margin-bottom:5px;">E-Posta</label>
						<input type="email" name="guest_email" class="bs-input" value="<?php echo esc_attr( $user && $user->ID ? $user->user_email : '' ); ?>" required>
					</div>
					<button type="submit" class="bs-btn bs-btn-gold">Masa &amp; Siparişi Onayla</button>
					<div id="bs-cafe-result" aria-live="polite"></div>
				</form>
			</div>
		</div>
	</div>
</section>

<?php get_footer(); ?>
