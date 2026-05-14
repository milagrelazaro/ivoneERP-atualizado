<?php
session_start();
if (!isset($_SESSION['idUsuario'])) {
    header("location:../../");
    exit;
}

error_reporting(E_ALL);
include '../../conexao/index.php';

// Definir Content-Type como JSON
header('Content-Type: application/json');

try {
    // Configurar parâmetros de paginação e pesquisa
    $start = isset($_GET['start']) ? intval($_GET['start']) : 0;
    $length = isset($_GET['length']) ? intval($_GET['length']) : 10;
    $draw = isset($_GET['draw']) ? intval($_GET['draw']) : 1;
    
    // Obter valor de pesquisa
    $searchValue = '';
    if (isset($_GET['search']['value']) && !empty($_GET['search']['value'])) {
        $searchValue = trim($_GET['search']['value']);
    }

    // Construir condição WHERE para pesquisa
    $whereClause = "WHERE s.quantidade > 0";
    $searchParams = [];
    $paramTypes = "";
    
    if (!empty($searchValue)) {
        $whereClause .= " AND (p.idproduto LIKE ? OR p.nomeproduto LIKE ? OR p.grupo LIKE ? OR p.familia LIKE ?)";
        $searchPattern = "%$searchValue%";
        $searchParams = [$searchPattern, $searchPattern, $searchPattern, $searchPattern];
        $paramTypes = "ssss";
    }

    // Contar total de registros (sem filtro de pesquisa)
    $totalSql = "
        SELECT COUNT(DISTINCT CONCAT(p.idproduto, '_', s.lote, '_', s.prazo)) AS total 
        FROM stock s 
        INNER JOIN produto p ON s.produto_id = p.idproduto 
        WHERE s.quantidade > 0
    ";
    
    $totalResult = mysqli_query($db, $totalSql);
    if (!$totalResult) {
        throw new Exception("Erro na query de total: " . mysqli_error($db));
    }
    $totalRow = mysqli_fetch_assoc($totalResult);
    $totalRecords = $totalRow['total'];

    // Contar registros filtrados (com pesquisa se houver)
    $filteredSql = "
        SELECT COUNT(DISTINCT CONCAT(p.idproduto, '_', s.lote, '_', s.prazo)) AS total 
        FROM stock s 
        INNER JOIN produto p ON s.produto_id = p.idproduto 
        $whereClause
    ";
    
    if (!empty($searchValue)) {
        $stmt = $db->prepare($filteredSql);
        if (!$stmt) {
            throw new Exception("Erro ao preparar query filtrada: " . mysqli_error($db));
        }
        $stmt->bind_param($paramTypes, ...$searchParams);
        $stmt->execute();
        $filteredResult = $stmt->get_result();
    } else {
        $filteredResult = mysqli_query($db, $filteredSql);
    }
    
    if (!$filteredResult) {
        throw new Exception("Erro na query filtrada: " . mysqli_error($db));
    }
    $filteredRow = mysqli_fetch_assoc($filteredResult);
    $filteredRecords = $filteredRow['total'];

    // Consulta principal com paginação
    $mainSql = "
        SELECT 
            p.idproduto, 
            p.nomeproduto AS artigo, 
            p.stock_min, 
            s.quantidade AS stock_atual, 
            s.lote, 
            s.prazo,
            s.estado,
            s.id
        FROM stock s
        INNER JOIN produto p ON s.produto_id = p.idproduto 
        $whereClause
        ORDER BY p.nomeproduto, s.lote, s.prazo
        LIMIT ?, ?
    ";

    // Preparar parâmetros para a query principal
    $mainParams = $searchParams;
    $mainParamTypes = $paramTypes;
    
    // Adicionar parâmetros de paginação
    $mainParams[] = $start;
    $mainParams[] = $length;
    $mainParamTypes .= "ii";

    // Executar query principal
    if (!empty($searchValue) || true) { // Sempre usar prepared statement
        $stmt = $db->prepare($mainSql);
        if (!$stmt) {
            throw new Exception("Erro ao preparar query principal: " . mysqli_error($db));
        }
        
        if (!empty($mainParams)) {
            $stmt->bind_param($mainParamTypes, ...$mainParams);
        }
        $stmt->execute();
        $rs = $stmt->get_result();
    } else {
        $rs = mysqli_query($db, $mainSql);
    }

    if (!$rs) {
        throw new Exception("Erro na query principal: " . mysqli_error($db));
    }

    // Preparar os dados para DataTables
    $data = [];
    while ($dados = $rs->fetch_assoc()) {
        $stock_atual = floatval($dados['stock_atual']);
        $stock_min = floatval($dados['stock_min']);
        
        // Determinar status baseado no estoque
        $status = '';
        if ($stock_atual <= 0) {
            $status = '<span class="badge badge-danger">Sem Stock</span>';
        } elseif ($stock_atual <= $stock_min) {
            $status = '<span class="badge badge-warning">Stock Baixo</span>';
        } else {
            $status = '<span class="badge badge-success">Stock OK</span>';
        }
        
        // Formatar a data se existir
        $dataFormatada = '';
        if (!empty($dados['prazo']) && $dados['prazo'] != '0000-00-00') {
            $dataFormatada = date('d/m/Y', strtotime($dados['prazo']));
        } else {
            $dataFormatada = 'N/A';
        }
        
        $data[] = [
            'id' => $dados['id'],
            'idproduto' => $dados['idproduto'],
            'artigo' => htmlspecialchars($dados['artigo'], ENT_QUOTES, 'UTF-8'),
            'stock_min' => $stock_min,
            'stock' => $stock_atual,
            'lote' => htmlspecialchars($dados['lote'] ?? 'N/A', ENT_QUOTES, 'UTF-8'),
            'datas' => $dataFormatada,
            'status' => $dados['estado']
        ];
    }

    // Resposta JSON para DataTables
    $response = [
        'draw' => $draw,
        'recordsTotal' => $totalRecords,
        'recordsFiltered' => $filteredRecords,
        'data' => $data
    ];

    echo json_encode($response, JSON_UNESCAPED_UNICODE);

} catch (Exception $e) {
    // Em caso de erro, retornar resposta de erro em JSON
    $errorResponse = [
        'draw' => isset($draw) ? $draw : 1,
        'recordsTotal' => 0,
        'recordsFiltered' => 0,
        'data' => [],
        'error' => 'Erro no servidor: ' . $e->getMessage()
    ];
    
    echo json_encode($errorResponse, JSON_UNESCAPED_UNICODE);
}

// Fechar conexão se ainda estiver aberta
if (isset($db)) {
    mysqli_close($db);
}
?>