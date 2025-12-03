<?php require_once APP_PATH . '/views/components/header.php'; ?>

<div class="container" style="padding: 2rem 0;">
    
    <?php if (!$rumah): ?>
        <!-- EMPTY STATE -->
        <div class="empty-state">
            <div class="empty-state-icon">
                🏢
            </div>
            <h2 class="empty-state-title">Selamat Datang!</h2>
            <p class="empty-state-text">
                Anda belum terdaftar di rumah manapun. Silakan hubungi Owner untuk mendaftarkan Anda sebagai penjaga kos.
            </p>
        </div>
        
    <?php else: ?>
        <!-- WITH DATA -->
        <div class="page-header">
            <h1 class="page-title">Dashboard Penjaga</h1>
            <p class="page-subtitle">Kelola catatan penggunaan listrik kamar kos</p>
        </div>

        <!-- Rumah Card -->
        <div class="grid grid-cols-1" style="max-width: 600px; margin: 0 auto;">
            <a href="<?= BASE_URL ?>/penjaga/detailRumah/<?= $rumah['id_rumah'] ?>" class="card" style="text-decoration: none; color: inherit;">
                
                <?php if ($rumah['foto_rumah']): ?>
                    <img src="<?= UPLOAD_RUMAH_URL ?>/<?= $rumah['foto_rumah'] ?>" 
                         alt="<?= $rumah['nama_rumah'] ?>" class="card-image">
                <?php else: ?>
                    <div style="width: 100%; height: 200px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); margin: -1.5rem -1.5rem 1.5rem; border-radius: 12px 12px 0 0; display: flex; align-items: center; justify-content: center; font-size: 4rem;">
                        🏢
                    </div>
                <?php endif; ?>

                <h3 class="card-title"><?= $rumah['nama_rumah'] ?></h3>
                <p style="color: var(--gray-600); margin-bottom: 1rem;">
                    Klik untuk melihat detail dan mengelola catatan penggunaan listrik
                </p>
                
                <div class="btn btn-primary btn-block">
                    Kelola Catatan →
                </div>
            </a>
        </div>
        
    <?php endif; ?>
    
</div>

<?php require_once APP_PATH . '/views/components/footer.php'; ?>