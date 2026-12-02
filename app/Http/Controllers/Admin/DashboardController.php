<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Assessment;
use App\Models\AssessmentCompetencyScore;
use App\Models\AssessmentUkmRecommendation;
use App\Models\Competency;
use App\Models\Ukm;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $totalUkmAll = Ukm::count();
        $totalUkmPutri = Ukm::where('kategori', 'Putri')->count();
        $totalUkmPutra = Ukm::where('kategori', 'Putra')->count();
        $totalUsers = User::where('role', 'mahasiswa')->count();

        // UKM Terbanyak Muncul (Peringkat 1)
        $topUkmRow = AssessmentUkmRecommendation::select('ukm_id', DB::raw('COUNT(*) as total'))
            ->where('peringkat', 1)
            ->groupBy('ukm_id')
            ->orderByDesc('total')
            ->with('ukm')
            ->first();

        // Minat Terbanyak Muncul
        $topMinatRow = Assessment::select('minat_dominan_id', DB::raw('COUNT(*) as total'))
            ->whereNotNull('minat_dominan_id')
            ->groupBy('minat_dominan_id')
            ->orderByDesc('total')
            ->with('minatDominan')
            ->first();

        // Bakat Terbanyak Muncul
        $topBakatRow = Assessment::select('bakat_dominan_id', DB::raw('COUNT(*) as total'))
            ->whereNotNull('bakat_dominan_id')
            ->groupBy('bakat_dominan_id')
            ->orderByDesc('total')
            ->with('bakatDominan')
            ->first();

        // Data Top 5 UKM (Semua, Putri, Putra) untuk Doughnut Chart
        $topUkmByFilter = [];
        foreach (['Semua', 'Putri', 'Putra'] as $filter) {
            $query = AssessmentUkmRecommendation::select('ukm_id', DB::raw('COUNT(*) as total'))
                ->join('ukms', 'ukms.id', '=', 'assessment_ukm_recommendations.ukm_id')
                ->groupBy('ukm_id', 'ukms.nama')
                ->orderByDesc('total')
                ->limit(5);

            if ($filter !== 'Semua') {
                $query->where('ukms.kategori', $filter);
            }

            $topUkmByFilter[$filter] = $query->with('ukm')->get()->map(fn ($r) => [
                'name' => $r->ukm->nama ?? '-',
                'count' => (int) $r->total,
            ])->values()->toArray();
        }

        // Data Sebaran 4 Pilar Olah untuk Pie Chart
        $olahCounts = [
            'Olahpikir' => Ukm::where('olah', 'Olahpikir')->count(),
            'Olahdzikir' => Ukm::where('olah', 'Olahdzikir')->count(),
            'Olahrasa' => Ukm::where('olah', 'Olahrasa')->count(),
            'Olahraga' => Ukm::where('olah', 'Olahraga')->count(),
        ];

        // Data 15 Kompetensi (H01 - H15) untuk Radar Chart
        $competencies = Competency::orderBy('code')->get();
        $scoreStats = AssessmentCompetencyScore::select(
            'competency_id',
            DB::raw('AVG(persentase) as avg_pct'),
            DB::raw('SUM(CASE WHEN peringkat <= 3 THEN 1 ELSE 0 END) as dominant_count')
        )
            ->groupBy('competency_id')
            ->get()
            ->keyBy('competency_id');

        $competencyStats = $competencies->map(function ($comp) use ($scoreStats) {
            $stat = $scoreStats->get($comp->id);
            return [
                'code' => $comp->code,
                'name' => $comp->name,
                'pct' => $stat ? round((float) $stat->avg_pct, 1) : 0,
                'count' => $stat ? (int) $stat->dominant_count : 0,
            ];
        })->values()->toArray();

        // Tabel Aktivitas Pengisian Terbaru
        $assessments = Assessment::with([
            'user',
            'minatDominan',
            'bakatDominan',
            'ukmRecommendations.ukm',
        ])->latest()->get();

        return view('admin.dashboard', compact(
            'totalUkmAll',
            'totalUkmPutri',
            'totalUkmPutra',
            'totalUsers',
            'topUkmRow',
            'topMinatRow',
            'topBakatRow',
            'topUkmByFilter',
            'olahCounts',
            'competencyStats',
            'assessments'
        ));
    }
}