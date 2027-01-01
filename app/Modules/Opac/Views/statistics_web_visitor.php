<?= $this->extend('App\Views\layout\opac\layout'); ?>

<?= $this->section('content') ?>
<div class="catalog-statistics-page">
    <div class="catalog-statistics-shell">

        <?php
        $dateList = is_array($by_date ?? null) ? $by_date : [];
        $dateLabels = array_map(fn($r) => (string) $r->tgl, $dateList);
        $dateTotals = array_map(fn($r) => (int) $r->total, $dateList);
        $hourList = is_array($by_hour ?? null) ? $by_hour : [];
        $hourTotals = array_fill(0, 24, 0);
        foreach ($hourList as $r) { $h = (int) $r->jam; if ($h >= 0 && $h <= 23) { $hourTotals[$h] = (int) $r->total; } }
        $hourLabels = range(0, 23);
        $cityList = is_array($by_city ?? null) ? $by_city : [];
        $countryList = is_array($by_country ?? null) ? $by_country : [];
        $maxCity = !empty($cityList) ? max(array_map(fn($r) => (int) $r->total, $cityList)) : 1;
        $maxCountry = !empty($countryList) ? max(array_map(fn($r) => (int) $r->total, $countryList)) : 1;
        $dayTotals = array_map(fn($r) => (int) $r->total, $dateList);
        $topDate = '-';
        if (!empty($dateList)) {
            $maxDay = max($dayTotals);
            $maxDayIdx = array_search($maxDay, $dayTotals);
            if ($maxDayIdx !== false) { $topDate = date('d M', strtotime((string) $dateList[$maxDayIdx]->tgl)); }
        }
        $busiestHour = '-';
        $maxHourTotals = max($hourTotals);
        if ($maxHourTotals > 0) {
            $busiestHourIdx = array_search($maxHourTotals, $hourTotals);
            if ($busiestHourIdx !== false) { $busiestHour = $busiestHourIdx . ':00'; }
        }
        ?>

        <header class="statistics-page-header">
            <a href="<?= base_url('home') ?>" class="statistics-back" aria-label="Kembali ke beranda"><i data-lucide="arrow-left"></i></a>
            <div class="statistics-heading-icon" aria-hidden="true"><i data-lucide="chart-no-axes-column-increasing"></i></div>
            <div class="statistics-heading">
                <h1>Statistik Visitor Web</h1>
                <p>Ringkasan statistik kunjungan ke website perpustakaan.</p>
            </div>
            <button type="button" class="statistics-print no-print" onclick="window.print()"><i data-lucide="printer"></i><span>Cetak</span></button>
        </header>

        <nav class="opac-statistics-nav no-print" aria-label="Jenis statistik">
            <a href="<?= base_url('opac/statistics') ?>"><i data-lucide="book-open" aria-hidden="true"></i>Katalog</a>
            <a href="<?= base_url('opac/statistics_anggota') ?>"><i data-lucide="users-round" aria-hidden="true"></i>Anggota</a>
            <a href="<?= base_url('opac/statistics_kunjungan') ?>"><i data-lucide="footprints" aria-hidden="true"></i>Kunjungan</a>
            <a href="<?= base_url('opac/statistics_web_visitor') ?>" class="active" aria-current="page"><i data-lucide="monitor-smartphone" aria-hidden="true"></i>Visitor Web</a>
        </nav>

        <section class="statistics-kpi-list" aria-label="Ringkasan statistik visitor web">
            <article class="statistics-kpi-card">
                <span class="statistics-kpi-icon"><i data-lucide="mouse-pointer-click"></i></span>
                <div><span class="statistics-kpi-label">Total Hits</span><strong><?= number_format((int) ($total_hits ?? 0)) ?></strong><small>Kunjungan ke web</small></div>
            </article>
            <article class="statistics-kpi-card">
                <span class="statistics-kpi-icon"><i data-lucide="monitor-check"></i></span>
                <div><span class="statistics-kpi-label">Hits Hari Ini</span><strong><?= number_format((int) ($today_hits ?? 0)) ?></strong><small>Kunjungan web hari ini</small></div>
            </article>
            <article class="statistics-kpi-card">
                <span class="statistics-kpi-icon"><i data-lucide="fingerprint"></i></span>
                <div><span class="statistics-kpi-label">IP Unik</span><strong><?= number_format((int) ($unique_ips ?? 0)) ?></strong><small>Pengunjung berbeda</small></div>
            </article>
            <article class="statistics-kpi-card">
                <span class="statistics-kpi-icon"><i data-lucide="calendar-range"></i></span>
                <div><span class="statistics-kpi-label">Rata-rata / Hari</span><strong><?= esc($avg_per_day ?? 0) ?></strong><small>Hits per hari</small></div>
            </article>
        </section>

        <div class="statistics-section-title">Statistik Cepat</div>
        <section class="statistics-kpi-list" aria-label="Statistik Cepat">
            <article class="statistics-kpi-card">
                <span class="statistics-kpi-icon"><i data-lucide="map-pin"></i></span>
                <div><span class="statistics-kpi-label">Kota Teratas</span><strong><?= esc(!empty($cityList) ? $cityList[0]->city : 'Tidak Diketahui') ?></strong><small>Lokasi terbanyak</small></div>
            </article>
            <article class="statistics-kpi-card">
                <span class="statistics-kpi-icon"><i data-lucide="globe-2"></i></span>
                <div><span class="statistics-kpi-label">Negara Teratas</span><strong><?= esc(!empty($countryList) ? $countryList[0]->country : 'Tidak Diketahui') ?></strong><small>Asal pengunjung</small></div>
            </article>
            <article class="statistics-kpi-card">
                <span class="statistics-kpi-icon"><i data-lucide="clock-3"></i></span>
                <div><span class="statistics-kpi-label">Jam Sibuk</span><strong><?= esc($busiestHour) ?></strong><small>Hits terbanyak</small></div>
            </article>
            <article class="statistics-kpi-card">
                <span class="statistics-kpi-icon"><i data-lucide="calendar-days"></i></span>
                <div><span class="statistics-kpi-label">Hari Teramai</span><strong><?= esc($topDate) ?></strong><small>14 hari terakhir</small></div>
            </article>
        </section>

        <section class="statistics-chart-grid" aria-label="Grafik statistik visitor web">
            <article class="statistics-panel statistics-panel-wide">
                <header class="statistics-panel-header">
                    <div>
                        <span class="statistics-panel-icon"><i data-lucide="chart-line"></i></span>
                        <div><h2>Tren Kunjungan Web</h2><p>Jumlah hits website dalam 14 hari terakhir.</p></div>
                    </div>
                </header>
                <div class="statistics-chart statistics-chart-line"><canvas id="wvTrendChart" aria-label="Grafik tren kunjungan web"></canvas></div>
            </article>
            <article class="statistics-panel">
                <header class="statistics-panel-header">
                    <div>
                        <span class="statistics-panel-icon"><i data-lucide="chart-bar"></i></span>
                        <div><h2>Kunjungan per Jam</h2><p>Distribusi hits berdasarkan jam (WIB).</p></div>
                    </div>
                </header>
                <div class="statistics-chart statistics-chart-bar"><canvas id="wvHourlyChart" aria-label="Grafik kunjungan web per jam"></canvas></div>
            </article>
        </section>

        <section class="statistics-detail-grid">
            <article class="statistics-panel">
                <header class="statistics-panel-header">
                    <div>
                        <span class="statistics-panel-icon"><i data-lucide="map-pin"></i></span>
                        <div><h2>Kota Teratas</h2><p>Pengunjung web berdasarkan kota.</p></div>
                    </div>
                </header>
                <div class="statistics-panel-body">
                    <?php if (!empty($cityList)): ?>
                        <ol class="publisher-list">
                            <?php foreach ($cityList as $r): ?>
                                <li class="publisher-item">
                                    <span class="publisher-rank"><?= (int) $r->total ?></span>
                                    <div class="publisher-data">
                                        <div class="publisher-meta">
                                            <span><?= esc($r->city) ?></span>
                                            <strong><?= (int) $r->total ?> hits</strong>
                                        </div>
                                        <progress class="publisher-progress" value="<?= (int) $r->total ?>" max="<?= $maxCity ?>"><?= round(((int) $r->total / $maxCity) * 100, 1) ?>%</progress>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        </ol>
                    <?php else: ?>
                        <div class="opac-empty"><span><i data-lucide="map-pin"></i></span><h3>Belum ada data kota</h3></div>
                    <?php endif; ?>
                </div>
            </article>

            <article class="statistics-panel">
                <header class="statistics-panel-header">
                    <div>
                        <span class="statistics-panel-icon"><i data-lucide="globe-2"></i></span>
                        <div><h2>Negara Teratas</h2><p>Pengunjung web berdasarkan negara.</p></div>
                    </div>
                </header>
                <div class="statistics-panel-body">
                    <?php if (!empty($countryList)): ?>
                        <ol class="publisher-list">
                            <?php foreach ($countryList as $r): ?>
                                <li class="publisher-item">
                                    <span class="publisher-rank"><?= (int) $r->total ?></span>
                                    <div class="publisher-data">
                                        <div class="publisher-meta">
                                            <span><?= esc($r->country) ?></span>
                                            <strong><?= (int) $r->total ?> hits</strong>
                                        </div>
                                        <progress class="publisher-progress" value="<?= (int) $r->total ?>" max="<?= $maxCountry ?>"><?= round(((int) $r->total / $maxCountry) * 100, 1) ?>%</progress>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        </ol>
                    <?php else: ?>
                        <div class="opac-empty"><span><i data-lucide="globe-2"></i></span><h3>Belum ada data negara</h3></div>
                    <?php endif; ?>
                </div>
            </article>

            <div class="statistics-side-column">
                <article class="statistics-panel statistics-summary-panel">
                    <header class="statistics-panel-header">
                        <div>
                            <span class="statistics-panel-icon"><i data-lucide="clipboard-list"></i></span>
                            <div><h2>Ringkasan Data</h2><p>Temuan berdasarkan data pengunjung web.</p></div>
                        </div>
                    </header>
                    <div class="statistics-panel-body">
                        <ul class="statistics-summary-list">
                            <li><i data-lucide="mouse-pointer-click"></i><span>Total <strong><?= number_format((int) ($total_hits ?? 0)) ?></strong> hits tercatat di website.</span></li>
                            <li><i data-lucide="fingerprint"></i><span>Sebanyak <strong><?= number_format((int) ($unique_ips ?? 0)) ?></strong> alamat IP unik mengunjungi web.</span></li>
                            <li><i data-lucide="globe-2"></i><span>Pengunjung terbanyak berasal dari <strong><?= esc(!empty($countryList) ? $countryList[0]->country : 'Tidak Diketahui') ?></strong>.</span></li>
                        </ul>
                    </div>
                </article>
                <article class="statistics-panel statistics-export-panel no-print">
                    <header class="statistics-panel-header">
                        <div>
                            <span class="statistics-panel-icon"><i data-lucide="download"></i></span>
                            <div><h2>Ekspor Data</h2><p>Unduh data pengunjung web untuk pengolahan lanjutan.</p></div>
                        </div>
                    </header>
                    <div class="statistics-export-actions">
                        <button type="button" class="statistics-export-button" onclick="exportWebVisitorCSV()"><i data-lucide="file-spreadsheet"></i><span>CSV</span></button>
                    </div>
                </article>
            </div>
        </section>

    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script src="<?= base_url('assets/vendors/chartjs/Chart.min.js'); ?>"></script>
