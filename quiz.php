<?php
session_start();

if (!isset($_SESSION["nome"])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz de Attack on Titan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="quiz">
        <img src="file_00000000fd64720ebf65134a37a916bf.png" alt="banner"> 
        <h1>Quiz de Attack on Titan</h1>
        <p>Olá, <?php echo $_SESSION["nome"]; ?>! Boa sorte no quiz.</p>
        <form action="result.php" method="POST">
            <section>
                <div class="pergunta">
                    <h2><span class="perguntas">Pergunta 1:</span><span class="texto-pergunta"> Qual muralha foi destruída no primeiro episódio?</span></h2>
                        <input type="radio" value="A" id="p1a" name="pergunta1"> 
                        <label for="p1a">A) Sina</label><br>
                        <input type="radio" value="B" id="p1b" name="pergunta1"> 
                        <label for="p1b">B) Rose</label><br>
                        <input type="radio" value="C" id="p1c" name="pergunta1"> 
                        <label for="p1c">C) Maria</label><br>
                        <input type="radio" value="D" id="p1d" name="pergunta1"> 
                        <label for="p1d">D) Paradis</label><br>
                </div>

                <div class="pergunta">
                    <h2><span class="perguntas">Pergunta 2:</span> Quem é conhecido como o soldado mais forte da humanidade?</span></h2>
                        <input type="radio" value="A" id="p2a" name="pergunta2"> 
                        <label for="p2a">A) Erwin Smith</label><br>
                        <input type="radio" value="B" id="p2b" name="pergunta2"> 
                        <label for="p2b">B) Levi Ackerman</label><br>
                        <input type="radio" value="C" id="p2c" name="pergunta2"> 
                        <label for="p2c">C) Hange Zoe</label><br>
                        <input type="radio" value="D" id="p2d" name="pergunta2"> 
                        <label for="p2d">D) Kenny Ackerman</label><br>
                </div>

                <div class="pergunta">
                    <h2><span class="perguntas">Pergunta 3:</span> Quem são o Titã Colossal e o Titã Blindado?</span></h2>
                        <input type="radio" value="A" id="p3a" name="pergunta3"> 
                        <label for="p3a">A) Zeke e Pieck</label><br>
                        <input type="radio" value="B" id="p3b" name="pergunta3"> 
                        <label for="p3b">B) Falco e Porco</label><br>
                        <input type="radio" value="C" id="p3c" name="pergunta3"> 
                        <label for="p3c">C) Annie e Marcel</label><br>
                        <input type="radio" value="D" id="p3d" name="pergunta3"> 
                        <label for="p3d">D) Reiner e Bertholdt</label><br>
                </div>

                <div class="pergunta">
                    <h2><span class="perguntas">Pergunta 4:</span> O que existe além das muralhas?</span></h2>
                        <input type="radio" value="A" id="p4a" name="pergunta4"> 
                        <label for="p4a">A) Apenas Titãs.</label><br>
                        <input type="radio" value="B" id="p4b" name="pergunta4"> 
                        <label for="p4b">B) Outra ilha.</label><br>
                        <input type="radio" value="C" id="p4c" name="pergunta4"> 
                        <label for="p4c">C) Outros continentes e pessoas.</label><br>
                        <input type="radio" value="D" id="p4d" name="pergunta4"> 
                        <label for="p4d">D) Um deserto.</label><br>
                </div>

                <div class="pergunta">
                    <h2><span class="perguntas">Pergunta 5:</span> Qual desses personagens nunca pertenceu à Polícia Militar?</span></h2>
                        <input type="radio" value="A" id="p5a" name="pergunta5">
                        <label for="p5a">A) Hitch Dreyse.</label><br>
                        <input type="radio" value="B" id="p5b" name="pergunta5">
                        <label for="p5b">B) Jean Kirstein.</label><br>
                        <input type="radio" value="C" id="p5c" name="pergunta5">
                        <label for="p5c">C) Annie Leonhart.</label><br>
                        <input type="radio" value="D" id="p5d" name="pergunta5">
                        <label for="p5d">D) Marlowe Freudenberg.</label><br>
                </div>

                <div class="pergunta">
                    <h2><span class="perguntas">Pergunta 6:</span> Como surgiu a Era dos Titãs?</span></h2>
                        <input type="radio" value="A" id="p6a" name="pergunta6">
                        <label for="p6a">A) Ymir Fritz entrou em contato com a Fonte de Toda a Matéria Orgânica.</label><br>
                        <input type="radio" value="B" id="p6b" name="pergunta6">
                        <label for="p6b">B) Um cientista criou os Titãs por meio de experimentoscom humanos.</label><br>
                        <input type="radio" value="C" id="p6c" name="pergunta6">
                        <label for="p6c">C) Marley criou os Titãs.</label><br>
                        <input type="radio" value="D" id="p6d" name="pergunta6">
                        <label for="p6d">D) O rei Fritz criou os Titãs.</label><br>
                </div>

                <div class="pergunta">
                    <h2><span class="perguntas">Pergunta 7:</span> Quem construiu as três muralhas?</span></h2>
                        <input type="radio" value="A" id="p7a" name="pergunta7">
                        <label for="p7a">A) O rei Fritz usando milhares de Titãs Colossais.</label><br>
                        <input type="radio" value="B" id="p7b" name="pergunta7">
                        <label for="p7b">B)  Tropa de Exploração.</label><br>
                        <input type="radio" value="C" id="p7c" name="pergunta7">
                        <label for="p7c">C) Marley.</label><br>
                        <input type="radio" value="D" id="p7d" name="pergunta7">
                        <label for="p7d">D) Ymir Fritz.</label><br>
                </div>

                <div class="pergunta">
                    <h2><span class="perguntas">Pergunta 8:</span> Qual era a cidade natal de Eren, Armin e Mikasa?</span></h2>
                        <input type="radio" value="A" id="p8a" name="pergunta8">
                        <label for="p8a">A) Distrito de Holst.</label><br>
                        <input type="radio" value="B" id="p8b" name="pergunta8">
                        <label for="p8b">B) Distrito de Trost.</label><br>
                        <input type="radio" value="C" id="p8c" name="pergunta8">
                        <label for="p8c">C) Distrito de Shinganshina.</label><br>
                        <input type="radio" value="D" id="p8d" name="pergunta8">
                        <label for="p8d">D) Distrito de Stohess.</label><br>
                </div>

                <div class="pergunta">
                    <h2><span class="perguntas">Pergunta 9:</span> Qual era a missão dos guerreiros de Marley ao entrar em Paradis?</span></h2>
                        <input type="radio" value="A" id="p9a" name="pergunta9">
                        <label for="p9a">A) Matar todos os habitantes.</label><br>
                        <input type="radio" value="B" id="p9b" name="pergunta9">
                        <label for="p9b">B) Recuperar o Titã Fundador.</label><br>
                        <input type="radio" value="C" id="p9c" name="pergunta9">
                        <label for="p9c">C) Destruir apenas a Muralha Maria.</label><br>
                        <input type="radio" value="D" id="p9d" name="pergunta9">
                        <label for="p9d">D) Encontrar Ymir Fritz.</label><br>
                </div>

                <div class="pergunta">
                    <h2><span class="perguntas">Pergunta 10:</span> Quem matou a mãe de Eren?</span></h2>
                        <input type="radio" value="A" id="p10a" name="pergunta10">
                        <label for="p10a">A) O Titã Colossal.</label><br>
                        <input type="radio" value="B" id="p10b" name="pergunta10">
                        <label for="p10b">B) O Titã Blindado.</label><br>
                        <input type="radio" value="C" id="p10c" name="pergunta10">
                        <label for="p10c">C) O próprio Eren.</label><br>
                        <input type="radio" value="D" id="p10d" name="pergunta10">
                        <label for="p10d">D) O Titã Bestial.</label><br>
                </div>

                <div class="pergunta">
                    <h2><span class="perguntas">Pergunta 11:</span> Qual era o verdadeiro objetivo de Grisha Yeager ao entrar nas muralhas?</span></h2>
                        <input type="radio" value="A" id="p11a" name="pergunta11">
                        <label for="p11a">A) Se tornar comandante da Tropa de Exploração.</label><br>
                        <input type="radio" value="B" id="p11b" name="pergunta11">
                        <label for="p11b">B) Encontrar a família Reiss e recuperar o Titã Fundador.</label><br>
                        <input type="radio" value="C" id="p11c" name="pergunta11">
                        <label for="p11c">C) Derrotar o Titã Colossal.</label><br>
                        <input type="radio" value="D" id="p11d" name="pergunta11">
                        <label for="p11d">D) Encontrar Zeke.</label><br>
                </div>

                <div class="pergunta">
                    <h2><span class="perguntas">Pergunta 12:</span> Quem era o "Coruja"?</span></h2>
                        <input type="radio" value="A" id="p12a" name="pergunta12">
                        <label for="p12a">A) Xavier.</label><br>
                        <input type="radio" value="B" id="p12b" name="pergunta12">
                        <label for="p12b">B) Theo Magath.</label><br>
                        <input type="radio" value="C" id="p12c" name="pergunta12">
                        <label for="p12c">C) Eren Kruger.</label><br>
                        <input type="radio" value="D" id="p12d" name="pergunta12">
                        <label for="p12d">D) Tom Ksaver.</label><br>
                </div>

                <div class="pergunta">
                    <h2><span class="perguntas">Pergunta 13:</span> Qual é a origem da força da linhagem Ackerman?</span></h2>
                        <input type="radio" value="A" id="p13a" name="pergunta13">
                        <label for="p13a">A) Eles possuem sangue real da família Fritz.</label><br>
                        <input type="radio" value="B" id="p13b" name="pergunta13">
                        <label for="p13b">B) São descendentes de Ymir Fritz, por isso possuem poderes sobre-humanos.</label><br>
                        <input type="radio" value="C" id="p13c" name="pergunta13">
                        <label for="p13c">C) São resultado de experimentos do Império Eldiano.</label><br>
                        <input type="radio" value="D" id="p13d" name="pergunta13">
                        <label for="p13d">D) Nasceram com o poder do Titã de Ataque.</label><br>
                </div>

                <div class="pergunta">
                    <h2><span class="perguntas">Pergunta 14:</span> Como Eren conseguiu ativar o poder do Titã Fundador pela primeira vez?</span></h2>
                        <input type="radio" value="A" id="p14a" name="pergunta14">
                        <label for="p14a">A) Ao tocar em Zeke.</label><br>
                        <input type="radio" value="B" id="p14b" name="pergunta14">
                        <label for="p14b">B) Ao tocar em Historia.</label><br>
                        <input type="radio" value="C" id="p14c" name="pergunta14">
                        <label for="p14c">C) Ao tocar o Titã de Dina Fritz.</label><br>
                        <input type="radio" value="D" id="p14d" name="pergunta14">
                        <label for="p14d">D) Ao comer outro Titã.</label><br>
                </div>

                <div class="pergunta">
                    <h2><span class="perguntas">Pergunta 15:</span> Qual era o nome do grupo secreto que restaurava Eldia em Marley?</span></h2>
                        <input type="radio" value="A" id="p15a" name="pergunta15">
                        <label for="p15a">A) Jaegeristas.</label><br>
                        <input type="radio" value="B" id="p15b" name="pergunta15">
                        <label for="p15b">B) Restauracionistas de Eldia.</label><br>
                        <input type="radio" value="C" id="p15c" name="pergunta15">
                        <label for="p15c">C) Legião de Marley.</label><br>
                        <input type="radio" value="D" id="p15d" name="pergunta15">
                        <label for="p15d">D) Guerreiros de Liberio.</label><br>
                </div>

                <div class="pergunta">
                    <h2><span class="perguntas">Pergunta 16:</span> Quem eram os Jaegeristas?</span></h2>
                        <input type="radio" value="A" id="p16a" name="pergunta16">
                        <label for="p16a">A) Soldados de Marley.</label><br>
                        <input type="radio" value="B" id="p16b" name="pergunta16">
                        <label for="p16b">B) Os antigos Restauracionistas.</label><br>
                        <input type="radio" value="C" id="p16c" name="pergunta16">
                        <label for="p16c">C) Um grupo liderado por Levi.</label><br>
                        <input type="radio" value="D" id="p16d" name="pergunta16">
                        <label for="p16d">D) Um grupo que apoiava Eren.</label><br>
                </div>

                <div class="pergunta">
                    <h2><span class="perguntas">Pergunta 17:</span> Qual era o plano de Zeke Yeager?</span></h2>
                        <input type="radio" value="A" id="p17a" name="pergunta17">
                        <label for="p17a">A) Fazer a eutanásia dos eldianos.</label><br>
                        <input type="radio" value="B" id="p17b" name="pergunta17">
                        <label for="p17b">B) Dominar o mundo.</label><br>
                        <input type="radio" value="C" id="p17c" name="pergunta17">
                        <label for="p17c">C) Destruir Marley.</label><br>
                        <input type="radio" value="D" id="p17d" name="pergunta17">
                        <label for="p17d">D) Usar metade do Estrondo.</label><br>
                </div>

                <div class="pergunta">
                    <h2><span class="perguntas">Pergunta 18:</span> Quem convenceu Grisha a matar a família Reiss?</span></h2>
                        <input type="radio" value="A" id="p18a" name="pergunta18">
                        <label for="p18a">A) Ymir Fritz.</label><br>
                        <input type="radio" value="B" id="p18b" name="pergunta18">
                        <label for="p18b">B) Zeke.</label><br>
                        <input type="radio" value="C" id="p18c" name="pergunta18">
                        <label for="p18c">C) O Eren.</label><br>
                        <input type="radio" value="D" id="p18d" name="pergunta18">
                        <label for="p18d">D) Frieda Reiss.</label><br>
                </div>

                <div class="pergunta">
                    <h2><span class="perguntas">Pergunta 19:</span> Qual destes personagens NÃO possui sangue real?</span></h2>
                        <input type="radio" value="A" id="p19a" name="pergunta19">
                        <label for="p19a">A) Historia Reiss.</label><br>
                        <input type="radio" value="B" id="p19b" name="pergunta19">
                        <label for="p19b">B) Zeke Yeager.</label><br>
                        <input type="radio" value="C" id="p19c" name="pergunta19">
                        <label for="p19c">C) Dina Fritz.</label><br>
                        <input type="radio" value="D" id="p19d" name="pergunta19">
                        <label for="p19d">D) Eren Yeager.</label><br>
                </div>

                <div class="pergunta">
                    <h2><span class="perguntas">Pergunta 20:</span> O que era o Estrondo (Rumbling)?</span></h2>
                        <input type="radio" value="A" id="p20a" name="pergunta20">
                        <label for="p20a">A) Uma arma criada por Marley.</label><br>
                        <input type="radio" value="B" id="p20b" name="pergunta20">
                        <label for="p20b">B) A libertação dos Titãs Colossais presos nas muralhas.</label><br>
                        <input type="radio" value="C" id="p20c" name="pergunta20">
                        <label for="p20c">C) Uma explosão causada pelo Titã Colossal.</label><br>
                        <input type="radio" value="D" id="p20d" name="pergunta20">
                        <label for="p20d">D) O despertar do Titã Bestial.</label><br>
                </div>

                <div class="pergunta">
                    <h2><span class="perguntas">Pergunta 21:</span> Por que Mikasa tinha dores de cabeça durante a história?</span></h2>
                        <input type="radio" value="A" id="p21a" name="pergunta21">
                        <label for="p21a">A) Porque Ymir observava Mikasa através dos Caminhos.</label><br>
                        <input type="radio" value="B" id="p21b" name="pergunta21">
                        <label for="p21b">B) Por causa do poder Ackerman.</label><br>
                        <input type="radio" value="C" id="p21c" name="pergunta21">
                        <label for="p21c">C) Porque ela tinha sangue real.</label><br>
                        <input type="radio" value="D" id="p21d" name="pergunta21">
                        <label for="p21d">D) Porque herdou um Titã.</label><br>
                </div>

                <div class="pergunta">
                    <h2><span class="perguntas">Pergunta 22:</span> O que aconteceu com Ymir Fritz durante cerca de 2.000 anos?</span></h2>
                        <input type="radio" value="A" id="p22a" name="pergunta22">
                        <label for="p22a">A) Governou Marley.</label><br>
                        <input type="radio" value="B" id="p22b" name="pergunta22">
                        <label for="p22b">B) Foi congelada pelo poder de endurecimento dos titãs.</label><br>
                        <input type="radio" value="C" id="p22c" name="pergunta22">
                        <label for="p22c">C) Viveu escondida na ilha de Paradis.</label><br>
                        <input type="radio" value="D" id="p22d" name="pergunta22">
                        <label for="p22d">D) Ficou presa nos Caminhos criando Titãs.</label><br>
                </div>

                <div class="pergunta">
                    <h2><span class="perguntas">Pergunta 23:</span> O que aconteceu com os poderes dos Titãs após a morte de Eren?</span></h2>
                        <input type="radio" value="A" id="p23a" name="pergunta23">
                        <label for="p23a">A) Todos desapareceram.</label><br>
                        <input type="radio" value="B" id="p23b" name="pergunta23">
                        <label for="p23b">B) Apenas o Titã Fundador desapareceu.</label><br>
                        <input type="radio" value="C" id="p23c" name="pergunta23">
                        <label for="p23c">C) Apenas Marley perdeu os poderes.</label><br>
                        <input type="radio" value="D" id="p23d" name="pergunta23">
                        <label for="p23d">D) Nada mudou.</label><br>
                </div>

                <div class="pergunta">
                    <h2><span class="perguntas">Pergunta 24:</span> O que aconteceu com Paradis anos depois da morte de Eren?</span></h2>
                        <input type="radio" value="A" id="p24a" name="pergunta24">
                        <label for="p24a">A) O mundo viveu em paz.</label><br>
                        <input type="radio" value="B" id="p24b" name="pergunta24">
                        <label for="p24b">B) Marley foi destruída e nunca mais houve guerras.</label><br>
                        <input type="radio" value="C" id="p24c" name="pergunta24">
                        <label for="p24c">C) Anos depois, foi atacada novamente.</label><br>
                        <input type="radio" value="D" id="p24d" name="pergunta24">
                        <label for="p24d">D) Todos os países fizeram uma aliança.</label><br>
                </div>

                <div class="pergunta">
                    <h2><span class="perguntas">Pergunta 25:</span> Quem pode ser considerado o principal responsável por iniciar o ciclo de ódio entre eldianos e o resto do mundo?</span></h2>
                        <input type="radio" value="A" id="p25a" name="pergunta25">
                        <label for="p25a">A) Eren Yeager.</label><br>
                        <input type="radio" value="B" id="p25b" name="pergunta25">
                        <label for="p25b">B) O primeiro rei Fritz.</label><br>
                        <input type="radio" value="C" id="p25c" name="pergunta25">
                        <label for="p25c">C) Zeke Yeager.</label><br>
                        <input type="radio" value="D" id="p25d" name="pergunta25">
                        <label for="p25d">D) Reiner Braun.</label><br>
                </div>
            </section>
            <div class="finalizar"><button type="submit">Finalizar Quiz</button></div>
        </form>
    </div>
</body>
</html>

