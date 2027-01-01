<?= $this->extend('App\Views\layout\opac\layout'); ?>

<?= $this->section('content') ?>
<style>
	:root {
		--primary: #1565c0;
		--primary-dark: #1565c0;
		--primary-light: #e3f2fd;
		--accent: #a3e635;
		--light-gray: #f5f5f5;
		--text: #333333;
		--white: #ffffff;
		--shadow: rgba(0, 0, 0, 0.1);
		--border-radius: 12px;
		--brand-50: #e3f2fd;
		--brand-100: #bbdefb;
		--brand-500: #1565c0;
		--brand-600: #1565c0;
		--brand-700: #0d47a1;
	}

	.btn-brand:hover { background-color: #0d47a1 !important; }

	.page-container {
		background: #ffffff;
		min-height: 100vh;
		padding: 20px 0;
	}

	.content-wrapper {
		max-width: 1200px;
		margin: 0 auto;
		padding: 0 20px;
	}

	/* Header Section */
	.page-header {
		background: white;
		border-radius: var(--border-radius);
		padding: 30px;
		margin-bottom: 30px;
		box-shadow: 0 5px 15px var(--shadow);
		border-left: 5px solid var(--primary);
	}

	.library-info h1 {
		color: var(--primary);
		font-size: 1.8rem;
		font-weight: 700;
		margin-bottom: 5px;
	}

	.library-location {
		color: #666;
		font-size: 1.1rem;
		margin-bottom: 20px;
	}

	.breadcrumb-custom {
		background: var(--primary-light);
		padding: 12px 20px;
		border-radius: 25px;
		margin: 0;
		display: inline-flex;
		align-items: center;
		gap: 10px;
		font-size: 0.9rem;
	}

	.breadcrumb-custom a {
		color: var(--primary);
		text-decoration: none;
		font-weight: 500;
	}

	.breadcrumb-custom .active {
		color: var(--primary-dark);
		font-weight: 600;
	}

	/* Navigation Tabs */
	.nav-tabs-custom {
		background: white;
		border-radius: var(--border-radius);
		padding: 10px;
		margin-bottom: 30px;
		box-shadow: 0 3px 10px var(--shadow);
		display: flex;
		gap: 10px;
	}

	.nav-tab {
		flex: 1;
		padding: 15px 20px;
		text-align: center;
		border-radius: 8px;
		text-decoration: none;
		color: #666;
		font-weight: 500;
		transition: all 0.3s ease;
		background: transparent;
		border: 2px solid transparent;
	}

	.nav-tab:hover {
		background: var(--primary-light);
		color: var(--primary);
		text-decoration: none;
	}

	.nav-tab.active {
		background: var(--primary);
		color: white;
		border-color: var(--primary-dark);
		box-shadow: 0 3px 10px rgba(21, 101, 192, 0.3);
	}

	.nav-tab i {
		margin-right: 8px;
		font-size: 1.1rem;
	}

	/* Search Section */
	.search-section {
		background: white;
		border-radius: var(--border-radius);
		padding: 40px;
		margin-bottom: 30px;
		box-shadow: 0 5px 15px var(--shadow);
		text-align: center;
	}

	.search-title {
		color: var(--primary);
		font-size: 1.5rem;
		font-weight: 600;
		margin-bottom: 10px;
	}

	.search-subtitle {
		color: #666;
		margin-bottom: 30px;
		font-size: 1.1rem;
	}

	.search-form {
		max-width: 500px;
		margin: 0 auto;
	}

	.search-input-group {
		position: relative;
		display: flex;
		border-radius: 50px;
		overflow: hidden;
		box-shadow: 0 5px 20px var(--shadow);
		background: white;
	}

	.search-input {
		flex: 1;
		padding: 18px 25px;
		border: none;
		font-size: 16px;
		outline: none;
		background: white;
	}

	.search-input::placeholder {
		color: #999;
	}

	.search-btn {
		background: var(--primary);
		color: white;
		border: none;
		padding: 18px 30px;
		cursor: pointer;
		transition: all 0.3s;
		font-size: 16px;
		font-weight: 600;
	}

	.search-btn:hover {
		background: var(--primary-dark);
	}

	.search-btn i {
		margin-right: 8px;
	}

	/* Alert Messages */
	.alert-custom {
		border-radius: var(--border-radius);
		border: none;
		padding: 20px 25px;
		margin-bottom: 25px;
		font-size: 1rem;
		display: flex;
		align-items: center;
		box-shadow: 0 3px 10px var(--shadow);
	}

	.alert-warning-custom {
		background: #fff3cd;
		color: #856404;
		border-left: 5px solid #ffc107;
	}

	.alert-success-custom {
		background: #d4edda;
		color: #155724;
		border-left: 5px solid #28a745;
	}

	.alert-custom i {
		font-size: 1.5rem;
		margin-right: 15px;
	}

	.alert-close {
		margin-left: auto;
		background: none;
		border: none;
		font-size: 1.5rem;
		cursor: pointer;
		opacity: 0.7;
	}

	.alert-close:hover {
		opacity: 1;
	}

	.save-btn {
		background: #e2e8f0;
		color: white;
		border: none;
		padding: 18px 40px;
		border-radius: 50px;
		font-size: 1.1rem;
		font-weight: 600;
		cursor: pointer;
		transition: all 0.3s ease;
		box-shadow: 0 5px 15px rgba(21, 101, 192, 0.3);
		display: inline-flex;
		align-items: center;
		gap: 10px;
	}

	.save-btn:hover {
		transform: translateY(-2px);
		box-shadow: 0 8px 25px rgba(21, 101, 192, 0.4);
	}

	.save-btn i {
		font-size: 1.2rem;
	}

	/* Responsive */
	@media (max-width: 768px) {
		.nav-tabs-custom {
			flex-direction: column;
		}

		.nav-tab {
			margin-bottom: 5px;
		}

		.search-input-group {
			flex-direction: column;
			border-radius: 15px;
		}

		.search-btn {
			border-radius: 0 0 15px 15px;
		}

		.page-header {
			padding: 20px;
		}

		.search-section {
			padding: 25px;
		}
	}

	/* Animation */
	

	.content-wrapper>* {
		animation: fadeInUp 0.6s ease forwards;
	}

	.content-wrapper>*:nth-child(1) {
		animation-delay: 0.1s;
	}

	.content-wrapper>*:nth-child(2) {
		animation-delay: 0.2s;
	}

	.content-wrapper>*:nth-child(3) {
		animation-delay: 0.3s;
	}

	.content-wrapper>*:nth-child(4) {
		animation-delay: 0.4s;
	}
</style>

<div class="page-container" style="padding-top: 130px !important; padding-bottom: 40px !important;">
	<div class="content-wrapper">
		<!-- Header Section -->
		<div class="page-header" style="display:flex; gap:20px; flex-wrap:wrap; padding:0; border-left:none; box-shadow:none; background:transparent;">
			<div style="flex:7; min-width:250px; background:white; border-radius:12px; padding:30px; box-shadow:0 5px 15px var(--shadow); border-left:5px solid var(--primary);">
				<h1 style="color:var(--primary); font-size:1.8rem; font-weight:700; margin:0;"><?= $data->Name ?? 'Perpustakaan' ?></h1>
				<div style="display:flex; justify-content:space-between; align-items:center; gap:10px; margin-top:5px;">
					<div style="color:#666; font-size:1.1rem;"><?= $data->LocationLibrary_name ?? 'Dinas Perpustakaan dan Kearsipan' ?></div>
					<a href="<?= base_url('buku-tamu/reset_lokasi') ?>" class="btn btn-sm btn-outline-primary">Reset Ruang</a>
				</div>
			</div>
			<div style="flex:3; min-width:150px; background:var(--primary); color:#fff; border-radius:12px; padding:20px 30px; box-shadow:0 5px 15px var(--shadow); display:flex; flex-direction:column; justify-content:center; align-items:center; text-align:center;">
				<div style="font-size:0.9rem; opacity:0.9;">Total Kunjungan Hari ini</div>
				<div style="font-size:2.5rem; font-weight:700; line-height:1.2;"><?= $totalKunjungan ?? '0' ?></div>
			</div>
		</div>

		<!-- Navigation Tabs -->
		<div class="nav-tabs-custom">
			<a href="<?= base_url('buku-tamu') ?>" class="nav-tab active">
				<i class="fas fa-user"></i>
				<span>Anggota</span>
			</a>
			<a href="<?= base_url('buku-tamu/non_anggota') ?>" class="nav-tab">
				<i class="fas fa-user-plus"></i>
				<span>Bukan Anggota</span>
			</a>
			<a href="<?= base_url('buku-tamu/rombongan') ?>" class="nav-tab">
				<i class="fas fa-users"></i>
				<span>Rombongan</span>
			</a>
		</div>

		<?php if (!empty($message)) : ?>
			<div class="alert-custom alert-warning-custom">
				<div><?= $message ?></div>
				<button type="button" class="alert-close" onclick="this.parentElement.style.display='none'">
					<span>&times;</span>
				</button>
			</div>
		<?php endif; ?>

		<?php if (empty($member)) : ?>
			<!-- Search Section -->
			<div class="search-section">
				<h2 class="search-title">Cari Anggota Perpustakaan</h2>
				<p class="search-subtitle">Masukkan nomor anggota untuk melanjutkan ke buku tamu</p>

				<form method="get" action="<?= base_url('buku-tamu') ?>" class="search-form">
					<div class="search-input-group">
						<input type="text"
							class="search-input"
							name="member_no"
							id="member_no"
							placeholder="Masukkan nomor anggota..."
							required>
						<button class="search-btn" type="submit">
							<i class="fas fa-search"></i>
							Cari Anggota
						</button>
					</div>
				</form>
			</div>

			<!-- Warning Alert -->
			<div class="alert-custom alert-warning-custom">
				<div>
					<strong>Perhatian!</strong><br>
					Silakan masukkan nomor anggota terlebih dahulu untuk melanjutkan pengisian buku tamu.
				</div>
				<button type="button" class="alert-close" onclick="this.parentElement.style.display='none'">
					<span>&times;</span>
				</button>
			</div>

		<?php else : ?>
			<!-- Member Found: Show Info + Tujuan Kunjungan -->
			<div class="search-section" style="text-align:left;">
				<div style="display:flex; gap:20px; flex-wrap:wrap; align-items:center; margin-bottom:25px;">
					<div style="flex:1; min-width:200px;">
						<h2 class="search-title" style="text-align:left; margin-bottom:5px;"><?= esc($member->Fullname) ?></h2>
						<p style="color:#666; margin:0;">No. Anggota: <strong><?= esc($member->MemberNo) ?></strong></p>
						<p style="color:#666; margin:0;">Email: <?= esc($member->Email ?: '-') ?> &nbsp;|&nbsp; Telepon: <?= esc($member->Phone ?: '-') ?></p>
					</div>
					<a href="<?= base_url('buku-tamu') ?>" class="btn" style="background:var(--primary-light); color:var(--primary-dark); border-radius:25px; padding:10px 20px; text-decoration:none; font-weight:600;">
						<i class="fas fa-arrow-left"></i> Cari Lagi
					</a>
				</div>

				<form method="post" action="<?= base_url('buku-tamu/store_anggota') ?>" id="frm_anggota">
					<?= csrf_field() ?>
					<input type="hidden" name="member_no" value="<?= esc($member->MemberNo) ?>">

					<?php if (!empty($tujuan_kunjungan)) : ?>
					<div class="form-group" style="max-width:400px;">
						<label for="TujuanKunjungan_id" style="font-weight:600; margin-bottom:8px; display:block;">Tujuan Kunjungan</label>
						<select class="form-control" name="TujuanKunjungan_id" id="TujuanKunjungan_id" style="padding:15px 20px; border:2px solid #e9ecef; border-radius:10px; font-size:16px;">
							<option value="" disabled selected> ----- Pilih ----- </option>
							<?php foreach ($tujuan_kunjungan as $row) : ?>
								<option value="<?= $row->ID ?>"><?= esc($row->TujuanKunjungan) ?></option>
							<?php endforeach; ?>
						</select>
					</div>
					<?php endif; ?>

					<div style="text-align:center; margin-top:25px;" id="autoSaveStatus">
						<span class="save-btn" style="background:var(--primary); pointer-events:none;">
							<i class="fas fa-spinner fa-spin"></i> Mencatat kunjungan otomatis...
						</span>
					</div>
					<noscript>
						<div style="text-align:center; margin-top:25px;">
							<button type="submit" class="save-btn">
								<i class="fas fa-check"></i> Catat Kunjungan
							</button>
						</div>
					</noscript>
				</form>
			</div>
		<?php endif; ?>
	</div>
</div>

<script>
	// Auto-focus pada input search
	document.addEventListener('DOMContentLoaded', function() {
		const searchInput = document.getElementById('member_no');
		if (searchInput) {
			searchInput.focus();
		}

		// Otomatis catat kunjungan saat nama anggota muncul
		const frm = document.getElementById('frm_anggota');
		if (frm) {
			let submitted = false;
			const doSubmit = () => {
				if (submitted) return;
				submitted = true;
				frm.submit();
			};
			// Pilih tujuan kunjungan -> langsung catat
			const tujuan = document.getElementById('TujuanKunjungan_id');
			if (tujuan) {
				tujuan.addEventListener('change', function() {
					if (this.value) doSubmit();
				});
			}
			// Tanpa pilihan / scan langsung -> catat otomatis setelah 1.5 detik
			setTimeout(doSubmit, 1500);
		}
	});

	// Enter key untuk submit form
	document.getElementById('member_no')?.addEventListener('keypress', function(e) {
		if (e.key === 'Enter') {
			e.preventDefault();
			this.closest('form').submit();
		}
	});

	// Animasi untuk alerts
	document.querySelectorAll('.alert-close').forEach(button => {
		button.addEventListener('click', function() {
			const alert = this.parentElement;
			alert.style.animation = 'fadeOut 0.3s ease forwards';
			setTimeout(() => {
				alert.style.display = 'none';
			}, 300);
		});
	});

	// Add fadeOut animation
	const style = document.createElement('style');
	style.textContent = `
	@keyframes fadeOut {
		from { opacity: 1; transform: translateY(0); }
		to { opacity: 0; transform: translateY(-20px); }
	}
`;
	document.head.appendChild(style);
</script>
<?php if (session()->getFlashdata('success')) : ?>
	<script>
		document.addEventListener('DOMContentLoaded', function() {
			Swal.fire({
				html: '<div style="font-size:0.9rem;color:#6b7280;">Selamat Datang di</div><div style="font-size:1.6rem;font-weight:700;color:#1f2937;"><?= session()->getFlashdata('success') ?></div>',
				showConfirmButton: false,
				timer: 3000,
				onOpen: function(popup) {
					var icon = popup.querySelector('.swal2-icon');
					if (icon) icon.style.display = 'none';
				}
			});

			// Suara "Selamat Datang"
			if ('speechSynthesis' in window) {
				var utter = new SpeechSynthesisUtterance('Selamat Datang');
				utter.lang = 'id-ID';
				utter.rate = 0.9;
				var voices = window.speechSynthesis.getVoices();
				var idVoice = voices.find(function(v) { return v.lang && v.lang.toLowerCase().indexOf('id') === 0; });
				if (idVoice) utter.voice = idVoice;
				window.speechSynthesis.speak(utter);
			}
		});
		// Chrome perlu load voices dulu
		if ('speechSynthesis' in window) {
			window.speechSynthesis.onvoiceschanged = function() {};
		}
	</script>
<?php endif; ?>



<?= $this->endsection() ?>