<?php
include_once "db.php";

class JogoDAO
{
	const TAMANHO_HISTORICO = 8;

	/** Mapa casa => número do jogador dono. */
	function getDonos(int $idPartida): array
	{
		$donos = [];
		$resultado = consultar("select casa, dono from Propriedade where id_partida = ?", [$idPartida]);
		while ($campos = $resultado->fetch_assoc()) {
			$donos[(int) $campos['casa']] = (int) $campos['dono'];
		}
		return $donos;
	}

	function comprar(int $idPartida, int $casa, int $dono): void
	{
		consultar("insert into Propriedade (id_partida, casa, dono) values (?, ?, ?)", [$idPartida, $casa, $dono]);
	}

	function registrarJogada(int $idPartida, int $jogador, int $dado1, int $dado2, int $destino, string $mensagem): void
	{
		consultar(
			"insert into Jogada (id_partida, jogador, dado1, dado2, destino, mensagem) values (?, ?, ?, ?, ?, ?)",
			[$idPartida, $jogador, $dado1, $dado2, $destino, $mensagem]
		);
	}

	function getJogadasDepoisDe(int $idPartida, int $idJogada): array
	{
		return $this->mapear(consultar(
			"select * from Jogada where id_partida = ? and id > ? order by id",
			[$idPartida, $idJogada]
		));
	}

	function getUltimasJogadas(int $idPartida): array
	{
		return array_reverse($this->mapear(consultar(
			"select * from Jogada where id_partida = ? order by id desc limit " . self::TAMANHO_HISTORICO,
			[$idPartida]
		)));
	}

	private function mapear(mysqli_result $resultado): array
	{
		$jogadas = [];
		while ($campos = $resultado->fetch_assoc()) {
			$jogadas[] = [
				"id" => (int) $campos['id'],
				"jogador" => (int) $campos['jogador'],
				"dado1" => (int) $campos['dado1'],
				"dado2" => (int) $campos['dado2'],
				"destino" => (int) $campos['destino'],
				"mensagem" => $campos['mensagem'],
			];
		}
		return $jogadas;
	}
}
