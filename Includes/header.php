<nav class="navbar navbar-dark bg-primary fixed-top">
    <div class="container-fluid">
        <a class="navbar-brand" href="dashboard.php">
            <i class="bi bi-shield-check"></i> E-cuti FST Admin
        </a>
        <div class="d-flex align-items-center">
            <span class="text-white me-3">
                <i class="bi bi-person-circle"></i> <?php 
                $user = getCurrentUser();
                echo htmlspecialchars($user['nama_pegawai'] ?? 'Admin'); 
                $role = $user['role'] ?? '';
                if ($role === 'wkdu') {
                    echo ' <small>(WKDU)</small>';
                } elseif ($role === 'admin') {
                    echo ' <small>(Admin)</small>';
                } elseif ($role === 'verifikator') {
                    echo ' <small>(Verifikator)</small>';
                }
                ?>
            </span>
            <a href="logout.php" class="btn btn-outline-light btn-sm">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
        </div>
    </div>
</nav>
