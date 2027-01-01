<?= $this->extend('App\Views\layout\opac\layout'); ?>

<?php
$byYear = $by_year ?? [];
$byLanguage = $by_language ?? [];
$byPublisher = $by_publisher ?? [];
$totalCatalogs = $total_catalogs ?? 0;

$years = [];
foreach ($byYear as $row) { $years[(string) $row->PublishYear] = (int) $row->total; }
ksort($years);
$yearList = array_keys($years);

$yearArr = array_slice($byYear ?? [], 0, 10);
$reversedYear = array_reverse($yearArr);

$chartYearLabels = array_map(function ($r) { return $r->PublishYear; }, $reversedYear);
$chartYearData   = array_map(function ($r) { return (int) $r->total; }, $reversedYear);

$langArr = array_slice($byLanguage ?? [], 0, 10);
$chartLangLabels = array_map(function ($r) { return $r->Languages; }, $langArr);
$chartLangData   = array_map(function ($r) { return (int) $r->total; }, $langArr);

$mainLanguage = $byLanguage[0]->Languages ?? '-';
$mainLanguageCount = isset($byLanguage[0]) ? (int) $byLanguage[0]->total : 0;

$minYear = !empty($yearList) ? $yearList[0] : '-';
$maxYear = !empty($yearList) ? $yearList[count($yearList) - 1] : '-';
$yearRange = ($minYear === '-' || $maxYear === '-' || $minYear === $maxYear) ? ($minYear === '-' ? '-' : $minYear) : $minYear . ' - ' . $maxYear;
$avgPerYear = !empty($yearList) ? (int) round($totalCatalogs / count($yearList)) : 0;
$topYear = $byYear[0]->PublishYear ?? '-';
$topYearCount = isset($byYear[0]) ? (int) $byYear[0]->total : 0;

$recent = array_slice($yearArr, 0, 5);
$older  = array_slice($byYear ?? [], 5, 5);
$recentSum = array_sum(array_map(function ($r) { return (int) $r->total; }, $recent));
$olderSum  = array_sum(array_map(function ($r) { return (int) $r->total; }, $older));
if ($olderSum > 0) {
    $trend = round((($recentSum - $olderSum) / $olderSum) * 100, 1);
    $trendLabel = ($trend >= 0 ? '+' : '') . number_format($trend, 1, ',', '.') . '%';
    $trendNote = $trend >= 0 ? 'Naik dibanding 5 thn sblmnya' : 'Turun dibanding 5 thn sblmnya';
} else {
    $trendLabel = '-';
    $trendNote = 'Data 5 tahun sebelumnya belum tersedia';
}

$maxPublisher = 0;
foreach ($byPublisher as $p) { $maxPublisher = max($maxPublisher, (int) $p->total); }

$langPercent = $totalCatalogs > 0 ? number_format(($mainLanguageCount / $totalCatalogs) * 100, 1, ',', '.') : '0';
?>

