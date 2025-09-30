<!-- navbar.php -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="#">
      <i class="bi bi-mortarboard-fill"></i> Web Sekolah
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <?php if (isset($_SESSION['nis'])): ?>
            <a class="btn btn-danger btn-sm ms-3" href="logout.php">
              <i class="bi bi-box-arrow-right"></i> Logout
            </a>
          <?php else: ?>
            <a class="btn btn-danger btn-sm ms-3" href="logout.php">
              <i class="bi bi-box-arrow-right"></i> Logout
            </a>
          <?php endif; ?>
        </li>
      </ul>
    </div>
  </div>
</nav>
