@extends('layouts.admin')

@section('title', 'Dashboard Ringkasan — Potensiku Admin')
@section('breadcrumb', 'Dashboard')
@section('page_title', 'Dashboard Ringkasan')

@section('content')
@php
    $competencyIdByCode = \App\Models\Competency::pluck('id', 'code');
    $totalAssessments = max(1, $assessments->count());
    $topMinatPct = $topMinatRow ? round(($topMinatRow->total / $totalAssessments) * 100) : 0;
    $topBakatPct = $topBakatRow ? round(($topBakatRow->total / $totalAssessments) * 100) : 0;

    $studentRows = $assessments->map(function ($a) {
        $statusLabel = $a->status === 'selesai_lengkap' ? 'Selesai' : 'Proses';
        return [
            'name' => $a->user->name ?? '-',
            'nim' => $a->user->nim ?? '-',
            'prodi' => $a->user->prodi ?? '-',
            'kampus' => $a->user->kampus ?? 'Kampus Mantingan',
            'tanggal' => $a->created_at ? $a->created_at->format('d M Y, H:i') . ' WIB' : '-',
            'status' => $statusLabel,
            'refleksiStatus' => $a->refleksi_completed_at ? 'Terisi Lengkap' : 'Belum Selesai',
            'portoStatus' => $a->portofolio_completed_at ? 'Terisi Lengkap' : 'Dalam Proses',
            'minat' => $a->minatDominan->nama_domain ?? 'Belum terpetakan',
            'bakat' => $a->bakatDominan ? ($a->bakatDominan->code . ' · ' . $a->bakatDominan->name) : 'Belum terpetakan',
            'topUkm' => $a->ukmRecommendations->take(3)->map(fn ($rec) => [
                'name' => $rec->ukm->nama ?? '-',
                'cf' => number_format((float) $rec->persentase_kecocokan, 1) . '%',
            ])->values()->toArray(),
            'refleksi' => $a->catatan_refleksi ?: 'Mahasiswi belum menambahkan catatan refleksi diri.',
        ];
    })->values();
@endphp

