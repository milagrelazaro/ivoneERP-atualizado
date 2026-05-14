<?php 
session_start();
if(!isset($_SESSION['idUsuario'])){
    header("location:../../");
}
error_reporting(E_ALL);
ini_set("display_errors", 1);
include '../../conexao/index.php';

$_SESSION['idUsuario'] = $_SESSION['idUsuario'];
$_SESSION['nomeUsuario'] = $_SESSION['nomeUsuario'];
$_SESSION['categoriaUsuario'] = $_SESSION['categoriaUsuario']; 

?>
<?php 
    if (isset($_GET['id'])) {
        $dia = date("d");
        $mes = date("m");

        // Atualizar inventário com dados do estoque agrupados por lotes e prazos
        $sqll = "SELECT p.idproduto, SUM(s.quantidade) AS stock_atual FROM produto p 
                 JOIN stock s ON p.idproduto = s.produto_id 
                 GROUP BY p.idproduto";
        $rss = mysqli_query($db, $sqll) or die(mysqli_error($db));
        while ($dados = mysqli_fetch_array($rss)) {
            $prt = $dados['idproduto'];
            $stck = $dados['stock_atual'];
            $sql = "SELECT artigo FROM inventario WHERE artigo = '$prt'";
            $rs = mysqli_query($db, $sql) or die(mysqli_error($db));
            if (mysqli_num_rows($rs) > 0) {
                $sql = "UPDATE inventario SET `$dia` = '$stck' WHERE artigo = '$prt'";
                $rs = mysqli_query($db, $sql) or die(mysqli_error($db));
            } else {
                $sql = "INSERT INTO inventario SET artigo = '".$dados['idproduto']."', `$dia` = '".$dados['stock_atual']."'";
                $rs = mysqli_query($db, $sql) or die(mysqli_error($db));
            }
        }
        echo "<script>alert('Inventario criado com sucesso!'); </script>";
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include 'includes/head.php'; ?>
    <style>
        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }
        table#example {
            width: 100%;
        }
    </style>
