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

        /* Custom dashboard elements */
        .dashboard-card {
            background-color: white;
            border-radius: 15px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.1);
            padding: 30px;
            text-align: center;
            margin-bottom: 30px;
        }
        .dashboard-card h3 {
            color: #4a7c5c;
            font-weight: 600;
            margin-bottom: 15px;
        }
        .dashboard-card .value {
            font-size: 3.5em;
            font-weight: 700;
            color: #6b9b78;
        }
        .dashboard-card p {
            color: #777;
            margin-top: 10px;
        }
    </style>
</head>
<body>

    <div class="alert-container">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= esc(session()->getFlashdata('success')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= esc(session()->getFlashdata('error')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
    </div>

           <?= $this->include('partials/sidebar_admin') ?>


    <div class="main-content">
        <h2 class="mb-5 text-center" style="color: #4a7c5c; font-weight: 700;">Ringkasan Verifikasi Data</h2>

        <div class="row justify-content-center">
            <div class="col-md-3">
                <div class="dashboard-card">
                    <h3>Keseluruhan Data</h3>
                    <div class="value" id="totalPengajuan">0</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="dashboard-card">
                    <h3>Pengajuan Pending</h3>
                    <div class="value" id="pengajuanPending">0</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="dashboard-card">
                    <h3>Pengajuan Disetujui</h3>
                    <div class="value" id="pengajuanDisetujui">0</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="dashboard-card">
                    <h3>Pengajuan Ditolak</h3>
                    <div class="value" id="pengajuanDitolak">0</div>
                </div>
            </div>
        </div>
        </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Fetch data for dashboard (simulasi real-time)
            function fetchDashboardData() {
                // Mengambil data dari endpoint dashboard-stats
                fetch('<?= base_url('admin/dashboard-stats') ?>')
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Network response was not ok ' + response.statusText);
                        }
                        return response.json();
                    })
                    .then(data => {
                        // Memperbarui nilai di setiap kotak dashboard
                        document.getElementById('totalPengajuan').innerText = data.total_submissions || 0;
                        document.getElementById('pengajuanPending').innerText = data.pending_submissions || 0;
                        document.getElementById('pengajuanDisetujui').innerText = data.approved_submissions || 0;
                        document.getElementById('pengajuanDitolak').innerText = data.rejected_submissions || 0;
                    })
                    .catch(error => console.error('Error fetching dashboard data:', error));
            }

            // Panggil pertama kali saat halaman dimuat
            fetchDashboardData();

            // Refresh data setiap 30 detik (simulasi real-time)
            setInterval(fetchDashboardData, 30000); // Setiap 30 detik

            // --- JAVASCRIPT UNTUK SUBMENU ---
            const submenuParents = document.querySelectorAll('.sidebar li.has-submenu');

            submenuParents.forEach(parent => {
                const toggle = parent.querySelector('.dropdown-toggle');
                const submenu = parent.querySelector('.submenu');

                // KODE UNTUK MENAMBAHKAN ICON PANAH TELAH DIHAPUS/DIKOMENTARI DI SINI
                // if (!toggle.querySelector('.fas.fa-chevron-right')) {
                //     const newArrow = document.createElement('i');
                //     newArrow.classList.add('fas', 'fa-chevron-right');
                //     toggle.appendChild(newArrow);
                // }


                toggle.addEventListener('click', function(e) {
                    e.preventDefault(); // Mencegah navigasi ke '#'

                    parent.classList.toggle('open');
                    if (parent.classList.contains('open')) {
                        submenu.style.maxHeight = submenu.scrollHeight + "px";
                    } else {
                        submenu.style.maxHeight = "0";
                    }
                });

                // Pertahankan submenu terbuka jika salah satu item anaknya aktif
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