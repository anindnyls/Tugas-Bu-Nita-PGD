<?php
// ================== VARIABEL ==================
$nama_lengkap = "Anindika Naila Suja";
$nama_panggilan = "Anin";
$agama = "Islam";
$tempat_lahir = "Batam";
$tanggal_lahir = 18;
$bulan_lahir = "Mei";
$tahun_lahir = 2010;
$alamat = "Perumahan Graha Raya 3 No. 365, Boja, Kendal";
$keinginan = "Wanita sukses, kaya, dan bahagia";
$hobi = ["Memasak", "Makan", "Mendengarkan musik"];
$skills = [
    "HTML" => 87,
    "CSS" => 81,
    "PHP" => 89
];
$gender = "Perempuan";
$riwayat = [
    ["SD", "SDN Tlogosari Kulon 05", 2016, 2021],
    ["SD", "SDN 02 Kliris", 2021, 2022],
    ["SMP", "SMPN 3 Boja", 2022, 2025],
    ["SMK", "SMK Negeri 8 Semarang", 2025, 2028]
];
$kewarganegaraan = "Indonesia";
$no_wa = "0882005183643";
$email = "aninsuja@email.com";
$makanan_favorit = ["Nasi Ayam", "Nasi Gandul", "Sop Jagung"];
$minuman_favorit = ["Chocolate", "Jus Alpukat", "Susu"];
$motto = "You only live once, #YOLO!";

// ================== PERHITUNGAN ==================
$tahun_sekarang = date("Y");
$umur = $tahun_sekarang - $tahun_lahir;
$tahun_10 = $tahun_sekarang + 10;
$umur_10 = $umur + 10;
?>

<!DOCTYPE html>
<html>
<head>
<title>Biodata - <?php echo $nama_panggilan; ?></title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
body{
    margin:0;
    font-family:'Segoe UI', sans-serif;
    background:linear-gradient(135deg,#ff9ecf,#ffc3e6);
}

.container{
    width:90%;
    margin:40px auto;
}

.card{
    background:white;
    padding:25px;
    border-radius:20px;
    box-shadow:0 15px 30px rgba(0,0,0,0.2);
    margin-bottom:30px;
    transition:0.3s;
}

.card:hover{
    transform:translateY(-5px);
}

h2{
    text-align:center;
    color:#c2185b;
}

img{
    display:block;
    margin:10px auto;
    width:150px;
    border-radius:15px;
}

table{
    width:100%;
    border-collapse:collapse;
    margin-top:10px;
}

th, td{
    border:1px solid #eee;
    padding:8px;
    text-align:center;
}

th{
    background:#ffb3d9;
}

.skill{
    margin:8px 0;
}

.btn{
    display:inline-block;
    margin-top:20px;
    padding:10px 20px;
    background:#c2185b;
    color:white;
    text-decoration:none;
    border-radius:10px;
    transition:0.3s;
}

.btn:hover{
    background:#880e4f;
}
</style>
</head>
<body>

<div class="container">

<div class="card">
<h2><i class="fa fa-user"></i> Biodata Diri</h2>

<img src="anin.jpg">

<p><b>Nama:</b> <?php echo $nama_lengkap; ?></p>
<p><b>Nama Panggilan:</b> <?php echo $nama_panggilan; ?></p>
<p><b>Jenis Kelamin:</b> <?php echo $gender; ?></p>
<p><b>Tempat, Tanggal Lahir:</b> <?php echo "$tempat_lahir, $tanggal_lahir $bulan_lahir $tahun_lahir"; ?></p>
<p><b>Umur:</b> <?php echo $umur; ?> tahun</p>
<p><b>Agama:</b> <?php echo $agama; ?></p>
<p><b>Alamat:</b> <?php echo $alamat; ?></p>
<p><b>Email:</b> <?php echo $email; ?></p>
<p><b>No WA:</b> <?php echo $no_wa; ?></p>
<p><b>Kewarganegaraan:</b> <?php echo $kewarganegaraan; ?></p>
</div>

<div class="card">
<h2><i class="fa fa-heart"></i> Hobi</h2>
<ol>
<?php foreach($hobi as $h){ echo "<li>$h</li>"; } ?>
</ol>
</div>

<div class="card">
<h2><i class="fa fa-laptop-code"></i> Skills</h2>
<?php foreach($skills as $skill => $nilai){ ?>
<div class="skill">
<?php echo $skill; ?><br>
<input type="range" min="0" max="100" value="<?php echo $nilai; ?>" disabled>
<?php echo $nilai; ?>%
</div>
<?php } ?>
</div>

<div class="card">
<h2><i class="fa fa-utensils"></i> Favorit</h2>

<h4>Makanan</h4>
<ul style="list-style-type:square;">
<?php foreach($makanan_favorit as $m){ echo "<li>$m</li>"; } ?>
</ul>

<h4>Minuman</h4>
<ol type="A">
<?php foreach($minuman_favorit as $m){ echo "<li>$m</li>"; } ?>
</ol>
</div>

<div class="card">
<h2><i class="fa fa-school"></i> Riwayat Pendidikan</h2>
<table>
<tr>
<th>Tingkat</th>
<th>Nama Sekolah</th>
<th>Tahun Mulai</th>
<th>Tahun Lulus</th>
</tr>
<?php foreach($riwayat as $r){ ?>
<tr>
<td><?php echo $r[0]; ?></td>
<td><?php echo $r[1]; ?></td>
<td><?php echo $r[2]; ?></td>
<td><?php echo $r[3]; ?></td>
</tr>
<?php } ?>
</table>
</div>

<div class="card">
<h2><i class="fa fa-star"></i> 10 Tahun Lagi</h2>
<p>
Hai namaku <?php echo $nama_panggilan; ?>, saat ini tahun <?php echo $tahun_sekarang; ?>,
aku adalah seorang pelajar yang berumur <?php echo $umur; ?> tahun.
10 tahun lagi di tahun <?php echo $tahun_10; ?>,
di umur <?php echo $umur_10; ?> tahun aku adalah <?php echo $keinginan; ?>.
Aku ingin sukses dan membanggakan orang tua.
Rencana yang akan aku tempuh adalah belajar dengan giat dan terus mengembangkan skill.
</p>
</div>

<div class="card">
<h2><i class="fa fa-quote-left"></i> Motto Hidup</h2>
<marquee><?php echo $motto; ?></marquee>

<a href="jadwal.php" class="btn">
<i class="fa fa-calendar"></i> Lihat Jadwal
</a>
</div>

</div>

</body>
</html>