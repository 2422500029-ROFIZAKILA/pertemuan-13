<style>
.order-card {
    background-color: #f5f6f8;
    border: 0.5px solid #c7cbcf;
    border-radius: 6px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
}

.product-img {
    width: 60px;
    height: auto;
}

.qty-control {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.qty-btn {
    width: 30px;
    height: 30px;
    text-align: center;
    padding: 0;
}
</style>

<div class="container mb-3 mt-4">
    <h2 class="mb-4">Histori Pesanan</h2>

    <?php if ($this->session->flashdata('message')): ?>
    <?= $this->session->flashdata('message'); ?>
    <?php endif; ?>

    <?php foreach ($pesanan as $order): ?>
        <div class="order-card p-3 mb-4 shadow">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <h5 class="mb-1">Pesanan #<?= htmlspecialchars($order['id_pesanan']) ?></h5>
                    <small class="text-muted">
                        Tanggal: <?= date('d-m-Y H:i', strtotime($order['tanggal_pesanan'])) ?>
                    </small>
                </div>
                <span class="badge bg-primary">
                    <?= $order['jumlah_jenis_produk'] ?> jenis produk
                </span>
            </div>

            <div class="table-responsive">
                <table class="table align-middle mb-2">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">Produk</th>
                            <th scope="col" style="text-align: center;">Harga</th>
                            <th scope="col" style="text-align: center;">Jumlah</th>
                            <th scope="col" style="text-align: center;">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($order['produk'] as $item): ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="<?= $item['gambar'] ?>"
                                            alt="<?= htmlspecialchars($item['nama_produk']) ?>"
                                            class="me-3 product-img">
                                        <strong><?= htmlspecialchars($item['nama_produk']) ?></strong>
                                    </div>
                                </td>
                                <td style="text-align: center;">Rp <?= number_format(isset($item['harga']) ? $item['harga'] : 0, 0, ',', '.') ?></td>
                                <td style="text-align: center;"><?= $item['jumlah'] ?></td>
                                <td style="text-align: center;">Rp <?= number_format(isset($item['subtotal']) ? $item['subtotal'] : 0, 0, ',', '.') ?></td>

                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between align-items-end pt-2 border-top">
                <div>
                    <small class="text-muted d-block">Total Pesanan</small>
                    <h5 class="text-primary fw-bold mb-0">
                        Rp <?= number_format(isset($order['total_tampil']) ? $order['total_tampil'] : 0, 0, ',', '.') ?>
                    </h5>
                </div>
                <?php if (isset($order['status_pembayaran']) && $order['status_pembayaran'] === 'Bayar'): ?>
                    <button type="button" class="btn btn-secondary btn-sm" disabled>
                        <i class="fas fa-check-circle"></i> Sudah Bayar
                    </button>
                <?php else: ?>
                    <a href="<?= base_url('pembayaran/' . $order['id_pesanan']) ?>" class="btn btn-success btn-sm">
                        <i class="fas fa-money-bill-wave"></i> Bayar Pesanan
                    </a>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
</div>
