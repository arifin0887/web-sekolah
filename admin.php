<h2>Anda Login Sebagai Admin</h2>

<?php
//Ambil Data Siswa
$query_kelas = "SELECT id_kelas, nama_kelas FROM tb_kelas";
$stmt_kelas = $pdo->prepare($query_kelas);
$stmt_kelas->execute();
$kelas_list = $stmt_kelas->fetchAll(PDO::FETCH_ASSOC);

// Ambil daftar mapel
$query_kelas = "SELECT id_mapel, nama_mapel FROM tb_mapel";
$stmt_kelas = $pdo->prepare($query_kelas);
$stmt_kelas->execute();
$kelas_list = $stmt_kelas->fetchAll(PDO::FETCH_ASSOC);

// Tambah data siswa
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $nis = htmlspecialchars(trim($_POST['nis']));
    $nama = htmlspecialchars(trim($_POST['nama']));
    $id_kelas = htmlspecialchars(trim($_POST['id_kelas']));
    $jk = htmlspecialchars(trim($_POST['jk']));
    $user = htmlspecialchars(trim($_POST['user']));
    $pass = password_hash(trim($_POST['pass']), PASSWORD_DEFAULT);
    $foto = $_FILES['foto'];

    // Cek apakah NIS sudah ada
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM tb_siswa WHERE nis = ?");
    $stmt->execute([$nis]);
    if ($stmt->fetchColumn() > 0) {
        echo "<script>Swal.fire('Error', 'NIS sudah digunakan.', 'error');</script>";
        exit;
    }

    // Upload foto
    $foto_name = null;
    if ($foto['error'] === 0) {
        $allowed_ext = ['jpg', 'jpeg', 'png'];
        $file_ext = strtolower(pathinfo($foto['name'], PATHINFO_EXTENSION));
        
        if (!in_array($file_ext, $allowed_ext)) {
            echo "<script>Swal.fire('Error', 'Format file tidak valid.', 'error');</script>";
            exit;
        }

        $foto_name = time() . '-' . basename($foto['name']);
        $target_file = 'uploads/' . $foto_name;
        if (!move_uploaded_file($foto['tmp_name'], $target_file)) {
            echo "<script>Swal.fire('Error', 'Gagal mengunggah foto.', 'error');</script>";
            exit;
        }
    }

    // Masukkan data ke database
    try {
        $query = "INSERT INTO tb_siswa (nis, nama, id_kelas, jk, user, pass, foto) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($query);
        $stmt->execute([$nis, $nama, $id_kelas, $jk, $user, $pass, $foto_name]);
        
        echo "<script>Swal.fire('Sukses', 'Data siswa berhasil ditambahkan.', 'success').then(() => {window.location.reload();});</script>";
    } catch (PDOException $e) {
        echo "<script>Swal.fire('Error', 'Gagal menambahkan data.', 'error');</script>";
    }
}

// Ambil data siswa
$sqlSiswa = "SELECT s.nis, s.nama, k.nama_kelas FROM tb_siswa s LEFT JOIN tb_kelas k ON s.id_kelas = k.id_kelas";
$stmt = $pdo->query($sqlSiswa);
$siswa_list = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<br>
<br>
<div class="h2">DATA SISWA</div>
<div class="main-content">
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
        <i class="bi bi-person-plus-fill"></i> Tambah Data
    </button>
<table class="table table-hover">
    <thead>
        <tr>
            <th>No</th>
            <th>NIS</th>
            <th>Nama Siswa</th>
            <th>Kelas</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
	<?php
       $sqlSiswa = "
       SELECT s.nis, s.nama, s.foto, k.nama_kelas, k.id_kelas
       FROM tb_siswa s
       LEFT JOIN tb_kelas k ON s.id_kelas = k.id_kelas
       LIMIT 30
       ";
   
       $stmt = $pdo->query($sqlSiswa);
       $no = 1;

        foreach ($stmt as $row):
            $nis = $row['nis']; // Simpan NIS untuk digunakan di modal
        ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo htmlspecialchars($row['nis']); ?></td>
            <td><?php echo htmlspecialchars($row['nama']); ?></td>
            <td><?php echo htmlspecialchars($row['nama_kelas']); ?></td>
            <td>
                <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#mapelModal"<?php echo $nis; ?>">
                    <i class="bi bi-journal-plus"></i>
                </button>
                <button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#modalPembayaran<?php echo $nis; ?>">
                    <i class="bi bi-wallet"></i>
                </button>
                <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editModal" onclick="openEditModal('<?php echo addslashes($row['nis']); ?>', '<?php echo addslashes($row['nama']); ?>', '<?php echo addslashes($row['nama_kelas']); ?>')">
                    <i class="bi bi-pencil-square" style="color:white"></i>
                </button>
                <button type="button" class="btn btn-danger btn-sm" onclick="confirmDeleteFromModal()"><i class="bi bi-trash3"></i></button>
            </td>
        </tr>

