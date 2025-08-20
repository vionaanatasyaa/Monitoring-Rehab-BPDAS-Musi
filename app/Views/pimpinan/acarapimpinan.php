<?php
/**
 * Tampilan Berita Acara untuk Pimpinan/Admin
 * - Menampilkan data dengan status 'diproses', 'lengkap', 'disetujui', atau 'ditolak'.
 * - Menambahkan fungsionalitas 'Tambah Data' (untuk admin) dan 'Verifikasi' (untuk admin).
 */
?>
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

        .main-content {
            flex: 1;
            background: linear-gradient(to bottom right, #eaf1ed, #a4c3b2);
            padding: 40px 60px;
            overflow-y: auto;
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        h1 {
            font-size: 2rem;
            font-weight: 700;
            color: #2c3e50;
            margin: 0;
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
                <?php if (!empty($dataAcara)): ?>
                    <?php foreach ($dataAcara as $row): ?>
                        <tr data-id_acara="<?= esc($row['id_acara']) ?>" data-row='<?= esc(json_encode($row), 'attr') ?>'>
                            <td><?= esc($row['id_rehabilitasi']) ?></td>
                            <td><?= esc($row['nama_pemegang'] ?? $row['nama_lokasi_teks'] ?? '-') ?></td>
                            <td><?= esc($row['status']) ?></td>
                            <td>
                                <button class="btn btn-outline-success btn-sm me-2 btn-preview" data-id_acara="<?= esc($row['id_acara']) ?>"><i class="fas fa-eye"></i> Preview</button>
                                <?php if ($row['status'] === 'diproses'): ?>
                                    <button class="btn btn-outline-success btn-sm me-2 btn-verifikasi" data-id_acara="<?= esc($row['id_acara']) ?>"><i class="fas fa-check-circle"></i> Verifikasi</button>
                                <?php elseif ($row['status'] === 'belum lengkap'): ?>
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
                                    <?php if (!empty($lokasiList)): ?>
                                        <?php foreach ($lokasiList as $lokasi): ?>
                                            <option value="<?= esc($lokasi['id_rehabilitasi']) ?>">
                                                <?= esc($lokasi['id_rehabilitasi']) ?> (<?= esc($lokasi['nama_pemegang']) ?>)
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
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
                <div class="modal-body" id="previewBody">
                    </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="verifikasiModal" tabindex="-1" aria-labelledby="verifikasiModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form id="formVerifikasi" method="post" action="<?= base_url('pimpinan/verifikasi') ?>">
                    <div class="modal-header">
                        <h5 class="modal-title" id="verifikasiModalLabel">Verifikasi Berita Acara</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="id_acara" id="verifikasiIdAcara">
                        <p>ID Berita Acara: <strong id="verifikasiDisplayId"></strong></p>

                        <div class="mb-3">
                            <label for="verifikasiStatus" class="form-label">Status Verifikasi</label>
                            <select class="form-control" id="verifikasiStatus" name="status" required>
                                <option value="">Pilih Status</option>
                                <option value="lengkap">Lengkap</option>
                                <option value="belum lengkap">Belum Lengkap</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="verifikasiCatatan" class="form-label">Catatan (wajib diisi jika status 'Belum Lengkap')</label>
                            <textarea class="form-control" id="verifikasiCatatan" name="catatan" rows="3" placeholder="Masukkan catatan..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success">Simpan Verifikasi</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            function clearForm() {
                $('#formAcaraBerita')[0].reset();
                $('#inputIdAcara').val('');
                $('#divDisplayIdRehabilitasi, #divDisplayNamaPemegang').hide();
                $('#divInputIdRehabilitasi').show();
                $('small.form-text').text('');
            }

            // Tampilkan modal tambah data
            $('#btnTambahData').on('click', function() {
                clearForm();
                $('#formModalLabel').text('Tambah Berita Acara');
            });
            
            // Tampilkan modal edit data
            $(document).on('click', '.btn-edit', function() {
                clearForm();
                $('#formModalLabel').text('Revisi Data Berita Acara');
                var id = $(this).data('id_acara');
                
                $.ajax({
                    url: '<?= base_url('pimpinan/getAcaraBerita/') ?>' + id,
                    type: 'GET',
                    dataType: 'json',
                    success: function(response) {
                        if (response.error) {
                            alert(response.error);
                            return;
                        }
                        
                        var data = response;
                        $('#inputIdAcara').val(data.id_acara);
                        $('#inputNomorSuratPermohonan').val(data.nomor_surat_permohonan);
                        $('#inputTanggalSuratPermohonan').val(data.tanggal_surat_permohonan);
                        $('#inputNomorBeritaAcara').val(data.nomor_berita_acara);
                        $('#inputTanggalBeritaAcara').val(data.tanggal_berita_acara);
                        $('#inputTahunPengesahan').val(data.tahun_pengesahan);
                        
                        $('#divInputIdRehabilitasi').hide();
                        $('#displayIdRehabilitasi').text(data.id_rehabilitasi);
                        $('#displayNamaPemegang').text(data.nama_pemegang || data.nama_lokasi_teks || '-');
                        $('#divDisplayIdRehabilitasi, #divDisplayNamaPemegang').show();
                        $('#inputHiddenIdRehabilitasi').val(data.id_rehabilitasi);
                        
                        if (data.file_surat_permohonan) {
                            $('#currentFileSuratPermohonan').html('File saat ini: <a href="/uploads/' + data.file_surat_permohonan + '" target="_blank">' + data.file_surat_permohonan + '</a><input type="hidden" name="current_file_surat_permohonan" value="' + data.file_surat_permohonan + '">');
                        }
                        if (data.file_berita_acara) {
                            $('#currentFileBeritaAcara').html('File saat ini: <a href="/uploads/' + data.file_berita_acara + '" target="_blank">' + data.file_berita_acara + '</a><input type="hidden" name="current_file_berita_acara" value="' + data.file_berita_acara + '">');
                        }
                        if (data.file_rancangan_kegiatan) {
                            $('#currentFileRancanganKegiatan').html('File saat ini: <a href="/uploads/' + data.file_rancangan_kegiatan + '" target="_blank">' + data.file_rancangan_kegiatan + '</a><input type="hidden" name="current_file_rancangan_kegiatan" value="' + data.file_rancangan_kegiatan + '">');
                        }
                        if (data.file_peta) {
                            $('#currentFilePeta').html('File saat ini: <a href="/uploads/' + data.file_peta + '" target="_blank">' + data.file_peta + '</a><input type="hidden" name="current_file_peta" value="' + data.file_peta + '">');
                        }

                        $('#formModal').modal('show');
                    },
                    error: function(xhr, status, error) {
                        alert('Gagal mengambil data: ' + xhr.responseText);
                    }
                });
            });

            // Handle preview
            $(document).on('click', '.btn-preview', function() {
                var id = $(this).data('id_acara');
                $.ajax({
                    url: '<?= base_url('pimpinan/previewAcaraBerita/') ?>' + id,
                    type: 'GET',
                    success: function(response) {
                        $('#previewBody').html(response);
                        $('#previewDataModal').modal('show');
                    },
                    error: function(xhr, status, error) {
                        $('#previewBody').html('<p class="text-danger">Gagal memuat data preview: ' + error + '</p>');
                        $('#previewDataModal').modal('show');
                    }
                });
            });

            // Handle verifikasi modal
            $(document).on('click', '.btn-verifikasi', function() {
                var id = $(this).data('id_acara');
                
                $('#verifikasiIdAcara').val(id);
                $('#verifikasiDisplayId').text(id);
                $('#verifikasiModal').modal('show');
                
                $('#formVerifikasi')[0].reset();
                $('#verifikasiStatus').on('change', function() {
                    if ($(this).val() === 'belum lengkap') {
                        $('#verifikasiCatatan').prop('required', true);
                    } else {
                        $('#verifikasiCatatan').prop('required', false);
                    }
                });
            });
            
            // Submit form verifikasi
            $('#formVerifikasi').on('submit', function(e) {
                e.preventDefault();
                $.ajax({
                    url: $(this).attr('action'),
                    type: 'POST',
                    data: $(this).serialize(),
                    dataType: 'json',
                    success: function(response) {
                        if (response.status_user === 'success') {
                            alert(response.message);
                            location.reload();
                        } else {
                            alert(response.message);
                        }
                    },
                    error: function(xhr) {
                        alert('Terjadi kesalahan saat verifikasi.');
                    }
                });
            });

            // Submit form tambah/edit data
            $('#formAcaraBerita').on('submit', function(e) {
                e.preventDefault();
                var formData = new FormData(this);

                $.ajax({
                    url: '<?= base_url('pimpinan/simpanDataAcara') ?>',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            alert(response.message);
                            location.reload();
                        } else {
                            alert(response.message);
                        }
                    },
                    error: function(xhr) {
                        console.log(xhr.responseText);
                        alert('Gagal menyimpan data.');
                    }
                });
            });
        });
    </script>
</body>
</html>