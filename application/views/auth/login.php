<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Login - CI3 Auth</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css'); ?>">
</head>

<body>

<div class="auth-page">
    <div class="auth-card">

        <h3 class="auth-title">Welcome Back!</h3>
        <p class="auth-subtitle">Silakan masuk ke akun Anda</p>

        <?php if ($this->session->flashdata('success')): ?>
            <div class="alert alert-success">
                <?= $this->session->flashdata('success') ?>
            </div>
        <?php endif; ?>

        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-danger">
                <?= $this->session->flashdata('error') ?>
            </div>
        <?php endif; ?>

        <?= validation_errors('<div class="alert alert-danger">', '</div>') ?>

        <?= form_open('login') ?>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input
                    type="email"
                    name="email"
                    class="form-control"
                    placeholder="Masukkan email"
                    autocomplete="email"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input
                    type="password"
                    name="password"
                    class="form-control"
                    placeholder="Masukkan password"
                    autocomplete="current-password"
                    required
                >
            </div>

            <div class="text-end mb-3">
                <a href="<?= site_url('forgot-password'); ?>" class="auth-link">
                    Lupa password?
                </a>
            </div>

            <button type="submit" class="btn auth-btn w-100">
                Masuk
            </button>

        <?= form_close() ?>

        <p class="text-center mt-4 mb-0" style="font-size: 13px;">
            Belum punya akun?
            <a href="<?= site_url('register'); ?>" class="auth-link">
                Daftar sekarang
            </a>
        </p>

    </div>
</div>

</body>
</html>