<script>
var DATE_LABELS = <?= json_encode($dateLabels) ?>;
var DATE_TOTALS = <?= json_encode($dateTotals) ?>;
var HOUR_LABELS = <?= json_encode($hourLabels) ?>;
var HOUR_TOTALS = <?= json_encode($hourTotals) ?>;

function exportWebVisitorCSV() {
    let csv = '\uFEFFTanggal,Total Hits\n';
    for (let i = 0; i < DATE_LABELS.length; i++) {
        csv += '"' + DATE_LABELS[i] + '",' + DATE_TOTALS[i] + '\n';
    }
    const blobUrl = URL.createObjectURL(new Blob([csv], { type: 'text/csv;charset=utf-8' }));
    const link = document.createElement('a');
    link.href = blobUrl;
    link.download = 'statistik_visitor_web.csv';
    document.body.appendChild(link);
    link.click();
    link.remove();
    URL.revokeObjectURL(blobUrl);
}

document.addEventListener('DOMContentLoaded', function () {
    const trend = document.getElementById('wvTrendChart');
    const hourly = document.getElementById('wvHourlyChart');

    if (trend && DATE_LABELS.length > 0) {
        new Chart(trend, {
            type: 'line',
            data: {
                labels: DATE_LABELS,
                datasets: [{
                    label: 'Hits',
                    data: DATE_TOTALS,
                    borderColor: '#1565c0',
                    backgroundColor: 'rgba(234, 88, 12, 0.08)',
                    borderWidth: 2,
                    fill: true,
                    lineTension: 0.25,
                    pointBackgroundColor: '#1565c0',
                    pointRadius: 3,
                    pointHoverRadius: 5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                legend: { display: false },
                scales: {
                    yAxes: [{ ticks: { beginAtZero: true, precision: 0 }, gridLines: { color: '#f3dfd0' } }],
                    xAxes: [{ gridLines: { display: false } }]
                }
            }
        });
    }

    if (hourly && HOUR_LABELS.length > 0) {
        new Chart(hourly, {
            type: 'bar',
            data: {
                labels: HOUR_LABELS.map(function (h) { return h + ':00'; }),
                datasets: [{
                    label: 'Hits',
                    data: HOUR_TOTALS,
                    backgroundColor: '#1565c0'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                legend: { display: false },
                scales: {
                    yAxes: [{ ticks: { beginAtZero: true, precision: 0 }, gridLines: { color: '#f3dfd0' } }],
                    xAxes: [{ gridLines: { display: false } }]
                }
            }
        });
    }
});
</script>
<?= $this->endSection() ?>