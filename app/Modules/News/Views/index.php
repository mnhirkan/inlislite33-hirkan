<?= $this->extend('App\Views\layout\opac\layout'); ?>
<?= $this->section('content') ?>
<?php
    $__bulan = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    $__tanggal = static function ($value) use ($__bulan) {
        $ts = strtotime((string) $value);
        if (!$ts) {
            return '';
        }
        return date('j', $ts) . ' ' . $__bulan[(int) date('n', $ts)] . ' ' . date('Y', $ts);
    };
    $__items = (array) $news;
    $__fallback = base_url('assets/img/default-cover.png');
?>
<main class="news-list-page">
    <div class="news-list-shell">
        <header class="news-list-header">
            <a class="news-list-back" href="<?= base_url() ?>" aria-label="Kembali ke beranda">
                <i class="fas fa-arrow-left"></i>
            </a>
            <span class="news-list-heading-icon" aria-hidden="true"><i class="fas fa-newspaper"></i></span>
            <div class="news-list-heading">
                <h1>Berita dan Pengumuman</h1>
                <p>Ikuti informasi terbaru dari perpustakaan.</p>
            </div>
        </header>

        <section class="news-search-panel" aria-label="Pencarian berita">
            <div class="news-search-field">
                <i class="fas fa-magnifying-glass" aria-hidden="true"></i>
                <label class="visually-hidden" for="newsSearchInput">Cari berita</label>
                <input type="search" id="newsSearchInput" placeholder="Cari judul atau isi berita..." autocomplete="off" data-news-search>
                <button type="button" aria-label="Hapus pencarian" data-news-search-clear hidden><i class="fas fa-xmark"></i></button>
            </div>
            <div class="news-search-summary">
                <i class="fas fa-files"></i>
                <span data-news-summary><?= count($__items) ?> berita tersedia</span>
            </div>
        </section>

        <section class="news-list-panel" aria-labelledby="latest-news-title">
            <div class="news-list-panel-heading">
                <div>
                    <h2 id="latest-news-title" tabindex="-1">Berita terbaru</h2>
                    <p>Disusun berdasarkan tanggal publikasi terbaru.</p>
                </div>
                <span><?= count($__items) ?></span>
            </div>

            <div class="news-card-grid" data-news-grid>
                <?php foreach ($__items as $__n) : ?>
                    <?php
                        $__n = (array) $__n;
                        $__url = base_url('news/detail/' . ($__n['id'] ?? '') . '/' . ($__n['slug'] ?? ''));
                        $__file = trim((string) ($__n['file_cover'] ?? ''));
                        $__cover = $__file !== '' ? base_url('uploads/berita/' . $__file) : $__fallback;
                        $__plain = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags((string) ($__n['content'] ?? '')), ENT_QUOTES, 'UTF-8')));
                        $__haystack = mb_strtolower(trim(($__n['title'] ?? '') . ' ' . $__plain), 'UTF-8');
                    ?>
                    <article class="news-list-card" data-news-card data-search="<?= esc($__haystack) ?>">
                        <a class="news-list-card-cover" href="<?= $__url ?>" tabindex="-1" aria-hidden="true">
                            <img
                                src="<?= $__cover ?>"
                                alt=""
                                loading="lazy"
                                data-news-cover
                                data-fallback-src="<?= $__fallback ?>"
                            >
                            <span>Berita</span>
                        </a>
                        <div class="news-list-card-body">
                            <div class="news-list-card-meta">
                                <span><i class="fas fa-calendar-days"></i><?= esc($__tanggal($__n['created_at'] ?? null)) ?></span>
                                <span><i class="fas fa-user"></i><?= esc($__n['username'] ?? '') ?></span>
                            </div>
                            <h3><a href="<?= $__url ?>"><?= esc($__n['title'] ?? '') ?></a></h3>
                            <p><?= esc($__plain) ?></p>
                            <a class="news-list-card-link" href="<?= $__url ?>">Baca selengkapnya<i class="fas fa-arrow-right"></i></a>
                        </div>
                    </article>
                <?php endforeach ?>
            </div>

            <div class="news-search-empty" data-news-empty hidden>
                <span aria-hidden="true"><i class="fas fa-magnifying-glass"></i></span>
                <h3>Berita tidak ditemukan</h3>
                <p>Coba gunakan kata kunci yang lebih singkat atau berbeda.</p>
                <button type="button" data-news-empty-reset>Hapus pencarian</button>
            </div>

            <footer class="news-pagination-footer">
                <p data-news-page-status></p>
                <nav class="news-pagination" aria-label="Halaman berita" data-news-pagination></nav>
            </footer>
        </section>
    </div>
