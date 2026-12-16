<?php

class Hewan
{
    private $nama;
    private $umur;

    public function __construct($nama, $umur)
    {
        $this->setNama($nama);
        $this->setUmur($umur);
    }

    public function setNama($nama)
    {
        $this->nama = $nama;
    }

    public function getNama()
    {
        return $this->nama;
    }

    public function setUmur($umur)
    {
        $this->umur = $umur;
    }

    public function getUmur()
    {
        return $this->umur;
    }
}

class Kucing extends Hewan
{
    public function getJenis()
    {
        return "Kucing";
    }

    public function getSuara()
    {
        return "Meong";
    }
}

class Anjing extends Hewan
{
    public function getJenis()
    {
        return "Anjing";
    }

    public function getSuara()
    {
        return "Guk guk";
    }
}

$kucing = new Kucing("Mimi", 2);
$anjing = new Anjing("Rex", 3);

$daftarHewan = [$kucing, $anjing];
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Hewan</title>
    <style>
    body {
        font-family: Arial, sans-serif;
        background: #f3f5f9;
        margin: 0;
        padding: 24px;
        color: #1f2937;
    }

    h1 {
        text-align: center;
        margin-bottom: 24px;
    }

    .wadah {
        max-width: 700px;
        margin: 0 auto;
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        background: #fff;
    }

    th,
    td {
        padding: 12px 16px;
        border: 1px solid #cbd5e1;
        text-align: left;
    }

    th {
        background: #1e3a5f;
        color: #fff;
    }

    tr:nth-child(even) td {
        background: #f8fafc;
    }
    </style>
</head>

<body>
    <h1>Data Hewan</h1>
    <div class="wadah">
        <table>
            <tr>
                <th>Nama</th>
                <th>Umur</th>
                <th>Jenis</th>
                <th>Suara</th>
            </tr>
            <?php foreach ($daftarHewan as $hewan) { ?>
            <tr>
                <td><?php echo $hewan->getNama(); ?></td>
                <td><?php echo $hewan->getUmur(); ?> tahun</td>
                <td><?php echo $hewan->getJenis(); ?></td>
                <td><?php echo $hewan->getSuara(); ?></td>
            </tr>
            <?php } ?>
        </table>
    </div>
</body>

</html>