<?php
get_header();

$telemetry = class_exists( 'BS_Database' ) ? BS_Database::get_telemetry() : array(
	'gym_occupancy_pct'  => 46,
	'cafe_free_tables'   => 9,
	'cafe_total_tables'  => 14,
	'parking_free_spots' => 27,
	'parking_total_spots'=> 45,
	'rooms_available'    => 9,
);

$trainers = bs_get_cpt_items( 'bs_trainer', 4 );
$programs = bs_get_cpt_items( 'bs_program', 6 );
$halls    = bs_get_cpt_items( 'bs_hall', 4 );
$rooms    = bs_get_cpt_items( 'bs_room', 3 );

$img_base = get_template_directory_uri() . '/assets/images/';
?>

<!-- HERO BÖLÜMÜ -->
<section class="bs-hero">
	<div class="bs-container bs-hero-grid">
		<div data-reveal>
			<span class="bs-kicker">BAŞAR SPOR • ATHLETIC SANCTUARY</span>
			<h1 class="bs-h1">
				Güç, Odak ve <span class="bs-serif-italic">Konaklamalı</span><br>Kulüp Deneyimi.
			</h1>
			<p class="bs-lead">
				Bireysel ve grupsal PT eğitimleri, sertifikalı uzman antrenörler, kiralanabilir özel salonlar, üst kat recovery süitleri ve Fit Kafe ile tüm ihtiyaçlarınızı tek seferde planlayın.
			</p>

			<div class="bs-hero-actions">
				<a href="<?php echo esc_url( bs_page_url( 'rezervasyon' ) ); ?>?mode=combo_stay_pt" data-transition-link class="bs-btn bs-btn-gold">
					Konaklama + Ders Tek Seferde Al
				</a>
				<a href="#scrollytelling" class="bs-btn">
					4 Katlı Deneyimi Keşfet ↓
				</a>
			</div>

			<!-- Gerçek Zamanlı Neumorphic Göstergeler -->
			<div class="bs-gauge-row">
				<div class="bs-neu bs-gauge-box">
					<div class="bs-gauge-ring" id="gauge-gym" style="--pct:<?php echo esc_attr( $telemetry['gym_occupancy_pct'] ); ?>;">
						<span>%<?php echo esc_html( $telemetry['gym_occupancy_pct'] ); ?></span>
					</div>
					<strong style="font-size:0.84rem;display:block;">Salon Doluluk</strong>
					<small style="color:var(--text-muted);font-size:0.75rem;">Gerçek Zamanlı</small>
				</div>
				<div class="bs-neu bs-gauge-box">
					<div class="bs-gauge-ring" id="gauge-cafe" style="--pct:64;">
						<span><?php echo esc_html( $telemetry['cafe_free_tables'] ); ?></span>
					</div>
					<strong style="font-size:0.84rem;display:block;">Kafe Boş Masa</strong>
					<small style="color:var(--text-muted);font-size:0.75rem;">Anlık Durum</small>
				</div>
				<div class="bs-neu bs-gauge-box">
					<div class="bs-gauge-ring" id="gauge-parking" style="--pct:60;">
						<span><?php echo esc_html( $telemetry['parking_free_spots'] ); ?></span>
					</div>
					<strong style="font-size:0.84rem;display:block;">Otopark Boş</strong>
					<small style="color:var(--text-muted);font-size:0.75rem;">Kapalı Vale</small>
				</div>
			</div>
		</div>

		<div class="bs-hero-visual" data-reveal data-parallax="0.03">
			<div class="bs-neu bs-hero-frame">
				<img src="<?php echo esc_url( $img_base . 'hero-salon.jpg' ); ?>" alt="Başar Spor Ana Güç ve Performans Salonu">
			</div>
			<div class="bs-neu bs-hero-collab-card">
				<div style="display:flex;align-items:center;justify-content:space-between;gap:10px;margin-bottom:10px;">
					<span style="display:inline-flex;align-items:center;gap:8px;">
						<span class="bs-pulse-dot"></span>
						<strong style="font-size:0.86rem;color:var(--gold-soft);">İşbirlikçi Canlı Akış</strong>
					</span>
					<small style="color:var(--text-dim);font-size:0.74rem;">Anlık Senkron</small>
				</div>
				<div id="bs-collab-feed">
					<div style="font-size:0.8rem;color:var(--text-muted);">Canlı oturum senkronizasyonu aktif.</div>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- SCROLLYTELLING: 4 KATLI DENEYİM -->
