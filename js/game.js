var CORES_JOGADOR = ["#1f6feb", "#e8590c"];
var INTERVALO_ATUALIZACAO = 1000;
var MAXIMO_MENSAGENS = 8;

window.requestAnimFrame = (function(){
  return  window.requestAnimationFrame       ||
          window.webkitRequestAnimationFrame ||
          window.mozRequestAnimationFrame    ||
          function( callback ){
            window.setTimeout(callback, 1000 / 60);
          };
})();

function desenharPeca(context, x, y, raio, cor) {
    context.save();
    context.beginPath();
    context.arc(x, y, raio, 0, 2 * Math.PI);
    context.fillStyle = cor;
    context.fill();
    context.lineWidth = 3;
    context.strokeStyle = "#ffffff";
    context.stroke();
    context.lineWidth = 1;
    context.strokeStyle = "#222222";
    context.beginPath();
    context.arc(x, y, raio + 2, 0, 2 * Math.PI);
    context.stroke();
    context.restore();
}

var PONTOS_DO_DADO = {
    1: [[1, 1]],
    2: [[0, 0], [2, 2]],
    3: [[0, 0], [1, 1], [2, 2]],
    4: [[0, 0], [0, 2], [2, 0], [2, 2]],
    5: [[0, 0], [0, 2], [1, 1], [2, 0], [2, 2]],
    6: [[0, 0], [0, 2], [1, 0], [1, 2], [2, 0], [2, 2]]
};

function dado(options) {
    var that = {},
        face = 1,
        ticksPerFrame = options.ticksPerFrame || 0,
        faces = options.faces || 10;

    that.tickCount = 0;
    that.faceCount = 0;
    that.context = options.context;
    that.tamanho = options.tamanho;
    that.cor = options.cor;
    that.loop = false;
    that.resultado = 1;
    that.x = options.x || 0;
    that.y = options.y || 0;

    that.render = function () {
        var context = that.context;
        var tamanho = that.tamanho;
        context.clearRect(that.x - 2, that.y - 2, tamanho + 4, tamanho + 4);
        context.save();
        context.fillStyle = "#ffffff";
        context.strokeStyle = "#333333";
        context.lineWidth = 2;
        context.beginPath();
        context.rect(that.x, that.y, tamanho, tamanho);
        context.fill();
        context.stroke();
        context.fillStyle = that.cor;
        PONTOS_DO_DADO[face].forEach(function (ponto) {
            context.beginPath();
            context.arc(that.x + tamanho * (0.25 + 0.25 * ponto[1]), that.y + tamanho * (0.25 + 0.25 * ponto[0]), tamanho / 11, 0, 2 * Math.PI);
            context.fill();
        });
        context.restore();
    };

    that.update = function () {
        that.tickCount += 1;
        if (that.tickCount > ticksPerFrame && that.faceCount < faces ) {
            that.tickCount = 0;
            var random;
            while( (random = Math.floor((Math.random()*6)) + 1)  == face) {};
            face = random;
            that.faceCount++;
        } else if(that.faceCount >= faces) {
            face = that.resultado;
            that.loop = false;
        }
    };

    return that;
}

function dados (options) {
    var that = {};
    that.context = options.context;
    that.x = options.x || 0;
    that.y = options.y || 0;

    that.dado1 = dado({ context: that.context, tamanho: 60, ticksPerFrame: 5, x: that.x, y: that.y, cor: "#c92a2a" });
    that.dado2 = dado({ context: that.context, tamanho: 60, ticksPerFrame: 5, x: 72 + that.x, y: that.y, cor: "#222222" });

    that.render = function () {
        that.dado1.render();
        that.dado2.render();
    };

    that.update = function () {
        that.dado1.update();
        that.dado2.update();
    };

    that.isLooping = function() {
        return that.dado1.loop || that.dado2.loop;
    };

    // Os valores vêm do servidor; a animação só decide como chegar neles.
    that.play = function(resultado1, resultado2, aoTerminar) {
        that.dado1.resultado = resultado1;
        that.dado2.resultado = resultado2;
        that.dado1.tickCount = that.dado2.tickCount = 0;
        that.dado1.faceCount = that.dado2.faceCount = 0;
        that.dado1.loop = that.dado2.loop = true;
        game.dadoLoop(aoTerminar);
    };

    return that;
};

