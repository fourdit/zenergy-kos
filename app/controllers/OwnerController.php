<?php
/**
 * OwnerController
 * Mengelola semua fungsi untuk role Owner
 */

class OwnerController extends Controller {
    
    private $rumahModel;
    private $kamarModel;
    private $penggunaModel;
    
    public function __construct() {
        $this->requireRole('owner');
        
        $this->rumahModel = $this->model('Rumah');
        $this->kamarModel = $this->model('Kamar');
        $this->penggunaModel = $this->model('Pengguna');
    }
    
    /**
     * Dashboard Owner
     */
    public function dashboard() {
        $id_owner = $_SESSION['id_pengguna'];
        
        // Get semua rumah owner
        $rumah_list = $this->rumahModel->getByOwner($id_owner);
        
        // Hitung total properti, kamar, dan biaya
        $total_properti = count($rumah_list);
        $total_kamar = 0;
        $total_biaya = 0;
        
        $bulan = date('n');
        $tahun = date('Y');
        
        foreach ($rumah_list as &$rumah) {
            $jumlah_kamar = $this->kamarModel->countByRumah($rumah['id_rumah']);
            $total_kwh = $this->rumahModel->getTotalKwhBulan($rumah['id_rumah'], $bulan, $tahun);
            $biaya = $total_kwh * $rumah['harga_per_kwh'];
            
            $rumah['jumlah_kamar'] = $jumlah_kamar;
            $rumah['total_kwh'] = $total_kwh;
            $rumah['biaya'] = $biaya;
            $rumah['persentase_terisi'] = $jumlah_kamar > 0 ? rand(60, 90) : 0; // Simulasi
            
            $total_kamar += $jumlah_kamar;
            $total_biaya += $biaya;
        }
        
        $data = [
            'rumah_list' => $rumah_list,
            'total_properti' => $total_properti,
            'total_kamar' => $total_kamar,
            'total_biaya' => $total_biaya
        ];
        
        $this->view('owner/dashboard', $data);
    }
    
    /**
     * Halaman tambah rumah
     */
    public function tambahRumah() {
        if ($this->isPost()) {
            // Ambil data form
            $nama_rumah = $this->post('nama_rumah');
            $email_penjaga = $this->post('email_penjaga');
            $harga_per_kwh = $this->post('harga_per_kwh');
            $kapasitas_va = $this->post('kapasitas_va', 2200);
            
            // Data kamar (array)
            $kamar_nama = $_POST['kamar_nama'] ?? [];
            $kamar_jatah = $_POST['kamar_jatah'] ?? [];
            $kamar_email = $_POST['kamar_email'] ?? [];
            
            // Validasi
            $errors = [];
            
            if (empty($nama_rumah)) {
                $errors[] = 'Nama rumah harus diisi!';
            }
            
            if (!empty($email_penjaga)) {
                if (!isValidEmail($email_penjaga)) {
                    $errors[] = 'Format email penjaga tidak valid!';
                } elseif (!$this->penggunaModel->emailExistsWithRole($email_penjaga, 'penjaga')) {
                    $errors[] = 'Email penjaga tidak terdaftar di sistem!';
                }
            }
            
            if (empty($harga_per_kwh) || $harga_per_kwh <= 0) {
                $errors[] = 'Harga per kWh harus diisi dengan nilai valid!';
            }
            
            if (empty($kamar_nama)) {
                $errors[] = 'Minimal harus ada 1 kamar!';
            }
            
            // Validasi email penghuni
            foreach ($kamar_email as $email) {
                if (!empty($email) && !$this->penggunaModel->emailExistsWithRole($email, 'penghuni')) {
                    $errors[] = "Email penghuni $email tidak terdaftar di sistem!";
                }
            }
            
            if (!empty($errors)) {
                $this->setFlash('error', implode('<br>', $errors));
                $this->view('owner/tambah-rumah');
                return;
            }
            
            // Upload foto
            $foto_rumah = null;
            if (isset($_FILES['foto_rumah']) && $_FILES['foto_rumah']['error'] !== UPLOAD_ERR_NO_FILE) {
                $upload = $this->uploadFile($_FILES['foto_rumah'], 'rumah');
                if ($upload['success']) {
                    $foto_rumah = $upload['filename'];
                } else {
                    $this->setFlash('error', $upload['error']);
                    $this->view('owner/tambah-rumah');
                    return;
                }
            }
            
            // Simpan rumah
            $data_rumah = [
                'id_owner' => $_SESSION['id_pengguna'],
                'nama_rumah' => $nama_rumah,
                'email_penjaga' => $email_penjaga,
                'harga_per_kwh' => $harga_per_kwh,
                'kapasitas_va' => $kapasitas_va,
                'foto_rumah' => $foto_rumah
            ];
            
            $id_rumah = $this->rumahModel->tambahRumah($data_rumah);
            
            if ($id_rumah) {
                // Simpan kamar
                foreach ($kamar_nama as $index => $nama) {
                    if (!empty($nama)) {
                        $data_kamar = [
                            'id_rumah' => $id_rumah,
                            'nama_kamar' => $nama,
                            'jatah_maksimal_kwh' => $kamar_jatah[$index] ?? 100,
                            'email_penghuni' => !empty($kamar_email[$index]) ? $kamar_email[$index] : null
                        ];
                        
                        $this->kamarModel->tambahKamar($data_kamar);
                    }
                }
                
                $this->setFlash('success', 'Rumah berhasil ditambahkan!');
                $this->redirect('owner/dashboard');
            } else {
                $this->setFlash('error', 'Gagal menambahkan rumah!');
            }
        }
        
        $this->view('owner/tambah-rumah');
    }
    
