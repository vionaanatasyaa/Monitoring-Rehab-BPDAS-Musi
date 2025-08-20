<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Monitoring Tahap 1</title>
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

        <table>
            <thead>
                 <tr>
                <th>Nomor Surat Permohonan</th>
                <th>Tanggal Surat Permohonan</th>
                <th>Nomor Berita Acara</th>
                
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
    <?php if (!empty($data_acara)): ?>
        <?php foreach ($data_acara as $row): ?>
            <tr data-id="<?= esc($row['id_acara']) ?>" data-row='<?= esc(json_encode($row), 'attr') ?>'>
                <td><?= esc($row['nomor_surat_permohonan'] ?? '-') ?></td>
                <td><?= esc($row['tanggal_surat_permohonan'] ?? '-') ?></td>
                <td><?= esc($row['nomor_berita_acara'] ?? '-') ?></td>
                <td>
                    <?php if (($row['status'] ?? '') === 'menunggu'): ?>
                        <span class="badge bg-warning text-dark">Menunggu</span>
                    <?php elseif (($row['status'] ?? '') === 'disetujui'): ?>
                        <span class="badge bg-success">Disetujui</span>
                    <?php elseif (($row['status'] ?? '') === 'ditolak'): ?>
                        <span class="badge bg-danger">Ditolak</span>
                    <?php else: ?>
                        <span class="badge bg-secondary"><?= esc($row['status'] ?? 'Tidak diketahui') ?></span>
                    <?php endif; ?>
                </td>
                <td>
                    <button class="btn btn-sm btn-info btn-preview"><i class="fas fa-eye"></i> Preview</button>
                    <?php if (in_array(session()->get('role'), ['admin', 'pimpinan'])): ?>
                        <button class="btn btn-sm btn-success btn-verifikasi" data-id="<?= esc($row['id_acara']) ?>">
                            <i class="fas fa-check"></i> Verifikasi
                        </button>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr><td colspan="5" class="text-center">Tidak ada data tersedia.</td></tr>
    <?php endif; ?>
</tbody>

    </table>
</div>

   <!-- tambah -->
