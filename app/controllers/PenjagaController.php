<?php
/**
 * PenjagaController
 * Mengelola semua fungsi untuk role Penjaga Kos
 */

class PenjagaController extends Controller {
    
    private $rumahModel;
    private $kamarModel;
    private $catatanModel;
    private $alatModel;
    
    public function __construct() {
        $this->requireRole('penjaga');
        
        $this->rumahModel = $this->model('Rumah');
        $this->kamarModel = $this->model('Kamar');
        $this->catatanModel = $this->model('CatatanPenggunaan');
        $this->alatModel = $this->model('AlatElektronik');
    }
    
    /**
     * Dashboard Penjaga
     */
    public function dashboard() {
        $email_penjaga = $_SESSION['email'];
        
        // Get rumah yang dikelola
        $rumah = $this->rumahModel->getByPenjaga($email_penjaga);
        
        $data = ['rumah' => $rumah];
        
        $this->view('penjaga/dashboard', $data);
    }
    
    /**
     * Detail rumah (view penggunaan per kamar)
     */
    public function detailRumah($id_rumah) {
        // Cek akses
        $rumah = $this->rumahModel->getById($id_rumah);
        if (!$rumah || $rumah['email_penjaga'] != $_SESSION['email']) {
            $this->setFlash('error', 'Akses ditolak!');
            $this->redirect('penjaga/dashboard');
            return;
        }
        
        // Get bulan dan tahun
        $bulan = $this->get('bulan', date('n'));
        $tahun = $this->get('tahun', date('Y'));
        
        // Get total penggunaan rumah
        $total_kwh = $this->rumahModel->getTotalKwhBulan($id_rumah, $bulan, $tahun);
        $biaya_listrik = $total_kwh * $rumah['harga_per_kwh'];
        
        $jumlah_hari = cal_days_in_month(CAL_GREGORIAN, $bulan, $tahun);
        $penggunaan_harian = $total_kwh / $jumlah_hari;
        
        // Get kamar dengan ringkasan
        $kamar_list = $this->kamarModel->getSemuaKamarDenganRingkasan($id_rumah, $bulan, $tahun);
        
        // Get chart data
        $chart_data = $this->rumahModel->getChartDataHarian($id_rumah, $bulan, $tahun);
        
        $data = [
            'rumah' => $rumah,
            'bulan' => $bulan,
            'tahun' => $tahun,
            'nama_bulan' => getNamaBulan($bulan),
            'total_kwh' => $total_kwh,
            'biaya_listrik' => $biaya_listrik,
            'penggunaan_harian' => $penggunaan_harian,
            'kamar_list' => $kamar_list,
            'chart_data' => $chart_data
        ];
        
        $this->view('penjaga/detail-rumah', $data);
    }
    
    /**
     * Pilih minggu untuk input catatan
     */
    public function pilihMinggu($id_kamar) {
        // Cek akses
        $kamar = $this->kamarModel->getById($id_kamar);
        $rumah = $this->rumahModel->getById($kamar['id_rumah']);
        
        if (!$rumah || $rumah['email_penjaga'] != $_SESSION['email']) {
            $this->setFlash('error', 'Akses ditolak!');
            $this->redirect('penjaga/dashboard');
            return;
        }
        
        $bulan = $this->get('bulan', date('n'));
        $tahun = $this->get('tahun', date('Y'));
        
        // Get minggu yang tersedia
        $minggu_tersedia = $this->catatanModel->getMingguTersedia($id_kamar, $bulan, $tahun);
        
        $data = [
            'kamar' => $kamar,
            'bulan' => $bulan,
            'tahun' => $tahun,
            'nama_bulan' => getNamaBulan($bulan),
            'minggu_tersedia' => $minggu_tersedia
        ];
        
        $this->view('penjaga/pilih-minggu', $data);
    }
    
