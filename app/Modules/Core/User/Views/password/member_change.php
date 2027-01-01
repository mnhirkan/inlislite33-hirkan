<?php
$anggota = $anggota ?? null;
$member  = $member ?? null;
$user    = $user ?? null;
$logo    = $logo ?? '';
$badge_p = (int) ($pelanggaran_badge ?? 0);

$chrome = [
    'active_menu'       => 'user/password/change',
    'anggota'           => $anggota,
    'user'              => $user,
    'member'            => $member,
    'logo'              => $logo,
    'title'             => $title ?? 'Ganti Password',
    'pelanggaran_badge' => $badge_p,
];

$pesan      = function_exists('get_message') ? get_message('toastr_msg') : '';
$tipe_pesan = function_exists('get_message') ? (get_message('toastr_type') ?: 'success') : 'success';
$action     = site_url('user/change_password');
?>
<?= view('Dashboard\Views\_head', $chrome) ?>

<div class="p-6">
  <div class="max-w-2xl mx-auto space-y-6">

    <div class="text-center">
      <h1 class="text-2xl font-bold text-gray-900">Ganti Password</h1>
      <p class="mt-1 text-sm text-gray-500">Perbarui kata sandi akun Anda secara berkala agar tetap aman.</p>
    </div>

    <?php if ($pesan): ?>
      <div class="rounded-xl border px-4 py-3 text-sm font-semibold <?= $tipe_pesan === 'error' || $tipe_pesan === 'warning' ? 'bg-red-50 border-red-200 text-red-700' : 'bg-green-50 border-green-200 text-green-700' ?>">
        <i class="fa-solid <?= $tipe_pesan === 'error' || $tipe_pesan === 'warning' ? 'fa-circle-exclamation' : 'fa-circle-check' ?> mr-1"></i><?= esc($pesan) ?>
      </div>
    <?php endif; ?>

    <div class="bg-white shadow-sm rounded-lg p-6 border border-gray-100">

      <?php if (! empty($message)): ?>
        <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
          <?= $message ?>
        </div>
      <?php endif; ?>

      <form id="frmChangePassword" method="post" action="<?= esc($action) ?>">
        <div class="space-y-4">

          <div>
            <label for="password_old" class="block text-sm font-semibold text-gray-700 mb-1">Password Lama *</label>
            <div class="relative">
              <input type="password" id="password_old" name="password_old" placeholder="Password Lama" value="<?= set_value('password_old') ?>" class="w-full rounded-lg border border-gray-200 px-3.5 py-2.5 pr-11 text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-orange-300 focus:border-orange-300 transition">
              <button type="button" data-toggle-password="password_old" class="absolute right-1 top-1/2 -translate-y-1/2 w-9 h-9 rounded-lg text-gray-400 hover:text-gray-600 flex items-center justify-center" aria-label="Tampilkan password">
                <i class="fa-solid fa-eye-slash"></i>
              </button>
            </div>
          </div>

          <div>
            <label for="password" class="block text-sm font-semibold text-gray-700 mb-1">Password Baru *</label>
            <div class="relative">
              <input type="password" id="password" name="password" placeholder="Password Baru" value="<?= set_value('password') ?>" class="w-full rounded-lg border border-gray-200 px-3.5 py-2.5 pr-11 text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-orange-300 focus:border-orange-300 transition">
              <button type="button" data-toggle-password="password" class="absolute right-1 top-1/2 -translate-y-1/2 w-9 h-9 rounded-lg text-gray-400 hover:text-gray-600 flex items-center justify-center" aria-label="Tampilkan password">
                <i class="fa-solid fa-eye-slash"></i>
              </button>
            </div>
            <div class="mt-3 rounded-lg bg-orange-50 px-4 py-3 text-xs text-gray-600">
              <p class="font-bold text-orange-700 mb-1">Kebijakan Password:</p>
              <ul class="list-disc pl-4 space-y-0.5">
                <li>Password diawali huruf kapital (A-Z)</li>
                <li>Password mengandung minimal 1 angka (0-9)</li>
                <li>Password mengandung minimal 1 karakter spesial (!@#%)</li>
                <li>Password memiliki panjang 8-15 karakter</li>
              </ul>
            </div>
          </div>

          <div>
            <label for="password_confirm" class="block text-sm font-semibold text-gray-700 mb-1">Konfirmasi Password *</label>
            <div class="relative">
              <input type="password" id="password_confirm" name="password_confirm" placeholder="Konfirmasi Password" value="<?= set_value('password_confirm') ?>" class="w-full rounded-lg border border-gray-200 px-3.5 py-2.5 pr-11 text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-orange-300 focus:border-orange-300 transition">
              <button type="button" data-toggle-password="password_confirm" class="absolute right-1 top-1/2 -translate-y-1/2 w-9 h-9 rounded-lg text-gray-400 hover:text-gray-600 flex items-center justify-center" aria-label="Tampilkan password">
                <i class="fa-solid fa-eye-slash"></i>
              </button>
            </div>
          </div>

          <input type="hidden" name="id" value="<?= (int) user_id() ?>">

          <button type="submit" class="w-full inline-flex items-center justify-center gap-2 rounded-lg bg-orange-500 px-4 py-2.5 text-sm font-semibold text-white hover:bg-orange-600 transition">
            <i class="fa-solid fa-key"></i> Simpan Password
          </button>
        </div>
      </form>

    </div>

  </div>
</div>

<script>
(function () {
  document.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var input = document.getElementById(btn.getAttribute('data-toggle-password'));
      if (!input) return;
      var icon = btn.querySelector('i');
      var show = input.type === 'password';
      input.type = show ? 'text' : 'password';
      icon.classList.toggle('fa-eye', show);
      icon.classList.toggle('fa-eye-slash', !show);
    });
  });
})();
</script>

<?= view('Dashboard\Views\_foot') ?>