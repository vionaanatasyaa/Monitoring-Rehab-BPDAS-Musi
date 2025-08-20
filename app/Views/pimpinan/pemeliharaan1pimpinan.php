<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pemeliharaan Tahap 1</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
   <style>
    body {
            font-family: 'Inter', sans-serif;
            background: #f4f7f6;
            margin: 0;
            min-height: 100vh;
            display: flex;
        }


/* Main content */
        .main-content {
            flex: 1;
            background: linear-gradient(to bottom right, #eaf1ed, #a4c3b2); /* Diagonal gradient */
            padding: 40px 60px; /* More padding for content */
            overflow-y: auto; /* Enable scrolling for main content if needed */
        }
.navbar {
    background-color: transparent;
    border: none;
    padding: 0;
    margin-bottom: 30px;
}
.navbar-brand {
    font-weight: 600;
    font-size: 1.8rem;
    color: #2c3e50;
}
.navbar-text {
    font-weight: 500;
    color: #555;
}
.card {
    background: #ffffff;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    border: none;
    padding: 25px;
}
/* Menghilangkan judul H1 */
        h1 {
            display: none; /* Menyembunyikan elemen h1 */
        }
        /* Sesuaikan margin-top untuk tombol tambah jika h1 dihilangkan */
        .main-content .btn-success {
            margin-top: 0; /* Hapus margin atas jika diperlukan */
        }
        /* Table style */
        table {
            width: 100%;
            border-collapse: collapse;
            box-shadow: 0 6px 20px rgba(0,0,0,0.15); /* Stronger shadow */
            background: white;
            border-radius: 15px; /* More rounded corners */
            overflow: hidden;
            margin-top: 20px;
        }
        thead tr {
            background-color: #4a7c5c; /* Darker green header */
            color: white;
            text-align: left;
            font-weight: 600;
        }
        th, td {
            padding: 16px 25px; /* Increased padding */
            border-bottom: 1px solid #e9e9e9; /* Very light border */
        }
        tbody tr:last-child td {
            border-bottom: none;
        }
        tbody tr:hover {
            background-color: #f2f8f5; /* More noticeable hover effect */
        }

        /* Buttons */
        .btn-success {
            background-color: #6b9b78;
            border-color: #6b9b78;
            font-weight: 500;
            border-radius: 10px; /* More rounded */
            padding: 10px 20px; /* Larger padding */
            transition: background-color 0.3s, border-color 0.3s, transform 0.2s, box-shadow 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .btn-success:hover {
            background-color: #588b65;
            border-color: #588b65;
            transform: translateY(-3px); /* More pronounced lift */
            box-shadow: 0 6px 12px rgba(0,0,0,0.2); /* Deeper shadow on hover */
        }
        .btn-outline-success {
            color: #6b9b78;
            border-color: #6b9b78;
            border-radius: 8px;
            padding: 8px 15px; /* Consistent padding */
            transition: background-color 0.3s, color 0.3s, border-color 0.3s, transform 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        .btn-outline-success:hover {
            background-color: #6b9b78;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 3px 8px rgba(0,0,0,0.1);
        }

        /* Alerts */
        .alert-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1050;
            width: 350px; /* Slightly wider alert */
        }
        .alert {
            border-radius: 10px; /* More rounded alert corners */
            box-shadow: 0 4px 15px rgba(0,0,0,0.15);
            padding: 15px 20px; /* Increased padding */
        }
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border-color: #c3e6cb;
        }
        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border-color: #f5c6cb;
        }
        .btn-close {
            font-size: 0.9rem; /* Slightly smaller close button */
        }

        /* Modal styling */
        .modal-content {
            border-radius: 15px; /* More rounded modal corners */
            box-shadow: 0 8px 30px rgba(0,0,0,0.3); /* Deeper shadow */
        }
        .modal-header {
            background-color: #6b9b78;
            color: white;
            border-top-left-radius: 15px;
            border-top-right-radius: 15px;
            padding: 20px; /* More padding */
            border-bottom: none; /* Remove default border */
        }
        .modal-title {
            font-weight: 600;
            font-size: 1.5rem; /* Larger modal title */
        }
        .modal-body {
            padding: 30px; /* More padding in body */
        }
        .modal-footer {
            border-bottom-left-radius: 15px;
            border-bottom-right-radius: 15px;
            padding: 20px 30px; /* Consistent padding */
            border-top: none; /* Remove default border */
        }
        .modal-footer .btn-primary {
            background-color: #6b9b78;
            border-color: #6b9b78;
            border-radius: 8px;
            padding: 10px 20px;
            font-weight: 500;
        }
        .modal-footer .btn-primary:hover {
            background-color: #588b65;
            border-color: #588b65;
            transform: translateY(-2px);
        }
        .modal-footer .btn-secondary {
            background-color: #9e9e9e; /* Darker secondary button */
            border-color: #9e9e9e;
            color: white;
            border-radius: 8px;
            padding: 10px 20px;
            font-weight: 500;
        }
        .modal-footer .btn-secondary:hover {
            background-color: #888888;
            border-color: #888888;
            transform: translateY(-2px);
        }
        .form-label {
            font-weight: 500;
            color: #4a4a4a;
            margin-bottom: 8px;
        }
        .form-control {
            border-radius: 8px;
            padding: 10px 15px;
            border: 1px solid #ced4da;
            box-shadow: inset 0 1px 2px rgba(0,0,0,0.05);
            transition: border-color 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
        }
        .form-control:focus {
            border-color: #8ac09c;
            box-shadow: 0 0 0 0.25rem rgba(107, 155, 120, 0.25);
            outline: 0;
        }
        .form-check-input:checked {
            background-color: #6b9b78;
            border-color: #6b9b78;
        }
        .form-check-input:focus {
            box-shadow: 0 0 0 0.25rem rgba(107, 155, 120, 0.25);
        }
        small.form-text a {
            color: #6b9b78;
            text-decoration: none;
        }
        small.form-text a:hover {
            text-decoration: underline;
        }

        /* Styling for preview modal fields to resemble form */
        .preview-field {
            margin-bottom: 1rem; /* Spacing between fields */
        }
        .preview-field-label {
            font-weight: 500;
            color: #4a4a4a;
            margin-bottom: 0.5rem; /* Spacing between label and value */
            display: block; /* Ensure label is on its own line */
        }
        .preview-field-value {
            border: 1px solid #ced4da;
            border-radius: 0.25rem;
            padding: 0.5rem 0.75rem;
            background-color: #f8f9fa; /* Light background for the value box */
            min-height: 38px; /* To match input height */
            display: block;
            word-wrap: break-word; /* Ensure long text wraps */
        }
        .preview-field-value a {
            color: #0d6efd; /* Link color for files */
            text-decoration: none;
        }
        .preview-field-value a:hover {
            text-decoration: underline;
        }
        .preview-section-title {
            font-size: 1.25rem;
            font-weight: 600;
            margin-top: 2rem;
            margin-bottom: 1rem;
            color: #4a4a4a;
        }
    </style>
