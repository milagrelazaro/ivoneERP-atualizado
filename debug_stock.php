<?php
session_start();
include 'conexao/index.php';

echo "<h2>Verificação de Tabelas</h2>";

// Verificar estrutura da tabela stock
echo "<h3>Estrutura da tabela stock:</h3>";
$sql = "DESCRIBE stock";
$result = mysqli_query($db, $sql);
echo "<table border='1'><tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th></tr>";
while ($row = mysqli_fetch_array($result)) {
    echo "<tr><td>{$row['Field']}</td><td>{$row['Type']}</td><td>{$row['Null']}</td><td>{$row['Key']}</td></tr>";
}
echo "</table>";

// Verificar estrutura da tabela produto
echo "<h3>Estrutura da tabela produto:</h3>";
$sql = "DESCRIBE produto";
$result = mysqli_query($db, $sql);
echo "<table border='1'><tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th></tr>";
while ($row = mysqli_fetch_array($result)) {
    echo "<tr><td>{$row['Field']}</td><td>{$row['Type']}</td><td>{$row['Null']}</td><td>{$row['Key']}</td></tr>";
}
echo "</table>";

// Verificar dados na tabela armazem_stock
echo "<h3>Dados na tabela armazem_stock (10 primeiros):</h3>";
$sql = "SELECT s.*, p.codigo, p.nomeproduto FROM armazem_stock s LEFT JOIN produto p ON p.idproduto = s.produto_id LIMIT 10";
$result = mysqli_query($db, $sql);
echo "<table border='1'><tr><th>ID</th><th>Produto ID</th><th>Código</th><th>Nome</th><th>Quantidade</th><th>Estado</th></tr>";
while ($row = mysqli_fetch_array($result)) {
    echo "<tr><td>{$row['id']}</td><td>{$row['produto_id']}</td><td>{$row['codigo']}</td><td>{$row['nomeproduto']}</td><td>{$row['quantidade']}</td><td>{$row['estado']}</td></tr>";
}
echo "</table>";

// Testar consulta específica
echo "<h3>Teste da consulta AJAX:</h3>";
$sql = "SELECT 
            s.id,
            s.produto_id,
            s.quantidade,
            s.lote,
            s.prazo as validade,
            s.data_entrada,
            s.estado,
            p.codigo,
            p.nomeproduto as nome,
            p.stock_minimo,
            p.categoria,
            a.nome as armazem,
            s.data_entrada as ultima_movimentacao
        FROM armazem_stock s
        LEFT JOIN produto p ON p.idproduto = s.produto_id
        LEFT JOIN armazem a ON a.id = s.armazem_id
        WHERE s.estado = 'ativo'
        GROUP BY s.id, s.produto_id, s.quantidade, s.lote, s.prazo, s.data_entrada, s.estado, 
                 p.codigo, p.nomeproduto, p.stock_minimo, p.categoria, a.nome
        LIMIT 5";

echo "<p><strong>SQL:</strong> $sql</p>";
$result = mysqli_query($db, $sql);
if ($result) {
    echo "<table border='1'><tr><th>ID</th><th>Código</th><th>Nome</th><th>Armazém</th><th>Quantidade</th><th>Status</th></tr>";
    while ($row = mysqli_fetch_array($result)) {
        echo "<tr><td>{$row['id']}</td><td>{$row['codigo']}</td><td>{$row['nome']}</td><td>{$row['armazem']}</td><td>{$row['quantidade']}</td><td>{$row['estado']}</td></tr>";
    }
    echo "</table>";
} else {
    echo "<p style='color: red;'>Erro na consulta: " . mysqli_error($db) . "</p>";
}

mysqli_close($db);
?>
