// 1. Funções da Tela de Login
function abrirTelaLogin() {
    const divLogin = document.querySelector('.fazerLogin');
    const tela = document.getElementById('tela');

    // Exibe a tela de fundo e a janela de login
    tela.style.display = "block";
    divLogin.style.display = "block";

}


function configurarLogin() {
    const botaoLogin = document.getElementById('login');
    const divLogin = document.querySelector('.fazerLogin');
    const tela = document.getElementById('tela');
    const sairLogin = document.getElementById('sairLogin');

    if (botaoLogin) {
        botaoLogin.addEventListener('click', function () {
            tela.style.display = "block";
            divLogin.style.display = "block";
        });
    }

    if (sairLogin) {
        sairLogin.addEventListener('click', function () {
            tela.style.display = "none";
            divLogin.style.display = "none";
        });
    }
}

configurarLogin();

// 2. Criar Conta
const botaoAbrirConta = document.querySelector('.criar_contaTutor');
const sairConta = document.getElementById('sairConta');
const divCriarConta = document.querySelector('.criarConta');

// Exibe a tela de fundo e a janela de criar conta ao clicar no botão "Criar Conta"
botaoAbrirConta.addEventListener('click', function () {
    divCriarConta.style.display = "block";
    const divLogin = document.querySelector('.fazerLogin');
    divLogin.style.display = "none";
    const tela = document.getElementById('tela');
    tela.style.display = "block";
});


// Fecha a janela de criar conta e volta para a tela de login ao clicar no botão "Sair"
sairConta.addEventListener('click', function () {
    const tela = document.getElementById('tela');
    tela.style.display = "none";
    divCriarConta.style.display = "none";
    abrirTelaLogin();
});


// 3. Carregar favoritos salvos no localStorage ao abrir a página

// Verifica se o botão de favorito tem um ID e se o item correspondente no localStorage está definido como 'true'.
document.querySelectorAll('.botao_favorito').forEach(function (botao) {
    if (botao.id && localStorage.getItem(botao.id) === 'true') {
        const imagem = botao.querySelector('img');
        imagem.src = 'uploads/estrelaFav.png'; imagem.alt = 'Desfavoritar';

        botao.title = 'Desfavoritar';
    }
});

// 4. Favoritar e salvar no localStorage ao clicar na estrela
document.querySelectorAll('.botao_favorito').forEach(function (botao) {

    botao.addEventListener('click', function () {

        const imagem = botao.querySelector('img');
        const srcAtual = imagem.getAttribute('src');

        if (srcAtual === 'uploads/estrela.png') {
            imagem.src = 'uploads/estrelaFav.png';
            imagem.alt = 'Desfavoritar';
            botao.title = 'Desfavoritar';

            // Salva o estado (true) de favorito no localStorage usando o ID do botão 
            localStorage.setItem(botao.id, 'true');

        } else {
            imagem.src = 'uploads/estrela.png';
            imagem.alt = 'Favoritar';
            botao.title = 'Favoritar';

            localStorage.removeItem(botao.id);
        }

    });

});

// 5. Barra de pesquisa (por nome ou raça)
const inputPesquisa = document.getElementById('pesquisa');
if (inputPesquisa) {
    inputPesquisa.addEventListener('input', function () {

        const termo = this.value.toLowerCase();

        const todosCards = document.querySelectorAll('.aba_animal');

        todosCards.forEach(function (card) {

            // Obtém o nome e a raça do animal do card, convertendo para minúsculas para comparação
            const nome = card.querySelector('.nome_animal').textContent.toLowerCase();
            const raca = card.querySelector('.raca_animal').textContent.toLowerCase();

            if (nome.includes(termo) || raca.includes(termo)) {
                card.style.display = 'flex';
            } else {
                card.style.display = 'none';
            }
        });
    });
}


// 6. Filtrar por tipo (Todos, Gatos, Cães)
const botoesFiltro = document.querySelectorAll('.tipos');

botoesFiltro.forEach(function (botaoDaVez) {

    botaoDaVez.addEventListener('click', function () {

        const categoria = botaoDaVez.textContent.trim().toLowerCase();

        const todosCards = document.querySelectorAll('.aba_animal');

        todosCards.forEach(function (animalDaVez) {

            const tipoCard = animalDaVez.getAttribute('tipo_animal');

            if (categoria === 'todos') {
                animalDaVez.style.display = 'flex';

            } else if (categoria === 'gatos' && tipoCard === 'gato') {
                animalDaVez.style.display = 'flex';

            } else if (categoria === 'cães' && tipoCard === 'cao') {
                animalDaVez.style.display = 'flex';

            } else {
                animalDaVez.style.display = 'none';
            }

        });

    });

});


//7. Verificar se o usuário está logado ao solicitar adoção
// Seleciona todos os botões de adoção da página
const botaoAdotar = document.querySelectorAll('.botao_solicitacao');

botaoAdotar.forEach(function (botao) {
    botao.addEventListener('click', function () {
        // Verifica se o usuário está logado
        if (typeof usuarioLogado !== 'undefined' && usuarioLogado === true) {
            // Pega o ID usando 'this' (o botão que foi clicado)
            const idAnimal = this.getAttribute('id_animal');

            // Redireciona para a página de solicitação de adoção com o ID do animal
            window.location.href = 'solicitar.php?id=' + idAnimal;
        } else {
            abrirTelaLogin();
            const msgLogin = document.getElementById('msgLogin');
            msgLogin.textContent = 'Faça login ou crie uma conta para adotar um animal.';
            msgLogin.style.color = '#AA336A';

        }
    });
});

// 8. Sumir mensagem de sucesso na adoção
const alertaMensagem = document.getElementById('alerta_mensagem');

setTimeout(() => {
    alertaMensagem.style.display = 'none';
}, 7000);

