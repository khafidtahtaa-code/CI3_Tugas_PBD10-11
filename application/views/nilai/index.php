<style>
    /* Semua tabel nilai memakai lebar kolom yang sama */
    .tabel-nilai { table-layout: fixed; width: 100%; min-width: 480px; }
    .tabel-nilai th, .tabel-nilai td { vertical-align: middle; }
    .tabel-nilai td:first-child { overflow: hidden; text-overflow: ellipsis; }
</style>

<main class="app-main">
    <div class="container-fluid px-3 px-lg-4 py-4">

        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-3">
            <div>
                <h1 class="h3 fw-bold mb-1">Nilai Tugas</h1>
                <p class="text-secondary mb-0">Semester <?= (int) $this->session->userdata('semester'); ?></p>
            </div>

            <select class="form-select w-auto" aria-label="Filter mata kuliah"
                    onchange="location.href='<?= site_url('nilai'); ?>' + (this.value ? '/' + this.value : '')">
                <option value="">Semua mata kuliah</option>
                <?php foreach ($matkul as $m): ?>
                    <option value="<?= html_escape($m['kode']); ?>" <?= $kode === $m['kode'] ? 'selected' : ''; ?>>
                        <?= html_escape($m['kode'] . ' - ' . $m['nama']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <?php if (empty($per_matkul)): ?>
            <div class="alert alert-secondary">Belum ada nilai tugas.</div>
        <?php endif; ?>

        <?php foreach ($per_matkul as $nama => $tugas): ?>
        <?php $rata = array_sum(array_column($tugas, 'nilai')) / count($tugas); ?>
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span class="fw-semibold"><?= html_escape($nama); ?></span>
                <span class="badge text-bg-primary">Rata-rata <?= number_format($rata, 1); ?></span>
            </div>
            <div class="table-responsive">
                <table class="table tabel-nilai mb-0">
                    <colgroup>
                        <col style="width: 55%;">  <!-- Tugas -->
                        <col style="width: 25%;">  <!-- Tanggal -->
                        <col style="width: 20%;">  <!-- Nilai -->
                    </colgroup>
                    <thead class="table-light">
                        <tr>
                            <th>Tugas</th>
                            <th>Tanggal</th>
                            <th class="text-center">Nilai</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($tugas as $t): ?>
                        <tr>
                            <td><?= html_escape($t['judul']); ?></td>
                            <td><?= date('d/m/Y', strtotime($t['tanggal'])); ?></td>
                            <td class="text-center fw-semibold"><?= number_format($t['nilai'], 0); ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</main>