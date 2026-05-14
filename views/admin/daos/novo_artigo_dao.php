<?php 
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../../../conexao/index.php';

if (isset($_POST['btn'])) {
	$nome_artigo = $_POST['nome_artigo'];
	$stock = $_POST['stock'];
	$preco = $_POST['preco'];
	$precos = $_POST['precos'];
	$preco_compra = $_POST['preco_compra'];
	$codbar = $_POST['codbar'];
    $iva = $_POST['iva'];
    $stocavel = $_POST['stocavel'];
    
    $sqls = "SELECT * FROM familia_artigos";
    $rss = mysqli_query($db, $sqls);
    while($d = mysqli_fetch_array($rss)){
        $familia = $d['id'];
        $sql = "SELECT * FROM produto WHERE nomeproduto = '$nome_artigo'";
    	$rs = mysqli_query($db, $sql) or die(mysqli_error($db));
    	if (mysqli_num_rows($rs) > 0) {
    		echo "<script>alert('Este artigo já se encontra registrado!')</script>";
    		echo "<script>window.location.href='../novo_artigo.php'</script>";
    	}
		    $sql = "INSERT INTO produto(nomeproduto, stock_min,stocavel, preco_compra, preco,precos, iva, codbar, familia) VALUES('$nome_artigo','$stock','$stocavel','$preco_compra','$preco','$precos', '$iva', '$codbar', '$familia')";
		    $rs = mysqli_query($db, $sql) or die (mysqli_error($db));
		    if($rs > 0){
		        echo "<script>alert('Artigo inserido com sucesso!!'); </script>";
				echo "<script>window.location='../novo_artigo.php'; </script>";
		    }else{
		        echo "<script>alert('Artigo não inserido.....Por favor tente novamente!'); </script>";
				echo "<script>window.location='../novo_artigo.php'; </script>";
		    }
    }
}