<?php
session_start();
include "conexao.php";

$nome = $_POST['nomeC'] ?? '';
$cpf = $_POST['cpfC'] ?? '';
$email = $_POST['emailC'] ?? '';
$contato = $_POST['contato'] ?? '';
$endereco = $_POST['endereco'] ?? '';
$senha = $_POST['senhaC'] ?? '';
$senha2 = $_POST['senhaC2'] ?? '';

if ($senha !== $senha2) {
    die("As senhas não coincidem!");
}

$senhaHash = password_hash($senha, PASSWORD_DEFAULT);

// 1. Insere na tabela PESSOA usando prepared statement (?)
$sqlPessoa = "INSERT INTO pessoa (cpf, email, nome, senha, tipo) VALUES (?, ?, ?, ?, 'comum')";
$stmtPessoa = mysqli_prepare($conexao, $sqlPessoa);
mysqli_stmt_bind_param($stmtPessoa, "ssss", $cpf, $email, $nome, $senhaHash);

if (mysqli_stmt_execute($stmtPessoa)) {
    // 2. Pega o ID da pessoa que acabou de ser cadastrada
    $pessoa_id = mysqli_insert_id($conexao);

    // 3. Insere na tabela TUTOR_ANIMAL usando o ID gerado
    $sqlTutor = "INSERT INTO tutor_animal (pessoa_id, contato, endereco) VALUES (?, ?, ?)";
    $stmtTutor = mysqli_prepare($conexao, $sqlTutor);
    mysqli_stmt_bind_param($stmtTutor, "iss", $pessoa_id, $contato, $endereco);

    if (mysqli_stmt_execute($stmtTutor)) {
        $_SESSION['mensagem'] = "Cadastro realizado com sucesso! Faça login para continuar.";
        $_SESSION['corMensagem'] = "green";
        header("Location: index.php");
        exit;
    } else {
        echo "Erro ao cadastrar dados do tutor: " . mysqli_error($conexao);
    }
} else {
    echo "Erro ao cadastrar pessoa: " . mysqli_error($conexao);
}

mysqli_close($conexao);
?>