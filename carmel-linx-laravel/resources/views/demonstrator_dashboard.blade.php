<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Carmel Linx - Demonstrator Dashboard</title>
  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <!-- Google Icons -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0" />
  
  <style>
    @media (max-width: 1440px) {
      html, body {
        font-size: 13px !important;
      }
      .p-6 {
        padding: 1rem !important;
      }
      .p-8 {
        padding: 1.25rem !important;
      }
      .gap-6 {
        gap: 1rem !important;
      }
      .gap-8 {
        gap: 1.25rem !important;
      }
      .table-responsive {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
      }
      .text-nowrap {
        white-space: nowrap !important;
      }
    }
    /* Universal typography fix to avoid screen text spreading/bleeding on super bold weights */
    .font-extrabold, .font-black {
      font-weight: 700 !important;
    }
    .transition-premium {
      transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
    }
    /* Sleek visible scrollbar for comfortable scrolling on dense panels */
    ::-webkit-scrollbar {
      width: 8px;
      height: 8px;
    }
    ::-webkit-scrollbar-track {
      background: #090d16;
    }
    ::-webkit-scrollbar-thumb {
      background: #334155;
      border-radius: 4px;
    }
    ::-webkit-scrollbar-thumb:hover {
      background: #475569;
    }
    .custom-scrollbar {
      scrollbar-width: thin;
      scrollbar-color: #334155 #090d16;
    }
    .scrollbar-hidden::-webkit-scrollbar {
      display: none;
    }
    .scrollbar-hidden {
      -ms-overflow-style: none;
      scrollbar-width: none;
    }
  </style>

  <style>
    /* Universal Typography & Card Styles standard overrides */
    .font-extrabold, .font-black {
      font-weight: 700 !important;
    }
    input, select, textarea {
      font-size: 0.875rem !important; /* 14px (text-sm) minimum */
    }
    .text-lg {
      font-size: 1.05rem !important;
    }
    .text-base {
      font-size: 0.875rem !important;
    }
    nav.space-y-1\.5 > :not([hidden]) ~ :not([hidden]) {
      margin-top: 0.125rem !important;
    }
    nav.space-y-1\.5 a, nav.space-y-1\.5 button {
      padding-top: 0.375rem !important;
      padding-bottom: 0.375rem !important;
    }

    /* Compact Sidebar Navigation Sizing Standard (Enforcing Principal Desk Density) */
    @media (min-width: 768px) {
      aside nav {
        padding: 0.75rem !important;
      }
      aside nav > :not([hidden]) ~ :not([hidden]) {
        margin-top: 0.125rem !important;
      }
      aside nav a, aside nav button {
        padding-top: 0.375rem !important;
        padding-bottom: 0.375rem !important;
        padding-left: 0.875rem !important;
        padding-right: 0.875rem !important;
        font-size: 11px !important;
        gap: 0.625rem !important;
      }
      aside nav span.material-symbols-rounded {
        font-size: 16px !important;
      }
    }

    /* MOBILE-SPECIFIC SIDEBAR & CARD FIXES (MD breakpoint is 768px) */
    @media (max-width: 767px) {
      html, body {
        font-size: 15px !important;
      }
      p, span, a, button, input, select, textarea, td, th {
        font-size: 14px !important;
      }
      h1, .text-2xl {
        font-size: 20px !important;
      }
      h2, .text-xl {
        font-size: 18px !important;
      }
      h3, .text-lg {
        font-size: 16px !important;
      }

      /* Sidebar changes: multi-row horizontal block on mobile */
      aside {
        width: 100% !important;
        position: relative !important;
        border-right: none !important;
        border-bottom: 1px solid #1e293b !important;
        flex-direction: column !important; /* Stack rows vertically */
        align-items: stretch !important;
        padding: 0.75rem 1rem 0.5rem !important;
        gap: 0.75rem !important;
      }
      
      /* Make sidebar brand logo header container visible inline on Row 1 */
      aside > div.border-b {
        display: flex !important;
        border-bottom: none !important;
        padding: 0 !important;
        margin: 0 !important;
        align-items: center !important;
        gap: 0.5rem !important;
      }

      aside > div.border-b img {
        width: 2.25rem !important;
        height: 2.25rem !important;
      }

      aside > div.border-b h2 {
        font-size: 18px !important;
        font-weight: 900 !important;
      }

      aside > div.border-b span {
        display: none !important; /* Hide subtitle to keep Row 1 clean */
      }
      
      /* Make logout block sit inline on Row 1 (far right) with extra top offset spacing */
      aside > div.border-t {
        border-top: none !important;
        padding: 0 !important;
        margin: 0 !important;
        display: block !important;
        width: auto !important;
        position: absolute !important;
        right: 1rem !important;
        top: 0.85rem !important;
      }
      
      aside > div.border-t a {
        padding: 0.4rem 0.65rem !important;
        border-radius: 0.5rem !important;
        font-size: 13px !important;
        display: flex !important;
        align-items: center !important;
        gap: 0.25rem !important;
        white-space: nowrap !important;
        background-color: rgba(239, 68, 68, 0.18) !important;
        color: #f87171 !important;
        border: 1px solid rgba(239, 68, 68, 0.4) !important;
      }

      /* Convert vertical nav list to an inline horizontal row on Row 2 with a dark gradient */
      aside nav {
        display: flex !important;
        flex-direction: row !important;
        align-items: center !important;
        gap: 0.5rem !important;
        width: 100% !important;
        padding: 0.4rem 0.5rem !important;
        margin: 0 !important;
        justify-content: space-between !important;
        background: linear-gradient(135deg, rgba(30, 41, 59, 0.6) 0%, rgba(15, 23, 42, 0.8) 100%) !important;
        border: 1px solid rgba(51, 65, 85, 0.4) !important;
        border-radius: 0.75rem !important;
      }
      
      /* Reset standard padding on links/buttons for inline fit */
      aside nav a, aside nav button {
        padding: 0.4rem 0.65rem !important;
        margin: 0 !important;
        border-radius: 0.5rem !important;
        font-size: 13px !important; /* compact font to fit */
        display: flex !important;
        align-items: center !important;
        gap: 0.25rem !important;
        white-space: nowrap !important;
        width: auto !important;
        border-left: none !important; /* Remove custom vertical border indicators */
      }
      
      /* Hide all links in mobile navigation except those explicitly marked as mobile-link */
      aside nav > :not(.mobile-link) {
        display: none !important;
      }
      
      /* Active profile avatar banner is too large on mobile - hide */
      #sidebarAvatarContainer {
        display: none !important;
      }

      /* Grid spacing and layout tweaks to ensure batch cards are easily accessible and stand alone */
      #demonstratorBatchGrid {
        grid-template-columns: 1fr !important;
        gap: 1.5rem !important;
      }

      /* Light colored border for batch cards on mobile */
      #demonstratorBatchGrid > div {
        border-color: rgba(148, 163, 184, 0.45) !important; /* light slate-400 border */
      }

      /* Enlarge demonstrator batch cards text sizes in mobile view */
      #demonstratorBatchGrid h4 {
        font-size: 19px !important; /* "Admission 2026" main title */
      }
      #demonstratorBatchGrid h5 {
        font-size: 14px !important; /* "Assigned Subjects" title */
      }
      #demonstratorBatchGrid .text-base,
      #demonstratorBatchGrid .text-sm {
        font-size: 17px !important; /* Assigned subject name */
      }
      #demonstratorBatchGrid .text-xs {
        font-size: 13px !important; /* Semester details, student count */
      }
      #demonstratorBatchGrid span.font-mono {
        font-size: 14px !important; /* Batch code badge */
      }
      #demonstratorBatchGrid span.text-[11px] {
        font-size: 12px !important; /* Roles, exps conducted text */
      }
    }
  </style>
