<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid">
        <a class="navbar-brand" href="<?= $base_url ?>dashboard/<?= $_SESSION['role'] ?>.php">
            <img src="<?= $base_url ?>assets/img/logo.png" alt="Logo" height="30" class="d-inline-block align-text-top me-2">
            GDSS Pariwisata
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="<?= $base_url ?>dashboard/<?= $_SESSION['role'] ?>.php">
                        <i class="bi bi-house-door"></i> Dashboard
                    </a>
                </li>
                
            <?php if ($_SESSION['role'] == 'admin'): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $base_url ?>pages/criteria/index.php">
                            <i class="bi bi-list-check"></i> Kriteria
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $base_url ?>pages/alternatives/index.php">
                            <i class="bi bi-pin-map"></i> Alternatif
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $base_url ?>pages/users/index.php">
                            <i class="bi bi-people"></i> Users
                        </a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $base_url ?>pages/weights/form.php">
                            <i class="bi bi-sliders"></i> Bobot Kriteria
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $base_url ?>pages/scores/form.php">
                            <i class="bi bi-star"></i> Penilaian
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $base_url ?>pages/topsis/result.php">
                            <i class="bi bi-graph-up"></i> Hasil TOPSIS
                        </a>
                    </li>
                <?php endif; ?>
                
                <?php if (in_array($_SESSION['role'], ['dm1', 'dm2', 'dm3', 'admin'])): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $base_url ?>pages/borda/result.php">
                            <i class="bi bi-trophy"></i> Konsensus (Borda)
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
            
            <ul class="navbar-nav">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle"></i> <?= $_SESSION['name'] ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item disabled" href="#"><?= getRoleName($_SESSION['role']) ?></a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="<?= $base_url ?>auth/logout.php">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container-fluid mt-4">
    <div class="row">
        <div class="col-12">
            <?php showAlert(); ?>
