<?php
class PartidaVO
{
	public $id = 0;
	public $id_jogador1;
	public $id_jogador2;
	public $jogador1_pronto = 0;
	public $jogador2_pronto = 0;
	public $dinheiro_jogador1;
	public $dinheiro_jogador2;
	public $posicao_jogador1 = 0;
	public $posicao_jogador2 = 0;
	public $vez = 1;
	public $fase = 'rolar';
	public $jogadas = 0;
	public $vencedor;
	public $descricao;
	public $dataCriacao;
	public $horaCriacao;
	public $status;
}
