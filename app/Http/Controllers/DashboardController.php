<?php

namespace App\Http\Controllers;

use App\Exports\HasilAkhirExport;
use App\Exports\PesertaExport;
use App\Mail\PengumumanMail;
use App\Models\category;
use App\Models\divisi;
use App\Models\peserta;
use App\Models\rate;
use App\Models\skor;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Maatwebsite\Excel\Facades\Excel;

class DashboardController extends Controller
{
    public $userLog;

    public function __construct()
    {
        $userAuth = Auth::user();
        $this->userLog = $userAuth;
    }

    public function index()
    {
        $dataNilai = DB::select("SELECT peserta_id, COUNT(*) AS nilai FROM skor WHERE skor > 0 GROUP BY peserta_id HAVING COUNT(*) >= 15");
        return view("pages.dashboard.index", ['userLog' => $this->userLog, 'card' => [
            'peserta' => peserta::count() ?? 0,
            'divisi' => divisi::count() ?? 0,
            'nilai' => count($dataNilai) ?? 0,
            'category' => category::count() ?? 0
        ]]);
    }

    public function profile()
    {
        return view("pages.dashboard.profile", ['userLog' => $this->userLog]);
    }

    public function peserta()
    {
        $dataPeserta = peserta::select('id', 'nama', 'nim', 'email', 'prodi', 'nohp', 'pengalaman', 'alat', 'tahun','profil_image', 'screenshot_ig', 'screenshot_tiktok', 'created_at')->get();
        return view("pages.dashboard.peserta", ['userLog' => $this->userLog, 'listPeserta' => $dataPeserta]);
    }

    public function rate()
    {
        $dataRate = rate::orderBy('divisi_id')->orderBy('order')->get();

        $categories = [];

        foreach ($dataRate as $item) {
            $categories[$item->divisi->nama . "/" . $item->divisi_id][] = ["nama" => $item->category->nama, "id" => $item->category_id];
        }
        return view("pages.dashboard.rate", ['userLog' => $this->userLog, 'listRate' => $dataRate, 'customRate' => $categories]);
    }

    public function nilai()
    {
        $daftarDivisi = divisi::orderBy('id')->get();
        $dataCategory = category::orderBy('id')->get();
        $dataPeserta = peserta::orderBy('nim')->get();
        $dataSkor = skor::with(['rate', 'rate.category', 'peserta'])->orderBy('peserta_id')->get();

        return view("pages.dashboard.nilai", ['userLog' => $this->userLog, 'listCategory' => $dataCategory, 'listPeserta' => $dataPeserta, 'listSkor' => $dataSkor, 'listDivisi' => $daftarDivisi]);
    }

    public function inputNilai()
    {
        $dataPeserta = peserta::orderBy('nim')->get();
        // $daftarCategory = category::orderBy('id')->get();
        $daftarDivisi = divisi::orderBy('id')->get();
        // return view("pages.dashboard.input-nilai", ['userLog' => $this->userLog, 'listPeserta' => $dataPeserta, 'listDivisi' => $daftarDivisi]);
        return view("pages.dashboard.input-nilai-new", ['userLog' => $this->userLog, 'listPeserta' => $dataPeserta, 'listDivisi' => $daftarDivisi]);
    }

    public function hasilNilai()
    {
        // index 1 = 35, index 2 = 25, index 3 = 20, index 4 = 10, index 5 = 10
        $hasil = $this->rankingPeserta();
        return view("pages.dashboard.hasil-nilai", [
            'userLog' => $this->userLog,
            'hasil' => $hasil
        ]);
    }

