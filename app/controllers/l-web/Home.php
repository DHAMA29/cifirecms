<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends Web_Controller {

	public $mod = 'home';

	public function __construct()
	{
		parent::__construct();
		$this->load->model('web/home_model');
	}
	

	public function index()
	{
		// Load model jadwal
		$this->load->model('mod/ruangkelas_model');
		
		// $get_page = xss_filter($get_page, 'sql');
		$get_page = xss_filter($this->input->get('page'),'sql');
		$page   = ($get_page==0 ? 1 : $get_page);
		$batas  = get_setting('page_item');
		$posisi = ($page-1) * $batas;

		$config['base_url']   = site_url($this->mod.'?page=');
		$config['index_page'] = $page;
		$config['total_rows'] = $this->index_model->total_post();
		$this->cifire_pagination->initialize($config);
		$this->vars['page_link'] = $this->cifire_pagination->create_links();

		$data_post = $this->index_model->index_post($batas, $posisi);

		if ($data_post)
		{
			$this->vars['data_post'] = $data_post;
			
			// Tambahkan data jadwal hari ini
			$hari_map = [
				'Monday' => 'Senin',
				'Tuesday' => 'Selasa',
				'Wednesday' => 'Rabu',
				'Thursday' => 'Kamis',
				'Friday' => 'Jumat',
				'Saturday' => 'Sabtu',
				'Sunday' => 'Minggu'
			];
			$hari_english = date('l'); // Monday, Tuesday, etc
			$hari_indonesia = $hari_map[$hari_english];
			
			$jadwal_hari_ini = $this->ruangkelas_model->get_jadwal_by_hari($hari_indonesia);
			$this->vars['jadwal_hari_ini'] = $jadwal_hari_ini;
			$this->vars['hari_ini'] = $hari_indonesia;
			$this->vars['hari_english'] = $hari_english;
			$this->vars['statistik'] = $this->ruangkelas_model->get_statistik();
			$this->vars['hide_header'] = true; // Hide header for clean look

			$this->meta_title(get_setting('web_name').' - '.get_setting('web_slogan'));
			$this->render_view('home');
		}
		else
		{
			$this->render_404();
		}
	}
} // End Class