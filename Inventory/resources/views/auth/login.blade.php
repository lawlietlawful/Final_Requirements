<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In &bull; Inventory Dawn Management</title>

    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <!-- Google Fonts: Plus Jakarta Sans & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 CDN CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        :root {
            --inv-primary: #0284c7;
            --inv-primary-hover: #0369a1;
            --inv-dark: #0f172a;
            --inv-surface: #1e293b;
        }

        body {
            background: radial-gradient(circle at 50% 15%, #1e293b 0%, #0f172a 100%);
            min-height: 100vh;
            color: #f8fafc;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
        }

        .auth-container {
            max-width: 480px;
            width: 100%;
        }

        .auth-card {
            border-radius: 18px;
            box-shadow: 0 25px 60px -15px rgba(0, 0, 0, 0.65), 0 0 0 1px rgba(255, 255, 255, 0.08);
            background: #ffffff;
            color: #0f172a;
            overflow: hidden;
        }

        .auth-header {
            background: #0f172a;
            padding: 2rem 2rem 1.75rem 2rem;
            color: #ffffff;
            position: relative;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        .brand-logo-badge {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.12);
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .form-control {
            border-radius: 10px;
            padding: 0.65rem 0.9rem;
            font-size: 0.92rem;
            border-color: #cbd5e1;
            transition: all 0.15s ease-in-out;
        }

        .form-control:focus {
            border-color: var(--inv-primary);
            box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
        }

        .input-group-text {
            border-radius: 10px;
            background-color: #f8fafc;
            border-color: #cbd5e1;
            color: #64748b;
        }

        .password-toggle-btn {
            border-top-right-radius: 10px !important;
            border-bottom-right-radius: 10px !important;
            border-color: #cbd5e1;
            background: #f8fafc;
            color: #64748b;
            cursor: pointer;
            transition: all 0.15s;
        }

        .password-toggle-btn:hover {
            color: var(--inv-primary);
            background: #f1f5f9;
        }

        .btn-signin {
            background: var(--inv-primary);
            border: none;
            border-radius: 10px;
            padding: 0.75rem 1.25rem;
            font-weight: 600;
            font-size: 0.95rem;
            transition: all 0.15s ease;
        }

        .btn-signin:hover {
            background: var(--inv-primary-hover);
            transform: translateY(-1px);
            box-shadow: 0 8px 20px -4px rgba(2, 132, 199, 0.35);
        }

        .role-landing-banner {
            background: #f0f9ff;
            border: 1px solid #bae6fd;
            border-radius: 10px;
            padding: 0.6rem 0.85rem;
            font-size: 0.78rem;
            color: #0369a1;
        }

        .account-chip {
            transition: all 0.15s ease;
            cursor: pointer;
            border: 1px solid #e2e8f0;
            background: #ffffff;
            border-radius: 8px;
        }

        .account-chip:hover {
            border-color: var(--inv-primary);
            background: #f0f9ff;
            transform: translateY(-1px);
        }

        .accordion-button {
            background-color: #f8fafc;
            color: #475569;
            font-size: 0.8rem;
            font-weight: 600;
            padding: 0.65rem 0.9rem;
            border-radius: 8px !important;
        }

        .accordion-button:not(.collapsed) {
            background-color: #f1f5f9;
            color: #0f172a;
            box-shadow: none;
        }

        .security-badge {
            font-size: 0.72rem;
            color: #94a3b8;
            letter-spacing: 0.02em;
        }
    </style>
</head>
<body class="d-flex flex-column align-items-center justify-content-center p-3 py-4">

<div class="auth-container">

    <!-- Flash Messages -->
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 bg-white mb-3 text-dark d-flex align-items-center gap-2" style="border-left: 4px solid #10b981 !important; border-radius: 10px;" role="alert">
            <i class="bi bi-check-circle-fill text-success fs-5"></i>
            <div class="small fw-semibold">{{ session('success') }}</div>
            <button type="button" class="btn-close shadow-none ms-auto" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('info'))
        <div class="alert alert-info alert-dismissible fade show shadow-sm border-0 bg-white mb-3 text-dark d-flex align-items-center gap-2" style="border-left: 4px solid #0284c7 !important; border-radius: 10px;" role="alert">
            <i class="bi bi-info-circle-fill text-primary fs-5"></i>
            <div class="small fw-semibold">{{ session('info') }}</div>
            <button type="button" class="btn-close shadow-none ms-auto" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Main Authentication Card -->
    <div class="card auth-card border-0">
        <!-- Top Terminal Header -->
        <div class="auth-header text-center">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="badge bg-info-subtle text-info border border-info-subtle small px-2 py-1" style="font-size: 0.68rem; font-weight: 600;">
                    <i class="bi bi-circle-fill me-1" style="font-size: 0.5rem;"></i> WAREHOUSE ONLINE
                </span>
                <span class="text-white-50 small" style="font-size: 0.7rem; font-family: monospace;">PORT :8001</span>
            </div>

            <div class="brand-logo-badge mb-2">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#38bdf8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                    <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
                    <line x1="12" y1="22.08" x2="12" y2="12"></line>
                </svg>
            </div>
            <h4 class="fw-bold mb-0 text-white" style="letter-spacing: -0.02em; font-family: 'Plus Jakarta Sans', sans-serif;">INVENTORY DAWN</h4>
            <p class="text-white-50 small mb-0" style="font-size: 0.8rem;">Centralized Warehouse &bull; Stock Management Hub</p>
        </div>

        <!-- Body Form -->
        <div class="p-4 p-sm-4 pt-3">

            <!-- Role Routing Notification Pill -->
            <div class="role-landing-banner mb-3 d-flex align-items-start gap-2">
                <i class="bi bi-shield-check text-primary fs-6 mt-0.5"></i>
                <div class="lh-sm">
                    <strong>Warehouse Access:</strong>
                    <span class="text-muted d-block" style="font-size: 0.72rem;">Warehouse Managers and Staff route to <strong>Inventory Overview &amp; Product Stock</strong>.</span>
                </div>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger small py-2 px-3 border-0 bg-danger-subtle text-danger mb-3 d-flex align-items-center gap-2" style="border-radius: 8px;" role="alert">
                    <i class="bi bi-exclamation-triangle-fill flex-shrink-0"></i>
                    <div>{{ $errors->first() }}</div>
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST" autocomplete="on">
                @csrf

                <!-- Username Field -->
                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label for="username" class="form-label small fw-semibold text-secondary mb-0" style="font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.03em;">Username or Staff ID</label>
                    </div>
                    <div class="input-group">
                        <span class="input-group-text border-end-0"><i class="bi bi-person-badge-fill"></i></span>
                        <input type="text" 
                               class="form-control border-start-0 ps-0 @error('username') is-invalid @enderror" 
                               id="username" 
                               name="username" 
                               value="{{ old('username') }}" 
                               placeholder="Enter your assigned username" 
                               autocomplete="username"
                               required 
                               autofocus>
                    </div>
                </div>

                <!-- Password Field with Show/Hide Toggle -->
                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label for="password" class="form-label small fw-semibold text-secondary mb-0" style="font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.03em;">Password</label>
                        <span class="text-muted small" style="font-size: 0.7rem;"><i class="bi bi-lock-fill"></i> Encrypted</span>
                    </div>
                    <div class="input-group">
                        <span class="input-group-text border-end-0"><i class="bi bi-key-fill"></i></span>
                        <input type="password" 
                               class="form-control border-start-0 border-end-0 ps-0 @error('password') is-invalid @enderror" 
                               id="password" 
                               name="password" 
                               placeholder="Enter security password" 
                               autocomplete="current-password"
                               required>
                        <button class="btn btn-outline-secondary password-toggle-btn border-start-0" type="button" id="togglePasswordBtn" title="Toggle password visibility">
                            <i class="bi bi-eye" id="togglePasswordIcon"></i>
                        </button>
                    </div>
                </div>

                <!-- Remember Me Checkbox -->
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="rememberMe" checked>
                        <label class="form-check-label text-secondary small" for="rememberMe" style="font-size: 0.8rem;">
                            Remember this workstation
                        </label>
                    </div>
                    <span class="text-muted small" style="font-size: 0.72rem;">Session: 120 mins</span>
                </div>

                <!-- Sign In Action Button -->
                <button type="submit" class="btn btn-primary btn-signin w-100 d-flex align-items-center justify-content-center gap-2 text-white">
                    <i class="bi bi-box-arrow-in-right"></i> Sign In to Inventory Hub
                </button>
            </form>

            <!-- Collapsible Demo / Evaluation Roster Drawer -->
            <div class="mt-3 pt-2">
                <div class="accordion border-0" id="evaluationAccordion">
                    <div class="accordion-item border-0">
                        <h2 class="accordion-header" id="headingOne">
                            <button class="accordion-button collapsed px-3 py-2 text-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#collapseRoster" aria-expanded="false" aria-controls="collapseRoster">
                                <i class="bi bi-people-fill me-2 text-info"></i> 1-Click Evaluation Roster (Testing &amp; Defense)
                            </button>
                        </h2>
                        <div id="collapseRoster" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#evaluationAccordion">
                            <div class="accordion-body px-0 pt-2 pb-0">
                                <div class="p-2 rounded bg-light border">
                                    <div class="d-flex justify-content-between align-items-center mb-1.5 px-1">
                                        <span class="text-muted small fw-bold text-uppercase" style="font-size: 0.68rem;">Select Account to Sign In:</span>
                                        <span class="badge bg-secondary text-white" style="font-size: 0.6rem;">Group 2 Inventory</span>
                                    </div>

                                    <div class="d-flex flex-column gap-1" style="max-height: 180px; overflow-y: auto;">
                                        @foreach (\App\Models\InventoryUser::where('is_active', true)->where('username', '!=', 'canteen_system')->orderBy('id')->get() as $iu)
                                            <form method="POST" action="{{ route('login.quick') }}" class="d-inline m-0">
                                                @csrf
                                                <input type="hidden" name="username" value="{{ $iu->username }}">
                                                <button type="submit" class="account-chip w-100 text-start p-2 d-flex justify-content-between align-items-center text-dark text-decoration-none">
                                                    <div>
                                                        <div class="fw-semibold small lh-1 text-dark">{{ $iu->name }}</div>
                                                        <span class="text-muted font-monospace" style="font-size: 0.68rem;">{{ $iu->username }}</span>
                                                    </div>
                                                    <span class="badge bg-info-subtle text-info border border-info-subtle" style="font-size: 0.65rem;">
                                                        {{ strtoupper($iu->role ?? 'STAFF') }} &rarr;
                                                    </span>
                                                </button>
                                            </form>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- Terminal Security Footer -->
        <div class="px-4 py-2 bg-light border-top text-center text-muted security-badge">
            <i class="bi bi-shield-lock-fill text-info me-1"></i>
            <span>TLS 1.3 / AES-256 Encrypted &bull; Workstation Session Audited &bull; ITEL-4A</span>
        </div>
    </div>

    <!-- Security & Privacy Advisory Note -->
    <div class="text-center mt-3 text-white-50 small" style="font-size: 0.72rem; line-height: 1.4;">
        <span>🔒 <strong>Authorized Personnel Notice:</strong> All warehouse movements, supplier orders, and stock updates are audited with workstation timestamp and operator ID.</span>
    </div>

</div>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Interactive Password Visibility Toggle Script -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const passwordInput = document.getElementById('password');
        const toggleBtn = document.getElementById('togglePasswordBtn');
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
