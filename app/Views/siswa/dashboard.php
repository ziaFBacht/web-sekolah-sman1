<?= $this->extend('layouts/siswa') ?>

<?= $this->section('content') ?>

<div class="p-6 md:p-8">
    <h1 class="text-2xl font-bold text-gray-800 mb-2">Halo, <?= esc($profil['nama_lengkap'] ?? session()->get('username')) ?>!</h1>
    <p class="text-sm text-gray-500 mb-6">Selamat datang di portal informasi dan apresiasi SMAN 1 Semarang.</p>

    <!-- Notifikasi Flashdata -->
    <?php if (session()->getFlashdata('success')): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
            <i class="fas fa-check-circle mr-2"></i><?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- KOLOM KIRI: Form Pengajuan Prestasi -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 bg-blue-50/50">
                    <h2 class="text-lg font-bold text-blue-800"> Pengajuan Prestasi</h2>
                </div>
                <div class="p-6">
                    <form action="<?= base_url('siswa/prestasi/store') ?>" method="POST" class="space-y-4">
                        <div>
                            <label class="block text-sm font-semibold mb-1 text-gray-700">Nama/Judul Prestasi</label>
                            <input type="text" name="judul_prestasi" required placeholder="Juara 1 Lomba Puisi Nasional" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring focus:ring-blue-200 outline-none text-sm">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-1 text-gray-700">Kategori Lomba</label>
                            <select name="kategori" required class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring focus:ring-blue-200 outline-none text-sm">
                                <option value="">-- Pilih Kategori --</option>
                                <option value="Akademik">Sains & Akademik</option>
                                <option value="Olahraga">Olahraga</option>
                                <option value="Seni">Seni & Budaya</option>
                                <option value="Lainnya">Keterampilan Lainnya</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-1 text-gray-700">Link Google Drive</label>
                            <p class="text-[10px] text-gray-500 mb-1 leading-tight">Masukkan link Drive berisi foto sertifikat, piala, atau dokumentasi saat Anda berlomba. Pastikan aksesnya di-set ke "Anyone with the link".</p>
                            <input type="url" name="link_drive" required placeholder="https://drive.google.com/..." class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring focus:ring-blue-200 outline-none text-sm">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-1 text-gray-700">Deskripsi Singkat</label>
                            <textarea name="deskripsi_singkat" rows="3" required placeholder="Ceritakan sedikit tentang lomba ini..." class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring focus:ring-blue-200 outline-none text-sm"></textarea>
                        </div>

                        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 rounded-lg transition shadow-sm mt-4">
                            Ajukan Prestasi
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- KOLOM KANAN: Tabel Riwayat Pengajuan -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/80">
                    <h2 class="text-lg font-bold text-gray-800">Riwayat Pengajuan Anda</h2>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-white border-b text-gray-500 text-xs uppercase tracking-wider">
                                <th class="px-6 py-4 font-semibold">Tanggal</th>
                                <th class="px-6 py-4 font-semibold">Nama Prestasi</th>
                                <th class="px-6 py-4 font-semibold text-center">Bukti</th>
                                <th class="px-6 py-4 font-semibold">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-gray-700 text-sm">
                            <?php if (empty($riwayat_prestasi)): ?>
                                <tr>
                                    <td colspan="4" class="text-center py-10 text-gray-500">
                                        <i class="fas fa-box-open text-3xl mb-3 opacity-50 block"></i>
                                        Anda belum memiliki riwayat pengajuan prestasi.
                                    </td>
                                </tr>
                            <?php endif; ?>
                            
                            <?php foreach ($riwayat_prestasi as $rp): ?>
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 whitespace-nowrap text-gray-500 text-xs">
                                    <?= date('d M Y', strtotime($rp['created_at'])) ?>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-bold text-gray-900 mb-0.5"><?= esc($rp['judul_prestasi']) ?></div>
                                    <div class="text-xs bg-gray-100 text-gray-600 px-2 py-0.5 rounded inline-block"><?= esc($rp['kategori']) ?></div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <a href="<?= esc($rp['link_drive']) ?>" target="_blank" class="text-blue-500 hover:text-blue-700 bg-blue-50 p-2 rounded-full inline-flex items-center justify-center w-8 h-8 transition" title="Buka Link Drive">
                                        <i class="fas fa-external-link-alt text-xs"></i>
                                    </a>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <?php 
                                        $badgeClass = '';
                                        $iconClass = '';
                                        if ($rp['status'] == 'pending') {
                                            $badgeClass = 'bg-yellow-100 text-yellow-800 border-yellow-200';
                                            $iconClass = 'fa-clock';
                                        } elseif ($rp['status'] == 'approved') {
                                            $badgeClass = 'bg-green-100 text-green-800 border-green-200';
                                            $iconClass = 'fa-check-circle';
                                        } elseif ($rp['status'] == 'rejected') {
                                            $badgeClass = 'bg-red-100 text-red-800 border-red-200';
                                            $iconClass = 'fa-times-circle';
                                        }
                                    ?>
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-bold border uppercase tracking-wide <?= $badgeClass ?>">
                                        <i class="fas <?= $iconClass ?> mr-1"></i> <?= esc($rp['status']) ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>

<?= $this->endSection() ?>