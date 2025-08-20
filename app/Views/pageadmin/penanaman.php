<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Penanaman</title>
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
    <?php if (!empty($penanamanList)): ?>
        <?php foreach ($penanamanList as $row): ?>
            <tr data-id="<?= esc($row['id_penanaman']) ?>" data-row='<?= esc(json_encode($row), 'attr') ?>'>
                <td><?= esc($row['id_rehabilitasi'] ?? '') ?></td>
                <td><?= esc($row['nama_pemegang'] ?? '') ?></td>
                <td><?= esc(ucfirst($row['status'] ?? '')) ?></td>
                <td>
                    <button class="btn btn-outline-success btn-sm me-2 btn-preview" data-id="<?= esc($row['id_penanaman']) ?>"><i class="fas fa-eye"></i> Preview</button>
                    <?php if (session()->get('role') === 'admin'): ?>
                        <button class="btn btn-outline-success btn-sm me-2 btn-edit" data-id="<?= esc($row['id_penanaman']) ?>"><i class="fas fa-edit"></i> Edit</button>
                    <?php elseif (isset($row['status']) && $row['status'] === 'belum lengkap'): ?>
                        <button class="btn btn-outline-success btn-sm me-2 btn-edit" data-id="<?= esc($row['id_penanaman']) ?>"><i class="fas fa-redo"></i> Revisi Data</button>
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
        <div class="modal-dialog modal-xl"> <div class="modal-content">
                <form id="formPenanaman" method="post" enctype="multipart/form-data">
                    <div class="modal-header">
                        <h5 class="modal-title" id="formModalLabel">Data Penanaman</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-3">
                            <input type="hidden" name="id" id="inputId" />
                            <input type="hidden" name="user_id" id="inputUserId" value="<?= session()->get('id') ?>" />

                           <div class="col-12" id="rehabilitasiDropdownContainer">
                                <label for="inputIdRehabilitasi" class="form-label">ID Rehabilitasi (Lokasi)</label>
                                <select id="inputIdRehabilitasi" name="id_rehabilitasi" class="form-control">
                                    <option value="">Pilih Lokasi Rehabilitasi</option>
                                    <?php foreach ($lokasiApprovedList as $lokasi): ?>
                                        <option value="<?= esc($lokasi['id_rehabilitasi']) ?>">
                                            <?= esc($lokasi['id_rehabilitasi']) ?> - <?= esc($lokasi['nama_pemegang']) ?>
                                            <?php if (!empty($lokasi['lengkap_id_acara_list'])): ?>
                                                (Status data berita acara: lengkap)
                                            <?php endif; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <small class="form-text text-muted">Pilih lokasi yang sudah disetujui.</small>
                            </div>

                            <!-- New container for read-only rehabilitasi info -->
                            <div class="col-12" id="rehabilitasiInfoDisplay" style="display: none;">
                                <div class="preview-field">
                                    <span class="preview-field-label">ID Rehabilitasi:</span>
                                    <span class="preview-field-value" id="displayIdRehabilitasi"></span>
                                </div>
                                <div class="preview-field">
                                    <span class="preview-field-label">Nama Pemegang Lokasi:</span>
                                    <span class="preview-field-value" id="displayNamePemegang"></span>
                                </div>
                            </div>

                            <hr class="my-4">
                            <h5 class="modal-title preview-section-title">Blok 1</h5>
                            <div class="col-12">
                                <label for="inputThnTanamBlok1" class="form-label">Tahun Penanaman (PO) Blok 1</label>
                                <input type="number" id="inputThnTanamBlok1" name="thn_tanam_blok1" placeholder="Contoh: 2023" class="form-control" max="<?= date('Y') + 1 ?>"/>
                            </div>
                            <div class="col-12">
                                <label for="inputLuasTanamHaBlok1" class="form-label">Luas Penanaman (PO) (Ha) Blok 1</label>
                                <input type="number" step="0.01" id="inputLuasTanamHaBlok1" name="luas_tanam_ha_blok1" placeholder="Contoh: 12.5" class="form-control" min="0"/>
                            </div>
                            <div class="col-12">
                                <label for="inputDesaBlok1" class="form-label">Desa Blok 1</label>
                                <input type="text" id="inputDesaBlok1" name="desa_blok1" placeholder="Nama Desa Blok 1" class="form-control"/>
                            </div>
                            <div class="col-12">
                                <label for="inputKecamatanBlok1" class="form-label">Kecamatan Blok 1</label>
                                <input type="text" id="inputKecamatanBlok1" name="kecamatan_blok1" placeholder="Nama Kecamatan Blok 1" class="form-control"/>
                            </div>
                            <div class="col-12">
                                <label for="inputKabupatenBlok1" class="form-label">Kabupaten Blok 1</label>
                                <input type="text" id="inputKabupatenBlok1" name="kabupaten_blok1" placeholder="Nama Kabupaten Blok 1" class="form-control"/>
                            </div>
                            <div class="col-12">
                                <label for="inputProvinsiBlok1" class="form-label">Provinsi Blok 1</label>
                                <input type="text" id="inputProvinsiBlok1" name="provinsi_blok1" placeholder="Nama Provinsi Blok 1" class="form-control"/>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Fungsi Kawasan Hutan Blok 1</label>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="fungsi_kh_blok1[]" value="Hutan Lindung" id="fungsiKhBlok1_hl">
                                    <label class="form-check-label" for="fungsiKhBlok1_hl">
                                        Hutan Lindung
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="fungsi_kh_blok1[]" value="Hutan Produksi" id="fungsiKhBlok1_hp">
                                    <label class="form-check-label" for="fungsiKhBlok1_hp">
                                        Hutan Produksi
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="fungsi_kh_blok1[]" value="Hutan Produksi Tetap" id="fungsiKhBlok1_hpt">
                                    <label class="form-check-label" for="fungsiKhBlok1_hpt">
                                        Hutan Produksi Tetap
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="fungsi_kh_blok1[]" value="Hutan Konservasi" id="fungsiKhBlok1_hk">
                                    <label class="form-check-label" for="fungsiKhBlok1_hk">
                                        Hutan Konservasi
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="fungsi_kh_blok1[]" value="Yang lain" id="fungsiKhBlok1_other">
                                    <label class="form-check-label" for="fungsiKhBlok1_other">
                                        Yang lain:
                                    </label>
                                    <input type="text" class="form-control mt-2" id="fungsiKhBlok1_other_text" name="fungsi_kh_blok1_other_text" placeholder="Sebutkan fungsi lain"/>
                                </div>
                            </div>
                            <div class="col-12">
                                <label for="inputNamaKhBlok1" class="form-label">Nama Kawasan Hutan Blok 1</label>
                                <input type="text" id="inputNamaKhBlok1" name="nama_kh_blok1" placeholder="Nama Kawasan Hutan Blok 1" class="form-control"/>
                            </div>
                            <div class="col-12">
                                <label for="inputLinkFotoBlok1" class="form-label">Link Foto Geotagging Tanaman P0 Blok 1</label>
                                <input type="url" id="inputLinkFotoBlok1" name="link_foto_blok1" placeholder="http://example.com/foto1.jpg" class="form-control"/>
                            </div>
                            <div class="col-12">
                                <label for="inputMonFreqThnBlok1" class="form-label">Dalam satu tahun berapa kali monitoring yang dilakukan (Blok 1)</label>
                                <input type="number" id="inputMonFreqThnBlok1" name="mon_freq_thn_blok1" placeholder="Contoh: 2" class="form-control" min="0"/>
                            </div>
                            <div class="col-12">
                                <label for="inputNoSuratMohonPoBlok1" class="form-label">Nomor Surat Permohonan Monitoring P0 (Blok 1)</label>
                                <input type="text" id="inputNoSuratMohonPoBlok1" name="no_surat_mohon_po_blok1" placeholder="Nomor Surat Permohonan" class="form-control"/>
                            </div>
                            <div class="col-12">
                                <label for="inputTglSuratMohonPoBlok1" class="form-label">Tanggal Surat Permohonan Monitoring (Blok 1)</label>
                                <input type="date" id="inputTglSuratMohonPoBlok1" name="tgl_surat_mohon_po_blok1" class="form-control"/>
                            </div>
                            <div class="col-12">
                                <label for="fileSuratMohonPoBlok1Input" class="form-label">Upload Surat Permohonan Monitoring P0 Anda (PDF) (Blok 1)</label>
                                <input type="file" id="fileSuratMohonPoBlok1Input" name="file_surat_mohon_po_blok1" accept=".pdf,.doc,.docx" class="form-control"/>
                                <small id="currentFileSuratMohonPoBlok1" class="form-text text-muted mt-2 d-block"></small>
                            </div>
                            <div class="col-12">
                                <label for="inputNoBaMonPoBlok1" class="form-label">Nomor BA Hasil Monitoring (Blok 1)</label>
                                <input type="text" id="inputNoBaMonPoBlok1" name="no_ba_mon_po_blok1" placeholder="Nomor BA Hasil Monitoring" class="form-control"/>
                            </div>
                            <div class="col-12">
                                <label for="inputTglBaMonPoBlok1" class="form-label">Tanggal BA Hasil Monitoring (Blok 1)</label>
                                <input type="date" id="inputTglBaMonPoBlok1" name="tgl_ba_mon_po_blok1" class="form-control"/>
                            </div>
                            <div class="col-12">
                                <label for="fileBaMonPoBlok1Input" class="form-label">Upload File PDF BA Hasil Monitoring P0 Anda (Blok 1)</label>
                                <input type="file" id="fileBaMonPoBlok1Input" name="file_ba_mon_po_blok1" accept=".pdf,.doc,.docx" class="form-control"/>
                                <small id="currentFileBaMonPoBlok1" class="form-text text-muted mt-2 d-block"></small>
                            </div>

                            <hr class="my-4">
                            <h5 class="modal-title preview-section-title">Blok 2</h5>
                            <div class="col-12">
                                <label for="inputThnTanamBlok2" class="form-label">Tahun Penanaman (PO) Blok 2</label>
                                <input type="number" id="inputThnTanamBlok2" name="thn_tanam_blok2" placeholder="Contoh: 2023" class="form-control"  max="<?= date('Y') + 1 ?>"/>
                            </div>
                            <div class="col-12">
                                <label for="inputLuasTanamHaBlok2" class="form-label">Luas Penanaman (PO) (Ha) Blok 2</label>
                                <input type="number" step="0.01" id="inputLuasTanamHaBlok2" name="luas_tanam_ha_blok2" placeholder="Contoh: 12.5" class="form-control" min="0"/>
                            </div>
                            <div class="col-12">
                                <label for="inputDesaBlok2" class="form-label">Desa Blok 2</label>
                                <input type="text" id="inputDesaBlok2" name="desa_blok2" placeholder="Nama Desa Blok 2" class="form-control"/>
                            </div>
                            <div class="col-12">
                                <label for="inputKecamatanBlok2" class="form-label">Kecamatan Blok 2</label>
                                <input type="text" id="inputKecamatanBlok2" name="kecamatan_blok2" placeholder="Nama Kecamatan Blok 2" class="form-control"/>
                            </div>
                            <div class="col-12">
                                <label for="inputKabupatenBlok2" class="form-label">Kabupaten Blok 2</label>
                                <input type="text" id="inputKabupatenBlok2" name="kabupaten_blok2" placeholder="Nama Kabupaten Blok 2" class="form-control"/>
                            </div>
                            <div class="col-12">
                                <label for="inputProvinsiBlok2" class="form-label">Provinsi Blok 2</label>
                                <input type="text" id="inputProvinsiBlok2" name="provinsi_blok2" placeholder="Nama Provinsi Blok 2" class="form-control"/>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Fungsi Kawasan Hutan Blok 2</label>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="fungsi_kh_blok2[]" value="Hutan Lindung" id="fungsiKhBlok2_hl">
                                    <label class="form-check-label" for="fungsiKhBlok2_hl">
                                        Hutan Lindung
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="fungsi_kh_blok2[]" value="Hutan Produksi" id="fungsiKhBlok2_hp">
                                    <label class="form-check-label" for="fungsiKhBlok2_hp">
                                        Hutan Produksi
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="fungsi_kh_blok2[]" value="Hutan Produksi Tetap" id="fungsiKhBlok2_hpt">
                                    <label class="form-check-label" for="fungsiKhBlok2_hpt">
                                        Hutan Produksi Tetap
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="fungsi_kh_blok2[]" value="Hutan Konservasi" id="fungsiKhBlok2_hk">
                                    <label class="form-check-label" for="fungsiKhBlok2_hk">
                                        Hutan Konservasi
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="fungsi_kh_blok2[]" value="Yang lain" id="fungsiKhBlok2_other">
                                    <label class="form-check-label" for="fungsiKhBlok2_other">
                                        Yang lain:
                                    </label>
                                    <input type="text" class="form-control mt-2" id="fungsiKhBlok2_other_text" name="fungsi_kh_blok2_other_text" placeholder="Sebutkan fungsi lain"/>
                                </div>
                            </div>
                            <div class="col-12">
                                <label for="inputNamaKhBlok2" class="form-label">Nama Kawasan Hutan Blok 2</label>
                                <input type="text" id="inputNamaKhBlok2" name="nama_kh_blok2" placeholder="Nama Kawasan Hutan Blok 2" class="form-control"/>
                            </div>
                            <div class="col-12">
                                <label for="inputLinkFotoBlok2" class="form-label">Link Foto Geotagging Tanaman P0 Blok 2</label>
                                <input type="url" id="inputLinkFotoBlok2" name="link_foto_blok2" placeholder="http://example.com/foto2.jpg" class="form-control"/>
                            </div>
                            <div class="col-12">
                                <label for="inputMonFreqThnBlok2" class="form-label">Dalam satu tahun berapa kali monitoring yang dilakukan (Blok 2)</label>
                                <input type="number" id="inputMonFreqThnBlok2" name="mon_freq_thn_blok2" placeholder="Contoh: 2" class="form-control" min="0"/>
                            </div>
                            <div class="col-12">
                                <label for="inputNoSuratMohonPoBlok2" class="form-label">Nomor Surat Permohonan Monitoring P0 (Blok 2)</label>
                                <input type="text" id="inputNoSuratMohonPoBlok2" name="no_surat_mohon_po_blok2" placeholder="Nomor Surat Permohonan" class="form-control"/>
                            </div>
                            <div class="col-12">
                                <label for="inputTglSuratMohonPoBlok2" class="form-label">Tanggal Surat Permohonan Monitoring (Blok 2)</label>
                                <input type="date" id="inputTglSuratMohonPoBlok2" name="tgl_surat_mohon_po_blok2" class="form-control"/>
                            </div>
                            <div class="col-12">
                                <label for="fileSuratMohonPoBlok2Input" class="form-label">Upload Surat Permohonan Monitoring P0 Anda (PDF) (Blok 2)</label>
                                <input type="file" id="fileSuratMohonPoBlok2Input" name="file_surat_mohon_po_blok2" accept=".pdf,.doc,.docx" class="form-control"/>
                                <small id="currentFileSuratMohonPoBl2" class="form-text text-muted mt-2 d-block"></small>
                            </div>
                            <div class="col-12">
                                <label for="inputNoBaMonPoBlok2" class="form-label">Nomor BA Hasil Monitoring (Blok 2)</label>
                                <input type="text" id="inputNoBaMonPoBlok2" name="no_ba_mon_po_blok2" placeholder="Nomor BA Hasil Monitoring" class="form-control"/>
                            </div>
                            <div class="col-12">
                                <label for="inputTglBaMonPoBlok2" class="form-label">Tanggal BA Hasil Monitoring (Blok 2)</label>
                                <input type="date" id="inputTglBaMonPoBlok2" name="tgl_ba_mon_po_blok2" class="form-control"/>
                            </div>
                            <div class="col-12">
                                <label for="fileBaMonPoBlok2Input" class="form-label">Upload File PDF BA Hasil Monitoring P0 Anda (Blok 2)</label>
                                <input type="file" id="fileBaMonPoBlok2Input" name="file_ba_mon_po_blok2" accept=".pdf,.doc,.docx" class="form-control"/>
                                <small id="currentFileBaMonPoBlok2" class="form-text text-muted mt-2 d-block"></small>
                            </div>

                            <hr class="my-4">
                            <h5 class="modal-title preview-section-title">Blok 3</h5>
                            <div class="col-12">
                                <label for="inputThnTanamBlok3" class="form-label">Tahun Penanaman (PO) Blok 3</label>
                                <input type="number" id="inputThnTanamBlok3" name="thn_tanam_blok3" placeholder="Contoh: 2023" class="form-control" max="<?= date('Y') + 1 ?>"/>
                            </div>
                            <div class="col-12">
                                <label for="inputLuasTanamHaBlok3" class="form-label">Luas Penanaman (PO) (Ha) Blok 3</label>
                                <input type="number" step="0.01" id="inputLuasTanamHaBlok3" name="luas_tanam_ha_blok3" placeholder="Contoh: 12.5" class="form-control" min="0"/>
                            </div>
                            <div class="col-12">
                                <label for="inputDesaBlok3" class="form-label">Desa Blok 3</label>
                                <input type="text" id="inputDesaBlok3" name="desa_blok3" placeholder="Nama Desa Blok 3" class="form-control"/>
                            </div>
                            <div class="col-12">
                                <label for="inputKecamatanBlok3" class="form-label">Kecamatan Blok 3</label>
                                <input type="text" id="inputKecamatanBlok3" name="kecamatan_blok3" placeholder="Nama Kecamatan Blok 3" class="form-control"/>
                            </div>
                            <div class="col-12">
                                <label for="inputKabupatenBlok3" class="form-label">Kabupaten Blok 3</label>
                                <input type="text" id="inputKabupatenBlok3" name="kabupaten_blok3" placeholder="Nama Kabupaten Blok 3" class="form-control"/>
                            </div>
                            <div class="col-12">
                                <label for="inputProvinsiBlok3" class="form-label">Provinsi Blok 3</label>
                                <input type="text" id="inputProvinsiBlok3" name="provinsi_blok3" placeholder="Nama Provinsi Blok 3" class="form-control"/>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Fungsi Kawasan Hutan Blok 3</label>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="fungsi_kh_blok3[]" value="Hutan Lindung" id="fungsiKhBlok3_hl">
                                    <label class="form-check-label" for="fungsiKhBlok3_hl">
                                        Hutan Lindung
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="fungsi_kh_blok3[]" value="Hutan Produksi" id="fungsiKhBlok3_hp">
                                    <label class="form-check-label" for="fungsiKhBlok3_hp">
                                        Hutan Produksi
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="fungsi_kh_blok3[]" value="Hutan Produksi Tetap" id="fungsiKhBlok3_hpt">
                                    <label class="form-check-label" for="fungsiKhBlok3_hpt">
                                        Hutan Produksi Tetap
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="fungsi_kh_blok3[]" value="Hutan Konservasi" id="fungsiKhBlok3_hk">
                                    <label class="form-check-label" for="fungsiKhBlok3_hk">
                                        Hutan Konservasi
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="fungsi_kh_blok3[]" value="Yang lain" id="fungsiKhBlok3_other">
                                    <label class="form-check-label" for="fungsiKhBlok3_other">
                                        Yang lain:
                                    </label>
                                    <input type="text" class="form-control mt-2" id="fungsiKhBlok3_other_text" name="fungsi_kh_blok3_other_text" placeholder="Sebutkan fungsi lain"/>
                                </div>
                            </div>
                            <div class="col-12">
                                <label for="inputNamaKhBlok3" class="form-label">Nama Kawasan Hutan Blok 3</label>
                                <input type="text" id="inputNamaKhBlok3" name="nama_kh_blok3" placeholder="Nama Kawasan Hutan Blok 3" class="form-control"/>
                            </div>
                            <div class="col-12">
                                <label for="inputLinkFotoBlok3" class="form-label">Link Foto Geotagging Tanaman P0 Blok 3</label>
                                <input type="url" id="inputLinkFotoBlok3" name="link_foto_blok3" placeholder="http://example.com/foto3.jpg" class="form-control"/>
                            </div>
                            <div class="col-12">
                                <label for="inputMonFreqThnBlok3" class="form-label">Dalam satu tahun berapa kali monitoring yang dilakukan (Blok 3)</label>
                                <input type="number" id="inputMonFreqThnBlok3" name="mon_freq_thn_blok3" placeholder="Contoh: 2" class="form-control" min="0"/>
                            </div>
                            <div class="col-12">
                                <label for="inputNoSuratMohonPoBlok3" class="form-label">Nomor Surat Permohonan Monitoring P0 (Blok 3)</label>
                                <input type="text" id="inputNoSuratMohonPoBlok3" name="no_surat_mohon_po_blok3" placeholder="Nomor Surat Permohonan" class="form-control"/>
                            </div>
                            <div class="col-12">
                                <label for="inputTglSuratMohonPoBlok3" class="form-label">Tanggal Surat Permohonan Monitoring (Blok 3)</label>
                                <input type="date" id="inputTglSuratMohonPoBlok3" name="tgl_surat_mohon_po_blok3" class="form-control"/>
                            </div>
                            <div class="col-12">
                                <label for="fileSuratMohonPoBlok3Input" class="form-label">Upload Surat Permohonan Monitoring P0 Anda (PDF) (Blok 3)</label>
                                <input type="file" id="fileSuratMohonPoBlok3Input" name="file_surat_mohon_po_blok3" accept=".pdf,.doc,.docx" class="form-control"/>
                                <small id="currentFileSuratMohonPoBlok3" class="form-text text-muted mt-2 d-block"></small>
                            </div>
                            <div class="col-12">
                                <label for="inputNoBaMonPoBlok3" class="form-label">Nomor BA Hasil Monitoring (Blok 3)</label>
                                <input type="text" id="inputNoBaMonPoBlok3" name="no_ba_mon_po_blok3" placeholder="Nomor BA Hasil Monitoring" class="form-control"/>
                            </div>
                            <div class="col-12">
                                <label for="inputTglBaMonPoBlok3" class="form-label">Tanggal BA Hasil Monitoring (Blok 3)</label>
                                <input type="date" id="inputTglBaMonPoBlok3" name="tgl_ba_mon_po_blok3" class="form-control"/>
                            </div>
                            <div class="col-12">
                                <label for="fileBaMonPoBlok3Input" class="form-label">Upload File PDF BA Hasil Monitoring P0 Anda (Blok 3)</label>
                                <input type="file" id="fileBaMonPoBlok3Input" name="file_ba_mon_po_blok3" accept=".pdf,.doc,.docx" class="form-control"/>
                                <small id="currentFileBaMonPoBlok3" class="form-text text-muted mt-2 d-block"></small>
                            </div>

                            <hr class="my-4">
                            <h5 class="modal-title preview-section-title">Status Data Penanaman</h5>
                            <div class="col-12" id="statusFieldContainer">
                                <label for="inputStatus" class="form-label">Status</label>
                                <select id="inputStatus" name="status" class="form-control">
                                    <option value="diproses">Diproses</option>
                                    <option value="lengkap">Lengkap</option>
                                    <option value="belum lengkap">Belum Lengkap</option>
                                </select>
                                <small class="form-text text-muted">Status ini akan diubah oleh admin. Jika status 'Belum Lengkap', Anda dapat merevisi data.</small>
                            </div>

                            <!-- Catatan field, visible only for admin and when status is 'belum lengkap' -->
                            <div class="col-12" id="catatanField" style="display: none;">
                                <label for="inputCatatan" class="form-label">Catatan Admin (Untuk Revisi)</label>
                                <textarea id="inputCatatan" name="catatan" class="form-control" rows="3" placeholder="Tambahkan catatan untuk revisi data jika status 'Belum Lengkap'"></textarea>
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
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="previewDataModalLabel">Detail Data Penanaman</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <!-- Removed ID Penanaman from preview -->
                        <!-- <div class="col-12">
                            <span class="preview-field-label">ID Penanaman:</span>
                            <span class="preview-field-value" id="previewId"></span>
                        </div> -->
                        <div class="col-12">
                            <span class="preview-field-label">ID Rehabilitasi:</span>
                            <span class="preview-field-value" id="previewIdRehabilitasi"></span>
                        </div>
                        <div class="col-12">
                            <span class="preview-field-label">Nama Pemegang Lokasi:</span>
                            <span class="preview-field-value" id="previewNamaPemegang"></span>
                        </div>
                        <div class="col-12">
                            <span class="preview-field-label">Status Berita Acara:</span>
                            <span class="preview-field-value" id="previewStatusBeritaAcara"></span>
                        </div>

                        <!-- Catatan field in preview -->
                        <div class="col-12" id="previewCatatanField" style="display: none;">
                            <span class="preview-field-label">Catatan Admin:</span>
                            <span class="preview-field-value" id="previewCatatan"></span>
                        </div>

                        <div class="col-12 preview-section-title">Blok 1</div>
                        <div class="col-12">
                            <span class="preview-field-label">Tahun Penanaman (PO) Blok 1:</span>
                            <span class="preview-field-value" id="previewThnTanamBlok1"></span>
                        </div>
                        <div class="col-12">
                            <span class="preview-field-label">Luas Penanaman (PO) (Ha) Blok 1:</span>
                            <span class="preview-field-value" id="previewLuasTanamHaBlok1"></span>
                        </div>
                        <div class="col-12">
                            <span class="preview-field-label">Desa Blok 1:</span>
                            <span class="preview-field-value" id="previewDesaBlok1"></span>
                        </div>
                        <div class="col-12">
                            <span class="preview-field-label">Kecamatan Blok 1:</span>
                            <span class="preview-field-value" id="previewKecamatanBlok1"></span>
                        </div>
                        <div class="col-12">
                            <span class="preview-field-label">Kabupaten Blok 1:</span>
                            <span class="preview-field-value" id="previewKabupatenBlok1"></span>
                        </div>
                        <div class="col-12">
                            <span class="preview-field-label">Provinsi Blok 1:</span>
                            <span class="preview-field-value" id="previewProvinsiBlok1"></span>
                        </div>
                        <div class="col-12">
                            <span class="preview-field-label">Fungsi Kawasan Hutan Blok 1:</span>
                            <span class="preview-field-value" id="previewFungsiKhBlok1"></span>
                        </div>
                        <div class="col-12">
                            <span class="preview-field-label">Nama Kawasan Hutan Blok 1:</span>
                            <span class="preview-field-value" id="previewNamaKhBlok1"></span>
                        </div>
                        <div class="col-12">
                            <span class="preview-field-label">Link Foto Geotagging Tanaman P0 Blok 1:</span>
                            <span class="preview-field-value" id="previewLinkFotoBlok1"></span>
                        </div>
                        <div class="col-12">
                            <span class="preview-field-label">Frekuensi Monitoring Tahunan (Blok 1):</span>
                            <span class="preview-field-value" id="previewMonFreqThnBlok1"></span>
                        </div>
                        <div class="col-12">
                            <span class="preview-field-label">Nomor Surat Permohonan Monitoring P0 (Blok 1):</span>
                            <span class="preview-field-value" id="previewNoSuratMohonPoBlok1"></span>
                        </div>
                        <div class="col-12">
                            <span class="preview-field-label">Tanggal Surat Permohonan Monitoring (Blok 1):</span>
                            <span class="preview-field-value" id="previewTglSuratMohonPoBlok1"></span>
                        </div>
                        <div class="col-12">
                            <span class="preview-field-label">File Surat Permohonan Monitoring P0 (Blok 1):</span>
                            <span class="preview-field-value" id="previewFileSuratMohonPoBlok1"></span>
                        </div>
                        <div class="col-12">
                            <span class="preview-field-label">Nomor BA Hasil Monitoring (Blok 1):</span>
                            <span class="preview-field-value" id="previewNoBaMonPoBlok1"></span>
                        </div>
                        <div class="col-12">
                            <span class="preview-field-label">Tanggal BA Hasil Monitoring (Blok 1):</span>
                            <span class="preview-field-value" id="previewTglBaMonPoBlok1"></span>
                        </div>
                        <div class="col-12">
                            <span class="preview-field-label">File BA Hasil Monitoring P0 (Blok 1):</span>
                            <span class="preview-field-value" id="previewFileBaMonPoBlok1"></span>
                        </div>

                        <div class="col-12 preview-section-title">Blok 2</div>
                        <div class="col-12">
                            <span class="preview-field-label">Tahun Penanaman (PO) Blok 2:</span>
                            <span class="preview-field-value" id="previewThnTanamBlok2"></span>
                        </div>
                        <div class="col-12">
                            <span class="preview-field-label">Luas Penanaman (PO) (Ha) Blok 2:</span>
                            <span class="preview-field-value" id="previewLuasTanamHaBlok2"></span>
                        </div>
                        <div class="col-12">
                            <span class="preview-field-label">Desa Blok 2:</span>
                            <span class="preview-field-value" id="previewDesaBlok2"></span>
                        </div>
                        <div class="col-12">
                            <span class="preview-field-label">Kecamatan Blok 2:</span>
                            <span class="preview-field-value" id="previewKecamatanBlok2"></span>
                        </div>
                        <div class="col-12">
                            <span class="preview-field-label">Kabupaten Blok 2:</span>
                            <span class="preview-field-value" id="previewKabupatenBlok2"></span>
                        </div>
                        <div class="col-12">
                            <span class="preview-field-label">Provinsi Blok 2:</span>
                            <span class="preview-field-value" id="previewProvinsiBlok2"></span>
                        </div>
                        <div class="col-12">
                            <span class="preview-field-label">Fungsi Kawasan Hutan Blok 2:</span>
                            <span class="preview-field-value" id="previewFungsiKhBlok2"></span>
                        </div>
                        <div class="col-12">
                            <span class="preview-field-label">Nama Kawasan Hutan Blok 2:</span>
                            <span class="preview-field-value" id="previewNamaKhBlok2"></span>
                        </div>
                        <div class="col-12">
                            <span class="preview-field-label">Link Foto Geotagging Tanaman P0 Blok 2:</span>
                            <span class="preview-field-value" id="previewLinkFotoBlok2"></span>
                        </div>
                        <div class="col-12">
                            <span class="preview-field-label">Frekuensi Monitoring Tahunan (Blok 2):</span>
                            <span class="preview-field-value" id="previewMonFreqThnBlok2"></span>
                        </div>
                        <div class="col-12">
                            <span class="preview-field-label">Nomor Surat Permohonan Monitoring P0 (Blok 2):</span>
                            <span class="preview-field-value" id="previewNoSuratMohonPoBlok2"></span>
                        </div>
                        <div class="col-12">
                            <span class="preview-field-label">Tanggal Surat Permohonan Monitoring (Blok 2):</span>
                            <span class="preview-field-value" id="previewTglSuratMohonPoBlok2"></span>
                        </div>
                        <div class="col-12">
                            <span class="preview-field-label">File Surat Permohonan Monitoring P0 (Blok 2):</span>
                            <span class="preview-field-value" id="previewFileSuratMohonPoBlok2"></span>
                        </div>
                        <div class="col-12">
                            <span class="preview-field-label">Nomor BA Hasil Monitoring (Blok 2):</span>
                            <span class="preview-field-value" id="previewNoBaMonPoBlok2"></span>
                        </div>
                        <div class="col-12">
                            <span class="preview-field-label">Tanggal BA Hasil Monitoring (Blok 2):</span>
                            <span class="preview-field-value" id="previewTglBaMonPoBlok2"></span>
                        </div>
                        <div class="col-12">
                            <span class="preview-field-label">File BA Hasil Monitoring P0 (Blok 2):</span>
                            <span class="preview-field-value" id="previewFileBaMonPoBlok2"></span>
                        </div>

                        <div class="col-12 preview-section-title">Blok 3</div>
                        <div class="col-12">
                            <span class="preview-field-label">Tahun Penanaman (PO) Blok 3:</span>
                            <span class="preview-field-value" id="previewThnTanamBlok3"></span>
                        </div>
                        <div class="col-12">
                            <span class="preview-field-label">Luas Penanaman (PO) (Ha) Blok 3:</span>
                            <span class="preview-field-value" id="previewLuasTanamHaBlok3"></span>
                        </div>
                        <div class="col-12">
                            <span class="preview-field-label">Desa Blok 3:</span>
                            <span class="preview-field-value" id="previewDesaBlok3"></span>
                        </div>
                        <div class="col-12">
                            <span class="preview-field-label">Kecamatan Blok 3:</span>
                            <span class="preview-field-value" id="previewKecamatanBlok3"></span>
                        </div>
                        <div class="col-12">
                            <span class="preview-field-label">Kabupaten Blok 3:</span>
                            <span class="preview-field-value" id="previewKabupatenBlok3"></span>
                        </div>
                        <div class="col-12">
                            <span class="preview-field-label">Provinsi Blok 3:</span>
                            <span class="preview-field-value" id="previewProvinsiBlok3"></span>
                        </div>
                        <div class="col-12">
                            <span class="preview-field-label">Fungsi Kawasan Hutan Blok 3:</span>
                            <span class="preview-field-value" id="previewFungsiKhBlok3"></span>
                        </div>
                        <div class="col-12">
                            <span class="preview-field-label">Nama Kawasan Hutan Blok 3:</span>
                            <span class="preview-field-value" id="previewNamaKhBlok3"></span>
                        </div>
                        <div class="col-12">
                            <span class="preview-field-label">Link Foto Geotagging Tanaman P0 Blok 3:</span>
                            <span class="preview-field-value" id="previewLinkFotoBlok3"></span>
                        </div>
                        <div class="col-12">
                            <span class="preview-field-label">Frekuensi Monitoring Tahunan (Blok 3):</span>
                            <span class="preview-field-value" id="previewMonFreqThnBlok3"></span>
                        </div>
                        <div class="col-12">
                            <span class="preview-field-label">Nomor Surat Permohonan Monitoring P0 (Blok 3):</span>
                            <span class="preview-field-value" id="previewNoSuratMohonPoBlok3"></span>
                        </div>
                        <div class="col-12">
                            <span class="preview-field-label">Tanggal Surat Permohonan Monitoring (Blok 3):</span>
                            <span class="preview-field-value" id="previewTglSuratMohonPoBlok3"></span>
                        </div>
                        <div class="col-12">
                            <span class="preview-field-label">File Surat Permohonan Monitoring P0 (Blok 3):</span>
                            <span class="preview-field-value" id="previewFileSuratMohonPoBlok3"></span>
                        </div>
                        <div class="col-12">
                            <span class="preview-field-label">Nomor BA Hasil Monitoring (Blok 3):</span>
                            <span class="preview-field-value" id="previewNoBaMonPoBlok3"></span>
                        </div>
                        <div class="col-12">
                            <span class="preview-field-label">Tanggal BA Hasil Monitoring (Blok 3):</span>
                            <span class="preview-field-value" id="previewTglBaMonPoBlok3"></span>
                        </div>
                        <div class="col-12">
                            <span class="preview-field-label">File BA Hasil Monitoring P0 (Blok 3):</span>
                            <span class="preview-field-value" id="previewFileBaMonPoBlok3"></span>
                        </div>

                        <div class="col-12">
                            <span class="preview-field-label">Status:</span>
                            <span class="preview-field-value" id="previewStatus"></span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="deleteConfirmationModal" tabindex="-1" aria-labelledby="deleteConfirmationModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteConfirmationModalLabel">Konfirmasi Hapus Data</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Apakah Anda yakin ingin menghapus data ini?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Hapus</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            let penanamanIdToDelete = null;
            const userRole = "<?= session()->get('role') ?>"; // Get user role from session

            // Function to handle checkbox and "Yang lain" text input visibility
            function handleFungsiKhOther(blockNum) {
                const otherCheckbox = $(`#fungsiKhBlok${blockNum}_other`);
                const otherTextInput = $(`#fungsiKhBlok${blockNum}_other_text`);

                // Set initial state
                if (otherCheckbox.is(':checked')) {
                    otherTextInput.show();
                } else {
                    otherTextInput.hide();
                    otherTextInput.val(''); // Clear text when unchecked
                }

                // Add change listener
                otherCheckbox.on('change', function() {
                    if ($(this).is(':checked')) {
                        otherTextInput.show();
                    } else {
                        otherTextInput.hide();
                        otherTextInput.val(''); // Clear text when unchecked
                    }
                });
            }

            // Initialize for all blocks
            handleFungsiKhOther(1);
            handleFungsiKhOther(2);
            handleFungsiKhOther(3);

            // Function to control visibility of catatan field in form
            function toggleCatatanField() {
                const status = $('#inputStatus').val();
                const catatanField = $('#catatanField');
                if (userRole === 'admin' && status === 'belum lengkap') {
                    catatanField.show();
                } else {
                    catatanField.hide();
                    $('#inputCatatan').val(''); // Clear catatan when hidden
                }
            }

            // Initial call to set visibility on page load
            toggleCatatanField();


            // Handle Tambah Data button click
            $('#btnTambahData').on('click', function() {
                $('#formPenanaman')[0].reset(); // Reset form fields
                $('#inputId').val(''); // Clear hidden ID
                $('#formModalLabel').text('Tambah Data Penanaman'); // Set modal title
                // Reset file inputs and current file displays
                $('#fileSuratMohonPoBlok1Input').val('');
                $('#currentFileSuratMohonPoBlok1').text('');
                $('#fileBaMonPoBlok1Input').val('');
                $('#currentFileBaMonPoBlok1').text('');
                $('#fileSuratMohonPoBlok2Input').val('');
                $('#currentFileSuratMohonPoBlok2').text('');
                $('#fileBaMonPoBlok2Input').val('');
                $('#currentFileBaMonPoBlok2').text('');
                $('#fileSuratMohonPoBlok3Input').val('');
                $('#currentFileSuratMohonPoBlok3').text('');
                $('#fileBaMonPoBlok3Input').val('');
                $('#currentFileBaMonPoBlok3').text('');

                // Clear all checkboxes for fungsi_kh
                $('input[name^="fungsi_kh_blok"]').prop('checked', false);
                // Hide and clear "Yang lain" text inputs
                $('[id$="_other_text"]').hide().val('');

                // Show dropdown and hide display for new data entry
                $('#rehabilitasiDropdownContainer').show();
                $('#rehabilitasiInfoDisplay').hide();
                $('#inputIdRehabilitasi').prop('disabled', false); // Ensure dropdown is enabled for new entry


                // Set default status for new entry
                $('#inputStatus').val('diproses');
                // Always show status field for new data
                $('#statusFieldContainer').show();
                // Disable status field for non-admin users
                if (userRole !== 'admin') {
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
                    url: `<?= site_url('api/penanaman/') ?>${id}`, // Use API route to get data by ID
                    method: 'GET',
                    success: function(response) {
                        if (response.status === 'success') {
                            const data = response.data;
                            $('#formModalLabel').text('Edit Data Penanaman');
                            $('#inputId').val(data.id_penanaman);
                            $('#inputUserId').val(data.user_id);

                            // Clear all checkboxes and other text inputs before populating
                            $('input[name^="fungsi_kh_blok"]').prop('checked', false);
                            $('[id$="_other_text"]').hide().val('');

                            // Handle ID Rehabilitasi and Nama Pemegang display based on role and status
                            if (userRole !== 'admin' && data.status === 'belum lengkap') {
                                $('#rehabilitasiDropdownContainer').hide(); // Hide the dropdown
                                $('#rehabilitasiInfoDisplay').show(); // Show the read-only display
                                $('#displayIdRehabilitasi').text(data.id_rehabilitasi || '-');
                                $('#displayNamePemegang').text(data.nama_pemegang || '-');
                                // No need to disable inputIdRehabilitasi here as it's hidden
                            } else {
                                $('#rehabilitasiDropdownContainer').show(); // Show the dropdown
                                $('#rehabilitasiInfoDisplay').hide(); // Hide the read-only display
                                $('#inputIdRehabilitasi').val(data.id_rehabilitasi); // Set value for dropdown
                                $('#inputIdRehabilitasi').prop('disabled', false); // Enable dropdown
                            }

                            // Remove 'required' attributes for revision mode
                            // This ensures no client-side validation prevents submission in revision mode.
                            // Note: Server-side validation might still apply.
                            $('#formPenanaman').find('input, select, textarea').each(function() {
                                $(this).removeAttr('required');
                            });


                            // Populate Blok 1 fields
                            $('#inputThnTanamBlok1').val(data.thn_tanam_blok1);
                            $('#inputLuasTanamHaBlok1').val(data.luas_tanam_ha_blok1);
                            $('#inputDesaBlok1').val(data.desa_blok1);
                            $('#inputKecamatanBlok1').val(data.kecamatan_blok1); // Reverted field name
                            $('#inputKabupatenBlok1').val(data.kabupaten_blok1); // Reverted field name
                            $('#inputProvinsiBlok1').val(data.provinsi_blok1); // Reverted field name
                            // Populate Fungsi Kawasan Hutan Blok 1
                            if (data.fungsi_kh_blok1) {
                                const fungsiKhBlok1Array = data.fungsi_kh_blok1.split(', ');
                                fungsiKhBlok1Array.forEach(val => {
                                    const checkbox = $(`#fungsiKhBlok1_${val.toLowerCase().replace(/ /g, '_')}`);
                                    if (checkbox.length) {
                                        checkbox.prop('checked', true);
                                    } else {
                                        // Handle "Yang lain" case
                                        $('#fungsiKhBlok1_other').prop('checked', true);
                                        $('#fungsiKhBlok1_other_text').val(val).show();
                                    }
                                });
                            }
                            $('#inputNamaKhBlok1').val(data.nama_kh_blok1);
                            $('#inputLinkFotoBlok1').val(data.link_foto_blok1);
                            $('#inputMonFreqThnBlok1').val(data.mon_freq_thn_blok1);
                            $('#inputNoSuratMohonPoBlok1').val(data.no_surat_mohon_po_blok1);
                            $('#inputTglSuratMohonPoBlok1').val(data.tgl_surat_mohon_po_blok1);
                            if (data.file_surat_mohon_po_blok1) {
                                $('#currentFileSuratMohonPoBlok1').html(`<a href="<?= base_url('uploads/') ?>${data.file_surat_mohon_po_blok1}" target="_blank">Lihat File Saat Ini</a>`);
                            } else {
                                $('#currentFileSuratMohonPoBlok1').text('');
                            }
                            $('#inputNoBaMonPoBlok1').val(data.no_ba_mon_po_blok1);
                            $('#inputTglBaMonPoBlok1').val(data.tgl_ba_mon_po_blok1);
                            if (data.file_ba_mon_po_blok1) {
                                $('#currentFileBaMonPoBlok1').html(`<a href="<?= base_url('uploads/') ?>${data.file_ba_mon_po_blok1}" target="_blank">Lihat File Saat Ini</a>`);
                            } else {
                                $('#currentFileBaMonPoBlok1').text('');
                            }

                            // Populate Blok 2 fields
                            $('#inputThnTanamBlok2').val(data.thn_tanam_blok2);
                            $('#inputLuasTanamHaBlok2').val(data.luas_tanam_ha_blok2);
                            $('#inputDesaBlok2').val(data.desa_blok2);
                            $('#inputKecamatanBlok2').val(data.kecamatan_blok2); // Reverted field name
                            $('#inputKabupatenBlok2').val(data.kabupaten_blok2); // Reverted field name
                            $('#inputProvinsiBlok2').val(data.provinsi_blok2); // Reverted field name
                            // Populate Fungsi Kawasan Hutan Blok 2
                            if (data.fungsi_kh_blok2) {
                                const fungsiKhBlok2Array = data.fungsi_kh_blok2.split(', ');
                                fungsiKhBlok2Array.forEach(val => {
                                    const checkbox = $(`#fungsiKhBlok2_${val.toLowerCase().replace(/ /g, '_')}`);
                                    if (checkbox.length) {
                                        checkbox.prop('checked', true);
                                    } else {
                                        $('#fungsiKhBlok2_other').prop('checked', true);
                                        $('#fungsiKhBlok2_other_text').val(val).show();
                                    }
                                });
                            }
                            $('#inputNamaKhBlok2').val(data.nama_kh_blok2);
                            $('#inputLinkFotoBlok2').val(data.link_foto_blok2);
                            $('#inputMonFreqThnBlok2').val(data.mon_freq_thn_blok2);
                            $('#inputNoSuratMohonPoBlok2').val(data.no_surat_mohon_po_blok2);
                            $('#inputTglSuratMohonPoBlok2').val(data.tgl_surat_mohon_po_blok2);
                            if (data.file_surat_mohon_po_blok2) {
                                $('#currentFileSuratMohonPoBl2').html(`<a href="<?= base_url('uploads/') ?>${data.file_surat_mohon_po_blok2}" target="_blank">Lihat File Saat Ini</a>`);
                            } else {
                                $('#currentFileSuratMohonPoBl2').text('');
                            }
                            $('#inputNoBaMonPoBlok2').val(data.no_ba_mon_po_blok2);
                            $('#inputTglBaMonPoBlok2').val(data.tgl_ba_mon_po_blok2);
                            if (data.file_ba_mon_po_blok2) {
                                $('#currentFileBaMonPoBlok2').html(`<a href="<?= base_url('uploads/') ?>${data.file_ba_mon_po_blok2}" target="_blank">Lihat File Saat Ini</a>`);
                            } else {
                                $('#currentFileBaMonPoBlok2').text('');
                            }

                            // Populate Blok 3 fields
                            $('#inputThnTanamBlok3').val(data.thn_tanam_blok3);
                            $('#inputLuasTanamHaBlok3').val(data.luas_tanam_ha_blok3);
                            $('#inputDesaBlok3').val(data.desa_blok3);
                            $('#inputKecamatanBlok3').val(data.kecamatan_blok3); // Reverted field name
                            $('#inputKabupatenBlok3').val(data.kabupaten_blok3); // Reverted field name
                            $('#inputProvinsiBlok3').val(data.provinsi_blok3); // Reverted field name
                            // Populate Fungsi Kawasan Hutan Blok 3
                            if (data.fungsi_kh_blok3) {
                                const fungsiKhBlok3Array = data.fungsi_kh_blok3.split(', ');
                                fungsiKhBlok3Array.forEach(val => {
                                    const checkbox = $(`#fungsiKhBlok3_${val.toLowerCase().replace(/ /g, '_')}`);
                                    if (checkbox.length) {
                                        checkbox.prop('checked', true);
                                    } else {
                                        $('#fungsiKhBlok3_other').prop('checked', true);
                                        $('#fungsiKhBlok3_other_text').val(val).show();
                                    }
                                });
                            }
                            $('#inputNamaKhBlok3').val(data.nama_kh_blok3);
                            $('#inputLinkFotoBlok3').val(data.link_foto_blok3);
                            $('#inputMonFreqThnBlok3').val(data.mon_freq_thn_blok3);
                            $('#inputNoSuratMohonPoBlok3').val(data.no_surat_mohon_po_blok3);
                            $('#inputTglSuratMohonPoBlok3').val(data.tgl_surat_mohon_po_blok3);
                            if (data.file_surat_mohon_po_blok3) {
                                $('#currentFileSuratMohonPoBlok3').html(`<a href="<?= base_url('uploads/') ?>${data.file_surat_mohon_po_blok3}" target="_blank">Lihat File Saat Ini</a>`);
                            } else {
                                $('#currentFileSuratMohonPoBlok3').text('');
                            }
                            $('#inputNoBaMonPoBlok3').val(data.no_ba_mon_po_blok3);
                            $('#inputTglBaMonPoBlok3').val(data.tgl_ba_mon_po_blok3);
                            if (data.file_ba_mon_po_blok3) {
                                $('#currentFileBaMonPoBlok3').html(`<a href="<?= base_url('uploads/') ?>${data.file_ba_mon_po_blok3}" target="_blank">Lihat File Saat Ini</a>`);
                            } else {
                                $('#currentFileBaMonPoBlok3').text('');
                            }

                            // Status field handling
                            $('#inputStatus').val(data.status);
                            if (userRole !== 'admin' && data.status === 'belum lengkap') {
                                // Hide the entire status field container for non-admin on 'belum lengkap' status
                                $('#statusFieldContainer').hide();
                                $('#inputStatus').prop('disabled', true); // Still disable to be safe
                            } else {
                                $('#statusFieldContainer').show();
                                $('#inputStatus').prop('disabled', false); // Enable for admin or other statuses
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
                const rowData = $(this).closest('tr').data('row');

                // Removed ID Penanaman from preview
                // $('#previewId').text(rowData.id_penanaman || '-');
                $('#previewIdRehabilitasi').text(rowData.id_rehabilitasi || '-');
                $('#previewNamaPemegang').text(rowData.nama_pemegang || '-');
                $('#previewStatusBeritaAcara').text(ucfirst(rowData.status) || '-');

                // Catatan preview
                if (rowData.status === 'belum lengkap' && rowData.catatan) {
                    $('#previewCatatanField').show();
                    $('#previewCatatan').text(rowData.catatan);
                } else {
                    $('#previewCatatanField').hide();
                    $('#previewCatatan').text('');
                }

                // Blok 1
                $('#previewThnTanamBlok1').text(rowData.thn_tanam_blok1 || '-');
                $('#previewLuasTanamHaBlok1').text(rowData.luas_tanam_ha_blok1 || '-');
                $('#previewDesaBlok1').text(rowData.desa_blok1 || '-');
                $('#previewKecamatanBlok1').text(rowData.kecamatan_blok1 || '-');
                $('#previewKabupatenBlok1').text(rowData.kabupaten_blok1 || '-');
                $('#previewProvinsiBlok1').text(rowData.provinsi_blok1 || '-');
                $('#previewFungsiKhBlok1').text(rowData.fungsi_kh_blok1 || '-');
                $('#previewNamaKhBlok1').text(rowData.nama_kh_blok1 || '-');
                $('#previewLinkFotoBlok1').html(rowData.link_foto_blok1 ? `<a href="${rowData.link_foto_blok1}" target="_blank">${rowData.link_foto_blok1}</a>` : '-');
                $('#previewMonFreqThnBlok1').text(rowData.mon_freq_thn_blok1 || '-');
                $('#previewNoSuratMohonPoBlok1').text(rowData.no_surat_mohon_po_blok1 || '-');
                $('#previewTglSuratMohonPoBlok1').text(rowData.tgl_surat_mohon_po_blok1 || '-');
                $('#previewFileSuratMohonPoBlok1').html(rowData.file_surat_mohon_po_blok1 ? `<a href="<?= base_url('uploads/') ?>${rowData.file_surat_mohon_po_blok1}" target="_blank">${rowData.file_surat_mohon_po_blok1.split('/').pop()}</a>` : '-');
                $('#previewNoBaMonPoBlok1').text(rowData.no_ba_mon_po_blok1 || '-');
                $('#previewTglBaMonPoBlok1').text(rowData.tgl_ba_mon_po_blok1 || '-');
                $('#previewFileBaMonPoBlok1').html(rowData.file_ba_mon_po_blok1 ? `<a href="<?= base_url('uploads/') ?>${rowData.file_ba_mon_po_blok1}" target="_blank">${rowData.file_ba_mon_po_blok1.split('/').pop()}</a>` : '-');

                // Blok 2
                $('#previewThnTanamBlok2').text(rowData.thn_tanam_blok2 || '-');
                $('#previewLuasTanamHaBlok2').text(rowData.luas_tanam_ha_blok2 || '-');
                $('#previewDesaBlok2').text(rowData.desa_blok2 || '-');
                $('#previewKecamatanBlok2').text(rowData.kecamatan_blok2 || '-');
                $('#previewKabupatenBlok2').text(rowData.kabupaten_blok2 || '-');
                $('#previewProvinsiBlok2').text(rowData.provinsi_blok2 || '-');
                $('#previewFungsiKhBlok2').text(rowData.fungsi_kh_blok2 || '-');
                $('#previewNamaKhBlok2').text(rowData.nama_kh_blok2 || '-');
                $('#previewLinkFotoBlok2').html(rowData.link_foto_blok2 ? `<a href="${rowData.link_foto_blok2}" target="_blank">${rowData.link_foto_blok2}</a>` : '-');
                $('#previewMonFreqThnBlok2').text(rowData.mon_freq_thn_blok2 || '-');
                $('#previewNoSuratMohonPoBlok2').text(rowData.no_surat_mohon_po_blok2 || '-');
                $('#previewTglSuratMohonPoBlok2').text(rowData.tgl_surat_mohon_po_blok2 || '-');
                $('#previewFileSuratMohonPoBlok2').html(rowData.file_surat_mohon_po_blok2 ? `<a href="<?= base_url('uploads/') ?>${rowData.file_surat_mohon_po_blok2}" target="_blank">${rowData.file_surat_mohon_po_blok2.split('/').pop()}</a>` : '-');
                $('#previewNoBaMonPoBlok2').text(rowData.no_ba_mon_po_blok2 || '-');
                $('#previewTglBaMonPoBlok2').text(rowData.tgl_ba_mon_po_blok2 || '-');
                $('#previewFileBaMonPoBlok2').html(rowData.file_ba_mon_po_blok2 ? `<a href="<?= base_url('uploads/') ?>${rowData.file_ba_mon_po_blok2}" target="_blank">${rowData.file_ba_mon_po_blok2.split('/').pop()}</a>` : '-');

                // Blok 3
                $('#previewThnTanamBlok3').text(rowData.thn_tanam_blok3 || '-');
                $('#previewLuasTanamHaBlok3').text(rowData.luas_tanam_ha_blok3 || '-');
                $('#previewDesaBlok3').text(rowData.desa_blok3 || '-');
                $('#previewKecamatanBlok3').text(rowData.kecamatan_blok3 || '-');
                $('#previewKabupatenBlok3').text(rowData.kabupaten_blok3 || '-');
                $('#previewProvinsiBlok3').text(rowData.provinsi_blok3 || '-');
                $('#previewFungsiKhBlok3').text(rowData.fungsi_kh_blok3 || '-');
                $('#previewNamaKhBlok3').text(rowData.nama_kh_blok3 || '-');
                $('#previewLinkFotoBlok3').html(rowData.link_foto_blok3 ? `<a href="${rowData.link_foto_blok3}" target="_blank">${rowData.link_foto_blok3}</a>` : '-');
                $('#previewMonFreqThnBlok3').text(rowData.mon_freq_thn_blok3 || '-');
                $('#previewNoSuratMohonPoBlok3').text(rowData.no_surat_mohon_po_blok3 || '-');
                $('#previewTglSuratMohonPoBlok3').text(rowData.tgl_surat_mohon_po_blok3 || '-');
                $('#previewFileSuratMohonPoBlok3').html(rowData.file_surat_mohon_po_blok3 ? `<a href="<?= base_url('uploads/') ?>${rowData.file_surat_mohon_po_blok3}" target="_blank">${rowData.file_surat_mohon_po_blok3.split('/').pop()}</a>` : '-');
                $('#previewNoBaMonPoBlok3').text(rowData.no_ba_mon_po_blok3 || '-');
                $('#previewTglBaMonPoBlok3').text(rowData.tgl_ba_mon_po_blok3 || '-');
                $('#previewFileBaMonPoBlok3').html(rowData.file_ba_mon_po_blok3 ? `<a href="<?= base_url('uploads/') ?>${rowData.file_ba_mon_po_blok3}" target="_blank">${rowData.file_ba_mon_po_blok3.split('/').pop()}</a>` : '-');

                // Status preview (assuming this is the overall status of penanaman)
                $('#previewStatus').text(ucfirst(rowData.status) || '-');

                $('#previewDataModal').modal('show');
            });

            // Handle form submission for Add/Edit
            $('#formPenanaman').on('submit', function(e) {
                e.preventDefault();
                const formData = new FormData(this);
                const id = $('#inputId').val();
                const url = id ? `<?= site_url('penanaman/update/') ?>${id}` : `<?= site_url('penanaman/simpan') ?>`;
                const method = id ? 'POST' : 'POST'; // CodeIgniter 4 uses POST for updates if _method is set

                // Append _method for PUT/PATCH simulation if it's an update
                if (id) {
                    formData.append('_method', 'PUT');
                }

                // Collect checkbox values for fungsi_kh_blok1, 2, 3
                for (let i = 1; i <= 3; i++) {
                    const selectedFungsi = [];
                    $(`input[name="fungsi_kh_blok${i}[]"]:checked`).each(function() {
                        if ($(this).val() === 'Yang lain') {
                            const otherText = $(`#fungsiKhBlok${i}_other_text`).val();
                            if (otherText) {
                                selectedFungsi.push(otherText);
                            }
                        } else {
                            selectedFungsi.push($(this).val());
                        }
                    });
                    // Remove existing fungsi_kh_blokX[] entries to avoid duplicates
                    formData.delete(`fungsi_kh_blok${i}[]`);
                    // Append combined values
                    formData.append(`fungsi_kh_blok${i}`, selectedFungsi.join(', '));
                }

                // Re-enable status field before submission if it was disabled for non-admin
                // This is important because the disabled attribute prevents the field from being submitted
                if ($('#inputStatus').prop('disabled')) {
                    $('#inputStatus').prop('disabled', false);
                }
                // If rehabilitasi dropdown was hidden/disabled, re-enable it for submission
                // It's important to re-enable it so its value is sent with the form data.
                // If it was hidden and not a dropdown (i.e., display-only), its value won't be in formData.
                // In this case, we need to manually add the value from the display field to formData.
                if (userRole !== 'admin' && $('#inputId').val() && $('#statusFieldContainer').css('display') === 'none') {
                     // If dropdown was hidden, get value from display field and add to formData
                    const idRehabilitasiValue = $('#displayIdRehabilitasi').text();
                    if (idRehabilitasiValue && idRehabilitasiValue !== '-') {
                        formData.append('id_rehabilitasi', idRehabilitasiValue);
                    }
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
                            location.reload();
                        } else {
                            showAlert('error', response.message);
                        }
                    },
                    error: function(xhr, status, error) {
                        $('#formModal').modal('hide');
                        let errorMessage = 'Terjadi kesalahan: ' + error;
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        }
                        showAlert('error', errorMessage);
                    },
                    complete: function() {
                        // Re-disable status field after submission if it was originally disabled for non-admin
                        if (userRole !== 'admin' && $('#inputStatus').val() === 'belum lengkap') {
                            $('#inputStatus').prop('disabled', true);
                        }
                        // Re-hide rehabilitasi display and show dropdown if it was originally for new data or admin edit
                        if (userRole !== 'admin' && $('#inputId').val() && $('#statusFieldContainer').css('display') === 'none') {
                            // This means it was a revision, keep display-only
                            $('#rehabilitasiDropdownContainer').hide();
                            $('#rehabilitasiInfoDisplay').show();
                        } else {
                            // This means it was a new entry or admin edit, show dropdown
                            $('#rehabilitasiDropdownContainer').show();
                            $('#rehabilitasiInfoDisplay').hide();
                        }
                    }
                });
            });

            // Handle change event for status dropdown
            $('#inputStatus').on('change', function() {
                toggleCatatanField();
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
                alertContainer.append(alertHtml); // Use append instead of insertAdjacentHTML for jQuery object

                // Auto-hide alert after 5 seconds
                setTimeout(() => {
                    const alertElement = alertContainer.children().last(); // Get the last appended alert
                    if (alertElement) {
                        const bsAlert = new bootstrap.Alert(alertElement[0]); // Pass the native DOM element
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