/**
 * Başar Spor — Efekt Motoru:
 * 1. Website Page Transition Effects
 * 2. Dikey ve Yatay Kaydırma Efektleri (Vertical Parallax & Horizontal Scroll Track)
 * 3. Scrollytelling (4 Katlı Deneyim)
 * 4. Neumorphic Animasyonlar
 * 5. Gerçek Zamanlı Görüntüleme & İşbirlikçi Çoklu-Oturum Senkronizasyonu
 */
window.BasarEffects = (() => {
	const sessionKey = (() => {
		let k = sessionStorage.getItem('bsSessionKey');
		if (!k) {
			k = 'bs_' + Math.random().toString(36).slice(2, 12);
			sessionStorage.setItem('bsSessionKey', k);
		}
		return k;
	})();

	let currentLockedSlot = '';
	let seenToastNotifs = new Set();
	let pollController = null;
	let isNavigating = false;
	let bc = null;
	try {
		bc = new BroadcastChannel('basar_spor_live_sync');
	} catch (e) {}

	window.addEventListener('pagehide', () => {
		isNavigating = true;
		pollController?.abort();
	});

	const showToast = (title, msg) => {
		const stack = document.getElementById('bs-toast-stack');
		if (!stack) return;
		const el = document.createElement('div');
		el.className = 'bs-toast';
		el.innerHTML = `<strong style="color:var(--gold-soft);display:block;margin-bottom:3px;">${title}</strong><span style="color:var(--text-muted);">${msg}</span>`;
		stack.appendChild(el);
		setTimeout(() => {
			el.style.opacity = '0';
			el.style.transform = 'translateY(8px)';
			setTimeout(() => el.remove(), 300);
		}, 5200);
	};

	const initPageTransitions = () => {
		const curtain = document.getElementById('bs-page-transition');
		if (!curtain) return;

		// Sayfa giriş animasyonu
		curtain.classList.add('is-entering');
		requestAnimationFrame(() => {
			setTimeout(() => {
				curtain.classList.remove('is-entering');
				curtain.classList.add('is-leaving');
			}, 160);
		});

		document.querySelectorAll('a[data-transition-link]').forEach(link => {
			link.addEventListener('click', (e) => {
				if (e.metaKey || e.ctrlKey || e.shiftKey || link.target === '_blank') return;
				const href = link.getAttribute('href');
				if (!href || href.startsWith('#')) return;
				if (document.body.classList.contains('bs-a11y-reduce-motion')) return;

				e.preventDefault();
				curtain.classList.remove('is-leaving');
				curtain.classList.add('is-entering');
				setTimeout(() => {
					window.location.href = href;
				}, 320);
			});
		});

		window.addEventListener('pageshow', () => {
			curtain.classList.remove('is-entering');
			curtain.classList.add('is-leaving');
		});
	};

	const initScrollEffects = () => {
		const progressBar = document.getElementById('bs-scroll-progress');
		const parallaxEls = document.querySelectorAll('[data-parallax]');

		const onScroll = () => {
			const docH = document.documentElement.scrollHeight - window.innerHeight;
			const pct = docH > 0 ? Math.min(100, (window.scrollY / docH) * 100) : 0;
			if (progressBar) progressBar.style.width = `${pct}%`;

			if (!document.body.classList.contains('bs-a11y-reduce-motion')) {
				parallaxEls.forEach(el => {
					const speed = parseFloat(el.dataset.parallax || '0.12');
					const rect = el.getBoundingClientRect();
					const offset = (rect.top - window.innerHeight * 0.5) * speed;
					el.style.transform = `translate3d(0, ${offset.toFixed(1)}px, 0)`;
				});
			}
		};

		window.addEventListener('scroll', onScroll, { passive: true });
		onScroll();

		// Reveal Observer + Scroll & Timeout Fallback
		const reveals = document.querySelectorAll('[data-reveal]');
		if (!reveals.length) return;

		let obs = null;
		const revealVisibleOrPassed = () => {
			const atBottom = window.scrollY + window.innerHeight >= document.documentElement.scrollHeight - 48;
			reveals.forEach(el => {
				if (el.classList.contains('is-visible')) return;
				const rect = el.getBoundingClientRect();
				if (atBottom || rect.top <= window.innerHeight + 80) {
					el.classList.add('is-visible');
					obs?.unobserve(el);
				}
			});
		};

		if ('IntersectionObserver' in window) {
			obs = new IntersectionObserver((entries) => {
				entries.forEach(entry => {
					if (entry.isIntersecting) {
						entry.target.classList.add('is-visible');
						obs.unobserve(entry.target);
					}
				});
			}, { threshold: 0.04, rootMargin: '0px 0px 80px 0px' });
			reveals.forEach(el => obs.observe(el));

			window.addEventListener('scroll', revealVisibleOrPassed, { passive: true });
			window.addEventListener('hashchange', () => setTimeout(revealVisibleOrPassed, 60));
			revealVisibleOrPassed();

			// Güvenli zaman aşımı fallback'i: hiçbir bölüm gizli kalmasın
			setTimeout(revealVisibleOrPassed, 600);
			setTimeout(() => {
				reveals.forEach(el => {
					el.classList.add('is-visible');
					obs?.unobserve(el);
				});
			}, 3500);
		} else {
			reveals.forEach(el => el.classList.add('is-visible'));
		}
	};

	const initScrollytelling = () => {
		const steps = document.querySelectorAll('.bs-story-step');
		const mediaImgs = document.querySelectorAll('.bs-story-media img');
		const capTitle = document.getElementById('bs-story-cap-title');
		const capDesc = document.getElementById('bs-story-cap-desc');
		if (!steps.length || !mediaImgs.length) return;

		const activateStep = (idx) => {
			steps.forEach((s, i) => s.classList.toggle('is-active', i === idx));
			mediaImgs.forEach((img, i) => img.classList.toggle('is-active', i === idx));
			const activeStep = steps[idx];
			if (activeStep && capTitle && capDesc) {
				capTitle.textContent = activeStep.dataset.title || '';
				capDesc.textContent = activeStep.dataset.caption || '';
			}
		};

		steps.forEach((step, idx) => {
			step.addEventListener('click', () => activateStep(idx));
		});

		if ('IntersectionObserver' in window) {
			const storyObs = new IntersectionObserver((entries) => {
				entries.forEach(entry => {
					if (entry.isIntersecting) {
						const idx = Array.from(steps).indexOf(entry.target);
						if (idx >= 0) activateStep(idx);
					}
				});
			}, { rootMargin: '-32% 0px -38% 0px', threshold: 0.1 });
			steps.forEach(s => storyObs.observe(s));
		}
	};

	const initHorizontalScroll = () => {
		const viewport = document.getElementById('bs-hscroll-viewport');
		const prevBtn = document.getElementById('bs-hscroll-prev');
		const nextBtn = document.getElementById('bs-hscroll-next');
		if (!viewport) return;

		// Desktop tekerleği ile yatay kaydırma desteği
		viewport.addEventListener('wheel', (e) => {
			if (window.innerWidth >= 1024 && Math.abs(e.deltaY) > Math.abs(e.deltaX)) {
				const atStart = viewport.scrollLeft <= 2 && e.deltaY < 0;
				const atEnd = viewport.scrollLeft + viewport.clientWidth >= viewport.scrollWidth - 4 && e.deltaY > 0;
				if (!atStart && !atEnd) {
					e.preventDefault();
					viewport.scrollLeft += e.deltaY * 1.15;
				}
			}
		}, { passive: false });

		if (prevBtn) prevBtn.addEventListener('click', () => viewport.scrollBy({ left: -380, behavior: 'smooth' }));
		if (nextBtn) nextBtn.addEventListener('click', () => viewport.scrollBy({ left: 380, behavior: 'smooth' }));
	};

	const initMobileAndHeaderUI = () => {
		const mobBtn = document.getElementById('bs-mobile-toggle');
		const mobNav = document.getElementById('bs-mobile-nav');
		if (mobBtn && mobNav) {
			mobBtn.addEventListener('click', () => {
				const open = mobNav.classList.toggle('is-open');
				mobBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
			});
		}

		const notifBtn = document.getElementById('bs-notif-toggle');
		const notifDrawer = document.getElementById('bs-notif-drawer');
		if (notifBtn && notifDrawer) {
			notifBtn.addEventListener('click', (e) => {
				e.stopPropagation();
				const open = notifDrawer.classList.toggle('is-open');
				notifBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
			});
			document.addEventListener('click', (e) => {
				if (!notifDrawer.contains(e.target) && e.target !== notifBtn) {
					notifDrawer.classList.remove('is-open');
				}
			});
		}

		const markAllBtn = document.getElementById('bs-mark-all-read');
		if (markAllBtn && typeof bsConfig !== 'undefined') {
			markAllBtn.addEventListener('click', async () => {
				await fetch(`${bsConfig.restUrl}/notifications/read`, {
					method: 'POST',
					headers: { 'Content-Type': 'application/json', 'X-WP-Nonce': bsConfig.nonce },
					body: JSON.stringify({})
				});
				syncLiveState();
			});
		}

		// Sertifika Modalı
		const certModal = document.getElementById('bs-cert-modal');
		const closeCert = () => certModal?.classList.remove('is-open');
		document.getElementById('bs-cert-close')?.addEventListener('click', closeCert);
		document.getElementById('bs-cert-ok')?.addEventListener('click', closeCert);

		document.querySelectorAll('.bs-cert-pill').forEach(pill => {
			pill.addEventListener('click', () => {
				if (!certModal) return;
				document.getElementById('bs-cert-modal-title').textContent = pill.dataset.title || 'Sertifika';
				document.getElementById('bs-cert-modal-issuer').textContent = pill.dataset.issuer || '';
				document.getElementById('bs-cert-modal-desc').textContent = pill.dataset.desc || '';
				document.getElementById('bs-cert-modal-code').textContent = pill.dataset.code || '';
				document.getElementById('bs-cert-modal-year').textContent = pill.dataset.year || '';
				certModal.classList.add('is-open');
			});
		});
	};

	const renderLiveData = (data) => {
		if (!data || !data.telemetry) return;
		const t = data.telemetry;
		const setTxt = (id, val) => {
			const el = document.getElementById(id);
			if (el) el.textContent = val;
		};
		setTxt('tel-gym-occ', `%${t.gym_occupancy_pct}`);
		setTxt('tel-cafe-tables', t.cafe_free_tables);
		setTxt('tel-rooms-free', t.rooms_available);
		setTxt('tel-parking-free', t.parking_free_spots);
		setTxt('tel-live-viewers', data.active_viewers || 1);

		// Hero Ring Gauges
		const gGym = document.getElementById('gauge-gym');
		if (gGym) {
			gGym.style.setProperty('--pct', t.gym_occupancy_pct);
			const sp = gGym.querySelector('span');
			if (sp) sp.textContent = `%${t.gym_occupancy_pct}`;
		}
		const gCafe = document.getElementById('gauge-cafe');
		if (gCafe) {
			const pct = Math.round((t.cafe_free_tables / (t.cafe_total_tables || 14)) * 100);
			gCafe.style.setProperty('--pct', pct);
			const sp = gCafe.querySelector('span');
			if (sp) sp.textContent = `${t.cafe_free_tables}`;
		}
		const gPark = document.getElementById('gauge-parking');
		if (gPark) {
			const pct = Math.round((t.parking_free_spots / (t.parking_total_spots || 45)) * 100);
			gPark.style.setProperty('--pct', pct);
			const sp = gPark.querySelector('span');
			if (sp) sp.textContent = `${t.parking_free_spots}`;
		}

		// İşbirlikçi canlı akış kutusu
		const liveFeed = document.getElementById('bs-collab-feed');
		if (liveFeed && Array.isArray(data.events)) {
			liveFeed.innerHTML = data.events.slice(0, 4).map(ev =>
				`<div style="font-size:0.8rem;color:var(--text-muted);padding:6px 0;border-bottom:1px solid rgba(255,255,255,0.04);">
					<span style="color:var(--gold);">●</span> ${ev.message}
				</div>`
			).join('');
		}

		// Diğer kullanıcıların incelediği/kilitlediği slot animasyonu
		if (Array.isArray(data.locked_slots)) {
			const lockedNames = data.locked_slots.map(s => s.slot);
			document.querySelectorAll('.bs-slot-btn[data-slot-key]').forEach(btn => {
				const k = btn.dataset.slotKey;
				const isOtherLocked = k !== currentLockedSlot && lockedNames.includes(k);
				btn.classList.toggle('is-collab-locked', isOtherLocked);
			});
		}

		// Bildirimler (Randevu oluşturma, iptal, yaklaşan hatırlatma)
		const badge = document.getElementById('bs-notif-badge');
		const list = document.getElementById('bs-notif-list');
		if (badge) {
			if (data.unread_count > 0) {
				badge.textContent = data.unread_count;
				badge.hidden = false;
			} else {
				badge.hidden = true;
			}
		}
		if (list && typeof bsConfig !== 'undefined' && bsConfig.isLoggedIn && Array.isArray(data.notifications)) {
			list.innerHTML = data.notifications.length
				? data.notifications.map(n => `
					<li class="bs-notif-item ${Number(n.is_read) === 0 ? 'is-unread' : ''}">
						<strong style="color:var(--gold-soft);display:block;">${n.title}</strong>
						<p style="margin:4px 0;color:var(--text-muted);">${n.message}</p>
						<small style="color:var(--text-dim);">${n.created_at}</small>
					</li>`).join('')
				: '<li class="bs-notif-item">Henüz bildiriminiz bulunmuyor.</li>';

			// Yeni okunmamış yaklaşan randevu veya işlem bildirimi için anlık toast
			data.notifications.forEach(n => {
				if (Number(n.is_read) === 0 && !seenToastNotifs.has(n.id)) {
					seenToastNotifs.add(n.id);
					if (seenToastNotifs.size <= 3) {
						showToast(n.title, n.message);
					}
				}
			});
		}
	};

	const syncLiveState = async () => {
		if (typeof bsConfig === 'undefined' || isNavigating) return;
		try {
			pollController?.abort();
			pollController = new AbortController();
			const signal = pollController.signal;
			await fetch(`${bsConfig.restUrl}/presence`, {
				method: 'POST',
				headers: { 'Content-Type': 'application/json', 'X-WP-Nonce': bsConfig.nonce },
				body: JSON.stringify({
					session_key: sessionKey,
					current_page: bsConfig.currentPath,
					locked_slot: currentLockedSlot
				}),
				signal
			});
			const res = await fetch(`${bsConfig.restUrl}/live-state`, {
				headers: { 'X-WP-Nonce': bsConfig.nonce },
				signal
			});
			if (res.ok) {
				const data = await res.json();
				renderLiveData(data);
			}
		} catch (e) {}
	};

	const setCollaborativeSlot = (slotKey) => {
		currentLockedSlot = slotKey || '';
		if (bc) {
			bc.postMessage({ type: 'slot_select', slot: currentLockedSlot, sessionKey });
		}
		syncLiveState();
	};

	const broadcastUpdate = () => {
		if (bc) bc.postMessage({ type: 'refresh' });
		syncLiveState();
	};

	if (bc) {
		bc.onmessage = (ev) => {
			if (ev.data?.type === 'refresh') syncLiveState();
			if (ev.data?.type === 'slot_select' && ev.data.sessionKey !== sessionKey) {
				syncLiveState();
			}
		};
	}

	const initThemeToggle = () => {
		const THEME_KEY = 'basarSporTheme';
		const metaTheme = document.getElementById('bs-meta-theme-color');

		const applyTheme = (mode) => {
			const isLight = mode === 'light';
			document.documentElement.classList.toggle('bs-theme-light', isLight);
			document.body.classList.toggle('bs-theme-light', isLight);
			if (metaTheme) metaTheme.setAttribute('content', isLight ? '#ECE8DF' : '#13161C');
			const toggleBtn = document.getElementById('bs-theme-toggle');
			if (toggleBtn) {
				toggleBtn.setAttribute('aria-pressed', isLight ? 'true' : 'false');
				toggleBtn.setAttribute('title', isLight ? 'Koyu Lüks Temaya Geç' : 'Aydınlık Lüks Temaya Geç');
			}
			const a11yThemeBtn = document.getElementById('bs-a11y-theme-toggle');
			if (a11yThemeBtn) {
				a11yThemeBtn.textContent = isLight ? 'Tema: Aydınlık Lüks (Koyuya Geç)' : 'Tema: Koyu Lüks (Aydınlığa Geç)';
			}
		};

		let current = 'dark';
		try {
			current = localStorage.getItem(THEME_KEY) === 'light' ? 'light' : 'dark';
		} catch (e) {}
		applyTheme(current);

		const toggleTheme = () => {
			current = document.documentElement.classList.contains('bs-theme-light') ? 'dark' : 'light';
			try { localStorage.setItem(THEME_KEY, current); } catch (e) {}
			applyTheme(current);
			if (bc) bc.postMessage({ type: 'theme_change', mode: current });
		};

		document.getElementById('bs-theme-toggle')?.addEventListener('click', toggleTheme);
		document.getElementById('bs-a11y-theme-toggle')?.addEventListener('click', toggleTheme);

		if (bc) {
			bc.addEventListener('message', (ev) => {
				if (ev.data?.type === 'theme_change') {
					current = ev.data.mode;
					try { localStorage.setItem(THEME_KEY, current); } catch (e) {}
					applyTheme(current);
				}
			});
		}
	};

	const startEffects = () => {
		initThemeToggle();
		initPageTransitions();
		initScrollEffects();
		initScrollytelling();
		initHorizontalScroll();
		initMobileAndHeaderUI();
		syncLiveState();
		setInterval(syncLiveState, 4000);
	};

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', startEffects);
	} else {
		startEffects();
	}

	return { showToast, setCollaborativeSlot, broadcastUpdate, syncLiveState };
})();
