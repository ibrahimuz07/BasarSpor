<?php
/**
 * Template Name: PT Eğitmenler & Dersler
 */
get_header();

$programs = bs_get_cpt_items( 'bs_program' );
$trainers = bs_get_cpt_items( 'bs_trainer' );
$img_base = get_template_directory_uri() . '/assets/images/';
?>

<section class="bs-section" style="padding-bottom:32px;">
	<div class="bs-container">
		<span class="bs-kicker">PT EĞİTMENLER • BİREYSEL &amp; GRUPSAL ANTRENMAN</span>
		<h1 class="bs-h1">PT Paketleri, Seans Ücretleri &amp; <span class="bs-serif-italic">Eğitim Kapsamları</span></h1>
		<p class="bs-lead">
			İster birebir kişisel koçluk (1-on-1 PT), ister enerjik butik grup antrenmanları seçin. Her programın seans ücreti, eğitim günleri, kapsam içeriği ve eğitmen seçimi şeffaf biçimde sunulur.
		</p>

		<div style="margin-top:24px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:14px;">
			<div class="bs-seg-tabs" role="tablist" aria-label="Antrenman Türü Filtresi">
				<button type="button" class="bs-seg-tab is-active" data-prog-filter="all">Tümü</button>
				<button type="button" class="bs-seg-tab" data-prog-filter="bireysel">Bireysel Antrenman (PT)</button>
				<button type="button" class="bs-seg-tab" data-prog-filter="grupsal">Grupsal Antrenman</button>
			</div>
			<a href="<?php echo esc_url( bs_page_url( 'rezervasyon' ) . '?mode=combo_stay_pt' ); ?>" data-transition-link class="bs-btn bs-btn-gold">
				Konaklama + Ders Tek Seferde Al (%12 İndirim)
			</a>
		</div>
	</div>
</section>

<section class="bs-section" style="padding-top:20px;">
	<div class="bs-container">
		<div class="bs-grid-3" id="bs-programs-grid">
			<?php foreach ( $programs as $prog ) : ?>
				<?php
				$mode     = get_post_meta( $prog->ID, '_bs_mode', true );
				$price    = (float) get_post_meta( $prog->ID, '_bs_price', true );
				$sessions = get_post_meta( $prog->ID, '_bs_sessions', true );
				$duration = get_post_meta( $prog->ID, '_bs_duration', true );
				$days     = get_post_meta( $prog->ID, '_bs_days', true );
				$slots    = get_post_meta( $prog->ID, '_bs_time_slots', true );
				$level    = get_post_meta( $prog->ID, '_bs_level', true );
				$cap      = get_post_meta( $prog->ID, '_bs_capacity', true );
				$scope    = array_filter( explode( "\n", (string) get_post_meta( $prog->ID, '_bs_scope_items', true ) ) );
				$book_mode = ( 'grupsal' === $mode ) ? 'pt_group' : 'pt_individual';
				$per_sess = ( (int) $sessions > 0 ) ? round( $price / (int) $sessions ) : $price;
				?>
				<article class="bs-neu bs-neu-interactive bs-card-pad" data-program-card data-mode="<?php echo esc_attr( $mode ); ?>" style="display:flex;flex-direction:column;">
					<div style="display:flex;justify-content:space-between;align-items:center;gap:8px;margin-bottom:10px;">
						<span class="bs-pill"><?php echo 'grupsal' === $mode ? 'Grupsal Antrenman' : 'Bireysel PT'; ?></span>
						<span style="font-size:0.78rem;color:var(--gold);font-weight:600;"><?php echo esc_html( $level ); ?></span>
					</div>

					<h2 class="bs-h3"><?php echo esc_html( $prog->post_title ); ?></h2>
					<p style="font-size:0.88rem;color:var(--text-muted);margin:0 0 14px;"><?php echo esc_html( $prog->post_content ); ?></p>

					<div class="bs-neu-inset" style="padding:14px;margin-bottom:14px;">
						<div style="display:flex;justify-content:space-between;align-items:baseline;">
							<span class="bs-price-tag">₺<?php echo esc_html( number_format_i18n( $price, 0 ) ); ?></span>
							<small style="color:var(--text-muted);">Seans başı ~₺<?php echo esc_html( number_format_i18n( $per_sess, 0 ) ); ?></small>
						</div>
						<div style="font-size:0.8rem;color:var(--text-muted);margin-top:6px;">
							<strong><?php echo esc_html( $sessions ); ?> Seans</strong> • <?php echo esc_html( $duration ); ?> • Kontenjan: <?php echo esc_html( $cap ); ?> Kişi
						</div>
					</div>

					<div style="font-size:0.82rem;margin-bottom:10px;">
						<strong style="color:var(--gold-soft);display:block;">Eğitim Günleri &amp; Saatleri:</strong>
						<span style="color:var(--text-muted);"><?php echo esc_html( $days ); ?> (<?php echo esc_html( $slots ); ?>)</span>
					</div>

					<strong style="font-size:0.82rem;color:var(--gold-soft);">Eğitim Detayı ve Kapsam:</strong>
					<ul class="bs-feature-list" style="margin-top:8px;">
						<?php foreach ( $scope as $line ) : ?>
							<li><?php echo esc_html( trim( $line ) ); ?></li>
						<?php endforeach; ?>
					</ul>

					<!-- Doğrudan Antrenör Seçimi -->
					<div style="margin-top:auto;padding-top:14px;">
						<label style="font-size:0.78rem;color:var(--text-muted);display:block;margin-bottom:6px;">Antrenör Seçimi:</label>
						<select class="bs-select bs-prog-trainer-sel" style="padding:9px 12px;font-size:0.84rem;margin-bottom:12px;">
							<?php foreach ( $trainers as $tr ) : ?>
								<option value="<?php echo esc_attr( $tr->ID ); ?>"><?php echo esc_html( $tr->post_title . ' — ' . get_post_meta( $tr->ID, '_bs_specialty', true ) ); ?></option>
							<?php endforeach; ?>
						</select>
						<div style="display:flex;gap:8px;">
							<a href="<?php echo esc_url( bs_page_url( 'rezervasyon' ) . '?mode=' . $book_mode . '&program_id=' . $prog->ID ); ?>" data-program-book data-base-url="<?php echo esc_url( bs_page_url( 'rezervasyon' ) . '?mode=' . $book_mode . '&program_id=' . $prog->ID ); ?>" data-transition-link class="bs-btn bs-btn-gold bs-btn-sm" style="flex:1;">Online Randevu</a>
							<a href="<?php echo esc_url( bs_page_url( 'rezervasyon' ) . '?mode=combo_stay_pt&program_id=' . $prog->ID ); ?>" data-program-combo data-base-url="<?php echo esc_url( bs_page_url( 'rezervasyon' ) . '?mode=combo_stay_pt&program_id=' . $prog->ID ); ?>" data-transition-link class="bs-btn bs-btn-sm">+ Konaklama</a>
						</div>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- Haftalık Eğitim Günleri & Kapsam Tablosu -->
