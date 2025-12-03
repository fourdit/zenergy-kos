<?php
/**
 * Model Kamar
 * Mengelola data kamar dalam rumah kos
 */

class Kamar extends Model {
    
    protected $table = 'kamar';
    
    /**
     * Get kamar by rumah
     * @param int $id_rumah
     * @return array
     */
    public function getByRumah($id_rumah) {
        return $this->getAll(['id_rumah' => $id_rumah], 'nama_kamar ASC');
    }
    
    /**
     * Get kamar by ID dengan detail
     * @param int $id_kamar
     * @return mixed
     */
    public function getById($id_kamar) {
        $sql = "SELECT k.*, r.nama_rumah, r.harga_per_kwh, 
                       p.nama as nama_penghuni
                FROM kamar k
                LEFT JOIN rumah r ON k.id_rumah = r.id_rumah
                LEFT JOIN pengguna p ON k.email_penghuni = p.email
                WHERE k.id_kamar = :id_kamar";
        
        $this->db->query($sql);
        $this->db->bind(':id_kamar', $id_kamar);
        return $this->db->fetch();
    }
    
    /**
     * Get kamar by penghuni email dengan detail rumah
     * @param string $email_penghuni
     * @return mixed
     */
    public function getByPenghuni($email_penghuni) {
        $sql = "SELECT k.*, r.nama_rumah, r.harga_per_kwh, r.id_rumah
                FROM kamar k
                LEFT JOIN rumah r ON k.id_rumah = r.id_rumah
                WHERE k.email_penghuni = :email_penghuni
                LIMIT 1";
        
        $this->db->query($sql);
        $this->db->bind(':email_penghuni', $email_penghuni);
        return $this->db->fetch();
    }
    
    /**
     * Tambah kamar baru
     * @param array $data
     * @return int
     */
    public function tambahKamar($data) {
        return $this->insert($data);
    }
    
    /**
     * Update kamar
     * @param int $id_kamar
     * @param array $data
     * @return bool
     */
    public function updateKamar($id_kamar, $data) {
        return $this->update($id_kamar, $data, 'id_kamar');
    }
    
    /**
     * Hapus kamar
     * @param int $id_kamar
     * @return bool
     */
    public function hapusKamar($id_kamar) {
        return $this->delete($id_kamar, 'id_kamar');
    }
    
    /**
     * Count kamar by rumah
     * @param int $id_rumah
     * @return int
     */
    public function countByRumah($id_rumah) {
        return $this->count(['id_rumah' => $id_rumah]);
    }
    
    /**
     * Get total kWh kamar dalam bulan tertentu
     * @param int $id_kamar
     * @param int $bulan
     * @param int $tahun
     * @return float
     */
    public function getTotalKwhBulan($id_kamar, $bulan, $tahun) {
        $sql = "SELECT IFNULL(SUM(ae.kwh_perminggu), 0) as total_kwh
                FROM catatan_penggunaan cp
                JOIN alat_elektronik ae ON cp.id_catatan = ae.id_catatan
                WHERE cp.id_kamar = :id_kamar
                  AND cp.bulan = :bulan
                  AND cp.tahun = :tahun";
        
        $this->db->query($sql);
        $this->db->bind(':id_kamar', $id_kamar);
        $this->db->bind(':bulan', $bulan);
        $this->db->bind(':tahun', $tahun);
        
        return (float) $this->db->fetchColumn();
    }
    
    /**
     * Get ringkasan penggunaan kamar dengan perhitungan
     * @param int $id_kamar
     * @param int $bulan
     * @param int $tahun
     * @return array
     */
    public function getRingkasanPenggunaan($id_kamar, $bulan, $tahun) {
        $kamar = $this->getById($id_kamar);
        
        if (!$kamar) {
            return null;
        }
        
        $total_kwh = $this->getTotalKwhBulan($id_kamar, $bulan, $tahun);
        $persentase = ($total_kwh / $kamar['jatah_maksimal_kwh']) * 100;
        $biaya = $total_kwh * $kamar['harga_per_kwh'];
        $status = getStatusBadge($persentase);
        
        return [
            'kamar' => $kamar,
            'total_kwh' => $total_kwh,
            'persentase' => $persentase,
            'biaya' => $biaya,
            'status' => $status
        ];
    }
    
    /**
     * Get semua kamar rumah dengan ringkasan penggunaan
     * @param int $id_rumah
     * @param int $bulan
     * @param int $tahun
     * @return array
     */
    public function getSemuaKamarDenganRingkasan($id_rumah, $bulan, $tahun) {
        $kamar_list = $this->getByRumah($id_rumah);
        $result = [];
        
        foreach ($kamar_list as $kamar) {
            $ringkasan = $this->getRingkasanPenggunaan($kamar['id_kamar'], $bulan, $tahun);
            if ($ringkasan) {
                $result[] = $ringkasan;
            }
        }
        
        return $result;
    }
}