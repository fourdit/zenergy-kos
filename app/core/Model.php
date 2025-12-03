<?php

/**
 * Class Model
 * Base class untuk semua model di aplikasi
 */
class Model
{
    protected $db;
    protected $table;

    /**
     * Constructor - Inisialisasi koneksi database
     */
    public function __construct()
    {
        $this->db = new Database();
    }

    /**
     * Ambil semua data dari tabel
     * @param array  $conditions Contoh: ['status' => 'aktif', 'id_owner' => 5]
     * @param string $orderBy    Contoh: 'created_at DESC'
     * @return array
     */
    public function getAll($conditions = [], $orderBy = '')
    {
        $sql = "SELECT * FROM {$this->table}";

        if (!empty($conditions)) {
            $where = implode(' AND ', array_map(function ($key) {
                return "$key = :$key";
            }, array_keys($conditions)));
            $sql .= " WHERE $where";
        }

        if (!empty($orderBy)) {
            $sql .= " ORDER BY $orderBy";
        }

        $this->db->query($sql);

        foreach ($conditions as $key => $value) {
            $this->db->bind(":$key", $value);
        }

        return $this->db->fetchAll();
    }

    /**
     * Ambil satu record berdasarkan ID
     * @param int    $id
     * @param string $idColumn
     * @return mixed
     */
    public function getByIdProfile($id, $idColumn = 'id')
    {
        $sql = "SELECT * FROM {$this->table} WHERE $idColumn = :id LIMIT 1";
        $this->db->query($sql);
        $this->db->bind(':id', $id);
        $this->db->execute();  // <--- INI YANG SELAMA INI KURANG!!!
        return $this->db->fetch();
    }

    public function getById($id)
    {
        $sql = "SELECT * FROM {$this->table} WHERE $idColumn = :id LIMIT 1";
        $this->db->query($sql);
        $this->db->bind(':id', $id);
        $this->db->execute();  // <--- INI YANG SELAMA INI KURANG!!!
        return $this->db->fetch();
    }

    /**
     * Ambil satu record berdasarkan kondisi tertentu
     * @param array $conditions
     * @return mixed
     */
    public function getOne($conditions)
    {
        $where = implode(' AND ', array_map(function ($key) {
            return "$key = :$key";
        }, array_keys($conditions)));

        $sql = "SELECT * FROM {$this->table} WHERE $where LIMIT 1";

        $this->db->query($sql);

        foreach ($conditions as $key => $value) {
            $this->db->bind(":$key", $value);
        }

        return $this->db->fetch();
    }

    /**
     * Insert data baru
     * @param array $data Contoh: ['nama' => 'Budi', 'email' => 'budi@mail.com']
     * @return int Last Insert ID
     */
    public function insert($data)
    {
        $columns      = implode(', ', array_keys($data));
        $placeholders = ':' . implode(', :', array_keys($data));

        $sql = "INSERT INTO {$this->table} ($columns) VALUES ($placeholders)";

        $this->db->query($sql);

        foreach ($data as $key => $value) {
            $this->db->bind(":$key", $value);
        }

        $this->db->execute();
        return $this->db->lastInsertId();
    }

    /**
     * Update record
     * @param int    $id
     * @param array  $data
     * @param string $idColumn
     * @return bool
     */
    public function update($id, $data, $idColumn = 'id')
    {
        $set = implode(', ', array_map(function ($key) {
            return "$key = :$key";
        }, array_keys($data)));

        $sql = "UPDATE {$this->table} SET $set WHERE $idColumn = :id";

        $this->db->query($sql);

        foreach ($data as $key => $value) {
            $this->db->bind(":$key", $value);
        }
        $this->db->bind(':id', $id);

        return $this->db->execute();
    }

    /**
     * Hapus record
     * @param int    $id
     * @param string $idColumn
     * @return bool
     */
    public function delete($id, $idColumn = 'id')
    {
        $sql = "DELETE FROM {$this->table} WHERE $idColumn = :id";
        $this->db->query($sql);
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    /**
     * Hitung jumlah record
     * @param array $conditions
     * @return int
     */
    public function count($conditions = [])
    {
        $sql = "SELECT COUNT(*) FROM {$this->table}";

        if (!empty($conditions)) {
            $where = implode(' AND ', array_map(function ($key) {
                return "$key = :$key";
            }, array_keys($conditions)));
            $sql .= " WHERE $where";
        }

        $this->db->query($sql);

        foreach ($conditions as $key => $value) {
            $this->db->bind(":$key", $value);
        }

        return (int) $this->db->fetchColumn();
    }

    /**
     * Cek apakah record ada
     * @param array $conditions
     * @return bool
     */
    public function exists($conditions)
    {
        return $this->count($conditions) > 0;
    }
}