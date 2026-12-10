<?php
	include_once "auth.php";
	include_once "PartidaDAO.php";
	include_once "UsuarioDAO.php";

	$idUsuario = exigirLogin();
	$partidaDAO = new PartidaDAO();
	$usuarioDAO = new UsuarioDAO();

	$idPartida = (int) ($_GET["id_partida"] ?? 0);
	if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['entrar'])) {
		$partidaDAO->entrarJogador2($idPartida, $idUsuario);
	}

	$partida = $partidaDAO->getByIdAtiva($idPartida);
	$participa = $partida && ($idUsuario === $partida->id_jogador1 || $idUsuario === $partida->id_jogador2);
	if (!$participa) {
		redirecionar("lobby.php");
	}
	$usuario1 = $usuarioDAO->getById($partida->id_jogador1);
	$u1 = $idUsuario === $partida->id_jogador1;
	$u2 = $idUsuario === $partida->id_jogador2;
?>
<!doctype html>	
<html lang="ptbr">
<head>
	<link rel="stylesheet" type="text/css" href="css/style.css">
	<script src="js/script.js"></script>
	<meta charset="UTF-8">
	<title>Bairro a Bairro</title>
</head>
<body onload="atualizarPartida(<?php echo $partida->id ?>)" >
	<div id="main">
		<div id="header">
			Partida #<?php echo $partida->id ?> 
			
		</div>

		<div id="content">
			<div class="navegacao">
				<div class="acoes">
					<span class="logado">Logado como: <?php echo e($_SESSION['login']) ?></span>
					<a href="logout.php"><input type="button" value="Logoff" class="btn"></a>
					<?php if ($u1 || $u2) { ?>
					<form method="post" action="<?php echo $u1 ? 'fecharPartida.php' : 'sairPartida.php' ?>" style="display:inline">
						<input type="hidden" name="id_partida" value="<?php echo $partida->id ?>">
						<input type="submit" value="<?php echo $u1 ? 'Fechar Partida' : 'Sair da Partida' ?>" class="btn">
					</form>
					<?php } ?>
				</div>
			</div>
			
			<div class="jogadores">
				<div class="container-jogador">
					<span class="nome-jogador jogador">Jogador 1:</span>
					<span class="nome-jogador"><?php echo e($usuario1->login) ?></span>
					
					
					<input type="checkbox" id="pronto1" value="<?php echo $partida->id_jogador1?>" <?php if(!$u1) echo "disabled";?> /> Pronto<br>
				</div>
				<div class="container-jogador">
					<span class="nome-jogador jogador">Jogador 2:</span>
					<span class="nome-jogador" id="jogador2">Sem usuário</span>

					<input type="checkbox" id="pronto2" value="<?php echo $partida->id_jogador2 ?>"<?php if(!$u2) echo "disabled";?> > Pronto<br>
				</div>

				<form method="post" action="startPartida.php">
					<?php if($u1) echo '<input type="submit" id="start" value="Começar Jogo" class="btn btn-start" disabled>';
					 ?>
					<input type="hidden" name="id_partida" value="<?php echo $partida->id; ?>">
				</form>
				
			</div>
			
			<div class="detalhesPartida">
				<ul>
					<p class="titulo-descricao">Detalhes da Partida</p>
					<li>
						Número: <?php echo $partida->id ?> 
					</li>
					<li>
						Criador: <?php echo e($usuario1->login) ?>
					</li>
					<li>
						Descrição: <?php echo e($partida->descricao) ?>
					</li>
				</ul>
			</div>	
		</div>

		<div id="footer">
			UFRPE - UAST - Projeto de Sistemas Web - Professor: Glauber Pires - Aluno: Victor Melo
		</div>

		
	</div>
</body>
</html>