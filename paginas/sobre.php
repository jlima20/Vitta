<?php
session_start();

// Verifica se o usuário está logado
$usuario_logado = isset($_SESSION['usuario']);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link rel="stylesheet" href="../css/sobre.css" />
  <link rel="stylesheet" href="../css/darkmode.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link rel="icon" href="../imagens/favicon.ico" type="image/x-icon" />
  <title>Sobre nós | Vitta</title>
</head>

<body>
  <header class="navbar">
    <a class="logo" href="../index.php">VITTA</a>
    <nav>
      <ul class="menu" id="menu">

        <?php if (!$usuario_logado): ?>
            <li><a class="link" href="login.php">Login</a></li>
            <li><a class="link" href="cadastro.php">Cadastre-se</a></li>
        <?php else: ?>
            <li><a class="link" href="../paginas/usuario.php">Perfil</a></li>
            <li><a class="link" href="../paginas/logout.php">Sair</a></li>
        <?php endif; ?>

        <li><a class="link" href="sobre.php">Sobre nós</a></li>

      </ul>
    </nav>

    <div class="acessibilidade">
      <button class="botao" id="darkModeToggle" aria-label="Alternar modo escuro">
        <svg class="icon botao-dark" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
          stroke-width="1.5" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round"
            d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75
            0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0
            3 11.25C3 16.635 7.365 21 12.75 21
            a9.753 9.753 0 0 0 9.002-5.998Z" />
        </svg>
        <svg class="icon botao-light hidden" xmlns="http://www.w3.org/2000/svg" fill="none"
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

  <main>
    <section class="sobre-nos">
      <h2>Sobre Nós</h2>
      <p>
        O <strong>Vitta</strong> nasceu com o propósito de ser um ambiente para quem busca mais saúde, bem-estar e
        qualidade de vida. Aqui, reunimos conteúdos confiáveis, práticos e inspiradores para ajudar você a cuidar do
        corpo e da mente.
      </p>
      <p>
        Nosso objetivo é oferecer apoio e informação acessível para promover não apenas a saúde física, mas também o
        bem-estar mental. Acreditamos que equilíbrio e autocuidado são essenciais para uma vida plena — e estamos aqui
        para caminhar com você nessa jornada.
      </p>
      <p>
        O projeto foi criado por <strong>João Lima</strong> e <strong>Leonardo Queiroz</strong>, dois estudantes de
        tecnologia que compartilham a paixão por inovação e impacto social. Movidos pelo desejo de fazer a diferença,
        decidiram unir seus conhecimentos com o propósito de criar um espaço digital que apoie o cuidado integral das
        pessoas.
      </p>
      <p>
        João e Leonardo acreditam que a tecnologia deve servir às pessoas, e que com empatia e boas ideias é possível
        construir soluções simples, acessíveis e realmente úteis para o dia a dia. O Vitta é o reflexo dessa visão: um
        ambiente que valoriza o conhecimento, o bem-estar e o ser humano.
      </p>
      <p><em>Seja bem-vindo(a) ao Vitta!</em></p>
    </section>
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
        <i class="fab fa-whatsapp"></i>
        <a href="https://wa.me/5521999999999" target="_blank">(21) 99999-9999</a> |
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
  <script src="../js/btsair.js"></script>
</body>
</html>
