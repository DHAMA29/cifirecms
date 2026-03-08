<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<style>
/* Hero Banner */
.hero-banner {
	background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
	padding: 80px 0 60px;
	margin: -20px 0 0;
	color: white;
	text-align: center;
}
.hero-banner h1 {
	font-size: 2.8rem;
	font-weight: 700;
	margin-bottom: 15px;
	text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
}
.hero-banner p {
	font-size: 1.2rem;
	opacity: 0.95;
}

/* Main Container */
.main-content {
	padding: 40px 0;
	background: #f7fafc;
}

/* Statistik Cards */
.stats-grid {
	display: grid;
	grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
	gap: 25px;
	margin-bottom: 40px;
}
.stat-card {
	background: white;
	padding: 30px;
	border-radius: 15px;
	box-shadow: 0 4px 15px rgba(0,0,0,0.08);
	text-align: center;
	transition: all 0.3s ease;
	border-top: 4px solid #667eea;
}
.stat-card:hover {
	transform: translateY(-8px);
	box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}
.stat-icon {
	font-size: 3rem;
	color: #667eea;
	margin-bottom: 15px;
}
.stat-number {
	font-size: 3rem;
	font-weight: 700;
	color: #2d3748;
	margin: 10px 0;
}
.stat-label {
	color: #718096;
	font-size: 1rem;
}

/* Jadwal Section */
.jadwal-section {
	background: white;
	padding: 40px;
	border-radius: 15px;
	box-shadow: 0 2px 15px rgba(0,0,0,0.08);
}
.jadwal-header {
	display: flex;
	justify-content: space-between;
	align-items: center;
	margin-bottom: 30px;
	padding-bottom: 20px;
	border-bottom: 3px solid #e2e8f0;
}
.jadwal-title {
	font-size: 2rem;
	font-weight: 700;
	color: #2d3748;
}
.jadwal-date {
	font-size: 1.1rem;
	color: #667eea;
	font-weight: 600;
}

/* Jadwal Grid */
.jadwal-grid {
	display: grid;
	grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
	gap: 25px;
}
.jadwal-card {
	background: white;
	border: 2px solid #e2e8f0;
	border-radius: 12px;
	padding: 25px;
	transition: all 0.3s ease;
	position: relative;
	overflow: hidden;
}
.jadwal-card::before {
	content: '';
	position: absolute;
	top: 0;
	left: 0;
	width: 5px;
	height: 100%;
	background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}
