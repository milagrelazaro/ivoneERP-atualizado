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

if(isset($_GET['id'])){
$id = $_GET['id'];
$sql = "UPDATE stock SET estado = 'ativo' WHERE id = '$id'";
$rs = mysqli_query($db, $sql);
$response = ["status" => "success"];
}else{
    $response = ["status" => "Erro ao ativar o artigo"];
}



// exemplo de retorno simples
echo json_encode($response);