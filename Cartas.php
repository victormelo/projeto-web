<?php
class Cartas
{
	static function getCartas(): array
	{
		return [
			['Sua barraca de tapioca lotou no sábado.', 60],
			['A vizinhança fez uma vaquinha para o seu telhado.', 80],
			['Você ganhou o bingo da quermesse.', 100],
			['O conserto da bicicleta saiu mais barato que o orçamento.', 30],
			['Seu vídeo do forró viralizou e veio um patrocínio.', 120],
			['Você vendeu a colheita de caju antes da chuva.', 90],
			['Achou um envelope esquecido dentro de um livro antigo.', 40],

			['A caixa d\'água rachou e precisa ser trocada.', -90],
			['Sua vez de pagar a rodada de caldo de cana.', -30],
			['O celular caiu no açude. Hora de comprar outro.', -120],
			['A cabra do vizinho comeu sua horta; você replantou tudo.', -50],
			['Furou o pneu duas vezes na mesma semana.', -40],
			['Você patrocinou o time do bairro no campeonato.', -70],
			['A festa de aniversário passou do orçamento.', -100],
		];
	}

	static function getCartaRandom(): array
	{
		$cartas = self::getCartas();
		return $cartas[random_int(0, count($cartas) - 1)];
	}
}
