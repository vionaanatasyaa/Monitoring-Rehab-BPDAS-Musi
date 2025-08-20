<?php

namespace App\Controllers;

use App\Models\LokasiModel;
use App\Models\AcaraBeritaModel;
use App\Models\PenanamanModel;
use App\Models\Pemeliharaan1Model;
use App\Models\Pemeliharaan2Model;
use App\Models\PenilaianModel; 
use CodeIgniter\Files\File;
use CodeIgniter\Controller;
use CodeIgniter\API\ResponseTrait; // Baris ini ditambahkan

class Page extends Controller
{
    use ResponseTrait; // Baris ini ditambahkan

    protected $lokasiModel;
    protected $acaraBeritaModel;
    protected $penanamanModel;
    protected $pemeliharaan1Model;
    protected $pemeliharaan2Model;
    protected $penilaianModel;

    public function __construct()
    {
        $this->lokasiModel = new LokasiModel();
        $this->acaraBeritaModel = new AcaraBeritaModel();
        $this->penanamanModel = new PenanamanModel();
        $this->pemeliharaan1Model = new Pemeliharaan1Model();
        $this->pemeliharaan2Model = new Pemeliharaan2Model();
        $this->penilaianModel = new PenilaianModel();
        helper(['form', 'url', 'session']);
    }

    // --- Rute Navigasi Dasar ---
    public function home()
    {
        return view('home');
    }

    public function tentang()
    {
        return view('tentang');
    }

    public function kontak()
    {
        return view('kontak');
    }

     public function lokasi()
    {
        $userId = session()->get('id');
        if (!$userId) return redirect()->to('login')->with('error', 'Anda harus login.');

        // Assuming 'role' is stored in session to differentiate users/admins
        $userRole = session()->get('role'); 

        // For regular users, only show their data
        if ($userRole !== 'admin') {
            $data['data_lokasi'] = $this->lokasiModel->where('user_id', $userId)->findAll();
        } else {
            // For admin, show all data
            $data['data_lokasi'] = $this->lokasiModel->findAll();
        }
        
        $data['currentPage'] = 'lokasi';
        return view('pageadmin/lokasi', $data);
    }

    public function simpanData()
    {
        $userId = session()->get('id');
        if (!$userId) return $this->response->setJSON(['status' => 'error', 'message' => 'User belum login.']);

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
            // 'no_sk_penlok' and 'tanggal_sk_penlok' are removed from user input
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
            'status' => 'diproses', // Set initial status to 'diproses'
            'user_id' => $userId,
            'catatan' => null // Ensure catatan is null for new submissions
        ];

        $data['jenis_PPKH'] = isset($post['jenis_PPKH']) ? json_encode($post['jenis_PPKH']) : json_encode([]);

        foreach (['file_sk', 'peta_PPKH', 'file_surat_usulan_penlok'] as $field) {
            $file = $this->request->getFile($field);
            if ($file && $file->isValid() && !$file->hasMoved()) {
                $name = $file->getRandomName();
                $file->move(ROOTPATH . 'public/uploads', $name); // Direct to public/uploads
                $data[$field] = $name;
            } else {
                $data[$field] = '';
            }
        }

