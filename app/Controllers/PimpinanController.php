<?php namespace App\Controllers;

use App\Models\lokasiModel;
use App\Models\UserModel;
use App\Models\PenanamanModel;
use App\Models\Pemeliharaan1Model;
use App\Models\Pemeliharaan2Model;
use App\Models\PenilaianModel;
use App\Models\AcaraBeritaModel;
use CodeIgniter\Controller;
use CodeIgniter\HTTP\ResponseInterface;
use Dompdf\Dompdf;
use Dompdf\Options;


class PimpinanController extends Controller
{
    protected $lokasiModel;
    protected $userModel;
    protected $acaraBeritaModel;
    protected $penanamanModel;
    protected $pemeliharaan1Model;
    protected $pemeliharaan2Model;
    protected $penilaianModel;
    public function __construct()
    {
        helper(['form', 'url', 'session']);
        $this->lokasiModel = new lokasiModel();
        $this->userModel = new UserModel();
         $this->acaraBeritaModel = new AcaraBeritaModel();
         $this->penanamanModel = new PenanamanModel();
         $this->pemeliharaan1Model = new Pemeliharaan1Model();
         $this->pemeliharaan2Model = new Pemeliharaan2Model();
         $this->penilaianModel = new PenilaianModel();

    }

    public function disetujui_pimpinan()
{
    $approvedSubmissionsTahap2 = $this->lokasiModel->where('status', 'Disetujui')->findAll();

    // Tidak perlu gabung data lagi karena data sudah lengkap dari findAll()
    $data['data_lokasi_disetujui'] = $approvedSubmissionsTahap2;

    return view('pimpinan/disetujui_pimpinan', $data);
}


     public function profil_pimpinan()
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

