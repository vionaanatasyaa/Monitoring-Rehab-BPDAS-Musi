<?php

namespace App\Models;

use CodeIgniter\Model;

class Pemeliharaan1Model extends Model
{
    protected $table = 'pemeliharaan1';
    protected $primaryKey = 'id_pemeliharaan1';
    protected $useTimestamps = true; // Mengaktifkan created_at dan updated_at
    protected $allowedFields = [
        'user_id',
        'id_rehabilitasi',
        'penanaman_id',
        'blok1_tahun_pelaksanaan_p1',
        'blok1_luas_ha_p1',
        'blok1_link_foto_geotagging_p1',
        'blok1_jumlah_monitoring_p1',
        'blok1_no_surat_permohonan_monitoring',
        'blok1_tgl_surat_permohonan_monitoring',
        'blok1_file_surat_permohonan_monitoring',
        'blok1_no_ba_hasil_monitoring',
        'blok1_tgl_ba_hasil_monitoring',
        'blok1_file_ba_hasil_monitoring', // Akan menyimpan JSON string dari array nama file
        'blok2_tahun_pelaksanaan_p1',
        'blok2_luas_ha_p1',
        'blok2_link_foto_geotagging_p1',
        'blok2_jumlah_monitoring_p1',
        'blok2_no_surat_permohonan_monitoring',
        'blok2_tgl_surat_permohonan_monitoring',
        'blok2_file_surat_permohonan_monitoring',
        'blok2_no_ba_hasil_monitoring',
        'blok2_tgl_ba_hasil_monitoring',
        'blok2_file_ba_hasil_monitoring', // Akan menyimpan JSON string dari array nama file
        'blok3_tahun_pelaksanaan_p1',
        'blok3_luas_ha_p1',
        'blok3_link_foto_geotagging_p1',
        'blok3_jumlah_monitoring_p1',
        'blok3_no_surat_permohonan_monitoring',
        'blok3_tgl_surat_permohonan_monitoring',
        'blok3_file_surat_permohonan_monitoring',
        'blok3_no_ba_hasil_monitoring',
        'blok3_tgl_ba_hasil_monitoring',
        'blok3_file_ba_hasil_monitoring', // Akan menyimpan JSON string dari array nama file
        'status', // Kolom status baru
        'catatan' // Kolom catatan baru
    ];

    /**
     * Mengambil semua data pemeliharaan1 beserta nama_pemegang dari tabel lokasi
     * dan status penanaman dari tabel penanaman.
     * Digunakan untuk tampilan admin.
     *
     * @return array
     */
    public function getPemeliharaan1WithRelatedData()
    {
        return $this->select('pemeliharaan1.*, lokasi.nama_pemegang, penanaman.status AS status_penanaman')
                    ->join('lokasi', 'lokasi.id_rehabilitasi = pemeliharaan1.id_rehabilitasi', 'left') // Gunakan LEFT JOIN
                    ->join('penanaman', 'penanaman.id_penanaman = pemeliharaan1.penanaman_id', 'left') // Gunakan LEFT JOIN
                    ->orderBy('pemeliharaan1.created_at', 'DESC')
                    ->findAll();
    }

    /**
     * Mengambil satu data pemeliharaan1 berdasarkan ID dengan informasi terkait
     * (nama_pemegang dari lokasi dan status penanaman dari penanaman).
     *
     * @param int $id ID Pemeliharaan1
     * @return array|null
     */
    public function getLatestPemeliharaan1ById($id)
    {
        return $this->select('pemeliharaan1.*, lokasi.nama_pemegang, penanaman.status AS status_penanaman')
                    ->join('lokasi', 'lokasi.id_rehabilitasi = pemeliharaan1.id_rehabilitasi', 'left') // Gunakan LEFT JOIN
                    ->join('penanaman', 'penanaman.id_penanaman = pemeliharaan1.penanaman_id', 'left') // Gunakan LEFT JOIN
                    ->where('pemeliharaan1.id_pemeliharaan1', $id)
                    ->first();
    }

    /**
     * Mengambil data pemeliharaan1 berdasarkan user ID (untuk pengguna non-admin).
     * Mengambil data terbaru berdasarkan created_at.
     *
     * @param int $userId ID Pengguna
     * @return array
     */
    public function getLatestPemeliharaan1ByUserId($userId)
    {
        return $this->select('pemeliharaan1.*, lokasi.nama_pemegang, penanaman.status AS status_penanaman')
                    ->join('lokasi', 'lokasi.id_rehabilitasi = pemeliharaan1.id_rehabilitasi', 'left') // Gunakan LEFT JOIN
                    ->join('penanaman', 'penanaman.id_penanaman = pemeliharaan1.penanaman_id', 'left') // Gunakan LEFT JOIN
                    ->where('pemeliharaan1.user_id', $userId)
                    ->orderBy('pemeliharaan1.created_at', 'DESC')
                    ->findAll();
    }

    /**
     * Mengambil data penanaman dengan status 'lengkap' beserta nama_pemegang dari lokasi.
     * Digunakan untuk dropdown di form pemeliharaan1.
     *
     * @return array
     */
    public function getPenanamanForPemeliharaanDropdown()
    {
        // Asumsi PenanamanModel sudah ada dan memiliki metode getPenanamanWithLokasiAndStatus
        $penanamanModel = new PenanamanModel();
        return $penanamanModel->getPenanamanWithLokasiAndStatus('lengkap');
    }

    /**
     * Mengambil data penanaman dengan status 'lengkap' yang belum ada di tabel pemeliharaan1.
     * Digunakan untuk dropdown di form tambah data pemeliharaan1.
     * Mengambil id_rehabilitasi dan nama_pemegang dari tabel lokasi.
     *
     * @return array
     */
    public function getAvailablePenanamanForPemeliharaanDropdown()
    {
        $penanamanModel = new PenanamanModel();

        // Ambil semua penanaman_id yang sudah ada di tabel pemeliharaan1
        $existingPemeliharaanIds = $this->select('penanaman_id')->findAll();
        $excludedPenanamanIds = array_column($existingPemeliharaanIds, 'penanaman_id');

        // Dapatkan semua penanaman dengan lokasi terkait dan status 'lengkap'
        // Ini akan mengembalikan penanaman.* (termasuk id_rehabilitasi) dan lokasi.nama_pemegang
        $availablePenanaman = $penanamanModel->getPenanamanWithLokasiAndStatus('lengkap');

        // Filter hasil untuk mengecualikan penanaman yang sudah ada di tabel pemeliharaan1
        $filteredPenanaman = [];
        foreach ($availablePenanaman as $penanaman) {
            if (!in_array($penanaman['id_penanaman'], $excludedPenanamanIds)) {
                $filteredPenanaman[] = $penanaman;
            }
        }
        return $filteredPenanaman;
    }

     // Metode baru untuk pimpinan yang memfilter berdasarkan status
    public function getPemeliharaanByStatusesForPimpinan(array $statuses)
    {
        return $this->select('pemeliharaan1.*, users.nama_pemegang, penanaman.id_rehabilitasi')
                    ->join('users', 'users.id = pemeliharaan1.user_id', 'left')
                    ->join('penanaman', 'penanaman.id = pemeliharaan1.penanaman_id', 'left')
                    ->whereIn('pemeliharaan1.status', $statuses)
                    ->findAll();
    }

    
}