<div class="modal fade" id="formModal" tabindex="-1" aria-labelledby="formModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form id="formAcara" method="post" enctype="multipart/form-data">
        <div class="modal-header">
          <h5 class="modal-title" id="formModalLabel">Form Berita Acara Kegiatan</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <div class="modal-body">
          <div class="row g-3 flex-column">
            <input type="hidden" name="id_acara" id="inputIdAcara" />

            <div class="col-12">
              <label for="inputNomorSuratPermohonan" class="form-label">Nomor Surat Permohonan</label>
              <input type="text" id="inputNomorSuratPermohonan" name="nomor_surat_permohonan" class="form-control" placeholder="Nomor surat permohonan" />
            </div>

            <div class="col-12">
              <label for="inputTanggalSuratPermohonan" class="form-label">Tanggal Surat Permohonan</label>
              <input type="date" id="inputTanggalSuratPermohonan" name="tanggal_surat_permohonan" class="form-control" />
            </div>

            <div class="col-12">
              <label for="inputFileSuratPermohonan" class="form-label">File Surat Permohonan (PDF)</label>
              <input type="file" id="inputFileSuratPermohonan" name="file_surat_permohonan" accept=".pdf" class="form-control" />
              <small id="currentFileSuratPermohonan" class="form-text text-muted mt-2 d-block"></small>
            </div>

            <div class="col-12">
              <label for="inputNomorBeritaAcara" class="form-label">Nomor Berita Acara</label>
              <input type="text" id="inputNomorBeritaAcara" name="nomor_berita_acara" class="form-control" placeholder="Nomor berita acara" />
            </div>

            <div class="col-12">
              <label for="inputTanggalBeritaAcara" class="form-label">Tanggal Berita Acara</label>
              <input type="date" id="inputTanggalBeritaAcara" name="tanggal_berita_acara" class="form-control" />
            </div>

            <div class="col-12">
              <label for="inputFileBeritaAcara" class="form-label">File Berita Acara (PDF)</label>
              <input type="file" id="inputFileBeritaAcara" name="file_berita_acara" accept=".pdf" class="form-control" />
              <small id="currentFileBeritaAcara" class="form-text text-muted mt-2 d-block"></small>
            </div>

            <div class="col-12">
              <label for="inputTahunPengesahan" class="form-label">Tahun Pengesahan</label>
              <input type="number" id="inputTahunPengesahan" name="tahun_pengesahan" class="form-control" placeholder="Contoh: 2025" />
            </div>

            <div class="col-12">
              <label for="inputFileRancangan" class="form-label">File Rancangan Kegiatan (PDF)</label>
              <input type="file" id="inputFileRancangan" name="file_rancangan_kegiatan" accept=".pdf" class="form-control" />
              <small id="currentFileRancangan" class="form-text text-muted mt-2 d-block"></small>
            </div>

            <div class="col-12">
              <label for="inputFilePeta" class="form-label">File Peta (PDF/SHP)</label>
              <input type="file" id="inputFilePeta" name="file_peta" accept=".pdf,.shp" class="form-control" />
              <small id="currentFilePeta" class="form-text text-muted mt-2 d-block"></small>
            </div>

            <!-- Admin-only fields -->
            <div class="col-12 admin-only-field" style="display: none;">
              <label for="inputStatus" class="form-label">Status</label>
              <select id="inputStatus" name="status" class="form-select">
                <option value="diproses">Diproses</option>
                <option value="disetujui">Disetujui</option>
                <option value="ditolak">Ditolak</option>
              </select>
            </div>

            <div class="col-12 admin-only-field" style="display: none;">
              <label for="inputCatatan" class="form-label">Catatan</label>
              <textarea id="inputCatatan" name="catatan" class="form-control" rows="3" placeholder="Tambahkan catatan jika status ditolak"></textarea>
            </div>

            <!-- Hidden or preset field: id_rehabilitasi dan user_id -->
            <input type="hidden" name="id_rehabilitasi" id="inputIdRehabilitasi" />
            <input type="hidden" name="user_id" id="inputUserId" />
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
          <button type="submit" class="btn btn-primary" id="btnSimpanAcara">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>


    <!-- Modal Preview -->
