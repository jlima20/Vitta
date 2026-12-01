<?php
session_start();
include("php/conexao.php");
$usuarioLogado = $_SESSION['usuario'] ?? null;
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Vitta</title>

  <link rel="stylesheet" href="css/style.css" />
  <link rel="stylesheet" href="css/darkmode.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link rel="icon" href="imagens/favicon.ico" type="image/x-icon" />

  <?php if ($usuarioLogado): ?>
  <style>
    .dica-diaria { margin-top: 30px; background: #f0f8f5; border: 1px solid #2a9d8f; }
.dica-diaria h3 { color: #2a9d8f; }
    .container {
      max-width: 1000px;
      margin: 40px auto;
      padding: 20px;
    }

    .welcome-card {
      background: #ffffff;
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0px 4px 12px rgba(0,0,0,0.1);
      text-align: center;
      margin-bottom: 40px;
    }

    .welcome-card h1 {
      font-size: 26px;
      margin-bottom: 15px;
      color: #2a9d8f;
    }

    .welcome-card p {
      font-size: 16px;
      line-height: 1.6;
      color: #333;
    }

    .cards-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
    }

    .card {
      background: #ffffff;
      padding: 25px;
      border-radius: 12px;
      text-align: center;
      box-shadow: 0px 4px 8px rgba(0,0,0,0.08);
      transition: transform 0.2s;
    }

    .card:hover {
      transform: scale(1.03);
    }

    .card h3 {
      color: #264653;
      margin-top: 10px;
    }

    .card p {
      font-size: 14px;
      color: #555;
    }

    .card a {
      display: inline-block;
      margin-top: 10px;
      text-decoration: none;
      color: white;
      background: #2a9d8f;
      padding: 10px 18px;
      border-radius: 8px;
      transition: background 0.3s;
    }

    .card a:hover {
      background: #21867a;
    }

    body.dark-mode {
      background: #1B4332;
      color: #f0f0f0;
    }

    body.dark-mode .welcome-card {
      background: #1B4332;
      color: #eaeaea;
      box-shadow: 0px 4px 12px rgba(0,0,0,0.6);
    }

    body.dark-mode .welcome-card h1 {
      color: #2ecc71;
    }

    body.dark-mode .welcome-card p {
      color: #fff;
    }

    body.dark-mode .card {
      background: #1B4332;
      color: #eaeaea;
      box-shadow: 0px 4px 8px rgba(0,0,0,0.6);
    }

    body.dark-mode .card h3 {
      color: #f0f0f0;
    }

    body.dark-mode .card p {
      color: #fff;
    }

    body.dark-mode .card a {
      background: #27ae60;
      color: #fff;
    }

    body.dark-mode .card a:hover {
      background: #1e8c4f;
    }
  </style>
  <?php endif; ?>
</head>

<body>
<header class="navbar">
  <a class="logo" href="index.php">VITTA</a>
  <nav>
    <ul class="menu">
      <?php if (!$usuarioLogado): ?>
        <li><a class="link" href="paginas/login.php">Login</a></li>
        <li><a class="link" href="paginas/cadastro.php">Cadastre-se</a></li>
      <?php endif; ?>
      <li><a class="link" href="paginas/sobre.php">Sobre nós</a></li>
      <?php if ($usuarioLogado): ?>
        <li><a class="link" href="paginas/usuario.php">Perfil</a></li>
        <li><a class="link" href="paginas/logout.php">Sair</a></li>
      <?php endif; ?>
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

<main>
<?php if (!$usuarioLogado): ?>
  <section class="bem-vindo">
    <h1>BEM VINDO!</h1>
  </section>

  <section class="intro">
    <p>
      O Vitta foi criado para oferecer informações confiáveis e acessíveis sobre saúde e bem-estar.
      Aqui, você vai encontrar conteúdos que ajudam a entender melhor o corpo, prevenir doenças, adotar
      hábitos saudáveis e cuidar da mente com mais consciência. Nosso objetivo é ser um ponto de apoio
      simples, útil e direto para quem busca viver melhor.
    </p>
    <h2>A importância da saúde</h2>
  </section>

  <section class="textolado">
    <p>
      A saúde é a base de tudo. Quando estamos bem, temos mais energia, disposição e clareza para enfrentar os
      desafios do dia a dia.
      Mas cuidar da saúde não significa apenas tratar doenças quando elas aparecem — é sobre prevenir, manter bons
      hábitos e conhecer o próprio corpo.
      Ter uma alimentação equilibrada, praticar exercícios físicos regularmente, dormir bem e cuidar da mente são
      pilares fundamentais para uma vida com mais qualidade.
      Pequenas atitudes, como beber mais água, evitar o estresse excessivo e manter uma rotina saudável, fazem toda a
      diferença a longo prazo.
    </p>

    <div class="fotos">
      <img src="imagens/foto1.png" width="500" height="350" alt="Pessoa segurando um pote com frutas" />
    </div>

    <p>
      Além disso, saúde não é só o que acontece no corpo — também envolve o lado emocional e mental.
      Saber lidar com sentimentos, respeitar seus limites e buscar apoio quando necessário também faz parte do cuidado
      completo com o bem-estar.
      O conhecimento é uma ferramenta poderosa quando o assunto é saúde. Quanto mais aprendemos sobre como o nosso
      corpo funciona e o que ele precisa,
      mais podemos agir com consciência e responsabilidade. Neste projeto, queremos incentivar esse cuidado diário.
      Acreditamos que, com informação acessível e atitude, todo mundo pode dar passos importantes em direção a uma
      vida melhor.
    </p>
  </section>

  <section>
    <h3>O que você vai encontrar por aqui:</h3>
    <ul class="lista">
      <li>Hábitos saudáveis e qualidade de vida</li>
      <li>Informações sobre alimentação equilibrada</li>
      <li>Dicas para saúde mental e bem-estar emocional</li>
      <li>Prevenção de doenças comuns</li>
      <li>Exercícios físicos e autocuidado</li>
    </ul>
  </section>
<?php else: ?>
  <section class="bem-vindo">
    <h1>Olá, <?= htmlspecialchars($usuarioLogado['usuario'] ?? 'usuário') ?>!</h1>
  </section>

  <section class="intro">
    <div class="container">
      <div class="welcome-card">
        <h1>Bem-vindo ao VITTA!</h1>
        <p>
          Cuidar da saúde física e mental é essencial para viver bem e com qualidade. 
          Quando o corpo está saudável, temos mais energia e disposição para as tarefas diárias. 
          A saúde mental equilibrada nos ajuda a lidar com o estresse, as emoções e os desafios da vida. 
          Juntas, essas dimensões garantem bem-estar, produtividade e felicidade. 
          Por isso, investir em hábitos que cuidem do corpo e da mente é fundamental para uma vida plena e equilibrada. 
          Aqui no VITTA você encontra informações para ter uma vida mais leve e saudável.
        </p>
      </div>

      <div class="cards-grid">
        <div class="card">
          <h3>🎯 Meus Objetivos</h3>
          <p>Defina seus objetivos, acompanhe suas metas de vida saudável e mantenha o foco.</p>
          <a href="paginas/dados.php">Meus Objetivos</a>
        </div>

        <div class="card">
          <h3>👤 Meu Perfil</h3>
          <p>Veja seus dados e mantenha suas informações atualizadas.</p>
          <a href="paginas/usuario.php">Ir para Perfil</a>
        </div>

        <div class="dica-diaria card">
    <h3>💡 Dica do Dia</h3>
    <?php
    // Puxa dica aleatória do banco
    $sql_dica = "SELECT texto FROM dicas_saude ORDER BY RAND() LIMIT 1";
    $result_dica = $conexao->query($sql_dica);  
    $dica = $result_dica->fetch_assoc()['texto'] ?? 'Mantenha hábitos saudáveis todos os dias!';
    ?>
    <p><?= htmlspecialchars($dica) ?></p>
</div>
      </div>
    </div>
  </section>
<?php endif; ?>
</main>

<footer class="rodape">
  <p>&copy; 2025 Vitta. Todos os direitos reservados.</p>

  <div class="redes-sociais">
    <a href="https://www.instagram.com/vitta.saude" target="_blank" rel="noopener noreferrer">
      <i class="fab fa-instagram"></i> @vitta.saude
    </a>
    <a href="https://www.instagram.com/vitta.bemestar" target="_blank" rel="noopener noreferrer">
      <i class="fab fa-instagram"></i> @vitta.bemestar
    </a>
  </div>

  <div class="contato">
    <p>
      <i class="fab fa-whatsapp"></i> <a href="https://wa.me/5521999999999" target="_blank" rel="noopener noreferrer">(21) 99999-9999</a> |
      <i class="fab fa-whatsapp"></i> <a href="https://wa.me/5521988888888" target="_blank" rel="noopener noreferrer">(21) 98888-8888</a>
    </p>
    <p>
      <i class="fas fa-envelope"></i> <a href="mailto:contato@vitta.com">contato@vitta.com</a>
    </p>
  </div>
</footer>

<script src="js/darkmode.js"></script>
<script src="js/fontsize.js"></script>
</body>
</html>