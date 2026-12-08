<?= $this->extend('layouts/layout_admin') ?>

<?= $this->section('content') ?>
<!-- Kartu Ringkasan -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100 border-start border-4 border-success">
            <div class="card-body">
                <div class="text-muted small fw-semibold text-uppercase">Omzet Hari Ini</div>
                <h3 class="fw-bold mt-2 mb-0 text-success">Rp <?= number_format($omzet_hari_ini ?? 0, 0, ',', '.') ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100 border-start border-4 border-primary">
            <div class="card-body">
                <div class="text-muted small fw-semibold text-uppercase">Omzet Bulan Ini</div>
                <h3 class="fw-bold mt-2 mb-0 text-primary">Rp <?= number_format($omzet_bulan_ini ?? 0, 0, ',', '.') ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100 border-start border-4 border-warning">
            <div class="card-body">
                <div class="text-muted small fw-semibold text-uppercase">Transaksi Hari Ini</div>
                <h3 class="fw-bold mt-2 mb-0 text-dark"><?= esc($transaksi_hari ?? 0) ?> <span class="fs-6 fw-normal text-muted">Struk</span></h3>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Grafik Omzet 7 Hari -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-semibold py-3">
                <i class="bi bi-bar-chart-line me-2 text-primary"></i>Grafik Pendapatan 7 Hari Terakhir
            </div>
            <div class="card-body">
                <canvas id="salesChart" height="120"></canvas>
            </div>
        </div>
    </div>

    <!-- Peringatan Stok Menipis -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-semibold py-3 text-danger">
                <i class="bi bi-exclamation-circle me-2"></i>Peringatan Stok Menipis (&le; 5)
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Produk</th>
                                <th class="text-center">Sisa</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($stok_menipis)) : ?>
                                <tr>
                                    <td colspan="2" class="text-center text-muted py-4 small">Semua stok produk dalam kondisi aman.</td>
                                </tr>
                            <?php else : ?>
                                <?php foreach ($stok_menipis as $item) : ?>
                                    <tr>
                                        <td class="ps-3">
                                            <div class="fw-semibold small"><?= esc($item['nama_produk']) ?></div>
                                            <span class="text-muted" style="font-size: 0.75rem;"><?= esc($item['kode_produk']) ?></span>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-danger"><?= esc($item['stok']) ?></span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
    const rawChartData = <?= json_encode($grafik_harian ?? []) ?>;
    const labels = rawChartData.map(row => row.tanggal);
    const values = rawChartData.map(row => Number(row.omzet));

    const ctx = document.getElementById('salesChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels.length ? labels : ['Belum ada data'],
            datasets: [{
                label: 'Omzet Penjualan (Rp)',
                data: values.length ? values : [0],
                backgroundColor: 'rgba(111, 78, 55, 0.8)',
                borderColor: '#2c1e16',
                borderWidth: 1,
                borderRadius: 6
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: value => 'Rp ' + value.toLocaleString('id-ID')
                    }
                }
            }
        }
    });
</script>
<?= $this->endSection() ?>