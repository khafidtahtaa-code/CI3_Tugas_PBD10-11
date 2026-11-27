<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Krs extends Auth_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('akademik_model');
    }

    public function index($smt = NULL)
    {
        $nim      = $this->session->userdata('nim');
        $sekarang = (int) $this->session->userdata('semester');
        $smt      = ($smt === NULL) ? $sekarang : (int) $smt;

        if ($smt < 1 || $smt > 8) {
            redirect('krs');
        }

        if ($smt < $sekarang) {
            $jenis = 'riwayat';
            $rows  = $this->akademik_model->get_krs($nim, $smt);
        } elseif ($smt == $sekarang) {
            $jenis = 'berjalan';
            $rows  = $this->akademik_model->get_krs($nim, $smt);
        } else {
            $jenis = 'rencana';
            $rows  = $this->akademik_model->get_kurikulum($smt);
        }

        $this->render('krs/index', array(
            'title'       => 'KRS',
            'active_menu' => 'krs',
            'smt'         => $smt,
            'sekarang'    => $sekarang,
            'jenis'       => $jenis,
            'rows'        => $rows,
            'total_sks'   => array_sum(array_column($rows, 'sks')),
        ));
    }
}