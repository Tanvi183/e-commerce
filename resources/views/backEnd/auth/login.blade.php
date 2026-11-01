<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="shortcut icon" href="{{ asset($generalsetting->favicon ?? 'public/uploads/default/favicon.png') }}" type="image/x-icon">
    <title>Admin Portal &bull; {{ $generalsetting->name ?? 'Oversizebazar' }}</title>

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --font-main: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            --bg-base: #090d16;
            --bg-surface: #0f172a;
            --bg-card: rgba(17, 24, 39, 0.75);
            --border-card: rgba(255, 255, 255, 0.08);
            --border-focus: #ff6b00;
            --primary: #ff6b00;
            --primary-hover: #e05e00;
            --primary-glow: rgba(255, 107, 0, 0.25);
            --accent-cyan: #06b6d4;
            --accent-emerald: #10b981;
            --text-heading: #f8fafc;
            --text-body: #94a3b8;
            --text-muted: #64748b;
            --input-bg: rgba(15, 23, 42, 0.65);
            --input-border: rgba(255, 255, 255, 0.12);
            --error: #ef4444;
            --error-bg: rgba(239, 68, 68, 0.1);
            --error-border: rgba(239, 68, 68, 0.3);
            --success: #10b981;
            --success-bg: rgba(16, 185, 129, 0.1);
            --success-border: rgba(16, 185, 129, 0.3);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: var(--font-main);
            background-color: var(--bg-base);
            color: var(--text-heading);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow-x: hidden;
            line-height: 1.5;
            -webkit-font-smoothing: antialiased;
        }

        /* Ambient Dynamic Background */
        .ambient-canvas {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: 0;
            pointer-events: none;
            overflow: hidden;
            background: 
                radial-gradient(circle at 10% 20%, rgba(255, 107, 0, 0.12) 0%, transparent 45%),
                radial-gradient(circle at 90% 80%, rgba(6, 182, 212, 0.08) 0%, transparent 45%),
                radial-gradient(circle at 50% 50%, rgba(15, 23, 42, 0.95) 0%, #090d16 100%);
        }

        /* Subtle grid overlay */
        .ambient-grid {
            position: absolute;
            inset: 0;
            background-image: 
                linear-gradient(to right, rgba(255, 255, 255, 0.02) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(255, 255, 255, 0.02) 1px, transparent 1px);
            background-size: 40px 40px;
            mask-image: radial-gradient(circle at center, black 40%, transparent 80%);
            -webkit-mask-image: radial-gradient(circle at center, black 40%, transparent 80%);
        }

        /* Glowing floating orbs */
        .glow-orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.6;
            animation: float 20s infinite alternate ease-in-out;
        }

        .orb-1 {
            width: 450px;
            height: 450px;
            background: radial-gradient(circle, rgba(255, 107, 0, 0.25) 0%, transparent 70%);
            top: -100px;
            left: 10%;
        }

        .orb-2 {
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(6, 182, 212, 0.2) 0%, transparent 70%);
            bottom: -120px;
            right: 10%;
            animation-delay: -7s;
        }

        @keyframes float {
            0% { transform: translate(0, 0) scale(1); }
            50% { transform: translate(40px, -30px) scale(1.08); }
            100% { transform: translate(-30px, 40px) scale(0.95); }
        }

        /* Main Container */
        .auth-wrapper {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 1120px;
            margin: 2rem auto;
            padding: 1.5rem;
            display: grid;
            grid-template-columns: 1.1fr 1fr;
            gap: 2.5rem;
            align-items: center;
        }

        /* Left Side: Brand Story / Showcase */
        .brand-showcase {
            padding: 2.5rem 2rem;
            display: flex;
            flex-direction: column;
            gap: 2rem;
        }

        .showcase-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.4rem 0.9rem;
            background: rgba(255, 107, 0, 0.1);
            border: 1px solid rgba(255, 107, 0, 0.25);
            border-radius: 100px;
            width: fit-content;
            font-size: 0.8rem;
            font-weight: 600;
            color: #ff9142;
            letter-spacing: 0.02em;
            text-transform: uppercase;
        }

        .pulse-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background-color: var(--accent-emerald);
            box-shadow: 0 0 10px var(--accent-emerald);
            animation: pulse-glow 2s infinite;
        }

        @keyframes pulse-glow {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.4; transform: scale(0.85); }
        }

        .showcase-heading {
            font-size: 2.6rem;
            font-weight: 800;
            line-height: 1.15;
            letter-spacing: -0.03em;
            background: linear-gradient(135deg, #ffffff 40%, #94a3b8 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .showcase-heading span {
            background: linear-gradient(135deg, #ff8a3d 0%, #ff5500 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .showcase-desc {
            font-size: 1.05rem;
            color: var(--text-body);
            line-height: 1.6;
            max-width: 480px;
        }

        .feature-list {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            margin-top: 0.5rem;
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 0.9rem;
            padding: 0.85rem 1.1rem;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.06);
            border-radius: 14px;
            backdrop-filter: blur(8px);
            transition: all 0.3s ease;
        }

        .feature-item:hover {
            background: rgba(255, 255, 255, 0.05);
            border-color: rgba(255, 107, 0, 0.25);
            transform: translateX(4px);
        }

        .feature-icon-box {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: rgba(255, 107, 0, 0.12);
            color: #ff9142;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .feature-text {
            font-size: 0.92rem;
            font-weight: 500;
            color: #e2e8f0;
        }

        .feature-text small {
            display: block;
            color: var(--text-muted);
            font-size: 0.78rem;
            font-weight: 400;
            margin-top: 1px;
        }

        /* Right Side: Auth Card */
        .auth-card-container {
            width: 100%;
        }

        .auth-card {
            background: var(--bg-card);
            border: 1px solid var(--border-card);
            border-radius: 24px;
            padding: 2.5rem 2.25rem;
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            box-shadow: 
                0 25px 60px -15px rgba(0, 0, 0, 0.7),
                0 0 0 1px rgba(255, 255, 255, 0.05) inset;
            position: relative;
            overflow: hidden;
            animation: card-appear 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes card-appear {
            0% { opacity: 0; transform: translateY(16px) scale(0.98); }
            100% { opacity: 1; transform: translateY(0) scale(1); }
        }

        .auth-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: linear-gradient(90deg, transparent, var(--primary), var(--accent-cyan), transparent);
            opacity: 0.8;
        }

        .auth-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .brand-logo-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 10px 22px;
            background: #ffffff;
            border-radius: 14px;
            margin-bottom: 1.25rem;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.3);
            max-width: 220px;
        }

        .brand-logo-badge img {
            max-height: 42px;
            width: auto;
            max-width: 100%;
            object-fit: contain;
            display: block;
        }

        .brand-fallback-logo {
            font-size: 1.35rem;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: -0.02em;
        }

        .auth-title {
            font-size: 1.6rem;
            font-weight: 700;
            letter-spacing: -0.02em;
            color: var(--text-heading);
            margin-bottom: 0.35rem;
        }

        .auth-subtitle {
            font-size: 0.88rem;
            color: var(--text-body);
        }

        /* Alerts */
        .alert-container {
            margin-bottom: 1.5rem;
        }

        .alert-banner {
            padding: 0.9rem 1rem;
            border-radius: 12px;
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            font-size: 0.86rem;
            line-height: 1.45;
            position: relative;
            animation: alert-slide 0.3s ease;
        }

        @keyframes alert-slide {
            from { opacity: 0; transform: translateY(-8px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .alert-banner.alert-error {
            background: var(--error-bg);
            border: 1px solid var(--error-border);
            color: #fca5a5;
        }

        .alert-banner.alert-success {
            background: var(--success-bg);
            border: 1px solid var(--success-border);
            color: #6ee7b7;
        }

        .alert-icon {
            flex-shrink: 0;
            margin-top: 1px;
        }

        .alert-content {
            flex: 1;
        }

        .alert-content strong {
            display: block;
            font-weight: 600;
            margin-bottom: 2px;
            color: #ffffff;
        }

        .alert-dismiss {
            background: transparent;
            border: none;
            color: inherit;
            cursor: pointer;
            opacity: 0.7;
            padding: 2px;
            line-height: 1;
            transition: opacity 0.2s;
        }

        .alert-dismiss:hover {
            opacity: 1;
        }

        /* Typo Fix Suggestion */
        .typo-fix-suggestion {
            margin-top: 0.45rem;
            padding-top: 0.45rem;
            border-top: 1px dashed rgba(239, 68, 68, 0.25);
            font-size: 0.82rem;
            color: #ffffff;
        }

        .btn-typo-fix {
            background: #ef4444;
            color: #ffffff;
            border: none;
            padding: 2px 8px;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 600;
            cursor: pointer;
            margin-left: 6px;
            transition: background 0.2s;
        }

        .btn-typo-fix:hover {
            background: #dc2626;
        }

        /* Form Controls */
        .form-group {
            margin-bottom: 1.25rem;
        }

        .form-label {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.82rem;
            font-weight: 600;
            color: #cbd5e1;
            margin-bottom: 0.45rem;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-icon-left {
            position: absolute;
            left: 1rem;
            color: var(--text-muted);
            pointer-events: none;
            transition: color 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .form-input {
            width: 100%;
            height: 48px;
            padding: 0 1rem 0 2.85rem;
            background: var(--input-bg);
            border: 1px solid var(--input-border);
            border-radius: 12px;
            color: #ffffff;
            font-family: inherit;
            font-size: 0.92rem;
            transition: all 0.2s ease;
            outline: none;
        }

        .form-input::placeholder {
            color: rgba(148, 163, 184, 0.45);
        }

        .form-input:focus {
            border-color: var(--primary);
            background: rgba(15, 23, 42, 0.9);
            box-shadow: 0 0 0 3px var(--primary-glow);
        }

        .form-input:focus + .input-icon-left,
        .input-wrapper:focus-within .input-icon-left {
            color: var(--primary);
        }

        .form-input.is-invalid {
            border-color: var(--error);
            box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.15);
        }

        .input-btn-right {
            position: absolute;
            right: 0.75rem;
            background: transparent;
            border: none;
            color: var(--text-muted);
            cursor: pointer;
            padding: 0.4rem;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
        }

        .input-btn-right:hover {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.08);
        }

        .caps-warning {
            display: none;
            align-items: center;
            gap: 4px;
            font-size: 0.74rem;
            color: #fbbf24;
            margin-top: 0.35rem;
            font-weight: 500;
        }

        .caps-warning.active {
            display: flex;
        }

        /* Checkbox & Options */
        .options-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 1.25rem 0 1.6rem 0;
            font-size: 0.84rem;
        }

        .custom-checkbox {
            display: flex;
            align-items: center;
            gap: 0.55rem;
            cursor: pointer;
            user-select: none;
            color: var(--text-body);
            transition: color 0.2s;
        }

        .custom-checkbox:hover {
            color: #e2e8f0;
        }

        .custom-checkbox input[type="checkbox"] {
            position: absolute;
            opacity: 0;
            cursor: pointer;
            height: 0;
            width: 0;
        }

        .checkbox-mark {
            width: 18px;
            height: 18px;
            border-radius: 5px;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid var(--input-border);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
        }

        .custom-checkbox input[type="checkbox"]:checked ~ .checkbox-mark {
            background: var(--primary);
            border-color: var(--primary);
        }

        .checkbox-mark svg {
            display: none;
            color: #ffffff;
        }

        .custom-checkbox input[type="checkbox"]:checked ~ .checkbox-mark svg {
            display: block;
        }

        .forgot-link {
            color: #ff9142;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.2s;
        }

        .forgot-link:hover {
            color: #ffa768;
            text-decoration: underline;
        }

        /* Submit Button */
        .btn-submit {
            width: 100%;
            height: 50px;
            background: linear-gradient(135deg, #ff6b00 0%, #e05e00 100%);
            border: none;
            border-radius: 12px;
            color: #ffffff;
            font-family: inherit;
            font-size: 0.98rem;
            font-weight: 700;
            letter-spacing: 0.01em;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.6rem;
            transition: all 0.25s ease;
            box-shadow: 0 4px 16px rgba(255, 107, 0, 0.35);
            position: relative;
            overflow: hidden;
        }

        .btn-submit::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.6s ease;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(255, 107, 0, 0.5);
        }

        .btn-submit:hover::after {
            left: 100%;
        }

        .btn-submit:active {
            transform: translateY(0);
        }

        .btn-submit:disabled {
            opacity: 0.7;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        .spinner-loader {
            display: none;
            width: 18px;
            height: 18px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: #ffffff;
            animation: spin 0.8s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        .btn-submit.loading .btn-text {
            display: none;
        }

        .btn-submit.loading .spinner-loader {
            display: inline-block;
        }

        .btn-submit.loading .btn-loading-text {
            display: inline-block;
        }

        .btn-loading-text {
            display: none;
        }

        /* Quick-fill & Demo Section */
        .quick-access-box {
            margin-top: 1.5rem;
            padding-top: 1.25rem;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 0.75rem;
        }

        .quick-access-title {
            font-size: 0.78rem;
            color: var(--text-muted);
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .btn-quick-fill {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #e2e8f0;
            padding: 0.35rem 0.75rem;
            border-radius: 8px;
            font-size: 0.78rem;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: all 0.2s;
        }

        .btn-quick-fill:hover {
            background: rgba(255, 107, 0, 0.15);
            border-color: rgba(255, 107, 0, 0.3);
            color: #ff9142;
        }

        /* Footer Security Notice */
        .auth-footer {
            margin-top: 1.75rem;
            text-align: center;
            display: flex;
            flex-direction: column;
            gap: 0.6rem;
            align-items: center;
            font-size: 0.76rem;
            color: var(--text-muted);
        }

        .security-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            color: #64748b;
        }

        .back-to-store {
            color: var(--text-body);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            transition: color 0.2s;
        }

        .back-to-store:hover {
            color: #ffffff;
        }

        /* Responsive Breakpoints */
        @media (max-width: 991px) {
            .auth-wrapper {
                grid-template-columns: 1fr;
                max-width: 480px;
                margin: 1.5rem auto;
                padding: 1rem;
            }

            .brand-showcase {
                display: none;
            }

            .auth-card {
                padding: 2rem 1.75rem;
            }
        }

        @media (max-width: 480px) {
            .auth-card {
                padding: 1.75rem 1.25rem;
                border-radius: 20px;
            }

            .auth-title {
                font-size: 1.4rem;
            }
        }
    </style>
</head>
<body>

    <!-- Ambient Dynamic Background -->
    <div class="ambient-canvas">
        <div class="ambient-grid"></div>
        <div class="glow-orb orb-1"></div>
        <div class="glow-orb orb-2"></div>
    </div>

    <!-- Main Container -->
    <div class="auth-wrapper">

        <!-- Left Showcase Panel (Desktop) -->
        <div class="brand-showcase">
            <div class="showcase-badge">
                <span class="pulse-dot"></span>
                <span>Enterprise Admin OS</span>
            </div>

            <h1 class="showcase-heading">
                Intelligent Control Center for <span>{{ $generalsetting->name ?? 'Oversizebazar' }}</span>
            </h1>

            <p class="showcase-desc">
                High-performance e-commerce management suite. Monitor real-time orders, manage multi-tier vendor operations, track analytics, and automate fulfillment seamlessly.
            </p>

            <div class="feature-list">
                <div class="feature-item">
                    <div class="feature-icon-box">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="9" cy="21" r="1"></circle>
                            <circle cx="20" cy="21" r="1"></circle>
                            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                        </svg>
                    </div>
                    <div class="feature-text">
                        Order & Inventory Pipeline
                        <small>End-to-end order processing, tracking & courier webhooks</small>
                    </div>
                </div>

                <div class="feature-item">
                    <div class="feature-icon-box">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                        </svg>
                    </div>
                    <div class="feature-text">
                        Vendor & Reseller Network
                        <small>Automated commissions, wallet payouts & shop verification</small>
                    </div>
                </div>

                <div class="feature-item">
                    <div class="feature-icon-box">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                        </svg>
                    </div>
                    <div class="feature-text">
                        AI Risk & Fraud Detection
                        <small>Automated fraud scoring, duplicate suppression & security guards</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Side: Login Card -->
        <div class="auth-card-container">
            <div class="auth-card">

                <div class="auth-header">
                    <div class="brand-logo-badge">
                        @if(!empty($generalsetting->dark_logo) || !empty($generalsetting->white_logo))
                            <img src="{{ asset($generalsetting->dark_logo ?? $generalsetting->white_logo) }}" alt="{{ $generalsetting->name ?? 'Oversizebazar' }}">
                        @else
                            <span class="brand-fallback-logo">{{ $generalsetting->name ?? 'OVERSIZE BAZAR' }}</span>
                        @endif
                    </div>
                    <h2 class="auth-title">Welcome Back</h2>
                    <p class="auth-subtitle">Sign in to your administrative account</p>
                </div>

                <!-- Server Alerts -->
                <div class="alert-container">
                    @if(session('error'))
                        <div class="alert-banner alert-error" id="session-error-banner">
                            <div class="alert-icon">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <line x1="12" y1="8" x2="12" y2="12"></line>
                                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                                </svg>
                            </div>
                            <div class="alert-content">
                                <strong>Authentication Failed</strong>
                                <span>{{ session('error') }}</span>
                            </div>
                            <button type="button" class="alert-dismiss" onclick="dismissBanner('session-error-banner')">&times;</button>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert-banner alert-error" id="validation-error-banner">
                            <div class="alert-icon">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <line x1="12" y1="8" x2="12" y2="12"></line>
                                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                                </svg>
                            </div>
                            <div class="alert-content">
                                <strong>Invalid Credentials</strong>
                                <span>{{ $errors->first() }}</span>
                                <div id="typo-suggestion-container" class="typo-fix-suggestion" style="display: none;">
                                    Did you mean <strong id="typo-suggestion-email" style="display:inline;color:#ff9142;"></strong>?
                                    <button type="button" class="btn-typo-fix" onclick="applyTypoFix()">Fix Now</button>
                                </div>
                            </div>
                            <button type="button" class="alert-dismiss" onclick="dismissBanner('validation-error-banner')">&times;</button>
                        </div>
                    @endif

                    @if(session('status'))
                        <div class="alert-banner alert-success" id="status-banner">
                            <div class="alert-icon">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                    <polyline points="22 4 12 14.01 9 11.01"></polyline>
                                </svg>
                            </div>
                            <div class="alert-content">
                                <strong>Success</strong>
                                <span>{{ session('status') }}</span>
                            </div>
                            <button type="button" class="alert-dismiss" onclick="dismissBanner('status-banner')">&times;</button>
                        </div>
                    @endif
                </div>

                <!-- Login Form -->
                <form method="POST" action="{{ route('login') }}" id="loginForm" autocomplete="on">
                    @csrf

                    <!-- Email Field -->
                    <div class="form-group">
                        <label for="email" class="form-label">
                            <span>Email Address</span>
                        </label>
                        <div class="input-wrapper">
                            <span class="input-icon-left">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                                    <polyline points="22,6 12,13 2,6"></polyline>
                                </svg>
                            </span>
                            <input 
                                id="email" 
                                type="email" 
                                class="form-input @error('email') is-invalid @enderror" 
                                name="email" 
                                value="{{ old('email') }}" 
                                required 
                                autofocus 
                                autocomplete="email"
                                placeholder="admin@example.com"
                                oninput="checkEmailTypo(this.value)"
                            >
                        </div>
                    </div>

                    <!-- Password Field -->
                    <div class="form-group">
                        <div class="form-label">
                            <span>Password</span>
                            <div id="capsLockWarning" class="caps-warning">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
                                    <line x1="12" y1="9" x2="12" y2="13"></line>
                                    <line x1="12" y1="17" x2="12.01" y2="17"></line>
                                </svg>
                                <span>Caps Lock is ON</span>
                            </div>
                        </div>
                        <div class="input-wrapper">
                            <span class="input-icon-left">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                                </svg>
                            </span>
                            <input 
                                id="password" 
                                type="password" 
                                class="form-input @error('password') is-invalid @enderror" 
                                name="password" 
                                required 
                                autocomplete="current-password"
                                placeholder="&bull;&bull;&bull;&bull;&bull;&bull;&bull;&bull;"
                            >
                            <button 
                                type="button" 
                                class="input-btn-right" 
                                id="togglePasswordBtn" 
                                onclick="togglePasswordVisibility()" 
                                title="Show or hide password" 
                                aria-label="Toggle password visibility"
                            >
                                <svg id="eyeIcon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                                <svg id="eyeOffIcon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none;">
                                    <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
                                    <line x1="1" y1="1" x2="23" y2="23"></line>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Remember & Forgot Password -->
                    <div class="options-row">
                        <label class="custom-checkbox" for="checkbox-signin">
                            <input type="checkbox" name="remember" id="checkbox-signin" value="1">
                            <span class="checkbox-mark">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                            </span>
                            <span>Keep me signed in</span>
                        </label>

                        <a href="{{ route('admin.password.request') }}" class="forgot-link">
                            Forgot password?
                        </a>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="btn-submit" id="submitBtn">
                        <span class="btn-text">Sign In to Dashboard</span>
                        <span class="spinner-loader"></span>
                        <span class="btn-loading-text">Verifying credentials...</span>
                    </button>
                </form>

                <!-- Quick-Fill Admin Credentials for Convenience / Demo -->
                <div class="quick-access-box">
                    <span class="quick-access-title">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon>
                        </svg>
                        Admin Quick-Fill
                    </span>
                    <button type="button" class="btn-quick-fill" onclick="fillAdminCredentials()">
                        <span>Fill Credentials</span>
                        <span id="quickFillStatus" style="font-size:0.7rem;opacity:0.8;"></span>
                    </button>
                </div>

                <!-- Trust Footer -->
                <div class="auth-footer">
                    <div class="security-badge">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                        </svg>
                        <span>End-to-End Encrypted Session &bull; 256-Bit SSL</span>
                    </div>
                    <a href="{{ url('/') }}" class="back-to-store">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="19" y1="12" x2="5" y2="12"></line>
                            <polyline points="12 19 5 12 12 5"></polyline>
                        </svg>
                        <span>Return to Storefront</span>
                    </a>
                </div>

            </div>
        </div>

    </div>

    <!-- Interactive Client-side Script -->
    <script>
        // Password Visibility Toggle
        function togglePasswordVisibility() {
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');
            const eyeOffIcon = document.getElementById('eyeOffIcon');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.style.display = 'none';
                eyeOffIcon.style.display = 'block';
            } else {
                passwordInput.type = 'password';
                eyeIcon.style.display = 'block';
                eyeOffIcon.style.display = 'none';
            }
        }

        // Caps Lock Warning
        const passwordInput = document.getElementById('password');
        const capsLockWarning = document.getElementById('capsLockWarning');

        if (passwordInput && capsLockWarning) {
            passwordInput.addEventListener('keyup', function(e) {
                if (e.getModifierState && e.getModifierState('CapsLock')) {
                    capsLockWarning.classList.add('active');
                } else {
                    capsLockWarning.classList.remove('active');
                }
            });
            passwordInput.addEventListener('keydown', function(e) {
                if (e.getModifierState && e.getModifierState('CapsLock')) {
                    capsLockWarning.classList.add('active');
                } else {
                    capsLockWarning.classList.remove('active');
                }
            });
        }

        // Banner Dismiss
        function dismissBanner(bannerId) {
            const banner = document.getElementById(bannerId);
            if (banner) {
                banner.style.transition = 'opacity 0.25s ease, transform 0.25s ease';
                banner.style.opacity = '0';
                banner.style.transform = 'translateY(-6px)';
                setTimeout(() => banner.remove(), 250);
            }
        }

        // Email Typo Detection (e.g. admin@gmail.coma -> admin@gmail.com)
        let suggestedEmail = '';
        function checkEmailTypo(val) {
            const typoContainer = document.getElementById('typo-suggestion-container');
            const typoEmailSpan = document.getElementById('typo-suggestion-email');
            if (!typoContainer || !typoEmailSpan) return;

            const trimmed = val.trim().toLowerCase();
            const typoSuffixes = [
                { bad: '@gmail.coma', good: '@gmail.com' },
                { bad: '@gmail.comm', good: '@gmail.com' },
                { bad: '@gmai.com', good: '@gmail.com' },
                { bad: '@gmial.com', good: '@gmail.com' },
                { bad: '@gmail.co', good: '@gmail.com' },
                { bad: '.coma', good: '.com' },
                { bad: '.comm', good: '.com' },
                { bad: '.cmo', good: '.com' }
            ];

            let foundMatch = null;
            for (let t of typoSuffixes) {
                if (trimmed.endsWith(t.bad)) {
                    foundMatch = trimmed.slice(0, trimmed.length - t.bad.length) + t.good;
                    break;
                }
            }

            if (foundMatch && foundMatch !== trimmed) {
                suggestedEmail = foundMatch;
                typoEmailSpan.textContent = suggestedEmail;
                typoContainer.style.display = 'block';
            } else {
                suggestedEmail = '';
                typoContainer.style.display = 'none';
            }
        }

        function applyTypoFix() {
            if (suggestedEmail) {
                const emailInput = document.getElementById('email');
                emailInput.value = suggestedEmail;
                emailInput.classList.remove('is-invalid');
                document.getElementById('typo-suggestion-container').style.display = 'none';
                emailInput.focus();
            }
        }

        // Check typo on load if old value was filled
        document.addEventListener('DOMContentLoaded', function() {
            const emailInput = document.getElementById('email');
            if (emailInput && emailInput.value) {
                checkEmailTypo(emailInput.value);
            }
        });

        // Quick-Fill Functionality
        function fillAdminCredentials() {
            const emailInput = document.getElementById('email');
            const passwordInput = document.getElementById('password');
            const statusSpan = document.getElementById('quickFillStatus');

            emailInput.value = 'admin@gmail.com';
            passwordInput.value = '12345678';
            emailInput.classList.remove('is-invalid');
            passwordInput.classList.remove('is-invalid');

            // Hide typo suggestion if any
            const typoContainer = document.getElementById('typo-suggestion-container');
            if (typoContainer) typoContainer.style.display = 'none';

            if (statusSpan) {
                statusSpan.textContent = '✓ Ready!';
                statusSpan.style.color = '#10b981';
                setTimeout(() => { statusSpan.textContent = ''; }, 2000);
            }

            // Highlight button
            const submitBtn = document.getElementById('submitBtn');
            submitBtn.focus();
        }

        // Form Submission Loading State
        const loginForm = document.getElementById('loginForm');
        const submitBtn = document.getElementById('submitBtn');

        if (loginForm && submitBtn) {
            loginForm.addEventListener('submit', function() {
                submitBtn.classList.add('loading');
                submitBtn.disabled = true;
            });
        }
    </script>
</body>
</html>
