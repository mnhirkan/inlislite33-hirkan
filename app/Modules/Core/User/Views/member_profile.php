<?php
$anggota     = $anggota ?? null;
$member      = $member ?? null;
$user        = $user ?? null;
$logo        = $logo ?? '';
$badge_p     = (int) ($pelanggaran_badge ?? 0);
$currentUser = user();

$active = trim((string) ($anggota->nama_lengkap ?? ($member->Fullname ?? '')));
if ($active === '' && is_object($user)) {
    $active = trim((string) ($user->first_name ?? '') . ' ' . (string) ($user->last_name ?? ''));
}
if ($active === '') {
    $active = is_object($user) ? (string) ($user->username ?? 'Anggota') : 'Anggota';
}

$status_akte  = (string) ($anggota->status ?? 'Aktif');
$is_aktif     = ($status_akte === 'Aktif');
$no_anggota   = (string) ($anggota->no_anggota ?? '-');
$tipe         = (string) ($anggota->tipe_anggota ?? '-');
$tgl_daftar   = ! empty($anggota->tgl_daftar) ? date('d F Y', strtotime($anggota->tgl_daftar)) : '-';
$tgl_expired  = ! empty($anggota->tgl_expired) ? date('d F Y', strtotime($anggota->tgl_expired)) : '-';

// --- Data kontak & alamat dari tabel members (sama dengan form data anggota) ---
$mm           = $member ?? null;
$m_phone      = trim((string) ($mm->Phone ?? ''));
if ($m_phone === '') { $m_phone = trim((string) ($mm->NoHp ?? '')); }
$m_email      = trim((string) ($mm->Email ?? ''));
$m_addr       = trim((string) ($mm->Address ?? ''));
$m_prov       = trim((string) ($mm->Province ?? ''));
$m_city       = trim((string) ($mm->City ?? ''));
$m_kec        = trim((string) ($mm->Kecamatan ?? ''));
$m_kel        = trim((string) ($mm->Kelurahan ?? ''));
$m_rt         = trim((string) ($mm->RT ?? ''));
$m_rw         = trim((string) ($mm->RW ?? ''));
$m_addrnow    = trim((string) ($mm->AddressNow ?? ''));
$m_provnow    = trim((string) ($mm->ProvinceNow ?? ''));
$m_citynow    = trim((string) ($mm->CityNow ?? ''));
$m_kecnow     = trim((string) ($mm->KecamatanNow ?? ''));
$m_kelnow     = trim((string) ($mm->KelurahanNow ?? ''));
$m_rtnow      = trim((string) ($mm->RTNow ?? ''));
$m_rwnow      = trim((string) ($mm->RWNow ?? ''));

$domisili_kosong = $m_addrnow === '' && $m_provnow === '' && $m_citynow === '' && $m_kecnow === '' && $m_kelnow === '';
$domisili_sama   = $m_addrnow === $m_addr && $m_provnow === $m_prov && $m_citynow === $m_city
    && $m_kecnow === $m_kec && $m_kelnow === $m_kel && $m_rtnow === $m_rt && $m_rwnow === $m_rw;
$is_similar_checked = ($domisili_kosong || $domisili_sama) ? ' checked' : '';

// --- Foto profil & inisial ---
$avatar = '';
if (is_object($user) && trim((string) ($user->avatar ?? '')) !== '' && file_exists(ROOTPATH . 'public/uploads/user/' . $user->avatar)) {
    $avatar = base_url('uploads/user/' . $user->avatar);
} elseif (is_object($member) && trim((string) ($member->PhotoUrl ?? '')) !== '') {
    $avatar = base_url('uploads/anggota/' . trim((string) $member->PhotoUrl));
}
$inisial = mb_strtoupper(mb_substr($active, 0, 1, 'UTF-8'), 'UTF-8');

$branch = is_object($user) ? get_ref_single('branchs', 'ID=' . $user->branch_id, 'data') : null;
if (! empty($branch)) {
    $provinsi  = get_ref_single('t_region', 'npp=' . $branch->NPP_Provinsi_id);
    $kabkota   = get_ref_single('t_region', 'npp=' . $branch->NPP_KabKota_id);
    $kecamatan = get_ref_single('t_region', 'npp=' . $branch->NPP_Kecamatan_id);
    $kelurahan = get_ref_single('t_region', 'npp=' . $branch->NPP_Kelurahan_id);
}

