<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$git_url = get_option( 'bs_git_repo_url', 'https://github.com/ibrahimuz07/BasarSpor' );
$env_url = get_option( 'bs_envato_url', 'https://themeforest.net/' );
?>
</main>

<footer class="bs-footer" role="contentinfo">
	<div class="bs-container">
		<div class="bs-footer-grid">
			<div>
				<?php echo bs_logo_svg( true ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<p class="bs-lead" style="font-size:0.9rem;margin-top:14px;">
					Koyu lüks mimari, bireysel ve grupsal PT stüdyoları, sporcu konaklama katı, Fit Kafe ve gerçek zamanlı akıllı rezervasyon deneyimi tek çatı altında.
				</p>
			</div>

			<div>
				<h3 class="bs-h3" style="font-size:1rem;color:var(--gold);">Kulüp Bölümleri</h3>
				<ul class="bs-feature-list">
					<li><a href="<?php echo esc_url( bs_page_url( 'pt-ve-dersler' ) ); ?>" data-transition-link>PT Paketler &amp; Dersler</a></li>
					<li><a href="<?php echo esc_url( bs_page_url( 'antrenorler' ) ); ?>" data-transition-link>Antrenörler &amp; Sertifikalar</a></li>
					<li><a href="<?php echo esc_url( bs_page_url( 'salon-ve-konaklama' ) ); ?>" data-transition-link>Salon Kiralama &amp; Konaklama</a></li>
					<li><a href="<?php echo esc_url( bs_page_url( 'tesis-olanaklari' ) ); ?>" data-transition-link>Soyunma, Duş, Otopark &amp; Kafe</a></li>
				</ul>
			</div>

			<div>
				<h3 class="bs-h3" style="font-size:1rem;color:var(--gold);">Üyelik &amp; Erişilebilirlik</h3>
				<ul class="bs-feature-list">
					<li><a href="<?php echo esc_url( bs_page_url( 'rezervasyon' ) ); ?>" data-transition-link>Tek Seferde Kombine Al</a></li>
					<li><a href="<?php echo esc_url( bs_page_url( 'uyelik-giris' ) ); ?>" data-transition-link>Giriş Yap / Kayıt Ol</a></li>
					<li><a href="<?php echo esc_url( bs_page_url( 'hesabim' ) ); ?>" data-transition-link>Randevularım &amp; Bildirimler</a></li>
					<li><a href="<?php echo esc_url( bs_page_url( 'erisebilirlik' ) ); ?>" data-transition-link>Erişilebilirlik İşlemleri (WCAG)</a></li>
				</ul>
			</div>

			<div>
				<h3 class="bs-h3" style="font-size:1rem;color:var(--gold);">Proje &amp; Geliştirici</h3>
				<div class="bs-neu bs-card-pad" style="padding:16px;">
					<p style="margin:0 0 10px;font-size:0.84rem;color:var(--text-muted);">
						Açık kaynak kod deposu, WordPress tema paketi ve yönetim bağlantıları:
					</p>
					<div style="display:flex;gap:8px;flex-wrap:wrap;">
						<a href="<?php echo esc_url( $git_url ); ?>" target="_blank" rel="noopener noreferrer" class="bs-btn bs-btn-sm">Git Hesabı</a>
						<a href="<?php echo esc_url( $env_url ); ?>" target="_blank" rel="noopener noreferrer" class="bs-btn bs-btn-sm">Envato Market</a>
						<?php
						$admin_href = current_user_can( 'manage_options' )
							? admin_url( 'admin.php?page=basar-spor-dashboard' )
							: add_query_arg( 'bs_admin_switch', '1', wp_login_url( admin_url( 'admin.php?page=basar-spor-dashboard' ), true ) );
						?>
						<a href="<?php echo esc_url( $admin_href ); ?>" class="bs-btn bs-btn-sm bs-btn-gold">Admin Panel</a>
					</div>
				</div>
			</div>
		</div>

		<div class="bs-footer-bottom">
			<span>© <?php echo esc_html( gmdate( 'Y' ) ); ?> Başar Spor Athletic Sanctuary • Tüm Hakları Saklıdır.</span>
		</div>
	</div>
</footer>

<!-- Sertifika & Belge Önizleme Modalı -->
<div class="bs-modal-backdrop" id="bs-cert-modal" role="dialog" aria-modal="true" aria-labelledby="bs-cert-modal-title">
	<div class="bs-neu bs-modal-card">
		<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
			<span class="bs-kicker" style="margin:0;">DOĞRULANMIŞ SERTİFİKA VE BELGE</span>
			<button type="button" class="bs-icon-btn" id="bs-cert-close" aria-label="Belge penceresini kapat">✕</button>
		</div>
		<h3 class="bs-h3" id="bs-cert-modal-title">Sertifika</h3>
		<p id="bs-cert-modal-issuer" style="color:var(--gold-soft);margin:0 0 8px;"></p>
		<div class="bs-neu-inset" style="padding:18px;margin:14px 0;">
			<p id="bs-cert-modal-desc" style="margin:0;color:var(--text-muted);font-size:0.92rem;"></p>
			<div style="margin-top:12px;font-size:0.82rem;color:var(--gold);">
				Belge Kodu: <strong id="bs-cert-modal-code"></strong> • Yıl: <strong id="bs-cert-modal-year"></strong>
			</div>
		</div>
		<div style="display:flex;justify-content:flex-end;">
			<button type="button" class="bs-btn bs-btn-gold bs-btn-sm" id="bs-cert-ok">Kapat</button>
		</div>
	</div>
</div>

<!-- Canlı Toast Bildirim Alanı -->
<div class="bs-toast-stack" id="bs-toast-stack" aria-live="polite"></div>

<!-- Floating Başar AI Asistan Butonu (Alt+A) -->
<button type="button" class="bs-ai-fab" id="bs-ai-fab" aria-label="Başar AI Asistanını Aç (Alt+A)" aria-expanded="false" aria-controls="bs-ai-drawer" title="Başar AI Asistan (Alt+A)">
	<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
		<path d="M12 3l1.9 4.6L18.5 9.5l-4.6 1.9L12 16l-1.9-4.6L5.5 9.5l4.6-1.9L12 3z"/>
		<path d="M19 15l.9 2.1L22 18l-2.1.9L19 21l-.9-2.1L16 18l2.1-.9L19 15z"/>
		<path d="M5 16l.6 1.4L7 18l-1.4.6L5 20l-.6-1.4L3 18l1.4-.6L5 16z"/>
	</svg>
	<span class="bs-ai-fab-dot" aria-hidden="true"></span>
</button>

<aside class="bs-neu bs-ai-drawer" id="bs-ai-drawer" role="dialog" aria-label="Başar AI Asistan" aria-hidden="true">
	<div class="bs-ai-header">
		<div class="bs-ai-header-info">
			<span class="bs-ai-avatar" aria-hidden="true">AI</span>
			<div>
				<strong style="display:block;font-size:0.94rem;color:var(--gold-soft);line-height:1.2;">Başar AI Asistan</strong>
				<small style="display:flex;align-items:center;gap:6px;font-size:0.74rem;color:var(--text-muted);">
					<span class="bs-pulse-dot" style="width:7px;height:7px;"></span> Canlı Tesis &amp; Koçluk Rehberi
				</small>
			</div>
		</div>
		<div style="display:flex;align-items:center;gap:6px;">
			<button type="button" class="bs-btn bs-btn-sm" id="bs-ai-clear" title="Sohbeti Temizle" style="padding:5px 10px;font-size:0.74rem;">Temizle</button>
			<button type="button" class="bs-icon-btn" id="bs-ai-close" aria-label="Başar AI Asistanını Kapat" style="width:32px;height:32px;">✕</button>
		</div>
	</div>

	<div class="bs-ai-messages" id="bs-ai-messages" aria-live="polite"></div>

	<div class="bs-ai-chips" id="bs-ai-chips" aria-label="Hızlı Sorular"></div>

	<form class="bs-ai-form" id="bs-ai-form" autocomplete="off">
		<label for="bs-ai-input" class="screen-reader-text">Başar AI Asistana sorunuz</label>
		<input type="text" id="bs-ai-input" class="bs-input bs-ai-input" placeholder="Antrenör, paket veya doluluk sor..." maxlength="400">
		<button type="submit" class="bs-btn bs-btn-gold bs-btn-sm bs-ai-send" id="bs-ai-send" aria-label="Mesaj Gönder">
			<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
				<path d="M22 2L11 13"/>
				<path d="M22 2l-7 20-4-9-9-4 20-7z"/>
			</svg>
		</button>
	</form>
</aside>

<!-- Floating Erişilebilirlik İşlemleri Merkezi (Alt+E) -->
<button type="button" class="bs-a11y-fab" id="bs-a11y-fab" aria-label="Erişilebilirlik İşlemleri Panelini Aç (Alt+E)" title="Erişilebilirlik Ayarları (Alt+E)">
	<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
		<circle cx="12" cy="4.5" r="2"/>
		<path d="M4 8.5h16M12 8.5v5.5m0 0-3.5 6m3.5-6 3.5 6"/>
	</svg>
</button>

<aside class="bs-neu bs-a11y-drawer" id="bs-a11y-drawer" role="region" aria-label="Erişilebilirlik Kontrolleri">
	<div style="display:flex;justify-content:space-between;align-items:center;">
		<strong style="color:var(--gold-soft);">Erişilebilirlik Merkezi</strong>
		<button type="button" class="bs-btn bs-btn-sm" id="bs-a11y-reset">Sıfırla</button>
	</div>
	<p style="font-size:0.78rem;color:var(--text-muted);margin:6px 0 10px;">Tercihleriniz tarayıcınızda kalıcı olarak saklanır. Kısayol: <code>Alt+E</code></p>

	<div style="display:flex;gap:8px;align-items:center;margin-bottom:10px;">
		<button type="button" class="bs-btn bs-btn-sm" id="bs-font-dec" aria-label="Yazı boyutunu küçült">A-</button>
		<span id="bs-font-label" style="flex:1;text-align:center;font-size:0.84rem;font-weight:700;">%100</span>
		<button type="button" class="bs-btn bs-btn-sm" id="bs-font-inc" aria-label="Yazı boyutunu büyüt">A+</button>
	</div>

	<div class="bs-a11y-grid">
		<button type="button" class="bs-a11y-toggle" data-a11y-key="contrast">Yüksek Kontrast</button>
		<button type="button" class="bs-a11y-toggle" data-a11y-key="dyslexia">Disleksi Fontu</button>
		<button type="button" class="bs-a11y-toggle" data-a11y-key="reduceMotion">Animasyon Durdur</button>
		<button type="button" class="bs-a11y-toggle" data-a11y-key="links">Linkleri Vurgula</button>
		<button type="button" class="bs-a11y-toggle" data-a11y-key="grayscale">Gri Tonlama</button>
		<button type="button" class="bs-a11y-toggle" data-a11y-key="guide">Okuma Rehberi</button>
	</div>
	<button type="button" class="bs-btn bs-btn-sm" id="bs-a11y-theme-toggle" style="width:100%;margin-top:10px;">
		Tema: Koyu / Aydınlık Lüks Değiştir
	</button>
	<div style="margin-top:12px;text-align:center;">
		<a href="<?php echo esc_url( bs_page_url( 'erisebilirlik' ) ); ?>" data-transition-link style="font-size:0.8rem;color:var(--gold);text-decoration:underline;">Tam Erişilebilirlik Beyanı →</a>
	</div>
</aside>

<?php wp_footer(); ?>
</body>
</html>
