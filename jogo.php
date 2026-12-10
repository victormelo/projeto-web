<?php
    include_once "auth.php";
    include_once "PartidaDAO.php";
    include_once "UsuarioDAO.php";
    include_once "Tabuleiro.php";

    $idUsuario = exigirLogin();
    $partidaDAO = new PartidaDAO();
    $usuarioDAO = new UsuarioDAO();

    $partida = $partidaDAO->getById($_GET["id_partida"] ?? 0);
    $participa = $partida && ($idUsuario === $partida->id_jogador1 || $idUsuario === $partida->id_jogador2);
    if (!$participa || ($partida->status !== ANDAMENTO && $partida->status !== FINALIZADA)) {
        redirecionar("lobby.php");
    }
    $jogador1 = $usuarioDAO->getById($partida->id_jogador1);
    $jogador2 = $usuarioDAO->getById($partida->id_jogador2);
    $dadosDoJogo = [
        "idPartida" => $partida->id,
        "nome" => Tabuleiro::NOME_DO_JOGO,
        "nomes" => [$jogador1->login, $jogador2->login],
        "casas" => Tabuleiro::casas(),
    ];
?>
<!DOCTYPE html>
<html>
    <head>
        <meta http-equiv="Content-type" content="text/html; charset=utf-8">
        <link href='./css/style.css' rel='stylesheet' type='text/css'>
        <title><?php echo e(Tabuleiro::NOME_DO_JOGO) ?></title>
        <script>
            var JOGO = <?php echo json_encode($dadosDoJogo, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
        </script>
        <script src="./js/game.js"></script>
        <script src="./js/tabuleiro.js"></script>
    </head>
    <body onload="game.init();">
        <div id="main-jogo">
            <canvas id="canvas" width="740" height="644">
                Erro. Instale o Chrome/Firefox
            </canvas>
            <canvas id="canvasHUD" width="200" height="644">
                Erro. Instale o Chrome/Firefox
            </canvas>
            <div id="painel-jogo">
                <div id="acoes-jogo">
                    <span id="statusJogo"></span>
                    <button id="btnDado" class="btn" onclick="game.agir('rolar')" disabled>Jogar dados</button>
                    <button id="btnComprar" class="btn" onclick="game.agir('comprar')" hidden>Comprar</button>
                    <button id="btnPassar" class="btn" onclick="game.agir('passar')" hidden>Não comprar</button>
                    <button id="btnDesistir" class="btn" onclick="game.desistir()">Desistir</button>
                    <a id="linkLobby" href="lobby.php" hidden><button class="btn">Voltar à sala</button></a>
                </div>
                <ul id="mensagens"></ul>
            </div>
        </div>
    </body>
</html>
