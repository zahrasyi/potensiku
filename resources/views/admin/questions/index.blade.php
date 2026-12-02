@extends('layouts.admin')

@php
    $isBakat = $jenis === 'bakat';
    $totalAllStages = array_sum($stageCounts);
    $stageTabs = [
        'penelusuran'  => ['label' => '1. Penelusuran',  'badge' => 'bg-blue-50 text-blue-700 border-blue-200'],
        'pengembangan' => ['label' => '2. Pengembangan', 'badge' => 'bg-emerald-50 text-emerald-700 border-emerald-200'],
        'refleksi'     => ['label' => '3. Refleksi',     'badge' => 'bg-amber-50 text-amber-700 border-amber-200'],
        'portofolio'   => ['label' => '4. Portofolio',   'badge' => 'bg-purple-50 text-purple-700 border-purple-200'],
    ];
    $currentStageMeta = $stageTabs[$tahap] ?? $stageTabs['penelusuran'];
@endphp

@section('title', ($isBakat ? 'Kuesioner Bakat' : 'Kuesioner Minat') . ' — Potensiku Admin')
@section('breadcrumb', 'Kuesioner / ' . ($isBakat ? 'Kuesioner Bakat' : 'Kuesioner Minat'))
@section('page_title', $isBakat ? 'Kuesioner Bakat' : 'Kuesioner Minat')

