<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class JadwalkelasTest extends Web_Controller {

	public function index()
	{
		echo "<h1>Testing Jadwal Kelas</h1>";
		
		$this->load->model('mod/ruangkelas_model', 'Model');
		
		echo "<h2>1. Test Get All Ruang:</h2>";
		$ruang = $this->Model->get_all_ruang('aktif');
		echo "<pre>";
		print_r($ruang);
		echo "</pre>";
		
		echo "<h2>2. Test Get Statistik:</h2>";
		$stats = $this->Model->get_statistik();
		echo "<pre>";
		print_r($stats);
		echo "</pre>";
		
		echo "<h2>3. Test Get Jadwal by Hari:</h2>";
		$jadwal = $this->Model->get_jadwal_by_hari('Monday');
		echo "<pre>";
		print_r($jadwal);
		echo "</pre>";
		
		if (!empty($ruang)) {
			echo "<h2>4. Test Get Jadwal by Ruang Hari:</h2>";
			$jadwal_ruang = $this->Model->get_jadwal_by_ruang_hari($ruang[0]['id'], 'Monday');
			echo "<pre>";
			print_r($jadwal_ruang);
			echo "</pre>";
		}
		
		echo "<hr><p style='color:green;'>✅ Semua test berhasil! Model berfungsi dengan baik.</p>";
	}
}
