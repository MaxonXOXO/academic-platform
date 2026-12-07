<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Carmel Linx - My Leave & Staff Portal</title>
    <!-- CSRF Token & PWA Meta Tags -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#0f172a">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="Carmel Linx">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">

    <!-- Google Fonts & FontAwesome -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --app-bg: #090d16;
            --card-bg: rgba(15, 23, 42, 0.92);
            --card-border: rgba(255, 255, 255, 0.08);
            --accent-cyan: #06b6d4;
            --accent-emerald: #10b981;
            --accent-amber: #f59e0b;
            --accent-rose: #f43f5e;
            --accent-purple: #8b5cf6;
            --accent-blue: #3b82f6;
        }

        /* Utility Dark Classes for Tailwind Parity & Dark Theme Consistency */
        .bg-slate-950 { background-color: #020617 !important; }
        .bg-slate-900 { background-color: #0f172a !important; }
        .bg-slate-800 { background-color: #1e293b !important; }
        .bg-slate-900\/90 { background-color: rgba(15, 23, 42, 0.9) !important; }
        .border-slate-800 { border-color: rgba(255, 255, 255, 0.1) !important; }
        .border-slate-700 { border-color: rgba(255, 255, 255, 0.15) !important; }
        .text-slate-100 { color: #f8fafc !important; }
        .text-slate-200 { color: #e2e8f0 !important; }
        .text-slate-300 { color: #cbd5e1 !important; }
        .text-slate-400 { color: #94a3b8 !important; }

        .modal-content {
            background-color: #090d16 !important;
            color: #f3f4f6 !important;
            border: 1px solid rgba(255, 255, 255, 0.12) !important;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.7) !important;
        }

        .modal-header {
            background-color: #0f172a !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1) !important;
            color: #ffffff !important;
        }

        .modal-body {
            background-color: #090d16 !important;
            color: #f3f4f6 !important;
        }

        .modal-footer {
            background-color: #0f172a !important;
            border-top: 1px solid rgba(255, 255, 255, 0.1) !important;
        }

        .btn-cyan {
            background-color: #06b6d4 !important;
            color: #0f172a !important;
            font-weight: 700;
        }

        .btn-outline-cyan {
            color: #06b6d4 !important;
            border-color: rgba(6, 182, 212, 0.4) !important;
        }

        .btn-outline-cyan:hover, .btn-check:checked + .btn-outline-cyan {
            background-color: #06b6d4 !important;
            color: #0f172a !important;
        }

        /* Large Touch-Friendly Responsive Period Circle Buttons */
        .period-circle-btn {
            width: 44px;
            height: 44px;
            max-width: 48px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 900;
            font-size: 0.95rem;
            font-family: monospace;
            color: #06b6d4;
            border: 2px solid rgba(6, 182, 212, 0.4);
            background: rgba(6, 182, 212, 0.08);
            transition: all 0.15s ease-in-out;
            cursor: pointer;
            user-select: none;
            margin: 0 auto;
        }

        .period-circle-btn:hover {
            border-color: #06b6d4;
            background: rgba(6, 182, 212, 0.2);
        }

        .btn-check:checked + .period-circle-btn {
            background-color: #06b6d4 !important;
            color: #0f172a !important;
            border-color: #06b6d4 !important;
            box-shadow: 0 0 14px rgba(6, 182, 212, 0.6);
            transform: scale(1.08);
        }

        /* Compact Dropdown List Options Styling */
        select option, #attLessonPlanSelect option {
            font-size: 0.72rem !important;
            padding: 5px 8px !important;
            background-color: #0f172a !important;
            color: #ffffff !important;
        }

        body {
            background-color: var(--app-bg);
            color: #f3f4f6;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.95rem;
            min-height: 100vh;
            padding-bottom: 120px; /* Ample space to prevent bottom navigation overlap */
            -webkit-tap-highlight-color: transparent;
        }

        .mobile-container {
            max-width: 520px;
            margin: 0 auto;
            min-height: 100vh;
            background-color: var(--app-bg);
            position: relative;
            padding-bottom: 30px;
        }

        @media (min-width: 768px) {
            body {
                padding-bottom: 40px;
            }
            /* Hide entire mobile layout on desktop */
            .mobile-container {
                display: none !important;
            }
            /* Show desktop layout only on desktop */
            .desktop-dashboard {
                display: flex !important;
            }
            .bottom-nav {
                position: static !important;
                transform: none !important;
                max-width: 100% !important;
                border-radius: 16px;
                margin-top: 24px;
                border: 1px solid var(--card-border) !important;
            }
            .desktop-banner {
                display: flex !important;
            }
        }

        @media (max-width: 767px) {
            .desktop-banner {
                display: none !important;
            }
            /* Hide desktop layout on mobile */
            .desktop-dashboard {
                display: none !important;
            }
        }

        /* ── Desktop Dashboard Layout ── */
        .desktop-dashboard {
            display: none;
            min-height: 100vh;
            background: #090d16;
            font-family: 'Inter', 'Plus Jakarta Sans', sans-serif;
            font-size: 0.82rem;
        }

        .desk-sidebar {
            width: 210px;
            min-width: 210px;
            background: rgba(10, 16, 31, 0.98);
            border-right: 1px solid rgba(255,255,255,0.07);
            display: flex;
            flex-direction: column;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
        }

        .desk-sidebar-brand {
            padding: 14px 14px 12px;
            border-bottom: 1px solid rgba(255,255,255,0.06);
        }

        .desk-nav-section-label {
            font-size: 0.6rem;
            font-weight: 700;
            color: #334155;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            padding: 10px 14px 4px;
        }

        .desk-nav-item {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 7px 12px;
            border-radius: 7px;
            margin: 1px 8px;
            font-size: 0.78rem;
            font-weight: 600;
            color: #64748b;
            cursor: pointer;
            transition: all 0.15s ease;
            text-decoration: none;
            border: none;
            background: transparent;
            width: calc(100% - 16px);
            text-align: left;
            line-height: 1.3;
        }

        .desk-nav-item:hover {
            background: rgba(255,255,255,0.05);
            color: #cbd5e1;
        }

        .desk-nav-item.active {
            background: rgba(37, 99, 235, 0.18);
            color: #60a5fa;
            border: 1px solid rgba(37, 99, 235, 0.28);
        }

        .desk-nav-item .desk-nav-icon {
            font-size: 0.78rem;
            width: 16px;
            text-align: center;
            flex-shrink: 0;
        }

        .desk-main {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
        }

        .desk-topbar {
            height: 48px;
            background: rgba(10, 16, 31, 0.98);
            backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(255,255,255,0.07);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 22px;
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .desk-content {
            flex: 1;
            overflow-y: auto;
            padding: 18px 22px;
        }

        .desk-panel {
            display: none;
        }

        .desk-panel.active {
            display: block;
            animation: deskFadeIn 0.2s ease;
        }

        @keyframes deskFadeIn {
            from { opacity: 0; transform: translateY(5px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .desk-card {
            background: #0d1525;
            border: 1px solid rgba(255,255,255,0.07);
            border-radius: 10px;
            padding: 14px 16px;
            margin-bottom: 14px;
        }

        .desk-card-title {
            font-size: 0.78rem;
            font-weight: 700;
            color: #cbd5e1;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 7px;
            padding-bottom: 10px;
            border-bottom: 1px solid rgba(255,255,255,0.06);
        }

        .desk-stat-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(110px, 1fr));
            gap: 10px;
            margin-bottom: 14px;
        }

        .desk-stat-pill {
            background: #0a1122;
            border: 1px solid rgba(255,255,255,0.07);
            border-radius: 8px;
            padding: 10px 12px;
            text-align: center;
        }

        .desk-stat-pill .val {
            font-size: 1.3rem;
            font-weight: 800;
            line-height: 1;
        }

        .desk-stat-pill .lbl {
            font-size: 0.62rem;
            font-weight: 700;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-top: 4px;
        }

        /* Punch cards (IN/OUT/Hours) */
        .punch-time-card {
            background: #0a1122;
            border: 1px solid rgba(255,255,255,0.07);
            border-radius: 9px;
            padding: 12px 14px;
            text-align: center;
        }

        .punch-time-label {
            font-size: 0.6rem;
            font-weight: 700;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 6px;
        }

        .punch-time-value {
            font-size: 1.35rem;
            font-weight: 800;
            font-family: 'JetBrains Mono', 'Courier New', monospace;
            line-height: 1;
        }

        .punch-time-sub {
            margin-top: 5px;
        }

        /* Punch Log Table */
        .punch-log-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.78rem;
        }

        .punch-log-table th {
            background: #0a1122;
            color: #475569;
            font-size: 0.65rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            padding: 8px 12px;
            text-align: left;
            border-bottom: 1px solid rgba(255,255,255,0.07);
        }

        .punch-log-table td {
            padding: 8px 12px;
            border-bottom: 1px solid rgba(255,255,255,0.04);
            vertical-align: middle;
        }

        .punch-log-table tr:last-child td {
            border-bottom: none;
        }

        .punch-log-table tr:hover td {
            background: rgba(255,255,255,0.02);
        }

        .punch-status-badge {
            display: inline-flex;
            align-items: center;
            gap: 3px;
            padding: 2px 8px;
            border-radius: 20px;
            font-size: 0.63rem;
            font-weight: 700;
        }

        .punch-status-badge.present  { background: rgba(16,185,129,0.12); color: #34d399; border: 1px solid rgba(16,185,129,0.25); }
        .punch-status-badge.late     { background: rgba(245,158,11,0.12);  color: #fbbf24; border: 1px solid rgba(245,158,11,0.25); }
        .punch-status-badge.early-out{ background: rgba(168,85,247,0.12);  color: #c084fc; border: 1px solid rgba(168,85,247,0.25); }
        .punch-status-badge.absent   { background: rgba(239,68,68,0.1);    color: #f87171; border: 1px solid rgba(239,68,68,0.2); }
        .punch-status-badge.holiday  { background: rgba(99,102,241,0.12);  color: #a5b4fc; border: 1px solid rgba(99,102,241,0.25); }
        .punch-status-badge.no-record{ background: rgba(100,116,139,0.1);  color: #64748b; border: 1px solid rgba(100,116,139,0.2); }

        /* Leave history rows */
        .leave-row {
            background: #0a1122;
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 8px;
            padding: 10px 14px;
            margin-bottom: 8px;
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 10px;
            align-items: center;
        }

        .desk-form-label {
            font-size: 0.66rem;
            font-weight: 700;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            margin-bottom: 4px;
            display: block;
        }

        .desk-form-input {
            width: 100%;
            padding: 7px 10px;
            background: #0a1122;
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 7px;
            color: #e2e8f0;
            font-size: 0.78rem;
            font-family: inherit;
            outline: none;
            transition: border-color 0.15s;
        }

        .desk-form-input:focus {
            border-color: rgba(37, 99, 235, 0.5);
        }

        .desk-btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 16px;
            background: #2563eb;
            color: #fff;
            border: 1px solid #3b82f6;
            border-radius: 7px;
            font-size: 0.77rem;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.15s;
            font-family: inherit;
            text-decoration: none;
        }

        .desk-btn-primary:hover { background: #1d4ed8; color: #fff; }

        .desk-btn-secondary {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 14px;
            background: transparent;
            color: #64748b;
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 7px;
            font-size: 0.77rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.15s;
            font-family: inherit;
            text-decoration: none;
        }

        .desk-btn-secondary:hover { background: rgba(255,255,255,0.05); color: #cbd5e1; }

        .desk-section-divider {
            height: 1px;
            background: rgba(255,255,255,0.06);
            margin: 14px 0;
        }


        /* Mobile Header */
        .mobile-header {
            background: rgba(15, 23, 42, 0.95);
            backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--card-border);
            position: sticky;
            top: 0;
            z-index: 100;
            padding: 14px 16px;
        }

        /* App Cards */
        .app-card {
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            border-radius: 18px;
            padding: 18px;
            margin-bottom: 16px;
            box-shadow: 0 10px 25px -5px rgba(0,0,0,0.4);
            backdrop-filter: blur(12px);
        }

        /* Bottom Mobile Navigation */
        .bottom-nav {
            position: fixed;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 100%;
            max-width: 520px;
            background: rgba(15, 23, 42, 0.98);
            backdrop-filter: blur(20px);
            border-top: 1px solid var(--card-border);
            display: flex;
            justify-content: space-around;
            padding: 10px 4px;
            z-index: 1000;
        }

        .nav-link-mobile {
            color: #94a3b8;
            text-decoration: none;
            display: flex;
            flex-direction: column;
            align-items: center;
            font-size: 0.72rem;
            font-weight: 700;
            gap: 4px;
            flex: 1;
            text-align: center;
            transition: all 0.2s ease;
        }

        .nav-link-mobile.active {
            color: var(--accent-cyan);
        }

        .nav-link-mobile i {
            font-size: 1.15rem;
        }

        .badge-app {
            font-size: 0.76rem;
            padding: 4px 8px;
            border-radius: 8px;
            font-weight: 700;
        }

        .avatar-mobile {
            width: 52px;
            height: 52px;
            border-radius: 50%;
            border: 2px solid var(--accent-cyan);
            object-fit: cover;
            object-position: center 15%;
            transform: scale(var(--avatar-zoom, 1.08));
            transition: transform 0.2s ease, object-position 0.2s ease;
        }

        /* Stat Mini Card */
        .stat-card {
            background: rgba(30, 41, 59, 0.4);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 10px;
            padding: 6px 4px;
        }

        .form-control, .form-select {
            font-size: 0.88rem !important;
            padding: 8px 12px;
            background-color: rgba(15, 23, 42, 0.8) !important;
            border: 1px solid rgba(255, 255, 255, 0.15) !important;
            color: #ffffff !important;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--accent-cyan) !important;
            box-shadow: 0 0 10px rgba(6, 182, 212, 0.2) !important;
        }

        .form-label {
            font-size: 0.8rem !important;
            font-weight: 700;
            color: #cbd5e1;
        }

        .brand-title {
            font-weight: 900 !important;
            font-size: 1.22rem;
            letter-spacing: -0.025em;
            background: linear-gradient(135deg, #38bdf8 0%, #60a5fa 45%, #f59e0b 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            filter: drop-shadow(0 2px 10px rgba(56, 189, 248, 0.4));
        }

        .fade-in {
            animation: fadeIn 0.3s ease-in-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(6px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
@php
    $userRole = session('userRole');
    $isPhysicalInstructor = in_array($userRole, ['Physical_Instructor', 'Physical Instructor', 'physical_instructor'])
        || in_array(strtolower($staff->designation ?? ''), ['physical_instructor', 'physical instructor']);
    $desktopUrl = '/dashboard/tutor?mode=desktop';
    if ($isPhysicalInstructor) {
        $desktopUrl = '/dashboard/lecturer?mode=desktop';
    } elseif (in_array($userRole, ['Academic_Coordinator', 'Academic Coordinator', 'Academic_Coordinator_SF', 'Gen_Dept_Coordinator_Self_Finance'])) {
        $desktopUrl = '/dashboard/academic-coordinator?mode=desktop';
    } elseif ($userRole === 'HOD') {
        $desktopUrl = '/dashboard/hod?mode=desktop';
    } elseif ($userRole === 'Gen_Dept_Coordinator_Aided') {
        $desktopUrl = '/dashboard/general-coordinator-aided?mode=desktop';
    } elseif (in_array($userRole, ['Super_Admin', 'Principal'])) {
        $desktopUrl = '/dashboard/principal?mode=desktop';
    } elseif ($userRole === 'Lecturer' || in_array($userRole, ['Workshop_Instructor', 'Workshop Instructor', 'Tradesman'])) {
        $desktopUrl = '/dashboard/lecturer?mode=desktop';
    } elseif ($userRole === 'Demonstrator') {
        $desktopUrl = '/dashboard/demonstrator?mode=desktop';
    } elseif ($userRole === 'Trade_Instructor') {
        $desktopUrl = '/dashboard/tradeinstructor?mode=desktop';
    } elseif ($userRole === 'Workshop_Superintendent') {
        $desktopUrl = '/dashboard/workshop?mode=desktop';
    } else {
        $desktopUrl = '/dashboard/lecturer?mode=desktop';
    }
@endphp

    <div class="mobile-container">

        <!-- Mobile Header -->
        <header class="mobile-header d-flex align-items-center justify-content-between" style="background: rgba(15, 23, 42, 0.92); backdrop-filter: blur(16px); border-bottom: 1px solid rgba(56, 189, 248, 0.15); padding: 12px 16px;">
            <div class="d-flex align-items-center" style="gap: 14px;">
                <div style="position: relative; padding: 2.5px; background: linear-gradient(135deg, rgba(56, 189, 248, 0.45), rgba(99, 102, 241, 0.25)); border-radius: 12px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.35);">
                    <img src="{{ asset('logo.jpg') }}" alt="Carmel Linx Logo" style="width: 36px; height: 36px; border-radius: 9.5px; object-fit: cover; display: block;">
                </div>
                <div class="ps-1">
                    <h5 class="brand-title mb-0" style="font-size: 1.18rem; font-weight: 900 !important; line-height: 1.1;">Carmel Linx</h5>
                    <span class="badge" style="background: rgba(56, 189, 248, 0.12); color: #38bdf8; border: 1px solid rgba(56, 189, 248, 0.35); font-size: 0.63rem; font-weight: 800; border-radius: 20px; padding: 2px 8px; letter-spacing: 0.05em; text-transform: uppercase; display: inline-flex; align-items: center; gap: 4px; margin-top: 2px;">
                        <span style="width: 5px; height: 5px; background-color: #38bdf8; border-radius: 50%; display: inline-block; box-shadow: 0 0 6px #38bdf8;"></span> Staff Portal
                    </span>
                </div>
            </div>
            <div class="d-flex align-items-center gap-1.5">
                <a href="{{ url('/logout') }}" onclick="localStorage.removeItem('carmel_remember_token'); localStorage.removeItem('carmel_remember_role'); return confirm('Are you sure you want to logout?');" class="btn btn-sm rounded-circle d-inline-flex align-items-center justify-content-center p-0 shadow-sm" style="width: 38px; height: 38px; background: rgba(239, 68, 68, 0.15); color: #f87171; border: 1px solid rgba(239, 68, 68, 0.4); transition: all 0.2s ease;" title="Logout" aria-label="Logout">
                    <i class="fa-solid fa-power-off" style="font-size: 0.95rem; filter: drop-shadow(0 0 4px rgba(239, 68, 68, 0.5));"></i>
                </a>
            </div>
        </header>

        <!-- Main Body Content -->
        <div class="p-3">

            <!-- Executive Flash Notice Broadcast Banner -->
            <div id="executiveFlashNoticeBanner" class="d-none mb-3"></div>

            <!-- Staff Identity Banner -->
            <div class="app-card border-start border-2 border-info p-2.5 mb-2.5">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <div class="position-relative flex-shrink-0">
                        <div style="width: 44px; height: 44px; border-radius: 50%; overflow: hidden; border: 2px solid var(--accent-cyan); display: flex; align-items: center; justify-content: center; background: #1e293b;">
                            @if(!empty($staff->photo_url))
                                <img id="staffBannerPhoto" src="{{ $staff->photo_url }}" alt="{{ $staff->name }}" class="avatar-mobile" style="width: 100%; height: 100%; object-fit: cover; object-position: center 15%; transform: scale(1.08);">
                            @else
                                <div id="staffBannerPhotoPlaceholder" class="w-100 h-100 flex items-center justify-center font-black text-white" style="font-size: 0.95rem; background: linear-gradient(135deg, #4f46e5, #7c3aed); display: flex; align-items: center; justify-content: center;">
                                    {{ strtoupper(substr($staff->name ?? 'S', 0, 2)) }}
                                </div>
                            @endif
                        </div>
                        <span class="position-absolute bottom-0 end-0 rounded-circle" style="width: 12px; height: 12px; background-color: #10b981; border: 2px solid #0f172a; box-shadow: 0 0 0 1px rgba(52, 211, 153, 0.4);" title="Online"></span>
                    </div>
                    <div class="overflow-hidden ps-1">
                        <h6 class="fw-bold text-white mb-0 text-truncate" style="font-size: 0.98rem;">{{ $staff->name ?? session('userName') }}</h6>
                        @php
                            $rawBranch = $staff->branch ?? session('userBranch') ?? '';
                            $deptName = function_exists('getFullBranchName') ? getFullBranchName($rawBranch) : $rawBranch;
                        @endphp
                        @if(!empty($deptName))
                            <small class="fw-medium d-block text-truncate mt-0.5" style="font-size: 0.74rem; color: #60a5fa !important;">
                                <i class="fa-solid fa-building-columns me-1" style="font-size: 0.68rem; color: #60a5fa !important;"></i>{{ $deptName }}
                            </small>
                        @endif
                    </div>
                </div>

                @php
                    $isMentor = (count($classrooms) > 0);
                @endphp

                <div class="row g-1.5 text-center">
                    @if($isMentor)
                    <div class="col-3">
                        <div class="stat-card cursor-pointer" onclick="openAssignedSubjectsModal()" style="cursor: pointer; transition: transform 0.15s, border-color 0.15s;" title="Tap to view assigned subjects & workshop access">
                            <span class="text-secondary uppercase d-block" style="font-size: 0.6rem; font-weight: 700;"><i class="fa-solid fa-book-open text-cyan me-1"></i>Subjects</span>
                            <strong class="text-white" style="font-size: 0.95rem;">{{ count($assignments) }}</strong>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="stat-card">
                            <span class="text-secondary uppercase d-block" style="font-size: 0.6rem; font-weight: 700;">Tutorship</span>
                            <strong class="text-cyan" style="font-size: 0.95rem;">{{ count($classrooms) }}</strong>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="stat-card">
                            <span class="text-secondary uppercase d-block" style="font-size: 0.6rem; font-weight: 700;">To-Dos</span>
                            <strong class="text-warning" style="font-size: 0.95rem;">{{ count($todos) }}</strong>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="stat-card">
                            <span class="text-secondary uppercase d-block" style="font-size: 0.6rem; font-weight: 700;">Events</span>
                            <strong style="color: #fb923c; font-size: 0.95rem;">{{ $eventsCount ?? 0 }}</strong>
                        </div>
                    </div>
                    @else
                    <div class="col-4">
                        <div class="stat-card cursor-pointer" onclick="openAssignedSubjectsModal()" style="cursor: pointer; transition: transform 0.15s, border-color 0.15s;" title="Tap to view assigned subjects & workshop access">
                            <span class="text-secondary uppercase d-block" style="font-size: 0.6rem; font-weight: 700;"><i class="fa-solid fa-book-open text-cyan me-1"></i>Subjects</span>
                            <strong class="text-white" style="font-size: 0.95rem;">{{ count($assignments) }}</strong>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="stat-card">
                            <span class="text-secondary uppercase d-block" style="font-size: 0.6rem; font-weight: 700;">To-Dos</span>
                            <strong class="text-warning" style="font-size: 0.95rem;">{{ count($todos) }}</strong>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="stat-card">
                            <span class="text-secondary uppercase d-block" style="font-size: 0.6rem; font-weight: 700;">Events</span>
                            <strong style="color: #fb923c; font-size: 0.95rem;">{{ $eventsCount ?? 0 }}</strong>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            @php
                $inTimeFormatted = (isset($todayPunch) && $todayPunch && $todayPunch->in_time) ? date('h:i A', strtotime($todayPunch->in_time)) : null;
                $outTimeFormatted = (isset($todayPunch) && $todayPunch && $todayPunch->out_time) ? date('h:i A', strtotime($todayPunch->out_time)) : null;
                
                $isPunchedIn = !empty($inTimeFormatted);
                $isPunchedOut = !empty($outTimeFormatted);
                $isCompleted = $isPunchedIn && $isPunchedOut;

                $inStatusLabel = 'PRESENT';
                if ($isPunchedIn && isset($todayPunch->in_time)) {
                    $inHi = date('H:i', strtotime($todayPunch->in_time));
                    if ($inHi < '08:45') {
                        $inStatusLabel = 'EARLY IN';
                    } elseif ($inHi > '09:15') {
                        $inStatusLabel = 'LATE IN';
                    } else {
                        $inStatusLabel = 'PRESENT';
                    }
                }

                $outStatusLabel = 'OUT RECORDED';
                if ($isPunchedOut && isset($todayPunch->out_time)) {
                    $outHi = date('H:i', strtotime($todayPunch->out_time));
                    if ($outHi < '16:00') {
                        $outStatusLabel = 'EARLY OUT';
                    } elseif ($outHi > '16:30') {
                        $outStatusLabel = 'LATE OUT';
                    } else {
                        $outStatusLabel = 'ON TIME OUT';
                    }
                }

                $campusHours = null;
                if ($isCompleted && isset($todayPunch->in_time) && isset($todayPunch->out_time)) {
                    $tIn = strtotime($todayPunch->punch_date . ' ' . $todayPunch->in_time);
                    $tOut = strtotime($todayPunch->punch_date . ' ' . $todayPunch->out_time);
                    $diffSec = max(0, $tOut - $tIn);
                    $hrs = floor($diffSec / 3600);
                    $mins = round(($diffSec % 3600) / 60);
                    $campusHours = "{$hrs}h {$mins}m in Campus";
                } elseif ($isPunchedIn && isset($todayPunch->in_time)) {
                    $tIn = strtotime(($todayPunch->punch_date ?? date('Y-m-d')) . ' ' . $todayPunch->in_time);
                    $tNow = time();
                    $diffSec = max(0, $tNow - $tIn);
                    $hrs = floor($diffSec / 3600);
                    $mins = round(($diffSec % 3600) / 60);
                    $campusHours = "{$hrs}h {$mins}m in Campus";
                }

                // Check if staff belongs to EL, CT, AU, or General SF staff categories
                $staffBranch = strtoupper($staff->branch ?? $staff->department ?? session('userBranch') ?? '');
                $staffRole   = strtoupper(session('userRole') ?? $staff->designation ?? '');

                $sfAllowedBranches = ['EL', 'CT', 'AU', 'GEN_SF', 'SF'];
                $sfAllowedRoles    = ['GEN_DEPT_COORDINATOR_SELF_FINANCE', 'ACADEMIC_COORDINATOR_SF'];

                $isSfStaff = in_array($staffBranch, $sfAllowedBranches)
                    || in_array($staffRole, $sfAllowedRoles)
                    || str_contains($staffRole, 'SELF_FINANCE')
                    || str_contains($staffRole, 'SELF FINANCE')
                    || str_contains($staffRole, '_SF')
                    || str_contains($staffBranch, 'SF');
            @endphp

            <!-- TAB PANES -->

            <!-- TAB 1: TODAY'S TIMETABLE & ATTENDANCE -->
            <div id="tab-classes" class="tab-pane fade-in">

            @if($isSfStaff)
            <!-- Ultra-Compact Staff Biometric Punch Card -->
            <div class="app-card mb-2.5 p-2.5 rounded-3" style="background: linear-gradient(135deg, rgba(15, 23, 42, 0.95), rgba(30, 41, 59, 0.85)); border: 1px solid rgba(56, 189, 248, 0.3); box-shadow: 0 4px 15px rgba(0, 0, 0, 0.35);">
                <!-- Compact Header & Action Row -->
                <div class="d-flex align-items-center justify-content-between gap-2">
                    <div class="d-flex align-items-center gap-2 overflow-hidden">
                        <div style="width: 34px; height: 34px; border-radius: 9px; background: linear-gradient(135deg, #0ea5e9, #10b981); display: flex; align-items: center; justify-content: center; color: #ffffff; font-size: 1rem; flex-shrink: 0; box-shadow: 0 2px 8px rgba(14, 165, 233, 0.4);">
                            <i class="fa-solid fa-camera-rotate"></i>
                        </div>
                        <div class="overflow-hidden">
                            <div class="d-flex align-items-center gap-1.5 flex-wrap">
                                <strong class="text-white text-truncate" style="font-size: 0.88rem; font-weight: 800;">Staff Biometric Punch</strong>
                                @if($isCompleted)
                                    <span class="badge px-2 py-0.5 rounded-pill" style="font-size: 0.65rem; font-weight: 900; background: #059669; color: #ffffff; border: 1px solid #34d399; box-shadow: 0 0 8px rgba(52, 211, 153, 0.4);">
                                        <i class="fa-solid fa-circle-check me-1"></i> COMPLETED
                                    </span>
                                @elseif($isPunchedIn)
                                    <span class="badge px-2 py-0.5 rounded-pill" style="font-size: 0.65rem; font-weight: 900; background: #0284c7; color: #ffffff; border: 1px solid #38bdf8; box-shadow: 0 0 10px rgba(56, 189, 248, 0.5);">
                                        <i class="fa-solid fa-right-to-bracket me-1"></i> CHECKED IN
                                    </span>
                                @else
                                    <span class="badge px-2 py-0.5 rounded-pill" style="font-size: 0.65rem; font-weight: 900; background: #d97706; color: #ffffff; border: 1px solid #fbbf24;">
                                        <i class="fa-solid fa-clock me-1"></i> NOT PUNCHED
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="flex-shrink-0 d-flex align-items-center gap-1.5">
                        @if($isCompleted)
                            <button type="button" onclick="openMobileMonthlyPunchModal()" class="btn btn-sm btn-outline-success rounded-pill px-3 py-1.5 fw-black" style="font-size: 0.78rem;" title="View Monthly Attendance & Punch Log">
                                <i class="fa-solid fa-circle-check me-1"></i> Punch Log
                            </button>
                        @else
                            <button type="button" onclick="openMobileMonthlyPunchModal()" class="btn btn-sm btn-outline-info rounded-pill px-2.5 py-1.5 fw-bold text-cyan" style="font-size: 0.74rem;" title="Monthly Attendance & Punch Log">
                                <i class="fa-solid fa-calendar-days me-1"></i> Punch Log
                            </button>
                            @if($isPunchedIn)
                                <a href="/sf-attendance/face-punch" class="btn btn-sm rounded-pill px-3 py-1.5 fw-black text-white shadow-sm" style="font-size: 0.8rem; background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); border: 1px solid #38bdf8; box-shadow: 0 0 12px rgba(56, 189, 248, 0.4) !important;">
                                    <i class="fa-solid fa-camera me-1"></i> Punch OUT
                                </a>
                            @else
                                <a href="/sf-attendance/face-punch" class="btn btn-sm rounded-pill px-3 py-1.5 fw-black text-white shadow-sm" style="font-size: 0.8rem; background: linear-gradient(135deg, #059669 0%, #10b981 100%); border: 1px solid #34d399; box-shadow: 0 0 12px rgba(16, 185, 129, 0.4) !important;">
                                    <i class="fa-solid fa-camera me-1"></i> Punch IN
                                </a>
                            @endif
                        @endif
                    </div>
                </div>

                <!-- High-Visibility Prominent Time Display Strip -->
                <div class="d-flex align-items-center justify-content-between mt-2.5 pt-2 border-top border-secondary border-opacity-25 flex-wrap gap-2">
                    <div class="d-flex align-items-center gap-2.5 flex-wrap">
                        <!-- IN Time & Status -->
                        <div class="d-flex align-items-center gap-1.5">
                            <span class="text-uppercase fw-bold" style="font-size: 0.68rem; color: #cbd5e1; letter-spacing: 0.3px;">
                                <i class="fa-solid fa-sun text-warning me-0.5"></i> IN:
                            </span>
                            <span class="font-mono fw-black" style="font-size: 1.05rem; color: {{ $isPunchedIn ? '#34d399' : '#94a3b8' }}; font-weight: 900; letter-spacing: -0.5px;">
                                {{ $inTimeFormatted ?? '--:--' }}
                            </span>
                            @if($isPunchedIn)
                                <span class="badge px-1.5 py-0.5" style="font-size: 0.58rem; font-weight: 900; border-radius: 4px; background: {{ $inStatusLabel === 'LATE IN' ? 'rgba(239, 68, 68, 0.25)' : ($inStatusLabel === 'EARLY IN' ? 'rgba(56, 189, 248, 0.25)' : 'rgba(52, 211, 153, 0.25)') }}; color: {{ $inStatusLabel === 'LATE IN' ? '#f87171' : ($inStatusLabel === 'EARLY IN' ? '#38bdf8' : '#34d399') }}; border: 1px solid {{ $inStatusLabel === 'LATE IN' ? 'rgba(239, 68, 68, 0.5)' : ($inStatusLabel === 'EARLY IN' ? 'rgba(56, 189, 248, 0.5)' : 'rgba(52, 211, 153, 0.5)') }};">
                                    {{ $inStatusLabel }}
                                </span>
                            @endif
                        </div>

                        <!-- OUT Time & Status -->
                        <div class="d-flex align-items-center gap-1.5 ps-2 border-start border-secondary border-opacity-25">
                            <span class="text-uppercase fw-bold" style="font-size: 0.68rem; color: #cbd5e1; letter-spacing: 0.3px;">
                                <i class="fa-solid fa-moon text-info me-0.5"></i> OUT:
                            </span>
                            <span class="font-mono fw-black" style="font-size: 1.05rem; color: {{ $isPunchedOut ? '#38bdf8' : '#94a3b8' }}; font-weight: 900; letter-spacing: -0.5px;">
                                {{ $outTimeFormatted ?? '--:--' }}
                            </span>
                            @if($isPunchedOut)
                                <span class="badge px-1.5 py-0.5" style="font-size: 0.58rem; font-weight: 900; border-radius: 4px; background: {{ $outStatusLabel === 'EARLY OUT' ? 'rgba(245, 158, 11, 0.25)' : ($outStatusLabel === 'LATE OUT' ? 'rgba(168, 85, 247, 0.25)' : 'rgba(52, 211, 153, 0.25)') }}; color: {{ $outStatusLabel === 'EARLY OUT' ? '#fbbf24' : ($outStatusLabel === 'LATE OUT' ? '#c084fc' : '#34d399') }}; border: 1px solid {{ $outStatusLabel === 'EARLY OUT' ? 'rgba(245, 158, 11, 0.5)' : ($outStatusLabel === 'LATE OUT' ? 'rgba(168, 85, 247, 0.5)' : 'rgba(52, 211, 153, 0.5)') }};">
                                    {{ $outStatusLabel }}
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Time in Campus Badge -->
                    <div style="font-size: 0.74rem;">
                        @if($campusHours)
                            <span class="fw-black px-2 py-0.5 rounded-pill" style="background: rgba(16, 185, 129, 0.15); color: #34d399; border: 1px solid rgba(52, 211, 153, 0.3); font-size: 0.72rem; font-weight: 800;">
                                <i class="fa-solid fa-stopwatch text-warning me-1"></i>{{ $campusHours }}
                            </span>
                        @else
                            <span class="fw-semibold text-secondary" style="color: #94a3b8;"><i class="fa-solid fa-location-dot text-info me-1"></i>Geofence Lock</span>
                        @endif
                    </div>
                </div>
            </div>
            @endif

                @php
                    $r21WorkshopSubjects = collect($assignments)->filter(function($a) {
                        $sName = strtolower($a->subject_name ?? '');
                        $sCode = (string)($a->subject_code ?? '');
                        $cls   = (string)($a->classroom_id ?? '');
                        $isR21 = (strpos($cls, '2025_2028') !== false || strpos($cls, '2024_2027') !== false || strpos($cls, '2023_2026') !== false);
                        $isMachineShop = strpos($sName, 'machine shop') !== false || strpos($sName, 'shop practice') !== false || $sCode === '5027';
                        return $isR21 && !$isMachineShop && (
                            strpos($sName, 'workshop') !== false ||
                            in_array($sCode, ['3027', '3038'])
                        );
                    })->unique('id')->values();
                @endphp

                <!-- Timetable Day Order Selection Card -->
                <div class="app-card border-start border-2 border-cyan" style="border: 1px solid rgba(56, 189, 248, 0.3);">
                    <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
                        <h6 class="fw-bold text-white mb-0" style="font-size: 0.95rem;">
                            <i class="fa-solid fa-calendar-day me-1 text-cyan"></i> Timetable
                        </h6>
                        <button type="button" id="selectedDayBadge" onclick="toggleDayPicker()" class="btn text-dark fw-black px-3 py-1.5 shadow-sm d-inline-flex align-items-center gap-1.5 cursor-pointer" style="background: linear-gradient(135deg, #38bdf8 0%, #818cf8 100%); font-size: 1.05rem; font-weight: 900; border-radius: 10px; letter-spacing: 0.5px; box-shadow: 0 0 14px rgba(56, 189, 248, 0.4); border: none;" title="Tap to change Day Order">
                            <i class="fa-solid fa-calendar-day fs-6"></i> <span>{{ $defaultDayOrder }}</span> <i class="fa-solid fa-chevron-down ms-1" style="font-size: 0.75rem;"></i>
                        </button>
                    </div>

                    <!-- Notice: Odd Semester Exams Active (S1 from 26 Nov, S3 & S5 Practicals; S4 & S6 Dec 2026) -->
                    <div class="d-flex align-items-center justify-content-between gap-2 p-2 rounded-2 mb-2.5" style="background: rgba(15, 23, 42, 0.75); border: 1px solid rgba(56, 189, 248, 0.25);">
                        <div class="d-flex align-items-center gap-2">
                            <i class="fa-solid fa-circle-info text-cyan flex-shrink-0" style="font-size: 0.82rem;"></i>
                            <span class="text-slate-300" style="font-size: 0.72rem; line-height: 1.35;">
                                <strong>Rev 2026 (S1)</strong> exams started 26 Nov; <strong>S3 &amp; S5</strong> practical exams ongoing. <strong>S4 &amp; S6</strong> start Dec 2026.
                            </span>
                        </div>
                        <span class="badge text-cyan font-mono" style="font-size: 0.65rem; background: rgba(56, 189, 248, 0.1); border: 1px solid rgba(56, 189, 248, 0.25); white-space: nowrap;">
                            S1 Exams: 26 Nov
                        </span>
                    </div>

                    <!-- Hidden Collapsible Day Selection Panel -->
                    <div id="dayOrderPickerPanel" class="d-none mt-1 mb-3 p-2.5 rounded-3 bg-slate-900 border border-slate-800" style="background-color: #0f172a !important; border: 1px solid rgba(56, 189, 248, 0.25) !important;">
                        <div class="text-slate-300 mb-2" style="font-size: 0.74rem; color: #cbd5e1 !important;">
                            <i class="fa-solid fa-circle-info text-cyan me-1"></i> If a holiday occurred, tap an active <strong>Day Order (1-5)</strong> below to update the schedule globally:
                        </div>
                        <!-- Day Selection Pills (Day 1 to Day 5) -->
                        <div class="d-flex gap-1 overflow-x-auto pb-1">
                            @foreach(['Day 1' => 'Mon', 'Day 2' => 'Tue', 'Day 3' => 'Wed', 'Day 4' => 'Thu', 'Day 5' => 'Fri'] as $dKey => $dShort)
                            <button onclick="selectDayOrder('{{ $dKey }}')" 
                                    data-day="{{ $dKey }}" 
                                    class="btn btn-sm {{ $dKey === $defaultDayOrder ? 'btn-cyan fw-bold text-dark' : 'btn-outline-secondary' }} px-2.5 py-1.5 rounded-pill day-order-btn flex-fill" style="font-size: 0.8rem; font-weight: 700; whitespace: nowrap;">
                                {{ $dKey }} <small class="opacity-75">({{ $dShort }})</small>
                            </button>
                            @endforeach
                        </div>
                    </div>

                    <!-- Campus Event Broadcast Banner (Timetable Suppression) -->
                    <div id="staffCampusEventBanner" class="{{ $campusEventToday ? '' : 'd-none' }} mb-4 p-4 rounded-4 shadow-xl position-relative overflow-hidden" style="background: linear-gradient(145deg, #0f172a 0%, #1e293b 100%); border: 1.5px solid rgba(225, 29, 72, 0.4) !important; border-left: 5px solid #f43f5e !important;">
                        
                        <!-- Top Badges Header -->
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3 pb-2 border-bottom border-slate-700 border-opacity-40">
                            <span class="badge px-3 py-1.5 rounded-pill d-inline-flex align-items-center gap-1.5 shadow-sm" style="background: rgba(16, 185, 129, 0.15); border: 1px solid rgba(16, 185, 129, 0.4); color: #34d399; font-size: 0.72rem; font-weight: 800; letter-spacing: 0.5px;">
                                <i class="fa-solid fa-bullhorn text-emerald-400"></i> CAMPUS ANNOUNCEMENT
                            </span>
                            <span id="staffCampusSuspensionBadge" class="badge px-3 py-1.5 rounded-pill shadow-sm" style="background: rgba(225, 29, 72, 0.2); border: 1px solid rgba(225, 29, 72, 0.5); color: #fda4af; font-size: 0.72rem; font-weight: 800; letter-spacing: 0.4px;">
                                <i class="fa-solid fa-ban me-1 text-rose-400"></i> CLASSES SUSPENDED
                            </span>
                        </div>

                        <!-- Event Title -->
                        <h4 id="staffCampusEventTitle" class="fw-black text-white mb-2" style="font-size: 1.18rem; line-height: 1.4; letter-spacing: -0.2px;">
                            {{ $campusEventToday->title ?? '' }}
                        </h4>

                        <!-- Metadata Badges Row -->
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-3 text-slate-300" style="font-size: 0.78rem;">
                            <span id="staffCampusEventDate" class="px-2.5 py-1 rounded-3 font-semibold" style="background: rgba(245, 158, 11, 0.12); border: 1px solid rgba(245, 158, 11, 0.3); color: #fde047;">
                                <i class="fa-solid fa-calendar-days me-1 text-amber-400"></i><span class="date-text">{{ $campusEventToday ? ($campusEventToday->date_range_text ?? ($campusEventToday->event_date ? $campusEventToday->event_date->format('d M Y') : '')) : '' }}</span>
                            </span>
                            <span id="staffCampusEventCategory" class="px-2.5 py-1 rounded-3 font-medium" style="background: rgba(59, 130, 246, 0.12); border: 1px solid rgba(59, 130, 246, 0.3); color: #93c5fd;">
                                <i class="fa-solid fa-tag me-1 text-blue-400"></i>{{ $campusEventToday->event_category ?? 'Academic' }}
                            </span>
                            <span id="staffCampusEventVenue" class="{{ ($campusEventToday->venue ?? null) ? '' : 'd-none' }} px-2.5 py-1 rounded-3 font-medium" style="background: rgba(6, 182, 212, 0.12); border: 1px solid rgba(6, 182, 212, 0.3); color: #67e8f9;">
                                <i class="fa-solid fa-location-dot me-1 text-cyan-400"></i><span class="venue-text">{{ $campusEventToday->venue ?? '' }}</span>
                            </span>
                        </div>

                        <!-- Suspension Notice & Reopening Box -->
                        <div id="staffCampusEventNoticeBox" class="p-3.5 px-4 rounded-3 mb-3 border border-rose-500 border-opacity-30 position-relative" style="background: linear-gradient(135deg, rgba(225, 29, 72, 0.14) 0%, rgba(159, 18, 57, 0.08) 100%); box-shadow: 0 4px 15px rgba(225, 29, 72, 0.08);">
                            <div class="d-flex align-items-center gap-3">
                                <div class="p-2 rounded-circle flex-shrink-0 ms-1 me-2 d-flex align-items-center justify-content-center" style="background: rgba(244, 63, 94, 0.2); border: 1px solid rgba(244, 63, 94, 0.4); width: 38px; height: 38px;">
                                    <i class="fa-solid fa-triangle-exclamation text-rose-400 fs-5"></i>
                                </div>
                                <div class="flex-grow-1" style="font-size: 0.88rem; line-height: 1.55;">
                                    <strong id="staffCampusNoticeText" class="text-white d-block mb-2 font-bold" style="font-size: 0.9rem;">
                                        {{ $campusEventToday ? ($campusEventToday->notice_text ?? 'Regular classes suspended due to '.$campusEventToday->title.'.') : '' }}
                                    </strong>
                                    
                                    <!-- Highlighted Reopening Callout -->
                                    <div id="staffCampusReopenText" class="mt-2.5">
                                        @if($campusEventToday && $campusEventToday->formatted_reopen_date)
                                            <div class="p-2.5 px-3 rounded-3 d-flex align-items-center shadow-md w-100" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); border: 1px solid #34d399;">
                                                <div class="p-2 rounded-circle flex-shrink-0 d-flex align-items-center justify-content-center me-3" style="background: rgba(15, 23, 42, 0.18); width: 38px; height: 38px;">
                                                    <i class="fa-solid fa-calendar-check text-slate-950 fs-5"></i>
                                                </div>
                                                <div>
                                                    <div class="text-slate-950 fw-extrabold uppercase" style="font-size: 0.68rem; letter-spacing: 0.8px; opacity: 0.92; line-height: 1.2;">
                                                        COLLEGE REOPENS ON
                                                    </div>
                                                    <div class="text-slate-950 font-black" style="font-size: 1.02rem; font-weight: 900 !important; white-space: nowrap; line-height: 1.25;">
                                                        {{ $campusEventToday->formatted_reopen_date }}
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <p id="staffCampusEventDescription" class="text-slate-300 mb-3" style="font-size: 0.82rem; line-height: 1.5; color: #cbd5e1 !important;">
                            {{ $campusEventToday->description ?? '' }}
                        </p>

                        <div id="staffCampusEventAttachment" class="mb-3">
                            @if($campusEventToday && $campusEventToday->attachment_path)
                                @if($campusEventToday->attachment_type === 'image' || in_array(pathinfo($campusEventToday->attachment_path, PATHINFO_EXTENSION), ['jpg','jpeg','png','webp']))
                                <div class="rounded-3 overflow-hidden border border-secondary border-opacity-25 bg-black text-center">
                                    <img src="/storage/{{ $campusEventToday->attachment_path }}" alt="Event Poster" class="img-fluid w-100 rounded-3 cursor-pointer" style="max-height: 260px; object-fit: contain;" onclick="window.open('/storage/{{ $campusEventToday->attachment_path }}', '_blank')">
                                    <div class="p-1 bg-dark text-slate-300 text-center" style="font-size: 0.68rem;"><i class="fa-solid fa-magnifying-glass-plus me-1"></i> Tap poster to enlarge</div>
                                </div>
                                @elseif($campusEventToday->attachment_type === 'pdf' || pathinfo($campusEventToday->attachment_path, PATHINFO_EXTENSION) === 'pdf')
                                <div class="p-2 bg-slate-900 rounded-3 border border-secondary border-opacity-30 d-flex align-items-center justify-content-between">
                                    <div class="d-flex align-items-center gap-2">
                                        <i class="fa-solid fa-file-pdf text-danger fs-4"></i>
                                        <div>
                                            <strong class="text-white d-block" style="font-size: 0.78rem;">Official Event Document (PDF)</strong>
                                            <small class="text-secondary" style="font-size: 0.68rem;">Tap to open attachment</small>
                                        </div>
                                    </div>
                                    <a href="/storage/{{ $campusEventToday->attachment_path }}" target="_blank" class="btn btn-sm btn-outline-info rounded-pill px-3 py-1 fw-bold" style="font-size: 0.72rem;">
                                        <i class="fa-solid fa-download me-1"></i> Open PDF
                                    </a>
                                </div>
                                @endif
                            @endif
                        </div>

                        <div class="pt-2 border-top border-secondary border-opacity-25 d-flex justify-content-between align-items-center">
                            <small class="text-secondary" style="font-size: 0.7rem;">
                                <i class="fa-solid fa-circle-info text-info me-1"></i> Standard timetable hidden due to active campus event.
                            </small>
                            <button type="button" onclick="toggleStaffTimetableOverride()" class="btn btn-sm btn-outline-secondary rounded-pill px-2.5 py-1 text-slate-300 font-bold" style="font-size: 0.7rem;">
                                <i class="fa-solid fa-eye me-1"></i> Toggle Timetable
                            </button>
                        </div>
                    </div>

                    <!-- Dynamic Timetable Slots Container -->
                    <div id="timetableScheduleContainer" class="{{ $campusEventToday ? 'd-none' : '' }}">
                        <!-- Populated dynamically via JS -->
                    </div>
                </div>
            </div>

            <!-- TAB 2: TO-DO WORKS -->
            <div id="tab-todo" class="tab-pane d-none fade-in">
                @if($r21WorkshopSubjects->isNotEmpty())
                <!-- Rev 2021 Workshop Evaluation Card (Clean, Simple, Not in Amber) -->
                <div class="app-card mb-3 p-3 rounded-3" style="background: rgba(15, 23, 42, 0.92); border: 1px solid rgba(56, 189, 248, 0.35); box-shadow: 0 4px 14px rgba(56, 189, 248, 0.1);">
                    <div class="d-flex align-items-center justify-content-between mb-2.5">
                        <div class="d-flex align-items-center gap-2">
                            <span class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 32px; height: 32px; background: rgba(56, 189, 248, 0.15); color: #38bdf8; border: 1px solid rgba(56, 189, 248, 0.3);">
                                <i class="fa-solid fa-screwdriver-wrench text-xs"></i>
                            </span>
                            <div>
                                <h6 class="fw-bold text-white mb-0" style="font-size: 0.92rem;">Workshop Continuous Evaluation</h6>
                                <span class="text-secondary" style="font-size: 0.68rem;">Revision 2021 &bull; 75M Continuous CIA</span>
                            </div>
                        </div>
                        <span class="badge rounded-pill" style="background: rgba(16, 185, 129, 0.15); color: #34d399; border: 1px solid rgba(52, 211, 153, 0.3); font-size: 0.68rem; font-weight: 700;">
                            {{ $r21WorkshopSubjects->count() }} {{ Str::plural('Class', $r21WorkshopSubjects->count()) }}
                        </span>
                    </div>

                    <!-- Workshop Subject Cards (Simple, Readable, Compact) -->
                    <div class="d-flex flex-column gap-2">
                        @foreach($r21WorkshopSubjects as $wsSub)
                        @php
                            $sem = $wsSub->semester ?? (strpos($wsSub->classroom_id, '2024') !== false ? 5 : 3);
                        @endphp
                        <div class="p-2.5 rounded-3" style="background: rgba(2, 6, 23, 0.7); border: 1px solid rgba(56, 189, 248, 0.2);">
                            <div class="d-flex align-items-center justify-content-between gap-2">
                                <div class="min-w-0 flex-fill">
                                    <div class="d-flex align-items-center gap-1.5 mb-1 flex-wrap">
                                        <span class="badge font-mono font-bold" style="background: rgba(56, 189, 248, 0.15); color: #38bdf8; border: 1px solid rgba(56, 189, 248, 0.3); font-size: 0.7rem;">
                                            {{ $wsSub->subject_code }}
                                        </span>
                                        <span class="badge rounded-pill font-bold" style="background: rgba(168, 85, 247, 0.15); color: #c084fc; border: 1px solid rgba(192, 132, 252, 0.3); font-size: 0.66rem;">
                                            Sem {{ $sem }}
                                        </span>
                                        <span class="badge rounded-pill font-mono" style="background: rgba(16, 185, 129, 0.15); color: #34d399; border: 1px solid rgba(52, 211, 153, 0.3); font-size: 0.66rem;">
                                            {{ $wsSub->classroom_id }}
                                        </span>
                                    </div>
                                    <div class="fw-bold text-white text-truncate" style="font-size: 0.85rem;" title="{{ $wsSub->subject_name }}">
                                        {{ $wsSub->subject_name }}
                                    </div>
                                </div>
                                <button type="button" onclick="openMobileWorkshop('{{ $wsSub->id }}')" class="btn btn-sm rounded-pill fw-bold px-3 py-1.5 shadow-sm d-inline-flex align-items-center gap-1.5 text-white flex-shrink-0" style="background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); border: none; font-size: 0.76rem;">
                                    <span>Evaluate</span> <i class="fa-solid fa-arrow-right text-[10px]"></i>
                                </button>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <div class="app-card">
                    <h6 class="fw-bold text-warning mb-3" style="font-size: 0.95rem;">
                        <i class="fa-solid fa-list-check me-1"></i> Staff Works & Tasks To-Do
                    </h6>

                    <div class="space-y-2">
                        @forelse($todos as $item)
                        <div class="p-3 rounded-3 bg-dark border border-secondary border-opacity-25 mb-2">
                            <div class="d-flex align-items-start gap-3">
                                <i class="{{ $item->icon }} mt-1" style="font-size: 1.25rem;"></i>
                                <div class="flex-fill">
                                    <div class="d-flex align-items-center justify-content-between mb-1 gap-2 flex-wrap">
                                        <strong class="text-white" style="font-size: 0.88rem;">{{ $item->title }}</strong>
                                        <span class="badge {{ $item->badge_class }} badge-app">{{ $item->badge }}</span>
                                    </div>
                                    <small class="text-secondary d-block" style="font-size: 0.76rem;">{{ $item->subtitle }}</small>
                                </div>
                            </div>
                            @if($item->type === 'workshop_eval')
                            <div class="mt-2 pt-2 border-top border-secondary border-opacity-25 d-flex justify-content-end">
                                <button type="button" onclick="openMobileWorkshop('{{ $item->subject_id }}')" class="btn btn-sm rounded-pill fw-bold px-3 py-1 shadow-sm d-inline-flex align-items-center gap-1.5 text-white" style="background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); border: none; font-size: 0.74rem;">
                                    <i class="fa-solid fa-arrow-right"></i> Open Evaluation (75M)
                                </button>
                            </div>
                            @elseif($item->type === 'attendance')
                            <div class="mt-2 pt-2 border-top border-secondary border-opacity-25 d-flex justify-content-end">
                                <button type="button" onclick="switchStaffTab(event, 'tab-classes')" class="btn btn-sm btn-cyan px-3 py-1 rounded-pill fw-bold text-dark" style="font-size: 0.72rem;">
                                    <i class="fa-solid fa-clipboard-user me-1"></i> Take Attendance
                                </button>
                            </div>
                            @elseif($item->type === 'leave')
                            <div class="mt-2 pt-2 border-top border-secondary border-opacity-25 d-flex justify-content-end">
                                <button type="button" onclick="switchStaffTab(event, 'tab-mentoring')" class="btn btn-sm btn-outline-warning px-3 py-1 rounded-pill fw-bold" style="font-size: 0.72rem;">
                                    <i class="fa-solid fa-clock-rotate-left me-1"></i> Review Leaves
                                </button>
                            </div>
                            @elseif($item->type === 'remedial')
                            <div class="mt-2 pt-2 border-top border-secondary border-opacity-25 d-flex justify-content-end">
                                <button type="button" onclick="switchStaffTab(event, 'tab-remedial')" class="btn btn-sm px-3 py-1 rounded-pill fw-bold text-white" style="font-size: 0.72rem; background: linear-gradient(135deg, #f97316 0%, #ea580c 100%); border: none;">
                                    <i class="fa-solid fa-kit-medical me-1"></i> Remedial Classes
                                </button>
                            </div>
                            @elseif(!empty($item->link) && $item->link !== '#')
                            <div class="mt-2 pt-2 border-top border-secondary border-opacity-25 d-flex justify-content-end">
                                <a href="{{ $item->link }}" class="btn btn-sm btn-outline-info px-3 py-1 rounded-pill fw-bold" style="font-size: 0.72rem;">
                                    <i class="fa-solid fa-arrow-right-long me-1"></i> Open Task / Portal
                                </a>
                            </div>
                            @endif
                        </div>
                        @empty
                        <div class="text-center text-secondary py-3" style="font-size: 0.8rem;">
                            <i class="fa-solid fa-circle-check d-block mb-1 text-success" style="font-size: 1.2rem;"></i>
                            All staff tasks & works are completed!
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- TAB 3: REMEDIAL / CONTINUOUS ASSESSMENT -->
            <div id="tab-remedial" class="tab-pane d-none fade-in">
                @if($isPhysicalInstructor)
                <div class="app-card border-start border-2" style="border-left-color: #06b6d4 !important;">
                    <div class="d-flex align-items-center justify-content-between mb-2.5">
                        <div>
                            <h6 class="fw-bold mb-0 text-white" style="font-size: 0.95rem;">
                                <i class="fa-solid fa-person-running text-cyan me-1"></i> Continuous Assessment (Rev 2026)
                            </h6>
                            <small class="text-secondary" style="font-size: 0.72rem;">50M Assessment &rarr; 30M Continuous CIE with Auto-Save</small>
                        </div>
                        <span class="badge" style="background: rgba(6, 182, 212, 0.15); color: #38bdf8; border: 1px solid rgba(6, 182, 212, 0.35); font-size: 0.68rem; font-weight: 800;">
                            Assessment
                        </span>
                    </div>

                    <div class="mb-3 p-2.5 rounded-3" style="background: rgba(15, 23, 42, 0.85); border: 1px solid rgba(56, 189, 248, 0.25);">
                        <label class="d-block text-secondary uppercase fw-bold mb-2" style="font-size: 0.68rem; letter-spacing: 0.5px;">Quick Switch Branch Assessment:</label>
                        <div class="d-flex flex-wrap gap-1.5">
                            @foreach($assignments as $asg)
                            <a href="/r26/classroom/health-physical/{{ $asg->id }}" class="btn btn-sm rounded-pill fw-bold text-white px-3 py-1.5" style="font-size: 0.76rem; background: linear-gradient(135deg, #0891b2, #3b82f6); border: none; text-decoration: none; box-shadow: 0 2px 6px rgba(6, 182, 212, 0.3);">
                                {{ explode('_', $asg->classroom_id ?? '')[0] }}
                            </a>
                            @endforeach
                        </div>
                    </div>

                    <div class="space-y-2">
                        @foreach($assignments as $asg)
                        <div class="p-3 rounded-3 bg-dark border border-secondary border-opacity-25 mb-2.5" style="box-shadow: 0 2px 8px rgba(0,0,0,0.25);">
                            <div class="d-flex align-items-center justify-content-between mb-1.5">
                                <div>
                                    <strong class="text-white d-block" style="font-size: 0.88rem;">{{ $asg->classroom_id }}</strong>
                                    <span class="badge" style="background: rgba(56, 189, 248, 0.15); color: #38bdf8; font-size: 0.68rem; font-family: monospace;">{{ $asg->subject_code ?: '1009' }}</span>
                                    <small class="text-secondary ms-1" style="font-size: 0.75rem;">Health & Physical Education</small>
                                </div>
                                <span class="badge" style="background: rgba(56, 189, 248, 0.15); color: #38bdf8; border: 1px solid rgba(56, 189, 248, 0.3);">50M &rarr; 30M</span>
                            </div>
                            <div class="mt-2 pt-2 border-top border-secondary border-opacity-25 d-flex gap-2 flex-wrap justify-content-end">
                                <a href="/r26/classroom/health-physical/{{ $asg->id }}/print/splitup" target="_blank" class="btn btn-sm btn-outline-secondary px-2.5 py-1 rounded-pill fw-bold text-slate-300" style="font-size: 0.72rem;">
                                    <i class="fa-solid fa-list-check me-1 text-cyan"></i> Split-Up (50M)
                                </a>
                                <a href="/r26/classroom/health-physical/{{ $asg->id }}/print/cia" target="_blank" class="btn btn-sm btn-outline-secondary px-2.5 py-1 rounded-pill fw-bold text-slate-300" style="font-size: 0.72rem;">
                                    <i class="fa-solid fa-file-invoice me-1 text-cyan"></i> CIA (60M)
                                </a>
                                <a href="/r26/classroom/health-physical/{{ $asg->id }}" class="btn btn-sm px-3 py-1 rounded-pill fw-bold text-white" style="font-size: 0.75rem; background: linear-gradient(135deg, #0891b2 0%, #3b82f6 100%); border: none; box-shadow: 0 0 10px rgba(6, 182, 212, 0.35);">
                                    <i class="fa-solid fa-sliders me-1"></i> Assessment Sliders
                                </a>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @else
                <div class="app-card border-start border-2" style="border-left-color: #f97316 !important;">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h6 class="fw-bold mb-0" style="color: #fb923c; font-size: 0.95rem;">
                            <i class="fa-solid fa-kit-medical me-1"></i> Remedial Classes & Support
                        </h6>
                        <a href="/remedial-sessions" class="btn btn-sm px-2.5 py-1 rounded-pill fw-semibold" style="font-size: 0.72rem; color: #fb923c; border: 1px solid rgba(249, 115, 22, 0.4); background: rgba(249, 115, 22, 0.1);">
                            <i class="fa-solid fa-arrow-right-long me-1"></i> Open Portal
                        </a>
                    </div>

                    <div class="space-y-2">
                        @forelse($remedialRooms as $room)
                        <div class="p-3 rounded-3 bg-dark border border-secondary border-opacity-25 mb-2">
                            <div class="d-flex align-items-center justify-content-between mb-1">
                                <div>
                                    <strong class="text-white d-block" style="font-size: 0.88rem;">Room: {{ $room->room_code ?? $room->subject_code ?? $room->room_id ?? 'Remedial' }}</strong>
                                    <small class="text-secondary" style="font-size: 0.75rem;"><strong class="text-cyan">{{ $room->classroom_id ?? 'Academic' }}</strong>@if(!empty($room->subject_name)) &bull; {{ $room->subject_name }}@endif</small>
                                </div>
                                <span class="badge badge-app" style="background-color: rgba(249, 115, 22, 0.18); color: #fb923c; border: 1px solid rgba(249, 115, 22, 0.35);">{{ $room->status ?? 'Active' }}</span>
                            </div>
                            <div class="mt-2 pt-2 border-top border-secondary border-opacity-25 d-flex justify-content-end gap-2">
                                <a href="/remedial-sessions" class="btn btn-sm px-3 py-1 rounded-pill fw-bold text-white" style="font-size: 0.75rem; background: linear-gradient(135deg, #f97316 0%, #ea580c 100%); border: none; box-shadow: 0 0 12px rgba(249, 115, 22, 0.3);">
                                    <i class="fa-solid fa-pen-to-square me-1"></i> Log Session & Attendance
                                </a>
                            </div>
                        </div>
                        @empty
                        <div class="text-center text-secondary py-3" style="font-size: 0.8rem;">
                            No active remedial class rooms currently assigned.
                        </div>
                        @endforelse
                    </div>
                </div>
                @endif
            </div>

            <!-- TAB 4: MENTORING & LEAVE APPROVALS (IF MENTOR) -->
            @if($isMentor)
            <div id="tab-mentoring" class="tab-pane d-none fade-in">

                <!-- Pending Student Leave Approvals -->
                <div class="app-card">
                    <h6 class="fw-bold text-warning mb-3" style="font-size: 0.95rem;">
                        <i class="fa-solid fa-clock-rotate-left me-1"></i> Student Leave Requests (Pending)
                    </h6>
                    <div id="mobilePendingLeavesList" class="space-y-2">
                        @forelse($pendingLeaves as $leave)
                        <div class="p-3 rounded-3 bg-dark border border-secondary border-opacity-25 mb-2">
                            <div class="d-flex align-items-center justify-content-between mb-1">
                                <div>
                                    <strong class="text-white d-block" style="font-size: 0.88rem;">{{ $leave->student_name }}</strong>
                                    <small class="text-cyan font-mono" style="font-size: 0.75rem;">{{ $leave->reg_no }}</small>
                                </div>
                                <span class="badge bg-warning text-dark badge-app">Pending</span>
                            </div>
                            <div class="text-secondary my-1" style="font-size: 0.76rem;">
                                <div><i class="fa-solid fa-calendar me-1 text-warning"></i> Date: <strong class="text-white">{{ \Carbon\Carbon::parse($leave->leave_date)->format('d M Y') }}</strong></div>
                                <div><i class="fa-solid fa-circle-info me-1 text-warning"></i> Reason: <span class="text-white">{{ $leave->reason }}</span></div>
                            </div>
                            <div class="d-flex gap-2 mt-2 pt-2 border-top border-secondary border-opacity-25">
                                <button onclick="processMobileLeave('{{ $leave->id }}', 'Approved')" class="btn btn-sm btn-success flex-fill fw-bold" style="font-size: 0.75rem;">
                                    <i class="fa-solid fa-check me-1"></i> Approve
                                </button>
                                <button onclick="processMobileLeave('{{ $leave->id }}', 'Rejected')" class="btn btn-sm btn-outline-danger flex-fill fw-bold" style="font-size: 0.75rem;">
                                    <i class="fa-solid fa-xmark me-1"></i> Reject
                                </button>
                            </div>
                        </div>
                        @empty
                        <div class="text-center text-secondary py-3" style="font-size: 0.8rem;">
                            No pending student leave requests requiring review.
                        </div>
                        @endforelse
                    </div>
                </div>

                <!-- Assigned Mentoring Tutorship -->
                <div class="app-card">
                    <h6 class="fw-bold text-cyan mb-3" style="font-size: 0.95rem;">
                        <i class="fa-solid fa-user-graduate me-1"></i> Assigned Tutorship & Mentoring Batches
                    </h6>
                    @forelse($classrooms as $cls)
                    <div class="p-3 rounded-3 bg-dark border border-secondary border-opacity-25 mb-2">
                        <div class="d-flex align-items-center justify-content-between mb-1">
                            <div>
                                <strong class="text-white d-block" style="font-size: 0.88rem;">{{ $cls->classroom_id }}</strong>
                                <small class="text-secondary" style="font-size: 0.75rem;">Branch: {{ $cls->branch }} | Sem {{ $cls->current_semester }}</small>
                            </div>
                            <span class="badge bg-cyan bg-opacity-20 text-cyan badge-app">Tutor</span>
                        </div>
                        <div class="mt-2 pt-2 border-top border-secondary border-opacity-25 d-flex justify-content-end gap-2">
                            <a href="/hod/batches/{{ $cls->classroom_id }}/credentials/print" target="_blank" class="btn btn-sm btn-outline-warning px-3 py-1 rounded-pill fw-bold" style="font-size: 0.75rem;">
                                <i class="fa-solid fa-print me-1"></i> Print Credentials
                            </a>
                            <a href="/tutor/mentoring-diary/{{ $cls->classroom_id }}" class="btn btn-sm btn-cyan px-3 py-1 rounded-pill fw-bold text-dark" style="font-size: 0.75rem;">
                                <i class="fa-solid fa-book-open me-1"></i> Mentoring Diary
                            </a>
                        </div>
                    </div>
                    @empty
                    <div class="text-center text-secondary py-3" style="font-size: 0.8rem;">
                        No mentoring classrooms currently assigned.
                    </div>
                    @endforelse
                </div>

            </div>
            @endif

            <!-- TAB 6: STAFF LEAVE GOVERNANCE PORTAL & LEAVE LEDGER -->
            <div id="tab-leave" class="tab-pane d-none fade-in">
                
                <!-- Portal Header Card -->
                <div class="app-card border-start border-2 border-info mb-3">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                        <div>
                            <h6 class="fw-bold text-white mb-0">Staff Leave &amp; Attendance Portal</h6>
                            <small class="text-secondary" style="font-size: 0.72rem;">2-Tier Direct Approval (HOD &rarr; SF Coordinator &bull; Principal Bypassed)</small>
                        </div>
                        <div class="d-flex align-items-center gap-1.5 flex-wrap">
                            <button type="button" onclick="openMobileMonthlyPunchModal()" class="btn btn-sm btn-outline-info rounded-pill px-2.5 py-1 fw-bold text-cyan" style="font-size: 0.74rem;">
                                <i class="fa-solid fa-calendar-days me-1"></i> Punch Log
                            </button>
                            <button type="button" onclick="openStaffLeaveModal()" class="btn btn-sm btn-info fw-bold text-dark rounded-pill px-3 py-1 shadow-sm" style="background: linear-gradient(135deg, #38bdf8 0%, #818cf8 100%); border: none; font-size: 0.76rem;">
                                <i class="fa-solid fa-paper-plane me-1"></i> Apply Leave
                            </button>
                        </div>
                    </div>
                </div>

                <!-- PERSONALIZED STAFF LEAVE LEDGER CARD -->
                <div class="app-card mb-3 p-3 rounded-3" style="background: rgba(15, 23, 42, 0.95); border: 1px solid rgba(56, 189, 248, 0.3); box-shadow: 0 4px 14px rgba(0,0,0,0.4);">
                    <div class="d-flex align-items-center justify-content-between mb-2 pb-2 border-bottom border-secondary border-opacity-25 flex-wrap gap-1">
                        <div class="d-flex align-items-center gap-2">
                            <span class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 28px; height: 28px; background: rgba(56, 189, 248, 0.15); color: #38bdf8; border: 1px solid rgba(56, 189, 248, 0.3);">
                                <i class="fa-solid fa-scale-balanced text-xs"></i>
                            </span>
                            <div>
                                <h6 class="fw-bold text-white mb-0" style="font-size: 0.88rem;">My Leave Ledger</h6>
                                <span id="mLeaveLedgerCycle" class="text-secondary font-mono" style="font-size: 0.68rem;">FY {{ date('Y') }} - {{ date('Y') + 1 }}</span>
                            </div>
                        </div>
                        <span class="badge rounded-pill bg-info text-dark font-mono font-bold px-2 py-0.5" style="font-size: 0.65rem;">
                            2-Tier Direct Approval
                        </span>
                    </div>

                    <!-- 4 Balance Pills Grid -->
                    <div class="row g-2 mb-2.5">
                        <div class="col-6">
                            <div class="p-2 rounded-2 text-center" style="background: rgba(2, 6, 23, 0.7); border: 1px solid rgba(52, 211, 153, 0.3);">
                                <small class="text-secondary d-block" style="font-size: 0.66rem; font-weight: 700; letter-spacing: 0.3px;">CASUAL LEAVE (CL)</small>
                                <div class="d-flex align-items-baseline justify-content-center gap-1 my-0.5">
                                    <span id="mLedgerClBal" class="fw-black font-mono text-emerald-400 fs-5">—</span>
                                    <span class="text-secondary small">/ <span id="mLedgerClQuota">15</span></span>
                                </div>
                                <span id="mLedgerClTaken" class="badge bg-emerald-950 text-emerald-300 border border-emerald-800" style="font-size: 0.62rem;">Taken: —</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-2 rounded-2 text-center" style="background: rgba(2, 6, 23, 0.7); border: 1px solid rgba(56, 189, 248, 0.3);">
                                <small class="text-secondary d-block" style="font-size: 0.66rem; font-weight: 700; letter-spacing: 0.3px;">COMPENSATORY (CCL)</small>
                                <div class="d-flex align-items-baseline justify-content-center gap-1 my-0.5">
                                    <span id="mLedgerCclBal" class="fw-black font-mono text-cyan-400 fs-5">—</span>
                                    <span class="text-secondary small">Earned: <span id="mLedgerCclEarned">—</span></span>
                                </div>
                                <span id="mLedgerCclTaken" class="badge bg-sky-950 text-sky-300 border border-sky-800" style="font-size: 0.62rem;">Used: —</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-2 rounded-2 text-center" style="background: rgba(2, 6, 23, 0.7); border: 1px solid rgba(168, 85, 247, 0.25);">
                                <small class="text-secondary d-block" style="font-size: 0.66rem; font-weight: 700; letter-spacing: 0.3px;">DUTY LEAVE (DL)</small>
                                <div class="fw-black font-mono text-purple-300 my-0.5 fs-6" id="mLedgerDlTaken">0 Days</div>
                                <span class="badge bg-purple-950 text-purple-300 border border-purple-800" style="font-size: 0.62rem;">Official Duty</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-2 rounded-2 text-center" style="background: rgba(2, 6, 23, 0.7); border: 1px solid rgba(244, 63, 94, 0.25);">
                                <small class="text-secondary d-block" style="font-size: 0.66rem; font-weight: 700; letter-spacing: 0.3px;">LOSS OF PAY (LOP)</small>
                                <div class="fw-black font-mono text-rose-400 my-0.5 fs-6" id="mLedgerLopTaken">0 Days</div>
                                <span class="badge bg-rose-950 text-rose-300 border border-rose-800" style="font-size: 0.62rem;">Unpaid / LOP</span>
                            </div>
                        </div>
                    </div>

                    <!-- CL Progress Bar -->
                    <div class="pt-1">
                        <div class="d-flex justify-content-between text-secondary mb-1" style="font-size: 0.68rem;">
                            <span>Casual Leave Consumption</span>
                            <span id="mLedgerClPct">0% Used</span>
                        </div>
                        <div class="progress" style="height: 5px; background: rgba(255, 255, 255, 0.08);">
                            <div id="mLedgerProgressBar" class="progress-bar bg-info" role="progressbar" style="width: 0%;"></div>
                        </div>
                    </div>
                </div>

                <!-- PENDING APPROVALS BOX (FOR HOD / COORDINATOR) -->
                @if(in_array(session('userRole'), ['HOD', 'Academic_Coordinator', 'Academic Coordinator', 'Academic_Coordinator_SF', 'Gen_Dept_Coordinator_Self_Finance', 'Principal', 'Super_Admin', 'Admin']))
                <div class="app-card border-start border-2 border-warning mb-3">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <h6 class="fw-bold text-warning mb-0" style="font-size: 0.88rem;">
                            <i class="fa-solid fa-clock-rotate-left me-1"></i> Pending Staff Leave Approvals
                        </h6>
                        <span id="pendingApprovalsBadgeCount" class="badge bg-warning text-dark font-mono" style="font-size: 0.65rem;">0</span>
                    </div>
                    <div id="pendingApprovalsContainer" class="space-y-2">
                        <small class="text-secondary d-block">Loading pending approval queue...</small>
                    </div>
                    @if(in_array(session('userRole'), ['HOD', 'Academic_Coordinator', 'Academic Coordinator', 'Academic_Coordinator_SF', 'Gen_Dept_Coordinator_Self_Finance', 'Principal']))
                    <div class="mt-2 text-end">
                        <a href="/staff/leave/reports" class="btn btn-sm btn-outline-warning py-0.5 px-2" style="font-size: 0.72rem;">
                            <i class="fa-solid fa-table-list me-1"></i> View Master Leave Ledger
                        </a>
                    </div>
                    @endif
                </div>
                @endif

                <!-- MY LEAVE APPLICATION HISTORY & LEDGER ENTRIES -->
                <div class="app-card">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h6 class="fw-bold text-white mb-0" style="font-size: 0.88rem;">
                            <i class="fa-solid fa-list-check me-1 text-info"></i> My Leave Applications
                        </h6>
                        <button type="button" onclick="loadMyLeaveHistory()" class="btn btn-sm text-secondary p-0" style="font-size: 0.72rem;">
                            <i class="fa-solid fa-arrows-rotate me-1"></i> Refresh
                        </button>
                    </div>
                    <div id="myLeaveHistoryContainer" class="space-y-2">
                        <small class="text-secondary d-block">Loading your leave records...</small>
                    </div>
                </div>

            </div>

            <!-- TAB 5: PROFILE & SECURITY -->
            <div id="tab-profile" class="tab-pane d-none fade-in">
                
                <!-- Staff Profile Photo Card -->
                <div class="app-card mb-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center gap-3">
                            <div class="position-relative flex-shrink-0">
                                <div style="width: 54px; height: 54px; overflow: hidden; border-radius: 50%; border: 2px solid var(--accent-cyan);">
                                    @if(!empty($staff->photo_url))
                                        <img id="staffProfileTabPhoto" src="{{ $staff->photo_url }}" alt="{{ $staff->name }}" class="avatar-mobile" style="width: 100%; height: 100%; object-fit: cover; object-position: center 15%; transform: scale(1.08);">
                                    @else
                                        <div id="staffProfileTabPlaceholder" class="avatar-mobile flex items-center justify-center font-black text-white" style="width: 100%; height: 100%; font-size: 1.2rem; background: linear-gradient(135deg, #4f46e5, #7c3aed); display: flex; align-items: center; justify-content: center;">
                                            {{ strtoupper(substr($staff->name ?? 'S', 0, 2)) }}
                                        </div>
                                    @endif
                                </div>
                                <span class="position-absolute bottom-0 end-0 rounded-circle" style="width: 14px; height: 14px; background-color: #10b981; border: 2px solid #0f172a; box-shadow: 0 0 0 1px rgba(52, 211, 153, 0.4);" title="Online"></span>
                            </div>
                            <div>
                                <h6 class="fw-bold text-white mb-0" style="font-size: 0.92rem;">Profile Photo</h6>
                                <small class="text-secondary d-block" style="font-size: 0.74rem;">JPG, PNG, or WebP up to 10MB</small>
                            </div>
                        </div>
                        <label for="staffPhotoFileInput" class="btn btn-sm btn-cyan px-3 py-1.5 rounded-pill fw-bold text-dark cursor-pointer flex-shrink-0 ms-2" style="font-size: 0.76rem;">
                            <i class="fa-solid fa-camera me-1"></i> Change Photo
                        </label>
                    </div>

                    <!-- Photo Framing & Zoom Controls -->
                    <div class="mt-3 pt-2.5 border-top border-secondary border-opacity-25">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="text-white fw-bold" style="font-size: 0.78rem;">
                                <i class="fa-solid fa-magnifying-glass-plus text-info me-1"></i> Avatar Zoom & Framing
                            </span>
                            <div class="d-flex align-items-center gap-2">
                                <button type="button" class="btn btn-sm text-secondary p-0" onclick="resetStaffAvatarAdjustments()" style="font-size: 0.7rem;">
                                    Reset
                                </button>
                                <button type="button" id="mobileSaveFramingBtn" onclick="saveStaffAvatarFramingToServer()" class="btn btn-sm btn-outline-info py-0.5 px-2 rounded-pill fw-bold" style="font-size: 0.68rem;">
                                    <i class="fa-solid fa-cloud-arrow-up me-1"></i> Save Framing
                                </button>
                            </div>
                        </div>
                        <div class="row g-2 align-items-center">
                            <div class="col-6">
                                <div class="d-flex justify-content-between text-secondary" style="font-size: 0.7rem;">
                                    <span>Zoom:</span>
                                    <strong id="mobileZoomVal" class="text-cyan font-mono">1.08x</strong>
                                </div>
                                <input type="range" id="mobileZoomSlider" min="1.0" max="2.5" step="0.05" value="1.08" oninput="adjustStaffAvatarZoom(this.value)" onchange="saveStaffAvatarFramingToServer()" class="form-range custom-range" style="height: 4px;">
                            </div>
                            <div class="col-6">
                                <div class="d-flex justify-content-between text-secondary" style="font-size: 0.7rem;">
                                    <span>Vertical Focus:</span>
                                    <strong id="mobilePosVal" class="text-info font-mono">15%</strong>
                                </div>
                                <input type="range" id="mobilePosSlider" min="0" max="80" step="2" value="15" oninput="adjustStaffAvatarPos(this.value)" onchange="saveStaffAvatarFramingToServer()" class="form-range custom-range" style="height: 4px;">
                            </div>
                        </div>
                    </div>

                    <div id="staffPhotoUploadAlert" class="small mt-2 d-none font-bold"></div>
                </div>

                <div class="app-card">
                    <h6 class="fw-bold text-white mb-3" style="font-size: 0.95rem;">
                        <i class="fa-solid fa-id-card me-1 text-info"></i> Staff Profile Overview
                    </h6>
                    <div class="space-y-2 text-secondary" style="font-size: 0.82rem;">
                        <div class="py-1 border-bottom border-secondary border-opacity-25 d-flex justify-content-between">
                            <span>Full Name:</span> <strong class="text-white">{{ $staff->name ?? session('userName') }}</strong>
                        </div>
                        <div class="py-1 border-bottom border-secondary border-opacity-25 d-flex justify-content-between">
                            <span>Mobile ID:</span> <strong class="text-cyan font-mono">{{ $staff->mobile_no ?? session('userId') }}</strong>
                        </div>
                        <div class="py-1 border-bottom border-secondary border-opacity-25 d-flex justify-content-between">
                            <span>Role / Designation:</span> <strong class="text-white">{{ $staff->designation ?? session('userRole') }}</strong>
                        </div>
                        <div class="py-1 border-bottom border-secondary border-opacity-25 d-flex justify-content-between align-items-center">
                            <span>Department:</span> <strong class="text-white">{{ $staff->department ?? session('userBranch', 'Academic') }}</strong>
                        </div>
                        <div class="py-2.5 border-top border-secondary border-opacity-25">
                            <div class="d-flex justify-content-between align-items-center mb-1.5">
                                <span><i class="fa-solid fa-cake-candles text-warning me-1"></i> Date of Birth (DOB):</span>
                                <strong id="staffDobDisplay" class="text-amber-400 font-mono">{{ !empty($staff->dob) ? date('d M Y', strtotime($staff->dob)) : 'Not Set' }}</strong>
                            </div>
                            <div class="input-group input-group-sm mt-1">
                                <input type="date" id="staffDobInput" value="{{ $staff->dob ?? '' }}" class="form-control form-control-sm bg-slate-900 text-white border-slate-700">
                                <button onclick="saveSelfStaffDob()" class="btn btn-sm btn-outline-warning fw-bold px-2.5">
                                    <i class="fa-solid fa-floppy-disk me-1"></i> Save
                                </button>
                            </div>
                            <div id="staffDobAlert" class="small mt-1 d-none font-bold"></div>
                        </div>
                    </div>
                </div>

                <!-- Password Reset -->
                <div class="app-card">
                    <h6 class="fw-bold mb-3" style="color: #fbbf24; font-size: 0.95rem;">
                        <i class="fa-solid fa-key me-1"></i> Change Account Password
                    </h6>
                    <div id="staffPwdAlert" class="small mb-2 d-none font-bold"></div>
                    <div class="mb-3">
                        <label class="form-label">Current Password</label>
                        <input type="password" id="sOldPwd" class="form-control" placeholder="Enter current password">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">New Password</label>
                        <input type="password" id="sNewPwd" class="form-control" placeholder="Enter new password (min 6 chars)">
                    </div>
                    <button onclick="updateStaffPassword()" class="btn w-100 fw-bold" style="font-size: 0.84rem; background: linear-gradient(135deg, #fde047 0%, #fbbf24 100%); color: #0f172a; font-weight: 800; border: none; box-shadow: 0 4px 14px rgba(251, 191, 36, 0.35);">
                        <i class="fa-solid fa-shield-halved me-1"></i> Update Password
                    </button>
                </div>

                <!-- Biometric & Fingerprint Quick-Pass -->
                <div class="app-card mt-3">
                    <h6 class="fw-bold mb-2" style="color: #818cf8; font-size: 0.95rem;">
                        <i class="fa-solid fa-fingerprint me-1"></i> Biometric & Fingerprint Login
                    </h6>
                    <p class="text-secondary mb-3" style="font-size: 0.78rem; line-height: 1.4;">
                        Enable one-touch fingerprint scan for fast, secure mobile login without typing your password each time.
                    </p>
                    <div id="staffBioAlert" class="small mb-2 d-none font-bold"></div>
                    <button onclick="registerMobileBiometric()" class="btn w-100 fw-bold" style="font-size: 0.84rem; background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%); color: #ffffff; border: none; box-shadow: 0 4px 14px rgba(99, 102, 241, 0.35);">
                        <i class="fa-solid fa-fingerprint me-1"></i> Enable Fingerprint on This Device
                    </button>
                    <div id="registeredBioDevicesList" class="mt-3 d-none">
                        <span class="text-secondary d-block mb-2 fw-bold" style="font-size: 0.75rem;">Registered Fingerprint Devices:</span>
                        <div id="bioDevicesContainer" class="space-y-2"></div>
                    </div>
                </div>

            </div>

        </div>

        <!-- Bottom Navigation Bar -->
        <nav class="bottom-nav">
            <a href="#" class="nav-link-mobile active" onclick="switchStaffTab(event, 'tab-classes')">
                <i class="fa-solid fa-chalkboard-user"></i>
                <span>Classes</span>
            </a>
            <a href="#" class="nav-link-mobile" onclick="switchStaffTab(event, 'tab-todo')">
                <i class="fa-solid fa-list-check"></i>
                <span>To-Do</span>
            </a>
            @if($isPhysicalInstructor)
            <a href="#" class="nav-link-mobile" onclick="switchStaffTab(event, 'tab-remedial')">
                <i class="fa-solid fa-sliders text-cyan"></i>
                <span class="text-cyan fw-bold">Assessment</span>
            </a>
            @else
            <a href="#" class="nav-link-mobile" onclick="switchStaffTab(event, 'tab-remedial')">
                <i class="fa-solid fa-kit-medical"></i>
                <span>Remedial</span>
            </a>
            @endif
            <a href="#" class="nav-link-mobile" onclick="switchStaffTab(event, 'tab-leave')">
                <i class="fa-solid fa-file-signature"></i>
                <span>Leave</span>
            </a>
            @if($isMentor)
            <a href="#" class="nav-link-mobile" onclick="switchStaffTab(event, 'tab-mentoring')">
                <i class="fa-solid fa-user-graduate"></i>
                <span>Mentoring</span>
            </a>
            @endif
            <a href="#" class="nav-link-mobile" onclick="switchStaffTab(event, 'tab-profile')">
                <i class="fa-solid fa-user-gear"></i>
                <span>Profile</span>
            </a>
        </nav>

    </div>

    <!-- STAFF LEAVE APPLICATION MODAL -->
    <div id="staffLeaveModal" class="modal fade" tabindex="-1" aria-hidden="true" style="background: rgba(0,0,0,0.75); backdrop-filter: blur(4px);">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content bg-dark border border-secondary border-opacity-25 text-white shadow-lg" style="border-radius: 16px;">
                <div class="modal-header border-bottom border-secondary border-opacity-25 py-3">
                    <h6 class="modal-title fw-bold text-info" id="staffLeaveModalLabel">
                        <i class="fa-solid fa-paper-plane me-1"></i> Apply Staff Leave
                    </h6>
                    <button type="button" class="btn-close btn-close-white" onclick="closeStaffLeaveModal()"></button>
                </div>
                <div class="modal-body p-3">
                    <div id="staffLeaveAlert" class="alert d-none py-2 px-3 small font-bold mb-3"></div>
                    <form id="staffLeaveForm">
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label text-secondary small fw-bold mb-1">Leave Type</label>
                                <select id="slvType" onchange="toggleCclDateField()" class="form-select bg-slate-900 border-secondary border-opacity-50 text-white" style="font-size: 0.85rem;" required>
                                    <option value="Casual Leave">Casual Leave (CL)</option>
                                    <option value="Compensatory Casual Leave">Compensatory Casual Leave (CCL)</option>
                                    <option value="Duty Leave">Duty Leave (DL)</option>
                                    <option value="Medical Leave">Medical Leave (ML)</option>
                                    <option value="Loss of Pay">Loss of Pay (LOP)</option>
                                    <option value="Special Leave">Special Leave</option>
                                </select>
                                <small id="clBalanceInfo" class="text-cyan d-block mt-1 font-mono fw-bold" style="font-size: 0.72rem;">[Total: 15, Taken: 0]</small>
                            </div>
                            <div class="col-6">
                                <label class="form-label text-secondary small fw-bold mb-1">Session Type</label>
                                <select id="slvSession" class="form-select bg-slate-900 border-secondary border-opacity-50 text-white" style="font-size: 0.85rem;" required>
                                    <option value="Full Day">Full Day</option>
                                    <option value="FN">FN (Forenoon)</option>
                                    <option value="AN">AN (Afternoon)</option>
                                </select>
                            </div>
                        </div>

                        <!-- CCL Date Picker (Visible when CCL is selected) -->
                        <div id="cclDateBox" class="mb-3 d-none">
                            <label class="form-label text-info small fw-bold mb-1">
                                <i class="fa-solid fa-calendar-check me-1"></i> CCL Date (Date Duty Worked)
                            </label>
                            <input type="date" id="slvCclDate" class="form-control bg-slate-900 border-info border-opacity-50 text-white" style="font-size: 0.85rem;">
                            <small class="text-secondary" style="font-size: 0.7rem;">Specify the date on which compensatory duty was performed.</small>
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-5">
                                <label class="form-label text-secondary small fw-bold mb-1">From Date</label>
                                <input type="date" id="slvFromDate" class="form-control bg-slate-900 border-secondary border-opacity-50 text-white" style="font-size: 0.85rem;" required>
                            </div>
                            <div class="col-5">
                                <label class="form-label text-secondary small fw-bold mb-1">To Date</label>
                                <input type="date" id="slvToDate" class="form-control bg-slate-900 border-secondary border-opacity-50 text-white" style="font-size: 0.85rem;" required>
                            </div>
                            <div class="col-2">
                                <label class="form-label text-secondary small fw-bold mb-1">Days</label>
                                <input type="number" step="0.5" min="0.5" id="slvTotalDays" class="form-control bg-slate-900 border-secondary border-opacity-50 text-white" value="1" style="font-size: 0.85rem;" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-secondary small fw-bold mb-1">Reason for Leave</label>
                            <textarea id="slvReason" rows="2" class="form-control bg-slate-900 border-secondary border-opacity-50 text-white" placeholder="Provide reason for absence..." style="font-size: 0.85rem;" required></textarea>
                        </div>

                        <div class="mb-2">
                            <label class="form-label text-secondary small fw-bold mb-1">Work Arrangement / Substitutes</label>
                            <div class="p-2 border border-secondary border-opacity-25 rounded-3 bg-slate-950">
                                <div class="row g-1 mb-2">
                                    <div class="col-5">
                                        <input type="text" id="arrClassroom" class="form-control form-control-sm bg-dark text-white" placeholder="Period / Class">
                                    </div>
                                    <div class="col-5">
                                        <input type="text" id="arrSubstitute" class="form-control form-control-sm bg-dark text-white" placeholder="Substitute Staff">
                                    </div>
                                    <div class="col-2">
                                        <button type="button" onclick="addWorkArrangementRow()" class="btn btn-sm btn-info w-100">+</button>
                                    </div>
                                </div>
                                <ul id="arrList" class="list-group list-group-flush small" style="max-height: 100px; overflow-y: auto;"></ul>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer border-top border-secondary border-opacity-25 py-2">
                    <button type="button" class="btn btn-sm btn-outline-secondary px-3 rounded-pill" onclick="closeStaffLeaveModal()">Cancel</button>
                    <button type="button" id="btnSubmitStaffLeave" onclick="submitStaffLeaveRequest()" class="btn btn-sm btn-info px-4 rounded-pill fw-bold text-dark" style="background: linear-gradient(135deg, #38bdf8 0%, #818cf8 100%); border: none;">
                        <i class="fa-solid fa-paper-plane me-1"></i> Submit to HOD
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- MOBILE MONTHLY PUNCH LOG MODAL -->
    <div class="modal fade" id="mobileMonthlyPunchModal" tabindex="-1" aria-hidden="true" style="display: none; background: rgba(2, 6, 23, 0.95); backdrop-filter: blur(10px); z-index: 1070;" onclick="if(event.target === this) closeMobileMonthlyPunchModal();">
        <div class="modal-dialog modal-fullscreen-sm-down modal-dialog-centered modal-lg">
            <div class="modal-content bg-slate-950 border border-slate-800 text-white shadow-2xl rounded-0 rounded-sm-4" style="background-color: #090d16 !important; border: 1px solid rgba(255, 255, 255, 0.12) !important;">
                
                <!-- Modal Header -->
                <div class="modal-header py-2.5 px-3 d-flex align-items-center justify-content-between" style="background-color: #0f172a !important; border-bottom: 1px solid rgba(255, 255, 255, 0.12) !important;">
                    <div class="d-flex align-items-center gap-2">
                        <span class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 32px; height: 32px; background: rgba(56, 189, 248, 0.15); color: #38bdf8; border: 1px solid rgba(56, 189, 248, 0.3);">
                            <i class="fa-solid fa-calendar-days text-sm"></i>
                        </span>
                        <div>
                            <h6 class="modal-title fw-bold text-white mb-0" style="font-size: 0.92rem;">Monthly Attendance &amp; Punch Log</h6>
                            <small class="text-secondary" style="font-size: 0.68rem;">Official Monthly Biometric Log &bull; Self-Financing</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" onclick="closeMobileMonthlyPunchModal()" aria-label="Close"></button>
                </div>

                <!-- Modal Body -->
                <div class="modal-body p-3" style="max-height: 75vh; overflow-y: auto;">
                    <!-- Month / Year Selector Bar -->
                    <div class="p-2.5 rounded-3 mb-3" style="background: rgba(15, 23, 42, 0.9); border: 1px solid rgba(255, 255, 255, 0.1);">
                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                            <div class="d-flex align-items-center gap-2 flex-grow-1">
                                <select id="mPunchMonthSel" class="form-select form-select-sm bg-slate-900 border-secondary border-opacity-50 text-white" style="font-size: 0.8rem; width: auto;" onchange="loadMobileMonthlyLog()">
                                    @php $curM = (int)date('n'); @endphp
                                    @foreach([1=>'January',2=>'February',3=>'March',4=>'April',5=>'May',6=>'June',7=>'July',8=>'August',9=>'September',10=>'October',11=>'November',12=>'December'] as $mVal => $mName)
                                        <option value="{{ $mVal }}" {{ $mVal === $curM ? 'selected' : '' }}>{{ $mName }}</option>
                                    @endforeach
                                </select>
                                <select id="mPunchYearSel" class="form-select form-select-sm bg-slate-900 border-secondary border-opacity-50 text-white" style="font-size: 0.8rem; width: auto;" onchange="loadMobileMonthlyLog()">
                                    @php $curY = (int)date('Y'); @endphp
                                    @for($y = $curY; $y >= $curY - 3; $y--)
                                        <option value="{{ $y }}" {{ $y === $curY ? 'selected' : '' }}>{{ $y }}</option>
                                    @endfor
                                </select>
                                <button type="button" onclick="loadMobileMonthlyLog()" class="btn btn-sm btn-cyan px-2.5 py-1 rounded-pill fw-bold text-dark" style="font-size: 0.74rem;" title="Refresh Punch Log">
                                    <i class="fa-solid fa-arrows-rotate"></i>
                                </button>
                            </div>
                            <button type="button" onclick="exportPunchLogPDF()" class="btn btn-sm btn-outline-danger rounded-pill px-2.5 py-1 text-rose-300" style="font-size: 0.72rem; border-color: rgba(244, 63, 94, 0.4); color: #fda4af;" title="Download Official PDF Report">
                                <i class="fa-solid fa-file-pdf me-1 text-danger"></i> Export PDF
                            </button>
                        </div>
                    </div>

                    <!-- Summary Stat Pills -->
                    <div id="mPunchSummaryGrid" class="row g-2 mb-3">
                        <div class="col-3">
                            <div class="p-2 rounded-2 text-center" style="background: rgba(16, 185, 129, 0.1); border: 1px solid rgba(16, 185, 129, 0.25);">
                                <div id="mStatPresent" class="fw-black font-mono text-emerald-400" style="font-size: 1.1rem;">—</div>
                                <small class="text-secondary d-block" style="font-size: 0.62rem; font-weight: 700;">Present</small>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="p-2 rounded-2 text-center" style="background: rgba(245, 158, 11, 0.1); border: 1px solid rgba(245, 158, 11, 0.25);">
                                <div id="mStatLate" class="fw-black font-mono text-amber-400" style="font-size: 1.1rem;">—</div>
                                <small class="text-secondary d-block" style="font-size: 0.62rem; font-weight: 700;">Late In</small>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="p-2 rounded-2 text-center" style="background: rgba(168, 85, 247, 0.1); border: 1px solid rgba(168, 85, 247, 0.25);">
                                <div id="mStatEarlyOut" class="fw-black font-mono text-purple-300" style="font-size: 1.1rem;">—</div>
                                <small class="text-secondary d-block" style="font-size: 0.62rem; font-weight: 700;">Early Out</small>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="p-2 rounded-2 text-center" style="background: rgba(56, 189, 248, 0.1); border: 1px solid rgba(56, 189, 248, 0.25);">
                                <div id="mStatPunched" class="fw-black font-mono text-cyan-400" style="font-size: 1.1rem;">—</div>
                                <small class="text-secondary d-block" style="font-size: 0.62rem; font-weight: 700;">Punched</small>
                            </div>
                        </div>
                    </div>

                    <!-- Punch Rows Table / Container -->
                    <div id="mMonthlyTableWrap" class="rounded-3 overflow-hidden" style="border: 1px solid rgba(255, 255, 255, 0.08);">
                        <div class="text-center py-4 text-secondary small">
                            <i class="fa-solid fa-spinner fa-spin me-1 text-cyan"></i> Loading monthly records...
                        </div>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="modal-footer py-2 px-3 bg-slate-900 border-top border-secondary border-opacity-25 d-flex justify-content-between">
                    <span class="text-secondary" style="font-size: 0.68rem;">Automated biometric sync from campus terminals</span>
                    <button type="button" class="btn btn-sm btn-secondary rounded-pill px-3" data-bs-dismiss="modal" onclick="closeMobileMonthlyPunchModal()" style="font-size: 0.74rem;">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- CLASS ATTENDANCE & LOG MODAL -->
    <div class="modal fade" id="classAttendanceModal" tabindex="-1" aria-hidden="true" style="display: none; background: rgba(2, 6, 23, 0.95); backdrop-filter: blur(12px);">
        <div class="modal-dialog modal-fullscreen-sm-down modal-dialog-centered modal-lg my-0 my-sm-3" style="max-height: 100dvh; height: 100%;">
            <div class="modal-content bg-slate-950 border border-slate-800 text-white shadow-2xl rounded-0 rounded-sm-4" style="background-color: #090d16 !important; border: 1px solid rgba(255, 255, 255, 0.12) !important; max-height: 100dvh; height: 100%; display: flex; flex-direction: column; overflow: hidden;">
                
                <!-- Unified Fixed Header on Top -->
                <div class="modal-header py-2.5 px-3 d-flex flex-column gap-2 flex-shrink-0" style="background-color: #0f172a !important; border-bottom: 1px solid rgba(255, 255, 255, 0.15) !important; position: sticky; top: 0; z-index: 1060; box-shadow: 0 4px 14px rgba(0,0,0,0.6);">
                    <!-- Top Row: Subject Code + Name (Left) & Back Button (Right) -->
                    <div class="d-flex align-items-center justify-content-between w-100 gap-2">
                        <div class="d-flex align-items-center gap-1.5 overflow-hidden flex-fill me-2">
                            <i class="fa-solid fa-book-open text-cyan fs-6 flex-shrink-0" id="attHeaderIcon"></i>
                            <div class="text-truncate">
                                <span class="fw-black text-cyan" style="font-size: 0.95rem;" id="attSubjectConfirmCode">---</span>
                                <span id="attSubjectConfirmName" class="fw-medium text-slate-300" style="font-size: 0.84rem; color: #cbd5e1 !important;"></span>
                                <span id="attBatchConfirmCode" class="d-none"></span>
                            </div>
                        </div>
                        <button type="button" class="btn btn-sm rounded-pill px-3 py-1 text-white fw-black flex-shrink-0 shadow-sm" onclick="closeClassAttendanceModal()" title="Back to Mobile Dashboard" style="font-size: 0.78rem; background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); border: none; box-shadow: 0 0 10px rgba(239, 68, 68, 0.45);">
                            <i class="fa-solid fa-arrow-left me-1"></i> Back
                        </button>
                    </div>

                    <!-- Bottom Row: Equal-Width Tab Navigation -->
                    <ul class="nav nav-pills p-1 rounded-pill bg-slate-950 border border-slate-800 d-flex w-100 mb-0" style="background-color: #020617 !important; border: 1px solid rgba(255, 255, 255, 0.12) !important;">
                        <li class="nav-item flex-fill">
                            <button class="nav-link active py-1.5 w-100 rounded-pill text-white fw-bold text-center" id="tabBtnTakeAtt" onclick="switchAttModalTab('take')" style="font-size: 0.78rem;">
                                <i class="fa-solid fa-pen-to-square me-1"></i> Mark Attendance
                            </button>
                        </li>
                        <li class="nav-item flex-fill">
                            <button class="nav-link py-1.5 w-100 rounded-pill text-secondary fw-bold text-center" id="tabBtnPastLogs" onclick="switchAttModalTab('logs')" style="font-size: 0.78rem;">
                                <i class="fa-solid fa-clock-rotate-left me-1"></i> Past Logs
                            </button>
                        </li>
                    </ul>
                </div>

                <!-- Smooth Scrollable Body Underneath -->
                <div class="modal-body p-3 bg-slate-950 flex-grow-1" style="background-color: #090d16 !important; overflow-y: auto; -webkit-overflow-scrolling: touch;">

                    <div id="attModalAlert" class="alert d-none py-2 px-3 small font-bold mb-2.5"></div>

                    <!-- TAB 1: TAKE ATTENDANCE & LOG FORM -->
                    <div id="paneTakeAtt">

                        <!-- Active Edit Banner (Shown when editing a past log) -->
                        <div id="attEditingBanner" class="p-2.5 mb-2.5 rounded-3 border d-none" style="background: linear-gradient(135deg, rgba(245, 158, 11, 0.15) 0%, rgba(217, 119, 6, 0.2) 100%); border-color: rgba(245, 158, 11, 0.4) !important;">
                            <div class="d-flex justify-content-between align-items-center gap-2">
                                <div>
                                    <div class="d-flex align-items-center gap-1.5 mb-1 flex-wrap">
                                        <i class="fa-solid fa-pen-to-square text-amber" style="color: #fbbf24;"></i>
                                        <strong class="text-white" style="font-size: 0.84rem;">Editing <span id="editBannerSlNo">Log #1</span></strong>
                                        <span class="badge font-mono fw-black px-2 py-0.5" id="editBannerBatch" style="background-color: #f59e0b !important; color: #0f172a !important; font-size: 0.7rem;">Batch 1</span>
                                    </div>
                                    <div class="text-slate-300 font-mono" style="font-size: 0.74rem; color: #cbd5e1 !important;">
                                        <span>Date: <strong class="text-white" id="editBannerDate">---</strong></span> &bull; 
                                        <span>Periods: <strong class="text-white" id="editBannerPeriods">---</strong></span>
                                    </div>
                                    <div class="text-slate-300 mt-1 small" style="font-size: 0.74rem;">
                                        <span id="editBannerTopic" class="text-cyan fw-bold"></span>
                                        <span class="ms-1" id="editBannerTotals"></span>
                                    </div>
                                </div>
                                <div class="flex-shrink-0">
                                    <button type="button" onclick="cancelEditingLog()" class="btn btn-sm btn-outline-light py-1 px-2.5 font-bold rounded-pill" style="font-size: 0.74rem;">
                                        <i class="fa-solid fa-xmark me-1"></i> Cancel Edit
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Redesigned Class Log Options Card -->
                        <div class="p-3 mb-3 rounded-3 bg-slate-900 border border-slate-800 shadow-sm" style="background-color: #0f172a !important; border: 1px solid rgba(255, 255, 255, 0.12) !important;">
                            
                            <!-- Header Row: Date & Serial Number Pointer Badge -->
                            <div class="d-flex align-items-center justify-content-between gap-2 mb-2.5 pb-2 border-bottom border-slate-800" style="border-bottom-color: rgba(255, 255, 255, 0.08) !important;">
                                <div class="flex-grow-1" style="max-width: 175px;">
                                    <label class="form-label text-slate-300 mb-1 fw-bold d-flex align-items-center gap-1" style="font-size:0.76rem; color: #cbd5e1 !important;">
                                        <i class="fa-regular fa-calendar text-cyan"></i> Date
                                    </label>
                                    <input type="date" id="attLogDate" class="form-control form-control-sm bg-slate-950 text-white border-slate-800 rounded-3 shadow-none fw-bold" value="{{ date('Y-m-d') }}" style="background-color: #020617 !important; border: 1px solid rgba(255, 255, 255, 0.15) !important; color: #ffffff !important; font-size: 0.84rem;">
                                </div>

                                <div class="text-end">
                                    <span class="text-slate-400 d-block font-mono mb-1" style="font-size: 0.68rem; color: #94a3b8 !important;">LOG POINTER</span>
                                    <span class="badge font-mono fw-black px-2.5 py-1 rounded-pill" id="attNextLogPointer" style="background-color: #06b6d4 !important; color: #0f172a !important; font-size: 0.74rem; box-shadow: 0 0 10px rgba(6, 182, 212, 0.35);">Next Entry: #1</span>
                                </div>
                            </div>

                            <!-- Row 2: Period / Class Hour Selector -->
                            <div class="mb-2.5">
                                <label class="form-label text-slate-300 mb-1.5 fw-bold d-flex align-items-center gap-1" style="font-size:0.78rem; color: #cbd5e1 !important;">
                                    <i class="fa-solid fa-clock text-cyan"></i> Select Period / Class Hour:
                                </label>
                                <div class="d-flex justify-content-between align-items-center w-100 gap-1" id="attPeriodsContainer">
                                    @for ($p = 1; $p <= 7; $p++)
                                    <input type="checkbox" class="btn-check" name="attPeriods" id="attP{{ $p }}" value="{{ $p }}" autocomplete="off">
                                    <label class="period-circle-btn flex-fill" for="attP{{ $p }}">P{{ $p }}</label>
                                    @endfor
                                </div>
                            </div>

                            <!-- Sub-batch Selector (for Labs) -->
                            <div id="attSubBatchBox" class="mt-2.5 pt-2 border-top border-slate-800 d-none" style="border-top-color: rgba(255, 255, 255, 0.08) !important;">
                                <label class="form-label text-slate-300 mb-1 fw-bold d-flex align-items-center gap-1" style="font-size:0.76rem; color: #cbd5e1 !important;">
                                    <i class="fa-solid fa-diagram-project text-cyan"></i> Lab Sub-Batch Partitioning:
                                </label>
                                <div class="d-flex gap-2">
                                    <input type="radio" class="btn-check" name="attSubBatch" id="sbWhole" value="Whole" checked onchange="filterAttStudentsByBatch()">
                                    <label class="btn btn-sm btn-outline-secondary flex-fill rounded-pill py-1 small text-white" for="sbWhole">Whole Class</label>

                                    <input type="radio" class="btn-check" name="attSubBatch" id="sb1" value="1" onchange="filterAttStudentsByBatch()">
                                    <label class="btn btn-sm btn-outline-secondary flex-fill rounded-pill py-1 small text-white" id="sb1Label" for="sb1">Batch 1</label>

                                    <input type="radio" class="btn-check" name="attSubBatch" id="sb2" value="2" onchange="filterAttStudentsByBatch()">
                                    <label class="btn btn-sm btn-outline-secondary flex-fill rounded-pill py-1 small text-white" id="sb2Label" for="sb2">Batch 2</label>
                                </div>
                            </div>

                            <!-- Row 3: Topic Selection & Manual Entry -->
                            <div class="row g-2 mt-1">
                                <div class="col-12 col-sm-6">
                                    <label class="form-label text-slate-300 mb-1 fw-bold d-flex align-items-center gap-1" style="font-size:0.76rem; color: #cbd5e1 !important;">
                                        <i class="fa-solid fa-book-bookmark text-cyan" id="attTopicLabelIcon"></i> <span id="attTopicLabelText">Syllabus / Lesson Plan Topic</span>
                                    </label>
                                    <select id="attLessonPlanSelect" onchange="onAttLessonPlanChange()" class="form-select form-select-sm bg-slate-950 text-white border-slate-800 rounded-3 shadow-none text-truncate" style="background-color: #020617 !important; border: 1px solid rgba(255, 255, 255, 0.15) !important; color: #ffffff !important; font-size: 0.72rem !important; padding-top: 4px; padding-bottom: 4px;">
                                        <option value="">-- Manual Entry --</option>
                                    </select>
                                </div>
                                <div class="col-12 col-sm-6">
                                    <label class="form-label text-slate-300 mb-1 fw-bold d-flex align-items-center gap-1" style="font-size:0.76rem; color: #cbd5e1 !important;">
                                        <i class="fa-solid fa-pen-nib text-cyan"></i> Topics Covered (Manual Entry / Edit)
                                    </label>
                                    <input type="text" id="attTopicsCovered" placeholder="Describe topics covered in class today..." class="form-control form-control-sm bg-slate-950 text-white border-slate-800 rounded-3 shadow-none" style="font-size:0.78rem; background-color: #020617 !important; border: 1px solid rgba(255, 255, 255, 0.15) !important; color: #ffffff !important;">
                                </div>
                            </div>
                        </div>

                        <!-- Hero Roster Toolbar Header (Structured 2-row layout) -->
                        <div class="p-2.5 mb-2.5 rounded-3 bg-slate-900 border border-slate-800 shadow-sm" style="background-color: #0f172a !important; border: 1px solid rgba(255, 255, 255, 0.1) !important;">
                            <!-- Row 1: Student Count & Stats -->
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge bg-slate-800 text-cyan border border-slate-700 px-2.5 py-1 font-black" id="attStudentCountLabel" style="background-color: #1e293b !important; color: #06b6d4 !important; font-size: 0.85rem;">Students: 0</span>
                                    <div style="font-size: 0.76rem;">
                                        <span class="fw-bold" style="color: #34d399;" id="attPresentCountText">0 Present</span>
                                        <span class="text-slate-500 mx-1">•</span>
                                        <span class="fw-bold" style="color: #fb7185;" id="attAbsentCountText">0 Absent</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Row 2: Action Toolbar -->
                            <div class="d-flex align-items-center justify-content-between gap-1.5 border-top pt-2 border-slate-800 flex-wrap" style="border-top-color: rgba(255, 255, 255, 0.08) !important;">
                                <div class="d-flex gap-1.5 flex-wrap align-items-center">
                                    <button type="button" onclick="loadPreviousSessionAttendance()" id="btnPreviousAtt" class="btn btn-sm btn-outline-cyan py-1 px-2.5 font-bold" style="font-size:0.75rem; border-color: rgba(6, 182, 212, 0.5) !important; color: #06b6d4 !important;" title="Load previous attendance roster for this session">
                                        <i class="fa-solid fa-clock-rotate-left me-1"></i> Use Previous Attendance
                                    </button>
                                    <button type="button" onclick="selectAllTimetablePeriods()" id="btnTimetablePeriods" class="btn btn-sm btn-outline-secondary py-1 px-2 font-bold" style="font-size:0.75rem;" title="Select all periods scheduled for this subject on timetable">
                                        <i class="fa-solid fa-calendar-check me-1"></i> Timetable
                                    </button>
                                    <button type="button" onclick="toggleAllAttStudents()" id="btnAttCheckAll" class="btn btn-sm btn-outline-warning py-1 px-2 font-extrabold" style="font-size:0.75rem;">
                                        <i class="fa-solid fa-user-xmark me-1"></i> All Absent
                                    </button>
                                </div>

                                <div class="btn-group btn-group-sm">
                                    <button type="button" onclick="switchAttViewMode('list')" id="btnAttModeList" class="btn btn-cyan btn-sm py-1 px-2.5 font-extrabold" style="font-size:0.8rem;"><i class="fa-solid fa-list me-1"></i> List</button>
                                    <button type="button" onclick="switchAttViewMode('grid')" id="btnAttModeGrid" class="btn btn-outline-secondary btn-sm py-1 px-2.5 font-extrabold" style="font-size:0.8rem;"><i class="fa-solid fa-border-all me-1"></i> Grid</button>
                                </div>
                            </div>
                        </div>

                        <!-- Hero Roster Container (TIGHTLY FITTED TO ROSTER & SAVE BUTTON) -->
                        <div id="attModeListContainer" class="border border-slate-800 rounded-3 bg-slate-900 mb-1" style="background-color: #0f172a !important; border: 1px solid rgba(255, 255, 255, 0.12) !important;">
                            <table class="table table-dark table-hover table-sm mb-0 align-middle" style="font-size: 0.85rem;">
                                <thead>
                                    <tr class="text-slate-300 border-bottom border-slate-800" style="background-color: #1e293b; color: #cbd5e1;">
                                        <th class="text-center py-2.5" style="width: 60px;">Roll</th>
                                        <th class="py-2.5">Student Name</th>
                                        <th class="text-center py-2.5" style="width: 85px;">Status</th>
                                    </tr>
                                </thead>
                                <tbody id="attStudentListTbody">
                                    <!-- Rendered via JS -->
                                </tbody>
                            </table>
                        </div>

                        <div id="attModeGridContainer" class="d-none border border-slate-800 rounded-3 bg-slate-900 p-3 mb-1" style="background-color: #0f172a !important; border: 1px solid rgba(255, 255, 255, 0.12) !important;">
                            <div class="row g-2" id="attStudentGridRow">
                                <!-- Rendered via JS -->
                            </div>
                        </div>

                        <!-- Sticky / Prominent Save Attendance Action Bar -->
                        <div class="sticky-bottom bg-slate-900 p-2.5 mt-2.5 rounded-3 border shadow-lg text-center" style="background-color: #0f172a !important; border: 1px solid rgba(6, 182, 212, 0.4) !important; position: sticky; bottom: 0; z-index: 10;">
                            <div id="attSaveInlineAlert" class="alert alert-danger py-2 px-3 small font-bold mb-2 d-none"></div>
                            <button type="button" onclick="saveClassAttendance()" id="btnSaveClassAtt" class="btn btn-cyan btn-save-att w-100 py-2.5 rounded-pill fw-black shadow-lg" style="background: linear-gradient(135deg, #06b6d4 0%, #3b82f6 100%); color: #ffffff !important; border: none; font-size: 0.95rem;">
                                <i class="fa-solid fa-circle-check me-1.5"></i> Save Class Log & Attendance
                            </button>
                        </div>

                    </div>

                    <!-- TAB 2: PAST CLASS LOGS -->
                    <div id="panePastLogs" class="d-none w-100">
                        <!-- History Header Bar -->
                        <div class="d-flex align-items-center justify-content-between mb-2.5 px-1">
                            <div class="small fw-bold text-slate-400 font-mono" style="font-size: 0.82rem;">
                                <i class="fa-solid fa-timeline text-cyan me-1.5"></i> Attendance History & Logs
                            </div>
                            <button type="button" onclick="loadClassAttendanceReports()" class="btn btn-sm btn-outline-cyan py-0.5 px-2.5 font-bold rounded-pill shadow-sm" style="font-size: 0.74rem; border-color: rgba(6, 182, 212, 0.4) !important; color: #38bdf8 !important;">
                                <i class="fa-solid fa-arrows-rotate me-1"></i> Refresh
                            </button>
                        </div>
                        <div id="attPastLogsContainer" class="w-100 pb-5">
                            <div class="text-center py-5 text-slate-400" style="color: #94a3b8 !important;">
                                <i class="fa-solid fa-spinner fa-spin fs-4 mb-2 text-cyan"></i>
                                <div>Loading past attendance logs...</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Extra Experiment Quick Selection Popup Modal -->
    <div class="modal fade" id="addExtraExpModal" tabindex="-1" aria-labelledby="addExtraExpModalLabel" aria-hidden="true" style="display: none; background: rgba(2, 6, 23, 0.85); backdrop-filter: blur(8px); z-index: 1080;" onclick="if(event.target === this) closeExtraExpModal();">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content text-white border-0 shadow-2xl" style="background-color: #0b132b; border-radius: 1.25rem; border: 1px solid rgba(6, 182, 212, 0.35) !important;">
                
                <!-- Popup Header -->
                <div class="modal-header border-bottom py-2.5 px-3.5 d-flex align-items-center justify-content-between" style="border-bottom-color: rgba(255, 255, 255, 0.08) !important; background: rgba(15, 23, 42, 0.8);">
                    <div class="d-flex align-items-center gap-2">
                        <div class="rounded-circle p-1.5 bg-cyan text-dark d-flex align-items-center justify-content-center" style="width: 28px; height: 28px; background-color: #06b6d4 !important;">
                            <i class="fa-solid fa-flask fs-6"></i>
                        </div>
                        <div>
                            <h6 class="modal-title fw-black mb-0 text-white" id="addExtraExpModalLabel" style="font-size: 0.9rem;">Add Extra Experiment</h6>
                            <div class="text-slate-400 font-mono" id="extraExpSessionSubHeader" style="font-size: 0.72rem; color: #94a3b8 !important;">Same Date &amp; Preserved Attendance</div>
                        </div>
                    </div>
                    <button type="button" class="btn-close btn-close-white" onclick="closeExtraExpModal()" aria-label="Close" style="font-size: 0.75rem;"></button>
                </div>

                <!-- Popup Body: Checkbox List -->
                <div class="modal-body p-3" style="max-height: 52vh; overflow-y: auto;">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="text-slate-300 font-bold" style="font-size: 0.75rem;">Check experiments for this session:</span>
                        <span class="badge bg-slate-800 text-cyan font-mono" id="extraExpCountBadge" style="font-size: 0.7rem;">0 Selected</span>
                    </div>

                    <!-- Search Input inside popup -->
                    <div class="mb-2.5">
                        <input type="text" id="extraExpSearchInput" oninput="filterExtraExpPopupList()" placeholder="Search experiment title or number..." class="form-control form-control-sm bg-slate-900 text-white border-slate-700 rounded-3" style="font-size: 0.76rem; background-color: #0f172a !important; border: 1px solid rgba(255, 255, 255, 0.15) !important;">
                    </div>

                    <div id="extraExpListContainer" class="d-flex flex-column gap-1.5">
                        <!-- Dynamically filled checkboxes -->
                    </div>
                </div>

                <!-- Floating Save Button Below List -->
                <div class="modal-footer border-top p-2.5 bg-slate-900 d-flex flex-column gap-1" style="border-top-color: rgba(255, 255, 255, 0.08) !important; background-color: #0f172a !important;">
                    <div id="extraExpPopupAlert" class="alert alert-danger py-1.5 px-2.5 small font-bold w-100 mb-1 d-none" style="font-size: 0.75rem;"></div>
                    <button type="button" id="btnSaveExtraExpPopup" onclick="saveExtraExperimentsFromPopup()" class="btn btn-cyan w-100 py-2.5 rounded-pill fw-black shadow-lg" style="background: linear-gradient(135deg, #06b6d4 0%, #3b82f6 100%); color: #ffffff !important; border: none; font-size: 0.92rem;">
                        <i class="fa-solid fa-circle-check me-1.5"></i> Save Selected Experiments
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Assigned Subjects & Quick Access Modal -->
    <div class="modal fade" id="assignedSubjectsModal" tabindex="-1" aria-labelledby="assignedSubjectsModalLabel" aria-hidden="true" style="display: none; background: rgba(2, 6, 23, 0.85); backdrop-filter: blur(8px); z-index: 1080;">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable mx-3" style="max-width: 480px;">
            <div class="modal-content bg-slate-900 text-white border border-slate-700 rounded-4 shadow-2xl overflow-hidden" style="background-color: #0b1329 !important; border: 1px solid rgba(56, 189, 248, 0.25) !important;">
                <!-- Modal Header -->
                <div class="modal-header border-bottom p-3 bg-slate-950 d-flex align-items-center justify-content-between" style="border-bottom-color: rgba(255, 255, 255, 0.08) !important; background-color: #070d1e !important;">
                    <div class="d-flex align-items-center gap-2">
                        <span class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 32px; height: 32px; background: rgba(56, 189, 248, 0.15); color: #38bdf8;">
                            <i class="fa-solid fa-book-open"></i>
                        </span>
                        <div>
                            <h6 class="modal-title fw-bold text-white mb-0" id="assignedSubjectsModalLabel" style="font-size: 0.95rem;">Assigned Subjects</h6>
                            <span class="text-secondary" style="font-size: 0.72rem;">{{ count($assignments) }} Courses Allocated</span>
                        </div>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close" style="font-size: 0.75rem;"></button>
                </div>

                <!-- Modal Body: Subjects List -->
                <div class="modal-body p-3" style="max-height: 65vh; overflow-y: auto;">
                    @if(empty($assignments) || count($assignments) === 0)
                        <div class="text-center py-4 text-secondary">
                            <i class="fa-solid fa-folder-open fs-2 mb-2 opacity-50"></i>
                            <p class="mb-0 small">No subjects currently assigned to your staff profile.</p>
                        </div>
                    @else
                        <div class="d-flex flex-column gap-2.5">
                            @foreach($assignments as $subjItem)
                                @php
                                    $sName = strtolower($subjItem->subject_name ?? '');
                                    $sCode = (string)($subjItem->subject_code ?? '');
                                    $cls   = (string)($subjItem->classroom_id ?? '');
                                    $isR21 = (strpos($cls, '2025_2028') !== false || strpos($cls, '2024_2027') !== false || strpos($cls, '2023_2026') !== false);
                                    $isMachineShop = strpos($sName, 'machine shop') !== false || strpos($sName, 'shop practice') !== false || $sCode === '5027';
                                    $isWorkshopR21 = $isR21 && !$isMachineShop && (
                                        strpos($sName, 'workshop') !== false ||
                                        in_array($sCode, ['3027', '3038'])
                                    );
                                @endphp
                                <div class="p-2.5 rounded-3" style="background: {{ $isWorkshopR21 ? 'linear-gradient(135deg, rgba(6, 182, 212, 0.12), rgba(15, 23, 42, 0.9))' : 'rgba(15, 23, 42, 0.75)' }}; border: 1px solid {{ $isWorkshopR21 ? 'rgba(6, 182, 212, 0.35)' : 'rgba(255, 255, 255, 0.08)' }};">
                                    <div class="d-flex align-items-start justify-content-between gap-2 mb-1.5">
                                        <div class="flex-grow-1 min-w-0">
                                            <div class="d-flex align-items-center gap-1.5 flex-wrap mb-1">
                                                <span class="badge font-mono" style="background: rgba(56, 189, 248, 0.15); color: #38bdf8; font-size: 0.68rem; border: 1px solid rgba(56, 189, 248, 0.3);">{{ $subjItem->subject_code }}</span>
                                                <span class="badge" style="background: rgba(148, 163, 184, 0.15); color: #cbd5e1; font-size: 0.65rem;">{{ $subjItem->classroom_id }}</span>
                                                @if($isWorkshopR21)
                                                    <span class="badge" style="background: rgba(6, 182, 212, 0.2); color: #38bdf8; font-size: 0.62rem; font-weight: 700;">
                                                        <i class="fa-solid fa-wrench me-0.5"></i> Workshop CIA
                                                    </span>
                                                @elseif(!empty($subjItem) && (str_contains(strtoupper($subjItem->syllabus_revision_code ?? ''), '2026') || str_contains(strtoupper($subjItem->classroom_id ?? ''), '2026')) && (str_contains($sCode, '2009') || str_contains($sName, 'workshop')))
                                                    <span class="badge" style="background: rgba(16, 185, 129, 0.2); color: #34d399; font-size: 0.62rem; font-weight: 700; border: 1px solid rgba(16, 185, 129, 0.35);">
                                                        <i class="fa-solid fa-screwdriver-wrench me-0.5"></i> Workshop Lab (CIA 60M)
                                                    </span>
                                                @elseif(strtolower($subjItem->subject_type ?? '') === 'theory')
                                                    <span class="badge" style="background: rgba(99, 102, 241, 0.2); color: #818cf8; font-size: 0.62rem; font-weight: 700; border: 1px solid rgba(99, 102, 241, 0.35);">
                                                        <i class="fa-solid fa-book-open me-0.5"></i> Theory Classroom
                                                    </span>
                                                @endif
                                            </div>
                                            <h6 class="text-white fw-bold mb-0 text-truncate" style="font-size: 0.84rem;" title="{{ $subjItem->subject_name }}">
                                                {{ $subjItem->subject_name }}
                                            </h6>
                                            <div class="text-secondary" style="font-size: 0.7rem; margin-top: 2px;">
                                                <i class="fa-solid fa-tag me-1"></i>{{ $subjItem->subject_type ?? 'Course' }}
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Direct Action Buttons -->
                                    <div class="d-flex align-items-center justify-content-end gap-1.5 mt-2 pt-2 border-top border-secondary border-opacity-10">
                                        @if($isWorkshopR21)
                                            <button type="button" onclick="openMobileWorkshop('{{ $subjItem->id }}')" class="btn btn-sm rounded-pill fw-bold px-3 py-1 shadow-sm d-inline-flex align-items-center gap-1 text-white" style="background: linear-gradient(135deg, #0284c7, #0d9488); border: none; font-size: 0.74rem;">
                                                <i class="fa-solid fa-screwdriver-wrench"></i> Open Mobile Workshop
                                            </button>
                                            <a href="/r21/classroom/workshop/{{ $subjItem->id }}" target="_blank" class="btn btn-sm btn-outline-secondary rounded-pill px-2.5 py-1 text-slate-300" style="font-size: 0.7rem;" title="Open Desktop Classroom View">
                                                <i class="fa-solid fa-desktop"></i>
                                            </a>
                                        @elseif(str_contains(strtolower($subjItem->subject_name ?? ''), 'health') || str_contains(strtolower($subjItem->subject_name ?? ''), 'physical'))
                                            <a href="/r26/classroom/health-physical/{{ $subjItem->id }}" class="btn btn-sm rounded-pill fw-bold text-white px-3 py-1" style="background: linear-gradient(135deg, #0891b2, #3b82f6); font-size: 0.74rem; text-decoration: none;">
                                                <i class="fa-solid fa-person-running me-1"></i> Open H&amp;PE
                                            </a>
                                        @elseif(str_contains(strtoupper($subjItem->syllabus_revision_code ?? ''), '2026') || str_contains(strtoupper($subjItem->classroom_id ?? ''), '2026'))
                                            <a href="/r26/classroom/practical/{{ $subjItem->id }}" class="btn btn-sm btn-outline-info rounded-pill px-3 py-1 text-cyan text-decoration-none" style="font-size: 0.72rem;">
                                                <i class="fa-solid fa-flask me-1"></i> {{ (str_contains($sCode, '2009') || str_contains($sName, 'workshop')) ? 'Open Workshop Lab' : 'Open Lab' }}
                                            </a>
                                        @elseif(strtolower($subjItem->subject_type ?? '') === 'theory')
                                            <a href="/classroom/theory/{{ $subjItem->id }}" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill px-3 py-1 text-decoration-none" style="font-size: 0.72rem; color: #93c5fd; border-color: rgba(147, 197, 253, 0.4);">
                                                <i class="fa-solid fa-book-open me-1"></i> Open Theory Class
                                            </a>
                                        @else
                                            <button type="button" onclick="openMobileVirtualLab('{{ $subjItem->id }}')" class="btn btn-sm btn-outline-info rounded-pill px-3 py-1 text-cyan" style="font-size: 0.72rem;">
                                                <i class="fa-solid fa-flask me-1"></i> Open Lab
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Modal Footer -->
                <div class="modal-footer border-top p-2.5 bg-slate-950 d-flex justify-content-between" style="border-top-color: rgba(255, 255, 255, 0.08) !important; background-color: #070d1e !important;">
                    <span class="text-secondary" style="font-size: 0.68rem;">Tap any course to enter continuous evaluation</span>
                    <button type="button" class="btn btn-sm btn-secondary rounded-pill px-3" data-bs-dismiss="modal" style="font-size: 0.75rem;">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/bootstrap.bundle.min.js"></script>

    <script>
        const allTimetablesByDay = @json($fullTimetablesByDay);
        const currentDefaultDayOrder = @json($defaultDayOrder);
        const desktopAttendanceUrl = @json($desktopUrl);
        let workArrangementsArray = [];

        function openAssignedSubjectsModal() {
            const modalEl = document.getElementById('assignedSubjectsModal');
            if (modalEl) {
                const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
                modal.show();
            }
        }

        function openMobileVirtualLab(subjectId, isR26 = false) {
            if (!subjectId) {
                alert('Virtual Lab error: Subject ID is missing.');
                return;
            }
            if (isR26) {
                window.location.href = '/r26/classroom/practical/' + subjectId;
                return;
            }
            window.location.href = '/staff/mobile/virtual-lab/' + subjectId;
        }

        function openMobileWorkshop(subjectId) {
            if (!subjectId) {
                alert('Virtual Workshop error: Subject ID is missing.');
                return;
            }
            window.location.href = '/staff/mobile/workshop/' + subjectId;
        }

        function switchStaffTab(e, tabId) {
            if (e && e.preventDefault) e.preventDefault();
            document.querySelectorAll('.tab-pane').forEach(el => el.classList.add('d-none'));
            document.querySelectorAll('.nav-link-mobile').forEach(el => el.classList.remove('active'));

            const targetPane = document.getElementById(tabId);
            if (targetPane) {
                targetPane.classList.remove('d-none');
            }
            
            const matchingNav = document.querySelector(`.nav-link-mobile[onclick*="${tabId}"]`);
            if (matchingNav) {
                matchingNav.classList.add('active');
            }

            if (tabId === 'tab-leave') {
                loadMyLeaveHistory();
                loadPendingApprovals();
            }
            if (tabId === 'tab-profile') {
                setTimeout(applyStaffAvatarAdjustments, 50);
            }
        }

        function toggleCclDateField() {
            const type = document.getElementById('slvType').value;
            const cclBox = document.getElementById('cclDateBox');
            const clInfo = document.getElementById('clBalanceInfo');

            if (type === 'Compensatory Casual Leave' || type === 'CCL') {
                cclBox.classList.remove('d-none');
            } else {
                cclBox.classList.add('d-none');
            }

            if (type === 'Casual Leave' || type === 'CL') {
                if (clInfo) clInfo.classList.remove('d-none');
            } else {
                if (clInfo) clInfo.classList.add('d-none');
            }
        }

        function openStaffLeaveModal() {
            const modal = document.getElementById('staffLeaveModal');
            if (modal) {
                const today = new Date().toISOString().split('T')[0];
                document.getElementById('slvFromDate').value = today;
                document.getElementById('slvToDate').value = today;
                document.getElementById('slvCclDate').value = today;
                document.getElementById('staffLeaveAlert').classList.add('d-none');
                toggleCclDateField();
                workArrangementsArray = [];
                renderWorkArrangements();
                modal.style.display = 'block';
                modal.classList.add('show');
            }
        }

        function closeStaffLeaveModal() {
            const modal = document.getElementById('staffLeaveModal');
            if (modal) {
                modal.style.display = 'none';
                modal.classList.remove('show');
            }
        }

        function addWorkArrangementRow() {
            const cls = document.getElementById('arrClassroom').value.trim();
            const sub = document.getElementById('arrSubstitute').value.trim();
            if (cls && sub) {
                workArrangementsArray.push({ classroom: cls, substitute_name: sub, date: document.getElementById('slvFromDate').value });
                document.getElementById('arrClassroom').value = '';
                document.getElementById('arrSubstitute').value = '';
                renderWorkArrangements();
            }
        }

        function renderWorkArrangements() {
            const list = document.getElementById('arrList');
            if (!list) return;
            list.innerHTML = '';
            workArrangementsArray.forEach((item, idx) => {
                list.innerHTML += `<li class="list-group-item bg-transparent text-white d-flex justify-content-between align-items-center py-1 px-0 border-secondary border-opacity-25" style="font-size: 0.75rem;">
                    <span><strong>${item.classroom}</strong> &rarr; ${item.substitute_name}</span>
                    <button type="button" onclick="removeWorkArrangementRow(${idx})" class="btn btn-sm btn-link text-danger p-0 ms-2">&times;</button>
                </li>`;
            });
        }

        function removeWorkArrangementRow(idx) {
            workArrangementsArray.splice(idx, 1);
            renderWorkArrangements();
        }

        function submitStaffLeaveRequest() {
            const leaveType = document.getElementById('slvType').value;
            const sessionType = document.getElementById('slvSession').value;
            const fromDate = document.getElementById('slvFromDate').value;
            const toDate = document.getElementById('slvToDate').value;
            const cclDate = document.getElementById('slvCclDate').value;
            const totalDays = parseFloat(document.getElementById('slvTotalDays').value);
            const reason = document.getElementById('slvReason').value.trim();
            const alertBox = document.getElementById('staffLeaveAlert');
            const btn = document.getElementById('btnSubmitStaffLeave');

            if (!fromDate || !toDate || !reason || isNaN(totalDays)) {
                alertBox.className = 'alert alert-danger py-2 px-3 small font-bold mb-3';
                alertBox.innerText = 'Please complete all required fields.';
                alertBox.classList.remove('d-none');
                return;
            }

            if ((leaveType === 'Compensatory Casual Leave' || leaveType === 'CCL') && !cclDate) {
                alertBox.className = 'alert alert-danger py-2 px-3 small font-bold mb-3';
                alertBox.innerText = 'Please specify the CCL Date (Date duty was performed).';
                alertBox.classList.remove('d-none');
                return;
            }

            btn.disabled = true;
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-1"></i> Submitting...';

            fetch('/api/staff/leave/apply', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    leave_type: leaveType,
                    session_type: sessionType,
                    from_date: fromDate,
                    to_date: toDate,
                    ccl_date: (leaveType === 'Compensatory Casual Leave' || leaveType === 'CCL') ? cclDate : null,
                    total_days: totalDays,
                    reason: reason,
                    work_arrangement: workArrangementsArray
                })
            })
            .then(res => res.json())
            .then(data => {
                btn.disabled = false;
                btn.innerHTML = '<i class="fa-solid fa-paper-plane me-1"></i> Submit to HOD';

                if (data.status === 'SUCCESS') {
                    alertBox.className = 'alert alert-success py-2 px-3 small font-bold mb-3';
                    alertBox.innerText = data.message;
                    alertBox.classList.remove('d-none');
                    document.getElementById('staffLeaveForm').reset();
                    setTimeout(() => {
                        closeStaffLeaveModal();
                        loadMyLeaveHistory();
                    }, 1200);
                } else {
                    alertBox.className = 'alert alert-danger py-2 px-3 small font-bold mb-3';
                    alertBox.innerText = data.message || 'Failed to submit leave.';
                    alertBox.classList.remove('d-none');
                }
            })
            .catch(err => {
                btn.disabled = false;
                btn.innerHTML = '<i class="fa-solid fa-paper-plane me-1"></i> Submit to HOD';
                alertBox.className = 'alert alert-danger py-2 px-3 small font-bold mb-3';
                alertBox.innerText = 'Network error during leave submission.';
                alertBox.classList.remove('d-none');
            });
        }

        var _mobilePunchLogData = null;
        window._punchLogData = null;

        function getMonthName(m) {
            const names = ['','January','February','March','April','May','June','July','August','September','October','November','December'];
            return names[parseInt(m, 10)] || '';
        }

        function formatDateKey(d) {
            const y = d.getFullYear();
            const m = String(d.getMonth() + 1).padStart(2, '0');
            const day = String(d.getDate()).padStart(2, '0');
            return `${y}-${m}-${day}`;
        }

        function openMobileMonthlyPunchModal() {
            const modalEl = document.getElementById('mobileMonthlyPunchModal');
            if (modalEl) {
                const now = new Date();
                const mSel = document.getElementById('mPunchMonthSel');
                const ySel = document.getElementById('mPunchYearSel');
                if (mSel && (!mSel.value || !mSel.dataset.initialized)) {
                    mSel.value = String(now.getMonth() + 1);
                    mSel.dataset.initialized = '1';
                }
                if (ySel && (!ySel.value || !ySel.dataset.initialized)) {
                    ySel.value = String(now.getFullYear());
                    ySel.dataset.initialized = '1';
                }

                // Show modal via Bootstrap 5 if available, otherwise fallback cleanly
                try {
                    if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                        const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
                        modal.show();
                    } else {
                        modalEl.style.display = 'block';
                        modalEl.classList.add('show');
                        document.body.classList.add('modal-open');
                    }
                } catch (e) {
                    modalEl.style.display = 'block';
                    modalEl.classList.add('show');
                    document.body.classList.add('modal-open');
                }

                loadMobileMonthlyLog();
            }
        }

        function closeMobileMonthlyPunchModal() {
            const modalEl = document.getElementById('mobileMonthlyPunchModal');
            if (modalEl) {
                try {
                    if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                        const modal = bootstrap.Modal.getInstance(modalEl);
                        if (modal) modal.hide();
                    }
                } catch (e) {}
                modalEl.style.display = 'none';
                modalEl.classList.remove('show');
                document.body.classList.remove('modal-open');
                const backdrops = document.querySelectorAll('.modal-backdrop');
                backdrops.forEach(b => b.remove());
            }
        }

        function loadMobileMonthlyLog() {
            const mSel = document.getElementById('mPunchMonthSel');
            const ySel = document.getElementById('mPunchYearSel');
            const wrap = document.getElementById('mMonthlyTableWrap');
            if (!mSel || !ySel || !wrap) return;

            const month = mSel.value;
            const year  = ySel.value;

            wrap.innerHTML = `<div class="p-4 text-center text-secondary small">
                <i class="fa-solid fa-spinner fa-spin fs-5 mb-2 d-block text-cyan"></i>
                Loading biometric punch logs for ${getMonthName(month)} ${year}...
            </div>`;

            fetch(`/api/staff/my-punch-log?month=${encodeURIComponent(month)}&year=${encodeURIComponent(year)}`)
            .then(r => r.json())
            .then(data => {
                if (data.status !== 'SUCCESS') {
                    wrap.innerHTML = `<div class="p-4 text-center text-danger small">Failed to load records: ${data.message || 'Unknown error'}</div>`;
                    return;
                }

                _mobilePunchLogData = data;
                window._punchLogData = data;

                // Update summary counters
                const s = data.summary || {};
                const presEl = document.getElementById('mStatPresent');
                const lateEl = document.getElementById('mStatLate');
                const earlyEl = document.getElementById('mStatEarlyOut');
                const punchEl = document.getElementById('mStatPunched');

                if (presEl) presEl.textContent = s.present ?? '0';
                if (lateEl) lateEl.textContent = s.late ?? '0';
                if (earlyEl) earlyEl.textContent = s.early_out ?? '0';
                if (punchEl) punchEl.textContent = s.total_punched ?? '0';

                // Build daily list for this month
                const yearInt = parseInt(data.year, 10) || parseInt(year, 10);
                const monthInt = parseInt(data.month, 10) || parseInt(month, 10);
                const daysInMonth = new Date(yearInt, monthInt, 0).getDate();
                const records = data.records || {};

                let rowsHtml = '';
                const today = new Date();
                today.setHours(0, 0, 0, 0);

                for (let day = 1; day <= daysInMonth; day++) {
                    const dayNum = String(day).padStart(2, '0');
                    const monthNum = String(monthInt).padStart(2, '0');
                    const dateStr = `${yearInt}-${monthNum}-${dayNum}`;
                    const d = new Date(yearInt, monthInt - 1, day);
                    const dayName = d.toLocaleDateString('en-GB', { weekday: 'short' });
                    const isWeekend = (d.getDay() === 0 || d.getDay() === 6);
                    const rec = records[dateStr] || null;

                    let inText = '—';
                    let outText = '—';
                    let durText = '—';
                    let statusBadge = '';
                    let rowBg = 'background: rgba(15, 23, 42, 0.7);';

                    if (isWeekend) {
                        rowBg = 'background: rgba(99, 102, 241, 0.05);';
                        statusBadge = '<span class="badge" style="background: rgba(99,102,241,0.15); color: #a5b4fc; border: 1px solid rgba(99,102,241,0.3); font-size: 0.65rem;">Weekend</span>';
                        if (rec) {
                            inText = rec.in_time ? `<strong class="text-emerald-400 font-mono">${rec.in_time}</strong>` : '—';
                            outText = rec.out_time ? `<strong class="text-cyan-400 font-mono">${rec.out_time}</strong>` : '—';
                            durText = rec.duration ? `<span class="badge bg-slate-800 text-amber-300 font-mono">${rec.duration}</span>` : '—';
                            statusBadge = '<span class="badge bg-info-subtle text-cyan border border-info-subtle" style="font-size:0.65rem;">Duty (CCL)</span>';
                        }
                    } else if (rec) {
                        inText = rec.in_time ? `<strong class="text-emerald-400 font-mono">${rec.in_time}</strong>` : '<span class="text-slate-600">—</span>';
                        outText = rec.out_time ? `<strong class="text-cyan-400 font-mono">${rec.out_time}</strong>` : '<span class="text-slate-600">—</span>';
                        durText = rec.duration ? `<span class="badge bg-slate-800 text-amber-300 font-mono">${rec.duration}</span>` : '—';

                        const st = rec.status || 'Present';
                        if (st === 'Present') {
                            statusBadge = '<span class="badge bg-success-subtle text-success border border-success-subtle" style="font-size:0.65rem;">✓ Present</span>';
                        } else if (st === 'Late') {
                            statusBadge = '<span class="badge bg-warning-subtle text-warning border border-warning-subtle" style="font-size:0.65rem;">⚠ Late In</span>';
                        } else if (st === 'Early Out') {
                            statusBadge = '<span class="badge bg-purple-950 text-purple-300 border border-purple-800" style="font-size:0.65rem;">↩ Early Out</span>';
                        } else {
                            statusBadge = '<span class="badge bg-danger-subtle text-danger" style="font-size:0.65rem;">✗ Absent</span>';
                        }
                    } else {
                        const dC = new Date(yearInt, monthInt - 1, day);
                        dC.setHours(0, 0, 0, 0);
                        if (dC < today) {
                            statusBadge = '<span class="badge bg-danger-subtle text-danger" style="font-size:0.65rem;">✗ No Record</span>';
                        } else if (dC.getTime() === today.getTime()) {
                            statusBadge = '<span class="badge bg-info text-dark" style="font-size:0.65rem;">Today</span>';
                        } else {
                            statusBadge = '<span class="text-slate-600" style="font-size:0.65rem;">—</span>';
                        }
                    }

                    rowsHtml += `<div class="d-flex align-items-center justify-content-between p-2 border-bottom border-secondary border-opacity-15" style="${rowBg}">
                        <div class="d-flex align-items-center gap-2" style="min-width: 65px;">
                            <span class="font-mono text-white fw-bold" style="font-size: 0.85rem;">${dayNum}</span>
                            <span class="text-secondary small fw-bold">${dayName}</span>
                        </div>
                        <div class="d-flex align-items-center gap-2 text-center" style="font-size: 0.76rem;">
                            <div><small class="text-secondary d-block" style="font-size: 0.58rem;">IN</small>${inText}</div>
                            <div><small class="text-secondary d-block" style="font-size: 0.58rem;">OUT</small>${outText}</div>
                            <div class="d-none d-sm-block">${durText}</div>
                        </div>
                        <div class="text-end" style="min-width: 80px;">
                            ${statusBadge}
                        </div>
                    </div>`;
                }

                wrap.innerHTML = rowsHtml;
            })
            .catch(err => {
                console.error('Punch log fetch error:', err);
                wrap.innerHTML = `<div class="p-4 text-center text-danger small">Network error while fetching punch log. <button class="btn btn-sm btn-link text-cyan" onclick="loadMobileMonthlyLog()">Retry</button></div>`;
            });
        }

        function exportPunchLogPDF() {
            const mSel = document.getElementById('mPunchMonthSel');
            const ySel = document.getElementById('mPunchYearSel');
            const month = mSel ? mSel.value : (new Date().getMonth() + 1);
            const year  = ySel ? ySel.value : new Date().getFullYear();
            window.open(`/api/staff/my-punch-log?month=${encodeURIComponent(month)}&year=${encodeURIComponent(year)}&format=pdf`, '_blank');
        }

        function exportPunchLogCSV() {
            const data = _mobilePunchLogData || window._punchLogData;
            if (!data) { alert('Please wait for records to load first.'); return; }
            const records = data.records || {};
            const month   = getMonthName(data.month);
            const year    = data.year;

            let csv = 'Date,Day,Check-In,Check-Out,Duration,Status\n';
            const yearInt = parseInt(year, 10);
            const monthInt = parseInt(data.month, 10);
            const daysInMonth = new Date(yearInt, monthInt, 0).getDate();

            for (let day = 1; day <= daysInMonth; day++) {
                const dayNum = String(day).padStart(2, '0');
                const monthNum = String(monthInt).padStart(2, '0');
                const dateStr = `${yearInt}-${monthNum}-${dayNum}`;
                const d = new Date(yearInt, monthInt - 1, day);
                const dayName = d.toLocaleDateString('en-GB', { weekday: 'short' });
                const rec = records[dateStr];
                const isWeekend = (d.getDay() === 0 || d.getDay() === 6);
                csv += `${dateStr},${dayName},${rec ? (rec.in_time || '') : ''},${rec ? (rec.out_time || '') : ''},${rec ? (rec.duration || '') : ''},${rec ? rec.status : (isWeekend ? 'Weekend' : 'No Record')}\n`;
            }

            const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
            const link = document.createElement('a');
            link.href = URL.createObjectURL(blob);
            link.download = `Carmel_Punch_Log_${month}_${year}.csv`;
            link.click();
        }

        function loadMyLeaveHistory() {
            const container = document.getElementById('myLeaveHistoryContainer');
            if (!container) return;

            fetch('/api/staff/leave/my-history')
            .then(res => res.json())
            .then(data => {
                if (data.status === 'SUCCESS' && data.ledger) {
                    const led = data.ledger;
                    const clQuota = led.cl_quota || 15;
                    const clTaken = led.cl_taken || 0;
                    const clBal   = led.cl_balance || 0;

                    if (document.getElementById('mLedgerClQuota')) document.getElementById('mLedgerClQuota').textContent = clQuota;
                    if (document.getElementById('mLedgerClBal')) document.getElementById('mLedgerClBal').textContent = clBal.toFixed(1);
                    if (document.getElementById('mLedgerClTaken')) document.getElementById('mLedgerClTaken').textContent = `Taken: ${clTaken.toFixed(1)}d`;

                    if (document.getElementById('mLedgerCclBal')) document.getElementById('mLedgerCclBal').textContent = (led.ccl_balance || 0).toFixed(1);
                    if (document.getElementById('mLedgerCclEarned')) document.getElementById('mLedgerCclEarned').textContent = (led.ccl_earned || 0).toFixed(1) + 'd';
                    if (document.getElementById('mLedgerCclTaken')) document.getElementById('mLedgerCclTaken').textContent = `Used: ${(led.ccl_taken || 0).toFixed(1)}d`;

                    if (document.getElementById('mLedgerDlTaken')) document.getElementById('mLedgerDlTaken').textContent = `${(led.dl_taken || 0).toFixed(1)} Days`;
                    if (document.getElementById('mLedgerLopTaken')) document.getElementById('mLedgerLopTaken').textContent = `${(led.lop_taken || 0).toFixed(1)} Days`;

                    if (document.getElementById('mLeaveLedgerCycle') && led.cycle_label) {
                        document.getElementById('mLeaveLedgerCycle').textContent = `FY ${led.cycle_label}`;
                    }

                    const pct = Math.min(100, Math.round((clTaken / clQuota) * 100));
                    if (document.getElementById('mLedgerProgressBar')) {
                        document.getElementById('mLedgerProgressBar').style.width = `${pct}%`;
                    }
                    if (document.getElementById('mLedgerClPct')) {
                        document.getElementById('mLedgerClPct').textContent = `${pct}% Used (${clTaken.toFixed(1)} / ${clQuota})`;
                    }

                    const clInfo = document.getElementById('clBalanceInfo');
                    if (clInfo) {
                        clInfo.textContent = `[Balance: ${clBal.toFixed(1)} / ${clQuota} Left]`;
                    }
                }

                if (data.status === 'SUCCESS' && data.leaves && data.leaves.length > 0) {
                    let html = '';
                    data.leaves.forEach(item => {
                        let statusBadge = '<span class="badge bg-info text-dark font-bold">Pending HOD</span>';
                        if (item.overall_status === 'Approved') statusBadge = '<span class="badge bg-success font-bold"><i class="fa-solid fa-check-double me-1"></i>Final Approved</span>';
                        else if (item.overall_status === 'Rejected') statusBadge = '<span class="badge bg-danger font-bold"><i class="fa-solid fa-xmark me-1"></i>Rejected</span>';
                        else if (item.overall_status === 'Pending_Coordinator') statusBadge = '<span class="badge bg-warning text-dark font-bold"><i class="fa-solid fa-clock me-1"></i>Pending Coordinator</span>';

                        const dateStr = (item.from_date === item.to_date) ? item.from_date : `${item.from_date} to ${item.to_date}`;
                        const cclText = item.ccl_date ? ` &bull; <span class="text-cyan font-mono">Duty: ${item.ccl_date}</span>` : '';

                        // 2-Tier approval indicators
                        let hodBadge = item.hod_status === 'Approved'
                            ? `<span class="badge bg-success-subtle text-success border border-success-subtle" style="font-size:0.62rem;"><i class="fa-solid fa-check me-0.5"></i> HOD Approved</span>`
                            : (item.hod_status === 'Rejected'
                                ? `<span class="badge bg-danger-subtle text-danger border border-danger-subtle" style="font-size:0.62rem;"><i class="fa-solid fa-xmark me-0.5"></i> HOD Rejected</span>`
                                : `<span class="badge bg-warning-subtle text-warning border border-warning-subtle" style="font-size:0.62rem;"><i class="fa-solid fa-clock me-0.5"></i> HOD Pending</span>`);

                        let coordBadge = item.coordinator_status === 'Approved'
                            ? `<span class="badge bg-success-subtle text-success border border-success-subtle" style="font-size:0.62rem;"><i class="fa-solid fa-check-double me-0.5"></i> Coord Sanctioned</span>`
                            : (item.coordinator_status === 'Rejected'
                                ? `<span class="badge bg-danger-subtle text-danger border border-danger-subtle" style="font-size:0.62rem;"><i class="fa-solid fa-xmark me-0.5"></i> Coord Rejected</span>`
                                : (item.hod_status === 'Approved'
                                    ? `<span class="badge bg-warning-subtle text-warning border border-warning-subtle" style="font-size:0.62rem;"><i class="fa-solid fa-clock me-0.5"></i> Coord Pending</span>`
                                    : `<span class="badge bg-secondary-subtle text-secondary" style="font-size:0.62rem;"><i class="fa-solid fa-hourglass-start me-0.5"></i> Awaiting HOD</span>`));

                        html += `<div class="p-3 rounded-3 border border-secondary border-opacity-25 bg-dark mb-2.5 shadow-sm">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="badge font-mono" style="background: rgba(56, 189, 248, 0.15); color: #38bdf8; font-size: 0.68rem; border: 1px solid rgba(56, 189, 248, 0.3);">
                                    ${item.leave_code || 'LEAVE'}
                                </span>
                                ${statusBadge}
                            </div>
                            <div class="fw-bold text-white mb-0.5" style="font-size: 0.88rem;">
                                ${item.leave_type} <span class="text-secondary small">(${item.session_type})</span>
                            </div>
                            <div class="text-slate-300 small mb-1.5" style="font-size: 0.75rem;">
                                <i class="fa-regular fa-calendar me-1 text-cyan"></i> ${dateStr} &bull; <strong class="text-warning">${item.total_days} Day(s)</strong>${cclText}
                            </div>
                            ${item.reason ? `<div class="text-secondary small italic mb-2" style="font-size:0.72rem;">"${item.reason}"</div>` : ''}
                            
                            <!-- 2-Tier Approval Flow Tracker -->
                            <div class="p-2 rounded-2 mb-2 d-flex align-items-center justify-content-between flex-wrap gap-1" style="background: rgba(15, 23, 42, 0.8); border: 1px solid rgba(255, 255, 255, 0.06);">
                                <div class="d-flex align-items-center gap-1">
                                    <small class="text-secondary" style="font-size: 0.6rem;">T1:</small>
                                    ${hodBadge}
                                </div>
                                <div class="d-flex align-items-center gap-1">
                                    <small class="text-secondary" style="font-size: 0.6rem;">T2:</small>
                                    ${coordBadge}
                                </div>
                                <span class="badge" style="background: rgba(100, 116, 139, 0.15); color: #94a3b8; font-size: 0.58rem;">
                                    Principal: Bypassed
                                </span>
                            </div>

                            <div class="d-flex justify-content-between align-items-center pt-1 border-top border-secondary border-opacity-25">
                                <small class="text-secondary" style="font-size: 0.68rem;">
                                    Applied: ${item.submitted_at ? new Date(item.submitted_at).toLocaleDateString('en-GB') : 'Recently'}
                                </small>
                                <a href="/staff/leave/${item.id}/pdf" target="_blank" class="btn btn-sm btn-outline-info py-0.5 px-3 rounded-pill fw-bold" style="font-size: 0.72rem;">
                                    <i class="fa-solid fa-file-pdf me-1"></i> Slip
                                </a>
                            </div>
                        </div>`;
                    });
                    container.innerHTML = html;
                } else {
                    container.innerHTML = '<small class="text-secondary d-block py-3 text-center">No leave applications recorded in this cycle.</small>';
                }
            })
            .catch(() => {
                container.innerHTML = '<small class="text-danger d-block py-2">Error loading leave history.</small>';
            });
        }

        function loadPendingApprovals() {
            const container = document.getElementById('pendingApprovalsContainer');
            if (!container) return;

            fetch('/api/staff/leave/pending-approvals')
            .then(res => res.json())
            .then(data => {
                const countBadge = document.getElementById('pendingApprovalsBadgeCount');
                if (countBadge) countBadge.textContent = (data.approvals || []).length;

                if (data.status === 'SUCCESS' && data.approvals && data.approvals.length > 0) {
                    let html = '';
                    data.approvals.forEach(item => {
                        const targetStage = item.stage_to_approve || (data.role === 'HOD' ? 'HOD' : 'Coordinator');
                        const tierLabel = targetStage === 'HOD' ? 'Tier 1: HOD Review' : 'Tier 2: Coordinator Final Sanction';
                        const cclText = item.ccl_date ? ` &bull; <span class="text-cyan font-mono">CCL Date: ${item.ccl_date}</span>` : '';

                        html += `<div class="p-2.5 rounded-3 border border-warning border-opacity-30 bg-slate-900 mb-2">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <strong class="text-white small">${item.staff_name} (${item.department})</strong>
                                <span class="badge bg-warning text-dark font-bold" style="font-size:0.65rem;">${tierLabel}</span>
                            </div>
                            <small class="text-secondary d-block mb-1" style="font-size:0.72rem;">
                                ${item.leave_type} &bull; ${item.from_date} to ${item.to_date} (${item.session_type}) &bull; <strong class="text-warning">${item.total_days} Day(s)</strong>${cclText}
                            </small>
                            <div class="text-slate-300 small italic mb-2" style="font-size:0.75rem;">"${item.reason}"</div>
                            <div class="d-flex gap-2">
                                <button onclick="actionLeaveApproval(${item.id}, '${targetStage}', 'Approved')" class="btn btn-sm btn-success py-1 px-3 flex-grow-1 fw-bold" style="font-size:0.74rem;">
                                    <i class="fa-solid fa-check me-1"></i> Approve (${targetStage})
                                </button>
                                <button onclick="actionLeaveApproval(${item.id}, '${targetStage}', 'Rejected')" class="btn btn-sm btn-outline-danger py-1 px-2.5 fw-bold" style="font-size:0.74rem;">
                                    <i class="fa-solid fa-xmark me-1"></i> Reject
                                </button>
                            </div>
                        </div>`;
                    });
                    container.innerHTML = html;
                } else {
                    container.innerHTML = '<small class="text-secondary d-block py-1">No pending leave requests in your approval queue.</small>';
                }
            })
            .catch(() => {
                container.innerHTML = '<small class="text-danger d-block py-1">Error loading approvals queue.</small>';
            });
        }

        function actionLeaveApproval(leaveId, stage, action) {
            const remarks = prompt(`Enter optional remarks for ${action}:`) || '';
            fetch('/api/staff/leave/process-approval', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ leave_id: leaveId, stage: stage, action: action, remarks: remarks })
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'SUCCESS') {
                    loadPendingApprovals();
                } else {
                    alert(data.message || 'Error processing approval.');
                }
            });
        }


        function toggleDayPicker() {
            const panel = document.getElementById('dayOrderPickerPanel');
            if (panel) {
                panel.classList.toggle('d-none');
            }
        }

        function renderDayOrderView(dayKey) {
            document.querySelectorAll('.day-order-btn').forEach(btn => {
                if (btn.dataset.day === dayKey) {
                    btn.className = 'btn btn-sm btn-cyan px-2.5 py-1.5 rounded-pill fw-black text-dark day-order-btn flex-fill shadow-sm';
                    btn.style.fontSize = '0.8rem';
                } else {
                    btn.className = 'btn btn-sm btn-outline-secondary px-2.5 py-1 rounded-pill day-order-btn flex-fill';
                    btn.style.fontSize = '0.75rem';
                }
            });

            const rawSlots = allTimetablesByDay[dayKey] || [];
            // Stop display of Rev 2021 (S3 & S5) and Rev 2026 (S1 from 26 Nov 2026) timetables in staff today's timetable
            const isS1ExamStopped = new Date().toISOString().slice(0, 10) >= '2026-11-26';
            const slots = rawSlots.filter(st => {
                const rev = (st.syllabus_revision_code || '').toUpperCase();
                const cId = st.classroom_id || '';
                const code = String(st.subject_code || '');
                if (rev.includes('2021') || rev.includes('R21') || rev.includes('REV2021')) return false;
                if (cId.includes('2024') || cId.includes('2025')) return false;
                if (/^[35]\d{3}$/.test(code)) return false;
                if (isS1ExamStopped && (rev.includes('2026') || rev.includes('REV2026') || cId.includes('2026'))) return false;
                return true;
            });

            const container = document.getElementById('timetableScheduleContainer');
            const badgeLabel = document.getElementById('selectedDayBadge');
            if (badgeLabel) badgeLabel.innerHTML = `<i class="fa-solid fa-calendar-day fs-6 me-1"></i> <span>${dayKey}</span> <i class="fa-solid fa-chevron-down ms-1" style="font-size: 0.75rem;"></i>`;

            if (!container) return;
            if (slots.length === 0) {
                container.innerHTML = `
                    <div class="text-center py-4 px-3 rounded-3" style="background: rgba(15, 23, 42, 0.6); border: 1px dashed rgba(255, 255, 255, 0.12);">
                        <i class="fa-solid fa-mug-hot text-cyan mb-2" style="font-size: 1.6rem; filter: drop-shadow(0 0 8px rgba(56, 189, 248, 0.4));"></i>
                        <strong class="text-white d-block mb-1" style="font-size: 0.92rem;">No Classes Scheduled for You Today</strong>
                        <span class="text-secondary d-block" style="font-size: 0.76rem;">You have no allotted teaching periods on <strong>${dayKey}</strong>.</span>
                        <div class="mt-2.5 pt-2 border-top border-secondary border-opacity-25 text-slate-400" style="font-size: 0.72rem;">
                            <i class="fa-solid fa-circle-info text-cyan me-1"></i> Rev 2026 (S1) exams commenced 26 Nov 2026; S3 &amp; S5 practical exams ongoing. S4 &amp; S6 start December 2026.
                        </div>
                    </div>`;
                return;
            }

            // Group continuous periods for the same subject & classroom
            const sortedSlots = [...slots].sort((a, b) => parseInt(a.period) - parseInt(b.period));
            const mergedSlots = [];
            sortedSlots.forEach(st => {
                const pNum = parseInt(st.period);
                if (mergedSlots.length > 0) {
                    const lastGroup = mergedSlots[mergedSlots.length - 1];
                    const lastPNum = lastGroup.periods[lastGroup.periods.length - 1];
                    
                    if (
                        st.subject_code === lastGroup.subject_code &&
                        st.classroom_id === lastGroup.classroom_id &&
                        pNum === lastPNum + 1
                    ) {
                        lastGroup.periods.push(pNum);
                        return;
                    }
                }
                mergedSlots.push({
                    periods: [pNum],
                    classroom_id: st.classroom_id,
                    subject_code: st.subject_code,
                    subject_name: st.subject_name,
                    batch_subject_id: st.batch_subject_id,
                    progress_percent: st.progress_percent || 0,
                    completed_lesson_plans: st.completed_lesson_plans || 0,
                    total_lesson_plans: st.total_lesson_plans || 0,
                    is_practical: st.is_practical || false,
                    subject_type: st.subject_type || '',
                    syllabus_revision_code: st.syllabus_revision_code || ''
                });
            });

            let html = '';
            mergedSlots.forEach(st => {
                const periodText = st.periods.length > 1 ? `Periods ${st.periods.join(', ')}` : `Period ${st.periods[0]}`;
                const periodArg = st.periods.join(',');
                const hasProgress = st.total_lesson_plans > 0;

                // Lookup matched assignment for fallback metadata & ID
                let matchedAssig = null;
                if (typeof assignmentsData !== 'undefined' && Array.isArray(assignmentsData)) {
                    matchedAssig = assignmentsData.find(a => 
                        (st.batch_subject_id && a.id == st.batch_subject_id) ||
                        (a.subject_code === st.subject_code && (!a.classroom_id || a.classroom_id === st.classroom_id))
                    );
                }

                const batchSubId = st.batch_subject_id || (matchedAssig ? matchedAssig.id : '');

                // For Physical Instructor: Dedicated clean mobile card strictly for Attendance
                const isPhysicalUser = @json($isPhysicalInstructor);
                const isHpSlot = isPhysicalUser || (st.subject_code && String(st.subject_code).includes('1009')) || ((st.subject_name || '').toLowerCase().includes('health') && (st.subject_name || '').toLowerCase().includes('physical'));

                if (isPhysicalUser && isHpSlot) {
                    html += `
                        <div style="
                            background: linear-gradient(135deg, #0f172a 0%, #111827 100%);
                            border: 1px solid rgba(255,255,255,0.10);
                            border-left: 4px solid #06b6d4;
                            border-radius: 14px;
                            margin-bottom: 10px;
                            overflow: hidden;
                            box-shadow: 0 2px 12px rgba(0,0,0,0.35);
                        ">
                            <!-- Top info row -->
                            <div style="padding: 12px 14px 10px 14px;">
                                <!-- Period + Type badges -->
                                <div style="display:flex; align-items:center; gap:6px; margin-bottom:7px; flex-wrap:wrap;">
                                    <span style="
                                        background: rgba(6,182,212,0.20);
                                        color: #ffffff;
                                        border: 1px solid rgba(6,182,212,0.40);
                                        border-radius: 20px;
                                        font-size: 1.05rem;
                                        font-weight: 900;
                                        padding: 3px 12px;
                                        letter-spacing: 0.5px;
                                        text-transform: uppercase;
                                        font-family: monospace;
                                    ">${periodText}</span>
                                    <span style="
                                        background: rgba(6,182,212,0.15);
                                        color: #38bdf8;
                                        border: 1px solid rgba(6,182,212,0.3);
                                        border-radius: 20px;
                                        font-size: 0.65rem;
                                        font-weight: 700;
                                        padding: 2px 8px;
                                        letter-spacing: 0.3px;
                                    "><i class="fa-solid fa-person-running"></i> Physical Education</span>
                                </div>
                                <!-- Subject code + Classroom ID -->
                                <div style="display:flex; align-items:baseline; gap:8px; margin-bottom:4px;">
                                    <span style="font-size:0.78rem; font-weight:700; color:#cbd5e1; font-family:monospace; letter-spacing:0.5px; background:rgba(255,255,255,0.06); border:1px solid rgba(255,255,255,0.1); border-radius:6px; padding:1px 7px;">${st.subject_code}</span>
                                    <span style="font-size:0.75rem; font-weight:700; color:#38bdf8; font-family:monospace; background:rgba(56,189,248,0.1); border:1px solid rgba(56,189,248,0.25); border-radius:6px; padding:1px 7px;">${st.classroom_id}</span>
                                </div>
                                <!-- Subject name -->
                                <div style="font-size:0.84rem; color:#ffffff; font-weight:700; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">${st.subject_name || 'Health & Physical Education'}</div>
                            </div>
                            <!-- Action buttons row: Strictly for Attendance -->
                            <div style="
                                display:flex;
                                gap:8px;
                                padding: 9px 14px 11px 14px;
                                border-top: 1px solid rgba(255,255,255,0.07);
                                background: rgba(0,0,0,0.15);
                            ">
                                <button onclick="openClassAttendanceModal('${batchSubId}', '${periodArg}', '${st.subject_code}', '${st.classroom_id}', '${(st.subject_name || '').replace(/'/g, "\\'")}')"
                                    style="
                                        flex:1;
                                        background: linear-gradient(135deg,#0891b2,#3b82f6);
                                        color:#fff;
                                        border:none;
                                        border-radius:10px;
                                        font-size:0.78rem;
                                        font-weight:800;
                                        padding:9px 0;
                                        cursor:pointer;
                                        display:flex;
                                        align-items:center;
                                        justify-content:center;
                                        gap:6px;
                                        box-shadow: 0 2px 8px rgba(6,182,212,0.25);
                                    ">
                                    <i class="fa-solid fa-clipboard-user"></i> Mark Attendance
                                </button>
                            </div>
                        </div>
                    `;
                    return;
                }

                // Detect R2021 practical/lab subjects — show Virtual Lab button only for these
                let subTypeLower = (st.subject_type || (matchedAssig ? matchedAssig.subject_type : '') || '').toLowerCase();
                let revCode = (st.syllabus_revision_code || (matchedAssig ? matchedAssig.syllabus_revision_code : '') || '').toUpperCase();

                const isAu3055Theory = (String(batchSubId) === '110' || (String(st.subject_code || (matchedAssig ? matchedAssig.subject_code : '')).includes('3055')));
                const isPracticalSlot = !isAu3055Theory && (st.is_practical || (matchedAssig && matchedAssig.is_practical) ||
                    subTypeLower.includes('lab') || subTypeLower.includes('practical') || subTypeLower.includes('practicum') || subTypeLower.includes('drawing') || subTypeLower.includes('workshop'));

                const isR21Practical = batchSubId &&
                    isPracticalSlot &&
                    !subTypeLower.includes('theory') &&
                    (revCode.includes('2021') || revCode.includes('R21') || revCode.includes('REV2021')) &&
                    !revCode.includes('2026') && !revCode.includes('R26');

                const isR26Practical = batchSubId &&
                    isPracticalSlot &&
                    !subTypeLower.includes('theory') &&
                    (revCode.includes('2026') || revCode.includes('R26') || revCode.includes('REV2026') || String(batchId || '').includes('2026'));
                
                const sNameLower = (st.subject_name || (matchedAssig ? matchedAssig.subject_name : '')).toLowerCase();
                const sCodeStr = String(st.subject_code || (matchedAssig ? matchedAssig.subject_code : ''));
                const isMachineShop = sCodeStr.includes('5027') || sNameLower.includes('machine shop') || sNameLower.includes('shop practice');
                const isWorkshop = isPracticalSlot && !isMachineShop && (
                    sNameLower.includes('workshop') ||
                    ['3027','3038'].includes(sCodeStr) ||
                    subTypeLower.includes('workshop')
                );

                const virtualLabBtn = isR21Practical ? (
                    isWorkshop ? `
                            <button onclick="openMobileWorkshop('${batchSubId}')"
                                style="
                                    flex:1;
                                    background: linear-gradient(135deg,#0284c7,#0d9488);
                                    color:#fff;
                                    border:none;
                                    border-radius:10px;
                                    font-size:0.76rem;
                                    font-weight:800;
                                    padding:8px 0;
                                    cursor:pointer;
                                    display:flex;
                                    align-items:center;
                                    justify-content:center;
                                    gap:5px;
                                    box-shadow: 0 2px 8px rgba(6,182,212,0.35);
                                ">
                                <i class="fa-solid fa-wrench"></i> Virtual Workshop
                            </button>` : `
                            <button onclick="openMobileVirtualLab('${batchSubId}')"
                                style="
                                    flex:1;
                                    background: linear-gradient(135deg,#7c3aed,#a855f7);
                                    color:#fff;
                                    border:none;
                                    border-radius:10px;
                                    font-size:0.76rem;
                                    font-weight:800;
                                    padding:8px 0;
                                    cursor:pointer;
                                    display:flex;
                                    align-items:center;
                                    justify-content:center;
                                    gap:5px;
                                    box-shadow: 0 2px 8px rgba(168,85,247,0.3);
                                ">
                                <i class="fa-solid fa-flask"></i> Virtual Lab
                            </button>`
                ) : (isR26Practical ? `
                            <button onclick="openMobileVirtualLab('${batchSubId}', true)"
                                style="
                                    flex:1;
                                    background: linear-gradient(135deg,#06b6d4,#3b82f6);
                                    color:#fff;
                                    border:none;
                                    border-radius:10px;
                                    font-size:0.76rem;
                                    font-weight:800;
                                    padding:8px 0;
                                    cursor:pointer;
                                    display:flex;
                                    align-items:center;
                                    justify-content:center;
                                    gap:5px;
                                    box-shadow: 0 2px 8px rgba(6,182,212,0.3);
                                ">
                                <i class="fa-solid fa-flask"></i> Virtual Lab
                            </button>` : '');

                const progressSection = hasProgress ? `
                            <div style="margin-top:10px;">
                                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:5px;">
                                    <span style="font-size:0.67rem; color:#64748b; font-weight:600; text-transform:uppercase; letter-spacing:0.5px;">${isPracticalSlot ? 'Experiments' : 'Topics Covered'}</span>
                                    <span style="
                                        background: ${isPracticalSlot ? 'rgba(168,85,247,0.2)' : 'rgba(6,182,212,0.15)'};
                                        color: ${isPracticalSlot ? '#c084fc' : '#22d3ee'};
                                        border-radius: 20px;
                                        font-size: 0.68rem;
                                        font-weight: 800;
                                        padding: 1px 8px;
                                        font-family: monospace;
                                    ">${st.completed_lesson_plans}/${st.total_lesson_plans} &nbsp;·&nbsp; ${st.progress_percent}%</span>
                                </div>
                                <div style="height:6px; background:rgba(255,255,255,0.08); border-radius:99px; overflow:hidden;">
                                    <div style="
                                        height:100%;
                                        width:${st.progress_percent}%;
                                        background: ${isPracticalSlot ? 'linear-gradient(90deg,#7c3aed,#a855f7,#c084fc)' : 'linear-gradient(90deg,#0891b2,#06b6d4,#38bdf8)'};
                                        border-radius:99px;
                                        transition: width 0.5s ease;
                                    "></div>
                                </div>
                            </div>` : '';

                html += `
                    <div style="
                        background: linear-gradient(135deg, #0f172a 0%, #111827 100%);
                        border: 1px solid rgba(255,255,255,0.10);
                        border-left: 4px solid ${isPracticalSlot ? '#a855f7' : '#06b6d4'};
                        border-radius: 14px;
                        margin-bottom: 10px;
                        overflow: hidden;
                        box-shadow: 0 2px 12px rgba(0,0,0,0.35);
                    ">
                        <!-- Top info row -->
                        <div style="padding: 12px 14px 10px 14px;">
                            <!-- Period + Type badges -->
                            <div style="display:flex; align-items:center; gap:6px; margin-bottom:7px; flex-wrap:wrap;">
                                <span style="
                                    background: rgba(6,182,212,0.20);
                                    color: #ffffff;
                                    border: 1px solid rgba(6,182,212,0.40);
                                    border-radius: 20px;
                                    font-size: 1.05rem;
                                    font-weight: 900;
                                    padding: 3px 12px;
                                    letter-spacing: 0.5px;
                                    text-transform: uppercase;
                                    font-family: monospace;
                                ">${periodText}</span>
                                <span style="
                                    background: ${isPracticalSlot ? 'rgba(124,58,237,0.25)' : 'rgba(30,41,59,0.8)'};
                                    color: ${isPracticalSlot ? '#e9d5ff' : '#94a3b8'};
                                    border: 1px solid ${isPracticalSlot ? 'rgba(167,139,250,0.4)' : 'rgba(255,255,255,0.1)'};
                                    border-radius: 20px;
                                    font-size: 0.65rem;
                                    font-weight: 700;
                                    padding: 2px 8px;
                                    letter-spacing: 0.3px;
                                ">${isPracticalSlot ? '⚗ Practical' : '📘 Theory'}</span>
                            </div>
                            <!-- Subject code + Classroom ID -->
                            <div style="display:flex; align-items:baseline; gap:8px; margin-bottom:4px;">
                                <span style="font-size:0.78rem; font-weight:700; color:#cbd5e1; font-family:monospace; letter-spacing:0.5px; background:rgba(255,255,255,0.06); border:1px solid rgba(255,255,255,0.1); border-radius:6px; padding:1px 7px;">${st.subject_code}</span>
                                <span style="font-size:0.75rem; font-weight:700; color:#38bdf8; font-family:monospace; background:rgba(56,189,248,0.1); border:1px solid rgba(56,189,248,0.25); border-radius:6px; padding:1px 7px;">${st.classroom_id}</span>
                            </div>
                            <!-- Subject name -->
                            <div style="font-size:0.84rem; color:#ffffff; font-weight:700; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">${st.subject_name || ''}</div>
                            ${progressSection}
                        </div>
                        <!-- Action buttons row -->
                        <div style="
                            display:flex;
                            gap:8px;
                            padding: 9px 14px 11px 14px;
                            border-top: 1px solid rgba(255,255,255,0.07);
                            background: rgba(0,0,0,0.15);
                        ">
                            <button onclick="openClassAttendanceModal('${batchSubId}', '${periodArg}', '${st.subject_code}', '${st.classroom_id}', '${(st.subject_name || '').replace(/'/g, "\\'")}')"
                                style="
                                    flex:1;
                                    background: linear-gradient(135deg,#0891b2,#3b82f6);
                                    color:#fff;
                                    border:none;
                                    border-radius:10px;
                                    font-size:0.76rem;
                                    font-weight:800;
                                    padding:8px 0;
                                    cursor:pointer;
                                    display:flex;
                                    align-items:center;
                                    justify-content:center;
                                    gap:5px;
                                    box-shadow: 0 2px 8px rgba(6,182,212,0.25);
                                ">
                                <i class="fa-solid fa-clipboard-user"></i> Attendance
                            </button>
                            ${virtualLabBtn}
                        </div>
                    </div>`;
            });
            container.innerHTML = html;
        }

        async function selectDayOrder(dayKey) {
            const confirmed = confirm(`Are you sure you want to set the institution-wide Day Order for today to "${dayKey}"?\n\nThis will update timetables for all staff and students across the institution.`);
            if (!confirmed) return;

            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            try {
                const response = await fetch('/api/system/set-day-order', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({ day_order: dayKey })
                });
                const data = await response.json();
                if (data.status === 'SUCCESS') {
                    renderDayOrderView(dayKey);
                    const panel = document.getElementById('dayOrderPickerPanel');
                    if (panel) panel.classList.add('d-none');
                    alert(`Institution-wide Day Order updated to "${dayKey}" for today.`);
                } else {
                    alert('Error updating Day Order: ' + (data.message || 'Server Error'));
                }
            } catch (err) {
                console.error(err);
                alert('Network error updating Day Order.');
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            renderDayOrderView(currentDefaultDayOrder);
            loadMyLeaveHistory();
            loadPendingApprovals();
        });

        function processMobileLeave(leaveId, decision) {
            if (!confirm(`Are you sure you want to set this leave status to ${decision}?`)) return;
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            fetch('/api/mentoring/leave/action', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ leave_id: leaveId, status: decision })
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'SUCCESS') {
                    location.reload();
                } else {
                    alert(data.message || 'Error processing leave request.');
                }
            });
        }

        function updateStaffPassword() {
            const oldPwd = document.getElementById('sOldPwd').value;
            const newPwd = document.getElementById('sNewPwd').value;
            const alertDiv = document.getElementById('staffPwdAlert');

            if (!oldPwd || !newPwd || newPwd.length < 6) {
                alertDiv.className = 'small mb-2 font-bold text-danger';
                alertDiv.innerText = 'Password must be at least 6 characters.';
                alertDiv.classList.remove('d-none');
                return;
            }

            fetch('/api/admin/user/reset-password', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ old_password: oldPwd, new_password: newPwd })
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'SUCCESS') {
                    alertDiv.className = 'small mb-2 font-bold text-success';
                    alertDiv.innerText = 'Password updated successfully!';
                    alertDiv.classList.remove('d-none');
                } else {
                    alertDiv.className = 'small mb-2 font-bold text-danger';
                    alertDiv.innerText = data.message || 'Error updating password.';
                    alertDiv.classList.remove('d-none');
                }
            });
        }

        /* --- Class Log & Attendance Modal Logic --- */
        let currentAttBatchSubjectId = null;
        let currentAttSubjectCode = '';
        let currentAttClassroomId = '';
        let currentAttSubjectName = '';
        let currentAttStudents = [];
        let currentAttSubjectType = '';
        let currentAttViewMode = 'list';
        let isAttAllChecked = true;
        window.attEditingLog = null;
        window.attEditingLogIds = null;

        function getTimetablePeriodsForSubject(batchSubId, subCode, classId) {
            const activeDay = (typeof currentSelectedDay !== 'undefined' && currentSelectedDay) ? currentSelectedDay : currentDefaultDayOrder;
            if (!activeDay || typeof allTimetablesByDay === 'undefined' || !allTimetablesByDay || !allTimetablesByDay[activeDay]) {
                return [];
            }
            const daySlots = allTimetablesByDay[activeDay] || [];
            const matchedSlots = daySlots.filter(s => 
                (batchSubId && s.batch_subject_id == batchSubId) ||
                (subCode && s.subject_code === subCode && (!classId || s.classroom_id === classId))
            );
            const pNums = matchedSlots.map(s => parseInt(s.period)).filter(p => !isNaN(p) && p > 0);
            return [...new Set(pNums)].sort((a, b) => a - b);
        }

        function selectAllTimetablePeriods() {
            const periods = getTimetablePeriodsForSubject(currentAttBatchSubjectId, currentAttSubjectCode, currentAttClassroomId);
            if (periods.length > 0) {
                document.querySelectorAll('input[name="attPeriods"]').forEach(cb => {
                    cb.checked = periods.includes(parseInt(cb.value));
                });
            } else {
                const isLab = currentAttSubjectType && (
                    currentAttSubjectType.toLowerCase().includes('lab') ||
                    currentAttSubjectType.toLowerCase().includes('practical') ||
                    currentAttSubjectType.toLowerCase().includes('practicum')
                );
                document.querySelectorAll('input[name="attPeriods"]').forEach(cb => {
                    const val = parseInt(cb.value);
                    cb.checked = isLab ? [1, 2, 3].includes(val) : (val === 1);
                });
            }
        }

        function cancelEditingLog() {
            window.attEditingLog = null;
            window.attEditingLogIds = null;
            const banner = document.getElementById('attEditingBanner');
            if (banner) banner.classList.add('d-none');

            dismissInlineDeletePrompt();

            // Reset date to today
            const dateInput = document.getElementById('attLogDate');
            if (dateInput) dateInput.value = new Date().toISOString().split('T')[0];

            // Re-select timetable periods
            selectAllTimetablePeriods();

            // Reset topic input and dropdown
            const topicsElem = document.getElementById('attTopicsCovered');
            if (topicsElem) topicsElem.value = '';
            const lpSelect = document.getElementById('attLessonPlanSelect');
            if (lpSelect) lpSelect.value = '';

            // Reset button text
            const allSaveBtns = document.querySelectorAll('.btn-save-att, #btnSaveClassAtt');
            allSaveBtns.forEach(b => {
                b.disabled = false;
                b.innerHTML = '<i class="fa-solid fa-circle-check me-1.5"></i> Save Class Log & Attendance';
                b.style.background = 'linear-gradient(135deg, #06b6d4 0%, #3b82f6 100%)';
            });

            // Mark all students present by default
            currentAttStudents.forEach(s => s.present = true);
            filterAttStudentsByBatch();
        }

        function formatDisplayDate(dateStr) {
            if (!dateStr || dateStr === '-' || dateStr === '—') return '—';
            if (typeof dateStr !== 'string') return String(dateStr);
            const m = dateStr.trim().match(/^(\d{4})-(\d{2})-(\d{2})/);
            if (m) {
                return `${m[3]}-${m[2]}-${m[1]}`;
            }
            const parts = dateStr.split('-');
            if (parts.length === 3 && parts[0].length === 4) {
                return `${parts[2]}-${parts[1]}-${parts[0]}`;
            }
            return dateStr;
        }

        function requestDeleteClassLog(idx) {
            const log = window.attPastLogsCache[idx];
            if (!log) return;

            const slNoDisplay = log.sl_no ? `Log #${log.sl_no}` : `Log #${idx + 1}`;
            const periodText = log.period_display || (log.periods && log.periods.length > 1 ? `Periods ${log.periods.join(', ')}` : `Period ${log.period}`);
            const logIds = log.log_ids || [log.id];

            showInlineDeletePrompt(
                logIds,
                `Delete ${slNoDisplay} on ${formatDisplayDate(log.date)} (${periodText})?`,
                log.topics_covered ? `Topic: "${log.topics_covered}"` : 'Topic: None'
            );
        }

        function requestDeleteEditingLog() {
            if (!window.attEditingLog || !window.attEditingLogIds || window.attEditingLogIds.length === 0) {
                displayAttFeedback("No active log is currently being edited.", true);
                return;
            }

            const log = window.attEditingLog;
            const slNoDisplay = log.sl_no ? `Log #${log.sl_no}` : 'this log';

            showInlineDeletePrompt(
                window.attEditingLogIds,
                `Delete ${slNoDisplay} on ${formatDisplayDate(log.date)}?`,
                log.topics_covered ? `Topic: "${log.topics_covered}"` : 'Topic: None'
            );
        }

        function showInlineDeletePrompt(logIds, mainText, subText) {
            const alertBoxes = document.querySelectorAll('#attModalAlert, #attSaveInlineAlert');
            alertBoxes.forEach(box => {
                box.className = 'alert alert-danger py-2.5 px-3 small font-bold mb-2.5 shadow-sm border border-danger-subtle';
                box.innerHTML = `
                    <div class="d-flex flex-column gap-2">
                        <div class="d-flex align-items-start gap-2">
                            <i class="fa-solid fa-triangle-exclamation text-rose fs-5 flex-shrink-0 mt-0.5" style="color: #fb7185;"></i>
                            <div>
                                <strong class="text-white">${mainText}</strong>
                                <div class="text-slate-300 small mt-0.5">${subText}</div>
                            </div>
                        </div>
                        <div class="d-flex align-items-center justify-content-end gap-2 pt-1 border-top" style="border-top-color: rgba(244, 63, 94, 0.25) !important;">
                            <button type="button" class="btn btn-sm btn-outline-light py-1 px-2.5 font-bold" onclick="dismissInlineDeletePrompt()">
                                Cancel
                            </button>
                            <button type="button" class="btn btn-sm btn-danger py-1 px-3 font-bold shadow-sm" onclick="executeDeleteClassLog(${JSON.stringify(logIds)})">
                                <i class="fa-solid fa-trash-can me-1"></i> Yes, Delete
                            </button>
                        </div>
                    </div>
                `;
                box.classList.remove('d-none');
                box.scrollIntoView({ behavior: 'smooth', block: 'center' });
            });
        }

        function dismissInlineDeletePrompt() {
            document.querySelectorAll('#attModalAlert, #attSaveInlineAlert').forEach(box => box.classList.add('d-none'));
        }

        function executeDeleteClassLog(logIds) {
            if (!currentAttBatchSubjectId || !logIds || logIds.length === 0) return;

            dismissInlineDeletePrompt();

            const csrfTokenMeta = document.querySelector('meta[name="csrf-token"]');
            const csrfToken = csrfTokenMeta ? csrfTokenMeta.getAttribute('content') : '';

            fetch('/api/staff/attendance/delete-log', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({
                    batch_subject_id: currentAttBatchSubjectId,
                    log_ids: logIds
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'SUCCESS') {
                    displayAttFeedback(data.message || 'Log entry deleted successfully.', false);
                    cancelEditingLog();
                    loadClassAttendanceReports();
                } else {
                    displayAttFeedback(data.message || 'Failed to delete log entry.', true);
                }
            })
            .catch(err => {
                console.error(err);
                displayAttFeedback('Network error while deleting log entry.', true);
            });
        }

        window.currentAttExperiments = [];
        window.activeExtraExpSessionLog = null;

        function showExtraExpModal() {
            const modalEl = document.getElementById('addExtraExpModal');
            if (!modalEl) return;
            modalEl.style.display = 'block';
            modalEl.classList.add('show');
            document.body.classList.add('modal-open');
        }

        function closeExtraExpModal() {
            const modalEl = document.getElementById('addExtraExpModal');
            if (modalEl) {
                modalEl.style.display = 'none';
                modalEl.classList.remove('show');
            }
        }

        function openExtraExpPopup(idxOrLogId) {
            let log = null;
            if (typeof idxOrLogId === 'number' && window.attPastLogsCache && window.attPastLogsCache[idxOrLogId]) {
                log = window.attPastLogsCache[idxOrLogId];
            } else if (window.attPastLogsCache && Array.isArray(window.attPastLogsCache)) {
                log = window.attPastLogsCache.find(l => l.id == idxOrLogId || l._originalIdx == idxOrLogId);
            }
            if (!log) {
                console.warn("Log not found for extra exp popup with identifier:", idxOrLogId);
                return;
            }

            window.activeExtraExpSessionLog = log;
            const modalEl = document.getElementById('addExtraExpModal');
            if (!modalEl) return;

            // Display session date and period subtitle
            const subHeader = document.getElementById('extraExpSessionSubHeader');
            if (subHeader) {
                const pText = log.period_display || (log.periods && log.periods.length > 1 ? `Periods ${log.periods.join(', ')}` : `Period ${log.period}`);
                const bText = (log.sub_batch === '1') ? 'Batch 1' : ((log.sub_batch === '2') ? 'Batch 2' : 'Whole Class');
                subHeader.textContent = `${formatDisplayDate(log.date)} • ${pText} • ${bText}`;
            }

            // Clear search and alert
            const searchInput = document.getElementById('extraExpSearchInput');
            if (searchInput) searchInput.value = '';
            const alertBox = document.getElementById('extraExpPopupAlert');
            if (alertBox) {
                alertBox.classList.add('d-none');
                alertBox.textContent = '';
            }

            const container = document.getElementById('extraExpListContainer');
            if (!container) return;

            const renderChecklist = (exps) => {
                if (!exps || exps.length === 0) {
                    container.innerHTML = '<div class="text-center py-4 text-slate-400 font-mono small"><i class="fa-solid fa-circle-exclamation text-amber-400 mb-1 fs-5 d-block"></i>No practical experiments found for this subject.</div>';
                    updateExtraExpPopupCount();
                    showExtraExpModal();
                    return;
                }

                const currentTopicStr = (log.topics_covered || '').trim();
                let html = '';
                exps.forEach(exp => {
                    const expNoStr = String(exp.experiment_no).trim();
                    let isChecked = false;
                    if (currentTopicStr) {
                        const regex = new RegExp('(?:Exp|Experiment|Ex|Expt)\\.?\\s*#?\\s*0*' + expNoStr.replace(/[.*+?^${}()|[\]\\]/g, '\\$&') + '\\b', 'i');
                        if (regex.test(currentTopicStr) || (exp.title && currentTopicStr.toLowerCase().includes(exp.title.toLowerCase().trim()))) {
                            isChecked = true;
                        }
                    }

                    const safeTitle = (exp.title || 'Untitled Experiment').replace(/"/g, '&quot;');
                    const safeTag = (exp.co_tag || '').replace(/"/g, '&quot;');
                    const searchData = (expNoStr + ' ' + (exp.title || '') + ' ' + (exp.co_tag || '')).toLowerCase().replace(/"/g, '&quot;');

                    html += `
                    <label class="extra-exp-item d-flex align-items-start gap-2.5 p-2 rounded-3 border cursor-pointer select-none transition-all" style="background-color: ${isChecked ? 'rgba(6, 182, 212, 0.12)' : 'rgba(15, 23, 42, 0.6)'}; border-color: ${isChecked ? 'rgba(6, 182, 212, 0.45)' : 'rgba(255, 255, 255, 0.08)'} !important;" data-text="${searchData}">
                        <input type="checkbox" class="form-check-input mt-0.5 extra-exp-checkbox" value="${exp.id}" data-exp-no="${exp.experiment_no}" data-title="${safeTitle}" ${isChecked ? 'checked' : ''} onchange="onExtraExpCheckboxChange(this)" style="cursor: pointer; width: 1.15em; height: 1.15em; border-color: rgba(6, 182, 212, 0.5);">
                        <div class="flex-grow-1" style="line-height: 1.25;">
                            <div class="d-flex align-items-center justify-content-between gap-1 mb-0.5">
                                <span class="badge font-mono fw-black px-1.5 py-0.5" style="background-color: #06b6d4 !important; color: #0f172a !important; font-size: 0.68rem;">Exp ${exp.experiment_no}</span>
                                ${exp.co_tag ? `<span class="badge bg-slate-800 text-slate-400 font-mono" style="font-size: 0.65rem;">${safeTag}</span>` : ''}
                            </div>
                            <div class="text-white fw-bold" style="font-size: 0.78rem;">${exp.title || 'Untitled Experiment'}</div>
                        </div>
                    </label>`;
                });

                container.innerHTML = html;
                updateExtraExpPopupCount();
                showExtraExpModal();
            };

            const exps = window.currentAttExperiments || [];
            if (exps.length > 0) {
                renderChecklist(exps);
            } else if (currentAttBatchSubjectId) {
                container.innerHTML = '<div class="text-center py-4 text-cyan"><i class="fa-solid fa-spinner fa-spin fs-4 mb-2"></i><div>Loading experiments...</div></div>';
                showExtraExpModal();
                fetch(`/api/staff/attendance/subjects/${currentAttBatchSubjectId}/details`)
                    .then(r => r.json())
                    .then(d => {
                        if (d.status === 'SUCCESS' && d.experiments && d.experiments.length > 0) {
                            window.currentAttExperiments = d.experiments;
                            renderChecklist(d.experiments);
                        } else {
                            renderChecklist([]);
                        }
                    })
                    .catch(err => {
                        console.error("Error fetching experiments for popup:", err);
                        renderChecklist([]);
                    });
            } else {
                renderChecklist([]);
            }
        }

        function onExtraExpCheckboxChange(chk) {
            const label = chk.closest('.extra-exp-item');
            if (label) {
                if (chk.checked) {
                    label.style.backgroundColor = 'rgba(6, 182, 212, 0.12)';
                    label.style.borderColor = 'rgba(6, 182, 212, 0.45)';
                } else {
                    label.style.backgroundColor = 'rgba(15, 23, 42, 0.6)';
                    label.style.borderColor = 'rgba(255, 255, 255, 0.08)';
                }
            }
            updateExtraExpPopupCount();
        }

        function updateExtraExpPopupCount() {
            const checked = document.querySelectorAll('.extra-exp-checkbox:checked');
            const badge = document.getElementById('extraExpCountBadge');
            if (badge) {
                badge.textContent = `${checked.length} Selected`;
            }
        }

        function filterExtraExpPopupList() {
            const query = (document.getElementById('extraExpSearchInput')?.value || '').trim().toLowerCase();
            const items = document.querySelectorAll('.extra-exp-item');
            items.forEach(item => {
                const text = item.getAttribute('data-text') || '';
                if (!query || text.includes(query)) {
                    item.classList.remove('d-none');
                } else {
                    item.classList.add('d-none');
                }
            });
        }

        function saveExtraExperimentsFromPopup() {
            if (!window.activeExtraExpSessionLog || !currentAttBatchSubjectId) {
                alert("No active session selected.");
                return;
            }

            const log = window.activeExtraExpSessionLog;
            const checkedBoxes = Array.from(document.querySelectorAll('.extra-exp-checkbox:checked'));
            const alertBox = document.getElementById('extraExpPopupAlert');

            if (checkedBoxes.length === 0) {
                if (alertBox) {
                    alertBox.textContent = 'Please check at least one experiment.';
                    alertBox.classList.remove('d-none');
                }
                return;
            }

            if (alertBox) alertBox.classList.add('d-none');

            const btn = document.getElementById('btnSaveExtraExpPopup');
            if (btn) {
                btn.disabled = true;
                btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-1.5"></i> Saving Experiments...';
            }

            // Build consolidated topics string for the selected experiments
            const selectedExpIds = [];
            const topicsList = [];
            checkedBoxes.forEach(chk => {
                const id = parseInt(chk.value);
                const expNo = chk.dataset.expNo;
                const title = chk.dataset.title;
                if (!isNaN(id)) selectedExpIds.push(id);
                topicsList.push(`Exp ${expNo}: ${title}`);
            });

            const combinedTopics = topicsList.join(' & ');

            // Periods array
            const pArr = (log.periods && log.periods.length > 0)
                ? log.periods
                : String(log.period).split(',').map(p => parseInt(p.trim())).filter(p => !isNaN(p));

            // Parse present & absent students from existing session log
            let presentArr = [];
            let absentArr = [];
            try {
                presentArr = typeof log.present_students === 'string' ? JSON.parse(log.present_students || '[]') : (log.present_students || []);
                absentArr = typeof log.absent_students === 'string' ? JSON.parse(log.absent_students || '[]') : (log.absent_students || []);
            } catch (e) {
                presentArr = [];
                absentArr = [];
            }

            const csrfTokenMeta = document.querySelector('meta[name="csrf-token"]');
            const csrfToken = csrfTokenMeta ? csrfTokenMeta.getAttribute('content') : '';

            // Update existing log IDs if available so it updates current session record directly
            const logIds = log.log_ids || [log.id];

            fetch('/api/staff/attendance/save', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({
                    batch_subject_id: currentAttBatchSubjectId,
                    date: log.date,
                    periods: pArr,
                    log_ids: logIds,
                    practical_experiment_id: selectedExpIds[0] || null,
                    practical_experiment_ids: selectedExpIds,
                    topics_covered: combinedTopics,
                    present_students: presentArr,
                    absent_students: absentArr,
                    sub_batch: log.sub_batch || 'Whole',
                    is_additional_log: false
                })
            })
            .then(res => {
                if (!res.ok) {
                    return res.json().then(errData => {
                        throw new Error(errData.message || `Server returned status ${res.status}`);
                    }).catch(() => {
                        throw new Error(`HTTP error ${res.status}: ${res.statusText}`);
                    });
                }
                return res.json();
            })
            .then(data => {
                if (btn) {
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fa-solid fa-circle-check me-1.5"></i> Save Selected Experiments';
                }

                if (data.status === 'SUCCESS') {
                    // Close popup modal
                    closeExtraExpModal();

                    // Refresh past logs in background instantly to show stacked experiments
                    loadClassAttendanceReports();
                } else {
                    if (alertBox) {
                        alertBox.textContent = data.message || 'Failed to update experiments.';
                        alertBox.classList.remove('d-none');
                    }
                }
            })
            .catch(err => {
                console.error(err);
                if (btn) {
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fa-solid fa-circle-check me-1.5"></i> Save Selected Experiments';
                }
                if (alertBox) {
                    alertBox.textContent = err.message || 'Error updating experiments.';
                    alertBox.classList.remove('d-none');
                }
            });
        }

        function addAnotherExperimentToSession(idx) {
            openExtraExpPopup(idx);
        }

        function openClassAttendanceModal(batchSubjectId, period, subjectCode, classroomId, subjectName) {
            if (!batchSubjectId) {
                const assignmentsData = @json($assignments);
                const found = assignmentsData.find(a => a.subject_code === subjectCode && a.classroom_id === classroomId);
                if (found) {
                    batchSubjectId = found.id;
                    if (!subjectName) subjectName = found.subject_name;
                }
            }

            if (!batchSubjectId) {
                alert("Subject assignment record not found for attendance marking.");
                return;
            }

            currentAttBatchSubjectId = batchSubjectId;
            currentAttSubjectCode = subjectCode || '';
            currentAttClassroomId = classroomId || '';
            currentAttSubjectName = subjectName || '';
            window.attEditingLog = null;
            window.attEditingLogIds = null;
            window.isAddingAdditionalExperiment = false;
            window.mobileSessionAttendanceLoaded = false;
            dismissInlineDeletePrompt();

            const modal = document.getElementById('classAttendanceModal');
            const alertBox = document.getElementById('attModalAlert');
            if (alertBox) alertBox.classList.add('d-none');
            const editBanner = document.getElementById('attEditingBanner');
            if (editBanner) editBanner.classList.add('d-none');
            const addBanner = document.getElementById('attAdditionalExpBanner');
            if (addBanner) addBanner.classList.add('d-none');

            document.getElementById('attSubjectConfirmCode').textContent = subjectCode || 'Class';
            document.getElementById('attSubjectConfirmName').textContent = subjectName ? ` - ${subjectName}` : '';
            document.getElementById('attBatchConfirmCode').textContent = classroomId || 'Active Batch';

            const isPhysical = @json($isPhysicalInstructor) || (subjectCode && String(subjectCode).includes('1009')) || ((subjectName || '').toLowerCase().includes('health') && (subjectName || '').toLowerCase().includes('physical'));
            const headerIcon = document.getElementById('attHeaderIcon');
            if (headerIcon) {
                if (isPhysical) {
                    headerIcon.className = 'fa-solid fa-person-running text-cyan fs-6 flex-shrink-0';
                } else {
                    headerIcon.className = 'fa-solid fa-book-open text-cyan fs-6 flex-shrink-0';
                }
            }
            const saveBtn = document.getElementById('btnSaveClassAtt');
            if (saveBtn) {
                saveBtn.style.background = 'linear-gradient(135deg, #06b6d4 0%, #3b82f6 100%)';
                saveBtn.innerHTML = '<i class="fa-solid fa-circle-check me-1.5"></i> Save Class Log & Attendance';
            }

            // Always select ALL periods as per the timetable on attendance entry
            let periodsToSelect = [];
            const schedPeriods = getTimetablePeriodsForSubject(batchSubjectId, subjectCode, classroomId);
            if (schedPeriods.length > 0) {
                periodsToSelect = schedPeriods;
            } else if (period) {
                periodsToSelect = String(period).split(',').map(p => parseInt(p.trim())).filter(p => !isNaN(p) && p > 0);
            } else {
                periodsToSelect = [1];
            }

            document.querySelectorAll('input[name="attPeriods"]').forEach(cb => {
                cb.checked = periodsToSelect.includes(parseInt(cb.value));
            });

            // Immediate UI reset to prevent data bleeding between subjects
            const resetNextPointer = document.getElementById('attNextLogPointer');
            if (resetNextPointer) {
                resetNextPointer.textContent = 'Next Entry: #0';
                resetNextPointer.style.backgroundColor = '#06b6d4';
                resetNextPointer.style.color = '#0f172a';
            }
            const resetLpSelect = document.getElementById('attLessonPlanSelect');
            if (resetLpSelect) {
                resetLpSelect.innerHTML = '<option value="">-- Manual Entry --</option>';
                resetLpSelect.value = '';
            }
            const resetTopics = document.getElementById('attTopicsCovered');
            if (resetTopics) resetTopics.value = '';

            switchAttModalTab('take');

            fetch(`/api/staff/attendance/subjects/${batchSubjectId}/details`)
                .then(res => res.json())
                .then(data => {
                    if (data.status === 'SUCCESS') {
                        currentAttStudents = (data.students || []).map(s => ({ ...s, present: true }));
                        window.currentAttExperiments = data.experiments || [];
                        currentAttSubjectType = data.subject_type || 'Theory';
                        const badgeElem = document.getElementById('attSubjectTypeBadge');
                        if (badgeElem) badgeElem.textContent = currentAttSubjectType;

                        // Set Serial Number Tracker Pointer
                        const nextSlNo = typeof data.next_log_sl_no !== 'undefined' ? data.next_log_sl_no : 0;
                        const nextPointer = document.getElementById('attNextLogPointer');
                        if (nextPointer) {
                            nextPointer.textContent = `Next Entry: #${nextSlNo}`;
                            nextPointer.style.backgroundColor = '#06b6d4';
                            nextPointer.style.color = '#0f172a';
                        }

                        // Autofill current date by default in attendance date picker
                        const dateInput = document.getElementById('attLogDate');
                        if (dateInput) {
                            dateInput.value = new Date().toISOString().split('T')[0];
                        }

                        const isPracticum = Boolean(data.is_practicum || (currentAttSubjectType && currentAttSubjectType.toLowerCase().includes('practicum')));
                        const hasExperiments = (data.experiments && data.experiments.length > 0);
                        const isAu3055Theory = (String(batchSubjectId) === '110' || (String(currentAttSubjectCode || '').includes('3055') && (String(currentAttClassroomId || '').includes('AU') || (String(currentAttSubjectName || '').toLowerCase().includes('automobile')))));
                        const isPureLab = !isAu3055Theory && !isPracticum && (hasExperiments || (currentAttSubjectType && (
                            currentAttSubjectType.toLowerCase().includes('lab') ||
                            currentAttSubjectType.toLowerCase().includes('practical') ||
                            currentAttSubjectType.toLowerCase().includes('drawing') ||
                            currentAttSubjectType.toLowerCase().includes('workshop')
                        )));
                        const isLab = isPureLab || isPracticum;
                        window.isCurrentAttPracticum = isPracticum;

                        let revCode = (data.syllabus_revision_code || currentAttRevCode || '').toUpperCase();
                        if (!revCode && typeof assignmentsData !== 'undefined' && Array.isArray(assignmentsData)) {
                            const matched = assignmentsData.find(a => a.id == batchSubjectId || (a.subject_code === currentAttSubjectCode && a.classroom_id === currentAttClassroomId));
                            if (matched && matched.syllabus_revision_code) {
                                revCode = matched.syllabus_revision_code.toUpperCase();
                            }
                        }
                        const isR2021 = (revCode.includes('2021') || revCode.includes('R21') || revCode.includes('REV2021')) && !revCode.includes('2026') && !revCode.includes('R26');
                        window.isCurrentAttR21Lab = isR2021 && isLab;

                        const subBatchBox = document.getElementById('attSubBatchBox');
                        if (isLab) {
                            subBatchBox.classList.remove('d-none');
                            const bSummary = data.batch_split_summary;
                            if (data.lab_batch_mode === 'full') {
                                document.getElementById('sb1Label').textContent = 'Batch 1';
                                document.getElementById('sb2Label').textContent = 'Batch 2';
                                document.getElementById('sbWhole').checked = true;
                            } else if (bSummary && bSummary.b1_range && bSummary.b2_range) {
                                document.getElementById('sb1Label').textContent = `Batch 1 (${bSummary.b1_range})`;
                                document.getElementById('sb2Label').textContent = `Batch 2 (${bSummary.b2_range})`;
                            } else {
                                const half = Math.ceil(currentAttStudents.length / 2);
                                document.getElementById('sb1Label').textContent = `Batch 1 (1-${half})`;
                                document.getElementById('sb2Label').textContent = `Batch 2 (${half + 1}+)`;
                            }
                        } else {
                            subBatchBox.classList.add('d-none');
                            document.getElementById('sbWhole').checked = true;
                        }

                        const lblText = document.getElementById('attTopicLabelText');
                        const lblIcon = document.getElementById('attTopicLabelIcon');
                        const lpSelect = document.getElementById('attLessonPlanSelect');
                        lpSelect.innerHTML = '<option value="">-- Manual Entry --</option>';

                        if (isPracticum) {
                            if (lblText) lblText.textContent = 'Lesson Plan Topic (Theory & Lab)';
                            if (lblIcon) lblIcon.className = 'fa-solid fa-book-bookmark text-cyan';
                            if (lpSelect) {
                                lpSelect.classList.remove('d-none');
                                lpSelect.style.fontSize = '0.72rem';
                                lpSelect.style.padding = '4px 8px';
                            }

                            (data.lesson_plans || []).forEach((lp, idx) => {
                                const opt = document.createElement('option');
                                opt.value = lp.id;
                                let rawTopic = lp.topic_content || '';
                                opt.dataset.topic = rawTopic;
                                let displayTopic = rawTopic.length > 44 ? rawTopic.substring(0, 41) + '...' : rawTopic;
                                const hrNo = lp.day_no ? lp.day_no : (idx + 1);
                                const modeStr = (lp.mode || '').toLowerCase();
                                let modePrefix = '';
                                if (modeStr.includes('lab') || modeStr.includes('practical') || modeStr === 'p') {
                                    modePrefix = '[Lab]';
                                } else if (modeStr.includes('theory') || modeStr.includes('lecture') || modeStr === 'l') {
                                    modePrefix = '[Theory]';
                                }
                                opt.textContent = `#${hrNo} ${modePrefix} [${lp.co_id || 'CO'}] ${displayTopic}`;
                                opt.title = `Hour #${hrNo} ${modePrefix} [${lp.co_id || ''}] ${rawTopic}`;
                                lpSelect.appendChild(opt);
                            });
                        } else if (isPureLab && hasExperiments) {
                            if (lblText) lblText.textContent = 'Experiment Number';
                            if (lblIcon) lblIcon.className = 'fa-solid fa-flask text-cyan';

                            (data.experiments || []).forEach((exp, idx) => {
                                const opt = document.createElement('option');
                                opt.value = 'exp_' + exp.id;
                                opt.dataset.isExp = '1';
                                opt.dataset.expId = exp.id;
                                opt.dataset.expNo = exp.experiment_no;
                                opt.dataset.conductedDate = exp.conducted_date || '';
                                const fullTopic = `Exp ${exp.experiment_no}: ${exp.title}`;
                                opt.dataset.topic = fullTopic;
                                let maxLen = window.isCurrentAttR21Lab ? 26 : 38;
                                let displayTitle = exp.title && exp.title.length > maxLen ? exp.title.substring(0, maxLen - 3) + '...' : (exp.title || '');
                                opt.textContent = `Exp ${exp.experiment_no}: ${displayTitle} [${exp.co_tag || 'CO'}]`;
                                if (window.isCurrentAttR21Lab) {
                                    opt.style.fontSize = '0.67rem';
                                }
                                opt.title = fullTopic;
                                lpSelect.appendChild(opt);
                            });

                            if (lpSelect) {
                                lpSelect.classList.remove('d-none');
                                lpSelect.style.fontSize = '0.72rem';
                                lpSelect.style.padding = '4px 8px';
                            }
                        } else {
                            if (lblText) lblText.textContent = 'Syllabus / Lesson Plan Topic';
                            if (lblIcon) lblIcon.className = 'fa-solid fa-book-bookmark text-cyan';
                            if (lpSelect) {
                                lpSelect.classList.remove('d-none');
                                lpSelect.style.fontSize = '0.72rem';
                                lpSelect.style.padding = '4px 8px';
                            }

                            (data.lesson_plans || []).forEach((lp, idx) => {
                                const opt = document.createElement('option');
                                opt.value = lp.id;
                                let rawTopic = lp.topic_content || '';
                                opt.dataset.topic = rawTopic;
                                let displayTopic = rawTopic.length > 48 ? rawTopic.substring(0, 45) + '...' : rawTopic;
                                opt.textContent = `#${idx + 1}. [${lp.co_id || 'CO'}] ${displayTopic} (${lp.status || 'Pending'})`;
                                opt.title = rawTopic;
                                lpSelect.appendChild(opt);
                            });
                        }

                        const topCoveredInput = document.getElementById('attTopicsCovered');
                        if (topCoveredInput) {
                            topCoveredInput.value = '';
                            if (window.isCurrentAttR21Lab) {
                                topCoveredInput.style.fontSize = '0.72rem';
                            } else {
                                topCoveredInput.style.fontSize = '0.78rem';
                            }
                        }

                        filterAttStudentsByBatch();

                        // Auto-check if session attendance is already recorded for today's periods
                        const currentPeriods = Array.from(document.querySelectorAll('input[name="attPeriods"]:checked')).map(cb => parseInt(cb.value));
                        const dateToday = dateInput ? dateInput.value : new Date().toISOString().split('T')[0];
                        const selSb = document.querySelector('input[name="attSubBatch"]:checked');
                        const sbVal = selSb ? selSb.value : 'Whole';

                        if (currentPeriods.length > 0 && batchSubjectId && dateToday) {
                            fetch(`/api/staff/attendance/session-check?batch_subject_id=${batchSubjectId}&date=${dateToday}&periods=${currentPeriods.join(',')}&sub_batch=${sbVal}`)
                                .then(r => r.json())
                                .then(attData => {
                                    if (attData.status === 'SUCCESS' && attData.exists) {
                                        window.mobileSessionAttendanceLoaded = true;
                                        if (alertBox) {
                                            alertBox.className = 'alert alert-info py-2 px-3 small rounded-3 mb-3 d-flex align-items-center gap-2';
                                            alertBox.innerHTML = `<i class="fa-solid fa-circle-info"></i> Session attendance already recorded and loaded. Additional experiments will be logged without multiplying hours.`;
                                            alertBox.classList.remove('d-none');
                                        }
                                        const presentSet = new Set(attData.present_students || []);
                                        const absentSet = new Set(attData.absent_students || []);
                                        currentAttStudents.forEach(s => {
                                            if (absentSet.has(s.reg_no)) s.present = false;
                                            else if (presentSet.has(s.reg_no)) s.present = true;
                                        });
                                        renderAttList();
                                        renderAttGrid();
                                    } else {
                                        window.mobileSessionAttendanceLoaded = false;
                                    }
                                })
                                .catch(err => console.error("Mobile session att check err:", err));
                        }

                        if (modal) {
                            modal.style.display = 'block';
                            modal.classList.add('show');
                        }
                    } else {
                        alert(data.message || "Failed to load class details.");
                    }
                })
                .catch(err => {
                    console.error(err);
                    alert("Network error fetching class details.");
                });
        }

        function closeClassAttendanceModal() {
            if (window.attAutoCloseTimer) {
                clearTimeout(window.attAutoCloseTimer);
                window.attAutoCloseTimer = null;
            }
            const modal = document.getElementById('classAttendanceModal');
            if (modal) {
                modal.style.display = 'none';
                modal.classList.remove('show');
            }
        }

        function switchAttModalTab(tab) {
            const btnTake = document.getElementById('tabBtnTakeAtt');
            const btnLogs = document.getElementById('tabBtnPastLogs');
            const paneTake = document.getElementById('paneTakeAtt');
            const paneLogs = document.getElementById('panePastLogs');
            const modalBody = document.querySelector('#classAttendanceModal .modal-body');

            if (modalBody) modalBody.scrollTop = 0;

            if (tab === 'take') {
                if (btnTake) btnTake.className = 'nav-link active py-1.5 w-100 rounded-pill text-white fw-bold text-center';
                if (btnLogs) btnLogs.className = 'nav-link py-1.5 w-100 rounded-pill text-secondary fw-bold text-center';
                if (paneTake) paneTake.classList.remove('d-none');
                if (paneLogs) paneLogs.classList.add('d-none');
            } else {
                if (btnLogs) btnLogs.className = 'nav-link active py-1.5 w-100 rounded-pill text-white fw-bold text-center';
                if (btnTake) btnTake.className = 'nav-link py-1.5 w-100 rounded-pill text-secondary fw-bold text-center';
                if (paneLogs) paneLogs.classList.remove('d-none');
                if (paneTake) paneTake.classList.add('d-none');
                loadClassAttendanceReports();
            }
        }

        function onAttLessonPlanChange() {
            const select = document.getElementById('attLessonPlanSelect');
            const selectedOption = select.options[select.selectedIndex];
            const manualInput = document.getElementById('attTopicsCovered');
            
            if (selectedOption && select.value) {
                // If drop-down selected, do not fill same in manual entry field
                if (manualInput) {
                    manualInput.value = '';
                    manualInput.placeholder = 'Selected from dropdown: ' + (selectedOption.dataset.topic || selectedOption.text || '');
                }

                // Autofill date: if experiment has conducted_date, use that; otherwise current date
                const dateInput = document.getElementById('attLogDate');
                if (dateInput) {
                    if (selectedOption.dataset.conductedDate) {
                        dateInput.value = selectedOption.dataset.conductedDate;
                    } else if (!dateInput.value) {
                        dateInput.value = new Date().toISOString().split('T')[0];
                    }
                }
            } else {
                if (manualInput) {
                    manualInput.value = '';
                    manualInput.placeholder = 'Describe topics covered in class today...';
                    manualInput.focus();
                }
            }
        }

        function getFilteredAttStudents() {
            const subBatchBox = document.getElementById('attSubBatchBox');
            if (subBatchBox.classList.contains('d-none')) {
                return currentAttStudents;
            }
            const selected = document.querySelector('input[name="attSubBatch"]:checked');
            const val = selected ? selected.value : 'Whole';
            if (val === 'Whole') return currentAttStudents;

            const hasAssignedBatches = currentAttStudents.some(s => s.lab_batch);
            if (hasAssignedBatches) {
                return currentAttStudents.filter(s => String(s.lab_batch) === String(val));
            }

            const half = Math.ceil(currentAttStudents.length / 2);
            if (val === '1') {
                return currentAttStudents.slice(0, half);
            } else {
                return currentAttStudents.slice(half);
            }
        }

        function filterAttStudentsByBatch() {
            const filtered = getFilteredAttStudents();
            document.getElementById('attStudentCountLabel').textContent = `Students: ${filtered.length}`;
            renderAttRoster();
        }

        function switchAttViewMode(mode) {
            currentAttViewMode = mode;
            const btnList = document.getElementById('btnAttModeList');
            const btnGrid = document.getElementById('btnAttModeGrid');
            const contList = document.getElementById('attModeListContainer');
            const contGrid = document.getElementById('attModeGridContainer');

            if (mode === 'list') {
                btnList.className = 'btn btn-cyan btn-sm py-1.5 px-3 font-extrabold';
                btnGrid.className = 'btn btn-outline-secondary btn-sm py-1.5 px-3 font-extrabold';
                contList.classList.remove('d-none');
                contGrid.classList.add('d-none');
            } else {
                btnGrid.className = 'btn btn-cyan btn-sm py-1.5 px-3 font-extrabold';
                btnList.className = 'btn btn-outline-secondary btn-sm py-1.5 px-3 font-extrabold';
                contGrid.classList.remove('d-none');
                contList.classList.add('d-none');
            }
            renderAttRoster();
        }

        function renderAttRoster() {
            const filtered = getFilteredAttStudents();
            const presentCount = filtered.filter(s => s.present).length;
            const absentCount = filtered.length - presentCount;
            
            const countLabel = document.getElementById('attStudentCountLabel');
            const presText = document.getElementById('attPresentCountText');
            const absText = document.getElementById('attAbsentCountText');
            
            if (countLabel) countLabel.textContent = `Students: ${filtered.length}`;
            if (presText) presText.textContent = `${presentCount} Present`;
            if (absText) absText.textContent = `${absentCount} Absent`;

            if (currentAttViewMode === 'list') {
                const tbody = document.getElementById('attStudentListTbody');
                if (filtered.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="3" class="text-center text-slate-400 py-4 fs-6">No students found.</td></tr>';
                    return;
                }
                let html = '';
                const isR21Lab = !!window.isCurrentAttR21Lab;

                filtered.forEach((s, idx) => {
                    const roll = s.roll_no || (idx + 1);
                    if (isR21Lab) {
                        html += `<tr style="border-bottom: 1px solid rgba(255, 255, 255, 0.06); cursor: pointer;" onclick="toggleAttStudentRowClick('${s.reg_no}', event)">
                            <td class="text-center py-1.5" style="width: 50px;">
                                <span class="badge bg-slate-800 text-cyan border border-slate-700 font-mono px-1.5 py-0.5" style="font-size: 0.70rem; background-color: #1e293b !important; color: #06b6d4 !important;">${roll}</span>
                            </td>
                            <td class="py-1.5">
                                <div class="fw-bold text-white mb-0" style="font-size: 0.80rem; line-height: 1.25;">${s.name}</div>
                                <div class="text-slate-400 font-mono" style="font-size: 0.65rem; color: #94a3b8 !important;">${s.reg_no}</div>
                            </td>
                            <td class="text-center py-1.5" style="width: 75px;">
                                <input type="checkbox" id="chkAtt_${s.reg_no}" onchange="toggleAttStudentPresent('${s.reg_no}', this.checked)" ${s.present ? 'checked' : ''} class="form-check-input" style="width: 20px; height: 20px; cursor: pointer; accent-color: #06b6d4;">
                            </td>
                        </tr>`;
                    } else {
                        html += `<tr style="border-bottom: 1px solid rgba(255, 255, 255, 0.06); cursor: pointer;" onclick="toggleAttStudentRowClick('${s.reg_no}', event)">
                            <td class="text-center py-2.5" style="width: 55px;">
                                <span class="badge bg-slate-800 text-cyan border border-slate-700 font-mono px-2 py-1" style="font-size: 0.82rem; background-color: #1e293b !important; color: #06b6d4 !important;">${roll}</span>
                            </td>
                            <td class="py-2.5">
                                <div class="fw-bold text-white fs-6 mb-0">${s.name}</div>
                                <div class="text-slate-400 font-mono" style="font-size: 0.72rem; color: #94a3b8 !important;">${s.reg_no}</div>
                            </td>
                            <td class="text-center py-2.5" style="width: 85px;">
                                <input type="checkbox" id="chkAtt_${s.reg_no}" onchange="toggleAttStudentPresent('${s.reg_no}', this.checked)" ${s.present ? 'checked' : ''} class="form-check-input" style="width: 24px; height: 24px; cursor: pointer; accent-color: #06b6d4;">
                            </td>
                        </tr>`;
                    }
                });
                tbody.innerHTML = html;
            } else {
                const gridRow = document.getElementById('attStudentGridRow');
                if (filtered.length === 0) {
                    gridRow.innerHTML = '<div class="col-12 text-center text-slate-400 py-4 fs-6">No students found.</div>';
                    return;
                }
                let html = '';
                const isR21Lab = !!window.isCurrentAttR21Lab;

                filtered.forEach((s, idx) => {
                    const roll = s.roll_no || (idx + 1);
                    const btnStyle = s.present
                        ? 'background: rgba(6, 182, 212, 0.20); color: #38bdf8; border: 2px solid rgba(6, 182, 212, 0.6);'
                        : 'background: rgba(244, 63, 94, 0.20); color: #fb7185; border: 2px solid rgba(251, 113, 133, 0.6);';
                    if (isR21Lab) {
                        html += `<div class="col-3 col-sm-2 text-center p-1">
                            <button type="button" onclick="toggleAttStudentGrid('${s.reg_no}')" class="btn w-100 font-black rounded-3 shadow-sm py-1.5 font-mono" style="${btnStyle} font-size: 0.95rem; font-weight: 900; min-height: 42px;">
                                ${roll}
                            </button>
                        </div>`;
                    } else {
                        html += `<div class="col-3 col-sm-2 text-center p-1">
                            <button type="button" onclick="toggleAttStudentGrid('${s.reg_no}')" class="btn w-100 font-black rounded-3 shadow-sm py-2 font-mono" style="${btnStyle} font-size: 1.18rem; font-weight: 900; min-height: 52px;">
                                ${roll}
                            </button>
                        </div>`;
                    }
                });
                gridRow.innerHTML = html;
            }
        }

        function toggleAttStudentRowClick(regNo, event) {
            if (event.target.tagName === 'INPUT' || event.target.tagName === 'LABEL') return;
            const s = currentAttStudents.find(st => st.reg_no === regNo);
            if (s) {
                s.present = !s.present;
                renderAttRoster();
            }
        }

        function toggleAttStudentPresent(regNo, isPresent) {
            const s = currentAttStudents.find(st => st.reg_no === regNo);
            if (s) s.present = isPresent;
        }

        function toggleAttStudentGrid(regNo) {
            const s = currentAttStudents.find(st => st.reg_no === regNo);
            if (s) {
                s.present = !s.present;
                renderAttRoster();
            }
        }

        function toggleAllAttStudents() {
            isAttAllChecked = !isAttAllChecked;
            const filtered = getFilteredAttStudents();
            filtered.forEach(s => s.present = isAttAllChecked);
            document.getElementById('btnAttCheckAll').textContent = isAttAllChecked ? "Mark All Absent" : "Mark All Present";
            renderAttRoster();
        }

        function saveClassAttendance() {
            const dateElem = document.getElementById('attLogDate');
            const date = dateElem ? dateElem.value : '';
            const checkedPeriods = Array.from(document.querySelectorAll('input[name="attPeriods"]:checked')).map(el => parseInt(el.value));
            const lpSelect = document.getElementById('attLessonPlanSelect');
            const selOpt = (lpSelect && lpSelect.selectedIndex >= 0) ? lpSelect.options[lpSelect.selectedIndex] : null;
            const isExp = selOpt && selOpt.dataset.isExp === '1';
            const expId = isExp ? parseInt(selOpt.dataset.expId) : null;
            const lpId = (!isExp && selOpt && selOpt.value) ? selOpt.value : null;
            const topicsElem = document.getElementById('attTopicsCovered');
            const manualTopics = topicsElem ? topicsElem.value.trim() : '';

            let topics = '';
            if (selOpt && selOpt.value) {
                topics = manualTopics || selOpt.dataset.topic || selOpt.title || selOpt.textContent.trim();
            } else {
                topics = manualTopics;
            }

            // Reset field error highlights
            if (topicsElem) {
                topicsElem.style.border = '1px solid rgba(255, 255, 255, 0.15)';
            }

            function displayAttFeedback(msg, isError = true, targetElem = null) {
                const alertBoxes = document.querySelectorAll('#attModalAlert, #attSaveInlineAlert');
                alertBoxes.forEach(box => {
                    box.className = isError 
                        ? 'alert alert-danger py-2 px-3 small font-bold mb-2.5 shadow-sm'
                        : 'alert alert-success py-2 px-3 small font-bold mb-2.5 shadow-sm';
                    box.innerHTML = isError
                        ? `<i class="fa-solid fa-circle-exclamation me-1.5"></i> ${msg}`
                        : `<i class="fa-solid fa-circle-check me-1.5"></i> ${msg}`;
                    box.classList.remove('d-none');
                });

                if (targetElem) {
                    targetElem.style.border = '2px solid #f43f5e';
                    targetElem.focus();
                    targetElem.scrollIntoView({ behavior: 'smooth', block: 'center' });
                } else {
                    const inlineAlert = document.getElementById('attSaveInlineAlert');
                    if (inlineAlert && !isError) {
                        inlineAlert.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    } else {
                        const topAlert = document.getElementById('attModalAlert');
                        if (topAlert) topAlert.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }
                }
            }

            if (!currentAttBatchSubjectId) {
                displayAttFeedback('Invalid subject session. Please close and re-open the class card.', true);
                return;
            }
            if (checkedPeriods.length === 0) {
                const periodsContainer = document.getElementById('attPeriodsContainer');
                displayAttFeedback('Please select at least one Period / Hour (e.g. P1, P2).', true, periodsContainer);
                return;
            }
            if (!topics) {
                displayAttFeedback('Please enter or select the topics covered in class today.', true, (selOpt && !selOpt.value) ? topicsElem : lpSelect);
                return;
            }

            // Hide previous alerts during submit
            document.querySelectorAll('#attModalAlert, #attSaveInlineAlert').forEach(box => box.classList.add('d-none'));

            const present = [];
            const absent = [];
            const filtered = getFilteredAttStudents();
            filtered.forEach(s => {
                if (s.present) present.push(s.reg_no);
                else absent.push(s.reg_no);
            });

            const subBatchBox = document.getElementById('attSubBatchBox');
            const selectedSb = document.querySelector('input[name="attSubBatch"]:checked');
            const subBatchVal = (subBatchBox && !subBatchBox.classList.contains('d-none')) 
                ? (selectedSb ? selectedSb.value : 'Whole') 
                : 'Whole';

            const allSaveBtns = document.querySelectorAll('.btn-save-att, #btnSaveClassAtt');
            allSaveBtns.forEach(b => {
                b.disabled = true;
                b.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-1.5"></i> Saving Attendance...';
            });

            const csrfTokenMeta = document.querySelector('meta[name="csrf-token"]');
            const csrfToken = csrfTokenMeta ? csrfTokenMeta.getAttribute('content') : '';

            const editingLogIds = window.attEditingLogIds || null;

            fetch('/api/staff/attendance/save', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({
                    batch_subject_id: currentAttBatchSubjectId,
                    date: date,
                    periods: checkedPeriods,
                    lesson_plan_id: (lpId && !isNaN(parseInt(lpId))) ? parseInt(lpId) : null,
                    practical_experiment_id: expId,
                    topics_covered: topics,
                    present_students: present,
                    absent_students: absent,
                    sub_batch: subBatchVal,
                    log_ids: editingLogIds,
                    is_additional_log: !!(window.isAddingAdditionalExperiment || window.mobileSessionAttendanceLoaded) && !editingLogIds
                })
            })
            .then(res => {
                if (!res.ok) {
                    return res.json().then(errData => {
                        throw new Error(errData.message || `Server returned status ${res.status}`);
                    }).catch(() => {
                        throw new Error(`HTTP error ${res.status}: ${res.statusText}`);
                    });
                }
                return res.json();
            })
            .then(data => {
                allSaveBtns.forEach(b => {
                    b.disabled = false;
                    b.innerHTML = '<i class="fa-solid fa-circle-check me-1.5"></i> Save Class Log & Attendance';
                    b.style.background = 'linear-gradient(135deg, #06b6d4 0%, #3b82f6 100%)';
                });
                if (data.status === 'SUCCESS') {
                    if (window.attAutoCloseTimer) {
                        clearTimeout(window.attAutoCloseTimer);
                        window.attAutoCloseTimer = null;
                    }

                    // Save session context for quick consecutive experiment logging
                    window.lastSavedSessionContext = {
                        date: date,
                        periods: checkedPeriods,
                        sub_batch: subBatchVal,
                        present_students: present,
                        absent_students: absent
                    };

                    if (window.attEditingLogIds) {
                        window.attEditingLogIds = null;
                        window.attEditingLog = null;
                        const banner = document.getElementById('attEditingBanner');
                        if (banner) banner.classList.add('d-none');
                    }

                    if (window.isAddingAdditionalExperiment) {
                        window.isAddingAdditionalExperiment = false;
                        const addBanner = document.getElementById('attAdditionalExpBanner');
                        if (addBanner) addBanner.classList.add('d-none');
                    }

                    // Display friendly success alert with multi-experiment action
                    const alertBoxes = document.querySelectorAll('#attModalAlert, #attSaveInlineAlert');
                    alertBoxes.forEach(box => {
                        box.className = 'alert alert-success py-2.5 px-3 small font-bold mb-2.5 shadow-sm border border-success-subtle';
                        box.innerHTML = `
                            <div class="d-flex flex-column gap-2">
                                <div class="d-flex align-items-center gap-2">
                                    <i class="fa-solid fa-circle-check text-emerald fs-5 flex-shrink-0" style="color: #34d399;"></i>
                                    <span class="text-white">${data.message || 'Class log and attendance recorded successfully!'}</span>
                                </div>
                                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 pt-1.5 border-top" style="border-top-color: rgba(52, 211, 153, 0.2) !important;">
                                    <button type="button" onclick="conductAnotherExperimentFromSaved()" class="btn btn-sm btn-success py-1 px-3 font-extrabold shadow-sm rounded-pill" style="font-size: 0.76rem; background: linear-gradient(135deg, #10b981 0%, #059669 100%); border: none;">
                                        <i class="fa-solid fa-flask-vial me-1"></i> + Conduct Another Exp (Same Attendance)
                                    </button>
                                    <button type="button" onclick="closeClassAttendanceModal()" class="btn btn-sm btn-outline-light py-1 px-2.5 font-bold rounded-pill" style="font-size: 0.74rem;">
                                        <i class="fa-solid fa-check me-1"></i> Done & Close
                                    </button>
                                </div>
                            </div>
                        `;
                        box.classList.remove('d-none');
                        box.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    });

                    // Set gentle 8s auto-close timer if user does not click anything
                    window.attAutoCloseTimer = setTimeout(() => {
                        closeClassAttendanceModal();
                    }, 8000);
                } else {
                    displayAttFeedback(data.message || 'Failed to save attendance log.', true);
                }
            })
            .catch(err => {
                console.error('Attendance Save Error:', err);
                allSaveBtns.forEach(b => {
                    b.disabled = false;
                    b.innerHTML = '<i class="fa-solid fa-circle-check me-1.5"></i> Save Class Log & Attendance';
                });
                displayAttFeedback(err.message || 'Network error saving class log.', true);
            });
        }

        // Multi-experiment fast attendance re-use
        function loadPreviousSessionAttendance() {
            const dateInput = document.getElementById('attLogDate');
            const dateToday = dateInput ? dateInput.value : new Date().toISOString().split('T')[0];
            const checkedPeriods = Array.from(document.querySelectorAll('input[name="attPeriods"]:checked')).map(cb => parseInt(cb.value));
            const selSb = document.querySelector('input[name="attSubBatch"]:checked');
            const sbVal = selSb ? selSb.value : 'Whole';

            if (!currentAttBatchSubjectId || !dateToday) {
                alert("Please select subject and date first.");
                return;
            }

            const alertBox = document.getElementById('attModalAlert');
            if (alertBox) {
                alertBox.className = 'alert alert-info py-2 px-3 small rounded-3 mb-2.5 d-flex align-items-center gap-2';
                alertBox.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Checking for previous session attendance...';
                alertBox.classList.remove('d-none');
            }

            fetch(`/api/staff/attendance/session-check?batch_subject_id=${currentAttBatchSubjectId}&date=${dateToday}&periods=${checkedPeriods.join(',')}&sub_batch=${sbVal}`)
                .then(r => r.json())
                .then(attData => {
                    if (attData.status === 'SUCCESS' && attData.exists) {
                        window.mobileSessionAttendanceLoaded = true;
                        const presentSet = new Set(attData.present_students || []);
                        const absentSet = new Set(attData.absent_students || []);
                        currentAttStudents.forEach(s => {
                            if (absentSet.has(s.reg_no)) s.present = false;
                            else if (presentSet.has(s.reg_no)) s.present = true;
                        });
                        renderAttList();
                        renderAttGrid();

                        if (alertBox) {
                            alertBox.className = 'alert alert-success py-2 px-3 small rounded-3 mb-2.5 d-flex align-items-center gap-2';
                            alertBox.innerHTML = `<i class="fa-solid fa-circle-check text-success"></i> Previous session attendance loaded (${(attData.present_students || []).length} Present, ${(attData.absent_students || []).length} Absent). Select new Experiment Number and click Save.`;
                            alertBox.classList.remove('d-none');
                        }
                    } else if (window.attPastLogsCache && window.attPastLogsCache.length > 0) {
                        // Fallback: check recent cache on this date
                        const matchLog = window.attPastLogsCache.find(l => l.date === dateToday && (!l.sub_batch || l.sub_batch === sbVal));
                        if (matchLog) {
                            let pArr = [];
                            try {
                                pArr = typeof matchLog.present_students === 'string' ? JSON.parse(matchLog.present_students || '[]') : (matchLog.present_students || []);
                            } catch(e) { pArr = []; }
                            const pSet = new Set(pArr);
                            currentAttStudents.forEach(s => {
                                s.present = pSet.has(s.reg_no);
                            });
                            renderAttList();
                            renderAttGrid();
                            if (alertBox) {
                                alertBox.className = 'alert alert-success py-2 px-3 small rounded-3 mb-2.5 d-flex align-items-center gap-2';
                                alertBox.innerHTML = `<i class="fa-solid fa-circle-check text-success"></i> Previous attendance loaded from Log #${matchLog.sl_no} (${pArr.length} Present). Select new Experiment Number and click Save.`;
                                alertBox.classList.remove('d-none');
                            }
                        } else {
                            if (alertBox) {
                                alertBox.className = 'alert alert-warning py-2 px-3 small rounded-3 mb-2.5 d-flex align-items-center gap-2';
                                alertBox.innerHTML = '<i class="fa-solid fa-circle-exclamation"></i> No previous attendance recorded for this session yet.';
                                alertBox.classList.remove('d-none');
                            }
                        }
                    } else {
                        if (alertBox) {
                            alertBox.className = 'alert alert-warning py-2 px-3 small rounded-3 mb-2.5 d-flex align-items-center gap-2';
                            alertBox.innerHTML = '<i class="fa-solid fa-circle-exclamation"></i> No previous attendance recorded for this session yet.';
                            alertBox.classList.remove('d-none');
                        }
                    }
                })
                .catch(err => {
                    console.error("Previous attendance err:", err);
                    if (alertBox) alertBox.classList.add('d-none');
                });
        }

        window.attPastLogsCache = [];

        function loadClassAttendanceReports() {
            const container = document.getElementById('attPastLogsContainer');
            if (!container || !currentAttBatchSubjectId) return;

            fetch(`/api/staff/attendance/subjects/${currentAttBatchSubjectId}/reports`)
                .then(res => res.json())
                .then(data => {
                    if (data.status === 'SUCCESS' && data.logs && data.logs.length > 0) {
                        window.attPastLogsCache = data.logs;
                        if (data.experiments && Array.isArray(data.experiments)) {
                            window.currentAttExperiments = data.experiments;
                        }

                        // Group logs by date so date is never repeated across cards on the same date
                        const dateGroups = {};
                        data.logs.forEach((log, idx) => {
                            const d = log.date || 'Undated';
                            if (!dateGroups[d]) dateGroups[d] = [];
                            dateGroups[d].push({ ...log, _originalIdx: idx });
                        });

                        let html = '';
                        // Render date groups (already sorted descending by date from backend)
                        for (const [dateStr, logsForDate] of Object.entries(dateGroups)) {
                            let dateDisplay = dateStr;
                            let dayName = '';
                            try {
                                const dObj = new Date(dateStr + 'T00:00:00');
                                if (!isNaN(dObj.getTime())) {
                                    dateDisplay = String(dObj.getDate()).padStart(2, '0') + '-' + String(dObj.getMonth() + 1).padStart(2, '0') + '-' + dObj.getFullYear();
                                    dayName = dObj.toLocaleDateString('en-US', { weekday: 'short' });
                                }
                            } catch(e) {}

                            html += `
                            <div class="mb-3 p-2.5 rounded-3 border" style="background-color: #0b132b !important; border: 1px solid rgba(255, 255, 255, 0.08) !important;">
                                <!-- Common Date Header (DO NOT REPEAT DATE INSIDE CARDS) -->
                                <div class="d-flex align-items-center justify-content-between pb-2 mb-2 border-bottom" style="border-bottom-color: rgba(255, 255, 255, 0.08) !important;">
                                    <div class="d-flex align-items-center gap-2">
                                        <i class="fa-solid fa-calendar-day text-cyan" style="font-size: 0.85rem;"></i>
                                        <span class="text-white fw-black font-mono" style="font-size: 0.86rem; letter-spacing: 0.5px;">${dateDisplay}</span>
                                        ${dayName ? `<span class="badge bg-slate-800 text-slate-400 font-mono" style="font-size: 0.7rem;">${dayName}</span>` : ''}
                                    </div>
                                    <span class="badge bg-slate-800 text-cyan font-mono fw-bold" style="font-size: 0.72rem;">${logsForDate.length} ${logsForDate.length === 1 ? 'Session' : 'Sessions'}</span>
                                </div>

                                <!-- Cards for this date -->
                                <div class="d-flex flex-column gap-2">`;

                            const isR21Lab = !!window.isCurrentAttR21Lab;
                            logsForDate.forEach(log => {
                                const slNoDisplay = log.sl_no ? `Log #${log.sl_no}` : `Log #${log._originalIdx + 1}`;
                                const periodText = log.period_display || (log.periods && log.periods.length > 1 ? `Periods ${log.periods.join(', ')}` : `Period ${log.period}`);
                                const batchText = (log.sub_batch === '1') ? 'Batch 1' : ((log.sub_batch === '2') ? 'Batch 2' : 'Whole Class');
                                const staffName = log.staff_name || log.recorded_by || 'Staff';

                                // Distinguish multi-experiment sessions from exact duplicate errors
                                const sameDateBatchLogs = logsForDate.filter(other => 
                                    other._originalIdx !== log._originalIdx && 
                                    (other.sub_batch === log.sub_batch || other.sub_batch === 'Whole' || log.sub_batch === 'Whole')
                                );
                                const isExactDuplicate = sameDateBatchLogs.some(other => 
                                    (other.topics_covered || '').trim().toLowerCase() === (log.topics_covered || '').trim().toLowerCase()
                                );

                                // Format topics display: if multiple experiments exist separated by '&' or newlines, format as stacked bullet items
                                const rawTopic = (log.topics_covered || 'No topic description').trim();
                                let formattedTopicHtml = '';
                                if (rawTopic.includes(' & ') || rawTopic.includes('\n')) {
                                    const parts = rawTopic.split(/(?:\s+&\s+|\r?\n)/).map(p => p.trim()).filter(Boolean);
                                    formattedTopicHtml = '<div class="d-flex flex-column gap-1 mt-0.5">' + parts.map(p => `<div class="d-flex align-items-baseline gap-1.5"><i class="fa-solid fa-flask text-cyan flex-shrink-0" style="font-size: 0.65rem;"></i><span>${p}</span></div>`).join('') + '</div>';
                                } else {
                                    formattedTopicHtml = `<div>${rawTopic}</div>`;
                                }

                                const isMultiExpSession = !isExactDuplicate && (sameDateBatchLogs.length > 0 || rawTopic.includes(' & ') || rawTopic.includes('\n'));

                                let badgeHtml = '';
                                if (isMultiExpSession) {
                                    badgeHtml = `<span class="badge font-mono fw-bold px-1.5 py-0.5" style="background-color: rgba(16, 185, 129, 0.2) !important; color: #34d399 !important; border: 1px solid rgba(16, 185, 129, 0.4) !important; font-size: 0.65rem;" title="Multiple experiments conducted in this session"><i class="fa-solid fa-layer-group me-1"></i> Multi-Exp</span>`;
                                } else if (isExactDuplicate) {
                                    badgeHtml = `<span class="badge font-mono fw-black px-1.5 py-0.5" style="background-color: rgba(244, 63, 94, 0.2) !important; color: #fb7185 !important; border: 1px solid rgba(244, 63, 94, 0.4) !important; font-size: 0.65rem;" title="Identical duplicate entry recorded"><i class="fa-solid fa-clone me-1"></i> Duplicate</span>`;
                                }

                                if (isR21Lab) {
                                    html += `
                                    <div class="p-2 rounded-2 bg-slate-900 shadow-sm border" style="background-color: #0f172a !important; border: 1px solid rgba(255, 255, 255, 0.06) !important;">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <div class="d-flex align-items-center gap-1 flex-wrap">
                                                <span class="badge font-mono fw-black px-1.5 py-0.5" style="background-color: #06b6d4 !important; color: #0f172a !important; font-size: 0.68rem;">${slNoDisplay}</span>
                                                <span class="badge font-mono fw-bold px-1.5 py-0.5" style="background-color: #1e293b !important; color: #38bdf8 !important; font-size: 0.66rem;">${periodText}</span>
                                                <span class="badge font-mono fw-bold px-1.5 py-0.5" style="background-color: #1e293b !important; color: #f59e0b !important; font-size: 0.66rem;">${batchText}</span>
                                                ${badgeHtml}
                                            </div>
                                            <div class="d-flex align-items-center gap-1 flex-shrink-0">
                                                <button type="button" onclick="openExtraExpPopup(${log._originalIdx})" class="btn btn-sm btn-outline-success py-0.5 px-1.5 font-bold" style="font-size: 0.68rem; border-color: rgba(16, 185, 129, 0.6) !important; color: #34d399 !important;" title="Add another experiment conducted in this session (same attendance)">
                                                    <i class="fa-solid fa-plus me-0.5"></i> + Add Exp
                                                </button>
                                                <button type="button" onclick="editPastClassLog(${log._originalIdx})" class="btn btn-sm btn-outline-cyan py-0.5 px-1.5 font-bold" style="font-size: 0.68rem; border-color: rgba(6, 182, 212, 0.5) !important; color: #06b6d4 !important;">
                                                    <i class="fa-solid fa-pen-to-square me-0.5"></i> Edit
                                                </button>
                                                <button type="button" onclick="requestDeleteClassLog(${log._originalIdx})" class="btn btn-sm btn-outline-danger py-0.5 px-1.5 font-bold" style="font-size: 0.68rem; border-color: rgba(244, 63, 94, 0.45) !important; color: #fb7185 !important;" title="Delete this entry">
                                                    <i class="fa-solid fa-trash-can me-0.5"></i> Delete
                                                </button>
                                            </div>
                                        </div>
                                        <div class="text-white small fw-bold mb-1" style="font-size:0.75rem; line-height: 1.3;">${formattedTopicHtml}</div>
                                        <div class="d-flex justify-content-between align-items-center pt-1 border-top" style="border-top-color: rgba(255, 255, 255, 0.05) !important;">
                                            <small class="text-slate-400 font-mono" style="font-size:0.67rem; color: #94a3b8 !important;">
                                                <i class="fa-solid fa-user-tie me-1 text-slate-500"></i> ${staffName}
                                            </small>
                                            <small class="font-mono fw-bold" style="font-size:0.68rem;">
                                                <span class="text-emerald" style="color: #34d399;">${log.present_count} Present</span> / <span class="text-rose" style="color: #fb7185;">${log.absent_count} Absent</span>
                                            </small>
                                        </div>
                                    </div>`;
                                } else {
                                    html += `
                                    <div class="p-2.5 rounded-2 bg-slate-900 shadow-sm border" style="background-color: #0f172a !important; border: 1px solid rgba(255, 255, 255, 0.06) !important;">
                                        <div class="d-flex justify-content-between align-items-center mb-1.5">
                                            <div class="d-flex align-items-center gap-1.5 flex-wrap">
                                                <span class="badge font-mono fw-black px-2 py-1" style="background-color: #06b6d4 !important; color: #0f172a !important; font-size: 0.74rem;">${slNoDisplay}</span>
                                                <span class="badge font-mono fw-bold px-2 py-1" style="background-color: #1e293b !important; color: #38bdf8 !important; font-size: 0.72rem;">${periodText}</span>
                                                <span class="badge font-mono fw-bold px-2 py-1" style="background-color: #1e293b !important; color: #f59e0b !important; font-size: 0.72rem;">${batchText}</span>
                                                ${badgeHtml}
                                            </div>
                                            <div class="d-flex align-items-center gap-1 flex-shrink-0">
                                                <button type="button" onclick="openExtraExpPopup(${log._originalIdx})" class="btn btn-sm btn-outline-success py-0.5 px-2 font-bold" style="font-size: 0.74rem; border-color: rgba(16, 185, 129, 0.6) !important; color: #34d399 !important;" title="Add another experiment conducted in this session (same attendance)">
                                                    <i class="fa-solid fa-plus me-0.5"></i> + Add Exp
                                                </button>
                                                <button type="button" onclick="editPastClassLog(${log._originalIdx})" class="btn btn-sm btn-outline-cyan py-0.5 px-2 font-bold" style="font-size: 0.74rem; border-color: rgba(6, 182, 212, 0.5) !important; color: #06b6d4 !important;">
                                                    <i class="fa-solid fa-pen-to-square me-1"></i> Edit
                                                </button>
                                                <button type="button" onclick="requestDeleteClassLog(${log._originalIdx})" class="btn btn-sm btn-outline-danger py-0.5 px-2 font-bold" style="font-size: 0.74rem; border-color: rgba(244, 63, 94, 0.45) !important; color: #fb7185 !important;" title="Delete this entry">
                                                    <i class="fa-solid fa-trash-can me-1"></i> Delete
                                                </button>
                                            </div>
                                        </div>
                                        <div class="text-white small fw-bold mb-1" style="font-size:0.83rem; line-height: 1.35;">${formattedTopicHtml}</div>
                                        <div class="d-flex justify-content-between align-items-center pt-1 border-top" style="border-top-color: rgba(255, 255, 255, 0.05) !important;">
                                            <small class="text-slate-400 font-mono" style="font-size:0.72rem; color: #94a3b8 !important;">
                                                <i class="fa-solid fa-user-tie me-1 text-slate-500"></i> ${staffName}
                                            </small>
                                            <small class="font-mono fw-bold" style="font-size:0.74rem;">
                                                <span class="text-emerald" style="color: #34d399;">${log.present_count} Present</span> / <span class="text-rose" style="color: #fb7185;">${log.absent_count} Absent</span>
                                            </small>
                                        </div>
                                    </div>`;
                                }
                            });

                            html += `
                                </div>
                            </div>`;
                        }
                        container.innerHTML = html;
                    } else {
                        container.innerHTML = '<div class="text-center py-4 text-slate-400 small">No past class logs recorded for this subject yet.</div>';
                    }
                })
                .catch(err => {
                    console.error(err);
                    container.innerHTML = '<div class="text-center py-3 text-rose small" style="color: #fb7185;">Error loading class log history.</div>';
                });
        }

        function editPastClassLog(idx) {
            const log = window.attPastLogsCache[idx];
            if (!log) return;

            window.attEditingLog = log;
            window.attEditingLogIds = log.log_ids || [log.id];

            // 1. Set Common Date
            if (log.date) {
                document.getElementById('attLogDate').value = log.date;
            }

            // 2. Set Periods (check all periods for this session, e.g. 1, 2, 3)
            const pArr = (log.periods && log.periods.length > 0) 
                ? log.periods 
                : String(log.period).split(',').map(p => parseInt(p.trim())).filter(p => !isNaN(p));

            document.querySelectorAll('input[name="attPeriods"]').forEach(chk => {
                chk.checked = pArr.includes(parseInt(chk.value));
            });

            // 3. Set Sub-batch (Batch No)
            if (log.sub_batch === '1') {
                const el = document.getElementById('sb1');
                if (el) el.checked = true;
            } else if (log.sub_batch === '2') {
                const el = document.getElementById('sb2');
                if (el) el.checked = true;
            } else {
                const el = document.getElementById('sbWhole');
                if (el) el.checked = true;
            }

            // 4. Select Experiment / Lesson Plan in dropdown
            const lpSelect = document.getElementById('attLessonPlanSelect');
            const manualInput = document.getElementById('attTopicsCovered');
            let matchedVal = '';

            if (lpSelect) {
                const cleanTopic = (log.topics_covered || '').trim().toLowerCase();

                for (let i = 0; i < lpSelect.options.length; i++) {
                    const opt = lpSelect.options[i];
                    if (log.practical_experiment_id && opt.dataset.expId == log.practical_experiment_id) {
                        matchedVal = opt.value;
                        break;
                    }
                    if (opt.dataset.isExp === '1' && opt.dataset.expNo) {
                        if (cleanTopic.startsWith(`exp ${opt.dataset.expNo}:`) || cleanTopic.startsWith(`exp ${opt.dataset.expNo} `) || cleanTopic === `exp ${opt.dataset.expNo}`) {
                            matchedVal = opt.value;
                            break;
                        }
                    }
                    if (log.lesson_plan_id && opt.value == log.lesson_plan_id) {
                        matchedVal = opt.value;
                        break;
                    }
                    if (opt.dataset.topic && opt.dataset.topic.trim().toLowerCase() === cleanTopic) {
                        matchedVal = opt.value;
                        break;
                    }
                }
                lpSelect.value = matchedVal;
            }

            // 5. Set Manual Entry input (keep empty if dropdown matched)
            if (manualInput) {
                if (matchedVal && lpSelect && lpSelect.selectedIndex >= 0) {
                    const selOpt = lpSelect.options[lpSelect.selectedIndex];
                    manualInput.value = '';
                    manualInput.placeholder = 'Selected from dropdown: ' + (selOpt.dataset.topic || selOpt.text || '');
                } else {
                    manualInput.value = log.topics_covered || '';
                    manualInput.placeholder = 'Describe topics covered in class today...';
                }
            }

            // 6. Update student attendance states from saved JSON
            let presentArr = [];
            try {
                presentArr = typeof log.present_students === 'string' ? JSON.parse(log.present_students || '[]') : (log.present_students || []);
            } catch (e) {
                presentArr = [];
            }
            const presentSet = new Set(presentArr);
            currentAttStudents.forEach(s => {
                s.present = presentSet.has(s.reg_no);
            });

            // 7. Update and show Active Edit Banner in #paneTakeAtt
            const banner = document.getElementById('attEditingBanner');
            if (banner) {
                const slNoElem = document.getElementById('editBannerSlNo');
                if (slNoElem) slNoElem.textContent = log.sl_no ? `Log #${log.sl_no}` : `Log #${idx + 1}`;

                const dateElem = document.getElementById('editBannerDate');
                if (dateElem) dateElem.textContent = formatDisplayDate(log.date);

                const batchElem = document.getElementById('editBannerBatch');
                const batchText = (log.sub_batch === '1') ? 'Batch 1' : ((log.sub_batch === '2') ? 'Batch 2' : 'Whole Class');
                if (batchElem) batchElem.textContent = batchText;

                const periodsElem = document.getElementById('editBannerPeriods');
                if (periodsElem) periodsElem.textContent = log.period_display || ('Periods ' + log.period);

                const topicElem = document.getElementById('editBannerTopic');
                if (topicElem) topicElem.textContent = log.topics_covered ? `Topic: ${log.topics_covered}` : '';

                const totalsElem = document.getElementById('editBannerTotals');
                if (totalsElem) totalsElem.textContent = `(${log.present_count} Present, ${log.absent_count} Absent)`;

                banner.classList.remove('d-none');
            }

            // Update save button text to reflect update action
            const allSaveBtns = document.querySelectorAll('.btn-save-att, #btnSaveClassAtt');
            allSaveBtns.forEach(b => {
                b.innerHTML = '<i class="fa-solid fa-pen-to-square me-1.5"></i> Update Class Log & Attendance';
            });

            // 8. Switch to Take Attendance tab and refresh roster
            switchAttModalTab('take');
            filterAttStudentsByBatch();
        }

        // Handle Staff Profile Photo Upload
        function handleStaffPhotoUpload(input) {
            if (!input.files || !input.files[0]) return;
            const file = input.files[0];

            if (file.size > 10 * 1024 * 1024) {
                showStaffPhotoAlert('File size exceeds 10MB limit.', 'text-danger');
                return;
            }

            const formData = new FormData();
            formData.append('photo', file);
            formData.append('_token', '{{ csrf_token() }}');

            showStaffPhotoAlert('<i class="fa-solid fa-spinner fa-spin me-1"></i> Uploading photo...', 'text-cyan');

            fetch('/api/staff/profile/upload-photo', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'SUCCESS' && data.photo_url) {
                    const cacheBustedUrl = data.photo_url + '?t=' + new Date().getTime();

                    const bannerImg = document.getElementById('staffBannerPhoto');
                    if (bannerImg) {
                        bannerImg.src = cacheBustedUrl;
                    } else {
                        const placeholder = document.getElementById('staffBannerPhotoPlaceholder');
                        if (placeholder) {
                            const newImg = document.createElement('img');
                            newImg.id = 'staffBannerPhoto';
                            newImg.src = cacheBustedUrl;
                            newImg.className = 'avatar-mobile';
                            placeholder.parentNode.replaceChild(newImg, placeholder);
                        }
                    }

                    const tabImg = document.getElementById('staffProfileTabPhoto');
                    if (tabImg) {
                        tabImg.src = cacheBustedUrl;
                    } else {
                        const tabPlaceholder = document.getElementById('staffProfileTabPlaceholder');
                        if (tabPlaceholder) {
                            const newTabImg = document.createElement('img');
                            newTabImg.id = 'staffProfileTabPhoto';
                            newTabImg.src = cacheBustedUrl;
                            newTabImg.className = 'avatar-mobile';
                            newTabImg.style.width = '100%';
                            newTabImg.style.height = '100%';
                            tabPlaceholder.parentNode.replaceChild(newTabImg, tabPlaceholder);
                        }
                    }

                    setTimeout(applyStaffAvatarAdjustments, 100);

                    showStaffPhotoAlert('<i class="fa-solid fa-circle-check me-1"></i> Profile photo updated successfully!', 'text-success');
                    setTimeout(() => {
                        const alertEl = document.getElementById('staffPhotoUploadAlert');
                        if (alertEl) alertEl.classList.add('d-none');
                    }, 4000);
                } else {
                    showStaffPhotoAlert(data.message || 'Failed to upload photo.', 'text-danger');
                }
            })
            .catch(err => {
                console.error('Photo upload error:', err);
                showStaffPhotoAlert('Server error during photo upload.', 'text-danger');
            });
        }

        function adjustStaffAvatarZoom(val) {
            const zoom = parseFloat(val).toFixed(2);
            document.querySelectorAll('#avatarZoomVal, #mobileZoomVal').forEach(el => el.innerText = zoom + 'x');
            document.querySelectorAll('#avatarZoomSlider, #mobileZoomSlider').forEach(el => el.value = val);
            localStorage.setItem('staffAvatarZoom', val);
            applyStaffAvatarAdjustments();
        }

        function adjustStaffAvatarPos(val) {
            document.querySelectorAll('#avatarPosVal, #mobilePosVal').forEach(el => el.innerText = val + '%');
            document.querySelectorAll('#avatarPosSlider, #mobilePosSlider').forEach(el => el.value = val);
            localStorage.setItem('staffAvatarPos', val);
            applyStaffAvatarAdjustments();
        }

        function resetStaffAvatarAdjustments() {
            adjustStaffAvatarZoom(1.08);
            adjustStaffAvatarPos(15);
            saveStaffAvatarFramingToServer();
        }

        function saveStaffAvatarFramingToServer() {
            const zoom = localStorage.getItem('staffAvatarZoom') || '1.08';
            const pos = localStorage.getItem('staffAvatarPos') || '15';

            const btn = document.querySelectorAll('#saveFramingBtn, #mobileSaveFramingBtn');
            btn.forEach(b => {
                b.disabled = true;
                b.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-1"></i> Saving...';
            });

            fetch('/api/staff/profile/save-avatar-framing', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                },
                body: JSON.stringify({ zoom: zoom, pos: pos })
            })
            .then(res => res.json())
            .then(data => {
                btn.forEach(b => {
                    b.disabled = false;
                    b.innerHTML = '<i class="fa-solid fa-cloud-arrow-up me-1"></i> Save Framing';
                });
                if (data.status === 'SUCCESS') {
                    showStaffPhotoAlert('<i class="fa-solid fa-circle-check me-1"></i> ' + data.message, 'text-success');
                } else {
                    showStaffPhotoAlert(data.message || 'Failed to save framing.', 'text-danger');
                }
            })
            .catch(err => {
                console.error('Framing save error:', err);
                btn.forEach(b => {
                    b.disabled = false;
                    b.innerHTML = '<i class="fa-solid fa-cloud-arrow-up me-1"></i> Save Framing';
                });
            });
        }

        function applyStaffAvatarAdjustments() {
            const serverZoom = '{{ $staff->avatar_zoom ?? session("avatarZoom") ?? "" }}';
            const serverPos = '{{ $staff->avatar_pos ?? session("avatarPos") ?? "" }}';
            if (serverZoom && !localStorage.getItem('staffAvatarZoom')) {
                localStorage.setItem('staffAvatarZoom', serverZoom);
            }
            if (serverPos && !localStorage.getItem('staffAvatarPos')) {
                localStorage.setItem('staffAvatarPos', serverPos);
            }

            const zoom = localStorage.getItem('staffAvatarZoom') || serverZoom || '1.08';
            const pos = localStorage.getItem('staffAvatarPos') || serverPos || '15';
            
            document.querySelectorAll('#avatarZoomVal, #mobileZoomVal').forEach(el => el.innerText = parseFloat(zoom).toFixed(2) + 'x');
            document.querySelectorAll('#avatarZoomSlider, #mobileZoomSlider').forEach(el => el.value = zoom);
            document.querySelectorAll('#avatarPosVal, #mobilePosVal').forEach(el => el.innerText = pos + '%');
            document.querySelectorAll('#avatarPosSlider, #mobilePosSlider').forEach(el => el.value = pos);

            document.querySelectorAll('#staffProfileImg, .avatar-mobile, #staffBannerPhoto, #staffProfileTabPhoto, #sidebarAvatarContainer img, aside img.rounded-full, #sidebarStaffImg').forEach(img => {
                if (img && img.tagName === 'IMG') {
                    img.style.objectFit = 'cover';
                    img.style.objectPosition = `center ${pos}%`;
                    img.style.transform = `scale(${zoom})`;
                    img.style.transformOrigin = `center ${pos}%`;
                }
            });
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', applyStaffAvatarAdjustments);
        } else {
            applyStaffAvatarAdjustments();
        }

        function showStaffPhotoAlert(msg, colorClass) {
            const alertEl = document.getElementById('staffPhotoUploadAlert');
            if (alertEl) {
                alertEl.className = 'small mt-2 font-bold ' + colorClass;
                alertEl.innerHTML = msg;
                alertEl.classList.remove('d-none');
            }
        }

        function base64ToBuffer(base64) {
            const binary = atob(base64.replace(/-/g, '+').replace(/_/g, '/'));
            const len = binary.length;
            const bytes = new Uint8Array(len);
            for (let i = 0; i < len; i++) {
                bytes[i] = binary.charCodeAt(i);
            }
            return bytes.buffer;
        }

        function bufferToBase64(buffer) {
            const binary = String.fromCharCode(...new Uint8Array(buffer));
            return btoa(binary).replace(/\+/g, '-').replace(/\//g, '_').replace(/=/g, '');
        }

        async function registerMobileBiometric() {
            const alertEl = document.getElementById('staffBioAlert');
            if (alertEl) alertEl.classList.add('d-none');

            if (!window.PublicKeyCredential) {
                showStaffBioAlert('WebAuthn / Biometric authentication is not supported on this browser.', 'text-danger');
                return;
            }

            try {
                showStaffBioAlert('Preparing biometric challenge...', 'text-warning');
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

                const optRes = await fetch('/api/webauthn/register-options', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    }
                });
                const optData = await optRes.json();

                if (optData.status !== 'SUCCESS') {
                    showStaffBioAlert(optData.message || 'Failed to initialize biometric registration.', 'text-danger');
                    return;
                }

                const options = optData.options;
                options.challenge = base64ToBuffer(options.challenge);
                options.user.id = base64ToBuffer(options.user.id);

                showStaffBioAlert('Please scan your fingerprint on your device sensor now...', 'text-info');
                const credential = await navigator.credentials.create({ publicKey: options });

                const credentialId = bufferToBase64(credential.rawId);
                const deviceName = /iPhone|iPad|iPod/.test(navigator.userAgent) ? 'Apple Touch/Face ID' : (/Android/.test(navigator.userAgent) ? 'Android Fingerprint' : 'Mobile Biometric Sensor');

                showStaffBioAlert('Saving biometric credential...', 'text-warning');

                const regRes = await fetch('/api/webauthn/register', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({
                        credentialId: credentialId,
                        deviceName: deviceName
                    })
                });
                const regData = await regRes.json();

                if (regData.status === 'SUCCESS') {
                    localStorage.setItem('carmel_biometric_cred_id', credentialId);
                    if (optData.user && optData.user.name) {
                        localStorage.setItem('carmel_registered_biometric_mobile', optData.user.name);
                        localStorage.setItem('carmel_last_staff_mobile', optData.user.name);
                    }
                    showStaffBioAlert('<i class="fa-solid fa-circle-check me-1"></i> ' + regData.message, 'text-success');
                    loadRegisteredBioDevices();
                } else {
                    showStaffBioAlert(regData.message || 'Failed to save biometric credential.', 'text-danger');
                }
            } catch (err) {
                if (err.name === 'NotAllowedError') {
                    showStaffBioAlert('Fingerprint registration cancelled or timed out.', 'text-warning');
                } else {
                    showStaffBioAlert('Biometric registration error: ' + (err.message || 'Sensor error.'), 'text-danger');
                }
            }
        }

        function showStaffBioAlert(msg, colorClass) {
            const alertEl = document.getElementById('staffBioAlert');
            if (alertEl) {
                alertEl.className = 'small mb-2 font-bold ' + colorClass;
                alertEl.innerHTML = msg;
                alertEl.classList.remove('d-none');
            }
        }

        function loadRegisteredBioDevices() {
            const container = document.getElementById('registeredBioDevicesList');
            const devicesDiv = document.getElementById('bioDevicesContainer');
            if (!container || !devicesDiv) return;

            fetch('/api/webauthn/credentials')
            .then(res => res.json())
            .then(data => {
                if (data.status === 'SUCCESS' && data.data && data.data.length > 0) {
                    container.classList.remove('d-none');
                    let html = '';
                    data.data.forEach(cred => {
                        html += `
                            <div class="d-flex align-items-center justify-content-between p-2 rounded bg-slate-900 border border-secondary border-opacity-25 text-white" style="font-size: 0.78rem;">
                                <div>
                                    <i class="fa-solid fa-mobile-screen me-1 text-info"></i>
                                    <strong>${cred.device_name || 'Biometric Device'}</strong>
                                    <small class="d-block text-secondary" style="font-size: 0.7rem;">Added: ${new Date(cred.created_at).toLocaleDateString()}</small>
                                </div>
                                <button onclick="revokeBioDevice(${cred.id})" class="btn btn-sm btn-outline-danger py-0 px-2 text-danger" style="font-size: 0.72rem;">
                                    Revoke
                                </button>
                            </div>
                        `;
                    });
                    devicesDiv.innerHTML = html;
                } else {
                    localStorage.removeItem('carmel_biometric_cred_id');
                    localStorage.removeItem('carmel_registered_biometric_mobile');
                    container.classList.add('d-none');
                }
            })
            .catch(err => console.error(err));
        }

        function revokeBioDevice(id) {
            if (!confirm('Are you sure you want to revoke biometric login for this device?')) return;
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            fetch(`/api/webauthn/credentials/${id}`, {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'SUCCESS') {
                    localStorage.removeItem('carmel_biometric_cred_id');
                    localStorage.removeItem('carmel_registered_biometric_mobile');
                    showStaffBioAlert('<i class="fa-solid fa-circle-check me-1"></i> Biometric device revoked.', 'text-warning');
                    loadRegisteredBioDevices();
                } else {
                    showStaffBioAlert(data.message || 'Failed to revoke device.', 'text-danger');
                }
            })
            .catch(err => showStaffBioAlert('Failed to revoke device.', 'text-danger'));
        }

        function loadExecutiveFlashNotices() {
            const banner = document.getElementById('executiveFlashNoticeBanner');
            if (!banner) return;

            fetch('/api/flash-notices/active?t=' + new Date().getTime(), {
                headers: {
                    'Accept': 'application/json',
                    'Cache-Control': 'no-cache'
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'SUCCESS' && data.notices && data.notices.length > 0) {
                    const dismissedIds = JSON.parse(localStorage.getItem('carmel_dismissed_flash_ids') || '[]');
                    const activeNotices = data.notices.filter(n => !dismissedIds.includes(n.id));

                    if (activeNotices.length === 0) {
                        banner.classList.add('d-none');
                        banner.innerHTML = '';
                        return;
                    }

                    let html = '';
                    activeNotices.forEach(n => {
                        const isUrgent = n.priority === 'Urgent';
                        const isCircular = n.priority === 'Circular';
                        const badgeBg = isUrgent ? '#ef4444' : (isCircular ? '#8b5cf6' : '#3b82f6');
                        const cardBorder = isUrgent ? 'border-danger' : 'border-info';

                        let attachmentHtml = '';
                        if (n.attachment_path) {
                            const fileUrl = '/storage/' + n.attachment_path;
                            if (n.attachment_type === 'image') {
                                attachmentHtml = `
                                    <div class="mt-2 text-center">
                                        <a href="${fileUrl}" target="_blank">
                                            <img src="${fileUrl}" class="img-fluid rounded border border-secondary" style="max-height: 180px; object-fit: cover;" alt="Attachment">
                                        </a>
                                    </div>
                                `;
                            } else {
                                attachmentHtml = `
                                    <div class="mt-2">
                                        <a href="${fileUrl}" target="_blank" class="btn btn-sm btn-outline-info py-1 px-2.5 text-white fw-bold" style="font-size: 0.75rem;">
                                            <i class="fa-solid fa-file-pdf me-1 text-danger"></i> View Attachment Document
                                        </a>
                                    </div>
                                `;
                            }
                        }

                        html += `
                            <div class="app-card border-start border-4 ${cardBorder} p-3 mb-2 shadow-lg position-relative fade-in" style="background: rgba(15, 23, 42, 0.95);">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <span class="badge px-2 py-1 font-bold text-white" style="background-color: ${badgeBg}; font-size: 0.68rem; letter-spacing: 0.5px;">
                                        <i class="fa-solid ${isUrgent ? 'fa-triangle-exclamation me-1' : 'fa-bullhorn me-1'}"></i>${n.priority.toUpperCase()} BROADCAST
                                    </span>
                                    <button onclick="dismissFlashNotice(${n.id})" class="btn-close btn-close-white" style="font-size: 0.65rem;" title="Dismiss"></button>
                                </div>
                                <h6 class="fw-bold text-white mb-1.5" style="font-size: 0.96rem;">${n.title}</h6>
                                <p class="text-slate-200 mb-2" style="font-size: 0.84rem; white-space: pre-line; line-height: 1.45;">${n.content}</p>
                                ${attachmentHtml}
                                <div class="d-flex align-items-center justify-content-between mt-2 pt-2 border-top border-secondary border-opacity-25" style="font-size: 0.72rem; color: #94a3b8;">
                                    <span><i class="fa-solid fa-user-shield me-1 text-info"></i>${n.sender_name} (${n.sender_role})</span>
                                    <span><i class="fa-solid fa-clock me-1"></i>${new Date(n.created_at).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})}</span>
                                </div>
                            </div>
                        `;
                    });

                    banner.innerHTML = html;
                    banner.classList.remove('d-none');
                } else {
                    banner.classList.add('d-none');
                    banner.innerHTML = '';
                }
            })
            .catch(err => console.error('Flash notice load error:', err));
        }

        function dismissFlashNotice(id) {
            const dismissedIds = JSON.parse(localStorage.getItem('carmel_dismissed_flash_ids') || '[]');
            if (!dismissedIds.includes(id)) {
                dismissedIds.push(id);
                localStorage.setItem('carmel_dismissed_flash_ids', JSON.stringify(dismissedIds));
            }
            loadExecutiveFlashNotices();
        }

        let staffTimetableOverride = false;
        let activeCampusEventObj = {!! json_encode($campusEventToday ?? null) !!};

        function toggleStaffTimetableOverride() {
            staffTimetableOverride = !staffTimetableOverride;
            const container = document.getElementById('timetableScheduleContainer');
            if (container) {
                if (staffTimetableOverride) {
                    container.classList.remove('d-none');
                } else if (activeCampusEventObj) {
                    container.classList.add('d-none');
                }
            }
        }

        function checkTodayCampusEvent() {
            fetch('/api/campus-event/today?t=' + new Date().getTime(), {
                headers: { 'Accept': 'application/json', 'Cache-Control': 'no-cache' }
            })
            .then(res => res.json())
            .then(data => {
                const banner = document.getElementById('staffCampusEventBanner');
                const container = document.getElementById('timetableScheduleContainer');
                
                if (data.status === 'SUCCESS' && data.has_event && data.event) {
                    activeCampusEventObj = data.event;
                    if (banner) {
                        banner.classList.remove('d-none');
                        document.getElementById('staffCampusEventTitle').innerText = data.event.title || 'Campus Event';
                        document.getElementById('staffCampusEventCategory').innerHTML = `<i class="fa-solid fa-tag me-1 text-emerald-400"></i>${data.event.event_category || 'Academic'}`;

                        const dateEl = document.getElementById('staffCampusEventDate');
                        if (dateEl) {
                            dateEl.querySelector('.date-text').innerText = data.event.date_range_text || data.event.formatted_start_date || '';
                        }
                        
                        const venueEl = document.getElementById('staffCampusEventVenue');
                        if (venueEl) {
                            if (data.event.venue) {
                                venueEl.classList.remove('d-none');
                                venueEl.querySelector('.venue-text').innerText = data.event.venue;
                            } else {
                                venueEl.classList.add('d-none');
                            }
                        }

                        const timeEl = document.getElementById('staffCampusEventTime');
                        if (timeEl) {
                            if (data.event.start_time) {
                                timeEl.classList.remove('d-none');
                                timeEl.querySelector('.time-text').innerText = `${data.event.start_time} ${data.event.end_time ? '- ' + data.event.end_time : ''}`;
                            } else {
                                timeEl.classList.add('d-none');
                            }
                        }

                        const noticeTextEl = document.getElementById('staffCampusNoticeText');
                        if (noticeTextEl) {
                            noticeTextEl.innerText = data.event.notice_text || `College classes suspended due to ${data.event.title || 'Event'}.`;
                        }

                        const reopenTextEl = document.getElementById('staffCampusReopenText');
                        if (reopenTextEl) {
                            if (data.event.formatted_reopen_date) {
                                reopenTextEl.innerHTML = `
                                    <div class="p-2.5 px-3 rounded-3 d-flex align-items-center shadow-md w-100" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); border: 1px solid #34d399;">
                                        <div class="p-2 rounded-circle flex-shrink-0 d-flex align-items-center justify-content-center me-3" style="background: rgba(15, 23, 42, 0.18); width: 38px; height: 38px;">
                                            <i class="fa-solid fa-calendar-check text-slate-950 fs-5"></i>
                                        </div>
                                        <div>
                                            <div class="text-slate-950 fw-extrabold uppercase" style="font-size: 0.68rem; letter-spacing: 0.8px; opacity: 0.92; line-height: 1.2;">
                                                COLLEGE REOPENS ON
                                            </div>
                                            <div class="text-slate-950 font-black" style="font-size: 1.02rem; font-weight: 900 !important; white-space: nowrap; line-height: 1.25;">
                                                ${data.event.formatted_reopen_date}
                                            </div>
                                        </div>
                                    </div>`;
                            } else {
                                reopenTextEl.innerHTML = '';
                            }
                        }

                        document.getElementById('staffCampusEventDescription').innerText = data.event.description || '';

                        const attachEl = document.getElementById('staffCampusEventAttachment');
                        if (attachEl) {
                            if (data.event.attachment_path) {
                                const fileUrl = '/storage/' + data.event.attachment_path;
                                const isImg = data.event.attachment_type === 'image' || (/\.(jpg|jpeg|png|webp)$/i).test(data.event.attachment_path);
                                if (isImg) {
                                    attachEl.innerHTML = `
                                        <div class="rounded-3 overflow-hidden border border-secondary border-opacity-25 bg-black text-center">
                                            <img src="${fileUrl}" alt="Event Poster" class="img-fluid w-100 rounded-3 cursor-pointer" style="max-height: 260px; object-fit: contain;" onclick="window.open('${fileUrl}', '_blank')">
                                            <div class="p-1 bg-dark text-slate-300 text-center" style="font-size: 0.68rem;"><i class="fa-solid fa-magnifying-glass-plus me-1"></i> Tap poster to enlarge</div>
                                        </div>`;
                                } else {
                                    attachEl.innerHTML = `
                                        <div class="p-2 bg-slate-900 rounded-3 border border-secondary border-opacity-30 d-flex align-items-center justify-content-between">
                                            <div class="d-flex align-items-center gap-2">
                                                <i class="fa-solid fa-file-pdf text-danger fs-4"></i>
                                                <div>
                                                    <strong class="text-white d-block" style="font-size: 0.78rem;">Official Event Document (PDF)</strong>
                                                    <small class="text-secondary" style="font-size: 0.68rem;">Tap to open attachment</small>
                                                </div>
                                            </div>
                                            <a href="${fileUrl}" target="_blank" class="btn btn-sm btn-outline-info rounded-pill px-3 py-1 fw-bold" style="font-size: 0.72rem;">
                                                <i class="fa-solid fa-download me-1"></i> Open PDF
                                            </a>
                                        </div>`;
                                }
                            } else {
                                attachEl.innerHTML = '';
                            }
                        }
                    }
                    if (container && !staffTimetableOverride) {
                        container.classList.add('d-none');
                    }
                } else {
                    activeCampusEventObj = null;
                    if (banner) banner.classList.add('d-none');
                    if (container) container.classList.remove('d-none');
                }
            })
            .catch(err => console.error('Error fetching campus event:', err));
        }

        document.addEventListener('DOMContentLoaded', () => {
            loadRegisteredBioDevices();
            loadExecutiveFlashNotices();
            checkTodayCampusEvent();
            setInterval(checkTodayCampusEvent, 15000);
            setInterval(loadExecutiveFlashNotices, 15000);
            if ('serviceWorker' in navigator) {
                navigator.serviceWorker.register('/sw.js')
                    .catch(err => console.log('SW bypassed:', err));
            }
        });

        document.addEventListener('visibilitychange', () => {
            if (document.visibilityState === 'visible') {
                loadExecutiveFlashNotices();
                checkTodayCampusEvent();
            }
        });

        function saveSelfStaffDob() {
            const dob = document.getElementById('staffDobInput').value;
            const alertEl = document.getElementById('staffDobAlert');
            if (!dob) {
                alertEl.className = "small mt-1 d-block font-bold text-danger";
                alertEl.innerText = "Please select a valid date of birth.";
                return;
            }

            fetch('/api/staff/profile/update-dob', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ dob: dob })
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'SUCCESS') {
                    alertEl.className = "small mt-1 d-block font-bold text-success";
                    alertEl.innerText = data.message;
                    document.getElementById('staffDobDisplay').innerText = new Date(dob).toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' });
                } else {
                    alertEl.className = "small mt-1 d-block font-bold text-danger";
                    alertEl.innerText = data.message;
                }
            })
            .catch(() => {
                alertEl.className = "small mt-1 d-block font-bold text-danger";
                alertEl.innerText = "Failed to update DOB.";
            });
        }

        // Prevent back-button viewing after logout
        window.addEventListener('pageshow', function (event) {
            loadExecutiveFlashNotices();
            checkTodayCampusEvent();
            if (event.persisted || (window.performance && window.performance.navigation && window.performance.navigation.type === 2)) {
                window.location.reload(true);
            }
        });
    </script>

    <!-- Staff Birthday Wish Popup Modal -->
    @include('partials.birthday_wish_modal')

    <!-- Push Notification Prompt Banner -->
    @include('partials.push_notification_prompt')

    <!-- Hidden Input for Photo File Upload -->
    <input type="file" id="staffPhotoFileInput" accept="image/jpeg,image/png,image/jpg,image/gif,image/webp" style="display: none;" onchange="handleStaffPhotoUpload(this)">

    <!-- ══════════════════════════════════════════════════════════════════════ -->
    <!-- DESKTOP DASHBOARD: Only shown on screens ≥768px via CSS              -->
    <!-- Mobile layout is hidden via .mobile-container { display:none } above -->
    <!-- ══════════════════════════════════════════════════════════════════════ -->
    <div class="desktop-dashboard">

        <!-- ─── LEFT SIDEBAR ─── -->
        <aside class="desk-sidebar">

            <!-- Brand -->
            <div class="desk-sidebar-brand">
                <div style="display:flex;align-items:center;gap:9px;margin-bottom:10px;">
                    <img src="{{ asset('logo.jpg') }}" alt="Logo" style="width:28px;height:28px;border-radius:7px;object-fit:cover;">
                    <div>
                        <div style="font-weight:900;font-size:0.88rem;background:linear-gradient(135deg,#38bdf8,#60a5fa,#f59e0b);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;">Carmel Linx</div>
                        <div style="font-size:0.58rem;color:#475569;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;">Staff Portal</div>
                    </div>
                </div>
                <!-- Staff avatar + name -->
                <div style="display:flex;align-items:center;gap:8px;padding:8px;background:rgba(255,255,255,0.03);border-radius:8px;border:1px solid rgba(255,255,255,0.06);">
                    <div style="width:30px;height:30px;border-radius:50%;overflow:hidden;border:1.5px solid #0891b2;flex-shrink:0;">
                        @if(!empty($staff->photo_url))
                            <img src="{{ $staff->photo_url }}" alt="{{ $staff->name }}" style="width:100%;height:100%;object-fit:cover;">
                        @else
                            <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,#4f46e5,#7c3aed);font-weight:900;font-size:0.7rem;color:#fff;">{{ strtoupper(substr($staff->name ?? 'S', 0, 2)) }}</div>
                        @endif
                    </div>
                    <div style="min-width:0;">
                        <div style="font-size:0.75rem;font-weight:700;color:#e2e8f0;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $staff->name ?? session('userName') }}</div>
                        <div style="font-size:0.62rem;color:#3b82f6;margin-top:1px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $staff->department ?? session('userBranch','Academic') }}</div>
                    </div>
                </div>
            </div>

            <!-- Navigation -->
            <nav style="padding:8px 0;flex:1;">
                <div class="desk-nav-section-label">Attendance</div>
                <button class="desk-nav-item active" id="deskNav-punch" onclick="deskSwitchPanel('punch')">
                    <i class="fa-solid fa-fingerprint desk-nav-icon"></i> Today's Punch
                </button>
                <button class="desk-nav-item" id="deskNav-monthly" onclick="deskSwitchPanel('monthly')">
                    <i class="fa-solid fa-calendar-days desk-nav-icon"></i> Monthly Log
                </button>

                <div class="desk-nav-section-label">Leave Management</div>
                <button class="desk-nav-item" id="deskNav-leave" onclick="deskSwitchPanel('leave')">
                    <i class="fa-solid fa-file-signature desk-nav-icon"></i> Leave Portal
                </button>
                @if(in_array(session('userRole'), ['HOD','Academic_Coordinator','Academic Coordinator','Academic_Coordinator_SF','Gen_Dept_Coordinator_Self_Finance','Principal','Super_Admin']))
                <button class="desk-nav-item" id="deskNav-approvals" onclick="deskSwitchPanel('approvals')">
                    <i class="fa-solid fa-clock-rotate-left desk-nav-icon"></i> Pending Approvals
                </button>
                @endif

                <div style="height:1px;background:rgba(255,255,255,0.05);margin:10px 8px;"></div>
                <a href="{{ $desktopUrl }}" class="desk-nav-item">
                    <i class="fa-solid fa-arrow-left desk-nav-icon"></i> Back to Dashboard
                </a>
                <a href="{{ url('/logout') }}" onclick="return confirm('Are you sure you want to logout?');" class="desk-nav-item" style="color:#ef4444;">
                    <i class="fa-solid fa-power-off desk-nav-icon"></i> Sign Out
                </a>
            </nav>
        </aside>

        <!-- ─── MAIN AREA ─── -->
        <div class="desk-main">

            <!-- Top Bar -->
            <div class="desk-topbar">
                <div style="display:flex;align-items:center;gap:8px;">
                    <span id="deskPanelTitle" style="font-size:0.88rem;font-weight:700;color:#e2e8f0;">Today's Attendance</span>
                    <span style="font-size:0.7rem;color:#475569;font-weight:500;">{{ date('D, d M Y') }}</span>
                </div>
                @if($isSfStaff)
                <a href="/sf-attendance/face-punch" class="desk-btn-primary">
                    <i class="fa-solid fa-camera"></i> Face Punch
                </a>
                @endif
            </div>

            <!-- Content Area -->
            <div class="desk-content">

                <!-- ══ PANEL: TODAY'S PUNCH ══ -->
                <div id="deskPanel-punch" class="desk-panel active">

                    @if($isSfStaff)
                    <!-- Punch Status Hero Card -->
                    <div class="desk-card" style="background:linear-gradient(135deg,rgba(13,21,37,0.98),rgba(20,31,52,0.95));border:1px solid rgba(56,189,248,0.18);">
                        <div class="desk-card-title" style="border-color:rgba(56,189,248,0.12);">
                            <span style="width:26px;height:26px;border-radius:7px;background:linear-gradient(135deg,#0ea5e9,#10b981);display:flex;align-items:center;justify-content:center;color:#fff;font-size:0.78rem;">
                                <i class="fa-solid fa-camera-rotate"></i>
                            </span>
                            Biometric Punch — {{ date('d M Y') }}
                            @if($isCompleted)
                                <span style="margin-left:auto;padding:3px 10px;border-radius:20px;font-size:0.63rem;font-weight:700;background:rgba(5,150,105,0.2);color:#34d399;border:1px solid rgba(52,211,153,0.35);"><i class="fa-solid fa-circle-check me-1"></i>Completed</span>
                            @elseif($isPunchedIn)
                                <span style="margin-left:auto;padding:3px 10px;border-radius:20px;font-size:0.63rem;font-weight:700;background:rgba(2,132,199,0.2);color:#38bdf8;border:1px solid rgba(56,189,248,0.35);"><i class="fa-solid fa-right-to-bracket me-1"></i>Checked In</span>
                            @else
                                <span style="margin-left:auto;padding:3px 10px;border-radius:20px;font-size:0.63rem;font-weight:700;background:rgba(217,119,6,0.2);color:#fbbf24;border:1px solid rgba(251,191,36,0.35);"><i class="fa-solid fa-clock me-1"></i>Not Punched</span>
                            @endif
                        </div>

                        <!-- IN / OUT / Duration stats -->
                        <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:10px;">
                            <div class="punch-time-card">
                                <div class="punch-time-label"><i class="fa-solid fa-sun" style="color:#f59e0b;margin-right:4px;"></i>Check-In</div>
                                <div class="punch-time-value" style="color:{{ $isPunchedIn ? '#34d399' : '#334155' }};">{{ $inTimeFormatted ?? '--:--' }}</div>
                                @if($isPunchedIn)
                                <div class="punch-time-sub">
                                    <span style="font-size:0.6rem;font-weight:700;padding:2px 8px;border-radius:20px;background:{{ $inStatusLabel==='LATE IN'?'rgba(239,68,68,0.18)':($inStatusLabel==='EARLY IN'?'rgba(56,189,248,0.18)':'rgba(52,211,153,0.18)') }};color:{{ $inStatusLabel==='LATE IN'?'#f87171':($inStatusLabel==='EARLY IN'?'#38bdf8':'#34d399') }};border:1px solid {{ $inStatusLabel==='LATE IN'?'rgba(239,68,68,0.35)':($inStatusLabel==='EARLY IN'?'rgba(56,189,248,0.35)':'rgba(52,211,153,0.35)') }};">{{ $inStatusLabel }}</span>
                                </div>
                                @endif
                            </div>
                            <div class="punch-time-card">
                                <div class="punch-time-label"><i class="fa-solid fa-moon" style="color:#38bdf8;margin-right:4px;"></i>Check-Out</div>
                                <div class="punch-time-value" style="color:{{ $isPunchedOut ? '#38bdf8' : '#334155' }};">{{ $outTimeFormatted ?? '--:--' }}</div>
                                @if($isPunchedOut)
                                <div class="punch-time-sub">
                                    <span style="font-size:0.6rem;font-weight:700;padding:2px 8px;border-radius:20px;background:{{ $outStatusLabel==='EARLY OUT'?'rgba(245,158,11,0.18)':($outStatusLabel==='LATE OUT'?'rgba(168,85,247,0.18)':'rgba(52,211,153,0.18)') }};color:{{ $outStatusLabel==='EARLY OUT'?'#fbbf24':($outStatusLabel==='LATE OUT'?'#c084fc':'#34d399') }};border:1px solid {{ $outStatusLabel==='EARLY OUT'?'rgba(245,158,11,0.35)':($outStatusLabel==='LATE OUT'?'rgba(168,85,247,0.35)':'rgba(52,211,153,0.35)') }};">{{ $outStatusLabel }}</span>
                                </div>
                                @endif
                            </div>
                            <div class="punch-time-card">
                                <div class="punch-time-label"><i class="fa-solid fa-stopwatch" style="color:#f59e0b;margin-right:4px;"></i>Campus Hours</div>
                                <div class="punch-time-value" style="color:{{ $campusHours ? '#f59e0b' : '#334155' }};">{{ $campusHours ?? '—' }}</div>
                                @if(!$campusHours)
                                <div class="punch-time-sub" style="font-size:0.63rem;color:#475569;">Not yet computed</div>
                                @endif
                            </div>
                        </div>

                        @if(!$isCompleted)
                        <div style="margin-top:12px;text-align:center;">
                            <a href="/sf-attendance/face-punch" class="desk-btn-primary">
                                <i class="fa-solid fa-camera"></i>
                                {{ $isPunchedIn ? 'Face Punch — Check OUT' : 'Face Punch — Check IN' }}
                            </a>
                        </div>
                        @endif
                    </div>
                    @else
                    <div class="desk-card" style="text-align:center;padding:28px;">
                        <i class="fa-solid fa-fingerprint" style="font-size:1.6rem;color:#334155;margin-bottom:10px;display:block;"></i>
                        <div style="color:#64748b;font-size:0.8rem;">Biometric punch tracking is available for Self-Financing (SF) staff.</div>
                    </div>
                    @endif

                    <!-- Quick stats tip -->
                    <div class="desk-card" style="padding:10px 14px;">
                        <div style="display:flex;align-items:center;gap:8px;color:#64748b;font-size:0.77rem;">
                            <i class="fa-solid fa-circle-info" style="color:#3b82f6;font-size:0.75rem;"></i>
                            For a full daily log of this month's punch records, go to <button onclick="deskSwitchPanel('monthly')" style="background:none;border:none;color:#60a5fa;font-weight:700;cursor:pointer;font-size:0.77rem;padding:0;margin-left:3px;">Monthly Log →</button>
                        </div>
                    </div>
                </div>

                <!-- ══ PANEL: MONTHLY PUNCH LOG ══ -->
                <div id="deskPanel-monthly" class="desk-panel">

                    <!-- Month / Year Selector -->
                    <div class="desk-card">
                        <div class="desk-card-title">
                            <i class="fa-solid fa-calendar-days" style="color:#60a5fa;"></i>
                            Monthly Attendance Log
                        </div>
                        <div style="display:flex;align-items:flex-end;gap:14px;flex-wrap:wrap;">
                            <div>
                                <label class="desk-form-label">Month</label>
                                <select id="deskMonthSel" class="desk-form-input" style="width:140px;">
                                    <option value="1">January</option>
                                    <option value="2">February</option>
                                    <option value="3">March</option>
                                    <option value="4">April</option>
                                    <option value="5">May</option>
                                    <option value="6">June</option>
                                    <option value="7">July</option>
                                    <option value="8">August</option>
                                    <option value="9">September</option>
                                    <option value="10">October</option>
                                    <option value="11">November</option>
                                    <option value="12">December</option>
                                </select>
                            </div>
                            <div>
                                <label class="desk-form-label">Year</label>
                                <select id="deskYearSel" class="desk-form-input" style="width:100px;">
                                    @for($y = date('Y'); $y >= date('Y') - 3; $y--)
                                    <option value="{{ $y }}">{{ $y }}</option>
                                    @endfor
                                </select>
                            </div>
                            <button onclick="loadDeskMonthlyLog()" class="desk-btn-primary">
                                <i class="fa-solid fa-magnifying-glass"></i> Load Records
                            </button>
                            <button onclick="exportDeskPunchLogPDF()" class="desk-btn-secondary" style="color: #f43f5e; border-color: rgba(244, 63, 94, 0.4);">
                                <i class="fa-solid fa-file-pdf"></i> Export PDF
                            </button>
                            <button onclick="exportPunchLogCSV()" class="desk-btn-secondary">
                                <i class="fa-solid fa-file-csv"></i> Export CSV
                            </button>
                        </div>
                    </div>

                    <!-- Summary Stats -->
                    <div class="desk-stat-grid" id="deskMonthlySummaryGrid" style="display:none;">
                        <div class="desk-stat-pill">
                            <div class="val" style="color:#34d399;" id="deskStatPresent">—</div>
                            <div class="lbl">Present Days</div>
                        </div>
                        <div class="desk-stat-pill">
                            <div class="val" style="color:#fbbf24;" id="deskStatLate">—</div>
                            <div class="lbl">Late In</div>
                        </div>
                        <div class="desk-stat-pill">
                            <div class="val" style="color:#c084fc;" id="deskStatEarlyOut">—</div>
                            <div class="lbl">Early Out</div>
                        </div>
                        <div class="desk-stat-pill">
                            <div class="val" style="color:#60a5fa;" id="deskStatPunched">—</div>
                            <div class="lbl">Days Punched</div>
                        </div>
                    </div>

                    <!-- Punch Log Table -->
                    <div class="desk-card" style="padding:0;overflow:hidden;">
                        <div id="deskMonthlyTableWrap" style="overflow-x:auto;">
                            <div style="padding:40px;text-align:center;color:#64748b;">
                                <i class="fa-solid fa-calendar-days" style="font-size:1.4rem;margin-bottom:8px;display:block;color:#334155;"></i>
                                Select a month and year, then click <strong style="color:#60a5fa;">Load Records</strong>.
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ══ PANEL: LEAVE PORTAL ══ -->
                <div id="deskPanel-leave" class="desk-panel">

                    <!-- Top action bar -->
                    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;flex-wrap:wrap;gap:10px;">
                        <div>
                            <div style="font-size:0.85rem;font-weight:700;color:#e2e8f0;margin:0;">Staff Leave Portal</div>
                            <div style="font-size:0.7rem;color:#475569;margin-top:2px;">3-Stage Hierarchical Approval Workflow</div>
                        </div>
                        <button onclick="openStaffLeaveModal()" class="desk-btn-primary">
                            <i class="fa-solid fa-paper-plane"></i> Apply Leave
                        </button>
                    </div>

                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:14px;">

                        <!-- Leave Balance -->
                        <div class="desk-card">
                            <div class="desk-card-title"><i class="fa-solid fa-scale-balanced" style="color:#34d399;"></i> Leave Balance</div>
                            <div class="desk-stat-grid" style="margin-bottom:0;">
                                <div class="desk-stat-pill">
                                    <div class="val" style="color:#34d399;" id="deskClTotal">15</div>
                                    <div class="lbl">CL Quota</div>
                                </div>
                                <div class="desk-stat-pill">
                                    <div class="val" style="color:#f87171;" id="deskClTaken">—</div>
                                    <div class="lbl">CL Taken</div>
                                </div>
                                <div class="desk-stat-pill">
                                    <div class="val" style="color:#fbbf24;" id="deskClBalance">—</div>
                                    <div class="lbl">CL Balance</div>
                                </div>
                            </div>
                        </div>

                        <!-- Quick Apply form (desktop inline) -->
                        <div class="desk-card">
                            <div class="desk-card-title"><i class="fa-solid fa-paper-plane" style="color:#60a5fa;"></i> Quick Apply</div>
                            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:12px;">
                                <div>
                                    <label class="desk-form-label">Leave Type</label>
                                    <select id="deskLeaveType" class="desk-form-input" onchange="deskToggleCclDate()">
                                        <option value="Casual Leave">Casual Leave (CL)</option>
                                        <option value="Compensatory Casual Leave">Compensatory Casual Leave (CCL)</option>
                                        <option value="Duty Leave">Duty Leave (DL)</option>
                                        <option value="Medical Leave">Medical Leave (ML)</option>
                                        <option value="Loss of Pay">Loss of Pay (LOP)</option>
                                        <option value="Special Leave">Special Leave</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="desk-form-label">Session</label>
                                    <select id="deskLeaveSession" class="desk-form-input">
                                        <option value="Full Day">Full Day</option>
                                        <option value="FN">FN (Forenoon)</option>
                                        <option value="AN">AN (Afternoon)</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="desk-form-label">From Date</label>
                                    <input type="date" id="deskLeaveFrom" class="desk-form-input" value="{{ date('Y-m-d') }}">
                                </div>
                                <div>
                                    <label class="desk-form-label">To Date</label>
                                    <input type="date" id="deskLeaveTo" class="desk-form-input" value="{{ date('Y-m-d') }}">
                                </div>
                            </div>
                            <div id="deskCclDateBox" style="display:none;margin-bottom:10px;">
                                <label class="desk-form-label">CCL Date (Date Duty Was Performed)</label>
                                <input type="date" id="deskCclDate" class="desk-form-input" value="{{ date('Y-m-d') }}">
                            </div>
                            <div style="margin-bottom:12px;">
                                <label class="desk-form-label">Reason</label>
                                <textarea id="deskLeaveReason" class="desk-form-input" rows="2" placeholder="Reason for leave..."></textarea>
                            </div>
                            <div id="deskLeaveAlert" style="display:none;padding:9px 14px;border-radius:9px;font-size:0.8rem;font-weight:700;margin-bottom:10px;"></div>
                            <button onclick="submitDeskLeaveRequest()" class="desk-btn-primary" style="width:100%;justify-content:center;" id="deskLeaveSubmitBtn">
                                <i class="fa-solid fa-paper-plane"></i> Submit to HOD
                            </button>
                        </div>
                    </div>

                    <!-- My Leave Applications -->
                    <div class="desk-card" style="margin-top:0;">
                        <div class="desk-card-title">
                            <i class="fa-solid fa-list-check" style="color:#60a5fa;"></i>
                            My Leave Applications
                            <button onclick="loadDeskLeaveHistory()" style="margin-left:auto;background:none;border:none;color:#64748b;cursor:pointer;font-size:0.78rem;display:flex;align-items:center;gap:5px;">
                                <i class="fa-solid fa-arrows-rotate"></i> Refresh
                            </button>
                        </div>
                        <div id="deskLeaveHistoryContainer">
                            <div style="text-align:center;padding:24px;color:#64748b;">
                                <i class="fa-solid fa-spinner fa-spin" style="font-size:1.4rem;margin-bottom:8px;display:block;color:#3b82f6;"></i>
                                Loading leave records...
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ══ PANEL: PENDING APPROVALS ══ -->
                @if(in_array(session('userRole'), ['HOD','Academic_Coordinator','Academic Coordinator','Academic_Coordinator_SF','Gen_Dept_Coordinator_Self_Finance','Principal','Super_Admin']))
                <div id="deskPanel-approvals" class="desk-panel">
                    <div class="desk-card">
                        <div class="desk-card-title">
                            <i class="fa-solid fa-clock-rotate-left" style="color:#fbbf24;"></i>
                            Pending Staff Leave Approvals
                            <button onclick="loadDeskPendingApprovals()" style="margin-left:auto;background:none;border:none;color:#64748b;cursor:pointer;font-size:0.78rem;display:flex;align-items:center;gap:5px;">
                                <i class="fa-solid fa-arrows-rotate"></i> Refresh
                            </button>
                        </div>
                        <div id="deskPendingApprovalsContainer">
                            <div style="text-align:center;padding:24px;color:#64748b;">
                                <i class="fa-solid fa-spinner fa-spin" style="font-size:1.4rem;margin-bottom:8px;display:block;color:#3b82f6;"></i>
                                Loading pending approvals...
                            </div>
                        </div>
                        @if(in_array(session('userRole'), ['HOD','Academic_Coordinator','Academic Coordinator','Academic_Coordinator_SF','Gen_Dept_Coordinator_Self_Finance','Principal']))
                        <div style="margin-top:16px;text-align:right;">
                            <a href="/staff/leave/reports" class="desk-btn-secondary" style="text-decoration:none;">
                                <i class="fa-solid fa-table-list"></i> View Master Leave Ledger
                            </a>
                        </div>
                        @endif
                    </div>
                </div>
                @endif

            </div><!-- /desk-content -->
        </div><!-- /desk-main -->
    </div><!-- /desktop-dashboard -->

    <!-- Desktop JS -->
    <script>
    // ─── DESKTOP NAVIGATION ───
    function deskSwitchPanel(panelId) {
        document.querySelectorAll('.desk-panel').forEach(el => el.classList.remove('active'));
        document.querySelectorAll('.desk-nav-item').forEach(el => el.classList.remove('active'));

        const panel = document.getElementById('deskPanel-' + panelId);
        const navBtn = document.getElementById('deskNav-' + panelId);
        if (panel) panel.classList.add('active');
        if (navBtn) navBtn.classList.add('active');

        const titles = {
            punch:     "Today's Attendance",
            monthly:   "Monthly Attendance Log",
            leave:     "Staff Leave Portal",
            approvals: "Pending Leave Approvals"
        };
        const titleEl = document.getElementById('deskPanelTitle');
        if (titleEl) titleEl.textContent = titles[panelId] || "Leave & Attendance";

        if (panelId === 'leave') {
            loadDeskLeaveHistory();
        }
        if (panelId === 'approvals') {
            loadDeskPendingApprovals();
        }
    }

    // ─── MONTHLY PUNCH LOG ───
    var _punchLogData = window._punchLogData || null;

    function loadDeskMonthlyLog() {
        const month = document.getElementById('deskMonthSel').value;
        const year  = document.getElementById('deskYearSel').value;
        const wrap  = document.getElementById('deskMonthlyTableWrap');
        const summaryGrid = document.getElementById('deskMonthlySummaryGrid');

        wrap.innerHTML = `<div style="padding:40px;text-align:center;color:#64748b;">
            <i class="fa-solid fa-spinner fa-spin" style="font-size:1.5rem;display:block;margin-bottom:10px;color:#3b82f6;"></i>
            Loading punch records for ${getMonthName(month)} ${year}...
        </div>`;
        if (summaryGrid) summaryGrid.style.display = 'none';

        fetch(`/api/staff/my-punch-log?month=${encodeURIComponent(month)}&year=${encodeURIComponent(year)}`)
        .then(r => r.json())
        .then(data => {
            if (data.status !== 'SUCCESS') {
                wrap.innerHTML = `<div style="padding:40px;text-align:center;color:#f87171;">Failed to load records: ${data.message || 'Error'}</div>`;
                return;
            }

            _punchLogData = data;
            window._punchLogData = data;

            // Update summary
            document.getElementById('deskStatPresent').textContent  = data.summary.present;
            document.getElementById('deskStatLate').textContent      = data.summary.late;
            document.getElementById('deskStatEarlyOut').textContent  = data.summary.early_out;
            document.getElementById('deskStatPunched').textContent   = data.summary.total_punched;
            if (summaryGrid) summaryGrid.style.display = 'grid';

            // Build table of all calendar days
            const yearInt = parseInt(data.year, 10) || parseInt(year, 10);
            const monthInt = parseInt(data.month, 10) || parseInt(month, 10);
            const daysInMonth = new Date(yearInt, monthInt, 0).getDate();
            const records = data.records || {};

            let rows = '';
            const today = new Date();
            today.setHours(0,0,0,0);

            for (let day = 1; day <= daysInMonth; day++) {
                const dayNum = String(day).padStart(2, '0');
                const monthNum = String(monthInt).padStart(2, '0');
                const dateStr = `${yearInt}-${monthNum}-${dayNum}`;
                const d = new Date(yearInt, monthInt - 1, day);
                const dayName = d.toLocaleDateString('en-GB', { weekday: 'short' });
                const isWeekend = (d.getDay() === 0 || d.getDay() === 6);
                const record = records[dateStr] || null;

                let inCell = '<span style="color:#334155;">—</span>';
                let outCell = '<span style="color:#334155;">—</span>';
                let durCell = '<span style="color:#334155;">—</span>';
                let statusCell = '';
                let rowStyle = '';

                if (isWeekend) {
                    rowStyle = 'background:rgba(99,102,241,0.04);';
                    statusCell = '<span class="punch-status-badge holiday">Weekend</span>';
                    inCell = record && record.in_time ? `<span style="font-family:monospace;font-weight:700;color:#34d399;">${record.in_time}</span>` : '—';
                    outCell = record && record.out_time ? `<span style="font-family:monospace;font-weight:700;color:#38bdf8;">${record.out_time}</span>` : '—';
                    durCell = record && record.duration ? `<span style="font-family:monospace;color:#f59e0b;">${record.duration}</span>` : '—';
                    if (record && record.in_time) {
                        statusCell = '<span class="punch-status-badge present" style="background:rgba(56,189,248,0.15);color:#38bdf8;border-color:rgba(56,189,248,0.3);">Duty (CCL)</span>';
                    }
                } else if (record) {
                    inCell  = record.in_time  ? `<span style="font-family:monospace;font-weight:700;color:#34d399;">${record.in_time}</span>` : '<span style="color:#64748b;">—</span>';
                    outCell = record.out_time ? `<span style="font-family:monospace;font-weight:700;color:#38bdf8;">${record.out_time}</span>` : '<span style="color:#64748b;">—</span>';
                    durCell = record.duration ? `<span style="font-family:monospace;color:#f59e0b;">${record.duration}</span>` : '—';

                    const st = record.status || 'Present';
                    const cls = st === 'Present' ? 'present' : (st === 'Late' ? 'late' : (st === 'Early Out' ? 'early-out' : 'absent'));
                    const icon = st === 'Present' ? '✓' : (st === 'Late' ? '⚠' : (st === 'Early Out' ? '↩' : '✗'));
                    statusCell = `<span class="punch-status-badge ${cls}">${icon} ${st}</span>`;
                } else {
                    const dCopy = new Date(yearInt, monthInt - 1, day);
                    dCopy.setHours(0,0,0,0);
                    if (dCopy < today) {
                        statusCell = '<span class="punch-status-badge absent">✗ No Record</span>';
                    } else if (dCopy.getTime() === today.getTime()) {
                        statusCell = '<span class="punch-status-badge no-record">Today</span>';
                    } else {
                        statusCell = '<span class="punch-status-badge no-record">—</span>';
                    }
                }

                rows += `<tr style="${rowStyle}">
                    <td style="color:#94a3b8;font-family:monospace;font-weight:700;">${dayNum}</td>
                    <td style="color:#64748b;font-size:0.75rem;font-weight:600;">${dayName}</td>
                    <td>${inCell}</td>
                    <td>${outCell}</td>
                    <td>${durCell}</td>
                    <td>${statusCell}</td>
                </tr>`;
            }

            wrap.innerHTML = `
                <table class="punch-log-table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Day</th>
                            <th>Check-In</th>
                            <th>Check-Out</th>
                            <th>Duration</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>${rows}</tbody>
                </table>`;
        })
        .catch(() => {
            wrap.innerHTML = `<div style="padding:40px;text-align:center;color:#f87171;">Network error. Please check your connection.</div>`;
        });
    }

    function formatDateKey(d) {
        return d.getFullYear() + '-' +
            String(d.getMonth()+1).padStart(2,'0') + '-' +
            String(d.getDate()).padStart(2,'0');
    }

    function getMonthName(m) {
        const names = ['','January','February','March','April','May','June','July','August','September','October','November','December'];
        return names[parseInt(m)] || '';
    }

    function exportDeskPunchLogPDF() {
        const month = document.getElementById('deskMonthSel').value;
        const year  = document.getElementById('deskYearSel').value;
        window.open(`/api/staff/my-punch-log?month=${encodeURIComponent(month)}&year=${encodeURIComponent(year)}&format=pdf`, '_blank');
    }

    function exportPunchLogCSV() {
        if (!_punchLogData) { alert('Please load records first.'); return; }
        const records = _punchLogData.records;
        const month   = getMonthName(_punchLogData.month);
        const year    = _punchLogData.year;

        let csv = 'Date,Day,Check-In,Check-Out,Duration,Status\n';
        const startDate = new Date(_punchLogData.start_date);
        const endDate   = new Date(_punchLogData.end_date);
        let d = new Date(startDate);
        while (d <= endDate) {
            const dateStr = formatDateKey(d);
            const dayName = d.toLocaleDateString('en-GB', { weekday: 'short' });
            const dayNum  = d.getDate().toString().padStart(2, '0');
            const rec = records[dateStr];
            csv += `${dateStr},${dayName},${rec ? (rec.in_time||'') : ''},${rec ? (rec.out_time||'') : ''},${rec ? (rec.duration||'') : ''},${rec ? rec.status : (d.getDay()===0||d.getDay()===6?'Weekend':'No Record')}\n`;
            d.setDate(d.getDate() + 1);
        }

        const blob = new Blob([csv], { type: 'text/csv' });
        const url  = URL.createObjectURL(blob);
        const a    = document.createElement('a');
        a.href = url;
        a.download = `Attendance_Log_${month}_${year}.csv`;
        a.click();
        URL.revokeObjectURL(url);
    }

    // ─── DESKTOP LEAVE HISTORY ───
    function loadDeskLeaveHistory() {
        const container = document.getElementById('deskLeaveHistoryContainer');
        if (!container) return;
        container.innerHTML = `<div style="text-align:center;padding:24px;color:#64748b;"><i class="fa-solid fa-spinner fa-spin" style="font-size:1.4rem;display:block;margin-bottom:8px;color:#3b82f6;"></i>Loading...</div>`;

        fetch('/api/staff/leave/my-history')
        .then(r => r.json())
        .then(data => {
            // Update balance cards
            if (data.status === 'SUCCESS') {
                const clTotal  = data.cl_total || 15;
                const clTaken  = data.cl_taken !== undefined ? data.cl_taken : 0;
                const clBal    = Math.max(0, clTotal - clTaken);
                const elTotal  = document.getElementById('deskClTotal');
                const elTaken  = document.getElementById('deskClTaken');
                const elBal    = document.getElementById('deskClBalance');
                if (elTotal) elTotal.textContent = clTotal;
                if (elTaken) elTaken.textContent = clTaken;
                if (elBal)   elBal.textContent   = clBal;
                // Also sync mobile modal balance info
                const clInfo = document.getElementById('clBalanceInfo');
                if (clInfo) clInfo.textContent = `[Total: ${clTotal}, Taken: ${clTaken}]`;
            }

            if (data.status === 'SUCCESS' && data.leaves && data.leaves.length > 0) {
                let html = '';
                data.leaves.forEach(item => {
                    let statusBadge = '<span style="padding:3px 10px;border-radius:20px;font-size:0.67rem;font-weight:800;background:rgba(6,182,212,0.15);color:#06b6d4;border:1px solid rgba(6,182,212,0.3);">Pending HOD</span>';
                    if (item.overall_status === 'Approved')            statusBadge = '<span style="padding:3px 10px;border-radius:20px;font-size:0.67rem;font-weight:800;background:rgba(16,185,129,0.15);color:#34d399;border:1px solid rgba(16,185,129,0.3);">✓ Final Approved</span>';
                    else if (item.overall_status === 'Rejected')       statusBadge = '<span style="padding:3px 10px;border-radius:20px;font-size:0.67rem;font-weight:800;background:rgba(239,68,68,0.15);color:#f87171;border:1px solid rgba(239,68,68,0.3);">✗ Rejected</span>';
                    else if (item.overall_status === 'Pending_Coordinator') statusBadge = '<span style="padding:3px 10px;border-radius:20px;font-size:0.67rem;font-weight:800;background:rgba(245,158,11,0.15);color:#fbbf24;border:1px solid rgba(245,158,11,0.3);">Pending Coordinator</span>';
                    else if (item.overall_status === 'Pending_Principal')   statusBadge = '<span style="padding:3px 10px;border-radius:20px;font-size:0.67rem;font-weight:800;background:rgba(99,102,241,0.15);color:#a5b4fc;border:1px solid rgba(99,102,241,0.3);">Pending Principal</span>';

                    const dateStr = (item.from_date === item.to_date) ? item.from_date : `${item.from_date} → ${item.to_date}`;
                    const cclHtml = item.ccl_date ? `<span style="color:#38bdf8;font-family:monospace;">· CCL: ${item.ccl_date}</span>` : '';

                    html += `<div class="leave-row">
                        <div>
                            <div style="font-weight:800;color:#f1f5f9;font-size:0.88rem;margin-bottom:4px;">
                                ${item.leave_type} <span style="color:#64748b;font-weight:600;">(${item.session_type})</span>
                            </div>
                            <div style="font-size:0.75rem;color:#64748b;">
                                <i class="fa-regular fa-calendar" style="margin-right:4px;"></i>${dateStr} · <strong style="color:#94a3b8;">${item.total_days} day(s)</strong> ${cclHtml}
                            </div>
                            <div style="font-size:0.74rem;color:#475569;margin-top:4px;font-style:italic;">"${item.reason || ''}"</div>
                        </div>
                        <div style="display:flex;flex-direction:column;align-items:flex-end;gap:8px;">
                            ${statusBadge}
                            <a href="/staff/leave/${item.id}/pdf" target="_blank" class="desk-btn-secondary" style="padding:5px 12px;font-size:0.72rem;text-decoration:none;">
                                <i class="fa-solid fa-file-pdf"></i> PDF
                            </a>
                        </div>
                    </div>`;
                });
                container.innerHTML = html;
            } else {
                container.innerHTML = `<div style="text-align:center;padding:32px;color:#64748b;font-size:0.85rem;">
                    <i class="fa-solid fa-folder-open" style="font-size:1.4rem;display:block;margin-bottom:8px;color:#334155;"></i>
                    No leave applications submitted yet.
                </div>`;
            }
        })
        .catch(() => {
            container.innerHTML = `<div style="color:#f87171;padding:16px;">Failed to load leave history.</div>`;
        });
    }

    // ─── DESKTOP PENDING APPROVALS ───
    function loadDeskPendingApprovals() {
        const container = document.getElementById('deskPendingApprovalsContainer');
        if (!container) return;
        container.innerHTML = `<div style="text-align:center;padding:24px;color:#64748b;"><i class="fa-solid fa-spinner fa-spin" style="font-size:1.4rem;display:block;margin-bottom:8px;color:#3b82f6;"></i>Loading...</div>`;

        fetch('/api/staff/leave/pending-approvals')
        .then(r => r.json())
        .then(data => {
            if (data.status === 'SUCCESS' && data.approvals && data.approvals.length > 0) {
                const stage = data.role === 'HOD' ? 'HOD' : (data.role === 'Principal' ? 'Principal' : 'Coordinator');
                let html = '';
                data.approvals.forEach(item => {
                    const cclHtml = item.ccl_date ? `<span style="color:#38bdf8;font-family:monospace;"> · CCL: ${item.ccl_date}</span>` : '';
                    html += `<div style="background:#020617;border:1px solid rgba(245,158,11,0.25);border-radius:12px;padding:16px 18px;margin-bottom:12px;">
                        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;flex-wrap:wrap;gap:8px;">
                            <div>
                                <strong style="color:#f1f5f9;">${item.staff_name}</strong>
                                <span style="color:#64748b;font-size:0.78rem;margin-left:8px;">${item.department}</span>
                            </div>
                            <span style="padding:3px 10px;border-radius:20px;font-size:0.67rem;font-weight:800;background:rgba(245,158,11,0.15);color:#fbbf24;border:1px solid rgba(245,158,11,0.3);">${item.leave_type}</span>
                        </div>
                        <div style="font-size:0.78rem;color:#64748b;margin-bottom:6px;">
                            ${item.from_date} → ${item.to_date} (${item.session_type}) · ${item.total_days} day(s)${cclHtml}
                        </div>
                        <div style="font-size:0.78rem;color:#475569;font-style:italic;margin-bottom:12px;">"${item.reason}"</div>
                        <div style="display:flex;gap:10px;">
                            <button onclick="deskActionApproval(${item.id},'${stage}','Approved')" class="desk-btn-primary" style="flex:1;justify-content:center;padding:8px;">
                                <i class="fa-solid fa-check"></i> Approve
                            </button>
                            <button onclick="deskActionApproval(${item.id},'${stage}','Rejected')" class="desk-btn-secondary" style="flex:1;justify-content:center;padding:8px;border-color:rgba(239,68,68,0.4);color:#f87171;">
                                <i class="fa-solid fa-xmark"></i> Reject
                            </button>
                        </div>
                    </div>`;
                });
                container.innerHTML = html;
            } else {
                container.innerHTML = `<div style="text-align:center;padding:32px;color:#64748b;font-size:0.85rem;">
                    <i class="fa-solid fa-inbox" style="font-size:1.4rem;display:block;margin-bottom:8px;color:#334155;"></i>
                    No pending leave requests in your queue.
                </div>`;
            }
        });
    }

    function deskActionApproval(leaveId, stage, action) {
        const remarks = prompt(`Enter optional remarks for ${action}:`) || '';
        fetch('/api/staff/leave/process-approval', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ leave_id: leaveId, stage, action, remarks })
        })
        .then(r => r.json())
        .then(data => {
            if (data.status === 'SUCCESS') {
                loadDeskPendingApprovals();
            } else {
                alert(data.message || 'Error processing approval.');
            }
        });
    }

    // ─── DESKTOP QUICK-APPLY LEAVE ───
    function deskToggleCclDate() {
        const type = document.getElementById('deskLeaveType').value;
        const box  = document.getElementById('deskCclDateBox');
        if (box) box.style.display = (type === 'Compensatory Casual Leave') ? 'block' : 'none';
    }

    function submitDeskLeaveRequest() {
        const leaveType   = document.getElementById('deskLeaveType').value;
        const sessionType = document.getElementById('deskLeaveSession').value;
        const fromDate    = document.getElementById('deskLeaveFrom').value;
        const toDate      = document.getElementById('deskLeaveTo').value;
        const cclDate     = document.getElementById('deskCclDate').value;
        const reason      = document.getElementById('deskLeaveReason').value.trim();
        const alertEl     = document.getElementById('deskLeaveAlert');
        const btn         = document.getElementById('deskLeaveSubmitBtn');

        const diffMs = new Date(toDate) - new Date(fromDate);
        const totalDays = Math.max(0.5, Math.round((diffMs / 86400000) + 1));

        if (!fromDate || !toDate || !reason) {
            alertEl.style.display = 'block';
            alertEl.style.background = 'rgba(239,68,68,0.15)';
            alertEl.style.color = '#f87171';
            alertEl.style.border = '1px solid rgba(239,68,68,0.3)';
            alertEl.textContent = 'Please fill From Date, To Date, and Reason.';
            return;
        }

        if (leaveType === 'Compensatory Casual Leave' && !cclDate) {
            alertEl.style.display = 'block';
            alertEl.style.background = 'rgba(239,68,68,0.15)';
            alertEl.style.color = '#f87171';
            alertEl.style.border = '1px solid rgba(239,68,68,0.3)';
            alertEl.textContent = 'Please specify the CCL Date.';
            return;
        }

        btn.disabled = true;
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Submitting...';
        alertEl.style.display = 'none';

        fetch('/api/staff/leave/apply', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                leave_type: leaveType,
                session_type: sessionType,
                from_date: fromDate,
                to_date: toDate,
                ccl_date: leaveType === 'Compensatory Casual Leave' ? cclDate : null,
                total_days: totalDays,
                reason: reason,
                work_arrangement: []
            })
        })
        .then(r => r.json())
        .then(data => {
            btn.disabled = false;
            btn.innerHTML = '<i class="fa-solid fa-paper-plane"></i> Submit to HOD';
            alertEl.style.display = 'block';
            if (data.status === 'SUCCESS') {
                alertEl.style.background = 'rgba(16,185,129,0.15)';
                alertEl.style.color = '#34d399';
                alertEl.style.border = '1px solid rgba(16,185,129,0.3)';
                alertEl.textContent = data.message;
                document.getElementById('deskLeaveReason').value = '';
                setTimeout(() => {
                    alertEl.style.display = 'none';
                    loadDeskLeaveHistory();
                }, 1500);
            } else {
                alertEl.style.background = 'rgba(239,68,68,0.15)';
                alertEl.style.color = '#f87171';
                alertEl.style.border = '1px solid rgba(239,68,68,0.3)';
                alertEl.textContent = data.message || 'Failed to submit leave.';
            }
        })
        .catch(() => {
            btn.disabled = false;
            btn.innerHTML = '<i class="fa-solid fa-paper-plane"></i> Submit to HOD';
            alertEl.style.display = 'block';
            alertEl.style.background = 'rgba(239,68,68,0.15)';
            alertEl.style.color = '#f87171';
            alertEl.style.border = '1px solid rgba(239,68,68,0.3)';
            alertEl.textContent = 'Network error. Please try again.';
        });
    }

    // ─── INIT DESKTOP ───
    document.addEventListener('DOMContentLoaded', () => {
        // Set month/year selectors to current month
        const now = new Date();
        const monthSel = document.getElementById('deskMonthSel');
        const yearSel  = document.getElementById('deskYearSel');
        if (monthSel) monthSel.value = String(now.getMonth() + 1);
        if (yearSel)  yearSel.value  = String(now.getFullYear());
    });
    </script>
</body>
</html>
