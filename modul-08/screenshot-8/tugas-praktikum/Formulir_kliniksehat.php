<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Data Pasien</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="judul klinik">
    <h1>KLINIK SEHAT</h1>
    <h2>Informasi Data Pasien</h2>
    <p>Pelayanan Kesehatan Masyarakat</p>
</div>

<main class="container">
    <h3>Daftar Data Pasien</h3>
    <a href="index.php" class="btn-kembali">Kembali ke Pilih Formulir</a>

    <div class="table-wrapper">
        <table class="table">
            <tr>
                <th>ID</th>
                <th>Nama Pasien</th>
                <th>Jenis Kelamin</th>
                <th>Tanggal Lahir</th>
                <th>Alamat</th>
                <th>No. HP</th>
                <th>Poli Tujuan</th>
                <th>Tanggal Periksa</th>
                <th>Keluhan</th>
            </tr>

            <?php
            $data_tabel = [
                ['1', 'Willy Haykal P', 'Laki-laki', '2005-01-01', 'Ngawi', '081200000001', 'Poli Umum', '2026-12-10', 'Demam'],
                ['2', 'Putri Rahma Wulandari', 'Perempuan', '2004-05-12', 'Madiun', '081200000004', 'Poli Gigi', '2026-12-11', 'Sakit gigi'],
                ['3', 'Agus Setiawan Nugroho', 'Laki-laki', '2003-08-20', 'Magetan', '081200000005', 'Poli Umum', '2026-12-12', 'Batuk'],
            ];

            foreach ($data_tabel as $baris) {
                echo "<tr><td>" . implode("</td><td>", $baris) . "</td></tr>";
            }
            ?>
        </table>
    </div>
</main>

</body>
</html>