<section class="bs-section" id="scrollytelling">
	<div class="bs-container">
		<div style="margin-bottom:36px;" data-reveal>
			<span class="bs-kicker">SCROLLYTELLING • KULÜP MİMARİSİ</span>
			<h2 class="bs-h2">Aşağı Kaydırın: Her Katta Farklı Bir Ritüel</h2>
		</div>

		<div class="bs-story-grid">
			<div class="bs-story-steps">
				<article class="bs-neu bs-story-step is-active"
					data-title="01 / Ana Performans & PT Stüdyosu"
					data-caption="Bireysel ve grupsal antrenmanlar, olimpiyat standartlarında ekipman ve canlı doluluk izleme.">
					<span class="bs-story-num">BÖLÜM 01</span>
					<h3 class="bs-h3">Bireysel &amp; Grupsal PT Stüdyoları</h3>
					<p class="bs-lead" style="font-size:0.95rem;">
						Sertifikalı antrenörlerimizle birebir performans koçluğu veya maksimum 8 kişilik butik grup dersleri. Her eğitmen profilinde sertifikalar, özgeçmiş ve online canlı takvim yer alır.
					</p>
				</article>

				<article class="bs-neu bs-story-step"
					data-title="02 / Özel Salonlar & Kiralama"
					data-caption="Reformer Pilates Stüdyosu, Fonksiyonel Arena ve Özel VIP PT Box saatlik kiralanabilir.">
					<span class="bs-story-num">BÖLÜM 02</span>
					<h3 class="bs-h3">Rezerve Edilebilir Özel Salonlar</h3>
					<p class="bs-lead" style="font-size:0.95rem;">
						Takım kampı, çekim veya tamamen izole antrenman için salonlarımızı fotoğraf galerisi ve donanım detaylarını inceleyerek online olarak kiralayın.
					</p>
				</article>

				<article class="bs-neu bs-story-step"
					data-title="03 / Konaklama Katı (Recovery Suites)"
					data-caption="Antrenman sonrası derin dinlenme için ses yalıtımlı süitler, kahvaltı ve recovery spa eklentileri.">
					<span class="bs-story-num">BÖLÜM 03</span>
					<h3 class="bs-h3">Üst Kat Sporcu Konaklama Katı</h3>
					<p class="bs-lead" style="font-size:0.95rem;">
						Şehir dışından gelen sporcular veya hafta sonu dönüşüm kampları için tasarlanmış süitler. Üstelik konaklama + dersi iki ayrı işlem yerine <strong>tek seferde %12 avantajla</strong> alabilirsiniz.
					</p>
				</article>

				<article class="bs-neu bs-story-step"
					data-title="04 / Fit Kafe, Otopark & Spa Duşları"
					data-caption="Makro hesaplı gurme menü, akıllı soyunma dolapları, yağmur duşları ve kapalı vale otopark.">
					<span class="bs-story-num">BÖLÜM 04</span>
					<h3 class="bs-h3">Fit Kafe &amp; Tesis Olanakları</h3>
					<p class="bs-lead" style="font-size:0.95rem;">
						Canlı masa durumunu görerek protein shake veya sıcak öğününüzü önceden ayırtın; ozon hijyenli soyunma odaları, özel duşlar ve kapalı otopark konforunu yaşayın.
					</p>
				</article>
			</div>

			<div class="bs-story-sticky">
				<div class="bs-neu bs-story-stage">
					<div class="bs-story-media">
						<img src="<?php echo esc_url( $img_base . 'hero-salon.jpg' ); ?>" alt="Ana Performans Salonu" class="is-active">
						<img src="<?php echo esc_url( $img_base . 'salon-studyo.jpg' ); ?>" alt="Özel Reformer ve Fonksiyonel Stüdyo">
						<img src="<?php echo esc_url( $img_base . 'konaklama-suite.jpg' ); ?>" alt="Konaklama Katı Recovery Süit">
						<img src="<?php echo esc_url( $img_base . 'kafe-lounge.jpg' ); ?>" alt="Başar Fit Kafe ve Sosyal Lounge">
					</div>
					<div class="bs-story-caption">
						<strong id="bs-story-cap-title" style="color:var(--gold-soft);display:block;">01 / Ana Performans &amp; PT Stüdyosu</strong>
						<small id="bs-story-cap-desc" style="color:var(--text-muted);">Bireysel ve grupsal antrenmanlar, olimpiyat standartlarında ekipman ve canlı doluluk izleme.</small>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- YATAY KAYDIRMA VİTRİNİ (DİKEY & YATAY KAYDIRMA EFEKTİ) -->
