<?php
session_start();
include(__DIR__ . "/conexao.php");

if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

$id_user = $_SESSION["usuario"]["id_cadastro"];

$sql = "SELECT * FROM objetivos WHERE id_cadastro = ? LIMIT 1";
$stmt = $conexao->prepare($sql);
$stmt->bind_param("i", $id_user);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows == 0) {
    echo "<p>Nenhum dado encontrado. Preencha seus objetivos primeiro.</p>";
    exit();
}

$dados = $resultado->fetch_assoc();

$peso = floatval($dados['peso']);
$altura = floatval($dados['altura']);
$altura_m = $altura / 100;
$imc = ($altura_m > 0) ? $peso / ($altura_m * $altura_m) : 0;
$imc = number_format($imc, 2);

if ($imc < 18.5) $classificacao = "Abaixo do peso";
else if ($imc < 24.9) $classificacao = "Peso normal";
else if ($imc < 29.9) $classificacao = "Sobrepeso";
else $classificacao = "Obesidade";

if ($dados["genero"] === "masculino") {
    $tmb = 88.36 + (13.4 * $peso) + (4.8 * $altura) - (5.7 * $dados["idade"]);
} else {
    $tmb = 447.6 + (9.2 * $peso) + (3.1 * $altura) - (4.3 * $dados["idade"]);
}

$atividade = strtolower($dados["atividade"]);
$fatores = [
    "sedentario" => 1.2,
    "leve" => 1.375,
    "moderado" => 1.55,
    "intenso" => 1.725
];
$fator = $fatores[$atividade] ?? 1.2;
$tdee = $tmb * $fator;

$tmb = number_format($tmb, 2);
$tdee = number_format($tdee, 2);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Relatório do Usuário</title>

<style>
body {
    font-family: "Poppins", sans-serif;
    background-color: #E6F4EA;
    padding: 20px;
}
.relatorio {
    max-width: 800px;
    margin: auto;
    padding: 30px;
    background: white;
    border-radius: 10px;
    line-height: 1.6;
    box-shadow: 0 0 15px rgba(0,0,0,0.1);
}
h1, h2 {
    text-align: center;
    color: #2a9d8F;
    margin-bottom: 20px;
}
.secao {
    margin-bottom: 20px;
    border: 1px solid #ddd;
    padding: 15px;
    border-radius: 8px;
    background-color: #f9f9f9;
}
.secao h3 {
    margin-top: 0;
    color: #333;
}

.btn-container {
    text-align: center;
    margin-top: 20px;
}
.btn-pdf {
    display: inline-block;
    padding: 8px 20px;
    font-size: 16px;
    width: auto;
    background: #1b4332;
    color: white;
    border-radius: 6px;
    text-decoration: none;
    cursor: pointer;
    margin: 5px;
}
.btn-pdf:hover {
    background: #087c12ff;
}
</style>
</head>
<body>

<main class="relatorio" id="relatorio">
    <h1>Relatório Completo</h1>
    <h2><?= $_SESSION['usuario']['usuario'] ?></h2>

    <div class="secao">
        <h3>Dados Pessoais</h3>
        <p><strong>Idade:</strong> <?= $dados["idade"] ?> anos</p>
        <p><strong>Gênero:</strong> <?= ucfirst($dados["genero"]) ?></p>
        <p><strong>Peso:</strong> <?= $dados["peso"] ?> kg</p>
        <p><strong>Altura:</strong> <?= $dados["altura"] ?> cm</p>
        <p><strong>Frequência de exercícios:</strong> <?= ucfirst($dados["atividade"]) ?></p>
    </div>

    <div class="secao">
        <h3>Objetivo</h3>
        <p><strong>Objetivo Principal:</strong> <?= ucfirst($dados["objetivo"]) ?></p>
        <p><strong>Descrição:</strong><br> <?= nl2br($dados["descricao"]) ?></p>
        <p><strong>Problemas de Saúde:</strong><br> <?= nl2br($dados["saude"]) ?></p>
    </div>

    <div class="secao">
        <h3>Resultados Corporais</h3>
        <p><strong>IMC:</strong> <?= $imc ?> (<?= $classificacao ?>)</p>
        <p><strong>TMB (Gasto energético basal):</strong> <?= $tmb ?> kcal/dia</p>
        <p><strong>TDEE (Gasto total diário):</strong> <?= $tdee ?> kcal/dia</p>
    </div>

    <div class="btn-container">
        <a class="btn-pdf" href="gerar_pdf.php" target="_blank">Gerar PDF</a>
        <a class="btn-pdf" href="../index.php">Voltar</a>
    </div>
</main>


<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script>
const { jsPDF } = window.jspdf;
document.querySelector('.btn-pdf[href="gerar_pdf.php"]').addEventListener('click', function(e){
    e.preventDefault();
    const relatorio = document.getElementById("relatorio");
    html2canvas(relatorio, { scale: 2 }).then((canvas) => {
        const imgData = canvas.toDataURL('image/png');
        const pdf = new jsPDF('p', 'pt', 'a4');
        const pageWidth = pdf.internal.pageSize.getWidth();
        const pageHeight = pdf.internal.pageSize.getHeight();
        const imgProps = pdf.getImageProperties(imgData);
        const pdfWidth = pageWidth - 40;
        const pdfHeight = (imgProps.height * pdfWidth) / imgProps.width;
        let position = 20;
        let heightLeft = pdfHeight;
        while (heightLeft > 0) {
            pdf.addImage(imgData, 'PNG', 20, position, pdfWidth, pdfHeight);
            heightLeft -= pageHeight - 40;
            if (heightLeft > 0) { pdf.addPage(); position = 20; }
        }
        pdf.save('relatorio_usuario.pdf');
    });
});
</script>

</body>
</html>
