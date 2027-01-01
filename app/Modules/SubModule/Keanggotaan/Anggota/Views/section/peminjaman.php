<table style="width: 100%;" id="tbl_peminjaman" class="table table-hover table-striped table-bordered">
	<thead>
		<tr>
			<th class="text-center" style="width:30px;">
				No.
			</th>
			<th style="width:70px;">No. Barcode</th>
			<th style="width:45%;">Judul</th>
			<th style="width:15%;">Penerbitan</th>
			<th style="width:90px;">Tanggal Peminjaman</th>
			<th style="width:90px;">Jatuh Tempo</th>
			<th style="width:80px;">Status</th>
		</tr>
	</thead>
	<tbody>
		<?php $no = 1; ?>
		<?php foreach (get_peminjaman($anggota->ID) as $row) : ?>
			<?php $status = isset($row->LoanStatus) && $row->LoanStatus === 'Return' ? '<span class="badge badge-success">Dikembalikan</span>' : '<span class="badge badge-warning">Dipinjam</span>'; ?>
			<tr>
				<td class="text-center">
					<?= $no++; ?>
				</td>
				<td>
					<?= _spec($row->barcode_no); ?><br>
				</td>
				<td><?= _spec($row->title); ?></td>
				<td><?= _spec($row->publisher); ?></td>
				<td><?= _spec(date('d-m-Y', strtotime($row->LoanDate))); ?></td>
				<td><?= _spec(date('d-m-Y', strtotime($row->DueDate))); ?></td>
				<td class="text-center"><?= $status; ?></td>
			</tr>
		<?php endforeach; ?>
	</tbody>
</table>