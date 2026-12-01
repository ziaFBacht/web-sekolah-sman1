<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Profil<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- Foto Borderless -->
<div class="w-full h-64 md:h-[400px] bg-gray-700 relative">
    <img src="<?= base_url('assets/images/sman_1_semarang.jpg') ?>" alt="Banner Sekolah" class="w-full h-full object-cover">
</div>

<!-- Tengah -->
<div class="container mx-auto px-6 py-16 max-w-4xl text-center">
    <h2 class="text-3xl font-bold text-gray-900 mb-6">PRIMA DALAM PRESTASI, SANTUN DALAM PERILAKU</h2>
    <p class="text-lg text-gray-600 leading-relaxed">
        Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore.
    </p>
</div>

<!-- Layout Zig-Zag -->
<div class="container mx-auto px-6 pb-24 max-w-5xl">
    
    <!-- Zig-Zag 1: Teks Kiri, Gambar Kanan -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center mb-20">
        <div class="order-2 md:order-1">
            <h3 class="text-2xl font-bold text-gray-900 mb-4">Visi</h3>
            <p class="text-gray-600 leading-relaxed">
                Terbentuknya insan yang unggul dalam iman dan taqwa, ilmu pengetahuan dan teknologi, mandiri, berwawasan lingkungan, berbudaya, serta berkompetensi global selaras dengan Tujuan Pendidikan Nasional
            </p>
        </div>
        <div class="order-1 md:order-2">
            <!-- Ganti dengan tag img asli saat foto sudah tersedia -->
            <div class="w-full aspect-video bg-black rounded shadow-lg flex items-center justify-center">
                <span class="text-white/50 font-semibold">Placeholder Gambar</span>
            </div>
        </div>
    </div>

    <!-- Zig-Zag 2: Gambar Kiri, Teks Kanan -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
        <!-- class order-1 pada mobile agar gambar tampil lebih dulu di layar kecil, namun di layar besar (md) urutannya dikembalikan ke kiri -->
        <div class="order-1">
            <!-- Ganti dengan tag img asli saat foto sudah tersedia -->
            <div class="w-full aspect-video bg-black rounded shadow-lg flex items-center justify-center">
                <span class="text-white/50 font-semibold">Placeholder Gambar</span>
            </div>
        </div>
        <div class="order-2">
            <h3 class="text-2xl font-bold text-gray-900 mb-4">Misi</h3>
            <p class="text-gray-600 leading-relaxed">
                <ol type="1" class="list-decimal list-inside mb-4">
                    <li>Melaksanakan kegiatan untuk meningkatkan akhlak mulia yang berlandaskan keimanan dan ketaqwaan kepada Tuhan Yang Maha Esa.</li>
                    <li>Melaksanakan pembelajaran, pelatihan, dan pembimbingan yang bermakna pada siswa untuk menguasai ilmu pengetahuan dan teknologi.</li>
                    <li>Melaksanakan kebiasaan mandiri melalui kegiatan identifikasi, pengembangan dan fasilitasi pencapaian prestasi minat dan bakat siswa.</li>
                    <li>Menerapkan budaya peduli lingkungan melalui program sekolah adiwiyata.</li>
                    <li>Menumbuhkembangkan cinta budaya bangsa melalui sekolah adipangastuti dan kegiatan ekstrakurikuler.</li>
                    <li>Membangun kompetensi global (kemampuan berpikir kreatif, berpikir kritis, berkomunikasi, dan berkolaborasi) melalui kegiatan pembelajaran Projek Penguatan Profil Pelajar Pancasila (P5).</li>
                </ol>
            </p>
        </div>
    </div>

</div>

<?= $this->endSection() ?>