<section class="bs-section bs-hscroll-section">
	<div class="bs-container">
		<div style="display:flex;justify-content:space-between;align-items:flex-end;gap:16px;flex-wrap:wrap;margin-bottom:16px;" data-reveal>
			<div>
				<span class="bs-kicker">DİKEY VE YATAY KAYDIRMA VİTRİNİ</span>
				<h2 class="bs-h2">Salonlar, Konaklama Katı &amp; Olanaklar</h2>
			</div>
			<div style="display:flex;gap:10px;">
				<button type="button" class="bs-icon-btn" id="bs-hscroll-prev" aria-label="Sola Kaydır">←</button>
				<button type="button" class="bs-icon-btn" id="bs-hscroll-next" aria-label="Sağa Kaydır">→</button>
			</div>
		</div>

		<div class="bs-hscroll-viewport" id="bs-hscroll-viewport" tabindex="0" aria-label="Yatay Alan Galerisi">
			<div class="bs-hscroll-track">
				<?php foreach ( $halls as $hall ) : ?>
					<article class="bs-neu bs-neu-interactive bs-hscroll-card">
						<img src="<?php echo esc_url( bs_get_image_for_post( $hall->ID, 'salon-studyo.jpg' ) ); ?>" alt="<?php echo esc_attr( $hall->post_title ); ?>">
						<div class="bs-hscroll-body">
							<span class="bs-kicker" style="margin:0;">SALON KİRALAMA</span>
							<h3 class="bs-h3"><?php echo esc_html( $hall->post_title ); ?></h3>
							<p style="font-size:0.88rem;color:var(--text-muted);margin:0;"><?php echo esc_html( wp_trim_words( $hall->post_content, 16 ) ); ?></p>
							<div style="margin-top:auto;display:flex;justify-content:space-between;align-items:center;padding-top:12px;">
								<strong style="color:var(--gold-soft);">₺<?php echo esc_html( number_format_i18n( (float) get_post_meta( $hall->ID, '_bs_hourly_rate', true ), 0 ) ); ?> / Saat</strong>
								<a href="<?php echo esc_url( bs_page_url( 'rezervasyon' ) . '?mode=hall_rental&hall_id=' . $hall->ID ); ?>" data-transition-link class="bs-btn bs-btn-sm">Kirala</a>
							</div>
						</div>
					</article>
				<?php endforeach; ?>

				<?php foreach ( $rooms as $room ) : ?>
					<article class="bs-neu bs-neu-interactive bs-hscroll-card">
						<img src="<?php echo esc_url( bs_get_image_for_post( $room->ID, 'konaklama-suite.jpg' ) ); ?>" alt="<?php echo esc_attr( $room->post_title ); ?>">
						<div class="bs-hscroll-body">
							<span class="bs-kicker" style="margin:0;">KONAKLAMA KATI</span>
							<h3 class="bs-h3"><?php echo esc_html( $room->post_title ); ?></h3>
							<p style="font-size:0.88rem;color:var(--text-muted);margin:0;"><?php echo esc_html( wp_trim_words( $room->post_content, 16 ) ); ?></p>
							<div style="margin-top:auto;display:flex;justify-content:space-between;align-items:center;padding-top:12px;">
								<strong style="color:var(--gold-soft);">₺<?php echo esc_html( number_format_i18n( (float) get_post_meta( $room->ID, '_bs_nightly_rate', true ), 0 ) ); ?> / Gece</strong>
								<a href="<?php echo esc_url( bs_page_url( 'rezervasyon' ) . '?mode=combo_stay_pt&room_id=' . $room->ID ); ?>" data-transition-link class="bs-btn bs-btn-gold bs-btn-sm">Dersle Birlikte Al</a>
							</div>
						</div>
					</article>
				<?php endforeach; ?>

				<article class="bs-neu bs-neu-interactive bs-hscroll-card">
					<img src="<?php echo esc_url( $img_base . 'kafe-lounge.jpg' ); ?>" alt="Başar Fit Kafe Lounge">
					<div class="bs-hscroll-body">
						<span class="bs-kicker" style="margin:0;">BESLENME &amp; LOUNGE</span>
						<h3 class="bs-h3">Başar Fit Kafe</h3>
						<p style="font-size:0.88rem;color:var(--text-muted);margin:0;">Makro dengeli kaseler, yüksek proteinli içecekler ve canlı masa doluluk takibi.</p>
						<div style="margin-top:auto;display:flex;justify-content:space-between;align-items:center;padding-top:12px;">
							<span class="bs-pill">Canlı Boş Masa: <?php echo esc_html( $telemetry['cafe_free_tables'] ); ?></span>
							<a href="<?php echo esc_url( bs_page_url( 'tesis-olanaklari' ) ); ?>" data-transition-link class="bs-btn bs-btn-sm">Menüyü Gör</a>
						</div>
					</div>
				</article>
			</div>
		</div>
	</div>
