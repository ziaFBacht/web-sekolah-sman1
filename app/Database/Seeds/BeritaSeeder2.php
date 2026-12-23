<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class BeritaSeeder2 extends Seeder
{
    public function run()
    {
        // 100 berita bersumber dari postingan Instagram @sman1semarang
        // Format: [kategori, judul, kode_unik, subteks, konten, tanggal_dibuat]
        $sumber = [
            ['Pendidikan', 'In House Training Guru SMAN 1 Semarang Usung Tema Transformasi Guru Hebat', 'dg4tvfbexzz', 'Keluarga besar SMA Negeri 1 Semarang akan menyelenggarakan kegiatan In House Training bagi para pendidik dengan tema "Transformasi Guru Hebat melalui Kolaborasi dan Praktik Baik untuk...', '        <p>IN HOUSE TRAINING (IHT)<br>SMA Negeri 1 Semarang<br>Transformasi Guru Hebat melalui Kolaborasi dan Praktik Baik untuk Mewujudkan Pendidikan Bermutu</p>
        <p>Keluarga besar SMA Negeri 1 Semarang akan menyelenggarakan kegiatan In House Training bagi para pendidik dengan tema "Transformasi Guru Hebat melalui Kolaborasi dan Praktik Baik untuk Mewujudkan Pendidikan Bermutu".</p>
        <p>Hari/Tanggal: Senin-Selasa, 14-15 Desember 2026<br>Tempat: Aula Kecil SMA Negeri 1 Semarang</p>
        <p>Senin, 14 Desember 2026<br>Sesi 1: Bani Chajar, S.Pd., M.Pd. (Pengawas SMA Kota Semarang)<br>Sesi 2: Dr. Agung Prasetyo, S.Psi., M.Pd., CH., CHt. (Dosen PG PAUD UPGRIS)</p>
        <p>Selasa, 15 Desember 2026<br>Pemanfaatan Perpustakaan untuk Pembelajaran: Riswanto, S.S.Gr.<br>STEM untuk Semua Mata Pelajaran: Fanny Firman Syah, S.Pd.Gr.<br>Transformasi Pendidikan dan Profesionalisme Guru di Era Kecerdasan Artifisial: Dhidik Joko Purnomo, S.Pd., M.Pd.Gr.<br>Sekolah Inklusi: Tulus Wardoyo, S.Pd., M.Pd.Gr.<br>Guru Kreatif dengan Konten Digital: Annisa Linta P, S.Pd.Gr.</p>
        <p>Melalui kegiatan ini, diharapkan para guru semakin kolaboratif, inovatif, dan terus berbagi praktik baik demi layanan pembelajaran yang bermutu bagi peserta didik. Semangat belajar tanpa henti, Bapak dan Ibu Guru SMANSA!</p>
        <p>Prima dalam Prestasi, Santun dalam Perilaku.</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-12-13 14:09:14'],
            ['Pengumuman', 'Libur Semester Ganjil 21 Desember 2026 hingga 3 Januari 2027', 'dheh3b1x_qc', 'Semester ganjil sudah dilalui dengan penuh perjuangan. Kini saatnya SMANSA Family rehat sejenak dari rutinitas sekolah. Liburan Semester 21 Desember 2026 – 3 Januari 2027 Manfaatkan waktu...', '        <p>Semester ganjil sudah dilalui dengan penuh perjuangan. Kini saatnya SMANSA Family rehat sejenak dari rutinitas sekolah.</p>
        <p>Liburan Semester<br>21 Desember 2026 – 3 Januari 2027</p>
        <p>Manfaatkan waktu liburan untuk berkumpul bersama keluarga, menyalurkan hobi, atau sekadar beristirahat. Nikmati setiap detiknya, karena momen kecil ini bisa jadi yang paling dirindukan.</p>
        <p>Selamat berlibur, semoga kembali ke sekolah dengan semangat baru, dan jangan lupa jaga kesehatan serta keselamatan selama liburan ya!</p>
        <p>SMA Negeri 1 Semarang<br>Prima Dalam Prestasi, Santun Dalam Perilaku</p>
        <p>sman1-smg.sch.id<br>@sman1semarang<br>Official SMA 1 Semarang</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-12-18 08:03:37'],
            ['Kegiatan', 'Dewan Mengajar SMAN 1 Semarang Perkuat Koordinasi Pendidik', 'dgu94n5katx', 'Keluarga besar SMA Negeri 1 Semarang melaksanakan kegiatan Dewan Mengajar pada Senin, 7 Desember 2026. Kegiatan ini diikuti oleh jajaran pimpinan sekolah dan para pendidik sebagai ruang...', '        <p>Keluarga besar SMA Negeri 1 Semarang melaksanakan kegiatan Dewan Mengajar pada Senin, 7 Desember 2026. Kegiatan ini diikuti oleh jajaran pimpinan sekolah dan para pendidik sebagai ruang untuk berbagi informasi, memperkuat koordinasi, dan menyamakan langkah dalam mendukung kegiatan pembelajaran.</p>
        <p>Melalui kegiatan ini, diharapkan seluruh Bapak dan Ibu Guru semakin kompak, semangat, dan berkomitmen dalam memberikan layanan pendidikan terbaik bagi peserta didik. Terima kasih atas dedikasi dan pengabdian yang tak pernah surut.</p>
        <p>Semoga setiap ikhtiar dalam mendidik generasi muda senantiasa diberi kemudahan dan keberkahan. Aamiin.</p>
        <p>Prima dalam Prestasi, Santun dalam Perilaku.</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-12-09 23:05:08'],
            ['Prestasi', 'SMAN 1 Semarang Raih Penghargaan Evaluasi dan Apresiasi Kinerja Satuan Pendidikan Cabdin Wilayah II', 'dhc2cpomfmp', 'Dalam acara Evaluasi dan Apresiasi Kinerja Satuan Pendidikan Cabang Dinas Pendidikan Wilayah II Provinsi Jawa Tengah Tahun 2026 yang digelar di Semarang pada 17 Desember 2026, SMA Negeri 1...', '        <p>Dalam acara Evaluasi dan Apresiasi Kinerja Satuan Pendidikan Cabang Dinas Pendidikan Wilayah II Provinsi Jawa Tengah Tahun 2026 yang digelar di Semarang pada 17 Desember 2026, SMA Negeri 1 Semarang meraih:</p>
        <p>Terbaik 3 se-Cabdin II kategori Prestasi Siswa Terkurasi Tahun 2026</p>
        <p>Terbaik 10 SMA se-Indonesia kategori Prestasi Siswa Terkurasi versi Puspresnas 2026</p>
        <p>Capaian ini adalah buah kerja keras, dedikasi, dan kolaborasi seluruh siswa, guru, tenaga kependidikan, serta dukungan orang tua dan alumni. Semoga prestasi ini menjadi motivasi untuk terus berkarya dan meningkatkan mutu pendidikan.</p>
        <p>Terima kasih kepada Cabang Dinas Pendidikan Wilayah II atas apresiasinya. Mari terus melangkah, menjadi sekolah yang Prima Dalam Prestasi, Santun Dalam Perilaku!</p>
        <p>Sumber data peringkat: simt.kemendikdasmen.go.id/prestasi-sekolah</p>
        <p>sman1-smg.sch.id<br>@sman1semarang<br>Official SMA 1 Semarang</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-12-17 16:21:21'],
            ['Kegiatan', 'Perpustakaan Ankawijaya Hadirkan Area Baca Tematik Alam', 'dgu50cwebhc', 'Peresmian wajah baru Perpustakaan Ankawijaya SMAN 1 Semarang pagi ini terasa makin lengkap dengan apresiasi dan workshop bareng Duta Literasi. Semoga jadi ruang favorit baru untuk berteduh...', '        <p>Peresmian wajah baru Perpustakaan Ankawijaya SMAN 1 Semarang pagi ini terasa makin lengkap dengan apresiasi dan workshop bareng Duta Literasi. Semoga jadi ruang favorit baru untuk berteduh, berkreasi, dan melahirkan gagasan-gagasan segar!</p>
        <p>Yuk, mampir dan rasakan suasana baca yang lebih segar!</p>
        <p>Juru Kamera : Davina Eka (XI.12)<br>Editor &amp; Penulis : Fadhil Ghoniy (XI.10)</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-12-09 22:29:36'],
            ['Kegiatan', 'SMAN 1 Semarang Peringati Hari Antikorupsi Sedunia 2026 Lewat Bioskop Antikorupsi', 'dguif1ceovw', 'Keluarga besar SMA Negeri 1 Semarang turut memperingati Hari Antikorupsi Sedunia 2026 dengan tema "Berantas Korupsi untuk Negeri". Dalam rangkaian kegiatan Bioskop Antikorupsi yang...', '        <p>Keluarga besar SMA Negeri 1 Semarang turut memperingati Hari Antikorupsi Sedunia 2026 dengan tema "Berantas Korupsi untuk Negeri". Dalam rangkaian kegiatan Bioskop Antikorupsi yang berlangsung pada 8-9 Desember, perwakilan SMA Negeri 1 Semarang berkesempatan menerima cinderamata sebagai bentuk apresiasi atas partisipasi sekolah.</p>
        <p>Semangat antikorupsi perlu ditanamkan sejak dini. Dengan menjunjung tinggi kejujuran, tanggung jawab, kedisiplinan, dan keberanian untuk berkata benar, kita bisa menjadi generasi yang berintegritas serta membawa perubahan bagi bangsa.</p>
        <p>Mari mulai dari hal kecil: jujur dalam ujian, disiplin waktu, dan bertanggung jawab atas setiap tindakan. Karena Indonesia bersih dimulai dari diri kita.</p>
        <p>Prima dalam Prestasi, Santun dalam Perilaku.</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-12-09 19:05:49'],
            ['Pengumuman', 'Jadwal Penerimaan Rapor Semester Ganjil', 'dhclfbfxz1r', 'Penerimaan Rapor semester ini akan dilaksanakan pada: Jumat, 18 Desember 2026 Ruang kelas masing-masing Penerimaan rapor adalah ruang kolaborasi antara sekolah dan orang tua untuk...', '        <p>Penerimaan Rapor semester ini akan dilaksanakan pada:</p>
        <p>Jumat, 18 Desember 2026<br>Ruang kelas masing-masing</p>
        <p>Penerimaan rapor adalah ruang kolaborasi antara sekolah dan orang tua untuk mendampingi tumbuh kembang putra-putri kita. Kehadiran Ayah dan Bunda menjadi dukungan terbaik bagi langkah mereka selanjutnya.</p>
        <p>Yuk, hadir bersama dan dengarkan langsung perkembangan ananda dari wali kelas.</p>
        <p>SMA Negeri 1 Semarang<br>Prima Dalam Prestasi, Santun Dalam Perilaku</p>
        <p>sman1-smg.sch.id<br>@sman1semarang<br>Official SMA 1 Semarang</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-12-17 10:06:05'],
            ['Kegiatan', 'Selamat Hari Guru Nasional dari Keluarga Besar SMANSA', 'dgu3_kdesnx', 'Juru Kamera : Naufal Faiz (X.3) Penulis : Eloi Sinartha (XI.10)', '        <p>Juru Kamera : Naufal Faiz (X.3)<br>Penulis : Eloi Sinartha (XI.10)</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-12-09 22:13:39'],
            ['Kegiatan', 'SMAN 1 Semarang Gelar Deklarasi Sekolah Aman dan Nyaman', 'dggtfqphxu2', 'Keluarga besar SMA Negeri 1 Semarang menyelenggarakan Deklarasi Sekolah Aman dan Nyaman sebagai wujud komitmen bersama untuk menciptakan lingkungan belajar yang bebas dari kekerasan...', '        <p>Keluarga besar SMA Negeri 1 Semarang menyelenggarakan Deklarasi Sekolah Aman dan Nyaman sebagai wujud komitmen bersama untuk menciptakan lingkungan belajar yang bebas dari kekerasan, perundungan (bullying), dan diskriminasi.</p>
        <p>Sekolah yang aman dan nyaman adalah tanggung jawab kita semua: peserta didik, guru, tenaga kependidikan, orang tua, dan seluruh warga sekolah. Mari saling menghargai, saling menjaga, dan saling mendukung agar setiap individu dapat belajar, berkembang, dan berprestasi dengan tenang.</p>
        <p>Bersama kita wujudkan SMANSA yang ramah, inklusif, dan penuh kebersamaan. Berani bicara, berani peduli, dan berani menolak kekerasan.</p>
        <p>Prima dalam Prestasi, Santun dalam Perilaku.</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-12-04 10:13:48'],
            ['Kegiatan', 'SMAN 1 Semarang Peringati Hari Guru Nasional 2026: Guru Kuat, Indonesia Hebat', 'dgknynzbt2u', 'Keluarga besar SMA Negeri 1 Semarang mengucapkan Selamat Hari Guru Nasional kepada seluruh Bapak dan Ibu Guru. Terima kasih atas ilmu, keteladanan, kesabaran, dan ketulusan dalam mendidik...', '        <p>Keluarga besar SMA Negeri 1 Semarang mengucapkan Selamat Hari Guru Nasional kepada seluruh Bapak dan Ibu Guru.</p>
        <p>Terima kasih atas ilmu, keteladanan, kesabaran, dan ketulusan dalam mendidik serta membimbing peserta didik menjadi generasi yang berilmu, berkarakter, dan berprestasi. Dari kelas-kelas sederhana, tangan para pendidik menumbuhkan mimpi-mimpi besar bangsa.</p>
        <p>Semoga Bapak dan Ibu Guru senantiasa diberi kesehatan, keberkahan, dan kebahagiaan dalam setiap langkah pengabdian. Aamiin.</p>
        <p>Prima dalam Prestasi, Santun dalam Perilaku.</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-12-05 18:57:12'],
            ['Kegiatan', 'Dewan Mengajar SMAN 1 Semarang: Menyamakan Langkah Mendukung Pembelajaran', 'dgzshbpxrco', 'Keluarga besar SMA Negeri 1 Semarang melaksanakan kegiatan Dewan Mengajar pada Senin, 7 Desember 2026. Kegiatan ini diikuti oleh jajaran pimpinan sekolah dan para pendidik sebagai ruang...', '        <p>Keluarga besar SMA Negeri 1 Semarang melaksanakan kegiatan Dewan Mengajar pada Senin, 7 Desember 2026. Kegiatan ini diikuti oleh jajaran pimpinan sekolah dan para pendidik sebagai ruang untuk berbagi informasi, memperkuat koordinasi, dan menyamakan langkah dalam mendukung kegiatan pembelajaran.</p>
        <p>Melalui kegiatan ini, diharapkan seluruh Bapak dan Ibu Guru semakin kompak, semangat, dan berkomitmen dalam memberikan layanan pendidikan terbaik bagi peserta didik. Terima kasih atas dedikasi dan pengabdian yang tak pernah surut.</p>
        <p>Semoga setiap ikhtiar dalam mendidik generasi muda senantiasa diberi kemudahan dan keberkahan. Aamiin.</p>
        <p>Prima dalam Prestasi, Santun dalam Perilaku.</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-12-11 15:24:35'],
            ['Kegiatan', 'Momen Kegiatan ASAS Ganjil Hari Kelima', 'dgpynvwrayl', 'Pelaksanaan hari kelima Asesmen Sumatif Akhir Semester (ASAS) Semester Ganjil di SMA Negeri 1 Semarang berlangsung tertib dan kondusif. Para peserta didik tampak fokus dan...', '        <p>Pelaksanaan hari kelima Asesmen Sumatif Akhir Semester (ASAS) Semester Ganjil di SMA Negeri 1 Semarang berlangsung tertib dan kondusif. Para peserta didik tampak fokus dan bersungguh-sungguh mengerjakan soal, didampingi para pengawas yang bertugas dengan penuh tanggung jawab.</p>
        <p>Terima kasih kepada seluruh pengawas, panitia, dan pihak yang telah mendukung kelancaran kegiatan ini. Semoga seluruh peserta didik diberi kemudahan, ketenangan, dan hasil terbaik. Aamiin.</p>
        <p>Bagi Kelas X, hari ini menjadi hari terakhir ujian. Selamat atas perjuangannya, SMANSA! Bagi Kelas XI dan XII, tetap semangat dan jaga kesehatan hingga hari terakhir.</p>
        <p>Prima dalam Prestasi, Santun dalam Perilaku.</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-11-27 16:43:03'],
            ['Pengumuman', 'Jadwal Asesmen Sumatif Akhir Semester Ganjil Hari Kedelapan', 'dgzarpekfc2', 'Geser untuk melihat jadwal sesuai kelas: KELAS X Sesi 1 | 07.30–09.00 WIB: Bahasa Jawa Sesi 2 | 09.30–11.30 WIB: Fisika KELAS XI Sesi 1 | 07.00–09.00 WIB: Bahasa Jawa Sesi 2 | 09.30–11.30...', '        <p>Rabu, 2 Desember 2026<br>Ruang ujian masing-masing</p>
        <p>Geser untuk melihat jadwal sesuai kelas:</p>
        <p>KELAS X<br>Sesi 1 | 07.30–09.00 WIB: Bahasa Jawa<br>Sesi 2 | 09.30–11.30 WIB: Fisika</p>
        <p>KELAS XI<br>Sesi 1 | 07.00–09.00 WIB: Bahasa Jawa<br>Sesi 2 | 09.30–11.30 WIB:</p>
        <p>Fisika (On Sesi 01-03 &amp; 06-07)<br>Bahasa Jepang (On Sesi 11)<br>Off Sesi: 04-05, 08-10 &amp; 12</p>
        <p>KELAS XII<br>Sesi 1 | 07.00–09.00 WIB: Bahasa Jawa<br>Sesi 2 | 09.30–11.30 WIB:</p>
        <p>Fisika (On Sesi 01-02 &amp; 05-07)<br>Bahasa Jepang (On Sesi 08 &amp; 12)<br>Off Sesi: 03-04 &amp; 09-11</p>
        <p>Persiapkan diri dengan baik, datang tepat waktu, dan kerjakan dengan jujur. Semangat, SMANSA!</p>
        <p>Prestasi sejati diraih dengan usaha sendiri.</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-12-01 14:09:55'],
            ['Kegiatan', 'Pelantikan Pengurus OSIS SMAN 1 Semarang Periode 2026/2027', 'dgxgthsbxrb', 'Keluarga besar SMA Negeri 1 Semarang mengucapkan selamat atas dilantiknya Pengurus Organisasi Siswa Intra Sekolah (OSIS) Periode 2026/2027. Pelantikan ini menjadi awal perjalanan baru bagi...', '        <p>Keluarga besar SMA Negeri 1 Semarang mengucapkan selamat atas dilantiknya Pengurus Organisasi Siswa Intra Sekolah (OSIS) Periode 2026/2027.</p>
        <p>Pelantikan ini menjadi awal perjalanan baru bagi para pengurus dalam menjalankan amanah sebagai penggerak kegiatan dan teladan bagi seluruh peserta didik. Semoga seluruh pengurus dapat mengemban tugas dengan penuh tanggung jawab, kreatif, dan berintegritas, serta mampu membawa SMANSA semakin prima dalam prestasi dan santun dalam perilaku.</p>
        <p>Terima kasih kepada pengurus periode sebelumnya atas dedikasi dan kontribusinya. Selamat bertugas, semoga selalu diberi kemudahan, kekuatan, dan keberkahan dalam setiap langkah pengabdian. Aamiin.</p>
        <p>Prima dalam Prestasi, Santun dalam Perilaku.</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-11-30 20:27:57'],
            ['Kegiatan', 'Pelantikan Pengurus MPK SMAN 1 Semarang Periode 2026/2027', 'dgsejorrg-4', 'Keluarga besar SMA Negeri 1 Semarang mengucapkan selamat atas dilantiknya Pengurus Majelis Perwakilan Kelas (MPK) Periode 2026/2027. Pelantikan ini menjadi awal perjalanan baru bagi para...', '        <p>Keluarga besar SMA Negeri 1 Semarang mengucapkan selamat atas dilantiknya Pengurus Majelis Perwakilan Kelas (MPK) Periode 2026/2027.</p>
        <p>Pelantikan ini menjadi awal perjalanan baru bagi para pengurus dalam menjalankan amanah sebagai penyalur aspirasi dan penggerak kegiatan peserta didik. Semoga seluruh pengurus dapat mengemban tugas dengan penuh tanggung jawab, jujur, dan berintegritas, serta menjadi teladan bagi seluruh warga sekolah.</p>
        <p>Terima kasih kepada pengurus periode sebelumnya atas dedikasi dan kontribusinya. Selamat bertugas, semoga selalu diberi kemudahan, kekuatan, dan keberkahan dalam setiap langkah pengabdian. Aamiin.</p>
        <p>Prima dalam Prestasi, Santun dalam Perilaku.</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-11-28 17:52:40'],
            ['Kegiatan', 'Momen Kegiatan ASAS Ganjil Hari Kedelapan', 'dgbhpzqx8_x', 'Hari ke-8 Asesmen Sumatif Akhir Semester Ganjil berjalan dengan tertib dan penuh semangat. Para peserta didik mengerjakan soal dengan tenang, fokus, dan jujur di ruang ujian masing-masing....', '        <p>Hari ke-8 Asesmen Sumatif Akhir Semester Ganjil berjalan dengan tertib dan penuh semangat. Para peserta didik mengerjakan soal dengan tenang, fokus, dan jujur di ruang ujian masing-masing.</p>
        <p>Kejujuran dan kerja keras adalah bekal terbaik. Semoga setiap usaha membuahkan hasil yang membanggakan!</p>
        <p>Semangat terus, SMANSA! Tinggal sedikit lagi, tetap jaga kesehatan dan istirahat yang cukup.</p>
        <p>Prima dalam Prestasi, Santun dalam Perilaku</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-12-02 09:52:55'],
            ['Pengumuman', 'Jadwal Asesmen Sumatif Akhir Semester Ganjil Hari Keenam', 'dgpw30hj6du', 'Keluarga besar SMA Negeri 1 Semarang menginformasikan jadwal pelaksanaan Asesmen Sumatif Akhir Semester (ASAS) Semester Ganjil hari keenam bagi seluruh peserta didik Kelas X, XI, dan XII....', '        <p>Keluarga besar SMA Negeri 1 Semarang menginformasikan jadwal pelaksanaan Asesmen Sumatif Akhir Semester (ASAS) Semester Ganjil hari keenam bagi seluruh peserta didik Kelas X, XI, dan XII.</p>
        <p>Hari/Tanggal: Senin, 30 November 2026<br>Tempat: Ruang ujian masing-masing</p>
        <p>KELAS X<br>Sesi 1 | 07.30-09.00 WIB: Sejarah<br>Sesi 2 | 09.30-11.30 WIB: Matematika<br>Sesi 3 | 12.30-14.00 WIB: Geografi</p>
        <p>KELAS XI<br>Sesi 1 | 07.30-09.00 WIB: Sejarah<br>Sesi 2 | 09.30-11.30 WIB: Matematika<br>Sesi 3 | 12.30-14.30 WIB: Geografi (On Sesi: ruang 08-09 dan 12)<br>Off Sesi: ruang 01-07 dan 10-11</p>
        <p>KELAS XII<br>Sesi 1 | 07.30-09.00 WIB: Sejarah<br>Sesi 2 | 09.30-11.30 WIB: Matematika<br>Sesi 3 | 12.30-14.30 WIB: Geografi (On Sesi: ruang 10-12)<br>Off Sesi: ruang 01-09</p>
        <p>Hadirlah tepat waktu, kerjakan dengan jujur, tenang, dan percaya diri. Karena Sesi 3 berlangsung siang hari, pastikan tetap menjaga kesehatan dan sudah berada di sekolah sebelum ujian dimulai. Semoga seluruh peserta didik diberi kemudahan dan kelancaran. Aamiin.</p>
        <p>"Prestasi Sejati Diraih Dengan Usaha Sendiri."</p>
        <p>Prima dalam Prestasi, Santun dalam Perilaku.</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-11-27 20:14:58'],
            ['Kegiatan', 'Momen Kegiatan ASAS Ganjil Hari Ketujuh', 'dgzy4sjxrse', 'Pelaksanaan hari ketujuh Asesmen Sumatif Akhir Semester (ASAS) Semester Ganjil di SMA Negeri 1 Semarang berlangsung tertib dan kondusif. Para peserta didik tampak fokus dan...', '        <p>Pelaksanaan hari ketujuh Asesmen Sumatif Akhir Semester (ASAS) Semester Ganjil di SMA Negeri 1 Semarang berlangsung tertib dan kondusif. Para peserta didik tampak fokus dan bersungguh-sungguh mengerjakan soal, didampingi para pengawas yang bertugas dengan penuh tanggung jawab.</p>
        <p>Terima kasih kepada seluruh pengawas, panitia, dan pihak yang telah mendukung kelancaran kegiatan ini. Semoga seluruh peserta didik diberi kemudahan, ketenangan, dan hasil terbaik. Aamiin.</p>
        <p>Satu hari lagi, SMANSA! Tetap semangat, jaga kesehatan, dan berikan yang terbaik di hari terakhir ujian besok.</p>
        <p>Prima dalam Prestasi, Santun dalam Perilaku.</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-12-01 13:57:46'],
            ['Artikel', 'Kenangan Alumni untuk Bapak dan Ibu Guru SMANSA', 'dgnkimmx3do', 'dari angkatan ‘89 sampai ‘26, dari Semarang hingga Kanada—ternyata cerita kita semua bermuara pada rasa terima kasih yang sama. lewat video ini, Ibu @hastry_forensik Ibu @atriesweet serta...', '        <p>dari angkatan ‘89 sampai ‘26, dari Semarang hingga Kanada—ternyata cerita kita semua bermuara pada rasa terima kasih yang sama. lewat video ini, Ibu @hastry_forensik Ibu @atriesweet serta Kak @violeenaisha @daffa_rizk dan @dibarhsn berbagi kisah hangat tentang kenangan mereka bersama Bapak/Ibu Guru saat di SMANSA</p>
        <p>terima kasih Ibu dan Bapak Guru SMAN 1 Semarang, telah menjadi rumah kedua sekaligus penunjuk arah bagi mimpi-mimpi kami. teruslah menyala dan menginspirasi!</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-11-26 23:48:54'],
            ['Pengumuman', 'Jadwal Asesmen Sumatif Akhir Semester Ganjil Hari Ketujuh', 'dgwfpbokaqi', 'Keluarga besar SMA Negeri 1 Semarang menginformasikan jadwal pelaksanaan Asesmen Sumatif Akhir Semester (ASAS) Semester Ganjil hari ketujuh bagi seluruh peserta didik Kelas X, XI, dan XII....', '        <p>Keluarga besar SMA Negeri 1 Semarang menginformasikan jadwal pelaksanaan Asesmen Sumatif Akhir Semester (ASAS) Semester Ganjil hari ketujuh bagi seluruh peserta didik Kelas X, XI, dan XII.</p>
        <p>Hari/Tanggal: Selasa, 1 Desember 2026<br>Tempat: Ruang ujian masing-masing</p>
        <p>KELAS X<br>Sesi 1 | 07.30-09.00 WIB: Seni Tari<br>Sesi 2 | 09.30-11.00 WIB: Sosiologi</p>
        <p>KELAS XI<br>Sesi 1 | 07.30-09.00 WIB: Seni Musik<br>Sesi 3 | 09.30-11.30 WIB: Sosiologi (On Sesi: ruang 06-11)<br>Off Sesi: ruang 01-05 dan 12</p>
        <p>KELAS XII<br>Sesi 1 | 07.30-09.00 WIB: Seni Rupa<br>Sesi 3 | 09.30-11.30 WIB: Sosiologi (On Sesi: ruang 03, 05, dan 08-12)<br>Off Sesi: ruang 01-02, 04, dan 06-07</p>
        <p>Hadirlah tepat waktu, kerjakan dengan jujur, tenang, dan percaya diri. Besok, 2 Desember 2026, adalah hari terakhir ujian, jadi tetap semangat dan jaga kesehatan. Semoga seluruh peserta didik diberi kemudahan dan kelancaran. Aamiin.</p>
        <p>"Prestasi Sejati Diraih Dengan Usaha Sendiri."</p>
        <p>Prima dalam Prestasi, Santun dalam Perilaku.</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-11-30 10:59:08'],
            ['Kegiatan', 'Classmeeting SMAN 1 Semarang 14-16 Desember 2026 Hadirkan Ekor Naga hingga Esport', 'dg6ioziepe0', '"Kau bilang cinta padaku, aku bilang Classmeeting dulu!" Waktunya seru-seruan bareng! Keluarga besar SMA Negeri 1 Semarang mengucapkan Selamat Menempuh Classmeeting yang akan berlangsung...', '        <p>"Kau bilang cinta padaku, aku bilang Classmeeting dulu!"</p>
        <p>Waktunya seru-seruan bareng! Keluarga besar SMA Negeri 1 Semarang mengucapkan Selamat Menempuh Classmeeting yang akan berlangsung pada:</p>
        <p>Senin-Rabu, 14-16 Desember 2026</p>
        <p>Berbagai perlombaan siap memeriahkan suasana:<br>Ekor Naga<br>Estafet Sarung<br>Futsal<br>Esport</p>
        <p>Classmeeting bukan hanya soal menang atau kalah, tetapi tentang kekompakan, sportivitas, dan kebersamaan antarkelas. Dukung kelasmu, hargai lawanmu, dan jadikan setiap momen sebagai kenangan terbaik di akhir semester.</p>
        <p>Selamat bertanding, SMANSA! Berikan yang terbaik dan tetap semangat!</p>
        <p>Prima dalam Prestasi, Santun dalam Perilaku.</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-12-14 07:10:41'],
            ['Kegiatan', 'SMAN 1 Semarang Peringati HUT ke-55 KORPRI', 'dguaiuwx077', '"55 Tahun KORPRI Bergerak, Berkarya, Wujudkan Asta Cita" Keluarga besar SMA Negeri 1 Semarang mengucapkan Selamat Hari KORPRI ke-55 kepada seluruh anggota KORPRI, khususnya Bapak dan Ibu...', '        <p>"55 Tahun KORPRI Bergerak, Berkarya, Wujudkan Asta Cita"</p>
        <p>Keluarga besar SMA Negeri 1 Semarang mengucapkan Selamat Hari KORPRI ke-55 kepada seluruh anggota KORPRI, khususnya Bapak dan Ibu Guru serta tenaga kependidikan SMA Negeri 1 Semarang.</p>
        <p>Terima kasih atas dedikasi, integritas, dan pengabdian dalam melayani masyarakat dan mencerdaskan kehidupan bangsa. Semoga KORPRI semakin solid, profesional, dan bermanfaat bagi bangsa dan negara.</p>
        <p>Semoga Bapak dan Ibu senantiasa diberi kesehatan, keberkahan, dan kemudahan dalam setiap langkah pengabdian. Aamiin.</p>
        <p>Prima dalam Prestasi, Santun dalam Perilaku.</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-11-29 15:36:05'],
            ['Kegiatan', 'Selamat Hari Guru Nasional 25 November 2026', 'dgicvlqpixb', '"Bangsa yang kuat tidak dibangun oleh gedung-gedung tinggi, melainkan oleh guru-guru yang tulus membentuk generasi berkarakter." Keluarga besar SMA Negeri 1 Semarang mengucapkan Selamat...', '        <p>"Bangsa yang kuat tidak dibangun oleh gedung-gedung tinggi, melainkan oleh guru-guru yang tulus membentuk generasi berkarakter."</p>
        <p>Keluarga besar SMA Negeri 1 Semarang mengucapkan Selamat Hari Guru Nasional kepada seluruh Bapak dan Ibu Guru. Terima kasih atas ilmu, keteladanan, kesabaran, dan ketulusan dalam mendidik serta membimbing peserta didik menjadi generasi yang berilmu, berkarakter, dan berprestasi.</p>
        <p>Jasa Bapak dan Ibu Guru tidak akan pernah terlupakan. Dari tangan para pendidik yang tulus, lahir generasi yang akan membawa Indonesia menuju masa depan yang gemilang.</p>
        <p>Semoga Bapak dan Ibu Guru senantiasa diberi kesehatan, keberkahan, dan kebahagiaan dalam setiap langkah pengabdian. Aamiin.</p>
        <p>Prima dalam Prestasi, Santun dalam Perilaku.</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-11-24 20:13:43'],
            ['Pengumuman', 'Jadwal Asesmen Sumatif Akhir Semester Ganjil Hari Keempat', 'dglulolcciv', 'Keluarga besar SMA Negeri 1 Semarang menginformasikan jadwal pelaksanaan Asesmen Sumatif Akhir Semester (ASAS) Semester Ganjil hari keempat bagi seluruh peserta didik Kelas X, XI, dan XII....', '        <p>Keluarga besar SMA Negeri 1 Semarang menginformasikan jadwal pelaksanaan Asesmen Sumatif Akhir Semester (ASAS) Semester Ganjil hari keempat bagi seluruh peserta didik Kelas X, XI, dan XII.</p>
        <p>Hari/Tanggal: Kamis, 26 November 2026<br>Tempat: Ruang ujian masing-masing</p>
        <p>KELAS X<br>Sesi 1 | 07.00-09.00 WIB: Off Sesi<br>Sesi 2 | 10.00-12.00 WIB: Bahasa Inggris<br>Sesi 3 | 13.00-15.00 WIB: Kimia</p>
        <p>KELAS XI<br>Sesi 1 | 07.00-09.00 WIB: ABM<br>Sesi 2 | 10.00-12.00 WIB: Bahasa Inggris<br>Sesi 3 | 13.00-15.00 WIB:</p>
        <p>Kimia (On Sesi: ruang 01-05)<br>Bahasa Inggris TL (On Sesi: ruang 09-10)<br>Off Sesi: ruang 06-08 dan 11-12</p>
        <p>KELAS XII<br>Sesi 1 | 07.00-09.00 WIB: Off Sesi<br>Sesi 2 | 10.00-12.00 WIB: Bahasa Inggris<br>Sesi 3 | 13.00-15.00 WIB:</p>
        <p>Kimia (On Sesi: ruang 01-06)<br>Bahasa Inggris TL (On Sesi: ruang 11)<br>Off Sesi: ruang 07-10 dan 12</p>
        <p>Hadirlah tepat waktu, kerjakan dengan jujur, tenang, dan percaya diri. Karena Sesi 3 berlangsung siang hari, pastikan tetap menjaga kesehatan dan sudah berada di sekolah sebelum ujian dimulai. Semoga seluruh peserta didik diberi kemudahan dan kelancaran. Aamiin.</p>
        <p>"Prestasi Sejati Diraih Dengan Usaha Sendiri."</p>
        <p>Prima dalam Prestasi, Santun dalam Perilaku.</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-11-26 06:38:03'],
            ['Kegiatan', 'Dirgahayu KORPRI ke-55: Bergerak, Berkarya, Wujudkan Asta Cita', 'dgch8psrszg', '"55 Tahun KORPRI Bergerak, Berkarya, Wujudkan Asta Cita" Keluarga Besar SMA Negeri 1 Semarang mengucapkan Selamat Hari Ulang Tahun ke-55 Korps Pegawai Republik Indonesia (KORPRI). Terima...', '        <p>"55 Tahun KORPRI Bergerak, Berkarya, Wujudkan Asta Cita"</p>
        <p>Keluarga Besar SMA Negeri 1 Semarang mengucapkan Selamat Hari Ulang Tahun ke-55 Korps Pegawai Republik Indonesia (KORPRI).</p>
        <p>Terima kasih kepada seluruh bapak dan ibu guru serta tenaga kependidikan yang terus bergerak dan berkarya dengan dedikasi, integritas, dan profesionalisme untuk mencerdaskan kehidupan bangsa. Semoga KORPRI semakin solid, adaptif, dan memberi manfaat nyata bagi masyarakat.</p>
        <p>Prima dalam Prestasi, Santun dalam Perilaku</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-12-02 19:17:15'],
            ['Pengumuman', 'Jadwal Asesmen Sumatif Akhir Semester Ganjil Hari Kedua', 'dgfkdr1kqvq', 'Keluarga besar SMA Negeri 1 Semarang menginformasikan jadwal pelaksanaan Asesmen Sumatif Akhir Semester (ASAS) Semester Ganjil hari kedua bagi seluruh peserta didik Kelas X, XI, dan XII....', '        <p>Keluarga besar SMA Negeri 1 Semarang menginformasikan jadwal pelaksanaan Asesmen Sumatif Akhir Semester (ASAS) Semester Ganjil hari kedua bagi seluruh peserta didik Kelas X, XI, dan XII.</p>
        <p>Hari/Tanggal: Selasa, 24 November 2026<br>Tempat: Ruang ujian masing-masing</p>
        <p>KELAS X<br>Sesi 1 | 07.30-09.00 WIB: Pendidikan Pancasila<br>Sesi 2 | 09.30-11.00 WIB: Koding &amp; KKA</p>
        <p>KELAS XI<br>Sesi 1 | 07.30-09.00 WIB: Pendidikan Pancasila<br>Sesi 3 | 09.30-11.30 WIB: Matematika Lanjut<br>On Sesi: ruang 01-08 dan 11-12<br>Off Sesi: ruang 09-10</p>
        <p>KELAS XII<br>Sesi 1 | 07.30-09.00 WIB: Pendidikan Pancasila<br>Sesi 3 | 09.30-11.30 WIB: Matematika Lanjut<br>On Sesi: ruang 01-07 dan 09<br>Off Sesi: ruang 08 dan 10-12</p>
        <p>Hadirlah tepat waktu, kerjakan dengan jujur, tenang, dan percaya diri. Semoga seluruh peserta didik diberi kemudahan dan kelancaran. Aamiin.</p>
        <p>"Prestasi Sejati Diraih Dengan Usaha Sendiri."</p>
        <p>Prima dalam Prestasi, Santun dalam Perilaku.</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-11-23 17:23:24'],
            ['Kegiatan', 'Momen Kegiatan ASAS Ganjil Hari Kedua', 'dghhcszxi62', 'Pelaksanaan hari kedua Asesmen Sumatif Akhir Semester (ASAS) Semester Ganjil di SMA Negeri 1 Semarang berjalan dengan tertib dan lancar. Para peserta didik tampak fokus dan...', '        <p>Pelaksanaan hari kedua Asesmen Sumatif Akhir Semester (ASAS) Semester Ganjil di SMA Negeri 1 Semarang berjalan dengan tertib dan lancar. Para peserta didik tampak fokus dan bersungguh-sungguh mengerjakan soal, didampingi para pengawas yang bertugas dengan penuh tanggung jawab.</p>
        <p>Terima kasih kepada seluruh pengawas, panitia, dan pihak yang telah mendukung kelancaran kegiatan ini. Semoga seluruh peserta didik diberi kemudahan, ketenangan, dan hasil terbaik. Aamiin.</p>
        <p>Tetap semangat, SMANSA! Jaga kesehatan, istirahat yang cukup, dan persiapkan diri untuk hari berikutnya.</p>
        <p>Prima dalam Prestasi, Santun dalam Perilaku.</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-11-24 11:39:07'],
            ['Kegiatan', 'Momen Kegiatan ASAS Ganjil Hari Keempat', 'dgm11hdvgc9', 'Pelaksanaan hari keempat Asesmen Sumatif Akhir Semester (ASAS) Semester Ganjil di SMA Negeri 1 Semarang berlangsung tertib dan kondusif. Para peserta didik tampak fokus dan...', '        <p>Pelaksanaan hari keempat Asesmen Sumatif Akhir Semester (ASAS) Semester Ganjil di SMA Negeri 1 Semarang berlangsung tertib dan kondusif. Para peserta didik tampak fokus dan bersungguh-sungguh mengerjakan soal, didampingi para pengawas yang bertugas dengan penuh tanggung jawab.</p>
        <p>Terima kasih kepada seluruh pengawas, panitia, dan pihak yang telah mendukung kelancaran kegiatan ini. Semoga seluruh peserta didik diberi kemudahan, ketenangan, dan hasil terbaik. Aamiin.</p>
        <p>Tetap semangat, SMANSA! Jaga kesehatan, istirahat yang cukup, dan persiapkan diri untuk hari-hari berikutnya.</p>
        <p>Prima dalam Prestasi, Santun dalam Perilaku.</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-11-26 17:00:37'],
            ['Kegiatan', 'Momen Kegiatan ASAS Ganjil Hari Pertama', 'dghhsm3xisk', 'Suasana hari pertama Asesmen Sumatif Akhir Semester (ASAS) Semester Ganjil di SMA Negeri 1 Semarang berlangsung tertib, tenang, dan penuh kesungguhan. Para peserta didik mengerjakan soal...', '        <p>Suasana hari pertama Asesmen Sumatif Akhir Semester (ASAS) Semester Ganjil di SMA Negeri 1 Semarang berlangsung tertib, tenang, dan penuh kesungguhan. Para peserta didik mengerjakan soal dengan fokus dan jujur di ruang ujian masing-masing.</p>
        <p>Terima kasih kepada seluruh pengawas, panitia, dan pihak yang telah mendukung kelancaran pelaksanaan ASAS. Semoga seluruh peserta didik diberi kemudahan dan kelancaran hingga hari terakhir ujian. Aamiin.</p>
        <p>Tetap semangat, SMANSA! Kerjakan dengan jujur, tenang, dan percaya diri.</p>
        <p>Prima dalam Prestasi, Santun dalam Perilaku.</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-11-24 11:37:45'],
            ['Pengumuman', 'Jadwal Asesmen Sumatif Akhir Semester Ganjil Hari Pertama', 'dgehmkuevly', 'Keluarga besar SMA Negeri 1 Semarang menginformasikan jadwal pelaksanaan Asesmen Sumatif Akhir Semester (ASAS) Semester Ganjil hari pertama bagi seluruh peserta didik Kelas X, XI, dan XII....', '        <p>Keluarga besar SMA Negeri 1 Semarang menginformasikan jadwal pelaksanaan Asesmen Sumatif Akhir Semester (ASAS) Semester Ganjil hari pertama bagi seluruh peserta didik Kelas X, XI, dan XII.</p>
        <p>Hari/Tanggal: Senin, 23 November 2026<br>Tempat: Ruang ujian masing-masing</p>
        <p>KELAS X<br>Sesi 1 | 07.30-09.00 WIB: Pendidikan Agama<br>Sesi 2 | 09.30-11.30 WIB: Biologi</p>
        <p>KELAS XI<br>Sesi 1 | 07.30-09.00 WIB: Pendidikan Agama<br>Sesi 2 | 09.30-11.30 WIB: Biologi<br>On Sesi: ruang 01-05<br>Off Sesi: ruang 06-12</p>
        <p>KELAS XII<br>Sesi 1 | 07.30-09.00 WIB: Pendidikan Agama<br>Sesi 2 | 09.30-11.30 WIB: Biologi<br>On Sesi: ruang 01-04<br>Off Sesi: ruang 05-07 dan 10-12</p>
        <p>Hadirlah tepat waktu, persiapkan diri dengan baik, dan kerjakan dengan jujur, tenang, serta percaya diri. Semoga seluruh peserta didik diberi kemudahan dan kelancaran. Aamiin.</p>
        <p>Prima dalam Prestasi, Santun dalam Perilaku.</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-11-23 07:42:39'],
            ['Pengumuman', 'Jadwal Asesmen Sumatif Akhir Semester Ganjil Hari Ketiga', 'dghel0kkcvq', 'Keluarga besar SMA Negeri 1 Semarang menginformasikan jadwal pelaksanaan Asesmen Sumatif Akhir Semester (ASAS) Semester Ganjil hari ketiga bagi seluruh peserta didik Kelas X, XI, dan XII....', '        <p>Keluarga besar SMA Negeri 1 Semarang menginformasikan jadwal pelaksanaan Asesmen Sumatif Akhir Semester (ASAS) Semester Ganjil hari ketiga bagi seluruh peserta didik Kelas X, XI, dan XII.</p>
        <p>Hari/Tanggal: Rabu, 25 November 2026<br>Tempat: Ruang ujian masing-masing</p>
        <p>KELAS X<br>Sesi 1 | 07.30-09.00 WIB: Informatika<br>Sesi 2 | 09.30-11.30 WIB: Bahasa Indonesia</p>
        <p>KELAS XI<br>Sesi 1 | 07.30-09.00 WIB: PKWU<br>Sesi 2 | 07.30-11.30 WIB: Bahasa Indonesia<br>Sesi 3 | 12.30-14.30 WIB: Informatika<br>On Sesi: ruang 06-07 dan 10, 12<br>Off Sesi: ruang 01-05, 08-09, dan 11</p>
        <p>KELAS XII<br>Sesi 1 | 07.30-09.00 WIB: PKWU<br>Sesi 2 | 07.30-11.30 WIB: Bahasa Indonesia<br>Sesi 3 | 12.30-14.30 WIB: Informatika<br>On Sesi: ruang 06-08 dan 10<br>Off Sesi: ruang 01-05, 09, dan 11-12</p>
        <p>Hadirlah tepat waktu, kerjakan dengan jujur, tenang, dan percaya diri. Semoga seluruh peserta didik diberi kemudahan dan kelancaran. Aamiin.</p>
        <p>"Prestasi Sejati Diraih Dengan Usaha Sendiri."</p>
        <p>Prima dalam Prestasi, Santun dalam Perilaku.</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-11-24 14:57:45'],
            ['Pengumuman', 'Jadwal Asesmen Sumatif Akhir Semester Ganjil Hari Kelima', 'dgm19ylj2pz', 'Keluarga besar SMA Negeri 1 Semarang menginformasikan jadwal pelaksanaan Asesmen Sumatif Akhir Semester (ASAS) Semester Ganjil hari kelima bagi seluruh peserta didik Kelas X, XI, dan XII....', '        <p>Keluarga besar SMA Negeri 1 Semarang menginformasikan jadwal pelaksanaan Asesmen Sumatif Akhir Semester (ASAS) Semester Ganjil hari kelima bagi seluruh peserta didik Kelas X, XI, dan XII.</p>
        <p>Hari/Tanggal: Jumat, 27 November 2026<br>Tempat: Ruang ujian masing-masing</p>
        <p>KELAS X<br>Sesi 1 | 07.00-08.30 WIB: PJOK<br>Sesi 2 | 09.00-10.30 WIB: Ekonomi</p>
        <p>KELAS XI<br>Sesi 1 | 07.00-09.00 WIB: PJOK<br>Sesi 3 | 09.00-11.00 WIB: Ekonomi (On Sesi: ruang 04-05 dan 08-12)<br>Off Sesi: ruang 01-03 dan 06-07</p>
        <p>KELAS XII<br>Sesi 1 | 07.00-09.00 WIB: PJOK<br>Sesi 3 | 09.00-11.00 WIB: Ekonomi (On Sesi: ruang 04, 07, dan 09-12)<br>Off Sesi: ruang 01-03, 05-06, dan 08</p>
        <p>Hadirlah tepat waktu, kerjakan dengan jujur, tenang, dan percaya diri. Semoga seluruh peserta didik diberi kemudahan dan kelancaran. Aamiin.</p>
        <p>"Prestasi Sejati Diraih Dengan Usaha Sendiri."</p>
        <p>Prima dalam Prestasi, Santun dalam Perilaku.</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-11-26 17:01:45'],
            ['Kegiatan', 'Momen Kegiatan ASAS Ganjil Hari Ketiga', 'dgkdib8x30h', 'Pelaksanaan hari ketiga Asesmen Sumatif Akhir Semester (ASAS) Semester Ganjil di SMA Negeri 1 Semarang berlangsung tertib dan kondusif. Para peserta didik tampak tenang dan...', '        <p>Pelaksanaan hari ketiga Asesmen Sumatif Akhir Semester (ASAS) Semester Ganjil di SMA Negeri 1 Semarang berlangsung tertib dan kondusif. Para peserta didik tampak tenang dan bersungguh-sungguh mengerjakan soal, didampingi para pengawas yang bertugas dengan penuh tanggung jawab.</p>
        <p>Terima kasih kepada seluruh pengawas, panitia, dan pihak yang telah mendukung kelancaran kegiatan ini. Semoga seluruh peserta didik diberi kemudahan, ketenangan, dan hasil terbaik. Aamiin.</p>
        <p>Tetap semangat, SMANSA! Jaga kesehatan, istirahat yang cukup, dan persiapkan diri untuk hari-hari berikutnya.</p>
        <p>Prima dalam Prestasi, Santun dalam Perilaku.</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-11-25 15:02:41'],
            ['Kegiatan', 'Sarasehan Guru dan Karyawan SMAN 1 Semarang Peringati Hari Santri 2026', 'de0wtmzoleq', '“Satu Hati, Satu Misi: Sinergi Guru Hebat Menuju Terbentuknya Generasi Berintegritas” Dalam rangka memperingati Hari Santri 2026, keluarga besar SMA Negeri 1 Semarang mengadakan Sarasehan...', '        <p>“Satu Hati, Satu Misi: Sinergi Guru Hebat Menuju Terbentuknya Generasi Berintegritas”</p>
        <p>Dalam rangka memperingati Hari Santri 2026, keluarga besar SMA Negeri 1 Semarang mengadakan Sarasehan Guru dan Karyawan. Kegiatan ini menjadi ruang untuk mempererat kebersamaan, memperkuat sinergi, dan menyatukan langkah dalam mencetak generasi yang berintegritas.</p>
        <p>Hari/Tanggal: Jumat, 23 Oktober 2026<br>Waktu: 12.30 WIB – selesai<br>Tempat: Aula Kecil SMA Negeri 1 Semarang<br>Narasumber: KH Dr. Fahrurrozi, M.Ag.</p>
        <p>Mari hadir dan ikuti kegiatan ini dengan penuh semangat kebersamaan. Semoga memberi manfaat dan keberkahan bagi seluruh keluarga besar SMA Negeri 1 Semarang. Aamiin.</p>
        <p>Prima dalam Prestasi, Santun dalam Perilaku.</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-10-23 08:11:58'],
            ['Kegiatan', 'SMAN 1 Semarang Peringati Hari Sumpah Pemuda 28 Oktober 2026', 'dfbgzvirgld', 'Hari ini kita mengenang semangat para pemuda yang pada 1928 berikrar satu tanah air, satu bangsa, dan satu bahasa. Semangat itu terus hidup di setiap langkah generasi muda masa kini. Di SMA...', '        <p>Hari ini kita mengenang semangat para pemuda yang pada 1928 berikrar satu tanah air, satu bangsa, dan satu bahasa. Semangat itu terus hidup di setiap langkah generasi muda masa kini.</p>
        <p>Di SMA Negeri 1 Semarang, semangat itu tampak lewat prestasi yang diraih putra-putri terbaik kita, baik di bidang akademik, seni, olahraga, maupun jurnalistik. Setiap piala, medali, dan penghargaan adalah bukti kerja keras, ketekunan, dan keberanian untuk bermimpi.</p>
        <p>Jadilah pemuda yang berani bermimpi, tekun berusaha, dan bangga berkarya untuk negeri.</p>
        <p>Terima kasih kepada seluruh siswa berprestasi, bapak/ibu guru, dan keluarga besar SMANSA yang selalu mendukung. Mari terus berkarya dan membawa nama baik sekolah serta bangsa!</p>
        <p>Prima Dalam Prestasi, Santun Dalam Perilaku</p>
        <p>sman1-smg.sch.id<br>YouTube: Official SMAN 1 Semarang</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-10-28 10:53:50'],
            ['Pengumuman', 'SMANSA Umumkan Kejutan Besar pada 29 Oktober 2026', 'dfdmx3csbnd', 'Sesuatu yang seru bakal segera datang menghampiri kita! Get your energy up because something spectacular is just around the corner !! SMANSA sudah bersiap, sekarang giliran kamu. Mark your...', '        <p>Sesuatu yang seru bakal segera datang menghampiri kita! Get your energy up because something spectacular is just around the corner !! SMANSA sudah bersiap, sekarang giliran kamu. Mark your calendar, set your reminders, and make sure you\'re part of this epic moment!</p>
        <p>29 Oktober 2026<br>Stay tuned on our feed!</p>
        <p>Jangan sampai kelewatan euforia dan kejutan besar yang sudah disiapkan khusus untuk kalian semua. See you tomorrow!</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-10-29 06:24:34'],
            ['Artikel', 'Terima Kasih Guru: Persembahan Video Hari Guru Nasional 2026', 'dginxkzreah', 'Dari keraguan di awal langkah, hingga puluhan tahun pengabdian yang tak pernah meminta balas. Terima kasih Ibu Bapak Guru SMAN 1 Semarang yang telah menjadi lilin di tengah gelap, menerangi...', '        <p>Dari keraguan di awal langkah, hingga puluhan tahun pengabdian yang tak pernah meminta balas. Terima kasih Ibu Bapak Guru SMAN 1 Semarang yang telah menjadi lilin di tengah gelap, menerangi langkah kami menuju masa depan, bukan demi kepuasan diri sendiri, melainkan demi generasi yang terus bertumbuh.</p>
        <p>Selamat Hari Guru Nasional, 25 November 2026.</p>
        <p>-————<br>Tim Produksi:<br>Freya Azalia<br>Glory Margaretha<br>Husna Elvira<br>Locita Kalyana<br>M Rakha<br>Nuzulia Kinanti<br>Rr Aqeela<br>Salma Bintany</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-11-24 22:09:15'],
            ['Artikel', 'Pahlawan Tidak Selalu Tercetak Tebal di Buku Sekolah', 'dfkti8qr8jx', 'Di tengah dinamika Indonesia hari ini yang penuh ujian, pahlawan justru hadir dalam wujud yang paling dekat, bahkan sering kali luput dari pandangan Mulai dari pahlawan pendidikan yang...', '        <p>Di tengah dinamika Indonesia hari ini yang penuh ujian, pahlawan justru hadir dalam wujud yang paling dekat, bahkan sering kali luput dari pandangan</p>
        <p>Mulai dari pahlawan pendidikan yang mengayuh sampan demi memastikan anak bangsa mengeja masa depan, petugas pemadam yang bertaruh nyawa memeluk api karhutla di Kalimantan, hingga suara-suara lantang di jalanan yang menjaga nyala keadilan</p>
        <p>Tak butuh panggung megah untuk memberi arti, dan tak perlu dikenal untuk menjadi hebat, Selamat Hari Pahlawan!</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-11-10 23:12:43'],
            ['Kegiatan', 'Memperingati Hari Sumpah Pemuda: Satu Tanah Air, Satu Bangsa', 'dfhdq6xv9v3', 'Pada 28 Oktober 1928, para pemuda dari berbagai daerah, suku, dan bahasa berani bersatu dalam satu tekad: satu tanah air, satu bangsa, satu bahasa persatuan. Hari ini, giliran kita yang...', '        <p>Pada 28 Oktober 1928, para pemuda dari berbagai daerah, suku, dan bahasa berani bersatu dalam satu tekad: satu tanah air, satu bangsa, satu bahasa persatuan.</p>
        <p>Hari ini, giliran kita yang melanjutkan. Bukan dengan mengangkat senjata, tetapi dengan belajar sungguh-sungguh, berkarya, berprestasi, dan menebar kebaikan.</p>
        <p>Keluarga besar SMA Negeri 1 Semarang mengajak seluruh siswa untuk terus:<br>Berani bermimpi besar<br>Rajin belajar dan haus ilmu<br>Menjaga persatuan dalam keberagaman<br>Berkarya untuk Indonesia</p>
        <p>Pemuda hari ini adalah pemimpin masa depan. Mulai dari kelas, mulai dari sekarang!</p>
        <p>Selamat Hari Sumpah Pemuda</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-10-30 18:27:52'],
            ['Kegiatan', 'SMAN 1 Semarang Memperingati Hari Santri dengan Sarasehan Guru dan Karyawan', 'dfheqztvqrr', 'Satu Hati Satu Misi: Sinergitas Guru Hebat Menuju Generasi Berintegritas Santri mengajarkan kita bahwa ilmu harus berjalan bersama adab, dan perjuangan akan terasa ringan bila dilakukan...', '        <p>Satu Hati Satu Misi: Sinergitas Guru Hebat Menuju Generasi Berintegritas</p>
        <p>Santri mengajarkan kita bahwa ilmu harus berjalan bersama adab, dan perjuangan akan terasa ringan bila dilakukan bersama. Semangat itulah yang kami bawa dalam sarasehan hari ini.</p>
        <p>Bapak dan Ibu guru serta karyawan SMANSA berkumpul untuk saling menguatkan, bertukar gagasan, dan menyatukan langkah demi satu tujuan: mencetak generasi yang cerdas, berkarakter, dan berintegritas.</p>
        <p>Karena sekolah yang hebat lahir dari:<br>Guru yang tulus mendidik<br>Tim yang kompak dan saling menguatkan<br>Semangat belajar yang tak pernah padam<br>Keteladanan yang nyata</p>
        <p>Selamat Hari Santri! Mari terus berkhidmat untuk negeri, dari ruang kelas untuk Indonesia.</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-10-30 18:29:14'],
            ['Pendidikan', 'Tes Kemampuan Akademik Kelas XII SMAN 1 Semarang Digelar dalam Dua Gelombang', 'de5dxpzj4cq', 'Untuk seluruh murid Kelas XII, inilah saatnya menunjukkan hasil belajar dan kerja kerasmu selama ini. Jadwal Pelaksanaan Gelombang 1: 26–29 Oktober 2026 Gelombang 2: 2–5 November 2026...', '        <p>Untuk seluruh murid Kelas XII, inilah saatnya menunjukkan hasil belajar dan kerja kerasmu selama ini.</p>
        <p>Jadwal Pelaksanaan<br>Gelombang 1: 26–29 Oktober 2026<br>Gelombang 2: 2–5 November 2026</p>
        <p>Tempat: Laboratorium Komputer SMA Negeri 1 Semarang<br>Peserta: Murid Kelas XII</p>
        <p>Jangan lupa:<br>Hadir sesuai jadwal, minimal 30 menit sebelum ujian dimulai<br>Bawa identitas resmi (kartu pelajar/KTP) dan perlengkapan ujian<br>Patuhi arahan pengawas dan kerjakan secara mandiri<br>Tidak membawa alat elektronik</p>
        <p>Persiapkan dirimu:<br>1 Pahami materi ujian<br>2 Buat jadwal belajar<br>3 Latihan soal<br>4 Jaga kesehatan<br>5 Minta dukungan saat mengalami kesulitan belajar</p>
        <p>Persiapan yang matang hari ini membuka lebih banyak peluang esok nanti. Kerjakan dengan tenang, jujur, dan percaya diri!</p>
        <p>“Raih Prestasi, Junjung Kejujuran. Wujudkan Masa Depan Gemilang.”</p>
        <p>Semangat, putra-putri terbaik SMANSA!</p>
        <p>sman1-smg.sch.id<br>@sman1semarang<br>Official SMAN 1 Semarang</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-10-25 07:49:48'],
            ['Artikel', 'Untuk Setiap Pelajaran yang Bertahan Melampaui Waktu', 'dgkpq9ibvbw', 'Untuk setiap jejak makna yang perlahan menumbuhkan arah. Ada hal-hal yang tak selalu terukur oleh waktu, namun terus hidup sebagai bekal setiap kali kami melangkah ke depan Selamat Hari...', '        <p>Untuk setiap jejak makna yang perlahan menumbuhkan arah. Ada hal-hal yang tak selalu terukur oleh waktu, namun terus hidup sebagai bekal setiap kali kami melangkah ke depan</p>
        <p>Selamat Hari Guru!</p>
        <p>@sman1semarang @insidesmansa</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-11-25 20:50:36'],
            ['Kegiatan', 'Doa Bersama Road to TKA 2026 untuk Siswa Kelas XII', 'de0wegdooxc', 'Menjelang Tes Kemampuan Akademik (TKA), SMA Negeri 1 Semarang mengajak seluruh siswa Kelas XII untuk bersama-sama mengetuk pintu langit melalui Doa Bersama. “Ikhtiar Maksimal, Doa Terbaik...', '        <p>Menjelang Tes Kemampuan Akademik (TKA), SMA Negeri 1 Semarang mengajak seluruh siswa Kelas XII untuk bersama-sama mengetuk pintu langit melalui Doa Bersama.</p>
        <p>“Ikhtiar Maksimal, Doa Terbaik: Bersama Meraih Keberhasilan TKA”</p>
        <p>Karena usaha yang sungguh-sungguh akan terasa lengkap dengan doa yang tulus dari diri sendiri, orang tua, guru, dan seluruh keluarga besar sekolah.</p>
        <p>Hari/Tanggal: Jum’at, 23 Oktober 2026<br>Waktu: 09.05 – 11.00 WIB<br>Tempat: Masjid At-Taqwa, SMA Negeri 1 Semarang<br>Narasumber: Guru Agama SMA Negeri 1 Semarang</p>
        <p>Semoga Allah SWT memudahkan setiap langkah, melancarkan proses belajar, dan menghadirkan hasil terbaik bagi seluruh peserta TKA. Aamiin.</p>
        <p>Semangat, Kelas XII! Kalian pasti bisa!</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-10-23 08:13:30'],
            ['Kegiatan', 'SMAN 1 Semarang Peringati Hari Pahlawan Nasional 2026', 'dfiezbzpneg', '“Jasamu abadi, perjuanganmu menginspirasi.” Hari ini kita mengenang para pahlawan yang telah mengorbankan jiwa dan raga demi kemerdekaan Indonesia. Bagi kita para pelajar, wujud...', '        <p>“Jasamu abadi, perjuanganmu menginspirasi.”</p>
        <p>Hari ini kita mengenang para pahlawan yang telah mengorbankan jiwa dan raga demi kemerdekaan Indonesia. Bagi kita para pelajar, wujud penghormatan terbaik adalah melanjutkan perjuangan mereka dengan belajar sungguh-sungguh, berkarya, dan berbuat baik bagi sesama.</p>
        <p>Pahlawanku Teladanku: Melangkah Bersama, Melanjutkan Perjuangan.</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-11-10 06:07:46'],
            ['Kegiatan', 'Selamat Hari Guru Internasional', 'degggfaramt', '"Seorang guru menanamkan benih pengetahuan yang bertumbuh sepanjang hayat." Hari ini, kami merayakan para pendidik SMA Negeri 1 Semarang, yang dengan dedikasi, kesabaran, dan ketulusan...', '        <p>"Seorang guru menanamkan benih pengetahuan yang bertumbuh sepanjang hayat."</p>
        <p>Hari ini, kami merayakan para pendidik SMA Negeri 1 Semarang, yang dengan dedikasi, kesabaran, dan ketulusan membentuk pikiran serta karakter peserta didik setiap harinya. Tidak hanya di dalam kelas, Bapak dan Ibu Guru juga membimbing, menginspirasi, dan menjadi teladan yang selalu kami kenang bahkan setelah kami lulus.</p>
        <p>Kepada seluruh guru kami: terima kasih atas pengabdian yang tiada henti dan atas bimbingan Bapak/Ibu dalam membantu peserta didik tumbuh, baik dalam prestasi maupun perilaku.</p>
        <p>Prima Dalam Prestasi, Santun Dalam Perilaku</p>
        <p>5 Oktober 2026<br>SMA Negeri 1 Semarang</p>
        <p>Website resmi: https://sman1-smg.sch.id/<br>Instagram: @sman1semarang</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-10-05 12:56:01'],
            ['Kegiatan', 'SMAN 1 Semarang Memperingati Peristiwa G30S/PKI: Indonesia Menolak Lupa', 'dd5iqu7idwb', 'Hari ini, 30 September 2026, kita mengenang salah satu babak kelam dalam sejarah bangsa. Enam perwira tinggi TNI Angkatan Darat dan sejumlah korban lainnya gugur dalam peristiwa tersebut...', '        <p>Hari ini, 30 September 2026, kita mengenang salah satu babak kelam dalam sejarah bangsa. Enam perwira tinggi TNI Angkatan Darat dan sejumlah korban lainnya gugur dalam peristiwa tersebut, dan kita mengenang mereka sebagai para pahlawan revolusi.</p>
        <p>Bagi kita generasi muda, mengingat bukan berarti menyimpan dendam. Mengingat berarti belajar dari sejarah, menjaga persatuan, dan memastikan peristiwa serupa tidak terulang kembali.</p>
        <p>"Kami mengenangmu dengan hati yang tulus, doa kami menyertai setiap langkah perjuanganmu. Meskipun tubuhmu telah tiada, jasamu akan abadi dalam jiwa bangsa."</p>
        <p>Mari kita jaga nilai-nilai Pancasila, rawat persatuan, dan teruskan perjuangan para pahlawan dengan belajar sungguh-sungguh serta berbuat baik untuk Indonesia.</p>
        <p>Keluarga Besar SMA Negeri 1 Semarang mengucapkan doa terbaik untuk para pahlawan bangsa.</p>
        <p>SMA Negeri 1 Semarang<br>sman1-smg.sch.id<br>@sman1semarang<br>Official SMAN 1 Semarang</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-09-30 08:14:07'],
            ['Kegiatan', 'SMAN 1 Semarang Resmi Luncurkan Tim Futsal Sekolah', 'ddxy_soxyer', 'SMA Negeri 1 Semarang dengan bangga mengumumkan peluncuran resmi Tim Futsal Sekolah pada hari Jumat, 25 September 2026, sebagai bagian dari rangkaian kegiatan Futsal Series. Kegiatan ini...', '        <p>SMA Negeri 1 Semarang dengan bangga mengumumkan peluncuran resmi Tim Futsal Sekolah pada hari Jumat, 25 September 2026, sebagai bagian dari rangkaian kegiatan Futsal Series.</p>
        <p>Kegiatan ini turut dihadiri oleh Coach Bayu Simerah sebagai bintang tamu, yang berkesempatan memberikan sesi latihan bersama para siswa yang tergabung dalam tim futsal sekolah. Melalui sesi ini, para siswa mendapatkan pengalaman berharga dalam hal teknik dasar, strategi permainan, serta semangat sportivitas dalam olahraga futsal.</p>
        <p>Peluncuran tim futsal ini merupakan wujud komitmen SMA Negeri 1 Semarang dalam mengembangkan potensi siswa di bidang non-akademik, khususnya olahraga, sekaligus membangun karakter kerja sama tim dan jiwa kompetitif yang sehat.</p>
        <p>Terima kasih kepada Coach Bayu Simerah atas kesediaannya berbagi ilmu dan pengalaman bersama siswa-siswi kami. Semoga Tim Futsal SMA Negeri 1 Semarang dapat terus berkembang dan mengharumkan nama sekolah di berbagai kompetisi mendatang.</p>
        <p>SMA Negeri 1 Semarang<br>Kamis, 24 September 2026</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-09-27 12:04:53'],
            ['Kegiatan', 'SMAN 1 Semarang Memperingati Hari Kesaktian Pancasila 1 Oktober 2026', 'dd7e2-5saig', '"Pancasila Perekat Bangsa Menuju Indonesia Jaya" Hari ini kita memperingati Hari Kesaktian Pancasila, momen untuk mengingat bahwa Pancasila tetap teguh sebagai dasar negara dan pemersatu...', '        <p>"Pancasila Perekat Bangsa Menuju Indonesia Jaya"</p>
        <p>Hari ini kita memperingati Hari Kesaktian Pancasila, momen untuk mengingat bahwa Pancasila tetap teguh sebagai dasar negara dan pemersatu bangsa, sekaligus mengenang para pahlawan revolusi yang gugur dalam peristiwa 30 September 1965.</p>
        <p>Bagi kita para pelajar, mengamalkan Pancasila tidak harus dimulai dari hal besar. Bisa dari:<br>Menghargai perbedaan teman di sekitar kita<br>Mengedepankan musyawarah dalam menyelesaikan masalah<br>Bersikap jujur, disiplin, dan bertanggung jawab<br>Bergotong royong dalam kegiatan sekolah dan lingkungan</p>
        <p>Semoga semangat Pancasila senantiasa hidup dalam diri kita, menjadi bekal untuk tumbuh menjadi generasi yang Prima dalam Prestasi, Santun dalam Perilaku.</p>
        <p>Selamat Hari Kesaktian Pancasila!</p>
        <p>SMA Negeri 1 Semarang<br>sman1-smg.sch.id<br>@sman1semarang<br>Official SMAN 1 Semarang</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-10-01 06:10:02'],
            ['Kegiatan', 'Upacara Hari Pahlawan Nasional di SMAN 1 Semarang', 'df6-jknvleu', 'Keluarga besar SMA Negeri 1 Semarang melaksanakan Upacara Peringatan Hari Pahlawan Nasional dengan khidmat dan penuh semangat kebangsaan. Para petugas upacara menjalankan tugasnya dengan...', '        <p>Keluarga besar SMA Negeri 1 Semarang melaksanakan Upacara Peringatan Hari Pahlawan Nasional dengan khidmat dan penuh semangat kebangsaan.</p>
        <p>Para petugas upacara menjalankan tugasnya dengan penuh tanggung jawab, disiplin, dan kebanggaan sebagai bentuk penghormatan kepada para pahlawan yang telah berjuang untuk kemerdekaan Indonesia.</p>
        <p>Hari Pahlawan bukan hanya untuk dikenang, tetapi juga untuk diteladani. Kini giliran generasi muda melanjutkan perjuangan para pahlawan melalui prestasi, karya, dan sikap yang membanggakan bangsa.</p>
        <p>Pahlawan masa kini adalah mereka yang berani berjuang, berkarya, dan berprestasi untuk negeri.</p>
        <p>Prima dalam Prestasi, Santun dalam Perilaku.</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-11-19 18:48:29'],
            ['Kegiatan', 'Selamat Hari Batik Nasional 2 Oktober 2026', 'dd-qjuntgql', 'Keluarga besar SMA Negeri 1 Semarang mengucapkan Selamat Hari Batik Nasional, yang diperingati setiap tanggal 2 Oktober. Peringatan ini merupakan bentuk penghormatan atas pengakuan UNESCO...', '        <p>Keluarga besar SMA Negeri 1 Semarang mengucapkan Selamat Hari Batik Nasional, yang diperingati setiap tanggal 2 Oktober. Peringatan ini merupakan bentuk penghormatan atas pengakuan UNESCO terhadap batik Indonesia sebagai Masterpiece of Oral and Intangible Heritage of Humanity pada tahun 2009.</p>
        <p>Batik merupakan salah satu kekayaan budaya bangsa yang sarat akan nilai filosofi, kearifan lokal, serta keindahan seni yang diwariskan secara turun-temurun. Melalui momentum ini, SMA Negeri 1 Semarang mengajak seluruh warga sekolah untuk senantiasa menumbuhkan rasa cinta, bangga, dan tanggung jawab dalam melestarikan batik sebagai identitas budaya bangsa Indonesia.</p>
        <p>"Lestarikan Batik, Jaga Warisan Budaya Bangsa."</p>
        <p>Semoga semangat pelestarian budaya ini terus tertanam dalam diri generasi muda, khususnya peserta didik SMA Negeri 1 Semarang, sebagai wujud nyata dari nilai Prima dalam Prestasi, Santun dalam Perilaku.</p>
        <p>SMA Negeri 1 Semarang<br>2 Oktober 2026</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-10-02 08:02:44'],
            ['Artikel', 'SMA Negeri 1 Semarang: Bangunan Bersejarah yang Menyimpan Ingatan', 'ddy5fn7jx7c', 'There are buildings that simply stand and there are buildings that remember. This is one of the latter. Long before it became a place where uniforms and backpacks filled every corridor...', '        <p>There are buildings that simply stand and there are buildings that remember. This is one of the latter.</p>
        <p>Long before it became a place where uniforms and backpacks filled every corridor, these walls witnessed a different Semarang one still finding its shape, its identity, its voice. The Dutch colonial architecture, the wide verandas, the terracotta roofs weathered by nearly a century of monsoon rains every detail here is a quiet witness to history that refuses to be forgotten.</p>
        <p>Officially recognized as a cagar budaya (protected cultural heritage site), this campus is more than bricks and structure. It is a vessel of memory carrying the footsteps of thousands who once walked these same halls, sat beneath these same aging trees, and dreamed the same dreams within these timeworn walls. Teachers who shaped minds. Students who became history themselves. Stories layered upon stories, generation after generation.</p>
        <p>To walk through this courtyard today is to feel something rare the strange, quiet intimacy of standing where the past and present meet. The same sunlight that once fell on students of decades ago now falls on us. The same shadows still stretch across the same grounds.</p>
        <p>Some heritage sites are preserved behind velvet ropes and glass cases. This one is preserved through life itself still breathing, still teaching, still becoming part of someone\'s story every single day.</p>
        <p>To study here isn\'t just an education. It\'s an inheritance.</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-09-17 19:45:41'],
            ['Kegiatan', 'Selamat Hari Santri 2026: Santri Menguatkan Negeri', 'dextxkgpxtw', 'Santri Menguatkan Negeri, Menuju Indonesia Emas Keluarga Besar SMA Negeri 1 Semarang mengucapkan Selamat Hari Santri Nasional 22 Oktober 2026. Semoga semangat dan keteladanan para santri...', '        <p>Santri Menguatkan Negeri, Menuju Indonesia Emas</p>
        <p>Keluarga Besar SMA Negeri 1 Semarang mengucapkan Selamat Hari Santri Nasional 22 Oktober 2026.</p>
        <p>Semoga semangat dan keteladanan para santri senantiasa menginspirasi seluruh peserta didik untuk menjadi generasi yang berilmu, berakhlak mulia, serta berkontribusi bagi kemajuan bangsa menuju Indonesia Emas.</p>
        <p>Prima Dalam Prestasi, Santun Dalam Perilaku.</p>
        <p>sman1-smg.sch.id<br>@sman1semarang<br>Official SMAN 1 Semarang</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-10-22 07:35:48'],
            ['Kegiatan', 'Upacara Bendera Hari Senin 19 Oktober 2026', 'detucz7vydc', 'Keluarga Besar SMA Negeri 1 Semarang melaksanakan upacara bendera dengan khidmat dan tertib. Kegiatan ini menjadi momen untuk menumbuhkan semangat nasionalisme, disiplin, dan rasa cinta...', '        <p>Keluarga Besar SMA Negeri 1 Semarang melaksanakan upacara bendera dengan khidmat dan tertib. Kegiatan ini menjadi momen untuk menumbuhkan semangat nasionalisme, disiplin, dan rasa cinta tanah air pada seluruh peserta didik, guru, dan tenaga kependidikan.</p>
        <p>Semoga semangat upacara hari ini menjadi bekal untuk menjalani pekan dengan penuh semangat, tanggung jawab, dan kebersamaan.</p>
        <p>Prima Dalam Prestasi, Santun Dalam Perilaku</p>
        <p>Website resmi: https://sman1-smg.sch.id/<br>Instagram: @sman1semarang<br>YouTube: Official SMAN 1 Semarang</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-10-20 18:33:03'],
            ['Kegiatan', 'Momen Kegiatan ASAS Ganjil Hari Keenam', 'dgwg-_vri7s', 'Pelaksanaan hari keenam Asesmen Sumatif Akhir Semester (ASAS) Semester Ganjil di SMA Negeri 1 Semarang berlangsung tertib dan kondusif. Para peserta didik tampak fokus dan...', '        <p>Pelaksanaan hari keenam Asesmen Sumatif Akhir Semester (ASAS) Semester Ganjil di SMA Negeri 1 Semarang berlangsung tertib dan kondusif. Para peserta didik tampak fokus dan bersungguh-sungguh mengerjakan soal, didampingi para pengawas yang bertugas dengan penuh tanggung jawab.</p>
        <p>Terima kasih kepada seluruh pengawas, panitia, dan pihak yang telah mendukung kelancaran kegiatan ini. Semoga seluruh peserta didik diberi kemudahan, ketenangan, dan hasil terbaik. Aamiin.</p>
        <p>Tinggal sedikit lagi, SMANSA! Tetap semangat, jaga kesehatan, dan persiapkan diri untuk hari-hari terakhir ujian.</p>
        <p>Prima dalam Prestasi, Santun dalam Perilaku.</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-11-30 11:10:52'],
            ['Kegiatan', 'Upacara Bendera Hari Senin 12 Oktober 2026', 'deljumbrzdy', 'Keluarga Besar SMA Negeri 1 Semarang melaksanakan upacara bendera dengan khidmat dan tertib. Kegiatan ini menjadi momen untuk menumbuhkan semangat nasionalisme, disiplin, dan rasa cinta...', '        <p>Keluarga Besar SMA Negeri 1 Semarang melaksanakan upacara bendera dengan khidmat dan tertib. Kegiatan ini menjadi momen untuk menumbuhkan semangat nasionalisme, disiplin, dan rasa cinta tanah air pada seluruh peserta didik, guru, dan tenaga kependidikan.</p>
        <p>Semoga semangat upacara hari ini menjadi bekal untuk menjalani pekan dengan penuh semangat, tanggung jawab, dan kebersamaan.</p>
        <p>Prima Dalam Prestasi, Santun Dalam Perilaku</p>
        <p>Website resmi: https://sman1-smg.sch.id/<br>Instagram: @sman1semarang<br>YouTube: Official SMAN 1 Semarang</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-10-17 10:35:59'],
            ['Kegiatan', 'Upacara Bendera Peringatan Hari Kesaktian Pancasila di SMAN 1 Semarang', 'deer8dtxcds', 'Hari ini, keluarga besar SMA Negeri 1 Semarang melaksanakan upacara bendera dalam rangka memperingati Hari Kesaktian Pancasila. Momen ini menjadi pengingat bagi kita semua untuk terus...', '        <p>Hari ini, keluarga besar SMA Negeri 1 Semarang melaksanakan upacara bendera dalam rangka memperingati Hari Kesaktian Pancasila. Momen ini menjadi pengingat bagi kita semua untuk terus menjaga, mengamalkan, dan mengokohkan nilai-nilai Pancasila dalam kehidupan sehari-hari.</p>
        <p>Pancasila Sakti, Indonesia Jaya!</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-10-04 16:15:06'],
            ['Pendidikan', 'Selamat Menempuh Asesmen Sumatif Akhir Semester Ganjil 2026/2027', 'dgc98zllmkb', '"Dengan kerja keras, doa, dan semangat belajar, semoga seluruh peserta didik dapat menyelesaikan ujian dengan lancar." Keluarga besar SMA Negeri 1 Semarang mengucapkan selamat menempuh...', '        <p>"Dengan kerja keras, doa, dan semangat belajar, semoga seluruh peserta didik dapat menyelesaikan ujian dengan lancar."</p>
        <p>Keluarga besar SMA Negeri 1 Semarang mengucapkan selamat menempuh Asesmen Sumatif Akhir Semester (ASAS) Semester Ganjil bagi seluruh peserta didik.</p>
        <p>Jadwal Ujian: 23 November s.d. 2 Desember 2026</p>
        <p>Kerjakan dengan jujur, tenang, dan percaya diri. Persiapkan diri dengan baik, jaga kesehatan, dan jangan lupa berdoa sebelum mengerjakan. Semoga seluruh peserta didik diberi kemudahan, kelancaran, dan hasil terbaik. Aamiin.</p>
        <p>Semangat, SMANSA! Kalian pasti bisa!</p>
        <p>Prima dalam Prestasi, Santun dalam Perilaku.</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-11-22 20:59:04'],
            ['Kegiatan', 'Upacara Bendera Hari Senin 5 Oktober 2026', 'dej14beptzc', 'Keluarga Besar SMA Negeri 1 Semarang melaksanakan upacara bendera dengan khidmat dan tertib. Kegiatan ini menjadi momen untuk menumbuhkan semangat nasionalisme, disiplin, dan rasa cinta...', '        <p>Keluarga Besar SMA Negeri 1 Semarang melaksanakan upacara bendera dengan khidmat dan tertib. Kegiatan ini menjadi momen untuk menumbuhkan semangat nasionalisme, disiplin, dan rasa cinta tanah air pada seluruh peserta didik, guru, dan tenaga kependidikan.</p>
        <p>Semoga semangat upacara hari ini menjadi bekal untuk menjalani pekan dengan penuh semangat, tanggung jawab, dan kebersamaan.</p>
        <p>Prima Dalam Prestasi, Santun Dalam Perilaku</p>
        <p>Website resmi: https://sman1-smg.sch.id/<br>Instagram: @sman1semarang<br>YouTube: Official SMAN 1 Semarang</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-10-06 20:05:52'],
            ['Kegiatan', 'Senam Anak Indonesia Hebat: Bergerak Bersama, Sehat Bersama', 'de20u39vioz', 'Bergerak Bersama, Sehat Bersama Keluarga Besar SMA Negeri 1 Semarang melaksanakan kegiatan Senam Anak Indonesia Hebat bersama seluruh peserta didik, guru, dan tenaga kependidikan. Kegiatan...', '        <p>Bergerak Bersama, Sehat Bersama</p>
        <p>Keluarga Besar SMA Negeri 1 Semarang melaksanakan kegiatan Senam Anak Indonesia Hebat bersama seluruh peserta didik, guru, dan tenaga kependidikan.</p>
        <p>Kegiatan ini menjadi wujud kebersamaan dan semangat hidup sehat warga sekolah. Tubuh bugar, pikiran segar, siap menjadi generasi hebat untuk Indonesia.</p>
        <p>Prima Dalam Prestasi, Santun Dalam Perilaku.</p>
        <p>sman1-smg.sch.id<br>@sman1semarang<br>Official SMAN 1 Semarang</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-10-24 07:13:47'],
            ['Kegiatan', 'Purna Tugas Ibu Dra. Athanasia Harlin Widiastuti', 'dcup8ocyhjr', 'Dedikasi yang tulus, keteladanan yang nyata, dan pengabdian tanpa lelah telah menjadi bagian dari perjalanan panjang Ibu dalam mencerdaskan generasi bangsa di SMA Negeri 1 Semarang. Setiap...', '        <p>Dedikasi yang tulus, keteladanan yang nyata, dan pengabdian tanpa lelah telah menjadi bagian dari perjalanan panjang Ibu dalam mencerdaskan generasi bangsa di SMA Negeri 1 Semarang. Setiap ilmu yang ditanamkan akan terus tumbuh menjadi inspirasi, dan setiap jejak pengabdian akan selalu dikenang sebagai warisan berharga bagi keluarga besar SMAN 1 Semarang. Terima kasih atas segala karya dan ketulusan. Selamat menikmati masa purna tugas, semoga senantiasa diberikan kesehatan, kebahagiaan, serta keberkahan bersama keluarga tercinta.</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-09-01 06:18:09'],
            ['Artikel', 'Transaksi: Film Pendek tentang Kejujuran dan Bahaya Jalan Pintas', 'ddj9epuxfes', 'Berawal dari Keterlambatan yang dianggap sepele, Fakhri mulai mencari jalan pintas untuk menyelesaikan tugasnya. Ia menggunakan jasa joki, berbohong kepada guru, hingga menyalahgunakan...', '        <p>Berawal dari Keterlambatan yang dianggap sepele, Fakhri mulai mencari jalan pintas untuk menyelesaikan tugasnya. Ia menggunakan jasa joki, berbohong kepada guru, hingga menyalahgunakan waktu belajar untuk kepentingannya sendiri.</p>
        <p>Hal-hal yang awalnya terlihat kecil perlahan menjadi kebiasaan. Sementara Irfan tetap mengerjakan tugasnya sendiri, Fakhri justru semakin bergantung pada cara-cara yang tidak jujur.</p>
        <p>Ketika kebohongannya terbongkar dan joki yang ia gunakan tidak kunjung merespons, Fakhri mulai menyadari bahwa setiap tindakan memiliki konsekuensi.</p>
        <p>Karena korupsi tidak selalu dimulai dari sesuatu yang besar. Kadang, semuanya berawal dari hal kecil yang dianggap biasa.</p>
        <p>@ahmadluthfi_official<br>@official.kpk<br>@inspektorat_jtg<br>@suaraantikorupsi.kpk<br>@aclc.kpk</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-09-12 00:33:50'],
            ['Prestasi', 'Gema Mars MTQ Nasional XXXI 2026 dari SMAN 1 Semarang', 'ddje5p8vu9a', 'Gema Mars MTQ Nasional XXXI 2026 SMA Negeri 1 Semarang', '        <p>Gema Mars MTQ Nasional XXXI 2026 SMA Negeri 1 Semarang</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-09-11 20:15:32'],
            ['Artikel', 'Smansa Future Heritage School: Membangun Generasi Pemimpin Bangsa', 'dc7mwkczdxt', 'Smansa Future Heritage School hadir bukan hanya untuk membangun sekolah yang lebih baik, tetapi untuk membangun generasi bangsa yang siap memimpin Indonesia dan berkontribusi bagi peradaban...', '        <p>Smansa Future Heritage School hadir bukan hanya untuk membangun sekolah yang lebih baik, tetapi untuk membangun generasi bangsa yang siap memimpin Indonesia dan berkontribusi bagi peradaban dunia. Jadilah bagian dari cetak biru peradaban ini</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-09-06 10:45:48'],
            ['Kegiatan', 'MPLS Hari Kedua SMAN 1 Semarang 14 Juli 2026', 'daze26arrxb', 'Hari kedua Masa Pengenalan Lingkungan Sekolah (MPLS) SMA Negeri 1 Semarang diisi dengan kegiatan yang berfokus pada pembentukan karakter, kedisiplinan, serta penguatan wawasan peserta didik...', '        <p>Hari kedua Masa Pengenalan Lingkungan Sekolah (MPLS) SMA Negeri 1 Semarang diisi dengan kegiatan yang berfokus pada pembentukan karakter, kedisiplinan, serta penguatan wawasan peserta didik baru. Kegiatan diawali dengan Apel Pagi dan Senam Anak Indonesia Hebat, kemudian dilanjutkan materi mengenai Tata Tertib serta Hak dan Kewajiban Murid, penguatan karakter melalui Aku Anak Indonesia Hebat, Karakter Kuat, edukasi Keamanan Digital, Budaya Literasi Sekolah dan Literasi Digital, Fenomena Sosial (Perilaku Remaja), serta penyuluhan NAPZA. Melalui rangkaian materi tersebut, diharapkan peserta didik baru mampu beradaptasi dengan lingkungan sekolah, memahami nilai-nilai kedisiplinan, memanfaatkan teknologi secara bijak, serta tumbuh menjadi generasi yang berkarakter, berintegritas, dan bertanggung jawab.</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-07-15 14:03:13'],
            ['Kegiatan', 'Dirlantas Polda Jateng Kunjungi SMAN 1 Semarang, Ajak Pelajar Utamakan Keselamatan Berkendara', 'db4h_8xvuyl', 'Senin, 10 Agustus 2026, SMA Negeri 1 Semarang mendapat kunjungan Dirlantas Polda Jawa Tengah yang memberikan amanat kepada para murid untuk senantiasa berhati-hati dalam berkendara...', '        <p>Senin, 10 Agustus 2026, SMA Negeri 1 Semarang mendapat kunjungan Dirlantas Polda Jawa Tengah yang memberikan amanat kepada para murid untuk senantiasa berhati-hati dalam berkendara, mematuhi peraturan lalu lintas, serta menggunakan kelengkapan keselamatan, khususnya helm berstandar SNI. Kegiatan dilanjutkan dengan pembagian helm kepada murid sebagai bentuk edukasi dan kepedulian terhadap keselamatan pelajar, sekaligus mendorong tumbuhnya budaya tertib, disiplin, dan mengutamakan keselamatan di jalan raya.</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-08-11 09:45:58'],
            ['Kegiatan', 'Smansa Care 2026 Bakti Lingkungan Tahap II', 'daselj3poz3', 'Lingkungan sekolah bukan sekadar tempat belajar, melainkan ekosistem hidup yang membentuk karakter kita. Melalui serangkaian aksi nyata, MPK SMA N 1 Semarang dalam acara rutin SMANSA CARE...', '        <p>Lingkungan sekolah bukan sekadar tempat belajar, melainkan ekosistem hidup yang membentuk karakter kita. Melalui serangkaian aksi nyata, MPK SMA N 1 Semarang dalam acara rutin SMANSA CARE 2026 : Bakti Lingkungan Tahap II pada tanggal 11 Juli 2026 kemarin melakukan kerja bakti di lingkungan sekolah untuk membuktikan bahwa mencintai alam bukanlah slogan semata, melainkan gaya hidup.</p>
        <p>Dalam edisi ini, kami merangkum seluruh momen inspiratif, keringat kerja keras, dan senyum kebersamaan yang terekam sepanjang kegiatan. Kami berharap, goresan berita dan dokumentasi yang kami sajikan tidak hanya menjadi rekaman momen saja, tetapi juga pemantik semangat bagi kita semua untuk terus menjaga lingkungan sekitar kita SMA N 1 Semarang Digdaya.</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-07-12 20:45:45'],
            ['Pendidikan', 'Workshop Know & Grow Bantu Siswa Mengenali Potensi Diri', 'db4w9etd5z-', 'Hai, T-Friends! Pernah merasa bingung dalam menentukan masa depan? Atau sering overthinking dan ragu sama pilihan hidup yang lagi kamu jalani sekarang? Tenang, kamu nggak sendirian kok!...', '        <p>Hai, T-Friends!</p>
        <p>Pernah merasa bingung dalam menentukan masa depan? Atau sering overthinking dan ragu sama pilihan hidup yang lagi kamu jalani sekarang? Tenang, kamu nggak sendirian kok!</p>
        <p>Workshop Know &amp; Grow hadir sebagai wujud kolaborasi aksi nyata antara TSA Undip, SDGs Center Undip, SMAN 1 Semarang, dan Alumni Siji Loro (Aljiro). Kegiatan ini dirancang khusus buat kamu yang ingin belajar mengenali potensi diri dan siap melangkah ke masa depan dengan jauh lebih percaya diri!</p>
        <p>Bersama narasumber keren kita, yaitu:<br>Ibu Septiana Irma Susanti, S.Psi., Psikolog (Chapter 1: Understanding Self)<br>Bapak Rizki Nuansa Hadyan, S.Psi., MM, Psikolog (Chapter 2: Building Future Resilience)</p>
        <p>Catat Tanggal dan Waktunya:<br>Selasa, 11 Agustus 2026<br>07.30 - 11.00 WIB<br>Aula Kecil SMAN 1 Semarang<br>Peserta: Siswa/i Kelas XI SMAN 1 Semarang</p>
        <p>Jangan sampai kelewatan kesempatan emas ini! Segera daftar dengan scan QR Code pada poster di atas atau hubungi contact person di bawah ini:<br>CP: Grace (0895359877861)</p>
        <p>Visit us also on:<br>OA Line: @phu5658z<br>Instagram: tsa_undip<br>Twitter: @TSA_Undip<br>Fanpage FB: TSA UNDIP<br>tanotoscholars.undip@gmail.com<br>Spotify: TSA Undip<br>Youtube: TSA UNDIP<br>LinkedIn: Tanoto Scholars Association Universitas Diponegoro</p>
        <p>TSA Undip 2026<br>Membumi, Menginspirasi!</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-08-11 08:00:23'],
            ['Artikel', 'Pernyataan Ketua OSIS SMAN 1 Semarang tentang Metode Pendidikan di Indonesia', 'da2waadpxyu', 'Pernyataan Ketua Osis SMA Negeri 1 Semarang tentang metode pendidikan di Indonesia', '        <p>Pernyataan Ketua Osis SMA Negeri 1 Semarang tentang metode pendidikan di Indonesia</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-07-16 16:45:58'],
            ['Kegiatan', 'Upacara Pembukaan MPLS SMAN 1 Semarang Tahun Ajaran 2026/2027', 'dau5vnkpq_z', 'SMA Negeri 1 Semarang secara resmi membuka Masa Pengenalan Lingkungan Sekolah (MPLS) Tahun Ajaran 2026/2027 melalui upacara pembukaan yang dilaksanakan pada Senin, 13 Juli 2026 di lapangan...', '        <p>SMA Negeri 1 Semarang secara resmi membuka Masa Pengenalan Lingkungan Sekolah (MPLS) Tahun Ajaran 2026/2027 melalui upacara pembukaan yang dilaksanakan pada Senin, 13 Juli 2026 di lapangan utama sekolah. Dalam amanatnya, Kabid Kesra Provinsi Jawa Tengah, Bapak Syamsuddin Isnaini, menyampaikan pesan kepada seluruh peserta didik baru agar menjadikan MPLS sebagai langkah awal untuk membangun karakter, kedisiplinan, integritas, semangat belajar, dan budaya positif. Melalui rangkaian kegiatan yang edukatif dan menyenangkan, peserta didik diperkenalkan dengan lingkungan sekolah, budaya, tata tertib, serta berbagai program akademik dan nonakademik sebagai bekal untuk beradaptasi, mengembangkan potensi, dan meraih prestasi selama menempuh pendidikan di SMA Negeri 1 Semarang.</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-07-13 19:22:52'],
            ['Kegiatan', 'SMAN 1 Semarang Peringati Hari Anak Nasional ke-42', 'dbhwc2sv-72', 'Sayang Anak, Lindungi dan Bangun Masa Depan Kamis, 23 Juli 2026 Dalam rangka Peringatan Hari Anak Nasional (HAN) ke-42 Tahun 2026, seluruh elemen bangsa diajak memperkuat komitmen dalam...', '        <p>Sayang Anak, Lindungi dan Bangun Masa Depan</p>
        <p>Kamis, 23 Juli 2026</p>
        <p>Dalam rangka Peringatan Hari Anak Nasional (HAN) ke-42 Tahun 2026, seluruh elemen bangsa diajak memperkuat komitmen dalam memenuhi hak dan melindungi anak melalui tema "Sayang Anak, Lindungi dan Bangun Masa Depan."Peringatan ini menegaskan pentingnya menciptakan lingkungan yang aman, ramah, bebas dari segala bentuk kekerasan dan diskriminasi, serta mendukung tumbuh kembang anak sebagai generasi penerus bangsa. Melalui Gerakan Nasional Ruang Aman Nyaman Anak (Gernas) dan kampanye BERLIAN (Bersama Lindungi Anak), seluruh masyarakat diajak bergotong royong mewujudkan Indonesia Emas 2045 dengan memastikan setiap anak tumbuh sehat, cerdas, berkarakter, dan bahagia.</p>
        <p>---</p>
        <p>Sayang Anak, Sayang Indonesia. Bersama Lindungi Anak, Wujudkan Generasi Emas Indonesia.</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-07-23 11:00:27'],
            ['Kegiatan', 'Reuni Akbar Aljiro SMANSA 76 Digelar 21-23 Agustus 2026', 'ddb8xp4tmsm', 'Three Days - One Movement - One Legacy Rangkaian acara utama sudah berakhir, akan tetapi legacy yang dibuat & program yang berkelanjutan terus berjalan, untuk pelestarian dan kolaborasi...', '        <p>Three Days - One Movement - One Legacy</p>
        <p>Rangkaian acara utama sudah berakhir, akan tetapi legacy yang dibuat &amp; program yang berkelanjutan terus berjalan, untuk pelestarian dan kolaborasi memajukan sekolah tercinta.</p>
        <p>Karena Reuni Akbar Aljiro-SMANSA 2026 bukan sekedar reuni alumni, ini adalah gerakan lintas generasi untuk membangun masa depan, menjaga warisan, dan menghadirkan kontribusi nyata bagi Indonesia.</p>
        <p>Dari Generasi Pelopor yang meletakkan pondasi, Generasi Penganyom yang menjaga nilai, Generasi Penggerak yang mendorong kemajuan, Generasi Penguat yang memperluas dampak, hingga Generasi Penerus yang akan melanjutkan estafet kejayaan SMANSA.</p>
        <p>Kita Membangun Masa Depan &amp; Peradaban Bangsa Melalui Sekolah.</p>
        <p>BEYOND NOSTALGIA - FROM SCHOOL TO NATION</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-09-08 22:13:31'],
            ['Kegiatan', 'Purna Tugas Bapak Sudaryono, S.Pd., M.Pd.', 'dbc4f7xr41e', 'Dedikasi yang tulus, keteladanan yang nyata, dan pengabdian tanpa lelah telah menjadi bagian dari perjalanan panjang Bapak dalam mencerdaskan generasi bangsa di SMA Negeri 1 Semarang....', '        <p>Dedikasi yang tulus, keteladanan yang nyata, dan pengabdian tanpa lelah telah menjadi bagian dari perjalanan panjang Bapak dalam mencerdaskan generasi bangsa di SMA Negeri 1 Semarang. Setiap ilmu yang ditanamkan akan terus tumbuh menjadi inspirasi, dan setiap jejak pengabdian akan selalu dikenang sebagai warisan berharga bagi keluarga besar SMAN 1 Semarang. Terima kasih atas segala karya dan ketulusan. Selamat menikmati masa purna tugas, semoga senantiasa diberikan kesehatan, kebahagiaan, serta keberkahan bersama keluarga tercinta.</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-07-31 15:54:48'],
            ['Kegiatan', 'MPLS Hari Ketiga SMAN 1 Semarang 15 Juli 2026', 'da4nzw_vccf', 'Memasuki hari ketiga Masa Pengenalan Lingkungan Sekolah (MPLS), peserta didik baru SMA Negeri 1 Semarang semakin dibekali dengan nilai-nilai yang menjadi fondasi kehidupan di lingkungan...', '        <p>Memasuki hari ketiga Masa Pengenalan Lingkungan Sekolah (MPLS), peserta didik baru SMA Negeri 1 Semarang semakin dibekali dengan nilai-nilai yang menjadi fondasi kehidupan di lingkungan sekolah maupun masyarakat. Kegiatan diawali dengan Apel Pagi dan Senam Anak Indonesia Hebat untuk membangun semangat serta kebugaran, kemudian dilanjutkan dengan materi Budaya Sekolah Berbasis Kekhasan Sekolah, Ketertiban Bermasyarakat, dan Pengenalan Kurikulum yang mengajak peserta didik memahami budaya positif sekolah, pentingnya hidup tertib, serta menumbuhkan motivasi dan strategi belajar yang efektif. Rangkaian kegiatan ditutup dengan ibadah sesuai agama dan kepercayaan masing-masing sebagai wujud pembentukan karakter yang berintegritas, berakhlak mulia, dan menjunjung tinggi nilai toleransi. Dengan bekal tersebut, diharapkan peserta didik baru siap menjadi bagian dari keluarga besar SMANSA Semarang yang berkarakter, berprestasi, dan menginspirasi.</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-07-17 10:11:20'],
            ['Artikel', 'Tempe: Film Pendek tentang Kakak Beradik yang Saling Menguatkan', 'ddjczu-ptwd', 'Arya hidup berdua bersama kakaknya setelah kehilangan kedua orang tua. Sang kakak merawat dan membimbingnya agar tumbuh menjadi pribadi yang bertanggung jawab dan berintegritas. Suatu pagi...', '        <p>Arya hidup berdua bersama kakaknya setelah kehilangan kedua orang tua. Sang kakak merawat dan membimbingnya agar tumbuh menjadi pribadi yang bertanggung jawab dan berintegritas.</p>
        <p>Suatu pagi, Arya berbohong bahwa uang SPP telah dibayarkan, padahal digunakan untuk bermain PlayStation bersama teman-temannya. Sang kakak menasihatinya tentang kejujuran, tetapi Arya pergi ke sekolah dengan perasaan kesal tanpa meminta maaf.</p>
        <p>Di kantin sekolah, Arya melihat temannya mengambil gorengan lebih banyak daripada yang seharusnya. Ia sempat tergoda, tetapi mengingat nasihat kakaknya dan memilih untuk tidak berbuat curang. Saat berbincang, Arya akhirnya jujur bahwa uang PlayStation yang digunakannya adalah uang SPP. Tak lama kemudian, temannya mengalami sakit perut dan dibawa ke UKS. Mereka menduga sakit itu akibat kecurangan yang dilakukan saat membeli gorengan tempe.</p>
        <p>Peristiwa tersebut membuat Arya menyadari bahwa kejujuran berarti berani memilih yang benar meskipun tidak ada yang mengawasi. Kemudian, ia menerima pesan dari kakaknya yang meminta maaf karena terlalu keras. Sang kakak menjelaskan bahwa ketegasannya merupakan bentuk kasih sayang agar Arya menjadi pribadi yang dapat dipercaya.</p>
        <p>Arya tersentuh, kemudian meminta maaf dan berjanji untuk lebih jujur serta bertanggung jawab. Film ditutup dengan keduanya saling memaafkan.</p>
        <p>Dari sebuah kebohongan kecil dan sepotong gorengan tempe, Arya belajar bahwa integritas tumbuh dari kebiasaan sederhana yaitu berkata jujur, menghormati hak orang lain, menolak kecurangan, dan bertanggung jawab. Sebuah refleksi tajam bahwa benteng terkuat melawan korupsi bukanlah hukum yang kaku, melainkan integritas yang hidup di hati setiap pribadi. Karena pada akhirnya, meruntuhkan korupsi tidak butuh keajaiban, ia hanya butuh satu pribadi yang berani jujur sejak dari dalam rumah.</p>
        <p>@ahmadluthfi_official<br>@official.kpk<br>@inspektorat_jtg<br>@suaraantikorupsi.kpk<br>@aclc.kpk</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-09-11 20:21:21'],
            ['Kegiatan', 'MPLS Hari Pertama SMAN 1 Semarang 13 Juli 2026', 'dawmtsfrqva', 'Hari pertama Masa Pengenalan Lingkungan Sekolah (MPLS) SMA Negeri 1 Semarang diisi dengan materi E-Learning, Sarana dan Prasarana, Aku dan Sekolahku, serta Aku dan Sekitarku. Melalui...', '        <p>Hari pertama Masa Pengenalan Lingkungan Sekolah (MPLS) SMA Negeri 1 Semarang diisi dengan materi E-Learning, Sarana dan Prasarana, Aku dan Sekolahku, serta Aku dan Sekitarku. Melalui rangkaian materi tersebut, peserta didik baru diperkenalkan dengan sistem pembelajaran digital, fasilitas sekolah, budaya dan tata tertib, serta pentingnya membangun kepedulian terhadap lingkungan sebagai bekal untuk beradaptasi dan tumbuh menjadi pelajar yang berkarakter, bertanggung jawab, dan berprestasi.</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-07-14 11:09:40'],
            ['Kegiatan', 'SMAN 1 Semarang Tampil di HSF Live TVKU Bertema Merangkai Ide, Mengukir Prestasi', 'dbkcgvtehq1', 'Terima kasih sudah menyaksikan HSF LIVE TV YT SMAN 1 Semarang hari ini! Host: Aulia Salsa Narasumber: • Annisa Linta, S.Pd. – Guru • Arashaula Cahya Amira – Siswa • Regan Arrazzaq Hamdani –...', '        <p>Terima kasih sudah menyaksikan HSF LIVE TV YT SMAN 1 Semarang hari ini!</p>
        <p>Host: Aulia Salsa</p>
        <p>Narasumber:<br>• Annisa Linta, S.Pd. – Guru<br>• Arashaula Cahya Amira – Siswa<br>• Regan Arrazzaq Hamdani – Siswa</p>
        <p>Tema: "Merangkai Ide, Mengukir Prestasi Bersama SMA N 1 Semarang"</p>
        <p>Nantikan terus program-program menarik dan inspiratif lainnya hanya di TVKU Semarang dan YouTube Live Streaming TVKU!</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-07-24 12:00:02'],
            ['Pengumuman', 'Open Recruitment Paskibra SMAN 1 Semarang Dibuka', 'dar7dqrzmbm', 'Open Recruitment Paskibra resmi dibuka! Di sini kamu tidak hanya belajar tentang tata upacara dan baris-berbaris, tetapi juga belajar arti kebersamaan, pengorbanan, loyalitas, serta menjadi...', '        <p>Open Recruitment Paskibra resmi dibuka!</p>
        <p>Di sini kamu tidak hanya belajar tentang tata upacara dan baris-berbaris, tetapi juga belajar arti kebersamaan, pengorbanan, loyalitas, serta menjadi pribadi yang disiplin dan bertanggung jawab.</p>
        <p>Setiap langkah yang kamu ambil hari ini akan menjadi bekal untuk masa depan.</p>
        <p>Are you ready to join us? Kami tunggu kehadiran kalian!</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-07-12 15:43:58'],
            ['Artikel', 'Kenangan di SMANSA Semarang', 'ddtxtlcsmdf', 'Punya kenangan apa nih disini tag geng mu', '        <p>Punya kenangan apa nih disini tag geng mu</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-09-15 16:19:16'],
            ['Pendidikan', 'SMAN 1 Semarang dan UDINUS Teken MoU Program Sekolah Mantap', 'dc-y2efeu_o', 'Kegiatan Sosialisasi Program dan Penandatanganan Nota Kesepahaman (MoU) Program Sekolah Mantap antara Program Studi Teknik Informatika S1, Fakultas Ilmu Komputer, Universitas Dian...', '        <p>Kegiatan Sosialisasi Program dan Penandatanganan Nota Kesepahaman (MoU) Program Sekolah Mantap antara Program Studi Teknik Informatika S1, Fakultas Ilmu Komputer, Universitas Dian Nuswantoro dengan SMA Negeri 1 Semarang telah terlaksana dengan baik di Ruang Multimedia SMA Negeri 1 Semarang.</p>
        <p>Kegiatan ini menjadi momentum penting dalam memperkuat sinergi antara perguruan tinggi dan sekolah, khususnya melalui Program SMA Mantap yang berfokus pada pengembangan kompetensi teknologi bagi siswa melalui pelatihan teknologi bersertifikasi.</p>
        <p>Rangkaian kegiatan meliputi sosialisasi program, pemaparan bentuk kerja sama, serta penandatanganan Nota Kesepahaman (MoU) sebagai bentuk komitmen bersama dalam mendukung peningkatan wawasan, keterampilan, dan kompetensi digital siswa.</p>
        <p>Dengan terlaksananya kegiatan ini, diharapkan kerja sama antara Universitas Dian Nuswantoro dan SMA Negeri 1 Semarang dapat terus berkembang dan memberikan manfaat berkelanjutan bagi sekolah, siswa, maupun sivitas akademika.</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-09-07 12:43:44'],
            ['Artikel', 'Jangan Malu Menambah, Malulah Menyisakan Makanan', 'dbkaasypyfq', 'Banyak orang masih belum bisa makan dengan layak, sementara di sisi lain makanan justru berakhir di tempat sampah. Mulai hari ini, ubah kebiasaan sederhana: Ambil secukupnya. Kalau kurang...', '        <p>Banyak orang masih belum bisa makan dengan layak, sementara di sisi lain makanan justru berakhir di tempat sampah.</p>
        <p>Mulai hari ini, ubah kebiasaan sederhana:<br>Ambil secukupnya.<br>Kalau kurang, ambil lagi.<br>Habiskan yang sudah ada di piringmu.</p>
        <p>Satu piring yang kamu habiskan mungkin terlihat kecil, tapi kalau dilakukan oleh seluruh siswa di sekolah, dampaknya akan sangat besar.</p>
        <p>Tag temanmu yang paling sering bilang, "Lapar banget!" tapi makannya malah bersisa.</p>
        <p>Stop Boros Pangan. Mulai dari piringmu. Mulai hari ini.</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-07-24 08:01:12'],
            ['Pengumuman', 'Pemanggilan Cadangan Lolos SPMB SMAN 1 Semarang', 'dadliooj0eg', 'Setelah daftar ulang selesai dan terdapat beberapa murid tidak daftar ulang, maka saat inilah kita memanggil cadangan lolos SPMB SMA Negeri 1 Semarang. Kita tunggu kedatangannya untuk...', '        <p>Setelah daftar ulang selesai dan terdapat beberapa murid tidak daftar ulang, maka saat inilah kita memanggil cadangan lolos SPMB SMA Negeri 1 Semarang.<br>Kita tunggu kedatangannya untuk daftar ulang dan menjadi bagian SMAN 1 Semarang</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-06-26 19:45:54'],
            ['Artikel', 'PUTIH: Film Pendek tentang Integritas dan Kejujuran', 'ddj7k_yrzrw', 'Kejujuran selalu mencari cara untuk bertahan. Ia juga mengingatkan bahwa kebenaran tidak akan mati kekeringan, melainkan bermekaran pada waktunya. Integritas tidak terbentuk di ruang hampa....', '        <p>Kejujuran selalu mencari cara untuk bertahan. Ia juga mengingatkan bahwa kebenaran tidak akan mati kekeringan, melainkan bermekaran pada waktunya.</p>
        <p>Integritas tidak terbentuk di ruang hampa. Ia harus dirawat (Ngopeni) melalui proses yang murni dan dieksekusi (Nglakoni) melalui tindakan nyata penolakan terhadap bibit korupsi sekecil apapun. Integritas tumbuh saat jalan pintas ditinggalkan.</p>
        <p>PUTIH<br>produced by:<br>SMAN 1 Semarang</p>
        <p>Cameraman: Zulfikar Adi Nugroho @fikkzt<br>DOP: ⁠⁠Natania Cheryl Aryasanti @natania_cheryl<br>Art Director: Annovit Nathael Putra annoiniitu<br>Actress: Ilmira Ichsanova @miranva._<br>Editor: Nur Zahra Alya Nabila @alyqhx</p>
        <p>@ahmadluthfi_official @official.kpk @inspektorat_jtg @suaraantikorupsi.kpk @aclc.kpk</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-09-12 00:28:13'],
            ['Artikel', 'SPMB Bukan Sekadar Pendaftaran, tetapi Awal Perjalanan Menemukan Tempat Bertumbuh', 'dyg7zfrefhg', 'Tidak semua yang indah harus dimiliki segera. Ada hal-hal yang tumbuh baik ketika dijaga dengan sabar, dihargai dengan tulus, dan dipertemukan pada waktu yang tepat. Begitu pula dengan masa...', '        <p>Tidak semua yang indah harus dimiliki segera. Ada hal-hal yang tumbuh baik ketika dijaga dengan sabar, dihargai dengan tulus, dan dipertemukan pada waktu yang tepat. Begitu pula dengan masa depan—SPMB bukan sekadar proses pendaftaran, tetapi awal perjalanan untuk menemukan tempat terbaik bertumbuh dan menggapai mimpi.<br>Mari siapkan dari sekarang SPMB SMA SMK N Provinsi Jawa Tengah</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-05-19 16:02:53'],
            ['Pengumuman', 'Pengumuman SPMB SMA Negeri 1 Semarang Tahun Pelajaran 2026/2027', 'dz2ncimjzdy', 'Pengumuman SPMB SMA Negeri 1 Semarang Tahun Pelajaran 2026/2027.', '        <p>Pengumuman SPMB SMA Negeri 1 Semarang Tahun Pelajaran 2026/2027.</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-06-21 22:39:40'],
            ['Kegiatan', 'Pra MPLS SMAN 1 Semarang: Kesan Pertama Siswa Baru', 'danszqjrt9k', 'kalau kamu first impression di SMANSA gimana? oiya, sudah dapat berapa teman baru hari ini? coba mention teman baru kamu di kolom komentar yuk!', '        <p>kalau kamu first impression di SMANSA gimana?<br>oiya, sudah dapat berapa teman baru hari ini? coba mention teman baru kamu di kolom komentar yuk!</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-07-10 20:32:58'],
            ['Kegiatan', 'Reuni Akbar 76 Aljiro Jadi Tonggak Penting Jejak Alumni SMANSA', 'dzg3xjuplqs', 'Hari ini menjadi tonggak penting perjalanan Reuni Akbar 76 Aljiro Smansa. Program Heritage Restoration sebagai wujud nyata pilar Leaving A Legacy Reuni Akbar 76 Aljiro Smansa resmi dimulai....', '        <p>Hari ini menjadi tonggak penting perjalanan Reuni Akbar 76 Aljiro Smansa. Program Heritage Restoration sebagai wujud nyata pilar Leaving A Legacy Reuni Akbar 76 Aljiro Smansa resmi dimulai. Ini adalah bukti nyata bahwa ikatan alumni tak pernah pudar, sebuah kolaborasi lintas generasi, dari alumni untuk alumni, dan untuk SMA Negeri 1 yang kita banggakan.</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-06-03 09:42:27'],
            ['Pengumuman', 'Informasi Daftar Ulang SPMB SMAN 1 Semarang', 'dz2olz4d8x0', 'Informasi Daftar Ulang SPMB SMAN 1 Semarang', '        <p>Informasi Daftar Ulang SPMB SMAN 1 Semarang</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-06-21 19:02:26'],
            ['Pengumuman', 'Helpdesk SPMB 2026 SMAN 1 Semarang Siap Membantu Calon Peserta Didik', 'dzhsu0wrf_e', 'Butuh solusi terkait SPMB 2026. Kami Tim Helpdesk siap membantu. Bisa bertanya live chat juga.', '        <p>Butuh solusi terkait SPMB 2026. Kami Tim Helpdesk siap membantu. Bisa bertanya live chat juga.</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-06-03 13:34:24'],
            ['Prestasi', 'Perwakilan SMANSA Berlaga di OSN Tingkat Kabupaten/Kota 2026', 'dy9c7dmicti', 'Selangkah lebih dekat menuju puncak prestasi. Selamat berjuang kepada perwakilan putra-putri terbaik SMANSA dalam ajang Olimpiade Sains Nasional Tingkat Kabupaten/Kota (OSN-K) 2026....', '        <p>Selangkah lebih dekat menuju puncak prestasi. Selamat berjuang kepada perwakilan putra-putri terbaik SMANSA dalam ajang Olimpiade Sains Nasional Tingkat Kabupaten/Kota (OSN-K) 2026.<br>Dedikasi, kerja keras, dan doa yang telah kalian tanam, semoga berbuah manis untuk kebanggaan diri, orang tua, dan almamater tercinta.<br>Tunjukkan kemampuan terbaik kalian dan mari kita bawa pulang prestasi! SMANSA, Jaya!</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-05-30 17:54:37'],
            ['Artikel', 'Perjalanan Sebuah Tim: Setiap Langkah Membawa Cerita', 'dzplenjzpdy', 'Bukan tentang menjadi yang terbaik. Ini tentang membuktikan bahwa setiap usaha, pengorbanan, dan proses yang kami lalui memiliki makna. Karena terkadang, yang paling meragukan hanyalah...', '        <p>Bukan tentang menjadi yang terbaik. Ini tentang membuktikan bahwa setiap usaha, pengorbanan, dan proses yang kami lalui memiliki makna. Karena terkadang, yang paling meragukan hanyalah mereka yang tidak pernah melihat bagaimana kami berjuang.</p>
        <p>kami ucapkan terimakasih kepada semua yang telah menjadi bagian dari perjalanan kami</p>
        <p>From the first step, creating a new chapter</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-06-06 15:09:11'],
            ['Pendidikan', 'In House Training 2026 Persiapkan Tahun Ajaran Baru 2026/2027', 'dardxcmv2no', 'Selama 2 hari (29–30 Juni 2026), Bapak/Ibu Guru SMA Negeri 1 Semarang berkolaborasi menyusun Kurikulum Satuan Pendidikan (KSP) dengan tema: "Penguatan Implementasi Pembelajaran Mendalam dan...', '        <p>Selama 2 hari (29–30 Juni 2026), Bapak/Ibu Guru SMA Negeri 1 Semarang berkolaborasi menyusun Kurikulum Satuan Pendidikan (KSP) dengan tema:<br>"Penguatan Implementasi Pembelajaran Mendalam dan Integrasi Program SMA Mantap serta Insersi Koperasi dalam KSP"</p>
        <p>Aula Kecil SMA N 1 Semarang<br>Bersama Narasumber BBPMP &amp; Pengawas Sekolah<br>Sinergi seluruh keluarga besar SMANSA</p>
        <p>Karena pendidikan hebat dimulai dari guru yang terus belajar.</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-07-02 08:56:49'],
            ['Kegiatan', 'Zulkifli Hasan Kunjungi SMAN 1 Semarang dan Perkenalkan Program Makan Bergizi Gratis', 'dxlfdg3etpk', 'Pagi itu, Kamis, 23 April 2026, lapangan SMAN 01 Semarang tidak sekadar menjadi tempat upacara. Sejak matahari masih hangat di ufuk timur, ratusan siswa kelas X dan XI sudah berkumpul...', '        <p>Pagi itu, Kamis, 23 April 2026, lapangan SMAN 01 Semarang tidak sekadar menjadi tempat upacara. Sejak matahari masih hangat di ufuk timur, ratusan siswa kelas X dan XI sudah berkumpul dengan rasa penasaran yang sulit disembunyikan. Bisik-bisik kecil berubah menjadi riuh tepuk tangan saat Zulkifli Hasan melangkah masuk ke tengah lapangan, membawa sesuatu yang lebih dari sekadar kunjungan resmi.</p>
        <p>Hari itu, yang dibawa adalah cerita tentang makanan, gizi, dan masa depan. Program MBG (Makan Bergizi Gratis) diperkenalkan bukan sebagai kebijakan yang jauh dari keseharian, melainkan sebagai sesuatu yang dekat dengan kehidupan para siswa. Dengan gaya santai, Zulkifli Hasan mengajak mereka berbicara, bukan hanya mendengar. Beberapa siswa dipanggil ke depan, diajak berdialog langsung, bahkan sempat disambut gelak tawa ringan dari teman-temannya. Suasana yang awalnya formal perlahan mencair kemudian mengalir seperti percakapan daripada sosialisasi.</p>
        <p>Ketika sesi tanya jawab usai, jarak antara “menteri” dan “murid” seperti menghilang. Siswa berbondong-bondong maju, mengangkat ponsel, mengabadikan momen yang mungkin akan mereka ceritakan kembali nanti. Di tengah keramaian itu, kunjungan singkat terasa lebih hidup. Bukan hanya sekadar agenda, tetapi pengalaman berharga.</p>
        <p>Di sisi lain, pembahasan yang diangkat tetap menyentuh hal penting. Tentang kualitas makanan, tentang distribusi, dan tentang pengawasan yang tidak boleh longgar. Dalam salah satu jawabannya, ia menegaskan, “Distribusi memang harus dipercepat, tapi tetap diiringi pengawasan yang ketat. Setiap program yang menjangkau ribuan siswa akan terus dievaluasi, bahkan bisa dihentikan sementara jika ditemukan masalah di lapangan. Selain itu, kami juga menetapkan standar kesehatan dan gizi yang wajib dipenuhi, supaya makanan yang diterima siswa tidak hanya cepat sampai, tetapi juga aman, bergizi, dan layak dikonsumsi.”</p>
        <p>Tak lama kemudian, Zulkifli Hasan meninggalkan lingkungan sekolah. Riuh yang tadi memenuhi lapangan perlahan mereda, tetapi jejaknya tertinggal di dalam obrolan kecil, dalam rasa penasaran, dan dalam kesadaran baru bahwa apa yang mereka jalani sehari-hari ternyata terhubung dengan sesuatu yang lebih besar.</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-04-26 14:00:01'],
            ['Artikel', 'Adakah Kenangan Selama di SMANSA?', 'daujzrixxtj', 'adakah kenangan apa saja selama di sini?', '        <p>adakah kenangan apa saja selama di sini?</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-07-03 13:54:48'],
            ['Kegiatan', 'Perpisahan Alumni SMANSA Muda: Topi Terbang Menyambut Masa Depan', 'dx8swffrhki', 'Hari ini bukan sekadar perpisahan, tapi awal dari perjalanan yang sesungguhnya. Saat topi-topi terlepas dan terbang ke langit, terselip doa, harapan, dan mimpi yang pernah tumbuh di...', '        <p>Hari ini bukan sekadar perpisahan, tapi awal dari perjalanan yang sesungguhnya. Saat topi-topi terlepas dan terbang ke langit, terselip doa, harapan, dan mimpi yang pernah tumbuh di ruang-ruang kelas.</p>
        <p>Hei Alumni SMANSA Muda, jangan takut pada masa depan, karena masa depan dibangun oleh keberanian.<br>Tetap rendah hati saat tinggi, tetap teguh saat diuji.</p>
        <p>Selamat melangkah<br>Doa terbaik dari kami untukmu<br>Alumniku</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-05-05 14:22:16'],
            ['Pengumuman', 'Persiapan Calon Murid SMP Menyambut SPMB SMA/SMK Negeri Jawa Tengah 2026', 'dydryktkysq', 'Masa depan tidak datang begitu saja, ia dipersiapkan dengan langkah yang penuh keyakinan. Untuk kalian murid SMP, para pejuang pendidikan, saatnya bersiap menyambut Seleksi Penerimaan Murid...', '        <p>Masa depan tidak datang begitu saja, ia dipersiapkan dengan langkah yang penuh keyakinan.<br>Untuk kalian murid SMP, para pejuang pendidikan, saatnya bersiap menyambut Seleksi Penerimaan Murid Baru (SPMB) SMA/SMK Negeri Provinsi Jawa Tengah.</p>
        <p>Doa, usaha, dan harapan terbaik, semoga setiap langkah membawa kalian menuju sekolah impian.<br>Tetap percaya pada proses, karena perjalanan hebat selalu dimulai dari keberanian untuk mencoba.</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-05-18 09:48:43'],
            ['Pendidikan', 'Webinar Alumni dan Akademisi SMAN 1 Semarang Sambut Hari Kebangkitan Nasional 2026', 'dygp1i7vwz4', 'Dalam semangat Hari Kebangkitan Nasional 2026, alumni, akademisi, pendidik, dan generasi muda SMAN 1 Semarang bersatu dalam satu ruang inspirasi untuk membangun generasi menuju Indonesia...', '        <p>Dalam semangat Hari Kebangkitan Nasional 2026, alumni, akademisi, pendidik, dan generasi muda SMAN 1 Semarang bersatu dalam satu ruang inspirasi untuk membangun generasi menuju Indonesia Emas 2045</p>
        <p>Rabu, 20 Mei 2026 Live Webinar via Zoom</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-05-19 09:44:40'],
            ['Kegiatan', 'Are You Ready: Menuju Reuni Akbar Aljiro SMANSA', 'dcn24mvvmxd', 'Are You Ready !?!?!?', '        <p>Are You Ready !?!?!?</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-08-19 16:25:38'],
            ['Kegiatan', 'Festival Karakter Pelajar 2026: Mancing Bareng Universitas Stekom', 'dz_6odhpd7s', 'MANCING BARENG UNIV STEKOM Bukan sekadar mencari ikan, tapi juga melatih kesabaran, fokus, dan kebersamaan! Yuk, ramaikan keseruan FESTIVAL KARAKTER PELAJA. Saatnya berkumpul, berkompetisi...', '        <p>MANCING BARENG UNIV STEKOM</p>
        <p>Bukan sekadar mencari ikan, tapi juga melatih kesabaran, fokus, dan kebersamaan!</p>
        <p>Yuk, ramaikan keseruan FESTIVAL KARAKTER PELAJA. Saatnya berkumpul, berkompetisi secara sportif, dan menciptakan pengalaman seru yang tak terlupakan.</p>
        <p>Siapkan umpan terbaikmu, ajak teman-temanmu, dan rasakan sensasi strike bersama!</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-06-25 13:27:15'],
            ['Kegiatan', 'SMAN 1 Semarang Terpilih dalam Program Mo Show Bersama BNNP Jateng dan UDINUS', 'da2lyjsb3rt', 'Penasaran gimana keseruan episode kali ini? Stay tune hanya di TVKU', '        <p>Penasaran gimana keseruan episode kali ini? Stay tune hanya di TVKU</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-07-16 19:00:07'],
            ['Artikel', 'Kenalan dengan Siswa SMANSA yang Gemar Menari', 'del80rfrktm', 'Pengen kenal lebih jauh atau penasaran apa benar cappucino buatan Guilia numero uno? Drop pertanyaanmu di kolom komen yaa!', '        <p>Pengen kenal lebih jauh atau penasaran apa benar cappucino buatan Guilia numero uno? Drop pertanyaanmu di kolom komen yaa!</p>
        <p><em>Sumber: Instagram resmi @sman1semarang.</em></p>', '2026-10-17 18:05:47'],
        ];

        $data = [];
        foreach ($sumber as [$kategori, $judul, $kode, $subteks, $konten, $tanggal]) {
            $data[] = [
                'judul'      => $judul,
                'slug'       => url_title($judul, '-', true) . '-' . $kode,
                'kategori'   => $kategori,
                'subteks'    => $subteks,
                'konten'     => $konten,
                'thumbnail'  => null,
                'status'     => 'published',
                'user_id'    => 1,
                'created_at' => $tanggal,
                'updated_at' => $tanggal,
            ];
        }

        $this->db->table('berita')->insertBatch($data);
    }
}
