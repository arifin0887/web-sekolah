<!-- SweetAlert2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">

<!-- SweetAlert2 JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="main-content">
    <div class="container mt-4">
        <?php
        $nis = isset($_GET['nis']) ? $_GET['nis'] : '';
        $sqlNilai = "
            SELECT 
                s.nis,
                s.nama,
                m.id_mapel,
                m.nama_mapel
            FROM tb_siswa s
            LEFT JOIN tb_mapel m ON 1 = 1
            WHERE s.nis = :nis
        ";
        $stmtNilai = $pdo->prepare($sqlNilai);
        $stmtNilai->execute(['nis' => $nis]);
        
        $mataPelajaran = $stmtNilai->fetchAll(PDO::FETCH_ASSOC);
        ?>

        <!-- Perintah Looping -->
        <?php if ($mataPelajaran): ?>
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title text-center mb-4">Input Nilai Mata Pelajaran</h5>
                    <form action="" method="POST">
                        <input type="hidden" name="nis" value="<?php echo htmlspecialchars($nis); ?>">
                        <div class="container">
                            <?php foreach ($mataPelajaran as $mapel): ?>
                                <div class="row mb-3">
                                    <div class="col-4">
                                        <strong><?php echo htmlspecialchars($mapel['nama_mapel']); ?></strong>
                                    </div>
                                    <div class="col-8">
                                        <input type="number" name="nilai[<?php echo $mapel['id_mapel']; ?>]" class="form-control" placeholder="Input Nilai" min="0" max="100" required>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                            <div class="text-center mt-4">
                                <button type="submit" class="btn btn-primary" name="input">Simpan Nilai</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        <?php else: ?>
            <div class="alert alert-danger mt-4 text-center">
                <i class="fas fa-exclamation-circle"></i> Data siswa dengan NIS <?php echo htmlspecialchars($nis); ?> tidak ditemukan.
            </div>
        <?php endif; ?>

        <!-- Perintah Database -->
        <?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['input'], $_POST['nis'], $_POST['nilai'])) {
            $nis = $_POST['nis'];
            $nilaiData = $_POST['nilai'];
            $idUser = 1;

            try {
                $pdo->beginTransaction();

                foreach ($nilaiData as $idMapel => $nilai) {
                    // Validasi nilai sebagai angka
                    if (!is_numeric($nilai) || $nilai < 0 || $nilai > 100) {
                        throw new Exception("Nilai untuk mata pelajaran ID $idMapel tidak valid.");
                    }

                    $sqlInsert = "
                        INSERT INTO tb_nilai (nis, id_mapel, nilai, id_user)
                        VALUES (:nis, :id_mapel, :nilai, :id_user)
                        ON DUPLICATE KEY UPDATE nilai = :nilai";
                    $stmt = $pdo->prepare($sqlInsert);
                    $stmt->execute([
                        ':nis' => $nis,
                        ':id_mapel' => $idMapel,
                        ':nilai' => $nilai,
                        ':id_user' => $idUser
                    ]);
                }

                $pdo->commit();
                echo "<script>
                    Swal.fire({
                        icon: 'success',
                        title: 'Sukses',
                        text: 'Data Siswa Berhasil Di Inputkan!',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        window.location.href ='index.php?page=transaksi';
                    });
                </script>";
            } catch (Exception $e) {
                $pdo->rollBack();
                echo "<script>
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: 'Terjadi Kesalahan: " . addslashes($e->getMessage()) . "',
                        confirmButtonText: 'OK'
                    });
                </script>";
            }
        }
        ?>

        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>