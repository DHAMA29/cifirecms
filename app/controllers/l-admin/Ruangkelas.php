<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ruangkelas extends Backend_Controller {
	
	public $mod = 'ruangkelas';

	public function __construct() 
	{
		parent::__construct();
		$this->load->model('mod/ruangkelas_model', 'Model');
		$this->meta_title('Kelola Ruang Kelas');
	}

	// ========================================
	// RUANG KELAS SECTION
	// ========================================

	public function index()
	{
		$this->meta_title('Daftar Ruang Kelas');

		if ( $this->role->i('read') ) 
		{
			if ( $this->input->is_ajax_request() ) 
			{
				if ($this->input->post('act') == 'delete')
				{
					return $this->_delete_ruang();
				}
				else
				{
					$data = array();

					foreach ($this->Model->datatable_ruang('_all_ruang', 'data') as $val) 
					{
						$row = [];

						$row[] = '<div class="text-center"><input type="checkbox" class="row_data" value="'. encrypt($val['id']) .'"></div>';
						$row[] = $val['id'];
						$row[] = '<strong>'.$val['kode_ruang'].'</strong>';
						$row[] = $val['nama_ruang'];
						$row[] = '<span class="badge badge-primary">Gedung '.$val['gedung'].'</span>';
						$row[] = $val['kapasitas'].' Orang';
						$row[] = ($val['status'] == 'aktif' ? '<span class="badge badge-success">Aktif</span>' : '<span class="badge badge-secondary">Tidak Aktif</span>');
						$row[] = '<div class="text-center"><div class="btn-group">
								<a href="'.admin_url($this->mod.'/edit_ruang/'.$val['id']).'" class="btn btn-xs btn-white" data-toggle="tooltip" data-placement="top" data-title="Edit"><i class="cificon licon-edit"></i></a>
								<button type="button" class="btn btn-xs btn-white delete_single" data-toggle="tooltip" data-placement="top" data-title="Hapus" data-pk="'. encrypt($val['id']) .'"><i class="cificon licon-trash-2"></i></button>
								</div></div>';

						$data[] = $row;
					}

					$output = [
						'draw'            => $this->input->post('draw'),
						'recordsTotal'    => $this->Model->datatable_ruang('_all_ruang', 'count'),
						'recordsFiltered' => $this->Model->datatable_ruang('_all_ruang', 'count'),
						'data'            => $data,
					];

					echo json_encode($output);
					return;
				}
			}

			$this->vars['stats'] = $this->Model->get_statistik();
			$this->render_view('index');
		}
		else
		{
			redirect(admin_url('logout'));
		}
	}

	public function add_ruang()
	{
		$this->meta_title('Tambah Ruang Kelas');

		if ( $this->role->i('create') )
		{
			if ( $this->input->post() )
			{
				$this->form_validation->set_rules('kode_ruang', 'Kode Ruang', 'required|is_unique[tb_ruang_kelas.kode_ruang]');
				$this->form_validation->set_rules('nama_ruang', 'Nama Ruang', 'required');
				$this->form_validation->set_rules('gedung', 'Gedung', 'required');
				$this->form_validation->set_rules('kapasitas', 'Kapasitas', 'required|numeric');

				if ( $this->form_validation->run() == TRUE )
				{
					$data = [
						'kode_ruang'  => $this->input->post('kode_ruang'),
						'nama_ruang'  => $this->input->post('nama_ruang'),
						'gedung'      => $this->input->post('gedung'),
						'lantai'      => $this->input->post('lantai'),
						'kapasitas'   => $this->input->post('kapasitas'),
						'fasilitas'   => $this->input->post('fasilitas'),
						'status'      => $this->input->post('status'),
						'keterangan'  => $this->input->post('keterangan'),
					];

					if ( $this->Model->insert_ruang($data) )
					{
						$this->cifire_alert->set('success', 'default', 'Ruang kelas berhasil ditambahkan!');
						redirect(admin_url($this->mod));
					}
					else
					{
						$this->cifire_alert->set('error', 'default', 'Gagal menambahkan ruang kelas!');
					}
				}
			}

			$this->render_view('form_ruang');
		}
		else
		{
			redirect(admin_url('logout'));
		}
	}

	public function edit_ruang($id)
	{
		$this->meta_title('Edit Ruang Kelas');

		if ( $this->role->i('update') )
		{
			$ruang = $this->Model->get_ruang_by_id($id);

			if ( !$ruang )
			{
				$this->cifire_alert->set('error', 'default', 'Data tidak ditemukan!');
				redirect(admin_url($this->mod));
			}

			if ( $this->input->post() )
			{
				$this->form_validation->set_rules('kode_ruang', 'Kode Ruang', 'required');
				$this->form_validation->set_rules('nama_ruang', 'Nama Ruang', 'required');
				$this->form_validation->set_rules('gedung', 'Gedung', 'required');
				$this->form_validation->set_rules('kapasitas', 'Kapasitas', 'required|numeric');

				if ( $this->form_validation->run() == TRUE )
				{
					$data = [
						'kode_ruang'  => $this->input->post('kode_ruang'),
						'nama_ruang'  => $this->input->post('nama_ruang'),
						'gedung'      => $this->input->post('gedung'),
						'lantai'      => $this->input->post('lantai'),
						'kapasitas'   => $this->input->post('kapasitas'),
						'fasilitas'   => $this->input->post('fasilitas'),
						'status'      => $this->input->post('status'),
						'keterangan'  => $this->input->post('keterangan'),
					];

					if ( $this->Model->update_ruang($id, $data) )
					{
						$this->cifire_alert->set('success', 'default', 'Ruang kelas berhasil diupdate!');
						redirect(admin_url($this->mod));
					}
					else
					{
						$this->cifire_alert->set('error', 'default', 'Gagal mengupdate ruang kelas!');
					}
				}
			}

			$this->vars['ruang'] = $ruang;
			$this->render_view('form_ruang');
		}
		else
		{
			redirect(admin_url('logout'));
		}
	}

	private function _delete_ruang()
	{
		if ( $this->role->i('delete') )
		{
			$id = decrypt($this->input->post('data_id'));
			$result = $this->Model->delete_ruang($id);

			if ($result['status'])
			{
				$this->cifire_alert->set('success', 'default', $result['message']);
				echo json_encode(['status' => 'success']);
			}
			else
			{
				$this->cifire_alert->set('error', 'default', $result['message']);
				echo json_encode(['status' => 'error', 'message' => $result['message']]);
			}
		}
		else
		{
			echo json_encode(['status' => 'error', 'message' => 'Akses ditolak!']);
		}
	}

	// ========================================
	// DOSEN SECTION
	// ========================================

	public function dosen()
	{
		$this->meta_title('Daftar Dosen');

		if ( $this->role->i('read') ) 
		{
			if ( $this->input->is_ajax_request() ) 
			{
				if ($this->input->post('act') == 'delete')
				{
					return $this->_delete_dosen();
				}
				else
				{
					$data = array();

					foreach ($this->Model->datatable_dosen('_all_dosen', 'data') as $val) 
					{
						$row = [];

						$row[] = '<div class="text-center"><input type="checkbox" class="row_data" value="'. encrypt($val['id']) .'"></div>';
						$row[] = $val['id'];
						$row[] = $val['kode_dosen'];
						$row[] = '<strong>'.$val['nama_dosen'].'</strong>';
						$row[] = $val['mata_kuliah'];
						$row[] = $val['fakultas'];
						$row[] = ($val['status'] == 'aktif' ? '<span class="badge badge-success">Aktif</span>' : '<span class="badge badge-secondary">Tidak Aktif</span>');
						$row[] = '<div class="text-center"><div class="btn-group">
								<a href="'.admin_url($this->mod.'/edit_dosen/'.$val['id']).'" class="btn btn-xs btn-white" data-toggle="tooltip" data-placement="top" data-title="Edit"><i class="cificon licon-edit"></i></a>
								<button type="button" class="btn btn-xs btn-white delete_single_dosen" data-toggle="tooltip" data-placement="top" data-title="Hapus" data-pk="'. encrypt($val['id']) .'"><i class="cificon licon-trash-2"></i></button>
								</div></div>';

						$data[] = $row;
					}

					$output = [
						'draw'            => $this->input->post('draw'),
						'recordsTotal'    => $this->Model->datatable_dosen('_all_dosen', 'count'),
						'recordsFiltered' => $this->Model->datatable_dosen('_all_dosen', 'count'),
						'data'            => $data,
					];

					echo json_encode($output);
					return;
				}
			}

			$this->render_view('dosen');
		}
		else
		{
			redirect(admin_url('logout'));
		}
	}

	public function add_dosen()
	{
		$this->meta_title('Tambah Dosen');

		if ( $this->role->i('create') )
		{
			if ( $this->input->post() )
			{
				$this->form_validation->set_rules('kode_dosen', 'Kode Dosen', 'required|is_unique[tb_dosen.kode_dosen]');
				$this->form_validation->set_rules('nama_dosen', 'Nama Dosen', 'required');
				$this->form_validation->set_rules('mata_kuliah', 'Mata Kuliah', 'required');

				if ( $this->form_validation->run() == TRUE )
				{
					$data = [
						'kode_dosen'   => $this->input->post('kode_dosen'),
						'nama_dosen'   => $this->input->post('nama_dosen'),
						'nip'          => $this->input->post('nip'),
						'mata_kuliah'  => $this->input->post('mata_kuliah'),
						'fakultas'     => $this->input->post('fakultas'),
						'email'        => $this->input->post('email'),
						'telepon'      => $this->input->post('telepon'),
						'status'       => $this->input->post('status'),
					];

					if ( $this->Model->insert_dosen($data) )
					{
						$this->cifire_alert->set('success', 'default', 'Dosen berhasil ditambahkan!');
						redirect(admin_url($this->mod.'/dosen'));
					}
					else
					{
						$this->cifire_alert->set('error', 'default', 'Gagal menambahkan dosen!');
					}
				}
			}

			$this->render_view('form_dosen');
		}
		else
		{
			redirect(admin_url('logout'));
		}
	}

	public function edit_dosen($id)
	{
		$this->meta_title('Edit Dosen');

		if ( $this->role->i('update') )
		{
			$dosen = $this->Model->get_dosen_by_id($id);

			if ( !$dosen )
			{
				$this->cifire_alert->set('error', 'default', 'Data tidak ditemukan!');
				redirect(admin_url($this->mod.'/dosen'));
			}

			if ( $this->input->post() )
			{
				$this->form_validation->set_rules('kode_dosen', 'Kode Dosen', 'required');
				$this->form_validation->set_rules('nama_dosen', 'Nama Dosen', 'required');
				$this->form_validation->set_rules('mata_kuliah', 'Mata Kuliah', 'required');

				if ( $this->form_validation->run() == TRUE )
				{
					$data = [
						'kode_dosen'   => $this->input->post('kode_dosen'),
						'nama_dosen'   => $this->input->post('nama_dosen'),
						'nip'          => $this->input->post('nip'),
						'mata_kuliah'  => $this->input->post('mata_kuliah'),
						'fakultas'     => $this->input->post('fakultas'),
						'email'        => $this->input->post('email'),
						'telepon'      => $this->input->post('telepon'),
						'status'       => $this->input->post('status'),
					];

					if ( $this->Model->update_dosen($id, $data) )
					{
						$this->cifire_alert->set('success', 'default', 'Dosen berhasil diupdate!');
						redirect(admin_url($this->mod.'/dosen'));
					}
					else
					{
						$this->cifire_alert->set('error', 'default', 'Gagal mengupdate dosen!');
					}
				}
			}

			$this->vars['dosen'] = $dosen;
			$this->render_view('form_dosen');
		}
		else
		{
			redirect(admin_url('logout'));
		}
	}

	private function _delete_dosen()
	{
		if ( $this->role->i('delete') )
		{
			$id = decrypt($this->input->post('data_id'));
			$result = $this->Model->delete_dosen($id);

			if ($result['status'])
			{
				$this->cifire_alert->set('success', 'default', $result['message']);
				echo json_encode(['status' => 'success']);
			}
			else
			{
				$this->cifire_alert->set('error', 'default', $result['message']);
				echo json_encode(['status' => 'error', 'message' => $result['message']]);
			}
		}
		else
		{
			echo json_encode(['status' => 'error', 'message' => 'Akses ditolak!']);
		}
	}

	// ========================================
	// JADWAL SECTION
	// ========================================

	public function jadwal()
	{
		$this->meta_title('Jadwal Kelas');

		if ( $this->role->i('read') ) 
		{
			if ( $this->input->is_ajax_request() ) 
			{
				if ($this->input->post('act') == 'delete')
				{
					return $this->_delete_jadwal();
				}
				else
				{
					$data = array();

					foreach ($this->Model->datatable_jadwal('_all_jadwal', 'data') as $val) 
					{
						$row = [];

						$row[] = '<div class="text-center"><input type="checkbox" class="row_data" value="'. encrypt($val['id']) .'"></div>';
						$row[] = $val['id'];
						$row[] = '<span class="badge badge-primary">'. $val['kode_ruang'] .'</span><br><small>Gedung '.$val['gedung'].'</small>';
						$row[] = '<strong>'. $val['nama_dosen'] .'</strong>';
						$row[] = $val['mata_kuliah'];
						$row[] = $val['hari'];
						$row[] = date('H:i', strtotime($val['jam_mulai'])) . ' - ' . date('H:i', strtotime($val['jam_selesai']));
					
					// Status badge dengan warna berbeda
					if ($val['status'] == 'aktif') {
						$row[] = '<span class="badge badge-success">Aktif</span>';
					} elseif ($val['status'] == 'selesai') {
						$row[] = '<span class="badge badge-info">Selesai</span>';
					} elseif ($val['status'] == 'dibatalkan') {
						$row[] = '<span class="badge badge-danger">Dibatalkan</span>';
					} else {
						$row[] = '<span class="badge badge-secondary">'.$val['status'].'</span>';
					}
					
						$row[] = '<div class="text-center"><div class="btn-group">
								<a href="'.admin_url($this->mod.'/edit_jadwal/'.$val['id']).'" class="btn btn-xs btn-white" data-toggle="tooltip" data-placement="top" data-title="Edit"><i class="cificon licon-edit"></i></a>
								<button type="button" class="btn btn-xs btn-white delete_single_jadwal" data-toggle="tooltip" data-placement="top" data-title="Hapus" data-pk="'. encrypt($val['id']) .'"><i class="cificon licon-trash-2"></i></button>
								</div></div>';

						$data[] = $row;
					}

					$output = [
						'draw'            => $this->input->post('draw'),
						'recordsTotal'    => $this->Model->datatable_jadwal('_all_jadwal', 'count'),
						'recordsFiltered' => $this->Model->datatable_jadwal('_all_jadwal', 'count'),
						'data'            => $data,
					];

					echo json_encode($output);
					return;
				}
			}

			$this->render_view('jadwal');
		}
		else
		{
			redirect(admin_url('logout'));
		}
	}

	public function add_jadwal()
	{
		$this->meta_title('Tambah Jadwal');

		if ( $this->role->i('create') )
		{
			if ( $this->input->post() )
			{
				$this->form_validation->set_rules('id_ruang', 'Ruang', 'required');
				$this->form_validation->set_rules('id_dosen', 'Dosen', 'required');
				$this->form_validation->set_rules('hari', 'Hari', 'required');
				$this->form_validation->set_rules('jam_mulai', 'Jam Mulai', 'required');
				$this->form_validation->set_rules('jam_selesai', 'Jam Selesai', 'required|callback_validate_jam_selesai');

				if ( $this->form_validation->run() == TRUE )
				{
					$data = [
						'id_ruang'     => $this->input->post('id_ruang'),
						'id_dosen'     => $this->input->post('id_dosen'),
						'hari'         => $this->input->post('hari'),
						'jam_mulai'    => $this->input->post('jam_mulai'),
						'jam_selesai'  => $this->input->post('jam_selesai'),
						'tanggal'      => $this->input->post('tanggal'),
						'semester'     => $this->input->post('semester'),
						'keterangan'   => $this->input->post('keterangan'),
						'status'       => $this->input->post('status'),
					];

					$result = $this->Model->insert_jadwal($data);

					if ( $result['status'] )
					{
						$this->cifire_alert->set('success', 'default', $result['message']);
						redirect(admin_url($this->mod.'/jadwal'));
					}
					else
					{
						$error_msg = $result['message'];
						if (isset($result['conflict'])) {
							$conflict = $result['conflict'];
							$error_msg .= '<br><br><strong>Jadwal yang bentrok:</strong><br>';
							$error_msg .= '• ' . $conflict['nama_ruang'] . '<br>';
							$error_msg .= '• ' . $conflict['hari'] . ', ' . substr($conflict['jam_mulai'], 0, 5) . ' - ' . substr($conflict['jam_selesai'], 0, 5) . '<br>';
							$error_msg .= '• ' . $conflict['mata_kuliah'] . '<br>';
							$error_msg .= '• Dosen: ' . $conflict['nama_dosen'];
						}
						$this->cifire_alert->set('error', 'default', $error_msg);
					}
				}
			}
			
			// Load data untuk dropdown
			$this->vars['list_ruang'] = $this->Model->get_all_ruang('aktif');
			$this->vars['list_dosen'] = $this->Model->get_all_dosen('aktif');

			$this->render_view('add_jadwal');
		}
		else
		{
			redirect(admin_url('logout'));
		}
	}

	public function edit_jadwal($id)
	{
		$this->meta_title('Edit Jadwal');

		if ( $this->role->i('update') )
		{
			$jadwal = $this->Model->get_jadwal_by_id($id);

			if ( !$jadwal )
			{
				$this->cifire_alert->set('error', 'default', 'Data tidak ditemukan!');
				redirect(admin_url($this->mod.'/jadwal'));
			}

			if ( $this->input->post() )
			{
				$this->form_validation->set_rules('id_ruang', 'Ruang', 'required');
				$this->form_validation->set_rules('id_dosen', 'Dosen', 'required');
				$this->form_validation->set_rules('hari', 'Hari', 'required');
				$this->form_validation->set_rules('jam_mulai', 'Jam Mulai', 'required');
				$this->form_validation->set_rules('jam_selesai', 'Jam Selesai', 'required|callback_validate_jam_selesai');

				if ( $this->form_validation->run() == TRUE )
				{
					$data = [
						'id_ruang'     => $this->input->post('id_ruang'),
						'id_dosen'     => $this->input->post('id_dosen'),
						'hari'         => $this->input->post('hari'),
						'jam_mulai'    => $this->input->post('jam_mulai'),
						'jam_selesai'  => $this->input->post('jam_selesai'),
						'tanggal'      => $this->input->post('tanggal'),
						'semester'     => $this->input->post('semester'),
						'keterangan'   => $this->input->post('keterangan'),
						'status'       => $this->input->post('status'),
					];

					$result = $this->Model->update_jadwal($id, $data);

					if ( $result['status'] )
					{
						$this->cifire_alert->set('success', 'default', $result['message']);
						redirect(admin_url($this->mod.'/jadwal'));
					}
					else
					{
						$error_msg = $result['message'];
						if (isset($result['conflict'])) {
							$conflict = $result['conflict'];
							$error_msg .= '<br><br><strong>Jadwal yang bentrok:</strong><br>';
							$error_msg .= '• ' . $conflict['nama_ruang'] . '<br>';
							$error_msg .= '• ' . $conflict['hari'] . ', ' . substr($conflict['jam_mulai'], 0, 5) . ' - ' . substr($conflict['jam_selesai'], 0, 5) . '<br>';
							$error_msg .= '• ' . $conflict['mata_kuliah'] . '<br>';
							$error_msg .= '• Dosen: ' . $conflict['nama_dosen'];
						}
						$this->cifire_alert->set('error', 'default', $error_msg);
					}
				}
			}

			$this->vars['jadwal'] = $jadwal;
			$this->vars['list_ruang'] = $this->Model->get_all_ruang('aktif');
			$this->vars['list_dosen'] = $this->Model->get_all_dosen('aktif');
			$this->render_view('edit_jadwal');
		}
		else
		{
			redirect(admin_url('logout'));
		}
	}

	private function _delete_jadwal()
	{
		if ( $this->role->i('delete') )
		{
			$id = decrypt($this->input->post('data_id'));
			$result = $this->Model->delete_jadwal($id);

			if ($result['status'])
			{
				$this->cifire_alert->set('success', 'default', $result['message']);
				echo json_encode(['status' => 'success']);
			}
			else
			{
				$this->cifire_alert->set('error', 'default', $result['message']);
				echo json_encode(['status' => 'error', 'message' => $result['message']]);
			}
		}
		else
		{
			echo json_encode(['status' => 'error', 'message' => 'Akses ditolak!']);
		}
	}

	// ========================================
	// AJAX GET DOSEN DATA
	// ========================================

	public function get_dosen_data()
	{
		if ($this->input->is_ajax_request())
		{
			$id_dosen = $this->input->post('id_dosen');
			$dosen = $this->Model->get_dosen_by_id($id_dosen);
			
			if ($dosen) {
				echo json_encode(['status' => 'success', 'data' => $dosen]);
			} else {
				echo json_encode(['status' => 'error', 'message' => 'Dosen tidak ditemukan']);
			}
		}
	}
	
	// ========================================
	// AJAX CEK RUANGAN & DOSEN TERSEDIA
	// ========================================
	
	public function cek_ketersediaan()
	{
		if ($this->input->is_ajax_request())
		{
			$hari = $this->input->post('hari');
			$jam_mulai = $this->input->post('jam_mulai');
			$jam_selesai = $this->input->post('jam_selesai');
			$id_jadwal_edit = $this->input->post('id_jadwal'); // untuk exclude saat edit
			
			if (empty($hari) || empty($jam_mulai) || empty($jam_selesai)) {
				echo json_encode(['status' => 'error', 'message' => 'Data tidak lengkap']);
				return;
			}
			
			// Get ruangan yang bentrok
			$ruangan_bentrok = $this->Model->get_ruangan_bentrok($hari, $jam_mulai, $jam_selesai, $id_jadwal_edit);
			
			// Get dosen yang bentrok
			$dosen_bentrok = $this->Model->get_dosen_bentrok($hari, $jam_mulai, $jam_selesai, $id_jadwal_edit);
			
			echo json_encode([
				'status' => 'success',
				'ruangan_bentrok' => array_column($ruangan_bentrok, 'id_ruang'),
				'dosen_bentrok' => array_column($dosen_bentrok, 'id_dosen')
			]);
		}
	}
	
	/**
	 * Custom validation callback untuk memastikan jam_selesai valid
	 * Jam selesai harus lebih besar dari jam mulai, kecuali untuk jadwal melewati tengah malam
	 */
	public function validate_jam_selesai($jam_selesai)
	{
		$jam_mulai = $this->input->post('jam_mulai');
		
		if (empty($jam_mulai)) {
			return TRUE; // Let required rule handle this
		}
		
		// Convert to timestamps
		$mulai_time = strtotime($jam_mulai);
		$selesai_time = strtotime($jam_selesai);
		
		// If jam_selesai < jam_mulai, might be midnight crossover
		// We allow it, but add a warning message
		// For safety, we prevent too short durations (less than 30 minutes)
		$duration = $selesai_time - $mulai_time;
		
		if ($duration < 0) {
			// Midnight crossover - add 24 hours to calculate actual duration
			$duration = (86400 + $selesai_time) - $mulai_time;
		}
		
		// Minimum 30 minutes, maximum 24 hours
		if ($duration < 1800) { // 30 minutes
			$this->form_validation->set_message('validate_jam_selesai', 'Durasi jadwal minimal 30 menit.');
			return FALSE;
		}
		
		if ($duration > 86400) { // 24 hours
			$this->form_validation->set_message('validate_jam_selesai', 'Durasi jadwal maksimal 24 jam.');
			return FALSE;
		}
		
		return TRUE;
	}}