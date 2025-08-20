<?php namespace App\Controllers;

use App\Models\lokasiModel;
use App\Models\UserModel;
use App\Models\PenanamanModel;
use App\Models\AcaraBeritaModel;
use CodeIgniter\Controller;

class AcaraPimpinanController extends Controller
{
    protected $lokasiModel;
    protected $userModel;
    protected $acaraBeritaModel;
    protected $penanamanModel;

    public function __construct()
    {
        helper(['form', 'url', 'session']);
        $this->lokasiModel = new lokasiModel();
        $this->userModel = new UserModel();
        $this->acaraBeritaModel = new AcaraBeritaModel();
        $this->penanamanModel = new PenanamanModel();
    }

    public function acaraPimpinan()
    {
        $userId = session()->get('id');
        if (!$userId) return redirect()->to('login')->with('error', 'Anda harus login.');

        $userRole = session()->get('role');

        if (in_array($userRole, ['admin', 'pimpinan'])) {
            $data['data_acara'] = $this->acaraBeritaModel
                ->select('acara.*, lokasi.nama_pemegang, lokasi.alamat_kantor AS alamat, lokasi.lokasi AS nama_lokasi_teks, lokasi.peta_PPKH AS file_peta_lokasi')
                ->join('lokasi', 'lokasi.id_rehabilitasi = acara.id_rehabilitasi', 'left')
                ->orderBy('acara.tanggal_berita_acara', 'DESC')
                ->findAll();
        } else {
            $data['data_acara'] = $this->acaraBeritaModel
                ->select('acara.*, lokasi.nama_pemegang, lokasi.alamat_kantor AS alamat, lokasi.lokasi AS nama_lokasi_teks, lokasi.peta_PPKH AS file_peta_lokasi')
                ->join('lokasi', 'lokasi.id_rehabilitasi = acara.id_rehabilitasi', 'left')
                ->where('acara.user_id', $userId)
                ->orderBy('acara.tanggal_berita_acara', 'DESC')
                ->findAll();
        }

        $data['currentPage'] = 'lokasi';
        return view('pimpinan/pimpinanacara', $data);
    }

    public function simpanAcaraPimpinan()
    {
        $userId = session()->get('id');
        if (!$userId) return $this->response->setJSON(['status' => 'error', 'message' => 'User belum login.']);

        $post = $this->request->getPost();

        $data = [
            'id_rehabilitasi' => $post['id_rehabilitasi'] ?? null,
            'user_id' => $userId,
            'nomor_surat_permohonan' => $post['nomor_surat_permohonan'] ?? null,
            'tanggal_surat_permohonan' => $post['tanggal_surat_permohonan'] ?? null,
            'nomor_berita_acara' => $post['nomor_berita_acara'] ?? null,
            'tanggal_berita_acara' => $post['tanggal_berita_acara'] ?? null,
            'tahun_pengesahan' => $post['tahun_pengesahan'] ?? null,
            'status' => 'diproses',
            'catatan' => null,
        ];

        foreach (['file_surat_permohonan', 'file_berita_acara', 'file_rancangan_kegiatan', 'file_peta'] as $field) {
            $file = $this->request->getFile($field);
            if ($file && $file->isValid() && !$file->hasMoved()) {
                $name = $file->getRandomName();
                $file->move(ROOTPATH . 'public/uploads', $name);
                $data[$field] = $name;
            }
        }

        if ($this->acaraBeritaModel->save($data)) {
            $newData = $this->acaraBeritaModel->find($this->acaraBeritaModel->getInsertID());
            return $this->response->setJSON(['status' => 'success', 'message' => 'Data berhasil disimpan', 'data' => $newData]);
        }

        return $this->response->setJSON(['status' => 'error', 'message' => 'Gagal menyimpan data.']);
    }

    public function updateAcaraPimpinan($id)
    {
        $userId = session()->get('id');
        if (!$userId) return $this->response->setJSON(['status' => 'error', 'message' => 'User belum login.']);

        $existing = $this->acaraBeritaModel->find($id);
        if (!$existing) return $this->response->setJSON(['status' => 'error', 'message' => 'Data tidak ditemukan.']);

        if (session()->get('role') !== 'admin' && $existing['user_id'] !== $userId) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Tidak memiliki izin.']);
        }

        if ($existing['status'] === 'disetujui' && session()->get('role') !== 'admin') {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Tidak dapat mengubah data yang sudah disetujui.']);
        }

        $post = $this->request->getPost();
        $data = [
            'id_rehabilitasi' => $post['id_rehabilitasi'] ?? $existing['id_rehabilitasi'],
            'nomor_surat_permohonan' => $post['nomor_surat_permohonan'] ?? null,
            'tanggal_surat_permohonan' => $post['tanggal_surat_permohonan'] ?? null,
            'nomor_berita_acara' => $post['nomor_berita_acara'] ?? null,
            'tanggal_berita_acara' => $post['tanggal_berita_acara'] ?? null,
            'tahun_pengesahan' => $post['tahun_pengesahan'] ?? null,
            'user_id' => $userId,
        ];

        if (session()->get('role') == 'admin') {
            $data['status'] = $post['status'] ?? $existing['status'];
            $data['catatan'] = $post['catatan'] ?? null;
        } else {
            if ($existing['status'] === 'ditolak') {
                $data['status'] = 'diproses';
                $data['catatan'] = null;
            } else {
                $data['status'] = $existing['status'];
            }
        }

        foreach (['file_surat_permohonan', 'file_berita_acara', 'file_rancangan_kegiatan', 'file_peta'] as $field) {
            $file = $this->request->getFile($field);
            if ($file && $file->isValid() && !$file->hasMoved()) {
                if (!empty($existing[$field]) && file_exists(ROOTPATH . 'public/uploads/' . $existing[$field])) {
                    unlink(ROOTPATH . 'public/uploads/' . $existing[$field]);
                }
                $name = $file->getRandomName();
                $file->move(ROOTPATH . 'public/uploads', $name);
                $data[$field] = $name;
            } else {
                $data[$field] = $existing[$field] ?? '';
            }
        }

        if ($this->acaraBeritaModel->update($id, $data)) {
            $updatedData = $this->acaraBeritaModel->find($id);
            return $this->response->setJSON(['status' => 'success', 'message' => 'Data berhasil diperbarui', 'data' => $updatedData]);
        }

        return $this->response->setJSON(['status' => 'error', 'message' => 'Gagal memperbarui data.']);
    }

    public function getAcaraDataPimpinan($id)
    {
        if (!session()->get('logged_in')) {
            return $this->response->setStatusCode(401)->setJSON(['error' => 'Unauthorized']);
        }

        $data = $this->acaraBeritaModel->find($id);
        if (!$data) {
            return $this->response->setStatusCode(404)->setJSON(['error' => 'Data tidak ditemukan.']);
        }

        $userId = session()->get('id');
        $role = session()->get('role');

        if ($role === 'user' && $data['user_id'] !== $userId) {
            return $this->response->setStatusCode(403)->setJSON(['error' => 'Anda tidak memiliki akses untuk melihat data ini.']);
        }

        return $this->response->setJSON($data);
    }
}