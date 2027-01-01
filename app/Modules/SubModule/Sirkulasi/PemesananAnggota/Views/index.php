<?php
$statusMap = [
    'Proses'       => ['label' => 'Diproses',    'class' => 'bg-warning text-dark'],
    'Siap diambil' => ['label' => 'Siap Diambil', 'class' => 'bg-success text-white'],
    'Dibatalkan'   => ['label' => 'Dibatalkan',   'class' => 'bg-danger text-white'],
    'Selesai'      => ['label' => 'Selesai',      'class' => 'bg-secondary text-white'],
];
$tabs = ['Semua' => ($counts['Semua'] ?? 0)];
foreach (pemesanan_statuses() as $s) {
    $tabs[$s] = $counts[$s] ?? 0;
}
$currentStatus = $status ?: 'Semua';
?>
<?= $this->extend('App\Views\layout\katalog'); ?>
<?= $this->section('style'); ?>
<style>
    .pesanan-tabs .nav-link { border-radius: 20px; font-size: .85rem; padding: 6px 16px; font-weight: 600; color: #475569; }
    .pesanan-tabs .nav-link.active { background: #2563eb; color: #fff; }
    .pesanan-title { font-weight: 600; color: #0f172a; }
    .pesanan-sub { font-size: .78rem; color: #64748b; }
    #tbl_data td { vertical-align: middle; }
</style>
<?= $this->endSection(); ?>

<?= $this->section('page'); ?>
<div class="page-content p-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
        <div>
            <h4 class="mb-0 pesanan-title"><i class="fas fa-clipboard-list me-2"></i>Pesanan Buku</h4>
            <div class="pesanan-sub">Kelola pesanan buku yang diajukan anggota</div>
        </div>
        <form class="d-flex" method="get" action="<?= base_url('pemesanan-anggota') ?>">
            <?php if ($status): ?><input type="hidden" name="status" value="<?= esc($status) ?>"><?php endif; ?>
            <input type="text" name="q" value="<?= esc($q) ?>" class="form-control form-control-sm me-2" placeholder="Cari nama / no. anggota / judul" style="min-width:240px;">
            <button class="btn btn-primary btn-sm" type="submit"><i class="fas fa-search"></i></button>
        </form>
    </div>

    <ul class="nav pesanan-tabs mb-3">
        <?php foreach ($tabs as $label => $total): ?>
            <li class="nav-item">
                <a class="nav-link <?= $currentStatus === $label ? 'active' : '' ?>" href="<?= base_url('pemesanan-anggota' . ($label === 'Semua' ? '' : '?status=' . urlencode($label))) ?>">
                    <?= esc(pemesanan_status_label($label)) ?> <span class="badge bg-light text-dark ms-1"><?= (int) $total ?></span>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>

    <div class="card">
        <div class="card-body">
            <table id="tbl_data" class="table table-hover table-bordered mb-0" style="width:100%;">
                <thead class="table-light">
                    <tr>
                        <th style="width:40px;">No</th>
                        <th>Anggota</th>
                        <th>Koleksi</th>
                        <th style="width:130px;">Tgl Pesan</th>
                        <th style="width:120px;">Status</th>
                        <th style="width:120px;">Eksemplar</th>
                        <th style="width:230px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($rows as $r): ?>
                        <?php
                            $st      = (string) $r->bookingStatus;
                            $info    = $statusMap[$st] ?? ['label' => $st, 'class' => 'bg-secondary text-white'];
                            $aktif   = in_array($st, ['Proses', 'Siap diambil'], true);
                            $tgl     = !empty($r->bookingDate) ? date('d/m/Y H:i', strtotime($r->bookingDate)) : '-';
                        ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td>
                                <div class="pesanan-title"><?= esc($r->member_name ?: '-') ?></div>
                                <div class="pesanan-sub"><?= esc($r->memberId) ?></div>
                            </td>
                            <td>
                                <div class="pesanan-title"><?= esc($r->title ?: '-') ?></div>
                                <div class="pesanan-sub"><?= esc($r->author ?: '') ?></div>
                            </td>
                            <td><?= esc($tgl) ?></td>
                            <td><span class="badge <?= $info['class'] ?>"><?= esc($info['label']) ?></span></td>
                            <td><?= esc($r->barcode_no ?: '-') ?></td>
                            <td>
                                <?php if ($aktif): ?>
                                    <button class="btn btn-sm btn-success btn-siapkan" data-id="<?= (int) $r->ID ?>" data-catalog="<?= (int) $r->catalogId ?>"><i class="fas fa-box-open"></i> Siapkan</button>
                                    <a class="btn btn-sm btn-primary" href="<?= base_url('pemesanan-anggota/proses/' . (int) $r->ID) ?>"><i class="fas fa-book-reader"></i> Proses</a>
                                    <button class="btn btn-sm btn-outline-danger btn-batalkan" data-id="<?= (int) $r->ID ?>"><i class="fas fa-times"></i></button>
                                <?php else: ?>
                                    <span class="text-muted pesanan-sub">-</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>

<?= $this->section('script'); ?>
<script>
(function () {
    var base = '<?= base_url() ?>';
    var table = null;

    if ($('#tbl_data tbody tr').length) {
        table = $('#tbl_data').DataTable({
            "order": [[3, 'desc']],
            "columnDefs": [{ "orderable": false, "targets": [0, 6] }],
            "language": {
                "search": "Cari:",
                "lengthMenu": "Tampil _MENU_",
                "info": "Menampilkan _START_ - _END_ dari _TOTAL_",
                "paginate": { "previous": "&laquo;", "next": "&raquo;" }
            }
        });
    }

    function postForm(url, data) {
        var fd = new FormData();
        Object.keys(data).forEach(function (k) { fd.append(k, data[k]); });
        fetch(base + 'pemesanan-anggota/' + url, {
            method: 'POST',
            body: fd,
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        }).then(function (r) { return r.json(); }).then(function (res) {
            if (res.success) {
                if (window.toastr) toastr.success(res.message); else alert(res.message);
                setTimeout(function () { location.reload(); }, 700);
            } else {
                if (window.toastr) toastr.warning(res.message); else alert(res.message);
            }
        }).catch(function () {
            if (window.toastr) toastr.error('Terjadi kesalahan.'); else alert('Terjadi kesalahan.');
        });
    }

    $(document).on('click', '.btn-siapkan', function () {
        var id = $(this).data('id');
        var catalogId = $(this).data('catalog');
        fetch(base + 'pemesanan-anggota/koleksi/' + catalogId, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(function (r) { return r.json(); })
            .then(function (res) {
                var opts = '<option value="0">(pilih otomatis / tanpa eksemplar)</option>';
                if (res.success && res.data.length) {
                    opts = '';
                    res.data.forEach(function (c) {
                        opts += '<option value="' + c.ID + '">' + c.NomorBarcode + '</option>';
                    });
                }
                Swal.fire({
                    title: 'Siapkan Pesanan',
                    html: '<div style="text-align:left;">' +
                        '<label style="font-weight:600;font-size:.85rem;">Pilih Eksemplar</label>' +
                        '<select id="swal-col" class="swal2-select" style="width:100%;margin:6px 0 12px;">' + opts + '</select>' +
                        '<label style="font-weight:600;font-size:.85rem;">Catatan untuk anggota (opsional)</label>' +
                        '<textarea id="swal-note" class="swal2-textarea" style="width:100%;margin-top:6px;" placeholder="Contoh: silakan ambil di loket 1"></textarea>' +
                        '</div>',
                    showCancelButton: true,
                    confirmButtonText: 'Tandai Siap',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#16a34a',
                    preConfirm: function () {
                        return {
                            collectionId: document.getElementById('swal-col').value,
                            note: document.getElementById('swal-note').value
                        };
                    }
                }).then(function (res2) {
                    if (res2.isConfirmed) postForm('siapkan/' + id, res2.value);
                });
            });
    });

    $(document).on('click', '.btn-batalkan', function () {
        var id = $(this).data('id');
        Swal.fire({
            title: 'Batalkan Pesanan',
            input: 'textarea',
            inputLabel: 'Alasan pembatalan (wajib)',
            inputPlaceholder: 'Tuliskan alasan pembatalan...',
            showCancelButton: true,
            confirmButtonText: 'Batalkan Pesanan',
            cancelButtonText: 'Tutup',
            confirmButtonColor: '#dc2626',
            inputValidator: function (v) {
                if (!v || !v.trim()) return 'Alasan pembatalan wajib diisi.';
            }
        }).then(function (res) {
            if (res.isConfirmed) postForm('batalkan/' + id, { reason: res.value });
        });
    });
})();
</script>
<?= $this->endSection(); ?>
