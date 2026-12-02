<?php
session_start();
include 'conexao.php';


// Busca o ID e nome da pessoa logada
$email = $_SESSION['email'];
$resultadoPessoa = mysqli_query($conexao, "SELECT id, nome FROM pessoa WHERE email = '$email'");

if ($resultadoPessoa && mysqli_num_rows($resultadoPessoa) > 0) {
    $pessoa = mysqli_fetch_assoc($resultadoPessoa);
    $tutor_id = $pessoa['id'];
} else {
    header('Location: index.php');
    
}

// Pega o ID do animal pela URL
$animal_id = 0;

if (isset($_GET['id'])) {
    // Pega o ID do animal pela URL e transforma em inteiro 
    // para evitar SQL Injection
    $animal_id = intval($_GET['id']);
}$resultadoAnimal = mysqli_query($conexao, "SELECT * FROM animal WHERE id = $animal_id LIMIT 1");

if ($resultadoAnimal && mysqli_num_rows($resultadoAnimal) > 0) {
    $animal = mysqli_fetch_assoc($resultadoAnimal);
} else {
    echo "Animal não encontrado.";
    exit();
}

// Quando o formulário for enviado 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $observacao = $_POST['observacao'];
    $data_hoje = date('Y-m-d');
    $data_hora_agora = date('d/m/Y H:i');
    $status = 'Pendente';

    // Pega o ID do funcionário responsável pelo animal
    $funcionario_id = $animal['funcionario_ong_pessoa_id'];

    // Insere a solicitação de adoção
    $sqlSolicitacao = "INSERT INTO solicitacao (animal_id, data_solicitacao, funcionario_ong_pessoa_id, observacao, status, tutor_animal_pessoa_id) 
                       VALUES ($animal_id, '$data_hoje', $funcionario_id, '$observacao', '$status', $tutor_id)";
    
    if (mysqli_query($conexao, $sqlSolicitacao)) {

        // Pega o ID da solicitação recém criada
        $solicitacao_id = mysqli_insert_id($conexao);

        // Insere o primeiro evento na tabela de histórico
        $desc_curta = "Solicitação enviada";
        $desc_geral = "O tutor {$pessoa['nome']} iniciou o pedido de adoção para {$animal['nome']}.";
        
        $sqlEvento = "INSERT INTO eventos_solicitacao (solicitacao_id, data_hora_evento, descricao_curta, descricao_geral) 
                      VALUES ($solicitacao_id, '$data_hora_agora', '$desc_curta', '$desc_geral')";
        mysqli_query($conexao, $sqlEvento);

        // Redireciona de volta com mensagem de sucesso
        $_SESSION['mensagem'] = "Solicitação de adoção enviada com sucesso! Entraremos em contato pelo número informado";
        $_SESSION['corMensagem'] = "green";
        header('Location: index.php');
        exit();
    } else {
        $erro = "Erro ao registrar solicitação: " . mysqli_error($conexao);// Indica o erro
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solicitar Adoção - <?php echo $animal['nome']; ?></title>
    <link rel="stylesheet" href="css/solicitar.css">
</head>

<body>
    <div>
        <h2>Confirmar solicitação de adoção</h2>
        <div class="infos">
            <p>Animal:<?php echo $animal['nome']; ?> (<?php echo $animal['raca']; ?>)</p>
            <p>Solicitante: <?php echo $pessoa['nome']; ?></p>
        </div>

        <?php if (isset($erro)) { ?>
            <p style="color:red;"><?php echo $erro; ?></p>
        <?php } ?>

        <form method="POST" action="solicitar.php?id=<?php echo $animal['id']; ?>" class="form_solicitar">
            <label class="sugestao" for="observacao">Por que você gostaria de adotar este animal? (Opcional)</label>
            <textarea name="observacao" id="observacao" rows="4" class="observacaoBloco"></textarea>
            <button type="submit" class="botao_solicitacao">Confirmar Pedido</button>
            <a href="index.php" style="display:block; text-align:center; margin-top:10px;">Cancelar</a>
        </form>
    </div>
</body>

</html>

<?php
mysqli_close($conexao);
?>