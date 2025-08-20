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
            padding: 0; /* Important: li itself has no padding, a tags will control it */
            border-radius: 8px;
            transition: background-color 0.3s ease, transform 0.2s ease;
            display: flex; /* Make li a flex container to align children */
            align-items: center; /* Vertically align items */
            font-size: 1rem;
        }
        .sidebar li a {
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            width: 100%;
            padding: 10px 15px; /* Default padding for all links */
            border-radius: 8px; /* Apply border-radius to the link */
        }
        .sidebar li a:hover:not(.logout a) { /* Target the link for hover effect */
            background-color: #588b65;
            transform: translateX(5px);
        }
        /* Active state for direct links and dropdown toggles */
        .sidebar li a.active {
            background-color: #588b65; /* Active background color */
            font-weight: 600;
            /* Padding is already set by .sidebar li a */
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
            /* Padding moved to the a tag */
            border-radius: 8px;
            transition: background-color 0.3s ease, color 0.3s ease, transform 0.2s ease;
        }
        .sidebar li.logout a {
            color: #4a7c5c;
            padding: 10px 15px; /* Ensure logout link also has padding */
        }
        .sidebar li.logout:hover {
            background-color: #9fc5a3;
            color: white; /* This will affect text directly inside li, but we need to target a */
            transform: translateX(5px);
        }
        .sidebar li.logout:hover a {
            color: white; /* Ensure the link text changes color on hover */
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
        /* Hapus justify-content: space-between; karena tidak ada panah */
        /* justify-content: space-between; */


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
            max-height: 200px; /* Adjust as needed, should be large enough to contain all submenu items */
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
</style>

<div class="sidebar">
        <div class="profile-header">
            <?php
                $userName = session()->get('full_name') ?? 'Pengguna';
                $userEmail = session()->get('email') ?? 'email@example.com';
                // Pastikan base_url() ditambahkan di sini untuk path yang benar
                $userProfilePic = base_url(session()->get('foto_profil') ?? 'uploads/default_profile.png');
            ?>
            <img id="sidebarProfilePic" src="<?= esc($userProfilePic) ?>" alt="Profile Picture" class="img-fluid">
            <h4 id="sidebarUserName"><?= esc($userName) ?></h4>
            <p id="sidebarUserEmail"><?= esc($userEmail) ?></p>
        </div>
        <ul>
           <li id="dataRehabilitasiLink" class="<?php echo (current_url() == base_url('lokasi')) ? 'active' : ''; ?>"><a href="<?= base_url('lokasi') ?>"><i class="fas fa-chart-bar"></i>Usulkan Lokasi</a></li>
<li id="acaraBeritaLink" class="<?php echo (current_url() == base_url('acaraBerita')) ? 'active' : ''; ?>"><a href="<?= base_url('acaraBerita') ?>"><i class="fas fa-newspaper"></i>Berita Acara</a></li>          
<li id="penanamanLink" class="<?php echo (current_url() == base_url('penanaman')) ? 'active' : ''; ?>"><a href="<?= base_url('penanaman') ?>"><i class="fas fa-seedling"></i>Penanaman</a></li>
<li id="pemeliharaan1Link" class="<?php echo (current_url() == base_url('pemeliharaan1')) ? 'active' : ''; ?>"><a href="<?= base_url('pemeliharaan1') ?>"><i class="fas fa-tree"></i>Pemeliharaan P1</a></li>
<li id="pemeliharaan2Link" class="<?php echo (current_url() == base_url('pemeliharaan2')) ? 'active' : ''; ?>"><a href="<?= base_url('pemeliharaan2') ?>"><i class="fas fa-seedling"></i>Pemeliharaan P2</a></li>
<li id="penilaianLink" class="<?php echo (current_url() == base_url('penilaian')) ? 'active' : ''; ?>">
<a href="<?= base_url('penilaian') ?>"> <i class="fas fa-clipboard-check"></i> Penilaian </a></li>
<li id="profileLink" class="<?php echo (current_url() == base_url('profile')) ? 'active' : ''; ?>"><a href="<?= base_url('profile') ?>"><i class="fas fa-user-edit"></i>Edit Profile</a></li>
<li class="logout"><a href="<?= base_url('keluar') ?>"><i class="fas fa-sign-out-alt"></i> Keluar</a> </li>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const submenuParents = document.querySelectorAll('.sidebar li.has-submenu');

        submenuParents.forEach(parent => {
            const toggle = parent.querySelector('.dropdown-toggle');
            const submenu = parent.querySelector('.submenu');

            if (toggle && submenu) { // Pastikan elemen ditemukan
                toggle.addEventListener('click', function(e) {
                    e.preventDefault();
                    parent.classList.toggle('open');
                    if (parent.classList.contains('open')) {
                        submenu.style.maxHeight = submenu.scrollHeight + "px";
                    } else {
                        submenu.style.maxHeight = "0";
                    }
                });

                // Pertahankan submenu terbuka jika salah satu item anaknya aktif
                // Ini akan menambahkan kelas 'open' pada parent jika ada submenu item yang 'active'
                const activeSubmenuItem = submenu.querySelector('li.active');
                if (activeSubmenuItem) {
                    parent.classList.add('open');
                    // Set maxHeight agar submenu terlihat saat halaman dimuat jika item aktif di dalamnya
                    submenu.style.maxHeight = submenu.scrollHeight + "px";
                }
            }
        });

        // Logika untuk highlight sidebar (adjust to target 'a.active')
        const sidebarLinks = document.querySelectorAll('.sidebar li a');
        const currentPath = window.location.pathname;

        sidebarLinks.forEach(link => {
            const href = link.getAttribute('href');
            // Ensure href exists and is a valid URL for comparison
            if (href && !href.startsWith('#') && currentPath === new URL(href, window.location.origin).pathname) {
                link.classList.add('active'); // Apply 'active' to the <a> tag
                
                // If it's a submenu item, ensure its parent submenu is 'open'
                const parentSubmenu = link.closest('.submenu');
                if (parentSubmenu) {
                    const hasSubmenuParent = parentSubmenu.closest('.has-submenu');
                    if (hasSubmenuParent) {
                        hasSubmenuParent.classList.add('open');
                        // Ensure max-height is set for the submenu if it's not already
                        parentSubmenu.style.maxHeight = parentSubmenu.scrollHeight + "px";
                    }
                }
            }
        });

    
    });
</script>