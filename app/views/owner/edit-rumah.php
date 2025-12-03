<?php require_once APP_PATH . '/views/components/header.php'; ?>

<div class="container" style="padding: 2rem 0; max-width: 900px;">
    
    <!-- Breadcrumb -->
    <div class="breadcrumb">
        <a href="<?= BASE_URL ?>/owner/dashboard">Dashboard</a>
        <span class="breadcrumb-separator">›</span>
        <span>Edit Rumah</span>
    </div>

    <!-- Header -->
    <div style="margin-bottom: 2rem;">
        <h1 class="page-title">Edit: <?= $rumah['nama_rumah'] ?></h1>
        <p class="page-subtitle">Perbarui detail informasi dan pengaturan rumah kos Anda</p>
    </div>

    <!-- Form -->
    <form method="POST" action="<?= BASE_URL ?>/owner/editRumah/<?= $rumah['id_rumah'] ?>" enctype="multipart/form-data">
        
        <!-- Section 1: Informasi Dasar -->
        <div class="card mb-3">
            <h3 style="margin-bottom: 1.5rem;">Informasi Dasar</h3>

            <div class="grid grid-cols-2 gap-md">
                <div class="form-group">
                    <label class="form-label required">Nama Rumah</label>
                    <input type="text" name="nama_rumah" class="form-input" 
                           value="<?= $rumah['nama_rumah'] ?>" required>
                </div>

                <div class="form-group">
                    <label class="form-label required">Harga Listrik per kWh</label>
                    <input type="number" name="harga_per_kwh" class="form-input" 
                           value="<?= $rumah['harga_per_kwh'] ?>" min="1" step="0.01" required>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Kapasitas VA</label>
                <input type="number" name="kapasitas_va" class="form-input" 
                       value="<?= $rumah['kapasitas_va'] ?>" min="450">
            </div>

            <div class="form-group">
                <label class="form-label">Foto Rumah</label>
                
                <?php if ($rumah['foto_rumah']): ?>
                    <div style="margin-bottom: 1rem;">
                        <img src="<?= UPLOAD_RUMAH_URL ?>/<?= $rumah['foto_rumah'] ?>" 
                             alt="Foto Rumah" style="max-width: 200px; border-radius: 8px;">
                    </div>
                <?php endif; ?>

                <input type="file" name="foto_rumah" id="foto_rumah" 
                       accept="image/jpeg,image/jpg,image/png,image/webp" 
                       style="display: none;" onchange="previewImage(this, 'preview-foto')">
                <button type="button" class="btn btn-primary" onclick="document.getElementById('foto_rumah').click()">
                    📷 Ubah Foto
                </button>
                <img id="preview-foto" src="" alt="Preview" style="display: none; max-width: 200px; margin-top: 1rem; border-radius: 8px;">
            </div>
        </div>

        <!-- Section 2: Penugasan Personel -->
        <div class="card mb-3">
            <h3 style="margin-bottom: 1.5rem;">Penugasan Personel</h3>

            <div class="form-group">
                <label class="form-label">Penjaga Kos</label>
                <input type="email" name="email_penjaga" class="form-input" 
                       value="<?= $rumah['email_penjaga'] ?>" placeholder="penjaga@email.com">
            </div>
        </div>

        <!-- Section 3: Pengaturan Kamar -->
        <div class="card mb-3">
            <h3 style="margin-bottom: 1.5rem;">Pengaturan Kamar & Batas Listrik</h3>

            <div id="kamar-container">
                <?php foreach ($kamar_list as $index => $kamar): ?>
                    <div class="card kamar-form" data-index="<?= $index ?>" data-kamar-id="<?= $kamar['id_kamar'] ?>" 
                         style="background: var(--gray-50); margin-bottom: 1rem; position: relative;">
                        
                        <button type="button" class="btn btn-sm btn-danger" onclick="hapusFormKamar(this)"
                                style="position: absolute; top: 1rem; right: 1rem;">
                            🗑️ Hapus
                        </button>

                        <h4 style="margin-bottom: 1rem;">Kamar <?= $index + 1 ?></h4>
                        
                        <input type="hidden" name="kamar_id[]" value="<?= $kamar['id_kamar'] ?>">
                        
                        <div class="grid grid-cols-3 gap-md">
                            <div class="form-group">
                                <label class="form-label required">Nama Kamar</label>
                                <input type="text" name="kamar_nama[]" class="form-input" 
                                       value="<?= $kamar['nama_kamar'] ?>" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label required">Jatah Maksimal (kWh)</label>
                                <input type="number" name="kamar_jatah[]" class="form-input" 
                                       value="<?= $kamar['jatah_maksimal_kwh'] ?>" min="1" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Email Penghuni</label>
                                <input type="email" name="kamar_email[]" class="form-input" 
                                       value="<?= $kamar['email_penghuni'] ?>" placeholder="Email Penghuni (Opsional)">
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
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
                💾 SIMPAN PERUBAHAN
            </button>
        </div>
    </form>
    
</div>

<script src="<?= JS_URL ?>/script.js"></script>

<?php require_once APP_PATH . '/views/components/footer.php'; ?>