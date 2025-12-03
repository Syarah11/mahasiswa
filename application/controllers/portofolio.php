<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class portofolio extends CI_Controller {

  

    public function html()
    {
        $this->load->view('layouts/header');
        $this->load->view('layouts/navbar');
        $this->load->view('pages/portofolio/web1_html'); // arahkan ke view html.php
        $this->load->view('layouts/footer');
    }

       public function css()
    {
        $this->load->view('layouts/header');
        $this->load->view('layouts/navbar');
        $this->load->view('pages/portofolio/web1_css'); // arahkan ke view html.php
        $this->load->view('layouts/footer');
    }

     public function strPHP()
    {
        $this->load->view('layouts/header');
        $this->load->view('layouts/navbar');
        $this->load->view('pages/portofolio/web1_strukturPHP'); // arahkan ke view html.php
        $this->load->view('layouts/footer');
    }
      public function kondisi()
    {
        $this->load->view('layouts/header');
        $this->load->view('layouts/navbar');
        $this->load->view('pages/portofolio/web1_kondisi'); // arahkan ke view html.php
        $this->load->view('layouts/footer');
    }
      public function perulangan()
    {
        $this->load->view('layouts/header');
        $this->load->view('layouts/navbar');
        $this->load->view('pages/portofolio/web1_perulangan'); // arahkan ke view html.php
        $this->load->view('layouts/footer');
    }
    public function array()
    {
        $this->load->view('layouts/header');
        $this->load->view('layouts/navbar');
        $this->load->view('pages/portofolio/web1_array'); // arahkan ke view html.php
        $this->load->view('layouts/footer');
    }
      public function form()
    {
        $this->load->view('layouts/header');
        $this->load->view('layouts/navbar');
        $this->load->view('pages/portofolio/web1_form'); // arahkan ke view html.php
        $this->load->view('layouts/footer');
    }
       public function pbo()
    {
        $this->load->view('layouts/header');
        $this->load->view('layouts/navbar');
        $this->load->view('pages/portofolio/web2_pengenalanPBO'); // arahkan ke view html.php
        $this->load->view('layouts/footer');
    }
      public function dasarPBO()
    {
        $this->load->view('layouts/header');
        $this->load->view('layouts/navbar');
        $this->load->view('pages/portofolio/web2_dasarOOP'); // arahkan ke view html.php
        $this->load->view('layouts/footer');
    }
    public function inheri()
    {
        $this->load->view('layouts/header');
        $this->load->view('layouts/navbar');
        $this->load->view('pages/portofolio/web2_inheritance'); // arahkan ke view html.php
        $this->load->view('layouts/footer');
    }
    public function mvc()
    {
        $this->load->view('layouts/header');
        $this->load->view('layouts/navbar');
        $this->load->view('pages/portofolio/web2_mvc'); // arahkan ke view html.php
        $this->load->view('layouts/footer');
    }



}
