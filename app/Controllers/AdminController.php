<?php namespace App\Controllers;

use App\Models\LokasiModel;
use App\Models\UserModel;
use App\Models\PenilaianModel;
use App\Models\PenanamanModel;
use App\Models\Pemeliharaan1Model;
use App\Models\Pemeliharaan2Model;
use Dompdf\Dompdf;
use Dompdf\Options;
use CodeIgniter\Database\Exceptions\DatabaseException;


use CodeIgniter\Controller;
use CodeIgniter\API\ResponseTrait; // Diperlukan untuk setJSON()

class AdminController extends Controller
{
    use ResponseTrait; // Mengaktifkan ResponseTrait untuk metode seperti setJSON()

    protected $lokasiModel;
    protected $userModel;
    protected $penilaianModel;
    protected $penanamanModel;
    protected $pemeliharaan1Model;
    protected $pemeliharaan2Model;
    protected $db; // Deklarasikan properti $db

    public function __construct()
    {
        helper(['form', 'url', 'session']); // Pastikan helper dimuat
        $this->lokasiModel = new LokasiModel();
        $this->userModel = new UserModel();
        $this->penanamanModel = new PenanamanModel();
        $this->pemeliharaan1Model = new Pemeliharaan1Model();
        $this->pemeliharaan2Model = new Pemeliharaan2Model();
        $this->penilaianModel = new PenilaianModel();
        
        // Inisialisasi koneksi database
        $this->db = \Config\Database::connect();
    }



    public function daftar()
    {
        // Untuk admin, tampilkan semua data dari tabel 'lokasi' dengan status 'diproses'
        $data['submissions'] = $this->lokasiModel->where('status', 'diproses')->findAll();

        // Pastikan 'status' dan 'created_at' ada untuk setiap submission jika belum ada
        foreach ($data['submissions'] as &$submission) {
            $submission['status'] = $submission['status'] ?? 'diproses'; // Default status jika kosong
            $submission['created_at'] = $submission['created_at'] ?? 'N/A';
        }

        return view('admin/usulanlokasi', $data); // Mengubah nama view di sini menjadi 'admin/usulanlokasi'
    }

    public function detail(int $id)
    {
        $data = $this->lokasiModel->find($id);

        if (!$data) {
            return $this->response->setJSON(['success' => false, 'message' => 'Data pengajuan tidak ditemukan.'])->setStatusCode(404);
        }

        // Mendecode 'jenis_PPKH' untuk tampilan jika itu string JSON
        if (isset($data['jenis_PPKH']) && is_string($data['jenis_PPKH'])) {
            try {
                $decodedJenisPPKH = json_decode($data['jenis_PPKH'], true);
                if (is_array($decodedJenisPPKH)) {
                    $data['jenis_PPKH'] = implode(', ', array_filter($decodedJenisPPKH));
                } else {
                    $data['jenis_PPKH'] = '-';
                }
            } catch (\Exception $e) {
                log_message('error', 'Error decoding jenis_PPKH in AdminController::detail: ' . $e->getMessage());
                $data['jenis_PPKH'] = '-';
            }
        } else if (is_array($data['jenis_PPKH'])) {
            $data['jenis_PPKH'] = implode(', ', array_filter($data['jenis_PPKH']));
        } else {
            $data['jenis_PPKH'] = '-';
        }

        // Mengembalikan respon JSON sukses dengan data
        return $this->response->setJSON(['success' => true, 'data' => $data]);
    }

