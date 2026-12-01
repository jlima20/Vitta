<?php
session_start();
include("conexao.php");

header('Content-Type: application/json');

// Verifica se veio do login
if (!isset($_SESSION['id_cadastro_pendente']) || !isset($_SESSION['campo_seguranca'])) {
    echo json_encode(["sucesso" => false, "erro" => "Sessão expirada. Faça login novamente."]);
    exit;
}

$id_cadastro = $_SESSION['id_cadastro_pendente'];
$campo_seguranca = $_SESSION['campo_seguranca'];
$resposta_usuario_input = $_POST['resposta_seguranca'] ?? '';

$campos_validos = ['cep', 'cpf', 'celular'];
if (!in_array($campo_seguranca, $campos_validos)) {
    echo json_encode(["sucesso" => false, "erro" => "Campo de segurança inválido."]);
    exit;
}

// Buscar os dados
$sql = "SELECT id_cadastro, usuario, email, cpf, cep, celular 
        FROM cadastro 
        WHERE id_cadastro = ?";
$stmt = $conexao->prepare($sql);

if (!$stmt) {
    echo json_encode(["sucesso" => false, "erro" => "Erro no sistema (prepare)."]);
    exit;
}

$stmt->bind_param("i", $id_cadastro);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

if (!$row) {
    unset($_SESSION['id_cadastro_pendente'], $_SESSION['campo_seguranca']);
    echo json_encode(["sucesso" => false, "erro" => "Usuário não encontrado."]);
    exit;
}

// Comparação limpa
$valor_correto = preg_replace('/\D/', '', $row[$campo_seguranca]);
$valor_input = preg_replace('/\D/', '', $resposta_usuario_input);

if ($valor_input !== $valor_correto) {
    echo json_encode(["sucesso" => false, "erro" => "A resposta informada não confere com o cadastro."]);
    exit;
}

$_SESSION['usuario'] = [
    "id_cadastro" => $row["id_cadastro"],
    "usuario" => $row["usuario"],
    "email" => $row["email"],
    "cpf" => $row["cpf"],
    "cep" => $row["cep"],
    "celular" => $row["celular"]
];

unset($_SESSION['id_cadastro_pendente'], $_SESSION['campo_seguranca']);

echo json_encode(["sucesso" => true]);
exit;
