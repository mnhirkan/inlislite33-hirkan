<?= $this->extend('App\Views\layout\opac\layout'); ?>

<?php
$typeNames = [
    'author'  => 'Pengarang',
    'title'   => 'Judul',
    'subject' => 'Subjek',
];
$browseType = $browse_type ?? '';
$currentLetter = $letter ?? 'A';
?>

<?= $this->section('content') ?>
<div class="catalog-browse-page">
    <div class="catalog-browse-shell">

        <header class="browse-page-header">
            <a class="browse-back" href="<?= base_url('home') ?>" aria-label="Kembali ke beranda"><i data-lucide="arrow-left"></i></a>
            <span class="browse-heading-icon" aria-hidden="true"><i data-lucide="library-big"></i></span>
            <div class="browse-heading"><h1>Browse Katalog</h1><p>Jelajahi koleksi berdasarkan pengarang, judul, atau subjek.</p></div>
        </header>

        <section class="browse-kpi-list" aria-label="Ringkasan katalog">
            <article class="browse-kpi-card"><span><i data-lucide="users"></i></span><div><small>Pengarang</small><strong><?= number_format($total_authors ?? 0) ?></strong></div></article>
            <article class="browse-kpi-card"><span><i data-lucide="book-open"></i></span><div><small>Judul</small><strong><?= number_format($total_titles ?? 0) ?></strong></div></article>
            <article class="browse-kpi-card"><span><i data-lucide="tags"></i></span><div><small>Subjek</small><strong><?= number_format($total_subjects ?? 0) ?></strong></div></article>
            <article class="browse-kpi-card"><span><i data-lucide="languages"></i></span><div><small>Bahasa</small><strong><?= number_format($total_languages ?? 0) ?></strong></div></article>
        </section>

        <section class="browse-panel browse-category-panel" aria-labelledby="browse-category-title">
            <div class="browse-panel-header"><span><i data-lucide="list-filter"></i></span><div><h2 id="browse-category-title">Pilih kategori</h2><p>Tentukan bidang yang ingin ditelusuri.</p></div></div>
            <nav class="browse-category-list" aria-label="Kategori browse">
                <a href="<?= base_url('opac/browse?type=author&letter=' . urlencode($currentLetter)) ?>" class="<?= $browseType === 'author' ? 'is-active' : '' ?>"><i data-lucide="user-round"></i><span>Pengarang</span></a>
                <a href="<?= base_url('opac/browse?type=title&letter=' . urlencode($currentLetter)) ?>" class="<?= $browseType === 'title' ? 'is-active' : '' ?>"><i data-lucide="book-open"></i><span>Judul</span></a>
                <a href="<?= base_url('opac/browse?type=subject&letter=' . urlencode($currentLetter)) ?>" class="<?= $browseType === 'subject' ? 'is-active' : '' ?>"><i data-lucide="tag"></i><span>Subjek</span></a>
            </nav>
        </section>

        <section class="browse-panel browse-filter-panel" aria-labelledby="browse-filter-title">
            <div class="browse-panel-header"><span><i data-lucide="search"></i></span><div><h2 id="browse-filter-title">Cari <?= $browseType !== '' ? $typeNames[$browseType] : 'Kategori' ?></h2><p>Gunakan kata awal atau pilih satu karakter.</p></div></div>
            <div class="browse-filter-body">
                <form action="<?= base_url('opac/browse') ?>" method="get" class="browse-search-form">
                    <input type="hidden" name="type" value="<?= esc($browseType) ?>">
                    <label class="browse-search-input"><i data-lucide="search"></i><span class="visually-hidden">Awalan kata kunci</span>
                        <input type="text" name="letter" value="<?= esc($currentLetter) ?>" placeholder="Contoh: Pram atau Bumi" required>
                    </label>
                    <button type="submit">Terapkan</button>
                    <div style="display:none"><label>Fill This Field</label><input type="text" name="honeypot" value=""/></div>
                </form>
                <nav class="browse-alphabet" aria-label="Pilih huruf awal">
                    <?php foreach (($alphabet ?? range('A', 'Z')) as $char): ?>
                        <a href="<?= base_url('opac/browse?type=' . esc($browseType) . '&letter=' . esc($char)) ?>" class="<?= (string) $currentLetter === (string) $char ? 'is-active' : '' ?>"><?= esc($char) ?></a>
                    <?php endforeach; ?>
                    <?php for ($i = 0; $i <= 9; $i++): ?>
                        <a href="<?= base_url('opac/browse?type=' . esc($browseType) . '&letter=' . $i) ?>" class="<?= (string) $currentLetter === (string) $i ? 'is-active' : '' ?>"><?= $i ?></a>
                    <?php endfor; ?>
                </nav>
            </div>
        </section>

        <?php if ($browseType !== ''): ?>
        <section class="browse-results" aria-labelledby="browse-results-title">
            <div class="browse-results-toolbar">
                <div><h2 id="browse-results-title">Hasil &ldquo;<?= esc($currentLetter) ?>&rdquo;</h2>
                    <p><?= isset($pager) ? number_format($pager->getTotal('browse')) : (isset($catalogs) ? count($catalogs) : 0) ?> katalog ditemukan</p>
                </div>
                <div class="browse-view-switch" role="group" aria-label="Pilih tampilan">
                    <button type="button" class="is-active" data-browse-view="grid" aria-label="Tampilan grid" title="Grid"><i data-lucide="layout-grid"></i></button>
                    <button type="button" data-browse-view="list" aria-label="Tampilan daftar" title="Daftar"><i data-lucide="list"></i></button>
                    <button type="button" class="browse-table-toggle" data-browse-view="table" aria-label="Tampilan tabel" title="Tabel"><i data-lucide="table-2"></i></button>
                </div>
            </div>

            <?php if (!empty($catalogs)): ?>

                <div id="gridView" class="browse-view browse-grid-view">
                    <?php foreach ($catalogs as $catalog): ?>
                        <article class="browse-book-card">
                            <div class="browse-book-top"><span class="browse-book-icon"><i data-lucide="book-open"></i></span><span class="browse-control-number"><?= esc($catalog->ControlNumber ?? 'N/A') ?></span></div>
                            <h3><?= esc($catalog->Title ?? 'Tanpa Judul') ?></h3>
                            <dl>
                                <div><dt><i data-lucide="user-round"></i>Pengarang</dt><dd><?= esc($catalog->Author ?? 'N/A') ?></dd></div>
                                <div><dt><i data-lucide="building-2"></i>Penerbit</dt><dd><?= esc($catalog->Publisher ?? 'N/A') ?></dd></div>
                                <div><dt><i data-lucide="calendar-days"></i>Tahun</dt><dd><?= esc($catalog->PublishYear ?? 'N/A') ?></dd></div>
                            </dl>
                            <?php if (!empty($catalog->Subject)): ?><span class="browse-subject"><i data-lucide="tag"></i><?= esc($catalog->Subject) ?></span><?php endif; ?>
                            <a class="browse-detail-link" href="<?= base_url('opac/detail/' . $catalog->ID) ?>">Lihat detail<i data-lucide="arrow-right"></i></a>
                        </article>
                    <?php endforeach; ?>
                </div>

                <div id="listView" class="browse-view browse-list-view is-hidden">
                    <?php foreach ($catalogs as $catalog): ?>
                        <article class="browse-list-item">
                            <span class="browse-book-icon"><i data-lucide="book-open"></i></span>
                            <div>
                                <h3><?= esc($catalog->Title ?? 'Tanpa Judul') ?></h3>
                                <p><?= esc($catalog->Author ?? 'N/A') ?> · <?= esc($catalog->Publisher ?? 'N/A') ?> · <?= esc($catalog->PublishYear ?? 'N/A') ?></p>
                                <?php if (!empty($catalog->Subject)): ?><span class="browse-subject"><i data-lucide="tag"></i><?= esc($catalog->Subject) ?></span><?php endif; ?>
                            </div>
                            <span class="browse-control-number"><?= esc($catalog->ControlNumber ?? 'N/A') ?></span>
                            <a href="<?= base_url('opac/detail/' . $catalog->ID) ?>" aria-label="Lihat detail <?= esc($catalog->Title ?? '') ?>"><i data-lucide="chevron-right"></i></a>
                        </article>
                    <?php endforeach; ?>
                </div>

                <div id="tableView" class="browse-view browse-table-view is-hidden">
                    <div class="browse-table-wrap">
                        <table>
                            <thead><tr><th>No.</th><th>Nomor kontrol</th><th>Judul</th><th>Pengarang</th><th>Penerbit</th><th>Tahun</th><th>Aksi</th></tr></thead>
                            <tbody>
                                <?php
                                $currentPage = isset($pager) ? $pager->getCurrentPage('browse') : 1;
                                $startNo = ($currentPage - 1) * ($perPage ?? 12) + 1;
                                foreach ($catalogs as $index => $catalog):
                                ?>
                                    <tr>
                                        <td><?= $startNo + $index ?></td>
                                        <td><span class="browse-control-number"><?= esc($catalog->ControlNumber ?? 'N/A') ?></span></td>
                                        <td><strong><?= esc($catalog->Title ?? 'Tanpa Judul') ?></strong></td>
                                        <td><?= esc($catalog->Author ?? 'N/A') ?></td>
                                        <td><?= esc($catalog->Publisher ?? 'N/A') ?></td>
                                        <td><?= esc($catalog->PublishYear ?? 'N/A') ?></td>
                                        <td><a href="<?= base_url('opac/detail/' . $catalog->ID) ?>" aria-label="Lihat detail"><i data-lucide="eye"></i></a></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            <?php else: ?>
                <div class="opac-empty">
                    <span><i data-lucide="search-x"></i></span>
                    <h3>Tidak ada <?= $typeNames[$browseType] ?? $browseType ?> yang dimulai dengan &ldquo;<?= esc($currentLetter) ?>&rdquo;</h3>
                    <p>Coba pilih huruf lain atau ubah kategori browse.</p>
                    <a href="<?= base_url('opac/browse?type=' . esc($browseType) . '&letter=A') ?>">Reset ke A<i data-lucide="rotate-ccw"></i></a>
                </div>
            <?php endif; ?>

            <div class="browse-result-footer">
                <div class="browse-export-actions">
                    <button type="button" data-export-format="excel"><i data-lucide="file-spreadsheet"></i>Excel</button>
                    <button type="button" data-export-format="csv"><i data-lucide="file-text"></i>CSV</button>
                </div>
                <div class="browse-pagination">
                    <?php if (isset($pager)): ?>
                        <nav aria-label="Page navigation"><?= $pager->links('browse', 'opac_pagination') ?></nav>
                        <small>Halaman <?= $pager->getCurrentPage('browse') ?> dari <?= $pager->getPageCount('browse') ?> · <?= number_format($pager->getTotal('browse')) ?> hasil</small>
                    <?php endif; ?>
                </div>
            </div>
        </section>
        <?php endif; ?>

    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script>