</head>
<body class="bg-slate-900 text-slate-100 min-h-screen flex flex-col md:flex-row md:h-screen md:overflow-hidden">

  <meta name="csrf-token" content="{{ csrf_token() }}">

  <!-- Sidebar Navigation -->
  <aside class="w-full md:w-64 bg-slate-950 text-white shrink-0 flex flex-col border-r border-slate-800/80 z-20 shadow-xl md:h-screen md:max-h-screen md:overflow-y-auto">
    <div class="p-5 border-b border-slate-800/60 flex items-center gap-3 shrink-0">
      <img src="{{ asset('logo.jpg') }}" class="w-10 h-10 rounded-xl object-cover shadow-lg border border-slate-800/60">
      <div>
        <h2 class="font-black tracking-tight leading-tight text-white" style="font-size: 1.15rem; font-weight: 900; letter-spacing: -0.3px; background: linear-gradient(135deg, #38bdf8 0%, #818cf8 50%, #c084fc 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">Carmel Linx</h2>
        <span class="text-xs text-slate-400 font-bold uppercase tracking-widest">Demonstrator Console</span>
      </div>
    </div>

    <!-- Active Profile Info -->
    <div class="p-4 bg-slate-900/40 border-b border-slate-800/40 flex items-center gap-3 shrink-0" id="sidebarAvatarContainer">
      <div class="relative shrink-0">
        <img src="{{ session('userPhoto') ?: 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=150' }}" class="w-11 h-11 rounded-full border border-slate-700 object-cover shadow-inner">
        <span class="absolute bottom-0 right-0 w-3.5 h-3.5 bg-emerald-500 border-2 border-slate-900 rounded-full shadow-sm ring-1 ring-emerald-400/40" title="Online"></span>
      </div>
      <div class="overflow-hidden">
        <span class="font-black text-base block truncate text-white leading-tight">{{ session('userName') }}</span>
        <span class="text-xs font-bold text-teal-400 block uppercase tracking-wider">{{ session('userBranch') }} Demonstrator</span>
      </div>
    </div>

    <!-- Navigation Menus -->
    <nav class="flex-grow overflow-y-auto p-4 space-y-1.5 scrollbar-thin">
      <button id="navDashboard" onclick="switchPanel('dashboard')" class="w-full text-left px-4 py-2.5 rounded-xl font-bold text-xs flex items-center gap-3 transition-premium bg-blue-600 text-white shadow-md cursor-pointer mobile-link">
        <span class="material-symbols-rounded text-lg">edit_note</span> Lab Workspaces
      </button>

      @php
        $mobileNo = session('userId');
        $cleanMobile = preg_replace('/[^0-9]/', '', $mobileNo);
        $isTutor = \App\Models\ClassManagement::where(function($q) use ($mobileNo, $cleanMobile) {
            $q->where('tutor_mobile_no', $mobileNo);
            if ($cleanMobile) $q->orWhere('tutor_mobile_no', $cleanMobile);
        })->exists() || \DB::table('r26_class_management')->where(function($q) use ($mobileNo, $cleanMobile) {
            $q->where('tutor_mobile_no', $mobileNo);
            if ($cleanMobile) $q->orWhere('tutor_mobile_no', $cleanMobile);
        })->exists();

        $isMentor = \App\Models\ClassManagement::where(function($q) use ($mobileNo, $cleanMobile) {
            $q->where('mentor_mobile_no', $mobileNo);
            if ($cleanMobile) $q->orWhere('mentor_mobile_no', $cleanMobile);
        })->exists() || \DB::table('r26_class_management')->where(function($q) use ($mobileNo, $cleanMobile) {
            $q->where('mentor_mobile_no', $mobileNo);
            if ($cleanMobile) $q->orWhere('mentor_mobile_no', $cleanMobile);
        })->exists();
      @endphp

      @if($isTutor)
      <a href="/dashboard/tutor" class="w-full text-left px-4 py-2.5 rounded-xl font-bold text-xs flex items-center gap-3 transition-premium text-slate-300 hover:bg-slate-800 hover:text-white cursor-pointer no-underline block">
        <span class="material-symbols-rounded text-lg">admin_panel_settings</span> Tutor Console
      </a>
      @endif

      @if($isTutor || $isMentor)
      <a href="/dashboard/tutor" onclick="sessionStorage.setItem('openMentoring', 'true')" class="w-full text-left px-4 py-2.5 rounded-xl font-bold text-xs flex items-center gap-3 transition-premium text-emerald-400 hover:bg-emerald-950/40 cursor-pointer no-underline block">
        <span class="material-symbols-rounded text-lg">diversity_3</span> My Mentoring
      </a>
      @endif

      <a href="/staff/attendance-log" class="w-full text-left px-4 py-2.5 rounded-xl font-bold text-xs flex items-center gap-3 transition-premium text-slate-400 hover:bg-slate-800/60 hover:text-white cursor-pointer no-underline block mobile-link">
         <span class="material-symbols-rounded text-lg">co_present</span> Class Attendance Log
      </a>

      <a href="/remedial-sessions" class="w-full text-left px-4 py-2.5 rounded-xl font-bold text-xs flex items-center gap-3 transition-premium text-slate-400 hover:bg-slate-800/60 hover:text-white cursor-pointer no-underline block mobile-link">
        <span class="material-symbols-rounded text-lg">health_and_safety</span> Remedial Sessions
      </a>

      <a href="/course-files" class="w-full text-left px-4 py-2.5 rounded-xl font-bold text-xs flex items-center gap-3 transition-premium text-slate-400 hover:bg-slate-800/60 hover:text-white cursor-pointer no-underline block">
        <span class="material-symbols-rounded text-lg">folder_special</span> Course Files
      </a>

      <a href="/staff/mobile?mode=mobile" class="w-full text-left px-4 py-2.5 rounded-xl font-bold text-xs flex items-center gap-3 transition-premium text-slate-400 hover:bg-slate-800/60 hover:text-white cursor-pointer no-underline block mobile-link">
        <span class="material-symbols-rounded text-lg">event_note</span> My Leave & Attendance Log
      </a>

      <a href="/staff/professional-activities" class="w-full text-left px-4 py-2.5 rounded-xl font-bold text-xs flex items-center gap-3 transition-premium text-slate-400 hover:bg-slate-800/60 hover:text-white cursor-pointer no-underline block">
         <span class="material-symbols-rounded text-lg">school</span> Professional Activities
      </a>

      <button id="navSecurity" onclick="switchPanel('security')" class="w-full text-left px-4 py-2.5 rounded-xl font-bold text-xs flex items-center gap-3 transition-premium text-slate-400 hover:bg-slate-800 hover:text-white cursor-pointer mt-4 mobile-link">
        <span class="material-symbols-rounded text-lg">manage_accounts</span> My Profile & Security
      </button>
    </nav>

    <!-- Logout -->
    <div class="p-4 border-t border-slate-800/80 space-y-2.5 shrink-0 mt-auto">
      <a href="{{ url('/logout') }}" class="w-full py-2.5 bg-slate-800 hover:bg-red-950 hover:text-red-300 rounded-xl font-bold text-sm flex items-center justify-center gap-2 cursor-pointer no-underline text-center text-slate-300 transition-premium">
        <span class="material-symbols-rounded text-sm">logout</span> Sign Out
      </a>

      <!-- Support Badge -->
      <div onclick="openStaffSupportModal()" class="p-2 bg-slate-950/60 hover:bg-slate-900 border border-slate-800/80 rounded-xl text-center select-none cursor-pointer transition-premium" title="Click to Request Remote Support Assist">
        <div class="flex items-center justify-center gap-1 text-[9px] font-bold text-slate-400 uppercase tracking-wider">
          <span class="material-symbols-rounded text-xs text-blue-400">headset_mic</span> Live Assist
        </div>
        <div class="text-[11px] font-black text-slate-200 mt-0.5">Dhanush.A</div>
        <div class="text-[9px] text-slate-400 font-medium">Dept. of Electronics</div>
      </div>
    </div>
  </aside>

  <!-- Main Workspace -->
  <main class="flex-grow flex flex-col relative md:h-screen md:overflow-hidden min-w-0">
    
    <!-- Top Header -->
    <header class="h-16 shrink-0 sticky top-0 z-30 border-b border-slate-800/60 bg-slate-900/90 backdrop-blur-md flex items-center justify-between px-6 md:px-8 shadow-md">
      <h1 id="panelTitle" class="text-base font-bold text-slate-100 tracking-tight">Lab Workspaces</h1>
      <div class="flex items-center gap-3">
        @include('partials.fullscreen_btn')
      </div>
    </header>

    <!-- Panel Container -->
    <div class="flex-grow min-h-0 overflow-y-auto p-6 md:p-8 space-y-6 custom-scrollbar">
      
      <!-- PANEL 1: DASHBOARD -->
      <div id="panelDashboard" class="space-y-6">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center bg-slate-950/30 border border-slate-800/40 p-4 rounded-2xl gap-4">
          <div>
            <h3 class="text-base font-bold text-slate-200">My Assigned Lab Workspaces</h3>
            <p class="text-sm text-slate-400 mt-0.5">Select a lab subject to enter the shared virtual classroom to manage experiment logs and evaluation.</p>
          </div>
          @php $activeTerm = $termFilter ?? 'current'; @endphp
          <div class="flex bg-slate-900 border border-slate-800 p-1 rounded-xl gap-1">
            <a href="/dashboard/demonstrator?term=current" class="px-3.5 py-1.5 rounded-lg text-xs font-bold no-underline {{ $activeTerm === 'current' ? 'bg-blue-600 text-white shadow' : 'text-slate-400 hover:text-slate-200' }}">Current Semester</a>
            <a href="/dashboard/demonstrator?term=previous" class="px-3.5 py-1.5 rounded-lg text-xs font-bold no-underline {{ $activeTerm === 'previous' ? 'bg-amber-600 text-white shadow' : 'text-slate-400 hover:text-slate-200' }}">Previous Semesters</a>
            <a href="/dashboard/demonstrator?term=all" class="px-3.5 py-1.5 rounded-lg text-xs font-bold no-underline {{ $activeTerm === 'all' ? 'bg-slate-700 text-white shadow' : 'text-slate-400 hover:text-slate-200' }}">All</a>
          </div>
        </div>

        @php
          $grouped = $assignments->groupBy('classroom_id');
        @endphp

        <div id="demonstratorBatchGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
          @forelse($grouped as $classroomId => $subjects)
            @php
              $first = $subjects->first();
              $batchYear = (int)($first->batch_year ?? 0);
              $yearBorderColor = 'border-t-violet-500';
              $yearShadowInline = 'rgba(168, 85, 247, 0.3)';
              if ($batchYear % 3 === 0) {
                  $yearBorderColor = 'border-t-sky-500';
                  $yearShadowInline = 'rgba(56, 189, 248, 0.3)';
              } elseif ($batchYear % 3 === 1) {
                  $yearBorderColor = 'border-t-emerald-500';
                  $yearShadowInline = 'rgba(52, 211, 153, 0.3)';
              }
            @endphp
            <div class="bg-slate-950/40 border border-slate-800/80 {{ $yearBorderColor }} border-t-[3px] rounded-2xl overflow-hidden flex flex-col transition-premium hover:shadow-xl hover:shadow-black/50 hover:border-slate-700/60" style="box-shadow: 0 -4px 14px -2px {{ $yearShadowInline }}, 0 10px 25px -5px rgba(0, 0, 0, 0.5);">
              <!-- Card Header -->
              <div class="p-4 border-b border-slate-800/60 bg-slate-900/40">
                <div class="flex justify-between items-start">
                  <div>
                    <div class="flex items-center gap-1.5 flex-wrap mb-1">
                      <h4 class="font-black text-slate-100 text-lg tracking-tight">Admission {{ $first->batch_year }}</h4>
                      @if(!empty($first->branch))
                        <span class="px-2 py-0.5 bg-slate-800 text-slate-300 border border-slate-600 rounded text-xs font-black font-mono">{{ $first->branch }}</span>
                      @endif
                      <span class="px-2 py-0.5 bg-slate-800 text-slate-300 border border-slate-600 rounded text-xs font-black font-mono">{{ ($first->syllabus_revision_code ?? '') === 'REV2026' || str_contains($classroomId, '2026') ? 'R2026' : 'R2021' }}</span>
                      @if(($first->semester ?? 1) > 6)
                        <span class="px-2.5 py-0.5 bg-emerald-600/20 border border-emerald-500/40 text-emerald-400 rounded-lg font-black text-xs select-none flex items-center gap-1"><span class="material-symbols-rounded" style="font-size:14px">school</span>Graduated</span>
                      @else
                        <span class="px-2.5 py-0.5 bg-indigo-600/20 border border-indigo-500/40 text-indigo-400 rounded-lg font-black text-xs select-none">SEM-{{ $first->semester ?? 1 }}</span>
                      @endif
                    </div>
                    <span class="inline-block px-2.5 py-0.5 bg-slate-800 border border-slate-600/60 rounded-lg font-mono text-sm font-bold text-slate-300 tracking-wide">{{ $classroomId }}</span>
                  </div>
                  <div class="flex flex-col items-end gap-1">
                    <span class="px-2.5 py-1 rounded-lg bg-blue-500/10 text-blue-300 border border-blue-500/20 text-xs font-bold">Lab Staff</span>
                  </div>
                </div>
              </div>
              
              <!-- Card Body (Subjects List) -->
              <div class="p-4 flex-grow space-y-3 bg-slate-950/20">
                <h5 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2 flex items-center gap-1.5">
                  <span class="material-symbols-rounded text-xs">book</span> Assigned Subjects
                </h5>
                <div class="space-y-3 divide-y divide-slate-800/80">
                  @foreach($subjects as $idx => $s)
                    @php
                      $isR26 = ($s->syllabus_revision_code ?? 'REV2021') === 'REV2026';
                      $sNameLower = strtolower($s->subject_name ?? '');
                      $sTypeLower = strtolower($s->subject_type ?? '');
                      
                      if ($isR26) {
                        $is1004ElCt = (str_contains($s->subject_code ?? '', '1004') || in_array((string)($s->subject_id ?? ''), ['72', '128', '163'])) &&
                                      (str_contains($s->subject_code ?? '', 'EL') || str_contains($s->subject_code ?? '', 'CT') || str_contains($s->classroom_id ?? '', 'EL') || str_contains($s->classroom_id ?? '', 'CT') || in_array((string)($s->subject_id ?? ''), ['72', '128', '163']));

                        $isWorkshop2026 = str_contains($s->subject_code ?? '', '2009') ||
                                          str_contains($sNameLower, 'general engineering workshop') ||
                                          str_contains($sNameLower, 'engineering workshop') ||
                                          str_contains($sNameLower, 'workshop practice');

                        if ($is1004ElCt || $isWorkshop2026) {
                          $targetUrl = "/r26/classroom/practical/{$s->subject_id}";
                        } elseif (str_contains($s->subject_code ?? '', '1001') || str_contains($sNameLower, 'english')) {
                          $targetUrl = "/r26/classroom/english-1001/{$s->subject_id}";
                        } elseif (str_contains($sNameLower, 'health') || str_contains($sNameLower, 'physical') || str_contains($sTypeLower, 'health') || str_contains($sTypeLower, 'physical')) {
                          $targetUrl = "/r26/classroom/health-physical/{$s->subject_id}";
                        } elseif (str_contains($sTypeLower, 'drawing') || str_contains($sNameLower, 'drawing') || str_contains($sNameLower, 'graphics') || str_contains($sNameLower, 'cad')) {
                          $targetUrl = "/r26/classroom/drawing/{$s->subject_id}";
                        } elseif (str_contains($sTypeLower, 'practicum')) {
                          $targetUrl = "/r26/classroom/practicum/{$s->subject_id}";
                        } elseif (str_contains($sTypeLower, 'theory')) {
                          $targetUrl = "/r26/classroom/theory/{$s->subject_id}";
                        } else {
                          $targetUrl = "/r26/classroom/practical/{$s->subject_id}";
                        }
                      } else {
                        $isAu3055Theory = (($s->subject_id ?? '') == 110 || (($s->subject_code ?? '') == '3055' && (str_contains($s->classroom_id ?? '', 'AU') || str_contains(strtolower($s->subject_name ?? ''), 'automobile'))));
                        if (!$isAu3055Theory && (str_contains($sTypeLower, 'drawing') || str_contains($sNameLower, 'drawing') || str_contains($sNameLower, 'graphics'))) {
                          $targetUrl = "/r21/classroom/drawing/{$s->subject_id}";
                        } elseif (str_contains($sTypeLower, 'seminar') || str_contains($sNameLower, 'seminar')) {
                          $targetUrl = "/r21/classroom/seminar/{$s->subject_id}";
                        } elseif (($s->subject_id ?? '') != 147 && ($s->subject_code ?? '') !== '5002' && !str_contains($sNameLower, 'project management') && (str_contains($sTypeLower, 'project') || str_contains($sNameLower, 'project'))) {
                          $targetUrl = "/r21/classroom/project/{$s->subject_id}";
                        } elseif (!str_contains($sNameLower, 'machine shop') && !str_contains($sNameLower, 'shop practice') && ($s->subject_code ?? '') !== '5027' && (str_contains($sNameLower, 'workshop') || str_contains($sTypeLower, 'workshop') || in_array($s->subject_code ?? '', ['3027', '3038']))) {
                          $targetUrl = "/r21/classroom/workshop/{$s->subject_id}";
                        } else {
                          $targetType = $isAu3055Theory ? 'Theory' : ($s->subject_type ?? 'Practical');
                          $targetUrl = "/dashboard/lecturer?subject_id={$s->subject_id}&subject_name=" . urlencode($s->subject_name) . "&classroom_id=" . urlencode($s->classroom_id) . "&revision=" . urlencode($s->syllabus_revision_code ?? 'REV2021') . "&type=" . urlencode($targetType);
                        }
                      }

                      $prog = \App\Http\Controllers\DataController::getSubjectProgressData($s->subject_id, !empty($isAu3055Theory) ? 'Theory' : $s->subject_type);
                      $isPractical = !empty($isAu3055Theory) ? false : ($prog['is_practical'] ?? true);
                      $totalTopics = (int)($prog['total'] ?? 0);
                      $coveredTopics = (int)($prog['completed'] ?? 0);
                      $barPct = (int)($prog['percent'] ?? ($totalTopics > 0 ? round(($coveredTopics / $totalTopics) * 100) : 0));
                      $barColor = $isPractical
                        ? ($barPct >= 80 ? 'from-purple-500 to-cyan-400' : ($barPct >= 50 ? 'from-purple-600 to-blue-400' : 'from-purple-700 to-indigo-500'))
                        : ($barPct >= 80 ? 'from-emerald-500 to-teal-400' : ($barPct >= 50 ? 'from-blue-500 to-sky-400' : 'from-violet-500 to-indigo-400'));
                      $progressLabel = $isPractical
                        ? "{$coveredTopics}/{$totalTopics} exps conducted"
                        : "{$coveredTopics}/{$totalTopics} topics";
                    @endphp
                    <div class="{{ $idx > 0 ? 'pt-3' : '' }} w-full">
                      <a href="{{ $targetUrl }}" class="w-full px-3.5 py-3 bg-slate-900/80 border border-slate-800 rounded-xl transition-premium group hover:border-blue-500/50 hover:bg-slate-900 flex flex-col gap-2 no-underline block">
                        <div class="flex justify-between items-center">
                          <div class="flex-1 min-w-0 pr-2">
                            <div class="text-base font-extrabold text-slate-200 group-hover:text-blue-400 transition-premium truncate">{{ $s->subject_name }}</div>
                            <div class="text-xs text-slate-400 font-mono mt-0.5">Sem {{ $s->semester }} · {{ $s->subject_type ?? 'Practical' }} · {{ $s->subject_code }}</div>
                          </div>
                          <span class="material-symbols-rounded text-slate-600 group-hover:text-blue-500 text-base transition-premium flex-shrink-0">open_in_new</span>
                        </div>
                        <!-- Compact progress bar -->
                        <div class="flex items-center gap-2 mt-1">
                          <div class="flex-1 bg-slate-950 rounded-full h-1.5 overflow-hidden border border-slate-900">
                            <div class="bg-gradient-to-r {{ $barColor }} h-1.5 rounded-full transition-all duration-500" style="width: {{ $barPct }}%"></div>
                          </div>
                          <span class="text-[11px] font-bold {{ $isPractical ? 'text-purple-300' : 'text-slate-400' }} whitespace-nowrap flex-shrink-0">{{ $progressLabel }}</span>
                        </div>
                      </a>
                    </div>
                  @endforeach
                </div>
              </div>
            </div>
          @empty
            <div class="col-span-full bg-slate-950/40 border border-slate-800/60 p-8 rounded-2xl text-center">
              <span class="material-symbols-rounded text-slate-600 text-4xl block mb-2">biotech</span>
              <h4 class="font-bold text-slate-300 text-sm">No Lab Assignments Found</h4>
              <p class="text-xs text-slate-400 max-w-sm mx-auto mt-1">
                You are currently not linked to any active lab practical subjects. Please contact your HOD to assign practical sessions.
              </p>
            </div>
          @endforelse
        </div>
      </div>

      <!-- PANEL 2: SECURITY LOG / MY PROFILE -->
      <div id="panelSecurity" class="hidden space-y-6">
        @include('partials.staff_profile_panel')
      </div>

    </div>
  </main>

  <script>
    let activePanel = 'dashboard';

    document.addEventListener("DOMContentLoaded", () => {
      if (activePanel === 'security') loadSecurityLogs();
    });

    function switchPanel(panelId) {
      activePanel = panelId;
      const panels = ['dashboard', 'security'];
      panels.forEach(id => {
        const el = document.getElementById('panel' + id.charAt(0).toUpperCase() + id.slice(1));
        const nav = document.getElementById('nav' + id.charAt(0).toUpperCase() + id.slice(1));
        
        if (id === panelId) {
          if (el) el.classList.remove('hidden');
          if (nav) nav.className = "w-full text-left px-4 py-2.5 rounded-xl font-bold text-sm flex items-center gap-3 transition-premium bg-blue-600 text-white shadow-md cursor-pointer";
        } else {
          if (nav) nav.className = "w-full text-left px-4 py-2.5 rounded-xl font-bold text-sm flex items-center gap-3 transition-premium text-slate-300 hover:bg-slate-800 hover:text-white cursor-pointer";
          if (el) el.classList.add('hidden');
        }
      });

      const titles = {
        'dashboard': 'Lab Workspaces',
        'security': 'My Profile & Security'
      };
      document.getElementById('panelTitle').innerText = titles[panelId];

      if (panelId === 'security') loadSecurityLogs();
    }

    function loadSecurityLogs() {
      const tbody = document.getElementById('securityLogsTable');
      if (!tbody) return;
      tbody.innerHTML = `<tr><td colspan="3" class="p-6 text-center text-slate-500">Querying security logs...</td></tr>`;

      fetch(`/api/audit-logs?targetId={{ session('userId') }}`)
        .then(res => res.json())
        .then(data => {
          if (data.status === 'SUCCESS') {
            tbody.innerHTML = "";
            if (data.logs.length === 0) {
              tbody.innerHTML = `<tr><td colspan="3" class="p-6 text-center text-slate-500">No profile action logs recorded.</td></tr>`;
              return;
            }
            data.logs.forEach(log => {
              const tr = document.createElement('tr');
              tr.className = "border-b border-slate-800/40 text-sm hover:bg-slate-900/20";
              const date = new Date(log.created_at).toLocaleString();
              tr.innerHTML = `
                <td class="p-4 text-slate-400 font-mono">${date}</td>
                <td class="p-4"><span class="px-2 py-0.5 rounded text-xs font-bold bg-blue-500/10 text-blue-300 border border-blue-500/20">${log.action}</span></td>
                <td class="p-4 text-slate-350">${log.details || ''}</td>
              `;
              tbody.appendChild(tr);
            });
          } else {
            tbody.innerHTML = `<tr><td colspan="3" class="p-6 text-center text-red-400 font-bold">Failed to load logs.</td></tr>`;
          }
        })
        .catch(() => {
          tbody.innerHTML = `<tr><td colspan="3" class="p-6 text-center text-red-400 font-bold">Error querying logs.</td></tr>`;
        });
    }
  </script>
  @include('partials.support_desk_overlay')
  @include('partials.birthday_wish_modal')
</body>
</html>
