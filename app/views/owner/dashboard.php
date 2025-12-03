<?php require_once APP_PATH . '/views/components/header.php'; ?>

<div class="container" style="padding: 2rem 0;">
    
    <?php if (empty($rumah_list)): ?>
        <!-- EMPTY STATE -->
        <div class="empty-state">
            <div class="empty-state-icon">
                🏢
            </div>
            <h2 class="empty-state-title">Selamat Datang!</h2>
            <p class="empty-state-text">
                Anda belum memiliki properti yang terdaftar. Mulai dengan menambahkan rumah kos pertama Anda.
            </p>
            <a href="<?= BASE_URL ?>/owner/tambahRumah" class="btn btn-primary btn-lg">
                + Tambah Rumah Kos Pertama Anda
            </a>
        </div>
        
    <?php else: ?>
        <!-- HEADER WITH DATA -->
        <div class="page-header">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <h1 class="page-title">Dashboard Utama</h1>
                    <p class="page-subtitle">Kelola rumah kos dan monitor penggunaan listrik</p>
                </div>
                <a href="<?= BASE_URL ?>/owner/tambahRumah" class="btn btn-primary">
                    + Tambah Rumah
                </a>
            </div>
        </div>

        <!-- SUMMARY CARDS -->
        <div class="grid grid-cols-3 gap-md mb-4">
            <div class="summary-card">
                <div class="summary-card-icon blue">
                    🏢
                </div>
                <div class="summary-card-content">
                    <div class="summary-card-label">Total Properti</div>
                    <div class="summary-card-value"><?= $total_properti ?></div>
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-card-icon blue">
                    🚪
                </div>
                <div class="summary-card-content">
                    <div class="summary-card-label">Total Kamar</div>
                    <div class="summary-card-value"><?= $total_kamar ?></div>
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-card-icon orange">
                    ⚡
                </div>
                <div class="summary-card-content">
                    <div class="summary-card-label">Biaya Listrik</div>
                    <div class="summary-card-value"><?= formatRupiah($total_biaya) ?></div>
                </div>
            </div>
        </div>

        <!-- RUMAH KOS LIST -->
        <h3 style="margin-bottom: 1.5rem;">Rumah Kos Anda</h3>
        <div class="grid grid-cols-3 gap-md">
            <?php foreach ($rumah_list as $rumah): ?>
                <div class="card" style="position: relative;">
                    <!-- Edit Button -->
                    <a href="<?= BASE_URL ?>/owner/editRumah/<?= $rumah['id_rumah'] ?>" 
                       style="position: absolute; top: 1rem; right: 1rem; background: white; width: 36px; height: 36px; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 8px rgba(0,0,0,0.1); z-index: 10;">
                        ✏️
                    </a>

                    <!-- Foto Rumah -->
                    <?php if ($rumah['foto_rumah']): ?>
                        <img src="<?= UPLOAD_RUMAH_URL ?>/<?= $rumah['foto_rumah'] ?>" 
                             alt="<?= $rumah['nama_rumah'] ?>" class="card-image">
                    <?php else: ?>
                        <div style="width: 100%; height: 200px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); margin: -1.5rem -1.5rem 1.5rem; border-radius: 12px 12px 0 0; display: flex; align-items: center; justify-content: center; font-size: 4rem;">
                            🏢
                        </div>
                    <?php endif; ?>

                    <!-- Content -->
                    <a href="<?= BASE_URL ?>/owner/detailRumah/<?= $rumah['id_rumah'] ?>" style="display: block; text-decoration: none; color: inherit;">
                        <h4 class="card-title"><?= $rumah['nama_rumah'] ?></h4>
                        
                        <div style="margin: 1rem 0;">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
                                <span style="font-size: 0.875rem; color: var(--gray-600);">Biaya Listrik</span>
                                <span style="font-weight: 700; color: var(--primary-orange);">
                                    <?= formatRupiah($rumah['biaya']) ?>
                                </span>
                            </div>

                            <!-- Progress Bar -->
                            <?php 
                            $persentase = $rumah['persentase_terisi'];
                            $progressClass = getProgressClass($persentase);
                            ?>
                            <div class="progress">
                                <div class="progress-bar <?= $progressClass ?>" 
                                     style="width: <?= $persentase ?>%"></div>
                            </div>
                            <p style="font-size: 0.75rem; color: var(--gray-600); margin-top: 0.5rem;">
                                <?= $persentase ?>% kapasitas terisi
                            </p>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
        
    <?php endif; ?>
    
</div>

<?php require_once APP_PATH . '/views/components/footer.php'; ?>