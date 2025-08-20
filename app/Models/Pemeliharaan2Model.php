<?php

namespace App\Models;

use CodeIgniter\Model;

class Pemeliharaan2Model extends Model
{
    protected $table = 'pemeliharaan2';
    protected $primaryKey = 'id_pemeliharaan2';
    protected $useTimestamps = true; // Mengaktifkan created_at dan updated_at
    protected $allowedFields = [
        'user_id',
        'id_rehabilitasi', // Ini akan menjadi foreign key ke tabel lokasi atau penanaman
        'blok1_tahun_pelaksanaan_p2',
        'blok1_luas_ha_p2',
        'blok1_link_foto_geotagging_p2',
        'blok1_jumlah_monitoring_p2',
        'blok1_no_surat_permohonan_monitoring_p2',
        'blok1_tgl_surat_permohonan_monitoring_p2',
        'blok1_file_surat_permohonan_monitoring_p2',
        'blok1_no_ba_monitoring_p2',
        'blok1_tgl_ba_monitoring_p2',
        'blok1_file_ba_monitoring_p2',
        'blok2_tahun_pelaksanaan_p2',
        'blok2_luas_ha_p2',
        'blok2_link_foto_geotagging_p2',
        'blok2_jumlah_monitoring_p2',
        'blok2_no_surat_permohonan_monitoring_p2',
        'blok2_tgl_surat_permohonan_monitoring_p2',
        'blok2_file_surat_permohonan_monitoring_p2',
        'blok2_no_ba_monitoring_p2',
        'blok2_tgl_ba_monitoring_p2',
        'blok2_file_ba_monitoring_p2',
        'blok3_tahun_pelaksanaan_p2',
        'blok3_luas_ha_p2',
        'blok3_link_foto_geotagging_p2',
        'blok3_jumlah_monitoring_p2',
        'blok3_no_surat_permohonan_monitoring_p2',
        'blok3_tgl_surat_permohonan_monitoring_p2',
        'blok3_file_surat_permohonan_monitoring_p2',
        'blok3_no_ba_monitoring_p2',
        'blok3_tgl_ba_monitoring_p2',
        'blok3_file_ba_monitoring_p2',
        'status',
        'catatan'
    ];

    /**
     * Mengambil semua data pemeliharaan2 beserta nama_pemegang dari tabel lokasi
     * dan status pemeliharaan1 dari tabel pemeliharaan1 (yang statusnya 'lengkap').
     *
     * @return array
     */
    public function getPemeliharaan2WithRelatedData()
    {
        return $this->select('pemeliharaan2.*, lokasi.nama_pemegang, pemeliharaan1.status AS status_pemeliharaan1')
            ->join('lokasi', 'lokasi.id_rehabilitasi = pemeliharaan2.id_rehabilitasi', 'left')
            ->join('pemeliharaan1', 'pemeliharaan1.id_rehabilitasi = pemeliharaan2.id_rehabilitasi', 'left')
            ->orderBy('pemeliharaan2.created_at', 'DESC')
            ->findAll();
    }

    /**
     * Mengambil satu data pemeliharaan2 berdasarkan ID dengan informasi terkait
     * (nama_pemegang dari lokasi dan status pemeliharaan1 dari tabel pemeliharaan1).
     *
     * @param int $id
     * @return array|null
     */
    public function getPemeliharaan2ByIdWithRelatedData($id)
    {
        return $this->select('pemeliharaan2.*, lokasi.nama_pemegang, pemeliharaan1.status AS status_pemeliharaan1')
            ->join('lokasi', 'lokasi.id_rehabilitasi = pemeliharaan2.id_rehabilitasi', 'left')
            ->join('pemeliharaan1', 'pemeliharaan1.id_rehabilitasi = pemeliharaan2.id_rehabilitasi', 'left')
            ->where('pemeliharaan2.id_pemeliharaan2', $id)
            ->first();
    }

    /**
     * Mengambil data id_rehabilitasi dan nama_pemegang dari tabel lokasi
     * yang statusnya 'lengkap' di tabel pemeliharaan1 dan belum ada di tabel pemeliharaan2.
     *
     * @return array
     */
    public function getLokasiForDropdown()
    {
        return $this->db->table('lokasi')
            ->select('lokasi.id_rehabilitasi, lokasi.nama_pemegang')
            ->join('pemeliharaan1', 'pemeliharaan1.id_rehabilitasi = lokasi.id_rehabilitasi')
            ->where('pemeliharaan1.status', 'lengkap')
            ->whereNotIn('lokasi.id_rehabilitasi', function($builder) {
                $builder->select('id_rehabilitasi')->from('pemeliharaan2');
            })
            ->get()
            ->getResultArray();
    }
}