</main>
<script>
    (function () {
        'use strict';

        const perPage = 9;
        const searchInput = document.querySelector('[data-news-search]');
        const clearButton = document.querySelector('[data-news-search-clear]');
        const emptyResetButton = document.querySelector('[data-news-empty-reset]');
        const emptyState = document.querySelector('[data-news-empty]');
        const summary = document.querySelector('[data-news-summary]');
        const pageStatus = document.querySelector('[data-news-page-status]');
        const pagination = document.querySelector('[data-news-pagination]');
        const cards = Array.from(document.querySelectorAll('[data-news-card]'));
        let filteredCards = cards.slice();
        let currentPage = 1;

        function normalize(value) {
            return String(value || '').toLocaleLowerCase('id-ID').trim();
        }

        function createPageButton(label, page, options) {
            const button = document.createElement('button');
            button.type = 'button';
            button.textContent = label;
            button.disabled = Boolean(options && options.disabled);
            if (options && options.current) {
                button.classList.add('is-current');
                button.setAttribute('aria-current', 'page');
            }
            button.setAttribute('aria-label', options && options.label ? options.label : label);
            button.addEventListener('click', function () {
                currentPage = page;
                renderPage();
                document.getElementById('latest-news-title').focus({ preventScroll: true });
            });
            return button;
        }

        function renderPagination(totalPages) {
            pagination.replaceChildren();
            pagination.hidden = totalPages <= 1;
            if (totalPages <= 1) return;

            pagination.appendChild(createPageButton('Sebelumnya', currentPage - 1, {
                disabled: currentPage === 1,
                label: 'Halaman sebelumnya'
            }));

            for (let page = 1; page <= totalPages; page += 1) {
                pagination.appendChild(createPageButton(String(page), page, {
                    current: page === currentPage,
                    label: 'Halaman ' + page
                }));
            }

            pagination.appendChild(createPageButton('Berikutnya', currentPage + 1, {
                disabled: currentPage === totalPages,
                label: 'Halaman berikutnya'
            }));
        }

        function renderPage() {
            const totalPages = Math.max(1, Math.ceil(filteredCards.length / perPage));
            if (currentPage > totalPages) currentPage = totalPages;
            const start = (currentPage - 1) * perPage;
            const end = Math.min(start + perPage, filteredCards.length);

            cards.forEach(function (card) { card.hidden = true; });
            filteredCards.slice(start, end).forEach(function (card) { card.hidden = false; });

            if (emptyState) emptyState.hidden = filteredCards.length !== 0;
            if (pageStatus) {
                pageStatus.textContent = filteredCards.length
                    ? 'Menampilkan ' + (start + 1) + '–' + end + ' dari ' + filteredCards.length + ' berita'
                    : 'Tidak ada hasil pencarian';
            }
            renderPagination(totalPages);
        }

        function applySearch() {
            const query = normalize(searchInput.value);
            filteredCards = cards.filter(function (card) {
                return !query || normalize(card.dataset.search).includes(query);
            });
            currentPage = 1;
            clearButton.hidden = query === '';
            summary.textContent = query
                ? filteredCards.length + ' berita ditemukan'
                : cards.length + ' berita tersedia';
            renderPage();
        }

        function resetSearch() {
            searchInput.value = '';
            applySearch();
            searchInput.focus();
        }

        if (searchInput && clearButton) {
            searchInput.addEventListener('input', applySearch);
            clearButton.addEventListener('click', resetSearch);
            if (emptyResetButton) emptyResetButton.addEventListener('click', resetSearch);
        }

        document.querySelectorAll('[data-news-cover]').forEach(function (image) {
            image.addEventListener('error', function () {
                const fallback = image.dataset.fallbackSrc;
                if (fallback && image.src !== fallback) image.src = fallback;
            });
        });

        if (cards.length) renderPage();
    })();
</script>
<?= $this->endSection('content') ?>
