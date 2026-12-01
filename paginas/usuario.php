<?php
session_start();
include("../php/conexao.php");

if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

$id_cadastro = $_SESSION['usuario']['id_cadastro'];

$sql_user = "SELECT * FROM cadastro WHERE id_cadastro = ?";
$stmt_user = $conexao->prepare($sql_user);
$stmt_user->bind_param("i", $id_cadastro);
$stmt_user->execute();
$result_user = $stmt_user->get_result();
$user_data = $result_user->fetch_assoc() ?? [];

$sql_obj = "SELECT * FROM objetivos WHERE id_cadastro = ? ORDER BY id_objetivos DESC";
$stmt_obj = $conexao->prepare($sql_obj);
$stmt_obj->bind_param("i", $id_cadastro);
$stmt_obj->execute();
$result_obj = $stmt_obj->get_result();
$objetivos = [];
while ($row = $result_obj->fetch_assoc()) {
    $objetivos[] = $row;
}

$mensagem = '';
if (isset($_GET['sucesso'])) {
    $mensagem = '<p style="color: green;">' . htmlspecialchars($_GET['sucesso']) . '</p>';
} elseif (isset($_GET['erro'])) {
    $mensagem = '<p style="color: red;">' . htmlspecialchars($_GET['erro']) . '</p>';
}

