<?php namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Controller;
use CodeIgniter\Email\Email; 

class Auth extends Controller
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        helper(['form', 'url', 'session']);
    }

    public function login()
    {
        return view('login');
    }

    public function loginPost()
    {
        $session = session();
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $rules = [
            'username' => 'required',
            'password' => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $user = $this->userModel->getUserByUsername($username);

        if ($user) {
            if (password_verify($password, $user['password'])) {
                $ses_data = [
                    'id'          => $user['id'],
                    'username'    => $user['username'],
                    'full_name'   => $user['full_name'],
                    'email'       => $user['email'],
                    'status_user' => $user['status_user'],
                    'foto_profil' => $user['foto_profil'],
                    'logged_in'   => TRUE
                ];
                $session->set($ses_data);

                // --- LOGIKA PENGALIHAN BERDASARKAN STATUS_USER (Diperbarui untuk 'user') ---
                if ($user['status_user'] === 'pimpinan') {
                    $session->setFlashdata('success', 'Login berhasil! Selamat datang, Pimpinan ' . esc($user['full_name']) . '.');
                    return redirect()->to(base_url('lokasipim'));
                } elseif ($user['status_user'] === 'admin') {
                    $session->setFlashdata('success', 'Login berhasil! Selamat datang, Admin ' . esc($user['full_name']) . '.');
                    return redirect()->to(base_url('usulanlokasi'));
                } elseif ($user['status_user'] === 'user') { // PERUBAHAN: Dari 'masyarakat' menjadi 'user'
                    $session->setFlashdata('success', 'Login berhasil! Selamat datang, ' . esc($user['full_name']) . '.');
                    return redirect()->to(base_url('lokasi'));
                } else {
                    // Fallback jika ada status user yang tidak dikenal
                    $session->setFlashdata('success', 'Login berhasil! Selamat datang, ' . esc($user['full_name']) . '.');
                    return redirect()->to(base_url('usulanlokasi')); // Default ke dashboard jika status tidak terdefinisi
                }
                // --- AKHIR LOGIKA PENGALIHAN ---

            } else {
                $session->setFlashdata('error', 'Username atau Password salah.');
                return redirect()->back()->withInput();
            }
        } else {
            $session->setFlashdata('error', 'Username atau Password salah.');
            return redirect()->back()->withInput();
        }
    }

    public function register()
    {
        return view('register');
    }

    public function registerPost()
    {
        $session = session();
        $rules = [
            'full_name'   => 'required|min_length[3]|max_length[100]',
            'username'    => 'required|min_length[3]|max_length[50]|is_unique[users.username]',
            'email'       => 'required|valid_email|is_unique[users.email]',
            'password'    => 'required',
            'confirm_password' => 'required|matches[password]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'full_name'   => $this->request->getPost('full_name'),
            'username'    => $this->request->getPost('username'),
            'email'       => $this->request->getPost('email'),
            'password'    => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'status_user' => 'user', // PERUBAHAN: Default status pengguna baru menjadi 'user'
            'foto_profil' => 'uploads/default_profile.png',
            'created_at'  => date('Y-m-d H:i:s'),
        ];

        if ($this->userModel->insert($data)) {
            $session->setFlashdata('success', 'Registrasi berhasil! Silakan login.');
            return redirect()->to(base_url('login'));
        } else {
            $errors = $this->userModel->errors();
            $errorMessage = !empty($errors) ? implode(', ', $errors) : 'Registrasi gagal. Silakan coba lagi.';
            $session->setFlashdata('error', $errorMessage);
            return redirect()->back()->withInput();
        }
    }

    public function logout()
    {
        $session = session();
        $session->destroy();
        return redirect()->to(base_url('home'))->with('success', 'Anda telah berhasil keluar.');
    }

     public function forgotPassword()
    {
        // Memuat view untuk halaman lupa password
        return view('forgot_password');
    }

    public function sendResetLink()
    {
        $email = $this->request->getPost('email');
        $session = session();

        // Validasi email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return redirect()->back()->withInput()->with('error', 'Format email tidak valid.');
        }

        $user = $this->userModel->where('email', $email)->first();

        // Untuk alasan keamanan, hindari memberitahu apakah email terdaftar atau tidak
        if (!$user) {
            return redirect()->back()->with('success', 'Jika email Anda terdaftar, tautan reset kata sandi telah dikirimkan.');
        }

        // --- Logika untuk membuat dan menyimpan token reset password ---
        $token = bin2hex(random_bytes(32)); // Buat token acak
        $expires = date('Y-m-d H:i:s', strtotime('+1 hour')); // Token berlaku selama 1 jam

        // Simpan token ke database (Anda perlu menambahkan kolom 'reset_token' dan 'reset_expires_at' di tabel user Anda)
        // Pastikan UserModel Anda memiliki metode update atau Anda dapat menggunakan metode save()
        $this->userModel->update($user['id'], [
            'reset_token' => $token,
            'reset_expires_at' => $expires,
        ]);

        // --- Logika untuk mengirim email ---
        $emailService = service('email');

        // Konfigurasi email (pastikan sudah dikonfigurasi di app/Config/Email.php)
        $emailService->setTo($email);
        $emailService->setSubject('Reset Kata Sandi Anda');
        $resetLink = base_url('reset-password/' . $token); // Buat tautan reset

        $message = "Halo " . $user['full_name'] . ",\n\n"; // Menggunakan full_name
        $message .= "Kami menerima permintaan untuk mengatur ulang kata sandi Anda. Silakan klik tautan di bawah ini untuk melanjutkan:\n";
        $message .= $resetLink . "\n\n";
        $message .= "Tautan ini akan kedaluwarsa dalam 1 jam.\n";
        $message .= "Jika Anda tidak meminta reset kata sandi ini, abaikan email ini.\n\n";
        $message .= "Terima kasih,\nTim BPDAS Musi";

        $emailService->setMessage($message);

        if ($emailService->send()) {
            return redirect()->back()->with('success', 'Tautan reset kata sandi telah dikirim ke email Anda.');
        } else {
            echo $emailService->printDebugger(['headers']);
            echo $emailService->printDebugger(['body']); // Terkadang body juga memberikan info
             // HENTIKAN EKSEKUSI AGAR ANDA BISA MELIHAT OUTPUT DEBUGGER
            die();
            $session->setFlashdata('error', 'Gagal mengirimkan tautan reset kata sandi. Silakan coba lagi nanti.');
            return redirect()->back()->withInput();
        }
    }

    public function resetPassword($token = null)
    {
        $session = session();

        if (empty($token)) {
            return redirect()->to(base_url('login'))->with('error', 'Token reset kata sandi tidak valid atau tidak ditemukan.');
        }

        $user = $this->userModel->where('reset_token', $token)->first();

        if (!$user) {
            return redirect()->to(base_url('login'))->with('error', 'Token reset kata sandi tidak valid atau telah digunakan.');
        }

        // Cek kedaluwarsa token
        if (strtotime($user['reset_expires_at']) < time()) {
            // Token kedaluwarsa, hapus token dari database
            $this->userModel->update($user['id'], ['reset_token' => null, 'reset_expires_at' => null]);
            return redirect()->to(base_url('login'))->with('error', 'Tautan reset kata sandi telah kedaluwarsa. Silakan minta yang baru.');
        }

        // Token valid, tampilkan form reset password
        $data['token'] = $token;
        return view('reset_password', $data);
    }

    public function updatePassword()
    {
        $session = session();
        $token = $this->request->getPost('token');
        $newPassword = $this->request->getPost('password');
        $confirmPassword = $this->request->getPost('confirm_password');
        $newUsername = $this->request->getPost('username'); // <--- Ambil username baru dari formulir

        // Definisikan aturan validasi
        $rules = [
            'password'         => 'required|min_length[6]', // Kata sandi wajib diisi
            'confirm_password' => 'required|matches[password]', // Konfirmasi wajib diisi dan harus cocok dengan kata sandi
            'token'            => 'required',
        ];

        // Lakukan validasi
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Temukan pengguna berdasarkan token reset
        $user = $this->userModel->where('reset_token', $token)->first();

        if (!$user) {
            return redirect()->to(base_url('login'))->with('error', 'Token reset kata sandi tidak valid atau telah digunakan.');
        }

        // Cek kedaluwarsa token lagi (untuk memastikan tidak ada celah waktu)
        if (strtotime($user['reset_expires_at']) < time()) {
            $this->userModel->update($user['id'], ['reset_token' => null, 'reset_expires_at' => null]);
            return redirect()->to(base_url('login'))->with('error', 'Tautan reset kata sandi telah kedaluwarsa. Silakan minta yang baru.');
        }

        // Siapkan data untuk pembaruan
        $dataToUpdate = [
            'password'         => password_hash($newPassword, PASSWORD_DEFAULT),
            'reset_token'      => null, // Hapus token
            'reset_expires_at' => null, // Hapus waktu kedaluwarsa
        ];

        // Tangani pembaruan username jika disediakan dan valid
        if (!empty($newUsername)) {
            // Re-validasi username secara spesifik, pastikan itu unik DAN bukan username pengguna saat ini
            $existingUserWithNewUsername = $this->userModel->where('username', $newUsername)->first();

            // Jika ada pengguna dengan username ini DAN itu bukan pengguna saat ini, maka ada konflik
            if ($existingUserWithNewUsername && $existingUserWithNewUsername['id'] !== $user['id']) {
                return redirect()->back()->withInput()->with('errors', ['username' => 'Username ini sudah digunakan oleh pengguna lain.']);
            }
            $dataToUpdate['username'] = $newUsername;
        }

        // Lakukan pembaruan
        $updated = $this->userModel->update($user['id'], $dataToUpdate);

        if ($updated) {
            $session->setFlashdata('success', 'Akun Anda berhasil diperbarui. Silakan login dengan informasi baru Anda.'); // Pesan diubah
            return redirect()->to(base_url('login'));
        } else {
            $session->setFlashdata('error', 'Gagal memperbarui akun. Silakan coba lagi.'); // Pesan diubah
            return redirect()->back()->withInput();
        }
    }
}