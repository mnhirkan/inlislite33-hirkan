<?= $this->extend('App\Views\layout\main'); ?>

<?= $this->section('style') ?>
<link rel="stylesheet" href="<?= base_url('assets'); ?>/css/finexy-dashboard.css">
<style>
/* ============================================================
   Dashboard Anggota - memakai theme Finexy (primary oranye)
   Semua kelas di-scope dengan .member-dash agar tidak bentrok
   dengan halaman lain.
   ============================================================ */
.member-dash {
    --md-primary: var(--primary, #f97316);
    --md-primary-soft: #fff7ed;
    --md-text: #15223b;
    --md-muted: #6b7280;
    --md-border: #f1f5f9;
    color: var(--md-text);
}
.member-dash .md-card {
    background: #fff;
    border: 1px solid #f9fafb;
    border-radius: 20px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, .02);
}
/* Kartu statistik tidak bisa diklik, jadi efek hover dimatikan */
.member-dash .member-stat-card { cursor: default; min-width: 0; }
.member-dash .member-stat-card:hover {
    transform: none; box-shadow: 0 4px 15px rgba(0, 0, 0, .02);
}
/* 1fr tidak boleh mentok di lebar teks, agar 4 kolom tetap sama lebar */
.member-dash .member-stat-card > * { min-width: 0; }
.member-dash .member-stat-card .stat-card-title {
    white-space: normal; overflow-wrap: break-word; font-size: .8rem; line-height: 1.3;
}
.member-dash .member-stat-card .stat-card-trend { flex-wrap: wrap; row-gap: 2px; }
.member-dash .member-stat-card .badge-trend,
.member-dash .member-stat-card .trend-desc { white-space: normal; overflow-wrap: break-word; }

