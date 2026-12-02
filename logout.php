<?php
//Inicia ou retoma a sessao
session_start();

//Limpa as variáveis de sessão (email,id e o tipo de usuário)
session_unset();

//Destroi a sessão
session_destroy();

// Redireciona para a página principal
header("Location: index.php");

