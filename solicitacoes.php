<?php
session_start();
include 'conexao.php';

// Verifica se é funcionário
if (!isset($_SESSION['usuario_tipo']) || $_SESSION['usuario_tipo'] != 'funcionario') {
    header('Location: index.php');
    exit;
}

// Pega o ID do funcionário logado
$emailFunc = $_SESSION['email'];
$resFunc = mysqli_query($conexao, "SELECT id FROM pessoa WHERE email = '$emailFunc'");
$func = mysqli_fetch_assoc($resFunc);
$func_id = $func['id'];

// Quando clicar em Aprovar ou Recusar
if (isset($_POST['acao'])) {
    $id = $_POST['solicitacao_id'];
    $acao = $_POST['acao'];
    $hoje = date('Y-m-d');

    if ($acao == 'aprovar') {
        // Atualiza o status para Aprovada
        mysqli_query($conexao, "UPDATE solicitacao SET status = 'Aprovada', funcionario_ong_pessoa_id = $func_id WHERE id = $id");

        // Pega o animal e o tutor para salvar na tabela representante
        $resSol = mysqli_query($conexao, "SELECT animal_id, tutor_animal_pessoa_id FROM solicitacao WHERE id = $id");
        $sol = mysqli_fetch_assoc($resSol);
        $animal_id = $sol['animal_id'];
        $tutor_id = $sol['tutor_animal_pessoa_id'];

        mysqli_query($conexao, "INSERT INTO representante (animal_id, data_inicio, fun_ong_pessoa_id, tutor_animal_pessoa_id) 
                                VALUES ($animal_id, '$hoje', $func_id, $tutor_id)");
    } else {
        // Atualiza o status para Recusada
        mysqli_query($conexao, "UPDATE solicitacao SET status = 'Recusada', funcionario_ong_pessoa_id = $func_id WHERE id = $id");
    }

    header('Location: solicitacoes.php');
    exit;
}

// Busca todas as solicitações para mostrar na tabela
$sql = "SELECT s.*, a.nome AS animal_nome, a.raca, p.nome AS tutor_nome, p.email, t.contato
        FROM solicitacao s
        INNER JOIN animal a ON s.animal_id = a.id
        INNER JOIN pessoa p ON s.tutor_animal_pessoa_id = p.id
        LEFT JOIN tutor_animal t ON p.id = t.pessoa_id
        ORDER BY s.id DESC";

$resultado = mysqli_query($conexao, $sql);
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solicitações de Adoção</title>
    <link rel="stylesheet" href="css/solicitacoes.css">
</head>

<body>
    <div style="width: 95%; max-width: 1150px; margin: 30px auto; border: 2px solid #882850; border-radius: 8px; padding: 10px; background-color: azure;">
        <h2>Solicitações de adoção</h2>
        <button class="voltar">
            <a href="index.php">Voltar para o início</a>
        </button>
        <br><br>

        <table border="1" cellpadding="10" cellspacing="0" style="width: 100%; background-color:#ffffff;">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Data</th>
                    <th>Animal</th>
                    <th>Interessado</th>
                    <th>Contato / Email</th>
                    <th>Observação</th>
                    <th>Status</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($resultado)) { ?>
                    <tr>
                        <td style="background-color: #dfeac2; color: #882854;"><?php echo $row['id']; ?></td>
                        <td><?php echo $row['data_solicitacao']; ?></td>
                        <td><?php echo $row['animal_nome']; ?> (<?php echo $row['raca']; ?>)</td>
                        <td><?php echo $row['tutor_nome']; ?></td>
                        <td><?php echo $row['contato']; ?><br><?php echo $row['email']; ?></td>
                        <td><?php echo $row['observacao']; ?></td>
                        <td><strong><?php echo $row['status']; ?></strong></td>
                        <td>
                            <div class="status">
                                <a href="eventos.php?id=<?php echo $row['id']; ?>" class="historico">Histórico</a>

                                <?php if ($row['status'] == 'Pendente') { ?>
                                    <form method="POST" class="form_acoes">
                                        <input type="hidden" name="solicitacao_id" value="<?php echo $row['id']; ?>">
                                        <button type="submit" name="acao" value="aprovar" class="aprovar">Aprovar</button>
                                        <button type="submit" name="acao" value="recusar" class="recusar">Recusar</button>
                                    </form>
                                <?php } else { ?>
                                    <span class="texto_finalizada">Finalizada</span>
                                <?php } ?>
                            </div>
                        </td>

                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</body>

</html>