$chrome = [
    'active_menu'       => 'user/profile',
    'anggota'           => $anggota,
    'user'              => $user,
    'member'            => $member,
    'logo'              => $logo,
    'title'             => $title ?? 'Pengaturan Profil',
    'pelanggaran_badge' => $badge_p,
];

$edit_url     = site_url('user/save_profile');
$upload_url   = site_url('api/user/upload_file');
$password_url = site_url('user/password/change');
?>
<?= view('Dashboard\Views\_head', $chrome) ?>

<div class="p-6">

  <div class="flex flex-wrap items-center gap-x-3 gap-y-2">
    <h1 class="text-2xl font-bold text-gray-900">Pengaturan Profil</h1>
    <span class="inline-flex items-center gap-1.5 rounded-full <?= $is_aktif ? 'bg-green-100 border-green-200 text-green-700' : 'bg-red-100 border-red-200 text-red-700' ?> border px-3 py-1 text-xs font-bold">
      <span class="w-1.5 h-1.5 rounded-full <?= $is_aktif ? 'bg-green-500' : 'bg-red-500' ?>"></span><?= esc($status_akte) ?>
    </span>
  </div>
  <p class="mt-1 text-sm text-gray-500">Kelola data kontak, alamat, foto, dan keamanan akun Anda.</p>

  <div class="mt-6 grid grid-cols-1 lg:grid-cols-12 gap-6">

    <section class="lg:col-span-7 space-y-6">

      <div class="bg-orange-50 rounded-lg p-6">
        <div class="flex flex-col sm:flex-row sm:items-center gap-5">
          <span class="shrink-0 w-20 h-20 rounded-full bg-orange-500 text-white text-3xl font-bold flex items-center justify-center ring-4 ring-white shadow overflow-hidden">
            <?php if ($avatar !== ''): ?>
              <img src="<?= esc($avatar) ?>" alt="" class="w-full h-full object-cover">
            <?php else: ?>
              <?= esc($inisial) ?>
            <?php endif; ?>
          </span>
          <div class="min-w-0">
            <h2 class="text-xl font-bold text-gray-900 leading-tight"><?= esc($active) ?></h2>
            <p class="text-sm text-gray-500 mt-0.5">No. Anggota: <?= esc($no_anggota) ?></p>
            <p class="text-sm text-gray-500">Tipe: <?= esc($tipe) ?></p>
          </div>
        </div>
      </div>

      <div class="bg-white shadow-sm rounded-lg overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100">
          <h3 class="text-base font-bold text-gray-900">Informasi Akun</h3>
        </div>
        <ul class="divide-y divide-dashed divide-gray-200 px-5">
          <li class="flex items-start justify-between gap-3 py-3.5 text-sm">
            <span class="flex items-center gap-3 text-gray-500 min-w-0">
              <i class="fa-solid fa-user w-4 text-center text-orange-400"></i>
              <span class="whitespace-nowrap">Username</span>
            </span>
            <span class="font-semibold text-gray-900 text-right break-words min-w-0"><?= esc($user->username ?? '-') ?></span>
          </li>
          <li class="flex items-start justify-between gap-3 py-3.5 text-sm">
            <span class="flex items-center gap-3 text-gray-500 min-w-0">
              <i class="fa-solid fa-id-card w-4 text-center text-orange-400"></i>
              <span class="whitespace-nowrap">No. Anggota</span>
            </span>
            <span class="font-semibold text-gray-900 text-right break-words min-w-0"><?= esc($no_anggota) ?></span>
          </li>
          <li class="flex items-start justify-between gap-3 py-3.5 text-sm">
            <span class="flex items-center gap-3 text-gray-500 min-w-0">
              <i class="fa-solid fa-envelope w-4 text-center text-orange-400"></i>
              <span class="whitespace-nowrap">Email</span>
            </span>
            <span class="font-semibold text-gray-900 text-right break-words min-w-0"><?= esc($m_email !== '' ? $m_email : ($user->email ?? '-')) ?></span>
          </li>
          <li class="flex items-start justify-between gap-3 py-3.5 text-sm">
            <span class="flex items-center gap-3 text-gray-500 min-w-0">
              <i class="fa-solid fa-phone w-4 text-center text-orange-400"></i>
              <span class="whitespace-nowrap">No. HP / Telepon</span>
            </span>
            <span class="font-semibold text-gray-900 text-right break-words min-w-0"><?= esc($m_phone !== '' ? $m_phone : '-') ?></span>
          </li>
          <li class="flex items-start justify-between gap-3 py-3.5 text-sm">
            <span class="flex items-center gap-3 text-gray-500 min-w-0">
              <i class="fa-solid fa-users w-4 text-center text-orange-400"></i>
              <span class="whitespace-nowrap">Group</span>
            </span>
            <span class="font-semibold text-gray-900 text-right break-words min-w-0">
              <?php foreach (($currentGroups ?? []) as $group) : ?>
                <span class="inline-block mb-1 mr-1 rounded-full bg-orange-100 text-orange-700 px-2.5 py-0.5 text-xs font-semibold"><?= esc($group) ?></span>
              <?php endforeach; ?>
            </span>
          </li>
          <li class="flex items-start justify-between gap-3 py-3.5 text-sm">
            <span class="flex items-center gap-3 text-gray-500 min-w-0">
              <i class="fa-solid fa-location-dot w-4 text-center text-orange-400"></i>
              <span class="whitespace-nowrap">Alamat (Identitas)</span>
            </span>
            <span class="font-semibold text-gray-900 text-right break-words min-w-0">
              <?= esc($m_addr !== '' ? $m_addr : '-') ?>
              <?php if ($m_prov !== '' || $m_city !== '' || $m_kec !== '' || $m_kel !== ''): ?>
                <span class="block mt-0.5 font-medium text-xs text-gray-500">
                  <?= implode(' › ', array_filter([$m_prov, $m_city, $m_kec, $m_kel])) ?>
                  <?= ($m_rt !== '' || $m_rw !== '') ? ' • RT ' . esc($m_rt) . '/RW ' . esc($m_rw) : '' ?>
                </span>
              <?php else: ?>
                <?= ($m_rt !== '' || $m_rw !== '') ? ' RT ' . esc($m_rt) . '/RW ' . esc($m_rw) : '' ?>
              <?php endif; ?>
            </span>
          </li>
          <li class="flex items-start justify-between gap-3 py-3.5 text-sm">
            <span class="flex items-center gap-3 text-gray-500 min-w-0">
              <i class="fa-solid fa-location-dot w-4 text-center text-orange-400"></i>
              <span class="whitespace-nowrap">Alamat (Domisili)</span>
            </span>
            <span class="font-semibold text-gray-900 text-right break-words min-w-0">
              <?= esc($m_addrnow !== '' ? $m_addrnow : '-') ?>
              <?php if ($m_provnow !== '' || $m_citynow !== '' || $m_kecnow !== '' || $m_kelnow !== ''): ?>
                <span class="block mt-0.5 font-medium text-xs text-gray-500">
                  <?= implode(' › ', array_filter([$m_provnow, $m_citynow, $m_kecnow, $m_kelnow])) ?>
                  <?= ($m_rtnow !== '' || $m_rwnow !== '') ? ' • RT ' . esc($m_rtnow) . '/RW ' . esc($m_rwnow) : '' ?>
                </span>
              <?php else: ?>
                <?= ($m_rtnow !== '' || $m_rwnow !== '') ? ' RT ' . esc($m_rtnow) . '/RW ' . esc($m_rwnow) : '' ?>
              <?php endif; ?>
            </span>
          </li>
          <li class="flex items-start justify-between gap-3 py-3.5 text-sm">
            <span class="flex items-center gap-3 text-gray-500 min-w-0">
              <i class="fa-solid fa-circle-check w-4 text-center text-orange-400"></i>
              <span class="whitespace-nowrap">Status Akun</span>
            </span>
            <span>
              <?php if ($is_aktif): ?>
                <span class="inline-flex items-center gap-1 rounded-full bg-green-100 text-green-700 px-2.5 py-0.5 text-xs font-semibold"><span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>Aktif</span>
              <?php else: ?>
                <span class="inline-flex items-center gap-1 rounded-full bg-red-100 text-red-700 px-2.5 py-0.5 text-xs font-semibold"><span class="w-1.5 h-1.5 rounded-full bg-red-500"></span><?= esc($status_akte) ?></span>
              <?php endif; ?>
            </span>
          </li>
        </ul>
      </div>

      <?php if (! empty($branch)) : ?>
      <div class="bg-white shadow-sm rounded-lg overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100">
          <h3 class="text-base font-bold text-gray-900">Informasi NPP (Branch)</h3>
        </div>
        <div class="px-5 py-4 grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-3 text-sm">
          <div><span class="text-gray-500">Nomor</span><p class="font-semibold text-gray-900"><?= esc(strtoupper((string) ($branch->NPP_id ?? '-'))) ?></p></div>
          <div><span class="text-gray-500">Nama</span><p class="font-semibold text-gray-900"><?= esc(strtoupper((string) ($branch->Name ?? '-'))) ?></p></div>
          <div><span class="text-gray-500">Jenis</span><p class="font-semibold text-gray-900"><?= esc((string) ($branch->NPP_Jenis ?? '-')) ?></p></div>
          <div><span class="text-gray-500">Provinsi</span><p class="font-semibold text-gray-900"><?= esc(strtoupper((string) ($provinsi->name ?? '-'))) ?></p></div>
          <div><span class="text-gray-500">Kab/Kota</span><p class="font-semibold text-gray-900"><?= esc(strtoupper((string) ($kabkota->name ?? '-'))) ?></p></div>
          <div><span class="text-gray-500">Kecamatan</span><p class="font-semibold text-gray-900"><?= esc(strtoupper((string) ($kecamatan->name ?? '-'))) ?></p></div>
          <div><span class="text-gray-500">Kelurahan</span><p class="font-semibold text-gray-900"><?= esc(strtoupper((string) ($kelurahan->name ?? '-'))) ?></p></div>
          <div class="sm:col-span-2"><span class="text-gray-500">Alamat</span><p class="font-semibold text-gray-900"><?= esc((string) ($branch->Address ?? '-')) ?></p></div>
        </div>
      </div>
      <?php endif; ?>

    </section>

    <aside class="lg:col-span-5 space-y-6">

      <div class="bg-white shadow-sm rounded-lg p-6">
        <h3 class="text-base font-bold text-gray-900 mb-1">Edit Data Anggota</h3>
        <p class="text-xs text-gray-500 mb-4">Perubahan disimpan ke data anggota (sama dengan form data anggota).</p>
        <div id="editMessage" class="hidden mb-4 rounded-xl px-4 py-3 text-sm"></div>
        <form id="frmEditProfile" data-action="<?= esc($edit_url) ?>">
          <div class="space-y-5">

            <div>
              <h4 class="text-sm font-bold text-gray-700 mb-3 flex items-center gap-2">
                <i class="fa-solid fa-address-book text-orange-400"></i> Kontak
              </h4>
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                  <label for="ep_phone" class="block text-sm font-semibold text-gray-700 mb-1">No. HP / Whatsapp</label>
                  <input type="text" id="ep_phone" name="Phone" value="<?= esc($m_phone) ?>" placeholder="No. HP / Whatsapp" class="w-full rounded-lg border border-gray-200 px-3.5 py-2.5 text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-orange-300 focus:border-orange-300 transition">
                </div>
                <div>
                  <label for="ep_email" class="block text-sm font-semibold text-gray-700 mb-1">Email</label>
                  <input type="email" id="ep_email" name="Email" value="<?= esc($m_email !== '' ? $m_email : ($user->email ?? '')) ?>" placeholder="Alamat email" class="w-full rounded-lg border border-gray-200 px-3.5 py-2.5 text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-orange-300 focus:border-orange-300 transition">
                </div>
              </div>
            </div>

            <div>
              <h4 class="text-sm font-bold text-gray-700 mb-3 flex items-center gap-2">
                <i class="fa-solid fa-location-dot text-orange-400"></i> Alamat Sesuai Identitas
              </h4>
              <div class="space-y-4">
                <div>
                  <label for="ep_Address" class="block text-sm font-semibold text-gray-700 mb-1">Alamat Lengkap</label>
                  <input type="text" id="ep_Address" name="Address" value="<?= esc($m_addr) ?>" placeholder="Alamat lengkap" class="w-full rounded-lg border border-gray-200 px-3.5 py-2.5 text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-orange-300 focus:border-orange-300 transition">
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                  <div>
                    <label for="ep_Province" class="block text-sm font-semibold text-gray-700 mb-1">Provinsi</label>
                    <input type="text" id="ep_Province" name="Province" value="<?= esc($m_prov) ?>" placeholder="Provinsi" class="w-full rounded-lg border border-gray-200 px-3.5 py-2.5 text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-orange-300 focus:border-orange-300 transition">
                  </div>
                  <div>
                    <label for="ep_City" class="block text-sm font-semibold text-gray-700 mb-1">Kota / Kabupaten</label>
                    <input type="text" id="ep_City" name="City" value="<?= esc($m_city) ?>" placeholder="Kota / Kabupaten" class="w-full rounded-lg border border-gray-200 px-3.5 py-2.5 text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-orange-300 focus:border-orange-300 transition">
                  </div>
                  <div>
                    <label for="ep_Kecamatan" class="block text-sm font-semibold text-gray-700 mb-1">Kecamatan</label>
                    <input type="text" id="ep_Kecamatan" name="Kecamatan" value="<?= esc($m_kec) ?>" placeholder="Kecamatan" class="w-full rounded-lg border border-gray-200 px-3.5 py-2.5 text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-orange-300 focus:border-orange-300 transition">
                  </div>
                  <div>
                    <label for="ep_Kelurahan" class="block text-sm font-semibold text-gray-700 mb-1">Kelurahan</label>
                    <input type="text" id="ep_Kelurahan" name="Kelurahan" value="<?= esc($m_kel) ?>" placeholder="Kelurahan" class="w-full rounded-lg border border-gray-200 px-3.5 py-2.5 text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-orange-300 focus:border-orange-300 transition">
                  </div>
                  <div>
                    <label for="ep_RT" class="block text-sm font-semibold text-gray-700 mb-1">RT</label>
                    <input type="text" id="ep_RT" name="RT" value="<?= esc($m_rt) ?>" maxlength="3" placeholder="000" class="w-full rounded-lg border border-gray-200 px-3.5 py-2.5 text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-orange-300 focus:border-orange-300 transition">
                  </div>
                  <div>
                    <label for="ep_RW" class="block text-sm font-semibold text-gray-700 mb-1">RW</label>
                    <input type="text" id="ep_RW" name="RW" value="<?= esc($m_rw) ?>" maxlength="3" placeholder="000" class="w-full rounded-lg border border-gray-200 px-3.5 py-2.5 text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-orange-300 focus:border-orange-300 transition">
                  </div>
                </div>
              </div>
            </div>

            <div>
              <h4 class="text-sm font-bold text-gray-700 mb-3 flex items-center gap-2">
                <i class="fa-solid fa-house-chimney text-orange-400"></i> Alamat Domisili
              </h4>
              <label class="inline-flex items-center gap-2 mb-3 text-sm text-gray-600 cursor-pointer">
                <input type="checkbox" id="ep_is_similar" name="is_similar" value="1"<?= $is_similar_checked ?> class="w-4 h-4 rounded accent-orange-500">
                Sama dengan alamat identitas
              </label>
              <div class="space-y-4">
                <div>
                  <label for="ep_AddressNow" class="block text-sm font-semibold text-gray-700 mb-1">Alamat Lengkap</label>
                  <input type="text" id="ep_AddressNow" name="AddressNow" value="<?= esc($m_addrnow) ?>" placeholder="Alamat lengkap" class="w-full rounded-lg border border-gray-200 px-3.5 py-2.5 text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-orange-300 focus:border-orange-300 transition">
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                  <div>
                    <label for="ep_ProvinceNow" class="block text-sm font-semibold text-gray-700 mb-1">Provinsi</label>
                    <input type="text" id="ep_ProvinceNow" name="ProvinceNow" value="<?= esc($m_provnow) ?>" placeholder="Provinsi" class="w-full rounded-lg border border-gray-200 px-3.5 py-2.5 text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-orange-300 focus:border-orange-300 transition">
                  </div>
                  <div>
                    <label for="ep_CityNow" class="block text-sm font-semibold text-gray-700 mb-1">Kota / Kabupaten</label>
                    <input type="text" id="ep_CityNow" name="CityNow" value="<?= esc($m_citynow) ?>" placeholder="Kota / Kabupaten" class="w-full rounded-lg border border-gray-200 px-3.5 py-2.5 text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-orange-300 focus:border-orange-300 transition">
                  </div>
                  <div>
                    <label for="ep_KecamatanNow" class="block text-sm font-semibold text-gray-700 mb-1">Kecamatan</label>
                    <input type="text" id="ep_KecamatanNow" name="KecamatanNow" value="<?= esc($m_kecnow) ?>" placeholder="Kecamatan" class="w-full rounded-lg border border-gray-200 px-3.5 py-2.5 text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-orange-300 focus:border-orange-300 transition">
                  </div>
                  <div>
                    <label for="ep_KelurahanNow" class="block text-sm font-semibold text-gray-700 mb-1">Kelurahan</label>
                    <input type="text" id="ep_KelurahanNow" name="KelurahanNow" value="<?= esc($m_kelnow) ?>" placeholder="Kelurahan" class="w-full rounded-lg border border-gray-200 px-3.5 py-2.5 text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-orange-300 focus:border-orange-300 transition">
                  </div>
                  <div>
                    <label for="ep_RTNow" class="block text-sm font-semibold text-gray-700 mb-1">RT</label>
                    <input type="text" id="ep_RTNow" name="RTNow" value="<?= esc($m_rtnow) ?>" maxlength="3" placeholder="000" class="w-full rounded-lg border border-gray-200 px-3.5 py-2.5 text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-orange-300 focus:border-orange-300 transition">
                  </div>
                  <div>
                    <label for="ep_RWNow" class="block text-sm font-semibold text-gray-700 mb-1">RW</label>
                    <input type="text" id="ep_RWNow" name="RWNow" value="<?= esc($m_rwnow) ?>" maxlength="3" placeholder="000" class="w-full rounded-lg border border-gray-200 px-3.5 py-2.5 text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-orange-300 focus:border-orange-300 transition">
                  </div>
                </div>
              </div>
            </div>

            <button type="submit" class="w-full inline-flex items-center justify-center gap-2 rounded-lg bg-orange-500 px-4 py-2.5 text-sm font-semibold text-white hover:bg-orange-600 transition">
              <i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan
            </button>
          </div>
        </form>
      </div>

      <div class="bg-white shadow-sm rounded-lg p-6">
        <h3 class="text-base font-bold text-gray-900 mb-4">Ubah Foto</h3>
        <div id="uploadMessage" class="hidden mb-4 rounded-xl px-4 py-3 text-sm"></div>
        <form id="frmUploadAvatar" data-action="<?= esc($upload_url) ?>">
          <input type="hidden" name="upload_id" value="<?= (int) ($user->id ?? 0) ?>">
          <input type="hidden" name="upload_field" value="avatar">
          <input type="hidden" name="upload_title" value="Avatar">
          <label for="ua_file" class="block text-sm font-semibold text-gray-700 mb-1">Foto Profil</label>
          <input type="file" id="ua_file" name="file_pendukung[]" accept="image/*" class="block w-full text-sm text-gray-500 file:mr-3 file:rounded-lg file:border-0 file:bg-orange-50 file:px-4 file:py-2.5 file:text-sm file:font-semibold file:text-orange-600 hover:file:bg-orange-100 transition">
          <p class="mt-2 text-xs text-gray-400">Format JPG, PNG, GIF. Maksimal 2MB.</p>
          <button type="submit" class="mt-4 w-full inline-flex items-center justify-center gap-2 rounded-lg border border-orange-500 bg-transparent px-4 py-2.5 text-sm font-semibold text-orange-500 hover:bg-orange-50 transition">
            <i class="fa-solid fa-upload"></i> Unggah Foto
          </button>
        </form>
      </div>

      <div class="bg-white border border-gray-200 rounded-lg p-6">
        <div class="flex items-center gap-3">
          <span class="shrink-0 w-11 h-11 rounded-lg bg-orange-50 text-orange-500 flex items-center justify-center">
            <i class="fa-solid fa-key"></i>
          </span>
          <div class="min-w-0">
            <h3 class="text-base font-bold text-gray-900">Keamanan Akun</h3>
            <p class="text-xs text-gray-500 mt-0.5">Berlaku s/d <?= esc($tgl_expired) ?></p>
          </div>
        </div>
        <a href="<?= esc($password_url) ?>" class="mt-4 w-full inline-flex items-center justify-center gap-2 rounded-lg border border-orange-500 bg-transparent px-4 py-2.5 text-sm font-semibold text-orange-500 hover:bg-orange-50 transition">
          <i class="fa-solid fa-lock"></i> Ganti Password
        </a>
      </div>

    </aside>

  </div>

