<?php 
session_start();
if(!isset($_SESSION['idUsuario'])){
	header("location:../../");
}
include '../../conexao/index.php';

$_SESSION['idUsuario'] = $_SESSION['idUsuario'];
$_SESSION['nomeUsuario'] = $_SESSION['nomeUsuario'];
$_SESSION['categoriaUsuario'] = $_SESSION['categoriaUsuario']; 

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <?php include 'includes/head.php'; ?>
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
            <?php 
                if ($_SESSION['categoriaUsuario'] != "armazem") {
            ?>
            <div class="content">
            	<div class="row">
                    <div class="col-md-6 col-sm-6 col-lg-6 col-xl-3">
                        <div class="dash-widget">
							<span class="dash-widget-bg1"><i class="fa fa-ticket" aria-hidden="true"></i></span>
							<div class="dash-widget-info text-right">
								
								<?php 
                                    $sql = "SELECT count(id) as t FROM factura WHERE statuss = 0";
                                    $rs = mysqli_query($db,$sql);
                                    while ($dados = mysqli_fetch_array($rs)) {
                                ?>
                                    <h3><?php echo $dados['t']; ?></h3>
                                <?php
                                    }
                                ?>
								<span class="widget-title1">Facturas Pendentes <i class="fa fa-check" aria-hidden="true"></i></span>
							</div>
                        </div>
                    </div>
                    <div class="col-md-6 col-sm-6 col-lg-6 col-xl-3">
                        <div class="dash-widget">
                            <span class="dash-widget-bg2"><i class="fa fa-ticket"></i></span>
                            <div class="dash-widget-info text-right">
                                <?php 
                                    $sql = "SELECT count(id) as tttt FROM recibo";
                                    $rs = mysqli_query($db,$sql);
                                    while ($dados = mysqli_fetch_array($rs)) {
                                ?>
                                    <h3><?php echo $dados['tttt']; ?></h3>
                                <?php
                                    }
                                ?>
                                <span class="widget-title2">Recibos <i class="fa fa-check" aria-hidden="true"></i></span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-sm-6 col-lg-6 col-xl-3">
                        <div class="dash-widget">
                            <span class="dash-widget-bg3"><i class="fa fa-ticket" aria-hidden="true"></i></span>
                            <div class="dash-widget-info text-right">
                                <?php 
                                    $sql = "SELECT count(id) as ttt FROM nota_de_credito";
                                    $rs = mysqli_query($db,$sql);
                                    while ($dados = mysqli_fetch_array($rs)) {
                                ?>
                                    <h3><?php echo $dados['ttt']; ?></h3>
                                <?php
                                    }
                                ?>
                                <span class="widget-title3">Notas de Crédito <i class="fa fa-check" aria-hidden="true"></i></span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-sm-6 col-lg-6 col-xl-3">
                        <div class="dash-widget">
                            <span class="dash-widget-bg4"><i class="fa fa-ticket" aria-hidden="true"></i></span>
                            <div class="dash-widget-info text-right">
                                <?php 
                                    $sql4 = "SELECT count(idpedido) as tt FROM pedido";
                                    $rs4 = mysqli_query($db,$sql4);
                                    while ($dados4 = mysqli_fetch_array($rs4)) {
                                ?>
                                    <h3><?php echo $dados4['tt']; ?></h3>
                                <?php
                                    }
                                ?>
                                <span class="widget-title4">Vendas a Dinheiro <i class="fa fa-check" aria-hidden="true"></i></span>
                            </div>
                        </div>
                    </div>
                </div>
				<div class="row">
					<div class="col-12 col-md-6 col-lg-6 col-xl-6">
						<div class="card">
							<div class="card-header">
								<h4 class="card-title d-inline-block">Transações Recentes</h4>
							</div>
							<div class="card-body p-0">
								<div class="table-responsive">
									<table class="table mb-0">
										<thead class="d-none">
											<tr>
												<th>Patient Name</th>
												<th>Doctor Name</th>
												<th>Timing</th>
											</tr>
										</thead>
										<tbody class="transacao">
											
											
										</tbody>
									</table>
								</div>
							</div>
						</div>
					</div>
                    <div class="col-12 col-md-10 col-lg-10 col-xl-6">
                        <div class="card member-panel">
							<div class="card-header bg-white">
								<h4 class="card-title mb-0">Caixas</h4>
							</div>
                            <div class="card-body">
                                <ul class="contact-list" id="caixas">
                                    
  
                                </ul>
                            </div>
                   
                        </div>
                    </div>
				</div>
            </div>
            <?php
                }else if ($_SESSION['categoriaUsuario'] == "armazem") {
            ?>
                <div class="content">
                    <div class="row">
                        <div class="col-md-6 col-sm-6 col-lg-6 col-xl-3">
                            <div class="dash-widget">
                                <span class="dash-widget-bg1"><i class="fa fa-ticket" aria-hidden="true"></i></span>
                                <div class="dash-widget-info text-right">
                                    
                                    <?php 
                                        $sql = "SELECT count(id) as t FROM entrada_stock";
                                        $rs = mysqli_query($db,$sql);
                                        while ($dados = mysqli_fetch_array($rs)) {
                                    ?>
                                        <h3><?php echo $dados['t']; ?></h3>
                                    <?php
                                        }
                                    ?>
                                    <span class="widget-title1">Entrada de Stock <i class="fa fa-check" aria-hidden="true"></i></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-6 col-lg-6 col-xl-3">
                            <div class="dash-widget">
                                <span class="dash-widget-bg2"><i class="fa fa-ticket"></i></span>
                                <div class="dash-widget-info text-right">
                                    <?php 
                                        $sql = "SELECT count(id) as tttt FROM saida_stock";
                                        $rs = mysqli_query($db,$sql);
                                        while ($dados = mysqli_fetch_array($rs)) {
                                    ?>
                                        <h3><?php echo $dados['tttt']; ?></h3>
                                    <?php
                                        }
                                    ?>
                                    <span class="widget-title2">Saida de Stock <i class="fa fa-check" aria-hidden="true"></i></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-6 col-lg-6 col-xl-3">
                            <div class="dash-widget">
                                <span class="dash-widget-bg3"><i class="fa fa-ticket" aria-hidden="true"></i></span>
                                <div class="dash-widget-info text-right">
                                    <?php 
                                        $sql = "SELECT count(id) as ttt FROM requisicao_interna";
                                        $rs = mysqli_query($db,$sql);
                                        while ($dados = mysqli_fetch_array($rs)) {
                                    ?>
                                        <h3><?php echo $dados['ttt']; ?></h3>
                                    <?php
                                        }
                                    ?>
                                    <span class="widget-title3">Requisição Interna <i class="fa fa-check" aria-hidden="true"></i></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-6 col-lg-6 col-xl-3">
                            <div class="dash-widget">
                                <span class="dash-widget-bg4"><i class="fa fa-ticket" aria-hidden="true"></i></span>
                                <div class="dash-widget-info text-right">
                                    <?php 
                                        $sql4 = "SELECT count(id) as tt FROM requisicao_externa";
                                        $rs4 = mysqli_query($db,$sql4);
                                        while ($dados4 = mysqli_fetch_array($rs4)) {
                                    ?>
                                        <h3><?php echo $dados4['tt']; ?></h3>
                                    <?php
                                        }
                                    ?>
                                    <span class="widget-title4">Requisição Externa <i class="fa fa-check" aria-hidden="true"></i></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                </div>
            <?php 
                }
            ?>
        </div>
    </div>
    <div class="sidebar-overlay" data-reff=""></div>
    <?php include 'includes/footer_plugins.php'; ?>
    <script type="text/javascript">
        // Função definida no escopo global para estar acessível em todo lugar
        function atualizarStockConsumoMedio() {
            console.log("Verificando produtos com estoque abaixo do consumo médio...");
            // Adicionar um timestamp para evitar cache
            var noCache = new Date().getTime();
            
            $.ajax({
                url: "admin/daos/atualizarStockConsumoMedio.php?nocache=" + noCache,
                type: "GET",
                dataType: "json",
                success: function(response) {
                    console.log("Resposta recebida:", response);
                    
                    // Resetar contador de tentativas
                    window.stockCheckRetryCount = 0;
                    
                    if (response.status === 'sucesso') {
                        var quantidade = response.quantidade;
                        
                        if (quantidade > 0) {
                            console.log("Artigos com estoque baixo encontrados:", quantidade);
                            // Armazenar localmente a última verificação
                            localStorage.setItem('ultimaVerificacaoStock', new Date().toISOString());
                            localStorage.setItem('quantidadeArtigosBaixo', quantidade);
                            
                            // Contar produtos críticos (valor absoluto ou percentual)
                            var produtosCriticos = 0;
                            if (response.produtos && Array.isArray(response.produtos)) {
                                produtosCriticos = response.produtos.filter(function(p) {
                                    return p.tipo_alerta === 'absoluto' || p.tipo_alerta === 'percentual';
                                }).length;
                                
                                localStorage.setItem('artigosCriticos', produtosCriticos);
                                console.log("Artigos em estado crítico:", produtosCriticos);
                            }
                            
                            // Sempre mostrar o alerta visual
                            console.log("Mostrando alerta visual");
                            setTimeout(function() {
                                mostrarAlertaVisual(quantidade);
                            }, 500);
                            
                            // FORÇAR envio de notificação - Sem verificação de permissão
                            enviarNotificacaoForcada(quantidade);
                        } else {
                            console.log("Nenhum artigo com estoque abaixo do consumo médio encontrado.");
                        }
                    } else {
                        console.error("Erro na resposta da verificação de estoque:", response.mensagem);
                    }
                },
                error: function(xhr, status, error) {
                    console.error("Erro ao verificar estoque:", error);
                    
                    // Incrementar contador de tentativas
                    window.stockCheckRetryCount = (window.stockCheckRetryCount || 0) + 1;
                    
                    if (window.stockCheckRetryCount < 3) {
                        console.log("Tentando novamente em 5 segundos... (Tentativa " + window.stockCheckRetryCount + "/3)");
                        setTimeout(atualizarStockConsumoMedio, 5000);
                    } else {
                        console.error("Número máximo de tentativas alcançado. Desistindo.");
                    }
                }
            });
        }
        
        // Nova função para forçar a notificação sem verificações
        function enviarNotificacaoForcada(quantidade) {
            console.log("FORÇANDO NOTIFICAÇÃO para " + quantidade + " produtos");
            
            if (!("Notification" in window)) {
                console.log("Este navegador não suporta notificações");
                return;
            }
            
            // Solicitar permissão e mostrar imediatamente
            if (Notification.permission === "granted") {
                // Já temos permissão, mostrar notificação
                mostrarNotificacaoReal(quantidade);
            } else if (Notification.permission !== "denied") {
                // Solicitar permissão
                Notification.requestPermission().then(function(permission) {
                    if (permission === "granted") {
                        mostrarNotificacaoReal(quantidade);
                    }
                });
            }
        }
        
        // Função que realmente mostra a notificação
        function mostrarNotificacaoReal(quantidade) {
            // Mensagem da notificação
            var mensagem = "Existem " + quantidade + " artigos com estoque abaixo do consumo médio mensal.";
            var titulo = "Artigos com estoque abaixo do consumo médio";
            
            // Verificar produtos críticos
            var artigosCriticos = localStorage.getItem('artigosCriticos');
            if (artigosCriticos && parseInt(artigosCriticos) > 0) {
                titulo = "⚠️ ALERTA: Estoque crítico em " + artigosCriticos + " artigos";
                mensagem = "Há " + artigosCriticos + " artigos com estoque CRÍTICO!";
            }
            
            // URL de destino
            var url = window.location.origin + '/views/admin/consumo_artigos_baixo.php';
            
            try {
                // Criar a notificação de forma simples
                var notification = new Notification(titulo, {
                    body: mensagem,
                    icon: window.location.origin + "/img/config/iCone.png",
                    tag: 'stock-notification',
                    requireInteraction: true
                });
                
                console.log("Notificação criada com sucesso!", notification);
                
                // Evento de clique simplificado
                notification.onclick = function() {
                    console.log("Notificação clicada, redirecionando para", url);
                    window.open(url, '_blank');
                    this.close();
                };
            } catch(e) {
                console.error("Erro ao criar notificação:", e);
            }
        }
        
        // Função para mostrar alerta visual na página
        function mostrarAlertaVisual(quantidade) {
            console.log("Iniciando função mostrarAlertaVisual para " + quantidade + " produtos");
            
            // Verificar se o alerta já existe para evitar duplicidade
            if (document.getElementById('alerta-estoque-baixo')) {
                console.log("Alerta visual já existe, não criando duplicado");
                return;
            }
            
            // IMPORTANTE: Ignorar qualquer configuração de adiamento
            // var adiarAte = localStorage.getItem('adiarAlertaEstoque');
            // if (adiarAte && parseInt(adiarAte) > new Date().getTime()) {
            //     console.log("Alerta adiado pelo usuário até " + new Date(parseInt(adiarAte)).toLocaleString());
            //     return;
            // }
            
            console.log("Criando alerta visual agora");
            
            // Criar um elemento de alerta mais chamativo e interativo
            var alerta = document.createElement('div');
            alerta.id = 'alerta-estoque-baixo';
            alerta.className = 'alert alert-danger';
            alerta.style.position = 'fixed';
            alerta.style.top = '40px';
            alerta.style.left = '20px';
            alerta.style.zIndex = '9999';
            alerta.style.minWidth = '300px';
            alerta.style.maxWidth = '450px';
            alerta.style.boxShadow = '0 4px 8px rgba(0,0,0,0.2)';
            alerta.style.borderLeft = '5px solid #dc3545';
            alerta.style.padding = '15px';
            alerta.style.display = 'none'; // Começar invisível para animar
            
            // Tentar obter informações adicionais do localStorage
            var mensagem = "Existem " + quantidade + " artigos com estoque abaixo do consumo médio mensal.";
            var tipoAlerta = "Atenção";
            
            try {
                var artigosCriticos = localStorage.getItem('artigosCriticos');
                if (artigosCriticos && parseInt(artigosCriticos) > 0) {
                    mensagem = "Há " + artigosCriticos + " artigos com estoque CRÍTICO!";
                    tipoAlerta = "ALERTA CRÍTICO";
                }
            } catch (e) {
                console.error("Erro ao verificar localStorage:", e);
            }
            
            // Conteúdo do alerta com título e botões
            alerta.innerHTML = `
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                    <strong style="color: #dc3545; font-size: 16px;">⚠️ ${tipoAlerta}</strong>
                    <button type="button" class="close" style="font-size: 20px; cursor: pointer;">&times;</button>
                </div>
                <p>${mensagem}</p>
                <div style="text-align: right; margin-top: 10px;">
                    <button id="btn-ver-produtos" class="btn btn-sm btn-danger">Verificar Agora</button>
                    <button id="btn-adiar" class="btn btn-sm btn-outline-secondary ml-2">Lembrar Depois</button>
                </div>
            `;
            
            // Adicionar o alerta à página
            document.body.appendChild(alerta);
            
            // Animar o aparecimento do alerta
            setTimeout(function() {
                alerta.style.display = 'block';
                alerta.style.opacity = '0';
                alerta.style.transform = 'translateX(50px)';
                alerta.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                
                setTimeout(function() {
                    alerta.style.opacity = '1';
                    alerta.style.transform = 'translateX(0)';
                }, 50);
            }, 100);
            
            // Log para confirmar que o alerta foi criado
            console.log("Alerta visual criado e adicionado ao DOM:", alerta);
            
            // Manipulador para fechar o alerta
            alerta.querySelector('.close').addEventListener('click', function() {
                fecharAlertaComAnimacao(alerta);
            });
            
            // Manipulador para o botão "Verificar Agora"
            alerta.querySelector('#btn-ver-produtos').addEventListener('click', function() {
                // URL consistente com a usada nas notificações
                var url = window.location.origin + '/views/admin/consumo_artigos_baixo.php';
                
                try {
                    // Verificar se estamos em um iframe ou na janela principal
                    if (window.top !== window.self) {
                        // Estamos em um iframe
                        window.top.location.href = url;
                    } else {
                        // Abrir em uma nova aba
                        window.open(url, '_blank');
                    }
                } catch(e) {
                    console.error("Erro ao redirecionar:", e);
                    // Tentativa de fallback
                    window.open(url, '_blank');
                }
                
                fecharAlertaComAnimacao(alerta);
            });
            
            // Manipulador para o botão "Lembrar Depois"
            alerta.querySelector('#btn-adiar').addEventListener('click', function() {
                // Programar para mostrar o alerta novamente após 1 hora
                localStorage.setItem('adiarAlertaEstoque', new Date().getTime() + 3600000);
                
                fecharAlertaComAnimacao(alerta);
                console.log("Alerta adiado por 1 hora, voltará às " + new Date(new Date().getTime() + 3600000).toLocaleTimeString());
            });
        }
        
        // Função para fechar o alerta com animação
        function fecharAlertaComAnimacao(elemento) {
            elemento.style.opacity = '0';
            elemento.style.transform = 'translateX(50px)';
            
            setTimeout(function() {
                elemento.remove();
            }, 500);
        }
    	$(function() {
    	    // Remover qualquer adiamento de alertas armazenado
            localStorage.removeItem('adiarAlertaEstoque');
            console.log("Valores de adiamento de alerta removidos do localStorage");
            
            // Força a solicitação de permissão logo no carregamento da página
            setTimeout(function() {
                if ("Notification" in window) {
                    console.log("Status atual da permissão de notificação:", Notification.permission);
                    if (Notification.permission !== "granted") {
                        console.log("Solicitando permissão para notificações...");
                        Notification.requestPermission().then(function(permission) {
                            console.log("Permissão de notificação atualizada para:", permission);
                        });
                    }
                }
            }, 1000);
            
            // Sempre verificar o estoque ao carregar a página - executar imediatamente
            console.log("Página carregada - iniciando verificação de estoque imediatamente");
            atualizarStockConsumoMedio();
            
            // NOVIDADE: Forçar notificação direto no carregamento da página
            setTimeout(function() {
                // Quantidade padrão (será atualizada pela verificação de estoque)
                var qtd = 5;
                // Se tivermos dados armazenados, usar esses dados
                if (localStorage.getItem('quantidadeArtigosBaixo')) {
                    qtd = parseInt(localStorage.getItem('quantidadeArtigosBaixo'));
                }
                console.log("FORÇANDO NOTIFICAÇÃO INICIAL com " + qtd + " produtos");
                
                // Criar notificação diretamente, sem verificações adicionais
                if ("Notification" in window) {
                    // Tentar solicitar permissão e mostrar notificação imediatamente
                    if (Notification.permission === "granted") {
                        mostrarNotificacaoGarantida(qtd);
                    } else {
                        // Se não temos permissão, solicitar e tentar mostrar
                        Notification.requestPermission().then(function(permission) {
                            console.log("Permissão atualizada para: " + permission);
                            if (permission === "granted") {
                                mostrarNotificacaoGarantida(qtd);
                            } else {
                                console.log("Permissão negada pelo usuário, mostrando apenas alerta visual");
                                // Garantir que ao menos o alerta visual é mostrado
                                setTimeout(function() {
                                    mostrarAlertaVisual(qtd);
                                }, 500);
                            }
                        });
                    }
                } else {
                    console.log("Este navegador não suporta notificações");
                    // Garantir que ao menos o alerta visual é mostrado
                    setTimeout(function() {
                        mostrarAlertaVisual(qtd);
                    }, 500);
                }
            }, 2000); // Pequeno atraso para garantir que a página tenha carregado completamente
            
            // Configurar verificação periódica a cada 1 hora APENAS se não estivermos na página principal
            if (!window.location.pathname.endsWith('index.php')) {
                setInterval(function() {
                    console.log("Verificação periódica de estoque...");
                    atualizarStockConsumoMedio();
                }, 3600000); // 1 hora em milissegundos
            }
            
            // Adicionar estilos CSS para garantir que o alerta seja visível em qualquer layout
            var style = document.createElement('style');
            style.innerHTML = `
                #alerta-estoque-baixo {
                    position: fixed !important;
                    z-index: 9999 !important;
                    box-shadow: 0 4px 8px rgba(0,0,0,0.2) !important;
                    border-radius: 4px !important;
                    font-family: Arial, sans-serif !important;
                }
                
                #alerta-estoque-baixo p {
                    margin-bottom: 10px !important;
                }
                
                #alerta-estoque-baixo button.btn {
                    font-size: 12px !important;
                    padding: 4px 10px !important;
                }
                
                #alerta-estoque-baixo .close {
                    background: none !important;
                    border: none !important;
                    padding: 0 !important;
                    color: #999 !important;
                    font-size: 20px !important;
                }
                
                #alerta-estoque-baixo .close:hover {
                    color: #333 !important;
                }
            `;
            document.head.appendChild(style);
    		setInterval(atualizarProdutosMaisVendidos, 1000);
    		setInterval(atualizarVendasRecentes, 1000);
    		setInterval(atualizarTotalDiario, 1000);
            atualizarStockMin();
    		function atualizarProdutosMaisVendidos() {
    			$.ajax({
    				url: 'daos/atualizarProdutosMaisVendidos.php',
    				type: 'GET',
    				success: function(data){
    					$(".tb1").html(data);
    				},
    				error: function(){
    					$(".tb1").html("<tr><td colspan='4'>Erro ao popular os produtos mais vendidos!</td></tr>")
    				}
    			});
    		}
            function atualizarStockMin() {
    			$.ajax({
    				url: 'daos/atualizarStockMin.php',
    				type: 'GET',
    				success: function(data){
    					if (data != 0) {
					      // Código para exibir a notificação quando o registro for encontrado
					      if ("Notification" in window) {
					        Notification.requestPermission().then(function (permission) {
					          if (permission === "granted") {
					            var notification = new Notification("Artigos em rotura", {
					              body: "Sao "+data+" artigos em rotura",
					            });

					            notification.onclick = function () {
					              window.location.href = "stockmin_artigos.php";
					            };
					          }
					        });
					      }
					    } else {
					      // Código para tratar quando o registro não for encontrado
					    }
    				},
    				error: function(){
    					alert("Erro ao popular os artigos com stock min!")
    				}
    			});
    		}
    		function atualizarVendasRecentes() {
    			$.ajax({
    				url: 'daos/atualizarVendasRecentes.php',
    				type: 'GET',
    				success: function(data){
    					$(".tb2").html(data);
    				},
    				error: function(){
    					$(".tb2").html("<tr><td colspan='4'>Erro ao popular as vendas mais recentes!</td></tr>")
    				}
    			});
    		}
    		function atualizarTotalDiario() {
    			$.ajax({
    				url: 'daos/atualizarTotalDiario.php',
    				type: 'GET',
    				success: function(data){
    					$(".ac").html(data);
    				},
    				error: function(){
    					$(".ac").html("Erro ao popular o total diario!")
    				}
    			});
    		}

    		setInterval(atualizartransacoes, 1000);

    		function atualizartransacoes() {
    			$.ajax({
    				url: 'daos/atualizartransacoes.php',
    				type: 'GET',
    				success: function(data){
    					$(".transacao").html(data);
    				},
    				error: function(){
    					$(".transacao").html("<tr><td colspan='4'>Erro ao popular as transacoes!</td></tr>")
    				}
    			});
    		}

    		setInterval(atualizarcaixas, 1000);

    		function atualizarcaixas() {
    			$.ajax({
    				url: 'daos/atualizarcaixas.php',
    				type: 'GET',
    				success: function(data){
    					$("#caixas").html(data);
    				},
    				error: function(){
    					$("#caixas").html("<li>Erro ao popular os caixas!</li>")
    				}
    			});
    		}
    		
    		
    		
    				
    	});
    </script>
</body>



</html>