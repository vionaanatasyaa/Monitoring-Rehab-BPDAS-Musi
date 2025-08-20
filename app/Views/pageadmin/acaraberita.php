<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Berita Acara</title>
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
        .btn-outline-warning {
            color: #6b9b78;
            border-color: #6b9b78;
            border-radius: 8px;
            padding: 8px 15px;
            transition: background-color 0.3s, color 0.3s, border-color 0.3s, transform 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        .btn-outline-warning:hover {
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
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
           <tbody id="dataTabel">
    <?php if (!empty($acaraBeritaList)): // Ganti $data_acara menjadi $acaraBeritaList ?>
        <?php foreach ($acaraBeritaList as $row): // Ganti $data_acara menjadi $acaraBeritaList ?>
            <tr data-id_acara="<?= esc($row['id_acara']) ?>" data-row='<?= esc(json_encode($row), 'attr') ?>'>
                <td><?= esc($row['id_rehabilitasi']) ?></td>
                <td><?= esc($row['nama_pemegang'] ?? $row['nama_lokasi_teks'] ?? '-') ?></td>
                <td><?= esc($row['status']) ?></td>
                <td>
                    <button class="btn btn-outline-success btn-sm me-2 btn-preview" data-id_acara="<?= esc($row['id_acara']) ?>"><i class="fas fa-eye"></i> Preview</button>
                    <?php if (session()->get('role') == 'admin'): ?>
                        <button class="btn btn-outline-success btn-sm me-2 btn-admin-edit" data-id_acara="<?= esc($row['id_acara']) ?>"><i class="fas fa-user-shield"></i> Verifikasi</button>
                      <?php elseif (isset($row['status']) && $row['status'] === 'belum lengkap'): ?>
                        <button class="btn btn-outline-warning btn-sm me-2 btn-edit" data-id_acara="<?= esc($row['id_acara']) ?>"><i class="fas fa-redo"></i> Revisi Data</button>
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
                <form id="formAcaraBerita" method="post" enctype="multipart/form-data">
                    <div class="modal-header">
                        <h5 class="modal-title" id="formModalLabel">Data Berita Acara</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-3 flex-column">
                            <input type="hidden" name="id_acara" id="inputIdAcara" />
                            <input type="hidden" name="user_id" id="inputUserId" value="<?= session()->get('id') ?>" />

                            <div class="col-12" id="divInputIdRehabilitasi">
                                <label for="inputIdRehabilitasi" class="form-label">ID Rehabilitasi (Lokasi)</label>
                                <select id="inputIdRehabilitasi" name="id_rehabilitasi" class="form-control" required>
                                    <option value="">Pilih ID Rehabilitasi</option>
                                </select>
                                <small class="form-text text-muted">Pilih lokasi yang sudah disetujui untuk dihubungkan dengan Berita Acara ini.</small>
                            </div>

                            <div class="col-12" id="divDisplayIdRehabilitasi" style="display: none;">
                                <label class="form-label">ID Rehabilitasi:</label>
                                <span class="preview-field-value" id="displayIdRehabilitasi"></span>
                            </div>
                            <div class="col-12" id="divDisplayNamaPemegang" style="display: none;">
                                <label class="form-label">Nama Pemegang:</label>
                                <span class="preview-field-value" id="displayNamaPemegang"></span>
                            </div>

                            <input type="hidden" name="id_rehabilitasi_hidden" id="inputHiddenIdRehabilitasi" />


                            <div class="col-12">
                                <label for="inputNomorSuratPermohonan" class="form-label">Nomor Surat Permohonan</label>
                                <input type="text" id="inputNomorSuratPermohonan" name="nomor_surat_permohonan" placeholder="Nomor Surat Permohonan" class="form-control" required/>
                            </div>
                            <div class="col-12">
                                <label for="inputTanggalSuratPermohonan" class="form-label">Tanggal Surat Permohonan</label>
                                <input type="date" id="inputTanggalSuratPermohonan" name="tanggal_surat_permohonan" class="form-control" required/>
                            </div>
                            <div class="col-12">
                                <label for="fileSuratPermohonanInput" class="form-label">File Surat Permohonan (PDF)</label>
                                <input type="file" id="fileSuratPermohonanInput" name="file_surat_permohonan" accept=".pdf" class="form-control" />
                                <small id="currentFileSuratPermohonan" class="form-text text-muted mt-2 d-block"></small>
                            </div>

                            <div class="col-12">
                                <label for="inputNomorBeritaAcara" class="form-label">Nomor Berita Acara</label>
                                <input type="text" id="inputNomorBeritaAcara" name="nomor_berita_acara" placeholder="Nomor Berita Acara" class="form-control" />
                            </div>
                            <div class="col-12">
                                <label for="inputTanggalBeritaAcara" class="form-label">Tanggal Berita Acara</label>
                                <input type="date" id="inputTanggalBeritaAcara" name="tanggal_berita_acara" class="form-control" />
                            </div>
                            <div class="col-12">
                                <label for="fileBeritaAcaraInput" class="form-label">File Berita Acara (PDF)</label>
                                <input type="file" id="fileBeritaAcaraInput" name="file_berita_acara" accept=".pdf" class="form-control" />
                                <small id="currentFileBeritaAcara" class="form-text text-muted mt-2 d-block"></small>
                            </div>

                            <div class="col-12">
                                <label for="inputTahunPengesahan" class="form-label">Tahun Pengesahan</label>
                                <input type="number" id="inputTahunPengesahan" name="tahun_pengesahan" placeholder="Tahun Pengesahan" class="form-control" />
                            </div>

                            <div class="col-12">
                                <label for="fileRancanganKegiatanInput" class="form-label">File Rancangan Kegiatan (PDF)</label>
                                <input type="file" id="fileRancanganKegiatanInput" name="file_rancangan_kegiatan" accept=".pdf" class="form-control" />
                                <small id="currentFileRancanganKegiatan" class="form-text text-muted mt-2 d-block"></small>
                            </div>
                            <div class="col-12">
                                <label for="filePetaInput" class="form-label">File Peta (PDF)</label>
                                <input type="file" id="filePetaInput" name="file_peta" accept=".pdf" class="form-control" />
                                <small id="currentFilePeta" class="form-text text-muted mt-2 d-block"></small>
                            </div>

                             <?php if (session()->get('role') == 'admin'): ?>
                                <hr class="my-4">
                                <h5 class="modal-title">Informasi Verifikasi (Admin)</h5>
                                <div class="col-12">
                                    <label for="inputStatus" class="form-label">Status</label>
                                    <select id="inputStatus" name="status" class="form-control">
                                        <option value="diproses">Diproses</option>
                                        <option value="disetujui">Disetujui</option>
                                        <option value="ditolak">Ditolak</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label for="inputCatatan" class="form-label">Catatan</label>
                                    <textarea id="inputCatatan" name="catatan" class="form-control" rows="3"></textarea>
                                </div>
                            <?php endif; ?>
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
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="previewDataModalLabel">Detail Berita Acara</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="preview-field" id="previewIdField">
                        <span class="preview-field-label">ID:</span>
                        <span class="preview-field-value" id="previewIdAcara"></span>
                    </div>
                    <div class="preview-field">
                        <span class="preview-field-label">ID Rehabilitasi:</span>
                        <span class="preview-field-value" id="previewIdRehabilitasi"></span>
                    </div>
                    <div class="preview-field">
                        <span class="preview-field-label">Nama Pemegang:</span>
                        <span class="preview-field-value" id="previewNamaPemegang"></span>
                    </div>
                    <div class="preview-field">
                        <span class="preview-field-label">Status Lokasi:</span>
                        <span class="preview-field-value" id="previewLokasiStatus"></span>
                    </div>
                    <div class="preview-field">
                        <span class="preview-field-label">Nomor Surat Permohonan:</span>
                        <span class="preview-field-value" id="previewNomorSuratPermohonan"></span>
                    </div>
                    <div class="preview-field">
                        <span class="preview-field-label">Tanggal Surat Permohonan:</span>
                        <span class="preview-field-value" id="previewTanggalSuratPermohonan"></span>
                    </div>
                    <div class="preview-field">
                        <span class="preview-field-label">File Surat Permohonan:</span>
                        <span class="preview-field-value" id="previewFileSuratPermohonan"></span>
                    </div>
                    <div class="preview-field">
                        <span class="preview-field-label">Nomor Berita Acara:</span>
                        <span class="preview-field-value" id="previewNomorBeritaAcara"></span>
                    </div>
                    <div class="preview-field">
                        <span class="preview-field-label">Tanggal Berita Acara:</span>
                        <span class="preview-field-value" id="previewTanggalBeritaAcara"></span>
                    </div>
                    <div class="preview-field">
                        <span class="preview-field-label">File Berita Acara:</span>
                        <span class="preview-field-value" id="previewFileBeritaAcara"></span>
                    </div>
                    <div class="preview-field">
                        <span class="preview-field-label">Tahun Pengesahan:</span>
                        <span class="preview-field-value" id="previewTahunPengesahan"></span>
                    </div>
                    <div class="preview-field">
                        <span class="preview-field-label">File Rancangan Kegiatan:</span>
                        <span class="preview-field-value" id="previewFileRancanganKegiatan"></span>
                    </div>
                     <div class="preview-field">
                        <span class="preview-field-label">File Peta:</span>
                        <span class="preview-field-value" id="previewFilePeta"></span>
                    </div>
                    <div class="preview-field">
                        <span class="preview-field-label">Status:</span>
                        <span class="preview-field-value" id="previewStatus"></span>
                    </div>
                    <div class="preview-field">
                        <span class="preview-field-label">Catatan:</span>
                        <span class="preview-field-value" id="previewCatatan"></span>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <?php if (session()->get('role') == 'admin'): ?>
    <div class="modal fade" id="editDataModal" tabindex="-1" aria-labelledby="editDataModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form id="formAdminUpdate" method="post">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editDataModalLabel">Verifikasi Data Berita Acara</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="id_acara" id="editInputIdAcara" />
                         <div class="preview-field">
                            <span class="preview-field-label">ID Rehabilitasi:</span>
                            <span class="preview-field-value" id="editPreviewIdRehabilitasi"></span>
                        </div>
                        <div class="preview-field">
                            <span class="preview-field-label">Nomor Surat Permohonan:</span>
                            <span class="preview-field-value" id="editPreviewNomorSuratPermohonan"></span>
                        </div>
                        <div class="preview-field">
                            <span class="preview-field-label">Tanggal Surat Permohonan:</span>
                            <span class="preview-field-value" id="editPreviewTanggalSuratPermohonan"></span>
                        </div>
                        <div class="preview-field">
                            <span class="preview-field-label">File Surat Permohonan:</span>
                            <span class="preview-field-value" id="editPreviewFileSuratPermohonan"></span>
                        </div>
                        <div class="preview-field">
                            <span class="preview-field-label">Nomor Berita Acara:</span>
                            <span class="preview-field-value" id="editPreviewNomorBeritaAcara"></span>
                        </div>
                        <div class="preview-field">
                            <span class="preview-field-label">Tanggal Berita Acara:</span>
                            <span class="preview-field-value" id="editPreviewTanggalBeritaAcara"></span>
                        </div>
                        <div class="preview-field">
                            <span class="preview-field-label">File Berita Acara:</span>
                            <span class="preview-field-value" id="editPreviewFileBeritaAcara"></span>
                        </div>
                        <div class="preview-field">
                            <span class="preview-field-label">Tahun Pengesahan:</span>
                            <span class="preview-field-value" id="editPreviewTahunPengesahan"></span>
                        </div>
                        <div class="preview-field">
                            <span class="preview-field-label">File Rancangan Kegiatan:</span>
                            <span class="preview-field-value" id="editPreviewFileRancanganKegiatan"></span>
                        </div>
                        <div class="preview-field">
                            <span class="preview-field-label">File Peta:</span>
                            <span class="preview-field-value" id="editPreviewFilePeta"></span>
                        </div>

                        <div class="col-12 mt-3">
                            <label for="editInputStatus" class="form-label">Status</label>
                            <select id="editInputStatus" name="status" class="form-control">
                                <option value="diproses">Diproses</option>
                                <option value="disetujui">Disetujui</option>
                                <option value="ditolak">Ditolak</option>
                            </select>
                        </div>
                        <div class="col-12 mt-3">
                            <label for="editInputCatatan" class="form-label">Catatan</label>
                            <textarea id="editInputCatatan" name="catatan" class="form-control" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Perbarui Status</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const formModal = new bootstrap.Modal(document.getElementById('formModal'));
            const previewDataModal = new bootstrap.Modal(document.getElementById('previewDataModal'));
            const formAcaraBerita = document.getElementById('formAcaraBerita');
            const btnTambahData = document.getElementById('btnTambahData');
            const dataTabel = document.getElementById('dataTabel');
            const noDataRow = document.getElementById('noDataRow');
            const inputIdAcara = document.getElementById('inputIdAcara'); // Mengubah dari inputId menjadi inputIdAcara
            const inputIdRehabilitasi = document.getElementById('inputIdRehabilitasi');
            const inputHiddenIdRehabilitasi = document.getElementById('inputHiddenIdRehabilitasi');


            // Form fields
            const inputNomorSuratPermohonan = document.getElementById('inputNomorSuratPermohonan');
            const inputTanggalSuratPermohonan = document.getElementById('inputTanggalSuratPermohonan');
            const fileSuratPermohonanInput = document.getElementById('fileSuratPermohonanInput');
            const currentFileSuratPermohonan = document.getElementById('currentFileSuratPermohonan');
            const inputNomorBeritaAcara = document.getElementById('inputNomorBeritaAcara');
            const inputTanggalBeritaAcara = document.getElementById('inputTanggalBeritaAcara');
            const fileBeritaAcaraInput = document.getElementById('fileBeritaAcaraInput');
            const currentFileBeritaAcara = document.getElementById('currentFileBeritaAcara');
            const inputTahunPengesahan = document.getElementById('inputTahunPengesahan');
            const fileRancanganKegiatanInput = document.getElementById('fileRancanganKegiatanInput');
            const currentFileRancanganKegiatan = document.getElementById('currentFileRancanganKegiatan');
            const filePetaInput = document.getElementById('filePetaInput');
            const currentFilePeta = document.getElementById('currentFilePeta');

            const inputStatus = document.getElementById('inputStatus');
            const inputCatatan = document.getElementById('inputCatatan');

            // Elements for ID Rehabilitasi and Nama Pemegang display
            const divInputIdRehabilitasi = document.getElementById('divInputIdRehabilitasi');
            const divDisplayIdRehabilitasi = document.getElementById('divDisplayIdRehabilitasi');
            const displayIdRehabilitasi = document.getElementById('displayIdRehabilitasi');
            const divDisplayNamaPemegang = document.getElementById('divDisplayNamaPemegang');
            const displayNamaPemegang = document.getElementById('displayNamaPemegang');


            // Preview elements
            const previewIdAcara = document.getElementById('previewIdAcara'); // Mengubah dari previewId menjadi previewIdAcara
            const previewIdRehabilitasi = document.getElementById('previewIdRehabilitasi');
            const previewNomorSuratPermohonan = document.getElementById('previewNomorSuratPermohonan');
            const previewTanggalSuratPermohonan = document.getElementById('previewTanggalSuratPermohonan');
            const previewFileSuratPermohonan = document.getElementById('previewFileSuratPermohonan');
            const previewNomorBeritaAcara = document.getElementById('previewNomorBeritaAcara');
            const previewTanggalBeritaAcara = document.getElementById('previewTanggalBeritaAcara');
            const previewFileBeritaAcara = document.getElementById('previewFileBeritaAcara');
            const previewTahunPengesahan = document.getElementById('previewTahunPengesahan');
            const previewFileRancanganKegiatan = document.getElementById('previewFileRancanganKegiatan');
            const previewFilePeta = document.getElementById('previewFilePeta');
            const previewStatus = document.getElementById('previewStatus');
            const previewCatatan = document.getElementById('previewCatatan');
            // New preview elements
            const previewNamaPemegang = document.getElementById('previewNamaPemegang');
            const previewLokasiStatus = document.getElementById('previewLokasiStatus');


            // Admin edit modal elements
            const editDataModal = document.getElementById('editDataModal');
            if (editDataModal) {
                const adminEditModal = new bootstrap.Modal(editDataModal);
                const formAdminUpdate = document.getElementById('formAdminUpdate');
                const editInputIdAcara = document.getElementById('editInputIdAcara'); // Mengubah dari editInputId menjadi editInputIdAcara

                const editPreviewIdRehabilitasi = document.getElementById('editPreviewIdRehabilitasi');
                const editPreviewNomorSuratPermohonan = document.getElementById('editPreviewNomorSuratPermohonan');
                const editPreviewTanggalSuratPermohonan = document.getElementById('editPreviewTanggalSuratPermohonan');
                const editPreviewFileSuratPermohonan = document.getElementById('editPreviewFileSuratPermohonan');
                const editPreviewNomorBeritaAcara = document.getElementById('editPreviewNomorBeritaAcara');
                const editPreviewTanggalBeritaAcara = document.getElementById('editPreviewTanggalBeritaAcara');
                const editPreviewFileBeritaAcara = document.getElementById('editPreviewFileBeritaAcara');
                const editPreviewTahunPengesahan = document.getElementById('editPreviewTahunPengesahan');
                const editPreviewFileRancanganKegiatan = document.getElementById('editPreviewFileRancanganKegiatan');
                const editPreviewFilePeta = document.getElementById('editPreviewFilePeta');
                const editInputStatus = document.getElementById('editInputStatus');
                const editInputCatatan = document.getElementById('editInputCatatan');

                dataTabel.addEventListener('click', async function (event) {
                    if (event.target.classList.contains('btn-admin-edit')) {
                        const idAcara = event.target.dataset.id_acara; // Mengubah dari data-id menjadi data-id_acara
                        try {
                            const response = await fetch(`/api/acaraberita/${idAcara}`); // Mengubah parameter ke idAcara
                            const result = await response.json();

                            if (result.status === 'success' && result.data) {
                                const data = result.data;
                                editInputIdAcara.value = data.id_acara; // Mengubah dari data.id menjadi data.id_acara
                                editPreviewIdRehabilitasi.textContent = data.id_rehabilitasi || '-';
                                editPreviewNomorSuratPermohonan.textContent = data.nomor_surat_permohonan || '-';
                                editPreviewTanggalSuratPermohonan.textContent = data.tanggal_surat_permohonan || '-';
                                editPreviewFileSuratPermohonan.innerHTML = data.file_surat_permohonan ? `<a href="/uploads/${data.file_surat_permohonan}" target="_blank">${data.file_surat_permohonan}</a>` : '-';
                                editPreviewNomorBeritaAcara.textContent = data.nomor_berita_acara || '-';
                                editPreviewTanggalBeritaAcara.textContent = data.tanggal_berita_acara || '-';
                                editPreviewFileBeritaAcara.innerHTML = data.file_berita_acara ? `<a href="/uploads/${data.file_berita_acara}" target="_blank">${data.file_berita_acara}</a>` : '-';
                                editPreviewTahunPengesahan.textContent = data.tahun_pengesahan || '-';
                                editPreviewFileRancanganKegiatan.innerHTML = data.file_rancangan_kegiatan ? `<a href="/uploads/${data.file_rancangan_kegiatan}" target="_blank">${data.file_rancangan_kegiatan}</a>` : '-';
                                editPreviewFilePeta.innerHTML = data.file_peta ? `<a href="/uploads/${data.file_peta}" target="_blank">${data.file_peta}</a>` : '-';

                                editInputStatus.value = data.status || 'diproses'; // Perubahan di sini: 'pending' menjadi 'diproses'
                                editInputCatatan.value = data.catatan || '';
                                adminEditModal.show();
                            } else {
                                showAlert('danger', result.message || 'Gagal mengambil data.');
                            }
                        } catch (error) {
                            console.error('Error fetching data:', error);
                            showAlert('danger', 'Terjadi kesalahan saat mengambil data.');
                        }
                    }
                });

                formAdminUpdate.addEventListener('submit', async function (event) {
                    event.preventDefault();
                    const idAcara = editInputIdAcara.value; // Mengubah dari editInputId menjadi editInputIdAcara
                    const formData = new FormData(formAdminUpdate);

                    try {
                        const response = await fetch(`/admin/updateStatusAcara/${idAcara}`, { // Mengubah parameter ke idAcara
                            method: 'POST',
                            body: formData,
                        });
                        const result = await response.json();

                        if (result.status === 'success') {
                            showAlert('success', result.message);
                            adminEditModal.hide();
                            // Update the specific row in the table
                            const row = dataTabel.querySelector(`tr[data-id_acara="${idAcara}"]`); // Mengubah dari data-id menjadi data-id_acara
                            if (row) {
                                // Column indices adjusted for the new table structure
                                row.cells[2].textContent = result.data.status; // Status column
                            }
                        } else {
                            showAlert('danger', result.message || 'Terjadi kesalahan.');
                        }
                    } catch (error) {
                        console.error('Error submitting admin form:', error);
                        showAlert('danger', 'Terjadi kesalahan saat mengirim data. Silakan coba lagi.');
                    }
                });
            }
            // End Admin edit modal elements

            // Fetch Lokasi data for dropdown
            async function fetchLokasiForDropdown() {
                try {
                    const response = await fetch('/api/lokasi-approved');
                    const result = await response.json();

                    if (result.status === 'success' && result.data) {
                        inputIdRehabilitasi.innerHTML = '<option value="">Pilih ID Rehabilitasi</option>'; // Reset options
                        result.data.forEach(lokasi => {
                            const option = document.createElement('option');
                            option.value = lokasi.id_rehabilitasi;
                            option.textContent = `${lokasi.id_rehabilitasi} - ${lokasi.nama_pemegang} (${lokasi.no_sk_penlok})`;
                            inputIdRehabilitasi.appendChild(option);
                        });
                    } else {
                        showAlert('danger', 'Gagal memuat data lokasi untuk dropdown.');
                    }
                } catch (error) {
                    console.error('Error fetching lokasi data:', error);
                    showAlert('danger', 'Terjadi kesalahan saat memuat data lokasi.');
                }
            }

            // Call fetchLokasiForDropdown when the form modal is shown
            formModal._element.addEventListener('show.bs.modal', function () {
                fetchLokasiForDropdown();
            });


            btnTambahData.addEventListener('click', function () {
                // Reset form fields
                formAcaraBerita.reset();
                inputIdAcara.value = ''; // Mengubah dari inputId menjadi inputIdAcara
                // Clear file previews
                currentFileSuratPermohonan.innerHTML = '';
                currentFileBeritaAcara.innerHTML = '';
                currentFileRancanganKegiatan.innerHTML = '';
                currentFilePeta.innerHTML = '';

                // Show the dropdown for ID Rehabilitasi and hide display fields
                divInputIdRehabilitasi.style.display = 'block';
                divDisplayIdRehabilitasi.style.display = 'none';
                divDisplayNamaPemegang.style.display = 'none';

                // Set attributes for 'Add Data' mode
                inputIdRehabilitasi.setAttribute('name', 'id_rehabilitasi'); // Select is active
                inputIdRehabilitasi.setAttribute('required', 'required'); // Select is required
                inputHiddenIdRehabilitasi.removeAttribute('name'); // Hidden input is not submitted
                inputHiddenIdRehabilitasi.removeAttribute('required'); // Hidden input is not required

                // Reset dropdown
                inputIdRehabilitasi.value = '';

                // Set default status for new entry if admin
                if (inputStatus) {
                    inputStatus.value = 'diproses'; // Perubahan di sini: 'pending' menjadi 'diproses'
                }
                if (inputCatatan) {
                    inputCatatan.value = '';
                }

                // Show the modal
                formModal.show();
            });

            dataTabel.addEventListener('click', async function (event) {
                // Edit button handler
                if (event.target.classList.contains('btn-edit')) {
                    const idAcara = event.target.dataset.id_acara; // Mengubah dari data-id menjadi data-id_acara
                    try {
                        const response = await fetch(`/api/acaraberita/${idAcara}`); // Mengubah parameter ke idAcara
                        const result = await response.json();

                        if (result.status === 'success' && result.data) {
                            const data = result.data;
                            inputIdAcara.value = data.id_acara; // Mengubah dari data.id menjadi data.id_acara

                            // Set ID Rehabilitasi and Nama Pemegang for display and hidden input
                            displayIdRehabilitasi.textContent = data.id_rehabilitasi || '-';
                            displayNamaPemegang.textContent = data.nama_pemegang || '-'; // Populate nama_pemegang
                            inputHiddenIdRehabilitasi.value = data.id_rehabilitasi; // Set value for submission

                            // Hide the dropdown and show the display fields
                            divInputIdRehabilitasi.style.display = 'none';
                            divDisplayIdRehabilitasi.style.display = 'block';
                            divDisplayNamaPemegang.style.display = 'block';

                            // Set attributes for 'Revisi Data' mode
                            inputIdRehabilitasi.removeAttribute('name'); // Select is not submitted
                            inputIdRehabilitasi.removeAttribute('required'); // Select is not required
                            inputHiddenIdRehabilitasi.setAttribute('name', 'id_rehabilitasi'); // Hidden input is submitted
                            inputHiddenIdRehabilitasi.setAttribute('required', 'required'); // Hidden input is required for revision

                            inputNomorSuratPermohonan.value = data.nomor_surat_permohonan;
                            inputTanggalSuratPermohonan.value = data.tanggal_surat_permohonan;
                            inputNomorBeritaAcara.value = data.nomor_berita_acara;
                            inputTanggalBeritaAcara.value = data.tanggal_berita_acara;
                            inputTahunPengesahan.value = data.tahun_pengesahan;

                            // Display current file links
                            currentFileSuratPermohonan.innerHTML = data.file_surat_permohonan ? `<a href="/uploads/${data.file_surat_permohonan}" target="_blank">${data.file_surat_permohonan}</a>` : 'Belum ada file';
                            currentFileBeritaAcara.innerHTML = data.file_berita_acara ? `<a href="/uploads/${data.file_berita_acara}" target="_blank">${data.file_berita_acara}</a>` : 'Belum ada file';
                            currentFileRancanganKegiatan.innerHTML = data.file_rancangan_kegiatan ? `<a href="/uploads/${data.file_rancangan_kegiatan}" target="_blank">${data.file_rancangan_kegiatan}</a>` : 'Belum ada file';
                            currentFilePeta.innerHTML = data.file_peta ? `<a href="/uploads/${data.file_peta}" target="_blank">${data.file_peta}</a>` : 'Belum ada file';

                            if (inputStatus) {
                                inputStatus.value = data.status || 'diproses'; // Perubahan di sini: 'pending' menjadi 'diproses'
                            }
                            if (inputCatatan) {
                                inputCatatan.value = data.catatan || '';
                            }

                            formModal.show();
                        } else {
                            showAlert('danger', result.message || 'Gagal mengambil data untuk diedit.');
                        }
                    } catch (error) {
                        console.error('Error fetching data for edit:', error);
                        showAlert('danger', 'Terjadi kesalahan saat mengambil data.');
                    }
                }

                // Preview button handler
                if (event.target.classList.contains('btn-preview')) {
                    const idAcara = event.target.dataset.id_acara; // Mengubah dari data-id menjadi data-id_acara
                    try {
                        const response = await fetch(`/api/acaraberita/${idAcara}`); // Mengubah parameter ke idAcara
                        const result = await response.json();

                        if (result.status === 'success' && result.data) {
                            const data = result.data;
                            previewIdAcara.textContent = data.id_acara || '-'; // Mengubah dari data.id menjadi data.id_acara
                            previewIdRehabilitasi.textContent = data.id_rehabilitasi || '-';
                            previewNamaPemegang.textContent = data.nama_pemegang || '-';
                            previewLokasiStatus.textContent = 'Disetujui';
                            
                            previewNomorSuratPermohonan.textContent = data.nomor_surat_permohonan || '-';
                            previewTanggalSuratPermohonan.textContent = data.tanggal_surat_permohonan || '-';
                            previewFileSuratPermohonan.innerHTML = data.file_surat_permohonan ? `<a href="/uploads/${data.file_surat_permohonan}" target="_blank">${data.file_surat_permohonan}</a>` : '-';
                            previewNomorBeritaAcara.textContent = data.nomor_berita_acara || '-';
                            previewTanggalBeritaAcara.textContent = data.tanggal_berita_acara || '-';
                            previewFileBeritaAcara.innerHTML = data.file_berita_acara ? `<a href="/uploads/${data.file_berita_acara}" target="_blank">${data.file_berita_acara}</a>` : '-';
                            previewTahunPengesahan.textContent = data.tahun_pengesahan || '-';
                            previewFileRancanganKegiatan.innerHTML = data.file_rancangan_kegiatan ? `<a href="/uploads/${data.file_rancangan_kegiatan}" target="_blank">${data.file_rancangan_kegiatan}</a>` : '-';
                            previewFilePeta.innerHTML = data.file_peta ? `<a href="/uploads/${data.file_peta}" target="_blank">${data.file_peta}</a>` : '-';
                            previewStatus.textContent = ucfirst(data.status || '-');
                            previewCatatan.textContent = data.catatan || '-';

                            previewDataModal.show();
                        } else {
                            showAlert('danger', result.message || 'Gagal mengambil data untuk preview.');
                        }
                    } catch (error) {
                        console.error('Error fetching data for preview:', error);
                        showAlert('danger', 'Terjadi kesalahan saat mengambil data.');
                    }
                }
            });
            

            formAcaraBerita.addEventListener('submit', async function (event) {
                event.preventDefault();

                const idAcara = inputIdAcara.value; // Mengubah dari inputId menjadi inputIdAcara
                const url = idAcara ? `/acaraberita/update/${idAcara}` : '/acaraberita/simpan'; // Mengubah parameter ke idAcara
                const method = 'POST'; // Always POST for form submission with files

                const formData = new FormData(formAcaraBerita);

                // Tambahkan 'status' ke formData secara manual jika elemen inputStatus tidak ada (pengguna non-admin)
                // Pastikan variabel inputStatus benar-benar undefined atau null jika tidak dirender
                if (!inputStatus) {
                    formData.append('status', 'diproses'); // Set default status 'diproses' untuk pengguna biasa
                }
                
                try {
                    const response = await fetch(url, {
                        method: method,
                        body: formData,
                    });
                    const result = await response.json();

                    if (result.status === 'success') {
                        showAlert('success', result.message);
                        if (idAcara) {
                            // Update existing row in table
                            const row = dataTabel.querySelector(`tr[data-id_acara="${idAcara}"]`); // Mengubah dari data-id menjadi data-id_acara
                            if (row) {
                                // Update data-row attribute for future edits/previews
                                row.dataset.row = JSON.stringify(result.data);
                                // Re-render the specific cells based on the requested display
                                row.cells[0].textContent = result.data.id_rehabilitasi;
                                row.cells[1].textContent = result.data.nama_pemegang || result.data.nama_lokasi || '-'; // Display nama_pemegang
                                row.cells[2].textContent = result.data.status;
                            }
                        } else {
                            // Add new row to table
                            if (noDataRow) {
                                noDataRow.remove(); // Remove "No Data" row if it exists
                            }
                            addRowToTable(result.data); // result.data should contain the new row
                        }
                        formModal.hide(); // Hide modal on success
                    } else {
                        // Handle validation errors from the backend
                        if (result.errors) {
                            let errorMessage = '<ul>';
                            for (const [key, value] of Object.entries(result.errors)) {
                                errorMessage += `<li>${ucfirst(key.replace(/_/g, ' '))}: ${value}</li>`;
                            }
                            errorMessage += '</ul>';
                            showAlert('danger', errorMessage);
                        } else {
                            showAlert('danger', result.message || 'Terjadi kesalahan.');
                        }
                    }
                } catch (error) {
                    console.error('Error submitting form:', error);
                    showAlert('danger', 'Terjadi kesalahan saat mengirim data. Silakan coba lagi.');
                }
            });

            function addRowToTable(data) {
                const newRow = dataTabel.insertRow();
                newRow.dataset.id_acara = data.id_acara; // Mengubah dari data.id menjadi data.id_acara
                newRow.dataset.row = JSON.stringify(data);

                // Assuming data will contain 'nama_pemegang' from the backend join
                newRow.innerHTML = `
                    <td>${data.id_rehabilitasi}</td>
                    <td>${data.nama_pemegang || data.nama_lokasi || '-'}</td>
                    <td>${data.status}</td>
                    <td>
                        <button class="btn btn-outline-success btn-sm me-2 btn-preview" data-id_acara="${data.id_acara}"><i class="fas fa-eye"></i> Preview</button>
                        <?php if (session()->get('role') == 'admin'): ?>
                            <button class="btn btn-outline-success btn-sm me-2 btn-admin-edit" data-id_acara="${data.id_acara}"><i class="fas fa-user-shield"></i> Verifikasi</button>
                        <?php elseif (isset($row['status']) && $row['status'] === 'ditolak'): ?>
                            <button class="btn btn-outline-success btn-sm me-2 btn-edit" data-id_acara="${data.id_acara}"><i class="fas fa-edit"></i> Revisi Data</button>
                        <?php endif; ?>
                    </td>
                `;
            }

            function showAlert(type, message) {
                const alertContainer = document.querySelector('.alert-container');
                const alertHtml = `
                    <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                        ${message}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                `;
                alertContainer.insertAdjacentHTML('beforeend', alertHtml);

                // Auto-hide alert after 5 seconds
                setTimeout(() => {
                    const alertElement = alertContainer.lastElementChild;
                    if (alertElement) {
                        const bsAlert = new bootstrap.Alert(alertElement);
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