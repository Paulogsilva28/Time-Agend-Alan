<?php
include('config.php');

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Content-Type: application/json');


$input = file_get_contents('php://input');
$data = json_decode($input, true);

if (!$data) {
    echo json_encode(['success' => false, 'message' => 'Dados inválidos']);
    exit;
}

// error_log('Dados recebidos: ' . print_r($data, true));

// Validar campos obrigatórios
if (empty($data['servicos']) || empty($data['barbeiro']) || empty($data['data']) || empty($data['hora'])) {
    echo json_encode(['success' => false, 'message' => 'Preencha todos os campos obrigatórios.']);
    exit();
}

// Preparar os dados
$servicos = json_encode($data['servicos']);
$barbeiro = $data['barbeiro'];
$data_agendamento = $data['data'];
$hora_agendamento = $data['hora'];


// Verificar se o horário está disponível
$query = "SELECT * FROM horarios_disponiveis WHERE barbeiro_id = ? AND data = ? AND horario = ?";
$stmt = $con->prepare($query);
$stmt->bind_param('iss', $barbeiro, $data_agendamento, $hora_agendamento);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo json_encode(['success' => false, 'message' => 'Horário não disponível.']);
    exit();
}

// Inserir o agendamento
$query = "INSERT INTO agendamentos (servicos, barbeiro_id, data, horario) VALUES (?, ?, ?, ?)";
$stmt = $con->prepare($query);
$stmt->bind_param('siss', $servicos, $barbeiro, $data_agendamento, $hora_agendamento);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Agendamento realizado com sucesso!']);
} else {
    echo json_encode(['success' => false, 'message' => 'Erro ao salvar o agendamento.']);
}

// Fechar a conexão
$stmt->close();
$con->close();