        return view('pimpinan/profil_pimpinan', ['userData' => $userData]);
    }

    public function updateProfilePimpinan()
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
        // Menggunakan jalur upload spesifik untuk profil
        $uploadPathDir = ROOTPATH . 'public/uploads/profiles/';
        if ($img && $img->isValid() && !$img->hasMoved()) {
            log_message('debug', 'Processing image upload: ' . $img->getName());

            $oldProfilePic = $user['foto_profil'] ?? null; 
            log_message('debug', 'Old profile picture path: ' . ($oldProfilePic ?? 'None/Default'));

            $newName = $img->getRandomName();
            $imgPath = 'uploads/profiles/' . $newName; 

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

    public function downloadPdf($id = null) // Menggunakan ID dari lokasiModel
    {
        if (!session()->get('logged_in') || session()->get('status_user') !== 'pimpinan') {
            return redirect()->to(base_url('login'))->with('error', 'Akses ditolak. Anda tidak memiliki izin untuk mengunduh laporan ini.');
        }

        if ($id === null) {
            return redirect()->back()->with('error', 'ID data tidak ditemukan.');
        }

        $dataPPKH = $this->lokasiModel->find($id);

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
        if (!session()->get('logged_in') || session()->get('status_user') !== 'pimpinan') {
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
            'id' => 'ID',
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
            'catatan_admin' => 'Catatan Admin',
            'created_at' => 'Tanggal Pengajuan',
            'updated_at' => 'Diperbarui Pada'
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

        // Ambil semua data (tanpa filter nilai, karena sudah dipindahkan ke pemilihan kolom)
        $dataRekap = $this->lokasiModel->findAll();

        $filename = 'Rekap_PPKH_Custom_Columns_' . date('YmdHis') . '.csv';
        $output = fopen('php://temp', 'w');

        // Header CSV: Hanya kolom yang dipilih dan gunakan nama tampilan
        fputcsv($output, array_values($finalColumnsForDownload));

        // Data CSV: Hanya kolom yang dipilih dan sesuai urutan header
        foreach ($dataRekap as $row) {
            $rowData = [];
            foreach ($finalColumnsForDownload as $db_col => $display_name) {
                $rowData[] = $row[$db_col] ?? ''; // Pastikan kolom ada, jika tidak, berikan string kosong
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
    // Metode untuk menghasilkan rekap data dalam format PDF berdasarkan kolom yang dipilih
    public function generateRekapPdfWithColumns()
    {
        // Periksa apakah pengguna login dan memiliki status 'pimpinan'
        if (!session()->get('logged_in') || session()->get('status_user') !== 'pimpinan') {
            return redirect()->to(base_url('login'))->with('error', 'Akses ditolak. Anda tidak memiliki izin.');
        }

        // Ambil parameter 'columns' dari URL
        $columnsString = $this->request->getGet('columns');

        if (empty($columnsString)) {
            return redirect()->back()->with('error', 'Tidak ada kolom yang dipilih untuk diunduh.');
        }

        $selectedDbColumns = explode(',', $columnsString);

        // Ambil data yang disetujui, sama seperti logika untuk Excel
        $approvedSubmissionsTahap2 = $this->lokasiModel->where('status', 'Disetujui')->findAll();
        $dataForPdf = [];
        // Definisikan pemetaan nama kolom DB ke nama tampilan yang lebih mudah dibaca
        $columnDisplayNames = [
            'id' => 'ID',
            'nama_pemegang' => 'Nama Pemegang',
            'email' => 'Email',
            'alamat_kantor' => 'Alamat Kantor',
            'narahubung' => 'Narahubung',
            'nomor_HP' => 'Nomor HP',
            'jenis_PPKH' => 'Jenis PPKH',
            'luas' => 'Luas (Ha)',
            'no_SK' => 'Nomor SK IPPKH',
            'tanggal_SK' => 'Tanggal SK PPKH',
            'lokasi' => 'Lokasi PPKH',
            'desa' => 'Desa',
            'kecamatan' => 'Kecamatan',
            'kabupaten' => 'Kabupaten',
            'provinsi' => 'Provinsi',
            'status' => 'Status Pengajuan',
            'catatan_admin' => 'Catatan Admin',
            'created_at' => 'Tanggal Pengajuan',
            'updated_at' => 'Diperbarui Pada',
            'file_sk' => 'File SK',
            'peta_PPKH' => 'Peta PPKH'
        ];

        // Iterasi melalui data yang disetujui dan format untuk PDF
        foreach ($approvedSubmissionsTahap2 as $tahap2) {
            $lokasiData = $this->lokasiModel->find($tahap2['submission_id']);
            if ($lokasiData) {
                $combinedData = array_merge($lokasiData, $tahap2);
                $rowData = [];
                foreach ($selectedDbColumns as $col) {
                    $value = $combinedData[$col] ?? '';

                    // Penanganan khusus untuk jalur file atau tanggal
                    if ($col === 'file_sk' || $col === 'peta_PPKH') {
                         if (!empty($value)) {
                            $value = basename($value); // Hanya tampilkan nama file
                         } else {
                            $value = '-';
                         }
                    } elseif ($col === 'tanggal_SK' || $col === 'created_at' || $col === 'updated_at') {
                        $value = !empty($value) && strtotime($value) ? date('d-m-Y', strtotime($value)) : $value;
                    }
                    $rowData[$col] = $value; // Simpan nilai dengan kunci kolom DB
                }
                $dataForPdf[] = $rowData; // Tambahkan baris data ke array untuk PDF
            }
        }

        // Konfigurasi Dompdf
        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);
        $dompdf = new Dompdf($options);

        // Siapkan data untuk dikirim ke view PDF
        $data = [
            'reportTitle' => 'Rekap Data Pengajuan Disetujui',
            'selectedColumns' => $selectedDbColumns,
            'data' => $dataForPdf,
            'columnDisplayNames' => $columnDisplayNames // Kirim pemetaan nama kolom ke view
        ];

        // Muat view HTML yang akan dikonversi menjadi PDF
        $html = view('pdf/rekap_data_pdf', $data);

        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape'); // Atur ukuran kertas dan orientasi
        $dompdf->render(); // Render HTML menjadi PDF

        $canvas = $dompdf->getCanvas();
        $scale_factor = 0.50; // Faktor skala. 1.0 = 100%, 0.8 = 80%
        $canvas->scale($scale_factor, $scale_factor, 0, 0); // Tambahkan 0, 0 sebagai koordinat asal penskalaan
        // Siapkan nama file dan keluarkan PDF ke browser
        $fileName = 'Rekap_Data_Rehabilitasi_Disetujui_' . date('Ymd_His') . '.pdf';
        $dompdf->stream($fileName, ['Attachment' => 0]); // Attachment 0 berarti tampil di browser
        exit();
    }

  public function lokasiPimpinan()
{
    $userId = session()->get('id');
    if (!$userId) {
        return redirect()->to('login')->with('error', 'Anda harus login.');
    }

    $userRole = session()->get('status_user');

    if ($userRole === 'admin' || $userRole === 'pimpinan') {
        $data['data_lokasi'] = $this->lokasiModel->findAll(); // Tampilkan SEMUA data
    } else if ($userRole === 'user') {
        $data['data_lokasi'] = $this->lokasiModel->where('user_id', $userId)->findAll();
    }
    
    $data['currentPage'] = 'lokasi';
    return view('pimpinan/lokasipimpinan', $data);
}
public function simpanDataPimpinan()
    {
        $userId = session()->get('id');
        if (!$userId) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'User belum login.']);
        }

        $post = $this->request->getPost();
        $data = [
            'email' => $post['email'] ?? null,
            'nama_pemegang' => $post['nama_pemegang'] ?? null,
            'alamat_kantor' => $post['alamat_kantor'] ?? null,
            'narahubung' => $post['narahubung'] ?? null,
            'nomor_HP' => $post['nomor_HP'] ?? null,
            'luas' => $post['luas'] ?? null,
            'no_SK' => $post['no_SK'] ?? null,
            'tanggal_SK' => $post['tanggal_SK'] ?? null,
            'lokasi' => $post['lokasi'] ?? null,
            'desa' => $post['desa'] ?? null,
            'kecamatan' => $post['kecamatan'] ?? null,
            'kabupaten' => $post['kabupaten'] ?? null,
            'provinsi' => $post['provinsi'] ?? null,
            'no_surat_usulan_penlok' => $post['no_surat_usulan_penlok'] ?? null,
            'tanggal_surat_usulan_penlok' => $post['tanggal_surat_usulan_penlok'] ?? null,
            'luas_penlok' => $post['luas_penlok'] ?? null,
            'desa_penlok1' => $post['desa_penlok1'] ?? null,
            'kecamatan_penlok1' => $post['kecamatan_penlok1'] ?? null,
            'kabupaten_penlok1' => $post['kabupaten_penlok1'] ?? null,
            'provinsi_penlok1' => $post['provinsi_penlok1'] ?? null,
            'desa_penlok2' => $post['desa_penlok2'] ?? null,
            'kecamatan_penlok2' => $post['kecamatan_penlok2'] ?? null,
            'kabupaten_penlok2' => $post['kabupaten_penlok2'] ?? null,
            'provinsi_penlok2' => $post['provinsi_penlok2'] ?? null,
            'desa_penlok3' => $post['desa_penlok3'] ?? null,
            'kecamatan_penlok3' => $post['kecamatan_penlok3'] ?? null,
            'kabupaten_penlok3' => $post['kabupaten_penlok3'] ?? null,
            'provinsi_penlok3' => $post['provinsi_penlok3'] ?? null,
            'user_id' => $userId,
            
            // Mengambil data dari form pimpinan
            'status' => $post['status'] ?? 'disetujui', // Ambil status dari form, default 'diproses'
            'catatan' => $post['catatan'] ?? null,      // Ambil catatan dari form
            'no_sk_penlok' => $post['no_sk_penlok'] ?? null,
            'tanggal_sk_penlok' => $post['tanggal_sk_penlok'] ?? null,
        ];

        $data['jenis_PPKH'] = isset($post['jenis_PPKH']) ? json_encode($post['jenis_PPKH']) : json_encode([]);

        // Menambahkan 'file_sk_penlok' ke dalam daftar file yang akan diunggah
        $fileFields = ['file_sk', 'peta_PPKH', 'file_surat_usulan_penlok', 'file_sk_penlok'];
        
        foreach ($fileFields as $field) {
            $file = $this->request->getFile($field);
            if ($file && $file->isValid() && !$file->hasMoved()) {
                $name = $file->getRandomName();
                $file->move(ROOTPATH . 'public/uploads/', $name);
                $data[$field] = $name;
            } else {
                $data[$field] = ''; // Atur ke string kosong jika tidak ada file yang diunggah
            }
        }

        if ($this->lokasiModel->save($data)) {
            $newData = $this->lokasiModel->find($this->lokasiModel->getInsertID());
            // Decode jenis_PPKH untuk respons yang konsisten
            $newData['jenis_PPKH'] = json_decode($newData['jenis_PPKH'], true) ?? [];
            return $this->response->setJSON(['status' => 'success', 'message' => 'Data berhasil disimpan', 'data' => $newData]);
        }
        
        return $this->response->setJSON(['status' => 'error', 'message' => 'Gagal menyimpan data.']);
    }
    public function updateDataPimpinan($id)
    {
        $userId = session()->get('id');
        if (!$userId) return $this->response->setJSON(['status' => 'error', 'message' => 'User belum login.']);

        $existing = $this->lokasiModel->find($id);
        if (!$existing) return $this->response->setJSON(['status' => 'error', 'message' => 'Data tidak ditemukan.']);

        // Check if the user is authorized to edit this data (if not admin, must be their own data)
        if (session()->get('role') !== 'admin' && $existing['user_id'] !== $userId) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Anda tidak memiliki izin untuk mengubah data ini.']);
        }

        // If data is 'disetujui' and user is not admin, prevent editing
        if ($existing['status'] === 'disetujui' && session()->get('role') !== 'admin') {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Data yang sudah disetujui tidak dapat diedit.']);
        }

        $post = $this->request->getPost();
        $data = [
            'email' => $post['email'] ?? null,
            'nama_pemegang' => $post['nama_pemegang'] ?? null,
            'alamat_kantor' => $post['alamat_kantor'] ?? null,
            'narahubung' => $post['narahubung'] ?? null,
            'nomor_HP' => $post['nomor_HP'] ?? null,
            'luas' => $post['luas'] ?? null,
            'no_SK' => $post['no_SK'] ?? null,
            'tanggal_SK' => $post['tanggal_SK'] ?? null,
            'lokasi' => $post['lokasi'] ?? null,
            'desa' => $post['desa'] ?? null,
            'kecamatan' => $post['kecamatan'] ?? null,
            'kabupaten' => $post['kabupaten'] ?? null,
            'provinsi' => $post['provinsi'] ?? null,
            'no_surat_usulan_penlok' => $post['no_surat_usulan_penlok'] ?? null,
            'tanggal_surat_usulan_penlok' => $post['tanggal_surat_usulan_penlok'] ?? null,
            'luas_penlok' => $post['luas_penlok'] ?? null,
            'desa_penlok1' => $post['desa_penlok1'] ?? null,
            'kecamatan_penlok1' => $post['kecamatan_penlok1'] ?? null,
            'kabupaten_penlok1' => $post['kabupaten_penlok1'] ?? null,
            'provinsi_penlok1' => $post['provinsi_penlok1'] ?? null,
            'desa_penlok2' => $post['desa_penlok2'] ?? null,
            'kecamatan_penlok2' => $post['kecamatan_penlok2'] ?? null,
            'kabupaten_penlok2' => $post['kabupaten_penlok2'] ?? null,
            'provinsi_penlok2' => $post['provinsi_penlok2'] ?? null,
            'desa_penlok3' => $post['desa_penlok3'] ?? null,
            'kecamatan_penlok3' => $post['kecamatan_penlok3'] ?? null,
            'kabupaten_penlok3' => $post['kabupaten_penlok3'] ?? null,
            'provinsi_penlok3' => $post['provinsi_penlok3'] ?? null,
        ];

        $data['jenis_PPKH'] = isset($post['jenis_PPKH']) ? json_encode($post['jenis_PPKH']) : json_encode([]);

        // Handle admin-specific updates (status, catatan, SK Penlok details)
        if (session()->get('role') == 'admin') {
            $data['status'] = $post['status'] ?? $existing['status'];
            $data['catatan'] = $post['catatan'] ?? null;

            if ($data['status'] === 'disetujui') {
                $data['no_sk_penlok'] = $post['no_sk_penlok'] ?? null;
                $data['tanggal_sk_penlok'] = $post['tanggal_sk_penlok'] ?? null;
            } else {
                // Clear SK Penlok details if not approved
                $data['no_sk_penlok'] = null;
                $data['tanggal_sk_penlok'] = null;
                // If status is 'ditolak', clear file_sk_penlok
                if ($data['status'] === 'ditolak') {
                    $data['file_sk_penlok'] = null;
                    if (!empty($existing['file_sk_penlok']) && file_exists(ROOTPATH . 'public/uploads/' . $existing['file_sk_penlok'])) { // Jalur umum
                        unlink(ROOTPATH . 'public/uploads/' . $existing['file_sk_penlok']); // Jalur umum
                    }
                }
            }

            // Handle file_sk_penlok upload for admin
            $fileSKPenlok = $this->request->getFile('file_sk_penlok');
            if ($fileSKPenlok && $fileSKPenlok->isValid() && !$fileSKPenlok->hasMoved()) {
                if (!empty($existing['file_sk_penlok']) && file_exists(ROOTPATH . 'public/uploads/' . $existing['file_sk_penlok'])) { // Jalur umum
                    unlink(ROOTPATH . 'public/uploads/' . $existing['file_sk_penlok']); // Jalur umum
                }
                $newNameSKPenlok = $fileSKPenlok->getRandomName(); // Generate new name
                $fileSKPenlok->move(ROOTPATH . 'public/uploads/', $newNameSKPenlok); // Jalur umum
                $data['file_sk_penlok'] = $newNameSKPenlok;
            } else {
                // Keep existing file if new one not uploaded, unless status is 'ditolak'
                if (!isset($data['file_sk_penlok'])) { 
                    $data['file_sk_penlok'] = $existing['file_sk_penlok'] ?? '';
                }
            }
        } else {
            // If user is revising after rejection, set status to 'diproses'
            if ($existing['status'] === 'ditolak') {
                $data['status'] = 'diproses';
                $data['catatan'] = null; // Clear previous admin notes
            } else {
                // For other user edits, keep the current status (should be 'diproses' or 'pending')
                $data['status'] = $existing['status'];
            }
            // Ensure admin-only fields are not touched by regular users
            unset($data['no_sk_penlok']);
            unset($data['tanggal_sk_penlok']);
            // Remove file_sk_penlok from data if not admin to prevent accidental overwrites
            $file_sk_penlok_field_name = 'file_sk_penlok';
            if (isset($_FILES[$file_sk_penlok_field_name])) {
                $file = $this->request->getFile($file_sk_penlok_field_name);
                if ($file && $file->isValid() && !$file->hasMoved()) {
                    // Ini seharusnya tidak terjadi jika input form disembunyikan dengan benar
                    // Untuk saat ini, tidak izinkan pengguna mengunggah file_sk_penlok.
                }
                // Selalu hapus data file_sk_penlok jika bukan konteks admin untuk mencegah penyimpanan
                unset($data['file_sk_penlok']); 
            }
        }


        // Handle other file uploads (file_sk, peta_PPKH, file_surat_usulan_penlok)
        // Menggunakan jalur upload umum: ROOTPATH . 'public/uploads/'
        foreach (['file_sk', 'peta_PPKH', 'file_surat_usulan_penlok'] as $field) {
            $file = $this->request->getFile($field);
            if ($file && $file->isValid() && !$file->hasMoved()) {
                if (!empty($existing[$field]) && file_exists(ROOTPATH . 'public/uploads/' . $existing[$field])) { // Jalur umum
                    unlink(ROOTPATH . 'public/uploads/' . $existing[$field]); // Jalur umum
                }
                $name = $file->getRandomName();
                $file->move(ROOTPATH . 'public/uploads/', $name); // Jalur umum
                $data[$field] = $name;
            } else {
                $data[$field] = $existing[$field] ?? '';
            }
        }

        if ($this->lokasiModel->update($id, $data)) {
            $updatedData = $this->lokasiModel->find($id); // Fetch updated data
            // Decode jenis_PPKH for consistent response with getlokasiData
            $updatedData['jenis_PPKH'] = json_decode($updatedData['jenis_PPKH'], true) ?? [];
            return $this->response->setJSON(['status' => 'success', 'message' => 'Data berhasil diperbarui', 'data' => $updatedData]);
        }
        return $this->response->setJSON(['status' => 'error', 'message' => 'Gagal memperbarui data.']);
    }

