<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Peminjaman</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="judul perpustakaan">
    <h1>Sistem Informasi Perpustakaan</h1>
    <h2>Data Peminjaman Buku</h2>
    <p>Perpustakaan Kota Madiun</p>
</div>

<main class="container">
    <h3>Daftar Peminjaman</h3>
    <a href="index.php" class="btn-kembali">Kembali ke Pilih Formulir</a>

    <div class="table-wrapper">
        <table class="table">
            <tr>
                <th>ID</th>
                <th>No. Anggota</th>
                <th>Nama Lengkap</th>
                <th>Alamat</th>
                <th>Judul Buku</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Kembali</th>
            </tr>

            <?php
            $data_tabel = [
                ['1', 'A001', 'Willy Haykal P', 'Ngawi', 'Jaringan Komputer', '2026-12-01', '2026-12-08'],
                ['2', 'A002', 'Siti Nur Aisyah', 'Madiun', 'Pemrograman Web', '2026-12-02', '2026-12-09'],
                ['3', 'A003', 'Budi Santoso Wibowo', 'Magetan', 'Basis Data', '2026-12-03', '2026-12-10'],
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
