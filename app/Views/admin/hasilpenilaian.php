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

        .main-content {
            flex: 1;
            background: linear-gradient(to bottom right, #eaf1ed, #a4c3b2);
            padding: 40px 60px;
            overflow-y: auto;
        }

        h1 {
            display: none;
        }

        .main-content .btn-success {
            margin-top: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            box-shadow: 0 6px 20px rgba(0,0,0,0.15);
            background: white;
            border-radius: 15px;
            overflow: hidden;
            margin-top: 20px;
        }
        thead tr {
            background-color: #4a7c5c;
            color: white;
            text-align: left;
            font-weight: 600;
        }
        th, td {
            padding: 16px 25px;
            border-bottom: 1px solid #e9e9e9;
        }
        tbody tr:last-child td {
            border-bottom: none;
        }
        tbody tr:hover {
            background-color: #f2f8f5;
        }

        .btn-success {
            background-color: #6b9b78;
            border-color: #6b9b78;
            font-weight: 500;
            border-radius: 10px;
            padding: 10px 20px;
            transition: background-color 0.3s, border-color 0.3s, transform 0.2s, box-shadow 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .btn-success:hover {
            background-color: #588b65;
            border-color: #588b65;
            transform: translateY(-3px);
            box-shadow: 0 6px 12px rgba(0,0,0,0.2);
        }
        .btn-outline-success {
            color: #6b9b78;
            border-color: #6b9b78;
            border-radius: 8px;
            padding: 8px 15px;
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

        .alert-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1050;
            width: 350px;
        }
        .alert {
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.15);
            padding: 15px 20px;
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
            font-size: 0.9rem;
        }

        .modal-content {
            border-radius: 15px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.3);
        }
        .modal-header {
            background-color: #6b9b78;
            color: white;
            border-top-left-radius: 15px;
            border-top-right-radius: 15px;
            padding: 20px;
            border-bottom: none;
        }
        .modal-title {
            font-weight: 600;
            font-size: 1.5rem;
        }
        .modal-body {
            padding: 30px;
        }
        .modal-footer {
            border-bottom-left-radius: 15px;
            border-bottom-right-radius: 15px;
            padding: 20px 30px;
            border-top: none;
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
            background-color: #9e9e9e;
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

        .preview-field {
            margin-bottom: 1rem;
        }
        .preview-field-label {
            font-weight: 500;
            color: #4a4a4a;
            margin-bottom: 0.5rem;
            display: block;
        }
        .preview-field-value {
            border: 1px solid #ced4da;
            border-radius: 0.25rem;
            padding: 0.5rem 0.75rem;
            background-color: #f8f9fa;
            min-height: 38px;
            display: block;
            word-wrap: break-word;
        }
        .preview-field-value a {
            color: #0d6efd;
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

    <?= $this->include('partials/sidebar_admin') ?>

    <div class="main-content">
        <table>
            <thead>
                <tr>
                    <th>ID Rehabilitasi</th>
                    <th>Nama Pemegang</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
           <tbody id="dataTabelPenilaian">
    <?php if (!empty($submissions)): ?>
        <?php foreach ($submissions as $row): ?>
            <tr data-id="<?= esc($row['id_penilaian']) ?>" data-row='<?= esc(json_encode($row), 'attr') ?>'>
                <td><?= esc($row['id_rehabilitasi']) ?></td>
                <td><?= esc($row['nama_pemegang']) ?></td>
                <td><?= esc(ucfirst($row['status'])) ?></td>
                <td>
                    <button class="btn btn-outline-success btn-sm me-2 btn-preview-penilaian"><i class="fas fa-eye"></i> Preview</button>
                    <?php if (session()->get('status_user') === 'admin' && strtolower($row['status']) === 'diproses'): ?>
                                <button class="btn btn-outline-success btn-sm me-2 btn-process-submission" data-id="<?= esc($row['id_penilaian']) ?>"><i class="fas fa-user-shield"></i> Verifikasi</button>
                        </button>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr id="noDataRowPenilaian">
            <td colspan="4" class="text-center py-4">Belum ada data penilaian.</td>
        </tr>
    <?php endif; ?>
</tbody>

        </table>

    </div>

    <div class="modal fade" id="formModalPenilaian" tabindex="-1" aria-labelledby="formModalPenilaianLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form id="formPenilaian" method="post" enctype="multipart/form-data">
                    <div class="modal-header">
                        <h5 class="modal-title" id="formModalPenilaianLabel">Form Data Penilaian</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="id_penilaian" id="inputIdPenilaian" />
                        <input type="hidden" name="user_id" id="inputUserIdPenilaian" value="<?= session()->get('id') ?>" />
                        
                        <div class="mb-3">
                            <label for="id_rehabilitasi_penilaian" class="form-label">ID Rehabilitasi (Pemeliharaan P2)</label>
                            <select class="form-control" id="id_rehabilitasi_penilaian" name="id_rehabilitasi" required>
                                <option value="">-- Pilih Data --</option>
                                <?php foreach ($pemeliharaan2ApprovedList as $pemeliharaan): ?>
                                    <option value="<?= esc($pemeliharaan['id_rehabilitasi']) ?>">
                                        <?= esc($pemeliharaan['nama_pemegang']) . ' - ' . esc($pemeliharaan['id_rehabilitasi']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <small class="form-text text-muted">Pilih data pemeliharaan P2 yang sudah lengkap.</small>
                        </div>

                        <hr class="my-4">
                        <h5 class="modal-title preview-section-title">Data Penilaian</h5>

                       
                        <div class="mb-3">
                            <label for="nomor_sk_tim_penilai" class="form-label">No. SK Tim Penilai</label>
                            <input type="text" id="nomor_sk_tim_penilai" name="nomor_sk_tim_penilai" class="form-control" placeholder="Contoh: SK.123/MENLHK/2024" />
                        </div>
                        <div class="mb-3">
                            <label for="tanggal_sk_tim_penilai" class="form-label">Tgl. SK Tim Penilai</label>
                            <input type="date" id="tanggal_sk_tim_penilai" name="tanggal_sk_tim_penilai" class="form-control" />
                        </div>
                        <div class="mb-3">
                            <label for="file_sk_tim_penilai" class="form-label">File SK Tim Penilai (PDF)</label>
                            <input type="file" id="file_sk_tim_penilai" name="file_sk_tim_penilai" accept=".pdf" class="form-control" />
                            <small id="currentFileSKTimPenilai" class="form-text text-muted mt-2 d-block"></small>
                        </div>
                        <div class="mb-3">
                            <label for="nomor_ba_hasil_penilaian" class="form-label">No. BA Hasil Penilaian</label>
                            <input type="text" id="nomor_ba_hasil_penilaian" name="nomor_ba_hasil_penilaian" class="form-control" placeholder="Contoh: BA.456/HASIL/2024" />
                        </div>
                        <div class="mb-3">
                            <label for="tanggal_ba_hasil_penilaian" class="form-label">Tgl. BA Hasil Penilaian</label>
                            <input type="date" id="tanggal_ba_hasil_penilaian" name="tanggal_ba_hasil_penilaian" class="form-control" />
                        </div>
                        <div class="mb-3">
                            <label for="file_ba_hasil_penilaian" class="form-label">File BA Hasil Penilaian (PDF)</label>
                            <input type="file" id="file_ba_hasil_penilaian" name="file_ba_hasil_penilaian" accept=".pdf" class="form-control" />
                            <small id="currentFileBAHasilPenilaian" class="form-text text-muted mt-2 d-block"></small>
                        </div>
                        <div class="mb-3">
                            <label for="nomor_ba_serah_terima" class="form-label">No. BA Serah Terima</label>
                            <input type="text" id="nomor_ba_serah_terima" name="nomor_ba_serah_terima" class="form-control" placeholder="Contoh: BA.789/ST/2024" />
                        </div>
                        <div class="mb-3">
                            <label for="tanggal_ba_serah_terima" class="form-label">Tgl. BA Serah Terima</label>
                            <input type="date" id="tanggal_ba_serah_terima" name="tanggal_ba_serah_terima" class="form-control" />
                        </div>
                        <div class="mb-3">
                            <label for="file_ba_serah_terima" class="form-label">File BA Serah Terima (PDF)</label>
                            <input type="file" id="file_ba_serah_terima" name="file_ba_serah_terima" accept=".pdf" class="form-control" />
                            <small id="currentFileBASerahTerima" class="form-text text-muted mt-2 d-block"></small>
                        </div>
                        <div class="mb-3">
                            <label for="peta_hasil_penilaian_tanaman_pdf" class="form-label">Peta Hasil Penilaian Tanaman (PDF)</label>
                            <input type="file" id="peta_hasil_penilaian_tanaman_pdf" name="peta_hasil_penilaian_tanaman_pdf" accept=".pdf" class="form-control" />
                            <small id="currentPetaPDF" class="form-text text-muted mt-2 d-block"></small>
                        </div>
                        <div class="mb-3">
                            <label for="peta_hasil_penilaian_tanaman_shp" class="form-label">Peta Hasil Penilaian Tanaman (SHP)</label>
                            <input type="file" id="peta_hasil_penilaian_tanaman_shp" name="peta_hasil_penilaian_tanaman_shp" accept=".shp,.shx,.dbf,.prj" multiple class="form-control" />
                            <small class="form-text text-muted">Unggah semua file SHP (shp, shx, dbf, prj) secara bersamaan.</small>
                            <small id="currentPetaSHP" class="form-text text-muted mt-2 d-block"></small>
                        </div>
                        <div class="mb-3" id="statusPenilaianContainer">
                            <label for="status_penilaian" class="form-label">Status</label>
                            <select id="status_penilaian" name="status" class="form-control">
                                <option value="diproses">Diproses</option>
                                <option value="penanaman berhasil">Penanaman Berhasil</option>
                                <option value="penanaman gagal">Penanaman Gagal</option>
                            </select>
                        </div>
                        <div class="mb-3" id="catatanContainerPenilaian">
                            <label for="catatan_penilaian" class="form-label">Catatan</label>
                            <textarea id="catatan_penilaian" name="catatan" class="form-control" rows="3" placeholder="Tambahkan catatan jika status ditolak"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-primary" id="btnSimpanPenilaian">Simpan Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

   <div class="modal fade" id="previewModal" tabindex="-1" role="dialog" aria-labelledby="previewModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="previewModalLabel">Detail Data Penilaian</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="previewModalPenilaianBody">
                    <div class="row">
                        <div class="col-md-6 preview-field">
                            <span class="preview-field-label">ID Rehabilitasi:</span>
                            <span class="preview-field-value" id="preview_id_rehabilitasi"></span>
                        </div>
                        <div class="col-md-6 preview-field">
                            <span class="preview-field-label">Nama Pemegang:</span>
                            <span class="preview-field-value" id="preview_nama_pemegang"></span>
                        </div>
                    </div>

                    <hr class="my-4">
                    <h5 class="preview-section-title">Detail Pemeliharaan P2 - Blok 1</h5>
                    <div class="row">
                        <div class="col-md-6 preview-field">
                            <span class="preview-field-label">Tahun Pelaksanaan:</span>
                            <span class="preview-field-value" id="preview_blok1_tahun_pelaksanaan_p2"></span>
                        </div>
                        <div class="col-md-6 preview-field">
                            <span class="preview-field-label">Luas (ha):</span>
                            <span class="preview-field-value" id="preview_blok1_luas_ha_p2"></span>
                        </div>
                        <div class="col-md-6 preview-field">
                            <span class="preview-field-label">Link Foto Geotagging:</span>
                            <span class="preview-field-value" id="preview_blok1_link_foto_geotagging_p2"></span>
                        </div>
                        <div class="col-md-6 preview-field">
                            <span class="preview-field-label">Jumlah Monitoring:</span>
                            <span class="preview-field-value" id="preview_blok1_jumlah_monitoring_p2"></span>
                        </div>
                        <div class="col-md-6 preview-field">
                            <span class="preview-field-label">No. Surat Permohonan Monitoring:</span>
                            <span class="preview-field-value" id="preview_blok1_no_surat_permohonan_monitoring_p2"></span>
                        </div>
                        <div class="col-md-6 preview-field">
                            <span class="preview-field-label">Tgl. Surat Permohonan Monitoring:</span>
                            <span class="preview-field-value" id="preview_blok1_tgl_surat_permohonan_monitoring_p2"></span>
                        </div>
                        <div class="col-md-6 preview-field">
                            <span class="preview-field-label">File Surat Permohonan Monitoring:</span>
                            <span class="preview-field-value" id="preview_blok1_file_surat_permohonan_monitoring_p2"></span>
                        </div>
                        <div class="col-md-6 preview-field">
                            <span class="preview-field-label">No. BA Monitoring:</span>
                            <span class="preview-field-value" id="preview_blok1_no_ba_monitoring_p2"></span>
                        </div>
                        <div class="col-md-6 preview-field">
                            <span class="preview-field-label">Tgl. BA Monitoring:</span>
                            <span class="preview-field-value" id="preview_blok1_tgl_ba_monitoring_p2"></span>
                        </div>
                        <div class="col-md-6 preview-field">
                            <span class="preview-field-label">File BA Monitoring:</span>
                            <span class="preview-field-value" id="preview_blok1_file_ba_monitoring_p2"></span>
                        </div>
                    </div>

                    <hr class="my-4">
                    <h5 class="preview-section-title">Detail Pemeliharaan P2 - Blok 2</h5>
                    <div class="row">
                        <div class="col-md-6 preview-field">
                            <span class="preview-field-label">Tahun Pelaksanaan:</span>
                            <span class="preview-field-value" id="preview_blok2_tahun_pelaksanaan_p2"></span>
                        </div>
                        <div class="col-md-6 preview-field">
                            <span class="preview-field-label">Luas (ha):</span>
                            <span class="preview-field-value" id="preview_blok2_luas_ha_p2"></span>
                        </div>
                        <div class="col-md-6 preview-field">
                            <span class="preview-field-label">Link Foto Geotagging:</span>
                            <span class="preview-field-value" id="preview_blok2_link_foto_geotagging_p2"></span>
                        </div>
                        <div class="col-md-6 preview-field">
                            <span class="preview-field-label">Jumlah Monitoring:</span>
                            <span class="preview-field-value" id="preview_blok2_jumlah_monitoring_p2"></span>
                        </div>
                        <div class="col-md-6 preview-field">
                            <span class="preview-field-label">No. Surat Permohonan Monitoring:</span>
                            <span class="preview-field-value" id="preview_blok2_no_surat_permohonan_monitoring_p2"></span>
                        </div>
                        <div class="col-md-6 preview-field">
                            <span class="preview-field-label">Tgl. Surat Permohonan Monitoring:</span>
                            <span class="preview-field-value" id="preview_blok2_tgl_surat_permohonan_monitoring_p2"></span>
                        </div>
                        <div class="col-md-6 preview-field">
                            <span class="preview-field-label">File Surat Permohonan Monitoring:</span>
                            <span class="preview-field-value" id="preview_blok2_file_surat_permohonan_monitoring_p2"></span>
                        </div>
                        <div class="col-md-6 preview-field">
                            <span class="preview-field-label">No. BA Monitoring:</span>
                            <span class="preview-field-value" id="preview_blok2_no_ba_monitoring_p2"></span>
                        </div>
                        <div class="col-md-6 preview-field">
                            <span class="preview-field-label">Tgl. BA Monitoring:</span>
                            <span class="preview-field-value" id="preview_blok2_tgl_ba_monitoring_p2"></span>
                        </div>
                        <div class="col-md-6 preview-field">
                            <span class="preview-field-label">File BA Monitoring:</span>
                            <span class="preview-field-value" id="preview_blok2_file_ba_monitoring_p2"></span>
                        </div>
                    </div>

                    <hr class="my-4">
                    <h5 class="preview-section-title">Detail Pemeliharaan P2 - Blok 3</h5>
                    <div class="row">
                        <div class="col-md-6 preview-field">
                            <span class="preview-field-label">Tahun Pelaksanaan:</span>
                            <span class="preview-field-value" id="preview_blok3_tahun_pelaksanaan_p2"></span>
                        </div>
                        <div class="col-md-6 preview-field">
                            <span class="preview-field-label">Luas (ha):</span>
                            <span class="preview-field-value" id="preview_blok3_luas_ha_p2"></span>
                        </div>
                        <div class="col-md-6 preview-field">
                            <span class="preview-field-label">Link Foto Geotagging:</span>
                            <span class="preview-field-value" id="preview_blok3_link_foto_geotagging_p2"></span>
                        </div>
                        <div class="col-md-6 preview-field">
                            <span class="preview-field-label">Jumlah Monitoring:</span>
                            <span class="preview-field-value" id="preview_blok3_jumlah_monitoring_p2"></span>
                        </div>
                        <div class="col-md-6 preview-field">
                            <span class="preview-field-label">No. Surat Permohonan Monitoring:</span>
                            <span class="preview-field-value" id="preview_blok3_no_surat_permohonan_monitoring_p2"></span>
                        </div>
                        <div class="col-md-6 preview-field">
                            <span class="preview-field-label">Tgl. Surat Permohonan Monitoring:</span>
                            <span class="preview-field-value" id="preview_blok3_tgl_surat_permohonan_monitoring_p2"></span>
                        </div>
                        <div class="col-md-6 preview-field">
                            <span class="preview-field-label">File Surat Permohonan Monitoring:</span>
                            <span class="preview-field-value" id="preview_blok3_file_surat_permohonan_monitoring_p2"></span>
                        </div>
                        <div class="col-md-6 preview-field">
                            <span class="preview-field-label">No. BA Monitoring:</span>
                            <span class="preview-field-value" id="preview_blok3_no_ba_monitoring_p2"></span>
                        </div>
                        <div class="col-md-6 preview-field">
                            <span class="preview-field-label">Tgl. BA Monitoring:</span>
                            <span class="preview-field-value" id="preview_blok3_tgl_ba_monitoring_p2"></span>
                        </div>
                        <div class="col-md-6 preview-field">
                            <span class="preview-field-label">File BA Monitoring:</span>
                            <span class="preview-field-value" id="preview_blok3_file_ba_monitoring_p2"></span>
                        </div>
                    </div>

                    <hr class="my-4">
                    <h5 class="preview-section-title">Detail Penilaian</h5>
                    <div class="row">
                        <div class="col-md-6 preview-field">
                            <span class="preview-field-label">No. Surat Permohonan Penilaian:</span>
                            <span class="preview-field-value" id="preview_no_surat_permohonan_penilaian"></span>
                        </div>
                        <div class="col-md-6 preview-field">
                            <span class="preview-field-label">Tgl. Surat Permohonan Penilaian:</span>
                            <span class="preview-field-value" id="preview_tgl_surat_permohonan_penilaian"></span>
                        </div>
                        <div class="col-md-6 preview-field">
                            <span class="preview-field-label">File Surat Permohonan Penilaian:</span>
                            <span class="preview-field-value" id="preview_file_surat_permohonan_penilaian"></span>
                        </div>
                        <div class="col-md-6 preview-field">
                            <span class="preview-field-label">No. SK Tim Penilai:</span>
                            <span class="preview-field-value" id="preview_no_sk_tim_penilai"></span>
                        </div>
                        <div class="col-md-6 preview-field">
                            <span class="preview-field-label">Tgl. SK Tim Penilai:</span>
                            <span class="preview-field-value" id="preview_tgl_sk_tim_penilai"></span>
                        </div>
                        <div class="col-md-6 preview-field">
                            <span class="preview-field-label">File SK Tim Penilai:</span>
                            <span class="preview-field-value" id="preview_file_sk_tim_penilai"></span>
                        </div>
                        <div class="col-md-6 preview-field">
                            <span class="preview-field-label">No. BA Hasil Penilaian:</span>
                            <span class="preview-field-value" id="preview_no_ba_hasil_penilaian"></span>
                        </div>
                        <div class="col-md-6 preview-field">
                            <span class="preview-field-label">Tgl. BA Hasil Penilaian:</span>
                            <span class="preview-field-value" id="preview_tgl_ba_hasil_penilaian"></span>
                        </div>
                        <div class="col-md-6 preview-field">
                            <span class="preview-field-label">File BA Hasil Penilaian:</span>
                            <span class="preview-field-value" id="preview_file_ba_hasil_penilaian"></span>
                        </div>
                        <div class="col-md-6 preview-field">
                            <span class="preview-field-label">No. BA Serah Terima:</span>
                            <span class="preview-field-value" id="preview_no_ba_serah_terima"></span>
                        </div>
                        <div class="col-md-6 preview-field">
                            <span class="preview-field-label">Tgl. BA Serah Terima:</span>
                            <span class="preview-field-value" id="preview_tgl_ba_serah_terima"></span>
                        </div>
                        <div class="col-md-6 preview-field">
                            <span class="preview-field-label">File BA Serah Terima:</span>
                            <span class="preview-field-value" id="preview_file_ba_serah_terima"></span>
                        </div>
                        <div class="col-md-6 preview-field">
                            <span class="preview-field-label">Link Foto Geotagging Tanaman:</span>
                            <span class="preview-field-value" id="preview_link_foto_geotagging_tanaman"></span>
                        </div>
                        <div class="col-md-6 preview-field">
                            <span class="preview-field-label">Peta Hasil Penilaian (.pdf):</span>
                            <span class="preview-field-value" id="preview_peta_hasil_penilaian_tanaman_pdf"></span>
                        </div>
                        <div class="col-md-6 preview-field">
                            <span class="preview-field-label">Peta Hasil Penilaian (.shp):</span>
                            <span class="preview-field-value" id="preview_peta_hasil_penilaian_tanaman_shp"></span>
                        </div>
                        <div class="col-md-6 preview-field">
                            <span class="preview-field-label">Status:</span>
                            <span class="preview-field-value" id="preview_status"></span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="verifikasiModal" tabindex="-1" role="dialog" aria-labelledby="verifikasiModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form id="verifikasiForm" action="" method="POST">
                    <div class="modal-header">
                        <h5 class="modal-title" id="verifikasiModalLabel">Verifikasi Data Penilaian</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <p>Apakah Anda yakin ingin memverifikasi data penilaian ini?</p>
                        <div class="form-group">
                            <label for="status">Pilih Status:</label>
                            <select class="form-control" id="status" name="status" required>
                                <option value="penanaman berhasil">Penanaman Berhasil</option>
                                <option value="ditolak">Ditolak</option>
                            </select>
                        </div>
                        <div class="form-group mt-3" id="catatanDiv">
                            <label for="catatan">Catatan (jika ditolak):</label>
                            <textarea class="form-control" id="catatan" name="catatan" rows="3" placeholder="Masukkan catatan penolakan jika diperlukan"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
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
        const BASE_URL = '<?= base_url() ?>';
        const formModalPenilaian = new bootstrap.Modal(document.getElementById('formModalPenilaian'));
        const previewModalPenilaian = new bootstrap.Modal(document.getElementById('previewModal'));

        const formPenilaian = document.getElementById('formPenilaian');
        const dataTabelPenilaian = document.getElementById('dataTabelPenilaian');
        const noDataRowPenilaian = document.getElementById('noDataRowPenilaian');
        const statusPenilaianDropdown = document.getElementById('status_penilaian');
        const catatanContainerPenilaian = document.getElementById('catatanContainerPenilaian');
        const statusPenilaianContainer = document.getElementById('statusPenilaianContainer');

        if (statusPenilaianDropdown.value !== 'ditolak' && statusPenilaianDropdown.value !== 'penanaman gagal') {
            catatanContainerPenilaian.style.display = 'none';
        }

        statusPenilaianDropdown.addEventListener('change', function() {
            if (this.value === 'ditolak' || this.value === 'penanaman gagal') {
                catatanContainerPenilaian.style.display = 'block';
            } else {
                catatanContainerPenilaian.style.display = 'none';
            }
        });

        function showAlert(type, message) {
            const alertContainer = $('.alert-container');
            const alertHtml = `
                <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                    ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            `;
            alertContainer.append(alertHtml);
            setTimeout(() => {
                alertContainer.find(`.alert-${type}`).alert('close');
            }, 5000);
        }

        function clearFormPenilaian() {
            formPenilaian.reset();
            document.getElementById('inputIdPenilaian').value = '';
            document.getElementById('formModalPenilaianLabel').innerText = 'Tambah Data Penilaian Baru';
            $('#currentFileSuratPermohonanPenilaian').html('');
            $('#currentFileSKTimPenilai').html('');
            $('#currentFileBAHasilPenilaian').html('');
            $('#currentFileBASerahTerima').html('');
            $('#currentPetaPDF').html('');
            $('#currentPetaSHP').html('');
            statusPenilaianDropdown.value = 'diproses'; 
            catatanContainerPenilaian.style.display = 'none'; 
            statusPenilaianContainer.style.display = 'block';
            
            formPenilaian.querySelectorAll('input, select, textarea, button[type="submit"]').forEach(element => {
                element.removeAttribute('disabled');
            });
            document.getElementById('btnSimpanPenilaian').style.display = 'block';
        }
        
        function populateFormPenilaian(data) {
            $('#inputIdPenilaian').val(data.id_penilaian);
            $('#id_rehabilitasi_penilaian').val(data.id_rehabilitasi);
            $('#nomor_surat_permohonan_penilaian').val(data.nomor_surat_permohonan_penilaian);
            $('#tanggal_surat_permohonan_penilaian').val(data.tanggal_surat_permohonan_penilaian);
            if (data.file_surat_permohonan_penilaian) {
                $('#currentFileSuratPermohonanPenilaian').html(`File saat ini: <a href="${BASE_URL}/uploads/penilaian/${data.file_surat_permohonan_penilaian}" target="_blank">${data.file_surat_permohonan_penilaian}</a>`);
            }
            $('#link_foto_geotagging_tanaman').val(data.link_foto_geotagging_tanaman);
            $('#nomor_sk_tim_penilai').val(data.nomor_sk_tim_penilai);
            $('#tanggal_sk_tim_penilai').val(data.tanggal_sk_tim_penilai);
            if (data.file_sk_tim_penilai) {
                $('#currentFileSKTimPenilai').html(`File saat ini: <a href="${BASE_URL}/uploads/penilaian/${data.file_sk_tim_penilai}" target="_blank">${data.file_sk_tim_penilai}</a>`);
            }
            $('#nomor_ba_hasil_penilaian').val(data.nomor_ba_hasil_penilaian);
            $('#tanggal_ba_hasil_penilaian').val(data.tanggal_ba_hasil_penilaian);
            if (data.file_ba_hasil_penilaian) {
                $('#currentFileBAHasilPenilaian').html(`File saat ini: <a href="${BASE_URL}/uploads/penilaian/${data.file_ba_hasil_penilaian}" target="_blank">${data.file_ba_hasil_penilaian}</a>`);
            }
            $('#nomor_ba_serah_terima').val(data.nomor_ba_serah_terima);
            $('#tanggal_ba_serah_terima').val(data.tanggal_ba_serah_terima);
            if (data.file_ba_serah_terima) {
                $('#currentFileBASerahTerima').html(`File saat ini: <a href="${BASE_URL}/uploads/penilaian/${data.file_ba_serah_terima}" target="_blank">${data.file_ba_serah_terima}</a>`);
            }
            if (data.peta_hasil_penilaian_tanaman_pdf) {
                $('#currentPetaPDF').html(`Peta PDF saat ini: <a href="${BASE_URL}/uploads/penilaian/${data.peta_hasil_penilaian_tanaman_pdf}" target="_blank">${data.peta_hasil_penilaian_tanaman_pdf}</a>`);
            }
            if (data.peta_hasil_penilaian_tanaman_shp) {
                $('#currentPetaSHP').html(`Peta SHP saat ini: ${displayFiles(data.peta_hasil_penilaian_tanaman_shp)}`);
            }
            $('#status_penilaian').val(data.status);
            $('#catatan_penilaian').val(data.catatan);

            if (data.status === 'ditolak' || data.status === 'penanaman gagal') {
                catatanContainerPenilaian.style.display = 'block';
            } else {
                catatanContainerPenilaian.style.display = 'none';
            }
        }
        
        $(document).on('click', '.btn-process-submission', function() {
            const id = $(this).data('id');
            
            previewModalPenilaian.hide();

            $.ajax({
                url: `${BASE_URL}admin/getPenilaianById/${id}`, 
                type: 'GET',
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        const data = response.data;
                        
                        clearFormPenilaian();
                        document.getElementById('formModalPenilaianLabel').innerText = 'Verifikasi Data Penilaian';
                        populateFormPenilaian(data);

                        formModalPenilaian.show();
                        statusPenilaianContainer.style.display = 'block';
                    } else {
                        Swal.fire('Gagal!', response.message, 'error');
                    }
                },
                error: function(xhr) {
                    Swal.fire('Error!', 'Terjadi kesalahan saat mengambil data untuk verifikasi.', 'error');
                    console.error('AJAX Error:', xhr.status, xhr.responseText);
                }
            });
        });

        $(document).on('click', '.btn-edit-penilaian', function() {
            const id = $(this).closest('tr').data('id');
            previewModalPenilaian.hide();
            $.ajax({
                url: `${BASE_URL}admin/getPenilaianById/${id}`, 
                type: 'GET',
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        const data = response.data;
                        clearFormPenilaian();
                        document.getElementById('formModalPenilaianLabel').innerText = 'Edit Data Penilaian';
                        populateFormPenilaian(data);
                        formModalPenilaian.show();
                        statusPenilaianContainer.style.display = 'block';
                    } else {
                        showAlert('danger', response.message);
                    }
                },
                error: function() {
                    showAlert('danger', 'Terjadi kesalahan saat mengambil data penilaian untuk diedit.');
                }
            });
        });

        $('#formPenilaian').submit(function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            var id_penilaian = $('#inputIdPenilaian').val();
            var url = id_penilaian ? `${BASE_URL}admin/verifikasiPenilaian/${id_penilaian}` : `${BASE_URL}admin/simpanDataPenilaian`;

            $.ajax({
                url: url,
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                dataType: "json",
                success: function(response) {
                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: response.message,
                            showConfirmButton: false,
                            timer: 1500
                        }).then(() => {
                            formModalPenilaian.hide();
                            location.reload(); 
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal!',
                            text: response.message + (response.errors ? '<br>' + Object.values(response.errors).join('<br>') : ''),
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

        function displayFiles(files) {
            if (!files) return '-';
            let html = '';
            try {
                const fileArray = JSON.parse(files);
                if (Array.isArray(fileArray) && fileArray.length > 0) {
                    fileArray.forEach(file => {
                        html += `<a href="${BASE_URL}/uploads/penilaian/${file}" target="_blank" class="d-block">${file}</a>`;
                    });
                } else {
                    html = '-';
                }
            } catch (e) {
                html = `<a href="${BASE_URL}/uploads/penilaian/${files}" target="_blank" class="d-block">${files}</a>`;
            }
            return html;
        }

       // Menangani klik pada tombol preview
        $(document).on('click', '.btn-preview-penilaian', function() {
            const idPenilaian = $(this).closest('tr').data('id');
            console.log("Preview button clicked for ID: " + idPenilaian);

            $.ajax({
                url: `${BASE_URL}admin/getPenilaianById/${idPenilaian}`, 
                type: 'GET',
                dataType: 'json',
                success: function(response) {
                    console.log("AJAX Success:", response);
                    if (response.status === 'success') {
                        const data = response.data;
                        
                        // Mengisi data preview
                        $('#preview_id_rehabilitasi').text(data.id_rehabilitasi || '-');
                        $('#preview_nama_pemegang').text(data.nama_pemegang || '-');

                        // Data Pemeliharaan P2 - Blok 1
                        $('#preview_blok1_tahun_pelaksanaan_p2').text(data.blok1_tahun_pelaksanaan_p2 || '-');
                        $('#preview_blok1_luas_ha_p2').text(data.blok1_luas_ha_p2 || '-');
                        $('#preview_blok1_link_foto_geotagging_p2').html(data.blok1_link_foto_geotagging_p2 ? `<a href="${data.blok1_link_foto_geotagging_p2}" target="_blank">Lihat Link</a>` : '-');
                        $('#preview_blok1_jumlah_monitoring_p2').text(data.blok1_jumlah_monitoring_p2 || '-');
                        $('#preview_blok1_no_surat_permohonan_monitoring_p2').text(data.blok1_no_surat_permohonan_monitoring_p2 || '-');
                        $('#preview_blok1_tgl_surat_permohonan_monitoring_p2').text(data.blok1_tgl_surat_permohonan_monitoring_p2 || '-');
                        $('#preview_blok1_file_surat_permohonan_monitoring_p2').html(data.blok1_file_surat_permohonan_monitoring_p2 ? `<a href="${BASE_URL}/uploads/pemeliharaan2/${data.blok1_file_surat_permohonan_monitoring_p2}" target="_blank">Lihat File</a>` : '-');
                        $('#preview_blok1_no_ba_monitoring_p2').text(data.blok1_no_ba_monitoring_p2 || '-');
                        $('#preview_blok1_tgl_ba_monitoring_p2').text(data.blok1_tgl_ba_monitoring_p2 || '-');
                        $('#preview_blok1_file_ba_monitoring_p2').html(data.blok1_file_ba_monitoring_p2 ? `<a href="${BASE_URL}/uploads/pemeliharaan2/${data.blok1_file_ba_monitoring_p2}" target="_blank">Lihat File</a>` : '-');

                        // Data Pemeliharaan P2 - Blok 2
                        $('#preview_blok2_tahun_pelaksanaan_p2').text(data.blok2_tahun_pelaksanaan_p2 || '-');
                        $('#preview_blok2_luas_ha_p2').text(data.blok2_luas_ha_p2 || '-');
                        $('#preview_blok2_link_foto_geotagging_p2').html(data.blok2_link_foto_geotagging_p2 ? `<a href="${data.blok2_link_foto_geotagging_p2}" target="_blank">Lihat Link</a>` : '-');
                        $('#preview_blok2_jumlah_monitoring_p2').text(data.blok2_jumlah_monitoring_p2 || '-');
                        $('#preview_blok2_no_surat_permohonan_monitoring_p2').text(data.blok2_no_surat_permohonan_monitoring_p2 || '-');
                        $('#preview_blok2_tgl_surat_permohonan_monitoring_p2').text(data.blok2_tgl_surat_permohonan_monitoring_p2 || '-');
                        $('#preview_blok2_file_surat_permohonan_monitoring_p2').html(data.blok2_file_surat_permohonan_monitoring_p2 ? `<a href="${BASE_URL}/uploads/pemeliharaan2/${data.blok2_file_surat_permohonan_monitoring_p2}" target="_blank">Lihat File</a>` : '-');
                        $('#preview_blok2_no_ba_monitoring_p2').text(data.blok2_no_ba_monitoring_p2 || '-');
                        $('#preview_blok2_tgl_ba_monitoring_p2').text(data.blok2_tgl_ba_monitoring_p2 || '-');
                        $('#preview_blok2_file_ba_monitoring_p2').html(data.blok2_file_ba_monitoring_p2 ? `<a href="${BASE_URL}/uploads/pemeliharaan2/${data.blok2_file_ba_monitoring_p2}" target="_blank">Lihat File</a>` : '-');

                        // Data Pemeliharaan P2 - Blok 3
                        $('#preview_blok3_tahun_pelaksanaan_p2').text(data.blok3_tahun_pelaksanaan_p2 || '-');
                        $('#preview_blok3_luas_ha_p2').text(data.blok3_luas_ha_p2 || '-');
                        $('#preview_blok3_link_foto_geotagging_p2').html(data.blok3_link_foto_geotagging_p2 ? `<a href="${data.blok3_link_foto_geotagging_p2}" target="_blank">Lihat Link</a>` : '-');
                        $('#preview_blok3_jumlah_monitoring_p2').text(data.blok3_jumlah_monitoring_p2 || '-');
                        $('#preview_blok3_no_surat_permohonan_monitoring_p2').text(data.blok3_no_surat_permohonan_monitoring_p2 || '-');
                        $('#preview_blok3_tgl_surat_permohonan_monitoring_p2').text(data.blok3_tgl_surat_permohonan_monitoring_p2 || '-');
                        $('#preview_blok3_file_surat_permohonan_monitoring_p2').html(data.blok3_file_surat_permohonan_monitoring_p2 ? `<a href="${BASE_URL}/uploads/pemeliharaan2/${data.blok3_file_surat_permohonan_monitoring_p2}" target="_blank">Lihat File</a>` : '-');
                        $('#preview_blok3_no_ba_monitoring_p2').text(data.blok3_no_ba_monitoring_p2 || '-');
                        $('#preview_blok3_tgl_ba_monitoring_p2').text(data.blok3_tgl_ba_monitoring_p2 || '-');
                        $('#preview_blok3_file_ba_monitoring_p2').html(data.blok3_file_ba_monitoring_p2 ? `<a href="${BASE_URL}/uploads/pemeliharaan2/${data.blok3_file_ba_monitoring_p2}" target="_blank">Lihat File</a>` : '-');

                        // Data Penilaian
                        $('#preview_no_surat_permohonan_penilaian').text(data.nomor_surat_permohonan_penilaian || '-');
                        $('#preview_tgl_surat_permohonan_penilaian').text(data.tanggal_surat_permohonan_penilaian || '-');
                        $('#preview_file_surat_permohonan_penilaian').html(data.file_surat_permohonan_penilaian ? `<a href="${BASE_URL}/uploads/penilaian/${data.file_surat_permohonan_penilaian}" target="_blank">Lihat File</a>` : '-');
                        $('#preview_link_foto_geotagging_tanaman').html(data.link_foto_geotagging_tanaman ? `<a href="${data.link_foto_geotagging_tanaman}" target="_blank">Lihat Link</a>` : '-');
                        $('#preview_no_sk_tim_penilai').text(data.nomor_sk_tim_penilai || '-');
                        $('#preview_tgl_sk_tim_penilai').text(data.tanggal_sk_tim_penilai || '-');
                        $('#preview_file_sk_tim_penilai').html(data.file_sk_tim_penilai ? `<a href="${BASE_URL}/uploads/penilaian/${data.file_sk_tim_penilai}" target="_blank">Lihat File</a>` : '-');
                        $('#preview_no_ba_hasil_penilaian').text(data.nomor_ba_hasil_penilaian || '-');
                        $('#preview_tgl_ba_hasil_penilaian').text(data.tanggal_ba_hasil_penilaian || '-');
                        $('#preview_file_ba_hasil_penilaian').html(data.file_ba_hasil_penilaian ? `<a href="${BASE_URL}/uploads/penilaian/${data.file_ba_hasil_penilaian}" target="_blank">Lihat File</a>` : '-');
                        $('#preview_no_ba_serah_terima').text(data.nomor_ba_serah_terima || '-');
                        $('#preview_tgl_ba_serah_terima').text(data.tanggal_ba_serah_terima || '-');
                        $('#preview_file_ba_serah_terima').html(data.file_ba_serah_terima ? `<a href="${BASE_URL}/uploads/penilaian/${data.file_ba_serah_terima}" target="_blank">Lihat File</a>` : '-');
                        $('#preview_peta_hasil_penilaian_tanaman_pdf').html(data.peta_hasil_penilaian_tanaman_pdf ? `<a href="${BASE_URL}/uploads/penilaian/${data.peta_hasil_penilaian_tanaman_pdf}" target="_blank">Lihat File</a>` : '-');
                        $('#preview_peta_hasil_penilaian_tanaman_shp').html(data.peta_hasil_penilaian_tanaman_shp ? `<a href="${BASE_URL}/uploads/penilaian/${data.peta_hasil_penilaian_tanaman_shp}" target="_blank">Lihat File</a>` : '-');
                        $('#preview_status').text(data.status || '-');

                        // Tampilkan modal
                        $('#previewModal').modal('show');
                    } else {
                        alert('Data tidak ditemukan.');
                    }
                },
                error: function(xhr, status, error) {
                    console.error("AJAX Error:", status, error);
                    console.log("XHR:", xhr.responseText);
                    alert('Terjadi kesalahan saat mengambil data.');
                }
            });
        });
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
</script>
</body>
</html>