<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Jadwalkelas extends Web_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('mod/ruangkelas_model');
		
		// Disable CSRF for AJAX endpoints
		if ($this->uri->segment(2) === 'detail') {
			$this->security->csrf_show_error = FALSE;
			$config['csrf_protection'] = FALSE;
			$this->config->set_item('csrf_protection', FALSE);
		}
		// Cache disabled to allow filter to work properly
	}

	public function index()
	{
		// Hide deprecation warnings (PHP 8.2 dynamic property)
		error_reporting(E_ALL & ~E_DEPRECATED);
		
		try {
			// Get filter parameters
			$gedung = $this->input->get('gedung');
			$hari_input = $this->input->get('hari');
			
			// Convert English day names to Indonesian
			$hari_map = [
				'Monday' => 'Senin',
				'Tuesday' => 'Selasa',
				'Wednesday' => 'Rabu',
				'Thursday' => 'Kamis',
				'Friday' => 'Jumat',
				'Saturday' => 'Sabtu',
				'Sunday' => 'Minggu'
			];
			
			// Default hari ke hari ini jika tidak ada filter
			if (empty($hari_input)) {
				$hari = $hari_map[date('l')]; // Convert to Indonesian
			} else {
				// Jika input sudah Indonesia, pakai langsung. Jika English, convert.
				$hari = isset($hari_map[$hari_input]) ? $hari_map[$hari_input] : $hari_input;
			}
			
			// Get data with error handling
			$statistik = $this->ruangkelas_model->get_statistik();
			$all_ruang = $this->ruangkelas_model->get_all_ruang('aktif'); // Only active rooms
			
			// Get list gedung untuk filter
			$list_gedung = [];
			foreach ($all_ruang as $ruang) {
				if (!in_array($ruang['gedung'], $list_gedung)) {
					$list_gedung[] = $ruang['gedung'];
				}
			}
			sort($list_gedung);
			
			// Get jadwal berdasarkan filter
			$jadwal_ruang = [];
			foreach ($all_ruang as $ruang) {
				// Skip if gedung filter active and doesn't match
				if (!empty($gedung) && $ruang['gedung'] != $gedung) {
					continue;
				}
				
				// Get jadwal for this room on selected day
				$jadwal = $this->ruangkelas_model->get_jadwal_by_ruang_hari($ruang['id'], $hari);
				
				$jadwal_ruang[] = [
					'id' => $ruang['id'],
					'nama_ruang' => $ruang['nama_ruang'],
					'gedung' => $ruang['gedung'],
					'lantai' => $ruang['lantai'],
					'kapasitas' => $ruang['kapasitas'],
					'status' => $ruang['status'],
					'jadwal_sekarang' => $jadwal
				];
			}
			
			// Pass data to view
			$this->vars['statistik'] = $statistik ?? [];
			$this->vars['jadwal_ruang'] = $jadwal_ruang ?? [];
			$this->vars['list_gedung'] = $list_gedung ?? [];
			$this->vars['filter_gedung'] = $gedung ?? '';
			$this->vars['filter_hari'] = $hari ?? date('l');
			$this->vars['hide_header'] = true; // Flag untuk hide header
			
			$this->meta_title('Jadwal Kelas - '.get_setting('web_name'));
			$this->render_view('jadwalkelas');
			
		} catch (Exception $e) {
			log_message('error', 'Error in Jadwalkelas/index: ' . $e->getMessage());
			show_error('Terjadi kesalahan saat memuat jadwal kelas. Silakan coba lagi.', 500);
		}
	}
	
	public function detail()
	{
		// Disable CSRF for this endpoint
		$this->config->set_item('csrf_protection', FALSE);
		
		// Set JSON header
		header('Content-Type: application/json');
		
		try {
			$ruang_id = $this->input->post('ruang_id');
			
			if (empty($ruang_id)) {
				echo json_encode(['error' => 'ID Ruang tidak ditemukan']);
				return;
			}
			
			// Get detail jadwal
			$jadwal_detail = $this->ruangkelas_model->get_jadwal_detail_by_ruang($ruang_id);
			$ruang = $this->ruangkelas_model->get_ruang_by_id($ruang_id);
			
			// Ensure data exists
			if (empty($ruang)) {
				echo json_encode(['error' => 'Ruang tidak ditemukan']);
				return;
			}
			
			echo json_encode([
				'success' => true,
				'ruang' => $ruang,
				'jadwal' => $jadwal_detail ?? []
			]);
			
		} catch (Exception $e) {
			log_message('error', 'Error in Jadwalkelas/detail: ' . $e->getMessage());
			echo json_encode(['error' => 'Terjadi kesalahan: ' . $e->getMessage()]);
		}
	}
}
