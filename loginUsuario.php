<?php
include_once "auth.php";
include_once "UsuarioDAO.php";

if (!isset($_POST['login'], $_POST['senha'])) {
	redirecionar("index.php");
}

$usuarioDao = new UsuarioDAO();
$usuario = $usuarioDao->getByLoginSenha((string) $_POST['login'], (string) $_POST['senha']);
if (!$usuario) {
	redirecionar("index.php?erro=1");
}

logar($usuario->id, $usuario->login);
redirecionar("lobby.php");
