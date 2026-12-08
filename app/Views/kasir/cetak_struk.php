<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= esc($title) ?></title>
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 12px;
            background: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        .struk-wrapper {
            width: 58mm;
            background: #fff;
            margin: 0 auto;
            padding: 10px;
            box-shadow: 0 0 5px rgba(0,0,0,0.1);
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .bold { font-weight: bold; }
        .divider {
            border-top: 1px dashed #000;
            margin: 6px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        td {
            padding: 2px 0;
            vertical-align: top;
        }
        .no-print {
            text-align: center;
            margin-top: 16px;
        }
        .btn {
            padding: 8px 14px;
            cursor: pointer;
            border: none;
            border-radius: 4px;
            font-size: 13px;
            text-decoration: none;
            display: inline-block;
        }
        .btn-print { background: #1e3a8a; color: #fff; }
        .btn-back { background: #64748b; color: #fff; }

        @media print {
            body { background: #fff; padding: 0; }
            .struk-wrapper { box-shadow: none; width: 100%; padding: 0; }
            .no-print { display: none; }
        }
    </style>
</head>
<body onload="window.print()">

<div class="struk-wrapper">
    <div class="text-center">
        <div class="bold" style="font-size: 14px;">DIPIKIR KARO NGOPI</div>
        <div>Kedai Kopi &amp; Ruang Santai</div>
        <div>Jl. Raya Kedai DKN No. 21</div>
    </div>

    <div class="divider"></div>

    <table>
        <tr>
            <td>No Struk</td>
            <td class="text-right"><?= esc($transaksi['nomor_struk']) ?></td>
        </tr>
        <tr>
            <td>Waktu</td>
            <td class="text-right"><?= date('d/m/Y H:i', strtotime($transaksi['tanggal_transaksi'])) ?></td>
        </tr>
        <tr>
            <td>Kasir</td>
            <td class="text-right"><?= esc($transaksi['nama_kasir']) ?></td>
        </tr>
    </table>

    <div class="divider"></div>

    <table>
        <?php foreach ($details as $item) : ?>
        <tr>
            <td colspan="2" class="bold"><?= esc($item['nama_produk']) ?></td>
        </tr>
        <tr>
            <td><?= $item['qty'] ?> x <?= number_format($item['harga_satuan'], 0, ',', '.') ?></td>
            <td class="text-right"><?= number_format($item['subtotal'], 0, ',', '.') ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <div class="divider"></div>

    <table>
        <tr class="bold">
            <td>TOTAL</td>
            <td class="text-right">Rp <?= number_format($transaksi['total_harga'], 0, ',', '.') ?></td>
        </tr>
        <tr>
            <td>TUNAI</td>
            <td class="text-right">Rp <?= number_format($transaksi['bayar_tunai'], 0, ',', '.') ?></td>
        </tr>
        <tr class="bold">
            <td>KEMBALIAN</td>
            <td class="text-right">Rp <?= number_format($transaksi['kembalian'], 0, ',', '.') ?></td>
        </tr>
    </table>

    <div class="divider"></div>
    <div class="text-center">
        Terima Kasih Atas Kunjungan Anda<br>
        Selamat Menikmati!
    </div>
</div>

<div class="no-print">
    <button onclick="window.print()" class="btn btn-print">Cetak Ulang</button>
    <a href="<?= url_to('kasir.transaksi') ?>" class="btn btn-back">Kembali ke Kasir</a>
</div>

</body>
</html>