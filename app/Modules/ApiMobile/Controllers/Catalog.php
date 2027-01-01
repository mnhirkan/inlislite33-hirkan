<?php

namespace ApiMobile\Controllers;

use CodeIgniter\RESTful\ResourceController;
use CodeIgniter\API\ResponseTrait;

class Catalog extends ResourceController
{
    use ResponseTrait;

    protected $db;

    public function __construct()
    {
        $this->db = \db_connect();
    }

    private function jsonInput($key = null)
    {
        $body = $this->request->getJSON(true);
        if ($body === null) {
            $raw = $this->request->getBody();
            $body = json_decode($raw, true) ?? [];
        }
        if ($key === null) return $body;
        return $body[$key] ?? $this->request->getPost($key) ?? null;
    }

    private function httpGetJson(string $url, int $timeout = 12): ?array
    {
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL            => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_TIMEOUT        => $timeout,
            CURLOPT_USERAGENT      => 'InlisGo-Jendela/1.0',
        ]);
        $resp = curl_exec($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        if ($code !== 200 || empty($resp)) {
            return null;
        }
        $decoded = json_decode($resp, true);
        return is_array($decoded) ? $decoded : null;
    }

    private function isbn10To13(string $isbn10): ?string
    {
        if (strlen($isbn10) !== 10) return null;
        $core = '978' . substr($isbn10, 0, 9);
        if (!ctype_digit($core)) return null;
        $sum = 0;
        for ($i = 0; $i < 12; $i++) {
            $sum += (int) $core[$i] * ($i % 2 === 0 ? 1 : 3);
        }
        $check = (10 - ($sum % 10)) % 10;
        return $core . $check;
    }

    private function isbn13To10(string $isbn13): ?string
    {
        if (strlen($isbn13) !== 13 || !str_starts_with($isbn13, '978')) return null;
        $core = substr($isbn13, 3, 9);
        if (!ctype_digit($core)) return null;
        $sum = 0;
        for ($i = 0; $i < 9; $i++) {
            $sum += (int) $core[$i] * (10 - $i);
        }
        $rem = (11 - ($sum % 11)) % 11;
        $check = $rem === 10 ? 'X' : (string) $rem;
        return $core . $check;
    }

    public function isbnLookup()
    {
        $isbn = $this->jsonInput('isbn');
        if (empty($isbn)) {
            return $this->failValidationErrors('ISBN harus diisi');
        }
        $isbn = strtoupper(preg_replace('/[\s\-]/', '', (string) $isbn));
        if (!preg_match('/^(\d{9}[\dX]|\d{13})$/', $isbn)) {
            return $this->failValidationErrors('Format ISBN tidak valid');
        }

        $candidates = [$isbn];
        if (strlen($isbn) === 10) {
            $isbn13 = $this->isbn10To13($isbn);
            if ($isbn13) $candidates[] = $isbn13;
        } elseif (strlen($isbn) === 13) {
            $isbn10 = $this->isbn13To10($isbn);
            if ($isbn10) $candidates[] = $isbn10;
        }
        $candidates = array_values(array_unique($candidates));

        // 1) Cek katalog lokal INLISLite lebih dulu (instan)
        try {
            $placeholders = implode(',', array_fill(0, count($candidates), '?'));
            $local = $this->db->query(
                "SELECT Title, Author, Publisher, PublishLocation, PublishYear, PhysicalDescription, Subject, DeweyNo, CallNumber, CoverURL, ISBN
                 FROM catalogs
                 WHERE REPLACE(REPLACE(UPPER(ISBN), '-', ''), ' ', '') IN ({$placeholders})
                 LIMIT 1",
                $candidates
            )->getRowArray();

            if ($local && !empty($local['Title'])) {
                $subj = trim((string) ($local['Subject'] ?? ''));
                return $this->respond([
                    'status' => true,
                    'data'   => [
                        'title'            => $local['Title'] ?? '',
                        'subtitle'         => '',
                        'author'           => $local['Author'] ?? '',
                        'publisher'        => $local['Publisher'] ?? '',
                        'publish_location' => $local['PublishLocation'] ?? '',
                        'publish_year'     => $local['PublishYear'] ?? '',
                        'pages'            => $local['PhysicalDescription'] ?? '',
                        'subjects'         => $subj !== '' ? [$subj] : [],
                        'ddc'              => $local['DeweyNo'] ?? '',
                        'call_number'      => $local['CallNumber'] ?? '',
                        'cover_url'        => $local['CoverURL'] ?? '',
                        'description'      => '',
                        'isbn'             => $isbn,
                        'source'           => 'local',
                    ],
                ]);
            }
        } catch (\Throwable $e) {
        }

        // 2) Google Books API (non-blocking: jika gagal/limit lanjut ke sumber lain)
        $apiKey = trim((string) env('GOOGLE_BOOKS_API_KEY', ''));
        foreach ($candidates as $cand) {
            $url = "https://www.googleapis.com/books/v1/volumes?q=isbn:{$cand}" . ($apiKey !== '' ? "&key={$apiKey}" : '');
            $data = $this->httpGetJson($url, 12);
            if (!empty($data['items'][0]['volumeInfo'])) {
                $b = $data['items'][0]['volumeInfo'];
                $thumb = $b['imageLinks']['thumbnail'] ?? $b['imageLinks']['smallThumbnail'] ?? '';
                if ($thumb !== '' && str_starts_with($thumb, 'http://')) {
                    $thumb = 'https://' . substr($thumb, 7);
                }
                return $this->respond([
                    'status' => true,
                    'data'   => [
                        'title'        => $b['title'] ?? '',
                        'subtitle'     => $b['subtitle'] ?? '',
                        'author'       => implode(', ', $b['authors'] ?? []),
                        'publisher'    => $b['publisher'] ?? '',
                        'publish_year' => $b['publishedDate'] ?? '',
                        'pages'        => (string) ($b['pageCount'] ?? ''),
                        'subjects'     => $b['categories'] ?? [],
                        'description'  => mb_substr(strip_tags((string) ($b['description'] ?? '')), 0, 400),
                        'cover_url'    => $thumb,
                        'isbn'         => $isbn,
                        'source'       => 'google_books',
                    ],
                ]);
            }
        }

        // 3) OpenLibrary API
        $olKeys = implode(',', array_map(fn($c) => "ISBN:{$c}", $candidates));
        $olData = $this->httpGetJson("https://openlibrary.org/api/books?bibkeys={$olKeys}&jscmd=data&format=json", 12);
        if (!empty($olData)) {
            foreach ($candidates as $cand) {
                $key = 'ISBN:' . $cand;
                if (!empty($olData[$key])) {
                    $ob = $olData[$key];
                    $authors = array_values(array_filter(array_map(fn($a) => $a['name'] ?? '', $ob['authors'] ?? [])));
                    $pubs = array_values(array_filter(array_map(fn($p) => $p['name'] ?? '', $ob['publishers'] ?? [])));
                    $places = array_values(array_filter(array_map(fn($p) => $p['name'] ?? '', $ob['publish_places'] ?? [])));
                    $subs = array_values(array_filter(array_map(fn($s) => $s['name'] ?? '', array_slice($ob['subjects'] ?? [], 0, 5))));
                    $cover = $ob['cover']['large'] ?? $ob['cover']['medium'] ?? $ob['cover']['small'] ?? '';
                    $excerpt = $ob['excerpts'][0]['text'] ?? '';
                    return $this->respond([
                        'status' => true,
                        'data'   => [
                            'title'            => $ob['title'] ?? '',
                            'subtitle'         => $ob['subtitle'] ?? '',
                            'author'           => implode(', ', $authors),
                            'publisher'        => $pubs[0] ?? '',
                            'publish_location' => $places[0] ?? '',
                            'publish_year'     => $ob['publish_date'] ?? '',
                            'pages'            => (string) ($ob['number_of_pages'] ?? ''),
                            'subjects'         => $subs,
                            'description'      => mb_substr((string) $excerpt, 0, 400),
                            'cover_url'        => $cover,
                            'isbn'             => $isbn,
                            'source'           => 'openlibrary',
                        ],
                    ]);
                }
            }
        }

        // 4) Crossref API (bagus untuk buku akademik, monograf, & prosiding)
        foreach ($candidates as $cand) {
            $cr = $this->httpGetJson("https://api.crossref.org/works?filter=isbn:{$cand}&rows=1", 10);
            $item = $cr['message']['items'][0] ?? null;
            if (!empty($item['title'][0])) {
                $authors = [];
                foreach ($item['author'] ?? [] as $a) {
                    $full = trim(($a['given'] ?? '') . ' ' . ($a['family'] ?? ''));
                    if ($full !== '') $authors[] = $full;
                }
                $year = '';
                $dateParts = $item['published']['date-parts'][0] ?? $item['issued']['date-parts'][0] ?? [];
                if (!empty($dateParts[0])) {
                    $year = (string) $dateParts[0];
                }
                return $this->respond([
                    'status' => true,
                    'data'   => [
                        'title'            => (string) ($item['title'][0] ?? ''),
                        'subtitle'         => (string) ($item['subtitle'][0] ?? ''),
                        'author'           => implode(', ', $authors),
                        'publisher'        => (string) ($item['publisher'] ?? ''),
                        'publish_location' => (string) ($item['publisher-location'] ?? ''),
                        'publish_year'     => $year,
                        'pages'            => '',
                        'subjects'         => array_slice($item['subject'] ?? [], 0, 5),
                        'description'      => mb_substr(strip_tags((string) ($item['abstract'] ?? '')), 0, 400),
                        'cover_url'        => '',
                        'isbn'             => $isbn,
                        'source'           => 'crossref',
                    ],
                ]);
            }
        }

        return $this->failNotFound('ISBN tidak ditemukan di katalog lokal, Google Books, OpenLibrary, maupun Crossref. Gunakan Scan Halaman KDT (AI).');
    }

    private function buildCallNumber(string $ddc, string $author, string $title): string
    {
        $ddcTrim = trim($ddc);
        if ($ddcTrim === '') {
            return '';
        }
        $cleanAuthor = preg_replace('/[^A-Za-z\s]/', '', trim($author));
        $authorParts = preg_split('/\s+/', $cleanAuthor, -1, PREG_SPLIT_NO_EMPTY);
        $authorCode = !empty($authorParts)
            ? strtoupper(substr($authorParts[0], 0, 3))
            : strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $title) ?: 'XXX', 0, 3));
        $cleanTitle = preg_replace('/[^A-Za-z]/', '', ltrim($title));
        $titleChar = $cleanTitle !== '' ? strtolower(substr($cleanTitle, 0, 1)) : 'a';
        return trim("{$ddcTrim} {$authorCode} {$titleChar}");
    }

    public function aiSuggest()
    {
        $title       = trim((string) ($this->jsonInput('title') ?? ''));
        $subtitle    = trim((string) ($this->jsonInput('subtitle') ?? ''));
        $author      = trim((string) ($this->jsonInput('author') ?? ''));
        $rawSubjects = $this->jsonInput('subjects');
        $description = trim((string) ($this->jsonInput('description') ?? ''));

        if ($title === '') {
            return $this->failValidationErrors('Judul harus diisi');
        }

        $subjectsStr = is_array($rawSubjects)
            ? implode(', ', array_filter(array_map('strval', $rawSubjects)))
            : trim((string) ($rawSubjects ?? ''));

        $provider = env('AI_PROVIDER', 'openrouter');

        $ddcRanges = "000-099 Karya umum, Ilmu komputer (004-006), Informasi, Perpustakaan (020)
100-199 Filsafat, Psikologi (150), Etika (170)
200-299 Agama (Agama Islam = 297, Al-Quran = 297.122, Hadis = 297.124, Fikih = 297.14, Kristen = 220-280)
300-399 Ilmu sosial, Sosiologi (301), Politik (320), Ekonomi (330), Hukum (340), Administrasi (350), Pendidikan (370-379)
400-499 Bahasa (Bahasa Inggris = 420, Bahasa Arab = 492.7, Bahasa Indonesia = 499.221, Bahasa Daerah = 499.222)
500-599 Ilmu alam & Matematika (510 Matematika, 530 Fisika, 540 Kimia, 570 Biologi)
600-699 Teknologi & Ilmu terapan (610 Kedokteran/Kesehatan, 620 Teknik, 630 Pertanian, 640 Tata Boga/Rumah Tangga, 650 Manajemen/Bisnis/Akuntansi)
700-799 Kesenian, Musik (780), Olahraga & Rekreasi (796)
800-899 Kesusastraan (Sastra Inggris = 820, Sastra Indonesia / Novel / Puisi / Cerpen = 899.221)
900-999 Geografi (910), Biografi (920), Sejarah Umum (909), Sejarah Indonesia (959.8)";

        // Pecah judul & subjek menjadi kata kunci agar pencocokan ddc_reference efektif
        $ddcExamples = '';
        $matchedRef = null;
        try {
            $stopWords = ['dan', 'yang', 'untuk', 'dari', 'dalam', 'pada', 'dengan', 'buku', 'edisi', 'jilid', 'kelas', 'seri', 'dasar', 'pengantar', 'ilmu', 'teori', 'praktik', 'the', 'and', 'for', 'with', 'introduction'];
            $tokens = preg_split('/[^\p{L}\p{N}]+/u', strtolower($title . ' ' . $subjectsStr), -1, PREG_SPLIT_NO_EMPTY);
            $keywords = [];
            foreach ($tokens as $tok) {
                if (mb_strlen($tok) >= 3 && !in_array($tok, $stopWords, true)) {
                    $keywords[] = $tok;
                }
            }
            $keywords = array_slice(array_values(array_unique($keywords)), 0, 5);

            if (!empty($keywords)) {
                $builder = $this->db->table('ddc_reference')->select('ddc_code, subject')->where('active', 1);
                $builder->groupStart();
                foreach ($keywords as $idx => $kw) {
                    if ($idx === 0) {
                        $builder->like('subject', $kw)->orLike('keywords', $kw);
                    } else {
                        $builder->orLike('subject', $kw)->orLike('keywords', $kw);
                    }
                }
                $builder->groupEnd();
                $rowsRef = $builder->limit(8)->get()->getResultArray();
                if (!empty($rowsRef)) {
                    $matchedRef = $rowsRef[0];
                    $ddcExamples = "Referensi DDC dari katalog lokal:\n";
                    foreach ($rowsRef as $ex) {
                        $ddcExamples .= "- DDC {$ex['ddc_code']}: {$ex['subject']}\n";
                    }
                }
            }
        } catch (\Throwable $e) {
        }

        $prompt = "Anda adalah pustakawan ahli klasifikasi DDC (Dewey Decimal Classification) edisi terbaru standar Perpusnas RI. "
                . "Tentukan nomor DDC yang paling spesifik dan tepat (bisa 3 digit atau desimal seperti 005.133, 297.122, 371.3, 658.4, 899.221) serta subjek utama dalam Bahasa Indonesia.\n\n"
                . "Panduan ringkas DDC:\n{$ddcRanges}\n\n";

        if (!empty($ddcExamples)) {
            $prompt .= $ddcExamples . "\n";
        }

        $prompt .= "Judul: {$title}\n";
        if ($subtitle !== '')    $prompt .= "Anak judul: {$subtitle}\n";
        if ($author !== '')      $prompt .= "Pengarang: {$author}\n";
        if ($subjectsStr !== '') $prompt .= "Kategori/Subjek sumber: {$subjectsStr}\n";
        if ($description !== '') $prompt .= "Ringkasan: " . mb_substr($description, 0, 300) . "\n";

        $prompt .= "\nKembalikan HANYA JSON murni tanpa penjelasan: {\"ddc\": \"xxx.xx\", \"subject\": \"Subjek dalam Bahasa Indonesia\"}";

        $callGemini = function () use ($prompt): ?string {
            $apiKey = trim((string) env('GEMINI_API_KEY', ''));
            if ($apiKey === '') return null;
            $model = trim((string) env('GEMINI_MODEL', 'gemini-2.0-flash')) ?: 'gemini-2.0-flash';
            $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}";
            $ch = curl_init();
            curl_setopt_array($ch, [
                CURLOPT_URL            => $url,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_POST           => true,
                CURLOPT_POSTFIELDS     => json_encode([
                    'contents' => [['parts' => [['text' => $prompt]]]],
                    'generationConfig' => ['temperature' => 0.15, 'maxOutputTokens' => 200],
                ]),
                CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
                CURLOPT_TIMEOUT        => 10,
            ]);
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            if ($httpCode !== 200 || !$response) return null;
            $r = json_decode($response, true);
            return $r['candidates'][0]['content']['parts'][0]['text'] ?? null;
        };

        $callOpenRouter = function () use ($prompt): ?string {
            $apiKey = trim((string) env('OPENROUTER_API_KEY', ''));
            if ($apiKey === '') return null;
            $models = array_values(array_unique(array_filter([
                trim((string) env('OPENROUTER_DDC_MODEL', '')),
                'google/gemini-2.5-flash-lite',
                'openai/gpt-4o-mini',
                trim((string) env('OPENROUTER_MODEL', '')),
            ])));
            foreach ($models as $model) {
                $ch = curl_init();
                curl_setopt_array($ch, [
                    CURLOPT_URL            => 'https://openrouter.ai/api/v1/chat/completions',
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_SSL_VERIFYPEER => false,
                    CURLOPT_POST           => true,
                    CURLOPT_POSTFIELDS     => json_encode([
                        'model'       => $model,
                        'messages'    => [['role' => 'user', 'content' => $prompt]],
                        'temperature' => 0.15,
                        'max_tokens'  => 200,
                    ]),
                    CURLOPT_HTTPHEADER     => [
                        'Content-Type: application/json',
                        'Authorization: Bearer ' . $apiKey,
                        'HTTP-Referer: ' . base_url(),
                    ],
                    CURLOPT_TIMEOUT        => 18,
                ]);
                $response = curl_exec($ch);
                $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                curl_close($ch);
                if ($httpCode === 200 && $response) {
                    $r = json_decode($response, true);
                    $content = $r['choices'][0]['message']['content'] ?? null;
                    if (!empty($content)) {
                        return $content;
                    }
                }
            }
            return null;
        };

        $aiResponse = $provider === 'gemini'
            ? ($callGemini() ?? $callOpenRouter() ?? '')
            : ($callOpenRouter() ?? $callGemini() ?? '');

        $ddcResult = null;
        if ($aiResponse !== '') {
            $clean = trim($aiResponse);
            $clean = preg_replace('/^```(json)?\s*\n?/', '', $clean);
            $clean = preg_replace('/\n?```$/', '', $clean);
            if (preg_match('/\{[^{}]*\}/', $clean, $m)) {
                $clean = $m[0];
            }
            $parsed = json_decode($clean, true);
            if (json_last_error() === JSON_ERROR_NONE && !empty($parsed['ddc']) && !empty($parsed['subject'])) {
                $ddcResult = $parsed;
            }
        }

        // Fallback cerdas berbasis kata kunci bila API eksternal sedang gangguan
        if (!$ddcResult) {
            if ($matchedRef) {
                $ddcResult = ['ddc' => $matchedRef['ddc_code'], 'subject' => $matchedRef['subject']];
            } else {
                $hay = strtolower($title . ' ' . $subtitle);
                $rules = [
                    ['islam|quran|hadis|fiqih|dakwah|akhlak|agama|kristen|hindu|buddha', '297', 'Agama Islam'],
                    ['novel|cerpen|puisi|sastra|dongeng|roman|kisah|cerita', '899.221', 'Fiksi Indonesia'],
                    ['matematika|aljabar|geometri|statistik|fisika|kimia|biologi|sains|ipa', '500', 'Sains & Matematika'],
                    ['komputer|pemrograman|python|flutter|software|data|internet|ai|teknologi', '004', 'Ilmu Komputer & Informatika'],
                    ['ekonomi|bisnis|manajemen|akuntansi|keuangan|pajak|hukum|politik|pendidikan|guru|sekolah', '300', 'Ilmu Sosial & Pendidikan'],
                    ['sejarah|biografi|geografi|indonesia|pahlawan|nusantara', '959.8', 'Sejarah Indonesia'],
                    ['kesehatan|kedokteran|gizi|pertanian|mesin|masak|kuliner', '600', 'Teknologi & Ilmu Terapan'],
                    ['psikologi|filsafat|motivasi|pengembangan diri|karakter', '158', 'Psikologi Terapan'],
                    ['bahasa|kamus|inggris|indonesia|tata bahasa', '499.221', 'Bahasa Indonesia'],
                    ['seni|musik|lukis|olahraga|sepak|permainan', '700', 'Kesenian & Olahraga'],
                ];
                $ddcResult = ['ddc' => '000', 'subject' => 'Karya Umum'];
                foreach ($rules as [$pat, $code, $subj]) {
                    if (preg_match('/(' . $pat . ')/i', $hay)) {
                        $ddcResult = ['ddc' => $code, 'subject' => $subj];
                        break;
                    }
                }
            }
        }

        $callNo = $this->buildCallNumber((string) $ddcResult['ddc'], (string) $author, (string) $title);

        return $this->respond([
            'status' => true,
            'data'   => [
                'ddc'         => $ddcResult['ddc'],
                'subject'     => $ddcResult['subject'],
                'call_number' => $callNo,
            ],
        ]);
    }

    /**
     * Ekstrak data bibliografi + DDC + subjek dari foto halaman KDT (Katalog Dalam Terbitan)
     * atau halaman hak cipta / judul buku Indonesia via AI Vision.
     * Endpoint: POST api/mobile/catalog/ocr-kdt
     */
    public function ocrKdt()
    {
        $file = $this->request->getFile('image');
        if (!$file || !$file->isValid()) {
            return $this->failValidationErrors('Foto halaman KDT / judul buku tidak ditemukan.');
        }

        $mime = strtolower($file->getMimeType() ?: 'image/jpeg');
        if ($mime === 'image/jpg') {
            $mime = 'image/jpeg';
        }
        $allowed = ['image/jpeg', 'image/png', 'image/webp'];
        if (!in_array($mime, $allowed, true)) {
            return $this->failValidationErrors('Format gambar harus JPG, PNG, atau WEBP.');
        }

        $rawBytes = @file_get_contents($file->getTempName());
        if (!$rawBytes) {
            return $this->failServerError('Gagal membaca berkas gambar.');
        }
        $b64 = base64_encode($rawBytes);

        $prompt = "Ekstrak data bibliografi dari foto halaman KDT (Katalog Dalam Terbitan), halaman hak cipta, atau halaman judul buku ini. "
            . "Kembalikan HANYA JSON murni tanpa penjelasan:\n"
            . "{\"title\": \"Judul utama buku\", "
            . "\"subtitle\": \"Anak judul jika ada, atau kosong\", "
            . "\"author\": \"Nama pengarang/penulis/editor\", "
            . "\"publisher\": \"Nama penerbit\", "
            . "\"publish_location\": \"Kota terbit\", "
            . "\"publish_year\": \"Tahun terbit 4 digit\", "
            . "\"pages\": \"Jumlah halaman angka saja\", "
            . "\"isbn\": \"ISBN tanpa tanda hubung jika ada\", "
            . "\"ddc\": \"Nomor klasifikasi DDC jika tertulis di KDT (atau perkiraan DDC yang tepat)\", "
            . "\"subject\": \"Tajuk subjek utama dalam Bahasa Indonesia\"}";

        $textResult = null;
        $geminiKey = trim((string) env('GEMINI_API_KEY', ''));
        if ($geminiKey !== '') {
            $model = trim((string) env('GEMINI_MODEL', 'gemini-2.0-flash')) ?: 'gemini-2.0-flash';
            $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$geminiKey}";
            $ch = curl_init();
            curl_setopt_array($ch, [
                CURLOPT_URL            => $url,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_POST           => true,
                CURLOPT_POSTFIELDS     => json_encode([
                    'contents' => [[
                        'parts' => [
                            ['text' => $prompt],
                            ['inline_data' => ['mime_type' => $mime, 'data' => $b64]],
                        ],
                    ]],
                    'generationConfig' => ['temperature' => 0.1, 'maxOutputTokens' => 500],
                ]),
                CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
                CURLOPT_TIMEOUT        => 10,
            ]);
            $resp = curl_exec($ch);
            $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            if ($code === 200 && $resp) {
                $decoded = json_decode($resp, true);
                $textResult = $decoded['candidates'][0]['content']['parts'][0]['text'] ?? null;
            }
        }

        if (empty($textResult)) {
            $orKey = trim((string) env('OPENROUTER_API_KEY', ''));
            if ($orKey !== '') {
                $visionModels = array_values(array_unique(array_filter([
                    trim((string) env('OPENROUTER_VISION_MODEL', '')),
                    'google/gemini-2.5-flash-lite',
                    'openai/gpt-4o-mini',
                ])));
                foreach ($visionModels as $visionModel) {
                    $ch = curl_init();
                    curl_setopt_array($ch, [
                        CURLOPT_URL            => 'https://openrouter.ai/api/v1/chat/completions',
                        CURLOPT_RETURNTRANSFER => true,
                        CURLOPT_SSL_VERIFYPEER => false,
                        CURLOPT_POST           => true,
                        CURLOPT_POSTFIELDS     => json_encode([
                            'model' => $visionModel,
                            'messages' => [[
                                'role' => 'user',
                                'content' => [
                                    ['type' => 'text', 'text' => $prompt],
                                    ['type' => 'image_url', 'image_url' => ['url' => "data:{$mime};base64,{$b64}"]],
                                ],
                            ]],
                            'temperature' => 0.1,
                            'max_tokens' => 500,
                        ]),
                        CURLOPT_HTTPHEADER     => [
                            'Content-Type: application/json',
                            'Authorization: Bearer ' . $orKey,
                            'HTTP-Referer: ' . base_url(),
                        ],
                        CURLOPT_TIMEOUT        => 22,
                    ]);
                    $resp = curl_exec($ch);
                    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                    curl_close($ch);
                    if ($code === 200 && $resp) {
                        $decoded = json_decode($resp, true);
                        $candidate = $decoded['choices'][0]['message']['content'] ?? null;
                        if (!empty($candidate)) {
                            $textResult = $candidate;
                            break;
                        }
                    }
                }
            }
        }

        if (empty($textResult)) {
            return $this->failServerError('Layanan pembaca halaman KDT (AI Vision) sedang tidak dapat diakses.');
        }

        $clean = trim($textResult);
        $clean = preg_replace('/^```(json)?\s*\n?/', '', $clean);
        $clean = preg_replace('/\n?```$/', '', $clean);
        if (preg_match('/\{[\s\S]*\}/', $clean, $m)) {
            $clean = $m[0];
        }
        $parsed = json_decode($clean, true);
        if (json_last_error() !== JSON_ERROR_NONE || !is_array($parsed)) {
            return $this->failServerError('Gagal membaca teks halaman KDT, pastikan foto tajam dan tidak silau.');
        }

        $title = trim((string) ($parsed['title'] ?? ''));
        $author = trim((string) ($parsed['author'] ?? ''));
        $ddc = trim((string) ($parsed['ddc'] ?? ''));
        $callNo = $ddc !== '' ? $this->buildCallNumber($ddc, $author, $title) : '';

        return $this->respond([
            'status' => true,
            'data'   => [
                'title'            => $title,
                'subtitle'         => trim((string) ($parsed['subtitle'] ?? '')),
                'author'           => $author,
                'publisher'        => trim((string) ($parsed['publisher'] ?? '')),
                'publish_location' => trim((string) ($parsed['publish_location'] ?? '')),
                'publish_year'     => trim((string) ($parsed['publish_year'] ?? '')),
                'pages'            => preg_replace('/[^\d]/', '', (string) ($parsed['pages'] ?? '')),
                'isbn'             => strtoupper(preg_replace('/[\s\-]/', '', (string) ($parsed['isbn'] ?? ''))),
                'ddc'              => $ddc,
                'subject'          => trim((string) ($parsed['subject'] ?? '')),
                'call_number'      => $callNo,
            ],
        ]);
    }

    public function store()
    {
        log_message('error', '[CATALOG STORE] Called | Method: ' . $this->request->getMethod() . ' | Body: ' . substr($this->request->getBody(), 0, 500));
        $title = $this->jsonInput('title');
        if (empty($title)) {
            return $this->failValidationErrors('Judul harus diisi');
        }

        $author = $this->jsonInput('author') ?? '';
        $isbn   = $this->jsonInput('isbn') ?? '';
        $isbnClean = preg_replace('/[\s\-]/', '', trim($isbn));

        $existing = null;
        if (!empty($isbnClean) && strlen($isbnClean) >= 10) {
            $existing = $this->db->table('catalogs')
                ->where('ISBN', $isbnClean)
                ->get()->getRowArray();
            if (!$existing && !empty(trim($title))) {
                $existing = $this->db->table('catalogs')
                    ->where('Title', trim($title))
                    ->where('Author', trim($author))
                    ->get()->getRowArray();
            }
        } else {
            if (!empty(trim($title))) {
                $existing = $this->db->table('catalogs')
                    ->where('Title', trim($title))
                    ->where('Author', trim($author))
                    ->get()->getRowArray();
            }
        }

        if ($existing) {
            return $this->failValidationErrors('Katalog sudah ada (BIBID: ' . $existing['BIBID'] . ')');
        }

        $userId   = $this->request->user->user_id ?? 0;
        $branchId = $this->request->user->branch_id ?? 1;

        $subtitle            = $this->jsonInput('subtitle') ?? '';
        $publisher           = $this->jsonInput('publisher') ?? '';
        $publishLocation     = $this->jsonInput('publish_location') ?? '';
        $publishYear         = $this->jsonInput('publish_year') ?? '';
        $callNumber          = $this->jsonInput('call_number') ?? '';
        $deweyNo             = $this->jsonInput('dewey_no') ?? '';
        $subject             = $this->jsonInput('subject') ?? '';
        $subjectTag          = $this->jsonInput('subject_tag') ?? '650';
        $note                = $this->jsonInput('note') ?? '';
        $language            = $this->jsonInput('language') ?? 'ind';
        $edition             = $this->jsonInput('edition') ?? '';
        $penanggungJawab     = $this->jsonInput('penanggung_jawab') ?? '';
        $jenisIsi            = $this->jsonInput('jenis_isi') ?? '';
        $jenisMedia          = $this->jsonInput('jenis_media') ?? '';
        $jenisWadah          = $this->jsonInput('jenis_wadah') ?? '';
        $isRda               = (int)($this->jsonInput('is_rda') ?? 1);
        $isOpac              = (int)($this->jsonInput('is_opac') ?? 1);
        $jumlahHalaman       = $this->jsonInput('jumlah_halaman') ?? '';
        $ilustrasi           = $this->jsonInput('ilustrasi') ?? '';
        $dimensi             = $this->jsonInput('dimensi') ?? '';
        $bahanSertaan        = $this->jsonInput('bahan_sertaan') ?? '';

        $physicalParts = array_filter([$jumlahHalaman, $ilustrasi, $dimensi, $bahanSertaan]);
        $physicalDescription = implode('; ', $physicalParts);
        if (empty($physicalDescription)) {
            $physicalDescription = $this->jsonInput('physical_description') ?? '';
        }

        $fullTitle = $title;
        if (!empty($subtitle)) $fullTitle .= ' ' . $subtitle;

        $pubParts = array_filter([$publishLocation, $publisher]);
        $publikasi = implode(' : ', $pubParts);
        if (!empty($publishYear)) {
            $publikasi .= ($publikasi ? ', ' : '') . $publishYear;
        }

        $now       = date('Y-m-d H:i:s');
        $monthYear = date('my');

        $this->db->transBegin();
        try {
            $maxRow = $this->db->table('catalogs')->selectMax('id')->get()->getRowArray();
            $nextId = ($maxRow['id'] ?? 0) + 1;
            $controlNumber = 'INLIS' . str_pad($nextId, 15, '0', STR_PAD_LEFT);

            $bibidPrefix = '0010-' . $monthYear;
            $lastRow = $this->db->query(
                "SELECT BIBID FROM catalogs WHERE BIBID LIKE ? ORDER BY BIBID DESC LIMIT 1",
                [$bibidPrefix . '%']
            )->getRowArray();
            $bibidCounter = $lastRow ? (int) substr($lastRow['BIBID'], -6) + 1 : 1;
            $bibid = $bibidPrefix . str_pad($bibidCounter, 6, '0', STR_PAD_LEFT);

            $this->db->table('catalogs')->insert([
                'ControlNumber'       => $controlNumber,
                'BIBID'               => $bibid,
                'Title'               => $fullTitle,
                'Author'              => $author,
                'Edition'             => $edition,
                'Publisher'           => $publisher,
                'PublishLocation'     => $publishLocation,
                'PublishYear'         => $publishYear,
                'Publikasi'           => $publikasi,
                'Subject'             => $subject,
                'ISBN'                => $isbn,
                'CallNumber'          => $callNumber,
                'DeweyNo'             => $deweyNo,
                'Note'                => $note,
                'Languages'           => $language,
                'PhysicalDescription' => $physicalDescription,
                'Branch_id'           => $branchId,
                'Worksheet_id'        => 1,
                'IsRDA'               => $isRda,
                'IsOPAC'              => $isOpac,
                'CreateBy'            => $userId,
                'UpdateBy'            => $userId,
                'CreateDate'          => $now,
                'UpdateDate'          => $now,
                'CoverURL'            => '',
            ]);
            $catalogId = $this->db->insertID();
            if (!$catalogId) throw new \Exception('Gagal menyimpan katalog');

            $marcFields = [
                ['Tag' => '001', 'Value' => '$a ' . $controlNumber],
                ['Tag' => '005', 'Value' => '$a ' . $now],
                ['Tag' => '035', 'Value' => '$a ' . $bibid],
                ['Tag' => '245', 'Value' => '$a ' . $title . ($subtitle ? ' $b ' . $subtitle : '') . ($penanggungJawab ? ' $c ' . $penanggungJawab : ($author ? ' $c ' . $author : ''))],
                ['Tag' => '260', 'Value' => '$a ' . $publishLocation . ' $b ' . $publisher . ' $c ' . $publishYear],
                ['Tag' => '300', 'Value' => '$a ' . $physicalDescription],
                ['Tag' => '020', 'Value' => '$a ' . $isbn],
                ['Tag' => '082', 'Value' => '$a ' . $deweyNo],
                ['Tag' => '084', 'Value' => '$a ' . $callNumber],
            ];

            if (!empty($subject)) {
                $subjectTagCode = in_array($subjectTag, ['600', '650', '651']) ? $subjectTag : '650';
                $marcFields[] = ['Tag' => $subjectTagCode, 'Value' => '$a ' . $subject];
            }
            if (!empty($note)) {
                $marcFields[] = ['Tag' => '500', 'Value' => '$a ' . $note];
            }
            if (!empty($jenisIsi)) {
                $marcFields[] = ['Tag' => '336', 'Value' => '$a ' . $jenisIsi];
            }
            if (!empty($jenisMedia)) {
                $marcFields[] = ['Tag' => '337', 'Value' => '$a ' . $jenisMedia];
            }
            if (!empty($jenisWadah)) {
                $marcFields[] = ['Tag' => '338', 'Value' => '$a ' . $jenisWadah];
            }
            if (!empty($language)) {
                $marcFields[] = ['Tag' => '040', 'Indicator1' => '#', 'Indicator2' => '#', 'Value' => '$a ' . $language];
            }

            $ruasData = [];
            foreach ($marcFields as $m) {
                $ruasData[] = [
                    'Tag'        => $m['Tag'],
                    'Indicator1' => $m['Indicator1'] ?? '#',
                    'Indicator2' => $m['Indicator2'] ?? '#',
                    'CatalogId'  => $catalogId,
                    'Value'      => $m['Value'],
                    'CreateBy'   => $userId,
                    'CreateDate' => $now,
                    'UpdateBy'   => $userId,
                    'UpdateDate' => $now,
                    'Branch_id'  => $branchId,
                ];
            }
            $this->db->table('catalog_ruas')->insertBatch($ruasData);

            if ($this->db->transStatus() === false) throw new \Exception('Gagal menyimpan MARC');
            $this->db->transCommit();

            return $this->respond([
                'status'  => true,
                'message' => 'Katalog berhasil disimpan',
                'data'    => [
                    'id'             => (int) $catalogId,
                    'bibid'          => $bibid,
                    'control_number' => $controlNumber,
                    'title'          => $fullTitle,
                ],
            ]);
        } catch (\Exception $e) {
            log_message('error', '[CATALOG STORE] Exception: ' . $e->getMessage() . ' | File: ' . $e->getFile() . ':' . $e->getLine());
            $this->db->transRollback();
            return $this->failServerError($e->getMessage());
        }
    }


    public function detail($id = null)
    {
        if (empty($id)) {
            return $this->failValidationErrors('Catalog ID harus diisi');
        }

        $catalog = $this->db->table('catalogs')
            ->where('ID', $id)
            ->get()->getRowArray();

        if (!$catalog) {
            return $this->failNotFound('Katalog tidak ditemukan');
        }

        $collections = $this->db->query(
            "SELECT c.ID, c.NomorBarcode, c.CallNumber, c.IsKeranjang,
                cs.Name as status_name, c.Status_id,
                cli.LoanDate, cli.DueDate, cli.LoanStatus,
                m.MemberNo as borrower_no, m.Fullname as borrower_name, m.Phone as borrower_phone
            FROM collections c
            LEFT JOIN collectionstatus cs ON cs.ID = c.Status_id
            LEFT JOIN collectionloanitems cli ON cli.Collection_id = c.ID AND cli.LoanStatus = 'Loan'
            LEFT JOIN members m ON m.ID = cli.member_id
            WHERE c.Catalog_id = ?
            ORDER BY c.ID DESC",
            [$id]
        )->getResultArray();

        return $this->respond([
            'status' => true,
            'data'   => [
                'catalog'     => $catalog,
                'collections' => $collections,
            ],
        ]);
    }

    public function update($id = null)
    {
        if (empty($id)) {
            return $this->failValidationErrors('Catalog ID harus diisi');
        }

        $existing = $this->db->table('catalogs')->where('ID', $id)->get()->getRowArray();
        if (!$existing) {
            return $this->failNotFound('Katalog tidak ditemukan');
        }

        $userId = $this->request->user->user_id ?? 0;
        $now    = date('Y-m-d H:i:s');

        $title      = $this->jsonInput('title') ?? $existing['Title'];
        $subtitle   = $this->jsonInput('subtitle') ?? '';
        $author     = $this->jsonInput('author') ?? $existing['Author'];
        $publisher  = $this->jsonInput('publisher') ?? $existing['Publisher'];
        $publishLocation = $this->jsonInput('publish_location') ?? $existing['PublishLocation'];
        $publishYear     = $this->jsonInput('publish_year') ?? $existing['PublishYear'];
        $isbn            = $this->jsonInput('isbn') ?? $existing['ISBN'];
        $callNumber      = $this->jsonInput('call_number') ?? $existing['CallNumber'];
        $deweyNo         = $this->jsonInput('dewey_no') ?? $existing['DeweyNo'];
        $subject         = $this->jsonInput('subject') ?? $existing['Subject'];
        $note            = $this->jsonInput('note') ?? $existing['Note'];
        $language        = $this->jsonInput('language') ?? $existing['Languages'];
        $edition         = $this->jsonInput('edition') ?? $existing['Edition'];
        $physicalDescription = $this->jsonInput('physical_description') ?? $existing['PhysicalDescription'];

        $fullTitle = $title;
        if (!empty($subtitle)) $fullTitle .= ' ' . $subtitle;

        $pubParts = array_filter([$publishLocation, $publisher]);
        $publikasi = implode(' : ', $pubParts);
        if (!empty($publishYear)) {
            $publikasi .= ($publikasi ? ', ' : '') . $publishYear;
        }

        $this->db->transBegin();
        try {
            $this->db->table('catalogs')->where('ID', $id)->update([
                'Title'               => $fullTitle,
                'Author'              => $author,
                'Edition'             => $edition,
                'Publisher'           => $publisher,
                'PublishLocation'     => $publishLocation,
                'PublishYear'         => $publishYear,
                'Publikasi'           => $publikasi,
                'Subject'             => $subject,
                'ISBN'                => $isbn,
                'CallNumber'          => $callNumber,
                'DeweyNo'             => $deweyNo,
                'Note'                => $note,
                'Languages'           => $language,
                'PhysicalDescription' => $physicalDescription,
                'UpdateBy'            => $userId,
                'UpdateDate'          => $now,
            ]);

            $this->db->table('catalog_ruas')->where('CatalogId', $id)->delete();

            $marcFields = [
                ['Tag' => '001', 'Value' => '$a ' . $existing['ControlNumber']],
                ['Tag' => '005', 'Value' => '$a ' . $now],
                ['Tag' => '035', 'Value' => '$a ' . $existing['BIBID']],
                ['Tag' => '245', 'Value' => '$a ' . $title . ($subtitle ? ' $b ' . $subtitle : '') . ($author ? ' $c ' . $author : '')],
                ['Tag' => '260', 'Value' => '$a ' . $publishLocation . ' $b ' . $publisher . ' $c ' . $publishYear],
                ['Tag' => '300', 'Value' => '$a ' . $physicalDescription],
                ['Tag' => '020', 'Value' => '$a ' . $isbn],
                ['Tag' => '082', 'Value' => '$a ' . $deweyNo],
                ['Tag' => '084', 'Value' => '$a ' . $callNumber],
            ];
            if (!empty($subject)) {
                $marcFields[] = ['Tag' => '650', 'Value' => '$a ' . $subject];
            }
            if (!empty($note)) {
                $marcFields[] = ['Tag' => '500', 'Value' => '$a ' . $note];
            }

            $ruasData = [];
            foreach ($marcFields as $m) {
                $ruasData[] = [
                    'Tag'        => $m['Tag'],
                    'Indicator1' => '#',
                    'Indicator2' => '#',
                    'CatalogId'  => $id,
                    'Value'      => $m['Value'],
                    'CreateBy'   => $userId,
                    'CreateDate' => $now,
                    'UpdateBy'   => $userId,
                    'UpdateDate' => $now,
                ];
            }
            $this->db->table('catalog_ruas')->insertBatch($ruasData);

            if ($this->db->transStatus() === false) throw new \Exception('Gagal memperbarui');
            $this->db->transCommit();

            return $this->respond([
                'status'  => true,
                'message' => 'Katalog berhasil diperbarui',
                'data'    => ['id' => (int) $id, 'bibid' => $existing['BIBID'], 'title' => $fullTitle],
            ]);
        } catch (\Exception $e) {
            log_message('error', '[CATALOG STORE] Exception: ' . $e->getMessage() . ' | File: ' . $e->getFile() . ':' . $e->getLine());
            $this->db->transRollback();
            return $this->failServerError($e->getMessage());
        }
    }

    public function latest()
    {
        $page = max(1, (int)($this->request->getVar('page') ?: 1));
        $limit = (int)($this->request->getVar('limit') ?: 5);
        if ($limit < 1 || $limit > 50) $limit = 5;
        $offset = ($page - 1) * $limit;

        $selectCols = "cat.ID, cat.ControlNumber, cat.BIBID, cat.Title, cat.Author,
            cat.Publisher, cat.PublishYear, cat.ISBN, cat.CallNumber,
            cat.DeweyNo, cat.Subject, cat.Edition, cat.Languages,
            cat.PhysicalDescription, cat.Note, cat.IsOPAC,
            cat.PublishLocation, cat.CoverURL,
            (SELECT COUNT(*) FROM collections col WHERE col.Catalog_id = cat.ID) as total,
            (SELECT COUNT(*) FROM collections col WHERE col.Catalog_id = cat.ID AND col.Status_id = 1) as available";

        $total = (int) $this->db->query("SELECT COUNT(*) AS c FROM catalogs")
            ->getRow()->c;

        $results = $this->db->query(
            "SELECT $selectCols FROM catalogs cat
             ORDER BY cat.ID DESC
             LIMIT $limit OFFSET $offset"
        )->getResultArray();

        return $this->respond([
            'status' => true,
            'data'   => $results,
            'meta'   => [
                'page'  => $page,
                'limit' => $limit,
                'total' => $total,
                'pages' => (int) ceil($total / $limit),
            ],
        ]);
    }


    public function search()
    {
        $keyword = $this->request->getVar('keyword');
        if (empty($keyword) || strlen(trim($keyword)) < 1) {
            return $this->failValidationErrors('Kata kunci minimal 1 karakter');
        }

        $limit = (int)($this->request->getVar('limit') ?: 30);
        $keywordTrim = trim($keyword);
        $selectCols = "cat.ID, cat.ControlNumber, cat.BIBID, cat.Title, cat.Author,
            cat.Publisher, cat.PublishYear, cat.ISBN, cat.CallNumber,
            cat.DeweyNo, cat.Subject, cat.Edition, cat.Languages,
            cat.PhysicalDescription, cat.Note, cat.IsOPAC,
            cat.PublishLocation, cat.CoverURL,
            (SELECT COUNT(*) FROM collections col WHERE col.Catalog_id = cat.ID) as total,
            (SELECT COUNT(*) FROM collections col WHERE col.Catalog_id = cat.ID AND col.Status_id = 1) as available";

        $catalogIds = [];
        $barcodeMatches = $this->db->query(
            "SELECT Catalog_id FROM collections WHERE NomorBarcode LIKE ? AND active = 1 LIMIT ?",
            [$keywordTrim . '%', $limit]
        )->getResultArray();

        foreach ($barcodeMatches as $bm) {
            $cid = (int) $bm['Catalog_id'];
            if (!in_array($cid, $catalogIds)) {
                $catalogIds[] = $cid;
            }
        }

        if (!empty($catalogIds)) {
            $idList = implode(',', $catalogIds);
            $results = $this->db->query(
                "SELECT $selectCols FROM catalogs cat WHERE cat.ID IN ($idList) ORDER BY cat.Title ASC LIMIT $limit"
            )->getResultArray();

            if (!empty($results)) {
                return $this->respond([
                    'status' => true,
                    'data'   => $results,
                ]);
            }
        }

        $likeKeyword = '%' . $keywordTrim . '%';
        $results = $this->db->query(
            "SELECT $selectCols
            FROM catalogs cat
            WHERE cat.Title LIKE ?
               OR cat.Author LIKE ?
               OR cat.ISBN LIKE ?
               OR cat.BIBID LIKE ?
               OR cat.CallNumber LIKE ?
               OR cat.DeweyNo LIKE ?
            ORDER BY cat.Title ASC
            LIMIT $limit",
            [$likeKeyword, $likeKeyword, $likeKeyword, $likeKeyword, $likeKeyword, $likeKeyword]
        )->getResultArray();

        return $this->respond([
            'status' => true,
            'data'   => $results,
        ]);
    }


    public function collectionDetail($barcode = null)
    {
        if (empty($barcode)) {
            return $this->failValidationErrors('Barcode harus diisi');
        }

        $barcodeTrim = trim($barcode);

        $collection = $this->db->query(
            "SELECT c.*, cs.Name as status_name, cc.Name as category_name,
                cr.Name as rule_name, cm.Name as media_name,
                cl.Name as source_name, ll.Name as location_library_name,
                cat.Title, cat.Author, cat.ISBN, cat.BIBID, cat.CallNumber,
                cli.LoanDate, cli.DueDate, cli.LoanStatus,
                m.MemberNo as borrower_no, m.Fullname as borrower_name, m.Phone as borrower_phone
            FROM collections c
            LEFT JOIN collectionstatus cs ON cs.ID = c.Status_id
            LEFT JOIN collectioncategorys cc ON cc.ID = c.Category_id
            LEFT JOIN collectionrules cr ON cr.ID = c.Rule_id
            LEFT JOIN collectionmedias cm ON cm.ID = c.Media_id
            LEFT JOIN collectionsources cl ON cl.ID = c.Source_id
            LEFT JOIN location_library ll ON ll.ID = c.Location_Library_id
            LEFT JOIN catalogs cat ON cat.ID = c.Catalog_id
            LEFT JOIN collectionloanitems cli ON cli.Collection_id = c.ID AND cli.LoanStatus = 'Loan'
            LEFT JOIN members m ON m.ID = cli.member_id
            WHERE c.NomorBarcode LIKE ? AND c.active = 1
            LIMIT 1",
            [$barcodeTrim . '%']
        )->getRowArray();

        if (!$collection) {
            return $this->failNotFound('Eksemplar tidak ditemukan');
        }

        return $this->respond([
            'status' => true,
            'data'   => $collection,
        ]);
    }


    public function collectionUpdate($id = null)
    {
        if (empty($id)) {
            return $this->failValidationErrors('Collection ID harus diisi');
        }

        $existing = $this->db->table('collections')->where('ID', $id)->get()->getRowArray();
        if (!$existing) {
            return $this->failNotFound('Eksemplar tidak ditemukan');
        }

        $userId = $this->request->user->user_id ?? 0;
        $now    = date('Y-m-d H:i:s');

        $updateData = [
            'UpdateBy'   => $userId,
            'UpdateDate' => $now,
        ];

        $barcode = $this->jsonInput('NomorBarcode');
        if ($barcode !== null) {
            $barcodeTrim = trim($barcode);
            if (empty($barcodeTrim)) {
                return $this->failValidationErrors('Barcode tidak boleh kosong');
            }
            if ($barcodeTrim !== $existing['NomorBarcode']) {
                $dupCheck = $this->db->table('collections')
                    ->where('NomorBarcode', $barcodeTrim)
                    ->where('ID !=', $id)
                    ->get()->getRowArray();
                if ($dupCheck) {
                    return $this->failValidationErrors('Barcode "' . $barcodeTrim . '" sudah digunakan');
                }
            }
            $updateData['NomorBarcode'] = $barcodeTrim;
            $updateData['NoInduk'] = $barcodeTrim;
        }

        $callNumber = $this->jsonInput('CallNumber');
        if ($callNumber !== null) $updateData['CallNumber'] = trim($callNumber);

        $statusId = $this->jsonInput('status_id');
        if ($statusId !== null) $updateData['Status_id'] = (int) $statusId;
        $categoryId = $this->jsonInput('category_id');
        if ($categoryId !== null) $updateData['Category_id'] = (int) $categoryId;
        $ruleId = $this->jsonInput('rule_id');
        if ($ruleId !== null) $updateData['Rule_id'] = (int) $ruleId;
        $sourceId = $this->jsonInput('source_id');
        if ($sourceId !== null) $updateData['Source_id'] = (int) $sourceId;
        $mediaId = $this->jsonInput('media_id');
        if ($mediaId !== null) $updateData['Media_id'] = (int) $mediaId;
        $locationId = $this->jsonInput('location_id');
        if ($locationId !== null) $updateData['Location_id'] = (int) $locationId;
        $locationLibraryId = $this->jsonInput('location_library_id');
        if ($locationLibraryId !== null) $updateData['Location_Library_id'] = (int) $locationLibraryId;

        $isKeranjang = $this->jsonInput('is_keranjang');
        if ($isKeranjang !== null) {
            $updateData['IsKeranjang'] = (int) $isKeranjang;
        }

        $isQuarantine = $this->jsonInput('is_quarantine');
        if ($isQuarantine !== null) {
            $updateData['IsQUARANTINE'] = (int) $isQuarantine;
        }

        $this->db->table('collections')->where('ID', $id)->update($updateData);

        return $this->respond([
            'status'  => true,
            'message' => 'Eksemplar berhasil diperbarui',
            'data'    => [
                'id'           => (int) $id,
                'barcode'      => $updateData['NomorBarcode'] ?? $existing['NomorBarcode'],
                'is_keranjang' => (int) ($updateData['IsKeranjang'] ?? $existing['IsKeranjang']),
            ],
        ]);
    }

    public function addCollection($catalogId = null)
    {
        if (empty($catalogId)) {
            return $this->failValidationErrors('Catalog ID harus diisi');
        }

        $userId   = $this->request->user->user_id ?? 0;
        $branchId = $this->request->user->branch_id ?? 1;

        $sourceId          = $this->jsonInput('source_id');
        $mediaId           = $this->jsonInput('media_id');
        $categoryId        = $this->jsonInput('category_id');
        $statusId          = (int) ($this->jsonInput('status_id') ?? 1) ?: 1;
        $ruleId            = (int) ($this->jsonInput('rule_id') ?? 1) ?: 1;
        $locationId        = (int) ($this->jsonInput('location_id') ?? 0);
        $locationLibraryId = (int) ($this->jsonInput('location_library_id') ?? 0);
        $qty               = (int) ($this->jsonInput('qty') ?? 1);
        if ($qty < 1) $qty = 1;
        if ($qty > 50) $qty = 50;

        if (empty($sourceId) || empty($mediaId) || empty($categoryId)) {
            return $this->failValidationErrors('Source, Media, dan Category harus diisi');
        }

        if ($locationId <= 0) {
            $firstLoc = $this->db->table('locations')->select('ID, LocationLibrary_id')->orderBy('ID', 'ASC')->limit(1)->get()->getRowArray();
            $locationId = (int) ($firstLoc['ID'] ?? 479);
            if ($locationLibraryId <= 0) {
                $locationLibraryId = (int) ($firstLoc['LocationLibrary_id'] ?? 0);
            }
        } elseif ($locationLibraryId <= 0) {
            $locRow = $this->db->table('locations')->select('LocationLibrary_id')->where('ID', $locationId)->get()->getRowArray();
            $locationLibraryId = (int) ($locRow['LocationLibrary_id'] ?? 0);
        }
        if ($locationLibraryId <= 0) {
            $firstLib = $this->db->table('location_library')->select('ID')->orderBy('ID', 'ASC')->limit(1)->get()->getRowArray();
            $locationLibraryId = (int) ($firstLib['ID'] ?? 7);
        }

        $catalog = $this->db->table('catalogs')
            ->select('CallNumber')
            ->where('id', $catalogId)
            ->get()->getRowArray();
        if (!$catalog) return $this->failNotFound('Katalog tidak ditemukan');

        $callNumber = $catalog['CallNumber'] ?? '';
        $now        = date('Y-m-d H:i:s');

        $sourceRow = $this->db->table('collectionsources')
            ->select('Code')
            ->where('ID', $sourceId)
            ->get()->getRowArray();
        $sourceCode = ($sourceRow && trim((string)($sourceRow['Code'] ?? '')) !== '')
            ? trim((string)$sourceRow['Code'])
            : '001';

        $barcodePrefix = date('Y') . $sourceCode;

        $this->db->transBegin();
        try {
            $lastRow = $this->db->query(
                "SELECT NomorBarcode FROM collections WHERE NomorBarcode LIKE ? ORDER BY NomorBarcode DESC LIMIT 1",
                [$barcodePrefix . '%']
            )->getRowArray();
            $barcodeCounter = $lastRow ? (int) substr($lastRow['NomorBarcode'], -5) + 1 : 1;

            $createdIds = [];
            $createdBarcodes = [];

            for ($i = 0; $i < $qty; $i++) {
                do {
                    $barcode = $barcodePrefix . str_pad((string) $barcodeCounter, 5, '0', STR_PAD_LEFT);
                    $dup = $this->db->table('collections')->where('NomorBarcode', $barcode)->countAllResults() > 0;
                    $barcodeCounter++;
                } while ($dup);

                $this->db->table('collections')->insert([
                    'NomorBarcode'        => $barcode,
                    'NoInduk'             => $barcode,
                    'Catalog_id'          => $catalogId,
                    'Source_id'           => $sourceId,
                    'Media_id'            => $mediaId,
                    'Category_id'         => $categoryId,
                    'Status_id'           => $statusId,
                    'Rule_id'             => $ruleId,
                    'Location_id'         => $locationId,
                    'Location_Library_id' => $locationLibraryId,
                    'Branch_id'           => $branchId,
                    'CreateBy'            => $userId,
                    'UpdateBy'            => $userId,
                    'CreateDate'          => $now,
                    'UpdateDate'          => $now,
                    'CallNumber'          => $callNumber,
                    'IsKeranjang'         => 0,
                    'active'              => 1,
                ]);
                $collectionId = (int) $this->db->insertID();
                if (!$collectionId) throw new \Exception('Gagal menyimpan eksemplar');
                $createdIds[] = $collectionId;
                $createdBarcodes[] = $barcode;
            }

            if ($this->db->transStatus() === false) throw new \Exception('Gagal transaksi');

            $this->db->transCommit();
            return $this->respond([
                'status'  => true,
                'message' => $qty > 1 ? "{$qty} eksemplar berhasil ditambahkan" : 'Eksemplar berhasil ditambahkan',
                'data'    => [
                    'id'       => $createdIds[0],
                    'barcode'  => $createdBarcodes[0],
                    'qty'      => $qty,
                    'ids'      => $createdIds,
                    'barcodes' => $createdBarcodes,
                ],
            ]);
        } catch (\Exception $e) {
            log_message('error', '[CATALOG STORE] Exception: ' . $e->getMessage() . ' | File: ' . $e->getFile() . ':' . $e->getLine());
            $this->db->transRollback();
            return $this->failServerError($e->getMessage());
        }
    }

    public function worksheets()
    {
        $data = $this->db->table('worksheets')->select('id, name')->orderBy('name', 'ASC')->get()->getResultArray();
        return $this->respond(['status' => true, 'data' => $data]);
    }

    /**
     * Unggah foto sampul katalog dari aplikasi petugas.
     * Menerima multipart/form-data field "cover", menyimpan ke
     * public/uploads/katalog/ dan memperbarui catalogs.CoverURL.
     */
    public function uploadCover($id = null)
    {
        if (empty($id)) {
            return $this->failValidationErrors('Catalog ID harus diisi');
        }

        $existing = $this->db->table('catalogs')->where('ID', $id)->get()->getRowArray();
        if (!$existing) {
            return $this->failNotFound('Katalog tidak ditemukan');
        }

        $file = $this->request->getFile('cover');
        if (!$file || !$file->isValid()) {
            return $this->failValidationErrors('File sampul tidak valid / tidak dikirim');
        }

        $allowed = ['image/jpeg', 'image/png', 'image/webp', 'image/jpg'];
        if (!in_array(strtolower($file->getMimeType()), $allowed, true)) {
            return $this->failValidationErrors('Format harus JPG, PNG, atau WEBP');
        }
        if ($file->getSize() > 5 * 1024 * 1024) {
            return $this->failValidationErrors('Ukuran maksimal 5 MB');
        }

        $uploadPath = ROOTPATH . 'public/uploads/katalog/';
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0775, true);
        }

        $newName = $file->getRandomName();
        if (!$file->move($uploadPath, $newName)) {
            return $this->failServerError('Gagal menyimpan berkas');
        }

        $userId = $this->request->user->user_id ?? 0;
        $this->db->table('catalogs')->where('ID', $id)->update([
            'CoverURL'   => $newName,
            'UpdateBy'   => $userId,
            'UpdateDate' => date('Y-m-d H:i:s'),
        ]);

        return $this->respond([
            'status'  => true,
            'message' => 'Foto sampul berhasil diunggah',
            'data'    => [
                'catalog_id' => (int) $id,
                'cover_file' => $newName,
                'cover_url'  => base_url('uploads/katalog/' . $newName),
            ],
        ]);
    }
}
