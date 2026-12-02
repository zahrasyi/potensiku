<?php

namespace Database\Seeders;

use App\Models\Assessment;
use App\Models\AssessmentCompetencyScore;
use App\Models\AssessmentUkmRecommendation;
use App\Models\Competency;
use App\Models\Question;
use App\Models\QuestionDomain;
use App\Models\Ukm;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class PotensikuSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin Utama
        User::updateOrCreate(
            ['email' => 'admin@potensiku.test'],
            [
                'name' => 'Admin Sistem Pakar',
                'nim' => 'ADM-001',
                'prodi' => 'Manajemen Kemahasiswaan',
                'kampus' => 'UNIDA Gontor',
                'jenis_kelamin' => 'Putri',
                'role' => 'admin',
                'password' => Hash::make('password'),
            ]
        );

        // 2. Master 15 Kompetensi UNIDA Gontor (H01 - H15)
        $competencyList = [
            ['H01', 'Kepemimpinan', 'Sosial'],
            ['H02', 'Akademik & Intelektual', 'Psikologis'],
            ['H03', 'Seni & Estetika', 'Psikologis'],
            ['H04', 'Bahasa & Komunikasi', 'Sosial'],
            ['H05', 'Organisasi & Manajerial', 'Sosial'],
            ['H06', 'Sosial & Pelayanan', 'Sosial'],
            ['H07', 'Olahraga & Kesehatan Jasmani', 'Biologis'],
            ['H08', 'Teknologi & Digital', 'Psikologis'],
            ['H09', 'Negosiasi & Diplomasi', 'Sosial'],
            ['H10', 'Spiritual & Dakwah', 'Spiritual'],
            ['H11', 'Inovasi & Teknokratik', 'Psikologis'],
            ['H12', 'Penelitian & Keilmuan', 'Psikologis'],
            ['H13', 'Kepedulian Sosial & Kemanusiaan', 'Sosial'],
            ['H14', 'Bisnis & Kewirausahaan', 'Sosial'],
            ['H15', 'Mandiri & Ketahanan Diri', 'Psikologis'],
        ];

        $compMap = [];
        foreach ($competencyList as [$code, $name, $dimensi]) {
            $comp = Competency::updateOrCreate(
                ['code' => $code],
                ['name' => $name, 'dimensi_biopsikososial' => $dimensi]
            );
            $compMap[$code] = $comp->id;
        }

        // 3. Master 25 UKM Putri per 4 Pilar Olah
        $ukmList = [
            // OLAHPIKIR (5)
            ['Debat', 'Putri', 'Olahpikir', 'olahpikir-debat', ['H02', 'H04', 'H09'], 'Wadah pengembangan nalar kritis, penyusunan argumentasi logis, dan retorika bahasa Arab maupun Inggris.'],
            ['Jurnalistik', 'Putri', 'Olahpikir', 'olahpikir-riset', ['H02', 'H04', 'H12'], 'Unit kepenulisan berita kampus, liputan kegiatan, penyuntingan redaksi, dan literasi media Islami.'],
            ['Racana', 'Putri', 'Olahpikir', 'olahpikir-racana', ['H01', 'H05', 'H15'], 'Gerakan kepramukaan perguruan tinggi yang melatih kepemimpinan, manajemen organisasi, dan kemandirian.'],
            ['MC (Master of Ceremony)', 'Putri', 'Olahpikir', 'olahpikir-debat', ['H04', 'H05', 'H09'], 'Pelatihan keprotokolan acara resmi kampus, olah vokal pembawa acara, serta komunikasi publik tiga bahasa.'],
            ['Sastra dan Kepenulisan (Cerpen, Puisi, Komik)', 'Putri', 'Olahpikir', 'olahpikir-riset', ['H03', 'H04', 'H11'], 'Komunitas literasi kreatif yang mewadahi penulisan cerpen, puisi reflektif, serta komik edukatif Islami.'],
            // OLAHDZIKIR (3)
            ['JMQ', 'Putri', 'Olahdzikir', 'olahdzikir-tilawah', ['H10', 'H03'], 'Jam\'iyyatul Mudarrisatil Qur\'an / Qira\'ah yang membina seni tilawah Al-Qur\'an (nagham) dan tajwid.'],
            ['JHQ', 'Putri', 'Olahdzikir', 'olahdzikir-tilawah', ['H10', 'H15'], 'Jam\'iyyatul Huffazhil Qur\'an sebagai wadah halaqah setoran, murajaah, dan penguatan hafalan Al-Qur\'an.'],
            ['Hadrah', 'Putri', 'Olahdzikir', 'olahdzikir-hadrah', ['H10', 'H03', 'H06'], 'Seni musik Islami rebana dan lantunan sholawat untuk menumbuhkan kecintaan kepada Rasulullah SAW.'],
            // OLAHRASA (11)
            ['Band', 'Putri', 'Olahrasa', 'olahrasa-seni', ['H03', 'H05'], 'Wadah ekspresi musikalitas, aransemen lagu positif, dan harmoni ansambel musik mahasiswi.'],
            ['Tata Rias', 'Putri', 'Olahrasa', 'olahrasa-kriya', ['H03', 'H14'], 'Pelatihan seni tata rias wajah dan penampilan panggung yang anggun sesuai etika busana muslimah.'],
            ['Tata Busana', 'Putri', 'Olahrasa', 'olahrasa-kriya', ['H03', 'H11', 'H14'], 'Keterampilan merancang pola, menjahit, dan mendesain busana muslimah kreatif yang rapi dan estetis.'],
            ['Tata Boga', 'Putri', 'Olahrasa', 'olahrasa-kriya', ['H03', 'H14', 'H15'], 'Pengembangan kreasi kuliner sehat, seni penyajian hidangan, dan jiwa kewirausahaan boga mahasiswi.'],
            ['Khot', 'Putri', 'Olahrasa', 'olahrasa-visual', ['H03', 'H10'], 'Seni kaligrafi Arab (khat Naskhi, Tsuluts, Diwani) yang memadukan ketekunan dan keindahan huruf.'],
            ['Drawing', 'Putri', 'Olahrasa', 'olahrasa-visual', ['H03', 'H11'], 'Komunitas seni lukis, sketsa manual, dan ilustrasi warna untuk mengasah kepekaan visual kreatif.'],
            ['Hasta Karya', 'Putri', 'Olahrasa', 'olahrasa-kriya', ['H03', 'H11', 'H14'], 'Pembuatan kerajinan tangan (handicraft), dekorasi acara kampus, dan produk kriya bernilai estetika.'],
            ['Tari', 'Putri', 'Olahrasa', 'olahrasa-seni', ['H03', 'H07'], 'Pelestarian seni tari kreasi Nusantara dan tari Islami yang santun sebagai sarana ekspresi budaya.'],
            ['Design Grafis', 'Putri', 'Olahrasa', 'olahrasa-visual', ['H03', 'H08', 'H11'], 'Pengembangan desain komunikasi visual digital, poster dakwah, layout publikasi, dan identitas visual.'],
            ['Fotografi', 'Putri', 'Olahrasa', 'olahrasa-jurnalistik', ['H03', 'H08'], 'Teknik pengambilan gambar, pencahayaan, komposisi visual, dan dokumentasi momentum penting kampus.'],
            ['Videografi', 'Putri', 'Olahrasa', 'olahrasa-jurnalistik', ['H03', 'H08', 'H11'], 'Produksi video dokumenter, sinematografi kreatif, dan penyuntingan audio-visual edukasi kampus.'],
            // OLAHRAGA (6)
            ['Aerobic', 'Putri', 'Olahraga', 'olahraga-lapangan', ['H07', 'H15'], 'Latihan kebugaran jasmani ritmis untuk menjaga stamina, kelenturan tubuh, dan kesehatan mahasiswi.'],
            ['Volly', 'Putri', 'Olahraga', 'olahraga-lapangan', ['H07', 'H05'], 'Olahraga bola voli beregu yang melatih kekompakan tim, kelincahan, dan sportivitas bertanding.'],
            ['Badminton', 'Putri', 'Olahraga', 'olahraga-raket', ['H07', 'H15'], 'Pembinaan teknik bulu tangkis tunggal maupun ganda untuk melatih refleks cepat dan daya tahan fisik.'],
            ['Basket', 'Putri', 'Olahraga', 'olahraga-lapangan', ['H07', 'H01', 'H05'], 'Permainan bola basket yang mengasah koordinasi gerak, strategi tim, dan ketahanan kardiovaskular.'],
            ['Archery', 'Putri', 'Olahraga', 'olahraga-panahan', ['H07', 'H15'], 'Olahraga sunnah panahan yang melatih ketenangan emosi, konsentrasi tinggi, dan akurasi bidikan.'],
            ['Tennis Meja', 'Putri', 'Olahraga', 'olahraga-raket', ['H07', 'H15'], 'Latihan ketangkasan tenis meja untuk melatih fokus mata-tangan, kelincahan gerak, dan konsentrasi.'],
        ];

        $ukmMap = [];
        foreach ($ukmList as [$nama, $kat, $olah, $svgTheme, $codes, $desc]) {
            $ukm = Ukm::updateOrCreate(
                ['slug' => Str::slug($nama . '-' . $kat)],
                [
                    'nama' => $nama,
                    'kategori' => $kat,
                    'olah' => $olah,
                    'gambar' => 'theme:' . $svgTheme,
                    'deskripsi' => $desc,
                    'is_active' => true,
                ]
            );
            $syncData = [];
            foreach ($codes as $c) {
                if (isset($compMap[$c])) {
                    $syncData[$compMap[$c]] = ['bobot_pakar' => 0.85];
                }
            }
            $ukm->competencies()->sync($syncData);
            $ukmMap[$nama] = $ukm->id;
        }

        // 4. Master Kuesioner MINAT (190 Butir: Penelusuran 60, Pengembangan 60, Refleksi 10, Portofolio 60)
        $minatData = $this->getMinatInstruments();
        $domainMap = [];
        foreach ($minatData as $tahap => $groups) {
            foreach ($groups as $idx => $g) {
                $domain = QuestionDomain::updateOrCreate(
                    ['jenis' => 'minat', 'tahap' => $tahap, 'nama_domain' => $g['domain']],
                    ['urutan' => $idx + 1]
                );
                $domainMap[$g['domain']] = $domain->id;

                foreach ($g['items'] as $qIdx => $text) {
                    Question::updateOrCreate(
                        ['question_domain_id' => $domain->id, 'nomor_urut' => $qIdx + 1],
                        [
                            'competency_id' => null,
                            'pertanyaan' => $text,
                            'bobot_pakar' => $g['weight'],
                            'is_active' => true,
                        ]
                    );
                }
            }
        }

        // 5. Master Kuesioner BAKAT (190 Butir terhubung H01 - H15)
        $bakatData = $this->getBakatInstruments();
        foreach ($bakatData as $tahap => $groups) {
            foreach ($groups as $idx => $g) {
                $domain = QuestionDomain::updateOrCreate(
                    ['jenis' => 'bakat', 'tahap' => $tahap, 'nama_domain' => $g['domain']],
                    ['urutan' => $idx + 1]
                );

                foreach ($g['items'] as $qIdx => $item) {
                    $text = is_array($item) ? $item[0] : $item;
                    $compCode = is_array($item) ? $item[1] : $g['competency'];

                    Question::updateOrCreate(
                        ['question_domain_id' => $domain->id, 'nomor_urut' => $qIdx + 1],
                        [
                            'competency_id' => $compMap[$compCode] ?? null,
                            'pertanyaan' => $text,
                            'bobot_pakar' => $g['weight'],
                            'is_active' => true,
                        ]
                    );
                }
            }
        }

        // 6. Data Sampel Mahasiswi & Hasil Pemetaan (Agar Grafik Dashboard Langsung Terisi)
        $sampleStudents = [
            [
                'name' => 'Zahra Aulia Rahma',
                'nim' => '422023118012',
                'email' => 'zahra.aulia@student.unida.gontor.ac.id',
                'prodi' => 'Teknik Informatika',
                'kampus' => 'Kampus Mantingan 1',
                'status' => 'selesai_lengkap',
                'minat' => '1. Kreativitas (Creativity)',
                'bakat' => 'H04',
                'refleksi' => 'Hasil pemetaan membantu saya menyeimbangkan minat kepenulisan kreatif dengan kemampuan komunikasi publik di UKM Debat dan Jurnalistik.',
                'top_ukm' => [['Debat', 0.924, 92.4], ['Jurnalistik', 0.881, 88.1], ['Design Grafis', 0.816, 81.6]],
                'scores' => ['H04' => 91.2, 'H01' => 84.5, 'H03' => 81.0, 'H02' => 79.4, 'H08' => 78.2, 'H11' => 76.0, 'H05' => 74.1, 'H10' => 72.5, 'H15' => 70.0, 'H06' => 68.4, 'H12' => 67.0, 'H09' => 65.5, 'H14' => 61.2, 'H13' => 59.8, 'H07' => 54.0],
            ],
            [
                'name' => 'Nabila Khairunnisa',
                'nim' => '422023118045',
                'email' => 'nabila.k@student.unida.gontor.ac.id',
                'prodi' => 'Ilmu Komunikasi',
                'kampus' => 'Kampus Mantingan 1',
                'status' => 'selesai_lengkap',
                'minat' => 'Domain 4: Minat Kreatif & Estetika',
                'bakat' => 'H03',
                'refleksi' => 'Saya sering membuat poster dan dokumentasi kegiatan kampus, sehingga rekomendasi UKM Design Grafis dan Fotografi sangat sesuai.',
                'top_ukm' => [['Design Grafis', 0.908, 90.8], ['Fotografi', 0.853, 85.3], ['Videografi', 0.792, 79.2]],
                'scores' => ['H03' => 92.0, 'H08' => 85.4, 'H11' => 80.1, 'H04' => 77.6, 'H01' => 72.0, 'H02' => 70.5, 'H05' => 69.8, 'H10' => 68.0, 'H15' => 66.2, 'H06' => 65.0, 'H09' => 62.4, 'H14' => 60.1, 'H12' => 58.9, 'H13' => 57.5, 'H07' => 52.3],
            ],
            [
                'name' => 'Aisyah Putri Salsabila',
                'nim' => '422023118078',
                'email' => 'aisyah.putri@student.unida.gontor.ac.id',
                'prodi' => 'Pendidikan Bahasa Arab',
                'kampus' => 'Kampus Mantingan 2',
                'status' => 'menunggu_refleksi',
                'minat' => '2. Pemikiran Analitis (Analytical Thinking)',
                'bakat' => 'H04',
                'refleksi' => null,
                'top_ukm' => [['Debat', 0.895, 89.5], ['MC (Master of Ceremony)', 0.840, 84.0], ['Sastra dan Kepenulisan (Cerpen, Puisi, Komik)', 0.783, 78.3]],
                'scores' => ['H04' => 89.5, 'H02' => 83.2, 'H09' => 79.0, 'H01' => 76.4, 'H03' => 74.0, 'H05' => 71.8, 'H10' => 70.2, 'H12' => 68.5, 'H15' => 66.0, 'H06' => 64.1, 'H11' => 62.0, 'H13' => 60.4, 'H08' => 58.0, 'H14' => 55.2, 'H07' => 50.8],
            ],
            [
                'name' => 'Fathimah Az-Zahra',
                'nim' => '422023118091',
                'email' => 'fathimah.az@student.unida.gontor.ac.id',
                'prodi' => 'Ilmu Al-Qur\'an & Tafsir',
                'kampus' => 'Kampus Mantingan 1',
                'status' => 'selesai_lengkap',
                'minat' => 'Domain 5: Minat Spiritual & Pengabdian',
                'bakat' => 'H10',
                'refleksi' => 'Sangat terbantu menemukan wadah murajaah hafalan dan tahsin qira\'ah bersama rekan-rekan JHQ.',
                'top_ukm' => [['JHQ', 0.946, 94.6], ['JMQ', 0.892, 89.2], ['Hadrah', 0.805, 80.5]],
                'scores' => ['H10' => 94.6, 'H03' => 82.0, 'H06' => 79.5, 'H15' => 78.0, 'H01' => 75.4, 'H04' => 74.2, 'H02' => 72.8, 'H13' => 71.0, 'H05' => 68.4, 'H09' => 65.0, 'H12' => 63.2, 'H11' => 60.0, 'H08' => 56.5, 'H14' => 53.0, 'H07' => 51.4],
            ],
            [
                'name' => 'Salma Nafisah',
                'nim' => '422023118104',
                'email' => 'salma.nafisah@student.unida.gontor.ac.id',
                'prodi' => 'Farmasi',
                'kampus' => 'Kampus Mantingan 2',
                'status' => 'selesai_lengkap',
                'minat' => '15. Kemandirian (Self Reliance)',
                'bakat' => 'H07',
                'refleksi' => 'Olahraga panahan melatih fokus dan ketenangan saya di sela praktikum laboratorium.',
                'top_ukm' => [['Archery', 0.910, 91.0], ['Badminton', 0.834, 83.4], ['Aerobic', 0.778, 77.8]],
                'scores' => ['H07' => 91.0, 'H15' => 86.2, 'H01' => 78.0, 'H05' => 75.4, 'H02' => 74.1, 'H12' => 72.0, 'H10' => 70.5, 'H06' => 68.0, 'H03' => 65.2, 'H04' => 64.0, 'H09' => 61.5, 'H11' => 60.2, 'H13' => 59.0, 'H08' => 57.4, 'H14' => 54.8],
            ],
        ];

        foreach ($sampleStudents as $idx => $st) {
            $user = User::updateOrCreate(
                ['email' => $st['email']],
                [
                    'name' => $st['name'],
                    'nim' => $st['nim'],
                    'prodi' => $st['prodi'],
                    'kampus' => $st['kampus'],
                    'jenis_kelamin' => 'Putri',
                    'role' => 'mahasiswa',
                    'password' => Hash::make('password'),
                ]
            );

            $assessment = Assessment::updateOrCreate(
                ['kode_sesi' => 'SES-2026-00' . ($idx + 1)],
                [
                    'user_id' => $user->id,
                    'status' => $st['status'],
                    'penelusuran_completed_at' => now()->subHours($idx * 5 + 3),
                    'refleksi_completed_at' => $st['status'] === 'selesai_lengkap' ? now()->subHours($idx * 5 + 2) : null,
                    'pengembangan_completed_at' => now()->subHours($idx * 5 + 1),
                    'portofolio_completed_at' => now()->subHours($idx * 5),
                    'minat_dominan_id' => $domainMap[$st['minat']] ?? null,
                    'bakat_dominan_id' => $compMap[$st['bakat']] ?? null,
                    'skor_cf_tertinggi' => $st['top_ukm'][0][1],
                    'catatan_refleksi' => $st['refleksi'],
                ]
            );

            foreach ($st['top_ukm'] as $rank => [$ukmName, $cf, $pct]) {
                if (isset($ukmMap[$ukmName])) {
                    AssessmentUkmRecommendation::updateOrCreate(
                        ['assessment_id' => $assessment->id, 'ukm_id' => $ukmMap[$ukmName]],
                        ['skor_cf' => $cf, 'persentase_kecocokan' => $pct, 'peringkat' => $rank + 1]
                    );
                }
            }

            arsort($st['scores']);
            $rankComp = 1;
            foreach ($st['scores'] as $code => $pct) {
                if (isset($compMap[$code])) {
                    AssessmentCompetencyScore::updateOrCreate(
                        ['assessment_id' => $assessment->id, 'competency_id' => $compMap[$code]],
                        ['cf_gabungan' => round($pct / 100, 4), 'persentase' => $pct, 'peringkat' => $rankComp++]
                    );
                }
            }
        }
    }

    private function getMinatInstruments(): array
    {
        return [
            'penelusuran' => [
                ['domain' => '1. Kreativitas (Creativity)', 'weight' => 0.85, 'items' => [
                    'Saya senang menciptakan hal baru yang bermanfaat bagi orang lain.',
                    'Saya sering memiliki ide unik dalam menyelesaikan tugas.',
                    'Saya tertarik mengembangkan karya seni, desain, atau inovasi produk.',
                    'Saya suka mencari cara berbeda dari kebanyakan orang.',
                ]],
                ['domain' => '2. Pemikiran Analitis (Analytical Thinking)', 'weight' => 0.85, 'items' => [
                    'Saya mampu menguraikan masalah menjadi bagian-bagian kecil untuk dipahami.',
                    'Saya tertarik dengan kegiatan berpikir logis dan terstruktur.',
                    'Saya suka menganalisis data sebelum mengambil keputusan.',
                    'Saya gemar menyusun argumen yang logis dan berbasis bukti.',
                ]],
                ['domain' => '3. Fleksibilitas Kognitif (Cognitive Flexibility)', 'weight' => 0.80, 'items' => [
                    'Saya mudah menyesuaikan diri dengan perubahan situasi.',
                    'Saya senang mempelajari hal baru dari berbagai bidang.',
                    'Saya mampu berpindah cara berpikir sesuai kebutuhan.',
                    'Saya terbuka terhadap ide dan sudut pandang orang lain.',
                ]],
                ['domain' => '4. Pemikiran Kritis (Critical Thinking)', 'weight' => 0.85, 'items' => [
                    'Saya terbiasa mempertanyakan keabsahan informasi.',
                    'Saya mampu menilai argumentasi secara objektif.',
                    'Saya senang memeriksa berbagai sumber sebelum mengambil kesimpulan.',
                    'Saya berpikir rasional dalam menghadapi masalah sosial.',
                ]],
                ['domain' => '5. Pemecahan Masalah Kompleks (Complex Problem Solving)', 'weight' => 0.85, 'items' => [
                    'Saya senang menghadapi tantangan yang rumit.',
                    'Saya berpikir sistematis dalam mencari solusi.',
                    'Saya tidak mudah menyerah ketika menemui kendala.',
                    'Saya mencari solusi yang bermanfaat bagi semua pihak.',
                ]],
                ['domain' => '6. Disiplin & Kesadaran Moral (Discipline & Moral Consciousness)', 'weight' => 0.90, 'items' => [
                    'Saya mematuhi aturan kampus dan nilai-nilai Islam.',
                    'Saya menjaga waktu dan tanggung jawab pribadi.',
                    'Saya berusaha jujur dalam setiap amanah.',
                    'Saya merasa bersalah bila melanggar norma moral.',
                ]],
                ['domain' => '7. Keikhlasan & Pelayanan (Sincerity & Service Orientation)', 'weight' => 0.90, 'items' => [
                    'Saya melayani orang lain dengan niat ibadah.',
                    'Saya merasa bahagia bila membantu orang lain.',
                    'Saya ikhlas bekerja tanpa pamrih.',
                    'Saya percaya bahwa melayani sesama adalah bagian dari iman.',
                ]],
                ['domain' => '8. Persaudaraan Islam (Islamic Brotherhood)', 'weight' => 0.85, 'items' => [
                    'Saya menghormati sesama muslim dari latar belakang berbeda.',
                    'Saya menjalin ukhuwah dengan semangat lillah.',
                    'Saya menjaga persatuan umat Islam.',
                    'Saya menghindari konflik yang merusak ukhuwah.',
                ]],
                ['domain' => '9. Komitmen Sosial (Social Commitment)', 'weight' => 0.85, 'items' => [
                    'Saya aktif dalam kegiatan sosial kampus.',
                    'Saya peka terhadap kebutuhan masyarakat sekitar.',
                    'Saya ingin memberi manfaat luas bagi umat.',
                    'Saya berkomitmen untuk menjadi agen perubahan sosial.',
                ]],
                ['domain' => '10. Kecerdasan Emosional (Emotional Intelligence)', 'weight' => 0.80, 'items' => [
                    'Saya mampu mengendalikan emosi dalam situasi sulit.',
                    'Saya memahami perasaan orang lain dengan empati.',
                    'Saya sabar menghadapi perbedaan.',
                    'Saya tidak mudah tersinggung.',
                ]],
                ['domain' => '11. Koordinasi dengan Orang Lain (Coordinating with Others)', 'weight' => 0.80, 'items' => [
                    'Saya senang bekerja sama dalam tim.',
                    'Saya bisa menyesuaikan peran sesuai kebutuhan kelompok.',
                    'Saya mendengarkan pendapat orang lain dalam diskusi.',
                    'Saya membantu anggota tim agar tugas berjalan lancar.',
                ]],
                ['domain' => '12. Negosiasi (Negotiation)', 'weight' => 0.80, 'items' => [
                    'Saya mampu mencapai kesepakatan tanpa merugikan pihak lain.',
                    'Saya sabar saat berunding dengan orang yang berbeda pendapat.',
                    'Saya mencari solusi win-win dalam setiap perdebatan.',
                    'Saya menghargai pendapat semua pihak saat bernegosiasi.',
                ]],
                ['domain' => '13. Penilaian & Pengambilan Keputusan (Judgment & Decision Making)', 'weight' => 0.85, 'items' => [
                    'Saya mempertimbangkan risiko sebelum bertindak.',
                    'Saya meminta masukan sebelum membuat keputusan penting.',
                    'Saya berpikir matang sebelum memilih tindakan.',
                    'Saya memutuskan sesuatu berdasarkan nilai Islam.',
                ]],
                ['domain' => '14. Kepemimpinan & Pengaruh Sosial (Leadership & Social Influence)', 'weight' => 0.85, 'items' => [
                    'Saya suka menjadi teladan dalam kelompok.',
                    'Saya mampu menggerakkan orang lain untuk kebaikan.',
                    'Saya senang memotivasi rekan agar semangat.',
                    'Saya bertanggung jawab terhadap tim yang saya pimpin.',
                ]],
                ['domain' => '15. Kemandirian (Self Reliance)', 'weight' => 0.85, 'items' => [
                    'Saya mampu menyelesaikan tugas tanpa bergantung pada orang lain.',
                    'Saya percaya diri menghadapi tantangan baru.',
                    'Saya terbiasa membuat keputusan sendiri secara bijak.',
                    'Saya tangguh dalam menghadapi kesulitan hidup.',
                ]],
            ],
            'pengembangan' => [
                ['domain' => 'Domain 1: Minat Akademik & Intelektual', 'weight' => 0.85, 'items' => [
                    'Saya senang mempelajari hal-hal baru dalam bidang keilmuan saya.',
                    'Saya tertarik membaca buku dan jurnal ilmiah.',
                    'Saya suka berdiskusi tentang ide-ide ilmiah.',
                    'Saya memiliki rasa ingin tahu yang tinggi terhadap fenomena sosial atau alam.',
                    'Saya ingin melanjutkan studi ke jenjang yang lebih tinggi.',
                    'Saya merasa bersemangat jika mengikuti seminar atau kuliah umum.',
                    'Saya menikmati proses menulis ilmiah atau refleksi akademik.',
                    'Saya tertarik menjadi peneliti, dosen, atau akademisi.',
                    'Saya suka menganalisis peristiwa dari sisi ilmiah dan etika Islam.',
                    'Saya merasa ilmu adalah jalan untuk beribadah kepada Allah.',
                ]],
                ['domain' => 'Domain 2: Minat Sosial & Kemasyarakatan', 'weight' => 0.85, 'items' => [
                    'Saya senang membantu orang lain tanpa pamrih.',
                    'Saya merasa bahagia saat terlibat dalam kegiatan sosial.',
                    'Saya tertarik dengan kegiatan dakwah, pengabdian, atau relawan.',
                    'Saya ingin menjadi bagian dari lembaga sosial atau pendidikan.',
                    'Saya mudah berempati terhadap penderitaan orang lain.',
                    'Saya suka membangun jaringan dan kerja sama sosial.',
                    'Saya menikmati peran dalam organisasi kemasyarakatan.',
                    'Saya ingin memberi manfaat luas bagi umat.',
                    'Saya menyukai peran memimpin kegiatan sosial.',
                    'Saya percaya kerja sosial adalah ibadah.',
                ]],
                ['domain' => 'Domain 3: Minat Profesional & Karier', 'weight' => 0.80, 'items' => [
                    'Saya memiliki visi karier yang jelas di masa depan.',
                    'Saya senang mempelajari keterampilan praktis.',
                    'Saya berkeinginan bekerja dengan profesionalisme Islami.',
                    'Saya aktif mengikuti pelatihan atau workshop karier.',
                    'Saya ingin membuka usaha atau berwirausaha Islami.',
                    'Saya merasa tertantang mencapai prestasi kerja.',
                    'Saya memandang kerja sebagai bentuk ibadah.',
                    'Saya menyesuaikan pilihan karier dengan bakat dan nilai Islam.',
                    'Saya tertarik bidang teknologi, bisnis, atau pelayanan masyarakat.',
                    'Saya mengaitkan cita-cita duniawi dengan misi akhirat.',
                ]],
                ['domain' => 'Domain 4: Minat Kreatif & Estetika', 'weight' => 0.85, 'items' => [
                    'Saya suka menulis, menggambar, atau mencipta karya seni.',
                    'Saya menikmati musik, kaligrafi, atau fotografi Islami.',
                    'Saya senang mendesain atau membuat konten digital Islami.',
                    'Saya kreatif dalam mengekspresikan ide ke dalam karya.',
                    'Saya tertarik mengembangkan media dakwah kreatif.',
                    'Saya sering menyalurkan ide dalam bentuk tulisan atau desain.',
                    'Saya suka memadukan unsur estetika dengan nilai moral Islam.',
                    'Saya senang menciptakan inovasi baru dalam kegiatan kampus.',
                    'Saya ingin memiliki karya yang bermanfaat bagi umat.',
                    'Saya percaya kreativitas adalah anugerah Allah.',
                ]],
                ['domain' => 'Domain 5: Minat Spiritual & Pengabdian', 'weight' => 0.90, 'items' => [
                    'Saya merasa damai saat beribadah dan berdzikir.',
                    'Saya ingin mendalami ilmu agama secara serius.',
                    'Saya tertarik mengajar atau berdakwah.',
                    'Saya bertekad mengabdi di lembaga Islam.',
                    'Saya senang membaca tafsir, hadis, atau sirah Nabi.',
                    'Saya ingin menggabungkan karier dengan pengabdian.',
                    'Saya memiliki guru ruhani atau pembimbing spiritual.',
                    'Saya ingin mengembangkan masyarakat Islami.',
                    'Saya merasa dekat dengan Allah melalui amal sosial.',
                    'Saya yakin setiap minat yang baik adalah amanah Allah.',
                ]],
                ['domain' => 'Domain 6: Minat Pribadi & Gaya Hidup Islami', 'weight' => 0.80, 'items' => [
                    'Saya menyukai kegiatan yang menenangkan hati (membaca, menulis, refleksi).',
                    'Saya tertarik gaya hidup sederhana dan produktif.',
                    'Saya menyukai kegiatan olahraga dan menjaga kesehatan.',
                    'Saya tertarik dengan alam dan kegiatan luar ruangan.',
                    'Saya menata waktu agar hidup lebih bermakna.',
                    'Saya suka mengembangkan diri melalui kursus dan bacaan Islami.',
                    'Saya menulis jurnal atau refleksi diri secara berkala.',
                    'Saya memiliki motivasi untuk terus memperbaiki diri.',
                    'Saya menyukai diskusi reflektif tentang makna hidup.',
                    'Saya yakin minat hidup harus selaras dengan nilai Islam.',
                ]],
            ],
            'refleksi' => [
                ['domain' => 'Refleksi Pemaknaan Minat', 'weight' => 0.85, 'items' => [
                    'Saya mengetahui bidang apa yang paling saya sukai (kesadaran diri).',
                    'Saya menikmati aktivitas belajar yang sesuai dengan potensi saya (kenikmatan belajar).',
                    'Saya memiliki tujuan yang jelas untuk masa depan (visi hidup).',
                    'Saya merasa gembira ketika berkontribusi di bidang yang saya minati (keterlibatan emosional).',
                    'Saya terus mencari kesempatan untuk mengembangkan minat saya (inisiatif pengembangan diri).',
                    'Saya merasa bahwa minat saya sejalan dengan nilai Islam (keselarasan nilai).',
                    'Saya mampu menghubungkan minat saya dengan kebutuhan masyarakat (orientasi sosial).',
                    'Saya merasa yakin minat saya dapat menjadi amal saleh (niat dan ikhlas).',
                    'Saya sering merenung untuk mengetahui apa yang benar-benar saya sukai (refleksi spiritual).',
                    'Saya berdoa agar Allah menuntun saya pada bidang yang terbaik (petunjuk Ilahi).',
                ]],
            ],
            'portofolio' => [
                ['domain' => '1. Verbal / Linguistik (Kemampuan Bahasa & Komunikasi)', 'weight' => 0.85, 'items' => [
                    'Menulis karya ilmiah / artikel',
                    'Berbicara di forum / debat',
                    'Mampu menyusun argumen logis',
                    'Aktif berdakwah atau public speaking',
                    'Membuat konten edukatif',
                    'Menjadi mentor atau tutor bahasa',
                ]],
                ['domain' => '2. Numerik / Logika-Matematika', 'weight' => 0.85, 'items' => [
                    'Analisis data kuantitatif',
                    'Menyusun perencanaan berbasis angka',
                    'Menyelesaikan soal logika',
                    'Menggunakan statistik dalam penelitian',
                    'Menyusun laporan keuangan',
                    'Mengajar mata kuliah logika/matematika',
                ]],
                ['domain' => '3. Spasial / Visual', 'weight' => 0.85, 'items' => [
                    'Mendesain poster, brosur, atau UI/UX',
                    'Mampu membaca peta / diagram',
                    'Membuat karya visual kreatif',
                    'Menggunakan alat desain digital',
                    'Mampu memvisualkan ide konseptual',
                    'Membuat video / presentasi visual',
                ]],
                ['domain' => '4. Kreativitas (Creativity)', 'weight' => 0.85, 'items' => [
                    'Menghasilkan ide baru',
                    'Memecahkan masalah dengan cara unik',
                    'Membuat inovasi proyek kampus',
                    'Mampu mengembangkan konsep orisinal',
                    'Mengkolaborasikan ide lintas bidang',
                    'Berani mengambil risiko kreatif',
                ]],
                ['domain' => '5. Kepemimpinan (Leadership)', 'weight' => 0.90, 'items' => [
                    'Memimpin tim dengan bijak',
                    'Mampu memotivasi anggota',
                    'Mengelola konflik dengan adil',
                    'Mengambil keputusan tegas',
                    'Memiliki visi jangka panjang',
                    'Menjadi teladan akhlak',
                ]],
                ['domain' => '6. Emosional & Sosial (Emotional Intelligence)', 'weight' => 0.80, 'items' => [
                    'Mampu mengendalikan emosi',
                    'Berempati pada teman',
                    'Menjadi pendengar yang baik',
                    'Menghargai perbedaan',
                    'Mampu bekerjasama dengan berbagai pihak',
                    'Memberi dukungan sosial',
                ]],
                ['domain' => '7. Komitmen Sosial (Social Commitment)', 'weight' => 0.85, 'items' => [
                    'Aktif dalam kegiatan sosial',
                    'Terlibat dalam program kemanusiaan',
                    'Peduli terhadap lingkungan',
                    'Melakukan pelayanan masyarakat',
                    'Mampu berkolaborasi lintas budaya',
                    'Menginisiasi kegiatan sosial',
                ]],
                ['domain' => '8. Disiplin & Moral Consciousness', 'weight' => 0.90, 'items' => [
                    'Taat terhadap jadwal dan aturan',
                    'Konsisten dalam ibadah',
                    'Jujur dalam tugas dan amanah',
                    'Menghormati waktu dan tanggung jawab',
                    'Memiliki etika kerja Islami',
                    'Tidak mudah menyerah',
                ]],
                ['domain' => '9. Kemandirian (Self-Reliance)', 'weight' => 0.85, 'items' => [
                    'Menyelesaikan tugas tanpa bergantung',
                    'Mampu membuat keputusan sendiri',
                    'Memiliki usaha pribadi / mandiri',
                    'Mengatur waktu dengan efektif',
                    'Belajar otodidak',
                    'Bertanggung jawab atas pilihan hidup',
                ]],
                ['domain' => '10. Integrasi Ilmu, Iman, & Amal', 'weight' => 0.90, 'items' => [
                    'Mengaitkan ilmu dengan nilai Islam',
                    'Menjadikan iman sebagai motivasi belajar',
                    'Mengamalkan ilmu untuk umat',
                    'Menghindari ilmu yang tidak bermanfaat',
                    'Menjaga niat karena Allah',
                    'Mengembangkan ilmu sebagai ibadah',
                ]],
            ],
        ];
    }

    private function getBakatInstruments(): array
    {
        return [
            'penelusuran' => [
                ['domain' => '1. Bakat Kepemimpinan (Leadership Talent)', 'competency' => 'H01', 'weight' => 0.90, 'items' => [
                    'Saya mampu memimpin kelompok dengan tanggung jawab dan keteladanan.',
                    'Saya dapat menggerakkan orang lain untuk mencapai tujuan bersama.',
                    'Saya cepat mengambil inisiatif dalam situasi penting.',
                    'Saya mampu menjaga semangat tim di tengah kesulitan.',
                ]],
                ['domain' => '2. Bakat Akademik & Intelektual', 'competency' => 'H02', 'weight' => 0.90, 'items' => [
                    'Saya cepat memahami konsep-konsep baru dalam pelajaran.',
                    'Saya suka meneliti dan menganalisis fenomena ilmiah.',
                    'Saya dapat menjelaskan ide kompleks dengan jelas.',
                    'Saya tertarik memperdalam bidang keilmuan tertentu.',
                ]],
                ['domain' => '3. Bakat Seni & Estetika', 'competency' => 'H03', 'weight' => 0.85, 'items' => [
                    'Saya memiliki kepekaan terhadap keindahan (seni, warna, suara).',
                    'Saya mudah mengekspresikan ide melalui seni, musik, atau desain.',
                    'Saya gemar menciptakan karya dengan nilai estetika tinggi.',
                    'Saya menghargai harmoni dan keindahan dalam ciptaan Allah.',
                ]],
                ['domain' => '4. Bakat Bahasa & Komunikasi', 'competency' => 'H04', 'weight' => 0.90, 'items' => [
                    'Saya mudah berbicara dan menulis dengan jelas.',
                    'Saya senang berdiskusi dan berbagi ide.',
                    'Saya cepat menyesuaikan bahasa dengan lawan bicara.',
                    'Saya mampu mempengaruhi orang dengan tutur kata yang baik.',
                ]],
                ['domain' => '5. Bakat Organisasi & Manajerial', 'competency' => 'H05', 'weight' => 0.85, 'items' => [
                    'Saya mampu mengatur kegiatan dan waktu secara efektif.',
                    'Saya terampil membagi tugas dalam kelompok.',
                    'Saya cepat membuat rencana kerja yang efisien.',
                    'Saya mampu memantau kemajuan suatu program dengan baik.',
                ]],
                ['domain' => '6. Bakat Sosial & Pelayanan', 'competency' => 'H06', 'weight' => 0.85, 'items' => [
                    'Saya senang membantu orang lain tanpa diminta.',
                    'Saya mudah berempati terhadap kesulitan orang lain.',
                    'Saya merasa bahagia saat terlibat dalam kegiatan sosial.',
                    'Saya senang melayani masyarakat dengan niat ibadah.',
                ]],
                ['domain' => '7. Bakat Olahraga & Kesehatan Jasmani', 'competency' => 'H07', 'weight' => 0.85, 'items' => [
                    'Saya cepat menguasai gerakan fisik atau keterampilan olahraga.',
                    'Saya memiliki ketahanan fisik yang baik.',
                    'Saya menikmati aktivitas yang melibatkan energi tubuh.',
                    'Saya berkomitmen menjaga kesehatan dan kebugaran.',
                ]],
                ['domain' => '8. Bakat Teknologi & Digital', 'competency' => 'H08', 'weight' => 0.85, 'items' => [
                    'Saya cepat mempelajari teknologi baru.',
                    'Saya suka bereksperimen dengan perangkat digital.',
                    'Saya memahami logika sistem dan pemrograman.',
                    'Saya tertarik membuat solusi digital yang bermanfaat.',
                ]],
                ['domain' => '9. Bakat Negosiasi & Diplomasi', 'competency' => 'H09', 'weight' => 0.85, 'items' => [
                    'Saya pandai menjaga hubungan baik dengan berbagai pihak.',
                    'Saya bisa menyampaikan pendapat tanpa menyinggung orang lain.',
                    'Saya sabar dan bijak dalam menghadapi perbedaan.',
                    'Saya mampu mencari jalan tengah dalam perbedaan pendapat.',
                ]],
                ['domain' => '10. Bakat Spiritual & Dakwah', 'competency' => 'H10', 'weight' => 0.90, 'items' => [
                    'Saya tertarik menyampaikan pesan Islam dengan cara bijak.',
                    'Saya memiliki keteguhan iman dalam bertindak.',
                    'Saya bersemangat berdakwah melalui perbuatan nyata.',
                    'Saya ingin menjadi teladan dalam akhlak dan ibadah.',
                ]],
                ['domain' => '11. Bakat Inovasi & Teknokratik', 'competency' => 'H11', 'weight' => 0.85, 'items' => [
                    'Saya gemar mencari cara baru untuk menyelesaikan masalah.',
                    'Saya suka menciptakan produk atau sistem yang efisien.',
                    'Saya memiliki naluri memperbaiki sesuatu agar lebih baik.',
                    'Saya berpikir kreatif namun terukur.',
                ]],
                ['domain' => '12. Bakat Penelitian & Keilmuan', 'competency' => 'H12', 'weight' => 0.90, 'items' => [
                    'Saya tertarik mengumpulkan data dan melakukan riset.',
                    'Saya tekun dalam mengamati gejala alam dan sosial.',
                    'Saya menyukai proses menemukan kebenaran ilmiah.',
                    'Saya dapat menulis hasil pemikiran dengan sistematis.',
                ]],
                ['domain' => '13. Bakat Kepedulian Sosial & Kemanusiaan', 'competency' => 'H13', 'weight' => 0.85, 'items' => [
                    'Saya peka terhadap penderitaan orang lain.',
                    'Saya merasa terpanggil membantu mereka yang membutuhkan.',
                    'Saya ingin bekerja di bidang kemanusiaan.',
                    'Saya menganggap membantu sesama sebagai ibadah.',
                ]],
                ['domain' => '14. Bakat Bisnis & Kewirausahaan', 'competency' => 'H14', 'weight' => 0.85, 'items' => [
                    'Saya tertarik menciptakan peluang usaha.',
                    'Saya mampu menghitung risiko dan peluang dengan tepat.',
                    'Saya suka mengatur keuangan dengan strategi.',
                    'Saya berpikir kreatif mencari nilai tambah ekonomi.',
                ]],
                ['domain' => '15. Bakat Mandiri & Ketahanan Diri', 'competency' => 'H15', 'weight' => 0.85, 'items' => [
                    'Saya dapat bekerja tanpa harus selalu diawasi.',
                    'Saya memiliki keteguhan menghadapi tekanan.',
                    'Saya bertanggung jawab atas hasil pekerjaan saya.',
                    'Saya tidak mudah menyerah dalam situasi sulit.',
                ]],
            ],
            'pengembangan' => [
                ['domain' => 'Domain 1: Verbal Aptitude (Kemampuan Bahasa & Komunikasi)', 'competency' => 'H04', 'weight' => 0.85, 'items' => [
                    'Saya mudah memahami makna kata-kata yang baru saya dengar.',
                    'Saya senang menulis atau berbicara di depan umum.',
                    'Saya mampu menjelaskan ide secara sistematis kepada orang lain.',
                    'Saya senang membaca artikel, buku, atau berita setiap hari.',
                    'Saya dapat menulis dengan gaya bahasa yang menarik dan jelas.',
                    'Saya bisa menyusun argumen logis dalam diskusi.',
                    'Saya cepat menangkap inti pembicaraan orang lain.',
                    'Saya suka berdebat dengan cara yang santun dan rasional.',
                    'Saya sering menulis catatan, jurnal, atau refleksi pribadi.',
                    'Saya mampu menjadi juru bicara atau moderator dalam kegiatan kampus.',
                ]],
                ['domain' => 'Domain 2: Numerik Aptitude (Kemampuan Berpikir Angka & Logika Matematis)', 'competency' => 'H12', 'weight' => 0.85, 'items' => [
                    'Saya senang memecahkan soal yang melibatkan angka.',
                    'Saya cepat memahami pola dalam data angka.',
                    'Saya terbiasa menghitung secara mental tanpa alat bantu.',
                    'Saya tertarik pada analisis statistik atau data penelitian.',
                    'Saya mampu memperkirakan hasil perhitungan tanpa kalkulator.',
                    'Saya menyukai permainan yang melibatkan strategi dan angka.',
                    'Saya mampu membaca grafik, tabel, dan diagram dengan cepat.',
                    'Saya sering menganalisis pengeluaran dan pemasukan secara mandiri.',
                    'Saya memahami hubungan sebab-akibat melalui perhitungan logis.',
                    'Saya mampu menilai keefektifan rencana berdasarkan data kuantitatif.',
                ]],
                ['domain' => 'Domain 3: Spasial Aptitude (Kemampuan Visual & Imajinasi Ruang)', 'competency' => 'H03', 'weight' => 0.85, 'items' => [
                    'Saya dapat membayangkan bentuk tiga dimensi dari gambar dua dimensi.',
                    'Saya tertarik pada desain, arsitektur, atau tata letak ruang.',
                    'Saya mudah memahami peta dan arah lokasi.',
                    'Saya suka menggambar, mendesain, atau membuat sketsa.',
                    'Saya memiliki kemampuan memperkirakan ukuran dan proporsi.',
                    'Saya cepat mengenali pola dan bentuk visual yang berulang.',
                    'Saya mampu memperkirakan jarak dan posisi benda secara akurat.',
                    'Saya tertarik dengan seni rupa, fotografi, atau desain grafis.',
                    'Saya bisa memvisualisasikan ide sebelum diwujudkan.',
                    'Saya memahami konsep arah dan posisi dengan mudah.',
                ]],
                ['domain' => 'Domain 4: Logika, Kreativitas, & Analisis (Kognitif & Problem Solving)', 'competency' => 'H11', 'weight' => 0.85, 'items' => [
                    'Saya suka mencari solusi berbeda dari orang lain.',
                    'Saya mudah menemukan ide baru dalam suatu permasalahan.',
                    'Saya mampu melihat masalah dari berbagai sudut pandang.',
                    'Saya senang menantang diri dengan teka-teki atau puzzle.',
                    'Saya berpikir sebelum bertindak dalam situasi sulit.',
                    'Saya mampu mengambil keputusan berdasarkan analisis logis.',
                    'Saya tidak cepat puas dengan jawaban yang sederhana.',
                    'Saya mampu memperbaiki kesalahan dengan cara yang kreatif.',
                    'Saya dapat memprediksi kemungkinan hasil dari suatu tindakan.',
                    'Saya mampu membuat strategi untuk mencapai tujuan tertentu.',
                ]],
                ['domain' => 'Domain 5: Sosial, Moral, & Kepemimpinan (Soft Skill & Nilai Islami)', 'competency' => 'H01', 'weight' => 0.90, 'items' => [
                    'Saya menghormati dan mendengarkan pendapat orang lain.',
                    'Saya senang bekerja sama dalam tim.',
                    'Saya mampu mengatur dan mengarahkan kegiatan kelompok.',
                    'Saya menjaga kejujuran dalam setiap tugas yang saya emban.',
                    'Saya memiliki semangat melayani sesama dengan ikhlas.',
                    'Saya berkomitmen pada nilai moral Islam dalam setiap pekerjaan.',
                    'Saya mampu memotivasi teman ketika mereka menghadapi kesulitan.',
                    'Saya berani mengambil keputusan penting secara adil dan bijak.',
                    'Saya senang memimpin kegiatan atau proyek sosial.',
                    'Saya mengedepankan ukhuwah Islamiyah dalam bekerja sama.',
                ]],
                ['domain' => 'Domain 6: Kemandirian, Ketahanan Mental & Keseimbangan Diri (Self-Management)', 'competency' => 'H15', 'weight' => 0.85, 'items' => [
                    'Saya dapat bekerja tanpa harus selalu diawasi.',
                    'Saya mampu mengatur waktu dengan baik.',
                    'Saya tetap tenang ketika menghadapi tekanan.',
                    'Saya berani menghadapi tantangan baru.',
                    'Saya memiliki tekad kuat untuk mencapai tujuan hidup.',
                    'Saya belajar dari kesalahan tanpa menyalahkan orang lain.',
                    'Saya menjaga keseimbangan antara belajar, ibadah, dan sosial.',
                    'Saya yakin setiap kesulitan adalah ujian untuk naik tingkat iman.',
                    'Saya mampu mengatur prioritas hidup dengan bijak.',
                    'Saya percaya bakat adalah amanah Allah yang harus dikembangkan.',
                ]],
            ],
            'refleksi' => [
                ['domain' => 'Refleksi Pemaknaan Bakat', 'competency' => 'H10', 'weight' => 0.85, 'items' => [
                    ['Saya menyadari bidang yang paling saya kuasai (kesadaran potensi).', 'H02'],
                    ['Saya senang melakukan aktivitas di mana saya unggul (kenikmatan kompetensi).', 'H15'],
                    ['Saya terus mengasah kemampuan alami yang saya miliki (pengembangan diri).', 'H11'],
                    ['Saya mengenali bakat sebagai anugerah Allah yang harus disyukuri (syukur).', 'H10'],
                    ['Saya berusaha menjadikan bakat saya sebagai amal saleh (niat ikhlas).', 'H10'],
                    ['Saya mampu menyesuaikan bakat dengan kebutuhan umat (orientasi sosial).', 'H06'],
                    ['Saya tidak mudah putus asa saat bakat saya belum diakui (keteguhan).', 'H15'],
                    ['Saya sering merenung tentang tujuan bakat saya dalam hidup (refleksi spiritual).', 'H10'],
                    ['Saya mencari bimbingan agar bakat saya berkembang benar (tawadhu dan belajar).', 'H02'],
                    ['Saya berdoa agar Allah menuntun saya menggunakan bakat dengan benar (petunjuk Ilahi).', 'H10'],
                ]],
            ],
            'portofolio' => [
                ['domain' => '1. Kreativitas & Inovasi', 'competency' => 'H11', 'weight' => 0.85, 'items' => [
                    'Saya pernah menciptakan karya baru (artikel, desain, media dakwah, produk kampus).',
                    'Saya menggabungkan ide lintas disiplin ilmu untuk solusi baru.',
                    'Saya memiliki hasil karya yang diakui atau dipublikasikan.',
                    'Saya aktif dalam lomba inovasi atau karya ilmiah.',
                    'Saya berani mencoba hal baru dalam kegiatan kampus.',
                    'Saya menularkan ide kreatif kepada tim atau teman sekelas.',
                ]],
                ['domain' => '2. Analytical & Critical Thinking', 'competency' => 'H02', 'weight' => 0.90, 'items' => [
                    'Saya mampu menulis analisis atau ulasan yang tajam dan argumentatif.',
                    'Saya sering menjadi problem solver dalam kegiatan akademik.',
                    'Saya terbiasa melakukan refleksi atau riset kecil sebelum mengambil keputusan.',
                    'Saya menilai kebenaran informasi berdasarkan sumber ilmiah dan dalil.',
                    'Saya mampu berpikir logis di bawah tekanan.',
                    'Saya menulis gagasan di media ilmiah kampus.',
                ]],
                ['domain' => '3. Komunikasi & Bahasa (Verbal Aptitude)', 'competency' => 'H04', 'weight' => 0.90, 'items' => [
                    'Saya sering menjadi MC, moderator, atau pemateri.',
                    'Saya dapat berbicara dua bahasa (Arab, Inggris, Indonesia).',
                    'Saya menulis artikel atau konten dakwah berbahasa baik.',
                    'Saya pernah mengikuti lomba pidato, debat, atau menulis esai.',
                    'Saya memahami komunikasi efektif lintas budaya.',
                    'Saya menulis refleksi pribadi setiap pekan.',
                ]],
                ['domain' => '4. Numerik & Logika', 'competency' => 'H12', 'weight' => 0.85, 'items' => [
                    'Saya melakukan analisis data kuantitatif (penelitian, laporan keuangan, statistik).',
                    'Saya suka permainan atau kegiatan berbasis angka dan strategi.',
                    'Saya menggunakan logika matematis dalam merancang proyek.',
                    'Saya mampu membaca grafik dan tabel dengan cepat.',
                    'Saya membantu teman dalam tugas numerik atau ekonomi.',
                    'Saya memiliki catatan rencana keuangan pribadi.',
                ]],
                ['domain' => '5. Sosial & Kepemimpinan', 'competency' => 'H01', 'weight' => 0.90, 'items' => [
                    'Saya memimpin organisasi atau panitia kampus.',
                    'Saya terlibat dalam kegiatan sosial masyarakat.',
                    'Saya menjadi teladan dalam disiplin dan tanggung jawab.',
                    'Saya berpartisipasi aktif dalam kerja tim.',
                    'Saya mampu menyelesaikan konflik secara adil.',
                    'Saya menjadi motivator bagi rekan mahasiswa.',
                ]],
                ['domain' => '6. Moral & Spiritualitas (Iman-Amal)', 'competency' => 'H10', 'weight' => 0.90, 'items' => [
                    'Saya menjaga kejujuran dalam setiap tugas.',
                    'Saya mengintegrasikan nilai Islam dalam karya ilmiah.',
                    'Saya menjadi panitia kegiatan keagamaan kampus.',
                    'Saya berinovasi dalam bidang dakwah atau layanan masyarakat.',
                    'Saya melakukan muhasabah dan menulis nilai hidup Islami.',
                    'Saya membaca dan mengkaji tafsir atau hadis secara rutin.',
                ]],
                ['domain' => '7. Kemandirian & Self-Management', 'competency' => 'H15', 'weight' => 0.85, 'items' => [
                    'Saya membuat jadwal belajar pribadi dan menepatinya.',
                    'Saya berani mengambil keputusan hidup sendiri.',
                    'Saya konsisten dalam target akademik dan ibadah.',
                    'Saya memiliki portofolio karya individu (video, artikel, desain).',
                    'Saya mampu menyeimbangkan antara belajar dan ibadah.',
                    'Saya mampu beradaptasi di lingkungan baru.',
                ]],
                ['domain' => '8. Kerjasama & Brotherhood', 'competency' => 'H06', 'weight' => 0.85, 'items' => [
                    'Saya aktif dalam kegiatan ukhuwah dan silaturahmi mahasiswa.',
                    'Saya terbiasa menolong teman tanpa pamrih.',
                    'Saya menulis pesan motivasi Islami di grup atau media sosial.',
                    'Saya menjadi mediator ketika terjadi konflik di kelompok.',
                    'Saya ikut serta dalam program bakti sosial kampus.',
                    'Saya membangun hubungan lintas prodi dan angkatan.',
                ]],
                ['domain' => '9. Kreativitas Teknologi & Digitalisasi (AI Literacy)', 'competency' => 'H08', 'weight' => 0.85, 'items' => [
                    'Saya mampu menggunakan AI atau aplikasi digital dalam pembelajaran.',
                    'Saya pernah membuat media digital (video, desain, e-book Islami).',
                    'Saya memahami etika penggunaan teknologi dalam Islam.',
                    'Saya membantu dosen/teman dalam proyek berbasis teknologi.',
                    'Saya belajar mandiri melalui platform digital.',
                    'Saya memiliki akun akademik digital dengan hasil karya.',
                ]],
                ['domain' => '10. Kecerdasan Emosional', 'competency' => 'H09', 'weight' => 0.85, 'items' => [
                    'Saya mampu mengendalikan emosi dalam perbedaan pendapat.',
                    'Saya berempati terhadap kesulitan orang lain.',
                    'Saya menerima kritik dengan lapang dada.',
                    'Saya menjaga ketenangan ketika ditekan.',
                    'Saya memahami perasaan orang lain dengan bijak.',
                    'Saya membiasakan doa sebelum dan sesudah aktivitas.',
                ]],
            ],
        ];
    }
}