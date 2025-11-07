<?php
// File: admin/_partials/navbar.php
// Pastikan session sudah dimulai di halaman yang memanggil partial ini
$admin_nama_display = htmlspecialchars($_SESSION['admin_nama_lengkap'] ?? ($_SESSION['admin_username'] ?? 'Admin'));
?>
<nav class="navbar navbar-expand-md navbar-admin fixed-top">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php">Dashboard</a>
        <button class="navbar-toggler d-md-none" type="button" id="sidebarToggleBtn" aria-label="Toggle navigation">
            <i class="bi bi-list" style="color:white; font-size: 1.5rem;"></i>
        </button>
        <div class="collapse navbar-collapse" id="adminNavbar"> <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="adminDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-person-circle"></i> <?php echo $admin_nama_display; ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="adminDropdown">
                    <li><a class="dropdown-item" href="profil_saya.php"><i class="bi bi-person-badge me-2"></i>Profil Saya</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>