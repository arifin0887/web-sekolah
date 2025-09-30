<?php
require_once 'config.php'; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nis = $_POST['nis'];
    $nama = $_POST['nama'];
    $id_kelas = $_POST['kelas'];

    try {
        $query = "UPDATE tb_siswa SET nama = :nama, id_kelas = :id_kelas WHERE nis = :nis";
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':nis', $nis);
        $stmt->bindParam(':nama', $nama);
        $stmt->bindParam(':id_kelas', $id_kelas);

        if ($stmt->execute()) {
            echo json_encode([
                "success" => true,
                "message" => "Data siswa berhasil diperbarui."
            ]);
        } else {
            echo json_encode([
                "success" => false,
                "message" => "Gagal memperbarui data siswa."
            ]);
        }
    } catch (PDOException $e) {
        echo json_encode([
            "success" => false,
            "message" => "Error: " . $e->getMessage()
        ]);
    }
} else {
    if (isset($_GET['nis'])) {
        $nis = $_GET['nis'];

        $query = "
            SELECT s.nis, s.nama, s.id_kelas, k.nama_kelas
            FROM tb_siswa s
            LEFT JOIN tb_kelas k ON s.id_kelas = k.id_kelas
            WHERE s.nis = :nis
        ";
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':nis', $nis);
        $stmt->execute();
        $siswa = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($siswa) {
            echo json_encode([
                "success" => true,
                "data" => $siswa
            ]);
        } else {
            echo json_encode([
                "success" => false,
                "message" => "Data siswa tidak ditemukan."
            ]);
        }
    } else {
        echo json_encode([
            "success" => false,
            "message" => "Parameter NIS tidak disertakan."
        ]);
    }
}
?>
