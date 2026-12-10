var CASAS_POR_LADO = 6;

// O tabuleiro é um anel 7x7 percorrido a partir do canto inferior direito.
function posicaoDaCasa(indice) {
    var lado = Math.floor(indice / CASAS_POR_LADO);
    var passo = indice % CASAS_POR_LADO;
    if (lado === 0) return { lin: 6, col: 6 - passo };
    if (lado === 1) return { lin: 6 - passo, col: 0 };
    if (lado === 2) return { lin: 0, col: passo };
    return { lin: passo, col: 6 };
}

function getBoard() {
    return {
        square_width: 92,
        square_height: 92,
        property_header_height: 20,
        squares: JOGO.casas.map(function (casa, indice) {
            var posicao = posicaoDaCasa(indice);
            return new Square({
                type: casa.tipo,
                corner: indice % CASAS_POR_LADO === 0,
                name: casa.nome,
                color: casa.cor,
                price: casa.preco,
                value: casa.valor,
                icon: casa.icone,
                lin: posicao.lin,
                col: posicao.col
            });
        })
    };
}
