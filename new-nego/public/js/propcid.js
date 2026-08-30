/* ==========================================================================
   PropCid — shell behaviour (vanilla JS, no framework)
   --------------------------------------------------------------------------
   Everything is delegated off `document` and driven by `data-pc-*` attributes,
   so partials rendered later (modals, drawers, injected rows) work without
   re-initialising anything.
   ========================================================================== */

(function () {
    'use strict';

    /* ── Sidebar drawer (mobile / tablet) ────────────────────────────────── */

    var sidebar = null;
    var backdrop = null;

    function drawer(open) {
        sidebar = sidebar || document.querySelector('[data-pc-sidebar]');
        backdrop = backdrop || document.querySelector('[data-pc-backdrop]');
        if (!sidebar) return;

        sidebar.classList.toggle('is-open', open);
        if (backdrop) backdrop.classList.toggle('is-open', open);
        document.body.style.overflow = open ? 'hidden' : '';

        var toggle = document.querySelector('[data-pc-toggle="sidebar"]');
        if (toggle) toggle.setAttribute('aria-expanded', String(open));
    }

    document.addEventListener('click', function (event) {
        if (event.target.closest('[data-pc-toggle="sidebar"]')) {
            event.preventDefault();
            drawer(!document.querySelector('[data-pc-sidebar]').classList.contains('is-open'));
            return;
        }

        if (event.target.closest('[data-pc-backdrop]') || event.target.closest('[data-pc-close="sidebar"]')) {
            drawer(false);
        }
    });

    /* Close the drawer once a nav link is followed on small screens. */
    document.addEventListener('click', function (event) {
        if (event.target.closest('.pc-sidebar .pc-navlink') && window.innerWidth < 992) drawer(false);
    });

    window.addEventListener('resize', function () {
        if (window.innerWidth >= 992) drawer(false);
    });

    /* ── Global search ───────────────────────────────────────────────────── */

    function searchWidget(root) {
        var input = root.querySelector('input');
        var list = root.querySelector('[data-pc-search-results]');
        if (!input || !list) return;

        var index = [];
        try { index = JSON.parse(root.getAttribute('data-pc-search') || '[]'); } catch (error) { index = []; }

        function render(query) {
            var q = query.trim().toLowerCase();
            if (!q) { list.classList.remove('is-open'); list.innerHTML = ''; return; }

            var hits = index.filter(function (row) {
                return (row.label + ' ' + (row.meta || '')).toLowerCase().indexOf(q) !== -1;
            }).slice(0, 6);

            list.innerHTML = hits.length
                ? hits.map(function (row) {
                    return '<a class="pc-search__result" href="' + row.href + '">' +
                        '<strong>' + row.label + '</strong><span>' + (row.meta || '') + '</span></a>';
                }).join('')
                : '<div class="px-2 py-3 text-center pc-text-xs pc-text-muted">No matches</div>';

            list.classList.add('is-open');
        }

        input.addEventListener('input', function () { render(input.value); });
        input.addEventListener('focus', function () { render(input.value); });

        document.addEventListener('click', function (event) {
            if (!root.contains(event.target)) list.classList.remove('is-open');
        });

        input.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') { input.blur(); list.classList.remove('is-open'); }
        });
    }

    /* "/" focuses search the way Linear and GitHub do. */
    document.addEventListener('keydown', function (event) {
        if (event.key !== '/' || event.metaKey || event.ctrlKey) return;
        var tag = (event.target.tagName || '').toLowerCase();
        if (tag === 'input' || tag === 'textarea' || event.target.isContentEditable) return;

        var input = document.querySelector('[data-pc-search] input');
        if (input) { event.preventDefault(); input.focus(); }
    });

    /* ── Toasts ──────────────────────────────────────────────────────────── */

    var TONES = {
        success: ['bi-check-circle-fill', 'pc-tone-green'],
        error:   ['bi-x-circle-fill', 'pc-tone-red'],
        warning: ['bi-exclamation-triangle-fill', 'pc-tone-amber'],
        info:    ['bi-info-circle-fill', 'pc-tone-brand']
    };

    function host() {
        var el = document.querySelector('.pc-toast-host');
        if (!el) {
            el = document.createElement('div');
            el.className = 'pc-toast-host';
            document.body.appendChild(el);
        }
        return el;
    }

    function toast(type, title, message) {
        var tone = TONES[type] || TONES.info;
        var el = document.createElement('div');
        el.className = 'pc-card p-3 d-flex gap-2 align-items-start shadow';
        el.style.cssText = 'min-width:min(21rem,90vw);max-width:22rem';
        el.setAttribute('role', 'status');
        el.innerHTML =
            '<span class="pc-notice__icon ' + tone[1] + '"><i class="bi ' + tone[0] + '"></i></span>' +
            '<div class="flex-grow-1 min-w-0">' +
                '<p class="pc-text-sm fw-bold pc-text-ink mb-0">' + title + '</p>' +
                (message ? '<p class="pc-text-xs pc-text-muted mb-0 mt-1">' + message + '</p>' : '') +
            '</div>' +
            '<button type="button" class="btn-close btn-sm" aria-label="Dismiss"></button>';

        el.querySelector('.btn-close').addEventListener('click', function () { el.remove(); });
        host().appendChild(el);
        setTimeout(function () { el.remove(); }, 4200);
    }

    /* <button data-pc-toast="success" data-pc-toast-title="Saved"> */
    document.addEventListener('click', function (event) {
        var trigger = event.target.closest('[data-pc-toast]');
        if (!trigger) return;
        toast(
            trigger.getAttribute('data-pc-toast'),
            trigger.getAttribute('data-pc-toast-title') || 'Done',
            trigger.getAttribute('data-pc-toast-message') || ''
        );
    });

    /* ── Favourite / save toggle ─────────────────────────────────────────── */

    document.addEventListener('click', function (event) {
        var fav = event.target.closest('[data-pc-fav]');
        if (!fav) return;
        event.preventDefault();

        var on = fav.classList.toggle('is-on');
        var icon = fav.querySelector('i');
        if (icon) icon.className = 'bi ' + (on ? 'bi-heart-fill' : 'bi-heart');
        fav.setAttribute('aria-pressed', String(on));
    });

    /* ── Table filtering ─────────────────────────────────────────────────── */

    /* <input data-pc-filter="#offers"> filters rows of the target table. */
    document.addEventListener('input', function (event) {
        var input = event.target.closest('[data-pc-filter]');
        if (!input) return;

        var table = document.querySelector(input.getAttribute('data-pc-filter'));
        if (!table) return;

        var q = input.value.trim().toLowerCase();
        var visible = 0;

        Array.prototype.forEach.call(table.querySelectorAll('tbody tr[data-pc-row]'), function (row) {
            var hit = !q || row.textContent.toLowerCase().indexOf(q) !== -1;
            row.hidden = !hit;
            if (hit) visible++;
        });

        var empty = table.parentElement.querySelector('[data-pc-empty]');
        if (empty) empty.hidden = visible !== 0;
    });

    /* ── Skeleton → content swap (loading demo) ──────────────────────────── */

    function revealSkeletons() {
        Array.prototype.forEach.call(document.querySelectorAll('[data-pc-skeleton-for]'), function (skeleton) {
            var target = document.querySelector(skeleton.getAttribute('data-pc-skeleton-for'));
            var delay = parseInt(skeleton.getAttribute('data-pc-delay') || '900', 10);

            setTimeout(function () {
                skeleton.hidden = true;
                if (target) target.hidden = false;
            }, delay);
        });
    }

    /* ── Boot ────────────────────────────────────────────────────────────── */

    document.addEventListener('DOMContentLoaded', function () {
        Array.prototype.forEach.call(document.querySelectorAll('[data-pc-search]'), searchWidget);
        revealSkeletons();

        if (window.bootstrap) {
            Array.prototype.forEach.call(
                document.querySelectorAll('[data-bs-toggle="tooltip"]'),
                function (el) { new window.bootstrap.Tooltip(el); }
            );
        }
    });

    window.PropCid = { toast: toast, drawer: drawer };
})();