</head>
<body>
    <div class="main-wrapper">
        <div class="header">
            <?php include 'includes/header.php' ?>
        </div>
        <div class="sidebar" id="sidebar">
            <?php include 'includes/side_bar.php'; ?>
        </div>
        <div class="page-wrapper">
            <div class="content">
                <div class="row">
                    <div class="col-sm-4 col-3">
                        <h4 class="page-title">Stock Atual</h4>
                    </div>
                    <div class="col-sm-8 col-9 text-right m-b-20">
                        <a href="?id=inventario" class="btn btn btn-primary btn-rounded float-right"><i class="fa fa-plus"></i> Novo Inventário</a>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="table-responsive">
                            <table id="example" class="display">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>ID</th>
                                        <th>Artigo</th>
                                        <th>Stock Min</th>
                                        <th>Stock Atual</th>
                                        <th>Lote</th> <!-- Exibe o lote -->
                                        <th>Prazo</th>
                                        <th>Status</th>
                                        <th>Ações</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="sidebar-overlay" data-reff=""></div>
    <?php include 'includes/footer_plugins.php'; ?>
    
    <link href="../datatables.min.css" rel="stylesheet"/>
    <script src="../datatables.min.js"></script>
    <script type="text/javascript" src="../js/data-table-act.js"></script>
    <script type="text/javascript" src="../js/jquery.dataTables.min.js"></script>
    <script>
        $(function() {
            // Configurar DataTable com melhor tratamento de erros
            var table = $('#example').DataTable({
                "processing": true,
                "serverSide": true,
                "pageLength": 25,
                "lengthMenu": [[10, 25, 50, 100], [10, 25, 50, 100]],
                "language": {
                    "processing": "Processando...",
                    "lengthMenu": "Mostrar _MENU_ registros por página",
                    "zeroRecords": "Nenhum registro encontrado",
                    "info": "Mostrando _START_ a _END_ de _TOTAL_ registros",
                    "infoEmpty": "Mostrando 0 a 0 de 0 registros",
                    "infoFiltered": "(filtrado de _MAX_ registros totais)",
                    "search": "Buscar:",
                    "paginate": {
                        "first": "Primeiro",
                        "last": "Último", 
                        "next": "Próximo",
                        "previous": "Anterior"
                    }
                },
                "ajax": {
                    "url": "popartgs.php",
                    "type": "GET",
                    "dataSrc": function(json) {
                        // Verificar se há erro na resposta
                        if (json.error) {
                            console.error('Erro do servidor:', json.error);
                            alert('Erro ao carregar dados: ' + json.error);
                            return [];
                        }
                        return json.data;
                    },
                    "error": function(xhr, error, code) {
                        console.error('Erro Ajax:', error);
                        console.error('Código:', code);
                        console.error('Resposta:', xhr.responseText);
                        
                        // Tentar mostrar uma mensagem mais específica
                        let errorMsg = 'Erro ao carregar dados do servidor.';
                        if (xhr.responseText) {
                            try {
                                let response = JSON.parse(xhr.responseText);
                                if (response.error) {
                                    errorMsg = response.error;
                                }
                            } catch(e) {
                                errorMsg += ' Resposta inválida do servidor.';
                            }
                        }
                        
                        alert(errorMsg);
                    }
                },
                "columns": [
                    { 
                        "data": "id",
                        "title": "#",
                        "width": "5%"
                    },
                    { 
                        "data": "idproduto",
                        "title": "ID",
                        "width": "5%"
                    },
                    { 
                        "data": "artigo",
                        "title": "Artigo",
                        "width": "25%"
                    },
                    { 
                        "data": "stock_min",
                        "title": "Stock Min",
                        "width": "10%",
                        "className": "text-center"
                    },
                    { 
                        "data": "stock",
                        "title": "Stock Atual",
                        "width": "10%",
                        "className": "text-center",
                        "render": function(data, type, row) {
                            if (type === 'display') {
                                return parseFloat(data).toFixed(0);
                            }
                            return data;
                        }
                    },
                    { 
                        "data": "lote",
                        "title": "Lote",
                        "width": "10%",
                        "className": "text-center"
                    },
                    { 
                        "data": "datas",
                        "title": "Prazo",
                        "width": "10%",
                        "className": "text-center"
                    },
                    { 
                        "data": "status",
                        "title": "Status",
                        "width": "10%",
                        "className": "text-center",
                        "orderable": false
                    },
                    {
                        "data": null,
                        "title": "Ações",
                        "width": "15%",
                        "className": "text-center",
                        "render": function (data, type, row) {
                            return `
                                <div class="btn-group" role="group">
                                    <button type="button" class="btn btn-warning btn-sm edit-stock" 
                                            data-id="${row.id}" 
                                            data-toggle="tooltip" 
                                            title="Editar Stock">
                                        <i class="fa fa-edit"></i>
                                    </button>
                                </div>
                            `;
                        },
                        "orderable": false
                    }
                ],
                "order": [[1, 'asc']], // Ordenar por nome do artigo
                "responsive": true,
                "autoWidth": false,
                "dom": '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rtip',
                "initComplete": function(settings, json) {
                    console.log('DataTable inicializado com sucesso');
                    // Inicializar tooltips
                    $('[data-toggle="tooltip"]').tooltip();
                }
            });
        
            // Event handlers para os botões
            $('#example tbody').on('click', '.view-details', function() {
                var data = table.row($(this).parents('tr')).data();
                alert('Ver detalhes do produto: ' + data.artigo);
                // Aqui você pode abrir um modal com mais detalhes
            });
        
            $('#example tbody').on('click', '.edit-stock', function() {
                var data = table.row($(this).parents('tr')).data();
    
    // Verificar se os dados foram obtidos corretamente
    if (!data) {
        alert("Erro ao obter dados da linha");
        return;
    }
    
    // Obter o ID da primeira coluna (idproduto)
    var produtoId = data.id;
    
    // Confirmação antes de ativar
    if (confirm("Tem certeza que deseja ativar o produto: " + data.artigo + "?")) {
        $.ajax({
            url: "ativar.php",
            type: "GET",
            dataType: "json",
            data: {id: produtoId}, // Usar o ID correto
            success: function(response) { // Era "sucess", correto é "success"
                console.log("Resposta do servidor:", response.status);
                
                // Verificar se a operação foi bem-sucedida
                if (response.status == "success") {
                    alert("Ativado com sucesso");
                    table.ajax.reload(); // Recarregar apenas a tabela ao invés da página inteira
                } else {
                    alert("Erro ao ativar: " + response.status);
                }
            },
            error: function(xhr, status, error) {
                console.error("Erro Ajax:", error);
                console.error("Status:", status);
                console.error("Resposta:", xhr.responseText);
                alert("Erro na requisição: " + error);
            }
        });
    }
});
        
            // Recarregar tooltips quando a tabela for redesenhada
            table.on('draw', function() {
                $('[data-toggle="tooltip"]').tooltip();
            });
        });
    </script>
</body>
</html>
