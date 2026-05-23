<?php $db = mysqli_connect('localhost','root','','ivoneerpp') or die("<h3 style='text-align:center;margin-top: 50px;'>Nao e possível se conectar ao banco de dados</h3>"); 
if (!$db) {
    die("Erro na conexão: " . mysqli_connect_error());
}

// 👉 ADICIONE ESTA LINHA AQUI
mysqli_query($db, "SET time_zone = '+02:00'");

// opcional (boa prática)
date_default_timezone_set('Africa/Maputo');
