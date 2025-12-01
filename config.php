<?php
// Datele de conexiune – adaptati după nevoie
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "pmm";

// Crearea conexiunii
$conn = new mysqli($host, $user, $pass, $dbname);

// Verificarea conexiunii
if ($conn->connect_error) {
    die("Conexiunea a eșuat: " . $conn->connect_error);
}

// Setarea charset-ului pentru a evita probleme cu diacriticele
$conn->set_charset("utf8mb4");

// Dacă vrei să afișezi un mesaj la conectare (opțional, doar pt. test)
// echo "Conexiune reușită!";


mysqli_select_db($conn, $dbname);

?>