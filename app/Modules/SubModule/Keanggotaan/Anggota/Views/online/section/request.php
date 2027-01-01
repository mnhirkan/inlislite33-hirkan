<div class="mb-3 card">
    <div class="card-header-tab card-header">
        <div class="card-header-title">
            <i class="header-icon lnr-bookmark icon-gradient bg-success"> </i>
            Usulan Koleksi
        </div>
    </div>
    <div class="card-body">
        <form action="<?= base_url('anggota/submit_request') ?>" method="post" class="mb-4 col-lg-6">
            <?= csrf_field() ?>
            <div class="form-group">
                <label>Judul <span class="text-danger">*</span></label>
                <input type="text" name="title" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Pengarang</label>
                <input type="text" name="author" class="form-control">
            </div>
            <div class="form-group">
                <label>Penerbit</label>
                <input type="text" name="publisher" class="form-control">
            </div>
            <div class="form-group">
                <label>Tahun Terbit</label>
                <input type="text" name="publish_year" class="form-control">
            </div>
            <div class="form-group">
                <label>Keterangan</label>
                <textarea name="comments" class="form-control" rows="3"></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Kirim Usulan</button>
        </form>

        <hr>

        <h6 class="font-weight-bold mb-3">Riwayat Usulan</h6>
        <div class="table-responsive">
            <table style="width: 100%;" id="tbl_requests" class="table table-hover table-striped table-bordered">
                <thead class="bg-night-sky text-light">
                    <tr>
                        <th class="text-center">No.</th>
                        <th>Judul</th>
                        <th>Pengarang</th>
                        <th>Penerbit</th>
                        <th>Tahun</th>
                        <th>Status</th>
                        <th>Tgl Usulan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($usulan)) : ?>
                        <tr class="empty-table"><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
                    <?php else : ?>
                        <?php $no = 1; ?>
                        <?php foreach ($usulan as $row) : ?>
                            <tr>
                                <td class="text-center"><?= $no++; ?></td>
                                <td><?= _spec($row->Title) ?></td>
                                <td><?= _spec($row->Author ?? '-') ?></td>
                                <td><?= _spec($row->Publisher ?? '-') ?></td>
                                <td><?= _spec($row->PublishYear ?? '-') ?></td>
                                <td>
                                    <?php if ($row->Status == 'Disetujui') : ?>
                                        <span class="badge badge-success">Disetujui</span>
                                    <?php elseif ($row->Status == 'Ditolak') : ?>
                                        <span class="badge badge-danger">Ditolak</span>
                                    <?php else : ?>
                                        <span class="badge badge-warning">Menunggu</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= $row->DateRequest ? date('d-m-Y', strtotime($row->DateRequest)) : '-' ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if (empty($usulan)) : ?>
            <div class="text-center text-muted mt-2">Belum ada usulan koleksi</div>
        <?php endif; ?>
    </div>
</div>