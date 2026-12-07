(() => {
    const root = document.querySelector('[data-diario]');
    if (!root) return;
    const thumbs = [...root.querySelectorAll('.diario-thumb')];
    const strip = root.querySelector('.diario-thumbs');
    const main = root.querySelector('.diario-main');
    const img = main.querySelector('img');
    const dialog = root.querySelector('dialog');
    const large = dialog.querySelector('img');
    let index = 0;
    const lightboxCount = dialog.querySelector('.diario-lightbox-count');

    function updateLightboxCount() {
        if (lightboxCount) lightboxCount.textContent = `${String(index + 1).padStart(2, '0')} / ${thumbs.length}`;
    }

    function enableSwipe(element) {
        let start = null;
        let suppressClickUntil = 0;
        element.addEventListener('touchstart', e => {
            start = e.touches.length === 1 ? {x: e.touches[0].clientX, y: e.touches[0].clientY} : null;
            suppressClickUntil = 0;
        }, {passive: true});
        element.addEventListener('touchmove', e => {
            if (e.touches.length !== 1) start = null;
        }, {passive: true});
        element.addEventListener('touchcancel', () => {
            start = null;
        }, {passive: true});
        element.addEventListener('touchend', e => {
            if (!start || e.touches.length || !e.changedTouches.length) {
                start = null;
                return;
            }
            const dx = e.changedTouches[0].clientX - start.x;
            const dy = e.changedTouches[0].clientY - start.y;
            start = null;
            if (Math.abs(dx) < 45 || Math.abs(dx) < Math.abs(dy) * 1.3) return;
            if (e.cancelable) e.preventDefault();
            suppressClickUntil = Date.now() + 500;
            show(index + (dx < 0 ? 1 : -1));
        }, {passive: false});
        element.addEventListener('click', e => {
            if (Date.now() < suppressClickUntil && e.detail !== 0) {
                e.preventDefault();
                e.stopImmediatePropagation();
            }
        }, true);
    }

    enableSwipe(main);
    enableSwipe(large);

    function show(n) {
        index = (n + thumbs.length) % thumbs.length;
        const thumb = thumbs[index];
        updateLightboxCount();
        main.href = thumb.href;
        img.src = thumb.href;
        img.alt = `Fotografia ${index + 1} del laboratorio`;
        if (dialog.open) {
            large.src = img.src;
            large.alt = img.alt;
        }
        root.querySelector('.diario-count strong').textContent = String(index + 1).padStart(2, '0');
        root.querySelector('.diario-progress').value = index + 1;
        root.querySelector('.diario-title').textContent = thumb.dataset.title;
        root.querySelector('.diario-description').textContent = thumb.dataset.description;
        thumbs.forEach((t, i) => i === index ? t.setAttribute('aria-current', 'true') : t.removeAttribute('aria-current'));
        const a = thumb.getBoundingClientRect(), b = strip.getBoundingClientRect();
        if (a.left < b.left || a.right > b.right) strip.scrollBy({
            left: a.left - b.left - (b.width - a.width) / 2,
            behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth'
        });
    }

    thumbs.forEach((t, i) => t.addEventListener('click', e => {
        e.preventDefault();
        show(i);
    }));
    root.querySelectorAll('[data-prev]').forEach(b => b.addEventListener('click', () => show(index - 1)));
    root.querySelectorAll('[data-next]').forEach(b => b.addEventListener('click', () => show(index + 1)));
    root.querySelector('.diario-controls').hidden = thumbs.length < 2;
    main.addEventListener('click', e => {
        if (typeof dialog.showModal !== 'function') return;
        e.preventDefault();
        large.src = img.src;
        large.alt = img.alt;
        updateLightboxCount();
        dialog.showModal();
    });
    dialog.querySelector('[data-close]').addEventListener('click', () => dialog.close());
    document.addEventListener('keydown', e => {
        if (e.defaultPrevented || !['ArrowLeft', 'ArrowRight'].includes(e.key) || e.altKey || e.ctrlKey || e.metaKey || e.shiftKey) return;
        if (e.target.closest?.('input, textarea, select, [contenteditable]')) return;
        const rect = root.getBoundingClientRect();
        if (!dialog.open && !(rect.top < innerHeight && rect.bottom > 0)) return;
        e.preventDefault();
        show(index + (e.key === 'ArrowLeft' ? -1 : 1));
    });
})();
