<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="author" content="Muhamad Nauval Azhar">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Web Sekolah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        /* CSS Kustom Agar Sesuai dengan Style Index */
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f0f4f9; /* Latar belakang lembut, mirip index */
        }

        /* Container & Alignment */
        .h-100 {
            min-height: 100vh;
        }
        
        /* Logo & Header */
        .text-center.my-5 img {
            /* Ganti gambar logo Anda di sini */
            width: 80px;
            filter: drop-shadow(0 4px 6px rgba(0, 0, 0, 0.1));
        }

        /* Card Styling */
        .card.shadow-lg {
            border: none;
            border-radius: 15px; /* Radius lebih besar untuk kesan modern */
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1); /* Shadow lebih menonjol */
        }

        .card-body h1.fs-4 {
            color: #0d47a1; /* Warna biru tua yang elegan */
            font-weight: 600;
            border-bottom: 2px solid #e0e0e0;
            padding-bottom: 10px;
            margin-bottom: 25px !important;
        }

        /* Input Styling */
        .form-control {
            border-radius: 8px;
            padding: 12px 15px;
            border-color: #e0e0e0;
            transition: all 0.3s;
        }
        
        .form-control:focus {
            border-color: #0d47a1;
            box-shadow: 0 0 0 0.25rem rgba(13, 71, 161, 0.25); /* Fokus dengan warna biru primer */
        }
        
        /* Button Styling */
        .btn-primary {
            background-color: #0d47a1;
            border-color: #0d47a1;
            padding: 10px 30px;
            border-radius: 8px;
            font-weight: 600;
            transition: background-color 0.3s;
        }
        
        .btn-primary:hover {
            background-color: #0b3c8f;
            border-color: #0b3c8f;
        }

        /* Footer Card */
        .card-footer {
            background-color: #f8f9fa; /* Latar belakang footer kartu */
            border-top: 1px solid #e9ecef;
            border-bottom-left-radius: 15px;
            border-bottom-right-radius: 15px;
            padding: 15px 0;
        }

        .card-footer a.text-dark {
            color: #0d47a1 !important; /* Link pendaftaran menggunakan warna biru primer */
            text-decoration: none;
            font-weight: 500;
        }
    </style>
</head>
<body>
    <section class="h-100">
        <div class="container h-100">
            <div class="row justify-content-sm-center h-100">
                <div class="col-xxl-4 col-xl-5 col-lg-5 col-md-7 col-sm-9">
                    <div class="text-center my-5">
                        <!-- <img src="c:\Users\user\Downloads\Logo SMK.png" alt="logo" width="100"> 
                        <h4 class="mt-3 text-muted">Web Sekolah Login</h4> -->
                    </div>
                    <div class="card shadow-lg">
                        <div class="card-body p-5">
                            <h1 class="fs-4 card-title fw-bold">Masuk Website Sekolah</h1>
                            <form method="POST" action="login_proses.php" class="needs-validation" novalidate="" autocomplete="off">
                                <div class="mb-3">
                                    <label class="mb-2 text-muted" for="username">Username</label>
                                    <input id="username" type="text" class="form-control" name="username" required autofocus>
                                    <div class="invalid-feedback">
                                        Username wajib diisi
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <div class="mb-2 w-100">
                                        <label class="text-muted" for="password">Password</label>
                                        <a href="forgot.html" class="float-end text-muted small">
                                            Lupa Password?
                                        </a>
                                    </div>
                                    <input id="password" type="password" class="form-control" name="password" required>
                                    <div class="invalid-feedback">
                                        Password wajib diisi
                                    </div>
                                </div>

                                <div class="d-flex align-items-center">
                                    <div class="form-check">
                                        <input type="checkbox" name="remember" id="remember" class="form-check-input">
                                        <label for="remember" class="form-check-label text-muted">Ingat Saya</label>
                                    </div>
                                    <button type="submit" class="btn btn-primary ms-auto">
                                        Login
                                    </button>
                                </div>
                            </form>
                        </div>
                        <div class="card-footer py-3 border-0">
                            <div class="text-center">
                                Belum punya akun? <a href="register.html" class="text-dark">Buat Akun</a>
                            </div>
                        </div>
                    </div>
                    <div class="text-center mt-5 text-muted">
                        Copyright &copy; 2024 &mdash; Web Sekolah by FinDev Studio
                    </div>
                </div>
            </div>
        </div>
    </section>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/login.js"></script> </body>
</html>