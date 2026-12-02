<?php
/**
 * Template Name: Erişilebilirlik İşlemleri
 */
get_header();
?>

<section class="bs-section">
	<div class="bs-container" style="max-width:1020px;">
		<span class="bs-kicker">ERİŞİLEBİLİRLİK İŞLEMLERİ • WCAG 2.1 AA/AAA</span>
		<h1 class="bs-h1">Herkes İçin <span class="bs-serif-italic">Erişilebilir</span> Spor Deneyimi</h1>
		<p class="bs-lead">
			Başar Spor web sitesi; görme, hareket, okuma veya bilişsel farklılıkları bulunan tüm kullanıcılar için klavye navigasyonu, ekran okuyucu uyumu ve canlı erişilebilirlik araç çubuğu ile geliştirilmiştir.
		</p>

		<div class="bs-neu bs-card-pad" style="margin-top:28px;">
			<h2 class="bs-h3" style="color:var(--gold-soft);">Hızlı Erişilebilirlik Kontrolleri</h2>
			<p style="font-size:0.9rem;color:var(--text-muted);">
				Sağ alt köşedeki erişilebilirlik simgesine tıklayarak veya klavyenizden <code>Alt + E</code> tuşlarına basarak bu kontrolleri sitenin her sayfasında açabilirsiniz.
			</p>
			<div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:14px;">
				<button type="button" class="bs-btn bs-btn-gold" onclick="document.getElementById('bs-a11y-fab').click();">Erişilebilirlik Panelini Aç / Kapat</button>
				<button type="button" class="bs-btn" onclick="document.getElementById('bs-font-inc').click();">Yazıyı Büyüt (A+)</button>
				<button type="button" class="bs-btn" onclick="document.querySelector('[data-a11y-key=contrast]').click();">Yüksek Kontrast Modu</button>
				<button type="button" class="bs-btn" onclick="document.querySelector('[data-a11y-key=reduceMotion]').click();">Animasyonları Durdur</button>
			</div>
		</div>

		<div class="bs-grid-2" style="margin-top:26px;">
			<div class="bs-neu bs-card-pad">
				<h3 class="bs-h3">Uygulanan Erişilebilirlik Özellikleri</h3>
				<ul class="bs-feature-list">
					<li><strong>İçeriğe Atla (Skip Link):</strong> Klavye kullanıcıları tek Tab ile gezinmeyi atlayarak ana içeriğe geçer.</li>
					<li><strong>Yazı Boyutu Ölçekleme (%85 – %130):</strong> Tüm başlık ve paragrafları bozulmadan büyütür.</li>
					<li><strong>Disleksi Dostu Mod:</strong> Harf/kelime aralığını ve satır yüksekliğini okunabilirlik için artırır.</li>
					<li><strong>Hareketi Azalt / Animasyon Durdur:</strong> Sayfa geçişi, Scrollytelling ve nabız animasyonlarını dondurur.</li>
					<li><strong>Okuma Rehberi Cetveli:</strong> İmleci takip eden yüksek görünürlüklü yatay okuma çizgisi.</li>
					<li><strong>ARIA Live Bölgeleri:</strong> Canlı doluluk, rezervasyon ve bildirimler ekran okuyuculara anlık iletilir.</li>
				</ul>
			</div>

			<div class="bs-neu bs-card-pad">
				<h3 class="bs-h3">Klavye Kısayolları</h3>
				<ul class="bs-feature-list">
					<li><code>Tab / Shift + Tab</code> — Tüm buton, form ve menüler arasında gezinme</li>
					<li><code>Alt + E</code> — Erişilebilirlik İşlemleri Panelini açma/kapama</li>
					<li><code>Esc</code> — Açık sertifika modalını, bildirim menüsünü veya paneli kapatma</li>
					<li><code>Enter / Space</code> — Seçili sekme, slot veya erişilebilirlik düğmesini etkinleştirme</li>
				</ul>
			</div>
		</div>
	</div>
</section>

<?php get_footer(); ?>