public function getlokasiDataPimpinan($id)
{
    // Cek apakah pengguna sudah login
    if (!session()->get('logged_in')) {
        return $this->response->setStatusCode(401)->setJSON(['error' => 'Unauthorized']);
    }

    // Ambil status pengguna dari sesi
    $status_user = session()->get('status_user');
    $userId = session()->get('id');

    // Cek apakah peran pengguna adalah 'pimpinan'. Jika tidak, tolak akses.
    if ($status_user !== 'pimpinan') {
        return $this->response->setStatusCode(403)->setJSON(['error' => 'Anda tidak memiliki akses untuk melihat data ini.']);
    }

    // Ambil data lokasi dari model
    $data = $this->lokasiModel->find($id);

    // Cek apakah data ditemukan
    if (!$data) {
        return $this->response->setStatusCode(404)->setJSON(['error' => 'Data tidak ditemukan.']);
    }

    // Proses data 'jenis_PPKH' agar sesuai dengan format yang diinginkan
    if (isset($data['jenis_PPKH']) && is_string($data['jenis_PPKH'])) {
        try {
            $decodedJenisPPKH = json_decode($data['jenis_PPKH'], true);
            if (is_array($decodedJenisPPKH)) {
                $data['jenis_PPKH'] = implode(', ', array_filter($decodedJenisPPKH));
            } else {
                $data['jenis_PPKH'] = '-';
            }
        } catch (\Exception $e) {
            log_message('error', 'Error decoding jenis_PPKH: ' . $e->getMessage());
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


  public function acaraBeritaPimpinan(): string
{
    // Mengambil semua id_rehabilitasi yang sudah ada di tabel acara_berita
    $submittedRehabIds = $this->acaraBeritaModel
        ->select('id_rehabilitasi')
        ->findAll();
        
    $submittedIds = array_column($submittedRehabIds, 'id_rehabilitasi');

    // Mengambil daftar lokasi yang sudah disetujui
    $builder = $this->lokasiModel->where('status', 'disetujui');
    
    // PERBAIKAN: Tambahkan kondisi ini untuk menghindari WHERE NOT IN ()
    if (!empty($submittedIds)) {
        $builder->whereNotIn('id_rehabilitasi', $submittedIds);
    }
    
    // Jalankan kueri dan ambil hasilnya
    $lokasiList = $builder->findAll();
    
    // Panggil fungsi getAcaraWithLokasi() dengan parameter untuk pimpinan
    $dataAcara = $this->acaraBeritaModel->getAcaraWithLokasi(null, true);

    return view('pimpinan/acarapimpinan', [
        'dataAcara' => $dataAcara,
        'lokasiList' => $lokasiList // Kirim data lokasi yang sudah difilter ke view
    ]);
}
    // Metode ini akan mengembalikan data dalam format JSON
    public function getDetailAcara($id): ResponseInterface
    {
        $data = $this->acaraBeritaModel->getAcaraWithLokasiById($id);

        if ($data) {
            return $this->response->setJSON(['status' => 'success', 'data' => $data]);
        } else {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Data tidak ditemukan']);
        }
    }

    // Metode ini akan mengembalikan HTML untuk preview
    public function previewAcaraBerita(int $id): string
    {
        $dataAcara = $this->acaraBeritaModel->getAcaraWithLokasiById($id);

        if (!$dataAcara) {
            return '<p class="text-danger">Data tidak ditemukan.</p>';
        }

        $htmlContent = '';
        $htmlContent .= '<div class="preview-field"><span class="preview-field-label">ID Acara:</span> <span class="preview-field-value">' . esc($dataAcara['id_acara']) . '</span></div>';
        $htmlContent .= '<div class="preview-field"><span class="preview-field-label">ID Rehabilitasi:</span> <span class="preview-field-value">' . esc($dataAcara['id_rehabilitasi']) . '</span></div>';
        $htmlContent .= '<div class="preview-field"><span class="preview-field-label">Nama Pemegang:</span> <span class="preview-field-value">' . esc($dataAcara['nama_pemegang'] ?? '-') . '</span></div>';
        $htmlContent .= '<div class="preview-field"><span class="preview-field-label">Nomor Surat Permohonan:</span> <span class="preview-field-value">' . esc($dataAcara['nomor_surat_permohonan']) . '</span></div>';
        $htmlContent .= '<div class="preview-field"><span class="preview-field-label">Tanggal Surat Permohonan:</span> <span class="preview-field-value">' . esc($dataAcara['tanggal_surat_permohonan']) . '</span></div>';
        $htmlContent .= '<div class="preview-field"><span class="preview-field-label">File Surat Permohonan:</span> <span class="preview-field-value">' . (empty($dataAcara['file_surat_permohonan']) ? '-' : '<a href="/uploads/' . esc($dataAcara['file_surat_permohonan']) . '" target="_blank">' . esc($dataAcara['file_surat_permohonan']) . '</a>') . '</span></div>';
        $htmlContent .= '<div class="preview-field"><span class="preview-field-label">Nomor Berita Acara:</span> <span class="preview-field-value">' . esc($dataAcara['nomor_berita_acara']) . '</span></div>';
        $htmlContent .= '<div class="preview-field"><span class="preview-field-label">Tanggal Berita Acara:</span> <span class="preview-field-value">' . esc($dataAcara['tanggal_berita_acara']) . '</span></div>';
        $htmlContent .= '<div class="preview-field"><span class="preview-field-label">File Berita Acara:</span> <span class="preview-field-value">' . (empty($dataAcara['file_berita_acara']) ? '-' : '<a href="/uploads/' . esc($dataAcara['file_berita_acara']) . '" target="_blank">' . esc($dataAcara['file_berita_acara']) . '</a>') . '</span></div>';
        $htmlContent .= '<div class="preview-field"><span class="preview-field-label">Tahun Pengesahan:</span> <span class="preview-field-value">' . esc($dataAcara['tahun_pengesahan']) . '</span></div>';
        $htmlContent .= '<div class="preview-field"><span class="preview-field-label">File Rancangan Kegiatan:</span> <span class="preview-field-value">' . (empty($dataAcara['file_rancangan_kegiatan']) ? '-' : '<a href="/uploads/' . esc($dataAcara['file_rancangan_kegiatan']) . '" target="_blank">' . esc($dataAcara['file_rancangan_kegiatan']) . '</a>') . '</span></div>';
        $htmlContent .= '<div class="preview-field"><span class="preview-field-label">File Peta:</span> <span class="preview-field-value">' . (empty($dataAcara['file_peta']) ? '-' : '<a href="/uploads/' . esc($dataAcara['file_peta']) . '" target="_blank">' . esc($dataAcara['file_peta']) . '</a>') . '</span></div>';
        $htmlContent .= '<div class="preview-field"><span class="preview-field-label">Status:</span> <span class="preview-field-value">' . ucfirst(esc($dataAcara['status'])) . '</span></div>';
        $htmlContent .= '<div class="preview-field"><span class="preview-field-label">Catatan:</span> <span class="preview-field-value">' . esc($dataAcara['catatan'] ?? '-') . '</span></div>';

        return $htmlContent;
    }

    public function getAllAcaraBerita()
    {
        if (!session()->get('logged_in')) {
            return $this->response->setStatusCode(401)->setJSON(['error' => 'Unauthorized']);
        }

        $role = session()->get('role');
        $userId = session()->get('id');

        $isAdmin = ($role === 'pimpinan' || $role === 'admin');
        $dataAcaraBerita = $this->acaraBeritaModel->getAcaraWithLokasi($userId, $isAdmin);

        if ($dataAcaraBerita) {
            return $this->response->setJSON($dataAcaraBerita);
        } else {
            return $this->response->setJSON([]);
        }
    }

    public function getAcaraBerita($id_acara)
    {
        if (!session()->get('logged_in')) {
            return $this->response->setStatusCode(401)->setJSON(['error' => 'Unauthorized']);
        }
        
        $data = $this->acaraBeritaModel->getAcaraWithLokasiById($id_acara); 
        
        if (!$data) {
            return $this->response->setStatusCode(404)->setJSON(['error' => 'Data berita acara tidak ditemukan.']);
        }

        $userId = session()->get('id');
        $role = session()->get('role');

        if ($role === 'user' && $data['user_id'] !== $userId) {
            return $this->response->setStatusCode(403)->setJSON(['error' => 'Anda tidak memiliki akses untuk melihat data ini.']);
        }

        return $this->response->setJSON($data);
    }

    public function simpanDataAcara()
    {
        $userId = session()->get('id');
        if (!$userId) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'User belum login.']);
        }

        $post = $this->request->getPost();
        
        $status = session()->get('role') === 'pimpinan' ? 'lengkap' : 'diproses';

        $data = [
            'id_rehabilitasi' => $post['id_rehabilitasi'] ?? null,
            'nomor_surat_permohonan' => $post['nomor_surat_permohonan'] ?? null,
            'tanggal_surat_permohonan' => $post['tanggal_surat_permohonan'] ?? null,
            'nomor_berita_acara' => $post['nomor_berita_acara'] ?? null,
            'tanggal_berita_acara' => $post['tanggal_berita_acara'] ?? null,
            'tahun_pengesahan' => $post['tahun_pengesahan'] ?? null,
            'user_id' => $userId,
            'status' => 'lengkap',
            'catatan' => null,
        ];
        
        $fileFields = [
            'file_surat_permohonan',
            'file_berita_acara',
            'file_rancangan_kegiatan',
            'file_peta'
        ];

        // Menggunakan jalur upload umum: ROOTPATH . 'public/uploads/'
        foreach ($fileFields as $field) {
            $file = $this->request->getFile($field);
            if ($file && $file->isValid() && !$file->hasMoved()) {
                $newName = $file->getRandomName();
                $file->move(ROOTPATH . 'public/uploads/', $newName); // Jalur upload umum
                $data[$field] = $newName;
            } elseif (isset($post['current_' . $field])) {
                $data[$field] = $post['current_' . $field];
            } else {
                $data[$field] = '';
            }
        }
        
        if (isset($post['id_acara']) && !empty($post['id_acara'])) {
            $idAcara = $post['id_acara'];
            $oldData = $this->acaraBeritaModel->find($idAcara);
            if ($oldData) {
                foreach ($fileFields as $field) {
                    // Hapus file lama hanya jika ada file baru diupload dan path file lama tidak kosong
                    if (isset($data[$field]) && !empty($data[$field]) && $data[$field] !== $oldData[$field] && !empty($oldData[$field]) && file_exists(ROOTPATH . 'public/uploads/' . $oldData[$field])) { // Jalur umum
                        unlink(ROOTPATH . 'public/uploads/' . $oldData[$field]); // Jalur umum
                    }
                }
            }

            if ($this->acaraBeritaModel->update($idAcara, $data)) {
                return $this->response->setJSON(['status' => 'success', 'message' => 'Data berhasil diperbarui.']);
            }
        } else {
            if ($this->acaraBeritaModel->save($data)) {
                return $this->response->setJSON(['status' => 'success', 'message' => 'Data berhasil disimpan.']);
            }
        }

        return $this->response->setJSON(['status' => 'error', 'message' => 'Gagal menyimpan data.']);
    }

    public function getAcaraDataForVerificationPimpinan(int $id): ResponseInterface
    {
        if (!in_array(session()->get('role'), ['admin', 'pimpinan'])) {
            return $this->response->setJSON(['status_user' => 'error', 'message' => 'Akses ditolak.'], 403);
        }

        $dataAcara = $this->acaraBeritaModel->getAcaraWithLokasiById($id);

        if ($dataAcara) {
            return $this->response->setJSON([
                'status' => 'success',
                'data' => $dataAcara
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Data acara tidak ditemukan.'
            ], 404);
        }
    }

    public function verifikasi(): ResponseInterface
    {
        $input = $this->request->getPost();
        $id_acara = $input['id_acara'] ?? null;
        $status = $input['status'] ?? null;
        $catatan = $input['catatan'] ?? null;

        // Cek jika ID Acara tidak ada
        if (!$id_acara) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'ID Acara tidak valid.'
            ], 400);
        }

        // Aturan validasi
        $validationRules = [
            'status' => 'required|in_list[lengkap,belum lengkap]', 
            'catatan' => 'permit_empty|string|max_length[500]'
        ];

        if ($status === 'belum lengkap') { 
            $validationRules['catatan'] = 'required|string|max_length[500]';
        }

        if (!$this->validate($validationRules)) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Data verifikasi tidak valid.',
                'errors' => $this->validator->getErrors()
            ], 400);
        }

        $updateData = [
            'status' => $status,
            'catatan_pimpinan' => $catatan,
            'updated_at' => date('Y-m-d H:i:s')
        ];

        try {
            // Lakukan update di database
            $this->acaraBeritaModel->update($id_acara, $updateData);
            
            // Cek apakah ada baris yang benar-benar terpengaruh
            if ($this->acaraBeritaModel->db->affectedRows() > 0) {
                return $this->response->setJSON([
                    'status_user' => 'success',
                    'message' => 'Verifikasi Berita Acara berhasil disimpan.'
                ]);
            } else {
                // Perbaikan: Ubah pesan ini untuk memberitahu jika tidak ada perubahan
                return $this->response->setJSON([
                    'status_user' => 'success',
                    'message' => 'Verifikasi berhasil, tetapi tidak ada perubahan yang dibuat.'
                ]);
            }

        } catch (\Exception $e) {
            log_message('error', 'Error saat verifikasi acara: ' . $e->getMessage());
            return $this->response->setJSON([
                'status_user' => 'error',
                'message' => 'Terjadi kesalahan server saat menyimpan verifikasi.'
            ], 500);
        }
    }

   public function penanaman_pimpinan(): string
{
    // Mengambil semua id_rehabilitasi yang sudah ada di tabel penanaman
    $submittedRehabIds = $this->penanamanModel
        ->select('id_rehabilitasi')
        ->findAll();
        
    $submittedIds = array_column($submittedRehabIds, 'id_rehabilitasi');

    // Mengambil id_rehabilitasi dari tabel acara yang statusnya 'lengkap'
    $completedAcaraIds = $this->acaraBeritaModel
        ->select('id_rehabilitasi')
        ->where('status', 'lengkap')
        ->findAll();
    $completedRehabIds = array_column($completedAcaraIds, 'id_rehabilitasi');

    // Mengambil daftar lokasi yang sesuai dengan acara yang sudah 'lengkap'
    // DAN belum ada di tabel penanaman
    $builder = $this->lokasiModel;

    // PERBAIKAN: Cek jika $completedRehabIds tidak kosong
    if (!empty($completedRehabIds)) {
        $builder->whereIn('id_rehabilitasi', $completedRehabIds);
    }
    
    // PERBAIKAN: Cek jika $submittedIds tidak kosong
    if (!empty($submittedIds)) {
        $builder->whereNotIn('id_rehabilitasi', $submittedIds);
    }
    
    $lokasiApprovedList = $builder->where('status','disetujui')->findAll(); // Menambahkan kondisi status disetujui

    // ... kode untuk mengambil data penanaman
    
    $dataPenanaman = $this->penanamanModel
        ->select('penanaman.*, lokasi.nama_pemegang')
        ->join('lokasi', 'lokasi.id_rehabilitasi = penanaman.id_rehabilitasi', 'left')
        ->whereIn('penanaman.status', ['diproses', 'lengkap'])
        ->findAll();

    // Kemudian, pastikan variabel ini dikirimkan ke view
    return view('pimpinan/penanamanpimpinan', [
        'dataPenanaman' => $dataPenanaman,
        'lokasiApprovedList' => $lokasiApprovedList
    ]);
}

    /**
 * Fungsi untuk mengambil data penanaman untuk pimpinan
 */