</section>

<!-- PT PAKETLERİ & EĞİTİM PROGRAMLARI -->
<section class="bs-section">
	<div class="bs-container">
		<div style="display:flex;justify-content:space-between;align-items:flex-end;gap:16px;flex-wrap:wrap;margin-bottom:28px;" data-reveal>
			<div>
				<span class="bs-kicker">PT EĞİTMENLER • BİREYSEL &amp; GRUPSAL</span>
				<h2 class="bs-h2">Paketler, Seans Ücretleri &amp; Günler</h2>
			</div>
			<a href="<?php echo esc_url( bs_page_url( 'pt-ve-dersler' ) ); ?>" data-transition-link class="bs-btn">Tüm Program Detayları →</a>
		</div>

		<div class="bs-grid-3">
			<?php foreach ( array_slice( $programs, 0, 3 ) as $prog ) : ?>
				<?php
				$mode     = get_post_meta( $prog->ID, '_bs_mode', true );
				$price    = (float) get_post_meta( $prog->ID, '_bs_price', true );
				$sessions = get_post_meta( $prog->ID, '_bs_sessions', true );
				$days     = get_post_meta( $prog->ID, '_bs_days', true );
				$duration = get_post_meta( $prog->ID, '_bs_duration', true );
				$scope    = array_filter( explode( "\n", (string) get_post_meta( $prog->ID, '_bs_scope_items', true ) ) );
				$book_mode = ( 'grupsal' === $mode ) ? 'pt_group' : 'pt_individual';
				?>
				<article class="bs-neu bs-neu-interactive bs-card-pad" data-reveal>
					<span class="bs-pill" style="margin-bottom:12px;">
						<?php echo 'grupsal' === $mode ? 'Grupsal Antrenman' : 'Bireysel PT'; ?> • <?php echo esc_html( $sessions ); ?> Seans
					</span>
					<h3 class="bs-h3"><?php echo esc_html( $prog->post_title ); ?></h3>
					<div class="bs-price-tag" style="margin:8px 0;">₺<?php echo esc_html( number_format_i18n( $price, 0 ) ); ?></div>
					<small style="color:var(--text-muted);display:block;margin-bottom:12px;"><?php echo esc_html( $days . ' • ' . $duration ); ?></small>
					<ul class="bs-feature-list">
						<?php foreach ( array_slice( $scope, 0, 3 ) as $line ) : ?>
							<li><?php echo esc_html( trim( $line ) ); ?></li>
						<?php endforeach; ?>
					</ul>
					<div style="display:flex;gap:10px;margin-top:18px;">
						<a href="<?php echo esc_url( bs_page_url( 'rezervasyon' ) . '?mode=' . $book_mode . '&program_id=' . $prog->ID ); ?>" data-transition-link class="bs-btn bs-btn-gold bs-btn-sm" style="flex:1;">Randevu Al</a>
						<a href="<?php echo esc_url( bs_page_url( 'rezervasyon' ) . '?mode=combo_stay_pt&program_id=' . $prog->ID ); ?>" data-transition-link class="bs-btn bs-btn-sm">+ Konaklama</a>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- ANTRENÖRLER VİTRİNİ -->