function hudJogador (options) {
    var that = {};
    that.context = options.context;
    that.nomes = options.nomes;
    that.dinheiro = [null, null];
    that.vez = 0;
    that.jogadasRestantes = null;

    that.atualizar = function(estado) {
        that.dinheiro = estado.dinheiro;
        that.vez = estado.status === "andamento" ? estado.vez : 0;
        that.jogadasRestantes = estado.jogadasRestantes;
        that.render();
    }

    that.render = function() {
        var context = that.context;
        context.clearRect(0, 0, 200, 490);
        context.font = 'bold 22pt Yanone';
        context.fillStyle = "#3c7a12";
        context.fillText(JOGO.nome, 10, 35);

        for (var i = 0; i < 2; i++) {
            var topo = 60 + i * 185;
            if (that.vez === i + 1) {
                context.fillStyle = "#e3f6c8";
                context.fillRect(4, topo - 6, 192, 150);
            }
            desenharPeca(context, 50, topo + 35, 26, CORES_JOGADOR[i]);
            context.font = '14pt Yanone';
            context.fillStyle = 'black';
            context.fillText("J" + (i + 1) + ": " + that.nomes[i], 10, topo + 95);
            var dinheiro = that.dinheiro[i] === null ? "..." : that.dinheiro[i];
            context.fillText("Dinheiro: " + dinheiro + " $", 10, topo + 125);
            if (that.vez === i + 1) {
                context.font = 'bold 12pt Yanone';
                context.fillStyle = "#3c7a12";
                context.fillText("vez de jogar", 100, topo + 40);
            }
        }
        if (that.jogadasRestantes !== null) {
            context.font = '12pt Yanone';
            context.fillStyle = '#555555';
            context.fillText("Jogadas restantes: " + that.jogadasRestantes, 10, 450);
        }
    }

    return that;
}

function Square(options) {
    this.type = options.type;
    this.corner = options.corner;
    this.name = options.name;
    this.color = options.color;
    this.price = options.price;
    this.value = options.value;
    this.icon = options.icon;
    this.lin = options.lin;
    this.col = options.col;
};

function Jogador(options) {
    var that = {};
    that.casa = options.casa;
    that.cor = options.cor;
    that.jogador = options.jogador;
    that.context = options.context;
    that.passo = 8;

    var width = game.board.square_width;
    var height = game.board.square_height;
    var extra = that.jogador == 1 ? 26 : 0;

    that.colocarEm = function (casa) {
        that.casa = casa;
        that.x = game.board.squares[casa].col * width + extra;
        that.y = game.board.squares[casa].lin * height + extra;
    };
    that.colocarEm(that.casa);

    that.render = function () {
        desenharPeca(game.context, that.x + 30, that.y + 28, 13, that.cor);
    };

    that.update = function (destino, paraFrente) {
        destino = destino % 24;
        var destinoX = game.board.squares[destino].col * game.board.square_width + extra;
        var destinoY = game.board.squares[destino].lin * game.board.square_height + extra;

        if(that.x > destinoX) {
            that.x -= that.passo;
        } else if(that.y > destinoY) {
            that.y -= that.passo;
        } else if(that.x < destinoX) {
            that.x += that.passo;
        } else if(that.y < destinoY) {
            that.y += that.passo;
        }
        if(paraFrente) {
            if( that.x < destinoX && Math.floor( (destino -1) / 6) === 0 ||
                that.x > destinoX && Math.floor( (destino -1) / 6) === 2 ||
                that.y < destinoY && Math.floor( (destino -1) / 6) === 1 ||
                that.y > destinoY && (Math.floor((destino -1) / 6) === 3 || Math.floor((destino -1)/ 6) === -1 )
                ) {
                that.colocarEm(destino);
            }
        } else {
            if( that.x > destinoX && Math.floor( (destino) / 6) === 0 ||
                that.x < destinoX && Math.floor( (destino) / 6) === 2 ||
                that.y > destinoY && Math.floor( (destino) / 6) === 1 ||
                that.y < destinoY && (Math.floor((destino) / 6) === 3 || Math.floor((destino -1)/ 6) === -1 )
                ) {
                that.colocarEm(destino);
            }
        }
        if (that.x === destinoX && that.y === destinoY) {
            that.casa = destino;
        }
    };

    return that;
}

