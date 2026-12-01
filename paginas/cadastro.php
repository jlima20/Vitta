<?php
$mensagem_erro = $_GET['erro'] ?? '';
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
    <title>Cadastro | Vitta</title>
</head>
<body>
    <header class="navbar">
        <a class="logo" href="../index.php">VITTA</a>
        <nav>
            <ul class="menu">
                <li><a class="link" href="login.php">Login</a></li>
                <li><a class="link" href="cadastro.php">Cadastre-se</a></li>
                <li><a class="link" href="sobre.php">Sobre nós</a></li>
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
        <h1>Cadastre-se</h1>

        <!-- Mensagem de erro -->
        <div id="mensagem" style="grid-column: span 2; margin-bottom: 15px; color: red; font-weight: bold;">
            <?php 
            if (!empty($mensagem_erro)) {
                echo htmlspecialchars($mensagem_erro);
            }
            ?>
        </div>

        <form id="meuFormulario" action="../php/cadastros.php" method="post" onsubmit="validarFormulario(event)">
            <div class="form-grid">
                <label for="nome_completo">Nome Completo:</label>
                <input type="text" id="nome_completo" name="nome_completo" required placeholder="Digite seu nome completo">

                <label for="usuario">Nome de Usuário:</label>
                <input type="text" id="usuario" name="usuario" required placeholder="Digite seu nome de usuário">

                <label for="data_nascimento">Data de Nascimento:</label>
                <input type="date" id="data_nascimento" name="data_nascimento" required>

                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required placeholder="Digite seu Email">
                <span id="erroEmail" class="error" style="grid-column: span 2;"></span>

                <label for="cpf">CPF:</label>
                <input type="text" id="cpf" name="cpf" required placeholder="000.000.000-00" maxlength="14">

                <label for="celular">Celular:</label>
                <input type="tel" id="celular" name="celular" required placeholder="(00) 00000-0000" maxlength="15">

                <label for="cep">CEP:</label>
                <input type="text" id="cep" name="cep" required placeholder="00000-000" maxlength="9">

                <label for="numero_casa">Número:</label>
                <input type="text" id="numero_casa" name="numero_casa" required placeholder="Número da residência">

                <label for="endereco">Endereço:</label>
                <input type="text" id="endereco" name="endereco" required readonly>

                <label for="bairro">Bairro:</label>
                <input type="text" id="bairro" name="bairro" required readonly>

                <label for="senha">Senha:</label>
                <input type="password" id="senha" name="senha" required placeholder="Digite sua Senha" oninput="validarSenha()">
                <span id="erroSenha" class="error" style="grid-column: span 2;"></span>

                <label for="confirmarSenha">Confirmar Senha:</label>
                <input type="password" id="confirmarSenha" name="confirmarSenha" required placeholder="Confirme sua senha" oninput="validarConfirmarSenha()">
                <span id="erroConfirmarSenha" class="error" style="grid-column: span 2;"></span>

                <div class="form-full">
                    <button class="button" type="submit">Enviar</button>
                </div>
            </div>
        </form>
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
                <i class="fab fa-whatsapp"></i> <a href="https://wa.me/5521999999999" target="_blank">(21) 99999-9999</a> |
                <i class="fab fa-whatsapp"></i> <a href="https://wa.me/5521988888888" target="_blank">(21) 98888-8888</a>
            </p>
            <p>
                <i class="fas fa-envelope"></i> <a href="mailto:contato@vitta.com">contato@vitta.com</a>
            </p>
        </div>
    </footer>

    <script src="../js/darkmode.js"></script>
    <script src="../js/cadastrovalidar.js"></script>
    <script src="../js/fontsize.js"></script>
    <script src="../js/teste.js"></script>
</body>
</html>
