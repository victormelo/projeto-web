<?php
class Tabuleiro
{
	const NOME_DO_JOGO = "Bairro a Bairro";
	const SALARIO = 200;
	const MAX_JOGADAS = 60;
	const PERCENTUAL_ALUGUEL = 0.4;

	const VERDE = "#2a9d8f";
	const AMARELO = "#e9c46a";
	const CORAL = "#e76f51";
	const ROXO = "#5a4fcf";

	static function casas(): array
	{
		return [
			self::especial("inicio", "Início", "🏁"),
			self::propriedade("Rua do Umbuzeiro", self::VERDE, 100),
			self::especial("surpresa", "Surpresa", "🎁"),
			self::propriedade("Beco da Feira", self::VERDE, 110),
			self::servico("Cisterna", "💧"),
			self::propriedade("Largo do Coreto", self::VERDE, 120),

			self::especial("descanso", "Pousada", "🏠"),
			self::propriedade("Rua da Estação", self::AMARELO, 150),
			self::servico("Energia Solar", "☀️"),
			self::propriedade("Av. do Açude", self::AMARELO, 160),
			self::especial("surpresa", "Surpresa", "🎁"),
			self::especial("imposto", "Taxa da Feira", "💸", 100),

			self::especial("festa", "Festa de Rua", "🎉", 50),
			self::propriedade("Trav. do Sol", self::CORAL, 200),
			self::especial("imposto", "Conta de Água", "💸", 60),
			self::propriedade("Rua do Mandacaru", self::CORAL, 210),
			self::servico("Rádio Local", "📻"),
			self::propriedade("Praça da Matriz", self::CORAL, 220),

			self::especial("pedagio", "Pedágio", "🚧", 100),
			self::propriedade("Alto da Serra", self::ROXO, 260),
			self::especial("surpresa", "Surpresa", "🎁"),
			self::servico("Rodoviária", "🚌"),
			self::propriedade("Av. Beira-Rio", self::ROXO, 280),
			self::especial("imposto", "Multa", "💸", 80),
		];
	}

	private static function propriedade(string $nome, string $cor, int $preco): array
	{
		return ["tipo" => "propriedade", "nome" => $nome, "cor" => $cor, "preco" => $preco, "valor" => 0, "icone" => ""];
	}

	private static function servico(string $nome, string $icone): array
	{
		return ["tipo" => "servico", "nome" => $nome, "cor" => "servico", "preco" => 150, "valor" => 0, "icone" => $icone];
	}

	private static function especial(string $tipo, string $nome, string $icone, int $valor = 0): array
	{
		return ["tipo" => $tipo, "nome" => $nome, "cor" => "", "preco" => 0, "valor" => $valor, "icone" => $icone];
	}

	static function compravel(array $casa): bool
	{
		return $casa["preco"] > 0;
	}

	/** O aluguel dobra quando o dono tem todas as casas da mesma cor. */
	static function aluguel(int $indice, array $donos): int
	{
		$casas = self::casas();
		$casa = $casas[$indice];
		$aluguel = (int) round($casa["preco"] * self::PERCENTUAL_ALUGUEL);
		foreach ($casas as $outroIndice => $outra) {
			$mesmoGrupo = $outra["cor"] === $casa["cor"];
			if ($mesmoGrupo && ($donos[$outroIndice] ?? null) !== $donos[$indice]) {
				return $aluguel;
			}
		}
		return $aluguel * 2;
	}

	static function patrimonio(int $dinheiro, int $jogador, array $donos): int
	{
		$casas = self::casas();
		foreach ($donos as $indice => $dono) {
			if ($dono === $jogador) {
				$dinheiro += $casas[$indice]["preco"];
			}
		}
		return $dinheiro;
	}
}
