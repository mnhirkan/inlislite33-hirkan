<style>
    .dashboard-summary-row {
        display: flex;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 24px;
    }
    .dashboard-summary-card {
        flex: 1;
        min-width: 160px;
        border-radius: 12px;
        padding: 20px 24px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        position: relative;
        overflow: hidden;
    }
    .dashboard-summary-card .card-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        margin-bottom: 12px;
        background: rgba(255,255,255,0.25);
    }
    .dashboard-summary-card .card-label {
        font-size: .8rem;
        font-weight: 600;
        opacity: 0.9;
    }
    .dashboard-summary-card .card-value {
        font-size: 1.75rem;
        font-weight: 700;
        line-height: 1.2;
    }
    .dashboard-summary-card.card-blue {
        background: linear-gradient(135deg, #5e72e4, #825ee4);
        color: #fff;
    }
    .dashboard-summary-card.card-red {
        background: linear-gradient(135deg, #ef4444, #f97373);
        color: #fff;
    }
    .dashboard-summary-card.card-green {
        background: linear-gradient(135deg, #22c55e, #4ade80);
        color: #fff;
    }
</style>

<div class="dashboard-summary-row">
    <div class="dashboard-summary-card card-blue">
        <div class="card-icon"><i class="lnr-enter"></i></div>
        <div class="card-label">Peminjaman Aktif</div>
        <div class="card-value"><?= count($peminjaman_aktif ?? []) ?></div>
    </div>
    <div class="dashboard-summary-card card-red">
        <div class="card-icon"><i class="lnr-flag"></i></div>
        <div class="card-label">Pelanggaran</div>
        <div class="card-value"><?= count($pelanggaran ?? []) ?></div>
    </div>
    <div class="dashboard-summary-card card-green">
        <div class="card-icon"><i class="lnr-bookmark"></i></div>
        <div class="card-label">Usulan</div>
        <div class="card-value"><?= count($usulan ?? []) ?></div>
    </div>
</div>

<?php
helper('reference');
$db_profile = db_connect();

$identityType  = $db_profile->table('master_jenis_identitas')->where('id', $anggota->IdentityType_id)->get()->getRow();
$sex           = $db_profile->table('jenis_kelamin')->where('ID', $anggota->Sex_id)->get()->getRow();
$agama         = $db_profile->table('agama')->where('ID', $anggota->Agama_id)->get()->getRow();
$marital       = $db_profile->table('master_status_perkawinan')->where('id', $anggota->MaritalStatus_id)->get()->getRow();
$jenisAnggota  = $db_profile->table('jenis_anggota')->where('id', $anggota->JenisAnggota_id)->get()->getRow();
$statusAnggota = $db_profile->table('status_anggota')->where('id', $anggota->StatusAnggota_id)->get()->getRow();
$pekerjaan     = $db_profile->table('master_pekerjaan')->where('id', $anggota->Job_id)->get()->getRow();
$pendidikan    = $db_profile->table('master_pendidikan')->where('id', $anggota->JenjangPendidikan_id)->get()->getRow();
$province      = $db_profile->table('t_region')->where('code', $anggota->Province)->get()->getRow();
$city          = $db_profile->table('t_region')->where('code', $anggota->City)->get()->getRow();
$district      = $db_profile->table('t_region')->where('code', $anggota->Kecamatan)->get()->getRow();
$subdistrict   = $db_profile->table('t_region')->where('code', $anggota->Kelurahan)->get()->getRow();
$provinceNow   = $db_profile->table('t_region')->where('code', $anggota->ProvinceNow)->get()->getRow();
$cityNow       = $db_profile->table('t_region')->where('code', $anggota->CityNow)->get()->getRow();
$districtNow   = $db_profile->table('t_region')->where('code', $anggota->KecamatanNow)->get()->getRow();
$subdistrictNow= $db_profile->table('t_region')->where('code', $anggota->KelurahanNow)->get()->getRow();
$member_type   = get_member_type($anggota->JenisAnggota_id);
?>
<style>
    .profile-detail-table th {
        width: 220px;
        background: #f8f9fc;
        font-weight: 600;
        color: #344767;
    }
    .profile-detail-table td {
        color: #475569;
    }
    .profile-section-title {
        font-size: 16px;
        font-weight: 700;
        color: #5e72e4;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 8px;
        margin-top: 24px;
        margin-bottom: 16px;
    }
    .profile-section-title:first-child {
        margin-top: 0;
    }
</style>

<div class="mb-3 card">
    <div class="card-header-tab card-header">
        <div class="card-header-title">
            <i class="header-icon lnr-user icon-gradient bg-success"></i>
            Detail Profil
        </div>
        <div class="btn-actions-pane-right">
            <a href="<?= base_url('anggota/online?slug=edit_profile') ?>" class="btn btn-sm btn-primary">
                <i class="fa fa-pencil"></i> Edit
            </a>
        </div>
    </div>
    <div class="card-body">

        <!-- Info Personal -->
        <div class="profile-section-title">
            <i class="fa fa-user mr-2"></i> Info Personal
        </div>
        <table class="table table-bordered profile-detail-table mb-0">
            <tbody>
                <tr><th>Nomor Anggota</th><td><?= $anggota->MemberNo ?></td></tr>
                <tr><th>Nama Lengkap</th><td><?= $anggota->Fullname ?></td></tr>
                <tr><th>Jenis Identitas</th><td><?= $identityType->Nama ?? $anggota->IdentityType_id ?></td></tr>
                <tr><th>Nomor Identitas</th><td><?= $anggota->IdentityNo ?></td></tr>
                <tr><th>Tempat Lahir</th><td><?= $anggota->PlaceOfBirth ?></td></tr>
                <tr><th>Tanggal Lahir</th><td><?= $anggota->DateOfBirth ?></td></tr>
                <tr><th>Jenis Kelamin</th><td><?= $sex->Name ?? ($anggota->Sex_id == 1 ? 'Laki-laki' : ($anggota->Sex_id == 2 ? 'Perempuan' : '-')) ?></td></tr>
                <tr><th>Agama</th><td><?= $agama->Name ?? $anggota->Agama_id ?></td></tr>
                <tr><th>Status Perkawinan</th><td><?= $marital->Nama ?? $anggota->MaritalStatus_id ?></td></tr>
            </tbody>
        </table>

        <!-- Kontak -->
        <div class="profile-section-title">
            <i class="fa fa-phone mr-2"></i> Kontak
        </div>
        <table class="table table-bordered profile-detail-table mb-0">
            <tbody>
                <tr><th>Email</th><td><?= $anggota->Email ?></td></tr>
                <tr><th>No. HP / Whatsapp</th><td><?= $anggota->Phone ?></td></tr>
            </tbody>
        </table>

        <!-- Alamat KTP -->
        <div class="profile-section-title">
            <i class="fa fa-map-marker mr-2"></i> Alamat sesuai Identitas
        </div>
        <table class="table table-bordered profile-detail-table mb-0">
            <tbody>
                <tr><th>Alamat</th><td><?= $anggota->Address ?></td></tr>
                <tr><th>Provinsi</th><td><?= $province->name ?? $anggota->Province ?></td></tr>
                <tr><th>Kota</th><td><?= $city->name ?? $anggota->City ?></td></tr>
                <tr><th>Kecamatan</th><td><?= $district->name ?? $anggota->Kecamatan ?></td></tr>
                <tr><th>Kelurahan</th><td><?= $subdistrict->name ?? $anggota->Kelurahan ?></td></tr>
                <tr><th>RT</th><td><?= $anggota->RT ?></td></tr>
                <tr><th>RW</th><td><?= $anggota->RW ?></td></tr>
            </tbody>
        </table>

        <!-- Alamat Domisili -->
        <div class="profile-section-title">
            <i class="fa fa-home mr-2"></i> Alamat Domisili
        </div>
        <table class="table table-bordered profile-detail-table mb-0">
            <tbody>
                <tr><th>Alamat</th><td><?= $anggota->AddressNow ?></td></tr>
                <tr><th>Provinsi</th><td><?= $provinceNow->name ?? $anggota->ProvinceNow ?></td></tr>
                <tr><th>Kota</th><td><?= $cityNow->name ?? $anggota->CityNow ?></td></tr>
                <tr><th>Kecamatan</th><td><?= $districtNow->name ?? $anggota->KecamatanNow ?></td></tr>
                <tr><th>Kelurahan</th><td><?= $subdistrictNow->name ?? $anggota->KelurahanNow ?></td></tr>
                <tr><th>RT</th><td><?= $anggota->RTNow ?></td></tr>
                <tr><th>RW</th><td><?= $anggota->RWNow ?></td></tr>
            </tbody>
        </table>

        <!-- Info Keanggotaan -->
        <div class="profile-section-title">
            <i class="fa fa-id-card mr-2"></i> Info Keanggotaan
        </div>
        <table class="table table-bordered profile-detail-table mb-0">
            <tbody>
                <tr><th>Jenis Anggota</th><td><?= $jenisAnggota->jenisanggota ?? $anggota->JenisAnggota_id ?></td></tr>
                <tr><th>Status Anggota</th><td><?= $statusAnggota->Nama ?? $anggota->StatusAnggota_id ?></td></tr>
                <tr><th>Tanggal Pendaftaran</th><td><?= $anggota->RegisterDate ?></td></tr>
                <tr><th>Tanggal Berlaku</th><td><?= $anggota->EndDate ?>
                    <a href="<?= base_url('anggota/extend/' . $member_no) ?>" class="btn btn-sm btn-warning ml-2">Perpanjang</a>
                </td></tr>
                <tr><th>Maks Lama Pinjam</th><td><?= $member_type->MaxLoanDays ?? '-' ?> Hari</td></tr>
                <tr><th>Maks Jumlah Pinjam</th><td><?= $member_type->MaxPinjamKoleksi ?? '-' ?> Koleksi</td></tr>
                <tr><th>Maks Perpanjangan</th><td><?= $member_type->DayPerpanjang ?? '-' ?> Hari (<?= $member_type->CountPerpanjang ?? '0' ?> Kali)</td></tr>
                <tr><th>Denda Terlambat</th><td>Rp <?= number_format($member_type->DendaPerTenor ?? 0, 0, ',', '.') ?> / <?= $member_type->DendaTenorSatuan ?? '-' ?></td></tr>
            </tbody>
        </table>

        <!-- Info Tambahan -->
        <div class="profile-section-title">
            <i class="fa fa-briefcase mr-2"></i> Info Tambahan
        </div>
        <table class="table table-bordered profile-detail-table mb-0">
            <tbody>
                <tr><th>Pekerjaan</th><td><?= $pekerjaan->Pekerjaan ?? $anggota->Job_id ?></td></tr>
                <tr><th>Nama Institusi</th><td><?= $anggota->InstitutionName ?></td></tr>
                <tr><th>Alamat Institusi</th><td><?= $anggota->InstitutionAddress ?></td></tr>
                <tr><th>Telepon Institusi</th><td><?= $anggota->InstitutionPhone ?></td></tr>
                <tr><th>Jenjang Pendidikan</th><td><?= $pendidikan->Nama ?? $anggota->JenjangPendidikan_id ?></td></tr>
            </tbody>
        </table>

        <!-- Nomor Darurat -->
        <div class="profile-section-title">
            <i class="fa fa-phone-alt mr-2"></i> Nomor Darurat
        </div>
        <table class="table table-bordered profile-detail-table mb-0">
            <tbody>
                <tr><th>Nama</th><td><?= $anggota->NamaDarurat ?? '-' ?></td></tr>
                <tr><th>Nomor Whatsapp</th><td><?= $anggota->TelpDarurat ?? '-' ?></td></tr>
                <tr><th>Hubungan</th><td><?= $anggota->StatusHubunganDarurat ?? '-' ?></td></tr>
            </tbody>
        </table>

    </div>
</div>