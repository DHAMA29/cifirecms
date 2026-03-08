<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php $this->load->view('backend/dashboard'); ?>

<div class="content-wrapper">
	<div class="page-header">
		<div class="row">
			<div class="col">
				<h3 class="page-title"><?= isset($ruang) ? 'Edit' : 'Tambah'; ?> Ruang Kelas</h3>
				<ul class="breadcrumb">
					<li class="breadcrumb-item"><a href="<?=admin_url();?>">Dashboard</a></li>
					<li class="breadcrumb-item"><a href="<?=admin_url('ruangkelas');?>">Ruang Kelas</a></li>
					<li class="breadcrumb-item active"><?= isset($ruang) ? 'Edit' : 'Tambah'; ?> Ruang</li>
				</ul>
			</div>
		</div>
	</div>

	<div class="row">
		<div class="col-lg-8">
			<div class="card">
				<div class="card-header">
					<h5 class="card-title mb-0"><i class="cificon licon-edit"></i> Form Ruang Kelas</h5>
				</div>
				<div class="card-body">
					<form action="" method="POST">
						<?= form_hidden($this->CI->security->get_csrf_token_name(), $this->CI->security->get_csrf_hash()); ?>
						
						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Kode Ruang <span class="text-danger">*</span></label>
							<div class="col-sm-9">
								<input type="text" name="kode_ruang" class="form-control" value="<?= isset($ruang) ? $ruang['kode_ruang'] : set_value('kode_ruang'); ?>" placeholder="Contoh: UGM-101" required>
								<?= form_error('kode_ruang', '<small class="text-danger">', '</small>'); ?>
							</div>
						</div>

						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Nama Ruang <span class="text-danger">*</span></label>
							<div class="col-sm-9">
								<input type="text" name="nama_ruang" class="form-control" value="<?= isset($ruang) ? $ruang['nama_ruang'] : set_value('nama_ruang'); ?>" placeholder="Contoh: Ruang Kuliah 101" required>
								<?= form_error('nama_ruang', '<small class="text-danger">', '</small>'); ?>
							</div>
						</div>

						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Gedung <span class="text-danger">*</span></label>
							<div class="col-sm-9">
								<select name="gedung" class="form-control" required>
									<option value="">-- Pilih Gedung --</option>
									<option value="A" <?= (isset($ruang) && $ruang['gedung'] == 'A') || set_value('gedung') == 'A' ? 'selected' : ''; ?>>Gedung A</option>
									<option value="B" <?= (isset($ruang) && $ruang['gedung'] == 'B') || set_value('gedung') == 'B' ? 'selected' : ''; ?>>Gedung B</option>
									<option value="C" <?= (isset($ruang) && $ruang['gedung'] == 'C') || set_value('gedung') == 'C' ? 'selected' : ''; ?>>Gedung C</option>
								</select>
								<?= form_error('gedung', '<small class="text-danger">', '</small>'); ?>
							</div>
						</div>

						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Lantai</label>
							<div class="col-sm-9">
								<input type="text" name="lantai" class="form-control" value="<?= isset($ruang) ? $ruang['lantai'] : set_value('lantai'); ?>" placeholder="Contoh: 1, 2, 3">
							</div>
						</div>

						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Kapasitas <span class="text-danger">*</span></label>
							<div class="col-sm-9">
								<input type="number" name="kapasitas" class="form-control" value="<?= isset($ruang) ? $ruang['kapasitas'] : set_value('kapasitas'); ?>" placeholder="Jumlah mahasiswa" required>
								<?= form_error('kapasitas', '<small class="text-danger">', '</small>'); ?>
								<small class="text-muted">Jumlah kapasitas mahasiswa dalam ruangan</small>
							</div>
						</div>

						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Fasilitas</label>
							<div class="col-sm-9">
								<textarea name="fasilitas" class="form-control" rows="3" placeholder="Contoh: AC, Proyektor, Whiteboard"><?= isset($ruang) ? $ruang['fasilitas'] : set_value('fasilitas'); ?></textarea>
								<small class="text-muted">Daftar fasilitas yang tersedia di ruangan</small>
							</div>
						</div>

						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Status <span class="text-danger">*</span></label>
							<div class="col-sm-9">
								<select name="status" class="form-control" required>
									<option value="aktif" <?= (isset($ruang) && $ruang['status'] == 'aktif') || set_value('status') == 'aktif' ? 'selected' : ''; ?>>Aktif</option>
									<option value="tidak_aktif" <?= (isset($ruang) && $ruang['status'] == 'tidak_aktif') || set_value('status') == 'tidak_aktif' ? 'selected' : ''; ?>>Tidak Aktif</option>
								</select>
							</div>
						</div>

						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Keterangan</label>
							<div class="col-sm-9">
								<textarea name="keterangan" class="form-control" rows="3" placeholder="Keterangan tambahan"><?= isset($ruang) ? $ruang['keterangan'] : set_value('keterangan'); ?></textarea>
							</div>
						</div>

						<div class="form-group row">
							<div class="col-sm-9 offset-sm-3">
								<button type="submit" class="btn btn-primary">
									<i class="cificon licon-save"></i> Simpan
								</button>
								<a href="<?=admin_url('ruangkelas');?>" class="btn btn-secondary">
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
					<p><strong>Kode Ruang:</strong><br>
					Kode unik untuk identifikasi ruangan. Contoh: UGM-101, LAB-A12</p>
					
					<p><strong>Gedung:</strong><br>
					Pilih gedung tempat ruangan berada (A, B, atau C)</p>
					
					<p><strong>Kapasitas:</strong><br>
					Jumlah maksimal mahasiswa yang dapat menempati ruangan</p>
					
					<p><strong>Status:</strong><br>
					- <span class="badge badge-success">Aktif</span>: Ruangan dapat digunakan<br>
					- <span class="badge badge-secondary">Tidak Aktif</span>: Ruangan tidak dapat digunakan (sedang perbaikan, dll)</p>
				</div>
			</div>
		</div>
	</div>
</div>
