<?php
/**
 * Model CatatanPenggunaan
 * Mengelola catatan penggunaan listrik mingguan
 */

class CatatanPenggunaan extends Model {
    
    protected $table = 'catatan_penggunaan';
    
    /**
     * Get catatan by kamar, minggu, bulan, tahun
     * @param int $id_kamar
     * @param int $minggu
     * @param int $bulan
     * @param int $tahun
     * @return mixed
     */
    public function getCatatan($id_kamar, $minggu, $bulan, $tahun) {
        return $this->getOne([
            'id_kamar' => $id_kamar,
            'minggu' => $minggu,
            'bulan' => $bulan,
            'tahun' => $tahun
        ]);
    }
    
    /**
     * Get semua catatan kamar dalam bulan tertentu
     * @param int $id_kamar
     * @param int $bulan
     * @param int $tahun
     * @return array
     */
    public function getCatatanBulan($id_kamar, $bulan, $tahun) {
        return $this->getAll([
            'id_kamar' => $id_kamar,
            'bulan' => $bulan,
            'tahun' => $tahun
        ], 'minggu ASC');
    }
    
    /**
     * Cek apakah minggu sudah ada catatan
     * @param int $id_kamar
     * @param int $minggu
     * @param int $bulan
     * @param int $tahun
     * @return bool
     */
    public function mingguSudahTerisi($id_kamar, $minggu, $bulan, $tahun) {
        return $this->exists([
            'id_kamar' => $id_kamar,
            'minggu' => $minggu,
            'bulan' => $bulan,
            'tahun' => $tahun
        ]);
    }
    
    /**
     * Get minggu yang tersedia (belum terisi) dalam bulan
     * @param int $id_kamar
     * @param int $bulan
     * @param int $tahun
     * @return array
     */
    public function getMingguTersedia($id_kamar, $bulan, $tahun) {
        $tersedia = [];
        for ($minggu = 1; $minggu <= 5; $minggu++) {
            if (!$this->mingguSudahTerisi($id_kamar, $minggu, $bulan, $tahun)) {
                $tersedia[] = $minggu;
            }
        }
        return $tersedia;
    }
    
    /**
     * Tambah catatan baru
     * @param array $data
     * @return int
     */
    public function tambahCatatan($data) {
        // Generate tanggal range otomatis
        $range = getMingguDateRange($data['minggu'], $data['bulan'], $data['tahun']);
        $data['tanggal_mulai'] = $range['start'];
        $data['tanggal_selesai'] = $range['end'];
        
        return $this->insert($data);
    }
    
    /**
     * Update catatan
     * @param int $id_catatan
     * @param array $data
     * @return bool
     */
    public function updateCatatan($id_catatan, $data) {
        return $this->update($id_catatan, $data, 'id_catatan');
    }
    
    /**
     * Hapus catatan
     * @param int $id_catatan
     * @return bool
     */
    public function hapusCatatan($id_catatan) {
        return $this->delete($id_catatan, 'id_catatan');
    }
    
    /**
     * Get detail catatan dengan alat elektronik
     * @param int $id_catatan
     * @return array
     */
    public function getDetailCatatan($id_catatan) {
        $sql = "SELECT cp.*, k.nama_kamar, k.email_penghuni, k.jatah_maksimal_kwh,
                       r.nama_rumah, r.harga_per_kwh, r.id_rumah,
                       IFNULL(SUM(ae.kwh_perminggu), 0) as total_kwh
                FROM catatan_penggunaan cp
                LEFT JOIN kamar k ON cp.id_kamar = k.id_kamar
                LEFT JOIN rumah r ON k.id_rumah = r.id_rumah
                LEFT JOIN alat_elektronik ae ON cp.id_catatan = ae.id_catatan
                WHERE cp.id_catatan = :id_catatan
                GROUP BY cp.id_catatan";
        
        $this->db->query($sql);
        $this->db->bind(':id_catatan', $id_catatan);
        return $this->db->fetch();
    }
}