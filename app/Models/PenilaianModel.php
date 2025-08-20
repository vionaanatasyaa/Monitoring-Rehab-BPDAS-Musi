<?php

namespace App\Models;

use CodeIgniter\Model;

class PenilaianModel extends Model
{
    protected $table = 'penilaian'; // Nama tabel database untuk penilaian
    protected $primaryKey = 'id_penilaian';
    protected $useTimestamps = true; // Mengaktifkan created_at dan updated_at

    protected $allowedFields = [
        'user_id',
        'id_rehabilitasi',
        'nomor_surat_permohonan_penilaian',
        'tanggal_surat_permohonan_penilaian',
        'file_surat_permohonan_penilaian',
        'link_foto_geotagging_tanaman',
        'nomor_sk_tim_penilai',
        'tanggal_sk_tim_penilai',
        'file_sk_tim_penilai',
        'nomor_ba_hasil_penilaian',
        'tanggal_ba_hasil_penilaian',
        'file_ba_hasil_penilaian',
        'nomor_ba_serah_terima',
        'tanggal_ba_serah_terima',
        'file_ba_serah_terima',
        'peta_hasil_penilaian_tanaman_pdf',
        'peta_hasil_penilaian_tanaman_shp',
        'status', // Default 'DIPROSES'
        'catatan',
    ];

    /**
     * Mengambil data penilaian dengan join ke tabel rehabilitasi (pemeliharaan2) dan lokasi.
     *
     * @param int|null $userId ID Pengguna (jika bukan admin)
     * @param bool $isAdmin Apakah pengguna adalah admin
     * @return array
     */
    public function getPenilaianWithRehabilitasi($userId = null, $isAdmin = false)
    {
        $builder = $this->db->table($this->table)
                      ->select('penilaian.*, pemeliharaan2.id_rehabilitasi, lokasi.nama_pemegang')
                      // JOIN pemeliharaan2 ke penilaian melalui id_rehabilitasi
                      ->join('pemeliharaan2', 'pemeliharaan2.id_rehabilitasi = penilaian.id_rehabilitasi')
                      // JOIN lokasi ke pemeliharaan2 melalui id_rehabilitasi (karena id_rehabilitasi adalah PK di lokasi)
                      ->join('lokasi', 'lokasi.id_rehabilitasi = pemeliharaan2.id_rehabilitasi'); // Baris ini telah diperbaiki


        if (!$isAdmin && $userId) {
            $builder->where('penilaian.user_id', $userId);
        }
        
        $query = $builder->orderBy('penilaian.created_at', 'DESC')->get();

        if ($query === false) {
            log_message('critical', 'Database Query Failed in PenilaianModel->getPenilaianWithRehabilitasi: ' . $this->db->error()['message'] . ' | Query: ' . $this->db->getLastQuery());
            return [];
        }

        return $query->getResultArray();
    }
    
     public function getPenilaianPenanamanBerhasil()
    {
        $builder = $this->db->table($this->table)
                        ->select('penilaian.*, pemeliharaan2.id_rehabilitasi, lokasi.nama_pemegang')
                        ->join('pemeliharaan2', 'pemeliharaan2.id_rehabilitasi = penilaian.id_rehabilitasi')
                        ->join('lokasi', 'lokasi.id_rehabilitasi = pemeliharaan2.id_rehabilitasi')
                        ->where('penilaian.status', 'penanaman berhasil'); // Filter untuk status 'penanaman berhasil'

        $query = $builder->orderBy('penilaian.created_at', 'DESC')->get();

        if ($query === false) {
            log_message('critical', 'Database Query Failed in PenilaianModel->getPenilaianPenanamanBerhasil: ' . $this->db->error()['message'] . ' | Query: ' . $this->db->getLastQuery());
            return [];
        }

        return $query->getResultArray();
    }

       public function getPemeliharaan2ForPenilaianDropdown()
    {
        return $this->db->table('pemeliharaan2')
            ->select('pemeliharaan2.id_rehabilitasi, lokasi.nama_pemegang')
            ->join('lokasi', 'lokasi.id_rehabilitasi = pemeliharaan2.id_rehabilitasi', 'left')
            ->where('pemeliharaan2.status', 'lengkap')
            ->whereNotIn('pemeliharaan2.id_rehabilitasi', function($builder) {
                $builder->select('id_rehabilitasi')->from('penilaian');
            })
            ->get()
            ->getResultArray();
    }
}