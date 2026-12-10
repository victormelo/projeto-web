<?php
include_once "auth.php";
include_once "PartidaVO.php";
include_once "PartidaDAO.php";

const TAMANHO_MAXIMO_DESCRICAO = 255;

$idUsuario = exigirLogin();
exigirPost();

$descricao = trim((string) ($_POST['descricao'] ?? ''));
if ($descricao === '') {
	$descricao = "Partida de " . $_SESSION["login"];
}

$partida = new PartidaVO();
$partida->descricao = mb_substr($descricao, 0, TAMANHO_MAXIMO_DESCRICAO);
$partida->id_jogador1 = $idUsuario;
$partida->dataCriacao = date('Y-m-d');
$partida->horaCriacao = date('H:i:s');

$partidaDao = new PartidaDAO();
redirecionar('partida.php?id_partida=' . $partidaDao->insert($partida));
