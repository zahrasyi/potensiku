<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Potensiku — Admin Panel Sistem Pemetaan Bakat & Minat UNIDA Gontor')</title>

    <!-- Google Fonts: Plus Jakarta Sans & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Font Awesome 6.5.1 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
            background-color: #f8fafc;
            color: #0f172a;
        }
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: #f1f5f9; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 9999px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }

        .sidebar-transition { transition: transform 0.22s cubic-bezier(0.4, 0, 0.2, 1); }
        .submenu-panel {
            overflow: hidden;
            transition: max-height 0.25s ease, opacity 0.2s ease;
            max-height: 240px;
            opacity: 1;
        }
        .submenu-panel.collapsed { max-height: 0; opacity: 0; }

        .modal-backdrop {
            background-color: rgba(15, 23, 42, 0.45);
            backdrop-filter: blur(2px);
            animation: fadeIn 0.2s ease-out forwards;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(6px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .fade-in { animation: fadeIn 0.22s ease-out forwards; }

        .chart-slice { transition: transform 0.2s ease, opacity 0.18s ease; cursor: pointer; }
        .radar-dot { transition: r 0.16s ease, fill 0.16s ease, stroke-width 0.16s ease; cursor: pointer; }

        @keyframes toastIn {
            from { opacity: 0; transform: translateX(24px); }
            to { opacity: 1; transform: translateX(0); }
        }
        .toast-enter { animation: toastIn 0.24s ease-out forwards; }
    </style>
    @stack('styles')
</head>
<body class="antialiased bg-[#f8fafc] text-slate-900 selection:bg-blue-100 selection:text-blue-900">

    @php
        $badgeMinat = \App\Models\Question::whereHas('domain', fn ($q) => $q->where('jenis', 'minat'))->count();
        $badgeBakat = \App\Models\Question::whereHas('domain', fn ($q) => $q->where('jenis', 'bakat'))->count();
        $badgeUkm   = \App\Models\Ukm::count();

        $isDashboard = request()->routeIs('admin.dashboard');
        $isKuesioner = request()->routeIs('admin.questions.*');
        $isMinat     = $isKuesioner && request()->route('jenis') === 'minat';
        $isBakat     = $isKuesioner && request()->route('jenis') === 'bakat';
        $isUkm       = request()->routeIs('admin.ukms.*');
    @endphp

    <!-- Mobile Sidebar Backdrop -->
    <div id="sidebar-backdrop" onclick="toggleMobileSidebar(false)"
         class="fixed inset-0 z-30 bg-slate-900/40 hidden lg:hidden transition-opacity"></div>

    <div class="min-h-screen flex">

        <!-- ================= FIXED LEFT SIDEBAR (w-64) ================= -->
        <aside id="admin-sidebar"
               class="fixed inset-y-0 left-0 z-40 w-64 bg-white border-r border-slate-200 text-slate-700 flex flex-col sidebar-transition -translate-x-full lg:translate-x-0 shrink-0">

            <!-- Brand Header -->
            <div class="h-16 px-5 border-b border-slate-200 flex items-center justify-between shrink-0">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 min-w-0">
                    <div class="w-9 h-9 rounded-xl bg-[#1e3a8a] flex items-center justify-center text-white shadow-xs shrink-0">
                        <i class="fas fa-graduation-cap text-base"></i>
                    </div>
                    <div class="min-w-0">
                        <div class="font-extrabold text-base tracking-tight text-slate-900 leading-tight">
                            Potensiku
                        </div>
                        <div class="text-[10.5px] font-medium text-slate-500 truncate">
                            Kenali • Kembangkan • Berkontribusi
                        </div>
                    </div>
                </a>
                <button type="button" onclick="toggleMobileSidebar(false)"
                        class="lg:hidden text-slate-400 hover:text-slate-700 p-1.5 rounded-lg">
                    <i class="fas fa-times text-sm"></i>
                </button>
            </div>

            <!-- Navigation Menu -->
            <nav class="flex-1 px-3 py-4 space-y-1.5 overflow-y-auto">
                <p class="px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-2">
                    Menu Utama
                </p>

                <!-- 1. Dashboard -->
                <a href="{{ route('admin.dashboard') }}"
                   class="w-full flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm transition-colors {{ $isDashboard ? 'bg-blue-50 text-[#1e3a8a] font-semibold' : 'font-medium text-slate-600 hover:bg-slate-100/80 hover:text-slate-900' }}">
                    <i class="fas fa-chart-pie w-4 text-center text-xs"></i>
                    <span>Dashboard</span>
                </a>

                <!-- 2. Kuesioner (Expandable Accordion Submenu) -->
                <div class="pt-0.5">
                    <button type="button" onclick="toggleKuesionerMenu()"
                            class="w-full flex items-center justify-between px-3 py-2.5 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-100/80 hover:text-slate-900 transition-colors cursor-pointer">
                        <span class="flex items-center gap-2.5">
                            <i class="fas fa-clipboard-list w-4 text-center text-xs text-slate-400"></i>
                            <span>Kuesioner</span>
                        </span>
                        <i id="kuesioner-chevron" class="fas fa-chevron-down text-[10px] text-slate-400 transition-transform duration-200 rotate-180"></i>
                    </button>

                    <!-- Submenu: Minat & Bakat -->
                    <div id="kuesioner-submenu" class="submenu-panel mt-1 ml-3.5 pl-2.5 border-l border-slate-200 space-y-1">
                        <a href="{{ route('admin.questions.index', 'minat') }}"
                           class="w-full flex items-center justify-between px-2.5 py-2 rounded-lg text-[13px] transition-colors {{ $isMinat ? 'bg-blue-50 text-[#1e3a8a] font-semibold' : 'font-medium text-slate-600 hover:bg-slate-100/80 hover:text-slate-900' }}">
                            <span>Kuesioner Minat</span>
                            <span class="text-[11px] px-1.5 py-0.5 rounded bg-slate-100 text-slate-600 font-semibold">{{ $badgeMinat }}</span>
                        </a>

                        <a href="{{ route('admin.questions.index', 'bakat') }}"
                           class="w-full flex items-center justify-between px-2.5 py-2 rounded-lg text-[13px] transition-colors {{ $isBakat ? 'bg-blue-50 text-[#1e3a8a] font-semibold' : 'font-medium text-slate-600 hover:bg-slate-100/80 hover:text-slate-900' }}">
                            <span>Kuesioner Bakat</span>
                            <span class="text-[11px] px-1.5 py-0.5 rounded bg-slate-100 text-slate-600 font-semibold">{{ $badgeBakat }}</span>
                        </a>
                    </div>
                </div>

                <!-- 3. Manajemen UKM -->
                <div class="pt-0.5">
                    <a href="{{ route('admin.ukms.index') }}"
                       class="w-full flex items-center justify-between px-3 py-2.5 rounded-lg text-sm transition-colors {{ $isUkm ? 'bg-blue-50 text-[#1e3a8a] font-semibold' : 'font-medium text-slate-600 hover:bg-slate-100/80 hover:text-slate-900' }}">
                        <span class="flex items-center gap-2.5">
                            <i class="fas fa-users-gear w-4 text-center text-xs"></i>
                            <span>Manajemen UKM</span>
                        </span>
                        <span class="text-[11px] px-1.5 py-0.5 rounded bg-slate-100 text-slate-600 font-semibold">{{ $badgeUkm }}</span>
                    </a>
                </div>
            </nav>

            <!-- Sidebar Footer -->
            <div class="p-3.5 border-t border-slate-200 space-y-2.5 bg-slate-50/50">
                <div class="flex items-center gap-2.5 px-1">
                    <div class="w-8 h-8 rounded-full bg-[#1e3a8a] text-white flex items-center justify-center font-bold text-xs shrink-0">
                        CF
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-xs font-bold text-slate-800 truncate">Admin Sistem Pakar</p>
                        <p class="text-[11px] text-slate-500 truncate">Certainty Factor • v1.0</p>
                    </div>
                </div>
                <div class="text-[11px] text-center text-slate-400 pt-0.5">
                    Terhubung ke <strong class="text-slate-600">{{ config('database.connections.mysql.database') }}</strong>
                </div>
            </div>
        </aside>

        <!-- ================= MAIN WORKSPACE (OFFSET lg:pl-64) ================= -->
        <div class="flex-1 flex flex-col min-w-0 lg:pl-64">

            <!-- Top Header Bar (h-16) -->
            <header class="sticky top-0 z-20 h-16 bg-white border-b border-slate-200 px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 min-w-0">
                    <button type="button" onclick="toggleMobileSidebar(true)"
                            class="lg:hidden p-2 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50">
                        <i class="fas fa-bars"></i>
                    </button>
                    <div class="min-w-0">
                        <div class="flex items-center gap-1.5 text-[11px] text-slate-400 truncate">
                            <span>Potensiku Admin</span>
                            <span>/</span>
                            <span class="text-slate-600 font-semibold">@yield('breadcrumb', 'Dashboard')</span>
                        </div>
                        <h1 class="text-base sm:text-lg font-bold text-slate-900 leading-tight truncate">
                            @yield('page_title', 'Dashboard Ringkasan')
                        </h1>
                    </div>
                </div>

                <div class="flex items-center gap-3 text-xs text-slate-500 shrink-0">
                    <span class="hidden sm:inline font-medium text-slate-500">{{ now()->translatedFormat('F Y') }}</span>
                    <span class="h-3.5 w-px bg-slate-200 hidden sm:inline"></span>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 border border-emerald-200/80 font-semibold text-emerald-700">
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                        Aktif
                    </span>
                </div>
            </header>

            <!-- Main Content Area -->
            <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto">
                @if ($errors->any())
                    <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-700">
                        <p class="font-bold mb-1">Periksa kembali isian formulir:</p>
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>

        </div>
    </div>

    <!-- ================= FLOATING TOOLTIP UNTUK SVG CHARTS ================= -->
    <div id="chart-tooltip"
         class="fixed z-50 pointer-events-none hidden bg-slate-900/95 text-white px-3.5 py-2.5 rounded-xl shadow-xl border border-slate-700 text-xs max-w-xs transition-opacity duration-150">
        <div id="tooltip-title" class="font-bold text-white mb-0.5">Judul Item</div>
        <div id="tooltip-value" class="text-blue-300 font-semibold">0 (0%)</div>
    </div>

    <!-- ================= TOAST NOTIFICATION CONTAINER ================= -->
    <div id="toast-container" class="fixed bottom-5 right-5 z-50 flex flex-col gap-2.5 max-w-sm w-full pointer-events-none px-4 sm:px-0"></div>

    <!-- ================= SHARED MODAL, TOAST & SVG HELPERS ================= -->
    <script>
        function toggleKuesionerMenu() {
            const sub = document.getElementById('kuesioner-submenu');
            const chev = document.getElementById('kuesioner-chevron');
            sub.classList.toggle('collapsed');
            chev.classList.toggle('rotate-180');
        }

        function toggleMobileSidebar(show) {
            const sidebar = document.getElementById('admin-sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            if (show) {
                sidebar.classList.remove('-translate-x-full');
                backdrop.classList.remove('hidden');
            } else {
                sidebar.classList.add('-translate-x-full');
                backdrop.classList.add('hidden');
            }
        }

        function openModal(id) {
            const el = document.getElementById(id);
            if (!el) return;
            el.classList.remove('hidden');
            el.classList.add('flex');
        }

        function closeModal(id) {
            const el = document.getElementById(id);
            if (!el) return;
            el.classList.add('hidden');
            el.classList.remove('flex');
        }

        function showToast(message, type = 'success') {
            const container = document.getElementById('toast-container');
            const toast = document.createElement('div');
            const isSuccess = type === 'success';

            toast.className = `toast-enter pointer-events-auto flex items-center gap-3 px-4 py-3.5 rounded-xl shadow-xl border ${isSuccess ? 'bg-slate-900 text-white border-slate-700' : 'bg-[#1e3a8a] text-white border-blue-800'}`;
            toast.innerHTML = `
                <span class="w-7 h-7 rounded-full ${isSuccess ? 'bg-emerald-500/20 text-emerald-400' : 'bg-blue-400/20 text-blue-200'} flex items-center justify-center shrink-0">
                    <i class="fas ${isSuccess ? 'fa-circle-check' : 'fa-circle-info'} text-sm"></i>
                </span>
                <p class="text-xs font-semibold leading-snug flex-1">${message}</p>
            `;
            container.appendChild(toast);

            setTimeout(() => {
                toast.style.opacity = '0';
                toast.style.transform = 'translateX(24px)';
                toast.style.transition = 'all 0.25s ease';
                setTimeout(() => toast.remove(), 260);
            }, 3200);
        }

        function getUkmSvgIllustration(themeKey) {
            const templates = {
                'olahpikir-debat': `<svg viewBox="0 0 400 300" class="w-full h-full object-cover" xmlns="http://www.w3.org/2000/svg"><rect width="400" height="300" fill="#eff6ff"/><circle cx="340" cy="52" r="64" fill="#dbeafe"/><circle cx="55" cy="252" r="70" fill="#bfdbfe" opacity="0.5"/><rect x="155" y="165" width="90" height="95" rx="10" fill="#1e3a8a"/><rect x="142" y="152" width="116" height="18" rx="6" fill="#2563eb"/><path d="M185 152 L185 125 C185 118 193 115 198 120" stroke="#334155" stroke-width="4" fill="none" stroke-linecap="round"/><circle cx="201" cy="121" r="6" fill="#0f172a"/><rect x="65" y="58" width="105" height="58" rx="14" fill="#ffffff" stroke="#2563eb" stroke-width="2.5"/><line x1="83" y1="78" x2="152" y2="78" stroke="#1e3a8a" stroke-width="4" stroke-linecap="round"/><line x1="83" y1="93" x2="132" y2="93" stroke="#93c5fd" stroke-width="4" stroke-linecap="round"/><rect x="230" y="68" width="105" height="54" rx="14" fill="#2563eb"/><line x1="248" y1="88" x2="316" y2="88" stroke="#ffffff" stroke-width="4" stroke-linecap="round"/><line x1="248" y1="102" x2="296" y2="102" stroke="#bfdbfe" stroke-width="4" stroke-linecap="round"/></svg>`,
                'olahpikir-riset': `<svg viewBox="0 0 400 300" class="w-full h-full object-cover" xmlns="http://www.w3.org/2000/svg"><rect width="400" height="300" fill="#e0f2fe"/><circle cx="70" cy="65" r="55" fill="#bae6fd"/><rect x="105" y="75" width="190" height="122" rx="12" fill="#1e3a8a"/><rect x="117" y="87" width="166" height="96" rx="6" fill="#ffffff"/><path d="M85 197 L315 197 L302 213 L98 213 Z" fill="#2563eb"/><polyline points="135,160 165,132 195,146 232,108 262,120" fill="none" stroke="#2563eb" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/><circle cx="165" cy="132" r="5" fill="#1e3a8a"/><circle cx="232" cy="108" r="5" fill="#0ea5e9"/></svg>`,
                'olahpikir-racana': `<svg viewBox="0 0 400 300" class="w-full h-full object-cover" xmlns="http://www.w3.org/2000/svg"><rect width="400" height="300" fill="#eff6ff"/><polygon points="110,225 200,85 290,225" fill="#1e3a8a"/><polygon points="165,225 200,155 235,225" fill="#93c5fd"/><path d="M70 225 L330 225" stroke="#1e40af" stroke-width="5" stroke-linecap="round"/></svg>`,
                'olahdzikir-tilawah': `<svg viewBox="0 0 400 300" class="w-full h-full object-cover" xmlns="http://www.w3.org/2000/svg"><rect width="400" height="300" fill="#ecfdf5"/><circle cx="200" cy="145" r="95" fill="#d1fae5"/><path d="M120 235 L120 135 Q200 55 280 135 L280 235 Z" fill="#ffffff" stroke="#10b981" stroke-width="3"/><path d="M145 155 Q172 145 200 158 Q228 145 255 155 L250 198 Q225 188 200 200 Q175 188 150 198 Z" fill="#059669"/><path d="M153 161 Q175 153 197 163 L197 192 Q175 184 156 191 Z" fill="#ecfdf5"/><path d="M247 161 Q225 153 203 163 L203 192 Q225 184 244 191 Z" fill="#ecfdf5"/><path d="M165 232 L200 202 L235 232" stroke="#047857" stroke-width="6" stroke-linecap="round" fill="none"/></svg>`,
                'olahdzikir-hadrah': `<svg viewBox="0 0 400 300" class="w-full h-full object-cover" xmlns="http://www.w3.org/2000/svg"><rect width="400" height="300" fill="#ecfdf5"/><circle cx="325" cy="65" r="55" fill="#a7f3d0"/><circle cx="170" cy="155" r="56" fill="#047857"/><circle cx="170" cy="155" r="44" fill="#fef3c7" stroke="#d97706" stroke-width="3"/><circle cx="248" cy="175" r="44" fill="#059669"/><circle cx="248" cy="175" r="33" fill="#fef3c7" stroke="#d97706" stroke-width="2.5"/></svg>`,
                'olahrasa-seni': `<svg viewBox="0 0 400 300" class="w-full h-full object-cover" xmlns="http://www.w3.org/2000/svg"><rect width="400" height="300" fill="#f5f3ff"/><circle cx="200" cy="150" r="88" fill="#ede9fe"/><path d="M165 190 L165 95 L250 80 L250 175" fill="none" stroke="#6d28d9" stroke-width="7" stroke-linecap="round" stroke-linejoin="round"/><circle cx="150" cy="192" r="18" fill="#7c3aed"/><circle cx="235" cy="177" r="18" fill="#7c3aed"/></svg>`,
                'olahrasa-visual': `<svg viewBox="0 0 400 300" class="w-full h-full object-cover" xmlns="http://www.w3.org/2000/svg"><rect width="400" height="300" fill="#f5f3ff"/><rect x="95" y="65" width="210" height="155" rx="14" fill="#ffffff" stroke="#7c3aed" stroke-width="3"/><path d="M130 165 Q175 105 215 150 T275 120" fill="none" stroke="#6d28d9" stroke-width="5" stroke-linecap="round"/><circle cx="155" cy="112" r="14" fill="#f59e0b"/><rect x="125" y="185" width="150" height="10" rx="5" fill="#ddd6fe"/></svg>`,
                'olahrasa-kriya': `<svg viewBox="0 0 400 300" class="w-full h-full object-cover" xmlns="http://www.w3.org/2000/svg"><rect width="400" height="300" fill="#fdf4ff"/><circle cx="200" cy="145" r="76" fill="#fae8ff" stroke="#c026d3" stroke-width="3"/><path d="M155 155 C155 120 245 120 245 155 L232 195 L168 195 Z" fill="#a21caf"/><circle cx="200" cy="112" r="16" fill="#f472b6"/></svg>`,
                'olahrasa-jurnalistik': `<svg viewBox="0 0 400 300" class="w-full h-full object-cover" xmlns="http://www.w3.org/2000/svg"><rect width="400" height="300" fill="#f5f3ff"/><rect x="110" y="95" width="180" height="120" rx="18" fill="#6d28d9"/><rect x="155" y="77" width="90" height="24" rx="8" fill="#7c3aed"/><circle cx="200" cy="155" r="42" fill="#ede9fe"/><circle cx="200" cy="155" r="28" fill="#4c1d95"/><circle cx="210" cy="145" r="8" fill="#c4b5fd"/></svg>`,
                'olahraga-panahan': `<svg viewBox="0 0 400 300" class="w-full h-full object-cover" xmlns="http://www.w3.org/2000/svg"><rect width="400" height="300" fill="#fffbeb"/><circle cx="215" cy="150" r="78" fill="#ffffff" stroke="#d97706" stroke-width="3"/><circle cx="215" cy="150" r="58" fill="#3b82f6"/><circle cx="215" cy="150" r="38" fill="#ef4444"/><circle cx="215" cy="150" r="18" fill="#f59e0b"/><line x1="105" y1="95" x2="212" y2="148" stroke="#1e293b" stroke-width="4.5" stroke-linecap="round"/><polygon points="215,150 200,137 204,151" fill="#1e293b"/></svg>`,
                'olahraga-lapangan': `<svg viewBox="0 0 400 300" class="w-full h-full object-cover" xmlns="http://www.w3.org/2000/svg"><rect width="400" height="300" fill="#fffbeb"/><rect x="45" y="45" width="310" height="210" rx="16" fill="none" stroke="#fde68a" stroke-width="3"/><line x1="200" y1="45" x2="200" y2="255" stroke="#fde68a" stroke-width="3"/><circle cx="200" cy="150" r="54" fill="#ea580c"/><path d="M146 150 L254 150" stroke="#fff7ed" stroke-width="3"/><path d="M200 96 L200 204" stroke="#fff7ed" stroke-width="3"/></svg>`,
                'olahraga-raket': `<svg viewBox="0 0 400 300" class="w-full h-full object-cover" xmlns="http://www.w3.org/2000/svg"><rect width="400" height="300" fill="#fffbeb"/><ellipse cx="185" cy="125" rx="46" ry="58" fill="#ffffff" stroke="#d97706" stroke-width="5"/><line x1="185" y1="183" x2="185" y2="245" stroke="#92400e" stroke-width="7" stroke-linecap="round"/><circle cx="255" cy="110" r="14" fill="#ef4444"/></svg>`
            };
            return templates[themeKey] || templates['olahpikir-debat'];
        }

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                document.querySelectorAll('.modal-backdrop').forEach(m => {
                    m.classList.add('hidden');
                    m.classList.remove('flex');
                });
            }
        });

        @if (session('success'))
            document.addEventListener('DOMContentLoaded', () => {
                showToast(@json(session('success')), 'success');
            });
        @endif
    </script>

    @stack('scripts')
</body>
</html>