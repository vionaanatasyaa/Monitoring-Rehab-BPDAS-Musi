<?php

namespace App\Controllers;

use App\Models\AcaraBeritaModel;
use App\Models\LokasiModel;
use App\Models\PenanamanModel;
use App\Models\PenilaianModel;
use App\Models\Pemeliharaan1Model;
use App\Models\Pemeliharaan2Model;

class LaporanPimpinanController extends BaseController
{
    public function index()
    {
        return view('pimpinan/disetujui_pimpinan'); // halaman awal filter
    }

    public function generate()
    {
        $acaraBeritaModel = new AcaraBeritaModel();
        $lokasiModel = new LokasiModel();
        $penanamanModel = new PenanamanModel();
        $penilaianModel = new PenilaianModel();
        $pemeliharaan1Model = new Pemeliharaan1Model();
        $pemeliharaan2Model = new Pemeliharaan2Model();

        // Ambil field-field yang dicentang
        $selectedFields = [
            'acara' => $this->request->getGet('fields_acara') ?? [],
            'lokasi' => $this->request->getGet('fields_lokasi') ?? [],
            'penanaman' => $this->request->getGet('fields_penanaman') ?? [],
            'penilaian' => $this->request->getGet('fields_penilaian') ?? [],
            'pemeliharaan1' => $this->request->getGet('fields_pemeliharaan1') ?? [],
            'pemeliharaan2' => $this->request->getGet('fields_pemeliharaan2') ?? []
        ];

        // Buat hasil kosong
        $results = [];

        // Ambil data dari masing-masing tabel jika ada field yang dipilih
        if (!empty($selectedFields['acara'])) {
            $acaraData = $acaraBeritaModel->select(implode(',', $selectedFields['acara']))->findAll();
            $results = $this->gabungkanData($results, $acaraData, $selectedFields['acara']);
        }

        if (!empty($selectedFields['lokasi'])) {
            $lokasiData = $lokasiModel->select(implode(',', $selectedFields['lokasi']))->findAll();
            $results = $this->gabungkanData($results, $lokasiData, $selectedFields['lokasi']);
        }

        if (!empty($selectedFields['penanaman'])) {
            $penanamanData = $penanamanModel->select(implode(',', $selectedFields['penanaman']))->findAll();
            $results = $this->gabungkanData($results, $penanamanData, $selectedFields['penanaman']);
        }

        if (!empty($selectedFields['penilaian'])) {
            $penilaianData = $penilaianModel->select(implode(',', $selectedFields['penilaian']))->findAll();
            $results = $this->gabungkanData($results, $penilaianData, $selectedFields['penilaian']);
        }

        if (!empty($selectedFields['pemeliharaan1'])) {
            $pemeliharaan1Data = $pemeliharaan1Model->select(implode(',', $selectedFields['pemeliharaan1']))->findAll();
            $results = $this->gabungkanData($results, $pemeliharaan1Data, $selectedFields['pemeliharaan1']);
        }

        if (!empty($selectedFields['pemeliharaan2'])) {
            $pemeliharaan2Data = $pemeliharaan2Model->select(implode(',', $selectedFields['pemeliharaan2']))->findAll();
            $results = $this->gabungkanData($results, $pemeliharaan2Data, $selectedFields['pemeliharaan2']);
        }

        return view('pimpinan/laporan_finalpim', [
            'selectedFields' => $selectedFields,
            'results' => $results,
        ]);
    }

    // Fungsi untuk menyatukan hasil dari beberapa tabel menjadi 1 array baris per baris
    private function gabungkanData($existingData, $newData, $fields)
    {
        $final = [];

        $rowCount = max(count($existingData), count($newData));

        for ($i = 0; $i < $rowCount; $i++) {
            $row = $existingData[$i] ?? [];
            foreach ($fields as $field) {
                $row[$field] = $newData[$i][$field] ?? null;
            }
            $final[$i] = $row;
        }

        return $final;
    }
}