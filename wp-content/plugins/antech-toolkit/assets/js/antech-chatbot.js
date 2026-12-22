/**
 * Antech AI Assistant Frontend Controller (Vanilla JS, Zero Dependencies).
 * Su dung textContent de chong XSS, goi REST API noi bo kem X-WP-Nonce.
 */
(function () {
	'use strict';

	if (typeof window.AntechChatbotConfig === 'undefined') {
		return;
	}

	var config = window.AntechChatbotConfig;
	var toggleBtn = document.getElementById('antech-chat-toggle');
	var panel = document.getElementById('antech-chat-panel');
	var closeBtn = document.getElementById('antech-chat-close');
	var messagesEl = document.getElementById('antech-chat-messages');
	var form = document.getElementById('antech-chat-form');
	var input = document.getElementById('antech-chat-input');
	var submitBtn = document.getElementById('antech-chat-submit');

	if (!toggleBtn || !panel || !messagesEl || !form || !input) {
		return;
	}

	var initialized = false;

	function appendMessage(text, sender) {
		var div = document.createElement('div');
		div.className = 'antech-chat-msg antech-chat-msg--' + sender;
		div.textContent = text;
		messagesEl.appendChild(div);
		messagesEl.scrollTop = messagesEl.scrollHeight;
		return div;
	}

	function openPanel() {
		panel.hidden = false;
		toggleBtn.setAttribute('aria-expanded', 'true');
		if (!initialized) {
			appendMessage(config.welcome || 'Xin chào! Antech có thể hỗ trợ gì cho bạn?', 'bot');
			initialized = true;
		}
		input.focus();
	}

	function closePanel() {
		panel.hidden = true;
		toggleBtn.setAttribute('aria-expanded', 'false');
	}

	toggleBtn.addEventListener('click', function () {
		if (panel.hidden) {
			openPanel();
		} else {
			closePanel();
		}
	});

	if (closeBtn) {
		closeBtn.addEventListener('click', closePanel);
	}

	document.addEventListener('keydown', function (event) {
		if (event.key === 'Escape' && !panel.hidden) {
			closePanel();
		}
	});

	function refreshNonce() {
		var separator = config.ajaxUrl.indexOf('?') === -1 ? '?' : '&';
		return fetch(config.ajaxUrl + separator + 'action=antech_chat_nonce', {
			method: 'GET',
			credentials: 'same-origin',
			cache: 'no-store'
		})
			.then(function (res) {
				return res.json();
			})
			.then(function (payload) {
				if (payload && payload.success && payload.data && payload.data.nonce) {
					config.nonce = payload.data.nonce;
					return true;
				}
				return false;
			});
	}

	function sendChat(message, canRetry) {
		return fetch(config.restUrl, {
			method: 'POST',
			credentials: 'same-origin',
			headers: {
				'Content-Type': 'application/json',
				'X-WP-Nonce': config.nonce
			},
			body: JSON.stringify({ message: message })
		}).then(function (response) {
			return response
				.json()
				.catch(function () {
					return {};
				})
				.then(function (data) {
					var isNonceError =
						response.status === 403 &&
						data &&
						(data.code === 'rest_cookie_invalid_nonce' || data.code === 'antech_invalid_nonce');

					if (isNonceError && canRetry && config.ajaxUrl) {
						return refreshNonce().then(function (refreshed) {
							if (refreshed) {
								return sendChat(message, false);
							}
							return data;
						});
					}

					return data;
				});
		});
	}

	form.addEventListener('submit', function (event) {
		event.preventDefault();
		var message = input.value.trim();
		if (!message) {
			return;
		}

		appendMessage(message, 'user');
		input.value = '';
		input.disabled = true;
		submitBtn.disabled = true;

		var loadingEl = appendMessage('Đang suy nghĩ...', 'bot');

		sendChat(message, true)
			.then(function (data) {
				loadingEl.textContent = (data && data.reply)
					? data.reply
					: (data && data.message ? data.message : 'Xin lỗi, hiện không nhận được phản hồi.');
			})
			.catch(function () {
				loadingEl.textContent = 'Lỗi kết nối mạng. Vui lòng thử lại sau hoặc nhắn Zalo Antech!';
			})
			.finally(function () {
				input.disabled = false;
				submitBtn.disabled = false;
				input.focus();
				messagesEl.scrollTop = messagesEl.scrollHeight;
			});
	});
})();
