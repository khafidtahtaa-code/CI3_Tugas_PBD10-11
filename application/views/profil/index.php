<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$alamat_lengkap = implode(', ', array_filter(array(
	$profil['alamat_jalan'],
	'Desa ' . $profil['desa'],
	'Kec. ' . $profil['kecamatan'],
	$profil['kabupaten'],
	$profil['provinsi'] . ' ' . $profil['kode_pos'],
)));
?>
<main class="app-main">
	<div class="container-fluid px-3 px-lg-4 py-4">

		<!-- Judul halaman -->
		<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
			<div>
				<h1 class="h3 fw-bold mb-1">Profil Mahasiswa</h1>
				<p class="text-secondary mb-0">Biodata lengkap akademik, kontak pribadi, dan alamat domisili mahasiswa.</p>
			</div>
			<a href="<?= site_url('dashboard'); ?>" class="btn btn-outline-secondary d-inline-flex align-items-center gap-2">
				<i class="bi bi-arrow-left"></i> Kembali ke Dashboard
			</a>
		</div>

		<!-- Breadcrumb -->
		<nav aria-label="breadcrumb" class="mt-3">
			<ol class="breadcrumb">
				<li class="breadcrumb-item"><a href="<?= site_url('dashboard'); ?>">Dashboard</a></li>
				<li class="breadcrumb-item active" aria-current="page">Profil</li>
			</ol>
		</nav>

		<?php if ($this->session->flashdata('success')): ?>
			<div class="alert alert-success alert-dismissible fade show d-flex align-items-start gap-2 mt-3" role="alert">
				<i class="bi bi-check-circle-fill mt-1"></i>
				<div><?= html_escape($this->session->flashdata('success')); ?></div>
				<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
			</div>
		<?php endif; ?>

		<div class="row g-3 mt-1">

			<!-- Kolom Kiri: Kartu Ringkasan Profil, Akademik & Alamat -->
			<div class="col-lg-4">
				<div class="card text-center mb-3">
					<div class="card-body p-4">
						<span class="avatar-initials avatar-lg mx-auto mb-3"><?= avatar_initials($profil['nama']); ?></span>
						<h2 class="h5 fw-bold mb-1"><?= html_escape($profil['nama']); ?></h2>
						<p class="text-primary fw-medium small mb-1"><?= html_escape($profil['prodi']); ?></p>
						<p class="text-secondary small mb-2">
							<?= html_escape($profil['fakultas']); ?><br>
							<?= html_escape($profil['universitas']); ?>
						</p>
						<?= status_badge($profil['status']); ?>

						<?php if (!empty($profil['bio'])): ?>
							<p class="text-secondary small mt-3 mb-0"><?= html_escape($profil['bio']); ?></p>
						<?php endif; ?>

						<hr class="my-4">
						<div class="d-grid gap-2 text-start small">
							<div class="d-flex align-items-center gap-2">
								<i class="bi bi-hash text-primary"></i>
								<span class="text-secondary">NIM:</span>
								<span class="fw-semibold"><?= html_escape($profil['nim']); ?></span>
							</div>
							<div class="d-flex align-items-center gap-2">
								<i class="bi bi-envelope text-primary"></i>
								<span class="text-secondary">Email:</span>
								<a href="mailto:<?= html_escape($profil['email']); ?>" class="text-decoration-none text-truncate">
									<?= html_escape($profil['email']); ?>
								</a>
							</div>
							<div class="d-flex align-items-center gap-2">
								<i class="bi bi-telephone text-primary"></i>
								<span class="text-secondary">No. HP:</span>
								<span class="fw-semibold"><?= html_escape($profil['telepon']); ?></span>
							</div>
							<div class="d-flex align-items-start gap-2">
								<i class="bi bi-geo-alt text-primary mt-1"></i>
								<div>
									<span class="text-secondary">Alamat:</span>
									<span class="fw-semibold"><?= html_escape($alamat_lengkap); ?></span>
								</div>
							</div>
						</div>
					</div>
				</div>

				<div class="card mb-3">
					<div class="card-header py-3">
						<h2 class="h6 fw-bold mb-0"><i class="bi bi-mortarboard me-1 text-primary"></i> Informasi Akademik</h2>
					</div>
					<ul class="list-group list-group-flush small">
						<li class="list-group-item d-flex justify-content-between gap-2">
							<span class="text-secondary">Perguruan Tinggi</span>
							<span class="fw-semibold text-end"><?= html_escape($profil['universitas']); ?></span>
						</li>
						<li class="list-group-item d-flex justify-content-between gap-2">
							<span class="text-secondary">Fakultas</span>
							<span class="fw-semibold text-end"><?= html_escape($profil['fakultas']); ?></span>
						</li>
						<li class="list-group-item d-flex justify-content-between gap-2">
							<span class="text-secondary">Program Studi</span>
							<span class="fw-semibold text-end"><?= html_escape($profil['prodi']); ?> (<?= html_escape($profil['jenjang']); ?>)</span>
						</li>
						<li class="list-group-item d-flex justify-content-between gap-2">
							<span class="text-secondary">Angkatan</span>
							<span class="fw-semibold"><?= html_escape($profil['angkatan']); ?></span>
						</li>
						<li class="list-group-item d-flex justify-content-between gap-2">
							<span class="text-secondary">Semester</span>
							<span class="fw-semibold text-end"><?= html_escape($profil['semester']); ?></span>
						</li>
						<li class="list-group-item d-flex justify-content-between gap-2">
							<span class="text-secondary">Dosen Wali</span>
							<span class="fw-semibold text-end"><?= html_escape($profil['dosen_wali']); ?></span>
						</li>
						<li class="list-group-item d-flex justify-content-between align-items-center">
							<span class="text-secondary">Status</span>
							<?= status_badge($profil['status']); ?>
						</li>
					</ul>
				</div>

				<div class="card">
					<div class="card-header py-3">
						<h2 class="h6 fw-bold mb-0"><i class="bi bi-person-vcard me-1 text-primary"></i> Biodata Pribadi</h2>
					</div>
					<ul class="list-group list-group-flush small">
						<li class="list-group-item d-flex justify-content-between gap-2">
							<span class="text-secondary">Tempat, Tgl Lahir</span>
							<span class="fw-semibold text-end"><?= html_escape($profil['ttl']); ?></span>
						</li>
						<li class="list-group-item d-flex justify-content-between gap-2">
							<span class="text-secondary">Jenis Kelamin</span>
							<span class="fw-semibold"><?= html_escape($profil['jenis_kelamin']); ?></span>
						</li>
						<li class="list-group-item d-flex justify-content-between gap-2">
							<span class="text-secondary">Agama</span>
							<span class="fw-semibold"><?= html_escape($profil['agama']); ?></span>
						</li>
					</ul>
				</div>
			</div>

			<!-- Kolom Kanan: Form Edit Lengkap Biodata Kampus & Alamat -->
			<div class="col-lg-8">
				<div class="card">
					<div class="card-header d-flex justify-content-between align-items-center py-3">
						<h2 class="h6 fw-bold mb-0">Edit Biodata & Alamat Mahasiswa</h2>
						<span class="badge text-bg-light border">Profil Lengkap</span>
					</div>
					<div class="card-body p-3 p-lg-4">
						<form action="<?= site_url('profil'); ?>" method="post" class="needs-validation" novalidate>

							<!-- Bagian 1: Identitas & Kontak -->
							<h3 class="h6 fw-bold text-primary mb-3">1. Identitas Pribadi & Kontak</h3>
							<div class="row g-3">
								<div class="col-md-6">
									<label for="profil-nama" class="form-label">Nama Lengkap</label>
									<input type="text" class="form-control" id="profil-nama" name="nama" autocomplete="name"
										value="<?= html_escape($profil['nama']); ?>" required>
									<div class="invalid-feedback">Nama wajib diisi.</div>
								</div>

								<div class="col-md-6">
									<label for="profil-nim" class="form-label">NIM</label>
									<input type="text" class="form-control" id="profil-nim" name="nim" autocomplete="off"
										value="<?= html_escape($profil['nim']); ?>" readonly>
									<div class="form-text">NIM tidak dapat diubah melalui halaman ini.</div>
								</div>

								<div class="col-md-4">
									<label for="profil-ttl" class="form-label">Tempat, Tanggal Lahir</label>
									<input type="text" class="form-control" id="profil-ttl" name="ttl"
										value="<?= html_escape($profil['ttl']); ?>" required>
								</div>

								<div class="col-md-4">
									<label for="profil-jk" class="form-label">Jenis Kelamin</label>
									<select class="form-select" id="profil-jk" name="jenis_kelamin" required>
										<option value="Laki-laki" <?= $profil['jenis_kelamin'] === 'Laki-laki' ? 'selected' : ''; ?>>Laki-laki</option>
										<option value="Perempuan" <?= $profil['jenis_kelamin'] === 'Perempuan' ? 'selected' : ''; ?>>Perempuan</option>
									</select>
								</div>

								<div class="col-md-4">
									<label for="profil-agama" class="form-label">Agama</label>
									<select class="form-select" id="profil-agama" name="agama" required>
										<?php foreach (array('Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu') as $agm): ?>
											<option value="<?= $agm; ?>" <?= $profil['agama'] === $agm ? 'selected' : ''; ?>><?= $agm; ?></option>
										<?php endforeach; ?>
									</select>
								</div>

								<div class="col-md-6">
									<label for="profil-email" class="form-label">Email</label>
									<input type="email" class="form-control" id="profil-email" name="email" autocomplete="email"
										value="<?= html_escape($profil['email']); ?>" required>
									<div class="invalid-feedback">Masukkan email yang valid.</div>
								</div>

								<div class="col-md-6">
									<label for="profil-telepon" class="form-label">Nomor HP / WhatsApp</label>
									<input type="tel" class="form-control" id="profil-telepon" name="telepon" autocomplete="tel"
										value="<?= html_escape($profil['telepon']); ?>" pattern="[0-9+\-\s]{8,20}" required>
									<div class="invalid-feedback">Masukkan nomor telepon yang valid.</div>
								</div>

								<div class="col-12">
									<label for="profil-bio" class="form-label">Ringkasan Diri / Minat Akademik</label>
									<textarea class="form-control" id="profil-bio" name="bio" rows="2"><?= html_escape($profil['bio']); ?></textarea>
								</div>
							</div>

							<hr class="my-4">

							<!-- Bagian 2: Data Kampus -->
							<h3 class="h6 fw-bold text-primary mb-3">2. Data Akademik Kampus</h3>
							<div class="row g-3">
								<div class="col-md-6">
									<label for="profil-univ" class="form-label">Universitas</label>
									<input type="text" class="form-control" id="profil-univ" name="universitas"
										value="<?= html_escape($profil['universitas']); ?>" required>
								</div>

								<div class="col-md-6">
									<label for="profil-fakultas" class="form-label">Fakultas</label>
									<select class="form-select" id="profil-fakultas" name="fakultas" required>
										<?php foreach (array(
											'Fakultas Teknologi',
											'Fakultas Keguruan dan Ilmu Pendidikan',
											'Fakultas Bisnis dan Hukum',
											'Fakultas Pertanian',
										) as $fak): ?>
											<option value="<?= $fak; ?>" <?= $profil['fakultas'] === $fak ? 'selected' : ''; ?>><?= $fak; ?></option>
										<?php endforeach; ?>
									</select>
								</div>

								<div class="col-md-6">
									<label for="profil-prodi" class="form-label">Program Studi</label>
									<select class="form-select" id="profil-prodi" name="prodi" required>
										<?php foreach (array(
											'Informatika',
											'Teknik Informatika',
											'Sistem Informasi',
											'Teknik Elektro',
											'Teknik Biomedis',
											'Arsitektur',
											'Gizi',
											'Teknologi Rekayasa Elektro-medis',
										) as $prd): ?>
											<option value="<?= $prd; ?>" <?= $profil['prodi'] === $prd ? 'selected' : ''; ?>><?= $prd; ?></option>
										<?php endforeach; ?>
									</select>
									<div class="invalid-feedback">Pilih program studi.</div>
								</div>

								<div class="col-md-6">
									<label for="profil-doswal" class="form-label">Dosen Wali</label>
									<input type="text" class="form-control" id="profil-doswal" name="dosen_wali"
										value="<?= html_escape($profil['dosen_wali']); ?>">
								</div>
							</div>

							<hr class="my-4">

							<!-- Bagian 3: Alamat Lengkap -->
							<h3 class="h6 fw-bold text-primary mb-3">3. Alamat Domisili / Asal</h3>
							<div class="row g-3">
								<div class="col-12">
									<label for="profil-jalan" class="form-label">Alamat Jalan / Dusun / RT & RW</label>
									<input type="text" class="form-control" id="profil-jalan" name="alamat_jalan" autocomplete="street-address"
										value="<?= html_escape($profil['alamat_jalan']); ?>" required>
									<div class="invalid-feedback">Alamat jalan wajib diisi.</div>
								</div>

								<div class="col-md-6">
									<label for="profil-desa" class="form-label">Desa / Kelurahan</label>
									<input type="text" class="form-control" id="profil-desa" name="desa"
										value="<?= html_escape($profil['desa']); ?>" required>
								</div>

								<div class="col-md-6">
									<label for="profil-kecamatan" class="form-label">Kecamatan</label>
									<input type="text" class="form-control" id="profil-kecamatan" name="kecamatan"
										value="<?= html_escape($profil['kecamatan']); ?>" required>
								</div>

								<div class="col-md-5">
									<label for="profil-kabupaten" class="form-label">Kabupaten / Kota</label>
									<input type="text" class="form-control" id="profil-kabupaten" name="kabupaten"
										value="<?= html_escape($profil['kabupaten']); ?>" required>
								</div>

								<div class="col-md-5">
									<label for="profil-provinsi" class="form-label">Provinsi</label>
									<input type="text" class="form-control" id="profil-provinsi" name="provinsi"
										value="<?= html_escape($profil['provinsi']); ?>" required>
								</div>

								<div class="col-md-2">
									<label for="profil-kodepos" class="form-label">Kode Pos</label>
									<input type="text" class="form-control" id="profil-kodepos" name="kode_pos"
										value="<?= html_escape($profil['kode_pos']); ?>" pattern="[0-9]{5}" required>
								</div>
							</div>

							<div class="alert alert-info d-flex align-items-start gap-2 mt-4 mb-0 small" role="alert">
								<i class="bi bi-info-circle-fill mt-1"></i>
								<div>
									Perubahan pada halaman ini disimpan sementara ke dalam session aplikasi selama sesi login berlangsung.
								</div>
							</div>

							<hr class="my-4">

							<div class="d-flex flex-column flex-sm-row gap-2 justify-content-end">
								<button type="reset" class="btn btn-outline-secondary">
									<i class="bi bi-arrow-counterclockwise me-1"></i> Reset
								</button>
								<button type="submit" class="btn btn-primary">
									<i class="bi bi-save me-1"></i> Simpan Perubahan
								</button>
							</div>
						</form>
					</div>
				</div>
			</div>

		</div>
	</div>
</main>