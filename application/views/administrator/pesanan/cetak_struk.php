<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2 align-items-center">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark font-weight-bold">
                        <i class="fas fa-receipt mr-2 text-primary"></i> Cetak Struk
                    </h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right bg-transparent p-0 m-0">
                        <li class="breadcrumb-item"><a href="<?= base_url('admin') ?>"> Home</a></li>
                        <li class="breadcrumb-item"><a href="<?= base_url('admin/pesanan') ?>"> Pesanan</a></li>
                        <li class="breadcrumb-item active">Cetak Struk</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Main content -->
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <p class="mb-1"><strong>Tanggal:</strong> <?= htmlspecialchars(isset($pesanan['tanggal_pesanan']) ? $pesanan['tanggal_pesanan'] : '-') ?></p>
                            <p class="mb-1"><strong>Pelanggan:</strong> <?= htmlspecialchars(isset($pesanan['nama_pelanggan']) ? $pesanan['nama_pelanggan'] : '-') ?></p>
                            <p class="mb-1"><strong>Alamat:</strong> <?= htmlspecialchars((isset($pesanan['alamat']) ? $pesanan['alamat'] : '-') . ', ' . (isset($pesanan['kota']) ? $pesanan['kota'] : '')) ?></p>
                            <p class="mb-3"><strong>Status:</strong> <?= htmlspecialchars(isset($pembayaran['status']) ? $pembayaran['status'] : 'Menunggu Pembayaran') ?></p>

                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Produk</th>
                                            <th>Harga</th>
                                            <th>Jumlah</th>
                                            <th>Subtotal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $no = 1;
                                        $hitung = 0;
                                        $items = isset($items) && is_array($items) ? $items : [];
                                        foreach ($items as $item) :
                                            $harga = isset($item['harga']) ? (int) $item['harga'] : 0;
                                            $jumlah = isset($item['jumlah']) ? (int) $item['jumlah'] : 0;
                                            $sub = $harga * $jumlah;
                                            $hitung += $sub;
                                        ?>
                                            <tr>
                                                <td><?= $no++ ?></td>
                                                <td><?= htmlspecialchars(isset($item['nama_produk']) ? $item['nama_produk'] : '-') ?></td>
                                                <td>Rp. <?= number_format($harga, 0, ',', '.') ?></td>
                                                <td><?= $jumlah ?></td>
                                                <td>Rp. <?= number_format($sub, 0, ',', '.') ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td colspan="4" class="text-right"><strong>Total</strong></td>
                                            <td><strong>Rp. <?= number_format(isset($pesanan['total_pesanan']) ? (int) $pesanan['total_pesanan'] : $hitung, 0, ',', '.') ?></strong></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>

                            <a href="<?= base_url('admin/pesanan') ?>" class="btn btn-secondary">Kembali</a>
                            <button type="button" onclick="window.print()" class="btn btn-success">Cetak</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>