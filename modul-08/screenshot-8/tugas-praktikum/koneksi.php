<?php
$koneksi = mysqli_connect("localhost", "root", "", "db_praktikum");
mysqli_set_charset($koneksi, "utf8mb4");

function simpan($koneksi, $tabel, $kolom)
{
    $data = [];
    foreach (array_keys($kolom) as $nama) {
        $data[] = $isi = trim($_POST[$nama] ?? '');
        if ($isi === '') {
            return 'Semua data wajib diisi.';
        }
    }

    $daftar = implode(', ', array_keys($kolom));
    $tanya = implode(', ', array_fill(0, count($data), '?'));
    $stmt = mysqli_prepare($koneksi, "INSERT INTO $tabel ($daftar) VALUES ($tanya)");
    mysqli_stmt_bind_param($stmt, str_repeat('s', count($data)), ...$data);
    mysqli_stmt_execute($stmt);

    header("Location: {$_SERVER['PHP_SELF']}?tersimpan=1");
    exit;
}

function tampilkan($koneksi, $tabel, $kolom)
{
    echo "<div class='scroll'><table><tr><th>No</th>";
    foreach ($kolom as $label) {
        echo "<th>$label</th>";
    }
    echo "</tr>";

    $hasil = mysqli_query($koneksi, "SELECT * FROM $tabel ORDER BY id");
    $no = 0;
    while ($baris = mysqli_fetch_assoc($hasil)) {
        echo "<tr><td>" . ++$no . "</td>";
        foreach (array_keys($kolom) as $nama) {
            echo "<td>" . htmlspecialchars($baris[$nama]) . "</td>";
        }
        echo "</tr>";
    }
    if ($no === 0) {
        echo "<tr><td colspan='" . (count($kolom) + 1) . "'>Belum ada data.</td></tr>";
    }
    echo "</table></div>";
}
