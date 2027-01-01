<div class="mb-3 card">
    <div class="card-header-tab card-header">
        <div class="card-header-title">
            <i class="header-icon lnr-flag icon-gradient bg-success"> </i>
            Daftar Pelanggaran
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table style="width: 100%;" id="tbl_violations" class="table table-hover table-striped table-bordered">
                <thead class="bg-night-sky text-light">
                    <tr>
                        <th class="text-center">No.</th>
                        <th>No. Barcode</th>
                        <th>Judul</th>
                        <th>Penerbitan</th>
                        <th>Tgl Pinjam</th>
                        <th>Jatuh Tempo</th>
                        <th>Jumlah Denda</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($pelanggaran)) : ?>
                        <tr class="empty-table"><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
                    <?php else : ?>
                        <?php $no = 1; ?>
                        <?php foreach ($pelanggaran as $row) : ?>
                            <tr>
                                <td class="text-center"><?= $no++; ?></td>
                                <td><?= _spec($row->barcode_no); ?></td>
                                <td><?= _spec($row->title); ?></td>
                                <td><?= _spec($row->publisher); ?></td>
                                <td><?= _spec($row->LoanDate); ?></td>
                                <td><?= _spec($row->DueDate); ?></td>
                                <td><?= _spec($row->JumlahDenda) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if (empty($pelanggaran)) : ?>
            <div class="text-center text-muted mt-2">Tidak ada pelanggaran</div>
        <?php endif; ?>
    </div>
</div>