<?php $this->extend('layout/main'); ?>
<?php $this->section('content'); ?>
<div class="dashboard-member">
  <!-- Sapaan -->
  <div class="md-greet mb-4">
    <div class="md-greet-left">
      <h1 class="greet-title">Halo, <?= esc($anggota->nama_lengkap ?? ($user->full_name ?? $user->username)) ?></h1>
      <div class="greet-meta">
        <span class="badge badge-success badge-pill">Status: Aktif</span>
        <?php if (!empty($anggota->tgl_expired)): ?>
          <span class="text-muted ml-2">Berlaku s/d <?= date('d F Y', strtotime($anggota->tgl_expired)) ?></span>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <div class="row">
    <!-- Kolom Kiri -->
    <div class="col-lg-8">
      <!-- Kartu Metrik -->
      <div class="row md-metrics mb-4">
        <div class="col-md-6 col-xl-3 mb-3">
          <div class="metric-card">
            <div class="metric-icon-wrap">
              <i class="fas fa-book-reader"></i>
            </div>
            <div class="metric-body">
              <div class="metric-value"><?= number_format($peminjaman_aktif ?? 0) ?></div>
              <div class="metric-label">Sedang Dipinjam</div>
            </div>
          </div>
        </div>
        <div class="col-md-6 col-xl-3 mb-3">
          <div class="metric-card">
            <div class="metric-icon-wrap">
              <i class="fas fa-list-check"></i>
            </div>
            <div class="metric-body">
              <div class="metric-value"><?= number_format($sisa_kuota ?? 0) ?></div>
              <div class="metric-label">Sisa Kuota</div>
            </div>
          </div>
        </div>
        <div class="col-md-6 col-xl-3 mb-3">
          <div class="metric-card">
            <div class="metric-icon-wrap">
              <i class="fas fa-money-bill-wave"></i>
            </div>
            <div class="metric-body">
              <div class="metric-value">Rp <?= number_format($total_denda ?? 0, 0, ',', '.') ?></div>
              <div class="metric-label">Total Denda</div>
            </div>
          </div>
        </div>
        <div class="col-md-6 col-xl-3 mb-3">
          <div class="metric-card">
            <div class="metric-icon-wrap">
              <i class="fas fa-history"></i>
            </div>
            <div class="metric-body">
              <div class="metric-value"><?= number_format($total_riwayat ?? 0) ?></div>
              <div class="metric-label">Total Riwayat</div>
            </div>
          </div>
        </div>
      </div>

      <!-- Aktivitas Peminjaman Anda -->
      <div class="md-section mb-4">
        <div class="section-header">
          <h2 class="section-title">Aktivitas Peminjaman Anda</h2>
        </div>
        <div class="section-body">
          <?php if (!empty($daftar_peminjaman_aktif) && is_array($daftar_peminjaman_aktif) && count($daftar_peminjaman_aktif) > 0): ?>
            <?php foreach ($daftar_peminjaman_aktif as $item): ?>
              <div class="loan-card">
                <div class="loan-cover">
                  <?php if (!empty($item->cover)): ?>
                    <img src="<?= base_url('assets/img/cover/' . $item->cover) ?>" alt="<?= esc($item->judul_buku ?? '') ?>">
                  <?php else: ?>
                    <div class="cover-placeholder"><i class="fas fa-book"></i></div>
                  <?php endif; ?>
                </div>
                <div class="loan-info">
                  <div class="loan-title"><?= esc($item->judul_buku ?? '-') ?></div>
                  <div class="loan-author text-muted"><?= esc($item->pengarang ?? '-') ?></div>
                  <div class="loan-meta">
                    <?php
                      $tgl_kembali = $item->tgl_kembali ?? null;
                      $sisa = null;
                      if ($tgl_kembali) {
                        $diff = (strtotime($tgl_kembali) - strtotime(date('Y-m-d'))) / 86400;
                        $sisa = round($diff);
                      }
                    ?>
                    <?php if ($sisa !== null && $sisa >= 0): ?>
                      <span class="badge badge-warning">Sisa <?= (int)$sisa ?> Hari</span>
                    <?php elseif ($sisa !== null && $sisa < 0): ?>
                      <span class="badge badge-danger">Terlambat <?= abs((int)$sisa) ?> Hari</span>
                    <?php endif; ?>
                    <a href="<?= site_url('member/perpanjang/'.$item->peminjaman_id ?? '') ?>" class="btn btn-sm btn-outline-primary ml-2">Perpanjang</a>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          <?php else: ?>
            <div class="text-muted">Belum ada peminjaman aktif.</div>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <!-- Kolom Kanan -->
    <div class="col-lg-4">
      <!-- Kartu Anggota Terpadu -->
      <div class="md-card md-card--id mb-4">
        <div class="id-card">
          <div class="id-header">
            <div class="id-logo">
              <?php if (!empty($logo)): ?>
                <img src="<?= base_url('assets/img/logo/' . $logo) ?>" alt="Logo">
              <?php else: ?>
                <span class="id-logo-text">JENDELA</span>
              <?php endif; ?>
            </div>
          </div>
          <div class="id-body">
            <div class="id-name"><?= esc($anggota->nama_lengkap ?? '-') ?></div>
            <div class="id-number"><?= esc($anggota->no_anggota ?? '-') ?></div>
          </div>
          <div class="id-qr-wrap">
            <div class="id-qr-box">
              <?php if (!empty($anggota->no_anggota)): ?>
                <img src="<?= site_url('anggota/qr/'.$anggota->no_anggota) ?>" alt="QR Anggota" class="id-qr">
              <?php else: ?>
                <div class="id-qr-placeholder"><i class="fas fa-qrcode"></i></div>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>

      <!-- Rincian Akun Ringkas -->
      <div class="md-card mb-4">
        <div class="md-card-header">
          <h3 class="md-card-title">Rincian Akun Ringkas</h3>
        </div>
        <div class="md-card-body">
          <ul class="account-detail-list">
            <li><span class="label">Tipe Keanggotaan</span><span class="value"><?= esc($anggota->tipe_anggota ?? '-') ?></span></li>
            <li><span class="label">Tanggal Terdaftar</span><span class="value"><?= !empty($anggota->tgl_daftar) ? date('d F Y', strtotime($anggota->tgl_daftar)) : '-' ?></span></li>
            <li><span class="label">Batas Maksimal Pinjam</span><span class="value"><?= number_format($anggota->maks_pinjam ?? 0) ?> Buku</span></li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</div>

