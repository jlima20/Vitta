<?php
session_start();
include("../php/conexao.php"); 

if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/cadastro.css">
    <link rel="stylesheet" href="../css/darkmode.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <link rel="icon" href="../imagens/favicon.ico" type="image/x-icon">
    <title>Dados | Vitta</title>
</head>

<body>
    <header class="navbar">
        <a class="logo" href="../index.php">VITTA</a>
        <nav>
            <ul class="menu" id="menu">
                <li><a class="link" href="sobre.php">Sobre nós</a></li>
                <li><a class="link" href="../index.php">Início</a></li>
            </ul>
        </nav>
        <div class="acessibilidade">
            <button class="botao" id="darkModeToggle" aria-label="Alternar modo escuro">
                <svg class="icon botao-dark" width="1em" height="1em" xmlns="http://www.w3.org/2000/svg" fill="none"
                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75
                    c-5.385 0-9.75-4.365-9.75-9.75
                    0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0
                    3 11.25C3 16.635 7.365 21 12.75 21
                    a9.753 9.753 0 0 0 9.002-5.998Z" />
                </svg>

                <svg class="icon botao-light hidden" width="1em" height="1em" xmlns="http://www.w3.org/2000/svg"
                    fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25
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

    <main>
        <h1>Preencha seus dados</h1><br><br>

        <div id="mensagemPreenchido" style="font-weigth: bold; margin-top: 10px;">
            <form id="formDados" method="post" action="../php/objetivos.php">
                <div class="form-grid">

                    <label for="idade">Idade:</label>
                    <input type="number" id="idade" name="idade" required placeholder="Digite sua Idade:">

                    <label for="genero">Gênero:</label>
                    <select id="genero" name="genero" required>
                        <option value="">Selecione</option>
                        <option value="masculino">Masculino</option>
                        <option value="feminino">Feminino</option>
                    </select>

                    <label for="peso">Seu Peso (kg):</label>
                    <input type="text" id="peso" name="peso" required>

                    <label for="altura">Sua Altura (cm):</label>
                    <input type="text" id="altura" name="altura" required>

                    <label for="atividade">Frequência de exercícios:</label>
                    <select id="atividade" name="atividade" required>
                        <option value="">Selecione</option>
                        <option value="sedentario">Sedentario</option>
                        <option value="leve">Leve</option>
                        <option value="moderado">Moderado</option>
                        <option value="intenso">Intenso</option>
                    </select>

                    <label for="objetivo">Objetivo Principal:</label>
                    <select id="objetivo" name="objetivo" required>
                        <option value="">Selecione</option>
                        <option value="emagrecer">Emagrecer</option>
                        <option value="massa">Ganhar massa muscular</option>
                        <option value="corpo">Definir corpo</option>
                        <option value="forte">Ficar mais forte</option>
                        <option value="alimentacao">Ter uma alimentação saudável</option>
                        <option value="condicionamento">Melhorar o condicionamento físico</option>
                    </select>

                    <label for="descricao">Descreva seu objetivo detalhadamente:</label>
                    <textarea id="descricao" name="descricao" rows="4"
                        placeholder="Ex: Quero emagrecer 5kg..."></textarea>

                    <label for="saude">Problemas de saúde:</label>
                    <textarea id="saude" name="saude" rows="3" placeholder="Ex: Diabete, hipertensão..."></textarea>

                    <div class="form-full">
                        <button class="button" type="submit">Salvar</button>
                    </div>
                </div>
            </form>
        </div>
    </main>

    <footer class="rodape">
        <p>&copy; 2025 Vitta. Todos os direitos reservados.</p>

        <div class="redes-sociais">
            <a href="https://www.instagram.com/vitta.saude" target="_blank">
                <i class="fab fa-instagram"></i> @vitta.saude
            </a>
            <a href="https://www.instagram.com/vitta.bemestar" target="_blank">
                <i class="fab fa-instagram"></i> @vitta.bemestar
            </a>
        </div>

        <div class="contato">
            <p>
                <i class="fab fa-whatsapp"></i> <a href="https://wa.me/5521999999999" target="_blank">(21)
                    99999-9999</a> |
                <i class="fab fa-whatsapp"></i> <a href="https://wa.me/5521988888888" target="_blank">(21)
                    98888-8888</a>
            </p>
            <p>
                <i class="fas fa-envelope"></i> <a href="mailto:contato@vitta.com">contato@vitta.com</a>
            </p>
        </div>
    </footer>

    <script src="../js/darkmode.js"></script>
    <script src="../js/fontsize.js"></script>
    <script src="../js/dados.js"></script>
</body>

</html>
