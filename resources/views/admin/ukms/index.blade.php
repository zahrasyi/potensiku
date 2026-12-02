@extends('layouts.admin')

@section('title', 'Manajemen UKM — Potensiku Admin')
@section('breadcrumb', 'Manajemen UKM')
@section('page_title', 'Manajemen UKM')

@section('content')
@php
    $selectedOlah = request('olah', 'ALL');
    $filteredGroups = $selectedOlah === 'ALL'
        ? $ukmsByOlah
        : $ukmsByOlah->only([$selectedOlah]);

    $ukmsFlat = $filteredGroups->flatten(1);

    $olahMeta = [
        'Olahpikir'  => ['badgeBg' => 'bg-blue-50 text-blue-800 border-blue-200',       'defaultTheme' => 'olahpikir-debat'],
        'Olahdzikir' => ['badgeBg' => 'bg-emerald-50 text-emerald-800 border-emerald-200', 'defaultTheme' => 'olahdzikir-tilawah'],
        'Olahrasa'   => ['badgeBg' => 'bg-purple-50 text-purple-800 border-purple-200',  'defaultTheme' => 'olahrasa-seni'],
        'Olahraga'   => ['badgeBg' => 'bg-amber-50 text-amber-800 border-amber-200',     'defaultTheme' => 'olahraga-panahan'],
    ];
@endphp

