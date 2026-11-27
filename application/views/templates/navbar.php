<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>
<!-- Navbar atas: komponen Bootstrap navbar dengan warna navy custom -->
<nav class="navbar topbar px-2 px-lg-3" aria-label="Navigasi utama">
	<div class="container-fluid px-0">

		<!-- Tombol ini hanya tampil di mobile/tablet untuk membuka sidebar offcanvas -->
		<button class="btn btn-outline-light btn-sm d-lg-none me-2" type="button"
			data-bs-toggle="offcanvas" data-bs-target="#sidebarMenu"
			aria-controls="sidebarMenu" aria-label="Buka menu navigasi">
			<i class="bi bi-list fs-5"></i>
		</button>

		<a class="navbar-brand d-flex align-items-center gap-2 text-white me-0" href="<?= site_url('dashboard'); ?>">
			<span class="brand-mark"><i class="bi bi-mortarboard-fill"></i></span>
			<span class="d-none d-sm-inline fw-semibold">Student Management</span>
			<span class="d-inline d-sm-none fw-semibold">SMS</span>
		</a>

		<div class="ms-auto d-flex align-items-center gap-2 gap-lg-3">
			<span class="topbar-info d-none d-xl-inline-flex align-items-center gap-2">
				<i class="bi bi-calendar3"></i>
				<span>Semester Ganjil 2026/2027</span>
			</span>

			<!-- Dropdown notifikasi statis (contoh komponen Bootstrap) -->
			<div class="dropdown">
				<button class="btn btn-icon btn-outline-light position-relative" type="button"
					data-bs-toggle="dropdown" aria-expanded="false" aria-label="Notifikasi, 3 pesan baru">
					<i class="bi bi-bell"></i>
					<span class="position-absolute top-0 start-100 translate-middle badge rounded-pill text-bg-danger">3</span>
				</button>
				<ul class="dropdown-menu dropdown-menu-end shadow-sm" style="min-width: 18rem;">
					<li><h6 class="dropdown-header">Notifikasi</h6></li>
					<li><a class="dropdown-item" href="<?= site_url('nilai'); ?>">Nilai tugas anda telah diputuskan.</a></li>
					<li><a class="dropdown-item" href="<?= site_url('jadwal'); ?>">Rekap kehadiran mata kuliah anda telah diperbarui</a></li>
					<li><hr class="dropdown-divider"></li>
					<li><a class="dropdown-item text-center small" href="<?= site_url('dashboard'); ?>">Lihat dashboard</a></li>
				</ul>
			</div>

			<!-- Dropdown profil pengguna -->
			<div class="dropdown">
				<button class="btn btn-user dropdown-toggle d-flex align-items-center gap-2" type="button"
					data-bs-toggle="dropdown" aria-expanded="false">
					<span class="avatar-initials avatar-sm"><?= avatar_initials($this->session->userdata('nama')); ?></span>
					<span class="d-none d-md-inline text-start lh-sm">
						<span class="d-block small fw-semibold"><?= html_escape($this->session->userdata('nama')); ?></span>
						<span class="d-block text-white-50" style="font-size: .72rem;">Mahasiswa &middot; <?= html_escape($this->session->userdata('status')); ?></span>
					</span>
				</button>
<ul class="dropdown-menu dropdown-menu-end shadow-sm">
    <li><h6 class="dropdown-header">Akun</h6></li>
    <li>
        <a class="dropdown-item" href="<?= site_url('profil'); ?>">
            <i class="bi bi-person me-2"></i>Profil Saya
        </a>
    </li>
    <li><hr class="dropdown-divider"></li>
    <li>
        <a class="dropdown-item text-danger" href="<?= site_url('logout'); ?>" onclick="return confirm('Yakin ingin keluar?');">
            <i class="bi bi-box-arrow-right me-2"></i>Logout
        </a>
    </li>
</ul>
			</div>
		</div>
	</div>
</nav>
