<?php
$request = service('request');
$slug = $request->getGet('slug') ?? '';
?>

<?= $this->extend('App\Views\layout\main'); ?>
<?= $this->section('style'); ?>
<?= $this->endSection('style'); ?>

<?= $this->section('page'); ?>
<div class="app-main__inner">
    <div class="app-page-title">
        <div class="page-title-wrapper">
            <div class="page-title-heading">
                <div class="page-title-icon">
                    <i class="pe-7s-server icon-gradient bg-strong-bliss"></i>
                </div>
                <div>Peraturan Peminjaman Tanggal
                    <div class="page-title-subheading">Daftar semua Peraturan Peminjaman Tanggal</div>
                </div>
            </div>
            <div class="page-title-actions">
                <nav class="" aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= base_url('jenisbahan') ?>"><i class="fa fa-home"></i> Home</a></li>
                        <li class="breadcrumb-item" aria-current="page">Pengaturan Sirkulasi</li>
                        <li class="breadcrumb-item" aria-current="page">Peraturan Peminjaman Tanggal</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <div class="main-card mb-3 card">
        <div class="card-header"><i class="header-icon lnr-list icon-gradient bg-plum-plate"> </i>Tabel Peraturan Peminjaman Tanggal
            <div class="btn-actions-pane-right actions-icon-btn">
                   <a data-bs-toggle="modal" data-bs-target="#modal_create" data-toggle="modal" data-target="#modal_create" href="javascript:void(0);" class="btn btn-success" title="Tambah"><i class="fa fa-plus"></i> Peraturan Tanggal</a>
            </div>
        </div>
        <div class="card-body">
            <?= get_message('message'); ?>
            <table style="width: 100%;" id="tbl_data" class="table table-hover table-striped table-bordered">
                <thead>
                    <tr>
                        <th class="text-center" width="35">No</th>
                        <th class="text-center">Tanggal Awal</th>
                        <th class="text-center">Tanggal Akhir</th>
                        <th class="text-center">Maximal Pinjam koleksi</th>
                        <th class="text-center">Jumlah Denda</th>
                        <th class="text-center">Lama Skorsing</th>
                        <th class="text-center">Maks.Lama Perpanjangan</th>
                        <th class="text-center">Maks.Lama Perpanjangan</th>
                        <th class="text-center">Maks.Banyaknya Perpanjangan</th>
                        <th class="text-center" width="80">Status</th>
                        <th class="text-center" style="min-width: 200px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($peraturanpeminjamantanggal as $row): ?>
                    <tr>
                        <td class="text-center"><?= $no++ ?></td>
                        <td class="text-center"><?= esc($row->TanggalAwal) ?></td>
                        <td class="text-center"><?= esc($row->TanggalAkhir) ?></td>
                        <td class="text-center"><?= esc($row->MaxPinjamKoleksi) ?></td>
                        <td class="text-center"><?= esc($row->MaxLoanDays) ?></td>
                        <td class="text-center"><?= esc($row->DendaTenorJumlah) ?></td>
                        <td class="text-center"><?= esc($row->DaySuspend) ?></td>
                        <td class="text-center"><?= esc($row->DayPerpanjang) ?></td>
                        <td class="text-center"><?= esc($row->CountPerpanjang) ?></td>
                        <td class="text-center"><span class="badge badge-<?= $row->active == 1 ? 'success' : 'danger' ?> badge-pill"><?= $row->active == 1 ? 'Aktif' : 'Non Aktif' ?></span></td>
                        <td class="text-center">
                            <a data-href="<?= base_url('api/peraturan-peminjaman-tanggal/detail/' . $row->ID) ?>" data-toggle="modal" data-target="#modal_update" data-placement="top" title="Ubah" class="btn btn-primary show-data"><i class="pe-7s-note font-weight-bold"> </i></a>
                            <a href="<?= base_url('master-peraturan-peminjaman-tanggal/apply_status/' . $row->ID . '?field=active&value=1') ?>" data-id="<?= $row->ID ?>" data-toggle="tooltip" data-placement="top" title="Active" class="btn btn-success active-data"><i class="pe-7s-check font-weight-bold"> </i> </a>
                            <a href="<?= base_url('master-peraturan-peminjaman-tanggal/apply_status/' . $row->ID . '?field=active&value=0') ?>" data-id="<?= $row->ID ?>" data-toggle="tooltip" data-placement="top" title="Inactive" class="btn btn-warning draft-data"><i class="pe-7s-close font-weight-bold"> </i> </a>
                            <a data-href="<?= base_url('master-peraturan-peminjaman-tanggal/delete/' . $row->ID) ?>" data-toggle="tooltip" data-placement="top" title="Hapus " class="btn btn-danger remove-data"><i class="pe-7s-trash font-weight-bold"> </i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection('page'); ?>

<?= $this->section('script'); ?>
<?= $this->include('PeraturanPeminjamanTanggal\Views\add_modal'); ?>
<?= $this->include('PeraturanPeminjamanTanggal\Views\update_modal'); ?>
<script>
    var t;
    $(document).ready(function() {
        t = $('#tbl_data').DataTable({
            "responsive": true,
            "scrollX": true,
            "scrollCollapse": true,
            "dom": "<'row mb-2'<'col-md-6 col-sm-12 text-left'l><'col-md-6 col-sm-12 text-right'f>>" +
                   "<'row'<'col-md-12'tr>>" +
                   "<'row mt-2'<'col-md-5 col-sm-12 text-left'i><'col-md-7 col-sm-12 d-flex justify-content-end'p>>",
            "pagingType": "full_numbers",
            "oLanguage": {
                "sSearch": "<i class='fa fa-search'></i> _INPUT_",
                "sLengthMenu": "_MENU_",
                "oPaginate": {
                    "sNext": "<i class='fa fa-chevron-right'></i>",
                    "sPrevious": "<i class='fa fa-chevron-left"></i>",
                    "sLast": "<i class='fa fa-chevron-double-right"></i>",
                    "sFirst": "<i class='fa fa-chevron-double-left"></i>",
                }
            },
            "drawCallback": function(settings) {
                $('[data-toggle="tooltip"]').tooltip();
            }
        });
    });
            }
        });
    });

    $("body").on("click", ".remove-data", function() {
        var url = $(this).attr('data-href');
        Swal.fire({
            title: '<?= lang('App.swal.are_you_sure') ?>',
            text: "<?= lang('App.swal.can_not_be_restored') ?>",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#dd6b55',
            confirmButtonText: '<?= lang('App.btn.yes') ?>',
            cancelButtonText: '<?= lang('App.btn.no') ?>'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = url;
            }
        });
        return false;
    });
</script>
<?= $this->endSection('script'); ?>