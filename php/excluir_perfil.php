<?php
session_start();
include("conexao.php");

if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

$id_cadastro = $_SESSION['usuario']['id_cadastro'];

$sql_obj = "DELETE FROM objetivos WHERE id_cadastro = ?";
$stmt_obj = $conexao->prepare($sql_obj);
$stmt_obj->bind_param("i", $id_cadastro);
$stmt_obj->execute();

$sql_user = "DELETE FROM cadastro WHERE id_cadastro = ?";
$stmt_user = $conexao->prepare($sql_user);
$stmt_user->bind_param("i", $id_cadastro);
$stmt_user->execute();

session_destroy();

session_start();
$_SESSION['mensagem_excluido'] = "Perfil excluído com sucesso!";

header("Location: ../paginas/login.php");
exit();
?>
