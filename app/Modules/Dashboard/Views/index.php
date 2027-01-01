<?= $this->extend('App\Views\layout\main'); ?>

<?= $this->section('style') ?>
<link rel="stylesheet" href="<?= base_url('assets'); ?>/css/finexy-dashboard.css?v=2">
<style>
.stat-card .fas { font-size: 20px; }
.bottom-card-title .fas { color: #f59e0b; margin-right: 8px; }
</style>
<?= $this->endSection('style') ?>

<?= $this->section('page') ?>
<div class="app-main__inner">
  <div class="dashboard-container">

    <!-- Page Header -->
    <div class="page-header">
      <div class="page-title">
        <h1>Dashboard Overview</h1>
        <div class="page-subtitle">Jenis Perpustakaan : <?= esc($nama_perpustakaan ?: 'UMUM') ?></div>
      </div>
    </div>

    <!-- Section: Kunjungan -->
    <div class="fm-section-head" style="margin-top:24px">
      <h3>Kunjungan Perpustakaan</h3>
      <a href="<?= base_url('bukutamu') ?>">Buka Buku Tamu &rarr;</a>
    </div>

    <div class="stats-grid">
      <div class="stat-card" data-href="<?= base_url('bukutamu') ?>">
        <div class="stat-card-top">
          <h3 class="stat-card-title">Kunjungan Anggota</h3>
          <div class="stat-card-icon icon-cyan"><i class="fas fa-book-open"></i></div>
        </div>
        <div class="stat-card-number" data-target="<?= (int)($total_anggota_guest ?? 0) ?>">0</div>
        <div class="stat-card-trend">
          <span class="trend-desc">anggota terdaftar di perpustakaan</span>
        </div>
      </div>

      <div class="stat-card" data-href="<?= base_url('bukutamu') ?>">
        <div class="stat-card-top">
          <h3 class="stat-card-title">Kunjungan Non-Anggota</h3>
          <div class="stat-card-icon icon-red"><i class="fas fa-user-slash"></i></div>
        </div>
        <div class="stat-card-number" data-target="<?= (int)($total_nonanggota_guest ?? 0) ?>">0</div>
        <div class="stat-card-trend">
          <span class="trend-desc">Pengunjung umum</span>
        </div>
      </div>

      <div class="stat-card" data-href="<?= base_url('user') ?>">
        <div class="stat-card-top">
          <h3 class="stat-card-title">User Aktif</h3>
          <div class="stat-card-icon icon-teal"><i class="fas fa-user-check"></i></div>
        </div>
        <div class="stat-card-number" data-target="<?= (int)($total_user_active ?? 0) ?>">0</div>
        <div class="stat-card-trend">
          <span class="badge-trend warning"><?= (int)($total_user_inactive ?? 0) ?> nonaktif</span>
          <span class="trend-desc">staf & operator</span>
        </div>
      </div>

      <div class="stat-card" data-href="<?= base_url('sirkulasi-peminjaman') ?>">
        <div class="stat-card-top">
          <h3 class="stat-card-title">Bebas Pustaka</h3>
          <div class="stat-card-icon icon-orange"><i class="fas fa-unlock"></i></div>
        </div>
        <div class="stat-card-number" data-target="<?= (int)($total_anggota_bebas_pustaka ?? 0) ?>">0</div>
        <div class="stat-card-trend">
          <span class="trend-desc">anggota bebas pustaka</span>
        </div>
      </div>
    </div>

    <!-- Section: Koleksi & Sirkulasi -->
    <div class="fm-section-head" style="margin-top:8px">
      <h3>Koleksi &amp; Sirkulasi</h3>
      <a href="<?= base_url('sirkulasi-peminjaman') ?>">Buka Sirkulasi &rarr;</a>
    </div>

    <div class="stats-grid">
      <div class="stat-card" data-href="<?= base_url('anggota') ?>">
        <div class="stat-card-top">
          <h3 class="stat-card-title">Total Anggota</h3>
          <div class="stat-card-icon icon-blue"><i class="fas fa-users"></i></div>
        </div>
        <div class="stat-card-number" data-target="<?= (int)($total_anggota ?? 0) ?>">0</div>
        <div class="stat-card-trend"><span class="trend-desc">terdaftar di <?= esc($nama_perpustakaan ?: 'perpustakaan') ?></span></div>
      </div>

      <div class="stat-card" data-href="<?= base_url('katalog') ?>">
        <div class="stat-card-top">
          <h3 class="stat-card-title">Total Katalog</h3>
          <div class="stat-card-icon icon-purple"><i class="fas fa-book"></i></div>
        </div>
        <div class="stat-card-number" data-target="<?= (int)($total_katalog ?? 0) ?>">0</div>
        <div class="stat-card-trend"><span class="trend-desc">judul teratalog</span></div>
      </div>

      <div class="stat-card" data-href="<?= base_url('eksemplar') ?>">
        <div class="stat-card-top">
          <h3 class="stat-card-title">Total Eksemplar</h3>
          <div class="stat-card-icon icon-orange"><i class="fas fa-layer-group"></i></div>
        </div>
        <div class="stat-card-number" data-target="<?= (int)($total_koleksi ?? 0) ?>">0</div>
        <div class="stat-card-trend">
          <span class="trend-desc">Katalog: <?= number_format((int)($total_katalog ?? 0), 0, ',', '.') ?></span>
        </div>
      </div>

      <div class="stat-card" data-href="<?= base_url('sirkulasi-peminjaman') ?>">
        <div class="stat-card-top">
          <h3 class="stat-card-title">Total Peminjaman</h3>
          <div class="stat-card-icon icon-green"><i class="fas fa-handshake"></i></div>
        </div>
        <div class="stat-card-number" data-target="<?= (int)($total_peminjaman ?? 0) ?>">0</div>
        <div class="stat-card-trend"><span class="trend-desc">seluruh riwayat</span></div>
      </div>
    </div>

    <!-- Charts Grid -->
    <div class="bottom-grid-2" style="margin-top:24px">
      <div class="bottom-card">
        <div class="bottom-card-header">
          <h3 class="bottom-card-title">Statistik Peminjaman</h3>
          <select class="period-select" disabled>
            <option>Semua</option>
          </select>
        </div>
        <p class="bottom-card-desc">Rekap jumlah peminjaman berdasarkan kategori.</p>
        <div id="chart-peminjaman" class="chart-container"></div>
      </div>

      <div class="bottom-card">
        <div class="bottom-card-header">
          <h3 class="bottom-card-title">Kunjungan Perpustakaan</h3>
        </div>
        <p class="bottom-card-desc">Jumlah kunjungan orang. Rombongan dihitung dari total peserta.</p>
        <div id="chart-kunjungan" class="chart-container">
          <div class="donut-center">
            <span class="donut-center-total"><?= number_format((int)($total_anggota_guest ?? 0) + (int)($total_nonanggota_guest ?? 0), 0, ',', '.') ?></span>
            <span class="donut-center-label">Total</span>
          </div>
        </div>
      </div>
    </div>

  </div>
</div>
<?= $this->endSection('page') ?>

<?= $this->section('script') ?>
<script src="<?= base_url('assets/vendors/chartjs/Chart.min.js') ?>"></script>
<script>
(function () {
  var BLUE = '#3b82f6', SLATE = '#94a3b8', TEAL = '#14b8a6';
  Chart.defaults.global.defaultFontFamily = "'Open Sans', system-ui, sans-serif";
  Chart.defaults.global.defaultFontSize = 12;
  Chart.defaults.global.defaultFontColor = '#6b7280';

  var commonOptions = {
    responsive: true,
    maintainAspectRatio: false,
    legend: { display: true, position: 'top', labels: { boxWidth: 12, padding: 16, fontSize: 12 } },
    scales: {
      xAxes: [{ gridLines: { display: false, drawBorder: false } }],
      yAxes: [{ ticks: { beginAtZero: true, precision: 0 }, gridLines: { color: 'rgba(0,0,0,.06)', drawBorder: false } }]
    }
  };

var peminjaman = document.getElementById('chart-peminjaman');
  if (peminjaman) {
    var canvasP = document.createElement('canvas');
    peminjaman.appendChild(canvasP);
    new Chart(canvasP.getContext('2d'), {
      type: 'bar',
      data: {
        labels: ['Anggota', 'Nonanggota', 'Bebas Pustaka'],
        datasets: [{
          label: 'Peminjaman',
          data: [
            <?= (int)($total_anggota_guest ?? 0) ?>,
            <?= (int)($total_nonanggota_guest ?? 0) ?>,
            <?= (int)($total_anggota_bebas_pustaka ?? 0) ?>
          ],
          backgroundColor: [BLUE, SLATE, TEAL],
          borderWidth: 0,
          barPercentage: .6
        }]
      },
      options: commonOptions
    });
  }

  var kunjungan = document.getElementById('chart-kunjungan');
  if (kunjungan) {
    var canvasK = document.createElement('canvas');
    kunjungan.appendChild(canvasK);
    new Chart(canvasK.getContext('2d'), {
      type: 'doughnut',
      data: {
        labels: ['Anggota', 'Nonanggota'],
        datasets: [{
          data: [<?= (int)($total_anggota_guest ?? 0) ?>, <?= (int)($total_nonanggota_guest ?? 0) ?>],
          backgroundColor: [BLUE, SLATE],
          borderWidth: 0
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        cutoutPercentage: 68,
        legend: { position: 'bottom', labels: { boxWidth: 12, padding: 16, fontSize: 12 } }
      }
    });
  }
})();

// Number counter
(function () {
  function animate(counter) {
    var target = parseInt(counter.getAttribute('data-target')) || 0;
    if (!target) { counter.textContent = '0'; return; }
    var step = target / 60, current = 0;
    var timer = setInterval(function () {
      current += step;
      if (current >= target) { current = target; clearInterval(timer); }
      counter.textContent = Math.floor(current).toLocaleString('id-ID');
    }, 20);
  }
  document.addEventListener('DOMContentLoaded', function () {
    var counters = document.querySelectorAll('.stat-card-number');
    Array.prototype.forEach.call(counters, function (c) {
      var box = c.getBoundingClientRect();
      if (box.top < window.innerHeight && box.bottom > 0) {
        animate(c);
      } else {
        c.textContent = Number(c.getAttribute('data-target') || 0).toLocaleString('id-ID');
      }
    });
    if (!('IntersectionObserver' in window)) return;
    var obs = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) return;
        if (entry.target.textContent === '0') animate(entry.target);
        obs.unobserve(entry.target);
      });
    }, { threshold: .4 });
    Array.prototype.forEach.call(counters, function (c) { obs.observe(c); });
  });
})();

// Card navigation
document.addEventListener('DOMContentLoaded', function () {
  Array.prototype.forEach.call(document.querySelectorAll('.stat-card[data-href]'), function (card) {
    card.addEventListener('click', function (e) {
      if (e.target.closest('a, button, select')) return;
      window.location.href = this.getAttribute('data-href');
    });
  });
});
</script>

<?= $this->endSection('script') ?>
