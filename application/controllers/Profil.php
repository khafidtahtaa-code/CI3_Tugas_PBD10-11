<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Controller Profil
 *
 * Menampilkan dan mengubah profil mahasiswa menggunakan komponen Card, Grid,
 * Form, dan Button Bootstrap.
 */
class Profil extends Auth_Controller {

	public function index()
	{
		// Data default biodata lengkap mahasiswa & alamat (sesuaikan jika perlu)
		$default_profil = array(
			'nim'           => '20240002',
			'nama'          => 'Muhammad Khafid',
			'universitas'   => 'Universitas Oxford',
			'fakultas'      => 'Fakultas Teknologi',
			'prodi'         => 'Teknik Informatika',
			'jenjang'       => 'Sarjana (S1)',
			'angkatan'      => '2024',
			'semester'      => 'Semester 5 (Ganjil 2026/2027)',
			'status'        => 'Aktif',
			'dosen_wali'    => 'Prof. Hendra Saputra, M.Kom.',
			'ttl'           => 'Kuningan, 14 Mei 2005',
			'jenis_kelamin' => 'Laki-laki',
			'agama'         => 'Islam',
			'email'         => 'm.khafid@student.ofd.uk',
			'telepon'       => '0833-4567-8999',
			'alamat_jalan'  => 'Jl. Kamulawan No. 04, RT 003 / RW 002',
			'desa'          => 'Cigugur',
			'kecamatan'     => 'Cigugur',
			'kabupaten'     => 'Kabupaten Kuningan',
			'provinsi'      => 'Jawa Barat',
			'kode_pos'      => '45552',
			'bio'           => 'Mahasiswa aktif Fakultas Teknologi Universitas Oxford berfokus pada perancangan dan pengembang robot.',
		);

		// Ambil data dari session jika sebelumnya sudah diedit oleh user
		$profil = $this->session->userdata('profil_custom');
		if (!is_array($profil))
		{
			$profil = $default_profil;
		}
		else
		{
			$profil = array_merge($default_profil, $profil);
		}

		// Proses simpan perubahan profil ke session (mode demo tanpa ubah struktur DB)
		if ($this->input->method() === 'post')
		{
			$profil_baru = array(
				'nama'          => trim((string) $this->input->post('nama', TRUE)),
				'universitas'   => trim((string) $this->input->post('universitas', TRUE)),
				'fakultas'      => trim((string) $this->input->post('fakultas', TRUE)),
				'prodi'         => trim((string) $this->input->post('prodi', TRUE)),
				'dosen_wali'    => trim((string) $this->input->post('dosen_wali', TRUE)),
				'ttl'           => trim((string) $this->input->post('ttl', TRUE)),
				'jenis_kelamin' => trim((string) $this->input->post('jenis_kelamin', TRUE)),
				'agama'         => trim((string) $this->input->post('agama', TRUE)),
				'email'         => trim((string) $this->input->post('email', TRUE)),
				'telepon'       => trim((string) $this->input->post('telepon', TRUE)),
				'alamat_jalan'  => trim((string) $this->input->post('alamat_jalan', TRUE)),
				'desa'          => trim((string) $this->input->post('desa', TRUE)),
				'kecamatan'     => trim((string) $this->input->post('kecamatan', TRUE)),
				'kabupaten'     => trim((string) $this->input->post('kabupaten', TRUE)),
				'provinsi'      => trim((string) $this->input->post('provinsi', TRUE)),
				'kode_pos'      => trim((string) $this->input->post('kode_pos', TRUE)),
				'bio'           => trim((string) $this->input->post('bio', TRUE)),
			);

			$this->session->set_userdata('profil_custom', array_merge($profil, $profil_baru));
			$this->session->set_flashdata(
				'success',
				'Perubahan biodata profil berhasil diperbarui.'
			);

			redirect('profil');
		}

		$data = array(
			'title'       => 'Profil Mahasiswa',
			'active_menu' => 'profil',
			'profil'      => $profil,
		);

		$this->load->view('templates/header', $data);
		$this->load->view('templates/navbar', $data);
		$this->load->view('templates/sidebar', $data);
		$this->load->view('profil/index', $data);
		$this->load->view('templates/footer', $data);
		$this->load->view('templates/scripts', $data);
	}
}