<section class="bs-section">
	<div class="bs-container">
		<div style="display:flex;justify-content:space-between;align-items:flex-end;gap:16px;flex-wrap:wrap;margin-bottom:28px;" data-reveal>
			<div>
				<span class="bs-kicker">UZMAN KADRO • SERTİFİKA &amp; ONLİNE TAKVİM</span>
				<h2 class="bs-h2">Antrenör Seçiminizi Yapın</h2>
			</div>
			<a href="<?php echo esc_url( bs_page_url( 'antrenorler' ) ); ?>" data-transition-link class="bs-btn">Tüm Antrenörler &amp; Takvimler →</a>
		</div>

		<div class="bs-grid-4">
			<?php foreach ( $trainers as $idx => $tr ) : ?>
				<?php
				$spec  = get_post_meta( $tr->ID, '_bs_specialty', true );
				$exp   = get_post_meta( $tr->ID, '_bs_experience_years', true );
				$certs = json_decode( (string) get_post_meta( $tr->ID, '_bs_certifications', true ), true );
				$fallback_tr = 'trainer-' . ( ( $idx % 4 ) + 1 ) . '.jpg';
				?>
				<article class="bs-neu bs-neu-interactive bs-card-pad" style="padding:18px;" data-reveal>
					<img src="<?php echo esc_url( bs_get_image_for_post( $tr->ID, $fallback_tr ) ); ?>" alt="<?php echo esc_attr( $tr->post_title ); ?>" class="bs-trainer-img">
					<span class="bs-kicker" style="margin-bottom:4px;"><?php echo esc_html( $exp ); ?> YIL DENEYİM</span>
					<h3 class="bs-h3" style="margin-bottom:4px;"><?php echo esc_html( $tr->post_title ); ?></h3>
					<p style="font-size:0.84rem;color:var(--text-muted);margin:0 0 10px;"><?php echo esc_html( $spec ); ?></p>
					<?php if ( is_array( $certs ) ) : ?>
						<div class="bs-cert-pills">
							<?php foreach ( array_slice( $certs, 0, 2 ) as $c ) : ?>
								<button type="button" class="bs-cert-pill"
									data-title="<?php echo esc_attr( $c['title'] ?? '' ); ?>"
									data-issuer="<?php echo esc_attr( $c['issuer'] ?? '' ); ?>"
									data-code="<?php echo esc_attr( $c['code'] ?? '' ); ?>"
									data-year="<?php echo esc_attr( $c['year'] ?? '' ); ?>"
									data-desc="<?php echo esc_attr( $c['desc'] ?? '' ); ?>">
									✓ <?php echo esc_html( $c['title'] ?? 'Sertifika' ); ?>
								</button>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
					<a href="<?php echo esc_url( bs_page_url( 'antrenorler' ) ); ?>#trainer-<?php echo esc_attr( $tr->ID ); ?>" data-transition-link class="bs-btn bs-btn-sm" style="width:100%;margin-top:8px;">Özgeçmiş &amp; Online Takvim</a>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- TESİS OLANAKLARI & TEK SEFERDE KOMBİNE CTA -->
