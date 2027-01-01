<div class="mb-3 card">
    <div class="card-header-tab card-header">
        <div class="card-header-title">
            <i class="header-icon lnr-enter icon-gradient bg-success"> </i>
            Daftar Peminjaman
        </div>
    </div>
    <div class="card-body">
        <ul class="nav nav-tabs mb-3" id="loanTabs" role="tablist">
            <li class="nav-item">
                <a class="nav-link active" id="active-tab" data-toggle="tab" href="#active" role="tab">
                    Sedang Dipinjam
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="history-tab" data-toggle="tab" href="#history" role="tab">
                    Riwayat Peminjaman
                </a>
            </li>
        </ul>
        <div class="tab-content" id="loanTabsContent">
            <div class="tab-pane fade show active" id="active" role="tabpanel">
                <div class="table-responsive">
                    <table style="width: 100%;" id="tbl_loans_active" class="table table-hover table-striped table-bordered">
                        <thead class="bg-night-sky text-light">
                            <tr>
                                <th class="text-center">No.</th>
                                <th>No. Barcode</th>
                                <th>Judul</th>
                                <th>Penerbitan</th>
                                <th>Tgl Pinjam</th>
                                <th>Jatuh Tempo</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($peminjaman_aktif)) : ?>
                                <tr class="empty-table"><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
                            <?php else : ?>
                                <?php $no = 1; ?>
                                <?php foreach ($peminjaman_aktif as $row) : ?>
                                    <tr>
                                        <td class="text-center"><?= $no++; ?></td>
                                        <td><?= _spec($row->barcode_no); ?></td>
                                        <td><?= _spec($row->title); ?></td>
                                        <td><?= _spec($row->publisher); ?></td>
                                        <td><?= _spec($row->LoanDate); ?></td>
                                        <td><?= _spec($row->DueDate); ?></td>
                                        <td><span class="badge badge-success">Dipinjam</span></td>
                                        <td><a href="<?= base_url('anggota/extend_loan/' . $row->ID) ?>" class="btn btn-sm btn-warning">Perpanjang</a></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <?php if (empty($peminjaman_aktif)) : ?>
                    <div class="text-center text-muted mt-2">Tidak ada peminjaman aktif</div>
                <?php endif; ?>
            </div>
            <div class="tab-pane fade" id="history" role="tabpanel">
                <div class="table-responsive">
                    <table style="width: 100%;" id="tbl_loans_history" class="table table-hover table-striped table-bordered">
                        <thead class="bg-night-sky text-light">
                            <tr>
                                <th class="text-center">No.</th>
                                <th>No. Barcode</th>
                                <th>Judul</th>
                                <th>Penerbitan</th>
                                <th>Tgl Pinjam</th>
                                <th>Tgl Kembali</th>
                                <th>Terlambat</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($peminjaman_riwayat)) : ?>
                                <tr class="empty-table"><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
                            <?php else : ?>
                                <?php $no = 1; ?>
                                <?php foreach ($peminjaman_riwayat as $row) : ?>
                                    <tr>
                                        <td class="text-center"><?= $no++; ?></td>
                                        <td><?= _spec($row->barcode_no); ?></td>
                                        <td><?= _spec($row->title); ?></td>
                                        <td><?= _spec($row->publisher); ?></td>
                                        <td><?= _spec($row->LoanDate); ?></td>
                                        <td><?= _spec($row->ActualReturn); ?></td>
                                        <td><?= $row->LateDays ? $row->LateDays . ' hari' : '-' ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <?php if (empty($peminjaman_riwayat)) : ?>
                    <div class="text-center text-muted mt-2">Belum ada riwayat peminjaman</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>