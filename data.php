<?php
// ===== DATA APLIKASI (tanpa database, disimpan di array) =====
// GANTI nama, NIM, dan foto dengan data kelompok kalian.
date_default_timezone_set('Asia/Jakarta');

$nama_situs = "Kopi Senja";

// Data anggota tim -> About Us (foreach)
$anggota = [
    ["nama" => "Anas f.h", "nim" => "0110126043", "peran" => "Ketua & PJ CU",   "foto" => "anas.jpeg"],
    ["nama" => "M. Fakhri ramadhan", "nim" => "0110126163", "peran" => "PJ HP",    "foto" => "fahri.jpeg"],
    ["nama" => "Kurnia nurisma ", "nim" => "011126107", "peran" => "PJ HOME",       "foto" => "kurnia.jpeg"],
    ["nama" => "inas annisa k.", "nim" => "011126041", "peran" => "PJ AU",       "foto" => "inass.jpeg"],
    ["nama" => "addina muthia", "nim" => "0110126125", "peran" => "PJ MP ", "foto" => "adina.jpeg"],
];

// Data menu kafe -> Home, Menu, Pesan (foreach, filter, hitung)
$menu_kafe = [
    ["id" => 1, "nama" => "Espresso",          "kategori" => "Kopi",      "harga" => 18000, "favorit" => false, "gambar" => "expreso.jpg",  "deskripsi" => "Kopi hitam pekat, satu shot penuh rasa."],
    ["id" => 2, "nama" => "Kopi Susu Nuve",   "kategori" => "Kopi",      "harga" => 22000, "favorit" => true,  "gambar" => "Cappuccino.jpg",  "deskripsi" => "Espresso dengan susu hangat dan busa lembut."],
    ["id" => 4, "nama" => "Matcha Latte",      "kategori" => "Non-Kopi",  "harga" => 26000, "favorit" => true,  "gambar" => "matcha late.jpg",  "deskripsi" => "Matcha creamy untuk yang tidak minum kopi."],
    ["id" => 5, "nama" => "Coklat Panas",      "kategori" => "Non-Kopi",  "harga" => 23000, "favorit" => false, "gambar" => "coklat panas.jpg",  "deskripsi" => "Coklat pekat hangat, cocok saat hujan."],
    ["id" => 6, "nama" => "Croissant Butter",  "kategori" => "Makanan",   "harga" => 20000, "favorit" => true,  "gambar" => "croisant.jpg",  "deskripsi" => "Croissant renyah, teman minum kopi."],
    ["id" => 7, "nama" => "Roti Bakar Coklat", "kategori" => "Makanan",   "harga" => 17000, "favorit" => false, "gambar" => "roti bakar coklat.jpg",  "deskripsi" => "Roti bakar tebal dengan selai coklat."],
    ["id" => 8, "nama" => "Kentang Goreng",    "kategori" => "Makanan",   "harga" => 19000, "favorit" => false, "gambar" => "kentang goreng.jpg",  "deskripsi" => "Kentang goreng gurih dengan saus pilihan."],
];

// Jam buka: tiap hari 08.00 - 22.00
$jam_buka  = 8;
$jam_tutup = 22;

// Fungsi bantu: format angka jadi Rupiah
function rupiah($angka) {
    return "Rp " . number_format($angka, 0, ",", ".");
}
