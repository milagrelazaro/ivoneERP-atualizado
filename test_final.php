<?php
include 'conexao/index.php';

echo "<h2>Teste Final da Consulta AJAX</h2>";

// Parâmetros de teste
$_GET['searchInput'] = 'a';
$_GET['armazemFilter'] = '';
$_GET['categoriaFilter'] = '';
$_GET['statusFilter'] = '';
$_GET['validadeFilter'] = '';

$armazem_id = isset($_GET['armazemFilter']) ? $_GET['armazemFilter'] : '';
$categoria = isset($_GET['categoriaFilter']) ? $_GET['categoriaFilter'] : '';
$status = isset($_GET['statusFilter']) ? $_GET['statusFilter'] : '';
$validade = isset($_GET['validadeFilter']) ? $_GET['validadeFilter'] : '';
$search = isset($_GET['searchInput']) ? $_GET['searchInput'] : '';

echo "<p>Parâmetros: armazem_id='$armazem_id', categoria='$categoria', status='$status', validade='$validade', search='$search'</p>";

// Construir consulta principal - CORRIGIDA
$sql = "SELECT 
            s.id,
            s.produto_id,
            s.quantidade,
            s.lote,
            s.prazo as validade,
            s.data_entrada,
            IFNULL(s.estado, 'ativo') as estado,
            IFNULL(p.codbar, s.produto_id) as codigo,
            IFNULL(p.nomeproduto, 'Produto ' || s.produto_id) as nome,
            IFNULL(p.stock_min, 10) as stock_minimo,
            IFNULL(p.categoria, 'Sem Categoria') as categoria,
            IFNULL(a.nome, 'Armazém Principal') as armazem,
            s.data_entrada as ultima_movimentacao
        FROM armazem_stock s
        LEFT JOIN produto p ON p.idproduto = s.produto_id
        LEFT JOIN armazem a ON a.id = s.armazem_id
        WHERE 1=1";

echo "<h3>SQL Base:</h3><p>$sql</p>";

// Adicionar filtros
$params = [];
$types = '';

if (!empty($armazem_id)) {
    $sql .= " AND s.armazem_id = ?";
    $params[] = $armazem_id;
    $types .= 'i';
}

if (!empty($categoria)) {
    $sql .= " AND p.categoria = ?";
    $params[] = $categoria;
    $types .= 's';
}

// Adicionar filtro de estado (ativo por padrão)
$sql .= " AND (s.estado = 'ativo' OR s.estado IS NULL)";

if (!empty($search)) {
    $sql .= " AND (p.codbar LIKE ? OR p.nomeproduto LIKE ? OR s.lote LIKE ? OR CAST(s.produto_id AS CHAR) LIKE ?)";
    $searchParam = "%$search%";
    $params[] = $searchParam;
    $params[] = $searchParam;
    $params[] = $searchParam;
    $params[] = $searchParam;
    $types .= 'ssss';
}

$sql .= " GROUP BY s.id, s.produto_id, s.quantidade, s.lote, s.prazo, s.data_entrada, s.estado, 
                 p.codbar, p.nomeproduto, p.stock_min, p.categoria, a.nome";

$sql_debug = str_replace(['p.estoque_minimo', 'p.codigo'], ['p.stock_min', 'p.codbar'], $sql);
echo "<h3>SQL Completo:</h3><p>$sql_debug</p>";
echo "<h3>SQL Depois do str_replace:</h3><p>$sql</p>";
echo "<h3>Parâmetros:</h3><pre>"; print_r($params); echo "</pre>";

// Preparar e executar consulta
$stmt = mysqli_prepare($db, $sql);
if ($stmt === false) {
    echo "<p style='color: red;'>❌ Erro na preparação: " . mysqli_error($db) . "</p>";
    exit;
}

if (!empty($params)) {
    $bind_result = mysqli_stmt_bind_param($stmt, $types, ...$params);
    if ($bind_result === false) {
        echo "<p style='color: red;'>❌ Erro no bind_param: " . mysqli_stmt_error($stmt) . "</p>";
        exit;
    }
}

$execute_result = mysqli_stmt_execute($stmt);
if ($execute_result === false) {
    echo "<p style='color: red;'>❌ Erro na execução: " . mysqli_stmt_error($stmt) . "</p>";
    exit;
}

$result = mysqli_stmt_get_result($stmt);
if ($result === false) {
    echo "<p style='color: red;'>❌ Erro ao obter resultado: " . mysqli_stmt_error($stmt) . "</p>";
    exit;
}

echo "<h3>Resultados da Consulta:</h3>";
echo "<p>Total de registros encontrados: " . mysqli_num_rows($result) . "</p>";

if (mysqli_num_rows($result) > 0) {
    echo "<table border='1'><tr><th>ID</th><th>Código</th><th>Nome</th><th>Armazém</th><th>Quantidade</th><th>Status Stock</th></tr>";
    
    while ($row = mysqli_fetch_array($result)) {
        echo "<tr>";
        echo "<td>{$row['id']}</td>";
        echo "<td>{$row['codigo']}</td>";
        echo "<td>{$row['nome']}</td>";
        echo "<td>{$row['armazem']}</td>";
        echo "<td>{$row['quantidade']}</td>";
        echo "<td>OK</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p style='color: orange;'>⚠️ Nenhum registro encontrado com a busca '$search'</p>";
}

mysqli_stmt_close($stmt);
mysqli_close($db);
?>
