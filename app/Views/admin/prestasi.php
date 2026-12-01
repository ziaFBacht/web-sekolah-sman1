<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="p-6 md:p-8">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Review Prestasi Siswa</h1>
            <p class="text-sm text-gray-500">Validasi dan kelola ajuan prestasi dari siswa</p>
        </div>
    </div>

    <!-- Notifikasi Flashdata -->
    <?php if (session()->getFlashdata('success')): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 border-b text-gray-500 text-xs uppercase tracking-wider">
                        <th class="px-6 py-4 font-semibold">Tanggal</th>
                        <th class="px-6 py-4 font-semibold">Siswa</th>
                        <th class="px-6 py-4 font-semibold">Detail Prestasi</th>
                        <th class="px-6 py-4 font-semibold text-center">Bukti Link</th>
                        <th class="px-6 py-4 font-semibold text-center">Status</th>
                        <th class="px-6 py-4 font-semibold text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm text-gray-700">
                    <?php if (empty($prestasi)): ?>
                        <tr><td colspan="6" class="text-center py-8 text-gray-500">Belum ada ajuan prestasi.</td></tr>
                    <?php endif; ?>
                    
                    <?php foreach ($prestasi as $row): ?>
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 whitespace-nowrap text-xs"><?= date('d M Y', strtotime($row['created_at'])) ?></td>
                        <td class="px-6 py-4">
                            <div class="font-bold text-gray-900"><?= esc($row['nama_lengkap'] ?? $row['username']) ?></div>
                            <div class="text-xs text-gray-500">NISN: <?= esc($row['nisn'] ?? '-') ?></div>
                        </td>
                        <td class="px-6 py-4 max-w-xs">
                            <div class="font-bold text-blue-700 mb-1"><?= esc($row['judul_prestasi']) ?></div>
                            <div class="text-xs text-gray-600 line-clamp-2" title="<?= esc($row['deskripsi_singkat']) ?>">
                                <?= esc($row['deskripsi_singkat']) ?>
                            </div>
                            <span class="inline-block mt-1 bg-gray-100 text-gray-600 px-2 py-0.5 rounded text-[10px] uppercase font-bold"><?= esc($row['kategori']) ?></span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <a href="<?= esc($row['link_drive']) ?>" target="_blank" class="text-blue-500 hover:text-blue-700 bg-blue-50 p-2 rounded-full inline-flex items-center justify-center transition" title="Lihat Bukti Drive">
                                <i class="fas fa-external-link-alt"></i>
                            </a>
                        </td>
                        <td class="px-6 py-4 text-center whitespace-nowrap">
                            <?php 
                                $badge = ['pending' => 'bg-yellow-100 text-yellow-800', 'approved' => 'bg-green-100 text-green-800', 'rejected' => 'bg-red-100 text-red-800'];
                            ?>
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold uppercase <?= $badge[$row['status']] ?>">
                                <?= esc($row['status']) ?>
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center whitespace-nowrap space-x-1">
                            <?php if ($row['status'] === 'pending'): ?>
                                <a href="<?= base_url('admin/prestasi/approve/' . $row['id']) ?>" onclick="return confirm('Setujui prestasi ini?')" class="bg-green-500 hover:bg-green-600 text-white p-2 rounded transition" title="Approve">
                                    <i class="fas fa-check"></i>
                                </a>
                                <a href="<?= base_url('admin/prestasi/reject/' . $row['id']) ?>" onclick="return confirm('Tolak prestasi ini?')" class="bg-red-500 hover:bg-red-600 text-white p-2 rounded transition" title="Reject">
                                    <i class="fas fa-times"></i>
                                </a>
                            <?php elseif ($row['status'] === 'approved'): ?>
                                <!-- Tombol Integrasi ke Berita (Step 4) -->
                                <a href="<?= base_url('admin/berita') ?>?auto_judul=<?= urlencode($row['judul_prestasi']) ?>&auto_kategori=Prestasi&auto_konten=<?= urlencode($row['deskripsi_singkat']) ?>" class="bg-indigo-600 hover:bg-indigo-700 text-white px-3 py-1.5 rounded text-xs font-bold transition shadow-sm flex items-center justify-center">
                                    <i class="fas fa-newspaper mr-1"></i> Jadikan Berita
                                </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>