<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Forgot Password - CI3 Auth</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css'); ?>">
</head>

<body>

<div class="auth-page">
    <div class="auth-card">

        <h3 class="auth-title">Forgot Password?</h3>

        <p class="auth-subtitle">
            Masukkan email yang terdaftar untuk membuat link reset password.
        </p>

        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-danger">
                <?= $this->session->flashdata('error'); ?>
            </div>
        <?php endif; ?>

        <?php if ($this->session->flashdata('success')): ?>
            <div class="alert alert-success">
                <?= $this->session->flashdata('success'); ?>
            </div>
        <?php endif; ?>

        <?= validation_errors('<div class="alert alert-danger">', '</div>'); ?>

        <?= form_open('forgot-password'); ?>

            <div class="mb-3">
                <label class="form-label">Email Terdaftar</label>

                <input
                    type="email"
                    name="email"
                    class="form-control"
                    placeholder="Masukkan email Anda"
                    required
                >
            </div>

            <button type="submit" class="btn auth-btn w-100">
                Buat Link Reset Password
            </button>

        <?= form_close(); ?>

        <?php if ($this->session->flashdata('reset_link')): ?>
            <div class="alert alert-info mt-4">
                <strong>Link Reset Password:</strong>

             <a
             href="<?= html_escape($this->session->flashdata('reset_link')); ?>"
                class="reset-link"
            >
                <?= html_escape($this->session->flashdata('reset_link')); ?>
            </a>
            </div>
        <?php endif; ?>

        <p class="text-center mt-4 mb-0" style="font-size: 13px;">
            Ingat password?
            <a href="<?= site_url('login'); ?>" class="auth-link">
                Kembali ke Login
            </a>
        </p>

    </div>
</div>

</body>
</html>