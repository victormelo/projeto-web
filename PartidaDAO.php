<?php
include_once "db.php";
include_once "PartidaVO.php";
include_once "constant-status.php";

class PartidaDAO
{
	const MINUTOS_ATIVA = 30;
	const RECENTE = "TIMESTAMP(dataCriacao, horaCriacao) >= ?";

	private function limite(): string
	{
		return date("Y-m-d H:i:s", time() - self::MINUTOS_ATIVA * 60);
	}

	private function mapear(?array $campos): ?PartidaVO
	{
		if (!$campos) {
			return null;
		}
		$partida = new PartidaVO();
		$partida->id = (int) $campos['id'];
		$partida->id_jogador1 = (int) $campos['id_jogador1'];
		$partida->id_jogador2 = $campos['id_jogador2'] === null ? null : (int) $campos['id_jogador2'];
		$partida->jogador1_pronto = (int) $campos['jogador1_pronto'];
		$partida->jogador2_pronto = (int) $campos['jogador2_pronto'];
		$partida->dinheiro_jogador1 = (int) $campos['dinheiro_jogador1'];
		$partida->dinheiro_jogador2 = (int) $campos['dinheiro_jogador2'];
		$partida->posicao_jogador1 = (int) $campos['posicao_jogador1'];
		$partida->posicao_jogador2 = (int) $campos['posicao_jogador2'];
		$partida->vez = (int) $campos['vez'];
		$partida->fase = $campos['fase'];
		$partida->jogadas = (int) $campos['jogadas'];
		$partida->vencedor = $campos['vencedor'] === null ? null : (int) $campos['vencedor'];
		$partida->descricao = $campos['descricao'];
		$partida->dataCriacao = $campos['dataCriacao'];
		$partida->horaCriacao = $campos['horaCriacao'];
		$partida->status = (int) $campos['status'];
		return $partida;
	}

	private function mapearTodas(mysqli_result $resultado): array
	{
		$lista = [];
		while ($campos = $resultado->fetch_assoc()) {
			$lista[] = $this->mapear($campos);
		}
		return $lista;
	}

	function getAllAtivas(): array
	{
		return $this->mapearTodas(consultar(
			"select * from Partida where status = ? and " . self::RECENTE . " order by id",
			[ESPERA, $this->limite()]
		));
	}

	function getAtivasDoJogador(int $idJogador): array
	{
		return $this->mapearTodas(consultar(
			"select * from Partida where status in (?, ?) and (id_jogador1 = ? or id_jogador2 = ?) and " . self::RECENTE,
			[ESPERA, CHEIA, $idJogador, $idJogador, $this->limite()]
		));
	}

	function getByIdAtiva($id): ?PartidaVO
	{
		return $this->mapear(consultar(
			"select * from Partida where id = ? and status in (?, ?) and " . self::RECENTE,
			[(int) $id, ESPERA, CHEIA, $this->limite()]
		)->fetch_assoc());
	}

	function getByDataId($id): ?PartidaVO
	{
		return $this->mapear(consultar(
			"select * from Partida where id = ? and " . self::RECENTE,
			[(int) $id, $this->limite()]
		)->fetch_assoc());
	}

	function getById($id): ?PartidaVO
	{
		return $this->mapear(consultar("select * from Partida where id = ?", [(int) $id])->fetch_assoc());
	}

	function getByIdParaAtualizar($id): ?PartidaVO
	{
		return $this->mapear(consultar("select * from Partida where id = ? for update", [(int) $id])->fetch_assoc());
	}

	function getEmAndamentoDoJogador(int $idJogador): ?PartidaVO
	{
		return $this->mapear(consultar(
			"select * from Partida where status = ? and (id_jogador1 = ? or id_jogador2 = ?) order by id desc limit 1",
			[ANDAMENTO, $idJogador, $idJogador]
		)->fetch_assoc());
	}

	function salvarJogo(PartidaVO $partida): void
	{
		consultar(
			"update Partida set dinheiro_jogador1 = ?, dinheiro_jogador2 = ?, posicao_jogador1 = ?, posicao_jogador2 = ?, vez = ?, fase = ?, jogadas = ?, vencedor = ?, status = ? where id = ?",
			[
				$partida->dinheiro_jogador1, $partida->dinheiro_jogador2,
				$partida->posicao_jogador1, $partida->posicao_jogador2,
				$partida->vez, $partida->fase, $partida->jogadas, $partida->vencedor, $partida->status, $partida->id,
			]
		);
	}

	function insert(PartidaVO $partida): int
	{
		consultar(
			"insert into Partida (id_jogador1, descricao, dataCriacao, horaCriacao) values (?, ?, ?, ?)",
			[$partida->id_jogador1, $partida->descricao, $partida->dataCriacao, $partida->horaCriacao]
		);
		return db()->insert_id;
	}

	function entrarJogador2(int $id, int $idJogador): void
	{
		consultar(
			"update Partida set id_jogador2 = ?, jogador2_pronto = 0 where id = ? and id_jogador2 is null and id_jogador1 <> ?",
			[$idJogador, $id, $idJogador]
		);
	}

	function removerJogador2(int $id): void
	{
		consultar(
			"update Partida set id_jogador2 = null, jogador2_pronto = 0, status = ? where id = ?",
			[ESPERA, $id]
		);
	}

	function definirStatus(int $id, int $status): void
	{
		consultar("update Partida set status = ? where id = ?", [$status, $id]);
	}

	function definirPronto(int $id, int $numeroJogador, bool $pronto): void
	{
		$coluna = $numeroJogador === 1 ? "jogador1_pronto" : "jogador2_pronto";
		consultar("update Partida set " . $coluna . " = ? where id = ?", [(int) $pronto, $id]);
	}
}