<div class="fade-in space-y-5">
    <!-- Top Header & Category Tabs Card -->
    <div class="bg-white rounded-xl border border-slate-200 p-5 space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="text-base font-bold text-slate-900">
                    Direktori Unit Kegiatan Mahasiswa (UKM)
                </h2>
                <p class="text-xs text-slate-500 mt-0.5">
                    Kelola daftar UKM UNIDA Gontor per kategori kampus, 4 Pilar Olah, dan pemetaan kompetensi H01–H15.
                </p>
            </div>

            <button type="button" onclick="openAddUkmModal('{{ $kategori === 'Putra' ? 'Putra' : 'Putri' }}')"
                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg text-xs font-semibold text-white bg-[#1e3a8a] hover:bg-blue-800 transition shrink-0 self-start sm:self-auto cursor-pointer">
                <i class="fas fa-plus text-[11px]"></i>
                <span>Tambah UKM</span>
            </button>
        </div>

        <!-- Category Tabs & Filters -->
        <div class="pt-3 border-t border-slate-100 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
            <div class="inline-flex rounded-lg bg-slate-100 p-1 self-start">
                @foreach (['Putri' => 'UKM Putri', 'Putra' => 'UKM Putra', 'Semua' => 'Semua'] as $tabKey => $tabLabel)
                    <a href="{{ route('admin.ukms.index', ['kategori' => $tabKey, 'olah' => $selectedOlah !== 'ALL' ? $selectedOlah : null]) }}"
                       class="px-4 py-1.5 rounded-md text-xs font-bold transition {{ $kategori === $tabKey ? 'bg-[#1e3a8a] text-white shadow-2xs' : 'text-slate-600 hover:text-slate-900' }}">
                        {{ $tabLabel }} ({{ $counts[$tabKey] ?? 0 }})
                    </a>
                @endforeach
            </div>

            <form method="GET" action="{{ route('admin.ukms.index') }}" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5">
                <input type="hidden" name="kategori" value="{{ $kategori }}">

                <select name="olah" onchange="this.form.submit()"
                        class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs text-slate-700 bg-white focus:outline-none focus:border-[#2563eb]">
                    <option value="ALL" {{ $selectedOlah === 'ALL' ? 'selected' : '' }}>Semua Pilar Olah</option>
                    <option value="Olahpikir" {{ $selectedOlah === 'Olahpikir' ? 'selected' : '' }}>Olahpikir</option>
                    <option value="Olahdzikir" {{ $selectedOlah === 'Olahdzikir' ? 'selected' : '' }}>Olahdzikir</option>
                    <option value="Olahrasa" {{ $selectedOlah === 'Olahrasa' ? 'selected' : '' }}>Olahrasa</option>
                    <option value="Olahraga" {{ $selectedOlah === 'Olahraga' ? 'selected' : '' }}>Olahraga</option>
                </select>

                <div class="relative sm:w-60">
                    <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                    <input type="text" name="search" value="{{ $search }}"
                           placeholder="Cari nama atau deskripsi UKM..."
                           class="w-full pl-8 pr-3 py-1.5 rounded-lg border border-slate-200 text-xs text-slate-700 focus:outline-none focus:border-[#2563eb]">
                </div>
            </form>
        </div>
    </div>

    <!-- 3-Column Card Grid -->
    @if ($ukmsFlat->isEmpty())
        <div class="bg-white rounded-xl border border-dashed border-slate-300 p-10 text-center">
            <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
                <i class="fas fa-users-slash text-base"></i>
            </div>
            <h3 class="text-sm font-bold text-slate-900">
                {{ $kategori === 'Putra' && ($counts['Putra'] ?? 0) === 0 ? 'Belum Ada Data UKM Putra' : 'Tidak Ada UKM yang Sesuai Filter' }}
            </h3>
            <p class="text-xs text-slate-500 max-w-md mx-auto mt-1 mb-4">
                {{ $kategori === 'Putra' && ($counts['Putra'] ?? 0) === 0
                    ? 'Saat ini direktori berisi daftar UKM Putri. Klik tombol di bawah untuk menambahkan data UKM Putra.'
                    : 'Coba ubah kata kunci pencarian atau pilih filter Pilar Olah lainnya.' }}
            </p>
            <button type="button" onclick="openAddUkmModal('{{ $kategori === 'Putra' ? 'Putra' : 'Putri' }}')"
                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg text-xs font-semibold text-white bg-[#1e3a8a] hover:bg-blue-800 transition cursor-pointer">
                <i class="fas fa-plus text-[11px]"></i>
                <span>Tambah UKM {{ $kategori === 'Putra' ? 'Putra' : 'Putri' }}</span>
            </button>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach ($ukmsFlat as $ukm)
                @php
                    $meta = $olahMeta[$ukm->olah] ?? $olahMeta['Olahpikir'];
                    $isTheme = $ukm->gambar && str_starts_with($ukm->gambar, 'theme:');
                    $themeKey = $isTheme ? substr($ukm->gambar, 6) : $meta['defaultTheme'];
                    $imgUrl = ($ukm->gambar && !$isTheme) ? asset('storage/' . $ukm->gambar) : '';
                @endphp
                <article class="bg-white rounded-xl border border-slate-200 overflow-hidden flex flex-col justify-between hover:border-slate-300 hover:shadow-md transition">
                    <div>
                        <!-- 4:3 Custom SVG Illustration or Uploaded Photo Header -->
                        <div class="relative w-full aspect-[4/3] bg-slate-100 overflow-hidden border-b border-slate-100">
                            @if ($imgUrl)
                                <img src="{{ $imgUrl }}" alt="{{ $ukm->nama }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full ukm-svg-slot" data-theme="{{ $themeKey }}"></div>
                            @endif

                            <!-- Top-Left Pilar Badge -->
                            <span class="absolute top-2.5 left-2.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold border shadow-2xs bg-white/95 {{ $meta['badgeBg'] }}">
                                {{ $ukm->olah }}
                            </span>

                            <!-- Top-Right Category Badge -->
                            <span class="absolute top-2.5 right-2.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-[#1e3a8a] text-white shadow-2xs">
                                {{ $ukm->kategori }}
                            </span>
                        </div>

                        <!-- Content Body -->
                        <div class="p-4">
                            <h3 class="text-sm font-bold text-slate-900 mb-1.5 leading-snug">
                                {{ $ukm->nama }}
                            </h3>
                            <p class="text-xs text-slate-500 leading-relaxed line-clamp-3 mb-3">
                                {{ $ukm->deskripsi }}
                            </p>

                            <!-- Competency Tags (H01 - H15) -->
                            <div class="flex flex-wrap gap-1.5">
                                @foreach ($ukm->competencies as $comp)
                                    <span class="px-2 py-0.5 rounded text-[10.5px] font-bold bg-blue-50 text-[#1e3a8a] border border-blue-100"
                                          title="{{ $comp->code }} · {{ $comp->name }}">
                                        {{ $comp->code }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Card Footer Actions -->
                    <div class="px-4 py-2.5 border-t border-slate-100 bg-slate-50/50 flex items-center justify-between text-xs">
                        <span class="text-[11px] text-slate-400 font-medium">
                            {{ $ukm->competencies->count() }} kompetensi terkait
                        </span>
                        <div class="flex items-center gap-1.5">
                            <button type="button"
                                    data-id="{{ $ukm->id }}"
                                    data-nama="{{ $ukm->nama }}"
                                    data-kategori="{{ $ukm->kategori }}"
                                    data-olah="{{ $ukm->olah }}"
                                    data-deskripsi="{{ $ukm->deskripsi }}"
                                    data-theme="{{ $themeKey }}"
                                    data-img="{{ $imgUrl }}"
                                    data-comps='@json($ukm->competencies->pluck("id"))'
                                    onclick="openEditUkmModal(this)"
                                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md font-semibold text-slate-600 hover:text-[#2563eb] hover:bg-blue-50 transition cursor-pointer">
                                <i class="fas fa-pen-to-square text-[11px]"></i>
                                <span>Edit</span>
                            </button>
                            <button type="button"
                                    data-id="{{ $ukm->id }}"
                                    data-nama="{{ $ukm->nama }}"
                                    data-meta="{{ $ukm->olah }} • {{ $ukm->kategori }}"
                                    onclick="openDeleteUkmModal(this)"
                                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md font-semibold text-slate-600 hover:text-red-600 hover:bg-red-50 transition cursor-pointer">
                                <i class="fas fa-trash-can text-[11px]"></i>
                                <span>Hapus</span>
                            </button>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</div>

<!-- ================= MODAL FORM MANAJEMEN UKM (TAMBAH / EDIT) ================= -->
<div id="ukm-form-modal" onclick="if(event.target === this) closeModal('ukm-form-modal')"
     class="fixed inset-0 z-50 hidden items-center justify-center modal-backdrop p-4 overflow-y-auto">
    <div class="bg-white rounded-xl w-full max-w-xl shadow-xl border border-slate-200 overflow-hidden my-auto fade-in">
        <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-[#1e3a8a] block">
                    MANAJEMEN DIREKTORI UKM
                </span>
                <h3 id="ukm-modal-title" class="text-base font-bold text-slate-900 mt-0.5">
                    Tambah UKM Baru
                </h3>
            </div>
            <button type="button" onclick="closeModal('ukm-form-modal')"
                    class="w-8 h-8 rounded-lg hover:bg-slate-100 text-slate-400 hover:text-slate-700 flex items-center justify-center transition">
                <i class="fas fa-times text-sm"></i>
            </button>
        </div>

        <form id="ukm-form" method="POST" action="{{ route('admin.ukms.store') }}" enctype="multipart/form-data"
              class="p-5 space-y-4 max-h-[82vh] overflow-y-auto">
            @csrf
            <input type="hidden" name="_method" id="ukm-form-method" value="POST">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label for="ukm-name" class="block text-xs font-semibold text-slate-700 mb-1">
                        Nama UKM <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="ukm-name" name="nama" required placeholder="Contoh: Paduan Suara Mahasiswa (PSM)"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-800 focus:outline-none focus:border-[#2563eb]">
                </div>

                <div>
                    <label for="ukm-gender" class="block text-xs font-semibold text-slate-700 mb-1">
                        Kategori Kampus <span class="text-red-500">*</span>
                    </label>
                    <select id="ukm-gender" name="kategori" required
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-800 bg-white focus:outline-none focus:border-[#2563eb]">
                        <option value="Putri">Putri</option>
                        <option value="Putra">Putra</option>
                    </select>
                </div>
            </div>

            <div>
                <label for="ukm-olah" class="block text-xs font-semibold text-slate-700 mb-1">
                    Pilar Olah UNIDA Gontor <span class="text-red-500">*</span>
                </label>
                <select id="ukm-olah" name="olah" required onchange="onUkmOlahChange(this.value)"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-800 bg-white focus:outline-none focus:border-[#2563eb]">
                    <option value="Olahpikir">Olahpikir (Intelektual, Riset, Debat, &amp; Kewirausahaan)</option>
                    <option value="Olahdzikir">Olahdzikir (Spiritual, Dakwah, Tilawah, &amp; Tsaqafah)</option>
                    <option value="Olahrasa">Olahrasa (Seni, Estetika, Musik, Sastra, &amp; Kreativitas)</option>
                    <option value="Olahraga">Olahraga (Kebugaran Jasmani, Ketangkasan, &amp; Bela Diri)</option>
                </select>
            </div>

            <!-- Preview & Upload Foto Lokal -->
            <div class="grid grid-cols-1 sm:grid-cols-12 gap-3.5 items-center bg-slate-50 p-3.5 rounded-lg border border-slate-200">
                <div class="sm:col-span-5">
                    <div class="text-[11px] font-semibold text-slate-500 mb-1">Preview Kartu (4:3)</div>
                    <div id="ukm-image-preview-box" class="w-full aspect-[4/3] rounded-lg overflow-hidden border border-slate-200 bg-white"></div>
                </div>

                <div class="sm:col-span-7 space-y-2">
                    <label class="block text-xs font-semibold text-slate-700">
                        Unggah Foto UKM (Opsional, Maks. 2MB)
                    </label>
                    <div class="flex items-center gap-2">
                        <label for="ukm-file-input"
                               class="flex-1 flex items-center justify-center gap-1.5 px-3 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs font-medium cursor-pointer transition">
                            <i class="fas fa-upload text-[11px] text-slate-400"></i>
                            <span id="ukm-file-label">Pilih Gambar...</span>
                        </label>
                        <input type="file" id="ukm-file-input" name="gambar_file" accept="image/*" onchange="handleUkmFilePreview(event)" class="hidden">
                    </div>
                    <p class="text-[11px] text-slate-400 leading-snug">
                        Jika foto tidak diunggah, sistem menampilkan ilustrasi SVG otomatis sesuai Pilar Olah.
                    </p>
                </div>
            </div>

            <div>
                <label for="ukm-desc" class="block text-xs font-semibold text-slate-700 mb-1">
                    Deskripsi Kegiatan UKM <span class="text-red-500">*</span>
                </label>
                <textarea id="ukm-desc" name="deskripsi" rows="3" required
                          placeholder="Jelaskan ruang lingkup pembinaan dan fokus kegiatan UKM..."
                          class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-800 focus:outline-none focus:border-[#2563eb]"></textarea>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">
                    Pemetaan Kompetensi Terkait (H01 – H15)
                </label>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-1.5 max-h-36 overflow-y-auto p-2.5 rounded-lg border border-slate-200 bg-slate-50/60">
                    @foreach ($competencies as $comp)
                        <label class="flex items-center gap-2 text-xs text-slate-700 cursor-pointer py-0.5">
                            <input type="checkbox" name="competencies[]" value="{{ $comp->id }}"
                                   class="ukm-comp-checkbox rounded text-[#1e3a8a] focus:ring-[#2563eb]">
                            <span class="truncate">{{ $comp->code }} · {{ $comp->name }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
                <button type="button" onclick="closeModal('ukm-form-modal')"
                        class="px-4 py-2 rounded-lg text-xs font-semibold text-slate-600 border border-slate-200 hover:bg-slate-50 transition">
                    Batal
                </button>
                <button type="submit"
                        class="px-4 py-2 rounded-lg text-xs font-semibold text-white bg-[#1e3a8a] hover:bg-blue-800 transition">
                    Simpan UKM
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ================= MODAL KONFIRMASI HAPUS UKM ================= -->
<div id="delete-ukm-modal" onclick="if(event.target === this) closeModal('delete-ukm-modal')"
     class="fixed inset-0 z-50 hidden items-center justify-center modal-backdrop p-4">
    <div class="bg-white rounded-xl w-full max-w-sm shadow-xl border border-slate-200 p-5 text-center fade-in">
        <div class="w-11 h-11 rounded-full bg-red-50 text-red-600 flex items-center justify-center mx-auto mb-3 text-base">
            <i class="fas fa-trash-can"></i>
        </div>
        <h3 class="text-base font-bold text-slate-900 mb-1">Konfirmasi Hapus</h3>
        <p id="delete-ukm-message" class="text-xs text-slate-500 mb-5 leading-relaxed">
            Apakah Anda yakin ingin menghapus UKM ini?
        </p>
        <form id="delete-ukm-form" method="POST" action="" class="flex items-center justify-center gap-2">
            @csrf
            @method('DELETE')
            <button type="button" onclick="closeModal('delete-ukm-modal')"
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
    const STORE_UKM_URL  = @json(route('admin.ukms.store'));
    const UPDATE_UKM_BASE = @json(url('/admin/ukm'));

    const DEFAULT_THEME_BY_OLAH = {
        Olahpikir: 'olahpikir-debat',
        Olahdzikir: 'olahdzikir-tilawah',
        Olahrasa: 'olahrasa-seni',
        Olahraga: 'olahraga-panahan'
    };

    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('.ukm-svg-slot').forEach(el => {
            el.innerHTML = getUkmSvgIllustration(el.dataset.theme);
        });
    });

    function onUkmOlahChange(olahVal) {
        const fileInput = document.getElementById('ukm-file-input');
        if (!fileInput.files || !fileInput.files.length) {
            const theme = DEFAULT_THEME_BY_OLAH[olahVal] || 'olahpikir-debat';
            document.getElementById('ukm-image-preview-box').innerHTML = getUkmSvgIllustration(theme);
        }
    }

    function handleUkmFilePreview(event) {
        const file = event.target.files && event.target.files[0];
        if (!file) return;
        document.getElementById('ukm-file-label').textContent = file.name.length > 22
            ? file.name.substring(0, 20) + '...'
            : file.name;
        const reader = new FileReader();
        reader.onload = e => {
            document.getElementById('ukm-image-preview-box').innerHTML =
                `<img src="${e.target.result}" alt="Preview" class="w-full h-full object-cover">`;
        };
        reader.readAsDataURL(file);
    }

    function openAddUkmModal(defaultCategory = 'Putri') {
        const form = document.getElementById('ukm-form');
        form.action = STORE_UKM_URL;
        document.getElementById('ukm-form-method').value = 'POST';
        document.getElementById('ukm-modal-title').textContent = `Tambah UKM ${defaultCategory} Baru`;
        document.getElementById('ukm-name').value = '';
        document.getElementById('ukm-gender').value = defaultCategory;
        document.getElementById('ukm-olah').value = 'Olahpikir';
        document.getElementById('ukm-desc').value = '';
        document.getElementById('ukm-file-input').value = '';
        document.getElementById('ukm-file-label').textContent = 'Pilih Gambar...';
        document.getElementById('ukm-image-preview-box').innerHTML = getUkmSvgIllustration('olahpikir-debat');

        document.querySelectorAll('.ukm-comp-checkbox').forEach(cb => cb.checked = false);
        openModal('ukm-form-modal');
    }

    function openEditUkmModal(btn) {
        const form = document.getElementById('ukm-form');
        form.action = `${UPDATE_UKM_BASE}/${btn.dataset.id}`;
        document.getElementById('ukm-form-method').value = 'PUT';
        document.getElementById('ukm-modal-title').textContent = 'Edit Data UKM';
        document.getElementById('ukm-name').value = btn.dataset.nama || '';
        document.getElementById('ukm-gender').value = btn.dataset.kategori || 'Putri';
        document.getElementById('ukm-olah').value = btn.dataset.olah || 'Olahpikir';
        document.getElementById('ukm-desc').value = btn.dataset.deskripsi || '';
        document.getElementById('ukm-file-input').value = '';
        document.getElementById('ukm-file-label').textContent = btn.dataset.img ? 'Ganti Foto...' : 'Pilih Gambar...';

        const previewBox = document.getElementById('ukm-image-preview-box');
        previewBox.innerHTML = btn.dataset.img
            ? `<img src="${btn.dataset.img}" alt="Preview" class="w-full h-full object-cover">`
            : getUkmSvgIllustration(btn.dataset.theme || 'olahpikir-debat');

        const selectedIds = JSON.parse(btn.dataset.comps || '[]').map(String);
        document.querySelectorAll('.ukm-comp-checkbox').forEach(cb => {
            cb.checked = selectedIds.includes(String(cb.value));
        });

        openModal('ukm-form-modal');
    }

    function openDeleteUkmModal(btn) {
        document.getElementById('delete-ukm-form').action = `${UPDATE_UKM_BASE}/${btn.dataset.id}`;
        document.getElementById('delete-ukm-message').innerHTML =
            `Hapus UKM <strong>${btn.dataset.nama}</strong> (${btn.dataset.meta}) dari direktori?`;
        openModal('delete-ukm-modal');
    }
</script>
@endpush