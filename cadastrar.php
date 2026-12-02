<?php
session_start();
include "conexao.php";

// Função tradicional de validação de CPF
function validaCPF($cpf) {
    
    // Remove tudo que não for número
    $cpf = preg_replace('/[^0-9]/', '', $cpf);

    // Verifica se tem 11 dígitos
    if (strlen($cpf) != 11) {
        return false;
    }

    // Verifica se todos os dígitos são iguais 
    if (preg_match('/(\d)\1{10}/', $cpf)) {
        return false;
    }

    // Validação do 1º dígito verificador
    $soma = 0;
    for ($i = 0; $i < 9; $i++) {
        $soma += $cpf[$i] * (10 - $i);
    }
    $resto = $soma % 11;
    $digito1 = ($resto < 2) ? 0 : (11 - $resto);

    if ($cpf[9] != $digito1) {
        return false;
    }

    // Validação do 2º dígito verificador
    $soma = 0;
    for ($i = 0; $i < 10; $i++) {
        $soma += $cpf[$i] * (11 - $i);
    }
    $resto = $soma % 11;
    $digito2 = ($resto < 2) ? 0 : (11 - $resto);

    if ($cpf[10] != $digito2) {
        return false;
    }

    return true;
}

// Pega os dados enviados pelo formulário
$nome = '';
if (isset($_POST['nomeC'])) {
    $nome = $_POST['nomeC'];
}

$cpf = '';
if (isset($_POST['cpfC'])) {
    $cpf = $_POST['cpfC'];
}

$email = '';
if (isset($_POST['emailC'])) {
    $email = $_POST['emailC'];
}

$contato = '';
if (isset($_POST['contato'])) {
    $contato = $_POST['contato'];
}

$endereco = '';
if (isset($_POST['endereco'])) {
    $endereco = $_POST['endereco'];
}

$senha = '';
if (isset($_POST['senhaC'])) {
    $senha = $_POST['senhaC'];
}

$senha2 = '';
if (isset($_POST['senhaC2'])) {
    $senha2 = $_POST['senhaC2'];
}

// 1. Verifica se o CPF é válido matematicamente
if (!validaCPF($cpf)) {
    $_SESSION['mensagem'] = "CPF inválido! Por favor, digite um CPF correto.";
    $_SESSION['corMensagem'] = "red";
    header("Location: index.php");
    exit();
}

// 2. Verifica se as senhas coincidem usando if / else
if ($senha !== $senha2) {
    $_SESSION['mensagem'] = "As senhas não coincidem!";
    $_SESSION['corMensagem'] = "red";
    header("Location: index.php");
    exit();
} else {

    // Gera o hash seguro da senha
    $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

    // 3. Insere na tabela PESSOA
    $sqlPessoa = "INSERT INTO pessoa (cpf, email, nome, senha, tipo) 
                  VALUES ('$cpf', '$email', '$nome', '$senhaHash', 'comum')";

    if (mysqli_query($conexao, $sqlPessoa)) {

        // Pega o ID gerado automaticamente para essa pessoa
        $pessoa_id = mysqli_insert_id($conexao);

        // 4. Insere na tabela TUTOR_ANIMAL usando o ID capturado
        $sqlTutor = "INSERT INTO tutor_animal (pessoa_id, contato, endereco) 
                     VALUES ('$pessoa_id', '$contato', '$endereco')";

        if (mysqli_query($conexao, $sqlTutor)) {
            $_SESSION['mensagem'] = "Cadastro realizado com sucesso! Faça login para continuar.";
            $_SESSION['corMensagem'] = "green";
            header("Location: index.php");
            exit();
        } else {
            $_SESSION['mensagem'] = "Erro ao cadastrar dados do tutor: " . mysqli_error($conexao);
            $_SESSION['corMensagem'] = "red";
        }

    } else {
        $_SESSION['mensagem'] = "Erro ao cadastrar pessoa (CPF ou e-mail já cadastrados).";
        $_SESSION['corMensagem'] = "red";
    }
}

mysqli_close($conexao);
header("Location: index.php");
exit();
?>