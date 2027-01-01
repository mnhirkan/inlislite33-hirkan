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
    $__judul = (string) ($news->title ?? '');
    $__penulis = (string) ($news->username ?? '');
    $__tgl = $__tanggal($news->created_at ?? null);
    $__sampul = trim((string) ($news->file_cover ?? '')) !== ''
        ? base_url('uploads/berita/' . $news->file_cover)
        : '';
    $__galeri = [];
    if (!empty($news->file_image)) {
        foreach (explode(',', (string) $news->file_image) as $__g) {
            $__g = trim($__g);
            if ($__g !== '') {
                $__galeri[] = base_url('uploads/berita/' . $__g);
            }
        }
    }
?>
<main class="news-detail-page">
    <div class="news-detail-shell">
        <header class="news-detail-header">
            <a href="<?= base_url('news') ?>" class="news-detail-back" aria-label="Kembali ke daftar berita">
                <i class="fas fa-arrow-left"></i>
            </a>
            <span class="news-detail-heading-icon" aria-hidden="true">
                <i class="fas fa-newspaper"></i>
            </span>
            <div class="news-detail-heading-copy">
                <h1>Detail Berita</h1>
                <p>Informasi dan kabar terbaru dari perpustakaan.</p>
            </div>
        </header>

        <div class="news-detail-layout">
            <article class="news-article-card">
                <header class="news-article-header">
                    <span class="news-article-label"><i class="fas fa-bookmark"></i>Berita</span>
                    <h2><?= esc($__judul) ?></h2>
                    <div class="news-article-meta" aria-label="Informasi publikasi">
                        <span><i class="fas fa-calendar-days"></i><?= esc($__tgl) ?></span>
                        <span><i class="fas fa-user"></i><?= esc($__penulis) ?></span>
                    </div>
                </header>

                <?php if ($__sampul !== '') : ?>
                    <figure class="news-article-cover">
                        <img src="<?= $__sampul ?>" alt="Sampul berita <?= esc($__judul) ?>" fetchpriority="high">
                    </figure>
                <?php endif ?>

                <div class="news-article-content">
                    <?= $news->content ?>
                </div>

                <?php if ($__galeri) : ?>
                    <section class="news-gallery" aria-label="Galeri foto berita">
                        <div class="news-gallery-heading">
                            <span aria-hidden="true"><i class="fas fa-images"></i></span>
                            <div>
                                <h3>Galeri foto</h3>
                                <p>Dokumentasi kegiatan terkait berita ini.</p>
                            </div>
                        </div>
                        <div class="news-gallery-grid">
                            <?php foreach ($__galeri as $__i => $__src) : ?>
                                <button type="button" class="news-gallery-item"
                                        data-gallery-image="<?= esc($__src) ?>"
                                        data-gallery-alt="Galeri foto <?= $__i + 1 ?>">
                                    <img src="<?= esc($__src) ?>" alt="Galeri foto <?= $__i + 1 ?>" loading="lazy">
                                    <span><i class="fas fa-expand"></i>Lihat</span>
                                </button>
                            <?php endforeach ?>
                        </div>
                    </section>
                <?php endif ?>
            </article>

            <aside class="news-detail-sidebar">
                <section class="news-side-card news-share-card">
                    <div class="news-side-heading">
                        <span aria-hidden="true"><i class="fas fa-share-nodes"></i></span>
                        <div>
                            <h2>Bagikan berita</h2>
                            <p>Kirim berita ini melalui kanal pilihan Anda.</p>
                        </div>
                    </div>
                    <div class="news-share-actions">
                        <button type="button" data-news-share="whatsapp"><i class="fab fa-whatsapp"></i><span>WhatsApp</span></button>
                        <button type="button" data-news-share="email"><i class="fas fa-envelope"></i><span>Email</span></button>
                        <button type="button" data-news-share="copy"><i class="fas fa-link"></i><span>Salin tautan</span></button>
                    </div>
                </section>

                <section class="news-side-card">
                    <div class="news-side-heading">
                        <span aria-hidden="true"><i class="fas fa-circle-info"></i></span>
                        <div><h2>Informasi berita</h2></div>
                    </div>
                    <dl class="news-publication-info">
                        <div><dt>Tanggal terbit</dt><dd><?= esc($__tgl) ?></dd></div>
                        <div><dt>Penulis</dt><dd><?= esc($__penulis) ?></dd></div>
                    </dl>
                </section>

                <section class="news-side-card news-navigation-card">
                    <div class="news-side-heading">
                        <span aria-hidden="true"><i class="fas fa-compass"></i></span>
                        <div><h2>Navigasi</h2></div>
                    </div>
                    <nav aria-label="Navigasi berita">
                        <a href="<?= base_url('news') ?>"><i class="fas fa-newspaper"></i><span>Lihat berita lainnya</span><i class="fas fa-chevron-right"></i></a>
                        <a href="<?= base_url() ?>"><i class="fas fa-house"></i><span>Kembali ke beranda</span><i class="fas fa-chevron-right"></i></a>
                    </nav>
                </section>
            </aside>
        </div>
    </div>
