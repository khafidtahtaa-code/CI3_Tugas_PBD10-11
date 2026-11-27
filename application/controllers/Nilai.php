<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Nilai extends Auth_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('akademik_model');
    }

    public function index($kode = NULL)
    {
        $nim = $this->session->userdata('nim');
        $smt = (int) $this->session->userdata('semester');

        // Daftar mata kuliah semester ini (isi dropdown filter)
        $matkul = $this->akademik_model->get_krs($nim, $smt);

        // Kode yang bukan milik mahasiswa ini ditolak
        if ($kode !== NULL && !in_array($kode, array_column($matkul, 'kode'), TRUE)) {
            redirect('nilai');
        }

        // Kelompokkan tugas per mata kuliah
        $per_matkul = array();
        foreach ($this->akademik_model->get_tugas($nim, $smt, $kode) as $t) {
            $per_matkul[$t['kode'] . ' - ' . $t['matkul']][] = $t;
        }

        $this->render('nilai/index', array(
            'title'       => 'Nilai Tugas',
            'active_menu' => 'nilai',
            'matkul'      => $matkul,
            'kode'        => $kode,
            'per_matkul'  => $per_matkul,
        ));
    }
}