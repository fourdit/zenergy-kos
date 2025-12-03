<?php
/**
 * Model Pengguna
 * Mengelola data user (Owner, Penjaga, Penghuni)
 */

class Pengguna extends Model {
    
    protected $table = 'pengguna';
    
    /**
     * Register user baru
     * @param array $data
     * @return int|bool User ID jika berhasil, false jika gagal
     */
    public function register($data) {
        // Hash password
        $data['password'] = password_hash($data['password'], HASH_ALGO);
        
        try {
            return $this->insert($data);
        } catch (Exception $e) {
            return false;
        }
    }
    
    /**
     * Login user
     * @param string $email
     * @param string $password
     * @return array|bool Data user jika berhasil, false jika gagal
     */
    public function login($email, $password) {
        $user = $this->getOne(['email' => $email]);
        
        if ($user && password_verify($password, $user['password'])) {
            // Hapus password dari array sebelum return
            unset($user['password']);
            return $user;
        }
        
        return false;
    }
    
    /**
     * Get user by email
     * @param string $email
     * @return mixed
     */
    public function getByEmail($email) {
        return $this->getOne(['email' => $email]);
    }
    
    /**
     * Check apakah email sudah terdaftar
     * @param string $email
     * @return bool
     */
    public function emailExists($email) {
        return $this->exists(['email' => $email]);
    }
    
    /**
     * Update profil user
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function updateProfil($id, $data) {
        return $this->update($id, $data, 'id_pengguna');
    }
    
    /**
     * Update foto profil
     * @param int $id
     * @param string $filename
     * @return bool
     */
    public function updateFotoProfil($id, $filename) {
        return $this->update($id, ['foto_profil' => $filename], 'id_pengguna');
    }
    
    /**
     * Hapus user
     * @param int $id
     * @return bool
     */
    public function hapusUser($id) {
        return $this->delete($id, 'id_pengguna');
    }
    
    /**
     * Get user by role
     * @param string $role
     * @return array
     */
    public function getByRole($role) {
        return $this->getAll(['role' => $role]);
    }
    
    /**
     * Cek apakah email terdaftar dengan role tertentu
     * @param string $email
     * @param string $role
     * @return bool
     */
    public function emailExistsWithRole($email, $role) {
        return $this->exists(['email' => $email, 'role' => $role]);
    }
    
    /**
     * Get total user by role
     * @param string $role
     * @return int
     */
    public function countByRole($role) {
        return $this->count(['role' => $role]);
    }
}