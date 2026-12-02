<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Competency;
use App\Models\Question;
use App\Models\QuestionDomain;
use Illuminate\Http\Request;

class QuestionController extends Controller
{
    public function index(Request $request, string $jenis)
    {
        abort_unless(in_array($jenis, ['minat', 'bakat']), 404);

        $tahap = $request->query('tahap', 'penelusuran');
        $stageCounts = [
            'penelusuran' => Question::whereHas('domain', fn ($q) => $q->where('jenis', $jenis)->where('tahap', 'penelusuran'))->count(),
            'refleksi' => Question::whereHas('domain', fn ($q) => $q->where('jenis', $jenis)->where('tahap', 'refleksi'))->count(),
            'pengembangan' => Question::whereHas('domain', fn ($q) => $q->where('jenis', $jenis)->where('tahap', 'pengembangan'))->count(),
            'portofolio' => Question::whereHas('domain', fn ($q) => $q->where('jenis', $jenis)->where('tahap', 'portofolio'))->count(),
        ];

        $domains = QuestionDomain::where('jenis', $jenis)
            ->where('tahap', $tahap)
            ->orderBy('urutan')
            ->get();

        $questionsQuery = Question::with(['domain', 'competency'])
            ->whereHas('domain', fn ($q) => $q->where('jenis', $jenis)->where('tahap', $tahap));

        if ($request->filled('domain_id')) {
            $questionsQuery->where('question_domain_id', $request->domain_id);
        }
        if ($jenis === 'bakat' && $request->filled('competency_id')) {
            $questionsQuery->where('competency_id', $request->competency_id);
        }
        if ($request->filled('search')) {
            $questionsQuery->where('pertanyaan', 'like', '%' . $request->search . '%');
        }

        $questions = $questionsQuery->orderBy('question_domain_id')->orderBy('nomor_urut')->paginate(20)->withQueryString();
        $competencies = Competency::orderBy('code')->get();

        return view('admin.questions.index', compact(
            'jenis',
            'tahap',
            'stageCounts',
            'domains',
            'questions',
            'competencies'
        ));
    }

    public function store(Request $request, string $jenis)
    {
        $data = $request->validate([
            'tahap' => 'required|in:penelusuran,refleksi,pengembangan,portofolio',
            'nama_domain' => 'required|string|max:180',
            'pertanyaan' => 'required|string',
            'competency_id' => $jenis === 'bakat' ? 'required|exists:competencies,id' : 'nullable',
            'bobot_pakar' => 'required|numeric|min:0.1|max:1.0',
        ]);

        $domain = QuestionDomain::firstOrCreate(
            ['jenis' => $jenis, 'tahap' => $data['tahap'], 'nama_domain' => $data['nama_domain']],
            ['urutan' => QuestionDomain::where('jenis', $jenis)->where('tahap', $data['tahap'])->count() + 1]
        );

        $nextNumber = Question::where('question_domain_id', $domain->id)->max('nomor_urut') + 1;

        Question::create([
            'question_domain_id' => $domain->id,
            'competency_id' => $jenis === 'bakat' ? $data['competency_id'] : null,
            'nomor_urut' => $nextNumber,
            'pertanyaan' => $data['pertanyaan'],
            'bobot_pakar' => $data['bobot_pakar'],
        ]);

        return back()->with('success', 'Butir pertanyaan baru berhasil ditambahkan ke database.');
    }

    public function update(Request $request, Question $question)
    {
        $jenis = $question->domain->jenis;
        $data = $request->validate([
            'nama_domain' => 'required|string|max:180',
            'pertanyaan' => 'required|string',
            'competency_id' => $jenis === 'bakat' ? 'required|exists:competencies,id' : 'nullable',
            'bobot_pakar' => 'required|numeric|min:0.1|max:1.0',
        ]);

        $domain = QuestionDomain::firstOrCreate(
            ['jenis' => $jenis, 'tahap' => $question->domain->tahap, 'nama_domain' => $data['nama_domain']],
            ['urutan' => QuestionDomain::where('jenis', $jenis)->where('tahap', $question->domain->tahap)->count() + 1]
        );

        $question->update([
            'question_domain_id' => $domain->id,
            'competency_id' => $jenis === 'bakat' ? $data['competency_id'] : null,
            'pertanyaan' => $data['pertanyaan'],
            'bobot_pakar' => $data['bobot_pakar'],
        ]);

        return back()->with('success', 'Perubahan pertanyaan berhasil disimpan.');
    }

    public function destroy(Question $question)
    {
        $question->delete();
        return back()->with('success', 'Butir pertanyaan berhasil dihapus.');
    }
}