    /**
     * Input catatan penggunaan
     */
    public function inputCatatan($id_kamar, $minggu) {
        // Cek akses
        $kamar = $this->kamarModel->getById($id_kamar);
        $rumah = $this->rumahModel->getById($kamar['id_rumah']);
        
        if (!$rumah || $rumah['email_penjaga'] != $_SESSION['email']) {
            $this->setFlash('error', 'Akses ditolak!');
            $this->redirect('penjaga/dashboard');
            return;
        }
        
        $bulan = $this->get('bulan', date('n'));
        $tahun = $this->get('tahun', date('Y'));
        
        // Cek apakah minggu sudah terisi
        if ($this->catatanModel->mingguSudahTerisi($id_kamar, $minggu, $bulan, $tahun)) {
            $this->setFlash('error', 'Minggu ini sudah terisi!');
            $this->redirect('penjaga/detailRumah/' . $kamar['id_rumah']);
            return;
        }
        
        if ($this->isPost()) {
            // Ambil data alat elektronik (array)
            $alat_nama = $_POST['alat_nama'] ?? [];
            $alat_jumlah = $_POST['alat_jumlah'] ?? [];
            $alat_daya = $_POST['alat_daya'] ?? [];
            $alat_durasi = $_POST['alat_durasi'] ?? [];
            
            // Validasi
            if (empty($alat_nama)) {
                $this->setFlash('error', 'Minimal harus ada 1 alat elektronik!');
                $this->view('penjaga/input-catatan', [
                    'kamar' => $kamar,
                    'minggu' => $minggu,
                    'bulan' => $bulan,
                    'tahun' => $tahun
                ]);
                return;
            }
            
            // Buat catatan
            $data_catatan = [
                'id_kamar' => $id_kamar,
                'minggu' => $minggu,
                'bulan' => $bulan,
                'tahun' => $tahun
            ];
            
            $id_catatan = $this->catatanModel->tambahCatatan($data_catatan);
            
            if ($id_catatan) {
                // Simpan alat elektronik
                foreach ($alat_nama as $index => $nama) {
                    if (!empty($nama)) {
                        $data_alat = [
                            'id_catatan' => $id_catatan,
                            'nama_alat' => $nama,
                            'jumlah' => $alat_jumlah[$index] ?? 1,
                            'daya_watt' => $alat_daya[$index],
                            'durasi_jam_perminggu' => $alat_durasi[$index]
                        ];
                        
                        $this->alatModel->tambahAlat($data_alat);
                    }
                }
                
                $this->setFlash('success', 'Catatan berhasil disimpan!');
                $this->redirect('penjaga/detailRumah/' . $kamar['id_rumah']);
            } else {
                $this->setFlash('error', 'Gagal menyimpan catatan!');
            }
        }
        
        // Get date range
        $date_range = getMingguDateRange($minggu, $bulan, $tahun);
        
        $data = [
            'kamar' => $kamar,
            'minggu' => $minggu,
            'bulan' => $bulan,
            'tahun' => $tahun,
            'nama_bulan' => getNamaBulan($bulan),
            'date_range' => $date_range
        ];
        
        $this->view('penjaga/input-catatan', $data);
    }
    
