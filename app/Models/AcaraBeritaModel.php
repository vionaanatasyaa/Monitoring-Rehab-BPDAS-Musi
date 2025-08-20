<?php

namespace App\Models;

use CodeIgniter\Model;

class AcaraBeritaModel extends Model
{
    protected $table            = 'acara';
    protected $primaryKey       = 'id_acara';

    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    protected $allowedFields    = [
        'id_rehabilitasi',
        'user_id',
        'nomor_surat_permohonan',
        'tanggal_surat_permohonan',
        'file_surat_permohonan',
        'nomor_berita_acara',
        'tanggal_berita_acara',
        'file_berita_acara',
        'tahun_pengesahan',
        'file_rancangan_kegiatan',
        'file_peta',
        'status',
        'catatan',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules    = [];
    protected $validationMessages = [];
    protected $skipValidation     = false;

    /**
     * Mengambil data acara berita beserta informasi lokasi terkait berdasarkan ID Acara.
     *
     * @param int $id ID dari acara berita.
     * @return array|null Mengembalikan array data acara berita dan lokasi, atau null jika tidak ditemukan.
     */
    public function getAcaraWithLokasiById($id)
    {
        return $this->select(
                        'acara.*, ' .
                        'lokasi.nama_pemegang, ' .
                        'lokasi.alamat_kantor AS alamat, ' . // Menggunakan alamat_kantor sebagai alamat
                        'lokasi.lokasi AS nama_lokasi_teks, ' . // Kolom 'lokasi' di tabel lokasi mungkin nama lokasi tekstual
                        'lokasi.peta_PPKH AS file_peta_lokasi' // Menggunakan peta_PPKH sebagai file peta lokasi
                    )
                    ->join('lokasi', 'lokasi.id_rehabilitasi = acara.id_rehabilitasi', 'left')
                    ->find($id);
    }

    /**
     * Mengambil semua data acara berita beserta informasi lokasi terkait.
     *
     * @param int|null $userId ID pengguna (opsional).
     * @param bool $isAdmin Apakah pengguna adalah admin.
     * @return array Mengembalikan array data acara berita dan lokasi.
     */
  public function getAcaraWithLokasi($userId = null, $isPimpinan = false)
{
    $builder = $this->db->table($this->table);
    $builder->select(
        'acara.*, ' .
        'lokasi.nama_pemegang, ' .
        'lokasi.alamat_kantor AS alamat, ' .
        'lokasi.lokasi AS nama_lokasi_teks, ' .
        'lokasi.peta_PPKH AS file_peta_lokasi'
    );
    $builder->join('lokasi', 'lokasi.id_rehabilitasi = acara.id_rehabilitasi', 'left');

    // Filter status berdasarkan peran pengguna
    if ($isPimpinan) {
        // Jika peran pimpinan, tampilkan hanya 'diproses' dan 'lengkap'
        $builder->whereIn('acara.status', ['diproses', 'lengkap']);
    } else {
        // Jika peran user biasa, tampilkan 'diproses', 'lengkap', dan 'belum lengkap'
        $builder->whereIn('acara.status', ['diproses', 'lengkap', 'belum lengkap']);
    }

    // Filter berdasarkan user_id hanya jika bukan pimpinan dan user_id disediakan
    if (!$isPimpinan && $userId !== null) {
        $builder->where('acara.user_id', $userId);
    }

    $builder->orderBy('acara.tanggal_berita_acara', 'DESC');

    $query = $builder->get();

    if ($query === false) {
        log_message('error', 'Database query failed in AcaraBeritaModel->getAcaraWithLokasi(): ' . $this->db->error()['message']);
        log_message('error', 'Query string: ' . $this->db->getLastQuery());
        return [];
    }

    return $query->getResultArray();
}
}