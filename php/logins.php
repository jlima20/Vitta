<?php
session_start();
include("conexao.php");

// Recebe dados do form (form envia via POST)
$usuario = trim($_POST['usuario'] ?? '');
$senha   = $_POST['senha'] ?? '';

if (empty($usuario) || empty($senha)) {
    $_SESSION['erro_login'] = "Preencha todos os campos";
    header("Location: ../paginas/login.php");
    exit;
}

// Busca o usuário no banco
$sql = "
    SELECT 
        id_cadastro,
        usuario,
        email,
        senha,
        cep,
        cpf,
        celular
    FROM cadastro
    WHERE usuario = ? OR email = ?
";

$stmt = $conexao->prepare($sql);
if (!$stmt) {
    $_SESSION['erro_login'] = "Erro no sistema";
    header("Location: ../paginas/login.php");
    exit;
}

$stmt->bind_param("ss", $usuario, $usuario);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $_SESSION['erro_login'] = "Usuário não encontrado";
    header("Location: ../paginas/login.php");
    exit;
}

$row = $result->fetch_assoc();

// Verificação da senha
if (!password_verify($senha, $row['senha'])) {
    $_SESSION['erro_login'] = "Senha incorreta";
    header("Location: ../paginas/login.php");
    exit;
}

$campos_seguranca = ['cep', 'cpf', 'celular'];
$campo_sorteado = $campos_seguranca[array_rand($campos_seguranca)];

$_SESSION['id_cadastro_pendente'] = $row['id_cadastro'];
$_SESSION['campo_seguranca'] = $campo_sorteado;

header("Location: ../paginas/verificacao_seguranca.php");
exit;
?>
