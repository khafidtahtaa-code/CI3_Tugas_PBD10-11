<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Jadwal extends Auth_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('akademik_model');
    }

    public function index()
    {
        $rows = $this->akademik_model->get_jadwal(
            $this->session->userdata('nim'),
            (int) $this->session->userdata('semester')
        );

        // Kelompokkan per hari: $per_hari['Senin'] = array(...)
        $per_hari = array();
        foreach ($rows as $r) {
            $per_hari[$r['hari']][] = $r;
        }

        $this->render('jadwal/index', array(
            'title'       => 'Jadwal Kuliah',
            'active_menu' => 'jadwal',
            'per_hari'    => $per_hari,
        ));
    }
}