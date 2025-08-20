<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Penilaian</title>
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
                    <th>Status </th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody id="dataTabel">
                <?php if (!empty($penilaianList)): ?>
                    <?php foreach ($penilaianList as $row): ?>
                        <tr data-id="<?= esc($row['id_penilaian']) ?>" data-row='<?= esc(json_encode($row), 'attr') ?>'>
                            <td><?= esc($row['id_rehabilitasi'] ?? '') ?></td>
                            <td><?= esc($row['nama_pemegang'] ?? '-') ?></td>
                            <td><?= esc(ucfirst($row['status'] ?? '-')) ?></td>
                            <td>
                                <button class="btn btn-outline-success btn-sm me-2 btn-preview" data-id="<?= esc($row['id_penilaian']) ?>"><i class="fas fa-eye"></i> Preview</button>
                                <?php if (session()->get('role') === 'pimpinan'): ?>
                                    <button class="btn btn-outline-success btn-sm me-2 btn-edit" data-id="<?= esc($row['id_penilaian']) ?>"><i class="fas fa-edit"></i> Edit</button>
                                <?php elseif (isset($row['status']) && $row['status'] === 'penanaman gagal'): ?>
                                    <button class="btn btn-outline-success btn-sm me-2 btn-edit" data-id="<?= esc($row['id_penilaian']) ?>"><i class="fas fa-redo"></i> Revisi Data</button>
                                <?php endif; ?>
                                <?php if (session()->get('role') === 'pimpinan'): ?>
                                    <button class="btn btn-outline-danger btn-sm btn-delete" data-id="<?= esc($row['id_penilaian']) ?>"><i class="fas fa-trash"></i> Hapus</button>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr id="noDataRow">
                        <td colspan="5" class="text-center py-4">Belum ada data. Silakan tambahkan data baru.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="modal fade" id="formModal" tabindex="-1" aria-labelledby="formModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form id="formPenilaian" method="post" enctype="multipart/form-data">
                    <div class="modal-header">
                        <h5 class="modal-title" id="formModalLabel">Data Penilaian</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-3">
                            <input type="hidden" name="id" id="inputId" />
                            <input type="hidden" name="user_id" id="inputUserId" value="<?= session()->get('id') ?>" />
                            <div class="col-12" id="rehabilitasiDropdownContainer">
                                 <label for="id_rehabilitasi" class="form-label">Nama Pemegang</label>
                            <select class="form-select" id="id_rehabilitasi" name="id_rehabilitasi" required>
                                <option value="">Pilih Data Rehabilitasi</option>
                                    <?php foreach ($rehabilitasiApprovedList as $rehabilitasi): ?>
                                        <option value="<?= esc($rehabilitasi['id_rehabilitasi']) ?>">
                                            <?= esc($rehabilitasi['id_rehabilitasi']) ?> - <?= esc($rehabilitasi['nama_pemegang']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <small class="form-text text-muted">Hanya menampilkan data rehabilitasi dengan status 'LENGKAP'.</small>
                            </div>
                            <div class="col-md-6">
                                <label for="inputNomorSuratPermohonanPenilaian" class="form-label">Nomor Surat Permohonan Penilaian</label>
                                <input type="text" class="form-control" id="inputNomorSuratPermohonanPenilaian" name="nomor_surat_permohonan_penilaian" required />
                            </div>
                            <div class="col-md-6">
                                <label for="inputTanggalSuratPermohonanPenilaian" class="form-label">Tanggal Surat Permohonan Penilaian</label>
                                <input type="date" class="form-control" id="inputTanggalSuratPermohonanPenilaian" name="tanggal_surat_permohonan_penilaian" required />
                            </div>
                            <div class="col-md-12">
                                <label for="inputFileSuratPermohonanPenilaian" class="form-label">File Surat Permohonan Penilaian (PDF, DOC, DOCX)</label>
                                <input type="file" class="form-control" id="inputFileSuratPermohonanPenilaian" name="file_surat_permohonan_penilaian" accept=".pdf,.doc,.docx" />
                                <small class="form-text text-muted" id="currentFileSuratPermohonanPenilaian"></small>
                            </div>
                            <div class="col-md-12">
                                <label for="inputLinkFotoGeotaggingTanaman" class="form-label">Link Foto Geotagging Tanaman</label>
                                <input type="url" class="form-control" id="inputLinkFotoGeotaggingTanaman" name="link_foto_geotagging_tanaman" placeholder="https://example.com/foto-geotagging" />
                            </div>

                            <?php if (session()->get('role') === 'admin' || session()->get('role') === 'pimpinan'): ?>
                                <div class="col-12 preview-section-title">
                                    <h6 class="text-secondary">Informasi Penilaian Pimpinan</h6>
                                </div>
                                <div class="col-md-6">
                                    <label for="inputNomorSKTimPenilai" class="form-label">Nomor SK Tim Penilai</label>
                                    <input type="text" class="form-control" id="inputNomorSKTimPenilai" name="nomor_sk_tim_penilai" />
                                </div>
                                <div class="col-md-6">
                                    <label for="inputTanggalSKTimPenilai" class="form-label">Tanggal SK Tim Penilai</label>
                                    <input type="date" class="form-control" id="inputTanggalSKTimPenilai" name="tanggal_sk_tim_penilai" />
                                </div>
                                <div class="col-md-12">
                                    <label for="inputFileSKTimPenilai" class="form-label">File SK Tim Penilai (PDF, DOC, DOCX)</label>
                                    <input type="file" class="form-control" id="inputFileSKTimPenilai" name="file_sk_tim_penilai" accept=".pdf,.doc,.docx" />
                                    <small class="form-text text-muted" id="currentFileSKTimPenilai"></small>
                                </div>

                                <div class="col-md-6">
                                    <label for="inputNomorBAHasilPenilaian" class="form-label">Nomor BA Hasil Penilaian</label>
                                    <input type="text" class="form-control" id="inputNomorBAHasilPenilaian" name="nomor_ba_hasil_penilaian" />
                                </div>
                                <div class="col-md-6">
                                    <label for="inputTanggalBAHasilPenilaian" class="form-label">Tanggal BA Hasil Penilaian</label>
                                    <input type="date" class="form-control" id="inputTanggalBAHasilPenilaian" name="tanggal_ba_hasil_penilaian" />
                                </div>
                                <div class="col-md-12">
                                    <label for="inputFileBAHasilPenilaian" class="form-label">File BA Hasil Penilaian (PDF, DOC, DOCX)</label>
                                    <input type="file" class="form-control" id="inputFileBAHasilPenilaian" name="file_ba_hasil_penilaian" accept=".pdf,.doc,.docx" />
                                    <small class="form-text text-muted" id="currentFileBAHasilPenilaian"></small>
                                </div>

                                <div class="col-md-6">
                                    <label for="inputNomorBASerahTerima" class="form-label">Nomor BA Serah Terima</label>
                                    <input type="text" class="form-control" id="inputNomorBASerahTerima" name="nomor_ba_serah_terima" />
                                </div>
                                <div class="col-md-6">
                                    <label for="inputTanggalBASerahTerima" class="form-label">Tanggal BA Serah Terima</label>
                                    <input type="date" class="form-control" id="inputTanggalBASerahTerima" name="tanggal_ba_serah_terima" />
                                </div>
                                <div class="col-md-12">
                                    <label for="inputFileBASerahTerima" class="form-label">File BA Serah Terima (PDF, DOC, DOCX)</label>
                                    <input type="file" class="form-control" id="inputFileBASerahTerima" name="file_ba_serah_terima" accept=".pdf,.doc,.docx" />
                                    <small class="form-text text-muted" id="currentFileBASerahTerima"></small>
                                </div>

                                <div class="col-md-12">
                                    <label for="inputPetaHasilPenilaianTanamanPDF" class="form-label">Peta Hasil Penilaian Tanaman (PDF)</label>
                                    <input type="file" class="form-control" id="inputPetaHasilPenilaianTanamanPDF" name="peta_hasil_penilaian_tanaman_pdf" accept=".pdf" />
                                    <small class="form-text text-muted" id="currentPetaHasilPenilaianTanamanPDF"></small>
                                </div>
                                <div class="col-md-12">
                                    <label for="inputPetaHasilPenilaianTanamanSHP" class="form-label">Peta Hasil Penilaian Tanaman (SHP)</label>
                                    <input type="file" class="form-control" id="inputPetaHasilPenilaianTanamanSHP" name="peta_hasil_penilaian_tanaman_shp" accept=".zip" /> <small class="form-text text-muted" id="currentPetaHasilPenilaianTanamanSHP"></small>
                                </div>

                                <div class="col-md-6">
                                    <label for="inputStatus" class="form-label">Status</label>
                                    <select class="form-control" id="inputStatus" name="status" required>
                                        <option value="diproses">diproses</option>
                                        <option value="penanaman berhasil">penanaman berhasil</option>
                                        <option value="penanaman gagal">penanaman gagal</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="inputCatatan" class="form-label">Catatan</label>
                                    <textarea class="form-control" id="inputCatatan" name="catatan" rows="3"></textarea>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-primary" id="submitFormButton">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="previewModal" tabindex="-1" aria-labelledby="previewModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="previewModalLabel">Detail Data Penilaian</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="previewIdField"> 
                    <div class="mb-3 preview-field">
                        <label class="preview-field-label">ID Rehabilitasi:</label>
                        <input type="text" class="form-control" id="previewIdRehabilitasi" readonly>
                    </div>
                    <div class="mb-3 preview-field">
                        <label class="preview-field-label">Nama Pemegang:</label>
                        <input type="text" class="form-control" id="previewNamaPemegang" readonly>
                    </div>
                    <div class="mb-3 preview-field">
                        <label class="preview-field-label">Nomor Surat Permohonan Penilaian:</label>
                        <input type="text" class="form-control" id="previewNomorSuratPermohonanPenilaian" readonly>
                    </div>
                    <div class="mb-3 preview-field">
                        <label class="preview-field-label">Tanggal Surat Permohonan Penilaian:</label>
                        <input type="text" class="form-control" id="previewTanggalSuratPermohonanPenilaian" readonly>
                    </div>
                    <div class="mb-3 preview-field">
                        <label class="preview-field-label">File Surat Permohonan Penilaian:</label>
                        <div id="previewFileSuratPermohonanPenilaian" class="preview-field-value"></div>
                    </div>
                    <div class="mb-3 preview-field">
                        <label class="preview-field-label">Link Foto Geotagging Tanaman:</label>
                        <div id="previewLinkFotoGeotaggingTanaman" class="preview-field-value"></div>
                    </div>

                    <div class="col-12 preview-section-title" id="adminPreviewSectionTitle">
                        <h6 class="text-secondary">Informasi Penilaian Pimpinan</h6>
                    </div>
                    <div class="mb-3 preview-field" id="previewNomorSKTimPenilaiContainer">
                        <label class="preview-field-label">Nomor SK Tim Penilai:</label>
                        <input type="text" class="form-control" id="previewNomorSKTimPenilai" readonly>
                    </div>
                    <div class="mb-3 preview-field" id="previewTanggalSKTimPenilaiContainer">
                        <label class="preview-field-label">Tanggal SK Tim Penilai:</label>
                        <input type="text" class="form-control" id="previewTanggalSKTimPenilai" readonly>
                    </div>
                    <div class="mb-3 preview-field" id="previewFileSKTimPenilaiContainer">
                        <label class="preview-field-label">File SK Tim Penilai:</label>
                        <div id="previewFileSKTimPenilai" class="preview-field-value"></div>
                    </div>

                    <div class="mb-3 preview-field" id="previewNomorBAHasilPenilaianContainer">
                        <label class="preview-field-label">Nomor BA Hasil Penilaian:</label>
                        <input type="text" class="form-control" id="previewNomorBAHasilPenilaian" readonly>
                    </div>
                    <div class="mb-3 preview-field" id="previewTanggalBAHasilPenilaianContainer">
                        <label class="preview-field-label">Tanggal BA Hasil Penilaian:</label>
                        <input type="text" class="form-control" id="previewTanggalBAHasilPenilaian" readonly>
                    </div>
                    <div class="mb-3 preview-field" id="previewFileBAHasilPenilaianContainer">
                        <label class="preview-field-label">File BA Hasil Penilaian:</label>
                        <div id="previewFileBAHasilPenilaian" class="preview-field-value"></div>
                    </div>

                    <div class="mb-3 preview-field" id="previewNomorBASerahTerimaContainer">
                        <label class="preview-field-label">Nomor BA Serah Terima:</label>
                        <input type="text" class="form-control" id="previewNomorBASerahTerima" readonly>
                    </div>
                    <div class="mb-3 preview-field" id="previewTanggalBASerahTerimaContainer">
                        <label class="preview-field-label">Tanggal BA Serah Terima:</label>
                        <input type="text" class="form-control" id="previewTanggalBASerahTerima" readonly>
                    </div>
                    <div class="mb-3 preview-field" id="previewFileBASerahTerimaContainer">
                        <label class="preview-field-label">File BA Serah Terima:</label>
                        <div id="previewFileBASerahTerima" class="preview-field-value"></div>
                    </div>

                    <div class="mb-3 preview-field" id="previewPetaHasilPenilaianTanamanPDFContainer">
                        <label class="preview-field-label">Peta Hasil Penilaian Tanaman (PDF):</label>
                        <div id="previewPetaHasilPenilaianTanamanPDF" class="preview-field-value"></div>
                    </div>
                    <div class="mb-3 preview-field" id="previewPetaHasilPenilaianTanamanSHPContainer">
                        <label class="preview-field-label">Peta Hasil Penilaian Tanaman (SHP):</label>
                        <div id="previewPetaHasilPenilaianTanamanSHP" class="preview-field-value"></div>
                    </div>

                    <div class="mb-3 preview-field">
                        <label class="preview-field-label">Status:</label>
                        <input type="text" class="form-control" id="previewStatus" readonly>
                    </div>
                    <div class="mb-3 preview-field">
                        <label class="preview-field-label">Catatan:</label>
                        <textarea class="form-control" id="previewCatatan" rows="3" readonly></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalRevisiPenilaian" tabindex="-1" aria-labelledby="modalRevisiPenilaianLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalRevisiPenilaianLabel">Revisi Data Penilaian</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="formRevisiPenilaianUser" action="/penilaian/update" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="id" id="modalInputId" />
                    <input type="hidden" name="id_rehabilitasi" id="modalInputIdRehabilitasi" />
                    <input type="hidden" name="user_id" id="modalInputUserId" />

                    <div class="mb-3">
                        <label for="modalDisplayIdRehabilitasi" class="form-label">ID Rehabilitasi - Nama Pemegang</label>
                        <input type="text" class="form-control" id="modalDisplayIdRehabilitasi" disabled>
                    </div>

                    <div class="mb-3">
                        <label for="modalNomorSurat" class="form-label">Nomor Surat Permohonan Penilaian</label>
                        <input type="text" class="form-control" id="modalNomorSurat" name="nomor_surat_permohonan_penilaian">
                    </div>
                    
                    <div class="mb-3">
                        <label for="modalTanggalSurat" class="form-label">Tanggal Surat Permohonan Penilaian</label>
                        <input type="date" class="form-control" id="modalTanggalSurat" name="tanggal_surat_permohonan_penilaian">
                    </div>

                    <div class="mb-3">
                        <label for="modalLinkGeotagging" class="form-label">Link Foto Geotagging Tanaman</label>
                        <input type="url" class="form-control" id="modalLinkGeotagging" name="link_foto_geotagging_tanaman">
                    </div>

                    <div class="mb-3">
                        <label for="modalFileSurat" class="form-label">File Surat Permohonan Penilaian</label>
                        <input type="file" class="form-control" id="modalFileSurat" name="file_surat_permohonan_penilaian">
                        <small class="form-text text-muted" id="currentFileLink"></small>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                <button type="submit" form="formRevisiPenilaianUser" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </div>
    </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function () {
        const formModal = new bootstrap.Modal(document.getElementById('formModal'));
        const previewModal = new bootstrap.Modal(document.getElementById('previewModal'));
        const modalRevisiPenilaian = new bootstrap.Modal(document.getElementById('modalRevisiPenilaian'));
        const baseUrl = '<?= base_url() ?>';
        const isAdminOrPimpinan = <?= (session()->get('role') === 'admin' || session()->get('role') === 'pimpinan') ? 'true' : 'false' ?>;

        function showAlert(type, message) {
            const alertHtml = `
                <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                    ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            `;
            $('.alert-container').append(alertHtml);
            setTimeout(() => {
                $('.alert-container .alert').first().alert('close');
            }, 5000); // Auto-close after 5 seconds
        }

        // Fungsi untuk mengatur tampilan field admin
        function toggleAdminFields(status) {
            const isFinalStatus = (status === 'penanaman berhasil' || status === 'penanaman gagal');
            
            // Cek apakah user adalah admin/pimpinan untuk menampilkan/menyembunyikan bagian admin
            if (isAdminOrPimpinan) {
                // Tampilkan semua field admin jika status sudah final
                $('#inputNomorSKTimPenilai, #inputTanggalSKTimPenilai, #inputFileSKTimPenilai, ' +
                  '#inputNomorBAHasilPenilaian, #inputTanggalBAHasilPenilaian, #inputFileBAHasilPenilaian, ' +
                  '#inputNomorBASerahTerima, #inputTanggalBASerahTerima, #inputFileBASerahTerima, ' +
                  '#inputPetaHasilPenilaianTanamanPDF, #inputPetaHasilPenilaianTanamanSHP').closest('.col-md-6, .col-md-12').toggle(isFinalStatus);
                
                // Atur status `required` untuk file
                $('[name="nomor_sk_tim_penilai"], [name="tanggal_sk_tim_penilai"], [name="file_sk_tim_penilai"], ' +
                  '[name="nomor_ba_hasil_penilaian"], [name="tanggal_ba_hasil_penilaian"], [name="file_ba_hasil_penilaian"], ' +
                  '[name="nomor_ba_serah_terima"], [name="tanggal_ba_serah_terima"], [name="file_ba_serah_terima"], ' +
                  '[name="peta_hasil_penilaian_tanaman_pdf"], [name="peta_hasil_penilaian_tanaman_shp"]').prop('required', isFinalStatus);
            }
        }

        // Reset form saat modal disembunyikan
        $('#formModal').on('hidden.bs.modal', function () {
            $('#formPenilaian')[0].reset();
            $('#inputId').val('');
            $('#formModalLabel').text('Tambah Data Penilaian');
            $('#submitFormButton').text('Simpan').removeClass('btn-warning').addClass('btn-primary');
            $('#rehabilitasiDropdownContainer').show();
            // Aktifkan kembali dropdown saat modal ditutup dan tambahkan kembali 'required'
            $('#id_rehabilitasi').prop('disabled', false).attr('required', 'required');
            $('.form-text.text-muted').empty();
            $('input[type="file"]').val('');
            toggleAdminFields('');
        });

        // Handle "Tambah Data" button click
        $('#btnTambahData').on('click', function () {
            $('#formPenilaian').attr('action', `${baseUrl}simpanPenilaian`);
            $('#formModalLabel').text('Tambah Data Penilaian');
            $('#submitFormButton').text('Simpan').removeClass('btn-warning').addClass('btn-primary');
            $('#rehabilitasiDropdownContainer').show();
            // Pastikan dropdown aktif dan memiliki atribut 'required'
            $('#id_rehabilitasi').prop('disabled', false).attr('required', 'required');
            $('#inputId').val('');
            $('#formPenilaian')[0].reset();
            $('.form-text.text-muted').empty();
            toggleAdminFields('');
            formModal.show();
        });

        // Handle "Edit" button click
        $(document).on('click', '.btn-edit', function () {
            const id = $(this).data('id');
            const row = JSON.parse($(this).closest('tr').attr('data-row'));
            
            // Check if status is 'penanaman gagal' to use the specific revision modal
            if (row.status === 'penanaman gagal' && !isAdminOrPimpinan) {
                $('#formRevisiPenilaianUser').attr('action', `${baseUrl}updatePenilaian/${id}`); // PERBAIKAN URL
                $('#modalInputId').val(id);
                $('#modalInputIdRehabilitasi').val(row.id_rehabilitasi);
                $('#modalInputUserId').val(row.user_id);
                $('#modalDisplayIdRehabilitasi').val(`${row.id_rehabilitasi} - ${row.nama_pemegang}`);
                $('#modalNomorSurat').val(row.nomor_surat_permohonan_penilaian);
                $('#modalTanggalSurat').val(row.tanggal_surat_permohonan_penilaian);
                $('#modalLinkGeotagging').val(row.link_foto_geotagging_tanaman);
                
                if (row.file_surat_permohonan_penilaian) {
                     $('#currentFileLink').html(`File saat ini: <a href="${baseUrl}uploads/${row.file_surat_permohonan_penilaian}" target="_blank">${row.file_surat_permohonan_penilaian}</a>`);
                } else {
                    $('#currentFileLink').text('Belum ada file.');
                }
                
                modalRevisiPenilaian.show();
                return;
            }

            // Otherwise, use the main form modal for general editing
            $('#formPenilaian').attr('action', `${baseUrl}updatePenilaian/${id}`); // PERBAIKAN URL
            $('#formModalLabel').text('Edit Data Penilaian');
            $('#submitFormButton').text('Perbarui').removeClass('btn-primary').addClass('btn-warning');
            
            // Sembunyikan dropdown, nonaktifkan, dan HAPUS ATRIBUT 'required'
            $('#rehabilitasiDropdownContainer').hide();
            $('#id_rehabilitasi').prop('disabled', true).removeAttr('required');

            $.ajax({
                url: `${baseUrl}getPenilaianData/${id}`,
                method: 'GET',
                dataType: 'json',
                success: function (data) {
                    if (data) {
                        $('#inputId').val(data.id_penilaian);
                        $('#inputRehabilitasiHidden').val(data.id_rehabilitasi);
                        
                        $('#inputNomorSuratPermohonanPenilaian').val(data.nomor_surat_permohonan_penilaian);
                        $('#inputTanggalSuratPermohonanPenilaian').val(data.tanggal_surat_permohonan_penilaian);
                        $('#inputLinkFotoGeotaggingTanaman').val(data.link_foto_geotagging_tanaman);

                        if (data.file_surat_permohonan_penilaian) {
                            $('#currentFileSuratPermohonanPenilaian').html(`File saat ini: <a href="${baseUrl}uploads/${data.file_surat_permohonan_penilaian}" target="_blank">${data.file_surat_permohonan_penilaian}</a>`);
                        } else {
                            $('#currentFileSuratPermohonanPenilaian').text('Belum ada file.');
                        }

                        if (isAdminOrPimpinan) {
                            $('#inputNomorSKTimPenilai').val(data.nomor_sk_tim_penilai);
                            $('#inputTanggalSKTimPenilai').val(data.tanggal_sk_tim_penilai);
                            $('#inputNomorBAHasilPenilaian').val(data.nomor_ba_hasil_penilaian);
                            $('#inputTanggalBAHasilPenilaian').val(data.tanggal_ba_hasil_penilaian);
                            $('#inputNomorBASerahTerima').val(data.nomor_ba_serah_terima);
                            $('#inputTanggalBASerahTerima').val(data.tanggal_ba_serah_terima);
                            $('#inputStatus').val(data.status);
                            $('#inputCatatan').val(data.catatan);
                            
                            $('#currentFileSKTimPenilai').html(data.file_sk_tim_penilai ? `File saat ini: <a href="${baseUrl}uploads/${data.file_sk_tim_penilai}" target="_blank">${data.file_sk_tim_penilai}</a>` : 'Belum ada file.');
                            $('#currentFileBAHasilPenilaian').html(data.file_ba_hasil_penilaian ? `File saat ini: <a href="${baseUrl}uploads/${data.file_ba_hasil_penilaian}" target="_blank">${data.file_ba_hasil_penilaian}</a>` : 'Belum ada file.');
                            $('#currentFileBASerahTerima').html(data.file_ba_serah_terima ? `File saat ini: <a href="${baseUrl}uploads/${data.file_ba_serah_terima}" target="_blank">${data.file_ba_serah_terima}</a>` : 'Belum ada file.');
                            $('#currentPetaHasilPenilaianTanamanPDF').html(data.peta_hasil_penilaian_tanaman_pdf ? `File saat ini: <a href="${baseUrl}uploads/${data.peta_hasil_penilaian_tanaman_pdf}" target="_blank">${data.peta_hasil_penilaian_tanaman_pdf}</a>` : 'Belum ada file.');
                            $('#currentPetaHasilPenilaianTanamanSHP').html(data.peta_hasil_penilaian_tanaman_shp ? `File saat ini: <a href="${baseUrl}uploads/${data.peta_hasil_penilaian_tanaman_shp}" target="_blank">${data.peta_hasil_penilaian_tanaman_shp}</a>` : 'Belum ada file.');
                            
                            toggleAdminFields(data.status);
                        } else {
                            toggleAdminFields(data.status);
                        }
                        formModal.show();
                    } else {
                        showAlert('danger', 'Data tidak ditemukan.');
                    }
                },
                error: function (xhr) {
                    console.error("AJAX Error: ", xhr.responseText);
                    showAlert('danger', 'Gagal memuat data: ' + (xhr.responseJSON ? xhr.responseJSON.message : xhr.statusText));
                }
            });
        });

        // Handle status change untuk admin fields
        $('#inputStatus').on('change', function() {
            const status = $(this).val();
            toggleAdminFields(status);
        });

        // Handle form submission
        $('#formPenilaian').on('submit', function (e) {
            e.preventDefault();
            const url = $(this).attr('action');
            const formData = new FormData(this);

            if (!isAdminOrPimpinan && $('#inputStatus').val() === 'penanaman gagal') {
                formData.set('status', 'diproses');
            }

            $.ajax({
                url: url,
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function (response) {
                    if (response.status === 'success') {
                        showAlert('success', response.message);
                        formModal.hide();
                        window.location.reload();
                    } else {
                        let errorMessage = response.message || 'Terjadi kesalahan.';
                        if (response.errors) {
                            let errorMsgs = Object.values(response.errors);
                            errorMessage = errorMsgs.join('<br>');
                        }
                        showAlert('danger', errorMessage);
                    }
                },
                error: function (xhr) {
                    console.error("AJAX Error: ", xhr.responseText);
                    let errorMessage = 'Gagal menyimpan data.';
                    try {
                        const res = JSON.parse(xhr.responseText);
                        if (res.messages && res.messages.error) {
                            errorMessage = res.messages.error;
                        } else if (res.error) {
                            errorMessage = res.error;
                        } else if (res.errors) {
                            let errorMsgs = Object.values(res.errors);
                            errorMessage = errorMsgs.join('<br>');
                        } else if (res.message) {
                            errorMessage = res.message;
                        }
                    } catch (e) {
                        errorMessage = xhr.statusText;
                    }
                    showAlert('danger', errorMessage);
                }
            });
        });

        // Handle "Preview" button click
        $(document).on('click', '.btn-preview', function () {
            const id = $(this).data('id');
            $.ajax({
                url: `${baseUrl}getPenilaianData/${id}`,
                method: 'GET',
                dataType: 'json',
                success: function(data) {
                    if (data) {
                        $('#previewIdField').val(data.id_penilaian || '-');
                        $('#previewIdRehabilitasi').val(data.id_rehabilitasi || '-');
                        $('#previewNamaPemegang').val(data.nama_pemegang || '-');
                        $('#previewNomorSuratPermohonanPenilaian').val(data.nomor_surat_permohonan_penilaian || '-');
                        $('#previewTanggalSuratPermohonanPenilaian').val(data.tanggal_surat_permohonan_penilaian || '-');
                        $('#previewStatus').val(data.status || '-');
                        $('#previewCatatan').val(data.catatan || 'Tidak ada catatan');

                        $('#previewFileSuratPermohonanPenilaian').html(data.file_surat_permohonan_penilaian ? `<a href="${baseUrl}uploads/${data.file_surat_permohonan_penilaian}" target="_blank">${data.file_surat_permohonan_penilaian}</a>` : 'Belum ada file.');
                        $('#previewLinkFotoGeotaggingTanaman').html(data.link_foto_geotagging_tanaman ? `<a href="${data.link_foto_geotagging_tanaman}" target="_blank">${data.link_foto_geotagging_tanaman}</a>` : 'Belum ada link.');

                        const isAdminInfoVisible = (data.status === 'penanaman berhasil' || data.status === 'penanaman gagal');

                        if (isAdminInfoVisible) {
                            $('#adminPreviewSectionTitle').show();
                            $('#previewNomorSKTimPenilaiContainer').show().find('#previewNomorSKTimPenilai').val(data.nomor_sk_tim_penilai || '-');
                            $('#previewTanggalSKTimPenilaiContainer').show().find('#previewTanggalSKTimPenilai').val(data.tanggal_sk_tim_penilai || '-');
                            $('#previewFileSKTimPenilaiContainer').show().find('#previewFileSKTimPenilai').html(data.file_sk_tim_penilai ? `<a href="${baseUrl}uploads/${data.file_sk_tim_penilai}" target="_blank">${data.file_sk_tim_penilai}</a>` : 'Belum ada file.');

                            $('#previewNomorBAHasilPenilaianContainer').show().find('#previewNomorBAHasilPenilaian').val(data.nomor_ba_hasil_penilaian || '-');
                            $('#previewTanggalBAHasilPenilaianContainer').show().find('#previewTanggalBAHasilPenilaian').val(data.tanggal_ba_hasil_penilaian || '-');
                            $('#previewFileBAHasilPenilaianContainer').show().find('#previewFileBAHasilPenilaian').html(data.file_ba_hasil_penilaian ? `<a href="${baseUrl}uploads/${data.file_ba_hasil_penilaian}" target="_blank">${data.file_ba_hasil_penilaian}</a>` : 'Belum ada file.');

                            $('#previewNomorBASerahTerimaContainer').show().find('#previewNomorBASerahTerima').val(data.nomor_ba_serah_terima || '-');
                            $('#previewTanggalBASerahTerimaContainer').show().find('#previewTanggalBASerahTerima').val(data.tanggal_ba_serah_terima || '-');
                            $('#previewFileBASerahTerimaContainer').show().find('#previewFileBASerahTerima').html(data.file_ba_serah_terima ? `<a href="${baseUrl}uploads/${data.file_ba_serah_terima}" target="_blank">${data.file_ba_serah_terima}</a>` : 'Belum ada file.');

                            $('#previewPetaHasilPenilaianTanamanPDFContainer').show().find('#previewPetaHasilPenilaianTanamanPDF').html(data.peta_hasil_penilaian_tanaman_pdf ? `<a href="${baseUrl}uploads/${data.peta_hasil_penilaian_tanaman_pdf}" target="_blank">${data.peta_hasil_penilaian_tanaman_pdf}</a>` : 'Belum ada file.');
                            $('#previewPetaHasilPenilaianTanamanSHPContainer').show().find('#previewPetaHasilPenilaianTanamanSHP').html(data.peta_hasil_penilaian_tanaman_shp ? `<a href="${baseUrl}uploads/${data.peta_hasil_penilaian_tanaman_shp}" target="_blank">${data.peta_hasil_penilaian_tanaman_shp}</a>` : 'Belum ada file.');
                        } else {
                            $('#adminPreviewSectionTitle, #previewNomorSKTimPenilaiContainer, #previewTanggalSKTimPenilaiContainer, #previewFileSKTimPenilaiContainer, ' +
                            '#previewNomorBAHasilPenilaianContainer, #previewTanggalBAHasilPenilaianContainer, #previewFileBAHasilPenilaianContainer, ' +
                            '#previewNomorBASerahTerimaContainer, #previewTanggalBASerahTerimaContainer, #previewFileBASerahTerimaContainer, ' +
                            '#previewPetaHasilPenilaianTanamanPDFContainer, #previewPetaHasilPenilaianTanamanSHPContainer').hide();
                        }
                        previewModal.show();
                    } else {
                        showAlert('danger', 'Data preview tidak ditemukan.');
                    }
                },
                error: function(xhr) {
                    console.error("AJAX Error: ", xhr.responseText);
                    showAlert('danger', 'Gagal memuat data: ' + (xhr.responseJSON ? xhr.responseJSON.message : xhr.statusText));
                }
            });
        });

        // Handle delete button click
        $(document).on('click', '.btn-delete', function () {
            const id = $(this).data('id');
            if (confirm('Apakah Anda yakin ingin menghapus data ini?')) {
                $.ajax({
                    url: `${baseUrl}penilaian/deletePenilaian/${id}`,
                    method: 'POST',
                    success: function (response) {
                        if (response.status === 'success') {
                            showAlert('success', response.message);
                            $(`tr[data-id="${id}"]`).remove();
                            if ($('#dataTabel tr').length === 0) {
                                $('#dataTabel').html('<tr id="noDataRow"><td colspan="5" class="text-center py-4">Belum ada data. Silakan tambahkan data baru.</td></tr>');
                            }
                        } else {
                            showAlert('danger', response.message || 'Gagal menghapus data.');
                        }
                    },
                    error: function (xhr) {
                        console.error("AJAX Error: ", xhr.responseText);
                        let errorMessage = 'Gagal menghapus data.';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        }
                        showAlert('danger', errorMessage);
                    }
                });
            }
        });
    });
</script>
</body>
</html>