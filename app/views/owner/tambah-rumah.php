<?php require_once APP_PATH . '/views/components/header.php'; ?>

<div class="container" style="padding: 2rem 0; max-width: 900px;">
    
    <!-- Breadcrumb -->
    <div class="breadcrumb">
        <a href="<?= BASE_URL ?>/owner/dashboard">Dashboard</a>
        <span class="breadcrumb-separator">›</span>
        <span>Pendaftaran Rumah Kos</span>
    </div>

    <!-- Header -->
    <div style="margin-bottom: 2rem;">
        <h1 class="page-title">Tambah Rumah Baru</h1>
        <p class="page-subtitle">Lengkapi informasi Rumah Anda</p>
    </div>

    <!-- Form -->
    <form method="POST" action="<?= BASE_URL ?>/owner/tambahRumah" enctype="multipart/form-data">
        
        <!-- Section 1: Informasi Dasar -->
        <div class="card mb-3">
            <div style="display: flex; gap: 1rem; align-items: start; margin-bottom: 1.5rem;">
                <div style="width: 48px; height: 48px; background: rgba(255, 140, 66, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                    ℹ️
                </div>
                <div>
                    <h3 style="margin-bottom: 0.25rem;">Informasi Dasar</h3>
                    <p style="font-size: 0.875rem; color: var(--gray-600);">Detail utama properti Anda</p>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-md">
                <div class="form-group">
                    <label class="form-label required">Nama Rumah</label>
                    <input type="text" name="nama_rumah" class="form-input" 
                           placeholder="Contoh: Kos Melati Residence" required>
                    <small class="form-helper">Gunakan nama yang menarik dan mudah diingat</small>
                </div>

                <div class="form-group">
                    <label class="form-label required">Harga Listrik per kWh</label>
                    <div class="input-group">
                        <span class="input-prefix">Rp</span>
                        <input type="number" name="harga_per_kwh" class="form-input" 
                               placeholder="1500" min="1" step="0.01" required>
                    </div>
                    <div style="background: rgba(0, 180, 216, 0.1); padding: 0.75rem; border-radius: 8px; margin-top: 0.5rem;">
                        <small style="color: var(--primary-cyan); font-size: 0.75rem;">
                            💡 Harga ini akan digunakan untuk menghitung estimasi biaya listrik penghuni
                        </small>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Kapasitas VA</label>
                <input type="number" name="kapasitas_va" class="form-input" 
                       placeholder="2200" value="2200" min="450">
            </div>

            <div class="form-group">
                <label class="form-label">Foto Rumah</label>
                <div style="border: 2px dashed var(--gray-300); border-radius: 8px; padding: 2rem; text-align: center;">
                    <div style="font-size: 3rem; margin-bottom: 1rem;">☁️</div>
                    <p style="margin-bottom: 1rem; color: var(--gray-600);">
                        Unggah Foto Properti<br>
                        <small>Klik atau seret foto ke area ini</small>
                    </p>
                    <input type="file" name="foto_rumah" id="foto_rumah" 
                           accept="image/jpeg,image/jpg,image/png,image/webp" 
                           style="display: none;" onchange="previewImage(this, 'preview-foto')">
                    <button type="button" class="btn btn-primary" onclick="document.getElementById('foto_rumah').click()">
                        📷 Pilih Foto
                    </button>
                    <p style="margin-top: 1rem; font-size: 0.75rem; color: var(--gray-600);">
                        Format: JPG, PNG, WEBP (Maks. 5MB per foto)
                    </p>
                </div>
                <img id="preview-foto" src="" alt="Preview" style="display: none; max-width: 200px; margin-top: 1rem; border-radius: 8px;">
            </div>
        </div>

        <!-- Section 2: Penugasan Personel -->
        <div class="card mb-3">
            <div style="display: flex; gap: 1rem; align-items: start; margin-bottom: 1.5rem;">
                <div style="width: 48px; height: 48px; background: rgba(255, 140, 66, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                    👤
                </div>
                <div>
                    <h3 style="margin-bottom: 0.25rem;">Penugasan Personel</h3>
                    <p style="font-size: 0.875rem; color: var(--gray-600);">Tentukan pengelola properti</p>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Penjaga Kos</label>
                <input type="email" name="email_penjaga" class="form-input" 
                       placeholder="Masukkan email penjaga...">
                <small class="form-helper">Sistem akan memverifikasi apakah email terdaftar di Zenergy</small>
            </div>

            <div style="background: var(--gray-50); padding: 1rem; border-radius: 8px; margin-top: 1rem;">
                <p style="font-weight: 600; margin-bottom: 0.5rem; font-size: 0.875rem;">Hak Akses Penjaga Kos:</p>
                <ul style="list-style: none; padding: 0;">
                    <li style="padding: 0.25rem 0; font-size: 0.875rem;">✅ Melihat data konsumsi listrik penghuni</li>
                    <li style="padding: 0.25rem 0; font-size: 0.875rem;">✅ Mengelola informasi kamar</li>
                    <li style="padding: 0.25rem 0; font-size: 0.875rem;">✅ Menerima notifikasi penting</li>
                    <li style="padding: 0.25rem 0; font-size: 0.875rem;">❌ Mengubah harga atau kebijakan properti</li>
                </ul>
            </div>
        </div>

        <!-- Section 3: Pengaturan Kamar -->
        <div class="card mb-3">
            <div style="display: flex; gap: 1rem; align-items: start; margin-bottom: 1.5rem;">
                <div style="width: 48px; height: 48px; background: rgba(255, 140, 66, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                    🚪
                </div>
                <div>
                    <h3 style="margin-bottom: 0.25rem;">Pengaturan Kamar & Batas Listrik</h3>
                </div>
            </div>

            <div id="kamar-container">
                <!-- Kamar 1 Default -->
                <div class="card kamar-form" data-index="0" style="background: var(--gray-50); margin-bottom: 1rem;">
                    <h4 style="margin-bottom: 1rem;">Kamar 1</h4>
                    <div class="grid grid-cols-3 gap-md">
                        <div class="form-group">
                            <label class="form-label required">Nama Kamar</label>
                            <input type="text" name="kamar_nama[]" class="form-input" placeholder="Kamar A1" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label required">Jatah Maksimal (kWh)</label>
                            <input type="number" name="kamar_jatah[]" class="form-input" placeholder="50" min="1" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Email Penghuni</label>
                            <input type="email" name="kamar_email[]" class="form-input" placeholder="penghuni@email.com">
                        </div>
                    </div>
                </div>
            </div>

            <button type="button" class="btn btn-outline btn-block" onclick="tambahFormKamar()">
                + Tambah Kamar Baru
            </button>
        </div>

        <!-- Actions -->
        <div style="display: flex; gap: 1rem; justify-content: flex-end;">
            <a href="<?= BASE_URL ?>/owner/dashboard" class="btn btn-outline">
                Batalkan
            </a>
            <button type="submit" class="btn btn-primary">
                💾 Simpan
            </button>
        </div>
    </form>
    
</div>

<script src="<?= JS_URL ?>/script.js"></script>

<?php require_once APP_PATH . '/views/components/footer.php'; ?>