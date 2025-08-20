<?= $this->extend('layout/template'); ?>

<?= $this->section('isi'); ?>

<style>
    /* Styling dari login.php yang sudah ada */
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

    .login-container {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        width: 100%;
    }

    .login-box {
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
        color: #4a7c5c;
        margin-bottom: 30px;
        letter-spacing: 0,4px;
    }

    .login-input {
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
        border-color: #6b9b78;
        box-shadow: 0 0 0 3px rgba(107, 155, 120, 0.2);
        outline: none;
    }

    .login-btn {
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
        margin-top: 15px;
    }

    .login-btn:hover {
        background-color: #588b65;
        transform: translateY(-2px);
    }

    .create-account {
        margin-top: 25px;
        font-size: 0.9em;
        color: #777;
    }

    .create-account a { /* Styling untuk tautan */
        color: #4a7c5c; /* Warna hijau gelap untuk link */
        text-decoration: none;
        font-weight: 600;
    }

    .create-account a:hover {
        text-decoration: underline;
    }

    .footer-text {
        margin-top: 30px;
        font-size: 0.75em;
        color: #aaa;
    }

    .forgot-password { /* New style for forgot password link */
        margin-top: -10px; /* Adjust margin to bring it closer to the input */
        margin-bottom: 15px;
        margin right :15px;
        text-align: center;
        font-size: 0.80em;
    }

    .forgot-password a {
        color: #4a7c5c;
        text-decoration: none;
        font-weight: 500;
    }

    .forgot-password a:hover {
        text-decoration: underline;
    }
</style>

<div class="login-container">
    <div class="login-box">
        <div class="welcome-text">HALO SOBAT MUSI!</div>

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
        <form action="<?= base_url('/login'); ?>" method="post">
            <?= csrf_field() ?>
            <input type="text" class="login-input" name="username" placeholder="Username" required value="<?= old('username') ?>">
            <input type="password" class="login-input" name="password" placeholder="Password" required>
            <div class="forgot-password">
               Forgot Username or Password? <a href="<?= base_url('forgot-password') ?>">Update Here</a>
            </div>
            <button type="submit" class="login-btn">LOGIN</button>
        </form>
        <div class="create-account"><a href="<?= base_url('register') ?>">Create Your Account?</a></div>
        <div class="footer-text">Managed by Divisi Evaluasi Program BPDAS Musi</div>
    </div>
</div>

<?= $this->endSection(); ?>