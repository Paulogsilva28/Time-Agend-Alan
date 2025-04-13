<?php
 include('config.php');
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $nomeC = trim($_POST['nomeC']);
    $emailC = trim($_POST['emailC']);
    $foneC = trim($_POST['foneC']);
    $senhaC = $_POST['senhaC'];
    $confirma_senha = $_POST['confirma_senha'];

   
    if ($senhaC !== $confirma_senha) {
        $_SESSION['error_message'] = "As senhas não coincidem.";
        header('Location: login.html'); 
        exit();
    }

    
    if (empty($nomeC) || empty($emailC) || empty($foneC) || empty($senhaC)) {
        $_SESSION['error_message'] = "Todos os campos devem ser preenchidos.";
        header('Location: login.html');
        exit();
    }

   
    if (!filter_var($emailC, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error_message'] = "O email fornecido não é válido.";
        header('Location: login.html');
        exit();
    }

    
    $senhaHash = password_hash($senhaC, PASSWORD_DEFAULT);

    
    $stmt = $con->prepare("SELECT idcliente FROM cliente WHERE email_cliente = ?");
    $stmt->bind_param("s", $emailC);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
       
        $_SESSION['error_message'] = "Este email já está registrado.";
        header('Location: login.html');
        exit();
    } else {
       
        $stmt = $con->prepare("INSERT INTO cliente (nome_cliente, email_cliente, fone_cliente, senha) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $nomeC, $emailC, $foneC, $senhaHash);

        if ($stmt->execute()) {
            $_SESSION['success_message'] = "Cadastro realizado com sucesso!";
            header("Location: index.html"); 
            exit();
        } else {
            $_SESSION['error_message'] = "Erro ao cadastrar usuário: " . $stmt->error;
            header('Location: login.html'); 
            exit();
        }
    }

    
    $stmt->close();
}

$con->close();
?>