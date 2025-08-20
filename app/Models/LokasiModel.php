<?php namespace App\Models;

use CodeIgniter\Model;

class LokasiModel extends Model
{
    protected $table = 'lokasi';
    protected $primaryKey = 'id_rehabilitasi'; // Primary key untuk tabel tahap1
    protected $allowedFields = [
        'email', 'nama_pemegang', 'alamat_kantor', 'narahubung', 'nomor_HP',
        'jenis_PPKH', 'luas', 'lokasi',
        'desa', 'kecamatan', 'kabupaten', 'provinsi',
        'file_sk', 'peta_PPKH',
        'no_surat_usulan_penlok', 'tanggal_surat_usulan_penlok', 'file_surat_usulan_penlok',
        'no_sk_penlok', 'tanggal_sk_penlok', 'luas_penlok',
        'desa_penlok1', 'kecamatan_penlok1', 'kabupaten_penlok1', 'provinsi_penlok1',
        'desa_penlok2', 'kecamatan_penlok2', 'kabupaten_penlok2', 'provinsi_penlok2',
        'desa_penlok3', 'kecamatan_penlok3', 'kabupaten_penlok3', 'provinsi_penlok3',
        'status', 'catatan','no_sk_penlok','tanggal_sk_penlok', 'file_sk_penlok','user_id'
      
    ];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

}