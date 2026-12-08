<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Admin POS - Dipikir Karo Ngopi') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .sidebar { min-height: 100vh; width: 250px; background-color: #2c1e16; color: #fff; }
        .sidebar .brand { padding: 1.25rem; font-size: 1.15rem; font-weight: 700; border-bottom: 1px solid rgba(255,255,255,0.1); color: #f3d5b5; }
        .sidebar .nav-link { color: #d6ccc2; padding: 0.75rem 1.25rem; border-radius: 0.375rem; margin: 0.2rem 0.75rem; display: flex; align-items: center; gap: 10px; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background-color: #6f4e37; color: #fff; }
        .main-content { flex: 1; display: flex; flex-direction: column; min-width: 0; }
        .topbar { background-color: #fff; border-bottom: 1px solid #e2e8f0; padding: 0.85rem 1.5rem; }
    </style>
</head>
<body>
<div class="d-flex">
    <!-- Sidebar -->
    <aside class="sidebar d-flex flex-column">
        <div class="brand">
            <i class="bi bi-cup-hot-fill me-2"></i>DKN POS & Stok
        </div>
        <ul class="nav flex-column mt-3 flex-grow-1">
            <li class="nav-item">
                <a class="nav-link <?= url_is('admin/dashboard*') ? 'active' : '' ?>" href="<?= url_to('admin.dashboard') ?>">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= url_is('admin/kategori*') ? 'active' : '' ?>" href="<?= url_to('admin.kategori.index') ?>">
                    <i class="bi bi-tags"></i> Kategori Produk
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= url_is('admin/produk*') ? 'active' : '' ?>" href="<?= url_to('admin.produk.index') ?>">
                    <i class="bi bi-box-seam"></i> Produk & Stok
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= url_is('admin/user*') ? 'active' : '' ?>" href="<?= url_to('admin.user.index') ?>">
                    <i class="bi bi-people"></i> Manajemen User
                </a>
            </li>
            <li class="nav-item mt-3 pt-3 border-top border-secondary">
                <a class="nav-link" href="<?= url_to('kasir.transaksi') ?>">
                    <i class="bi bi-calculator"></i> Buka Mode Kasir
                </a>
            </li>
        </ul>
        <div class="p-3 border-top border-secondary">
            <a href="<?= url_to('logout') ?>" class="btn btn-outline-light btn-sm w-100">
                <i class="bi bi-box-arrow-left me-1"></i> Keluar
            </a>
        </div>
    </aside>

    <!-- Main Area -->
    <div class="main-content">
        <header class="topbar d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-semibold text-dark"><?= esc($title ?? '') ?></h5>
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-secondary"><?= esc(strtoupper(session()->get('role') ?? 'ADMIN')) ?></span>
                <span class="text-muted small fw-medium"><?= esc(session()->get('nama_lengkap') ?? 'Owner Kedai DKN') ?></span>
            </div>
        </header>

        <main class="p-4">
            <?php if (session()->getFlashdata('success')) : ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i><?= esc(session()->getFlashdata('success')) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')) : ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle me-2"></i><?= esc(session()->getFlashdata('error')) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('errors')) : ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <ul class="mb-0 ps-3">
                        <?php foreach (session()->getFlashdata('errors') as $err) : ?>
                            <li><?= esc($err) ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?= $this->renderSection('content') ?>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>