<?php
    // Ambil data sesi pengguna di sini, karena ini adalah bagian dari sidebar
    $userName = session()->get('full_name') ?? 'Pengguna';
    $userEmail = session()->get('email') ?? 'email@example.com';
    $userProfilePic = base_url(session()->get('foto_profil') ?? 'uploads/default_profile.png');
?>
<style>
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
        .main-content {
            flex: 1;
            background: linear-gradient(to bottom right, #eaf1ed, #a4c3b2);
            padding: 40px 60px;
            overflow-y: auto;
        }
        .profile-card {
            background-color: #fff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.1);
            max-width: 700px;
            margin: 0 auto; /* Center the card */
        }
        .profile-card h2 {
            color: #4a7c5c;
            margin-bottom: 25px;
            font-weight: 700;
            text-align: center;
        }
        .profile-image-container {
            text-align: center;
            margin-bottom: 25px;
        }
        .profile-image {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #6b9b78;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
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
        .btn-update-profile {
            background-color: #6b9b78;
            border-color: #6b9b78;
            font-weight: 500;
            border-radius: 10px;
            padding: 10px 25px;
            transition: background-color 0.3s, border-color 0.3s, transform 0.2s, box-shadow 0.3s;
            float: right;
            margin-top: 20px;
        }
        .btn-update-profile:hover {
            background-color: #588b65;
            border-color: #588b65;
            transform: translateY(-3px);
            box-shadow: 0 6px 12px rgba(0,0,0,0.2);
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
    </style>
 <div class="sidebar">
        <div class="profile-header">
            <?php
                $userName = session()->get('full_name') ?? 'Pengguna';
                $userEmail = session()->get('email') ?? 'email@example.com';
                
                // Tentukan jalur default jika foto_profil tidak ada atau kosong
                $defaultProfilePath = 'uploads/profiles/'; 
                $userProfilePic = session()->get('foto_profil') 
                                  ? base_url(session()->get('foto_profil')) 
                                  : base_url($defaultProfilePath); 
            ?>
            <img id="sidebarProfilePic" src="<?= esc($userProfilePic) ?>" alt="Profile Picture" class="img-fluid">
            <h4 id="sidebarUserName"><?= esc($userName) ?></h4>
            <p id="sidebarUserEmail"><?= esc($userEmail) ?></p>
            </div>

    <ul>

        <li class="<?php echo (strpos(current_url(), 'usulanlokasi') !== false) ? 'active' : ''; ?>">
            <a href="<?= base_url('usulanlokasi') ?>"><i class="fas fa-clipboard-check"></i> Tetapkan Lokasi</a>
        </li>
        <li class="<?php echo (strpos(current_url(), 'hasilpenilaian') !== false) ? 'active' : ''; ?>">
    <a href="<?= base_url('hasilpenilaian') ?>"><i class="fas fa-clipboard-list"></i> Hasil Penilaian</a>
</li>
        <li class="<?php echo (strpos(current_url(), 'laporanadmin') !== false) ? 'active' : ''; ?>">
        <a href="<?= base_url('laporanadmin') ?>"><i class="fas fa-envelope"></i>Laporan Data</a>
        </li>
            <li class="<?php echo (strpos(current_url(), 'profiladmin') !== false) ? 'active' : ''; ?>">
        <a href="<?= base_url('profiladmin') ?>"><i class="fas fa-user-edit"></i>Edit Profil</a>
         </li> <li class="logout">
            <a href="<?= base_url('keluar') ?>"><i class="fas fa-sign-out-alt"></i> Keluar</a>
        </li>
    </ul>
</div>
          
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // --- JAVASCRIPT UNTUK SUBMENU ---
        const hasSubmenuParents = document.querySelectorAll('.sidebar li.has-submenu');

        hasSubmenuParents.forEach(parent => {
            const toggle = parent.querySelector('.dropdown-toggle');
            const submenu = parent.querySelector('.submenu');

            // Tambahkan ikon panah jika belum ada
            if (!toggle.querySelector('.fas.fa-chevron-right')) {
                const newArrow = document.createElement('i');
                newArrow.classList.add('fas', 'fa-chevron-right');
                toggle.appendChild(newArrow);
            }

            toggle.addEventListener('click', function(e) {
                e.preventDefault(); // Mencegah navigasi ke '#'

                parent.classList.toggle('open');
                if (parent.classList.contains('open')) {
                    submenu.style.maxHeight = submenu.scrollHeight + "px";
                } else {
                    submenu.style.maxHeight = "0";
                }
            });

            // Pertahankan submenu terbuka jika salah satu item anaknya aktif saat halaman dimuat
            // Dan tambahkan kelas 'active-parent' ke induknya
            const activeSubmenuItem = submenu.querySelector('li a.active'); // Target a.active
            if (activeSubmenuItem) {
                parent.classList.add('open');
                parent.classList.add('active-parent'); // Tambahkan kelas ini
                submenu.style.maxHeight = submenu.scrollHeight + "px";
            }
        });

        // Logika untuk highlight sidebar (adjust to target 'a.active')
        const sidebarLinks = document.querySelectorAll('.sidebar li a');
        const currentPath = window.location.pathname;

        sidebarLinks.forEach(link => {
            const href = link.getAttribute('href');
            // Ensure href exists and is a valid URL for comparison
            if (href && !href.startsWith('#')) {
                const linkPath = new URL(href, window.location.origin).pathname; // Get path part only
                if (currentPath === linkPath) {
                    link.classList.add('active'); // Apply 'active' to the <a> tag
                    
                    // If it's a submenu item, ensure its parent submenu is 'open' and 'active-parent'
                    const parentSubmenu = link.closest('.submenu');
                    if (parentSubmenu) {
                        const hasSubmenuParent = parentSubmenu.closest('.has-submenu');
                        if (hasSubmenuParent) {
                            hasSubmenuParent.classList.add('open');
                            hasSubmenuParent.classList.add('active-parent'); // Tambahkan kelas ini
                            // Ensure max-height is set for the submenu if it's not already
                            parentSubmenu.style.maxHeight = parentSubmenu.scrollHeight + "px";
                        }
                    }
                }
            }
        });
    });
</script>

