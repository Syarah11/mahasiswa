<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {
    
    private $users_file;
    
    public function __construct() {
        parent::__construct();
        $this->users_file = APPPATH . 'data/users.txt';
        
        // Buat file jika belum ada
        if (!file_exists($this->users_file)) {
            if (!is_dir(APPPATH . 'data')) {
                mkdir(APPPATH . 'data', 0755, true);
            }
            file_put_contents($this->users_file, '');
        }
    }
    
    /**
     * Validasi login dengan username/email dan password
     * @return array|false - Return user data jika berhasil, false jika gagal
     */
    public function validate_login($username_or_email, $password) {
        if (!file_exists($this->users_file)) {
            return false;
        }
        
        $users = file($this->users_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        
        foreach ($users as $user) {
            $user_data = explode(",", $user);
            
            // Format: username,email,hashed_password
            if (count($user_data) == 3) {
                list($stored_username, $stored_email, $stored_password) = $user_data;
                
                // Cek apakah input adalah username atau email
                if ($stored_username == $username_or_email || $stored_email == $username_or_email) {
                    // Verifikasi password
                    if (password_verify($password, $stored_password)) {
                        return [
                            'username' => $stored_username,
                            'email' => $stored_email
                        ];
                    }
                }
            }
        }
        
        return false;
    }
    
    /**
     * Cek apakah username atau email sudah terdaftar
     */
    public function is_exists($username, $email) {
        if (!file_exists($this->users_file)) {
            return false;
        }
        
        $users = file($this->users_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        
        foreach ($users as $user) {
            $user_data = explode(",", $user);
            if (count($user_data) == 3) {
                list($stored_username, $stored_email, $stored_password) = $user_data;
                if ($stored_username == $username || $stored_email == $email) {
                    return true;
                }
            }
        }
        
        return false;
    }
    
    /**
     * Register user baru
     * Format: username,email,hashed_password
     */
    public function register($username, $email, $password) {
        // Cek duplikat
        if ($this->is_exists($username, $email)) {
            return false;
        }
        
        // Hash password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        // Format: username,email,hashed_password
        $data = $username . ',' . $email . ',' . $hashed_password . PHP_EOL;
        
        // Tulis ke file
        if (file_put_contents($this->users_file, $data, FILE_APPEND | LOCK_EX)) {
            return true;
        }
        
        return false;
    }
    
    /**
     * Get user by username
     */
    public function get_user($username) {
        if (!file_exists($this->users_file)) {
            return null;
        }
        
        $users = file($this->users_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        
        foreach ($users as $user) {
            $user_data = explode(",", $user);
            if (count($user_data) == 3) {
                list($stored_username, $stored_email, $stored_password) = $user_data;
                if ($stored_username == $username) {
                    return [
                        'username' => $stored_username,
                        'email' => $stored_email
                    ];
                }
            }
        }
        
        return null;
    }
}