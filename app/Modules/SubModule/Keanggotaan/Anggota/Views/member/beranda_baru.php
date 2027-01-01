<?= $this->extend('App\Views\layout\main'); ?>

<?= $this->section('style') ?>
<style>
  :root {
    --bg: #f4f6f8;
    --card: #ffffff;
    --text: #1f2937;
    --muted: #6b7280;
    --border: #eef1f5;
    --accent: #0ea5a4; /* toska/elegan bisa disesuaikan */
  }
  body[data-theme="finexy"] .main-dash {
    background: var(--bg);
  }
  .topbar-dash {
    display: flex; align-items: center; justify-content: space-between;
    gap: 16px; padding: 10px 20px; background: #fff;
    border-bottom: 1px solid var(--border);
  }
  .topbar-left { display: flex; align-items: center; gap: 12px; }
  .topbar-brand { display: flex; align-items: center; gap: 10px; text-decoration: none; }
  .topbar-brand img { width: 36px; height: 36px; object-fit: contain; border-radius: 8px; }
  .topbar-brand-text { display: flex; flex-direction: column; line-height: 1.1; }
  .topbar-brand-name { font-weight: 700; color: var(--text); font-size: .9rem; }
  .topbar-brand-sub { font-size: .75rem; color: var(--muted); }
  .opac-search { flex: 1; max-width: 720px; }
  .opac-search .input-group { border-radius: 999px; overflow: hidden; box-shadow: 0 1px 1px rgba(0,0,0,0.01); }
  .opac-search .form-control { border: 1px solid var(--border); }
  .topbar-right { display: flex; align-items: center; gap: 12px; }
  .realtime { font-size: .8rem; color: var(--muted); text-align: right; }
  .avatar-pill { display: flex; align-items: center; gap: 8px; background: #fff; border: 1px solid var(--border); border-radius: 999px; padding: 4px 10px 4px 4px; text-decoration: none; }
  .avatar-pill img { width: 32px; height: 32px; border-radius: 50%; object-fit: cover; }
  .avatar-pill .name { font-size: .85rem; color: var(--text); font-weight: 600; }
</style>
<?= $this->endSection('style') ?>

<?= $this->section('page') ?>
<div class="app-main__inner">
  <div class="container-fluid">
    <h4>Dashboard (struktur awal)</h4>
  </div>
</div>
<?= $this->endSection('page') ?>
