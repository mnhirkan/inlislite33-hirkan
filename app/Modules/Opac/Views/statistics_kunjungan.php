<?= $this->extend('App\Views\layout\opac\layout'); ?>

<?= $this->section('content') ?>
<div class="catalog-statistics-page">
    <div class="catalog-statistics-shell">

        <?php
        $monthList = is_array($by_month ?? null) ? $by_month : [];
        $genderList = is_array($by_gender ?? null) ? $by_gender : [];
        $eduList = is_array($by_education ?? null) ? $by_education : [];
        $jobList = is_array($by_job ?? null) ? $by_job : [];
        $purposeList = is_array($by_purpose ?? null) ? $by_purpose : [];
        $monthLabels = array_map(fn($r) => $r->month_name, $monthList);
        $monthTotals = array_map(fn($r) => (int) $r->total, $monthList);
        $genderLabels = array_map(fn($r) => $r->gender, $genderList);
        $genderTotals = array_map(fn($r) => (int) $r->total, $genderList);
        $maxEdu = !empty($eduList) ? max(array_map(fn($r) => (int) $r->total, $eduList)) : 1;
        $maxJob = !empty($jobList) ? max(array_map(fn($r) => (int) $r->total, $jobList)) : 1;
        $maxPurpose = !empty($purposeList) ? max(array_map(fn($r) => (int) $r->total, $purposeList)) : 1;
        $totalK = (int) ($total_kunjungan ?? 0);
        $anggotaK = (int) ($anggota_kunjungan ?? 0);
        $anggotaPct = $totalK > 0 ? round(($anggotaK / $totalK) * 100, 1) : 0;
        ?>

        <header class="statistics-page-header">
            <a href="<?= base_url('home') ?>" class="statistics-back" aria-label="Kembali ke beranda"><i data-lucide="arrow-left"></i></a>
            <div class="statistics-heading-icon" aria-hidden="true"><i data-lucide="chart-no-axes-column-increasing"></i></div>
            <div class="statistics-heading">
                <h1>Statistik Kunjungan</h1>
                <p>Ringkasan kunjungan pengunjung perpustakaan.</p>
            </div>
            <button type="button" class="statistics-print no-print" onclick="window.print()"><i data-lucide="printer"></i><span>Cetak</span></button>
        </header>

        <nav class="opac-statistics-nav no-print" aria-label="Jenis statistik">
            <a href="<?= base_url('opac/statistics') ?>"><i data-lucide="book-open" aria-hidden="true"></i>Katalog</a>
            <a href="<?= base_url('opac/statistics_anggota') ?>"><i data-lucide="users-round" aria-hidden="true"></i>Anggota</a>
            <a href="<?= base_url('opac/statistics_kunjungan') ?>" class="active" aria-current="page"><i data-lucide="footprints" aria-hidden="true"></i>Kunjungan</a>
            <a href="<?= base_url('opac/statistics_web_visitor') ?>"><i data-lucide="monitor-smartphone" aria-hidden="true"></i>Visitor Web</a>
        </nav>

        <section class="statistics-kpi-list" aria-label="Ringkasan statistik kunjungan">
            <article class="statistics-kpi-card">
                <span class="statistics-kpi-icon"><i data-lucide="person-standing"></i></span>
                <div><span class="statistics-kpi-label">Total Kunjungan</span><strong><?= number_format($totalK) ?></strong><small>Termasuk rombongan</small></div>
            </article>
            <article class="statistics-kpi-card">
                <span class="statistics-kpi-icon"><i data-lucide="calendar-check-2"></i></span>
                <div><span class="statistics-kpi-label">Kunjungan Hari Ini</span><strong><?= number_format($kunjungan_today ?? 0) ?></strong><small>Pengunjung tercatat</small></div>
            </article>
            <article class="statistics-kpi-card">
                <span class="statistics-kpi-icon"><i data-lucide="calendar-range"></i></span>
                <div><span class="statistics-kpi-label">Rata-rata / Hari</span><strong><?= esc($avg_per_day ?? 0) ?></strong><small>Kunjungan per hari</small></div>
            </article>
            <article class="statistics-kpi-card">
                <span class="statistics-kpi-icon"><i data-lucide="users-round"></i></span>
                <div><span class="statistics-kpi-label">Kunjungan Anggota</span><strong><?= $anggotaPct ?>%</strong><small><?= number_format($anggotaK) ?> orang</small></div>
            </article>
        </section>

        <div class="statistics-section-title">Statistik Cepat</div>
        <section class="statistics-kpi-list" aria-label="Statistik Cepat">
            <article class="statistics-kpi-card">
                <span class="statistics-kpi-icon"><i data-lucide="badge-check"></i></span>
                <div><span class="statistics-kpi-label">Kunjungan Anggota</span><strong><?= number_format($anggotaK) ?></strong><small>Terdaftar</small></div>
            </article>
            <article class="statistics-kpi-card">
                <span class="statistics-kpi-icon"><i data-lucide="user-round-x"></i></span>
                <div><span class="statistics-kpi-label">Non-Anggota</span><strong><?= number_format((int) ($non_anggota_kunjungan ?? 0)) ?></strong><small>Umum</small></div>
            </article>
            <article class="statistics-kpi-card">
                <span class="statistics-kpi-icon"><i data-lucide="telescope"></i></span>
                <div><span class="statistics-kpi-label">Tujuan Utama</span><strong><?= esc(!empty($purposeList) ? $purposeList[0]->purpose : 'Tidak Diketahui') ?></strong><small>Kunjungan terbanyak</small></div>
            </article>
            <article class="statistics-kpi-card">
                <span class="statistics-kpi-icon"><i data-lucide="venus-and-mars"></i></span>
                <div><span class="statistics-kpi-label">Gender Utama</span><strong><?= esc(!empty($genderList) ? $genderList[0]->gender : 'Tidak Diketahui') ?></strong><small>Pengunjung terbanyak</small></div>
            </article>
        </section>

        <section class="statistics-chart-grid" aria-label="Grafik statistik kunjungan">
            <article class="statistics-panel statistics-panel-wide">
                <header class="statistics-panel-header">
                    <div>
                        <span class="statistics-panel-icon"><i data-lucide="chart-line"></i></span>
                        <div><h2>Tren Kunjungan</h2><p>Jumlah kunjungan dalam 12 bulan terakhir.</p></div>
                    </div>
                </header>
                <div class="statistics-chart statistics-chart-line"><canvas id="visitTrendChart" aria-label="Grafik tren kunjungan"></canvas></div>
            </article>
            <article class="statistics-panel">
                <header class="statistics-panel-header">
                    <div>
                        <span class="statistics-panel-icon"><i data-lucide="chart-pie"></i></span>
                        <div><h2>Jenis Kelamin</h2><p>Proporsi pengunjung berdasarkan jenis kelamin.</p></div>
                    </div>
                </header>
                <div class="statistics-chart statistics-chart-doughnut"><canvas id="visitGenderChart" aria-label="Grafik proporsi jenis kelamin pengunjung"></canvas></div>
            </article>
        </section>

        <section class="statistics-detail-grid">
            <article class="statistics-panel">
                <header class="statistics-panel-header">
                    <div>
                        <span class="statistics-panel-icon"><i data-lucide="graduation-cap"></i></span>
                        <div><h2>Pendidikan Terakhir</h2><p>Pengunjung berdasarkan jenjang pendidikan.</p></div>
                    </div>
                </header>
                <div class="statistics-panel-body">
                    <?php if (!empty($eduList)): ?>
                        <ol class="publisher-list">
                            <?php foreach ($eduList as $r): ?>
                                <li class="publisher-item">
                                    <span class="publisher-rank"><?= (int) $r->total ?></span>
                                    <div class="publisher-data">
                                        <div class="publisher-meta">
                                            <span><?= esc($r->education_level) ?></span>
                                            <strong><?= (int) $r->total ?> orang</strong>
                                        </div>
                                        <progress class="publisher-progress" value="<?= (int) $r->total ?>" max="<?= $maxEdu ?>"><?= round(((int) $r->total / $maxEdu) * 100, 1) ?>%</progress>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        </ol>
                    <?php else: ?>
                        <div class="opac-empty"><span><i data-lucide="graduation-cap"></i></span><h3>Belum ada data pendidikan</h3></div>
                    <?php endif; ?>
                </div>
            </article>

            <article class="statistics-panel">
                <header class="statistics-panel-header">
                    <div>
                        <span class="statistics-panel-icon"><i data-lucide="briefcase-business"></i></span>
                        <div><h2>Pekerjaan</h2><p>Pengunjung berdasarkan pekerjaan/profesi.</p></div>
                    </div>
                </header>
                <div class="statistics-panel-body">
                    <?php if (!empty($jobList)): ?>
                        <ol class="publisher-list">
                            <?php foreach ($jobList as $r): ?>
                                <li class="publisher-item">
                                    <span class="publisher-rank"><?= (int) $r->total ?></span>
                                    <div class="publisher-data">
                                        <div class="publisher-meta">
                                            <span><?= esc($r->job_name) ?></span>
                                            <strong><?= (int) $r->total ?> orang</strong>
                                        </div>
                                        <progress class="publisher-progress" value="<?= (int) $r->total ?>" max="<?= $maxJob ?>"><?= round(((int) $r->total / $maxJob) * 100, 1) ?>%</progress>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        </ol>
                    <?php else: ?>
                        <div class="opac-empty"><span><i data-lucide="briefcase-business"></i></span><h3>Belum ada data pekerjaan</h3></div>
                    <?php endif; ?>
                </div>
            </article>

            <div class="statistics-side-column">
                <article class="statistics-panel">
                    <header class="statistics-panel-header">
                        <div>
                            <span class="statistics-panel-icon"><i data-lucide="telescope"></i></span>
                            <div><h2>Tujuan Kunjungan</h2><p>Alasan pengunjung datang ke perpustakaan.</p></div>
                        </div>
                    </header>
                    <div class="statistics-panel-body">
                        <?php if (!empty($purposeList)): ?>
                            <ol class="publisher-list">
                                <?php foreach ($purposeList as $r): ?>
                                    <li class="publisher-item">
                                        <span class="publisher-rank"><?= (int) $r->total ?></span>
                                        <div class="publisher-data">
                                            <div class="publisher-meta">
                                                <span><?= esc($r->purpose) ?></span>
                                                <strong><?= (int) $r->total ?></strong>
                                            </div>
                                            <progress class="publisher-progress" value="<?= (int) $r->total ?>" max="<?= $maxPurpose ?>"><?= round(((int) $r->total / $maxPurpose) * 100, 1) ?>%</progress>
                                        </div>
                                    </li>
                                <?php endforeach; ?>
                            </ol>
                        <?php else: ?>
                            <div class="opac-empty"><span><i data-lucide="telescope"></i></span><h3>Belum ada data tujuan</h3></div>
                        <?php endif; ?>
                    </div>
                </article>
                <article class="statistics-panel statistics-summary-panel">
                    <header class="statistics-panel-header">
                        <div>
                            <span class="statistics-panel-icon"><i data-lucide="clipboard-list"></i></span>
                            <div><h2>Ringkasan Data</h2><p>Temuan berdasarkan data buku tamu.</p></div>
                        </div>
                    </header>
                    <div class="statistics-panel-body">
                        <ul class="statistics-summary-list">
                            <li><i data-lucide="person-standing"></i><span>Total <strong><?= number_format($totalK) ?></strong> kunjungan tercatat.</span></li>
                            <li><i data-lucide="badge-check"></i><span>Sebanyak <strong><?= $anggotaPct ?>%</strong> kunjungan berasal dari anggota.</span></li>
                            <li><i data-lucide="telescope"></i><span>Tujuan terbanyak adalah <strong><?= esc(!empty($purposeList) ? $purposeList[0]->purpose : 'Tidak Diketahui') ?></strong>.</span></li>
                        </ul>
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
var MONTH_LABELS = <?= json_encode($monthLabels, JSON_UNESCAPED_UNICODE) ?>;
var MONTH_TOTALS = <?= json_encode($monthTotals) ?>;
var GENDER_LABELS = <?= json_encode($genderLabels, JSON_UNESCAPED_UNICODE) ?>;
var GENDER_TOTALS = <?= json_encode($genderTotals) ?>;

