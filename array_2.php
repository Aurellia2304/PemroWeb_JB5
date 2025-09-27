<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Array Asosiatif</title>
</head>
<body>

<?php
    $Dosen = [
        'nama' => 'Elok Nur Hamdana',
        'domisili' => 'Malang',
        'jenis_kelamin' => 'Perempuan' 
    ];
?>

<h2>Detail Informasi Dosen</h2>

<table style="border: 2px solid #333; border-collapse: collapse; width: 50%;">
    <tr style="background-color: #f2f2f2;">
        <td style="padding: 8px; border: 1px solid #ddd; font-weight: bold;">Nama</td>
        <td style="padding: 8px; border: 1px solid #ddd;"><?php echo $Dosen['nama']; ?></td>
    </tr>

    <tr>
        <td style="padding: 8px; border: 1px solid #ddd; font-weight: bold;">Domisili</td>
        <td style="padding: 8px; border: 1px solid #ddd;"><?php echo $Dosen['domisili']; ?></td>
    </tr>

    <tr style="background-color: #f2f2f2;">
        <td style="padding: 8px; border: 1px solid #ddd; font-weight: bold;">Jenis Kelamin</td>
        <td style="padding: 8px; border: 1px solid #ddd;"><?php echo $Dosen['jenis_kelamin']; ?></td>
    </tr>
</table>

</body>
</html>