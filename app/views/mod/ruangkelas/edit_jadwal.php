<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="content-wrapper">
	<div class="page-header">
		<div class="row">
			<div class="col">
				<h3 class="page-title">Edit Jadwal</h3>
				<ul class="breadcrumb">
					<li class="breadcrumb-item"><a href="<?=admin_url();?>">Dashboard</a></li>
					<li class="breadcrumb-item"><a href="<?=admin_url('ruangkelas');?>">Ruang Kelas</a></li>
					<li class="breadcrumb-item"><a href="<?=admin_url('ruangkelas/jadwal');?>">Jadwal</a></li>
					<li class="breadcrumb-item active">Edit Jadwal</li>
				</ul>
			</div>
		</div>
	</div>

	<div class="row">
		<div class="col-lg-8">
			<?= $this->cifire_alert->show(); ?>
			
			<div class="card">
				<div class="card-header">
					<h5 class="card-title mb-0"><i class="cificon licon-edit"></i> Form Edit Jadwal</h5>
				</div>
				<div class="card-body">
					<form action="" method="POST" id="formJadwal">
						<?= form_hidden($this->CI->security->get_csrf_token_name(), $this->CI->security->get_csrf_hash()); ?>
						
						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Ruang Kelas <span class="text-danger">*</span></label>
							<div class="col-sm-9">
								<select name="id_ruang" class="form-control select2" required>
									<option value="">-- Pilih Ruang --</option>
									<?php foreach ($list_ruang as $ruang): ?>
										<option value="<?= $ruang['id']; ?>" <?= ($jadwal['id_ruang'] == $ruang['id']) ? 'selected' : ''; ?>>
											<?= $ruang['kode_ruang']; ?> - <?= $ruang['nama_ruang']; ?> (Gedung <?= $ruang['gedung']; ?>)
										</option>
									<?php endforeach; ?>
								</select>
								<?= form_error('id_ruang', '<small class="text-danger">', '</small>'); ?>
							</div>
						</div>

						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Dosen <span class="text-danger">*</span></label>
							<div class="col-sm-9">
								<select name="id_dosen" id="id_dosen" class="form-control select2" required>
									<option value="">-- Pilih Dosen --</option>
									<?php foreach ($list_dosen as $dosen): ?>
										<option value="<?= $dosen['id']; ?>" 
												data-mapel="<?= $dosen['mata_kuliah']; ?>"
												<?= ($jadwal['id_dosen'] == $dosen['id']) ? 'selected' : ''; ?>>
											<?= $dosen['nama_dosen']; ?> - <?= $dosen['mata_kuliah']; ?>
										</option>
									<?php endforeach; ?>
								</select>
								<?= form_error('id_dosen', '<small class="text-danger">', '</small>'); ?>
								<small class="text-muted">Mata kuliah akan otomatis terisi berdasarkan dosen</small>
							</div>
						</div>

						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Mata Kuliah</label>
							<div class="col-sm-9">
								<input type="text" id="mata_kuliah_display" class="form-control" readonly 
									   value="<?= $jadwal['mata_kuliah']; ?>" 
									   placeholder="Pilih dosen terlebih dahulu">
							</div>
						</div>

						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Hari <span class="text-danger">*</span></label>
							<div class="col-sm-9">
								<select name="hari" class="form-control" required>
									<option value="">-- Pilih Hari --</option>
									<?php 
									$hari_list = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
									foreach ($hari_list as $h): ?>
										<option value="<?= $h; ?>" <?= ($jadwal['hari'] == $h) ? 'selected' : ''; ?>><?= $h; ?></option>
									<?php endforeach; ?>
								</select>
								<?= form_error('hari', '<small class="text-danger">', '</small>'); ?>
							</div>
						</div>

						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Jam Mulai <span class="text-danger">*</span></label>
							<div class="col-sm-9">
								<input type="time" name="jam_mulai" class="form-control" 
									   value="<?= substr($jadwal['jam_mulai'], 0, 5); ?>" required>
							<small class="form-text text-muted">Format 24 jam (WIB). Contoh: 09:20 untuk jam 9 pagi, 13:30 untuk jam 1 siang</small>
							<label class="col-sm-3 col-form-label">Jam Selesai <span class="text-danger">*</span></label>
							<div class="col-sm-9">
								<input type="time" name="jam_selesai" class="form-control" 
									   value="<?= substr($jadwal['jam_selesai'], 0, 5); ?>" required>
							<small class="form-text text-muted">Format 24 jam (WIB). Contoh: 12:00 untuk jam 12 siang, 16:30 untuk jam 4 sore</small>
							<label class="col-sm-3 col-form-label">Tanggal Spesifik</label>
							<div class="col-sm-9">
								<input type="date" name="tanggal" class="form-control" 
									   value="<?= $jadwal['tanggal']; ?>">
								<small class="text-muted">Opsional: Untuk kelas dengan jadwal tanggal tertentu</small>
							</div>
						</div>

						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Semester</label>
							<div class="col-sm-9">
								<input type="text" name="semester" class="form-control" 
									   value="<?= $jadwal['semester']; ?>" 
									   placeholder="Contoh: Ganjil 2024/2025">
								<small class="text-muted">Opsional: Semester aktif</small>
							</div>
						</div>

						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Status <span class="text-danger">*</span></label>
							<div class="col-sm-9">
								<select name="status" class="form-control" required>
									<option value="aktif" <?= ($jadwal['status'] == 'aktif') ? 'selected' : ''; ?>>Aktif</option>
									<option value="selesai" <?= ($jadwal['status'] == 'selesai') ? 'selected' : ''; ?>>Selesai</option>
									<option value="dibatalkan" <?= ($jadwal['status'] == 'dibatalkan') ? 'selected' : ''; ?>>Dibatalkan</option>
								</select>
							</div>
						</div>

						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Keterangan</label>
							<div class="col-sm-9">
								<textarea name="keterangan" class="form-control" rows="3" placeholder="Keterangan tambahan"><?= $jadwal['keterangan']; ?></textarea>
							</div>
						</div>

						<div class="form-group row">
							<div class="col-sm-9 offset-sm-3">
								<button type="submit" class="btn btn-primary">
									<i class="cificon licon-save"></i> Update
								</button>
								<a href="<?=admin_url('ruangkelas/jadwal');?>" class="btn btn-secondary">
									<i class="cificon licon-x"></i> Batal
								</a>
							</div>
						</div>
					</form>
				</div>
			</div>
		</div>

		<div class="col-lg-4">
			<div class="card">
				<div class="card-header">
					<h5 class="card-title mb-0"><i class="cificon licon-info"></i> Informasi</h5>
				</div>
				<div class="card-body">
					<p><strong>Mata Kuliah Otomatis:</strong><br>
					Saat memilih dosen, mata kuliah akan otomatis terisi sesuai dengan yang diampu dosen tersebut.</p>
					
					<p><strong>Validasi Bentrok:</strong><br>
					System akan otomatis mengecek apakah ada jadwal yang bentrok di ruang dan waktu yang sama.</p>
					
					<p><strong>Status:</strong><br>
					- <span class="badge badge-success">Aktif</span>: Jadwal sedang berjalan<br>
					- <span class="badge badge-info">Selesai</span>: Jadwal telah selesai<br>
					- <span class="badge badge-secondary">Dibatalkan</span>: Jadwal dibatalkan</p>
				</div>
			</div>
		</div>
	</div>
