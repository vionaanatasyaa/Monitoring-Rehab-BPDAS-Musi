<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pemeliharaan P2</title>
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

        /* CSS to hide the ID field in preview modal */
        #previewIdField {
            display: none;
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

    <?= $this->include('partials/sidebar_user') ?>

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

        <table>
            <thead>
                <tr>
                    <th>ID Rehabilitasi</th>
                    <th>Nama Pemegang</th>
                    <th>Status P2</th> <th>Aksi</th>
                </tr>
            </thead>
           <tbody id="dataTabel">
    <?php if (!empty($pemeliharaan2List)): ?>
        <?php foreach ($pemeliharaan2List as $row): ?>
            <tr data-id="<?= esc($row['id_pemeliharaan2']) ?>" data-row='<?= esc(json_encode($row), 'attr') ?>'>
                <td><?= esc($row['id_rehabilitasi'] ?? '') ?></td>
                <td><?= esc($row['nama_pemegang'] ?? '-') ?></td>
                <td><?= esc(ucfirst($row['status'] ?? '-')) ?></td> <td>
                    <button class="btn btn-outline-success btn-sm me-2 btn-preview" data-id="<?= esc($row['id_pemeliharaan2']) ?>"><i class="fas fa-eye"></i> Preview</button>
                    <?php if (session()->get('role') === 'pimpinan'): ?>
                        <button class="btn btn-outline-success btn-sm me-2 btn-edit" data-id="<?= esc($row['id_pemeliharaan2']) ?>"><i class="fas fa-edit"></i> Edit</button>
                    <?php elseif (isset($row['status']) && $row['status'] === 'belum lengkap'): ?>
                        <button class="btn btn-outline-success btn-sm me-2 btn-edit" data-id="<?= esc($row['id_pemeliharaan2']) ?>"><i class="fas fa-redo"></i> Revisi Data</button>
                    <?php endif; ?>
                    <?php if (session()->get('role') === 'pimpinan'): ?>
                        <button class="btn btn-outline-danger btn-sm btn-delete" data-id="<?= esc($row['id_pemeliharaan2']) ?>"><i class="fas fa-trash"></i> Hapus</button>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr id="noDataRow">
            <td colspan="4" class="text-center py-4">Belum ada data. Silakan tambahkan data baru.</td>
        </tr>
    <?php endif; ?>
