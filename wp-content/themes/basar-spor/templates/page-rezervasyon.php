<?php
/**
 * Template Name: Tek Seferde Online Rezervasyon
 */
get_header();

$programs = bs_get_cpt_items( 'bs_program' );
$trainers = bs_get_cpt_items( 'bs_trainer' );
$halls    = bs_get_cpt_items( 'bs_hall' );
$rooms    = bs_get_cpt_items( 'bs_room' );
$addons   = class_exists( 'BS_REST_API' ) ? BS_REST_API::get_addon_catalog() : array();

$user      = wp_get_current_user();
$u_name    = ( $user && $user->ID ) ? $user->display_name : '';
$u_email   = ( $user && $user->ID ) ? $user->user_email : '';
$u_phone   = ( $user && $user->ID ) ? get_user_meta( $user->ID, 'bs_phone', true ) : '';
$today     = current_time( 'Y-m-d' );
$tomorrow  = gmdate( 'Y-m-d', current_time( 'timestamp' ) + DAY_IN_SECONDS );
$next_day  = gmdate( 'Y-m-d', current_time( 'timestamp' ) + 2 * DAY_IN_SECONDS );
$slots     = array( '08:00', '09:30', '11:00', '13:30', '15:00', '17:00', '18:30', '20:00' );
?>

<section class="bs-section" style="padding-bottom:24px;">
	<div class="bs-container">
		<span class="bs-kicker">ONLİNE RANDEVU &amp; TEK SEFERDE KOMBİNE REZERVASYON</span>
		<h1 class="bs-h1">Konaklama, Ders ve Salon <span class="bs-serif-italic">Tek Noktada</span></h1>
		<p class="bs-lead">
			Hem konaklamak hem de ders almak isteyen misafirlerimiz için iki ayrı başvuru yerine <strong>tek seferde kombine rezervasyon</strong> (%12 avantajlı) veya bireysel/grupsal PT ve salon kiralama seçenekleri.
		</p>
	</div>
</section>