<style>
.md-greet .greet-title { font-size: 1.8rem; font-weight: 700; margin-bottom: 0.5rem; }
.md-metrics .metric-card { background: #fff; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); padding: 1rem 1rem; position: relative; height: 100%; }
.metric-icon-wrap { position: absolute; top: 0.75rem; right: 0.75rem; width: 36px; height: 36px; border-radius: 50%; background: rgba(21,101,192,0.12); display: flex; align-items: center; justify-content: center; color: #1565c0; }
.metric-value { font-size: 1.6rem; font-weight: 700; color: #1f2937; }
.metric-label { color: #374151; font-size: 0.875rem; margin-top: 0.25rem; }

.md-section { background: #fff; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); overflow: hidden; }
.section-header { padding: 1rem 1rem; border-bottom: 1px solid #f1f5f9; }
.section-title { font-size: 1.1rem; font-weight: 600; margin: 0; }
.section-body { padding: 1rem; }

.loan-card { display: flex; gap: 1rem; padding: 0.75rem; border: 1px solid #f1f5f9; border-radius: 10px; margin-bottom: 0.75rem; }
.loan-card:last-child { margin-bottom: 0; }
.loan-cover img, .cover-placeholder { width: 70px; height: 100px; object-fit: cover; border-radius: 6px; background: #f8fafc; display: flex; align-items: center; justify-content: center; color: #94a3b8; }
.loan-info { flex: 1; }
.loan-title { font-weight: 600; color: #1f2937; }
.loan-author { font-size: 0.875rem; margin-bottom: 0.5rem; }
.loan-meta { display: flex; align-items: center; flex-wrap: wrap; gap: 0.5rem; }

.md-card { background: #fff; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); overflow: hidden; }
.md-card-header { padding: 0.875rem 1rem; border-bottom: 1px solid #f1f5f9; }
.md-card-title { font-size: 1rem; font-weight: 600; margin: 0; }
.md-card-body { padding: 1rem; }

.md-card--id .id-card { background: linear-gradient(135deg, #1565c0 0%, #0d47a1 100%); color: #fff; padding: 1rem; border-radius: 12px; }
.id-header { margin-bottom: 0.75rem; }
.id-logo img { height: 32px; }
.id-logo-text { font-weight: 700; letter-spacing: 0.1em; }
.id-name { font-size: 1.1rem; font-weight: 600; }
.id-number { font-size: 0.9rem; opacity: 0.9; margin-top: 0.25rem; }
.id-qr-wrap { margin-top: 0.875rem; display: flex; justify-content: center; }
.id-qr-box { background: #fff; border-radius: 8px; padding: 0.5rem; }
.id-qr { width: 110px; height: 110px; object-fit: contain; display: block; }
.id-qr-placeholder { width: 110px; height: 110px; display: flex; align-items: center; justify-content: center; color: #cbd5e1; }

.account-detail-list { list-style: none; padding: 0; margin: 0; }
.account-detail-list li { display: flex; justify-content: space-between; padding: 0.5rem 0; border-bottom: 1px dashed #f1f5f9; }
.account-detail-list li:last-child { border-bottom: none; }
.account-detail-list .label { color: #6b7280; }
.account-detail-list .value { color: #111827; font-weight: 500; text-align: right; }
</style>
<?php $this->endSection(); ?>