<section class="bs-section">
	<div class="bs-container">
		<div class="bs-neu bs-card-pad bs-cta-split" style="padding:clamp(28px, 4vw, 48px);align-items:center;" data-reveal>
			<div>
				<span class="bs-kicker">TEK SEFERDE KOMBİNE REZERVASYON • %12 AVANTAJ</span>
				<h2 class="bs-h2">Konaklama ve Dersinizi Ayrı Ayrı Değil, Tek Seferde Alın</h2>
				<p class="bs-lead" style="font-size:0.96rem;">
					Konaklama katımızdaki süitinizi, PT veya grup dersinizi, antrenörünüzü, organik kahvaltıyı, recovery sauna/buz banyosunu, VIP otopark ve Fit Kafe paketini tek bir akışta birleştirip anında onaylayın.
				</p>
				<div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:20px;">
					<a href="<?php echo esc_url( bs_page_url( 'rezervasyon' ) . '?mode=combo_stay_pt' ); ?>" data-transition-link class="bs-btn bs-btn-gold">Hemen Kombine Oluştur</a>
					<a href="<?php echo esc_url( bs_page_url( 'tesis-olanaklari' ) ); ?>" data-transition-link class="bs-btn">Soyunma, Duş, Otopark &amp; Kafe</a>
				</div>
			</div>
			<div class="bs-grid-2" style="gap:14px;">
				<div class="bs-neu-inset" style="padding:16px;">
					<strong style="color:var(--gold-soft);display:block;">Soyunma &amp; Duş</strong>
					<small style="color:var(--text-muted);">Akıllı dolap, yağmur duşları ve ozon hijyeni.</small>
				</div>
				<div class="bs-neu-inset" style="padding:16px;">
					<strong style="color:var(--gold-soft);display:block;">Kapalı Otopark</strong>
					<small style="color:var(--text-muted);">45 araçlık vale destekli güvenli otopark.</small>
				</div>
				<div class="bs-neu-inset" style="padding:16px;">
					<strong style="color:var(--gold-soft);display:block;">Başar Fit Kafe</strong>
					<small style="color:var(--text-muted);">Protein bar, makro bowl &amp; canlı masa takibi.</small>
				</div>
				<div class="bs-neu-inset" style="padding:16px;">
					<strong style="color:var(--gold-soft);display:block;">Konaklama Katı</strong>
					<small style="color:var(--text-muted);">Recovery süitler ve ek VIP konaklama opsiyonları.</small>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- RETRO LOUNGE • NES TENİS -->
<section class="bs-section" style="padding-top:10px;">
	<div class="bs-container">
		<div class="bs-neu bs-card-pad" style="padding:clamp(26px, 4vw, 44px);" data-reveal>
			<div style="text-align:center;max-width:62ch;margin:0 auto 24px;">
				<span class="bs-kicker">RETRO LOUNGE • ANTRENMAN SONRASI MOLA</span>
				<h2 class="bs-h2">Kulüp İçi <span class="bs-serif-italic">Retro NES Tenis</span></h2>
				<p class="bs-lead" style="font-size:0.94rem;margin:0 auto;">
					Recovery ve Fit Kafe molanızda tarayıcı üzerinden doğrudan klasik NES Tenis oynayın.
				</p>
			</div>
			<?php echo do_shortcode( '[nes_tennis]' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</div>
	</div>
</section>

<?php get_footer(); ?>
