<!DOCTYPE html>
<html>
<head>
    <title><?= esc($reportTitle) ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 10px; /* Mengurangi margin halaman agar lebih banyak ruang untuk tabel */
            font-size: 8pt; /* Ukuran font umum yang lebih kecil */
        }
        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 15px; /* Mengurangi margin bawah judul */
            font-size: 14pt; /* Ukuran judul laporan */
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            /* table-layout: auto; (default) - atau fixed jika Anda ingin kontrol lebar kolom manual */
            /* Jika table-layout: fixed; digunakan, Anda perlu mengatur width untuk setiap TH */
        }
        th, td {
            border: 1px solid #ddd; /* Border sel yang lebih lembut */
            padding: 4px 6px; /* Padding sel yang lebih kecil lagi */
            text-align: left;
            vertical-align: top; /* Konten sel rata atas */
            word-wrap: break-word; /* Memastikan teks panjang mematahkan baris */
            /* Pastikan tidak ada `min-width` yang tidak perlu */
        }
        /* Gaya spesifik untuk HEADER tabel (THEAD TH) */
        thead th {
            background-color: #6b9b78; /* Warna hijau untuk background header */
            color: white;             /* Warna teks putih untuk header */
            font-weight: bold;
            text-transform: uppercase; /* Teks header huruf besar (opsional) */
            font-size: 8pt; /* Ukuran font header sama dengan body */
            white-space: nowrap; /* Mencegah teks header membungkus jika memungkinkan */
        }
        /* Gaya opsional untuk baris genap agar lebih mudah dibaca */
        tbody tr:nth-child(even) {
            background-color: #f9f9f9; /* Warna abu-abu sangat muda untuk baris genap */
        }
    </style>
</head>
<body>
    <h1><?= esc($reportTitle) ?></h1>

    <table>
        <thead>
            <tr>
                <?php foreach ($selectedColumns as $col): ?>
                    <th>
                        <?= esc($columnDisplayNames[$col] ?? ucfirst(str_replace('_', ' ', $col))) ?>
                    </th>
                <?php endforeach; ?>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($data)): ?>
                <?php foreach ($data as $row): ?>
                    <tr>
                        <?php foreach ($selectedColumns as $col): ?>
                            <td><?= esc($row[$col] ?? '-') ?></td> <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="<?= count($selectedColumns) ?>" style="text-align: center;">Tidak ada data yang tersedia untuk kolom yang dipilih.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>