<section class="bs-section" style="padding-top:10px;">
	<div class="bs-container">
		<form id="bs-booking-wizard" class="bs-cta-split" style="align-items:start;" novalidate>
			<input type="hidden" id="bs-mode-input" value="combo_stay_pt">
			<input type="hidden" id="bs-booking-time" value="11:00">

			<!-- SOL PANEL: ADIM ADIM SEÇİMLER -->
			<div style="display:flex;flex-direction:column;gap:22px;">
				<!-- Mod Seçimi -->
				<div class="bs-neu bs-card-pad">
					<strong style="display:block;margin-bottom:12px;color:var(--gold-soft);">1. Rezervasyon Türünü Seçin</strong>
					<div class="bs-seg-tabs" style="width:100%;">
						<button type="button" class="bs-seg-tab is-active" data-booking-mode="combo_stay_pt">Konaklama + Ders (Tek Seferde)</button>
						<button type="button" class="bs-seg-tab" data-booking-mode="pt_individual">Bireysel PT</button>
						<button type="button" class="bs-seg-tab" data-booking-mode="pt_group">Grupsal Ders</button>
						<button type="button" class="bs-seg-tab" data-booking-mode="hall_rental">Salon Kiralama</button>
						<button type="button" class="bs-seg-tab" data-booking-mode="stay_only">Sadece Konaklama</button>
					</div>
				</div>

				<!-- Ders / PT / Antrenör Seçimi -->
				<div class="bs-neu bs-card-pad" id="bs-sec-training">
					<strong style="display:block;margin-bottom:14px;color:var(--gold-soft);">2. PT Paketi / Ders, Antrenör &amp; Saat Seçimi</strong>
					<div class="bs-grid-2" style="gap:14px;">
						<div>
							<label for="bs-program-id" style="display:block;font-size:0.82rem;color:var(--text-muted);margin-bottom:6px;">PT Paketi / Ders</label>
							<select id="bs-program-id" class="bs-select">
								<option value="">Tekil Antrenör Seansı</option>
								<?php foreach ( $programs as $p ) : ?>
									<option value="<?php echo esc_attr( $p->ID ); ?>"
										data-mode="<?php echo esc_attr( get_post_meta( $p->ID, '_bs_mode', true ) ); ?>"
										data-price="<?php echo esc_attr( get_post_meta( $p->ID, '_bs_price', true ) ); ?>">
										<?php echo esc_html( $p->post_title . ' — ₺' . number_format_i18n( (float) get_post_meta( $p->ID, '_bs_price', true ), 0 ) ); ?>
									</option>
								<?php endforeach; ?>
							</select>
						</div>

						<div>
							<label for="bs-trainer-id" style="display:block;font-size:0.82rem;color:var(--text-muted);margin-bottom:6px;">Antrenör Seçimi</label>
							<select id="bs-trainer-id" class="bs-select">
								<?php foreach ( $trainers as $tr ) : ?>
									<option value="<?php echo esc_attr( $tr->ID ); ?>" data-rate="<?php echo esc_attr( get_post_meta( $tr->ID, '_bs_session_rate', true ) ); ?>">
										<?php echo esc_html( $tr->post_title . ' (₺' . number_format_i18n( (float) get_post_meta( $tr->ID, '_bs_session_rate', true ), 0 ) . '/seans)' ); ?>
									</option>
								<?php endforeach; ?>
							</select>
						</div>
					</div>

					<div style="margin-top:16px;">
						<label for="bs-booking-date" style="display:block;font-size:0.82rem;color:var(--text-muted);margin-bottom:6px;">Ders / Kiralama Tarihi</label>
						<input type="date" id="bs-booking-date" class="bs-input" value="<?php echo esc_attr( $tomorrow ); ?>" min="<?php echo esc_attr( $today ); ?>">
					</div>

					<div style="margin-top:16px;">
						<div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px;">
							<span style="font-size:0.82rem;color:var(--text-muted);">Canlı Saat Dilimleri (Altın çerçeve = başka üye inceliyor):</span>
						</div>
						<div class="bs-schedule-grid">
							<?php foreach ( $slots as $sl ) : ?>
								<button type="button" class="bs-slot-btn <?php echo '11:00' === $sl ? 'is-selected' : ''; ?>" data-time="<?php echo esc_attr( $sl ); ?>" data-slot-key="<?php echo esc_attr( $tomorrow . ' ' . $sl ); ?>">
									<?php echo esc_html( $sl ); ?>
								</button>
							<?php endforeach; ?>
						</div>
					</div>
				</div>

				<!-- Salon Kiralama Seçimi -->
				<div class="bs-neu bs-card-pad" id="bs-sec-hall" hidden>
					<strong style="display:block;margin-bottom:14px;color:var(--gold-soft);">Kiralanacak Özel Salonu Seçin</strong>
					<select id="bs-hall-id" class="bs-select">
						<?php foreach ( $halls as $h ) : ?>
							<option value="<?php echo esc_attr( $h->ID ); ?>" data-rate="<?php echo esc_attr( get_post_meta( $h->ID, '_bs_hourly_rate', true ) ); ?>">
								<?php echo esc_html( $h->post_title . ' — ₺' . number_format_i18n( (float) get_post_meta( $h->ID, '_bs_hourly_rate', true ), 0 ) . '/saat' ); ?>
							</option>
						<?php endforeach; ?>
					</select>
				</div>

				<!-- Konaklama Katı ve Ek Seçenekler -->
				<div class="bs-neu bs-card-pad" id="bs-sec-stay">
					<strong style="display:block;margin-bottom:14px;color:var(--gold-soft);">3. Konaklama Katı Odası &amp; Ek Seçenekler</strong>
					<div class="bs-grid-2" style="gap:14px;">
						<div>
							<label for="bs-room-id" style="display:block;font-size:0.82rem;color:var(--text-muted);margin-bottom:6px;">Süit / Oda Tipi</label>
							<select id="bs-room-id" class="bs-select">
								<?php foreach ( $rooms as $rm ) : ?>
									<option value="<?php echo esc_attr( $rm->ID ); ?>" data-rate="<?php echo esc_attr( get_post_meta( $rm->ID, '_bs_nightly_rate', true ) ); ?>">
										<?php echo esc_html( $rm->post_title . ' — ₺' . number_format_i18n( (float) get_post_meta( $rm->ID, '_bs_nightly_rate', true ), 0 ) . '/gece' ); ?>
									</option>
								<?php endforeach; ?>
							</select>
						</div>
						<div>
							<label for="bs-guests-count" style="display:block;font-size:0.82rem;color:var(--text-muted);margin-bottom:6px;">Misafir Sayısı</label>
							<input type="number" id="bs-guests-count" class="bs-input" value="1" min="1" max="4">
						</div>
						<div>
							<label for="bs-check-in" style="display:block;font-size:0.82rem;color:var(--text-muted);margin-bottom:6px;">Giriş (Check-In)</label>
							<input type="date" id="bs-check-in" class="bs-input" value="<?php echo esc_attr( $tomorrow ); ?>" min="<?php echo esc_attr( $today ); ?>">
						</div>
						<div>
							<label for="bs-check-out" style="display:block;font-size:0.82rem;color:var(--text-muted);margin-bottom:6px;">Çıkış (Check-Out)</label>
							<input type="date" id="bs-check-out" class="bs-input" value="<?php echo esc_attr( $next_day ); ?>" min="<?php echo esc_attr( $tomorrow ); ?>">
						</div>
					</div>
					<p id="bs-room-avail-note" style="font-size:0.82rem;margin:10px 0 16px;"></p>

					<strong style="display:block;font-size:0.85rem;color:var(--gold-soft);margin-bottom:10px;">Ek Konaklama &amp; Wellness Seçenekleri:</strong>
					<div style="display:flex;flex-direction:column;gap:10px;">
						<?php foreach ( $addons as $key => $ad ) : ?>
							<label class="bs-addon-card">
								<span style="display:flex;align-items:center;gap:10px;">
									<input type="checkbox" name="addons[]" value="<?php echo esc_attr( $key ); ?>"
										data-price="<?php echo esc_attr( $ad['price'] ); ?>"
										data-per-night="<?php echo in_array( $key, array( 'breakfast', 'cafe_macro' ), true ) ? '1' : '0'; ?>">
									<span><?php echo esc_html( $ad['label'] ); ?></span>
								</span>
								<strong style="color:var(--gold-soft);">+₺<?php echo esc_html( number_format_i18n( $ad['price'], 0 ) ); ?></strong>
							</label>
						<?php endforeach; ?>
					</div>
				</div>

				<!-- Üye / İletişim Bilgileri -->
				<div class="bs-neu bs-card-pad">
					<strong style="display:block;margin-bottom:14px;color:var(--gold-soft);">4. İletişim &amp; Notlar</strong>
					<div class="bs-grid-2" style="gap:14px;">
						<div>
							<label for="bs-guest-name" style="display:block;font-size:0.82rem;color:var(--text-muted);margin-bottom:6px;">Ad Soyad</label>
							<input type="text" id="bs-guest-name" class="bs-input" value="<?php echo esc_attr( $u_name ); ?>" required placeholder="Adınız Soyadınız">
						</div>
						<div>
							<label for="bs-guest-email" style="display:block;font-size:0.82rem;color:var(--text-muted);margin-bottom:6px;">E-Posta</label>
							<input type="email" id="bs-guest-email" class="bs-input" value="<?php echo esc_attr( $u_email ); ?>" required placeholder="ornek@mail.com">
						</div>
					</div>
					<div style="margin-top:12px;">
						<label for="bs-guest-phone" style="display:block;font-size:0.82rem;color:var(--text-muted);margin-bottom:6px;">Telefon</label>
						<input type="tel" id="bs-guest-phone" class="bs-input" value="<?php echo esc_attr( $u_phone ); ?>" placeholder="05XX XXX XX XX">
					</div>
					<div style="margin-top:12px;">
						<label for="bs-booking-notes" style="display:block;font-size:0.82rem;color:var(--text-muted);margin-bottom:6px;">Özel Not (Hedef, alerji vb.)</label>
						<textarea id="bs-booking-notes" rows="2" class="bs-textarea" placeholder="Varsa antrenör veya konaklama notunuz..."></textarea>
					</div>
				</div>
			</div>

			<!-- SAĞ PANEL: CANLI FİYAT ÖZETİ & ONAY -->
			<aside class="bs-neu bs-card-pad" style="position:sticky;top:106px;">
				<span class="bs-kicker">CANLI ÖZET &amp; ANLIK ONAY</span>
				<h2 class="bs-h3">Rezervasyon Özeti</h2>
				<div id="bs-price-summary" class="bs-neu-inset" style="padding:18px;margin:16px 0;"></div>

				<button type="submit" class="bs-btn bs-btn-gold" style="width:100%;">
					Rezervasyonu Tek Seferde Onayla
				</button>

				<?php if ( ! is_user_logged_in() ) : ?>
					<p style="font-size:0.8rem;color:var(--text-muted);margin-top:12px;">
						İpucu: <a href="<?php echo esc_url( bs_page_url( 'uyelik-giris' ) ); ?>" style="color:var(--gold);text-decoration:underline;">Giriş yaparak</a> rezervasyon oluşturduğunuzda onay, iptal ve yaklaşan tarih bildirimlerini otomatik alırsınız.
					</p>
				<?php endif; ?>

				<div id="bs-booking-result" style="margin-top:16px;" aria-live="polite"></div>
			</aside>
		</form>
	</div>
</section>

<?php get_footer(); ?>
