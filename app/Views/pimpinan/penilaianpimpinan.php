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

    <?= $this->include('partials/sidebar_pimpinan') ?>

    <div class="main-content">
        <button
            type="button"
            class="btn btn-success mb-4 px-4 py-2"
            data-bs-toggle="modal"
            data-bs-target="#formModalPenilaian"
            id="btnTambahDataPenilaian"
        >
            <i class="fas fa-plus-circle"></i> Tambah Data Penilaian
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
            <tbody id="dataTabelPenilaian">
                <?php if (!empty($dataPenilaian)): ?>
                    <?php foreach ($dataPenilaian as $row): ?>
                        <tr data-id="<?= esc($row['id_penilaian']) ?>" data-row='<?= esc(json_encode($row), 'attr') ?>'>
                            <td><?= esc($row['id_rehabilitasi']) ?></td>
                            <td><?= esc($row['nama_pemegang']) ?></td>
                            <td><?= esc(ucfirst($row['status'])) ?></td>
                            <td>
                                <button class="btn btn-outline-success btn-sm me-2 btn-preview-penilaian"><i class="fas fa-eye"></i> Preview</button>
                                <?php if (in_array(session()->get('role'), ['admin', 'pimpinan'])): ?>
                                    <button class="btn btn-outline-success btn-sm me-2 btn-edit-penilaian" data-id="<?= esc($row['id_penilaian']) ?>"><i class="fas fa-edit"></i> Edit</button>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr id="noDataRowPenilaian">
                        <td colspan="4" class="text-center py-4">Belum ada data penilaian dengan status 'penanaman berhasil'.</td>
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
                            <label for="nomor_surat_permohonan_penilaian" class="form-label">No. Surat Permohonan Penilaian</label>
                            <input type="text" id="nomor_surat_permohonan_penilaian" name="nomor_surat_permohonan_penilaian" class="form-control" placeholder="Contoh: 123/SP/2024" />
                        </div>
                        <div class="mb-3">
                            <label for="tanggal_surat_permohonan_penilaian" class="form-label">Tgl. Surat Permohonan Penilaian</label>
                            <input type="date" id="tanggal_surat_permohonan_penilaian" name="tanggal_surat_permohonan_penilaian" class="form-control" />
                        </div>
                        <div class="mb-3">
                            <label for="file_surat_permohonan_penilaian" class="form-label">File Surat Permohonan Penilaian (PDF)</label>
                            <input type="file" id="file_surat_permohonan_penilaian" name="file_surat_permohonan_penilaian" accept=".pdf" class="form-control" />
                            <small id="currentFileSuratPermohonanPenilaian" class="form-text text-muted mt-2 d-block"></small>
                        </div>
                        <div class="mb-3">
                            <label for="link_foto_geotagging_tanaman" class="form-label">Link Foto Geotagging Tanaman</label>
                            <input type="url" id="link_foto_geotagging_tanaman" name="link_foto_geotagging_tanaman" class="form-control" placeholder="Masukkan URL Google Drive/Forms" />
                        </div>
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
                                <option value="ditolak">Ditolak</option>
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

    <div class="modal fade" id="previewModalPenilaian" tabindex="-1" aria-labelledby="previewModalPenilaianLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="previewModalPenilaianLabel">Detail Data Penilaian</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body" id="previewModalPenilaianBody">
                    </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>


    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).ready(function() {
            const formModalPenilaian = new bootstrap.Modal(document.getElementById('formModalPenilaian'));
            const previewModalPenilaian = new bootstrap.Modal(document.getElementById('previewModalPenilaian'));
            const formPenilaian = document.getElementById('formPenilaian');
            const btnTambahDataPenilaian = document.getElementById('btnTambahDataPenilaian');
            const dataTabelPenilaian = document.getElementById('dataTabelPenilaian');
            const noDataRowPenilaian = document.getElementById('noDataRowPenilaian');
            const statusPenilaianDropdown = document.getElementById('status_penilaian');
            const catatanContainerPenilaian = document.getElementById('catatanContainerPenilaian');
            const statusPenilaianContainer = document.getElementById('statusPenilaianContainer');

            // Initial state for catatan field
            if (statusPenilaianDropdown.value !== 'ditolak') {
                catatanContainerPenilaian.style.display = 'none';
            }

            // Event listener for status dropdown change
            statusPenilaianDropdown.addEventListener('change', function() {
                if (this.value === 'ditolak') {
                    catatanContainerPenilaian.style.display = 'block';
                } else {
                    catatanContainerPenilaian.style.display = 'none';
                }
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
                setTimeout(() => {
                    alertContainer.find(`.alert-${type}`).alert('close');
                }, 5000);
            }

            // Function to clear form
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
                statusPenilaianDropdown.value = 'penanaman berhasil'; // Default status for new entry
                catatanContainerPenilaian.style.display = 'none'; // Hide catatan by default
                statusPenilaianContainer.style.display = 'none'; // Hide status dropdown for new entry
                
                // Enable all fields for new entry
                formPenilaian.querySelectorAll('input, select, textarea, button[type="submit"]').forEach(element => {
                    element.removeAttribute('disabled');
                });
                document.getElementById('btnSimpanPenilaian').style.display = 'block';
            }

            // Function to update an existing row or add a new one in the table
            function updateTableRowPenilaian(data) {
                let row = dataTabelPenilaian.querySelector(`tr[data-id="${data.id_penilaian}"]`);
                if (row) {
                    // Update existing row
                    row.querySelector('td:nth-child(1)').innerText = data.id_rehabilitasi;
                    row.querySelector('td:nth-child(2)').innerText = data.nama_pemegang;
                    row.querySelector('td:nth-child(3)').innerText = data.status;
                    row.setAttribute('data-row', JSON.stringify(data));

                    let actionsTd = row.querySelector('td:nth-child(4)');
                    actionsTd.innerHTML = `
                        <button class="btn btn-outline-success btn-sm me-2 btn-preview-penilaian"><i class="fas fa-eye"></i> Preview</button>
                        <?php if (in_array(session()->get('role'), ['admin', 'pimpinan'])): ?>
                            <button class="btn btn-outline-success btn-sm me-2 btn-edit-penilaian" data-id="${data.id_penilaian}"><i class="fas fa-edit"></i> Edit</button>
                        <?php endif; ?>
                    `;
                } else {
                    if (noDataRowPenilaian) noDataRowPenilaian.remove();
                    addRowToTablePenilaian(data);
                }
            }

            function addRowToTablePenilaian(data) {
                const newRow = document.createElement('tr');
                newRow.setAttribute('data-id', data.id_penilaian);
                newRow.setAttribute('data-row', JSON.stringify(data));
                newRow.innerHTML = `
                    <td>${data.id_rehabilitasi}</td>
                    <td>${data.nama_pemegang}</td>
                    <td>${data.status}</td>
                    <td>
                        <button class="btn btn-outline-success btn-sm me-2 btn-preview-penilaian"><i class="fas fa-eye"></i> Preview</button>
                        <?php if (in_array(session()->get('role'), ['admin', 'pimpinan'])): ?>
                            <button class="btn btn-outline-success btn-sm me-2 btn-edit-penilaian" data-id="${data.id_penilaian}"><i class="fas fa-edit"></i> Edit</button>
                        <?php endif; ?>
                    </td>
                `;
                dataTabelPenilaian.appendChild(newRow);
            }

            // Function to display files from JSON string or single file string
            function displayFiles(files) {
                if (!files) return '-';
                let html = '';
                try {
                    const fileArray = JSON.parse(files);
                    if (Array.isArray(fileArray) && fileArray.length > 0) {
                        fileArray.forEach(file => {
                            // Jalur relatif diperbarui di sini
                            html += `<a href="/uploads/${file}" target="_blank" class="d-block">${file}</a>`;
                        });
                    } else {
                        html = '-';
                    }
                } catch (e) {
                    // Jalur relatif diperbarui di sini
                    html = `<a href="/uploads/${files}" target="_blank" class="d-block">${files}</a>`;
                }
                return html;
            }

            // Handle Preview button click for Penilaian
            $(document).on('click', '.btn-preview-penilaian', function() {
                const id = $(this).closest('tr').data('id');
                $.ajax({
                    url: `<?= base_url('pimpinan/getPenilaian/') ?>${id}`,
                    type: 'GET',
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            const data = response.data;
                            let previewHtml = `
                                <div class="row">
                                    <div class="col-md-6 preview-field">
                                        <span class="preview-field-label">ID Rehabilitasi:</span>
                                        <span class="preview-field-value">${data.id_rehabilitasi || '-'}</span>
                                    </div>
                                    <div class="col-md-6 preview-field">
                                        <span class="preview-field-label">Nama Pemegang:</span>
                                        <span class="preview-field-value">${data.nama_pemegang || '-'}</span>
                                    </div>
                                    <div class="col-md-6 preview-field">
                                        <span class="preview-field-label">Nomor Surat Permohonan Penilaian:</span>
                                        <span class="preview-field-value">${data.nomor_surat_permohonan_penilaian || '-'}</span>
                                    </div>
                                    <div class="col-md-6 preview-field">
                                        <span class="preview-field-label">Tanggal Surat Permohonan Penilaian:</span>
                                        <span class="preview-field-value">${data.tanggal_surat_permohonan_penilaian || '-'}</span>
                                    </div>
                                    <div class="col-md-6 preview-field">
                                        <span class="preview-field-label">File Surat Permohonan Penilaian:</span>
                                        <span class="preview-field-value">${displayFiles(data.file_surat_permohonan_penilaian)}</span>
                                    </div>
                                    <div class="col-md-6 preview-field">
                                        <span class="preview-field-label">Link Foto Geotagging Tanaman:</span>
                                        <span class="preview-field-value">${data.link_foto_geotagging_tanaman ? `<a href="${data.link_foto_geotagging_tanaman}" target="_blank">Lihat Link</a>` : '-'}</span>
                                    </div>
                                    <div class="col-md-6 preview-field">
                                        <span class="preview-field-label">Nomor SK Tim Penilai:</span>
                                        <span class="preview-field-value">${data.nomor_sk_tim_penilai || '-'}</span>
                                    </div>
                                    <div class="col-md-6 preview-field">
                                        <span class="preview-field-label">Tanggal SK Tim Penilai:</span>
                                        <span class="preview-field-value">${data.tanggal_sk_tim_penilai || '-'}</span>
                                    </div>
                                    <div class="col-md-6 preview-field">
                                        <span class="preview-field-label">File SK Tim Penilai:</span>
                                        <span class="preview-field-value">${displayFiles(data.file_sk_tim_penilai)}</span>
                                    </div>
                                    <div class="col-md-6 preview-field">
                                        <span class="preview-field-label">Nomor BA Hasil Penilaian:</span>
                                        <span class="preview-field-value">${data.nomor_ba_hasil_penilaian || '-'}</span>
                                    </div>
                                    <div class="col-md-6 preview-field">
                                        <span class="preview-field-label">Tanggal BA Hasil Penilaian:</span>
                                        <span class="preview-field-value">${data.tanggal_ba_hasil_penilaian || '-'}</span>
                                    </div>
                                    <div class="col-md-6 preview-field">
                                        <span class="preview-field-label">File BA Hasil Penilaian:</span>
                                        <span class="preview-field-value">${displayFiles(data.file_ba_hasil_penilaian)}</span>
                                    </div>
                                    <div class="col-md-6 preview-field">
                                        <span class="preview-field-label">Nomor BA Serah Terima:</span>
                                        <span class="preview-field-value">${data.nomor_ba_serah_terima || '-'}</span>
                                    </div>
                                    <div class="col-md-6 preview-field">
                                        <span class="preview-field-label">Tanggal BA Serah Terima:</span>
                                        <span class="preview-field-value">${data.tanggal_ba_serah_terima || '-'}</span>
                                    </div>
                                    <div class="col-md-6 preview-field">
                                        <span class="preview-field-label">File BA Serah Terima:</span>
                                        <span class="preview-field-value">${displayFiles(data.file_ba_serah_terima)}</span>
                                    </div>
                                    <div class="col-md-6 preview-field">
                                        <span class="preview-field-label">Peta Hasil Penilaian Tanaman (PDF):</span>
                                        <span class="preview-field-value">${displayFiles(data.peta_hasil_penilaian_tanaman_pdf)}</span>
                                    </div>
                                    <div class="col-md-6 preview-field">
                                        <span class="preview-field-label">Peta Hasil Penilaian Tanaman (SHP):</span>
                                        <span class="preview-field-value">${displayFiles(data.peta_hasil_penilaian_tanaman_shp)}</span>
                                    </div>
                                    <div class="col-md-6 preview-field">
                                        <span class="preview-field-label">Status:</span>
                                        <span class="preview-field-value">${data.status || '-'}</span>
                                    </div>
                                    <div class="col-md-6 preview-field">
                                        <span class="preview-field-label">Catatan:</span>
                                        <span class="preview-field-value">${data.catatan || '-'}</span>
                                    </div>
                                </div>
                            `;
                            $('#previewModalPenilaianBody').html(previewHtml);
                            previewModalPenilaian.show(); 
                        } else {
                            showAlert('danger', response.message);
                        }
                    },
                    error: function() {
                        showAlert('danger', 'Terjadi kesalahan saat mengambil data penilaian.');
                    }
                });
            });

            // Handle Edit button click for Penilaian
            $(document).on('click', '.btn-edit-penilaian', function() {
                const id = $(this).closest('tr').data('id');
                $.ajax({
                    url: `<?= base_url('pimpinan/getPenilaian/') ?>${id}`,
                    type: 'GET',
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            const data = response.data;
                            clearFormPenilaian(); // Clear form before populating
                            document.getElementById('formModalPenilaianLabel').innerText = 'Edit Data Penilaian';
                            populateFormPenilaian(data);
                            formModalPenilaian.show();
                            // Show status dropdown for editing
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

            // Function to populate the form for editing
            function populateFormPenilaian(data) {
                $('#inputIdPenilaian').val(data.id_penilaian);
                $('#id_rehabilitasi_penilaian').val(data.id_rehabilitasi);
                $('#nomor_surat_permohonan_penilaian').val(data.nomor_surat_permohonan_penilaian);
                $('#tanggal_surat_permohonan_penilaian').val(data.tanggal_surat_permohonan_penilaian);
                if (data.file_surat_permohonan_penilaian) {
                    $('#currentFileSuratPermohonanPenilaian').html(`File saat ini: <a href="/uploads/${data.file_surat_permohonan_penilaian}" target="_blank">${data.file_surat_permohonan_penilaian}</a>`);
                }
                $('#link_foto_geotagging_tanaman').val(data.link_foto_geotagging_tanaman);
                $('#nomor_sk_tim_penilai').val(data.nomor_sk_tim_penilai);
                $('#tanggal_sk_tim_penilai').val(data.tanggal_sk_tim_penilai);
                if (data.file_sk_tim_penilai) {
                    $('#currentFileSKTimPenilai').html(`File saat ini: <a href="/uploads/${data.file_sk_tim_penilai}" target="_blank">${data.file_sk_tim_penilai}</a>`);
                }
                $('#nomor_ba_hasil_penilaian').val(data.nomor_ba_hasil_penilaian);
                $('#tanggal_ba_hasil_penilaian').val(data.tanggal_ba_hasil_penilaian);
                if (data.file_ba_hasil_penilaian) {
                    $('#currentFileBAHasilPenilaian').html(`File saat ini: <a href="/uploads/${data.file_ba_hasil_penilaian}" target="_blank">${data.file_ba_hasil_penilaian}</a>`);
                }
                $('#nomor_ba_serah_terima').val(data.nomor_ba_serah_terima);
                $('#tanggal_ba_serah_terima').val(data.tanggal_ba_serah_terima);
                if (data.file_ba_serah_terima) {
                    $('#currentFileBASerahTerima').html(`File saat ini: <a href="/uploads/${data.file_ba_serah_terima}" target="_blank">${data.file_ba_serah_terima}</a>`);
                }
                if (data.peta_hasil_penilaian_tanaman_pdf) {
                    $('#currentPetaPDF').html(`Peta PDF saat ini: <a href="/uploads/${data.peta_hasil_penilaian_tanaman_pdf}" target="_blank">${data.peta_hasil_penilaian_tanaman_pdf}</a>`);
                }
                if (data.peta_hasil_penilaian_tanaman_shp) {
                    $('#currentPetaSHP').html(`Peta SHP saat ini: ${displayFiles(data.peta_hasil_penilaian_tanaman_shp)}`);
                }
                $('#status_penilaian').val(data.status);
                $('#catatan_penilaian').val(data.catatan);

                if (data.status === 'ditolak') {
                    catatanContainerPenilaian.style.display = 'block';
                } else {
                    catatanContainerPenilaian.style.display = 'none';
                }
            }

            // Handle form submission
            $('#formPenilaian').submit(function(e) {
                e.preventDefault();
                var formData = new FormData(this);
                var id = $('#inputIdPenilaian').val();
                var url = "<?= base_url('pimpinan/simpanDataPenilaian') ?>"; // Always POST to simpanDataPenilaian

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
                                formModalPenilaian.modal('hide');
                                location.reload(); // Reload page to reflect changes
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

            // Handle "Tambah Data Penilaian" button click
            btnTambahDataPenilaian.addEventListener('click', function () {
                clearFormPenilaian();
                document.getElementById('formModalPenilaianLabel').innerText = 'Tambah Data Penilaian Baru';
                formModalPenilaian.show();
            });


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
    </script>
</body>
</html>