<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Reset Password - CI3 Auth</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css'); ?>">
</head>

<body>

<div class="auth-page">
    <div class="auth-card">

        <h3 class="auth-title">Reset Password</h3>

        <p class="auth-subtitle">
            Silakan buat password baru untuk akun Anda.
        </p>

        <?= validation_errors('<div class="alert alert-danger">', '</div>'); ?>

        <?= form_open(current_url()); ?>

            <div class="mb-3">
                <label class="form-label">Password Baru</label>

                <input
                    type="password"
                    name="password"
                    class="form-control"
                    placeholder="Masukkan password baru"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Konfirmasi Password</label>

                <input
                    type="password"
                    name="passconf"
                    class="form-control"
                    placeholder="Ulangi password baru"
                    required
                >
            </div>

            <button type="submit" class="btn auth-btn w-100">
                Simpan Password Baru
            </button>

        <?= form_close(); ?>

        <p class="text-center mt-4 mb-0" style="font-size: 13px;">
            <a href="<?= site_url('login'); ?>" class="auth-link">
                Kembali ke Login
            </a>
        </p>

    </div>
</div>

</body>
</html>