    /**
     * Lihat catatan penggunaan (untuk akses edit)
     */
    public function lihatCatatan($id_kamar) {
        // Cek akses
        $kamar = $this->kamarModel->getById($id_kamar);
        $rumah = $this->rumahModel->getById($kamar['id_rumah']);
        
        if (!$rumah || $rumah['email_penjaga'] != $_SESSION['email']) {
            $this->setFlash('error', 'Akses ditolak!');
            $this->redirect('penjaga/dashboard');
            return;
        }
        
        $bulan = $this->get('bulan', date('n'));
        $tahun = $this->get('tahun', date('Y'));
        $minggu = $this->get('minggu', 1);
        
        // Get catatan untuk minggu yang dipilih
        $catatan = $this->catatanModel->getCatatan($id_kamar, $minggu, $bulan, $tahun);
        
        $alat_list = [];
        $total_kwh = 0;
        $biaya = 0;
        
        if ($catatan) {
            $alat_list = $this->alatModel->getByCatatan($catatan['id_catatan']);
            $total_kwh = $this->alatModel->getTotalKwh($catatan['id_catatan']);
            $biaya = $total_kwh * $kamar['harga_per_kwh'];
        }
        
        // Get semua catatan dalam bulan (untuk check minggu mana yang ada data)
        $catatan_bulan = $this->catatanModel->getCatatanBulan($id_kamar, $bulan, $tahun);
        $minggu_terisi = array_column($catatan_bulan, 'minggu');
        
        // Get date range untuk minggu terpilih
        $date_range = getMingguDateRange($minggu, $bulan, $tahun);
        
        $data = [
            'kamar' => $kamar,
            'bulan' => $bulan,
            'tahun' => $tahun,
            'nama_bulan' => getNamaBulan($bulan),
            'minggu' => $minggu,
            'minggu_terisi' => $minggu_terisi,
            'catatan' => $catatan,
            'alat_list' => $alat_list,
            'total_kwh' => $total_kwh,
            'biaya' => $biaya,
            'date_range' => $date_range
        ];
        
        $this->view('penjaga/lihat-catatan', $data);
    }
    
    /**
     * Edit catatan penggunaan
     */
    public function editCatatan($id_catatan) {
        // Get catatan
        $catatan = $this->catatanModel->getDetailCatatan($id_catatan);
        
        if (!$catatan) {
            $this->setFlash('error', 'Catatan tidak ditemukan!');
            $this->redirect('penjaga/dashboard');
            return;
        }
        
        // Cek akses
        $rumah = $this->rumahModel->getById($catatan['id_rumah']);
        if ($rumah['email_penjaga'] != $_SESSION['email']) {
            $this->setFlash('error', 'Akses ditolak!');
            $this->redirect('penjaga/dashboard');
            return;
        }
        
        // Get alat elektronik
        $alat_list = $this->alatModel->getByCatatan($id_catatan);
        
        if ($this->isPost()) {
            // Update alat elektronik
            $alat_id = $_POST['alat_id'] ?? [];
            $alat_nama = $_POST['alat_nama'] ?? [];
            $alat_jumlah = $_POST['alat_jumlah'] ?? [];
            $alat_daya = $_POST['alat_daya'] ?? [];
            $alat_durasi = $_POST['alat_durasi'] ?? [];
            $alat_hapus = $_POST['alat_hapus'] ?? [];
            
            // Hapus alat yang ditandai
            if (!empty($alat_hapus)) {
                foreach ($alat_hapus as $id_alat_hapus) {
                    $this->alatModel->hapusAlat($id_alat_hapus);
                }
            }
            
            // Update/tambah alat
            foreach ($alat_nama as $index => $nama) {
                if (!empty($nama)) {
                    $data_alat = [
                        'nama_alat' => $nama,
                        'jumlah' => $alat_jumlah[$index] ?? 1,
                        'daya_watt' => $alat_daya[$index],
                        'durasi_jam_perminggu' => $alat_durasi[$index]
                    ];
                    
                    if (!empty($alat_id[$index])) {
                        // Update existing
                        $this->alatModel->updateAlat($alat_id[$index], $data_alat);
                    } else {
                        // Add new
                        $data_alat['id_catatan'] = $id_catatan;
                        $this->alatModel->tambahAlat($data_alat);
                    }
                }
            }
            
            $this->setFlash('success', 'Catatan berhasil diperbarui!');
            $this->redirect('penjaga/detailRumah/' . $catatan['id_rumah']);
        }
        
        // Get date range
        $date_range = getMingguDateRange($catatan['minggu'], $catatan['bulan'], $catatan['tahun']);
        
        $data = [
            'catatan' => $catatan,
            'alat_list' => $alat_list,
            'date_range' => $date_range
        ];
        
        $this->view('penjaga/edit-catatan', $data);
    }
}