document.addEventListener('DOMContentLoaded', () => {
	const applyAdminTheme = (mode) => {
		const isLight = mode === 'light';
		document.documentElement.classList.toggle('bs-theme-light', isLight);
		document.body.classList.toggle('bs-theme-light', isLight);
		const tBtn = document.getElementById('bs-admin-theme-toggle');
		if (tBtn) tBtn.textContent = isLight ? 'Koyu Lüks Tema' : 'Aydınlık Lüks Tema';
	};
	try {
		applyAdminTheme(localStorage.getItem('basarSporTheme') === 'light' ? 'light' : 'dark');
	} catch (e) {}
	document.getElementById('bs-admin-theme-toggle')?.addEventListener('click', () => {
		const next = document.documentElement.classList.contains('bs-theme-light') ? 'dark' : 'light';
		try { localStorage.setItem('basarSporTheme', next); } catch (e) {}
		applyAdminTheme(next);
	});

	if (typeof bsAdminConfig === 'undefined') return;

	const { restUrl, nonce } = bsAdminConfig;
	const eventsEl = document.getElementById('bs-admin-live-events');
	const viewersEl = document.getElementById('bs-admin-live-viewers');

	const fetchLiveState = async () => {
		try {
			const res = await fetch(`${restUrl}/live-state`, { headers: { 'X-WP-Nonce': nonce } });
			if (!res.ok) return;
			const data = await res.json();
			if (viewersEl) viewersEl.textContent = data.active_viewers || 1;
			if (eventsEl && Array.isArray(data.events)) {
				eventsEl.innerHTML = data.events.length
					? data.events.map(ev => `<li><strong>${ev.message}</strong><span class="bs-muted-tag">${ev.created_at}</span></li>`).join('')
					: '<li>Henüz hareket kaydı yok.</li>';
			}
		} catch (e) {}
	};

	if (eventsEl || viewersEl) {
		fetchLiveState();
		setInterval(fetchLiveState, 3500);
	}

	// Telemetri Güncelleme
	const telForm = document.getElementById('bs-telemetry-form');
	if (telForm) {
		telForm.addEventListener('submit', async (e) => {
			e.preventDefault();
			const fd = new FormData(telForm);
			const payload = Object.fromEntries(fd.entries());
			const msg = document.getElementById('bs-telemetry-msg');
			const res = await fetch(`${restUrl}/admin/telemetry`, {
				method: 'POST',
				headers: { 'Content-Type': 'application/json', 'X-WP-Nonce': nonce },
				body: JSON.stringify(payload)
			});
			if (res.ok) {
				msg.textContent = 'Canlı veriler sitede anında güncellendi.';
				fetchLiveState();
			} else {
				msg.textContent = 'Güncelleme başarısız.';
			}
		});
	}

	// Rezervasyon Durum Değiştirme
	document.querySelectorAll('.bs-status-action').forEach(btn => {
		btn.addEventListener('click', async () => {
			const id = btn.dataset.id;
			const status = btn.dataset.status;
			const res = await fetch(`${restUrl}/admin/booking-status`, {
				method: 'POST',
				headers: { 'Content-Type': 'application/json', 'X-WP-Nonce': nonce },
				body: JSON.stringify({ booking_id: Number(id), status })
			});
			if (res.ok) {
				const row = document.querySelector(`tr[data-booking-row="${id}"] [data-status-badge]`);
				if (row) {
					const labels = { confirmed: 'Onaylı', completed: 'Tamamlandı', cancelled: 'İptal', pending: 'Beklemede' };
					row.className = `bs-badge bs-badge-${status}`;
					row.textContent = labels[status] || status;
				}
			}
		});
	});

	// Üyeye Bildirim Gönderme
	const notifyForm = document.getElementById('bs-admin-notify-form');
	if (notifyForm) {
		notifyForm.addEventListener('submit', async (e) => {
			e.preventDefault();
			const payload = Object.fromEntries(new FormData(notifyForm).entries());
			const msg = document.getElementById('bs-notify-msg');
			const res = await fetch(`${restUrl}/admin/notify-user`, {
				method: 'POST',
				headers: { 'Content-Type': 'application/json', 'X-WP-Nonce': nonce },
				body: JSON.stringify(payload)
			});
			if (res.ok) {
				msg.textContent = 'Bildirim üyeye iletildi.';
				notifyForm.reset();
			}
		});
	}

	const remBtn = document.getElementById('bs-trigger-reminders-btn');
	if (remBtn) {
		remBtn.addEventListener('click', async () => {
			const msg = document.getElementById('bs-notify-msg');
			const res = await fetch(`${restUrl}/admin/trigger-reminders`, {
				method: 'POST',
				headers: { 'X-WP-Nonce': nonce }
			});
			const data = await res.json();
			msg.textContent = `${data.sent || 0} yaklaşan randevu hatırlatması gönderildi.`;
		});
	}
});
