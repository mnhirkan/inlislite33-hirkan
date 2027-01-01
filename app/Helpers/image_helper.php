<?php

/**
 * image_helper.php
 *
 * Global helper untuk konversi dan manipulasi gambar.
 * Load via: helper('image') atau tambahkan ke $helpers di Autoload.php
 */

if (!function_exists('convert_to_webp')) {
    /**
     * Konversi file gambar (JPG/PNG/GIF) ke format WebP.
     *
     * @param  string $sourcePath  Path lengkap ke file sumber.
     * @param  int    $quality     Kualitas WebP 0–100 (default 80).
     * @param  bool   $deleteSource Hapus file sumber setelah konversi (default true).
     * @return string|false        Path file WebP yang dihasilkan, atau false jika gagal.
     */
    function convert_to_webp(string $sourcePath, int $quality = 80, bool $deleteSource = true)
    {
        if (!file_exists($sourcePath)) {
            log_message('error', "[image_helper] File tidak ditemukan: {$sourcePath}");
            return false;
        }

        if (!function_exists('imagewebp')) {
            log_message('error', '[image_helper] Fungsi imagewebp tidak tersedia. Pastikan ekstensi GD aktif dengan dukungan WebP.');
            return false;
        }

        $info = @getimagesize($sourcePath);
        if ($info === false) {
            log_message('error', "[image_helper] Bukan file gambar valid: {$sourcePath}");
            return false;
        }

        switch ($info[2]) {
            case IMAGETYPE_JPEG:
                $image = @imagecreatefromjpeg($sourcePath);
                break;

            case IMAGETYPE_PNG:
                $image = @imagecreatefrompng($sourcePath);
                if ($image) {
                    // Pertahankan transparansi PNG
                    imagepalettetotruecolor($image);
                    imagealphablending($image, true);
                    imagesavealpha($image, true);
                }
                break;

            case IMAGETYPE_GIF:
                $image = @imagecreatefromgif($sourcePath);
                break;

            case IMAGETYPE_WEBP:
                // Sudah WebP, tidak perlu konversi
                return $sourcePath;

            default:
                log_message('warning', "[image_helper] Tipe gambar tidak didukung (type={$info[2]}): {$sourcePath}");
                return false;
        }

        if (!$image) {
            log_message('error', "[image_helper] Gagal membaca gambar: {$sourcePath}");
            return false;
        }

        $webpPath = preg_replace('/\.(jpg|jpeg|png|gif)$/i', '.webp', $sourcePath);

        // Jika nama file tidak berubah (ekstensi aneh), tambahkan .webp
        if ($webpPath === $sourcePath) {
            $webpPath = $sourcePath . '.webp';
        }

        $success = imagewebp($image, $webpPath, $quality);
        imagedestroy($image);

        if (!$success) {
            log_message('error', "[image_helper] Gagal menulis file WebP: {$webpPath}");
            return false;
        }

        if ($deleteSource && $sourcePath !== $webpPath && file_exists($sourcePath)) {
            unlink($sourcePath);
        }

        return $webpPath;
    }
}

if (!function_exists('is_webp_supported')) {
    /**
     * Cek apakah server mendukung konversi WebP via GD.
     *
     * @return bool
     */
    function is_webp_supported(): bool
    {
        if (!function_exists('gd_info')) {
            return false;
        }
        $info = gd_info();
        return !empty($info['WebP Support']);
    }
}

if (!function_exists('get_catalog_thumb_url')) {
    /**
     * Kembalikan URL thumbnail katalog berukuran kecil (WebP).
     * Thumbnail di-generate sekali, lalu di-cache sebagai file.
     *
     * @param  string $coverURL   Nama file cover di uploads/katalog/
     * @param  int    $width      Lebar thumbnail (default 200)
     * @param  int    $height     Tinggi thumbnail (default 240)
     * @return string             URL thumbnail (atau URL gambar asli jika GD tidak tersedia)
     */
    function get_catalog_thumb_url(string $coverURL, int $width = 200, int $height = 240): string
    {
        $default   = base_url('assets/img/default-cover.webp');

        if (empty($coverURL)) {
            return $default;
        }

        $uploadDir  = ROOTPATH . 'public/uploads/katalog/';
        $sourcePath = $uploadDir . $coverURL;

        if (!file_exists($sourcePath)) {
            return $default;
        }

        $stem      = pathinfo($coverURL, PATHINFO_FILENAME);
        $thumbName = "thumb_{$width}x{$height}_{$stem}.webp";
        $thumbPath = $uploadDir . $thumbName;

        if (!file_exists($thumbPath)) {
            // GD + WebP harus tersedia
            if (!function_exists('imagecreatetruecolor') || !function_exists('imagewebp')) {
                return base_url('uploads/katalog/' . $coverURL);
            }

            $info = @getimagesize($sourcePath);
            if (!$info) {
                return base_url('uploads/katalog/' . $coverURL);
            }

            $creators = [
                IMAGETYPE_JPEG => 'imagecreatefromjpeg',
                IMAGETYPE_PNG  => 'imagecreatefrompng',
                IMAGETYPE_GIF  => 'imagecreatefromgif',
                IMAGETYPE_WEBP => 'imagecreatefromwebp',
            ];
            $creator = $creators[$info[2]] ?? null;

            if (!$creator) {
                return base_url('uploads/katalog/' . $coverURL);
            }

            $src = @$creator($sourcePath);
            if (!$src) {
                return base_url('uploads/katalog/' . $coverURL);
            }

            // Pertahankan transparansi PNG
            if ($info[2] === IMAGETYPE_PNG) {
                imagepalettetotruecolor($src);
            }

            $origW = imagesx($src);
            $origH = imagesy($src);

            // Contain-fit: skala proporsional agar gambar penuh terlihat (tidak dipotong)
            $scale  = min($width / $origW, $height / $origH);
            $dstW   = (int) round($origW * $scale);
            $dstH   = (int) round($origH * $scale);
            $dstX   = (int) round(($width  - $dstW) / 2);
            $dstY   = (int) round(($height - $dstH) / 2);

            $thumb = imagecreatetruecolor($width, $height);

            // Background abu-abu sesuai CSS .book-cover
            $bg = imagecolorallocate($thumb, 226, 232, 240); // #e2e8f0
            imagefill($thumb, 0, 0, $bg);

            imagecopyresampled($thumb, $src, $dstX, $dstY, 0, 0, $dstW, $dstH, $origW, $origH);
            imagewebp($thumb, $thumbPath, 82);

            imagedestroy($src);
            imagedestroy($thumb);
        }

        return file_exists($thumbPath)
            ? base_url('uploads/katalog/' . $thumbName)
            : base_url('uploads/katalog/' . $coverURL);
    }
}

