<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class auth extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('User_model');
        $this->load->library('session');
        $this->load->helper(['url', 'form', 'cookie']);
    }
    
    /**
     * Halaman login
     */
    public function login() {
        // Hapus flag just_logged_out setelah 5 detik (agar bisa auto-login lagi)
        $just_logged_out_time = $this->session->userdata('just_logged_out_time');
        if ($just_logged_out_time && (time() - $just_logged_out_time) > 5) {
            $this->session->unset_userdata(['just_logged_out', 'just_logged_out_time']);
        }
        
        // Ambil cookie remember me
        $remember_username = $this->input->cookie('remember_username');
        
        // Auto-login hanya jika:
        // 1. Cookie ada
        // 2. User belum logout manual (atau sudah lewat 5 detik)
        // 3. Belum login
        if ($remember_username && !$this->session->userdata('just_logged_out')) {
            $user = $this->User_model->get_user($remember_username);
            if ($user) {
                // Set session
                $session_data = [
                    'username' => $user['username'],
                    'email' => $user['email'],
                    'logged_in' => TRUE,
                    'remember_me' => TRUE
                ];
                $this->session->set_userdata($session_data);
                
                $this->session->set_flashdata('success', 'Auto-login dari cookie berhasil!');
                redirect('pages/index');
            }
        }

        // Jika sudah login, redirect
        if ($this->session->userdata('logged_in')) {
            redirect('pages/index');
        }

        // Data untuk view
        $data['saved_username'] = $remember_username ?: '';
        $data['error'] = $this->session->flashdata('error');
        $data['is_auth_page'] = true;
        $data['just_logged_out'] = $this->session->userdata('just_logged_out'); // ✅ Tambahkan ini

        $this->load->view('layouts/header');
        $this->load->view('auth/login', $data);
        $this->load->view('layouts/footer', $data);
    }

    /**
     * Proses login
     */
    public function do_login() {
        $username = $this->input->post('username', true);
        $password = $this->input->post('password', true);
        $remember = $this->input->post('remember');

        // Validasi input
        if (empty($username) && empty($password)) {
            $this->session->set_flashdata('error', 'Username dan Password harus diisi!');
            redirect('auth/login');
        } elseif (empty($username)) {
            $this->session->set_flashdata('error', 'Username harus diisi!');
            redirect('auth/login');
        } elseif (empty($password)) {
            $this->session->set_flashdata('error', 'Password harus diisi!');
            redirect('auth/login');
        }

        // Validasi login
        $user = $this->User_model->validate_login($username, $password);

        if ($user) {
            // Set session
            $session_data = [
                'username' => $user['username'],
                'email' => $user['email'],
                'logged_in' => TRUE,
                'remember_me' => ($remember == 'on')
            ];
            $this->session->set_userdata($session_data);

            // Remember me - Set cookie 30 detik (HANYA username, BUKAN password!)
            if ($remember == 'on') {
                $cookie_config = [
                    'name'   => 'remember_username',
                    'value'  => $username,
                    'expire' => 30, // 30 detik
                    'secure' => FALSE,
                    'httponly' => TRUE // Keamanan tambahan
                ];
                $this->input->set_cookie($cookie_config);
            } else {
                delete_cookie('remember_username');
            }

            // Hapus flag logout
            $this->session->unset_userdata(['just_logged_out', 'just_logged_out_time']);

            $this->session->set_flashdata('success', 'Login berhasil! Selamat datang ' . $user['username']);
            redirect('pages/index'); // ← Diperbaiki dari pages/index

        } else {
            $this->session->set_flashdata('error', 'Username/Email atau Password salah!');
            redirect('auth/login');
        }
    }

    /**
     * Halaman register
     */
    public function register() {
        if ($this->session->userdata('logged_in')) {
            redirect('pages/index'); // ← Diperbaiki
        }

        $data['error'] = $this->session->flashdata('error');
        $data['success'] = $this->session->flashdata('success');
        $data['is_auth_page'] = true;

        $this->load->view('layouts/header');
        $this->load->view('auth/register', $data);
        $this->load->view('layouts/footer', $data);
    }

    /**
     * Proses register
     */
    public function do_register() {
        $username = $this->input->post('username', true);
        $email = $this->input->post('email', true);
        $password = $this->input->post('password', true);
        $confirm_password = $this->input->post('confirm_password', true);

        // Validasi
        if (empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
            $this->session->set_flashdata('error', 'Semua field harus diisi!');
            redirect('auth/register');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->session->set_flashdata('error', 'Format email tidak valid!');
            redirect('auth/register');
        }

        if ($password !== $confirm_password) {
            $this->session->set_flashdata('error', 'Password tidak cocok!');
            redirect('auth/register');
        }

        if (strlen($password) < 6) {
            $this->session->set_flashdata('error', 'Password minimal 6 karakter!');
            redirect('auth/register');
        }

        // Register
        if ($this->User_model->register($username, $email, $password)) {
            $this->session->set_flashdata('success', 'Registrasi berhasil! Silakan login.');
            redirect('auth/login');
        } else {
            $this->session->set_flashdata('error', 'Username atau Email sudah digunakan!');
            redirect('auth/register');
        }
    }

    /**
     * Logout
     */
    public function logout() {
        // Hapus session login
        $this->session->unset_userdata(['username', 'email', 'logged_in', 'remember_me']);

        // Set flag logout dengan timestamp
        $this->session->set_userdata([
            'just_logged_out' => TRUE,
            'just_logged_out_time' => time()
        ]);

        // Cookie tetap ada (untuk populate form)
        // Tapi auto-login tidak akan aktif karena flag just_logged_out

        $this->session->set_flashdata('success', 'Anda telah logout.');
        redirect('auth/login');
    }
}