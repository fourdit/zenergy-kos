<?php require_once APP_PATH . '/views/components/header.php'; ?>

<div class="container" style="padding: 2rem 0; max-width: 800px;">
    
    <!-- Header -->
    <div style="margin-bottom: 2rem;">
        <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 0.5rem;">
            <a href="<?= BASE_URL ?>/penjaga/detailRumah/<?= $kamar['id_rumah'] ?>" style="color: var(--gray-600); font-size: 1.5rem;">
                ←
            </a>
            <h1 class="page-title" style="margin: 0;">Catatan Penggunaan Listrik</h1>
        </div>
        <p class="page-subtitle"><?= $kamar['nama_kamar'] ?> - Minggu <?= $minggu ?></p>
        <p style="font-size: 0.875rem; color: var(--gray-600);"><?= $date_range['text'] ?></p>
    </div>

    <!-- Form -->
    <form method="POST" action="<?= BASE_URL ?>/penjaga/inputCatatan/<?= $kamar['id_kamar'] ?>/<?= $minggu ?>?bulan=<?= $bulan ?>&tahun=<?= $tahun ?>">
        
        <input type="hidden" id="harga-per-kwh" value="<?= $kamar['harga_per_kwh'] ?>">

        <!-- Section: Data Alat Elektronik -->
        <div class="card mb-3">
            <h3 style="margin-bottom: 1.5rem;">Data Alat Elektronik</h3>

            <div id="alat-container">
                <!-- Alat 1 Default -->
                <div class="card alat-form" data-index="0" style="background: var(--gray-50); margin-bottom: 1rem; position: relative;">
                    <div class="grid grid-cols-2 gap-md">
                        <div class="form-group">
                            <label class="form-label required">Nama Alat Elektronik</label>
                            <input type="text" name="alat_nama[]" class="form-input" placeholder="Contoh: Kulkas Mini" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label required">Jumlah</label>
                            <input type="number" name="alat_jumlah[]" class="form-input" value="1" min="1" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label required">Daya (Watt)</label>
                            <input type="number" name="alat_daya[]" class="form-input" placeholder="500" min="1" required onchange="hitungPreview()">
                        </div>
                        <div class="form-group">
                            <label class="form-label required">Durasi (Jam/Minggu)</label>
                            <input type="number" name="alat_durasi[]" class="form-input" placeholder="168" min="1" step="0.1" required onchange="hitungPreview()">
                        </div>
                    </div>
                </div>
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
                    <p style="font-size: 1.5rem; font-weight: 700;"><span id="preview-kwh">0</span> kWh</p>
                </div>
                <div>
                    <p style="font-size: 0.875rem; color: var(--gray-600); margin-bottom: 0.25rem;">Estimasi Biaya</p>
                    <p style="font-size: 1.5rem; font-weight: 700; color: var(--primary-orange);"><span id="preview-biaya">Rp 0</span></p>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div style="display: flex; gap: 1rem; justify-content: flex-end;">
            <a href="<?= BASE_URL ?>/penjaga/detailRumah/<?= $kamar['id_rumah'] ?>" class="btn btn-outline">
                Batal
            </a>
            <button type="submit" class="btn btn-primary">
                💾 Simpan Catatan
            </button>
        </div>
    </form>
    
</div>

<script src="<?= JS_URL ?>/script.js"></script>

<?php require_once APP_PATH . '/views/components/footer.php'; ?>