<?php require_once APP_PATH . '/views/components/header.php'; ?>

<div class="container" style="padding: 2rem 0; max-width: 800px;">
    
    <!-- Header -->
    <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 2rem;">
        <a href="<?= BASE_URL ?>/<?= $_SESSION['role'] ?>/dashboard" style="color: var(--gray-600); font-size: 1.5rem;">
            ←
        </a>
        <h1 class="page-title" style="margin: 0;">Profil</h1>
    </div>

    <!-- Profile Card -->
    <div class="card mb-3">
        <div style="display: flex; gap: 2rem; align-items: start;">
            <!-- Avatar -->
            <div style="flex-shrink: 0;">
                <?php if (!empty($user['foto_profil'])): ?>
                    <img src="<?= UPLOAD_PROFIL_URL ?>/<?= $user['foto_profil'] ?>" 
                         alt="Profil" class="avatar-lg">
                <?php else: ?>
                    <div class="avatar-lg" style="background: var(--primary-cyan); color: white; display: flex; align-items: center; justify-content: center; font-weight: 600; font-size: 2rem;">
                        <?= strtoupper(substr($user['nama'], 0, 1)) ?>
                    </div>
                <?php endif; ?>
                
                <!-- Change Photo Form -->
                <form method="POST" action="<?= BASE_URL ?>/profile/updateFoto" enctype="multipart/form-data" style="margin-top: 1rem;">
                    <input type="file" name="foto_profil" id="foto_profil" accept="image/*" style="display: none;" onchange="this.form.submit()">
                    <button type="button" class="btn btn-outline btn-sm btn-block" onclick="document.getElementById('foto_profil').click()">
                        Ganti Foto Profil
                    </button>
                </form>
            </div>

            <!-- Biodata -->
            <div style="flex: 1;">
                <h3 style="margin-bottom: 1.5rem;">Biodata</h3>
                
                <div style="display: grid; grid-template-columns: 120px 1fr; gap: 1rem; margin-bottom: 1.5rem;">
                    <div>
                        <p style="font-weight: 600;">Nama</p>
                        <p style="font-weight: 600;">Email</p>
                        <p style="font-weight: 600;">Role</p>
                    </div>
                    <div>
                        <p><?= $user['nama'] ?></p>
                        <p><?= $user['email'] ?></p>
                        <p><span class="badge badge-info"><?= ucfirst($user['role']) ?></span></p>
                    </div>
                </div>

                <button type="button" class="btn btn-cyan" onclick="openModal('modal-edit-profile')">
                    Edit profile
                </button>
            </div>
        </div>
    </div>

    <!-- Danger Zone -->
    <div class="card" style="border: 2px solid var(--status-danger);">
        <h4 style="color: var(--status-danger); margin-bottom: 1rem;">⚠️ Zona Berbahaya</h4>
        <p style="color: var(--gray-600); margin-bottom: 1.5rem;">
            Tindakan di bawah ini bersifat permanen dan tidak dapat dibatalkan.
        </p>
        
        <div style="display: flex; gap: 1rem;">
            <a href="<?= BASE_URL ?>/auth/logout" class="btn btn-outline" 
               onclick="return confirm('Yakin ingin logout?')">
                Log Out
            </a>
            <form method="POST" action="<?= BASE_URL ?>/profile/hapusAkun" style="display: inline;">
                <button type="submit" class="btn btn-danger" onclick="return confirmHapusAkun()">
                    Hapus Akun
                </button>
            </form>
        </div>
    </div>
    
</div>

<!-- Modal Edit Profile -->
<div id="modal-edit-profile" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <div style="text-align: center; width: 100%;">
                <?php if (!empty($user['foto_profil'])): ?>
                    <img src="<?= UPLOAD_PROFIL_URL ?>/<?= $user['foto_profil'] ?>" 
                         alt="Profil" class="avatar-lg" style="margin: 0 auto;">
                <?php else: ?>
                    <div class="avatar-lg" style="background: var(--primary-cyan); color: white; display: flex; align-items: center; justify-content: center; font-weight: 600; font-size: 2rem; margin: 0 auto;">
                        <?= strtoupper(substr($user['nama'], 0, 1)) ?>
                    </div>
                <?php endif; ?>
                <a href="#" style="font-size: 0.875rem; color: var(--primary-cyan); margin-top: 0.5rem; display: block;">
                    Ganti Foto Profil
                </a>
            </div>
            <button type="button" class="modal-close" onclick="closeModal('modal-edit-profile')">
                ×
            </button>
        </div>
        
        <form method="POST" action="<?= BASE_URL ?>/profile/update">
            <div class="modal-body">
                <h3 style="text-align: center; margin-bottom: 1.5rem;">Biodata</h3>
                
                <div class="form-group">
                    <label class="form-label required">Nama</label>
                    <input type="text" name="nama" class="form-input" 
                           value="<?= $user['nama'] ?>" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label required">Email</label>
                    <input type="email" name="email" class="form-input" 
                           value="<?= $user['email'] ?>" required>
                </div>
            </div>
            
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('modal-edit-profile')">
                    Batal
                </button>
                <button type="submit" class="btn btn-cyan">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<script src="<?= JS_URL ?>/script.js"></script>

<?php require_once APP_PATH . '/views/components/footer.php'; ?>