<?php require_once APP_PATH . '/views/components/header.php'; ?>

<div class="container" style="padding: 2rem 0;">
    
    <?php if (!$kamar): ?>
        <!-- EMPTY STATE -->
        <div class="empty-state">
            <div class="empty-state-icon">
                🏢
            </div>
            <h2 class="empty-state-title">Selamat Datang!</h2>
            <p class="empty-state-text">
                Anda belum didaftarkan di kamar kos. Hubungi Owner kos Anda untuk mendaftarkanmu di kamar kos yang Anda sewa.
            </p>
        </div>
        
    <?php else: ?>
        <!-- WITH DATA -->
        
        <!-- Header -->
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <div>
                <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 0.5rem;">
                    <a href="<?= BASE_URL ?>/penghuni/dashboard" style="color: var(--gray-600); font-size: 1.5rem;">
                        ←
                    </a>
                    <h1 class="page-title" style="margin: 0;"><?= $kamar['nama_kamar'] ?></h1>
                </div>
                <p class="page-subtitle">Kost <?= $kamar['nama_rumah'] ?></p>
            </div>
            
            <!-- Month Navigator -->
            <div style="display: flex; align-items: center; gap: 1rem;">
                <button onclick="navigateBulan('prev')" class="btn btn-outline btn-sm">←</button>
                <span style="font-weight: 600;"><?= $nama_bulan ?> <?= $tahun ?></span>
                <button onclick="navigateBulan('next')" class="btn btn-outline btn-sm">→</button>
            </div>
        </div>

        <!-- Breadcrumb -->
        <div class="breadcrumb">
            <a href="<?= BASE_URL ?>/penghuni/dashboard">Dashboard</a>
            <span class="breadcrumb-separator">›</span>
            <span>Catatan Mingguan Penggunaan Listrik</span>
        </div>

        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem;">
            <!-- Left Column -->
            <div>
                <!-- Summary Cards -->
                <div class="grid grid-cols-3 gap-md mb-4">
                    <div class="summary-card primary">
                        <div class="summary-card-icon white">⚡</div>
                        <div class="summary-card-content">
                            <div class="summary-card-label">
                                <span class="badge" style="background: rgba(255,255,255,0.2); color: white;">Total</span>
                            </div>
                            <div class="summary-card-value"><?= formatDesimal($total_kwh_minggu, 1) ?> kWh</div>
                            <div class="summary-card-subtext">dari <?= formatDesimal($kamar['jatah_maksimal_kwh'], 0) ?> kWh (<?= formatDesimal(($total_kwh_minggu / $kamar['jatah_maksimal_kwh']) * 100, 1) ?>%)</div>
                        </div>
                    </div>

                    <div class="summary-card">
                        <div class="summary-card-icon blue">💼</div>
                        <div class="summary-card-content">
                            <div class="summary-card-label">
                                <span class="badge badge-info">Estimasi</span>
                            </div>
                            <div class="summary-card-value"><?= formatRupiah($biaya_minggu) ?></div>
                            <div class="summary-card-subtext" style="color: var(--status-success);">↓ 20% lebih rendah</div>
                        </div>
                    </div>

                    <div class="summary-card">
                        <div class="summary-card-icon orange">⚡</div>
                        <div class="summary-card-content">
                            <div class="summary-card-label">
                                <span class="badge badge-warning">Rata-rata</span>
                            </div>
                            <div class="summary-card-value"><?= formatDesimal($penggunaan_harian, 1) ?> kWh</div>
                            <div class="summary-card-subtext">Per hari bulan ini</div>
                        </div>
                    </div>
                </div>

                <!-- Week Tabs -->
                <div class="week-tabs">
                    <?php for ($m = 1; $m <= 5; $m++): ?>
                        <button type="button" class="week-tab <?= $m == $minggu ? 'active' : '' ?> <?= !in_array($m, $minggu_terisi) ? 'disabled' : '' ?>"
                                onclick="switchWeekTab(<?= $m ?>)" <?= !in_array($m, $minggu_terisi) ? 'disabled' : '' ?>>
                            Minggu <?= $m ?>
                        </button>
                    <?php endfor; ?>
                </div>

                <!-- Detail Tabel -->
                <?php if ($catatan): ?>
                    <div class="card">
                        <div style="text-align: center; margin-bottom: 1.5rem;">
                            <h3 style="margin-bottom: 0.5rem;"><?= $date_range['text'] ?></h3>
                        </div>

                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Nama Elektronik</th>
                                    <th style="text-align: center;">Jumlah</th>
                                    <th style="text-align: center;">Durasi</th>
                                    <th style="text-align: center;">Daya</th>
                                    <th style="text-align: right;">Biaya Pemakaian</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($alat_list as $alat): ?>
                                    <tr>
                                        <td><?= $alat['nama_alat'] ?></td>
                                        <td style="text-align: center;"><?= $alat['jumlah'] ?></td>
                                        <td style="text-align: center;"><?= formatDesimal($alat['durasi_jam_perminggu'], 0) ?> jam / minggu</td>
                                        <td style="text-align: center;"><?= $alat['daya_watt'] ?> watt</td>
                                        <td style="text-align: right; font-weight: 600;">
                                            <?php 
                                            $harga = $kamar['harga_per_kwh'] ?? 0;
                                            echo formatRupiah($alat['kwh_perminggu'] * $harga);
                                            ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot style="background: var(--gray-50); font-weight: 600;">
                                <tr>
                                    <td colspan="4" style="text-align: right;">Total kWh:</td>
                                    <td style="text-align: right; color: var(--primary-orange);">
                                        <?= formatDesimal($total_kwh_minggu, 1) ?> kWh
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="4" style="text-align: right;">Biaya Listrik:</td>
                                    <td style="text-align: right; color: var(--primary-orange);">
                                        <?= formatRupiah($biaya_minggu) ?>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="card" style="text-align: center; padding: 3rem;">
                        <p style="color: var(--gray-600);">Belum ada catatan untuk minggu ini</p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Right Column: Donut Chart -->
            <div>
                <div class="card" style="position: sticky; top: 100px;">
                    <h4 style="text-align: center; margin-bottom: 1.5rem;">Presentase Penggunaan<br>Jatah Bulanan</h4>
                    
                    <!-- Donut Chart -->
                    <div class="donut-chart">
                        <svg width="200" height="200">
                            <?php 
                            $persentase = $ringkasan['persentase'];
                            $circumference = 2 * pi() * 70;
                            $offset = $circumference - ($persentase / 100 * $circumference);
                            $color = $persentase < 70 ? '#10B981' : ($persentase < 90 ? '#F59E0B' : '#EF4444');
                            ?>
                            <circle cx="100" cy="100" r="70" fill="none" stroke="#E5E7EB" stroke-width="20"/>
                            <circle cx="100" cy="100" r="70" fill="none" stroke="<?= $color ?>" stroke-width="20"
                                    stroke-dasharray="<?= $circumference ?>" 
                                    stroke-dashoffset="<?= $offset ?>"
                                    stroke-linecap="round"/>
                        </svg>
                        <div class="donut-chart-value">
                            <?= formatDesimal($persentase, 2) ?>%
                        </div>
                    </div>

                    <!-- Details -->
                    <div style="margin-top: 2rem;">
                        <p style="font-size: 0.875rem; color: var(--gray-600); margin-bottom: 0.5rem;">Penggunaan</p>
                        <p style="font-size: 1.25rem; font-weight: 700;">
                            <?= formatDesimal($ringkasan['total_kwh'], 1) ?> kWh / <?= formatDesimal($kamar['jatah_maksimal_kwh'], 0) ?> kWh
                        </p>
                        <p style="font-size: 0.75rem; color: var(--gray-600); margin-top: 0.5rem;">
                            <?= formatDesimal($persentase, 2) ?>% dari jatah maksimal
                        </p>
                        <div style="margin-top: 1rem;">
                            <span class="badge <?= $ringkasan['status']['class'] ?>">
                                <?= $ringkasan['status']['text'] ?>
                            </span>
                        </div>
                    </div>

                    <!-- Warning jika > 80% -->
                    <?php if ($persentase >= 80): ?>
                        <div class="alert alert-warning" style="margin-top: 1rem;">
                            ⚠️ Peringatan: Penggunaan listrik Anda sudah mencapai <?= formatDesimal($persentase, 1) ?>%!
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
    <?php endif; ?>
    
</div>

<?php require_once APP_PATH . '/views/components/footer.php'; ?>