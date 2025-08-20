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
            background-color: #6b9b78; /* Warna hijau */
            color: white; /* Warna teks putih agar kontras */
            text-align: center; /* Teks di tengah */
            font-size: 10pt;
        }
        .info-section {
            margin-bottom: 20px;
        }
        .signature-block {
            margin-top: 50px;
            text-align: right;
        }
        .signature-block p {
            margin-bottom: 60px; /* Ruang untuk tanda tangan */
            margin-right: 50px;
        }
        .footer {
            text-align: center;
            margin-top: 50px;
            font-size: 8pt;
            color: #777;
        }
    </style>
</head>
<body>
    <div class="header">
    </div>

    <h1><?= esc($title ?? 'Laporan PPKH') ?></h1>

    <?php if (isset($ppkh)): ?>
        <div class="info-section">
            <table>
                <tr>
                    <th>Informasi</th>
                    <th>Detail</th>
                </tr>
                <tr>
                    <td>Email</td>
                    <td><?= esc($ppkh['email'] ?? '-') ?></td>
                </tr>
                <tr>
                    <td>Nama Pemegang</td>
                    <td><?= esc($ppkh['nama_pemegang'] ?? '-') ?></td>
                </tr>
                <tr>
                    <td>Alamat Kantor</td>
                    <td><?= esc($ppkh['alamat_kantor'] ?? '-') ?></td>
                </tr>
                <tr>
                    <td>Narahubung</td>
                    <td><?= esc($ppkh['narahubung'] ?? '-') ?></td>
                </tr>
                <tr>
                    <td>Nomor HP</td>
                    <td><?= esc($ppkh['nomor_HP'] ?? '-') ?></td>
                </tr>
                <tr>
                    <td>Jenis PPKH</td>
                    <td><?= esc($ppkh['jenis_PPKH'] ?? '-') ?></td>
                </tr>
                <tr>
                    <td>Luas</td>
                    <td><?= esc($ppkh['luas'] ?? '-') ?> Ha</td>
                </tr>
                <tr>
                    <td>No. SK</td>
                    <td><?= esc($ppkh['no_SK'] ?? '-') ?></td>
                </tr>
                <tr>
                    <td>Tanggal SK</td>
                    <td><?= esc($ppkh['tanggal_SK'] ?? '-') ?></td>
                </tr>
                <tr>
                    <td>Lokasi</td>
                    <td><?= esc($ppkh['lokasi'] ?? '-') ?></td>
                </tr>
                <tr>
                    <td>Desa</td>
                    <td><?= esc($ppkh['desa'] ?? '-') ?></td>
                </tr>
                <tr>
                    <td>Kecamatan</td>
                    <td><?= esc($ppkh['kecamatan'] ?? '-') ?></td>
                </tr>
                <tr>
                    <td>Kabupaten</td>
                    <td><?= esc($ppkh['kabupaten'] ?? '-') ?></td>
                </tr>
                <tr>
                    <td>Provinsi</td>
                    <td><?= esc($ppkh['provinsi'] ?? '-') ?></td>
                </tr>
                <tr>
                    <td>Tanggal Pengajuan</td>
                    <td><?= esc($ppkh['created_at'] ?? '-') ?></td>
                </tr>
                <tr>
                    <td>Diperbarui Pada</td>
                    <td><?= esc($ppkh['updated_at'] ?? '-') ?></td>
                </tr>
                <?php if (!empty($ppkh['file_sk'])): ?>
                <tr>
                    <td>File SK</td>
                    <td><a href="<?= base_url($ppkh['file_sk']) ?>" target="_blank">Lihat SK</a></td>
                </tr>
                <?php endif; ?>
                <?php if (!empty($ppkh['peta_PPKH'])): ?>
                <tr>
                    <td>Peta PPKH</td>
                    <td><a href="<?= base_url($ppkh['peta_PPKH']) ?>" target="_blank">Lihat Peta</a></td>
                </tr>
                <?php endif; ?>
            </table>
        </div>

        <div class="signature-block">
            <p>Palembang, <?= date('d F Y') ?></p>
        </div>

    <?php else: ?>
        <p>Data PPKH tidak tersedia.</p>
    <?php endif; ?>

    <div class="footer">
        Managed by Divisi Evaluasi Program BPDAS Musi
    </div>
</body>
</html>