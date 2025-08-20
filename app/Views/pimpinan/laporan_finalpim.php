<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Data Rehabilitasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="cite: 1">
<style>
    body {
        font-family: 'Inter', sans-serif;
        background: white;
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
        background: white;
        padding: 40px 60px;
        overflow-y: auto;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    /* Removing H1 */
    h1 {
        display: none;
    }
    /* Adjust margin-top for add button if h1 is removed */
    .main-content .btn-success {
        margin-top: 0;
    }
    /* Table style */
    table {
        width: 100%;
        border-collapse: collapse;
        box-shadow: none;
        background: white;
        border-radius: 0;
        overflow: visible;
        margin-top: 20px;
        border: 1px solid black;
    }
    thead tr {
        background-color: white;
        color: black;
        text-align: center;
        font-weight: 600;
    }
    th, td {
        padding: 16px 25px;
        border: 1px solid black;
        word-wrap: break-word;
    }
    /* Center table headers */
    th {
        text-align: center;
        font-size: 1.1em;
        white-space: normal;
    }
    tbody tr:last-child td {
        border-bottom: 1px solid black;
    }
    tbody tr:hover {
        background-color: #f2f2f2;
    }

    /* Adjustments for table alignment */
    td {
        white-space: normal;
        overflow: visible;
        text-overflow: clip;
        max-width: none;
        text-align: center;
    }

    td:nth-child(6) {
        white-space: nowrap;
        width: 1%;
    }

    /* Buttons */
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


    /* Status Badges */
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

    /* Alerts */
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

    /* Modal styling */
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

    /* New styles for kop surat */
    .report-header {
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 2px solid black;
    }

    .report-header .logo {
        width: 100px;
        height: auto;
        vertical-align: middle;
        margin-right: 20px;
    }

    .report-header .company-info {
        display: inline-block;
        vertical-align: middle;
        text-align: center;
    }

    .report-header h5 {
        margin: 0;
        font-weight: bold;
        line-height: 1.2;
    }

    .report-header .address {
        font-style: italic;
        font-size: 14px;
        margin-top: 5px;
    }

    .report-title {
        text-align: center;
        margin-top: 30px;
        margin-bottom: 20px;
        font-size: 2rem;
        font-weight: bold;
        color: #333;
    }

    /* Styles for the button container at the bottom */
    .report-actions {
        margin-top: auto;
        padding-top: 30px;
        text-align: center;
    }

    .report-actions .btn {
        margin: 0 10px;
    }

    @media print {
        /* Perubahan utama: Menargetkan elemen html, body, dan semua elemen lainnya secara eksplisit */
        html, body, * {
            background: none !important;
            background-color: white !important;
            background-image: none !important;
            color: #000 !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        .main-content, .container {
            background-color: white !important;
            background: white !important;
            background-image: none !important;
            color: #000 !important;
        }

        .sidebar, .no-print, .alert {
            display: none !important;
        }

        .main-content {
            padding: 0 !important;
            margin: 0 auto !important;
            width: 100%;
            height: auto;
            min-height: auto;
            display: block;
        }

        .container {
            width: auto;
            padding: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            box-shadow: none;
            background: white;
            border-radius: 0;
            overflow: visible;
            margin-top: 20px;
            border: 1px solid black;
        }
        thead tr {
            background-color: white;
            color: black;
            text-align: center;
            font-weight: 600;
            border-bottom: 1px solid black;
        }
        th, td {
            padding: 16px 25px;
            border: 1px solid black;
            word-wrap: break-word;
        }

        /* Center table headers */
        th {
            text-align: center;
            font-size: 1.1em;
            white-space: normal;
        }

        /* Adjustments for table alignment */
        td {
            white-space: normal;
            overflow: visible;
            text-overflow: clip;
            max-width: none;
            text-align: center;
        }

        .report-header {
            border-bottom: 2px solid black !important;
            padding-bottom: 15px !important;
            margin-bottom: 20px !important;
        }

        .report-header .logo {
            width: 80px;
        }

        .report-header h5 {
            font-size: 1em;
        }

        .report-header .address {
            font-size: 0.8em;
        }

        .report-title {
            font-size: 1.5rem;
            margin-top: 20px !important;
            margin-bottom: 15px !important;
        }
    }
</style>
</head>
<body>

    <?= $this->include('partials/sidebar_pimpinan') ?>

<div class="main-content">
    <div class="container">
        <div class="report-header d-flex align-items-center justify-content-center">
            <img src="<?= base_url('assets/images/logo.jpg') ?>" alt="Logo" class="logo">
            <div class="company-info">
                <h6>DIREKTORAT JENDERAL PENGELOLAAN DAERAH ALIRAN SUNGAI DAN REHABILITASI HUTAN</h6>
                <h5>BALAI PENGELOLAAN DAERAH ALIRAN SUNGAI MUSI</h5>
                <h5>PROVINSI SUMATERA SELATAN</h5>
                <div class="address">
                    <b>Jl. Kolonel H. Burlian Km. 6,5 Punti Kayu Palembang</b>
                </div>
            </div>
        </div>

<style>
    .report-header .address {
        font-style: normal; 
        font-weight: normal; 
        font-size: 14px;
        margin-top: 5px;
    }
</style>
<h4 style="text-align: center;">Laporan Penilaian Data</h4>
        

        <?php if (!empty($results)) : ?>
            <style>
            table {
            width: 100%;
            border-collapse: collapse; /* Penting: menggabungkan border sel */
            border: 1px solid black; /* Border luar untuk tabel */
        }
        
        th, td, tr {
            border: 1px solid black; /* Ini adalah aturan yang paling penting */
            padding: 8px; /* Contoh padding, sesuaikan jika perlu */
            text-align: center; /* Contoh perataan teks */
            vertical-align: middle;
        }

        /* Opsi tambahan: atur border khusus untuk thead */
        thead th {
            border-bottom: 2px solid black;
        }
    </style>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <?php
                        foreach ($selectedFields as $table => $fields) {
                            foreach ($fields as $field) {
                                echo "<th>" . ucfirst(str_replace('_', ' ', $field)) . "</th>";
                            }
                        }
                        ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($results as $row) : ?>
                        <tr>
                            <?php
                            foreach ($selectedFields as $table => $fields) {
                                foreach ($fields as $field) {
                                    echo "<td>" . esc($row[$field] ?? '-') . "</td>";
                                }
                            }
                            ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else : ?>
            <div class="alert alert-warning">Data tidak ditemukan atau belum memilih field untuk ditampilkan.</div>
        <?php endif; ?>
    </div>

    <div class="report-actions no-print">
        <a href="<?= base_url('laporan') ?>" class="btn btn-secondary">🔙 Kembali ke Filter</a>
        <button onclick="window.print()" class="btn btn-primary">🖨️ Unduh PDF</button>
    </div>
</div>

</body>
</html>