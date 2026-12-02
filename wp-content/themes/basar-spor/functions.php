<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'BS_THEME_VERSION', '1.2.0' );

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'gallery', 'caption', 'style', 'script' ) );
	register_nav_menus(
		array(
			'primary' => 'Başar Spor Ana Menü',
			'footer'  => 'Başar Spor Alt Menü',
		)
	);
} );

add_action( 'wp_enqueue_scripts', function () {
	$dir = get_template_directory();
	$uri = get_template_directory_uri();

	wp_enqueue_style( 'basar-spor-style', get_stylesheet_uri(), array(), (string) @filemtime( $dir . '/style.css' ) );

	wp_enqueue_script( 'bs-accessibility', $uri . '/assets/js/accessibility.js', array(), (string) @filemtime( $dir . '/assets/js/accessibility.js' ), true );
	wp_enqueue_script( 'bs-effects', $uri . '/assets/js/effects.js', array(), (string) @filemtime( $dir . '/assets/js/effects.js' ), true );
	wp_enqueue_script( 'bs-booking', $uri . '/assets/js/booking.js', array( 'bs-effects' ), (string) @filemtime( $dir . '/assets/js/booking.js' ), true );
	wp_enqueue_script( 'bs-ai-chat', $uri . '/assets/js/ai-chat.js', array( 'bs-effects' ), (string) @filemtime( $dir . '/assets/js/ai-chat.js' ), true );

	$user = wp_get_current_user();
	wp_localize_script(
		'bs-effects',
		'bsConfig',
		array(
			'restUrl'    => esc_url_raw( rest_url( 'basarspor/v1' ) ),
			'nonce'      => wp_create_nonce( 'wp_rest' ),
			'homeUrl'    => esc_url( home_url( '/' ) ),
			'isLoggedIn' => is_user_logged_in(),
			'userId'     => get_current_user_id(),
			'userName'   => $user && $user->ID ? $user->display_name : '',
			'userEmail'  => $user && $user->ID ? $user->user_email : '',
			'currentPath'=> isset( $_SERVER['REQUEST_URI'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '/',
		)
	);
} );

/**
 * Şık ve sade Başar Spor SVG Logosu
 */
function bs_logo_svg( $show_text = true ) {
	ob_start();
	?>
	<span class="bs-brand-lockup" style="display:inline-flex;align-items:center;gap:12px;">
		<svg width="42" height="42" viewBox="0 0 64 64" fill="none" aria-hidden="true" class="bs-logo-svg">
			<rect x="2" y="2" width="60" height="60" rx="17" class="bs-logo-svg-rect" stroke-width="1.8"/>
			<path d="M19 45V19H32.5C38 19 41.5 22 41.5 26.5C41.5 29.8 39.2 32 36 32.8C40 33.7 42.8 36.4 42.8 40.3C42.8 45 38.8 48 33 48H19V45Z" class="bs-logo-svg-stroke" stroke-width="2.2" stroke-linejoin="round"/>
			<path d="M15 32.5H49" class="bs-logo-svg-bar" stroke-width="1.3" stroke-linecap="round"/>
			<circle cx="48.5" cy="16.5" r="2.5" class="bs-logo-svg-dot"/>
		</svg>
		<?php if ( $show_text ) : ?>
			<span style="display:flex;flex-direction:column;line-height:1.1;">
				<strong class="bs-logo-title">BAŞAR SPOR</strong>
				<small class="bs-logo-sub">Athletic Sanctuary</small>
			</span>
		<?php endif; ?>
	</span>
	<?php
	return ob_get_clean();
}

function bs_page_url( $slug ) {
	$page = get_page_by_path( $slug );
	if ( $page ) {
		return get_permalink( $page );
	}
	return home_url( '/' . trim( $slug, '/' ) . '/' );
}

function bs_get_image_for_post( $post_id, $fallback_file = 'hero-salon.jpg' ) {
	$thumb = get_the_post_thumbnail_url( $post_id, 'large' );
	if ( $thumb ) {
		return $thumb;
	}
	return get_template_directory_uri() . '/assets/images/' . $fallback_file;
}

function bs_get_cpt_items( $post_type, $limit = -1 ) {
	return get_posts(
		array(
			'post_type'      => $post_type,
			'posts_per_page' => $limit,
			'post_status'    => 'publish',
			'orderby'        => 'menu_order date',
			'order'          => 'ASC',
		)
	);
}

function bs_get_cafe_menu() {
	return array(
		array( 'category' => 'Protein & Shake Bar', 'name' => 'Gold Isolate Whey Shake', 'kcal' => '210 kcal • 34g Protein', 'price' => 195 ),
		array( 'category' => 'Protein & Shake Bar', 'name' => 'Matcha & Kolajen Recovery Latte', 'kcal' => '135 kcal • Antioksidan', 'price' => 175 ),
		array( 'category' => 'Makro Öğünler', 'name' => 'Izgara Somon & Siyah Kinoa Bowl', 'kcal' => '490 kcal • 42g Protein', 'price' => 380 ),
		array( 'category' => 'Makro Öğünler', 'name' => 'Füme Hindi Avokado Ekşi Maya', 'kcal' => '410 kcal • 33g Protein', 'price' => 310 ),
		array( 'category' => 'Detox & Espresso', 'name' => 'Soğuk Sıkım Zencefil & Pancar Shot', 'kcal' => '65 kcal • Pre-Workout', 'price' => 125 ),
		array( 'category' => 'Detox & Espresso', 'name' => 'Single Origin Double Espresso', 'kcal' => '5 kcal • Doğal Kafein', 'price' => 110 ),
	);
}

/**
 * NES & ZIP ROM yüklemelerine Media Library üzerinde izin ver.
 */
function bs_allow_nes_rom_mimes( $mimes ) {
	$mimes['nes'] = 'application/octet-stream';
	$mimes['zip'] = 'application/zip';
	return $mimes;
}
add_filter( 'upload_mimes', 'bs_allow_nes_rom_mimes' );

function bs_check_nes_rom_filetype( $data, $file, $filename, $mimes ) {
	$ext = strtolower( pathinfo( $filename, PATHINFO_EXTENSION ) );
	if ( 'nes' === $ext ) {
		$data['ext']  = 'nes';
		$data['type'] = 'application/octet-stream';
	} elseif ( 'zip' === $ext ) {
		$data['ext']  = 'zip';
		$data['type'] = 'application/zip';
	}
	return $data;
}
add_filter( 'wp_check_filetype_and_ext', 'bs_check_nes_rom_filetype', 10, 4 );

/**
 * ROM klasöründeki (.nes / .zip) oyun dosyalarını tarar.
 * Öncelik sırası: wp-content/uploads/roms/ -> wp-content/uploads/ -> Medya Kütüphanesi (YYYY/MM/).
 */
function bs_get_nes_roms() {
	$upload_dir = wp_upload_dir();
	$base_dir   = wp_normalize_path( $upload_dir['basedir'] );
	$base_url   = untrailingslashit( $upload_dir['baseurl'] );
	$roms_dir   = $base_dir . '/roms';

	if ( ! file_exists( $roms_dir ) ) {
		wp_mkdir_p( $roms_dir );
	}

	$candidates = array_merge(
		glob( $roms_dir . '/*.nes' ) ?: array(),
		glob( $roms_dir . '/*.zip' ) ?: array(),
		glob( $base_dir . '/*.nes' ) ?: array(),
		glob( $base_dir . '/*/*/*.nes' ) ?: array()
	);

	$roms = array();
	foreach ( $candidates as $file ) {
		$norm = wp_normalize_path( $file );
		$key  = strtolower( basename( $norm ) );
		if ( isset( $roms[ $key ] ) ) {
			continue;
		}
		$rel   = str_replace( $base_dir, '', $norm );
		$label = ucwords( str_replace( array( '-', '_' ), ' ', pathinfo( $norm, PATHINFO_FILENAME ) ) );
		$roms[ $key ] = array(
			'file'  => basename( $norm ),
			'label' => $label,
			'url'   => $base_url . $rel,
		);
	}

	// Varsayılan olarak tennis.nes varsa en başa al.
	if ( isset( $roms['tennis.nes'] ) ) {
		$tennis = $roms['tennis.nes'];
		unset( $roms['tennis.nes'] );
		$roms = array_merge( array( 'tennis.nes' => $tennis ), $roms );
	}

	return array_values( $roms );
}

/**
 * [nes_tennis] Shortcode — EmulatorJS ile tarayıcı içi NES oyunu oynatıcı.
 */
function bs_nes_tennis_shortcode( $atts ) {
	$atts = shortcode_atts(
		array(
			'rom' => '',
		),
		$atts,
		'nes_tennis'
	);

	$roms       = bs_get_nes_roms();
	$rom_url    = '';
	$rom_name   = 'Tennis';
	$rom_exists = false;

	if ( ! empty( $atts['rom'] ) ) {
		$upload_dir = wp_upload_dir();
		$rom_url    = esc_url_raw( $atts['rom'] );
		$rom_name   = ucwords( str_replace( array( '-', '_' ), ' ', pathinfo( $rom_url, PATHINFO_FILENAME ) ) );
		$rom_exists = true;
		if ( 0 === strpos( $rom_url, site_url( '/wp-content/uploads/' ) ) ) {
			$rel_path   = str_replace( site_url( '/wp-content/uploads' ), '', $rom_url );
			$rom_exists = file_exists( $upload_dir['basedir'] . $rel_path );
		}
	} elseif ( ! empty( $roms ) ) {
		$rom_url    = $roms[0]['url'];
		$rom_name   = $roms[0]['label'];
		$rom_exists = true;
	}

	static $instance = 0;
	$instance++;
	$wrapper_id = 'bs-nes-wrapper-' . $instance;
	$player_id  = 'bs-nes-player-' . $instance;
	$stage_id   = 'bs-nes-stage-' . $instance;
	$start_id   = 'bs-nes-start-' . $instance;
	$overlay_id = 'bs-nes-overlay-' . $instance;
	$select_id  = 'bs-nes-select-' . $instance;
	$load_id    = 'bs-nes-load-' . $instance;
	$picker_id  = 'bs-nes-picker-' . $instance;
	$empty_id   = 'bs-nes-empty-' . $instance;

	ob_start();
	if ( 1 === $instance ) :
		?>
		<style>
			.bs-nes-wrapper {
				display: flex;
				flex-direction: column;
				align-items: center;
				gap: 14px;
				width: 100%;
			}
			.bs-nes-rom-bar {
				width: min(640px, 100%);
				padding: 10px 14px;
				display: flex;
				flex-wrap: wrap;
				align-items: center;
				justify-content: space-between;
				gap: 10px;
			}
			.bs-nes-rom-bar select {
				flex: 1 1 200px;
				padding: 8px 12px;
				font-size: 0.85rem;
			}
			.bs-nes-stage {
				width: min(640px, 100%);
				aspect-ratio: 4 / 3;
				border-radius: var(--radius-lg);
				overflow: hidden;
				border: 1px solid var(--border-subtle);
				background: #000;
				box-shadow: var(--neu-out);
				position: relative;
				touch-action: none;
				overscroll-behavior: contain;
				outline: none;
			}
			.bs-nes-stage:focus-within,
			.bs-nes-stage:focus {
				border-color: var(--focus-border, var(--gold));
			}
			.bs-nes-legend {
				width: min(640px, 100%);
				padding: 12px 14px;
				display: flex;
				flex-wrap: wrap;
				align-items: center;
				justify-content: space-between;
				gap: 10px 14px;
				font-size: 0.8rem;
				color: var(--text-muted);
				user-select: none;
				-webkit-user-select: none;
			}
			.bs-nes-dpad {
				display: inline-flex;
				align-items: center;
				gap: 6px;
			}
			.bs-nes-actions {
				display: inline-flex;
				flex-wrap: wrap;
				align-items: center;
				gap: 6px;
			}
			.bs-nes-key {
				display: inline-flex;
				align-items: center;
				justify-content: center;
				gap: 5px;
				min-width: 34px;
				height: 32px;
				padding: 0 9px;
				border-radius: 8px;
				background: var(--bg-elevated);
				border: 1px solid var(--border-subtle);
				color: var(--gold-soft);
				font-weight: 700;
				font-size: 0.78rem;
				cursor: pointer;
				touch-action: manipulation;
				user-select: none;
				-webkit-user-select: none;
				transition: transform 0.1s ease, background-color 0.15s ease, border-color 0.15s ease;
			}
			.bs-nes-key:active,
			.bs-nes-key.is-pressed {
				transform: scale(0.94);
				background: var(--gold);
				color: var(--btn-gold-text);
				border-color: var(--gold);
			}
			.bs-nes-key small {
				font-weight: 500;
				opacity: 0.85;
			}
			@media (max-width: 768px) {
				.bs-nes-legend {
					position: sticky;
					bottom: 10px;
					z-index: 60;
					background: var(--bg-surface);
					border: 1px solid var(--border-hover, var(--border-subtle));
					box-shadow: var(--neu-out);
					justify-content: center;
				}
			}
		</style>
		<?php
	endif;
	?>
	<div class="bs-nes-wrapper" id="<?php echo esc_attr( $wrapper_id ); ?>">
		<div class="bs-nes-rom-bar bs-neu-inset" aria-label="Oyun Seçici">
			<?php if ( ! empty( $roms ) ) : ?>
				<label for="<?php echo esc_attr( $select_id ); ?>" style="font-size:0.8rem;font-weight:600;color:var(--gold-soft);white-space:nowrap;">Oyun Seç:</label>
				<select id="<?php echo esc_attr( $select_id ); ?>" class="bs-select">
					<?php foreach ( $roms as $idx => $r ) : ?>
						<option value="<?php echo esc_url( $r['url'] ); ?>" data-name="<?php echo esc_attr( $r['label'] ); ?>" <?php selected( 0, $idx ); ?>>
							<?php echo esc_html( $r['label'] . ( 0 === $idx ? ' (Varsayılan)' : '' ) ); ?>
						</option>
					<?php endforeach; ?>
				</select>
				<button type="button" id="<?php echo esc_attr( $load_id ); ?>" class="bs-btn bs-btn-gold bs-btn-sm">
					Oyunu Başlat
				</button>
			<?php endif; ?>
			<label for="<?php echo esc_attr( $picker_id ); ?>" class="bs-btn bs-btn-sm" style="cursor:pointer;white-space:nowrap;">
				+ Yerel ROM Seç
			</label>
			<input type="file" id="<?php echo esc_attr( $picker_id ); ?>" accept=".nes,.zip" style="display:none;">
		</div>

		<div class="bs-nes-stage" id="<?php echo esc_attr( $stage_id ); ?>" tabindex="0">
			<div id="<?php echo esc_attr( $player_id ); ?>" style="width:100%;height:100%;"></div>
			<?php if ( $rom_exists ) : ?>
				<div id="<?php echo esc_attr( $overlay_id ); ?>" style="position:absolute;inset:0;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:14px;padding:24px;text-align:center;background:radial-gradient(circle at center, var(--bg-surface) 0%, var(--bg-void) 100%);">
					<span class="bs-kicker" style="margin:0;">NES RETRO EMÜLATÖR</span>
					<p style="margin:0;max-width:42ch;font-size:0.9rem;color:var(--text-muted);">
						Varsayılan oyun: <strong style="color:var(--gold-soft);"><?php echo esc_html( $rom_name ); ?></strong>. Yukarıdan farklı bir ROM seçebilir veya hemen başlatabilirsiniz.
					</p>
					<button type="button" id="<?php echo esc_attr( $start_id ); ?>" class="bs-btn bs-btn-gold">
						Başlat
					</button>
				</div>
			<?php else : ?>
				<div id="<?php echo esc_attr( $empty_id ); ?>" style="position:absolute;inset:0;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:14px;padding:24px;text-align:center;background:radial-gradient(circle at center, var(--bg-surface) 0%, var(--bg-void) 100%);">
					<span class="bs-kicker" style="margin:0;">ROM DOSYASI BEKLENİYOR</span>
					<p style="margin:0;max-width:44ch;font-size:0.9rem;color:var(--text-muted);">
						<code style="color:var(--gold-soft);">wp-content/uploads/roms/</code> klasöründe ROM bulunamadı. Yukarıdan bilgisayarınızdaki bir <code style="color:var(--gold-soft);">.nes</code> veya <code style="color:var(--gold-soft);">.zip</code> dosyasını seçebilirsiniz.
					</p>
				</div>
			<?php endif; ?>
		</div>

		<div class="bs-nes-legend bs-neu-inset" aria-label="Klavye ve Ekran Kontrolleri">
			<div class="bs-nes-dpad" role="group" aria-label="Yön Tuşları">
				<button type="button" class="bs-nes-key" data-key="ArrowLeft" data-code="ArrowLeft" data-keycode="37" aria-label="Sol">←</button>
				<button type="button" class="bs-nes-key" data-key="ArrowUp" data-code="ArrowUp" data-keycode="38" aria-label="Yukarı">↑</button>
				<button type="button" class="bs-nes-key" data-key="ArrowDown" data-code="ArrowDown" data-keycode="40" aria-label="Aşağı">↓</button>
				<button type="button" class="bs-nes-key" data-key="ArrowRight" data-code="ArrowRight" data-keycode="39" aria-label="Sağ">→</button>
			</div>
			<div class="bs-nes-actions" role="group" aria-label="Oyun Tuşları">
				<button type="button" class="bs-nes-key" data-key="z" data-code="KeyZ" data-keycode="90">Z <small>(B)</small></button>
				<button type="button" class="bs-nes-key" data-key="x" data-code="KeyX" data-keycode="88">X <small>(A)</small></button>
				<button type="button" class="bs-nes-key" data-key="Enter" data-code="Enter" data-keycode="13">Enter <small>(Start)</small></button>
				<button type="button" class="bs-nes-key" data-key="Shift" data-code="ShiftLeft" data-keycode="16">Shift <small>(Select)</small></button>
			</div>
		</div>
	</div>
	<script>
		(function() {
			var wrapper = document.getElementById('<?php echo esc_js( $wrapper_id ); ?>');
			var stage = document.getElementById('<?php echo esc_js( $stage_id ); ?>');
			if (!wrapper || !stage) return;

			var nesActive = false;
			var blockKeys = {
				ArrowUp: true,
				ArrowDown: true,
				ArrowLeft: true,
				ArrowRight: true,
				' ': true,
				Spacebar: true
			};

			function focusEmulator() {
				nesActive = true;
				var iframe = stage.querySelector('iframe');
				if (iframe) {
					try {
						iframe.focus({ preventScroll: true });
						if (iframe.contentWindow) iframe.contentWindow.focus();
						var c = iframe.contentDocument && iframe.contentDocument.querySelector('canvas');
						if (c && typeof c.focus === 'function') c.focus({ preventScroll: true });
					} catch (err) {}
					return;
				}
				var target = stage.querySelector('canvas') || stage;
				if (target && typeof target.focus === 'function') {
					try { target.focus({ preventScroll: true }); } catch (err) { target.focus(); }
				}
			}

			stage.addEventListener('pointerdown', focusEmulator);
			wrapper.addEventListener('focusin', function() { nesActive = true; });
			document.addEventListener('pointerdown', function(e) {
				if (!wrapper.contains(e.target)) {
					nesActive = false;
				}
			});

			window.addEventListener('keydown', function(e) {
				if (!nesActive) return;
				var tag = (document.activeElement && document.activeElement.tagName) || '';
				if (tag === 'INPUT' || tag === 'TEXTAREA' || tag === 'SELECT') return;
				if (blockKeys[e.key]) {
					e.preventDefault();
				}
			}, { passive: false });

			function sendKey(type, btn) {
				var key = btn.getAttribute('data-key');
				var code = btn.getAttribute('data-code');
				var keyCode = parseInt(btn.getAttribute('data-keycode'), 10);
				var iframe = stage.querySelector('iframe');
				var doc = (iframe && iframe.contentDocument) ? iframe.contentDocument : document;
				var win = (iframe && iframe.contentWindow) ? iframe.contentWindow : window;
				var target = doc.querySelector('canvas') || doc;
				var evt = new win.KeyboardEvent(type, {
					key: key,
					code: code,
					keyCode: keyCode,
					which: keyCode,
					bubbles: true,
					cancelable: true
				});
				try {
					Object.defineProperty(evt, 'keyCode', { get: function() { return keyCode; } });
					Object.defineProperty(evt, 'which', { get: function() { return keyCode; } });
				} catch (err) {}
				target.dispatchEvent(evt);
				if (target !== doc) {
					doc.dispatchEvent(evt);
				}
			}

			var keys = wrapper.querySelectorAll('.bs-nes-key');
			keys.forEach(function(btn) {
				var pressed = false;
				var press = function(e) {
					e.preventDefault();
					focusEmulator();
					if (pressed) return;
					pressed = true;
					btn.classList.add('is-pressed');
					sendKey('keydown', btn);
				};
				var release = function(e) {
					if (e) e.preventDefault();
					if (!pressed) return;
					pressed = false;
					btn.classList.remove('is-pressed');
					sendKey('keyup', btn);
				};
				btn.addEventListener('pointerdown', press);
				btn.addEventListener('pointerup', release);
				btn.addEventListener('pointercancel', release);
				btn.addEventListener('pointerleave', release);
			});
		})();
	</script>
	<script>
		(function() {
			var playerHost = document.getElementById('<?php echo esc_js( $player_id ); ?>');
			var stage = document.getElementById('<?php echo esc_js( $stage_id ); ?>');
			var overlay = document.getElementById('<?php echo esc_js( $overlay_id ); ?>');
			var emptyBox = document.getElementById('<?php echo esc_js( $empty_id ); ?>');
			var startBtn = document.getElementById('<?php echo esc_js( $start_id ); ?>');
			var selectEl = document.getElementById('<?php echo esc_js( $select_id ); ?>');
			var loadBtn = document.getElementById('<?php echo esc_js( $load_id ); ?>');
			var picker = document.getElementById('<?php echo esc_js( $picker_id ); ?>');
			var bootCount = 0;

			function bootEmulator(gameUrl, gameName) {
				if (!playerHost || !gameUrl) return;
				if (overlay) overlay.style.display = 'none';
				if (emptyBox) emptyBox.style.display = 'none';

				// Önceki iframe'i kaldırarak önceki oyunun AudioContext ve döngüsünü tamamen sonlandır.
				var prevFrame = playerHost.querySelector('iframe');
				if (prevFrame) {
					try { prevFrame.srcdoc = ''; } catch (e) {}
					prevFrame.remove();
				}
				playerHost.innerHTML = '';

				var defaultControls = {
					0: {
						0: { value: 'x', value2: 'BUTTON_2' },
						1: { value: 's', value2: 'BUTTON_4' },
						2: { value: 'shift', value2: 'SELECT' },
						3: { value: 'enter', value2: 'START' },
						4: { value: 'up arrow', value2: 'DPAD_UP' },
						5: { value: 'down arrow', value2: 'DPAD_DOWN' },
						6: { value: 'left arrow', value2: 'DPAD_LEFT' },
						7: { value: 'right arrow', value2: 'DPAD_RIGHT' },
						8: { value: 'z', value2: 'BUTTON_1' },
						9: { value: 'a', value2: 'BUTTON_3' },
						10: { value: 'q', value2: 'LEFT_TOP_SHOULDER' },
						11: { value: 'e', value2: 'RIGHT_TOP_SHOULDER' },
						12: { value: 'tab', value2: 'LEFT_BOTTOM_SHOULDER' },
						13: { value: 'r', value2: 'RIGHT_BOTTOM_SHOULDER' }
					},
					1: {},
					2: {},
					3: {}
				};

				var safeName = JSON.stringify(gameName || 'NES');
				var safeUrl = JSON.stringify(gameUrl);
				var safeControls = JSON.stringify(defaultControls);

				var iframeHtml = '<!DOCTYPE html><html><head><meta charset="utf-8">' +
					'<style>html,body,#game{margin:0;padding:0;width:100%;height:100%;overflow:hidden;background:#000;}</style>' +
					'</head><body><div id="game"></div>' +
					'<script>' +
					'window.addEventListener("keydown",function(e){if(["ArrowUp","ArrowDown","ArrowLeft","ArrowRight"," "].indexOf(e.key)!==-1)e.preventDefault();},{passive:false});' +
					'window.EJS_player="#game";' +
					'window.EJS_core="nes";' +
					'window.EJS_language="en";' +
					'window.EJS_startOnLoaded=true;' +
					'window.EJS_gameName=' + safeName + ';' +
					'window.EJS_gameUrl=' + safeUrl + ';' +
					'window.EJS_pathtodata="https://cdn.emulatorjs.org/stable/data/";' +
					'window.EJS_defaultControls=' + safeControls + ';' +
					'<\/script>' +
					'<script src="https://cdn.emulatorjs.org/stable/data/loader.js"><\/script>' +
					'</body></html>';

				var iframe = document.createElement('iframe');
				iframe.style.cssText = 'width:100%;height:100%;border:0;display:block;background:#000;';
				iframe.setAttribute('allow', 'autoplay; fullscreen');
				iframe.setAttribute('allowfullscreen', '');
				iframe.setAttribute('title', 'NES Emulator');
				iframe.srcdoc = iframeHtml;
				playerHost.appendChild(iframe);
				iframe.addEventListener('load', function() {
					try { iframe.focus({ preventScroll: true }); } catch (e) {}
				});

				if (loadBtn) loadBtn.textContent = 'Oyunu Değiştir';
			}

			if (startBtn) {
				startBtn.addEventListener('click', function() {
					var opt = selectEl && selectEl.selectedOptions[0];
					var url = opt ? opt.value : '<?php echo esc_js( esc_url( $rom_url ) ); ?>';
					var name = opt ? opt.getAttribute('data-name') : '<?php echo esc_js( $rom_name ); ?>';
					bootEmulator(url, name);
				});
			}

			if (loadBtn && selectEl) {
				loadBtn.addEventListener('click', function() {
					var opt = selectEl.selectedOptions[0];
					if (opt && opt.value) {
						bootEmulator(opt.value, opt.getAttribute('data-name'));
					}
				});
			}

			if (picker) {
				picker.addEventListener('change', function(e) {
					var file = e.target.files && e.target.files[0];
					if (!file) return;
					bootEmulator(URL.createObjectURL(file), file.name.replace(/\.[^/.]+$/, ''));
				});
			}
		})();
	</script>
	<?php
	return ob_get_clean();
}
add_shortcode( 'nes_tennis', 'bs_nes_tennis_shortcode' );
