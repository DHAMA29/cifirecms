<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<style>
/* Modern Professional Styling */
.jadwal-hero {
	background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
	padding: 60px 0 40px;
	margin: -20px 0 40px;
	color: white;
	box-shadow: 0 4px 20px rgba(0,0,0,0.1);
}

.jadwal-hero h1 {
	font-size: 2.5rem;
	font-weight: 700;
	margin-bottom: 10px;
	text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
}

.jadwal-hero p {
	font-size: 1.1rem;
	opacity: 0.95;
}

/* Filter Section */
.filter-section {
	background: white;
	padding: 25px;
	border-radius: 15px;
	box-shadow: 0 2px 15px rgba(0,0,0,0.08);
	margin-bottom: 30px;
}

.filter-section .form-control, .filter-section .btn {
	border-radius: 8px;
	padding: 10px 15px;
}

.filter-section .form-control:focus {
	border-color: #667eea;
	box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
}

/* Statistics Cards */
.stat-cards {
	display: grid;
	grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
	gap: 20px;
	margin-bottom: 30px;
}

.stat-card {
	background: white;
	padding: 25px;
	border-radius: 12px;
	box-shadow: 0 2px 10px rgba(0,0,0,0.08);
	text-align: center;
	transition: all 0.3s ease;
	border-top: 4px solid #667eea;
}

.stat-card:hover {
	transform: translateY(-5px);
	box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}

.stat-card .stat-icon {
	font-size: 2.5rem;
	color: #667eea;
	margin-bottom: 10px;
}

.stat-card .stat-number {
	font-size: 2.5rem;
	font-weight: 700;
	color: #2d3748;
	margin: 0;
}

.stat-card .stat-label {
	color: #718096;
	font-size: 0.95rem;
	margin-top: 5px;
}

/* Room Cards */
.room-grid {
	display: grid;
	grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
	gap: 25px;
}

.room-card {
	background: white;
	border-radius: 15px;
	overflow: hidden;
	box-shadow: 0 4px 15px rgba(0,0,0,0.1);
	transition: all 0.3s ease;
	border: 2px solid transparent;
}

.room-card:hover {
	transform: translateY(-8px);
	box-shadow: 0 12px 30px rgba(0,0,0,0.15);
	border-color: #667eea;
}

.room-header {
	background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
	padding: 20px;
	color: white;
}

.room-name {
	font-size: 1.5rem;
	font-weight: 700;
	margin: 0 0 5px;
	display: flex;
	justify-content: space-between;
	align-items: center;
}

.room-building {
	font-size: 0.9rem;
	opacity: 0.9;
	display: flex;
	align-items: center;
	gap: 5px;
}

.room-body {
	padding: 20px;
}

.room-status {
	display: inline-block;
	padding: 8px 16px;
	border-radius: 25px;
	font-size: 0.85rem;
	font-weight: 600;
	margin-bottom: 15px;
	text-transform: uppercase;
	letter-spacing: 0.5px;
}

