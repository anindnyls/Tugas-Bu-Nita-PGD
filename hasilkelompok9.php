<?php

// 1. Hanya satu kondisi positif
$menonton = true;
$durasi = 70;

if ($menonton && $durasi > 60) {
    echo "User mendapatkan reward koin harian.<br>";
}

// 2. Hanya satu kondisi negatif
$status_akun = "diblokir";

if ($status_akun == "diblokir") {
    echo "User tidak dapat mengakses fitur streaming.<br>";
}

// 3. Dua kondisi
$interaksi = true;

if ($interaksi) {
    echo "Level loyalitas user meningkat.<br>";
} else {
    echo "Level loyalitas tetap.<br>";
}

// 4. Lebih dari 2 kondisi
$level = "Gold";

if ($level == "Diamond") {
    echo "User mendapatkan semua keuntungan termasuk badge khusus dan prioritas chat.<br>";
} elseif ($level == "Platinum") {
    echo "User mendapatkan badge eksklusif dan bebas slow mode.<br>";
} elseif ($level == "Gold") {
    echo "User mendapatkan diskon gift dan akses fitur tambahan.<br>";
} elseif ($level == "Silver") {
    echo "User mendapatkan sedikit bonus koin.<br>";
} elseif ($level == "Bronze") {
    echo "User hanya mendapatkan fitur dasar.<br>";
} elseif ($level == "Baru") {
    echo "User masih dalam tahap awal penggunaan.<br>";
} else {
    echo "Level tidak valid.<br>";
}

// 5. Pengkondisian bersarang
$streaming = true;
$moderasi = true;

if ($streaming) {
    if ($moderasi) {
        echo "Pesan akan disaring sebelum ditampilkan.<br>";
    } else {
        echo "Semua pesan langsung ditampilkan.<br>";
    }
} else {
    echo "Fitur chat dinonaktifkan.<br>";
}

// 6. Syarat DAN
$subscriber = true;
$level_loyalitas = "Gold";

if ($subscriber && $level_loyalitas == "Gold") {
    echo "User dapat mengakses fitur VIP seperti private chat dengan streamer.<br>";
} else {
    echo "Fitur VIP tidak tersedia.<br>";
}

// 7. Syarat ATAU
$akses_premium = false;
$link_undangan = true;

if ($akses_premium || $link_undangan) {
    echo "User dapat menonton streaming eksklusif.<br>";
} else {
    echo "Akses ditolak.<br>";
}

?>
