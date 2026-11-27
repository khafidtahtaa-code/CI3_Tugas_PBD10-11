<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Akademik_model extends CI_Model {

    // KRS yang diambil mahasiswa pada semester tertentu (riwayat & berjalan)
    public function get_krs($nim, $semester)
    {
        return $this->db->select('m.kode, m.nama, m.sks')
            ->from('krs k')
            ->join('mata_kuliah m', 'm.kode = k.kode_mk')
            ->where('k.nim', $nim)
            ->where('k.semester', $semester)
            ->order_by('m.kode')
            ->get()->result_array();
    }

    // Daftar mata kuliah menurut kurikulum (untuk semester atas, belum diambil)
    public function get_kurikulum($semester)
    {
        return $this->db->select('kode, nama, sks')
            ->where('semester', $semester)
            ->order_by('kode')
            ->get('mata_kuliah')->result_array();
    }

    // Jadwal + rekap kehadiran
    public function get_jadwal($nim, $semester)
    {
        return $this->db->select('m.kode, m.nama, j.hari, j.jam_mulai, j.jam_selesai, j.ruang, j.dosen,
                IFNULL(h.hadir,0) AS hadir, IFNULL(h.izin,0) AS izin,
                IFNULL(h.sakit,0) AS sakit, IFNULL(h.alpha,0) AS alpha', FALSE)
            ->from('krs k')
            ->join('mata_kuliah m', 'm.kode = k.kode_mk')
            ->join('jadwal j', 'j.kode_mk = k.kode_mk')
            ->join('kehadiran h', 'h.kode_mk = k.kode_mk AND h.nim = k.nim', 'left')
            ->where('k.nim', $nim)
            ->where('k.semester', $semester)
            ->order_by("FIELD(j.hari,'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu')", '', FALSE)
            ->order_by('j.jam_mulai')
            ->get()->result_array();
    }

    // Keaktifan + IPS + total SKS per semester
    public function get_keaktifan($nim)
    {
        $sql = "SELECT k.semester, k.persen, k.ips,
                   (SELECT IFNULL(SUM(m.sks), 0)
                      FROM krs r
                      JOIN mata_kuliah m ON m.kode = r.kode_mk
                      WHERE r.nim = k.nim AND r.semester = k.semester) AS sks
             FROM keaktifan k
             WHERE k.nim = ?
             ORDER BY k.semester";

    return $this->db->query($sql, array($nim))->result_array();
    }

public function get_rekap_kehadiran($nim, $smt)
{
    return [
        'hadir' => 0,
        'izin'  => 0,
        'sakit' => 0,
        'alpha' => 0,
    ];
}


    // Nilai tugas; $kode diisi jika difilter per mata kuliah
    public function get_tugas($nim, $semester, $kode = NULL)
    {
        $this->db->select('m.kode, m.nama AS matkul, t.judul, t.nilai, t.tanggal')
            ->from('nilai_tugas t')
            ->join('mata_kuliah m', 'm.kode = t.kode_mk')
            ->join('krs k', 'k.kode_mk = t.kode_mk AND k.nim = t.nim')
            ->where('t.nim', $nim)
            ->where('k.semester', $semester);

        if ($kode) {
            $this->db->where('t.kode_mk', $kode);
        }

        return $this->db->order_by('m.kode')->order_by('t.tanggal')->get()->result_array();
    }
    
}