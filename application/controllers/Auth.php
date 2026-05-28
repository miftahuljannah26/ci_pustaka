<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->library('session');
        $this->load->helper('url');
    }

    public function index() {
        $this->load->view('admin/login');
    }

    public function login() {
        $username = $this->input->post('username');
        $password = md5($this->input->post('password'));

        $admin = $this->db->where('username', $username)
                          ->where('password', $password)
                          ->get('admin')
                          ->row();

        if ($admin) {
            $this->session->set_userdata([
                'logged_in' => TRUE,
                'username'  => $admin->username
            ]);
            redirect('admin');
        } else {
            $this->session->set_flashdata('error', 'Username atau password salah!');
            redirect('auth');
        }
    }

    public function logout() {
        $this->session->sess_destroy();
        redirect('auth');
    }
}