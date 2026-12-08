<?php include_once 'includes/header.php'; ?>

<main class="conteudo-principal container-form">
    <section class="card-form card-form-pequeno">
        <div class="cabecalho-form">
            <h2>Entrar no Solidariza</h2>
            <p>Acesse sua conta para acompanhar ou registrar doações</p>
        </div>
        <?php

        if(isset($_GET['sucesso'])){
            $mensagemSucesso = [
                'cadastro' => 'cadastro realizado com sucesso. Faça login para continuar.'
            ];

            $texto = $mensagemSucesso[$_GET['sucesso']] ?? '';

            if($texto){
                echo "<div class='alerta alerta-sucesso'>".htmlspecialchars($texto)."</div>";
            }
        }

        if(isset($_GET['erro'])){
            $mensagemErro = [
                'campos_vazios' => 'Informe e-mail e senha.',
                'credenciais' => 'E-mail ou senha incorretos.',
                'acesso_negado' => 'Faça login para continuar.',
                'sistema' => 'Erro ao tentar autenticar, tente novamente mais tarde.'
            ];

            $textoErro = $mensagemErro[$_GET['erro']] ?? 'Não foi possível realizar o login.';
            echo "<div class='alerta alerta-erro'>".htmlspecialchars($textoErro)."</div>";
        }

        ?>
        
        <form id="form-login" class="formulario" method="POST" action="actions/auth_login.php">
            <div class="grupo-input">
                <label for="email">E-mail</label>
                <input type="email" id="email" name="email" placeholder="seuemail@exemplo.com" required>
            </div>
            <div class="grupo-input">
                <label for="password">Senha</label>
                <input id="senha" name="senha" placeholder="Digite sua senha" autocomplete="current-password" required>
            </div>
            <button type="submit" class="btn-bloco btn-sustentavel">Entrar</button>
        </form>
        <div class="rodape-form">
            <p>Não tem uma conta? <a href="cadastro.php">Cadastre-se aqui</a></p>
        </div>
    </section>
</main>

<?php include_once 'includes/footer.php'; ?>