var game = {
    ultimaJogada: -1,
    fila: [],
    animando: false,
    estado: null,
    donos: {},
    enviando: false,

    init: function () {
        game.board = getBoard();
        game.canvas = document.getElementById('canvas');
        game.canvasHUD = document.getElementById('canvasHUD');

        game.canvas.height = 2*game.board.square_height+5*game.board.square_width;
        game.canvas.width = game.canvas.height;
        game.context = game.canvas.getContext('2d');
        game.contextHUD = game.canvasHUD.getContext('2d');

        game.jogadores = [
            Jogador({ casa: 0, cor: CORES_JOGADOR[0], jogador: 0, context: game.context }),
            Jogador({ casa: 0, cor: CORES_JOGADOR[1], jogador: 1, context: game.context })
        ];
        game.dados = dados({ context: game.contextHUD, x: 34, y: 500 });
        game.hudJogador = hudJogador({ context: game.contextHUD, nomes: JOGO.nomes });

        game.drawBoard();
        game.drawHUD();
        game.atualizar();
    },
    drawBoard: function () {
        game.context.save()
        game.context.textAlign = "center";
        for(var i=0; i<24; i++){
            game.context.save()
            var square = game.board.squares[i];
            var square_width = game.board.square_width
            var square_height = game.board.square_height

            if(Math.floor(i/6) == 0){
                var x = game.canvas.width-((i+1)%7)*square_width;
                var y = game.canvas.height-square_height;
            }
            else if(Math.floor(i/6) == 1){
                game.context.translate(square_height,0)
                game.context.rotate(Math.PI/2)
                //when rotating 90degs, swap x/y
                var y = 0;
                var x = game.canvas.width-(((i+1)%7)+1)*square_width;
            }
            else if(Math.floor(i/6) == 2){
                game.context.translate(game.canvas.width-square_width,square_height)
                game.context.rotate(Math.PI)
                var x = game.canvas.width-((i%6)+2)*square_width;
                var y = 0;
            }
            else if(Math.floor(i/6) == 3){
                game.context.translate(game.canvas.height-square_height,game.canvas.width-square_width)
                game.context.rotate(1.5*Math.PI)
                //when rotating 90degs, swap x/y
                var x = game.canvas.width-((i%6)+2)*square_width;
                var y = 0;
            }

            game.context.fillStyle = square.corner ? "#c9efe3" : "#DBF8F0";
            game.context.strokeRect(x, y, square_width, square_height)
            game.context.fillRect(x, y, square_width, square_height)

            if(square.type=="propriedade"){
                game.context.fillStyle = square.color;
                game.context.fillRect(x, y, square_width, game.board.property_header_height)
                game.context.strokeRect(x, y, square_width, game.board.property_header_height)
            }
            if(square.icon) {
                game.context.font = '30px sans-serif';
                game.context.fillStyle = 'black';
                game.context.fillText(square.icon, x + square_width/2, y + 44);
            }

            var centro = x + square_width/2;
            game.context.fillStyle = 'black';
            game.context.font = 'bold 8pt Arial';
            game.context.fillText(square.name, centro, y + square_height - 6, square_width - 4);
            game.context.font = '8pt Arial';
            if(square.price) {
                game.context.fillText("$" + square.price, centro, y + square_height - 20);
            } else if(square.value) {
                var sinal = square.type == "festa" ? "+$" : "-$";
                game.context.fillText(sinal + square.value, centro, y + square_height - 20);
            }

            var dono = game.donos[i];
            if(dono) {
                desenharPeca(game.context, x + square_width - 14, y + square_height - 36, 7, CORES_JOGADOR[dono - 1]);
            }

            game.context.restore()
        }
        game.context.restore();
        game.drawJogadores();
    },
    drawJogadores: function() {
        game.jogadores[0].render();
        game.jogadores[1].render();
    },
    drawHUD: function() {
        game.dados.render();
        game.hudJogador.render();
    },

    atualizar: function() {
        fetch("estadoJogo.php?id_partida=" + JOGO.idPartida + "&desde=" + game.ultimaJogada, { credentials: "same-origin" })
            .then(function (resposta) {
                if (resposta.status === 401 || resposta.status === 404) {
                    window.location.href = "lobby.php";
                    return null;
                }
                return resposta.json();
            })
            .then(function (estado) {
                if (estado) {
                    game.receberEstado(estado);
                }
            })
            .catch(function () {})
            .then(function () {
                setTimeout(game.atualizar, INTERVALO_ATUALIZACAO);
            });
    },
    receberEstado: function(estado) {
        var primeiraCarga = game.ultimaJogada < 0;
        game.estado = estado;
        estado.jogadas.forEach(function (jogada) {
            if (jogada.id <= game.ultimaJogada) {
                return;
            }
            game.ultimaJogada = jogada.id;
            if (primeiraCarga) {
                game.mostrarMensagem(jogada);
            } else {
                game.fila.push(jogada);
            }
        });
        if (primeiraCarga) {
            game.ultimaJogada = Math.max(game.ultimaJogada, 0);
            game.jogadores[0].colocarEm(estado.posicao[0]);
            game.jogadores[1].colocarEm(estado.posicao[1]);
        }
        game.proximaJogada();
    },
    // Mostra uma jogada por vez; o placar só muda quando a fila esvazia.
    proximaJogada: function() {
        if (game.animando) {
            return;
        }
        var jogada = game.fila.shift();
        if (!jogada) {
            game.aplicarEstado();
            return;
        }
        game.animando = true;
        game.atualizarBotoes();
        var concluir = function () {
            game.mostrarMensagem(jogada);
            game.animando = false;
            game.proximaJogada();
        };
        if (jogada.dado1 > 0) {
            game.dados.play(jogada.dado1, jogada.dado2, function () {
                game.animateJogador(jogada.jogador - 1, jogada.destino, concluir);
            });
        } else {
            concluir();
        }
    },
    aplicarEstado: function() {
        var estado = game.estado;
        game.donos = estado.donos;
        game.jogadores[0].colocarEm(estado.posicao[0]);
        game.jogadores[1].colocarEm(estado.posicao[1]);
        game.drawBoard();
        game.hudJogador.atualizar(estado);
        game.atualizarBotoes();
    },
    atualizarBotoes: function() {
        var estado = game.estado;
        var emAndamento = estado.status === "andamento";
        var podeAgir = emAndamento && !game.animando && !game.enviando && estado.vez === estado.eu;
        var comprando = estado.fase === "compra";

        var btnDado = document.getElementById("btnDado");
        var btnComprar = document.getElementById("btnComprar");
        var btnPassar = document.getElementById("btnPassar");
        btnDado.hidden = !emAndamento || (podeAgir && comprando);
        btnDado.disabled = !podeAgir || comprando;
        btnComprar.hidden = btnPassar.hidden = !(podeAgir && comprando);
        if (podeAgir && comprando) {
            var casa = game.board.squares[estado.posicao[estado.eu - 1]];
            btnComprar.textContent = "Comprar " + casa.name + " ($" + casa.price + ")";
        }
        document.getElementById("btnDesistir").hidden = !emAndamento;
        document.getElementById("linkLobby").hidden = emAndamento;
        document.getElementById("statusJogo").textContent = game.textoStatus(estado, podeAgir);
    },
    textoStatus: function(estado, podeAgir) {
        if (estado.status === "finalizada" && !game.animando) {
            if (estado.vencedor === 0) {
                return "Fim de jogo: empate!";
            }
            return estado.vencedor === estado.eu ? "Fim de jogo: você venceu!" : "Fim de jogo: " + JOGO.nomes[estado.vencedor - 1] + " venceu.";
        }
        if (podeAgir) {
            return estado.fase === "compra" ? "Quer comprar?" : "Sua vez!";
        }
        if (estado.status === "andamento" && !game.animando && estado.vez !== estado.eu) {
            return "Aguardando " + JOGO.nomes[estado.vez - 1] + "...";
        }
        return "";
    },
    mostrarMensagem: function(jogada) {
        var lista = document.getElementById("mensagens");
        var item = document.createElement("li");
        var nome = document.createElement("strong");
        nome.textContent = JOGO.nomes[jogada.jogador - 1];
        nome.style.color = CORES_JOGADOR[jogada.jogador - 1];
        item.appendChild(nome);
        item.appendChild(document.createTextNode(" " + jogada.mensagem));
        lista.insertBefore(item, lista.firstChild);
        while (lista.children.length > MAXIMO_MENSAGENS) {
            lista.removeChild(lista.lastChild);
        }
    },

    agir: function(acao) {
        if (game.enviando) {
            return;
        }
        game.enviando = true;
        game.atualizarBotoes();
        fetch("jogar.php", {
            method: "POST",
            credentials: "same-origin",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: "id_partida=" + JOGO.idPartida + "&acao=" + encodeURIComponent(acao)
        })
            .then(function (resposta) { return resposta.json(); })
            .then(function (resultado) {
                if (resultado.erro) {
                    document.getElementById("statusJogo").textContent = resultado.erro;
                }
            })
            .catch(function () {})
            .then(function () {
                game.enviando = false;
            });
    },
    desistir: function() {
        if (window.confirm("Desistir da partida? O outro jogador vence.")) {
            game.agir("desistir");
        }
    },

    dadoLoop: function(aoTerminar) {
        game.dados.render();
        if(game.dados.isLooping()) {
            requestAnimFrame(function () { game.dadoLoop(aoTerminar); });
            game.dados.update();
        } else {
            aoTerminar();
        }
    },
    animateJogador: function(player, destino, aoTerminar) {
        var jogador = game.jogadores[player];
        game.drawBoard();
        if (jogador.casa === destino) {
            aoTerminar();
            return;
        }
        requestAnimFrame( function() { game.animateJogador(player, destino, aoTerminar) } );
        jogador.update(jogador.casa + 1, true);
    }
}
