<?php
include_once "auth.php";
include_once "UsuarioVO.php";
include_once "UsuarioDAO.php";

const TAMANHO_MAXIMO_LOGIN = 50;

$login = trim((string) ($_POST['login'] ?? ''));
$senha1 = (string) ($_POST['senha1'] ?? '');
$senha2 = (string) ($_POST['senha2'] ?? '');

$id = null;
$cadastroValido = $login !== '' && mb_strlen($login) <= TAMANHO_MAXIMO_LOGIN && $senha1 !== '' && $senha1 === $senha2;
if ($cadastroValido) {
	$usuario = new UsuarioVO();
	$usuario->login = $login;
	$usuario->senha = $senha1;
	$usuarioDao = new UsuarioDAO();
	$id = $usuarioDao->insert($usuario);
}

if ($id !== null) {
	logar($id, $login);
	redirecionar('lobby.php');
}

echo "<html>
	<meta charset='UTF-8'>
				<script>
					alert('Cadastro inválido.');
					window.location='index.php';
				</script>
			</html>";
