<?= $this->extend('layout/template'); // Pastikan ini sesuai dengan path layout Anda ?>

<?= $this->section('isi'); ?>

<style>
    /* Styling khusus untuk halaman register, menyesuaikan dengan login.php */
    body {
        font-family: 'Inter', sans-serif;
        background: #f4f7f6;
        margin: 0;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        background: linear-gradient(to bottom right, #a4c3b2, #eaf1ed); /* Gradient background mirip login.php */
    }

    .register-container {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        width: 100%;
    }

    .register-box {
        background-color: white;
        padding: 40px;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        text-align: center;
        width: 100%;
        max-width: 400px;
        box-sizing: border-box;
    }

    .welcome-text {
        font-size: 1.8em;
        font-weight: 700;
        color: #4a7c5c; /* Warna hijau gelap yang senada */
        margin-bottom: 30px;
        letter-spacing: 0,4px;
    }

    .login-input { /* Menggunakan kelas yang sama agar gaya konsisten */
        width: calc(100% - 20px);
        padding: 12px 10px;
        margin-bottom: 15px;
        border: 1px solid #c0d8c1;
        border-radius: 8px;
        font-size: 1em;
        box-sizing: border-box;
        transition: border-color 0.3s ease, box-shadow 0.3s ease;
    }

    .login-input:focus {
        border-color: #6b9b78; /* Border hijau saat fokus */
        box-shadow: 0 0 0 3px rgba(107, 155, 120, 0.2); /* Efek bayangan saat fokus */
        outline: none;
    }

    .login-btn { /* Menggunakan kelas yang sama agar gaya konsisten */
        width: 100%;
        padding: 12px;
        background-color: #6b9b78; /* Warna hijau utama */
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 1.1em;
        font-weight: 600;
        cursor: pointer;
        transition: background-color 0.3s ease, transform 0.2s ease;
        margin-top: 15px;
    }

    .login-btn:hover {
        background-color: #588b65; /* Warna hijau lebih gelap saat hover */
        transform: translateY(-2px);
    }

    .create-account { /* Menggunakan kelas yang sama agar gaya konsisten */
        margin-top: 25px;
        font-size: 0.9em;
        color: #777;
    }

    .create-account a {
        color: #4a7c5c; /* Warna hijau gelap untuk link */
        text-decoration: none;
        font-weight: 600;
    }

    .create-account a:hover {
        text-decoration: underline;
    }

    .footer-text { /* Menggunakan kelas yang sama agar gaya konsisten */
        margin-top: 30px;
        font-size: 0.75em;
        color: #aaa;
    }

    /* Gaya untuk pesan flashdata (error/success) */
    .alert-message {
        margin-bottom: 15px;
        padding: 10px;
        border-radius: 8px;
        font-size: 0.9em;
        text-align: center;
        font-weight: bold;
    }

    .alert-error {
        color: #721c24;
        background-color: #f8d7da;
        border: 1px solid #f5c6cb;
    }

    .alert-success {
        color: #155724;
        background-color: #d4edda;
        border: 1px solid #c3e6cb;
    }

    /* Gaya untuk daftar error validasi */
    .validation-errors {
        color: #721c24;
        background-color: #f8d7da;
        border: 1px solid #f5c6cb;
        margin-bottom: 15px;
        padding: 10px;
        border-radius: 8px;
        text-align: left;
        font-size: 0.9em;
    }

    .validation-errors ul {
        margin: 0;
        padding-left: 20px;
        list-style-type: disc;
    }

</style>

<div class="register-container">
    <div class="register-box">
        <div class="welcome-text">DAFTAR AKUN BARU</div>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert-message alert-error">
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert-message alert-success">
                <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('errors')): ?>
            <div class="validation-errors">
                <ul>
                    <?php foreach (session()->getFlashdata('errors') as $error): ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('/register'); ?>" method="post">
            <?= csrf_field() ?>
            <input type="text" class="login-input" name="username" placeholder="Username" required value="<?= old('username') ?>">
            <input type="text" class="login-input" name="full_name" placeholder="Nama Lengkap" required value="<?= old('full_name') ?>">
            <input type="email" class="login-input" name="email" placeholder="Email" required value="<?= old('email') ?>">
            <input type="password" class="login-input" name="password" placeholder="Password" required>
            <!-- PERBAIKAN: Ubah name="conf_password" menjadi name="confirm_password" dan TAMBAH atribut 'required' -->
            <input type="password" class="login-input" name="confirm_password" placeholder="Konfirmasi Password" required>
            <button type="submit" class="login-btn">DAFTAR</button>
        </form>
        <div class="create-account">Sudah punya akun? <a href="<?= base_url('login') ?>">Login di sini</a></div>
        <div class="footer-text">Managed by Divisi Evaluasi Program BPDAS Musi</div>
    </div>
</div>

<?= $this->endSection(); ?>
