<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$telemetry = class_exists( 'BS_Database' ) ? BS_Database::get_telemetry() : array(
	'gym_occupancy_pct'  => 46,
	'cafe_free_tables'   => 9,
	'parking_free_spots' => 27,
	'rooms_available'    => 9,
	'active_trainers'    => 4,
);
$current_user_id = get_current_user_id();
$unread_count    = ( $current_user_id && class_exists( 'BS_Notifications' ) ) ? BS_Notifications::get_unread_count( $current_user_id ) : 0;
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="theme-color" content="#13161C" id="bs-meta-theme-color">
	<script>
	try {
		if (localStorage.getItem('basarSporTheme') === 'light') {
			document.documentElement.classList.add('bs-theme-light');
		}
	} catch (e) {}
	</script>
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a href="#bs-main-content" class="bs-skip-link">Ana İçeriğe Atla</a>

<!-- Website Page Transition Curtain -->
<div class="bs-page-transition" id="bs-page-transition" aria-hidden="true">
	<div class="bs-transition-crest">
		<?php echo bs_logo_svg( false ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<span>BAŞAR SPOR</span>
	</div>
</div>

<div class="bs-scroll-progress" id="bs-scroll-progress" aria-hidden="true"></div>
<div class="bs-reading-guide" id="bs-reading-guide" aria-hidden="true"></div>

<!-- Gerçek Zamanlı Görüntüleme & Telemetri Bandı -->
<div class="bs-telemetry-bar" role="region" aria-label="Canlı Tesis Durumu">
	<div class="bs-container bs-telemetry-inner">
		<div class="bs-telemetry-metrics" aria-live="polite">
			<span class="bs-tel-chip">
				<span class="bs-pulse-dot"></span>
				Ana Salon Doluluk: <strong id="tel-gym-occ">%<?php echo esc_html( $telemetry['gym_occupancy_pct'] ); ?></strong>
			</span>
			<span class="bs-tel-chip">
				Fit Kafe Boş Masa: <strong id="tel-cafe-tables"><?php echo esc_html( $telemetry['cafe_free_tables'] ); ?></strong>
			</span>
			<span class="bs-tel-chip">
				Konaklama Müsait Süit: <strong id="tel-rooms-free"><?php echo esc_html( $telemetry['rooms_available'] ); ?></strong>
			</span>
			<span class="bs-tel-chip">
				Kapalı Otopark Boş: <strong id="tel-parking-free"><?php echo esc_html( $telemetry['parking_free_spots'] ); ?></strong>
			</span>
		</div>
		<div class="bs-collab-pill" title="Eşzamanlı bağlı oturum sayısı">
			<span class="bs-pulse-dot"></span>
			<span>Canlı İzleyici: <strong id="tel-live-viewers">1</strong></span>
		</div>
	</div>
</div>

<!-- Sticky Dark Luxury Neumorphic Header -->
<header class="bs-header" role="banner">
	<div class="bs-container bs-header-inner">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="bs-logo-link" data-transition-link aria-label="Başar Spor Ana Sayfa">
			<?php echo bs_logo_svg( true ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</a>

		<nav class="bs-nav" aria-label="Ana Gezinme Menüsü">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" data-transition-link class="<?php echo is_front_page() ? 'is-current' : ''; ?>">Ana Sayfa</a>
			<a href="<?php echo esc_url( bs_page_url( 'pt-ve-dersler' ) ); ?>" data-transition-link class="<?php echo is_page( 'pt-ve-dersler' ) ? 'is-current' : ''; ?>">PT &amp; Dersler</a>
			<a href="<?php echo esc_url( bs_page_url( 'antrenorler' ) ); ?>" data-transition-link class="<?php echo is_page( 'antrenorler' ) ? 'is-current' : ''; ?>">Antrenörler</a>
			<a href="<?php echo esc_url( bs_page_url( 'salon-ve-konaklama' ) ); ?>" data-transition-link class="<?php echo is_page( 'salon-ve-konaklama' ) ? 'is-current' : ''; ?>">Salon &amp; Konaklama</a>
			<a href="<?php echo esc_url( bs_page_url( 'tesis-olanaklari' ) ); ?>" data-transition-link class="<?php echo is_page( 'tesis-olanaklari' ) ? 'is-current' : ''; ?>">Tesis &amp; Kafe</a>
			<a href="<?php echo esc_url( bs_page_url( 'rezervasyon' ) ); ?>" data-transition-link class="<?php echo is_page( 'rezervasyon' ) ? 'is-current' : ''; ?>">Rezervasyon</a>
		</nav>

		<div class="bs-header-actions">
			<!-- Tema Modu Değiştirici (Koyu Lüks / Aydınlık Lüks) -->
			<button type="button" class="bs-icon-btn bs-theme-toggle-btn" id="bs-theme-toggle" aria-label="Aydınlık / Koyu Lüks Tema Değiştir" title="Aydınlık / Koyu Lüks Tema">
				<svg class="bs-icon-sun" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
					<circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M4.93 4.93l1.41 1.41m11.32 11.32 1.41 1.41M2 12h2m16 0h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/>
				</svg>
				<svg class="bs-icon-moon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
					<path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>
				</svg>
			</button>

			<!-- Bildirim Zil Merkezi -->
			<div class="bs-notif-wrapper">
				<button type="button" class="bs-icon-btn" id="bs-notif-toggle" aria-label="Bildirim Merkezi" aria-expanded="false">
					<svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
						<path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
						<path d="M13.73 21a2 2 0 0 1-3.46 0"/>
					</svg>
					<span class="bs-notif-badge" id="bs-notif-badge" <?php echo $unread_count ? '' : 'hidden'; ?>><?php echo esc_html( $unread_count ); ?></span>
				</button>

				<div class="bs-neu bs-notif-drawer" id="bs-notif-drawer" role="region" aria-label="Bildirimler">
					<div style="display:flex;justify-content:space-between;align-items:center;">
						<strong style="color:var(--gold-soft);">Bildirim Merkezi</strong>
						<?php if ( is_user_logged_in() ) : ?>
							<button type="button" class="bs-btn bs-btn-sm" id="bs-mark-all-read">Tümünü Oku</button>
						<?php endif; ?>
					</div>
					<ul class="bs-notif-list" id="bs-notif-list" aria-live="polite">
						<?php if ( ! is_user_logged_in() ) : ?>
							<li class="bs-notif-item">Randevu oluşturma, iptal ve yaklaşan tarih bildirimlerini almak için <a href="<?php echo esc_url( bs_page_url( 'uyelik-giris' ) ); ?>" style="color:var(--gold);text-decoration:underline;">giriş yapın</a>.</li>
						<?php else : ?>
							<li class="bs-notif-item">Bildirimler yükleniyor...</li>
						<?php endif; ?>
					</ul>
				</div>
			</div>

			<?php if ( is_user_logged_in() ) : ?>
				<a href="<?php echo esc_url( bs_page_url( 'hesabim' ) ); ?>" data-transition-link class="bs-btn bs-btn-sm bs-hide-sm">Hesabım</a>
			<?php else : ?>
				<a href="<?php echo esc_url( bs_page_url( 'uyelik-giris' ) ); ?>" data-transition-link class="bs-btn bs-btn-sm bs-hide-sm">Giriş / Kayıt</a>
			<?php endif; ?>

			<a href="<?php echo esc_url( bs_page_url( 'rezervasyon' ) ); ?>" data-transition-link class="bs-btn bs-btn-gold bs-btn-sm bs-hide-sm">Tek Seferde Al</a>

			<button type="button" class="bs-icon-btn bs-mobile-toggle" id="bs-mobile-toggle" aria-label="Mobil Menüyü Aç" aria-expanded="false">
				<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
					<line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/>
				</svg>
			</button>
		</div>
	</div>

	<div class="bs-container bs-mobile-nav" id="bs-mobile-nav" aria-label="Mobil Menü">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" data-transition-link>Ana Sayfa</a>
		<a href="<?php echo esc_url( bs_page_url( 'pt-ve-dersler' ) ); ?>" data-transition-link>PT Eğitmenler &amp; Dersler</a>
		<a href="<?php echo esc_url( bs_page_url( 'antrenorler' ) ); ?>" data-transition-link>Antrenörler &amp; Online Takvim</a>
		<a href="<?php echo esc_url( bs_page_url( 'salon-ve-konaklama' ) ); ?>" data-transition-link>Salonlar &amp; Konaklama Katı</a>
		<a href="<?php echo esc_url( bs_page_url( 'tesis-olanaklari' ) ); ?>" data-transition-link>Tesis Olanakları &amp; Fit Kafe</a>
		<a href="<?php echo esc_url( bs_page_url( 'rezervasyon' ) ); ?>" data-transition-link>Tek Seferde Kombine Rezervasyon</a>
		<a href="<?php echo esc_url( bs_page_url( 'erisebilirlik' ) ); ?>" data-transition-link>Erişilebilirlik Merkezi</a>
		<?php if ( is_user_logged_in() ) : ?>
			<a href="<?php echo esc_url( bs_page_url( 'hesabim' ) ); ?>" data-transition-link style="color:var(--gold-soft);">Hesabım &amp; Bildirimlerim</a>
		<?php else : ?>
			<a href="<?php echo esc_url( bs_page_url( 'uyelik-giris' ) ); ?>" data-transition-link style="color:var(--gold-soft);">Giriş Yap / Kayıt Ol</a>
		<?php endif; ?>
	</div>
</header>

<main id="bs-main-content" tabindex="-1">
