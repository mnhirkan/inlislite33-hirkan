<?= $this->extend('App\Views\layout\opac\layout'); ?>

<?= $this->section('style') ?>
<style>
    .catalog-detail-page {
        --detail-accent: #ea580c;
        --detail-accent-dark: #c2410c;
        --detail-accent-soft: #fff7ed;
        --detail-border: #e2e8f0;
        --detail-text: #1f2937;
        --detail-muted: #64748b;
        min-height: 100vh;
        padding: 96px 20px 40px;
        color: var(--detail-text);
        background: #f4f7fa;
    }

    .catalog-detail-shell { width: 100%; max-width: 1180px; margin: 0 auto; }
    .catalog-detail-header { display: flex; align-items: center; gap: 14px; margin-bottom: 16px; padding: 18px 20px; background: #fff; border: 1px solid var(--detail-border); border-radius: 18px; }
    .catalog-detail-back, .catalog-detail-heading-icon, .catalog-panel-header > span { display: inline-flex; align-items: center; justify-content: center; }
    .catalog-detail-back { flex: 0 0 42px; width: 42px; height: 42px; color: var(--detail-accent-dark); background: var(--detail-accent-soft); border: 1px solid #fed7aa; border-radius: 12px; text-decoration: none; }
    .catalog-detail-back:hover, .catalog-detail-back:focus { color: #fff; background: var(--detail-accent); border-color: var(--detail-accent); }
    .catalog-detail-heading-icon { flex: 0 0 46px; width: 46px; height: 46px; color: var(--detail-accent); background: var(--detail-accent-soft); border-radius: 13px; }
    .catalog-detail-header svg, .catalog-detail-header i { width: 21px; height: 21px; }
    .catalog-detail-header > div { min-width: 0; flex: 1; }
    .catalog-detail-header h1 { margin: 0; color: var(--detail-text); font-size: clamp(1.3rem, 2.3vw, 1.75rem); font-weight: 700; line-height: 1.25; }
    .catalog-detail-header p { margin: 3px 0 0; color: var(--detail-muted); font-size: .86rem; }
    .catalog-detail-id { flex: 0 0 auto; padding: 6px 9px; color: var(--detail-accent-dark); background: var(--detail-accent-soft); border-radius: 8px; font-family: monospace; font-size: .7rem; font-weight: 700; }

    .catalog-detail-layout { display: grid; grid-template-columns: minmax(0, 2fr) minmax(270px, 1fr); gap: 16px; align-items: start; }
    .catalog-detail-main, .catalog-detail-sidebar { display: grid; gap: 16px; }
    .catalog-detail-sidebar { position: sticky; top: 92px; }
    .catalog-detail-panel { min-width: 0; overflow: hidden; background: #fff; border: 1px solid var(--detail-border); border-radius: 18px; box-shadow: 0 3px 12px rgba(234, 88, 12, .05); }
    .catalog-overview { padding: 20px; }
    .catalog-overview-grid { display: grid; grid-template-columns: 220px minmax(0, 1fr); gap: 24px; }
    .catalog-cover-column { min-width: 0; }
    .catalog-cover { display: block; width: 100%; padding: 0; overflow: hidden; aspect-ratio: 2 / 3; background: #edf2f7; border: 1px solid #e2e8f0; border-radius: 15px; }
    .catalog-cover:disabled { cursor: default; }
    .catalog-cover img { width: 100%; height: 100%; object-fit: cover; }
    .catalog-cover-fallback { display: flex; width: 100%; height: 100%; padding: 16px; flex-direction: column; align-items: center; justify-content: center; gap: 9px; color: #6e8499; }
    .catalog-cover-fallback[hidden] { display: none; }
    .catalog-cover-fallback i { font-size: 38px; }
    .catalog-cover-fallback small { font-size: .72rem; font-weight: 650; }
    .catalog-cover-action { display: flex; align-items: center; justify-content: center; gap: 7px; width: 100%; min-height: 40px; margin-top: 9px; color: var(--detail-accent-dark); background: #fff; border: 1px solid #fed7aa; border-radius: 10px; font-size: .73rem; font-weight: 700; cursor: pointer; }
    .catalog-cover-action:hover { background: var(--detail-accent-soft); border-color: var(--detail-accent); }
    .catalog-cover-action i { width: 16px; height: 16px; }
    .catalog-title-block { padding-bottom: 16px; border-bottom: 1px solid #e9eef3; }
    .catalog-title-block h2 { margin: 0; color: var(--detail-accent-dark); font-size: clamp(1.2rem, 2.1vw, 1.55rem); font-weight: 750; line-height: 1.35; }
    .catalog-title-block p { display: flex; align-items: center; gap: 6px; margin: 7px 0 0; color: var(--detail-muted); font-size: .76rem; }
    .catalog-title-block p i { width: 15px; height: 15px; }
    .catalog-primary-info { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 0 18px; margin: 4px 0 0; }
    .catalog-primary-info > div, .catalog-technical-grid > div { min-width: 0; padding: 12px 0; border-bottom: 1px solid #e9eef3; }
    .catalog-primary-info dt, .catalog-technical-grid dt { display: flex; align-items: center; gap: 6px; color: #718398; font-size: .68rem; font-weight: 650; }
    .catalog-primary-info dt i, .catalog-technical-grid dt i { width: 14px; height: 14px; color: var(--detail-accent); }
    .catalog-primary-info dd, .catalog-technical-grid dd { margin: 3px 0 0; overflow-wrap: anywhere; color: #2e465d; font-size: .8rem; font-weight: 650; }
    .catalog-section-block { margin-top: 20px; padding-top: 18px; border-top: 1px solid #e9eef3; }
    .catalog-section-block h3 { display: flex; align-items: center; gap: 7px; margin: 0 0 12px; color: var(--detail-text); font-size: .88rem; font-weight: 700; }
    .catalog-section-block h3 i { width: 17px; height: 17px; color: var(--detail-accent); }
    .catalog-subject-list, .catalog-status-list { display: flex; flex-wrap: wrap; gap: 7px; }
    .catalog-subject-list a, .catalog-status-list span { display: inline-flex; align-items: center; gap: 5px; padding: 6px 9px; color: var(--detail-accent-dark); background: var(--detail-accent-soft); border-radius: 8px; font-size: .7rem; font-weight: 650; text-decoration: none; }
    .catalog-subject-list a:hover { background: var(--detail-accent); color: #fff; }
    .catalog-subject-list i, .catalog-status-list i { width: 13px; height: 13px; }
    .catalog-technical-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 0 18px; margin: 0; }
    .catalog-technical-grid dd.is-mono { font-family: monospace; }
    .catalog-note { padding: 13px 14px; color: #425a71; background: #f5f8fb; border: 1px solid #e9eef3; border-radius: 11px; font-size: .78rem; line-height: 1.6; }
    .catalog-main-actions { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 20px; padding-top: 18px; border-top: 1px solid #e9eef3; }
    .catalog-main-actions > button, .catalog-main-actions > a, .catalog-main-actions .dropdown > button { display: inline-flex; align-items: center; justify-content: center; gap: 7px; min-height: 41px; padding: 8px 12px; color: var(--detail-accent-dark); background: #fff; border: 1px solid #fed7aa; border-radius: 10px; font-size: .73rem; font-weight: 700; text-decoration: none; cursor: pointer; }
    .catalog-main-actions > button:hover, .catalog-main-actions > a:hover, .catalog-main-actions .dropdown > button:hover { background: var(--detail-accent-soft); border-color: var(--detail-accent); }
    .catalog-main-actions > button:first-child { color: #fff; background: var(--detail-accent); border-color: var(--detail-accent); }
    .catalog-main-actions > button:first-child:hover { background: var(--detail-accent-dark); }
    .catalog-main-actions i { width: 16px; height: 16px; }
    .catalog-main-actions .dropdown-menu { padding: 6px; border: 1px solid var(--detail-border); border-radius: 11px; box-shadow: 0 10px 25px rgba(15, 23, 42, .12); }
    .catalog-main-actions .dropdown-item { display: flex; align-items: center; gap: 8px; padding: 8px 9px; border-radius: 7px; font-size: .75rem; }

    .catalog-panel-header { display: flex; align-items: center; gap: 11px; min-height: 68px; padding: 14px 16px; border-bottom: 1px solid #e9eef3; }
    .catalog-panel-header > span { flex: 0 0 38px; width: 38px; height: 38px; color: var(--detail-accent); background: var(--detail-accent-soft); border-radius: 11px; }
    .catalog-panel-header i { width: 19px; height: 19px; }
    .catalog-panel-header h2 { margin: 0; color: var(--detail-text); font-size: .94rem; font-weight: 700; }
    .catalog-panel-header p { margin: 2px 0 0; color: var(--detail-muted); font-size: .7rem; }
    .catalog-tabs-toolbar { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 13px 16px; border-bottom: 1px solid #e9eef3; }
    #bookTab { display: flex; gap: 6px; margin: 0; padding: 0; overflow-x: auto; flex-wrap: nowrap; border: 0 !important; scrollbar-width: none; }
    #bookTab::-webkit-scrollbar { display: none; }
    #bookTab .nav-link { display: inline-flex; align-items: center; gap: 6px; min-height: 38px; padding: 7px 10px; color: #526b82; background: #f3f7fa; border: 1px solid #e2e8f0; border-radius: 9px; font-size: .7rem; font-weight: 700; white-space: nowrap; cursor: pointer; }
    #bookTab .nav-link:hover { color: var(--detail-accent-dark); border-color: #fed7aa; }
    #bookTab .nav-link.active { color: #fff; background: var(--detail-accent) !important; border-color: var(--detail-accent) !important; }
    #bookTab .nav-link i { width: 15px; height: 15px; }
    #bookTab .nav-link span { padding: 2px 5px; color: inherit; background: rgba(255, 255, 255, .25); border-radius: 5px; font-size: .6rem; }
    #bookTab .nav-link:not(.active) span { background: #e9eef3; }
    .catalog-marc-download { display: inline-flex; align-items: center; gap: 6px; min-height: 38px; padding: 7px 10px; color: var(--detail-accent-dark); background: #fff; border: 1px solid #fed7aa; border-radius: 9px; font-size: .68rem; font-weight: 700; white-space: nowrap; cursor: pointer; }
    .catalog-marc-download:hover { background: var(--detail-accent-soft); border-color: var(--detail-accent); }
    .catalog-marc-download i { width: 14px; height: 14px; }
    .catalog-tab-content { padding: 16px; }
    .catalog-copy-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 11px; }
    .catalog-copy-card { display: flex; min-width: 0; padding: 14px; flex-direction: column; background: #f9fbfd; border: 1px solid #e2e8f0; border-radius: 12px; }
    .catalog-copy-card-top { display: flex; align-items: flex-start; justify-content: space-between; gap: 10px; padding-bottom: 10px; border-bottom: 1px solid #e9eef3; }
    .catalog-copy-card-top div { min-width: 0; }
    .catalog-copy-card-top small { display: block; color: var(--detail-muted); font-size: .66rem; }
    .catalog-copy-card-top strong { display: block; overflow: hidden; color: #293f55; font-family: monospace; font-size: .82rem; text-overflow: ellipsis; white-space: nowrap; }
    .catalog-copy-card-top > span { flex: 0 0 auto; padding: 4px 8px; border: 1px solid transparent; border-radius: 4px; font-size: .65rem; font-weight: 600; }
    .catalog-copy-card-top > span.is-available { color: #10b981; border-color: #a7f3d0; background: #ecfdf5; }
    .catalog-copy-card-top > span.is-unavailable { color: #ef4444; border-color: #fecaca; background: #fef2f2; }
    .catalog-copy-card-top > span.is-none { color: #64748b; border-color: #e2e8f0; background: #f1f5f9; }
    .catalog-copy-card-body { display: flex; align-items: flex-end; justify-content: space-between; gap: 12px; }
    .catalog-copy-card dl { display: grid; gap: 7px; margin: 11px 0 0; flex: 1; min-width: 0; }
    .catalog-copy-card dl div { display: grid; grid-template-columns: 95px minmax(0, 1fr); gap: 8px; }
    .catalog-copy-card dt { color: var(--detail-muted); font-size: .66rem; font-weight: 600; }
    .catalog-copy-card dd { margin: 0; overflow: hidden; color: #344c63; font-size: .7rem; font-weight: 650; text-overflow: ellipsis; white-space: nowrap; }
    .catalog-copy-card-reserve { flex-shrink: 0; display: flex; align-items: flex-end; margin-bottom: 2px; }
    .catalog-read-button { display: inline-flex; align-items: center; justify-content: center; gap: 7px; min-height: 34px; padding: 8px 12px; color: #fff; background: var(--detail-accent); border: 1px solid var(--detail-accent); border-radius: 9px; font-size: .7rem; font-weight: 700; text-decoration: none; cursor: pointer; }
    .catalog-read-button:hover { background: var(--detail-accent-dark); border-color: var(--detail-accent-dark); color: #fff; }
    .catalog-read-button.is-disabled { color: #744714; background: #fff0d8; border-color: #edcf9e; cursor: not-allowed; }
    .catalog-read-button i { width: 15px; height: 15px; }
    .catalog-copy-card-reserve .catalog-read-button { margin-top: 0; }
    .catalog-table-wrap { width: 100%; overflow-x: auto; border: 1px solid #e2e8f0; border-radius: 11px; }
    .catalog-marc-table { width: 100%; border-collapse: collapse; font-size: .72rem; }
    .catalog-marc-table th { padding: 10px 12px; color: #52687e; background: #f2f6fa; border-bottom: 1px solid #e2e8f0; font-size: .64rem; text-transform: uppercase; white-space: nowrap; }
    .catalog-marc-table td { padding: 10px 12px; color: #415970; border-bottom: 1px solid #e9eef3; }
    .catalog-marc-table tbody tr:last-child td { border-bottom: 0; }
    .catalog-marc-table td:first-child span { padding: 3px 6px; color: var(--detail-accent-dark); background: var(--detail-accent-soft); border-radius: 6px; font-weight: 700; }
    .catalog-marc-help { display: flex; align-items: flex-start; gap: 8px; margin-top: 12px; padding: 11px 12px; color: #50677e; background: #f5f8fb; border: 1px solid #e9eef3; border-radius: 10px; }
    .catalog-marc-help i { flex: 0 0 16px; width: 16px; height: 16px; margin-top: 2px; color: var(--detail-accent); }
    .catalog-marc-help p { margin: 0; font-size: .68rem; line-height: 1.5; }

    .catalog-sidebar-actions, .catalog-related-list, .catalog-export-list { display: grid; gap: 8px; padding: 14px; }
    .catalog-sidebar-actions a, .catalog-sidebar-actions button, .catalog-related-list a, .catalog-export-list button { display: flex; align-items: center; gap: 8px; min-width: 0; min-height: 40px; padding: 8px 10px; color: var(--detail-accent-dark); background: #fff; border: 1px solid #fed7aa; border-radius: 9px; font-size: .72rem; font-weight: 650; text-decoration: none; cursor: pointer; }
    .catalog-sidebar-actions a:hover, .catalog-sidebar-actions button:hover, .catalog-related-list a:hover, .catalog-export-list button:hover { background: var(--detail-accent-soft); border-color: var(--detail-accent); }
    .catalog-sidebar-actions i, .catalog-related-list i, .catalog-export-list i { flex: 0 0 16px; width: 16px; height: 16px; }
    .catalog-related-list a span { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .catalog-date-list { display: grid; gap: 0; margin: 0; padding: 7px 14px; }
    .catalog-date-list > div { display: flex; justify-content: space-between; gap: 12px; padding: 9px 0; border-bottom: 1px solid #e9eef3; }
    .catalog-date-list > div:last-child { border-bottom: 0; }
    .catalog-date-list dt { color: var(--detail-muted); font-size: .68rem; font-weight: 600; }
    .catalog-date-list dd { margin: 0; color: #344c63; font-size: .7rem; font-weight: 700; text-align: right; }

    .catalog-cover-modal .modal-content { overflow: hidden; border: 1px solid var(--detail-border); border-radius: 16px; }
    .catalog-cover-modal .modal-header, .catalog-cover-modal .modal-footer { border-color: #e9eef3; }
    .catalog-cover-modal .modal-title { margin: 0; color: var(--detail-text); font-size: .95rem; font-weight: 700; }
    .catalog-cover-modal .modal-body { display: flex; min-height: 320px; padding: 18px; align-items: center; justify-content: center; background: #f2f6fa; }
    .catalog-cover-modal .modal-body img { max-width: 100%; max-height: 65vh; object-fit: contain; border-radius: 10px; }
    .catalog-cover-modal .modal-footer button, .catalog-cover-modal .modal-footer a { display: inline-flex; align-items: center; gap: 6px; min-height: 39px; padding: 7px 11px; border-radius: 9px; font-size: .7rem; font-weight: 700; text-decoration: none; }
    .catalog-modal-close { color: #4e657c; background: #fff; border: 1px solid #cbd5e1; }
    .catalog-cover-modal .modal-footer a { color: #fff; background: var(--detail-accent); border: 1px solid var(--detail-accent); }
    .catalog-cover-modal .modal-footer i { width: 15px; height: 15px; }
    .catalog-toast { position: fixed; z-index: 9999; top: 82px; right: 18px; max-width: min(360px, calc(100vw - 36px)); padding: 11px 14px; color: #27425e; background: #fff; border: 1px solid var(--detail-border); border-left: 4px solid var(--detail-accent); border-radius: 11px; box-shadow: 0 10px 28px rgba(15, 23, 42, .14); font-size: .78rem; font-weight: 600; }
    .catalog-toast.success { border-left-color: #258451; }
    .catalog-toast.danger { border-left-color: #dc2626; }

    @media (max-width: 991.98px) {
        .catalog-detail-layout { grid-template-columns: 1fr; }
        .catalog-detail-sidebar { position: static; grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }

    @media (max-width: 768px) {
        .catalog-detail-page { padding: 86px 0 12px; }
        .catalog-detail-shell { padding: 0 5px; }
        .catalog-detail-header { gap: 12px; margin: 0 0 14px; padding: 14px 16px; }
        .catalog-detail-heading-icon { display: none !important; }
        .catalog-detail-header p { display: none !important; }
        .catalog-detail-header h1 { font-size: 1.25rem !important; margin: 0 !important; }
        .catalog-detail-id { margin-left: auto; padding: 5px 12px; border-radius: 9999px; font-size: .76rem; font-family: inherit; }

        .catalog-detail-layout { gap: 14px; }
        .catalog-detail-main, .catalog-detail-sidebar { gap: 14px; }
        .catalog-overview { padding: 18px 16px; }
        .catalog-overview-grid { display: flex !important; flex-direction: column !important; gap: 18px !important; }
        .catalog-cover-column { max-width: 190px !important; margin: 0 auto !important; width: 100% !important; }
        .catalog-cover { border-radius: 14px !important; box-shadow: 0 4px 14px rgba(0, 0, 0, .08); }

        .catalog-title-block { padding-bottom: 12px; border-bottom: 1px solid #f1f5f9; }
        .catalog-title-block h2 { font-size: 1.15rem; color: #1f2937; }
        .catalog-primary-info { grid-template-columns: 1fr; gap: 0; margin-top: 8px; }
        .catalog-primary-info > div { padding: 10px 0; border-bottom: 1px solid #f1f5f9; }
        .catalog-technical-grid { grid-template-columns: 1fr; }
        .catalog-main-actions { display: grid; grid-template-columns: repeat(2, 1fr); gap: 8px; }
        .catalog-main-actions > button, .catalog-main-actions > a, .catalog-main-actions .dropdown { width: 100%; }
        .catalog-main-actions .dropdown > button { width: 100%; font-size: .75rem; }

        .catalog-tabs-toolbar { align-items: stretch; padding: 12px 14px; flex-direction: column; }
        #bookTab { margin-right: -12px; padding-right: 12px; }
        .catalog-marc-download { width: 100%; justify-content: center; }
        .catalog-tab-content { padding: 14px; }
        .catalog-copy-grid { grid-template-columns: 1fr; gap: 14px; }

        .catalog-copy-card { background: #fff !important; border: 1px solid #eef2f6 !important; border-radius: 16px !important; box-shadow: 0 2px 8px rgba(0, 0, 0, .03) !important; padding: 16px !important; }
        .catalog-copy-card-top { margin-bottom: 12px; border-bottom: 1px solid #f1f5f9; }
        .catalog-copy-card-top small { font-size: .72rem; }
        .catalog-copy-card-top strong { font-size: .95rem; font-weight: 800; color: #1f2937; font-family: inherit; }
        .catalog-copy-card-top > span { padding: 4px 10px; border-radius: 8px; font-size: .72rem; font-weight: 700; }
        .catalog-copy-card-body { flex-direction: column; align-items: stretch; gap: 12px; }
        .catalog-copy-card dl { margin: 0; gap: 8px; }
        .catalog-copy-card dl div { display: flex; align-items: baseline; gap: 12px; }
        .catalog-copy-card dt { flex: 0 0 100px; font-size: .75rem; }
        .catalog-copy-card dd { flex: 1; font-size: .78rem; font-weight: 700; color: #1f2937; }
        .catalog-copy-card-reserve { justify-content: flex-start; margin-top: 6px; }

        .catalog-detail-sidebar { grid-template-columns: 1fr; }
        .catalog-toast { top: 70px; right: 12px; left: 12px; max-width: none; }
    }

    @media (max-width: 430px) {
        .catalog-overview-grid { gap: 14px; }
        .catalog-cover-column { max-width: 170px; }
    }

    @media print {
        .catalog-detail-page { padding: 0; background: #fff; }
        .no-print, .main-header, .bottom-nav, .footer-custom, .catalog-detail-sidebar { display: none !important; }
        .catalog-detail-layout { display: block; }
        .catalog-detail-panel, .catalog-detail-header { break-inside: avoid; box-shadow: none; }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<?php
$coverUrl = '';
if (!empty($catalog['CoverURL'])) {
    if (filter_var($catalog['CoverURL'], FILTER_VALIDATE_URL)) {
        $coverUrl = $catalog['CoverURL'];
    } else {
        $coverUrl = base_url('uploads/katalog/' . $catalog['CoverURL']);
    }
}

$subjects     = array_values(array_filter(array_map('trim', explode(';', (string) ($catalog['Subject'] ?? '')))));
$firstSubject = $subjects[0] ?? '';
$authorFirst  = trim(explode(',', (string) ($catalog['Author'] ?? ''))[0]);

$nFisik = count($roweksemplar);
$nDrm   = count($roweksemplar_drm);
$nMarc  = count($marc);
$active = $nFisik > 0 ? 'fisik' : ($nDrm > 0 ? 'digital' : 'marc');
?>

<div class="catalog-detail-page">
    <div class="catalog-detail-shell">
        <header class="catalog-detail-header">
            <a href="<?= base_url('opac') ?>" class="catalog-detail-back" aria-label="Kembali ke katalog"><i class="fas fa-arrow-left"></i></a>
            <span class="catalog-detail-heading-icon" aria-hidden="true"><i class="fas fa-book-open"></i></span>
            <div>
                <h1>Detail Katalog</h1>
                <p>Informasi bibliografi dan ketersediaan koleksi.</p>
            </div>
            <span class="catalog-detail-id">ID <?= esc($catalog['ID']) ?></span>
        </header>

        <div class="catalog-detail-layout">
            <div class="catalog-detail-main">
                <section class="catalog-detail-panel catalog-overview" aria-labelledby="catalog-title">
                    <div class="catalog-overview-grid">
                        <div class="catalog-cover-column">
                            <button type="button" class="catalog-cover" data-cover-open onclick="showCoverModal(<?= json_encode($coverUrl ?: base_url('assets/img/default-cover.webp')) ?>, <?= json_encode($catalog['Title']) ?>)">
                                <img src="<?= $coverUrl ?: base_url('assets/img/default-cover.webp') ?>" alt="Cover <?= esc($catalog['Title']) ?>" onerror="this.onerror=null;this.src='<?= base_url('assets/img/default-cover.webp') ?>'">
                            </button>
                            <button type="button" class="catalog-cover-action" data-cover-open onclick="showCoverModal(<?= json_encode($coverUrl ?: base_url('assets/img/default-cover.webp')) ?>, <?= json_encode($catalog['Title']) ?>)"><i class="fas fa-magnifying-glass-plus"></i>Lihat cover</button>
                        </div>
                        <div class="catalog-overview-content">
                            <div class="catalog-title-block">
                                <h2 id="catalog-title"><?= esc($catalog['Title']) ?></h2>
                                <?php if (!empty($catalog['Edition'])): ?>
                                    <p><i class="fas fa-bookmark"></i>Edisi: <?= esc($catalog['Edition']) ?></p>
                                <?php endif; ?>
                            </div>
                            <dl class="catalog-primary-info">
                                <div>
                                    <dt><i class="fas fa-user"></i>Pengarang</dt>
                                    <dd><?= esc($catalog['Author'] ?? '') !== '' ? esc($catalog['Author']) : '—' ?></dd>
                                </div>
                                <div>
                                    <dt><i class="fas fa-building"></i>Penerbit</dt>
                                    <dd><?= esc($catalog['Publisher'] ?? '') !== '' ? esc($catalog['Publisher']) : '—' ?></dd>
                                </div>
                                <?php if (!empty($catalog['PublishLocation'])): ?>
                                    <div>
                                        <dt><i class="fas fa-location-dot"></i>Tempat terbit</dt>
                                        <dd><?= esc($catalog['PublishLocation']) ?></dd>
                                    </div>
                                <?php endif; ?>
                                <div>
                                    <dt><i class="fas fa-calendar-days"></i>Tahun terbit</dt>
                                    <dd><?= esc($catalog['PublishYear'] ?? '') !== '' ? esc($catalog['PublishYear']) : '—' ?></dd>
                                </div>
                                <?php if (!empty($catalog['Languages'])): ?>
                                    <div>
                                        <dt><i class="fas fa-language"></i>Bahasa</dt>
                                        <dd><?= esc($catalog['Languages']) ?></dd>
                                    </div>
                                <?php endif; ?>
                            </dl>
                        </div>
                    </div>

                    <?php if ($subjects): ?>
                        <div class="catalog-section-block">
                            <h3><i class="fas fa-tags"></i>Subjek</h3>
                            <div class="catalog-subject-list">
                                <?php foreach ($subjects as $subject): ?>
                                    <a href="<?= base_url('opac?search=' . urlencode($subject) . '&search_by=Subject') ?>"><i class="fas fa-tag"></i><?= esc($subject) ?></a>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php
                    $techItems = [
                        ['file-lines', 'Deskripsi fisik', $catalog['PhysicalDescription'] ?? '', false],
                        ['barcode', 'ISBN', $catalog['ISBN'] ?? '', true],
                        ['hashtag', 'Nomor panggil', $catalog['CallNumber'] ?? '', true],
                        ['id-badge', 'Control number', $catalog['ControlNumber'] ?? '', true],
                        ['database', 'BIB ID', $catalog['BIBID'] ?? '', true],
                    ];
                    $techItems = array_values(array_filter($techItems, static fn ($item) => $item[2] !== '' && $item[2] !== null));
                    ?>
                    <?php if ($techItems): ?>
                        <div class="catalog-section-block">
                            <h3><i class="fas fa-list"></i>Informasi teknis</h3>
                            <dl class="catalog-technical-grid">
                                <?php foreach ($techItems as [$icon, $label, $value, $mono]): ?>
                                    <div>
                                        <dt><i class="fas fa-<?= $icon ?>"></i><?= $label ?></dt>
                                        <dd<?= $mono ? ' class="is-mono"' : '' ?>><?= esc($value) ?></dd>
                                    </div>
                                <?php endforeach; ?>
                            </dl>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($catalog['Note'])): ?>
                        <div class="catalog-section-block">
                            <h3><i class="fas fa-note-sticky"></i>Catatan</h3>
                            <div class="catalog-note"><?= nl2br(esc($catalog['Note'])) ?></div>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($catalog['IsOPAC']) || !empty($catalog['IsBNI']) || !empty($catalog['IsKIN']) || !empty($catalog['IsRDA'])): ?>
                        <div class="catalog-section-block">
                            <h3><i class="fas fa-certificate"></i>Status katalog</h3>
                            <div class="catalog-status-list">
                                <?php if (!empty($catalog['IsOPAC'])): ?>
                                    <span><i class="fas fa-circle-check"></i>Tersedia di OPAC</span>
                                <?php endif; ?>
                                <?php if (!empty($catalog['IsBNI'])): ?>
                                    <span><i class="fas fa-flag"></i>Bibliografi Nasional Indonesia</span>
                                <?php endif; ?>
                                <?php if (!empty($catalog['IsKIN'])): ?>
                                    <span><i class="fas fa-star"></i>Karya Tulis Ilmiah Nasional</span>
                                <?php endif; ?>
                                <?php if (!empty($catalog['IsRDA'])): ?>
                                    <span><i class="fas fa-bookmark"></i>RDA Cataloging</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="catalog-main-actions no-print">
                        <button type="button" onclick="window.print()"><i class="fas fa-print"></i>Cetak</button>
                        <button type="button" onclick="copyToClipboard()"><i class="fas fa-copy"></i>Salin detail</button>
                        <?php if ($coverUrl): ?>
                            <a href="<?= $coverUrl ?>" target="_blank" rel="noopener"><i class="fas fa-arrow-up-right-from-square"></i>Cover asli</a>
                        <?php endif; ?>
                        <div class="dropdown">
                            <button type="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="fas fa-share-nodes"></i>Bagikan<i class="fas fa-chevron-down"></i></button>
                            <ul class="dropdown-menu">
                                <li><button type="button" class="dropdown-item" onclick="shareViaEmail()"><i class="fas fa-envelope"></i>Email</button></li>
                                <li><button type="button" class="dropdown-item" onclick="shareViaWhatsapp()"><i class="fa-brands fa-whatsapp"></i>WhatsApp</button></li>
                                <li><button type="button" class="dropdown-item" onclick="copyLink()"><i class="fas fa-link"></i>Salin tautan</button></li>
                            </ul>
                        </div>
                    </div>
                </section>

                <?php if ($nFisik || $nDrm || $nMarc): ?>
                    <section class="catalog-detail-panel catalog-copy-panel" aria-labelledby="copy-panel-title">
                        <div class="catalog-panel-header">
                            <span><i class="fas fa-book-bookmark"></i></span>
                            <div>
                                <h2 id="copy-panel-title">Eksemplar dan metadata</h2>
                                <p>Ketersediaan fisik, digital, dan data MARC.</p>
                            </div>
                        </div>
                        <div class="catalog-tabs-toolbar">
                            <ul class="nav" id="bookTab" role="tablist">
                                <?php if ($nFisik): ?>
                                    <li role="presentation">
                                        <button class="nav-link <?= $active === 'fisik' ? 'active' : '' ?>" id="fisik-tab" data-bs-toggle="tab" data-bs-target="#fisik" type="button" role="tab" aria-controls="fisik" aria-selected="<?= $active === 'fisik' ? 'true' : 'false' ?>">
                                            <i class="fas fa-book"></i>Fisik <span><?= $nFisik ?></span>
                                        </button>
                                    </li>
                                <?php endif; ?>
                                <?php if ($nDrm): ?>
                                    <li role="presentation">
                                        <button class="nav-link <?= $active === 'digital' ? 'active' : '' ?>" id="digital-tab" data-bs-toggle="tab" data-bs-target="#digital" type="button" role="tab" aria-controls="digital" aria-selected="<?= $active === 'digital' ? 'true' : 'false' ?>">
                                            <i class="fas fa-tablet-screen-button"></i>Digital <span><?= $nDrm ?></span>
                                        </button>
                                    </li>
                                <?php endif; ?>
                                <?php if ($nMarc): ?>
                                    <li role="presentation">
                                        <button class="nav-link <?= $active === 'marc' ? 'active' : '' ?>" id="marc-tab" data-bs-toggle="tab" data-bs-target="#marc" type="button" role="tab" aria-controls="marc" aria-selected="<?= $active === 'marc' ? 'true' : 'false' ?>">
                                            <i class="fas fa-database"></i>MARC <span><?= $nMarc ?></span>
                                        </button>
                                    </li>
                                <?php endif; ?>
                            </ul>
                            <?php if ($nMarc): ?>
                                <div class="dropdown no-print">
                                    <button type="button" class="catalog-marc-download" data-bs-toggle="dropdown"><i class="fas fa-download"></i>Unduh MARC<i class="fas fa-chevron-down"></i></button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li><a class="dropdown-item" href="<?= base_url("opac/downloadMarcUtf8/{$catalog['ID']}") ?>" target="_blank">MARC Unicode/UTF-8</a></li>
                                        <li><a class="dropdown-item" href="<?= base_url("opac/downloadMarcXml/{$catalog['ID']}") ?>" target="_blank">MARC XML</a></li>
                                        <li><a class="dropdown-item" href="<?= base_url("opac/downloadMarcMods/{$catalog['ID']}") ?>" target="_blank">MODS</a></li>
                                        <li><a class="dropdown-item" href="<?= base_url("opac/downloadMarcRdf/{$catalog['ID']}") ?>" target="_blank">Dublin Core RDF</a></li>
                                        <li><a class="dropdown-item" href="<?= base_url("opac/downloadMarcOai/{$catalog['ID']}") ?>" target="_blank">Dublin Core OAI</a></li>
                                        <li><a class="dropdown-item" href="<?= base_url("opac/downloadMarcSrw/{$catalog['ID']}") ?>" target="_blank">Dublin Core SRW</a></li>
                                    </ul>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="tab-content catalog-tab-content" id="bookTabContent">
                            <?php if ($nFisik): ?>
                                <div class="tab-pane fade <?= $active === 'fisik' ? 'show active' : '' ?>" id="fisik" role="tabpanel" aria-labelledby="fisik-tab">
                                    <div class="catalog-copy-grid">
                                        <?php foreach ($roweksemplar as $eksemplar):
                                            $statusName = (string) ($eksemplar->StatusName ?? '');
                                            $isAvail    = preg_match('/^tersedia/i', $statusName) === 1;
                                            $statusCls  = $statusName === '' ? 'is-none' : ($isAvail ? 'is-available' : 'is-unavailable');
                                        ?>
                                            <article class="catalog-copy-card">
                                                <div class="catalog-copy-card-top">
                                                    <div>
                                                        <small>Nomor barcode</small>
                                                        <strong><?= esc($eksemplar->NomorBarcode) ?></strong>
                                                    </div>
                                                    <span class="<?= $statusCls ?>"><?= esc($statusName !== '' ? $statusName : '—') ?></span>
                                                </div>
                                                <div class="catalog-copy-card-body">
                                                    <dl>
                                                        <div><dt>Nomor panggil</dt><dd><?= esc($eksemplar->CallNumber) ?></dd></div>
                                                        <div><dt>Lokasi</dt><dd><?= esc($eksemplar->LocationName ?? '—') ?></dd></div>
                                                        <div><dt>Aturan</dt><dd><?= esc($eksemplar->RuleName ?? '—') ?></dd></div>
                                                    </dl>
                                                </div>
                                            </article>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <?php if ($nDrm): ?>
                                <div class="tab-pane fade <?= $active === 'digital' ? 'show active' : '' ?>" id="digital" role="tabpanel" aria-labelledby="digital-tab">
                                    <div class="catalog-copy-grid">
                                        <?php foreach ($roweksemplar_drm as $eksemplar_drm):
                                            $statusName = (string) ($eksemplar_drm->StatusName ?? '');
                                            $isAvail    = preg_match('/^tersedia/i', $statusName) === 1;
                                            $statusCls  = $statusName === '' ? 'is-none' : ($isAvail ? 'is-available' : 'is-unavailable');
                                            $canRead    = $eksemplar_drm->Status_id == 1
                                                || in_array($eksemplar_drm->CollectionID, $member_active_loan_collections ?? []);
                                        ?>
                                            <article class="catalog-copy-card">
                                                <div class="catalog-copy-card-top">
                                                    <div>
                                                        <small>Nomor barcode</small>
                                                        <strong><?= esc($eksemplar_drm->NomorBarcode) ?></strong>
                                                    </div>
                                                    <span class="<?= $statusCls ?>"><?= esc($statusName !== '' ? $statusName : '—') ?></span>
                                                </div>
                                                <div class="catalog-copy-card-body">
                                                    <dl>
                                                        <div><dt>Nomor panggil</dt><dd><?= esc($eksemplar_drm->CallNumber) ?></dd></div>
                                                        <div><dt>Lokasi</dt><dd><?= esc($eksemplar_drm->LocationName ?? '—') ?></dd></div>
                                                        <div><dt>Aturan</dt><dd><?= esc($eksemplar_drm->RuleName ?? '—') ?></dd></div>
                                                    </dl>
                                                    <div class="catalog-copy-card-reserve">
                                                        <?php if ($canRead): ?>
                                                            <a class="catalog-read-button" href="<?= base_url('opac/baca-digital/' . $catalog['ID']) ?>" target="_blank"><i class="fas fa-file-pdf"></i>Baca PDF</a>
                                                        <?php else: ?>
                                                            <button type="button" class="catalog-read-button is-disabled" onclick="Swal.fire({icon:'info',title:'Sedang Dipinjam',text:'Koleksi digital ini sedang dipinjam oleh anggota lain. Silakan coba lagi nanti.',confirmButtonText:'Oke'})"><i class="fas fa-book-reader"></i>Sedang Dipinjam</button>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </article>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <?php if ($nMarc): ?>
                                <div class="tab-pane fade <?= $active === 'marc' ? 'show active' : '' ?>" id="marc" role="tabpanel" aria-labelledby="marc-tab">
                                    <div class="catalog-table-wrap">
                                        <table class="catalog-marc-table">
                                            <thead>
                                                <tr><th>Tag</th><th>Ind1</th><th>Ind2</th><th>Nilai</th><th>Urutan</th></tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($marc as $field): ?>
                                                    <tr>
                                                        <td><span><?= esc($field->Tag) ?></span></td>
                                                        <td><code><?= esc($field->Indicator1 ?: '#') ?></code></td>
                                                        <td><code><?= esc($field->Indicator2 ?: '#') ?></code></td>
                                                        <td><?= esc($field->Value) ?></td>
                                                        <td><?= esc($field->Sequence) ?></td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="catalog-marc-help">
                                        <i class="fas fa-circle-info"></i>
                                        <p>Format MARC21 — total <?= $nMarc ?> field. Field umum: 001 (Control Number), 020 (ISBN), 245 (Judul), 260 (Penerbit), 300 (Deskripsi fisik), 650 (Subjek).</p>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </section>
                <?php endif; ?>
            </div>

            <aside class="catalog-detail-sidebar">
                <section class="catalog-detail-panel">
                    <div class="catalog-panel-header"><span><i class="fas fa-compass"></i></span><div><h2>Navigasi</h2></div></div>
                    <div class="catalog-sidebar-actions">
                        <a href="<?= base_url('opac') ?>"><i class="fas fa-magnifying-glass"></i>Cari koleksi lain</a>
                        <a href="<?= base_url('opac/browse') ?>"><i class="fas fa-bookmark"></i>Browse katalog</a>
                        <button type="button" id="btnWishlist"
                                data-id="<?= (int) $catalog['ID'] ?>"
                                data-title="<?= esc($catalog['Title'] ?? '') ?>"
                                data-author="<?= esc($catalog['Author'] ?? '') ?>"
                                data-cover="<?= esc($coverUrl ?? '') ?>"
                                data-url="<?= base_url('opac/detail/' . (int) $catalog['ID']) ?>">
                            <i class="fas fa-star"></i><span>Simpan ke Wishlist</span>
                        </button>
                    </div>
                    <script>
                    (function () {
                        var KEY = 'inlislite_wishlist';
                        var btn = document.getElementById('btnWishlist');
                        if (!btn) return;
                        function read() { try { return JSON.parse(localStorage.getItem(KEY) || '[]'); } catch (e) { return []; } }
                        function write(list) { localStorage.setItem(KEY, JSON.stringify(list)); }
                        function index() {
                            var id = btn.getAttribute('data-id'), found = -1;
                            read().forEach(function (x, i) { if (String(x.id) === String(id)) found = i; });
                            return found;
                        }
                        function paint() {
                            var saved = index() >= 0;
                            btn.querySelector('span').textContent = saved ? 'Tersimpan di Wishlist' : 'Simpan ke Wishlist';
                            btn.style.color = saved ? '#0b7a35' : '';
                            btn.style.borderColor = saved ? '#9fd9b7' : '';
                            btn.querySelector('i').className = saved ? 'fas fa-star' : 'far fa-star';
                        }
                        btn.addEventListener('click', function () {
                            var list = read(), i = index();
                            if (i >= 0) {
                                list.splice(i, 1);
                            } else {
                                list.unshift({
                                    id: btn.getAttribute('data-id'),
                                    title: btn.getAttribute('data-title'),
                                    author: btn.getAttribute('data-author'),
                                    cover: btn.getAttribute('data-cover'),
                                    url: btn.getAttribute('data-url')
                                });
                            }
                            write(list);
                            paint();
                        });
                        paint();
                    })();
                    </script>
                </section>

                <section class="catalog-detail-panel">
                    <div class="catalog-panel-header"><span><i class="fas fa-calendar-clock"></i></span><div><h2>Informasi katalog</h2></div></div>
                    <dl class="catalog-date-list">
                        <div>
                            <dt>Ditambahkan</dt>
                            <dd><?= !empty($catalog['CreateDate']) ? date('d M Y', strtotime($catalog['CreateDate'])) : '—' ?></dd>
                        </div>
                        <?php if (!empty($catalog['ApproveDateOPAC'])): ?>
                            <div>
                                <dt>Disetujui OPAC</dt>
                                <dd><?= date('d M Y', strtotime($catalog['ApproveDateOPAC'])) ?></dd>
                            </div>
                        <?php endif; ?>
                    </dl>
                </section>

                <section class="catalog-detail-panel">
                    <div class="catalog-panel-header"><span><i class="fas fa-magnifying-glass-check"></i></span><div><h2>Pencarian terkait</h2></div></div>
                    <div class="catalog-related-list">
                        <?php if ($authorFirst !== ''): ?>
                            <a href="<?= base_url('opac?search=' . urlencode((string) $catalog['Author']) . '&search_by=Author') ?>"><i class="fas fa-user"></i><span>Karya <?= esc($authorFirst) ?></span></a>
                        <?php endif; ?>
                        <?php if (!empty($catalog['Publisher'])): ?>
                            <a href="<?= base_url('opac?search=' . urlencode($catalog['Publisher']) . '&search_by=Publisher') ?>"><i class="fas fa-building"></i><span><?= esc($catalog['Publisher']) ?></span></a>
                        <?php endif; ?>
                        <?php if ($firstSubject !== ''): ?>
                            <a href="<?= base_url('opac?search=' . urlencode($firstSubject) . '&search_by=Subject') ?>"><i class="fas fa-tag"></i><span><?= esc($firstSubject) ?></span></a>
                        <?php endif; ?>
                        <?php if (!empty($catalog['PublishYear'])): ?>
                            <a href="<?= base_url('opac?PublishYear=' . urlencode($catalog['PublishYear'])) ?>"><i class="fas fa-calendar-days"></i><span>Tahun <?= esc($catalog['PublishYear']) ?></span></a>
                        <?php endif; ?>
                    </div>
                </section>

                <section class="catalog-detail-panel no-print">
                    <div class="catalog-panel-header"><span><i class="fas fa-download"></i></span><div><h2>Ekspor katalog</h2></div></div>
                    <div class="catalog-export-list">
                        <button type="button" onclick="exportBibTeX()"><i class="fas fa-file-code"></i>BibTeX</button>
                        <button type="button" onclick="exportRIS()"><i class="fas fa-file-lines"></i>RIS (EndNote)</button>
                        <button type="button" onclick="exportCSV()"><i class="fas fa-file-csv"></i>CSV</button>
                    </div>
                </section>
            </aside>
        </div>
    </div>
</div>

<div class="modal fade catalog-cover-modal" id="coverModal" tabindex="-1" aria-labelledby="coverModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title" id="coverModalLabel">Cover buku</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <img id="modalCoverImage" src="" alt="">
            </div>
            <div class="modal-footer">
                <button type="button" class="catalog-modal-close" data-bs-dismiss="modal">Tutup</button>
                <a id="downloadCoverBtn" href="#" download><i class="fas fa-download"></i>Unduh cover</a>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script>
    <?php if (session()->getFlashdata('digital_error')): ?>
    document.addEventListener('DOMContentLoaded', function () {
        Swal.fire({
            icon: 'warning',
            title: 'Masa Peminjaman Berakhir',
            text: <?= json_encode(session()->getFlashdata('digital_error')) ?>,
            confirmButtonText: 'Oke',
        });
    });
    <?php endif; ?>
    <?php if (session()->getFlashdata('digital_info')): ?>
    document.addEventListener('DOMContentLoaded', function () {
        Swal.fire({
            icon: 'info',
            title: 'Sedang Dipinjam',
            text: <?= json_encode(session()->getFlashdata('digital_info')) ?>,
            confirmButtonText: 'Oke',
        });
    });
    <?php endif; ?>

    const catalogData = {
        id: <?= json_encode($catalog['ID']) ?>,
        controlNumber: <?= json_encode($catalog['ControlNumber'] ?? '') ?>,
        title: <?= json_encode($catalog['Title']) ?>,
        author: <?= json_encode($catalog['Author'] ?? '') ?>,
        publisher: <?= json_encode($catalog['Publisher'] ?? '') ?>,
        publishLocation: <?= json_encode($catalog['PublishLocation'] ?? '') ?>,
        publishYear: <?= json_encode($catalog['PublishYear'] ?? '') ?>,
        isbn: <?= json_encode($catalog['ISBN'] ?? '') ?>,
        callNumber: <?= json_encode($catalog['CallNumber'] ?? '') ?>,
        subject: <?= json_encode($catalog['Subject'] ?? '') ?>,
        physicalDescription: <?= json_encode($catalog['PhysicalDescription'] ?? '') ?>,
        languages: <?= json_encode($catalog['Languages'] ?? '') ?>,
        note: <?= json_encode($catalog['Note'] ?? '') ?>,
        currentUrl: <?= json_encode(current_url()) ?>
    };

    function showCoverModal(coverUrl, title) {
        const modal = new bootstrap.Modal(document.getElementById('coverModal'));
        const modalImage = document.getElementById('modalCoverImage');
        const downloadBtn = document.getElementById('downloadCoverBtn');

        modalImage.src = coverUrl;
        modalImage.alt = 'Cover: ' + title;
        downloadBtn.href = coverUrl;
        downloadBtn.download = 'cover-' + String(title).replace(/[^a-z0-9]/gi, '_').toLowerCase() + '.jpg';

        modal.show();
    }

    function copyToClipboard() {
        const textData = `Judul: ${catalogData.title}
Pengarang: ${catalogData.author || 'N/A'}
Penerbit: ${catalogData.publisher || 'N/A'}
Tahun: ${catalogData.publishYear || 'N/A'}
ISBN: ${catalogData.isbn || 'N/A'}
Link: ${catalogData.currentUrl}`;

        copyText(textData, 'Detail katalog telah disalin ke clipboard!');
    }

    function copyLink() {
        copyText(catalogData.currentUrl, 'Link telah disalin ke clipboard!');
    }

    function copyText(text, successMessage) {
        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(text).then(function () {
                showToast(successMessage, 'success');
            }).catch(function () {
                fallbackCopyTextToClipboard(text);
            });
        } else {
            fallbackCopyTextToClipboard(text);
        }
    }

    function fallbackCopyTextToClipboard(text) {
        const textArea = document.createElement('textarea');
        textArea.value = text;
        textArea.style.top = '0';
        textArea.style.left = '0';
        textArea.style.position = 'fixed';
        textArea.style.opacity = '0';

        document.body.appendChild(textArea);
        textArea.focus();
        textArea.select();

        try {
            const successful = document.execCommand('copy');
            showToast(successful ? 'Berhasil disalin ke clipboard!' : 'Gagal menyalin ke clipboard', successful ? 'success' : 'danger');
        } catch (err) {
            showToast('Browser tidak mendukung copy ke clipboard', 'danger');
        }

        document.body.removeChild(textArea);
    }

    function shareViaEmail() {
        const subject = encodeURIComponent('Katalog: ' + catalogData.title);
        const body = encodeURIComponent(`Saya ingin berbagi katalog ini dengan Anda:

Judul: ${catalogData.title}
Pengarang: ${catalogData.author || 'N/A'}
Penerbit: ${catalogData.publisher || 'N/A'}
Tahun: ${catalogData.publishYear || 'N/A'}

Lihat detail lengkap di: ${catalogData.currentUrl}`);

        window.open(`mailto:?subject=${subject}&body=${body}`);
    }

    function shareViaWhatsapp() {
        const text = encodeURIComponent(`*Katalog Perpustakaan*

📚 *Judul:* ${catalogData.title}
✍️ *Pengarang:* ${catalogData.author || 'N/A'}
🏢 *Penerbit:* ${catalogData.publisher || 'N/A'}
📅 *Tahun:* ${catalogData.publishYear || 'N/A'}

🔗 Link: ${catalogData.currentUrl}`);

        window.open(`https://wa.me/?text=${text}`, '_blank');
    }

    function exportBibTeX() {
        const controlNumber = catalogData.controlNumber.replace(/[^a-zA-Z0-9]/g, '') || 'catalog' + catalogData.id;
        const bibtex = `@book{${controlNumber},
    title = {${catalogData.title}},
    author = {${catalogData.author}},
    publisher = {${catalogData.publisher}},
    year = {${catalogData.publishYear}},
    isbn = {${catalogData.isbn}},
    address = {${catalogData.publishLocation}},
    note = {Available at: ${catalogData.currentUrl}}
}`;

        downloadFile(`catalog_${catalogData.id}.bib`, bibtex, 'text/plain');
    }

    function exportRIS() {
        const ris = `TY  - BOOK
TI  - ${catalogData.title}
AU  - ${catalogData.author}
PB  - ${catalogData.publisher}
PY  - ${catalogData.publishYear}
SN  - ${catalogData.isbn}
CY  - ${catalogData.publishLocation}
UR  - ${catalogData.currentUrl}
N2  - ${catalogData.note.substring(0, 100)}
KW  - ${catalogData.subject}
ER  -

`;

        downloadFile(`catalog_${catalogData.id}.ris`, ris, 'application/x-research-info-systems');
    }

    function exportCSV() {
        const csvContent = [
            ['Field', 'Value'],
            ['ID', catalogData.id],
            ['Control Number', catalogData.controlNumber],
            ['Title', catalogData.title],
            ['Author', catalogData.author],
            ['Publisher', catalogData.publisher],
            ['Publish Location', catalogData.publishLocation],
            ['Publish Year', catalogData.publishYear],
            ['ISBN', catalogData.isbn],
            ['Call Number', catalogData.callNumber],
            ['Subject', catalogData.subject],
            ['Physical Description', catalogData.physicalDescription],
            ['Languages', catalogData.languages],
            ['Note', catalogData.note],
            ['URL', catalogData.currentUrl]
        ];

        const csv = csvContent.map(row =>
            row.map(cell => `"${String(cell || '').replace(/"/g, '""')}"`).join(',')
        ).join('\n');

        downloadFile(`catalog_${catalogData.id}.csv`, csv, 'text/csv');
    }

    function downloadFile(filename, content, mimeType) {
        try {
            const blob = new Blob([content], { type: (mimeType || 'text/plain') + ';charset=utf-8' });

            if (window.navigator && window.navigator.msSaveOrOpenBlob) {
                window.navigator.msSaveOrOpenBlob(blob, filename);
            } else {
                const url = window.URL.createObjectURL(blob);
                const element = document.createElement('a');
                element.setAttribute('href', url);
                element.setAttribute('download', filename);
                element.style.display = 'none';

                document.body.appendChild(element);
                element.click();
                document.body.removeChild(element);

                setTimeout(function () {
                    window.URL.revokeObjectURL(url);
                }, 100);
            }

            showToast(`File ${filename} berhasil didownload!`, 'success');
        } catch (error) {
            console.error('Download error:', error);
            showToast('Gagal mendownload file. Silakan coba lagi.', 'danger');
        }
    }

    function showToast(message, type) {
        const existing = document.querySelectorAll('.catalog-toast');
        existing.forEach(el => el.remove());

        const toast = document.createElement('div');
        toast.className = 'catalog-toast' + (type === 'success' ? ' success' : (type === 'danger' ? ' danger' : ''));
        toast.textContent = message;
        document.body.appendChild(toast);

        setTimeout(function () {
            if (toast.parentNode) {
                toast.parentNode.removeChild(toast);
            }
        }, 4000);
    }
</script>
<?= $this->endSection() ?>
