<?php
/**
 * Template Name: Salonlar & Konaklama Katı
 */
get_header();

$halls = bs_get_cpt_items( 'bs_hall' );
$rooms = bs_get_cpt_items( 'bs_room' );
?>

<section class="bs-section" style="padding-bottom:28px;">
	<div class="bs-container">
		<span class="bs-kicker">SALON KİRALAMA &amp; ÜST KAT KONAKLAMA</span>
		<h1 class="bs-h1">Özel Salonlar ve <span class="bs-serif-italic">Recovery Konaklama</span> Katı</h1>
		<p class="bs-lead">
			Saatlik özel salon kiralamalarını inceleyin veya sporculara özel tasarlanmış konaklama katımızdaki süitleri ekstra wellness seçenekleriyle birlikte tek seferde rezerve edin.
		</p>
	</div>
</section>

<!-- SALONLAR -->
<section class="bs-section" style="padding-top:16px;">
	<div class="bs-container">
		<h2 class="bs-h2" style="margin-bottom:22px;">Kiralanabilir Özel Salonlar</h2>
		<div class="bs-grid-3">
			<?php foreach ( $halls as $idx => $hall ) : ?>
				<?php
				$area  = get_post_meta( $hall->ID, '_bs_area', true );
				$cap   = get_post_meta( $hall->ID, '_bs_capacity', true );
				$rate  = (float) get_post_meta( $hall->ID, '_bs_hourly_rate', true );
				$equip = get_post_meta( $hall->ID, '_bs_equipment', true );
				$fb    = ( 0 === $idx % 2 ) ? 'hero-salon.jpg' : 'salon-studyo.jpg';
				?>
				<article class="bs-neu bs-neu-interactive" style="overflow:hidden;display:flex;flex-direction:column;">
					<img src="<?php echo esc_url( bs_get_image_for_post( $hall->ID, $fb ) ); ?>" alt="<?php echo esc_attr( $hall->post_title ); ?>" style="width:100%;height:230px;object-fit:cover;">
					<div class="bs-card-pad" style="display:flex;flex-direction:column;flex:1;">
						<span class="bs-pill" style="align-self:flex-start;margin-bottom:10px;"><?php echo esc_html( $area ); ?> m² • Maks. <?php echo esc_html( $cap ); ?> Kişi</span>
						<h3 class="bs-h3"><?php echo esc_html( $hall->post_title ); ?></h3>
						<p style="font-size:0.88rem;color:var(--text-muted);"><?php echo esc_html( $hall->post_content ); ?></p>
						<div class="bs-neu-inset" style="padding:12px;margin:10px 0 16px;font-size:0.82rem;color:var(--text-muted);">
							<strong style="color:var(--gold-soft);display:block;margin-bottom:4px;">Salon Ekipmanları:</strong>
							<?php echo esc_html( $equip ); ?>
						</div>
						<div style="margin-top:auto;display:flex;justify-content:space-between;align-items:center;">
							<strong class="bs-price-tag" style="font-size:1.4rem;">₺<?php echo esc_html( number_format_i18n( $rate, 0 ) ); ?> <small style="font-size:0.75rem;color:var(--text-muted);">/ saat</small></strong>
							<a href="<?php echo esc_url( bs_page_url( 'rezervasyon' ) . '?mode=hall_rental&hall_id=' . $hall->ID ); ?>" data-transition-link class="bs-btn bs-btn-gold bs-btn-sm">Salon Rezerve Et</a>
						</div>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- KONAKLAMA KATI -->
<section class="bs-section" style="padding-top:20px;">
	<div class="bs-container">
		<div style="display:flex;justify-content:space-between;align-items:flex-end;flex-wrap:wrap;gap:14px;margin-bottom:22px;">
			<div>
				<span class="bs-kicker">KONAKLAMA KATI • EK SEÇENEKLER</span>
				<h2 class="bs-h2">Sporcu Süitleri &amp; Recovery Odaları</h2>
			</div>
			<span class="bs-pill" style="color:var(--emerald);"><span class="bs-pulse-dot"></span> Ders + Konaklama Tek Seferde %12 İndirimli</span>
		</div>

		<div class="bs-grid-3">
			<?php foreach ( $rooms as $room ) : ?>
				<?php
				$floor = get_post_meta( $room->ID, '_bs_floor', true );
				$cap   = get_post_meta( $room->ID, '_bs_capacity', true );
				$rate  = (float) get_post_meta( $room->ID, '_bs_nightly_rate', true );
				$feats = array_filter( explode( "\n", (string) get_post_meta( $room->ID, '_bs_recovery_features', true ) ) );
				?>
				<article class="bs-neu bs-neu-interactive" style="overflow:hidden;display:flex;flex-direction:column;">
					<img src="<?php echo esc_url( bs_get_image_for_post( $room->ID, 'konaklama-suite.jpg' ) ); ?>" alt="<?php echo esc_attr( $room->post_title ); ?>" style="width:100%;height:230px;object-fit:cover;">
					<div class="bs-card-pad" style="display:flex;flex-direction:column;flex:1;">
						<span class="bs-pill" style="align-self:flex-start;margin-bottom:10px;"><?php echo esc_html( $floor ); ?> • <?php echo esc_html( $cap ); ?> Kişilik</span>
						<h3 class="bs-h3"><?php echo esc_html( $room->post_title ); ?></h3>
						<p style="font-size:0.88rem;color:var(--text-muted);"><?php echo esc_html( $room->post_content ); ?></p>
						<ul class="bs-feature-list">
							<?php foreach ( $feats as $f ) : ?>
								<li><?php echo esc_html( trim( $f ) ); ?></li>
							<?php endforeach; ?>
						</ul>
						<div style="margin-top:auto;padding-top:14px;">
							<div style="margin-bottom:12px;">
								<strong class="bs-price-tag" style="font-size:1.5rem;">₺<?php echo esc_html( number_format_i18n( $rate, 0 ) ); ?></strong>
								<small style="color:var(--text-muted);"> / gece (+ ek opsiyonlar seçilebilir)</small>
							</div>
							<div style="display:flex;gap:8px;">
								<a href="<?php echo esc_url( bs_page_url( 'rezervasyon' ) . '?mode=combo_stay_pt&room_id=' . $room->ID ); ?>" data-transition-link class="bs-btn bs-btn-gold bs-btn-sm" style="flex:1;">Konaklama + Ders Al</a>
								<a href="<?php echo esc_url( bs_page_url( 'rezervasyon' ) . '?mode=stay_only&room_id=' . $room->ID ); ?>" data-transition-link class="bs-btn bs-btn-sm">Sadece Oda</a>
							</div>
						</div>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php get_footer(); ?>