$toast_msg = '';
if (isset($_GET['mensagem']) && $_GET['mensagem'] === 'perfil_excluido') {
    $toast_msg = 'Seu perfil foi excluído com sucesso!';
}
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Perfil do Usuário | Vitta</title>

    <link rel="stylesheet" href="../css/style.css" />
    <link rel="stylesheet" href="../css/darkmode.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <link rel="icon" href="../imagens/favicon.ico" type="image/x-icon" />

    <style>
        body {
            background: #E6F4EA;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 900px;
            margin: 40px auto;
            padding: 20px;
        }

        .profile-card {
            background: #ffffff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.1);
        }

        .profile-info {
            display: flex;
            gap: 28px;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
        }

        .info-esquerda {
            flex: 1 1 48%;
            min-width: 260px;
        }

        .info-direita {
            flex: 1 1 48%;
            min-width: 260px;
        }

        .profile-info h2 {
            margin: 0 0 8px 0;
            font-size: 22px;
            color: #2a9d8f;
            text-align: left;
        }

        .profile-info p {
            margin: 4px 0;
            font-size: 15px;
            color: #444;
            text-align: left;
        }

        .profile-actions a {
            text-decoration: none;
            padding: 10px 18px;
            border-radius: 8px;
            background: #2a9d8f;
            color: white;
            display: inline-block;
        }

        .profile-actions a:hover {
            background: #21867a;
        }

        #tituloObjetivos {
            font-size: 18px;
            color: #2a9d8f;
            margin-top: 0;
            margin-bottom: 14px;
            text-align: left;
            padding-left: 118px;
        }

        #listaObjetivos {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        #listaObjetivos li {
            margin-bottom: 12px;
        }

        .objetivo-card {
            background: #f7fffb;
            border-radius: 10px;
            padding: 12px 14px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
            border: 1px solid rgba(0, 0, 0, 0.04);
        }

        #tituloIMC {
            font-size: 18px;
            color: #2a9d8f;
            margin-top: 30px;
            text-align: left;
        }

        .dica {
            font-style: italic;
            color: #555;
        }

        .objetivo-card strong {
            display: inline-block;
            width: 135px;
            color: #1f7a6f;
        }

        .rodape {
            width: 100%;
            background-color: #1B4332;
            color: #E6F4EA;
            padding: 0.5rem 1rem; 
            text-align: center;
            box-shadow: 0 -2px 8px rgba(0, 0, 0, 0.1);
            position: relative;
            margin-top: 40px;
            font-size: 14px;
        }

        .rodape a {
            color: #95D5B2;
            text-decoration: none;
            margin: 0 8px;
            font-weight: 500;
        }

        .rodape a:hover {
            text-decoration: underline;
            color: #74C69D;
        }

        .rodape i {
            margin-right: 6px;
            color: #95D5B2;
        }

        .rodape .redes-sociais,
        .rodape .contato {
            margin-top: 0.5rem;
        }

        .btn-excluir {
            background-color: #e63946;
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 500;
            margin-top: 15px;
        }

        .btn-excluir:hover {
            background-color: #d62828;
        }

        /* Toast */
        .toast {
            background-color: #e63946;
            color: white;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 15px;
            text-align: center;
            font-weight: 500;
            opacity: 0;
            transform: translateY(-20px);
            animation: slideIn 0.5s forwards;
        }

        @keyframes slideIn {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideOut {
            to {
                opacity: 0;
                transform: translateY(-20px);
            }
        }

        @media (max-width: 800px) {
            .profile-info {
                flex-direction: column;
            }

            .info-esquerda,
            .info-direita {
                flex: 1 1 100%;
                min-width: auto;
            }

            .objetivo-card strong {
                width: 120px;
            }
        }
    </style>
</head>

<body>
    <header class="navbar">
        <a class="logo" href="../index.php">VITTA</a>
        <nav>
            <ul class="menu">
                <li><a class="link" href="../paginas/sobre.php">Sobre nós</a></li>
                <li><a class="link" href="../paginas/logout.php">Sair</a></li>
            </ul>
        </nav>
        <div class="acessibilidade">
            <button class="botao" id="darkModeToggle" aria-label="Alternar modo escuro">
                <svg class="icon botao-dark" width="1em" height="1em" xmlns="http://www.w3.org/2000/svg" fill="none"
                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75
               c-5.385 0-9.75-4.365-9.75-9.75
               0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0
               3 11.25C3 16.635 7.365 21 12.75 21
               a9.753 9.753 0 0 0 9.002-5.998Z" />
                </svg>
                <svg class="icon botao-light hidden" width="1em" height="1em" xmlns="http://www.w3.org/2000/svg" fill="none"
                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25
               m-.386 6.364-1.591-1.591M12 18.75V21
               m-4.773-4.227-1.591 1.591M5.25 12H3
               m4.227-4.773L5.636 5.636M15.75 12
               a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" />
                </svg>
            </button>

            <select id="fontSizeSelector">
                <option value="font-small">Pequeno</option>
                <option value="font-normal">Normal</option>
                <option value="font-large">Grande</option>
                <option value="font-xlarge">Muito grande</option>
            </select>
        </div>
    </header>

    <div class="container">
        <div class="profile-card">
            <?php if($toast_msg): ?>
                <div id="toast" class="toast"><?= htmlspecialchars($toast_msg) ?></div>
            <?php endif; ?>

            <div class="profile-info">
                <h3 id="tituloIMC">Seu Índice de Massa Corporal (IMC)</h3>

                <?php if (count($objetivos) > 0): 
                    $ultimo_obj = $objetivos[0];
                    $peso = $ultimo_obj['peso'];
                    $altura_m = $ultimo_obj['altura']/100;
                    $imc = round($peso/($altura_m*$altura_m),1);
                    $interpretacao = '';
                    if($imc<18.5) $interpretacao='Abaixo do peso. Consulte um nutricionista para ganhar massa de forma saudável.';
                    elseif($imc<25) $interpretacao='Peso normal. Parabéns! Mantenha com hábitos equilibrados.';
                    elseif($imc<30) $interpretacao='Sobrepeso. Foque em exercícios e dieta para reduzir riscos.';
                    else $interpretacao='Obesidade. Recomendamos acompanhamento médico para melhorar a saúde.';
                ?>
                <p><strong>Seu IMC atual:</strong> <?= $imc ?></p>
                <p><strong>Interpretação:</strong> <?= $interpretacao ?></p>
                <p class="dica">Dica: Atualize seus objetivos em <a href="dados.php">Definir Objetivos</a> para recalcular!</p>
                <?php else: ?>
                <p>Defina seus objetivos para calcular o IMC automaticamente.</p>
                <?php endif; ?>

                <div class="info-esquerda">
                    <?= $mensagem ?>
                    <h2><?= htmlspecialchars($user_data['usuario'] ?? 'Usuário') ?></h2>
                    <p><strong>Nome Completo:</strong> <?= htmlspecialchars($user_data['nome_completo'] ?? 'Não informado') ?></p>
                    <p><strong>Data de Nascimento:</strong> <?= htmlspecialchars($user_data['data_nascimento'] ?? 'Não informado') ?></p>
                    <p><strong>Email:</strong> <?= htmlspecialchars($user_data['email'] ?? 'Não informado') ?></p>
                    <p><strong>CPF:</strong> <?= htmlspecialchars($user_data['cpf'] ?? 'Não informado') ?></p>
                    <p><strong>Celular:</strong> <?= htmlspecialchars($user_data['celular'] ?? 'Não informado') ?></p>
                    <p><strong>CEP:</strong> <?= htmlspecialchars($user_data['cep'] ?? 'Não informado') ?></p>
                    <p><strong>Endereço:</strong> <?= htmlspecialchars($user_data['endereco'] ?? 'Não informado') ?>, <?= htmlspecialchars($user_data['numero_casa'] ?? '') ?> - <?= htmlspecialchars($user_data['bairro'] ?? '') ?></p>

                    
                    <form method="POST" action="../php/excluir_perfil.php">
                        <button type="submit" class="btn-excluir">Excluir Conta</button>
                    </form>
                </div>

                <div class="info-direita">
                    <h3 id="tituloObjetivos">Seus Objetivos</h3>
                    <ul id="listaObjetivos">
                        <?php if(count($objetivos)>0): ?>
                        <?php foreach($objetivos as $obj): ?>
                        <li class="objetivo-card">
                            <div><strong>Idade:</strong> <?= htmlspecialchars($obj['idade']) ?></div>
                            <div><strong>Gênero:</strong> <?= htmlspecialchars($obj['genero']) ?></div>
                            <div><strong>Peso:</strong> <?= htmlspecialchars($obj['peso']) ?> kg</div>
                            <div><strong>Altura:</strong> <?= htmlspecialchars($obj['altura']) ?> cm</div>
                            <div><strong>Nível de Atividade:</strong> <?= htmlspecialchars($obj['atividade']) ?></div>
                            <div><strong>Objetivo:</strong> <?= htmlspecialchars($obj['objetivo']) ?></div>
                            <div><strong>Descrição:</strong> <?= htmlspecialchars($obj['descricao'] ?? 'Nenhuma') ?></div>
                            <div><strong>Problemas de Saúde:</strong> <?= htmlspecialchars($obj['saude'] ?? 'Nenhum') ?></div>
                            <br>
                            <div class="profile-actions">
                              <a class="btn" href="../php/editar.php?id_objetivos=<?= $obj['id_objetivos'] ?>">Editar</a>
                              <a class="btn" href="../php/consulta_input.php?id_objetivos=<?= $obj['id_objetivos'] ?>">Consultar Relatorio</a>
                            </div>
                        </li>
                        <?php endforeach; ?>
                        <?php else: ?>
                        <li class="objetivo-card">Nenhum objetivo cadastrado.</li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <footer class="rodape">
        <p>&copy; 2025 Vitta. Todos os direitos reservados.</p>

        <div class="redes-sociais">
            <a href="https://www.instagram.com/vitta.saude" target="_blank" rel="noopener noreferrer"><i
                    class="fab fa-instagram"></i> @vitta.saude</a>
            <a href="https://www.instagram.com/vitta.bemestar" target="_blank" rel="noopener noreferrer"><i
                    class="fab fa-instagram"></i> @vitta.bemestar</a>
        </div>

        <div class="contato">
            <p><i class="fab fa-whatsapp"></i> <a href="https://wa.me/5521999999999" target="_blank"
                    rel="noopener noreferrer">(21) 99999-9999</a> |
                <i class="fab fa-whatsapp"></i> <a href="https://wa.me/5521988888888" target="_blank"
                    rel="noopener noreferrer">(21) 98888-8888</a></p>
            <p><i class="fas fa-envelope"></i> <a href="mailto:contato@vitta.com">contato@vitta.com</a></p>
        </div>
    </footer>

    <script src="../js/darkmode.js"></script>
    <script src="../js/fontsize.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const toast = document.getElementById("toast");
            if(toast){
                setTimeout(() => {
                    toast.style.animation = "slideOut 0.5s forwards";
                }, 5000);
            }
        });
    </script>
</body>
</html>
