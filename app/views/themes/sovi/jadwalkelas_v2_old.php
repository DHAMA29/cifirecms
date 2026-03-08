<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<style>
/* Reset & Clean Layout */
body {
	background: #f8f9fa;
	font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
}

/* Container Override - Clean & Professional */
.container {
	max-width: 1200px;
	padding: 0 20px;
}

/* Hero Section - Clean & Subtle */
.jadwal-hero {
	background: #ffffff;
	border-bottom: 3px solid #667eea;
	padding: 40px 0;
	margin: 0;
	color: #1f2937;
}

.jadwal-hero h1 {
	font-size: 2rem;
	font-weight: 600;
	margin-bottom: 8px;
	letter-spacing: -0.5px;
	color: #1f2937;
}

.jadwal-hero p {
	font-size: 0.95rem;
	color: #6b7280;
	font-weight: 400;
}

/* Main Content - Clean Spacing */
.main-content {
	padding: 40px 0 60px;
}

/* Stats Cards - Minimalist */
.stats-grid {
	display: grid;
	grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
	gap: 20px;
	margin-bottom: 35px;
}

.stats-card {
	background: white;
	padding: 25px 20px;
	border-radius: 12px;
	text-align: center;
	border: 1px solid #e5e7eb;
	transition: all 0.3s ease;
}

.stats-card:hover {
	transform: translateY(-3px);
	box-shadow: 0 4px 12px rgba(0,0,0,0.08);
	border-color: #667eea;
}

.stats-card .icon {
	font-size: 2rem;
	margin-bottom: 12px;
}

.stats-card .number {
	font-size: 2.5rem;
	font-weight: 700;
	color: #1f2937;
	line-height: 1;
	margin-bottom: 8px;
}

.stats-card .label {
	color: #6b7280;
	font-size: 0.9rem;
	font-weight: 500;
}

/* Filter Section - Clean */
.filter-section {
	background: white;
	padding: 25px;
	border-radius: 12px;
	border: 1px solid #e5e7eb;
	margin-bottom: 35px;
}

.filter-section label {
	font-weight: 600;
	color: #374151;
	font-size: 0.9rem;
	margin-bottom: 8px;
}

.filter-section .form-control {
	border: 1px solid #d1d5db;
	border-radius: 8px;
	padding: 10px 14px;
	font-size: 0.95rem;
	transition: all 0.2s;
}

.filter-section .form-control:focus {
	border-color: #667eea;
	box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
	outline: none;
}

.filter-section .btn {
	background: #667eea;
	color: white;
	border: none;
	padding: 10px 24px;
	border-radius: 8px;
	font-weight: 600;
	font-size: 0.95rem;
	transition: all 0.2s;
}

.filter-section .btn:hover {
	background: #5568d3;
	transform: translateY(-1px);
	box-shadow: 0 2px 8px rgba(102, 126, 234, 0.3);
}

/* Room Grid - Clean Layout */
.room-grid {
	display: grid;
	grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
	gap: 25px;
}

/* Room Card - Professional & Clean */
.room-card {
	background: white;
	border-radius: 12px;
	overflow: hidden;
	border: 1px solid #e5e7eb;
	transition: all 0.3s ease;
	position: relative;
}

.room-card:hover {
	transform: translateY(-4px);
	box-shadow: 0 8px 20px rgba(0,0,0,0.1);
	border-color: #667eea;
}

.room-card.inactive {
	opacity: 0.6;
	background: #f9fafb;
}

.room-card.inactive:hover {
	transform: translateY(-2px);
}

.room-card.inactive .room-header {
	background: #9ca3af;
}

.room-header {
	background: #667eea;
	padding: 20px;
	color: white;
	position: relative;
}

.room-name {
	font-size: 1.3rem;
	font-weight: 700;
	margin: 0 0 6px;
	display: flex;
	justify-content: space-between;
	align-items: center;
}

.room-info {
	font-size: 0.85rem;
	opacity: 0.95;
	display: flex;
	align-items: center;
	gap: 6px;
}

.room-body {
	padding: 20px;
}

.room-status {
	display: inline-block;
	padding: 6px 14px;
	border-radius: 20px;
	font-size: 0.75rem;
	font-weight: 700;
	text-transform: uppercase;
	letter-spacing: 0.5px;
	margin-bottom: 15px;
}

.status-available {
	background: #d1fae5;
	color: #065f46;
}

.status-occupied {
	background: #fee2e2;
	color: #991b1b;
}

.status-upcoming {
	background: #fed7aa;
	color: #92400e;
}

