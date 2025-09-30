<?php
require_once 'config.php'; 

// Ambil daftar mapel
$query_kelas = "SELECT id_mapel, nama_mapel FROM tb_mapel";
$stmt_kelas = $pdo->prepare($query_kelas);
$stmt_kelas->execute();
$kelas_list = $stmt_kelas->fetchAll(PDO::FETCH_ASSOC);

// Proses tambah data mapel
if (isset($_POST['add'])) {
    $id_mapel = $_POST['id_mapel'];
    $nama_mapel = $_POST['nama_mapel'];

    // Periksa apakah ID mapel sudah ada
    $checkQuery = "SELECT COUNT(*) FROM tb_mapel WHERE id_mapel = :id_mapel";
    $stmt = $pdo->prepare($checkQuery);
    $stmt->bindParam(':id_mapel', $id_mapel, PDO::PARAM_STR);
    $stmt->execute();
    $count = $stmt->fetchColumn();

    if ($count > 0) {
        echo "<script>
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: 'Kode Mapel sudah ada. Harap gunakan kode yang berbeda.',
                    confirmButtonText: 'OK'
                });
              </script>";
    } else {
        try {
            $query = "INSERT INTO tb_mapel (id_mapel, nama_mapel) VALUES (:id_mapel, :nama_mapel)";
            $stmt = $pdo->prepare($query);
            $stmt->bindParam(':id_mapel', $id_mapel);
            $stmt->bindParam(':nama_mapel', $nama_mapel);

            if ($stmt->execute()) {
                echo "<script>
                        Swal.fire({
                            icon: 'success',
                            title: 'Sukses',
                            text: 'Data mata pelajaran berhasil diinputkan',
                            confirmButtonText: 'OK'
                        }).then(() => {
                            window.location.href = admin;
                        });
                      </script>";
            } else {
                echo "<script>
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal',
                            text: 'Terjadi kesalahan saat memasukkan data',
                            confirmButtonText: 'OK'
                        });
                      </script>";
            }
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
        }
    }
}

// Proses update data mapel
if (isset($_POST['edit'])) {
    $id_mapel = $_POST['id_mapel'];
    $nama_mapel = $_POST['nama_mapel'];

    try {
        $query = "UPDATE tb_mapel SET nama_mapel = :nama_mapel WHERE id_mapel = :id_mapel";
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':id_mapel', $id_mapel);
        $stmt->bindParam(':nama_mapel', $nama_mapel);

        if ($stmt->execute()) {
            echo "<script>
                    Swal.fire({
                        icon: 'success',
                        title: 'Sukses',
                        text: 'Data mata pelajaran berhasil diperbarui',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        window.location.href = window.location.href;
                    });
                  </script>";
        } else {
            echo "<script>
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: 'Terjadi kesalahan saat memperbarui data',
                        confirmButtonText: 'OK'
                    });
                  </script>";
        }
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>

<!-- Main Content -->
<div class="h2">DATA MATA PELAJARAN</div>
<div class="main-content">
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
        <i class="bi bi-journal-plus"></i> Tambah Data
    </button>

    <table class="table">
        <thead>
            <tr>
                <th scope="col">NO</th>
                <th scope="col">ID MAPEL</th>
                <th scope="col">NAMA MAPEL</th>
                <th scope="col">AKSI</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sqlMapel = "SELECT id_mapel, nama_mapel FROM tb_mapel";
            $stmt = $pdo->query($sqlMapel);
            $no = 1;
            foreach ($stmt as $row) :
            ?>
            <tr>
                <td><?php echo $no++ ?></td>
                <td><?php echo htmlspecialchars($row['id_mapel']); ?></td>
                <td><?php echo htmlspecialchars($row['nama_mapel']); ?></td>
                <td>
                    <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editMapelModal" onclick="openEditModal('<?php echo addslashes($row['id_mapel']); ?>', '<?php echo addslashes($row['nama_mapel']); ?>')">
                        <i class="bi bi-pencil-square" style="color:white"></i>
                    </button>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Add Mapel -->
<div class="modal fade" id="addModalMapel" tabindex="-1" aria-labelledby="addModalLabel" aria-hidden="true">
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
            <input type="text" class="form-control" id="editNamaMapel" name="nama_mapel" required>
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

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
