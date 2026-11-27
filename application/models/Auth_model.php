<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth_model extends CI_Model {

    public function get_by_nim($nim)
    {
        return $this->db->get_where('mahasiswa', array('nim' => $nim))->row();
    }
}