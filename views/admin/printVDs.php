<?php 
session_start();
if(!isset($_SESSION['idUsuario'])){
    header("location:../");
}
include_once '../../conexao/index.php';

$serie = $_GET['serie'];
$data1 = $_GET['data1'];
$data2 = $_GET['data2'];

// Incluir a biblioteca
include 'biblioteca/tcpdf.php';

// Criar novo documento PDF
$pdf = new TCPDF('P', 'mm', 'A4', true, 'UTF-8');
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetTitle('Relatório de Vendas a Dinheiro'); // Defina o título do PDF

$pdf->AddPage();

// Dados da Empresa a Faturar (exemplo)
$sql = "SELECT * FROM empresa";
$rs = mysqli_query($db, $sql);
$dados = mysqli_fetch_array($rs);
$img = $dados['img'];

// Dados da Empresa a Faturar
$pdf->SetFont('helvetica', '', 12);
$pdf->Ln(7);
$imageX = 160;   // Posição X da imagem
$imageY = 15;    // Posição Y da imagem
$imageWidth = 35; // Largura da imagem
$imageHeight = 0; // Altura da imagem (0 para manter a proporção)

// Inserir a imagem
$pdf->Image('../../img/'.$img.'', $imageX, $imageY, $imageWidth, $imageHeight);
$pdf->Cell(0, 7, $dados['nome'], 0, 1);
$pdf->SetFont('helvetica', '', 10);
$pdf->Cell(0, 7, $dados['endereco'], 0, 1);
$pdf->Cell(0, 7, 'Nuit: ' . $dados['nuit'], 0, 1);
$pdf->Cell(0, 7, 'Contacto: ' . $dados['contacto'], 0, 1);
$pdf->Cell(0, 7, 'E-mail: ' . $dados['email'], 0, 1);
$pdf->Cell(0, 7, $dados['pais'] .' - '. $dados['provincia'], 0, 1);

$pdf->Ln(15);
$pdf->SetFont('helvetica', 'B', 12);
$pdf->Cell(0, 10, 'Relatório de Vendas a Dinheiro - '.$data1."/".$data2, 0, 1);
$pdf->SetLineWidth(0.1);
$pdf->Line(10, $pdf->GetY(), 200, $pdf->GetY());

// Tabela de Itens da Fatura
$pdf->SetFont('helvetica', 'B', 8);
$pdf->Cell(0, 7, '#', 0, 0);
$pdf->SetX(15);
$pdf->Cell(0, 7, 'Descrição', 0, 0);
$pdf->SetX(55);
$pdf->Cell(0, 7, 'Valor', 0, 0);
$pdf->SetX(80);
$pdf->Cell(0, 7, 'IVA', 0, 0);
$pdf->SetX(100);
$pdf->Cell(0, 7, 'Total', 0, 0);
$pdf->SetX(130);
$pdf->Cell(0, 7, 'Modo de Pagamento', 0, 0);
$pdf->SetX(160);
$pdf->Cell(0, 7, 'Data de Pagamento', 0, 0);

$pdf->Ln(8);

// Totais
$total_pagamento = 0;
$total_iva = 0;
$total_geral = 0;

$pdf->SetFont('helvetica', '', 8);
$sql3 = "SELECT DISTINCT(clientepedido) as cl FROM `pedido` as e WHERE data BETWEEN '$data1' AND '$data2'";
$rs3 = mysqli_query($db, $sql3) or die(mysqli_error($db));
while ($dados3 = mysqli_fetch_array($rs3)) {
    $cl = $dados3['cl'];
    $sqlxx = "SELECT e.nome, e.apelido FROM `clientes` as e WHERE id = '$cl'";
    $rsxx = mysqli_query($db, $sqlxx) or die(mysqli_error($db));
    $dadosxx = mysqli_fetch_array($rsxx);
    
    $pdf->SetFont('helvetica', 'B', 8);
    $pdf->Cell(0, 7, 'Entidade/Fornecedor:', 'T', 0);
    $pdf->SetX(45);
    $pdf->Cell(0, 7, $dadosxx['nome']." ".$dadosxx['apelido'], 'T', 0);
    $pdf->Ln(6);

    $pdf->SetFont('helvetica', '', 8);
    $sqlx = "SELECT * FROM pedido as f WHERE clientepedido = '$cl' AND f.data BETWEEN '$data1' AND '$data2' AND serie = '$serie' ORDER BY f.data";
    $rsx = mysqli_query($db, $sqlx) or die(mysqli_error($db));
    
    while ($dadosx = mysqli_fetch_array($rsx)) {
        $tss = $dadosx['pagamentopedido'] + $dadosx['iva'];
        $total_pagamento += $dadosx['pagamentopedido'];
        $total_iva += $dadosx['iva'];
        $total_geral += $tss;

        $pdf->Cell(0, 7, $dadosx['idpedido'], 0, 0);
        $pdf->SetX(15);
        $pdf->Cell(0, 7, "VD#".$dadosx['serie']."/".$dadosx['n_doc'], 0, 0);
        $pdf->SetX(55);
        $pdf->Cell(0, 7, number_format($dadosx['pagamentopedido'], 2), 0, 0);
        $pdf->SetX(80);
        $pdf->Cell(0, 7, number_format($dadosx['iva'], 2), 0, 0);
        $pdf->SetX(100);
        $pdf->Cell(0, 7, number_format($tss, 2), 0, 0);
        $pdf->SetX(130);
        $pdf->Cell(0, 7, $dadosx['modo'], 0, 0);
        $pdf->SetX(160);
        $pdf->Cell(0, 7, $dadosx['data'], 0, 0);
        $pdf->Ln(6);
    }
}

// Desenhar uma linha horizontal
$pdf->SetLineWidth(0.1);
$pdf->Line(10, $pdf->GetY(), 200, $pdf->GetY());

// Linha para os Totais
$pdf->SetFont('helvetica', 'B', 8);
$pdf->Cell(55, 7, 'Total Geral', 1, 0);
$pdf->Cell(30, 7, number_format($total_pagamento, 2), 1, 0);
$pdf->Cell(30, 7, number_format($total_iva, 2), 1, 0);
$pdf->Cell(30, 7, number_format($total_geral, 2), 1, 0);
$pdf->Cell(0, 7, '', 0, 0);
$pdf->Ln(7);

$pdf->Cell(0, 7, 'Documento Processado por Computador/ iVone ERP/', 0, 1);

// Output do PDF
$pdf->Output('Relatorio_faturas.pdf', 'I');

// Fechar conexão e liberar recursos
$db->close();
?>
