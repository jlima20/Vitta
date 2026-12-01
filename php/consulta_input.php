<?php
session_start();
include(__DIR__ . "/conexao.php");

if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

$mensagem = "";
$nomeDigitado = "";

if (isset($_POST['nome'])) {
    $nomeDigitado = trim($_POST['nome']);
    $nomeUsuario = $_SESSION['usuario']['usuario'];

    if (strcasecmp($nomeDigitado, $nomeUsuario) === 0) {
        header("Location: consulta.php");
        exit();
    } else {
        $mensagem = "O nome digitado não corresponde ao seu usuário logado.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Consulta de Relatório</title>
<style>
body {
    font-family: "Poppins", sans-serif;
    background: #E6F4EA;
    padding: 20px;
}
.container {
    max-width: 500px;
    margin: auto;
    background: #fff;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 0 15px rgba(0,0,0,0.1);
    text-align: center;
}
h2 {
    color: #2a9d8F;
}
input {
    width: 100%;
    padding: 12px;
    margin-top: 10px;
    font-size: 16px;
    border-radius: 5px;
    border: 1px solid #ccc;
    box-sizing: border-box;
    text-align: center;
}
.mensagem {
    margin-top: 15px;
    color: red;
    font-weight: bold;
}

.btn-container {
    display: flex;
    justify-content: center;
    gap: 10px; 
    margin-top: 15px;
}
.btn-pdf {
    display: inline-block;
    padding: 8px 20px;
    font-size: 16px;
    background: #1b4332;
    color: white;
    border-radius: 6px;
    text-decoration: none;
    cursor: pointer;
    border: none;
}
.btn-pdf:hover {
    background: #087c12ff;
}
.btn-voltar {
    background-color: #1b4332;
}
.btn-voltar:hover {
    background-color: #087c12ff;
}
</style>
</head>
<body>

<div class="container">
    <h2>Consulta de Relatório</h2>
    <form method="POST" style="flex:1;">
        <label for="nome">Digite seu nome de usuario:</label>
        <input type="text" name="nome" id="nome" placeholder="Seu nome" required value="<?= htmlspecialchars($nomeDigitado) ?>">
        <div class="btn-container">
            <button type="submit" class="btn-pdf">Pesquisar</button>
            <a class="btn-pdf btn-voltar" href="../index.php">Voltar</a>
        </div>
    </form>

    <?php if ($mensagem !== ""): ?>
        <div class="mensagem"><?= $mensagem ?></div>
    <?php endif; ?>
</div>

</body>
</html>