<section class="bs-section" style="padding-top:20px;">
	<div class="bs-container">
		<div class="bs-neu bs-card-pad">
			<span class="bs-kicker">HAFTALIK PROGRAM TAKVİMİ</span>
			<h2 class="bs-h2" style="margin-bottom:18px;">Günlere Göre Eğitim İçeriği ve Saatler</h2>
			<div class="bs-table-scroll-hint" aria-hidden="true">
				<span>Tabloyu sağa kaydırarak tüm günleri görebilirsiniz</span>
				<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
			</div>
			<div style="overflow-x:auto;">
				<table style="width:100%;border-collapse:collapse;min-width:640px;">
					<thead>
						<tr style="border-bottom:1px solid var(--border-hover);color:var(--gold-soft);text-align:left;font-size:0.84rem;">
							<th style="padding:12px;">Günler</th>
							<th style="padding:12px;">Bireysel PT Saatleri</th>
							<th style="padding:12px;">Grupsal Ders &amp; İçerik</th>
							<th style="padding:12px;">Salon / Stüdyo</th>
						</tr>
					</thead>
					<tbody style="font-size:0.88rem;color:var(--text-muted);">
						<tr style="border-bottom:1px solid rgba(255,255,255,0.05);">
							<td style="padding:12px;color:var(--text-main);font-weight:600;">Pazartesi – Çarşamba</td>
							<td style="padding:12px;">07:00 – 21:00 (Esnek)</td>
							<td style="padding:12px;">09:00 Reformer Core • 18:30 Athletic HIIT</td>
							<td style="padding:12px;">Reformer Stüdyo &amp; Ana Salon</td>
						</tr>
						<tr style="border-bottom:1px solid rgba(255,255,255,0.05);">
							<td style="padding:12px;color:var(--text-main);font-weight:600;">Salı – Perşembe</td>
							<td style="padding:12px;">07:00 – 21:00 (Esnek)</td>
							<td style="padding:12px;">10:00 Postür Mobilite • 19:00 Strength Club</td>
							<td style="padding:12px;">Fonksiyonel Arena</td>
						</tr>
						<tr>
							<td style="padding:12px;color:var(--text-main);font-weight:600;">Cuma – Pazar</td>
							<td style="padding:12px;">08:00 – 20:00 (Kamp &amp; PT)</td>
							<td style="padding:12px;">11:00 Recovery Breath &amp; Stretch • 16:00 Metabolic</td>
							<td style="padding:12px;">VIP PT Box &amp; Konaklama Kampı</td>
						</tr>
					</tbody>
				</table>
			</div>
		</div>
	</div>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
	const tabs = document.querySelectorAll('[data-prog-filter]');
	const cards = document.querySelectorAll('[data-program-card]');
	tabs.forEach(tab => {
		tab.addEventListener('click', () => {
			tabs.forEach(t => t.classList.remove('is-active'));
			tab.classList.add('is-active');
			const f = tab.dataset.progFilter;
			cards.forEach(c => {
				c.style.display = (f === 'all' || c.dataset.mode === f) ? 'flex' : 'none';
			});
		});
	});
	cards.forEach(card => {
		const sel = card.querySelector('.bs-prog-trainer-sel');
		const b1 = card.querySelector('[data-program-book]');
		const b2 = card.querySelector('[data-program-combo]');
		const updateLinks = () => {
			if (!sel) return;
			if (b1) b1.href = `${b1.dataset.baseUrl}&trainer_id=${sel.value}`;
			if (b2) b2.href = `${b2.dataset.baseUrl}&trainer_id=${sel.value}`;
		};
		sel?.addEventListener('change', updateLinks);
		updateLinks();
	});
});
</script>

<?php get_footer(); ?>
