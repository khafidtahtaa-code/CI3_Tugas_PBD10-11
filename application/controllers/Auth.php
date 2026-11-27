<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->helper('form');
        $this->load->library('form_validation');
        $this->load->model('auth_model');
    }

    public function index()
    {
        if ($this->session->userdata('logged_in')) {
            redirect('dashboard');
        }
        $this->load->view('auth/login');
    }

    public function login()
    {
        if ($this->input->method() !== 'post') {
            redirect('login');
        }

        $this->form_validation->set_rules('nim', 'NIM', 'required|trim|numeric');
        $this->form_validation->set_rules('password', 'Password', 'required');

        if ($this->form_validation->run() === FALSE) {
            $this->load->view('auth/login');
            return;
        }

        $mhs = $this->auth_model->get_by_nim($this->input->post('nim', TRUE));

        if (!$mhs || !password_verify($this->input->post('password'), $mhs->password)) {
            $this->session->set_flashdata('error', 'NIM atau password salah.');
            redirect('login');
        }

        $this->session->sess_regenerate(TRUE);
        $this->session->set_userdata(array(
            'logged_in' => TRUE,
            'nim'       => $mhs->nim,
            'nama'      => $mhs->nama,
            'prodi'     => $mhs->prodi,
            'status'    => $mhs->status,
            'semester'  => (int) $mhs->semester,
        ));

        redirect('dashboard');
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('login?logout=1');
    }
}