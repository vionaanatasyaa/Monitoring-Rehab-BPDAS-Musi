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
            data-bs-target="#pemeliharaan2Modal"
            id="btnTambahData"
        >
            <i class="fas fa-plus-circle"></i> Tambah Data Pemeliharaan P2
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
                <?php if (!empty($dataPemeliharaan2)): ?>
                    <?php foreach ($dataPemeliharaan2 as $row): ?>
                        <tr data-id="<?= esc($row['id_pemeliharaan2']) ?>" data-row='<?= esc(json_encode($row), 'attr') ?>'>
                            <td><?= esc($row['id_rehabilitasi'] ?? '') ?></td>
                            <td><?= esc($row['nama_pemegang'] ?? '') ?></td>
                            <td><?= esc(ucfirst($row['status'] ?? '')) ?></td>
                            <td>
                                <button class="btn btn-outline-success btn-sm me-2 btn-preview" data-id="<?= esc($row['id_pemeliharaan2']) ?>"><i class="fas fa-eye"></i> Preview</button>
                                <?php if ($row['status'] !== 'lengkap'): ?>
                                    <button class="btn btn-outline-success btn-sm me-2 btn-verifikasi" data-id="<?= esc($row['id_pemeliharaan2']) ?>"><i class="fas fa-check-circle"></i> Verifikasi</button>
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

    <div class="modal fade" id="pemeliharaan2Modal" tabindex="-1" aria-labelledby="pemeliharaan2ModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form id="pemeliharaan2Form" enctype="multipart/form-data">
                    <div class="modal-header">
                        <h5 class="modal-title" id="pemeliharaan2ModalLabel">Tambah Data Pemeliharaan P2</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="id_pemeliharaan2" name="id_pemeliharaan2">
                        <div class="mb-3">
                            <label for="id_rehabilitasi" class="form-label">ID Rehabilitasi</label>
                            <select class="form-control" id="id_rehabilitasi" name="id_rehabilitasi" required>
                                <option value="">Pilih ID Rehabilitasi</option>
                                <?php foreach ($pemeliharaan1ApprovedList as $pemeliharaan): ?>
                                    <option value="<?= esc($pemeliharaan['id_rehabilitasi']) ?>"><?= esc($pemeliharaan['nama_pemegang'] . ' - ' . $pemeliharaan['id_rehabilitasi']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <hr class="my-4">
                        <h5>Blok 1</h5>
                        <div class="mb-3">
                            <label for="blok1_tahun_pelaksanaan_p2" class="form-label">Tahun Pelaksanaan P2</label>
                            <input type="text" class="form-control" id="blok1_tahun_pelaksanaan_p2" name="blok1_tahun_pelaksanaan_p2">
                        </div>
                        <div class="mb-3">
                            <label for="blok1_luas_ha_p2" class="form-label">Luas (ha) P2</label>
                            <input type="number" step="0.01" class="form-control" id="blok1_luas_ha_p2" name="blok1_luas_ha_p2">
                        </div>
                        <div class="mb-3">
                            <label for="blok1_link_foto_geotagging_p2" class="form-label">Link Foto Geotagging P2</label>
                            <input type="url" class="form-control" id="blok1_link_foto_geotagging_p2" name="blok1_link_foto_geotagging_p2">
                        </div>
                        <div class="mb-3">
                            <label for="blok1_jumlah_monitoring_p2" class="form-label">Jumlah Monitoring P2</label>
                            <input type="number" class="form-control" id="blok1_jumlah_monitoring_p2" name="blok1_jumlah_monitoring_p2">
                        </div>
                        <div class="mb-3">
                            <label for="blok1_no_surat_permohonan_monitoring_p2" class="form-label">No. Surat Permohonan Monitoring P2</label>
                            <input type="text" class="form-control" id="blok1_no_surat_permohonan_monitoring_p2" name="blok1_no_surat_permohonan_monitoring_p2">
                        </div>
                        <div class="mb-3">
                            <label for="blok1_tgl_surat_permohonan_monitoring_p2" class="form-label">Tgl. Surat Permohonan Monitoring P2</label>
                            <input type="date" class="form-control" id="blok1_tgl_surat_permohonan_monitoring_p2" name="blok1_tgl_surat_permohonan_monitoring_p2">
                        </div>
                        <div class="mb-3">
                            <label for="blok1_file_surat_permohonan_monitoring_p2" class="form-label">File Surat Permohonan Monitoring P2</label>
                            <input type="file" class="form-control" id="blok1_file_surat_permohonan_monitoring_p2" name="blok1_file_surat_permohonan_monitoring_p2[]" multiple>
                        </div>
                        <div class="mb-3">
                            <label for="blok1_no_ba_monitoring_p2" class="form-label">No. BA Monitoring P2</label>
                            <input type="text" class="form-control" id="blok1_no_ba_monitoring_p2" name="blok1_no_ba_monitoring_p2">
                        </div>
                        <div class="mb-3">
                            <label for="blok1_tgl_ba_monitoring_p2" class="form-label">Tgl. BA Monitoring P2</label>
                            <input type="date" class="form-control" id="blok1_tgl_ba_monitoring_p2" name="blok1_tgl_ba_monitoring_p2">
                        </div>
                        <div class="mb-3">
                            <label for="blok1_file_ba_monitoring_p2" class="form-label">File BA Monitoring P2</label>
                            <input type="file" class="form-control" id="blok1_file_ba_monitoring_p2" name="blok1_file_ba_monitoring_p2[]" multiple>
                        </div>

                        <hr class="my-4">
                        <h5>Blok 2</h5>
                        <div class="mb-3">
                            <label for="blok2_tahun_pelaksanaan_p2" class="form-label">Tahun Pelaksanaan P2</label>
                            <input type="text" class="form-control" id="blok2_tahun_pelaksanaan_p2" name="blok2_tahun_pelaksanaan_p2">
                        </div>
                        <div class="mb-3">
                            <label for="blok2_luas_ha_p2" class="form-label">Luas (ha) P2</label>
                            <input type="number" step="0.01" class="form-control" id="blok2_luas_ha_p2" name="blok2_luas_ha_p2">
                        </div>
                        <div class="mb-3">
                            <label for="blok2_link_foto_geotagging_p2" class="form-label">Link Foto Geotagging P2</label>
                            <input type="url" class="form-control" id="blok2_link_foto_geotagging_p2" name="blok2_link_foto_geotagging_p2">
                        </div>
                        <div class="mb-3">
                            <label for="blok2_jumlah_monitoring_p2" class="form-label">Jumlah Monitoring P2</label>
                            <input type="number" class="form-control" id="blok2_jumlah_monitoring_p2" name="blok2_jumlah_monitoring_p2">
                        </div>
                        <div class="mb-3">
                            <label for="blok2_no_surat_permohonan_monitoring_p2" class="form-label">No. Surat Permohonan Monitoring P2</label>
                            <input type="text" class="form-control" id="blok2_no_surat_permohonan_monitoring_p2" name="blok2_no_surat_permohonan_monitoring_p2">
                        </div>
                        <div class="mb-3">
                            <label for="blok2_tgl_surat_permohonan_monitoring_p2" class="form-label">Tgl. Surat Permohonan Monitoring P2</label>
                            <input type="date" class="form-control" id="blok2_tgl_surat_permohonan_monitoring_p2" name="blok2_tgl_surat_permohonan_monitoring_p2">
                        </div>
                        <div class="mb-3">
                            <label for="blok2_file_surat_permohonan_monitoring_p2" class="form-label">File Surat Permohonan Monitoring P2</label>
                            <input type="file" class="form-control" id="blok2_file_surat_permohonan_monitoring_p2" name="blok2_file_surat_permohonan_monitoring_p2[]" multiple>
                        </div>
                        <div class="mb-3">
                            <label for="blok2_no_ba_monitoring_p2" class="form-label">No. BA Monitoring P2</label>
                            <input type="text" class="form-control" id="blok2_no_ba_monitoring_p2" name="blok2_no_ba_monitoring_p2">
                        </div>
                        <div class="mb-3">
                            <label for="blok2_tgl_ba_monitoring_p2" class="form-label">Tgl. BA Monitoring P2</label>
                            <input type="date" class="form-control" id="blok2_tgl_ba_monitoring_p2" name="blok2_tgl_ba_monitoring_p2">
                        </div>
                        <div class="mb-3">
                            <label for="blok2_file_ba_monitoring_p2" class="form-label">File BA Monitoring P2</label>
                            <input type="file" class="form-control" id="blok2_file_ba_monitoring_p2" name="blok2_file_ba_monitoring_p2[]" multiple>
                        </div>
                        <hr class="my-4">
                        <h5>Blok 3</h5>
                        <div class="mb-3">
                            <label for="blok3_tahun_pelaksanaan_p2" class="form-label">Tahun Pelaksanaan P2</label>
                            <input type="text" class="form-control" id="blok3_tahun_pelaksanaan_p2" name="blok3_tahun_pelaksanaan_p2">
                        </div>
                        <div class="mb-3">
                            <label for="blok3_luas_ha_p2" class="form-label">Luas (ha) P2</label>
                            <input type="number" step="0.01" class="form-control" id="blok3_luas_ha_p2" name="blok3_luas_ha_p2">
                        </div>
                        <div class="mb-3">
                            <label for="blok3_link_foto_geotagging_p2" class="form-label">Link Foto Geotagging P2</label>
                            <input type="url" class="form-control" id="blok3_link_foto_geotagging_p2" name="blok3_link_foto_geotagging_p2">
                        </div>
                        <div class="mb-3">
                            <label for="blok3_jumlah_monitoring_p2" class="form-label">Jumlah Monitoring P2</label>
                            <input type="number" class="form-control" id="blok3_jumlah_monitoring_p2" name="blok3_jumlah_monitoring_p2">
                        </div>
                        <div class="mb-3">
                            <label for="blok3_no_surat_permohonan_monitoring_p2" class="form-label">No. Surat Permohonan Monitoring P2</label>
                            <input type="text" class="form-control" id="blok3_no_surat_permohonan_monitoring_p2" name="blok3_no_surat_permohonan_monitoring_p2">
                        </div>
                        <div class="mb-3">
                            <label for="blok3_tgl_surat_permohonan_monitoring_p2" class="form-label">Tgl. Surat Permohonan Monitoring P2</label>
                            <input type="date" class="form-control" id="blok3_tgl_surat_permohonan_monitoring_p2" name="blok3_tgl_surat_permohonan_monitoring_p2">
                        </div>
                        <div class="mb-3">
                            <label for="blok3_file_surat_permohonan_monitoring_p2" class="form-label">File Surat Permohonan Monitoring P2</label>
                            <input type="file" class="form-control" id="blok3_file_surat_permohonan_monitoring_p2" name="blok3_file_surat_permohonan_monitoring_p2[]" multiple>
                        </div>
                        <div class="mb-3">
                            <label for="blok3_no_ba_monitoring_p2" class="form-label">No. BA Monitoring P2</label>
                            <input type="text" class="form-control" id="blok3_no_ba_monitoring_p2" name="blok3_no_ba_monitoring_p2">
                        </div>
                        <div class="mb-3">
                            <label for="blok3_tgl_ba_monitoring_p2" class="form-label">Tgl. BA Monitoring P2</label>
                            <input type="date" class="form-control" id="blok3_tgl_ba_monitoring_p2" name="blok3_tgl_ba_monitoring_p2">
                        </div>
                        <div class="mb-3">
                            <label for="blok3_file_ba_monitoring_p2" class="form-label">File BA Monitoring P2</label>
                            <input type="file" class="form-control" id="blok3_file_ba_monitoring_p2" name="blok3_file_ba_monitoring_p2[]" multiple>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="previewModal" tabindex="-1" aria-labelledby="previewModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="previewModalLabel">Detail Data Pemeliharaan P2</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="preview-field">
                        <span class="preview-field-label">ID Rehabilitasi:</span>
                        <span class="preview-field-value" id="preview_id_rehabilitasi"></span>
                    </div>
                    <div class="preview-field">
                        <span class="preview-field-label">Nama Pemegang:</span>
                        <span class="preview-field-value" id="preview_nama_pemegang"></span>
                    </div>
                    <hr class="my-4">
                    <h5 class="preview-section-title">Blok 1</h5>
                    <div class="preview-field">
                        <span class="preview-field-label">Tahun Pelaksanaan P2:</span>
                        <span class="preview-field-value" id="preview_blok1_tahun_pelaksanaan_p2"></span>
                    </div>
                    <div class="preview-field">
                        <span class="preview-field-label">Luas (ha) P2:</span>
                        <span class="preview-field-value" id="preview_blok1_luas_ha_p2"></span>
                    </div>
                    <div class="preview-field">
                        <span class="preview-field-label">Link Foto Geotagging P2:</span>
                        <span class="preview-field-value" id="preview_blok1_link_foto_geotagging_p2"></span>
                    </div>
                    <div class="preview-field">
                        <span class="preview-field-label">Jumlah Monitoring P2:</span>
                        <span class="preview-field-value" id="preview_blok1_jumlah_monitoring_p2"></span>
                    </div>
                    <div class="preview-field">
                        <span class="preview-field-label">No. Surat Permohonan Monitoring P2:</span>
                        <span class="preview-field-value" id="preview_blok1_no_surat_permohonan_monitoring_p2"></span>
                    </div>
                    <div class="preview-field">
                        <span class="preview-field-label">Tgl. Surat Permohonan Monitoring P2:</span>
                        <span class="preview-field-value" id="preview_blok1_tgl_surat_permohonan_monitoring_p2"></span>
                    </div>
                    <div class="preview-field">
                        <span class="preview-field-label">File Surat Permohonan Monitoring P2:</span>
                        <span class="preview-field-value" id="preview_blok1_file_surat_permohonan_monitoring_p2"></span>
                    </div>
                    <div class="preview-field">
                        <span class="preview-field-label">No. BA Monitoring P2:</span>
                        <span class="preview-field-value" id="preview_blok1_no_ba_monitoring_p2"></span>
                    </div>
                    <div class="preview-field">
                        <span class="preview-field-label">Tgl. BA Monitoring P2:</span>
                        <span class="preview-field-value" id="preview_blok1_tgl_ba_monitoring_p2"></span>
                    </div>
                    <div class="preview-field">
                        <span class="preview-field-label">File BA Monitoring P2:</span>
                        <span class="preview-field-value" id="preview_blok1_file_ba_monitoring_p2"></span>
                    </div>
                    <hr class="my-4">
                    <h5 class="preview-section-title">Blok 2</h5>
                    <div class="preview-field">
                        <span class="preview-field-label">Tahun Pelaksanaan P2:</span>
                        <span class="preview-field-value" id="preview_blok2_tahun_pelaksanaan_p2"></span>
                    </div>
                    <div class="preview-field">
                        <span class="preview-field-label">Luas (ha) P2:</span>
                        <span class="preview-field-value" id="preview_blok2_luas_ha_p2"></span>
                    </div>
                    <div class="preview-field">
                        <span class="preview-field-label">Link Foto Geotagging P2:</span>
                        <span class="preview-field-value" id="preview_blok2_link_foto_geotagging_p2"></span>
                    </div>
                    <div class="preview-field">
                        <span class="preview-field-label">Jumlah Monitoring P2:</span>
                        <span class="preview-field-value" id="preview_blok2_jumlah_monitoring_p2"></span>
                    </div>
                    <div class="preview-field">
                        <span class="preview-field-label">No. Surat Permohonan Monitoring P2:</span>
                        <span class="preview-field-value" id="preview_blok2_no_surat_permohonan_monitoring_p2"></span>
                    </div>
                    <div class="preview-field">
                        <span class="preview-field-label">Tgl. Surat Permohonan Monitoring P2:</span>
                        <span class="preview-field-value" id="preview_blok2_tgl_surat_permohonan_monitoring_p2"></span>
                    </div>
                    <div class="preview-field">
                        <span class="preview-field-label">File Surat Permohonan Monitoring P2:</span>
                        <span class="preview-field-value" id="preview_blok2_file_surat_permohonan_monitoring_p2"></span>
                    </div>
                    <div class="preview-field">
                        <span class="preview-field-label">No. BA Monitoring P2:</span>
                        <span class="preview-field-value" id="preview_blok2_no_ba_monitoring_p2"></span>
                    </div>
                    <div class="preview-field">
                        <span class="preview-field-label">Tgl. BA Monitoring P2:</span>
                        <span class="preview-field-value" id="preview_blok2_tgl_ba_monitoring_p2"></span>
                    </div>
                    <div class="preview-field">
                        <span class="preview-field-label">File BA Monitoring P2:</span>
                        <span class="preview-field-value" id="preview_blok2_file_ba_monitoring_p2"></span>
                    </div>
                    <hr class="my-4">
                    <h5 class="preview-section-title">Blok 3</h5>
                    <div class="preview-field">
                        <span class="preview-field-label">Tahun Pelaksanaan P2:</span>
                        <span class="preview-field-value" id="preview_blok3_tahun_pelaksanaan_p2"></span>
                    </div>
                    <div class="preview-field">
                        <span class="preview-field-label">Luas (ha) P2:</span>
                        <span class="preview-field-value" id="preview_blok3_luas_ha_p2"></span>
                    </div>
                    <div class="preview-field">
                        <span class="preview-field-label">Link Foto Geotagging P2:</span>
                        <span class="preview-field-value" id="preview_blok3_link_foto_geotagging_p2"></span>
                    </div>
                    <div class="preview-field">
                        <span class="preview-field-label">Jumlah Monitoring P2:</span>
                        <span class="preview-field-value" id="preview_blok3_jumlah_monitoring_p2"></span>
                    </div>
                    <div class="preview-field">
                        <span class="preview-field-label">No. Surat Permohonan Monitoring P2:</span>
                        <span class="preview-field-value" id="preview_blok3_no_surat_permohonan_monitoring_p2"></span>
                    </div>
                    <div class="preview-field">
                        <span class="preview-field-label">Tgl. Surat Permohonan Monitoring P2:</span>
                        <span class="preview-field-value" id="preview_blok3_tgl_surat_permohonan_monitoring_p2"></span>
                    </div>
                    <div class="preview-field">
                        <span class="preview-field-label">File Surat Permohonan Monitoring P2:</span>
                        <span class="preview-field-value" id="preview_blok3_file_surat_permohonan_monitoring_p2"></span>
                    </div>
                    <div class="preview-field">
                        <span class="preview-field-label">No. BA Monitoring P2:</span>
                        <span class="preview-field-value" id="preview_blok3_no_ba_monitoring_p2"></span>
                    </div>
                    <div class="preview-field">
                        <span class="preview-field-label">Tgl. BA Monitoring P2:</span>
                        <span class="preview-field-value" id="preview_blok3_tgl_ba_monitoring_p2"></span>
                    </div>
                    <div class="preview-field">
                        <span class="preview-field-label">File BA Monitoring P2:</span>
                        <span class="preview-field-value" id="preview_blok3_file_ba_monitoring_p2"></span>
                    </div>
                    <div class="preview-field">
                        <span class="preview-field-label">Status:</span>
                        <span class="preview-field-value" id="preview_status"></span>
                    </div>
                    <div class="preview-field">
                        <span class="preview-field-label">Catatan Pimpinan:</span>
                        <span class="preview-field-value" id="preview_catatan_pimpinan"></span>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="verifikasiModal" tabindex="-1" aria-labelledby="verifikasiModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="verifikasiForm">
                    <div class="modal-header">
                        <h5 class="modal-title" id="verifikasiModalLabel">Verifikasi Data Pemeliharaan P2</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="verifikasi_id_pemeliharaan2" name="id_pemeliharaan2">
                        <div class="mb-3">
                            <label for="verifikasi_status" class="form-label">Status Verifikasi</label>
                            <select class="form-control" id="verifikasi_status" name="status" required>
                                <option value="lengkap">Lengkap</option>
                                <option value="belum lengkap">Belum Lengkap</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="verifikasi_catatan" class="form-label">Catatan Pimpinan</label>
                            <textarea class="form-control" id="verifikasi_catatan" name="catatan_pimpinan" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-primary">Simpan Verifikasi</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).ready(function() {
            // Function to handle form submission
            $('#pemeliharaan2Form').submit(function(e) {
                e.preventDefault();
                var formData = new FormData(this);
                var url = "<?= base_url('pimpinan/simpanDataPemeliharaan2') ?>";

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
                                $('#pemeliharaan2Modal').modal('hide');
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

            // Function to show preview modal with data
            $(document).on('click', '.btn-preview', function() {
                const id = $(this).data('id');
                $.ajax({
                    url: '<?= base_url('pimpinan/getPemeliharaan2/') ?>' + id,
                    type: 'GET',
                    success: function(response) {
                        if (response.status === 'success') {
                            const data = response.data;
                            $('#preview_id_rehabilitasi').text(data.id_rehabilitasi);
                            $('#preview_nama_pemegang').text(data.nama_pemegang);
                            $('#preview_status_pemeliharaan1').text(data.status_pemeliharaan1)
                            $('#preview_status').text(data.status);
                            $('#preview_catatan_pimpinan').text(data.catatan_pimpinan);

                            // Mengisi data preview blok 1
                            $('#preview_blok1_tahun_pelaksanaan_p2').text(data.blok1_tahun_pelaksanaan_p2 || '-');
                            $('#preview_blok1_luas_ha_p2').text(data.blok1_luas_ha_p2 || '-');
                            $('#preview_blok1_link_foto_geotagging_p2').text(data.blok1_link_foto_geotagging_p2 || '-');
                            $('#preview_blok1_jumlah_monitoring_p2').text(data.blok1_jumlah_monitoring_p2 || '-');
                            $('#preview_blok1_no_surat_permohonan_monitoring_p2').text(data.blok1_no_surat_permohonan_monitoring_p2 || '-');
                            $('#preview_blok1_tgl_surat_permohonan_monitoring_p2').text(data.blok1_tgl_surat_permohonan_monitoring_p2 || '-');
                            $('#preview_blok1_file_surat_permohonan_monitoring_p2').html(displayFiles(data.blok1_file_surat_permohonan_monitoring_p2));
                            $('#preview_blok1_no_ba_monitoring_p2').text(data.blok1_no_ba_monitoring_p2 || '-');
                            $('#preview_blok1_tgl_ba_monitoring_p2').text(data.blok1_tgl_ba_monitoring_p2 || '-');
                            $('#preview_blok1_file_ba_monitoring_p2').html(displayFiles(data.blok1_file_ba_monitoring_p2));

                            // Mengisi data preview blok 2
                            $('#preview_blok2_tahun_pelaksanaan_p2').text(data.blok2_tahun_pelaksanaan_p2 || '-');
                            $('#preview_blok2_luas_ha_p2').text(data.blok2_luas_ha_p2 || '-');
                            $('#preview_blok2_link_foto_geotagging_p2').text(data.blok2_link_foto_geotagging_p2 || '-');
                            $('#preview_blok2_jumlah_monitoring_p2').text(data.blok2_jumlah_monitoring_p2 || '-');
                            $('#preview_blok2_no_surat_permohonan_monitoring_p2').text(data.blok2_no_surat_permohonan_monitoring_p2 || '-');
                            $('#preview_blok2_tgl_surat_permohonan_monitoring_p2').text(data.blok2_tgl_surat_permohonan_monitoring_p2 || '-');
                            $('#preview_blok2_file_surat_permohonan_monitoring_p2').html(displayFiles(data.blok2_file_surat_permohonan_monitoring_p2));
                            $('#preview_blok2_no_ba_monitoring_p2').text(data.blok2_no_ba_monitoring_p2 || '-');
                            $('#preview_blok2_tgl_ba_monitoring_p2').text(data.blok2_tgl_ba_monitoring_p2 || '-');
                            $('#preview_blok2_file_ba_monitoring_p2').html(displayFiles(data.blok2_file_ba_monitoring_p2));

                            // Mengisi data preview blok 3
                            $('#preview_blok3_tahun_pelaksanaan_p2').text(data.blok3_tahun_pelaksanaan_p2 || '-');
                            $('#preview_blok3_luas_ha_p2').text(data.blok3_luas_ha_p2 || '-');
                            $('#preview_blok3_link_foto_geotagging_p2').text(data.blok3_link_foto_geotagging_p2 || '-');
                            $('#preview_blok3_jumlah_monitoring_p2').text(data.blok3_jumlah_monitoring_p2 || '-');
                            $('#preview_blok3_no_surat_permohonan_monitoring_p2').text(data.blok3_no_surat_permohonan_monitoring_p2 || '-');
                            $('#preview_blok3_tgl_surat_permohonan_monitoring_p2').text(data.blok3_tgl_surat_permohonan_monitoring_p2 || '-');
                            $('#preview_blok3_file_surat_permohonan_monitoring_p2').html(displayFiles(data.blok3_file_surat_permohonan_monitoring_p2));
                            $('#preview_blok3_no_ba_monitoring_p2').text(data.blok3_no_ba_monitoring_p2 || '-');
                            $('#preview_blok3_tgl_ba_monitoring_p2').text(data.blok3_tgl_ba_monitoring_p2 || '-');
                            $('#preview_blok3_file_ba_monitoring_p2').html(displayFiles(data.blok3_file_ba_monitoring_p2));

                            $('#previewModal').modal('show');
                        } else {
                            Swal.fire('Gagal!', response.message, 'error');
                        }
                    },
                    error: function() {
                        Swal.fire('Error!', 'Terjadi kesalahan saat mengambil data.', 'error');
                    }
                });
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

            const verifikasiModal = new bootstrap.Modal(document.getElementById('verifikasiModal'));

            // Aksi tombol Verifikasi
            $(document).on('click', '.btn-verifikasi', function() {
                const rowData = $(this).closest('tr').data('row');

                $('#verifikasi_id_pemeliharaan2').val(rowData.id_pemeliharaan2);

                $('#verifikasiForm')[0].reset();

                verifikasiModal.show();
            });

            // Handle verifikasi form submission
            $('#verifikasiForm').submit(function(e) {
                e.preventDefault();
                var formData = $(this).serialize();
                var url = "<?= base_url('pimpinan/pemeliharaan2/verifikasi') ?>";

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