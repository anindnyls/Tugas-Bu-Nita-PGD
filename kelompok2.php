<?php


//  1. Satu kondisi positif
$puasa = true;

if ($puasa) {
    echo "Aku tidak makan dan minum dari fajar sampai maghrib<br>";
}


// 2. Satu kondisi negatif
$sahur = false;

if (!$sahur) {
    echo "Aku akan merasa lemas saat menjalani puasa<br>";
}


// 3. Dua kondisi
$waktu_maghrib = false;

if ($waktu_maghrib) {
    echo "Aku langsung berbuka puasa<br>";
} else {
    echo "Aku tetap menahan lapar dan haus<br>";
}


// 4. Lebih dari 2 kondisi
$kondisi = "lemas"; // bisa diganti: tidak sehat, lemas, haus, lapar, tugas, berbuka

if ($kondisi == "tidak sehat") {
    echo "Aku akan lebih banyak istirahat<br>";
} elseif ($kondisi == "lemas") {
    echo "Aku mengurangi aktivitas berat<br>";
} elseif ($kondisi == "haus") {
    echo "Aku istirahat sebentar<br>";
} elseif ($kondisi == "lapar") {
    echo "Aku tetap menahan sampai berbuka<br>";
} elseif ($kondisi == "tugas") {
    echo "Aku mengerjakan tugas sedikit demi sedikit<br>";
} elseif ($kondisi == "berbuka") {
    echo "Aku segera berbuka puasa<br>";
} else {
    echo "Aku menjalani puasa seperti biasa<br>";
}


// 5. Nested (bersarang)
$kesehatan = "sehat"; // sehat / kurang sehat
$aktivitas = "belajar"; // belajar / bantu / olahraga

if ($kesehatan == "sehat") {
    if ($aktivitas == "belajar") {
        echo "Aku tetap belajar seperti biasa<br>";
    } elseif ($aktivitas == "bantu") {
        echo "Aku membantu orang tua dengan pekerjaan ringan<br>";
    } elseif ($aktivitas == "olahraga") {
        echo "Aku memilih olahraga ringan<br>";
    } else {
        echo "Aku menyesuaikan aktivitas<br>";
    }
} elseif ($kesehatan == "kurang sehat") {
    $kondisi2 = "lemas"; // lemas / pusing

    if ($kondisi2 == "lemas") {
        echo "Aku banyak istirahat<br>";
    } elseif ($kondisi2 == "pusing") {
        echo "Aku berhenti beraktivitas<br>";
    } else {
        echo "Aku menjaga kondisi tubuh<br>";
    }
} else {
    echo "Kondisi tubuh tidak diketahui<br>";
}


// 6. Syarat DAN
$waktu = "siang"; // siang / sore / maghrib / malam
$puasa = true;

if ($waktu == "siang" && $puasa) {
    echo "Aku menahan lapar dan haus<br>";
} elseif ($waktu == "sore" && $puasa) {
    echo "Aku menunggu berbuka dengan kegiatan ringan<br>";
} elseif ($waktu == "maghrib" && $puasa) {
    echo "Aku langsung berbuka<br>";
} elseif ($waktu == "malam" && $puasa) {
    echo "Aku melaksanakan shalat tarawih<br>";
} else {
    echo "Aku menyesuaikan kegiatan<br>";
}


// 7. Syarat ATAU
$kegiatan = "belajar"; // belajar / bantu / istirahat / ngaji / kumpul

if ($kegiatan == "belajar" || $kegiatan == "bantu") {
    echo "Aku tetap melakukannya walaupun puasa<br>";
} elseif ($kegiatan == "istirahat" || $kegiatan == "ngaji") {
    echo "Aku mengisi waktu dengan kegiatan positif<br>";
} elseif ($kegiatan == "kumpul") {
    echo "Suasana jadi lebih menyenangkan<br>";
} else {
    echo "Aku melakukan kegiatan sesuai kebutuhan<br>";
}

?>