<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Aplicación Compra Fruto</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --brand-green: #1d5907;
            --brand-green-dark: #113604;
            --brand-wheat: #f5deb3;
            --brand-wheat-soft: #f2e7d3;
            --text-light: #ffffff;
            --text-dark: #122808;
            --danger-bg: rgba(153, 27, 27, 0.38);
            --danger-border: rgba(254, 202, 202, 0.65);
            --danger-text: #fef2f2;
            --focus-ring: #f5deb3;
            --in-oklab: ;
        }

        @supports (background: linear-gradient(in oklab, white, black)) {
            :root {
                --in-oklab: in oklab;
            }
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        html {
            color-scheme: light;
        }

        body {
            margin: 0;
            font-family: 'Poppins', system-ui, -apple-system, sans-serif;
            min-height: 100vh;
            min-height: 100dvh;
            display: grid;
            place-items: center;
            padding: clamp(1rem, 3vw, 2rem);
            background-color: var(--brand-green-dark);
            background-image: url('/images/fondo1.webp');
            background-position: center;
            background-repeat: no-repeat;
            background-size: cover;
            position: relative;
            overflow-x: hidden;
        }

        /* Atmospheric vignette over background image for contrast without hiding it */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background: radial-gradient(
                circle at 50% 45%,
                rgba(14, 42, 5, 0.28) 0%,
                rgba(9, 26, 3, 0.56) 100%
            );
            pointer-events: none;
            z-index: 0;
        }

        .login-shell {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 410px;
        }

        /* Liquid glass card */
        .glass-card {
            position: relative;
            isolation: isolate;
            width: 100%;
            padding: clamp(1.5rem, 4vw, 2.25rem) clamp(1.35rem, 4vw, 2rem);
            border-radius: 28px;
            background: rgba(22, 68, 6, 0.90);
            border: 1px solid rgba(255, 255, 255, 0.34);
            box-shadow:
                0 24px 60px rgba(0, 0, 0, 0.45),
                0 6px 20px rgba(0, 0, 0, 0.24),
                inset 0 1.5px 1px rgba(255, 255, 255, 0.50),
                inset 0 -1px 1px rgba(255, 255, 255, 0.12);
            color: var(--text-light);
            text-align: center;
        }

        @supports (corner-shape: squircle) {
            .glass-card {
                corner-shape: squircle;
            }
        }

        @supports ((backdrop-filter: blur(1px)) or (-webkit-backdrop-filter: blur(1px))) {
            .glass-card {
                background: linear-gradient(
                    145deg var(--in-oklab),
                    rgba(34, 102, 10, 0.56) 0%,
                    rgba(17, 54, 4, 0.48) 55%,
                    rgba(29, 89, 7, 0.58) 100%
                );
                -webkit-backdrop-filter: blur(22px) saturate(165%);
                backdrop-filter: blur(22px) saturate(165%);
            }
        }

        /* Specular glass sheen overlay */
        .glass-card::before {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: inherit;
            background: linear-gradient(
                135deg,
                rgba(255, 255, 255, 0.24) 0%,
                rgba(255, 255, 255, 0.05) 36%,
                transparent 62%
            );
            pointer-events: none;
            z-index: -1;
        }

        @media (prefers-reduced-motion: no-preference) {
            .glass-card {
                animation: glass-enter 420ms cubic-bezier(0.22, 1, 0.36, 1) both;
            }

            @keyframes glass-enter {
                from {
                    opacity: 0;
                    transform: translateY(10px) scale(0.985);
                }
            }
        }

        .brand-header {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-block-end: 1.35rem;
        }

        .app-title {
            margin: 0;
            font-size: clamp(1.35rem, 1.05rem + 1.4vw, 1.7rem);
            font-weight: 700;
            line-height: 1.2;
            letter-spacing: -0.01em;
            color: var(--text-light);
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.28);
        }

        .logo-frame {
            width: min(250px, 78%);
            aspect-ratio: 16 / 9;
            display: grid;
            place-items: center;
            margin-block: -1.1rem -1.25rem;
            pointer-events: none;
        }

        .logo {
            width: 100%;
            height: 100%;
            object-fit: contain;
            filter: drop-shadow(0 4px 12px rgba(0, 0, 0, 0.28));
        }

        .login-subtitle {
            margin: 0;
            font-size: clamp(0.95rem, 0.85rem + 0.5vw, 1.08rem);
            font-weight: 500;
            letter-spacing: 0.02em;
            color: var(--brand-wheat);
        }

        .glass-divider {
            width: 52px;
            height: 2px;
            margin-block: 0.75rem 0;
            border: 0;
            border-radius: 999px;
            background: linear-gradient(
                to right,
                transparent,
                rgba(245, 222, 179, 0.75),
                transparent
            );
        }

        .login-form {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            text-align: left;
        }

        .alert-danger {
            display: flex;
            align-items: flex-start;
            gap: 0.55rem;
            padding: 0.75rem 0.9rem;
            border-radius: 14px;
            background: var(--danger-bg);
            border: 1px solid var(--danger-border);
            color: var(--danger-text);
            font-size: 0.88rem;
            line-height: 1.4;
        }

        .alert-danger[hidden] {
            display: none;
        }

        .alert-icon {
            flex-shrink: 0;
            margin-top: 1px;
        }

        .alert-messages p {
            margin: 0;
        }

        .alert-messages p + p {
            margin-top: 0.25rem;
        }

        .input-group {
            display: flex;
            flex-direction: column;
            gap: 0.35rem;
        }

        .field-label {
            font-size: 0.875rem;
            font-weight: 500;
            color: var(--brand-wheat-soft);
            padding-inline-start: 0.2rem;
        }

        .input-shell {
            position: relative;
            display: flex;
            align-items: center;
        }

        .field-input {
            width: 100%;
            min-height: 48px;
            padding: 0.72rem 1rem;
            font: inherit;
            font-size: max(1rem, 1em);
            color: var(--text-dark);
            background: rgba(255, 255, 255, 0.88);
            border: 1px solid rgba(255, 255, 255, 0.65);
            border-radius: 14px;
            box-shadow:
                inset 0 1px 2px rgba(0, 0, 0, 0.08),
                0 2px 10px rgba(0, 0, 0, 0.10);
            transition: background-color 160ms ease, border-color 160ms ease, box-shadow 160ms ease;
        }

        .field-input--password {
            padding-inline-end: 3.1rem;
        }

        .field-input::placeholder {
            color: rgba(18, 40, 8, 0.48);
        }

        .field-input:hover {
            background: rgba(255, 255, 255, 0.94);
        }

        .field-input:focus-visible {
            outline: 3px solid var(--focus-ring);
            outline-offset: 2px;
            background: #ffffff;
            border-color: #ffffff;
        }

        .field-input:is(:autofill, :-webkit-autofill) {
            box-shadow:
                inset 0 0 0 2px var(--brand-green),
                inset 0 0 0 100vmax rgba(242, 249, 238, 0.96);
            -webkit-text-fill-color: var(--text-dark);
            caret-color: var(--text-dark);
        }

        .field-input:is(:user-invalid, .user-invalid-fallback) {
            border-color: #f87171;
            box-shadow:
                inset 0 0 0 2px #dc2626,
                0 2px 10px rgba(0, 0, 0, 0.10);
        }

        .field-error {
            display: none;
            margin: 0;
            padding-inline-start: 0.2rem;
            font-size: 0.8rem;
            font-weight: 500;
            color: #fee2e2;
        }

        .input-group:has(.field-input:is(:user-invalid, .user-invalid-fallback)) .field-error {
            display: block;
        }

        .toggle-password {
            position: absolute;
            inset-inline-end: 0.25rem;
            min-width: 44px;
            min-height: 44px;
            display: inline-grid;
            place-items: center;
            padding: 0;
            border: 0;
            border-radius: 10px;
            background: transparent;
            color: #1f4f0b;
            cursor: pointer;
            transition: background-color 150ms ease, color 150ms ease;
        }

        .toggle-password:hover {
            background: rgba(29, 89, 7, 0.12);
        }

        .toggle-password:focus-visible {
            outline: 2px solid var(--brand-green);
            outline-offset: -2px;
        }

        .toggle-password .icon-eye-off {
            display: none;
        }

        .toggle-password[aria-pressed="true"] .icon-eye {
            display: none;
        }

        .toggle-password[aria-pressed="true"] .icon-eye-off {
            display: block;
        }

        .btn-login {
            margin-top: 0.35rem;
            width: 100%;
            min-height: 50px;
            padding: 0.8rem 1.25rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.55rem;
            font: inherit;
            font-size: max(1rem, 1em);
            font-weight: 600;
            letter-spacing: 0.01em;
            color: var(--brand-green-dark);
            background: linear-gradient(
                180deg var(--in-oklab),
                rgba(255, 255, 255, 0.96) 0%,
                rgba(236, 245, 232, 0.90) 100%
            );
            border: 1px solid rgba(255, 255, 255, 0.85);
            border-radius: 999px;
            box-shadow:
                0 10px 24px rgba(0, 0, 0, 0.24),
                inset 0 1px 0 #ffffff;
            cursor: pointer;
            transition: box-shadow 160ms ease, background 160ms ease, transform 160ms ease;
        }

        .btn-login:hover:not(:disabled) {
            background: linear-gradient(
                180deg var(--in-oklab),
                #ffffff 0%,
                rgba(244, 250, 241, 0.96) 100%
            );
            box-shadow:
                0 14px 28px rgba(0, 0, 0, 0.30),
                inset 0 1px 0 #ffffff;
        }

        .btn-login:active:not(:disabled) {
            transform: scale(0.985);
        }

        .btn-login:focus-visible {
            outline: 3px solid var(--focus-ring);
            outline-offset: 3px;
        }

        .btn-login:disabled {
            opacity: 0.78;
            cursor: wait;
        }

        .spinner {
            display: inline-block;
            width: 18px;
            height: 18px;
            border: 2.5px solid rgba(17, 54, 4, 0.25);
            border-top-color: var(--brand-green-dark);
            border-radius: 50%;
        }

        @media (prefers-reduced-motion: no-preference) {
            .spinner {
                animation: spin 0.85s linear infinite;
            }

            @keyframes spin {
                to { transform: rotate(360deg); }
            }
        }

        .visually-hidden:where(:not(:focus-within, :active)) {
            position: absolute !important;
            clip-path: inset(50%) !important;
            overflow: hidden !important;
            width: 1px !important;
            height: 1px !important;
            margin: -1px !important;
            padding: 0 !important;
            border: 0 !important;
            white-space: nowrap !important;
        }

        @media (pointer: coarse) {
            .field-input,
            .btn-login {
                min-height: 52px;
            }
        }

        @media (forced-colors: active) {
            .glass-card,
            .field-input,
            .btn-login,
            .alert-danger {
                background: Canvas;
                color: CanvasText;
                border: 2px solid ButtonText;
                box-shadow: none;
                backdrop-filter: none;
            }

            .btn-login {
                background: ButtonFace;
                color: ButtonText;
            }
        }
    </style>