<!-- Add Modal -->
<div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="addModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="addModalLabel">Tambah Data Siswa</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="addForm" method="POST" enctype="multipart/form-data">
        <div class="modal-body">
          <div class="mb-3">
            <label for="addNis" class="form-label">NIS</label>
            <input type="text" class="form-control" id="addNis" name="nis" required>
          </div>
          <div class="mb-3">
            <label for="addNama" class="form-label">Nama Siswa</label>
            <input type="text" class="form-control" id="addNama" name="nama" required>
          </div>
          <div class="mb-3">
                <label for="id_kelas" class="form-label">Kelas</label>
                <select class="form-select" id="id_kelas" name="id_kelas" required>
                    <?php
                        $sqlKelas = "SELECT * FROM tb_kelas";
                        $kelasStmt = $pdo->query($sqlKelas);
                        while ($kelas = $kelasStmt->fetch()) :
                            $selected = ($kelas['id_kelas'] == $row['id_kelas']) ? 'selected' : '';  // Tentukan apakah terpilih
                    ?>
                        <option value="<?php echo $kelas['id_kelas']; ?>" <?php echo $selected; ?>>
                            <?php echo htmlspecialchars($kelas['nama_kelas']); ?>
                        </option>
                        <?php endwhile; ?>
                </select>
            </div>
          <div class="mb-3">
              <label for="addJeniskelamin" class="form-label">Jenis Kelamin</label>
              <select class="form-select" id="addJeniskelamin" name="jk" required>
                <option value="">Pilih Jenis Kelamin</option>
                <option value="Laki-laki">Laki-laki</option>
                <option value="Perempuan">Perempuan</option>
              </select>
          </div>
          <div class="mb-3">
            <label for="addUser" class="form-label">Username</label>
            <input type="text" class="form-control" id="addUser" name="user" required>
          </div>
          <div class="mb-3">
            <label for="addPass" class="form-label">Password</label>
            <input type="password" class="form-control" id="addPass" name="pass" required>
          </div>
          <div class="mb-3">
            <label for="addFoto" class="form-label">Foto</label>
            <input type="file" class="form-control" id="addFoto" name="foto" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" name="add" class="btn btn-primary">Tambah Data</button>
        </div>
      </form>
    </div>
  </div>
</div>
<!-- Add Modal End -->

<!-- Modal Mapel -->
    <td>
        <div class="modal fade" id="mapelModal" tabindex="-1" aria-labelledby="mapelModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="mapelModalLabel">Data Mata Pelajaran</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th scope="col">NO</th>
                    <th scope="col">ID MAPEL</th>
                    <th scope="col">NAMA MAPEL</th>
                    <th scope="col">AKSI</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($kelas_list as $row): ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo htmlspecialchars($row['id_mapel'] ?? ''); ?></td>
                    <td><?php echo htmlspecialchars($row['nama_mapel'] ?? ''); ?></td>
                    <td>
                        <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editMapelModal" onclick="openEditModal('<?php echo addslashes($row['id_mapel'] ?? ''); ?>', '<?php echo addslashes($row['nama_mapel'] ?? ''); ?>')">
                            <i class="bi bi-pencil-square" style="color:white"></i>
                        </button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addMapelModal">
            Tambah Mapel
        </button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>

<!-- Edit Mapel -->
<div class="modal fade" id="editMapelModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="editForm" method="POST">
        <div class="modal-header">
          <h5 class="modal-title" id="editModalLabel">Edit Mata Pelajaran</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" id="editIdMapel" name="id_mapel">
          <div class="mb-3">
            <label for="editNamaMapel" class="form-label">Nama Mapel</label>
            <input type="text" class="form-control" id="editNamaMapel" name="nama_mapel" value="<?php echo htmlspecialchars($row['nama_mapel'] ?? ''); ?>" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" name="edit" class="btn btn-primary">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
