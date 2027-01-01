<?= $this->extend('App\Views\layout\opac\layout'); ?>

<?= $this->section('style') ?>
<style>
    .home-page { --home-blue: #1565c0; --home-orange: #1565c0; --home-orange-dark: #1565c0; --home-orange-deeper: #0d47a1; --home-orange-soft: #e3f2fd; --home-border: #e8e0d7; }

    /* ═══ Mirrored from Flymotion reference (NTB) ═══ */
    .home-banner-fallback-slide { background: linear-gradient(120deg, var(--home-orange-deeper) 0%, var(--home-orange) 55%, var(--home-orange-dark) 100%); }
    .home-search-heading i { font-size: 17px; }
    .home-search-heading p { font-size: 0.74rem; margin: 2px 0 0; }
    .home-search-panel form>button i { font-size: 18px; }
    .home-section-header p { font-size: 0.74rem; margin: 2px 0 0; }
    .home-section-header>a:hover i { transform: translateX(3px); }
    .home-shortcut-list i { font-size: 22px !important; color: var(--icon-color, var(--home-blue)) !important; }
    .home-shortcut-list>a:hover { transform: none !important; box-shadow: none !important; }
    .home-shortcut-list>a:active { transform: scale(0.95) !important; }
    .home-stat-card i { font-size: 20px !important; }
    .home-stat-list::-webkit-scrollbar { display: none !important; }
    .home-book-list::-webkit-scrollbar, .home-news-list::-webkit-scrollbar { display: none !important; }
    .home-book-card p { font-size: 0.72rem !important; color: #64758a !important; margin: 3px 0 0 !important; }
    .home-book-publish-year { font-size: .68rem !important; color: #64758a !important; }
    .home-book-availability { display: inline-flex; align-items: center; gap: 4px; margin-top: 6px; padding: 3px 8px; font-size: .65rem; font-weight: 500; line-height: 1.2; border-radius: 4px; width: fit-content; border: 1px solid transparent; }
    .home-book-availability { font-size: 0.65rem !important; border-radius: 6px !important; padding: 2px 6px !important; margin-top: 6px !important; display: inline-block !important; }
    .home-book-avail-yes { color: #10b981; background: #ecfdf5; border-color: #a7f3d0; }
    .home-book-avail-no { color: #ef4444; background: #fef2f2; border-color: #fecaca; }
    .home-news-card p i { font-size: 12px; }

    /* ═══ Mobile parity: blocks mirrored from Flymotion reference (NTB) ═══ */
@media (max-width: 991.98px){

        .home-shortcut-list {
            grid-template-columns: repeat(4, 1fr);
        }

        .home-book-list,
        .home-news-list {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    
}
@media (max-width: 768px){

        .home-page {
            padding: 86px 0 12px;
        }

        .home-shell {
            padding: 0 12px;
        }

        .home-hero {
            margin-bottom: 14px;
        }

        .home-banner-track {
            gap: 10px;
        }

        .home-banner-slide {
            flex: 0 0 calc(100% - 20px);
            height: clamp(170px, 46vw, 210px);
            scroll-snap-align: center;
        }

        .home-banner-copy {
            inset: auto 10px 10px;
            width: auto;
            padding: 10px 12px;
            border-radius: 10px;
        }

        .home-banner-copy>span {
            margin-bottom: 2px;
            font-size: .57rem;
        }

        .home-banner-copy h1 {
            font-size: .96rem;
        }

        .home-banner-dots {
            min-height: 24px;
            padding-top: 8px;
        }

        .home-banner-dots button {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #b0c4de;
        }

        .home-banner-dots button.is-active {
            width: 22px;
            border-radius: 999px;
            background: var(--home-orange);
        }

        /* Search Panel */
        .home-search-panel {
            display: block;
            margin: 0 0 16px;
            padding: 16px;
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid #eef2f6;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.02);
        }

        .home-search-heading {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 12px;
        }

        .home-search-heading>span {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: var(--home-orange-soft);
            color: var(--home-orange);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .home-search-heading h2 {
            font-size: 1.05rem;
            font-weight: 700;
            margin: 0;
        }

        .home-search-heading p {
            font-size: 0.74rem;
            margin: 2px 0 0;
        }

        .home-search-panel form {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .home-search-field {
            flex: 1;
            position: relative;
            margin: 0;
        }

        .home-search-field input {
            width: 100%;
            height: 46px;
            padding: 0 12px 0 40px;
            border-radius: 12px;
            border: 1px solid #d7e3e6;
            background: #ffffff;
            font-size: 0.85rem;
            color: var(--home-text);
            box-sizing: border-box;
        }

        .home-search-field>i {
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #64758a;
            pointer-events: none;
        }

        .home-search-panel form>button {
            width: 46px;
            height: 46px;
            min-height: 46px;
            padding: 0;
            border-radius: 12px;
            background: var(--home-orange);
            border: none;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .home-search-panel form>button span {
            display: none;
        }

        .home-search-panel form>button i {
            font-size: 18px;
        }

        /* Sections → transparent */
        .home-section {
            background: transparent !important;
            border: none !important;
            box-shadow: none !important;
            padding: 0 !important;
            margin: 0 0 20px !important;
        }

        .home-section-header {
            min-height: auto;
            padding: 0 2px 10px;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            background: transparent;
            border: none;
        }

        .home-section-header h2 {
            font-size: 1.08rem;
            font-weight: 700;
            margin: 0;
        }

        .home-section-header p {
            font-size: 0.74rem;
            margin: 2px 0 0;
        }

        .home-section-header a {
            font-size: 0.78rem;
            font-weight: 600;
            color: var(--home-orange);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 4px;
            white-space: nowrap;
            margin-top: 2px;
        }

        /* App-icon shortcuts (4 kolom — 8 item = 2 baris) */
        .home-shortcut-list {
            display: grid !important;
            grid-template-columns: repeat(4, 1fr) !important;
            gap: 16px 6px !important;
            padding: 4px 0 14px !important;
            overflow: visible !important;
        }

        .home-shortcut-list>a {
            flex: none !important;
            width: 100% !important;
            min-height: auto !important;
            height: auto !important;
            display: flex !important;
            flex-direction: column !important;
            align-items: center !important;
            justify-content: flex-start !important;
            padding: 0 !important;
            border-radius: 0 !important;
            background: transparent !important;
            border: none !important;
            box-shadow: none !important;
            text-decoration: none !important;
            box-sizing: border-box;
            cursor: pointer !important;
            transform: none !important;
        }

        .home-shortcut-list>a:active {
            transform: scale(0.95) !important;
        }

        .home-shortcut-list>a>span {
            width: 52px !important;
            height: 52px !important;
            border-radius: 18px !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            margin: 0 auto 8px auto !important;
            background: #ffffff !important;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.05), 0 1px 3px rgba(0, 0, 0, 0.03) !important;
            border: 1px solid rgba(226, 232, 240, 0.6) !important;
            flex-shrink: 0 !important;
            transition: transform 0.15s ease, box-shadow 0.15s ease !important;
        }

        .home-shortcut-list>a:hover {
            transform: none !important;
            box-shadow: none !important;
        }

        .home-shortcut-list i {
            font-size: 22px !important;
            color: var(--icon-color, var(--home-orange)) !important;
        }

        .home-shortcut-list strong {
            font-size: 0.72rem !important;
            font-weight: 700 !important;
            color: #172b43 !important;
            text-align: center !important;
            line-height: 1.25 !important;
            margin: 0 !important;
            display: -webkit-box !important;
            -webkit-line-clamp: 2 !important;
            line-clamp: 2 !important;
            -webkit-box-orient: vertical !important;
            overflow: hidden !important;
            word-break: break-word !important;
        }

        .home-shortcut-list small {
            display: none !important;
        }

        /* Horizontal stat cards */
        .home-stat-list {
            display: flex !important;
            gap: 10px !important;
            padding: 2px 0 10px !important;
            overflow-x: auto !important;
            scroll-snap-type: x mandatory !important;
            scrollbar-width: none !important;
            -webkit-overflow-scrolling: touch !important;
            background: transparent !important;
            border: none !important;
        }

        .home-stat-list::-webkit-scrollbar {
            display: none !important;
        }

        .home-stat-card {
            flex: 0 0 180px !important;
            min-height: 94px !important;
            border-radius: 16px !important;
            background: #ffffff !important;
            border: 1px solid #eef2f6 !important;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03) !important;
            padding: 14px !important;
            display: flex !important;
            flex-direction: row !important;
            align-items: center !important;
            gap: 12px !important;
            scroll-snap-align: start !important;
            box-sizing: border-box !important;
        }

        .home-stat-card>span {
            width: 44px !important;
            height: 44px !important;
            border-radius: 12px !important;
            background: var(--home-orange-soft) !important;
            color: var(--home-orange) !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            flex-shrink: 0 !important;
        }

        .home-stat-card i {
            font-size: 20px !important;
        }

        .home-stat-card>div {
            display: flex !important;
            flex-direction: column !important;
            min-width: 0 !important;
        }

        .home-stat-card small {
            font-size: 0.68rem !important;
            font-weight: 500 !important;
            color: #64758a !important;
            line-height: 1.2 !important;
            white-space: nowrap !important;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
        }

        .home-stat-card strong {
            font-size: 1.35rem !important;
            font-weight: 800 !important;
            color: var(--home-text) !important;
            line-height: 1.15 !important;
            margin: 2px 0 1px !important;
        }

        .home-stat-card em {
            font-size: 0.62rem !important;
            color: #94a3b8 !important;
            font-style: normal !important;
            line-height: 1.2 !important;
            white-space: nowrap !important;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
        }

        /* Horizontal books & news */
        .home-book-list,
        .home-news-list {
            display: flex !important;
            gap: 10px !important;
            padding: 2px 0 10px !important;
            overflow-x: auto !important;
            scroll-snap-type: x mandatory !important;
            scrollbar-width: none !important;
            -webkit-overflow-scrolling: touch !important;
        }

        .home-book-list::-webkit-scrollbar,
        .home-news-list::-webkit-scrollbar {
            display: none !important;
        }

        .home-book-card {
            flex: 0 0 240px !important;
            border-radius: 16px !important;
            background: #ffffff !important;
            border: 1px solid #eef2f6 !important;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03) !important;
            padding: 12px !important;
            display: grid !important;
            grid-template-columns: 78px minmax(0, 1fr) !important;
            gap: 12px !important;
            scroll-snap-align: start !important;
            box-sizing: border-box !important;
        }

        .home-book-cover {
            width: 78px !important;
            height: 108px !important;
            aspect-ratio: auto !important;
            border-radius: 10px !important;
            overflow: hidden !important;
            background: #f1f5f9 !important;
        }

        .home-book-card h3 a {
            font-size: 0.85rem !important;
            font-weight: 700 !important;
            color: var(--home-text) !important;
        }

        .home-book-card p {
            font-size: 0.72rem !important;
            color: #64758a !important;
            margin: 3px 0 0 !important;
        }

        .home-book-availability {
            font-size: 0.65rem !important;
            border-radius: 6px !important;
            padding: 2px 6px !important;
            margin-top: 6px !important;
            display: inline-block !important;
        }

        .home-news-card {
            flex: 0 0 250px !important;
            border-radius: 16px !important;
            background: #ffffff !important;
            border: 1px solid #eef2f6 !important;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03) !important;
            scroll-snap-align: start !important;
            box-sizing: border-box !important;
        }

        .home-news-card h3 {
            min-height: auto;
        }

        .home-empty {
            min-height: 160px;
        }
    
}
@media (max-width: 390px){

        .home-search-heading>span {
            display: none;
        }

        .home-search-heading {
            gap: 0;
        }
    
}
@media (prefers-reduced-motion: reduce){

        .home-banner-track {
            scroll-behavior: auto;
        }

        .home-news-thumb img {
            transition: none;
        }
    
}
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="home-page">
    <section class="home-hero" aria-label="Informasi perpustakaan">
            <div class="home-banner-track" id="homeBannerTrack">
                <?php if (!empty($banners)): ?>
                    <?php foreach ($banners as $i => $b): ?>
                        <article class="home-banner-slide" data-index="<?= $i ?>">
                            <img src="<?= base_url('uploads/banner/' . esc($b->file_cover)) ?>"
                                 alt="Banner <?= $i + 1 ?>"
                                 <?= $i === 0 ? 'fetchpriority="high"' : 'loading="lazy"' ?>>
                            <?php if (!empty($b->description)): ?>
                                <div class="home-banner-copy"><p><?= esc($b->description) ?></p></div>
                            <?php endif; ?>
                        </article>
                    <?php endforeach; ?>
                <?php else: ?>
                    <article class="home-banner-slide" data-index="0">
                        <img src="<?= base_url('assets/img/default-banner.jpg') ?>" alt="Banner Perpustakaan" fetchpriority="high">
                    </article>
                <?php endif; ?>
            </div>
            <div class="home-banner-dots" id="homeBannerDots" aria-label="Navigasi banner">
                <?php $numBanners = max(count($banners ?? []), 1); for ($i = 0; $i < $numBanners; $i++): ?>
                    <button type="button" class="<?= $i === 0 ? 'is-active' : '' ?>" data-slide="<?= $i ?>" aria-label="Tampilkan banner <?= $i + 1 ?>"></button>
                <?php endfor; ?>
            </div>
        </section>

    <div class="home-shell">

        <!-- Search Panel -->
        <section class="home-search-panel" aria-labelledby="home-search-title">
            <div class="home-search-heading"><span><i class="fa-solid fa-magnifying-glass"></i></span><div><h2 id="home-search-title">Cari Katalog</h2><p>Telusuri judul, pengarang, subjek, atau ISBN.</p></div></div>
            <form id="homeSearchForm" action="<?= base_url('opac') ?>" method="get" autocomplete="off">
                <label class="home-search-field">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <span class="visually-hidden">Kata kunci katalog</span>
                    <input type="search" id="homeSearchInput" name="search" placeholder="Masukkan kata kunci..." aria-autocomplete="list" aria-controls="homeSearchSuggestions" aria-expanded="false">
                </label>
                <button type="submit"><span>Cari</span><i class="fa-solid fa-arrow-right"></i></button>
                <div class="home-search-suggestions" id="homeSearchSuggestions" role="listbox" hidden></div>
            </form>
        </section>

        <!-- Layanan Mandiri -->
        <section class="home-section" aria-labelledby="services-title">
            <div class="home-section-header">
                <div><h2 id="services-title">Layanan Mandiri</h2><p>Akses layanan perpustakaan dengan cepat.</p></div>
            </div>
            <nav class="home-shortcut-list" aria-label="Layanan mandiri">
                <?php $svc = [
                    ['label' => 'Cari Katalog', 'desc' => 'Telusuri koleksi', 'icon' => 'fa-solid fa-magnifying-glass', 'ic' => '#1565c0', 'bg' => '#e3f2fd'],
                    ['label' => 'Buku Tamu', 'desc' => 'Registrasi kunjungan', 'icon' => 'fa-solid fa-book-open-reader', 'ic' => '#1565c0', 'bg' => '#bbdefb'],
                    ['label' => 'Baca di Tempat', 'desc' => 'Layanan membaca di perpustakaan', 'icon' => 'fa-solid fa-couch', 'ic' => '#a3e635', 'bg' => '#e3f2fd'],
                    ['label' => 'Pendaftaran Online', 'desc' => 'Daftar jadi anggota', 'icon' => 'fa-solid fa-user-plus', 'ic' => '#1565c0', 'bg' => '#fef3c7'],
                    ['label' => 'Pinjam Mandiri', 'desc' => 'Pinjam koleksi sendiri', 'icon' => 'fa-solid fa-hand-holding-heart', 'ic' => '#0d47a1', 'bg' => '#ffede0'],
                    ['label' => 'Pengembalian Mandiri', 'desc' => 'Kembalikan koleksi', 'icon' => 'fa-solid fa-rotate-left', 'ic' => '#f59e0b', 'bg' => '#fef3c7'],
                ]; ?>
                <?php foreach ($svc as $s): ?>
                    <?php
                    $slug = strtolower(str_replace(' ', '-', $s['label']));
                    $link = $slug === 'cari-katalog' ? base_url('opac')
                        : ($slug === 'buku-tamu' ? base_url('buku-tamu')
                        : ($slug === 'baca-di-tempat' ? base_url('baca-ditempat')
                        : ($slug === 'pendaftaran-online' ? base_url('home/pendaftaran_online')
                        : ($slug === 'pinjam-mandiri' ? base_url('peminjaman-mandiri')
                        : base_url('pengembalian-mandiri')))));
                    ?>
                    <a href="<?= $link ?>" style="--icon-color:<?= $s['ic'] ?>;--icon-bg:<?= $s['bg'] ?>;">
                        <span><i class="<?= $s['icon'] ?>"></i></span>
                        <strong><?= $s['label'] ?></strong>
                        <small><?= $s['desc'] ?></small>
                    </a>
                <?php endforeach; ?>
            </nav>
        </section>

        <!-- Statistik -->
        <section class="home-section" aria-labelledby="statistics-title">
            <div class="home-section-header">
                <div><h2 id="statistics-title">Ringkasan Perpustakaan</h2><p>Data layanan yang diperbarui dari sistem.</p></div>
                <a href="<?= base_url('opac/statistics') ?>">Lihat statistik<i class="fa-solid fa-arrow-right"></i></a>
            </div>
            <div class="home-stat-list">
                <article class="home-stat-card"><span><i class="fa-solid fa-book-bookmark"></i></span><div><small>Total Koleksi</small><strong data-counter="<?= (int)($statistics['total_books'] ?? 0) ?>">0</strong><em>Eksemplar terdaftar</em></div></article>
                <article class="home-stat-card"><span><i class="fa-solid fa-users"></i></span><div><small>Total Anggota</small><strong data-counter="<?= (int)($statistics['total_members'] ?? 0) ?>">0</strong><em>Anggota perpustakaan</em></div></article>
                <article class="home-stat-card"><span><i class="fa-solid fa-hand-holding-hand"></i></span><div><small>Sedang Dipinjam</small><strong data-counter="<?= (int)($statistics['books_borrowed'] ?? 0) ?>">0</strong><em>Peminjaman aktif</em></div></article>
                <article class="home-stat-card"><span><i class="fa-solid fa-person-walking"></i></span><div><small>Pengunjung Hari Ini</small><strong data-counter="<?= (int)($statistics['visitors_today'] ?? 0) ?>">0</strong><em>Kunjungan saat ini</em></div></article>
            </div>
        </section>

        <!-- Koleksi Terbaru -->
        <section class="home-section" aria-labelledby="latest-catalog-title">
            <div class="home-section-header">
                <div><h2 id="latest-catalog-title">Katalog Terbaru</h2><p>Koleksi yang baru ditambahkan.</p></div>
                <a href="<?= base_url('opac') ?>">Lihat semua<i class="fa-solid fa-arrow-right"></i></a>
            </div>
            <?php if (!empty($featured_books)): ?>
                <div class="home-book-list">
                    <?php foreach (array_slice($featured_books, 0, 8) as $book): ?>
                        <?php $defaultCover = base_url('assets/img/default-cover.webp'); ?>
                        <?php $thumbUrl = get_catalog_thumb_url($book->CoverURL ?: '', 200, 340); ?>
                        <article class="home-book-card">
                            <a class="home-book-cover" href="<?= base_url('opac/detail/' . $book->ID) ?>">
                                <img src="<?= $thumbUrl ?>" alt="<?= esc($book->Title) ?>" loading="lazy"
                                     onerror="this.hidden=true;this.nextElementSibling.hidden=false">
                                <span class="home-cover-fallback" hidden><i class="fa-solid fa-book-open"></i><small>Cover tidak tersedia</small></span>
                            </a>
                            <div>
                                <h3><a href="<?= base_url('opac/detail/' . $book->ID) ?>" title="<?= esc($book->Title) ?>"><?= esc($book->Title) ?></a></h3>
                                <p title="<?= esc($book->Author) ?>"><?= esc($book->Author ?: 'Anonim') ?></p>
                                <small><?= esc($book->Publisher ?? '') ?></small>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="home-empty"><span><i class="fa-solid fa-book-open"></i></span><h3>Koleksi belum tersedia</h3><p>Koleksi buku masih belum ditambahkan.</p></div>
            <?php endif; ?>
        </section>


        <!-- Koleksi yang Sering Dipinjam -->
        <?php if (!empty($most_borrowed)): ?>
        <section class="home-section home-most-borrowed-section" aria-labelledby="most-borrowed-title">
            <div class="home-section-header">
                <div><h2 id="most-borrowed-title">Koleksi yang Sering Dipinjam</h2><p>Koleksi dengan peminjaman terbanyak.</p></div>
                <a href="<?= base_url('opac') ?>">Lihat semua<i class="fa-solid fa-arrow-right"></i></a>
            </div>
            <div class="home-book-list">
                <?php foreach ($most_borrowed as $mb):
                    $book    = $mb['book'];
                    $avail   = (int) $mb['avail_item'];
                    $total   = (int) $mb['total_item'];
                    $defaultCover = base_url('assets/img/default-cover.webp');
                    $thumbUrl = get_catalog_thumb_url($book['CoverURL'] ?: '', 200, 340);
                ?>
                    <article class="home-book-card">
                        <a class="home-book-cover" href="<?= base_url('opac/detail/' . $book['ID']) ?>">
                            <img src="<?= $thumbUrl ?>" alt="<?= esc($book['Title']) ?>" loading="lazy"
                                 onerror="this.hidden=true;this.nextElementSibling.hidden=false">
                            <span class="home-cover-fallback" hidden><i class="fa-solid fa-book-open"></i><small>Cover tidak tersedia</small></span>
                        </a>
                        <div>
                            <h3><a href="<?= base_url('opac/detail/' . $book['ID']) ?>" title="<?= esc($book['Title']) ?>"><?= esc($book['Title']) ?></a></h3>
                            <p><?= esc($book['Author'] ?: 'Anonim') ?></p>
                            <small class="home-book-publish-year"><?= (int) $mb['borrow_count'] ?> kali dipinjam</small>
                            <div class="home-book-availability <?= $avail > 0 ? 'home-book-avail-yes' : 'home-book-avail-no' ?>">
                                Tersedia <?= $avail ?> dari <?= $total ?> item
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>
        <?php endif; ?>

        <!-- Berita -->
        <section class="home-section home-news-section" aria-labelledby="news-title">
            <div class="home-section-header">
                <div><h2 id="news-title">Berita dan Pengumuman</h2><p>Informasi terbaru dari perpustakaan.</p></div>
                <a href="<?= base_url('news') ?>">Lihat semua<i class="fa-solid fa-arrow-right"></i></a>
            </div>
            <?php if (!empty($news)): ?>
                <div class="home-news-list">
                    <?php foreach ($news as $article): ?>
                        <?php $imgFile = base_url('uploads/berita/' . esc($article['file_cover'] ?: 'default.jpg')); ?>
                        <article class="home-news-card">
                            <a class="home-news-thumb" href="<?= base_url('news/detail/' . $article['id'] . '/' . $article['slug']) ?>">
                                <img src="<?= $imgFile ?>" alt="<?= esc($article['title']) ?>" loading="lazy"
                                     onerror="this.onerror=null;this.src='<?= base_url('assets/img/default-cover.webp') ?>'">
                            </a>
                            <div>
                                <span><i class="fa-regular fa-calendar me-1"></i><?= date('d M Y', strtotime($article['created_at'])) ?></span>
                                <h3><a href="<?= base_url('news/detail/' . $article['id'] . '/' . $article['slug']) ?>" title="<?= esc($article['title']) ?>"><?= esc($article['title']) ?></a></h3>
                                <p><i class="fa-regular fa-clock"></i> <?= strip_tags($article['content']) ?></p>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="home-empty"><span><i class="fa-regular fa-newspaper"></i></span><h3>Belum ada berita</h3><p>Belum ada berita yang dipublikasikan.</p></div>
            <?php endif; ?>
        </section>

    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script>
    $(document).ready(function() {
        // --- Banner dots (scroll-snap track) ---
        const $track = $('#homeBannerTrack');
        const $dots = $('#homeBannerDots button');
        if ($dots.length > 1 && $track[0]) {
            const setActive = (index) => {
                $dots.removeClass('is-active').eq(index).addClass('is-active');
            };
            $track.on('scroll', function() {
                const slideW = this.querySelector('.home-banner-slide').offsetWidth;
                const i = Math.round(this.scrollLeft / slideW);
                setActive(Math.min(i, $dots.length - 1));
            });
            $dots.on('click', function() {
                const i = parseInt($(this).data('slide'), 10);
                const slide = $track.find('.home-banner-slide')[i];
                if (slide && $track[0]) $track[0].scrollTo({ left: slide.offsetLeft, behavior: 'smooth' });
                setActive(i);
            });
            // --- Auto-rotate slideshow ---
            const $slides = $track.find('.home-banner-slide');
            let slideTimer = setInterval(nextSlide, 5000);
            function nextSlide() {
                const slideW = $slides[0].offsetWidth;
                const cur = Math.round($track[0].scrollLeft / slideW);
                const nxt = (cur + 1) % $slides.length;
                $track[0].scrollTo({ left: $slides[nxt].offsetLeft, behavior: 'smooth' });
                setActive(nxt);
            }
            function pauseAuto() { clearInterval(slideTimer); }
            function resumeAuto() { clearInterval(slideTimer); slideTimer = setInterval(nextSlide, 5000); }
            $track.on('mouseenter focusin', pauseAuto);
            $track.on('mouseleave focusout', resumeAuto);
            $dots.on('click', resumeAuto);
        }

        // --- Animated counters ---
        const counters = document.querySelectorAll('.home-stat-card strong[data-counter]');
        if ('IntersectionObserver' in window && counters.length) {
            const io = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (!entry.isIntersecting) return;
                    const el = entry.target;
                    const target = parseInt(el.getAttribute('data-counter'), 10) || 0;
                    const dur = 700, start = performance.now();
                    const step = (now) => {
                        const k = Math.min((now - start) / dur, 1);
                        el.textContent = Math.floor(target * (1 - Math.pow(1 - k, 3))).toLocaleString('id-ID');
                        if (k < 1) requestAnimationFrame(step); else el.textContent = target.toLocaleString('id-ID');
                    };
                    requestAnimationFrame(step);
                    io.unobserve(el);
                });
            }, { threshold: 0.4 });
            counters.forEach(el => io.observe(el));
        }

        // --- Search autocomplete ---
        let searchTimeout;
        const $suggBox = $('#homeSearchSuggestions');
        $('#homeSearchInput').on('input', function() {
            const query = $(this).val().trim();
            clearTimeout(searchTimeout);
            if (query.length >= 3) {
                searchTimeout = setTimeout(() => performAutoComplete(query), 300);
            } else {
                $suggBox.attr('hidden', '');
                $('#homeSearchInput').attr('aria-expanded', 'false');
            }
        });

        function performAutoComplete(query) {
            $.ajax({
                url: '<?= base_url('opac/searchBooks') ?>',
                method: 'GET',
                data: { q: query },
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success' && response.data.length) {
                        let html = '';
                        response.data.forEach(function(book) {
                            html += '<button type="button" data-title="' + $('<div>').text(book.Title).html() + '">' +
                                '<strong>' + $('<div>').text(book.Title).html() + '</strong>' +
                                '<small>' + $('<div>').text(book.Author || '').html() + '</small></button>';
                        });
                        $suggBox.html(html).removeAttr('hidden');
                        $('#homeSearchInput').attr('aria-expanded', 'true');
                    } else {
                        $suggBox.attr('hidden', '');
                        $('#homeSearchInput').attr('aria-expanded', 'false');
                    }
                }
            });
        }

        $suggBox.on('click', 'button', function() {
            $('#homeSearchInput').val($(this).data('title'));
            $suggBox.attr('hidden', '');
            $('#homeSearchInput').attr('aria-expanded', 'false');
            $('#homeSearchForm').submit();
        });

        $(document).on('click', function(e) {
            if (!$(e.target).closest('.home-search-field').length) {
                $suggBox.attr('hidden', '');
                $('#homeSearchInput').attr('aria-expanded', 'false');
            }
        });
    });
</script>
<?= $this->endSection() ?>