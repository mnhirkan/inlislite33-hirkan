<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kartu Anggota Perpustakaan - Bagian Belakang</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;900&display=swap" rel="stylesheet">
    <style>
        /* --- Print Styles untuk PDF --- */
        @media print {
            * {
                -webkit-print-color-adjust: exact !important;
                color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            
            body {
                margin: 0;
                padding: 0;
                background-color: white !important;
                width: 100vw;
                height: 100vh;
                overflow: hidden;
            }
            
            .workspace-header, .controls, .upload-section, .preview-label {
                display: none !important;
            }

            .workspace, .preview-column, .preview-card, .preview-stage, .preview-viewport, .preview-scaler {
                display: block !important;
                position: static !important;
                width: auto !important;
                height: auto !important;
                padding: 0 !important;
                margin: 0 !important;
                background: transparent !important;
                box-shadow: none !important;
                transform: none !important;
                border: none !important;
            }
            
            .status {
                display: none !important;
            }
            
            .card-container {
                margin: 0 !important;
                box-shadow: none !important;
                page-break-inside: avoid !important;
                page-break-before: avoid !important;
                page-break-after: avoid !important;
                width: 1004px !important;
                height: 618px !important;
                transform: scale(0.8);
                transform-origin: center center;
                position: absolute;
                top: 50%;
                left: 50%;
                margin-left: -402px;
                margin-top: -247px;
            }
            
            @page {
                margin: 0;
                size: landscape;
            }
        }

        /* --- Base Styles --- */
        *, *::before, *::after {
            box-sizing: border-box;
        }

        body {
            background-color: #f1f5f9;
            color: #0f172a;
            min-height: 100vh;
            margin: 0;
            font-family: 'Inter', sans-serif;
            padding: 20px 24px 36px;
        }

        .page-shell {
            max-width: 1440px;
            margin: 0 auto;
        }

        .workspace-header {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 16px 20px;
            margin-bottom: 20px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
        }

        .workspace-title {
            margin: 0;
            font-size: 18px;
            font-weight: 700;
            color: #0f172a;
        }

        .workspace-subtitle {
            margin: 3px 0 0;
            font-size: 13px;
            color: #64748b;
        }

        .workspace {
            display: grid;
            grid-template-columns: minmax(340px, 460px) minmax(0, 1fr);
            gap: 22px;
            align-items: start;
        }

        /* --- Upload / Settings Section --- */
        .upload-section {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            padding: 20px;
            border-radius: 16px;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.05);
            text-align: left;
        }

        .settings-card + .settings-card {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
        }

        .upload-section h3 {
            color: #0f172a;
            margin: 0 0 14px;
            font-size: 15px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .form-grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .form-field {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .form-field.full {
            grid-column: 1 / -1;
        }

        .form-field label {
            font-weight: 600;
            font-size: 12.5px;
            color: #334155;
        }

        .form-field input[type="text"],
        .form-field textarea {
            width: 100%;
            padding: 9px 11px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-family: inherit;
            font-size: 13px;
            color: #0f172a;
            background: #ffffff;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .form-field input[type="text"]:focus,
        .form-field textarea:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }

        .btn-save-primary {
            margin-top: 14px;
            width: 100%;
            background: #16a34a;
            color: #ffffff;
            border: none;
            padding: 11px 18px;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 700;
            font-size: 13.5px;
            transition: background 0.2s;
        }

        .btn-save-primary:hover {
            background: #15803d;
        }

        .upload-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-bottom: 14px;
        }

        .upload-item {
            padding: 12px;
            border: 1.5px dashed #cbd5e1;
            border-radius: 10px;
            background: #f8fafc;
            transition: all 0.2s ease;
        }

        .upload-item:hover {
            border-color: #16a34a;
            background: #f0fdf4;
        }

        .upload-item label {
            display: block;
            font-weight: 600;
            font-size: 12.5px;
            margin-bottom: 6px;
            color: #334155;
        }

        .upload-item input[type="file"] {
            width: 100%;
            font-size: 11.5px;
            border: none;
            background: transparent;
        }

        /* Color Picker Section */
        .color-section {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
            margin-top: 14px;
            padding: 12px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
        }

        .color-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
            text-align: center;
        }

        .color-item label {
            font-weight: 600;
            font-size: 12px;
            color: #334155;
        }

        .color-item input[type="color"] {
            width: 40px;
            height: 40px;
            border: 2px solid #ffffff;
            border-radius: 50%;
            cursor: pointer;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.14);
        }

        /* Preset Colors */
        .preset-colors {
            display: flex;
            gap: 8px;
            justify-content: flex-start;
            margin-top: 14px;
            flex-wrap: wrap;
        }

        .preset-color {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            cursor: pointer;
            border: 2.5px solid #ffffff;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.18);
            transition: transform 0.2s;
        }

        .preset-color:hover {
            transform: scale(1.12);
        }

        .utility-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 14px;
        }

        .utility-actions button {
            flex: 1 1 auto;
            color: #ffffff;
            border: none;
            padding: 8px 12px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 12.5px;
            font-weight: 600;
        }

        /* --- Controls Section --- */
        .controls {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin: 0;
        }

        .controls button {
            background-color: #16a34a;
            color: white;
            padding: 9px 15px;
            border: none;
            border-radius: 9px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            transition: background-color 0.2s;
        }

        .controls button:hover {
            background-color: #15803d;
        }

        .download-btn {
            background-color: #2563eb !important;
        }

        .download-btn:hover {
            background-color: #1d4ed8 !important;
        }

        /* --- Preview Column --- */
        .preview-column {
            position: sticky;
            top: 20px;
            min-width: 0;
        }

        .preview-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            padding: 18px 20px 22px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.06);
        }

        .preview-label {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 14px;
            font-size: 12px;
            font-weight: 700;
            color: #475569;
            letter-spacing: 0.06em;
        }

        .preview-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #f1f5f9;
            color: #334155;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 600;
        }

        .preview-badge-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #16a34a;
        }

        .preview-stage {
            background-color: #f8fafc;
            background-image: radial-gradient(#cbd5e1 1px, transparent 1px);
            background-size: 16px 16px;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 18px;
        }

        .preview-viewport {
            width: 100%;
            overflow: hidden;
            position: relative;
        }

        .preview-scaler {
            width: 1004px;
            height: 618px;
            transform-origin: top left;
        }

        /* Segmented Tabs */
        .editor-tabs {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4px;
            background: #f1f5f9;
            padding: 4px;
            border-radius: 12px;
            margin-bottom: 18px;
        }

        .editor-tab-btn {
            border: none;
            background: transparent;
            color: #64748b;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            padding: 9px 12px;
            border-radius: 9px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .editor-tab-btn.active {
            background: #ffffff;
            color: #0f172a;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.08);
        }

        .tab-panel {
            display: none;
        }

        .tab-panel.active {
            display: block;
        }

        .editor-footer {
            margin-top: 18px;
            padding-top: 16px;
            border-top: 1px solid #e2e8f0;
        }

        /* --- Card Container --- */
        .card-container {
            width: 1004px;
            height: 618px;
            /* Default background */
            background: linear-gradient(135deg, #f4c430 0%, #f8c43a 50%, #e0a818 100%);
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            border-radius: 24px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 60px;
            box-sizing: border-box;
            position: relative;
            overflow: hidden;
            min-height: 618px;
            max-height: 618px;
            min-width: 1004px;
            max-width: 1004px;
        }

        /* Color overlay for background tinting */
        .card-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: var(--overlay-color, rgba(244, 196, 48, 0.3));
            z-index: 1;
            transition: background 0.3s ease;
        }

        /* --- Decorative Elements --- */
        .decorative-shape {
            position: absolute;
            z-index: 2;
            opacity: 0.1;
        }

        .shape-1 {
            top: -50px;
            right: -50px;
            width: 200px;
            height: 200px;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 50%;
            animation: float 8s ease-in-out infinite;
        }

        .shape-2 {
            bottom: -30px;
            left: -30px;
            width: 150px;
            height: 150px;
            background: rgba(255, 255, 255, 0.12);
            border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%;
            animation: rotate 15s linear infinite;
        }

        .shape-3 {
            top: 40%;
            left: -20px;
            width: 80px;
            height: 80px;
            background: rgba(255, 255, 255, 0.08);
            transform: rotate(45deg);
            animation: pulse 6s ease-in-out infinite;
        }

        /* Animations */
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
        }

        @keyframes rotate {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        @keyframes pulse {
            0%, 100% { opacity: 0.08; transform: rotate(45deg) scale(1); }
            50% { opacity: 0.15; transform: rotate(45deg) scale(1.1); }
        }

        /* --- Content Sections --- */
        .terms-section {
            z-index: 10;
            position: relative;
        }

        .terms-title {
            font-size: 30px;
            font-weight: 800;
            color: #1e293b;
            margin: 0 0 28px;
            text-align: left;
            letter-spacing: 0.04em;
            display: inline-block;
            padding-bottom: 10px;
            border-bottom: 3px solid rgba(255, 255, 255, 0.45);
        }

        .terms-list {
            list-style: none;
            padding: 0;
            margin: 0;
            counter-reset: item;
        }

        .terms-list li {
            font-size: 22px;
            font-weight: 500;
            color: #1e293b;
            margin-bottom: 16px;
            line-height: 1.45;
            display: flex;
            align-items: flex-start;
            gap: 14px;
        }

        .terms-list li::before {
            content: counter(item);
            counter-increment: item;
            font-weight: 700;
            font-size: 15px;
            color: inherit;
            background: rgba(255, 255, 255, 0.42);
            border: 1.5px solid rgba(255, 255, 255, 0.65);
            width: 30px;
            height: 30px;
            min-width: 30px;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-top: 2px;
        }

        /* --- Separator Line --- */
        .separator {
            width: 100%;
            height: 2px;
            background: linear-gradient(90deg, transparent 0%, rgba(30, 41, 59, 0.45) 20%, rgba(30, 41, 59, 0.45) 80%, transparent 100%);
            margin: 22px 0;
            z-index: 10;
            position: relative;
        }

        /* --- Footer Section --- */
        .footer-section {
            text-align: center;
            z-index: 10;
            position: relative;
        }

        .office-name {
            font-size: 26px;
            font-weight: 800;
            color: #1e293b;
            margin-bottom: 6px;
            line-height: 1.3;
        }

        .office-address {
            font-size: 18px;
            font-weight: 500;
            color: #1e293b;
            opacity: 0.85;
        }

        /* --- Status Messages --- */
        .status {
            margin-top: 20px;
            padding: 10px;
            border-radius: 5px;
            text-align: center;
            font-weight: 600;
        }

        .status.success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .status.error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        /* --- Responsive Design --- */
        @media (max-width: 1080px) {
            .workspace {
                grid-template-columns: 1fr;
            }
            .preview-column {
                position: static;
            }
        }

        @media (max-width: 540px) {
            body {
                padding: 12px;
            }
            .form-grid-2,
            .upload-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
<div class="page-shell">
    <div class="workspace-header">
        <div>
            <h1 class="workspace-title">Studio Kartu Belakang Anggota</h1>
            <p class="workspace-subtitle">Sesuaikan teks syarat &amp; ketentuan, warna, serta latar belakang kartu secara real-time.</p>
        </div>
        <div class="controls">
            <button onclick="printCard()">Print PDF</button>
            <button onclick="generatePDFWithLibrary()" class="download-btn">Generate PDF</button>
            <button onclick="downloadAsHTML()" class="download-btn">Download HTML</button>
        </div>
    </div>

    <div id="status"></div>

    <div class="workspace">
        <div class="upload-section">
            <div class="editor-tabs">
                <button type="button" class="editor-tab-btn active" onclick="switchEditorTab('text', this)">Teks &amp; Konten</button>
                <button type="button" class="editor-tab-btn" onclick="switchEditorTab('design', this)">Desain &amp; Warna</button>
            </div>

            <div class="tab-panel active" id="tabPanelText">
                <h3>Penyesuaian Teks Kartu</h3>
                <div class="form-grid-2">
                    <div class="form-field">
                        <label for="kbJudul">Judul Kartu Belakang</label>
                        <input type="text" id="kbJudul" value="<?= esc($kb_judul ?? 'SYARAT DAN KETENTUAN') ?>" oninput="syncCardBackText()">
                    </div>
                    <div class="form-field">
                        <label for="kbNama">Nama Perpustakaan (Footer)</label>
                        <input type="text" id="kbNama" value="<?= esc($perpus_name ?? '') ?>" oninput="syncCardBackText()">
                    </div>
                    <div class="form-field full">
                        <label for="kbTeks">Daftar Poin Syarat &amp; Ketentuan (1 poin per baris)</label>
                        <textarea id="kbTeks" rows="6" oninput="syncCardBackText()"><?= esc($kb_teks ?? '') ?></textarea>
                    </div>
                    <div class="form-field full">
                        <label for="kbAlamat">Alamat / Keterangan Footer</label>
                        <input type="text" id="kbAlamat" value="<?= esc($lokasi_perpustakaan ?? '') ?>" oninput="syncCardBackText()">
                    </div>
                </div>
            </div>

            <div class="tab-panel" id="tabPanelDesign">
                <h3>Latar Belakang &amp; Palet Warna</h3>
                <div class="upload-grid">
                    <div class="upload-item">
                        <label for="bgImage">Upload Gambar Latar</label>
                        <input type="file" id="bgImage" accept="image/*" onchange="loadBackgroundImage(event)">
                        <small style="color: #64748b; display: block; margin-top: 4px; font-size: 11px;">JPG, PNG, GIF</small>
                    </div>
                    <div class="upload-item">
                        <label for="bgColorPicker">Warna Latar Solid</label>
                        <input type="color" id="bgColorPicker" value="#f4c430" onchange="changeBackgroundColor(this.value)" style="width: 100%; height: 40px; border: none; border-radius: 8px; cursor: pointer;">
                    </div>
                </div>

                <div class="color-section">
                    <div class="color-item">
                        <label for="overlayColor">Overlay</label>
                        <input type="color" id="overlayColor" value="#f4c430" onchange="changeOverlayColor(this.value)">
                    </div>
                    <div class="color-item">
                        <label for="overlayOpacity">Opacity (<span id="opacityValue">30%</span>)</label>
                        <input type="range" id="overlayOpacity" min="0" max="100" value="30" onchange="changeOverlayOpacity(this.value)" style="width: 100%;">
                    </div>
                    <div class="color-item">
                        <label for="textColor">Warna Teks</label>
                        <input type="color" id="textColor" value="#1e293b" onchange="changeTextColor(this.value)">
                    </div>
                </div>

                <div class="preset-colors">
                    <div class="preset-color" style="background: linear-gradient(135deg, #f4c430, #e0a818);" onclick="applyPresetGradient('linear-gradient(135deg, #f4c430 0%, #f8c43a 50%, #e0a818 100%)', '#f4c430')" title="Kuning Emas (Default)"></div>
                    <div class="preset-color" style="background: linear-gradient(135deg, #10b981, #047857);" onclick="applyPresetGradient('linear-gradient(135deg, #10b981 0%, #047857 100%)', '#10b981')" title="Emerald"></div>
                    <div class="preset-color" style="background: linear-gradient(135deg, #3b82f6, #1d4ed8);" onclick="applyPresetGradient('linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%)', '#3b82f6')" title="Ocean Blue"></div>
                    <div class="preset-color" style="background: linear-gradient(135deg, #6366f1, #4338ca);" onclick="applyPresetGradient('linear-gradient(135deg, #6366f1 0%, #4338ca 100%)', '#6366f1')" title="Indigo"></div>
                    <div class="preset-color" style="background: linear-gradient(135deg, #f43f5e, #be123c);" onclick="applyPresetGradient('linear-gradient(135deg, #f43f5e 0%, #be123c 100%)', '#f43f5e')" title="Crimson Rose"></div>
                    <div class="preset-color" style="background: linear-gradient(135deg, #334155, #0f172a);" onclick="applyPresetGradient('linear-gradient(135deg, #334155 0%, #0f172a 100%)', '#334155')" title="Slate Dark"></div>
                    <div class="preset-color" style="background: linear-gradient(135deg, #f97316, #c2410c);" onclick="applyPresetGradient('linear-gradient(135deg, #f97316 0%, #c2410c 100%)', '#f97316')" title="Sunset Orange"></div>
                    <div class="preset-color" style="background: linear-gradient(135deg, #78716c, #44403c);" onclick="applyPresetGradient('linear-gradient(135deg, #78716c 0%, #44403c 100%)', '#78716c')" title="Warm Stone"></div>
                </div>

                <div class="utility-actions">
                    <button onclick="removeBackground()" style="background: #ef4444;">Hapus BG</button>
                    <button onclick="resetToDefault()" style="background: #f59e0b;">Reset Default</button>
                    <button onclick="toggleAnimations()" id="animBtn" style="background: #6d28d9;">Matikan Animasi</button>
                </div>
            </div>

            <div class="editor-footer">
                <button type="button" id="btnSaveCardBack" class="btn-save-primary" style="margin-top:0;" onclick="saveCardBackSettings()">Simpan Pengaturan Permanen</button>
            </div>
        </div>

        <div class="preview-column">
            <div class="preview-card">
                <div class="preview-label">
                    <span>LIVE PREVIEW KARTU BELAKANG</span>
                    <span class="preview-badge"><span class="preview-badge-dot"></span> 1004 × 618 px</span>
                </div>
                <div class="preview-stage">
                <div class="preview-viewport" id="previewViewport">
                    <div class="preview-scaler" id="previewScaler">
                        <div class="card-container" id="libraryCardBack">
                            <!-- Decorative Shapes -->
                            <div class="decorative-shape shape-1"></div>
                            <div class="decorative-shape shape-2"></div>
                            <div class="decorative-shape shape-3"></div>

                            <!-- Terms and Conditions Section -->
                            <div class="terms-section">
                                <h2 class="terms-title" id="previewKbJudul"><?= esc($kb_judul ?? 'SYARAT DAN KETENTUAN') ?></h2>
                                <ol class="terms-list" id="previewKbList">
                                    <?php
                                    $lines = preg_split('/\r\n|\r|\n/', trim((string) ($kb_teks ?? '')));
                                    foreach ($lines as $line) {
                                        $line = trim($line);
                                        if ($line !== '') {
                                            echo '<li>' . esc($line) . '</li>';
                                        }
                                    }
                                    ?>
                                </ol>
                            </div>

                            <!-- Separator Line -->
                            <div class="separator"></div>

                            <!-- Footer Section -->
                            <div class="footer-section">
                                <div class="office-name" id="previewKbNama">
                                   <?= esc($perpus_name) ?>
                                </div>
                                <div class="office-address" id="previewKbAlamat">
                                   <?= esc($lokasi_perpustakaan) ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                </div>
            </div>
        </div>
    </div>
</div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>

    <script>
        let animationsEnabled = true;

        function showStatus(message, type = 'success') {
            const statusDiv = document.getElementById('status');
            statusDiv.className = `status ${type}`;
            statusDiv.textContent = message;
            
            setTimeout(() => {
                statusDiv.textContent = '';
                statusDiv.className = '';
            }, 3000);
        }

        // Background Image Handler
        function loadBackgroundImage(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const cardContainer = document.getElementById('libraryCardBack');
                    cardContainer.style.background = `url('${e.target.result}')`;
                    cardContainer.style.backgroundSize = 'cover';
                    cardContainer.style.backgroundPosition = 'center';
                    cardContainer.style.backgroundRepeat = 'no-repeat';
                    showStatus('✅ Background image berhasil diupload!');
                };
                reader.readAsDataURL(file);
            }
        }

        // Background Color Handler
        function changeBackgroundColor(color) {
            const cardContainer = document.getElementById('libraryCardBack');
            cardContainer.style.background = color;
            document.getElementById('overlayColor').value = color;
            updateOverlay();
            showStatus('✅ Warna background berhasil diubah!');
        }

        // Overlay Color Handler
        function changeOverlayColor(color) {
            updateOverlay();
            showStatus('✅ Warna overlay berhasil diubah!');
        }

        // Overlay Opacity Handler
        function changeOverlayOpacity(value) {
            document.getElementById('opacityValue').textContent = value + '%';
            updateOverlay();
        }

        // Text Color Handler
        function changeTextColor(color) {
            const elements = document.querySelectorAll('.terms-title, .terms-list li, .office-name, .office-address, .separator');
            elements.forEach(element => {
                if (element.classList.contains('separator')) {
                    element.style.background = `linear-gradient(90deg, transparent 0%, ${color} 20%, ${color} 80%, transparent 100%)`;
                } else {
                    element.style.color = color;
                }
            });
            showStatus('✅ Warna teks berhasil diubah!');
        }

        // Update Overlay
        function updateOverlay() {
            const color = document.getElementById('overlayColor').value;
            const opacity = document.getElementById('overlayOpacity').value / 100;
            const cardContainer = document.getElementById('libraryCardBack');
            
            // Convert hex to rgba
            const r = parseInt(color.substr(1, 2), 16);
            const g = parseInt(color.substr(3, 2), 16);
            const b = parseInt(color.substr(5, 2), 16);
            
            cardContainer.style.setProperty('--overlay-color', `rgba(${r}, ${g}, ${b}, ${opacity})`);
        }

        // Apply Preset Gradient
        function applyPresetGradient(gradient, overlayColor) {
            const cardContainer = document.getElementById('libraryCardBack');
            cardContainer.style.background = gradient;
            document.getElementById('overlayColor').value = overlayColor;
            document.getElementById('bgColorPicker').value = overlayColor;
            updateOverlay();
            showStatus('✅ Preset warna berhasil diterapkan!');
        }

        // Remove Background
        function removeBackground() {
            const cardContainer = document.getElementById('libraryCardBack');
            cardContainer.style.background = 'linear-gradient(135deg, #f4c430 0%, #f8c43a 50%, #e0a818 100%)';
            cardContainer.style.setProperty('--overlay-color', 'rgba(244, 196, 48, 0.3)');
            document.getElementById('overlayColor').value = '#f4c430';
            document.getElementById('bgColorPicker').value = '#f4c430';
            document.getElementById('overlayOpacity').value = 30;
            document.getElementById('opacityValue').textContent = '30%';
            showStatus('✅ Background berhasil dihapus!');
        }

        // Reset to Default
        function resetToDefault() {
            removeBackground();
            
            // Reset text color
            document.getElementById('textColor').value = '#2c5530';
            changeTextColor('#2c5530');
            
            // Clear file input
            document.getElementById('bgImage').value = '';
            
            // Enable animations
            if (!animationsEnabled) {
                toggleAnimations();
            }
            
            showStatus('✅ Kartu bagian belakang berhasil direset ke default!');
        }

        // Toggle Animations
        function toggleAnimations() {
            const shapes = document.querySelectorAll('.decorative-shape');
            const btn = document.getElementById('animBtn');
            
            if (animationsEnabled) {
                shapes.forEach(shape => {
                    shape.style.animation = 'none';
                });
                btn.textContent = '🎭 Nyalakan Animasi';
                animationsEnabled = false;
                showStatus('✅ Animasi dimatikan');
            } else {
                document.querySelector('.shape-1').style.animation = 'float 8s ease-in-out infinite';
                document.querySelector('.shape-2').style.animation = 'rotate 15s linear infinite';
                document.querySelector('.shape-3').style.animation = 'pulse 6s ease-in-out infinite';
                btn.textContent = '🎭 Matikan Animasi';
                animationsEnabled = true;
                showStatus('✅ Animasi dinyalakan');
            }
        }

        // Print Function
        function printCard() {
            try {
                const controls = document.querySelector('.controls');
                const status = document.querySelector('#status');
                const uploadSections = document.querySelectorAll('.upload-section');
                
                controls.style.display = 'none';
                status.style.display = 'none';
                uploadSections.forEach(section => section.style.display = 'none');
                
                const style = document.createElement('style');
                style.textContent = `
                    @page {
                        size: landscape;
                        margin: 0;
                    }
                    @media print {
                        body {
                            margin: 0 !important;
                            padding: 0 !important;
                            overflow: hidden !important;
                        }
                        .card-container {
                            transform: scale(0.8) !important;
                            transform-origin: center center !important;
                            position: absolute !important;
                            top: 50% !important;
                            left: 50% !important;
                            margin-left: -402px !important;
                            margin-top: -247px !important;
                        }
                    }
                `;
                document.head.appendChild(style);
                
                window.print();
                
                setTimeout(() => {
                    controls.style.display = 'block';
                    status.style.display = 'block';
                    uploadSections.forEach(section => section.style.display = 'block');
                    document.head.removeChild(style);
                }, 1000);
                
                showStatus('Dialog print telah dibuka. Pilih "Save as PDF" sebagai printer.');
            } catch (error) {
                showStatus('Error saat membuka dialog print: ' + error.message, 'error');
            }
        }

        // Download HTML Function
        function downloadAsHTML() {
            try {
                const htmlContent = `<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kartu Anggota Perpustakaan - Bagian Belakang</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;900&display=swap" rel="stylesheet">
    <style>
        ${document.querySelector('style').textContent}
        
        body {
            background-color: white;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .controls, .upload-section, .status { display: none; }
    </style>
</head>
<body>
    ${document.getElementById('libraryCardBack').outerHTML}
</body>
</html>`;

                const blob = new Blob([htmlContent], { type: 'text/html' });
                const url = URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = 'kartu-anggota-perpustakaan-belakang-custom.html';
                document.body.appendChild(a);
                a.click();
                document.body.removeChild(a);
                URL.revokeObjectURL(url);
                
                showStatus('File HTML bagian belakang berhasil didownload!');
            } catch (error) {
                showStatus('Error saat mendownload HTML: ' + error.message, 'error');
            }
        }

        // Generate PDF Function
        async function generatePDFWithLibrary() {
            try {
                showStatus('Sedang menggenerate PDF bagian belakang...', 'success');
                
                const element = document.getElementById('libraryCardBack');
                
                const scaler = document.getElementById('previewScaler');
                const controls = document.querySelector('.controls');
                const status = document.querySelector('#status');
                const uploadSections = document.querySelectorAll('.upload-section');
                
                if (scaler) scaler.style.transform = 'none';
                controls.style.display = 'none';
                status.style.display = 'none';
                uploadSections.forEach(section => section.style.display = 'none');
                
                await new Promise(resolve => setTimeout(resolve, 100));
                
                const canvas = await html2canvas(element, {
                    scale: 2,
                    useCORS: true,
                    allowTaint: true,
                    backgroundColor: null,
                    width: 1004,
                    height: 618,
                    scrollX: 0,
                    scrollY: 0,
                    windowWidth: 1400,
                    windowHeight: 900
                });
                
                controls.style.display = '';
                status.style.display = '';
                uploadSections.forEach(section => section.style.display = '');
                updatePreviewScale();
                
                const imgData = canvas.toDataURL('image/png', 1.0);
                
                const { jsPDF } = window.jspdf;
                
                const originalWidth = 1004;
                const originalHeight = 618;
                const ratio = originalWidth / originalHeight;
                
                const cardWidthMM = 297;
                const cardHeightMM = Math.round(cardWidthMM / ratio);
                
                const pdf = new jsPDF({
                    orientation: 'landscape',
                    unit: 'mm',
                    format: [cardWidthMM, cardHeightMM]
                });
                
                pdf.addImage(imgData, 'PNG', 0, 0, cardWidthMM, cardHeightMM, '', 'FAST');
                
                pdf.save('kartu-anggota-perpustakaan-belakang-custom.pdf');
                
                showStatus('PDF bagian belakang berhasil digenerate dan didownload!');
                
            } catch (error) {
                showStatus('Error saat menggenerate PDF: ' + error.message, 'error');
                console.error('PDF generation error:', error);
            }
        }

      
        function syncCardBackText() {
            const judul = document.getElementById('kbJudul').value.trim() || 'SYARAT DAN KETENTUAN';
            const nama = document.getElementById('kbNama').value.trim();
            const alamat = document.getElementById('kbAlamat').value.trim();
            const rawLines = document.getElementById('kbTeks').value.split(/\r?\n/).map(s => s.trim()).filter(Boolean);

            document.getElementById('previewKbJudul').textContent = judul;
            document.getElementById('previewKbNama').textContent = nama;
            document.getElementById('previewKbAlamat').textContent = alamat;

            const listEl = document.getElementById('previewKbList');
            listEl.innerHTML = '';
            rawLines.forEach(line => {
                const li = document.createElement('li');
                li.textContent = line;
                listEl.appendChild(li);
            });
        }

        async function saveCardBackSettings() {
            const btn = document.getElementById('btnSaveCardBack');
            btn.disabled = true;
            btn.textContent = 'Menyimpan...';
            try {
                const card = document.getElementById('libraryCardBack');
                const body = new URLSearchParams({
                    judul: document.getElementById('kbJudul').value,
                    teks: document.getElementById('kbTeks').value,
                    nama: document.getElementById('kbNama').value,
                    alamat: document.getElementById('kbAlamat').value,
                    bg_style: card.style.background || '',
                    text_color: document.getElementById('textColor').value || ''
                });
                const res = await fetch('<?= base_url('anggota/savekartubelakang') ?>', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: body.toString()
                });
                const data = await res.json();
                showStatus(data.success ? ('✅ ' + data.message) : ('❌ ' + (data.message || 'Gagal menyimpan')), data.success ? 'success' : 'error');
            } catch (e) {
                showStatus('❌ Gagal menyimpan: ' + e.message, 'error');
            } finally {
                btn.disabled = false;
                btn.textContent = '💾 Simpan Pengaturan Permanen';
            }
        }

        function switchEditorTab(tab, btn) {
            document.querySelectorAll('.editor-tab-btn').forEach(b => b.classList.remove('active'));
            document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
            btn.classList.add('active');
            document.getElementById(tab === 'design' ? 'tabPanelDesign' : 'tabPanelText').classList.add('active');
        }

        function updatePreviewScale() {
            const viewport = document.getElementById('previewViewport');
            const scaler = document.getElementById('previewScaler');
            if (!viewport || !scaler) return;
            const scale = Math.min(1, viewport.clientWidth / 1004);
            scaler.style.transform = `scale(${scale})`;
            viewport.style.height = Math.round(618 * scale) + 'px';
        }

        // Initialize
        window.addEventListener('load', function() {
            const savedBg = <?= json_encode($kb_bg ?? '') ?>;
            const savedTextColor = <?= json_encode($kb_text_color ?? '') ?>;
            if (savedBg) {
                document.getElementById('libraryCardBack').style.background = savedBg;
            }
            if (savedTextColor) {
                document.getElementById('textColor').value = savedTextColor;
                if (typeof changeTextColor === 'function') {
                    changeTextColor(savedTextColor);
                }
            }
            updateOverlay();
            updatePreviewScale();
        });
        window.addEventListener('resize', updatePreviewScale);
    </script>
</body>
</html>