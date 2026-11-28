<?php
session_start();
include 'conexao.php';

//apenas funcionários da ONG
if (!isset($_SESSION['email']) || !isset($_SESSION['usuario_tipo']) || $_SESSION['usuario_tipo'] !== 'funcionario') {
    header('Location: index.php');
    exit;
}

$solicitacao_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

//busca dados do funcionário logado
$emailFunc = $_SESSION['email'];
$func = mysqli_fetch_assoc(mysqli_query($conexao, "SELECT id, nome FROM pessoa WHERE email = '$emailFunc' LIMIT 1"));

//busca os detalhes da solicitação, do animal e do tutor
$sqlSol = "SELECT s.*, a.nome AS animal_nome, a.raca, p.nome AS tutor_nome, p.email AS tutor_email, t.contato
           FROM solicitacao s
           INNER JOIN animal a ON s.animal_id = a.id
           INNER JOIN pessoa p ON s.tutor_animal_pessoa_id = p.id
           LEFT JOIN tutor_animal t ON p.id = t.pessoa_id
           WHERE s.id = $solicitacao_id LIMIT 1";
$sol = mysqli_fetch_assoc(mysqli_query($conexao, $sqlSol));

if (!$sol) {
    echo "Solicitação não encontrada.";
    exit;
}

// Quando o funcionário adicionar um novo evento/comentário
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['descricao_curta'])) {
    $desc_curta = mysqli_real_escape_string($conexao, $_POST['descricao_curta']);
    $desc_geral = mysqli_real_escape_string($conexao, $_POST['descricao_geral']);
    $data_hora = date('d/m/Y H:i');

    // Vincula o funcionário à solicitação caso ainda esteja NULL
    mysqli_query($conexao, "UPDATE solicitacao SET funcionario_ong_pessoa_id = {$func['id']} WHERE id = $solicitacao_id AND funcionario_ong_pessoa_id IS NULL");

    // Insere o evento na tabela eventos_solicitacao
    $sqlInsert = "INSERT INTO eventos_solicitacao (solicitacao_id, data_hora_evento, descricao_curta, descricao_geral) 
                  VALUES ($solicitacao_id, '$data_hora', '$desc_curta', '$desc_geral')";
    mysqli_query($conexao, $sqlInsert);

    header("Location: eventos.php?id=$solicitacao_id");
    exit;
}

// Busca todos os eventos dessa solicitação
$sqlEventos = "SELECT * FROM eventos_solicitacao WHERE solicitacao_id = $solicitacao_id ORDER BY id DESC";
$resEventos = mysqli_query($conexao, $sqlEventos);
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acompanhamento da adoção #<?php echo $solicitacao_id; ?></title>
    <link rel="stylesheet" href="css/eventos.css">
</head>

<body>
    <div class="bloco_eventos">
        <div class="topo">
            <h2>Acompanhamento da solicitação #<?php echo $solicitacao_id; ?></h2>
            <a href="solicitacoes.php" class="voltar">← Voltar às Solicitações</a>
        </div>

        <div class="resumo">
            <div>
                <p><strong>Animal:</strong> <?php echo $sol['animal_nome']; ?> (<?php echo $sol['raca']; ?>)</p>
                <p><strong>Status Atual:</strong> <span class="status"><?php echo $sol['status']; ?></span></p>
            </div>
            <div>
                <p><strong>Tutor:</strong> <?php echo $sol['tutor_nome']; ?></p>
                <p><strong>Contato:</strong> <?php echo $sol['contato'] ?? 'Não informado'; ?> |
                    <?php echo $sol['tutor_email']; ?></p>
            </div>
        </div>

        <!-- Formulário para o funcionário registrar etapas até a entrega -->
        <form method="POST" class="formulario_evento">
            <h3>Adicionar nova atualização / Etapa</h3>

            <label for="descricao_curta">Nome da etapa (Ex: Entrevista realizada, Visita agendada, Animal
                entregue)</label>
            <input type="text" name="descricao_curta" id="descricao_curta" required placeholder="Resumo da etapa...">

            <label for="descricao_geral">Observações e detalhes (Registrado por: <?php echo $func['nome']; ?>)</label>
            <textarea name="descricao_geral" id="descricao_geral" rows="3" required
                placeholder="Descreva os detalhes da conversa, documentos conferidos ou entrega do pet..."></textarea>

            <button type="submit" class="salvar">Registrar Evento</button>
        </form>

        <!-- Linha do tempo -->
        <div class="timeline">
            <h3>Histórico de Eventos</h3>
            <?php if (mysqli_num_rows($resEventos) == 0): ?>
                <p class="vazio">Nenhum evento registrado ainda.</p>
            <?php else: ?>
                <?php while ($ev = mysqli_fetch_assoc($resEventos)): ?>
                    <div class="evento">
                        <div class="evento_cabecalho">
                            <strong><?php echo htmlspecialchars($ev['descricao_curta']); ?></strong>
                            <span><?php echo htmlspecialchars($ev['data_hora_evento']); ?></span>
                        </div>
                        <p><?php echo nl2br(htmlspecialchars($ev['descricao_geral'])); ?></p>
                    </div>
                <?php endwhile; ?>
            <?php endif; ?>
        </div>
    </div>
</body>

</html>