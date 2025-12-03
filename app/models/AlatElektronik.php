<?php

/**
 * Model AlatElektronik
 * Mengelola data alat elektronik yang tercatat dalam catatan penggunaan
 */
class AlatElektronik extends Model
{
    protected $table = 'alat_elektronik';

    /**
     * Ambil semua alat elektronik berdasarkan catatan penggunaan
     * @param int $id_catatan
     * @return array
     */
    public function getByCatatan($id_catatan)
    {
        return $this->getAll(['id_catatan' => $id_catatan], 'tanggal_dibuat ASC');
    }

    /**
     * Ambil satu alat elektronik berdasarkan ID
     * @param int $id_alat
     * @return mixed
     */
    public function getById($id_alat)
    {
        return parent::getById($id_alat, 'id_alat');
    }

    /**
     * Tambah alat elektronik baru
     * @param array $data
     * @return int ID alat yang baru ditambahkan
     */
    public function tambahAlat($data)
    {
        return $this->insert($data);
    }

    /**
     * Update data alat elektronik
     * @param int   $id_alat
     * @param array $data
     * @return bool
     */
    public function updateAlat($id_alat, $data)
    {
        return $this->update($id_alat, $data, 'id_alat');
    }

    /**
     * Hapus satu alat elektronik
     * @param int $id_alat
     * @return bool
     */
    public function hapusAlat($id_alat)
    {
        return $this->delete($id_alat, 'id_alat');
    }

    /**
     * Hapus semua alat elektronik dalam satu catatan penggunaan
     * @param int $id_catatan
     * @return bool
     */
    public function hapusSemuaByCatatan($id_catatan)
    {
        $sql = "DELETE FROM {$this->table} WHERE id_catatan = :id_catatan";
        $this->db->query($sql);
        $this->db->bind(':id_catatan', $id_catatan);
        return $this->db->execute();
    }

    /**
     * Hitung total kWh dari semua alat dalam satu catatan
     * @param int $id_catatan
     * @return float
     */
    public function getTotalKwh($id_catatan)
    {
        $sql = "SELECT IFNULL(SUM(kwh_perminggu), 0) AS total 
                FROM {$this->table} 
                WHERE id_catatan = :id_catatan";

        $this->db->query($sql);
        $this->db->bind(':id_catatan', $id_catatan);
        return (float) $this->db->fetchColumn();
    }

    /**
     * Hitung jumlah alat elektronik dalam satu catatan
     * @param int $id_catatan
     * @return int
     */
    public function countByCatatan($id_catatan)
    {
        return $this->count(['id_catatan' => $id_catatan]);
    }
}