.jadwal-card:hover {
	transform: translateY(-5px);
	box-shadow: 0 10px 25px rgba(0,0,0,0.15);
	border-color: #667eea;
}
.jadwal-card-header {
	display: flex;
	justify-content: space-between;
	align-items: center;
	margin-bottom: 15px;
}
.jadwal-ruang {
	font-size: 1.4rem;
	font-weight: 700;
	color: #2d3748;
}
.jadwal-status {
	padding: 6px 14px;
	border-radius: 20px;
	font-size: 0.8rem;
	font-weight: 700;
	text-transform: uppercase;
	letter-spacing: 0.5px;
}
.status-tersedia { background: linear-gradient(135deg, #48bb78 0%, #38a169 100%); color: white; }
.status-terpakai { background: linear-gradient(135deg, #f56565 0%, #e53e3e 100%); color: white; }
.status-upcoming { background: linear-gradient(135deg, #ed8936 0%, #dd6b20 100%); color: white; }
.jadwal-info {
	background: #f7fafc;
	padding: 15px;
	border-radius: 8px;
	margin-top: 15px;
}
.info-row {
	display: flex;
	align-items: center;
	gap: 12px;
	padding: 8px 0;
	color: #4a5568;
	font-size: 0.95rem;
}
.info-row i {
	color: #667eea;
	font-size: 1.1rem;
	min-width: 20px;
}
.info-row strong {
	color: #2d3748;
}
.jadwal-time {
	font-weight: 700;
	color: #667eea;
	font-size: 1.1rem;
}

/* Empty State */
.empty-state {
	text-align: center;
	padding: 60px;
	background: white;
	border-radius: 15px;
	border: 2px dashed #cbd5e0;
}
.empty-state i {
	font-size: 5rem;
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

/* Button */
.btn-primary-custom {
	background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
	color: white;
	padding: 15px 40px;
	border-radius: 30px;
	font-weight: 600;
	font-size: 1.1rem;
	border: none;
	box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
	transition: all 0.3s ease;
	text-decoration: none;
	display: inline-block;
	margin-top: 30px;
}
.btn-primary-custom:hover {
	transform: scale(1.05);
	box-shadow: 0 6px 20px rgba(102, 126, 234, 0.5);
	color: white;
	text-decoration: none;
}

/* Responsive */
@media (max-width: 768px) {
	.hero-banner h1 { font-size: 2rem; }
	.stats-grid { grid-template-columns: 1fr; }
	.jadwal-grid { grid-template-columns: 1fr; }
	.jadwal-header { flex-direction: column; align-items: flex-start; gap: 10px; }
}
</style>

<!-- Hero Banner -->
<div class="hero-banner">
	<div class="container">
		<h1><i class="cificon licon-calendar"></i> Sistem Jadwal Kelas Universitas</h1>
		<p>Informasi Jadwal dan Ketersediaan Ruang Kelas Real-Time</p>
	</div>
</div>

<!-- Main Content -->
<div class="main-content">
	<div class="container">
		<!-- Statistik -->
		<div class="stats-grid">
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
				<div class="stat-label">Jadwal Hari Ini</div>
			</div>
		</div>

		<!-- Jadwal Hari Ini -->
		<div class="jadwal-section">
			<div class="jadwal-header">
				<div class="jadwal-title">
					<i class="cificon licon-calendar"></i> Jadwal Kelas Hari Ini
				</div>
				<div class="jadwal-date">
					<?= isset($hari_ini) ? $hari_ini : date('l') ?>, <?= date('d F Y') ?>
				</div>
			</div>

			<?php if (!empty($jadwal_hari_ini) && is_array($jadwal_hari_ini)): ?>
				<div class="jadwal-grid">
					<?php foreach($jadwal_hari_ini as $jadwal): 
						// Hitung status
						$jam_sekarang = date('H:i:s');
						$status = 'upcoming';
						$status_text = 'Akan Datang';
						
						if ($jam_sekarang >= $jadwal['jam_mulai'] && $jam_sekarang <= $jadwal['jam_selesai']) {
							$status = 'terpakai';
							$status_text = 'Sedang Digunakan';
						} elseif ($jam_sekarang > $jadwal['jam_selesai']) {
							$status = 'tersedia';
							$status_text = 'Selesai';
						}
					?>
					<div class="col-md-6">
						<div class="jadwal-card">
							<div class="jadwal-header">
								<div class="jadwal-ruang">
									<i class="cificon licon-home"></i> <?=$jadwal['nama_ruang']?>
								</div>
								<span class="jadwal-status status-<?=$status?>"><?=$status_text?></span>
							</div>
							<div class="jadwal-info">
								<div><i class="cificon licon-user"></i> <?=$jadwal['nama_dosen']?></div>
								<div><i class="cificon licon-book"></i> <?=$jadwal['mata_kuliah']?></div>
								<div class="jadwal-time">
									<i class="cificon licon-clock"></i> <?=date('H:i', strtotime($jadwal['jam_mulai']))?> - <?=date('H:i', strtotime($jadwal['jam_selesai']))?>
								</div>
								<div><i class="cificon licon-map-pin"></i> <?=$jadwal['gedung']?></div>
							</div>
						</div>
					</div>
					<?php endforeach; ?>
				<?php else: ?>
					<div class="col-12">
						<div class="alert alert-info text-center" style="color: #2d3748;">
							<i class="cificon licon-info"></i> Tidak ada jadwal untuk hari ini
						</div>
					</div>
				<?php endif; ?>
			</div>
			
			<div class="row mt-3">
				<div class="col-12 text-center">
					<a href="<?=site_url('jadwalkelas')?>" class="btn btn-light btn-lg">
						<i class="cificon licon-eye"></i> Lihat Semua Jadwal
					</a>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- left content -->
<div class="col-lg-8 col-md-12 clearfix mb-5 left-content">

	<!-- headline -->
	<div id="headlines" class="carousel slide headlines mb-4" data-ride="carousel">
		<div class="carousel-inner">
			<?php
				$i = 0;
				$headlines = $this->CI->index_model->get_headline();
				foreach ($headlines as $res_headline):
					$i++;
					$active = ($i == 1 ? 'active' : '');
			?>
			<div class="carousel-item <?=$active;?>">
				<a href="<?=post_url($res_headline['post_seotitle']);?>" class="img-href"><img src="<?=post_images($res_headline['picture'],'medium',TRUE)?>" class="d-block w-100" alt="<?=$res_headline['post_title']?>"></a>
				
				<div class="carousel-caption d-md-block">
					<div class="tagcloud">
						<a href="#" rel="tag" class="bg-red"><?=$res_headline['category_title'];?></a> &nbsp;
					</div>
					<h5 class="clearfix mb-1"><?=$res_headline['post_title'];?></h5>
					
					<ul class="entry-meta clearfix mb-2">
						<li><i class="cificon licon-calendar"></i> <?=ci_date($res_headline['datepost'], 'l, d F Y');?></li>
					</ul>

				</div>
			</div>
			<?php endforeach ?>
		</div>
		<a class="carousel-control-prev" href="#headlines" role="button" data-slide="prev"><span class="carousel-control-prev-icon" aria-hidden="true"></span><span class="sr-only">Previous</span></a>
		<a class="carousel-control-next" href="#headlines" role="button" data-slide="next"><span class="carousel-control-next-icon" aria-hidden="true"></span><span class="sr-only">Next</span></a>
	</div>
	<!--/ headline -->

	<?php
		$homePost1 = $this->CI->index_model->get_category_by('id', 2, 'row');
	?>
	<div class="box-content-1 mb-2">
		<div class="post-head">
			<h4><i class="cificon licon-bookmark text-muted mr-1"></i> <?=$homePost1['title'];?></h4>
		</div>
		<div class="post-inner clearfix">
			<div class="row">
				<?php
					$res_post1a = $this->CI->index_model->get_post_lmit_by_category($homePost1['id'], [1])->row_array();
				?>
				<div class="col-md-6 box-left">
					<div class="image-warper">
						<a href="<?=post_url($res_post1a['post_seotitle'])?>" title="<?=$res_post1a['post_title'];?>">
							<img class="image_fade" alt="<?=$res_post1a['post_title'];?>" src="<?=post_images($res_post1a['picture'], 'medium', TRUE);?>">
						</a>
					</div>
					<div class="post-info-1">
						<h5>
							<a href="<?=post_url($res_post1a['post_seotitle'])?>" title="<?=$res_post1a['post_title'];?>"><?=$res_post1a['post_title'];?></a>
						</h5>
					</div>
					<!-- meta -->
					<ul class="entry-meta clearfix">
						<li><i class="cificon licon-calendar"></i> <?=ci_date($res_post1a['datepost'].$res_post1a['timepost'], 'l, d F Y');?></li>
						<li><i class="cificon licon-folder"></i> <a href="<?=site_url('category/'.$res_post1a['category_seotitle']);?>"><?=$res_post1a['category_title'];?></a></li>
					</ul>
					<!--/ meta -->
					<div class="box-content">
						<p><?=cut($res_post1a['content'], 90);?>...</p>
					</div>
				</div>
				<div class="col-md-6 box-right">
					<?php
						$post1b = $this->CI->index_model->get_post_lmit_by_category($homePost1['id'], [4,1]);
						foreach ($post1b->result_array() as $res_post1b):
					?>
					<div class="post-lists">
						<div class="media">
							<div class="image-warper">
								<a href="<?=post_url($res_post1b['post_seotitle']);?>" title="<?=$res_post1b['post_title'];?>">
									<img alt="<?=$res_post1b['post_title'];?>" src="<?=post_images($res_post1b['picture'], 'thumb', TRUE);?>">
								</a>
							</div>
							<div class="media-body post-info-2">
								<h5>
									<a href="<?=post_url($res_post1b['post_seotitle']);?>" title="<?=$res_post1b['post_title'];?>"><?=$res_post1b['post_title'];?></a>
								</h5>
							<!-- meta -->
							<ul class="entry-meta clearfix">
								<li><i class="cificon licon-calendar"></i> <?=ci_date($res_post1b['datepost'].$res_post1b['timepost'], 'd M Y');?></li>
								<li><i class="cificon licon-folder"></i> <a href="<?=site_url('category/'.$res_post1b['category_seotitle']);?>"><?=$res_post1b['category_title'];?></a></li>
							</ul>
							<!--/ meta -->
							</div>
						</div>
					</div>
					<?php endforeach ?>
				</div>
			</div>
		</div>
	</div>

	<div class="box-content-2">
		<div class="row">
			<?php
				$homePost2 = $this->CI->index_model->get_category_by('id', 3, 'row');
			?>
			<div class="col-md-6">
				<div class="post-head mt-2">
					<h4>
						<i class="cificon licon-bookmark text-muted mr-1"></i> <?=$homePost2['title'];?>
					</h4>
				</div>
				<div class="post-inner clearfix">
					<div class="mb-3">
						<?php
							$res_post2a = $this->CI->index_model->get_post_lmit_by_category($homePost2['id'], [1])->row_array();
						?>
						<div class="box-left">
							<div class="image-warper">
								<a href="<?=post_url($res_post2a['post_seotitle'])?>" title="<?=$res_post2a['post_title'];?>">
									<img class="image_fade" alt="<?=$res_post2a['post_title'];?>" src="<?=post_images($res_post2a['picture'], 'medium', TRUE);?>">
								</a>
							</div>
							<div class="post-info-1">
								<h5>
									<a href="<?=post_url($res_post2a['post_seotitle'])?>" title="<?=$res_post2a['post_title'];?>"><?=$res_post2a['post_title'];?></a>
								</h5>
							</div>
							<!-- meta -->
							<ul class="entry-meta clearfix">
								<li><i class="cificon licon-calendar"></i> <?=ci_date($res_post2a['datepost'].$res_post2a['timepost'], 'l, d F Y');?></li>
								<li><i class="cificon licon-folder"></i> <a href="<?=site_url('category/'.$res_post2a['category_seotitle']);?>"><?=$res_post2a['category_title'];?></a></li>
							</ul>
							<!--/ meta -->
						</div>
					</div>

					<div class="row">
						<?php
							$post2b = $this->CI->index_model->get_post_lmit_by_category($homePost2['id'], [2,1]);
							foreach ($post2b->result_array() as $res_post2b):
						?>
						<div class="post-lists">
							<div class="col-sm-12">
								<div class="media">
									<div class="media-body post-info-2">
										<h5>
											<a href="<?=post_url($res_post2b['post_seotitle']);?>" title="<?=$res_post2b['post_title'];?>"><?=$res_post2b['post_title'];?></a>
										</h5>
										<ul class="entry-meta clearfix">
											<li><i class="cificon licon-calendar"></i> <?=ci_date($res_post2b['datepost'].$res_post2b['timepost'], 'l, d F Y');?></li>
											<li><i class="cificon licon-folder"></i> <a href="<?=site_url('category/'.$res_post2b['category_seotitle']);?>"><?=$res_post2b['category_title'];?></a></li>
										</ul>
									</div>
								</div>
							</div>
						</div>
						<?php endforeach ?>
					</div>
				</div>
			</div>

			<?php
				$homePost3 = $this->CI->index_model->get_category_by('id', 4, 'row');
			?>
			<div class="col-md-6">
				<div class="post-head mt-2">
					<h4>
						<i class="cificon licon-bookmark text-muted mr-1"></i> <?=$homePost3['title'];?>
					</h4>
				</div>
				<div class="post-inner clearfix">
					<div class="mb-3">
						<?php
							$res_post3a = $this->CI->index_model->get_post_lmit_by_category($homePost3['id'], [1])->row_array();
						?>
						<div class="box-left">
							<div class="image-warper">
								<a href="<?=post_url($res_post3a['post_seotitle'])?>" title="<?=$res_post3a['post_title'];?>">
									<img class="image_fade" alt="<?=$res_post3a['post_title'];?>" src="<?=post_images($res_post3a['picture'], 'medium', TRUE);?>">
								</a>
							</div>
							<div class="post-info-1">
								<h5>
									<a href="<?=post_url($res_post3a['post_seotitle'])?>" title="<?=$res_post3a['post_title'];?>"><?=$res_post3a['post_title'];?></a>
								</h5>
							</div>
							<ul class="entry-meta clearfix">
								<li><i class="cificon licon-calendar"></i> <?=ci_date($res_post3a['datepost'].$res_post3a['timepost'], 'l, d F Y');?></li>
								<li><i class="cificon licon-folder"></i> <a href="<?=site_url('category/'.$res_post3a['category_seotitle']);?>"><?=$res_post3a['category_title'];?></a></li>
							</ul>
						</div>
					</div>
					
					<div class="row">
						<?php
							$post3b = $this->CI->index_model->get_post_lmit_by_category($homePost3['id'], [2,1]);
							foreach ($post3b->result_array() as $res_post3b):
						?>
						<div class="post-lists">
							<div class="col-sm-12">
								<div class="media">
									<div class="media-body post-info-2">
										<h5>
											<a href="<?=post_url($res_post3b['post_seotitle']);?>" title="<?=$res_post3b['post_title'];?>"><?=$res_post3b['post_title'];?></a>
										</h5>
										<ul class="entry-meta clearfix">
											<li><i class="cificon licon-calendar"></i> <?=ci_date($res_post3b['datepost'].$res_post3b['timepost'], 'l, d F Y');?></li>
											<li><i class="cificon licon-folder"></i> <a href="<?=site_url('category/'.$res_post3b['category_seotitle']);?>"><?=$res_post3b['category_title'];?></a></li>
										</ul>
									</div>
								</div>
							</div>
						</div>
						<?php endforeach ?>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<!--/ left content -->

<!-- sidebar -->
<div class="col-lg-4 col-md-12 clearfix mb-5 sidebar">
	<?php $this->CI->_layout('sidebar'); ?>
</div>
<!--/ sidebar -->