function exportKunjunganCSV() {
    let csv = '\uFEFFBulan,Total Kunjungan\n';
    for (let i = 0; i < MONTH_LABELS.length; i++) {
        csv += '"' + MONTH_LABELS[i].replace(/"/g, '""') + '",' + MONTH_TOTALS[i] + '\n';
    }
    const blobUrl = URL.createObjectURL(new Blob([csv], { type: 'text/csv;charset=utf-8' }));
    const link = document.createElement('a');
    link.href = blobUrl;
    link.download = 'statistik_kunjungan.csv';
    document.body.appendChild(link);
    link.click();
    link.remove();
    URL.revokeObjectURL(blobUrl);
}

document.addEventListener('DOMContentLoaded', function () {
    const trend = document.getElementById('visitTrendChart');
    const gender = document.getElementById('visitGenderChart');

    if (trend && MONTH_LABELS.length > 0) {
        new Chart(trend, {
            type: 'line',
            data: {
                labels: MONTH_LABELS,
                datasets: [{
                    label: 'Jumlah kunjungan',
                    data: MONTH_TOTALS,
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

    if (gender && GENDER_LABELS.length > 0) {
        new Chart(gender, {
            type: 'doughnut',
            data: {
                labels: GENDER_LABELS,
                datasets: [{
                    data: GENDER_TOTALS,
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