<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Configuração local padrão para XAMPP.
// Em outros ambientes, defina DB_HOST, DB_USER, DB_PASSWORD e DB_NAME
// como variáveis de ambiente, sem salvar credenciais no repositório.
$servidor = getenv('DB_HOST') ?: 'localhost';
$usuario  = getenv('DB_USER') ?: 'root';
$senha    = getenv('DB_PASSWORD') ?: '';
$banco    = getenv('DB_NAME') ?: 'vitta_demo';

$conexao = new mysqli($servidor, $usuario, $senha, $banco);

if ($conexao->connect_error) {
    error_log('Falha na conexão com o banco de dados: ' . $conexao->connect_error);
    http_response_code(500);
    die('Não foi possível conectar ao banco de dados. Confira as instruções de instalação.');
}

$conexao->set_charset('utf8mb4');
?>