<div class="fade-in space-y-6">
    <!-- ROW 1: 5 METRIC CARDS -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-4">
        <!-- 1. Total UKM Aktif -->
        <a href="{{ route('admin.ukms.index') }}" class="bg-white rounded-xl border border-slate-200 p-4 hover:border-blue-300 transition block">
            <div class="flex items-center justify-between text-slate-400 mb-2">
                <span class="text-xs font-semibold text-slate-500">Total UKM Aktif</span>
                <span class="w-7 h-7 rounded-lg bg-blue-50 text-[#1e3a8a] flex items-center justify-center">
                    <i class="fas fa-users text-xs"></i>
                </span>
            </div>
            <div class="text-2xl font-extrabold text-slate-900">{{ $totalUkmAll }}</div>
            <p class="text-[11px] text-slate-500 mt-1 font-medium">
                Putri ({{ $totalUkmPutri }}) &amp; Putra ({{ $totalUkmPutra }})
            </p>
        </a>

        <!-- 2. User Mendaftar -->
        <div class="bg-white rounded-xl border border-slate-200 p-4">
            <div class="flex items-center justify-between text-slate-400 mb-2">
                <span class="text-xs font-semibold text-slate-500">User Mendaftar</span>
                <span class="w-7 h-7 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center">
                    <i class="fas fa-user-graduate text-xs"></i>
                </span>
            </div>
            <div class="text-2xl font-extrabold text-slate-900">{{ $totalUsers }}</div>
            <p class="text-[11px] text-emerald-600 font-semibold mt-1">
                {{ $assessments->count() }} sesi pemetaan
            </p>
        </div>

        <!-- 3. UKM Terbanyak Muncul -->
        <div class="bg-white rounded-xl border border-slate-200 p-4">
            <div class="flex items-center justify-between text-slate-400 mb-2">
                <span class="text-xs font-semibold text-slate-500">UKM Terbanyak Muncul</span>
                <span class="w-7 h-7 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center">
                    <i class="fas fa-trophy text-xs"></i>
                </span>
            </div>
            <div class="text-sm font-extrabold text-slate-900 leading-snug truncate" title="{{ $topUkmRow?->ukm?->nama ?? 'Belum ada data' }}">
                {{ $topUkmRow?->ukm?->nama ?? 'Belum ada data' }}
            </div>
            <p class="text-[11px] text-slate-500 font-medium mt-1.5">
                Muncul {{ $topUkmRow?->total ?? 0 }} kali
            </p>
        </div>

        <!-- 4. Minat Terbanyak -->
        <a href="{{ route('admin.questions.index', 'minat') }}" class="bg-white rounded-xl border border-slate-200 p-4 hover:border-blue-300 transition block">
            <div class="flex items-center justify-between text-slate-400 mb-2">
                <span class="text-xs font-semibold text-slate-500">Minat Terbanyak</span>
                <span class="w-7 h-7 rounded-lg bg-purple-50 text-purple-700 flex items-center justify-center">
                    <i class="fas fa-heart text-xs"></i>
                </span>
            </div>
            <div class="text-sm font-extrabold text-slate-900 truncate" title="{{ $topMinatRow?->minatDominan?->nama_domain ?? 'Belum ada data' }}">
                {{ $topMinatRow?->minatDominan?->nama_domain ?? 'Belum ada data' }}
            </div>
            <p class="text-[11px] text-slate-500 font-medium mt-1">
                {{ $topMinatPct }}% mahasiswi
            </p>
        </a>

        <!-- 5. Bakat Terbanyak -->
        <a href="{{ route('admin.questions.index', ['jenis' => 'bakat', 'competency_id' => $topBakatRow?->bakat_dominan_id]) }}"
           class="bg-white rounded-xl border border-slate-200 p-4 hover:border-blue-300 transition block">
            <div class="flex items-center justify-between text-slate-400 mb-2">
                <span class="text-xs font-semibold text-slate-500">Bakat Terbanyak</span>
                <span class="w-7 h-7 rounded-lg bg-blue-50 text-[#2563eb] flex items-center justify-center">
                    <i class="fas fa-award text-xs"></i>
                </span>
            </div>
            <div class="text-sm font-extrabold text-slate-900 truncate">
                @if($topBakatRow && $topBakatRow->bakatDominan)
                    {{ $topBakatRow->bakatDominan->name }} ({{ $topBakatRow->bakatDominan->code }})
                @else
                    Belum ada data
                @endif
            </div>
            <p class="text-[11px] text-slate-500 font-medium mt-1">
                {{ $topBakatPct }}% mahasiswi
            </p>
        </a>
    </div>

    <!-- ROW 2: 2-COLUMN CHARTS GRID (DOUGHNUT & PIE CHART) -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        <!-- Left Card: Top 5 UKM Terbanyak Direkomendasikan -->
        <div class="bg-white rounded-xl border border-slate-200 p-5 flex flex-col justify-between">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">
                        Top 5 UKM Terbanyak Direkomendasikan
                    </h3>
                    <p class="text-xs text-slate-500">Distribusi hasil rekomendasi tertinggi sistem pakar</p>
                </div>
                <div class="inline-flex rounded-lg bg-slate-100 p-0.5 self-start shrink-0">
                    @foreach (['Semua', 'Putri', 'Putra'] as $f)
                        <button type="button" data-ukm-filter="{{ $f }}" onclick="setTopUkmFilter('{{ $f }}')"
                                class="ukm-filter-btn px-2.5 py-1 rounded-md text-xs font-semibold transition cursor-pointer {{ $f === 'Semua' ? 'bg-white text-[#1e3a8a] shadow-2xs' : 'text-slate-500 hover:text-slate-800' }}">
                            {{ $f }}
                        </button>
                    @endforeach
                </div>
            </div>

            <div id="top-ukm-doughnut-container" class="my-auto"></div>
        </div>

        <!-- Right Card: Sebaran UKM per 4 Pilar Olah -->
        <div class="bg-white rounded-xl border border-slate-200 p-5 flex flex-col justify-between">
            <div class="mb-4">
                <h3 class="text-sm font-bold text-slate-900">
                    Sebaran UKM per 4 Pilar Olah
                </h3>
                <p class="text-xs text-slate-500">
                    Proporsi dari {{ $totalUkmAll }} UKM aktif terdaftar (klik pilar untuk membuka direktori)
                </p>
            </div>

            <div id="olah-pie-container" class="my-auto"></div>
        </div>
    </div>

    <!-- ROW 3 (FULL-WIDTH CARD): DISTRIBUSI 15 KOMPETENSI BAKAT PALING SERING MUNCUL (H01–H15) -->
    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-4 mb-5 border-b border-slate-100">
            <div>
                <h3 class="text-sm sm:text-base font-bold text-slate-900">
                    Distribusi 15 Kompetensi Bakat Paling Sering Muncul (H01–H15)
                </h3>
                <p class="text-xs text-slate-500 mt-0.5">
                    Frekuensi kemunculan dan rata-rata skor 15 kompetensi UNIDA Gontor dari asesmen mahasiswi
                </p>
            </div>

            <button type="button" onclick="toggleCompetencyChartSort()"
                    class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg text-xs font-semibold bg-slate-100 hover:bg-slate-200/80 text-slate-800 transition self-start sm:self-auto shrink-0 cursor-pointer">
                <i class="fas fa-arrow-down-wide-short text-[#1e3a8a] text-[11px]"></i>
                <span>Urutan: <strong id="comp-sort-label" class="text-[#1e3a8a]">Tertinggi</strong></span>
            </button>
        </div>

        <div id="competency-radar-container"></div>
    </div>

    <!-- ROW 4: AKTIVITAS PENGISIAN TERBARU TABLE -->
    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3 mb-4">
            <div>
                <div class="flex items-center gap-2">
                    <h3 class="text-sm font-bold text-slate-900">
                        Aktivitas Pengisian Terbaru
                    </h3>
                    <span id="student-count-badge" class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-600">
                        {{ $studentRows->count() }} data
                    </span>
                </div>
                <p class="text-xs text-slate-500 mt-0.5">
                    Klik tombol <strong>Detail</strong> untuk meninjau hasil pemetaan minat, bakat, dan rekomendasi UKM mahasiswi.
                </p>
            </div>

            <!-- Search & Status Filter -->
            <div class="flex flex-col sm:flex-row gap-2">
                <div class="inline-flex rounded-lg bg-slate-100 p-0.5 self-start">
                    @foreach (['Semua', 'Selesai', 'Proses'] as $stFilter)
                        <button type="button" data-st-filter="{{ $stFilter }}" onclick="setStudentStatusFilter('{{ $stFilter }}')"
                                class="st-filter-btn px-2.5 py-1 rounded-md text-xs font-semibold transition cursor-pointer {{ $stFilter === 'Semua' ? 'bg-white text-[#1e3a8a] shadow-2xs' : 'text-slate-500 hover:text-slate-800' }}">
                            {{ $stFilter }}
                        </button>
                    @endforeach
                </div>

                <div class="relative w-full sm:w-56">
                    <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                    <input type="text" oninput="filterStudents(this.value)"
                           placeholder="Cari nama atau kampus..."
                           class="w-full pl-8 pr-3 py-1.5 rounded-lg border border-slate-200 text-xs text-slate-700 focus:outline-none focus:border-[#2563eb]">
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                        <th class="py-2.5 px-3 w-12">No</th>
                        <th class="py-2.5 px-3">Nama Mahasiswi</th>
                        <th class="py-2.5 px-3">Kampus</th>
                        <th class="py-2.5 px-3">Status</th>
                        <th class="py-2.5 px-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody id="student-table-body" class="divide-y divide-slate-100 text-xs sm:text-[13px]"></tbody>
            </table>
        </div>
    </div>
