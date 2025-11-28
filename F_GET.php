<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Data Mahasiswa (GET)</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f7f7f7;
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 500px;
            background: #fff;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            margin: auto;
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #333;
        }

        label {
            font-weight: bold;
            display: block;
            margin-bottom: 6px;
        }

        input[type="text"],
        input[type="date"],
        input[type="email"],
        input[type="number"],
        textarea,
        select {
            width: 100%;
            padding: 8px;
            margin-bottom: 15px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        .radio-group,
        .checkbox-group {
            margin-bottom: 15px;
        }

        input[type="submit"] {
            width: 100%;
            background-color: #007bff;
            color: white;
            padding: 10px;
            border: none;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Form Input Data Mahasiswa</h2>

    <form action="proses_get.php" method="GET">

        <label for="nim">NIM:</label>
        <input type="text" id="nim" name="nim" required>

        <label for="nama">Nama:</label>
        <input type="text" id="nama" name="nama" required>

        <label for="tempat_lahir">Tempat Lahir:</label>
        <input type="text" id="tempat_lahir" name="tempat_lahir" required>

        <label for="tanggal_lahir">Tanggal Lahir:</label>
        <input type="date" id="tanggal_lahir" name="tanggal_lahir" required>

        <label for="umur">Umur:</label>
        <input type="number" id="umur" name="umur" min="1" max="100" required>

        <label for="alamat">Alamat:</label>
        <textarea id="alamat" name="alamat" rows="4"></textarea>

        <label for="kota">Kota:</label>
        <select id="kota" name="kota">
            <option>Semarang</option>
            <option>Solo</option>
            <option>Salatiga</option>
            <option>Kudus</option>
            <option>Pekalongan</option>
        </select>

        <label>Jenis Kelamin:</label>
        <div class="radio-group">
            <input type="radio" name="jk" value="Laki-laki" required> Laki-laki
            <input type="radio" name="jk" value="Perempuan"> Perempuan
        </div>

        <label for="status">Status:</label>
        <select id="status" name="status">
            <option>Belum Menikah</option>
            <option>Menikah</option>
            <option>Cerai</option>
        </select>

        <label>Hobi:</label>
        <div class="checkbox-group">
            <input type="checkbox" name="hobi[]" value="Membaca"> Membaca<br>
            <input type="checkbox" name="hobi[]" value="Olahraga"> Olahraga<br>
            <input type="checkbox" name="hobi[]" value="Musik"> Musik<br>
            <input type="checkbox" name="hobi[]" value="Gaming"> Gaming<br>
            <input type="checkbox" name="hobi[]" value="Traveling"> Traveling
        </div>

        <label for="hp">Nomor HP:</label>
        <input type="text" id="hp" name="hp" placeholder="08xxxxxxxxxx">

        <label for="email">Email:</label>
        <input type="email" id="email" name="email">

        <input type="submit" value="Kirim">
    </form>
</div>

</body>
</html>
