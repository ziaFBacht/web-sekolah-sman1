<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        $beritaModel = new \App\Models\BeritaModel();
        
        $data = [
            'berita_terbaru' => $beritaModel->where('status', 'published')
                                            ->orderBy('created_at', 'DESC')
                                            ->limit(3)
                                            ->findAll()
        ];

        return view('pages/home', $data);
    }

    public function profil()
    {
        $data = [
            'title' => 'Profil Sekolah'
        ];
        
        return view('pages/profil', $data);
    }

    private function boyerMooreSearch($text, $pattern) 
    {
        $text = strtolower((string)$text);
        $pattern = strtolower(trim((string)$pattern));
        $n = strlen($text);
        $m = strlen($pattern);
        
        if ($m == 0) return true;
        if ($n < $m) return false;

        $badChar = array_fill(0, 256, -1);
        for ($i = 0; $i < $m; $i++) {
            $badChar[ord($pattern[$i])] = $i;
        }

        $s = 0;
        while ($s <= ($n - $m)) {
            $j = $m - 1;

            while ($j >= 0 && $pattern[$j] == $text[$s + $j]) {
                $j--;
            }

            if ($j < 0) {
                return true; 
            } else {
                $charIndex = ord($text[$s + $j]);
                $badCharValue = ($charIndex < 256 && $charIndex >= 0) ? $badChar[$charIndex] : -1; 
                $s += max(1, $j - $badCharValue);
            }
        }
        
        return false;
    }

    public function berita()
    {
        $beritaModel = new \App\Models\BeritaModel();
        
        $keyword = $this->request->getGet('q');
        $kategoriFilter = $this->request->getGet('kategori');
        
        $builder = $beritaModel->select('berita.*, users.username as penulis')
                               ->join('users', 'users.id = berita.user_id', 'left')
                               ->where('berita.status', 'published')
                               ->orderBy('berita.created_at', 'DESC');

        if ($kategoriFilter) {
            $builder->where('berita.kategori', $kategoriFilter);
        }

        if ($keyword) {
            $semuaBerita = $builder->findAll();
            $beritaTersaring = [];

            foreach ($semuaBerita as $item) {
                $matchJudul   = $this->boyerMooreSearch($item['judul'], $keyword);
                $matchSubteks = $this->boyerMooreSearch($item['subteks'], $keyword);
                $matchKonten  = $this->boyerMooreSearch(strip_tags($item['konten']), $keyword);

                if ($matchJudul || $matchSubteks || $matchKonten) {
                    $beritaTersaring[] = $item;
                }
            }

            $perPage = 5;
            $page    = (int)($this->request->getGet('page') ?? 1);
            $offset  = ($page - 1) * $perPage;
            $total   = count($beritaTersaring);
            
            $berita = array_slice($beritaTersaring, $offset, $perPage);
            
            $pager = \Config\Services::pager();
            $pager->makeLinks($page, $perPage, $total, 'default_full');

        } else {
            $berita = $builder->paginate(5);
            $pager  = $beritaModel->pager;
        }

        $kategoriCounts = $beritaModel->select('kategori, COUNT(id) as total')
                                      ->where('status', 'published')
                                      ->groupBy('kategori')
                                      ->findAll();
        
        $kategoriData = [];
        foreach($kategoriCounts as $k) {
            $kategoriData[$k['kategori']] = $k['total'];
        }

        $data = [
            'title'          => 'Portal Berita SMAN 1',
            'berita'         => $berita,
            'pager'          => $pager,
            'kategoriData'   => $kategoriData,
            'keyword'        => $keyword,
            'activeKategori' => $kategoriFilter
        ];
        
        return view('pages/berita', $data);
    }

    public function baca($slug = null)
    {
        $beritaModel = new \App\Models\BeritaModel();
        $berita = $beritaModel->getBeritaWithAuthor($slug);
        
        if (!$berita) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $beritaTerbaru = $beritaModel->where('status', 'published')
                                     ->where('id !=', $berita['id'])
                                     ->orderBy('created_at', 'DESC')
                                     ->limit(5)
                                     ->findAll();

        $data = [
            'title'         => $berita['judul'],
            'berita'        => $berita,
            'beritaTerbaru' => $beritaTerbaru
        ];
        
        return view('pages/baca_berita', $data);
    }

    public function benchmark()
    {
        $beritaModel = new \App\Models\BeritaModel();
        $db = \Config\Database::connect();

        $allPublished = $beritaModel->select('id, judul, subteks, konten, kategori')
                                    ->where('status', 'published')
                                    ->findAll();
        $allIds = array_column($allPublished, 'id');

        $daftarKategori = ['Pendidikan', 'Pengumuman', 'Prestasi', 'Artikel', 'Kegiatan'];
        $dokumenPerKategori = array_fill_keys($daftarKategori, []);
        foreach ($allPublished as $doc) {
            $dokumenPerKategori[$doc['kategori']][] = $doc['id'];
        }

        $keywords = [
            'SPMB',
            'Jawa Tengah',
            'Prestasi',
            'Pengumuman',
            'Kegiatan',
            'Artikel',
            'Guru',
            'ajar',
            'style',
            'tidakada123'
        ];

        $iterasi = 100;
        $detailPerKeyword = [];

        $globalA = ['tp' => 0, 'fp' => 0, 'fn' => 0, 'tn' => 0, 'total_ms' => 0];
        $globalB = ['tp' => 0, 'fp' => 0, 'fn' => 0, 'tn' => 0, 'total_ms' => 0];

        $katStatsA = array_fill_keys($daftarKategori, ['tp' => 0, 'fp' => 0, 'fn' => 0, 'tn' => 0]);
        $katStatsB = array_fill_keys($daftarKategori, ['tp' => 0, 'fp' => 0, 'fn' => 0, 'tn' => 0]);

        foreach ($keywords as $kw) {
            // Ground Truth
            $groundTruthIds = [];
            foreach ($allPublished as $doc) {
                $teksBersih = strtolower($doc['judul'] . ' ' . $doc['subteks'] . ' ' . strip_tags($doc['konten']));
                if (strpos($teksBersih, strtolower(trim($kw))) !== false) {
                    $groundTruthIds[] = $doc['id'];
                }
            }

            // Sistem A: MySQL REGEXP
            $waktuA = 0;
            $hasilIdsA = [];
            for ($i = 0; $i < $iterasi; $i++) {
                $start = hrtime(true);

                $escapedKeyword = $db->escapeString($kw);
                $regex = '[[:<:]]' . $escapedKeyword . '[[:>:]]';

                $resA = $beritaModel->select('id')
                                    ->where('status', 'published')
                                    ->groupStart()
                                        ->where("judul REGEXP '$regex'", null, false)
                                        ->orWhere("subteks REGEXP '$regex'", null, false)
                                        ->orWhere("konten REGEXP '$regex'", null, false)
                                    ->groupEnd()
                                    ->findAll();

                $waktuA += (hrtime(true) - $start) / 1e6;
                if ($i === 0) {
                    $hasilIdsA = array_column($resA, 'id');
                }
            }
            $avgMsA = $waktuA / $iterasi;
            $globalA['total_ms'] += $avgMsA;

            // Sistem B: Boyer-Moore PHP
            $waktuB = 0;
            $hasilIdsB = [];
            for ($i = 0; $i < $iterasi; $i++) {
                $start = hrtime(true);

                $semuaBerita = $beritaModel->select('id, judul, subteks, konten')
                                           ->where('status', 'published')
                                           ->findAll();
                $resB = [];
                foreach ($semuaBerita as $item) {
                    $matchJudul   = $this->boyerMooreSearch($item['judul'], $kw);
                    $matchSubteks = $this->boyerMooreSearch($item['subteks'], $kw);
                    $matchKonten  = $this->boyerMooreSearch(strip_tags($item['konten']), $kw);

                    if ($matchJudul || $matchSubteks || $matchKonten) {
                        $resB[] = $item['id'];
                    }
                }

                $waktuB += (hrtime(true) - $start) / 1e6;
                if ($i === 0) {
                    $hasilIdsB = $resB;
                }
            }
            $avgMsB = $waktuB / $iterasi;
            $globalB['total_ms'] += $avgMsB;

            $metrikA = $this->hitungConfusionMatrix($hasilIdsA, $groundTruthIds, $allIds);
            $metrikB = $this->hitungConfusionMatrix($hasilIdsB, $groundTruthIds, $allIds);

            foreach (['tp', 'fp', 'fn', 'tn'] as $k) {
                $globalA[$k] += $metrikA[$k];
                $globalB[$k] += $metrikB[$k];
            }

            foreach ($daftarKategori as $kat) {
                $idsKat = $dokumenPerKategori[$kat];
                $gtKat  = array_values(array_intersect($groundTruthIds, $idsKat));
                $prAKat = array_values(array_intersect($hasilIdsA, $idsKat));
                $prBKat = array_values(array_intersect($hasilIdsB, $idsKat));

                $mAKat = $this->hitungConfusionMatrix($prAKat, $gtKat, $idsKat);
                $mBKat = $this->hitungConfusionMatrix($prBKat, $gtKat, $idsKat);

                foreach (['tp', 'fp', 'fn', 'tn'] as $k) {
                    $katStatsA[$kat][$k] += $mAKat[$k];
                    $katStatsB[$kat][$k] += $mBKat[$k];
                }
            }

            $detailPerKeyword[] = [
                'keyword'              => $kw,
                'ground_truth_ids'     => $groundTruthIds,
                'sistem_A_regexp'      => array_merge(['waktu_rata_rata_ms' => round($avgMsA, 4), 'id_ditemukan' => $hasilIdsA], $this->formatSkor($metrikA)),
                'sistem_B_boyer_moore' => array_merge(['waktu_rata_rata_ms' => round($avgMsB, 4), 'id_ditemukan' => $hasilIdsB], $this->formatSkor($metrikB)),
            ];
        }

        $ringkasanPerKategori = [];
        foreach ($daftarKategori as $kat) {
            $ringkasanPerKategori[$kat] = [
                'jumlah_artikel_kategori' => count($dokumenPerKategori[$kat]),
                'sistem_A_regexp'         => $this->formatSkor($katStatsA[$kat]),
                'sistem_B_boyer_moore'    => $this->formatSkor($katStatsB[$kat]),
            ];
        }

        $jumlahKeyword = count($keywords);

        return $this->response->setJSON([
            'informasi_dataset' => [
                'total_artikel_published' => count($allIds),
                'jumlah_kata_kunci_uji'   => $jumlahKeyword,
                'iterasi_per_kata_kunci'  => $iterasi,
            ],
            'ringkasan_keseluruhan' => [
                'sistem_A_regexp' => array_merge([
                    'waktu_pencarian_rata_rata_ms' => round($globalA['total_ms'] / $jumlahKeyword, 4),
                ], $this->formatSkor($globalA)),
                'sistem_B_boyer_moore' => array_merge([
                    'waktu_pencarian_rata_rata_ms' => round($globalB['total_ms'] / $jumlahKeyword, 4),
                ], $this->formatSkor($globalB)),
            ],
            'evaluasi_per_kategori' => $ringkasanPerKategori,
            'detail_per_kata_kunci' => $detailPerKeyword,
        ]);
    }

    private function hitungConfusionMatrix(array $predictedIds, array $groundTruthIds, array $universeIds): array
    {
        $tp = count(array_intersect($predictedIds, $groundTruthIds));
        $fp = count(array_diff($predictedIds, $groundTruthIds));
        $fn = count(array_diff($groundTruthIds, $predictedIds));
        $tn = count($universeIds) - ($tp + $fp + $fn);

        return ['tp' => $tp, 'fp' => $fp, 'fn' => $fn, 'tn' => $tn];
    }

    private function formatSkor(array $cm): array
    {
        $total = $cm['tp'] + $cm['fp'] + $cm['fn'] + $cm['tn'];
        $akurasi = $total > 0 ? ($cm['tp'] + $cm['tn']) / $total : 0;
        $presisi = ($cm['tp'] + $cm['fp']) > 0 ? $cm['tp'] / ($cm['tp'] + $cm['fp']) : 1;
        $recall  = ($cm['tp'] + $cm['fn']) > 0 ? $cm['tp'] / ($cm['tp'] + $cm['fn']) : 1;
        $f1      = ($presisi + $recall) > 0 ? (2 * $presisi * $recall) / ($presisi + $recall) : 0;

        return [
            'confusion_matrix' => [
                'TP_hasil_pencarian_benar' => $cm['tp'],
                'FP_salah_muncul'          => $cm['fp'],
                'FN_gagal_ditemukan'       => $cm['fn'],
                'TN_benar_tidak_muncul'    => $cm['tn'],
            ],
            'akurasi_persen'  => round($akurasi * 100, 2),
            'presisi_persen'  => round($presisi * 100, 2),
            'recall_persen'   => round($recall * 100, 2),
            'f1_score_persen' => round($f1 * 100, 2),
        ];
    }
}