    public function processSubmission($id = null)
    {
        helper(['form']);

        // log_message untuk melihat nilai metode yang diterima oleh CodeIgniter
        log_message('debug', 'Actual HTTP Method Received: ' . $this->request->getMethod());
        log_message('debug', 'Is method POST? ' . ($this->request->getMethod() === 'post' ? 'Yes' : 'No'));

        // Komentari blok if ini SEMENTARA untuk debugging (jika Anda masih ingin mengecek, aktifkan lagi)
        // if ($this->request->getMethod() !== 'post') {
        //     return $this->response->setJSON([
        //         'success' => false,
        //         'message' => 'Metode request tidak diizinkan.',
        //         'csrf_token' => csrf_hash()
        //     ])->setStatusCode(405);
        // }

        // 🔍 Pastikan ID ada
        if (empty($id)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'ID Rehabilitasi tidak ditemukan.'
            ])->setStatusCode(400);
        }

        // 🔍 Ambil data existing
        $existingData = $this->lokasiModel->find($id);
        if (!$existingData) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Data tidak ditemukan.'
            ])->setStatusCode(404);
        }

        // 🔍 Ambil semua data POST
        $status            = $this->request->getPost('status');
        $catatan           = $this->request->getPost('catatan');
        $no_sk_penlok      = $this->request->getPost('no_sk_penlok');
        $tanggal_sk_penlok = $this->request->getPost('tanggal_sk_penlok');

        // ✅ Aturan Validasi
        $rules = [
            'status'   => 'required|in_list[diproses,disetujui,ditolak]',
            'catatan'  => 'permit_empty|string|max_length[500]',
            'file_sk_penlok' => 'permit_empty|max_size[file_sk_penlok,2048]|ext_in[file_sk_penlok,pdf,shp]'
        ];

        // 🔍 Kalau status disetujui → semua wajib
        if ($status === 'disetujui') {
            $rules['no_sk_penlok']      = 'required';
            $rules['tanggal_sk_penlok'] = 'required';
        }

        // 🔍 Custom message
        $messages = [
            'status' => [
                'required' => 'Status wajib diisi',
                'in_list'  => 'Status tidak valid'
            ],
            'no_sk_penlok' => [
                'required' => 'Nomor SK Penlok wajib diisi jika status disetujui.'
            ],
            'tanggal_sk_penlok' => [
                'required' => 'Tanggal SK Penlok wajib diisi jika status disetujui.'
            ],
            'file_sk_penlok' => [
                'max_size' => 'Ukuran file maksimal 2MB.',
                'ext_in'   => 'File harus PDF atau SHP.'
            ]
        ];

        log_message('debug', 'POST DATA: ' . json_encode($this->request->getPost()));
        log_message('debug', 'FILES DATA: ' . json_encode($this->request->getFiles()));

        // ✅ Validasi jalan
        if (!$this->validate($rules, $messages)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors'  => $this->validator->getErrors()
            ])->setStatusCode(400);
        }

        // ✅ Siapkan data untuk update
        $dataToUpdate = [
            'status'            => $status,
            'catatan'           => $catatan,
            'no_sk_penlok'      => ($status === 'disetujui') ? $no_sk_penlok : null,
            'tanggal_sk_penlok' => ($status === 'disetujui') ? $tanggal_sk_penlok : null,
        ];

        // ✅ Handle file upload
        $file = $this->request->getFile('file_sk_penlok');
        $uploadPath = ROOTPATH . 'public/uploads/';

        if ($file && $file->isValid() && !$file->hasMoved()) {
            // Hapus file lama kalau ada
            if (!empty($existingData['file_sk_penlok']) && file_exists($uploadPath . $existingData['file_sk_penlok'])) {
                unlink($uploadPath . $existingData['file_sk_penlok']);
            }

            $newName = $file->getRandomName();
            $file->move($uploadPath, $newName);
            $dataToUpdate['file_sk_penlok'] = $newName;
        } else {
            // Kalau status disetujui tapi belum ada file baru DAN file lama kosong → error
            if ($status === 'disetujui' && empty($existingData['file_sk_penlok'])) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'File SK Penlok wajib diunggah untuk status disetujui'
                ])->setStatusCode(400);
            }

            // Kalau status ditolak → hapus file lama
            if ($status === 'ditolak' && !empty($existingData['file_sk_penlok'])) {
                if (file_exists($uploadPath . $existingData['file_sk_penlok'])) {
                    unlink($uploadPath . $existingData['file_sk_penlok']);
                }
                $dataToUpdate['file_sk_penlok'] = null;
            } else {
                // Kalau tidak ada file baru, pakai file lama
                $dataToUpdate['file_sk_penlok'] = $existingData['file_sk_penlok'] ?? null;
            }
        }

        // ✅ Proses update DB
        try {
            $this->db->transBegin();

            if (!$this->lokasiModel->update($id, $dataToUpdate)) {
                $this->db->transRollback();
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Gagal update data.'
                ])->setStatusCode(500);
            }

            $this->db->transCommit();

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Status berhasil diperbarui',
                'data'    => $dataToUpdate
            ]);
        } catch (\Exception $e) {
            $this->db->transRollback();
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Terjadi error: ' . $e->getMessage()
            ])->setStatusCode(500);
        }
    }
 public function hasilPenilaian()
{
    $penilaianModel = new PenilaianModel();
    $lokasiModel = new LokasiModel();
    $pemeliharaan2Model = new Pemeliharaan2Model();

    $data['submissions'] = $penilaianModel
        ->select('penilaian.*, lokasi.nama_pemegang, lokasi.email')
        ->join('lokasi', 'lokasi.id_rehabilitasi = penilaian.id_rehabilitasi', 'left')
        ->join('pemeliharaan2', 'pemeliharaan2.id_rehabilitasi = penilaian.id_rehabilitasi', 'left')
        ->whereIn('penilaian.status', ['diproses', 'penanaman berhasil'])
        ->findAll();
    
    $data['pemeliharaan2ApprovedList'] = $pemeliharaan2Model
        ->join('lokasi', 'lokasi.id_rehabilitasi = pemeliharaan2.id_rehabilitasi')
        ->where('pemeliharaan2.status', 'lengkap')
        ->findAll();

    return view('admin/hasilpenilaian', $data);
}
 public function getPenilaianById($idPenilaian)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('penilaian');

        $data = $builder
            ->select('
                penilaian.id_penilaian AS pen_id_penilaian,
                penilaian.nomor_surat_permohonan_penilaian AS pen_nomor_surat_permohonan_penilaian,
                penilaian.tanggal_surat_permohonan_penilaian AS pen_tanggal_surat_permohonan_penilaian,
                penilaian.file_surat_permohonan_penilaian AS pen_file_surat_permohonan_penilaian,
                penilaian.nomor_sk_tim_penilai AS pen_nomor_sk_tim_penilai,
                penilaian.tanggal_sk_tim_penilai AS pen_tanggal_sk_tim_penilai,
                penilaian.file_sk_tim_penilai AS pen_file_sk_tim_penilai,
                penilaian.nomor_ba_hasil_penilaian AS pen_nomor_ba_hasil_penilaian,
                penilaian.tanggal_ba_hasil_penilaian AS pen_tanggal_ba_hasil_penilaian,
                penilaian.file_ba_hasil_penilaian AS pen_file_ba_hasil_penilaian,
                penilaian.nomor_ba_serah_terima AS pen_nomor_ba_serah_terima,
                penilaian.tanggal_ba_serah_terima AS pen_tanggal_ba_serah_terima,
                penilaian.file_ba_serah_terima AS pen_file_ba_serah_terima,
                penilaian.peta_hasil_penilaian_tanaman_pdf AS pen_peta_hasil_penilaian_tanaman_pdf,
                penilaian.peta_hasil_penilaian_tanaman_shp AS pen_peta_hasil_penilaian_tanaman_shp,
                penilaian.link_foto_geotagging_tanaman AS pen_link_foto_geotagging_tanaman,
                penilaian.status AS pen_status,
                penilaian.catatan AS pen_catatan,
                lokasi.nama_pemegang,
                lokasi.id_rehabilitasi,
                
                pemeliharaan2.id_pemeliharaan2 AS p2_id_pemeliharaan2,
                pemeliharaan2.blok1_tahun_pelaksanaan_p2,
                pemeliharaan2.blok1_luas_ha_p2,
                pemeliharaan2.blok1_link_foto_geotagging_p2,
                pemeliharaan2.blok1_jumlah_monitoring_p2,
                pemeliharaan2.blok1_no_surat_permohonan_monitoring_p2,
                pemeliharaan2.blok1_tgl_surat_permohonan_monitoring_p2,
                pemeliharaan2.blok1_file_surat_permohonan_monitoring_p2,
                pemeliharaan2.blok1_no_ba_monitoring_p2,
                pemeliharaan2.blok1_tgl_ba_monitoring_p2,
                pemeliharaan2.blok1_file_ba_monitoring_p2,

                pemeliharaan2.blok2_tahun_pelaksanaan_p2,
                pemeliharaan2.blok2_luas_ha_p2,
                pemeliharaan2.blok2_link_foto_geotagging_p2,
                pemeliharaan2.blok2_jumlah_monitoring_p2,
                pemeliharaan2.blok2_no_surat_permohonan_monitoring_p2,
                pemeliharaan2.blok2_tgl_surat_permohonan_monitoring_p2,
                pemeliharaan2.blok2_file_surat_permohonan_monitoring_p2,
                pemeliharaan2.blok2_no_ba_monitoring_p2,
                pemeliharaan2.blok2_tgl_ba_monitoring_p2,
                pemeliharaan2.blok2_file_ba_monitoring_p2,

                pemeliharaan2.blok3_tahun_pelaksanaan_p2,
                pemeliharaan2.blok3_luas_ha_p2,
                pemeliharaan2.blok3_link_foto_geotagging_p2,
                pemeliharaan2.blok3_jumlah_monitoring_p2,
                pemeliharaan2.blok3_no_surat_permohonan_monitoring_p2,
                pemeliharaan2.blok3_tgl_surat_permohonan_monitoring_p2,
                pemeliharaan2.blok3_file_surat_permohonan_monitoring_p2,
                pemeliharaan2.blok3_no_ba_monitoring_p2,
                pemeliharaan2.blok3_tgl_ba_monitoring_p2,
                pemeliharaan2.blok3_file_ba_monitoring_p2'
            )
            ->join('lokasi', 'lokasi.id_rehabilitasi = penilaian.id_rehabilitasi', 'left')
            ->join('pemeliharaan2', 'pemeliharaan2.id_rehabilitasi = penilaian.id_rehabilitasi', 'left')
            ->where('penilaian.id_penilaian', $idPenilaian)
            ->get()
            ->getRow();

        if ($data) {
            return $this->response->setJSON(['status' => 'success', 'data' => $data]);
        } else {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Data tidak ditemukan.']);
        }
    }
  public function verifikasiPenilaian($id_penilaian)
    {
        $penilaianModel = new PenilaianModel();
        $request = \Config\Services::request();

        $existingPenilaian = $penilaianModel->find($id_penilaian);
        if (!$existingPenilaian) {
            return $this->response->setJSON(['success' => false, 'message' => 'Data penilaian tidak ditemukan.']);
        }
        $id_rehabilitasi = $existingPenilaian['id_rehabilitasi'];
        $dataToUpdate = ['status' => $request->getPost('status')];
        // Tambahkan logika lain untuk file upload dan data lainnya di sini

        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            // Update tabel penilaian
            $penilaianModel->update($id_penilaian, $dataToUpdate);

            // Jika statusnya 'penanaman gagal', update status di tabel lain
            if ($dataToUpdate['status'] === 'penanaman gagal') {
                $penanamanModel = new PenanamanModel();
                $pemeliharaan1Model = new Pemeliharaan1Model();
                $pemeliharaan2Model = new Pemeliharaan2Model();

                // Lakukan pembaruan dan pastikan tidak ada yang gagal
                $penanamanModel->where('id_rehabilitasi', $id_rehabilitasi)->set(['status' => 'belum lengkap'])->update();
                $pemeliharaan1Model->where('id_rehabilitasi', $id_rehabilitasi)->set(['status' => 'belum lengkap'])->update();
                $pemeliharaan2Model->where('id_rehabilitasi', $id_rehabilitasi)->set(['status' => 'belum lengkap'])->update();
            }

            $db->transCommit();
            return $this->response->setJSON(['success' => true, 'message' => 'Data berhasil diperbarui.']);
        } catch (Exception $e) {
            $db->transRollback();
            return $this->response->setJSON(['success' => false, 'message' => 'Gagal memperbarui data: ' . $e->getMessage()]);
        }
    }
    public function user()
    {
        // Pastikan pengguna sudah login dan memiliki status admin atau pimpinan
        if (!session()->get('logged_in') || (session()->get('status_user') !== 'admin' && session()->get('status_user') !== 'pimpinan')) {
            // Jika tidak memenuhi syarat, redirect ke halaman login dengan pesan error
            return redirect()->to(base_url('login'))->with('error', 'Akses ditolak. Anda tidak memiliki izin untuk melihat data pengguna.');
        }

        // Mengambil semua data pengguna dari database
        $data['users'] = $this->userModel->findAll();

        // Memuat tampilan 'user.php' dan mengirimkan data pengguna.
        // Pastikan file 'user.php' ada di direktori 'app/Views/'
        return view('admin/user', $data);
    }

   public function profiladmin()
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

        return view('admin/profiladmin', ['userData' => $userData]);
    }

    public function updateProfileadmin()
    {
        if (!session()->get('logged_in')) {
            log_message('debug', 'User not logged in, redirecting from updateProfile.');
            return $this->response->setJSON(['status' => 'error', 'message' => 'Anda harus login untuk mengupdate profil.'])->setStatusCode(401);
        }

        $userId = session()->get('id');
        $user = $this->userModel->find($userId); 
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

            $oldProfilePic = $user['foto_profil'] ?? null; 
            log_message('debug', 'Old profile picture path: ' . ($oldProfilePic ?? 'None/Default'));

            $newName = $img->getRandomName();
            $imgPath = 'uploads/profiles/' . $newName; 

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
                $dataToUpdate['foto_profil'] = $imgPath; 
                log_message('debug', 'DataToUpdate foto_profil set to: ' . $dataToUpdate['foto_profil']);

                // Hapus foto profil lama jika bukan default dan file-nya ada
                // Path 'uploads/profiles/default_profile.png' digunakan sebagai penanda default
                if ($oldProfilePic && $oldProfilePic !== 'uploads/profiles/default_profile.png' && file_exists(ROOTPATH . 'public/' . $oldProfilePic)) { 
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

                // Path default yang akan digunakan oleh view jika foto_profil kosong
                $defaultImagePathForView = 'uploads/profiles/default_profile.png'; 
                
                $ses_data = [
                    'id'          => $updatedUser['id'],
                    'username'    => $updatedUser['username'],
                    'full_name'   => $updatedUser['full_name'],
                    'email'       => $updatedUser['email'],
                    'status_user' => $updatedUser['status_user'],
                    'foto_profil' => $updatedUser['foto_profil'] ?? $defaultImagePathForView, // Menggunakan path default yang diharapkan view
                    'logged_in'   => TRUE
                ];
                session()->set($ses_data);
                log_message('debug', 'Session updated with new data, profile_pic in session: ' . ($ses_data['foto_profil'] ?? 'N/A'));


                return $this->response->setJSON([
                    'status' => 'success',
                    'message' => 'Profil berhasil diupdate.',
                    'new_profile_pic' => base_url($updatedUser['foto_profil'] ?? $defaultImagePathForView), // Menggunakan path default yang diharapkan view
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

    public function settings()
    {
        return view('admin_settings');
    }

    public function downloadPdf($id = null) // Menggunakan ID dari LokasiModel
    {
        if (!session()->get('logged_in') || session()->get('status_user') !== 'admin') {
            return redirect()->to(base_url('login'))->with('error', 'Akses ditolak. Anda tidak memiliki izin untuk mengunduh laporan ini.');
        }

        if ($id === null) {
            return redirect()->back()->with('error', 'ID data tidak ditemukan.');
        }

        $dataPPKH = $this->lokasiModel->find($id); // Menggunakan lokasiModel

        if (!$dataPPKH) {
            return redirect()->back()->with('error', 'Data PPKH tidak ditemukan.');
        }

        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);

        $dompdf = new Dompdf($options);

        $data = [
            'ppkh' => $dataPPKH,
            'title' => 'Laporan Detail Data PPKH - ' . ($dataPPKH['nama_pemegang'] ?? 'Data'),
        ];

        // Nama view tetap laporan_rehabilitasi sesuai permintaan Anda
        $html = view('pdf/laporan_rehabilitasi', $data);

        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $filename = 'Laporan_PPKH_' . str_replace(' ', '_', ($dataPPKH['nama_pemegang'] ?? 'Data')) . '_' . date('YmdHis') . '.pdf';

        return $this->response->download($filename, $dompdf->output());
    }

   public function generateRekapWithColumns() // TIDAK ADA PARAMETER DI SINI LAGI
    {
        if (!session()->get('logged_in') || session()->get('status_user') !== 'admin') {
            return redirect()->to(base_url('login'))->with('error', 'Akses ditolak. Anda tidak memiliki izin.');
        }

        // Mengambil nilai dari query parameter 'columns'
        $columnsString = $this->request->getGet('columns'); // MENGAMBIL DARI QUERY PARAMETER

        if (empty($columnsString)) {
            return redirect()->back()->with('error', 'Tidak ada kolom yang dipilih untuk diunduh.');
        }

        // explode string menjadi array. Fungsi getGet() sudah otomatis melakukan urldecode
        $selectedDbColumns = explode(',', $columnsString);

        // Ini adalah daftar lengkap kolom yang MUNGKIN ada di database Anda
        // dan sesuai dengan checkbox di modal.
        $allPossibleColumns = [
            'id_rehabilitasi' => 'ID', // Changed from 'id' to 'id_rehabilitasi' based on LokasiModel
            'nama_pemegang' => 'Nama Pemegang',
            'email' => 'Email',
            'alamat_kantor' => 'Alamat Kantor',
            'narahubung' => 'Narahubung',
            'nomor_HP' => 'Nomor HP',
            'jenis_PPKH' => 'Jenis PPKH',
            'luas' => 'Luas',
            'no_SK' => 'No. SK',
            'tanggal_SK' => 'Tanggal SK',
            'lokasi' => 'Lokasi',
            'desa' => 'Desa',
            'kecamatan' => 'Kecamatan',
            'kabupaten' => 'Kabupaten',
            'provinsi' => 'Provinsi',
            'status' => 'Status',
            'catatan' => 'Catatan Admin', // Changed from 'catatan_admin' to 'catatan' based on LokasiModel
            'created_at' => 'Tanggal Pengajuan',
            'updated_at' => 'Diperbarui Pada',
            'file_sk' => 'File SK', // Added based on LokasiModel
            'peta_PPKH' => 'Peta PPKH', // Added based on LokasiModel
            'no_surat_usulan_penlok' => 'No. Surat Usulan Penlok', // Added based on LokasiModel
            'tanggal_surat_usulan_penlok' => 'Tanggal Surat Usulan Penlok', // Added based on LokasiModel
            'file_surat_usulan_penlok' => 'File Surat Usulan Penlok', // Added based on LokasiModel
            'no_sk_penlok' => 'No. SK Penlok', // Added based on LokasiModel
            'tanggal_sk_penlok' => 'Tanggal SK Penlok', // Added based on LokasiModel
            'luas_penlok' => 'Luas Penlok', // Added based on LokasiModel
            'desa_penlok1' => 'Desa Penlok 1', // Added based on LokasiModel
            'kecamatan_penlok1' => 'Kecamatan Penlok 1', // Added based on LokasiModel
            'kabupaten_penlok1' => 'Kabupaten Penlok 1', // Added based on LokasiModel
            'provinsi_penlok1' => 'Provinsi Penlok 1', // Added based on LokasiModel
            'desa_penlok2' => 'Desa Penlok 2', // Added based on LokasiModel
            'kecamatan_penlok2' => 'Kecamatan Penlok 2', // Added based on LokasiModel
            'kabupaten_penlok2' => 'Kabupaten Penlok 2', // Added based on LokasiModel
            'provinsi_penlok2' => 'Provinsi Penlok 2', // Added based on LokasiModel
            'desa_penlok3' => 'Desa Penlok 3', // Added based on LokasiModel
            'kecamatan_penlok3' => 'Kecamatan Penlok 3', // Added based on LokasiModel
            'kabupaten_penlok3' => 'Kabupaten Penlok 3', // Added based on LokasiModel
            'provinsi_penlok3' => 'Provinsi Penlok 3', // Added based on LokasiModel
            'user_id' => 'User ID' // Added based on LokasiModel
        ];

        // Membangun array final kolom yang akan diunduh (hanya yang valid dan diminta)
        $finalColumnsForDownload = [];
        foreach ($selectedDbColumns as $col) {
            $col = trim($col);
            if (array_key_exists($col, $allPossibleColumns)) {
                $finalColumnsForDownload[$col] = $allPossibleColumns[$col]; // keys are DB columns, values are display names
            }
        }

        if (empty($finalColumnsForDownload)) {
            return redirect()->back()->with('error', 'Kolom yang dipilih tidak valid atau tidak dikenali.');
        }

        // Ambil semua data dari lokasiModel
        $dataRekap = $this->lokasiModel->findAll();

        $filename = 'Rekap_PPKH_Custom_Columns_' . date('YmdHis') . '.csv';
        $output = fopen('php://temp', 'w');

        // Header CSV: Hanya kolom yang dipilih dan gunakan nama tampilan
        fputcsv($output, array_values($finalColumnsForDownload));

        // Data CSV: Hanya kolom yang dipilih dan sesuai urutan header
        foreach ($dataRekap as $row) {
            $rowData = [];
            foreach ($finalColumnsForDownload as $db_col => $display_name) {
                // Penanganan khusus untuk kolom jenis_PPKH yang mungkin JSON
                if ($db_col === 'jenis_PPKH' && is_string($row[$db_col] ?? '') && !empty($row[$db_col] ?? '')) {
                    try {
                        $decoded = json_decode($row[$db_col], true);
                        $rowData[] = is_array($decoded) ? implode(', ', array_filter($decoded)) : $decoded;
                    } catch (\Exception $e) {
                        $rowData[] = $row[$db_col]; // Fallback jika decode gagal
                    }
                } else {
                    $rowData[] = $row[$db_col] ?? ''; // Pastikan kolom ada, jika tidak, berikan string kosong
                }
            }
            fputcsv($output, $rowData);
        }

        rewind($output);
        $this->response->setHeader('Content-Type', 'text/csv');
        $this->response->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"');
        $this->response->setBody(stream_get_contents($output));
        fclose($output);

        return $this->response;
    }
   

}