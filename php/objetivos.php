<?php
session_start();           
include("conexao.php");

// Verificar se o usuário está logado
if (!isset($_SESSION['usuario']['id_cadastro'])) {  
    header("Location: ../paginas/login.php?erro=" . urlencode("Faça login para salvar seus objetivos."));
    exit;
}

$id_cadastro = $_SESSION['usuario']['id_cadastro'];  

$idade     = $_POST['idade']     ?? null;
$genero    = $_POST['genero']    ?? null;
$peso      = $_POST['peso']      ?? null;
$altura    = $_POST['altura']    ?? null;
$atividade = $_POST['atividade'] ?? null;
$objetivo  = $_POST['objetivo']  ?? null;
$descricao = $_POST['descricao'] ?? null;
$saude     = $_POST['saude']     ?? null;

if (!$idade || !$genero || !$peso || !$altura || !$atividade || !$objetivo || !is_numeric($idade) || !is_numeric($peso) || !is_numeric($altura)) {
    header("Location: ../paginas/dados.php?erro=" . urlencode("Preencha todos os campos obrigatórios com valores válidos."));
    exit;
}

$sql = "INSERT INTO objetivos 
(id_cadastro, idade, genero, peso, altura, atividade, objetivo, descricao, saude)
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conexao->prepare($sql);
if (!$stmt) {
    header("Location: ../paginas/dados.php?erro=" . urlencode("Erro no sistema ao preparar a inserção."));
    exit;
}

$stmt->bind_param("iisddssss",  
    $id_cadastro,
    $idade, $genero, $peso, $altura,
    $atividade, $objetivo, $descricao, $saude
);
$stmt->execute();

header("Location: ../paginas/usuario.php?sucesso=" . urlencode("Objetivos salvos com sucesso!"));  
exit;
?>