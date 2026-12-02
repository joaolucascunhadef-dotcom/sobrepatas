<?php
// Inicia a sessão para conseguir ler os dados do usuário logado
session_start();

// Inclui o arquivo de conexão com o banco de dados MySQL
include 'conexao.php';

// Pega o ID da solicitação que veio na URL e usa intval para garantir que seja um número inteiro seguro
$solicitacao_id = intval($_GET['id'] ?? 0);

// Pega o e-mail do funcionário que está guardado na sessão atual
$emailFunc = $_SESSION['email'];

// Busca no banco de dados o ID e o nome do funcionário usando o e-mail da sessão
$resultadoFunc = mysqli_query($conexao, "SELECT id, nome FROM pessoa WHERE email = '$emailFunc' LIMIT 1");
$func = mysqli_fetch_assoc($resultadoFunc);

// Faz uma consulta complexa (com JOINs) para juntar os dados da solicitação, do animal, do tutor e do contato
$sqlSolicitacao = "SELECT s.*, a.nome AS animal_nome, a.raca, p.nome AS tutor_nome, p.email AS tutor_email, t.contato
           FROM solicitacao s
           INNER JOIN animal a ON s.animal_id = a.id
           INNER JOIN pessoa p ON s.tutor_animal_pessoa_id = p.id
           LEFT JOIN tutor_animal t ON p.id = t.pessoa_id
           WHERE s.id = $solicitacao_id LIMIT 1";
$resultadoSolic = mysqli_query($conexao, $sqlSolicitacao);
$solicitacao = mysqli_fetch_assoc($resultadoSolic);

// Se não encontrar nenhuma solicitação com esse ID, exibe uma mensagem de erro e para o script
if (!$solicitacao) {
    echo "Solicitação não encontrada.";
    exit();
}

// Verifica se o formulário foi enviado via POST e se o campo 'descricao_curta' foi preenchido
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['descricao_curta'])) {
    $desc_curta = $_POST['descricao_curta'];
    $desc_geral = $_POST['descricao_geral'];
    $data_hora = date('d/m/Y H:i'); // Pega a data e hora atuais no formato brasileiro

    // Vincula o funcionário logado à solicitação caso o campo ainda esteja vazio (NULL)
    mysqli_query($conexao, "UPDATE solicitacao SET funcionario_ong_pessoa_id = {$func['id']} WHERE id = $solicitacao_id AND funcionario_ong_pessoa_id IS NULL");

    // Insere um novo evento/histórico vinculado a esta solicitação
    $sqlInsert = "INSERT INTO eventos_solicitacao (solicitacao_id, data_hora_evento, descricao_curta, descricao_geral) 
                  VALUES ($solicitacao_id, '$data_hora', '$desc_curta', '$desc_geral')";
    mysqli_query($conexao, $sqlInsert);

    // Redireciona de volta para a mesma página para atualizar a lista de eventos
    header("Location: eventos.php?id=$solicitacao_id");
    exit();
}

// Busca todos os eventos cadastrados para esta solicitação, do mais recente para o mais antigo
$resultadoEventos = mysqli_query($conexao, "SELECT * FROM eventos_solicitacao WHERE solicitacao_id = $solicitacao_id ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acompanhamento da adoção #<?php echo $solicitacao_id; ?></title>
    <link rel="stylesheet" href="css/eventos.css">
</head>

<body>
    <div class="bloco_eventos">
        <!-- Cabeçalho com o ID da solicitação e botão de voltar -->
        <div class="topo">
            <h2>Acompanhamento da solicitação #<?php echo $solicitacao_id; ?></h2>
            <a href="solicitacoes.php" class="voltar">← Voltar às Solicitações</a>
        </div>

        <!-- Bloco de resumo com informações do animal e do tutor -->
        <div class="resumo">
            <div>
                <!-- Exibe o nome e a raça do animal -->
                <p>Animal: <?php echo $solicitacao['animal_nome']; ?> (<?php echo $solicitacao['raca']; ?>)</p>
                <!-- Exibe o status atual da solicitação -->
                <p>Status Atual: <span class="status"><?php echo $solicitacao['status']; ?></span></p>
            </div>
            <div>
                <!-- Exibe o nome, contato e e-mail do tutor -->
                <p><strong>Tutor:</strong> <?php echo $solicitacao['tutor_nome']; ?></p>
                <p><strong>Contato:</strong> <?php echo $solicitacao['contato'] ?? 'Não informado'; ?> | <?php echo $solicitacao['tutor_email']; ?></p>
            </div>
        </div>

        <!-- Formulário onde o funcionário registra novas etapas da adoção -->
        <form method="POST" class="formulario_evento">
            <h3>Adicionar nova atualização / Etapa</h3>

            <label for="descricao_curta">Nome da etapa (Ex: Entrevista realizada, Visita agendada, Animal entregue)</label>
            <input type="text" name="descricao_curta" id="descricao_curta" required placeholder="Resumo da etapa...">

            <label for="descricao_geral">Observações e detalhes (Registrado por: <?php echo $func['nome']; ?>)</label>
            <textarea name="descricao_geral" id="descricao_geral" rows="3" required placeholder="Descreva os detalhes da conversa, documentos conferidos ou entrega do pet..."></textarea>

            <button type="submit" class="salvar">Registrar Evento</button>
        </form>

        <!-- Seção da linha do tempo com o histórico de eventos -->
        <div class="timeline">
            <h3>Histórico de Eventos</h3>
            <?php 
            // Verifica se existem eventos cadastrados para esta solicitação
            if (mysqli_num_rows($resultadoEventos) == 0) { 
            ?>
                <p class="vazio">Nenhum evento registrado ainda.</p>
            <?php 
            } else { 
                // Loop para exibir cada evento encontrado na tabela
                while ($evento = mysqli_fetch_assoc($resultadoEventos)) { 
            ?>
                    <div class="evento">
                        <div class="evento_cabecalho">
                            <!-- Exibe o título curto do evento de forma segura contra XSS -->
                            <strong><?php echo htmlspecialchars($evento['descricao_curta']); ?></strong>
                            <!-- Exibe a data e hora em que o evento ocorreu -->
                            <span><?php echo htmlspecialchars($evento['data_hora_evento']); ?></span>
                        </div>
                        <!-- Exibe a descrição detalhada preservando quebras de linha -->
                        <p><?php echo nl2br(htmlspecialchars($evento['descricao_geral'])); ?></p>
                    </div>
            <?php 
                } 
            } 
            ?>
        </div>
    </div>
</body>

</html>

<?php
mysqli_close($conexao);
?>