        if ($this->lokasiModel->save($data)) {
            $newData = $this->lokasiModel->find($this->lokasiModel->getInsertID()); // Fetch newly inserted data
            // Decode jenis_PPKH for consistent response with getlokasiData
            $newData['jenis_PPKH'] = json_decode($newData['jenis_PPKH'], true) ?? [];
            return $this->response->setJSON(['status' => 'success', 'message' => 'Data berhasil disimpan', 'data' => $newData]);
        }
        return $this->response->setJSON(['status' => 'error', 'message' => 'Gagal menyimpan data.']);
    }

    public function updateData($id)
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
                    if (!empty($existing['file_sk_penlok']) && file_exists(ROOTPATH . 'public/uploads/' . $existing['file_sk_penlok'])) {
                        unlink(ROOTPATH . 'public/uploads/' . $existing['file_sk_penlok']);
                    }
                }
            }

            // Handle file_sk_penlok upload for admin
            $fileSKPenlok = $this->request->getFile('file_sk_penlok');
            if ($fileSKPenlok && $fileSKPenlok->isValid() && !$fileSKPenlok->hasMoved()) {
                if (!empty($existing['file_sk_penlok']) && file_exists(ROOTPATH . 'public/uploads/' . $existing['file_sk_penlok'])) {
                    unlink(ROOTPATH . 'public/uploads/' . $existing['file_sk_penlok']);
                }
                $name = $fileSKPenlok->getRandomName();
                $fileSKPenlok->move(ROOTPATH . 'public/uploads', $name);
                $data['file_sk_penlok'] = $name;
            } else {
                // Keep existing file if new one not uploaded, unless status is 'ditolak'
                if (!isset($data['file_sk_penlok'])) { // Check if it was explicitly set to null by 'ditolak' status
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
                    // This scenario shouldn't happen if form input is properly hidden for users
                    // but as a safeguard, if a user somehow uploads this, handle it.
                    // For now, disallow user upload of file_sk_penlok.
                    // If you want to allow user to re-upload on revision, you'd need to explicitly allow it here.
                    // For this request, assuming only admin uploads file_sk_penlok.
                }
                // Always unset the file_sk_penlok data if not admin context to prevent it from being saved
                unset($data['file_sk_penlok']); 
            }
        }


        // Handle other file uploads (file_sk, peta_PPKH, file_surat_usulan_penlok)
        foreach (['file_sk', 'peta_PPKH', 'file_surat_usulan_penlok'] as $field) {
            $file = $this->request->getFile($field);
            if ($file && $file->isValid() && !$file->hasMoved()) {
                if (!empty($existing[$field]) && file_exists(ROOTPATH . 'public/uploads/' . $existing[$field])) {
                    unlink(ROOTPATH . 'public/uploads/' . $existing[$field]);
                }
                $name = $file->getRandomName();
                $file->move(ROOTPATH . 'public/uploads', $name); // Direct to public/uploads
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

    public function getlokasiData($id)
    {
        if (!session()->get('logged_in')) return $this->response->setStatusCode(401)->setJSON(['error' => 'Unauthorized']);

        $data = $this->lokasiModel->find($id);
        if (!$data) return $this->response->setStatusCode(404)->setJSON(['error' => 'Data tidak ditemukan.']);

        // Check ownership if not admin
        $userId = session()->get('id');
        if (session()->get('role') !== 'admin' && $data['user_id'] !== $userId) {
            return $this->response->setStatusCode(403)->setJSON(['error' => 'Anda tidak memiliki akses untuk melihat data ini.']);
        }

        $data['jenis_PPKH'] = json_decode($data['jenis_PPKH'], true) ?? [];
        return $this->response->setJSON($data);
    }


 
 // New methods for AcaraBerita
     public function acaraBerita()
    {
        // Fetch all locations to populate a dropdown
        // Assuming 'id_rehabilitasi' is the primary key and 'lokasi' or 'nama_pemegang' is the display field
        $lokasiList = $this->lokasiModel->findAll(); 

        $userId = session()->get('id');
        $isAdmin = (session()->get('role') === 'admin');
        
        $data = [
            'lokasiList' => $lokasiList, // Data for the dropdown
            'acaraBeritaList' => $this->acaraBeritaModel->getAcaraWithLokasi($userId, $isAdmin), // Existing 'acara berita' data
            'title' => 'Data Berita Acara', 
        ];

        return view('pageadmin/acaraberita', $data);
    }
public function simpanAcaraBerita()
    {
        $fileFields = ['file_surat_permohonan', 'file_berita_acara', 'file_rancangan_kegiatan', 'file_peta'];

        // Aturan validasi untuk simpan (tanpa 'status' karena diisi otomatis)
        $rules = [
            'id_rehabilitasi' => 'permit_empty|integer',
            'nomor_surat_permohonan' => 'permit_empty|max_length[255]',
            'tanggal_surat_permohonan' => 'permit_empty|valid_date',
            'file_surat_permohonan' => [
                'rules' => 'if_exist|uploaded[file_surat_permohonan]|max_size[file_surat_permohonan,2048]|ext_in[file_surat_permohonan,pdf,doc,docx]',
                'errors' => [
                    'uploaded' => 'File Surat Permohonan harus diunggah.',
                    'max_size' => 'Ukuran file Surat Permohonan terlalu besar (maksimal 2MB).',
                    'ext_in' => 'Format file Surat Permohonan tidak valid. Hanya PDF, DOC, DOCX yang diizinkan.'
                ]
            ],
            'nomor_berita_acara' => 'permit_empty|max_length[255]',
            'tanggal_berita_acara' => 'permit_empty|valid_date',
            'file_berita_acara' => [
                'rules' => 'if_exist|uploaded[file_berita_acara]|max_size[file_berita_acara,2048]|ext_in[file_berita_acara,pdf,doc,docx]',
                'errors' => [
                    'uploaded' => 'File Berita Acara harus diunggah.',
                    'max_size' => 'Ukuran file Berita Acara terlalu besar (maksimal 2MB).',
                    'ext_in' => 'Format file Berita Acara tidak valid. Hanya PDF, DOC, DOCX yang diizinkan.'
                ]
            ],
            'tahun_pengesahan' => 'permit_empty|integer|exact_length[4]',
            'file_rancangan_kegiatan' => [
                'rules' => 'if_exist|uploaded[file_rancangan_kegiatan]|max_size[file_rancangan_kegiatan,2048]|ext_in[file_rancangan_kegiatan,pdf,doc,docx]',
                'errors' => [
                    'uploaded' => 'File Rancangan Kegiatan harus diunggah.',
                    'max_size' => 'Ukuran file Rancangan Kegiatan terlalu besar (maksimal 2MB).',
                    'ext_in' => 'Format file Rancangan Kegiatan tidak valid. Hanya PDF, DOC, DOCX yang diizinkan.'
                ]
            ],
            'file_peta' => [
                'rules' => 'if_exist|uploaded[file_peta]|max_size[file_peta,5120]|ext_in[file_peta,pdf,jpg,jpeg,png]',
                'errors' => [
                    'uploaded' => 'File Peta harus diunggah.',
                    'max_size' => 'Ukuran file Peta terlalu besar (maksimal 5MB).',
                    'ext_in' => 'Format file Peta tidak valid. Hanya PDF, JPG, JPEG, PNG yang diizinkan.'
                ]
            ],
            'catatan' => 'permit_empty|max_length[500]',
        ];

        // Jalankan validasi
        if (!$this->validate($rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        // Siapkan data untuk disimpan
        $data = [
            'user_id' => session()->get('id'),
            'id_rehabilitasi' => $this->request->getPost('id_rehabilitasi'),
            'nomor_surat_permohonan' => $this->request->getPost('nomor_surat_permohonan'),
            'tanggal_surat_permohonan' => $this->request->getPost('tanggal_surat_permohonan'),
            'nomor_berita_acara' => $this->request->getPost('nomor_berita_acara'),
            'tanggal_berita_acara' => $this->request->getPost('tanggal_berita_acara'),
            'tahun_pengesahan' => $this->request->getPost('tahun_pengesahan'),
            'catatan' => $this->request->getPost('catatan'),
            'status' => 'diproses', // <-- Status otomatis 'diproses'
        ];

        // Tangani unggahan file
        foreach ($fileFields as $field) {
            $file = $this->request->getFile($field);
            if ($file && $file->isValid() && !$file->hasMoved()) {
                $newName = $file->getRandomName();
                $file->move(WRITEPATH . 'uploads', $newName);
                $data[$field] = $newName;
            }
        }

        try {
            if ($this->acaraBeritaModel->insert($data)) {
                $newId = $this->acaraBeritaModel->getInsertID();
                $newData = $this->acaraBeritaModel->getAcaraWithLokasiById($newId);
                return $this->respondCreated(['status' => 'success', 'message' => 'Data berita acara berhasil disimpan.', 'data' => $newData]);
            } else {
                return $this->failServerError('Gagal menyimpan data berita acara.', $this->acaraBeritaModel->errors());
            }
        } catch (\Exception $e) {
            log_message('error', 'Error saat menyimpan data acara berita: ' . $e->getMessage());
            return $this->failServerError('Terjadi kesalahan saat menyimpan data: ' . $e->getMessage());
        }
    }

    /**
     * Memperbarui data acara berita yang sudah ada berdasarkan ID, termasuk unggahan file.
     * Status dapat diubah oleh admin pada fungsi ini.
     *
     * @param int $id ID dari acara berita yang akan diperbarui.
     * @return \CodeIgniter\HTTP\ResponseInterface
     */
    public function updateAcaraBerita($id)
    {
        $fileFields = ['file_surat_permohonan', 'file_berita_acara', 'file_rancangan_kegiatan', 'file_peta'];

        // Aturan validasi untuk update (status wajib ada dan valid)
        $rules = [
            'id_rehabilitasi' => 'permit_empty|integer',
            'nomor_surat_permohonan' => 'permit_empty|max_length[255]',
            'tanggal_surat_permohonan' => 'permit_empty|valid_date',
            'file_surat_permohonan' => [
                'rules' => 'if_exist|max_size[file_surat_permohonan,2048]|ext_in[file_surat_permohonan,pdf,doc,docx]',
                'errors' => [
                    'max_size' => 'Ukuran file Surat Permohonan terlalu besar (maksimal 2MB).',
                    'ext_in' => 'Format file Surat Permohonan tidak valid. Hanya PDF, DOC, DOCX yang diizinkan.'
                ]
            ],
            'nomor_berita_acara' => 'permit_empty|max_length[255]',
            'tanggal_berita_acara' => 'permit_empty|valid_date',
            'file_berita_acara' => [
                'rules' => 'if_exist|max_size[file_berita_acara,2048]|ext_in[file_berita_acara,pdf,doc,docx]',
                'errors' => [
                    'max_size' => 'Ukuran file Berita Acara terlalu besar (maksimal 2MB).',
                    'ext_in' => 'Format file Berita Acara tidak valid. Hanya PDF, DOC, DOCX yang diizinkan.'
                ]
            ],
            'tahun_pengesahan' => 'permit_empty|integer|exact_length[4]',
            'file_rancangan_kegiatan' => [
                'rules' => 'if_exist|max_size[file_rancangan_kegiatan,2048]|ext_in[file_rancangan_kegiatan,pdf,doc,docx]',
                'errors' => [
                    'max_size' => 'Ukuran file Rancangan Kegiatan terlalu besar (maksimal 2MB).',
                    'ext_in' => 'Format file Rancangan Kegiatan tidak valid. Hanya PDF, DOC, DOCX yang diizinkan.'
                ]
            ],
            'file_peta' => [
                'rules' => 'if_exist|max_size[file_peta,5120]|ext_in[file_peta,pdf,jpg,jpeg,png]',
                'errors' => [
                    'max_size' => 'Ukuran file Peta terlalu besar (maksimal 5MB).',
                    'ext_in' => 'Format file Peta tidak valid. Hanya PDF, JPG, JPEG, PNG yang diizinkan.'
                ]
            ],
            'status' => 'required|in_list[diproses,lengkap,belum lengkap,disetujui,ditolak]',
            'catatan' => 'permit_empty|max_length[500]',
        ];

        // Jalankan validasi
        if (!$this->validate($rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        // Ambil data lama untuk menghapus file jika diganti
        $oldData = $this->acaraBeritaModel->find($id);
        if (!$oldData) {
            return $this->failNotFound('Data acara berita tidak ditemukan.');
        }

        $data = [
            'id_rehabilitasi' => $this->request->getPost('id_rehabilitasi'),
            'nomor_surat_permohonan' => $this->request->getPost('nomor_surat_permohonan'),
            'tanggal_surat_permohonan' => $this->request->getPost('tanggal_surat_permohonan'),
            'nomor_berita_acara' => $this->request->getPost('nomor_berita_acara'),
            'tanggal_berita_acara' => $this->request->getPost('tanggal_berita_acara'),
            'tahun_pengesahan' => $this->request->getPost('tahun_pengesahan'),
            'status' => $this->request->getPost('status'), // Status diambil dari input, diubah oleh admin
            'catatan' => $this->request->getPost('catatan'),
        ];

        // Tangani unggahan file dan hapus file lama jika ada file baru
        foreach ($fileFields as $field) {
            $file = $this->request->getFile($field);
            if ($file && $file->isValid() && !$file->hasMoved()) {
                // Hapus file lama jika ada
                if (!empty($oldData[$field]) && file_exists(WRITEPATH . 'uploads/' . $oldData[$field])) {
                    unlink(WRITEPATH . 'uploads/' . $oldData[$field]);
                }
                $newName = $file->getRandomName();
                $file->move(WRITEPATH . 'uploads', $newName);
                $data[$field] = $newName;
            } else if ($this->request->getPost($field . '_clear')) {
                // Jika ada permintaan untuk menghapus file tanpa mengunggah yang baru
                if (!empty($oldData[$field]) && file_exists(WRITEPATH . 'uploads/' . $oldData[$field])) {
                    unlink(WRITEPATH . 'uploads/' . $oldData[$field]);
                }
                $data[$field] = null;
            } else {
                // Jika tidak ada file baru diunggah, pertahankan nilai lama
                unset($data[$field]);
            }
        }

        try {
            if ($this->acaraBeritaModel->update($id, $data)) {
                $updatedData = $this->acaraBeritaModel->getAcaraWithLokasiById($id);
                return $this->respondUpdated(['status' => 'success', 'message' => 'Data berita acara berhasil diperbarui.', 'data' => $updatedData]);
            } else {
                return $this->failServerError('Gagal memperbarui data berita acara.', $this->acaraBeritaModel->errors());
            }
        } catch (\Exception $e) {
            log_message('error', 'Error saat memperbarui data acara berita: ' . $e->getMessage());
            return $this->failServerError('Terjadi kesalahan saat memperbarui data: ' . $e->getMessage());
        }
    }
public function getApprovedLokasiData()
    {
        try {
            // 1. Ambil semua id_rehabilitasi yang sudah ada di tabel 'acara'
            $submittedAcaraIds = $this->acaraBeritaModel->select('id_rehabilitasi')->findAll();
            $excludedIds = [];
            foreach ($submittedAcaraIds as $acara) {
                if ($acara['id_rehabilitasi'] !== null) {
                    $excludedIds[] = $acara['id_rehabilitasi'];
                }
            }

            // 2. Ambil lokasi yang disetujui, kecuali yang id_rehabilitasi-nya sudah ada di tabel 'acara'
            $query = $this->lokasiModel->where('status', 'disetujui');
            if (!empty($excludedIds)) {
                $query->whereNotIn('id_rehabilitasi', $excludedIds);
            }
            $lokasiList = $query->findAll();
            
            return $this->response->setJSON(['status' => 'success', 'data' => $lokasiList]);
        } catch (\Exception $e) {
            log_message('error', 'Error in getApprovedLokasiData: ' . $e->getMessage());
            return $this->response->setJSON(['status' => 'error', 'message' => 'Gagal memuat data lokasi: ' . $e->getMessage()])->setStatusCode(500);
        }
    }

    public function getAcaraDataById($id)
    {
        $data = $this->acaraBeritaModel->getAcaraWithLokasiById($id); 
        if ($data) {
            return $this->response->setJSON(['status' => 'success', 'data' => $data]);
        } else {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Data tidak ditemukan.'])->setStatusCode(404);
        }
    }
 // --- Penanaman Methods ---
    public function penanaman()
    {
        $userId = session()->get('id');
        if (!$userId) {
            return redirect()->to('login')->with('error', 'Silakan login.');
        }

        $role = session()->get('role');
        if ($role === 'admin') {
            $data['penanamanList'] = $this->penanamanModel->getPenanamanWithLokasi();
        } else {
            $data['penanamanList'] = $this->penanamanModel->getLatestPenanamanByUserId($userId);
        }

        // Mengambil lokasi yang disetujui dan belum ada di tabel penanaman
        // Mengubah panggilan method ke yang benar: getAvailableLokasiForPenanamanDropdown()
        $data['lokasiApprovedList'] = $this->penanamanModel->getAvailableLokasiForPenanamanDropdown();

        return view('pageadmin/penanaman', $data);
    }

    public function simpanPenanaman()
    {
        // Daftar field untuk single file upload di Penanaman
        $fileFields = [
            'file_surat_mohon_po_blok1', 'file_ba_mon_po_blok1',
            'file_surat_mohon_po_blok2', 'file_ba_mon_po_blok2',
            'file_surat_mohon_po_blok3', 'file_ba_mon_po_blok3'
        ];

        $rules = [
            'id_rehabilitasi' => 'required|integer',
            // Rules for Blok 1
            'thn_tanam_blok1' => 'permit_empty|integer|exact_length[4]',
            'luas_tanam_ha_blok1' => 'permit_empty|numeric',
            'desa_blok1' => 'permit_empty|max_length[100]',
            'kecamatan_blok1' => 'permit_empty|max_length[100]',
            'kabupaten_blok1' => 'permit_empty|max_length[100]',
            'provinsi_blok1' => 'permit_empty|max_length[100]',
            'fungsi_kh_blok1' => 'permit_empty|max_length[255]',
            'nama_kh_blok1' => 'permit_empty|max_length[255]',
            'link_foto_blok1' => 'permit_empty|valid_url_strict',
            'mon_freq_thn_blok1' => 'permit_empty|integer',
            'no_surat_mohon_po_blok1' => 'permit_empty|max_length[100]',
            'tgl_surat_mohon_po_blok1' => 'permit_empty|valid_date',
            'file_surat_mohon_po_blok1' => [
                'rules' => 'if_exist|uploaded[file_surat_mohon_po_blok1]|max_size[file_surat_mohon_po_blok1,2048]|ext_in[file_surat_mohon_po_blok1,pdf,doc,docx]',
                'errors' => [
                    'uploaded' => 'File Surat Permohonan PO Blok 1 harus diunggah.',
                    'max_size' => 'Ukuran file Surat Permohonan PO Blok 1 terlalu besar (maksimal 2MB).',
                    'ext_in' => 'Format file Surat Permohonan PO Blok 1 tidak valid. Hanya PDF, DOC, DOCX yang diizinkan.'
                ]
            ],
            'no_ba_mon_po_blok1' => 'permit_empty|max_length[100]',
            'tgl_ba_mon_po_blok1' => 'permit_empty|valid_date',
            'file_ba_mon_po_blok1' => [
                'rules' => 'if_exist|uploaded[file_ba_mon_po_blok1]|max_size[file_ba_mon_po_blok1,2048]|ext_in[file_ba_mon_po_blok1,pdf,doc,docx]',
                'errors' => [
                    'uploaded' => 'File BA Hasil Monitoring Blok 1 harus diunggah.',
                    'max_size' => 'Ukuran file BA Hasil Monitoring Blok 1 terlalu besar (maksimal 2MB).',
                    'ext_in' => 'Format file BA Hasil Monitoring Blok 1 tidak valid. Hanya PDF, DOC, DOCX yang diizinkan.'
                ]
            ],
            // Rules for Blok 2
            'thn_tanam_blok2' => 'permit_empty|integer|exact_length[4]',
            'luas_tanam_ha_blok2' => 'permit_empty|numeric',
            'desa_blok2' => 'permit_empty|max_length[100]',
            'kecamatan_blok2' => 'permit_empty|max_length[100]',
            'kabupaten_blok2' => 'permit_empty|max_length[100]',
            'provinsi_blok2' => 'permit_empty|max_length[100]',
            'fungsi_kh_blok2' => 'permit_empty|max_length[255]',
            'nama_kh_blok2' => 'permit_empty|max_length[255]',
            'link_foto_blok2' => 'permit_empty|valid_url_strict',
            'mon_freq_thn_blok2' => 'permit_empty|integer',
            'no_surat_mohon_po_blok2' => 'permit_empty|max_length[100]',
            'tgl_surat_mohon_po_blok2' => 'permit_empty|valid_date',
            'file_surat_mohon_po_blok2' => [
                'rules' => 'if_exist|uploaded[file_surat_mohon_po_blok2]|max_size[file_surat_mohon_po_blok2,2048]|ext_in[file_surat_mohon_po_blok2,pdf,doc,docx]',
                'errors' => [
                    'uploaded' => 'File Surat Permohonan PO Blok 2 harus diunggah.',
                    'max_size' => 'Ukuran file Surat Permohonan PO Blok 2 terlalu besar (maksimal 2MB).',
                    'ext_in' => 'Format file Surat Permohonan PO Blok 2 tidak valid. Hanya PDF, DOC, DOCX yang diizinkan.'
                ]
            ],
            'no_ba_mon_po_blok2' => 'permit_empty|max_length[100]',
            'tgl_ba_mon_po_blok2' => 'permit_empty|valid_date',
            'file_ba_mon_po_blok2' => [
                'rules' => 'if_exist|uploaded[file_ba_mon_po_blok2]|max_size[file_ba_mon_po_blok2,2048]|ext_in[file_ba_mon_po_blok2,pdf,doc,docx]',
                'errors' => [
                    'uploaded' => 'File BA Hasil Monitoring Blok 2 harus diunggah.',
                    'max_size' => 'Ukuran file BA Hasil Monitoring Blok 2 terlalu besar (maksimal 2MB).',
                    'ext_in' => 'Format file BA Hasil Monitoring Blok 2 tidak valid. Hanya PDF, DOC, DOCX yang diizinkan.'
                ]
            ],
            // Rules for Blok 3
            'thn_tanam_blok3' => 'permit_empty|integer|exact_length[4]',
            'luas_tanam_ha_blok3' => 'permit_empty|numeric',
            'desa_blok3' => 'permit_empty|max_length[100]',
            'kecamatan_blok3' => 'permit_empty|max_length[100]',
            'kabupaten_blok3' => 'permit_empty|max_length[100]',
            'provinsi_blok3' => 'permit_empty|max_length[100]',
            'fungsi_kh_blok3' => 'permit_empty|max_length[255]',
            'nama_kh_blok3' => 'permit_empty|max_length[255]',
            'link_foto_blok3' => 'permit_empty|valid_url_strict',
            'mon_freq_thn_blok3' => 'permit_empty|integer',
            'no_surat_mohon_po_blok3' => 'permit_empty|max_length[100]',
            'tgl_surat_mohon_po_blok3' => 'permit_empty|valid_date',
            'file_surat_mohon_po_blok3' => [
                'rules' => 'if_exist|uploaded[file_surat_mohon_po_blok3]|max_size[file_surat_mohon_po_blok3,2048]|ext_in[file_surat_mohon_po_blok3,pdf,doc,docx]',
                'errors' => [
                    'uploaded' => 'File Surat Permohonan PO Blok 3 harus diunggah.',
                    'max_size' => 'Ukuran file Surat Permohonan PO Blok 3 terlalu besar (maksimal 2MB).',
                    'ext_in' => 'Format file Surat Permohonan PO Blok 3 tidak valid. Hanya PDF, DOC, DOCX yang diizinkan.'
                ]
            ],
            'no_ba_mon_po_blok3' => 'permit_empty|max_length[100]',
            'tgl_ba_mon_po_blok3' => 'permit_empty|valid_date',
            'file_ba_mon_po_blok3' => [
                'rules' => 'if_exist|uploaded[file_ba_mon_po_blok3]|max_size[file_ba_mon_po_blok3,2048]|ext_in[file_ba_mon_po_blok3,pdf,doc,docx]',
                'errors' => [
                    'uploaded' => 'File BA Hasil Monitoring Blok 3 harus diunggah.',
                    'max_size' => 'Ukuran file BA Hasil Monitoring Blok 3 terlalu besar (maksimal 2MB).',
                    'ext_in' => 'Format file BA Hasil Monitoring Blok 3 tidak valid. Hanya PDF, DOC, DOCX yang diizinkan.'
                ]
            ],
            'status' => 'permit_empty|in_list[diproses,lengkap,belum lengkap]',
            'catatan' => 'permit_empty|max_length[500]',
        ];

        if (!$this->validate($rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $lokasiId = $this->request->getPost('id_rehabilitasi');
        $lokasiData = $this->lokasiModel->find($lokasiId);

        if (!$lokasiData) {
            return $this->failServerError('Data Lokasi tidak ditemukan untuk ID yang dipilih.');
        }

        $data = [
            'user_id' => session()->get('id'),
            'id_rehabilitasi' => $lokasiId,

            // Data for Blok 1
            'thn_tanam_blok1' => $this->request->getPost('thn_tanam_blok1'),
            'luas_tanam_ha_blok1' => $this->request->getPost('luas_tanam_ha_blok1'),
            'desa_blok1' => $this->request->getPost('desa_blok1'),
            'kecamatan_blok1' => $this->request->getPost('kecamatan_blok1'),
            'kabupaten_blok1' => $this->request->getPost('kabupaten_blok1'),
            'provinsi_blok1' => $this->request->getPost('provinsi_blok1'),
            'fungsi_kh_blok1' => $this->request->getPost('fungsi_kh_blok1'),
            'nama_kh_blok1' => $this->request->getPost('nama_kh_blok1'),
            'link_foto_blok1' => $this->request->getPost('link_foto_blok1'),
            'mon_freq_thn_blok1' => $this->request->getPost('mon_freq_thn_blok1'),
            'no_surat_mohon_po_blok1' => $this->request->getPost('no_surat_mohon_po_blok1'),
            'tgl_surat_mohon_po_blok1' => $this->request->getPost('tgl_surat_mohon_po_blok1'),
            'no_ba_mon_po_blok1' => $this->request->getPost('no_ba_mon_po_blok1'),
            'tgl_ba_mon_po_blok1' => $this->request->getPost('tgl_ba_mon_po_blok1'),

            // Data for Blok 2
            'thn_tanam_blok2' => $this->request->getPost('thn_tanam_blok2'),
            'luas_tanam_ha_blok2' => $this->request->getPost('luas_tanam_ha_blok2'),
            'desa_blok2' => $this->request->getPost('desa_blok2'),
            'kecamatan_blok2' => $this->request->getPost('kecamatan_blok2'),
            'kabupaten_blok2' => $this->request->getPost('kabupaten_blok2'),
            'provinsi_blok2' => $this->request->getPost('provinsi_blok2'),
            'fungsi_kh_blok2' => $this->request->getPost('fungsi_kh_blok2'),
            'nama_kh_blok2' => $this->request->getPost('nama_kh_blok2'),
            'link_foto_blok2' => $this->request->getPost('link_foto_blok2'),
            'mon_freq_thn_blok2' => $this->request->getPost('mon_freq_thn_blok2'),
            'no_surat_mohon_po_blok2' => $this->request->getPost('no_surat_mohon_po_blok2'),
            'tgl_surat_mohon_po_blok2' => $this->request->getPost('tgl_surat_mohon_po_blok2'),
            'no_ba_mon_po_blok2' => $this->request->getPost('no_ba_mon_po_blok2'),
            'tgl_ba_mon_po_blok2' => $this->request->getPost('tgl_ba_mon_po_blok2'),

            // Data for Blok 3
            'thn_tanam_blok3' => $this->request->getPost('thn_tanam_blok3'),
            'luas_tanam_ha_blok3' => $this->request->getPost('luas_tanam_ha_blok3'),
            'desa_blok3' => $this->request->getPost('desa_blok3'),
            'kecamatan_blok3' => $this->request->getPost('kecamatan_blok3'),
            'kabupaten_blok3' => $this->request->getPost('kabupaten_blok3'),
            'provinsi_blok3' => $this->request->getPost('provinsi_blok3'),
            'fungsi_kh_blok3' => $this->request->getPost('fungsi_kh_blok3'),
            'nama_kh_blok3' => $this->request->getPost('nama_kh_blok3'),
            'link_foto_blok3' => $this->request->getPost('link_foto_blok3'),
            'mon_freq_thn_blok3' => $this->request->getPost('mon_freq_thn_blok3'),
            'no_surat_mohon_po_blok3' => $this->request->getPost('no_surat_mohon_po_blok3'),
            'tgl_surat_mohon_po_blok3' => $this->request->getPost('tgl_surat_mohon_po_blok3'),
            'no_ba_mon_po_blok3' => $this->request->getPost('no_ba_mon_po_blok3'),
            'tgl_ba_mon_po_blok3' => $this->request->getPost('tgl_ba_mon_po_blok3'),

            // Set initial status to 'diproses'
            'status' => 'diproses',
            'catatan' => null,
        ];

        // Handle file uploads for Penanaman
        foreach ($fileFields as $field) {
            $file = $this->request->getFile($field);
            if ($file && $file->isValid() && !$file->hasMoved()) {
                $newName = $file->getRandomName();
                $file->move(WRITEPATH . 'uploads', $newName);
                $data[$field] = $newName;
            } else {
                $data[$field] = null;
            }
        }

        try {
            if ($this->penanamanModel->insert($data)) {
                $newId = $this->penanamanModel->getInsertID();
                $newData = $this->penanamanModel->getPenanamanWithLokasi($newId);
                return $this->respondCreated(['status' => 'success', 'message' => 'Data penanaman berhasil disimpan.', 'data' => $newData]);
            } else {
                return $this->failServerError('Gagal menyimpan data penanaman.', $this->penanamanModel->errors());
            }
        } catch (\Exception $e) {
            log_message('error', 'Error saat menyimpan data penanaman: ' . $e->getMessage());
            return $this->failServerError('Terjadi kesalahan saat menyimpan data: ' . $e->getMessage());
        }
    }

    public function updatePenanaman($id)
    {
        // Daftar field untuk single file upload di Penanaman
        $fileFields = [
            'file_surat_mohon_po_blok1', 'file_ba_mon_po_blok1',
            'file_surat_mohon_po_blok2', 'file_ba_mon_po_blok2',
            'file_surat_mohon_po_blok3', 'file_ba_mon_po_blok3'
        ];

        $oldData = $this->penanamanModel->find($id);
        if (!$oldData) {
            return $this->failNotFound('Data penanaman tidak ditemukan.');
        }

        $rules = [
            'id_rehabilitasi' => 'permit_empty|integer',
            // Rules for Blok 1
            'thn_tanam_blok1' => 'permit_empty|integer|exact_length[4]',
            'luas_tanam_ha_blok1' => 'permit_empty|numeric',
            'desa_blok1' => 'permit_empty|max_length[100]',
            'kecamatan_blok1' => 'permit_empty|max_length[100]',
            'kabupaten_blok1' => 'permit_empty|max_length[100]',
            'provinsi_blok1' => 'permit_empty|max_length[100]',
            'fungsi_kh_blok1' => 'permit_empty|max_length[255]',
            'nama_kh_blok1' => 'permit_empty|max_length[255]',
            'link_foto_blok1' => 'permit_empty|valid_url_strict',
            'mon_freq_thn_blok1' => 'permit_empty|integer',
            'no_surat_mohon_po_blok1' => 'permit_empty|max_length[100]',
            'tgl_surat_mohon_po_blok1' => 'permit_empty|valid_date',
            'file_surat_mohon_po_blok1' => [
                'rules' => 'if_exist|max_size[file_surat_mohon_po_blok1,2048]|ext_in[file_surat_mohon_po_blok1,pdf,doc,docx]',
                'errors' => [
                    'max_size' => 'Ukuran file Surat Permohonan PO Blok 1 terlalu besar (maksimal 2MB).',
                    'ext_in' => 'Format file Surat Permohonan PO Blok 1 tidak valid. Hanya PDF, DOC, DOCX yang diizinkan.'
                ]
            ],
            'no_ba_mon_po_blok1' => 'permit_empty|max_length[100]',
            'tgl_ba_mon_po_blok1' => 'permit_empty|valid_date',
            'file_ba_mon_po_blok1' => [
                'rules' => 'if_exist|max_size[file_ba_mon_po_blok1,2048]|ext_in[file_ba_mon_po_blok1,pdf,doc,docx]',
                'errors' => [
                    'max_size' => 'Ukuran file BA Hasil Monitoring Blok 1 terlalu besar (maksimal 2MB).',
                    'ext_in' => 'Format file BA Hasil Monitoring Blok 1 tidak valid. Hanya PDF, DOC, DOCX yang diizinkan.'
                ]
            ],
            // Rules for Blok 2
            'thn_tanam_blok2' => 'permit_empty|integer|exact_length[4]',
            'luas_tanam_ha_blok2' => 'permit_empty|numeric',
            'desa_blok2' => 'permit_empty|max_length[100]',
            'kecamatan_blok2' => 'permit_empty|max_length[100]',
            'kabupaten_blok2' => 'permit_empty|max_length[100]',
            'provinsi_blok2' => 'permit_empty|max_length[100]',
            'fungsi_kh_blok2' => 'permit_empty|max_length[255]',
            'nama_kh_blok2' => 'permit_empty|max_length[255]',
            'link_foto_blok2' => 'permit_empty|valid_url_strict',
            'mon_freq_thn_blok2' => 'permit_empty|integer',
            'no_surat_mohon_po_blok2' => 'permit_empty|max_length[100]',
            'tgl_surat_mohon_po_blok2' => 'permit_empty|valid_date',
            'file_surat_mohon_po_blok2' => [
                'rules' => 'if_exist|max_size[file_surat_mohon_po_blok2,2048]|ext_in[file_surat_mohon_po_blok2,pdf,doc,docx]',
                'errors' => [
                    'max_size' => 'Ukuran file Surat Permohonan PO Blok 2 terlalu besar (maksimal 2MB).',
                    'ext_in' => 'Format file Surat Permohonan PO Blok 2 tidak valid. Hanya PDF, DOC, DOCX yang diizinkan.'
                ]
            ],
            'no_ba_mon_po_blok2' => 'permit_empty|max_length[100]',
            'tgl_ba_mon_po_blok2' => 'permit_empty|valid_date',
            'file_ba_mon_po_blok2' => [
                'rules' => 'if_exist|max_size[file_ba_mon_po_blok2,2048]|ext_in[file_ba_mon_po_blok2,pdf,doc,docx]',
                'errors' => [
                    'max_size' => 'Ukuran file BA Hasil Monitoring Blok 2 terlalu besar (maksimal 2MB).',
                    'ext_in' => 'Format file BA Hasil Monitoring Blok 2 tidak valid. Hanya PDF, DOC, DOCX yang diizinkan.'
                ]
            ],
            // Rules for Blok 3
            'thn_tanam_blok3' => 'permit_empty|integer|exact_length[4]',
            'luas_tanam_ha_blok3' => 'permit_empty|numeric',
            'desa_blok3' => 'permit_empty|max_length[100]',
            'kecamatan_blok3' => 'permit_empty|max_length[100]',
            'kabupaten_blok3' => 'permit_empty|max_length[100]',
            'provinsi_blok3' => 'permit_empty|max_length[100]',
            'fungsi_kh_blok3' => 'permit_empty|max_length[255]',
            'nama_kh_blok3' => 'permit_empty|max_length[255]',
            'link_foto_blok3' => 'permit_empty|valid_url_strict',
            'mon_freq_thn_blok3' => 'permit_empty|integer',
            'no_surat_mohon_po_blok3' => 'permit_empty|max_length[100]',
            'tgl_surat_mohon_po_blok3' => 'permit_empty|valid_date',
            'file_surat_mohon_po_blok3' => [
                'rules' => 'if_exist|max_size[file_surat_mohon_po_blok3,2048]|ext_in[file_surat_mohon_po_blok3,pdf,doc,docx]',
                'errors' => [
                    'max_size' => 'Ukuran file Surat Permohonan PO Blok 3 terlalu besar (maksimal 2MB).',
                    'ext_in' => 'Format file Surat Permohonan PO Blok 3 tidak valid. Hanya PDF, DOC, DOCX yang diizinkan.'
                ]
            ],
            'no_ba_mon_po_blok3' => 'permit_empty|max_length[100]',
            'tgl_ba_mon_po_blok3' => 'permit_empty|valid_date',
            'file_ba_mon_po_blok3' => [
                'rules' => 'if_exist|max_size[file_ba_mon_po_blok3,2048]|ext_in[file_ba_mon_po_blok3,pdf,doc,docx]',
                'errors' => [
                    'max_size' => 'Ukuran file BA Hasil Monitoring Blok 3 terlalu besar (maksimal 2MB).',
                    'ext_in' => 'Format file BA Hasil Monitoring Blok 3 tidak valid. Hanya PDF, DOC, DOCX yang diizinkan.'
                ]
            ],
            'status' => 'permit_empty|in_list[diproses,lengkap,belum lengkap]',
            'catatan' => 'permit_empty|max_length[500]',
        ];

        // Conditionally add 'penanaman_id_dropdown' rule if it's expected to be sent
        if (session()->get('role') === 'admin' || $oldData['status'] !== 'belum lengkap') {
             $rules['id_rehabilitasi'] = 'required|integer'; // Make it required if it's editable
        }

        if (!$this->validate($rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $dataToUpdate = [
            // Data for Blok 1
            'thn_tanam_blok1' => $this->request->getPost('thn_tanam_blok1'),
            'luas_tanam_ha_blok1' => $this->request->getPost('luas_tanam_ha_blok1'),
            'desa_blok1' => $this->request->getPost('desa_blok1'),
            'kecamatan_blok1' => $this->request->getPost('kecamatan_blok1'),
            'kabupaten_blok1' => $this->request->getPost('kabupaten_blok1'),
            'provinsi_blok1' => $this->request->getPost('provinsi_blok1'),
            'fungsi_kh_blok1' => $this->request->getPost('fungsi_kh_blok1'),
            'nama_kh_blok1' => $this->request->getPost('nama_kh_blok1'),
            'link_foto_blok1' => $this->request->getPost('link_foto_blok1'),
            'mon_freq_thn_blok1' => $this->request->getPost('mon_freq_thn_blok1'),
            'no_surat_mohon_po_blok1' => $this->request->getPost('no_surat_mohon_po_blok1'),
            'tgl_surat_mohon_po_blok1' => $this->request->getPost('tgl_surat_mohon_po_blok1'),
            'no_ba_mon_po_blok1' => $this->request->getPost('no_ba_mon_po_blok1'),
            'tgl_ba_mon_po_blok1' => $this->request->getPost('tgl_ba_mon_po_blok1'),

            // Data for Blok 2
            'thn_tanam_blok2' => $this->request->getPost('thn_tanam_blok2'),
            'luas_tanam_ha_blok2' => $this->request->getPost('luas_tanam_ha_blok2'),
            'desa_blok2' => $this->request->getPost('desa_blok2'),
            'kecamatan_blok2' => $this->request->getPost('kecamatan_blok2'),
            'kabupaten_blok2' => $this->request->getPost('kabupaten_blok2'),
            'provinsi_blok2' => $this->request->getPost('provinsi_blok2'),
            'fungsi_kh_blok2' => $this->request->getPost('fungsi_kh_blok2'),
            'nama_kh_blok2' => $this->request->getPost('nama_kh_blok2'),
            'link_foto_blok2' => $this->request->getPost('link_foto_blok2'),
            'mon_freq_thn_blok2' => $this->request->getPost('mon_freq_thn_blok2'),
            'no_surat_mohon_po_blok2' => $this->request->getPost('no_surat_mohon_po_blok2'),
            'tgl_surat_mohon_po_blok2' => $this->request->getPost('tgl_surat_mohon_po_blok2'),
            'no_ba_mon_po_blok2' => $this->request->getPost('no_ba_mon_po_blok2'),
            'tgl_ba_mon_po_blok2' => $this->request->getPost('tgl_ba_mon_po_blok2'),

            // Data for Blok 3
            'thn_tanam_blok3' => $this->request->getPost('thn_tanam_blok3'),
            'luas_tanam_ha_blok3' => $this->request->getPost('luas_tanam_ha_blok3'),
            'desa_blok3' => $this->request->getPost('desa_blok3'),
            'kecamatan_blok3' => $this->request->getPost('kecamatan_blok3'),
            'kabupaten_blok3' => $this->request->getPost('kabupaten_blok3'),
            'provinsi_blok3' => $this->request->getPost('provinsi_blok3'),
            'fungsi_kh_blok3' => $this->request->getPost('fungsi_kh_blok3'),
            'nama_kh_blok3' => $this->request->getPost('nama_kh_blok3'),
            'link_foto_blok3' => $this->request->getPost('link_foto_blok3'),
            'mon_freq_thn_blok3' => $this->request->getPost('mon_freq_thn_blok3'),
            'no_surat_mohon_po_blok3' => $this->request->getPost('no_surat_mohon_po_blok3'),
            'tgl_surat_mohon_po_blok3' => $this->request->getPost('tgl_surat_mohon_po_blok3'),
            'no_ba_mon_po_blok3' => $this->request->getPost('no_ba_mon_po_blok3'),
            'tgl_ba_mon_po_blok3' => $this->request->getPost('tgl_ba_mon_po_blok3'),
        ];

        // Only allow id_rehabilitasi to be updated by admin, or if user is revising 'belum lengkap' data
        if (session()->get('role') === 'admin' || $oldData['status'] !== 'belum lengkap') {
             $lokasiIdFromDropdown = $this->request->getPost('id_rehabilitasi');
             if ($lokasiIdFromDropdown) {
                 $dataToUpdate['id_rehabilitasi'] = $lokasiIdFromDropdown;
             }
        }

        if (session()->get('role') === 'admin') {
            $dataToUpdate['status'] = $this->request->getPost('status');
            $dataToUpdate['catatan'] = $this->request->getPost('catatan');
        } elseif ($oldData['status'] === 'belum lengkap') {
            $dataToUpdate['status'] = 'diproses';
            $dataToUpdate['catatan'] = null;
        } else {
            unset($dataToUpdate['status']);
            unset($dataToUpdate['catatan']);
        }

        foreach ($fileFields as $field) {
            $file = $this->request->getFile($field);
            if ($file && $file->isValid() && !$file->hasMoved()) {
                if (!empty($oldData[$field]) && file_exists(WRITEPATH . 'uploads/' . $oldData[$field])) {
                    unlink(WRITEPATH . 'uploads/' . $oldData[$field]);
                }
                $newName = $file->getRandomName();
                $file->move(WRITEPATH . 'uploads', $newName);
                $dataToUpdate[$field] = $newName;
            } else if ($this->request->getPost($field . '_clear')) {
                if (!empty($oldData[$field]) && file_exists(WRITEPATH . 'uploads/' . $oldData[$field])) {
                    unlink(WRITEPATH . 'uploads/' . $oldData[$field]);
                }
                $dataToUpdate[$field] = null;
            } else {
                unset($dataToUpdate[$field]);
            }
        }

        try {
            if ($this->penanamanModel->update($id, $dataToUpdate)) {
                $updatedData = $this->penanamanModel->getPenanamanWithLokasi($id);
                return $this->respondUpdated(['status' => 'success', 'message' => 'Data penanaman berhasil diperbarui.', 'data' => $updatedData]);
            }
            else {return $this->failServerError('Gagal memperbarui data penanaman.', implode(', ', $this->penanamanModel->errors()));
            }
        } catch (\Exception $e) {
            log_message('error', 'Error saat memperbarui data penanaman: ' . $e->getMessage());
            return $this->failServerError('Terjadi kesalahan saat memperbarui data: ' . $e->getMessage());
        }
    }

    public function getPenanamanDataById($id)
    {
        // Corrected: Use getPenanamanWithLokasi method from PenanamanModel
        $data = $this->penanamanModel->getPenanamanWithLokasi($id);
        if ($data) {
            return $this->response->setJSON(['status' => 'success', 'data' => $data]);
        } else {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Data tidak ditemukan.'])->setStatusCode(404);
        }
    }

    public function profile() 
      { 
        return view('pageadmin/profile'); 
      }
  
 

    public function pemeliharaan1()
{
    $userId = session()->get('id');
    if (!$userId) {
        return redirect()->to('login')->with('error', 'Silakan login.');
    }

    $role = session()->get('role');
    if ($role === 'admin') {
        $data['pemeliharaanList'] = $this->pemeliharaan1Model->getPemeliharaan1WithRelatedData();
    } else {
        $data['pemeliharaanList'] = $this->pemeliharaan1Model->getLatestPemeliharaan1ByUserId($userId);
    }

    // Ubah baris ini untuk memanggil metode yang benar
    $data['penanamanApprovedList'] = $this->pemeliharaan1Model->getAvailablePenanamanForPemeliharaanDropdown();

    return view('pageadmin/pemeliharaan1', $data);
}

   
    public function simpanPemeliharaan1()
    {
        // Daftar field untuk single file upload
        $fileFields = [
            'blok1_file_surat_permohonan_monitoring',
            'blok2_file_surat_permohonan_monitoring',
            'blok3_file_surat_permohonan_monitoring'
        ];
        // Daftar field untuk multiple file upload (BA Hasil Monitoring)
        $multiFileFields = [
            'blok1_file_ba_hasil_monitoring',
            'blok2_file_ba_hasil_monitoring',
            'blok3_file_ba_hasil_monitoring'
        ];

        // Aturan validasi untuk semua field
        $rules = [
            'penanaman_id_dropdown' => 'required|integer', // ID Penanaman dari dropdown
            'blok1_tahun_pelaksanaan_p1' => 'permit_empty|integer|min_length[4]|max_length[4]', // Memastikan format tahun 4 digit
            'blok1_luas_ha_p1' => 'permit_empty|numeric|greater_than_equal_to[0]',
            'blok1_link_foto_geotagging_p1' => 'permit_empty|valid_url_strict',
            'blok1_jumlah_monitoring_p1' => 'permit_empty|max_length[50]',
            'blok1_no_surat_permohonan_monitoring' => 'permit_empty|max_length[100]',
            'blok1_tgl_surat_permohonan_monitoring' => 'permit_empty|valid_date',
            'blok1_file_surat_permohonan_monitoring' => [
                'rules' => 'permit_empty|ext_in[blok1_file_surat_permohonan_monitoring,pdf]|max_size[blok1_file_surat_permohonan_monitoring,10240]', // Menggunakan aturan bawaan CI
                'errors' => [
                    'ext_in' => 'File Surat Permohonan Monitoring Blok I harus berekstensi PDF.',
                    'max_size' => 'Ukuran File Surat Permohonan Monitoring Blok I terlalu besar. Maksimal 10MB.'
                ]
            ],
            'blok1_no_ba_hasil_monitoring' => 'permit_empty|max_length[100]',
            'blok1_tgl_ba_hasil_monitoring' => 'permit_empty|valid_date',
            'blok1_file_ba_hasil_monitoring.*' => [ // Perhatikan penggunaan `.*` untuk array file
                'rules' => 'permit_empty|ext_in[blok1_file_ba_hasil_monitoring,pdf]|max_size[blok1_file_ba_hasil_monitoring,10240]', // Menggunakan aturan bawaan CI
                'errors' => [
                    'ext_in' => 'Semua File BA Hasil Monitoring Blok I harus berekstensi PDF.',
                    'max_size' => 'Ukuran setiap File BA Hasil Monitoring Blok I terlalu besar. Maksimal 10MB per file.'
                ]
            ],

            'blok2_tahun_pelaksanaan_p1' => 'permit_empty|integer|min_length[4]|max_length[4]',
            'blok2_luas_ha_p1' => 'permit_empty|numeric|greater_than_equal_to[0]',
            'blok2_link_foto_geotagging_p1' => 'permit_empty|valid_url_strict',
            'blok2_jumlah_monitoring_p1' => 'permit_empty|max_length[50]',
            'blok2_no_surat_permohonan_monitoring' => 'permit_empty|max_length[100]',
            'blok2_tgl_surat_permohonan_monitoring' => 'permit_empty|valid_date',
            'blok2_file_surat_permohonan_monitoring' => [
                'rules' => 'permit_empty|ext_in[blok2_file_surat_permohonan_monitoring,pdf]|max_size[blok2_file_surat_permohonan_monitoring,10240]',
                'errors' => [
                    'ext_in' => 'File Surat Permohonan Monitoring Blok II harus berekstensi PDF.',
                    'max_size' => 'Ukuran File Surat Permohonan Monitoring Blok II terlalu besar. Maksimal 10MB.'
                ]
            ],
            'blok2_no_ba_hasil_monitoring' => 'permit_empty|max_length[100]',
            'blok2_tgl_ba_hasil_monitoring' => 'permit_empty|valid_date',
            'blok2_file_ba_hasil_monitoring.*' => [
                'rules' => 'permit_empty|ext_in[blok2_file_ba_hasil_monitoring,pdf]|max_size[blok2_file_ba_hasil_monitoring,10240]',
                'errors' => [
                    'ext_in' => 'Semua File BA Hasil Monitoring Blok II harus berekstensi PDF.',
                    'max_size' => 'Ukuran setiap File BA Hasil Monitoring Blok II terlalu besar. Maksimal 10MB per file.'
                ]
            ],

            'blok3_tahun_pelaksanaan_p1' => 'permit_empty|integer|min_length[4]|max_length[4]',
            'blok3_luas_ha_p1' => 'permit_empty|numeric|greater_than_equal_to[0]',
            'blok3_link_foto_geotagging_p1' => 'permit_empty|valid_url_strict',
            'blok3_jumlah_monitoring_p1' => 'permit_empty|max_length[50]',
            'blok3_no_surat_permohonan_monitoring' => 'permit_empty|max_length[100]', // Ganti ini dari blok3_no_surat_mohon_po_blok3 jika itu typo
            'blok3_tgl_surat_permohonan_monitoring' => 'permit_empty|valid_date', // Ganti ini dari blok3_tgl_surat_mohon_po_blok3 jika itu typo
            'blok3_file_surat_permohonan_monitoring' => [
                'rules' => 'permit_empty|ext_in[blok3_file_surat_permohonan_monitoring,pdf]|max_size[blok3_file_surat_permohonan_monitoring,10240]',
                'errors' => [
                    'ext_in' => 'File Surat Permohonan Monitoring Blok III harus berekstensi PDF.',
                    'max_size' => 'Ukuran File Surat Permohonan Monitoring Blok III terlalu besar. Maksimal 10MB.'
                ]
            ],
            'blok3_no_ba_hasil_monitoring' => 'permit_empty|max_length[100]',
            'blok3_tgl_ba_hasil_monitoring' => 'permit_empty|valid_date',
            'blok3_file_ba_hasil_monitoring.*' => [
                'rules' => 'permit_empty|ext_in[blok3_file_ba_hasil_monitoring,pdf]|max_size[blok3_file_ba_hasil_monitoring,10240]',
                'errors' => [
                    'ext_in' => 'Semua File BA Hasil Monitoring Blok III harus berekstensi PDF.',
                    'max_size' => 'Ukuran setiap File BA Hasil Monitoring Blok III terlalu besar. Maksimal 10MB per file.'
                ]
            ],
            'catatan' => 'permit_empty|max_length[500]',
        ];

        // Jalankan validasi
        if (!$this->validate($rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        // Ambil penanaman_id dari dropdown
        $penanamanId = $this->request->getPost('penanaman_id_dropdown');
        // Ambil data penanaman untuk mendapatkan id_rehabilitasi
        $penanamanData = $this->penanamanModel->find($penanamanId);

        if (!$penanamanData) {
            return $this->failServerError('Data Penanaman tidak ditemukan untuk ID yang dipilih.');
        }

        // Siapkan data untuk disimpan
        $data = [
            'user_id' => session()->get('id'),
            'penanaman_id' => $penanamanId,
            'id_rehabilitasi' => $penanamanData['id_rehabilitasi'], // Ambil id_rehabilitasi dari data penanaman

            'blok1_tahun_pelaksanaan_p1' => $this->request->getPost('blok1_tahun_pelaksanaan_p1'),
            'blok1_luas_ha_p1' => $this->request->getPost('blok1_luas_ha_p1'),
            'blok1_link_foto_geotagging_p1' => $this->request->getPost('blok1_link_foto_geotagging_p1'),
            'blok1_jumlah_monitoring_p1' => $this->request->getPost('blok1_jumlah_monitoring_p1'),
            'blok1_no_surat_permohonan_monitoring' => $this->request->getPost('blok1_no_surat_permohonan_monitoring'),
            'blok1_tgl_surat_permohonan_monitoring' => $this->request->getPost('blok1_tgl_surat_permohonan_monitoring'),
            'blok1_no_ba_hasil_monitoring' => $this->request->getPost('blok1_no_ba_hasil_monitoring'),
            'blok1_tgl_ba_hasil_monitoring' => $this->request->getPost('blok1_tgl_ba_hasil_monitoring'),

            'blok2_tahun_pelaksanaan_p1' => $this->request->getPost('blok2_tahun_pelaksanaan_p1'),
            'blok2_luas_ha_p1' => $this->request->getPost('blok2_luas_ha_p1'),
            'blok2_link_foto_geotagging_p1' => $this->request->getPost('blok2_link_foto_geotagging_p1'),
            'blok2_jumlah_monitoring_p1' => $this->request->getPost('blok2_jumlah_monitoring_p1'),
            'blok2_no_surat_permohonan_monitoring' => $this->request->getPost('blok2_no_surat_permohonan_monitoring'),
            'blok2_tgl_surat_permohonan_monitoring' => $this->request->getPost('blok2_tgl_surat_permohonan_monitoring'),
            'blok2_no_ba_hasil_monitoring' => $this->request->getPost('blok2_no_ba_hasil_monitoring'),
            'blok2_tgl_ba_hasil_monitoring' => $this->request->getPost('blok2_tgl_ba_hasil_monitoring'),

            'blok3_tahun_pelaksanaan_p1' => $this->request->getPost('blok3_tahun_pelaksanaan_p1'),
            'blok3_luas_ha_p1' => $this->request->getPost('blok3_luas_ha_p1'),
            'blok3_link_foto_geotagging_p1' => $this->request->getPost('blok3_link_foto_geotagging_p1'),
            'blok3_jumlah_monitoring_p1' => $this->request->getPost('blok3_jumlah_monitoring_p1'),
            // Memastikan nama field di sini sesuai dengan yang ada di $rules jika Anda mengubahnya
            'blok3_no_surat_permohonan_monitoring' => $this->request->getPost('blok3_no_surat_permohonan_monitoring'),
            'blok3_tgl_surat_permohonan_monitoring' => $this->request->getPost('blok3_tgl_surat_permohonan_monitoring'),
            'blok3_no_ba_hasil_monitoring' => $this->request->getPost('blok3_no_ba_hasil_monitoring'),
            'blok3_tgl_ba_hasil_monitoring' => $this->request->getPost('blok3_tgl_ba_hasil_monitoring'),

            'status' => 'diproses', // Status default saat pertama kali disimpan
            'catatan' => null, // Catatan kosong saat pertama kali disimpan
        ];

        // Handle single file uploads
        foreach ($fileFields as $field) {
            $file = $this->request->getFile($field);
            if ($file && $file->isValid() && !$file->hasMoved()) {
                $newName = $file->getRandomName();
                $file->move(WRITEPATH . 'uploads', $newName);
                $data[$field] = $newName;
            } else {
                // Jika file tidak valid atau tidak diunggah, pastikan kolom di database menjadi null
                // Penting untuk kasus update dimana file lama mungkin ingin dihapus atau tidak diubah
                // atau pada kasus tambah data dimana file memang opsional.
                // Jika ada file lama yang ingin dipertahankan saat update,
                // Anda perlu menambahkan logika untuk memeriksa apakah ini update
                // dan mempertahankan nama file lama jika tidak ada file baru diunggah.
                $data[$field] = null;
            }
        }

        // Handle multiple file uploads for BA Hasil Monitoring
        foreach ($multiFileFields as $field) {
            $files = $this->request->getFiles($field);
            $uploadedFileNames = [];
            // Pastikan $files ada dan itu adalah array of UploadedFile objects
            if ($files && isset($files[$field]) && is_array($files[$field])) {
                foreach ($files[$field] as $file) {
                    if ($file->isValid() && !$file->hasMoved()) {
                        $newName = $file->getRandomName();
                        $file->move(WRITEPATH . 'uploads', $newName);
                        $uploadedFileNames[] = $newName;
                    }
                }
            }
            $data[$field] = json_encode($uploadedFileNames); // Simpan sebagai JSON string
        }

        try {
            if ($this->pemeliharaan1Model->insert($data)) {
                $newId = $this->pemeliharaan1Model->getInsertID();
                // Ambil data yang baru disimpan dengan informasi terkait untuk respon
                $newData = $this->pemeliharaan1Model->getLatestPemeliharaan1ById($newId);
                return $this->respondCreated(['status' => 'success', 'message' => 'Data pemeliharaan berhasil disimpan.', 'data' => $newData]);
            } else {
                return $this->failServerError('Gagal menyimpan data pemeliharaan.', $this->pemeliharaan1Model->errors());
            }
        } catch (\Exception $e) {
            log_message('error', 'Error saat menyimpan data pemeliharaan: ' . $e->getMessage());
            return $this->failServerError('Terjadi kesalahan saat menyimpan data: ' . $e->getMessage());
        }
    }

public function updatePemeliharaan1($id = null)
    {
        // Pastikan pengguna sudah login
        if (!session()->get('logged_in')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Anda harus login untuk melakukan aksi ini.']);
        }

        $existingData = $this->pemeliharaan1Model->find($id);
        if (!$existingData) {
            return $this->response->setJSON(['success' => false, 'message' => 'Data tidak ditemukan.']);
        }

        $rules = [
            'penanaman_id_dropdown' => 'permit_empty|integer',
            'blok1_tahun_pelaksanaan_p1' => [
                'rules' => 'permit_empty|integer|exact_length[4]',
                'errors' => [
                    'integer' => 'Bidang Tahun Pelaksanaan Blok I harus berupa angka.',
                    'exact_length' => 'Bidang Tahun Pelaksanaan Blok I harus berupa tahun 4 digit.'
                ]
            ],
            'blok1_luas_ha_p1' => 'permit_empty|numeric|greater_than_equal_to[0]',
            'blok1_link_foto_geotagging_p1' => 'permit_empty|valid_url_strict',
            'blok1_jumlah_monitoring_p1' => 'permit_empty|max_length[50]',
            'blok1_no_surat_permohonan_monitoring' => 'permit_empty|max_length[100]',
            'blok1_tgl_surat_permohonan_monitoring' => 'permit_empty|valid_date',
            'blok1_file_surat_permohonan_monitoring' => [
                'rules' => 'if_exist|uploaded[blok1_file_surat_permohonan_monitoring]|max_size[blok1_file_surat_permohonan_monitoring,10240]|ext_in[blok1_file_surat_permohonan_monitoring,pdf,doc,docx]',
                'errors' => [
                    'uploaded' => 'File Surat Permohonan Monitoring Blok I harus diunggah.',
                    'max_size' => 'Ukuran file Surat Permohonan Monitoring Blok I terlalu besar (maksimal 10MB).',
                    'ext_in' => 'Format file Surat Permohonan Monitoring Blok I tidak valid. Hanya PDF, DOC, DOCX yang diizinkan.'
                ]
            ],
            'blok1_no_ba_hasil_monitoring' => 'permit_empty|max_length[100]',
            'blok1_tgl_ba_hasil_monitoring' => 'permit_empty|valid_date',
            'blok1_file_ba_hasil_monitoring.*' => [
                'rules' => 'if_exist|max_size[blok1_file_ba_hasil_monitoring,10240]|ext_in[blok1_file_ba_hasil_monitoring,pdf,doc,docx]',
                'errors' => [
                    'max_size' => 'Ukuran setiap file BA Hasil Monitoring Blok I terlalu besar (maksimal 10MB per file).',
                    'ext_in' => 'Format file BA Hasil Monitoring Blok I tidak valid. Hanya PDF, DOC, DOCX yang diizinkan.'
                ]
            ],

            // PERUBAHAN DI SINI: blok2_tahun_pelaksanaan_p1 hanya permit_empty
            'blok2_tahun_pelaksanaan_p1' => 'permit_empty', 
            'blok2_luas_ha_p1' => 'permit_empty|numeric|greater_than_equal_to[0]',
            'blok2_link_foto_geotagging_p1' => 'permit_empty|valid_url_strict',
            'blok2_jumlah_monitoring_p1' => 'permit_empty|max_length[50]',
            'blok2_no_surat_permohonan_monitoring' => 'permit_empty|max_length[100]',
            'blok2_tgl_surat_permohonan_monitoring' => 'permit_empty|valid_date',
            'blok2_file_surat_permohonan_monitoring' => [
                'rules' => 'if_exist|uploaded[blok2_file_surat_permohonan_monitoring]|max_size[blok2_file_surat_permohonan_monitoring,10240]|ext_in[blok2_file_surat_permohonan_monitoring,pdf,doc,docx]',
                'errors' => [
                    'uploaded' => 'File Surat Permohonan Monitoring Blok II harus diunggah.',
                    'max_size' => 'Ukuran file Surat Permohonan Monitoring Blok II terlalu besar (maksimal 10MB).',
                    'ext_in' => 'Format file Surat Permohonan Monitoring Blok II tidak valid. Hanya PDF, DOC, DOCX yang diizinkan.'
                ]
            ],
            'blok2_no_ba_hasil_monitoring' => 'permit_empty|max_length[100]',
            'blok2_tgl_ba_hasil_monitoring' => 'permit_empty|valid_date',
            'blok2_file_ba_hasil_monitoring.*' => [
                'rules' => 'if_exist|max_size[blok2_file_ba_hasil_monitoring,10240]|ext_in[blok2_file_ba_hasil_monitoring,pdf,doc,docx]',
                'errors' => [
                    'max_size' => 'Ukuran setiap file BA Hasil Monitoring Blok II terlalu besar (maksimal 10MB per file).',
                    'ext_in' => 'Format file BA Hasil Monitoring Blok II tidak valid. Hanya PDF, DOC, DOCX yang diizinkan.'
                ]
            ],

            // PERUBAHAN DI SINI: blok3_tahun_pelaksanaan_p1 hanya permit_empty
            'blok3_tahun_pelaksanaan_p1' => 'permit_empty',
            'blok3_luas_ha_p1' => 'permit_empty|numeric|greater_than_equal_to[0]',
            'blok3_link_foto_geotagging_p1' => 'permit_empty|valid_url_strict',
            'blok3_jumlah_monitoring_p1' => 'permit_empty|max_length[50]',
            'blok3_no_surat_permohonan_monitoring' => 'permit_empty|max_length[100]',
            'blok3_tgl_surat_permohonan_monitoring' => 'permit_empty|valid_date',
            'blok3_file_surat_permohonan_monitoring' => [
                'rules' => 'if_exist|uploaded[blok3_file_surat_permohonan_monitoring]|max_size[blok3_file_surat_permohonan_monitoring,10240]|ext_in[blok3_file_surat_permohonan_monitoring,pdf,doc,docx]',
                'errors' => [
                    'uploaded' => 'File Surat Permohonan Monitoring Blok III harus diunggah.',
                    'max_size' => 'Ukuran file Surat Permohonan Monitoring Blok III terlalu besar (maksimal 10MB).',
                    'ext_in' => 'Format file Surat Permohonan Monitoring Blok III tidak valid. Hanya PDF, DOC, DOCX yang diizinkan.'
                ]
            ],
            'blok3_no_ba_hasil_monitoring' => 'permit_empty|max_length[100]',
            'blok3_tgl_ba_hasil_monitoring' => 'permit_empty|valid_date',
            'blok3_file_ba_hasil_monitoring.*' => [
                'rules' => 'if_exist|max_size[blok3_file_ba_hasil_monitoring,10240]|ext_in[blok3_file_ba_hasil_monitoring,pdf,doc,docx]',
                'errors' => [
                    'max_size' => 'Ukuran setiap file BA Hasil Monitoring Blok III terlalu besar (maksimal 10MB per file).',
                    'ext_in' => 'Format file BA Hasil Monitoring Blok III tidak valid. Hanya PDF, DOC, DOCX yang diizinkan.'
                ]
            ],
            'catatan' => 'permit_empty|max_length[500]',
        ];

        // Secara kondisional tambahkan aturan untuk 'penanaman_id_dropdown'
        if (session()->get('role') === 'admin' || $existingData['status'] !== 'belum lengkap') {
            $rules['penanaman_id_dropdown'] = 'required|integer';
        }

        // --- VALIDASI DI SINI ---
        if (!$this->validate($rules)) {
            return $this->response->setJSON(['success' => false, 'errors' => $this->validator->getErrors()]);
        }

        $dataToUpdate = [
            'blok1_tahun_pelaksanaan_p1' => $this->request->getPost('blok1_tahun_pelaksanaan_p1'),
            'blok1_luas_ha_p1' => $this->request->getPost('blok1_luas_ha_p1'),
            'blok1_link_foto_geotagging_p1' => $this->request->getPost('blok1_link_foto_geotagging_p1'),
            'blok1_jumlah_monitoring_p1' => $this->request->getPost('blok1_jumlah_monitoring_p1'),
            'blok1_no_surat_permohonan_monitoring' => $this->request->getPost('blok1_no_surat_permohonan_monitoring'),
            'blok1_tgl_surat_permohonan_monitoring' => $this->request->getPost('blok1_tgl_surat_permohonan_monitoring'),
            'blok1_no_ba_hasil_monitoring' => $this->request->getPost('blok1_no_ba_hasil_monitoring'),
            'blok1_tgl_ba_hasil_monitoring' => $this->request->getPost('blok1_tgl_ba_hasil_monitoring'),

            'blok2_tahun_pelaksanaan_p1' => $this->request->getPost('blok2_tahun_pelaksanaan_p1'),
            'blok2_luas_ha_p1' => $this->request->getPost('blok2_luas_ha_p1'),
            'blok2_link_foto_geotagging_p1' => $this->request->getPost('blok2_link_foto_geotagging_p1'),
            'blok2_jumlah_monitoring_p1' => $this->request->getPost('blok2_jumlah_monitoring_p1'),
            'blok2_no_surat_permohonan_monitoring' => $this->request->getPost('blok2_no_surat_permohonan_monitoring'),
            'blok2_tgl_surat_permohonan_monitoring' => $this->request->getPost('blok2_tgl_surat_permohonan_monitoring'),
            'blok2_no_ba_hasil_monitoring' => $this->request->getPost('blok2_no_ba_hasil_monitoring'),
            'blok2_tgl_ba_hasil_monitoring' => $this->request->getPost('blok2_tgl_ba_hasil_monitoring'),

            'blok3_tahun_pelaksanaan_p1' => $this->request->getPost('blok3_tahun_pelaksanaan_p1'),
            'blok3_luas_ha_p1' => $this->request->getPost('blok3_luas_ha_p1'),
            'blok3_link_foto_geotagging_p1' => $this->request->getPost('blok3_link_foto_geotagging_p1'),
            'blok3_jumlah_monitoring_p1' => $this->request->getPost('blok3_jumlah_monitoring_p1'),
            'blok3_no_surat_permohonan_monitoring' => $this->request->getPost('blok3_no_surat_permohonan_monitoring'),
            'blok3_tgl_surat_permohonan_monitoring' => $this->request->getPost('blok3_tgl_surat_permohonan_monitoring'),
            'blok3_no_ba_hasil_monitoring' => $this->request->getPost('blok3_no_ba_hasil_monitoring'),
            'blok3_tgl_ba_hasil_monitoring' => $this->request->getPost('blok3_tgl_ba_hasil_monitoring'),
        ];

        // Tangani pembaruan penanaman_id dan id_rehabilitasi
        if (session()->get('role') === 'admin' || $existingData['status'] !== 'belum lengkap') {
            $penanamanIdFromDropdown = $this->request->getPost('penanaman_id_dropdown');
            if ($penanamanIdFromDropdown) {
                $penanamanData = $this->penanamanModel->find($penanamanIdFromDropdown);
                if ($penanamanData) {
                    $dataToUpdate['penanaman_id'] = $penanamanIdFromDropdown;
                    $dataToUpdate['id_rehabilitasi'] = $penanamanData['id_rehabilitasi'];
                }
            }
        }

        // Tangani perubahan status dan catatan berdasarkan peran pengguna
        if (session()->get('role') === 'admin') {
            $dataToUpdate['status'] = $this->request->getPost('status');
            $dataToUpdate['catatan'] = $this->request->getPost('catatan');
        } elseif ($existingData['status'] === 'belum lengkap') {
            $dataToUpdate['status'] = 'diproses';
            $dataToUpdate['catatan'] = $this->request->getPost('catatan');
        } else {
            if (isset($dataToUpdate['status'])) {
                unset($dataToUpdate['status']);
            }
            $dataToUpdate['catatan'] = $this->request->getPost('catatan');
        }

        // Consolidated file handling
        $fileFieldsMapping = [
            'blok1_file_surat_permohonan_monitoring' => ['db_field' => 'blok1_file_surat_permohonan_monitoring', 'multiple' => false],
            'blok1_file_ba_hasil_monitoring' => ['db_field' => 'blok1_file_ba_hasil_monitoring', 'multiple' => true],
            'blok2_file_surat_permohonan_monitoring' => ['db_field' => 'blok2_file_surat_permohonan_monitoring', 'multiple' => false],
            'blok2_file_ba_hasil_monitoring' => ['db_field' => 'blok2_file_ba_hasil_monitoring', 'multiple' => true],
            'blok3_file_surat_permohonan_monitoring' => ['db_field' => 'blok3_file_surat_permohonan_monitoring', 'multiple' => false],
            'blok3_file_ba_hasil_monitoring' => ['db_field' => 'blok3_file_ba_hasil_monitoring', 'multiple' => true],
        ];

        foreach ($fileFieldsMapping as $inputName => $config) {
            $dbFieldName = $config['db_field'];
            $isMultiple = $config['multiple'];

            $filesInput = $this->request->getFiles();

            if ($isMultiple) {
                $uploadedFileNames = [];
                if (isset($filesInput[$inputName]) && is_array($filesInput[$inputName]) && !empty(array_filter($filesInput[$inputName]))) {
                    foreach ($filesInput[$inputName] as $file) {
                        if ($file->isValid() && !$file->hasMoved()) {
                            $newName = $file->getRandomName();
                            $file->move(WRITEPATH . 'uploads', $newName);
                            $uploadedFileNames[] = $newName;
                        }
                    }
                }

                if (!empty($uploadedFileNames)) {
                    if (!empty($existingData[$dbFieldName])) {
                        $oldFiles = json_decode($existingData[$dbFieldName], true);
                        if (is_array($oldFiles)) {
                            foreach ($oldFiles as $oldFileName) {
                                if (file_exists(WRITEPATH . 'uploads/' . $oldFileName)) {
                                    @unlink(WRITEPATH . 'uploads/' . $oldFileName);
                                }
                            }
                        }
                    }
                    $dataToUpdate[$dbFieldName] = json_encode($uploadedFileNames);
                } else if ($this->request->getPost($inputName . '_clear') == '1') {
                    if (!empty($existingData[$dbFieldName])) {
                        $oldFiles = json_decode($existingData[$dbFieldName], true);
                        if (is_array($oldFiles)) {
                            foreach ($oldFiles as $oldFileName) {
                                if (file_exists(WRITEPATH . 'uploads/' . $oldFileName)) {
                                    @unlink(WRITEPATH . 'uploads/' . $oldFileName);
                                }
                            }
                        }
                    }
                    $dataToUpdate[$dbFieldName] = '[]';
                } else {
                    if (!isset($dataToUpdate[$dbFieldName])) {
                        $dataToUpdate[$dbFieldName] = $existingData[$dbFieldName];
                    }
                }
            } else {
                $file = $this->request->getFile($inputName);
                if ($file && $file->isValid() && !$file->hasMoved()) {
                    if (!empty($existingData[$dbFieldName]) && file_exists(WRITEPATH . 'uploads/' . $existingData[$dbFieldName])) {
                        @unlink(WRITEPATH . 'uploads/' . $existingData[$dbFieldName]);
                    }
                    $newName = $file->getRandomName();
                    $file->move(WRITEPATH . 'uploads', $newName);
                    $dataToUpdate[$dbFieldName] = $newName;
                } else if ($this->request->getPost($inputName . '_clear') == '1') {
                    if (!empty($existingData[$dbFieldName]) && file_exists(WRITEPATH . 'uploads/' . $existingData[$dbFieldName])) {
                        @unlink(WRITEPATH . 'uploads/' . $existingData[$dbFieldName]);
                    }
                    $dataToUpdate[$dbFieldName] = null;
                } else {
                    if (!isset($dataToUpdate[$dbFieldName])) {
                        $dataToUpdate[$dbFieldName] = $existingData[$dbFieldName];
                    }
                }
            }
        }

        try {
            if ($this->pemeliharaan1Model->update($id, $dataToUpdate)) {
                $updatedData = $this->pemeliharaan1Model->getLatestPemeliharaan1ById($id);
                return $this->response->setJSON(['success' => true, 'message' => 'Data pemeliharaan berhasil diperbarui.', 'data' => $updatedData]);
            } else {
                return $this->response->setJSON(['success' => false, 'message' => 'Gagal memperbarui data pemeliharaan.', 'errors' => $this->pemeliharaan1Model->errors()]);
            }
        } catch (\Exception $e) {
            log_message('error', 'Error saat memperbarui data pemeliharaan: ' . $e->getMessage());
            return $this->response->setJSON(['success' => false, 'message' => 'Terjadi kesalahan saat memperbarui data: ' . $e->getMessage()]);
        }
    }

    public function getPemeliharaan1DataById($id)
    {
        $data = $this->pemeliharaan1Model->getLatestPemeliharaan1ById($id);
        if ($data) {
            return $this->response->setJSON(['status' => 'success', 'data' => $data]);
        } else {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Data tidak ditemukan.'])->setStatusCode(404);
        }
    }
    public function index()
    {
        // Pastikan pengguna sudah login
        if (!session()->get('logged_in')) {
            return redirect()->to('/login'); // Ganti dengan halaman login Anda
        }

        $data = [
            'title' => 'Data Pemeliharaan P2',
            'pemeliharaan2List' => $this->pemeliharaan2Model->getPemeliharaan2WithRelatedData(),
            'lokasiLengkapList' => $this->pemeliharaan2Model->getLokasiForDropdown(), // Mendapatkan data untuk dropdown
        ];

        return view('pageadmin/pemeliharaan2', $data);
    }

    public function save()
    {
        // Pastikan pengguna sudah login
        if (!session()->get('logged_in')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Anda harus login untuk melakukan aksi ini.']);
        }

        $rules = [
            'id_rehabilitasi' => 'required', // Mengambil dari field dropdown
            'blok1_tahun_pelaksanaan_p2' => 'permit_empty|integer|less_than_equal_to[' . (date('Y') + 1) . ']',
            'blok1_luas_ha_p2' => 'permit_empty|numeric|greater_than_equal_to[0]',
            'blok1_link_foto_geotagging_p2' => 'permit_empty|valid_url',
            'blok1_jumlah_monitoring_p2' => 'permit_empty',
            'blok1_no_surat_permohonan_monitoring_p2' => 'permit_empty',
            'blok1_tgl_surat_permohonan_monitoring_p2' => 'permit_empty|valid_date',
            'blok1_file_surat_permohonan_monitoring_p2' => 'permit_empty|uploaded[blok1_file_surat_permohonan_monitoring_p2]|max_size[blok1_file_surat_permohonan_monitoring_p2,2048]|ext_in[blok1_file_surat_permohonan_monitoring_p2,pdf]',
            'blok1_no_ba_monitoring_p2' => 'permit_empty',
            'blok1_tgl_ba_monitoring_p2' => 'permit_empty|valid_date',
            'blok1_file_ba_monitoring_p2[]' => 'permit_empty|max_size[blok1_file_ba_monitoring_p2,5120]|ext_in[blok1_file_ba_monitoring_p2,pdf]', // Perhatikan '[]' untuk multiple files

            'blok2_tahun_pelaksanaan_p2' => 'permit_empty|integer|less_than_equal_to[' . (date('Y') + 1) . ']',
            'blok2_luas_ha_p2' => 'permit_empty|numeric|greater_than_equal_to[0]',
            'blok2_link_foto_geotagging_p2' => 'permit_empty|valid_url',
            'blok2_jumlah_monitoring_p2' => 'permit_empty',
            'blok2_no_surat_permohonan_monitoring_p2' => 'permit_empty',
            'blok2_tgl_surat_permohonan_monitoring_p2' => 'permit_empty|valid_date',
            'blok2_file_surat_permohonan_monitoring_p2' => 'permit_empty|uploaded[blok2_file_surat_permohonan_monitoring_p2]|max_size[blok2_file_surat_permohonan_monitoring_p2,2048]|ext_in[blok2_file_surat_permohonan_monitoring_p2,pdf]',
            'blok2_no_ba_monitoring_p2' => 'permit_empty',
            'blok2_tgl_ba_monitoring_p2' => 'permit_empty|valid_date',
            'blok2_file_ba_monitoring_p2[]' => 'permit_empty|max_size[blok2_file_ba_monitoring_p2,5120]|ext_in[blok2_file_ba_monitoring_p2,pdf]',

            'blok3_tahun_pelaksanaan_p2' => 'permit_empty|integer|less_than_equal_to[' . (date('Y') + 1) . ']',
            'blok3_luas_ha_p2' => 'permit_empty|numeric|greater_than_equal_to[0]',
            'blok3_link_foto_geotagging_p2' => 'permit_empty|valid_url',
            'blok3_jumlah_monitoring_p2' => 'permit_empty',
            'blok3_no_surat_permohonan_monitoring_p2' => 'permit_empty',
            'blok3_tgl_surat_permohonan_monitoring_p2' => 'permit_empty|valid_date',
            'blok3_file_surat_permohonan_monitoring_p2' => 'permit_empty|uploaded[blok3_file_surat_permohonan_monitoring_p2]|max_size[blok3_file_surat_permohonan_monitoring_p2,2048]|ext_in[blok3_file_surat_permohonan_monitoring_p2,pdf]',
            'blok3_no_ba_monitoring_p2' => 'permit_empty',
            'blok3_tgl_ba_monitoring_p2' => 'permit_empty|valid_date',
            'blok3_file_ba_monitoring_p2[]' => 'permit_empty|max_size[blok3_file_ba_monitoring_p2,5120]|ext_in[blok3_file_ba_monitoring_p2,pdf]',

            'status' => 'permit_empty|in_list[diproses,lengkap,belum lengkap]',
            'catatan' => 'permit_empty'
        ];

        if (!$this->validate($rules)) {
            return $this->response->setJSON(['success' => false, 'errors' => $this->validator->getErrors()]);
        }

        $userId = session()->get('id');
        // Ambil id_rehabilitasi dari id_rehabilitasi_dropdown
        $idRehabilitasi = $this->request->getPost('id_rehabilitasi');

        // Check if a record with this id_rehabilitasi already exists in pemeliharaan2
        $existingPemeliharaan2 = $this->pemeliharaan2Model->where('id_rehabilitasi', $idRehabilitasi)->first();
        if ($existingPemeliharaan2) {
            return $this->response->setJSON(['success' => false, 'message' => 'Data pemeliharaan P2 untuk ID Rehabilitasi ini sudah ada. Harap gunakan fitur edit untuk memperbarui.']);
        }

        $data = [
            'user_id' => $userId,
            'id_rehabilitasi' => $idRehabilitasi, // Gunakan nilai dari id_rehabilitasi_dropdown
            'blok1_tahun_pelaksanaan_p2' => $this->request->getPost('blok1_tahun_pelaksanaan_p2'),
            'blok1_luas_ha_p2' => $this->request->getPost('blok1_luas_ha_p2'),
            'blok1_link_foto_geotagging_p2' => $this->request->getPost('blok1_link_foto_geotagging_p2'),
            'blok1_jumlah_monitoring_p2' => $this->request->getPost('blok1_jumlah_monitoring_p2'),
            'blok1_no_surat_permohonan_monitoring_p2' => $this->request->getPost('blok1_no_surat_permohonan_monitoring_p2'),
            'blok1_tgl_surat_permohonan_monitoring_p2' => $this->request->getPost('blok1_tgl_surat_permohonan_monitoring_p2'),
            'blok1_no_ba_monitoring_p2' => $this->request->getPost('blok1_no_ba_monitoring_p2'),
            'blok1_tgl_ba_monitoring_p2' => $this->request->getPost('blok1_tgl_ba_monitoring_p2'),

            'blok2_tahun_pelaksanaan_p2' => $this->request->getPost('blok2_tahun_pelaksanaan_p2'),
            'blok2_luas_ha_p2' => $this->request->getPost('blok2_luas_ha_p2'),
            'blok2_link_foto_geotagging_p2' => $this->request->getPost('blok2_link_foto_geotagging_p2'),
            'blok2_jumlah_monitoring_p2' => $this->request->getPost('blok2_jumlah_monitoring_p2'),
            'blok2_no_surat_permohonan_monitoring_p2' => $this->request->getPost('blok2_no_surat_permohonan_monitoring_p2'),
            'blok2_tgl_surat_permohonan_monitoring_p2' => $this->request->getPost('blok2_tgl_surat_permohonan_monitoring_p2'),
            'blok2_no_ba_monitoring_p2' => $this->request->getPost('blok2_no_ba_monitoring_p2'),
            'blok2_tgl_ba_monitoring_p2' => $this->request->getPost('blok2_tgl_ba_monitoring_p2'),

            'blok3_tahun_pelaksanaan_p2' => $this->request->getPost('blok3_tahun_pelaksanaan_p2'),
            'blok3_luas_ha_p2' => $this->request->getPost('blok3_luas_ha_p2'),
            'blok3_link_foto_geotagging_p2' => $this->request->getPost('blok3_link_foto_geotagging_p2'),
            'blok3_jumlah_monitoring_p2' => $this->request->getPost('blok3_jumlah_monitoring_p2'),
            'blok3_no_surat_permohonan_monitoring_p2' => $this->request->getPost('blok3_no_surat_permohonan_monitoring_p2'),
            'blok3_tgl_surat_permohonan_monitoring_p2' => $this->request->getPost('blok3_tgl_surat_permohonan_monitoring_p2'),
            'blok3_no_ba_monitoring_p2' => $this->request->getPost('blok3_no_ba_monitoring_p2'),
            'blok3_tgl_ba_monitoring_p2' => $this->request->getPost('blok3_tgl_ba_monitoring_p2'),

            'catatan' => $this->request->getPost('catatan')
        ];

        // Tentukan status: jika tidak dikirimkan atau kosong, set ke 'diproses'
        $postedStatus = $this->request->getPost('status');
        $data['status'] = (!empty($postedStatus) && in_array($postedStatus, ['diproses', 'lengkap', 'belum lengkap'])) ? $postedStatus : 'diproses';


        // Handle file uploads
        $fileFields = [
            'blok1_file_surat_permohonan_monitoring_p2' => 'blok1_file_surat_permohonan_monitoring_p2',
            'blok1_file_ba_monitoring_p2' => 'blok1_file_ba_monitoring_p2',
            'blok2_file_surat_permohonan_monitoring_p2' => 'blok2_file_surat_permohonan_monitoring_p2',
            'blok2_file_ba_monitoring_p2' => 'blok2_file_ba_monitoring_p2',
            'blok3_file_surat_permohonan_monitoring_p2' => 'blok3_file_surat_permohonan_monitoring_p2',
            'blok3_file_ba_monitoring_p2' => 'blok3_file_ba_monitoring_p2',
        ];

        foreach ($fileFields as $inputName => $dbFieldName) {
            $files = $this->request->getFiles();
            // Periksa apakah input adalah array (untuk multiple files) atau single file
            if (isset($files[$inputName])) {
                // Untuk file BA yang bisa multiple
                if (strpos($inputName, '_ba_monitoring_p2') !== false && is_array($files[$inputName])) {
                    $uploadedFileNames = [];
                    foreach ($files[$inputName] as $file) {
                        if ($file->isValid() && !$file->hasMoved()) {
                            $newName = $file->getRandomName();
                            // Gunakan WRITEPATH untuk lokasi upload yang lebih aman dan disarankan
                            $file->move(WRITEPATH . 'uploads', $newName);
                            $uploadedFileNames[] = $newName;
                        }
                    }
                    if (!empty($uploadedFileNames)) {
                        $data[$dbFieldName] = json_encode($uploadedFileNames);
                    }
                } else { // Untuk single file (Surat Permohonan)
                    $file = $files[$inputName];
                    if ($file->isValid() && !$file->hasMoved()) {
                        $newName = $file->getRandomName();
                        // Gunakan WRITEPATH untuk lokasi upload yang lebih aman dan disarankan
                        $file->move(WRITEPATH . 'uploads', $newName);
                        $data[$dbFieldName] = $newName;
                    }
                }
            }
        }

        try {
            if ($this->pemeliharaan2Model->insert($data)) {
                session()->setFlashdata('success', 'Data Pemeliharaan P2 berhasil ditambahkan.');
                return $this->response->setJSON(['success' => true, 'message' => 'Data Pemeliharaan P2 berhasil ditambahkan.']);
            } else {
                return $this->response->setJSON(['success' => false, 'message' => 'Gagal menambahkan data Pemeliharaan P2.', 'errors' => $this->pemeliharaan2Model->errors()]);
            }
        } catch (\Exception $e) {
            log_message('error', 'Error saat menyimpan data pemeliharaan P2: ' . $e->getMessage());
            return $this->response->setJSON(['success' => false, 'message' => 'Terjadi kesalahan saat menyimpan data: ' . $e->getMessage()]);
        }
    }

    public function update($id = null)
{
    // Pastikan pengguna sudah login
    if (!session()->get('logged_in')) {
        return $this->response->setJSON(['success' => false, 'message' => 'Anda harus login untuk melakukan aksi ini.']);
    }

    $existingData = $this->pemeliharaan2Model->find($id);
    if (!$existingData) {
        return $this->response->setJSON(['success' => false, 'message' => 'Data tidak ditemukan.']);
    }

    $rules = [
        'blok1_tahun_pelaksanaan_p2' => 'permit_empty|integer|less_than_equal_to[' . (date('Y') + 1) . ']',
        'blok1_luas_ha_p2' => 'permit_empty|numeric|greater_than_equal_to[0]',
        'blok1_link_foto_geotagging_p2' => 'permit_empty|valid_url',
        'blok1_jumlah_monitoring_p2' => 'permit_empty',
        'blok1_no_surat_permohonan_monitoring_p2' => 'permit_empty',
        'blok1_tgl_surat_permohonan_monitoring_p2' => 'permit_empty|valid_date',
        // File validation rules, use `if_exist` for optional updates
        'blok1_file_surat_permohonan_monitoring_p2' => 'if_exist|uploaded[blok1_file_surat_permohonan_monitoring_p2]|max_size[blok1_file_surat_permohonan_monitoring_p2,2048]|ext_in[blok1_file_surat_permohonan_monitoring_p2,pdf]',
        'blok1_no_ba_monitoring_p2' => 'permit_empty',
        'blok1_tgl_ba_monitoring_p2' => 'permit_empty|valid_date',
        'blok1_file_ba_monitoring_p2' => 'if_exist|max_size[blok1_file_ba_monitoring_p2,5120]|ext_in[blok1_file_ba_monitoring_p2,pdf]',

        'blok2_tahun_pelaksanaan_p2' => 'permit_empty|integer|less_than_equal_to[' . (date('Y') + 1) . ']',
        'blok2_luas_ha_p2' => 'permit_empty|numeric|greater_than_equal_to[0]',
        'blok2_link_foto_geotagging_p2' => 'permit_empty|valid_url',
        'blok2_jumlah_monitoring_p2' => 'permit_empty',
        'blok2_no_surat_permohonan_monitoring_p2' => 'permit_empty',
        'blok2_tgl_surat_permohonan_monitoring_p2' => 'permit_empty|valid_date',
        'blok2_file_surat_permohonan_monitoring_p2' => 'if_exist|uploaded[blok2_file_surat_permohonan_monitoring_p2]|max_size[blok2_file_surat_permohonan_monitoring_p2,2048]|ext_in[blok2_file_surat_permohonan_monitoring_p2,pdf]',
        'blok2_no_ba_monitoring_p2' => 'permit_empty',
        'blok2_tgl_ba_monitoring_p2' => 'permit_empty|valid_date',
        'blok2_file_ba_monitoring_p2' => 'if_exist|max_size[blok2_file_ba_monitoring_p2,5120]|ext_in[blok2_file_ba_monitoring_p2,pdf]',

        'blok3_tahun_pelaksanaan_p2' => 'permit_empty|integer|less_than_equal_to[' . (date('Y') + 1) . ']',
        'blok3_luas_ha_p2' => 'permit_empty|numeric|greater_than_equal_to[0]',
        'blok3_link_foto_geotagging_p2' => 'permit_empty|valid_url',
        'blok3_jumlah_monitoring_p2' => 'permit_empty',
        'blok3_no_surat_permohonan_monitoring_p2' => 'permit_empty',
        'blok3_tgl_surat_permohonan_monitoring_p2' => 'permit_empty|valid_date',
        'blok3_file_surat_permohonan_monitoring_p2' => 'if_exist|uploaded[blok3_file_surat_permohonan_monitoring_p2]|max_size[blok3_file_surat_permohonan_monitoring_p2,2048]|ext_in[blok3_file_surat_permohonan_monitoring_p2,pdf]',
        'blok3_no_ba_monitoring_p2' => 'permit_empty',
        'blok3_tgl_ba_monitoring_p2' => 'permit_empty|valid_date',
        'blok3_file_ba_monitoring_p2' => 'if_exist|max_size[blok3_file_ba_monitoring_p2,5120]|ext_in[blok3_file_ba_monitoring_p2,pdf]',
        // 'status' => 'required|in_list[diproses,lengkap,belum lengkap]', // HAPUS BARIS INI
        'catatan' => 'permit_empty'
    ];

    if (!$this->validate($rules)) {
        return $this->response->setJSON(['success' => false, 'errors' => $this->validator->getErrors()]);
    }

    $data = [
        'blok1_tahun_pelaksanaan_p2' => $this->request->getPost('blok1_tahun_pelaksanaan_p2'),
        'blok1_luas_ha_p2' => $this->request->getPost('blok1_luas_ha_p2'),
        'blok1_link_foto_geotagging_p2' => $this->request->getPost('blok1_link_foto_geotagging_p2'),
        'blok1_jumlah_monitoring_p2' => $this->request->getPost('blok1_jumlah_monitoring_p2'),
        'blok1_no_surat_permohonan_monitoring_p2' => $this->request->getPost('blok1_no_surat_permohonan_monitoring_p2'),
        'blok1_tgl_surat_permohonan_monitoring_p2' => $this->request->getPost('blok1_tgl_surat_permohonan_monitoring_p2'),
        'blok1_no_ba_monitoring_p2' => $this->request->getPost('blok1_no_ba_monitoring_p2'),
        'blok1_tgl_ba_monitoring_p2' => $this->request->getPost('blok1_tgl_ba_monitoring_p2'),
        'blok2_tahun_pelaksanaan_p2' => $this->request->getPost('blok2_tahun_pelaksanaan_p2'),
        'blok2_luas_ha_p2' => $this->request->getPost('blok2_luas_ha_p2'),
        'blok2_link_foto_geotagging_p2' => $this->request->getPost('blok2_link_foto_geotagging_p2'),
        'blok2_jumlah_monitoring_p2' => $this->request->getPost('blok2_jumlah_monitoring_p2'),
        'blok2_no_surat_permohonan_monitoring_p2' => $this->request->getPost('blok2_no_surat_permohonan_monitoring_p2'),
        'blok2_tgl_surat_permohonan_monitoring_p2' => $this->request->getPost('blok2_tgl_surat_permohonan_monitoring_p2'),
        'blok2_no_ba_monitoring_p2' => $this->request->getPost('blok2_no_ba_monitoring_p2'),
        'blok2_tgl_ba_monitoring_p2' => $this->request->getPost('blok2_tgl_ba_monitoring_p2'),
        'blok3_tahun_pelaksanaan_p2' => $this->request->getPost('blok3_tahun_pelaksanaan_p2'),
        'blok3_luas_ha_p2' => $this->request->getPost('blok3_luas_ha_p2'),
        'blok3_link_foto_geotagging_p2' => $this->request->getPost('blok3_link_foto_geotagging_p2'),
        'blok3_jumlah_monitoring_p2' => $this->request->getPost('blok3_jumlah_monitoring_p2'),
        'blok3_no_surat_permohonan_monitoring_p2' => $this->request->getPost('blok3_no_surat_permohonan_monitoring_p2'),
        'blok3_tgl_surat_permohonan_monitoring_p2' => $this->request->getPost('blok3_tgl_surat_permohonan_monitoring_p2'),
        'blok3_no_ba_monitoring_p2' => $this->request->getPost('blok3_no_ba_monitoring_p2'),
        'blok3_tgl_ba_monitoring_p2' => $this->request->getPost('blok3_tgl_ba_monitoring_p2'),
        'status' => 'diproses', // <<< TAMBAHKAN BARIS INI
        'catatan' => $this->request->getPost('catatan')
    ];

    // Handle file uploads (only if new files are provided)
    $fileFields = [
        'blok1_file_surat_permohonan_monitoring_p2' => 'blok1_file_surat_permohonan_monitoring_p2',
        'blok1_file_ba_monitoring_p2' => 'blok1_file_ba_monitoring_p2',
        'blok2_file_surat_permohonan_monitoring_p2' => 'blok2_file_surat_permohonan_monitoring_p2',
        'blok2_file_ba_monitoring_p2' => 'blok2_file_ba_monitoring_p2',
        'blok3_file_surat_permohonan_monitoring_p2' => 'blok3_file_surat_permohonan_monitoring_p2',
        'blok3_file_ba_monitoring_p2' => 'blok3_file_ba_monitoring_p2',
    ];

    foreach ($fileFields as $inputName => $dbFieldName) {
        $files = $this->request->getFiles();
        if (isset($files[$inputName])) {
            if (is_array($files[$inputName])) { // Multiple files (for BA files)
                $uploadedFileNames = [];
                foreach ($files[$inputName] as $file) {
                    if ($file->isValid() && !$file->hasMoved()) {
                        // Delete old files if they exist
                        if ($existingData[$dbFieldName]) {
                            $oldFiles = json_decode($existingData[$dbFieldName], true);
                            if (is_array($oldFiles)) {
                                foreach ($oldFiles as $oldFile) {
                                    @unlink(FCPATH . 'uploads/' . $oldFile);
                                }
                            }
                        }
                        $newName = $file->getRandomName();
                        $file->move(FCPATH . 'uploads', $newName);
                        $uploadedFileNames[] = $newName;
                    }
                }
                if (!empty($uploadedFileNames)) {
                    $data[$dbFieldName] = json_encode($uploadedFileNames);
                }
            } else { // Single file
                $file = $files[$inputName];
                if ($file->isValid() && !$file->hasMoved()) {
                    // Delete old file if it exists
                    if ($existingData[$dbFieldName] && file_exists(FCPATH . 'uploads/' . $existingData[$dbFieldName])) {
                        @unlink(FCPATH . 'uploads/' . $existingData[$dbFieldName]);
                    }
                    $newName = $file->getRandomName();
                    $file->move(FCPATH . 'uploads', $newName);
                    $data[$dbFieldName] = $newName;
                }
            }
        }
    }

    if ($this->pemeliharaan2Model->update($id, $data)) {
        session()->setFlashdata('success', 'Data Pemeliharaan P2 berhasil diperbarui.');
        return $this->response->setJSON(['success' => true, 'message' => 'Data Pemeliharaan P2 berhasil diperbarui.']);
    } else {
        return $this->response->setJSON(['success' => false, 'message' => 'Gagal memperbarui data Pemeliharaan P2.']);
    }
    
}
  public function penilaian()
    {
        // Pastikan pengguna sudah login sebelum bisa mengakses halaman ini
        if (!session()->get('logged_in')) {
            return redirect()->to(base_url('login'))->with('error', 'Anda harus login untuk mengakses halaman ini.');
        }

        $userId = session()->get('id');
        $isAdmin = (session()->get('role') === 'admin' || session()->get('role') === 'pimpinan'); // Admin atau Pimpinan bisa lihat semua

        $dataPenilaianList = $this->penilaianModel->getPenilaianWithRehabilitasi($userId, $isAdmin);
        
        // Ambil data rehabilitasi (pemeliharaan2) yang statusnya 'LENGKAP'
        // Join dengan tabel lokasi untuk mendapatkan nama_pemegang
        $rehabilitasiApprovedQuery = $this->pemeliharaan2Model
                                        ->select('pemeliharaan2.id_rehabilitasi, lokasi.nama_pemegang')
                                        ->join('lokasi', 'lokasi.id_rehabilitasi = pemeliharaan2.id_rehabilitasi')
                                        ->where('pemeliharaan2.status', 'LENGKAP');
        
        // --- Bagian yang Ditambahkan Debugging dan Penanganan Error ---
        $rehabilitasiApprovedList = [];
        try {
            $rehabilitasiApprovedList = $rehabilitasiApprovedQuery->findAll(); // Baris ini sebelumnya bisa memicu error
        } catch (\CodeIgniter\Database\Exception\DatabaseException $e) {
            // Log error spesifik dari database dan query yang gagal
            log_message('critical', 'Database Error in Page::penilaian for rehabilitasiApprovedList: ' . $e->getMessage() . ' | Query: ' . $this->db->getLastQuery());
            // Berikan pesan kesalahan user-friendly
            session()->setFlashdata('error', 'Terjadi kesalahan saat mengambil data rehabilitasi. Silakan hubungi administrator.');
            $rehabilitasiApprovedList = []; // Pastikan variabel tetap array kosong
        }
        // --- Akhir Bagian Debugging dan Penanganan Error ---

        $data = [
            'penilaianList' => $dataPenilaianList,
            'rehabilitasiApprovedList' => $rehabilitasiApprovedList,
            'currentPage' => 'penilaian',
            'title' => 'Data Penilaian',
        ];

        return view('pageadmin/penilaian', $data);
    }

    /**
     * Menyimpan data penilaian baru ke database.
     * Hanya field awal yang diisi user yang diproses di sini.
     */
    public function simpanPenilaian()
    {
        log_message('debug', 'simpanPenilaian method called.');

        if (!session()->get('logged_in')) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'User belum login.']);
        }

        $fileFields = ['file_surat_permohonan_penilaian'];

        $rules = [
            'id_rehabilitasi' => 'required|integer', // <--- DIUBAH DARI id_rehabilitasi_dropdown
            'nomor_surat_permohonan_penilaian' => 'required|max_length[255]',
            'tanggal_surat_permohonan_penilaian' => 'required|valid_date',
            'file_surat_permohonan_penilaian' => [
                'rules' => 'uploaded[file_surat_permohonan_penilaian]|max_size[file_surat_permohonan_penilaian,2048]|ext_in[file_surat_permohonan_penilaian,pdf,doc,docx]',
                'errors' => [
                    'uploaded' => 'File Surat Permohonan Penilaian harus diunggah.',
                    'max_size' => 'Ukuran file Surat Permohonan Penilaian terlalu besar (maksimal 2MB).',
                    'ext_in' => 'Format file Surat Permohonan Penilaian tidak valid. Hanya PDF, DOC, DOCX yang diizinkan.'
                ]
            ],
            'link_foto_geotagging_tanaman' => 'permit_empty|valid_url|max_length[500]',
        ];

        if (!$this->validate($rules)) {
            log_message('debug', 'Validation failed: ' . json_encode($this->validator->getErrors()));
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $post = $this->request->getPost();
        $data = [
            'user_id' => session()->get('id'),
            'id_rehabilitasi' => $post['id_rehabilitasi'], // <--- DIUBAH DARI id_rehabilitasi_dropdown
            'nomor_surat_permohonan_penilaian' => $post['nomor_surat_permohonan_penilaian'],
            'tanggal_surat_permohonan_penilaian' => $post['tanggal_surat_permohonan_penilaian'],
            'link_foto_geotagging_tanaman' => $post['link_foto_geotagging_tanaman'] ?? null,
            'status' => 'DIPROSES', // Default status
        ];

        foreach ($fileFields as $field) {
            $file = $this->request->getFile($field);
            if ($file && $file->isValid() && !$file->hasMoved()) {
                $name = $file->getRandomName();
                $file->move(ROOTPATH . 'public/uploads', $name);
                $data[$field] = $name;
            } else {
                $data[$field] = '';
            }
        }

        if ($this->penilaianModel->save($data)) {
            $lastInsertedId = $this->penilaianModel->getInsertID();
            $fetchedNewData = $this->penilaianModel->getPenilaianWithRehabilitasi(session()->get('id'), $isAdmin = (session()->get('role') === 'admin' || session()->get('role') === 'pimpinan'));
            
            // Find the specific newly inserted row for the response
            $insertedRow = null;
            foreach ($fetchedNewData as $row) {
                if ($row['id_penilaian'] == $lastInsertedId) {
                    $insertedRow = $row;
                    break;
                }
            }
            
            return $this->response->setJSON(['status' => 'success', 'message' => 'Data berhasil disimpan', 'data' => $insertedRow]);
        }
        return $this->response->setJSON(['status' => 'error', 'message' => 'Gagal menyimpan data.']);
    }

    /**
     * Memperbarui data penilaian yang sudah ada.
     * Menangani pembaruan field user dan field admin/pimpinan secara kondisional.
     */
    public function updatePenilaian($id)
{
    log_message('debug', 'updatePenilaian method called for ID: ' . $id);

    if (!session()->get('logged_in')) {
        return $this->response->setJSON(['status' => 'error', 'message' => 'User belum login.']);
    }

    $existingData = $this->penilaianModel->find($id);
    if (!$existingData) {
        return $this->response->setJSON(['status' => 'error', 'message' => 'Data tidak ditemukan.']);
    }

    $userId = session()->get('id');
    $userRole = session()->get('role');
    $isAdminOrPimpinan = ($userRole === 'admin' || $userRole === 'pimpinan');

    // Check ownership if not admin/pimpinan
    if (!$isAdminOrPimpinan && $existingData['user_id'] !== $userId) {
        return $this->response->setJSON(['status' => 'error', 'message' => 'Anda tidak memiliki izin untuk mengubah data ini.']);
    }

    $post = $this->request->getPost();
    $data = [];

    // Fields editable by both user and admin/pimpinan
    $data['id_rehabilitasi'] = $post['id_rehabilitasi'] ?? $existingData['id_rehabilitasi'];
    $data['nomor_surat_permohonan_penilaian'] = $post['nomor_surat_permohonan_penilaian'] ?? $existingData['nomor_surat_permohonan_penilaian'];
    $data['tanggal_surat_permohonan_penilaian'] = $post['tanggal_surat_permohonan_penilaian'] ?? $existingData['tanggal_surat_permohonan_penilaian'];
    $data['link_foto_geotagging_tanaman'] = $post['link_foto_geotagging_tanaman'] ?? $existingData['link_foto_geotagging_tanaman'];

    // Handle file_surat_permohonan_penilaian
    $fileSuratPermohonan = $this->request->getFile('file_surat_permohonan_penilaian');
    if ($fileSuratPermohonan && $fileSuratPermohonan->isValid() && !$fileSuratPermohonan->hasMoved()) {
        if (!empty($existingData['file_surat_permohonan_penilaian']) && file_exists(ROOTPATH . 'public/uploads/' . $existingData['file_surat_permohonan_penilaian'])) {
            unlink(ROOTPATH . 'public/uploads/' . $existingData['file_surat_permohonan_penilaian']);
        }
        $name = $fileSuratPermohonan->getRandomName();
        $fileSuratPermohonan->move(ROOTPATH . 'public/uploads', $name);
        $data['file_surat_permohonan_penilaian'] = $name;
    } else {
        // Keep existing file if no new upload
        $data['file_surat_permohonan_penilaian'] = $existingData['file_surat_permohonan_penilaian'];
    }

    // Admin/Pimpinan specific fields and logic
    if ($isAdminOrPimpinan) {
        // Status is directly from post, so no change needed
        $data['status'] = $post['status'] ?? $existingData['status'];
        $data['catatan'] = $post['catatan'] ?? $existingData['catatan'];

        $adminFileFields = [
            'file_sk_tim_penilai',
            'file_ba_hasil_penilaian',
            'file_ba_serah_terima',
            'peta_hasil_penilaian_tanaman_pdf',
            'peta_hasil_penilaian_tanaman_shp'
        ];

        // Update admin-specific text fields
        $data['nomor_sk_tim_penilai'] = $post['nomor_sk_tim_penilai'] ?? $existingData['nomor_sk_tim_penilai'];
        $data['tanggal_sk_tim_penilai'] = $post['tanggal_sk_tim_penilai'] ?? $existingData['tanggal_sk_tim_penilai'];
        $data['nomor_ba_hasil_penilaian'] = $post['nomor_ba_hasil_penilaian'] ?? $existingData['nomor_ba_hasil_penilaian'];
        $data['tanggal_ba_hasil_penilaian'] = $post['tanggal_ba_hasil_penilaian'] ?? $existingData['tanggal_ba_hasil_penilaian'];
        $data['nomor_ba_serah_terima'] = $post['nomor_ba_serah_terima'] ?? $existingData['nomor_ba_serah_terima'];
        $data['tanggal_ba_serah_terima'] = $post['tanggal_ba_serah_terima'] ?? $existingData['tanggal_ba_serah_terima'];

        // Handle admin-specific file uploads
        foreach ($adminFileFields as $field) {
            $file = $this->request->getFile($field);
            if ($file && $file->isValid() && !$file->hasMoved()) {
                if (!empty($existingData[$field]) && file_exists(ROOTPATH . 'public/uploads/' . $existingData[$field])) {
                    unlink(ROOTPATH . 'public/uploads/' . $existingData[$field]);
                }
                $name = $file->getRandomName();
                $file->move(ROOTPATH . 'public/uploads', $name);
                $data[$field] = $name;
            } else {
                $data[$field] = $existingData[$field]; // Keep existing file if no new upload
            }
        }

        // If status is not 'penanaman berhasil' or 'penanaman gagal', clear admin-specific fields
        if ($data['status'] !== 'penanaman berhasil' && $data['status'] !== 'penanaman gagal') {
            $data['nomor_sk_tim_penilai'] = null;
            $data['tanggal_sk_tim_penilai'] = null;
            $data['nomor_ba_hasil_penilaian'] = null;
            $data['tanggal_ba_hasil_penilaian'] = null;
            $data['nomor_ba_serah_terima'] = null;
            $data['tanggal_ba_serah_terima'] = null;
            $data['catatan'] = null; // Clear catatan if status is reset

            foreach ($adminFileFields as $field) {
                if (!empty($existingData[$field]) && file_exists(ROOTPATH . 'public/uploads/' . $existingData[$field])) {
                    unlink(ROOTPATH . 'public/uploads/' . $existingData[$field]);
                }
                $data[$field] = null;
            }
        }
    } else {
        // Logic for regular users
        // If user is revising after rejection (status was 'penanaman gagal'), set status to 'diproses'
        if ($existingData['status'] === 'penanaman gagal') {
            $data['status'] = 'diproses';
            $data['catatan'] = null; // Clear previous admin notes
        } else {
            // For other user edits, keep the current status (should be 'diproses')
            $data['status'] = $existingData['status'];
        }

        // Ensure admin-only fields are not touched by regular users
        unset($data['nomor_sk_tim_penilai']);
        unset($data['tanggal_sk_tim_penilai']);
        unset($data['file_sk_tim_penilai']);
        unset($data['nomor_ba_hasil_penilaian']);
        unset($data['tanggal_ba_hasil_penilaian']);
        unset($data['file_ba_hasil_penilaian']);
        unset($data['nomor_ba_serah_terima']);
        unset($data['tanggal_ba_serah_terima']);
        unset($data['file_ba_serah_terima']);
        unset($data['peta_hasil_penilaian_tanaman_pdf']);
        unset($data['peta_hasil_penilaian_tanaman_shp']);
        unset($data['catatan']);
    }

    if ($this->penilaianModel->update($id, $data)) {
        $updatedData = $this->penilaianModel->getPenilaianWithRehabilitasi($id);
        return $this->response->setJSON(['status' => 'success', 'message' => 'Data berhasil diperbarui', 'data' => $updatedData]);
    }

    return $this->response->setJSON(['status' => 'error', 'message' => 'Gagal memperbarui data.']);
}

    /**
     * Mengambil detail data penilaian berdasarkan ID untuk ditampilkan di modal preview/edit.
     */
    public function getPenilaianData($id)
    {
        if (!session()->get('logged_in')) return $this->response->setStatusCode(401)->setJSON(['error' => 'Unauthorized']);

        $data = $this->penilaianModel->getPenilaianWithRehabilitasi(null, true); // Get all to find by ID easily
        $foundData = null;
        foreach ($data as $row) {
            if ($row['id_penilaian'] == $id) {
                $foundData = $row;
                break;
            }
        }

        if (!$foundData) return $this->response->setStatusCode(404)->setJSON(['error' => 'Data tidak ditemukan.']);

        // Check ownership if not admin/pimpinan
        $userId = session()->get('id');
        $userRole = session()->get('role');
        $isAdminOrPimpinan = ($userRole === 'admin' || $userRole === 'pimpinan');

        if (!$isAdminOrPimpinan && $foundData['user_id'] !== $userId) {
            return $this->response->setStatusCode(403)->setJSON(['error' => 'Anda tidak memiliki akses untuk melihat data ini.']);
        }
        
        return $this->response->setJSON($foundData);
    }

   
}