/**
 * Başar Spor — Erişilebilirlik İşlemleri (WCAG AA/AAA)
 */
document.addEventListener('DOMContentLoaded', () => {
	const STORAGE_KEY = 'basarSporA11y';
	const defaults = {
		scale: 1,
		contrast: false,
		dyslexia: false,
		reduceMotion: false,
		links: false,
		grayscale: false,
		guide: false
	};

	let state = { ...defaults };
	try {
		const saved = localStorage.getItem(STORAGE_KEY);
		if (saved) state = { ...defaults, ...JSON.parse(saved) };
	} catch (e) {}

	const fab = document.getElementById('bs-a11y-fab');
	const drawer = document.getElementById('bs-a11y-drawer');
	const fontLabel = document.getElementById('bs-font-label');
	const guideLine = document.getElementById('bs-reading-guide');

	const applyState = () => {
		document.documentElement.style.setProperty('--bs-font-scale', String(state.scale));
		if (fontLabel) fontLabel.textContent = `${Math.round(state.scale * 100)}%`;

		document.body.classList.toggle('bs-a11y-contrast', !!state.contrast);
		document.body.classList.toggle('bs-a11y-dyslexia', !!state.dyslexia);
		document.body.classList.toggle('bs-a11y-reduce-motion', !!state.reduceMotion);
		document.body.classList.toggle('bs-a11y-links', !!state.links);
		document.body.classList.toggle('bs-a11y-grayscale', !!state.grayscale);

		if (guideLine) {
			guideLine.style.display = state.guide ? 'block' : 'none';
		}

		document.querySelectorAll('[data-a11y-key]').forEach(btn => {
			const k = btn.dataset.a11yKey;
			btn.classList.toggle('is-on', !!state[k]);
			btn.setAttribute('aria-pressed', state[k] ? 'true' : 'false');
		});

		try {
			localStorage.setItem(STORAGE_KEY, JSON.stringify(state));
		} catch (e) {}
	};

	if (fab && drawer) {
		fab.addEventListener('click', () => {
			const open = drawer.classList.toggle('is-open');
			fab.setAttribute('aria-expanded', open ? 'true' : 'false');
			if (open) {
				const aiDrawer = document.getElementById('bs-ai-drawer');
				const aiFab = document.getElementById('bs-ai-fab');
				aiDrawer?.classList.remove('is-open');
				aiDrawer?.setAttribute('aria-hidden', 'true');
				aiFab?.setAttribute('aria-expanded', 'false');
			}
		});
	}

	document.querySelectorAll('[data-a11y-key]').forEach(btn => {
		btn.addEventListener('click', () => {
			const k = btn.dataset.a11yKey;
			state[k] = !state[k];
			applyState();
		});
	});

	const incBtn = document.getElementById('bs-font-inc');
	const decBtn = document.getElementById('bs-font-dec');
	const resetBtn = document.getElementById('bs-a11y-reset');

	if (incBtn) {
		incBtn.addEventListener('click', () => {
			state.scale = Math.min(1.3, Number((state.scale + 0.1).toFixed(2)));
			applyState();
		});
	}
	if (decBtn) {
		decBtn.addEventListener('click', () => {
			state.scale = Math.max(0.85, Number((state.scale - 0.1).toFixed(2)));
			applyState();
		});
	}
	if (resetBtn) {
		resetBtn.addEventListener('click', () => {
			state = { ...defaults };
			applyState();
		});
	}

	// Okuma Rehberi mouse/touch takibi
	window.addEventListener('mousemove', (e) => {
		if (state.guide && guideLine) {
			guideLine.style.top = `${e.clientY}px`;
		}
	}, { passive: true });

	// Klavye kısayolları: Alt+E erişilebilirlik paneli, Escape modalları kapat
	window.addEventListener('keydown', (e) => {
		if (e.altKey && (e.key === 'e' || e.key === 'E') && drawer) {
			e.preventDefault();
			drawer.classList.toggle('is-open');
		}
		if (e.key === 'Escape') {
			if (drawer) drawer.classList.remove('is-open');
			document.getElementById('bs-notif-drawer')?.classList.remove('is-open');
			document.getElementById('bs-cert-modal')?.classList.remove('is-open');
		}
	});

	applyState();
});
