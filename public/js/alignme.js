/* Shared helpers for every Alignment page: API calls, auth, toasts, dialogs, formatting.
 * Configuration comes from resources/views/partials/app.blade.php (window.APP). */
(function () {
    'use strict';

    const cfg = window.APP || {};
    const apiBaseUrl = String(cfg.apiBaseUrl || '').replace(/\/+$/, '');
    const baseUrl = String(cfg.baseUrl || '').replace(/\/+$/, '');
    if (!apiBaseUrl) console.warn('Alignment: API_BASE_URL is not configured (.env of the Laravel app).');

    /** Absolute URL of a page of this app, e.g. url('/project/3'). Works under a sub-folder too. */
    const url = (path = '/') => baseUrl + (path.startsWith('/') ? path : '/' + path);

    const getToken = () => { try { return localStorage.getItem('token'); } catch (_) { return null; } };

    function goToLogin() {
        try { localStorage.removeItem('token'); } catch (_) { }
        const here = location.pathname + location.search;
        location.href = url('/login') + '?next=' + encodeURIComponent(here);
    }

    /** Redirects to the login page when there is no token. Call at the top of protected pages. */
    function requireAuth() {
        const t = getToken();
        if (!t) goToLogin();
        return t;
    }

    function logout() {
        try { localStorage.removeItem('token'); sessionStorage.removeItem('am.me'); } catch (_) { }
        location.href = url('/login');
    }

    /** Where to go after signing in: the ?next= page of this app, or the dashboard. */
    function nextUrl() {
        const next = new URLSearchParams(location.search).get('next');
        return next && next.startsWith('/') && !next.startsWith('//') ? next : url('/dashboard');
    }

    // FastAPI answers {detail: "text"} or, for invalid input, {detail: [{loc, msg}, ...]}.
    function errorMessage(data, fallback) {
        const d = data && data.detail;
        if (typeof d === 'string') return d;
        if (Array.isArray(d)) {
            return d.map(e => {
                const field = Array.isArray(e.loc) ? e.loc.filter(x => x !== 'body' && x !== 'query').join('.') : '';
                return (field ? field + ': ' : '') + String(e.msg || '').replace(/^Value error, /, '');
            }).join('; ');
        }
        return fallback;
    }

    class ApiError extends Error {
        constructor(message, status, data) { super(message); this.status = status; this.data = data; }
    }

    /** fetch() against the API with the bearer token. Throws ApiError with a readable message. */
    async function api(path, options = {}) {
        const headers = { ...(options.headers || {}) };
        const token = getToken();
        if (token) headers.Authorization = 'Bearer ' + token;
        let body = options.body;
        if (body !== undefined && !(body instanceof FormData) && typeof body !== 'string') {
            body = JSON.stringify(body);
        }
        if (typeof body === 'string' && !headers['Content-Type']) headers['Content-Type'] = 'application/json';

        let res;
        try {
            res = await fetch(apiBaseUrl + path, { ...options, headers, body });
        } catch (err) {
            if (err.name === 'AbortError') throw err;
            throw new ApiError(`Cannot reach the Alignment API (${apiBaseUrl || 'not configured'}). Is the backend running?`, 0, null);
        }
        if (res.status === 401 && options.redirectOn401 !== false) {
            goToLogin();
            throw new ApiError('Your session has expired. Please sign in again.', 401, null);
        }
        if (!res.ok) {
            let data = null;
            try { data = await res.json(); } catch (_) { }
            throw new ApiError(errorMessage(data, `${res.status} ${res.statusText || 'Request failed'}`), res.status, data);
        }
        return res;
    }
    const getJSON = (path, options) => api(path, options).then(r => r.json());
    const send = (method) => (path, body, options = {}) => api(path, { ...options, method, body }).then(r => r.json());

    // ---------------------------------------------------------------- UI
    function toast(message, kind = 'info', ms = 4000) {
        let box = document.getElementById('toasts');
        if (!box) {
            box = document.createElement('div');
            box.id = 'toasts';
            box.className = 'fixed bottom-4 right-4 z-50 space-y-2 max-w-sm';
            document.body.appendChild(box);
        }
        box.setAttribute('aria-live', 'polite');
        const el = document.createElement('div');
        el.className = `toast toast-${kind}`;
        el.setAttribute('role', kind === 'error' ? 'alert' : 'status');
        el.textContent = message;
        box.appendChild(el);
        requestAnimationFrame(() => el.classList.add('show'));
        setTimeout(() => { el.classList.remove('show'); setTimeout(() => el.remove(), 300); }, ms);
    }

    /** Promise<boolean>. A small accessible modal instead of window.confirm. */
    function confirmDialog(title, text, { okLabel = 'Delete', danger = true } = {}) {
        return new Promise(resolve => {
            const wrap = document.createElement('div');
            wrap.className = 'fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4';
            wrap.innerHTML = `
                <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-6" role="dialog" aria-modal="true" aria-labelledby="dlgTitle">
                    <h3 id="dlgTitle" class="text-lg font-bold text-gray-900 mb-2"></h3>
                    <p class="text-gray-600 mb-6 break-words"></p>
                    <div class="flex gap-3 justify-end">
                        <button type="button" data-cancel class="px-4 py-2 rounded-lg bg-gray-100 text-gray-800 font-semibold hover:bg-gray-200">Cancel</button>
                        <button type="button" data-ok class="px-4 py-2 rounded-lg font-semibold text-white ${danger ? 'bg-red-600 hover:bg-red-700' : 'bg-indigo-600 hover:bg-indigo-700'}"></button>
                    </div>
                </div>`;
            wrap.querySelector('h3').textContent = title;
            wrap.querySelector('p').textContent = text;
            wrap.querySelector('[data-ok]').textContent = okLabel;
            const previous = document.activeElement;
            const done = (v) => {
                document.removeEventListener('keydown', onKey);
                wrap.remove();
                if (previous && previous.focus) previous.focus();
                resolve(v);
            };
            const onKey = (e) => { if (e.key === 'Escape') done(false); };
            wrap.addEventListener('click', (e) => { if (e.target === wrap) done(false); });
            wrap.querySelector('[data-cancel]').addEventListener('click', () => done(false));
            wrap.querySelector('[data-ok]').addEventListener('click', () => done(true));
            document.addEventListener('keydown', onKey);
            document.body.appendChild(wrap);
            wrap.querySelector('[data-ok]').focus();
        });
    }

    function download(blob, filename) {
        const a = document.createElement('a');
        a.href = URL.createObjectURL(blob);
        a.download = filename;
        document.body.appendChild(a);
        a.click();
        a.remove();
        setTimeout(() => URL.revokeObjectURL(a.href), 1000);
    }

    /** Filename from a Content-Disposition header, or the fallback. */
    function filenameFrom(res, fallback) {
        const m = /filename\*?=(?:UTF-8'')?"?([^";]+)"?/i.exec(res.headers.get('Content-Disposition') || '');
        return m ? decodeURIComponent(m[1]) : fallback;
    }

    // ---------------------------------------------------------------- formatting
    const esc = (s) => String(s ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
    const shortUri = (u) => String(u || '').split(/[#/]/).filter(Boolean).pop() || String(u || '');
    const fmtDate = (d) => d ? new Date(d).toLocaleDateString(undefined, { year: 'numeric', month: 'short', day: 'numeric' }) : '—';
    const pct = (x) => Math.round(Number(x || 0) * 100);
    const plural = (n, word, many) => `${n} ${n === 1 ? word : (many || word + 's')}`;

    window.AlignMe = {
        apiBaseUrl, baseUrl, url, getToken, requireAuth, logout, nextUrl, goToLogin,
        api, getJSON, post: send('POST'), patch: send('PATCH'), del: send('DELETE'), ApiError,
        toast, confirm: confirmDialog, download, filenameFrom,
        esc, shortUri, fmtDate, pct, plural,
    };
    // kept for older inline scripts
    window.apiBaseUrl = apiBaseUrl;

    // ---------- top navigation (partials/nav): user name, initials, sign out ----------
    async function initNav() {
        const nav = document.getElementById('amNav');
        if (!nav || !getToken()) return;
        document.getElementById('amSignOut')?.addEventListener('click', logout);
        let me = null;
        try { me = JSON.parse(sessionStorage.getItem('am.me') || 'null'); } catch (_) { }
        if (!me || me.token !== getToken().slice(-16)) {
            try {
                const u = await getJSON('/me');
                me = { name: u.name, email: u.email, token: getToken().slice(-16) };
                sessionStorage.setItem('am.me', JSON.stringify(me));
            } catch (_) { return; }  // getJSON already sends expired sessions to the login page
        }
        const initials = (me.name || me.email || '?').trim().split(/\s+/).slice(0, 2).map(w => w[0]).join('').toUpperCase();
        document.getElementById('amAvatar').textContent = initials;
        const n = document.getElementById('amUserName');
        n.textContent = me.name; n.title = me.email || '';
    }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', initNav); else initNav();
})();