</head>
<body>

    <div class="alert-container">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= session()->getFlashdata('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= session()->getFlashdata('error') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
    </div>

    <?= $this->include('partials/sidebar_pimpinan') ?>

    <div class="main-content">
        <button
            type="button"
            class="btn btn-success mb-4 px-4 py-2"
            data-bs-toggle="modal"
            data-bs-target="#formModal"
            id="btnTambahData"
        >
            <i class="fas fa-plus-circle"></i> Tambah Data
        </button>

        <table class="table-hover">
            <thead>
                <tr>
                    <th>ID Rehabilitasi</th>
                    <th>Nama Pemegang</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($dataPemeliharaan1)): ?>
                    <?php foreach ($dataPemeliharaan1 as $row): ?>
                        <tr data-id="<?= esc($row['id_pemeliharaan1']) ?>" data-row='<?= esc(json_encode($row), 'attr') ?>'>
                            <td><?= esc($row['id_rehabilitasi'] ?? '') ?></td>
                            <td><?= esc($row['nama_pemegang'] ?? '') ?></td>
                            <td><?= esc(ucfirst($row['status'] ?? '')) ?></td>
                            <td>
                                <button class="btn btn-outline-success btn-sm me-2 btn-preview" data-id="<?= esc($row['id_pemeliharaan1']) ?>"><i class="fas fa-eye"></i> Preview</button>
                                <?php if ($row['status'] !== 'lengkap'): ?>
                                    <button class="btn btn-outline-success btn-sm me-2 btn-verifikasi" data-id="<?= esc($row['id_pemeliharaan1']) ?>"><i class="fas fa-check-circle"></i> Verifikasi</button>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" class="text-center py-4">Belum ada data. Silakan tambahkan data baru.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    
