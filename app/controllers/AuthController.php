<?php
/**
 * AuthController
 * Mengelola authentication (register, login, logout)
 */

class AuthController extends Controller {
    
    private $penggunaModel;
    
    public function __construct() {
        $this->penggunaModel = $this->model('Pengguna');
    }
    
    /**
     * Halaman login
     */
    public function login() {
        // Jika sudah login, redirect ke dashboard
        if (isLoggedIn()) {
            $this->redirectToDashboard();
        }
        
        // Jika form disubmit
        if ($this->isPost()) {
            $email = $this->post('email');
            $password = $this->post('password');
            
            // Validasi
            if (empty($email) || empty($password)) {
                $this->setFlash('error', 'Email dan password harus diisi!');
                $this->view('auth/login');
                return;
            }
            
            // Coba login
            $user = $this->penggunaModel->login($email, $password);
            
            if ($user) {
                // Set session
                $_SESSION['id_pengguna'] = $user['id_pengguna'];
                $_SESSION['nama'] = $user['nama'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['foto_profil'] = $user['foto_profil'];
                
                $this->setFlash('success', 'Login berhasil! Selamat datang, ' . $user['nama']);
                $this->redirectToDashboard();
            } else {
                $this->setFlash('error', 'Email atau password salah!');
            }
        }
        
        $this->view('auth/login');
    }
    
    /**
     * Halaman register
     */
    public function register() {
        // Jika sudah login, redirect ke dashboard
        if (isLoggedIn()) {
            $this->redirectToDashboard();
        }
        
        // Jika form disubmit
        if ($this->isPost()) {
            $nama = $this->post('nama');
            $email = $this->post('email');
            $password = $this->post('password');
            $role = $this->post('role');
            
            // Validasi
            $errors = [];
            
            if (empty($nama)) {
                $errors[] = 'Nama harus diisi!';
            }
            
            if (empty($email)) {
                $errors[] = 'Email harus diisi!';
            } elseif (!isValidEmail($email)) {
                $errors[] = 'Format email tidak valid!';
            } elseif ($this->penggunaModel->emailExists($email)) {
                $errors[] = 'Email sudah terdaftar!';
            }
            
            if (empty($password)) {
                $errors[] = 'Password harus diisi!';
            } elseif (strlen($password) < PASSWORD_MIN_LENGTH) {
                $errors[] = 'Password minimal ' . PASSWORD_MIN_LENGTH . ' karakter!';
            }
            
            if (empty($role) || !in_array($role, ['owner', 'penjaga', 'penghuni'])) {
                $errors[] = 'Role harus dipilih!';
            }
            
            // Jika ada error
            if (!empty($errors)) {
                $this->setFlash('error', implode('<br>', $errors));
                $this->view('auth/register', [
                    'nama' => $nama,
                    'email' => $email,
                    'role' => $role
                ]);
                return;
            }
            
            // Register user
            $data = [
                'nama' => $nama,
                'email' => $email,
                'password' => $password,
                'role' => $role
            ];
            
            $id_pengguna = $this->penggunaModel->register($data);
            
            if ($id_pengguna) {
                $this->setFlash('success', 'Registrasi berhasil! Silakan login.');
                $this->redirect('auth/login');
            } else {
                $this->setFlash('error', 'Registrasi gagal! Silakan coba lagi.');
            }
        }
        
        $this->view('auth/register');
    }
    
    /**
     * Logout
     */
    public function logout() {
        // Hapus semua session
        session_unset();
        session_destroy();
        
        $this->setFlash('success', 'Anda telah logout.');
        $this->redirect('auth/login');
    }
    
    /**
     * Redirect ke dashboard sesuai role
     */
    private function redirectToDashboard() {
        $role = $_SESSION['role'];
        
        switch ($role) {
            case 'owner':
                $this->redirect('owner/dashboard');
                break;
            case 'penjaga':
                $this->redirect('penjaga/dashboard');
                break;
            case 'penghuni':
                $this->redirect('penghuni/dashboard');
                break;
            default:
                $this->redirect('auth/login');
        }
    }
}