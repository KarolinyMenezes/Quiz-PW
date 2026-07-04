<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = $_POST["nome"];

    $_SESSION["nome"] = $nome;

    header("Location: quiz.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Quiz de Attack on Titan</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="login">
        <header>
            <img src="AOT_all_symbols__except_walls_-removebg-preview.png" alt="logo">
            <h1>Quiz de Attack on Titan</h1>
            <p>Teste seus conhecimentos sobre Attack on Titan!</p>
        </header>
        <section>
            <form method="POST">
                <fieldset>
                    <legend>Digite seu nome</legend>
                    <label for="nome">Nome:</label>
                    <input type="text" id="nome" name="nome" required>
                    <button type="submit">Enviar</button>
                </fieldset>
            </form>
        </section>
    </div>
</body>
</html>