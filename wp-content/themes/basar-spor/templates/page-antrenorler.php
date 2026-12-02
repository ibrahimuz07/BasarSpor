<?php
/**
 * Template Name: Antrenörler
 */
get_header();

$trainers = bs_get_cpt_items( 'bs_trainer' );
$days_map = array( 'Pzt', 'Sal', 'Çar', 'Per', 'Cum', 'Cmt' );
?>

<section class="bs-section" style="padding-bottom:28px;">
	<div class="bs-container">
		<span class="bs-kicker">ANTRENÖR KADROSU • SERTİFİKA &amp; ONLİNE TAKVİM</span>
		<h1 class="bs-h1">Uzmanlık, Özgeçmiş, Belgeler ve <span class="bs-serif-italic">Online Takvim</span></h1>
		<p class="bs-lead">
			Her antrenörümüzün kim olduğunu, uzmanlık alanını, akademik özgeçmişini, doğrulanmış sertifika ve belgelerini inceleyin; canlı online takvimden doğrudan müsait saatinizi seçin.
		</p>
	</div>
</section>

<section class="bs-section" style="padding-top:16px;">
	<div class="bs-container" style="display:flex;flex-direction:column;gap:32px;">
		<?php foreach ( $trainers as $idx => $tr ) : ?>
			<?php
			$spec     = get_post_meta( $tr->ID, '_bs_specialty', true );
			$exp      = get_post_meta( $tr->ID, '_bs_experience_years', true );
			$edu      = get_post_meta( $tr->ID, '_bs_education', true );
			$rate     = (float) get_post_meta( $tr->ID, '_bs_session_rate', true );
			$certs    = json_decode( (string) get_post_meta( $tr->ID, '_bs_certifications', true ), true );
			$schedule = json_decode( (string) get_post_meta( $tr->ID, '_bs_weekly_schedule', true ), true );
			$fallback = 'trainer-' . ( ( $idx % 4 ) + 1 ) . '.jpg';
			?>
			<article id="trainer-<?php echo esc_attr( $tr->ID ); ?>" class="bs-neu bs-card-pad bs-cta-split" style="padding:28px;">
				<div>
					<img src="<?php echo esc_url( bs_get_image_for_post( $tr->ID, $fallback ) ); ?>" alt="<?php echo esc_attr( $tr->post_title ); ?>" style="width:100%;height:380px;object-fit:cover;object-position:center 18%;border-radius:18px;">
					<div class="bs-neu-inset" style="padding:16px;margin-top:14px;">
						<div style="display:flex;justify-content:space-between;align-items:center;">
							<span style="color:var(--text-muted);font-size:0.84rem;">Bireysel Seans Ücreti</span>
							<strong style="color:var(--gold-soft);font-size:1.25rem;">₺<?php echo esc_html( number_format_i18n( $rate, 0 ) ); ?></strong>
						</div>
						<div style="font-size:0.8rem;color:var(--text-muted);margin-top:4px;">Eğitim: <?php echo esc_html( $edu ); ?></div>
					</div>
				</div>

				<div>
					<div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px;">
						<span class="bs-pill"><?php echo esc_html( $exp ); ?> Yıl Deneyim</span>
						<span class="bs-pill" style="color:var(--emerald);"><span class="bs-pulse-dot"></span> Online Takvim Aktif</span>
					</div>
					<h2 class="bs-h2" style="margin-top:12px;margin-bottom:4px;"><?php echo esc_html( $tr->post_title ); ?></h2>
					<p style="color:var(--gold);font-weight:600;margin:0 0 12px;"><?php echo esc_html( $spec ); ?></p>

					<h3 class="bs-h3" style="font-size:0.95rem;color:var(--gold-soft);">Özgeçmiş &amp; Koçluk Yaklaşımı</h3>
					<p style="color:var(--text-muted);font-size:0.92rem;margin:0 0 14px;"><?php echo esc_html( $tr->post_content ); ?></p>

					<h3 class="bs-h3" style="font-size:0.95rem;color:var(--gold-soft);">Sertifika ve Belgeler (İncelemek İçin Tıklayın)</h3>
					<div class="bs-cert-pills">
						<?php if ( is_array( $certs ) ) : ?>
							<?php foreach ( $certs as $c ) : ?>
								<button type="button" class="bs-cert-pill"
									data-title="<?php echo esc_attr( $c['title'] ?? '' ); ?>"
									data-issuer="<?php echo esc_attr( $c['issuer'] ?? '' ); ?>"
									data-code="<?php echo esc_attr( $c['code'] ?? '' ); ?>"
									data-year="<?php echo esc_attr( $c['year'] ?? '' ); ?>"
									data-desc="<?php echo esc_attr( $c['desc'] ?? '' ); ?>">
									📜 <?php echo esc_html( $c['title'] ?? 'Belge' ); ?> (<?php echo esc_html( $c['year'] ?? '' ); ?>)
								</button>
							<?php endforeach; ?>
						<?php endif; ?>
					</div>

					<h3 class="bs-h3" style="font-size:0.95rem;color:var(--gold-soft);margin-top:18px;">Haftalık Online Takvim</h3>
					<div class="bs-neu-inset" style="padding:16px;">
						<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(130px,1fr));gap:12px;">
							<?php foreach ( $days_map as $d ) : ?>
								<?php $slots = ( is_array( $schedule ) && isset( $schedule[ $d ] ) ) ? $schedule[ $d ] : array( '09:00', '14:00', '18:00' ); ?>
								<div>
									<strong style="font-size:0.8rem;color:var(--gold);display:block;margin-bottom:6px;"><?php echo esc_html( $d ); ?></strong>
									<div style="display:flex;flex-wrap:wrap;gap:6px;">
										<?php foreach ( $slots as $sl ) : ?>
											<a href="<?php echo esc_url( bs_page_url( 'rezervasyon' ) . '?mode=pt_individual&trainer_id=' . $tr->ID . '&time=' . rawurlencode( $sl ) ); ?>"
												data-transition-link
												class="bs-slot-btn"
												data-slot-key="trainer-<?php echo esc_attr( $tr->ID . '-' . $d . '-' . $sl ); ?>">
												<?php echo esc_html( $sl ); ?>
											</a>
										<?php endforeach; ?>
									</div>
								</div>
							<?php endforeach; ?>
						</div>
					</div>

					<div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:18px;">
						<a href="<?php echo esc_url( bs_page_url( 'rezervasyon' ) . '?mode=pt_individual&trainer_id=' . $tr->ID ); ?>" data-transition-link class="bs-btn bs-btn-gold bs-btn-sm">Bu Antrenörden Randevu Al</a>
						<a href="<?php echo esc_url( bs_page_url( 'rezervasyon' ) . '?mode=combo_stay_pt&trainer_id=' . $tr->ID ); ?>" data-transition-link class="bs-btn bs-btn-sm">Antrenör + Konaklama Paketi</a>
					</div>
				</div>
			</article>
		<?php endforeach; ?>
	</div>
</section>

<?php get_footer(); ?>