    /**
     * Halaman edit rumah
     */
    public function editRumah($id_rumah) {
        // Cek ownership
        $rumah = $this->rumahModel->getById($id_rumah);
        if (!$rumah || $rumah['id_owner'] != $_SESSION['id_pengguna']) {
            $this->setFlash('error', 'Rumah tidak ditemukan!');
            $this->redirect('owner/dashboard');
            return;
        }
        
        // Get kamar
        $kamar_list = $this->kamarModel->getByRumah($id_rumah);
        
        if ($this->isPost()) {
            // Ambil data form
            $nama_rumah = $this->post('nama_rumah');
            $email_penjaga = $this->post('email_penjaga');
            $harga_per_kwh = $this->post('harga_per_kwh');
            $kapasitas_va = $this->post('kapasitas_va', 2200);
            
            // Data kamar
            $kamar_id = $_POST['kamar_id'] ?? [];
            $kamar_nama = $_POST['kamar_nama'] ?? [];
            $kamar_jatah = $_POST['kamar_jatah'] ?? [];
            $kamar_email = $_POST['kamar_email'] ?? [];
            $kamar_hapus = $_POST['kamar_hapus'] ?? [];
            
            // Validasi (sama seperti tambah)
            $errors = [];
            
            if (empty($nama_rumah)) {
                $errors[] = 'Nama rumah harus diisi!';
            }
            
            if (!empty($email_penjaga) && !$this->penggunaModel->emailExistsWithRole($email_penjaga, 'penjaga')) {
                $errors[] = 'Email penjaga tidak terdaftar!';
            }
            
            if (!empty($errors)) {
                $this->setFlash('error', implode('<br>', $errors));
                $this->view('owner/edit-rumah', ['rumah' => $rumah, 'kamar_list' => $kamar_list]);
                return;
            }
            
            // Upload foto baru jika ada
            $foto_rumah = $rumah['foto_rumah'];
            if (isset($_FILES['foto_rumah']) && $_FILES['foto_rumah']['error'] !== UPLOAD_ERR_NO_FILE) {
                $upload = $this->uploadFile($_FILES['foto_rumah'], 'rumah');
                if ($upload['success']) {
                    // Hapus foto lama
                    if ($foto_rumah) {
                        $this->deleteFile($foto_rumah, 'rumah');
                    }
                    $foto_rumah = $upload['filename'];
                }
            }
            
            // Update rumah
            $data_rumah = [
                'nama_rumah' => $nama_rumah,
                'email_penjaga' => $email_penjaga,
                'harga_per_kwh' => $harga_per_kwh,
                'kapasitas_va' => $kapasitas_va,
                'foto_rumah' => $foto_rumah
            ];
            
            $this->rumahModel->updateRumah($id_rumah, $data_rumah);
            
            // Hapus kamar yang ditandai
            if (!empty($kamar_hapus)) {
                foreach ($kamar_hapus as $id_kamar_hapus) {
                    $this->kamarModel->hapusKamar($id_kamar_hapus);
                }
            }
            
            // Update/tambah kamar
            foreach ($kamar_nama as $index => $nama) {
                if (!empty($nama)) {
                    $data_kamar = [
                        'nama_kamar' => $nama,
                        'jatah_maksimal_kwh' => $kamar_jatah[$index] ?? 100,
                        'email_penghuni' => !empty($kamar_email[$index]) ? $kamar_email[$index] : null
                    ];
                    
                    if (!empty($kamar_id[$index])) {
                        // Update existing
                        $this->kamarModel->updateKamar($kamar_id[$index], $data_kamar);
                    } else {
                        // Add new
                        $data_kamar['id_rumah'] = $id_rumah;
                        $this->kamarModel->tambahKamar($data_kamar);
                    }
                }
            }
            
            $this->setFlash('success', 'Rumah berhasil diperbarui!');
            $this->redirect('owner/dashboard');
        }
        
        $this->view('owner/edit-rumah', [
            'rumah' => $rumah,
            'kamar_list' => $kamar_list
        ]);
    }
    
    /**
     * Detail rumah dengan penggunaan listrik
     */
    public function detailRumah($id_rumah) {
        // Cek ownership
        $rumah = $this->rumahModel->getById($id_rumah);
        if (!$rumah || $rumah['id_owner'] != $_SESSION['id_pengguna']) {
            $this->setFlash('error', 'Rumah tidak ditemukan!');
            $this->redirect('owner/dashboard');
            return;
        }
        
        // Get bulan dan tahun dari query atau default sekarang
        $bulan = $this->get('bulan', date('n'));
        $tahun = $this->get('tahun', date('Y'));
        
        // Get data penggunaan
        $total_kwh = $this->rumahModel->getTotalKwhBulan($id_rumah, $bulan, $tahun);
        $biaya_listrik = $total_kwh * $rumah['harga_per_kwh'];
        
        // Hitung rata-rata harian
        $jumlah_hari = cal_days_in_month(CAL_GREGORIAN, $bulan, $tahun);
        $penggunaan_harian = $total_kwh / $jumlah_hari;
        
        // Get data kamar dengan ringkasan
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
        
        $this->view('owner/detail-rumah', $data);
    }
}