<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php $this->load->view('backend/dashboard'); ?>

<div class="content-wrapper">
	<div class="page-header">
		<div class="row">
			<div class="col">
				<h3 class="page-title"><?= isset($dosen) ? 'Edit' : 'Tambah'; ?> Dosen</h3>
				<ul class="breadcrumb">
					<li class="breadcrumb-item"><a href="<?=admin_url();?>">Dashboard</a></li>
					<li class="breadcrumb-item"><a href="<?=admin_url('ruangkelas');?>">Ruang Kelas</a></li>
					<li class="breadcrumb-item"><a href="<?=admin_url('ruangkelas/dosen');?>">Dosen</a></li>
					<li class="breadcrumb-item active"><?= isset($dosen) ? 'Edit' : 'Tambah'; ?> Dosen</li>
				</ul>
			</div>
		</div>
	</div>

	<div class="row">
		<div class="col-lg-8">
			<div class="card">
				<div class="card-header">
					<h5 class="card-title mb-0"><i class="cificon licon-edit"></i> Form Dosen</h5>
				</div>
				<div class="card-body">
					<form action="" method="POST">
						<?= form_hidden($this->CI->security->get_csrf_token_name(), $this->CI->security->get_csrf_hash()); ?>
						
						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Kode Dosen <span class="text-danger">*</span></label>
							<div class="col-sm-9">
								<input type="text" name="kode_dosen" class="form-control" value="<?= isset($dosen) ? $dosen['kode_dosen'] : set_value('kode_dosen'); ?>" placeholder="Contoh: DSN001" required>
								<?= form_error('kode_dosen', '<small class="text-danger">', '</small>'); ?>
							</div>
						</div>

						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Nama Dosen <span class="text-danger">*</span></label>
							<div class="col-sm-9">
								<input type="text" name="nama_dosen" class="form-control" value="<?= isset($dosen) ? $dosen['nama_dosen'] : set_value('nama_dosen'); ?>" placeholder="Nama lengkap dosen" required>
								<?= form_error('nama_dosen', '<small class="text-danger">', '</small>'); ?>
							</div>
						</div>

						<div class="form-group row">
							<label class="col-sm-3 col-form-label">NIP</label>
							<div class="col-sm-9">
								<input type="text" name="nip" class="form-control" value="<?= isset($dosen) ? $dosen['nip'] : set_value('nip'); ?>" placeholder="Nomor Induk Pegawai">
							</div>
						</div>

						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Mata Kuliah <span class="text-danger">*</span></label>
							<div class="col-sm-9">
								<input type="text" name="mata_kuliah" class="form-control" value="<?= isset($dosen) ? $dosen['mata_kuliah'] : set_value('mata_kuliah'); ?>" placeholder="Contoh: Ilmu Politik" required>
								<?= form_error('mata_kuliah', '<small class="text-danger">', '</small>'); ?>
								<small class="text-muted">Mata kuliah yang diampu oleh dosen ini</small>
							</div>
						</div>

						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Fakultas</label>
							<div class="col-sm-9">
								<input type="text" name="fakultas" class="form-control" value="<?= isset($dosen) ? $dosen['fakultas'] : set_value('fakultas'); ?>" placeholder="Contoh: Fisipol">
								<small class="text-muted">Fakultas tempat dosen mengajar</small>
							</div>
						</div>

						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Email</label>
							<div class="col-sm-9">
								<input type="email" name="email" class="form-control" value="<?= isset($dosen) ? $dosen['email'] : set_value('email'); ?>" placeholder="email@ugm.ac.id">
							</div>
						</div>

						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Telepon</label>
							<div class="col-sm-9">
								<input type="text" name="telepon" class="form-control" value="<?= isset($dosen) ? $dosen['telepon'] : set_value('telepon'); ?>" placeholder="08xxxxxxxxxx">
							</div>
						</div>

						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Status <span class="text-danger">*</span></label>
							<div class="col-sm-9">
								<select name="status" class="form-control" required>
									<option value="aktif" <?= (isset($dosen) && $dosen['status'] == 'aktif') || set_value('status') == 'aktif' ? 'selected' : ''; ?>>Aktif</option>
									<option value="tidak_aktif" <?= (isset($dosen) && $dosen['status'] == 'tidak_aktif') || set_value('status') == 'tidak_aktif' ? 'selected' : ''; ?>>Tidak Aktif</option>
								</select>
							</div>
						</div>

						<div class="form-group row">
							<div class="col-sm-9 offset-sm-3">
								<button type="submit" class="btn btn-primary">
									<i class="cificon licon-save"></i> Simpan
								</button>
								<a href="<?=admin_url('ruangkelas/dosen');?>" class="btn btn-secondary">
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
					<p><strong>Kode Dosen:</strong><br>
					Kode unik untuk identifikasi dosen. Contoh: DSN001, DSN002</p>
					
					<p><strong>Mata Kuliah:</strong><br>
					Dosen akan otomatis terhubung dengan mata kuliah ini saat membuat jadwal</p>
					
					<p><strong>Status:</strong><br>
					- <span class="badge badge-success">Aktif</span>: Dosen aktif mengajar<br>
					- <span class="badge badge-secondary">Tidak Aktif</span>: Dosen tidak aktif</p>
				</div>
			</div>
		</div>
	</div>
</div>
