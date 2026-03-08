<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<style>
/* Professional Institution Style */
* {
	box-sizing: border-box;
}

body {
	background: #f0f4f8;
	font-family: 'Segoe UI', 'Helvetica Neue', Arial, sans-serif;
	margin: 0;
	padding: 0;
	min-height: 100vh;
	color: #2d3748;
}

#main.main-content {
	padding: 0 !important;
	margin: 0 !important;
}

.container {
	max-width: 100% !important;
	padding: 0 !important;
	margin: 0 !important;
}

/* Simple Professional Header */
.jadwal-header-pro {
	background: #ffffff;
	color: #1e293b;
	padding: 16px 40px;
	box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
	border-bottom: 1px solid #e2e8f0;
}

.header-wrapper {
	max-width: 1400px;
	margin: 0 auto;
}

.header-content {
	max-width: 1400px;
	margin: 0 auto;
}

.header-top {
	display: flex;
	justify-content: space-between;
	align-items: center;
	margin-bottom: 0;
}

.header-left {
	display: flex;
	align-items: center;
	gap: 12px;
}

.header-title {
	display: flex;
	align-items: center;
	gap: 12px;
}

.header-logo {
	width: 40px;
	height: 40px;
	background: #3b82f6;
	border-radius: 6px;
	display: flex;
	align-items: center;
	justify-content: center;
}

.header-logo i {
	font-size: 1.4rem;
	color: white;
}

.header-title-text h1 {
	font-size: 1.35rem;
	font-weight: 600;
	margin: 0;
	color: #1e293b;
}

.header-title-text p {
	font-size: 0.8rem;
	margin: 2px 0 0 0;
	color: #64748b;
	font-weight: 400;
}

.header-right {
	display: flex;
	align-items: center;
	gap: 10px;
}

.header-datetime {
	text-align: right;
	margin-right: 10px;
}

.header-datetime .date {
	font-size: 0.75rem;
	color: #64748b;
	margin-bottom: 2px;
}

.header-datetime .time {
	font-size: 0.95rem;
	font-weight: 600;
	color: #1e293b;
	font-family: 'Courier New', monospace;
}

.btn-header {
	padding: 8px 16px;
	border: 1px solid #e2e8f0;
	background: white;
	border-radius: 6px;
	font-size: 0.85rem;
	font-weight: 500;
	color: #475569;
	cursor: pointer;
	transition: all 0.2s;
	display: flex;
	align-items: center;
	gap: 6px;
	text-decoration: none;
}

.btn-header:hover {
	background: #f8fafc;
	border-color: #cbd5e1;
	color: #1e293b;
}

.btn-header.btn-login {
	background: #3b82f6;
	color: white;
	border-color: #3b82f6;
}

.btn-header.btn-login:hover {
	background: #2563eb;
	border-color: #2563eb;
}

.header-stats {
	display: none;
}

/* Search & Filter Bar - Ergonomic Layout */
.filter-bar {
	background: white;
	padding: 16px 40px;
	border-bottom: 1px solid #e5e7eb;
}

.filter-container {
	max-width: 1400px;
	margin: 0 auto;
}

/* Search Row - Full Width */
.search-row {
	margin-bottom: 12px;
}

.search-box {
	position: relative;
	width: 100%;
}

.search-box input {
	width: 100%;
	padding: 10px 14px 10px 40px;
	border: 1px solid #cbd5e1;
	border-radius: 6px;
	font-size: 0.9rem;
	transition: all 0.2s;
}

.search-box input:focus {
	outline: none;
	border-color: #64748b;
	box-shadow: 0 0 0 2px rgba(100, 116, 139, 0.1);
}

.search-box i {
	position: absolute;
	left: 14px;
	top: 50%;
	transform: translateY(-50%);
	color: #64748b;
	font-size: 1rem;
}

/* Filter Row - All in One Line */
.filter-row {
	display: flex;
	align-items: center;
	gap: 12px;
	justify-content: space-between;
}

.filter-form-inline {
	display: flex;
	align-items: center;
	gap: 16px;
	flex: 1;
}

.filter-group-inline {
	display: flex;
	align-items: center;
	gap: 8px;
}

.filter-group-inline label {
	font-size: 0.85rem;
	font-weight: 500;
	color: #475569;
	white-space: nowrap;
	display: flex;
	align-items: center;
	gap: 4px;
}

.filter-group-inline select {
	padding: 8px 32px 8px 12px;
	border: 1px solid #cbd5e1;
	border-radius: 6px;
	font-size: 0.85rem;
	background: white;
	cursor: pointer;
	transition: all 0.2s;
	min-width: 140px;
}

.filter-group-inline select:focus {
	outline: none;
	border-color: #64748b;
	box-shadow: 0 0 0 2px rgba(100, 116, 139, 0.1);
}

.action-buttons-inline {
	display: flex;
	gap: 6px;
}

.btn-action {
	padding: 8px 12px;
	border: 1px solid #cbd5e1;
	border-radius: 6px;
	font-weight: 500;
	font-size: 0.85rem;
	cursor: pointer;
	transition: all 0.2s;
	display: flex;
	align-items: center;
	gap: 6px;
	background: white;
	color: #475569;
}

.btn-action i {
	font-size: 0.95rem;
}

