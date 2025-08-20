<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pemeliharaan P1</title>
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

/* ... rest of your CSS ... */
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
        /* Removed .preview-field-value as we'll use .form-control */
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

        /* Removed .form-control-plaintext as we'll use .form-control for preview inputs */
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
                    <th>Status </th>
                    <th>Aksi</th>
                </tr>
            </thead>
           <tbody id="dataTabel">
    <?php if (!empty($pemeliharaanList)): ?>
        <?php foreach ($pemeliharaanList as $row): ?>
            <tr data-id="<?= esc($row['id_pemeliharaan1']) ?>" data-row='<?= esc(json_encode($row), 'attr') ?>'>
                <td><?= esc($row['id_rehabilitasi'] ?? '') ?></td>
                <td><?= esc($row['nama_pemegang'] ?? '-') ?></td>
                <td><?= esc(ucfirst($row['status'] ?? '-')) ?></td>
                <td>
                    <button class="btn btn-outline-success btn-sm me-2 btn-preview" data-id="<?= esc($row['id_pemeliharaan1']) ?>"><i class="fas fa-eye"></i> Preview</button>
                    <?php if (session()->get('role') === 'pimpinan'): ?>
                        <button class="btn btn-outline-success btn-sm me-2 btn-edit" data-id="<?= esc($row['id_pemeliharaan1']) ?>"><i class="fas fa-edit"></i> Edit</button>
                    <?php elseif (isset($row['status']) && $row['status'] === 'belum lengkap'): ?>
                        <button class="btn btn-outline-success btn-sm me-2 btn-edit" data-id="<?= esc($row['id_pemeliharaan1']) ?>"><i class="fas fa-redo"></i> Revisi Data</button>
                    <?php endif; ?>
                    <?php if (session()->get('role') === 'pimpinan'): ?>
                        <button class="btn btn-outline-danger btn-sm btn-delete" data-id="<?= esc($row['id_pemeliharaan1']) ?>"><i class="fas fa-trash"></i> Hapus</button>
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
        <div class="modal-dialog modal-lg"> <!-- Changed from modal-xl to modal-lg -->
            <div class="modal-content">
                <form id="formPemeliharaan1" method="post" enctype="multipart/form-data">
                    <div class="modal-header">
                        <h5 class="modal-title" id="formModalLabel">Data Pemeliharaan P1</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-3">
                            <input type="hidden" name="id" id="inputId" />
                            <input type="hidden" name="user_id" id="inputUserId" value="<?= session()->get('id') ?>" />
                            <input type="hidden" name="penanaman_id" id="inputPenanamanId" />


                           <div class="col-12" id="penanamanDropdownContainer">
                                <label for="inputPenanamanIdDropdown" class="form-label">Data Penanaman (ID Rehabilitasi - Nama Pemegang - Status)</label>
                                <select id="inputPenanamanIdDropdown" name="penanaman_id_dropdown" class="form-control" required>
                                    <option value="">Pilih Data Penanaman</option>
                                    <?php foreach ($penanamanApprovedList as $penanaman): ?>
                                        <option value="<?= esc($penanaman['id_penanaman']) ?>" data-id-rehabilitasi="<?= esc($penanaman['id_rehabilitasi']) ?>">
                                            <?= esc($penanaman['id_rehabilitasi']) ?> - <?= esc($penanaman['nama_pemegang']) ?> - (Status Penanaman: <?= esc(ucfirst($penanaman['status'])) ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <small class="form-text text-muted">Pilih data penanaman yang sudah lengkap.</small>
                            </div>

                            <!-- New container for read-only penanaman info -->
                            <div class="col-12" id="penanamanInfoDisplay" style="display: none;">
                                <div class="preview-field" id="displayPenanamanIdField" style="display: none;">
                                    <span class="preview-field-label">ID Penanaman:</span>
                                    <span class="form-control" id="displayPenanamanId"></span> <!-- Changed class to form-control -->
                                </div>
                                <div class="preview-field">
                                    <span class="preview-field-label">ID Rehabilitasi:</span>
                                    <span class="form-control" id="displayIdRehabilitasi"></span> <!-- Changed class to form-control -->
                                </div>
                                <div class="preview-field">
                                    <span class="preview-field-label">Nama Pemegang Lokasi:</span>
                                    <span class="form-control" id="displayNamePemegang"></span> <!-- Changed class to form-control -->
                                </div>
                                <div class="preview-field">
                                    <span class="preview-field-label">Status Penanaman:</span>
                                    <span class="form-control" id="displayStatusPenanaman"></span> <!-- Changed class to form-control -->
                                </div>
                            </div>

                            <hr class="my-4">
                            <h5 class="modal-title preview-section-title">Blok I</h5>
                            <div class="col-12"> <!-- Changed from col-md-6 -->
                                <label for="inputBlok1TahunPelaksanaanP1" class="form-label">Tahun Pelaksanaan P1</label>
                                <input type="number" id="inputBlok1TahunPelaksanaanP1" name="blok1_tahun_pelaksanaan_p1" placeholder="Tahun Pelaksanaan P1" class="form-control" max="<?= date('Y') + 1 ?>"/>
                            </div>
                            <div class="col-12"> <!-- Changed from col-md-6 -->
                                <label for="inputBlok1LuasHa" class="form-label">Luas (Ha)</label>
                                <input type="number" step="0.01" id="inputBlok1LuasHa" name="blok1_luas_ha_p1" placeholder="Luas dalam Hektar" class="form-control" min="0"/>
                            </div>
                            <div class="col-12">
                                <label for="inputBlok1LinkFotoGeotagging" class="form-label">Link foto geotagging tanaman P1 Blok I</label>
                                <input type="url" id="inputBlok1LinkFotoGeotagging" name="blok1_link_foto_geotagging_p1" placeholder="http://example.com/foto_blok1.jpg" class="form-control"/>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Dalam satu tahun berapa kali monitoring P1 yang dilakukan (Blok I)</label>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="blok1_jumlah_monitoring_p1" id="blok1Mon1" value="1">
                                    <label class="form-check-label" for="blok1Mon1">
                                        1
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="blok1_jumlah_monitoring_p1" id="blok1Mon2" value="2">
                                    <label class="form-check-label" for="blok1Mon2">
                                        2
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="blok1_jumlah_monitoring_p1" id="blok1MonOther" value="Yang lain">
                                    <label class="form-check-label" for="blok1MonOther">
                                        Yang lain:
                                    </label>
                                    <input type="text" class="form-control mt-2" id="blok1MonOtherText" name="blok1_jumlah_monitoring_p1_other_text" placeholder="Sebutkan jumlah monitoring"/>
                                </div>
                            </div>
                            <div class="col-12"> <!-- Changed from col-md-6 -->
                                <label for="inputBlok1NoSuratPermohonan" class="form-label">Nomor Surat Permohonan Monitoring</label>
                                <input type="text" id="inputBlok1NoSuratPermohonan" name="blok1_no_surat_permohonan_monitoring" placeholder="Nomor Surat Permohonan" class="form-control"/>
                            </div>
                            <div class="col-12"> <!-- Changed from col-md-6 -->
                                <label for="inputBlok1TglSuratPermohonan" class="form-label">Tanggal Surat Permohonan Monitoring</label>
                                <input type="date" id="inputBlok1TglSuratPermohonan" name="blok1_tgl_surat_permohonan_monitoring" class="form-control"/>
                            </div>
                            <div class="col-12">
                                <label for="fileBlok1SuratPermohonan" class="form-label">Mohon Upload Surat Permohonan Monitoring P1 Anda (PDF)</label>
                                <input type="file" id="fileBlok1SuratPermohonan" name="blok1_file_surat_permohonan_monitoring" accept=".pdf" class="form-control"/>
                                <small id="currentFileBlok1SuratPermohonan" class="form-text text-muted mt-2 d-block"></small>
                            </div>
                            <div class="col-12"> <!-- Changed from col-md-6 -->
                                <label for="inputBlok1NoBaHasilMonitoring" class="form-label">Nomor BA Hasil Monitoring P1</label>
                                <input type="text" id="inputBlok1NoBaHasilMonitoring" name="blok1_no_ba_hasil_monitoring" placeholder="Nomor BA Hasil Monitoring" class="form-control"/>
                            </div>
                            <div class="col-12"> <!-- Changed from col-md-6 -->
                                <label for="inputBlok1TglBaHasilMonitoring" class="form-label">Tanggal BA Hasil Monitoring P1</label>
                                <input type="date" id="inputBlok1TglBaHasilMonitoring" name="blok1_tgl_ba_hasil_monitoring" class="form-control"/>
                            </div>
                            <div class="col-12">
                                <label for="fileBlok1BaHasilMonitoring" class="form-label">Mohon upload file PDF BA Hasil Monitoring P1 Anda</label>
                                <input type="file" id="fileBlok1BaHasilMonitoring" name="blok1_file_ba_hasil_monitoring[]" accept=".pdf" multiple class="form-control"/>
                                <small id="currentFileBlok1BaHasilMonitoring" class="form-text text-muted mt-2 d-block"></small>
                            </div>

                            <hr class="my-4">
                            <h5 class="modal-title preview-section-title">Blok II</h5>
                            <div class="col-12"> <!-- Changed from col-md-6 -->
                                <label for="inputBlok2TahunPelaksanaanP1" class="form-label">Tahun Pelaksanaan P1</label>
                                <input type="number" id="inputBlok2TahunPelaksanaanP1" name="blok2_tahun_pelaksanaan_p1" placeholder="Tahun Pelaksanaan P1" class="form-control" max="<?= date('Y') + 1 ?>"/>
                            </div>
                            <div class="col-12"> <!-- Changed from col-md-6 -->
                                <label for="inputBlok2LuasHa" class="form-label">Luas (Ha)</label>
                                <input type="number" step="0.01" id="inputBlok2LuasHa" name="blok2_luas_ha_p1" placeholder="Luas dalam Hektar" class="form-control" min="0"/>
                            </div>
                            <div class="col-12">
                                <label for="inputBlok2LinkFotoGeotagging" class="form-label">Link foto geotagging tanaman P1 Blok II</label>
                                <input type="url" id="inputBlok2LinkFotoGeotagging" name="blok2_link_foto_geotagging_p1" placeholder="http://example.com/foto_blok2.jpg" class="form-control"/>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Dalam satu tahun berapa kali monitoring P1 yang dilakukan (Blok II)</label>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="blok2_jumlah_monitoring_p1" id="blok2Mon1" value="1">
                                    <label class="form-check-label" for="blok2Mon1">
                                        1
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="blok2_jumlah_monitoring_p1" id="blok2Mon2" value="2">
                                    <label class="form-check-label" for="blok2Mon2">
                                        2
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="blok2_jumlah_monitoring_p1" id="blok2MonOther" value="Yang lain">
                                    <label class="form-check-label" for="blok2MonOther">
                                        Yang lain:
                                    </label>
                                    <input type="text" class="form-control mt-2" id="blok2MonOtherText" name="blok2_jumlah_monitoring_p1_other_text" placeholder="Sebutkan jumlah monitoring"/>
                                </div>
                            </div>
                            <div class="col-12"> <!-- Changed from col-md-6 -->
                                <label for="inputBlok2NoSuratPermohonan" class="form-label">Nomor Surat Permohonan Monitoring</label>
                                <input type="text" id="inputBlok2NoSuratPermohonan" name="blok2_no_surat_permohonan_monitoring" placeholder="Nomor Surat Permohonan" class="form-control"/>
                            </div>
                            <div class="col-12"> <!-- Changed from col-md-6 -->
                                <label for="inputBlok2TglSuratPermohonan" class="form-label">Tanggal Surat Permohonan Monitoring</label>
                                <input type="date" id="inputBlok2TglSuratPermohonan" name="blok2_tgl_surat_permohonan_monitoring" class="form-control"/>
                            </div>
                            <div class="col-12">
                                <label for="fileBlok2SuratPermohonan" class="form-label">Mohon Upload Surat Permohonan Monitoring P1 Anda (PDF)</label>
                                <input type="file" id="fileBlok2SuratPermohonan" name="blok2_file_surat_permohonan_monitoring" accept=".pdf" class="form-control"/>
                                <small id="currentFileBlok2SuratPermohonan" class="form-text text-muted mt-2 d-block"></small>
                            </div>
                            <div class="col-12"> <!-- Changed from col-md-6 -->
                                <label for="inputBlok2NoBaHasilMonitoring" class="form-label">Nomor BA Hasil Monitoring P1</label>
                                <input type="text" id="inputBlok2NoBaHasilMonitoring" name="blok2_no_ba_hasil_monitoring" placeholder="Nomor BA Hasil Monitoring" class="form-control"/>
                            </div>
                            <div class="col-12"> <!-- Changed from col-md-6 -->
                                <label for="inputBlok2TglBaHasilMonitoring" class="form-label">Tanggal BA Hasil Monitoring P1</label>
                                <input type="date" id="inputBlok2TglBaHasilMonitoring" name="blok2_tgl_ba_hasil_monitoring" class="form-control"/>
                            </div>
                            <div class="col-12">
                                <label for="fileBlok2BaHasilMonitoring" class="form-label">Mohon upload file PDF BA Hasil Monitoring P1 Anda</label>
                                <input type="file" id="fileBlok2BaHasilMonitoring" name="blok2_file_ba_hasil_monitoring[]" accept=".pdf" multiple class="form-control"/>
                                <small id="currentFileBlok2BaHasilMonitoring" class="form-text text-muted mt-2 d-block"></small>
                            </div>

                            <hr class="my-4">
                            <h5 class="modal-title preview-section-title">Blok III</h5>
                            <div class="col-12"> <!-- Changed from col-md-6 -->
                                <label for="inputBlok3TahunPelaksanaanP1" class="form-label">Tahun Pelaksanaan P1</label>
                                <input type="number" id="inputBlok3TahunPelaksanaanP1" name="blok3_tahun_pelaksanaan_p1" placeholder="Tahun Pelaksanaan P1" class="form-control" max="<?= date('Y') + 1 ?>"/>
                            </div>
                            <div class="col-12"> <!-- Changed from col-md-6 -->
                                <label for="inputBlok3LuasHa" class="form-label">Luas (Ha)</label>
                                <input type="number" step="0.01" id="inputBlok3LuasHa" name="blok3_luas_ha_p1" placeholder="Luas dalam Hektar" class="form-control" min="0"/>
                            </div>
                            <div class="col-12">
                                <label for="inputBlok3LinkFotoGeotagging" class="form-label">Link foto geotagging tanaman P1 Blok III</label>
                                <input type="url" id="inputBlok3LinkFotoGeotagging" name="blok3_link_foto_geotagging_p1" placeholder="http://example.com/foto_blok3.jpg" class="form-control"/>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Dalam satu tahun berapa kali monitoring P1 yang dilakukan (Blok III)</label>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="blok3_jumlah_monitoring_p1" id="blok3Mon1" value="1">
                                    <label class="form-check-label" for="blok3Mon1">
                                        1
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="blok3_jumlah_monitoring_p1" id="blok3Mon2" value="2">
                                    <label class="form-check-label" for="blok3Mon2">
                                        2
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="blok3_jumlah_monitoring_p1" id="blok3MonOther" value="Yang lain">
                                    <label class="form-check-label" for="blok3MonOther">
                                        Yang lain:
                                    </label>
                                    <input type="text" class="form-control mt-2" id="blok3MonOtherText" name="blok3_jumlah_monitoring_p1_other_text" placeholder="Sebutkan jumlah monitoring"/>
                                </div>
                            </div>
                            <div class="col-12"> <!-- Changed from col-md-6 -->
                                <label for="inputBlok3NoSuratPermohonan" class="form-label">Nomor Surat Permohonan Monitoring</label>
                                <input type="text" id="inputBlok3NoSuratPermohonan" name="blok3_no_surat_permohonan_monitoring" placeholder="Nomor Surat Permohonan" class="form-control"/>
                            </div>
                            <div class="col-12"> <!-- Changed from col-md-6 -->
                                <label for="inputBlok3TglSuratPermohonan" class="form-label">Tanggal Surat Permohonan Monitoring</label>
                                <input type="date" id="inputBlok3TglSuratPermohonan" name="blok3_tgl_surat_permohonan_monitoring" class="form-control"/>
                            </div>
                            <div class="col-12">
                                <label for="fileBlok3SuratPermohonan" class="form-label">Mohon Upload Surat Permohonan Monitoring P1 Anda (PDF)</label>
                                <input type="file" id="fileBlok3SuratPermohonan" name="blok3_file_surat_permohonan_monitoring" accept=".pdf" class="form-control"/>
                                <small id="currentFileBlok3SuratPermohonan" class="form-text text-muted mt-2 d-block"></small>
                            </div>
                            <div class="col-12"> <!-- Changed from col-md-6 -->
                                <label for="inputBlok3NoBaHasilMonitoring" class="form-label">Nomor BA Hasil Monitoring P1</label>
                                <input type="text" id="inputBlok3NoBaHasilMonitoring" name="blok3_no_ba_hasil_monitoring" placeholder="Nomor BA Hasil Monitoring" class="form-control"/>
                            </div>
                            <div class="col-12"> <!-- Changed from col-md-6 -->
                                <label for="inputBlok3TglBaHasilMonitoring" class="form-label">Tanggal BA Hasil Monitoring P1</label>
                                <input type="date" id="inputBlok3TglBaHasilMonitoring" name="blok3_tgl_ba_hasil_monitoring" class="form-control"/>
                            </div>
                            <div class="col-12">
                                <label for="fileBlok3BaHasilMonitoring" class="form-label">Mohon upload file PDF BA Hasil Monitoring P1 Anda</label>
                                <input type="file" id="fileBlok3BaHasilMonitoring" name="blok3_file_ba_hasil_monitoring[]" accept=".pdf" multiple class="form-control"/>
                                <small id="currentFileBlok3BaHasilMonitoring" class="form-text text-muted mt-2 d-block"></small>
                            </div>

                            
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="previewDataModal" tabindex="-1" aria-labelledby="previewDataModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg"> <!-- Changed from modal-xl to modal-lg -->
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="previewDataModalLabel">Detail Data Pemeliharaan P1</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12 mb-3" id="previewIdField">
                            <label for="previewId" class="form-label">ID Pemeliharaan</label>
                            <input type="text" id="previewId" class="form-control" readonly> <!-- Changed class to form-control -->
                        </div>
                        <div class="col-12 mb-3" id="previewPenanamanIdField" style="display: none;">
                            <label for="previewPenanamanId" class="form-label">ID Penanaman</label>
                            <input type="text" id="previewPenanamanId" class="form-control" readonly> <!-- Changed class to form-control -->
                        </div>
                        <div class="col-12 mb-3">
                            <label for="previewIdRehabilitasi" class="form-label">ID Rehabilitasi</label>
                            <input type="text" id="previewIdRehabilitasi" class="form-control" readonly> <!-- Changed class to form-control -->
                        </div>
                        <div class="col-12 mb-3">
                            <label for="previewNamaPemegang" class="form-label">Nama Pemegang Lokasi</label>
                            <input type="text" id="previewNamaPemegang" class="form-control" readonly> <!-- Changed class to form-control -->
                        </div>
                        <div class="col-12 mb-3">
                            <label for="previewStatusPenanaman" class="form-label">Status Penanaman</label>
                            <input type="text" id="previewStatusPenanaman" class="form-control" readonly> <!-- Changed class to form-control -->
                        </div>

                        <div class="col-12 preview-section-title">Blok I</div>
                        <div class="col-12 mb-3">
                            <label for="previewBlok1TahunPelaksanaanP1" class="form-label">Tahun Pelaksanaan P1</label>
                            <input type="text" id="previewBlok1TahunPelaksanaanP1" class="form-control" readonly> <!-- Changed class to form-control -->
                        </div>
                        <div class="col-12 mb-3">
                            <label for="previewBlok1LuasHa" class="form-label">Luas (Ha)</label>
                            <input type="text" id="previewBlok1LuasHa" class="form-control" readonly> <!-- Changed class to form-control -->
                        </div>
                        <div class="col-12 mb-3">
                            <label for="previewBlok1LinkFotoGeotagging" class="form-label">Link foto geotagging tanaman P1 Blok I</label>
                            <div class="form-control" id="previewBlok1LinkFotoGeotagging"></div> <!-- Changed class to form-control -->
                        </div>
                        <div class="col-12 mb-3">
                            <label for="previewBlok1JumlahMonitoringP1" class="form-label">Dalam satu tahun berapa kali monitoring P1 yang dilakukan</label>
                            <input type="text" id="previewBlok1JumlahMonitoringP1" class="form-control" readonly> <!-- Changed class to form-control -->
                        </div>
                        <div class="col-12 mb-3">
                            <label for="previewBlok1NoSuratPermohonan" class="form-label">Nomor Surat Permohonan Monitoring</label>
                            <input type="text" id="previewBlok1NoSuratPermohonan" class="form-control" readonly> <!-- Changed class to form-control -->
                        </div>
                        <div class="col-12 mb-3">
                            <label for="previewBlok1TglSuratPermohonan" class="form-label">Tanggal Surat Permohonan Monitoring</label>
                            <input type="text" id="previewBlok1TglSuratPermohonan" class="form-control" readonly> <!-- Changed class to form-control -->
                        </div>
                        <div class="col-12 mb-3">
                            <label for="previewFileBlok1SuratPermohonan" class="form-label">File Surat Permohonan Monitoring P1</label>
                            <div class="form-control" id="previewFileBlok1SuratPermohonan"></div> <!-- Changed class to form-control -->
                        </div>
                        <div class="col-12 mb-3">
                            <label for="previewBlok1NoBaHasilMonitoring" class="form-label">Nomor BA Hasil Monitoring P1</label>
                            <input type="text" id="previewBlok1NoBaHasilMonitoring" class="form-control" readonly> <!-- Changed class to form-control -->
                        </div>
                        <div class="col-12 mb-3">
                            <label for="previewBlok1TglBaHasilMonitoring" class="form-label">Tanggal BA Hasil Monitoring P1</label>
                            <input type="text" id="previewBlok1TglBaHasilMonitoring" class="form-control" readonly> <!-- Changed class to form-control -->
                        </div>
                        <div class="col-12 mb-3">
                            <label for="previewFileBlok1BaHasilMonitoring" class="form-label">File BA Hasil Monitoring P1</label>
                            <div class="form-control" id="previewFileBlok1BaHasilMonitoring"></div> <!-- Changed class to form-control -->
                        </div>

                        <div class="col-12 preview-section-title">Blok II</div>
                        <div class="col-12 mb-3">
                            <label for="previewBlok2TahunPelaksanaanP1" class="form-label">Tahun Pelaksanaan P1</label>
                            <input type="text" id="previewBlok2TahunPelaksanaanP1" class="form-control" readonly> <!-- Changed class to form-control -->
                        </div>
                        <div class="col-12 mb-3">
                            <label for="previewBlok2LuasHa" class="form-label">Luas (Ha)</label>
                            <input type="text" id="previewBlok2LuasHa" class="form-control" readonly> <!-- Changed class to form-control -->
                        </div>
                        <div class="col-12 mb-3">
                            <label for="previewBlok2LinkFotoGeotagging" class="form-label">Link foto geotagging tanaman P1 Blok II</label>
                            <div class="form-control" id="previewBlok2LinkFotoGeotagging"></div> <!-- Changed class to form-control -->
                        </div>
                        <div class="col-12 mb-3">
                            <label for="previewBlok2JumlahMonitoringP1" class="form-label">Dalam satu tahun berapa kali monitoring P1 yang dilakukan</label>
                            <input type="text" id="previewBlok2JumlahMonitoringP1" class="form-control" readonly> <!-- Changed class to form-control -->
                        </div>
                        <div class="col-12 mb-3">
                            <label for="previewBlok2NoSuratPermohonan" class="form-label">Nomor Surat Permohonan Monitoring</label>
                            <input type="text" id="previewBlok2NoSuratPermohonan" class="form-control" readonly> <!-- Changed class to form-control -->
                        </div>
                        <div class="col-12 mb-3">
                            <label for="previewBlok2TglSuratPermohonan" class="form-label">Tanggal Surat Permohonan Monitoring</label>
                            <input type="text" id="previewBlok2TglSuratPermohonan" class="form-control" readonly> <!-- Changed class to form-control -->
                        </div>
                        <div class="col-12 mb-3">
                            <label for="previewFileBlok2SuratPermohonan" class="form-label">File Surat Permohonan Monitoring P1</label>
                            <div class="form-control" id="previewFileBlok2SuratPermohonan"></div> <!-- Changed class to form-control -->
                        </div>
                        <div class="col-12 mb-3">
                            <label for="previewBlok2NoBaHasilMonitoring" class="form-label">Nomor BA Hasil Monitoring P1</label>
                            <input type="text" id="previewBlok2NoBaHasilMonitoring" class="form-control" readonly> <!-- Changed class to form-control -->
                        </div>
                        <div class="col-12 mb-3">
                            <label for="previewBlok2TglBaHasilMonitoring" class="form-label">Tanggal BA Hasil Monitoring P1</label>
                            <input type="text" id="previewBlok2TglBaHasilMonitoring" class="form-control" readonly> <!-- Changed class to form-control -->
                        </div>
                        <div class="col-12 mb-3">
                            <label for="previewFileBlok2BaHasilMonitoring" class="form-label">File BA Hasil Monitoring P1</label>
                            <div class="form-control" id="previewFileBlok2BaHasilMonitoring"></div> <!-- Changed class to form-control -->
                        </div>

                        <div class="col-12 preview-section-title">Blok III</div>
                        <div class="col-12 mb-3">
                            <label for="previewBlok3TahunPelaksanaanP1" class="form-label">Tahun Pelaksanaan P1</label>
                            <input type="text" id="previewBlok3TahunPelaksanaanP1" class="form-control" readonly> <!-- Changed class to form-control -->
                        </div>
                        <div class="col-12 mb-3">
                            <label for="previewBlok3LuasHa" class="form-label">Luas (Ha)</label>
                            <input type="text" id="previewBlok3LuasHa" class="form-control" readonly> <!-- Changed class to form-control -->
                        </div>
                        <div class="col-12 mb-3">
                            <label for="previewBlok3LinkFotoGeotagging" class="form-label">Link foto geotagging tanaman P1 Blok III</label>
                            <div class="form-control" id="previewBlok3LinkFotoGeotagging"></div> <!-- Changed class to form-control -->
                        </div>
                        <div class="col-12 mb-3">
                            <label for="previewBlok3JumlahMonitoringP1" class="form-label">Dalam satu tahun berapa kali monitoring P1 yang dilakukan</label>
                            <input type="text" id="previewBlok3JumlahMonitoringP1" class="form-control" readonly> <!-- Changed class to form-control -->
                        </div>
                        <div class="col-12 mb-3">
                            <label for="previewBlok3NoSuratPermohonan" class="form-label">Nomor Surat Permohonan Monitoring</label>
                            <input type="text" id="previewBlok3NoSuratPermohonan" class="form-control" readonly> <!-- Changed class to form-control -->
                        </div>
                        <div class="col-12 mb-3">
                            <label for="previewBlok3TglSuratPermohonan" class="form-label">Tanggal Surat Permohonan Monitoring</label>
                            <input type="text" id="previewBlok3TglSuratPermohonan" class="form-control" readonly> <!-- Changed class to form-control -->
                        </div>
                        <div class="col-12 mb-3">
                            <label for="previewFileBlok3SuratPermohonan" class="form-label">File Surat Permohonan Monitoring P1</label>
                            <div class="form-control" id="previewFileBlok3SuratPermohonan"></div> <!-- Changed class to form-control -->
                        </div>
                        <div class="col-12 mb-3">
                            <label for="previewBlok3NoBaHasilMonitoring" class="form-label">Nomor BA Hasil Monitoring P1</label>
                            <input type="text" id="previewBlok3NoBaHasilMonitoring" class="form-control" readonly> <!-- Changed class to form-control -->
                        </div>
                        <div class="col-12 mb-3">
                            <label for="previewBlok3TglBaHasilMonitoring" class="form-label">Tanggal BA Hasil Monitoring P1</label>
                            <input type="text" id="previewBlok3TglBaHasilMonitoring" class="form-control" readonly> <!-- Changed class to form-control -->
                        </div>
                        <div class="col-12 mb-3">
                            <label for="previewFileBlok3BaHasilMonitoring" class="form-label">File BA Hasil Monitoring P1</label>
                            <div class="form-control" id="previewFileBlok3BaHasilMonitoring"></div> <!-- Changed class to form-control -->
                        </div>

                        <div class="col-12 mb-3">
                            <label for="previewStatus" class="form-label">Status Pemeliharaan</label>
                            <input type="text" id="previewStatus" class="form-control" readonly> <!-- Changed class to form-control -->
                        </div>
                         <div class="col-12 mb-3">
                            <label for="previewCatatan" class="form-label">Catatan</label>
                            <textarea id="previewCatatan" class="form-control" name="catatan" rows="3" readonly></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

   

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            let pemeliharaanIdToDelete = null; // Changed to pemeliharaanIdToDelete
            const userRole = "<?= session()->get('role') ?>"; // Get user role from session

            // Function to handle radio button and "Yang lain" text input visibility
            function handleMonFreqOther(blockNum) {
                const otherRadio = $(`input[name="blok${blockNum}_jumlah_monitoring_p1"][value="Yang lain"]`);
                const otherTextInput = $(`#blok${blockNum}MonOtherText`);

                // Set initial state
                if (otherRadio.is(':checked')) {
                    otherTextInput.show();
                } else {
                    otherTextInput.hide();
                    otherTextInput.val(''); // Clear text when unchecked
                }

                // Add change listener
                $(`input[name="blok${blockNum}_jumlah_monitoring_p1"]`).on('change', function() {
                    if ($(this).val() === 'Yang lain') {
                        otherTextInput.show();
                    } else {
                        otherTextInput.hide();
                        otherTextInput.val(''); // Clear text when unchecked
                    }
                });
            }

            // Initialize for all blocks
            handleMonFreqOther(1);
            handleMonFreqOther(2);
            handleMonFreqOther(3);


            // Function to control visibility of catatan field in form
            function toggleCatatanField() {
                const status = $('#inputStatus').val();
                const catatanField = $('#catatanField');
                if (userRole === 'pimpinan' && status === 'belum lengkap') {
                    catatanField.show();
                } else {
                    catatanField.hide();
                    $('#inputCatatan').val(''); // Clear text when hidden
                }
            }

            // Initial call to set visibility on page load
            toggleCatatanField();

            // Handle change event for status dropdown
            $('#inputStatus').on('change', function() {
                toggleCatatanField();
            });

            // Handle change event for penanaman dropdown
            $('#inputPenanamanIdDropdown').on('change', function() {
                const selectedOption = $(this).find('option:selected');
                const penanamanId = selectedOption.val();
                const idRehabilitasi = selectedOption.data('id-rehabilitasi'); // Get id_rehabilitasi from data attribute

                $('#inputPenanamanId').val(penanamanId); // Set hidden penanaman_id
                // Optionally, if you need to set id_rehabilitasi in a hidden field for direct use
                // $('#inputIdRehabilitasi').val(idRehabilitasi);
            });

            // Handle Tambah Data button click
            $('#btnTambahData').on('click', function() {
                $('#formPemeliharaan1')[0].reset(); // Reset form fields
                $('#inputId').val(''); // Clear hidden ID
                $('#inputPenanamanId').val(''); // Clear hidden penanaman_id
                $('#formModalLabel').text('Tambah Data Pemeliharaan P1'); // Set modal title

                // Reset file inputs and current file displays
                for (let i = 1; i <= 3; i++) {
                    $(`#fileBlok${i}SuratPermohonan`).val('');
                    $(`#currentFileBlok${i}SuratPermohonan`).text('');
                    $(`#fileBlok${i}BaHasilMonitoring`).val('');
                    $(`#currentFileBlok${i}BaHasilMonitoring`).text('');
                }

                // Reset radio buttons and hide "Yang lain" text inputs
                $('input[name^="blok"][name$="_jumlah_monitoring_p1"]').prop('checked', false);
                $('[id$="MonOtherText"]').hide().val('');

                // Show dropdown and hide display for new data entry
                $('#penanamanDropdownContainer').show();
                $('#penanamanInfoDisplay').hide();
                $('#inputPenanamanIdDropdown').prop('disabled', false); // Ensure dropdown is enabled for new entry

                // Set default status for new entry
                $('#inputStatus').val('diproses');
                // Always show status field for new data
                $('#statusFieldContainer').show();
                // Disable status field for non-admin users
                if (userRole !== 'pimpinan') {
                    $('#inputStatus').prop('disabled', true);
                } else {
                    $('#inputStatus').prop('disabled', false);
                }
                toggleCatatanField(); // Hide catatan field for new data
            });

            // Handle Edit button click
            $('#dataTabel').on('click', '.btn-edit', function() {
                const id = $(this).data('id');
                // Fetch data from server using AJAX
                $.ajax({
                    url: `<?= site_url('api/pemeliharaan1/') ?>${id}`, // Use API route to get data by ID
                    method: 'GET',
                    success: function(response) {
                        if (response.status === 'success') {
                            const data = response.data;
                            $('#formModalLabel').text('Edit Data Pemeliharaan P1');
                            $('#inputId').val(data.id_pemeliharaan1);
                            $('#inputUserId').val(data.user_id);
                            $('#inputPenanamanId').val(data.penanaman_id); // Set hidden penanaman_id

                            // Handle Penanaman ID and Nama Pemegang display based on role and status
                            if (userRole !== 'pimpinan' && data.status === 'belum lengkap') {
                                $('#penanamanDropdownContainer').hide(); // Hide the dropdown
                                $('#penanamanInfoDisplay').show(); // Show the read-only display
                                $('#displayPenanamanIdField').hide(); // Hide ID Penanaman field in form revision
                                $('#displayPenanamanId').text(data.penanaman_id || '-'); // Still set value even if hidden
                                $('#displayIdRehabilitasi').text(data.id_rehabilitasi || '-'); // Display id_rehabilitasi from fetched data
                                $('#displayNamePemegang').text(data.nama_pemegang || '-'); // Display nama_pemegang from fetched data
                                $('#displayStatusPenanaman').text(ucfirst(data.status_penanaman || '-')); // Display status_penanaman from fetched data
                            } else {
                                $('#penanamanDropdownContainer').show(); // Show the dropdown
                                $('#penanamanInfoDisplay').hide(); // Hide the read-only display
                                $('#inputPenanamanIdDropdown').val(data.penanaman_id); // Set value for dropdown
                                $('#inputPenanamanIdDropdown').prop('disabled', false); // Enable dropdown
                            }

                            // Remove 'required' attributes for revision mode
                            $('#formPemeliharaan1').find('input, select, textarea').each(function() {
                                $(this).removeAttr('required');
                            });

                            // Populate Blok 1 fields
                            $('#inputBlok1TahunPelaksanaanP1').val(data.blok1_tahun_pelaksanaan_p1);
                            $('#inputBlok1LuasHa').val(data.blok1_luas_ha_p1);
                            $('#inputBlok1LinkFotoGeotagging').val(data.blok1_link_foto_geotagging_p1);
                            // Populate radio buttons for monitoring frequency
                            $(`input[name="blok1_jumlah_monitoring_p1"][value="${data.blok1_jumlah_monitoring_p1}"]`).prop('checked', true);
                            if (data.blok1_jumlah_monitoring_p1 !== '1' && data.blok1_jumlah_monitoring_p1 !== '2') {
                                $(`input[name="blok1_jumlah_monitoring_p1"][value="Yang lain"]`).prop('checked', true);
                                $('#blok1MonOtherText').val(data.blok1_jumlah_monitoring_p1).show();
                            } else {
                                $('#blok1MonOtherText').hide().val('');
                            }
                            $('#inputBlok1NoSuratPermohonan').val(data.blok1_no_surat_permohonan_monitoring);
                            $('#inputBlok1TglSuratPermohonan').val(data.blok1_tgl_surat_permohonan_monitoring);
                            if (data.blok1_file_surat_permohonan_monitoring) {
                                $('#currentFileBlok1SuratPermohonan').html(`<a href="<?= base_url('uploads/') ?>${data.blok1_file_surat_permohonan_monitoring}" target="_blank">Lihat File Saat Ini</a>`);
                            } else {
                                $('#currentFileBlok1SuratPermohonan').text('');
                            }
                            $('#inputBlok1NoBaHasilMonitoring').val(data.blok1_no_ba_hasil_monitoring);
                            $('#inputBlok1TglBaHasilMonitoring').val(data.blok1_tgl_ba_hasil_monitoring);
                            if (data.blok1_file_ba_hasil_monitoring) {
                                const files = JSON.parse(data.blok1_file_ba_hasil_monitoring);
                                let fileLinks = '';
                                files.forEach(file => {
                                    fileLinks += `<a href="<?= base_url('uploads/') ?>${file}" target="_blank">${file.split('/').pop()}</a><br>`;
                                });
                                $('#currentFileBlok1BaHasilMonitoring').html(fileLinks);
                            } else {
                                $('#currentFileBlok1BaHasilMonitoring').text('');
                            }

                            // Populate Blok 2 fields (similar logic)
                            $('#inputBlok2TahunPelaksanaanP1').val(data.blok2_tahun_pelaksanaan_p1);
                            $('#inputBlok2LuasHa').val(data.blok2_luas_ha_p1);
                            $('#inputBlok2LinkFotoGeotagging').val(data.blok2_link_foto_geotagging_p1);
                            $(`input[name="blok2_jumlah_monitoring_p1"][value="${data.blok2_jumlah_monitoring_p1}"]`).prop('checked', true);
                            if (data.blok2_jumlah_monitoring_p1 !== '1' && data.blok2_jumlah_monitoring_p1 !== '2') {
                                $(`input[name="blok2_jumlah_monitoring_p1"][value="Yang lain"]`).prop('checked', true);
                                $('#blok2MonOtherText').val(data.blok2_jumlah_monitoring_p1).show();
                            } else {
                                $('#blok2MonOtherText').hide().val('');
                            }
                            $('#inputBlok2NoSuratPermohonan').val(data.blok2_no_surat_permohonan_monitoring);
                            $('#inputBlok2TglSuratPermohonan').val(data.blok2_tgl_surat_permohonan_monitoring);
                            if (data.blok2_file_surat_permohonan_monitoring) {
                                $('#currentFileBlok2SuratPermohonan').html(`<a href="<?= base_url('uploads/') ?>${data.blok2_file_surat_permohonan_monitoring}" target="_blank">Lihat File Saat Ini</a>`);
                            } else {
                                $('#currentFileBlok2SuratPermohonan').text('');
                            }
                            $('#inputBlok2NoBaHasilMonitoring').val(data.blok2_no_ba_hasil_monitoring);
                            $('#inputBlok2TglBaHasilMonitoring').val(data.blok2_tgl_ba_hasil_monitoring);
                            if (data.blok2_file_ba_hasil_monitoring) {
                                const files = JSON.parse(data.blok2_file_ba_hasil_monitoring);
                                let fileLinks = '';
                                files.forEach(file => {
                                    fileLinks += `<a href="<?= base_url('uploads/') ?>${file}" target="_blank">${file.split('/').pop()}</a><br>`;
                                });
                                $('#currentFileBlok2BaHasilMonitoring').html(fileLinks);
                            } else {
                                $('#currentFileBlok2BaHasilMonitoring').text('');
                            }

                            // Populate Blok 3 fields (similar logic)
                            $('#inputBlok3TahunPelaksanaanP1').val(data.blok3_tahun_pelaksanaan_p1);
                            $('#inputBlok3LuasHa').val(data.blok3_luas_ha_p1);
                            $('#inputBlok3LinkFotoGeotagging').val(data.blok3_link_foto_geotagging_p1);
                            $(`input[name="blok3_jumlah_monitoring_p1"][value="${data.blok3_jumlah_monitoring_p1}"]`).prop('checked', true);
                            if (data.blok3_jumlah_monitoring_p1 !== '1' && data.blok3_jumlah_monitoring_p1 !== '2') {
                                $(`input[name="blok3_jumlah_monitoring_p1"][value="Yang lain"]`).prop('checked', true);
                                $('#blok3MonOtherText').val(data.blok3_jumlah_monitoring_p1).show();
                            } else {
                                $('#blok3MonOtherText').hide().val('');
                            }
                            $('#inputBlok3NoSuratPermohonan').val(data.blok3_no_surat_permohonan_monitoring);
                            $('#inputBlok3TglSuratPermohonan').val(data.blok3_tgl_surat_permohonan_monitoring);
                            if (data.blok3_file_surat_permohonan_monitoring) {
                                $('#currentFileBlok3SuratPermohonan').html(`<a href="<?= base_url('uploads/') ?>${data.blok3_file_surat_permohonan_monitoring}" target="_blank">Lihat File Saat Ini</a>`);
                            } else {
                                $('#currentFileBlok3SuratPermohonan').text('');
                            }
                            $('#inputBlok3NoBaHasilMonitoring').val(data.blok3_no_ba_hasil_monitoring);
                            $('#inputBlok3TglBaHasilMonitoring').val(data.blok3_tgl_ba_hasil_monitoring);
                            if (data.blok3_file_ba_hasil_monitoring) {
                                const files = JSON.parse(data.blok3_file_ba_hasil_monitoring);
                                let fileLinks = '';
                                files.forEach(file => {
                                    fileLinks += `<a href="<?= base_url('uploads/') ?>${file}" target="_blank">${file.split('/').pop()}</a><br>`;
                                });
                                $('#currentFileBlok3BaHasilMonitoring').html(fileLinks);
                            } else {
                                $('#currentFileBlok3BaHasilMonitoring').text('');
                            }

                            // Status field handling
                            $('#inputStatus').val(data.status);
                            if (userRole !== 'pimpinan' && data.status === 'belum lengkap') {
                                $('#statusFieldContainer').show(); // Ensure it's shown for revision
                                $('#inputStatus').prop('disabled', false); // Enable for user to change to 'diproses'
                            } else if (userRole !== 'pimpinan' && data.status !== 'belum lengkap') {
                                $('#statusFieldContainer').hide(); // Hide if not admin and not 'belum lengkap'
                                $('#inputStatus').prop('disabled', true); // Disable for non-admin
                            } else { // Admin
                                $('#statusFieldContainer').show();
                                $('#inputStatus').prop('disabled', false);
                            }

                            // Catatan field handling
                            $('#inputCatatan').val(data.catatan);
                            toggleCatatanField(); // Set visibility based on fetched status and role

                            $('#formModal').modal('show');
                        } else {
                            showAlert('error', 'Data gagal dimuat: ' + response.message);
                        }
                    },
                    error: function(xhr, status, error) {
                        showAlert('error', 'Terjadi kesalahan saat memuat data: ' + error);
                    }
                });
            });

            // Handle Preview button click
            $('#dataTabel').on('click', '.btn-preview', function() {
                const id = $(this).data('id');
                $.ajax({
                    url: `<?= site_url('api/pemeliharaan1/') ?>${id}`, // Fetch data including joined fields
                    method: 'GET',
                    success: function(response) {
                        if (response.status === 'success' && response.data) {
                            const data = response.data;

                            $('#previewId').val(data.id_pemeliharaan1 || '-'); // Set value for input
                            $('#previewPenanamanIdField').hide(); // Hide ID Penanaman field in preview
                            $('#previewPenanamanId').val(data.penanaman_id || '-'); // Still set value even if hidden
                            $('#previewIdRehabilitasi').val(data.id_rehabilitasi || '-');
                            $('#previewNamaPemegang').val(data.nama_pemegang || '-'); // From lokasi table
                            $('#previewStatusPenanaman').val(ucfirst(data.status_penanaman || '-')); // From penanaman table

                            // Catatan preview
                            if (data.status === 'belum lengkap' && data.catatan) {
                                $('#previewCatatanField').show();
                                $('#previewCatatan').val(data.catatan); // Set value for textarea
                            } else {
                                $('#previewCatatanField').hide();
                                $('#previewCatatan').val('');
                            }

                            // Blok I
                            $('#previewBlok1TahunPelaksanaanP1').val(data.blok1_tahun_pelaksanaan_p1 || '-');
                            $('#previewBlok1LuasHa').val(data.blok1_luas_ha_p1 || '-');
                            $('#previewBlok1LinkFotoGeotagging').html(data.blok1_link_foto_geotagging_p1 ? `<a href="${data.blok1_link_foto_geotagging_p1}" target="_blank">${data.blok1_link_foto_geotagging_p1}</a>` : '-');
                            $('#previewBlok1JumlahMonitoringP1').val(data.blok1_jumlah_monitoring_p1 || '-');
                            $('#previewBlok1NoSuratPermohonan').val(data.blok1_no_surat_permohonan_monitoring || '-');
                            $('#previewBlok1TglSuratPermohonan').val(data.blok1_tgl_surat_permohonan_monitoring || '-');
                            $('#previewFileBlok1SuratPermohonan').html(data.blok1_file_surat_permohonan_monitoring ? `<a href="<?= base_url('uploads/') ?>${data.blok1_file_surat_permohonan_monitoring}" target="_blank">${data.blok1_file_surat_permohonan_monitoring.split('/').pop()}</a>` : '-');
                            $('#previewBlok1NoBaHasilMonitoring').val(data.blok1_no_ba_hasil_monitoring || '-');
                            $('#previewBlok1TglBaHasilMonitoring').val(data.blok1_tgl_ba_hasil_monitoring || '-');
                            if (data.blok1_file_ba_hasil_monitoring) {
                                const files = JSON.parse(data.blok1_file_ba_hasil_monitoring);
                                let fileLinks = '';
                                files.forEach(file => {
                                    fileLinks += `<a href="<?= base_url('uploads/') ?>${file}" target="_blank">${file.split('/').pop()}</a><br>`;
                                });
                                $('#previewFileBlok1BaHasilMonitoring').html(fileLinks);
                            } else {
                                $('#previewFileBlok1BaHasilMonitoring').html('-');
                            }

                            // Blok II
                            $('#previewBlok2TahunPelaksanaanP1').val(data.blok2_tahun_pelaksanaan_p1 || '-');
                            $('#previewBlok2LuasHa').val(data.blok2_luas_ha_p1 || '-');
                            $('#previewBlok2LinkFotoGeotagging').html(data.blok2_link_foto_geotagging_p1 ? `<a href="${data.blok2_link_foto_geotagging_p1}" target="_blank">${data.blok2_link_foto_geotagging_p1}</a>` : '-');
                            $('#previewBlok2JumlahMonitoringP1').val(data.blok2_jumlah_monitoring_p1 || '-');
                            $('#previewBlok2NoSuratPermohonan').val(data.blok2_no_surat_permohonan_monitoring || '-');
                            $('#previewBlok2TglSuratPermohonan').val(data.blok2_tgl_surat_permohonan_monitoring || '-');
                            $('#previewFileBlok2SuratPermohonan').html(data.blok2_file_surat_permohonan_monitoring ? `<a href="<?= base_url('uploads/') ?>${data.blok2_file_surat_permohonan_monitoring}" target="_blank">${data.blok2_file_surat_permohonan_monitoring.split('/').pop()}</a>` : '-');
                            $('#previewBlok2NoBaHasilMonitoring').val(data.blok2_no_ba_hasil_monitoring || '-');
                            $('#previewBlok2TglBaHasilMonitoring').val(data.blok2_tgl_ba_hasil_monitoring || '-');
                            if (data.blok2_file_ba_hasil_monitoring) {
                                const files = JSON.parse(data.blok2_file_ba_hasil_monitoring);
                                let fileLinks = '';
                                files.forEach(file => {
                                    fileLinks += `<a href="<?= base_url('uploads/') ?>${file}" target="_blank">${file.split('/').pop()}</a><br>`;
                                });
                                $('#previewFileBlok2BaHasilMonitoring').html(fileLinks);
                            } else {
                                $('#previewFileBlok2BaHasilMonitoring').html('-');
                            }

                            // Blok III
                            $('#previewBlok3TahunPelaksanaanP1').val(data.blok3_tahun_pelaksanaan_p1 || '-');
                            $('#previewBlok3LuasHa').val(data.blok3_luas_ha_p1 || '-');
                            $('#previewBlok3LinkFotoGeotagging').html(data.blok3_link_foto_geotagging_p1 ? `<a href="${data.blok3_link_foto_geotagging_p1}" target="_blank">${data.blok3_link_foto_geotagging_p1}</a>` : '-');
                            $('#previewBlok3JumlahMonitoringP1').val(data.blok3_jumlah_monitoring_p1 || '-');
                            $('#previewBlok3NoSuratPermohonan').val(data.blok3_no_surat_permohonan_monitoring || '-');
                            $('#previewBlok3TglSuratPermohonan').val(data.blok3_tgl_surat_permohonan_monitoring || '-');
                            $('#previewFileBlok3SuratPermohonan').html(data.blok3_file_surat_permohonan_monitoring ? `<a href="<?= base_url('uploads/') ?>${data.blok3_file_surat_permohonan_monitoring}" target="_blank">${data.blok3_file_surat_permohonan_monitoring.split('/').pop()}</a>` : '-');
                            $('#previewBlok3NoBaHasilMonitoring').val(data.blok3_no_ba_hasil_monitoring || '-');
                            $('#previewBlok3TglBaHasilMonitoring').val(data.blok3_tgl_ba_hasil_monitoring || '-');
                            if (data.blok3_file_ba_hasil_monitoring) {
                                const files = JSON.parse(data.blok3_file_ba_hasil_monitoring);
                                let fileLinks = '';
                                files.forEach(file => {
                                    fileLinks += `<a href="<?= base_url('uploads/') ?>${file}" target="_blank">${file.split('/').pop()}</a><br>`;
                                });
                                $('#previewFileBlok3BaHasilMonitoring').html(fileLinks);
                            } else {
                                $('#previewFileBlok3BaHasilMonitoring').html('-');
                            }

                            // Status pemeliharaan
                            $('#previewStatus').val(ucfirst(data.status) || '-')
                             $('#previewCatatan').val(ucfirst(data.catatan) || '-');

                            $('#previewDataModal').modal('show');
                        } else {
                            showAlert('error', response.message || 'Gagal mengambil data untuk preview.');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error fetching data for preview:', error);
                        showAlert('error', 'Terjadi kesalahan saat mengambil data.');
                    }
                });
            });

            // Handle form submission for Add/Edit
            $('#formPemeliharaan1').on('submit', function(e) {
                e.preventDefault();
                const formData = new FormData(this);
                const id = $('#inputId').val();
                const url = id ? `<?= site_url('pemeliharaan1/update/') ?>${id}` : `<?= site_url('pemeliharaan1/simpan') ?>`;
                const method = 'POST'; // CodeIgniter 4 uses POST for updates if _method is set

                // Append _method for PUT/PATCH simulation if it's an update
                if (id) {
                    formData.append('_method', 'PUT');
                }

                // Handle 'Yang lain' text for monitoring frequency
                for (let i = 1; i <= 3; i++) {
                    const selectedMonFreq = $(`input[name="blok${i}_jumlah_monitoring_p1"]:checked`).val();
                    if (selectedMonFreq === 'Yang lain') {
                        const otherText = $(`#blok${i}MonOtherText`).val();
                        if (otherText) {
                            formData.set(`blok${i}_jumlah_monitoring_p1`, otherText); // Overwrite with custom text
                        } else {
                            formData.set(`blok${i}_jumlah_monitoring_p1`, ''); // Set empty if "Yang lain" is checked but text is empty
                        }
                    }
                }

                // Handle multiple file uploads for BA Hasil Monitoring
                // Remove existing single file entries if multiple are uploaded
                for (let i = 1; i <= 3; i++) {
                    const baFilesInput = $(`#fileBlok${i}BaHasilMonitoring`)[0];
                    if (baFilesInput.files.length > 0) {
                        // Clear any single file entry that might exist from previous states if this is an update
                        formData.delete(`blok${i}_file_ba_hasil_monitoring`);
                        // Append each selected file individually
                        for (let j = 0; j < baFilesInput.files.length; j++) {
                            formData.append(`blok${i}_file_ba_hasil_monitoring[]`, baFilesInput.files[j]);
                        }
                    } else if ($(`#currentFileBlok${i}BaHasilMonitoring`).text() === '') {
                        // If no new files and no current files, ensure the field is explicitly null
                        formData.append(`blok${i}_file_ba_hasil_monitoring`, '[]'); // Store as empty JSON array
                    }
                }


                // Re-enable status field before submission if it was disabled for non-admin
                if ($('#inputStatus').prop('disabled')) {
                    $('#inputStatus').prop('disabled', false);
                }
                // If penanaman dropdown was hidden/disabled, re-enable it for submission
                if ($('#penanamanInfoDisplay').is(':visible')) {
                    // If display-only was visible, it means the dropdown was hidden.
                    // We need to ensure penanaman_id is sent. It's already set in #inputPenanamanId hidden field.
                    // No direct action needed on the dropdown itself.
                }


                $.ajax({
                    url: url,
                    method: method,
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        $('#formModal').modal('hide');
                        if (response.status === 'success') {
                            showAlert('success', response.message);
                            location.reload(); // Reload to update table with new data
                        } else {
                            // Handle validation errors from the backend
                            if (response.errors) {
                                let errorMessage = '<ul>';
                                for (const [key, value] of Object.entries(response.errors)) {
                                    errorMessage += `<li>${ucfirst(key.replace(/_/g, ' '))}: ${value}</li>`;
                                }
                                errorMessage += '</ul>';
                                showAlert('danger', errorMessage);
                            } else {
                                showAlert('danger', response.message || 'Terjadi kesalahan.');
                            }
                        }
                    },
                    error: function(xhr, status, error) {
                        $('#formModal').modal('hide');
                        let errorMessage = 'Terjadi kesalahan: ' + error;
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        } else if (xhr.responseJSON && xhr.responseJSON.errors) {
                             let errorList = '';
                             for (const [key, value] of Object.entries(xhr.responseJSON.errors)) {
                                 errorList += `<li>${ucfirst(key.replace(/_/g, ' '))}: ${value}</li>`;
                             }
                             errorMessage = `Validasi Gagal:<br><ul>${errorList}</ul>`;
                        }
                        showAlert('danger', errorMessage);
                    },
                    complete: function() {
                        // Re-disable status field after submission if it was originally disabled for non-admin
                        if (userRole !== 'admin' && $('#inputStatus').val() === 'belum lengkap') {
                            $('#inputStatus').prop('disabled', true);
                        }
                        // Re-hide penanaman display and show dropdown if it was originally for new data or admin edit
                        if (userRole !== 'admin' && $('#inputId').val() && $('#statusFieldContainer').css('display') === 'none') {
                            // This means it was a revision, keep display-only
                            $('#penanamanDropdownContainer').hide();
                            $('#penanamanInfoDisplay').show();
                        } else {
                            // This means it was a new entry or admin edit, show dropdown
                            $('#penanamanDropdownContainer').show();
                            $('#penanamanInfoDisplay').hide();
                        }
                    }
                });
            });

           
            // Function to show alerts
            function showAlert(type, message) {
                const alertContainer = $('.alert-container');
                const alertHtml = `
                    <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                        ${message}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                `;
                alertContainer.append(alertHtml);

                // Auto-hide alert after 5 seconds
                setTimeout(() => {
                    const alertElement = alertContainer.children().last();
                    if (alertElement) {
                        const bsAlert = new bootstrap.Alert(alertElement[0]);
                        bsAlert.close();
                    }
                }, 5000);
            }

           // Sidebar highlight logic
            const sidebarLinks = document.querySelectorAll('.sidebar li a');
            const currentPath = window.location.pathname;

            sidebarLinks.forEach(link => {
                const href = link.getAttribute('href');

                if (href) {
                    try {
                        const absoluteHrefUrl = new URL(href, window.location.origin);

                        if (currentPath === absoluteHrefUrl.pathname) {
                            link.closest('li').classList.add('active');
                        }
                    } catch (e) {
                        console.error('Error saat mem-parsing URL sidebar:', href, e);
                    }
                }
            });
        });

        function ucfirst(str) {
            if (!str) return '';
            return str.charAt(0).toUpperCase() + str.slice(1);
        }
    </script>
</body>
</html>
