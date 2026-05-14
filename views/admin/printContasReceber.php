<?php 
session_start();
if(!isset($_SESSION['idUsuario'])){
	header("location:../");
}
include_once '../../conexao/index.php';

$data1 = $_GET['data1'];
$data2 = $_GET['data2'];

//incluir a biblioteca
include 'biblioteca/tcpdf.php';

// Criar novo documento PDF
$pdf = new TCPDF('P', 'mm', 'A4', true, 'UTF-8');
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetTitle('Contas a Receber'); // Defina o título do PDF

$pdf->AddPage();

// Dados da Empresa a Faturar (exemplo)
$sql = "SELECT * FROM empresa";
$rs = mysqli_query($db, $sql);
$dados = mysqli_fetch_array($rs);
$img = $dados['img'];

// Conteúdo da fatura


// Dados da Empresa a Faturar
$pdf->SetFont('helvetica', '', 12);
$pdf->Ln(7);
// Definir a posição e o tamanho da imagem
$imageX = 160;   // Posição X da imagem
$imageY = 15;   // Posição Y da imagem
$imageWidth = 35;  // Largura da imagem
$imageHeight = 0;   // Altura da imagem (0 para manter a proporção)

// Inserir a imagem
$pdf->Image('../../img/'.$img.'', $imageX, $imageY, $imageWidth, $imageHeight);
$pdf->Cell(0, 7, $dados['nome'], 0, 1);

// // // Incluir o logotipo à direita
// $logoWidth = 30; // Largura do logotipo em milímetros
// $logoHeight = 0; // Altura do logotipo em milímetros (0 para manter a proporção)
// $logoX = $pdf->getPageWidth(100) - $pdf->getRightMargin(0) - $logoWidth; // Posição X calculada para alinhar à direita
// $logoY = $pdf->GetY(0); // Posição Y atual
// $pdf->Image('../img/iCone.png', $logoX, $logoY, $logoWidth, $logoHeight);

// // // Ajustar a posição Y para a próxima linha
// $pdf->SetY($pdf->GetY() + $pdf->getCellHeight(10));





// Restante dos dados da Empresa a Faturar
$pdf->SetFont('helvetica', '', 10);
$pdf->Cell(0, 7, $dados['endereco'], 0, 1);
$pdf->Cell(0, 7, 'Nuit: ' . $dados['nuit'], 0, 1);
$pdf->Cell(0, 7, 'Contacto: ' . $dados['contacto'], 0, 1);
$pdf->Cell(0, 7, 'E-mail: ' . $dados['email'], 0, 1);
$pdf->Cell(0, 7, $dados['pais'] .' - '. $dados['provincia'], 0, 1);


$pdf->Ln(15);
$pdf->SetFont('helvetica', 'B', 12);
$pdf->Cell(0, 10, 'Contas a Receber - '.$data1."/".$data2, 0, 1);
// Desenhar uma linha horizontal
$pdf->SetLineWidth(0.1); // Defina a largura da linha
$pdf->Line(10, $pdf->GetY(), 200, $pdf->GetY()); // Especifica as coordenadas (x1, y1, x2, y2)

// Tabela de Itens da Fatura
$pdf->SetFont('helvetica', 'B', 8);

$pdf->Cell(0, 7, '#', 0, 0);
$pdf->SetX(15);
$pdf->Cell(0, 7, 'Descrição', 0, 0);
$pdf->SetX(55);
$pdf->Cell(0, 7, 'Valor', 0, 0);

$pdf->SetX(70);
$pdf->Cell(0, 7, 'IVA', 0, 0);
$pdf->SetX(110);
$pdf->Cell(0, 7, 'Data de Emissão', 0, 0);
$pdf->SetX(160);
$pdf->Cell(0, 7, 'Prazo de Pagamento', 0, 0);

$pdf->Ln(8);
// Loop while para adicionar linhas de itens
$pdf->SetFont('helvetica', '', 8);
$sql3 = "SELECT DISTINCT(cliente) as cl FROM `factura` as e WHERE data BETWEEN '$data1' AND '$data2' AND statuss = 0";
$rs3 = mysqli_query($db, $sql3) or die(mysqli_error($db));
while ($dados3 = mysqli_fetch_array($rs3)) {
	$cl = $dados3['cl'];
	$sqlxx = "SELECT CONCAT(nome,' ',apelido) as client FROM `clientes` as e WHERE id = '$cl'";
	$rsxx = mysqli_query($db, $sqlxx) or die(mysqli_error($db));
	$dadosxx = mysqli_fetch_array($rsxx);
	$pdf->SetFont('helvetica', 'B', 8);
	$pdf->Cell(0, 7, 'Entidade/Cliente:', 'T', 0);
	$pdf->SetX(35);
	$pdf->Cell(0, 7, $dadosxx['client'], 'T', 0);
	$pdf->Ln(6);
$pdf->SetFont('helvetica', '', 8);
	$sqlx = "SELECT * FROM factura as f WHERE cliente = '$cl' AND f.statuss = 0 AND f.data BETWEEN '$data1' AND '$data2' ORDER BY f.dataa";
	$rsx = mysqli_query($db, $sqlx) or die(mysqli_error($db));
		while ($dadosx = mysqli_fetch_array($rsx)) {
			$pdf->Cell(0, 7, $dadosx['id'], 0, 0);
			$pdf->SetX(15);
			$pdf->Cell(0, 7, "FA#".$dadosx['serie']."/".$dadosx['id'], 0, 0);
			$pdf->SetX(55);
			$pdf->Cell(0, 7, $dadosx['valor'], 0, 0);
			
			$pdf->SetX(70);
			$pdf->Cell(0, 7, $dadosx['iva'], 0, 0);
			$pdf->SetX(110);
			$pdf->Cell(0, 7, $dadosx['data'], 0, 0);
			$pdf->SetX(160);
			$pdf->Cell(0, 7, $dadosx['prazo'], 0, 0);
			$pdf->Ln(6);
		}
		
}
$sql5 = "SELECT SUM(valor) as valors FROM factura as f JOIN clientes c ON f.cliente = c.id WHERE f.statuss = 0 AND f.data BETWEEN '$data1' AND '$data2' ORDER BY f.dataa";
$rs5 = mysqli_query($db, $sql5) or die(mysqli_error($db));
$dados5 = mysqli_fetch_array($rs5);
$pdf->SetFont('helvetica', 'B', 8);
$pdf->Cell(0, 7, 'Total por Receber', 'T', 0);
$pdf->SetX(55);
$pdf->Cell(0, 7, $dados5['valors'], 'T', 0);
$pdf->Ln(6);



// Desenhar uma linha horizontal
$pdf->SetLineWidth(0.1); // Defina a largura da linha
$pdf->Line(10, $pdf->GetY(), 200, $pdf->GetY()); // Especifica as coordenadas (x1, y1, x2, y2)
$pdf->Cell(0, 7, 'Documento Processado por Computador/ iVone ERP/', 0, 1);
// Totais


// // Assinaturas
// $pdf->SetFont('helvetica', 'B', 12);
// $pdf->Cell(0, 20, 'Assinaturas', 0, 1);


// Output do PDF

$pdf->Output('Contas_receber.pdf', 'I');

// Fechar conexão e liberar recursos
$db->close();