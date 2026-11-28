<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Dashboard - CI3 Auth</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css'); ?>">
</head>

<body>

<div class="dashboard-page">

    <div class="dashboard-card">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="fw-bold mb-0" style="color: #142D4E;">
                CI3 AUTH
            </h5>

            <span class="dashboard-label mb-0">
                Dashboard
            </span>
        </div>

        <hr>

        <div class="mt-4">

            <h2 class="dashboard-name">
                Halo, <?= html_escape($this->session->userdata('user_name')); ?>!
            </h2>

            <p class="text-muted mt-2">
                Kamu berhasil login ke dalam sistem.
            </p>
        </div>

        <div class="dashboard-info">

            <h6 class="fw-bold mb-3" style="color: #142D4E;">
                Informasi Akun
            </h6>

            <p class="mb-2">
                <strong>Nama:</strong>
                <?= html_escape($this->session->userdata('user_name')); ?>
            </p>

            <p class="mb-0">
                <strong>Email:</strong>
                <?= html_escape($this->session->userdata('user_email')); ?>
            </p>

        </div>

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

            <span class="text-muted" style="font-size: 12px;">
                Authentication System | CodeIgniter 3
            </span>

            <a href="<?= site_url('logout'); ?>" class="logout-btn">
                Logout
            </a>

        </div>

    </div>

</div>

</body>
</html>