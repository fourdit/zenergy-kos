<?php
/**
 * PenghuniController
 * Mengelola semua fungsi untuk role Penghuni
 */

class PenghuniController extends Controller {
    
    private $kamarModel;
    private $catatanModel;
    private $alatModel;
    
    public function __construct() {
        $this->requireRole('penghuni');
        
        $this->kamarModel = $this->model('Kamar');
        $this->catatanModel = $this->model('CatatanPenggunaan');
        $this->alatModel = $this->model('AlatElektronik');
    }
    
    /**
     * Dashboard Penghuni
     */
    public function dashboard() {
        $email_penghuni = $_SESSION['email'];
        
        // Get kamar penghuni
        $kamar = $this->kamarModel->getByPenghuni($email_penghuni);
        
        if (!$kamar) {
            // Empty state
            $this->view('penghuni/dashboard', ['kamar' => null]);
            return;
        }
        
        // Get bulan dan tahun
        $bulan = $this->get('bulan', date('n'));
        $tahun = $this->get('tahun', date('Y'));
        $minggu = $this->get('minggu', 1); // Default minggu 1
        
        // Get ringkasan penggunaan bulan ini
        $ringkasan = $this->kamarModel->getRingkasanPenggunaan($kamar['id_kamar'], $bulan, $tahun);
        
        // Get catatan minggu yang dipilih
        $catatan = $this->catatanModel->getCatatan($kamar['id_kamar'], $minggu, $bulan, $tahun);
        
        $alat_list = [];
        $total_kwh_minggu = 0;
        $biaya_minggu = 0;
        
        if ($catatan) {
            $alat_list = $this->alatModel->getByCatatan($catatan['id_catatan']);
            $total_kwh_minggu = $this->alatModel->getTotalKwh($catatan['id_catatan']);
            $biaya_minggu = $total_kwh_minggu * ($kamar['harga_per_kwh'] ?? 0);
        }
        
        // Get semua catatan dalam bulan (untuk check minggu mana yang ada data)
        $catatan_bulan = $this->catatanModel->getCatatanBulan($kamar['id_kamar'], $bulan, $tahun);
        $minggu_terisi = array_column($catatan_bulan, 'minggu');
        
        // Hitung penggunaan harian rata-rata
        $jumlah_hari = cal_days_in_month(CAL_GREGORIAN, $bulan, $tahun);
        $penggunaan_harian = $ringkasan['total_kwh'] / $jumlah_hari;
        
        // Get date range untuk minggu terpilih
        $date_range = getMingguDateRange($minggu, $bulan, $tahun);
        
        $data = [
            'kamar' => $kamar,
            'ringkasan' => $ringkasan,
            'bulan' => $bulan,
            'tahun' => $tahun,
            'nama_bulan' => getNamaBulan($bulan),
            'minggu' => $minggu,
            'minggu_terisi' => $minggu_terisi,
            'catatan' => $catatan,
            'alat_list' => $alat_list,
            'total_kwh_minggu' => $total_kwh_minggu,
            'biaya_minggu' => $biaya_minggu,
            'penggunaan_harian' => $penggunaan_harian,
            'date_range' => $date_range
        ];
        
        $this->view('penghuni/dashboard', $data);
    }
}