    public function rankingPesertaOld()
    {
        $bobotMap = [
            1 => 0.35,
            2 => 0.25,
            3 => 0.20,
            4 => 0.10,
            5 => 0.10
        ];

        $divisiNames = ['Percussion', 'Brass', 'Color Guard'];
        $divisiList = divisi::whereIn('nama', $divisiNames)->pluck('id', 'nama');

        // 1. Ambil semua peserta dan acak
        $pesertaList = peserta::orderBy('id')->get()->values();
        $totalPeserta = $pesertaList->count();

        // 2. Tentukan jumlah peserta per divisi
        $jumlahPerDivisi = [
            'Percussion' => floor($totalPeserta * 0.34),
            'Brass' => floor($totalPeserta * 0.46),
            'Color Guard' => $totalPeserta - floor($totalPeserta * 0.34) - floor($totalPeserta * 0.46),
        ];

        // 3. Alokasikan peserta ke divisi (tanpa menyimpan ke DB)
        $alokasiPeserta = [];
        $i = 0;
        foreach ($divisiNames as $divisi) {
            $jumlah = $jumlahPerDivisi[$divisi];
            for ($j = 0; $j < $jumlah; $j++, $i++) {
                $alokasiPeserta[$pesertaList[$i]->id] = $divisi;
            }
        }

        // 4. Ambil data rate (kategori penilaian) per divisi
        $ratePerDivisi = rate::whereIn('divisi_id', $divisiList->values())
            ->get()
            ->groupBy('divisi_id');

        // 5. Ambil semua skor
        $skorList = skor::get();

        // 6. Hitung skor peserta per divisi sesuai alokasi
        $hasilPerDivisi = [];

        foreach ($alokasiPeserta as $pesertaId => $divisiNama) {
            $divisiId = $divisiList[$divisiNama];
            $rates = $ratePerDivisi[$divisiId] ?? collect();

            // Mapping rate_id => bobot
            $rateBobot = $rates->mapWithKeys(function ($rate) use ($bobotMap) {
                return [$rate->id => $bobotMap[$rate->order] ?? 0];
            });

            // Ambil semua skor peserta ini untuk rate dalam divisi ini
            $skorPeserta = $skorList->where('peserta_id', $pesertaId)
                ->whereIn('rate_id', $rateBobot->keys());

            $totalSkor = 0;
            foreach ($skorPeserta as $skor) {
                $bobot = $rateBobot[$skor->rate_id] ?? 0;
                $totalSkor += $skor->skor * $bobot;
            }

            $hasilPerDivisi[$divisiNama][] = [
                'peserta_id' => $pesertaId,
                'nama' => $pesertaList->firstWhere('id', $pesertaId)->nama,
                'nim' => $pesertaList->firstWhere('id', $pesertaId)->nim,
                'email' => $pesertaList->firstWhere('id', $pesertaId)->email,
                'divisi' => $divisiNama,
                'skor' => round($totalSkor, 2)
            ];
        }

        // 7. Ranking per divisi
        $rankingPerDivisi = [];
        foreach ($hasilPerDivisi as $divisi => $pesertaSkorList) {
            $rankingPerDivisi[$divisi] = collect($pesertaSkorList)
                ->sortByDesc('skor')
                ->values()
                ->all();
        }
        return $rankingPerDivisi;
    }
    
