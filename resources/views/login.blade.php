<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign in - Alignment</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @include('partials.app')
</head>

<body class="app-bg min-h-screen">
<div class="min-h-screen lg:grid lg:grid-cols-[minmax(0,5fr)_minmax(0,6fr)]">
    @include('partials.auth-aside')

    <div class="flex flex-col min-h-screen">
        <header class="flex items-center justify-between gap-3 px-5 sm:px-8 py-4">
            <a href="{{ url('/') }}" class="am-brand lg:invisible" aria-label="Alignment home">
                <span class="am-logo"><img src="{{ asset('img/favicon.png') }}" alt=""></span>
                <span>Alignment</span>
            </a>
            <a href="{{ url('/') }}" class="text-sm font-semibold text-gray-600 hover:text-indigo-700">&larr; Back to home</a>
        </header>

        <main class="flex-1 flex items-center justify-center px-4 pb-10">
        <div class="w-full max-w-md">
        <div id="card" class="am-card p-7 sm:p-10">
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">Sign in</h1>
            <p class="text-gray-500 mt-1.5 mb-7">Welcome back. Sign in to continue to your projects.</p>

            <form id="loginForm" class="space-y-6" novalidate>

                <!-- Error message -->
                <div id="formError" role="alert" aria-live="assertive" hidden
                    class="flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    <svg class="w-5 h-5 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                    </svg>
                    <span id="formErrorText"></span>
                </div>

                <!-- Email Input -->
                <div>
                    <label for="email" class="auth-label">Email address</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                            </svg>
                        </div>
                        <input type="email" id="email" name="email" required autofocus
                            autocomplete="username" autocapitalize="none" spellcheck="false"
                            placeholder="name@example.com"
                            class="auth-input pl-11 pr-4" />
                    </div>
                </div>

                <!-- Password Input -->
                <div>
                    <label for="password" class="auth-label">Password</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>
                        <input type="password" id="password" name="password" required
                            autocomplete="current-password" placeholder="Enter your password"
                            class="auth-input pl-11 pr-12" />
                        <button type="button" id="togglePassword" aria-label="Show password" aria-pressed="false"
                            class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400 hover:text-gray-600 focus:outline-none focus-visible:text-indigo-600">
                            <svg id="eyeOn" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <svg id="eyeOff" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                            </svg>
                        </button>
                    </div>
                    <p id="capsHint" class="mt-2 text-xs text-amber-600" hidden>Caps Lock is on.</p>
                </div>

                <!-- Submit Button -->
                <button type="submit" id="submitBtn" class="am-primary">
                    <span id="submitText">Sign In</span>
                    <svg id="submitArrow" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                    </svg>
                    <span id="submitSpinner" class="spinner hidden" aria-hidden="true"></span>
                </button>

                <p class="text-center text-sm text-gray-600">
                    New to Alignment?
                    <a href="{{ url('/register') }}" class="text-indigo-600 font-semibold hover:underline ml-1">Create an account</a>
                </p>
            </form>
        </div>
        </div>
        </main>

        <footer class="pb-6 text-center text-sm text-gray-500 lg:hidden">&copy; <span id="current-year"></span> Alignment</footer>
    </div>
</div>

    <script>

        const form = document.getElementById('loginForm');
        const emailInput = document.getElementById('email');
        const passwordInput = document.getElementById('password');
        const submitBtn = document.getElementById('submitBtn');
        const errorBox = document.getElementById('formError');
        const errorText = document.getElementById('formErrorText');
        const card = document.getElementById('card');

        document.getElementById('current-year').textContent = new Date().getFullYear();

        function goTo(url) { window.location.href = url; }

        (async () => {
            let token = null;
            try { token = localStorage.getItem('token'); } catch (_) { }
            if (!token) return;
            try {
                const res = await fetch(`${window.apiBaseUrl}/me`, { headers: { Authorization: 'Bearer ' + token } });
                if (res.ok) goTo(AlignMe.nextUrl());
                else if (res.status === 401) localStorage.removeItem('token');
            } catch (_) { /* API unreachable: just show the form */ }
        })();

        function showError(message) {
            errorText.textContent = message;
            errorBox.hidden = false;
            card.classList.remove('shake');
            void card.offsetWidth;                 
            card.classList.add('shake');
        }
        function clearError() { errorBox.hidden = true; }
        function setBusy(busy) {
            submitBtn.disabled = busy;
            emailInput.readOnly = passwordInput.readOnly = busy;
            document.getElementById('submitText').textContent = busy ? 'Signing in…' : 'Sign In';
            document.getElementById('submitArrow').classList.toggle('hidden', busy);
            document.getElementById('submitSpinner').classList.toggle('hidden', !busy);
        }

        // The API can answer with a string or, for invalid input, a list of objects.
        function messageFor(status, data) {
            if (status === 401 || status === 403) return 'Wrong email or password.';
            if (status === 422) return 'Please enter a valid email address and your password.';
            if (status === 429) return 'Too many attempts. Wait a moment and try again.';
            if (status >= 500) return 'The server had a problem. Please try again in a moment.';
            if (data && typeof data.detail === 'string') return data.detail;
            return 'Could not sign in. Please try again.';
        }

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            if (submitBtn.disabled) return;                  

            const email = emailInput.value.trim();
            const password = passwordInput.value;
            if (!email || !password) {
                showError('Enter your email and password.');
                (email ? passwordInput : emailInput).focus();
                return;
            }
            if (!emailInput.checkValidity()) {
                showError('That email address does not look right.');
                emailInput.focus();
                return;
            }

            clearError();
            setBusy(true);
            const controller = new AbortController();
            const timer = setTimeout(() => controller.abort(), 15000);
            try {
                const response = await fetch(`${window.apiBaseUrl}/login`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ email, password }),
                    signal: controller.signal,
                });
                let data = null;
                try { data = await response.json(); } catch (_) { /* not JSON */ }

                if (response.ok && data && data.access_token) {
                    localStorage.setItem('token', data.access_token);
                    goTo(AlignMe.nextUrl());
                    return;                                  // keep the button busy while the page changes
                }
                showError(messageFor(response.status, data));
                passwordInput.select();
            } catch (err) {
                showError(err.name === 'AbortError'
                    ? 'The server took too long to answer. Please try again.'
                    : 'Cannot reach the server. Check your connection and try again.');
            } finally {
                clearTimeout(timer);
            }
            setBusy(false);
        });

        [emailInput, passwordInput].forEach(el => el.addEventListener('input', clearError));

        const toggle = document.getElementById('togglePassword');
        toggle.addEventListener('click', () => {
            const show = passwordInput.type === 'password';
            passwordInput.type = show ? 'text' : 'password';
            toggle.setAttribute('aria-pressed', String(show));
            toggle.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
            document.getElementById('eyeOn').classList.toggle('hidden', show);
            document.getElementById('eyeOff').classList.toggle('hidden', !show);
            passwordInput.focus();
        });

        const caps = document.getElementById('capsHint');
        const checkCaps = (e) => { if (e.getModifierState) caps.hidden = !e.getModifierState('CapsLock'); };
        passwordInput.addEventListener('keydown', checkCaps);
        passwordInput.addEventListener('keyup', checkCaps);
        passwordInput.addEventListener('blur', () => { caps.hidden = true; });
    </script>

</body>

</html>