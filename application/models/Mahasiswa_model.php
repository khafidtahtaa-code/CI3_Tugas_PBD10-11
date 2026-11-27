<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Mahasiswa_model
 *
 * Model sederhana yang menyediakan data mahasiswa dummy.
 * Praktikum ini sengaja tidak menggunakan database agar fokus
 * pembelajaran tetap pada integrasi Bootstrap dan pemisahan template.
 */
class Mahasiswa_model extends CI_Model {

	/**
	 * Seluruh data mahasiswa dummy.
	 *
	 * @return array
	 */
	public function get_all()
	{
		return $this->data_mahasiswa();
	}

	/**
	 * Mengambil sejumlah data terbaru (diurutkan dari NIM terbesar).
	 *
	 * @param int $limit
	 * @return array
	 */
	public function get_latest($limit = 7)
	{
		$mahasiswa = $this->data_mahasiswa();

		// Saring hanya data yang statusnya aktif.
		$mahasiswa = array_filter($mahasiswa, function ($item) {
			return isset($item['status']) && strtolower($item['status']) === 'aktif';
		});

		// Urutkan dari NIM terbesar, lalu ambil sejumlah $limit data.
		usort($mahasiswa, function ($a, $b) {
			return strcmp($b['nim'], $a['nim']);
		});

		return array_slice($mahasiswa, 0, (int) $limit);
	}

	/**
	 * Mengambil data mahasiswa dengan pagination sederhana.
	 *
	 * @param int $limit
	 * @param int $offset
	 * @return array
	 */
	public function get_paginated($limit, $offset)
	{
		return array_slice($this->data_mahasiswa(), (int) $offset, (int) $limit);
	}

	/**
	 * Menghitung seluruh mahasiswa.
	 *
	 * @return int
	 */
	public function count_all()
	{
		return count($this->data_mahasiswa());
	}

	/**
	 * Menghitung mahasiswa berdasarkan status.
	 *
	 * @param string $status
	 * @return int
	 */
	public function count_by_status($status)
	{
		$jumlah = 0;

		foreach ($this->data_mahasiswa() as $row)
		{
			if ($row['status'] === $status)
			{
				$jumlah++;
			}
		}

		return $jumlah;
	}

	/**
	 * Data dummy mahasiswa.
	 *
	 * Pada aplikasi nyata, method ini diganti dengan query database,
	 * misalnya: $this->db->get('mahasiswa')->result_array();
	 *
	 * @return array
	 */
	private function data_mahasiswa()
	{
		return array(
			array(
				'nim'    => '20240001',
				'nama'   => 'Muhammad Khafid',
				'prodi'  => 'Teknik Informatika',
				'email'  => 'm.khafid@example.com',
				'status' => 'Lulus',
			),
			array(
				'nim'    => '20240002',
				'nama'   => 'Budiono Santoso',
				'prodi'  => 'Sistem Informasi',
				'email'  => 'budi.santoso@example.com',
				'status' => 'Aktif',
			),
			array(
				'nim'    => '20240003',
				'nama'   => 'Citra Lestari',
				'prodi'  => 'Teknik Komputer',
				'email'  => 'citra.lestari@example.com',
				'status' => 'Cuti',
			),
			array(
				'nim'    => '20240004',
				'nama'   => 'Dinda Sulasman',
				'prodi'  => 'Teknik Informatika',
				'email'  => 'din.sulasman@example.com',
				'status' => 'Lulus',
			),
			array(
				'nim'    => '20240005',
				'nama'   => 'Eko Riyanto',
				'prodi'  => 'Sistem Informasi',
				'email'  => 'eko.riyantoo@example.com',
				'status' => 'Aktif',
			),
			array(
				'nim'    => '20240006',
				'nama'   => 'Vanika Zahria',
				'prodi'  => 'Teknologi Informasi',
				'email'  => 'vanika.zahria@example.com',
				'status' => 'Non-Aktif',
			),
			array(
				'nim'    => '20240007',
				'nama'   => 'Gilang Ramadhan',
				'prodi'  => 'Teknik Informatika',
				'email'  => 'gilang.ramadhan@example.com',
				'status' => 'Aktif',
			),
			array(
				'nim'    => '20240008',
				'nama'   => 'Hana Perimata',
				'prodi'  => 'Sistem Informasi',
				'email'  => 'hana.perimata@example.com',
				'status' => 'Aktif',
			),
			array(
				'nim'    => '20240009',
				'nama'   => 'Muhammad Irfan',
				'prodi'  => 'Teknik Komputer',
				'email'  => 'muh.irfan@example.com',
				'status' => 'Cuti',
			),
			array(
				'nim'    => '20240010',
				'nama'   => 'Jihan Aprilia',
				'prodi'  => 'Teknologi Informasi',
				'email'  => 'jihan.aprill@example.com',
				'status' => 'Aktif',
			),
			array(
				'nim'    => '20240011',
				'nama'   => 'Kurniawan Adnan',
				'prodi'  => 'Teknik Informatika',
				'email'  => 'kurniawan.ad@example.com',
				'status' => 'Lulus',
			),
			array(
				'nim'    => '20240012',
				'nama'   => 'Wulan Rahmawati',
				'prodi'  => 'Sistem Informasi',
				'email'  => 'wulan.rahma@example.com',
				'status' => 'Aktif',
			),
			array(
				'nim'    => '20240013',
				'nama'   => 'Ahmad Rizky Pratama',
				'prodi'  => 'Teknik Komputer',
				'email'  => 'rizky.pratama@example.com',
				'status' => 'Aktif',
			),
			array(
				'nim'    => '20240014',
				'nama'   => 'Nabila Zahra Ningtias',
				'prodi'  => 'Teknologi Informasi',
				'email'  => 'nabila.zahraa@example.com',
				'status' => 'Non-Aktif',
			),
		);
	}
}
