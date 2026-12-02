<?php
session_start();
include 'conexao.php';



// Limpa da sessão para não repetir ao recarregar ]

// Verifica se o usuário está logado
$logado = 'false';
if (isset($_SESSION['email'])) {
    $logado = 'true';
}

// Verifica se é funcionário
$logFuncionario = 'false';
if (isset($_SESSION['usuario_tipo']) && $_SESSION['usuario_tipo'] == 'funcionario') {
    $logFuncionario = 'true';
}


$sql = "SELECT a.*, t.nome AS tipo_nome
FROM animal a
LEFT JOIN tipo_animal t ON a.tipo_animal_id = t.id
WHERE a.id NOT IN (SELECT animal_id FROM representante WHERE data_fim IS NULL)
ORDER BY a.id DESC";

//Guarda as informações do banco de dados na variável $resultado
$resultado = mysqli_query($conexao, $sql);

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sobre Patas - Adoção de Animais</title>
    <link rel="stylesheet" href="css/index.css">


</head>

<body>

    <div class="pagina">
        <header class="banner">
            <?php
            // Pega a mensagem da sessão
            $mensagem = '';
            if (isset($_SESSION['mensagem'])) {
                $mensagem = $_SESSION['mensagem'];
            }

            $corMensagem = '';
            if (isset($_SESSION['corMensagem'])) {
                $corMensagem = $_SESSION['corMensagem'];
            }

            // Limpa a sessão para não repetir
            unset($_SESSION['mensagem']);
            unset($_SESSION['corMensagem']);

            // Verifica se a mensagem não está vazia
            if ($mensagem != '') {
                if ($corMensagem == 'green') {
                    $corTexto = '#28a745';
                } else {
                    $corTexto = '#dc3545';
                } ?>

                <div id="alerta_mensagem" class="alerta_sucesso"
                    style="background-color: white; color: <?php echo $corTexto; ?>; border-radius: 4px;">
                    <?php echo $mensagem; ?>
                </div>
            <?php } ?>


            <div class="login_area">
                <img class="pata" src="uploads/pata.png" alt="Logo pata">
                <h1 class="titulo">Sobre patas</h1>
            </div>

            <?php
            if ($logado == 'true') {
                echo '<a href="logout.php" id="sair" class="sair">Sair</a>';
            } else {
                echo '<a href="#" id="login" class="login">Login</a>';
            }
            ?>
        </header>



        </header>
        <section class="frase">
            <h1 class="titulo2">Todo animal merece um lar.</h1>
            <p class="subtitulo2">Conectamos animais abandonados a famílias amorosas</p>
        </section>

        <section class="visualizar_animais">
            <div class="container_filtros">
                <h2 class="tituloPrincipal">Animais disponíveis</h2>

                <div class="buscar">
                    <input class="pesquisa" type="text" name="pesquisa" id="pesquisa"
                        placeholder="Buscar por nome ou raça">

                    <div class="botoesFiltro">
                        <button class="tipos">Todos</button>
                        <button class="tipos">Gatos</button>
                        <button class="tipos">Cães</button>
                    </div>
                </div>
            </div>
        </section>


        <div class="grade_animais">
            <?php
            //Pega cada animal no banco de dados e guarda as informações na variável $animal, 
            // o while permite que faça isso ate que não haja mais animais no banco de dados
            
            //o mysqli_fetch_assoc($resultado) pega cada linha do resultado da consulta SQL e a transforma em um array associativo,
            // onde os nomes das colunas se tornam as chaves do array (nome,raça,foto, sexo, id)
            while ($animal = mysqli_fetch_assoc($resultado)) {

                // Define o tipo antes de abrir a div para poder comparar
                $tipo = 'cao';
                if ($animal['tipo_nome'] == 'Gato') {
                    $tipo = 'gato';
                }
                ?>
                <!--  // o 'tipo_animal'é definido pelo tipo do animal no banco de dados,
                // isso para cada animal, para que o filtro funcione corretamente -->

                <div class="aba_animal" tipo_animal="<?php echo $tipo; ?>">

                    <?php
                    //verifica se o funcionário está logado, 
                    // se sim, mostra o botão de excluir animal (restrito a funcionários)
                    if ($logFuncionario == 'true') {
                        //o botão de excluir animal é um link para a página excluir.php, passando o id do animal como parâmetro na URL
                        echo '<a href="excluir.php?id=' . $animal['id'] . '" class="botao_excluir" title="Excluir">X</a>';
                    }
                    ?>
                    <!--//define a foto do animal, pegando o caminho da foto no banco de dados -->
                    <img class="foto_animal" src="<?php echo $animal['foto']; ?>" alt="Foto do animal">

                    <div class="info_animal">

                        <div class="info_aba">
                            <!--//define o nome do animal -->
                            <h3 class="nome_animal"><?php echo $animal['nome']; ?></h3>

                            <!--//define o botão de favoritar, com o id do animal como id do botão -->
                            <!--ex:fav_7 (7 é o id)-->
                            <button type="button" class="botao_favorito" id="fav_<?php echo $animal['id']; ?>"
                                title="Favoritar">
                                <img src="uploads/estrela.png" alt="Favoritar">
                            </button>
                        </div>

                        <!--Organização das informações do animal, pegando os dados do banco de dados-->
                        <p class="raca_animal"><?php echo $animal['raca']; ?></p>
                        <p class="descricao_animal"><?php echo $animal['descricao']; ?></p>
                        <p class="idade_animal"><?php echo $animal['idade']; ?></p>
                        <p class="sexo_animal"><?php echo $animal['sexo']; ?></p>


                        <!--Botão de solicitar adoção, que redireciona para a página solicitar.php,
                         passando o id do animal como parâmetro na URL-->
                        <button class="botao_solicitacao" id_animal="<?php echo $animal['id']; ?>">
                            Quero Adotar
                        </button>

                    </div>
                </div>

                <?php
            }
            ?>
        </div>

        <?php
        // Verifica se o usuário é um funcionário da ONG para exibir o painel administrativo        
        if ($logFuncionario == 'true') { ?>
            <div class="painelOng">
                <h1>Gerências administrativas</h1>
                <br>
                <br>
                <div class="opcONG">
                    <a href="criar.php">Adicionar animais</a>

                    <a href="listar.php">Listar animais</a>

                    <a href="editar.php">Editar dados dos animais</a>

                    <a href="solicitacoes.php">Solicitações de adoção</a> <!-- Novo link -->

                </div>


            <?php } ?>

            <footer>
                <div class="rodape">
                    <p>Sobre Patas</p>

                </div>
            </footer>

        </div>

        <!--Bloco do porque adotar um animalzinho -->
        <div class="porque_adotar">
            <h2 class="titulo_porque">Por que adotar?</h2>

            <div class="card_porque">
                <img src="uploads/moca.png" alt="Mulher abraçando um cachorro" class="img_porque">
                <div class="texto_porque">
                    <p class="destaque_porque">Nesse exato momento,</p>
                    <p>existem milhares de doguinhos e gatinhos esperando um humano para chamar de seu.</p>
                </div>
            </div>


            <div class="card_porque">
                <img src="uploads/moco.png" alt="Homem fazendo carinho em um gato" class="img_porque">
                <div class="texto_porque">
                    <p class="destaque_porque">E não há recompensa maior</p>
                    <p>do que vê-los se tornando aquela coisinha alegre e saudável depois de uma boa dose de cuidado e
                        carinho.</p>
                </div>
            </div>

            <div class="card_porque">
                <img src="uploads/moca2.png" alt="Moça com cachorro" class="img_porque">
                <div class="texto_porque">
                    <p class="destaque_porque">Pensando bem, a pergunta é outra:</p>
                    <p>se você pode mudar o destino de um animal de rua, por que não faria isso?</p>
                </div>
            </div>
        </div>

        <!--Formulário de login -->
        <div id="tela">
            <form id="formLogin" method="POST" action="login.php">
                <div class="fazerLogin">
                    <button  type="button" id="sairLogin">X</button>
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" required>

                    <label for="senha">Senha:</label>
                    <input type="password" id="senha" name="senha" required>

                    <button class="loginOK" title="loginOK" name="loginOK">Pronto</button>
                    <button type="button" class="criar_contaTutor" name="criar_contaTutor" title="Criar Conta">Criar
                        conta</button>
                    <p id="msgLogin"> </p>
                </div>
            </form>

            <!--Formulário de cadastro -->
            <form method="POST" action="cadastrar.php">
                <div class="criarConta">
                    <button type="button" id="sairConta">X</button>


                    <label for="nomeC">Nome:</label>
                    <input type="text" id="nomeC" name="nomeC" required>

                    <label for="cpfC">CPF (00000000000):</label>
                    <input type="text" id="cpfC" name="cpfC" required>

                    <label for="emailC">Email:</label>
                    <input type="email" id="emailC" name="emailC" required>

                    <label for="contato">Contato:</label>
                    <input type="text" id="contato" name="contato" required>

                    <label for="endereco">Endereço:</label>
                    <input type="text" id="endereco" name="endereco" required>

                    <label for="senhaC">Senha:</label>
                    <input type="password" class="senhaC" name="senhaC" required>

                    <label for="senhaC2">Confirme sua senha:</label>
                    <input type="password" class="senhaC2" name="senhaC2" required>

                    <button type="submit" class="botaoConta" title="botaoConta">Criar conta</button>

                </div>
            </form>
        </div>

        <?php
        // Define o valor padrão como 'false'
        $temMensagemJS = 'false';

        // Se a mensagem não estiver vazia, muda para 'true'
        if (!empty($mensagem)) {
            $temMensagemJS = 'true';
        }
        ?>

        <script></script>

        <script>
            // Variáveis para o JavaScript saber se o usuário está logado e se é funcionário
            const usuarioLogado = <?php echo $logado; ?>; //true ou false, dependendo se o usuário está logado
            const logFuncionario = <?php echo $logFuncionario; ?>;
            const temMensagem = <?php echo $temMensagemJS; ?>;
        </script>

        <script src="adocao.js"></script>

</body>

</html>