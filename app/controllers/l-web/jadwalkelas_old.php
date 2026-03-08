<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Jadwalkelas extends Web_Controller {

	public $mod = 'jadwalkelas';

	public function __construct()
	{
		parent::__construct();
		$this->load->model('mod/ruangkelas_model', 'Model');
	}

	public function index()
	{
		// SIMPLE VERSION - NO ERRORS
		try {
			// Filter
			$filter_gedung = $this->input->get('gedung');
			$filter_hari = $this->input->get('hari');

			// Get data dengan error handling
			$all_ruang = [];
			try {
				$all_ruang = $this->Model->get_all_ruang('aktif');
				if (!is_array($all_ruang)) {
					$all_ruang = [];
				}
			} catch (Exception $e) {
				log_message('error', 'Error get_all_ruang: ' . $e->getMessage());
			}

			$jadwal_ruang = [];
			$list_gedung = [];
			
			if (!empty($all_ruang)) {
				foreach($all_ruang as $ruang) {
					// Filter gedung
					if ($filter_gedung && isset($ruang['gedung']) && $ruang['gedung'] != $filter_gedung) {
						continue;
					}
					
					// Get jadwal
					$hari_filter = $filter_hari ? $filter_hari : date('l');
					$jadwal = [];
					try {
						$jadwal = $this->Model->get_jadwal_by_ruang_hari($ruang['id'], $hari_filter);
						if (!is_array($jadwal)) {
							$jadwal = [];
						}
					} catch (Exception $e) {
						log_message('error', 'Error get_jadwal_by_ruang_hari: ' . $e->getMessage());
					}
					
					$jadwal_ruang[] = [
						'id' => isset($ruang['id']) ? $ruang['id'] : 0,
						'nama_ruang' => isset($ruang['nama_ruang']) ? $ruang['nama_ruang'] : '',
						'gedung' => isset($ruang['gedung']) ? $ruang['gedung'] : '',
						'lantai' => isset($ruang['lantai']) ? $ruang['lantai'] : 0,
						'kapasitas' => isset($ruang['kapasitas']) ? $ruang['kapasitas'] : 0,
						'jadwal_sekarang' => $jadwal
					];
					
					// Collect gedung list
					if (isset($ruang['gedung']) && !in_array($ruang['gedung'], $list_gedung)) {
						$list_gedung[] = $ruang['gedung'];
					}
				}
			}
			
			sort($list_gedung);

			// Get statistik
			$statistik = ['total_ruang' => 0, 'total_dosen' => 0, 'total_jadwal' => 0];
			try {
				$stats = $this->Model->get_statistik();
				if (is_array($stats)) {
					$statistik = $stats;
				}
			} catch (Exception $e) {
				log_message('error', 'Error get_statistik: ' . $e->getMessage());
			}

			$this->vars['jadwal_ruang'] = $jadwal_ruang;
			$this->vars['list_gedung'] = $list_gedung;
			$this->vars['filter_gedung'] = $filter_gedung;
			$this->vars['filter_hari'] = $filter_hari;
			$this->vars['statistik'] = $statistik;

			$this->meta_title('Jadwal Ruang Kelas - '.get_setting('web_name'));
			$this->meta_description('Lihat jadwal penggunaan ruang kelas kuliah secara real-time');
			
			$this->render_view('jadwalkelas');
		} catch (Exception $e) {
			log_message('error', 'Error jadwalkelas index: ' . $e->getMessage());
			show_error('Terjadi kesalahan: ' . $e->getMessage());
		}
	}

	// Ajax untuk get detail jadwal
	public function detail()
	{
		if ($this->input->is_ajax_request())
		{
			try {
				$id = $this->input->post('id');
				$data = $this->Model->get_jadwal_detail_by_ruang($id);
				
				if ($data) {
					echo json_encode(['status' => 'success', 'data' => $data]);
				} else {
					echo json_encode(['status' => 'error', 'message' => 'Data tidak ditemukan']);
				}
			} catch (Exception $e) {
				echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
			}
		}
		else
		{
			show_404();
		}
	}
}
