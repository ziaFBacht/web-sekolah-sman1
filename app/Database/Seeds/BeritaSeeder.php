<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class BeritaSeeder extends Seeder
{
    public function run()
    {
        $faker = \Faker\Factory::create('id_ID');
        $data = [];

        $bankData = [
            'Pendidikan' => [
                'judul' => [
                    'Sosialisasi Kurikulum Merdeka dan Asesmen Nasional Kelas %s',
                    'Workshop Peningkatan Literasi Digital bagi Guru dan Siswa %s',
                    'Pelaksanaan Try Out UTBK SNBT Gelombang %s Tahun Ajaran 2026/2027',
                    'Bimbingan Teknis Persiapan Olimpiade Sains Nasional Bidang %s',
                    'Seminar Motivasi Masuk Perguruan Tinggi Negeri Bersama Alumni %s',
                ],
                'variabel' => ['X', 'XI', 'XII', 'Matematika', 'Fisika', 'Kimia', 'Informatika', 'Ekonomi', 'Tahap I', 'Tahap II'],
                'inti' => [
                    'Kegiatan pembelajaran ini bertujuan memperkuat pemahaman konsep akademik serta melatih daya nalar kritis peserta didik menghadapi evaluasi akhir semester.',
                    'Para guru pembimbing memberikan pendalaman materi intensif serta simulasi pengerjaan soal berbasis komputer di laboratorium sekolah.',
                    'Program akademik ini diharapkan mampu meningkatkan kesiapan siswa dalam meraih nilai optimal dan lolos seleksi masuk perguruan tinggi impian.',
                ],
            ],
            'Prestasi' => [
                'judul' => [
                    'Tim %s SMAN 1 Semarang Raih Medali Emas Tingkat Nasional',
                    'Siswa Kelas %s Berhasil Menjuarai Lomba Karya Ilmiah Remaja',
                    'Kontingen %s Borong Piala pada Kejuaraan Pelajar Kota Semarang',
                    'Delegasi SMAN 1 Raih Juara 1 Debat Bahasa Inggris Tingkat Provinsi %s',
                    'Penghargaan Sekolah Adiwiyata dan Inovasi Riset Pelajar Bidang %s',
                ],
                'variabel' => ['Robotika', 'Basket', 'Paskibra', 'Karya Ilmiah', 'Paduan Suara', 'Jawa Tengah', 'XI MIPA', 'XII IPS', 'Teknologi Tepat Guna'],
                'inti' => [
                    'Prestasi membanggakan ini diraih berkat latihan rutin, kerja keras tim, serta dukungan penuh dari bapak ibu guru pembina ekstrakurikuler.',
                    'Kepala sekolah menyerahkan piagam penghargaan secara langsung saat apel pagi sebagai bentuk apresiasi atas dedikasi mengharumkan nama almamater.',
                    'Keberhasilan di ajang bergengsi ini menjadi motivasi bagi seluruh siswa untuk terus berkarya dan mengembangkan bakat masing-masing.',
                ],
            ],
            'Kegiatan' => [
                'judul' => [
                    'Peringatan Hari Pendidikan Nasional dan Pentas Seni Budaya %s',
                    'Pelaksanaan Latihan Dasar Kepemimpinan Siswa OSIS dan MPK %s',
                    'Bakti Sosial dan Donor Darah Rutin Bersama PMR Wira %s',
                    'Gelar Karya Proyek Penguatan Profil Pelajar Pancasila Tema %s',
                    'Upacara Bendera dan Deklarasi Sekolah Ramah Anak Angkatan %s',
                ],
                'variabel' => ['2026', 'Ganesha Muda', 'Kearifan Lokal', 'Kewirausahaan', 'Gaya Hidup Berkelanjutan', 'Semester Ganjil', 'Semester Genap'],
                'inti' => [
                    'Seluruh warga sekolah antusias berpartisipasi memeriahkan rangkaian acara yang berlangsung tertib di lapangan utama dan aula sekolah.',
                    'Melalui kegiatan kesiswaan ini, siswa dilatih menumbuhkan jiwa kepemimpinan, solidaritas sosial, serta kemampuan bekerja sama dalam tim.',
                    'Panitia OSIS memastikan seluruh agenda berjalan lancar sesuai jadwal dengan melibatkan perwakilan setiap kelas.',
                ],
            ],
            'Pengumuman' => [
                'judul' => [
                    'Jadwal Pengambilan Rapor Semester %s dan Libur Akhir Tahun',
                    'Informasi Daftar Ulang dan Verifikasi Berkas SPMB Jalur %s',
                    'Edaran Tata Tertib Pelaksanaan Penilaian Sumatif Akhir %s',
                    'Pemberitahuan Perubahan Jam Operasional Layanan Administrasi %s',
                    'Pengumuman Seleksi Beasiswa Prestasi dan Bantuan Pendidikan %s',
                ],
                'variabel' => ['Ganjil', 'Genap', 'Prestasi', 'Zonasi', 'Afirmasi', 'Tahun 2026', 'Bulan Desember', 'Kelas XII'],
                'inti' => [
                    'Dimohon kepada seluruh peserta didik dan orang tua wali murid untuk memperhatikan jadwal serta kelengkapan dokumen persyaratan yang telah ditetapkan.',
                    'Pelayanan administrasi tata usaha dibuka mulai pukul 07.30 hingga 14.00 WIB pada hari kerja di ruang sekretariat sekolah.',
                    'Apabila terdapat kendala teknis maupun pertanyaan lebih lanjut, silakan menghubungi wali kelas masing-masing.',
                ],
            ],
            'Artikel' => [
                'judul' => [
                    'Strategi Manajemen Waktu Belajar Efektif Menjelang Ujian %s',
                    'Peran Kecerdasan Buatan dan Etika Digital bagi Pelajar Era %s',
                    'Membangun Budaya Literasi Membaca di Lingkungan Sekolah %s',
                    'Tips Menjaga Kesehatan Mental dan Fokus Belajar Siswa %s',
                    'Pemanfaatan Sistem Informasi Web untuk Transparansi Publikasi %s',
                ],
                'variabel' => ['Modern', 'Digital', 'SMA', 'Generasi Z', 'Sekolah', 'Nasional', 'Mandiri'],
                'inti' => [
                    'Perkembangan teknologi informasi menuntut pelajar untuk mampu menyaring informasi secara bijak dan memanfaatkannya untuk pengembangan diri.',
                    'Kebiasaan mencatat poin penting dan berdiskusi aktif di kelas terbukti membantu meningkatkan daya ingat jangka panjang dibandingkan sistem belajar kebut semalam.',
                    'Lingkungan belajar yang kolaboratif antara guru, siswa, dan perpustakaan menjadi kunci utama lahirnya generasi yang adaptif dan inovatif.',
                ],
            ],
        ];

        $jumlahPerKategori = 20; // Total 5 kategori x 20 = 100 artikel

        foreach ($bankData as $kategori => $templat) {
            for ($i = 1; $i <= $jumlahPerKategori; $i++) {
                $polaJudul = $templat['judul'][array_rand($templat['judul'])];
                $variabel  = $templat['variabel'][array_rand($templat['variabel'])];
                $judul     = sprintf($polaJudul, $variabel) . " (#{$i})";
                $slug      = url_title($judul, '-', true) . '-' . uniqid();

                $paragraf1 = $templat['inti'][array_rand($templat['inti'])];
                $paragraf2 = $templat['inti'][array_rand($templat['inti'])];
                $lokasi    = $faker->randomElement(['Aula SMAN 1 Semarang', 'Lapangan Upacara', 'Laboratorium Komputer', 'Ruang Multimedia', 'Perpustakaan Sekolah']);
                $tanggalAcara = $faker->date('d F Y');

                $subteks = "Laporan resmi mengenai {$judul} yang diselenggarakan di {$lokasi} pada {$tanggalAcara}.";

                $konten = "
                    <p><strong>Semarang</strong> — {$paragraf1} Kegiatan ini bertempat di {$lokasi} pada tanggal {$tanggalAcara}.</p>
                    <h3>Rincian Pelaksanaan</h3>
                    <p>{$paragraf2}</p>
                    <ul>
                        <li>Lokasi pelaksanaan: {$lokasi}</li>
                        <li>Kategori publikasi: {$kategori}</li>
                        <li>Koordinator kegiatan: Tim Humas dan Kurikulum SMAN 1 Semarang</li>
                    </ul>
                    <p>Informasi resmi selengkapnya dapat dipantau secara berkala melalui portal berita sekolah.</p>
                ";

                $hariAcak = rand(1, 90);
                $tanggalDibuat = date('Y-m-d H:i:s', strtotime("-{$hariAcak} days"));

                $data[] = [
                    'judul'      => $judul,
                    'slug'       => $slug,
                    'kategori'   => $kategori,
                    'subteks'    => $subteks,
                    'konten'     => $konten,
                    'thumbnail'  => null,
                    'status'     => 'published',
                    'user_id'    => 1,
                    'created_at' => $tanggalDibuat,
                    'updated_at' => $tanggalDibuat,
                ];
            }
        }

        shuffle($data);
        $this->db->table('berita')->insertBatch($data);
    }
}