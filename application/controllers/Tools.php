<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tools extends CI_Controller {

    // Buka: /index.php/tools/cek/NIM/PASSWORD
    public function cek($nim = '', $password = '')
    {
        $this->load->database();
        /** @var CI_DB_query_builder $db */
        $db  = $this->db;
        $row = $this->db->get_where('mahasiswa', array('nim' => $nim))->row();

        if (!$row) {
            exit('NIM <b>' . html_escape($nim) . '</b> TIDAK ditemukan di tabel mahasiswa.');
        }

        echo 'NIM ditemukan: ' . html_escape($row->nama) . '<br>';
        echo 'Status: ' . html_escape($row->status) . '<br>';
        echo 'Awal hash: ' . html_escape(substr($row->password, 0, 7)) . ' (harus $2y$10$)<br>';
        echo 'Panjang hash: ' . strlen($row->password) . ' (harus 60)<br>';
        echo 'Password cocok? ' . (password_verify($password, $row->password) ? 'YA' : 'TIDAK');
    }

    public function buat($password = '')
    {
        echo password_hash($password, PASSWORD_DEFAULT);
    }

}
