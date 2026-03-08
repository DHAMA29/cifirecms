<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php $this->load->view('backend/dashboard'); ?>

<div class="content-wrapper">
	<div class="page-header">
		<div class="row">
			<div class="col">
				<h3 class="page-title"><?= isset($jadwal) ? 'Edit' : 'Tambah'; ?> Jadwal</h3>
				<ul class="breadcrumb">
					<li class="breadcrumb-item"><a href="<?=admin_url();?>">Dashboard</a></li>
					<li class="breadcrumb-item"><a href="<?=admin_url('ruangkelas');?>">Ruang Kelas</a></li>
					<li class="breadcrumb-item"><a href="<?=admin_url('ruangkelas/jadwal');?>">Jadwal</a></li>
					<li class="breadcrumb-item active"><?= isset($jadwal) ? 'Edit' : 'Tambah'; ?> Jadwal</li>
				</ul>
			</div>
		</div>
	</div>

	<div class="row">
		<div class="col-lg-8">
			<div class="card">
				<div class="card-header">
					<h5 class="card-title mb-0"><i class="cificon licon-edit"></i> Form Jadwal Kelas</h5>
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
										<option value="<?= $ruang['id']; ?>" <?= (isset($jadwal) && $jadwal['id_ruang'] == $ruang['id']) ? 'selected' : ''; ?>>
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
												<?= (isset($jadwal) && $jadwal['id_dosen'] == $dosen['id']) ? 'selected' : ''; ?>>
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
									   value="<?= isset($jadwal) ? $jadwal['mata_kuliah'] : ''; ?>" 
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
										<option value="<?= $h; ?>" <?= (isset($jadwal) && $jadwal['hari'] == $h) ? 'selected' : ''; ?>><?= $h; ?></option>
									<?php endforeach; ?>
								</select>
								<?= form_error('hari', '<small class="text-danger">', '</small>'); ?>
							</div>
						</div>

						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Jam Mulai <span class="text-danger">*</span></label>
							<div class="col-sm-9">
								<input type="time" name="jam_mulai" class="form-control" 
									   value="<?= isset($jadwal) ? date('H:i', strtotime($jadwal['jam_mulai'])) : set_value('jam_mulai'); ?>" 
									   required>
								<?= form_error('jam_mulai', '<small class="text-danger">', '</small>'); ?>
							</div>
						</div>

						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Jam Selesai <span class="text-danger">*</span></label>
							<div class="col-sm-9">
								<input type="time" name="jam_selesai" class="form-control" 
									   value="<?= isset($jadwal) ? date('H:i', strtotime($jadwal['jam_selesai'])) : set_value('jam_selesai'); ?>" 
									   required>
								<?= form_error('jam_selesai', '<small class="text-danger">', '</small>'); ?>
							</div>
						</div>

						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Tanggal Spesifik</label>
							<div class="col-sm-9">
								<input type="date" name="tanggal" class="form-control" 
									   value="<?= isset($jadwal) ? $jadwal['tanggal'] : set_value('tanggal'); ?>">
								<small class="text-muted">Opsional: Untuk kelas dengan jadwal tanggal tertentu</small>
							</div>
						</div>

						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Semester</label>
							<div class="col-sm-9">
								<input type="text" name="semester" class="form-control" 
									   value="<?= isset($jadwal) ? $jadwal['semester'] : set_value('semester'); ?>" 
									   placeholder="Contoh: Ganjil 2024/2025">
								<small class="text-muted">Opsional: Semester aktif</small>
							</div>
						</div>

						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Status <span class="text-danger">*</span></label>
							<div class="col-sm-9">
								<select name="status" class="form-control" required>
									<option value="aktif" <?= (isset($jadwal) && $jadwal['status'] == 'aktif') || set_value('status') == 'aktif' ? 'selected' : ''; ?>>Aktif</option>
									<option value="selesai" <?= (isset($jadwal) && $jadwal['status'] == 'selesai') ? 'selected' : ''; ?>>Selesai</option>
									<option value="dibatalkan" <?= (isset($jadwal) && $jadwal['status'] == 'dibatalkan') ? 'selected' : ''; ?>>Dibatalkan</option>
								</select>
							</div>
						</div>

						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Keterangan</label>
							<div class="col-sm-9">
								<textarea name="keterangan" class="form-control" rows="3" placeholder="Keterangan tambahan"><?= isset($jadwal) ? $jadwal['keterangan'] : set_value('keterangan'); ?></textarea>
							</div>
						</div>

						<div class="form-group row">
							<div class="col-sm-9 offset-sm-3">
								<button type="submit" class="btn btn-primary">
									<i class="cificon licon-save"></i> Simpan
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
	$('.select2').select2();
	
	// Auto fill mata kuliah when dosen selected
	$('#id_dosen').on('change', function() {
		var selectedOption = $(this).find('option:selected');
		var mapel = selectedOption.data('mapel');
		$('#mata_kuliah_display').val(mapel);
	});
	
	// Trigger on page load if editing
	<?php if (isset($jadwal)): ?>
		$('#id_dosen').trigger('change');
	<?php endif; ?>
});
</script>
