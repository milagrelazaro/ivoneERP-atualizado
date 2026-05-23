<?php
include 'conexao/index.php';

echo "<h2>Todas as Colunas da Tabela produto</h2>";

// Mostrar todas as colunas da tabela produto
$sql = "SHOW COLUMNS FROM produto";
$result = mysqli_query($db, $sql);

echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
echo "<tr style='background: #f0f0f0;'>";
echo "<th style='padding: 8px; border: 1px solid #ddd;'>Campo</th>";
echo "<th style='padding: 8px; border: 1px solid #ddd;'>Tipo</th>";
echo "<th style='padding: 8px; border: 1px solid #ddd;'>Nulo</th>";
echo "<th style='padding: 8px; border: 1px solid #ddd;'>Chave</th>";
echo "<th style='padding: 8px; border: 1px solid #ddd;'>Padrão</th>";
echo "</tr>";

while ($row = mysqli_fetch_array($result)) {
    echo "<tr>";
    echo "<td style='padding: 8px; border: 1px solid #ddd; font-weight: " . ($row['Key'] == 'PRI' ? 'bold' : 'normal') . "'>{$row['Field']}</td>";
    echo "<td style='padding: 8px; border: 1px solid #ddd;'>{$row['Type']}</td>";
    echo "<td style='padding: 8px; border: 1px solid #ddd;'>{$row['Null']}</td>";
    echo "<td style='padding: 8px; border: 1px solid #ddd; font-weight: " . ($row['Key'] ? 'bold' : 'normal') . "'>{$row['Key']}</td>";
    echo "<td style='padding: 8px; border: 1px solid #ddd;'>" . ($row['Default'] !== null ? $row['Default'] : 'NULL') . "</td>";
    echo "</tr>";
}
echo "</table>";

// Procurar colunas que podem ser relevantes
echo "<h3>Colunas que podem ser relevantes:</h3>";
$sql = "SHOW COLUMNS FROM produto WHERE Field LIKE '%estoque%' OR Field LIKE '%stock%' OR Field LIKE '%minim%'";
$result = mysqli_query($db, $sql);
echo "<ul>";
while ($row = mysqli_fetch_array($result)) {
    echo "<li><strong>{$row['Field']}</strong> - {$row['Type']} (Default: " . ($row['Default'] !== null ? $row['Default'] : 'NULL') . ")</li>";
}
echo "</ul>";

// Mostrar dados de exemplo para ver os valores
echo "<h3>Dados de Exemplo (3 primeiros produtos):</h3>";
$sql = "SELECT * FROM produto LIMIT 3";
$result = mysqli_query($db, $sql);

echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
echo "<tr style='background: #f0f0f0;'>";
echo "<th style='padding: 8px; border: 1px solid #ddd;'>ID</th>";
echo "<th style='padding: 8px; border: 1px solid #ddd;'>Nome</th>";
echo "<th style='padding: 8px; border: 1px solid #ddd;'>Código Barras</th>";
echo "<th style='padding: 8px; border: 1px solid #ddd;'>Preço</th>";
echo "<th style='padding: 8px; border: 1px solid #ddd;'>Categoria</th>";
echo "</tr>";

while ($row = mysqli_fetch_array($result)) {
    echo "<tr>";
    echo "<td style='padding: 8px; border: 1px solid #ddd;'>{$row['idproduto']}</td>";
    echo "<td style='padding: 8px; border: 1px solid #ddd;'>{$row['nomeproduto']}</td>";
    echo "<td style='padding: 8px; border: 1px solid #ddd;'>" . (isset($row['codbar']) ? $row['codbar'] : '-') . "</td>";
    echo "<td style='padding: 8px; border: 1px solid #ddd;'>" . (isset($row['preco']) ? $row['preco'] : '-') . "</td>";
    echo "<td style='padding: 8px; border: 1px solid #ddd;'>" . (isset($row['categoria']) ? $row['categoria'] : '-') . "</td>";
    echo "</tr>";
}
echo "</table>";

mysqli_close($db);
?>
