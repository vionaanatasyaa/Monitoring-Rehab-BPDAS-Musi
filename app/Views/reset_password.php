<?= $this->extend('layout/template'); ?>
<?= $this->section('isi'); ?>

<style>
    /* Anda bisa menambahkan atau mengadaptasi styling dari login.php di sini */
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

    .reset-password-container {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        width: 100%;
    }

    .reset-password-box {
        background-color: white;
        padding: 40px;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        text-align: center;
        width: 100%;
        max-width: 400px;
        box-sizing: border-box;
    }

    .form-title {
        font-size: 1.8em;
        font-weight: 700;
        color: #4a7c5c;
        margin-bottom: 30px;
        letter-spacing: 0,4px;
    }

    .form-input {
        width: calc(100% - 20px);
        padding: 12px 10px;
        margin-bottom: 15px;
        border: 1px solid #c0d8c1;
        border-radius: 8px;
        font-size: 1em;
        box-sizing: border-box;
        transition: border-color 0.3s ease, box-shadow 0.3s ease;
    }

    .form-input:focus {
        border-color: #6b9b78;
        box-shadow: 0 0 0 3px rgba(107, 155, 120, 0.2);
        outline: none;
    }

    .form-btn {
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

    .form-btn:hover {
        background-color: #588b65;
        transform: translateY(-2px);
    }

    .back-to-login {
        margin-top: 25px;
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
</style>

<div class="reset-password-container">
    <div class="reset-password-box">
        <div class="form-title">Perbarui Akun Anda</div>
        <p style="font-size: 0.9em; color: #555; margin-bottom: 20px;">Silakan masukkan username dan/atau kata sandi baru Anda.</p>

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
        <?php if (isset($errors) && is_array($errors)): ?>
            <div style="color: red; margin-bottom: 10px; text-align: center; font-weight: bold;">
                <?php foreach ($errors as $error): ?>
                    <?= esc($error) ?><br>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('reset-password/update'); ?>" method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="token" value="<?= esc($token) ?>">

            <input type="text" class="form-input" name="username" placeholder="Username Baru (Opsional)">
            <p style="font-size: 0.8em; color: #777; margin-bottom: 15px; text-align: left;">
                Kosongkan jika Anda tidak ingin mengubah username.
            </p>

            <input type="password" class="form-input" name="password" placeholder="Kata Sandi Baru" required>
            <input type="password" class="form-input" name="confirm_password" placeholder="Konfirmasi Kata Sandi Baru" required>

            <button type="submit" class="form-btn">Perbarui Akun</button>
        </form>
        <div class="back-to-login"><a href="<?= base_url('login') ?>">Kembali ke Login</a></div>
    </div>
</div>

<?= $this->endSection(); ?>