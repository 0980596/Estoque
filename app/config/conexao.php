<?php
$host = "localhost";
$dbname = "ESTOQUE";
$user = "root";
$passaword = "root";

$conn = new mysqli(
    $host,
    $user,
    $passaword,
    $dbname
);

# se tiver erro
if($conn->connect_error) { 
    die("Falha de conexão" . $conn->connect_error);
}