</head>
<body>
    <main class="login-shell">
        <section class="glass-card" aria-labelledby="login-title">
            <header class="brand-header">
                <h1 id="login-title" class="app-title">Aplicación Compra Fruto</h1>
                <div class="logo-frame">
                    <img
                        src="/images/logo.webp"
                        alt="Palmas Oleaginosas Bucarelia S.A.S."
                        class="logo"
                        width="320"
                        height="180"
                        decoding="async"
                    >
                </div>
                <h2 class="login-subtitle">Ingrese al Sistema</h2>
                <hr class="glass-divider" aria-hidden="true">
            </header>

            <form id="loginForm" class="login-form" method="POST" action="{{ route('login') }}" aria-labelledby="login-title">
                @csrf

                <div
                    id="serverError"
                    class="alert-danger"
                    role="alert"
                    @if(!$errors->any()) hidden @endif
                >
                    <svg class="alert-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="8" x2="12" y2="12"></line>
                        <line x1="12" y1="16" x2="12.01" y2="16"></line>
                    </svg>
                    <div id="serverErrorMessages" class="alert-messages">
                        @if($errors->any())
                            @foreach ($errors->all() as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        @endif
                    </div>
                </div>

                <div class="input-group">
                    <label for="email" class="field-label">Correo Institucional</label>
                    <div class="input-shell">
                        <input
                            id="email"
                            class="field-input"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="usuario@bucarelia.com.co"
                            autocomplete="username"
                            autocorrect="off"
                            autocapitalize="none"
                            spellcheck="false"
                            inputmode="email"
                            enterkeyhint="next"
                            data-error="email-error"
                            aria-invalid="false"
                            required
                            autofocus
                        >
                    </div>
                    <p id="email-error" class="field-error">
                        <span role="img" aria-label="Error">⚠</span> Ingresa un correo electrónico válido.
                    </p>
                </div>

                <div class="input-group">
                    <label for="password" class="field-label">Contraseña</label>
                    <div class="input-shell">
                        <input
                            id="password"
                            class="field-input field-input--password"
                            type="password"
                            name="password"
                            placeholder="••••••••"
                            autocomplete="current-password"
                            enterkeyhint="done"
                            data-error="password-error"
                            aria-invalid="false"
                            required
                        >
                        <button
                            type="button"
                            id="togglePassword"
                            class="toggle-password"
                            aria-pressed="false"
                            aria-label="Mostrar contraseña"
                            aria-controls="password"
                            aria-describedby="toggle-password-hint"
                        >
                            <svg class="icon-eye" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                            <svg class="icon-eye-off" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"></path>
                                <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"></path>
                                <path d="M14.12 14.12a3 3 0 1 1-4.24-4.24"></path>
                                <line x1="1" y1="1" x2="23" y2="23"></line>
                            </svg>
                        </button>
                        <span id="toggle-password-hint" class="visually-hidden">
                            Muestra u oculta tu contraseña en pantalla.
                        </span>
                    </div>
                    <p id="password-error" class="field-error">
                        <span role="img" aria-label="Error">⚠</span> Ingresa tu contraseña.
                    </p>
                </div>

                <button type="submit" class="btn-login" id="loginBtn">
                    Ingresar
                </button>
            </form>
        </section>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const loginForm = document.getElementById('loginForm');
            const loginBtn = document.getElementById('loginBtn');
            const serverErrorBox = document.getElementById('serverError');
            const serverErrorMessages = document.getElementById('serverErrorMessages');
            const passwordInput = document.getElementById('password');
            const togglePasswordBtn = document.getElementById('togglePassword');
            const fields = Array.from(loginForm.querySelectorAll('.field-input'));
            const supportsUserInvalid = CSS.supports('selector(:user-invalid)');
            const dirtyState = new WeakMap();

            // Mostrar u ocultar contraseña de forma accesible
            togglePasswordBtn.addEventListener('click', function () {
                const isRevealed = togglePasswordBtn.getAttribute('aria-pressed') === 'true';
                const nextRevealed = !isRevealed;
                passwordInput.type = nextRevealed ? 'text' : 'password';
                togglePasswordBtn.setAttribute('aria-pressed', String(nextRevealed));
                togglePasswordBtn.setAttribute(
                    'aria-label',
                    nextRevealed ? 'Ocultar contraseña' : 'Mostrar contraseña'
                );
            });

            // Sincronizar aria-invalid y aria-describedby con validación tras interacción
            const linkError = (el, shown) => {
                const errorId = el.dataset.error;
                if (!errorId) return;
                const ids = (el.getAttribute('aria-describedby') || '')
                    .split(/\s+/)
                    .filter((id) => id && id !== errorId);
                if (shown) ids.push(errorId);
                if (ids.length) el.setAttribute('aria-describedby', ids.join(' '));
                else el.removeAttribute('aria-describedby');
            };

            const announcer = document.createElement('div');
            announcer.setAttribute('aria-live', 'polite');
            announcer.className = 'visually-hidden';
            document.body.append(announcer);
            let announceTimer;
            const announced = new WeakSet();

            const syncFieldValidation = (el, shouldAnnounce = false) => {
                const invalid = supportsUserInvalid
                    ? el.matches(':user-invalid')
                    : el.classList.contains('user-invalid-fallback');

                el.setAttribute('aria-invalid', invalid ? 'true' : 'false');
                linkError(el, invalid);

                if (invalid) {
                    if (shouldAnnounce && !announced.has(el)) {
                        const errorEl = document.getElementById(el.dataset.error);
                        const labelEl = el.labels && el.labels[0];
                        if (errorEl) {
                            const labelPrefix = labelEl ? labelEl.textContent.trim() + ': ' : '';
                            clearTimeout(announceTimer);
                            announcer.textContent = '';
                            announceTimer = setTimeout(() => {
                                announcer.textContent = labelPrefix + errorEl.textContent.replace(/\s+/g, ' ').trim();
                            }, 400);
                        }
                        announced.add(el);
                    }
                } else {
                    announced.delete(el);
                }
            };

            fields.forEach((field) => {
                field.addEventListener('blur', () => {
                    if (!supportsUserInvalid) {
                        const state = dirtyState.get(field) || { hasInteracted: false, hasBlurred: false };
                        state.hasBlurred = true;
                        dirtyState.set(field, state);
                        if (state.hasInteracted) {
                            field.classList.toggle('user-invalid-fallback', !field.validity.valid);
                        }
                    }
                    syncFieldValidation(field, true);
                });

                field.addEventListener('input', () => {
                    if (!supportsUserInvalid) {
                        const state = dirtyState.get(field) || { hasInteracted: false, hasBlurred: false };
                        state.hasInteracted = true;
                        dirtyState.set(field, state);
                        if (state.hasBlurred) {
                            field.classList.toggle('user-invalid-fallback', !field.validity.valid);
                        }
                    }
                    syncFieldValidation(field, false);
                });

                field.addEventListener('invalid', () => {
                    if (!supportsUserInvalid) {
                        dirtyState.set(field, { hasInteracted: true, hasBlurred: true });
                        field.classList.add('user-invalid-fallback');
                    }
                    announced.add(field);
                    syncFieldValidation(field, false);
                });
            });

            function showServerErrors(messages) {
                serverErrorMessages.replaceChildren();
                const list = Array.isArray(messages) ? messages : [messages];
                list.filter(Boolean).forEach((text) => {
                    const p = document.createElement('p');
                    p.textContent = text;
                    serverErrorMessages.appendChild(p);
                });
                serverErrorBox.hidden = false;
            }

            function clearServerErrors() {
                serverErrorBox.hidden = true;
                serverErrorMessages.replaceChildren();
            }

            function setLoading(isLoading) {
                loginBtn.disabled = isLoading;
                loginBtn.setAttribute('aria-busy', String(isLoading));
                loginBtn.replaceChildren();

                if (isLoading) {
                    const spinner = document.createElement('span');
                    spinner.className = 'spinner';
                    spinner.setAttribute('aria-hidden', 'true');
                    loginBtn.appendChild(spinner);
                    loginBtn.appendChild(document.createTextNode('Ingresando...'));
                } else {
                    loginBtn.textContent = 'Ingresar';
                }
            }

            if (typeof axios !== 'undefined') {
                axios.defaults.withCredentials = true;
            }

            loginForm.addEventListener('submit', async function (e) {
                if (typeof axios === 'undefined') {
                    return; // Fallback nativo al action="{{ route('login') }}"
                }

                e.preventDefault();
                clearServerErrors();
                setLoading(true);

                try {
                    await axios.get('/sanctum/csrf-cookie');

                    const formData = new FormData(loginForm);
                    const response = await axios.post('{{ route('login') }}', formData, {
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'multipart/form-data'
                        }
                    });

                    const targetUrl = (response.data && response.data.redirect) ? response.data.redirect : '/dashboard';
                    window.location.href = targetUrl;
                } catch (error) {
                    setLoading(false);

                    let messages = ['Error de autenticación. Verifica tus datos e intenta de nuevo.'];
                    if (error.response && error.response.data) {
                        const data = error.response.data;
                        if (data.errors) {
                            messages = Object.values(data.errors).flat();
                        } else if (data.error) {
                            messages = [data.error];
                        } else if (data.message) {
                            messages = [data.message];
                        }
                    }

                    showServerErrors(messages);
                }
            });
        });
    </script>
</body>
</html>