public function getAllPenanamanPimpinan()
{
    if (!session()->get('logged_in')) {
        return $this->response->setStatusCode(401)->setJSON(['error' => 'Unauthorized']);
    }

    // Panggil fungsi model dengan parameter 'true'
    // untuk memastikan hanya data pimpinan yang diambil
    $dataPenanaman = $this->penanamanModel->getPenanamanWithLokasiAndStatus(true);

    if ($dataPenanaman) {
        return $this->response->setJSON($dataPenanaman);
    } else {
        return $this->response->setJSON([]);
    }
}
    
    /**
     * Fungsi untuk menyimpan data penanaman baru atau yang diedit.
     * Logika untuk pimpinan.
     */
   public function simpanDataPenanaman()
{
     $userId = session()->get('id');
        if (!$userId) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'User belum login.']);
        }

        $post = $this->request->getPost();
        
        $status = session()->get('role') === 'pimpinan' ? 'lengkap' : 'diproses';
    
        $idPenanaman = $this->request->getPost('id_penanaman');
    $rules = [
        'id_rehabilitasi' => 'permit_empty',
        'thn_tanam_blok1' => 'permit_empty',
        'luas_tanam_ha_blok1' => 'permit_empty',
        'desa_blok1' => 'permit_empty',
        'kecamatan_blok1' => 'permit_empty',
        'kabupaten_blok1' => 'permit_empty',
        'provinsi_blok1' => 'permit_empty',
        'fungsi_kh_blok1' => 'permit_empty',
        'nama_kh_blok1' => 'permit_empty',
        'mon_freq_thn_blok1' => 'permit_empty',
        'no_surat_mohon_po_blok1' => 'permit_empty',
        'tgl_surat_mohon_po_blok1' => 'permit_empty',
        'no_ba_mon_po_blok1' => 'permit_empty',
        'tgl_ba_mon_po_blok1' => 'permit_empty',
        'thn_tanam_blok2' => 'permit_empty',
        'luas_tanam_ha_blok2' => 'permit_empty',
        'desa_blok2' => 'permit_empty',
        'kecamatan_blok2' => 'permit_empty',
        'kabupaten_blok2' => 'permit_empty',
        'provinsi_blok2' => 'permit_empty',
        'fungsi_kh_blok2' => 'permit_empty',
        'nama_kh_blok2' => 'permit_empty',
        'mon_freq_thn_blok2' => 'permit_empty',
        'no_surat_mohon_po_blok2' => 'permit_empty',
        'tgl_surat_mohon_po_blok2' => 'permit_empty',
        'no_ba_mon_po_blok2' => 'permit_empty',
        'tgl_ba_mon_po_blok2' => 'permit_empty',
        'thn_tanam_blok3' => 'permit_empty',
        'luas_tanam_ha_blok3' => 'permit_empty',
        'desa_blok3' => 'permit_empty',
        'kecamatan_blok3' => 'permit_empty',
        'kabupaten_blok3' => 'permit_empty',
        'provinsi_blok3' => 'permit_empty',
        'fungsi_kh_blok3' => 'permit_empty',
        'nama_kh_blok3' => 'permit_empty',
        'mon_freq_thn_blok3' => 'permit_empty',
        'no_surat_mohon_po_blok3' => 'permit_empty',
        'tgl_surat_mohon_po_blok3' => 'permit_empty',
        'no_ba_mon_po_blok3' => 'permit_empty',
        'tgl_ba_mon_po_blok3' => 'permit_empty',
        'user_id' => 'permit_empty',
        'status' => 'lengkap',
    ];
        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Validasi gagal: ' . json_encode($this->validator->getErrors())
            ])->setStatusCode(400);
        }
    
        $data = $this->request->getPost();
        
        // Mengelola upload file untuk Blok 1
        $fileSurat1 = $this->request->getFile('file_surat_mohon_po_blok1');
        if ($fileSurat1 && $fileSurat1->isValid() && !$fileSurat1->hasMoved()) {
            $newName = $fileSurat1->getRandomName();
            // Jalur upload spesifik penanaman
            $fileSurat1->move(ROOTPATH . 'public/uploads/', $newName); // Menambahkan trailing slash
            $data['file_surat_mohon_po_blok1'] = $newName;
        }

        $fileBa1 = $this->request->getFile('file_ba_mon_po_blok1');
        if ($fileBa1 && $fileBa1->isValid() && !$fileBa1->hasMoved()) {
            $newName = $fileBa1->getRandomName();
            // Jalur upload spesifik penanaman
            $fileBa1->move(ROOTPATH . 'public/uploads/', $newName); // Menambahkan trailing slash
            $data['file_ba_mon_po_blok1'] = $newName;
        }

        // Mengelola upload file untuk Blok 2
        $fileSurat2 = $this->request->getFile('file_surat_mohon_po_blok2');
        if ($fileSurat2 && $fileSurat2->isValid() && !$fileSurat2->hasMoved()) {
            $newName = $fileSurat2->getRandomName();
            // Jalur upload spesifik penanaman
            $fileSurat2->move(ROOTPATH . 'public/uploads/', $newName); // Menambahkan trailing slash
            $data['file_surat_mohon_po_blok2'] = $newName;
        }

        $fileBa2 = $this->request->getFile('file_ba_mon_po_blok2');
        if ($fileBa2 && $fileBa2->isValid() && !$fileBa2->hasMoved()) {
            $newName = $fileBa2->getRandomName();
            // Jalur upload spesifik penanaman
            $fileBa2->move(ROOTPATH . 'public/uploads/', $newName); // Menambahkan trailing slash
            $data['file_ba_mon_po_blok2'] = $newName;
        }

        // Mengelola upload file untuk Blok 3
        $fileSurat3 = $this->request->getFile('file_surat_mohon_po_blok3');
        if ($fileSurat3 && $fileSurat3->isValid() && !$fileSurat3->hasMoved()) {
            $newName = $fileSurat3->getRandomName();
            // Jalur upload spesifik penanaman
            $fileSurat3->move(ROOTPATH . 'public/uploads/penanaman/', $newName); // Menambahkan trailing slash
            $data['file_surat_mohon_po_blok3'] = $newName;
        }

        $fileBa3 = $this->request->getFile('file_ba_mon_po_blok3');
        if ($fileBa3 && $fileBa3->isValid() && !$fileBa3->hasMoved()) {
            $newName = $fileBa3->getRandomName();
            // Jalur upload spesifik penanaman
            $fileBa3->move(ROOTPATH . 'public/uploads/penanaman/', $newName); // Menambahkan trailing slash
            $data['file_ba_mon_po_blok3'] = $newName;
        }
    
        if (empty($idPenanaman)) {
            // Tambah data baru
            $data['user_id'] = session()->get('id');
            if ($this->penanamanModel->insert($data)) {
                return $this->response->setJSON(['status' => 'success', 'message' => 'Data penanaman berhasil ditambahkan.']);
            } else {
                return $this->response->setJSON(['status' => 'error', 'message' => 'Gagal menambahkan data penanaman.']);
            }
        } else {
            // Edit data
            if ($this->penanamanModel->update($idPenanaman, $data)) {
                return $this->response->setJSON(['status' => 'success', 'message' => 'Data penanaman berhasil diperbarui.']);
            } else {
                return $this->response->setJSON(['status' => 'error', 'message' => 'Gagal memperbarui data penanaman.']);
            }
        }
    }

    /**
     * Fungsi untuk verifikasi data penanaman oleh pimpinan.
     */
   public function verifikasiPenanaman()
{
    $input = $this->request->getPost();
    $id_penanaman = $input['id_penanaman'] ?? null;
    $status = $input['status'] ?? null;
    $catatan = $input['catatan'] ?? null;

    if (!$id_penanaman) {
        return $this->response->setJSON(['status' => 'error', 'message' => 'ID Penanaman tidak valid.'], 400);
    }
    
    // PERBAIKAN: Ambil data saat ini untuk memeriksa status
    $existingData = $this->penanamanModel->find($id_penanaman);
    if (!$existingData) {
        return $this->response->setJSON(['status' => 'error', 'message' => 'Data penanaman tidak ditemukan.'], 404);
    }

    if ($existingData['status'] === 'belum lengkap') {
        return $this->response->setJSON(['status' => 'error', 'message' => 'Data sudah ditandai "belum lengkap" oleh admin. Verifikasi pimpinan dibatalkan.'], 409);
    }

    $validationRules = [
        'status' => 'required|in_list[lengkap,belum lengkap]', 
        'catatan' => 'permit_empty|string|max_length[500]'
    ];
    if ($status === 'belum lengkap') { 
        $validationRules['catatan'] = 'required|string|max_length[500]';
    }
    if (!$this->validate($validationRules)) {
        return $this->response->setJSON(['status' => 'error', 'message' => 'Data verifikasi tidak valid.', 'errors' => $this->validator->getErrors()], 400);
    }

    $updateData = [
        'status' => $status,
        'catatan_pimpinan' => $catatan,
        'updated_at' => date('Y-m-d H:i:s')
    ];

    try {
        $this->penanamanModel->update($id_penanaman, $updateData);
        
        if ($this->penanamanModel->db->affectedRows() > 0) {
            return $this->response->setJSON(['status' => 'success', 'message' => 'Verifikasi Penanaman berhasil disimpan.']);
        } else {
            return $this->response->setJSON(['status' => 'success', 'message' => 'Verifikasi berhasil, tetapi tidak ada perubahan yang dibuat.']);
        }
    } catch (\Exception $e) {
        return $this->response->setJSON(['status' => 'error', 'message' => 'Terjadi kesalahan server saat menyimpan verifikasi.'], 500);
    }
}

    /**
     * Fungsi untuk mendapatkan data penanaman berdasarkan ID untuk preview.
     */
    public function getPenanaman($idPenanaman)
    {
        if (!session()->get('logged_in')) {
            return $this->response->setStatusCode(401)->setJSON(['status' => 'error', 'message' => 'Unauthorized']);
        }
    
        $data = $this->penanamanModel->find($idPenanaman);
    
        if (!$data) {
            return $this->response->setStatusCode(404)->setJSON(['status' => 'error', 'message' => 'Data tidak ditemukan.']);
        }
    
        return $this->response->setJSON(['status' => 'success', 'data' => $data]);
    }
        public function pemeliharaan1Pimpinan(): string
{
    // Mengambil semua 'penanaman_id' yang sudah ada di tabel pemeliharaan1
    $submittedPemeliharaanIds = $this->pemeliharaan1Model
        ->select('penanaman_id')
        ->findAll();
        
    $submittedIds = array_column($submittedPemeliharaanIds, 'penanaman_id');

    // Mengambil daftar penanaman yang statusnya 'lengkap'
    $builder = $this->penanamanModel
        ->select('penanaman.id_penanaman, lokasi.nama_pemegang, penanaman.id_rehabilitasi')
        ->join('lokasi', 'lokasi.id_rehabilitasi = penanaman.id_rehabilitasi', 'left')
        ->where('penanaman.status', 'lengkap');
    
    // PERBAIKAN: Hanya tambahkan klausa whereNotIn jika $submittedIds tidak kosong
    if (!empty($submittedIds)) {
        $builder->whereNotIn('penanaman.id_penanaman', $submittedIds);
    }
    
    // Jalankan kueri dan ambil hasilnya
    $penanamanApprovedList = $builder->findAll();
    
    // Mengambil semua data pemeliharaan1 dengan status 'diproses' atau 'lengkap'
    // untuk ditampilkan di tabel utama
    $dataPemeliharaan1 = $this->pemeliharaan1Model
        ->select('pemeliharaan1.*, lokasi.nama_pemegang')
        ->join('penanaman', 'penanaman.id_penanaman = pemeliharaan1.penanaman_id', 'left')
        ->join('lokasi', 'lokasi.id_rehabilitasi = penanaman.id_rehabilitasi', 'left')
        ->whereIn('pemeliharaan1.status', ['diproses', 'lengkap'])
        ->findAll();
        
    return view('pimpinan/pemeliharaan1pimpinan', [
        'dataPemeliharaan1' => $dataPemeliharaan1,
        'penanamanApprovedList' => $penanamanApprovedList
    ]);
}
    /**
     * Fungsi untuk mengambil semua data pemeliharaan1 untuk pimpinan (JSON API).
     */
    public function getAllPemeliharaan1Pimpinan()
    {
        if (!session()->get('logged_in')) {
            return $this->response->setStatusCode(401)->setJSON(['error' => 'Unauthorized']);
        }

        $dataPemeliharaan1 = $this->pemeliharaan1Model
            ->select('pemeliharaan1.*, lokasi.nama_pemegang')
            ->join('penanaman', 'penanaman.id_penanaman = pemeliharaan1.penanaman_id', 'left')
            ->join('lokasi', 'lokasi.id_rehabilitasi = penanaman.id_rehabilitasi', 'left')
            ->whereIn('pemeliharaan1.status', ['diproses', 'lengkap'])
            ->findAll();

        return $this->response->setJSON($dataPemeliharaan1);
    }
    
    /**
     * Fungsi untuk menyimpan data pemeliharaan1 baru atau yang diedit.
     * Logika untuk pimpinan.
     */
 public function simpanDataPemeliharaan1()
{
    $userId = session()->get('id');
    if (!$userId) {
        return $this->response->setJSON(['status' => 'error', 'message' => 'User belum login.']);
    }

    $idPemeliharaan1 = $this->request->getPost('id_pemeliharaan1');

    // Aturan validasi yang BENAR
    $rules = [
        'penanaman_id' => 'required', // Penanaman ID harus diisi
        'blok1_tahun_pelaksanaan_p1' => 'permit_empty',
        'blok1_luas_ha_p1' => 'permit_empty',
        'blok1_link_foto_geotagging_p1' => 'permit_empty',
        'blok1_jumlah_monitoring_p1' => 'permit_empty',
        'blok1_no_surat_permohonan_monitoring' => 'permit_empty',
        'blok1_tgl_surat_permohonan_monitoring' => 'permit_empty',
        'blok1_no_ba_hasil_monitoring' => 'permit_empty',
        'blok1_tgl_ba_hasil_monitoring' => 'permit_empty',
        'blok2_tahun_pelaksanaan_p1' => 'permit_empty',
        'blok2_luas_ha_p1' => 'permit_empty',
        'blok2_link_foto_geotagging_p1' => 'permit_empty',
        'blok2_jumlah_monitoring_p1' => 'permit_empty',
        'blok2_no_surat_permohonan_monitoring' => 'permit_empty',
        'blok2_tgl_surat_permohonan_monitoring' => 'permit_empty',
        'blok2_no_ba_hasil_monitoring' => 'permit_empty',
        'blok2_tgl_ba_hasil_monitoring' => 'permit_empty',
        'blok3_tahun_pelaksanaan_p1' => 'permit_empty',
        'blok3_luas_ha_p1' => 'permit_empty',
        'blok3_link_foto_geotagging_p1' => 'permit_empty',
        'blok3_jumlah_monitoring_p1' => 'permit_empty',
        'blok3_no_surat_permohonan_monitoring' => 'permit_empty',
        'blok3_tgl_surat_permohonan_monitoring' => 'permit_empty',
        'blok3_no_ba_hasil_monitoring' => 'permit_empty',
        'blok3_tgl_ba_hasil_monitoring' => 'permit_empty',
        'status' => 'required|in_list[diproses,lengkap]', 
    ];

    if (!$this->validate($rules)) {
        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'Validasi gagal: ' . json_encode($this->validator->getErrors())
        ])->setStatusCode(400);
    }

    $data = $this->request->getPost();
    $data['user_id'] = $userId;
    
    // PENETAPAN NILAI OTOMATIS
    $data['status'] = session()->get('role') === 'pimpinan' ? 'lengkap' : 'diproses';

    // *** PERBAIKAN PENTING DI SINI ***
    // Ambil id_rehabilitasi dari penanaman_id yang dipilih
    $penanaman_id = $data['penanaman_id'];
    $penanamanData = $this->penanamanModel->find($penanaman_id); // Asumsi nama model Anda PenanamanModel
    
    if ($penanamanData) {
        // Tambahkan id_rehabilitasi ke array data sebelum disimpan
        $data['id_rehabilitasi'] = $penanamanData['id_rehabilitasi'];
    } else {
        // Jika data penanaman tidak ditemukan, kirim error
        return $this->response->setJSON(['status' => 'error', 'message' => 'Data penanaman tidak ditemukan.'])->setStatusCode(404);
    }
    
    // Mengelola upload file
    $files = $this->request->getFiles();

    foreach ($files as $key => $fileItem) {
        if (is_array($fileItem)) {
            $fileNames = [];
            $hasNewFile = false;
            foreach ($fileItem as $file) {
                if ($file->isValid() && !$file->hasMoved()) {
                    $newName = $file->getRandomName();
                    // Jalur upload spesifik pemeliharaan1
                    $file->move(ROOTPATH . 'public/uploads/', $newName); // Menambahkan trailing slash
                    $fileNames[] = $newName;
                    $hasNewFile = true;
                }
            }
            $data[$key] = empty($fileNames) ? null : json_encode($fileNames);
        } else {
            if ($fileItem->isValid() && !$fileItem->hasMoved()) {
                $newName = $fileItem->getRandomName();
                // Jalur upload spesifik pemeliharaan1
                $fileItem->move(ROOTPATH . 'public/uploads/', $newName); // Menambahkan trailing slash
                $data[$key] = $newName;
            }
        }
    }
    
    if (empty($idPemeliharaan1)) {
        if ($this->pemeliharaan1Model->insert($data)) {
            return $this->response->setJSON(['status' => 'success', 'message' => 'Data pemeliharaan berhasil ditambahkan.']);
        } else {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Gagal menambahkan data pemeliharaan.']);
        }
    } else {
        if ($this->pemeliharaan1Model->update($idPemeliharaan1, $data)) {
            return $this->response->setJSON(['status' => 'success', 'message' => 'Data pemeliharaan berhasil diperbarui.']);
        } else {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Gagal memperbarui data pemeliharaan.']);
        }
    }
}
    /**
     * Fungsi untuk verifikasi data pemeliharaan1 oleh pimpinan.
     */
    public function verifikasiPemeliharaan1()
{
    $input = $this->request->getPost();
    $id_pemeliharaan = $input['id_pemeliharaan1'] ?? null;
    $status = $input['status'] ?? null;
    $catatan = $input['catatan'] ?? null;

    if (!$id_pemeliharaan) {
        return $this->response->setJSON(['status' => 'error', 'message' => 'ID Pemeliharaan tidak valid.'], 400);
    }
    
    // PERBAIKAN: Ambil data saat ini untuk memeriksa status
    $existingData = $this->pemeliharaan1Model->find($id_pemeliharaan);
    if (!$existingData) {
        return $this->response->setJSON(['status' => 'error', 'message' => 'Data pemeliharaan tidak ditemukan.'], 404);
    }

    if ($existingData['status'] === 'belum lengkap') {
        return $this->response->setJSON(['status' => 'error', 'message' => 'Data sudah ditandai "belum lengkap" oleh admin. Verifikasi pimpinan dibatalkan.'], 409);
    }

    $validationRules = [
        'status' => 'required|in_list[lengkap,belum lengkap]', 
        'catatan' => 'permit_empty|string|max_length[500]'
    ];
    if ($status === 'belum lengkap') { 
        $validationRules['catatan'] = 'required|string|max_length[500]';
    }
    if (!$this->validate($validationRules)) {
        return $this->response->setJSON(['status' => 'error', 'message' => 'Data verifikasi tidak valid.', 'errors' => $this->validator->getErrors()], 400);
    }

    $updateData = [
        'status' => $status,
        'catatan_pimpinan' => $catatan,
        'updated_at' => date('Y-m-d H:i:s')
    ];

    try {
        $this->pemeliharaan1Model->update($id_pemeliharaan, $updateData);
        
        if ($this->pemeliharaan1Model->db->affectedRows() > 0) {
            return $this->response->setJSON(['status' => 'success', 'message' => 'Verifikasi data pemeliharaan berhasil disimpan.']);
        } else {
            return $this->response->setJSON(['status' => 'success', 'message' => 'Verifikasi berhasil, tetapi tidak ada perubahan yang dibuat.']);
        }
    } catch (\Exception $e) {
        return $this->response->setJSON(['status' => 'error', 'message' => 'Terjadi kesalahan server saat menyimpan verifikasi.'], 500);
    }
}
    /**
     * Fungsi untuk mendapatkan data pemeliharaan1 berdasarkan ID untuk preview.
     */
    public function getPemeliharaan1($idPemeliharaan1)
    {
        if (!session()->get('logged_in')) {
            return $this->response->setStatusCode(401)->setJSON(['status' => 'error', 'message' => 'Unauthorized']);
        }
    
        $data = $this->pemeliharaan1Model->find($idPemeliharaan1);
    
        if (!$data) {
            return $this->response->setStatusCode(404)->setJSON(['status' => 'error', 'message' => 'Data tidak ditemukan.']);
        }
    
        return $this->response->setJSON(['status' => 'success', 'data' => $data]);
    }

  public function pemeliharaan2Pimpinan(): string
{
    try {
        // Mengambil semua 'id_rehabilitasi' yang sudah ada di tabel pemeliharaan2
        $submittedRehabilitasiIds = $this->pemeliharaan2Model
            ->select('id_rehabilitasi')
            ->findAll();

        $submittedIds = array_column($submittedRehabilitasiIds, 'id_rehabilitasi');

        // Mengambil daftar pemeliharaan1 yang statusnya 'lengkap'
        $builder = $this->pemeliharaan1Model
            ->select('pemeliharaan1.id_pemeliharaan1, pemeliharaan1.id_rehabilitasi, lokasi.nama_pemegang')
            ->join('lokasi', 'lokasi.id_rehabilitasi = pemeliharaan1.id_rehabilitasi', 'left')
            ->where('pemeliharaan1.status', 'lengkap');

        // PERBAIKAN: Hanya tambahkan klausa whereNotIn jika $submittedIds tidak kosong
        if (!empty($submittedIds)) {
            $builder->whereNotIn('pemeliharaan1.id_rehabilitasi', $submittedIds);
        }

        $pemeliharaan1ApprovedList = $builder->findAll();

        // Mengambil semua data pemeliharaan2 dengan JOIN langsung ke tabel lokasi
        // Filter ditambahkan di sini untuk hanya menampilkan status 'diproses' dan 'lengkap'
        $dataPemeliharaan2 = $this->pemeliharaan2Model
            ->select('pemeliharaan2.*, lokasi.nama_pemegang')
            ->join('lokasi', 'lokasi.id_rehabilitasi = pemeliharaan2.id_rehabilitasi', 'left')
            ->whereIn('pemeliharaan2.status', ['diproses', 'lengkap'])
            ->findAll();

        return view('pimpinan/pemeliharaan2pimpinan', [
            'dataPemeliharaan2' => $dataPemeliharaan2,
            'pemeliharaan1ApprovedList' => $pemeliharaan1ApprovedList
        ]);
    } catch (DatabaseException $e) {
        log_message('critical', 'Database Error in pemeliharaan2Pimpinan: ' . $e->getMessage());
        return redirect()->back()->with('error', 'Terjadi kesalahan database. Silakan periksa log server untuk detail.');
    }
}

    // ... (rest of your functions) ...

    /**
     * Fungsi untuk mengambil semua data pemeliharaan2 untuk pimpinan (JSON API).
     */
    public function getAllPemeliharaan2Pimpinan()
    {
        if (!session()->get('logged_in')) {
            return $this->response->setStatusCode(401)->setJSON(['error' => 'Unauthorized']);
        }

        // JOIN langsung dari pemeliharaan2 ke lokasi menggunakan id_rehabilitasi
        $dataPemeliharaan2 = $this->pemeliharaan2Model
            ->select('pemeliharaan2.*, lokasi.nama_pemegang')
            ->join('lokasi', 'lokasi.id_rehabilitasi = pemeliharaan2.id_rehabilitasi', 'left')
            ->findAll();

        return $this->response->setJSON($dataPemeliharaan2);
    }

    /**
     * Fungsi untuk menyimpan data pemeliharaan2 baru atau yang diedit.
     */
   /**
 * Fungsi untuk menyimpan data pemeliharaan2 baru atau yang diedit.
 * Logika untuk pimpinan.
 */
