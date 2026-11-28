// 1. Funções da Tela de Login
function abrirTelaLogin() {
    const divLogin = document.querySelector('.fazerLogin');
    const tela = document.getElementById('tela');

    if (tela && divLogin) {
        tela.style.display = "block";
        divLogin.style.display = "block";
    }
}

function configurarLogin() {
    const botaoLogin = document.getElementById('login');
    const divLogin = document.querySelector('.fazerLogin');
    const tela = document.getElementById('tela');
    const sairLogin = document.getElementById('sairLogin');

    if (botaoLogin) {
        botaoLogin.addEventListener('click', function (e) {
            e.preventDefault();
            if (tela) tela.style.display = "block";
            if (divLogin) divLogin.style.display = "block";
        });
    }

    if (sairLogin) {
        sairLogin.addEventListener('click', function (e) {
            e.preventDefault();
            if (tela) tela.style.display = "none";
            if (divLogin) divLogin.style.display = "none";
        });
    }
}

configurarLogin();

// 2. Criar Conta
const botaoAbrirConta = document.querySelector('.criar_contaTutor');
const sairConta = document.getElementById('sairConta');
const divCriarConta = document.querySelector('.criarConta');

if (botaoAbrirConta) {
    botaoAbrirConta.addEventListener('click', function (e) {
        e.preventDefault();
        if (divCriarConta) divCriarConta.style.display = "block";
        const divLogin = document.querySelector('.fazerLogin');
        if (divLogin) divLogin.style.display = "none";
        const tela = document.getElementById('tela');
        if (tela) tela.style.display = "block";
    });
}

if (sairConta) {
    sairConta.addEventListener('click', function () {
        const tela = document.getElementById('tela');
        if (tela) tela.style.display = "none";
        if (divCriarConta) divCriarConta.style.display = "none";
        abrirTelaLogin();
    });
}

// 3. Carregar favoritos salvos no localStorage ao abrir a página
document.querySelectorAll('.botao_favorito').forEach(function (botao) {
    if (botao.id && localStorage.getItem(botao.id) === 'true') {
        const imagem = botao.querySelector('img');
        if (imagem) {
            imagem.setAttribute('src', 'uploads/estrelaFav.png');
            imagem.alt = 'Desfavoritar';
        }
        botao.title = 'Desfavoritar';
    }
});

// 4. Favoritar e salvar no localStorage ao clicar na estrela
document.addEventListener('click', function (e) {
    const botao = e.target.closest('.botao_favorito');

    if (botao) {
        const imagem = botao.querySelector('img');
        const srcAtual = imagem.getAttribute('src');

        if (srcAtual === 'uploads/estrela.png') {
            imagem.setAttribute('src', 'uploads/estrelaFav.png');
            imagem.alt = 'Desfavoritar';
            botao.title = 'Desfavoritar';

            if (botao.id) {
                localStorage.setItem(botao.id, 'true');
            }
        } else {
            imagem.setAttribute('src', 'uploads/estrela.png');
            imagem.alt = 'Favoritar';
            botao.title = 'Favoritar';

            if (botao.id) {
                localStorage.removeItem(botao.id);
            }
        }
    }
});

// 5. Barra de pesquisa (por nome ou raça)
const inputPesquisa = document.getElementById('pesquisa');
if (inputPesquisa) {
    inputPesquisa.addEventListener('input', function (e) {
        const termo = e.target.value.toLowerCase();
        const todosCards = document.querySelectorAll('.aba_animal');

        todosCards.forEach(function (card) {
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
botoesFiltro.forEach(function (botao) {
    botao.addEventListener('click', function () {
        const categoria = botao.textContent.trim().toLowerCase();
        const todosCards = document.querySelectorAll('.aba_animal');

        todosCards.forEach(function (card) {
            const tipoCard = card.getAttribute('data-tipo');

            if (categoria === 'todos') {
                card.style.display = 'flex';
            } else if (categoria === 'gatos' && tipoCard === 'gato') {
                card.style.display = 'flex';
            } else if (categoria === 'cães' && tipoCard === 'cao') {
                card.style.display = 'flex';
            } else {
                card.style.display = 'none';
            }
        });
    });
});

//7. Verificar se o usuário está logado ao solicitar adoção
document.addEventListener('click', function (e) {
    const botaoAdotar = e.target.closest('.botao_solicitacao');

    if (botaoAdotar) {
        // Verifica a variável que o PHP enviou no index.php
        if (typeof usuarioLogado !== 'undefined' && usuarioLogado === true) {
            // Usuário ESTÁ logado: pega o ID do animal e redireciona para solicitar.php
            const idAnimal = botaoAdotar.getAttribute('data_id');
            window.location.href = `solicitar.php?id=${idAnimal}`;
        } else {
            // Usuário NÃO está logado: abre a tela de login
            abrirTelaLogin();
            // Opcional: exibe um aviso dentro da janela de login
            const msgLogin = document.getElementById('msgLogin');
            if (msgLogin) {
                msgLogin.textContent = 'Faça login ou crie uma conta para adotar um animal.';
                msgLogin.style.color = '#AA336A';
            }
        }
    }
});


//8. sumir mensagen de sucesso na adoçao
const alertaMensagem = document.getElementById('alerta_mensagem');
if (alertaMensagem) {
    setTimeout(() => {
        alertaMensagem.style.display = 'none';
    }, 7000);
}
