<?= $this->extend('App\Views\layout\opac\layout'); ?>

<?= $this->section('content') ?>
<div class="opac-catalog-page">
    <div class="opac-catalog-shell">

        <header class="opac-page-header">
            <a href="<?= base_url('home') ?>" class="opac-page-back" aria-label="Kembali ke beranda"><i data-lucide="arrow-left"></i></a>
            <span class="opac-page-heading-icon" aria-hidden="true"><i data-lucide="library-big"></i></span>
            <div><h1>Katalog Perpustakaan</h1><p>Temukan buku, referensi, dan koleksi digital.</p></div>
        </header>

        <?php if (!empty($opac_banners)): ?>
            <div id="opacBannerCarousel" class="carousel slide opac-banner" data-bs-ride="carousel" data-bs-interval="4000">
                <div class="carousel-inner">
                    <?php foreach ($opac_banners as $i => $b): ?>
                        <div class="carousel-item <?= $i === 0 ? 'active' : '' ?>">
                            <img src="<?= base_url('uploads/banner/' . esc($b->file_cover)) ?>" alt="Banner <?= $i + 1 ?>">
                        </div>
                    <?php endforeach; ?>
                </div>
                <?php if (count($opac_banners) > 1): ?>
                    <button class="carousel-control-prev" type="button" data-bs-target="#opacBannerCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Sebelumnya</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#opacBannerCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Berikutnya</span>
                    </button>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <section class="opac-search-panel" aria-labelledby="opac-search-title">
            <div class="opac-search-heading"><span><i data-lucide="search"></i></span><div><h2 id="opac-search-title">Cari koleksi</h2><p>Masukkan kata kunci, lalu pilih kriteria pencarian.</p></div></div>
            <form method="get" action="<?= base_url('opac') ?>" data-detail-base-url="<?= base_url('opac/detail') ?>">
                <div class="opac-search-row">
                    <label class="opac-search-category"><span class="visually-hidden">Kriteria pencarian</span>
                        <select name="search_by">
                            <option value="" <?= ($search_by ?? '') == '' ? 'selected' : '' ?>>Semua kriteria</option>
                            <option value="Title" <?= ($search_by ?? '') == 'Title' ? 'selected' : '' ?>>Judul</option>
                            <option value="Author" <?= ($search_by ?? '') == 'Author' ? 'selected' : '' ?>>Pengarang</option>
                            <option value="Subject" <?= ($search_by ?? '') == 'Subject' ? 'selected' : '' ?>>Subjek</option>
                            <option value="Publisher" <?= ($search_by ?? '') == 'Publisher' ? 'selected' : '' ?>>Penerbit</option>
                            <option value="ISBN" <?= ($search_by ?? '') == 'ISBN' ? 'selected' : '' ?>>ISBN</option>
                        </select><i data-lucide="chevron-down"></i>
                    </label>
                    <label class="opac-search-input"><i data-lucide="search"></i><span class="visually-hidden">Kata kunci</span>
                        <input type="search" name="search" value="<?= esc($search ?? '') ?>" placeholder="Cari judul, pengarang, subjek…" autocomplete="off">
                    </label>
                    <button type="submit"><i data-lucide="search"></i><span>Cari</span></button>
                </div>
                <button class="opac-filter-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#opacAdvancedFilters" aria-expanded="false" aria-controls="opacAdvancedFilters"><i data-lucide="sliders-horizontal"></i>Filter lanjutan<i data-lucide="chevron-down"></i></button>
                <div class="collapse " id="opacAdvancedFilters">
                    <div class="opac-advanced-grid">
                        <label>Pengarang<input type="text" name="Author" value="<?= esc(request()->getVar('Author')) ?>" placeholder="Nama pengarang"></label>
                        <label>Penerbit<input type="text" name="Publisher" value="<?= esc(request()->getVar('Publisher')) ?>" placeholder="Nama penerbit"></label>
                        <label>Subjek<input type="text" name="Subject" value="<?= esc(request()->getVar('Subject')) ?>" placeholder="Subjek koleksi"></label>
                        <label>Tahun terbit<input type="text" inputmode="numeric" name="PublishYear" value="<?= esc(request()->getVar('PublishYear')) ?>" placeholder="Contoh: 2024"></label>
                    </div>
                </div>
                <div style="display:none"><label>Fill This Field</label><input type="text" name="honeypot" value="" /></div>
            </form>
        </section>

        <nav class="opac-quick-menu" aria-label="Menu katalog">
            <a href="<?= base_url('opac/browse?type=subject') ?>"><span><i data-lucide="layout-grid"></i></span><strong>Kategori</strong><small>Telusuri subjek</small></a>
            <a href="<?= base_url('opac/browse?type=author') ?>"><span><i data-lucide="users"></i></span><strong>Pengarang</strong><small>Daftar penulis</small></a>
            <a href="<?= base_url('opac') ?>"><span><i data-lucide="clock-3"></i></span><strong>Terbaru</strong><small>Koleksi terkini</small></a>
            <a href="<?= base_url('opac/statistics') ?>"><span><i data-lucide="chart-column"></i></span><strong>Statistik</strong><small>Ringkasan koleksi</small></a>
        </nav>

        <div class="opac-content-grid">
            <aside class="opac-filter-sidebar" aria-label="Ringkasan dan filter katalog">
                <div class="opac-sidebar-stack">
                    <section class="opac-sidebar-panel">
                        <div class="opac-sidebar-heading"><span><i data-lucide="library"></i></span><div><h2>Total katalog</h2><strong><?= number_format($total_records ?? 0) ?></strong></div></div>
                    </section>

                    <?php if (isset($publisher_counts) && !empty($publisher_counts)): ?>
                        <section class="opac-sidebar-panel"><div class="opac-sidebar-title"><i data-lucide="building-2"></i><h2>Penerbit</h2></div>
                            <ul>
                                <?php
                                arsort($publisher_counts);
                                foreach (array_slice($publisher_counts, 0, 5, true) as $publisher => $count):
                                    if (!empty(trim($publisher))):
                                ?>
                                    <li><a href="<?= esc(buildFilterUrl('Publisher', $publisher)) ?>"><span><?= esc($publisher) ?></span><strong><?= $count ?></strong></a></li>
                                <?php
                                    endif;
                                endforeach;
                                ?>
                            </ul>
                        </section>
                    <?php endif; ?>

                    <?php if (isset($author_counts) && !empty($author_counts)): ?>
                        <section class="opac-sidebar-panel"><div class="opac-sidebar-title"><i data-lucide="user-round"></i><h2>Pengarang</h2></div>
                            <ul>
                                <?php
                                arsort($author_counts);
                                foreach (array_slice($author_counts, 0, 5, true) as $author => $count):
                                    if (!empty(trim($author))):
                                ?>
                                    <li><a href="<?= esc(buildFilterUrl('Author', $author)) ?>"><span><?= esc($author) ?></span><strong><?= $count ?></strong></a></li>
                                <?php
                                    endif;
                                endforeach;
                                ?>
                            </ul>
                        </section>
                    <?php endif; ?>

                    <?php if (isset($subject_counts) && !empty($subject_counts)): ?>
                        <section class="opac-sidebar-panel"><div class="opac-sidebar-title"><i data-lucide="tags"></i><h2>Subjek</h2></div>
                            <ul>
                                <?php
                                arsort($subject_counts);
                                foreach (array_slice($subject_counts, 0, 5, true) as $subject => $count):
                                    if (!empty(trim($subject))):
                                ?>
                                    <li><a href="<?= esc(buildFilterUrl('Subject', $subject)) ?>"><span><?= esc($subject) ?></span><strong><?= $count ?></strong></a></li>
                                <?php
                                    endif;
                                endforeach;
                                ?>
                            </ul>
                        </section>
                    <?php endif; ?>

                    <?php if (isset($publish_location_counts) && !empty($publish_location_counts)): ?>
                        <section class="opac-sidebar-panel"><div class="opac-sidebar-title"><i data-lucide="map-pin"></i><h2>Kota terbit</h2></div>
                            <ul>
                                <?php
                                arsort($publish_location_counts);
                                foreach (array_slice($publish_location_counts, 0, 8, true) as $location => $count):
                                    if (!empty(trim($location))):
                                ?>
                                    <li><a href="<?= esc(buildFilterUrl('PublishLocation', $location)) ?>"><span><?= esc($location) ?></span><strong><?= $count ?></strong></a></li>
                                <?php
                                    endif;
                                endforeach;
                                ?>
                            </ul>
                        </section>
                    <?php endif; ?>
                </div>
            </aside>

            <section class="opac-results" aria-labelledby="opac-results-title">
                <?php
                $displayCatalogs = (!empty($member_no) && isset($recommendations)) ? $recommendations : ($catalogs ?? []);
                $resultCount = !empty($member_no) ? count($displayCatalogs) : ($total_records ?? 0);
                ?>
                <div class="opac-results-header">
                    <div>
                        <ul class="nav nav-pills mb-2" id="opac-koleksi-tab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="terbaru-tab" data-bs-toggle="pill" data-bs-target="#terbaru" type="button" role="tab" aria-controls="terbaru" aria-selected="true"><i data-lucide="clock"></i>Koleksi Terbaru</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="populer-tab" data-bs-toggle="pill" data-bs-target="#populer" type="button" role="tab" aria-controls="populer" aria-selected="false"><i data-lucide="trending-up"></i>Sering Dipinjam</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="digital-tab" data-bs-toggle="pill" data-bs-target="#digital" type="button" role="tab" aria-controls="digital" aria-selected="false"><i data-lucide="file-text"></i>Koleksi Digital</button>
                            </li>
                        </ul>
                        <p><?= number_format($resultCount) ?> koleksi ditemukan.</p>
                    </div>
                    <a href="<?= base_url('opac/browse') ?>">Browse katalog<i data-lucide="arrow-right"></i></a>
                </div>

                <div class="tab-content" id="opac-koleksi-tabContent">
                    <div class="tab-pane fade show active" id="terbaru" role="tabpanel" aria-labelledby="terbaru-tab">
                        <?php if (!empty($displayCatalogs)): ?>
                            <div class="opac-book-grid">
                                <?php foreach ($displayCatalogs as $catalog): ?>
                                    <?php
                                    $c = (object) $catalog;
                                    $coverURL  = $c->CoverURL ?? '';
                                    $title     = $c->Title ?? 'Tanpa Judul';
                                    $author    = $c->Author ?? '-';
                                    $publisher = $c->Publisher ?? '-';
                                    $year      = $c->PublishYear ?? '';
                                    $bookID    = $c->ID ?? 0;
                                    ?>
                                    <article class="opac-book-card">
                                        <a class="opac-book-cover" href="<?= base_url('opac/detail/' . $bookID) ?>">
                                            <?php if (!empty($member_no)): ?>
                                                <span class="opac-book-badge"><i data-lucide="<?= $is_cold_start ? 'flame' : 'sparkles' ?>"></i><?= $is_cold_start ? 'Populer' : 'Cocok' ?></span>
                                            <?php endif; ?>
                                            <img src="<?= base_url(!empty($coverURL) ? 'uploads/katalog/' . esc($coverURL) : 'assets/img/default-cover.webp') ?>" alt="Cover <?= esc($title) ?>" loading="lazy" data-cover-fallback data-default-cover="<?= base_url('assets/img/default-cover.webp') ?>">
                                        </a>
                                        <div class="opac-book-info">
                                            <h3><a href="<?= base_url('opac/detail/' . $bookID) ?>"><?= esc($title) ?></a></h3>
                                            <p><?= esc($author) ?></p>
                                            <small><?= esc($publisher) ?><?= !empty($year) ? ' · ' . esc($year) : '' ?></small>
                                        </div>
                                    </article>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="opac-empty">
                                <span><i data-lucide="search-x"></i></span>
                                <h3>
                                    <?php if (!empty($member_no)): ?>
                                        Tidak ada rekomendasi untuk anggota ini
                                    <?php elseif (isset($search) && $search): ?>
                                        Koleksi tidak ditemukan
                                    <?php else: ?>
                                        Mulai temukan koleksi
                                    <?php endif; ?>
                                </h3>
                                <p>
                                    <?php if (!empty($member_no)): ?>
                                        Anggota mungkin belum memiliki riwayat peminjaman yang cukup untuk menampilkan rekomendasi personal.
                                    <?php elseif (isset($search) && $search): ?>
                                        Coba gunakan kata kunci yang lebih umum atau periksa ejaan Anda.
                                    <?php endif; ?>
                                </p>
                                <a href="<?= base_url('opac') ?>">Muat ulang katalog<i data-lucide="rotate-ccw"></i></a>
                            </div>
                        <?php endif; ?>

                        <?php if (empty($member_no) && !empty($pager)): ?>
                            <footer class="opac-results-footer">
                                <div class="opac-pagination">
                                    <?php
                                    if (is_string($pager)) {
                                        echo $pager;
                                    } else {
                                        echo $pager->links('default', 'opac_pagination');
                                    }
                                    ?>
                                </div>
                                <?php if (isset($execution_time)): ?>
                                    <small><?= number_format($total_records ?? 0) ?> koleksi · <?= number_format($execution_time, 4) ?> detik</small>
                                <?php endif; ?>
                            </footer>
                        <?php endif; ?>
                    </div>

                    <div class="tab-pane fade" id="populer" role="tabpanel" aria-labelledby="populer-tab">
                        <div class="opac-empty">
                            <span><i data-lucide="trending-up"></i></span>
                            <h3>Belum ada data peminjaman</h3>
                            <p>Koleksi yang paling sering dipinjam akan tampil di sini setelah ada data peminjaman.</p>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="digital" role="tabpanel" aria-labelledby="digital-tab">
                        <?php $digitalCatalogs = $digital_catalogs ?? []; ?>
                        <?php if (!empty($digitalCatalogs)): ?>
                            <div class="opac-book-grid">
                                <?php foreach ($digitalCatalogs as $digitalRow): ?>
                                    <?php
                                    $dc          = (object) $digitalRow;
                                    $digitalCover = $dc->CoverURL ?? '';
                                    $digitalTitle = $dc->Title ?? 'Tanpa Judul';
                                    $digitalAuthor = $dc->Author ?? '-';
                                    $digitalPublisher = $dc->Publisher ?? '-';
                                    $digitalYear  = $dc->PublishYear ?? '';
                                    $digitalID    = $dc->ID ?? 0;
                                    ?>
                                    <article class="opac-book-card">
                                        <a class="opac-book-cover" href="<?= base_url('opac/detail/' . $digitalID) ?>">
                                            <span class="opac-book-badge"><i data-lucide="file-text"></i>Digital</span>
                                            <img src="<?= base_url(!empty($digitalCover) ? 'uploads/katalog/' . esc($digitalCover) : 'assets/img/default-cover.webp') ?>" alt="Cover <?= esc($digitalTitle) ?>" loading="lazy" data-cover-fallback data-default-cover="<?= base_url('assets/img/default-cover.webp') ?>">
                                        </a>
                                        <div class="opac-book-info">
                                            <h3><a href="<?= base_url('opac/detail/' . $digitalID) ?>"><?= esc($digitalTitle) ?></a></h3>
                                            <p><?= esc($digitalAuthor) ?></p>
                                            <small><?= esc($digitalPublisher) ?><?= !empty($digitalYear) ? ' · ' . esc($digitalYear) : '' ?></small>
                                            <a class="opac-digital-btn" href="<?= base_url('opac/baca-digital/' . $digitalID) ?>" target="_blank" rel="noopener"><i data-lucide="book-open"></i>Baca PDF</a>
                                        </div>
                                    </article>
                                <?php endforeach; ?>
                            </div>
                            <?php if (($digital_total ?? 0) > count($digitalCatalogs)): ?>
                                <p class="opac-digital-note">Menampilkan <?= count($digitalCatalogs) ?> koleksi digital terbaru dari <?= number_format($digital_total) ?> koleksi.</p>
                            <?php endif; ?>
                        <?php else: ?>
                            <div class="opac-empty">
                                <span><i data-lucide="book-open"></i></span>
                                <h3>Belum ada koleksi digital</h3>
                                <p>Koleksi yang memiliki berkas digital akan tampil di sini.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </section>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('img[data-cover-fallback]').forEach(function (img) {
        img.addEventListener('error', function () {
            var def = img.getAttribute('data-default-cover');
            if (def && img.src !== def) {
                img.src = def;
            }
        });
        if (img.complete && img.naturalWidth === 0) {
            img.dispatchEvent(new Event('error'));
        }
    });

    const searchInput = document.querySelector('input[name="search"]');
    if (searchInput && !searchInput.value) {
        searchInput.focus();
    }
});
</script>
<?= $this->endSection() ?>