public function simpanDataPemeliharaan2()
{
    $userId = session()->get('id');
    if (!$userId) {
        return $this->response->setJSON(['status' => 'error', 'message' => 'User belum login.']);
    }

    $idPemeliharaan2 = $this->request->getPost('id_pemeliharaan2');

    // Aturan validasi yang telah diperbaiki
    // Rule untuk 'status' dihapus karena nilainya diatur secara otomatis.
    $rules = [
        'id_rehabilitasi' => 'required',
        'blok1_tahun_pelaksanaan_p2' => 'permit_empty',
        'blok1_luas_ha_p2' => 'permit_empty',
        'blok1_link_foto_geotagging_p2' => 'permit_empty',
        'blok1_jumlah_monitoring_p2' => 'permit_empty',
        'blok1_no_surat_permohonan_monitoring_p2' => 'permit_empty',
        'blok1_tgl_surat_permohonan_monitoring_p2' => 'permit_empty',
        'blok1_no_ba_monitoring_p2' => 'permit_empty',
        'blok1_tgl_ba_monitoring_p2' => 'permit_empty',
        'blok2_tahun_pelaksanaan_p2' => 'permit_empty',
        'blok2_luas_ha_p2' => 'permit_empty',
        'blok2_link_foto_geotagging_p2' => 'permit_empty',
        'blok2_jumlah_monitoring_p2' => 'permit_empty',
        'blok2_no_surat_permohonan_monitoring_p2' => 'permit_empty',
        'blok2_tgl_surat_permohonan_monitoring_p2' => 'permit_empty',
        'blok2_no_ba_monitoring_p2' => 'permit_empty',
        'blok2_tgl_ba_monitoring_p2' => 'permit_empty',
        'blok3_tahun_pelaksanaan_p2' => 'permit_empty',
        'blok3_luas_ha_p2' => 'permit_empty',
        'blok3_link_foto_geotagging_p2' => 'permit_empty',
        'blok3_jumlah_monitoring_p2' => 'permit_empty',
        'blok3_no_surat_permohonan_monitoring_p2' => 'permit_empty',
        'blok3_tgl_surat_permohonan_monitoring_p2' => 'permit_empty',
        'blok3_no_ba_monitoring_p2' => 'permit_empty',
        'blok3_tgl_ba_monitoring_p2' => 'permit_empty',
    ];
    
    if (!$this->validate($rules)) {
        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'Validasi gagal: ' . json_encode($this->validator->getErrors())
        ])->setStatusCode(400);
    }

    $data = $this->request->getPost();
    $data['user_id'] = $userId;
    
    // PENETAPAN NILAI OTOMATIS SESUAI PERAN PENGGUNA
    $data['status'] = 'lengkap';
    // Mengelola upload file
    $files = $this->request->getFiles();

    // Mengambil data lama jika ada untuk mempertahankan file yang tidak diupload ulang
    $existingData = empty($idPemeliharaan2) ? null : $this->pemeliharaan2Model->find($idPemeliharaan2);

    $fileFields = [
        'blok1_file_surat_permohonan_monitoring_p2', 'blok1_file_ba_monitoring_p2',
        'blok2_file_surat_permohonan_monitoring_p2', 'blok2_file_ba_monitoring_p2',
        'blok3_file_surat_permohonan_monitoring_p2', 'blok3_file_ba_monitoring_p2'
    ];

    foreach ($fileFields as $key) {
        if (isset($files[$key])) {
            $fileItem = $files[$key];
            if (is_array($fileItem)) {
                $fileNames = [];
                $hasNewFile = false;
                foreach ($fileItem as $file) {
                    if ($file->isValid() && !$file->hasMoved()) {
                        $newName = $file->getRandomName();
                        // Jalur upload spesifik pemeliharaan2
                        $file->move(ROOTPATH . 'public/uploads/', $newName); // Menambahkan trailing slash
                        $fileNames[] = $newName;
                        $hasNewFile = true;
                    }
                }
                if ($hasNewFile) {
                    $data[$key] = json_encode($fileNames);
                } else if (!empty($existingData) && isset($existingData[$key])) {
                    unset($data[$key]); // Pertahankan data lama jika tidak ada file baru
                } else {
                    $data[$key] = null;
                }
            } else {
                if ($fileItem->isValid() && !$fileItem->hasMoved()) {
                    $newName = $fileItem->getRandomName();
                    // Jalur upload spesifik pemeliharaan2
                    $fileItem->move(ROOTPATH . 'public/uploads/', $newName); // Menambahkan trailing slash
                    $data[$key] = $newName;
                } else if (!empty($existingData) && isset($existingData[$key])) {
                    unset($data[$key]); // Pertahankan data lama jika tidak ada file baru
                } else {
                    $data[$key] = null;
                }
            }
        } else {
             // Jika field tidak ada di request, pertahankan data lama atau set null
             if (empty($idPemeliharaan2) || !isset($existingData[$key])) {
                 $data[$key] = null;
             } else {
                 unset($data[$key]);
             }
        }
    }

    if (empty($idPemeliharaan2)) {
        if ($this->pemeliharaan2Model->insert($data)) {
            return $this->response->setJSON(['status' => 'success', 'message' => 'Data pemeliharaan P2 berhasil ditambahkan.']);
        } else {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Gagal menambahkan data pemeliharaan P2.']);
        }
    } else {
        if ($this->pemeliharaan2Model->update($idPemeliharaan2, $data)) {
            return $this->response->setJSON(['status' => 'success', 'message' => 'Data pemeliharaan P2 berhasil diperbarui.']);
        } else {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Gagal memperbarui data pemeliharaan P2.']);
        }
    }
}
    /**
     * Fungsi untuk mendapatkan data pemeliharaan2 berdasarkan ID untuk preview.
     */
    public function getPemeliharaan2($idPemeliharaan2)
    {
        if (!session()->get('logged_in')) {
            return $this->response->setStatusCode(401)->setJSON(['status' => 'error', 'message' => 'Unauthorized']);
        }

        $data = $this->pemeliharaan2Model
            ->select('pemeliharaan2.*, lokasi.nama_pemegang')
            ->join('lokasi', 'lokasi.id_rehabilitasi = pemeliharaan2.id_rehabilitasi', 'left')
            ->find($idPemeliharaan2);

        if (!$data) {
            return $this->response->setStatusCode(404)->setJSON(['status' => 'error', 'message' => 'Data tidak ditemukan.']);
        }

        return $this->response->setJSON(['status' => 'success', 'data' => $data]);
    }

   public function verifikasiPemeliharaan2()
{
    $input = $this->request->getPost();
    $id_pemeliharaan2 = $input['id_pemeliharaan2'] ?? null;
    $status = $input['status'] ?? null;
    $catatan = $input['catatan_pimpinan'] ?? null;

    if (!$id_pemeliharaan2) {
        return $this->response->setJSON(['status' => 'error', 'message' => 'ID Pemeliharaan P2 tidak valid.'], 400);
    }
    
    // PERBAIKAN: Ambil data saat ini untuk memeriksa status
    $existingData = $this->pemeliharaan2Model->find($id_pemeliharaan2);
    if (!$existingData) {
        return $this->response->setJSON(['status' => 'error', 'message' => 'Data pemeliharaan tidak ditemukan.'], 404);
    }

    if ($existingData['status'] === 'belum lengkap') {
        return $this->response->setJSON(['status' => 'error', 'message' => 'Data sudah ditandai "belum lengkap" oleh admin. Verifikasi pimpinan dibatalkan.'], 409);
    }

    $validationRules = [
        'status' => 'required|in_list[lengkap,belum lengkap]', 
        'catatan_pimpinan' => 'permit_empty|string|max_length[500]'
    ];
    if ($status === 'belum lengkap') { 
        $validationRules['catatan_pimpinan'] = 'required|string|max_length[500]';
    }
    if (!$this->validate($validationRules)) {
        return $this->response->setJSON(['status' => 'error', 'message' => 'Data verifikasi tidak valid.', 'errors' => $this->validator->getErrors()], 400);
    }

    $updateData = [
        'status' => $status,
        'catatan_pimpinan' => $catatan,
        'updated_at' => date('Y-m-d H:i:s')
    ];

    try {
        $this->pemeliharaan2Model->update($id_pemeliharaan2, $updateData);
        
        if ($this->pemeliharaan2Model->db->affectedRows() > 0) {
            return $this->response->setJSON(['status' => 'success', 'message' => 'Verifikasi data pemeliharaan P2 berhasil disimpan.']);
        } else {
            return $this->response->setJSON(['status' => 'success', 'message' => 'Verifikasi berhasil, tetapi tidak ada perubahan yang dibuat.']);
        }
    } catch (\Exception $e) {
        return $this->response->setJSON(['status' => 'error', 'message' => 'Terjadi kesalahan server saat menyimpan verifikasi.'], 500);
    }
}
   public function penilaianPimpinan(): ResponseInterface | string
    {
        try {
            $dataPenilaian = $this->penilaianModel->getPenilaianPenanamanBerhasil();
            $pemeliharaan2ApprovedList = $this->penilaianModel->getPemeliharaan2ForPenilaianDropdown();

            return view('pimpinan/penilaianpimpinan', [
                'dataPenilaian' => $dataPenilaian,
                'pemeliharaan2ApprovedList' => $pemeliharaan2ApprovedList
            ]);
        } catch (\Exception $e) {
            log_message('critical', 'Error in penilaianPimpinan: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat memuat data penilaian. Silakan coba lagi.');
        }
    }

    public function getPenilaianById($idPenilaian)
    {
        if (!session()->get('logged_in')) {
            return $this->response->setStatusCode(401)->setJSON(['status' => 'error', 'message' => 'Unauthorized']);
        }

        $data = $this->penilaianModel
            ->select('penilaian.*, pemeliharaan2.id_rehabilitasi, lokasi.nama_pemegang')
            ->join('pemeliharaan2', 'pemeliharaan2.id_rehabilitasi = penilaian.id_rehabilitasi', 'left')
            ->join('lokasi', 'lokasi.id_rehabilitasi = pemeliharaan2.id_rehabilitasi', 'left')
            ->find($idPenilaian);

        if (!$data) {
            return $this->response->setStatusCode(404)->setJSON(['status' => 'error', 'message' => 'Data tidak ditemukan.']);
        }

        return $this->response->setJSON(['status' => 'success', 'data' => $data]);
    }

    public function simpanDataPenilaian()
    {
        $userId = session()->get('id');
        if (!$userId) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'User belum login.']);
        }

        $idPenilaian = $this->request->getPost('id_penilaian');

        // Aturan validasi yang diperbarui: semua field permit_empty
        $rules = [
            'id_rehabilitasi' => 'required', // Ini tetap required karena ini adalah FK
            'nomor_surat_permohonan_penilaian' => 'permit_empty',
            'tanggal_surat_permohonan_penilaian' => 'permit_empty|valid_date',
            'file_surat_permohonan_penilaian' => 'permit_empty',
            'link_foto_geotagging_tanaman' => 'permit_empty|valid_url',
            'nomor_sk_tim_penilai' => 'permit_empty',
            'tanggal_sk_tim_penilai' => 'permit_empty|valid_date',
            'file_sk_tim_penilai' => 'permit_empty',
            'nomor_ba_hasil_penilaian' => 'permit_empty',
            'tanggal_ba_hasil_penilaian' => 'permit_empty|valid_date',
            'file_ba_hasil_penilaian' => 'permit_empty',
            'nomor_ba_serah_terima' => 'permit_empty',
            'tanggal_ba_serah_terima' => 'permit_empty|valid_date',
            'file_ba_serah_terima' => 'permit_empty',
            'peta_hasil_penilaian_tanaman_pdf' => 'permit_empty',
            'peta_hasil_penilaian_tanaman_shp' => 'permit_empty',
            'status' => 'permit_empty|in_list[diproses,penanaman berhasil,ditolak]', // Status juga permit_empty
            'catatan' => 'permit_empty|string|max_length[500]',
        ];

        // Logika validasi bersyarat untuk status 'penanaman berhasil' dan 'ditolak'
        // Ini hanya berlaku jika data sedang diedit dan status diubah
        if (!empty($idPenilaian)) { // Hanya terapkan jika ini adalah operasi edit
            $postedStatus = $this->request->getPost('status');
            if ($postedStatus === 'penanaman berhasil') {
                $rules['nomor_sk_tim_penilai'] = 'required';
                $rules['tanggal_sk_tim_penilai'] = 'required|valid_date';
                $rules['nomor_ba_hasil_penilaian'] = 'required';
                $rules['tanggal_ba_hasil_penilaian'] = 'required|valid_date';
                $rules['nomor_ba_serah_terima'] = 'required';
                $rules['tanggal_ba_serah_terima'] = 'required|valid_date';
            } elseif ($postedStatus === 'ditolak') {
                $rules['catatan'] = 'required|string|max_length[500]';
            }
        }


        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Validasi gagal: ' . json_encode($this->validator->getErrors()),
                'errors' => $this->validator->getErrors()
            ])->setStatusCode(400);
        }

        $data = $this->request->getPost();
        $data['user_id'] = $userId;

        // Set status otomatis 'penanaman berhasil' untuk penambahan data baru oleh pimpinan
        if (empty($idPenilaian)) { // Jika ini adalah data baru
            $data['status'] = 'penanaman berhasil';
        }
        // Jika ini adalah edit, status akan diambil dari input form (jika ada)
        // atau dipertahankan dari data lama jika tidak ada perubahan status di form.
        // Jika pimpinan mengedit, dropdown status akan terlihat.

        $files = $this->request->getFiles();
        $existingData = empty($idPenilaian) ? null : $this->penilaianModel->find($idPenilaian);

        $fileFields = [
            'file_surat_permohonan_penilaian',
            'file_sk_tim_penilai',
            'file_ba_hasil_penilaian',
            'file_ba_serah_terima',
            'peta_hasil_penilaian_tanaman_pdf',
            'peta_hasil_penilaian_tanaman_shp'
        ];

        // Menggunakan jalur upload yang benar: ROOTPATH . 'public/uploads/'
        foreach ($fileFields as $key) {
            if (isset($files[$key]) && $files[$key]->isValid() && !$files[$key]->hasMoved()) {
                $newName = $files[$key]->getRandomName();
                $files[$key]->move(ROOTPATH . 'public/uploads/', $newName); // Jalur spesifik
                $data[$key] = $newName;
            } else if (!empty($existingData) && isset($existingData[$key])) {
                unset($data[$key]);
            } else {
                $data[$key] = null;
            }
        }

        if (empty($idPenilaian)) {
            if ($this->penilaianModel->insert($data)) {
                return $this->response->setJSON(['status' => 'success', 'message' => 'Data penilaian berhasil ditambahkan.']);
            } else {
                return $this->response->setJSON(['status' => 'error', 'message' => 'Gagal menambahkan data penilaian.']);
            }
        } else {
            if ($this->penilaianModel->update($idPenilaian, $data)) {
                return $this->response->setJSON(['status' => 'success', 'message' => 'Data penilaian berhasil diperbarui.']);
            } else {
                return $this->response->setJSON(['status' => 'error', 'message' => 'Gagal memperbarui data penilaian.']);
            }
        }
    }
}