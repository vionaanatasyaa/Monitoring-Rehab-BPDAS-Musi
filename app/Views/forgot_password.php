<?= $this->extend('layout/template'); ?>

<?= $this->section('isi'); ?>

<style>
    /* Menggunakan kembali beberapa style dari login.php untuk konsistensi */
    body {
        font-family: 'Inter', sans-serif;
        background: #f4f7f6;
        margin: 0;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        background: linear-gradient(to bottom right, #a4c3b2, #eaf1ed);
    }

    .forgot-password-container {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        width: 100%;
    }

    .forgot-password-box {
        background-color: white;
        padding: 40px;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        text-align: center;
        width: 100%;
        max-width: 400px;
        box-sizing: border-box;
    }

    .forgot-password-text {
        font-size: 1.6em;
        font-weight: 700;
        color: #4a7c5c;
        margin-bottom: 20px;
        letter-spacing: 0,4px;
    }

    .forgot-password-instruction {
        font-size: 0.9em;
        color: #666;
        margin-bottom: 25px;
        line-height: 1.5;
    }

    .forgot-password-input {
        width: calc(100% - 20px);
        padding: 12px 10px;
        margin-bottom: 15px;
        border: 1px solid #c0d8c1;
        border-radius: 8px;
        font-size: 1em;
        box-sizing: border-box;
        transition: border-color 0.3s ease, box-shadow 0.3s ease;
    }

    .forgot-password-input:focus {
        border-color: #6b9b78;
        box-shadow: 0 0 0 3px rgba(107, 155, 120, 0.2);
        outline: none;
    }

    .forgot-password-btn {
        width: 100%;
        padding: 12px;
        background-color: #6b9b78;
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 1.1em;
        font-weight: 600;
        cursor: pointer;
        transition: background-color 0.3s ease, transform 0.2s ease;
        margin-top: 10px;
    }

    .forgot-password-btn:hover {
        background-color: #588b65;
        transform: translateY(-2px);
    }

    .back-to-login {
        margin-top: 20px;
        font-size: 0.9em;
        color: #777;
    }

    .back-to-login a {
        color: #4a7c5c;
        text-decoration: none;
        font-weight: 600;
    }

    .back-to-login a:hover {
        text-decoration: underline;
    }

    .footer-text {
        margin-top: 30px;
        font-size: 0.75em;
        color: #aaa;
    }
</style>

<div class="forgot-password-container">
    <div class="forgot-password-box">
        <div class="forgot-password-text">Lupa Kata Sandi Anda?</div>
        <div class="forgot-password-instruction">
            Masukkan alamat email Anda di bawah ini dan kami akan mengirimkan tautan untuk mengatur ulang kata sandi Anda.
        </div>

        <?php if (session()->getFlashdata('error')): ?>
            <div style="color: red; margin-bottom: 10px; text-align: center; font-weight: bold;">
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('success')): ?>
            <div style="color: green; margin-bottom: 10px; text-align: center; font-weight: bold;">
                <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>
        <form action="<?= base_url('/forgot-password/send-reset-link'); ?>" method="post">
            <?= csrf_field() ?>
            <input type="email" class="forgot-password-input" name="email" placeholder="Masukkan email Anda" required value="<?= old('email') ?>">
            <button type="submit" class="forgot-password-btn">Kirim Tautan Reset</button>
        </form>
        <div class="back-to-login">
            Ingat kata sandi Anda? <a href="<?= base_url('login') ?>">Kembali ke Login</a>
        </div>
        <div class="footer-text">Managed by Divisi Evaluasi Program BPDAS Musi</div>
    </div>
</div>

<?= $this->endSection(); ?>