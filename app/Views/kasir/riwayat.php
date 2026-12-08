<?= $this->extend('layouts/layout_kasir') ?>

<?= $this->section('content') ?>
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold mb-0"><?= esc($title) ?></h4>
        <a href="<?= url_to('kasir.transaksi') ?>" class="btn btn-primary">+ Transaksi Baru</a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-4 ms-auto">
                    <input type="text" id="searchRiwayat" class="form-control" placeholder="Cari nomor struk atau kasir...">
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle" id="tabelRiwayat">
                    <thead class="table-light">
                        <tr>
                            <th>Nomor Struk</th>
                            <th>Waktu Transaksi</th>
                            <th>Kasir</th>
                            <th>Total Belanja</th>
                            <th>Tunai</th>
                            <th>Kembalian</th>
                            <th class="text-center">Struk</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($transactions as $trx) : ?>
                        <tr>
                            <td class="fw-bold text-primary"><?= esc($trx['nomor_struk']) ?></td>
                            <td><?= date('d/m/Y H:i', strtotime($trx['tanggal_transaksi'])) ?></td>
                            <td><?= esc($trx['nama_kasir']) ?></td>
                            <td class="fw-semibold">Rp <?= number_format($trx['total_harga'], 0, ',', '.') ?></td>
                            <td>Rp <?= number_format($trx['bayar_tunai'], 0, ',', '.') ?></td>
                            <td>Rp <?= number_format($trx['kembalian'], 0, ',', '.') ?></td>
                            <td class="text-center">
                                <a href="<?= url_to('kasir.transaksi.struk', $trx['id_transaksi']) ?>" target="_blank" class="btn btn-sm btn-outline-dark">
                                    Cetak Struk
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('searchRiwayat').addEventListener('keyup', function() {
    const filter = this.value.toLowerCase();
    document.querySelectorAll('#tabelRiwayat tbody tr').forEach(row => {
        row.style.display = row.innerText.toLowerCase().includes(filter) ? '' : 'none';
    });
});
</script>
<?= $this->endSection() ?>