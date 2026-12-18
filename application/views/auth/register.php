<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register - CI3 Auth</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css'); ?>">
</head>

<body>
<div class="auth-page">
    <div class="auth-card">

        <h3 class="auth-title">Create Account</h3>
        <p class="auth-subtitle">Silakan daftarkan akun baru Anda</p>

        <div id="pesan"></div>

        <?= form_open('register', ['id' => 'formRegister']); ?>

            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="name" class="form-control"
                    placeholder="Masukkan nama lengkap" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control"
                    placeholder="Masukkan email" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control"
                    placeholder="Minimal 6 karakter" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Konfirmasi Password</label>
                <input type="password" name="passconf" class="form-control"
                    placeholder="Ulangi password" required>
            </div>

            <button type="submit" id="btnRegister" class="btn auth-btn w-100">
                Daftar Sekarang
            </button>

        <?= form_close(); ?>

        <p class="text-center mt-4 mb-0" style="font-size: 13px;">
            Sudah punya akun?
            <a href="<?= site_url('login'); ?>" class="auth-link">
                Login sekarang
            </a>
        </p>

    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>
$(document).ready(function() {

    $('#formRegister').submit(function(e) {
        e.preventDefault();

        $('#btnRegister').prop('disabled', true).text('Memproses...');

        $.ajax({
            url: '<?= site_url("register"); ?>',
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',

            success: function(res) {
                if (res.status) {
                    $('#pesan').html(
                        '<div class="alert alert-success"></div>'
                    );

                    $('#pesan .alert').text(res.pesan);

                    $('#formRegister')[0].reset();

                    setTimeout(function() {
                        window.location.href = res.redirect;
                    }, 1000);

                } else {
                    $('#pesan').html(
                        '<div class="alert alert-danger"></div>'
                    );

                    $('#pesan .alert').text(res.pesan);
                }
            },

            error: function(xhr, status, error) {
                console.log('Status HTTP:', xhr.status);
                console.log('Status AJAX:', status);
                console.log('Error:', error);
                console.log('Respons Server:', xhr.responseText);

                $('#pesan').html(
                    '<div class="alert alert-danger"></div>'
                );

                $('#pesan .alert').text(
                    'Error HTTP: ' + xhr.status +
                    ' | ' + status +
                    ' | ' + error
                );
            },

            complete: function() {
                $('#btnRegister').prop('disabled', false)
                    .text('Daftar Sekarang');
            }
        });
    });

});
</script>

</body>
</html>