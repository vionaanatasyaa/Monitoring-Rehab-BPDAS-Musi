<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Data Usulan Lokasi</title> <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
   <style>
    /* CSS Anda tetap sama persis seperti yang Anda berikan, tidak ada perubahan di sini */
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

    <?= $this->include('partials/sidebar_admin') ?>

    <div class="main-content">
        <h2 class="mb-4" style="color: #4a7c5c; font-weight: 700;">Verifikasi Data Usulan Lokasi</h2>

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
                <?php if (!empty($submissions)): ?>
                    <?php foreach ($submissions as $row): ?>
                        <tr data-id="<?= esc($row['id_rehabilitasi']) ?>" data-row='<?= esc(json_encode($row), 'attr') ?>'>
                            <td><?= esc($row['id_rehabilitasi']) ?></td>
                            <td><?= esc($row['nama_pemegang']) ?></td>
                            <td>
                                <?= esc(ucfirst($row['status'])) ?>
                            </td>
                            <td>
                                <button class="btn btn-outline-success btn-sm me-2 btn-preview"><i class="fas fa-eye"></i> Preview</button>
                                <button class="btn btn-outline-success btn-sm me-2 btn-process-submission" data-id="<?= esc($row['id_rehabilitasi']) ?>"><i class="fas fa-user-shield"></i> Verifikasi</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr id="noDataRow">
                        <td colspan="5" class="text-center py-4">Belum ada data dengan status 'diproses'.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

    </div>

    <div class="modal fade" id="previewModal" tabindex="-1" aria-labelledby="previewModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="previewModalLabel">Detail Data Lokasi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body" id="previewModalBody">
                    </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="processSubmissionModal" tabindex="-1" aria-labelledby="processSubmissionModalLabel" aria="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form id="formProcessSubmission" enctype="multipart/form-data">
                    <div class="modal-header">
                        <h5 class="modal-title" id="processSubmissionModalLabel">Proses Verifikasi Pengajuan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="id_rehabilitasi" id="submission_id_rehabilitasi">
                        <input type="hidden" name="file_sk_penlok_existing" id="submission_file_sk_penlok_existing">
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <label for="submission_status" class="form-label">Status Verifikasi</label>
                            <select class="form-select" id="submission_status" name="status" required>
                                <option value="diproses">Diproses</option>
                                <option value="disetujui">Disetujui</option>
                                <option value="ditolak">Ditolak</option>
                            </select>
                        </div>
                        <div class="mb-3" id="catatanAdminGroup">
                            <label for="submission_catatan" class="form-label">Catatan Admin</label>
                            <textarea class="form-control" id="submission_catatan" name="catatan" rows="3" placeholder="Tambahkan catatan jika status ditolak"></textarea>
                        </div>
                        <div class="mb-3" id="noSkPenlokGroup" style="display: none;">
                            <label for="submission_no_sk_penlok" class="form-label">Nomor SK Penlok</label>
                            <input type="text" class="form-control" id="submission_no_sk_penlok" name="no_sk_penlok">
                            <div class="invalid-feedback" id="no_sk_penlok-error"></div>
                        </div>
                        <div class="mb-3" id="tanggalSkPenlokGroup" style="display: none;">
                            <label for="submission_tanggal_sk_penlok" class="form-label">Tanggal SK Penlok</label>
                            <input type="date" class="form-control" id="submission_tanggal_sk_penlok" name="tanggal_sk_penlok">
                            <div class="invalid-feedback" id="tanggal_sk_penlok-error"></div>
                        </div>
                        <div class="mb-3" id="fileSkPenlokGroup" style="display: none;">
                            <label for="submission_file_sk_penlok" class="form-label">File SK Penlok (PDF/SHP, maks 2MB)</label>
                            <input type="file" class="form-control" id="submission_file_sk_penlok" name="file_sk_penlok" accept=".pdf,.shp">
                            <div id="submission_current_file_info" class="form-text mt-2"></div>
                            <div class="invalid-feedback" id="file_sk_penlok-error"></div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const previewModal = new bootstrap.Modal(document.getElementById('previewModal'));
            const processSubmissionModal = new bootstrap.Modal(document.getElementById('processSubmissionModal'));
            const formProcessSubmission = document.getElementById('formProcessSubmission');
            const dataTabel = document.getElementById('dataTabel');
            const noDataRow = document.getElementById('noDataRow');
            const submissionStatusSelect = document.getElementById('submission_status');
            const catatanAdminGroup = document.getElementById('catatanAdminGroup');
            const noSkPenlokGroup = document.getElementById('noSkPenlokGroup');
            const tanggalSkPenlokGroup = document.getElementById('tanggalSkPenlokGroup');
            const fileSkPenlokGroup = document.getElementById('fileSkPenlokGroup');
            const submissionCurrentFileInfo = document.getElementById('submission_current_file_info');
            const csrfTokenInput = document.querySelector('input[name="<?= csrf_token() ?>"]');


            // Function to show alerts
            function showAlert(type, message) {
                const alertContainer = document.querySelector('.alert-container');
                const alertHtml = `
                    <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                        ${message}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                `;
                alertContainer.insertAdjacentHTML('beforeend', alertHtml);
                setTimeout(() => {
                    const alert = alertContainer.querySelector(`.alert-${type}`);
                    if (alert) {
                        new bootstrap.Alert(alert).close();
                    }
                }, 5000); // Auto-dismiss after 5 seconds
            }

            // Function to clear validation errors
            function clearValidationErrors(formElement) {
                formElement.querySelectorAll('.is-invalid').forEach(el => {
                    el.classList.remove('is-invalid');
                });
                formElement.querySelectorAll('.invalid-feedback').forEach(el => {
                    el.textContent = '';
                });
            }

            // Function to display validation errors
            function displayValidationErrors(errors, formElement) {
                clearValidationErrors(formElement);
                for (const field in errors) {
                    if (errors.hasOwnProperty(field)) {
                        const input = formElement.querySelector(`[name="${field}"]`);
                        if (input) {
                            input.classList.add('is-invalid');
                            let feedbackElement = input.nextElementSibling;
                            // Find the correct feedback element, considering file inputs might have a <small> tag first
                            if (input.type === 'file') {
                                feedbackElement = document.getElementById(`${field}-error`);
                            }
                            if (feedbackElement && feedbackElement.classList.contains('invalid-feedback')) {
                                feedbackElement.textContent = errors[field];
                            }
                        }
                    }
                }
            }

            // Function to update a row in the table or remove it if status changes from 'diproses'
            function updateTableRow(data) {
                let row = dataTabel.querySelector(`tr[data-id="${data.id_rehabilitasi}"]`);
                if (row) {
                    if (data.status !== 'diproses') {
                        // Remove the row if status is no longer 'diproses'
                        row.remove();
                        if (dataTabel.children.length === 0) {
                            const newNoDataRow = document.createElement('tr');
                            newNoDataRow.id = 'noDataRow';
                            newNoDataRow.innerHTML = `<td colspan="5" class="text-center py-4">Belum ada data dengan status 'diproses'.</td>`;
                            dataTabel.appendChild(newNoDataRow);
                        }
                    } else {
                        // Update existing row if status is still 'diproses'
                        row.querySelector('td:nth-child(2)').innerText = data.nama_pemegang;
                        row.querySelector('td:nth-child(3)').innerText = data.email;
                        row.querySelector('td:nth-child(4)').innerHTML = `${data.status}`; // Removed badge classes
                        row.setAttribute('data-row', JSON.stringify(data));
                        // Reattach event listeners for updated row
                        attachEventListenersToRow(row);
                    }
                }
            }

            // Function to attach event listeners to a table row's buttons
            function attachEventListenersToRow(row) {
                // Remove existing listeners to prevent duplicates
                const oldPreviewBtn = row.querySelector('.btn-preview');
                const oldProcessBtn = row.querySelector('.btn-process-submission');

                if (oldPreviewBtn) {
                    oldPreviewBtn.replaceWith(oldPreviewBtn.cloneNode(true));
                    row.querySelector('.btn-preview').addEventListener('click', handlePreviewClick);
                }
                if (oldProcessBtn) {
                    oldProcessBtn.replaceWith(oldProcessBtn.cloneNode(true));
                    row.querySelector('.btn-process-submission').addEventListener('click', handleProcessSubmissionClick);
                }
            }

            // Handler for Preview button click
            async function handlePreviewClick() {
                const id = this.closest('tr').dataset.id;
                try {
                    // Menggunakan base_url() untuk URL detail
                    const response = await fetch(`<?= base_url('detail') ?>/${id}`);
                    const result = await response.json();

                    if (result.success) {
                        const data = result.data;
                        let jenisPPKHDisplay = Array.isArray(data.jenis_PPKH) ? data.jenis_PPKH.join(', ') : data.jenis_PPKH;

                        let statusSectionHtml = '';
                        if (data.status) {
                            statusSectionHtml += `
                                <h5 class="preview-section-title">Status dan Catatan Admin</h5>
                                <div class="row">
                                    <div class="col-12 preview-field">
                                        <div class="preview-field-label">Status</div>
                                        <div class="preview-field-value">${data.status}</div>
                                    </div>
                            `;
                            if (data.status === 'disetujui') {
                                statusSectionHtml += `
                                    ${data.no_sk_penlok ? `
                                    <div class="col-12 preview-field">
                                        <div class="preview-field-label">Nomor SK Penlok</div>
                                        <div class="preview-field-value">${data.no_sk_penlok}</div>
                                    </div>` : ''}
                                    ${data.tanggal_sk_penlok ? `
                                    <div class="col-12 preview-field">
                                        <div class="preview-field-label">Tanggal SK Penlok</div>
                                        <div class="preview-field-value">${data.tanggal_sk_penlok}</div>
                                    </div>` : ''}
                                    ${data.file_sk_penlok ? `
                                    <div class="col-12 preview-field">
                                        <div class="preview-field-label">File SK Penlok</div>
                                        <div class="preview-field-value"><a href="<?= base_url('uploads/') ?>${data.file_sk_penlok}" target="_blank">Lihat File</a></div>
                                    </div>` : ''}
                                `;
                            }
                            if (data.status === 'ditolak' && data.catatan) {
                                statusSectionHtml += `
                                    <div class="col-12 preview-field">
                                        <div class="preview-field-label">Catatan Admin</div>
                                        <div class="preview-field-value">${data.catatan}</div>
                                    </div>
                                `;
                            }
                            statusSectionHtml += `</div>`; // Close the row div
                        }

                        const previewHtml = `
                            <div class="row">
                                <div class="col-12 preview-field">
                                    <div class="preview-field-label">ID Rehabilitasi</div>
                                    <div class="preview-field-value">${data.id_rehabilitasi || '-'}</div>
                                </div>
                                <div class="col-12 preview-field">
                                    <div class="preview-field-label">Nama Pemegang</div>
                                    <div class="preview-field-value">${data.nama_pemegang || '-'}</div>
                                </div>
                                <div class="col-12 preview-field">
                                    <div class="preview-field-label">Email</div>
                                    <div class="preview-field-value">${data.email || '-'}</div>
                                </div>
                                <div class="col-12 preview-field">
                                    <div class="preview-field-label">Alamat Kantor</div>
                                    <div class="preview-field-value">${data.alamat_kantor || '-'}</div>
                                </div>
                                <div class="col-12 preview-field">
                                    <div class="preview-field-label">Narahubung</div>
                                    <div class="preview-field-value">${data.narahubung || '-'}</div>
                                </div>
                                <div class="col-12 preview-field">
                                    <div class="preview-field-label">Nomor HP</div>
                                    <div class="preview-field-value">${data.nomor_HP || '-'}</div>
                                </div>
                                <div class="col-12 preview-field">
                                    <div class="preview-field-label">Jenis PPKH</div>
                                    <div class="preview-field-value">${jenisPPKHDisplay || '-'}</div>
                                </div>
                                <div class="col-12 preview-field">
                                    <div class="preview-field-label">Luas PPKH (Ha)</div>
                                    <div class="preview-field-value">${data.luas || '-'}</div>
                                </div>
                                <div class="col-12 preview-field">
                                    <div class="preview-field-label">Lokasi PPKH</div>
                                    <div class="preview-field-value">${data.lokasi || '-'}</div>
                                </div>
                                <div class="col-12 preview-field">
                                    <div class="preview-field-label">Desa</div>
                                    <div class="preview-field-value">${data.desa || '-'}</div>
                                </div>
                                <div class="col-12 preview-field">
                                    <div class="preview-field-label">Kecamatan</div>
                                    <div class="preview-field-value">${data.kecamatan || '-'}</div>
                                </div>
                                <div class="col-12 preview-field">
                                    <div class="preview-field-label">Kabupaten</div>
                                    <div class="preview-field-value">${data.kabupaten || '-'}</div>
                                </div>
                                <div class="col-12 preview-field">
                                    <div class="preview-field-label">Provinsi</div>
                                    <div class="preview-field-value">${data.provinsi || '-'}</div>
                                </div>
                                <div class="col-12 preview-field">
                                    <div class="preview-field-label">File SK PPKH</div>
                                    <div class="preview-field-value">${data.file_sk ? `<a href="<?= base_url('uploads/') ?>${data.file_sk}" target="_blank">Lihat File</a>` : 'Tidak ada file'}</div>
                                </div>
                                <div class="col-12 preview-field">
                                    <div class="preview-field-label">Peta PPKH</div>
                                    <div class="preview-field-value">${data.peta_PPKH ? `<a href="<?= base_url('uploads/') ?>${data.peta_PPKH}" target="_blank">Lihat Peta</a>` : 'Tidak ada file'}</div>
                                </div>
                            </div>
                            
                            <h5 class="preview-section-title">Data Penlok (Penetapan Lokasi)</h5>
                            <div class="row">
                                <div class="col-12 preview-field">
                                    <div class="preview-field-label">Nomor Surat Usulan Penlok</div>
                                    <div class="preview-field-value">${data.no_surat_usulan_penlok || '-'}</div>
                                </div>
                                <div class="col-12 preview-field">
                                    <div class="preview-field-label">Tanggal Surat Usulan Penlok</div>
                                    <div class="preview-field-value">${data.tanggal_surat_usulan_penlok || '-'}</div>
                                </div>
                                <div class="col-12 preview-field">
                                    <div class="preview-field-label">File Surat Usulan Penlok</div>
                                    <div class="preview-field-value">${data.file_surat_usulan_penlok ? `<a href="<?= base_url('uploads/') ?>${data.file_surat_usulan_penlok}" target="_blank">Lihat File</a>` : 'Tidak ada file'}</div>
                                </div>
                                <div class="col-12 preview-field">
                                    <div class="preview-field-label">Luas Penlok (Ha)</div>
                                    <div class="preview-field-value">${data.luas_penlok || '-'}</div>
                                </div>
                                <div class="col-12 preview-field">
                                    <div class="preview-field-label">Desa Penlok 1</div>
                                    <div class="preview-field-value">${data.desa_penlok1 || '-'}</div>
                                </div>
                                <div class="col-12 preview-field">
                                    <div class="preview-field-label">Kecamatan Penlok 1</div>
                                    <div class="preview-field-value">${data.kecamatan_penlok1 || '-'}</div>
                                </div>
                                <div class="col-field">
                                    <div class="preview-field-label">Kabupaten Penlok 1</div>
                                    <div class="preview-field-value">${data.kabupaten_penlok1 || '-'}</div>
                                </div>
                                <div class="col-12 preview-field">
                                    <div class="preview-field-label">Provinsi Penlok 1</div>
                                    <div class="preview-field-value">${data.provinsi_penlok1 || '-'}</div>
                                </div>
                                <div class="col-12 preview-field">
                                    <div class="preview-field-label">Desa Penlok 2</div>
                                    <div class="preview-field-value">${data.desa_penlok2 || '-'}</div>
                                </div>
                                <div class="col-12 preview-field">
                                    <div class="preview-field-label">Kecamatan Penlok 2</div>
                                    <div class="preview-field-value">${data.kecamatan_penlok2 || '-'}</div>
                                </div>
                                <div class="col-12 preview-field">
                                    <div class="preview-field-label">Kabupaten Penlok 2</div>
                                    <div class="preview-field-value">${data.kabupaten_penlok2 || '-'}</div>
                                </div>
                                <div class="col-12 preview-field">
                                    <div class="preview-field-label">Provinsi Penlok 2</div>
                                    <div class="preview-field-value">${data.provinsi_penlok2 || '-'}</div>
                                </div>
                                <div class="col-12 preview-field">
                                    <div class="preview-field-label">Desa Penlok 3</div>
                                    <div class="preview-field-value">${data.desa_penlok3 || '-'}</div>
                                </div>
                                <div class="col-12 preview-field">
                                    <div class="preview-field-label">Kecamatan Penlok 3</div>
                                    <div class="preview-field-value">${data.kecamatan_penlok3 || '-'}</div>
                                </div>
                                <div class="col-12 preview-field">
                                    <div class="preview-field-label">Kabupaten Penlok 3</div>
                                    <div class="preview-field-value">${data.kabupaten_penlok3 || '-'}</div>
                                </div>
                                <div class="col-12 preview-field">
                                    <div class="preview-field-label">Provinsi Penlok 3</div>
                                    <div class="preview-field-value">${data.provinsi_penlok3 || '-'}</div>
                                </div>
                            </div>
                            ${statusSectionHtml}
                        `;
                        document.getElementById('previewModalBody').innerHTML = previewHtml;
                        previewModal.show();
                    } else {
                        showAlert('danger', result.message || 'Terjadi kesalahan.');
                    }
                } catch (error) {
                    console.error('Error fetching data for preview:', error);
                    showAlert('danger', 'Terjadi kesalahan saat mengambil data preview.');
                }
            }

            // Handler for Process Submission button click
            async function handleProcessSubmissionClick() {
                const id_rehabilitasi = this.dataset.id;
                clearValidationErrors(formProcessSubmission); // Clear previous errors

                try {
                    // Menggunakan base_url() untuk URL detail
                    const response = await fetch(`<?= base_url('detail') ?>/${id_rehabilitasi}`);
                    const result = await response.json();

                    if (result.success) {
                        const data = result.data;
                        document.getElementById('submission_id_rehabilitasi').value = data.id_rehabilitasi;
                        document.getElementById('submission_status').value = data.status || 'diproses'; // Set current status
                        document.getElementById('submission_catatan').value = data.catatan || '';
                        document.getElementById('submission_no_sk_penlok').value = data.no_sk_penlok || '';
                        document.getElementById('submission_tanggal_sk_penlok').value = data.tanggal_sk_penlok || '';
                        document.getElementById('submission_file_sk_penlok_existing').value = data.file_sk_penlok || '';

                        // Update current file info
                        if (data.file_sk_penlok) {
                            submissionCurrentFileInfo.innerHTML = `File saat ini: <a href="<?= base_url('uploads/') ?>${data.file_sk_penlok}" target="_blank">Lihat File</a>`;
                        } else {
                            submissionCurrentFileInfo.innerHTML = 'Belum ada file yang diunggah.';
                        }

                        // Trigger change event to show/hide conditional fields based on initial status
                        submissionStatusSelect.dispatchEvent(new Event('change'));

                        processSubmissionModal.show();
                    } else {
                        showAlert('danger', result.message || 'Gagal memuat data untuk diproses.');
                    }
                } catch (error) {
                    console.error('Error fetching data for process submission:', error);
                    showAlert('danger', 'Terjadi kesalahan saat mengambil data.');
                }
            }

            // Attach event listeners to all existing rows on page load
            document.querySelectorAll('#dataTabel tr').forEach(row => {
                attachEventListenersToRow(row);
            });

            // Handle change on submission status dropdown
            submissionStatusSelect.addEventListener('change', function() {
                if (this.value === 'disetujui') {
                    noSkPenlokGroup.style.display = 'block';
                    tanggalSkPenlokGroup.style.display = 'block';
                    fileSkPenlokGroup.style.display = 'block';
                    catatanAdminGroup.style.display = 'none'; // Hide catatan for 'disetujui'
                } else if (this.value === 'ditolak') {
                    catatanAdminGroup.style.display = 'block'; // Show catatan for 'ditolak'
                    noSkPenlokGroup.style.display = 'none';
                    tanggalSkPenlokGroup.style.display = 'none';
                    fileSkPenlokGroup.style.display = 'none';
                } else { // 'diproses'
                    catatanAdminGroup.style.display = 'none';
                    noSkPenlokGroup.style.display = 'none';
                    tanggalSkPenlokGroup.style.display = 'none';
                    fileSkPenlokGroup.style.display = 'none';
                }
            });

            // Handle form submission for processing submission
            formProcessSubmission.addEventListener('submit', async function (event) {
                event.preventDefault();

                const formData = new FormData(this);
                const id = document.getElementById('submission_id_rehabilitasi').value;
                // Menggunakan base_url() untuk URL process-submission
                const url = `<?= base_url('process-submission') ?>/${id}`;

                try {
                    const response = await fetch(url, {
                        method: 'POST',
                        body: formData,
                    });
                    const result = await response.json();

                    if (result.success) {
                        showAlert('success', result.message);
                        processSubmissionModal.hide();
                        updateTableRow(result.data); // Update or remove row based on new status

                        // Perbarui CSRF token di DOM jika server mengirim yang baru
                        if (result.csrf_token && csrfTokenInput) {
                            csrfTokenInput.value = result.csrf_token;
                        }
                    } else {
                        displayValidationErrors(result.errors, formProcessSubmission);
                        showAlert('danger', result.message || 'Validasi gagal.');
                        // Perbarui CSRF token di DOM jika server mengirim yang baru, bahkan saat validasi gagal
                        if (result.csrf_token && csrfTokenInput) {
                            csrfTokenInput.value = result.csrf_token;
                        }
                    }
                } catch (error) {
                    console.error('Error submitting form:', error);
                    showAlert('danger', 'Terjadi kesalahan saat mengirim data. Silakan coba lagi.');
                }
            });

           // Sidebar highlight logic (already present, ensuring it remains)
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