.status-inactive {
	background: #f3f4f6;
	color: #6b7280;
}

/* Schedule Info - Clean */
.schedule-info {
	background: #f9fafb;
	padding: 16px;
	border-radius: 8px;
	border: 1px solid #e5e7eb;
}

.schedule-item {
	display: flex;
	align-items: center;
	gap: 10px;
	padding: 6px 0;
	color: #374151;
	font-size: 0.9rem;
}

.schedule-item i {
	color: #667eea;
	font-size: 1rem;
	min-width: 18px;
}

.schedule-item strong {
	color: #111827;
	font-weight: 600;
}

.schedule-time {
	color: #667eea;
	font-weight: 700;
}

/* Empty State */
.empty-state {
	text-align: center;
	padding: 60px 20px;
	background: white;
	border-radius: 12px;
	border: 2px dashed #d1d5db;
}

.empty-state i {
	font-size: 4rem;
	color: #d1d5db;
	margin-bottom: 20px;
}

.empty-state h3 {
	color: #6b7280;
	font-size: 1.2rem;
	font-weight: 600;
	margin-bottom: 8px;
}

.empty-state p {
	color: #9ca3af;
	font-size: 0.95rem;
}

/* Button - Clean */
.btn-detail {
	width: 100%;
	padding: 11px;
	background: #667eea;
	color: white;
	border: none;
	border-radius: 8px;
	font-weight: 600;
	font-size: 0.9rem;
	transition: all 0.2s;
	cursor: pointer;
	margin-top: 15px;
}

.btn-detail:hover {
	background: #5568d3;
	transform: translateY(-1px);
	box-shadow: 0 3px 10px rgba(102, 126, 234, 0.3);
	color: white;
}

/* Modal - Clean */
.modal-content {
	border-radius: 12px;
	border: none;
	box-shadow: 0 20px 60px rgba(0,0,0,0.3);
}

.modal-header {
	background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
	color: white;
	border-radius: 12px 12px 0 0;
	padding: 20px 24px;
	border-bottom: none;
}

.modal-title {
	font-weight: 600;
	font-size: 1.3rem;
}

.modal-header .close {
	color: white;
	opacity: 0.9;
	text-shadow: none;
}

.modal-body {
	padding: 24px;
}

.detail-item {
	padding: 12px 0;
	border-bottom: 1px solid #e5e7eb;
	display: flex;
	align-items: center;
	gap: 12px;
}

.detail-item:last-child {
	border-bottom: none;
}

.detail-item i {
	color: #667eea;
	font-size: 1.2rem;
	min-width: 24px;
}

.detail-label {
	font-weight: 600;
	color: #6b7280;
	min-width: 110px;
	font-size: 0.9rem;
}

.detail-value {
	color: #111827;
	flex: 1;
	font-size: 0.95rem;
}

/* Responsive */
@media (max-width: 768px) {
	.jadwal-hero h1 { font-size: 1.8rem; }
	.stats-grid { grid-template-columns: repeat(2, 1fr); gap: 15px; }
	.room-grid { grid-template-columns: 1fr; }
	.filter-section { padding: 20px; }
}

/* Smooth Animations */
@keyframes fadeIn {
	from { opacity: 0; transform: translateY(10px); }
	to { opacity: 1; transform: translateY(0); }
}

.room-card {
	animation: fadeIn 0.4s ease-out;
}
</style>

<!-- Hero Section -->
<div class="jadwal-hero">
	<div class="container text-center">
		<h1><i class="fa fa-calendar"></i> Jadwal Ruang Kelas</h1>
		<p>Sistem Informasi Jadwal dan Ketersediaan Ruang Kelas Real-Time</p>
	</div>
</div>

