<?php
    // Ambil data sesi pengguna di sini, karena ini adalah bagian dari sidebar
    $userName = session()->get('full_name') ?? 'Pengguna';
    $userEmail = session()->get('email') ?? 'email@example.com';
    $userProfilePic = base_url(session()->get('foto_profil') ?? 'uploads/default_profile.png');
?>
<style>
/* --- Pengaturan Umum Sidebar --- */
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

/* --- Pengaturan Menu Utama (li & a) --- */
.sidebar ul {
    list-style: none;
    padding: 0;
    margin: 0;
    flex-grow: 1;
}

.sidebar li {
    margin-bottom: 15px;
    transition: background-color 0.3s ease, transform 0.2s ease;
    border-radius: 8px; /* Terapkan border-radius pada li */
}

/* Aturan untuk semua link di sidebar */
.sidebar li a {
    color: white;
    text-decoration: none;
    display: flex;
    align-items: center;
    padding: 10px 15px; /* Padding diatur di sini */
    border-radius: 8px;
    width: 100%;
    gap: 15px; /* <-- Aturan Jarak: Gunakan 'gap' di link */
}

/* Efek hover pada link */
.sidebar li a:hover:not(.logout a) {
    background-color: #588b65;
    transform: translateX(5px);
}

/* Aturan untuk link yang aktif */
.sidebar li a.active {
    background-color: #588b65;
    font-weight: 600;
    /* 'gap' sudah diatur di .sidebar li a, jadi tidak perlu di sini */
}

.sidebar li i {
    font-size: 1.1rem;
    /* 'margin-right' dihapus karena kita pakai 'gap' */
}

/* --- Pengaturan Logout --- */
.sidebar li.logout {
    margin-top: auto;
    background-color: #c0d8c1;
    border: 1px solid #9fc5a3;
    border-radius: 8px;
    transition: background-color 0.3s ease, color 0.3s ease, transform 0.2s ease;
}
.sidebar li.logout a {
    color: #4a7c5c;
    /* gap: 15px; diatur di .sidebar li a */
}
.sidebar li.logout:hover {
    background-color: #9fc5a3;
    transform: translateX(5px);
}
.sidebar li.logout:hover a {
    color: white;
}

/* --- CSS SUBMENU --- */
.sidebar ul li.has-submenu {
    position: relative;
    /* Menggunakan flex-direction: column dan menyelaraskan ke kiri */
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    margin-bottom: 0;
    padding: 0;
}
.sidebar ul li.has-submenu .dropdown-toggle {
    padding: 10px 15px;
    border-radius: 8px;
    width: 100%;
    display: flex;
    align-items: center;
    gap: 15px; /* Jarak untuk submenu */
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
    gap: 15px; /* Jarak untuk item submenu */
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
</style>
 <div class="sidebar">
        <div class="profile-header">
            <?php
                $userName = session()->get('full_name') ?? 'Pengguna';
                $userEmail = session()->get('email') ?? 'email@example.com';
                
                // Tentukan jalur default jika foto_profil tidak ada atau kosong
                $defaultProfilePath = 'uploads/profiles/default_profile.png'; 
                  $userProfilePic = base_url(session()->get('foto_profil') ?? 'uploads/default_profile.png'); 
            ?>
            <img id="sidebarProfilePic" src="<?= esc($userProfilePic) ?>" alt="Profile Picture" class="img-fluid">
            <h4 id="sidebarUserName"><?= esc($userName) ?></h4>
            <p id="sidebarUserEmail"><?= esc($userEmail) ?></p>
            </div>

    <ul>
        <li class="<?php echo (strpos(current_url(), 'lokasipim') !== false) ? 'active' : ''; ?>">
            <a href="<?= base_url('lokasipim') ?>"><i class="fas fa-map-marker-alt"></i> Data Penlok</a>
        </li>

        <li class="<?php echo (strpos(current_url(), 'acaraberitapim') !== false) ? 'active' : ''; ?>">
            <a href="<?= base_url('acaraberitapim') ?>"><i class="fas fa-newspaper"></i> Berita Acara </a>
        </li>

        <li class="<?php echo (strpos(current_url(), 'penanaman_pimpinan') !== false) ? 'active' : ''; ?>">
        <a href="<?= base_url('penanaman_pimpinan') ?>"><i class="fas fa-tree"></i> Data Penanaman</a>
        </li>

        <li class="<?php echo (strpos(current_url(), 'pemeliharaan1pimpinan') !== false) ? 'active' : ''; ?>">
        <a href="<?= base_url('pemeliharaan1pimpinan') ?>"><i class="fas fa-leaf"></i> Data Pemeliharaan Tahun 1</a>
        </li>

        <li class="<?php echo (strpos(current_url(), 'pemeliharaan2pimpinan') !== false) ? 'active' : ''; ?>">
        <a href="<?= base_url('pemeliharaan2pimpinan') ?>"><i class="fas fa-seedling"></i> Data Pemeliharaan Tahun 2</a>
        </li>

        <li class="<?php echo (strpos(current_url(), 'penilaianpimpinan') !== false) ? 'active' : ''; ?>">
        <a href="<?= base_url('penilaianpimpinan') ?>"><i class="fas fa-chart-bar"></i> Serah Terima</a>
        </li>

        <li class="<?php echo (strpos(current_url(), 'disetujui_pimpinan') !== false) ? 'active' : ''; ?>">
        <a href="<?= base_url('disetujui_pimpinan') ?>"><i class="fas fa-envelope"></i>Laporan Data</a>
        </li>
        <li class="<?php echo (strpos(current_url(), 'profil_pimpinan') !== false) ? 'active' : ''; ?>">
            <a href="<?= base_url('profil_pimpinan') ?>"><i class="fas fa-user-edit"></i> Edit Profil</a>
         </li> 
         <li class="logout">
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