Bairro a Bairro
===============

Projeto da disciplina de Sistemas Web (UFRPE/UAST, 2013): jogo de tabuleiro
online para dois jogadores, em PHP, MySQL e canvas.

Cadastro, login, sala de partidas e uma partida completa de compra de
terrenos. Os dados são sorteados no servidor e cada jogada aparece nos dois
navegadores.

## Regras

- Cada jogador começa com $1000 e joga dois dados na sua vez.
- Parou em terreno ou serviço sem dono: pode comprar. Com dono: paga aluguel
  de 40% do preço, em dobro se o dono tiver todas as casas da mesma cor.
- Passar pelo Início rende $200. Surpresa sorteia uma carta; taxas, multa e
  pedágio cobram; a Festa de Rua paga.
- Quem ficar com dinheiro negativo perde. Depois de 60 jogadas, vence quem
  tiver mais dinheiro somado ao preço dos terrenos.

O tabuleiro fica em `Tabuleiro.php`, as cartas em `Cartas.php` e as regras em
`Jogo.php`.

## Como rodar

Requer [Docker](https://docs.docker.com/get-docker/) com o Docker Compose.

```bash
git clone https://github.com/victormelo/projeto-web
cd projeto-web
docker compose up --build
```

Abra http://localhost:8088. O banco é criado a partir de `schema.sql` na
primeira subida; não há mais nada para configurar.

Para parar, `Ctrl+C`. Outros comandos úteis:

```bash
docker compose up --build -d   # sobe em segundo plano
docker compose down            # para e mantém os dados
docker compose down -v         # para e apaga o banco (recomeça do zero)
```

Para usar outra porta ou outra senha do banco:

```bash
WEB_PORT=9000 DB_PASS=outra-senha docker compose up --build
```

## Como jogar

O jogo é para duas pessoas, cada uma com a sua conta. Para testar sozinho,
use dois navegadores, ou uma janela normal e uma anônima.

1. Em cada janela, cadastre um usuário na página inicial.
2. Na primeira, clique em **+ Criar Partida**.
3. Na segunda, clique em **Entrar** na partida que apareceu na lista.
4. Os dois marcam **Pronto** e quem criou clica em **Começar Jogo**.
5. Na sua vez, clique em **Jogar dados**.

Uma partida em espera some da sala 30 minutos depois de criada.

## Sem Docker

Precisa de PHP 8.2 ou mais novo com a extensão `mysqli` e de um MySQL ou
MariaDB.

```bash
mysql -u root -p -e "CREATE DATABASE projetoweb"
mysql -u root -p projetoweb < schema.sql
DB_HOST=localhost DB_USER=root DB_PASS=sua-senha DB_NAME=projetoweb php -S localhost:8088
```

A conexão é lida das variáveis de ambiente `DB_HOST`, `DB_USER`, `DB_PASS` e
`DB_NAME`.