.btn-action:hover {
	background: #f8fafc;
	border-color: #94a3b8;
}

.btn-primary {
	background: #475569;
	color: white;
	border-color: #475569;
}

.btn-primary:hover {
	background: #334155;
	border-color: #334155;
}

.btn-secondary {
	background: white;
	color: #475569;
	border: 1px solid #cbd5e1;
}

.btn-secondary:hover {
	background: #f8fafc;
}

/* Breadcrumb - Hidden */
.breadcrumb {
	display: none;
}

.breadcrumb-content {
	display: none;
}

/* Professional Room Grid */
.room-grid-wrapper {
	padding: 24px 40px 40px;
	max-width: 1400px;
	margin: 0 auto;
}

.section-header {
	display: flex;
	justify-content: space-between;
	align-items: center;
	margin-bottom: 20px;
	padding-bottom: 12px;
	border-bottom: 2px solid #1e40af;
}

.section-header h2 {
	font-size: 1.35rem;
	font-weight: 700;
	color: #1e293b;
	margin: 0;
	display: flex;
	align-items: center;
	gap: 10px;
}

.section-header h2 i {
	color: #1e40af;
}

.view-options {
	display: flex;
	gap: 8px;
}

.view-btn {
	padding: 8px 12px;
	border: 1px solid #cbd5e1;
	background: white;
	border-radius: 6px;
	cursor: pointer;
	transition: all 0.2s;
	color: #64748b;
}

.view-btn.active {
	background: #1e40af;
	color: white;
	border-color: #1e40af;
}

.view-btn:hover:not(.active) {
	background: #f8fafc;
}

.room-grid {
	display: grid;
	grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
	gap: 20px;
	width: 100%;
}

/* Professional Institution Card */
.room-card {
	background: #ffffff;
	border-radius: 10px;
	overflow: hidden;
	border: 1px solid #e2e8f0;
	transition: all 0.3s ease;
	cursor: pointer;
	box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
	position: relative;
}

.room-card::before {
	content: '';
	position: absolute;
	top: 0;
	left: 0;
	width: 4px;
	height: 100%;
	background: #64748b;
	opacity: 0;
	transition: opacity 0.3s;
}

.room-card:hover {
	transform: translateY(-4px);
	box-shadow: 0 8px 16px rgba(0, 0, 0, 0.12);
	border-color: #94a3b8;
}

.room-card:hover::before {
	opacity: 1;
}

.room-header {
	background: #f8fafc;
	border-bottom: 1px solid #e2e8f0;
	color: #1e293b;
	padding: 14px 16px;
	position: relative;
}

.room-badge {
	position: absolute;
	top: 12px;
	right: 12px;
	background: white;
	padding: 4px 10px;
	border-radius: 4px;
	font-size: 0.7rem;
	font-weight: 600;
	text-transform: uppercase;
	border: 1px solid #e2e8f0;
	color: #64748b;
}

.room-title {
	font-size: 1.05rem;
	font-weight: 600;
	margin: 0 0 6px 0;
	display: flex;
	align-items: center;
	gap: 8px;
	padding-right: 80px;
	color: #1e293b;
}

.room-title i {
	font-size: 1.1rem;
	color: #64748b;
}

.room-info {
	font-size: 0.8rem;
	opacity: 0.95;
	display: flex;
	gap: 12px;
}

.room-info span {
	display: flex;
	align-items: center;
	gap: 4px;
	color: #64748b;
}

.room-body {
	padding: 18px;
}

.room-status {
	display: inline-flex;
	align-items: center;
	gap: 6px;
	padding: 6px 14px;
	border-radius: 6px;
	font-size: 0.75rem;
	font-weight: 700;
	text-transform: uppercase;
	letter-spacing: 0.5px;
	margin-bottom: 14px;
	border: 1px solid;
}

.room-status i {
	font-size: 0.85rem;
}

.status-available { 
	background: #ecfdf5;
	color: #065f46;
	border-color: #a7f3d0;
}

.status-occupied { 
	background: #fef2f2;
	color: #991b1b;
	border-color: #fecaca;
}

.status-preparing { 
	background: #fffbeb;
	color: #92400e;
	border-color: #fde68a;
}

.status-upcoming { 
	background: #eff6ff;
	color: #1e40af;
	border-color: #bfdbfe;
}

.status-inactive { 
	background: #f8fafc;
	color: #64748b;
	border-color: #cbd5e1;
}

.schedule-info {
	margin-top: 14px;
	padding-top: 14px;
	border-top: 1px solid #f1f5f9;
}

.schedule-item {
	display: flex;
	align-items: flex-start;
	gap: 8px;
	margin-bottom: 8px;
	font-size: 0.85rem;
	color: #475569;
	padding: 6px 0;
}

.schedule-item i {
	color: #64748b;
	width: 14px;
	margin-top: 2px;
	flex-shrink: 0;
	font-size: 0.9rem;
}

.schedule-item strong {
	color: #1e293b;
	font-weight: 700;
}

.no-schedule {
	text-align: center;
	padding: 20px;
	color: #94a3b8;
	font-style: italic;
	font-size: 0.875rem;
	background: #f8fafc;
	border-radius: 6px;
	border: 1px dashed #cbd5e1;
}