</div>

<script>
$(document).ready(function() {
	// Initialize Select2
	$('.select2').select2({
		theme: 'bootstrap',
		width: '100%'
	});
	
	// Auto-fill mata kuliah when dosen selected
	$('#id_dosen').on('change', function() {
		var selectedOption = $(this).find('option:selected');
		var mataKuliah = selectedOption.data('mapel');
		$('#mata_kuliah_display').val(mataKuliah || '');
	});
	
	// Trigger on page load to fill mata kuliah
	$('#id_dosen').trigger('change');

// Cek ketersediaan ruangan dan dosen saat hari/jam berubah
function cekKetersediaan() {
	var hari = $('select[name="hari"]').val();
	var jamMulai = $('input[name="jam_mulai"]').val();
	var jamSelesai = $('input[name="jam_selesai"]').val();
	var idJadwal = <?= $jadwal['id']; ?>; // ID jadwal yang sedang diedit
	
	if (!hari || !jamMulai || !jamSelesai) {
		// Reset all options to enabled
		$('#id_ruang option').prop('disabled', false).css('color', '');
		$('#id_dosen option').prop('disabled', false).css('color', '');
		$('#id_ruang, #id_dosen').trigger('change.select2');
		return;
	}
	
	$.ajax({
		url: '<?= admin_url($mod.'/cek_ketersediaan'); ?>',
		type: 'POST',
		dataType: 'json',
		data: {
			hari: hari,
			jam_mulai: jamMulai,
			jam_selesai: jamSelesai,
			id_jadwal: idJadwal
		},
		success: function(response) {
			if (response.status === 'success') {
				// Reset all options first
				$('#id_ruang option').prop('disabled', false).css('color', '');
				$('#id_dosen option').prop('disabled', false).css('color', '');
				
				// Disable ruangan yang bentrok
				if (response.ruangan_bentrok && response.ruangan_bentrok.length > 0) {
					response.ruangan_bentrok.forEach(function(idRuang) {
						$('#id_ruang option[value="'+idRuang+'"]')
							.prop('disabled', true)
							.css('color', '#999')
							.text(function() {
								var text = $(this).text();
								if (text.indexOf('(Sedang dipakai)') === -1) {
									return text + ' (Sedang dipakai)';
								}
								return text;
							});
					});
				}
				
				// Disable dosen yang bentrok
				if (response.dosen_bentrok && response.dosen_bentrok.length > 0) {
					response.dosen_bentrok.forEach(function(idDosen) {
						$('#id_dosen option[value="'+idDosen+'"]')
							.prop('disabled', true)
							.css('color', '#999')
							.text(function() {
								var text = $(this).text();
								if (text.indexOf('(Sedang mengajar)') === -1) {
									return text + ' (Sedang mengajar)';
								}
								return text;
							});
					});
				}
				
				// Refresh Select2
				$('#id_ruang, #id_dosen').trigger('change.select2');
			}
		}
	});
}

// Trigger cek saat field berubah
$('select[name="hari"], input[name="jam_mulai"], input[name="jam_selesai"]').on('change', function() {
	cekKetersediaan();
});

// Cek saat pertama load (untuk validasi data existing)
cekKetersediaan();
