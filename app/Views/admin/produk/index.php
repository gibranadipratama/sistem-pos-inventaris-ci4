<?= $this->extend('layouts/layout_admin') ?>

<?= $this->section('content') ?>
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold mb-0"><?= esc($title) ?></h4>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambahProduk">
            + Tambah Produk
        </button>
    </div>

    <?php if (session()->getFlashdata('success')) : ?>
        <div class="alert alert-success alert-dismissible fade show"><?= session()->getFlashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('errors')) : ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach (session()->getFlashdata('errors') as $err) : ?>
                    <li><?= esc($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Kode</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Harga Jual</th>
                            <th>Stok</th>
                            <th>Status</th>
                            <th width="160" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products as $prd) : ?>
                        <tr>
                            <td><span class="badge bg-secondary"><?= esc($prd['kode_produk']) ?></span></td>
                            <td class="fw-semibold"><?= esc($prd['nama_produk']) ?></td>
                            <td><?= esc($prd['nama_kategori']) ?></td>
                            <td>Rp <?= number_format($prd['harga_jual'], 0, ',', '.') ?></td>
                            <td>
                                <?php if ($prd['stok'] == 0) : ?>
                                    <span class="badge bg-danger">0 (Habis)</span>
                                <?php elseif ($prd['stok'] <= 5) : ?>
                                    <span class="badge bg-warning text-dark"><?= $prd['stok'] ?> (Menipis)</span>
                                <?php else : ?>
                                    <span class="fw-bold"><?= $prd['stok'] ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge <?= $prd['status'] === 'tersedia' ? 'bg-success' : 'bg-danger' ?>">
                                    <?= ucfirst(esc($prd['status'])) ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#modalEditProduk<?= $prd['id_produk'] ?>">Edit</button>
                                <form action="<?= url_to('admin.produk.delete', $prd['id_produk']) ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus produk ini?')">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>

                        <!-- Modal Edit Produk -->
                        <div class="modal fade" id="modalEditProduk<?= $prd['id_produk'] ?>" tabindex="-1">
                            <div class="modal-dialog">
                                <form action="<?= url_to('admin.produk.update', $prd['id_produk']) ?>" method="post" class="modal-content">
                                    <?= csrf_field() ?>
                                    <div class="modal-header">
                                        <h5 class="modal-title">Edit Produk & Update Stok</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="form-label">Kode Produk</label>
                                            <input type="text" name="kode_produk" class="form-control" value="<?= esc($prd['kode_produk']) ?>" readonly>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Kategori</label>
                                            <select name="id_kategori" class="form-select" required>
                                                <?php foreach ($categories as $kat) : ?>
                                                    <option value="<?= $kat['id_kategori'] ?>" <?= $kat['id_kategori'] == $prd['id_kategori'] ? 'selected' : '' ?>>
                                                        <?= esc($kat['nama_kategori']) ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Nama Produk</label>
                                            <input type="text" name="nama_produk" class="form-control" value="<?= esc($prd['nama_produk']) ?>" required>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Harga Jual (Rp)</label>
                                                <input type="number" name="harga_jual" class="form-control" value="<?= (int)$prd['harga_jual'] ?>" min="1" required>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Stok</label>
                                                <input type="number" name="stok" class="form-control" value="<?= esc($prd['stok']) ?>" min="0" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-primary">Update Produk</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Produk -->
<div class="modal fade" id="modalTambahProduk" tabindex="-1">
    <div class="modal-dialog">
        <form action="<?= url_to('admin.produk.store') ?>" method="post" class="modal-content">
            <?= csrf_field() ?>
            <div class="modal-header">
                <h5 class="modal-title">Tambah Produk Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Kode Produk</label>
                    <input type="text" name="kode_produk" class="form-control" value="<?= esc($kode_otomatis) ?>" readonly>
                </div>
                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="id_kategori" class="form-select" required>
                        <option value="">-- Pilih Kategori --</option>
                        <?php foreach ($categories as $kat) : ?>
                            <option value="<?= $kat['id_kategori'] ?>"><?= esc($kat['nama_kategori']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Nama Produk</label>
                    <input type="text" name="nama_produk" class="form-control" placeholder="Contoh: Es Kopi Susu DKN" required>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Harga Jual (Rp)</label>
                        <input type="number" name="harga_jual" class="form-control" min="1" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Stok Awal</label>
                        <input type="number" name="stok" class="form-control" min="0" value="10" required>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Produk</button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>