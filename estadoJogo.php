<?php
include_once "auth.php";
include_once "Jogo.php";

$idUsuario = exigirLogin(true);

$partidaDAO = new PartidaDAO();
$partida = $partidaDAO->getById($_GET['id_partida'] ?? 0);
if (!$partida || !Jogo::numeroJogador($partida, $idUsuario)) {
	http_response_code(404);
	exit;
}

$jogo = new Jogo();
header("Content-Type: application/json; charset=utf-8");
echo json_encode($jogo->estado($partida, $idUsuario, (int) ($_GET['desde'] ?? -1)));
