<?php
include_once "db.php";
include_once "constant-status.php";
include_once "PartidaDAO.php";
include_once "JogoDAO.php";
include_once "Tabuleiro.php";
include_once "Cartas.php";

/** Regras do jogo: toda jogada é decidida aqui, no servidor, dentro de uma transação. */
class Jogo
{
	const EMPATE = 0;

	private $partidaDAO;
	private $jogoDAO;

	function __construct()
	{
		$this->partidaDAO = new PartidaDAO();
		$this->jogoDAO = new JogoDAO();
	}

	static function numeroJogador(PartidaVO $partida, int $idUsuario): int
	{
		if ($idUsuario === $partida->id_jogador1) {
			return 1;
		}
		return $idUsuario === $partida->id_jogador2 ? 2 : 0;
	}

	/** Executa a ação e devolve uma mensagem de erro, ou null se deu certo. */
	function executar(int $idPartida, int $idUsuario, string $acao): ?string
	{
		db()->begin_transaction();
		try {
			$erro = $this->executarNaTransacao($idPartida, $idUsuario, $acao);
			if ($erro === null) {
				db()->commit();
			} else {
				db()->rollback();
			}
			return $erro;
		} catch (Throwable $falha) {
			db()->rollback();
			throw $falha;
		}
	}

	private function executarNaTransacao(int $idPartida, int $idUsuario, string $acao): ?string
	{
		$partida = $this->partidaDAO->getByIdParaAtualizar($idPartida);
		$jogador = $partida ? self::numeroJogador($partida, $idUsuario) : 0;
		if (!$jogador) {
			return "Você não participa desta partida.";
		}
		if ($partida->status !== ANDAMENTO) {
			return "A partida não está em andamento.";
		}
		if ($acao === "desistir") {
			$this->encerrar($partida, self::adversario($jogador));
			$this->registrar($partida, $jogador, ["desistiu da partida."]);
			return null;
		}
		if ($partida->vez !== $jogador) {
			return "Não é a sua vez.";
		}
		if ($acao === "rolar" && $partida->fase === "rolar") {
			$this->rolar($partida, $jogador);
			return null;
		}
		if (($acao === "comprar" || $acao === "passar") && $partida->fase === "compra") {
			$this->decidirCompra($partida, $jogador, $acao === "comprar");
			return null;
		}
		return "Ação inválida agora.";
	}

	private function rolar(PartidaVO $partida, int $jogador): void
	{
		$dado1 = random_int(1, 6);
		$dado2 = random_int(1, 6);
		$casas = Tabuleiro::casas();
		$origem = self::posicao($partida, $jogador);
		$destino = ($origem + $dado1 + $dado2) % count($casas);
		self::definirPosicao($partida, $jogador, $destino);

		$mensagens = ["tirou " . ($dado1 + $dado2) . " e parou em " . $casas[$destino]["nome"] . "."];
		if ($destino < $origem) {
			self::somarDinheiro($partida, $jogador, Tabuleiro::SALARIO);
			$mensagens[] = "Passou pelo Início e recebeu $" . Tabuleiro::SALARIO . ".";
		}
		$mensagens[] = $this->aplicarCasa($partida, $jogador, $destino);

		$partida->jogadas++;
		if (self::dinheiro($partida, $jogador) < 0) {
			$mensagens[] = "Ficou sem dinheiro e faliu.";
			$this->encerrar($partida, self::adversario($jogador));
		} else if ($partida->fase !== "compra") {
			$this->passarVez($partida, $jogador);
		}
		$this->registrar($partida, $jogador, $mensagens, $dado1, $dado2);
	}

	private function aplicarCasa(PartidaVO $partida, int $jogador, int $indice): string
	{
		$casa = Tabuleiro::casas()[$indice];
		if (Tabuleiro::compravel($casa)) {
			return $this->aplicarCasaCompravel($partida, $jogador, $indice, $casa);
		}
		if ($casa["tipo"] === "surpresa") {
			[$texto, $valor] = Cartas::getCartaRandom();
			self::somarDinheiro($partida, $jogador, $valor);
			return "Surpresa: " . $texto . " (" . self::comSinal($valor) . ")";
		}
		if ($casa["tipo"] === "imposto" || $casa["tipo"] === "pedagio") {
			self::somarDinheiro($partida, $jogador, -$casa["valor"]);
			return "Pagou $" . $casa["valor"] . ".";
		}
		if ($casa["tipo"] === "festa") {
			self::somarDinheiro($partida, $jogador, $casa["valor"]);
			return "Ganhou $" . $casa["valor"] . " na festa.";
		}
		return "";
	}

