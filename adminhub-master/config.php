<?php

$servername = "localhost:3306";
$username = "root";
$password = "Agl2816";
$dbname = "barbearia";

$con = new mysqli($servername, $username, $password, $dbname);


if ($con->connect_error) {
    error_log("Erro de conexão: " . $con->connect_error); 
    die("Ocorreu um erro ao conectar ao banco de dados. Tente novamente mais tarde.");
}

function getDatabaseConnection() {
    global $con;
    return $con;
}

;