<?php
// pornim sesiunea pentru login / logout
session_start();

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

// Setarea charset-ului pentru diacritice
$conn->set_charset("utf8mb4");

// functie simpla – verificam daca este cineva logat
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function is_admin() {
    return isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'admin';
}

function current_username() {
    return isset($_SESSION['username']) ? $_SESSION['username'] : null;
}


?>