</div>

<!-- ================= MODAL DETAIL PEMETAAN MAHASISWI ================= -->
<div id="student-detail-modal" onclick="if(event.target === this) closeModal('student-detail-modal')"
     class="fixed inset-0 z-50 hidden items-center justify-center modal-backdrop p-4 overflow-y-auto">
    <div class="bg-white rounded-xl w-full max-w-lg shadow-xl border border-slate-200 overflow-hidden my-auto fade-in">
        <div class="px-5 py-4 border-b border-slate-200 flex items-start justify-between gap-4">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-[#1e3a8a] block">
                    Rincian Hasil Pemetaan Mahasiswi
                </span>
                <h3 id="st-modal-name" class="text-base font-bold text-slate-900 mt-0.5">Nama Mahasiswi</h3>
                <p id="st-modal-meta" class="text-xs text-slate-500 mt-0.5">NIM • Program Studi • Kampus</p>
            </div>
            <button type="button" onclick="closeModal('student-detail-modal')"
                    class="w-8 h-8 rounded-lg hover:bg-slate-100 text-slate-400 hover:text-slate-700 flex items-center justify-center transition">
                <i class="fas fa-times text-sm"></i>
            </button>
        </div>

        <div class="p-5 space-y-4 max-h-[80vh] overflow-y-auto">
            <div class="flex flex-wrap items-center justify-between gap-2 text-xs bg-slate-50 px-3.5 py-2.5 rounded-lg border border-slate-200/80">
                <span class="text-slate-500">Waktu Pengisian: <strong id="st-modal-date" class="text-slate-800">-</strong></span>
                <span id="st-modal-status-badge" class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700">Selesai</span>
            </div>

            <div class="grid grid-cols-2 gap-2.5 text-xs">
                <div class="px-3 py-2 rounded-lg border border-slate-200 flex items-center justify-between">
                    <span class="text-slate-500">Refleksi Diri:</span>
                    <span id="st-modal-refleksi-status" class="font-bold text-emerald-700">Terisi</span>
                </div>
                <div class="px-3 py-2 rounded-lg border border-slate-200 flex items-center justify-between">
                    <span class="text-slate-500">Portofolio:</span>
                    <span id="st-modal-porto-status" class="font-bold text-emerald-700">Terisi</span>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                <div class="p-3 rounded-lg border border-slate-200 bg-slate-50/60">
                    <span class="text-[11px] font-semibold text-slate-500 block mb-0.5">Minat Dominan</span>
                    <span id="st-modal-minat" class="text-xs font-bold text-slate-900">-</span>
                </div>
                <div class="p-3 rounded-lg border border-slate-200 bg-slate-50/60">
                    <span class="text-[11px] font-semibold text-slate-500 block mb-0.5">Kompetensi Bakat Dominan</span>
                    <span id="st-modal-bakat" class="text-xs font-bold text-slate-900">-</span>
                </div>
            </div>

            <div>
                <span class="text-xs font-semibold text-slate-700 block mb-2">
                    Top 3 Rekomendasi UKM (Certainty Factor)
                </span>
                <div id="st-modal-top3-ukm" class="space-y-1.5"></div>
            </div>

            <div>
                <span class="text-xs font-semibold text-slate-700 block mb-1">Ringkasan Refleksi Diri</span>
                <p id="st-modal-refleksi" class="text-xs text-slate-600 bg-slate-50 p-3 rounded-lg border border-slate-200 leading-relaxed">"-"</p>
            </div>

            <div class="pt-2 border-t border-slate-100 text-right">
                <button type="button" onclick="closeModal('student-detail-modal')"
                        class="px-4 py-2 rounded-lg text-xs font-semibold text-white bg-[#1e3a8a] hover:bg-blue-800 transition">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const TOP_UKM_BY_FILTER = @json($topUkmByFilter);
    const OLAH_COUNTS       = @json($olahCounts);
    const TOTAL_UKM_ALL     = {{ (int) $totalUkmAll }};
    const COMPETENCY_STATS  = @json($competencyStats);
    const COMP_ID_BY_CODE   = @json($competencyIdByCode);
    const STUDENT_ROWS      = @json($studentRows);
    const BAKAT_BASE_URL    = @json(route('admin.questions.index', 'bakat'));
    const UKM_BASE_URL      = @json(route('admin.ukms.index'));

    const OLAH_META = {
        Olahpikir:  { title: 'Olahpikir',  hex: '#1d4ed8' },
        Olahdzikir: { title: 'Olahdzikir', hex: '#059669' },
        Olahrasa:   { title: 'Olahrasa',   hex: '#7c3aed' },
        Olahraga:   { title: 'Olahraga',   hex: '#d97706' }
    };

    let topUkmFilter = 'Semua';
    let competencySort = 'Tertinggi';
    let studentStatusFilter = 'Semua';
    let studentSearchQuery = '';

    function polarToCartesian(cx, cy, r, angleInDegrees) {
        const rad = ((angleInDegrees - 90) * Math.PI) / 180.0;
        return { x: cx + r * Math.cos(rad), y: cy + r * Math.sin(rad) };
    }

    function describePieSlice(cx, cy, r, startAngle, endAngle) {
        if (endAngle - startAngle >= 359.99) {
            return `M ${cx} ${cy - r} A ${r} ${r} 0 1 1 ${cx} ${cy + r} A ${r} ${r} 0 1 1 ${cx} ${cy - r} Z`;
        }
        const start = polarToCartesian(cx, cy, r, endAngle);
        const end = polarToCartesian(cx, cy, r, startAngle);
        const largeArc = endAngle - startAngle <= 180 ? '0' : '1';
        return ['M', cx, cy, 'L', start.x, start.y, 'A', r, r, 0, largeArc, 0, end.x, end.y, 'Z'].join(' ');
    }

    function describeDoughnutArc(cx, cy, rOuter, rInner, startAngle, endAngle) {
        if (endAngle - startAngle >= 359.99) {
            return [
                `M ${cx} ${cy - rOuter} A ${rOuter} ${rOuter} 0 1 1 ${cx} ${cy + rOuter} A ${rOuter} ${rOuter} 0 1 1 ${cx} ${cy - rOuter} Z`,
                `M ${cx} ${cy - rInner} A ${rInner} ${rInner} 0 1 0 ${cx} ${cy + rInner} A ${rInner} ${rInner} 0 1 0 ${cx} ${cy - rInner} Z`
            ].join(' ');
        }
        const outerStart = polarToCartesian(cx, cy, rOuter, endAngle);
        const outerEnd = polarToCartesian(cx, cy, rOuter, startAngle);
        const innerStart = polarToCartesian(cx, cy, rInner, endAngle);
        const innerEnd = polarToCartesian(cx, cy, rInner, startAngle);
        const largeArc = endAngle - startAngle <= 180 ? '0' : '1';
        return [
            'M', outerStart.x, outerStart.y,
            'A', rOuter, rOuter, 0, largeArc, 0, outerEnd.x, outerEnd.y,
            'L', innerEnd.x, innerEnd.y,
            'A', rInner, rInner, 0, largeArc, 1, innerStart.x, innerStart.y,
            'Z'
        ].join(' ');
    }

    function showChartTooltip(e, title, valueText) {
        const tooltip = document.getElementById('chart-tooltip');
        if (!tooltip) return;
        document.getElementById('tooltip-title').textContent = title;
        document.getElementById('tooltip-value').textContent = valueText;
        tooltip.classList.remove('hidden');
        moveChartTooltip(e);
    }

    function moveChartTooltip(e) {
        const tooltip = document.getElementById('chart-tooltip');
        if (!tooltip || tooltip.classList.contains('hidden')) return;
        let left = e.clientX + 14;
        let top = e.clientY + 14;
        if (left + 225 > window.innerWidth) left = e.clientX - 215;
        if (top + 72 > window.innerHeight) top = e.clientY - 68;
        tooltip.style.left = `${left}px`;
        tooltip.style.top = `${top}px`;
    }

    function hideChartTooltip() {
        const tooltip = document.getElementById('chart-tooltip');
        if (tooltip) tooltip.classList.add('hidden');
    }

    function setDoughnutCenter(valText, labelText) {
        const v = document.getElementById('doughnut-center-val');
        const l = document.getElementById('doughnut-center-lbl');
        if (v) v.textContent = valText;
        if (l) l.textContent = labelText;
    }

    function renderTopUkmDoughnut() {
        const container = document.getElementById('top-ukm-doughnut-container');
        const items = TOP_UKM_BY_FILTER[topUkmFilter] || [];

        if (!items.length) {
            container.innerHTML = `
                <div class="flex flex-col items-center justify-center py-9 px-4 text-center bg-slate-50/80 rounded-xl border border-dashed border-slate-200">
                    <i class="fas fa-chart-pie text-slate-300 text-xl mb-2"></i>
                    <p class="text-xs font-semibold text-slate-600">Belum Ada Data Statistik UKM ${topUkmFilter}</p>
                    <p class="text-[11px] text-slate-400 mt-1 max-w-xs">
                        Tambahkan daftar UKM ${topUkmFilter} pada menu Manajemen UKM untuk mulai menampilkan distribusi rekomendasinya.
                    </p>
                </div>`;
            return;
        }

        const palette = ['#1e3a8a', '#2563eb', '#0d9488', '#d97706', '#64748b'];
        const total = items.reduce((sum, item) => sum + Number(item.count), 0) || 1;
        let currentAngle = 0;

        const slicesHtml = items.map((item, idx) => {
            const count = Number(item.count);
            const pct = ((count / total) * 100).toFixed(1);
            const sweep = (count / total) * 360;
            const pathData = describeDoughnutArc(100, 100, 82, 52, currentAngle, currentAngle + sweep);
            currentAngle += sweep;
            const color = palette[idx % palette.length];
            const safeName = item.name.replace(/'/g, "\\'");

            return `<path d="${pathData}" fill="${color}" fill-rule="evenodd" stroke="#ffffff" stroke-width="2"
                          class="chart-slice hover:opacity-90" style="transform-origin: 100px 100px;"
                          onmouseenter="this.style.transform='scale(1.03)'; setDoughnutCenter('${pct}%', '${safeName}'); showChartTooltip(event, '${safeName}', '${count} kali direkomendasikan (${pct}%)')"
                          onmousemove="moveChartTooltip(event)"
                          onmouseleave="this.style.transform='scale(1)'; setDoughnutCenter('${total}', 'Total Top 5'); hideChartTooltip()"></path>`;
        }).join('');

        const legendHtml = items.map((item, idx) => {
            const count = Number(item.count);
            const pct = ((count / total) * 100).toFixed(1);
            const color = palette[idx % palette.length];
            return `
                <div class="flex items-center justify-between gap-2.5 text-xs py-1.5">
                    <div class="flex items-center gap-2 min-w-0">
                        <span class="w-2.5 h-2.5 rounded-full shrink-0" style="background-color: ${color};"></span>
                        <span class="font-medium text-slate-700 truncate" title="${item.name}">${item.name}</span>
                    </div>
                    <div class="shrink-0 text-right">
                        <span class="font-bold text-slate-900">${count}</span>
                        <span class="text-slate-400 text-[11px] ml-1">(${pct}%)</span>
                    </div>
                </div>`;
        }).join('');

        container.innerHTML = `
            <div class="flex flex-col sm:flex-row items-center gap-5 pt-1">
                <div class="relative w-44 h-44 shrink-0">
                    <svg viewBox="0 0 200 200" class="w-full h-full overflow-visible">${slicesHtml}</svg>
                    <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none px-6 text-center">
                        <span id="doughnut-center-val" class="text-lg font-extrabold text-slate-900 leading-tight">${total}</span>
                        <span id="doughnut-center-lbl" class="text-[10px] font-medium text-slate-400 truncate max-w-[84px] mt-0.5">Total Top 5</span>
                    </div>
                </div>
                <div class="flex-1 w-full divide-y divide-slate-100">${legendHtml}</div>
            </div>`;
    }

    function setTopUkmFilter(filter) {
        topUkmFilter = filter;
        document.querySelectorAll('.ukm-filter-btn').forEach(btn => {
            const active = btn.dataset.ukmFilter === filter;
            btn.className = `ukm-filter-btn px-2.5 py-1 rounded-md text-xs font-semibold transition cursor-pointer ${active ? 'bg-white text-[#1e3a8a] shadow-2xs' : 'text-slate-500 hover:text-slate-800'}`;
        });
        renderTopUkmDoughnut();
    }

    function renderOlahPieChart() {
        const container = document.getElementById('olah-pie-container');
        const keys = ['Olahpikir', 'Olahdzikir', 'Olahrasa', 'Olahraga'];
        const total = TOTAL_UKM_ALL || 1;
        let currentAngle = 0;

        const slicesHtml = keys.map(key => {
            const count = Number(OLAH_COUNTS[key] || 0);
            if (!count) return '';
            const pct = ((count / total) * 100).toFixed(1);
            const sweep = (count / total) * 360;
            const pathData = describePieSlice(100, 100, 82, currentAngle, currentAngle + sweep);
            currentAngle += sweep;
            const meta = OLAH_META[key];

            return `<path d="${pathData}" fill="${meta.hex}" stroke="#ffffff" stroke-width="2"
                          class="chart-slice hover:opacity-90" style="transform-origin: 100px 100px;"
                          onclick="window.location.href='${UKM_BASE_URL}?olah=${key}'"
                          onmouseenter="this.style.transform='scale(1.03)'; showChartTooltip(event, '${meta.title}', '${count} UKM (${pct}%) • Klik untuk lihat direktori')"
                          onmousemove="moveChartTooltip(event)"
                          onmouseleave="this.style.transform='scale(1)'; hideChartTooltip()"></path>`;
        }).join('');

        const legendHtml = keys.map(key => {
            const count = Number(OLAH_COUNTS[key] || 0);
            const pct = TOTAL_UKM_ALL > 0 ? ((count / TOTAL_UKM_ALL) * 100).toFixed(1) : '0.0';
            const meta = OLAH_META[key];
            return `
                <a href="${UKM_BASE_URL}?olah=${key}"
                   class="w-full flex items-center justify-between gap-2.5 text-xs py-1.5 px-2.5 rounded-lg hover:bg-slate-50 transition text-left">
                    <div class="flex items-center gap-2 min-w-0">
                        <span class="w-2.5 h-2.5 rounded-full shrink-0" style="background-color: ${meta.hex};"></span>
                        <span class="font-semibold text-slate-700 truncate">${meta.title}</span>
                    </div>
                    <div class="shrink-0">
                        <span class="font-bold text-slate-900">${count} UKM</span>
                        <span class="text-slate-400 text-[11px] ml-1">(${pct}%)</span>
                    </div>
                </a>`;
        }).join('');

        container.innerHTML = `
            <div class="flex flex-col sm:flex-row items-center gap-5 pt-1">
                <div class="w-44 h-44 shrink-0">
                    <svg viewBox="0 0 200 200" class="w-full h-full overflow-visible">${slicesHtml}</svg>
                </div>
                <div class="flex-1 w-full space-y-0.5">${legendHtml}</div>
            </div>`;
    }

    function goToCompetencyQuestions(code) {
        const compId = COMP_ID_BY_CODE[code] || '';
        window.location.href = compId ? `${BAKAT_BASE_URL}?competency_id=${compId}` : BAKAT_BASE_URL;
    }

    function renderCompetencyRadar() {
        const container = document.getElementById('competency-radar-container');
        const sortedByScore = [...COMPETENCY_STATS].sort((a, b) => Number(b.pct) - Number(a.pct));
        const top3Codes = sortedByScore.slice(0, 3).map(i => i.code);
        const maxScalePct = 100;

        const cx = 170, cy = 170, maxRadius = 112, labelRadius = 134;
        const numAxes = COMPETENCY_STATS.length || 15;

        const gridRingsHtml = [0.25, 0.5, 0.75, 1.0].map((lvl, rIdx) => {
            const r = maxRadius * lvl;
            const pts = COMPETENCY_STATS.map((_, i) => {
                const p = polarToCartesian(cx, cy, r, (i * 360) / numAxes);
                return `${p.x.toFixed(1)},${p.y.toFixed(1)}`;
            }).join(' ');
            return `<polygon points="${pts}" fill="${rIdx === 3 ? '#f8fafc' : 'none'}" stroke="#e2e8f0" stroke-width="1"></polygon>`;
        }).join('');

        const axesAndLabelsHtml = COMPETENCY_STATS.map((item, i) => {
            const angle = (i * 360) / numAxes;
            const outerPt = polarToCartesian(cx, cy, maxRadius, angle);
            const lblPt = polarToCartesian(cx, cy, labelRadius, angle);
            const isTop3 = top3Codes.includes(item.code);

            return `
                <line x1="${cx}" y1="${cy}" x2="${outerPt.x.toFixed(1)}" y2="${outerPt.y.toFixed(1)}" stroke="#e2e8f0" stroke-width="1"></line>
                <text x="${lblPt.x.toFixed(1)}" y="${lblPt.y.toFixed(1)}" text-anchor="middle" dominant-baseline="central"
                      fill="${isTop3 ? '#1e3a8a' : '#475569'}" font-size="11" font-weight="${isTop3 ? '800' : '600'}"
                      class="select-none cursor-pointer hover:fill-[#2563eb]"
                      onclick="goToCompetencyQuestions('${item.code}')">${item.code}</text>`;
        }).join('');

        const dataVertices = COMPETENCY_STATS.map((item, i) => {
            const angle = (i * 360) / numAxes;
            const ratio = Math.min(1, Number(item.pct) / maxScalePct);
            const pt = polarToCartesian(cx, cy, maxRadius * ratio, angle);
            return { ...item, x: pt.x, y: pt.y };
        });

        const dataPolygonPoints = dataVertices.map(v => `${v.x.toFixed(1)},${v.y.toFixed(1)}`).join(' ');

        const vertexDotsHtml = dataVertices.map(v => {
            const safeName = v.name.replace(/'/g, "\\'");
            return `<circle cx="${v.x.toFixed(1)}" cy="${v.y.toFixed(1)}" r="3.8" fill="#1e3a8a" stroke="#ffffff" stroke-width="1.5"
                            class="radar-dot" onclick="goToCompetencyQuestions('${v.code}')"
                            onmouseenter="this.setAttribute('r', '6'); this.setAttribute('fill', '#2563eb'); showChartTooltip(event, '${v.code} · ${safeName}', '${v.count} mahasiswi dominan (Rata-rata ${v.pct}%)')"
                            onmousemove="moveChartTooltip(event)"
                            onmouseleave="this.setAttribute('r', '3.8'); this.setAttribute('fill', '#1e3a8a'); hideChartTooltip()"></circle>`;
        }).join('');

        const isSortedByHighest = competencySort === 'Tertinggi';
        const listOrdered = isSortedByHighest ? sortedByScore : [...COMPETENCY_STATS];

        const listItemsHtml = listOrdered.map((item, idx) => {
            const isTop3 = top3Codes.includes(item.code);
            const barWidthPct = Math.min(100, Math.round(Number(item.pct)));

            return `
                <button type="button" onclick="goToCompetencyQuestions('${item.code}')"
                        class="group w-full text-left p-2.5 rounded-lg border ${isTop3 ? 'border-blue-200/80 bg-blue-50/40 hover:bg-blue-50/80' : 'border-slate-200/70 bg-slate-50/50 hover:bg-slate-100/70'} transition cursor-pointer">
                    <div class="flex items-center justify-between gap-2 mb-1.5">
                        <div class="flex items-center gap-1.5 min-w-0">
                            ${isSortedByHighest ? `<span class="w-5 h-5 rounded-full text-[10px] font-bold flex items-center justify-center shrink-0 ${idx < 3 ? 'bg-[#1e3a8a] text-white' : 'bg-slate-200 text-slate-600'}">${idx + 1}</span>` : ''}
                            <span class="px-1.5 py-0.5 rounded text-[11px] font-bold shrink-0 ${isTop3 ? 'bg-[#1e3a8a] text-white' : 'bg-slate-200/80 text-slate-700'}">${item.code}</span>
                            <span class="text-xs font-semibold text-slate-800 truncate group-hover:text-[#1e3a8a]" title="${item.name}">${item.name}</span>
                        </div>
                        <div class="text-xs shrink-0 whitespace-nowrap">
                            <span class="font-bold text-slate-900">${item.count} mhs</span>
                            <span class="text-[11px] text-slate-500 ml-0.5">(${item.pct}%)</span>
                        </div>
                    </div>
                    <div class="w-full h-1.5 bg-slate-200/80 rounded-full overflow-hidden">
                        <div class="h-full rounded-full transition-all duration-300 ${isTop3 ? 'bg-[#1e3a8a]' : 'bg-blue-500'}" style="width: ${barWidthPct}%;"></div>
                    </div>
                </button>`;
        }).join('');

        container.innerHTML = `
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
                <div class="lg:col-span-5 flex flex-col items-center justify-center">
                    <div class="w-full max-w-[340px] aspect-square">
                        <svg viewBox="0 0 340 340" class="w-full h-full overflow-visible">
                            ${gridRingsHtml}
                            ${axesAndLabelsHtml}
                            <polygon points="${dataPolygonPoints}" fill="rgba(37, 99, 235, 0.16)" stroke="#1d4ed8" stroke-width="2" stroke-linejoin="round"></polygon>
                            ${vertexDotsHtml}
                        </svg>
                    </div>
                    <div class="flex flex-wrap items-center justify-center gap-4 mt-1 text-[11px] text-slate-500">
                        <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-[#1e3a8a]"></span>Top 3 Kompetensi Dominan</span>
                        <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-blue-500"></span>Kompetensi Lainnya</span>
                    </div>
                </div>
                <div class="lg:col-span-7">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">${listItemsHtml}</div>
                </div>
            </div>`;
    }

    function toggleCompetencyChartSort() {
        competencySort = competencySort === 'Tertinggi' ? 'Kode H01–H15' : 'Tertinggi';
        document.getElementById('comp-sort-label').textContent = competencySort;
        renderCompetencyRadar();
    }

    function getFilteredStudents() {
        const q = studentSearchQuery.toLowerCase().trim();
        return STUDENT_ROWS.filter(s => {
            const matchText = s.name.toLowerCase().includes(q) || s.kampus.toLowerCase().includes(q);
            const matchStatus = studentStatusFilter === 'Semua' || s.status === studentStatusFilter;
            return matchText && matchStatus;
        });
    }

    function renderStudentTable() {
        const tbody = document.getElementById('student-table-body');
        const badge = document.getElementById('student-count-badge');
        const list = getFilteredStudents();
        badge.textContent = `${list.length} data`;

        if (!list.length) {
            tbody.innerHTML = `<tr><td colspan="5" class="py-8 text-center text-slate-400 text-xs">Tidak ada data pengisian mahasiswi yang sesuai pencarian.</td></tr>`;
            return;
        }

        tbody.innerHTML = list.map((st, idx) => `
            <tr class="hover:bg-slate-50/80 transition">
                <td class="py-3 px-3 text-slate-400 font-medium">${idx + 1}</td>
                <td class="py-3 px-3 font-semibold text-slate-800">${st.name}</td>
                <td class="py-3 px-3 text-slate-600">${st.kampus}</td>
                <td class="py-3 px-3">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold ${st.status === 'Selesai' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200/70' : 'bg-amber-50 text-amber-700 border border-amber-200/70'}">
                        <span class="w-1.5 h-1.5 rounded-full ${st.status === 'Selesai' ? 'bg-emerald-500' : 'bg-amber-500'}"></span>
                        ${st.status}
                    </span>
                </td>
                <td class="py-3 px-3 text-right">
                    <button type="button" onclick="openStudentDetailModal(${idx})"
                            class="inline-flex items-center gap-1 px-3 py-1 rounded-lg text-xs font-semibold text-[#1e3a8a] border border-blue-200 bg-blue-50/50 hover:bg-blue-100/70 transition cursor-pointer">
                        <span>Detail</span>
                    </button>
                </td>
            </tr>`).join('');
    }

    function setStudentStatusFilter(status) {
        studentStatusFilter = status;
        document.querySelectorAll('.st-filter-btn').forEach(btn => {
            const active = btn.dataset.stFilter === status;
            btn.className = `st-filter-btn px-2.5 py-1 rounded-md text-xs font-semibold transition cursor-pointer ${active ? 'bg-white text-[#1e3a8a] shadow-2xs' : 'text-slate-500 hover:text-slate-800'}`;
        });
        renderStudentTable();
    }

    function filterStudents(val) {
        studentSearchQuery = val;
        renderStudentTable();
    }

    function openStudentDetailModal(idx) {
        const st = getFilteredStudents()[idx];
        if (!st) return;

        document.getElementById('st-modal-name').textContent = st.name;
        document.getElementById('st-modal-meta').textContent = `NIM: ${st.nim} • ${st.prodi} • ${st.kampus}`;
        document.getElementById('st-modal-date').textContent = st.tanggal;

        const statusBadge = document.getElementById('st-modal-status-badge');
        statusBadge.textContent = st.status;
        statusBadge.className = st.status === 'Selesai'
            ? 'px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200'
            : 'px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-50 text-amber-700 border border-amber-200';

        document.getElementById('st-modal-refleksi-status').textContent = st.refleksiStatus;
        document.getElementById('st-modal-porto-status').textContent = st.portoStatus;
        document.getElementById('st-modal-minat').textContent = st.minat;
        document.getElementById('st-modal-bakat').textContent = st.bakat;

        const top3Container = document.getElementById('st-modal-top3-ukm');
        top3Container.innerHTML = (st.topUkm || []).length
            ? st.topUkm.map((item, i) => `
                <div class="flex items-center justify-between gap-3 px-3 py-2 rounded-lg border ${i === 0 ? 'bg-blue-50/60 border-blue-200' : 'bg-slate-50/70 border-slate-200/80'}">
                    <div class="flex items-center gap-2 min-w-0">
                        <span class="w-5 h-5 rounded ${i === 0 ? 'bg-[#1e3a8a] text-white' : 'bg-slate-200 text-slate-700'} text-[11px] font-bold flex items-center justify-center shrink-0">${i + 1}</span>
                        <span class="text-xs font-semibold text-slate-800 truncate">${item.name}</span>
                    </div>
                    <span class="text-xs font-bold shrink-0 ${i === 0 ? 'text-[#1e3a8a]' : 'text-slate-600'}">CF ${item.cf}</span>
                </div>`).join('')
            : `<p class="text-xs text-slate-400">Belum ada rekomendasi UKM.</p>`;

        document.getElementById('st-modal-refleksi').textContent = `"${st.refleksi}"`;
        openModal('student-detail-modal');
    }

    document.addEventListener('DOMContentLoaded', () => {
        renderTopUkmDoughnut();
        renderOlahPieChart();
        renderCompetencyRadar();
        renderStudentTable();
    });
</script>
@endpush