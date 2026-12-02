<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>PotensiKu — Kenali · Kembangkan · Berkontribusi</title>
        
        <!-- Google Fonts: Plus Jakarta Sans untuk tipografi modern yang presisi -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
        
        <!-- Tailwind CSS CDN -->
        <script src="https://cdn.tailwindcss.com"></script>
        
        <!-- Lucide Icons CDN -->
        <script src="https://unpkg.com/lucide@latest"></script>

        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        fontFamily: {
                            sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        },
                        colors: {
                            navy: '#181E3A',
                            indigoBrand: '#6C5CE7',
                            indigoHover: '#5B4BC4',
                            tealBrand: '#0D9488',
                            bgSoft: '#F3F6FB',
                        }
                    }
                }
            }

            // Definisi awal handleImageFallback di <head> agar tersedia sebelum elemen <img> dirender
            window.handleImageFallback = function(imgEl, pillarKey) {
                if (!imgEl || imgEl.dataset.fallbackApplied) return;
                imgEl.dataset.fallbackApplied = 'true';
                imgEl.onerror = null;

                const fallbackSvgs = {
                    rasa: `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 240 280">
                        <defs>
                            <radialGradient id="h3d" cx="45%" cy="30%" r="65%"><stop offset="0%" stop-color="#F9C5D5"/><stop offset="60%" stop-color="#E598AF"/><stop offset="100%" stop-color="#B86B84"/></radialGradient>
                            <radialGradient id="s3d" cx="42%" cy="35%" r="60%"><stop offset="0%" stop-color="#FFF2E6"/><stop offset="100%" stop-color="#F5C4A7"/></radialGradient>
                        </defs>
                        <path d="M62 280 C68 195, 98 172, 138 172 C178 172, 206 195, 214 280 Z" fill="#FFF5F7"/>
                        <path d="M84 98 C84 36, 186 36, 186 98 C192 152, 190 202, 168 232 C146 258, 102 252, 84 222 C70 198, 78 142, 84 98 Z" fill="url(#h3d)"/>
                        <path d="M90 144 Q136 194 180 142" stroke="#9F536C" stroke-width="2.5" fill="none"/>
                        <ellipse cx="135" cy="102" rx="31" ry="37" fill="url(#s3d)"/>
                        <ellipse cx="121" cy="100" rx="4.2" ry="4.8" fill="#2B1A17"/><circle cx="122.5" cy="98" r="1.6" fill="#FFF"/>
                        <ellipse cx="149" cy="100" rx="4.2" ry="4.8" fill="#2B1A17"/><circle cx="150.5" cy="98" r="1.6" fill="#FFF"/>
                        <ellipse cx="113" cy="111" rx="6" ry="3.2" fill="#F43F5E" fill-opacity="0.25"/>
                        <ellipse cx="157" cy="111" rx="6" ry="3.2" fill="#F43F5E" fill-opacity="0.25"/>
                        <path d="M127 119 Q135 127 143 119" stroke="#BE4B62" stroke-width="2.4" stroke-linecap="round" fill="none"/>
                        <g transform="rotate(-12 85 225)">
                            <rect x="38" y="182" width="78" height="94" rx="10" fill="#8C5A4B"/>
                            <rect x="44" y="187" width="66" height="84" rx="7" fill="#FFFDF9"/>
                            <path d="M58 218 C68 202, 82 208, 88 218" stroke="#EC4899" stroke-width="2.4" fill="none"/>
                        </g>
                        <line x1="122" y1="205" x2="156" y2="162" stroke="#78350F" stroke-width="3.5" stroke-linecap="round"/>
                        <path d="M156 162 C160 155, 166 155, 167 160 C168 164, 161 166, 156 162 Z" fill="#EC4899"/>
                    </svg>`,
                    zikir: `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 240 280">
                        <defs>
                            <radialGradient id="k3d" cx="45%" cy="30%" r="70%"><stop offset="0%" stop-color="#FFFFFF"/><stop offset="100%" stop-color="#D1FAE5"/></radialGradient>
                            <radialGradient id="sz3d" cx="40%" cy="35%" r="60%"><stop offset="0%" stop-color="#FFF2E6"/><stop offset="100%" stop-color="#F4C2A5"/></radialGradient>
                        </defs>
                        <path d="M76 280 C82 196, 108 172, 150 172 C192 172, 214 196, 222 280 Z" fill="url(#k3d)"/>
                        <rect x="132" y="142" width="22" height="32" rx="9" fill="#F4C2A5"/>
                        <ellipse cx="140" cy="102" rx="32" ry="38" fill="url(#sz3d)"/>
                        <path d="M107 82 L173 82 L168 52 C154 44, 124 44, 112 52 Z" fill="#FFFFFF" stroke="#A7F3D0" stroke-width="1.5"/>
                        <path d="M109 73 H171" stroke="#16A34A" stroke-opacity="0.45" stroke-width="1.6" stroke-dasharray="4 3"/>
                        <path d="M116 99 Q124 105 131 99" stroke="#1E293B" stroke-width="2.4" stroke-linecap="round" fill="none"/>
                        <path d="M121 121 Q128 127 136 121" stroke="#9A3412" stroke-width="2.2" stroke-linecap="round" fill="none"/>
                        <path d="M76 180 C82 162, 102 160, 114 172 L124 192 C110 200, 90 198, 76 180 Z" fill="url(#sz3d)"/>
                        <path d="M100 184 C106 168, 124 166, 134 178 L138 195 C124 202, 106 200, 100 184 Z" fill="#F4C2A5"/>
                    </svg>`,
                    fikir: `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 240 280">
                        <defs>
                            <radialGradient id="j3d" cx="45%" cy="25%" r="70%"><stop offset="0%" stop-color="#334155"/><stop offset="100%" stop-color="#0F172A"/></radialGradient>
                            <radialGradient id="sf3d" cx="40%" cy="35%" r="60%"><stop offset="0%" stop-color="#FFF2E6"/><stop offset="100%" stop-color="#F4C2A5"/></radialGradient>
                        </defs>
                        <path d="M68 280 C74 196, 102 170, 146 170 C190 170, 216 196, 222 280 Z" fill="url(#j3d)"/>
                        <polygon points="124,170 168,170 146,235" fill="#FFFFFF"/>
                        <polygon points="140,174 152,174 155,222 146,235 137,222" fill="#881337"/>
                        <rect x="135" y="142" width="22" height="30" rx="9" fill="#F4C2A5"/>
                        <ellipse cx="145" cy="100" rx="33" ry="39" fill="url(#sf3d)"/>
                        <path d="M108 92 C106 46, 184 44, 182 92 C172 68, 120 68, 108 92 Z" fill="#1E293B"/>
                        <circle cx="127" cy="97" r="4" fill="#0F172A"/><circle cx="128.3" cy="95.5" r="1.4" fill="#FFF"/>
                        <circle cx="159" cy="97" r="4" fill="#0F172A"/><circle cx="160.3" cy="95.5" r="1.4" fill="#FFF"/>
                        <rect x="115" y="89" width="23" height="15" rx="6" stroke="#334155" stroke-width="1.8" fill="none"/>
                        <rect x="148" y="89" width="23" height="15" rx="6" stroke="#334155" stroke-width="1.8" fill="none"/>
                        <line x1="138" y1="96" x2="148" y2="96" stroke="#334155" stroke-width="1.8"/>
                        <path d="M136 120 Q145 126 154 120" stroke="#9A3412" stroke-width="2.2" stroke-linecap="round" fill="none"/>
                        <path d="M74 248 L134 232 L192 249 L134 266 Z" fill="#FFFBEB"/>
                    </svg>`,
                    raga: `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 240 280">
                        <defs>
                            <radialGradient id="hr3d" cx="45%" cy="30%" r="65%"><stop offset="0%" stop-color="#334155"/><stop offset="100%" stop-color="#0F172A"/></radialGradient>
                            <radialGradient id="sr3d" cx="42%" cy="35%" r="60%"><stop offset="0%" stop-color="#FFF2E6"/><stop offset="100%" stop-color="#F5C4A7"/></radialGradient>
                        </defs>
                        <path d="M64 280 C70 196, 98 170, 142 170 C186 170, 212 196, 220 280 Z" fill="#E0F2FE"/>
                        <path d="M96 180 L84 280" stroke="#1E3A8A" stroke-width="12" stroke-linecap="round"/>
                        <path d="M178 180 L190 280" stroke="#1E3A8A" stroke-width="12" stroke-linecap="round"/>
                        <path d="M88 96 C88 38, 186 38, 186 96 C190 148, 186 196, 166 224 C144 248, 104 244, 88 216 C76 194, 82 140, 88 96 Z" fill="url(#hr3d)"/>
                        <ellipse cx="135" cy="98" rx="30" ry="36" fill="url(#sr3d)"/>
                        <ellipse cx="121" cy="98" rx="4.2" ry="4.6" fill="#0F172A"/><circle cx="122.4" cy="96.5" r="1.5" fill="#FFF"/>
                        <ellipse cx="147" cy="98" rx="4.2" ry="4.6" fill="#0F172A"/><circle cx="148.4" cy="96.5" r="1.5" fill="#FFF"/>
                        <path d="M125 117 Q134 127 144 117" stroke="#BE4B62" stroke-width="2.5" stroke-linecap="round" fill="none"/>
                        <rect x="155" y="182" width="28" height="62" rx="9" fill="#BAE6FD" stroke="#2563EB" stroke-width="2"/>
                    </svg>`
                };
                const svgMarkup = fallbackSvgs[pillarKey] || fallbackSvgs.rasa;
                imgEl.src = 'data:image/svg+xml;charset=utf-8,' + encodeURIComponent(svgMarkup);
            };
        </script>

        <style>
            body {
                background-color: #F3F6FB;
                background-image: 
                    radial-gradient(circle at 15% 15%, rgba(255, 255, 255, 0.9) 0%, transparent 45%),
                    radial-gradient(circle at 85% 20%, rgba(224, 242, 254, 0.7) 0%, transparent 50%),
                    radial-gradient(circle at 50% 85%, rgba(238, 242, 255, 0.8) 0%, transparent 55%);
                overflow-x: hidden;
            }

            .pillar-bento {
                transform-style: preserve-3d;
                transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.35s ease;
                box-shadow:
                    0 16px 34px -10px rgba(24, 30, 58, 0.08),
                    inset 0 2px 3px rgba(255, 255, 255, 0.9),
                    inset 0 -6px 14px rgba(24, 30, 58, 0.04);
            }
            .pillar-bento:hover {
                box-shadow:
                    0 28px 48px -14px rgba(24, 30, 58, 0.16),
                    inset 0 2px 4px rgba(255, 255, 255, 0.95),
                    inset 0 -8px 18px rgba(24, 30, 58, 0.05);
            }
            .pillar-bento .pillar-content-3d {
                transform: translateZ(26px);
                transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1);
            }
            .pillar-bento .arrow-btn {
                transform: translateZ(34px);
                box-shadow: 0 10px 20px -4px rgba(24, 30, 58, 0.14), inset 0 1px 2px #ffffff;
            }
            .pillar-bento:hover .arrow-btn {
                transform: translateZ(42px) scale(1.1) translateX(2px);
            }
            .pillar-bento:hover .char-3d-img {
                transform: translateZ(32px) scale(1.07) translateY(-4px);
                filter: drop-shadow(-8px 14px 18px rgba(24, 30, 58, 0.16));
            }
            .char-3d-img {
                transform: translateZ(20px);
                filter: drop-shadow(-6px 10px 14px rgba(24, 30, 58, 0.11));
                transition: transform 0.45s cubic-bezier(0.22, 1, 0.36, 1), filter 0.45s ease;
                -webkit-mask-image: linear-gradient(to right, transparent 0%, rgba(0, 0, 0, 0.85) 18%, #000 38%),
                                    linear-gradient(to bottom, transparent 0%, #000 10%, #000 94%, transparent 100%);
                -webkit-mask-composite: source-in;
                mask-image: linear-gradient(to right, transparent 0%, rgba(0, 0, 0, 0.85) 18%, #000 38%),
                            linear-gradient(to bottom, transparent 0%, #000 10%, #000 94%, transparent 100%);
                mask-composite: intersect;
            }
            .pillar-sheen {
                background: radial-gradient(circle at var(--mouse-x, 50%) var(--mouse-y, 50%), rgba(255, 255, 255, 0.55) 0%, transparent 62%);
                opacity: 0;
                transition: opacity 0.35s ease;
            }
            .pillar-bento:hover .pillar-sheen {
                opacity: 1;
            }

            @keyframes floatSlow {
                0%, 100% { transform: translateY(0px); }
                50% { transform: translateY(-4px); }
            }
            .float-element {
                animation: floatSlow 4s ease-in-out infinite;
            }

            @keyframes modalPop {
                0% { opacity: 0; transform: scale(0.95) translateY(10px); }
                100% { opacity: 1; transform: scale(1) translateY(0); }
            }
            .modal-animate {
                animation: modalPop 0.25s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            }
        </style>
    </head>
    <body class="text-navy antialiased selection:bg-indigoBrand selection:text-white min-h-screen flex flex-col justify-between relative">

        <!-- =====================================================================
            DEKORASI LATAR BELAKANG
        ====================================================================== -->
        <div class="fixed inset-0 pointer-events-none z-0 overflow-hidden" aria-hidden="true">
            <svg class="absolute -left-10 -top-6 w-64 h-96 text-slate-300/40" viewBox="0 0 200 320" fill="none">
                <path d="M10 320 V110 C10 55 85 20 85 10 C85 20 160 55 160 110 V320" stroke="currentColor" stroke-width="1.5"/>
                <path d="M24 320 V116 C24 68 85 36 85 26 C85 36 146 68 146 116 V320" stroke="currentColor" stroke-width="1"/>
                <circle cx="85" cy="85" r="22" stroke="currentColor" stroke-width="1" stroke-dasharray="3 3"/>
            </svg>

            <svg class="absolute left-1/2 -translate-x-[58%] top-8 w-[540px] h-[420px] opacity-[0.14]" viewBox="0 0 540 420" fill="none">
                <defs>
                    <linearGradient id="mosqueGrad" x1="270" y1="20" x2="270" y2="400" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#93C5FD"/>
                        <stop offset="60%" stop-color="#CBD5E1"/>
                        <stop offset="100%" stop-color="#F3F6FB" stop-opacity="0"/>
                    </linearGradient>
                </defs>
                <path d="M95 400 V190 C95 110 225 55 225 35 C225 55 355 110 355 190 V400 Z" fill="url(#mosqueGrad)"/>
                <rect x="335" y="115" width="24" height="240" rx="2" fill="#94A3B8"/>
                <path d="M331 115 L347 72 L363 115 Z" fill="#94A3B8"/>
                <line x1="347" y1="55" x2="347" y2="75" stroke="#94A3B8" stroke-width="2.5"/>
                <rect x="330" y="155" width="34" height="6" rx="3" fill="#64748B"/>
                <rect x="330" y="215" width="34" height="6" rx="3" fill="#64748B"/>
                <path d="M170 250 C170 185 235 160 235 148 C235 160 300 185 300 250 Z" fill="#94A3B8"/>
                <line x1="235" y1="132" x2="235" y2="150" stroke="#94A3B8" stroke-width="2.5"/>
                <rect x="155" y="250" width="160" height="130" rx="4" fill="#CBD5E1"/>
                <path d="M215 380 V310 C215 292 235 282 235 282 C235 282 255 292 255 310 V380 Z" fill="#94A3B8"/>
            </svg>

            <div class="absolute -right-24 -top-24 w-[480px] h-[480px] rounded-full bg-gradient-to-bl from-sky-200/45 via-blue-100/25 to-transparent"></div>

            <svg class="hidden sm:block absolute -left-8 -bottom-6 w-56 h-56 blur-[3px] opacity-75" viewBox="0 0 200 200" fill="none">
                <ellipse cx="45" cy="155" rx="36" ry="16" transform="rotate(-35 45 155)" fill="#4D7C0F"/>
                <ellipse cx="85" cy="175" rx="40" ry="17" transform="rotate(-15 85 175)" fill="#65A30D"/>
                <ellipse cx="25" cy="115" rx="32" ry="14" transform="rotate(-55 25 115)" fill="#3F6212"/>
                <ellipse cx="115" cy="190" rx="35" ry="15" transform="rotate(10 115 190)" fill="#84CC16"/>
            </svg>

            <svg class="hidden sm:block absolute -right-6 -bottom-6 w-56 h-56 blur-[3px] opacity-75" viewBox="0 0 200 200" fill="none">
                <ellipse cx="155" cy="155" rx="38" ry="16" transform="rotate(35 155 155)" fill="#4D7C0F"/>
                <ellipse cx="115" cy="178" rx="42" ry="17" transform="rotate(15 115 178)" fill="#65A30D"/>
                <ellipse cx="175" cy="115" rx="32" ry="14" transform="rotate(55 175 115)" fill="#3F6212"/>
            </svg>
        </div>

        <!-- =====================================================================
            1. HEADER / NAVBAR ATAS
        ====================================================================== -->
        <header class="relative z-10 w-full max-w-[1320px] mx-auto px-5 sm:px-8 lg:px-12 pt-6 pb-2">
            <nav class="flex items-center justify-between">
                <a href="{{ route('landing') }}" class="flex items-center gap-3 group">
                    <div class="w-11 h-11 flex items-center justify-center group-hover:rotate-12 transition-transform duration-300">
                        <svg viewBox="0 0 48 48" class="w-11 h-11" fill="none">
                            <rect x="10" y="10" width="28" height="28" rx="4" stroke="#0D9488" stroke-width="2.6"/>
                            <rect x="10" y="10" width="28" height="28" rx="4" transform="rotate(45 24 24)" stroke="#6C5CE7" stroke-width="2.6"/>
                            <circle cx="24" cy="24" r="5" fill="#6C5CE7" fill-opacity="0.15" stroke="#0D9488" stroke-width="2"/>
                        </svg>
                    </div>
                    <div>
                        <div class="text-[22px] sm:text-2xl font-extrabold tracking-tight leading-none">
                            <span class="text-navy">Potensi</span><span class="text-indigoBrand">Ku</span>
                        </div>
                        <p class="text-[11px] sm:text-xs font-medium text-slate-600 mt-1 tracking-wide">
                            Kenali &middot; Kembangkan &middot; Berkontribusi
                        </p>
                    </div>
                </a>

                <a href="#tentang-aplikasi" class="bg-white hover:bg-slate-50 text-navy font-semibold text-xs sm:text-sm px-4 sm:px-5 py-2.5 rounded-full shadow-[0_8px_24px_rgba(24,30,58,0.06)] border border-white flex items-center gap-2.5 transition-all hover:-translate-y-0.5 active:translate-y-0">
                    <span class="w-5 h-5 rounded-md bg-navy text-white flex items-center justify-center text-[11px] font-extrabold">!</span>
                    <span>Tentang Aplikasi</span>
                </a>
            </nav>
        </header>

        <!-- =====================================================================
            2. HERO SECTION (2 KOLOM ASIMETRIS PRESISI)
        ====================================================================== -->
        <main class="relative z-10 w-full max-w-[1320px] mx-auto px-5 sm:px-8 lg:px-12 py-6 lg:py-8 my-auto">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">
                
                <!-- KOLOM KIRI (5 Kolom) -->
                <div class="lg:col-span-5 space-y-6">
                    <div class="inline-flex items-center px-4 py-1.5 rounded-full bg-[#E8EEF7] text-[#3B4262] text-xs sm:text-[13px] font-semibold tracking-wide">
                        Temukan Potensimu, Raih Masa Depanmu
                    </div>

                    <h1 class="text-[36px] sm:text-[44px] xl:text-[50px] font-extrabold text-[#111827] leading-[1.13] tracking-tight">
                        Kembangkan<br>
                        <span class="text-[#6C5CE7]">Minat</span> &amp; <span class="text-[#16877D]">Bakat</span><br>
                        Bersama Nilai-Nilai<br>
                        Islami
                    </h1>

                    <p class="text-slate-600 text-sm sm:text-[15px] leading-[1.7] max-w-lg">
                        <strong class="font-bold text-[#111827]">PotensiKu</strong> adalah platform digital pemetaan dan pengembangan diri secara holistik bagi generasi muda maupun masyarakat umum—memadukan <strong class="font-semibold text-navy">Olah Rasa</strong>, <strong class="font-semibold text-navy">Olah Zikir</strong>, <strong class="font-semibold text-navy">Olah Fikir</strong>, dan <strong class="font-semibold text-navy">Olah Raga</strong> agar setiap individu dapat mengenali potensi terbaik, mengikuti pembinaan terarah, serta melahirkan karya dan kontribusi nyata bagi lingkungan sekitar.
                    </p>

                    <!-- 2 Tombol CTA Utama -->
                    <div class="flex flex-wrap items-center gap-3.5 pt-1">
                        <!-- CTA 1: Masuk ke Sistem -> Langsung menuju Halaman Admin -->
                        <a href="{{ route('admin.dashboard') }}" class="bg-gradient-to-r from-[#6C5CE7] to-[#5B4BC4] hover:from-[#5B4BC4] hover:to-[#4C3DB3] text-white font-bold text-sm sm:text-[15px] px-6 sm:px-7 py-3.5 sm:py-4 rounded-2xl shadow-[0_14px_28px_-6px_rgba(108,92,231,0.45)] hover:shadow-[0_18px_32px_-6px_rgba(108,92,231,0.55)] transition-all hover:-translate-y-0.5 flex items-center gap-2.5">
                            <i data-lucide="arrow-right" class="w-4 h-4 stroke-[2.5]"></i>
                            <span>Masuk ke Sistem</span>
                        </a>

                        <!-- CTA 2: Daftar Akun -> Tetap aktif & membuka modal Daftar Akun seperti sebelumnya -->
                        <button type="button" onclick="openAuthModal('register')" class="bg-white hover:bg-slate-50 text-navy font-bold text-sm sm:text-[15px] px-6 sm:px-7 py-3.5 sm:py-4 rounded-2xl shadow-[0_10px_25px_rgba(24,30,58,0.06)] border border-white transition-all hover:-translate-y-0.5 flex items-center gap-2.5">
                            <i data-lucide="user-plus" class="w-4 h-4 text-navy stroke-[2.2]"></i>
                            <span>Daftar Akun</span>
                        </button>
                    </div>

                    <!-- Social Proof Bar -->
                    <div class="pt-2 flex items-center gap-3.5">
                        <div class="flex -space-x-2.5 shrink-0">
                            <div class="w-10 h-10 rounded-full border-2 border-white bg-slate-200 overflow-hidden shadow-sm">
                                <svg viewBox="0 0 80 80" class="w-full h-full">
                                    <rect width="80" height="80" fill="#E2E8F0"/>
                                    <path d="M16 44 C16 18, 64 18, 64 44 L70 80 L10 80 Z" fill="#1E293B"/>
                                    <ellipse cx="40" cy="40" rx="15" ry="18" fill="#FDE6D8"/>
                                    <path d="M22 44 Q40 66 58 44 L66 80 L14 80 Z" fill="#334155"/>
                                    <circle cx="35" cy="39" r="1.8" fill="#0F172A"/>
                                    <circle cx="45" cy="39" r="1.8" fill="#0F172A"/>
                                    <path d="M36 46 Q40 50 44 46" stroke="#9A3412" stroke-width="1.6" fill="none" stroke-linecap="round"/>
                                </svg>
                            </div>
                            <div class="w-10 h-10 rounded-full border-2 border-white bg-sky-100 overflow-hidden shadow-sm">
                                <svg viewBox="0 0 80 80" class="w-full h-full">
                                    <rect width="80" height="80" fill="#E0F2FE"/>
                                    <path d="M12 80 L18 58 C26 52, 54 52, 62 58 L68 80 Z" fill="#0F172A"/>
                                    <polygon points="34,54 46,54 40,72" fill="#FFFFFF"/>
                                    <polygon points="38,56 42,56 43,70 40,74 37,70" fill="#1E3A8A"/>
                                    <ellipse cx="40" cy="37" rx="14" ry="17" fill="#F7D4BC"/>
                                    <path d="M25 34 C25 16, 55 16, 55 34 C51 25, 29 25, 25 34 Z" fill="#0F172A"/>
                                    <circle cx="35" cy="37" r="1.8" fill="#0F172A"/>
                                    <circle cx="45" cy="37" r="1.8" fill="#0F172A"/>
                                    <path d="M36 44 Q40 48 44 44" stroke="#9A3412" stroke-width="1.6" fill="none" stroke-linecap="round"/>
                                </svg>
                            </div>
                            <div class="w-10 h-10 rounded-full border-2 border-white bg-indigo-100 overflow-hidden shadow-sm">
                                <svg viewBox="0 0 80 80" class="w-full h-full">
                                    <rect width="80" height="80" fill="#EEF2FF"/>
                                    <path d="M12 80 L18 58 C26 52, 54 52, 62 58 L68 80 Z" fill="#1E293B"/>
                                    <polygon points="34,54 46,54 40,72" fill="#FFFFFF"/>
                                    <polygon points="38,56 42,56 43,70 40,74 37,70" fill="#0D9488"/>
                                    <ellipse cx="40" cy="37" rx="14" ry="17" fill="#FDE6D8"/>
                                    <path d="M25 33 C26 15, 55 16, 55 33 C50 24, 30 24, 25 33 Z" fill="#1E293B"/>
                                    <circle cx="35" cy="37" r="1.8" fill="#0F172A"/>
                                    <circle cx="45" cy="37" r="1.8" fill="#0F172A"/>
                                    <path d="M36 44 Q40 48 44 44" stroke="#9A3412" stroke-width="1.6" fill="none" stroke-linecap="round"/>
                                </svg>
                            </div>
                            <div class="w-10 h-10 rounded-full border-2 border-white bg-amber-100 overflow-hidden shadow-sm">
                                <svg viewBox="0 0 80 80" class="w-full h-full">
                                    <rect width="80" height="80" fill="#FEF3C7"/>
                                    <path d="M16 44 C16 18, 64 18, 64 44 L70 80 L10 80 Z" fill="#8D6E63"/>
                                    <ellipse cx="40" cy="40" rx="15" ry="18" fill="#FDE6D8"/>
                                    <path d="M22 44 Q40 66 58 44 L66 80 L14 80 Z" fill="#A1887F"/>
                                    <circle cx="35" cy="39" r="1.8" fill="#0F172A"/>
                                    <circle cx="45" cy="39" r="1.8" fill="#0F172A"/>
                                    <path d="M36 46 Q40 50 44 46" stroke="#9A3412" stroke-width="1.6" fill="none" stroke-linecap="round"/>
                                </svg>
                            </div>
                        </div>
                        <p class="text-xs text-slate-600 leading-snug max-w-[265px]">
                            Bergabung bersama ribuan pengguna dari berbagai kalangan untuk mengenali dan mengembangkan potensi diri.
                        </p>
                    </div>
                </div>

                <!-- KOLOM KANAN (7 Kolom): BENTO GRID 2x2 KARTU PILAR ISLAMI -->
                <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5" style="perspective: 1200px;">
                    
                    <!-- KARTU 1: OLAH RASA -->
                    <div onclick="openPillarModal('rasa')" class="pillar-bento cursor-pointer rounded-[28px] bg-gradient-to-br from-[#FCE7F3] via-[#FAD8EA] to-[#FBCFE8] border-2 border-white p-5 sm:p-6 relative overflow-hidden min-h-[262px] flex flex-col justify-between">
                        <div class="pillar-sheen absolute inset-0 pointer-events-none z-20"></div>
                        <div class="absolute -right-8 -bottom-8 w-52 h-52 rounded-full bg-white/45 blur-md pointer-events-none"></div>

                        <svg class="float-element absolute left-[43%] top-5 w-9 h-9 text-[#EC4899] z-10 pointer-events-none" viewBox="0 0 44 44" fill="none">
                            <path d="M22 34 C22 34 8 24.5 8 15.5 C8 11.2 11.4 8 15.5 8 C18.2 8 20.6 9.6 22 12 C23.4 9.6 25.8 8 28.5 8 C32.6 8 36 11.2 36 15.5 C36 24.5 22 34 22 34 Z" fill="#F472B6" fill-opacity="0.22" stroke="#EC4899" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M36 6 L37.4 9.6 L41 11 L37.4 12.4 L36 16 L34.6 12.4 L31 11 L34.6 9.6 Z" fill="#F472B6"/>
                        </svg>

                        <div class="pillar-content-3d relative z-10 max-w-[52%]">
                            <div class="w-11 h-11 rounded-full bg-gradient-to-tr from-[#EC4899] to-[#F472B6] text-white flex items-center justify-center shadow-lg shadow-pink-500/35 ring-2 ring-white/60 mb-3.5">
                                <i data-lucide="heart" class="w-5 h-5 stroke-[2.3]"></i>
                            </div>
                            <h2 class="text-lg sm:text-[19px] font-extrabold text-[#4A152C] tracking-tight">Olah Rasa</h2>
                            <p class="text-xs text-[#6D2846]/90 mt-1.5 leading-relaxed">
                                Kembangkan empati, kreativitas, dan kepekaan diri.
                            </p>
                        </div>

                        <img
                            src="{{ asset('img/rasa.jpg') }}"
                            data-pillar="rasa"
                            alt="Karakter 3D Olah Rasa"
                            onerror="window.handleImageFallback(this, 'rasa')"
                            class="char-3d-img absolute -right-2 bottom-0 w-[188px] sm:w-[202px] h-[242px] object-cover object-top pointer-events-none select-none"
                        />

                        <button type="button" aria-label="Detail Olah Rasa" class="arrow-btn relative z-10 w-10 h-10 rounded-full bg-white/95 text-[#9D174D] flex items-center justify-center self-end transition-transform">
                            <i data-lucide="arrow-right" class="w-4 h-4 stroke-[2.3]"></i>
                        </button>
                    </div>

                    <!-- KARTU 2: OLAH ZIKIR -->
                    <div onclick="openPillarModal('zikir')" class="pillar-bento cursor-pointer rounded-[28px] bg-gradient-to-br from-[#DCFCE7] via-[#CEFAD8] to-[#BBF7D0] border-2 border-white p-5 sm:p-6 relative overflow-hidden min-h-[262px] flex flex-col justify-between">
                        <div class="pillar-sheen absolute inset-0 pointer-events-none z-20"></div>
                        <div class="absolute -right-8 -bottom-8 w-52 h-52 rounded-full bg-white/45 blur-md pointer-events-none"></div>

                        <svg class="float-element absolute left-[43%] top-5 w-9 h-9 text-[#16A34A] z-10 pointer-events-none" viewBox="0 0 40 40" fill="none">
                            <path d="M24 8 C16.5 9.5, 12 16, 13.5 23.5 C15 30, 21.5 33.5 28 31 C21.5 31, 17 25.5, 17 19 C17 13.5, 20 9.5, 24 8 Z" fill="#22C55E" fill-opacity="0.32" stroke="#16A34A" stroke-width="1.7" stroke-linejoin="round"/>
                            <path d="M30 9 L31.2 12 L34.2 13.2 L31.2 14.4 L30 17.4 L28.8 14.4 L25.8 13.2 L28.8 12 Z" fill="#16A34A"/>
                        </svg>

                        <div class="pillar-content-3d relative z-10 max-w-[52%]">
                            <div class="w-11 h-11 rounded-full bg-gradient-to-tr from-[#16A34A] to-[#22C55E] text-white flex items-center justify-center shadow-lg shadow-emerald-500/35 ring-2 ring-white/60 mb-3.5">
                                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M12 3v2"/>
                                    <path d="M6 12c0-4 6-7 6-7s6 3 6 7"/>
                                    <path d="M4 12h16v8H4z"/>
                                    <path d="M10 20v-4a2 2 0 0 1 4 0v4"/>
                                </svg>
                            </div>
                            <h2 class="text-lg sm:text-[19px] font-extrabold text-[#14532D] tracking-tight">Olah Zikir</h2>
                            <p class="text-xs text-[#166534]/90 mt-1.5 leading-relaxed">
                                Perkuat nilai spiritual dan kedekatan dengan Allah SWT.
                            </p>
                        </div>

                        <img
                            src="{{ asset('img/dzikir.jpg') }}"
                            data-pillar="zikir"
                            alt="Karakter 3D Olah Zikir"
                            onerror="window.handleImageFallback(this, 'zikir')"
                            class="char-3d-img absolute -right-2 bottom-0 w-[192px] sm:w-[206px] h-[245px] object-cover object-top pointer-events-none select-none"
                        />

                        <button type="button" aria-label="Detail Olah Zikir" class="arrow-btn relative z-10 w-10 h-10 rounded-full bg-white/95 text-[#15803D] flex items-center justify-center self-end transition-transform">
                            <i data-lucide="arrow-right" class="w-4 h-4 stroke-[2.3]"></i>
                        </button>
                    </div>

                    <!-- KARTU 3: OLAH FIKIR -->
                    <div onclick="openPillarModal('fikir')" class="pillar-bento cursor-pointer rounded-[28px] bg-gradient-to-br from-[#FEF3C7] via-[#FDEEB3] to-[#FDE68A] border-2 border-white p-5 sm:p-6 relative overflow-hidden min-h-[262px] flex flex-col justify-between">
                        <div class="pillar-sheen absolute inset-0 pointer-events-none z-20"></div>
                        <div class="absolute -right-8 -bottom-8 w-52 h-52 rounded-full bg-white/45 blur-md pointer-events-none"></div>

                        <svg class="float-element absolute left-[43%] top-5 w-9 h-9 text-[#D97706] z-10 pointer-events-none" viewBox="0 0 40 40" fill="none">
                            <path d="M20 6 L22.2 13.8 L30 16 L22.2 18.2 L20 26 L17.8 18.2 L10 16 L17.8 13.8 Z" fill="#F59E0B" fill-opacity="0.35" stroke="#D97706" stroke-width="1.6" stroke-linejoin="round"/>
                            <circle cx="31" cy="27" r="2.2" fill="#D97706"/>
                        </svg>

                        <div class="pillar-content-3d relative z-10 max-w-[52%]">
                            <div class="w-11 h-11 rounded-full bg-gradient-to-tr from-[#EAB308] to-[#FACC15] text-white flex items-center justify-center shadow-lg shadow-amber-500/35 ring-2 ring-white/60 mb-3.5">
                                <i data-lucide="lightbulb" class="w-5 h-5 stroke-[2.3]"></i>
                            </div>
                            <h2 class="text-lg sm:text-[19px] font-extrabold text-[#422006] tracking-tight">Olah Fikir</h2>
                            <p class="text-xs text-[#713F12]/90 mt-1.5 leading-relaxed">
                                Asah kemampuan berpikir kritis, logis, dan solutif.
                            </p>
                        </div>

                        <img
                            src="{{ asset('img/fikir.jpg') }}"
                            data-pillar="fikir"
                            alt="Karakter 3D Olah Fikir"
                            onerror="window.handleImageFallback(this, 'fikir')"
                            class="char-3d-img absolute -right-2 bottom-0 w-[192px] sm:w-[206px] h-[245px] object-cover object-top pointer-events-none select-none"
                        />

                        <button type="button" aria-label="Detail Olah Fikir" class="arrow-btn relative z-10 w-10 h-10 rounded-full bg-white/95 text-[#A16207] flex items-center justify-center self-end transition-transform">
                            <i data-lucide="arrow-right" class="w-4 h-4 stroke-[2.3]"></i>
                        </button>
                    </div>

                    <!-- KARTU 4: OLAH RAGA -->
                    <div onclick="openPillarModal('raga')" class="pillar-bento cursor-pointer rounded-[28px] bg-gradient-to-br from-[#E0F2FE] via-[#CDEAFD] to-[#BAE6FD] border-2 border-white p-5 sm:p-6 relative overflow-hidden min-h-[262px] flex flex-col justify-between">
                        <div class="pillar-sheen absolute inset-0 pointer-events-none z-20"></div>
                        <div class="absolute -right-8 -bottom-8 w-52 h-52 rounded-full bg-white/45 blur-md pointer-events-none"></div>

                        <svg class="float-element absolute left-[43%] top-5 w-9 h-9 text-[#2563EB] z-10 pointer-events-none" viewBox="0 0 44 44" fill="none">
                            <path d="M10 13 L23 18.5" stroke="#3B82F6" stroke-width="2.4" stroke-linecap="round"/>
                            <path d="M8 22 L21.5 24" stroke="#3B82F6" stroke-width="2.4" stroke-linecap="round"/>
                            <path d="M11 31 L22.5 28.5" stroke="#3B82F6" stroke-width="2.4" stroke-linecap="round"/>
                        </svg>

                        <div class="pillar-content-3d relative z-10 max-w-[52%]">
                            <div class="w-11 h-11 rounded-full bg-gradient-to-tr from-[#2563EB] to-[#3B82F6] text-white flex items-center justify-center shadow-lg shadow-blue-500/35 ring-2 ring-white/60 mb-3.5">
                                <i data-lucide="dumbbell" class="w-5 h-5 stroke-[2.3]"></i>
                            </div>
                            <h2 class="text-lg sm:text-[19px] font-extrabold text-[#1E3A8A] tracking-tight">Olah Raga</h2>
                            <p class="text-xs text-[#1E40AF]/90 mt-1.5 leading-relaxed">
                                Jaga kesehatan, kekuatan, dan energi positif.
                            </p>
                        </div>

                        <img
                            src="{{ asset('img/olga.jpg') }}"
                            data-pillar="raga"
                            alt="Karakter 3D Olah Raga"
                            onerror="window.handleImageFallback(this, 'raga')"
                            class="char-3d-img absolute -right-4 -bottom-2 w-[235px] sm:w-[250px] h-[255px] object-cover object-[66%_14%] pointer-events-none select-none"
                        />

                        <button type="button" aria-label="Detail Olah Raga" class="arrow-btn relative z-10 w-10 h-10 rounded-full bg-white/95 text-[#1D4ED8] flex items-center justify-center self-end transition-transform">
                            <i data-lucide="arrow-right" class="w-4 h-4 stroke-[2.3]"></i>
                        </button>
                    </div>

                </div>
            </div>
        </main>

        <!-- =====================================================================
            3. BOTTOM STEPS BAR & PENJELASAN APLIKASI
        ====================================================================== -->
        <section id="tentang-aplikasi" class="relative z-10 w-full max-w-[1320px] mx-auto px-5 sm:px-8 lg:px-12 pb-10 pt-2 space-y-5">
            <div class="bg-white/95 backdrop-blur-xl rounded-[28px] px-5 sm:px-8 py-5 sm:py-6 shadow-[0_14px_34px_rgba(24,30,58,0.05)] border border-white overflow-x-auto">
                <div class="grid grid-cols-4 gap-4 sm:gap-6 lg:gap-8 min-w-[780px] lg:min-w-0 items-center">
                    
                    <div class="flex items-center gap-3.5 sm:gap-4 pr-2 lg:border-r lg:border-slate-100">
                        <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-full bg-[#FCE7EE] text-[#EC4899] flex items-center justify-center shrink-0">
                            <i data-lucide="target" class="w-5 h-5 stroke-[2.3]"></i>
                        </div>
                        <div>
                            <h3 class="text-sm font-extrabold text-navy leading-tight">Kenali Diri</h3>
                            <p class="text-xs text-slate-500 mt-1 leading-snug">Temukan minat dan bakatmu.</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3.5 sm:gap-4 pr-2 lg:border-r lg:border-slate-100">
                        <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-full bg-[#EDE9FE] text-[#7C3AED] flex items-center justify-center shrink-0">
                            <i data-lucide="bar-chart-2" class="w-5 h-5 stroke-[2.3]"></i>
                        </div>
                        <div>
                            <h3 class="text-sm font-extrabold text-navy leading-tight">Kembangkan Potensi</h3>
                            <p class="text-xs text-slate-500 mt-1 leading-snug">Dapatkan rekomendasi pengembangan diri.</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3.5 sm:gap-4 pr-2 lg:border-r lg:border-slate-100">
                        <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-full bg-[#DCFCE7] text-[#16A34A] flex items-center justify-center shrink-0">
                            <i data-lucide="users" class="w-5 h-5 stroke-[2.3]"></i>
                        </div>
                        <div>
                            <h3 class="text-sm font-extrabold text-navy leading-tight">Ikuti Program</h3>
                            <p class="text-xs text-slate-500 mt-1 leading-snug">Akses berbagai kegiatan sesuai minatmu.</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3.5 sm:gap-4">
                        <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-full bg-[#E0F2FE] text-[#2563EB] flex items-center justify-center shrink-0">
                            <i data-lucide="trophy" class="w-5 h-5 stroke-[2.3]"></i>
                        </div>
                        <div>
                            <h3 class="text-sm font-extrabold text-navy leading-tight">Capai Versi Terbaik</h3>
                            <p class="text-xs text-slate-500 mt-1 leading-snug">Raih prestasi dan kontribusi nyata.</p>
                        </div>
                    </div>

                </div>
            </div>

            <div class="bg-white/75 backdrop-blur-xl rounded-[26px] px-6 sm:px-9 py-6 shadow-[0_12px_32px_rgba(24,30,58,0.04)] border border-white/90">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-5 border-b border-slate-200/70">
                    <div>
                        <span class="inline-flex items-center gap-1.5 text-[11px] font-extrabold uppercase tracking-wider text-[#6C5CE7] bg-indigo-50 px-3 py-1 rounded-full">
                            <i data-lucide="sparkles" class="w-3.5 h-3.5"></i>
                            Maksud &amp; Tujuan Aplikasi
                        </span>
                        <h2 class="text-lg sm:text-xl font-extrabold text-[#111827] mt-2">
                            Mengapa PotensiKu Hadir untuk Semua Kalangan?
                        </h2>
                    </div>
                    <p class="text-xs sm:text-sm text-slate-600 max-w-xl leading-relaxed">
                        Dirancang terbuka untuk pelajar, mahasiswa, profesional, maupun masyarakat umum sebagai wadah pembinaan karakter berbasis nilai Islami yang terukur, terarah, dan berdampak nyata.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-5 pt-5">
                    <div class="bg-white/90 rounded-2xl p-4 border border-slate-100 flex items-start gap-3.5">
                        <div class="w-9 h-9 rounded-xl bg-indigo-50 text-[#6C5CE7] flex items-center justify-center shrink-0 font-extrabold text-xs">
                            01
                        </div>
                        <div>
                            <h3 class="text-xs sm:text-sm font-extrabold text-[#111827]">Pemetaan Potensi Holistik</h3>
                            <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                                Memetakan kecenderungan bakat setiap individu secara seimbang melalui <strong>4 Pilar Pengembangan Diri</strong> (Olah Rasa, Olah Zikir, Olah Fikir, dan Olah Raga).
                            </p>
                        </div>
                    </div>

                    <div class="bg-white/90 rounded-2xl p-4 border border-slate-100 flex items-start gap-3.5">
                        <div class="w-9 h-9 rounded-xl bg-teal-50 text-[#16877D] flex items-center justify-center shrink-0 font-extrabold text-xs">
                            02
                        </div>
                        <div>
                            <h3 class="text-xs sm:text-sm font-extrabold text-[#111827]">Rekomendasi Program &amp; Komunitas</h3>
                            <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                                Menghubungkan peserta secara otomatis dengan kelas pengembangan, mentoring, forum kolaborasi, dan komunitas yang sesuai minat maupun latar belakang.
                            </p>
                        </div>
                    </div>

                    <div class="bg-white/90 rounded-2xl p-4 border border-slate-100 flex items-start gap-3.5">
                        <div class="w-9 h-9 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0 font-extrabold text-xs">
                            03
                        </div>
                        <div>
                            <h3 class="text-xs sm:text-sm font-extrabold text-[#111827]">Portofolio Karya &amp; Kontribusi</h3>
                            <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                                Merekam jejak partisipasi, sertifikasi kegiatan, karya, dan kontribusi sosial sebagai portofolio pengembangan diri berkelanjutan.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- =====================================================================
            4. MODAL DAFTAR AKUN & AUTENTIKASI (TETAP AKTIF SEPERTI SEMULA)
        ====================================================================== -->
        <div id="auth-modal" onclick="if(event.target === this) closeAllModals()" class="fixed inset-0 z-50 hidden items-center justify-center bg-navy/45 backdrop-blur-sm p-4 overflow-y-auto">
            <div class="modal-animate bg-white rounded-[28px] max-w-md w-full p-6 sm:p-7 shadow-2xl border border-slate-100 relative my-auto">
                <button type="button" onclick="closeAllModals()" class="absolute right-5 top-5 w-9 h-9 rounded-full bg-slate-100 hover:bg-slate-200 flex items-center justify-center text-slate-600 transition-colors">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>

                <div class="flex p-1 bg-[#F3F6FB] rounded-2xl mb-5 mr-8">
                    <button type="button" id="modal-tab-login" onclick="switchAuthMode('login')" class="flex-1 py-2 text-xs sm:text-sm font-bold rounded-xl text-slate-500 hover:text-navy transition-all">
                        Masuk ke Sistem
                    </button>
                    <button type="button" id="modal-tab-register" onclick="switchAuthMode('register')" class="flex-1 py-2 text-xs sm:text-sm font-bold rounded-xl bg-white text-navy shadow-sm transition-all">
                        Daftar Akun
                    </button>
                </div>

                <div class="mb-4">
                    <h3 id="modal-auth-title" class="text-xl sm:text-2xl font-extrabold text-navy">Daftar Akun Baru ✨</h3>
                    <p id="modal-auth-desc" class="text-xs sm:text-sm text-slate-500 mt-1">
                        Terbuka untuk umum! Lengkapi data singkat untuk mulai memetakan potensi 4 pilar.
                    </p>
                </div>

                <button type="button" onclick="simulateDashboardEnter('Akun Google', 'Masyarakat Umum', 'Olah Fikir')" class="w-full py-2.5 px-4 rounded-2xl border-2 border-slate-200 hover:border-indigoBrand hover:bg-indigo-50/40 text-navy font-bold text-xs sm:text-sm flex items-center justify-center gap-2.5 transition-all mb-3.5">
                    <svg class="w-4 h-4" viewBox="0 0 24 24">
                        <path fill="#EA4335" d="M12 5c1.6 0 3 .6 4.1 1.7l3.1-3.1C17.3 1.7 14.8 1 12 1 7.4 1 3.5 3.6 1.6 7.4l3.7 2.8C6.2 7.2 8.9 5 12 5z"/>
                        <path fill="#4285F4" d="M23.5 12.3c0-.8-.1-1.6-.2-2.3H12v4.5h6.5c-.3 1.5-1.1 2.8-2.4 3.6l3.7 2.9c2.2-2 3.7-5 3.7-8.7z"/>
                        <path fill="#FBBC05" d="M5.3 14.8c-.2-.8-.4-1.6-.4-2.5s.2-1.7.4-2.5L1.6 7C.6 9 0 11.2 0 13.5s.6 4.5 1.6 6.5l3.7-2.8z"/>
                        <path fill="#34A853" d="M12 24c3.2 0 6-1.1 8-3l-3.7-2.9c-1.1.7-2.5 1.2-4.3 1.2-3.1 0-5.8-2.1-6.7-5l-3.7 2.8C3.5 21.1 7.4 24 12 24z"/>
                    </svg>
                    <span>Lanjutkan dengan Google</span>
                </button>

                <div class="relative flex py-1 items-center mb-3.5">
                    <div class="flex-grow border-t border-slate-200"></div>
                    <span class="flex-shrink mx-3 text-[11px] font-bold uppercase tracking-wider text-slate-400">atau isi formulir</span>
                    <div class="flex-grow border-t border-slate-200"></div>
                </div>

                <form onsubmit="handleAuthSubmit(event)" class="space-y-3">
                    <div id="reg-name-group" class="space-y-1">
                        <label class="block text-xs font-bold text-navy">Nama Lengkap</label>
                        <input type="text" id="input-fullname" required placeholder="Contoh: Ahmad Fauzan / Siti Aisyah" class="w-full px-4 py-2.5 rounded-2xl bg-[#F3F6FB] border border-slate-200 text-sm focus:outline-none focus:bg-white focus:border-indigoBrand transition-all">
                    </div>

                    <div class="space-y-1">
                        <label id="label-identity" class="block text-xs font-bold text-navy">Email atau Nomor WhatsApp</label>
                        <input type="text" id="input-identity" required placeholder="Contoh: sitiaisyah@email.com atau 08123456789" class="w-full px-4 py-2.5 rounded-2xl bg-[#F3F6FB] border border-slate-200 text-sm focus:outline-none focus:bg-white focus:border-indigoBrand transition-all">
                    </div>

                    <div id="reg-extra-fields" class="space-y-3">
                        <div class="space-y-1">
                            <label class="block text-xs font-bold text-navy">Kategori / Latar Belakang Pengguna</label>
                            <select id="input-category" class="w-full px-4 py-2.5 rounded-2xl bg-[#F3F6FB] border border-slate-200 text-sm focus:outline-none focus:bg-white focus:border-indigoBrand transition-all">
                                <option value="Pelajar / Mahasiswa">Pelajar / Mahasiswa</option>
                                <option value="Profesional / Karyawan">Profesional / Karyawan</option>
                                <option value="Wirausaha / UMKM">Wirausaha / UMKM</option>
                                <option value="Pendidik / Akademisi">Pendidik / Akademisi</option>
                                <option value="Komunitas / Masyarakat Umum">Komunitas / Masyarakat Umum</option>
                            </select>
                        </div>

                        <div class="space-y-1">
                            <label class="block text-xs font-bold text-navy">Instansi / Domisili <span class="text-slate-400 font-medium">(Opsional)</span></label>
                            <input type="text" id="input-domicile" placeholder="Contoh: Kota Bandung / Nama Komunitas / Perusahaan" class="w-full px-4 py-2.5 rounded-2xl bg-[#F3F6FB] border border-slate-200 text-sm focus:outline-none focus:bg-white focus:border-indigoBrand transition-all">
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-0.5">
                        <label class="inline-flex items-center gap-2 text-xs text-slate-600 cursor-pointer select-none">
                            <input type="checkbox" id="input-remember" checked class="w-4 h-4 rounded border-slate-300 text-indigoBrand focus:ring-indigoBrand">
                            <span>Ingat saya di perangkat ini</span>
                        </label>
                    </div>

                    <div class="space-y-1">
                        <div class="flex justify-between items-center">
                            <label class="block text-xs font-bold text-navy">Kata Sandi</label>
                            <button type="button" onclick="showToast('Tautan pemulihan sandi telah dikirim ke Email / WhatsApp terdaftar Anda.')" class="text-[11px] font-bold text-indigoBrand hover:underline">Lupa sandi?</button>
                        </div>
                        <div class="relative">
                            <input type="password" id="input-password" required placeholder="••••••••" class="w-full px-4 py-2.5 pr-11 rounded-2xl bg-[#F3F6FB] border border-slate-200 text-sm focus:outline-none focus:bg-white focus:border-indigoBrand transition-all">
                            <button type="button" onclick="togglePwdVisibility()" class="absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-navy">
                                <i id="pwd-eye" data-lucide="eye" class="w-4 h-4"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" id="modal-submit-btn" class="w-full py-3.5 px-5 rounded-2xl bg-gradient-to-r from-[#6C5CE7] to-[#5B4BC4] hover:from-[#5B4BC4] hover:to-[#4C3DB3] text-white font-bold text-sm shadow-lg shadow-indigo-500/30 transition-all flex items-center justify-center gap-2 mt-2">
                        <span id="modal-submit-label">Daftar &amp; Masuk ke Sistem</span>
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </button>
                </form>
            </div>
        </div>

        <!-- =====================================================================
            5. MODAL DETAIL PILAR (SAAT KARTU BENTO DIKLIK)
        ====================================================================== -->
        <div id="pillar-modal" onclick="if(event.target === this) closeAllModals()" class="fixed inset-0 z-50 hidden items-center justify-center bg-navy/45 backdrop-blur-sm p-4">
            <div class="modal-animate bg-white rounded-[28px] max-w-lg w-full p-6 sm:p-7 shadow-2xl border border-slate-100 relative">
                <button type="button" onclick="closeAllModals()" class="absolute right-5 top-5 w-9 h-9 rounded-full bg-slate-100 hover:bg-slate-200 flex items-center justify-center text-slate-600">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
                <div id="pillar-modal-badge" class="inline-flex items-center px-3 py-1 rounded-full text-xs font-extrabold mb-3">
                    Pilar Pengembangan
                </div>
                <h3 id="pillar-modal-title" class="text-2xl font-extrabold text-navy">Judul Pilar</h3>
                <p id="pillar-modal-desc" class="text-sm text-slate-600 mt-2 leading-relaxed">
                    Deskripsi lengkap pilar.
                </p>
                <div class="mt-4 bg-[#F3F6FB] rounded-2xl p-4">
                    <p class="text-xs font-extrabold text-navy uppercase tracking-wider mb-2.5">Rekomendasi Program &amp; Komunitas Terbuka:</p>
                    <ul id="pillar-modal-list" class="space-y-2 text-xs sm:text-sm text-slate-700"></ul>
                </div>
                <div class="mt-6 flex gap-3">
                    <button type="button" id="pillar-register-cta" onclick="registerWithSelectedPillar()" class="flex-1 py-3 px-4 rounded-2xl bg-indigoBrand hover:bg-indigoHover text-white font-bold text-xs sm:text-sm transition-colors">
                        Daftar &amp; Pilih Pilar Ini
                    </button>
                    <button type="button" onclick="closeAllModals()" class="py-3 px-4 rounded-2xl bg-slate-100 hover:bg-slate-200 text-navy font-bold text-xs sm:text-sm transition-colors">
                        Tutup
                    </button>
                </div>
            </div>
        </div>

        <!-- =====================================================================
            6. PRATINJAU PENDAFTARAN PENGGUNA (NON-ADMIN)
        ====================================================================== -->
        <div id="dashboard-preview-modal" onclick="if(event.target === this) closeAllModals()" class="fixed inset-0 z-50 hidden items-center justify-center bg-navy/50 backdrop-blur-md p-4">
            <div class="modal-animate bg-white rounded-[28px] max-w-xl w-full p-6 sm:p-8 shadow-2xl border border-white text-center relative">
                <div class="w-16 h-16 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="check-circle-2" class="w-9 h-9"></i>
                </div>
                <div class="flex items-center justify-center gap-2 flex-wrap">
                    <span class="px-3 py-1 rounded-full bg-indigo-50 text-indigoBrand text-xs font-extrabold">Pendaftaran Berhasil</span>
                    <span id="user-category-badge" class="px-3 py-1 rounded-full bg-teal-50 text-tealBrand text-xs font-extrabold">Masyarakat Umum</span>
                </div>
                <h3 id="welcome-user-title" class="text-2xl font-extrabold text-navy mt-2.5">Assalamu'alaikum!</h3>
                <p id="welcome-user-subtitle" class="text-xs sm:text-sm text-slate-500 mt-1.5 max-w-md mx-auto">
                    Sesi akun aktif. Anda siap mengisi asesmen pemetaan 4 pilar dan bergabung ke program pengembangan pilihan Anda.
                </p>
                <div class="grid grid-cols-4 gap-2 my-5 text-center">
                    <div class="p-2.5 rounded-2xl bg-[#FCE7EE]">
                        <p class="text-[11px] font-bold text-[#9D174D]">Olah Rasa</p>
                        <p class="text-sm font-extrabold text-navy mt-0.5">85%</p>
                    </div>
                    <div class="p-2.5 rounded-2xl bg-[#DCFCE7]">
                        <p class="text-[11px] font-bold text-[#15803D]">Olah Zikir</p>
                        <p class="text-sm font-extrabold text-navy mt-0.5">90%</p>
                    </div>
                    <div class="p-2.5 rounded-2xl bg-[#FEF3C7]">
                        <p class="text-[11px] font-bold text-[#A16207]">Olah Fikir</p>
                        <p class="text-sm font-extrabold text-navy mt-0.5">88%</p>
                    </div>
                    <div class="p-2.5 rounded-2xl bg-[#E0F2FE]">
                        <p class="text-[11px] font-bold text-[#1D4ED8]">Olah Raga</p>
                        <p class="text-sm font-extrabold text-navy mt-0.5">80%</p>
                    </div>
                </div>
                <button type="button" onclick="closeAllModals()" class="w-full py-3.5 rounded-2xl bg-gradient-to-r from-[#6C5CE7] to-[#5B4BC4] text-white font-bold text-sm shadow-lg shadow-indigo-500/25">
                    Kembali ke Beranda
                </button>
            </div>
        </div>

        <!-- =====================================================================
            TOAST NOTIFICATION
        ====================================================================== -->
        <div id="toast" class="fixed bottom-6 right-6 z-50 transform translate-y-24 opacity-0 transition-all duration-300 pointer-events-none">
            <div class="bg-navy text-white px-4 py-3 rounded-2xl shadow-xl flex items-center gap-2.5 text-xs sm:text-sm font-semibold">
                <span class="w-2.5 h-2.5 rounded-full bg-teal-400"></span>
                <span id="toast-msg">Notifikasi</span>
            </div>
        </div>

        <!-- =====================================================================
            JAVASCRIPT INTERAKTIVITAS
        ====================================================================== -->
        <script>
            lucide.createIcons();

            document.querySelectorAll('img[data-pillar]').forEach(img => {
                if (img.complete && img.naturalWidth === 0) {
                    window.handleImageFallback(img, img.dataset.pillar);
                }
            });

            document.querySelectorAll('.pillar-bento').forEach(card => {
                card.addEventListener('mousemove', (e) => {
                    const rect = card.getBoundingClientRect();
                    const x = e.clientX - rect.left;
                    const y = e.clientY - rect.top;
                    const rotateX = ((y / rect.height) - 0.5) * -10;
                    const rotateY = ((x / rect.width) - 0.5) * 10;

                    card.style.setProperty('--mouse-x', `${(x / rect.width) * 100}%`);
                    card.style.setProperty('--mouse-y', `${(y / rect.height) * 100}%`);
                    card.style.transform = `translateY(-6px) rotateX(${rotateX.toFixed(2)}deg) rotateY(${rotateY.toFixed(2)}deg)`;
                });

                card.addEventListener('mouseleave', () => {
                    card.style.transform = '';
                });
            });

            let currentAuthMode = 'register';
            let activePillarName = 'Olah Rasa';
            let selectedPillarForReg = null;

            const pillarDetails = {
                rasa: {
                    pilarValue: 'Olah Rasa',
                    title: 'Olah Rasa — Empati & Kreativitas',
                    badge: '💗 Pilar Olah Rasa',
                    badgeClass: 'bg-[#FCE7EE] text-[#9D174D]',
                    desc: 'Mengembangkan kehalusan budi pekerti, kepekaan sosial, serta ekspresi seni yang selaras dengan nilai-nilai keindahan Islami bagi semua kalangan.',
                    items: [
                        'Kelas Kaligrafi Islam, Ilustrasi & Desain Grafis Kreatif',
                        'Komunitas Seni Suara, Nasyid & Musik Akustik Positif',
                        'Klub Penulisan Kreatif, Sastra & Komunikasi Publik',
                        'Gerakan Relawan Sosial, Filantropi & Pemberdayaan Masyarakat'
                    ]
                },
                zikir: {
                    pilarValue: 'Olah Zikir',
                    title: 'Olah Zikir — Spiritualitas & Akhlak',
                    badge: '🕌 Pilar Olah Zikir',
                    badgeClass: 'bg-[#DCFCE7] text-[#15803D]',
                    desc: 'Memperkokoh keimanan, ketenangan batin, kecintaan pada Al-Qur\'an, dan integritas akhlak dalam kehidupan pribadi maupun profesional.',
                    items: [
                        'Halaqah & Mentoring Penguatan Karakter Islami',
                        'Kelas Tahsin, Tilawah & Tahfidz Al-Qur\'an Terbuka',
                        'Kajian Kepemimpinan & Etika Bisnis / Profesi Syariah',
                        'Komunitas Masjid & Gerakan Kebaikan Lingkungan'
                    ]
                },
                fikir: {
                    pilarValue: 'Olah Fikir',
                    title: 'Olah Fikir — Kritis, Logis & Solutif',
                    badge: '💡 Pilar Olah Fikir',
                    badgeClass: 'bg-[#FEF3C7] text-[#A16207]',
                    desc: 'Mengasah ketajaman intelektual, literasi digital, inovasi teknologi, serta kemampuan analisis dan pemecahan masalah nyata.',
                    items: [
                        'Lokakarya Riset, Penulisan Ilmiah & Inovasi Sosial',
                        'Klub Diskusi Strategis, Literasi Buku & Bahasa Asing',
                        'Bootcamp Teknologi Digital, AI & Kewirausahaan Kreatif',
                        'Forum Pemecahan Masalah Komunitas & Inkubasi Ide'
                    ]
                },
                raga: {
                    pilarValue: 'Olah Raga',
                    title: 'Olah Raga — Kesehatan & Energi Positif',
                    badge: '💪 Pilar Olah Raga',
                    badgeClass: 'bg-[#E0F2FE] text-[#1D4ED8]',
                    desc: 'Membangun kebugaran jasmani, sportivitas, ketangguhan mental, dan gaya hidup aktif sehat untuk menunjang produktivitas harian.',
                    items: [
                        'Klub Panahan Sunnah, Berkuda & Renang Komunitas',
                        'Seni Bela Diri Nusantara & Kebugaran Jasmani',
                        'Komunitas Lari Sehat, Bersepeda & Olahraga Tim',
                        'Edukasi Pola Hidup Sehat & Manajemen Stres Fisik'
                    ]
                }
            };

            function closeAllModals() {
                ['auth-modal', 'pillar-modal', 'dashboard-preview-modal'].forEach(id => {
                    const el = document.getElementById(id);
                    if (el) {
                        el.classList.add('hidden');
                        el.classList.remove('flex');
                    }
                });
            }

            function openPillarModal(key) {
                closeAllModals();
                const data = pillarDetails[key];
                activePillarName = data.pilarValue;

                const modal = document.getElementById('pillar-modal');
                const badge = document.getElementById('pillar-modal-badge');
                badge.textContent = data.badge;
                badge.className = `inline-flex items-center px-3 py-1 rounded-full text-xs font-extrabold mb-3 ${data.badgeClass}`;
                document.getElementById('pillar-modal-title').textContent = data.title;
                document.getElementById('pillar-modal-desc').textContent = data.desc;
                
                const list = document.getElementById('pillar-modal-list');
                list.innerHTML = data.items.map(item => `
                    <li class="flex items-center gap-2.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-indigoBrand shrink-0"></span>
                        <span>${item}</span>
                    </li>
                `).join('');

                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }

            function registerWithSelectedPillar() {
                selectedPillarForReg = activePillarName;
                openAuthModal('register');
                showToast(`Fokus pilar "${activePillarName}" dipilih pada formulir pendaftaran.`);
            }

            function openAuthModal(mode = 'register') {
                closeAllModals();
                switchAuthMode(mode);
                const modal = document.getElementById('auth-modal');
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }

            function switchAuthMode(mode) {
                currentAuthMode = mode;
                const tabLogin = document.getElementById('modal-tab-login');
                const tabReg = document.getElementById('modal-tab-register');
                const nameGroup = document.getElementById('reg-name-group');
                const extraFields = document.getElementById('reg-extra-fields');
                const nameInput = document.getElementById('input-fullname');
                const labelIdentity = document.getElementById('label-identity');
                const inputIdentity = document.getElementById('input-identity');
                const title = document.getElementById('modal-auth-title');
                const desc = document.getElementById('modal-auth-desc');
                const submitLabel = document.getElementById('modal-submit-label');

                if (mode === 'login') {
                    tabLogin.className = 'flex-1 py-2 text-xs sm:text-sm font-bold rounded-xl bg-white text-navy shadow-sm transition-all';
                    tabReg.className = 'flex-1 py-2 text-xs sm:text-sm font-bold rounded-xl text-slate-500 hover:text-navy transition-all';
                    nameGroup.classList.add('hidden');
                    extraFields.classList.add('hidden');
                    nameInput.required = false;
                    labelIdentity.textContent = "Email atau Nomor WhatsApp / Username";
                    inputIdentity.placeholder = "Contoh: ahmad@email.com atau 08123456789";
                    title.textContent = "Assalamu'alaikum! 👋";
                    desc.textContent = "Masuk menggunakan Email, Nomor WhatsApp, atau Username untuk mengakses dasbor potensi Anda.";
                    submitLabel.textContent = "Masuk ke Sistem";
                } else {
                    tabReg.className = 'flex-1 py-2 text-xs sm:text-sm font-bold rounded-xl bg-white text-navy shadow-sm transition-all';
                    tabLogin.className = 'flex-1 py-2 text-xs sm:text-sm font-bold rounded-xl text-slate-500 hover:text-navy transition-all';
                    nameGroup.classList.remove('hidden');
                    extraFields.classList.remove('hidden');
                    nameInput.required = true;
                    labelIdentity.textContent = "Email atau Nomor WhatsApp";
                    inputIdentity.placeholder = "Contoh: sitiaisyah@email.com atau 08123456789";
                    title.textContent = "Daftar Akun Baru ✨";
                    desc.textContent = "Terbuka untuk umum! Lengkapi data singkat untuk mulai memetakan potensi 4 pilar.";
                    submitLabel.textContent = "Daftar & Masuk ke Sistem";
                }
            }

            function togglePwdVisibility() {
                const input = document.getElementById('input-password');
                const icon = document.getElementById('pwd-eye');
                if (input.type === 'password') {
                    input.type = 'text';
                    icon.setAttribute('data-lucide', 'eye-off');
                } else {
                    input.type = 'password';
                    icon.setAttribute('data-lucide', 'eye');
                }
                lucide.createIcons();
            }

            function handleAuthSubmit(e) {
                e.preventDefault();
                if (currentAuthMode === 'login') {
                    window.location.href = @json(route('admin.dashboard'));
                    return;
                }

                const identity = document.getElementById('input-identity').value.trim();
                const fullName = document.getElementById('input-fullname').value.trim();
                const category = document.getElementById('input-category').value;
                const domicile = document.getElementById('input-domicile').value.trim();

                const displayName = fullName || identity;
                const displayCategory = domicile ? `${category} • ${domicile}` : category;

                simulateDashboardEnter(displayName, displayCategory, selectedPillarForReg);
                selectedPillarForReg = null;
            }

            function simulateDashboardEnter(userLabel, categoryLabel, selectedPillar) {
                closeAllModals();
                document.getElementById('welcome-user-title').textContent = `Assalamu'alaikum, ${userLabel}!`;
                document.getElementById('user-category-badge').textContent = categoryLabel;

                const subtitle = document.getElementById('welcome-user-subtitle');
                if (selectedPillar) {
                    subtitle.textContent = `Pendaftaran berhasil dengan fokus utama "${selectedPillar}". Anda siap memulai asesmen 4 pilar dan menjelajahi program terbuka.`;
                } else {
                    subtitle.textContent = `Pendaftaran berhasil! Halaman dasbor pengguna akan dihubungkan pada tahap pengembangan berikutnya.`;
                }

                const preview = document.getElementById('dashboard-preview-modal');
                preview.classList.remove('hidden');
                preview.classList.add('flex');
                showToast(`Pendaftaran akun ${userLabel} berhasil`);
            }

            function showToast(msg) {
                const toast = document.getElementById('toast');
                document.getElementById('toast-msg').textContent = msg;
                toast.classList.remove('translate-y-24', 'opacity-0');
                setTimeout(() => {
                    toast.classList.add('translate-y-24', 'opacity-0');
                }, 3200);
            }
        </script>
    </body>
</html>