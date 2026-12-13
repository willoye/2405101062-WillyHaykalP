<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Data Servis Motor</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="judul service">
    <h1>Motorcycle Service Center</h1>
    <h2>Data Pelanggan dan Servis</h2>
    <p>Pelayanan Servis Sepeda Motor</p>
</div>

<main class="container">
    <h3>Daftar Data Servis Motor</h3>
    <a href="index.php" class="btn-kembali">Kembali ke Pilih Formulir</a>

    <div class="table-wrapper">
        <table class="table">
            <tr>
                <th>ID</th>
                <th>Nama Pemilik</th>
                <th>No. HP</th>
                <th>No. Polisi</th>
                <th>Merk Motor</th>
                <th>Jenis Servis</th>
                <th>Tanggal Servis</th>
                <th>Keluhan</th>
            </tr>

            <?php
            $data_tabel = [
                ['1', 'Willy Haykal P', '081200000001', 'AE 1001 XX', 'Honda', 'Servis Ringan', '2026-12-05', 'Mesin kurang bertenaga'],
                ['2', 'Rizky Aditya Pratama', '081200000002', 'AE 1002 XX', 'Yamaha', 'Ganti Oli', '2026-12-07', 'Ganti oli rutin'],
                ['3', 'Dewi Ayu Lestari', '081200000003', 'AE 1003 XX', 'Suzuki', 'Tune Up', '2026-12-09', 'Motor susah dinyalakan'],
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
