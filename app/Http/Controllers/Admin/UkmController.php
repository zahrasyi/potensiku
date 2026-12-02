<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Competency;
use App\Models\Ukm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class UkmController extends Controller
{
    public function index(Request $request)
    {
        $kategori = $request->query('kategori', 'Putri');
        $search = $request->query('search', '');

        $counts = [
            'Putri' => Ukm::where('kategori', 'Putri')->count(),
            'Putra' => Ukm::where('kategori', 'Putra')->count(),
            'Semua' => Ukm::count(),
        ];

        $query = Ukm::with('competencies');
        if ($kategori !== 'Semua') {
            $query->where('kategori', $kategori);
        }
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        $ukmsByOlah = $query->orderBy('nama')->get()->groupBy('olah');
        $competencies = Competency::orderBy('code')->get();

        return view('admin.ukms.index', compact('kategori', 'search', 'counts', 'ukmsByOlah', 'competencies'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:120',
            'kategori' => 'required|in:Putri,Putra',
            'olah' => 'required|in:Olahpikir,Olahdzikir,Olahrasa,Olahraga',
            'deskripsi' => 'required|string',
            'gambar_file' => 'nullable|image|max:2048',
            'competencies' => 'nullable|array',
            'competencies.*' => 'exists:competencies,id',
        ]);

        $gambarPath = null;
        if ($request->hasFile('gambar_file')) {
            $gambarPath = $request->file('gambar_file')->store('ukms', 'public');
        }

        $ukm = Ukm::create([
            'nama' => $data['nama'],
            'slug' => Str::slug($data['nama'] . '-' . $data['kategori'] . '-' . time()),
            'kategori' => $data['kategori'],
            'olah' => $data['olah'],
            'gambar' => $gambarPath,
            'deskripsi' => $data['deskripsi'],
        ]);

        if (!empty($data['competencies'])) {
            $sync = collect($data['competencies'])->mapWithKeys(fn ($id) => [$id => ['bobot_pakar' => 0.85]])->toArray();
            $ukm->competencies()->sync($sync);
        }

        return back()->with('success', "UKM \"{$ukm->nama}\" berhasil ditambahkan.");
    }

    public function update(Request $request, Ukm $ukm)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:120',
            'kategori' => 'required|in:Putri,Putra',
            'olah' => 'required|in:Olahpikir,Olahdzikir,Olahrasa,Olahraga',
            'deskripsi' => 'required|string',
            'gambar_file' => 'nullable|image|max:2048',
            'competencies' => 'nullable|array',
            'competencies.*' => 'exists:competencies,id',
        ]);

        if ($request->hasFile('gambar_file')) {
            if ($ukm->gambar && !str_starts_with($ukm->gambar, 'theme:')) {
                Storage::disk('public')->delete($ukm->gambar);
            }
            $ukm->gambar = $request->file('gambar_file')->store('ukms', 'public');
        }

        $ukm->update([
            'nama' => $data['nama'],
            'kategori' => $data['kategori'],
            'olah' => $data['olah'],
            'deskripsi' => $data['deskripsi'],
        ]);

        $sync = collect($data['competencies'] ?? [])->mapWithKeys(fn ($id) => [$id => ['bobot_pakar' => 0.85]])->toArray();
        $ukm->competencies()->sync($sync);

        return back()->with('success', "Data UKM \"{$ukm->nama}\" berhasil diperbarui.");
    }

    public function destroy(Ukm $ukm)
    {
        if ($ukm->gambar && !str_starts_with($ukm->gambar, 'theme:')) {
            Storage::disk('public')->delete($ukm->gambar);
        }
        $ukm->delete();
        return back()->with('success', 'UKM berhasil dihapus dari direktori.');
    }
}