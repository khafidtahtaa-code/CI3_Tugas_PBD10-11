<?php
$judul = array(
    'berjalan' => 'KRS yang Diambil',
    'riwayat'  => 'Riwayat KRS',
    'rencana'  => 'Rencana KRS (Belum Diambil)',
);
?>
<main class="app-main">
    <div class="container-fluid px-3 px-lg-4 py-4">

        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-3">
            <div>
                <h1 class="h3 fw-bold mb-1"><?= html_escape((string) ($judul[$jenis] ?? 'KRS Mahasiswa')); ?></h1>
                <p class="text-secondary mb-0">Semester <?= (int) $smt; ?></p>
            </div>

            <select class="form-select w-auto" aria-label="Pilih semester"
                    onchange="location.href='<?= site_url('krs'); ?>/' + this.value">
                <?php if ($sekarang > 1): ?>
                <optgroup label="Riwayat">
                    <?php for ($i = 1; $i < $sekarang; $i++): ?>
                        <option value="<?= $i; ?>" <?= $i == $smt ? 'selected' : ''; ?>>Semester <?= $i; ?></option>
                    <?php endfor; ?>
                </optgroup>
                <?php endif; ?>

                <optgroup label="Semester berjalan">
                    <option value="<?= $sekarang; ?>" <?= $sekarang == $smt ? 'selected' : ''; ?>>Semester <?= $sekarang; ?></option>
                </optgroup>

                <?php if ($sekarang < 8): ?>
                <optgroup label="Semester atas">
                    <?php for ($i = $sekarang + 1; $i <= 8; $i++): ?>
                        <option value="<?= $i; ?>" <?= $i == $smt ? 'selected' : ''; ?>>Semester <?= $i; ?></option>
                    <?php endfor; ?>
                </optgroup>
                <?php endif; ?>
            </select>
        </div>

        <?php if ($jenis === 'rencana'): ?>
            <div class="alert alert-info py-2">Daftar ini mengikuti kurikulum dan belum diambil.</div>
        <?php endif; ?>

        <div class="card">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr><th>No</th><th>Kode</th><th>Mata Kuliah</th><th class="text-center">SKS</th></tr>
                    </thead>
                    <tbody>
                    <?php if (empty($rows)): ?>
                        <tr><td colspan="4" class="text-center text-secondary py-4">Tidak ada data.</td></tr>
                    <?php else: foreach ($rows as $i => $r): ?>
                        <tr>
                            <td><?= $i + 1; ?></td>
                            <td><?= html_escape($r['kode']); ?></td>
                            <td><?= html_escape($r['nama']); ?></td>
                            <td class="text-center"><?= (int) $r['sks']; ?></td>
                        </tr>
                    <?php endforeach; endif; ?>
                    </tbody>
                    <tfoot class="table-light">
                        <tr><th colspan="3" class="text-end">Total SKS</th>
                            <th class="text-center"><?= (int) $total_sks; ?></th></tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</main>