<div class="modal fade" id="formModal" tabindex="-1" aria-labelledby="formModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="formPemeliharaan1" method="post" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title" id="formModalLabel">Form Pemeliharaan Tahap 1</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id_pemeliharaan1" id="inputId" />
                    <input type="hidden" name="user_id" id="inputUserId" value="<?= session()->get('id') ?>" />
                    
                    <div class="mb-3">
                        <label for="id_rehabilitasi" class="form-label">ID Rehabilitasi (Lokasi)</label>
                        <select class="form-control" id="id_rehabilitasi" name="penanaman_id" required>
                            <option value="">-- Pilih Data --</option>
                            <?php foreach ($penanamanApprovedList as $penanaman): ?>
                                <option value="<?= esc($penanaman['id_penanaman']) ?>">
                                    <?= esc($penanaman['id_rehabilitasi']) . ' - ' . esc($penanaman['nama_pemegang']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <small class="form-text text-muted">Pilih penanaman yang sudah lengkap datanya.</small>
                    </div>
                    
                    <hr class="my-4">
                    <h5 class="modal-title preview-section-title">Blok 1</h5>
                    
                    <div class="mb-3">
                        <label for="inputBlok1Tahun" class="form-label">Tahun Pelaksanaan P1 Blok 1</label>
                        <input type="number" id="inputBlok1Tahun" name="blok1_tahun_pelaksanaan_p1" class="form-control" placeholder="Contoh: 2024" max="<?= date('Y') + 1 ?>"/>
                    </div>
                    <div class="mb-3">
                        <label for="inputBlok1Luas" class="form-label">Luas (Ha) P1 Blok 1</label>
                        <input type="number" step="0.01" id="inputBlok1Luas" name="blok1_luas_ha_p1" class="form-control" placeholder="Contoh: 5.5" />
                    </div>
                    <div class="mb-3">
                        <label for="inputBlok1LinkGeotag" class="form-label">Link Foto Geotagging P1 Blok 1</label>
                        <input type="text" id="inputBlok1LinkGeotag" name="blok1_link_foto_geotagging_p1" class="form-control" placeholder="Masukkan URL Google Forms" />
                    </div>
                    <div class="mb-3">
                        <label for="inputBlok1JumlahMonitoring" class="form-label">Jumlah Monitoring P1 Blok 1</label>
                        <input type="number" id="inputBlok1JumlahMonitoring" name="blok1_jumlah_monitoring_p1" class="form-control" placeholder="Contoh: 12000" />
                    </div>
                    <div class="mb-3">
                        <label for="inputBlok1NoSurat" class="form-label">No. Surat Permohonan Monitoring</label>
                        <input type="text" id="inputBlok1NoSurat" name="blok1_no_surat_permohonan_monitoring" class="form-control" placeholder="Contoh: 123/A/2024" />
                    </div>
                    <div class="mb-3">
                        <label for="inputBlok1TglSurat" class="form-label">Tgl. Surat Permohonan Monitoring</label>
                        <input type="date" id="inputBlok1TglSurat" name="blok1_tgl_surat_permohonan_monitoring" class="form-control" />
                    </div>
                    <div class="mb-3">
                        <label for="inputBlok1FileSurat" class="form-label">File Surat Permohonan Monitoring</label>
                        <input type="file" id="inputBlok1FileSurat" name="blok1_file_surat_permohonan_monitoring" class="form-control" />
                        <div id="fileBlok1Surat"></div>
                    </div>
                    <div class="mb-3">
                        <label for="inputBlok1NoBa" class="form-label">No. BA Hasil Monitoring</label>
                        <input type="text" id="inputBlok1NoBa" name="blok1_no_ba_hasil_monitoring" class="form-control" placeholder="Contoh: 456/B/2024" />
                    </div>
                    <div class="mb-3">
                        <label for="inputBlok1TglBa" class="form-label">Tgl. BA Hasil Monitoring</label>
                        <input type="date" id="inputBlok1TglBa" name="blok1_tgl_ba_hasil_monitoring" class="form-control" />
                    </div>
                    <div class="mb-3">
                        <label for="inputBlok1FileBa" class="form-label">File BA Hasil Monitoring</label>
                        <input type="file" id="inputBlok1FileBa" name="blok1_file_ba_hasil_monitoring[]" class="form-control" multiple/>
                        <small class="form-text text-muted">Unggah foto dokumentasi, maksimal 5MB per file. Format: JPG, JPEG, PNG, GIF.</small>
                        <div id="fileBlok1Ba"></div>
                    </div>
                    
                    <hr class="my-4">
                    <h5 class="modal-title preview-section-title">Blok 2</h5>
                    
                    <div class="mb-3">
                        <label for="inputBlok2Tahun" class="form-label">Tahun Pelaksanaan P1 Blok 2</label>
                        <input type="number" id="inputBlok2Tahun" name="blok2_tahun_pelaksanaan_p1" class="form-control" placeholder="Contoh: 2024" max="<?= date('Y') + 1 ?>"/>
                    </div>
                    <div class="mb-3">
                        <label for="inputBlok2Luas" class="form-label">Luas (Ha) P1 Blok 2</label>
                        <input type="number" step="0.01" id="inputBlok2Luas" name="blok2_luas_ha_p1" class="form-control" placeholder="Contoh: 5.5" />
                    </div>
                    <div class="mb-3">
                        <label for="inputBlok2LinkGeotag" class="form-label">Link Foto Geotagging P1 Blok 2</label>
                        <input type="text" id="inputBlok2LinkGeotag" name="blok2_link_foto_geotagging_p1" class="form-control" placeholder="Masukkan URL Google Forms" />
                    </div>
                    <div class="mb-3">
                        <label for="inputBlok2JumlahMonitoring" class="form-label">Jumlah Monitoring P1 Blok 2</label>
                        <input type="number" id="inputBlok2JumlahMonitoring" name="blok2_jumlah_monitoring_p1" class="form-control" placeholder="Contoh: 12000" />
                    </div>
                    <div class="mb-3">
                        <label for="inputBlok2NoSurat" class="form-label">No. Surat Permohonan Monitoring</label>
                        <input type="text" id="inputBlok2NoSurat" name="blok2_no_surat_permohonan_monitoring" class="form-control" placeholder="Contoh: 123/A/2024" />
                    </div>
                    <div class="mb-3">
                        <label for="inputBlok2TglSurat" class="form-label">Tgl. Surat Permohonan Monitoring</label>
                        <input type="date" id="inputBlok2TglSurat" name="blok2_tgl_surat_permohonan_monitoring" class="form-control" />
                    </div>
                    <div class="mb-3">
                        <label for="inputBlok2FileSurat" class="form-label">File Surat Permohonan Monitoring</label>
                        <input type="file" id="inputBlok2FileSurat" name="blok2_file_surat_permohonan_monitoring" class="form-control" />
                        <div id="fileBlok2Surat"></div>
                    </div>
                    <div class="mb-3">
                        <label for="inputBlok2NoBa" class="form-label">No. BA Hasil Monitoring</label>
                        <input type="text" id="inputBlok2NoBa" name="blok2_no_ba_hasil_monitoring" class="form-control" placeholder="Contoh: 456/B/2024" />
                    </div>
                    <div class="mb-3">
                        <label for="inputBlok2TglBa" class="form-label">Tgl. BA Hasil Monitoring</label>
                        <input type="date" id="inputBlok2TglBa" name="blok2_tgl_ba_hasil_monitoring" class="form-control" />
                    </div>
                    <div class="mb-3">
                        <label for="inputBlok2FileBa" class="form-label">File BA Hasil Monitoring</label>
                        <input type="file" id="inputBlok2FileBa" name="blok2_file_ba_hasil_monitoring[]" class="form-control" multiple/>
                        <small class="form-text text-muted">Unggah foto dokumentasi, maksimal 5MB per file. Format: JPG, JPEG, PNG, GIF.</small>
                        <div id="fileBlok2Ba"></div>
                    </div>
                    
                    <hr class="my-4">
                    <h5 class="modal-title preview-section-title">Blok 3</h5>
                    
                    <div class="mb-3">
                        <label for="inputBlok3Tahun" class="form-label">Tahun Pelaksanaan P1 Blok 3</label>
                        <input type="number" id="inputBlok3Tahun" name="blok3_tahun_pelaksanaan_p1" class="form-control" placeholder="Contoh: 2024" max="<?= date('Y') + 1 ?>"/>
                    </div>
                    <div class="mb-3">
                        <label for="inputBlok3Luas" class="form-label">Luas (Ha) P1 Blok 3</label>
                        <input type="number" step="0.01" id="inputBlok3Luas" name="blok3_luas_ha_p1" class="form-control" placeholder="Contoh: 5.5" />
                    </div>
                    <div class="mb-3">
                        <label for="inputBlok3LinkGeotag" class="form-label">Link Foto Geotagging P1 Blok 3</label>
                        <input type="text" id="inputBlok3LinkGeotag" name="blok3_link_foto_geotagging_p1" class="form-control" placeholder="Masukkan URL Google Forms" />
                    </div>
                    <div class="mb-3">
                        <label for="inputBlok3JumlahMonitoring" class="form-label">Jumlah Monitoring P1 Blok 3</label>
                        <input type="number" id="inputBlok3JumlahMonitoring" name="blok3_jumlah_monitoring_p1" class="form-control" placeholder="Contoh: 12000" />
                    </div>
                    <div class="mb-3">
                        <label for="inputBlok3NoSurat" class="form-label">No. Surat Permohonan Monitoring</label>
                        <input type="text" id="inputBlok3NoSurat" name="blok3_no_surat_permohonan_monitoring" class="form-control" placeholder="Contoh: 123/A/2024" />
                    </div>
                    <div class="mb-3">
                        <label for="inputBlok3TglSurat" class="form-label">Tgl. Surat Permohonan Monitoring</label>
                        <input type="date" id="inputBlok3TglSurat" name="blok3_tgl_surat_permohonan_monitoring" class="form-control" />
                    </div>
                    <div class="mb-3">
                        <label for="inputBlok3FileSurat" class="form-label">File Surat Permohonan Monitoring</label>
                        <input type="file" id="inputBlok3FileSurat" name="blok3_file_surat_permohonan_monitoring" class="form-control" />
                        <div id="fileBlok3Surat"></div>
                    </div>
                    <div class="mb-3">
                        <label for="inputBlok3NoBa" class="form-label">No. BA Hasil Monitoring</label>
                        <input type="text" id="inputBlok3NoBa" name="blok3_no_ba_hasil_monitoring" class="form-control" placeholder="Contoh: 456/B/2024" />
                    </div>
                    <div class="mb-3">
                        <label for="inputBlok3TglBa" class="form-label">Tgl. BA Hasil Monitoring</label>
                        <input type="date" id="inputBlok3TglBa" name="blok3_tgl_ba_hasil_monitoring" class="form-control" />
                    </div>
                    <div class="mb-3">
                        <label for="inputBlok3FileBa" class="form-label">File BA Hasil Monitoring</label>
                        <input type="file" id="inputBlok3FileBa" name="blok3_file_ba_hasil_monitoring[]" class="form-control" multiple/>
                        <small class="form-text text-muted">Unggah foto dokumentasi, maksimal 5MB per file. Format: JPG, JPEG, PNG, GIF.</small>
                        <div id="fileBlok3Ba"></div>
                    </div>
                    
                    <hr class="my-4">
                    <div class="mb-3">
                        <label for="inputStatus" class="form-label">Status</label>
                        <select id="inputStatus" name="status" class="form-control">
                            <option value="diproses">Diproses</option>
                            <option value="lengkap">Lengkap</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary" id="btnSubmit">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

    <div class="modal fade" id="previewModal" tabindex="-1" aria-labelledby="previewModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="previewModalLabel">Preview Data Pemeliharaan Tahap 1</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <span class="preview-field-label">ID Rehabilitasi:</span>
                            <span class="preview-field-value" id="previewIdRehabilitasi"></span>
                        </div>
                        <div class="col-md-6">
                            <span class="preview-field-label">Nama Pemegang:</span>
                            <span class="preview-field-value" id="previewNamaPemegang"></span>
                        </div>
                        
                        <hr class="my-4">
                        <h5 class="modal-title preview-section-title">Blok 1</h5>
                        <div class="col-md-6">
                            <span class="preview-field-label">Tahun Pelaksanaan P1 Blok 1:</span>
                            <span class="preview-field-value" id="previewBlok1Tahun"></span>
                        </div>
                        <div class="col-md-6">
                            <span class="preview-field-label">Luas (Ha) P1 Blok 1:</span>
                            <span class="preview-field-value" id="previewBlok1Luas"></span>
                        </div>
                        <div class="col-12">
                            <span class="preview-field-label">Link Foto Geotagging P1 Blok 1:</span>
                            <span class="preview-field-value">
                                <a href="#" id="previewBlok1LinkGeotag" target="_blank"></a>
                            </span>
                        </div>
                        <div class="col-md-6">
                            <span class="preview-field-label">Jumlah Monitoring P1 Blok 1:</span>
                            <span class="preview-field-value" id="previewBlok1JumlahMonitoring"></span>
                        </div>
                        <div class="col-md-6">
                            <span class="preview-field-label">No. Surat Permohonan Monitoring:</span>
                            <span class="preview-field-value" id="previewBlok1NoSurat"></span>
                        </div>
                        <div class="col-md-6">
                            <span class="preview-field-label">Tgl. Surat Permohonan Monitoring:</span>
                            <span class="preview-field-value" id="previewBlok1TglSurat"></span>
                        </div>
                        <div class="col-md-6">
                            <span class="preview-field-label">File Surat Permohonan Monitoring:</span>
                            <span class="preview-field-value">
                                <a href="#" id="previewBlok1FileSurat" target="_blank"></a>
                            </span>
                        </div>
                        <div class="col-md-6">
                            <span class="preview-field-label">No. BA Hasil Monitoring:</span>
                            <span class="preview-field-value" id="previewBlok1NoBa"></span>
                        </div>
                        <div class="col-md-6">
                            <span class="preview-field-label">Tgl. BA Hasil Monitoring:</span>
                            <span class="preview-field-value" id="previewBlok1TglBa"></span>
                        </div>
                        <div class="col-12">
                            <span class="preview-field-label">File BA Hasil Monitoring:</span>
                            <div class="preview-field-value" id="previewBlok1FileBa"></div>
                        </div>

                        <hr class="my-4">
                        <h5 class="modal-title preview-section-title">Blok 2</h5>
                        <div class="col-md-6">
                            <span class="preview-field-label">Tahun Pelaksanaan P1 Blok 2:</span>
                            <span class="preview-field-value" id="previewBlok2Tahun"></span>
                        </div>
                        <div class="col-md-6">
                            <span class="preview-field-label">Luas (Ha) P1 Blok 2:</span>
                            <span class="preview-field-value" id="previewBlok2Luas"></span>
                        </div>
                        <div class="col-12">
                            <span class="preview-field-label">Link Foto Geotagging P1 Blok 2:</span>
                            <span class="preview-field-value">
                                <a href="#" id="previewBlok2LinkGeotag" target="_blank"></a>
                            </span>
                        </div>
                        <div class="col-md-6">
                            <span class="preview-field-label">Jumlah Monitoring P1 Blok 2:</span>
                            <span class="preview-field-value" id="previewBlok2JumlahMonitoring"></span>
                        </div>
                        <div class="col-md-6">
                            <span class="preview-field-label">No. Surat Permohonan Monitoring:</span>
                            <span class="preview-field-value" id="previewBlok2NoSurat"></span>
                        </div>
                        <div class="col-md-6">
                            <span class="preview-field-label">Tgl. Surat Permohonan Monitoring:</span>
                            <span class="preview-field-value" id="previewBlok2TglSurat"></span>
                        </div>
                        <div class="col-md-6">
                            <span class="preview-field-label">File Surat Permohonan Monitoring:</span>
                            <span class="preview-field-value">
                                <a href="#" id="previewBlok2FileSurat" target="_blank"></a>
                            </span>
                        </div>
                        <div class="col-md-6">
                            <span class="preview-field-label">No. BA Hasil Monitoring:</span>
                            <span class="preview-field-value" id="previewBlok2NoBa"></span>
                        </div>
                        <div class="col-md-6">
                            <span class="preview-field-label">Tgl. BA Hasil Monitoring:</span>
                            <span class="preview-field-value" id="previewBlok2TglBa"></span>
                        </div>
                        <div class="col-12">
                            <span class="preview-field-label">File BA Hasil Monitoring:</span>
                            <div class="preview-field-value" id="previewBlok2FileBa"></div>
                        </div>

                        <hr class="my-4">
                        <h5 class="modal-title preview-section-title">Blok 3</h5>
                        <div class="col-md-6">
                            <span class="preview-field-label">Tahun Pelaksanaan P1 Blok 3:</span>
                            <span class="preview-field-value" id="previewBlok3Tahun"></span>
                        </div>
                        <div class="col-md-6">
                            <span class="preview-field-label">Luas (Ha) P1 Blok 3:</span>
                            <span class="preview-field-value" id="previewBlok3Luas"></span>
                        </div>
                        <div class="col-12">
                            <span class="preview-field-label">Link Foto Geotagging P1 Blok 3:</span>
                            <span class="preview-field-value">
                                <a href="#" id="previewBlok3LinkGeotag" target="_blank"></a>
                            </span>
                        </div>
                        <div class="col-md-6">
                            <span class="preview-field-label">Jumlah Monitoring P1 Blok 3:</span>
                            <span class="preview-field-value" id="previewBlok3JumlahMonitoring"></span>
                        </div>
                        <div class="col-md-6">
                            <span class="preview-field-label">No. Surat Permohonan Monitoring:</span>
                            <span class="preview-field-value" id="previewBlok3NoSurat"></span>
                        </div>
                        <div class="col-md-6">
                            <span class="preview-field-label">Tgl. Surat Permohonan Monitoring:</span>
                            <span class="preview-field-value" id="previewBlok3TglSurat"></span>
                        </div>
                        <div class="col-md-6">
                            <span class="preview-field-label">File Surat Permohonan Monitoring:</span>
                            <span class="preview-field-value">
                                <a href="#" id="previewBlok3FileSurat" target="_blank"></a>
                            </span>
                        </div>
                        <div class="col-md-6">
                            <span class="preview-field-label">No. BA Hasil Monitoring:</span>
                            <span class="preview-field-value" id="previewBlok3NoBa"></span>
                        </div>
                        <div class="col-md-6">
                            <span class="preview-field-label">Tgl. BA Hasil Monitoring:</span>
                            <span class="preview-field-value" id="previewBlok3TglBa"></span>
                        </div>
                        <div class="col-12">
                            <span class="preview-field-label">File BA Hasil Monitoring:</span>
                            <div class="preview-field-value" id="previewBlok3FileBa"></div>
                        </div>

                        <hr class="my-4">
                        <div class="col-12">
                            <span class="preview-field-label">Status:</span>
                            <span class="preview-field-value" id="previewStatus"></span>
                        </div>
                        <div class="col-12">
                            <span class="preview-field-label">Catatan Pimpinan:</span>
                            <span class="preview-field-value" id="previewCatatan"></span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

     <div class="modal fade" id="verifikasiModal" tabindex="-1" aria-labelledby="verifikasiModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="verifikasiModalLabel">Verifikasi Data Pemeliharaan 1</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                 <div class="modal-body">
                    <form id="formVerifikasi">
                        <input type="hidden" id="verifikasi_id_pemeliharaan1" name="id_pemeliharaan1">
                        <div class="mb-3">
                            <label for="verifikasi_status" class="form-label">Status</label>
                            <select class="form-control" id="verifikasi_status" name="status" required>
                                <option value="lengkap">lengkap</option>
                                <option value="belum lengkap">belum lengkap</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="verifikasi_catatan" class="form-label">Catatan</label>
                            <textarea class="form-control" id="verifikasi_catatan" name="catatan" rows="3"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
     <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).ready(function() {
            // Function to handle form submission
            $('#formPemeliharaan1').submit(function(e) {
                e.preventDefault();
                var formData = new FormData(this);
                var url = "<?= base_url('pimpinan/pemeliharaan1/simpan') ?>";
                
                $.ajax({
                    url: url,
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    dataType: "json",
                    success: function(response) {
                        if (response.status === 'success') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: response.message,
                                showConfirmButton: false,
                                timer: 1500
                            }).then(() => {
                                $('#formModal').modal('hide');
                                // Reload the table data
                                location.reload();
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal!',
                                text: response.message,
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Terjadi Kesalahan!',
                            text: 'Gagal menyimpan data. Silakan coba lagi.'
                        });
                        console.error('AJAX Error:', error);
                        console.error('Response Text:', xhr.responseText);
                    }
                });
            });

            // Handle dropdown change to set hidden input
            $('#inputPenanamanId').on('change', function() {
                var selectedOption = $(this).find('option:selected');
                var idRehabilitasi = selectedOption.data('idrehabilitasi');
                $('#inputIdRehabilitasi').val(idRehabilitasi);
            });

            // Function to show preview modal with data
            $(document).on('click', '.btn-preview', function() {
                var rowData = $(this).closest('tr').data('row');
                
                $('#previewId').text(rowData.id_pemeliharaan1 || '-');
                $('#previewIdRehabilitasi').text(rowData.id_rehabilitasi || '-');
                $('#previewPenanamanId').text(rowData.penanaman_id || '-');
                $('#previewNamaPemegang').text(rowData.nama_pemegang || '-');
                
                $('#previewBlok1Tahun').text(rowData.blok1_tahun_pelaksanaan_p1 || '-');
                $('#previewBlok1Luas').text(rowData.blok1_luas_ha_p1 || '-');
                
                var linkGeotag1 = rowData.blok1_link_foto_geotagging_p1;
                $('#previewBlok1LinkGeotag').attr('href', linkGeotag1 || '#').text(linkGeotag1 ? 'Buka Link' : '-');
                
                $('#previewBlok1JumlahMonitoring').text(rowData.blok1_jumlah_monitoring_p1 || '-');
                $('#previewBlok1NoSurat').text(rowData.blok1_no_surat_permohonan_monitoring || '-');
                $('#previewBlok1TglSurat').text(rowData.blok1_tgl_surat_permohonan_monitoring || '-');
                
                var fileSurat1 = rowData.blok1_file_surat_permohonan_monitoring;
                $('#previewBlok1FileSurat').attr('href', fileSurat1 ? '<?= base_url('uploads/') ?>' + fileSurat1 : '#').text(fileSurat1 || '-');
                
                $('#previewBlok1NoBa').text(rowData.blok1_no_ba_hasil_monitoring || '-');
                $('#previewBlok1TglBa').text(rowData.blok1_tgl_ba_hasil_monitoring || '-');
                
                var fileBa1 = rowData.blok1_file_ba_hasil_monitoring;
                $('#previewBlok1FileBa').html(displayFiles(fileBa1));
                
                // Blok 2
                $('#previewBlok2Tahun').text(rowData.blok2_tahun_pelaksanaan_p1 || '-');
                $('#previewBlok2Luas').text(rowData.blok2_luas_ha_p1 || '-');
                
                var linkGeotag2 = rowData.blok2_link_foto_geotagging_p1;
                $('#previewBlok2LinkGeotag').attr('href', linkGeotag2 || '#').text(linkGeotag2 ? 'Buka Link' : '-');
                
                $('#previewBlok2JumlahMonitoring').text(rowData.blok2_jumlah_monitoring_p1 || '-');
                $('#previewBlok2NoSurat').text(rowData.blok2_no_surat_permohonan_monitoring || '-');
                $('#previewBlok2TglSurat').text(rowData.blok2_tgl_surat_permohonan_monitoring || '-');
                
                var fileSurat2 = rowData.blok2_file_surat_permohonan_monitoring;
                $('#previewBlok2FileSurat').attr('href', fileSurat2 ? '<?= base_url('uploads/') ?>' + fileSurat2 : '#').text(fileSurat2 || '-');
                
                $('#previewBlok2NoBa').text(rowData.blok2_no_ba_hasil_monitoring || '-');
                $('#previewBlok2TglBa').text(rowData.blok2_tgl_ba_hasil_monitoring || '-');
                
                var fileBa2 = rowData.blok2_file_ba_hasil_monitoring;
                $('#previewBlok2FileBa').html(displayFiles(fileBa2));

                // Blok 3
                $('#previewBlok3Tahun').text(rowData.blok3_tahun_pelaksanaan_p1 || '-');
                $('#previewBlok3Luas').text(rowData.blok3_luas_ha_p1 || '-');
                
                var linkGeotag3 = rowData.blok3_link_foto_geotagging_p1;
                $('#previewBlok3LinkGeotag').attr('href', linkGeotag3 || '#').text(linkGeotag3 ? 'Buka Link' : '-');
                
                $('#previewBlok3JumlahMonitoring').text(rowData.blok3_jumlah_monitoring_p1 || '-');
                $('#previewBlok3NoSurat').text(rowData.blok3_no_surat_permohonan_monitoring || '-');
                $('#previewBlok3TglSurat').text(rowData.blok3_tgl_surat_permohonan_monitoring || '-');
                
                var fileSurat3 = rowData.blok3_file_surat_permohonan_monitoring;
                $('#previewBlok3FileSurat').attr('href', fileSurat3 ? '<?= base_url('uploads/') ?>' + fileSurat3 : '#').text(fileSurat3 || '-');
                
                $('#previewBlok3NoBa').text(rowData.blok3_no_ba_hasil_monitoring || '-');
                $('#previewBlok3TglBa').text(rowData.blok3_tgl_ba_hasil_monitoring || '-');
                
                var fileBa3 = rowData.blok3_file_ba_hasil_monitoring;
                $('#previewBlok3FileBa').html(displayFiles(fileBa3));

                $('#previewStatus').text(rowData.status || '-');
                $('#previewCatatan').text(rowData.catatan_pimpinan || '-');

                $('#previewModal').modal('show');
            });
            
            // Function to display files from JSON string
            function displayFiles(files) {
                if (!files) return '-';
                let html = '';
                try {
                    const fileArray = JSON.parse(files);
                    if (Array.isArray(fileArray) && fileArray.length > 0) {
                        fileArray.forEach(file => {
                            html += `<a href="<?= base_url('uploads/') ?>${file}" target="_blank" class="d-block">${file}</a>`;
                        });
                    } else {
                        html = '-';
                    }
                } catch (e) {
                    // If not JSON, treat as a single file path string
                    html = `<a href="<?= base_url('uploads/') ?>${files}" target="_blank" class="d-block">${files}</a>`;
                }
                return html;
            }

            // --- JAVASCRIPT UNTUK MODAL VERIFIKASI (Telah diperbaiki) ---
            const verifikasiModal = new bootstrap.Modal(document.getElementById('verifikasiModal'));
            
            // Aksi tombol Verifikasi
            $(document).on('click', '.btn-verifikasi', function() {
                // Mendapatkan seluruh data baris
                const rowData = $(this).closest('tr').data('row');
                
                // Mengatur nilai input tersembunyi dengan id yang benar
                $('#verifikasi_id_pemeliharaan1').val(rowData.id_pemeliharaan1);
                
                // Mereset form verifikasi setiap kali modal dibuka
                $('#formVerifikasi')[0].reset();
                
                // Menampilkan modal
                verifikasiModal.show();
            });

            // Handle verifikasi form submission
            $('#formVerifikasi').submit(function(e) {
                e.preventDefault();
                var formData = $(this).serialize();
                var url = "<?= base_url('pimpinan/pemeliharaan1/verifikasi') ?>";
                
                $.ajax({
                    url: url,
                    type: "POST",
                    data: formData,
                    dataType: "json",
                    success: function(response) {
                        if (response.status === 'success') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: response.message,
                                showConfirmButton: false,
                                timer: 1500
                            }).then(() => {
                                $('#verifikasiModal').modal('hide');
                                // Reload the table data
                                location.reload();
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal!',
                                text: response.message,
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Terjadi Kesalahan!',
                            text: 'Gagal menyimpan verifikasi. Silakan coba lagi.'
                        });
                        console.error('AJAX Error:', error);
                        console.error('Response Text:', xhr.responseText);
                    }
                });
            });
        });
    </script>
</body>
</html>