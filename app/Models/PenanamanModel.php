<?php

namespace App\Models;

use CodeIgniter\Model;

class PenanamanModel extends Model
{
    protected $table = 'penanaman';
    protected $primaryKey = 'id_penanaman';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'user_id',
        'id_rehabilitasi',
        'thn_tanam_blok1',
        'luas_tanam_ha_blok1',
        'desa_blok1',
        'kecamatan_blok1',
        'kabupaten_blok1',
        'provinsi_blok1',
        'fungsi_kh_blok1',
        'nama_kh_blok1',
        'link_foto_blok1',
        'mon_freq_thn_blok1',
        'no_surat_mohon_po_blok1',
        'tgl_surat_mohon_po_blok1',
        'file_surat_mohon_po_blok1',
        'no_ba_mon_po_blok1',
        'tgl_ba_mon_po_blok1',
        'file_ba_mon_po_blok1',
        'thn_tanam_blok2',
        'luas_tanam_ha_blok2',
        'desa_blok2',
        'kecamatan_blok2',
        'kabupaten_blok2',
        'provinsi_blok2',
        'fungsi_kh_blok2',
        'nama_kh_blok2',
        'link_foto_blok2',
        'mon_freq_thn_blok2',
        'no_surat_mohon_po_blok2',
        'tgl_surat_mohon_po_blok2',
        'file_surat_mohon_po_blok2',
        'no_ba_mon_po_blok2',
        'tgl_ba_mon_po_blok2',
        'file_ba_mon_po_blok2',
        'thn_tanam_blok3',
        'luas_tanam_ha_blok3',
        'desa_blok3',
        'kecamatan_blok3',
        'kabupaten_blok3',
        'provinsi_blok3',
        'fungsi_kh_blok3',
        'nama_kh_blok3',
        'link_foto_blok3',
        'mon_freq_thn_blok3',
        'no_surat_mohon_po_blok3',
        'tgl_surat_mohon_po_blok3',
        'file_surat_mohon_po_blok3',
        'no_ba_mon_po_blok3',
        'tgl_ba_mon_po_blok3',
        'file_ba_mon_po_blok3',
        'status',
        'catatan'
    ];

    /**
     * Mengambil semua data penanaman beserta nama_pemegang dari tabel lokasi.
     * Digunakan untuk tampilan admin atau jika tidak ada ID penanaman spesifik.
     * Menggunakan LEFT JOIN untuk memastikan semua data penanaman tetap tampil.
     *
     * @param int|null $id ID Penanaman (opsional)
     * @return array|null
     */
    public function getPenanamanWithLokasi($id = null)
    {
        // Menggunakan $this untuk chaining metode query builder
        $this->select('penanaman.*, lokasi.nama_pemegang'); // Select nama_pemegang from lokasi
        $this->join('lokasi', 'lokasi.id_rehabilitasi = penanaman.id_rehabilitasi', 'left'); // Menggunakan LEFT JOIN
        if ($id) {
            return $this->where('penanaman.id_penanaman', $id)->first();
        }
        return $this->orderBy('penanaman.created_at', 'DESC')->findAll();
    }

    /**
     * Mengambil data penanaman berdasarkan user ID (untuk pengguna non-admin).
     * Mengambil data terbaru berdasarkan created_at.
     * Menggunakan LEFT JOIN untuk memastikan semua data penanaman tetap tampil.
     *
     * @param int $userId ID Pengguna
     * @return array
     */
    public function getLatestPenanamanByUserId($userId)
    {
        return $this->select('penanaman.*, lokasi.nama_pemegang')
                    ->join('lokasi', 'lokasi.id_rehabilitasi = penanaman.id_rehabilitasi', 'left') // Menggunakan LEFT JOIN
                    ->where('penanaman.user_id', $userId)
                    ->orderBy('penanaman.created_at', 'DESC')
                    ->findAll();
    }

    
    public function getAvailableLokasiForPenanamanDropdown()
    {
        // Ambil semua id_rehabilitasi yang sudah ada di tabel penanaman
        $existingPenanamanLokasiIds = $this->select('id_rehabilitasi')->distinct()->findAll();
        $excludedLokasiIds = array_column($existingPenanamanLokasiIds, 'id_rehabilitasi');

        // Bangun query untuk mendapatkan lokasi yang memiliki status 'lengkap' di tabel 'acara'
        $builder = $this->db->table('lokasi');
        $builder->select('lokasi.id_rehabilitasi, lokasi.nama_pemegang');
        // Join dengan tabel 'acara' untuk memfilter berdasarkan status acara
        $builder->join('acara', 'acara.id_rehabilitasi = lokasi.id_rehabilitasi', 'inner');
        $builder->where('acara.status', 'lengkap'); // Filter berdasarkan status 'lengkap' di tabel 'acara'

        // Kecualikan lokasi yang sudah memiliki entri di tabel penanaman
        if (!empty($excludedLokasiIds)) {
            $builder->whereNotIn('lokasi.id_rehabilitasi', $excludedLokasiIds);
        }

        $builder->distinct(); // Pastikan id_rehabilitasi yang unik
        $builder->orderBy('lokasi.nama_pemegang', 'ASC'); // Urutkan untuk pengalaman dropdown yang lebih baik

        return $builder->get()->getResultArray();
    }

   
    public function getPenanamanWithLokasiAndStatus($isPimpinan = false)
{
    $this->select('penanaman.*, lokasi.nama_pemegang');
    $this->join('lokasi', 'lokasi.id_rehabilitasi = penanaman.id_rehabilitasi', 'left');

    // Tambahkan filter status berdasarkan peran pengguna
    if ($isPimpinan) {
        // Jika peran pimpinan, tampilkan hanya 'diproses' dan 'lengkap'
        $this->whereIn('penanaman.status', ['diproses', 'lengkap']);
    } else {
        // Jika peran user, tampilkan 'diproses', 'lengkap', dan 'belum lengkap'
        $this->whereIn('penanaman.status', ['diproses', 'lengkap', 'belum lengkap']);
    }

    return $this->orderBy('penanaman.created_at', 'DESC')->findAll();
}
}
