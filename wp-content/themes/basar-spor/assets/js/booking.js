/**
 * Başar Spor — Birleşik Rezervasyon, Kombine Konaklama+Ders, Üyelik ve Kafe İşlemleri
 */
document.addEventListener('DOMContentLoaded', () => {
	if (typeof bsConfig === 'undefined') return;

	// Ortak Satır İçi (Inline) Form Doğrulama Yardımcıları
	const getErrorAnchor = (field) => {
		const parent = field.parentElement;
		if (parent && getComputedStyle(parent).display === 'flex') {
			return parent;
		}
		return field;
	};

	const clearFieldError = (field) => {
		field.classList.remove('is-invalid');
		field.removeAttribute('aria-invalid');
		const anchor = getErrorAnchor(field);
		const next = anchor.nextElementSibling;
		if (next && next.classList.contains('bs-field-error')) {
			next.remove();
		}
	};

	const showFieldError = (field, message) => {
		clearFieldError(field);
		field.classList.add('is-invalid');
		field.setAttribute('aria-invalid', 'true');
		const err = document.createElement('span');
		err.className = 'bs-field-error';
		err.setAttribute('role', 'alert');
		err.textContent = message;
		getErrorAnchor(field).insertAdjacentElement('afterend', err);
	};

	const validateField = (field) => {
		if (field.disabled || field.closest('[hidden]')) return true;
		const val = (field.value || '').trim();
		const type = (field.getAttribute('type') || '').toLowerCase();

		if (field.hasAttribute('required') && !val) {
			showFieldError(field, 'Lütfen bu alanı doldurun.');
			return false;
		}
		if (val && type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val)) {
			showFieldError(field, 'Geçerli bir e-posta adresi girin.');
			return false;
		}
		if (val && type === 'tel') {
			const digits = val.replace(/\D/g, '');
			if (digits.length < 10) {
				showFieldError(field, 'Geçerli bir telefon numarası girin.');
				return false;
			}
		}
		const minLen = parseInt(field.getAttribute('minlength') || '0', 10);
		if (val && minLen > 0 && val.length < minLen) {
			showFieldError(field, `En az ${minLen} karakter girmelisiniz.`);
			return false;
		}
		clearFieldError(field);
		return true;
	};

	const attachLiveValidation = (form) => {
		if (!form) return;
		form.querySelectorAll('input, select, textarea').forEach(field => {
			field.addEventListener('input', () => clearFieldError(field));
			field.addEventListener('change', () => clearFieldError(field));
		});
	};

	const validateForm = (form) => {
		let firstInvalid = null;
		let allValid = true;
		form.querySelectorAll('input, select, textarea').forEach(field => {
			if (!validateField(field)) {
				allValid = false;
				if (!firstInvalid) firstInvalid = field;
			}
		});
		if (firstInvalid) {
			firstInvalid.focus();
		}
		return allValid;
	};

	// 1. Tek Seferde Birleşik Rezervasyon Wizard
	const wizard = document.getElementById('bs-booking-wizard');
	if (wizard) {
		const modeInput = document.getElementById('bs-mode-input');
		const modeTabs = wizard.querySelectorAll('[data-booking-mode]');
		const secTraining = document.getElementById('bs-sec-training');
		const secHall = document.getElementById('bs-sec-hall');
		const secStay = document.getElementById('bs-sec-stay');

		const programSel = document.getElementById('bs-program-id');
		const trainerSel = document.getElementById('bs-trainer-id');
		const hallSel = document.getElementById('bs-hall-id');
		const roomSel = document.getElementById('bs-room-id');
		const dateInp = document.getElementById('bs-booking-date');
		const timeInp = document.getElementById('bs-booking-time');
		const checkInInp = document.getElementById('bs-check-in');
		const checkOutInp = document.getElementById('bs-check-out');
		const slotButtons = wizard.querySelectorAll('.bs-slot-btn[data-time]');
		const summaryBox = document.getElementById('bs-price-summary');
		const resultBox = document.getElementById('bs-booking-result');
		const roomAvailNote = document.getElementById('bs-room-avail-note');

		const applyModeVisibility = (mode) => {
			if (modeInput) modeInput.value = mode;
			modeTabs.forEach(t => t.classList.toggle('is-active', t.dataset.bookingMode === mode));

			const needsTraining = ['pt_individual', 'pt_group', 'combo_stay_pt'].includes(mode);
			const needsHall = mode === 'hall_rental';
			const needsStay = ['stay_only', 'combo_stay_pt'].includes(mode);

			if (secTraining) secTraining.hidden = !needsTraining;
			if (secHall) secHall.hidden = !needsHall;
			if (secStay) secStay.hidden = !needsStay;

			// Program dropdown filtreleme (Bireysel vs Grupsal)
			if (programSel) {
				Array.from(programSel.options).forEach(opt => {
					if (!opt.value) return;
					const pMode = opt.dataset.mode || '';
					if (mode === 'pt_group') opt.hidden = pMode !== 'grupsal';
					else if (mode === 'pt_individual') opt.hidden = pMode !== 'bireysel';
					else opt.hidden = false;
				});
			}

			recalcTotal();
			refreshAvailability();
		};

		const calcNights = () => {
			if (!checkInInp?.value || !checkOutInp?.value) return 0;
			const d1 = new Date(checkInInp.value);
			const d2 = new Date(checkOutInp.value);
			const diff = Math.round((d2 - d1) / (1000 * 60 * 60 * 24));
			return diff > 0 ? diff : 0;
		};

		const recalcTotal = () => {
			const mode = modeInput?.value || 'combo_stay_pt';
			let trainingTotal = 0;
			let hallTotal = 0;
			let stayTotal = 0;
			let addonsTotal = 0;
			const nights = calcNights();

			if (['pt_individual', 'pt_group', 'combo_stay_pt'].includes(mode)) {
				const pOpt = programSel?.selectedOptions[0];
				const tOpt = trainerSel?.selectedOptions[0];
				if (pOpt && pOpt.value) trainingTotal = Number(pOpt.dataset.price || 0);
				else if (tOpt && tOpt.value) trainingTotal = Number(tOpt.dataset.rate || 0);
			}

			if (mode === 'hall_rental' && hallSel?.selectedOptions[0]?.value) {
				hallTotal = Number(hallSel.selectedOptions[0].dataset.rate || 0);
			}

			if (['stay_only', 'combo_stay_pt'].includes(mode) && roomSel?.selectedOptions[0]?.value) {
				const nightly = Number(roomSel.selectedOptions[0].dataset.rate || 0);
				stayTotal = nightly * Math.max(1, nights);
			}

			wizard.querySelectorAll('input[name="addons[]"]:checked').forEach(cb => {
				const p = Number(cb.dataset.price || 0);
				const perNight = cb.dataset.perNight === '1' && nights > 1 ? nights : 1;
				addonsTotal += p * perNight;
			});

			let subtotal = trainingTotal + hallTotal + stayTotal + addonsTotal;
			let discount = 0;
			if (mode === 'combo_stay_pt' && stayTotal > 0 && trainingTotal > 0) {
				discount = Math.round(subtotal * 0.12);
			}
			const grand = Math.max(0, subtotal - discount);

			if (summaryBox) {
				summaryBox.innerHTML = `
					<div style="display:flex;flex-direction:column;gap:8px;font-size:0.9rem;">
						${trainingTotal ? `<div style="display:flex;justify-content:space-between;"><span>Ders / PT Paketi</span><strong>₺${trainingTotal.toLocaleString('tr-TR')}</strong></div>` : ''}
						${hallTotal ? `<div style="display:flex;justify-content:space-between;"><span>Salon Kiralama</span><strong>₺${hallTotal.toLocaleString('tr-TR')}</strong></div>` : ''}
						${stayTotal ? `<div style="display:flex;justify-content:space-between;"><span>Konaklama Katı (${Math.max(1, nights)} Gece)</span><strong>₺${stayTotal.toLocaleString('tr-TR')}</strong></div>` : ''}
						${addonsTotal ? `<div style="display:flex;justify-content:space-between;"><span>Ek Seçenekler</span><strong>₺${addonsTotal.toLocaleString('tr-TR')}</strong></div>` : ''}
						${discount ? `<div style="display:flex;justify-content:space-between;color:var(--emerald);"><span>Tek Seferde Kombine İndirimi (%12)</span><strong>-₺${discount.toLocaleString('tr-TR')}</strong></div>` : ''}
						<hr style="border:none;border-top:1px solid rgba(255,255,255,0.08);margin:4px 0;">
						<div style="display:flex;justify-content:space-between;font-size:1.15rem;">
							<span>Toplam Tutar</span>
							<strong style="color:var(--gold-soft);">₺${grand.toLocaleString('tr-TR')}</strong>
						</div>
					</div>`;
			}
		};

		const refreshAvailability = async () => {
			const params = new URLSearchParams({
				date: dateInp?.value || '',
				trainer_id: trainerSel?.value || '0',
				hall_id: hallSel?.value || '0',
				room_id: roomSel?.value || '0',
				check_in: checkInInp?.value || '',
				check_out: checkOutInp?.value || ''
			});
			try {
				const res = await fetch(`${bsConfig.restUrl}/availability?${params.toString()}`);
				if (!res.ok) return;
				const data = await res.json();
				const booked = data.booked_times || [];
				slotButtons.forEach(btn => {
					const t = btn.dataset.time;
					const taken = booked.includes(t);
					btn.disabled = taken;
					if (taken && btn.classList.contains('is-selected')) {
						btn.classList.remove('is-selected');
						if (timeInp) timeInp.value = '';
					}
				});
				if (roomAvailNote && roomSel?.value) {
					roomAvailNote.textContent = data.room_available
						? '✓ Seçilen tarihler için konaklama süiti müsait.'
						: '✕ Seçilen tarihlerde bu süit dolu, lütfen farklı tarih veya oda seçin.';
					roomAvailNote.style.color = data.room_available ? 'var(--emerald)' : 'var(--coral)';
				}
			} catch (e) {}
		};

		modeTabs.forEach(btn => {
			btn.addEventListener('click', () => applyModeVisibility(btn.dataset.bookingMode));
		});

		slotButtons.forEach(btn => {
			btn.addEventListener('click', () => {
				if (btn.disabled) return;
				slotButtons.forEach(b => b.classList.remove('is-selected'));
				btn.classList.add('is-selected');
				if (timeInp) timeInp.value = btn.dataset.time;
				window.BasarEffects?.setCollaborativeSlot(`${dateInp?.value || 'Bugün'} ${btn.dataset.time}`);
			});
		});

		[programSel, trainerSel, hallSel, roomSel, dateInp, checkInInp, checkOutInp].forEach(el => {
			el?.addEventListener('change', () => {
				recalcTotal();
				refreshAvailability();
			});
		});
		wizard.querySelectorAll('input[name="addons[]"]').forEach(cb => cb.addEventListener('change', recalcTotal));
		attachLiveValidation(wizard);

		wizard.addEventListener('submit', async (e) => {
			e.preventDefault();
			if (!validateForm(wizard)) return;
			const addons = Array.from(wizard.querySelectorAll('input[name="addons[]"]:checked')).map(cb => cb.value);
			const payload = {
				booking_type: modeInput?.value || 'combo_stay_pt',
				program_id: Number(programSel?.value || 0),
				trainer_id: Number(trainerSel?.value || 0),
				hall_id: Number(hallSel?.value || 0),
				room_id: Number(roomSel?.value || 0),
				booking_date: dateInp?.value || '',
				booking_time: timeInp?.value || '',
				check_in_date: checkInInp?.value || '',
				check_out_date: checkOutInp?.value || '',
				guests_count: Number(document.getElementById('bs-guests-count')?.value || 1),
				guest_name: document.getElementById('bs-guest-name')?.value || '',
				guest_email: document.getElementById('bs-guest-email')?.value || '',
				guest_phone: document.getElementById('bs-guest-phone')?.value || '',
				notes: document.getElementById('bs-booking-notes')?.value || '',
				addons
			};

			const submitBtn = wizard.querySelector('button[type="submit"]');
			if (submitBtn) submitBtn.disabled = true;

			try {
				const res = await fetch(`${bsConfig.restUrl}/book`, {
					method: 'POST',
					headers: { 'Content-Type': 'application/json', 'X-WP-Nonce': bsConfig.nonce },
					body: JSON.stringify(payload)
				});
				const data = await res.json();
				if (!res.ok) {
					if (resultBox) {
						resultBox.innerHTML = `<div class="bs-neu-inset" style="padding:16px;border-left:3px solid var(--coral);color:var(--coral);">${data.message || 'İşlem başarısız.'}</div>`;
					}
				} else {
					if (resultBox) {
						resultBox.innerHTML = `
							<div class="bs-neu" style="padding:22px;border-color:rgba(61,213,152,0.45);">
								<strong style="color:var(--emerald);font-size:1.05rem;">✓ ${data.message}</strong>
								<p style="margin:8px 0 0;color:var(--text-muted);font-size:0.9rem;">
									Rezervasyon Kodunuz: <strong style="color:var(--gold-soft);">${data.booking_code}</strong> • Toplam: <strong>₺${Number(data.total_price).toLocaleString('tr-TR')}</strong>
									${data.combo_discount > 0 ? `<br>Tek seferde kombine paket indirimi uygulandı: -₺${Number(data.combo_discount).toLocaleString('tr-TR')}` : ''}
								</p>
							</div>`;
					}
					window.BasarEffects?.setCollaborativeSlot('');
					window.BasarEffects?.broadcastUpdate();
					window.BasarEffects?.showToast('Rezervasyon Onaylandı', `${data.booking_code} numaralı kaydınız oluşturuldu.`);
					refreshAvailability();
				}
			} finally {
				if (submitBtn) submitBtn.disabled = false;
			}
		});

		// URL parametrelerinden ön seçim
		const urlParams = new URLSearchParams(window.location.search);
		const preMode = urlParams.get('mode') || (modeInput?.value || 'combo_stay_pt');
		if (urlParams.get('program_id') && programSel) programSel.value = urlParams.get('program_id');
		if (urlParams.get('trainer_id') && trainerSel) trainerSel.value = urlParams.get('trainer_id');
		if (urlParams.get('hall_id') && hallSel) hallSel.value = urlParams.get('hall_id');
		if (urlParams.get('room_id') && roomSel) roomSel.value = urlParams.get('room_id');
		if (urlParams.get('time') && timeInp) {
			timeInp.value = urlParams.get('time');
			slotButtons.forEach(b => b.classList.toggle('is-selected', b.dataset.time === urlParams.get('time')));
		}
		applyModeVisibility(preMode);
	}

	// 2. Fit Kafe Masa & Ön Sipariş Formu
	const cafeForm = document.getElementById('bs-cafe-booking-form');
	if (cafeForm) {
		attachLiveValidation(cafeForm);
		cafeForm.addEventListener('submit', async (e) => {
			e.preventDefault();
			if (!validateForm(cafeForm)) return;
			const selectedItems = [];
			cafeForm.querySelectorAll('input[name="cafe_item[]"]:checked').forEach(cb => {
				selectedItems.push({ name: cb.dataset.name, price: Number(cb.dataset.price), qty: 1 });
			});
			const fd = new FormData(cafeForm);
			const payload = {
				booking_type: 'cafe_table',
				booking_date: fd.get('booking_date'),
				booking_time: fd.get('booking_time'),
				guests_count: Number(fd.get('guests_count') || 1),
				guest_name: fd.get('guest_name'),
				guest_email: fd.get('guest_email'),
				cafe_items: selectedItems,
				notes: 'Fit Kafe masa ve ön sipariş'
			};
			const res = await fetch(`${bsConfig.restUrl}/book`, {
				method: 'POST',
				headers: { 'Content-Type': 'application/json', 'X-WP-Nonce': bsConfig.nonce },
				body: JSON.stringify(payload)
			});
			const data = await res.json();
			const out = document.getElementById('bs-cafe-result');
			if (out) {
				out.innerHTML = res.ok
					? `<div class="bs-neu-inset" style="padding:14px;color:var(--emerald);">✓ Kafe masanız ve siparişiniz onaylandı (${data.booking_code}).</div>`
					: `<div class="bs-neu-inset" style="padding:14px;color:var(--coral);">${data.message}</div>`;
			}
			if (res.ok) window.BasarEffects?.broadcastUpdate();
		});
	}

	// 3. Üye Paneli Randevu İptali
	document.querySelectorAll('.bs-cancel-booking-btn').forEach(btn => {
		btn.addEventListener('click', async () => {
			const id = Number(btn.dataset.bookingId);
			btn.disabled = true;
			const res = await fetch(`${bsConfig.restUrl}/booking/cancel`, {
				method: 'POST',
				headers: { 'Content-Type': 'application/json', 'X-WP-Nonce': bsConfig.nonce },
				body: JSON.stringify({ booking_id: id })
			});
			if (res.ok) {
				const card = document.querySelector(`[data-member-booking="${id}"]`);
				const badge = card?.querySelector('[data-status-pill]');
				if (badge) {
					badge.textContent = 'İptal Edildi';
					badge.style.color = 'var(--coral)';
				}
				btn.remove();
				window.BasarEffects?.broadcastUpdate();
				window.BasarEffects?.showToast('Randevu İptal Edildi', 'İptal bildirimi hesabınıza kaydedildi.');
			} else {
				btn.disabled = false;
			}
		});
	});

	// 4. Üyelik Giriş & Kayıt Formları
	const loginForm = document.getElementById('bs-login-form');
	const regForm = document.getElementById('bs-register-form');

	// BFCache (Geri butonuna basıldığında) durumunda butonları ve mesajları sıfırla
	window.addEventListener('pageshow', () => {
		if (loginForm) {
			const sBtn = loginForm.querySelector('button[type="submit"]');
			if (sBtn) sBtn.disabled = false;
			const msg = document.getElementById('bs-login-msg');
			if (msg && msg.textContent === 'Giriş yapılıyor...') msg.textContent = '';
		}
		if (regForm) {
			const rBtn = regForm.querySelector('button[type="submit"]');
			if (rBtn) rBtn.disabled = false;
			const msg = document.getElementById('bs-register-msg');
			if (msg && msg.textContent === 'Hesap oluşturuluyor...') msg.textContent = '';
		}
	});

	if (loginForm) {
		attachLiveValidation(loginForm);
		loginForm.addEventListener('submit', async (e) => {
			e.preventDefault();
			if (!validateForm(loginForm)) return;
			const fd = new FormData(loginForm);
			const msgEl = document.getElementById('bs-login-msg');
			const submitBtn = loginForm.querySelector('button[type="submit"]');
			if (submitBtn) submitBtn.disabled = true;
			if (msgEl) {
				msgEl.textContent = 'Giriş yapılıyor...';
				msgEl.style.color = 'var(--gold)';
			}
			try {
				const res = await fetch(`${bsConfig.restUrl}/auth/login`, {
					method: 'POST',
					credentials: 'include',
					headers: { 'Content-Type': 'application/json' },
					body: JSON.stringify(Object.fromEntries(fd.entries()))
				});
				const data = await res.json();
				if (res.ok && data.redirect) {
					window.location.replace(data.redirect);
				} else if (msgEl) {
					msgEl.textContent = data.message || 'Giriş yapılamadı.';
					msgEl.style.color = 'var(--coral)';
					if (submitBtn) submitBtn.disabled = false;
				}
			} catch (err) {
				if (msgEl) {
					msgEl.textContent = 'Bağlantı hatası oluştu.';
					msgEl.style.color = 'var(--coral)';
				}
				if (submitBtn) submitBtn.disabled = false;
			}
		});
	}

	if (regForm) {
		attachLiveValidation(regForm);
		regForm.addEventListener('submit', async (e) => {
			e.preventDefault();
			if (!validateForm(regForm)) return;
			const fd = new FormData(regForm);
			const msgEl = document.getElementById('bs-register-msg');
			const submitBtn = regForm.querySelector('button[type="submit"]');
			if (submitBtn) submitBtn.disabled = true;
			if (msgEl) {
				msgEl.textContent = 'Hesap oluşturuluyor...';
				msgEl.style.color = 'var(--gold)';
			}
			try {
				const res = await fetch(`${bsConfig.restUrl}/auth/register`, {
					method: 'POST',
					credentials: 'include',
					headers: { 'Content-Type': 'application/json' },
					body: JSON.stringify(Object.fromEntries(fd.entries()))
				});
				const data = await res.json();
				if (res.ok && data.redirect) {
					window.location.replace(data.redirect);
				} else if (msgEl) {
					msgEl.textContent = data.message || 'Kayıt oluşturulamadı.';
					msgEl.style.color = 'var(--coral)';
					if (submitBtn) submitBtn.disabled = false;
				}
			} catch (err) {
				if (msgEl) {
					msgEl.textContent = 'Bağlantı hatası oluştu.';
					msgEl.style.color = 'var(--coral)';
				}
				if (submitBtn) submitBtn.disabled = false;
			}
		});
	}
});
