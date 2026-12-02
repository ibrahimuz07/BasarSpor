<?php
/**
 * Template Name: Üyelik Giriş & Kayıt
 */
nocache_headers();
get_header();
$current_user = wp_get_current_user();
?>

<section class="bs-section">
	<div class="bs-container" style="max-width:960px;">
		<?php if ( is_user_logged_in() && $current_user && $current_user->ID ) : ?>
			<div class="bs-neu" style="padding:16px 22px;border-radius:16px;margin-bottom:28px;border-left:4px solid var(--gold);display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:14px;">
				<div>
					<span style="font-size:0.78rem;letter-spacing:0.12em;text-transform:uppercase;color:var(--gold);font-weight:700;display:block;">Aktif Oturum</span>
					<strong style="font-size:1.05rem;color:var(--text-main);"><?php echo esc_html( $current_user->display_name ); ?></strong>
					<span style="font-size:0.86rem;color:var(--text-muted);display:block;margin-top:2px;">
						Farklı bir hesapla (örneğin kayıtlı üye <code>ibrahim</code>) giriş yapmak için aşağıdaki formu kullanabilirsiniz; mevcut oturumunuz otomatik kapatılarak yeni hesaba geçilir.
					</span>
				</div>
				<div style="display:flex;gap:10px;">
					<a href="<?php echo esc_url( bs_page_url( 'hesabim' ) ); ?>" class="bs-btn bs-btn-sm bs-btn-gold">Hesabım Paneli</a>
					<a href="<?php echo esc_url( wp_logout_url( bs_page_url( 'uyelik-giris' ) ) ); ?>" class="bs-btn bs-btn-sm">Çıkış Yap</a>
				</div>
			</div>
		<?php endif; ?>

		<div style="text-align:center;margin-bottom:30px;">
			<span class="bs-kicker">ÜYELİK İŞLEMLERİ • GİRİŞ &amp; KAYIT</span>
			<h1 class="bs-h1">Başar Spor <span class="bs-serif-italic">Üye Kapısı</span></h1>
			<p class="bs-lead" style="margin-inline:auto;">
				Giriş yaparak bireysel/grupsal PT randevularınızı yönetebilir, konaklama + ders kombine rezervasyonlarınızı takip edebilir ve yaklaşan randevu bildirimlerini alabilirsiniz.
			</p>
		</div>

		<div class="bs-grid-2" style="align-items:start;">
			<!-- Giriş Yap -->
			<section class="bs-neu bs-card-pad">
				<span class="bs-kicker">MEVCUT ÜYE</span>
				<h2 class="bs-h2" style="font-size:1.6rem;">Giriş Yap</h2>
				<form id="bs-login-form" style="display:flex;flex-direction:column;gap:14px;margin-top:18px;" novalidate>
					<div>
						<label for="login-user" style="display:block;font-size:0.82rem;color:var(--text-muted);margin-bottom:6px;">Kullanıcı Adı veya E-Posta</label>
						<input type="text" id="login-user" name="username" class="bs-input" required placeholder="kullaniciadi veya mail">
					</div>
					<div>
						<label for="login-pass" style="display:block;font-size:0.82rem;color:var(--text-muted);margin-bottom:6px;">Şifre</label>
						<div style="display:flex;gap:8px;">
							<input type="password" id="login-pass" name="password" class="bs-input" required placeholder="••••">
							<button type="button" class="bs-btn bs-btn-sm" onclick="const p=document.getElementById('login-pass');p.type=p.type==='password'?'text':'password';">Göster</button>
						</div>
					</div>
					<label style="display:flex;align-items:center;gap:8px;font-size:0.86rem;color:var(--text-muted);">
						<input type="checkbox" name="remember" value="1" checked> Beni hatırla
					</label>
					<button type="submit" class="bs-btn bs-btn-gold">Giriş Yap</button>
					<div id="bs-login-msg" style="font-size:0.88rem;" aria-live="polite"></div>
				</form>
			</section>

			<!-- Kayıt Ol -->
			<section class="bs-neu bs-card-pad">
				<span class="bs-kicker">YENİ ÜYELİK</span>
				<h2 class="bs-h2" style="font-size:1.6rem;">Kayıt Ol</h2>
				<form id="bs-register-form" style="display:flex;flex-direction:column;gap:14px;margin-top:18px;" novalidate>
					<div>
						<label for="reg-name" style="display:block;font-size:0.82rem;color:var(--text-muted);margin-bottom:6px;">Ad Soyad</label>
						<input type="text" id="reg-name" name="full_name" class="bs-input" required placeholder="Ad Soyad">
					</div>
					<div class="bs-grid-2" style="gap:12px;">
						<div>
							<label for="reg-user" style="display:block;font-size:0.82rem;color:var(--text-muted);margin-bottom:6px;">Kullanıcı Adı</label>
							<input type="text" id="reg-user" name="username" class="bs-input" required placeholder="kullanici_adi">
						</div>
						<div>
							<label for="reg-phone" style="display:block;font-size:0.82rem;color:var(--text-muted);margin-bottom:6px;">Telefon</label>
							<input type="tel" id="reg-phone" name="phone" class="bs-input" placeholder="05XX...">
						</div>
					</div>
					<div>
						<label for="reg-email" style="display:block;font-size:0.82rem;color:var(--text-muted);margin-bottom:6px;">E-Posta</label>
						<input type="email" id="reg-email" name="email" class="bs-input" required placeholder="ornek@mail.com">
					</div>
					<div>
						<label for="reg-pass" style="display:block;font-size:0.82rem;color:var(--text-muted);margin-bottom:6px;">Şifre</label>
						<input type="password" id="reg-pass" name="password" class="bs-input" required placeholder="En az 4 karakter">
					</div>
					<button type="submit" class="bs-btn">Hesap Oluştur &amp; Katıl</button>
					<div id="bs-register-msg" style="font-size:0.88rem;" aria-live="polite"></div>
				</form>
			</section>
		</div>
	</div>
</section>

<?php get_footer(); ?>
