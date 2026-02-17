<nav class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse">
    <div class="position-sticky pt-3">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) === 'dashboard.php' ? 'active' : ''; ?>" href="dashboard.php">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
            </li>
            <?php 
            $currentUser = getCurrentUser();
            $userRole = $currentUser['role'] ?? '';
            // Hanya tampilkan menu Manajemen Pegawai untuk admin dan verifikator, bukan untuk WKDU
            if ($userRole !== 'wkdu'): ?>
            <li class="nav-item">
                <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) === 'pegawai.php' ? 'active' : ''; ?>" href="pegawai.php">
                    <i class="bi bi-people"></i> Manajemen Pegawai
                </a>
            </li>
            <?php endif; ?>
            <?php if ($userRole === 'admin'): ?>
            <li class="nav-item">
                <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) === 'jurusan.php' ? 'active' : ''; ?>" href="jurusan.php">
                    <i class="bi bi-diagram-3"></i> Manajemen Jurusan
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) === 'prodi.php' ? 'active' : ''; ?>" href="prodi.php">
                    <i class="bi bi-diagram-2"></i> Manajemen Prodi
                </a>
            </li>
            <?php endif; ?>
            <li class="nav-item">
                <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) === 'izin_cuti.php' ? 'active' : ''; ?>" href="izin_cuti.php">
                    <i class="bi bi-calendar-check"></i> Izin Cuti
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) === 'izin_ketidakhadiran.php' ? 'active' : ''; ?>" href="izin_ketidakhadiran.php">
                    <i class="bi bi-calendar-x"></i> Izin Ketidakhadiran
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) === 'profile.php' ? 'active' : ''; ?>" href="profile.php">
                    <i class="bi bi-person-circle"></i> Profile
                </a>
            </li>
        </ul>
    </div>
</nav>
