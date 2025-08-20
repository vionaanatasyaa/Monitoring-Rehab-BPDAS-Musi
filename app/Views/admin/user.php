<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Data Pengguna</title>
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
            padding: 0; /* Penting: Hapus padding default li agar dropdown-toggle bisa mengatur padding-nya sendiri */
            margin-bottom: 0;
        }

        .sidebar ul li.has-submenu .dropdown-toggle {
            padding: 10px 15px; /* Padding yang sama dengan item li lainnya */
            border-radius: 8px;
            width: 100%;
            display: flex;
            align-items: center; /* Sejajarkan ikon dan teks */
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

        .sidebar ul .submenu li.open {
            max-height: 200px;
        }

        .sidebar ul .submenu li {
            padding: 0; /* Hapus padding pada li submenu, akan diatur oleh <a> di dalamnya */
            margin-bottom: 5px;
            border-radius: 8px;
            transition: background-color 0.3s ease;
            width: 100%;
        }

        .sidebar ul .submenu li a {
            padding: 10px 15px 10px 30px; /* Padding untuk tautan di dalam submenu. Sesuaikan 30px ini untuk indentasi */
            display: flex;
            align-items: center;
            color: white;
            text-decoration: none;
            width: 100%;
            border-radius: 8px; /* Agar hover bekerja di seluruh area */
        }

        .sidebar ul .submenu li:last-child {
            margin-bottom: 0;
        }

        .sidebar ul .submenu li:hover a { /* Hover pada <li> akan mengubah latar belakang <a> */
            background-color: #4a7c5c;
            transform: none;
        }

        .sidebar ul .submenu li.active a { /* Aktif pada <li> akan mengubah latar belakang <a> */
            background-color: #4a7c5c;
            font-weight: 600;
        }
        /* --- AKHIR CSS BARU UNTUK SUBMENU --- */

        .main-content {
            flex: 1;
            background: linear-gradient(to bottom right, #eaf1ed, #a4c3b2); /* Diagonal gradient */
            padding: 40px 60px; /* More padding for content */
            overflow-y: auto; /* Enable scrolling for main content if needed */
        }

        /* Gaya untuk area judul dan tombol, menggantikan card-header */
        .content-header-area {
            color: #4a7c5c;
            font-weight: 700;
            padding: 0 0 25px 0; /* Padding bawah untuk memisahkan dari tabel */
            display: flex;
            flex-direction: column; /* Stack items vertically */
            align-items: flex-start; /* Align items to the start (left) */
            gap: 15px; /* Space between title and button */
            margin-bottom: 20px; /* Jarak antara header area dengan tabel */
        }

        /* Gaya khusus untuk teks judul dalam content-header-area */
        .content-header-area .title-text {
            font-size: 2.2em; /* Ukuran font judul */
            margin-bottom: 0; /* Hapus margin default */
            font-weight: 700; /* Pastikan tebal */
            color: #4a7c5c; /* Warna hijau yang diinginkan */
        }

        /* Menghilangkan judul H1 */
        h1 {
            display: none; /* Menyembunyikan elemen h1 */
        }

        /* Table style */
        table {
            width: 100%;
            border-collapse: collapse;
            background: transparent; /* Pastikan tabel itu sendiri transparan */
            box-shadow: 0 4px 15px rgba(0,0,0,0.1); /* Menambah sedikit bayangan pada tabel */
            border-radius: 15px; /* Border radius untuk keseluruhan tabel */
            overflow: hidden; /* Penting untuk border-radius pada thead/tbody */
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
        tbody tr {
            background-color: white; /* Memberi latar belakang putih pada setiap baris isi tabel */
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
        /* Styles for action buttons within the table (Edit, Delete) */
        .btn-action {
            border: none;
            background: none;
            color: #6b9b78; /* Green color for icons */
            font-size: 1.1rem;
            padding: 5px 8px;
            border-radius: 5px;
            transition: color 0.2s ease, background-color 0.2s ease;
        }
        .btn-action:hover {
            color: #588b65; /* Darker green on hover */
            background-color: rgba(107, 155, 120, 0.1); /* Slight background on hover */
        }
        .btn-action.btn-delete {
            color: #dc3545; /* Red for delete button */
        }
        .btn-action.btn-delete:hover {
            color: #c82333;
            background-color: rgba(220, 53, 69, 0.1);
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

      <div class="sidebar">
        <div class="profile-header">
            <?php
                $userName = session()->get('full_name') ?? 'Pengguna';
                $userEmail = session()->get('email') ?? 'email@example.com';
                $userProfilePic = base_url(session()->get('foto_profil') ?? 'uploads/default_profile.png');
            ?>
            <img id="sidebarProfilePic" src="<?= esc($userProfilePic) ?>" alt="Profile Picture" class="img-fluid">
            <h4 id="sidebarUserName"><?= esc($userName) ?></h4>
            <p id="sidebarUserEmail"><?= esc($userEmail) ?></p>
            </div>
    <ul>
        <li class="<?php echo (strpos(current_url(), 'dashboard') !== false) ? 'active' : ''; ?>">
            <a href="<?= base_url('dashboard') ?>"><i class="fas fa-chart-line"></i> Dashboard</a>
        </li>

        <li class="<?php echo (strpos(current_url(), 'daftar') !== false) ? 'active' : ''; ?>">
            <a href="<?= base_url('daftar') ?>"><i class="fas fa-clipboard-check"></i> Verifikasi Data</a>
        </li>

       <li class="has-submenu <?php echo (strpos(current_url(), 'disetujui') !== false || strpos(current_url(), 'ditolak') !== false) ? 'active-parent' : ''; ?>">
            <a href="#" class="dropdown-toggle"><i class="fas fa-history"></i> Riwayat Data</a>
            <ul class="submenu" style="max-height: 0; overflow: hidden; transition: max-height 0.3s ease-out;">
                <li class="<?php echo (current_url() == base_url('disetujui')) ? 'active' : ''; ?>">
                    <a href="<?= base_url('disetujui') ?>"><i class="fas fa-check-circle"></i> Disetujui</a>
                </li>
                <li class="<?php echo (current_url() == base_url('ditolak')) ? 'active' : ''; ?>">
                    <a href="<?= base_url('ditolak') ?>"><i class="fas fa-times-circle"></i> Ditolak</a>
                </li>
            </ul>
        </li>

        <li class="<?php echo (strpos(current_url(), 'aduan') !== false) ? 'active' : ''; ?>">
        <a href="<?= base_url('aduan') ?>"><i class="fas fa-envelope"></i>Kotak Aduan</a>
        </li>
        <li class="<?php echo (strpos(current_url(), 'user') !== false) ? 'active' : ''; ?>">
        <a href="<?= base_url('user') ?>"><i class="fas fa-users"></i> Data Pengguna</a>
        </li>
            <li class="<?php echo (strpos(current_url(), 'profiladmin') !== false) ? 'active' : ''; ?>">
        <a href="<?= base_url('profiladmin') ?>"><i class="fas fa-user-edit"></i>Edit Profil</a>
        </li> <li class="logout">
            <a href="<?= base_url('keluar') ?>"><i class="fas fa-sign-out-alt"></i> Keluar</a>
        </li>
    </ul>
</div>

    <div class="main-content">
        <div class="content-header-area">
            <div class="title-text">Data Pengguna</div>
            <?php if (session()->get('status_user') === 'admin') : ?>
                <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addUserModal"><i class="fas fa-plus"></i> Tambah Pengguna</button>
            <?php endif; ?>
        </div>
        
        <div class="data-table-container">
            <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Lengkap</th>
                    <th>Email</th>
                    <th>Username</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
                <tbody>
                    <?php
                    $no = 1; // Initialize the numbering variable
                    if (!empty($users)) :
                        foreach ($users as $user) :
                    ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= esc($user['full_name']); ?></td>
                                <td><?= esc($user['email']); ?></td>
                                <td><?= esc($user['username']); ?></td>
                                <td><?= esc($user['status_user']); ?></td>
                                <?php if (session()->get('status_user') === 'admin') : ?>
                                    <td>
                                        <button class="btn btn-action btn-edit" data-id="<?= esc($user['id']); ?>" data-bs-toggle="modal" data-bs-target="#editUserModal" title="Edit Pengguna"><i class="fas fa-edit"></i></button>
                                        <button class="btn btn-action btn-delete" data-id="<?= esc($user['id']); ?>" title="Hapus Pengguna"><i class="fas fa-trash-alt"></i></button>
                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php
                        endforeach;
                    else :
                        ?>
                        <tr>
                            <td colspan="6">Tidak ada data pengguna.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="addUserModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addUserModalLabel">Tambah Pengguna Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="formAddUser" action="<?= base_url('user/add'); ?>" method="post">
                    <div class="modal-body">
                        <div id="add_modal_errors" class="alert alert-danger d-none">
                            <ul class="mb-0"></ul>
                        </div>
                        <div class="mb-3">
                            <label for="full_name" class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control" id="full_name" name="full_name" required>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" class="form-control" id="username" name="username" required>
                        <div class="invalid-feedback"></div>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="mb-3">
                            <label for="password_confirm" class="form-label">Konfirmasi Password</label>
                            <input type="password" class="form-control" id="password_confirm" name="password_confirm" required>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="mb-3">
                            <label for="role" class="form-label">Status Pengguna</label>
                            <select class="form-select" id="role" name="role" required>
                                <option value="">Pilih Role</option>
                                <option value="admin">Admin</option>
                                <option value="pimpinan">Pimpinan</option>
                                <option value="user">User</option>
                            </select>
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editUserModal" tabindex="-1" aria-labelledby="editUserModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editUserModalLabel">Edit Pengguna</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="formEditUser" action="" method="post">
                    <div class="modal-body">
                        <div id="edit_modal_errors" class="alert alert-danger d-none">
                            <ul class="mb-0"></ul>
                        </div>
                        <input type="hidden" id="edit_id" name="id">
                        <div class="mb-3">
                            <label for="edit_full_name" class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control" id="edit_full_name" name="full_name" required>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="mb-3">
                            <label for="edit_email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="edit_email" name="email" required>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="mb-3">
                            <label for="edit_username" class="form-label">Username</label>
                            <input type="text" class="form-control" id="edit_username" name="username" required>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="mb-3">
                            <label for="edit_password" class="form-label">Password (biarkan kosong jika tidak ingin diubah)</label>
                            <input type="password" class="form-control" id="edit_password" name="password">
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="mb-3">
                            <label for="edit_password_confirm" class="form-label">Konfirmasi Password</label>
                            <input type="password" class="form-control" id="edit_password_confirm" name="password_confirm">
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="mb-3">
                            <label for="edit_role" class="form-label">Status Pengguna</label>
                            <select class="form-select" id="edit_role" name="role" required>
                                <option value="">Pilih Role</option>
                                <option value="admin">Admin</option>
                                <option value="pimpinan">Pimpinan</option>
                                <option value="user">User</option>
                            </select>
                            <div class="invalid-feedback"></div>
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

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js"></script>

    <script>
        // Fungsi untuk menampilkan alert
        function showAlert(message, type) {
            var alertDiv = `
                <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                    ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            `;
            $('.alert-container').html(alertDiv); // Use .alert-container
            setTimeout(function() {
                $('.alert').alert('close');
            }, 5000);
        }

        $(document).ready(function() {
            // Inisialisasi DataTable (jika Anda menggunakannya dan memiliki tabel dengan ID 'userTable')
            // $('#userTable').DataTable();

            // Mengatur CSRF token secara global untuk semua AJAX request
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="<?= csrf_token() ?>"]').attr('content')
                }
            });

            // --- Untuk Modal Edit User ---
            $('#editUserModal').on('show.bs.modal', function(event) {
                var button = $(event.relatedTarget);
                var userId = button.data('id');

                // Hapus pesan error validasi sebelumnya
                $('#edit_modal_errors').addClass('d-none').find('ul').empty();
                $('#formEditUser .form-control').removeClass('is-invalid');
                $('#formEditUser .invalid-feedback').html('');

                // Perbarui action form edit dengan ID pengguna
                $('#formEditUser').attr('action', '<?= base_url('user/update/'); ?>' + userId);

                // Lakukan permintaan AJAX untuk mengambil data pengguna
                $.ajax({
                    url: '<?= base_url('api/user/'); ?>' + userId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(user) {
                        console.log("Data user diterima dari server:", user);

                        // Isi form modal dengan data pengguna yang diambil
                        $('#edit_id').val(user.id);
                        console.log("Set #edit_id ke:", $('#edit_id').val());

                        $('#edit_full_name').val(user.full_name);
                        console.log("Set #edit_full_name ke:", $('#edit_full_name').val());

                        $('#edit_email').val(user.email);
                        console.log("Set #edit_email ke:", $('#edit_email').val());

                        $('#edit_username').val(user.username);
                        console.log("Set #edit_username ke:", $('#edit_username').val());

                        $('#edit_role').val(user.status_user);
                        console.log("Set #edit_role ke:", $('#edit_role').val());

                        // Bersihkan field password saat modal dibuka
                        $('#edit_password').val('');
                        $('#edit_password_confirm').val('');
                    },
                    error: function(xhr, status, error) {
                        console.error("AJAX Error (Fetch User Data):", status, error, xhr.responseText);
                        showAlert('Gagal mengambil data pengguna untuk diedit. Silakan coba lagi.', 'danger');
                        $('#editUserModal').modal('hide');
                    }
                });
            });

            // Handle form submission untuk Edit User
            $('#formEditUser').submit(function(e) {
                e.preventDefault();

                var form = $(this);
                var url = form.attr('action');
                var formData = new FormData(this);

                $.ajax({
                    url: url,
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            showAlert(response.message, 'success');
                            $('#editUserModal').modal('hide');
                            location.reload(); // Reload halaman untuk melihat perubahan
                        } else if (response.errors) {
                            var errorHtml = '<ul>';
                            $('#edit_modal_errors').find('ul').empty();
                            $('#formEditUser .form-control').removeClass('is-invalid');
                            $('#formEditUser .invalid-feedback').html('');

                            $.each(response.errors, function(field, message) {
                                errorHtml += '<li>' + message + '</li>';
                                $('#edit_' + field).addClass('is-invalid');
                                $('#edit_' + field).next('.invalid-feedback').html(message);
                            });
                            errorHtml += '</ul>';
                            $('#edit_modal_errors').html(errorHtml).removeClass('d-none');
                        } else {
                            showAlert(response.message, 'danger');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error("AJAX Error (Update User):", status, error, xhr.responseText);
                        showAlert('Terjadi kesalahan saat memperbarui pengguna.', 'danger');
                    }
                });
            });

            // --- Untuk Modal Tambah User ---
            $('#formAddUser').submit(function(e) {
                e.preventDefault();

                var form = $(this);
                var url = form.attr('action');
                var formData = new FormData(this);

                $.ajax({
                    url: url,
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            showAlert(response.message, 'success');
                            $('#addUserModal').modal('hide');
                            location.reload();
                        } else if (response.errors) {
                            var errorHtml = '<ul>';
                            $('#add_modal_errors').find('ul').empty();
                            $('#formAddUser .form-control').removeClass('is-invalid');
                            $('#formAddUser .form-select').removeClass('is-invalid');
                            $('#formAddUser .invalid-feedback').html('');

                            $.each(response.errors, function(field, message) {
                                errorHtml += '<li>' + message + '</li>';
                                $('#' + field).addClass('is-invalid');
                                $('#' + field).next('.invalid-feedback').html(message);
                            });
                            errorHtml += '</ul>';
                            $('#add_modal_errors').html(errorHtml).removeClass('d-none');
                        } else {
                            showAlert(response.message, 'danger');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error("AJAX Error (Add User):", status, error, xhr.responseText);
                        showAlert('Terjadi kesalahan saat menambahkan pengguna.', 'danger');
                    }
                });
            });

            // --- Untuk Delete User ---
            $('.btn-delete').on('click', function(e) { // Changed selector to .btn-delete
                e.preventDefault();
                var userId = $(this).data('id');
                var deleteUrl = '<?= base_url('user/delete/'); ?>' + userId;
                var $rowToDelete = $(this).closest('tr');

                if (confirm("Apakah Anda yakin ingin menghapus pengguna ini?")) {
                    $.ajax({
                        url: deleteUrl,
                        type: 'POST',
                        data: {
                            _method: 'DELETE',
                            '<?= csrf_token() ?>': '<?= csrf_hash() ?>'
                        },
                        dataType: 'json',
                        success: function(response) {
                            if (response.status === 'success') {
                                showAlert(response.message, 'success');
                                $rowToDelete.remove();
                                // Re-index the 'No.' column after deletion
                                $('#userTable tbody tr').each(function(index) {
                                    $(this).find('td:first').text(index + 1);
                                });
                                if ($.fn.DataTable.isDataTable('#userTable')) {
                                    $('#userTable').DataTable().row($rowToDelete).remove().draw();
                                }
                            } else {
                                showAlert(response.message, 'danger');
                            }
                        },
                        error: function(xhr, status, error) {
                            console.error("AJAX Error (Delete User):", status, error, xhr.responseText);
                            showAlert('Terjadi kesalahan saat menghapus pengguna.', 'danger');
                        }
                    });
                }
            });

            // Sembunyikan error saat modal edit ditutup
            $('#editUserModal').on('hidden.bs.modal', function () {
                $('#edit_modal_errors').addClass('d-none').find('ul').empty();
                $('#formEditUser .form-control').removeClass('is-invalid');
                $('#formEditUser .invalid-feedback').html('');
            });

            // Sembunyikan error add user saat modal ditutup
            $('#addUserModal').on('hidden.bs.modal', function () {
                $('#formAddUser .form-control').removeClass('is-invalid');
                $('#formAddUser .form-select').removeClass('is-invalid');
                $('#formAddUser .invalid-feedback').html('');
                $('#formAddUser')[0].reset();
            });

            // --- JAVASCRIPT UNTUK SUBMENU ---
            const submenuParents = document.querySelectorAll('.sidebar li.has-submenu');

            submenuParents.forEach(parent => {
                const toggle = parent.querySelector('.dropdown-toggle');
                const submenu = parent.querySelector('.submenu');

                toggle.addEventListener('click', function(e) {
                    e.preventDefault();
                    parent.classList.toggle('open');
                    if (parent.classList.contains('open')) {
                        submenu.style.maxHeight = submenu.scrollHeight + "px";
                    } else {
                        submenu.style.maxHeight = "0";
                    }
                });

                const activeSubmenuItem = submenu.querySelector('li.active');
                if (activeSubmenuItem) {
                    parent.classList.add('open', 'active-parent');
                    submenu.style.maxHeight = submenu.scrollHeight + "px";
                }
            });
            // --- AKHIR JAVASCRIPT UNTUK SUBMENU ---
        });
    </script>
</body>
</html>