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

    <?= $this->include('partials/sidebar_pimpinan') ?>

    <div class="main-content">
        <button
            type="button"
            class="btn btn-success mb-4 px-4 py-2"
            data-bs-toggle="modal"
            data-bs-target="#formModalPenanaman"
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
                <?php if (!empty($dataPenanaman)): ?>
                    <?php foreach ($dataPenanaman as $row): ?>
                        <tr data-id_penanaman="<?= esc($row['id_penanaman']) ?>" data-row='<?= esc(json_encode($row), 'attr') ?>'>
                            <td><?= esc($row['id_rehabilitasi']) ?></td>
                            <td><?= esc($row['nama_pemegang'] ?? $row['nama_lokasi_teks'] ?? '-') ?></td>
                            <td><?= esc($row['status']) ?></td>
                            <td>
                                <button class="btn btn-outline-success btn-sm me-2 btn-preview" data-id_penanaman="<?= esc($row['id_penanaman']) ?>"><i class="fas fa-eye"></i> Preview</button>
                                <?php if ($row['status'] === 'diproses'): ?>
                                    <button class="btn btn-outline-success btn-sm me-2 btn-verifikasi" data-id_penanaman="<?= esc($row['id_penanaman']) ?>"><i class="fas fa-check-circle"></i> Verifikasi</button>
                                <?php elseif ($row['status'] === 'belum lengkap'): ?>
                                    <button class="btn btn-outline-warning btn-sm me-2 btn-edit" data-id_penanaman="<?= esc($row['id_penanaman']) ?>"><i class="fas fa-redo"></i> Revisi Data</button>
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

    <div class="modal fade" id="formModalPenanaman" tabindex="-1" aria-labelledby="formModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="formModalLabel">Tambah Data Penanaman</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="formPenanaman" method="post" enctype="multipart/form-data">
                        <input type="hidden" name="id_penanaman" id="id_penanaman">
                        <div class="mb-3">
                            <label for="id_rehabilitasi" class="form-label">Lokasi</label>
                            <select class="form-control" id="id_rehabilitasi" name="id_rehabilitasi">
                                <option value="">-- Pilih Data --</option>
                                 <?php foreach ($lokasiApprovedList as $lokasi): ?>
    <option value="<?= $lokasi['id_rehabilitasi'] ?>"><?= esc($lokasi['id_rehabilitasi']) . ' - ' . esc($lokasi['nama_pemegang']) ?></option>
