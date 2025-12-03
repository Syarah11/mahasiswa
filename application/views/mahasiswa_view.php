<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background-color: #f5f5f5;
            padding: 30px 0;
        }
        .card {
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            border-radius: 8px;
            border: 1px solid #e0e0e0;
        }
        .card-header {
            background-color: #fff;
            border-bottom: 2px solid #0d6efd;
            padding: 20px;
            border-radius: 8px 8px 0 0;
        }
        .card-header h3 {
            color: #333;
            margin: 0;
        }
        .table-hover tbody tr:hover {
            background-color: #f8f9fa;
        }
        .table-success {
            background-color: #d1e7dd !important;
            transition: background-color 0.3s ease;
        }
        .btn-action {
            padding: 5px 15px;
            font-size: 14px;
        }
        .modal-header {
            background-color: #0d6efd;
            color: white;
        }
        .page-title {
            color: #333;
            margin-bottom: 25px;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h3><i class="bi bi-people-fill me-2 text-primary"></i><?= $title ?></h3>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
                        <i class="bi bi-plus-circle me-1"></i> Tambah Mahasiswa
                    </button>
                </div>
            </div>
            <div class="card-body">
                <!-- Alert Message -->
                <div id="alertMessage"></div>

                <!-- Tabel Data -->
                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle" id="tableMahasiswa">
                        <thead class="table-primary">
                            <tr>
                                <th width="5%" class="text-center">No</th>
                                <th width="35%">Nama</th>
                                <th width="20%">NIM</th>
                                <th width="25%">Program Studi</th>
                                <th width="15%" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(empty($mahasiswa)): ?>
                                <tr>
                                    <td colspan="5" class="text-center">
                                        <div class="alert alert-info mb-0">
                                            <i class="bi bi-info-circle me-2"></i>
                                            Belum ada data mahasiswa. Silakan tambah data baru.
                                        </div>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php $no = 1; foreach($mahasiswa as $mhs): ?>
                                <tr>
                                    <td class="text-center"><?= $no++ ?></td>
                                    <td><i class="bi bi-person-fill text-primary me-2"></i><?= $mhs->nama ?></td>
                                    <td><?= $mhs->nim ?></td>
                                    <td><?= $mhs->prodi ?></td>
                                    <td class="text-center">
                                        <button class="btn btn-warning btn-sm btn-action btn-edit" 
                                                data-id="<?= $mhs->id ?>"
                                                title="Edit">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </button>
                                        <button class="btn btn-danger btn-sm btn-action btn-delete" 
                                                data-id="<?= $mhs->id ?>"
                                                title="Hapus">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                
                <?php if(!empty($mahasiswa)): ?>
                <div class="mt-3">
                    <small class="text-muted">
                        <i class="bi bi-info-circle me-1"></i>
                        Total: <?= count($mahasiswa) ?> mahasiswa
                    </small>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Modal Tambah -->
    <div class="modal fade" id="modalTambah" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-person-plus-fill me-2"></i>Tambah Mahasiswa</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form id="formTambah">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="nama" class="form-label"><i class="bi bi-person me-1"></i>Nama Lengkap</label>
                            <input type="text" class="form-control" id="nama" name="nama" required>
                        </div>
                        <div class="mb-3">
                            <label for="nim" class="form-label"><i class="bi bi-credit-card me-1"></i>NIM</label>
                            <input type="text" class="form-control" id="nim" name="nim" required>
                        </div>
                        <div class="mb-3">
                            <label for="prodi" class="form-label"><i class="bi bi-book me-1"></i>Program Studi</label>
                            <select class="form-select" id="prodi" name="prodi" required>
                                <option value="">-- Pilih Program Studi --</option>
                                <option value="Teknik Informatika">Teknik Informatika</option>
                                <option value="Sistem Informasi">Sistem Informasi</option>
                                <option value="Teknik Komputer">Teknik Komputer</option>
                                <option value="Teknologi Informasi">Teknologi Informasi</option>
                                <option value="Manajemen Informatika">Manajemen Informatika</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="bi bi-x-circle me-1"></i>Batal
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i>Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Edit -->
    <div class="modal fade" id="modalEdit" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-pencil-square me-2"></i>Edit Mahasiswa</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form id="formEdit">
                    <input type="hidden" id="edit_id" name="id">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="edit_nama" class="form-label"><i class="bi bi-person me-1"></i>Nama Lengkap</label>
                            <input type="text" class="form-control" id="edit_nama" name="nama" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit_nim" class="form-label"><i class="bi bi-credit-card me-1"></i>NIM</label>
                            <input type="text" class="form-control" id="edit_nim" name="nim" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit_prodi" class="form-label"><i class="bi bi-book me-1"></i>Program Studi</label>
                            <select class="form-select" id="edit_prodi" name="prodi" required>
                                <option value="">-- Pilih Program Studi --</option>
                                <option value="Teknik Informatika">Teknik Informatika</option>
                                <option value="Sistem Informasi">Sistem Informasi</option>
                                <option value="Teknik Komputer">Teknik Komputer</option>
                                <option value="Teknologi Informasi">Teknologi Informasi</option>
                                <option value="Manajemen Informatika">Manajemen Informatika</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="bi bi-x-circle me-1"></i>Batal
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i>Update
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        const baseUrl = '<?= base_url() ?>';

        // Show Alert
        function showAlert(type, message) {
            const alertHtml = `
                <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                    <i class="bi bi-${type === 'success' ? 'check-circle-fill' : 'exclamation-triangle-fill'} me-2"></i>
                    ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            `;
            $('#alertMessage').html(alertHtml);
            
            // Auto hide after 5 seconds
            setTimeout(() => {
                $('.alert').fadeOut();
            }, 5000);
        }

        // Form Tambah - Submit
        $('#formTambah').on('submit', function(e) {
            e.preventDefault();
            
            $.ajax({
                url: baseUrl + 'mahasiswa/simpan',
                type: 'POST',
                data: $(this).serialize(),
                dataType: 'json',
                success: function(response) {
                    if(response.status === 'success') {
                        $('#modalTambah').modal('hide');
                        showAlert('success', response.message);
                        // Reload data dengan AJAX
                        loadTableData();
                        $('#formTambah')[0].reset();
                    } else {
                        showAlert('danger', response.message);
                    }
                },
                error: function() {
                    showAlert('danger', 'Terjadi kesalahan saat menyimpan data!');
                }
            });
        });

        // Button Edit - Click
        $(document).on('click', '.btn-edit', function() {
            const id = $(this).data('id');
            
            $.ajax({
                url: baseUrl + 'mahasiswa/get_mahasiswa/' + id,
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    $('#edit_id').val(data.id);
                    $('#edit_nama').val(data.nama);
                    $('#edit_nim').val(data.nim);
                    $('#edit_prodi').val(data.prodi);
                    $('#modalEdit').modal('show');
                }
            });
        });

        // Form Edit - Submit
        $('#formEdit').on('submit', function(e) {
            e.preventDefault();
            
            $.ajax({
                url: baseUrl + 'mahasiswa/update',
                type: 'POST',
                data: $(this).serialize(),
                dataType: 'json',
                success: function(response) {
                    if(response.status === 'success') {
                        $('#modalEdit').modal('hide');
                        showAlert('success', response.message);
                        
                        // Update data di tabel langsung tanpa reload
                        const id = $('#edit_id').val();
                        const nama = $('#edit_nama').val();
                        const nim = $('#edit_nim').val();
                        const prodi = $('#edit_prodi').val();
                        
                        // Cari row yang sesuai dan update
                        const row = $(`.btn-edit[data-id="${id}"]`).closest('tr');
                        row.find('td:eq(1)').html(`<i class="bi bi-person-fill text-primary me-2"></i>${nama}`);
                        row.find('td:eq(2)').text(nim);
                        row.find('td:eq(3)').text(prodi);
                        
                        // Highlight row yang di-update
                        row.addClass('table-success');
                        setTimeout(() => {
                            row.removeClass('table-success');
                        }, 2000);
                        
                        $('#formEdit')[0].reset();
                    } else {
                        showAlert('danger', response.message);
                    }
                },
                error: function() {
                    showAlert('danger', 'Terjadi kesalahan saat mengupdate data!');
                }
            });
        });

        // Button Delete - Click
        $(document).on('click', '.btn-delete', function() {
            if(confirm('Yakin ingin menghapus data mahasiswa ini?')) {
                const id = $(this).data('id');
                const row = $(this).closest('tr');
                
                $.ajax({
                    url: baseUrl + 'mahasiswa/delete/' + id,
                    type: 'POST',
                    dataType: 'json',
                    success: function(response) {
                        if(response.status === 'success') {
                            showAlert('success', response.message);
                            
                            // Hapus row dari tabel dengan animasi
                            row.fadeOut(400, function() {
                                $(this).remove();
                                
                                // Update nomor urut
                                updateRowNumbers();
                                
                                // Cek jika tidak ada data
                                if($('#tableMahasiswa tbody tr').length === 0) {
                                    const emptyRow = `
                                        <tr>
                                            <td colspan="5" class="text-center">
                                                <div class="alert alert-info mb-0">
                                                    <i class="bi bi-info-circle me-2"></i>
                                                    Belum ada data mahasiswa. Silakan tambah data baru.
                                                </div>
                                            </td>
                                        </tr>
                                    `;
                                    $('#tableMahasiswa tbody').html(emptyRow);
                                }
                            });
                        } else {
                            showAlert('danger', response.message);
                        }
                    },
                    error: function() {
                        showAlert('danger', 'Terjadi kesalahan saat menghapus data!');
                    }
                });
            }
        });
        
        // Function untuk update nomor urut
        function updateRowNumbers() {
            $('#tableMahasiswa tbody tr').each(function(index) {
                if($(this).find('td').length > 1) { // Skip empty row
                    $(this).find('td:first').text(index + 1);
                }
            });
        }
        
        // Function untuk reload table data
        function loadTableData() {
            location.reload();
        }

        // Reset form when modal closed
        $('#modalTambah').on('hidden.bs.modal', function() {
            $('#formTambah')[0].reset();
        });

        $('#modalEdit').on('hidden.bs.modal', function() {
            $('#formEdit')[0].reset();
        });
    </script>
</body>
</html>