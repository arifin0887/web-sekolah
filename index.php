<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
    /* 1. Global & Typography */
    body {
        font-family: 'Poppins', sans-serif; /* Font modern yang bersih */
        background-color: #f8f9fa; /* Latar belakang sangat lembut */
        min-height: 100vh;
        display: flex;
        flex-direction: column;
    }

    /* 2. Main Content Layout */
    .main-content {
        flex-grow: 1; 
        padding-top: 20px;
        padding-bottom: 50px;
    }

    /* 3. Header/Judul Halaman */
    .page-header {
        color: #0d47a1; /* Biru tua yang elegan */
        font-weight: 600;
        margin-bottom: 30px;
        padding-bottom: 15px;
        border-bottom: 1px solid #e0e0e0; /* Garis pemisah tipis */
        font-size: 2.2rem;
    }
    
    /* 4. Content Card (Container untuk konten yang di-include) */
    .content-card {
        background-color: #ffffff;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08); /* Shadow yang lebih dalam dan profesional */
        transition: all 0.3s ease;
    }

    .content-card:hover {
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12); /* Efek hover halus */
    }

    /* 5. Utility Styles */
    .text-danger-custom {
        color: #dc3545;
        font-weight: 600;
        padding: 20px;
        background-color: #f8d7da;
        border: 1px solid #f5c6cb;
        border-radius: 8px;
    }
</style>

<?php
session_start();
require_once 'config.php'; 

// Termasuk navbar (Asumsi navbar menggunakan gaya Bootstrap 5 yang modern)
include 'navbar.php'; 

if (!isset($_SESSION['level']) && !isset($_SESSION['nis'])) {
    header('Location: login.php');
    exit;
}
?>

<div class="container main-content">
    <h1 class="page-header">Selamat Datang di Web Sekolah </h1>

    <div class="content-card">
        <?php
        // Tampilkan konten sesuai halaman yang diminta
        if (isset($_GET['page'])) {
            $page = $_GET['page'];

            // Sanitasi input untuk keamanan
            $allowed_pages = ['siswa', 'transaksi', 'dsiswa', 'mapel', 'nilai', 'bayar'];
            if (!in_array($page, $allowed_pages)) {
                $page = 'notfound';
            }

            switch ($page) {
                case 'siswa':
                    include 'siswa.php';
                    break;

                case 'transaksi':
                    include 'petugas.php'; // Pertahankan penamaan file asli Anda
                    break;

                case 'dsiswa':
                    include 'dsiswa.php';
                    break;
                
                case 'mapel':
                    include 'mapel.php';
                    break;

                case 'nilai':
                    // Logika khusus untuk 'nilai'
                    if (isset($_SESSION['level']) && $_SESSION['level'] === 'petugas') {
                        if (isset($_GET['nis']) && !empty($_GET['nis'])) {
                            // Gunakan htmlspecialchars untuk keamanan output
                            $nis = htmlspecialchars($_GET['nis']); 
                            include 'nilai.php';
                        } else {
                            echo "<center><div class='text-danger-custom'>Parameter NIS tidak valid atau tidak diberikan!</div></center>";
                        }
                    } else {
                        echo "<center><div class='text-danger-custom'>Akses ditolak! Halaman ini hanya untuk petugas.</div></center>";
                    }
                    break;

                case 'bayar':
                    include 'bayar.php';
                    break;

                case 'notfound':
                default:
                    echo "<center><div class='text-danger-custom'>Oops! Maaf, halaman tidak ditemukan.</div></center>";
                    break;
            }
        } else {
            // Tampilkan konten dashboard/home berdasarkan level pengguna
            if (isset($_SESSION['level'])) {
                switch ($_SESSION['level']) {
                    case 'admin':
                        include 'admin.php';
                        break;

                    case 'petugas':
                        include 'petugas.php';
                        break;

                    case 'wakasek':
                        include 'wakasek.php';
                        break;

                    case 'walikelas':
                        include 'walas.php';
                        break;
                    
                    default:
                        // Jika level ada tapi tidak dikenali
                        include 'home.php';
                        break;
                }
            } elseif (isset($_SESSION['nis'])) {
                include 'siswa.php'; // Jika pengguna adalah siswa
            } else {
                include 'home.php'; // Tampilan default jika belum ada konten khusus
            }
        }
        ?>
    </div>
</div>

<?php include 'footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>