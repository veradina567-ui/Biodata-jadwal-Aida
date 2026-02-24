<?php
$nama = "Shifa";
$hari = ["SENIN", "SELASA", "RABU", "KAMIS", "JUMAT"];

$jadwal_pelajaran = [
    "SENIN"  => ["MTK", "MTK", "SJR", "PABP", "PABP", "PABP", "BNG", "BNG", "BIN", "BIN"],
    "SELASA" => ["IPAS", "IPAS", "IPAS", "IPAS", "PPS", "PPS", "BJW", "BJW", "SNM", "SNM"],
    "RABU"   => ["PGD", "PGD", "PGD", "PGD", "PGD", "PGD", "GIM", "GIM", "GIM", "GIM"],
    "KAMIS"  => ["POR", "POR", "POR", "SJR", "BNG", "BNG", "MTK", "MTK", "BIN", "BIN"],
    "JUMAT"  => ["INF", "INF", "KKA", "KKA", "IPAS", "IPAS", "PGD", "PGD", "", ""]
];

$piket = [
    "Senin"  => ["Cindy", "Nata", "Tsabita", "Naila", "Kartika", "Rasya", "Yusuf", "Habibi"],
    "Selasa" => ["Keisha", "Shafanira", "Aurora", "Sila", "Syauqi", "Nail", "Wahyu"],
    "Rabu"   => ["Anin", "Shifa", "Tania", "Fasya", "Eka", "Dzaky", "Vino"],
    "Kamis"  => ["Aida", "Maharani", "Alya", "Denia", "Ravid", "Ibnu", "Tegar"],
    "Jumat"  => ["Aqila", "Alais", "Gendhis", "Cloudya", "Aziz", "Raka", "Rahyan"]
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Jadwal <?php echo $nama; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --t-main: #3498db; 
            --t-light: #e0f2fe;
            --t-dark: #1e3a8a;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #e0f2fe 0%, #3498db 100%);
            background-attachment: fixed;
            padding: 30px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .container {
            max-width: 1000px;
            width: 100%;
            background: rgba(255, 255, 255, 0.95);
            padding: 30px;
            border-radius: 25px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        h2 { color: var(--t-dark); text-align: center; margin-bottom: 25px; }

        table {
            border-collapse: collapse;
            width: 100%;
            background: white;
            border-radius: 15px;
            overflow: hidden;
            margin-bottom: 40px;
            border: 1px solid var(--t-light);
        }

        th { background: var(--t-main); color: white; padding: 12px; font-size: 13px; }
        td { border: 1px solid var(--t-light); padding: 10px; text-align: center; font-size: 12px; }

        .highlight {
            background: #bbdefb;
            font-weight: bold;
            color: var(--t-dark);
            border: 1px solid var(--t-dark);
            border-radius: 4px;
        }

        .btn-back {
            text-decoration: none;
            background: var(--t-dark);
            color: white;
            padding: 12px 25px;
            border-radius: 50px;
            font-weight: bold;
            transition: 0.3s;
            margin-bottom: 20px;
        }
        
        ul { list-style: none; padding: 0; }
    </style>
</head>
<body>

<a href="biodata.php" class="btn-back"><i class="fa fa-arrow-left"></i> Kembali ke Profil</a>

<div class="container">
    <h2><i class="fa fa-book"></i> Jadwal Pelajaran X PPLG 2</h2>
    <table>
        <tr>
            <th>Hari</th>
            <?php for($i=1;$i<=10;$i++) echo "<th>Jam $i</th>"; ?>
        </tr>
        <?php foreach($jadwal_pelajaran as $h => $mapels){
            echo "<tr><td><b>$h</b></td>";
            foreach($mapels as $m) {
                echo "<td>" . ($m ? $m : "-") . "</td>";
            }
            echo "</tr>";
        } ?>
    </table>

    <h2><i class="fa fa-broom"></i> Jadwal Piket</h2>
    <table>
        <tr>
            <?php foreach(["Senin", "Selasa", "Rabu", "Kamis", "Jumat"] as $h) echo "<th style='background: var(--t-dark);'>$h</th>"; ?>
        </tr>
        <tr>
            <?php foreach($piket as $hari_piket => $daftar_nama): ?>
                <td>
                    <ul>
                        <?php foreach($daftar_nama as $p): ?>
                            <li class="<?php echo ($p == 'Aida') ? 'highlight' : ''; ?>">
                                <?php echo $p; ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </td>
            <?php endforeach; ?>
        </tr>
    </table>
</div>

</body>
</html>