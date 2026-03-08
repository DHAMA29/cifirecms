<?php defined('BASEPATH') OR exit('No direct script access allowed');?>
<div class="page-inner">
	<!-- Sistem Jadwal Kelas Section -->
	<div class="card card-body mb-4 mt-4">
		<div class="d-flex align-items-center mb-3">
			<span class="tx-color-04"><i data-feather="calendar" class="wd-40 ht-40"></i></span>
			<div class="mg-l-15">
				<h5 class="mg-b-5 text-uppercase tx-bold">Sistem Jadwal Kelas</h5>
				<p class="tx-color-03 mg-b-0 tx-13">Statistik dan manajemen ruang kelas</p>
			</div>
		</div>
		<div class="row">
			<div class="col-sm-6 col-md-3 mb-3">
				<div class="card bg-gradient-primary tx-white">
					<div class="card-body">
						<a href="<?=admin_url('ruangkelas');?>" class="d-flex align-items-center tx-white">
							<div class="wd-50 ht-50 d-flex align-items-center justify-content-center rounded-circle" style="background: rgba(255,255,255,0.2);">
								<i data-feather="home" class="wd-25 ht-25"></i>
							</div>
							<div class="mg-l-15">
								<h6 class="tx-uppercase tx-11 tx-spacing-1 tx-semibold mg-b-5">Total Ruang</h6>
								<h3 class="tx-24 tx-bold mg-b-0"><?= isset($stats_ruang) ? $stats_ruang : 0 ?></h3>
							</div>
						</a>
					</div>
				</div>
			</div>
			<div class="col-sm-6 col-md-3 mb-3">
				<div class="card bg-gradient-success tx-white">
					<div class="card-body">
						<a href="<?=admin_url('ruangkelas/dosen');?>" class="d-flex align-items-center tx-white">
							<div class="wd-50 ht-50 d-flex align-items-center justify-content-center rounded-circle" style="background: rgba(255,255,255,0.2);">
								<i data-feather="user" class="wd-25 ht-25"></i>
							</div>
							<div class="mg-l-15">
								<h6 class="tx-uppercase tx-11 tx-spacing-1 tx-semibold mg-b-5">Total Dosen</h6>
								<h3 class="tx-24 tx-bold mg-b-0"><?= isset($stats_dosen) ? $stats_dosen : 0 ?></h3>
							</div>
						</a>
					</div>
				</div>
			</div>
			<div class="col-sm-6 col-md-3 mb-3">
				<div class="card bg-gradient-info tx-white">
					<div class="card-body">
						<a href="<?=admin_url('ruangkelas/jadwal');?>" class="d-flex align-items-center tx-white">
							<div class="wd-50 ht-50 d-flex align-items-center justify-content-center rounded-circle" style="background: rgba(255,255,255,0.2);">
								<i data-feather="clock" class="wd-25 ht-25"></i>
							</div>
							<div class="mg-l-15">
								<h6 class="tx-uppercase tx-11 tx-spacing-1 tx-semibold mg-b-5">Total Jadwal</h6>
								<h3 class="tx-24 tx-bold mg-b-0"><?= isset($stats_jadwal) ? $stats_jadwal : 0 ?></h3>
							</div>
						</a>
					</div>
				</div>
			</div>
			<div class="col-sm-6 col-md-3 mb-3">
				<div class="card bg-gradient-warning tx-white">
					<div class="card-body">
						<a href="<?=admin_url('ruangkelas');?>" class="d-flex align-items-center tx-white">
							<div class="wd-50 ht-50 d-flex align-items-center justify-content-center rounded-circle" style="background: rgba(255,255,255,0.2);">
								<i data-feather="check-circle" class="wd-25 ht-25"></i>
							</div>
							<div class="mg-l-15">
								<h6 class="tx-uppercase tx-11 tx-spacing-1 tx-semibold mg-b-5">Ruang Aktif</h6>
								<h3 class="tx-24 tx-bold mg-b-0"><?= isset($stats_ruang_aktif) ? $stats_ruang_aktif : 0 ?></h3>
							</div>
						</a>
					</div>
				</div>
			</div>
		</div>
	</div>
	
	<!-- Jadwal Hari Ini -->
	<div class="card mb-4">
		<div class="card-header d-flex align-items-center justify-content-between">
			<h6 class="mg-b-0 text-uppercase tx-bold">
				<i data-feather="calendar" class="wd-18 ht-18 mg-r-5"></i>
				Jadwal Kelas Hari Ini - <?php 
					$days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
					echo $days[date('w')] . ', ' . date('d F Y');
				?>
			</h6>
			<a href="<?=admin_url('ruangkelas/jadwal');?>" class="btn btn-sm btn-primary">
				<i data-feather="eye" class="wd-14 ht-14"></i> Lihat Semua
			</a>
		</div>
		<div class="card-body pd-0">
			<?php if (!empty($jadwal_hari_ini)): ?>
			<div class="table-responsive">
				<table class="table table-hover mg-b-0">
					<thead class="thead-light">
						<tr>
							<th width="80">Waktu</th>
							<th width="120">Ruang</th>
							<th>Mata Kuliah</th>
							<th width="180">Dosen</th>
							<th width="80" class="text-center">Status</th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ($jadwal_hari_ini as $jadwal): ?>
						<tr class="<?= $jadwal['is_now'] ? 'table-warning' : '' ?>">
							<td class="tx-13 tx-medium">
								<div><?= substr($jadwal['jam_mulai'], 0, 5) ?></div>
								<div class="tx-color-03"><?= substr($jadwal['jam_selesai'], 0, 5) ?></div>
							</td>
							<td>
								<div class="tx-medium tx-14"><?= $jadwal['nama_ruang'] ?></div>
								<div class="tx-color-03 tx-12">
									<i data-feather="map-pin" class="wd-12 ht-12"></i>
									Gd. <?= $jadwal['gedung'] ?> Lt.<?= $jadwal['lantai'] ?>
								</div>
							</td>
							<td>
							<div class="tx-14 tx-semibold tx-color-01"><?= $jadwal['mata_kuliah'] ?></div>
								<?php if (!empty($jadwal['kode_mk'])): ?>
								<div class="tx-color-03 tx-12"><?= $jadwal['kode_mk'] ?></div>
								<?php endif; ?>
							</td>
							<td>
								<div class="d-flex align-items-center">
									<div class="avatar avatar-sm">
										<span class="avatar-initial rounded-circle bg-primary">
											<?= strtoupper(substr($jadwal['nama_dosen'], 0, 1)) ?>
										</span>
									</div>
									<div class="mg-l-10">
										<div class="tx-13 tx-medium"><?= $jadwal['nama_dosen'] ?></div>
									</div>
								</div>
							</td>
							<td class="text-center">
								<?php if ($jadwal['is_now']): ?>
									<span class="badge badge-danger">
										<i data-feather="radio" class="wd-12 ht-12"></i> Berlangsung
									</span>
								<?php elseif ($jadwal['is_next']): ?>
									<span class="badge badge-info">Belum Mulai</span>
								<?php else: ?>
									<span class="badge badge-success">Selesai</span>
								<?php endif; ?>
							</td>
						</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
			<?php else: ?>
			<div class="d-flex flex-column align-items-center justify-content-center pd-40">
				<i data-feather="calendar-x" class="wd-60 ht-60 tx-color-03 mg-b-10"></i>
				<h6 class="tx-color-03 mg-b-5">Tidak Ada Jadwal</h6>
				<p class="tx-color-03 tx-13 mg-b-0">Tidak ada jadwal kelas untuk hari ini</p>
			</div>
			<?php endif; ?>
		</div>
	</div>
	
</div> 
<!-- page-inner -->
<p>&nbsp;</p>

<style>
.avatar-sm {
	width: 36px;
	height: 36px;
	font-size: 16px;
}
.avatar-initial {
	display: flex;
	align-items: center;
	justify-content-center;
	width: 100%;
	height: 100%;
	color: #fff;
	font-weight: 600;
}
.table-hover tbody tr.table-warning:hover {
	background-color: #fff3cd;
}
</style>
