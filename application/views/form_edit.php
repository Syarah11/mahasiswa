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
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 30px 0;
        }
        .card {
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            border-radius: 15px;
            border: none;
        }
        .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px 15px 0 0 !important;
            padding: 20px;
        }
        .form-label {
            font-weight: 600;
            color: #495057;
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h3 class="mb-0">
                            <i class="bi bi-pencil-square me-2"></i><?= $title ?>
                        </h3>
                    </div>
                    <div class="card-body p-4">
                        <!-- Validation Errors -->
                        <?php if(validation_errors()): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                <strong>Error!</strong> Mohon perbaiki input berikut:
                                <?= validation_errors('<div class="mt-2">• ', '</div>') ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <form action="<?= base_url('mahasiswa/update/'.$mhs->id) ?>" method="post">
                            <div class="mb-4">
                                <label for="nama" class="form-label">
                                    <i class="bi bi-person me-1"></i>Nama Lengkap
                                </label>
                                <input type="text" 
                                       class="form-control form-control-lg <?= form_error('nama') ? 'is-invalid' : '' ?>" 
                                       id="nama" 
                                       name="nama" 
                                       placeholder="Masukkan nama lengkap"
                                       value="<?= set_value('nama', $mhs->nama) ?>"
                                       autofocus>
                                <div class="invalid-feedback">
                                    <?= form_error('nama') ?>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="nim" class="form-label">
                                    <i class="bi bi-credit-card me-1"></i>NIM
                                </label>
                                <input type="text" 
                                       class="form-control form-control-lg <?= form_error('nim') ? 'is-invalid' : '' ?>" 
                                       id="nim" 
                                       name="nim" 
                                       placeholder="Masukkan NIM"
                                       value="<?= set_value('nim', $mhs->nim) ?>">
                                <div class="invalid-feedback">
                                    <?= form_error('nim') ?>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="prodi" class="form-label">
                                    <i class="bi bi-book me-1"></i>Program Studi
                                </label>
                                <select class="form-select form-select-lg <?= form_error('prodi') ? 'is-invalid' : '' ?>" 
                                        id="prodi" 
                                        name="prodi">
                                    <option value="">-- Pilih Program Studi --</option>
                                    <option value="Teknik Informatika" <?= set_select('prodi', 'Teknik Informatika', ($mhs->prodi == 'Teknik Informatika')) ?>>Teknik Informatika</option>
                                    <option value="Sistem Informasi" <?= set_select('prodi', 'Sistem Informasi', ($mhs->prodi == 'Sistem Informasi')) ?>>Sistem Informasi</option>
                                    <option value="Teknik Komputer" <?= set_select('prodi', 'Teknik Komputer', ($mhs->prodi == 'Teknik Komputer')) ?>>Teknik Komputer</option>
                                    <option value="Teknologi Informasi" <?= set_select('prodi', 'Teknologi Informasi', ($mhs->prodi == 'Teknologi Informasi')) ?>>Teknologi Informasi</option>
                                    <option value="Manajemen Informatika" <?= set_select('prodi', 'Manajemen Informatika', ($mhs->prodi == 'Manajemen Informatika')) ?>>Manajemen Informatika</option>
                                </select>
                                <div class="invalid-feedback">
                                    <?= form_error('prodi') ?>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between mt-4">
                                <a href="<?= base_url('mahasiswa') ?>" class="btn btn-secondary btn-lg">
                                    <i class="bi bi-arrow-left me-2"></i>Kembali
                                </a>
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="bi bi-save me-2"></i>Update Data
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>