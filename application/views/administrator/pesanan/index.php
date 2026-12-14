<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2 align-items-center">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark font-weight-bold">
                        <i class="fas fa-shopping-bag mr-2 text-primary"></i> Pesanan
                    </h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right bg-transparent p-0 m-0">
                        <li class="breadcrumb-item"><a href="<?= base_url('admin') ?>"> Home</a></li>
                        <li class="breadcrumb-item active">Pesanan</li>
                    </ol>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div><!-- /.content-header -->

    <!-- Main content -->
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title" style="font-size: 1.5rem;"><b>Data Pesanan</b></h5>
                            <div class="clearfix"></div>
                            <br>

                            <!-- Flashdata Message -->
                            <?php if ($this->session->flashdata('message')) : ?>
                                <?= $this->session->flashdata('message') ?>
                            <?php endif ?>

                            <!-- Tabel Data -->
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th style="width: 45px;" class="text-center">No.</th>
                                            <th>Tanggal</th>
                                            <th>Nama</th>
                                            <th>Item</th>
                                            <th>Total Pesanan</th>
                                            <th>Status</th>
                                            <th class="text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (empty($list_pesanan)) : ?>
                                            <tr>
                                                <td colspan="7" class="text-center">Belum ada data pesanan.</td>
                                            </tr>
                                        <?php else : ?>
                                            <?php
                                            $no = 1;
                                            foreach ($list_pesanan as $pesanan) :
                                            ?>
                                                <tr data-widget="expandable-table" aria-expanded="false">
                                                    <td class="text-center"><?= $no ?></td>
                                                    <td><?= htmlspecialchars(isset($pesanan['tanggal_pesanan']) ? $pesanan['tanggal_pesanan'] : '-') ?></td>
                                                    <td><?= htmlspecialchars(isset($pesanan['nama_pelanggan']) ? $pesanan['nama_pelanggan'] : '-') ?></td>
                                                    <td>
                                                        <?php if (!empty($pesanan['items'])) : ?>
                                                            <ul class="mb-0 pl-3">
                                                                <?php foreach ($pesanan['items'] as $item) : ?>
                                                                    <?php
                                                                        $nama_produk = isset($item['nama_produk']) ? $item['nama_produk'] : '-';
                                                                        $harga_item = isset($item['harga']) ? (float) $item['harga'] : 0;
                                                                        $jumlah_item = isset($item['jumlah']) ? (int) $item['jumlah'] : 0;
                                                                    ?>
                                                                    <li><?= htmlspecialchars($nama_produk) ?> - Rp. <?= number_format($harga_item, 0, ',', '.') ?> - Jumlah <?= $jumlah_item ?></li>
                                                                <?php endforeach; ?>
                                                            </ul>
                                                        <?php else : ?>
                                                            <span class="text-muted">Tidak ada item.</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>Rp. <?= number_format(isset($pesanan['total_pesanan']) ? (float) $pesanan['total_pesanan'] : 0, 0, ',', '.') ?></td>
                                                    <td><?= htmlspecialchars(isset($pesanan['status_pembayaran']) ? $pesanan['status_pembayaran'] : 'Menunggu Pembayaran') ?></td>
                                                    <td>
                                                        <a href="<?= base_url('admin/pesanan/cetak/' . $pesanan['id_pesanan']) ?>">
                                                            <span class="badge bg-success">Cetak Struk</span>
                                                        </a>
                                                        <a href="#" onclick="return false;">
                                                            <span class="badge bg-secondary">Data Kirim</span>
                                                        </a><br>
                                                        <a href="#" onclick="return false;">
                                                            <span class="badge bg-warning">Cetak Kirim</span>
                                                        </a>
                                                        <a href="#" onclick="return false;">
                                                            <span class="badge bg-primary">Input Pengiriman</span>
                                                        </a>
                                                    </td>
                                                </tr>
                                            <?php
                                                $no++;
                                            endforeach;
                                            ?>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div><!-- /.col-lg-12 -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div><!-- /.content -->
</div><!-- /.content-wrapper -->