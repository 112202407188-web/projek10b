<!DOCTYPE html>
<html>
<head>
    <title>Hasil Input GET</title>
</head>
<body>

<h2>DATA YANG DIKIRIM DENGAN METODE GET</h2>

<?php
echo "NIM : " . $_GET['nim'] . "<br>";
echo "Nama : " . $_GET['nama'] . "<br>";
echo "Tempat Lahir : " . $_GET['tempat_lahir'] . "<br>";
echo "Tanggal Lahir : " . $_GET['tanggal_lahir'] . "<br>";
echo "Umur : " . $_GET['umur'] . "<br>";
echo "Alamat : " . $_GET['alamat'] . "<br>";

/* ---- Menampilkan Kota menggunakan IF ---- */
$kota = $_GET['kota'];

if ($kota == "Semarang") {
    echo "Kota : Semarang<br>";
} elseif ($kota == "Solo") {
    echo "Kota : Solo<br>";
} elseif ($kota == "Salatiga") {
    echo "Kota : Salatiga<br>";
} elseif ($kota == "Kudus") {
    echo "Kota : Kudus<br>";
} else {
    echo "Kota : Pekalongan<br>";
}

/* ---- Jenis Kelamin ---- */
$jk = $_GET['jk'];

if ($jk == "Laki-laki") {
    echo "Jenis Kelamin : Laki-laki<br>";
} else {
    echo "Jenis Kelamin : Perempuan<br>";
}

/* ---- Status ---- */
echo "Status : " . $_GET['status'] . "<br>";

/* ---- Hobi (bisa lebih dari 1) ---- */
if (isset($_GET['hobi'])) {
    echo "Hobi : ";
    echo implode(", ", $_GET['hobi']); // gabungkan array jadi kalimat
    echo "<br>";
} else {
    echo "Hobi : Tidak memilih<br>";
}

/* ---- Nomor HP ---- */
echo "Nomor HP : " . $_GET['hp'] . "<br>";

/* ---- Email ---- */
echo "Email : " . $_GET['email'] . "<br>";
?>

</body>
</html>