<?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="thn_tanam_blok1" class="form-label">Tahun Tanam Blok 1</label>
                            <input type="text" class="form-control" id="thn_tanam_blok1" name="thn_tanam_blok1">
                        </div>
                        <div class="mb-3">
                            <label for="luas_tanam_ha_blok1" class="form-label">Luas Tanam (Ha) Blok 1</label>
                            <input type="text" class="form-control" id="luas_tanam_ha_blok1" name="luas_tanam_ha_blok1">
                        </div>
                        <div class="mb-3">
                            <label for="desa_blok1" class="form-label">Desa Blok 1</label>
                            <input type="text" class="form-control" id="desa_blok1" name="desa_blok1">
                        </div>
                        <div class="mb-3">
                            <label for="kecamatan_blok1" class="form-label">Kecamatan Blok 1</label>
                            <input type="text" class="form-control" id="kecamatan_blok1" name="kecamatan_blok1">
                        </div>
                        <div class="mb-3">
                            <label for="kabupaten_blok1" class="form-label">Kabupaten Blok 1</label>
                            <input type="text" class="form-control" id="kabupaten_blok1" name="kabupaten_blok1">
                        </div>
                        <div class="mb-3">
                            <label for="provinsi_blok1" class="form-label">Provinsi Blok 1</label>
                            <input type="text" class="form-control" id="provinsi_blok1" name="provinsi_blok1">
                        </div>
                        <div class="mb-3">
                            <label for="fungsi_kh_blok1" class="form-label">Fungsi KH Blok 1</label>
                            <input type="text" class="form-control" id="fungsi_kh_blok1" name="fungsi_kh_blok1">
                        </div>
                        <div class="mb-3">
                            <label for="nama_kh_blok1" class="form-label">Nama KH Blok 1</label>
                            <input type="text" class="form-control" id="nama_kh_blok1" name="nama_kh_blok1">
                        </div>
                        <div class="mb-3">
                            <label for="link_foto_blok1" class="form-label">Link Foto Blok 1</label>
                            <input type="text" class="form-control" id="link_foto_blok1" name="link_foto_blok1">
                        </div>
                        <div class="mb-3">
                            <label for="mon_freq_thn_blok1" class="form-label">Mon Frekuensi Tahunan Blok 1</label>
                            <input type="text" class="form-control" id="mon_freq_thn_blok1" name="mon_freq_thn_blok1">
                        </div>
                        <div class="mb-3">
                            <label for="no_surat_mohon_po_blok1" class="form-label">Nomor Surat Mohon PO Blok 1</label>
                            <input type="text" class="form-control" id="no_surat_mohon_po_blok1" name="no_surat_mohon_po_blok1">
                        </div>
                        <div class="mb-3">
                            <label for="tgl_surat_mohon_po_blok1" class="form-label">Tanggal Surat Mohon PO Blok 1</label>
                            <input type="date" class="form-control" id="tgl_surat_mohon_po_blok1" name="tgl_surat_mohon_po_blok1">
                        </div>
                        <div class="mb-3">
                            <label for="file_surat_mohon_po_blok1" class="form-label">File Surat Mohon PO Blok 1</label>
                            <input type="file" class="form-control" id="file_surat_mohon_po_blok1" name="file_surat_mohon_po_blok1">
                            <small class="form-text text-muted" id="current_file_surat_mohon_po_blok1"></small>
                        </div>
                        <div class="mb-3">
                            <label for="no_ba_mon_po_blok1" class="form-label">Nomor Berita Acara Mon PO Blok 1</label>
                            <input type="text" class="form-control" id="no_ba_mon_po_blok1" name="no_ba_mon_po_blok1">
                        </div>
                        <div class="mb-3">
                            <label for="tgl_ba_mon_po_blok1" class="form-label">Tanggal Berita Acara Mon PO Blok 1</label>
                            <input type="date" class="form-control" id="tgl_ba_mon_po_blok1" name="tgl_ba_mon_po_blok1">
                        </div>
                        <div class="mb-3">
                            <label for="file_ba_mon_po_blok1" class="form-label">File Berita Acara Mon PO Blok 1</label>
                            <input type="file" class="form-control" id="file_ba_mon_po_blok1" name="file_ba_mon_po_blok1">
                            <small class="form-text text-muted" id="current_file_ba_mon_po_blok1"></small>
                        </div>

                        <div class="mb-3">
                            <label for="thn_tanam_blok2" class="form-label">Tahun Tanam Blok 2</label>
                            <input type="text" class="form-control" id="thn_tanam_blok2" name="thn_tanam_blok2">
                        </div>
                        <div class="mb-3">
                            <label for="luas_tanam_ha_blok2" class="form-label">Luas Tanam (Ha) Blok 2</label>
                            <input type="text" class="form-control" id="luas_tanam_ha_blok2" name="luas_tanam_ha_blok2">
                        </div>
                        <div class="mb-3">
                            <label for="desa_blok2" class="form-label">Desa Blok 2</label>
                            <input type="text" class="form-control" id="desa_blok2" name="desa_blok2">
                        </div>
                        <div class="mb-3">
                            <label for="kecamatan_blok2" class="form-label">Kecamatan Blok 2</label>
                            <input type="text" class="form-control" id="kecamatan_blok2" name="kecamatan_blok2">
                        </div>
                        <div class="mb-3">
                            <label for="kabupaten_blok2" class="form-label">Kabupaten Blok 2</label>
                            <input type="text" class="form-control" id="kabupaten_blok2" name="kabupaten_blok2">
                        </div>
                        <div class="mb-3">
                            <label for="provinsi_blok2" class="form-label">Provinsi Blok 2</label>
                            <input type="text" class="form-control" id="provinsi_blok2" name="provinsi_blok2">
                        </div>
                        <div class="mb-3">
                            <label for="fungsi_kh_blok2" class="form-label">Fungsi KH Blok 2</label>
                            <input type="text" class="form-control" id="fungsi_kh_blok2" name="fungsi_kh_blok2">
                        </div>
                        <div class="mb-3">
                            <label for="nama_kh_blok2" class="form-label">Nama KH Blok 2</label>
                            <input type="text" class="form-control" id="nama_kh_blok2" name="nama_kh_blok2">
                        </div>
                        <div class="mb-3">
                            <label for="link_foto_blok2" class="form-label">Link Foto Blok 2</label>
                            <input type="text" class="form-control" id="link_foto_blok2" name="link_foto_blok2">
                        </div>
                        <div class="mb-3">
                            <label for="mon_freq_thn_blok2" class="form-label">Mon Frekuensi Tahunan Blok 2</label>
                            <input type="text" class="form-control" id="mon_freq_thn_blok2" name="mon_freq_thn_blok2">
                        </div>
                        <div class="mb-3">
                            <label for="no_surat_mohon_po_blok2" class="form-label">Nomor Surat Mohon PO Blok 2</label>
                            <input type="text" class="form-control" id="no_surat_mohon_po_blok2" name="no_surat_mohon_po_blok2">
                        </div>
                        <div class="mb-3">
                            <label for="tgl_surat_mohon_po_blok2" class="form-label">Tanggal Surat Mohon PO Blok 2</label>
                            <input type="date" class="form-control" id="tgl_surat_mohon_po_blok2" name="tgl_surat_mohon_po_blok2">
                        </div>
                        <div class="mb-3">
                            <label for="file_surat_mohon_po_blok2" class="form-label">File Surat Mohon PO Blok 2</label>
                            <input type="file" class="form-control" id="file_surat_mohon_po_blok2" name="file_surat_mohon_po_blok2">
                            <small class="form-text text-muted" id="current_file_surat_mohon_po_blok2"></small>
                        </div>
                        <div class="mb-3">
                            <label for="no_ba_mon_po_blok2" class="form-label">Nomor Berita Acara Mon PO Blok 2</label>
                            <input type="text" class="form-control" id="no_ba_mon_po_blok2" name="no_ba_mon_po_blok2">
                        </div>
                        <div class="mb-3">
                            <label for="tgl_ba_mon_po_blok2" class="form-label">Tanggal Berita Acara Mon PO Blok 2</label>
                            <input type="date" class="form-control" id="tgl_ba_mon_po_blok2" name="tgl_ba_mon_po_blok2">
                        </div>
                        <div class="mb-3">
                            <label for="file_ba_mon_po_blok2" class="form-label">File Berita Acara Mon PO Blok 2</label>
                            <input type="file" class="form-control" id="file_ba_mon_po_blok2" name="file_ba_mon_po_blok2">
                            <small class="form-text text-muted" id="current_file_ba_mon_po_blok2"></small>
                        </div>

                        <div class="mb-3">
                            <label for="thn_tanam_blok3" class="form-label">Tahun Tanam Blok 3</label>
                            <input type="text" class="form-control" id="thn_tanam_blok3" name="thn_tanam_blok3">
                        </div>
                        <div class="mb-3">
                            <label for="luas_tanam_ha_blok3" class="form-label">Luas Tanam (Ha) Blok 3</label>
                            <input type="text" class="form-control" id="luas_tanam_ha_blok3" name="luas_tanam_ha_blok3">
                        </div>
                        <div class="mb-3">
                            <label for="desa_blok3" class="form-label">Desa Blok 3</label>
                            <input type="text" class="form-control" id="desa_blok3" name="desa_blok3">
                        </div>
                        <div class="mb-3">
                            <label for="kecamatan_blok3" class="form-label">Kecamatan Blok 3</label>
                            <input type="text" class="form-control" id="kecamatan_blok3" name="kecamatan_blok3">
                        </div>
                        <div class="mb-3">
                            <label for="kabupaten_blok3" class="form-label">Kabupaten Blok 3</label>
                            <input type="text" class="form-control" id="kabupaten_blok3" name="kabupaten_blok3">
                        </div>
                        <div class="mb-3">
                            <label for="provinsi_blok3" class="form-label">Provinsi Blok 3</label>
                            <input type="text" class="form-control" id="provinsi_blok3" name="provinsi_blok3">
                        </div>
                        <div class="mb-3">
                            <label for="fungsi_kh_blok3" class="form-label">Fungsi KH Blok 3</label>
                            <input type="text" class="form-control" id="fungsi_kh_blok3" name="fungsi_kh_blok3">
                        </div>
                        <div class="mb-3">
                            <label for="nama_kh_blok3" class="form-label">Nama KH Blok 3</label>
                            <input type="text" class="form-control" id="nama_kh_blok3" name="nama_kh_blok3">
                        </div>
                        <div class="mb-3">
                            <label for="link_foto_blok3" class="form-label">Link Foto Blok 3</label>
                            <input type="text" class="form-control" id="link_foto_blok3" name="link_foto_blok3">
                        </div>
                        <div class="mb-3">
                            <label for="mon_freq_thn_blok3" class="form-label">Mon Frekuensi Tahunan Blok 3</label>
                            <input type="text" class="form-control" id="mon_freq_thn_blok3" name="mon_freq_thn_blok3">
                        </div>
                        <div class="mb-3">
                            <label for="no_surat_mohon_po_blok3" class="form-label">Nomor Surat Mohon PO Blok 3</label>
                            <input type="text" class="form-control" id="no_surat_mohon_po_blok3" name="no_surat_mohon_po_blok3">
                        </div>
                        <div class="mb-3">
                            <label for="tgl_surat_mohon_po_blok3" class="form-label">Tanggal Surat Mohon PO Blok 3</label>
                            <input type="date" class="form-control" id="tgl_surat_mohon_po_blok3" name="tgl_surat_mohon_po_blok3">
                        </div>
                        <div class="mb-3">
                            <label for="file_surat_mohon_po_blok3" class="form-label">File Surat Mohon PO Blok 3</label>
                            <input type="file" class="form-control" id="file_surat_mohon_po_blok3" name="file_surat_mohon_po_blok3">
                            <small class="form-text text-muted" id="current_file_surat_mohon_po_blok3"></small>
                        </div>
                        <div class="mb-3">
                            <label for="no_ba_mon_po_blok3" class="form-label">Nomor Berita Acara Mon PO Blok 3</label>
                            <input type="text" class="form-control" id="no_ba_mon_po_blok3" name="no_ba_mon_po_blok3">
                        </div>
                        <div class="mb-3">
                            <label for="tgl_ba_mon_po_blok3" class="form-label">Tanggal Berita Acara Mon PO Blok 3</label>
                            <input type="date" class="form-control" id="tgl_ba_mon_po_blok3" name="tgl_ba_mon_po_blok3">
                        </div>
                        <div class="mb-3">
                            <label for="file_ba_mon_po_blok3" class="form-label">File Berita Acara Mon PO Blok 3</label>
                            <input type="file" class="form-control" id="file_ba_mon_po_blok3" name="file_ba_mon_po_blok3">
                            <small class="form-text text-muted" id="current_file_ba_mon_po_blok3"></small>
                        </div>
                        
                        <div class="mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-control" id="status" name="status">
                                <option value="diproses">Diproses</option>
                                <option value="lengkap">Lengkap</option>
                            </select>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                            <button type="submit" class="btn btn-primary">Simpan Data</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="previewModal" tabindex="-1" aria-labelledby="previewModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="previewModalLabel">Detail Data Penanaman</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="previewModalBody">
                    </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="verifikasiModal" tabindex="-1" aria-labelledby="verifikasiModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="verifikasiModalLabel">Verifikasi Data Penanaman</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="formVerifikasi">
                        <input type="hidden" id="verifikasi_id_penanaman" name="id_penanaman">
                        <div class="mb-3">
                            <label for="verifikasi_status" class="form-label">Status</label>
                            <select class="form-control" id="verifikasi_status" name="status" required>
                                <option value="lengkap">lengkap</option>
                                <option value="belum lengkap">belum lengkap</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="verifikasi_catatan" class="form-label">Catatan</label>
                            <textarea class="form-control" id="verifikasi_catatan" name="catatan" rows="3"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/js/all.min.js"></script>
    <script>
        $(document).ready(function() {
            const formModal = new bootstrap.Modal(document.getElementById('formModalPenanaman'));
            const verifikasiModal = new bootstrap.Modal(document.getElementById('verifikasiModal'));
            const previewModal = new bootstrap.Modal(document.getElementById('previewModal'));

            function showAlert(type, message) {
                const alertHtml = `<div class="alert alert-${type} alert-dismissible fade show" role="alert">
                                    ${message}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                  </div>`;
                $('.alert-container').html(alertHtml);
            }

            function loadData() {
                $.ajax({
                    url: '<?= base_url('pimpinan/getAllPenanamanPimpinan') ?>',
                    type: 'GET',
                    dataType: 'json',
                    success: function(response) {
                        $('#dataTabel').empty();
                        if (response.length > 0) {
                            response.forEach((item, index) => {
                                const row = `
                                    <tr data-id_penanaman="${item.id_penanaman}" data-row='${JSON.stringify(item)}'>
                                        <td>${item.id_rehabilitasi}</td>
                                        <td>${item.nama_pemegang || item.nama_lokasi_teks || '-'}</td>
                                        <td>${item.status}</td>
                                        <td>
                                            <button class="btn btn-outline-success btn-sm me-2 btn-preview" data-id_penanaman="${item.id_penanaman}"><i class="fas fa-eye"></i> Preview</button>
                                            ${item.status === 'diproses' ? 
                                                `<button class="btn btn-outline-success btn-sm me-2 btn-verifikasi" data-id_penanaman="${item.id_penanaman}"><i class="fas fa-check-circle"></i> Verifikasi</button>` : ''}
                                            ${item.status === 'belum lengkap' ? 
                                                `<button class="btn btn-outline-warning btn-sm me-2 btn-edit" data-id_penanaman="${item.id_penanaman}"><i class="fas fa-redo"></i> Revisi Data</button>` : ''}
                                        </td>
                                    </tr>
                                `;
                                $('#dataTabel').append(row);
                            });
                        } else {
                            $('#dataTabel').html('<tr><td colspan="4" class="text-center py-4">Belum ada data. Silakan tambahkan data baru.</td></tr>');
                        }
                    },
                    error: function(xhr) {
                        showAlert('danger', 'Gagal memuat data penanaman.');
                        console.error('Error loading data:', xhr.responseText);
                    }
                });
            }

            // Aksi tombol Tambah
            $('#btnTambahData').on('click', function() {
                $('#formPenanaman')[0].reset();
                $('#id_penanaman').val('');
                $('#formModalLabel').text('Tambah Data Penanaman');
                $('.current-file').text('');
                formModal.show();
            });

            // Aksi tombol Edit
            $(document).on('click', '.btn-edit', function() {
                const id = $(this).data('id_penanaman');
                $('#formModalLabel').text('Edit Data Penanaman');

                $.ajax({
                    url: '<?= base_url('pimpinan/penanaman/') ?>' + id,
                    type: 'GET',
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            const data = response.data;
                            $('#id_penanaman').val(data.id_penanaman);
                            $('#id_rehabilitasi').val(data.id_rehabilitasi);
                            $('#thn_tanam_blok1').val(data.thn_tanam_blok1);
                            $('#luas_tanam_ha_blok1').val(data.luas_tanam_ha_blok1);
                            $('#desa_blok1').val(data.desa_blok1);
                            $('#kecamatan_blok1').val(data.kecamatan_blok1);
                            $('#kabupaten_blok1').val(data.kabupaten_blok1);
                            $('#provinsi_blok1').val(data.provinsi_blok1);
                            $('#fungsi_kh_blok1').val(data.fungsi_kh_blok1);
                            $('#nama_kh_blok1').val(data.nama_kh_blok1);
                            $('#link_foto_blok1').val(data.link_foto_blok1);
                            $('#mon_freq_thn_blok1').val(data.mon_freq_thn_blok1);
                            $('#no_surat_mohon_po_blok1').val(data.no_surat_mohon_po_blok1);
                            $('#tgl_surat_mohon_po_blok1').val(data.tgl_surat_mohon_po_blok1);
                            $('#no_ba_mon_po_blok1').val(data.no_ba_mon_po_blok1);
                            $('#tgl_ba_mon_po_blok1').val(data.tgl_ba_mon_po_blok1);
                            $('#thn_tanam_blok2').val(data.thn_tanam_blok2);
                            $('#luas_tanam_ha_blok2').val(data.luas_tanam_ha_blok2);
                            $('#desa_blok2').val(data.desa_blok2);
                            $('#kecamatan_blok2').val(data.kecamatan_blok2);
                            $('#kabupaten_blok2').val(data.kabupaten_blok2);
                            $('#provinsi_blok2').val(data.provinsi_blok2);
                            $('#fungsi_kh_blok2').val(data.fungsi_kh_blok2);
                            $('#nama_kh_blok2').val(data.nama_kh_blok2);
                            $('#link_foto_blok2').val(data.link_foto_blok2);
                            $('#mon_freq_thn_blok2').val(data.mon_freq_thn_blok2);
                            $('#no_surat_mohon_po_blok2').val(data.no_surat_mohon_po_blok2);
                            $('#tgl_surat_mohon_po_blok2').val(data.tgl_surat_mohon_po_blok2);
                            $('#no_ba_mon_po_blok2').val(data.no_ba_mon_po_blok2);
                            $('#tgl_ba_mon_po_blok2').val(data.tgl_ba_mon_po_blok2);
                            $('#thn_tanam_blok3').val(data.thn_tanam_blok3);
                            $('#luas_tanam_ha_blok3').val(data.luas_tanam_ha_blok3);
                            $('#desa_blok3').val(data.desa_blok3);
                            $('#kecamatan_blok3').val(data.kecamatan_blok3);
                            $('#kabupaten_blok3').val(data.kabupaten_blok3);
                            $('#provinsi_blok3').val(data.provinsi_blok3);
                            $('#fungsi_kh_blok3').val(data.fungsi_kh_blok3);
                            $('#nama_kh_blok3').val(data.nama_kh_blok3);
                            $('#link_foto_blok3').val(data.link_foto_blok3);
                            $('#mon_freq_thn_blok3').val(data.mon_freq_thn_blok3);
                            $('#no_surat_mohon_po_blok3').val(data.no_surat_mohon_po_blok3);
                            $('#tgl_surat_mohon_po_blok3').val(data.tgl_surat_mohon_po_blok3);
                            $('#no_ba_mon_po_blok3').val(data.no_ba_mon_po_blok3);
                            $('#tgl_ba_mon_po_blok3').val(data.tgl_ba_mon_po_blok3);
                            $('#status').val(data.status);
                            
                            // Tampilkan nama file yang sudah ada
                            $('#current_file_surat_mohon_po_blok1').text(data.file_surat_mohon_po_blok1 ? `File saat ini: ${data.file_surat_mohon_po_blok1}` : '');
                            $('#current_file_ba_mon_po_blok1').text(data.file_ba_mon_po_blok1 ? `File saat ini: ${data.file_ba_mon_po_blok1}` : '');
                            $('#current_file_surat_mohon_po_blok2').text(data.file_surat_mohon_po_blok2 ? `File saat ini: ${data.file_surat_mohon_po_blok2}` : '');
                            $('#current_file_ba_mon_po_blok2').text(data.file_ba_mon_po_blok2 ? `File saat ini: ${data.file_ba_mon_po_blok2}` : '');
                            $('#current_file_surat_mohon_po_blok3').text(data.file_surat_mohon_po_blok3 ? `File saat ini: ${data.file_surat_mohon_po_blok3}` : '');
                            $('#current_file_ba_mon_po_blok3').text(data.file_ba_mon_po_blok3 ? `File saat ini: ${data.file_ba_mon_po_blok3}` : '');

                            formModal.show();
                        } else {
                            showAlert('danger', response.message);
                        }
                    },
                    error: function(xhr) {
                        showAlert('danger', 'Terjadi kesalahan saat mengambil data.');
                    }
                });
            });

            // Aksi tombol Preview
            $(document).on('click', '.btn-preview', function() {
                const id = $(this).data('id_penanaman');
                $.ajax({
                    url: '<?= base_url('pimpinan/penanaman/') ?>' + id,
                    type: 'GET',
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            const data = response.data;
                            let previewHtml = `
                                <div class="preview-field">
                                    <label class="preview-field-label">ID Rehabilitasi</label>
                                    <div class="preview-field-value">${data.id_rehabilitasi}</div>
                                </div>
                                <div class="preview-field">
                                    <label class="preview-field-label">Status</label>
                                    <div class="preview-field-value">${data.status}</div>
                                </div>
                                <h5 class="preview-section-title">Blok 1</h5>
                                <div class="preview-field">
                                    <label class="preview-field-label">Tahun Tanam</label>
                                    <div class="preview-field-value">${data.thn_tanam_blok1}</div>
                                </div>
                                <div class="preview-field">
                                    <label class="preview-field-label">Luas Tanam (Ha)</label>
                                    <div class="preview-field-value">${data.luas_tanam_ha_blok1}</div>
                                </div>
                                <div class="preview-field">
                                    <label class="preview-field-label">Desa</label>
                                    <div class="preview-field-value">${data.desa_blok1}</div>
                                </div>
                                <div class="preview-field">
                                    <label class="preview-field-label">Kecamatan</label>
                                    <div class="preview-field-value">${data.kecamatan_blok1}</div>
                                </div>
                                <div class="preview-field">
                                    <label class="preview-field-label">Kabupaten</label>
                                    <div class="preview-field-value">${data.kabupaten_blok1}</div>
                                </div>
                                <div class="preview-field">
                                    <label class="preview-field-label">Provinsi</label>
                                    <div class="preview-field-value">${data.provinsi_blok1}</div>
                                </div>
                                <div class="preview-field">
                                    <label class="preview-field-label">Fungsi KH</label>
                                    <div class="preview-field-value">${data.fungsi_kh_blok1}</div>
                                </div>
                                <div class="preview-field">
                                    <label class="preview-field-label">Nama KH</label>
                                    <div class="preview-field-value">${data.nama_kh_blok1}</div>
                                </div>
                                <div class="preview-field">
                                    <label class="preview-field-label">Link Foto</label>
                                    <div class="preview-field-value"><a href="${data.link_foto_blok1}" target="_blank">${data.link_foto_blok1}</a></div>
                                </div>
                                <div class="preview-field">
                                    <label class="preview-field-label">Mon Frekuensi Tahunan</label>
                                    <div class="preview-field-value">${data.mon_freq_thn_blok1}</div>
                                </div>
                                <div class="preview-field">
                                    <label class="preview-field-label">Nomor Surat Mohon PO</label>
                                    <div class="preview-field-value">${data.no_surat_mohon_po_blok1}</div>
                                </div>
                                <div class="preview-field">
                                    <label class="preview-field-label">Tanggal Surat Mohon PO</label>
                                    <div class="preview-field-value">${data.tgl_surat_mohon_po_blok1}</div>
                                </div>
                                <div class="preview-field">
                                    <label class="preview-field-label">File Surat Mohon PO</label>
                                    <div class="preview-field-value"><a href="<?= base_url('uploads/penanaman/') ?>${data.file_surat_mohon_po_blok1}" target="_blank">${data.file_surat_mohon_po_blok1}</a></div>
                                </div>
                                <div class="preview-field">
                                    <label class="preview-field-label">Nomor Berita Acara Mon PO</label>
                                    <div class="preview-field-value">${data.no_ba_mon_po_blok1}</div>
                                </div>
                                <div class="preview-field">
                                    <label class="preview-field-label">Tanggal Berita Acara Mon PO</label>
                                    <div class="preview-field-value">${data.tgl_ba_mon_po_blok1}</div>
                                </div>
                                <div class="preview-field">
                                    <label class="preview-field-label">File Berita Acara Mon PO</label>
                                    <div class="preview-field-value"><a href="<?= base_url('uploads/penanaman/') ?>${data.file_ba_mon_po_blok1}" target="_blank">${data.file_ba_mon_po_blok1}</a></div>
                                </div>
                                <h5 class="preview-section-title">Blok 2</h5>
                                <div class="preview-field">
                                    <label class="preview-field-label">Tahun Tanam</label>
                                    <div class="preview-field-value">${data.thn_tanam_blok2}</div>
                                </div>
                                <div class="preview-field">
                                    <label class="preview-field-label">Luas Tanam (Ha)</label>
                                    <div class="preview-field-value">${data.luas_tanam_ha_blok2}</div>
                                </div>
                                <div class="preview-field">
                                    <label class="preview-field-label">Desa</label>
                                    <div class="preview-field-value">${data.desa_blok2}</div>
                                </div>
                                <div class="preview-field">
                                    <label class="preview-field-label">Kecamatan</label>
                                    <div class="preview-field-value">${data.kecamatan_blok2}</div>
                                </div>
                                <div class="preview-field">
                                    <label class="preview-field-label">Kabupaten</label>
                                    <div class="preview-field-value">${data.kabupaten_blok2}</div>
                                </div>
                                <div class="preview-field">
                                    <label class="preview-field-label">Provinsi</label>
                                    <div class="preview-field-value">${data.provinsi_blok2}</div>
                                </div>
                                <div class="preview-field">
                                    <label class="preview-field-label">Fungsi KH</label>
                                    <div class="preview-field-value">${data.fungsi_kh_blok2}</div>
                                </div>
                                <div class="preview-field">
                                    <label class="preview-field-label">Nama KH</label>
                                    <div class="preview-field-value">${data.nama_kh_blok2}</div>
                                </div>
                                <div class="preview-field">
                                    <label class="preview-field-label">Link Foto</label>
                                    <div class="preview-field-value"><a href="${data.link_foto_blok2}" target="_blank">${data.link_foto_blok2}</a></div>
                                </div>
                                <div class="preview-field">
                                    <label class="preview-field-label">Mon Frekuensi Tahunan</label>
                                    <div class="preview-field-value">${data.mon_freq_thn_blok2}</div>
                                </div>
                                <div class="preview-field">
                                    <label class="preview-field-label">Nomor Surat Mohon PO</label>
                                    <div class="preview-field-value">${data.no_surat_mohon_po_blok2}</div>
                                </div>
                                <div class="preview-field">
                                    <label class="preview-field-label">Tanggal Surat Mohon PO</label>
                                    <div class="preview-field-value">${data.tgl_surat_mohon_po_blok2}</div>
                                </div>
                                <div class="preview-field">
                                    <label class="preview-field-label">File Surat Mohon PO</label>
                                    <div class="preview-field-value"><a href="<?= base_url('uploads/penanaman/') ?>${data.file_surat_mohon_po_blok2}" target="_blank">${data.file_surat_mohon_po_blok2}</a></div>
                                </div>
                                <div class="preview-field">
                                    <label class="preview-field-label">Nomor Berita Acara Mon PO</label>
                                    <div class="preview-field-value">${data.no_ba_mon_po_blok2}</div>
                                </div>
                                <div class="preview-field">
                                    <label class="preview-field-label">Tanggal Berita Acara Mon PO</label>
                                    <div class="preview-field-value">${data.tgl_ba_mon_po_blok2}</div>
                                </div>
                                <div class="preview-field">
                                    <label class="preview-field-label">File Berita Acara Mon PO</label>
                                    <div class="preview-field-value"><a href="<?= base_url('uploads/penanaman/') ?>${data.file_ba_mon_po_blok2}" target="_blank">${data.file_ba_mon_po_blok2}</a></div>
                                </div>
                                <h5 class="preview-section-title">Blok 3</h5>
                                <div class="preview-field">
                                    <label class="preview-field-label">Tahun Tanam</label>
                                    <div class="preview-field-value">${data.thn_tanam_blok3}</div>
                                </div>
                                <div class="preview-field">
                                    <label class="preview-field-label">Luas Tanam (Ha)</label>
                                    <div class="preview-field-value">${data.luas_tanam_ha_blok3}</div>
                                </div>
                                <div class="preview-field">
                                    <label class="preview-field-label">Desa</label>
                                    <div class="preview-field-value">${data.desa_blok3}</div>
                                </div>
                                <div class="preview-field">
                                    <label class="preview-field-label">Kecamatan</label>
                                    <div class="preview-field-value">${data.kecamatan_blok3}</div>
                                </div>
                                <div class="preview-field">
                                    <label class="preview-field-label">Kabupaten</label>
                                    <div class="preview-field-value">${data.kabupaten_blok3}</div>
                                </div>
                                <div class="preview-field">
                                    <label class="preview-field-label">Provinsi</label>
                                    <div class="preview-field-value">${data.provinsi_blok3}</div>
                                </div>
                                <div class="preview-field">
                                    <label class="preview-field-label">Fungsi KH</label>
                                    <div class="preview-field-value">${data.fungsi_kh_blok3}</div>
                                </div>
                                <div class="preview-field">
                                    <label class="preview-field-label">Nama KH</label>
                                    <div class="preview-field-value">${data.nama_kh_blok3}</div>
                                </div>
                                <div class="preview-field">
                                    <label class="preview-field-label">Link Foto</label>
                                    <div class="preview-field-value"><a href="${data.link_foto_blok3}" target="_blank">${data.link_foto_blok3}</a></div>
                                </div>
                                <div class="preview-field">
                                    <label class="preview-field-label">Mon Frekuensi Tahunan</label>
                                    <div class="preview-field-value">${data.mon_freq_thn_blok3}</div>
                                </div>
                                <div class="preview-field">
                                    <label class="preview-field-label">Nomor Surat Mohon PO</label>
                                    <div class="preview-field-value">${data.no_surat_mohon_po_blok3}</div>
                                </div>
                                <div class="preview-field">
                                    <label class="preview-field-label">Tanggal Surat Mohon PO</label>
                                    <div class="preview-field-value">${data.tgl_surat_mohon_po_blok3}</div>
                                </div>
                                <div class="preview-field">
                                    <label class="preview-field-label">File Surat Mohon PO</label>
                                    <div class="preview-field-value"><a href="<?= base_url('uploads/penanaman/') ?>${data.file_surat_mohon_po_blok3}" target="_blank">${data.file_surat_mohon_po_blok3}</a></div>
                                </div>
                                <div class="preview-field">
                                    <label class="preview-field-label">Nomor Berita Acara Mon PO</label>
                                    <div class="preview-field-value">${data.no_ba_mon_po_blok3}</div>
                                </div>
                                <div class="preview-field">
                                    <label class="preview-field-label">Tanggal Berita Acara Mon PO</label>
                                    <div class="preview-field-value">${data.tgl_ba_mon_po_blok3}</div>
                                </div>
                                <div class="preview-field">
                                    <label class="preview-field-label">File Berita Acara Mon PO</label>
                                    <div class="preview-field-value"><a href="<?= base_url('uploads/penanaman/') ?>${data.file_ba_mon_po_blok3}" target="_blank">${data.file_ba_mon_po_blok3}</a></div>
                                </div>
                            `;
                            $('#previewModalBody').html(previewHtml);
                            previewModal.show();
                        } else {
                            showAlert('danger', response.message);
                        }
                    },
                    error: function(xhr) {
                        showAlert('danger', 'Terjadi kesalahan saat mengambil data.');
                    }
                });
            });

            // Aksi tombol Verifikasi
            $(document).on('click', '.btn-verifikasi', function() {
                const id = $(this).data('id_penanaman');
                $('#verifikasi_id_penanaman').val(id);
                verifikasiModal.show();
            });

            // Aksi tombol Delete
            $(document).on('click', '.btn-delete', function() {
                const id = $(this).data('id_penanaman');
                if (confirm('Apakah Anda yakin ingin menghapus data ini?')) {
                    $.ajax({
                        url: `<?= base_url('pimpinan/hapusPenanaman/') ?>${id}`,
                        type: 'POST',
                        dataType: 'json',
                        success: function(response) {
                            if (response.status === 'success') {
                                showAlert('success', response.message);
                                loadData(); // Muat ulang data setelah berhasil
                            } else {
                                showAlert('danger', response.message);
                            }
                        },
                        error: function(xhr) {
                            showAlert('danger', 'Terjadi kesalahan saat menghapus data.');
                        }
                    });
                }
            });

            // Submit form tambah/edit data
            $('#formPenanaman').on('submit', function(e) {
                e.preventDefault();
                var formData = new FormData(this);

                $.ajax({
url: '<?= base_url('pimpinan/penanaman/simpan') ?>',                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            showAlert('success', response.message);
                            formModal.hide();
                            loadData(); // Muat ulang data setelah berhasil
                        } else {
                            showAlert('danger', response.message);
                        }
                    },
                    error: function(xhr) {
                        console.log(xhr.responseText);
                        showAlert('danger', 'Gagal menyimpan data.');
                    }
                });
            });

            // Submit form verifikasi
            $('#formVerifikasi').on('submit', function(e) {
                e.preventDefault();
                const formData = $(this).serialize();

                $.ajax({
                    url: '<?= base_url('pimpinan/verifikasiPenanaman') ?>',
                    type: 'POST',
                    data: formData,
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            showAlert('success', response.message);
                            verifikasiModal.hide();
                            loadData(); // Muat ulang data setelah berhasil
                        } else {
                            showAlert('danger', response.message);
                        }
                    },
                    error: function(xhr) {
                        showAlert('danger', 'Terjadi kesalahan saat verifikasi.');
                    }
                });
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
            
            // Initial data load
            loadData();
        });
    </script>
</body>
</html>