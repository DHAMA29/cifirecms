<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php $this->load->view('backend/dashboard'); ?>

<div class="content-wrapper">
	<div class="page-header">
		<div class="row">
			<div class="col">
				<h3 class="page-title">Kelola Ruang Kelas</h3>
				<ul class="breadcrumb">
					<li class="breadcrumb-item"><a href="<?=admin_url();?>">Dashboard</a></li>
					<li class="breadcrumb-item active">Ruang Kelas</li>
				</ul>
			</div>
		</div>
	</div>

	<!-- Statistics Cards -->
	<div class="row">
		<div class="col-md-3 col-sm-6">
			<div class="card card-box widget-box-one">
				<div class="body">
					<div class="icon"><i class="cificon licon-home"></i></div>
					<div class="content">
						<h6>Total Ruang</h6>
						<h3><?= $stats['total_ruang']; ?></h3>
					</div>
				</div>
			</div>
		</div>
		<div class="col-md-3 col-sm-6">
			<div class="card card-box widget-box-one">
				<div class="body">
					<div class="icon"><i class="cificon licon-check-circle"></i></div>
					<div class="content">
						<h6>Ruang Aktif</h6>
						<h3><?= $stats['ruang_aktif']; ?></h3>
					</div>
				</div>
			</div>
		</div>
		<div class="col-md-3 col-sm-6">
			<div class="card card-box widget-box-one">
				<div class="body">
					<div class="icon"><i class="cificon licon-calendar"></i></div>
					<div class="content">
						<h6>Total Jadwal</h6>
						<h3><?= $stats['jadwal_aktif']; ?></h3>
					</div>
				</div>
			</div>
		</div>
		<div class="col-md-3 col-sm-6">
			<div class="card card-box widget-box-one">
				<div class="body">
					<div class="icon"><i class="cificon licon-users"></i></div>
					<div class="content">
						<h6>Dosen Aktif</h6>
						<h3><?= $stats['dosen_aktif']; ?></h3>
					</div>
				</div>
			</div>
		</div>
	</div>

	<div class="row">
		<div class="col-lg-12">
			<div class="card">
				<div class="card-header">
					<div class="row">
						<div class="col-8">
							<h5 class="card-title mb-0"><i class="cificon licon-list"></i> Daftar Ruang Kelas</h5>
						</div>
						<div class="col-4 text-right">
							<a href="<?=admin_url('ruangkelas/add_ruang');?>" class="btn btn-sm btn-primary">
								<i class="cificon licon-plus"></i> Tambah Ruang
							</a>
							<a href="<?=admin_url('ruangkelas/dosen');?>" class="btn btn-sm btn-info">
								<i class="cificon licon-users"></i> Dosen
							</a>
							<a href="<?=admin_url('ruangkelas/jadwal');?>" class="btn btn-sm btn-success">
								<i class="cificon licon-calendar"></i> Jadwal
							</a>
						</div>
					</div>
				</div>
				<div class="card-body">
					<div class="table-responsive">
						<table id="datatable" class="table table-striped table-bordered">
							<thead>
								<tr>
									<th width="50" class="text-center"><input type="checkbox" id="check_all"></th>
									<th width="50">#</th>
									<th>Kode Ruang</th>
									<th>Nama Ruang</th>
									<th>Gedung</th>
									<th>Kapasitas</th>
									<th>Status</th>
									<th width="100" class="text-center">Aksi</th>
								</tr>
							</thead>
							<tbody></tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<script>
$(document).ready(function() {
	var table = $('#datatable').DataTable({
		processing: true,
		serverSide: true,
		ajax: {
			url: admin_url + 'ruangkelas',
			type: 'POST',
			data: function(d) {
				d.<?=$this->CI->security->get_csrf_token_name();?> = csrfToken;
			}
		},
		columns: [
			{ data: 0, orderable: false },
			{ data: 1 },
			{ data: 2 },
			{ data: 3 },
			{ data: 4 },
			{ data: 5 },
			{ data: 6 },
			{ data: 7, orderable: false }
		],
		order: [[1, 'desc']],
		language: {
			url: datatable_lang
		}
	});

	// Check all
	$('#check_all').on('click', function() {
		$('.row_data').prop('checked', this.checked);
	});

	// Delete single
	$('#datatable').on('click', '.delete_single', function() {
		var id = $(this).data('pk');
		
		Swal.fire({
			title: 'Hapus Data?',
			text: "Data yang dihapus tidak dapat dikembalikan!",
			icon: 'warning',
			showCancelButton: true,
			confirmButtonColor: '#3085d6',
			cancelButtonColor: '#d33',
			confirmButtonText: 'Ya, Hapus!',
			cancelButtonText: 'Batal'
		}).then((result) => {
			if (result.value) {
				$.ajax({
					url: admin_url + 'ruangkelas',
					type: 'POST',
					data: {
						act: 'delete',
						data_id: id,
						<?=$this->CI->security->get_csrf_token_name();?>: csrfToken
					},
					dataType: 'json',
					success: function(response) {
						if (response.status == 'success') {
							table.ajax.reload();
							Swal.fire('Terhapus!', 'Data berhasil dihapus.', 'success');
						} else {
							Swal.fire('Gagal!', response.message, 'error');
						}
					}
				});
			}
		});
	});
});
</script>
