<?php
include_once "auth.php";
include_once "Jogo.php";

$idUsuario = exigirLogin(true);
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
	http_response_code(405);
	exit;
}

$jogo = new Jogo();
$erro = $jogo->executar((int) ($_POST['id_partida'] ?? 0), $idUsuario, (string) ($_POST['acao'] ?? ''));

header("Content-Type: application/json; charset=utf-8");
echo json_encode(["erro" => $erro]);
