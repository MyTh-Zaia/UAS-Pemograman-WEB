<?php //Memulai php 
    $host = "localhost"; 
    $username = "Raymond"; 
    $password = "Raymond0350"; 
    $database = "exceedog_studio"; 
    $db = 'exceedog_studio';mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT); 
    try{ //Mulai coba koneksi ke database
        $conn = new mysqli($host, $username, $password, $database); 
        $conn->set_charset("utf8mb4"); 
    }
    catch (mysqli_sql_exception $e){ 
        echo "Koneksi gagal: " . $e->getMessage(); 
    }