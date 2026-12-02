<?php
session_start();
include "conexao.php";

// Pega o ID do funcionário logado 
$emailFunc = $_SESSION['email'];
$resltadoFunc = mysqli_query($conexao, "SELECT id FROM pessoa WHERE email = '$emailFunc'");

if ($resltadoFunc && mysqli_num_rows($resltadoFunc) > 0) {
    $func = mysqli_fetch_assoc($resltadoFunc);
    $func_id = $func['id'];
} else {
    header('Location: index.php');
    exit();
}

// Quando o funcionário clica em aprovar ou recusar
if (isset($_POST['acao']) && isset($_POST['solicitacao_id'])) {
    $id = intval($_POST['solicitacao_id']);
    $acao = $_POST['acao'];
    $data = date('Y-m-d');

    // Pega o ID do animal associado a esta solicitação
    $resultadoSolic = mysqli_query($conexao, "SELECT animal_id, tutor_animal_pessoa_id FROM solicitacao WHERE id = $id");
    
    if ($resultadoSolic && mysqli_num_rows($resultadoSolic) > 0) {
        $solic = mysqli_fetch_assoc($resultadoSolic);
        $animal_id = $solic['animal_id'];
        $tutor_id = $solic['tutor_animal_pessoa_id'];

        if ($acao == 'aprovar') {
            // Atualiza o status da solicitação para Aprovada
            mysqli_query($conexao, "UPDATE solicitacao SET status = 'Aprovada', funcionario_ong_pessoa_id = $func_id WHERE id = $id");

            // Insere na tabela representante
            mysqli_query($conexao, "INSERT INTO representante (animal_id, data_inicio, fun_ong_pessoa_id, tutor_animal_pessoa_id) 
                                    VALUES ($animal_id, '$data', $func_id, $tutor_id)");
        } else {
            // Atualiza o status da solicitação para Recusada
            mysqli_query($conexao, "UPDATE solicitacao SET status = 'Recusada', funcionario_ong_pessoa_id = $func_id WHERE id = $id");
        }
    }

    header('Location: solicitacoes.php');
    exit();
}

// Busca apenas as solicitações que estão Pendentes (assim já somem da tela após aprovadas/recusadas)
$sql = "SELECT s.*, a.nome AS animal_nome, a.raca, p.nome AS tutor_nome, p.email, t.contato
        FROM solicitacao s
        INNER JOIN animal a ON s.animal_id = a.id
        INNER JOIN pessoa p ON s.tutor_animal_pessoa_id = p.id
        LEFT JOIN tutor_animal t ON p.id = t.pessoa_id
        WHERE s.status = 'Pendente'
        ORDER BY s.id DESC";

$resultado = mysqli_query($conexao, $sql);
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solicitações de Adoção</title>
    <link rel="stylesheet" href="css/solicitacoes.css">
</head>

<body>
    <div style="width: 95%; max-width: 1150px; margin: 30px auto; border: 2px solid #882850; border-radius: 8px; padding: 25px; background-color: #ffffff;">
        <h2>Solicitações de adoção</h2>
        <a href="index.php" class="voltar">Voltar para o início</a>
        <br><br>

        <table>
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
                <?php
                if ($resultado && mysqli_num_rows($resultado) > 0) {
                    while ($linha = mysqli_fetch_assoc($resultado)) { 
                ?>
                    <tr>
                        <td><?php echo $linha['id']; ?></td>
                        <td><?php echo $linha['data_solicitacao']; ?></td>
                        <td><?php echo $linha['animal_nome']; ?></td>
                        <td><?php echo $linha['tutor_nome']; ?></td>
                        <td><?php echo ($linha['contato'] ?? 'Não informado') . ' | ' . $linha['email']; ?></td>
                        <td><?php echo $linha['observacao']; ?></td>
                        <td><span class="status"><?php echo $linha['status']; ?></span></td>
                        <td>
                            <div class="form_acoes">
                                <a href="eventos.php?id=<?php echo $linha['id']; ?>" class="historico">Histórico</a>
                                
                                <form method="POST" style="display:inline; margin:0;">
                                    <input type="hidden" name="solicitacao_id" value="<?php echo $linha['id']; ?>">
                                    <button type="submit" name="acao" value="aprovar" class="aprovar">Aprovar</button>
                                    <button type="submit" name="acao" value="recusar" class="recusar">Recusar</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php 
                    }
                } else {
                    echo "<tr><td colspan='8' style='text-align:center;'>Nenhuma solicitação encontrada.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>

</html>

<?php
mysqli_close($conexao);
?>