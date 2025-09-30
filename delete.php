<?php
require_once 'config.php'; 

if (isset($_GET['nis'])) {
    $nis = $_GET['nis'];

    try {
        $query = "DELETE FROM tb_siswa WHERE nis = :nis";
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':nis', $nis, PDO::PARAM_STR);
        $stmt->execute();

        if ($stmt->rowCount()) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to delete student record.']);
        }
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'NIS not specified.']);
}
?>