<?php
include 'conexao/index.php';

echo "<h2>Estrutura da Tabela produto</h2>";

// Verificar estrutura da tabela produto
$sql = "DESCRIBE produto";
$result = mysqli_query($db, $sql);

echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
echo "<tr style='background: #f0f0f0;'>";
echo "<th style='padding: 8px; border: 1px solid #ddd;'>Campo</th>";
echo "<th style='padding: 8px; border: 1px solid #ddd;'>Tipo</th>";
echo "<th style='padding: 8px; border: 1px solid #ddd;'>Nulo</th>";
echo "<th style='padding: 8px; border: 1px solid #ddd;'>Chave</th>";
echo "</tr>";

while ($row = mysqli_fetch_array($result)) {
    echo "<tr>";
    echo "<td style='padding: 8px; border: 1px solid #ddd; font-weight: " . ($row['Key'] == 'PRI' ? 'bold' : 'normal') . "'>{$row['Field']}</td>";
    echo "<td style='padding: 8px; border: 1px solid #ddd;'>{$row['Type']}</td>";
    echo "<td style='padding: 8px; border: 1px solid #ddd;'>{$row['Null']}</td>";
    echo "<td style='padding: 8px; border: 1px solid #ddd; font-weight: " . ($row['Key'] ? 'bold' : 'normal') . "'>{$row['Key']}</td>";
    echo "</tr>";
}
echo "</table>";

// Verificar dados de exemplo
echo "<h3>Dados de Exemplo (5 primeiros produtos):</h3>";
$sql = "SELECT * FROM produto LIMIT 5";
$result = mysqli_query($db, $sql);

echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
echo "<tr style='background: #f0f0f0;'>";
echo "<th style='padding: 8px; border: 1px solid #ddd;'>ID</th>";
echo "<th style='padding: 8px; border: 1px solid #ddd;'>Nome do Produto</th>";
echo "<th style='padding: 8px; border: 1px solid #ddd;'>Código</th>";
echo "<th style='padding: 8px; border: 1px solid #ddd;'>Código de Barras</th>";
echo "<th style='padding: 8px; border: 1px solid #ddd;'>Estoque Mínimo</th>";
echo "<th style='padding: 8px; border: 1px solid #ddd;'>Categoria</th>";
echo "</tr>";

while ($row = mysqli_fetch_array($result)) {
    echo "<tr>";
    echo "<td style='padding: 8px; border: 1px solid #ddd;'>{$row['idproduto']}</td>";
    echo "<td style='padding: 8px; border: 1px solid #ddd;'>{$row['nomeproduto']}</td>";
    echo "<td style='padding: 8px; border: 1px solid #ddd;'>" . (isset($row['codigo']) ? $row['codigo'] : '-') . "</td>";
    echo "<td style='padding: 8px; border: 1px solid #ddd;'>" . (isset($row['codbar']) ? $row['codbar'] : '-') . "</td>";
    echo "<td style='padding: 8px; border: 1px solid #ddd;'>" . (isset($row['estoque_minimo']) ? $row['estoque_minimo'] : '-') . "</td>";
    echo "<td style='padding: 8px; border: 1px solid #ddd;'>" . (isset($row['categoria']) ? $row['categoria'] : '-') . "</td>";
    echo "</tr>";
}
echo "</table>";

// Verificar coluna stock_minimo na tabela produto
echo "<h3>Colunas com 'stock' no nome:</h3>";
$sql = "SHOW COLUMNS FROM produto LIKE '%stock%'";
$result = mysqli_query($db, $sql);
echo "<ul>";
while ($row = mysqli_fetch_array($result)) {
    echo "<li><strong>{$row['Field']}</strong> - {$row['Type']}</li>";
}
echo "</ul>";

// Verificar se existe coluna codbar
echo "<h3>Verificando colunas específicas:</h3>";
$sql = "SHOW COLUMNS FROM produto LIKE '%cod%'";
$result = mysqli_query($db, $sql);
echo "<ul>";
while ($row = mysqli_fetch_array($result)) {
    echo "<li><strong>{$row['Field']}</strong> - {$row['Type']}</li>";
}
echo "</ul>";

mysqli_close($db);
?>
