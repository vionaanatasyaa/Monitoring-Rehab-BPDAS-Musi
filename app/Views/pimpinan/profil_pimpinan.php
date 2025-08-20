<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile</title>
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
        <?php if (session()->getFlashdata('errors')): 
            // Menampilkan error validasi dari AJAX 
        ?> 
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul>
                <?php
                $errors = session()->getFlashdata('errors');
                if (is_array($errors)) {
                    foreach ($errors as $field => $error) {
                        echo "<li>" . esc($error) . "</li>";
                    }
                } else {
                    echo "<li>" . esc($errors) . "</li>";
                }
                ?>
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
    </div>

      <?= $this->include('partials/sidebar_pimpinan') ?>
          
    
    <div class="main-content">
        <div class="container">
            <div class="profile-card">
                <h2>Edit Profil Anda</h2>
                <form id="profileForm" enctype="multipart/form-data">
                    <div class="profile-image-container">
                        <?php
                            // Tentukan jalur default untuk gambar profil saat ini di form
                            $currentProfileImagePath = ($userData['foto_profil'] ?? null) 
                                                       ? base_url($userData['foto_profil']) 
                                                       : base_url($defaultProfilePath);
                        ?>
                        <img id="currentProfilePic" src="<?= esc($currentProfileImagePath) ?>" alt="Current Profile Picture" class="profile-image"> 
                        <div class="mt-3">
                            <label for="foto_profil" class="form-label">Ubah Foto Profil</label>
                            <input type="file" class="form-control" id="foto_profil" name="foto_profil" accept="image/png, image/jpeg, image/jpg">
                            <div class="form-text">Maksimal 2MB. Format: JPG, JPEG, PNG.</div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="full_name" class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control" id="full_name" name="full_name" value="<?= esc($userData['full_name'] ?? '') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" value="<?= esc($userData['email'] ?? '') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password Baru (kosongkan jika tidak ingin diubah)</label>
                        <input type="password" class="form-control" id="password" name="password" placeholder="********">
                        <div class="form-text">Minimal 6 karakter.</div>
                    </div>
                    <div class="mb-3">
                        <label for="password_confirm" class="form-label">Konfirmasi Password Baru</label>
                        <input type="password" class="form-control" id="password_confirm" name="password_confirm" placeholder="********">
                    </div>
                    
                    <button type="submit" class="btn btn-update-profile"><i class="fas fa-save me-2"></i>Simpan Perubahan</button>
                </form>
            </div>
        </div>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Sidebar highlight logic
            const sidebarLinks = document.querySelectorAll('.sidebar li a');
            const currentPath = window.location.pathname;

            sidebarLinks.forEach(link => {
                const href = link.getAttribute('href');
                // Hentikan eksekusi jika href kosong atau hanya '#' untuk menghindari error URL
                if (!href || href === '#') {
                    return; 
                }

                try {
                    // Gunakan window.location.origin sebagai base URL yang eksplisit
                    const linkUrl = new URL(href, window.location.origin);
                    if (currentPath === linkUrl.pathname) {
                        link.closest('li').classList.add('active');
                    }
                } catch (e) {
                    console.error("Invalid URL for sidebar link:", href, e);
                }
            });

            // Function to display alerts
            function showAlert(message, type) {
                const alertContainer = document.querySelector('.alert-container');
                
                let formattedMessage = '';
                if (typeof message === 'object' && message !== null) {
                    if (Array.isArray(message)) {
                        formattedMessage = '<ul>';
                        message.forEach(msg => {
                            formattedMessage += `<li>${msg}</li>`;
                        });
                        formattedMessage += '</ul>';
                    } else { 
                        formattedMessage = '<ul>';
                        for (const field in message) {
                            formattedMessage += `<li><strong>${field}:</strong> ${message[field]}</li>`;
                        }
                        formattedMessage += '</ul>';
                    }
                } else { 
                    formattedMessage = message;
                }

                const alertHtml = `
                    <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                        ${formattedMessage}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                `;
                alertContainer.insertAdjacentHTML('beforeend', alertHtml);
                
                // Tutup alert otomatis setelah 5 detik
                setTimeout(() => {
                    const currentAlert = alertContainer.querySelector('.alert:last-child');
                    if (currentAlert) {
                        const bsAlert = bootstrap.Alert.getOrCreateInstance(currentAlert);
                        bsAlert.close();
                    }
                }, 5000);
            }

            // Handle form submission via AJAX
            const profileForm = document.getElementById('profileForm');
            profileForm.addEventListener('submit', function(e) {
                e.preventDefault();

                const password = document.getElementById('password').value;
                const passwordConfirm = document.getElementById('password_confirm').value;

                if (password !== passwordConfirm) {
                    showAlert('Konfirmasi password tidak cocok.', 'danger');
                    return;
                }

                const formData = new FormData(this); 

                fetch('<?= base_url('updateProfileadmin') ?>', { 
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest' 
                    }
                })
                .then(response => {
                    const contentType = response.headers.get("content-type");
                    if (contentType && contentType.indexOf("application/json") !== -1) {
                        return response.json();
                    } else {
                        return response.text().then(text => {
                            console.error('Non-JSON response:', text);
                            throw new Error('Server responded with non-JSON format. Check server logs or network tab.');
                        });
                    }
                })
                .then(data => {
                    if (data.status === 'success') {
                        showAlert(data.message, 'success');
                        
                        console.log("Nilai new_profile_pic dari server:", data.new_profile_pic);
                        
                        if (data.new_profile_pic) {
                            document.getElementById('currentProfilePic').src = data.new_profile_pic;
                            document.getElementById('sidebarProfilePic').src = data.new_profile_pic;
                        }

                        if (data.new_full_name) {
                            document.getElementById('sidebarUserName').innerText = data.new_full_name;
                            document.getElementById('full_name').value = data.new_full_name;
                        }

                        if (data.new_email) {
                            document.getElementById('sidebarUserEmail').innerText = data.new_email;
                            document.getElementById('email').value = data.new_email;
                        }
                        
                        document.getElementById('password').value = '';
                        document.getElementById('password_confirm').value = '';

                    } else {
                        showAlert(data.message, 'danger');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showAlert('Terjadi kesalahan saat menyimpan profil: ' + error.message, 'danger');
                });
            });
        });
    </script>
</body>
</html>