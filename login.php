<?php
session_start();
include("conexao.php");

// Pega os dados enviados pelo formulário usando isset tradicional
$emailDigitado = '';
if (isset($_POST['email'])) {
    $emailDigitado = $_POST['email'];
}

$senhaDigitada = '';
if (isset($_POST['senha'])) {
    $senhaDigitada = $_POST['senha'];
}

// Verifica se os campos não estão vazios usando if / else


// Consulta SQL direta usando mysqli_query no estilo tradicional de aula
$sql = "SELECT id, email, senha, tipo FROM pessoa WHERE email = '$emailDigitado'";
$resultado = mysqli_query($conexao, $sql);

// Verifica se encontrou o usuário no banco

//Verifica se a um email cadastrado nas linhas da consulta
// e se a conexao foi feita com sucesso
if ($resultado && mysqli_num_rows($resultado) > 0) {

    //transforma em um array associativo para pegar os dados do usuário
    $retorno = mysqli_fetch_assoc($resultado);

    // Verifica se a senha digitada confere com o hash salvo no banco
    if (password_verify($senhaDigitada, $retorno['senha'])) {
        $_SESSION['email'] = $retorno['email'];
        $_SESSION['usuario_tipo'] = $retorno['tipo'];
        $_SESSION['id'] = $retorno['id'];

        $_SESSION['mensagem'] = "Login concluído com sucesso!";
        $_SESSION['corMensagem'] = "green";
    } else {
        $_SESSION['mensagem'] = "Usuário ou senha incorretos!";
        $_SESSION['corMensagem'] = "red";
    }

}

mysqli_close($conexao);
header("Location: index.php");
exit();
?>