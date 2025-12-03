<?php

/**
 * Model Kamar
 * Mengelola data kamar di dalam rumah kos
 */
class Kamar extends Model
{
    protected $table = 'kamar';

    /**
     * Ambil semua kamar berdasarkan rumah tertentu
     * @param int $id_rumah
     * @return array
     */
    public function getByRumah($id_rumah)
    {
        return $this->getAll(['id_rumah' => $id_rumah], 'nama_kamar ASC');
    }

    /**
     * Ambil detail kamar lengkap beserta nama rumah dan nama penghuni
     * @param int $id_kamar
     * @return mixed
     */
    public function getById($id_kamar)
    {
        $sql = "SELECT k.*, 
                       r.nama_rumah, 
                       r.harga_per_kwh, 
                       p.nama AS nama_penghuni
                FROM kamar k
                LEFT JOIN rumah r ON k.id_rumah = r.id_rumah
                LEFT JOIN pengguna p ON k.email_penghuni = p.email
                WHERE k.id_kamar = :id_kamar";

        $this->db->query($sql);
        $this->db->bind(':id_kamar', $id_kamar);
        return $this->db->fetch();
    }

    /**
     * Ambil kamar berdasarkan email penghuni
     * @param string $email_penghuni
     * @return mixed
     */
    public function getByPenghuni($email_penghuni)
    {
        return $this->getOne(['email_penghuni' => $email_penghuni]);
    }

    /**
     * Tambah kamar baru
     * @param array $data
     * @return int ID kamar yang baru ditambahkan
     */
    public function tambahKamar($data)
    {
        return $this->insert($data);
    }

    /**
     * Update data kamar
     * @param int   $id_kamar
     * @param array $data
     * @return bool
     */
    public function updateKamar($id_kamar, $data)
    {
        return $this->update($id_kamar, $data, 'id_kamar');
    }

    /**
     * Hapus kamar
     * @param int $id_kamar
     * @return bool
     */
    public function hapusKamar($id_kamar)
    {
        return $this->delete($id_kamar, 'id_kamar');
    }

    /**
     * Hitung jumlah kamar pada sebuah rumah
     * @param int $id_rumah
     * @return int
     */
    public function countByRumah($id_rumah)
    {
        return $this->count(['id_rumah' => $id_rumah]);
    }

    /**
     * Total kWh yang digunakan kamar pada bulan & tahun tertentu
     * @param int $id_kamar
     * @param int $bulan
     * @param int $tahun
     * @return float
     */
    public function getTotalKwhBulan($id_kamar, $bulan, $tahun)
    {
        $sql = "SELECT IFNULL(SUM(ae.kwh_perminggu), 0) AS total_kwh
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
     * Ringkasan penggunaan listrik kamar (termasuk biaya & status)
     * @param int $id_kamar
     * @param int $bulan
     * @param int $tahun
     * @return array|null
     */
    public function getRingkasanPenggunaan($id_kamar, $bulan, $tahun)
    {
        $kamar = $this->getById($id_kamar);
        if (!$kamar) {
            return null;
        }

        $total_kwh   = $this->getTotalKwhBulan($id_kamar, $bulan, $tahun);
        $jatah_maks  = $kamar['jatah_maksimal_kwh'];
        $persentase  = $jatah_maks > 0 ? ($total_kwh / $jatah_maks) * 100 : 0;
        $biaya       = $total_kwh * $kamar['harga_per_kwh'];
        $status      = getStatusBadge($persentase); // pastikan fungsi ini ada di helper

        return [
            'kamar'       => $kamar,
            'total_kwh'   => $total_kwh,
            'persentase'  => round($persentase, 2),
            'biaya'       => $biaya,
            'status'      => $status
        ];
    }

    /**
     * Ambil semua kamar di sebuah rumah beserta ringkasan penggunaannya
     * @param int $id_rumah
     * @param int $bulan
     * @param int $tahun
     * @return array
     */
    public function getSemuaKamarDenganRingkasan($id_rumah, $bulan, $tahun)
    {
        $kamar_list = $this->getByRumah($id_rumah);
        $result     = [];

        foreach ($kamar_list as $kamar) {
            $ringkasan = $this->getRingkasanPenggunaan($kamar['id_kamar'], $bulan, $tahun);
            if ($ringkasan) {
                $result[] = $ringkasan;
            }
        }

        return $result;
    }
}