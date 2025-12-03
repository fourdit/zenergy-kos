<?php
/**
 * ProfileController
 * Mengelola profil user (semua role)
 */

class ProfileController extends Controller {
    
    private $penggunaModel;
    
    public function __construct() {
        $this->requireLogin();
        $this->penggunaModel = $this->model('Pengguna');
    }
    
    /**
     * Halaman profil
     */
    public function index() {
        $id_pengguna = $_SESSION['id_pengguna'];
        $user = $this->penggunaModel->getByIdProfile($id_pengguna, 'id_pengguna');
        
        $this->view('profile/profile', ['user' => $user]);
    }
    
    /**
     * Update profil
     */
    public function update() {
        if (!$this->isPost()) {
            $this->redirect('profile/index');
            return;
        }
        
        $id_pengguna = $_SESSION['id_pengguna'];
        $nama = $this->post('nama');
        $email = $this->post('email');
        
        // Validasi
        $errors = [];
        
        if (empty($nama)) {
            $errors[] = 'Nama harus diisi!';
        }
        
        if (empty($email)) {
            $errors[] = 'Email harus diisi!';
        } elseif (!isValidEmail($email)) {
            $errors[] = 'Format email tidak valid!';
        } else {
            // Cek apakah email sudah digunakan user lain
            $existing = $this->penggunaModel->getByEmail($email);
            if ($existing && $existing['id_pengguna'] != $id_pengguna) {
                $errors[] = 'Email sudah digunakan user lain!';
            }
        }
        
        if (!empty($errors)) {
            $this->setFlash('error', implode('<br>', $errors));
            $this->redirect('profile/index');
            return;
        }
        
        // Update profil
        $data = [
            'nama' => $nama,
            'email' => $email
        ];
        
        if ($this->penggunaModel->updateProfil($id_pengguna, $data)) {
            // Update session
            $_SESSION['nama'] = $nama;
            $_SESSION['email'] = $email;
            
            $this->setFlash('success', 'Profil berhasil diperbarui!');
        } else {
            $this->setFlash('error', 'Gagal memperbarui profil!');
        }
        
        $this->redirect('profile/index');
    }
    
    /**
     * Update foto profil
     */
    public function updateFoto() {
        if (!$this->isPost()) {
            $this->redirect('profile/index');
            return;
        }
        
        $id_pengguna = $_SESSION['id_pengguna'];
        $user = $this->penggunaModel->getByIdProfile($id_pengguna, 'id_pengguna');
        
        // Upload foto baru
        if (!isset($_FILES['foto_profil']) || $_FILES['foto_profil']['error'] === UPLOAD_ERR_NO_FILE) {
            $this->setFlash('error', 'Pilih foto terlebih dahulu!');
            $this->redirect('profile/index');
            return;
        }
        
        $upload = $this->uploadFile($_FILES['foto_profil'], 'profil');
        
        if (!$upload['success']) {
            $this->setFlash('error', $upload['error']);
            $this->redirect('profile/index');
            return;
        }
        
        // Hapus foto lama
        if ($user['foto_profil']) {
            $this->deleteFile($user['foto_profil'], 'profil');
        }
        
        // Update database
        if ($this->penggunaModel->updateFotoProfil($id_pengguna, $upload['filename'])) {
            $_SESSION['foto_profil'] = $upload['filename'];
            $this->setFlash('success', 'Foto profil berhasil diperbarui!');
        } else {
            $this->setFlash('error', 'Gagal memperbarui foto profil!');
        }
        
        $this->redirect('profile/index');
    }
    
    /**
     * Hapus akun
     */
    public function hapusAkun() {
        if (!$this->isPost()) {
            $this->redirect('profile/index');
            return;
        }
        
        $id_pengguna = $_SESSION['id_pengguna'];
        $user = $this->penggunaModel->getByIdProfile($id_pengguna, 'id_pengguna');
        
        // Hapus foto profil jika ada
        if ($user['foto_profil']) {
            $this->deleteFile($user['foto_profil'], 'profil');
        }
        
        // Hapus user (cascade akan menghapus data terkait)
        if ($this->penggunaModel->hapusUser($id_pengguna)) {
            // Logout
            session_unset();
            session_destroy();
            
            $this->setFlash('success', 'Akun berhasil dihapus.');
            $this->redirect('auth/login');
        } else {
            $this->setFlash('error', 'Gagal menghapus akun!');
            $this->redirect('profile/index');
        }
    }
}