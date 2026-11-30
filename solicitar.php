<?php
session_start();
include 'conexao.php';

// 1. Garante que o usuário está logado
if (!isset($_SESSION['email'])) {
    header('Location: index.php');
    exit;
}

// 2. Busca o ID da pessoa logada através do email da sessão
$email = $_SESSION['email'];
$sqlPessoa = "SELECT id, nome FROM pessoa WHERE email = '$email' LIMIT 1";
$resPessoa = mysqli_query($conexao, $sqlPessoa);
$pessoa = mysqli_fetch_assoc($resPessoa);
$tutor_id = $pessoa['id'];

// 3. Pega o ID do animal pela URL (?id=...)
$animal_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$sqlAnimal = "SELECT * FROM animal WHERE id = $animal_id LIMIT 1";
$resAnimal = mysqli_query($conexao, $sqlAnimal);
$animal = mysqli_fetch_assoc($resAnimal);

if (!$animal) {
    echo "Animal não encontrado.";
    exit;
}

// 4. Quando o usuário confirmar o formulário (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $observacao = mysqli_real_escape_string($conexao, $_POST['observacao']);
    $data_hoje = date('Y-m-d');
    $data_hora_agora = date('d/m/Y H:i');
    $status = 'Pendente';

    // Pega o ID do funcionário que cadastrou o animal
    $funcionario_id = intval($animal['funcionario_ong_pessoa_id']);

    // Insere na tabela SOLICITACAO vinculando ao funcionário responsável pelo animal
    $sqlSolicitacao = "INSERT INTO solicitacao (animal_id, data_solicitacao, funcionario_ong_pessoa_id, observacao, status, tutor_animal_pessoa_id) 
                       VALUES ($animal_id, '$data_hoje', $funcionario_id, '$observacao', '$status', $tutor_id)";

    if (mysqli_query($conexao, $sqlSolicitacao)) {
        // Pega o ID da solicitação que acabou de ser criada
        $solicitacao_id = mysqli_insert_id($conexao);

        // Insere o primeiro evento na tabela EVENTOS_SOLICITACAO
        $desc_curta = "Solicitação enviada";
        $desc_geral = "O tutor {$pessoa['nome']} iniciou o pedido de adoção para {$animal['nome']}.";
        
        $sqlEvento = "INSERT INTO eventos_solicitacao (solicitacao_id, data_hora_evento, descricao_curta, descricao_geral) 
                      VALUES ($solicitacao_id, '$data_hora_agora', '$desc_curta', '$desc_geral')";
        mysqli_query($conexao, $sqlEvento);

        // Redireciona de volta com mensagem de sucesso
        $_SESSION['mensagem'] = "Solicitação de adoção enviada com sucesso! Entraremos em contato pelo número informado";
        $_SESSION['corMensagem'] = "green";
        header('Location: index.php');
        exit;
    } else {
        $erro = "Erro ao registrar solicitação: " . mysqli_error($conexao);
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solicitar Adoção - <?php echo $animal['nome']; ?></title>
    <link rel="stylesheet" href="css/solicitar.css">
</head>
<body>
    <div>
        <h2>Confirmar solicitação de adoção</h2>
        <div class="infos">
        <p><strong>Animal:</strong> <?php echo $animal['nome']; ?> (<?php echo $animal['raca']; ?>)</p>
        <p><strong>Solicitante:</strong> <?php echo $pessoa['nome']; ?></p>
</div>
        <?php if (isset($erro)) echo "<p style='color:red;'>$erro</p>"; ?>

        <form method="POST" action="solicitar.php?id=<?php echo $animal['id']; ?>" class="form_solicitar">
            <label class="sugestao" for="observacao">Por que você gostaria de adotar este animal? (Opcional)</label>
            <textarea name="observacao" id="observacao" rows="4" class="observacaoBloco"></textarea>
            <button type="submit" class="botao_solicitacao">Confirmar Pedido</button>
            <a href="index.php" style="display:block; text-align:center; margin-top:10px;">Cancelar</a>
        </form>
    </div>
</body>
</html>
