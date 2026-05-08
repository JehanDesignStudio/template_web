<?php
/**
 * FILE KONFIGURASI DATABASE
 * File ini berisi pengaturan koneksi ke database
 */

// Pengaturan Database
$host     = "localhost";  // Alamat server database (biasanya localhost)
$username = "root";       // Username MySQL (default: root)
$password = "";           // Password MySQL (default: kosong)
$database = "portal_cms"; // Nama database yang akan digunakan

// Membuat koneksi ke database menggunakan mysqli
$koneksi = mysqli_connect($host, $username, $password, $database);

// Cek apakah koneksi berhasil atau gagal
if (!$koneksi) {
    // Jika gagal, tampilkan pesan error dan hentikan program
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Set charset ke UTF-8 agar mendukung karakter Indonesia
mysqli_set_charset($koneksi, "utf8");

// Jika sampai sini berarti koneksi berhasil
?>