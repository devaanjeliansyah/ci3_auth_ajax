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

        <div id="pesan"></div>
        <div id="linkReset"></div>

        <?= form_open('forgot-password', ['id' => 'formForgotPassword']); ?>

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

            <button type="submit" class="btn auth-btn w-100" id="btnForgot">
                Buat Link Reset Password
            </button>

        <?= form_close(); ?>

        <p class="text-center mt-4 mb-0" style="font-size: 13px;">
            Ingat password?
            <a href="<?= site_url('login'); ?>" class="auth-link">
                Kembali ke Login
            </a>
        </p>

    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>
$(document).ready(function() {

    $('#formForgotPassword').submit(function(e) {
        e.preventDefault();

        $('#btnForgot').prop('disabled', true).text('Memproses...');

        $('#pesan').empty();
        $('#linkReset').empty();

        $.ajax({
            url: '<?= site_url("forgot-password"); ?>',
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',

            success: function(res) {

                $('#pesan').empty().append(
                    $('<div>')
                        .addClass('alert ' + (res.status ? 'alert-success' : 'alert-danger'))
                        .text(res.pesan)
                );

                if (res.status && res.reset_link) {
                    const link = $('<a>')
                        .attr('href', res.reset_link)
                        .addClass('reset-link')
                        .text(res.reset_link);

                    $('#linkReset').append(
                        $('<div>')
                            .addClass('alert alert-info mt-4')
                            .append($('<strong>').text('Link Reset Password: '))
                            .append(link)
                    );
                }
            },

            error: function() {
                $('#pesan').html(
                    '<div class="alert alert-danger">Terjadi kesalahan pada server.</div>'
                );
            },

            complete: function() {
                $('#btnForgot')
                    .prop('disabled', false)
                    .text('Buat Link Reset Password');
            }
        });
    });

});
</script>

</body>
</html>