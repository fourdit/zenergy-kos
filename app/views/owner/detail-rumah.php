<?php require_once APP_PATH . '/views/components/header.php'; ?>

<div class="container" style="padding: 2rem 0;">
    
    <!-- Header -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <div>
            <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 0.5rem;">
                <a href="<?= BASE_URL ?>/owner/dashboard" style="color: var(--gray-600); font-size: 1.5rem;">
                    ←
                </a>
                <h1 class="page-title" style="margin: 0;"><?= $rumah['nama_rumah'] ?></h1>
            </div>
            <p class="page-subtitle">Kapasitas: <?= $rumah['kapasitas_va'] ?> VA | Total Kamar: <?= count($kamar_list) ?></p>
        </div>
        
        <!-- Month Navigator -->
        <div style="display: flex; align-items: center; gap: 1rem;">
            <button onclick="navigateBulan('prev')" class="btn btn-outline btn-sm">
                ←
            </button>
            <span style="font-weight: 600;"><?= $nama_bulan ?> <?= $tahun ?></span>
            <button onclick="navigateBulan('next')" class="btn btn-outline btn-sm">
                →
            </button>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-3 gap-md mb-4">
        <div class="summary-card primary">
            <div class="summary-card-icon white">
                ⚡
            </div>
            <div class="summary-card-content">
                <div class="summary-card-label">
                    <span class="badge" style="background: rgba(255,255,255,0.2); color: white;">Total</span>
                </div>
                <div class="summary-card-value"><?= formatDesimal($total_kwh, 1) ?> kWh</div>
                <div class="summary-card-subtext">dari <?= $rumah['kapasitas_va'] ?> kWh (<?= formatDesimal(($total_kwh / $rumah['kapasitas_va']) * 100, 1) ?>%)</div>
            </div>
        </div>

        <div class="summary-card">
            <div class="summary-card-icon blue">
                💼
            </div>
            <div class="summary-card-content">
                <div class="summary-card-label">
                    <span class="badge badge-info">Estimasi</span>
                </div>
                <div class="summary-card-value"><?= formatRupiah($biaya_listrik) ?></div>
                <div class="summary-card-subtext" style="color: var(--status-success);">↓ 12% lebih rendah</div>
            </div>
        </div>

        <div class="summary-card">
            <div class="summary-card-icon orange">
                ⚡
            </div>
            <div class="summary-card-content">
                <div class="summary-card-label">
                    <span class="badge badge-warning">Rata-rata</span>
                </div>
                <div class="summary-card-value"><?= formatDesimal($penggunaan_harian, 1) ?> kWh</div>
                <div class="summary-card-subtext">Per hari bulan ini</div>
            </div>
        </div>
    </div>

    <!-- Chart Section -->
    <div class="card mb-4">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
            <h3>Tren Penggunaan Listrik</h3>
            <div style="display: flex; gap: 0.5rem;">
                <button class="btn btn-primary btn-sm">Harian</button>
                <button class="btn btn-outline btn-sm">Mingguan</button>
            </div>
        </div>
        
        <div style="height: 300px; background: var(--gray-50); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: var(--gray-400);">
            <canvas id="chartCanvas" width="800" height="300"></canvas>
        </div>
    </div>

    <!-- Penggunaan Per Kamar -->
    <h3 style="margin-bottom: 1.5rem;">Penggunaan Listrik Per Kamar</h3>
    <div class="grid grid-cols-2 gap-md">
        <?php foreach ($kamar_list as $item): ?>
            <div class="card">
                <h4 style="margin-bottom: 0.5rem;"><?= $item['kamar']['nama_kamar'] ?></h4>
                <p style="font-size: 0.875rem; color: var(--gray-600); margin-bottom: 1rem;">
                    <?= $item['kamar']['nama_penghuni'] ?? 'Belum ada penghuni' ?>
                </p>

                <div style="margin-bottom: 1rem;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                        <span style="font-size: 0.875rem;">Penggunaan</span>
                        <span style="font-weight: 600;">
                            <?= formatDesimal($item['total_kwh'], 0) ?> kWh / <?= formatDesimal($item['kamar']['jatah_maksimal_kwh'], 0) ?> kWh
                        </span>
                    </div>
                    
                    <?php $progressClass = getProgressClass($item['persentase']); ?>
                    <div class="progress">
                        <div class="<?= $progressClass ?>" style="width: <?= $item['persentase'] ?>%"></div>
                    </div>
                    <p style="font-size: 0.75rem; color: var(--gray-600); margin-top: 0.5rem;">
                        <?= formatDesimal($item['persentase'], 1) ?>% dari jatah maksimal
                    </p>
                </div>

                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <p style="font-size: 0.75rem; color: var(--gray-600);">Estimasi Biaya</p>
                        <p style="font-weight: 700; font-size: 1.125rem;"><?= formatRupiah($item['biaya']) ?></p>
                    </div>
                    <span class="badge <?= $item['status']['class'] ?>">
                        <?= $item['status']['text'] ?>
                    </span>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    
</div>

<script>
// Render chart
document.addEventListener('DOMContentLoaded', function() {
    const chartData = <?= json_encode($chart_data) ?>;
    renderLineChart('chartCanvas', chartData);
});
</script>

<?php require_once APP_PATH . '/views/components/footer.php'; ?>