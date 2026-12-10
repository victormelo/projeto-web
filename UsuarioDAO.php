<?php
include_once "db.php";
include_once "UsuarioVO.php";

class UsuarioDAO
{
	const LOGIN_DUPLICADO = 1062;

	private function mapear(?array $campos): ?UsuarioVO
	{
		if (!$campos) {
			return null;
		}
		$usuario = new UsuarioVO();
		$usuario->id = (int) $campos['id'];
		$usuario->login = $campos['login'];
		$usuario->senha = $campos['senha'];
		return $usuario;
	}

	function getById($id): ?UsuarioVO
	{
		if (!$id) {
			return null;
		}
		return $this->mapear(consultar("select * from Usuario where id = ?", [(int) $id])->fetch_assoc());
	}

	function getByLoginSenha(string $login, string $senha): ?UsuarioVO
	{
		$usuario = $this->mapear(consultar("select * from Usuario where login = ?", [$login])->fetch_assoc());
		if ($usuario && password_verify($senha, $usuario->senha)) {
			return $usuario;
		}
		return null;
	}

	function insert(UsuarioVO $usuario): ?int
	{
		try {
			consultar(
				"insert into Usuario (login, senha) values (?, ?)",
				[$usuario->login, password_hash($usuario->senha, PASSWORD_DEFAULT)]
			);
		} catch (mysqli_sql_exception $erro) {
			if ($erro->getCode() === self::LOGIN_DUPLICADO) {
				return null;
			}
			throw $erro;
		}
		return db()->insert_id;
	}
}
