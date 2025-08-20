<?php

namespace App\Controllers;

use CodeIgniter\API\ResponseTrait;
use App\Models\UserModel;
use CodeIgniter\Controller;

class UserController extends Controller
{
    use ResponseTrait;

    protected $userModel;
    protected $session; // Deklarasi properti session

    public function __construct()
    {
        $this->userModel = new UserModel();
        // Inisialisasi properti session
        $this->session = \Config\Services::session(); // <<< TAMBAHKAN BARIS INI
        helper(['form', 'url', 'session']);
    }
    public function index()
    {
        // Pastikan hanya admin atau pimpinan yang bisa mengakses halaman ini
        if (!session()->get('logged_in') || (session()->get('status_user') !== 'admin' && session()->get('status_user') !== 'pimpinan')) {
            return redirect()->to(base_url('login'))->with('error', 'Akses ditolak. Anda tidak memiliki izin untuk melihat data pengguna.');
        }

        $data['users'] = $this->userModel->findAll();
        return view('admin/user', $data);
    }

    public function profile()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to(base_url('login'))->with('error', 'Anda harus login untuk mengakses halaman ini.');
        }

        $userId = session()->get('id');
        $userData = $this->userModel->find($userId);

        if (!$userData) {
            session()->setFlashdata('error', 'Data pengguna tidak ditemukan.');
            return redirect()->to(base_url('dashboard'));
        }

        return view('pageadmin/profile', ['userData' => $userData]);
    }

     public function updateProfile()
    {
        if (!session()->get('logged_in')) {
            log_message('debug', 'User not logged in, redirecting from updateProfile.');
            return $this->response->setJSON(['status' => 'error', 'message' => 'Anda harus login untuk mengupdate profil.'])->setStatusCode(401);
        }

        $userId = session()->get('id');
        $user = $this->userModel->find($userId); // Dapatkan data user saat ini
        log_message('debug', 'Fetching user data for ID: ' . $userId . ' -> ' . json_encode($user));

        if (!$user) {
            log_message('error', 'User with ID ' . $userId . ' not found during profile update.');
            return $this->response->setJSON(['status' => 'error', 'message' => 'Pengguna tidak ditemukan.'])->setStatusCode(404);
        }

        $rules = [
            'full_name' => 'required|max_length[255]',
            'email'     => 'required|valid_email|max_length[255]|is_unique[users.email,id,' . $userId . ']',
            'password'  => 'permit_empty|min_length[6]',
            'foto_profil' => 'mime_in[foto_profil,image/jpg,image/jpeg,image/png]|max_size[foto_profil,2048]',
        ];

        if (!empty($this->request->getPost('password'))) {
            $rules['password'] = 'required|min_length[6]';
        }

        if (!$this->validate($rules)) {
            log_message('error', 'Profile update validation failed: ' . json_encode($this->validator->getErrors()));
            return $this->response->setJSON([
                'status' => 'error',
                'message' => $this->validator->getErrors()
            ])->setStatusCode(400);
        }

        $dataToUpdate = [
            'full_name' => $this->request->getPost('full_name'),
            'email'     => $this->request->getPost('email'),
        ];
        log_message('debug', 'Base data to update: ' . json_encode($dataToUpdate));

        if (!empty($this->request->getPost('password'))) {
            $dataToUpdate['password'] = password_hash($this->request->getPost('password'), PASSWORD_DEFAULT);
            log_message('debug', 'Password updated.');
        }

        $img = $this->request->getFile('foto_profil');
        log_message('debug', 'File foto_profil received: ' . ($img && $img->isValid() ? $img->getName() : 'No valid file'));

        // PENANGANAN UNGGAH FOTO PROFIL
        if ($img && $img->isValid() && !$img->hasMoved()) {
            log_message('debug', 'Processing image upload: ' . $img->getName());

            // Baris 213 di sini di perbaikan sebelumnya, pastikan ada ?? null
            $oldProfilePic = $user['foto_profil'] ?? null; // <<< INI PENTING, CEK BARIS INI
            log_message('debug', 'Old profile picture path: ' . ($oldProfilePic ?? 'None/Default'));

            $newName = $img->getRandomName();
            $imgPath = 'uploads/profiles/' . $newName; // Path yang akan disimpan di DB

            $uploadPathDir = ROOTPATH . 'public/uploads/profiles/';
            log_message('debug', 'Upload directory: ' . $uploadPathDir);

            // Pastikan folder uploads/profiles ada
            if (!is_dir($uploadPathDir)) {
                log_message('debug', 'Creating directory: ' . $uploadPathDir);
                if (!mkdir($uploadPathDir, 0777, true)) {
                    log_message('error', 'Failed to create directory: ' . $uploadPathDir);
                    return $this->response->setJSON(['status' => 'error', 'message' => "Gagal membuat folder unggahan."])->setStatusCode(500);
                }
                log_message('debug', 'Directory created.');
            }

            try {
                $img->move($uploadPathDir, $newName);
                log_message('debug', 'File moved successfully to: ' . $uploadPathDir . $newName);
                $dataToUpdate['foto_profil'] = $imgPath; // Update data untuk DB
                log_message('debug', 'DataToUpdate foto_profil set to: ' . $dataToUpdate['foto_profil']);

                // Hapus foto profil lama jika bukan default dan file-nya ada
                if ($oldProfilePic && $oldProfilePic !== 'uploads/default_profile.png' && file_exists(ROOTPATH . 'public/' . $oldProfilePic)) {
                    log_message('debug', 'Attempting to delete old profile picture: ' . ROOTPATH . 'public/' . $oldProfilePic);
                    unlink(ROOTPATH . 'public/' . $oldProfilePic);
                    log_message('debug', 'Old profile picture deleted.');
                } else {
                    log_message('debug', 'Skipping old profile picture deletion.');
                }
            } catch (\Exception $e) {
                log_message('error', 'Error moving/deleting file: ' . $e->getMessage());
                return $this->response->setJSON(['status' => 'error', 'message' => "Gagal mengunggah foto profil: " . $e->getMessage()])->setStatusCode(500);
            }
        } else {
            if ($img && $img->getError() !== UPLOAD_ERR_NO_FILE) {
                log_message('error', 'File upload error: ' . $img->getErrorString() . ' (' . $img->getError() . ')');
            } else {
                log_message('debug', 'No new profile picture uploaded or file not valid/moved.');
            }
        }

        try {
            log_message('debug', 'Attempting to update user model with: ' . json_encode($dataToUpdate));
            if ($this->userModel->update($userId, $dataToUpdate)) {
                log_message('debug', 'UserModel update successful for ID: ' . $userId);
                $updatedUser = $this->userModel->find($userId);
                log_message('debug', 'Updated user data from DB: ' . json_encode($updatedUser));

                $ses_data = [
                    'id'          => $updatedUser['id'],
                    'username'    => $updatedUser['username'],
                    'full_name'   => $updatedUser['full_name'],
                    'email'       => $updatedUser['email'],
                    'status_user' => $updatedUser['status_user'],
                    'foto_profil' => $updatedUser['foto_profil'] ?? 'uploads/default_profile.png', // <<< PASTIKAN JUGA BARIS INI
                    'logged_in'   => TRUE
                ];
                session()->set($ses_data);
                log_message('debug', 'Session updated with new data, profile_pic in session: ' . ($ses_data['foto_profil'] ?? 'N/A'));


                return $this->response->setJSON([
                    'status' => 'success',
                    'message' => 'Profil berhasil diupdate.',
                    'new_profile_pic' => base_url($updatedUser['foto_profil'] ?? 'uploads/default_profile.png'), // <<< DAN BARIS INI
                    'new_full_name' => $updatedUser['full_name'],
                    'new_email' => $updatedUser['email']
                ]);
            } else {
                log_message('error', 'UserModel update failed for ID: ' . $userId . ' Errors: ' . json_encode($this->userModel->errors()));
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Gagal mengupdate profil: ' . json_encode($this->userModel->errors())
                ]);
            }
        } catch (\Exception $e) {
            log_message('error', 'Critical error during profile update process: ' . $e->getMessage() . ' on line ' . $e->getLine() . ' in ' . $e->getFile());
            return $this->response->setJSON(['status' => 'error', 'message' => "Terjadi kesalahan server: " . $e->getMessage()]);
        }
    }

   public function store()
    {
        // Pastikan hanya admin yang bisa melakukan operasi ini
        if (session()->get('status_user') !== 'admin') {
            return $this->failForbidden('Anda tidak memiliki izin untuk menambah pengguna.');
        }

        $rules = [
            'full_name'        => 'required|min_length[3]|max_length[255]',
            'email'            => 'required|valid_email|is_unique[users.email]',
            'username'         => 'required|alpha_dash|min_length[3]|max_length[100]|is_unique[users.username]',
            'password'         => 'required|min_length[6]',
            'password_confirm' => 'required|matches[password]',
            'role'             => 'required|in_list[admin,pimpinan,user]',
        ];

        $messages = [
            'full_name'   => [
                'required'    => 'Nama Lengkap wajib diisi.',
                'min_length'  => 'Nama Lengkap minimal 3 karakter.',
                'max_length'  => 'Nama Lengkap maksimal 255 karakter.'
            ],
            'email'       => [
                'required'    => 'Email wajib diisi.',
                'valid_email' => 'Format email tidak valid.',
                'is_unique'   => 'Email ini sudah terdaftar.'
            ],
            'username'    => [
                'required'    => 'Username wajib diisi.',
                'alpha_dash'  => 'Username hanya boleh mengandung huruf, angka, garis bawah, dan tanda hubung.',
                'min_length'  => 'Username minimal 3 karakter.',
                'max_length'  => 'Username maksimal 100 karakter.',
                'is_unique'   => 'Username ini sudah terdaftar.'
            ],
            'password'    => [
                'required'    => 'Password wajib diisi.',
                'min_length'  => 'Password minimal 6 karakter.'
            ],
            'password_confirm' => [
                'required'    => 'Konfirmasi password wajib diisi.',
                'matches'     => 'Konfirmasi password tidak cocok dengan password.'
            ],
            'role'        => [
                'required'    => 'Peran (Role) wajib dipilih.',
                'in_list'     => 'Peran yang dipilih tidak valid.'
            ],
        ];

        if (!$this->validate($rules, $messages)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        try {
            $data = [
                'full_name'   => $this->request->getPost('full_name'),
                'email'       => $this->request->getPost('email'),
                'username'    => $this->request->getPost('username'), // Ini penting!
                'password'    => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
                'status_user' => $this->request->getPost('role'), // Menggunakan 'role' dari form untuk status_user
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
                'foto_profil' => 'uploads/default_profile.png' // Default foto profil
            ];

            if ($this->userModel->insert($data)) {
                return $this->respondCreated(['status' => 'success', 'message' => 'Pengguna berhasil ditambahkan.']);
            } else {
                $errors = $this->userModel->errors();
                $errorMessage = !empty($errors) ? implode(', ', $errors) : 'Gagal menambah pengguna.';
                return $this->failServerError($errorMessage);
            }
        } catch (\Exception $e) {
            log_message('error', 'Error adding user: ' . $e->getMessage() . ' on line ' . $e->getLine() . ' in ' . $e->getFile());
            return $this->failServerError('Terjadi kesalahan server saat menambah pengguna.');
        }
    }
    /**
     * Metode untuk MENGAMBIL data pengguna untuk diedit.
     * Menerima GET request ke 'api/user/(:num)'.
     * Mengembalikan JSON response data pengguna.
     */
    public function edit($id = null)
    {
        // Pastikan hanya admin atau pimpinan yang bisa mengakses ini
        if (!session()->get('logged_in') || (session()->get('status_user') !== 'admin' && session()->get('status_user') !== 'pimpinan')) {
            return $this->failForbidden('Anda tidak memiliki izin untuk melihat detail pengguna.');
        }

        if ($id === null) {
            return $this->failNotFound('ID pengguna tidak ditemukan.');
        }

        $user = $this->userModel->find($id);

        if ($user) {
            // Hapus password hash sebelum mengirim ke frontend demi keamanan
            unset($user['password']);
            return $this->respond($user); // Kembalikan data user sebagai JSON
        } else {
            return $this->failNotFound('Pengguna tidak ditemukan.');
        }
    }

    /**
     * Metode untuk MENGEDIT/UPDATE pengguna.
     * Menerima POST request ke 'user/update/(:num)'.
     * Mengembalikan JSON response.
     */
    public function update($id = null)
    {
        // Pastikan hanya admin yang bisa melakukan operasi ini
        if (session()->get('status_user') !== 'admin') {
            return $this->failForbidden('Anda tidak memiliki izin untuk mengedit pengguna.');
        }

        if ($id === null) {
            return $this->failNotFound('ID pengguna tidak ditemukan.');
        }

        // Aturan validasi, email harus unik kecuali untuk ID pengguna ini sendiri
        $rules = [
            'full_name'        => 'required|min_length[3]|max_length[255]',
            'email'            => 'required|valid_email|is_unique[users.email,id,' . $id . ']',
            'username'         => 'required|alpha_dash|min_length[3]|max_length[15]|is_unique[users.username,id,' . $id . ']', 
            'password'         => 'permit_empty|min_length[6]', // Password boleh kosong jika tidak ingin diubah
            'password_confirm' => 'matches[password]',
            'role'             => 'required|in_list[admin,pimpinan,user]',
        ];

        $messages = [
            'full_name' => [
                'required'   => 'Nama lengkap wajib diisi.',
                'min_length' => 'Nama lengkap minimal 3 karakter.',
                'max_length' => 'Nama lengkap maksimal 255 karakter.'
            ],
            'email'     => [
                'required'    => 'Email wajib diisi.',
                'valid_email' => 'Format email tidak valid.',
                'is_unique'   => 'Email ini sudah terdaftar oleh pengguna lain.'
            ],
              'username'  => [
        'required'    => 'Username wajib diisi.',
        'alpha_dash'  => 'Username hanya boleh mengandung huruf, angka, garis bawah, dan tanda hubung.',
        'min_length'  => 'Username minimal 3 karakter.',
        'is_unique'   => 'Username ini sudah terdaftar.'
    ],
            'password'  => [
                'min_length' => 'Password minimal 8 karakter jika diisi.'
            ],
            'password_confirm' => [
                'matches' => 'Konfirmasi password tidak cocok.'
            ],
            'role'      => [
                'required'  => 'Peran pengguna wajib dipilih.',
                'in_list'   => 'Peran yang dipilih tidak valid.'
            ],
        ];

        if (! $this->validate($rules, $messages)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        try {
            $data = [
                'full_name' => $this->request->getPost('full_name'),
                'email'     => $this->request->getPost('email'),
                'username'     => $this->request->getPost('username'),
                'status_user' => $this->request->getPost('role'), // Sesuaikan nama kolom jika 'role' di form adalah 'status_user' di DB
                'updated_at'  => date('Y-m-d H:i:s'),
            ];

            // Hanya update password jika field password diisi
            if (!empty($this->request->getPost('password'))) {
                $data['password'] = password_hash($this->request->getPost('password'), PASSWORD_DEFAULT);
            }

            if ($this->userModel->update($id, $data)) {
                return $this->respondUpdated(['status' => 'success', 'message' => 'Pengguna berhasil diperbarui.']);
            } else {
                $errors = $this->userModel->errors();
                $errorMessage = !empty($errors) ? implode(', ', $errors) : 'Gagal memperbarui pengguna. Kesalahan database.';
                return $this->failServerError($errorMessage);
            }
        } catch (\Exception $e) {
            log_message('error', 'Error updating user (ID: ' . $id . '): ' . $e->getMessage() . ' on line ' . $e->getLine() . ' in ' . $e->getFile());
            return $this->failServerError('Terjadi kesalahan server: ' . $e->getMessage());
        }
    }

    /**
     * Metode untuk MENGHAPUS pengguna.
     * Menerima DELETE request ke 'user/delete/(:num)' (via POST dengan _method: 'DELETE').
     * Mengembalikan JSON response.
     */
    public function delete($id = null)
    {
        // Pastikan hanya admin yang bisa melakukan operasi ini
        if (session()->get('status_user') !== 'admin') {
            return $this->failForbidden('Anda tidak memiliki izin untuk menghapus pengguna.');
        }

        if ($id === null) {
            return $this->failNotFound('ID pengguna tidak ditemukan.');
        }

        // Cek apakah pengguna yang akan dihapus adalah diri sendiri
        if (session()->get('id') == $id) {
            return $this->failForbidden('Anda tidak bisa menghapus akun Anda sendiri.');
        }

        // Cek apakah user ada sebelum mencoba menghapus
        $user = $this->userModel->find($id);
        if (!$user) {
            return $this->failNotFound('Pengguna tidak ditemukan.');
        }

        try {
            if ($this->userModel->delete($id)) {
                return $this->respondDeleted(['status' => 'success', 'message' => 'Pengguna berhasil dihapus.']);
            } else {
                $errors = $this->userModel->errors();
                $errorMessage = !empty($errors) ? implode(', ', $errors) : 'Gagal menghapus pengguna. Mungkin ada data terkait.';
                return $this->failServerError($errorMessage);
            }
        } catch (\Exception $e) {
            log_message('error', 'Error deleting user (ID: ' . $id . '): ' . $e->getMessage() . ' on line ' . $e->getLine() . ' in ' . $e->getFile());
            return $this->failServerError('Terjadi kesalahan server: ' . $e->getMessage());
        }
    }
}