<?php
session_start();
if (!isset($_SESSION['idUsuario'])) {
    header("location:../../");
}
error_reporting(E_ALL);
include '../../conexao/index.php';

// Configurar parâmetros de paginação e pesquisa
$start = isset($_GET['start']) ? intval($_GET['start']) : 0;
$length = isset($_GET['length']) ? intval($_GET['length']) : 10;
$searchValue = isset($_GET['search']['value']) ? $_GET['search']['value'] : '';

// Consultar o número total de registros
$countSql = "SELECT COUNT(*) AS total FROM produto";
$countRs = mysqli_query($db, $countSql) or die(mysqli_error($db));
$countRow = mysqli_fetch_assoc($countRs);
$totalRecords = $countRow['total'];

// Consultar registros com paginação e pesquisa, considerando lotes e prazos
$sql = "
    SELECT 
        p.idproduto,
        (SELECT descricao FROM familia_artigos as f WHERE f.id = p.familia) as familia,
        p.nomeproduto AS artigo, 
        p.preco,
        p.precos,
        p.preco_compra,
        p.iva
    FROM produto p 
    WHERE (p.idproduto LIKE ? 
           OR p.nomeproduto LIKE ? 
           OR p.grupo LIKE ? 
           OR p.familia LIKE ?)
    GROUP BY p.idproduto
    LIMIT $start, $length
";

// Preparar e executar a consulta com pesquisa
$searchValue = "%$searchValue%";
$stmt = $db->prepare($sql);
$stmt->bind_param('ssss', $searchValue, $searchValue, $searchValue, $searchValue);
$stmt->execute();
$rs = $stmt->get_result();

// Preparar os dados para DataTables
$data = [];
while ($dados = $rs->fetch_assoc()) {
    $p = $dados['preco'];
    $ps = $dados['precos'];
    $pc = $dados['preco_compra'];
    $pf = number_format($p, 2);
    $pfs = number_format($ps, 2);
    $pcf = number_format($pc, 2);

    $data[] = [
        'idproduto' => $dados['idproduto'],
        'familia' => $dados['familia'],
        'artigo' => $dados['artigo'],
        'preco_compra' => $pcf,
        'preco' => $pf,
        'precos' => $pfs
    ];
}

// Responder com dados no formato JSON
$response = [
    'draw' => intval($_GET['draw']),
    'recordsTotal' => $totalRecords,
    'recordsFiltered' => $totalRecords, // Atualize isto se você implementar filtragem
    'data' => $data
];

echo json_encode($response);

?>