<div class="main-content">
	<div class="container">
		<!-- Statistics -->
		<div class="stats-grid">
			<div class="stats-card">
				<div class="icon"><i class="fa fa-building-o" style="color: #667eea;"></i></div>
				<div class="number"><?= isset($statistik['ruang_aktif']) ? $statistik['ruang_aktif'] : 0 ?></div>
				<div class="label">Ruang Aktif</div>
			</div>
			<div class="stats-card">
				<div class="icon"><i class="fa fa-calendar-check-o" style="color: #10b981;"></i></div>
				<div class="number"><?= isset($statistik['jadwal_aktif']) ? $statistik['jadwal_aktif'] : 0 ?></div>
				<div class="label">Jadwal Aktif</div>
			</div>
			<div class="stats-card">
				<div class="icon"><i class="fa fa-user" style="color: #f59e0b;"></i></div>
				<div class="number"><?= isset($statistik['dosen_aktif']) ? $statistik['dosen_aktif'] : 0 ?></div>
				<div class="label">Dosen Aktif</div>
			</div>
			<div class="stats-card">
				<div class="icon"><i class="fa fa-list" style="color: #8b5cf6;"></i></div>
				<div class="number"><?= isset($jadwal_ruang) ? count($jadwal_ruang) : 0 ?></div>
				<div class="label">Total Ruang</div>
			</div>
		</div>

		<!-- Filter Section -->
		<div class="filter-section">
			<form method="get" action="<?= site_url('jadwalkelas') ?>" class="row">
				<div class="col-md-4 mb-3">
					<label><i class="fa fa-map-marker"></i> Gedung</label>
					<select name="gedung" class="form-control">
						<option value="">Semua Gedung</option>
						<?php if (!empty($list_gedung)): foreach($list_gedung as $gedung): ?>
							<option value="<?= $gedung ?>" <?= (isset($filter_gedung) && $filter_gedung == $gedung ? 'selected' : '') ?>>
								Gedung <?= $gedung ?>
							</option>
						<?php endforeach; endif; ?>
					</select>
				</div>
				<div class="col-md-4 mb-3">
					<label><i class="fa fa-calendar"></i> Hari</label>
					<select name="hari" class="form-control">
						<option value="">Hari Ini (<?= date('l') ?>)</option>
						<?php 
						$hari_list = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
						$hari_indo = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
						foreach($hari_list as $idx => $hari): 
						?>
							<option value="<?= $hari ?>" <?= (isset($filter_hari) && $filter_hari == $hari ? 'selected' : '') ?>>
								<?= $hari_indo[$idx] ?>
							</option>
						<?php endforeach; ?>
					</select>
				</div>
				<div class="col-md-4 mb-3">
					<label>&nbsp;</label>
					<button type="submit" class="btn form-control">
						<i class="fa fa-search"></i> Filter
					</button>
				</div>
			</form>
		</div>

		<!-- Room Cards -->
		<?php if (!empty($jadwal_ruang)): ?>
			<div class="room-grid">
				<?php foreach($jadwal_ruang as $ruang): 
					// Tentukan status ruangan
					$jam_sekarang = date('H:i:s');
					$status_class = 'available';
					$status_text = 'Tersedia';
					$is_inactive = false;
					
					if (!empty($ruang['jadwal_sekarang'])) {
						$jadwal = $ruang['jadwal_sekarang'][0];
						if ($jam_sekarang >= $jadwal['jam_mulai'] && $jam_sekarang <= $jadwal['jam_selesai']) {
							$status_class = 'occupied';
							$status_text = 'Sedang Digunakan';
						} else if ($jam_sekarang < $jadwal['jam_mulai']) {
							$status_class = 'upcoming';
							$status_text = 'Akan Digunakan';
						}
					}
					
					// Check if room is inactive
					if (isset($ruang['status']) && $ruang['status'] == 'tidak aktif') {
						$is_inactive = true;
						$status_class = 'inactive';
						$status_text = 'Tidak Aktif';
					}
				?>
				<div class="room-card <?= $is_inactive ? 'inactive' : '' ?>">
					<div class="room-header">
						<div class="room-name">
							<span><i class="fa fa-home"></i> <?= $ruang['nama_ruang'] ?></span>
							<?php if ($is_inactive): ?>
								<i class="fa fa-ban"></i>
							<?php endif; ?>
						</div>
						<div class="room-info">
							<i class="fa fa-map-marker"></i> Gedung <?= $ruang['gedung'] ?> | 
							<i class="fa fa-users"></i> <?= $ruang['kapasitas'] ?> orang
						</div>
					</div>
					<div class="room-body">
						<span class="room-status status-<?= $status_class ?>">
							<?= $status_text ?>
						</span>
						
						<?php if (!empty($ruang['jadwal_sekarang']) && !$is_inactive): ?>
							<div class="schedule-info">
								<?php $jadwal = $ruang['jadwal_sekarang'][0]; ?>
								<div class="schedule-item">
									<i class="fa fa-book"></i>
									<span><?= $jadwal['mata_kuliah'] ?></span>
								</div>
								<div class="schedule-item">
									<i class="fa fa-user"></i>
									<span><?= $jadwal['nama_dosen'] ?></span>
								</div>
								<div class="schedule-item schedule-time">
									<i class="fa fa-clock-o"></i>
									<strong><?= date('H:i', strtotime($jadwal['jam_mulai'])) ?> - <?= date('H:i', strtotime($jadwal['jam_selesai'])) ?></strong>
								</div>
							</div>
						<?php else: ?>
							<div class="schedule-info text-center" style="padding: 30px 16px;">
								<i class="fa fa-<?= $is_inactive ? 'ban' : 'check-circle' ?>" style="font-size: 2.5rem; color: <?= $is_inactive ? '#9ca3af' : '#10b981' ?>; margin-bottom: 10px;"></i>
								<p style="margin: 0; color: #6b7280; font-size: 0.9rem;">
									<?= $is_inactive ? 'Ruang tidak aktif' : 'Tidak ada jadwal saat ini' ?>
								</p>
							</div>
						<?php endif; ?>
						
						<button class="btn-detail" onclick="showDetail(<?= $ruang['id'] ?>)">
							<i class="fa fa-eye"></i> Lihat Detail Jadwal
						</button>
					</div>
				</div>
				<?php endforeach; ?>
			</div>
		<?php else: ?>
			<div class="empty-state">
				<i class="fa fa-calendar-times-o"></i>
				<h3>Tidak Ada Data</h3>
				<p>Tidak ada jadwal yang tersedia dengan filter yang dipilih.</p>
			</div>
		<?php endif; ?>
	</div>
