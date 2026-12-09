<?php
require_once 'config/conexao.php';

$campanhas = [];
$erroCarregamento = false;

try{
    $sql = "SELECT id, titulo, descricao, status
    FROM campanhas
    WHERE status = 'ativa'
    ORDER BY id desc";

    $stmt = $pdo->query($sql);

    $campanhas = $stmt->fetchAll(PDO::FETCH_ASSOC);

    /*echo '<pre>';
    print_r($campanhas);
    echo '</pre>';
    exit;*/

}catch(PDOException $erro){
    error_log('Erro ao carregar campanhas: ' . $erro->getMessage());
    $erroCarregamento = true;
}

include_once 'includes/header.php';
?>



<main class="conteudo-principal">
    <section class="hero-section">
        <div class="hero-textos">
            <h2>A Solidariedade move o mundo, faça parte deste ciclo.</h2>
            <p>Conectando quem deseja ajudar com as campanhas de arrecadação que mais precisam. Doe roupas, móveis, alimentos e tempo.</p>

            <div class="hero-botoes">
                <a href="cadastro.php" class="btn-sustentavel btn-grande">Quero doar</a>
                <a href="campanha.php" class="btn-secundario btn-grande">Ver campanhas</a>
            </div>
        </div>
        <div class="hero-imagem">
            <img src="./assets/img/hero.jpeg" alt="Imagem de um projeto de voluntariado com pessoas ajudando">
        </div>

    </section>

    <section class="como-funciona">
        <h3>Como Funciona</h3>
        <div class="card-passos">
            <div class="card">
                <h4>1. Cadastre-se</h4>
                <p>Crie sua conta informando seu CEP. Nós organizamos a logística para você.</p>
            </div>
            <div class="card">
                <h4>2. Escolha a causa</h4>
                <p>Navegue pelas campanhas ativas e escolha onde sua doação fará diferença.</p>
            </div>
            <div class="card">
                <h4>3. Solidariza-se</h4>
                <p></p>
            </div>
        </div>
    </section>
    
    <section id="campanhas" class="vitrine-campanhas">
        <div class="cabecalho-secao">
            <h3>Campanhas Ativas</h3>
            <p>Escoha a causa e faça a diferença hoje mesmo.</p>
        </div>      
        <?php if($erroCarregamento): ?>
            <div class="alerta alerta-erro">
                Não foi  possível carregar as campanhas no momento, tente mais tarde.
            </div>
        <?php elseif(empty($campanhas)): ?>
            <div class="estado-vazio">
                Nenhuma campanha ativa no momento, volte em breve para conferir novas ações.
            </div>
        <?php else: ?>
            <div class="grid-campanhas">
                <?php foreach ($campanhas as $campanha): ?>
                    <article class="card-campanha">
                        <span class="badge-status ativa">
                            <?php echo htmlspecialchars(ucfirst($campanha['status'])); ?>
                        </span>
                        <h4><?php echo htmlspecialchars($campanha['titulo']); ?></h4>
                        <p class="descricao-campanha">
                            <?php echo htmlspecialchars($campanha['descricao']); ?>
                        </p>
                        <div class="rodape-card">
                            <a href="doar.php?campanha_id= <?php echo (int) $campanha['id']; ?>" class="btn-sustentavel btn-bloco">Quro doar</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>     
        <?php endif; ?>
    </section>
</main>

<?php include_once 'includes/footer.php'; ?>