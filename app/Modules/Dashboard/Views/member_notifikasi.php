<?php
$notif_rows = is_array($notifikasi_rows ?? null) ? $notifikasi_rows : [];
$chrome = [
	'active_menu'       => 'member/notifikasi',
	'anggota'           => $anggota ?? null,
	'user'              => $user ?? null,
	'member'            => $member ?? null,
	'logo'              => $logo ?? '',
	'title'             => $title ?? 'Notifikasi',
	'pelanggaran_badge' => $pelanggaran_badge ?? 0,
];
?>
<?= view('Dashboard\Views\_head', $chrome) ?>

  <div class="p-6 space-y-6">
    <div>
      <h1 class="text-2xl font-bold text-gray-900">Notifikasi</h1>
      <p class="mt-1 text-sm text-gray-500">Pemberitahuan status pesanan dan aktivitas akun Anda.</p>
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
      <?php if (! empty($notif_rows)): ?>
        <div class="divide-y divide-gray-100">
          <?php foreach ($notif_rows as $n): ?>
            <div class="p-4 sm:p-5 flex gap-3">
              <span class="shrink-0 w-10 h-10 rounded-full bg-orange-50 text-orange-600 flex items-center justify-center">
                <i class="fa-solid fa-bell"></i>
              </span>
              <div class="min-w-0 flex-1">
                <div class="flex items-start justify-between gap-3">
                  <p class="font-bold text-gray-900"><?= esc($n->title ?? 'Notifikasi') ?></p>
                  <span class="shrink-0 text-xs text-gray-400 whitespace-nowrap"><?= ! empty($n->CreateDate) ? esc(date('d/m/Y H:i', strtotime($n->CreateDate))) : '' ?></span>
                </div>
                <p class="mt-1 text-sm text-gray-600 leading-relaxed"><?= esc($n->message ?? '') ?></p>
                <?php if (! empty($n->link)): ?>
                  <a href="<?= esc($n->link) ?>" class="mt-2 inline-flex items-center gap-1.5 text-xs font-bold text-orange-600 hover:text-orange-700">
                    <i class="fa-solid fa-arrow-right"></i>Lihat
                  </a>
                <?php endif; ?>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php else: ?>
        <p class="p-8 text-sm text-gray-500 text-center">Belum ada notifikasi.</p>
      <?php endif; ?>
    </div>
  </div>

<?= view('Dashboard\Views\_foot') ?>
