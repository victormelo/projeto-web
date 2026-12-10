<?php
include_once "auth.php";
include_once "PartidaDAO.php";
include_once "UsuarioDAO.php";

exigirLogin(true);

header("Content-Type: text/xml; charset=utf-8");
echo "<?xml version=\"1.0\" encoding=\"UTF-8\" ?>\n";

$partidaDAO = new PartidaDAO();
$usuarioDAO = new UsuarioDAO();

echo "<partidas>";
foreach ($partidaDAO->getAllAtivas() as $partida) {
	$criador = $usuarioDAO->getById($partida->id_jogador1);
	echo "<partida idPartida='" . $partida->id . "'
		nomeUsuario='" . e($criador ? $criador->login : '') . "'
		descricao='" . e($partida->descricao) . "'
		dataCriacao='" . e($partida->dataCriacao . " " . $partida->horaCriacao) . "'/>";
}
echo "</partidas>";
