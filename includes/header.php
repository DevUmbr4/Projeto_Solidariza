<?php
if(session_status() == PHP_SESSION_NONE){
    session_start();
}
$estaLogado = isset($_SESSION['usuario_id']);

$primeiroNome = '';
if($estaLogado){
    $primeiroNome = explode(' ', $_SESSION['usuario_nome']);
    $primeiroNome = $primeiroNome[0];
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<link rel="stylesheet" href="./assets/css/style.css">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solidariza Conectando Doadores e Causa</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>
    <header>
        <div class="cabecalho-principal">
            <nav class="navbar">
                <div class="logo">
                    <a href="index.php">
                        <img src="./assets/img/logo.png" alt="Logo Solidariza">
                        <h1>Projeto Solidariza</h1>
                    </a>
                </div>
                <button class="menu-toggle" aria-label="Abrir menu">
                    <span class="linha"></span>
                    <span class="linha"></span>
                    <span class="linha"></span>
                </button>
                <ul class="menu-links">
                    <li><a href="index.php">Início</a></li>
                    <li><a href="#campanhas">Campanhas</a></li>     
                    
                    <?php if($estaLogado): ?>

                    <li>
                        <a href="painel.php" class="link-entrar">
                            Olá, <?php echo htmlspecialchars($primeiroNome); ?>
                        </a> 
                    </li>
                    <li><a href="actions/auth_logouth.php">Sair</a></li>
                    <?php else: ?>
                    <li><a href="login.php" class="link-entrar">Entrar</a></li>
                    <li><a href="cadastro.php" class="btn-sustentavel">Cadastrar</a></li>
                    <?php endif; ?>           
                </ul>
            </nav>
        </div>
    </header>