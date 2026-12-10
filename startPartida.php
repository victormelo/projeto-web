<?php
include_once "auth.php";
include_once "PartidaDAO.php";

$idUsuario = exigirLogin();
exigirPost();

$partidaDAO = new PartidaDAO();
$partida = $partidaDAO->getByIdAtiva($_POST['id_partida'] ?? 0);
if (!$partida || $idUsuario !== $partida->id_jogador1) {
	redirecionar("lobby.php");
}

$todosProntos = $partida->id_jogador2 && $partida->jogador1_pronto && $partida->jogador2_pronto;
if (!$todosProntos) {
	redirecionar("partida.php?id_partida=" . $partida->id);
}

$partidaDAO->definirStatus($partida->id, ANDAMENTO);
redirecionar("jogo.php?id_partida=" . $partida->id);
