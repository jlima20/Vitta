<?php
session_start();

if (!isset($_SESSION['id_cadastro_pendente']) || !isset($_SESSION['campo_seguranca'])) {
    header("Location: login.php");
    exit();
}

$campo = $_SESSION['campo_seguranca'];

$nomes_campos = [
    "cpf" => "CPF",
    "cep" => "CEP",
    "celular" => "Celular"
];

$label = $nomes_campos[$campo] ?? "Dado solicitado";
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="../css/login.css" />
    <link rel="stylesheet" href="../css/darkmode.css" />
    <title>Verificação de Segurança | Vitta</title>
</head>
<body>
    <header class="navbar">
        <a class="logo" href="../index.php">VITTA</a>
    </header>

    <main class="container">
        <h1>Confirmação de Identidade</h1>
        <p>Para sua segurança, informe a informação do cadastro solicitada.</p>

        <p id="mensagem" style="color: red;"></p>

        <form id="formSeguranca">
            <label for="inputSeguranca" id="labelSeguranca">
                Digite seu <?= htmlspecialchars($label) ?>:
            </label>
            <br>

            <input 
                type="text" 
                id="inputSeguranca" 
                name="resposta_seguranca" 
                required
                placeholder="Informe seu <?= htmlspecialchars($label) ?>"
            >
            <br><br>

            <button class="button" type="submit">Confirmar e Entrar</button>
        </form>
    </main>

    <script src="../js/darkmode.js"></script>
    <script src="../js/verificacaoseguranca.js"></script>
</body>
</html>
