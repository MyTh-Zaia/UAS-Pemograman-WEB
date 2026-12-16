<?php //Memulai php 
    $host = "localhost"; //Nama host dari database
    $username = "Raymond"; //Username dari database
    $password = "Raymond0350"; //Password dari database
    $database = "db_praktikum"; //Nama database yang digunakan
    $db = 'db_praktikum';mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT); //Menampilkan error kalok ada kesalaham
    try{ //Mulai coba koneksi ke database
        $conn = new mysqli($host, $username, $password, $database); //Buat koneksi ke database
        $conn->set_charset("utf8mb4"); //Set karakter ke utf8mb4 biar dukung banyak karakter
    }
    catch (mysqli_sql_exception $e){ //Kalok ada error koneksi ke database
        echo "Koneksi gagal: " . $e->getMessage(); //Tampilkan pesan error nya
    }