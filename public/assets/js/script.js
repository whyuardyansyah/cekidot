(function () {
    var prefetchedUrls = new Set();
    var MAX_PREFETCH = 16;

    function isSaveDataEnabled() {
        return !!(navigator.connection && navigator.connection.saveData);
    }

    function canPrefetch(anchor) {
        if (!anchor || !anchor.href) return false;
        if (anchor.hasAttribute('download') || anchor.hasAttribute('data-no-prefetch')) return false;
        if (anchor.target && anchor.target !== '_self') return false;

        var rawHref = anchor.getAttribute('href') || '';
        if (!rawHref || rawHref.charAt(0) === '#' || rawHref.indexOf('javascript:') === 0 || rawHref.indexOf('mailto:') === 0 || rawHref.indexOf('tel:') === 0) {
            return false;
        }

        try {
            var parsed = new URL(anchor.href, window.location.origin);
            if (parsed.origin !== window.location.origin) return false;
            if (parsed.href === window.location.href) return false;
            if (parsed.pathname === '/logout' || parsed.pathname.indexOf('/storage/') === 0) return false;
            return true;
        } catch (err) {
            return false;
        }
    }

    function prefetchUrl(url) {
        if (!url || prefetchedUrls.has(url) || prefetchedUrls.size >= MAX_PREFETCH || isSaveDataEnabled()) {
            return;
        }
        prefetchedUrls.add(url);

        var link = document.createElement('link');
        if (link.relList && link.relList.supports && link.relList.supports('prefetch')) {
            link.rel = 'prefetch';
            link.as = 'document';
            link.href = url;
            document.head.appendChild(link);
            return;
        }

        if (typeof window.fetch === 'function') {
            window.fetch(url, {
                method: 'GET',
                credentials: 'same-origin',
                headers: { 'X-Purpose': 'prefetch' }
            }).catch(function () {});
        }
    }

    function showProgressBar() {
        var bar = document.getElementById('navProgressBar');
        if (!bar) return;
        bar.classList.add('active');
        bar.style.width = '35%';
        window.requestAnimationFrame(function () {
            bar.style.width = '78%';
        });
    }

    function resetProgressBar() {
        var bar = document.getElementById('navProgressBar');
        if (!bar) return;
        bar.classList.remove('active');
        bar.style.width = '0%';
    }

    function initFastNavigation() {
        document.addEventListener('pointerenter', function (e) {
            var target = e.target && e.target.closest ? e.target.closest('a[href]') : null;
            if (canPrefetch(target)) {
                prefetchUrl(target.href);
            }
        }, true);

        document.addEventListener('focusin', function (e) {
            var target = e.target && e.target.closest ? e.target.closest('a[href]') : null;
            if (canPrefetch(target)) {
                prefetchUrl(target.href);
            }
        }, true);

        document.addEventListener('touchstart', function (e) {
            var target = e.target && e.target.closest ? e.target.closest('a[href]') : null;
            if (canPrefetch(target)) {
                prefetchUrl(target.href);
            }
        }, { capture: true, passive: true });

        document.addEventListener('click', function (e) {
            if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) {
                return;
            }
            var target = e.target && e.target.closest ? e.target.closest('a[href]') : null;
            if (!target) return;
            var rawHref = target.getAttribute('href') || '';
            if (!rawHref || rawHref.charAt(0) === '#') return;
            if (target.target && target.target !== '_self') return;
            if (target.hasAttribute('download')) return;

            try {
                var parsed = new URL(target.href, window.location.origin);
                if (parsed.origin === window.location.origin && parsed.href !== window.location.href) {
                    showProgressBar();
                }
            } catch (err) {}
        });

        window.addEventListener('pageshow', resetProgressBar);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initFastNavigation);
    } else {
        initFastNavigation();
    }
})();