@section('content')
<div class="fade-in space-y-5">
    <!-- Top Header Card -->
    <div class="bg-white rounded-xl border border-slate-200 p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <h2 class="text-base font-bold text-slate-900">
                    {{ $isBakat ? 'Instrumen Kuesioner Bakat (H01–H15)' : 'Instrumen Kuesioner Minat' }}
                </h2>
                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-50 text-[#1e3a8a] border border-blue-200">
                    {{ $totalAllStages }} Butir
                </span>
            </div>
            <p class="text-xs text-slate-500 mt-1">
                {{ $isBakat
                    ? 'Kelola pernyataan dan indikator asesmen bakat yang terhubung langsung dengan 15 kompetensi UNIDA Gontor dan bobot pakar CF.'
                    : 'Kelola pernyataan dan indikator pemetaan minat mahasiswi di 4 tahapan asesmen beserta bobot pakar CF.' }}
            </p>
        </div>

        <button type="button" onclick="openAddQuestionModal()"
                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg text-xs font-semibold text-white bg-[#1e3a8a] hover:bg-blue-800 transition shrink-0 self-start sm:self-auto cursor-pointer">
            <i class="fas fa-plus text-[11px]"></i>
            <span>Tambah Pertanyaan</span>
        </button>
    </div>

    <!-- 4 Stage Filter Tabs -->
    <div class="flex flex-wrap items-center gap-2">
        @foreach ($stageTabs as $key => $meta)
            <a href="{{ route('admin.questions.index', ['jenis' => $jenis, 'tahap' => $key]) }}"
               class="px-3.5 py-2 rounded-lg text-xs font-semibold border transition {{ $tahap === $key ? 'bg-[#1e3a8a] border-[#1e3a8a] text-white shadow-2xs' : 'bg-white border-slate-200 text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                {{ $meta['label'] }} ({{ $stageCounts[$key] ?? 0 }})
            </a>
        @endforeach
    </div>

    <!-- Table & Filter Card -->
    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <form method="GET" action="{{ route('admin.questions.index', $jenis) }}"
              class="flex flex-col sm:flex-row flex-wrap items-stretch sm:items-center justify-between gap-3 mb-4">
            <input type="hidden" name="tahap" value="{{ $tahap }}">

            <div class="flex flex-col sm:flex-row flex-wrap items-stretch sm:items-center gap-2.5">
                <div class="relative sm:w-64">
                    <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Cari teks pertanyaan..."
                           class="w-full pl-8 pr-3 py-1.5 rounded-lg border border-slate-200 text-xs text-slate-700 focus:outline-none focus:border-[#2563eb]">
                </div>

                <select name="domain_id" onchange="this.form.submit()"
                        class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs text-slate-700 bg-white focus:outline-none focus:border-[#2563eb] max-w-xs">
                    <option value="">Semua Aspek / Domain</option>
                    @foreach ($domains as $dom)
                        <option value="{{ $dom->id }}" {{ (string) request('domain_id') === (string) $dom->id ? 'selected' : '' }}>
                            {{ $dom->nama_domain }}
                        </option>
                    @endforeach
                </select>

                @if ($isBakat)
                    <select name="competency_id" onchange="this.form.submit()"
                            class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs text-slate-700 bg-white focus:outline-none focus:border-[#2563eb]">
                        <option value="">Semua Kompetensi (H01–H15)</option>
                        @foreach ($competencies as $comp)
                            <option value="{{ $comp->id }}" {{ (string) request('competency_id') === (string) $comp->id ? 'selected' : '' }}>
                                {{ $comp->code }} · {{ $comp->name }}
                            </option>
                        @endforeach
                    </select>
                @endif

                <button type="submit"
                        class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-slate-100 hover:bg-slate-200 text-slate-700 transition cursor-pointer">
                    Terapkan
                </button>
            </div>

            <div class="text-xs text-slate-500">
                Menampilkan <strong class="text-slate-800">{{ $questions->firstItem() ?? 0 }}–{{ $questions->lastItem() ?? 0 }}</strong>
                dari <strong class="text-slate-800">{{ $questions->total() }}</strong> butir
            </div>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                        <th class="py-2.5 px-3 w-12">No</th>
                        <th class="py-2.5 px-3 w-64">Tahapan &amp; Aspek</th>
                        <th class="py-2.5 px-3">Pertanyaan Kuesioner</th>
                        @if ($isBakat)
                            <th class="py-2.5 px-3 w-52">Kompetensi (H01–H15)</th>
                        @endif
                        <th class="py-2.5 px-3 w-28 text-center">Bobot Pakar (CF)</th>
                        <th class="py-2.5 px-3 w-24 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs sm:text-[13px]">
                    @forelse ($questions as $idx => $q)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="py-3 px-3 text-slate-400 font-medium">{{ $questions->firstItem() + $idx }}</td>
                            <td class="py-3 px-3 align-top">
                                <span class="inline-block px-2 py-0.5 rounded border text-[10.5px] font-semibold mb-1 {{ $currentStageMeta['badge'] }}">
                                    {{ $currentStageMeta['label'] }}
                                </span>
                                <div class="text-xs text-slate-600 font-medium leading-snug">
                                    {{ $q->domain->nama_domain ?? '-' }}
                                </div>
                            </td>
                            <td class="py-3 px-3 text-slate-800 leading-relaxed align-top">
                                {{ $q->pertanyaan }}
                            </td>
                            @if ($isBakat)
                                <td class="py-3 px-3 align-top">
                                    @if ($q->competency)
                                        <span class="inline-block px-2 py-1 rounded text-xs font-semibold bg-blue-50 text-[#1e3a8a] border border-blue-100">
                                            {{ $q->competency->code }} · {{ $q->competency->name }}
                                        </span>
                                    @else
                                        <span class="text-slate-400 text-xs">-</span>
                                    @endif
                                </td>
                            @endif
                            <td class="py-3 px-3 text-center align-top">
                                <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-bold bg-slate-100 text-slate-800">
                                    {{ number_format((float) $q->bobot_pakar, 2) }}
                                </span>
                            </td>
                            <td class="py-3 px-3 text-right whitespace-nowrap align-top">
                                <button type="button"
                                        data-id="{{ $q->id }}"
                                        data-domain="{{ $q->domain->nama_domain ?? '' }}"
                                        data-text="{{ $q->pertanyaan }}"
                                        data-competency="{{ $q->competency_id }}"
                                        data-weight="{{ number_format((float) $q->bobot_pakar, 2) }}"
                                        onclick="openEditQuestionModal(this)"
                                        title="Edit"
                                        class="p-1.5 rounded-lg text-slate-500 hover:text-[#2563eb] hover:bg-blue-50 transition mr-0.5 cursor-pointer">
                                    <i class="fas fa-pen-to-square text-xs"></i>
                                </button>
                                <button type="button"
                                        data-id="{{ $q->id }}"
                                        data-text="{{ \Illuminate\Support\Str::limit($q->pertanyaan, 70) }}"
                                        onclick="openDeleteQuestionModal(this)"
                                        title="Hapus"
                                        class="p-1.5 rounded-lg text-slate-500 hover:text-red-600 hover:bg-red-50 transition cursor-pointer">
                                    <i class="fas fa-trash-can text-xs"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $isBakat ? 6 : 5 }}" class="py-10 text-center text-slate-400 text-xs">
                                Tidak ada butir pertanyaan yang sesuai filter saat ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($questions->hasPages())
            <div class="pt-4 mt-4 border-t border-slate-100">
                {{ $questions->links() }}
            </div>
        @endif
    </div>
</div>

<!-- ================= MODAL FORM KUESIONER (TAMBAH / EDIT) ================= -->
<div id="question-modal" onclick="if(event.target === this) closeModal('question-modal')"
     class="fixed inset-0 z-50 hidden items-center justify-center modal-backdrop p-4">
    <div class="bg-white rounded-xl w-full max-w-lg shadow-xl border border-slate-200 overflow-hidden fade-in">
        <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-[#1e3a8a] block">
                    {{ $isBakat ? 'KUESIONER BAKAT (H01–H15)' : 'KUESIONER MINAT' }}
                </span>
                <h3 id="q-modal-title" class="text-base font-bold text-slate-900 mt-0.5">
                    Tambah Pertanyaan Baru
                </h3>
            </div>
            <button type="button" onclick="closeModal('question-modal')"
                    class="w-8 h-8 rounded-lg hover:bg-slate-100 text-slate-400 hover:text-slate-700 flex items-center justify-center transition">
                <i class="fas fa-times text-sm"></i>
            </button>
        </div>

        <form id="question-form" method="POST" action="{{ route('admin.questions.store', $jenis) }}" class="p-5 space-y-4">
            @csrf
            <input type="hidden" name="_method" id="q-form-method" value="POST">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div id="q-stage-wrapper">
                    <label for="q-stage" class="block text-xs font-semibold text-slate-700 mb-1">
                        Tahapan Kuesioner <span class="text-red-500">*</span>
                    </label>
                    <select id="q-stage" name="tahap" required
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-800 bg-white focus:outline-none focus:border-[#2563eb]">
                        <option value="penelusuran" {{ $tahap === 'penelusuran' ? 'selected' : '' }}>1. Penelusuran</option>
                        <option value="pengembangan" {{ $tahap === 'pengembangan' ? 'selected' : '' }}>2. Pengembangan</option>
                        <option value="refleksi" {{ $tahap === 'refleksi' ? 'selected' : '' }}>3. Refleksi</option>
                        <option value="portofolio" {{ $tahap === 'portofolio' ? 'selected' : '' }}>4. Portofolio</option>
                    </select>
                </div>

                <div id="q-domain-wrapper">
                    <label for="q-domain" class="block text-xs font-semibold text-slate-700 mb-1">
                        Aspek / Domain <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="q-domain" name="nama_domain" list="existing-domains" required
                           placeholder="Contoh: 1. Kreativitas (Creativity)"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-800 focus:outline-none focus:border-[#2563eb]">
                    <datalist id="existing-domains">
                        @foreach ($domains as $dom)
                            <option value="{{ $dom->nama_domain }}">
                        @endforeach
                    </datalist>
                </div>
            </div>

            <div>
                <label for="q-text" class="block text-xs font-semibold text-slate-700 mb-1">
                    Pertanyaan / Indikator Kuesioner <span class="text-red-500">*</span>
                </label>
                <textarea id="q-text" name="pertanyaan" rows="3" required
                          placeholder="Tuliskan pernyataan atau indikator kuesioner..."
                          class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-800 focus:outline-none focus:border-[#2563eb]"></textarea>
            </div>

            @if ($isBakat)
                <div>
                    <label for="q-competency" class="block text-xs font-semibold text-slate-700 mb-1">
                        Kompetensi Terkait (H01 – H15) <span class="text-red-500">*</span>
                    </label>
                    <select id="q-competency" name="competency_id" required
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-800 bg-white focus:outline-none focus:border-[#2563eb]">
                        @foreach ($competencies as $comp)
                            <option value="{{ $comp->id }}">{{ $comp->code }} · {{ $comp->name }}</option>
                        @endforeach
                    </select>
                </div>
            @endif

            <div>
                <div class="flex items-center justify-between mb-1">
                    <label for="q-weight" class="block text-xs font-semibold text-slate-700">
                        Bobot Pakar CF (0.10 – 1.00) <span class="text-red-500">*</span>
                    </label>
                    <span id="q-weight-preview" class="text-xs font-bold text-[#1e3a8a] bg-blue-50 px-2 py-0.5 rounded">0.85</span>
                </div>
                <div class="flex items-center gap-3">
                    <input type="range" id="q-weight-slider" min="0.1" max="1.0" step="0.05" value="0.85"
                           oninput="syncWeightInputs(this.value)"
                           class="flex-1 accent-[#1e3a8a] cursor-pointer">
                    <input type="number" id="q-weight" name="bobot_pakar" min="0.10" max="1.00" step="0.05" value="0.85" required
                           oninput="syncWeightInputs(this.value)"
                           class="w-20 rounded-lg border border-slate-300 px-2.5 py-1.5 text-sm font-semibold text-center text-slate-800 focus:outline-none focus:border-[#2563eb]">
                </div>
            </div>

            <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
                <button type="button" onclick="closeModal('question-modal')"
                        class="px-4 py-2 rounded-lg text-xs font-semibold text-slate-600 border border-slate-200 hover:bg-slate-50 transition">
                    Batal
                </button>
                <button type="submit"
                        class="px-4 py-2 rounded-lg text-xs font-semibold text-white bg-[#1e3a8a] hover:bg-blue-800 transition">
                    Simpan Pertanyaan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ================= MODAL KONFIRMASI HAPUS PERTANYAAN ================= -->
<div id="delete-question-modal" onclick="if(event.target === this) closeModal('delete-question-modal')"
     class="fixed inset-0 z-50 hidden items-center justify-center modal-backdrop p-4">
    <div class="bg-white rounded-xl w-full max-w-sm shadow-xl border border-slate-200 p-5 text-center fade-in">
        <div class="w-11 h-11 rounded-full bg-red-50 text-red-600 flex items-center justify-center mx-auto mb-3 text-base">
            <i class="fas fa-trash-can"></i>
        </div>
        <h3 class="text-base font-bold text-slate-900 mb-1">Konfirmasi Hapus</h3>
        <p id="delete-q-message" class="text-xs text-slate-500 mb-5 leading-relaxed">
            Apakah Anda yakin ingin menghapus pertanyaan ini?
        </p>
        <form id="delete-question-form" method="POST" action="" class="flex items-center justify-center gap-2">
            @csrf
            @method('DELETE')
            <button type="button" onclick="closeModal('delete-question-modal')"
                    class="px-4 py-2 rounded-lg text-xs font-semibold text-slate-600 border border-slate-200 hover:bg-slate-50 transition">
                Batal
            </button>
            <button type="submit"
                    class="px-4 py-2 rounded-lg text-xs font-semibold text-white bg-red-600 hover:bg-red-700 transition">
                Hapus
            </button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const STORE_QUESTION_URL = @json(route('admin.questions.store', $jenis));
    const UPDATE_QUESTION_BASE = @json(url('/admin/questions'));

    function syncWeightInputs(val) {
        const num = Math.min(1, Math.max(0.1, parseFloat(val) || 0.85));
        document.getElementById('q-weight-slider').value = num;
        document.getElementById('q-weight').value = num.toFixed(2);
        document.getElementById('q-weight-preview').textContent = num.toFixed(2);
    }

    function openAddQuestionModal() {
        const form = document.getElementById('question-form');
        form.action = STORE_QUESTION_URL;
        document.getElementById('q-form-method').value = 'POST';
        document.getElementById('q-modal-title').textContent = 'Tambah Pertanyaan Baru';
        document.getElementById('q-stage-wrapper').classList.remove('hidden');
        document.getElementById('q-domain-wrapper').classList.remove('sm:col-span-2');
        document.getElementById('q-domain').value = '';
        document.getElementById('q-text').value = '';
        syncWeightInputs(0.85);
        openModal('question-modal');
    }

    function openEditQuestionModal(btn) {
        const form = document.getElementById('question-form');
        form.action = `${UPDATE_QUESTION_BASE}/${btn.dataset.id}`;
        document.getElementById('q-form-method').value = 'PUT';
        document.getElementById('q-modal-title').textContent = 'Edit Pertanyaan Kuesioner';
        document.getElementById('q-stage-wrapper').classList.add('hidden');
        document.getElementById('q-domain-wrapper').classList.add('sm:col-span-2');
        document.getElementById('q-domain').value = btn.dataset.domain || '';
        document.getElementById('q-text').value = btn.dataset.text || '';

        const compSelect = document.getElementById('q-competency');
        if (compSelect && btn.dataset.competency) {
            compSelect.value = btn.dataset.competency;
        }
        syncWeightInputs(btn.dataset.weight || 0.85);
        openModal('question-modal');
    }

    function openDeleteQuestionModal(btn) {
        document.getElementById('delete-question-form').action = `${UPDATE_QUESTION_BASE}/${btn.dataset.id}`;
        document.getElementById('delete-q-message').innerHTML =
            `Hapus butir pertanyaan <strong>"${btn.dataset.text}"</strong>?`;
        openModal('delete-question-modal');
    }
</script>
@endpush