<?= $this->section('content') ?>
<div class="catalog-statistics-page">
    <div class="catalog-statistics-shell">

        <header class="statistics-page-header">
            <a href="<?= base_url('home') ?>" class="statistics-back" aria-label="Kembali ke beranda"><i data-lucide="arrow-left"></i></a>
            <div class="statistics-heading-icon" aria-hidden="true"><i data-lucide="chart-no-axes-column-increasing"></i></div>
            <div class="statistics-heading">
                <h1>Statistik Katalog</h1>
                <p>Ringkasan jumlah dan sebaran koleksi perpustakaan.</p>
            </div>
            <button type="button" class="statistics-print no-print" onclick="window.print()"><i data-lucide="printer"></i><span>Cetak</span></button>
        </header>

        <nav class="opac-statistics-nav no-print" aria-label="Jenis statistik">
            <a href="<?= base_url('opac/statistics') ?>" class="active" aria-current="page"><i data-lucide="book-open" aria-hidden="true"></i>Katalog</a>
            <a href="<?= base_url('opac/statistics_anggota') ?>"><i data-lucide="users-round" aria-hidden="true"></i>Anggota</a>
            <a href="<?= base_url('opac/statistics_kunjungan') ?>"><i data-lucide="footprints" aria-hidden="true"></i>Kunjungan</a>
            <a href="<?= base_url('opac/statistics_web_visitor') ?>"><i data-lucide="monitor-smartphone" aria-hidden="true"></i>Visitor Web</a>
        </nav>

        <section class="statistics-kpi-list" aria-label="Ringkasan statistik katalog">
            <article class="statistics-kpi-card">
                <span class="statistics-kpi-icon"><i data-lucide="book-open"></i></span>
                <div><span class="statistics-kpi-label">Total Katalog</span><strong><?= number_format($totalCatalogs) ?></strong><small>Koleksi terdaftar</small></div>
            </article>
            <article class="statistics-kpi-card">
                <span class="statistics-kpi-icon <?= ($trendLabel !== '-' && $trend < 0) ? 'statistics-kpi-icon--trend-down' : '' ?>"><i data-lucide="trending-down"></i></span>
                <div><span class="statistics-kpi-label">Tren (5 Tahun)</span><strong><?= esc($trendLabel) ?></strong><small><?= esc($trendNote) ?></small></div>
            </article>
            <article class="statistics-kpi-card">
                <span class="statistics-kpi-icon"><i data-lucide="languages"></i></span>
                <div><span class="statistics-kpi-label">Jumlah Bahasa</span><strong><?= count($byLanguage) ?></strong><small>Bahasa terindeks</small></div>
            </article>
            <article class="statistics-kpi-card">
                <span class="statistics-kpi-icon"><i data-lucide="building-2"></i></span>
                <div><span class="statistics-kpi-label">Penerbit Utama</span><strong><?= count($byPublisher) ?></strong><small>Ditampilkan dalam peringkat</small></div>
            </article>
        </section>

        <div class="statistics-section-title">Statistik Cepat</div>
        <section class="statistics-kpi-list" aria-label="Statistik Cepat">
            <article class="statistics-kpi-card">
                <span class="statistics-kpi-icon"><i data-lucide="quote"></i></span>
                <div><span class="statistics-kpi-label">Bahasa Utama</span><strong><?= esc($mainLanguage) ?></strong><small>Koleksi terbanyak</small></div>
            </article>
            <article class="statistics-kpi-card">
                <span class="statistics-kpi-icon"><i data-lucide="calendar-range"></i></span>
                <div><span class="statistics-kpi-label">Rentang Tahun</span><strong><?= esc($yearRange) ?></strong><small>Tahun penerbitan</small></div>
            </article>
            <article class="statistics-kpi-card">
                <span class="statistics-kpi-icon"><i data-lucide="bar-chart-horizontal"></i></span>
                <div><span class="statistics-kpi-label">Rata-rata / Tahun</span><strong><?= number_format($avgPerYear) ?></strong><small>Katalog rata-rata per tahun</small></div>
            </article>
            <article class="statistics-kpi-card">
                <span class="statistics-kpi-icon"><i data-lucide="calendar-check-2"></i></span>
                <div><span class="statistics-kpi-label">Tahun Terbanyak</span><strong><?= esc($topYear) ?></strong><small>Banyak koleksi diterbitkan</small></div>
            </article>
        </section>

        <section class="statistics-chart-grid" aria-label="Grafik statistik katalog">
            <article class="statistics-panel statistics-panel-wide">
                <header class="statistics-panel-header">
                    <div>
                        <span class="statistics-panel-icon"><i data-lucide="chart-line"></i></span>
                        <div><h2>Koleksi per Tahun Terbit</h2><p>Sepuluh tahun terbit terbaru dalam data katalog.</p></div>
                    </div>
                    <button type="button" class="statistics-icon-button no-print" onclick="downloadRawData('year')" aria-label="Unduh data tahun dalam format JSON" title="Unduh JSON"><i data-lucide="download"></i></button>
                </header>
                <div class="statistics-chart statistics-chart-line"><canvas id="yearChart" aria-label="Grafik koleksi berdasarkan tahun terbit"></canvas></div>
            </article>
            <article class="statistics-panel">
                <header class="statistics-panel-header">
                    <div>
                        <span class="statistics-panel-icon"><i data-lucide="chart-pie"></i></span>
                        <div><h2>Bahasa Koleksi</h2><p>Proporsi bahasa yang tercatat.</p></div>
                    </div>
                    <button type="button" class="statistics-icon-button no-print" onclick="downloadRawData('language')" aria-label="Unduh data bahasa dalam format JSON" title="Unduh JSON"><i data-lucide="download"></i></button>
                </header>
                <div class="statistics-chart statistics-chart-doughnut"><canvas id="languageChart" aria-label="Grafik proporsi bahasa koleksi"></canvas></div>
            </article>
        </section>

        <section class="statistics-detail-grid">
            <article class="statistics-panel">
                <header class="statistics-panel-header">
                    <div>
                        <span class="statistics-panel-icon"><i data-lucide="trophy"></i></span>
                        <div><h2>10 Penerbit Teratas</h2><p>Penerbit dengan koleksi terbanyak.</p></div>
                    </div>
                </header>
                <div class="statistics-panel-body">
                    <?php if (!empty($byPublisher)): ?>
                        <ol class="publisher-list">
                            <?php foreach ($byPublisher as $i => $p): ?>
                                <li class="publisher-item">
                                    <span class="publisher-rank"><?= $i + 1 ?></span>
                                    <div class="publisher-data">
                                        <div class="publisher-meta">
                                            <span title="<?= esc($p->Publisher) ?>"><?= esc($p->Publisher) ?></span>
                                            <strong><?= (int) $p->total ?> buku</strong>
                                        </div>
                                        <progress class="publisher-progress" value="<?= (int) $p->total ?>" max="<?= max($maxPublisher, 1) ?>"><?= $maxPublisher > 0 ? round(((int) $p->total / $maxPublisher) * 100, 1) : 0 ?>%</progress>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        </ol>
                    <?php else: ?>
                        <div class="opac-empty"><span><i data-lucide="building-2"></i></span><h3>Belum ada data penerbit</h3></div>
                    <?php endif; ?>
                </div>
            </article>

            <div class="statistics-side-column">
                <article class="statistics-panel statistics-summary-panel">
                    <header class="statistics-panel-header">
                        <div>
                            <span class="statistics-panel-icon"><i data-lucide="clipboard-list"></i></span>
                            <div><h2>Ringkasan Data</h2><p>Temuan berdasarkan data yang tersedia.</p></div>
                        </div>
                    </header>
                    <div class="statistics-panel-body">
                        <ul class="statistics-summary-list">
                            <li><i data-lucide="calendar-check"></i><span>Tahun terbit terbaru dalam ringkasan adalah <strong><?= esc($topYear) ?></strong>, dengan <?= $topYearCount ?> koleksi.</span></li>
                            <li><i data-lucide="languages"></i><span>Bahasa terbanyak adalah <strong><?= esc($mainLanguage) ?></strong>, sebesar <?= $langPercent ?>% dari katalog.</span></li>
                        </ul>
                    </div>
                </article>
                <article class="statistics-panel statistics-export-panel no-print">
                    <header class="statistics-panel-header">
                        <div>
                            <span class="statistics-panel-icon"><i data-lucide="download"></i></span>
                            <div><h2>Ekspor Data</h2><p>Unduh data katalog untuk pengolahan lanjutan.</p></div>
                        </div>
                    </header>
                    <div class="statistics-export-actions">
                        <button type="button" class="statistics-export-button" onclick="exportStatistics('excel')"><i data-lucide="file-spreadsheet"></i><span>Excel</span></button>
                        <button type="button" class="statistics-export-button" onclick="exportStatistics('csv')"><i data-lucide="file-text"></i><span>CSV</span></button>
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
var YEAR_RAW = <?= json_encode($yearArr) ?>;
var LANGUAGE_RAW = <?= json_encode($langArr) ?>;

