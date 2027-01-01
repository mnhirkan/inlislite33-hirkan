<?php
$default_no  = base_url('uploads/default/nophoto.jpg');
$image = base_url('uploads/anggota/' . ($member->PhotoUrl ?? ''));
if (empty($member->PhotoUrl)) {
    $image = $default_no;
}
?>

<div class="card-shadow-dark profile-responsive card-border mb-2 card">
    <div class="card-body text-center" style="padding:24px 16px">
        <img src="<?= $image ?>" onerror="this.onerror=null;this.src='<?= $default_no ?>';"
             class="rounded" style="width:120px;height:120px;object-fit:cover;border:3px solid #e2e8f0"
             alt="User Photo">
        <h5 class="mt-3 mb-1 font-weight-bold" style="color:#1e293b"><?= $member->Fullname ?? '-' ?></h5>
        <small class="text-muted"><?= $member->MemberNo ?? '-' ?></small>
    </div>
</div>

<?php if (!empty($member->Location_loan_ids)): ?>
	<?php foreach (get_ref_table('m_lokasiperpustakaan', ['id', 'name', 'alamat'], 'id in (' . $member->Location_loan_ids . ')', 'data') as $row): ?>
		<div class="mb-2 card">
			<div class="card-body">
				<div class="widget-content p-0">
					<div class="widget-content-wrapper">
						<div class="widget-content-left mr-3">
							<i class="fa fa-map-marker"></i>
						</div>
						<div class="widget-content-left">
							<div class="widget-heading"><?= $row->name ?></div>
						</div>
						<div class="widget-content-right">
						</div>
					</div>
					<p class="mt-1">
						<?= $row->alamat ?>
					</p>
					<!-- <p class="mt-3">
						<a href="https://maps.google.com/?q=" target="_blank" title="Lihat Google Maps" class="btn btn-sm btn-secondary" style="min-width:35px"><i class="fa fa-map"> </i> Google Maps</a> 
					</p> -->
				</div>
			</div>
		</div>
	<?php endforeach; ?>
<?php endif; ?>