<?php require_once APP_PATH . '/views/components/header.php'; ?>

<div class="container" style="padding: 2rem 0; max-width: 600px;">
    
    <!-- Header -->
    <div style="text-align: center; margin-bottom: 2rem;">
        <h2>Pilih Minggu untuk <?= $kamar['nama_kamar'] ?></h2>
        <p style="color: var(--gray-600);"><?= $nama_bulan ?> <?= $tahun ?></p>
    </div>

    <!-- Week Selection -->
    <div class="grid grid-cols-1 gap-md">
        <?php for ($minggu = 1; $minggu <= 5; $minggu++): ?>
            <?php 
            $range = getMingguDateRange($minggu, $bulan, $tahun);
            $tersedia = in_array($minggu, $minggu_tersedia);
            ?>
            
            <?php if ($tersedia): ?>
                <a href="<?= BASE_URL ?>/penjaga/inputCatatan/<?= $kamar['id_kamar'] ?>/<?= $minggu ?>?bulan=<?= $bulan ?>&tahun=<?= $tahun ?>" 
                   class="card" style="text-decoration: none; color: inherit; cursor: pointer;">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <h4 style="margin-bottom: 0.5rem;">Minggu <?= $minggu ?></h4>
                            <p style="font-size: 0.875rem; color: var(--gray-600);">
                                <?= $range['text'] ?>
                            </p>
                        </div>
                        <div style="width: 40px; height: 40px; background: var(--primary-orange); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.5rem;">
                            +
                        </div>
                    </div>
                </a>
            <?php else: ?>
                <div class="card" style="opacity: 0.5; background: var(--gray-100);">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <h4 style="margin-bottom: 0.5rem;">Minggu <?= $minggu ?></h4>
                            <p style="font-size: 0.875rem; color: var(--gray-600);">
                                <?= $range['text'] ?>
                            </p>
                        </div>
                        <div style="width: 40px; height: 40px; background: var(--status-success); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.25rem;">
                            ✓
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        <?php endfor; ?>
    </div>

    <div style="text-align: center; margin-top: 2rem;">
        <a href="<?= BASE_URL ?>/penjaga/detailRumah/<?= $kamar['id_rumah'] ?>" class="btn btn-outline">
            ← Kembali
        </a>
    </div>
    
</div>

<?php require_once APP_PATH . '/views/components/footer.php'; ?>