</div>

<!-- Modal Detail -->
<div class="modal fade" id="modalDetail" tabindex="-1">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title"><i class="fa fa-info-circle"></i> Detail Jadwal Ruang Kelas</h5>
				<button type="button" class="close" data-dismiss="modal">
					<span>&times;</span>
				</button>
			</div>
			<div class="modal-body" id="modalDetailContent">
				<div class="text-center py-5">
					<i class="fa fa-spinner fa-spin fa-3x" style="color: #667eea;"></i>
				</div>
			</div>
		</div>
	</div>
</div>

<script>
function showDetail(id_ruang) {
	$('#modalDetail').modal('show');
	$('#modalDetailContent').html('<div class="text-center py-5"><i class="fa fa-spinner fa-spin fa-3x" style="color: #667eea;"></i></div>');
	
	$.ajax({
		url: '<?= site_url('jadwalkelas/detail') ?>',
		type: 'POST',
		data: { id: id_ruang },
		dataType: 'json',
		success: function(response) {
			if (response.status == 'success') {
				let html = '';
				html += '<div class="detail-item"><i class="fa fa-home"></i><span class="detail-label">Nama Ruang</span><span class="detail-value"><strong>' + response.data.nama_ruang + '</strong></span></div>';
				html += '<div class="detail-item"><i class="fa fa-map-marker"></i><span class="detail-label">Gedung</span><span class="detail-value">Gedung ' + response.data.gedung + ', Lantai ' + response.data.lantai + '</span></div>';
				html += '<div class="detail-item"><i class="fa fa-users"></i><span class="detail-label">Kapasitas</span><span class="detail-value">' + response.data.kapasitas + ' orang</span></div>';
				
				html += '<hr style="margin: 24px 0; border-color: #e5e7eb;">';
				html += '<h6 style="color: #667eea; margin-bottom: 16px; font-weight: 600;"><i class="fa fa-calendar"></i> Jadwal Lengkap</h6>';
				
				if (response.data.jadwal.length > 0) {
					response.data.jadwal.forEach(function(jadwal) {
						html += '<div class="schedule-info mb-3" style="padding: 16px;">';
						html += '<div class="schedule-item"><i class="fa fa-calendar"></i><strong>' + jadwal.hari + '</strong></div>';
						html += '<div class="schedule-item"><i class="fa fa-book"></i><span>' + jadwal.mata_kuliah + '</span></div>';
						html += '<div class="schedule-item"><i class="fa fa-user"></i><span>' + jadwal.nama_dosen + '</span></div>';
						html += '<div class="schedule-item schedule-time"><i class="fa fa-clock-o"></i><strong>' + jadwal.jam_mulai.substring(0,5) + ' - ' + jadwal.jam_selesai.substring(0,5) + '</strong></div>';
						html += '</div>';
					});
				} else {
					html += '<div class="text-center" style="padding: 30px; color: #9ca3af;"><i class="fa fa-info-circle"></i> Belum ada jadwal untuk ruang ini</div>';
				}
				
				$('#modalDetailContent').html(html);
			} else {
				$('#modalDetailContent').html('<div class="alert alert-danger">Gagal memuat data</div>');
			}
		},
		error: function() {
			$('#modalDetailContent').html('<div class="alert alert-danger">Terjadi kesalahan saat memuat data</div>');
		}
	});
}
</script>