function openEditModal(id_mapel, nama_mapel) {
    document.getElementById('editIdMapel').value = id_mapel;
    document.getElementById('editNamaMapel').value = nama_mapel;

    new bootstrap.Modal(document.getElementById('editModal')).show();
}
</script>
<!-- Edit Mapel End -->

<!-- Add Mapel -->
<div class="modal fade" id="addMapelModal" tabindex="-1" aria-labelledby="addModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="addForm" method="POST">
        <div class="modal-header">
          <h5 class="modal-title" id="addModalLabel">Tambah Mata Pelajaran</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label for="addKodeMapel" class="form-label">Id Mapel</label>
            <input type="text" class="form-control" id="addKodeMapel" name="id_mapel" required>
          </div>
          <div class="mb-3">
            <label for="addNamaMapel" class="form-label">Nama Mapel</label>
            <input type="text" class="form-control" id="addNamaMapel" name="nama_mapel" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" name="add" class="btn btn-primary">Tambah Data</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editModalLabel">Edit Data Siswa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editForm" method="POST" action="update.php" enctype="multipart/form-data">
                <div class="modal-body">
                    <input type="hidden" id="editNis" name="nis">
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama</label>
                        <input type="text" class="form-control" id="nama" name="nama" value="<?php echo htmlspecialchars($row['nama'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                    </div>
                    <div class="mb-3">
                        <label for="id_kelas" class="form-label">Kelas</label>
                            <select class="form-select" id="editKelas<?php echo $row['nis']; ?>" name="id_kelas" required>
                                <?php
                                $sqlKelas = "SELECT * FROM tb_kelas";
                                $kelasStmt = $pdo->query($sqlKelas);
                                while ($kelas = $kelasStmt->fetch()) :
                                    $selected = ($kelas['id_kelas'] == $row['id_kelas']) ? 'selected' : '';  // Tentukan apakah terpilih
                                ?>
                                <option value="<?php echo $kelas['id_kelas']; ?>" <?php echo $selected; ?>>
                                    <?php echo htmlspecialchars($kelas['nama_kelas']); ?>
                                </option>
                                <?php endwhile; ?>
                            </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- Edit Modal End -->
        
      <!-- Modal Pembayaran -->
        <div class="modal fade" id="modalPembayaran<?php echo $nis; ?>" tabindex="-1" aria-labelledby="modalPembayaranLabel<?php echo $nis; ?>" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalPembayaranLabel<?php echo $nis; ?>">Detail Pembayaran</h5>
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
                    <div class="modal-footer">
                        <!-- <a href="index.php?page=bayar&nis=<?php echo $nis; ?>" class="btn btn-primary">Input Pembayaran</a> -->
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
        </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
</div>

<script>
function openEditModal(nis) {
    fetch(`update.php?nis=${encodeURIComponent(nis)}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById("editNis").value = data.data.nis;
                document.getElementById("editNama").value = data.data.nama;
                document.getElementById("editKelas").value = data.data.id_kelas;
                
                new bootstrap.Modal(document.getElementById("editModal")).show();
            } else {
                Swal.fire({ icon: 'error', title: 'Gagal', text: data.message });
            }
        })
        .catch(error => console.error('Error:', error));
}

document.getElementById("editForm").addEventListener("submit", function (e) {
    e.preventDefault(); 
    const formData = new FormData(this); 
    fetch("update.php", { method: "POST", body: formData })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            Swal.fire({ icon: 'success', title: 'Sukses', text: data.message }).then(() => {
                window.location.reload();
            });
        } else {
            Swal.fire({ icon: 'error', title: 'Gagal', text: data.message });
        }
    })
    .catch(error => console.error('Error:', error));
});

function confirmDeleteFromModal() {
    Swal.fire({
        icon: 'warning',
        title: 'Apakah Anda yakin?',
        text: "Tindakan ini tidak dapat dibatalkan!",
        showCancelButton: true,
        confirmButtonText: 'Ya, hapus!',
        cancelButtonText: 'Batal',
    }).then((result) => {
        if (result.isConfirmed) {
            fetch(`delete.php?nis=${encodeURIComponent(currentNis)}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Dihapus!',
                        text: 'Data siswa telah dihapus.',
                    }).then(() => { window.location.reload(); });
                } else {
                    Swal.fire({ icon: 'error', title: 'Gagal', text: data.message });
                }
            })
            .catch(error => console.error('Error:', error));
        }
    });
}
</script>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">