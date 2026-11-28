<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In &bull; Canteen POS Workstation</title>

    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <!-- Google Fonts: Plus Jakarta Sans & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 CDN CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        :root {
            --brand-primary: #0284c7;
            --brand-primary-hover: #0369a1;
            --card-bg: #0f172a;
            --card-border: #1e293b;
            --input-bg: #1e293b;
            --input-border: #334155;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            background-color: #090d16;
            background-image: 
                radial-gradient(at 20% 20%, rgba(2, 132, 199, 0.12) 0px, transparent 50%),
                radial-gradient(at 80% 80%, rgba(99, 102, 241, 0.10) 0px, transparent 50%);
            min-height: 100vh;
            color: #f8fafc;
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
        }

        .auth-container {
            max-width: 440px;
            width: 100%;
        }

        .auth-card {
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            border-radius: 20px;
            box-shadow: 0 25px 60px -15px rgba(0, 0, 0, 0.7), 0 0 0 1px rgba(255, 255, 255, 0.05);
            padding: 2.25rem 2rem;
            position: relative;
            overflow: hidden;
        }

        .brand-icon-wrap {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            background: linear-gradient(135deg, rgba(2, 132, 199, 0.2), rgba(14, 165, 233, 0.05));
            border: 1px solid rgba(56, 189, 248, 0.3);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1rem;
            box-shadow: 0 0 20px rgba(2, 132, 199, 0.25);
        }

        .form-label {
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #94a3b8;
            margin-bottom: 0.4rem;
        }

        .input-group-custom {
            position: relative;
            display: flex;
            align-items: stretch;
            background: #1e293b;
            border: 1.5px solid #334155;
            border-radius: 12px;
            height: 48px;
            overflow: hidden;
            transition: all 0.2s ease;
        }

        .input-group-custom:hover {
            border-color: #475569;
        }

        .input-group-custom:focus-within {
            border-color: #38bdf8;
            box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.2);
            background: #1e293b;
        }

        .input-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 44px;
            min-width: 44px;
            color: #94a3b8;
            font-size: 1.05rem;
            background: transparent;
            pointer-events: none;
            user-select: none;
        }

        .form-control-custom {
            flex: 1 1 auto;
            width: 100%;
            height: 100%;
            background: transparent !important;
            background-color: transparent !important;
            border: none !important;
            outline: none !important;
            box-shadow: none !important;
            color: #f8fafc !important;
            font-size: 0.92rem;
            font-family: inherit;
            line-height: normal;
            padding: 0 1rem 0 0;
        }

        .form-control-custom::placeholder {
            color: #64748b !important;
            opacity: 1;
        }

        /* Defeat Chrome / Edge / Safari / Webkit Autofill White Rectangle */
        .form-control-custom:-webkit-autofill,
        .form-control-custom:-webkit-autofill:hover,
        .form-control-custom:-webkit-autofill:focus,
        .form-control-custom:-webkit-autofill:active {
            -webkit-box-shadow: 0 0 0 1000px #1e293b inset !important;
            -webkit-text-fill-color: #f8fafc !important;
            caret-color: #f8fafc !important;
            border-radius: 0 !important;
            transition: background-color 50000s ease-in-out 0s !important;
        }

        /* Firefox Autofill fix */
        .form-control-custom:-moz-autofill,
        .form-control-custom:-moz-autofill:hover,
        .form-control-custom:-moz-autofill:focus {
            box-shadow: 0 0 0 1000px #1e293b inset !important;
            -moz-text-fill-color: #f8fafc !important;
            border-radius: 0 !important;
        }

        .password-toggle {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 44px;
            min-width: 44px;
            height: 100%;
            background: transparent;
            border: none;
            color: #94a3b8;
            font-size: 1.05rem;
            cursor: pointer;
            transition: color 0.15s ease;
            padding: 0;
        }

        .password-toggle:hover {
            color: #38bdf8;
        }

        .btn-signin {
            background: linear-gradient(135deg, #0284c7, #2563eb);
            border: none;
            color: white;
            border-radius: 10px;
            padding: 0.8rem;
            font-weight: 700;
            font-size: 0.92rem;
            letter-spacing: 0.01em;
            width: 100%;
            transition: all 0.2s ease;
            box-shadow: 0 4px 15px rgba(2, 132, 199, 0.35);
        }

        .btn-signin:hover {
            background: linear-gradient(135deg, #0369a1, #1d4ed8);
            transform: translateY(-1px);
            box-shadow: 0 8px 25px rgba(2, 132, 199, 0.45);
            color: white;
        }

        .demo-toggle-btn {
            background: rgba(30, 41, 59, 0.5);
            border: 1px solid #334155;
            color: #94a3b8;
            border-radius: 8px;
            font-size: 0.78rem;
            font-weight: 600;
            padding: 0.45rem 0.75rem;
            width: 100%;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
        }

        .demo-toggle-btn:hover {
            background: #1e293b;
            color: #f8fafc;
            border-color: #475569;
        }

        .demo-card {
            background: #131d31;
            border: 1px solid #1e293b;
            border-radius: 8px;
            padding: 0.65rem 0.85rem;
            cursor: pointer;
            transition: all 0.15s ease;
            text-align: left;
            width: 100%;
            color: #f8fafc;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .demo-card:hover {
            background: #1e293b;
            border-color: #38bdf8;
            transform: translateY(-1px);
        }

        .form-check-input {
            background-color: #1e293b;
            border-color: #334155;
        }

        .form-check-input:checked {
            background-color: #0284c7;
            border-color: #0284c7;
        }

        .footer-note {
            text-align: center;
            margin-top: 1.5rem;
            font-size: 0.75rem;
            color: #64748b;
        }
    </style>
</head>
<body>

<div class="auth-container">

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 mb-3 text-white d-flex align-items-center gap-2" style="background: rgba(16, 185, 129, 0.15); border: 1px solid rgba(16, 185, 129, 0.3) !important; border-radius: 10px;" role="alert">
            <i class="bi bi-check-circle-fill text-success fs-5"></i>
            <div class="small fw-semibold">{{ session('success') }}</div>
            <button type="button" class="btn-close btn-close-white shadow-none ms-auto" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('info'))
        <div class="alert alert-info alert-dismissible fade show shadow-sm border-0 mb-3 text-white d-flex align-items-center gap-2" style="background: rgba(56, 189, 248, 0.15); border: 1px solid rgba(56, 189, 248, 0.3) !important; border-radius: 10px;" role="alert">
            <i class="bi bi-info-circle-fill text-info fs-5"></i>
            <div class="small fw-semibold">{{ session('info') }}</div>
            <button type="button" class="btn-close btn-close-white shadow-none ms-auto" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 mb-3 text-white d-flex align-items-center gap-2" style="background: rgba(239, 68, 68, 0.15); border: 1px solid rgba(239, 68, 68, 0.3) !important; border-radius: 10px;" role="alert">
            <i class="bi bi-exclamation-triangle-fill text-danger fs-5"></i>
            <div class="small fw-semibold">{{ session('error') }}</div>
            <button type="button" class="btn-close btn-close-white shadow-none ms-auto" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Unified Obsidian Auth Card -->
    <div class="auth-card">
        <!-- Brand Header -->
        <div class="text-center mb-4">
            <div class="brand-icon-wrap">
                <svg width="26" height="26" viewBox="0 0 64 64" fill="none">
                    <rect width="64" height="64" rx="16" fill="#0284c7" fill-opacity="0.2"/>
                    <path d="M42 22C39.5 19.5 36 18 32 18C24.268 18 18 24.268 18 32C18 39.732 24.268 46 32 46C36 46 39.5 44.5 42 42" stroke="#38bdf8" stroke-width="4.5" stroke-linecap="round"/>
                    <circle cx="33" cy="32" r="3.5" fill="#38bdf8"/>
                    <line x1="33" y1="25" x2="33" y2="28" stroke="#38bdf8" stroke-width="2.5" stroke-linecap="round"/>
                </svg>
            </div>
            <h4 class="fw-bold mb-1 text-white" style="letter-spacing: -0.02em;">CANTEEN POS</h4>
            <p class="text-secondary small mb-0" style="font-size: 0.82rem;">Sign in to your cashier workstation terminal</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger small py-2 px-3 border-0 text-white mb-3 d-flex align-items-center gap-2" style="background: rgba(239, 68, 68, 0.2); border-radius: 8px;" role="alert">
                <i class="bi bi-exclamation-circle-fill text-danger flex-shrink-0"></i>
                <div>{{ $errors->first() }}</div>
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST" autocomplete="on">
            @csrf

            <!-- Username Field -->
            <div class="mb-3">
                <label for="username" class="form-label">Username or Operator ID</label>
                <div class="input-group-custom">
                    <span class="input-icon"><i class="bi bi-person"></i></span>
                    <input type="text" 
                           class="form-control-custom @error('username') is-invalid @enderror" 
                           id="username" 
                           name="username" 
                           value="{{ old('username') }}" 
                           placeholder="Enter your username" 
                           autocomplete="username"
                           required 
                           autofocus>
                </div>
            </div>

            <!-- Password Field -->
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <div class="input-group-custom">
                    <span class="input-icon"><i class="bi bi-lock"></i></span>
                    <input type="password" 
                           class="form-control-custom @error('password') is-invalid @enderror" 
                           id="password" 
                           name="password" 
                           placeholder="Enter your password" 
                           autocomplete="current-password"
                           required>
                    <button type="button" class="password-toggle" id="togglePasswordBtn" title="Toggle password visibility">
                        <i class="bi bi-eye" id="togglePasswordIcon"></i>
                    </button>
                </div>
            </div>

            <!-- Options Row -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="form-check mb-0">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                    <label class="form-check-label text-secondary small" for="remember" style="font-size: 0.8rem; cursor: pointer;">
                        Remember workstation
                    </label>
                </div>
                <span class="text-secondary small" style="font-size: 0.75rem;">
                    <i class="bi bi-shield-check text-info me-1"></i> Role Protected
                </span>
            </div>

            <!-- Sign In Button -->
            <button type="submit" class="btn btn-signin mb-3 d-flex align-items-center justify-content-center gap-2">
                <i class="bi bi-box-arrow-in-right"></i> Sign In to Terminal
            </button>
        </form>

        <!-- Discreet Demo Accounts Collapsible -->
        <div class="mt-2">
            <button type="button" class="demo-toggle-btn" data-bs-toggle="collapse" data-bs-target="#demoAccountsCollapse" aria-expanded="false">
                <i class="bi bi-people"></i> 1-Click Evaluation Accounts <i class="bi bi-chevron-down" style="font-size: 0.7rem;"></i>
            </button>

            <div class="collapse mt-2" id="demoAccountsCollapse">
                <div class="d-flex flex-column gap-1.5 pt-1">
                    @forelse ($canteenUsers as $user)
                        @php
                            $isUserAdmin = str_contains(strtolower($user->role), 'admin');
                        @endphp
                        <form action="{{ route('login.quick') }}" method="POST" class="w-100">
                            @csrf
                            <input type="hidden" name="username" value="{{ $user->username }}">
                            <button type="submit" class="demo-card">
                                <div>
                                    <div class="fw-semibold text-white small" style="font-size: 0.82rem;">{{ $user->name }}</div>
                                    <div class="text-secondary small" style="font-size: 0.72rem;">User: <code>{{ $user->username }}</code></div>
                                </div>
                                <span class="badge {{ $isUserAdmin ? 'bg-primary' : 'bg-success' }} small" style="font-size: 0.65rem;">
                                    {{ $isUserAdmin ? 'Lands on Dashboard' : 'Lands on POS' }}
                                </span>
                            </button>
                        </form>
                    @empty
                        <div class="text-center text-secondary small py-2">No demo accounts available.</div>
                    @endforelse
                </div>
            </div>
        </div>

    </div>

    <!-- Clean Dignified Footer -->
    <div class="footer-note">
        <span>TLS 1.3 Encrypted &bull; Centralized School System &bull; ITEL-4A</span>
    </div>

</div>

<!-- Bootstrap 5 Bundle JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Reload if restored from browser Back/Forward cache so CSRF token is never stale
    window.addEventListener('pageshow', function (event) {
        if (event.persisted) {
            window.location.reload();
        }
    });

    // Password visibility toggle
    document.addEventListener('DOMContentLoaded', function () {
        const toggleBtn = document.getElementById('togglePasswordBtn');
        const passwordInput = document.getElementById('password');
        const toggleIcon = document.getElementById('togglePasswordIcon');

        if (toggleBtn && passwordInput && toggleIcon) {
            toggleBtn.addEventListener('click', function () {
                const isPassword = passwordInput.getAttribute('type') === 'password';
                passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
                toggleIcon.classList.toggle('bi-eye', !isPassword);
                toggleIcon.classList.toggle('bi-eye-slash', isPassword);
            });
        }
    });
</script>
</body>
</html>