/* Institution Footer - Full Width */
.jadwal-footer {
	background: #1e293b;
	color: white;
	padding: 32px 0 0 0;
	margin: 60px 0 0 0;
	width: 100%;
}

.footer-content {
	max-width: 1400px;
	margin: 0 auto;
	padding: 0 40px 24px 40px;
	display: grid;
	grid-template-columns: 2fr 1fr 1fr;
	gap: 40px;
}

.footer-section h3 {
	font-size: 1rem;
	font-weight: 600;
	margin: 0 0 14px 0;
	color: #f1f5f9;
}

.footer-section p {
	font-size: 0.85rem;
	line-height: 1.6;
	color: #cbd5e1;
	margin: 0 0 8px 0;
}

.footer-links {
	list-style: none;
	padding: 0;
	margin: 0;
}

.footer-links li {
	margin-bottom: 8px;
}

.footer-links a {
	color: #cbd5e1;
	text-decoration: none;
	font-size: 0.85rem;
	transition: all 0.2s;
	display: flex;
	align-items: center;
	gap: 6px;
}

.footer-links a:hover {
	color: #cbd5e1;
	padding-left: 4px;
}

.footer-bottom {
	padding: 16px 0;
	border-top: 1px solid rgba(255,255,255,0.1);
	text-align: center;
	font-size: 0.8rem;
	color: #94a3b8;
	background: #0f172a;
	width: 100%;
}

/* Modal Overlay */
	justify-content: space-between;
	align-items: center;
}

.room-info {
	font-size: 0.75rem;
	opacity: 0.95;
	display: flex;
	gap: 10px;
}

.room-body {
	padding: 12px;
}

.room-status {
	display: inline-block;
	padding: 5px 12px;
	border-radius: 5px;
	font-size: 0.75rem;
	font-weight: 700;
	text-transform: uppercase;
	letter-spacing: 0.5px;
	margin-bottom: 12px;
}

