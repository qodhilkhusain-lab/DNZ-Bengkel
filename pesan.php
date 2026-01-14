<?php
// Nomor WhatsApp tujuan (format internasional, tanpa +)
$nomor_wa = "6281390248491";

// Ambil data dari URL
$layanan = isset($_GET['layanan']) ? $_GET['layanan'] : '';
$harga   = isset($_GET['harga']) ? $_GET['harga'] : '';

// Pesan otomatis
$pesan = "Halo, saya ingin memesan layanan:\n"
       . "Layanan: $layanan\n"
       . "Harga: Rp " . number_format($harga, 0, ',', '.') . "\n"
       . "Apakah bisa dibantu?";

$pesan_encode = urlencode($pesan);

// Redirect ke WhatsApp
header("Location: https://wa.me/$nomor_wa?text=$pesan_encode");
exit;
?>
