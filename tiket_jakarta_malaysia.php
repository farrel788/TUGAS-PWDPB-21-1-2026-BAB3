<?php
// ===============================
// DATA HARGA TIKET
// ===============================
$harga = [
    'GRD' => [
        'nama' => 'Garuda',
        'Eksekutif' => 1500000,
        'Bisnis' => 900000,
        'Ekonomi' => 500000
    ],
    'MPT' => [
        'nama' => 'Merpati',
        'Eksekutif' => 1200000,
        'Bisnis' => 800000,
        'Ekonomi' => 400000
    ],
    'BTV' => [
        'nama' => 'Batavia',
        'Eksekutif' => 1000000,
        'Bisnis' => 700000,
        'Ekonomi' => 300000
    ]
];

$result = null;

if (isset($_POST['simpan'])) {
    $nama   = $_POST['nama'];
    $kode   = $_POST['kode'];
    $kelas  = $_POST['kelas'];
    $jumlah = (int)$_POST['jumlah'];

    $namaPesawat = $harga[$kode]['nama'];
    $hargaTiket  = $harga[$kode][$kelas];
    $totalBayar  = $hargaTiket * $jumlah;

    $result = [
        'nama' => $nama,
        'namaPesawat' => $namaPesawat,
        'kelas' => $kelas,
        'harga' => $hargaTiket,
        'jumlah' => $jumlah,
        'total' => $totalBayar
    ];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tiket Online Jakarta - Malaysia</title>
    <style>
        body {
            font-family: Arial;
            background-color: #f5f5f5;
        }
        .box {
            width: 400px;
            border: 1px solid #000;
            padding: 15px;
            margin: 20px auto;
            background: #fff;
        }
        table {
            width: 100%;
        }
        td {
            padding: 4px;
        }
        h3 {
            margin: 0 0 10px 0;
        }
    </style>
</head>
<body>

<!-- FORM INPUT -->
<div class="box">
    <h3 align="center">TIKET ONLINE JAKARTA - MALAYSIA</h3>
    <form method="post">
        <table>
            <tr>
                <td>Nama</td>
                <td><input type="text" name="nama" required></td>
            </tr>
            <tr>
                <td>Pilih Kode Pesawat</td>
                <td>
                    <select name="kode">
                        <option value="GRD">GRD</option>
                        <option value="MPT">MPT</option>
                        <option value="BTV">BTV</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Pilih Kelas</td>
                <td>
                    <input type="radio" name="kelas" value="Eksekutif" checked> Eksekutif<br>
                    <input type="radio" name="kelas" value="Bisnis"> Bisnis<br>
                    <input type="radio" name="kelas" value="Ekonomi"> Ekonomi
                </td>
            </tr>
            <tr>
                <td>Jumlah Tiket</td>
                <td>
                    <select name="jumlah">
                        <?php for ($i = 1; $i <= 10; $i++) echo "<option>$i</option>"; ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td colspan="2" align="center">
                    <input type="submit" name="simpan" value="SIMPAN">
                    <input type="reset" value="BATAL">
                </td>
            </tr>
        </table>
    </form>
</div>

<!-- HASIL OUTPUT -->
<?php if ($result): ?>
<div class="box" style="font-family: 'Courier New', monospace;">
<pre style="white-space: pre; overflow: hidden;">
=========================================
PEMESANAN TIKET ONLINE JAKARTA - MALAYSIA
=========================================
<?php
function line($label, $value) {
    printf("%-13s : %s\n", $label, $value);
}
line('Nama', $result['nama']);
line('Nama Pesawat', $result['namaPesawat']);
line('Kelas', $result['kelas']);
line('Harga Tiket', number_format($result['harga'],0,',','.'));
line('Jumlah Tiket', $result['jumlah']);
line('Total Bayar', number_format($result['total'],0,',','.'));
?>=========================================
</pre>
</div>
<?php endif; ?>

</body>
</html>