.status-available {
	background: linear-gradient(135deg, #48bb78 0%, #38a169 100%);
	color: white;
	box-shadow: 0 2px 8px rgba(72, 187, 120, 0.3);
}

.status-occupied {
	background: linear-gradient(135deg, #f56565 0%, #e53e3e 100%);
	color: white;
	box-shadow: 0 2px 8px rgba(245, 101, 101, 0.3);
}

.status-upcoming {
	background: linear-gradient(135deg, #ed8936 0%, #dd6b20 100%);
	color: white;
	box-shadow: 0 2px 8px rgba(237, 137, 54, 0.3);
}

.schedule-info {
	background: #f7fafc;
	padding: 15px;
	border-radius: 10px;
	margin-bottom: 15px;
}

.schedule-item {
	display: flex;
	align-items: center;
	gap: 10px;
	padding: 8px 0;
	color: #2d3748;
	font-size: 0.95rem;
}

.schedule-item i {
	color: #667eea;
	font-size: 1.1rem;
	min-width: 20px;
}

.schedule-item strong {
	color: #4a5568;
}

.btn-detail {
	width: 100%;
	padding: 12px;
	background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
	color: white;
	border: none;
	border-radius: 8px;
	font-weight: 600;
	transition: all 0.3s ease;
	cursor: pointer;
}

.btn-detail:hover {
	transform: scale(1.02);
	box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
	color: white;
}

/* Modal Styling */
.modal-content {
	border-radius: 15px;
	border: none;
	box-shadow: 0 10px 40px rgba(0,0,0,0.2);
}

.modal-header {
	background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
	color: white;
	border-radius: 15px 15px 0 0;
	padding: 20px 25px;
}

.modal-title {
	font-weight: 700;
	font-size: 1.5rem;
}

.modal-body {
	padding: 25px;
}

.detail-item {
	padding: 12px 0;
	border-bottom: 1px solid #e2e8f0;
	display: flex;
	align-items: center;
	gap: 15px;
}

.detail-item:last-child {
	border-bottom: none;
}

.detail-item i {
	color: #667eea;
	font-size: 1.3rem;
	min-width: 25px;
}

.detail-label {
	font-weight: 600;
	color: #4a5568;
	min-width: 120px;
}

.detail-value {
	color: #2d3748;
	flex: 1;
}

/* Loading & Empty States */
.empty-state {
	text-align: center;
	padding: 60px 20px;
	background: white;
	border-radius: 15px;
	box-shadow: 0 2px 10px rgba(0,0,0,0.08);
}

.empty-state i {
	font-size: 4rem;
	color: #cbd5e0;
	margin-bottom: 20px;
}

.empty-state h3 {
	color: #4a5568;
	margin-bottom: 10px;
}

.empty-state p {
	color: #718096;
}

/* Responsive */
@media (max-width: 768px) {
	.jadwal-hero h1 {
		font-size: 2rem;
	}
	
	.room-grid {
		grid-template-columns: 1fr;
	}
	
	.stat-cards {
		grid-template-columns: 1fr;
	}
	
	.filter-section {
		padding: 20px 15px;
	}
}

/* Animations */
@keyframes fadeIn {
	from { opacity: 0; transform: translateY(20px); }
	to { opacity: 1; transform: translateY(0); }
}

.room-card {
	animation: fadeIn 0.5s ease-out;
}

.room-card:nth-child(1) { animation-delay: 0.1s; }
.room-card:nth-child(2) { animation-delay: 0.2s; }
.room-card:nth-child(3) { animation-delay: 0.3s; }
</style>

<!-- Hero Section -->
<div class="jadwal-hero">
	<div class="container text-center">
		<h1><i class="cificon licon-calendar"></i> Jadwal Kelas Universitas</h1>
		<p>Sistem Informasi Jadwal dan Ketersediaan Ruang Kelas Real-Time</p>
	</div>
</div>

<div class="container">
	<!-- Statistics Section -->
	<div class="stat-cards">
		<div class="stat-card">
			<div class="stat-icon"><i class="cificon licon-home"></i></div>
			<div class="stat-number"><?= isset($statistik['total_ruang']) ? $statistik['total_ruang'] : 0 ?></div>
			<div class="stat-label">Total Ruang Kelas</div>
		</div>
		<div class="stat-card">
			<div class="stat-icon"><i class="cificon licon-user"></i></div>
			<div class="stat-number"><?= isset($statistik['total_dosen']) ? $statistik['total_dosen'] : 0 ?></div>
			<div class="stat-label">Dosen Pengajar</div>
		</div>
		<div class="stat-card">
			<div class="stat-icon"><i class="cificon licon-book"></i></div>
			<div class="stat-number"><?= isset($statistik['total_jadwal']) ? $statistik['total_jadwal'] : 0 ?></div>
			<div class="stat-label">Jadwal Aktif</div>
		</div>
	</div>

	<!-- Filter Section -->
	<div class="filter-section">
		<form method="get" action="" class="row g-3">
			<div class="col-md-4">
				<label class="form-label"><i class="cificon licon-map-pin"></i> Gedung</label>
				<select name="gedung" class="form-control">
					<option value="">Semua Gedung</option>
					<?php if (!empty($list_gedung)): foreach($list_gedung as $gedung): ?>
						<option value="<?= $gedung ?>" <?= (isset($filter_gedung) && $filter_gedung == $gedung ? 'selected' : '') ?>>
							Gedung <?= $gedung ?>
						</option>
					<?php endforeach; endif; ?>
				</select>
			</div>
			<div class="col-md-4">
				<label class="form-label"><i class="cificon licon-calendar"></i> Hari</label>
				<select name="hari" class="form-control">
					<option value="">Semua Hari</option>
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
			<div class="col-md-4">
				<label class="form-label">&nbsp;</label>
				<button type="submit" class="btn btn-detail">
					<i class="cificon licon-search"></i> Filter
				</button>
			</div>
		</form>
	</div>

	<!-- Room Cards Grid -->
	<?php if (!empty($jadwal_ruang)): ?>
		<div class="room-grid">
			<?php foreach($jadwal_ruang as $ruang): 
				// Tentukan status ruangan
				$jam_sekarang = date('H:i:s');
				$status_class = 'available';
				$status_text = 'Tersedia';
				$status_icon = 'check-circle';
				
				if (!empty($ruang['jadwal_sekarang'])) {
					$jadwal = $ruang['jadwal_sekarang'][0];
					if ($jam_sekarang >= $jadwal['jam_mulai'] && $jam_sekarang <= $jadwal['jam_selesai']) {
						$status_class = 'occupied';
						$status_text = 'Sedang Digunakan';
						$status_icon = 'alert-circle';
					} else {
						$status_class = 'upcoming';
						$status_text = 'Akan Digunakan';
						$status_icon = 'clock';
					}
				}
			?>
			<div class="room-card">
				<div class="room-header">
					<div class="room-name">
						<span><?= $ruang['nama_ruang'] ?></span>
						<i class="cificon licon-<?= $status_icon ?>"></i>
					</div>
					<div class="room-building">
						<i class="cificon licon-map-pin"></i>
						<span>Gedung <?= $ruang['gedung'] ?> | Kapasitas: <?= $ruang['kapasitas'] ?> orang</span>
					</div>
				</div>
				<div class="room-body">
					<span class="room-status status-<?= $status_class ?>">
						<?= $status_text ?>
					</span>
					
					<?php if (!empty($ruang['jadwal_sekarang'])): ?>
						<div class="schedule-info">
							<?php $jadwal = $ruang['jadwal_sekarang'][0]; ?>
							<div class="schedule-item">
								<i class="cificon licon-book"></i>
								<span><?= $jadwal['mata_kuliah'] ?></span>
							</div>
							<div class="schedule-item">
								<i class="cificon licon-user"></i>
								<span><?= $jadwal['nama_dosen'] ?></span>
							</div>
							<div class="schedule-item">
								<i class="cificon licon-clock"></i>
								<span><strong><?= date('H:i', strtotime($jadwal['jam_mulai'])) ?> - <?= date('H:i', strtotime($jadwal['jam_selesai'])) ?></strong></span>
							</div>
							<div class="schedule-item">
								<i class="cificon licon-calendar"></i>
								<span><?= $jadwal['hari'] ?></span>
							</div>
						</div>
					<?php else: ?>
						<div class="schedule-info text-center">
							<i class="cificon licon-info" style="font-size: 2rem; color: #48bb78;"></i>
							<p class="mb-0 mt-2" style="color: #4a5568;">Tidak ada jadwal saat ini</p>
						</div>
					<?php endif; ?>
					
					<button class="btn-detail" onclick="showDetail(<?= $ruang['id'] ?>)">
						<i class="cificon licon-eye"></i> Lihat Detail Jadwal
					</button>
				</div>
			</div>
			<?php endforeach; ?>
		</div>
	<?php else: ?>
		<div class="empty-state">
			<i class="cificon licon-alert-circle"></i>
			<h3>Tidak Ada Jadwal</h3>
			<p>Tidak ada jadwal yang tersedia dengan filter yang dipilih.</p>
		</div>
	<?php endif; ?>
</div>

<!-- Modal Detail -->
<div class="modal fade" id="modalDetail" tabindex="-1">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title"><i class="cificon licon-info"></i> Detail Jadwal Ruang Kelas</h5>
				<button type="button" class="close" data-dismiss="modal" style="color: white;">
					<span>&times;</span>
				</button>
			</div>
			<div class="modal-body" id="modalDetailContent">
				<div class="text-center py-5">
					<div class="spinner-border text-primary" role="status">
						<span class="sr-only">Loading...</span>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<script>
function showDetail(id_ruang) {
	$('#modalDetail').modal('show');
	$('#modalDetailContent').html('<div class=\"text-center py-5\"><div class=\"spinner-border text-primary\"><span class=\"sr-only\">Loading...</span></div></div>');
	
	$.ajax({
		url: '<?= site_url('jadwalkelas/detail') ?>',
		type: 'POST',
		data: { id: id_ruang },
		dataType: 'json',
		success: function(response) {
			if (response.status == 'success') {
				let html = '<div class=\"detail-item\">';
				html += '<i class=\"cificon licon-home\"></i>';
				html += '<span class=\"detail-label\">Nama Ruang</span>';
				html += '<span class=\"detail-value\"><strong>' + response.data.nama_ruang + '</strong></span>';
				html += '</div>';
				
				html += '<div class=\"detail-item\">';
				html += '<i class=\"cificon licon-map-pin\"></i>';
				html += '<span class=\"detail-label\">Gedung</span>';
				html += '<span class=\"detail-value\">' + response.data.gedung + '</span>';
				html += '</div>';
				
				html += '<div class=\"detail-item\">';
				html += '<i class=\"cificon licon-users\"></i>';
				html += '<span class=\"detail-label\">Kapasitas</span>';
				html += '<span class=\"detail-value\">' + response.data.kapasitas + ' orang</span>';
				html += '</div>';
				
				html += '<hr style=\"margin: 20px 0;\">';
				html += '<h6 style=\"color: #667eea; margin-bottom: 15px;\"><i class=\"cificon licon-calendar\"></i> Jadwal Lengkap</h6>';
				
				if (response.data.jadwal.length > 0) {
					response.data.jadwal.forEach(function(jadwal) {
						html += '<div class=\"schedule-info mb-3\">';
						html += '<div class=\"schedule-item\"><i class=\"cificon licon-calendar\"></i><span><strong>' + jadwal.hari + '</strong></span></div>';
						html += '<div class=\"schedule-item\"><i class=\"cificon licon-book\"></i><span>' + jadwal.mata_kuliah + '</span></div>';
						html += '<div class=\"schedule-item\"><i class=\"cificon licon-user\"></i><span>' + jadwal.nama_dosen + '</span></div>';
						html += '<div class=\"schedule-item\"><i class=\"cificon licon-clock\"></i><span>' + jadwal.jam_mulai.substring(0,5) + ' - ' + jadwal.jam_selesai.substring(0,5) + '</span></div>';
						html += '</div>';
					});
				} else {
					html += '<div class=\"alert alert-info\"><i class=\"cificon licon-info\"></i> Belum ada jadwal untuk ruang ini</div>';
				}
				
				$('#modalDetailContent').html(html);
			} else {
				$('#modalDetailContent').html('<div class=\"alert alert-danger\">Gagal memuat data</div>');
			}
		},
		error: function() {
			$('#modalDetailContent').html('<div class=\"alert alert-danger\">Terjadi kesalahan saat memuat data</div>');
		}
	});
}
</script>
.jadwal-hero {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    padding: 60px 0;
    color: white;
    margin-bottom: 30px;
}

.jadwal-hero h1 {
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 15px;
}

.jadwal-hero p {
    font-size: 1.1rem;
    opacity: 0.95;
}

.filter-section {
    background: white;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 2px 15px rgba(0,0,0,0.1);
    margin-bottom: 30px;
}

.stats-card {
    background: white;
    border-radius: 10px;
    padding: 20px;
    text-align: center;
    box-shadow: 0 2px 10px rgba(0,0,0,0.08);
    transition: transform 0.3s;
}

.stats-card:hover {
    transform: translateY(-5px);
}

.stats-card .icon {
    font-size: 2.5rem;
    margin-bottom: 10px;
}

.stats-card .number {
    font-size: 2rem;
    font-weight: 700;
    color: #667eea;
}

.stats-card .label {
    color: #666;
    font-size: 0.9rem;
}

.class-card {
    background: white;
    border-radius: 15px;
    padding: 20px;
    margin-bottom: 20px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    border-left: 5px solid #667eea;
    transition: all 0.3s ease;
    cursor: pointer;
    position: relative;
    overflow: hidden;
}

.class-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}

.class-card.available {
    border-left-color: #10b981;
}

.class-card.occupied {
    border-left-color: #ef4444;
}

.class-card.upcoming {
    border-left-color: #f59e0b;
}

.class-card::before {
    content: '';
    position: absolute;
    top: 0;
    right: 0;
    width: 100px;
    height: 100px;
    background: rgba(102, 126, 234, 0.05);
    border-radius: 50%;
    transform: translate(30px, -30px);
}

.room-code {
    font-size: 1.5rem;
    font-weight: 700;
    color: #1f2937;
    margin-bottom: 5px;
}

.room-name {
    color: #6b7280;
    font-size: 0.95rem;
    margin-bottom: 15px;
}

.status-badge {
    display: inline-block;
    padding: 5px 15px;
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 600;
    margin-bottom: 15px;
}

.status-badge.available {
    background: #d1fae5;
    color: #065f46;
}

.status-badge.occupied {
    background: #fee2e2;
    color: #991b1b;
}

.status-badge.upcoming {
    background: #fef3c7;
    color: #92400e;
}

.class-info {
    border-top: 1px solid #e5e7eb;
    padding-top: 15px;
    margin-top: 15px;
}

.info-row {
    display: flex;
    align-items: center;
    margin-bottom: 10px;
    font-size: 0.95rem;
}

.info-row i {
    width: 20px;
    margin-right: 10px;
    color: #667eea;
}

.info-row strong {
    color: #374151;
    margin-right: 5px;
}

.building-badge {
    display: inline-block;
    padding: 3px 12px;
    background: #667eea;
    color: white;
    border-radius: 5px;
    font-size: 0.85rem;
    font-weight: 600;
}

.time-display {
    background: #f3f4f6;
    padding: 10px 15px;
    border-radius: 8px;
    display: inline-block;
    margin: 10px 0;
}

.time-display i {
    color: #667eea;
    margin-right: 8px;
}

.empty-state {
    text-align: center;
    padding: 60px 20px;
    color: #9ca3af;
}

.empty-state i {
    font-size: 4rem;
    margin-bottom: 20px;
    opacity: 0.5;
}

.modal-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}

.modal-body .detail-row {
    padding: 15px 0;
    border-bottom: 1px solid #e5e7eb;
}

.modal-body .detail-row:last-child {
    border-bottom: none;
}

.detail-label {
    font-weight: 600;
    color: #6b7280;
    margin-bottom: 5px;
    font-size: 0.85rem;
    text-transform: uppercase;
}

.detail-value {
    font-size: 1.1rem;
    color: #1f2937;
}

@media (max-width: 768px) {
    .jadwal-hero h1 {
        font-size: 1.8rem;
    }
    
    .class-card {
        padding: 15px;
    }
}
</style>

<!-- Hero Section -->
<div class="jadwal-hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1><i class="fa fa-calendar"></i> Jadwal Ruang Kelas</h1>
                <p>Lihat ketersediaan dan jadwal penggunaan ruang kelas secara real-time</p>
            </div>
            <div class="col-md-4 text-right">
                <div style="background: rgba(255,255,255,0.2); padding: 15px; border-radius: 10px;">
                    <div style="font-size: 0.9rem; opacity: 0.9;">Hari Ini</div>
                    <div style="font-size: 1.5rem; font-weight: 700;"><?= $hari_ini; ?></div>
                    <div style="font-size: 0.9rem; opacity: 0.9;"><?= date('d F Y'); ?></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container" style="margin-bottom: 50px;">
    
    <!-- Statistics Section -->
    <div class="row mb-4">
        <div class="col-md-3 col-6 mb-3">
            <div class="stats-card">
                <div class="icon"><i class="fa fa-building-o" style="color: #667eea;"></i></div>
                <div class="number"><?= isset($statistik['ruang_aktif']) ? $statistik['ruang_aktif'] : 0; ?></div>
                <div class="label">Ruang Aktif</div>
            </div>
        </div>
        <div class="col-md-3 col-6 mb-3">
            <div class="stats-card">
                <div class="icon"><i class="fa fa-calendar-check-o" style="color: #10b981;"></i></div>
                <div class="number"><?= isset($statistik['jadwal_aktif']) ? $statistik['jadwal_aktif'] : 0; ?></div>
                <div class="label">Jadwal Aktif</div>
            </div>
        </div>
        <div class="col-md-3 col-6 mb-3">
            <div class="stats-card">
                <div class="icon"><i class="fa fa-user" style="color: #f59e0b;"></i></div>
                <div class="number"><?= isset($statistik['dosen_aktif']) ? $statistik['dosen_aktif'] : 0; ?></div>
                <div class="label">Dosen Aktif</div>
            </div>
        </div>
        <div class="col-md-3 col-6 mb-3">
            <div class="stats-card">
                <div class="icon"><i class="fa fa-list" style="color: #8b5cf6;"></i></div>
                <div class="number"><?= isset($jadwal_ruang) ? count($jadwal_ruang) : 0; ?></div>
                <div class="label">Total Ruang</div>
            </div>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="filter-section">
        <form method="get" action="<?= site_url('jadwalkelas'); ?>" id="filterForm">
            <div class="row align-items-end">
                <div class="col-md-4 mb-3 mb-md-0">
                    <label class="font-weight-bold"><i class="fa fa-filter"></i> Filter Hari</label>
                    <select name="hari" class="form-control" onchange="this.form.submit()">
                        <option value="">Semua Hari</option>
                        <?php 
                        $hari_list = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
                        foreach ($hari_list as $h): ?>
                            <option value="<?= $h; ?>" <?= ($hari_filter == $h) ? 'selected' : ''; ?>><?= $h; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4 mb-3 mb-md-0">
                    <label class="font-weight-bold"><i class="fa fa-building"></i> Filter Gedung</label>
                    <select name="gedung" class="form-control" onchange="this.form.submit()">
                        <option value="">Semua Gedung</option>
                        <option value="A" <?= ($gedung_filter == 'A') ? 'selected' : ''; ?>>Gedung A</option>
                        <option value="B" <?= ($gedung_filter == 'B') ? 'selected' : ''; ?>>Gedung B</option>
                        <option value="C" <?= ($gedung_filter == 'C') ? 'selected' : ''; ?>>Gedung C</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <a href="<?= site_url('jadwalkelas'); ?>" class="btn btn-secondary btn-block">
                        <i class="fa fa-refresh"></i> Reset Filter
                    </a>
                </div>
            </div>
        </form>
    </div>

    <!-- Class Cards -->
    <div class="row">
        <?php if (!empty($jadwal)): ?>
            <?php 
            $current_time = date('H:i:s');
            foreach ($jadwal as $item): 
                // Determine status
                $status_class = 'occupied';
                $status_text = 'Terpakai';
                
                if ($current_time < $item['jam_mulai']) {
                    $status_class = 'upcoming';
                    $status_text = 'Akan Digunakan';
                } elseif ($current_time >= $item['jam_mulai'] && $current_time <= $item['jam_selesai']) {
                    $status_class = 'occupied';
                    $status_text = 'Sedang Digunakan';
                } else {
                    $status_class = 'available';
                    $status_text = 'Selesai';
                }
            ?>
            <div class="col-md-6 col-lg-4">
                <div class="class-card <?= $status_class; ?>" onclick="showDetail(<?= $item['id']; ?>)">
                    <div class="room-code"><?= $item['kode_ruang']; ?></div>
                    <div class="room-name"><?= $item['nama_ruang']; ?></div>
                    
                    <span class="status-badge <?= $status_class; ?>">
                        <?php if ($status_class == 'occupied'): ?>
                            <i class="fa fa-circle"></i> <?= $status_text; ?>
                        <?php elseif ($status_class == 'upcoming'): ?>
                            <i class="fa fa-clock-o"></i> <?= $status_text; ?>
                        <?php else: ?>
                            <i class="fa fa-check-circle"></i> <?= $status_text; ?>
                        <?php endif; ?>
                    </span>
                    
                    <div class="building-badge">
                        <i class="fa fa-building"></i> Gedung <?= $item['gedung']; ?>
                    </div>
                    
                    <div class="class-info">
                        <div class="info-row">
                            <i class="fa fa-book"></i>
                            <span><?= $item['mata_kuliah']; ?></span>
                        </div>
                        <div class="info-row">
                            <i class="fa fa-user"></i>
                            <span><?= $item['nama_dosen']; ?></span>
                        </div>
                        <div class="info-row">
                            <i class="fa fa-calendar"></i>
                            <span><?= $item['hari']; ?></span>
                        </div>
                        <div class="info-row">
                            <i class="fa fa-clock-o"></i>
                            <span><?= date('H:i', strtotime($item['jam_mulai'])); ?> - <?= date('H:i', strtotime($item['jam_selesai'])); ?></span>
                        </div>
                    </div>
                    
                    <div class="text-center mt-3">
                        <small style="color: #9ca3af;">
                            <i class="fa fa-info-circle"></i> Klik untuk detail lengkap
                        </small>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="empty-state">
                    <i class="fa fa-calendar-times-o"></i>
                    <h3>Tidak Ada Jadwal</h3>
                    <p>Tidak ada jadwal kelas untuk filter yang dipilih</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Detail Modal -->
<div class="modal fade" id="detailModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fa fa-info-circle"></i> Detail Jadwal Kelas</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: white;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="detailContent">
                <div class="text-center">
                    <i class="fa fa-spinner fa-spin fa-3x"></i>
                    <p>Memuat data...</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
function showDetail(id) {
    $('#detailModal').modal('show');
    
    $.ajax({
        url: '<?= site_url("jadwalkelas/detail"); ?>',
        type: 'POST',
        data: { id: id },
        dataType: 'json',
        success: function(response) {
            if (response.status == 'success') {
                var data = response.data;
                
                var statusBadge = '';
                var currentTime = '<?= date("H:i:s"); ?>';
                
                if (currentTime < data.jam_mulai) {
                    statusBadge = '<span class="badge badge-warning badge-lg">Akan Digunakan</span>';
                } else if (currentTime >= data.jam_mulai && currentTime <= data.jam_selesai) {
                    statusBadge = '<span class="badge badge-danger badge-lg">Sedang Digunakan</span>';
                } else {
                    statusBadge = '<span class="badge badge-success badge-lg">Selesai</span>';
                }
                
                var html = `
                    <div class="detail-row">
                        <div class="detail-label">Kode Ruangan</div>
                        <div class="detail-value"><strong>${data.kode_ruang}</strong></div>
                    </div>
                    <div class="detail-row">
                        <div class="detail-label">Nama Ruangan</div>
                        <div class="detail-value">${data.nama_ruang}</div>
                    </div>
                    <div class="detail-row">
                        <div class="detail-label">Gedung & Kapasitas</div>
                        <div class="detail-value">
                            <span class="badge badge-primary">Gedung ${data.gedung}</span>
                            <span class="badge badge-info">${data.kapasitas} Orang</span>
                        </div>
                    </div>
                    <div class="detail-row">
                        <div class="detail-label">Status</div>
                        <div class="detail-value">${statusBadge}</div>
                    </div>
                    <div class="detail-row">
                        <div class="detail-label">Mata Kuliah</div>
                        <div class="detail-value"><i class="fa fa-book"></i> ${data.mata_kuliah}</div>
                    </div>
                    <div class="detail-row">
                        <div class="detail-label">Dosen Pengampu</div>
                        <div class="detail-value"><i class="fa fa-user"></i> ${data.nama_dosen}</div>
                    </div>
                    <div class="detail-row">
                        <div class="detail-label">Fakultas</div>
                        <div class="detail-value">${data.fakultas || '-'}</div>
                    </div>
                    <div class="detail-row">
                        <div class="detail-label">Hari</div>
                        <div class="detail-value"><i class="fa fa-calendar"></i> ${data.hari}</div>
                    </div>
                    <div class="detail-row">
                        <div class="detail-label">Waktu</div>
                        <div class="detail-value">
                            <i class="fa fa-clock-o"></i> 
                            ${data.jam_mulai.substring(0,5)} - ${data.jam_selesai.substring(0,5)} WIB
                        </div>
                    </div>
                    ${data.semester ? `
                    <div class="detail-row">
                        <div class="detail-label">Semester</div>
                        <div class="detail-value">${data.semester}</div>
                    </div>
                    ` : ''}
                    ${data.keterangan ? `
                    <div class="detail-row">
                        <div class="detail-label">Keterangan</div>
                        <div class="detail-value">${data.keterangan}</div>
                    </div>
                    ` : ''}
                `;
                
                $('#detailContent').html(html);
            } else {
                $('#detailContent').html('<div class="alert alert-danger">Data tidak ditemukan</div>');
            }
        },
        error: function() {
            $('#detailContent').html('<div class="alert alert-danger">Terjadi kesalahan saat memuat data</div>');
        }
    });
}
</script>
