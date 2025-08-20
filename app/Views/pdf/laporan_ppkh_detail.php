<!DOCTYPE html>
<html>
<head>
    <title><?= esc($title ?? 'Laporan Data PPKH') ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            font-size: 10pt;
        }
        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .header img {
            max-width: 100px; /* Sesuaikan ukuran logo */
            margin-bottom: 10px;
        }
        .header p {
            margin: 0;
            font-size: 11pt;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
            vertical-align: top; /* Agar konten tidak terpotong */
        }
        th {
            background-color: #f2f2f2;
            font-size: 10pt;
        }
        .info-section {
            margin-bottom: 20px;
        }
        .info-section p {
            margin: 5px 0;
        }
        .signature-block {
            margin-top: 50px;
            text-align: right;
        }
        .signature-block p {
            margin: 5px 0;
        }
    </style>
</head>
<body>
    <div class="header">
        <p>BADAN NARKOTIKA NASIONAL KOTA PALEMBANG</p>
        <p>DIVISI EVALUASI PROGRAM BPDAS MUSI</p>
    </div>
    <h1><?= esc($title ?? 'Laporan Detail Data PPKH') ?></h1>

    <?php if (isset($ppkh) && !empty($ppkh)): ?>
        <div class="info-section">
            <p><strong>Email:</strong> <?= esc($ppkh['email'] ?? '-') ?></p>
            <p><strong>Nama Pemegang:</strong> <?= esc($ppkh['nama_pemegang'] ?? '-') ?></p>
            <p><strong>Alamat Kantor:</strong> <?= esc($ppkh['alamat_kantor'] ?? '-') ?></p>
            <p><strong>Narahubung:</strong> <?= esc($ppkh['narahubung'] ?? '-') ?></p>
            <p><strong>Nomor HP:</strong> <?= esc($ppkh['nomor_HP'] ?? '-') ?></p>
            <p><strong>Jenis PPKH:</strong> <?= esc($ppkh['jenis_PPKH'] ?? '-') ?></p>
            <p><strong>Luas:</strong> <?= esc($ppkh['luas'] ?? '-') ?> Ha</p>
            <p><strong>No. SK:</strong> <?= esc($ppkh['no_SK'] ?? '-') ?></p>
            <p><strong>Tanggal SK:</strong> <?= esc($ppkh['tanggal_SK'] ?? '-') ?></p>
            <p><strong>Lokasi:</strong> <?= esc($ppkh['lokasi'] ?? '-') ?></p>
            <p><strong>Desa:</strong> <?= esc($ppkh['desa'] ?? '-') ?></p>
            <p><strong>Kecamatan:</strong> <?= esc($ppkh['kecamatan'] ?? '-') ?></p>
            <p><strong>Kabupaten:</strong> <?= esc($ppkh['kabupaten'] ?? '-') ?></p>
            <p><strong>Provinsi:</strong> <?= esc($ppkh['provinsi'] ?? '-') ?></p>
            <p><strong>Status:</strong> <?= esc($ppkh['status'] ?? '-') ?></p>
            <p><strong>Tanggal Pengajuan:</strong> <?= esc($ppkh['created_at'] ?? '-') ?></p>
            <p><strong>Diperbarui Pada:</strong> <?= esc($ppkh['updated_at'] ?? '-') ?></p>

            <?php if (!empty($ppkh['file_sk'])): ?>
                <p><strong>File SK:</strong> <a href="<?= base_url($ppkh['file_sk']) ?>" target="_blank">Lihat SK</a></p>
            <?php endif; ?>
            <?php if (!empty($ppkh['peta_PPKH'])): ?>
                <p><strong>Peta PPKH:</strong> <a href="<?= base_url($ppkh['peta_PPKH']) ?>" target="_blank">Lihat Peta</a></p>
            <?php endif; ?>
        </div>

        <div class="signature-block">
            <p>Palembang, <?= date('d F Y') ?></p>
            <p>Mengetahui,</p>
            <p>Kepala BNNK Palembang</p>
            <br><br><br> <p>(_________________________)</p>
        </div>

    <?php else: ?>
        <p>Data PPKH tidak tersedia.</p>
    <?php endif; ?>
</body>
</html>