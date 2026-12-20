<?php
class Database
{
    protected $conn;

    public function __construct()
    {
        require __DIR__ . '/../config.php';
        $this->conn = new mysqli(
            $config["host"], $config["username"],
            $config["password"], $config["db_name"]
        );
        if ($this->conn->connect_error) {
            error_log($this->conn->connect_error);
            throw new RuntimeException("Koneksi database gagal.");
        }
        $this->conn->set_charset("utf8mb4");
    }

    public function query($sql)
    {
        return $this->conn->query($sql);
    }

    /* ---------- USERS ---------- */
    public function getAllUsers()
    {
        $result = $this->conn->query("SELECT id, nama, email FROM users");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function insertUser($nama, $email)
    {
        $stmt = $this->conn->prepare("INSERT INTO users (nama, email) VALUES (?, ?)");
        $stmt->bind_param("ss", $nama, $email);
        return $stmt->execute();
    }

    public function deleteUser($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    /* ---------- ARTIKEL ---------- */
    public function getAllArtikel()
    {
        $result = $this->conn->query("SELECT id, judul, isi, created_at FROM artikel ORDER BY id DESC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getArtikel($id)
    {
        $stmt = $this->conn->prepare("SELECT id, judul, isi FROM artikel WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function insertArtikel($judul, $isi)
    {
        $stmt = $this->conn->prepare("INSERT INTO artikel (judul, isi) VALUES (?, ?)");
        $stmt->bind_param("ss", $judul, $isi);
        return $stmt->execute();
    }

    public function updateArtikel($id, $judul, $isi)
    {
        $stmt = $this->conn->prepare("UPDATE artikel SET judul = ?, isi = ? WHERE id = ?");
        $stmt->bind_param("ssi", $judul, $isi, $id);
        return $stmt->execute();
    }

    public function deleteArtikel($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM artikel WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    /* ---------- BARANG ---------- */
    public function getAllBarang()
    {
        $result = $this->conn->query(
            "SELECT id_barang, kategori, nama, gambar, harga_beli, harga_jual, stok
             FROM data_barang ORDER BY id_barang DESC"
        );
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getBarang($id)
    {
        $stmt = $this->conn->prepare(
            "SELECT id_barang, kategori, nama, gambar, harga_beli, harga_jual, stok
             FROM data_barang WHERE id_barang = ?"
        );
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function insertBarang($kategori, $nama, $gambar, $harga_beli, $harga_jual, $stok)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO data_barang (kategori, nama, gambar, harga_beli, harga_jual, stok)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("sssiii", $kategori, $nama, $gambar, $harga_beli, $harga_jual, $stok);
        return $stmt->execute();
    }

    public function updateBarang($id, $kategori, $nama, $gambar, $harga_beli, $harga_jual, $stok)
    {
        $stmt = $this->conn->prepare(
            "UPDATE data_barang
             SET kategori = ?, nama = ?, gambar = ?, harga_beli = ?, harga_jual = ?, stok = ?
             WHERE id_barang = ?"
        );
        $stmt->bind_param("sssiiii", $kategori, $nama, $gambar, $harga_beli, $harga_jual, $stok, $id);
        return $stmt->execute();
    }

    public function deleteBarang($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM data_barang WHERE id_barang = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function close()
    {
        $this->conn->close();
    }
}