<?php require_once APP_PATH . '/views/components/header.php'; ?>

<div class="container" style="padding: 2rem 0; max-width: 800px;">
    
    <!-- Header -->
    <div style="margin-bottom: 2rem;">
        <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 0.5rem;">
            <a href="<?= BASE_URL ?>/penjaga/detailRumah/<?= $catatan['id_rumah'] ?>" style="color: var(--gray-600); font-size: 1.5rem;">
                ←
            </a>
            <h1 class="page-title" style="margin: 0;">Edit Catatan Penggunaan Listrik</h1>
        </div>
        <p class="page-subtitle"><?= $catatan['nama_kamar'] ?> - Minggu <?= $catatan['minggu'] ?></p>
        <p style="font-size: 0.875rem; color: var(--gray-600);"><?= $date_range['text'] ?></p>
    </div>

    <!-- Form -->
    <form method="POST" action="<?= BASE_URL ?>/penjaga/editCatatan/<?= $catatan['id_catatan'] ?>">
        
        <input type="hidden" id="harga-per-kwh" value="<?= $catatan['harga_per_kwh'] ?>">

        <!-- Section: Data Alat Elektronik -->
        <div class="card mb-3">
            <h3 style="margin-bottom: 1.5rem;">Data Alat Elektronik</h3>

            <div id="alat-container">
                <?php foreach ($alat_list as $index => $alat): ?>
                    <div class="card alat-form" data-index="<?= $index ?>" data-alat-id="<?= $alat['id_alat'] ?>" 
                         style="background: var(--gray-50); margin-bottom: 1rem; position: relative;">
                        
                        <button type="button" class="btn btn-sm btn-danger" onclick="hapusFormAlat(this)"
                                style="position: absolute; top: 1rem; right: 1rem;">
                            🗑️
                        </button>

                        <input type="hidden" name="alat_id[]" value="<?= $alat['id_alat'] ?>">

                        <div class="grid grid-cols-2 gap-md">
                            <div class="form-group">
                                <label class="form-label required">Nama Alat Elektronik</label>
                                <input type="text" name="alat_nama[]" class="form-input" 
                                       value="<?= $alat['nama_alat'] ?>" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label required">Jumlah</label>
                                <input type="number" name="alat_jumlah[]" class="form-input" 
                                       value="<?= $alat['jumlah'] ?>" min="1" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label required">Daya (Watt)</label>
                                <input type="number" name="alat_daya[]" class="form-input" 
                                       value="<?= $alat['daya_watt'] ?>" min="1" required onchange="hitungPreview()">
                            </div>
                            <div class="form-group">
                                <label class="form-label required">Durasi (Jam/Minggu)</label>
                                <input type="number" name="alat_durasi[]" class="form-input" 
                                       value="<?= $alat['durasi_jam_perminggu'] ?>" min="1" step="0.1" required onchange="hitungPreview()">
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <button type="button" class="btn btn-outline btn-block" onclick="tambahFormAlat()">
                + Tambah Alat
            </button>
        </div>

        <!-- Preview Perhitungan -->
        <div class="card mb-3" style="background: linear-gradient(135deg, rgba(0, 180, 216, 0.1) 0%, rgba(255, 140, 66, 0.1) 100%);">
            <h4 style="margin-bottom: 1rem;">Preview Perhitungan</h4>
            <div class="grid grid-cols-2 gap-md">
                <div>
                    <p style="font-size: 0.875rem; color: var(--gray-600); margin-bottom: 0.25rem;">Total kWh Minggu Ini</p>
                    <p style="font-size: 1.5rem; font-weight: 700;"><span id="preview-kwh"><?= formatDesimal($catatan['total_kwh'], 2) ?></span> kWh</p>
                </div>
                <div>
                    <p style="font-size: 0.875rem; color: var(--gray-600); margin-bottom: 0.25rem;">Estimasi Biaya</p>
                    <p style="font-size: 1.5rem; font-weight: 700; color: var(--primary-orange);"><span id="preview-biaya"><?= formatRupiah($catatan['total_kwh'] * $catatan['harga_per_kwh']) ?></span></p>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div style="display: flex; gap: 1rem; justify-content: flex-end;">
            <a href="<?= BASE_URL ?>/penjaga/detailRumah/<?= $catatan['id_rumah'] ?>" class="btn btn-outline">
                Batal
            </a>
            <button type="submit" class="btn btn-primary">
                💾 Simpan Perubahan
            </button>
        </div>
    </form>
    
</div>

<script src="<?= JS_URL ?>/script.js"></script>
<script>
// Initialize preview on load
document.addEventListener('DOMContentLoaded', function() {
    hitungPreview();
});
</script>

<?php require_once APP_PATH . '/views/components/footer.php'; ?>