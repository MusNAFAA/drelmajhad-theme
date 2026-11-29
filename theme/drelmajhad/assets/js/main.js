/* Thème Dr Amine El Majhad — scripts légers, sans dépendance. */
(function () {
	'use strict';

	// Menu mobile.
	var toggle = document.querySelector('.nav-toggle');
	var nav = document.getElementById('site-nav');
	if (toggle && nav) {
		toggle.addEventListener('click', function () {
			var open = nav.classList.toggle('is-open');
			toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
		});
		nav.addEventListener('click', function (e) {
			if (e.target.closest('a')) {
				nav.classList.remove('is-open');
				toggle.setAttribute('aria-expanded', 'false');
			}
		});
	}

	// Carte Google chargée uniquement au clic.
	document.querySelectorAll('.map[data-map]').forEach(function (box) {
		var btn = box.querySelector('.map__btn');
		if (!btn) { return; }
		btn.addEventListener('click', function () {
			var f = document.createElement('iframe');
			f.src = box.getAttribute('data-map');
			f.loading = 'lazy';
			f.referrerPolicy = 'no-referrer-when-downgrade';
			f.title = btn.getAttribute('data-title') || btn.textContent.trim();
			box.innerHTML = '';
			box.appendChild(f);
			box.classList.add('is-loaded');
		});
	});

	// Événements Analytics : appel_cabinet (tel:) et whatsapp_cabinet (wa.me), avec l'emplacement du clic.
	document.addEventListener('click', function (e) {
		var a = e.target.closest('a[href]');
		if (!a) { return; }
		var href = a.getAttribute('href') || '';
		var name = href.indexOf('tel:') === 0 ? 'appel_cabinet' : (href.indexOf('wa.me/') !== -1 ? 'whatsapp_cabinet' : '');
		if (!name) { return; }
		var sec = a.closest('[id]');
		var where = a.closest('.callbar') ? 'callbar' : (a.closest('.site-header') ? 'header' : (a.closest('.hero') ? 'hero' : (sec ? sec.id : 'page')));
		var params = { link_url: href, link_location: where, language: document.documentElement.lang };
		if (typeof window.gtag === 'function') {
			window.gtag('event', name, params);
		} else if (Array.isArray(window.dataLayer)) {
			window.dataLayer.push(Object.assign({ event: name }, params));
		}
	});
})();
