<?php
include 'conexao/index.php';

echo "<h2>Teste da Tabela armazem_stock</h2>";

// 1. Verificar se a tabela existe
echo "<h3>1. Verificar se a tabela armazem_stock existe:</h3>";
$sql = "SHOW TABLES LIKE 'armazem_stock'";
$result = mysqli_query($db, $sql);
if (mysqli_num_rows($result) > 0) {
    echo "<p style='color: green;'>✅ Tabela armazem_stock existe</p>";
} else {
    echo "<p style='color: red;'>❌ Tabela armazem_stock não existe</p>";
    
    // Verificar outras tabelas de stock
    echo "<h3>Procurando outras tabelas de stock:</h3>";
    $sql = "SHOW TABLES LIKE '%stock%'";
    $result = mysqli_query($db, $sql);
    echo "<ul>";
    while ($row = mysqli_fetch_array($result)) {
        echo "<li>" . $row[0] . "</li>";
    }
    echo "</ul>";
    exit;
}

// 2. Verificar estrutura da tabela
echo "<h3>2. Estrutura da tabela armazem_stock:</h3>";
$sql = "DESCRIBE armazem_stock";
$result = mysqli_query($db, $sql);
echo "<table border='1'><tr><th>Campo</th><th>Tipo</th><th>Nulo</th><th>Chave</th></tr>";
while ($row = mysqli_fetch_array($result)) {
    echo "<tr><td>{$row['Field']}</td><td>{$row['Type']}</td><td>{$row['Null']}</td><td>{$row['Key']}</td></tr>";
}
echo "</table>";

// 3. Contar total de registros
echo "<h3>3. Total de registros na tabela:</h3>";
$sql = "SELECT COUNT(*) as total FROM armazem_stock";
$result = mysqli_query($db, $sql);
$row = mysqli_fetch_array($result);
echo "<p>Total: <strong>{$row['total']}</strong> registros</p>";

if ($row['total'] == 0) {
    echo "<p style='color: orange;'>⚠️ A tabela está vazia! Não há produtos para mostrar.</p>";
    
    // Verificar se há dados na tabela produto
    echo "<h3>Verificando tabela produto:</h3>";
    $sql = "SELECT COUNT(*) as total FROM produto";
    $result = mysqli_query($db, $sql);
    $row = mysqli_fetch_array($result);
    echo "<p>Total de produtos: <strong>{$row['total']}</strong></p>";
    
    if ($row['total'] > 0) {
        echo "<p>Existem produtos na tabela produto, mas nenhum em armazem_stock.</p>";
        echo "<p>Talvez seja necessário fazer uma entrada de stock primeiro.</p>";
    }
    exit;
}

// 4. Mostrar primeiros registros
echo "<h3>4. Primeiros 5 registros:</h3>";
$sql = "SELECT s.*, p.nomeproduto, p.codigo FROM armazem_stock s LEFT JOIN produto p ON p.idproduto = s.produto_id LIMIT 5";
$result = mysqli_query($db, $sql);
echo "<table border='1'><tr><th>ID</th><th>Produto ID</th><th>Código</th><th>Nome</th><th>Quantidade</th><th>Estado</th><th>Armazém ID</th></tr>";
while ($row = mysqli_fetch_array($result)) {
    echo "<tr>";
    echo "<td>{$row['id']}</td>";
    echo "<td>{$row['produto_id']}</td>";
    echo "<td>{$row['codigo']}</td>";
    echo "<td>{$row['nomeproduto']}</td>";
    echo "<td>{$row['quantidade']}</td>";
    echo "<td>{$row['estado']}</td>";
    echo "<td>{$row['armazem_id']}</td>";
    echo "</tr>";
}
echo "</table>";

// 5. Testar a consulta do AJAX
echo "<h3>5. Teste da consulta AJAX (com busca por 'a'):</h3>";
$search = 'a';
$sql = "SELECT 
            s.id,
            s.produto_id,
            s.quantidade,
            s.lote,
            s.prazo as validade,
            s.data_entrada,
            IFNULL(s.estado, 'ativo') as estado,
            IFNULL(p.codigo, s.produto_id) as codigo,
            IFNULL(p.nomeproduto, 'Produto ' || s.produto_id) as nome,
            IFNULL(p.stock_minimo, 10) as stock_minimo,
            IFNULL(p.categoria, 'Sem Categoria') as categoria,
            IFNULL(a.nome, 'Armazém Principal') as armazem,
            s.data_entrada as ultima_movimentacao
        FROM armazem_stock s
        LEFT JOIN produto p ON p.idproduto = s.produto_id
        LEFT JOIN armazem a ON a.id = s.armazem_id
        WHERE 1=1
        AND (s.estado = 'ativo' OR s.estado IS NULL)
        AND (p.codigo LIKE '%$search%' OR p.nomeproduto LIKE '%$search%' OR s.lote LIKE '%$search%' OR CAST(s.produto_id AS CHAR) LIKE '%$search%')
        GROUP BY s.id, s.produto_id, s.quantidade, s.lote, s.prazo, s.data_entrada, s.estado, 
                 p.codigo, p.nomeproduto, p.stock_minimo, p.categoria, a.nome
        LIMIT 5";

echo "<p><strong>SQL:</strong> $sql</p>";
$result = mysqli_query($db, $sql);
if ($result) {
    echo "<table border='1'><tr><th>ID</th><th>Código</th><th>Nome</th><th>Armazém</th><th>Quantidade</th></tr>";
    while ($row = mysqli_fetch_array($result)) {
        echo "<tr>";
        echo "<td>{$row['id']}</td>";
        echo "<td>{$row['codigo']}</td>";
        echo "<td>{$row['nome']}</td>";
        echo "<td>{$row['armazem']}</td>";
        echo "<td>{$row['quantidade']}</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p style='color: red;'>❌ Erro na consulta: " . mysqli_error($db) . "</p>";
}

mysqli_close($db);
?>