function showStatisticsToast(message, type) {
    type = type || 'info';
    const toast = document.createElement('div');
    const text = document.createElement('span');
    const close = document.createElement('button');
    toast.className = 'statistics-toast statistics-toast--' + type;
    toast.setAttribute('role', 'status');
    text.textContent = message;
    close.type = 'button';
    close.className = 'statistics-toast-close';
    close.setAttribute('aria-label', 'Tutup notifikasi');
    close.textContent = '\u00d7';
    close.addEventListener('click', function () { toast.remove(); });
    toast.append(text, close);
    document.body.appendChild(toast);
    window.setTimeout(function () { toast.remove(); }, 3500);
}

function exportStatistics(format) {
    const params = new URLSearchParams({ export: 'statistics', format: format });
    window.open('<?= base_url('opac/export') ?>?' + params.toString(), '_blank');
    showStatisticsToast('Ekspor ' + format.toUpperCase() + ' dimulai.', 'success');
}

function downloadRawData(type) {
    let data = [];
    let filename = 'statistik_katalog.json';
    if (type === 'year') {
        data = YEAR_RAW;
        filename = 'statistik_katalog_tahun.json';
    } else if (type === 'language') {
        data = LANGUAGE_RAW;
        filename = 'statistik_katalog_bahasa.json';
    }
    const blobUrl = URL.createObjectURL(new Blob([JSON.stringify(data, null, 2)], { type: 'application/json' }));
    const link = document.createElement('a');
    link.href = blobUrl;
    link.download = filename;
    document.body.appendChild(link);
    link.click();
    link.remove();
    URL.revokeObjectURL(blobUrl);
    showStatisticsToast(filename + ' berhasil diunduh.', 'success');
}

document.addEventListener('DOMContentLoaded', function () {
    const yearRaw = YEAR_RAW;
    const languageRaw = LANGUAGE_RAW;
    const yearCanvas = document.getElementById('yearChart');
    const languageCanvas = document.getElementById('languageChart');

    if (yearCanvas && yearRaw.length > 0) {
        const years = yearRaw.slice().reverse();
        new Chart(yearCanvas, {
            type: 'line',
            data: {
                labels: years.map(function (item) { return item.PublishYear; }),
                datasets: [{
                    label: 'Jumlah koleksi',
                    data: years.map(function (item) { return item.total; }),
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

    if (languageCanvas && languageRaw.length > 0) {
        new Chart(languageCanvas, {
            type: 'doughnut',
            data: {
                labels: languageRaw.map(function (item) { return item.Languages; }),
                datasets: [{
                    data: languageRaw.map(function (item) { return item.total; }),
                    backgroundColor: ['#9a3412', '#0d47a1', '#1565c0', '#1565c0', '#a3e635', '#90caf9', '#d9f99d', '#bbdefb'],
                    borderColor: '#ffffff',
                    borderWidth: 2,
                    hoverBorderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutoutPercentage: 66,
                legend: {
                    position: 'bottom',
                    labels: { boxWidth: 10, padding: 14, fontSize: 11, fontColor: '#52687e' }
                }
            }
        });
    }
});
</script>
<?= $this->endSection() ?>