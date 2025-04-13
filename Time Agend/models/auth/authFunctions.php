<?php
session_start();
require_once __DIR__ ."/../../config/url.php"; 
require_once __DIR__ . "/../../config/conection.php"; 


function loginUser($email, $password) {
    global $con;

    $sql = "SELECT iduser, name_user, email_user, password FROM user WHERE email_user = ?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    
    

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['iduser'];
        $_SESSION['user_name'] = $user['name_user'];
        $_SESSION['user_email'] = $user['email_user'];
        return true;
    }
    return false;
}

function isAuthenticated() {
     return isset($_SESSION['user_id']);
    
}

function logoutUser() {
    unset($_SESSION['user_id']); 
    unset($_SESSION['username']);
    
}

function selectInfo( $iduser){
    global $con;
    $sql = "SELECT email_user , phone FROM user WHERE iduser = ?";
     $stmt = $con -> prepare($sql);
     $stmt -> bind_param("i", $iduser);
     $stmt -> execute();
     $result = $stmt -> get_result();
     $user = $result -> fetch_assoc();

    if($result -> num_rows > 0){
        $_SESSION['user_email'] = $user['email_user'];
        $_SESSION['user_phone'] = $user['phone'];
        return true;
    }else{
        return false;
    }
}

function logAdm($email,$password){
  $chave = "adm@gmail.com";
  $numero = "7777777";
  if ($email == $chave && $password == $numero){
    $_SESSION['adm'] = $chave;
    return true;
  }else{
        return false;
        echo "Erro ao Logar!";
  }
}

function history($iduser){
    global $con;
    $sql = "SELECT 
    a.idagendamento,
    a.data_hora AS data_agendamento,
    p.idpedido,
    p.valor_total,
    p.status AS status_pedido,
    b.name AS barbeiro,
    GROUP_CONCAT(s.nome SEPARATOR ', ') AS servicos
    FROM agendamento a
    JOIN pedido p ON a.idpedido = p.idpedido
    JOIN barbeiros b ON p.idbarbeiro = b.idbarbeiro
    JOIN pedido_servicos ps ON p.idpedido = ps.idpedido
    JOIN servicos s ON ps.idservico = s.idservico
    WHERE p.iduser = ?  -- Substitua pelo ID do usuário
    GROUP BY a.idagendamento
    ORDER BY a.data_hora DESC";
    $stmt = $con -> prepare($sql);
    $stmt -> bind_param(("i") , $iduser);
    $stmt -> execute();
    $result = $stmt -> get_result();



}

class Historico{
    public $idagendamento;
    public $data_agendamento;
    public $idpedido;
    public $valor_total;
    public $status_pedido;
    public $barbeiro;
    public $servicos;

    public function __construct(){
        $this -> idagendamento = 0;
        $this ->data_agendamento = "";
        $this ->idpedido = 0;
        $this ->valor_total = 0.0;
        $this ->status_pedido = "";
        $this ->barbeiro = "";
        $this ->servicos = "";
    }

    public function getHistorico($con , $iduser){
          $sql =  "SELECT 
          a.idagendamento,
          a.data_hora AS data_agendamento,
          p.idpedido,
          p.valor_total,
          p.status AS status_pedido,
          b.name AS barbeiro,
          GROUP_CONCAT(s.nome SEPARATOR ', ') AS servicos
          FROM agendamento a
          JOIN pedido p ON a.idpedido = p.idpedido
          JOIN barbeiros b ON p.idbarbeiro = b.idbarbeiro
          JOIN pedido_servicos ps ON p.idpedido = ps.idpedido
          JOIN servicos s ON ps.idservico = s.idservico
          WHERE p.iduser = ?  -- Substitua pelo ID do usuário
          GROUP BY a.idagendamento
          ORDER BY a.data_hora DESC";
          
    }

    
    
}