    public function rankingPeserta()
    {
        // 1) Bobot rate berdasarkan order
        $bobotMap = [
            1 => 0.35,
            2 => 0.25,
            3 => 0.20,
            4 => 0.10,
            5 => 0.10,
        ];
    
        // 2) Divisi & id
        $divisiNames = ['Percussion', 'Brass', 'Color Guard'];
        $divisiList  = divisi::whereIn('nama', $divisiNames)->pluck('id', 'nama');
    
        // 3) Peserta
        $pesertaList = peserta::orderBy('id')->get()->values();
        $pesertaById = $pesertaList->keyBy('id');
        $totalPeserta = $pesertaList->count();
    
        // 4) Kuota per divisi (pakai floor untuk 2 pertama, sisa ke terakhir)
        $jumlahPerDivisi = [
            'Percussion'  => floor($totalPeserta * 0.34),
            'Brass'       => floor($totalPeserta * 0.46),
            'Color Guard' => $totalPeserta - floor($totalPeserta * 0.34) - floor($totalPeserta * 0.46),
        ];
    
        // 5) Ambil rate per divisi
        $rates = rate::whereIn('divisi_id', $divisiList->values())->get();
        $ratePerDivisi = $rates->groupBy('divisi_id');
    
        // 6) Siapkan peta bobot per rate_id dan daftar rate_id per divisi
        $bobotPerRateId = [];
        $rateIdsByDivisi = [];
        foreach ($ratePerDivisi as $divisiId => $rs) {
            foreach ($rs as $r) {
                $bobotPerRateId[$r->id] = $bobotMap[$r->order] ?? 0.0;
            }
            $rateIdsByDivisi[$divisiId] = $rs->pluck('id')->all();
        }
    
        // 7) Ambil semua skor yang relevan (hanya rate yang dipakai)
        $allRelevantRateIds = array_keys($bobotPerRateId);
        $skorList = empty($allRelevantRateIds)
            ? collect()
            : skor::whereIn('rate_id', $allRelevantRateIds)->get();
    
        // 8) Bentuk indeks skor: peserta_id => [rate_id => skor]
        $skorByPeserta = $skorList->groupBy('peserta_id')->map(function ($rows) {
            return $rows->keyBy('rate_id')->map->skor;
        });
    
        // 9) Hitung skor untuk setiap peserta di setiap divisi
        //    candidatesPerDivisi['Percussion'|'Brass'|'Color Guard'] = array kandidat (skor desc)
        $candidatesPerDivisi = [];
        foreach ($divisiNames as $divisiNama) {
            $divisiId = $divisiList[$divisiNama] ?? null;
            $rateIds  = $divisiId ? ($rateIdsByDivisi[$divisiId] ?? []) : [];
    
            $candidates = [];
            foreach ($pesertaList as $p) {
                $pid = $p->id;
                $sum = 0.0;
    
                if (!empty($rateIds)) {
                    $skors = $skorByPeserta->get($pid, collect());
                    foreach ($rateIds as $rid) {
                        $nilai = $skors[$rid] ?? 0.0;
                        $bobot = $bobotPerRateId[$rid] ?? 0.0;
                        $sum  += $nilai * $bobot;
                    }
                }
    
                $candidates[] = [
                    'peserta_id' => $pid,
                    'nama'       => $p->nama,
                    'nim'        => $p->nim,
                    'email'      => $p->email,
                    'divisi'     => $divisiNama,
                    'skor'       => round($sum, 2),
                ];
            }
    
            // Urutkan desc skor
            usort($candidates, function ($a, $b) {
                // Jika ingin tie-break by peserta_id lebih kecil di atas, bisa tambahkan:
                // if ($b['skor'] === $a['skor']) return $a['peserta_id'] <=> $b['peserta_id'];
                return $b['skor'] <=> $a['skor'];
            });
    
            $candidatesPerDivisi[$divisiNama] = $candidates;
        }
    
        // 10) Seleksi round-robin: ambil 1 terbaik per divisi bergiliran sampai kuota tiap divisi terpenuhi
        $selectedPerDivisi = [
            'Percussion'  => [],
            'Brass'       => [],
            'Color Guard' => [],
        ];
        $assignedPeserta = [];            // set peserta_id yang sudah terpakai
        $pointer = [                      // pointer ke kandidat berikutnya per divisi
            'Percussion'  => 0,
            'Brass'       => 0,
            'Color Guard' => 0,
        ];
    
        // Helper: apakah semua kuota terpenuhi?
        $allDone = function () use ($selectedPerDivisi, $jumlahPerDivisi) {
            foreach ($jumlahPerDivisi as $div => $quota) {
                if (count($selectedPerDivisi[$div]) < $quota) return false;
            }
            return true;
        };
    
        // Loop sampai semua kuota terpenuhi atau semua daftar habis
        while (!$allDone()) {
            $progress = false;
            foreach ($divisiNames as $divisiNama) {
                // Skip jika kuota divisi ini sudah penuh
                if (count($selectedPerDivisi[$divisiNama]) >= $jumlahPerDivisi[$divisiNama]) {
                    continue;
                }
    
                $cands = $candidatesPerDivisi[$divisiNama];
                $idx   = $pointer[$divisiNama];
    
                // Cari kandidat berikutnya yang belum ter-assign
                while ($idx < count($cands) && isset($assignedPeserta[$cands[$idx]['peserta_id']])) {
                    $idx++;
                }
    
                if ($idx < count($cands)) {
                    $chosen = $cands[$idx];
                    $selectedPerDivisi[$divisiNama][] = $chosen;
                    $assignedPeserta[$chosen['peserta_id']] = true;
                    $pointer[$divisiNama] = $idx + 1;
                    $progress = true;
                } else {
                    // Tidak ada kandidat tersisa untuk divisi ini
                    $pointer[$divisiNama] = $idx;
                }
            }
    
            // Jika satu putaran tidak memilih apa pun, break untuk mencegah infinite loop
            if (!$progress) break;
        }
    
        // 11) Hasil akhir: ranking per divisi sudah implicit (dipilih dari urutan terbaik)
        //    Jika ingin tampil sebagai ranking, sort lagi berdasarkan skor desc (optional).
        foreach ($selectedPerDivisi as $div => &$list) {
            usort($list, function ($a, $b) {
                return $b['skor'] <=> $a['skor'];
            });
            $list = array_values($list);
        }
    
        return $selectedPerDivisi;
    }

