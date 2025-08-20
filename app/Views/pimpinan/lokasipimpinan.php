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
                <?php
                // Logika ini mengasumsikan $data_lokasi sudah difilter di controller
                // hanya untuk data dengan status 'disetujui'.
                // Jika tidak, Anda bisa menambahkan filter di sini:
                // $filtered_data = array_filter($data_lokasi, fn($item) => $item['status'] === 'disetujui');
                // foreach ($filtered_data as $row):
                ?>
                <?php if (!empty($data_lokasi)): ?>
                    <?php foreach ($data_lokasi as $row): ?>
                        <tr data-id="<?= esc($row['id_rehabilitasi']) ?>" data-row='<?= esc(json_encode($row), 'attr') ?>'>
                            <td><?= esc($row['id_rehabilitasi']) ?></td>
                            <td><?= esc($row['nama_pemegang']) ?></td>
                            <td><?= esc($row['status']) ?></td>
                            <td>
                                <button class="btn btn-outline-success btn-sm me-2 btn-preview"><i class="fas fa-eye"></i> Preview</button>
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
                <form id="formPPKH" method="post" enctype="multipart/form-data">
                    <div class="modal-header">
                        <h5 class="modal-title" id="formModalLabel">Data Pengusulan Lokasi PPKH</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-3 flex-column">
                            <input type="hidden" name="id" id="inputId" />
                            <input type="hidden" name="status" id="inputStatus" value="disetujui" />

                            <div class="col-12">
                                <label for="inputemail" class="form-label">Email</label>
                                <input type="email" id="inputemail" name="email" placeholder="contoh@example.com" class="form-control" />
                            </div>
                            <div class="col-12">
                                <label for="inputNama" class="form-label">Nama Pemegang PPKH</label>
                                <input type="text" id="inputNama" name="nama_pemegang" placeholder="Nama Pemegang Persetujuan Penggunaan Kawasan Hutan (PPKH), PT/CV" class="form-control" />
                            </div>
                            <div class="col-12">
                                <label for="inputAlamatKantor" class="form-label">Alamat Kantor</label>
                                <input type="text" id="inputAlamatKantor" name="alamat_kantor" placeholder="Alamat lengkap kantor Anda" class="form-control" />
                            </div>
                            <div class="col-12">
                                <label for="inputNarahubung" class="form-label">Narahubung (PIC)</label>
                                <input type="text" id="inputNarahubung" name="narahubung" placeholder="Nama Narahubung (Contact Person)" class="form-control" />
                            </div>
                            <div class="col-12">
                                <label for="inputNomorHP" class="form-label">Nomor HP</label>
                                <input type="tel" id="inputNomorHP" name="nomor_HP" placeholder="Contoh: 081234567890" class="form-control" />
                            </div>

                            <div class="col-12">
                                <label class="form-label">Jenis PPKH</label>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="pertambangan" name="jenis_PPKH[]" value="Pertambangan">
                                    <label class="form-check-label" for="pertambangan">Pertambangan</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="infrastruktur" name="jenis_PPKH[]" value="Infrastruktur">
                                    <label class="form-check-label" for="infrastruktur">Infrastruktur (Jalan/Waduk/Bendungan/Irigasi/Jembatan/dll)</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="jaringan" name="jenis_PPKH[]" value="Jaringan">
                                    <label class="form-check-label" for="jaringan">Jaringan (Listrik/Telekomunikasi/dll)</label>
                                </div>
                                <div class="form-check d-flex align-items-center">
                                    <input class="form-check-input me-2" type="checkbox" id="lainnya" name="jenis_PPKH[]" value="Lainnya">
                                    <label class="form-check-label me-2" for="lainnya">Yang lain:</label>
                                    <input type="text" id="inputJenisPPKHLainnya" name="jenis_ppkh_lainnya" placeholder="Tuliskan jenis lainnya..." class="form-control flex-grow-1" style="max-width: 300px;">
                                </div>
                            </div>

                            <div class="col-12">
                                <label for="inputLuas" class="form-label">Luas PPKH (Ha)</label>
                                <input type="number" step="0.01" id="inputLuas" name="luas" placeholder="Luas dalam Hektar (Ha)" class="form-control" />
                            </div>
                            <div class="col-12">
                                <label for="inputNoSK" class="form-label">Nomor SK IPPKH</label>
                                <input type="text" id="inputNoSK" name="no_SK" placeholder="Nomor Surat Keputusan IPPKH" class="form-control" />
                            </div>
                            <div class="col-12">
                                <label for="inputTanggalSK" class="form-label">Tanggal SK PPKH</label>
                                <input type="date" id="inputTanggalSK" name="tanggal_SK" class="form-control" />
                            </div>
                            <div class="col-12">
                                <label for="inputLokasi" class="form-label">Lokasi PPKH</label>
                                <input type="text" id="inputLokasi" name="lokasi" placeholder="Lokasi Persetujuan Penggunaan Kawasan Hutan" class="form-control" />
                            </div>
                            <div class="col-12">
                                <label for="inputDesa" class="form-label">Desa</label>
                                <input type="text" id="inputDesa" name="desa" placeholder="Nama Desa" class="form-control" />
                            </div>
                            <div class="col-12">
                                <label for="inputKecamatan" class="form-label">Kecamatan</label>
                                <input type="text" id="inputKecamatan" name="kecamatan" placeholder="Nama Kecamatan" class="form-control" />
                            </div>
                            <div class="col-12">
                                <label for="inputKabupaten" class="form-label">Kabupaten</label>
                                <input type="text" id="inputKabupaten" name="kabupaten" placeholder="Nama Kabupaten" class="form-control" />
                            </div>
                            <div class="col-12">
                                <label for="inputProvinsi" class="form-label">Provinsi</label>
                                <input type="text" id="inputProvinsi" name="provinsi" placeholder="Nama Provinsi" class="form-control" />
                            </div>
                            <div class="col-12">
                                <label for="file_SK_input" class="form-label">Mohon Unggah File PDF SK PPKH Anda</label>
                                <input type="file" id="file_SK_input" name="file_sk" accept=".pdf" class="form-control" />
                                <small id="currentFileSK" class="form-text text-muted mt-2 d-block"></small>
                            </div>
                            <div class="col-12">
                                <label for="peta_PPKH_input" class="form-label">Mohon Unggah Peta PPKH Anda (PDF/SHP)</label>
                                <input type="file" id="peta_PPKH_input" name="peta_PPKH" accept=".pdf,.shp" class="form-control" />
                                <small id="currentPetaPPKH" class="form-text text-muted mt-2 d-block"></small>
                            </div>

                            <hr class="my-4">
                            <h5 class="modal-title">Data Penlok (Penetapan Lokasi)</h5>

                            <div class="col-12">
                                <label for="inputNoSuratUsulanPenlok" class="form-label">Nomor Surat Usulan Penlok</label>
                                <input type="text" id="inputNoSuratUsulanPenlok" name="no_surat_usulan_penlok" placeholder="Nomor Surat Usulan Penlok" class="form-control" />
                            </div>
                            <div class="col-12">
                                <label for="inputTanggalSuratUsulanPenlok" class="form-label">Tanggal Surat Usulan Penlok</label>
                                <input type="date" id="inputTanggalSuratUsulanPenlok" name="tanggal_surat_usulan_penlok" class="form-control" />
                            </div>
                            <div class="col-12">
                                <label for="file_surat_usulan_penlok_input" class="form-label">Mohon Upload Surat Usulan Penlok Anda (PDF)</label>
                                <input type="file" id="file_surat_usulan_penlok_input" name="file_surat_usulan_penlok" accept=".pdf" class="form-control" />
                                <small id="currentFileSuratUsulanPenlok" class="form-text text-muted mt-2 d-block"></small>
                            </div>
                            <div class="col-12">
                                <label for="inputLuasPenlok" class="form-label">Luas Penlok (Ha)</label>
                                <input type="number" step="0.01" id="inputLuasPenlok" name="luas_penlok" placeholder="Luas Penlok dalam Hektar (Ha)" class="form-control" />
                            </div>
                            <div class="col-12">
                                <label for="inputDesaPenlok1" class="form-label">Desa Lokasi Penlok 1</label>
                                <input type="text" id="inputDesaPenlok1" name="desa_penlok1" placeholder="Nama Desa Lokasi Penlok 1" class="form-control" />
                            </div>
                            <div class="col-12">
                                <label for="inputKecamatanPenlok1" class="form-label">Kecamatan Lokasi Penlok 1</label>
                                <input type="text" id="inputKecamatanPenlok1" name="kecamatan_penlok1" placeholder="Nama Kecamatan Lokasi Penlok 1" class="form-control" />
                            </div>
                            <div class="col-12">
                                <label for="inputKabupatenPenlok1" class="form-label">Kabupaten Lokasi Penlok 1</label>
                                <input type="text" id="inputKabupatenPenlok1" name="kabupaten_penlok1" placeholder="Nama Kabupaten Lokasi Penlok 1" class="form-control" />
                            </div>
                            <div class="col-12">
                                <label for="inputProvinsiPenlok1" class="form-label">Provinsi Lokasi Penlok 1</label>
                                <input type="text" id="inputProvinsiPenlok1" name="provinsi_penlok1" placeholder="Nama Provinsi Lokasi Penlok 1" class="form-control" />
                            </div>
                            <div class="col-12">
                                <label for="inputDesaPenlok2" class="form-label">Desa Penlok 2</label>
                                <input type="text" id="inputDesaPenlok2" name="desa_penlok2" placeholder="Nama Desa Penlok 2" class="form-control" />
                            </div>
                            <div class="col-12">
                                <label for="inputKecamatanPenlok2" class="form-label">Kecamatan Penlok 2</label>
                                <input type="text" id="inputKecamatanPenlok2" name="kecamatan_penlok2" placeholder="Nama Kecamatan Penlok 2" class="form-control" />
                            </div>
                            <div class="col-12">
                                <label for="inputKabupatenPenlok2" class="form-label">Kabupaten Penlok 2</label>
                                <input type="text" id="inputKabupatenPenlok2" name="kabupaten_penlok2" placeholder="Nama Kabupaten Penlok 2" class="form-control" />
                            </div>
                            <div class="col-12">
                                <label for="inputProvinsiPenlok2" class="form-label">Provinsi Penlok 2</label>
                                <input type="text" id="inputProvinsiPenlok2" name="provinsi_penlok2" placeholder="Nama Provinsi Penlok 2" class="form-control" />
                            </div>
                            <div class="col-12">
                                <label for="inputDesaPenlok3" class="form-label">Desa Penlok 3</label>
                                <input type="text" id="inputDesaPenlok3" name="desa_penlok3" placeholder="Nama Desa Penlok 3" class="form-control" />
                            </div>
                            <div class="col-12">
                                <label for="inputKecamatanPenlok3" class="form-label">Kecamatan Penlok 3</label>
                                <input type="text" id="inputKecamatanPenlok3" name="kecamatan_penlok3" placeholder="Nama Kecamatan Penlok 3" class="form-control" />
                            </div>
                            <div class="col-12">
                                <label for="inputKabupatenPenlok3" class="form-label">Kabupaten Penlok 3</label>
                                <input type="text" id="inputKabupatenPenlok3" name="kabupaten_penlok3" placeholder="Nama Kabupaten Penlok 3" class="form-control" />
                            </div>
                            <div class="col-12">
                                <label for="inputProvinsiPenlok3" class="form-label">Provinsi Penlok 3</label>
                                <input type="text" id="inputProvinsiPenlok3" name="provinsi_penlok3" placeholder="Nama Provinsi Penlok 3" class="form-control" />
                            </div>
                            
                            <div class="col-12" id="noSkPenlokContainer">
                                <label for="inputNoSKPenlok" class="form-label">Nomor SK Penlok</label>
                                <input type="text" id="inputNoSKPenlok" name="no_sk_penlok" placeholder="Nomor SK Penlok" class="form-control" />
                            </div>
                            <div class="col-12" id="tanggalSkPenlokContainer">
                                <label for="inputTanggalSKPenlok" class="form-label">Tanggal SK Penlok</label>
                                <input type="date" id="inputTanggalSKPenlok" name="tanggal_sk_penlok" class="form-control" />
                            </div>
                             <div class="col-12" id="fileSkPenlokContainer">
                                <label for="file_sk_penlok_input_admin" class="form-label">Mohon Unggah File SK Penlok (PDF/SHP)</label>
                                <input type="file" id="file_sk_penlok_input_admin" name="file_sk_penlok" accept=".pdf,.shp" class="form-control" />
                                <small id="currentFileSKPenlokAdmin" class="form-text text-muted mt-2 d-block"></small>
                            </div>
                            
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-primary" id="btnSimpanUpdate">Simpan Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="previewModal" tabindex="-1" aria-labelledby="previewModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-md">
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


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const userRole = "<?php echo session()->get('status_user'); ?>";
            const formModal = new bootstrap.Modal(document.getElementById('formModal'));
            const previewModal = new bootstrap.Modal(document.getElementById('previewModal'));
            const formPPKH = document.getElementById('formPPKH');
            const btnTambahData = document.getElementById('btnTambahData');
            const dataTabel = document.getElementById('dataTabel');
            const noDataRow = document.getElementById('noDataRow');
            const inputStatus = document.getElementById('inputStatus');
            const fileSkPenlokAdminInput = document.getElementById('file_sk_penlok_input_admin');
            const noSkPenlokContainer = document.getElementById('noSkPenlokContainer');
            const tanggalSkPenlokContainer = document.getElementById('tanggalSkPenlokContainer');
            const fileSkPenlokContainer = document.getElementById('fileSkPenlokContainer');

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
                }, 5000);
            }

            function clearForm() {
                formPPKH.reset();
                document.getElementById('inputId').value = '';
                document.getElementById('formModalLabel').innerText = 'Data Pengusulan Lokasi PPKH';
                document.getElementById('currentFileSK').innerHTML = '';
                document.getElementById('currentPetaPPKH').innerHTML = '';
                document.getElementById('currentFileSuratUsulanPenlok').innerHTML = '';
                document.getElementById('currentFileSKPenlokAdmin').innerHTML = '';
                
                document.querySelectorAll('input[name="jenis_PPKH[]"]').forEach(checkbox => {
                    checkbox.checked = false;
                });
                document.getElementById('inputJenisPPKHLainnya').value = '';
                document.getElementById('inputJenisPPKHLainnya').style.display = 'none';
                
                formPPKH.querySelectorAll('input, select, textarea, button[type="submit"]').forEach(element => {
                    element.removeAttribute('disabled');
                });
                document.getElementById('btnSimpanUpdate').style.display = 'block';
            }

            function addRowToTable(data) {
                const newRow = document.createElement('tr');
                newRow.setAttribute('data-id', data.id_rehabilitasi);
                newRow.setAttribute('data-row', JSON.stringify(data));
                
                let actionButtons = `<button class="btn btn-outline-success btn-sm me-2 btn-preview"><i class="fas fa-eye"></i> Preview</button>`;

                newRow.innerHTML = `
                    <td>${data.id_rehabilitasi}</td>
                    <td>${data.nama_pemegang}</td>
                    <td>${data.status}</td>
                    <td>${actionButtons}</td>
                `;
                if (noDataRow) noDataRow.remove();
                dataTabel.appendChild(newRow);
                attachEventListenersToRow(newRow);
            }

            function updateTableRow(data) {
                let row = dataTabel.querySelector(`tr[data-id="${data.id_rehabilitasi}"]`);
                if (row) {
                    row.querySelector('td:nth-child(2)').innerText = data.nama_pemegang;
                    row.querySelector('td:nth-child(3)').innerText = data.status;
                    row.setAttribute('data-row', JSON.stringify(data));
                } else {
                    addRowToTable(data);
                }
            }

           function attachEventListenersToRow(row) {
    row.querySelector('.btn-preview').addEventListener('click', function () {
        const id = this.closest('tr').dataset.id;
        fetch(`/getlokasiDataPim/${id}`)
            .then(response => response.json())
            .then(res => { 
                const data = res.data;

                if (res.error) {
                    showAlert('danger', res.error);
                    return;
                }

                let statusSectionHtml = '';
                if (data.status) {
                    statusSectionHtml += `
                        <h5 class="preview-section-title">Status dan Catatan</h5>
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
                    statusSectionHtml += `</div>`;
                }

                const jenisPPKHText = data.jenis_PPKH || '-';

                let previewHtml = `
                    <div class="row">
                        <div class="col-12 preview-field"><div class="preview-field-label">ID Rehabilitasi</div><div class="preview-field-value">${data.id_rehabilitasi || '-'}</div></div>
                        <div class="col-12 preview-field"><div class="preview-field-label">Nama Pemegang</div><div class="preview-field-value">${data.nama_pemegang || '-'}</div></div>
                        <div class="col-12 preview-field"><div class="preview-field-label">Email</div><div class="preview-field-value">${data.email || '-'}</div></div>
                        <div class="col-12 preview-field"><div class="preview-field-label">Alamat Kantor</div><div class="preview-field-value">${data.alamat_kantor || '-'}</div></div>
                        <div class="col-12 preview-field"><div class="preview-field-label">Narahubung</div><div class="preview-field-value">${data.narahubung || '-'}</div></div>
                        <div class="col-12 preview-field"><div class="preview-field-label">Nomor HP</div><div class="preview-field-value">${data.nomor_HP || '-'}</div></div>
                        <div class="col-12 preview-field"><div class="preview-field-label">Jenis PPKH</div><div class="preview-field-value">${jenisPPKHText}</div></div>
                        <div class="col-12 preview-field"><div class="preview-field-label">Luas PPKH (Ha)</div><div class="preview-field-value">${data.luas || '-'}</div></div>
                        <div class="col-12 preview-field"><div class="preview-field-label">Lokasi PPKH</div><div class="preview-field-value">${data.lokasi || '-'}</div></div>
                        <div class="col-12 preview-field"><div class="preview-field-label">Desa</div><div class="preview-field-value">${data.desa || '-'}</div></div>
                        <div class="col-12 preview-field"><div class="preview-field-label">Kecamatan</div><div class="preview-field-value">${data.kecamatan || '-'}</div></div>
                        <div class="col-12 preview-field"><div class="preview-field-label">Kabupaten</div><div class="preview-field-value">${data.kabupaten || '-'}</div></div>
                        <div class="col-12 preview-field"><div class="preview-field-label">Provinsi</div><div class="preview-field-value">${data.provinsi || '-'}</div></div>
                        <div class="col-12 preview-field"><div class="preview-field-label">Nomor SK</div><div class="preview-field-value">${data.no_SK || '-'}</div></div>
                        <div class="col-12 preview-field"><div class="preview-field-label">Tanggal SK</div><div class="preview-field-value">${data.tanggal_SK || '-'}</div></div>
                        <div class="col-12 preview-field"><div class="preview-field-label">File SK PPKH</div><div class="preview-field-value">${data.file_sk ? `<a href="/uploads/${data.file_sk}" target="_blank">Lihat File</a>` : 'Tidak ada file'}</div></div>
                        <div class="col-12 preview-field"><div class="preview-field-label">Peta PPKH</div><div class="preview-field-value">${data.peta_PPKH ? `<a href="/uploads/${data.peta_PPKH}" target="_blank">Lihat Peta</a>` : 'Tidak ada file'}</div></div>
                    </div>
                    <h5 class="preview-section-title">Data Penlok</h5>
                    <div class="row">
                        <div class="col-12 preview-field"><div class="preview-field-label">Nomor Surat Usulan Penlok</div><div class="preview-field-value">${data.no_surat_usulan_penlok || '-'}</div></div>
                        <div class="col-12 preview-field"><div class="preview-field-label">Tanggal Surat Usulan Penlok</div><div class="preview-field-value">${data.tanggal_surat_usulan_penlok || '-'}</div></div>
                        <div class="col-12 preview-field"><div class="preview-field-label">File Surat Usulan Penlok</div><div class="preview-field-value">${data.file_surat_usulan_penlok ? `<a href="/uploads/${data.file_surat_usulan_penlok}" target="_blank">Lihat File</a>` : 'Tidak ada file'}</div></div>
                        <div class="col-12 preview-field"><div class="preview-field-label">Luas Penlok (Ha)</div><div class="preview-field-value">${data.luas_penlok || '-'}</div></div>
                        <div class="col-12 preview-field"><div class="preview-field-label">Desa Penlok 1</div><div class="preview-field-value">${data.desa_penlok1 || '-'}</div></div>
                        <div class="col-12 preview-field"><div class="preview-field-label">Kecamatan Penlok 1</div><div class="preview-field-value">${data.kecamatan_penlok1 || '-'}</div></div>
                        <div class="col-12 preview-field"><div class="preview-field-label">Kabupaten Penlok 1</div><div class="preview-field-value">${data.kabupaten_penlok1 || '-'}</div></div>
                        <div class="col-12 preview-field"><div class="preview-field-label">Provinsi Penlok 1</div><div class="preview-field-value">${data.provinsi_penlok1 || '-'}</div></div>
                        <div class="col-12 preview-field"><div class="preview-field-label">Desa Penlok 2</div><div class="preview-field-value">${data.desa_penlok2 || '-'}</div></div>
                        <div class="col-12 preview-field"><div class="preview-field-label">Kecamatan Penlok 2</div><div class="preview-field-value">${data.kecamatan_penlok2 || '-'}</div></div>
                        <div class="col-12 preview-field"><div class="preview-field-label">Kabupaten Penlok 2</div><div class="preview-field-value">${data.kabupaten_penlok2 || '-'}</div></div>
                        <div class="col-12 preview-field"><div class="preview-field-label">Provinsi Penlok 2</div><div class="preview-field-value">${data.provinsi_penlok2 || '-'}</div></div>
                        <div class="col-12 preview-field"><div class="preview-field-label">Desa Penlok 3</div><div class="preview-field-value">${data.desa_penlok3 || '-'}</div></div>
                        <div class="col-12 preview-field"><div class="preview-field-label">Kecamatan Penlok 3</div><div class="preview-field-value">${data.kecamatan_penlok3 || '-'}</div></div>
                        <div class="col-12 preview-field"><div class="preview-field-label">Kabupaten Penlok 3</div><div class="preview-field-value">${data.kabupaten_penlok3 || '-'}</div></div>
                        <div class="col-12 preview-field"><div class="preview-field-label">Provinsi Penlok 3</div><div class="preview-field-value">${data.provinsi_penlok3 || '-'}</div></div>
                    </div>
                    ${statusSectionHtml}
                `;
                document.getElementById('previewModalBody').innerHTML = previewHtml;
                previewModal.show();
            })
            .catch(error => {
                console.error('Error fetching data for preview:', error);
                showAlert('danger', 'Terjadi kesalahan saat mengambil data preview.');
            });
    });
}
            document.querySelectorAll('#dataTabel tr').forEach(row => {
                if(row.id !== 'noDataRow') attachEventListenersToRow(row);
            });

            if (btnTambahData) {
                btnTambahData.addEventListener('click', function () {
                    clearForm();
                    document.getElementById('formModalLabel').innerText = 'Tambah Data Baru';
                    // Tampilkan field SK Penlok pada form tambah data
                    noSkPenlokContainer.style.display = 'block';
                    tanggalSkPenlokContainer.style.display = 'block';
                    fileSkPenlokContainer.style.display = 'block';
                    formModal.show();
                });
            }

            formPPKH.addEventListener('submit', async function (event) {
                event.preventDefault();

                const formData = new FormData(this);
                const id = document.getElementById('inputId').value;
                const url = id ? `/update-lokasipim/${id}` : '/simpan-lokasipim';

                try {
                    const response = await fetch(url, {
                        method: 'POST',
                        body: formData,
                    });
                    const result = await response.json();

                    if (result.status === 'success') {
                        showAlert('success', result.message);
                        updateTableRow(result.data);
                        formModal.hide();
                    } else {
                        showAlert('danger', result.message || 'Terjadi kesalahan.');
                    }
                } catch (error) {
                    console.error('Error submitting form:', error);
                    showAlert('danger', 'Terjadi kesalahan saat mengirim data. Silakan coba lagi.');
                }
            });
        });
    </script>
</body>
</html>