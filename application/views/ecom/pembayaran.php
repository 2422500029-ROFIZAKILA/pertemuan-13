<div class="container mt-4 mb-5">
    <h2 class="mb-4">Pembayaran Pesanan</h2>
    <?php if ($this->session->flashdata('message')): ?>
        <?= $this->session->flashdata('message'); ?>
    <?php endif; ?>

    <?php if (!empty($error_upload)): ?>
        <?= $error_upload; ?>
    <?php endif; ?>

    <div class="card">
        <div class="card-header">
            <strong>
                Pesanan #<?= html_escape($pesanan['id_pesanan']) ?>
            </strong>
        </div>
        <div class="card-body">
            <p>
                <strong>Total Tagihan:</strong>
                <span class="text-primary">
                    Rp <?= number_format($total, 0, ',', '.') ?>
                </span>
            </p>
            <?php if($pembayaran): ?>
                
                <p>
                    <strong>Status:</strong>
                    <?php if ($pembayaran['status'] === 'Bayar'): ?>
                        <span class="badge bg-success">Sudah Dibayar</span>
                    <?php else: ?>
                        <span class="badge bg-warning text-dark">
                            Menunggu Pembayaran
                        </span>
                    <?php endif; ?>
                </p>

                <?php if (!empty($pembayaran['bukti_bayar'])): ?>
                    <p>
                        Bukti pembayaran sudah diunggah.
                    </p>
                <?php endif; ?>
            <?php endif; ?>

            <?php if (!$pembayaran || $pembayaran['status'] !== 'Bayar'): ?>
                <hr>
                <form action="<?= base_url('pembayaran/' . $pesanan['id_pesanan']) ?>" method="post" enctype="multipart/form-data" class="d-inline">
                    <div class="mb-3">
                        <label for="bukti_bayar" class="form-label">Bukti Pembayaran</label>
                        <input type="file" name="bukti_bayar" id="bukti_bayar" class="form-control" accept=".jpg,.jpeg,.png,.pdf" required>
                    </div>
                    <button type="submit" class="btn btn-success">Unggah Bukti Pembayaran</button>
                    <a href="<?= base_url('pesanan_tugas') ?>" class="btn btn-secondary">Kembali</a>
                </form>
            <?php else: ?>
                <div class="alert alert-success mb-0">
                    Pembayaran pesanan ini sudah dikonfirmasi.
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>