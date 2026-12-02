/**
 * Başar Spor — Başar AI Asistan (Canlı Tesis & Koçluk Sohbet Botu)
 */
document.addEventListener('DOMContentLoaded', () => {
	const fab = document.getElementById('bs-ai-fab');
	const drawer = document.getElementById('bs-ai-drawer');
	const closeBtn = document.getElementById('bs-ai-close');
	const clearBtn = document.getElementById('bs-ai-clear');
	const msgList = document.getElementById('bs-ai-messages');
	const chipsEl = document.getElementById('bs-ai-chips');
	const form = document.getElementById('bs-ai-form');
	const input = document.getElementById('bs-ai-input');
	const sendBtn = document.getElementById('bs-ai-send');

	if (!fab || !drawer || !msgList || !form || !input) return;

	const STORAGE_KEY = 'basarSporAiHistory';
	const DEFAULT_CHIPS = [
		'Antrenör öner',
		'PT paket fiyatları',
		'Konaklama + Ders (%12)',
		'Canlı doluluk & kafe',
		'Salon kiralama'
	];

	const WELCOME_MSG = {
		role: 'bot',
		text: 'Merhaba! Ben **Başar AI Asistan**.\n\nAntrenör seçimi, PT paketleri, **%12 indirimli Konaklama + Ders** kombineleri, salon kiralama ve anlık doluluk hakkında size yardımcı olabilirim.',
		actions: []
	};

	let history = [];
	try {
		const raw = sessionStorage.getItem(STORAGE_KEY);
		if (raw) {
			const parsed = JSON.parse(raw);
			if (Array.isArray(parsed) && parsed.length) history = parsed;
		}
	} catch (e) {}

	if (!history.length) {
		history = [WELCOME_MSG];
	}

	const saveHistory = () => {
		try {
			sessionStorage.setItem(STORAGE_KEY, JSON.stringify(history.slice(-24)));
		} catch (e) {}
	};

	const escapeHtml = (str) => String(str)
		.replace(/&/g, '&amp;')
		.replace(/</g, '&lt;')
		.replace(/>/g, '&gt;')
		.replace(/"/g, '&quot;')
		.replace(/'/g, '&#39;');

	const formatMessageHtml = (text) => {
		return escapeHtml(text)
			.replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>')
			.replace(/\n/g, '<br>');
	};

	const renderChips = (chips) => {
		if (!chipsEl) return;
		const list = Array.isArray(chips) && chips.length ? chips : DEFAULT_CHIPS;
		chipsEl.innerHTML = '';
		list.slice(0, 4).forEach((label) => {
			const btn = document.createElement('button');
			btn.type = 'button';
			btn.className = 'bs-ai-chip';
			btn.textContent = label;
			btn.addEventListener('click', () => {
				sendQuery(label);
			});
			chipsEl.appendChild(btn);
		});
	};

	const appendMessageNode = (item) => {
		const wrap = document.createElement('div');
		wrap.className = `bs-ai-msg ${item.role === 'user' ? 'bs-ai-msg-user' : 'bs-ai-msg-bot'}`;
		wrap.innerHTML = formatMessageHtml(item.text || '');

		if (item.role === 'bot' && Array.isArray(item.actions) && item.actions.length) {
			const actionsBox = document.createElement('div');
			actionsBox.className = 'bs-ai-actions';
			item.actions.forEach((act) => {
				if (!act || !act.label || !act.url) return;
				const a = document.createElement('a');
				a.className = 'bs-ai-action-btn';
				a.href = act.url;
				a.textContent = act.label + ' →';
				actionsBox.appendChild(a);
			});
			wrap.appendChild(actionsBox);
		}

		msgList.appendChild(wrap);
		msgList.scrollTop = msgList.scrollHeight;
	};

	const renderAll = () => {
		msgList.innerHTML = '';
		history.forEach(appendMessageNode);
		renderChips(DEFAULT_CHIPS);
	};

	const setOpen = (open) => {
		drawer.classList.toggle('is-open', open);
		drawer.setAttribute('aria-hidden', open ? 'false' : 'true');
		fab.setAttribute('aria-expanded', open ? 'true' : 'false');
		if (open) {
			const a11yDrawer = document.getElementById('bs-a11y-drawer');
			const a11yFab = document.getElementById('bs-a11y-fab');
			a11yDrawer?.classList.remove('is-open');
			a11yFab?.setAttribute('aria-expanded', 'false');
			setTimeout(() => input.focus(), 60);
			msgList.scrollTop = msgList.scrollHeight;
		}
	};

	const sendQuery = async (text) => {
		const clean = (text || '').trim();
		if (!clean) return;

		const userMsg = { role: 'user', text: clean };
		history.push(userMsg);
		appendMessageNode(userMsg);
		saveHistory();

		input.value = '';
		input.disabled = true;
		if (sendBtn) sendBtn.disabled = true;

		const typingEl = document.createElement('div');
		typingEl.className = 'bs-ai-msg bs-ai-msg-bot';
		typingEl.innerHTML = '<div class="bs-ai-typing" aria-label="Yanıt hazırlanıyor"><span></span><span></span><span></span></div>';
		msgList.appendChild(typingEl);
		msgList.scrollTop = msgList.scrollHeight;

		try {
			const restUrl = (typeof bsConfig !== 'undefined' && bsConfig.restUrl)
				? `${bsConfig.restUrl}/ai-chat`
				: '/BasarSpor/wp-json/basarspor/v1/ai-chat';

			const headers = { 'Content-Type': 'application/json' };
			if (typeof bsConfig !== 'undefined' && bsConfig.isLoggedIn && bsConfig.nonce) {
				headers['X-WP-Nonce'] = bsConfig.nonce;
			}

			const res = await fetch(restUrl, {
				method: 'POST',
				headers,
				body: JSON.stringify({
					message: clean,
					page: window.location.pathname
				})
			});
			const data = await res.json();
			typingEl.remove();

			const botMsg = {
				role: 'bot',
				text: (data && data.reply) ? data.reply : 'Şu an yanıt üretilirken kısa bir sorun oluştu. Lütfen tekrar deneyin.',
				actions: (data && Array.isArray(data.actions)) ? data.actions : []
			};
			history.push(botMsg);
			appendMessageNode(botMsg);
			saveHistory();
			if (data && Array.isArray(data.suggestions)) {
				renderChips(data.suggestions);
			}
		} catch (err) {
			typingEl.remove();
			const errMsg = {
				role: 'bot',
				text: 'Bağlantı kurulamadı. Dilerseniz doğrudan rezervasyon sayfasından işlemlerinize devam edebilirsiniz.',
				actions: [
					{
						label: 'Rezervasyon Sayfası',
						url: (typeof bsConfig !== 'undefined' && bsConfig.homeUrl ? bsConfig.homeUrl : '/') + 'rezervasyon/'
					}
				]
			};
			history.push(errMsg);
			appendMessageNode(errMsg);
			saveHistory();
		} finally {
			input.disabled = false;
			if (sendBtn) sendBtn.disabled = false;
			input.focus();
		}
	};

	fab.addEventListener('click', () => {
		setOpen(!drawer.classList.contains('is-open'));
	});

	if (closeBtn) {
		closeBtn.addEventListener('click', () => setOpen(false));
	}

	if (clearBtn) {
		clearBtn.addEventListener('click', () => {
			history = [WELCOME_MSG];
			saveHistory();
			renderAll();
		});
	}

	form.addEventListener('submit', (e) => {
		e.preventDefault();
		sendQuery(input.value);
	});

	window.addEventListener('keydown', (e) => {
		if (e.altKey && (e.key === 'a' || e.key === 'A')) {
			e.preventDefault();
			setOpen(!drawer.classList.contains('is-open'));
		}
		if (e.key === 'Escape' && drawer.classList.contains('is-open')) {
			setOpen(false);
		}
	});

	renderAll();
});
