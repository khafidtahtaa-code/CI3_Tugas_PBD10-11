<style>
    /* Semua tabel jadwal memakai lebar kolom yang sama */
    .tabel-jadwal { table-layout: fixed; width: 100%; min-width: 760px; }
    .tabel-jadwal th, .tabel-jadwal td { vertical-align: middle; }
    .tabel-jadwal td:nth-child(2),
    .tabel-jadwal td:nth-child(4) { overflow: hidden; text-overflow: ellipsis; }
</style>

<main class="app-main">
    <div class="container-fluid px-3 px-lg-4 py-4">
        <h1 class="h3 fw-bold mb-1">Jadwal Kuliah</h1>
        <p class="text-secondary">Teknik Informatika &middot; Semester <?= (int) $this->session->userdata('semester'); ?></p>

        <?php if (empty($per_hari)): ?>
            <div class="alert alert-secondary">Belum ada jadwal.</div>
        <?php endif; ?>

        <?php foreach ($per_hari as $hari => $list): ?>
        <div class="card mb-3">
            <div class="card-header fw-semibold"><?= html_escape($hari); ?></div>
            <div class="table-responsive">
                <table class="table tabel-jadwal mb-0">
                    <colgroup>
                        <col style="width: 13%;">  <!-- Jam -->
                        <col style="width: 29%;">  <!-- Mata kuliah -->
                        <col style="width: 12%;">  <!-- Ruang -->
                        <col style="width: 22%;">  <!-- Dosen -->
                        <col style="width: 6%;">   <!-- Hadir -->
                        <col style="width: 6%;">   <!-- Izin -->
                        <col style="width: 6%;">   <!-- Sakit -->
                        <col style="width: 6%;">   <!-- Alpha -->
                    </colgroup>
                    <thead class="table-light">
                        <tr>
                            <th>Jam</th>
                            <th>Mata Kuliah</th>
                            <th>Ruang</th>
                            <th>Dosen</th>
                            <th class="text-center">Hadir</th>
                            <th class="text-center">Izin</th>
                            <th class="text-center">Sakit</th>
                            <th class="text-center">Alpha</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($list as $r): ?>
                        <tr>
                            <td class="text-nowrap"><?= substr($r['jam_mulai'], 0, 5); ?> - <?= substr($r['jam_selesai'], 0, 5); ?></td>
                            <td><?= html_escape($r['kode'] . ' - ' . $r['nama']); ?></td>
                            <td><?= html_escape($r['ruang']); ?></td>
                            <td><?= html_escape($r['dosen']); ?></td>
                            <td class="text-center"><span class="badge text-bg-success"><?= (int) $r['hadir']; ?>x</span></td>
                            <td class="text-center"><span class="badge text-bg-info"><?= (int) $r['izin']; ?>x</span></td>
                            <td class="text-center"><span class="badge text-bg-warning"><?= (int) $r['sakit']; ?>x</span></td>
                            <td class="text-center"><span class="badge text-bg-danger"><?= (int) $r['alpha']; ?>x</span></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</main>