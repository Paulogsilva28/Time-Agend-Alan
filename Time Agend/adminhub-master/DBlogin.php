<?php
include('config.php'); 
session_start(); 

$email = trim($_POST['email'] ?? '');
$password = trim($_POST['password'] ?? '');

if (empty($email) || empty($password)) {
    $_SESSION['error_message'] = "Por favor, preencha todos os campos.";
    header('Location: login.php'); 
    exit();
}

$sql = "SELECT idcliente, nome_cliente, senha FROM cliente WHERE email_cliente = ?";
$stmt = $con->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();  // Execute a consulta

// Obtenha o resultado da consulta
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // Se houver um usuário, pegue os dados
    $user = $result->fetch_assoc();

    // Verifique a senha
    if (password_verify($password, $user['senha'])) {
        // Se a senha for correta, inicie a sessão
        $_SESSION['user_id'] = $user['idcliente'];
        $_SESSION['user_name'] = $user['nome_cliente'];
        header('Location: index.html');
        exit();
    } else {
        // Se a senha estiver incorreta
        $_SESSION['error_message'] = "Senha incorreta.";
        header('Location: login.html');
        exit();
    }
} else {
    // Se o usuário não for encontrado
    $_SESSION['error_message'] = "Usuário não encontrado.";
    header('Location: login.html');
    exit();
}

// Libera os resultados após a consulta
$result->free();

// Feche a declaração
$stmt->close();
?>
