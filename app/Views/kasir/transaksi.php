<?= $this->extend('layouts/layout_kasir') ?>

<?= $this->section('content') ?>
<div class="row g-4">
    <!-- Kolom Kiri: Daftar Menu / Produk -->
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <span class="fw-bold"><i class="bi bi-grid me-2"></i>Daftar Menu Tersedia</span>
                <input type="text" id="searchMenu" class="form-control form-control-sm w-50" placeholder="Cari nama atau kode menu...">
            </div>
            <div class="card-body" style="max-height: 72vh; overflow-y: auto;">
                <div class="row g-3" id="menuContainer">
                    <?php foreach ($products as $p) : ?>
                        <div class="col-sm-6 col-md-4 menu-item" data-name="<?= strtolower(esc($p['nama_produk'] . ' ' . $p['kode_produk'])) ?>">
                            <div class="card h-100 border shadow-sm">
                                <div class="card-body d-flex flex-column justify-content-between p-3">
                                    <div>
                                        <span class="badge bg-light text-dark border mb-1"><?= esc($p['kode_produk']) ?></span>
                                        <h6 class="fw-bold mb-1"><?= esc($p['nama_produk']) ?></h6>
                                        <p class="text-success fw-semibold mb-2">Rp <?= number_format($p['harga_jual'], 0, ',', '.') ?></p>
                                    </div>
                                    <div>
                                        <div class="small text-muted mb-2">Stok: <strong id="stok-label-<?= $p['id_produk'] ?>"><?= esc($p['stok']) ?></strong></div>
                                        <button type="button"
                                            class="btn btn-dark btn-sm w-100 btn-add-cart"
                                            data-id="<?= $p['id_produk'] ?>"
                                            data-nama="<?= esc($p['nama_produk']) ?>"
                                            data-harga="<?= $p['harga_jual'] ?>"
                                            data-stok="<?= $p['stok'] ?>">
                                            <i class="bi bi-plus-circle me-1"></i>Tambah
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Keranjang & Pembayaran -->
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <span class="fw-bold"><i class="bi bi-receipt me-2"></i>Keranjang Pesanan</span>
                <span class="badge bg-primary"><?= esc($nomor_struk) ?></span>
            </div>
            <form action="<?= url_to('kasir.transaksi.store') ?>" method="post" id="posForm">
                <?= csrf_field() ?>
                <div class="card-body">
                    <div class="table-responsive" style="max-height: 36vh; overflow-y: auto;">
                        <table class="table table-sm align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Menu</th>
                                    <th style="width: 110px;">Qty</th>
                                    <th class="text-end">Subtotal</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody id="cartBody">
                                <tr id="emptyCartRow">
                                    <td colspan="4" class="text-center text-muted py-4 small">Belum ada menu dipilih.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <hr>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="fs-5 fw-semibold">Total Bayar</span>
                        <span class="fs-4 fw-bold text-primary" id="displayTotal">Rp 0</span>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Uang Tunai Diterima (Rp)</label>
                        <input type="number" name="bayar_tunai" id="bayarTunai" class="form-control form-control-lg fw-bold" min="0" placeholder="0" required>
                    </div>

                    <div class="d-flex justify-content-between align-items-center p-3 bg-light rounded mb-3">
                        <span class="fw-semibold">Kembalian</span>
                        <span class="fs-5 fw-bold text-success" id="displayKembalian">Rp 0</span>
                    </div>

                    <button type="submit" id="btnSubmitTrx" class="btn btn-success btn-lg w-100 fw-bold" disabled>
                        <i class="bi bi-printer me-2"></i>Proses & Cetak Struk
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    const cart = {};
    const cartBody = document.getElementById('cartBody');
    const displayTotal = document.getElementById('displayTotal');
    const bayarInput = document.getElementById('bayarTunai');
    const displayKembalian = document.getElementById('displayKembalian');
    const btnSubmit = document.getElementById('btnSubmitTrx');
    let currentTotal = 0;

    function formatRupiah(angka) {
        return 'Rp ' + Number(angka).toLocaleString('id-ID');
    }

    function renderCart() {
        const keys = Object.keys(cart);
        cartBody.innerHTML = '';
        currentTotal = 0;

        if (keys.length === 0) {
            cartBody.innerHTML = '<tr><td colspan="4" class="text-center text-muted py-4 small">Belum ada menu dipilih.</td></tr>';
            displayTotal.textContent = 'Rp 0';
            hitungKembalian();
            return;
        }

        keys.forEach((id, index) => {
            const item = cart[id];
            const subtotal = item.harga * item.qty;
            currentTotal += subtotal;

            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td>
                    <div class="fw-semibold small">${item.nama}</div>
                    <div class="text-muted" style="font-size: 0.75rem;">${formatRupiah(item.harga)}</div>
                    <input type="hidden" name="items[${index}][id_produk]" value="${id}">
                </td>
                <td>
                    <div class="input-group input-group-sm">
                        <button type="button" class="btn btn-outline-secondary" onclick="ubahQty(${id}, -1)">-</button>
                        <input type="number" name="items[${index}][qty]" class="form-control text-center px-1" value="${item.qty}" min="1" max="${item.stok}" readonly>
                        <button type="button" class="btn btn-outline-secondary" onclick="ubahQty(${id}, 1)">+</button>
                    </div>
                </td>
                <td class="text-end fw-semibold small">${formatRupiah(subtotal)}</td>
                <td class="text-end">
                    <button type="button" class="btn btn-sm text-danger" onclick="hapusItem(${id})"><i class="bi bi-trash"></i></button>
                </td>
            `;
            cartBody.appendChild(tr);
        });

        displayTotal.textContent = formatRupiah(currentTotal);
        hitungKembalian();
    }

    function ubahQty(id, delta) {
        if (!cart[id]) return;
        const nextQty = cart[id].qty + delta;
        if (nextQty <= 0) {
            delete cart[id];
        } else if (nextQty <= cart[id].stok) {
            cart[id].qty = nextQty;
        } else {
            alert('Jumlah melebihi stok tersedia!');
        }
        renderCart();
    }

    function hapusItem(id) {
        delete cart[id];
        renderCart();
    }

    function hitungKembalian() {
        const bayar = Number(bayarInput.value || 0);
        const kembalian = bayar - currentTotal;

        if (currentTotal > 0 && bayar >= currentTotal) {
            displayKembalian.textContent = formatRupiah(kembalian);
            displayKembalian.className = 'fs-5 fw-bold text-success';
            btnSubmit.disabled = false;
        } else {
            displayKembalian.textContent = bayar > 0 ? 'Uang kurang (' + formatRupiah(Math.abs(kembalian)) + ')' : 'Rp 0';
            displayKembalian.className = 'fs-6 fw-bold text-danger';
            btnSubmit.disabled = true;
        }
    }

    document.querySelectorAll('.btn-add-cart').forEach(btn => {
        btn.addEventListener('click', () => {
            const id = btn.dataset.id;
            const nama = btn.dataset.nama;
            const harga = Number(btn.dataset.harga);
            const stok = Number(btn.dataset.stok);

            if (cart[id]) {
                if (cart[id].qty < stok) {
                    cart[id].qty += 1;
                } else {
                    alert('Stok maksimal tercapai!');
                }
            } else {
                cart[id] = { nama, harga, stok, qty: 1 };
            }
            renderCart();
        });
    });

    bayarInput.addEventListener('input', hitungKembalian);

    document.getElementById('searchMenu').addEventListener('input', function () {
        const keyword = this.value.toLowerCase();
        document.querySelectorAll('.menu-item').forEach(card => {
            card.style.display = card.dataset.name.includes(keyword) ? '' : 'none';
        });
    });
</script>
<?= $this->endSection() ?>