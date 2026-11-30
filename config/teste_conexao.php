<?php
/*include 'conexao_exemplo.php';

if ($conexao->connect_error) {
    echo '<h2>Erro ao conectar ao banco de dados</h2>';
} else {
    echo 'Conexão bem sucedida!';
} */

require_once 'conexao.php';

$smtp = $pdo->query('SELECT count(*) FROM campanha');
$resultado = $smtp->fetch();

echo '<h2>Total de campanhas: ' . $resultado['total'] . '<strong></h2>'

?>