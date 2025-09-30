<h2>Anda Login Sebagai Walikelas</h2>

<br>
<br>

<?php
$query_kelas = "SELECT id_kelas, nama_kelas FROM tb_kelas";
$stmt_kelas = $pdo->prepare($query_kelas);
$stmt_kelas->execute();
$kelas_list = $stmt_kelas->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="h2">DATA SISWA</div>
<div class="main-content">
<table class="table table-hover">
    <thead>
        <tr>
            <th>No</th>
            <th>NIS</th>
            <th>Nama Siswa</th>
            <th>Kelas</th>
        </tr>
    </thead>
    <tbody>
    <?php
try {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $sqlSiswa = "
    SELECT s.nis, s.nama, s.foto, k.nama_kelas, k.id_kelas
    FROM tb_siswa s
    LEFT JOIN tb_kelas k ON s.id_kelas = k.id_kelas
    WHERE k.id_kelas = 21
    ";

    $stmt = $pdo->prepare($sqlSiswa);
    $stmt->execute();

    $no = 1;
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (!empty($result)) {
        foreach ($result as $row) {
            echo "<tr>";
            echo "<td>" . $no++ . "</td>";
            echo "<td>" . htmlspecialchars($row['nis']) . "</td>";
            echo "<td>" . htmlspecialchars($row['nama']) . "</td>";
            echo "<td>" . htmlspecialchars($row['nama_kelas']) . "</td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='4'>Tidak ada data yang ditemukan.</td></tr>";
    }
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>

        
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo htmlspecialchars($row['nis'] ?? ''); ?></td>
            <td><?php echo htmlspecialchars($row['nama'] ?? ''); ?></td>
            <td><?php echo htmlspecialchars($row['nama_kelas'] ?? ''); ?></td>
        </tr>

        <!-- Modal Nilai -->
        <div class="modal fade" id="modalNilai<?php echo $nis; ?>" tabindex="-1" aria-labelledby="modalNilaiLabel<?php echo $nis; ?>" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalNilaiLabel<?php echo $nis; ?>">Detail Nilai - <?php echo htmlspecialchars($row['nama']); ?></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <?php
                        $sqlNilai = "
                        SELECT m.nama_mapel, COALESCE(n.nilai, '-') AS nilai
                        FROM tb_mapel m
                        LEFT JOIN tb_nilai n ON m.id_mapel = n.id_mapel AND n.nis = :nis
                        ORDER BY m.id_mapel
                        ";
                        $stmtNilai = $pdo->prepare($sqlNilai);
                        $stmtNilai->execute(['nis' => $nis]);
                        $nilaiList = $stmtNilai->fetchAll(PDO::FETCH_ASSOC);
                        ?>

                        <div class="container">
                            <?php if ($nilaiList): ?>
                                <div class="row mb-2">
                                    <div class="col-6"><strong>Mata Pelajaran</strong></div>
                                    <div class="col-6"><strong>Nilai</strong></div>
                                </div>
                                <?php foreach ($nilaiList as $nilai): ?>
                                    <div class="row mb-2">
                                        <div class="col-6"><?php echo ($nilai['nama_mapel']); ?></div>
                                        <div class="col-6">: <?php echo htmlspecialchars($nilai['nilai']); ?></div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <p class="text-danger text-center">Tidak ada data nilai tersedia untuk NIS <?php echo htmlspecialchars($nis); ?>.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
<tr>
    <td>        <!-- Modal Pembayaran -->
        <div class="modal fade" id="modalPembayaran<?php echo $nis; ?>" tabindex="-1" aria-labelledby="modalPembayaranLabel<?php echo $nis; ?>" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalPembayaranLabel<?php echo $nis; ?>">Detail Pembayaran - <?php echo htmlspecialchars($row['nama']); ?></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <?php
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
                        $stmtBayar = $pdo->prepare($sqlBayar);
                        $stmtBayar->execute(['nis' => $nis]);

                        $pembayaran = [];
                        while ($rowBayar = $stmtBayar->fetch(PDO::FETCH_ASSOC)) {
                            $pembayaran[$rowBayar['bulan']] = $rowBayar;
                        }
                        ?>
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-hover">
                                <thead class="thead-dark">
                                    <tr>
                                        <th>Bulan</th>
                                        <th>SPP</th>
                                        <th>Tabungan</th>
                                        <th>Extra</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $bulanArray = [
                                        'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                                        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
                                    ];

                                    foreach ($bulanArray as $index => $bulan) {
                                        $data = isset($pembayaran[$index + 1]) ? $pembayaran[$index + 1] : null;
                                    ?>
                                        <tr>
                                            <td><?php echo $bulan; ?></td>
                                            <td><?php echo $data ? "Rp " . number_format($data['spp'], 0, ',', '.') : '-'; ?></td>
                                            <td><?php echo $data ? "Rp " . number_format($data['tabungan'], 0, ',', '.') : '-'; ?></td>
                                            <td><?php echo $data ? "Rp " . number_format($data['extra'], 0, ',', '.') : '-'; ?></td>
                                            <td><?php echo $data ? "Rp " . number_format($data['total'], 0, ',', '.') : '-'; ?></td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </td>
        </tr>
    </tbody>
</table>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">