<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Mahasiswa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css'); ?>">
</head>

<body>

<div class="mahasiswa-page">
    <div class="container">

        <!-- HEADER -->
        <div class="mahasiswa-header mb-4 d-flex justify-content-between align-items-center">
            <div>
                <h2>Data Mahasiswa</h2>
                <p>Kelola data mahasiswa dengan mudah.</p>
            </div>

            <button class="btn btn-outline-danger" id="btnLogout">
                Logout
            </button>
        </div>

        <!-- TABEL MAHASISWA -->
        <div class="mahasiswa-card">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5>Daftar Mahasiswa</h5>

                <button class="mahasiswa-btn" id="btnTambah">
                    + Tambah Mahasiswa
                </button>
            </div>

            <div class="table-responsive">
                <table id="tabelMahasiswa" class="table table-bordered table-hover w-100">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>NIM</th>
                            <th>Nama</th>
                            <th>Jurusan</th>
                            <th>Email</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>

        </div>
    </div>
</div>

<!-- MODAL TAMBAH DAN EDIT -->
<div class="modal fade" id="modalMahasiswa" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="judulModal">Tambah Mahasiswa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form id="formMahasiswa">
                <div class="modal-body">

                    <input type="hidden" name="id" id="id">

                    <div class="mb-3">
                        <label class="form-label">NIM</label>
                        <input type="text" name="nim" id="nim" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" name="nama" id="nama" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jurusan</label>
                        <input type="text" name="jurusan" id="jurusan" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" id="email" class="form-control" required>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="mahasiswa-btn" id="btnSimpan">Simpan</button>
                </div>
            </form>

        </div>
    </div>
</div>

<!-- MODAL HAPUS -->
<div class="modal fade" id="modalHapus" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Hapus Mahasiswa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                Apakah kamu yakin ingin menghapus data ini?
                <input type="hidden" id="hapus_id">
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger" id="btnHapus">Hapus</button>
            </div>

        </div>
    </div>
</div>

<!-- JAVASCRIPT -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.js"></script>

<script>
$(document).ready(function() {

    let modal = new bootstrap.Modal(document.getElementById('modalMahasiswa'));
    let modalHapus = new bootstrap.Modal(document.getElementById('modalHapus'));

    const tokenName = '<?= $this->security->get_csrf_token_name(); ?>';
    let tokenHash = '<?= $this->security->get_csrf_hash(); ?>';

    function csrf(data) {
        data[tokenName] = tokenHash;
        return data;
    }

    function perbaruiToken(res) {
        if (res.csrf_hash) {
            tokenHash = res.csrf_hash;
        }
    }

    // READ DATA
    let tabel = $('#tabelMahasiswa').DataTable({
        ajax: {
            url: '<?= site_url("mahasiswa/get_data"); ?>',
            type: 'GET',
            dataSrc: 'data'
        },

        columns: [
            { data: 'id' },
            { data: 'nim' },
            { data: 'nama' },
            { data: 'jurusan' },
            { data: 'email' },
            {
                data: null,
                orderable: false,
                render: function(data, type, row) {
                    return `
                        <button class="btn btn-warning btn-sm edit" data-id="${row.id}">Edit</button>
                        <button class="btn btn-danger btn-sm hapus" data-id="${row.id}">Hapus</button>
                    `;
                }
            }
        ]
    });

    // TAMBAH MAHASISWA
    $('#btnTambah').click(function() {
        $('#formMahasiswa')[0].reset();
        $('#id').val('');
        $('#judulModal').text('Tambah Mahasiswa');
        modal.show();
    });

    // SIMPAN DAN UPDATE
    $('#formMahasiswa').submit(function(e) {
        e.preventDefault();

        let id = $('#id').val();
        let url = id ? 'update' : 'create';

        let data = {};
        $(this).serializeArray().forEach(function(item) {
            data[item.name] = item.value;
        });

        $('#btnSimpan').prop('disabled', true);

        $.ajax({
            url: '<?= site_url("mahasiswa/"); ?>' + url,
            type: 'POST',
            data: csrf(data),
            dataType: 'json',

            success: function(res) {
                perbaruiToken(res);
                alert(res.pesan);

                if (res.status) {
                    modal.hide();
                    tabel.ajax.reload(null, false);
                }
            },

            error: function(xhr) {
                console.log(xhr.responseText);
                alert('Terjadi kesalahan saat menyimpan data.');
            },

            complete: function() {
                $('#btnSimpan').prop('disabled', false);
            }
        });
    });

    // EDIT MAHASISWA
    $('#tabelMahasiswa').on('click', '.edit', function() {
        let id = $(this).data('id');

        $.get(
            '<?= site_url("mahasiswa/get_by_id/"); ?>' + id,
            function(res) {
                perbaruiToken(res);

                if (res.status) {
                    $('#id').val(res.data.id);
                    $('#nim').val(res.data.nim);
                    $('#nama').val(res.data.nama);
                    $('#jurusan').val(res.data.jurusan);
                    $('#email').val(res.data.email);

                    $('#judulModal').text('Edit Mahasiswa');
                    modal.show();
                } else {
                    alert(res.pesan);
                }
            },
            'json'
        ).fail(function(xhr) {
            console.log(xhr.responseText);
            alert('Gagal mengambil data mahasiswa.');
        });
    });

    // PILIH DATA UNTUK DIHAPUS
    $('#tabelMahasiswa').on('click', '.hapus', function() {
        $('#hapus_id').val($(this).data('id'));
        modalHapus.show();
    });

    // HAPUS MAHASISWA
    $('#btnHapus').click(function() {
        let data = csrf({
            id: $('#hapus_id').val()
        });

        $.ajax({
            url: '<?= site_url("mahasiswa/delete"); ?>',
            type: 'POST',
            data: data,
            dataType: 'json',

            success: function(res) {
                perbaruiToken(res);
                alert(res.pesan);

                if (res.status) {
                    modalHapus.hide();
                    tabel.ajax.reload(null, false);
                }
            },

            error: function(xhr) {
                console.log(xhr.responseText);
                alert('Gagal menghapus data.');
            }
        });
    });

    // LOGOUT
    $('#btnLogout').click(function() {
        if (confirm('Apakah kamu yakin ingin logout?')) {

            $.ajax({
                url: '<?= site_url("logout"); ?>',
                type: 'POST',
                data: csrf({}),
                dataType: 'json',

                success: function(res) {
                    perbaruiToken(res);

                    if (res.status) {
                        window.location.href = res.redirect;
                    } else {
                        alert(res.pesan);
                    }
                },

                error: function(xhr) {
                    console.log(xhr.responseText);
                    alert('Logout gagal.');
                }
            });

        }
    });

});
</script>

</body>
</html>