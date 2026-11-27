<?php
$smt = (int) $this->session->userdata('semester');
$data_grafik = array();
foreach ($per_semester as $s) {
    $data_grafik[] = array('smt' => (int) $s['semester'], 'hadir' => (int) $s['persen']);
}
$warna_status = array('Berlangsung' => 'success', 'Selesai' => 'secondary', 'Akan datang' => 'primary');
?>
<main class="app-main">
    <div class="container-fluid px-3 px-lg-4 py-4">

        <!-- Banner sapaan (nama & status dari session) -->
        <div class="card border-0 text-white mb-4"
             style="background: linear-gradient(135deg, #0d6efd 0%, #0a2a66 100%);">
            <div class="card-body p-4 d-flex flex-wrap align-items-center gap-3">
                <span class="avatar-initials avatar-lg"><?= avatar_initials($this->session->userdata('nama')); ?></span>
                <div class="flex-grow-1">
                    <div class="small opacity-75"><?= html_escape($tanggal); ?></div>
                    <h1 class="h3 fw-bold mb-1"><?= $sapaan; ?>, <?= html_escape($this->session->userdata('nama')); ?></h1>
                    <div class="small opacity-75">
                        NIM <?= html_escape($this->session->userdata('nim')); ?> &middot;
                        <?= html_escape($this->session->userdata('prodi')); ?> &middot;
                        Semester <?= $smt; ?>
                    </div>
                </div>
                <div class="text-md-end">
                    <?= status_badge($this->session->userdata('status')); ?>
                    <div class="mt-2 small opacity-75">IPK saat ini</div>
                    <div class="h3 fw-bold mb-0"><?= $ipk !== NULL ? number_format($ipk, 2) : '-'; ?></div>
                </div>
            </div>
        </div>

        <!-- Kartu statistik -->
        <div class="row g-3 mb-4">
            <div class="col-sm-6 col-xl-3">
                <div class="card stat-card h-100"><div class="card-body d-flex justify-content-between gap-3">
                    <div>
                        <p class="text-secondary small text-uppercase fw-semibold mb-2">Semester</p>
                        <h2 class="display-6 fw-bold mb-1"><?= $smt; ?></h2>
                        <span class="small text-secondary">dari 8 semester</span>
                    </div>
                    <span class="stat-icon bg-primary bg-opacity-10 text-primary"><i class="bi bi-mortarboard"></i></span>
                </div></div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card stat-card h-100"><div class="card-body d-flex justify-content-between gap-3">
                    <div>
                        <p class="text-secondary small text-uppercase fw-semibold mb-2">Mata Kuliah</p>
                        <h2 class="display-6 fw-bold mb-1"><?= count($krs); ?></h2>
                        <span class="small text-secondary"><?= (int) $total_sks; ?> SKS diambil</span>
                    </div>
                    <span class="stat-icon bg-success bg-opacity-10 text-success"><i class="bi bi-journal-text"></i></span>
                </div></div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card stat-card h-100"><div class="card-body d-flex justify-content-between gap-3">
                    <div>
                        <p class="text-secondary small text-uppercase fw-semibold mb-2">IPK</p>
                        <h2 class="display-6 fw-bold mb-1"><?= $ipk !== NULL ? number_format($ipk, 2) : '-'; ?></h2>
                        <span class="small text-secondary">sampai semester <?= $smt - 1; ?></span>
                    </div>
                    <span class="stat-icon bg-warning bg-opacity-10 text-warning"><i class="bi bi-award"></i></span>
                </div></div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card stat-card h-100"><div class="card-body d-flex justify-content-between gap-3">
                    <div>
                        <p class="text-secondary small text-uppercase fw-semibold mb-2">Kehadiran</p>
                        <h2 class="display-6 fw-bold mb-1"><?= (int) $persen_hadir; ?>%</h2>
                        <span class="small text-secondary">semester ini</span>
                    </div>
                    <span class="stat-icon bg-info bg-opacity-10 text-info"><i class="bi bi-person-check"></i></span>
                </div></div>
            </div>
        </div>

        <!-- Jadwal hari ini & KRS semester ini -->
        <div class="row g-3 mb-4">
            <div class="col-lg-7">
                <div class="card h-100">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span class="fw-semibold"><i class="bi bi-calendar-event me-2"></i>Jadwal Hari Ini (<?= html_escape($hari_ini); ?>)</span>
                        <a href="<?= site_url('jadwal'); ?>" class="small text-decoration-none">Semua jadwal</a>
                    </div>
                    <?php if (empty($jadwal_hari_ini)): ?>
                        <div class="card-body text-center text-secondary py-5">
                            <i class="bi bi-emoji-smile fs-1 d-block mb-2"></i>
                            Tidak ada kuliah hari ini.
                        </div>
                    <?php else: ?>
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr><th>Jam</th><th>Mata Kuliah</th><th>Ruang</th><th>Dosen</th><th class="text-center">Status</th></tr>
                            </thead>
                            <tbody>
                            <?php foreach ($jadwal_hari_ini as $j): ?>
                                <tr>
                                    <td class="text-nowrap"><?= substr($j['jam_mulai'], 0, 5); ?> - <?= substr($j['jam_selesai'], 0, 5); ?></td>
                                    <td><?= html_escape($j['kode'] . ' - ' . $j['nama']); ?></td>
                                    <td><?= html_escape($j['ruang']); ?></td>
                                    <td><?= html_escape($j['dosen']); ?></td>
                                    <td class="text-center">
                                        <span class="badge text-bg-<?= $warna_status[$j['status']]; ?>"><?= $j['status']; ?></span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card h-100">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span class="fw-semibold"><i class="bi bi-journal-text me-2"></i>KRS Semester <?= $smt; ?></span>
                        <a href="<?= site_url('krs'); ?>" class="small text-decoration-none">Detail</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr><th>Kode</th><th>Mata Kuliah</th><th class="text-center">SKS</th></tr>
                            </thead>
                            <tbody>
                            <?php if (empty($krs)): ?>
                                <tr><td colspan="3" class="text-center text-secondary py-4">Belum ada KRS.</td></tr>
                            <?php else: foreach ($krs as $k): ?>
                                <tr>
                                    <td><?= html_escape($k['kode']); ?></td>
                                    <td><?= html_escape($k['nama']); ?></td>
                                    <td class="text-center"><?= (int) $k['sks']; ?></td>
                                </tr>
                            <?php endforeach; endif; ?>
                            </tbody>
                            <tfoot class="table-light">
                                <tr><th colspan="2" class="text-end">Total SKS</th><th class="text-center"><?= (int) $total_sks; ?></th></tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kehadiran & IP per semester -->
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
            <h2 class="h5 fw-bold mb-0">Kehadiran dan IP per Semester</h2>
            <div class="small">
                <span class="me-3"><i class="bi bi-circle-fill text-primary"></i> Hadir</span>
                <span><i class="bi bi-circle-fill text-danger"></i> Tidak hadir</span>
            </div>
        </div>
        <div class="row g-3">
            <?php foreach ($per_semester as $s): ?>
            <div class="col-6 col-md-4 col-xl">
                <div class="card h-100 text-center">
                    <div class="card-body">
                        <div class="fw-semibold mb-2">Semester <?= (int) $s['semester']; ?></div>
                        <div style="position: relative; height: 130px;">
                            <canvas id="grafik-<?= (int) $s['semester']; ?>"></canvas>
                        </div>
                        <div class="mt-3 small text-secondary">IP Semester</div>
                        <?php if ($s['ips'] === NULL): ?>
                            <span class="badge text-bg-warning">Dalam proses</span>
                        <?php else: ?>
                            <div class="h4 fw-bold mb-0"><?= number_format($s['ips'], 2); ?></div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
    <script>
    // Menulis persen hadir di tengah lingkaran
    var teksTengah = {
        id: 'teksTengah',
        afterDraw: function (chart) {
            var a = chart.chartArea;
            var ctx = chart.ctx;
            ctx.save();
            ctx.font = 'bold 18px sans-serif';
            ctx.fillStyle = getComputedStyle(document.body).color;
            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';
            ctx.fillText(chart.data.datasets[0].data[0] + '%', (a.left + a.right) / 2, (a.top + a.bottom) / 2);
            ctx.restore();
        }
    };

    <?= 'var dataGrafik = ' . json_encode($data_grafik) . ';'; ?>

    dataGrafik.forEach(function (d) {
        new Chart(document.getElementById('grafik-' + d.smt), {
            type: 'doughnut',
            data: {
                labels: ['Hadir', 'Tidak hadir'],
                datasets: [{
                    data: [d.hadir, 100 - d.hadir],
                    backgroundColor: ['#0d6efd', '#dc3545'],
                    borderWidth: 0
                }]
            },
            options: {
                maintainAspectRatio: false,
                cutout: '70%',
                plugins: { legend: { display: false } }
            },
            plugins: [teksTengah]
        });
    });
    </script>
</main>