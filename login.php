<?php
session_start();
include("conexao.php"); 

// Verifica se o formulário foi enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $emailDigitado = $_POST['email'] ?? '';
    $senhaDigitada = $_POST['senha'] ?? '';

    if (!empty($emailDigitado) && !empty($senhaDigitada)) {
        
        $sql = "SELECT id, email, senha, tipo FROM pessoa WHERE email = ?";
        $stmt = mysqli_prepare($conexao, $sql);
        mysqli_stmt_bind_param($stmt, "s", $emailDigitado);
        mysqli_stmt_execute($stmt);
        $resultado = mysqli_stmt_get_result($stmt);
        $retorno = mysqli_fetch_assoc($resultado);

        if ($retorno && password_verify($senhaDigitada, $retorno['senha'])) {
            $_SESSION['email'] = $retorno['email'];
            $_SESSION['usuario_tipo'] = $retorno['tipo'];
            $_SESSION['id'] = $retorno['id'];

            $_SESSION['mensagem'] = "Login concluído!";
            $_SESSION['corMensagem'] = "green";
        } else {
            $_SESSION['mensagem'] = "Usuário ou senha incorretos!";
            $_SESSION['corMensagem'] = "red";
        }

    } else {
        $_SESSION['mensagem'] = "Preencha todos os campos!";
        $_SESSION['corMensagem'] = "orange";
    }
}

mysqli_close($conexao);
header("Location: index.php");
exit();
?>