</div>

<script>
(function () {
  function showMessage(el, ok, text) {
    el.classList.remove('hidden');
    el.classList.toggle('bg-green-50', ok);
    el.classList.toggle('text-green-700', ok);
    el.classList.toggle('border', ok);
    el.classList.toggle('border-green-200', ok);
    el.classList.toggle('bg-red-50', !ok);
    el.classList.toggle('text-red-700', !ok);
    el.classList.toggle('border', !ok);
    el.classList.toggle('border-red-200', !ok);
    el.textContent = text;
  }

  var sim = document.getElementById('ep_is_similar');

  function copyIdentitasToDomisili() {
    ['Address', 'Province', 'City', 'Kecamatan', 'Kelurahan', 'RT', 'RW'].forEach(function (n) {
      var src = document.getElementById('ep_' + n);
      var dst = document.getElementById('ep_' + n + 'Now');
      if (src && dst) {
        dst.value = src.value;
        dst.disabled = true;
        dst.classList.add('bg-gray-100');
      }
    });
  }

  function clearDomisiliDisabled() {
    ['AddressNow', 'ProvinceNow', 'CityNow', 'KecamatanNow', 'KelurahanNow', 'RTNow', 'RWNow'].forEach(function (n) {
      var d = document.getElementById('ep_' + n);
      if (d) {
        d.disabled = false;
        d.classList.remove('bg-gray-100');
      }
    });
  }

  if (sim) {
    sim.addEventListener('change', function () {
      if (this.checked) { copyIdentitasToDomisili(); }
      else { clearDomisiliDisabled(); }
    });
    if (sim.checked) { copyIdentitasToDomisili(); }
  }

  var editForm = document.getElementById('frmEditProfile');
  var editMsg = document.getElementById('editMessage');
  if (editForm) {
    editForm.addEventListener('submit', function (e) {
      e.preventDefault();
      editMsg.classList.add('hidden');
      var btn = editForm.querySelector('button[type="submit"]');
      btn.disabled = true;
      var original = btn.innerHTML;
      btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-1"></i> Menyimpan...';

      fetch(editForm.getAttribute('data-action'), {
        method: 'POST',
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        body: new FormData(editForm)
      }).then(function (res) {
        return res.json().catch(function () { return {}; }).then(function (data) { return { res: res, data: data }; });
      }).then(function (r) {
        if (r.res.status >= 200 && r.res.status < 300 && r.data && r.data.status === 201) {
          showMessage(editMsg, true, 'Data anggota berhasil disimpan. Memuat ulang...');
          setTimeout(function () { window.location.reload(); }, 900);
        } else {
          var err = (r.data && r.data.messages && (r.data.messages.error || r.data.messages.success)) || 'Data gagal disimpan. Coba lagi.';
          showMessage(editMsg, false, String(err).replace(/<[^>]*>/g, ' '));
          btn.disabled = false;
          btn.innerHTML = original;
        }
      }).catch(function () {
        showMessage(editMsg, false, 'Terjadi kesalahan koneksi. Coba lagi.');
        btn.disabled = false;
        btn.innerHTML = original;
      });
    });
  }

  var upForm = document.getElementById('frmUploadAvatar');
  var upMsg = document.getElementById('uploadMessage');
  if (upForm) {
    upForm.addEventListener('submit', function (e) {
      e.preventDefault();
      upMsg.classList.add('hidden');
      var file = document.getElementById('ua_file');
      if (!file.files.length) {
        showMessage(upMsg, false, 'Silakan pilih file foto terlebih dahulu.');
        return;
      }
      var btn = upForm.querySelector('button[type="submit"]');
      btn.disabled = true;
      var original = btn.innerHTML;
      btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-1"></i> Mengunggah...';

      fetch(upForm.getAttribute('data-action'), {
        method: 'POST',
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        body: new FormData(upForm)
      }).then(function (res) {
        return res.json().catch(function () { return {}; }).then(function (data) { return { res: res, data: data }; });
      }).then(function (r) {
        if (r.res.status >= 200 && r.res.status < 300 && r.data && r.data.status === 201) {
          showMessage(upMsg, true, 'Foto berhasil diperbarui. Memuat ulang...');
          setTimeout(function () { window.location.reload(); }, 900);
        } else {
          var err = (r.data && r.data.messages && r.data.messages.error) || 'Upload gagal. Coba lagi.';
          showMessage(upMsg, false, String(err).replace(/<[^>]*>/g, ' '));
          btn.disabled = false;
          btn.innerHTML = original;
        }
      }).catch(function () {
        showMessage(upMsg, false, 'Terjadi kesalahan koneksi. Coba lagi.');
        btn.disabled = false;
        btn.innerHTML = original;
      });
    });
  }
})();
</script>

<?= view('Dashboard\Views\_foot') ?>