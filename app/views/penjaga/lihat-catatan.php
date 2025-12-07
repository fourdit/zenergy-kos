<?php require_once APP_PATH . '/views/components/header.php'; ?>

<div class="container" style="padding: 2rem 0; max-width: 900px;">
    
    <!-- Header -->
    <div style="margin-bottom: 2rem;">
        <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 0.5rem;">
            <a href="<?= BASE_URL ?>/penjaga/detailRumah/<?= $kamar['id_rumah'] ?>" style="color: var(--gray-600); font-size: 1.5rem;">
                ←
            </a>
            <h1 class="page-title" style="margin: 0;">Catatan Mingguan Penggunaan Listrik</h1>
        </div>
        <p class="page-subtitle"><?= $kamar['nama_kamar'] ?></p>
    </div>

    <!-- Month Navigator -->
    <div style="display: flex; align-items: center; justify-content: center; gap: 1rem; margin-bottom: 2rem;">
        <button onclick="navigateBulan('prev')" class="btn btn-outline btn-sm">←</button>
        <span style="font-weight: 600;"><?= $nama_bulan ?> <?= $tahun ?></span>
        <button onclick="navigateBulan('next')" class="btn btn-outline btn-sm">→</button>
    </div>

    <!-- Week Tabs -->
    <div class="week-tabs">
        <?php for ($m = 1; $m <= 5; $m++): ?>
            <button type="button" 
                    class="week-tab <?= $m == $minggu ? 'active' : '' ?> <?= !in_array($m, $minggu_terisi) ? 'disabled' : '' ?>"
                    onclick="window.location.href='<?= BASE_URL ?>/penjaga/lihatCatatan/<?= $kamar['id_kamar'] ?>?bulan=<?= $bulan ?>&tahun=<?= $tahun ?>&minggu=<?= $m ?>'" 
                    <?= !in_array($m, $minggu_terisi) ? 'disabled' : '' ?>>
                Minggu <?= $m ?>
            </button>
        <?php endfor; ?>
    </div>

    <?php if ($catatan): ?>
        <!-- Detail Section -->
        <div class="card mb-3">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                <div>
                    <h3 style="margin: 0;"><?= $date_range['text'] ?></h3>
                </div>
                <a href="<?= BASE_URL ?>/penjaga/editCatatan/<?= $catatan['id_catatan'] ?>" class="btn btn-primary">
                    ✏️ Edit Catatan
                </a>
            </div>

            <!-- Summary -->
            <div class="grid grid-cols-2 gap-md mb-3" style="background: var(--gray-50); padding: 1rem; border-radius: 8px;">
                <div>
                    <p style="font-size: 0.875rem; color: var(--gray-600); margin-bottom: 0.25rem;">Total kWh</p>
                    <p style="font-size: 1.5rem; font-weight: 700;"><?= formatDesimal($total_kwh, 2) ?> kWh</p>
                </div>
                <div>
                    <p style="font-size: 0.875rem; color: var(--gray-600); margin-bottom: 0.25rem;">Biaya Listrik</p>
                    <p style="font-size: 1.5rem; font-weight: 700; color: var(--primary-orange);"><?= formatRupiah($biaya) ?></p>
                </div>
            </div>

            <!-- Tabel Alat Elektronik -->
            <table class="table">
                <thead>
                    <tr>
                        <th>Nama Elektronik</th>
                        <th style="text-align: center;">Jumlah</th>
                        <th style="text-align: center;">Durasi</th>
                        <th style="text-align: center;">Daya</th>
                        <th style="text-align: right;">kWh</th>
                        <th style="text-align: right;">Biaya</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($alat_list as $alat): ?>
                        <tr>
                            <td><?= $alat['nama_alat'] ?></td>
                            <td style="text-align: center;"><?= $alat['jumlah'] ?></td>
                            <td style="text-align: center;"><?= formatDesimal($alat['durasi_jam_perminggu'], 0) ?> jam/minggu</td>
                            <td style="text-align: center;"><?= $alat['daya_watt'] ?> watt</td>
                            <td style="text-align: right; font-weight: 600;"><?= formatDesimal($alat['kwh_perminggu'], 2) ?> kWh</td>
                            <td style="text-align: right; font-weight: 600; color: var(--primary-orange);">
                                <?= formatRupiah($alat['kwh_perminggu'] * $kamar['harga_per_kwh']) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot style="background: var(--gray-50); font-weight: 600;">
                    <tr>
                        <td colspan="4" style="text-align: right;">TOTAL:</td>
                        <td style="text-align: right; color: var(--primary-orange);"><?= formatDesimal($total_kwh, 2) ?> kWh</td>
                        <td style="text-align: right; color: var(--primary-orange);"><?= formatRupiah($biaya) ?></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    <?php else: ?>
        <div class="card" style="text-align: center; padding: 3rem;">
            <p style="color: var(--gray-600); font-size: 1.125rem;">Belum ada catatan untuk minggu ini</p>
            <a href="<?= BASE_URL ?>/penjaga/inputCatatan/<?= $kamar['id_kamar'] ?>/<?= $minggu ?>?bulan=<?= $bulan ?>&tahun=<?= $tahun ?>" 
               class="btn btn-primary" style="margin-top: 1rem;">
                + Tambah Catatan
            </a>
        </div>
    <?php endif; ?>
    
</div>

<?php require_once APP_PATH . '/views/components/footer.php'; ?>