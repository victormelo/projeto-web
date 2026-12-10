<?php
include_once "auth.php";
include_once "PartidaDAO.php";
include_once "UsuarioDAO.php";

$idUsuario = exigirLogin(true);

header("Content-Type: text/xml; charset=utf-8");
echo "<?xml version=\"1.0\" encoding=\"UTF-8\" ?>\n";

$partidaDAO = new PartidaDAO();
$usuarioDAO = new UsuarioDAO();
$partida = $partidaDAO->getByDataId($_GET['id_partida'] ?? 0);

echo "<partidas>";
if ($partida) {
	$aguardando = $partida->status === ESPERA || $partida->status === CHEIA;

	$jogador = 0;
	if ($idUsuario === $partida->id_jogador1) {
		$jogador = 1;
		$partida->jogador1_pronto = (int) !empty($_GET['jogador1_pronto']);
	} else if ($idUsuario === $partida->id_jogador2) {
		$jogador = 2;
		$partida->jogador2_pronto = (int) !empty($_GET['jogador2_pronto']);
	}
	if ($jogador && $aguardando) {
		$pronto = $jogador === 1 ? $partida->jogador1_pronto : $partida->jogador2_pronto;
		$partidaDAO->definirPronto($partida->id, $jogador, (bool) $pronto);
	}

	if ($aguardando) {
		$usuario = $usuarioDAO->getById($partida->id_jogador2);
		if ($usuario) {
			echo "<partida loginUsuario='" . e($usuario->login) . "' jogador1_pronto='" . $partida->jogador1_pronto . "' jogador2_pronto='" . $partida->jogador2_pronto . "' jogador='" . $jogador . "' status='" . $partida->status . "'/>";
		}
		$statusAtual = $usuario ? CHEIA : ESPERA;
		if ($statusAtual !== $partida->status) {
			$partidaDAO->definirStatus($partida->id, $statusAtual);
		}
	} else {
		echo "<partida id='" . $partida->id . "' status='" . $partida->status . "'/>";
	}
}
echo "</partidas>";