<div class="modal fade" id="previewModal" tabindex="-1" aria-labelledby="previewModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Detail Berita Acara</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body" id="previewModalBody">
        <!-- Akan diisi oleh JavaScript -->
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const formModal = new bootstrap.Modal(document.getElementById('formModal'));
            const previewModal = new bootstrap.Modal(document.getElementById('previewModal'));
            const formPPKH = document.getElementById('formPPKH');
            const btnTambahData = document.getElementById('btnTambahData');
            const dataTabel = document.getElementById('dataTabel');
            const noDataRow = document.getElementById('noDataRow');
            const adminOnlyFields = document.querySelectorAll('.admin-only-field');
            const inputStatus = document.getElementById('inputStatus');
            const adminNotesContainer = document.getElementById('adminNotesContainer');
            const fileSKPenlokAdminInput = document.getElementById('file_sk_penlok_input_admin');
            const inputNoSKPenlok = document.getElementById('inputNoSKPenlok');
            const inputTanggalSKPenlok = document.getElementById('inputTanggalSKPenlok');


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

            // Function to clear form
            function clearForm() {
                formPPKH.reset();
                document.getElementById('inputId').value = '';
                document.getElementById('formModalLabel').innerText = 'Database Integratif Kegiatan Rehabilitasi DAS di wilayah BPDAS Musi';
                document.getElementById('currentFileSK').innerHTML = '';
                document.getElementById('currentPetaPPKH').innerHTML = '';
                document.getElementById('currentFileSuratUsulanPenlok').innerHTML = '';
                document.getElementById('currentFileSKPenlokAdmin').innerHTML = ''; // Clear admin file
                document.getElementById('inputNoSKPenlok').value = ''; // Clear admin SK Penlok number
                document.getElementById('inputTanggalSKPenlok').value = ''; // Clear admin SK Penlok date

                // Reset Jenis PPKH checkboxes
                document.querySelectorAll('input[name="jenis_PPKH[]"]').forEach(checkbox => {
                    checkbox.checked = false;
                });
                document.getElementById('inputJenisPPKHLainnya').value = '';
                document.getElementById('inputJenisPPKHLainnya').style.display = 'none';

                // Hide admin-only fields by default for new entry
                adminOnlyFields.forEach(field => field.style.display = 'none');
                
                // Enable all fields for new entry
                formPPKH.querySelectorAll('input, select, textarea, button[type="submit"]').forEach(element => {
                    element.removeAttribute('disabled');
                });
                document.getElementById('btnSimpanUpdate').style.display = 'block';
            }

            // Function to add a new row or update an existing one in the table
            function updateTableRow(data) {
                let row = dataTabel.querySelector(`tr[data-id="${data.id_rehabilitasi}"]`);
                if (row) {
                    // Update existing row
                    row.querySelector('td:nth-child(2)').innerText = data.nama_pemegang;
                    row.querySelector('td:nth-child(3)').innerText = data.email;
                    row.querySelector('td:nth-child(4)').innerText = data.status;
                    row.setAttribute('data-row', JSON.stringify(data));

                    // Update action buttons based on status
                    let actionsTd = row.querySelector('td:nth-child(5)');
                    actionsTd.innerHTML = `
                        <button class="btn btn-outline-success btn-sm me-2 btn-preview"><i class="fas fa-eye"></i> Preview</button>
                        <?php if (in_array(session()->get('role'), ['admin', 'pimpinan'])): ?>
                            <button class="btn btn-outline-success btn-sm me-2 btn-admin-edit" data-id="${data.id_rehabilitasi}"><i class="fas fa-user-shield"></i> Verifikasi</button>
                        <?php elseif (isset($row['status']) && $row['status'] === 'ditolak'): ?>
                           
                        <?php endif; ?>
                    `;
                    // Reattach event listeners for updated row
                    attachEventListenersToRow(row);
                } else {
                    // Add new row
                    if (noDataRow) noDataRow.remove(); // Remove "No Data" row if exists
                    addRowToTable(data);
                }
            }

            function addRowToTable(data) {
                const newRow = document.createElement('tr');
                newRow.setAttribute('data-id', data.id_rehabilitasi);
                newRow.setAttribute('data-row', JSON.stringify(data));
                newRow.innerHTML = `
                    <td>${data.id_rehabilitasi}</td>
                    <td>${data.nama_pemegang}</td>
                    <td>${data.email}</td>
                    <td>${data.status}</td>
                    <td>
                        <button class="btn btn-outline-success btn-sm me-2 btn-preview"><i class="fas fa-eye"></i> Preview</button>
                        <?php if (in_array(session()->get('role'), ['admin', 'pimpinan'])): ?>
                            <button class="btn btn-outline-success btn-sm me-2 btn-admin-edit" data-id="${data.id_rehabilitasi}"><i class="fas fa-user-shield"></i> Verifikasi</button>
                        <?php else: ?>
                            
                        <?php endif; ?>
                    </td>
                `;
                dataTabel.appendChild(newRow);
                attachEventListenersToRow(newRow);
            }

            function attachEventListenersToRow(row) {
                row.querySelector('.btn-preview').addEventListener('click', function () {
                    const id = this.closest('tr').dataset.id;
                    fetch(`/getlokasiDataPim/${id}`)
                        .then(response => response.json())
                        .then(data => {
                            if (data.error) {
                                showAlert('danger', data.error);
                                return;
                            }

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
                                            <div class="preview-field-value"><a href="/uploads/${data.file_sk_penlok}" target="_blank">Lihat File</a></div>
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


                          let previewHtml = `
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
      <div class="preview-field-label">Alamat Kantor</div>
      <div class="preview-field-value">${data.alamat || '-'}</div>
    </div>
    <div class="col-12 preview-field">
      <div class="preview-field-label">Lokasi PPKH</div>
      <div class="preview-field-value">${data.nama_lokasi_teks || '-'}</div>
    </div>
    <div class="col-12 preview-field">
      <div class="preview-field-label">Peta Lokasi</div>
      <div class="preview-field-value">${data.file_peta_lokasi ? `<a href="/uploads/${data.file_peta_lokasi}" target="_blank">Lihat Peta</a>` : 'Tidak ada file'}</div>
    </div>
  </div>

  <h5 class="preview-section-title mt-4">Data Berita Acara</h5>
  <div class="row">
    <div class="col-12 preview-field">
      <div class="preview-field-label">Nomor Surat Permohonan</div>
      <div class="preview-field-value">${data.nomor_surat_permohonan || '-'}</div>
    </div>
    <div class="col-12 preview-field">
      <div class="preview-field-label">Tanggal Surat Permohonan</div>
      <div class="preview-field-value">${data.tanggal_surat_permohonan || '-'}</div>
    </div>
    <div class="col-12 preview-field">
      <div class="preview-field-label">File Surat Permohonan</div>
      <div class="preview-field-value">${data.file_surat_permohonan ? `<a href="/uploads/${data.file_surat_permohonan}" target="_blank">Lihat File</a>` : 'Tidak ada file'}</div>
    </div>
    <div class="col-12 preview-field">
      <div class="preview-field-label">Nomor Berita Acara</div>
      <div class="preview-field-value">${data.nomor_berita_acara || '-'}</div>
    </div>
    <div class="col-12 preview-field">
      <div class="preview-field-label">Tanggal Berita Acara</div>
      <div class="preview-field-value">${data.tanggal_berita_acara || '-'}</div>
    </div>
    <div class="col-12 preview-field">
      <div class="preview-field-label">File Berita Acara</div>
      <div class="preview-field-value">${data.file_berita_acara ? `<a href="/uploads/${data.file_berita_acara}" target="_blank">Lihat File</a>` : 'Tidak ada file'}</div>
    </div>
    <div class="col-12 preview-field">
      <div class="preview-field-label">Tahun Pengesahan</div>
      <div class="preview-field-value">${data.tahun_pengesahan || '-'}</div>
    </div>
    <div class="col-12 preview-field">
      <div class="preview-field-label">File Rancangan Kegiatan</div>
      <div class="preview-field-value">${data.file_rancangan_kegiatan ? `<a href="/uploads/${data.file_rancangan_kegiatan}" target="_blank">Lihat File</a>` : 'Tidak ada file'}</div>
    </div>
    <div class="col-12 preview-field">
      <div class="preview-field-label">File Peta Kegiatan</div>
      <div class="preview-field-value">${data.file_peta ? `<a href="/uploads/${data.file_peta}" target="_blank">Lihat File</a>` : 'Tidak ada file'}</div>
    </div>
    <div class="col-12 preview-field">
      <div class="preview-field-label">Status</div>
      <div class="preview-field-value">${data.status || '-'}</div>
    </div>
    <div class="col-12 preview-field">
      <div class="preview-field-label">Catatan</div>
      <div class="preview-field-value">${data.catatan || '-'}</div>
    </div>
  </div>
`;

document.getElementById('previewModalBody').innerHTML = previewHtml;
previewModal.show();


                

                // Admin edit button (Verifikasi)
                const btnAdminEdit = row.querySelector('.btn-admin-edit');
                if (btnAdminEdit) {
                    btnAdminEdit.addEventListener('click', function () {
                        const id = this.dataset.id;
                        fetch(`/getlokasiData/${id}`)
                            .then(response => response.json())
                            .then(data => {
                                if (data.error) {
                                    showAlert('danger', data.error);
                                    return;
                                }
                                clearForm();
                                document.getElementById('formModalLabel').innerText = 'Verifikasi Data Lokasi';
                                populateForm(data);

                                // Show admin fields
                                adminOnlyFields.forEach(field => field.style.display = 'block');
                                inputStatus.value = data.status;
                                catatanAdmin.value = data.catatan || '';

                                // Show SK Penlok file field if status is 'disetujui'
                                if (inputStatus.value === 'disetujui') {
                                    document.getElementById('noSkPenlokContainer').style.display = 'block';
                                    document.getElementById('tanggalSkPenlokContainer').style.display = 'block';
                                    fileSKPenlokAdminInput.closest('.col-12').style.display = 'block';
                                    if (data.file_sk_penlok) {
                                        document.getElementById('currentFileSKPenlokAdmin').innerHTML = `<a href="/uploads/${data.file_sk_penlok}" target="_blank">File SK Penlok saat ini</a>`;
                                    }
                                } else {
                                    document.getElementById('noSkPenlokContainer').style.display = 'none';
                                    document.getElementById('tanggalSkPenlokContainer').style.display = 'none';
                                    fileSKPenlokAdminInput.closest('.col-12').style.display = 'none';
                                }

                                // Disable fields if status is 'disetujui' for users, but admin can still edit
                                if (data.status === 'disetujui' && "<?php echo session()->get('role'); ?>" !== "admin") {
                                    formPPKH.querySelectorAll('input, select, textarea, button[type="submit"]').forEach(element => {
                                        element.setAttribute('disabled', 'disabled');
                                    });
                                    document.getElementById('btnSimpanUpdate').style.display = 'none';
                                } else {
                                    formPPKH.querySelectorAll('input, select, textarea').forEach(element => {
                                        element.removeAttribute('disabled');
                                    });
                                    document.getElementById('btnSimpanUpdate').style.display = 'block';
                                }
                                
                                formModal.show();
                            })
                            .catch(error => {
                                console.error('Error fetching data for admin edit:', error);
                                showAlert('danger', 'Terjadi kesalahan saat mengambil data.');
                            });
                    });
                }
            }
        }}
            

            // Attach event listeners to all existing rows on page load
            document.querySelectorAll('#dataTabel tr').forEach(row => {
                attachEventListenersToRow(row);
            });

            // Handle "Tambah Data" button click
            btnTambahData.addEventListener('click', function () {
                clearForm();
                document.getElementById('formModalLabel').innerText = 'Tambah Data Baru';
                // Hide admin fields for new data entry
                adminOnlyFields.forEach(field => field.style.display = 'none');
                formModal.show();
            });

            // Handle change on admin status dropdown
            inputStatus.addEventListener('change', function() {
                if (this.value === 'disetujui') {
                    document.getElementById('noSkPenlokContainer').style.display = 'block';
                    document.getElementById('tanggalSkPenlokContainer').style.display = 'block';
                    fileSKPenlokAdminInput.closest('.col-12').style.display = 'block';
                } else {
                    document.getElementById('noSkPenlokContainer').style.display = 'none';
                    document.getElementById('tanggalSkPenlokContainer').style.display = 'none';
                    fileSKPenlokAdminInput.closest('.col-12').style.display = 'none';
                }
            });


            // Function to populate the form
            function populateForm(data) {
                document.getElementById('inputId').value = data.id_rehabilitasi || ''; // Menggunakan id_rehabilitasi
                document.getElementById('inputemail').value = data.email || '';
                document.getElementById('inputNama').value = data.nama_pemegang || '';
                document.getElementById('inputAlamatKantor').value = data.alamat_kantor || '';
                document.getElementById('inputNarahubung').value = data.narahubung || '';
                document.getElementById('inputNomorHP').value = data.nomor_HP || '';

                // Handle Jenis PPKH checkboxes
                const jenisPPKH = JSON.parse(data.jenis_PPKH || '[]');
                document.querySelectorAll('input[name="jenis_PPKH[]"]').forEach(checkbox => {
                    checkbox.checked = jenisPPKH.includes(checkbox.value);
                });
                const otherCheckbox = document.getElementById('lainnya');
                const otherInput = document.getElementById('inputJenisPPKHLainnya');
                const otherValue = jenisPPKH.find(item => !['Pertambangan', 'Infrastruktur', 'Jaringan'].includes(item));
                if (otherValue) {
                    otherCheckbox.checked = true;
                    otherInput.value = otherValue;
                    otherInput.style.display = 'block';
                } else {
                    otherInput.style.display = 'none';
                }
                
                document.getElementById('inputLuas').value = data.luas || '';
                document.getElementById('inputNoSK').value = data.no_SK || '';
                document.getElementById('inputTanggalSK').value = data.tanggal_SK || '';
                document.getElementById('inputLokasi').value = data.lokasi || '';
                document.getElementById('inputDesa').value = data.desa || '';
                document.getElementById('inputKecamatan').value = data.kecamatan || '';
                document.getElementById('inputKabupaten').value = data.kabupaten || '';
                document.getElementById('inputProvinsi').value = data.provinsi || '';

                if (data.file_sk) {
                    document.getElementById('currentFileSK').innerHTML = `<a href="/uploads/${data.file_sk}" target="_blank">File SK PPKH saat ini</a>`;
                }
                if (data.peta_PPKH) {
                    document.getElementById('currentPetaPPKH').innerHTML = `<a href="/uploads/${data.peta_PPKH}" target="_blank">Peta PPKH saat ini</a>`;
                }

                document.getElementById('inputNoSuratUsulanPenlok').value = data.no_surat_usulan_penlok || '';
                document.getElementById('inputTanggalSuratUsulanPenlok').value = data.tanggal_surat_usulan_penlok || '';
                if (data.file_surat_usulan_penlok) {
                    document.getElementById('currentFileSuratUsulanPenlok').innerHTML = `<a href="/uploads/${data.file_surat_usulan_penlok}" target="_blank">File Surat Usulan Penlok saat ini</a>`;
                }

                // Admin specific fields
                if ("<?php echo session()->get('role'); ?>" == "admin") {
                    inputStatus.value = data.status || 'diproses';
                    catatanAdmin.value = data.catatan || '';
                    document.getElementById('inputNoSKPenlok').value = data.no_sk_penlok || '';
                    document.getElementById('inputTanggalSKPenlok').value = data.tanggal_sk_penlok || '';
                    if (data.file_sk_penlok) {
                        document.getElementById('currentFileSKPenlokAdmin').innerHTML = `<a href="/uploads/${data.file_sk_penlok}" target="_blank">File SK Penlok saat ini</a>`;
                    }
                    adminNotesContainer.style.display = 'block';
                    document.getElementById('noSkPenlokContainer').style.display = 'block';
                    document.getElementById('tanggalSkPenlokContainer').style.display = 'block';

                    // Show/hide SK Penlok file upload for admin based on status
                    if (data.status === 'disetujui') {
                         fileSKPenlokAdminInput.closest('.col-12').style.display = 'block';
                    } else {
                        fileSKPenlokAdminInput.closest('.col-12').style.display = 'none';
                    }

                } else {
                    // Hide admin fields for regular user
                    document.getElementById('adminStatusContainer').style.display = 'none';
                    document.getElementById('adminNotesContainer').style.display = 'none';
                    document.getElementById('noSkPenlokContainer').style.display = 'none';
                    document.getElementById('tanggalSkPenlokContainer').style.display = 'none';
                    fileSKPenlokAdminInput.closest('.col-12').style.display = 'none';
                }

                document.getElementById('inputLuasPenlok').value = data.luas_penlok || '';
                document.getElementById('inputDesaPenlok1').value = data.desa_penlok1 || '';
                document.getElementById('inputKecamatanPenlok1').value = data.kecamatan_penlok1 || '';
                document.getElementById('inputKabupatenPenlok1').value = data.kabupaten_penlok1 || '';
                document.getElementById('inputProvinsiPenlok1').value = data.provinsi_penlok1 || '';
                document.getElementById('inputDesaPenlok2').value = data.desa_penlok2 || '';
                document.getElementById('inputKecamatanPenlok2').value = data.kecamatan_penlok2 || '';
                document.getElementById('inputKabupatenPenlok2').value = data.kabupaten_penlok2 || '';
                document.getElementById('inputProvinsiPenlok2').value = data.provinsi_penlok2 || '';
                document.getElementById('inputDesaPenlok3').value = data.desa_penlok3 || '';
                document.getElementById('inputKecamatanPenlok3').value = data.kecamatan_penlok3 || '';
                document.getElementById('inputKabupatenPenlok3').value = data.kabupaten_penlok3 || '';
                document.getElementById('inputProvinsiPenlok3').value = data.provinsi_penlok3 || '';

                // Disable form if status is 'disetujui' for users (not admin)
                if (data.status === 'disetujui' && "<?php echo session()->get('role'); ?>" !== "admin") {
                    formPPKH.querySelectorAll('input, select, textarea').forEach(element => {
                        element.setAttribute('disabled', 'disabled');
                    });
                    document.getElementById('btnSimpanUpdate').style.display = 'none';
                } else {
                    formPPKH.querySelectorAll('input, select, textarea').forEach(element => {
                        element.removeAttribute('disabled');
                    });
                    document.getElementById('btnSimpanUpdate').style.display = 'block';
                }
            }

            // Handle form submission
            formPPKH.addEventListener('submit', async function (event) {
                event.preventDefault();

                const formData = new FormData(this);
                const id = document.getElementById('inputId').value;
                let url, method;

                if (id) {
                    url = `/update-lokasipim/${id}`;
                    method = 'POST'; // CodeIgniter uses POST for updates
                } else {
                    url = '/simpan-lokasipim';
                    method = 'POST';
                }

                // Handle 'jenis_ppkh_lainnya' if 'Lainnya' checkbox is checked
                const jenisPPKHLainnyaInput = document.getElementById('inputJenisPPKHLainnya');
                if (document.getElementById('lainnya').checked && jenisPPKHLainnyaInput.value.trim() !== '') {
                    // Add the 'Lainnya' value to the 'jenis_PPKH' array
                    let jenisPPKHArray = formData.getAll('jenis_PPKH[]');
                    // Remove the default 'Lainnya' if it exists and add the custom value
                    jenisPPKHArray = jenisPPKHArray.filter(item => item !== 'Lainnya');
                    jenisPPKHArray.push(jenisPPKHLainnyaInput.value.trim());
                    formData.delete('jenis_PPKH[]'); // Remove old entries
                    jenisPPKHArray.forEach(value => formData.append('jenis_PPKH[]', value)); // Append new ones
                } else if (!document.getElementById('lainnya').checked) {
                    // If 'Lainnya' checkbox is not checked, remove the custom input value
                    let jenisPPKHArray = formData.getAll('jenis_PPKH[]');
                    formData.delete('jenis_PPKH[]');
                    jenisPPKHArray.filter(item => item !== jenisPPKHLainnyaInput.value.trim()).forEach(value => formData.append('jenis_PPKH[]', value));
                }


                try {
                    const response = await fetch(url, {
                        method: method,
                        body: formData,
                    });
                    const result = await response.json();

                    if (result.status === 'success') {
                        showAlert('success', result.message);
                        clearForm();
                        // Assuming result.data contains the updated/new row
                        if (id) {
                            updateTableRow(result.data); // result.data should contain the updated row
                        } else {
                            addRowToTable(result.data); // result.data should contain the new row
                        }
                        formModal.hide(); // Hide modal on success
                    } else {
                        showAlert('danger', result.message || 'Terjadi kesalahan.');
                    }
                } catch (error) {
                    console.error('Error submitting form:', error);
                    showAlert('danger', 'Terjadi kesalahan saat mengirim data. Silakan coba lagi.');
                }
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