(function () {
    'use strict';
    const labels = { grid: 'grid', list: 'daftar', table: 'tabel' };
    function showToast(message) {
        const oldToast = document.querySelector('.browse-toast'); if (oldToast) oldToast.remove();
        const toast = document.createElement('div'); toast.className = 'browse-toast'; toast.setAttribute('role', 'status'); toast.textContent = message; document.body.appendChild(toast);
        window.setTimeout(function () { toast.remove(); }, 2600);
    }
    document.querySelectorAll('[data-browse-view]').forEach(function (button) {
        button.addEventListener('click', function () {
            const view = button.dataset.browseView;
            document.querySelectorAll('.browse-view').forEach(function (item) { item.classList.add('is-hidden'); });
            document.querySelectorAll('[data-browse-view]').forEach(function (item) { item.classList.remove('is-active'); });
            const target = document.getElementById(view + 'View'); if (target) target.classList.remove('is-hidden'); button.classList.add('is-active');
            showToast('Tampilan ' + labels[view] + ' aktif.');
        });
    });
    document.querySelectorAll('[data-export-format]').forEach(function (button) {
        button.addEventListener('click', function () {
            const format = button.dataset.exportFormat;
            const params = new URLSearchParams(window.location.search);
            params.set('format', format);
            params.set('export', 'browse_results');
            window.open('<?= base_url('opac/export') ?>?' + params.toString(), '_blank');
            showToast('Ekspor ' + format.toUpperCase() + ' dimulai.');
        });
    });

    function quickJumpToLetter() {
        const letter = prompt('Masukkan huruf yang ingin dicari (A-Z, 0-9):');
        if (letter && letter.match(/^[a-zA-Z0-9]$/)) {
            const params = new URLSearchParams(window.location.search);
            const browseType = params.get('type') || 'author';
            window.location.href = '<?= base_url('opac/browse') ?>?type=' + browseType + '&letter=' + letter.toUpperCase();
        }
    }

    document.addEventListener('keydown', function (e) {
        if (e.altKey && e.key.match(/^[a-zA-Z0-9]$/)) {
            const letter = e.key.toUpperCase();
            const params = new URLSearchParams(window.location.search);
            const browseType = params.get('type') || 'author';
            window.location.href = '<?= base_url('opac/browse') ?>?type=' + browseType + '&letter=' + letter;
        }
    });

    const alphabetNav = document.querySelector('.browse-alphabet');
    if (alphabetNav) {
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'browse-jump-button';
        btn.innerHTML = '<i data-lucide="search"></i>';
        btn.title = 'Lompat ke huruf (Jump)';
        btn.setAttribute('aria-label', 'Lompat ke huruf');
        btn.addEventListener('click', quickJumpToLetter);
        alphabetNav.appendChild(btn);
        if (window.renderLucideIcons) window.renderLucideIcons();
    }
})();
</script>
<?= $this->endSection() ?>