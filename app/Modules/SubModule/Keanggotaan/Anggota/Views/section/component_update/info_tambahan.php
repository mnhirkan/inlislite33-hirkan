<div class="row">
	<div class="col-md-12">
		<div id="accordion_tambahan" class="accordion-wrapper mb-3">
			<div class="card">
				<div class="card-header-tab card-header">
					<button type="button" data-bs-toggle="collapse" data-bs-target="#collapse_tambahan" aria-expanded="true" aria-controls="collapse_tambahan" class="text-left m-0 p-0 btn btn-link">
						<h5 class="m-0 p-0">
							<i class="header-icon lnr-layers icon-gradient bg-primary"></i> Info Tambahan
						</h5>
					</button>
				</div>
				<div data-bs-parent="#accordion_tambahan" id="collapse_tambahan" class="collapse show">
					<div class="card-body">
						<div class="form-row">
							<div class="col-md-12">
								<h5>Pekerjaan</h5>
							</div>
						</div>
						<div class="form-row">
							<?php if (is_form_field_active('16', $jenis_perpustakaan_id)) : ?>
								<div class="col-md-6">
									<div class="position-relative form-group">
										<label>Pekerjaan</label>
										<select class="form-control" name="Job_id" id="Job_id" tabindex="-1" aria-hidden="true">
											<option value="" <?= empty($anggota->Job_id) ? 'selected' : '' ?>> Pilih Pekerjaan </option>
											<?php foreach (get_ref_table('master_pekerjaan', 'id,Pekerjaan', null, 'data') as $row): ?>
												<option value="<?= $row->id ?>" <?= ($row->id == $anggota->Job_id) ? 'selected' : '' ?>> <?= $row->Pekerjaan ?></option>
											<?php endforeach; ?>
										</select>
									</div>
								</div>
							<?php endif; ?>
							<?php if (is_form_field_active('26', $jenis_perpustakaan_id)) : ?>
								<div class="col-md-6">
									<div class="position-relative form-group">
										<label for="name">Nama Institusi</label>
										<div>
											<input type="text" class="form-control" id="frm_create_InstitutionName" name="InstitutionName" placeholder="Nama Institusi" value="<?= set_value('InstitutionName', $anggota->InstitutionName); ?>" />
										</div>
									</div>
								</div>
							<?php endif; ?>
							<?php if (is_form_field_active('27', $jenis_perpustakaan_id)) : ?>
								<div class="col-md-6">
									<div class="position-relative form-group">
										<label for="name">Alamat Institusi</label>
										<div>
											<input type="text" class="form-control" id="frm_create_InstitutionAddress" name="InstitutionAddress" placeholder="Alamat Institusi" value="<?= set_value('InstitutionAddress', $anggota->InstitutionAddress); ?>" />
										</div>
									</div>
								</div>
							<?php endif; ?>
							<?php if (is_form_field_active('28', $jenis_perpustakaan_id)) : ?>
								<div class="col-md-6">
									<div class="position-relative form-group">
										<label for="name">Telepon Institusi</label>
										<div>
											<input type="text" class="form-control" id="frm_create_InstitutionPhone" name="InstitutionPhone" placeholder="Telepon Institusi" value="<?= set_value('InstitutionPhone', $anggota->InstitutionPhone); ?>" />
										</div>
									</div>
								</div>
							<?php endif; ?>
						</div>
						<div class="form-row">
							<div class="col-md-12">
								<h5>Pendidikan</h5>
							</div>
						</div>
						<div class="form-row">
							<?php if (is_form_field_active('19', $jenis_perpustakaan_id)) : ?>
								<div class="col-md-6">
									<div class="position-relative form-group">
										<label>Pendidikan</label>
										<select class="form-control" name="JenjangPendidikan_id" id="JenjangPendidikan_id" tabindex="-1" aria-hidden="true">
											<option value="" <?= empty($anggota->JenjangPendidikan_id) ? 'selected' : '' ?>> Pilih Pendidikans </option>
											<?php foreach (get_ref_table('master_pendidikan', 'id, Nama', null, 'data') as $row): ?>
												<option value="<?= $row->id ?>" <?= ($row->id == $anggota->JenjangPendidikan_id) ? 'selected' : '' ?>><?= $row->Nama ?></option>
											<?php endforeach; ?>
										</select>
									</div>
								</div>
							<?php endif; ?>
						</div>

						<div class="form-row">
							<div class="col-md-12">
								<h5>Nomor Darurat</h5>
							</div>
						</div>
						<div class="form-row">
							<div class="col-md-4">
								<div class="position-relative form-group">
									<label for="NamaDarurat">Nama</label>
									<div>
										<input type="text" class="form-control" id="NamaDarurat" name="NamaDarurat" placeholder="Nama Kontak Darurat" value="<?= set_value('NamaDarurat', $anggota->NamaDarurat); ?>" />
									</div>
								</div>
							</div>
							<div class="col-md-4">
								<div class="position-relative form-group">
									<label for="TelpDarurat">Nomor Whatsapp</label>
									<div>
										<input type="text" class="form-control" id="TelpDarurat" name="TelpDarurat" placeholder="Nomor Whatsapp" value="<?= set_value('TelpDarurat', $anggota->TelpDarurat); ?>" maxlength="15" />
									</div>
								</div>
							</div>
							<div class="col-md-4">
								<div class="position-relative form-group">
									<label for="StatusHubunganDarurat">Hubungan</label>
									<div>
										<select class="form-control" id="StatusHubunganDarurat" name="StatusHubunganDarurat">
											<option value="">Pilih Hubungan</option>
											<option value="Orang Tua" <?= ($anggota->StatusHubunganDarurat == 'Orang Tua') ? 'selected' : '' ?>>Orang Tua</option>
											<option value="Suami/Istri" <?= ($anggota->StatusHubunganDarurat == 'Suami/Istri') ? 'selected' : '' ?>>Suami/Istri</option>
											<option value="Saudara" <?= ($anggota->StatusHubunganDarurat == 'Saudara') ? 'selected' : '' ?>>Saudara</option>
											<option value="Teman" <?= ($anggota->StatusHubunganDarurat == 'Teman') ? 'selected' : '' ?>>Teman</option>
											<option value="Lainnya" <?= ($anggota->StatusHubunganDarurat == 'Lainnya') ? 'selected' : '' ?>>Lainnya</option>
										</select>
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
