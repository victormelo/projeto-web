<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

function db(): mysqli
{
	static $conexao = null;
	if ($conexao === null) {
		$conexao = new mysqli(
			getenv('DB_HOST') ?: 'localhost',
			getenv('DB_USER') ?: 'root',
			getenv('DB_PASS') ?: '',
			getenv('DB_NAME') ?: 'projetoweb'
		);
		$conexao->set_charset('utf8mb4');
	}
	return $conexao;
}

function consultar(string $sql, array $parametros = [])
{
	return db()->execute_query($sql, $parametros);
}