</tbody>
        </table>

    </div>

    <div class="modal fade" id="formModal" tabindex="-1" aria-labelledby="formModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form id="formPemeliharaan2" method="post" enctype="multipart/form-data">
                    <div class="modal-header">
                        <h5 class="modal-title" id="formModalLabel">Data Pemeliharaan P2</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-3">
                            <input type="hidden" name="id" id="inputId" />
                            <input type="hidden" name="user_id" id="inputUserId" value="<?= session()->get('id') ?>" />
                            <input type="hidden" name="id_rehabilitasi" id="inputIdRehabilitasi" />


                           <div class="col-12" id="rehabilitasiDropdownContainer">
                                <label for="id_rehabilitasi" class="form-label">Data Rehabilitasi (ID Rehabilitasi - Nama Pemegang)</label>
                                <select id="id_rehabilitasi" name="id_rehabilitasi" class="form-control"> <option value="">Pilih Data Rehabilitasi</option>
                                    <?php foreach ($lokasiLengkapList as $lokasi): ?>
                                        <option value="<?= esc($lokasi['id_rehabilitasi']) ?>">
                                            <?= esc($lokasi['id_rehabilitasi']) ?> - <?= esc($lokasi['nama_pemegang']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <small class="form-text text-muted">Pilih data rehabilitasi yang status P1-nya sudah lengkap.</small>
                            </div>

                            <div class="col-12" id="rehabilitasiInfoDisplay" style="display: none;">
                                <div class="preview-field" id="displayIdRehabilitasiField">
                                    <span class="preview-field-label">ID Rehabilitasi:</span>
                                    <span class="form-control" id="displayIdRehabilitasi"></span>
                                </div>
                                <div class="preview-field">
                                    <span class="preview-field-label">Nama Pemegang Lokasi:</span>
                                    <span class="form-control" id="displayNamePemegang"></span>
                                </div>
                                <div class="preview-field">
                                    <span class="preview-field-label">Status Pemeliharaan P1:</span>
                                    <span class="form-control" id="displayStatusPemeliharaan1"></span>
                                </div>
                            </div>

                            <hr class="my-4">
                            <h5 class="modal-title preview-section-title">Blok I</h5>
                            <div class="col-12">
                                <label for="inputBlok1TahunPelaksanaanP2" class="form-label">Tahun Pelaksanaan P2</label>
                                <input type="number" id="inputBlok1TahunPelaksanaanP2" name="blok1_tahun_pelaksanaan_p2" placeholder="Tahun Pelaksanaan P2" class="form-control" max="<?= date('Y') + 1 ?>"/> </div>
                            <div class="col-12">
                                <label for="inputBlok1LuasHaP2" class="form-label">Luas (Ha)</label>
                                <input type="number" step="0.01" id="inputBlok1LuasHaP2" name="blok1_luas_ha_p2" placeholder="Luas dalam Hektar" class="form-control" min="0"/> </div>
                            <div class="col-12">
                                <label for="inputBlok1LinkFotoGeotaggingP2" class="form-label">Link foto geotagging tanaman P2 Blok I</label>
                                <input type="url" id="inputBlok1LinkFotoGeotaggingP2" name="blok1_link_foto_geotagging_p2" placeholder="http://example.com/foto_blok1_p2.jpg" class="form-control"/> </div>
                            <div class="col-12">
                                <label class="form-label">Dalam satu tahun berapa kali monitoring P2 yang dilakukan (Blok I)</label>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="blok1_jumlah_monitoring_p2" id="blok1Mon1P2" value="1">
                                    <label class="form-check-label" for="blok1Mon1P2">
                                        1
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="blok1_jumlah_monitoring_p2" id="blok1Mon2P2" value="2">
                                    <label class="form-check-label" for="blok1Mon2P2">
                                        2
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="blok1_jumlah_monitoring_p2" id="blok1MonOtherP2" value="Yang lain">
                                    <label class="form-check-label" for="blok1MonOtherP2">
                                        Yang lain:
                                    </label>
                                    <input type="text" class="form-control mt-2" id="blok1MonOtherTextP2" name="blok1_jumlah_monitoring_p2_other_text" placeholder="Sebutkan jumlah monitoring"/> </div>
                            </div>
                            <div class="col-12">
                                <label for="inputBlok1NoSuratPermohonanP2" class="form-label">Nomor Surat Permohonan Monitoring</label>
                                <input type="text" id="inputBlok1NoSuratPermohonanP2" name="blok1_no_surat_permohonan_monitoring_p2" placeholder="Nomor Surat Permohonan" class="form-control"/> </div>
                            <div class="col-12">
                                <label for="inputBlok1TglSuratPermohonanP2" class="form-label">Tanggal Surat Permohonan Monitoring</label>
                                <input type="date" id="inputBlok1TglSuratPermohonanP2" name="blok1_tgl_surat_permohonan_monitoring_p2" class="form-control"/> </div>
                            <div class="col-12">
                                <label for="fileBlok1SuratPermohonanP2" class="form-label">Mohon Upload Surat Permohonan Monitoring P2 Anda (PDF)</label>
                                <input type="file" id="fileBlok1SuratPermohonanP2" name="blok1_file_surat_permohonan_monitoring_p2" accept=".pdf" class="form-control"/> <small id="currentFileBlok1SuratPermohonanP2" class="form-text text-muted mt-2 d-block"></small>
                            </div>
                            <div class="col-12">
                                <label for="inputBlok1NoBaMonitoringP2" class="form-label">Nomor BA Monitoring P2</label>
                                <input type="text" id="inputBlok1NoBaMonitoringP2" name="blok1_no_ba_monitoring_p2" placeholder="Nomor BA Monitoring" class="form-control"/> </div>
                            <div class="col-12">
                                <label for="inputBlok1TglBaMonitoringP2" class="form-label">Tanggal BA Monitoring P2</label>
                                <input type="date" id="inputBlok1TglBaMonitoringP2" name="blok1_tgl_ba_monitoring_p2" class="form-control"/> </div>
                            <div class="col-12">
                                <label for="fileBlok1BaMonitoringP2" class="form-label">Mohon upload file PDF BA Monitoring P2 Anda</label>
                                <input type="file" id="fileBlok1BaMonitoringP2" name="blok1_file_ba_monitoring_p2[]" accept=".pdf" multiple class="form-control"/> <small id="currentFileBlok1BaMonitoringP2" class="form-text text-muted mt-2 d-block"></small>
                            </div>

                            <hr class="my-4">
                            <h5 class="modal-title preview-section-title">Blok II</h5>
                            <div class="col-12">
                                <label for="inputBlok2TahunPelaksanaanP2" class="form-label">Tahun Pelaksanaan P2</label>
                                <input type="number" id="inputBlok2TahunPelaksanaanP2" name="blok2_tahun_pelaksanaan_p2" placeholder="Tahun Pelaksanaan P2" class="form-control" max="<?= date('Y') + 1 ?>"/> </div>
                            <div class="col-12">
                                <label for="inputBlok2LuasHaP2" class="form-label">Luas (Ha)</label>
                                <input type="number" step="0.01" id="inputBlok2LuasHaP2" name="blok2_luas_ha_p2" placeholder="Luas dalam Hektar" class="form-control" min="0"/> </div>
                            <div class="col-12">
                                <label for="inputBlok2LinkFotoGeotaggingP2" class="form-label">Link foto geotagging tanaman P2 Blok II</label>
                                <input type="url" id="inputBlok2LinkFotoGeotaggingP2" name="blok2_link_foto_geotagging_p2" placeholder="http://example.com/foto_blok2_p2.jpg" class="form-control"/> </div>
                            <div class="col-12">
                                <label class="form-label">Dalam satu tahun berapa kali monitoring P2 yang dilakukan (Blok II)</label>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="blok2_jumlah_monitoring_p2" id="blok2Mon1P2" value="1">
                                    <label class="form-check-label" for="blok2Mon1P2">
                                        1
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="blok2_jumlah_monitoring_p2" id="blok2Mon2P2" value="2">
                                    <label class="form-check-label" for="blok2Mon2P2">
                                        2
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="blok2_jumlah_monitoring_p2" id="blok2MonOtherP2" value="Yang lain">
                                    <label class="form-check-label" for="blok2MonOtherP2">
                                        Yang lain:
                                    </label>
                                    <input type="text" class="form-control mt-2" id="blok2MonOtherTextP2" name="blok2_jumlah_monitoring_p2_other_text" placeholder="Sebutkan jumlah monitoring"/> </div>
                            </div>
                            <div class="col-12">
                                <label for="inputBlok2NoSuratPermohonanP2" class="form-label">Nomor Surat Permohonan Monitoring</label>
                                <input type="text" id="inputBlok2NoSuratPermohonanP2" name="blok2_no_surat_permohonan_monitoring_p2" placeholder="Nomor Surat Permohonan" class="form-control"/> </div>
                            <div class="col-12">
                                <label for="inputBlok2TglSuratPermohonanP2" class="form-label">Tanggal Surat Permohonan Monitoring</label>
                                <input type="date" id="inputBlok2TglSuratPermohonanP2" name="blok2_tgl_surat_permohonan_monitoring_p2" class="form-control"/> </div>
                            <div class="col-12">
                                <label for="fileBlok2SuratPermohonanP2" class="form-label">Mohon Upload Surat Permohonan Monitoring P2 Anda (PDF)</label>
                                <input type="file" id="fileBlok2SuratPermohonanP2" name="blok2_file_surat_permohonan_monitoring_p2" accept=".pdf" class="form-control"/> <small id="currentFileBlok2SuratPermohonanP2" class="form-text text-muted mt-2 d-block"></small>
                            </div>
                            <div class="col-12">
                                <label for="inputBlok2NoBaMonitoringP2" class="form-label">Nomor BA Monitoring P2</label>
                                <input type="text" id="inputBlok2NoBaMonitoringP2" name="blok2_no_ba_monitoring_p2" placeholder="Nomor BA Monitoring" class="form-control"/> </div>
                            <div class="col-12">
                                <label for="inputBlok2TglBaMonitoringP2" class="form-label">Tanggal BA Monitoring P2</label>
                                <input type="date" id="inputBlok2TglBaMonitoringP2" name="blok2_tgl_ba_monitoring_p2" class="form-control"/> </div>
                            <div class="col-12">
                                <label for="fileBlok2BaMonitoringP2" class="form-label">Mohon upload file PDF BA Monitoring P2 Anda</label>
                                <input type="file" id="fileBlok2BaMonitoringP2" name="blok2_file_ba_monitoring_p2[]" accept=".pdf" multiple class="form-control"/> <small id="currentFileBlok2BaMonitoringP2" class="form-text text-muted mt-2 d-block"></small>
                            </div>

                            <hr class="my-4">
                            <h5 class="modal-title preview-section-title">Blok III</h5>
                            <div class="col-12">
                                <label for="inputBlok3TahunPelaksanaanP2" class="form-label">Tahun Pelaksanaan P2</label>
                                <input type="number" id="inputBlok3TahunPelaksanaanP2" name="blok3_tahun_pelaksanaan_p2" placeholder="Tahun Pelaksanaan P2" class="form-control" max="<?= date('Y') + 1 ?>"/> </div>
                            <div class="col-12">
                                <label for="inputBlok3LuasHaP2" class="form-label">Luas (Ha)</label>
                                <input type="number" step="0.01" id="inputBlok3LuasHaP2" name="blok3_luas_ha_p2" placeholder="Luas dalam Hektar" class="form-control" min="0"/> </div>
                            <div class="col-12">
                                <label for="inputBlok3LinkFotoGeotaggingP2" class="form-label">Link foto geotagging tanaman P2 Blok III</label>
                                <input type="url" id="inputBlok3LinkFotoGeotaggingP2" name="blok3_link_foto_geotagging_p2" placeholder="http://example.com/foto_blok3_p2.jpg" class="form-control"/> </div>
                            <div class="col-12">
                                <label class="form-label">Dalam satu tahun berapa kali monitoring P2 yang dilakukan (Blok III)</label>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="blok3_jumlah_monitoring_p2" id="blok3Mon1P2" value="1">
                                    <label class="form-check-label" for="blok3Mon1P2">
                                        1
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="blok3_jumlah_monitoring_p2" id="blok3Mon2P2" value="2">
                                    <label class="form-check-label" for="blok3Mon2P2">
                                        2
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="blok3_jumlah_monitoring_p2" id="blok3MonOtherP2" value="Yang lain">
                                    <label class="form-check-label" for="blok3MonOtherP2">
                                        Yang lain:
                                    </label>
                                    <input type="text" class="form-control mt-2" id="blok3MonOtherTextP2" name="blok3_jumlah_monitoring_p2_other_text" placeholder="Sebutkan jumlah monitoring"/> </div>
                            </div>
                            <div class="col-12">
                                <label for="inputBlok3NoSuratPermohonanP2" class="form-label">Nomor Surat Permohonan Monitoring</label>
                                <input type="text" id="inputBlok3NoSuratPermohonanP2" name="blok3_no_surat_permohonan_monitoring_p2" placeholder="Nomor Surat Permohonan" class="form-control"/> </div>
                            <div class="col-12">
                                <label for="inputBlok3TglSuratPermohonanP2" class="form-label">Tanggal Surat Permohonan Monitoring</label>
                                <input type="date" id="inputBlok3TglSuratPermohonanP2" name="blok3_tgl_surat_permohonan_monitoring_p2" class="form-control"/> </div>
                            <div class="col-12">
                                <label for="fileBlok3SuratPermohonanP2" class="form-label">Mohon Upload Surat Permohonan Monitoring P2 Anda (PDF)</label>
                                <input type="file" id="fileBlok3SuratPermohonanP2" name="blok3_file_surat_permohonan_monitoring_p2" accept=".pdf" class="form-control"/> <small id="currentFileBlok3SuratPermohonanP2" class="form-text text-muted mt-2 d-block"></small>
                            </div>
                            <div class="col-12">
                                <label for="inputBlok3NoBaMonitoringP2" class="form-label">Nomor BA Monitoring P2</label>
                                <input type="text" id="inputBlok3NoBaMonitoringP2" name="blok3_no_ba_monitoring_p2" placeholder="Nomor BA Monitoring" class="form-control"/> </div>
                            <div class="col-12">
                                <label for="inputBlok3TglBaMonitoringP2" class="form-label">Tanggal BA Monitoring P2</label>
                                <input type="date" id="inputBlok3TglBaMonitoringP2" name="blok3_tgl_ba_monitoring_p2" class="form-control"/> </div>
                            <div class="col-12">
                                <label for="fileBlok3BaMonitoringP2" class="form-label">Mohon upload file PDF BA Monitoring P2 Anda</label>
                                <input type="file" id="fileBlok3BaMonitoringP2" name="blok3_file_ba_monitoring_p2[]" accept=".pdf" multiple class="form-control"/> <small id="currentFileBlok3BaMonitoringP2" class="form-text text-muted mt-2 d-block"></small>
                            </div>

                            <hr class="my-4">
                            <h5 class="modal-title preview-section-title">Status Data dan Catatan</h5>
                            <div class="col-12">
                                <label for="inputStatus" class="form-label">Status</label>
                                <select id="inputStatus" name="status" class="form-control" disabled>
                                    <option value="diproses">Diproses</option>
                                    <option value="lengkap">Lengkap</option>
                                    <option value="belum lengkap">Belum Lengkap</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label for="inputCatatan" class="form-label">Catatan</label>
                                <textarea id="inputCatatan" name="catatan" class="form-control" rows="3" placeholder="Tambahkan catatan jika diperlukan" readonly></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-primary">Simpan Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="modal fade" id="previewModal" tabindex="-1" aria-labelledby="previewModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="previewModalLabel">Preview Data Pemeliharaan P2</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12 mb-3" id="previewIdField" style="display: none;">
                            <label for="previewId" class="form-label">ID Pemeliharaan P2</label>
                            <input type="text" id="previewId" class="form-control" readonly>
                        </div>
                        <div class="col-12 mb-3">
                            <label for="previewIdRehabilitasi" class="form-label">ID Rehabilitasi</label>
                            <input type="text" id="previewIdRehabilitasi" class="form-control" readonly>
                        </div>
                        <div class="col-12 mb-3">
                            <label for="previewNamaPemegang" class="form-label">Nama Pemegang</label>
                            <input type="text" id="previewNamaPemegang" class="form-control" readonly>
                        </div>
                        <div class="col-12 mb-3">
    <label for="previewStatusPemeliharaan1" class="form-label">Status Pemeliharaan P1</label>
    <input type="text" id="previewStatusPemeliharaan1" class="form-control" readonly>
</div>

                        <hr class="my-4">
                        <h5 class="modal-title preview-section-title">Blok I</h5>
                        <div class="col-12 mb-3">
                            <label for="previewBlok1TahunPelaksanaanP2" class="form-label">Tahun Pelaksanaan P2</label>
                            <input type="text" id="previewBlok1TahunPelaksanaanP2" class="form-control" readonly>
                        </div>
                        <div class="col-12 mb-3">
                            <label for="previewBlok1LuasHaP2" class="form-label">Luas (Ha)</label>
                            <input type="text" id="previewBlok1LuasHaP2" class="form-control" readonly>
                        </div>
                        <div class="col-12 mb-3">
                            <label for="previewBlok1LinkFotoGeotaggingP2" class="form-label">Link foto geotagging tanaman P2 Blok I</label>
                            <div class="form-control" id="previewBlok1LinkFotoGeotaggingP2"></div>
                        </div>
                        <div class="col-12 mb-3">
                            <label for="previewBlok1JumlahMonitoringP2" class="form-label">Jumlah Monitoring P2 (Blok I)</label>
                            <input type="text" id="previewBlok1JumlahMonitoringP2" class="form-control" readonly>
                        </div>
                        <div class="col-12 mb-3">
                            <label for="previewBlok1NoSuratPermohonanP2" class="form-label">Nomor Surat Permohonan Monitoring</label>
                            <input type="text" id="previewBlok1NoSuratPermohonanP2" class="form-control" readonly>
                        </div>
                        <div class="col-12 mb-3">
                            <label for="previewBlok1TglSuratPermohonanP2" class="form-label">Tanggal Surat Permohonan Monitoring</label>
                            <input type="text" id="previewBlok1TglSuratPermohonanP2" class="form-control" readonly>
                        </div>
                        <div class="col-12 mb-3">
                            <label for="previewFileBlok1SuratPermohonanP2" class="form-label">File Surat Permohonan Monitoring P2</label>
                            <div class="form-control" id="previewFileBlok1SuratPermohonanP2"></div>
                        </div>
                        <div class="col-12 mb-3">
                            <label for="previewBlok1NoBaMonitoringP2" class="form-label">Nomor BA Monitoring P2</label>
                            <input type="text" id="previewBlok1NoBaMonitoringP2" class="form-control" readonly>
                        </div>
                        <div class="col-12 mb-3">
                            <label for="previewBlok1TglBaMonitoringP2" class="form-label">Tanggal BA Monitoring P2</label>
                            <input type="text" id="previewBlok1TglBaMonitoringP2" class="form-control" readonly>
                        </div>
                        <div class="col-12 mb-3">
                            <label for="previewFileBlok1BaMonitoringP2" class="form-label">File BA Monitoring P2</label>
                            <div class="form-control" id="previewFileBlok1BaMonitoringP2"></div>
                        </div>
                        <hr class="my-4">
                        <h5 class="modal-title preview-section-title">Blok II</h5>
                        <div class="col-12 mb-3">
                            <label for="previewBlok2TahunPelaksanaanP2" class="form-label">Tahun Pelaksanaan P2</label>
                            <input type="text" id="previewBlok2TahunPelaksanaanP2" class="form-control" readonly>
                        </div>
                        <div class="col-12 mb-3">
                            <label for="previewBlok2LuasHaP2" class="form-label">Luas (Ha)</label>
                            <input type="text" id="previewBlok2LuasHaP2" class="form-control" readonly>
                        </div>
                        <div class="col-12 mb-3">
                            <label for="previewBlok2LinkFotoGeotaggingP2" class="form-label">Link foto geotagging tanaman P2 Blok II</label>
                            <div class="form-control" id="previewBlok2LinkFotoGeotaggingP2"></div>
                        </div>
                        <div class="col-12 mb-3">
                            <label for="previewBlok2JumlahMonitoringP2" class="form-label">Jumlah Monitoring P2 (Blok II)</label>
                            <input type="text" id="previewBlok2JumlahMonitoringP2" class="form-control" readonly>
                        </div>
                        <div class="col-12 mb-3">
                            <label for="previewBlok2NoSuratPermohonanP2" class="form-label">Nomor Surat Permohonan Monitoring</label>
                            <input type="text" id="previewBlok2NoSuratPermohonanP2" class="form-control" readonly>
                        </div>
                        <div class="col-12 mb-3">
                            <label for="previewBlok2TglSuratPermohonanP2" class="form-label">Tanggal Surat Permohonan Monitoring</label>
                            <input type="text" id="previewBlok2TglSuratPermohonanP2" class="form-control" readonly>
                        </div>
                        <div class="col-12 mb-3">
                            <label for="previewFileBlok2SuratPermohonanP2" class="form-label">File Surat Permohonan Monitoring P2</label>
                            <div class="form-control" id="previewFileBlok2SuratPermohonanP2"></div>
                        </div>
                        <div class="col-12 mb-3">
                            <label for="previewBlok2NoBaMonitoringP2" class="form-label">Nomor BA Monitoring P2</label>
                            <input type="text" id="previewBlok2NoBaMonitoringP2" class="form-control" readonly>
                        </div>
                        <div class="col-12 mb-3">
                            <label for="previewBlok2TglBaMonitoringP2" class="form-label">Tanggal BA Monitoring P2</label>
                            <input type="text" id="previewBlok2TglBaMonitoringP2" class="form-control" readonly>
                        </div>
                        <div class="col-12 mb-3">
                            <label for="previewFileBlok2BaMonitoringP2" class="form-label">File BA Monitoring P2</label>
                            <div class="form-control" id="previewFileBlok2BaMonitoringP2"></div>
                        </div>
                        <hr class="my-4">
                        <h5 class="modal-title preview-section-title">Blok III</h5>
                        <div class="col-12 mb-3">
                            <label for="previewBlok3TahunPelaksanaanP2" class="form-label">Tahun Pelaksanaan P2</label>
                            <input type="text" id="previewBlok3TahunPelaksanaanP2" class="form-control" readonly>
                        </div>
                        <div class="col-12 mb-3">
                            <label for="previewBlok3LuasHaP2" class="form-label">Luas (Ha)</label>
                            <input type="text" id="previewBlok3LuasHaP2" class="form-control" readonly>
                        </div>
                        <div class="col-12 mb-3">
                            <label for="previewBlok3LinkFotoGeotaggingP2" class="form-label">Link foto geotagging tanaman P2 Blok III</label>
                            <div class="form-control" id="previewBlok3LinkFotoGeotaggingP2"></div>
                        </div>
                        <div class="col-12 mb-3">
                            <label for="previewBlok3JumlahMonitoringP2" class="form-label">Jumlah Monitoring P2 (Blok III)</label>
                            <input type="text" id="previewBlok3JumlahMonitoringP2" class="form-control" readonly>
                        </div>
                        <div class="col-12 mb-3">
                            <label for="previewBlok3NoSuratPermohonanP2" class="form-label">Nomor Surat Permohonan Monitoring</label>
                            <input type="text" id="previewBlok3NoSuratPermohonanP2" class="form-control" readonly>
                        </div>
                        <div class="col-12 mb-3">
                            <label for="previewBlok3TglSuratPermohonanP2" class="form-label">Tanggal Surat Permohonan Monitoring</label>
                            <input type="text" id="previewBlok3TglSuratPermohonanP2" class="form-control" readonly>
                        </div>
                        <div class="col-12 mb-3">
                            <label for="previewFileBlok3SuratPermohonanP2" class="form-label">File Surat Permohonan Monitoring P2</label>
                            <div class="form-control" id="previewFileBlok3SuratPermohonanP2"></div>
                        </div>
                        <div class="col-12 mb-3">
                            <label for="previewBlok3NoBaMonitoringP2" class="form-label">Nomor BA Monitoring P2</label>
                            <input type="text" id="previewBlok3NoBaMonitoringP2" class="form-control" readonly>
                        </div>
                        <div class="col-12 mb-3">
                            <label for="previewBlok3TglBaMonitoringP2" class="form-label">Tanggal BA Monitoring P2</label>
                            <input type="text" id="previewBlok3TglBaMonitoringP2" class="form-control" readonly>
                        </div>
                        <div class="col-12 mb-3">
                            <label for="previewFileBlok3BaMonitoringP2" class="form-label">File BA Monitoring P2</label>
                            <div class="form-control" id="previewFileBlok3BaMonitoringP2"></div>
                        </div>
                        <hr class="my-4">
                        <h5 class="modal-title preview-section-title">Status Data dan Catatan</h5>
                        <div class="col-12 mb-3">
                            <label for="previewStatus" class="form-label">Status</label>
                            <input type="text" id="previewStatus" class="form-control" readonly>
                        </div>
                        <div class="col-12 mb-3">
                            <label for="previewCatatan" class="form-label">Catatan</label>
                            <textarea id="previewCatatan" class="form-control" rows="3" readonly></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $(document).ready(function() {

             // Handle radio button for 'Yang lain' input
            $('input[type=radio][name="blok1_jumlah_monitoring_p2"]').change(function() {
                if (this.value === 'Yang lain') {
                    $('#blok1MonOtherTextP2').prop('disabled', false).prop('required', true);
                } else {
                    $('#blok1MonOtherTextP2').prop('disabled', true).prop('required', false).val('');
                }
            });

            $('input[type=radio][name="blok2_jumlah_monitoring_p2"]').change(function() {
                if (this.value === 'Yang lain') {
                    $('#blok2MonOtherTextP2').prop('disabled', false).prop('required', true);
                } else {
                    $('#blok2MonOtherTextP2').prop('disabled', true).prop('required', false).val('');
                }
            });

            $('input[type=radio][name="blok3_jumlah_monitoring_p2"]').change(function() {
                if (this.value === 'Yang lain') {
                    $('#blok3MonOtherTextP2').prop('disabled', false).prop('required', true);
                } else {
                    $('#blok3MonOtherTextP2').prop('disabled', true).prop('required', false).val('');
                }
            });

            // Handle preview button click
            $('#dataTabel').on('click', '.btn-preview', function() {
                const id = $(this).data('id');
                const row = $(this).closest('tr').data('row');

                // Populate preview modal with data
                $('#previewId').val(row.id_pemeliharaan2);
                $('#previewIdRehabilitasi').val(row.id_rehabilitasi);
                $('#previewNamaPemegang').val(row.nama_pemegang);
                $('#previewStatusPemeliharaan1').val(row.status_pemeliharaan1);

                // Blok I
                $('#previewBlok1TahunPelaksanaanP2').val(row.blok1_tahun_pelaksanaan_p2);
                $('#previewBlok1LuasHaP2').val(row.blok1_luas_ha_p2);
                $('#previewBlok1LinkFotoGeotaggingP2').html(row.blok1_link_foto_geotagging_p2 ? `<a href="${row.blok1_link_foto_geotagging_p2}" target="_blank">${row.blok1_link_foto_geotagging_p2}</a>` : '-');
                $('#previewBlok1JumlahMonitoringP2').val(row.blok1_jumlah_monitoring_p2 === 'Yang lain' ? `${row.blok1_jumlah_monitoring_p2} (${row.blok1_jumlah_monitoring_p2_other_text})` : row.blok1_jumlah_monitoring_p2);
                $('#previewBlok1NoSuratPermohonanP2').val(row.blok1_no_surat_permohonan_monitoring_p2);
                $('#previewBlok1TglSuratPermohonanP2').val(row.blok1_tgl_surat_permohonan_monitoring_p2);
                $('#previewFileBlok1SuratPermohonanP2').html(row.blok1_file_surat_permohonan_monitoring_p2 ? `<a href="/uploads/${row.blok1_file_surat_permohonan_monitoring_p2}" target="_blank">${row.blok1_file_surat_permohonan_monitoring_p2}</a>` : '-');
                $('#previewBlok1NoBaMonitoringP2').val(row.blok1_no_ba_monitoring_p2);
                $('#previewBlok1TglBaMonitoringP2').val(row.blok1_tgl_ba_monitoring_p2);
                if (row.blok1_file_ba_monitoring_p2) {
                    const files = JSON.parse(row.blok1_file_ba_monitoring_p2);
                    let fileLinks = files.map(file => `<a href="/uploads/${file}" target="_blank">${file}</a>`).join('<br>');
                    $('#previewFileBlok1BaMonitoringP2').html(fileLinks);
                } else {
                    $('#previewFileBlok1BaMonitoringP2').text('-');
                }


                // Blok II
                $('#previewBlok2TahunPelaksanaanP2').val(row.blok2_tahun_pelaksanaan_p2);
                $('#previewBlok2LuasHaP2').val(row.blok2_luas_ha_p2);
                $('#previewBlok2LinkFotoGeotaggingP2').html(row.blok2_link_foto_geotagging_p2 ? `<a href="${row.blok2_link_foto_geotagging_p2}" target="_blank">${row.blok2_link_foto_geotagging_p2}</a>` : '-');
                $('#previewBlok2JumlahMonitoringP2').val(row.blok2_jumlah_monitoring_p2 === 'Yang lain' ? `${row.blok2_jumlah_monitoring_p2} (${row.blok2_jumlah_monitoring_p2_other_text})` : row.blok2_jumlah_monitoring_p2);
                $('#previewBlok2NoSuratPermohonanP2').val(row.blok2_no_surat_permohonan_monitoring_p2);
                $('#previewBlok2TglSuratPermohonanP2').val(row.blok2_tgl_surat_permohonan_monitoring_p2);
                $('#previewFileBlok2SuratPermohonanP2').html(row.blok2_file_surat_permohonan_monitoring_p2 ? `<a href="/uploads/${row.blok2_file_surat_permohonan_monitoring_p2}" target="_blank">${row.blok2_file_surat_permohonan_monitoring_p2}</a>` : '-');
                $('#previewBlok2NoBaMonitoringP2').val(row.blok2_no_ba_monitoring_p2);
                $('#previewBlok2TglBaMonitoringP2').val(row.blok2_tgl_ba_monitoring_p2);
                if (row.blok2_file_ba_monitoring_p2) {
                    const files = JSON.parse(row.blok2_file_ba_monitoring_p2);
                    let fileLinks = files.map(file => `<a href="/uploads/${file}" target="_blank">${file}</a>`).join('<br>');
                    $('#previewFileBlok2BaMonitoringP2').html(fileLinks);
                } else {
                    $('#previewFileBlok2BaMonitoringP2').text('-');
                }
                
                // Blok III
                $('#previewBlok3TahunPelaksanaanP2').val(row.blok3_tahun_pelaksanaan_p2);
                $('#previewBlok3LuasHaP2').val(row.blok3_luas_ha_p2);
                $('#previewBlok3LinkFotoGeotaggingP2').html(row.blok3_link_foto_geotagging_p2 ? `<a href="${row.blok3_link_foto_geotagging_p2}" target="_blank">${row.blok3_link_foto_geotagging_p2}</a>` : '-');
                $('#previewBlok3JumlahMonitoringP2').val(row.blok3_jumlah_monitoring_p2 === 'Yang lain' ? `${row.blok3_jumlah_monitoring_p2} (${row.blok3_jumlah_monitoring_p2_other_text})` : row.blok3_jumlah_monitoring_p2);
                $('#previewBlok3NoSuratPermohonanP2').val(row.blok3_no_surat_permohonan_monitoring_p2);
                $('#previewBlok3TglSuratPermohonanP2').val(row.blok3_tgl_surat_permohonan_monitoring_p2);
                $('#previewFileBlok3SuratPermohonanP2').html(row.blok3_file_surat_permohonan_monitoring_p2 ? `<a href="/uploads/${row.blok3_file_surat_permohonan_monitoring_p2}" target="_blank">${row.blok3_file_surat_permohonan_monitoring_p2}</a>` : '-');
                $('#previewBlok3NoBaMonitoringP2').val(row.blok3_no_ba_monitoring_p2);
                $('#previewBlok3TglBaMonitoringP2').val(row.blok3_tgl_ba_monitoring_p2);
                if (row.blok3_file_ba_monitoring_p2) {
                    const files = JSON.parse(row.blok3_file_ba_monitoring_p2);
                    let fileLinks = files.map(file => `<a href="/uploads/${file}" target="_blank">${file}</a>`).join('<br>');
                    $('#previewFileBlok3BaMonitoringP2').html(fileLinks);
                } else {
                    $('#previewFileBlok3BaMonitoringP2').text('-');
                }
                
                // Status and Catatan
                $('#previewStatus').val(row.status);
                $('#previewCatatan').val(row.catatan || '-');

                // Show modal
                const previewModal = new bootstrap.Modal(document.getElementById('previewModal'));
                previewModal.show();
            });

            // Handle edit button click
            $('#dataTabel').on('click', '.btn-edit', function() {
                const id = $(this).data('id');
                const row = $(this).closest('tr').data('row');

                // Clear previous state and reset form
                $('#formModalLabel').text('Edit Data Pemeliharaan P2');
                $('#formPemeliharaan2')[0].reset();
                $('#formPemeliharaan2').attr('action', `/pemeliharaan2/update/${id}`);
                $('#inputId').val(id);
                
                // Hide dropdown and show read-only info
                $('#rehabilitasiDropdownContainer').hide();
                $('#rehabilitasiInfoDisplay').show();
                $('#displayIdRehabilitasi').text(row.id_rehabilitasi);
                $('#displayNamePemegang').text(row.nama_pemegang);
                $('#displayStatusPemeliharaan1').text(row.status_pemeliharaan1);


                // Populate form with existing data
                $('#inputIdRehabilitasi').val(row.id_rehabilitasi);

                // Blok I
                $('#inputBlok1TahunPelaksanaanP2').val(row.blok1_tahun_pelaksanaan_p2);
                $('#inputBlok1LuasHaP2').val(row.blok1_luas_ha_p2);
                $('#inputBlok1LinkFotoGeotaggingP2').val(row.blok1_link_foto_geotagging_p2);

                if (row.blok1_jumlah_monitoring_p2) {
                    if (row.blok1_jumlah_monitoring_p2 === 'Yang lain') {
                        $('#blok1MonOtherP2').prop('checked', true);
                        $('#blok1MonOtherTextP2').val(row.blok1_jumlah_monitoring_p2_other_text).prop('disabled', false).prop('required', true);
                    } else {
                        $(`input[name="blok1_jumlah_monitoring_p2"][value="${row.blok1_jumlah_monitoring_p2}"]`).prop('checked', true);
                        $('#blok1MonOtherTextP2').prop('disabled', true).val('');
                    }
                }
                
                $('#inputBlok1NoSuratPermohonanP2').val(row.blok1_no_surat_permohonan_monitoring_p2);
                $('#inputBlok1TglSuratPermohonanP2').val(row.blok1_tgl_surat_permohonan_monitoring_p2);
                $('#currentFileBlok1SuratPermohonanP2').html(row.blok1_file_surat_permohonan_monitoring_p2 ? `File saat ini: <a href="/uploads/${row.blok1_file_surat_permohonan_monitoring_p2}" target="_blank">${row.blok1_file_surat_permohonan_monitoring_p2}</a>` : 'Tidak ada file');
                $('#inputBlok1NoBaMonitoringP2').val(row.blok1_no_ba_monitoring_p2);
                $('#inputBlok1TglBaMonitoringP2').val(row.blok1_tgl_ba_monitoring_p2);
                if (row.blok1_file_ba_monitoring_p2) {
                    const files = JSON.parse(row.blok1_file_ba_monitoring_p2);
                    let fileLinks = files.map(file => `<a href="/uploads/${file}" target="_blank">${file}</a>`).join(', ');
                    $('#currentFileBlok1BaMonitoringP2').html(`File saat ini: ${fileLinks}`);
                } else {
                    $('#currentFileBlok1BaMonitoringP2').text('Tidak ada file');
                }

                // Blok II
                $('#inputBlok2TahunPelaksanaanP2').val(row.blok2_tahun_pelaksanaan_p2);
                $('#inputBlok2LuasHaP2').val(row.blok2_luas_ha_p2);
                $('#inputBlok2LinkFotoGeotaggingP2').val(row.blok2_link_foto_geotagging_p2);

                if (row.blok2_jumlah_monitoring_p2) {
                    if (row.blok2_jumlah_monitoring_p2 === 'Yang lain') {
                        $('#blok2MonOtherP2').prop('checked', true);
                        $('#blok2MonOtherTextP2').val(row.blok2_jumlah_monitoring_p2_other_text).prop('disabled', false).prop('required', true);
                    } else {
                        $(`input[name="blok2_jumlah_monitoring_p2"][value="${row.blok2_jumlah_monitoring_p2}"]`).prop('checked', true);
                        $('#blok2MonOtherTextP2').prop('disabled', true).val('');
                    }
                }

                $('#inputBlok2NoSuratPermohonanP2').val(row.blok2_no_surat_permohonan_monitoring_p2);
                $('#inputBlok2TglSuratPermohonanP2').val(row.blok2_tgl_surat_permohonan_monitoring_p2);
                $('#currentFileBlok2SuratPermohonanP2').html(row.blok2_file_surat_permohonan_monitoring_p2 ? `File saat ini: <a href="/uploads/${row.blok2_file_surat_permohonan_monitoring_p2}" target="_blank">${row.blok2_file_surat_permohonan_monitoring_p2}</a>` : 'Tidak ada file');
                $('#inputBlok2NoBaMonitoringP2').val(row.blok2_no_ba_monitoring_p2);
                $('#inputBlok2TglBaMonitoringP2').val(row.blok2_tgl_ba_monitoring_p2);
                if (row.blok2_file_ba_monitoring_p2) {
                    const files = JSON.parse(row.blok2_file_ba_monitoring_p2);
                    let fileLinks = files.map(file => `<a href="/uploads/${file}" target="_blank">${file}</a>`).join(', ');
                    $('#currentFileBlok2BaMonitoringP2').html(`File saat ini: ${fileLinks}`);
                } else {
                    $('#currentFileBlok2BaMonitoringP2').text('Tidak ada file');
                }

                // Blok III
                $('#inputBlok3TahunPelaksanaanP2').val(row.blok3_tahun_pelaksanaan_p2);
                $('#inputBlok3LuasHaP2').val(row.blok3_luas_ha_p2);
                $('#inputBlok3LinkFotoGeotaggingP2').val(row.blok3_link_foto_geotagging_p2);

                if (row.blok3_jumlah_monitoring_p2) {
                    if (row.blok3_jumlah_monitoring_p2 === 'Yang lain') {
                        $('#blok3MonOtherP2').prop('checked', true);
                        $('#blok3MonOtherTextP2').val(row.blok3_jumlah_monitoring_p2_other_text).prop('disabled', false).prop('required', true);
                    } else {
                        $(`input[name="blok3_jumlah_monitoring_p2"][value="${row.blok3_jumlah_monitoring_p2}"]`).prop('checked', true);
                        $('#blok3MonOtherTextP2').prop('disabled', true).val('');
                    }
                }

                $('#inputBlok3NoSuratPermohonanP2').val(row.blok3_no_surat_permohonan_monitoring_p2);
                $('#inputBlok3TglSuratPermohonanP2').val(row.blok3_tgl_surat_permohonan_monitoring_p2);
                $('#currentFileBlok3SuratPermohonanP2').html(row.blok3_file_surat_permohonan_monitoring_p2 ? `File saat ini: <a href="/uploads/${row.blok3_file_surat_permohonan_monitoring_p2}" target="_blank">${row.blok3_file_surat_permohonan_monitoring_p2}</a>` : 'Tidak ada file');
                $('#inputBlok3NoBaMonitoringP2').val(row.blok3_no_ba_monitoring_p2);
                $('#inputBlok3TglBaMonitoringP2').val(row.blok3_tgl_ba_monitoring_p2);
                if (row.blok3_file_ba_monitoring_p2) {
                    const files = JSON.parse(row.blok3_file_ba_monitoring_p2);
                    let fileLinks = files.map(file => `<a href="/uploads/${file}" target="_blank">${file}</a>`).join(', ');
                    $('#currentFileBlok3BaMonitoringP2').html(`File saat ini: ${fileLinks}`);
                } else {
                    $('#currentFileBlok3BaMonitoringP2').text('Tidak ada file');
                }

                // Status and Catatan
                $('#inputStatus').val(row.status);
                $('#inputCatatan').val(row.catatan);

                // Show modal
                const formModal = new bootstrap.Modal(document.getElementById('formModal'));
                formModal.show();
            });

            // Handle add data button click
            $('#btnTambahData').on('click', function() {
                $('#formModalLabel').text('Tambah Data Pemeliharaan P2');
                $('#formPemeliharaan2')[0].reset();
                $('#formPemeliharaan2').attr('action', `/pemeliharaan2/save`);
                $('#rehabilitasiDropdownContainer').show();
                $('#rehabilitasiInfoDisplay').hide();
                $('#inputId').val('');

                // Clear file fields and other dynamic fields
                $('#currentFileBlok1SuratPermohonanP2').html('');
                $('#currentFileBlok1BaMonitoringP2').html('');
                $('#currentFileBlok2SuratPermohonanP2').html('');
                $('#currentFileBlok2BaMonitoringP2').html('');
                $('#currentFileBlok3SuratPermohonanP2').html('');
                $('#currentFileBlok3BaMonitoringP2').html('');

                 // Reset radio button and text field states
                $('input[name="blok1_jumlah_monitoring_p2"]').prop('checked', false);
                $('#blok1MonOtherTextP2').prop('disabled', true).val('');
                $('input[name="blok2_jumlah_monitoring_p2"]').prop('checked', false);
                $('#blok2MonOtherTextP2').prop('disabled', true).val('');
                $('input[name="blok3_jumlah_monitoring_p2"]').prop('checked', false);
                $('#blok3MonOtherTextP2').prop('disabled', true).val('');
            });

            // Handle delete button click (updated)
            $('#dataTabel').on('click', '.btn-delete', function() {
                const id = $(this).data('id');
                if (confirm('Apakah Anda yakin ingin menghapus data ini?')) {
                    $.ajax({
                        url: `/pemeliharaan2/delete/${id}`,
                        type: 'POST',
                        dataType: 'json',
                        success: function(response) {
                            if (response.status === 'success') {
                                alert(response.message);
                                $(`tr[data-id="${id}"]`).remove();
                            } else {
                                alert('Gagal menghapus data: ' + response.message);
                            }
                        },
                        error: function(xhr, status, error) {
                            alert('Terjadi kesalahan saat menghapus data.');
                        }
                    });
                }
            });

            // Handle form submission with AJAX (new code)
            $('#formPemeliharaan2').on('submit', function(event) {
                event.preventDefault(); // Prevent default form submission

                const form = $(this);
                const actionUrl = form.attr('action');
                const formData = new FormData(form[0]);

                $.ajax({
                    url: actionUrl,
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            alert(response.message);
                            const formModal = bootstrap.Modal.getInstance(document.getElementById('formModal'));
                            if (formModal) {
                                formModal.hide();
                            }
                            // Optionally, refresh a part of the table or reload data
                            location.reload(); 
                        } else {
                            alert('Gagal menyimpan data: ' + response.message);
                        }
                    },
                    error: function(xhr, status, error) {
                        alert('Terjadi kesalahan saat menyimpan data.');
                    }
                });
            });

            
        });
    </script>
</body>
</html>