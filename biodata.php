<?php
$nama_lengkap = "Aida Dwi Riana Putri";
$nama_panggilan = "Aida";
$agama = "Islam";
$tempat_lahir = "Semarang";
$tanggal_lahir = 15;
$bulan_lahir = "Juli";
$tahun_lahir = 2008;
$alamat = "Jl. Kelud Selatan No 6, Semarang";

$hobi = ["Traveling", "Memasak"];

$skills = [
    "HTML" => 85,
    "PHP" => 80,
    "CSS" => 80
];

$gender = "Perempuan";
$kewarganegaraan = "Indonesia";
$no_wa = "085749627249";
$email = "dwiaida@gmail.com";

$makanan_favorit = ["Bakso", "Mie Ayam"];
$minuman_favorit = ["Coffee", "Es Teh", "Jus Alpukat"];

$motto = "Never give up on your dreams";

$tahun_sekarang = date("Y");
$umur = $tahun_sekarang - $tahun_lahir;
$tahun_10_lagi = $tahun_sekarang + 10;
$umur_10_lagi = $umur + 10;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biodata <?= $nama_lengkap ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            color: #333;
            margin: 0;
            padding: 40px 20px;
            min-height: 100vh;
        }

        .container {
            max-width: 750px;
            margin: auto;
            background: rgba(255, 255, 255, 0.95);
            padding: 40px;
            border-radius: 30px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            position: relative;
        }

        h2 {
            color: #1e3c72;
            text-align: center;
            border-bottom: 3px solid #1e3c72;
            padding-bottom: 10px;
            margin-bottom: 30px;
        }

        .profile-img {
            width: 160px;
            height: 160px;
            border-radius: 50%;
            display: block;
            margin: 0 auto 20px;
            border: 5px solid #2a5298;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .profile-img:hover {
            transform: scale(1.05);
        }

        .info-row {
            margin-bottom: 10px;
            padding: 10px;
            background: #f0f7ff;
            border-radius: 10px;
        }

        .skill-bar {
            background: #ddd;
            border-radius: 20px;
            margin-bottom: 15px;
            overflow: hidden;
        }

        .skill-progress {
            background: #2a5298;
            color: white;
            padding: 5px 15px;
            font-size: 12px;
            border-radius: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            border-radius: 10px;
            overflow: hidden;
        }

        th {
            background-color: #1e3c72;
            color: white;
            padding: 12px;
        }

        td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
            text-align: center;
        }

        .btn-jadwal {
            display: inline-block;
            background: #2a5298;
            color: white;
            text-decoration: none;
            padding: 12px 25px;
            border-radius: 50px;
            font-weight: bold;
            margin-top: 30px;
            transition: 0.3s;
            box-shadow: 0 4px 15px rgba(42, 82, 152, 0.3);
        }

        .btn-jadwal:hover {
            background: #1e3c72;
            transform: translateY(-3px);
        }

        marquee {
            margin-top: 30px;
            color: #1e3c72;
            font-style: italic;
        }
    </style>
</head>
<body>

<div class="container">

    <h2><i class="fa fa-user-circle"></i> Biodata Profil</h2>

    <img src="aidaa.jpg" alt="Foto Profil" class="profile-img">

    <div class="info-row"><b><i class="fa fa-id-card"></i> Nama Lengkap:</b> <?= $nama_lengkap ?></div>
    <div class="info-row"><b><i class="fa fa-user"></i> Nama Panggilan:</b> <?= $nama_panggilan ?></div>
    <div class="info-row"><b><i class="fa fa-calendar"></i> TTL:</b> <?= "$tempat_lahir, $tanggal_lahir $bulan_lahir $tahun_lahir" ?></div>
    <div class="info-row"><b><i class="fa fa-hourglass-half"></i> Umur:</b> <?= $umur ?> Tahun</div>
    <div class="info-row"><b><i class="fa fa-venus"></i> Gender:</b> <?= $gender ?></div>
    <div class="info-row"><b><i class="fa fa-star"></i> Agama:</b> <?= $agama ?></div>

    <h3><i class="fa fa-code"></i> Skills</h3>
    <?php foreach ($skills as $nama => $nilai) { ?>
        <p style="margin-bottom: 5px; font-weight: bold;"><?= $nama ?></p>
        <div class="skill-bar">
            <div class="skill-progress" style="width: <?= $nilai ?>%;"><?= $nilai ?>%</div>
        </div>
    <?php } ?>

    <h3><i class="fa fa-graduation-cap"></i> Riwayat Pendidikan</h3>
    <table>
        <tr><th>Tingkat</th><th>Sekolah</th><th>Tahun</th></tr>
        <tr><td>SD</td><td>SDN Petompon 02</td><td>2016–2022</td></tr>
        <tr><td>SMP</td><td>SMPN 10 Semarang</td><td>2022–2025</td></tr>
        <tr><td>SMK</td><td>SMKN 8 Semarang</td><td>2025–2028</td></tr>
    </table>

    <p style="margin-top: 25px; line-height: 1.6;">
       <h3><i class="fa fa-rocket"></i> Harapan 10 Tahun Lagi</h3>
    <p style="text-align: justify; line-height: 1.6;">
        Hai namaku <b><?php echo $nama_panggilan; ?></b>, saat ini tahun <?php echo $tahun_sekarang; ?>, 
        aku adalah seorang pelajar berumur <?php echo $umur; ?> tahun. 10 tahun lagi di tahun <?php echo $tahun_10_lagi; ?>, 
        aku bermimpi ingin menjadi pengusaha dan membanggakan kedua orangtuaku, saya juga ingin memasuki universitas diponegoro yang saya inginkan dari awal masuk SMK.
    </p>
    </p>

        <a href="jadwal.php" class="btn-jadwal">
            <i class="fa fa-calendar-alt"></i> Lihat Jadwal Saya
        </a>

    <marquee><b>Motto: </b> <?= $motto ?></marquee>

</div>

</body>
</html>