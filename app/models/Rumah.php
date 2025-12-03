<?php
/**
 * Model Rumah
 * Mengelola data rumah kos
 */
class Rumah extends Model
{
    protected $table = 'rumah';

    /**
     * Get semua rumah milik owner tertentu
     * @param int $id_owner
     * @return array
     */
    public function getByOwner($id_owner)
    {
        return $this->getAll(['id_owner' => $id_owner], 'tanggal_dibuat DESC');
    }

    /**
     * Get rumah berdasarkan email penjaga
     * @param string $email_penjaga
     * @return mixed
     */
    public function getByPenjaga($email_penjaga)
    {
        return $this->getOne(['email_penjaga' => $email_penjaga]);
    }

    /**
     * Get detail rumah berdasarkan ID (termasuk nama owner & penjaga)
     * @param int $id_rumah
     * @return mixed
     */
    public function getById($id_rumah)
    {
        $sql = "SELECT r.*, 
                       p.nama AS nama_owner, 
                       p.email AS email_owner,
                       pj.nama AS nama_penjaga
                FROM rumah r
                LEFT JOIN pengguna p ON r.id_owner = p.id_pengguna
                LEFT JOIN pengguna pj ON r.email_penjaga = pj.email
                WHERE r.id_rumah = :id_rumah";

        $this->db->query($sql);
        $this->db->bind(':id_rumah', $id_rumah);
        return $this->db->fetch();
    }

    /**
     * Tambah rumah baru
     * @param array $data
     * @return int ID rumah yang baru ditambahkan
     */
    public function tambahRumah($data)
    {
        return $this->insert($data);
    }

    /**
     * Update data rumah
     * @param int   $id_rumah
     * @param array $data
     * @return bool
     */
    public function updateRumah($id_rumah, $data)
    {
        return $this->update($id_rumah, $data, 'id_rumah');
    }

    /**
     * Hapus rumah
     * @param int $id_rumah
     * @return bool
     */
    public function hapusRumah($id_rumah)
    {
        return $this->delete($id_rumah, 'id_rumah');
    }

    /**
     * Hitung jumlah rumah milik seorang owner
     * @param int $id_owner
     * @return int
     */
    public function countByOwner($id_owner)
    {
        return $this->count(['id_owner' => $id_owner]);
    }

    /**
     * Total kWh penggunaan listrik sebuah rumah pada bulan & tahun tertentu
     * @param int $id_rumah
     * @param int $bulan
     * @param int $tahun
     * @return float
     */
    public function getTotalKwhBulan($id_rumah, $bulan, $tahun)
    {
        $sql = "SELECT IFNULL(SUM(ae.kwh_perminggu), 0) AS total_kwh
                FROM catatan_penggunaan cp
                JOIN alat_elektronik ae ON cp.id_catatan = ae.id_catatan
                JOIN kamar k ON cp.id_kamar = k.id_kamar
                WHERE k.id_rumah = :id_rumah
                  AND cp.bulan = :bulan
                  AND cp.tahun = :tahun";

        $this->db->query($sql);
        $this->db->bind(':id_rumah', $id_rumah);
        $this->db->bind(':bulan', $bulan);
        $this->db->bind(':tahun', $tahun);

        return (float) $this->db->fetchColumn();
    }

    /**
     * Data untuk chart harian (simulasi jika belum ada data harian real)
     * @param int $id_rumah
     * @param int $bulan
     * @param int $tahun
     * @return array
     */
    public function getChartDataHarian($id_rumah, $bulan, $tahun)
    {
        $jumlah_hari     = cal_days_in_month(CAL_GREGORIAN, $bulan, $tahun);
        $total_kwh_bulan = $this->getTotalKwhBulan($id_rumah, $bulan, $tahun);

        // Distribusi merata per hari + variasi kecil untuk tampilan lebih natural
        $kwh_per_hari = $total_kwh_bulan / $jumlah_hari;

        $data = [];
        for ($hari = 1; $hari <= $jumlah_hari; $hari++) {
            $variasi = 1 + (rand(-15, 15) / 100); // ±15%
            $kwh     = $kwh_per_hari * $variasi;

            $data[] = [
                'tanggal' => $hari,
                'label'   => $hari . ' ' . substr($this->getNamaBulan($bulan), 0, 3),
                'kwh'     => round($kwh, 1)
            ];
        }

        return $data;
    }

    /**
     * Helper untuk nama bulan (jika belum ada fungsi global)
     * @param int $bulan
     * @return string
     */
    private function getNamaBulan($bulan)
    {
        $daftar = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];
        return $daftar[$bulan] ?? '';
    }
}