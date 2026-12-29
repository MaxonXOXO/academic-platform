<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Carmel Student Mobile Dashboard — {{ $student->name }}</title>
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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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

        /* Mobile Header */
        .mobile-header {
            background: rgba(15, 23, 42, 0.95);
            backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--card-border);
            position: sticky;
            top: 0;
            z-index: 100;
            padding: 14px 16px;
            box-shadow: 0 4px 20px -2px rgba(0, 0, 0, 0.5), 0 2px 6px -1px rgba(6, 182, 212, 0.15);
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

        /* Attendance Circular Dial */
        .attendance-dial {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            border: 4px solid var(--accent-emerald);
            background: rgba(16, 185, 129, 0.08);
            margin: 0 auto;
            box-shadow: 0 0 20px rgba(16, 185, 129, 0.2);
        }
        .attendance-dial.warning {
            border-color: var(--accent-amber);
            background: rgba(245, 158, 11, 0.08);
            box-shadow: 0 0 20px rgba(245, 158, 11, 0.2);
        }
        .attendance-dial.danger {
            border-color: var(--accent-rose);
            background: rgba(244, 63, 94, 0.08);
            box-shadow: 0 0 20px rgba(244, 63, 94, 0.2);
        }

        /* Timeline Items */
        .timeline-item {
            background: rgba(30, 41, 59, 0.6);
            border-left: 4px solid var(--accent-cyan);
            border-radius: 12px;
            padding: 14px 16px;
            margin-bottom: 10px;
        }
        .timeline-item.present { border-left-color: var(--accent-emerald); }
        .timeline-item.absent { border-left-color: var(--accent-rose); }
        .timeline-item.not-marked { border-left-color: #64748b; }
        .timeline-item.special-hour { border-left-color: var(--accent-purple); }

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
            padding: 10px 6px;
            z-index: 1000;
        }
        .nav-link-mobile {
            color: #94a3b8;
            text-decoration: none;
            display: flex;
            flex-direction: column;
            align-items: center;
            font-size: 0.78rem;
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
            font-size: 1.25rem;
        }

        .badge-app {
            font-size: 0.78rem;
            padding: 5px 10px;
            border-radius: 8px;
            font-weight: 700;
        }

        .avatar-mobile {
            width: 52px;
            height: 52px;
            border-radius: 50%;
            border: 2px solid var(--accent-cyan);
            object-fit: cover;
        }

        .time-pill {
            font-size: 0.76rem;
            color: #94a3b8;
            font-weight: 600;
            background: rgba(15, 23, 42, 0.6);
            padding: 3px 8px;
            border-radius: 6px;
            border: 1px solid rgba(255,255,255,0.05);
        }

        /* Stat Mini Card */
        .stat-card {
            background: rgba(30, 41, 59, 0.4);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 14px;
            padding: 14px;
        }

        .form-control, .form-select {
            font-size: 0.88rem !important;
            padding: 8px 12px;
            background-color: #0f172a !important;
            color: #ffffff !important;
            border-color: #334155 !important;
        }

        .form-label {
            font-size: 0.82rem !important;
            font-weight: 700;
            color: #f8fafc !important;
        }

        .btn-cyan {
            background-color: #06b6d4 !important;
            color: #0f172a !important;
            font-weight: 800 !important;
            border: none !important;
            opacity: 1 !important;
            transition: all 0.2s ease-in-out;
        }
        .btn-cyan:hover, .btn-cyan:focus, .btn-cyan:active {
            background-color: #22d3ee !important;
            color: #0f172a !important;
            box-shadow: 0 0 15px rgba(6, 182, 212, 0.4) !important;
        }
        .btn-outline-cyan {
            background-color: #06b6d4 !important;
            color: #0f172a !important;
            border: 1.5px solid #06b6d4 !important;
            font-weight: 800 !important;
            opacity: 1 !important;
        }
        .btn-outline-cyan:hover {
            background-color: #22d3ee !important;
            color: #0f172a !important;
        }
        .w-full {
            width: 100% !important;
        }
        .cursor-pointer {
            cursor: pointer !important;
        }

        .fade-in {
            animation: fadeIn 0.3s ease-in-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(6px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .brand-title {
            font-weight: 900 !important;
            letter-spacing: -0.3px;
            background: linear-gradient(135deg, #38bdf8 0%, #818cf8 50%, #c084fc 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        [data-theme="light"] .brand-title {
            background: linear-gradient(135deg, #0284c7 0%, #4f46e5 50%, #7e22ce 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .badge-student-app {
            background-color: rgba(6, 182, 212, 0.18) !important;
            color: #38bdf8 !important;
            border: 1px solid rgba(6, 182, 212, 0.35) !important;
            border-radius: 6px !important;
        }

        .badge-reg {
            background-color: rgba(6, 182, 212, 0.15) !important;
            color: #38bdf8 !important;
            border: 1px solid rgba(6, 182, 212, 0.35) !important;
        }
        [data-theme="light"] .badge-reg {
            background-color: rgba(2, 132, 199, 0.1) !important;
            color: #0284c7 !important;
            border: 1px solid rgba(2, 132, 199, 0.35) !important;
        }

        .badge-sem {
            background-color: rgba(139, 92, 246, 0.15) !important;
            color: #c084fc !important;
            border: 1px solid rgba(139, 92, 246, 0.35) !important;
        }
        [data-theme="light"] .badge-sem {
            background-color: rgba(126, 34, 206, 0.1) !important;
            color: #7e22ce !important;
            border: 1px solid rgba(126, 34, 206, 0.35) !important;
        }

        /* Dark/Light Mode Theme Variations */
        [data-theme="light"] {
            --app-bg: #f8fafc;
            --card-bg: #ffffff;
            --card-border: rgba(0, 0, 0, 0.08);
        }
        [data-theme="light"] body,
        [data-theme="light"] .mobile-container {
            background-color: #f8fafc !important;
            color: #0f172a !important;
        }
        [data-theme="light"] .mobile-header {
            background: rgba(255, 255, 255, 0.95) !important;
            border-bottom-color: rgba(0, 0, 0, 0.08) !important;
            box-shadow: 0 4px 18px -2px rgba(0, 0, 0, 0.08), 0 2px 6px -1px rgba(2, 132, 199, 0.1) !important;
        }
        [data-theme="light"] .app-card {
            background: #ffffff !important;
            border-color: rgba(0, 0, 0, 0.08) !important;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.04) !important;
        }
        [data-theme="light"] .text-white {
            color: #0f172a !important;
        }
        [data-theme="light"] .text-secondary {
            color: #64748b !important;
        }
        [data-theme="light"] .text-cyan {
            color: #0284c7 !important;
        }
        [data-theme="light"] .brand-title {
            background: linear-gradient(135deg, #0284c7 0%, #4f46e5 50%, #7e22ce 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        [data-theme="light"] .badge-student-app {
            background-color: rgba(2, 132, 199, 0.12) !important;
            color: #0369a1 !important;
            border: 1px solid rgba(2, 132, 199, 0.35) !important;
        }
        [data-theme="light"] .bg-dark {
            background-color: #f1f5f9 !important;
            color: #0f172a !important;
            border-color: rgba(0, 0, 0, 0.08) !important;
        }
        [data-theme="light"] .bottom-nav {
            background: rgba(255, 255, 255, 0.96) !important;
            border-top-color: rgba(0, 0, 0, 0.08) !important;
        }
        [data-theme="light"] .timeline-item {
            background: #f1f5f9 !important;
        }
        [data-theme="light"] .table-dark {
            background-color: #ffffff !important;
            color: #0f172a !important;
        }
        [data-theme="light"] .stat-card {
            background: #ffffff !important;
            border-color: rgba(0, 0, 0, 0.08) !important;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.03) !important;
        }
        .theme-toggle-btn {
            border: 1px solid var(--card-border);
            background: rgba(255, 255, 255, 0.05);
            transition: all 0.2s ease;
        }
        [data-theme="light"] .theme-toggle-btn {
            background: #e2e8f0;
            color: #0f172a;
            border-color: #cbd5e1;
        }
    </style>
</head>
<body>

    <div class="mobile-container">

        <!-- Top App Bar -->
        <div class="mobile-header d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-3">
                <img src="{{ asset('logo.jpg') }}" alt="Carmel Linx" class="rounded-circle" style="width: 38px; height: 38px; object-fit: cover; border: 1.5px solid #06b6d4; box-shadow: 0 0 10px rgba(6, 182, 212, 0.4);">
                <div class="ms-1">
                    <h5 class="fw-black mb-0 brand-title" style="font-size: 1.25rem;">Carmel Linx</h5>
                    <div class="d-flex align-items-center mt-0.5">
                        <span class="badge badge-student-app fw-extrabold px-2.5 py-1" style="font-size: 0.82rem; letter-spacing: 0.2px;">
                            <i class="fa-solid fa-user-graduate me-1"></i> Student App
                        </span>
                    </div>
                </div>
            </div>
            <div class="d-flex align-items-center gap-1.5">
                <button onclick="toggleTheme()" class="btn btn-sm px-2 py-1 rounded-pill fw-bold theme-toggle-btn" style="font-size: 0.7rem;" title="Toggle Light / Dark Mode">
                    <i id="themeIcon" class="fa-solid fa-sun text-warning"></i>
                </button>
                <a href="{{ url('/logout') }}" onclick="localStorage.removeItem('carmel_remember_token'); localStorage.removeItem('carmel_remember_role'); return confirm('Are you sure you want to logout?');" class="btn btn-sm btn-outline-danger px-2 py-1 rounded-pill" style="font-size: 0.7rem;" title="Sign Out">
                    <i class="fa-solid fa-power-off"></i> Sign Out
                </a>
            </div>
        </div>

        <!-- Scrollable Main View Container -->
        <div class="p-3">

            <!-- Student Profile Header Card -->
            <div class="app-card">
                <div class="d-flex align-items-center gap-3">
                    <div class="position-relative flex-shrink-0">
                        @if($student->photo_url)
                            <img src="{{ $student->photo_url }}" alt="{{ $student->name }}" class="avatar-mobile">
                        @else
                            <div class="avatar-mobile bg-dark text-cyan d-flex align-items-center justify-content-center fw-extrabold fs-5">
                                {{ strtoupper(substr($student->name, 0, 2)) }}
                            </div>
                        @endif
                        <span class="position-absolute bottom-0 end-0 rounded-circle" style="width: 12px; height: 12px; background-color: #10b981; border: 2px solid #0f172a; box-shadow: 0 0 0 1px rgba(52, 211, 153, 0.4);" title="Online"></span>
                    </div>
                    <div class="flex-grow-1 overflow-hidden">
                        <h6 class="fw-extrabold text-white mb-0 text-truncate" style="font-size: 1rem;">{{ $student->name }}</h6>
                        <div class="d-flex align-items-center gap-1.5 mt-1 flex-wrap">
                            <span class="badge badge-reg badge-app">Reg: {{ $student->reg_no }}</span>
                            <span class="badge badge-sem badge-app">Sem {{ $student->semester }} ({{ $student->branch }})</span>
                        </div>
                    </div>
                </div>

                @if($tutor && $tutor->name)
                <div class="mt-3 pt-2 border-top border-secondary border-opacity-25 d-flex align-items-center justify-content-between">
                    <span class="text-secondary small" style="font-size: 0.78rem;">Class Tutor: <strong class="text-white">{{ $tutor->name }}</strong></span>
                    @if($tutor->mobile_no)
                    <a href="tel:{{ $tutor->mobile_no }}" class="btn btn-sm btn-success px-2.5 py-1 rounded-pill fw-bold" style="font-size: 0.72rem;">
                        <i class="fa-solid fa-phone me-1"></i> Call Tutor
                    </a>
                    @endif
                </div>
                @endif
            </div>

            <!-- TAB 1: HOME / DASHBOARD OVERVIEW -->
            <div id="tab-home" class="tab-pane fade-in">

                <!-- S6 Open Elective Registration Banner (For 5th Semester Students) -->
                @if(($student->semester ?? session('semester')) == 5)
                @php
                    $oeSettings = null;
                    $oeReg = null;
                    try {
                        $oeSettings = \App\Models\OeSetting::getActiveSettings();
                        $admNoForOe = $student->adm_no ?? null;
                        if ($admNoForOe) {
                            $oeReg = \App\Models\OeRegistration::with('allottedCourse')
                                ->where('student_adm_no', $admNoForOe)
                                ->first();
                        }
                    } catch (\Throwable $e) {}
                @endphp
                <div class="app-card border border-cyan border-opacity-50 shadow-lg mb-3" style="background: linear-gradient(135deg, rgba(6, 182, 212, 0.15) 0%, rgba(15, 23, 42, 0.98) 100%);">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="badge px-2.5 py-1 rounded-pill" style="background: rgba(6, 182, 212, 0.2); color: #38bdf8; border: 1px solid rgba(56, 189, 248, 0.4); font-size: 0.68rem; font-weight: 800;">
                            <i class="fa-solid fa-graduation-cap me-1"></i> SEMESTER 6 REV 2021
                        </span>
                        @if($oeReg && $oeReg->is_internship_exempt)
                        <span class="badge bg-warning bg-opacity-20 text-warning border border-warning border-opacity-40" style="font-size: 0.65rem; font-weight: 800;">
                            <i class="fa-solid fa-briefcase me-1"></i> INTERNSHIP EXEMPTED
                        </span>
                        @elseif($oeReg && $oeReg->allottedCourse && !($oeSettings->is_released_to_hods ?? false))
                        <span class="badge bg-warning bg-opacity-20 text-warning border border-warning border-opacity-40" style="font-size: 0.65rem; font-weight: 800;">
                            <i class="fa-solid fa-triangle-exclamation me-1"></i> TRIAL ALLOTMENT ONLY
                        </span>
                        @elseif($oeReg && $oeReg->allottedCourse && ($oeSettings->is_released_to_hods ?? false))
                        <span class="badge bg-success bg-opacity-20 text-success border border-success border-opacity-40" style="font-size: 0.65rem; font-weight: 800;">
                            <i class="fa-solid fa-circle-check me-1"></i> FINAL ALLOTMENT
                        </span>
                        @else
                        <span class="badge bg-danger bg-opacity-20 text-rose-300 border border-danger border-opacity-30" style="font-size: 0.68rem; font-weight: 800;">
                            <i class="fa-solid fa-fire me-1"></i> OPEN ELECTIVE
                        </span>
                        @endif
                    </div>
                    <h6 class="fw-bold text-white mb-1" style="font-size: 0.92rem;">Open Elective Course Registration</h6>
                    @if($oeReg && $oeReg->is_internship_exempt)
                        <div class="p-2.5 rounded-3 mb-2.5" style="background: rgba(245, 158, 11, 0.14); border: 1px solid rgba(245, 158, 11, 0.45);">
                            <div class="fw-bold text-warning" style="font-size: 0.76rem;">
                                Exempted from Semester 6 Open Elective due to Industrial Internship.
                            </div>
                        </div>
                    @elseif($oeReg && $oeReg->allottedCourse)
                        @if(!($oeSettings->is_released_to_hods ?? false))
                        <div class="p-2.5 rounded-3 mb-2.5" style="background: rgba(245, 158, 11, 0.14); border: 1px solid rgba(245, 158, 11, 0.45);">
                            <div class="fw-bold text-warning mb-1" style="font-size: 0.78rem;">
                                TRIAL ALLOTMENT - {{ $oeReg->allottedCourse->course_title }} ({{ $oeReg->allottedCourse->course_code }})
                            </div>
                            <div class="text-warning-emphasis" style="font-size: 0.7rem; color: #fde68a; line-height: 1.35;">
                                <strong>Warning:</strong> This is a <strong>Trial Allotment Only</strong> (not final). Registration is continuing and students may be removed after internship registration. After the due date, the Principal will confirm the final allocation to HODs — <strong>your final option may change</strong>.
                            </div>
                        </div>
                        @else
                        @php
                            $mobOptLabel = null;
                            if ($oeReg->allotted_course_id == $oeReg->option_1_course_id) $mobOptLabel = 'Option 1';
                            elseif ($oeReg->allotted_course_id == $oeReg->option_2_course_id) $mobOptLabel = 'Option 2';
                            elseif ($oeReg->allotted_course_id == $oeReg->option_3_course_id) $mobOptLabel = 'Option 3';
                            elseif ($oeReg->allotted_course_id == $oeReg->option_4_course_id) $mobOptLabel = 'Option 4';
                            elseif ($oeReg->allotted_course_id == $oeReg->option_5_course_id) $mobOptLabel = 'Option 5';
                            $mobAsOn = $oeSettings->released_at ? \Carbon\Carbon::parse($oeSettings->released_at)->format('d M Y') : now()->format('d M Y');
                        @endphp
                        <div class="p-2.5 rounded-3 mb-2.5" style="background: rgba(16, 185, 129, 0.14); border: 1px solid rgba(16, 185, 129, 0.45);">
                            <div class="fw-bold text-success" style="font-size: 0.78rem;">
                                FINAL ALLOTMENT - Open Elective: "{{ $oeReg->allottedCourse->course_title }} ({{ $oeReg->allottedCourse->course_code }})"
                            </div>
                            <div class="mt-1 d-flex flex-wrap align-items-center gap-2" style="font-size: 0.7rem; color: #a7f3d0;">
                                @if($mobOptLabel)
                                    <span><strong>Allotted Option:</strong> {{ $mobOptLabel }}</span>
                                @elseif($oeReg->allocation_source === 'admin_unregistered_allot' || !$oeReg->hasAllFiveOptions())
                                    <span style="color: #fde68a;"><strong>Status:</strong> Unregistered (Allotted by Admin)</span>
                                @else
                                    <span><strong>Allotted by Admin</strong></span>
                                @endif
                                <span>&bull;</span>
                                <span>As on {{ $mobAsOn }}</span>
                            </div>
                        </div>
                        @endif
                    @elseif($oeReg)
                    <p class="text-info mb-2.5" style="font-size: 0.74rem; line-height: 1.35;">
                        5 preferences submitted. Pending trial/final allotment by the Principal.
                    </p>
                    @else
                    <p class="text-secondary mb-2.5" style="font-size: 0.74rem; line-height: 1.35;">
                        Rank your 5 preferences across disciplines (excluding {{ $student->branch ?? session('userBranch') }}). Late registrations will get only remaining available slots from the 5 courses.
                    </p>
                    @endif
                    <a href="/student/open-elective" class="btn btn-sm btn-cyan w-100 fw-bold py-1.5 rounded-pill shadow-sm d-flex align-items-center justify-center gap-2" style="font-size: 0.78rem;">
                        <i class="fa-solid fa-arrow-right-to-bracket"></i> {{ $oeReg ? 'View Open Elective Status & Options' : 'Select Open Elective Courses Now' }}
                    </a>
                </div>
                @endif

                <!-- Executive Flash Notice Banner (Student Mobile) -->
                <div id="studentExecutiveFlashNoticeBanner" class="mb-3 d-none"></div>

                <!-- Urgent Evening Pre-Class Alert Banner (Mobile) -->
                <div id="mobilePreClassAlertBanner" class="app-card border border-warning border-opacity-50 bg-gradient d-none mb-3" style="background: linear-gradient(135deg, rgba(245, 158, 11, 0.2) 0%, rgba(15, 23, 42, 0.95) 100%);">
                    <div class="d-flex align-items-start gap-2.5">
                        <div class="p-2 rounded-3 bg-warning bg-opacity-20 text-warning">
                            <i class="fa-solid fa-bolt fs-5"></i>
                        </div>
                        <div class="flex-grow-1 overflow-hidden">
                            <div class="d-flex align-items-center justify-content-between mb-1">
                                <span class="badge bg-warning text-dark fw-black" style="font-size: 0.68rem; letter-spacing: 0.3px;">⚡ Pre-Class Alert</span>
                                <small id="mobileAlertTargetDate" class="text-warning font-mono" style="font-size: 0.68rem;"></small>
                            </div>
                            <h6 id="mobileAlertTitle" class="fw-bold text-white mb-1 text-truncate" style="font-size: 0.88rem;"></h6>
                            <p id="mobileAlertInstruction" class="text-secondary mb-2" style="font-size: 0.75rem; line-height: 1.3;"></p>
                            <div class="d-flex align-items-center gap-2">
                                <button type="button" onclick="openMobileMaterialsModal()" class="btn btn-sm btn-warning text-dark fw-bold px-3 py-1 rounded-pill" style="font-size: 0.72rem;">
                                    <i class="fa-solid fa-folder-open me-1"></i> Open Study Vault
                                </button>
                                <button type="button" onclick="acknowledgeMobileVlmNotice()" id="btnAckMobileVlm" class="btn btn-sm btn-outline-light px-2.5 py-1 rounded-pill" style="font-size: 0.72rem;">
                                    Acknowledge
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Official Tutor Attendance & SBTE Exam Eligibility Card -->
                <div class="app-card border border-cyan border-opacity-40 shadow-lg mb-3" style="background: linear-gradient(145deg, rgba(15, 23, 42, 0.98) 0%, rgba(30, 41, 59, 0.95) 100%);">
                    <div class="d-flex align-items-center justify-content-between mb-2 pb-2 border-bottom border-secondary border-opacity-25">
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge px-2.5 py-1 rounded-pill" style="background: rgba(6, 182, 212, 0.15); color: #22d3ee; border: 1px solid rgba(6, 182, 212, 0.35); font-size: 0.7rem; font-weight: 800;">
                                <i class="fa-solid fa-certificate me-1"></i> {{ ($tutorOfficialAttendance ?? null) ? 'OFFICIAL TUTOR ATTENDANCE' : 'DAILY CLASS LOG ATTENDANCE' }}
                            </span>
                        </div>
                        <span class="badge px-2.5 py-1 rounded-pill {{ ($effectiveExamPct ?? $overallAttendancePct) >= 75 ? 'bg-success bg-opacity-20 text-emerald-400 border border-success border-opacity-30' : (($effectiveExamPct ?? $overallAttendancePct) >= 65 ? 'bg-warning bg-opacity-20 text-amber-400 border border-warning border-opacity-30' : 'bg-danger bg-opacity-20 text-rose-400 border border-danger border-opacity-30') }}" style="font-size: 0.7rem; font-weight: 800;">
                            {{ $examEligibility['status'] ?? 'Eligible' }}
                        </span>
                    </div>

                    <div class="d-flex align-items-center justify-content-between my-2">
                        <div>
                            <span class="text-secondary d-block uppercase fw-bold" style="font-size: 0.68rem; letter-spacing: 0.5px;">Final Eligibility Percentage</span>
                            <div class="d-flex align-items-baseline gap-2">
                                <h2 class="fw-black mb-0 font-monospace {{ ($effectiveExamPct ?? $overallAttendancePct) >= 75 ? 'text-emerald-400' : (($effectiveExamPct ?? $overallAttendancePct) >= 65 ? 'text-amber-400' : 'text-rose-400') }}" style="font-size: 2.2rem; line-height: 1.1;">
                                    {{ number_format(($effectiveExamPct ?? $overallAttendancePct), 1) }}%
                                </h2>
                                @if($tutorOfficialAttendance ?? null)
                                    <span class="badge bg-info bg-opacity-15 text-cyan border border-info border-opacity-25" style="font-size: 0.65rem;">
                                        <i class="fa-solid fa-check-double me-1"></i> Verified by Tutor
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="text-end">
                            <div class="fw-bold text-white mb-0 font-monospace" style="font-size: 1.05rem;">
                                {{ ($tutorOfficialAttendance ?? null) ? $tutorOfficialAttendance->attended_hours : $totalAttendedClasses }}
                                <span class="text-secondary fs-6 fw-normal">/ {{ ($tutorOfficialAttendance ?? null) ? $tutorOfficialAttendance->total_hours : $totalConductedClasses }} hrs</span>
                            </div>
                            <small class="text-secondary d-block" style="font-size: 0.68rem;">Attended / Conducted</small>
                            <small class="text-cyan d-block font-mono" style="font-size: 0.68rem;">Daily Log: {{ number_format($overallAttendancePct, 1) }}%</small>
                        </div>
                    </div>

                    <div class="p-2 px-2.5 rounded-3 mt-2 bg-slate-900 bg-opacity-70 border border-secondary border-opacity-20 d-flex align-items-center justify-content-between" style="font-size: 0.72rem;">
                        <span class="text-slate-300">
                            <i class="fa-solid fa-gavel me-1 text-warning"></i>
                            <strong>{{ $examEligibility['rule'] ?? 'SBTE' }}:</strong> {{ $examEligibility['decision'] ?? 'Eligible to appear for ESE.' }}
                        </span>
                    </div>
                </div>

                <!-- Exam Hall Ticket Actions (No Due Slip & Attendance Certificate) -->
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <button type="button" onclick="openNoDueModal()" class="btn btn-dark border border-cyan border-opacity-30 w-full text-start p-2.5 rounded-3 d-flex align-items-center gap-2.5 shadow-sm text-decoration-none" style="background: rgba(15, 23, 42, 0.9);">
                            <div class="p-2 rounded-circle bg-cyan bg-opacity-15 text-cyan flex-shrink-0" style="width: 38px; height: 38px; display: flex; align-items: center; justify-content: center;">
                                <i class="fa-solid fa-ticket-simple fs-5"></i>
                            </div>
                            <div class="overflow-hidden">
                                <strong class="text-white d-block text-truncate" style="font-size: 0.78rem;">No Due Slip</strong>
                                <small class="{{ ($noDueData['overall_eligible'] ?? true) ? 'text-emerald-400' : 'text-amber-400' }} d-block text-truncate fw-bold" style="font-size: 0.64rem;">
                                    {{ ($noDueData['overall_eligible'] ?? true) ? '✓ Hall Ticket Ready' : '⚠ Dues Pending' }}
                                </small>
                            </div>
                        </button>
                    </div>
                    <div class="col-6">
                        @if(($attendanceCertCondition['is_available'] ?? false))
                            <a href="/student/attendance-certificate/print" target="_blank" class="btn btn-dark border border-emerald-500 border-opacity-30 w-full text-start p-2.5 rounded-3 d-flex align-items-center gap-2.5 shadow-sm text-decoration-none" style="background: rgba(15, 23, 42, 0.9);">
                                <div class="p-2 rounded-circle bg-emerald-500 bg-opacity-15 text-emerald-400 flex-shrink-0" style="width: 38px; height: 38px; display: flex; align-items: center; justify-content: center;">
                                    <i class="fa-solid fa-file-shield fs-5"></i>
                                </div>
                                <div class="overflow-hidden">
                                    <strong class="text-white d-block text-truncate" style="font-size: 0.78rem;">Att. Certificate</strong>
                                    <small class="text-emerald-400 d-block text-truncate fw-bold" style="font-size: 0.64rem;">
                                        <i class="fa-solid fa-print me-1"></i> Print Current Sem
                                    </small>
                                </div>
                            </a>
                        @else
                            <button type="button" onclick="showAttendanceCertConditionAlert()" class="btn btn-dark border border-secondary border-opacity-25 w-full text-start p-2.5 rounded-3 d-flex align-items-center gap-2.5 shadow-sm text-decoration-none" style="background: rgba(15, 23, 42, 0.9);">
                                <div class="p-2 rounded-circle bg-secondary bg-opacity-20 text-secondary flex-shrink-0" style="width: 38px; height: 38px; display: flex; align-items: center; justify-content: center;">
                                    <i class="fa-solid fa-lock fs-5"></i>
                                </div>
                                <div class="overflow-hidden">
                                    <strong class="text-white d-block text-truncate" style="font-size: 0.78rem;">Att. Certificate</strong>
                                    <small class="text-rose-400 d-block text-truncate fw-bold" style="font-size: 0.64rem;">
                                        Shortage / Pending
                                    </small>
                                </div>
                            </button>
                        @endif
                    </div>
                </div>

                <!-- Draft Internal Marks (CIA) Provisional Card -->
                <div class="app-card mb-3">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <h6 class="fw-bold text-white mb-0" style="font-size: 0.92rem;">
                            <i class="fa-solid fa-pen-ruler text-warning me-1.5"></i> Draft Internal Marks (CIA)
                        </h6>
                        <span class="badge px-2.5 py-1 rounded-pill fw-bold" style="background: rgba(245, 158, 11, 0.18); color: #fbbf24; border: 1px solid rgba(245, 158, 11, 0.45); font-size: 0.68rem; letter-spacing: 0.5px;">
                            <i class="fa-solid fa-clock-rotate-left me-1"></i>PROVISIONAL
                        </span>
                    </div>
                    <small class="text-secondary d-block mb-3" style="font-size: 0.72rem; line-height: 1.35;">
                        Semester {{ $classroom->current_semester ?? $student->semester }} subject internal marks entered by faculty. Subject to final review and HOD lock.
                    </small>

                    <div class="space-y-2">
                        @forelse(($draftInternalMarks ?? []) as $m)
                            @php
                                $isBelowMin = ($m['draft_mark'] !== null && !$m['is_pass']);
                                $isPass = ($m['draft_mark'] !== null && $m['is_pass']);
                            @endphp
                            <div class="p-2.5 rounded-3 bg-slate-900 bg-opacity-70 border border-secondary border-opacity-20 mb-2">
                                <div class="d-flex align-items-center justify-content-between mb-1">
                                    <div class="d-flex align-items-center gap-1">
                                        <span class="badge font-mono px-1.5 py-0.5" style="font-size: 0.68rem; background: rgba(56, 189, 248, 0.15); color: #38bdf8; border: 1px solid rgba(56, 189, 248, 0.3);">
                                            {{ $m['subject_code'] }}
                                        </span>
                                        <span class="badge bg-slate-800 text-slate-300 font-normal" style="font-size: 0.62rem; border: 1px solid rgba(255,255,255,0.08);">
                                            {{ $m['subject_type'] }}
                                        </span>
                                    </div>
                                    <div class="text-end">
                                        @if($m['draft_mark'] !== null)
                                            <span class="fw-black font-mono fs-6 {{ $isBelowMin ? 'text-rose-400' : 'text-emerald-400' }}">
                                                {{ number_format($m['draft_mark'], 0) }}
                                            </span>
                                            <span class="text-secondary font-mono" style="font-size: 0.75rem;">/ {{ $m['max_cia'] }}</span>
                                        @else
                                            <span class="badge bg-slate-800 text-slate-400 border border-slate-700 font-mono" style="font-size: 0.65rem;">
                                                Awaiting Entry
                                            </span>
                                        @endif
                                    </div>
                                </div>
                                <div class="d-flex align-items-center justify-content-between gap-2">
                                    <strong class="text-white text-truncate flex-grow-1" style="font-size: 0.78rem; min-width: 0;">
                                        {{ $m['subject_name'] }}
                                    </strong>
                                    <div class="flex-shrink-0 text-end">
                                        @if($isBelowMin)
                                            <span class="badge px-2 py-0.5 rounded-pill shadow-sm" style="background: rgba(225, 29, 72, 0.25); color: #fda4af; border: 1px solid rgba(225, 29, 72, 0.6); font-size: 0.65rem; font-weight: 800;">
                                                <i class="fa-solid fa-triangle-exclamation me-1"></i>BELOW MIN (Min {{ $m['pass_threshold'] }})
                                            </span>
                                        @elseif($isPass)
                                            <span class="badge px-2 py-0.5 rounded-pill shadow-sm" style="background: rgba(16, 185, 129, 0.15); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.35); font-size: 0.65rem; font-weight: 700;">
                                                <i class="fa-solid fa-check me-0.5"></i>PASS (Min {{ $m['pass_threshold'] }})
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center text-secondary py-3 small">
                                No registered subjects found for this semester.
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Class Schedule & Timetable Status -->
                <div class="app-card">
                    <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
                        <h6 class="fw-bold text-white mb-0" style="font-size: 0.95rem;">
                            <i class="fa-solid fa-calendar-xmark me-1 text-cyan"></i> Class Schedule & Timetable
                        </h6>
                        <span class="badge text-cyan font-mono px-2.5 py-1" style="font-size: 0.72rem; background: rgba(56, 189, 248, 0.12); border: 1px solid rgba(56, 189, 248, 0.3);">
                            <i class="fa-solid fa-graduation-cap me-1"></i> Board Exams Period
                        </span>
                    </div>

                    <!-- Campus Event Broadcast Banner for Students -->
                    @if($campusEventToday)
                    <div id="studentCampusEventBanner" class="mb-3 p-3.5 rounded-3 shadow-xl position-relative overflow-hidden" style="background: linear-gradient(145deg, #0f172a 0%, #1e293b 100%); border: 1.5px solid rgba(225, 29, 72, 0.4) !important; border-left: 4px solid #f43f5e !important;">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2 pb-1 border-bottom border-slate-700 border-opacity-40">
                            <span class="badge px-2.5 py-1 rounded-pill" style="background: rgba(16, 185, 129, 0.15); border: 1px solid rgba(16, 185, 129, 0.4); color: #34d399; font-size: 0.68rem; font-weight: 800;">
                                <i class="fa-solid fa-bullhorn text-emerald-400"></i> CAMPUS ANNOUNCEMENT
                            </span>
                            <span class="badge px-2.5 py-1 rounded-pill" style="background: rgba(225, 29, 72, 0.2); border: 1px solid rgba(225, 29, 72, 0.5); color: #fda4af; font-size: 0.68rem; font-weight: 800;">
                                <i class="fa-solid fa-ban me-1 text-rose-400"></i> CLASSES SUSPENDED
                            </span>
                        </div>
                        <h5 class="fw-bold text-white mb-1" style="font-size: 1rem;">
                            {{ $campusEventToday->title ?? '' }}
                        </h5>
                        <p class="text-slate-300 mb-2" style="font-size: 0.78rem; line-height: 1.45;">
                            {{ $campusEventToday->notice_text ?? ($campusEventToday->description ?? '') }}
                        </p>
                        @if($campusEventToday->formatted_reopen_date)
                            <div class="p-2 rounded-2 d-flex align-items-center gap-2 mb-2" style="background: rgba(16, 185, 129, 0.15); border: 1px solid #34d399;">
                                <i class="fa-solid fa-calendar-check text-emerald-400 fs-6"></i>
                                <div style="font-size: 0.72rem; color: #a7f3d0;">
                                    College reopens on <strong>{{ $campusEventToday->formatted_reopen_date }}</strong>
                                </div>
                            </div>
                        @endif
                    </div>
                    @endif

                    @php
                        $hasPublishedSchedule = collect($hourlyStatus ?? [])->contains(fn($h) => !empty($h['subject_code']));
                    @endphp
                    @if($hasPublishedSchedule)
                        <div class="space-y-2">
                            @foreach($hourlyStatus as $slot)
                                <div class="p-2.5 rounded-3 d-flex align-items-center justify-content-between gap-2" style="background: rgba(15, 23, 42, 0.75); border: 1px solid rgba(255, 255, 255, 0.08);">
                                    <div class="flex-grow-1 min-w-0">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="badge bg-slate-800 text-cyan font-mono" style="font-size: 0.65rem;">P{{ $slot['period'] }}</span>
                                            <span class="text-slate-400" style="font-size: 0.68rem;">{{ $slot['time_slot'] }}</span>
                                        </div>
                                        <div class="text-white fw-semibold text-truncate mt-1" style="font-size: 0.8rem;">{{ $slot['subject_name'] }}</div>
                                    </div>
                                    <span class="badge {{ $slot['badge_class'] }}" style="font-size: 0.65rem;">{{ $slot['status'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="p-3.5 rounded-3" style="background: linear-gradient(135deg, rgba(15, 23, 42, 0.95) 0%, rgba(30, 41, 59, 0.9) 100%); border: 1px solid rgba(56, 189, 248, 0.25); border-left: 4px solid #38bdf8;">
                            <div class="d-flex align-items-start gap-3">
                                <div class="p-2.5 rounded-circle flex-shrink-0 d-flex align-items-center justify-content-center" style="background: rgba(56, 189, 248, 0.12); border: 1px solid rgba(56, 189, 248, 0.3); width: 40px; height: 40px;">
                                    <i class="fa-solid fa-calendar-days text-cyan fs-6"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <strong class="text-white d-block mb-1" style="font-size: 0.9rem; font-weight: 800;">Semester {{ $student->semester ?? '' }} Timetable Pending</strong>
                                    <p class="text-slate-300 mb-2" style="font-size: 0.78rem; line-height: 1.45;">
                                        The daily period timetable for your current semester has not been released yet. Once published by your department, today's periods will appear here automatically.
                                    </p>
                                    <div class="pt-1 border-top border-slate-700 border-opacity-50" style="font-size: 0.72rem;">
                                        <span class="text-slate-400">
                                            <i class="fa-solid fa-circle-info text-cyan me-1"></i> Check the <strong>Attendance</strong> tab for subject-wise attendance and marks.
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Quick Action Shortcuts -->
                <div class="app-card">
                    <h6 class="fw-bold text-white mb-3" style="font-size: 0.88rem;">Quick Shortcuts</h6>
                    <div class="row g-2">
                        <div class="col-4">
                            <button type="button" onclick="openMobileMaterialsModal()" class="btn btn-dark border border-warning border-opacity-30 w-full text-start p-2 rounded-3 d-flex flex-column align-items-center text-center text-decoration-none">
                                <i class="fa-solid fa-folder-open text-warning fs-5 mb-1"></i>
                                <strong class="text-white d-block" style="font-size: 0.74rem;">Study Vault</strong>
                                <small class="text-secondary" style="font-size: 0.62rem;">Pre-Class Notes</small>
                            </button>
                        </div>
                        <div class="col-4">
                            <a href="/student/mentoring-diary" class="btn btn-dark border border-secondary border-opacity-25 w-full text-start p-2 rounded-3 d-flex flex-column align-items-center text-center text-decoration-none">
                                <i class="fa-solid fa-book-open text-cyan fs-5 mb-1"></i>
                                <strong class="text-white d-block" style="font-size: 0.74rem;">Mentoring</strong>
                                <small class="text-secondary" style="font-size: 0.62rem;">Bio & Notes</small>
                            </a>
                        </div>
                        <div class="col-4">
                            <button type="button" onclick="toggleMobileLeaveForm()" class="btn btn-dark border border-secondary border-opacity-25 w-full text-start p-2 rounded-3 d-flex flex-column align-items-center text-center text-decoration-none">
                                <i class="fa-solid fa-calendar-minus text-info fs-5 mb-1"></i>
                                <strong class="text-white d-block" style="font-size: 0.74rem;">Apply Leave</strong>
                                <small class="text-secondary" style="font-size: 0.62rem;">Submit Request</small>
                            </button>
                        </div>
                    </div>
                </div>

            </div>

            <!-- TAB 2: ATTENDANCE DETAILED REVIEW -->
            <div id="tab-attendance" class="tab-pane d-none fade-in">
                
                <!-- Hero Attendance Gauge -->
                <div class="app-card text-center">
                    <div class="d-flex align-items-center justify-content-center gap-2 mb-2">
                        <span class="badge px-2.5 py-1 rounded-pill" style="background: rgba(6, 182, 212, 0.15); color: #22d3ee; border: 1px solid rgba(6, 182, 212, 0.35); font-size: 0.7rem; font-weight: 800;">
                            <i class="fa-solid fa-certificate me-1"></i> {{ ($tutorOfficialAttendance ?? null) ? 'OFFICIAL TUTOR ATTENDANCE' : 'DAILY CLASS LOG ATTENDANCE' }}
                        </span>
                    </div>

                    <div class="attendance-dial {{ ($effectiveExamPct ?? $overallAttendancePct) >= 75 ? '' : (($effectiveExamPct ?? $overallAttendancePct) >= 65 ? 'warning' : 'danger') }}">
                        <span class="fw-extrabold fs-4 {{ ($effectiveExamPct ?? $overallAttendancePct) >= 75 ? 'text-emerald-400' : (($effectiveExamPct ?? $overallAttendancePct) >= 65 ? 'text-amber-400' : 'text-rose-400') }}">
                            {{ number_format(($effectiveExamPct ?? $overallAttendancePct), 1) }}%
                        </span>
                    </div>

                    <div class="mt-2">
                        <span class="badge {{ ($effectiveExamPct ?? $overallAttendancePct) >= 75 ? 'bg-success' : (($effectiveExamPct ?? $overallAttendancePct) >= 65 ? 'bg-warning text-dark' : 'bg-danger') }} badge-app">
                            {{ $examEligibility['status'] ?? 'Eligible' }} — {{ $examEligibility['rule'] ?? 'SBTE' }}
                        </span>
                    </div>
                    <small class="text-secondary d-block mt-2" style="font-size: 0.75rem;">
                        Attended: <strong>{{ ($tutorOfficialAttendance ?? null) ? $tutorOfficialAttendance->attended_hours : $totalAttendedClasses }}</strong> / Total Conducted: <strong>{{ ($tutorOfficialAttendance ?? null) ? $tutorOfficialAttendance->total_hours : $totalConductedClasses }}</strong> Hours
                    </small>
                    @if($tutorOfficialAttendance ?? null)
                        <small class="text-cyan d-block font-mono mt-0.5" style="font-size: 0.7rem;">
                            Daily Hour-By-Hour Log: {{ number_format($overallAttendancePct, 1) }}% ({{ $totalAttendedClasses }}/{{ $totalConductedClasses }} hrs)
                        </small>
                    @endif
                </div>

                <!-- Printable Attendance Certificate Banner -->
                <div class="app-card border border-cyan border-opacity-30 mb-3 p-3">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div class="d-flex align-items-center gap-2">
                            <i class="fa-solid fa-file-contract text-cyan fs-4"></i>
                            <div>
                                <strong class="text-white d-block" style="font-size: 0.88rem;">SBTE Attendance Certificate</strong>
                                <small class="text-secondary" style="font-size: 0.72rem;">Current Semester Official Absentee Log & Eligibility</small>
                            </div>
                        </div>
                        @if(($attendanceCertCondition['is_available'] ?? false))
                            <a href="/student/attendance-certificate/print" target="_blank" class="btn btn-sm btn-cyan rounded-pill px-3 py-1 fw-bold" style="font-size: 0.72rem;">
                                <i class="fa-solid fa-print me-1"></i> Print A4
                            </a>
                        @else
                            <button type="button" onclick="showAttendanceCertConditionAlert()" class="btn btn-sm btn-outline-secondary rounded-pill px-2.5 py-1 fw-bold" style="font-size: 0.7rem;">
                                <i class="fa-solid fa-lock me-1"></i> Condition Pending
                            </button>
                        @endif
                    </div>
                    <div class="p-2 rounded-2 bg-slate-900 bg-opacity-60 border border-secondary border-opacity-20 d-flex align-items-center justify-content-between" style="font-size: 0.72rem;">
                        <span class="text-slate-300">
                            <strong>Regulation:</strong> {{ ($scheme ?? 'R21') === 'R26' ? 'Revision 2026 Rule 7' : 'Revision 2021 Clause 10' }}
                        </span>
                        <span class="{{ ($effectiveExamPct ?? $overallAttendancePct) >= 75 ? 'text-emerald-400' : (($effectiveExamPct ?? $overallAttendancePct) >= 65 ? 'text-amber-400' : 'text-rose-400') }} fw-bold">
                            {{ $examEligibility['status'] ?? 'Eligible' }}
                        </span>
                    </div>
                </div>

                <!-- Subject-Wise Attendance Breakdown Table -->
                <div class="app-card">
                    <h6 class="fw-bold text-info mb-3" style="font-size: 0.9rem;">
                        <i class="fa-solid fa-layer-group me-1"></i> Subject-Wise Breakdown
                    </h6>
                    <div class="table-responsive">
                        <table class="table table-dark table-hover align-middle mb-0" style="font-size: 0.78rem;">
                            <thead>
                                <tr class="text-secondary border-bottom border-secondary border-opacity-25">
                                    <th>Subject</th>
                                    <th class="text-center">Attended</th>
                                    <th class="text-center">Conducted</th>
                                    <th class="text-end">Percentage</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($subjectStats as $stat)
                                @php
                                    $bsub = ($batchSubjects ?? collect())->firstWhere('subject_code', $stat['subject_code']);
                                    $offSub = ($bsub && isset($subjectOfficialAttendances)) ? $subjectOfficialAttendances->get($bsub->id) : null;
                                @endphp
                                <tr class="border-bottom border-secondary border-opacity-10">
                                    <td>
                                        <strong class="text-white d-block">{{ $stat['subject_code'] }}</strong>
                                        <small class="text-secondary">{{ $stat['subject_name'] }}</small>
                                    </td>
                                    <td class="text-center fw-bold text-emerald-400">{{ $stat['attended'] }} hrs</td>
                                    <td class="text-center text-slate-300">{{ $stat['conducted'] }} hrs</td>
                                    <td class="text-end">
                                        @if($offSub && $offSub->final_percentage !== null)
                                            <span class="badge {{ $offSub->final_percentage >= 75 ? 'bg-success' : ($offSub->final_percentage >= 65 ? 'bg-warning text-dark' : 'bg-danger') }} badge-app d-block">
                                                {{ number_format($offSub->final_percentage, 1) }}%
                                            </span>
                                            <span class="badge bg-info bg-opacity-20 text-cyan font-mono" style="font-size: 0.58rem; letter-spacing: 0.2px;">Official</span>
                                        @else
                                            <span class="badge {{ $stat['percentage'] >= 75 ? 'bg-success' : ($stat['percentage'] >= 65 ? 'bg-warning text-dark' : 'bg-danger') }} badge-app">
                                                {{ number_format($stat['percentage'], 1) }}%
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center text-secondary py-3">No subject logs recorded yet.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>

            <!-- TAB 3: TASKS & WORKS TO DO -->
            <div id="tab-tasks" class="tab-pane d-none fade-in">
                
                <!-- Quick Tasks Summary Badges -->
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <div class="stat-card border-start border-2 border-info">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="text-secondary uppercase" style="font-size: 0.68rem; font-weight: 700;">Assignments</span>
                                <i class="fa-solid fa-file-pen text-cyan"></i>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-secondary" style="font-size: 0.7rem;">Active: <strong class="text-white" id="mStatAssignActive">0</strong></small>
                                <small class="text-secondary" style="font-size: 0.7rem;">Done: <strong class="text-emerald-400" id="mStatAssignDone">0</strong></small>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="stat-card border-start border-2 border-warning">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="text-secondary uppercase" style="font-size: 0.68rem; font-weight: 700;">Written Tests</span>
                                <i class="fa-solid fa-pen-to-square text-warning"></i>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-secondary" style="font-size: 0.7rem;">Active: <strong class="text-white" id="mStatWrittenActive">0</strong></small>
                                <small class="text-secondary" style="font-size: 0.7rem;">Done: <strong class="text-cyan" id="mStatWrittenDone">0</strong></small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Active Feedback Surveys Section (Rendered dynamically) -->
                <div id="mobileSurveysContainer" class="d-none mb-3"></div>

                <!-- Online MCQ Tests Card -->
                <div class="app-card">
                    <h6 class="fw-bold text-purple mb-3" style="font-size: 0.9rem;">
                        <i class="fa-solid fa-laptop-code me-1"></i> Online MCQ Tests
                    </h6>
                    <div class="space-y-2">
                        @forelse($activeTests as $test)
                        <div class="p-3 rounded-3 bg-dark border border-secondary border-opacity-25 d-flex align-items-center justify-content-between mb-2">
                            <div class="pe-2">
                                <strong class="text-white d-block" style="font-size: 0.85rem;">{{ $test->test_name ?? ($test->title ?? 'Online Test') }}</strong>
                                <small class="text-secondary" style="font-size: 0.72rem;">Duration: {{ $test->duration ?? 30 }} mins | Questions: {{ $test->mcq_count ?? 10 }}</small>
                            </div>
                            <div>
                                @if(!empty($test->is_completed))
                                    <span class="badge bg-success bg-opacity-25 text-emerald-400 border border-success border-opacity-30 px-2.5 py-1 rounded-pill fw-bold" style="font-size: 0.72rem;">
                                        Score: {{ $test->best_score ?? 0 }}/{{ $test->mcq_count ?? 10 }}
                                    </span>
                                @elseif(!empty($test->is_not_started))
                                    <span class="badge bg-secondary bg-opacity-25 text-slate-300 border border-secondary border-opacity-30 px-2.5 py-1 rounded-pill font-mono" style="font-size: 0.7rem;">
                                        Starts {{ \Carbon\Carbon::parse($test->start_time)->format('d M, h:i A') }}
                                    </span>
                                @elseif(!empty($test->is_expired))
                                    <span class="badge bg-danger bg-opacity-25 text-rose-300 border border-danger border-opacity-30 px-2.5 py-1 rounded-pill" style="font-size: 0.7rem;">
                                        Expired
                                    </span>
                                @else
                                    <a href="/student/online-tests/{{ $test->test_id ?? $test->id }}/start" class="btn btn-sm btn-purple px-3 py-1 rounded-pill fw-bold text-white" style="font-size: 0.72rem; background-color: #8b5cf6;">
                                        Launch <i class="fa-solid fa-play ms-1"></i>
                                    </a>
                                @endif
                            </div>
                        </div>
                        @empty
                        <div class="text-center text-secondary py-3" style="font-size: 0.78rem;">
                            No active MCQ tests published at the moment.
                        </div>
                        @endforelse
                    </div>
                </div>

                <!-- Written Tests & Assignments Container -->
                <div class="app-card">
                    <h6 class="fw-bold text-warning mb-3" style="font-size: 0.9rem;">
                        <i class="fa-solid fa-pen-nib me-1"></i> Assignments & Written Submissions
                    </h6>
                    <div id="mobileTasksList" class="space-y-2">
                        <div class="text-center text-secondary py-3" style="font-size: 0.78rem;">
                            Loading active assignments...
                        </div>
                    </div>
                </div>

                <!-- Subject Progress & Syllabus Completion -->
                <div class="app-card">
                    <h6 class="fw-bold text-cyan mb-3" style="font-size: 0.9rem;">
                        <i class="fa-solid fa-book-bookmark me-1"></i> Subject Class & Syllabus Progress
                    </h6>
                    <div id="mobileSubjectProgressContainer" class="space-y-2">
                        <div class="text-center text-secondary py-3" style="font-size: 0.78rem;">
                            Loading subject completion progress...
                        </div>
                    </div>
                </div>

            </div>

            <!-- TAB 4: STATS & ACADEMIC EVALUATION -->
            <div id="tab-stats" class="tab-pane d-none fade-in">
                
                <!-- 4 Key Academic Stat Overview Cards -->
                <div class="row g-2 mb-3">
                    <!-- 1. Cumulative GPA (CGPA) -->
                    <div class="col-6">
                        <div class="app-card h-100 p-3 d-flex flex-column justify-content-between" style="border-left: 3.5px solid #06b6d4;">
                            <div>
                                <div class="d-flex align-items-center justify-content-between mb-1">
                                    <span class="text-secondary text-uppercase fw-bold" style="font-size: 0.65rem; letter-spacing: 0.5px;">Cumulative GPA</span>
                                    <i class="fa-solid fa-graduation-cap text-cyan" style="font-size: 0.85rem;"></i>
                                </div>
                                <div class="d-flex align-items-baseline gap-1 my-1">
                                    <span class="fw-black text-cyan" style="font-size: 1.45rem; line-height: 1;">
                                        {{ $computedCgpa !== null && $computedCgpa > 0 ? number_format($computedCgpa, 2) : 'Awaiting' }}
                                    </span>
                                    @if($computedCgpa !== null && $computedCgpa > 0)
                                        <small class="text-secondary" style="font-size: 0.72rem;">/ 10</small>
                                    @endif
                                </div>
                            </div>
                            <div class="mt-2">
                                <span class="badge px-2 py-0.5 rounded-pill" style="font-size: 0.62rem; background: rgba(6, 182, 212, 0.15); color: #22d3ee; border: 1px solid rgba(6, 182, 212, 0.3);">
                                    {{ $classification ?? 'In Progress' }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- 2. SGPA Trend -->
                    <div class="col-6">
                        <div class="app-card h-100 p-3 d-flex flex-column justify-content-between" style="border-left: 3.5px solid #10b981;">
                            <div>
                                <div class="d-flex align-items-center justify-content-between mb-1">
                                    <span class="text-secondary text-uppercase fw-bold" style="font-size: 0.65rem; letter-spacing: 0.5px;">SGPA Trend</span>
                                    <i class="fa-solid fa-chart-line text-emerald-400" style="font-size: 0.85rem;"></i>
                                </div>
                                @if(!empty($sgpaTrend))
                                    <div class="d-flex flex-wrap gap-1 my-1">
                                        @foreach($sgpaTrend as $semKey => $val)
                                            <span class="badge bg-slate-900 border border-emerald-500/30 text-emerald-300 font-mono" style="font-size: 0.65rem;">
                                                S{{ $semKey }}: <strong class="text-white">{{ number_format($val, 2) }}</strong>
                                            </span>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="my-1">
                                        <span class="fw-black text-emerald-400" style="font-size: 1.1rem; line-height: 1;">
                                            Sem 1–{{ $student->semester }}
                                        </span>
                                    </div>
                                    <small class="text-secondary d-block" style="font-size: 0.65rem;">Board Eval Ongoing</small>
                                @endif
                            </div>
                            <div class="mt-2">
                                <span class="badge px-2 py-0.5 rounded-pill" style="font-size: 0.62rem; background: rgba(16, 185, 129, 0.15); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.3);">
                                    Semester Progress
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- 3. Total Course Activity Points -->
                    <div class="col-6">
                        <div class="app-card h-100 p-3 d-flex flex-column justify-content-between" style="border-left: 3.5px solid #f59e0b;">
                            <div>
                                <div class="d-flex align-items-center justify-content-between mb-1">
                                    <span class="text-secondary text-uppercase fw-bold" style="font-size: 0.65rem; letter-spacing: 0.5px;">Activity Points</span>
                                    <i class="fa-solid fa-star text-amber-400" style="font-size: 0.85rem;"></i>
                                </div>
                                <div class="d-flex align-items-baseline gap-1 my-1">
                                    <span class="fw-black text-amber-400" style="font-size: 1.45rem; line-height: 1;">
                                        {{ (int)$totalActivityPoints }}
                                    </span>
                                    <small class="text-secondary" style="font-size: 0.72rem;">/ {{ $activityGoal }} pts</small>
                                </div>
                                <div class="progress mt-1.5" style="height: 5px; background: rgba(255,255,255,0.08); border-radius: 999px;">
                                    <div class="progress-bar bg-warning" role="progressbar" style="width: {{ min(100, round(($totalActivityPoints / $activityGoal) * 100)) }}%;" aria-valuenow="{{ $totalActivityPoints }}" aria-valuemin="0" aria-valuemax="{{ $activityGoal }}"></div>
                                </div>
                            </div>
                            <div class="mt-2 d-flex align-items-center justify-content-between">
                                <small class="text-secondary" style="font-size: 0.62rem;">{{ $isLet ? 'LET Goal: 40' : 'Goal: 60 pts' }}</small>
                                <button type="button" onclick="toggleActivityForm()" class="btn btn-xs btn-outline-warning py-0 px-1.5 rounded-pill" style="font-size: 0.6rem;">+ Claim</button>
                            </div>
                        </div>
                    </div>

                    <!-- 4. Current Sem Attendance -->
                    <div class="col-6">
                        <div class="app-card h-100 p-3 d-flex flex-column justify-content-between" style="border-left: 3.5px solid {{ $effectiveExamPct >= 75 ? '#10b981' : ($effectiveExamPct >= 65 ? '#f59e0b' : '#f43f5e') }};">
                            <div>
                                <div class="d-flex align-items-center justify-content-between mb-1">
                                    <span class="text-secondary text-uppercase fw-bold" style="font-size: 0.65rem; letter-spacing: 0.5px;">Sem {{ $student->semester }} Attendance</span>
                                    <i class="fa-solid fa-user-check {{ $effectiveExamPct >= 75 ? 'text-emerald-400' : ($effectiveExamPct >= 65 ? 'text-amber-400' : 'text-rose-400') }}" style="font-size: 0.85rem;"></i>
                                </div>
                                <div class="d-flex align-items-baseline gap-1 my-1">
                                    <span class="fw-black {{ $effectiveExamPct >= 75 ? 'text-emerald-400' : ($effectiveExamPct >= 65 ? 'text-amber-400' : 'text-rose-400') }}" style="font-size: 1.45rem; line-height: 1;">
                                        {{ number_format($effectiveExamPct, 1) }}%
                                    </span>
                                </div>
                            </div>
                            <div class="mt-2">
                                <span class="badge px-2 py-0.5 rounded-pill" style="font-size: 0.62rem; {{ $effectiveExamPct >= 75 ? 'background: rgba(16,185,129,0.15); color: #34d399; border: 1px solid rgba(16,185,129,0.3);' : ($effectiveExamPct >= 65 ? 'background: rgba(245,158,11,0.15); color: #fde047; border: 1px solid rgba(245,158,11,0.3);' : 'background: rgba(244,63,94,0.15); color: #fda4af; border: 1px solid rgba(244,63,94,0.3);') }}">
                                    {{ $tutorOfficialAttendance ? 'Official Tutor' : 'Class Log' }} • {{ $examEligibility['status'] ?? 'Eligible' }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Assignments Evaluation Section -->
                <div class="app-card mb-3">
                    <div class="d-flex align-items-center justify-content-between mb-2 flex-wrap gap-2">
                        <div>
                            <h6 class="fw-bold text-white mb-0" style="font-size: 0.92rem;">
                                <i class="fa-solid fa-list-check me-1 text-cyan"></i> Assignments Evaluation
                            </h6>
                            <small class="text-secondary" style="font-size: 0.7rem;">Continuous Internal Evaluation (CIE) Assignments</small>
                        </div>
                        <div class="d-flex align-items-center gap-1">
                            <span class="badge bg-emerald-500/20 text-emerald-400 border border-emerald-500/30" style="font-size: 0.68rem;" title="Attended">
                                {{ $assignmentsStats['attended'] }} Attended
                            </span>
                            @if($assignmentsStats['submitted'] > 0)
                                <span class="badge bg-amber-500/20 text-amber-400 border border-amber-500/30" style="font-size: 0.68rem;" title="Submitted">
                                    {{ $assignmentsStats['submitted'] }} Submitted
                                </span>
                            @endif
                            <span class="badge {{ $assignmentsStats['pending'] > 0 ? 'bg-rose-500/20 text-rose-400 border border-rose-500/30 fw-black' : 'bg-slate-800 text-slate-400' }}" style="font-size: 0.68rem;" title="Pending Works">
                                {{ $assignmentsStats['pending'] }} Pending
                            </span>
                        </div>
                    </div>

                    <!-- Filter pills for Assignments -->
                    <div class="d-flex gap-1 mb-2 pb-1 overflow-x-auto">
                        <button type="button" class="btn btn-xs btn-cyan fw-bold rounded-pill px-2.5 py-1 text-dark assign-filter-btn" data-filter="all" onclick="filterMobileAssignments('all', this)">
                            All ({{ $assignmentsStats['total'] }})
                        </button>
                        <button type="button" class="btn btn-xs btn-outline-danger rounded-pill px-2.5 py-1 assign-filter-btn" data-filter="pending" onclick="filterMobileAssignments('pending', this)">
                            <i class="fa-solid fa-triangle-exclamation me-1"></i>Pending Work ({{ $assignmentsStats['pending'] }})
                        </button>
                        <button type="button" class="btn btn-xs btn-outline-success rounded-pill px-2.5 py-1 assign-filter-btn" data-filter="attended" onclick="filterMobileAssignments('attended', this)">
                            <i class="fa-solid fa-check me-1"></i>Attended ({{ $assignmentsStats['attended'] }})
                        </button>
                    </div>

                    <!-- Assignments Card List -->
                    <div class="space-y-2" id="mobileAssignmentsListContainer">
                        @forelse($assignmentsList as $asgn)
                            @php
                                $aStatus = strtolower($asgn['status']);
                                $isPending = $aStatus === 'pending';
                                $isAttended = $aStatus === 'attended';
                                $isSubmitted = $aStatus === 'submitted';
                            @endphp
                            <div class="assignment-item p-2.5 rounded-3 border mb-2 {{ $isPending ? 'border-rose-500/40 bg-rose-950/20' : ($isAttended ? 'border-emerald-500/30 bg-slate-900/60' : 'border-amber-500/30 bg-amber-950/20') }}"
                                 data-status="{{ $aStatus }}"
                                 style="border-left: 4px solid {{ $isPending ? '#f43f5e' : ($isAttended ? '#10b981' : '#f59e0b') }} !important;">
                                <div class="d-flex align-items-center justify-content-between gap-2">
                                    <div class="flex-grow-1" style="min-width: 0;">
                                        <div class="d-flex align-items-center gap-1.5 mb-0.5">
                                            <span class="badge bg-slate-800 text-cyan font-mono" style="font-size: 0.65rem;">{{ $asgn['subject_code'] }}</span>
                                            <span class="badge bg-secondary bg-opacity-30 text-slate-300 font-mono" style="font-size: 0.65rem;">{{ $asgn['co_tag'] }}</span>
                                        </div>
                                        <strong class="text-white d-block text-truncate" style="font-size: 0.84rem;">
                                            {{ $asgn['title'] }}
                                        </strong>
                                        <small class="text-secondary d-block text-truncate" style="font-size: 0.7rem;">
                                            {{ $asgn['subject_name'] }}
                                        </small>
                                    </div>
                                    <div class="text-end flex-shrink-0">
                                        @if($isAttended)
                                            <div class="text-emerald-400 font-black" style="font-size: 1.05rem; line-height: 1.1;">
                                                {{ number_format($asgn['marks_obtained'], 1) }}
                                                <span class="text-secondary" style="font-size: 0.68rem; font-weight: normal;">/ {{ $asgn['max_marks'] }}</span>
                                            </div>
                                            <span class="badge bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 mt-1" style="font-size: 0.62rem;">
                                                <i class="fa-solid fa-check me-0.5"></i> Graded
                                            </span>
                                        @elseif($isSubmitted)
                                            <span class="badge bg-amber-500/20 text-amber-300 border border-amber-500/40" style="font-size: 0.68rem;">
                                                <i class="fa-solid fa-clock me-0.5"></i> Submitted
                                            </span>
                                            <small class="text-secondary d-block mt-0.5" style="font-size: 0.62rem;">Under Review</small>
                                        @else
                                            <span class="badge bg-rose-500/20 text-rose-400 border border-rose-500/40 fw-black" style="font-size: 0.7rem;">
                                                <i class="fa-solid fa-triangle-exclamation me-0.5"></i> PENDING
                                            </span>
                                            <small class="text-rose-400 d-block mt-0.5 fw-semibold" style="font-size: 0.62rem;">Pending Work</small>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center text-secondary py-3" style="font-size: 0.78rem;">
                                No assignments configured for current semester.
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Tests Evaluation Section -->
                <div class="app-card mb-3">
                    <div class="d-flex align-items-center justify-content-between mb-2 flex-wrap gap-2">
                        <div>
                            <h6 class="fw-bold text-white mb-0" style="font-size: 0.92rem;">
                                <i class="fa-solid fa-file-pen me-1 text-purple-400"></i> Tests Evaluation
                            </h6>
                            <small class="text-secondary" style="font-size: 0.7rem;">Written, Practical, Drawing & MCQ Tests</small>
                        </div>
                        <div class="d-flex align-items-center gap-1">
                            <span class="badge bg-emerald-500/20 text-emerald-400 border border-emerald-500/30" style="font-size: 0.68rem;" title="Attended">
                                {{ $testsStats['attended'] }} Attended
                            </span>
                            <span class="badge {{ $testsStats['pending'] > 0 ? 'bg-rose-500/20 text-rose-400 border border-rose-500/30 fw-black' : 'bg-slate-800 text-slate-400' }}" style="font-size: 0.68rem;" title="Pending Tests">
                                {{ $testsStats['pending'] }} Pending
                            </span>
                        </div>
                    </div>

                    <!-- Filter pills for Tests -->
                    <div class="d-flex gap-1 mb-2 pb-1 overflow-x-auto">
                        <button type="button" class="btn btn-xs text-white fw-bold rounded-pill px-2.5 py-1 test-filter-btn" data-filter="all" onclick="filterMobileTests('all', this)" style="background: #a855f7;">
                            All ({{ $testsStats['total'] }})
                        </button>
                        <button type="button" class="btn btn-xs btn-outline-danger rounded-pill px-2.5 py-1 test-filter-btn" data-filter="pending" onclick="filterMobileTests('pending', this)">
                            <i class="fa-solid fa-triangle-exclamation me-1"></i>Pending Tests ({{ $testsStats['pending'] }})
                        </button>
                        <button type="button" class="btn btn-xs btn-outline-success rounded-pill px-2.5 py-1 test-filter-btn" data-filter="attended" onclick="filterMobileTests('attended', this)">
                            <i class="fa-solid fa-check me-1"></i>Attended ({{ $testsStats['attended'] }})
                        </button>
                    </div>

                    <!-- Tests Card List -->
                    <div class="space-y-2" id="mobileTestsListContainer">
                        @forelse($testsList as $testItem)
                            @php
                                $tStatus = strtolower($testItem['status']);
                                $isPending = $tStatus === 'pending';
                                $isAttended = $tStatus === 'attended';
                                $catColor = match($testItem['category'] ?? '') {
                                    'Written Test' => '#38bdf8',
                                    'Practical Test' => '#34d399',
                                    'Drawing Test' => '#f59e0b',
                                    'Online MCQ' => '#c084fc',
                                    default => '#94a3b8'
                                };
                            @endphp
                            <div class="test-item p-2.5 rounded-3 border mb-2 {{ $isPending ? 'border-rose-500/40 bg-rose-950/20' : 'border-emerald-500/30 bg-slate-900/60' }}"
                                 data-status="{{ $tStatus }}"
                                 style="border-left: 4px solid {{ $isPending ? '#f43f5e' : '#10b981' }} !important;">
                                <div class="d-flex align-items-center justify-content-between gap-2">
                                    <div class="flex-grow-1" style="min-width: 0;">
                                        <div class="d-flex align-items-center gap-1.5 mb-0.5">
                                            <span class="badge bg-slate-800 text-slate-300 font-mono" style="font-size: 0.65rem;">{{ $testItem['subject_code'] }}</span>
                                            <span class="badge" style="font-size: 0.63rem; background: rgba(255,255,255,0.06); color: {{ $catColor }}; border: 1px solid {{ $catColor }}40;">
                                                {{ $testItem['category'] }}
                                            </span>
                                            <span class="badge bg-secondary bg-opacity-30 text-slate-300 font-mono" style="font-size: 0.65rem;">{{ $testItem['co_tag'] }}</span>
                                        </div>
                                        <strong class="text-white d-block text-truncate" style="font-size: 0.84rem;">
                                            {{ $testItem['title'] }}
                                        </strong>
                                        <small class="text-secondary d-block text-truncate" style="font-size: 0.7rem;">
                                            {{ $testItem['subject_name'] }}
                                        </small>
                                    </div>
                                    <div class="text-end flex-shrink-0">
                                        @if($isAttended)
                                            <div class="text-emerald-400 font-black" style="font-size: 1.05rem; line-height: 1.1;">
                                                {{ number_format($testItem['marks_obtained'], 1) }}
                                                <span class="text-secondary" style="font-size: 0.68rem; font-weight: normal;">/ {{ $testItem['max_marks'] }}</span>
                                            </div>
                                            <span class="badge bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 mt-1" style="font-size: 0.62rem;">
                                                <i class="fa-solid fa-check me-0.5"></i> Attended
                                            </span>
                                        @else
                                            <span class="badge bg-rose-500/20 text-rose-400 border border-rose-500/40 fw-black" style="font-size: 0.7rem;">
                                                <i class="fa-solid fa-triangle-exclamation me-0.5"></i> PENDING
                                            </span>
                                            <small class="text-rose-400 d-block mt-0.5 fw-semibold" style="font-size: 0.62rem;">Not Attended</small>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center text-secondary py-3" style="font-size: 0.78rem;">
                                No internal tests recorded for current semester.
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Activity Points Goal Tracker & Claims History -->
                <div class="app-card">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <h6 class="fw-bold text-amber mb-0" style="font-size: 0.9rem; color: #f59e0b;">
                            <i class="fa-solid fa-star me-1"></i> Activity Points Claims History
                        </h6>
                        <button type="button" onclick="toggleActivityForm()" class="btn btn-sm btn-outline-warning px-2.5 py-1 rounded-pill" style="font-size: 0.7rem;">
                            <i class="fa-solid fa-plus me-1"></i> Claim Points
                        </button>
                    </div>

                    <!-- Collapsible Activity Claim Form -->
                    <div id="mobileActivityFormCard" class="d-none bg-dark bg-opacity-60 p-3 rounded-3 border border-secondary border-opacity-25 mb-3">
                        <h6 class="fw-bold text-white mb-2" style="font-size: 0.82rem;">Submit Activity Claim</h6>
                        <form id="mobileActivityClaimForm" onsubmit="submitMobileActivityClaim(event)">
                            <div class="mb-2">
                                <label class="form-label text-secondary mb-1" style="font-size: 0.72rem;">Semester</label>
                                <select name="semester" required class="form-select form-select-sm bg-slate-900 text-white border-secondary border-opacity-25">
                                    <option value="1">Sem 1</option>
                                    <option value="2">Sem 2</option>
                                    <option value="3">Sem 3</option>
                                    <option value="4">Sem 4</option>
                                    <option value="5">Sem 5</option>
                                    <option value="6">Sem 6</option>
                                </select>
                            </div>
                            <div class="mb-2">
                                <label class="form-label text-secondary mb-1" style="font-size: 0.72rem;">Activity Segment</label>
                                <select name="activity_segment" required class="form-select form-select-sm bg-slate-900 text-white border-secondary border-opacity-25">
                                    <option value="NCC">NCC</option>
                                    <option value="NSS">NSS</option>
                                    <option value="Sports & Games">Sports & Games</option>
                                    <option value="Cultural Activities">Cultural Activities</option>
                                    <option value="Professional Self Initiatives">Prof. Self Initiatives</option>
                                    <option value="Entrepreneurship and Innovation">Entrepreneurship & Innovation</option>
                                    <option value="Leadership & Management">Leadership & Management</option>
                                </select>
                            </div>
                            <div class="mb-2">
                                <label class="form-label text-secondary mb-1" style="font-size: 0.72rem;">Activity Name</label>
                                <input type="text" name="activity_name" required placeholder="e.g. 1st Prize in Inter-Poly Arts" class="form-control form-control-sm bg-slate-900 text-white border-secondary border-opacity-25">
                            </div>
                            <div class="mb-2">
                                <label class="form-label text-secondary mb-1" style="font-size: 0.72rem;">Level</label>
                                <select name="level" required class="form-select form-select-sm bg-slate-900 text-white border-secondary border-opacity-25">
                                    <option value="Level I - College">Level I - College</option>
                                    <option value="Level II - Zonal">Level II - Zonal</option>
                                    <option value="Level III - State/Univ">Level III - State/Univ</option>
                                    <option value="Level IV - National">Level IV - National</option>
                                </select>
                            </div>
                            <div class="mb-2">
                                <label class="form-label text-secondary mb-1" style="font-size: 0.72rem;">Points Claimed</label>
                                <input type="number" name="points_claimed" required min="1" max="50" class="form-control form-control-sm bg-slate-900 text-white border-secondary border-opacity-25">
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-secondary mb-1" style="font-size: 0.72rem;">Evidence Reference</label>
                                <input type="text" name="document_reference" placeholder="e.g. Hardcopy certificate given to tutor" class="form-control form-control-sm bg-slate-900 text-white border-secondary border-opacity-25">
                            </div>
                            <div id="mobileActivityFormStatus" class="d-none small mb-2 font-bold"></div>
                            <div class="d-flex justify-content-end gap-2">
                                <button type="button" onclick="toggleActivityForm()" class="btn btn-sm btn-secondary px-3" style="font-size: 0.75rem;">Cancel</button>
                                <button type="submit" id="btnSubmitMobileActivity" class="btn btn-sm btn-warning px-3 fw-bold" style="font-size: 0.75rem;">Submit Claim</button>
                            </div>
                        </form>
                    </div>

                    <!-- Verified Claims List -->
                    <div id="mobileActivityClaimsList" class="space-y-2">
                        <div class="text-center text-secondary py-3" style="font-size: 0.78rem;">
                            Loading activity claims...
                        </div>
                    </div>
                </div>

            </div>

            <!-- TAB 5: LEAVE APPLICATION & HISTORY -->
            <div id="tab-leave" class="tab-pane d-none fade-in">
                
                <div class="app-card">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h6 class="fw-bold text-warning mb-0" style="font-size: 0.9rem;">
                            <i class="fa-solid fa-file-signature me-1"></i> Leave Requests & History
                        </h6>
                        <button type="button" onclick="toggleMobileLeaveForm()" class="btn btn-sm btn-outline-warning px-2.5 py-1 rounded-pill" style="font-size: 0.72rem;">
                            <i class="fa-solid fa-plus me-1"></i> Apply Leave
                        </button>
                    </div>

                    <!-- Collapsible Leave Application Form -->
                    <div id="mobileLeaveFormCard" class="d-none bg-dark bg-opacity-60 p-3 rounded-3 border border-secondary border-opacity-25 mb-3">
                        <h6 class="fw-bold text-white mb-2" style="font-size: 0.82rem;">New Leave Application</h6>
                        <form id="mobileLeaveForm" onsubmit="submitStudentMobileLeave(event)">
                            <input type="hidden" name="semester" value="{{ $student->semester }}">
                            <div class="mb-2">
                                <label class="form-label text-secondary mb-1" style="font-size: 0.72rem;">Leave Date</label>
                                <input type="date" name="leave_date" required class="form-control form-control-sm bg-slate-900 text-white border-secondary border-opacity-25" value="{{ \Carbon\Carbon::now()->format('Y-m-d') }}">
                            </div>
                            <div class="mb-2">
                                <label class="form-label text-secondary mb-1" style="font-size: 0.72rem;">Number of Days</label>
                                <select name="no_of_days" required class="form-select form-select-sm bg-slate-900 text-white border-secondary border-opacity-25">
                                    <option value="1">1 Day (Full Day)</option>
                                    <option value="0.5">0.5 Day (Half Day)</option>
                                    <option value="2">2 Days</option>
                                    <option value="3">3 Days</option>
                                    <option value="4">4 Days</option>
                                    <option value="5">5 Days</option>
                                </select>
                            </div>
                            <div class="mb-2">
                                <label class="form-label text-secondary mb-1" style="font-size: 0.72rem;">Reason for Absence</label>
                                <textarea name="reason" required rows="2" placeholder="State valid reason (Medical, Emergency)..." class="form-control form-control-sm bg-slate-900 text-white border-secondary border-opacity-25" style="font-size: 0.78rem;"></textarea>
                            </div>
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" name="parent_informed" id="chkParentInformedMobile" value="1">
                                <label class="form-check-label text-secondary" for="chkParentInformedMobile" style="font-size: 0.75rem;">
                                    Parent / Guardian informed tutor
                                </label>
                            </div>
                            <div id="mobileLeaveFormStatus" class="d-none small mb-2 font-bold"></div>
                            <div class="d-flex justify-end gap-2">
                                <button type="button" onclick="toggleMobileLeaveForm()" class="btn btn-sm btn-secondary px-3" style="font-size: 0.75rem;">Cancel</button>
                                <button type="submit" id="btnSubmitMobileLeave" class="btn btn-sm btn-warning px-3 fw-bold" style="font-size: 0.75rem;">Submit to Tutor</button>
                            </div>
                        </form>
                    </div>

                    <!-- Recent Leave Applications List -->
                    <div class="space-y-2">
                        @forelse($leaveRecords as $record)
                        <div class="p-2.5 rounded-3 bg-dark bg-opacity-40 border border-secondary border-opacity-25 d-flex align-items-center justify-content-between mb-2">
                            <div>
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    <span class="fw-bold text-white" style="font-size: 0.82rem;">
                                        <i class="fa-regular fa-calendar-minus me-1 text-warning"></i>{{ \Carbon\Carbon::parse($record->leave_date)->format('d M Y') }}
                                    </span>
                                    <span class="badge bg-secondary" style="font-size: 0.65rem;">{{ $record->no_of_days }} {{ $record->no_of_days == 1 ? 'Day' : 'Days' }}</span>
                                </div>
                                <small class="text-secondary d-block" style="font-size: 0.72rem;">Reason: {{ $record->reason }}</small>
                                <small class="text-slate-400 d-block mt-0.5" style="font-size: 0.68rem;">
                                    {{ $record->parent_informed ? '✓ Parent Informed' : 'Parent Not Informed' }}
                                </small>
                            </div>
                            <div class="text-end">
                                @if(strtolower($record->status) === 'approved')
                                    <span class="badge bg-success text-white badge-app">Approved</span>
                                @elseif(strtolower($record->status) === 'rejected')
                                    <span class="badge bg-danger text-white badge-app">Rejected</span>
                                @else
                                    <span class="badge bg-warning text-dark badge-app">Pending Review</span>
                                @endif
                            </div>
                        </div>
                        @empty
                        <div class="text-center text-secondary py-3" style="font-size: 0.78rem;">
                            No leave applications submitted yet.
                        </div>
                        @endforelse
                    </div>
                </div>

            </div>

            <!-- TAB 6: PROFILE & ACCOUNT SETTINGS -->
            <div id="tab-profile" class="tab-pane d-none fade-in">
                
                <form id="mobileProfileForm" onsubmit="submitMobileProfileForm(event)" enctype="multipart/form-data" class="pb-5">
                    @csrf

                    <!-- Header Card with Quick Save Action -->
                    <div class="app-card mb-3 p-3 border-cyan border-opacity-30 bg-slate-900 shadow">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h6 class="fw-bold text-white mb-0" style="font-size: 0.95rem; color: #ffffff !important;">
                                    <i class="fa-solid fa-user-pen text-cyan me-1" style="color: #06b6d4 !important;"></i> Update Profile Details
                                </h6>
                                <p class="small mb-0" style="font-size: 0.75rem; color: #cbd5e1 !important;">
                                    Edit personal, guardian & security information
                                </p>
                            </div>
                            <button type="submit" class="btn btn-sm fw-bold px-3 py-1.5 rounded-3 shadow d-flex align-items-center gap-1.5" style="background-color: #06b6d4 !important; color: #0f172a !important; font-size: 0.82rem; font-weight: 800 !important; border: none !important;">
                                <i class="fa-solid fa-floppy-disk"></i> Save
                            </button>
                        </div>
                    </div>

                    <!-- Card 1: Avatar / Profile Picture & Basic Info Header -->
                    <div class="app-card mb-3 text-center p-3">
                        <h6 class="fw-bold text-white mb-3 text-start d-flex align-items-center gap-2" style="font-size: 0.88rem; color: #ffffff !important;">
                            <i class="fa-solid fa-camera text-cyan" style="color: #06b6d4 !important;"></i> Update Profile Picture
                        </h6>
                        
                        <div class="position-relative d-inline-block mb-3">
                            @if(isset($student->photo_url) && !empty($student->photo_url))
                                <img id="mobileAvatarPreview" src="{{ asset($student->photo_url) }}" alt="Student Avatar" class="rounded-circle border border-cyan border-3 shadow" style="width: 90px; height: 90px; object-fit: cover;">
                            @else
                                <div id="mobileAvatarPreviewPlaceholder" class="rounded-circle bg-cyan bg-opacity-20 border border-cyan border-3 d-flex align-items-center justify-content-center text-cyan mx-auto fw-black shadow" style="width: 90px; height: 90px; font-size: 2rem;">
                                    {{ strtoupper(substr($student->name ?? session('userName', 'S'), 0, 1)) }}
                                </div>
                                <img id="mobileAvatarPreview" src="" alt="Student Avatar" class="rounded-circle border border-cyan border-3 shadow d-none" style="width: 90px; height: 90px; object-fit: cover;">
                            @endif
                            <label for="mobilePhotoInput" class="position-absolute bottom-0 end-0 rounded-circle d-flex align-items-center justify-content-center cursor-pointer shadow border border-2 border-dark" style="width: 34px; height: 34px; font-size: 0.9rem; background-color: #06b6d4 !important; color: #0f172a !important;" title="Change Profile Picture">
                                <i class="fa-solid fa-camera"></i>
                            </label>
                            <input type="file" id="mobilePhotoInput" name="photo" accept="image/jpeg,image/png,image/jpg,image/webp" class="d-none" onchange="previewMobileAvatar(event)">
                        </div>

                        <div>
                            <label for="mobilePhotoInput" class="btn fw-bold rounded-pill px-4 py-2 cursor-pointer shadow-sm" style="background-color: #06b6d4 !important; color: #0f172a !important; font-size: 0.85rem; font-weight: 800 !important; border: none !important;">
                                <i class="fa-solid fa-cloud-arrow-up me-1.5"></i> UPLOAD / CHANGE PHOTO
                            </label>
                            <div class="fw-semibold mt-2" style="font-size: 0.75rem; color: #38bdf8 !important;">
                                <i class="fa-solid fa-circle-info me-1"></i> Passport style face photo (JPG, PNG, WebP &lt; 5MB)
                            </div>
                        </div>

                        <hr class="border-secondary opacity-25 my-3">

                        <h6 class="fw-bold text-white mb-1" style="font-size: 1rem; color: #ffffff !important;">{{ $student->name ?? session('userName') }}</h6>
                        <div class="font-monospace fw-bold small mb-2" style="font-size: 0.82rem; color: #38bdf8 !important;">SBTE / PRN No: {{ $student->reg_no ?? session('userId') }}</div>
                        <span class="badge bg-secondary bg-opacity-40 text-white border border-secondary border-opacity-40 px-2.5 py-1" style="font-size: 0.72rem;">
                            {{ $student->branch ?? session('userBranch') }} &bull; Semester {{ $student->semester ?? '1' }}
                        </span>
                    </div>

                    <!-- Card 2: Personal Contact Information -->
                    <div class="app-card mb-3 p-3">
                        <h6 class="fw-bold text-white mb-3 d-flex align-items-center gap-2" style="font-size: 0.88rem; color: #ffffff !important;">
                            <i class="fa-solid fa-id-card text-cyan" style="color: #06b6d4 !important;"></i> Personal Contact Details
                        </h6>

                        <!-- Email -->
                        <div class="mb-3">
                            <label class="form-label mb-1" style="font-size: 0.8rem; font-weight: 700; color: #f8fafc !important;">Student Email Address <span class="text-danger">*</span> <span class="text-info opacity-90 font-normal" style="font-size: 0.72rem;">(Required for Password Recovery)</span></label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-slate-900 border-slate-700" style="color: #06b6d4 !important;"><i class="fa-solid fa-envelope"></i></span>
                                @php
                                    $studentEmailVal = $student->email ?? '';
                                    if (!empty($studentEmailVal) && str_contains(strtolower($studentEmailVal), 'carmelpoly.in')) {
                                        $studentEmailVal = '';
                                    }
                                @endphp
                                <input type="email" name="email" value="{{ $studentEmailVal }}" required class="form-control bg-slate-900 text-white border-slate-700" placeholder="e.g. student@gmail.com" style="font-size: 0.85rem;">
                            </div>
                        </div>

                        <!-- Mobile Number -->
                        <div class="mb-3">
                            <label class="form-label mb-1" style="font-size: 0.8rem; font-weight: 700; color: #f8fafc !important;">Student Mobile Number</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-slate-900 border-slate-700" style="color: #06b6d4 !important;"><i class="fa-solid fa-phone"></i></span>
                                <input type="tel" name="phone" value="{{ $student->phone ?? '' }}" class="form-control bg-slate-900 text-white border-slate-700" placeholder="e.g. 9876543210" style="font-size: 0.85rem;">
                            </div>
                        </div>

                        <!-- Date of Birth -->
                        <div class="mb-2">
                            <label class="form-label mb-1" style="font-size: 0.8rem; font-weight: 700; color: #f8fafc !important;">Date of Birth (DOB)</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-slate-900 border-slate-700" style="color: #06b6d4 !important;"><i class="fa-solid fa-calendar-day"></i></span>
                                <input type="date" name="date_of_birth" value="{{ $student->date_of_birth ?? '' }}" class="form-control bg-slate-900 text-white border-slate-700" style="font-size: 0.85rem;">
                            </div>
                        </div>
                    </div>

                    <!-- Card 3: Parent / Guardian Information -->
                    <div class="app-card mb-3 p-3">
                        <h6 class="fw-bold text-white mb-3 d-flex align-items-center gap-2" style="font-size: 0.88rem; color: #ffffff !important;">
                            <i class="fa-solid fa-users text-cyan" style="color: #06b6d4 !important;"></i> Parent & Guardian Contact Info
                        </h6>

                        <!-- Parent Name -->
                        <div class="mb-3">
                            <label class="form-label mb-1" style="font-size: 0.8rem; font-weight: 700; color: #f8fafc !important;">Parent / Guardian Full Name</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-slate-900 border-slate-700" style="color: #06b6d4 !important;"><i class="fa-solid fa-user-tie"></i></span>
                                <input type="text" name="guardian_name" value="{{ $student->guardian_name ?? '' }}" class="form-control bg-slate-900 text-white border-slate-700" placeholder="Parent or Guardian name" style="font-size: 0.85rem;">
                            </div>
                        </div>

                        <!-- Parent Mobile -->
                        <div class="mb-3">
                            <label class="form-label mb-1" style="font-size: 0.8rem; font-weight: 700; color: #f8fafc !important;">Parent / Guardian Mobile Number</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-slate-900 border-slate-700" style="color: #06b6d4 !important;"><i class="fa-solid fa-mobile-screen"></i></span>
                                <input type="tel" name="guardian_mobile" value="{{ $student->guardian_mobile ?? '' }}" class="form-control bg-slate-900 text-white border-slate-700" placeholder="e.g. 9876543210" style="font-size: 0.85rem;">
                            </div>
                        </div>

                        <!-- Address -->
                        <div class="mb-2">
                            <label class="form-label mb-1" style="font-size: 0.8rem; font-weight: 700; color: #f8fafc !important;">Residential Home Address</label>
                            <textarea name="guardian_address" rows="2" class="form-control form-control-sm bg-slate-900 text-white border-slate-700" placeholder="Permanent home address..." style="font-size: 0.82rem;">{{ $student->guardian_address ?? '' }}</textarea>
                        </div>
                    </div>

                    <!-- Card 4: SBTE Registration & Credentials -->
                    <div class="app-card mb-3 p-3">
                        <h6 class="fw-bold text-white mb-3 d-flex align-items-center gap-2" style="font-size: 0.88rem; color: #ffffff !important;">
                            <i class="fa-solid fa-building-columns text-cyan" style="color: #06b6d4 !important;"></i> SBTE Board Examination Info
                        </h6>

                        <div>
                            <label class="form-label mb-1" style="font-size: 0.8rem; font-weight: 700; color: #f8fafc !important;">SBTE Exam Register Number</label>
                            <input type="text" name="sbte_reg_no" value="{{ $student->sbte_reg_no ?? '' }}" class="form-control form-control-sm bg-slate-900 text-white border-slate-700 font-monospace" placeholder="e.g. 2101021234" style="font-size: 0.85rem;">
                        </div>
                    </div>

                    <!-- Card 5: Account Security / Change Password -->
                    <div class="app-card mb-3 p-3">
                        <h6 class="fw-bold text-white mb-2 d-flex align-items-center gap-2" style="font-size: 0.88rem; color: #ffffff !important;">
                            <i class="fa-solid fa-lock text-cyan" style="color: #06b6d4 !important;"></i> Account Password & Security
                        </h6>
                        <p class="small mb-3" style="font-size: 0.75rem; color: #cbd5e1 !important;">Leave blank if you do not want to change your login password.</p>

                        <div class="mb-2">
                            <label class="form-label mb-1" style="font-size: 0.8rem; font-weight: 700; color: #f8fafc !important;">Current Password</label>
                            <input type="password" name="old_password" id="mOldPwd" placeholder="Current Password" class="form-control form-control-sm bg-slate-900 text-white border-slate-700" style="font-size: 0.85rem;">
                        </div>
                        <div>
                            <label class="form-label mb-1" style="font-size: 0.8rem; font-weight: 700; color: #f8fafc !important;">New Password</label>
                            <input type="password" name="new_password" id="mNewPwd" placeholder="New Password (min 4 characters)" class="form-control form-control-sm bg-slate-900 text-white border-slate-700" style="font-size: 0.85rem;">
                        </div>
                    </div>

                    <!-- Status Alert Banner -->
                    <div id="mProfileStatus" class="d-none p-3 rounded-3 mb-3 small font-bold"></div>

                    <!-- Bottom Main Save Button Container with Ample Bottom Margin -->
                    <div class="p-2 bg-slate-900 rounded-3 border border-slate-700 mb-5 shadow-lg">
                        <button type="submit" id="btnSaveMobileProfile" class="btn w-full py-3 rounded-3 shadow d-flex align-items-center justify-content-center gap-2" style="background-color: #06b6d4 !important; color: #0f172a !important; font-size: 0.95rem; font-weight: 900 !important; border: none !important; letter-spacing: 0.5px;">
                            <i class="fa-solid fa-floppy-disk"></i> SAVE & UPDATE PROFILE DETAILS
                        </button>
                    </div>
                </form>

            </div>

        </div>

        <!-- Bottom Mobile Navigation Bar -->
        <div class="bottom-nav">
            <a href="#" class="nav-link-mobile active" onclick="switchMobileTab(event, 'tab-home', this)">
                <i class="fa-solid fa-house"></i>
                <span>Home</span>
            </a>
            <a href="#" class="nav-link-mobile" onclick="switchMobileTab(event, 'tab-attendance', this)">
                <i class="fa-solid fa-clock"></i>
                <span>Attendance</span>
            </a>
            <a href="#" class="nav-link-mobile" onclick="switchMobileTab(event, 'tab-tasks', this)">
                <i class="fa-solid fa-list-check"></i>
                <span>Tasks</span>
            </a>
            <a href="#" class="nav-link-mobile" onclick="switchMobileTab(event, 'tab-stats', this)">
                <i class="fa-solid fa-chart-line"></i>
                <span>Stats</span>
            </a>
            <a href="#" class="nav-link-mobile" onclick="switchMobileTab(event, 'tab-leave', this)">
                <i class="fa-solid fa-calendar-minus"></i>
                <span>Leave</span>
            </a>
            <a href="#" class="nav-link-mobile" onclick="switchMobileTab(event, 'tab-profile', this)">
                <i class="fa-solid fa-user"></i>
                <span>Profile</span>
            </a>
        </div>

    </div>

    <!-- Mobile Dashboard Logic -->
    <script>
        function switchMobileTab(e, tabId, btn) {
            if (e && e.preventDefault) e.preventDefault();
            document.querySelectorAll('.tab-pane').forEach(el => el.classList.add('d-none'));
            document.querySelectorAll('.nav-link-mobile').forEach(el => el.classList.remove('active'));

            const target = document.getElementById(tabId);
            if (target) {
                target.classList.remove('d-none');
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
            const activeNav = btn || (e ? (e.currentTarget || (e.target && e.target.closest('.nav-link-mobile'))) : null) || document.querySelector(`.nav-link-mobile[onclick*="${tabId}"]`);
            if (activeNav) activeNav.classList.add('active');

            if (tabId === 'tab-tasks') {
                loadMobileWorksToDo();
            } else if (tabId === 'tab-stats') {
                if (typeof loadMobileActivityPoints === 'function') {
                    loadMobileActivityPoints();
                }
            }
        }

        function loadMobileWorksToDo() {
            fetch('/api/student/academic-report')
                .then(res => res.json())
                .then(data => {
                    if (data.status === 'SUCCESS') {
                        // 1. Stats
                        if (data.stats) {
                            document.getElementById('mStatAssignActive').innerText = data.stats.assignments_active || 0;
                            document.getElementById('mStatAssignDone').innerText = data.stats.assignments_submitted || 0;
                            document.getElementById('mStatWrittenActive').innerText = data.stats.written_tests_active || 0;
                            document.getElementById('mStatWrittenDone').innerText = data.stats.written_tests_submitted || 0;
                        }

                        // 2. Active Surveys
                        const surveysContainer = document.getElementById('mobileSurveysContainer');
                        if (data.active_surveys && data.active_surveys.length > 0) {
                            let sHtml = '';
                            data.active_surveys.forEach(srv => {
                                const isExit = srv.type === 'Course Exit';
                                const title = isExit ? 'Course Exit Feedback Survey Active' : 'Mid-Semester Feedback Survey Active';
                                const link = isExit ? `/student/course-exit/${srv.survey_id}` : `/student/survey/${srv.survey_id}`;
                                sHtml += `
                                    <div class="app-card border-start border-3 ${isExit ? 'border-info' : 'border-warning'}">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <div>
                                                <strong class="text-white d-block" style="font-size: 0.84rem;"><i class="fa-solid fa-comments me-1 ${isExit ? 'text-info' : 'text-warning'}"></i> ${title}</strong>
                                                <small class="text-secondary" style="font-size: 0.72rem;">${srv.subject_code} — ${srv.subject_name}</small>
                                            </div>
                                            <a href="${link}" target="_blank" class="btn btn-sm ${isExit ? 'btn-outline-info' : 'btn-outline-warning'} px-2.5 py-1 rounded-pill fw-bold" style="font-size: 0.7rem;">
                                                Take Survey <i class="fa-solid fa-arrow-right ms-1"></i>
                                            </a>
                                        </div>
                                    </div>
                                `;
                            });
                            surveysContainer.innerHTML = sHtml;
                            surveysContainer.classList.remove('d-none');
                        } else {
                            surveysContainer.innerHTML = '';
                            surveysContainer.classList.add('d-none');
                        }

                        // 3. Active Tasks
                        const tasksList = document.getElementById('mobileTasksList');
                        if (data.active_tasks && data.active_tasks.length > 0) {
                            let tHtml = '';
                            data.active_tasks.forEach((t, idx) => {
                                const isExp = t.status === 'Expired' || t.status === 'Completed';
                                const badgeClass = isExp ? 'bg-danger' : 'bg-info text-dark';
                                let qListHtml = '';
                                if (t.questions && t.questions.length > 0) {
                                    qListHtml = `
                                        <div class="mt-2 pt-2 border-top border-secondary border-opacity-25 d-none" id="mTaskQ_${idx}">
                                            <strong class="text-secondary uppercase d-block mb-1" style="font-size:0.68rem;">Questions:</strong>
                                            <ul class="text-slate-300 ps-3 mb-0" style="font-size:0.75rem;">
                                                ${t.questions.map(q => `<li>${q}</li>`).join('')}
                                            </ul>
                                        </div>
                                    `;
                                }
                                let submitBtn = '';
                                if (t.type === 'Assignment' && !isExp) {
                                    submitBtn = `
                                        <button onclick="submitMobileTaskDone('${t.subject_code}', '${t.co_tag}', 'Assignment')" class="btn btn-sm btn-info w-100 mt-2 fw-bold text-dark" style="font-size: 0.72rem;">
                                            <i class="fa-solid fa-check me-1"></i> Mark as Submitted
                                        </button>
                                    `;
                                }
                                tHtml += `
                                    <div class="p-3 rounded-3 bg-dark border border-secondary border-opacity-25 mb-2">
                                        <div class="d-flex align-items-center justify-content-between mb-1">
                                            <div>
                                                <strong class="text-white d-block" style="font-size: 0.84rem;">${t.type} — ${t.co_tag}</strong>
                                                <small class="text-cyan d-block" style="font-size: 0.72rem;">${t.subject_code} - ${t.subject}</small>
                                            </div>
                                            <span class="badge ${badgeClass} badge-app">${t.status}</span>
                                        </div>
                                        <div class="d-flex justify-content-between text-secondary mt-1" style="font-size: 0.7rem;">
                                            <span>Deadline: <strong class="text-white">${t.deadline ? new Date(t.deadline).toLocaleDateString() : '-'}</strong></span>
                                            ${t.questions && t.questions.length > 0 ? `<a href="#" onclick="event.preventDefault(); document.getElementById('mTaskQ_${idx}').classList.toggle('d-none')" class="text-info text-decoration-none"><i class="fa-solid fa-eye me-1"></i> Questions</a>` : ''}
                                        </div>
                                        ${qListHtml}
                                        ${submitBtn}
                                    </div>
                                `;
                            });
                            tasksList.innerHTML = tHtml;
                        } else {
                            tasksList.innerHTML = '<div class="text-center text-secondary py-3" style="font-size: 0.78rem;">No active pending assignments or written tests.</div>';
                        }

                        // 4. Subject Progress
                        const subjContainer = document.getElementById('mobileSubjectProgressContainer');
                        if (data.subject_progress && data.subject_progress.length > 0) {
                            let spHtml = '';
                            data.subject_progress.forEach(sp => {
                                spHtml += `
                                    <div class="p-2.5 rounded-3 bg-dark border border-secondary border-opacity-25 mb-2">
                                        <div class="d-flex justify-content-between align-items-start mb-1">
                                            <div>
                                                <strong class="text-white d-block" style="font-size: 0.82rem;">${sp.subject_code} - ${sp.subject_name}</strong>
                                                <small class="text-secondary" style="font-size: 0.7rem;"><i class="fa-solid fa-user-tie me-1"></i> ${sp.staff_name}</small>
                                            </div>
                                            <span class="badge bg-cyan bg-opacity-20 text-cyan badge-app">${sp.percentage}%</span>
                                        </div>
                                        <div class="progress bg-slate-900 mt-2" style="height: 6px;">
                                            <div class="progress-bar bg-info" role="progressbar" style="width: ${sp.percentage}%"></div>
                                        </div>
                                        <div class="d-flex justify-content-between text-secondary mt-1" style="font-size: 0.68rem;">
                                            <span>Sessions: <strong class="text-white">${sp.completed_sessions}</strong> / ${sp.total_sessions} taught</span>
                                        </div>
                                    </div>
                                `;
                            });
                            subjContainer.innerHTML = spHtml;
                        } else {
                            subjContainer.innerHTML = '<div class="text-center text-secondary py-3" style="font-size: 0.78rem;">No subject progress logs recorded.</div>';
                        }
                    }
                })
                .catch(err => {
                    console.error('Error loading mobile works to do:', err);
                });
        }

        function submitMobileTaskDone(subjectCode, coTag, category) {
            if (!confirm('Mark this task as submitted?')) return;
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            fetch('/api/student/tasks/submit', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ subject_code: subjectCode, co_tag: coTag, category: category, status: 'Submitted' })
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'SUCCESS') {
                    loadMobileWorksToDo();
                } else {
                    alert(data.message || 'Error updating task.');
                }
            });
        }

        function toggleMobileLeaveForm() {
            const leaveTab = document.getElementById('tab-leave');
            if (leaveTab && leaveTab.classList.contains('d-none')) {
                switchMobileTab(null, 'tab-leave');
            }
            const card = document.getElementById('mobileLeaveFormCard');
            if (card) {
                card.classList.toggle('d-none');
                if (!card.classList.contains('d-none')) {
                    card.scrollIntoView({ behavior: 'smooth' });
                }
            }
        }

        function toggleActivityForm() {
            const statsTab = document.getElementById('tab-stats');
            if (statsTab && statsTab.classList.contains('d-none')) {
                switchMobileTab(null, 'tab-stats');
            }
            const card = document.getElementById('mobileActivityFormCard');
            if (card) {
                card.classList.toggle('d-none');
                if (!card.classList.contains('d-none')) {
                    card.scrollIntoView({ behavior: 'smooth' });
                }
            }
        }

        function filterMobileAssignments(filter, btn) {
            document.querySelectorAll('.assign-filter-btn').forEach(b => {
                b.classList.remove('btn-cyan', 'text-dark', 'fw-bold');
                b.classList.add('btn-outline-secondary');
            });
            if (btn) {
                btn.classList.remove('btn-outline-secondary', 'btn-outline-danger', 'btn-outline-success');
                btn.classList.add('btn-cyan', 'text-dark', 'fw-bold');
            }
            const items = document.querySelectorAll('#mobileAssignmentsListContainer .assignment-item');
            items.forEach(item => {
                const status = item.getAttribute('data-status');
                if (filter === 'all') {
                    item.classList.remove('d-none');
                } else if (filter === 'pending') {
                    item.classList.toggle('d-none', status !== 'pending');
                } else if (filter === 'attended') {
                    item.classList.toggle('d-none', status !== 'attended' && status !== 'submitted');
                }
            });
        }

        function filterMobileTests(filter, btn) {
            document.querySelectorAll('.test-filter-btn').forEach(b => {
                b.classList.remove('btn-purple', 'text-white', 'fw-bold');
                b.classList.add('btn-outline-secondary');
                b.style.background = '';
            });
            if (btn) {
                btn.classList.remove('btn-outline-secondary', 'btn-outline-danger', 'btn-outline-success');
                btn.classList.add('btn-purple', 'text-white', 'fw-bold');
                btn.style.background = '#a855f7';
            }
            const items = document.querySelectorAll('#mobileTestsListContainer .test-item');
            items.forEach(item => {
                const status = item.getAttribute('data-status');
                if (filter === 'all') {
                    item.classList.remove('d-none');
                } else if (filter === 'pending') {
                    item.classList.toggle('d-none', status !== 'pending');
                } else if (filter === 'attended') {
                    item.classList.toggle('d-none', status !== 'attended');
                }
            });
        }

        function submitStudentMobileLeave(event) {
            event.preventDefault();
            const form = event.target;
            const btn = document.getElementById('btnSubmitMobileLeave');
            const statusDiv = document.getElementById('mobileLeaveFormStatus');

            btn.disabled = true;
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-1"></i> Submitting...';

            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            const payload = {
                semester: form.semester.value,
                leave_date: form.leave_date.value,
                no_of_days: form.no_of_days.value,
                reason: form.reason.value,
                parent_informed: form.parent_informed.checked ? 1 : 0,
                status: 'Pending'
            };

            fetch('/api/mentoring/leave/save', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify(payload)
            })
            .then(res => res.json())
            .then(data => {
                btn.disabled = false;
                btn.innerHTML = 'Submit to Tutor';

                if (data.status === 'SUCCESS') {
                    statusDiv.className = 'small mb-2 font-bold text-success';
                    statusDiv.innerText = 'Leave application submitted successfully!';
                    statusDiv.classList.remove('d-none');
                    setTimeout(() => window.location.reload(), 1200);
                } else {
                    statusDiv.className = 'small mb-2 font-bold text-danger';
                    statusDiv.innerText = data.message || 'Failed to submit leave application.';
                    statusDiv.classList.remove('d-none');
                }
            })
            .catch(err => {
                btn.disabled = false;
                btn.innerHTML = 'Submit to Tutor';
                statusDiv.className = 'small mb-2 font-bold text-danger';
                statusDiv.innerText = 'Network error. Please try again.';
                statusDiv.classList.remove('d-none');
            });
        }

        function loadMobileAcademicReport() {
            const container = document.getElementById('mobileAcademicStatsContent');
            if (!container) return;
            fetch('/api/student/academic-report')
                .then(res => res.json())
                .then(data => {
                    if (data.status === 'SUCCESS' && data.overall) {
                        const cgpa = data.overall.cgpa ? parseFloat(data.overall.cgpa).toFixed(2) : '0.00';
                        const classification = data.overall.classification || 'Satisfactory';
                        container.innerHTML = `
                            <div class="text-center p-3 bg-dark rounded-3 border border-secondary border-opacity-25">
                                <span class="text-secondary uppercase text-[11px] fw-bold d-block mb-1">Cumulative GPA</span>
                                <h2 class="fw-extrabold text-cyan mb-1">${cgpa} / 10.0</h2>
                                <span class="badge bg-cyan bg-opacity-20 text-cyan badge-app">${classification}</span>
                            </div>
                        `;
                    }
                })
                .catch(() => {
                    container.innerHTML = '<p class="text-secondary text-center small my-2">Academic statistics currently unavailable.</p>';
                });
        }

        function loadMobileActivityPoints() {
            const list = document.getElementById('mobileActivityClaimsList');
            fetch('/api/student/activity-points')
                .then(res => res.json())
                .then(data => {
                    if (data.status === 'SUCCESS' && data.claims) {
                        if (data.claims.length === 0) {
                            list.innerHTML = '<p class="text-secondary text-center small my-2">No activity claims submitted yet.</p>';
                            return;
                        }
                        let html = '';
                        data.claims.forEach(c => {
                            let badgeClass = c.status === 'Verified' ? 'bg-success' : (c.status === 'Rejected' ? 'bg-danger' : 'bg-warning text-dark');
                            html += `
                                <div class="p-2.5 rounded bg-dark border border-secondary border-opacity-25 d-flex justify-content-between align-items-center mb-2">
                                    <div>
                                        <strong class="text-white d-block" style="font-size:0.82rem;">${c.activity_name}</strong>
                                        <small class="text-secondary" style="font-size:0.7rem;">Segment: ${c.activity_segment} | Claimed: ${c.points_claimed} pts</small>
                                    </div>
                                    <span class="badge ${badgeClass} badge-app">${c.status}</span>
                                </div>
                            `;
                        });
                        list.innerHTML = html;
                    }
                });
        }

        function submitMobileActivityClaim(event) {
            event.preventDefault();
            const form = event.target;
            const btn = document.getElementById('btnSubmitMobileActivity');
            const statusDiv = document.getElementById('mobileActivityFormStatus');
            btn.disabled = true;

            const payload = {
                semester: form.semester.value,
                activity_segment: form.activity_segment.value,
                activity_name: form.activity_name.value,
                level: form.level.value,
                points_claimed: form.points_claimed.value,
                document_reference: form.document_reference.value
            };

            fetch('/api/student/activity-points', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify(payload)
            })
            .then(res => res.json())
            .then(data => {
                btn.disabled = false;
                if (data.status === 'SUCCESS') {
                    statusDiv.className = 'small mb-2 font-bold text-success';
                    statusDiv.innerText = 'Claim submitted successfully!';
                    statusDiv.classList.remove('d-none');
                    setTimeout(() => {
                        toggleActivityForm();
                        loadMobileActivityPoints();
                    }, 1000);
                } else {
                    statusDiv.className = 'small mb-2 font-bold text-danger';
                    statusDiv.innerText = data.message || 'Failed to submit claim.';
                    statusDiv.classList.remove('d-none');
                }
            });
        }

        function previewMobileAvatar(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const previewImg = document.getElementById('mobileAvatarPreview');
                    const placeholder = document.getElementById('mobileAvatarPreviewPlaceholder');
                    if (previewImg) {
                        previewImg.src = e.target.result;
                        previewImg.classList.remove('d-none');
                    }
                    if (placeholder) {
                        placeholder.classList.add('d-none');
                    }
                };
                reader.readAsDataURL(file);
            }
        }

        function submitMobileProfileForm(event) {
            event.preventDefault();
            const form = event.target;
            const btn = document.getElementById('btnSaveMobileProfile');
            const statusDiv = document.getElementById('mProfileStatus');

            if (!btn || !statusDiv) return;

            btn.disabled = true;
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-1"></i> Saving Profile...';

            const formData = new FormData(form);

            fetch('/api/student/profile/update-self', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                btn.disabled = false;
                btn.innerHTML = '<i class="fa-solid fa-floppy-disk"></i> Update Profile Details';

                if (data.status === 'SUCCESS') {
                    statusDiv.className = 'p-2.5 rounded-3 mb-3 small font-bold bg-success bg-opacity-20 text-success border border-success border-opacity-30';
                    statusDiv.innerText = data.message || 'Profile updated successfully!';
                    statusDiv.classList.remove('d-none');

                    if (data.photo_url) {
                        document.querySelectorAll('.avatar-mobile, #mobileAvatarPreview').forEach(img => {
                            if (img.tagName === 'IMG') {
                                img.src = data.photo_url + '?v=' + new Date().getTime();
                            }
                        });
                    }

                    setTimeout(() => {
                        window.location.reload();
                    }, 1200);
                } else {
                    statusDiv.className = 'p-2.5 rounded-3 mb-3 small font-bold bg-danger bg-opacity-20 text-danger border border-danger border-opacity-30';
                    statusDiv.innerText = data.message || 'Failed to update profile details.';
                    statusDiv.classList.remove('d-none');
                }
            })
            .catch(err => {
                btn.disabled = false;
                btn.innerHTML = '<i class="fa-solid fa-floppy-disk"></i> Update Profile Details';
                statusDiv.className = 'p-2.5 rounded-3 mb-3 small font-bold bg-danger bg-opacity-20 text-danger border border-danger border-opacity-30';
                statusDiv.innerText = 'Network error. Please check connection and try again.';
                statusDiv.classList.remove('d-none');
            });
        }

        function updateMobilePassword() {
            const oldPwd = document.getElementById('mOldPwd').value;
            const newPwd = document.getElementById('mNewPwd').value;
            const alertDiv = document.getElementById('mPwdAlert');

            if (!oldPwd || !newPwd || newPwd.length < 6) {
                if (alertDiv) {
                    alertDiv.className = 'small mb-2 font-bold text-danger';
                    alertDiv.innerText = 'Password must be at least 6 characters.';
                    alertDiv.classList.remove('d-none');
                }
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
                if (alertDiv) {
                    if (data.status === 'SUCCESS') {
                        alertDiv.className = 'small mb-2 font-bold text-success';
                        alertDiv.innerText = 'Password updated successfully!';
                        alertDiv.classList.remove('d-none');
                    } else {
                        alertDiv.className = 'small mb-2 font-bold text-danger';
                        alertDiv.innerText = data.message || 'Error updating password.';
                        alertDiv.classList.remove('d-none');
                    }
                }
            });
        }

        function initTheme() {
            const savedTheme = localStorage.getItem('carmel_theme') || 'dark';
            document.documentElement.setAttribute('data-theme', savedTheme);
            updateThemeIcon(savedTheme);
        }

        function toggleTheme() {
            const currentTheme = document.documentElement.getAttribute('data-theme') === 'light' ? 'dark' : 'light';
            document.documentElement.setAttribute('data-theme', currentTheme);
            localStorage.setItem('carmel_theme', currentTheme);
            updateThemeIcon(currentTheme);
        }

        function updateThemeIcon(theme) {
            const icon = document.getElementById('themeIcon');
            if (icon) {
                if (theme === 'light') {
                    icon.className = 'fa-solid fa-moon text-primary';
                } else {
                    icon.className = 'fa-solid fa-sun text-warning';
                }
            }
        }

        // LEAVE APPLICATION MODAL HANDLERS
        function openLeaveModal() {
            const modal = document.getElementById('leaveModal');
            if (modal) {
                const today = new Date().toISOString().split('T')[0];
                document.getElementById('leaveDate').value = today;
                document.getElementById('leaveAlert').classList.add('d-none');
                modal.style.display = 'block';
                modal.classList.add('show');
            }
        }

        function closeLeaveModal() {
            const modal = document.getElementById('leaveModal');
            if (modal) {
                modal.style.display = 'none';
                modal.classList.remove('show');
            }
        }

        function submitLeaveRequest() {
            const semester = document.getElementById('leaveSemester').value;
            const leaveDate = document.getElementById('leaveDate').value;
            const noOfDays = document.getElementById('leaveNoOfDays').value;
            const reason = document.getElementById('leaveReason').value.trim();
            const parentInformed = document.getElementById('leaveParentInformed').checked ? 1 : 0;
            const alertBox = document.getElementById('leaveAlert');
            const submitBtn = document.getElementById('btnSubmitLeave');

            if (!leaveDate || !noOfDays || !reason) {
                alertBox.className = 'alert alert-danger py-2 px-3 small font-bold mb-3';
                alertBox.innerText = 'Please fill in all required fields.';
                alertBox.classList.remove('d-none');
                return;
            }

            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-1"></i> Submitting...';

            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            fetch('/api/mentoring/leave/save', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken || ''
                },
                body: JSON.stringify({
                    semester: parseInt(semester),
                    leave_date: leaveDate,
                    no_of_days: noOfDays.toString(),
                    reason: reason,
                    parent_informed: parentInformed,
                    status: 'Pending'
                })
            })
            .then(res => res.json())
            .then(data => {
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="fa-solid fa-paper-plane me-1"></i> Submit Leave';

                if (data.status === 'SUCCESS') {
                    alertBox.className = 'alert alert-success py-2 px-3 small font-bold mb-3';
                    alertBox.innerText = data.message || 'Leave request submitted successfully!';
                    alertBox.classList.remove('d-none');
                    document.getElementById('leaveApplicationForm').reset();
                    setTimeout(() => {
                        closeLeaveModal();
                    }, 1500);
                } else {
                    alertBox.className = 'alert alert-danger py-2 px-3 small font-bold mb-3';
                    alertBox.innerText = data.message || 'Failed to submit leave request.';
                    alertBox.classList.remove('d-none');
                }
            })
            .catch(err => {
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="fa-solid fa-paper-plane me-1"></i> Submit Leave';
                alertBox.className = 'alert alert-danger py-2 px-3 small font-bold mb-3';
                alertBox.innerText = 'Network error occurred while submitting leave.';
                alertBox.classList.remove('d-none');
            });
        }

        let activeMobileNoticeId = null;

        document.addEventListener('DOMContentLoaded', function() {
            initTheme();
            loadMobilePreClassAlerts();
        });

        function loadMobilePreClassAlerts() {
            fetch('/api/student/materials/pre-class-notices')
                .then(res => res.json())
                .then(data => {
                    const notices = data.notices || data.alerts || [];
                    if (data.success && notices.length > 0) {
                        const notice = notices[0];
                        activeMobileNoticeId = notice.id;
                        document.getElementById('mobileAlertTitle').innerText = (notice.subject_code ? notice.subject_code + ': ' : '') + (notice.title || 'Pre-Class Preparation');
                        document.getElementById('mobileAlertInstruction').innerText = notice.description || notice.pre_class_instruction || 'Study material uploaded for upcoming session.';
                        document.getElementById('mobileAlertTargetDate').innerText = 'Target: ' + (notice.target_class_date || notice.target_date || 'Next Class');
                        document.getElementById('mobilePreClassAlertBanner').classList.remove('d-none');
                    }
                })
                .catch(err => console.error('Mobile VLM alert fetch error:', err));
        }

        function acknowledgeMobileVlmNotice() {
            if (!activeMobileNoticeId) return;
            const btn = document.getElementById('btnAckMobileVlm');
            btn.disabled = true;
            btn.innerText = 'Saving...';

            fetch(`/api/student/materials/${activeMobileNoticeId}/read`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success || data.status === 'SUCCESS') {
                    document.getElementById('mobilePreClassAlertBanner').classList.add('d-none');
                }
            })
            .catch(err => console.error(err))
            .finally(() => {
                btn.disabled = false;
                btn.innerText = 'Acknowledge';
            });
        }

        function openMobileMaterialsModal() {
            const modalEl = document.getElementById('mobileMaterialsModal');
            if (window.bootstrap && window.bootstrap.Modal) {
                const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
                modal.show();
            } else {
                modalEl.classList.add('show');
                modalEl.style.display = 'block';
            }
            fetchMobileVaultMaterials();
        }

        function closeMobileMaterialsModal() {
            const modalEl = document.getElementById('mobileMaterialsModal');
            if (window.bootstrap && window.bootstrap.Modal) {
                const modal = bootstrap.Modal.getInstance(modalEl);
                if (modal) modal.hide();
            }
            modalEl.classList.remove('show');
            modalEl.style.display = 'none';
        }

        function fetchMobileVaultMaterials() {
            const container = document.getElementById('mobileMaterialsList');
            container.innerHTML = '<div class="text-center text-secondary py-4" style="font-size: 0.78rem;"><i class="fa-solid fa-spinner fa-spin me-1"></i> Loading study materials...</div>';

            fetch('/api/student/materials/pre-class-notices')
                .then(res => res.json())
                .then(data => {
                    const notices = data.notices || data.alerts || data.materials || [];
                    if (!data.success || notices.length === 0) {
                        container.innerHTML = `
                            <div class="text-center text-secondary py-4 px-2 bg-dark rounded-3 border border-secondary border-opacity-25">
                                <i class="fa-solid fa-folder-open text-secondary fs-3 mb-2"></i>
                                <p class="mb-1 text-white fw-bold" style="font-size: 0.82rem;">No study materials published yet</p>
                                <small class="text-secondary" style="font-size: 0.7rem;">Study notes, lab guides, and videos uploaded by teachers will appear here.</small>
                            </div>
                        `;
                        return;
                    }

                    let html = '';
                    notices.forEach(m => {
                        let typeIcon = 'fa-file-lines text-info';
                        if (m.resource_type === 'video' || m.material_type === 'video') typeIcon = 'fa-circle-play text-danger';
                        else if (m.resource_type === 'image' || m.material_type === 'image') typeIcon = 'fa-file-image text-emerald-400';
                        else if (m.resource_type === 'link' || m.material_type === 'link') typeIcon = 'fa-link text-warning';

                        let fileUrl = m.external_url || m.video_url || (m.file_path ? `/storage/${m.file_path}` : '#');
                        let roomBadge = m.room_type ? `<span class="badge bg-secondary text-uppercase ms-1" style="font-size:0.6rem;">${m.room_type}</span>` : '';

                        html += `
                            <div class="app-card border border-secondary border-opacity-25 p-3 mb-2" style="border-radius: 12px; background: rgba(15,23,42,0.6);">
                                <div class="d-flex align-items-start gap-2.5">
                                    <div class="p-2 rounded-3 bg-dark border border-secondary border-opacity-25">
                                        <i class="fa-solid ${typeIcon} fs-5"></i>
                                    </div>
                                    <div class="flex-grow-1 overflow-hidden">
                                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-1 mb-1">
                                            <span class="badge bg-info text-dark font-mono" style="font-size: 0.65rem;">${m.subject_code || 'COURSE'}</span>
                                            ${roomBadge}
                                            <small class="text-secondary" style="font-size: 0.68rem;">Topic ${m.topic_no || m.experiment_or_topic_no || '1'}</small>
                                        </div>
                                        <h6 class="fw-bold text-white mb-1" style="font-size: 0.84rem;">${m.title}</h6>
                                        <p class="text-secondary mb-2" style="font-size: 0.72rem; line-height: 1.3;">${m.description || m.pre_class_instruction || 'Pre-class guidance resource'}</p>
                                        <div class="d-flex align-items-center justify-content-between pt-1">
                                            <small class="text-warning font-mono" style="font-size: 0.68rem;">Target: ${m.target_class_date || m.target_date || 'Upcoming'}</small>
                                            ${fileUrl !== '#' ? `
                                                <a href="${fileUrl}" target="_blank" class="btn btn-sm btn-outline-info px-2.5 py-1 rounded-pill fw-bold" style="font-size: 0.7rem;">
                                                    Open Material <i class="fa-solid fa-up-right-from-square ms-1"></i>
                                                </a>
                                            ` : ''}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `;
                    });
                    container.innerHTML = html;
                })
                .catch(err => {
                    console.error('Fetch VLM error:', err);
                    container.innerHTML = '<div class="alert alert-danger py-2 px-3 small font-bold">Failed to load materials.</div>';
                });
        }

        // Prevent back-button viewing after logout
        window.addEventListener('pageshow', function (event) {
            if (event.persisted || (window.performance && window.performance.navigation && window.performance.navigation.type === 2)) {
                window.location.reload(true);
            }
        });
    </script>

    <!-- MOBILE STUDY MATERIALS VAULT MODAL -->
    <div class="modal fade" id="mobileMaterialsModal" tabindex="-1" aria-hidden="true" style="background: rgba(0,0,0,0.7); backdrop-filter: blur(4px);">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content bg-dark border border-secondary border-opacity-25 text-white shadow-lg" style="border-radius: 16px;">
                <div class="modal-header border-bottom border-secondary border-opacity-25 py-2.5">
                    <h6 class="modal-title fw-bold text-warning d-flex align-items-center gap-2" style="font-size: 0.9rem;">
                        <i class="fa-solid fa-folder-open text-warning"></i> Study Materials & Pre-Class Vault
                    </h6>
                    <button type="button" class="btn-close btn-close-white" onclick="closeMobileMaterialsModal()"></button>
                </div>
                <div class="modal-body p-3">
                    <div id="mobileMaterialsList">
                        <div class="text-center text-secondary py-4" style="font-size: 0.78rem;">
                            <i class="fa-solid fa-spinner fa-spin me-1"></i> Loading study materials...
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- LEAVE APPLICATION MODAL -->
    <div id="leaveModal" class="modal fade" tabindex="-1" aria-hidden="true" style="background: rgba(0,0,0,0.7); backdrop-filter: blur(4px);">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content bg-dark border border-secondary border-opacity-25 text-white shadow-lg" style="border-radius: 16px;">
                <div class="modal-header border-bottom border-secondary border-opacity-25 py-3">
                    <h6 class="modal-title fw-bold text-info" id="leaveModalLabel">
                        <i class="fa-solid fa-paper-plane me-1"></i> Apply for Leave
                    </h6>
                    <button type="button" class="btn-close btn-close-white" onclick="closeLeaveModal()"></button>
                </div>
                <div class="modal-body p-3">
                    <div id="leaveAlert" class="alert d-none py-2 px-3 small font-bold mb-3"></div>
                    <form id="leaveApplicationForm">
                        <div class="mb-3">
                            <label class="form-label text-secondary small fw-bold mb-1">Semester</label>
                            <select id="leaveSemester" class="form-select bg-slate-900 border-secondary border-opacity-50 text-white" style="font-size: 0.85rem;" required>
                                @for($i = 1; $i <= 6; $i++)
                                    <option value="{{ $i }}" {{ ($student->current_semester ?? 1) == $i ? 'selected' : '' }}>Semester {{ $i }}</option>
                                @endfor
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-secondary small fw-bold mb-1">Leave Date</label>
                            <input type="date" id="leaveDate" class="form-control bg-slate-900 border-secondary border-opacity-50 text-white" style="font-size: 0.85rem;" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-secondary small fw-bold mb-1">Number of Days</label>
                            <input type="number" step="0.5" min="0.5" id="leaveNoOfDays" class="form-control bg-slate-900 border-secondary border-opacity-50 text-white" value="1" style="font-size: 0.85rem;" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-secondary small fw-bold mb-1">Reason for Leave</label>
                            <textarea id="leaveReason" rows="3" class="form-control bg-slate-900 border-secondary border-opacity-50 text-white" placeholder="Provide reason for absence..." style="font-size: 0.85rem;" required></textarea>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" id="leaveParentInformed" value="1">
                            <label class="form-check-label text-secondary small" for="leaveParentInformed">
                                Parent / Guardian Informed
                            </label>
                        </div>
                    </form>
                </div>
                <div class="modal-footer border-top border-secondary border-opacity-25 py-2">
                    <button type="button" class="btn btn-sm btn-outline-secondary px-3 rounded-pill" onclick="closeLeaveModal()">Cancel</button>
                    <button type="button" id="btnSubmitLeave" onclick="submitLeaveRequest()" class="btn btn-sm btn-info px-4 rounded-pill fw-bold text-dark" style="background: linear-gradient(135deg, #38bdf8 0%, #818cf8 100%); border: none;">
                        <i class="fa-solid fa-paper-plane me-1"></i> Submit Leave
                    </button>
                </div>
            </div>
        </div>
    <!-- COMPULSORY FIRST LOGIN SETUP MODAL (MOBILE) -->
    @if(session('must_update_profile'))
    <div id="firstLoginProfileModalMobile" class="modal fade show d-block" tabindex="-1" style="background: rgba(0,0,0,0.85); backdrop-filter: blur(8px); z-index: 9999;">
        <div class="modal-dialog modal-dialog-centered p-2">
            <div class="modal-content bg-dark border border-warning border-opacity-50 text-white shadow-2xl" style="border-radius: 20px;">
                <div class="modal-header border-bottom border-secondary border-opacity-25 py-3 text-center d-block">
                    <div class="mx-auto mb-2 text-warning" style="font-size: 2rem;">
                        <i class="fa-solid fa-lock-open"></i>
                    </div>
                    <h5 class="modal-title fw-extrabold text-white">Complete Profile Setup</h5>
                    <p class="text-secondary small mb-0 mt-1" style="font-size: 0.76rem;">
                        Welcome to Carmel Linx! Please update your credentials and email to activate your student account.
                    </p>
                </div>
                <div class="modal-body p-3">
                    <form id="firstLoginMobileForm" onsubmit="handleMobileFirstLoginProfileSetup(event)">
                        <div class="mb-2">
                            <label class="form-label text-secondary small mb-1">New Password *</label>
                            <input type="password" id="mSetupNewPassword" required minlength="6" class="form-control bg-slate-900 text-white border-secondary border-opacity-25" placeholder="Min 6 characters">
                        </div>
                        <div class="mb-2">
                            <label class="form-label text-secondary small mb-1">Confirm New Password *</label>
                            <input type="password" id="mSetupConfirmPassword" required minlength="6" class="form-control bg-slate-900 text-white border-secondary border-opacity-25" placeholder="Re-enter password">
                        </div>
                        <div class="mb-2">
                            <label class="form-label text-secondary small mb-1">Email Address * <span class="text-info opacity-90">(Password Recovery)</span></label>
                            @php
                                $setupEmailVal = session('userEmail', '');
                                if (!empty($setupEmailVal) && str_contains(strtolower($setupEmailVal), 'carmelpoly.in')) {
                                    $setupEmailVal = '';
                                }
                            @endphp
                            <input type="email" id="mSetupEmail" required value="{{ $setupEmailVal }}" class="form-control bg-slate-900 text-white border-secondary border-opacity-25" placeholder="e.g. student@gmail.com">
                        </div>
                        <div class="mb-2">
                            <label class="form-label text-secondary small mb-1">Mobile Number</label>
                            <input type="text" id="mSetupPhone" class="form-control bg-slate-900 text-white border-secondary border-opacity-25" placeholder="10-digit number">
                        </div>
                        <div class="mb-2">
                            <label class="form-label text-secondary small mb-1">SBTE Register No</label>
                            <input type="text" id="mSetupSbteReg" value="{{ session('sbteRegNo') }}" class="form-control bg-slate-900 text-white border-secondary border-opacity-25" placeholder="e.g. 2601004613">
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-secondary small mb-1">Profile Photo</label>
                            <input type="file" id="mSetupPhoto" accept="image/*" class="form-control bg-slate-900 text-white border-secondary border-opacity-25">
                        </div>

                        <div id="mSetupAlert" class="alert d-none py-2 px-3 small font-bold mb-3"></div>

                        <button type="submit" id="btnSubmitMobileSetup" class="btn btn-warning w-100 py-2.5 fw-bold text-dark rounded-pill shadow">
                            <i class="fa-solid fa-shield-check me-1"></i> Save Credentials & Unlock Dashboard
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function handleMobileFirstLoginProfileSetup(e) {
            e.preventDefault();
            const pass = document.getElementById('mSetupNewPassword').value.trim();
            const confirmPass = document.getElementById('mSetupConfirmPassword').value.trim();
            const email = document.getElementById('mSetupEmail').value.trim();
            const alertDiv = document.getElementById('mSetupAlert');
            const submitBtn = document.getElementById('btnSubmitMobileSetup');

            if (pass !== confirmPass) {
                alertDiv.className = "alert alert-danger py-2 px-3 small font-bold mb-3 d-block";
                alertDiv.innerText = "Passwords do not match.";
                return;
            }

            if (pass === 'carmel2026') {
                alertDiv.className = "alert alert-danger py-2 px-3 small font-bold mb-3 d-block";
                alertDiv.innerText = "New password cannot be 'carmel2026'.";
                return;
            }

            submitBtn.disabled = true;
            submitBtn.innerHTML = `<i class="fa-solid fa-spinner fa-spin me-1"></i> Saving Profile...`;

            const formData = new FormData();
            formData.append('new_password', pass);
            formData.append('email', email);
            formData.append('phone', document.getElementById('mSetupPhone').value.trim());
            formData.append('sbte_reg_no', document.getElementById('mSetupSbteReg').value.trim());
            
            const photoInput = document.getElementById('mSetupPhoto');
            if (photoInput.files && photoInput.files[0]) {
                formData.append('photo', photoInput.files[0]);
            }

            fetch('/api/student/complete-first-login-profile', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                submitBtn.disabled = false;
                submitBtn.innerHTML = `<i class="fa-solid fa-shield-check me-1"></i> Save Credentials & Unlock Dashboard`;

                if (data.status === 'SUCCESS') {
                    alertDiv.className = "alert alert-success py-2 px-3 small font-bold mb-3 d-block";
                    alertDiv.innerText = "✓ " + data.message;

                    setTimeout(() => {
                        window.location.reload();
                    }, 1500);
                } else {
                    alertDiv.className = "alert alert-danger py-2 px-3 small font-bold mb-3 d-block";
                    alertDiv.innerText = "Error: " + data.message;
                }
            })
            .catch(err => {
                submitBtn.disabled = false;
                submitBtn.innerHTML = `<i class="fa-solid fa-shield-check me-1"></i> Save Credentials & Unlock Dashboard`;
                alertDiv.className = "alert alert-danger py-2 px-3 small font-bold mb-3 d-block";
                alertDiv.innerText = "Connection error: " + err.message;
            });
        }

        let studentTimetableOverride = false;
        let activeStudentCampusEventObj = {!! json_encode($campusEventToday ?? null) !!};

        function toggleStudentTimetableOverride() {
            studentTimetableOverride = !studentTimetableOverride;
            const container = document.getElementById('studentHourlyTimetableContainer');
            if (container) {
                if (studentTimetableOverride) {
                    container.classList.remove('d-none');
                } else if (activeStudentCampusEventObj) {
                    container.classList.add('d-none');
                }
            }
        }

        function checkStudentTodayCampusEvent() {
            fetch('/api/campus-event/today?t=' + new Date().getTime(), {
                headers: { 'Accept': 'application/json', 'Cache-Control': 'no-cache' }
            })
            .then(res => res.json())
            .then(data => {
                const banner = document.getElementById('studentCampusEventBanner');
                const container = document.getElementById('studentHourlyTimetableContainer');
                
                if (data.status === 'SUCCESS' && data.has_event && data.event) {
                    activeStudentCampusEventObj = data.event;
                    if (banner) {
                        banner.classList.remove('d-none');
                        document.getElementById('studentCampusEventTitle').innerText = data.event.title || 'Campus Event';
                        document.getElementById('studentCampusEventCategory').innerHTML = `<i class="fa-solid fa-tag me-1 text-emerald-400"></i>${data.event.event_category || 'Academic'}`;

                        const dateEl = document.getElementById('studentCampusEventDate');
                        if (dateEl) {
                            dateEl.querySelector('.date-text').innerText = data.event.date_range_text || data.event.formatted_start_date || '';
                        }
                        
                        const venueEl = document.getElementById('studentCampusEventVenue');
                        if (venueEl) {
                            if (data.event.venue) {
                                venueEl.classList.remove('d-none');
                                venueEl.querySelector('.venue-text').innerText = data.event.venue;
                            } else {
                                venueEl.classList.add('d-none');
                            }
                        }

                        const timeEl = document.getElementById('studentCampusEventTime');
                        if (timeEl) {
                            if (data.event.start_time) {
                                timeEl.classList.remove('d-none');
                                timeEl.querySelector('.time-text').innerText = `${data.event.start_time} ${data.event.end_time ? '- ' + data.event.end_time : ''}`;
                            } else {
                                timeEl.classList.add('d-none');
                            }
                        }

                        const noticeTextEl = document.getElementById('studentCampusNoticeText');
                        if (noticeTextEl) {
                            noticeTextEl.innerText = data.event.notice_text || `College classes suspended due to ${data.event.title || 'Event'}.`;
                        }

                        const reopenTextEl = document.getElementById('studentCampusReopenText');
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

                        document.getElementById('studentCampusEventDescription').innerText = data.event.description || '';

                        const attachEl = document.getElementById('studentCampusEventAttachment');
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
                                                    <strong class="text-white d-block" style="font-size: 0.78rem;">Official Event Circular (PDF)</strong>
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
                    if (container && !studentTimetableOverride) {
                        container.classList.add('d-none');
                    }
                } else {
                    activeStudentCampusEventObj = null;
                    if (banner) banner.classList.add('d-none');
                    if (container) container.classList.remove('d-none');
                }
            })
            .catch(err => console.error('Error fetching campus event:', err));
        }

        function loadStudentExecutiveFlashNotices() {
            const banner = document.getElementById('studentExecutiveFlashNoticeBanner');
            if (!banner) return;

            fetch('/api/flash-notices/active?t=' + new Date().getTime(), {
                headers: { 'Accept': 'application/json', 'Cache-Control': 'no-cache' }
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'SUCCESS' && data.notices && data.notices.length > 0) {
                    const dismissedIds = JSON.parse(localStorage.getItem('carmel_student_dismissed_flash_ids') || '[]');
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
                                    </div>`;
                            } else {
                                attachmentHtml = `
                                    <div class="mt-2">
                                        <a href="${fileUrl}" target="_blank" class="btn btn-sm btn-outline-info py-1 px-2.5 text-white fw-bold" style="font-size: 0.75rem;">
                                            <i class="fa-solid fa-file-pdf me-1 text-danger"></i> View Attachment Document
                                        </a>
                                    </div>`;
                            }
                        }

                        html += `
                            <div class="app-card border-start border-4 ${cardBorder} p-3 mb-2 shadow-lg position-relative fade-in" style="background: rgba(15, 23, 42, 0.95);">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <span class="badge px-2 py-1 font-bold text-white" style="background-color: ${badgeBg}; font-size: 0.68rem; letter-spacing: 0.5px;">
                                        <i class="fa-solid ${isUrgent ? 'fa-triangle-exclamation me-1' : 'fa-bullhorn me-1'}"></i>${n.priority.toUpperCase()} BROADCAST
                                    </span>
                                    <button onclick="dismissStudentFlashNotice(${n.id})" class="btn-close btn-close-white" style="font-size: 0.65rem;" title="Dismiss"></button>
                                </div>
                                <h6 class="fw-bold text-white mb-1.5" style="font-size: 0.96rem;">${n.title}</h6>
                                <p class="text-slate-200 mb-2" style="font-size: 0.84rem; white-space: pre-line; line-height: 1.45;">${n.content}</p>
                                ${attachmentHtml}
                                <div class="d-flex align-items-center justify-content-between mt-2 pt-2 border-top border-secondary border-opacity-25" style="font-size: 0.72rem; color: #94a3b8;">
                                    <span><i class="fa-solid fa-user-shield me-1 text-info"></i>${n.sender_name} (${n.sender_role})</span>
                                    <span><i class="fa-solid fa-clock me-1"></i>${new Date(n.created_at).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})}</span>
                                </div>
                            </div>`;
                    });

                    banner.innerHTML = html;
                    banner.classList.remove('d-none');
                } else {
                    banner.classList.add('d-none');
                    banner.innerHTML = '';
                }
            })
            .catch(err => console.error('Student flash notice load error:', err));
        }

        function dismissStudentFlashNotice(id) {
            const dismissedIds = JSON.parse(localStorage.getItem('carmel_student_dismissed_flash_ids') || '[]');
            if (!dismissedIds.includes(id)) {
                dismissedIds.push(id);
                localStorage.setItem('carmel_student_dismissed_flash_ids', JSON.stringify(dismissedIds));
            }
            loadStudentExecutiveFlashNotices();
        }

        document.addEventListener('DOMContentLoaded', () => {
            checkStudentTodayCampusEvent();
            loadStudentExecutiveFlashNotices();
            setInterval(checkStudentTodayCampusEvent, 15000);
            setInterval(loadStudentExecutiveFlashNotices, 15000);
        });

        document.addEventListener('visibilitychange', () => {
            if (document.visibilityState === 'visible') {
                checkStudentTodayCampusEvent();
                loadStudentExecutiveFlashNotices();
            }
        });

        function openNoDueModal() {
            const modalEl = document.getElementById('noDueSlipModal');
            if (window.bootstrap && window.bootstrap.Modal) {
                const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
                modal.show();
            } else {
                modalEl.classList.add('show');
                modalEl.style.display = 'block';
            }
        }

        function closeNoDueModal() {
            const modalEl = document.getElementById('noDueSlipModal');
            if (window.bootstrap && window.bootstrap.Modal) {
                const modal = bootstrap.Modal.getInstance(modalEl);
                if (modal) modal.hide();
            }
            modalEl.classList.remove('show');
            modalEl.style.display = 'none';
        }

        function showAttendanceCertConditionAlert() {
            alert("Attendance Certificate Condition:\n\nUnder SBTE Kerala regulations, an official attendance & condonation certificate is generated for students with regular eligibility (>=75%) or those requiring Principal condonation (65% to 74.9%).\n\nYour current percentage is below the threshold or the class tutor has not finalized the official attendance upload. Please consult your Class Tutor.");
        }

        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js').catch(err => console.log('SW bypassed:', err));
            });
        }
    </script>

    <!-- NO DUE CLEARANCE SLIP MODAL -->
    <div class="modal fade" id="noDueSlipModal" tabindex="-1" aria-hidden="true" style="background: rgba(0,0,0,0.78); backdrop-filter: blur(6px);">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content bg-dark border border-cyan border-opacity-40 text-white shadow-2xl" style="border-radius: 18px;">
                <div class="modal-header border-bottom border-secondary border-opacity-25 py-3">
                    <div>
                        <h6 class="modal-title fw-black text-cyan d-flex align-items-center gap-2 mb-0" style="font-size: 0.95rem;">
                            <i class="fa-solid fa-ticket-simple text-cyan"></i> No Due Clearance Slip
                        </h6>
                        <small class="text-secondary" style="font-size: 0.72rem;">Carmel Polytechnic College Exam Hall Ticket Clearance</small>
                    </div>
                    <button type="button" class="btn-close btn-close-white" onclick="closeNoDueModal()"></button>
                </div>
                <div class="modal-body p-3">
                    <!-- Student Summary Grid -->
                    <div class="p-2.5 rounded-3 bg-slate-900 border border-secondary border-opacity-25 mb-3" style="font-size: 0.78rem;">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-secondary">Student Name:</span>
                            <strong class="text-white">{{ $student->name }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-secondary">Register No (SBTE):</span>
                            <strong class="text-cyan font-mono">{{ $student->sbte_reg_no ?: $student->reg_no }}</strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-secondary">Semester & Branch:</span>
                            <strong class="text-slate-200">Sem {{ $classroom->current_semester ?? $student->semester }} ({{ $classroom->branch ?? $student->branch }})</strong>
                        </div>
                    </div>

                    <!-- Clearances List -->
                    <h6 class="fw-bold text-white mb-2" style="font-size: 0.82rem;">Department Clearances:</h6>
                    
                    <div class="space-y-2">
                        <!-- 1. Office & Accounts -->
                        <div class="p-2.5 rounded-3 bg-slate-900 bg-opacity-70 border border-secondary border-opacity-20 mb-2 d-flex align-items-center justify-content-between">
                            <div>
                                <strong class="text-white d-block" style="font-size: 0.78rem;">1. College Office & Accounts</strong>
                                <small class="text-secondary" style="font-size: 0.68rem;">{{ $noDueData['fee_status'] ?? 'Cleared' }}</small>
                            </div>
                            <span class="badge {{ ($noDueData['fee_cleared'] ?? true) ? 'bg-success bg-opacity-20 text-emerald-400 border border-success border-opacity-30' : 'bg-danger bg-opacity-20 text-rose-400 border border-danger border-opacity-30' }}" style="font-size: 0.7rem;">
                                {{ ($noDueData['fee_cleared'] ?? true) ? 'CLEARED' : 'PENDING' }}
                            </span>
                        </div>

                        <!-- 2. Department Labs -->
                        <div class="p-2.5 rounded-3 bg-slate-900 bg-opacity-70 border border-secondary border-opacity-20 mb-2 d-flex align-items-center justify-content-between">
                            <div>
                                <strong class="text-white d-block" style="font-size: 0.78rem;">2. Dept. Laboratories & Workshop</strong>
                                <small class="text-secondary" style="font-size: 0.68rem;">{{ $noDueData['dept_status'] ?? 'Cleared' }}</small>
                            </div>
                            <span class="badge {{ ($noDueData['dept_cleared'] ?? true) ? 'bg-success bg-opacity-20 text-emerald-400 border border-success border-opacity-30' : 'bg-danger bg-opacity-20 text-rose-400 border border-danger border-opacity-30' }}" style="font-size: 0.7rem;">
                                {{ ($noDueData['dept_cleared'] ?? true) ? 'CLEARED' : 'PENDING' }}
                            </span>
                        </div>

                        <!-- 3. Library -->
                        <div class="p-2.5 rounded-3 bg-slate-900 bg-opacity-70 border border-secondary border-opacity-20 mb-2 d-flex align-items-center justify-content-between">
                            <div>
                                <strong class="text-white d-block" style="font-size: 0.78rem;">3. Central Library</strong>
                                <small class="text-secondary" style="font-size: 0.68rem;">{{ $noDueData['library_status'] ?? 'Cleared' }}</small>
                            </div>
                            <span class="badge {{ ($noDueData['library_cleared'] ?? true) ? 'bg-success bg-opacity-20 text-emerald-400 border border-success border-opacity-30' : 'bg-danger bg-opacity-20 text-rose-400 border border-danger border-opacity-30' }}" style="font-size: 0.7rem;">
                                {{ ($noDueData['library_cleared'] ?? true) ? 'CLEARED' : 'PENDING' }}
                            </span>
                        </div>

                        <!-- 4. Tutor / Attendance -->
                        <div class="p-2.5 rounded-3 bg-slate-900 bg-opacity-70 border border-secondary border-opacity-20 mb-2 d-flex align-items-center justify-content-between">
                            <div>
                                <strong class="text-white d-block" style="font-size: 0.78rem;">4. Class Tutor / Attendance</strong>
                                <small class="text-secondary" style="font-size: 0.68rem;">Official Attendance: {{ number_format(($effectiveExamPct ?? $overallAttendancePct), 1) }}% &bull; {{ $noDueData['tutor_status'] ?? 'Cleared' }}</small>
                            </div>
                            <span class="badge {{ ($noDueData['tutor_cleared'] ?? true) ? 'bg-success bg-opacity-20 text-emerald-400 border border-success border-opacity-30' : 'bg-danger bg-opacity-20 text-rose-400 border border-danger border-opacity-30' }}" style="font-size: 0.7rem;">
                                {{ ($noDueData['tutor_cleared'] ?? true) ? 'CLEARED' : 'PENDING' }}
                            </span>
                        </div>

                        <!-- 5. Hostel -->
                        <div class="p-2.5 rounded-3 bg-slate-900 bg-opacity-70 border border-secondary border-opacity-20 mb-2 d-flex align-items-center justify-content-between">
                            <div>
                                <strong class="text-white d-block" style="font-size: 0.78rem;">5. Hostel & Mess Office</strong>
                                <small class="text-secondary" style="font-size: 0.68rem;">{{ $noDueData['hostel_status'] ?? 'Cleared' }}</small>
                            </div>
                            <span class="badge {{ ($noDueData['hostel_cleared'] ?? true) ? 'bg-success bg-opacity-20 text-emerald-400 border border-success border-opacity-30' : 'bg-danger bg-opacity-20 text-rose-400 border border-danger border-opacity-30' }}" style="font-size: 0.7rem;">
                                {{ ($noDueData['hostel_cleared'] ?? true) ? 'CLEARED' : 'PENDING' }}
                            </span>
                        </div>
                    </div>

                    <!-- Hall Ticket Overall Box -->
                    <div class="p-3 rounded-3 mt-3 text-center {{ ($noDueData['overall_eligible'] ?? true) ? 'bg-emerald-950 border border-emerald-500 text-emerald-300' : 'bg-rose-950 border border-rose-500 text-rose-300' }}" style="border-width: 1.5px !important;">
                        <strong class="d-block mb-1" style="font-size: 0.85rem;">
                            {{ ($noDueData['overall_eligible'] ?? true) ? '✓ ELIGIBLE FOR EXAM HALL TICKET' : '⚠ HALL TICKET ON HOLD (PENDING DUES)' }}
                        </strong>
                        <small style="font-size: 0.72rem; line-height: 1.35;" class="d-block text-slate-300">
                            {{ ($noDueData['overall_eligible'] ?? true) ? 'All clearances verified. Present printed slip or college ID to collect physical hall ticket.' : 'Please resolve pending department dues before the examination hall ticket cutoff.' }}
                        </small>
                    </div>
                </div>
                <div class="modal-footer border-top border-secondary border-opacity-25 py-2.5 d-flex justify-content-between">
                    <button type="button" class="btn btn-sm btn-secondary px-3" onclick="closeNoDueModal()">Close</button>
                    <a href="/student/nodue-slip/print" target="_blank" class="btn btn-sm btn-cyan px-3 fw-bold">
                        <i class="fa-solid fa-print me-1"></i> Print No Due Slip
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Push Notification Prompt Banner -->
    @include('partials.push_notification_prompt')
    @endif
</body>
</html>