/* ---------- 1. Strip sambutan ---------- */
.member-dash .md-welcome {
    display: flex; align-items: center; justify-content: space-between;
    gap: 18px; flex-wrap: wrap;
    padding: 20px 24px; margin-bottom: 20px;
    background:
        linear-gradient(120deg, var(--md-primary-soft) 0%, #ffffff 62%);
}
.member-dash .md-welcome-text { min-width: 0; }
.member-dash .md-welcome-halo {
    font-size: 1.25rem; font-weight: 700; color: var(--md-text); margin: 0;
}
.member-dash .md-welcome-halo span { color: var(--md-primary); }
.member-dash .md-welcome-sub {
    font-size: .82rem; color: var(--md-muted); margin-top: 4px;
}
.member-dash .md-welcome-meta {
    display: flex; align-items: center; gap: 10px; flex-wrap: wrap;
}
.member-dash .md-chip {
    display: inline-flex; align-items: center; gap: 6px;
    background: #fff; border: 1px solid var(--md-border);
    border-radius: 999px; padding: 6px 12px;
    font-size: .75rem; font-weight: 600; color: var(--md-muted);
}
.member-dash .md-chip i { color: var(--md-primary); }
.member-dash .md-chip-ok { color: #15803d; background: #f0fdf4; border-color: #bbf7d0; }
.member-dash .md-chip-ok i { color: #22c55e; }
.member-dash .md-chip-warn { color: #b45309; background: #fffbeb; border-color: #fde68a; }
.member-dash .md-chip-warn i { color: #f59e0b; }

/* ---------- 2. Aksi cepat ---------- */
.member-dash .md-section-title {
    font-size: .95rem; font-weight: 700; color: var(--md-text); margin: 0;
}
.member-dash .md-section-sub {
    font-size: .78rem; color: var(--md-muted); margin: 2px 0 14px;
}
.member-dash .qa-grid {
    display: grid; grid-template-columns: repeat(5, 1fr);
    gap: 16px; margin-bottom: 24px;
}
.member-dash .qa-card {
    display: flex; flex-direction: column; align-items: center;
    text-align: center; padding: 20px 14px;
    background: #fff; border: 1px solid #f9fafb; border-radius: 18px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, .02);
    text-decoration: none; color: inherit;
    transition: transform .2s, box-shadow .2s;
}
.member-dash .qa-card:hover {
    transform: translateY(-5px); box-shadow: 0 10px 25px rgba(0, 0, 0, .06);
    color: inherit;
}
.member-dash .qa-icon {
    width: 52px; height: 52px; border-radius: 16px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.15rem; margin-bottom: 12px;
    background: var(--md-primary-soft); color: var(--md-primary);
}
.member-dash .qa-icon.qa-blue   { background: #eff6ff; color: #3b82f6; }
.member-dash .qa-icon.qa-red    { background: #fef2f2; color: #ef4444; }
.member-dash .qa-icon.qa-cyan   { background: #ecfeff; color: #06b6d4; }
.member-dash .qa-icon.qa-purple { background: #f5f3ff; color: #8b5cf6; }
.member-dash .qa-icon.qa-green  { background: #f0fdf4; color: #22c55e; }
.member-dash .qa-title { font-size: .85rem; font-weight: 700; color: var(--md-text); }
.member-dash .qa-desc {
    font-size: .7rem; color: #9ca3af; margin-top: 3px;
    line-height: 1.35;
}

/* ---------- 3. Peminjaman aktif ---------- */
.member-dash .loan-list {
    display: grid; grid-template-columns: repeat(auto-fill, minmax(255px, 1fr));
    gap: 16px;
}
.member-dash .loan-item {
    display: flex; gap: 14px; padding: 14px;
    border: 1px solid var(--md-border); border-radius: 16px; background: #fff;
}
.member-dash .book-cover {
    width: 62px; height: 90px; border-radius: 8px; flex-shrink: 0;
    object-fit: cover; background: #f1f5f9; border: 1px solid #e2e8f0;
    display: flex; align-items: center; justify-content: center;
    color: #cbd5e1; font-size: 1.4rem; overflow: hidden;
}
.member-dash .book-cover img { width: 100%; height: 100%; object-fit: cover; }
.member-dash .loan-body { min-width: 0; flex: 1; }
.member-dash .loan-title {
    font-size: .82rem; font-weight: 700; color: var(--md-text);
    margin: 0 0 4px; line-height: 1.35;
    display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;
    overflow: hidden;
}
.member-dash .loan-meta { font-size: .7rem; color: var(--md-muted); margin: 0 0 8px; }
.member-dash .due-badge {
    display: inline-flex; align-items: center; gap: 5px;
    font-size: .68rem; font-weight: 700; border-radius: 999px;
    padding: 4px 9px; margin-right: 6px;
    background: #f0fdf4; color: #15803d;
}
.member-dash .due-badge i { font-size: .65rem; }
.member-dash .due-badge.due-warn { background: #fffbeb; color: #b45309; }
.member-dash .due-badge.due-late { background: #fef2f2; color: #b91c1c; }
.member-dash .loan-actions { margin-top: 8px; }
.member-dash .md-empty {
    text-align: center; color: var(--md-muted); font-size: .82rem;
    padding: 28px 10px; background: #fff; border: 1px dashed var(--md-border);
    border-radius: 16px;
}
.member-dash .md-empty i { font-size: 1.6rem; color: #cbd5e1; display: block; margin-bottom: 8px; }

/* ---------- 4. Kartu anggota ---------- */
.member-dash .member-card { padding: 20px; text-align: center; }
.member-dash .member-card-head {
    background: linear-gradient(135deg, var(--md-primary) 0%, #fb923c 100%);
    border-radius: 16px; padding: 18px; color: #fff;
}
.member-dash .member-card-photo {
    width: 78px; height: 78px; border-radius: 50%; margin: 0 auto 10px;
    object-fit: cover; border: 3px solid rgba(255, 255, 255, .6);
    display: flex; align-items: center; justify-content: center;
    background: rgba(255, 255, 255, .25); font-size: 1.6rem; font-weight: 700;
}
.member-dash .member-card-name { font-size: .95rem; font-weight: 700; margin: 0; }
.member-dash .member-card-jenis { font-size: .72rem; opacity: .9; margin: 2px 0 0; }
.member-dash .member-card-no {
    display: inline-block; margin-top: 10px; background: rgba(255, 255, 255, .22);
    border-radius: 999px; padding: 4px 12px; font-size: .72rem;
    font-weight: 700; letter-spacing: .5px;
}
.member-dash .member-card-list { list-style: none; padding: 0; margin: 16px 0 0; text-align: left; }
.member-dash .member-card-list li {
    display: flex; justify-content: space-between; gap: 10px;
    font-size: .76rem; padding: 7px 0; border-bottom: 1px dashed var(--md-border);
}
.member-dash .member-card-list li:last-child { border-bottom: 0; }
.member-dash .member-card-list span:first-child { color: var(--md-muted); }
.member-dash .member-card-list span:last-child { font-weight: 600; color: var(--md-text); text-align: right; }
.member-dash .barcode {
    margin-top: 16px; background: #fff; border: 1px solid var(--md-border);
    border-radius: 12px; padding: 12px 10px 8px;
}
.member-dash .barcode-bars {
    height: 46px; display: flex; align-items: stretch; gap: 2px; overflow: hidden;
}
.member-dash .barcode-bars i { display: block; background: #15223b; height: 100%; }
.member-dash .barcode-no {
    font-family: "SFMono-Regular", Consolas, "Liberation Mono", monospace;
    font-size: .7rem; letter-spacing: 2px; color: var(--md-muted); margin-top: 6px;
}
.member-dash .no-scrollbar::-webkit-scrollbar { display: none; }
.member-dash .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

/* ---------- Responsif ---------- */
@media (max-width: 1199.98px) {
    .member-dash .qa-grid {
        grid-template-columns: repeat(5, 148px);
        overflow-x: auto; padding-bottom: 6px;
        scroll-snap-type: x proximity;
    }
    .member-dash .qa-card { scroll-snap-align: start; }
}
@media (max-width: 767.98px) {
    .member-dash .md-welcome { padding: 16px; }
    .member-dash .md-welcome-halo { font-size: 1.05rem; }
    .member-dash .loan-list { grid-template-columns: 1fr; }
}
</style>
<?= $this->endSection('style') ?>

<?php
// Nilai default supaya view tetap aman bila ada data yang kosong
$total_dipinjam = (int)($total_dipinjam ?? 0);
$sisa_kuota = (int)($sisa_kuota ?? 0);
$max_pinjam = (int)($max_pinjam ?? 0);
$total_denda = (float)($total_denda ?? 0);
$total_peminjaman = (int)($total_peminjaman ?? 0);
$total_pelanggaran = (int)($total_pelanggaran ?? 0);
$peringatan_hari = (int)($peringatan_hari ?? 3);
$status_keanggotaan = $status_keanggotaan ?? 'Aktif';
$member = $member ?? null;
$jenis_anggota = $jenis_anggota ?? null;
$peminjaman_aktif = $peminjaman_rows ?? (is_array($peminjaman_aktif ?? null) ? $peminjaman_aktif : []);
$member_no = $member->MemberNo ?? '';
$member_name = $member->Fullname ?? 'Anggota';
$jenis_nama = $jenis_anggota->jenisanggota ?? 'Anggota';
$inisial = strtoupper(mb_substr(trim($member_name) !== '' ? $member_name : 'A', 0, 1));

// Kolom tanggal tersimpan sebagai datetime, tampilkan tanggalnya saja
$fmt_tanggal = function ($value) {
    if (empty($value)) {
        return '-';
    }
    $ts = strtotime(substr((string) $value, 0, 10));
    return $ts ? date_indo(date('Y-m-d', $ts)) : '-';
};
$tgl_daftar = $fmt_tanggal($member->RegisterDate ?? null);
$tgl_berlaku = $fmt_tanggal($member->EndDate ?? null);

// Aksi cepat (mengikuti sub-nav halaman anggota)
$aksi_cepat = [
    ['icon' => 'fa-book-reader', 'warna' => '', 'judul' => 'Peminjaman', 'ket' => 'Riwayat & perpanjangan', 'url' => base_url('anggota/online?slug=loan')],
    ['icon' => 'fa-flag', 'warna' => 'qa-red', 'judul' => 'Pelanggaran', 'ket' => 'Denda keterlambatan', 'url' => base_url('anggota/online?slug=violation')],
    ['icon' => 'fa-cart-shopping', 'warna' => 'qa-cyan', 'judul' => 'Pemesanan', 'ket' => 'Pesan koleksi lebih dulu', 'url' => base_url('anggota/online?slug=reserve')],
    ['icon' => 'fa-bookmark', 'warna' => 'qa-purple', 'judul' => 'Usulan', 'ket' => 'Usulkan judul baru', 'url' => base_url('anggota/online?slug=request')],
    ['icon' => 'fa-id-badge', 'warna' => 'qa-green', 'judul' => 'Profil Saya', 'ket' => 'Data & keanggotaan', 'url' => base_url('profil_anggota')],
];

// Lebar strip barcode dari MemberNo (visual, bukan barcode symbology resmi)
$barcode_bars = [];
if ($member_no !== '') {
    foreach (str_split($member_no) as $char) {
        $barcode_bars[] = (ord($char) % 3) + 1;
    }
} else {
    $barcode_bars = [2, 1, 3, 1, 2, 3, 1, 2, 1, 3, 2, 1];
}
?>

<?= $this->section('page') ?>
<div class="app-main__inner">
  <div class="dashboard-container member-dash">

    <div class="row g-3">

      <!-- ================= KOLOM UTAMA ================= -->
      <div class="col-12 col-xl-8">

        <!-- 1. Sambutan -->
        <div class="md-card md-welcome">
          <div class="md-welcome-text">
            <h1 class="md-welcome-halo">Halo, <span><?= esc($member_name) ?></span></h1>
            <div class="md-welcome-sub">Ringkasan aktivitas Perpustakaan Digital Anda</div>
          </div>
          <div class="md-welcome-meta">
            <span class="md-chip <?= $status_keanggotaan === 'Aktif' ? 'md-chip-ok' : 'md-chip-warn' ?>">
              <i class="fas fa-id-badge"></i><?= esc($status_keanggotaan) ?>
            </span>
            <span class="md-chip">
              <i class="fas fa-calendar-alt"></i>
              Berlaku s/d <?= esc($tgl_berlaku) ?>
            </span>
            <!-- Kartu digital tidak ditampilkan di layar kecil, dipanggil lewat modal -->
            <button type="button" class="md-chip d-xl-none border-0"
                    data-bs-toggle="modal" data-bs-target="#modalKartuAnggota">
              <i class="fas fa-qrcode"></i>Kartu Saya
            </button>
          </div>
        </div>

        <!-- 2. Aksi cepat -->
        <h2 class="md-section-title">Layanan Mandiri</h2>
        <p class="md-section-sub">Kelola keanggotaan dan peminjaman tanpa datang ke perpustakaan.</p>
        <div class="qa-grid no-scrollbar">
          <?php foreach ($aksi_cepat as $a) : ?>
            <a class="qa-card" href="<?= esc($a['url']) ?>">
              <span class="qa-icon <?= esc($a['warna']) ?>"><i class="fas <?= esc($a['icon']) ?>"></i></span>
              <span class="qa-title"><?= esc($a['judul']) ?></span>
              <span class="qa-desc"><?= esc($a['ket']) ?></span>
            </a>
          <?php endforeach; ?>
        </div>

        <!-- 3. Statistik -->
        <div class="stats-grid">

          <div class="stat-card member-stat-card">
            <div class="stat-card-top">
              <h3 class="stat-card-title">Sedang Dipinjam</h3>
              <div class="stat-card-icon icon-orange"><i class="fas fa-book-open"></i></div>
            </div>
            <div class="stat-card-number" data-target="<?= $total_dipinjam ?>">0</div>
            <div class="stat-card-trend">
              <span class="trend-desc">dari kuota <?= (int) $max_pinjam ?> koleksi</span>
            </div>
          </div>

          <div class="stat-card member-stat-card">
            <div class="stat-card-top">
              <h3 class="stat-card-title">Sisa Kuota</h3>
              <div class="stat-card-icon icon-blue"><i class="fas fa-box-open"></i></div>
            </div>
            <div class="stat-card-number" data-target="<?= $sisa_kuota ?>">0</div>
            <div class="stat-card-trend">
              <span class="badge-trend <?= $sisa_kuota > 0 ? 'success' : 'danger' ?>">
                <?= $sisa_kuota > 0 ? 'bisa dipinjam' : 'kuota habis' ?>
              </span>
            </div>
          </div>

          <div class="stat-card member-stat-card">
            <div class="stat-card-top">
              <h3 class="stat-card-title">Total Denda</h3>
              <div class="stat-card-icon icon-red"><i class="fas fa-money-bill-wave"></i></div>
            </div>
            <div class="stat-card-number" data-currency="1" data-target="<?= (int) $total_denda ?>">Rp0</div>
            <div class="stat-card-trend">
              <span class="badge-trend <?= $total_denda > 0 ? 'danger' : 'success' ?>">
                <?= $total_denda > 0 ? 'belum lunas' : 'tidak ada denda' ?>
              </span>
              <span class="trend-desc"><?= (int) $total_pelanggaran ?> catatan pelanggaran</span>
            </div>
          </div>

          <div class="stat-card member-stat-card">
            <div class="stat-card-top">
              <h3 class="stat-card-title">Riwayat Peminjaman</h3>
              <div class="stat-card-icon icon-purple"><i class="fas fa-history"></i></div>
            </div>
            <div class="stat-card-number" data-target="<?= $total_peminjaman ?>">0</div>
            <div class="stat-card-trend">
              <span class="trend-desc">seluruh riwayat peminjaman</span>
            </div>
          </div>

        </div>

        <!-- 4. Sedang dipinjam -->
        <h2 class="md-section-title">Sedang Dipinjam</h2>
        <p class="md-section-sub"><?= $peringatan_hari > 0 ? 'Peminjaman yang akan segera jatuh tempo diberi tanda kuning.' : '' ?></p>

        <?php if (empty($peminjaman_aktif)) : ?>
          <div class="md-empty">
            <i class="fas fa-book-open"></i>
            Tidak ada peminjaman aktif saat ini.
          </div>
        <?php else : ?>
          <div class="loan-list">
            <?php foreach ($peminjaman_aktif as $row) :
                $sisa_hari = null;
                if (! empty($row->DueDate)) {
                    $sisa_hari = (int) ceil((strtotime($row->DueDate) - strtotime(date('Y-m-d'))) / 86400);
                }
                $cover = trim((string)($row->cover_url ?? ''));
            ?>
              <div class="loan-item">
                <div class="book-cover">
                  <?php if ($cover !== '') : ?>
                    <img src="<?= esc($cover) ?>" alt="Sampul <?= esc($row->title ?? '') ?>"
                         loading="lazy" onerror="this.style.display='none'">
                  <?php else : ?>
                    <i class="fas fa-book"></i>
                  <?php endif; ?>
                </div>
                <div class="loan-body">
                  <p class="loan-title"><?= esc($row->title ?? 'Judul tidak tersedia') ?></p>
                  <p class="loan-meta">
                    <i class="fas fa-barcode"></i> <?= esc($row->barcode_no ?? '-') ?>
                    <?php if (! empty($row->publisher)) : ?>
                      &middot; <?= esc($row->publisher) ?>
                    <?php endif; ?>
                  </p>

                  <?php if ($sisa_hari === null) : ?>
                    <span class="due-badge due-warn"><i class="fas fa-calendar"></i>Tanpa jatuh tempo</span>
                  <?php elseif ($sisa_hari < 0) : ?>
                    <span class="due-badge due-late"><i class="fas fa-exclamation-triangle"></i>Terlambat <?= abs($sisa_hari) ?> hari</span>
                  <?php elseif ($sisa_hari <= $peringatan_hari) : ?>
                    <span class="due-badge due-warn"><i class="fas fa-clock"></i>Sisa <?= $sisa_hari ?> hari</span>
                  <?php else : ?>
                    <span class="due-badge"><i class="fas fa-clock"></i>Sisa <?= $sisa_hari ?> hari</span>
                  <?php endif; ?>

                  <div class="loan-actions">
                    <a href="<?= base_url('anggota/extend_loan/' . (int) $row->ID) ?>"
                       class="btn btn-sm btn-outline-warning">
                       <i class="fas fa-rotate-right"></i> Perpanjang
                    </a>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>

      </div>

      <!-- ================= KARTU ANGGOTA (desktop) ================= -->
      <div class="col-12 col-xl-4 d-none d-xl-block">
        <div class="md-card member-card">
          <div class="member-card-head">
            <div class="member-card-photo">
              <?php if (! empty($member->PhotoUrl)) : ?>
                <img class="member-card-photo" src="<?= esc($member->PhotoUrl) ?>" alt="Foto anggota" onerror="this.onerror=null;this.src='<?= base_url('uploads/default/nophoto.jpg') ?>'">
              <?php else : ?>
                <?= esc($inisial) ?>
              <?php endif; ?>
            </div>
            <p class="member-card-name"><?= esc($member_name) ?></p>
            <p class="member-card-jenis"><?= esc($jenis_nama) ?></p>
            <span class="member-card-no"><?= esc($member_no) ?></span>
          </div>

          <ul class="member-card-list">
            <li><span>Status</span><span><?= esc($status_keanggotaan) ?></span></li>
            <li><span>Terdaftar</span><span><?= esc($tgl_daftar) ?></span></li>
            <li><span>Berlaku s/d</span><span><?= esc($tgl_berlaku) ?></span></li>
            <li><span>Kuota pinjam</span><span><?= (int) $max_pinjam ?> koleksi</span></li>
            <li><span>Sedang dipinjam</span><span><?= $total_dipinjam ?> koleksi</span></li>
            <li><span>Denda</span><span>Rp <?= number_format($total_denda, 0, ',', '.') ?></span></li>
          </ul>

          <div class="barcode">
            <div class="barcode-bars">
              <?php foreach ($barcode_bars as $lebar) : ?>
                <i style="width: <?= (int) $lebar ?>px"></i>
              <?php endforeach; ?>
            </div>
            <div class="barcode-no"><?= esc($member_no) ?></div>
          </div>
        </div>
      </div>

    </div>

    <!-- ================= MODAL KARTU (mobile) ================= -->
    <div class="modal fade" id="modalKartuAnggota" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:20px;border:0">
          <div class="modal-body" style="padding:18px">
            <div class="md-card member-card" style="box-shadow:none;border:0;padding:0">
              <div class="member-card-head">
                <div class="member-card-photo">
                  <?php if (! empty($member->PhotoUrl)) : ?>
                    <img class="member-card-photo" src="<?= esc($member->PhotoUrl) ?>" alt="Foto anggota" onerror="this.onerror=null;this.src='<?= base_url('uploads/default/nophoto.jpg') ?>'">
                  <?php else : ?>
                    <?= esc($inisial) ?>
                  <?php endif; ?>
                </div>
                <p class="member-card-name"><?= esc($member_name) ?></p>
                <p class="member-card-jenis"><?= esc($jenis_nama) ?></p>
                <span class="member-card-no"><?= esc($member_no) ?></span>
              </div>
              <ul class="member-card-list">
                <li><span>Status</span><span><?= esc($status_keanggotaan) ?></span></li>
                <li><span>Berlaku s/d</span><span><?= esc($tgl_berlaku) ?></span></li>
                <li><span>Kuota pinjam</span><span><?= (int) $max_pinjam ?> koleksi</span></li>
                <li><span>Sedang dipinjam</span><span><?= $total_dipinjam ?> koleksi</span></li>
              </ul>
              <div class="barcode">
                <div class="barcode-bars">
                  <?php foreach ($barcode_bars as $lebar) : ?>
                    <i style="width: <?= (int) $lebar ?>px"></i>
                  <?php endforeach; ?>
                </div>
                <div class="barcode-no"><?= esc($member_no) ?></div>
              </div>
            </div>
            <button type="button" class="btn btn-light w-100 mt-3" data-bs-dismiss="modal">Tutup</button>
          </div>
        </div>
      </div>
    </div>

  </div>
</div>
<?= $this->endSection('page') ?>

<?= $this->section('script') ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
  var counters = document.querySelectorAll('.stat-card-number[data-target]');

  function formatRupiah(value) {
    return 'Rp ' + Math.floor(value).toLocaleString('id-ID');
  }

  function animate(counter) {
    var target = parseInt(counter.getAttribute('data-target')) || 0;
    var isCurrency = counter.getAttribute('data-currency') === '1';

    if (!target) {
      counter.textContent = isCurrency ? formatRupiah(0) : '0';
      return;
    }

    var step = target / 60, current = 0;
    var timer = setInterval(function () {
      current += step;
      if (current >= target) { current = target; clearInterval(timer); }
      counter.textContent = isCurrency
        ? formatRupiah(current)
        : Math.floor(current).toLocaleString('id-ID');
    }, 20);
  }

  if (!('IntersectionObserver' in window)) {
    Array.prototype.forEach.call(counters, animate);
    return;
  }

  var obs = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      if (entry.isIntersecting) { animate(entry.target); obs.unobserve(entry.target); }
    });
  }, { threshold: .4 });

  Array.prototype.forEach.call(counters, function (c) { obs.observe(c); });
});
</script>
<?= $this->endSection('script') ?>