.status-available { background: #d1fae5; color: #065f46; }
.status-occupied { background: #fee2e2; color: #991b1b; }
.status-preparing { background: #fef3c7; color: #92400e; font-weight: 600; }
.status-upcoming { background: #fed7aa; color: #92400e; }
.status-inactive { background: #e5e7eb; color: #6b7280; }

.schedule-info {
	margin-top: 12px;
	padding-top: 12px;
	border-top: 1px solid #e5e7eb;
}

.schedule-item {
	display: flex;
	align-items: center;
	gap: 8px;
	margin-bottom: 8px;
	font-size: 0.85rem;
	color: #4b5563;
}

.schedule-item i {
	color: #667eea;
	width: 16px;
}

.schedule-item strong {
	color: #1f2937;
}

/* Clean Modal */
.modal-overlay {
	display: none;
	position: fixed;
	top: 0;
	left: 0;
	right: 0;
	bottom: 0;
	background: rgba(15, 23, 42, 0.5);
	z-index: 9999;
	animation: fadeIn 0.2s;
}

.modal-content {
	position: absolute;
	top: 50%;
	left: 50%;
	transform: translate(-50%, -50%);
	background: white;
	border-radius: 8px;
	max-width: 580px;
	width: 90%;
	max-height: 85vh;
	overflow-y: auto;
	box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
	animation: slideUp 0.3s;
}

.modal-header {
	background: white;
	color: #1e293b;
	padding: 16px 20px;
	display: flex;
	justify-content: space-between;
	align-items: center;
	border-bottom: 1px solid #e2e8f0;
}

.modal-header h2 {
	margin: 0;
	font-size: 1.1rem;
	font-weight: 600;
	color: #334155;
}

.modal-close {
	background: transparent;
	border: none;
	color: #94a3b8;
	font-size: 1.5rem;
	cursor: pointer;
	padding: 0;
	width: 28px;
	height: 28px;
	display: flex;
	align-items: center;
	justify-content: center;
	border-radius: 4px;
	transition: all 0.2s;
}

.modal-close:hover {
	background: #f1f5f9;
	color: #475569;
}

.modal-body {
	padding: 20px;
}

.modal-info-row {
	display: flex;
	padding: 10px 0;
	border-bottom: 1px solid #f8fafc;
	align-items: center;
}

.modal-info-row:last-of-type {
	border-bottom: none;
}

.modal-info-label {
	font-weight: 500;
	color: #64748b;
	width: 120px;
	font-size: 0.8rem;
	display: flex;
	align-items: center;
	gap: 6px;
}

.modal-info-label i {
	color: #94a3b8;
	width: 16px;
	font-size: 0.85rem;
}

.modal-info-value {
	flex: 1;
	color: #1e293b;
	font-size: 0.85rem;
	font-weight: 500;
}

.modal-schedule-list {
	margin-top: 20px;
}

.modal-schedule-title {
	font-size: 0.9rem;
	font-weight: 600;
	color: #475569;
	margin-bottom: 12px;
	margin-top: 16px;
	padding-bottom: 8px;
	border-bottom: 1px solid #e2e8f0;
	display: flex;
	align-items: center;
	gap: 6px;
}

.modal-schedule-title i {
	color: #94a3b8;
	font-size: 0.85rem;
}

.schedule-day-group {
	margin-bottom: 8px;
	background: #fff;
	border-radius: 6px;
	overflow: hidden;
	border: 1px solid #e2e8f0;
}

.schedule-day-group.today-schedule {
	border-color: #94a3b8;
	background: #f8fafc;
}

.schedule-day-name {
	font-weight: 600;
	color: #334155;
	font-size: 0.8rem;
	background: #fafbfc;
	padding: 8px 12px;
	display: flex;
	align-items: center;
	gap: 6px;
	border-bottom: 1px solid #e2e8f0;
}

.badge-today {
	background: #64748b;
	color: white;
	padding: 2px 6px;
	border-radius: 3px;
	font-size: 0.65rem;
	font-weight: 600;
	text-transform: uppercase;
	letter-spacing: 0.3px;
	margin-left: auto;
}

.schedule-time-slot {
	background: #ffffff;
	padding: 10px 12px;
	margin: 0;
	border-bottom: 1px solid #f8fafc;
	transition: all 0.15s;
}

.schedule-time-slot:last-child {
	border-bottom: none;
}

.schedule-time-slot:hover {
	background: #fafbfc;
}

.schedule-time-slot.active-schedule {
	background: #fef9ec;
	border-left: 2px solid #f59e0b;
}

.schedule-header {
	display: flex;
	justify-content: space-between;
	align-items: center;
	margin-bottom: 6px;
}

.schedule-time {
	font-weight: 600;
	color: #1e293b;
	font-size: 0.8rem;
}

.schedule-course {
	color: #334155;
	font-size: 0.85rem;
	margin-bottom: 4px;
	font-weight: 600;
}

.schedule-lecturer {
	color: #64748b;
	font-size: 0.75rem;
	margin-bottom: 2px;
}

.schedule-faculty, .schedule-semester {
	color: #94a3b8;
	font-size: 0.7rem;
	margin-bottom: 1px;
}

.badge {
	padding: 2px 6px;
	border-radius: 3px;
	font-size: 0.65rem;
	font-weight: 600;
	text-transform: uppercase;
	letter-spacing: 0.2px;
}

.badge-danger { background: #fee2e2; color: #dc2626; }
.badge-warning { background: #fef3c7; color: #d97706; }
.badge-info { background: #dbeafe; color: #2563eb; }
.badge-success { background: #d1fae5; color: #059669; }
.badge-secondary { background: #f1f5f9; color: #64748b; }

.empty-state {
	text-align: center;
	padding: 60px 20px;
	color: #9ca3af;
}

.empty-state i {
	font-size: 4rem;
	margin-bottom: 15px;
}

/* Loading Indicator */
.loading-overlay {
	position: fixed;
	top: 0;
	left: 0;
	right: 0;
	bottom: 0;
	background: rgba(255,255,255,0.9);
	display: none;
	justify-content: center;
	align-items: center;
	z-index: 10000;
}

.loading-spinner {
	width: 50px;
	height: 50px;
	border: 4px solid #e5e7eb;
	border-top-color: #667eea;
	border-radius: 50%;
	animation: spin 0.8s linear infinite;
}

@keyframes spin {
	to { transform: rotate(360deg); }
}

@keyframes fadeIn {
	from { opacity: 0; }
	to { opacity: 1; }
}

@keyframes slideUp {
	from {
		opacity: 0;
		transform: translate(-50%, -40%);
	}
	to {
		opacity: 1;
		transform: translate(-50%, -50%);
	}
}

/* Responsive */
@media (max-width: 768px) {
	.jadwal-header-pro {
		padding: 16px 20px;
	}
	.header-top {
		flex-direction: column;
		align-items: flex-start;
		gap: 12px;
	}
	.header-right {
		width: 100%;
		flex-direction: column;
		align-items: stretch;
	}
	.filter-bar {
		padding: 12px 15px;
	}
	.filter-row {
		flex-direction: column;
		gap: 10px;
	}
	.filter-form-inline {
		flex-direction: column;
		width: 100%;
		gap: 10px;
	}
	.filter-group-inline {
		width: 100%;
		flex-direction: column;
		align-items: flex-start;
		gap: 6px;
	}
	.filter-group-inline select {
		width: 100%;
	}
	.action-buttons-inline {
		width: 100%;
		justify-content: space-between;
	}
	.btn-action {
		flex: 1;
		justify-content: center;
	}
	.room-grid-wrapper {
		padding: 20px 15px;
	}
	.room-grid {
		grid-template-columns: 1fr;
	}
}

/* Print Styles */
@media print {
	body {
		background: white !important;
	}
	
	.breadcrumb,
	.filter-bar,
	.action-buttons,
	.modal-overlay,
	.jadwal-footer,
	.room-badge,
	.btn-detail {
		display: none !important;
	}
	
	.jadwal-header-pro {
		background: white !important;
		border-bottom: 3px solid #1e40af !important;
		color: #1e293b !important;
		padding: 20px !important;
	}
	
	.header-logo {
		background: white !important;
		border: 2px solid #1e40af !important;
		color: #1e40af !important;
	}
	
	.stat-card {
		border: 1px solid #ddd !important;
		background: white !important;
	}
	
	.room-card {
		page-break-inside: avoid;
		border: 1px solid #ddd !important;
		box-shadow: none !important;
	}
	
	.room-grid {
		display: grid;
		grid-template-columns: repeat(2, 1fr) !important;
		gap: 15px !important;
	}
}
</style>

<!-- Professional Institution Header -->
<div class="jadwal-header-pro">
	<div class="header-content">
		<div class="header-top">
			<div class="header-left">
				<div class="header-title">
					<div class="header-logo">
						<i class="fa fa-university"></i>
					</div>
					<div class="header-title-text">
						<h1>Jadwal Kelas</h1>
						<p>Sistem Informasi Jadwal Perkuliahan</p>
					</div>
				</div>
			</div>
			<div class="header-right">
				<div class="header-datetime">
					<?php
					// Set locale to Indonesian
					$days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
					$months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
					$day_name = $days[date('w')];
					$month_name = $months[date('n') - 1];
					$formatted_date = $day_name . ', ' . date('d') . ' ' . $month_name . ' ' . date('Y');
					?>
					<div class="date"><?= $formatted_date ?></div>
					<div class="time" id="live-clock"><?= date('H:i:s') ?></div>
				</div>
				<a href="<?= site_url() ?>" class="btn-header">
					<i class="fa fa-arrow-left"></i> Kembali
				</a>
				<a href="<?= admin_url() ?>" class="btn-header btn-login">
					<i class="fa fa-lock"></i> Login
				</a>
			</div>
		</div>
		<div class="header-stats">
			<div class="stat-card">
				<div class="stat-number"><?= isset($statistik['total_ruang']) ? $statistik['total_ruang'] : 0 ?></div>
				<div class="stat-label">Total Ruang Kelas</div>
			</div>
			<div class="stat-card">
				<div class="stat-number"><?= isset($statistik['ruang_aktif']) ? $statistik['ruang_aktif'] : 0 ?></div>
				<div class="stat-label">Ruang Aktif</div>
			</div>
			<div class="stat-card">
				<div class="stat-number"><?= isset($statistik['total_dosen']) ? $statistik['total_dosen'] : 0 ?></div>
				<div class="stat-label">Dosen Pengampu</div>
			</div>
			<div class="stat-card">
				<div class="stat-number"><?= isset($statistik['jadwal_aktif']) ? $statistik['jadwal_aktif'] : 0 ?></div>
				<div class="stat-label">Jadwal Aktif</div>
			</div>
		</div>
	</div>
</div>

<!-- Breadcrumb -->
<div class="breadcrumb">
	<div class="breadcrumb-content">
		<a href="<?= site_url() ?>"><i class="fa fa-home"></i> Beranda</a>
		<i class="fa fa-angle-right"></i>
		<span>Jadwal Kelas</span>
	</div>
</div>

<!-- Search & Filter Bar -->
<div class="filter-bar">
	<div class="filter-container">
		<!-- Search Box - Full Width Top -->
		<div class="search-row">
			<div class="search-box">
				<i class="fa fa-search"></i>
				<input type="text" id="search-input" placeholder="Cari ruang kelas, gedung, atau dosen..." onkeyup="searchRooms()">
			</div>
		</div>
		
		<!-- Filter Row - All in One Line -->
		<div class="filter-row">
			<form method="GET" action="<?= site_url('jadwalkelas') ?>" class="filter-form-inline">
				<div class="filter-group-inline">
					<label><i class="fa fa-building"></i> Gedung:</label>
					<select name="gedung" onchange="this.form.submit()">
						<option value="">Semua</option>
						<?php if (!empty($list_gedung)): foreach($list_gedung as $g): ?>
							<option value="<?= $g ?>" <?= ($filter_gedung == $g ? 'selected' : '') ?>>Gedung <?= $g ?></option>
						<?php endforeach; endif; ?>
					</select>
				</div>
				<div class="filter-group-inline">
					<label><i class="fa fa-calendar"></i> Hari:</label>
					<select name="hari" onchange="this.form.submit()">
						<?php 
						$hari_indo_list = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
						foreach($hari_indo_list as $h): 
						?>
							<option value="<?= $h ?>" <?= ($filter_hari == $h ? 'selected' : '') ?>><?= $h ?></option>
						<?php endforeach; ?>
					</select>
				</div>
			</form>
			<div class="action-buttons-inline">
				<button class="btn-action btn-secondary" onclick="window.print()" title="Cetak">
					<i class="fa fa-print"></i>
				</button>
				<button class="btn-action btn-secondary" onclick="exportToExcel()" title="Export Excel">
					<i class="fa fa-file-excel-o"></i>
				</button>
				<button class="btn-action btn-primary" onclick="location.reload()" title="Refresh">
					<i class="fa fa-refresh"></i>
				</button>
			</div>
		</div>
</div>

<!-- Room Grid -->
<div class="room-grid-wrapper">
	<?php if (!empty($jadwal_ruang)): ?>
		<div class="room-grid">
			<?php foreach($jadwal_ruang as $ruang): 
				// Tentukan status
				$jam_sekarang = date('H:i:s');
				$status_class = 'available';
				$status_text = 'Tersedia';
				$is_inactive = false;
				
				if (isset($ruang['status']) && $ruang['status'] == 'tidak_aktif') {
					$is_inactive = true;
					$status_class = 'inactive';
					$status_text = 'tidak_aktif';
				} else if (!empty($ruang['jadwal_sekarang'])) {
					$jadwal = $ruang['jadwal_sekarang'][0];
					if ($jam_sekarang >= $jadwal['jam_mulai'] && $jam_sekarang <= $jadwal['jam_selesai']) {
						$status_class = 'occupied';
						$status_text = 'Sedang Digunakan';
					} else if ($jam_sekarang < $jadwal['jam_mulai']) {
						$status_class = 'upcoming';
						$status_text = 'Akan Digunakan';
					}
				}
			?>
			<div class="room-card <?= $is_inactive ? 'inactive' : '' ?>" onclick="<?= !$is_inactive ? 'showRoomDetail('.$ruang['id'].')' : '' ?>">
				<div class="room-header">
					<div class="room-name">
						<span><i class="fa fa-home"></i> <?= $ruang['nama_ruang'] ?></span>
						<?php if ($is_inactive): ?>
							<i class="fa fa-ban"></i>
						<?php endif; ?>
					</div>
					<div class="room-info">
						<span><i class="fa fa-map-marker"></i> Gedung <?= $ruang['gedung'] ?> - Lt.<?= $ruang['lantai'] ?></span>
						<span><i class="fa fa-users"></i> <?= $ruang['kapasitas'] ?> org</span>
					</div>
				</div>
				<div class="room-body">
					<span class="room-status status-<?= $status_class ?>">
						<?= $status_text ?>
					</span>
					
					<?php if (!empty($ruang['jadwal_sekarang']) && !$is_inactive): ?>
						<div class="schedule-info">
							<?php $j = $ruang['jadwal_sekarang'][0]; ?>
							<div class="schedule-item">
								<i class="fa fa-clock-o"></i>
								<span><strong><?= substr($j['jam_mulai'], 0, 5) ?> - <?= substr($j['jam_selesai'], 0, 5) ?></strong></span>
							</div>
							<div class="schedule-item">
								<i class="fa fa-book"></i>
								<span><?= $j['mata_kuliah'] ?></span>
							</div>
							<div class="schedule-item">
								<i class="fa fa-user"></i>
								<span><?= $j['nama_dosen'] ?></span>
							</div>
						</div>
					<?php elseif (!$is_inactive): ?>
						<div class="schedule-info">
							<div class="schedule-item">
								<i class="fa fa-info-circle"></i>
								<span>Tidak ada jadwal hari ini</span>
							</div>
						</div>
					<?php endif; ?>
				</div>
			</div>
			<?php endforeach; ?>
		</div>
	<?php else: ?>
		<div class="empty-state">
			<i class="fa fa-calendar-times-o"></i>
			<h3>Tidak ada jadwal</h3>
			<p>Tidak ada jadwal untuk filter yang dipilih</p>
		</div>
	<?php endif; ?>
</div>

<!-- Modal Popup -->
<div class="modal-overlay" id="modalOverlay" onclick="closeModal(event)">
	<div class="modal-content" onclick="event.stopPropagation()">
		<div class="modal-header">
			<h2 id="modalTitle">Detail Ruang Kelas</h2>
			<button class="modal-close" onclick="closeModal()">&times;</button>
		</div>
		<div class="modal-body" id="modalBody">
			<div style="text-align:center;padding:40px;">
				<i class="fa fa-spinner fa-spin" style="font-size:2rem;color:#667eea;"></i>
				<p>Memuat data...</p>
			</div>
		</div>
	</div>
</div>

<!-- Loading Indicator -->
<div class="loading-overlay" id="loadingOverlay">
	<div class="loading-spinner"></div>
</div>

<script>
// Show loading on page load
window.addEventListener('load', function() {
	document.getElementById('loadingOverlay').style.display = 'none';
});

// Show loading on form submit
document.addEventListener('DOMContentLoaded', function() {
	const filterForm = document.querySelector('.filter-form');
	if (filterForm) {
		filterForm.addEventListener('submit', function() {
			document.getElementById('loadingOverlay').style.display = 'flex';
		});
	}
});

function showRoomDetail(ruangId) {
	const modal = document.getElementById('modalOverlay');
	const modalBody = document.getElementById('modalBody');
	const modalTitle = document.getElementById('modalTitle');
	
	// Show modal
	modal.style.display = 'block';
	
	// Reset content
	modalBody.innerHTML = '<div style="text-align:center;padding:40px;"><i class="fa fa-spinner fa-spin" style="font-size:2rem;color:#667eea;"></i><p>Memuat data...</p></div>';
	
	// Fetch detail via AJAX
	$.ajax({
		url: '<?= site_url("jadwalkelas/detail") ?>',
		method: 'POST',
		data: { ruang_id: ruangId },
		dataType: 'json',
		timeout: 10000, // 10 second timeout
		success: function(response) {
			console.log('Response:', response); // Debug log
			
			if (response.error) {
				modalBody.innerHTML = '<div style="text-align:center;padding:30px;"><i class="fa fa-exclamation-circle" style="font-size:2.5rem;color:#ef4444;margin-bottom:10px;"></i><p style="color:#ef4444;">'+response.error+'</p></div>';
				return;
			}
			
			if (!response.ruang) {
				modalBody.innerHTML = '<div style="text-align:center;padding:30px;"><p style="color:#ef4444;">Data ruang tidak ditemukan</p></div>';
				return;
			}
			
			const ruang = response.ruang;
			const jadwalData = response.jadwal || {};
			const jadwalList = jadwalData.jadwal || [];
			const hariSekarang = jadwalData.hari_sekarang || '';
			
			modalTitle.textContent = (jadwalData.kode_ruang || '') + ' - ' + (jadwalData.nama_ruang || 'Detail Ruang');
			
			let html = '<div class="modal-info-row">';
			html += '<div class="modal-info-label"><i class="fa fa-building"></i> Gedung</div>';
			html += '<div class="modal-info-value">Gedung '+(jadwalData.gedung || '-')+' - Lantai '+(jadwalData.lantai || '-')+'</div>';
			html += '</div>';
			
			html += '<div class="modal-info-row">';
			html += '<div class="modal-info-label"><i class="fa fa-users"></i> Kapasitas</div>';
			html += '<div class="modal-info-value">'+(jadwalData.kapasitas || '0')+' orang</div>';
			html += '</div>';
			
			html += '<div class="modal-info-row">';
			html += '<div class="modal-info-label"><i class="fa fa-check-circle"></i> Status Ruang</div>';
			html += '<div class="modal-info-value">'+(jadwalData.status == 'aktif' ? '<span style="color:#10b981;font-weight:600;">Aktif</span>' : '<span style="color:#6b7280;">Tidak Aktif</span>')+'</div>';
			html += '</div>';
			
			// Jadwal section
			if (jadwalList && jadwalList.length > 0) {
				html += '<div class="modal-schedule-list">';
				html += '<div class="modal-schedule-title"><i class="fa fa-calendar"></i> Jadwal Lengkap</div>';
				
				// Group by day (Indonesian)
				const groupedByDay = {};
				jadwalList.forEach(j => {
					if (!groupedByDay[j.hari]) {
						groupedByDay[j.hari] = [];
					}
					groupedByDay[j.hari].push(j);
				});
				
				const hariOrder = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
				
				hariOrder.forEach((hari) => {
					if (groupedByDay[hari]) {
						const isToday = (hari === hariSekarang);
						html += '<div class="schedule-day-group'+(isToday ? ' today-schedule' : '')+'">';
						html += '<div class="schedule-day-name">';
						html += '<i class="fa fa-calendar-o"></i> '+hari;
						if (isToday) html += ' <span class="badge-today">Hari Ini</span>';
						html += '</div>';
						
						groupedByDay[hari].forEach(j => {
							const statusBadge = j.badge_class || 'secondary';
							const statusText = j.badge_text || 'Terjadwal';
							
							html += '<div class="schedule-time-slot'+(j.is_today ? ' active-schedule' : '')+'">';
							html += '<div class="schedule-header">';
							html += '<div class="schedule-time"><i class="fa fa-clock-o"></i> '+j.jam_mulai.substr(0,5)+' - '+j.jam_selesai.substr(0,5)+'</div>';
							html += '<span class="badge badge-'+statusBadge+'">'+statusText+'</span>';
							html += '</div>';
							html += '<div class="schedule-course"><i class="fa fa-book"></i> <strong>'+j.mata_kuliah+'</strong></div>';
							html += '<div class="schedule-lecturer"><i class="fa fa-user"></i> '+j.nama_dosen+'</div>';
							if (j.fakultas) {
								html += '<div class="schedule-faculty"><i class="fa fa-university"></i> '+j.fakultas+'</div>';
							}
							if (j.semester) {
								html += '<div class="schedule-semester"><i class="fa fa-graduation-cap"></i> Semester '+j.semester+'</div>';
							}
							html += '</div>';
						});
						
						html += '</div>';
					}
				});
				
				html += '</div>';
			} else {
				html += '<div style="text-align:center;padding:40px;color:#9ca3af;">';
				html += '<i class="fa fa-calendar-times-o" style="font-size:3rem;margin-bottom:15px;opacity:0.5;"></i>';
				html += '<p style="font-size:1.1rem;margin-bottom:5px;">Tidak ada jadwal</p>';
				html += '<p style="font-size:0.9rem;">Ruang ini belum memiliki jadwal perkuliahan</p>';
				html += '</div>';
			}
			
			modalBody.innerHTML = html;
		},
		error: function(xhr, status, error) {
			console.error('AJAX Error:', status, error, xhr.responseText); // Debug log
			let errorMsg = 'Gagal memuat data.';
			if (status === 'timeout') {
				errorMsg = 'Request timeout. Silakan coba lagi.';
			} else if (xhr.status === 404) {
				errorMsg = 'Endpoint tidak ditemukan (404).';
			} else if (xhr.status === 500) {
				errorMsg = 'Server error (500).';
			}
			modalBody.innerHTML = '<div style="text-align:center;padding:30px;"><i class="fa fa-exclamation-triangle" style="font-size:2.5rem;color:#f59e0b;margin-bottom:10px;"></i><p style="color:#ef4444;">'+errorMsg+'</p><p style="color:#6b7280;font-size:0.85rem;">'+error+'</p></div>';
		}
	});
}

function closeModal(event) {
	if (!event || event.target.id === 'modalOverlay') {
		document.getElementById('modalOverlay').style.display = 'none';
	}
}

// Close modal with ESC key
document.addEventListener('keydown', function(e) {
	if (e.key === 'Escape') {
		closeModal();
	}
});

// Live Clock
function updateClock() {
	const now = new Date();
	const hours = String(now.getHours()).padStart(2, '0');
	const minutes = String(now.getMinutes()).padStart(2, '0');
	const seconds = String(now.getSeconds()).padStart(2, '0');
	const timeString = hours + ':' + minutes + ':' + seconds;
	
	const clockElement = document.getElementById('live-clock');
	if (clockElement) {
		clockElement.textContent = timeString;
	}
}

// Update clock every second
setInterval(updateClock, 1000);

// Search Rooms
function searchRooms() {
	const input = document.getElementById('search-input');
	const filter = input.value.toUpperCase();
	const cards = document.getElementsByClassName('room-card');
	
	let visibleCount = 0;
	
	for (let i = 0; i < cards.length; i++) {
		const card = cards[i];
		const txtValue = card.textContent || card.innerText;
		
		if (txtValue.toUpperCase().indexOf(filter) > -1) {
			card.style.display = '';
			visibleCount++;
		} else {
			card.style.display = 'none';
		}
	}
	
	// Show no results message if needed
	const grid = document.querySelector('.room-grid');
	let noResultsMsg = document.getElementById('no-results-message');
	
	if (visibleCount === 0 && filter !== '') {
		if (!noResultsMsg) {
			noResultsMsg = document.createElement('div');
			noResultsMsg.id = 'no-results-message';
			noResultsMsg.style.cssText = 'grid-column: 1/-1; text-align: center; padding: 60px 20px; color: #94a3b8;';
			noResultsMsg.innerHTML = '<i class="fa fa-search" style="font-size: 3rem; margin-bottom: 16px; opacity: 0.5;"></i><p style="font-size: 1.2rem; margin-bottom: 8px; font-weight: 600;">Tidak ditemukan</p><p>Tidak ada ruang kelas yang cocok dengan pencarian "' + filter + '"</p>';
			grid.appendChild(noResultsMsg);
		}
	} else if (noResultsMsg) {
		noResultsMsg.remove();
	}
}

// Export to Excel
function exportToExcel() {
	const filename = 'Jadwal_Kelas_' + new Date().toISOString().slice(0,10) + '.xls';
	
	let table = '<table border="1">';
	table += '<thead><tr><th>No</th><th>Ruang</th><th>Gedung</th><th>Lantai</th><th>Kapasitas</th><th>Status</th><th>Jadwal Hari Ini</th></tr></thead>';
	table += '<tbody>';
	
	const cards = document.querySelectorAll('.room-card:not([style*="display: none"])');
	let no = 1;
	
	cards.forEach(function(card) {
		const roomName = card.querySelector('.room-title') ? card.querySelector('.room-title').textContent.trim() : '-';
		const roomInfo = card.querySelector('.room-info') ? card.querySelector('.room-info').textContent.trim() : '-';
		const status = card.querySelector('.room-status') ? card.querySelector('.room-status').textContent.trim() : '-';
		const schedule = card.querySelector('.schedule-item') ? card.querySelector('.schedule-item').textContent.trim() : 'Tidak ada jadwal';
		
		table += '<tr>';
		table += '<td>' + no + '</td>';
		table += '<td>' + roomName + '</td>';
		table += '<td>' + roomInfo + '</td>';
		table += '<td>-</td>';
		table += '<td>-</td>';
		table += '<td>' + status + '</td>';
		table += '<td>' + schedule + '</td>';
		table += '</tr>';
		no++;
	});
	
	table += '</tbody></table>';
	
	const blob = new Blob([table], {type: 'application/vnd.ms-excel'});
	const link = document.createElement('a');
	link.href = URL.createObjectURL(blob);
	link.download = filename;
	link.click();
}
</script>

<!-- Professional Footer -->
<div class="jadwal-footer">
	<div class="footer-content">
		<div class="footer-section">
			<h3>Sistem Informasi Jadwal Kelas</h3>
			<p>Sistem manajemen jadwal perkuliahan terpadu yang memudahkan civitas akademika dalam mengakses informasi jadwal ruang kelas secara real-time.</p>
			<p><i class="fa fa-phone"></i> +62 XXX XXXX XXXX<br>
			   <i class="fa fa-envelope"></i> info@institution.ac.id</p>
		</div>
		<div class="footer-section">
			<h3>Menu</h3>
			<ul class="footer-links">
				<li><a href="<?= site_url() ?>"><i class="fa fa-home"></i> Beranda</a></li>
				<li><a href="<?= site_url('jadwalkelas') ?>"><i class="fa fa-calendar"></i> Jadwal Kelas</a></li>
				<li><a href="<?= admin_url() ?>"><i class="fa fa-lock"></i> Admin</a></li>
			</ul>
		</div>
		<div class="footer-section">
			<h3>Informasi</h3>
			<ul class="footer-links">
				<li><a href="#"><i class="fa fa-info-circle"></i> Tentang Sistem</a></li>
				<li><a href="#"><i class="fa fa-question-circle"></i> Bantuan</a></li>
				<li><a href="#"><i class="fa fa-book"></i> Panduan</a></li>
			</ul>
		</div>
	</div>
	<div class="footer-bottom">
		&copy; <?= date('Y') ?> Sistem Informasi Jadwal Kelas. All rights reserved.
	</div>
</div>
