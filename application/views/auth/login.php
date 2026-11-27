<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>
    <link rel="stylesheet" href="<?= base_url('assets/bootstrap/css/bootstrap.min.css'); ?>">
</head>
<body class="bg-light">
<div class="container min-vh-100 d-flex align-items-center justify-content-center">
    <div class="card shadow-sm w-100" style="max-width: 24rem;">
        <div class="card-body p-4">
            <h1 class="h4 fw-bold text-center mb-4">Login Mahasiswa</h1>

            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-danger py-2"><?= html_escape($this->session->flashdata('error')); ?></div>
            <?php endif; ?>
            <?php if ($this->input->get('logout')): ?>
                <div class="alert alert-success py-2">Anda telah logout.</div>
            <?php endif; ?>
            <?php if (validation_errors()): ?>
                <div class="alert alert-danger py-2 small"><?= validation_errors('<div>', '</div>'); ?></div>
            <?php endif; ?>

            <?= form_open('login/proses'); ?>
                <div class="mb-3">
                    <label for="nim" class="form-label">NIM</label>
                    <input type="text" class="form-control" id="nim" name="nim" value="<?= set_value('nim'); ?>" autofocus>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password">
                </div>
                <button type="submit" class="btn btn-primary w-100">Login</button>
            <?= form_close(); ?>
        </div>
    </div>
</div>
</body>
</html>