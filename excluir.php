<?php
session_start();
include('conexao.php');

$id = isset($_GET['id']) ? $_GET['id'] : null;

if (empty($id)) {
    $_SESSION['erro'] = "ID do animal não fornecido.";
    header("Location: listar.php");
    exit();
}

// 1. Apaga os eventos das solicitações desse animal
mysqli_query($conexao, "DELETE FROM eventos_solicitacao WHERE solicitacao_id IN (SELECT id FROM solicitacao WHERE animal_id = $id)");

// 2. Apaga as solicitações desse animal
mysqli_query($conexao, "DELETE FROM solicitacao WHERE animal_id = $id");

// 3. Apaga o vínculo de representante (adoção) desse animal
mysqli_query($conexao, "DELETE FROM representante WHERE animal_id = $id");

// 4. Apaga o animal sem erro de chave estrangeira
mysqli_query($conexao, "DELETE FROM animal WHERE id = $id");


// sql para excluir registro no banco
$sql = "DELETE FROM animal WHERE id = $id";

if (mysqli_query($conexao, $sql)) {
    $_SESSION['msg'] = "Animal excluído com sucesso.";
} else {
    $_SESSION['erro'] = "Ocorreu um erro: " . mysqli_error($conexao);
}

mysqli_close($conexao);

if (isset($_GET['ajax'])) {
    echo "ok";
    exit();
}

header("Location: listar.php");
exit();
?>