</main>

<div class="news-detail-toast" role="status" aria-live="polite" aria-atomic="true"></div>

<div class="modal fade news-gallery-modal" id="newsGalleryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Pratinjau gambar</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <img id="newsGalleryPreview" src="" alt="">
            </div>
        </div>
    </div>
</div>
<script>
    (function () {
        'use strict';

        const newsShareData = {"title":<?= json_encode($__judul) ?>,"url":<?= json_encode(current_url()) ?>};
        const toast = document.querySelector('.news-detail-toast');
        let toastTimer;

        function showToast(message, type) {
            if (!toast) return;
            window.clearTimeout(toastTimer);
            toast.textContent = message;
            toast.className = 'news-detail-toast is-visible' + (type ? ' is-' + type : '');
            toastTimer = window.setTimeout(function () {
                toast.className = 'news-detail-toast';
            }, 3000);
        }

        function fallbackCopy(text) {
            const helper = document.createElement('textarea');
            helper.value = text;
            helper.className = 'news-copy-helper';
            helper.setAttribute('readonly', '');
            document.body.appendChild(helper);
            helper.select();
            const copied = document.execCommand('copy');
            helper.remove();
            return copied;
        }

        function copyLink() {
            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(newsShareData.url)
                    .then(function () { showToast('Tautan berita berhasil disalin.', 'success'); })
                    .catch(function () {
                        const copied = fallbackCopy(newsShareData.url);
                        showToast(copied ? 'Tautan berita berhasil disalin.' : 'Tautan belum dapat disalin.', copied ? 'success' : 'error');
                    });
                return;
            }
            const copied = fallbackCopy(newsShareData.url);
            showToast(copied ? 'Tautan berita berhasil disalin.' : 'Tautan belum dapat disalin.', copied ? 'success' : 'error');
        }

        document.querySelectorAll('[data-news-share]').forEach(function (button) {
            button.addEventListener('click', function () {
                const action = button.dataset.newsShare;
                const shareText = newsShareData.title + '\n' + newsShareData.url;

                if (action === 'whatsapp') {
                    window.open('https://wa.me/?text=' + encodeURIComponent(shareText), '_blank', 'noopener');
                }
                if (action === 'email') {
                    window.location.href = 'mailto:?subject=' + encodeURIComponent('Berita: ' + newsShareData.title) + '&body=' + encodeURIComponent(shareText);
                }
                if (action === 'copy') copyLink();
            });
        });

        const galleryModalElement = document.getElementById('newsGalleryModal');
        const galleryPreview = document.getElementById('newsGalleryPreview');
        document.querySelectorAll('[data-gallery-image]').forEach(function (button) {
            button.addEventListener('click', function () {
                if (!galleryModalElement || !galleryPreview || !window.bootstrap) return;
                galleryPreview.src = button.dataset.galleryImage;
                galleryPreview.alt = button.dataset.galleryAlt;
                bootstrap.Modal.getOrCreateInstance(galleryModalElement).show();
            });
        });

        if (galleryModalElement && galleryPreview) {
            galleryModalElement.addEventListener('hidden.bs.modal', function () {
                galleryPreview.src = '';
                galleryPreview.alt = '';
            });
        }
    })();
</script>
<?= $this->endSection('content') ?>
