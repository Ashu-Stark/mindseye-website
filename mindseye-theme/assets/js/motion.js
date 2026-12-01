/**
 * MindsEye motion layer: scroll reveals, stat counters,
 * hero parallax, header state and a scroll progress bar.
 * Everything is progressive: without JS (or with reduced motion) the page is fully static.
 */
(function () {
	'use strict';

	var root = document.documentElement;
	var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	/* ---------- Header state + progress bar (cheap, always on) ---------- */
	var bar = document.createElement('div');
	bar.className = 'me-progress';
	bar.setAttribute('aria-hidden', 'true');
	document.body.appendChild(bar);

	var header = document.querySelector('.wp-site-blocks > header.wp-block-template-part');
	var hero = document.querySelector('.me-hero');
	var heroImg = hero && hero.querySelector('.wp-block-cover__image-background');

	var ticking = false;
	function onScroll() {
		if (ticking) return;
		ticking = true;
		requestAnimationFrame(function () {
			var y = window.scrollY;
			var max = document.documentElement.scrollHeight - window.innerHeight;
			bar.style.transform = 'scaleX(' + (max > 0 ? y / max : 0) + ')';
			if (header) header.classList.toggle('is-scrolled', y > 24);

			if (!reduce) {
				if (heroImg && y < window.innerHeight * 1.2) {
					heroImg.style.transform = 'translate3d(0,' + y * 0.25 + 'px,0) scale(1.08)';
				}
			}
			ticking = false;
		});
	}

	if (reduce) {
		window.addEventListener('scroll', onScroll, { passive: true });
		onScroll();
		return;
	}


	root.classList.add('me-motion');

	/* ---------- Scroll reveal ---------- */
	var groups = [
		// [selector, stagger children?]
		['.wp-block-post-content > .alignfull .me-eyebrow', false],
		['.wp-block-post-content > .alignfull h1, .wp-block-post-content > .alignfull h2', false],
		['.me-stat-strip > .wp-block-group', true],
		['.me-card', true],
		['.me-step', true],
		['.me-gallery > figure', true],
		['.me-client-row > p', true],
		['.me-faq details', true],
		['.me-channel', true],
		['.me-form', false],
		['.wp-block-post-content .wp-block-column > .wp-block-image', false],
		['.wp-block-post-content .wp-block-buttons', false],
		['footer.wp-block-template-part .wp-block-column', true]
	];
	var seen = new Set();
	var targets = [];
	groups.forEach(function (g) {
		document.querySelectorAll(g[0]).forEach(function (el) {
			if (seen.has(el) || el.closest('.me-hero')) return;
			seen.add(el);
			el.classList.add('me-reveal');
			if (g[1]) {
				var sibs = Array.prototype.filter.call(el.parentElement.children, function (c) {
					return c.tagName === el.tagName;
				});
				el.style.setProperty('--me-delay', Math.min(sibs.indexOf(el), 7) * 90 + 'ms');
			}
			targets.push(el);
		});
	});

	var io = new IntersectionObserver(function (entries) {
		entries.forEach(function (e) {
			if (e.isIntersecting) {
				e.target.classList.add('is-in');
				io.unobserve(e.target);
			}
		});
	}, { rootMargin: '0px 0px -8% 0px', threshold: 0.12 });
	targets.forEach(function (t) { io.observe(t); });

	/* ---------- Per-block animations chosen in the editor ---------- */
	document.querySelectorAll('.me-anim').forEach(function (el) {
		if (el.dataset.meDelay) el.style.setProperty('--me-anim-delay', el.dataset.meDelay + 'ms');
		if (el.classList.contains('me-reveal')) el.classList.remove('me-reveal');
		io.observe(el);
	});

	/* ---------- Stat counters ---------- */
	var counterIO = new IntersectionObserver(function (entries) {
		entries.forEach(function (e) {
			if (!e.isIntersecting) return;
			counterIO.unobserve(e.target);
			var el = e.target;
			var text = el.textContent.trim();
			var m = text.match(/^([^\d]*)([\d.]+)(.*)$/);
			if (!m) return;
			var end = parseFloat(m[2]);
			var decimals = (m[2].split('.')[1] || '').length;
			var start = performance.now();
			var dur = 1600;
			(function step(now) {
				var t = Math.min(1, (now - start) / dur);
				var eased = 1 - Math.pow(1 - t, 4);
				el.textContent = m[1] + (end * eased).toFixed(decimals) + m[3];
				if (t < 1) requestAnimationFrame(step);
				else el.textContent = text;
			})(start);
		});
	}, { threshold: 0.6 });
	document.querySelectorAll('.me-stat-number').forEach(function (n) { counterIO.observe(n); });

	/* ---------- Hero entrance ---------- */
	if (hero) {
		requestAnimationFrame(function () { hero.classList.add('is-ready'); });
	}

	window.addEventListener('scroll', onScroll, { passive: true });
	window.addEventListener('resize', onScroll);
	onScroll();
})();
