<div class="mb-3 card">
    <div class="card-header-tab card-header">
        <div class="card-header-title">
            <i class="header-icon lnr-cart icon-gradient bg-success"> </i>
            Daftar Pemesanan
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table style="width: 100%;" id="tbl_reserves" class="table table-hover table-striped table-bordered">
                <thead class="bg-night-sky text-light">
                    <tr>
                        <th class="text-center">No.</th>
                        <th>Judul</th>
                        <th>Barcode</th>
                        <th>Tgl Pesan</th>
                        <th>Berlaku Sampai</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($reservasi)) : ?>
                        <tr class="empty-table"><td></td><td></td><td></td><td></td><td></td><td></td></tr>
                    <?php else : ?>
                        <?php $no = 1; ?>
                        <?php foreach ($reservasi as $row) : ?>
                            <tr>
                                <td class="text-center"><?= $no++; ?></td>
                                <td><?= _spec($row->title ?? $row->collectionId) ?></td>
                                <td><?= _spec($row->barcode_no ?? '-') ?></td>
                                <td><?= $row->bookingDate ? date('d-m-Y H:i', strtotime($row->bookingDate)) : '-' ?></td>
                                <td><?= $row->bookingExpired ? date('d-m-Y H:i', strtotime($row->bookingExpired)) : '-' ?></td>
                                <td>
                                    <?php $expired = (!empty($row->bookingExpired) && strtotime($row->bookingExpired) < time()); ?>
                                    <?php if ($expired) : ?>
                                        <span class="badge badge-secondary">Kadaluarsa</span>
                                    <?php else : ?>
                                        <span class="badge badge-success">Aktif</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if (empty($reservasi)) : ?>
            <div class="text-center text-muted mt-2">Belum ada pemesanan. Cari koleksi di <a href="<?= base_url('/') ?>">katalog</a> untuk memesan.</div>
        <?php endif; ?>
    </div>
</div>