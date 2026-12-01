<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Mahasiswa</title>

    <style>
        body {
            font-family: "Times New Roman", serif;
            margin: 18px;
        }

        h1 {
            font-size: 36px;
            margin-bottom: 55px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 30px;
        }

        th, td {
            border: 2px solid gray;
            padding: 3px;
            text-align: left;
        }

        th {
            font-weight: bold;
        }
    </style>
</head>

<body>

    <h1>Daftar Mahasiswa</h1>

    <table>
        <tr>
            <th>NO.</th>
            <th>NIM</th>
            <th>NAMA MAHASISWA</th>
            <th>ALAMAT</th>
            <th>NO.TELP</th>
        </tr>

        <?php
        $no = 1;

        foreach ($datamhs as $mhs) {
        ?>

        <tr>
            <td><?= $no++; ?></td>
            <td><?= htmlspecialchars($mhs['nim']); ?></td>
            <td><?= htmlspecialchars($mhs['nama']); ?></td>
            <td><?= htmlspecialchars($mhs['alamat']); ?></td>
            <td><?= htmlspecialchars($mhs['telp']); ?></td>
        </tr>

        <?php } ?>

        </table>

    <h2>Admin, <?= htmlspecialchars($nama_user); ?></h2>

</body>
</html>