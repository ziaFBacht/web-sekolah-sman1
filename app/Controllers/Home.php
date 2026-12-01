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
        // Ubah menjadi huruf kecil agar pencarian tidak case-sensitive
        $text = strtolower($text);
        $pattern = strtolower(trim($pattern));
        $n = strlen($text);
        $m = strlen($pattern);
        
        if ($m == 0) return true;
        if ($n < $m) return false;

        // Buat tabel Bad Character
        $badChar = array_fill(0, 256, -1);
        for ($i = 0; $i < $m; $i++) {
            $badChar[ord($pattern[$i])] = $i;
        }

        // Proses Pencarian
        $s = 0; // Pergeseran (Shift)
        while ($s <= ($n - $m)) {
            $j = $m - 1;

            // Pencocokan dari kanan ke kiri
            while ($j >= 0 && $pattern[$j] == $text[$s + $j]) {
                $j--;
            }

            // Jika pola ditemukan
            if ($j < 0) {
                return true; 
            } else {
                // Hitung pergeseran berdasarkan tabel Bad Character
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

        // Filter Kategori tetap dijalankan di level Database agar efisien
        if ($kategoriFilter) {
            $builder->where('berita.kategori', $kategoriFilter);
        }

        if ($keyword) {
            // SKENARIO 1: Ada pencarian. Tarik data dan saring dengan Boyer-Moore
            $semuaBerita = $builder->findAll();
            $beritaTersaring = [];

            foreach ($semuaBerita as $item) {
                // Cari kata kunci di Judul, Subteks, dan Konten (hapus tag HTML untuk konten)
                $matchJudul   = $this->boyerMooreSearch($item['judul'], $keyword);
                $matchSubteks = $this->boyerMooreSearch($item['subteks'], $keyword);
                $matchKonten  = $this->boyerMooreSearch(strip_tags($item['konten']), $keyword);

                if ($matchJudul || $matchSubteks || $matchKonten) {
                    $beritaTersaring[] = $item;
                }
            }

            // Paginasi Manual untuk data Array
            $perPage = 5;
            $page    = (int)($this->request->getGet('page') ?? 1);
            $offset  = ($page - 1) * $perPage;
            $total   = count($beritaTersaring);
            
            // Potong array sesuai halaman yang sedang aktif
            $berita = array_slice($beritaTersaring, $offset, $perPage);
            
            // Buat instance pager bawaan CI4 untuk hasil manual
            $pager = \Config\Services::pager();
            $pager->makeLinks($page, $perPage, $total, 'default_full');

        } else {
            // SKENARIO 2: Tidak ada pencarian. Gunakan Paginasi Database CI4 standar
            $berita = $builder->paginate(5);
            $pager  = $beritaModel->pager;
        }

        // Penghitungan Berita per Kategori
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
}