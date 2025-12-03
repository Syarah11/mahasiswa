<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class pages extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->library('session');
        $this->load->helper('url');
        
        // Proteksi: Cek apakah user sudah login
        $this->check_login();
    }
    
    /**
     * Cek status login
     * Redirect ke login jika belum login
     */
    private function check_login() {
        if (!$this->session->userdata('logged_in')) {
            $this->session->set_flashdata('error', 'Anda harus login terlebih dahulu!');
            redirect('login');
        }
    }

	public function index()
	{
        $this->load->view('layouts/header');
        $this->load->view('layouts/navbar');
		$this->load->view('pages/homeView');
        $this->load->view('layouts/footer');
	}

    public function about()
	{
        $this->load->view('layouts/header');
        $this->load->view('layouts/navbar');
		$this->load->view('pages/aboutView');
        $this->load->view('layouts/footer');
	}

    public function porto()
	{
         $this->load->view('layouts/header');
        $this->load->view('layouts/navbar');
		$this->load->view('pages/portofolioView');
         $this->load->view('layouts/footer');
	}








	


}
