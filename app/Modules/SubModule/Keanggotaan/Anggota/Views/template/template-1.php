<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Kartu Anggota Perpustakaan</title>
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;900&display=swap" rel="stylesheet">
	<style>
		@page {
			size: 1004px 618px;
			margin: 0;
		}
		* { margin: 0; padding: 0; box-sizing: border-box; }
		body {
			font-family: 'Inter', sans-serif;
			width: 1004px;
			height: 618px;
			overflow: hidden;
		}
		.card {
			width: 1004px;
			height: 618px;
			background: url('{perpus_bg}') no-repeat center center / cover;
			position: relative;
			display: flex;
			overflow: hidden;
		}
		.card::before {
			content: '';
			position: absolute;
			inset: 0;
			background: linear-gradient(135deg, rgba(0,0,0,0.05) 0%, rgba(0,0,0,0.2) 100%);
			z-index: 1;
		}
		.left {
			flex: 1;
			position: relative;
			z-index: 2;
			padding: 40px;
			display: flex;
			flex-direction: column;
			justify-content: center;
			align-items: center;
		}
		.right {
			width: 380px;
			position: relative;
			z-index: 2;
			background: rgba(255,255,255,0.85);
			backdrop-filter: blur(12px);
			display: flex;
			flex-direction: column;
			justify-content: center;
			align-items: center;
			padding: 30px;
			gap: 20px;
		}
		.photo-frame {
			width: 220px;
			height: 260px;
			border-radius: 16px;
			border: 4px solid white;
			box-shadow: 0 8px 25px rgba(0,0,0,0.15);
			overflow: hidden;
			object-fit: cover;
		}
		.name {
			font-size: 36px;
			font-weight: 900;
			color: #1a1a2e;
			text-align: center;
			line-height: 1.2;
			text-shadow: 0 1px 3px rgba(255,255,255,0.8);
		}
		.member-no {
			font-size: 28px;
			font-weight: 700;
			color: #16213e;
			letter-spacing: 2px;
			background: rgba(255,255,255,0.6);
			padding: 8px 24px;
			border-radius: 30px;
			backdrop-filter: blur(4px);
		}
		.badge {
			background: #1a1a2e;
			color: white;
			font-size: 24px;
			font-weight: 700;
			padding: 10px 36px;
			border-radius: 40px;
			letter-spacing: 1px;
		}
		.qr img {
			width: 160px;
			height: 160px;
			display: block;
		}
		.footer {
			position: absolute;
			bottom: 24px;
			left: 40px;
			z-index: 3;
			display: flex;
			align-items: center;
			gap: 16px;
		}
		.footer img {
			width: 60px;
			height: 60px;
			border-radius: 50%;
			border: 2px solid white;
			object-fit: contain;
		}
		.footer span {
			font-size: 20px;
			font-weight: 600;
			color: white;
			text-shadow: 0 2px 6px rgba(0,0,0,0.5);
		}
		.expiry {
			font-size: 18px;
			color: #555;
			text-align: center;
			font-weight: 600;
		}
	</style>
</head>
<body>
	<div class="card">
		<div class="left">
			<div class="name">{anggota_nama}</div>
			<div style="height:20px"></div>
			<div class="member-no">{anggota_nomor}</div>
			<div style="height:16px"></div>
			<div class="badge">{anggota_jenis}</div>
		</div>
		<div class="right">
			<img class="photo-frame" src="{anggota_foto}" alt="Foto">
			<div class="qr">{anggota_barcode}</div>
			<div class="expiry">Berlaku hingga: {anggota_expiry}</div>
		</div>
		<div class="footer">
			<img src="{perpus_logo}" alt="Logo">
			<span>{perpus_nama}</span>
		</div>
	</div>
</body>
</html>
