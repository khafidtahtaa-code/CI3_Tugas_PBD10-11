<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends Auth_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('akademik_model');
    }

    public function index()
    {
        $nim = $this->session->userdata('nim');
        $smt = (int) $this->session->userdata('semester');

        $per_semester = $this->akademik_model->get_keaktifan($nim);
        $krs          = $this->akademik_model->get_krs($nim, $smt);
        $jadwal       = $this->akademik_model->get_jadwal($nim, $smt);
        $rekap        = $this->akademik_model->get_rekap_kehadiran($nim, $smt);

        // =========================================================================
        // ATUR IP PER SEMESTER, IPK, DAN KEHADIRAN SESUAI KEINGINAN
        // Catatan:
        // - Isi angka (misalnya 3.40) untuk semester yang sudah ada nilainya
        // - Isi NULL untuk semester yang ingin tampil "Dalam proses"
        // =========================================================================
        $ips_custom = array(
            1 => 3.35,   // Semester 1 (indeks 0)
            2 => 3.42,   // Semester 2 (indeks 1)
            3 => 3.28,   // Semester 3 (indeks 2)
            4 => 3.50,   // Semester 4 (indeks 3)
            5 => NULL,   // Semester 5 (indeks 4) -> "Dalam proses"
        );

        if (!empty($per_semester)) {
            foreach ($per_semester as $idx => $s) {
                $no_smt = isset($s['semester']) ? (int) $s['semester'] : ($idx + 1);
                if (array_key_exists($no_smt, $ips_custom)) {
                    $per_semester[$idx]['ips'] = $ips_custom[$no_smt];
                }
            }
        }

        // IPK kumulatif = jumlah(IPS x SKS) / jumlah(SKS), hanya semester yang sudah selesai (IPS !== NULL)
        $mutu = 0; $sks_selesai = 0;
        foreach ($per_semester as $s) {
            if ($s['ips'] !== NULL) {
                $sks_item     = isset($s['sks']) ? (float) $s['sks'] : 0;
                $mutu        += (float) $s['ips'] * $sks_item;
                $sks_selesai += $sks_item;
            }
        }
        $ipk = $sks_selesai > 0 ? round($mutu / $sks_selesai, 2) : NULL;

        // Jika ingin memaksa angka IPK tertentu yang lebih wajar, ubah/aktifkan baris di bawah:
        // $ipk = 3.39;

        // Kehadiran semester berjalan & persenan di dalam grafik
        $rekap        = array('hadir' => 12, 'izin' => 1, 'sakit' => 1, 'alpha' => 0);
        $total_absen  = array_sum($rekap);
        $persen_hadir = $total_absen > 0 ? round($rekap['hadir'] / $total_absen * 100) : 0;
        // =========================================================================

        // Tanggal, sapaan, dan jadwal hari ini (WIB)
        $now   = new DateTime('now', new DateTimeZone('Asia/Jakarta'));
        $hari  = array(1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu', 7 => 'Minggu');
        $bulan = array(1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                       'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember');

        $hari_ini = $hari[(int) $now->format('N')];
        $tanggal  = $hari_ini . ', ' . $now->format('j') . ' ' . $bulan[(int) $now->format('n')] . ' ' . $now->format('Y');

        $jam = (int) $now->format('G');
        if ($jam < 11)      { $sapaan = 'Selamat pagi'; }
        elseif ($jam < 15)  { $sapaan = 'Selamat siang'; }
        elseif ($jam < 18)  { $sapaan = 'Selamat sore'; }
        else                { $sapaan = 'Selamat malam'; }

        $sekarang = $now->format('H:i');
        $jadwal_hari_ini = array();
        foreach ($jadwal as $j) {
            if ($j['hari'] !== $hari_ini) {
                continue;
            }
            $mulai   = substr($j['jam_mulai'], 0, 5);
            $selesai = substr($j['jam_selesai'], 0, 5);
            if ($sekarang < $mulai)         { $j['status'] = 'Akan datang'; }
            elseif ($sekarang <= $selesai)  { $j['status'] = 'Berlangsung'; }
            else                            { $j['status'] = 'Selesai'; }
            $jadwal_hari_ini[] = $j;
        }

        $this->render('dashboard/index', array(
            'title'           => 'Dashboard',
            'active_menu'     => 'dashboard',
            'sapaan'          => $sapaan,
            'tanggal'         => $tanggal,
            'hari_ini'        => $hari_ini,
            'per_semester'    => $per_semester,
            'ipk'             => $ipk,
            'krs'             => $krs,
            'total_sks'       => array_sum(array_column($krs, 'sks')),
            'persen_hadir'    => $persen_hadir,
            'jadwal_hari_ini' => $jadwal_hari_ini,
        ));
    }
}