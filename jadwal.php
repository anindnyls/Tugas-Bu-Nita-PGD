<?php
$nama_saya = "Anin"; // untuk highlight di piket

$jadwal = [
    "Senin" => ["MTK","MTK","SJR","PABP","PABP","PABP","BNG","BNG","BIN","BIN"],
    "Selasa" => ["IPAS","IPAS","IPAS","IPAS","PPS","PPS","BJW","BJW","SNM","SNM"],
    "Rabu" => ["PGD","PGD","PGD","PGD","PGD","PGD","GIM","GIM","GIM","GIM"],
    "Kamis" => ["POR","POR","POR","SJR","BNG","BNG","MTK","MTK","BIN","BIN"],
    "Jumat" => ["INF","INF","KKA","KKA","IPAS","PGD","PGD","-","-","-"]
];

$piket = [
    "Senin" => ["Cindy","Nata","Tsabita","Naila","Kartika","Rasya","Yusuf","Habibi"],
    "Selasa" => ["Keisha","Shafanira","Aurora","Sila","Syauqi","Nail","Wahyu"],
    "Rabu" => ["Anin","Shifa","Tania","Fasya","Eka","Dzaky","Vino"],
    "Kamis" => ["Aida","Maharani","Alya","Denia","Ravid","Ibnu","Tegar"],
    "Jumat" => ["Aqila","Alais","Gendhis","Cloudya","Aziz","Raka","Rahyan"]
];
?>

<!DOCTYPE html>
<html>
<head>
<title>Jadwal Kelas X PPLG 2</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
body{
    margin:0;
    font-family:'Segoe UI', sans-serif;
    background:linear-gradient(135deg,#ff9ecf,#ffc3e6);
}

.container{
    width:95%;
    margin:40px auto;
}

.card{
    background:white;
    padding:25px;
    border-radius:20px;
    box-shadow:0 15px 30px rgba(0,0,0,0.2);
    margin-bottom:30px;
}

h2{
    text-align:center;
    color:#c2185b;
}

table{
    width:100%;
    border-collapse:collapse;
    margin-top:15px;
}

th, td{
    border:1px solid #eee;
    padding:8px;
    text-align:center;
}

th{
    background:#ffb3d9;
    color:#880e4f;
}

tr:hover{
    background:#ffe6f2;
}

.highlight{
    background:#ff4081;
    color:white;
    padding:4px 8px;
    border-radius:8px;
    font-weight:bold;
}

.btn{
    display:inline-block;
    margin-top:20px;
    padding:10px 20px;
    background:#c2185b;
    color:white;
    text-decoration:none;
    border-radius:10px;
}

.btn:hover{
    background:#880e4f;
}
</style>
</head>
<body>

<div class="container">

<div class="card">
<h2><i class="fa fa-calendar"></i> Jadwal Pelajaran X PPLG 2</h2>

<table>
<tr>
<th>Hari / Jam</th>
<?php for($i=1;$i<=10;$i++){ echo "<th>$i</th>"; } ?>
</tr>

<?php
foreach($jadwal as $hari=>$mapel){
    echo "<tr><th>$hari</th>";
    foreach($mapel as $m){
        echo "<td>$m</td>";
    }
    echo "</tr>";
}
?>
</table>
</div>

<div class="card">
<h2><i class="fa fa-broom"></i> Jadwal Piket</h2>

<table>
<tr>
<th>Hari</th>
<th>Nama Petugas</th>
</tr>

<?php
foreach($piket as $hari=>$anggota){
    echo "<tr><td>$hari</td><td>";
    foreach($anggota as $a){
        if($a==$nama_saya){
            echo "<span class='highlight'>$a</span> ";
        } else {
            echo "$a ";
        }
    }
    echo "</td></tr>";
}
?>
</table>

<a href="biodata.php" class="btn">
<i class="fa fa-arrow-left"></i> Kembali ke Biodata
</a>

</div>

</div>

</body>
</html>