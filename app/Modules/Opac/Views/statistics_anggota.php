<?= $this->extend('App\Views\layout\opac\layout'); ?>

<?= $this->section('content') ?>
<div class="catalog-statistics-page">
    <div class="catalog-statistics-shell">

        <?php
        $monthAsc = array_reverse(is_array($by_month ?? null) ? $by_month : []);
        $monthLabels = array_map(fn($r) => esc($r->month_name), $monthAsc);
        $monthTotals = array_map(fn($r) => (int) $r->total, $monthAsc);
        $genderList = is_array($by_gender ?? null) ? $by_gender : [];
        $genderLabels = array_map(fn($r) => esc($r->gender), $genderList);
        $genderTotals = array_map(fn($r) => (int) $r->total, $genderList);
        $ageList = is_array($by_age_range ?? null) ? $by_age_range : [];
        $eduList = is_array($by_education ?? null) ? $by_education : [];
        $provList = is_array($by_province ?? null) ? $by_province : [];
        $maxAge = !empty($ageList) ? max(array_map(fn($r) => (int) $r->total, $ageList)) : 1;
        $maxEdu = !empty($eduList) ? max(array_map(fn($r) => (int) $r->total, $eduList)) : 1;
        $maxProv = !empty($provList) ? max(array_map(fn($r) => (int) $r->total, $provList)) : 1;
        $growth = round((float) ($growth_rate ?? 0), 1);
        $growthLabel = ($growth > 0 ? '+' : '') . number_format($growth, 1) . '%';
        $genderTop = !empty($genderList) ? $genderList[0]->gender : 'Tidak Diketahui';
        ?>

        <header class="statistics-page-header">
            <a href="<?= base_url('home') ?>" class="statistics-back" aria-label="Kembali ke beranda"><i data-lucide="arrow-left"></i></a>
            <div class="statistics-heading-icon" aria-hidden="true"><i data-lucide="chart-no-axes-column-increasing"></i></div>
            <div class="statistics-heading">
                <h1>Statistik Keanggotaan</h1>
                <p>Analisis dan statistik data anggota perpustakaan.</p>
            </div>
            <button type="button" class="statistics-print no-print" onclick="window.print()"><i data-lucide="printer"></i><span>Cetak</span></button>
        </header>

        <nav class="opac-statistics-nav no-print" aria-label="Jenis statistik">
            <a href="<?= base_url('opac/statistics') ?>"><i data-lucide="book-open" aria-hidden="true"></i>Katalog</a>
            <a href="<?= base_url('opac/statistics_anggota') ?>" class="active" aria-current="page"><i data-lucide="users-round" aria-hidden="true"></i>Anggota</a>
            <a href="<?= base_url('opac/statistics_kunjungan') ?>"><i data-lucide="footprints" aria-hidden="true"></i>Kunjungan</a>
            <a href="<?= base_url('opac/statistics_web_visitor') ?>"><i data-lucide="monitor-smartphone" aria-hidden="true"></i>Visitor Web</a>
        </nav>

        <section class="statistics-kpi-list" aria-label="Ringkasan statistik keanggotaan">
            <article class="statistics-kpi-card">
                <span class="statistics-kpi-icon"><i data-lucide="users"></i></span>
                <div><span class="statistics-kpi-label">Total Anggota</span><strong><?= number_format($total_members ?? 0) ?></strong><small>Anggota terdaftar</small></div>
            </article>
            <article class="statistics-kpi-card">
                <span class="statistics-kpi-icon"><i data-lucide="user-check"></i></span>
                <div><span class="statistics-kpi-label">Anggota Aktif</span><strong><?= number_format($active_members ?? 0) ?></strong><small>Keanggotaan aktif</small></div>
            </article>
            <article class="statistics-kpi-card">
                <span class="statistics-kpi-icon"><i data-lucide="user-plus"></i></span>
                <div><span class="statistics-kpi-label">Anggota Baru</span><strong><?= number_format($new_members_this_month ?? 0) ?></strong><small>Bulan ini</small></div>
            </article>
            <article class="statistics-kpi-card">
                <span class="statistics-kpi-icon <?= $growth < 0 ? 'statistics-kpi-icon--trend-down' : '' ?>"><i data-lucide="<?= $growth < 0 ? 'trending-down' : 'trending-up' ?>"></i></span>
                <div><span class="statistics-kpi-label">Pertumbuhan</span><strong><?= esc($growthLabel) ?></strong><small>Dibanding tahun lalu</small></div>
            </article>
        </section>

        <div class="statistics-section-title">Statistik Cepat</div>
        <section class="statistics-kpi-list" aria-label="Statistik Cepat">
            <article class="statistics-kpi-card">
                <span class="statistics-kpi-icon"><i data-lucide="cake"></i></span>
                <div><span class="statistics-kpi-label">Rata-rata Usia</span><strong><?= esc($avg_age ?? 0) ?></strong><small>Tahun</small></div>
            </article>
            <article class="statistics-kpi-card">
                <span class="statistics-kpi-icon"><i data-lucide="calendar-check-2"></i></span>
                <div><span class="statistics-kpi-label">Terdaftar Hari Ini</span><strong><?= number_format($today_registrations ?? 0) ?></strong><small>Anggota baru</small></div>
            </article>
            <article class="statistics-kpi-card">
                <span class="statistics-kpi-icon"><i data-lucide="venus-and-mars"></i></span>
                <div><span class="statistics-kpi-label">Kelompok Utama</span><strong><?= esc($genderTop) ?></strong><small>Jenis kelamin dominan</small></div>
            </article>
            <article class="statistics-kpi-card">
                <span class="statistics-kpi-icon"><i data-lucide="user-round"></i></span>
                <div><span class="statistics-kpi-label">Rentang Usia Utama</span><strong><?= esc(!empty($by_age_range) ? $by_age_range[0]->age_range : 'Tidak Diketahui') ?></strong><small>Kelompok terbanyak</small></div>
            </article>
        </section>

        <section class="statistics-chart-grid" aria-label="Grafik statistik keanggotaan">
            <article class="statistics-panel statistics-panel-wide">
                <header class="statistics-panel-header">
                    <div>
                        <span class="statistics-panel-icon"><i data-lucide="chart-line"></i></span>
                        <div><h2>Tren Pendaftaran</h2><p>Jumlah pendaftaran anggota dalam 12 bulan terakhir.</p></div>
                    </div>
                </header>
                <div class="statistics-chart statistics-chart-line"><canvas id="registrationChart" aria-label="Grafik tren pendaftaran anggota"></canvas></div>
            </article>
            <article class="statistics-panel">
                <header class="statistics-panel-header">
                    <div>
                        <span class="statistics-panel-icon"><i data-lucide="chart-pie"></i></span>
                        <div><h2>Jenis Kelamin</h2><p>Proporsi anggota berdasarkan jenis kelamin.</p></div>
                    </div>
                </header>
                <div class="statistics-chart statistics-chart-doughnut"><canvas id="genderChart" aria-label="Grafik proporsi anggota berdasarkan jenis kelamin"></canvas></div>
            </article>
        </section>

        <section class="statistics-detail-grid">
            <article class="statistics-panel">
                <header class="statistics-panel-header">
                    <div>
                        <span class="statistics-panel-icon"><i data-lucide="calendar-range"></i></span>
                        <div><h2>Rentang Usia</h2><p>Sebaran anggota berdasarkan kelompok usia.</p></div>
                    </div>
                </header>
                <div class="statistics-panel-body">
                    <?php if (!empty($by_age_range)): ?>
                        <ol class="publisher-list">
                            <?php foreach ($by_age_range as $r): ?>
                                <li class="publisher-item">
                                    <span class="publisher-rank"><?= (int) $r->total ?></span>
                                    <div class="publisher-data">
                                        <div class="publisher-meta">
                                            <span><?= esc($r->age_range) ?></span>
                                            <strong><?= (int) $r->total ?> anggota</strong>
                                        </div>
                                        <progress class="publisher-progress" value="<?= (int) $r->total ?>" max="<?= $maxAge ?>"><?= round(((int) $r->total / $maxAge) * 100, 1) ?>%</progress>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        </ol>
                    <?php else: ?>
                        <div class="opac-empty"><span><i data-lucide="calendar-range"></i></span><h3>Belum ada data usia</h3></div>
                    <?php endif; ?>
                </div>
            </article>

            <article class="statistics-panel">
                <header class="statistics-panel-header">
                    <div>
                        <span class="statistics-panel-icon"><i data-lucide="graduation-cap"></i></span>
                        <div><h2>Pendidikan</h2><p>Sebaran anggota berdasarkan jenjang pendidikan.</p></div>
                    </div>
                </header>
                <div class="statistics-panel-body">
                    <?php if (!empty($by_education)): ?>
                        <ol class="publisher-list">
                            <?php foreach ($by_education as $r): ?>
                                <li class="publisher-item">
                                    <span class="publisher-rank"><?= (int) $r->total ?></span>
                                    <div class="publisher-data">
                                        <div class="publisher-meta">
                                            <span><?= esc($r->education_level ?? 'Tidak Diketahui') ?></span>
                                            <strong><?= (int) $r->total ?> anggota</strong>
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

            <div class="statistics-side-column">
                <article class="statistics-panel">
                    <header class="statistics-panel-header">
                        <div>
                            <span class="statistics-panel-icon"><i data-lucide="map-pin"></i></span>
                            <div><h2>Sebaran Provinsi</h2><p>Asal anggota berdasarkan provinsi.</p></div>
                        </div>
                    </header>
                    <div class="statistics-panel-body">
                        <?php if (!empty($by_province)): ?>
                            <ol class="publisher-list">
                                <?php foreach ($by_province as $r): ?>
                                    <li class="publisher-item">
                                        <span class="publisher-rank"><?= (int) $r->total ?></span>
                                        <div class="publisher-data">
                                            <div class="publisher-meta">
                                                <span><?= esc($r->province) ?></span>
                                                <strong><?= (int) $r->total ?></strong>
                                            </div>
                                            <progress class="publisher-progress" value="<?= (int) $r->total ?>" max="<?= $maxProv ?>"><?= round(((int) $r->total / $maxProv) * 100, 1) ?>%</progress>
                                        </div>
                                    </li>
                                <?php endforeach; ?>
                            </ol>
                        <?php else: ?>
                            <div class="opac-empty"><span><i data-lucide="map-pin"></i></span><h3>Belum ada data provinsi</h3></div>
                        <?php endif; ?>
                    </div>
                </article>
                <article class="statistics-panel statistics-summary-panel">
                    <header class="statistics-panel-header">
                        <div>
                            <span class="statistics-panel-icon"><i data-lucide="clipboard-list"></i></span>
                            <div><h2>Ringkasan Data</h2><p>Temuan berdasarkan data yang tersedia.</p></div>
                        </div>
                    </header>
                    <div class="statistics-panel-body">
                        <ul class="statistics-summary-list">
                            <li><i data-lucide="users"></i><span>Total <strong><?= number_format($total_members ?? 0) ?></strong> anggota terdaftar, dengan <strong><?= number_format($active_members ?? 0) ?></strong> anggota aktif.</span></li>
                            <li><i data-lucide="venus-and-mars"></i><span>Kelompok jenis kelamin terbanyak adalah <strong><?= esc($genderTop) ?></strong>.</span></li>
                            <li><i data-lucide="trending-up"></i><span>Pertumbuhan anggota dibanding tahun lalu sebesar <strong><?= esc($growthLabel) ?></strong>.</span></li>
                        </ul>
                    </div>
                </article>
                <article class="statistics-panel statistics-export-panel no-print">
                    <header class="statistics-panel-header">
                        <div>
                            <span class="statistics-panel-icon"><i data-lucide="download"></i></span>
                            <div><h2>Ekspor Data</h2><p>Unduh data anggota untuk pengolahan lanjutan.</p></div>
                        </div>
                    </header>
                    <div class="statistics-export-actions">
                        <button type="button" class="statistics-export-button" onclick="exportMemberStatistics()"><i data-lucide="file-spreadsheet"></i><span>CSV</span></button>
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
var MONTH_RAW = <?= json_encode(array_map(fn($r) => $r->month_name, $monthAsc), JSON_UNESCAPED_UNICODE) ?>;
var MONTH_TOTALS = <?= json_encode($monthTotals) ?>;
var GENDER_LABELS = <?= json_encode($genderLabels, JSON_UNESCAPED_UNICODE) ?>;
var GENDER_TOTALS = <?= json_encode($genderTotals) ?>;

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

function exportMemberStatistics() {
    let csv = '\uFEFFBulan,Total Anggota\n';
    for (let i = 0; i < MONTH_RAW.length; i++) {
        csv += '"' + MONTH_RAW[i].replace(/"/g, '""') + '",' + MONTH_TOTALS[i] + '\n';
    }
    const blobUrl = URL.createObjectURL(new Blob([csv], { type: 'text/csv;charset=utf-8' }));
    const link = document.createElement('a');
    link.href = blobUrl;
    link.download = 'statistik_anggota.csv';
    document.body.appendChild(link);
    link.click();
    link.remove();
    URL.revokeObjectURL(blobUrl);
    showStatisticsToast('statistik_anggota.csv berhasil diunduh.', 'success');
}

document.addEventListener('DOMContentLoaded', function () {
    const regCanvas = document.getElementById('registrationChart');
    const genderCanvas = document.getElementById('genderChart');

    if (regCanvas && MONTH_RAW.length > 0) {
        new Chart(regCanvas, {
            type: 'line',
            data: {
                labels: MONTH_RAW,
                datasets: [{
                    label: 'Pendaftaran anggota',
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

    if (genderCanvas && GENDER_LABELS.length > 0) {
        new Chart(genderCanvas, {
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