    public function kirimPengumuman()
    {
        ini_set('max_execution_time', 0);

        try {
            $hasil = $this->rankingPeserta();

            foreach ($hasil as $pesertas) {
                foreach ($pesertas as $peserta) {
                    if (!empty($peserta['email'])) {
                        Mail::to($peserta['email'])->send(new PengumumanMail(
                            $peserta['nama'],
                            $peserta['divisi'],
                        ));
                    }
                }
            }

            session()->flash('success', 'Pengumuman berhasil dikirim');

            return response()->json([
                'success' => true,
                'message' => 'Pengumuman berhasil dikirim'
            ]);
        } catch (Exception $e) {
            session()->flash('error', $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function getNilai($divisiId)
    {
        try {
            $listSkor = Skor::with(['peserta', 'rate.category'])
                ->whereHas('rate', function ($query) use ($divisiId) {
                    $query->where('divisi_id', $divisiId);
                })
                ->get();

            if ($listSkor->isEmpty()) {
                return response()->json(['success' => true, 'message' => 'Tidak ada data.', 'data' => []]);
            }
            $listSkor->each(function ($skor) {
                // Periksa apakah relasi rate ada untuk menghindari error
                if ($skor->rate) {
                    $order = $skor->rate->order;

                    // Tetapkan bobot berdasarkan nilai order
                    $bobot = 0;
                    if ($order == 1) {
                        $bobot = 35;
                    } elseif ($order == 2) {
                        $bobot = 25;
                    } elseif ($order == 3) {
                        $bobot = 20;
                    } elseif ($order == 4) {
                        $bobot = 10;
                    } elseif ($order == 5) {
                        $bobot = 10;
                    }

                    // Tambahkan properti 'bobot' ke objek 'rate' secara dinamis
                    $skor->rate->bobot = $bobot;
                }
            });
            // ================== AKHIR PERUBAHAN ==================

            return response()->json([
                'success' => true,
                'message' => 'Sukses Get Rekap Nilai Peserta!',
                'data'    => $listSkor
            ]);
        } catch (\Throwable $th) {
            // \Log::error('Error getNilai: ' . $th->getMessage());
            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan pada server.'], 500);
        }
    }

    public function exportExcel()
    {
        $hasil = $this->rankingPeserta();

        // Nama file yang akan diunduh
        $fileName = 'hasil-akhir-peserta-' . date('d-m-Y') . '.xlsx';

        // Proses download file Excel
        return Excel::download(new HasilAkhirExport($hasil), $fileName);
    }
    
    public function exportPeserta()
    {
        $peserta = peserta::all();

        // Nama file yang akan diunduh
        $fileName = 'peserta-' . date('d-m-Y') . '.xlsx';

        // Proses download file Excel
        return Excel::download(new PesertaExport($peserta), $fileName);
    }
}
