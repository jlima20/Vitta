<?php 
session_start();

$mensagemExcluido = '';
if (isset($_SESSION['mensagem_excluido'])) {
    $mensagemExcluido = $_SESSION['mensagem_excluido'];
    unset($_SESSION['mensagem_excluido']); 
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="stylesheet" href="../css/login.css" />
  <link rel="stylesheet" href="../css/darkmode.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link rel="icon" href="../imagens/favicon.ico" type="image/x-icon" />
  <title>Login | Vitta</title>
  <style>
    .toast {
        position: fixed;
        top: 20px;
        left: 50%;
        transform: translateX(-50%) translateY(-20px);
        background-color: #4BB543; 
        color: white;
        padding: 12px 20px;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.2);
        z-index: 9999;
        opacity: 0;
        transition: all 0.5s ease;
        max-width: 90%;
        text-align: center;
        font-weight: 500;
        font-size: 16px;
    }

    .toast.show {
        opacity: 1;
        transform: translateX(-50%) translateY(0);
    }
  </style>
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
          <path stroke-linecap="round" stroke-linejoin="round"
            d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75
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

  <main style="text-align: center;">
    <h1>Login</h1><br>

    <?php if ($mensagemExcluido): ?>
      <div id="toast" class="toast">
          <?= htmlspecialchars($mensagemExcluido) ?>
      </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['erro_login'])): ?>
      <div id="mensagem" style="color:red; margin-bottom:15px;">
        <?= $_SESSION['erro_login']; ?>
      </div>
      <?php unset($_SESSION['erro_login']); ?>
    <?php endif; ?>

    <form id="formLogin" method="POST" action="../php/logins.php">
      <label for="usuario">Nome de Usuário ou E-mail:</label><br>
      <input type="text" id="usuario" name="usuario" required placeholder="Digite seu nome de usuário ou e-mail">
      <span id="erroLogin" class="error"></span>

      <label for="senha">Senha:</label><br>
      <input type="password" id="senha" name="senha" required placeholder="Digite sua senha">
      <span id="erroSenha" class="error"></span><br><br>

      <button class="button" type="submit">Enviar</button>
    </form>
  </main>

  <footer class="rodape">
    <p>&copy; 2025 Vitta. Todos os direitos reservados.</p>
    <div class="redes-sociais">
      <a href="https://www.instagram.com/vitta.saude" target="_blank"><i class="fab fa-instagram"></i> @vitta.saude</a>
      <a href="https://www.instagram.com/vitta.bemestar" target="_blank"><i class="fab fa-instagram"></i> @vitta.bemestar</a>
    </div>
    <div class="contato">
      <p>
        <i class="fab fa-whatsapp"></i>
        <a href="https://wa.me/5521999999999" target="_blank">(21) 99999-9999</a> |
        <i class="fab fa-whatsapp"></i>
        <a href="https://wa.me/5521988888888" target="_blank">(21) 98888-8888</a>
      </p>
      <p>
        <i class="fas fa-envelope"></i>
        <a href="mailto:contato@vitta.com">contato@vitta.com</a>
      </p>
    </div>
  </footer>

  <script src="../js/darkmode.js"></script>
  <script src="../js/fontsize.js"></script>
  <script>
    window.addEventListener('DOMContentLoaded', () => {
        const toast = document.getElementById('toast');
        if (toast) {
            toast.classList.add('show');
            setTimeout(() => {
                toast.classList.remove('show');
                toast.remove(); 
            }, 4000); 
        }
    });
  </script>
</body>
</html>
