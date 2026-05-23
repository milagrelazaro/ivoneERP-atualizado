<?php
session_start();
include 'conexao/index.php';

echo "<h2>Teste Direto da Consulta AJAX</h2>";

// Simular parâmetros GET
$_GET['searchInput'] = 'a';
$_GET['armazemFilter'] = '';
$_GET['categoriaFilter'] = '';
$_GET['statusFilter'] = '';
$_GET['validadeFilter'] = '';

// Parâmetros de filtro
$armazem_id = isset($_GET['armazemFilter']) ? $_GET['armazemFilter'] : '';
$categoria = isset($_GET['categoriaFilter']) ? $_GET['categoriaFilter'] : '';
$status = isset($_GET['statusFilter']) ? $_GET['statusFilter'] : '';
$validade = isset($_GET['validadeFilter']) ? $_GET['validadeFilter'] : '';
$search = isset($_GET['searchInput']) ? $_GET['searchInput'] : '';

echo "<p>Parâmetros: armazem_id='$armazem_id', categoria='$categoria', status='$status', validade='$validade', search='$search'</p>";

// Construir consulta principal - mais simples para garantir funcionamento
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
            IFNULL(p.stock_minimo, 10) as stock_minimo,
            IFNULL(p.categoria, 'Sem Categoria') as categoria,
            IFNULL(a.nome, 'Armazém Principal') as armazem,
            s.data_entrada as ultima_movimentacao
        FROM armazem_stock s
        LEFT JOIN produto p ON p.idproduto = s.produto_id
        LEFT JOIN armazem a ON a.id = s.armazem_id
        WHERE 1=1";

echo "<h3>SQL Base:</h3><p>" . str_replace('p.codigo', 'p.codbar', $sql) . "</p>";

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
                 p.codbar, p.nomeproduto, p.stock_minimo, p.categoria, a.nome";

echo "<h3>SQL Completo:</h3><p>$sql</p>";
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

$dados = [];
$estatisticas = [
    'total_produtos' => 0,
    'stock_total' => 0,
    'stock_baixo' => 0,
    'stock_critico' => 0
];
$alertas = [];

echo "<h3>Resultados da Consulta:</h3>";
echo "<p>Total de registros encontrados: " . mysqli_num_rows($result) . "</p>";

if (mysqli_num_rows($result) > 0) {
    echo "<table border='1'><tr><th>ID</th><th>Código</th><th>Nome</th><th>Armazém</th><th>Quantidade</th><th>Status Stock</th></tr>";
    
    while ($row = mysqli_fetch_array($result)) {
        // Calcular status do stock
        $status_stock = 'Normal';
        $quantidade = intval($row['quantidade']);
        $stock_minimo = intval($row['stock_minimo']);
        
        if ($quantidade <= 0) {
            $status_stock = 'Crítico';
        } elseif ($quantidade <= $stock_minimo) {
            $status_stock = 'Crítico';
        } elseif ($quantidade <= ($stock_minimo * 2)) {
            $status_stock = 'Baixo';
        }
        
        // Calcular status da validade
        $status_validade = 'Normal';
        $validade = $row['validade'];
        
        if ($validade && $validade != '0000-00-00') {
            $hoje = new DateTime();
            $data_validade = new DateTime($validade);
            $diferenca = $hoje->diff($data_validade);
            $dias_para_validade = $diferenca->days;
            
            if ($data_validade < $hoje) {
                $status_validade = 'Expirado';
            } elseif ($dias_para_validade <= 30) {
                $status_validade = 'Próximo';
            }
        }
        
        // Aplicar filtros de status
        if (!empty($status) && $status_stock != $status) continue;
        if (!empty($validade) && $status_validade != $validade) continue;
        
        echo "<tr>";
        echo "<td>{$row['id']}</td>";
        echo "<td>{$row['codigo']}</td>";
        echo "<td>{$row['nome']}</td>";
        echo "<td>{$row['armazem']}</td>";
        echo "<td>{$quantidade}</td>";
        echo "<td>$status_stock</td>";
        echo "</tr>";
        
        // Formatar dados para o array
        $dados[] = [
            'id' => $row['id'],
            'codigo' => $row['codigo'],
            'nome' => $row['nome'],
            'armazem' => $row['armazem'],
            'quantidade' => $quantidade,
            'stock_minimo' => $stock_minimo,
            'status_stock' => $status_stock,
            'lote' => $row['lote'],
            'validade' => $validade && $validade != '0000-00-00' ? date('d/m/Y', strtotime($validade)) : '-',
            'status_validade' => $status_validade,
            'ultima_movimentacao' => $row['ultima_movimentacao'] ? date('d/m/Y H:i', strtotime($row['ultima_movimentacao'])) : '-',
            'categoria' => $row['categoria']
        ];
        
        // Atualizar estatísticas
        $estatisticas['total_produtos']++;
        $estatisticas['stock_total'] += $quantidade;
        
        if ($status_stock == 'Baixo') {
            $estatisticas['stock_baixo']++;
        } elseif ($status_stock == 'Crítico') {
            $estatisticas['stock_critico']++;
        }
        
        // Adicionar alertas
        if ($status_stock == 'Crítico' || $status_validade == 'Expirado') {
            $alertas[] = [
                'tipo' => $status_stock == 'Crítico' ? 'crítico' : 'validade',
                'produto' => $row['nome'],
                'armazem' => $row['armazem'],
                'mensagem' => $status_stock == 'Crítico' ? 
                    "Stock crítico: {$quantidade} unidades" : 
                    "Produto expirado em {$validade}"
            ];
        }
    }
    echo "</table>";
    
    echo "<h3>Dados Formatados para JSON:</h3>";
    echo "<h4>Estatísticas:</h4><pre>"; print_r($estatisticas); echo "</pre>";
    echo "<h4>Primeiros 3 itens:</h4><pre>"; print_r(array_slice($dados, 0, 3)); echo "</pre>";
    
    // Retornar resposta JSON
    header('Content-Type: application/json');
    $response = [
        'dados' => $dados,
        'estatisticas' => $estatisticas,
        'alertas' => $alertas
    ];
    echo "<h4>Resposta JSON:</h4><pre>" . json_encode($response, JSON_PRETTY_PRINT) . "</pre>";
    
} else {
    echo "<p style='color: orange;'>⚠️ Nenhum registro encontrado com a busca '$search'</p>";
    
    // Tentar sem busca
    echo "<h3>Tentando sem busca:</h3>";
    $sql_sem_busca = "SELECT s.id, p.codigo, p.nomeproduto, s.quantidade 
                      FROM armazem_stock s 
                      LEFT JOIN produto p ON p.idproduto = s.produto_id 
                      WHERE (s.estado = 'ativo' OR s.estado IS NULL) 
                      LIMIT 3";
    echo "<p>SQL: $sql_sem_busca</p>";
    $result_sem = mysqli_query($db, $sql_sem_busca);
    if ($result_sem && mysqli_num_rows($result_sem) > 0) {
        echo "<table border='1'><tr><th>ID</th><th>Código</th><th>Nome</th><th>Quantidade</th></tr>";
        while ($row = mysqli_fetch_array($result_sem)) {
            echo "<tr><td>{$row['id']}</td><td>{$row['codigo']}</td><td>{$row['nomeproduto']}</td><td>{$row['quantidade']}</td></tr>";
        }
        echo "</table>";
    } else {
        echo "<p style='color: red;'>❌ Nem sem busca encontrou registros!</p>";
    }
}

mysqli_stmt_close($stmt);
mysqli_close($db);
?>