if (!function_exists('get_webp_filename')) {
    /**
     * Kembalikan nama file dengan ekstensi diganti .webp.
     *
     * @param  string $filename  Nama file asli (boleh hanya nama, boleh path penuh).
     * @return string
     */
    function get_webp_filename(string $filename): string
    {
        return preg_replace('/\.(jpg|jpeg|png|gif)$/i', '.webp', $filename) ?: $filename . '.webp';
    }
}

if (!function_exists('compress_cover_if_large')) {
    /**
     * Kompres file gambar agar ukurannya tidak melebihi $maxBytes.
     * File yang sudah kecil akan dikembalikan apa adanya (tanpa perubahan).
     *
     * @param  string      $path     Path lengkap file gambar (jpg/png/gif/webp).
     * @param  int         $maxBytes Batas ukuran hasil dalam byte (default 300 KB).
     * @return string|false          Path file hasil, atau false jika gagal.
     */
    function compress_cover_if_large(string $path, int $maxBytes = 307200)
    {
        if ($maxBytes <= 0 || !is_file($path)) {
            return false;
        }

        $size = @filesize($path);
        if ($size !== false && $size <= $maxBytes) {
            return $path;
        }

        if (!function_exists('imagecreatefromstring')) {
            return false;
        }

        $raw = @file_get_contents($path);
        if ($raw === false) {
            return false;
        }

        $src = @imagecreatefromstring($raw);
        if ($src === false) {
            return false;
        }

        $srcW     = imagesx($src);
        $srcH     = imagesy($src);
        $useWebp  = is_webp_supported();
        $scales   = [1.0, 0.85, 0.7, 0.55, 0.4, 0.3];
        $qualities = [85, 75, 65, 55, 45, 35, 25];
        $best     = null;
        $bestSize = PHP_INT_MAX;

        foreach ($scales as $scale) {
            $w = max(1, (int) round($srcW * $scale));
            $h = max(1, (int) round($srcH * $scale));

            $canvas = imagecreatetruecolor($w, $h);
            if ($canvas === false) {
                continue;
            }

            if ($useWebp) {
                // Pertahankan transparansi (WebP mendukung alpha)
                imagealphablending($canvas, false);
                imagesavealpha($canvas, true);
                $transparent = imagecolorallocatealpha($canvas, 0, 0, 0, 127);
                imagefilledrectangle($canvas, 0, 0, $w, $h, $transparent);
                imagealphablending($canvas, true);
            } else {
                // JPEG tidak punya alpha: ratakan ke latar putih
                $bg = imagecolorallocate($canvas, 255, 255, 255);
                imagefilledrectangle($canvas, 0, 0, $w, $h, $bg);
            }

            imagecopyresampled($canvas, $src, 0, 0, 0, 0, $w, $h, $srcW, $srcH);

            foreach ($qualities as $quality) {
                ob_start();
                $ok  = $useWebp ? imagewebp($canvas, null, $quality) : imagejpeg($canvas, null, $quality);
                $bin = ob_get_clean();

                if (!$ok || $bin === '') {
                    continue;
                }

                $len = strlen($bin);
                if ($len < $bestSize) {
                    $best     = $bin;
                    $bestSize = $len;
                }

                if ($len <= $maxBytes) {
                    imagedestroy($canvas);
                    imagedestroy($src);

                    return compress_cover_if_large__save($path, $bin, $useWebp);
                }
            }

            imagedestroy($canvas);
        }

        imagedestroy($src);

        if ($best !== null) {
            return compress_cover_if_large__save($path, $best, $useWebp);
        }

        return false;
    }
}

if (!function_exists('compress_cover_if_large__save')) {
    /**
     * Tulis hasil kompresi ke $path (ganti ekstensi sesuai format keluaran),
     * lalu hapus file aslinya bila nama berubah.
     *
     * @param  string $path    Path file asal.
     * @param  string $binary  Isi file hasil kompresi.
     * @param  bool   $useWebp Format keluaran: WebP jika didukung, selain itu JPG.
     * @return string|false    Path file hasil.
     */
    function compress_cover_if_large__save(string $path, string $binary, bool $useWebp)
    {
        $ext = $useWebp ? 'webp' : 'jpg';
        $newPath = preg_replace('/\.(jpg|jpeg|png|gif|webp)$/i', '.' . $ext, $path);

        if ($newPath === null || $newPath === '' || $newPath === $path) {
            $newPath = $path . '.' . $ext;
        }

        if (@file_put_contents($newPath, $binary) === false) {
            return false;
        }

        if ($newPath !== $path && is_file($path)) {
            @unlink($path);
        }

        return $newPath;
    }
}
