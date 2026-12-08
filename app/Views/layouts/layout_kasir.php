<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Kasir POS - Dipikir Karo Ngopi') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; }
        .navbar-kasir { background-color: #2c1e16; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark navbar-kasir px-3 shadow-sm">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold text-warning" href="<?= url_to('kasir.transaksi') ?>">
            <i class="bi bi-cup-hot-fill me-2"></i>POS Dipikir Karo Ngopi
        </a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?= url_is('kasir/transaksi*') ? 'active fw-semibold' : '' ?>" href="<?= url_to('kasir.transaksi') ?>">
                        <i class="bi bi-cart-check me-1"></i> Transaksi Kasir
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= url_is('kasir/riwayat*') ? 'active fw-semibold' : '' ?>" href="<?= url_to('kasir.riwayat') ?>">
                        <i class="bi bi-clock-history me-1"></i> Riwayat Transaksi
                    </a>
                </li>
                <?php if (session()->get('role') === 'admin') : ?>
                <li class="nav-item">
                    <a class="nav-link text-info" href="<?= url_to('admin.dashboard') ?>">
                        <i class="bi bi-speedometer2 me-1"></i> Kembali ke Admin
                    </a>
                </li>
                <?php endif; ?>
            </ul>
            <div class="d-flex align-items-center gap-3 text-white">
                <span class="small"><i class="bi bi-person-circle me-1"></i><?= esc(session()->get('nama_lengkap') ?? 'Kasir') ?></span>
                <a href="<?= url_to('logout') ?>" class="btn btn-outline-light btn-sm">Logout</a>
            </div>
        </div>
    </div>
</nav>

<div class="container-fluid py-4 px-4">
    <?php if (session()->getFlashdata('success')) : ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?= esc(session()->getFlashdata('success')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')) : ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?= esc(session()->getFlashdata('error')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?= $this->renderSection('content') ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>