	private function aplicarCasaCompravel(PartidaVO $partida, int $jogador, int $indice, array $casa): string
	{
		$donos = $this->jogoDAO->getDonos($partida->id);
		$dono = $donos[$indice] ?? null;
		if ($dono === $jogador) {
			return "A casa já é sua.";
		}
		if ($dono !== null) {
			$aluguel = Tabuleiro::aluguel($indice, $donos);
			$pago = max(0, min($aluguel, self::dinheiro($partida, $jogador)));
			self::somarDinheiro($partida, $jogador, -$aluguel);
			self::somarDinheiro($partida, $dono, $pago);
			return "Pagou $" . $aluguel . " de aluguel.";
		}
		if (self::dinheiro($partida, $jogador) < $casa["preco"]) {
			return "Não tem dinheiro para comprar ($" . $casa["preco"] . ").";
		}
		$partida->fase = "compra";
		return "Pode comprar por $" . $casa["preco"] . ".";
	}

	private function decidirCompra(PartidaVO $partida, int $jogador, bool $comprar): void
	{
		$indice = self::posicao($partida, $jogador);
		$casa = Tabuleiro::casas()[$indice];
		if ($comprar) {
			$this->jogoDAO->comprar($partida->id, $indice, $jogador);
			self::somarDinheiro($partida, $jogador, -$casa["preco"]);
			$mensagem = "comprou " . $casa["nome"] . " por $" . $casa["preco"] . ".";
		} else {
			$mensagem = "não quis comprar " . $casa["nome"] . ".";
		}
		$this->passarVez($partida, $jogador);
		$this->registrar($partida, $jogador, [$mensagem]);
	}

	private function passarVez(PartidaVO $partida, int $jogador): void
	{
		$partida->fase = "rolar";
		$partida->vez = self::adversario($jogador);
		if ($partida->jogadas >= Tabuleiro::MAX_JOGADAS) {
			$donos = $this->jogoDAO->getDonos($partida->id);
			$patrimonio1 = Tabuleiro::patrimonio($partida->dinheiro_jogador1, 1, $donos);
			$patrimonio2 = Tabuleiro::patrimonio($partida->dinheiro_jogador2, 2, $donos);
			$maisRico = $patrimonio1 > $patrimonio2 ? 1 : 2;
			$this->encerrar($partida, $patrimonio1 === $patrimonio2 ? self::EMPATE : $maisRico);
		}
	}

	private function encerrar(PartidaVO $partida, int $vencedor): void
	{
		$partida->status = FINALIZADA;
		$partida->fase = "rolar";
		$partida->vencedor = $vencedor;
	}

	private function registrar(PartidaVO $partida, int $jogador, array $mensagens, int $dado1 = 0, int $dado2 = 0): void
	{
		$this->partidaDAO->salvarJogo($partida);
		$this->jogoDAO->registrarJogada(
			$partida->id,
			$jogador,
			$dado1,
			$dado2,
			self::posicao($partida, $jogador),
			implode(" ", array_filter($mensagens))
		);
	}

	function estado(PartidaVO $partida, int $idUsuario, int $desde): array
	{
		$jogadas = $desde < 0
			? $this->jogoDAO->getUltimasJogadas($partida->id)
			: $this->jogoDAO->getJogadasDepoisDe($partida->id, $desde);
		return [
			"eu" => self::numeroJogador($partida, $idUsuario),
			"status" => $partida->status === FINALIZADA ? "finalizada" : "andamento",
			"vez" => $partida->vez,
			"fase" => $partida->fase,
			"vencedor" => $partida->vencedor,
			"jogadasRestantes" => max(0, Tabuleiro::MAX_JOGADAS - $partida->jogadas),
			"dinheiro" => [$partida->dinheiro_jogador1, $partida->dinheiro_jogador2],
			"posicao" => [$partida->posicao_jogador1, $partida->posicao_jogador2],
			"donos" => (object) $this->jogoDAO->getDonos($partida->id),
			"jogadas" => $jogadas,
		];
	}

	private static function adversario(int $jogador): int
	{
		return $jogador === 1 ? 2 : 1;
	}

	private static function posicao(PartidaVO $partida, int $jogador): int
	{
		return $jogador === 1 ? $partida->posicao_jogador1 : $partida->posicao_jogador2;
	}

	private static function definirPosicao(PartidaVO $partida, int $jogador, int $posicao): void
	{
		if ($jogador === 1) {
			$partida->posicao_jogador1 = $posicao;
		} else {
			$partida->posicao_jogador2 = $posicao;
		}
	}

	private static function dinheiro(PartidaVO $partida, int $jogador): int
	{
		return $jogador === 1 ? $partida->dinheiro_jogador1 : $partida->dinheiro_jogador2;
	}

	private static function somarDinheiro(PartidaVO $partida, int $jogador, int $valor): void
	{
		if ($jogador === 1) {
			$partida->dinheiro_jogador1 += $valor;
		} else {
			$partida->dinheiro_jogador2 += $valor;
		}
	}

	private static function comSinal(int $valor): string
	{
		return ($valor < 0 ? "-$" : "+$") . abs($valor);
	}
}
