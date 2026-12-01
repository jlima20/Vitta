<?php
include("conexao.php");

$nome_completo   = trim($_POST['nome_completo']);
$usuario         = trim($_POST['usuario']);
$data_nascimento = $_POST['data_nascimento'];
$email           = trim($_POST['email']);
$cpf             = trim($_POST['cpf']);
$celular         = trim($_POST['celular']);
$cep             = trim($_POST['cep']);
$numero_casa     = trim($_POST['numero_casa']);
$endereco        = trim($_POST['endereco']);
$bairro          = trim($_POST['bairro']);

// Gera hash seguro da senha
$senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);


// Verificação se email já existe
$sql_email = "SELECT id_cadastro FROM cadastro WHERE email = ?";
$stmt_email = $conexao->prepare($sql_email);
$stmt_email->bind_param("s", $email);
$stmt_email->execute();
$stmt_email->store_result();
$email_existe = $stmt_email->num_rows > 0;


// Verificação se usuário já existe
$sql_usuario = "SELECT id_cadastro FROM cadastro WHERE usuario = ?";
$stmt_usuario = $conexao->prepare($sql_usuario);
$stmt_usuario->bind_param("s", $usuario);
$stmt_usuario->execute();
$stmt_usuario->store_result();
$usuario_existe = $stmt_usuario->num_rows > 0;


// Se email OU usuário já existem → volta para cadastro 
if ($email_existe || $usuario_existe) {
    $erro = "";

    if ($email_existe) {
        $erro .= "Este email já está cadastrado! ";
    }

    if ($usuario_existe) {
        $erro .= "Este nome de usuário já está cadastrado!";
    }

    header("Location: ../paginas/cadastro.php?erro=" . urlencode($erro));
    exit();
}


// Inserção do novo usuário
$sql = "INSERT INTO cadastro (
            id_cadastro, 
            nome_completo, usuario, data_nascimento, email, 
            cpf, celular, cep, numero_casa, endereco, bairro, senha
        )
        VALUES (NULL, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conexao->prepare($sql);

$stmt->bind_param(
    "sssssssssss",
    $nome_completo,
    $usuario,
    $data_nascimento,
    $email,
    $cpf,
    $celular,
    $cep,
    $numero_casa,
    $endereco,
    $bairro,
    $senha
);

$stmt->execute();

$id_cadastro = $stmt->insert_id;


// Redireciona para o login com mensagem
header("Location: ../paginas/login.php?sucesso=" . urlencode("Cadastro realizado com sucesso!"));
exit();
?>
