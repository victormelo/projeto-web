<?php
include_once "auth.php";
include_once "PartidaDAO.php";

$idUsuario = exigirLogin();
exigirPost();

$partidaDAO = new PartidaDAO();
$partida = $partidaDAO->getByIdAtiva($_POST['id_partida'] ?? 0);
if ($partida && $idUsuario === $partida->id_jogador1) {
	$partidaDAO->definirStatus($partida->id, CANCELADA);
}
redirecionar("lobby.php");
