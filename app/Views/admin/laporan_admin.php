<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Data Rehabilitasi</title>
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
   .sidebar {
        background-color: #6b9b78;
        padding: 30px 20px;
        width: 250px;
        color: white;
        min-height: 100vh;
        box-shadow: 2px 0 10px rgba(0,0,0,0.15);
        position: sticky;
        top: 0;
        display: flex;
        flex-direction: column;
    }
    .sidebar .profile-header {
        text-align: center;
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.3);
    }
    .sidebar .profile-header img {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid rgba(255, 255, 255, 0.8);
        margin-bottom: 10px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.2);
    }
    .sidebar .profile-header h4 {
        color: white;
        margin-bottom: 5px;
        font-weight: 600;
        font-size: 1.2rem;
    }
    .sidebar .profile-header p {
        color: rgba(255, 255, 255, 0.8);
        font-size: 0.9rem;
        margin: 0;
    }

    .sidebar ul {
        list-style: none;
        padding: 0; margin: 0;
        flex-grow: 1;
    }
    .sidebar li {
        margin-bottom: 15px;
        cursor: pointer;
        padding: 10px 15px;
        border-radius: 8px;
        transition: background-color 0.3s ease, transform 0.2s ease;
        display: flex;
        align-items: center;
        font-size: 1rem;
    }
    .sidebar li a {
        color: white;
        text-decoration: none;
        display: flex;
        align-items: center;
        width: 100%;
    }
    .sidebar li:hover:not(.logout) {
        background-color: #588b65;
        transform: translateX(5px);
    }
    .sidebar li.active {
        background-color: #588b65;
        font-weight: 600;
        padding: 10px 15px;
        margin-left: 0;
        margin-right: 0;
    }
    .sidebar li i {
        margin-right: 12px;
        font-size: 1.1rem;
    }
    .sidebar li.logout {
        margin-top: auto;
        font-weight: 600;
        background-color: #c0d8c1;
        border: 1px solid #9fc5a3;
        padding: 10px 15px;
        border-radius: 8px;
        transition: background-color 0.3s ease, color 0.3s ease, transform 0.2s ease;
    }
    .sidebar li.logout a {
        color: #4a7c5c;
    }
    .sidebar li.logout:hover {
        background-color: #9fc5a3;
        color: white;
        transform: translateX(5px);
    }
    .sidebar li.logout:hover a {
        color: white;
    }
    /* --- CSS BARU UNTUK SUBMENU --- */
    .sidebar ul li.has-submenu {
        position: relative;
        flex-direction: column;
        align-items: flex-start;
        padding: 0;
        margin-bottom: 0;
    }
    .sidebar ul li.has-submenu .dropdown-toggle {
        padding: 10px 15px;
        border-radius: 8px;
        width: 100%;
        display: flex;
        align-items: center;
    }
    .sidebar ul li.has-submenu .dropdown-toggle:hover {
        background-color: #588b65;
        transform: translateX(5px);
    }
    .sidebar ul .submenu {
        list-style: none;
        padding: 0;
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.3s ease-out;
        background-color: #588b65;
        border-radius: 8px;
        margin-top: 5px;
        width: 100%;
        margin-left: 0;
    }
    .sidebar ul li.has-submenu.open .submenu {
        max-height: 200px;
    }
    .sidebar ul .submenu li {
        padding: 0;
        margin-bottom: 5px;
        border-radius: 8px;
        transition: background-color 0.3s ease;
        width: 100%;
    }
    .sidebar ul .submenu li a {
        padding: 10px 15px 10px 30px;
        display: flex;
        align-items: center;
        color: white;
        text-decoration: none;
        width: 100%;
        border-radius: 8px;
    }
    .sidebar ul .submenu li:last-child {
        margin-bottom: 0;
    }
    .sidebar ul .submenu li:hover a {
        background-color: #4a7c5c;
        transform: none;
    }
    .sidebar ul .submenu li.active a {
        background-color: #4a7c5c;
        font-weight: 600;
    }
    /* --- AKHIR CSS BARU UNTUK SUBMENU --- */
    /* Main content */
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
    /* Table style */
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
    th {
        text-align: center;
        font-size: 1.1em;
        white-space: nowrap;
    }
    tbody tr:last-child td {
        border-bottom: none;
    }
    tbody tr:hover {
        background-color: #f2f8f5;
    }
    td {
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 200px;
        text-align: center;
    }
    td:nth-child(2), td:nth-child(3) {
        text-align: left;
        max-width: 250px;
    }
    td:nth-child(6) {
        white-space: nowrap;
        width: 1%;
    }
    .btn-action {
        border-radius: 8px;
        padding: 8px 15px;
        transition: background-color 0.3s, color 0.3s, border-color 0.3s, transform 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 0.9rem;
    }
    .btn-action.btn-info {
        background-color: #4a7c5c;
        border-color: #4a7c5c;
        color: white;
    }
    .btn-action.btn-info:hover {
        background-color: #3f6a4e;
        border-color: #3f6a4e;
        transform: translateY(-2px);
        box-shadow: 0 3px 8px rgba(0,0,0,0.1);
    }
    .btn-action.btn-primary {
        background-color: #3f6a4e;
        border-color: #3f6a4e;
        color: white;
    }
    .btn-action.btn-primary:hover {
        background-color: #345841;
        border-color: #345841;
        transform: translateY(-2px);
        box-shadow: 0 3px 8px rgba(0,0,0,0.1);
    }
    .table .btn-sm {
        width: 38px;
        height: 38px;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 0;
        flex-shrink: 0;
        border-radius: 8px;
        font-size: 1rem;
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
    .btn-info {
        background-color: #4a7c5c;
        border-color: #4a7c5c;
        color: white;
    }
    .btn-info:hover {
        background-color: #3f6a4e;
        border-color: #3f6a4e;
        color: white;
    }
    .btn-primary {
        background-color: #6b9b78;
        border-color: #6b9b78;
        color: white;
    }
    .btn-primary:hover {
        background-color: #588b65;
        border-color: #588b65;
        color: white;
    }
    .badge {
        padding: 0.5em 0.8em;
        border-radius: 0.5rem;
        font-weight: 600;
        font-size: 0.8em;
    }
    .badge-pending {
        background-color: #ffc107;
        color: #6a4f00;
    }
    .badge-approved {
        background-color: #28a745;
        color: white;
    }
    .badge-rejected {
        background-color: #dc3545;
        color: white;
    }
    .badge-in-process {
        background-color: #6c757d;
        color: white;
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
        background-color: #a4c3b2;
        border-color: #a4c3b2;
        color: #4a7c5c;
        border-radius: 8px;
        padding: 10px 20px;
        font-weight: 500;
    }
    .modal-footer .btn-secondary:hover {
        background-color: #90b39f;
        border-color: #90b39f;
        transform: translateY(-2px);
    }
    .form-label {
        font-weight: 500;
        color: #4a4a4a;
        margin-bottom: 8px;
    }
    .form-control, .form-select {
        border-radius: 8px;
        padding: 10px 15px;
        border: 1px solid #ced4da;
        box-shadow: inset 0 1px 2px rgba(0,0,0,0.05);
        transition: border-color 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
    }
    .form-control:focus, .form-select:focus {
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
    /* Modal for Admin Actions (Status and Notes) */
    .modal-admin-action .modal-header {
        background-color: #4a7c5c;
    }
    .modal-admin-action .modal-footer .btn-primary {
        background-color: #4a7c5c;
        border-color: #4a7c5c;
    }
    .modal-admin-action .modal-footer .btn-primary:hover {
        background-color: #3f6a4e;
        border-color: #3f6a4e;
    }
    /* --- CSS BARU UNTUK HALAMAN LAPORAN --- */
    .filter-container {
        background-color: white;
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        margin-bottom: 30px;
    }
    .filter-header {
        font-weight: 700;
        color: #4a4a4a;
        margin-bottom: 20px;
    }
    .filter-buttons {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
    }
    .filter-buttons .btn {
        flex-grow: 1;
        font-weight: 600;
        padding: 12px 20px;
        border-radius: 10px;
        transition: all 0.3s ease;
    }
    .filter-buttons .btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    .collapse.show .card-body {
        animation: fadeIn 0.5s ease-out;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .card-body h5 {
        font-weight: 600;
        color: #6b9b78;
        border-bottom: 2px solid #e9ecef;
        padding-bottom: 10px;
        margin-bottom: 20px;
    }
    .form-check-label {
        font-weight: 400;
        color: #333;
    }
    .btn-primary {
        background-color: #6b9b78;
        border-color: #6b9b78;
        font-weight: 600;
        padding: 12px 30px;
        border-radius: 10px;
        transition: all 0.3s ease;
    }
    .btn-primary:hover {
        background-color: #588b65;
        border-color: #588b65;
        transform: translateY(-3px);
        box-shadow: 0 6px 12px rgba(0,0,0,0.2);
    }
</style>
</head>
<body>

<?= $this->include('partials/sidebar_admin') ?>

<div class="main-content">
    <div class="container mt-5">
        <div class="filter-container">
            <h3 class="filter-header">Filter Laporan Data</h3>
            <div class="filter-buttons">
                <button class="btn btn-outline-primary" type="button" data-bs-toggle="collapse" data-bs-target="#filterAcara">
                    <i class="fas fa-calendar-alt"></i> Tabel Acara
                </button>
                <button class="btn btn-outline-success" type="button" data-bs-toggle="collapse" data-bs-target="#filterLokasi">
                    <i class="fas fa-map-marker-alt"></i> Tabel Lokasi
                </button>
                <button class="btn btn-outline-warning" type="button" data-bs-toggle="collapse" data-bs-target="#filterPenanaman">
                    <i class="fas fa-seedling"></i> Tabel Penanaman
                </button>
                <button class="btn btn-outline-danger" type="button" data-bs-toggle="collapse" data-bs-target="#filterPenilaian">
                    <i class="fas fa-file-invoice"></i> Tabel Penilaian
                </button>
                <button class="btn btn-outline-info" type="button" data-bs-toggle="collapse" data-bs-target="#filterPemeliharaan1">
                    <i class="fas fa-tree"></i> Tabel Pemeliharaan 1
                </button>
                <button class="btn btn-outline-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#filterPemeliharaan2">
                     <i class="fas fa-leaf"></i> Tabel Pemeliharaan 2
                </button>
            </div>

            <form action="<?= base_url('laporanadmin/generate') ?>" method="get">
                <div class="collapse mt-3" id="filterAcara">
                    <div class="card card-body">
                        <h5>Pilih Kolom dari Tabel <b>Acara</b></h5>
                        <div class="row">
                            <?php
                            $fieldsAcara = [
                                'nomor_surat_permohonan', 'tanggal_surat_permohonan', 'file_surat_permohonan',
                                'nomor_berita_acara', 'tanggal_berita_acara', 'file_berita_acara',
                                'tahun_pengesahan', 'file_rancangan_kegiatan', 'file_peta'
                            ];
                            foreach ($fieldsAcara as $field): ?>
                                <div class="col-md-4 mb-2">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="fields_acara[]" value="<?= $field ?>" id="<?= $field ?>">
                                        <label class="form-check-label" for="<?= $field ?>"><?= ucfirst(str_replace('_', ' ', $field)) ?></label>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <div class="collapse mt-3" id="filterLokasi">
                    <div class="card card-body">
                        <h5>Pilih Kolom dari Tabel <b>Lokasi</b></h5>
                        <div class="row">
                            <?php
                            $fieldsLokasi = [ 
                                'email', 'nama_pemegang', 'alamat_kantor', 'narahubung', 'nomor_HP',
                                'jenis_PPKH', 'luas', 'lokasi',
                                'desa', 'kecamatan', 'kabupaten', 'provinsi',
                                'file_sk', 'peta_PPKH',
                                'no_surat_usulan_penlok', 'tanggal_surat_usulan_penlok', 'file_surat_usulan_penlok',
                                'no_sk_penlok', 'tanggal_sk_penlok', 'luas_penlok',
                                'desa_penlok1', 'kecamatan_penlok1', 'kabupaten_penlok1', 'provinsi_penlok1',
                                'desa_penlok2', 'kecamatan_penlok2', 'kabupaten_penlok2', 'provinsi_penlok2',
                                'desa_penlok3', 'kecamatan_penlok3', 'kabupaten_penlok3', 'provinsi_penlok3',
                                'no_sk_penlok','tanggal_sk_penlok', 'file_sk_penlok'
                            ];
                            foreach ($fieldsLokasi as $field): ?>
                                <div class="col-md-4 mb-2">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="fields_lokasi[]" value="<?= $field ?>" id="<?= $field ?>">
                                        <label class="form-check-label" for="<?= $field ?>"><?= ucfirst(str_replace('_', ' ', $field)) ?></label>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <div class="collapse mt-3" id="filterPenanaman">
                    <div class="card card-body">
                        <h5>Pilih Kolom dari Tabel <b>Penanaman</b></h5>
                        <div class="row">
                            <?php
                            $fieldsPenanaman = ['thn_tanam_blok1', 'luas_tanam_ha_blok1', 'desa_blok1', 'kecamatan_blok1', 'kabupaten_blok1', 'provinsi_blok1', 'fungsi_kh_blok1', 'nama_kh_blok1', 'link_foto_blok1', 'mon_freq_thn_blok1', 'no_surat_mohon_po_blok1', 'tgl_surat_mohon_po_blok1', 'file_surat_mohon_po_blok1', 'no_ba_mon_po_blok1', 'tgl_ba_mon_po_blok1', 'file_ba_mon_po_blok1', 'thn_tanam_blok2', 'luas_tanam_ha_blok2', 'desa_blok2', 'kecamatan_blok2', 'kabupaten_blok2', 'provinsi_blok2', 'fungsi_kh_blok2', 'nama_kh_blok2', 'link_foto_blok2', 'mon_freq_thn_blok2', 'no_surat_mohon_po_blok2', 'tgl_surat_mohon_po_blok2', 'file_surat_mohon_po_blok2', 'no_ba_mon_po_blok2', 'tgl_ba_mon_po_blok2', 'file_ba_mon_po_blok2', 'thn_tanam_blok3', 'luas_tanam_ha_blok3', 'desa_blok3', 'kecamatan_blok3', 'kabupaten_blok3', 'provinsi_blok3', 'fungsi_kh_blok3', 'nama_kh_blok3', 'link_foto_blok3', 'mon_freq_thn_blok3', 'no_surat_mohon_po_blok3', 'tgl_surat_mohon_po_blok3', 'file_surat_mohon_po_blok3', 'no_ba_mon_po_blok3', 'tgl_ba_mon_po_blok3', 'file_ba_mon_po_blok3'];
                            foreach ($fieldsPenanaman as $field): ?>
                                <div class="col-md-4 mb-2">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="fields_penanaman[]" value="<?= $field ?>" id="<?= $field ?>">
                                        <label class="form-check-label" for="<?= $field ?>"><?= ucfirst(str_replace('_', ' ', $field)) ?></label>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <div class="collapse mt-3" id="filterPenilaian">
                    <div class="card card-body">
                        <h5>Pilih Kolom dari Tabel <b>Penilaian</b></h5>
                        <div class="row">
                            <?php
                            $fieldsPenilaian = ['nomor_surat_permohonan_penilaian',
        'tanggal_surat_permohonan_penilaian',
        'file_surat_permohonan_penilaian',
        'link_foto_geotagging_tanaman',
        'nomor_sk_tim_penilai',
        'tanggal_sk_tim_penilai',
        'file_sk_tim_penilai',
        'nomor_ba_hasil_penilaian',
        'tanggal_ba_hasil_penilaian',
        'file_ba_hasil_penilaian',
        'nomor_ba_serah_terima',
        'tanggal_ba_serah_terima',
        'file_ba_serah_terima',
        'peta_hasil_penilaian_tanaman_pdf',
        'peta_hasil_penilaian_tanaman_shp'];
                            foreach ($fieldsPenilaian as $field): ?>
                                <div class="col-md-4 mb-2">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="fields_penilaian[]" value="<?= $field ?>" id="<?= $field ?>">
                                        <label class="form-check-label" for="<?= $field ?>"><?= ucfirst(str_replace('_', ' ', $field)) ?></label>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <div class="collapse mt-3" id="filterPemeliharaan1">
                    <div class="card card-body">
                        <h5>Pilih Kolom dari Tabel <b>Pemeliharaan 1</b></h5>
                        <div class="row">
                            <?php
                            $fieldsPemeliharaan1 = ['penanaman_id',
        'blok1_tahun_pelaksanaan_p1',
        'blok1_luas_ha_p1',
        'blok1_link_foto_geotagging_p1',
        'blok1_jumlah_monitoring_p1',
        'blok1_no_surat_permohonan_monitoring',
        'blok1_tgl_surat_permohonan_monitoring',
        'blok1_file_surat_permohonan_monitoring',
        'blok1_no_ba_hasil_monitoring',
        'blok1_tgl_ba_hasil_monitoring',
        'blok1_file_ba_hasil_monitoring', // Akan menyimpan JSON string dari array nama file
        'blok2_tahun_pelaksanaan_p1',
        'blok2_luas_ha_p1',
        'blok2_link_foto_geotagging_p1',
        'blok2_jumlah_monitoring_p1',
        'blok2_no_surat_permohonan_monitoring',
        'blok2_tgl_surat_permohonan_monitoring',
        'blok2_file_surat_permohonan_monitoring',
        'blok2_no_ba_hasil_monitoring',
        'blok2_tgl_ba_hasil_monitoring',
        'blok2_file_ba_hasil_monitoring', // Akan menyimpan JSON string dari array nama file
        'blok3_tahun_pelaksanaan_p1',
        'blok3_luas_ha_p1',
        'blok3_link_foto_geotagging_p1',
        'blok3_jumlah_monitoring_p1',
        'blok3_no_surat_permohonan_monitoring',
        'blok3_tgl_surat_permohonan_monitoring',
        'blok3_file_surat_permohonan_monitoring',
        'blok3_no_ba_hasil_monitoring',
        'blok3_tgl_ba_hasil_monitoring',
        'blok3_file_ba_hasil_monitoring'];
                            foreach ($fieldsPemeliharaan1 as $field): ?>
                                <div class="col-md-4 mb-2">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="fields_pemeliharaan1[]" value="<?= $field ?>" id="<?= $field ?>">
                                        <label class="form-check-label" for="<?= $field ?>"><?= ucfirst(str_replace('_', ' ', $field)) ?></label>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <div class="collapse mt-3" id="filterPemeliharaan2">
                    <div class="card card-body">
                        <h5>Pilih Kolom dari Tabel <b>Pemeliharaan2</b></h5>
                        <div class="row">
                            <?php
                            $fieldsPemeliharaan2 = ['blok1_tahun_pelaksanaan_p2',
        'blok1_luas_ha_p2',
        'blok1_link_foto_geotagging_p2',
        'blok1_jumlah_monitoring_p2',
        'blok1_no_surat_permohonan_monitoring_p2',
        'blok1_tgl_surat_permohonan_monitoring_p2',
        'blok1_file_surat_permohonan_monitoring_p2',
        'blok1_no_ba_monitoring_p2',
        'blok1_tgl_ba_monitoring_p2',
        'blok1_file_ba_monitoring_p2',
        'blok2_tahun_pelaksanaan_p2',
        'blok2_luas_ha_p2',
        'blok2_link_foto_geotagging_p2',
        'blok2_jumlah_monitoring_p2',
        'blok2_no_surat_permohonan_monitoring_p2',
        'blok2_tgl_surat_permohonan_monitoring_p2',
        'blok2_file_surat_permohonan_monitoring_p2',
        'blok2_no_ba_monitoring_p2',
        'blok2_tgl_ba_monitoring_p2',
        'blok2_file_ba_monitoring_p2',
        'blok3_tahun_pelaksanaan_p2',
        'blok3_luas_ha_p2',
        'blok3_link_foto_geotagging_p2',
        'blok3_jumlah_monitoring_p2',
        'blok3_no_surat_permohonan_monitoring_p2',
        'blok3_tgl_surat_permohonan_monitoring_p2',
        'blok3_file_surat_permohonan_monitoring_p2',
        'blok3_no_ba_monitoring_p2',
        'blok3_tgl_ba_monitoring_p2',
        'blok3_file_ba_monitoring_p2',];
                            foreach ($fieldsPemeliharaan2 as $field): ?>
                                <div class="col-md-4 mb-2">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="fields_pemeliharaan2[]" value="<?= $field ?>" id="<?= $field ?>">
                                        <label class="form-check-label" for="<?= $field ?>"><?= ucfirst(str_replace('_', ' ', $field)) ?></label>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-file-alt me-2"></i>Tampilkan Laporan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>