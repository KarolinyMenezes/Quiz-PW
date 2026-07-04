<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

if (!isset($_SESSION["nome"])) {
    header("Location: index.php");
    exit();
}
$nome = $_SESSION["nome"];
$pontos = 0;
$gabarito = [
1 => "C",
2 => "B",
3 => "D",
4 => "C",
5 => "B",
6 => "A",
7 => "A",
8 => "C",
9 => "B",
10 => "C",
11 => "B",
12 => "C",
13 => "C",
14 => "C",
15 => "B",
16 => "D",
17 => "A",
18 => "C",
19 => "D",
20 => "B",
21 => "A",
22 => "D",
23 => "A",
24 => "C",
25 => "B"
];
$pontos = 0;
foreach ($gabarito as $numero => $resposta) {
    if (
        isset($_POST["pergunta".$numero]) &&
        $_POST["pergunta".$numero] == $resposta
    ) {
        $pontos++;
    }
}

$arquivo = "ranking.json";
$ranking = json_decode(file_get_contents($arquivo), true);
$ranking[] = [
    "nome" => $nome,
    "pontos" => $pontos
];
usort($ranking, function($a, $b){
    return $b["pontos"] - $a["pontos"];
});
file_put_contents(
    $arquivo,
    json_encode($ranking, JSON_PRETTY_PRINT)
);
if ($pontos == 25) { $mensagem = "Você acertou 25 de 25 perguntas! Parabéns $nome!"; }
elseif ($pontos >= 20) { $mensagem = "Você acertou $pontos de 25 perguntas. Muito bem $nome!"; }
elseif ($pontos >= 10) { $mensagem = "Você acertou $pontos de 25 perguntas. Bom trabalho $nome!"; }
elseif ($pontos > 0) { $mensagem = "Você acertou $pontos de 25 perguntas. Boa sorte na próxima!"; }
else { $mensagem = "Você não acertou nenhuma das 25 perguntas. Boa sorte na próxima!"; }
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Quiz</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="result">
    <img src="AOT_all_symbols__except_walls_-removebg-preview.png" alt="logo">
    <h1>Resultado do Quiz</h1>
    <p><strong><?php echo $mensagem; ?></strong></p>

    <hr>
    <h2>Ranking</h2>
    <ol>
        <?php
        foreach ($ranking as $jogador) { echo "<li>{$jogador["nome"]} - {$jogador["pontos"]} pontos</li>"; }
        ?>
    </ol>
    <div class="voltar">
        <footer>
            <p>&copy Quiz de attack on titan - Desenvolvido por Karoliny M.</p>
            <p>Para fazer o quiz novamente. <a href="index.php" target="_blank">Clique aqui</a></p>
        </footer>
    </div>
</div>
</body>
</html>