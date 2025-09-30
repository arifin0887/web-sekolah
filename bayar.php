<?php
require_once 'config.php'; 

// Cek apakah NIS tersedia di URL
$nis = isset($_GET['nis']) && !empty($_GET['nis']) ? $_GET['nis'] : null;

if (!$nis) {
    die("<div class='alert alert-danger'>Error: NIS tidak tersedia.</div>");
}

// Query untuk mengambil data pembayaran
$sqlBayar = "
    SELECT 
        b.bulan,
        SUM(CASE WHEN b.jenis = 'SPP' THEN b.jumlah ELSE 0 END) AS spp,
        SUM(CASE WHEN b.jenis = 'Tabungan' THEN b.jumlah ELSE 0 END) AS tabungan,
        SUM(CASE WHEN b.jenis = 'Extra' THEN b.jumlah ELSE 0 END) AS extra,
        SUM(b.jumlah) AS total
    FROM tb_bayar b
    WHERE b.nis = :nis AND b.bulan IS NOT NULL
    GROUP BY b.bulan
    ORDER BY b.bulan
";

try {
    $stmtBayar = $pdo->prepare($sqlBayar);
    $stmtBayar->execute(['nis' => $nis]);
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}

// Mengambil hasil query
$pembayaran = [];
while ($rowBayar = $stmtBayar->fetch(PDO::FETCH_ASSOC)) {
    $pembayaran[$rowBayar['bulan']] = $rowBayar;
}
?>

<div class="container mt-5">
    <div class="main-content">
        <div class="card">
            <div class="card-header">
                <h4>Input Pembayaran</h4>
            </div>
            <div class="card-body">
                <form action="" method="POST">
                    <input type="hidden" name="nis" value="<?= htmlspecialchars($nis); ?>">

                    <!-- Pilihan Bulan -->
                    <div class="form-group">
                        <label for="bulan">Bulan</label>
                        <select name="bulan" id="bulan" class="form-control" required>
                            <?php
                            $bulanArray = [
                                'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                                'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
                            ];
                            foreach ($bulanArray as $index => $bulan):
                                $selected = isset($pembayaran[$index + 1]) ? 'disabled' : '';
                            ?>
                                <option value="<?= $index + 1; ?>" <?= $selected; ?>><?= $bulan; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Input untuk SPP -->
                    <div class="form-group">
                        <label for="spp">SPP</label>
                        <input type="number" class="form-control" id="spp" name="SPP" min="0" placeholder="Masukkan jumlah SPP" required>
                    </div>

                    <!-- Input untuk Tabungan -->
                    <div class="form-group">
                        <label for="tabungan">Tabungan</label>
                        <input type="number" class="form-control" id="tabungan" name="Tabungan" min="0" placeholder="Masukkan jumlah Tabungan" required>
                    </div>

                    <!-- Input untuk Extra -->
                    <div class="form-group">
                        <label for="extra">Extra</label>
                        <input type="number" class="form-control" id="extra" name="Extra" min="0" placeholder="Masukkan jumlah Extra" required>
                    </div>

                    <!-- Tombol Submit -->
                    <div class="form-group">
                        <button type="submit" name="bayar" class="btn btn-primary">Submit Pembayaran</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php
// Proses data setelah form di-submit
if (isset($_POST['bayar'])) {
    $nis = $_POST['nis'];
    $bulan = $_POST['bulan'];
    $spp = $_POST['SPP'];
    $tabungan = $_POST['Tabungan'];
    $extra = $_POST['Extra'];
    $iduser = 1; // Contoh: ID pengguna yang menginput data

    if (empty($nis) || empty($bulan) || empty($spp) || empty($tabungan) || empty($extra)) {
        die('Semua kolom harus diisi!');
    }

    try {
        // Query untuk input data
        $sql = "
            INSERT INTO tb_bayar (nis, bulan, jenis, jumlah, id_user)
            VALUES (:nis, :bulan, 'SPP', :spp, :id_user),
                   (:nis, :bulan, 'Tabungan', :tabungan, :id_user),
                   (:nis, :bulan, 'Extra', :extra, :id_user)
        ";

        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':nis', $nis);
        $stmt->bindParam(':bulan', $bulan);
        $stmt->bindParam(':spp', $spp);
        $stmt->bindParam(':tabungan', $tabungan);
        $stmt->bindParam(':extra', $extra);
        $stmt->bindParam(':id_user', $iduser);

        $stmt->execute();

        // SweetAlert2 untuk notifikasi
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
        echo "<script>
                Swal.fire({
                    icon: 'success',
                    title: 'Sukses',
                    text: 'Data Pembayaran berhasil diinputkan!',
                    confirmButtonText: 'OK'
                }).then(() => {
                    window.location.href = 'index.php?page=transaksi';
                });
              </script>";
        exit;
    } catch (PDOException $e) {
        echo "<div class='alert alert-danger'>Error: ". $e->getMessage() . "</div>";
    }
}
?>