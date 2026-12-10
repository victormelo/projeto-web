<?php
function iniciarSessao(): void
{
	if (session_status() === PHP_SESSION_ACTIVE) {
		return;
	}
	session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
	session_start();
}

function usuarioLogado(): ?int
{
	iniciarSessao();
	$id = isset($_SESSION['id'], $_SESSION['login']) ? (int) $_SESSION['id'] : null;
	session_write_close();
	return $id;
}

function exigirLogin(bool $respostaXml = false): int
{
	$id = usuarioLogado();
	if ($id === null) {
		if ($respostaXml) {
			http_response_code(401);
		} else {
			header('Location: index.php');
		}
		exit;
	}
	return $id;
}

function exigirPost(): void
{
	if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
		redirecionar('lobby.php');
	}
}

function logar(int $id, string $login): void
{
	iniciarSessao();
	session_regenerate_id(true);
	$_SESSION['id'] = $id;
	$_SESSION['login'] = $login;
	session_write_close();
}

function redirecionar(string $destino): void
{
	header('Location: ' . $destino);
	exit;
}

function e($texto): string
{
	return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}
