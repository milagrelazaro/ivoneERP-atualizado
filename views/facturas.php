<?php 
    session_start();
    if(!isset($_SESSION['idUsuario'])){
      header("location:../");
    }
    include_once '../conexao/index.php';
    error_reporting(E_ALL);
    $_SESSION['idUsuario'] = $_SESSION['idUsuario'];
    $_SESSION['nomeUsuario'] = $_SESSION['nomeUsuario'];
    $_SESSION['categoriaUsuario'] = $_SESSION['categoriaUsuario']; 
?>
<html>
    <head>
      <meta charset="utf-8">
      <title>FA - Factura</title>
      <link rel="shorcut icon"  href="../img/config/iCone.png">
      <link rel="stylesheet" href="bootstrap.css">
      <link rel="stylesheet" href="bootstrap.min.css">
      <link rel="stylesheet" href="all.min.css">
      <!-- Adicione o Select2 ao seu projeto -->
    <link href="datatables.min.css" rel="stylesheet"/>
  
      <style>
          *{
              font-family: system-ui;
              font-size: 10pt;
              
          }
          #example tr{
        cursor: pointer;
      }
          body{
              background: #eee;
          }
          .pdt img{
              max-width: 100%;
              width: 60%;
          }
          
          .sticky-left {
            position: -webkit-sticky;
            position: sticky;
            top: 0;
            height: 90vh;
        }
        .pdt, .lista li{
            transition: all .2s ease-in-out;
        }
        .pdt:hover{
            background: #eee;
            cursor: pointer;
            border-radius: 15px;
        }
        
        .lista li:hover{
            background: #fff;
            cursor: pointer;
        }

        /* Adiciona um estilo para a coluna fixa Ã  direita */
        .sticky-right {
            position: -webkit-sticky;
            position: sticky;
            top: 0;
            height: 90vh;
        }
        .sticky-header {
        position: -webkit-sticky;
        position: sticky;
        top: 0;
        z-index: 1000; 
    }
    
    #valorPago{
        height: 70px; /* Defina a altura desejada em pixels */
    }
    #qrcode{
        height: 40px; /* Defina a altura desejada em pixels */
        width: 100%;
    }
    
    .select2-container--default .select2-selection--single {
        height: 40px; /* Ajuste a altura conforme necess¨¢rio */
    }
    
    /* Seletor espec¨ªfico para a lista suspensa do Select2 */
    .select2-container--default .select2-dropdown--below {
        max-height: 200px; /* Ajuste a altura m¨¢xima da lista suspensa conforme necess¨¢rio */
    }
      </style>
    </head>
    <body>
              <div class="modal fade" id="exampleModal3" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                      <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h3 class="modal-title fs-5" id="exampleModalLabel">Detalhes do Pagamento</h3>
                            <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close">X</button>
                          </div>
                          <div class="modal-body">
                              <div class="col-sm-12" style="display:flex; flex-direction:column;justify-content: center;align-items: center;">
                            <h4>Valor a Pagar</h4>
                            <h1 class="ttl"></h1>
                            </div>
                            <br>
                            <div class="row">
                            <div class="col-sm-6">
                              <label class="form-label">Cliente</label><br>
                            <select class="form-select js-example-basic-single1  cliente" aria-label="Default select example" id="select" style="width: 100%;">
                                <?php 
                          $sql = "SELECT * FROM clientes";
                          $rs = mysqli_query($db, $sql);
                          while ($dados = mysqli_fetch_array($rs)) {
                        ?>
                          <option value="<?php echo $dados['id'];?>"><?php echo $dados['nome']." ".$dados['apelido'];?></option>
                        <?php
                          }
                        ?>
                            </select>
                            </div>
                            <div class="col-sm-6">
                              <label class="form-label">Utente a Facturar</label>
                              <input type="text" class="form-control utente" id="utente" placeholder="Opcional">
                            </div></div><br>
                            <div class="row">
                            <div class="col-sm-6">
                              <label class="form-label">Prazo</label>
                              <input type="date" class="form-control prazo" id="prazo">
                            </div>
                            <div class="col-sm-6">
                            <label class="form-label">Metodo de Pagamento</label><br>
                            <select class="form-select metodo" aria-label="Default select example" id="select" style="width: 100%;padding: 5px 0;">
                              <?php 
                                    $sql = "SELECT * FROM metodo_pagamento";
                                    $rs = mysqli_query($db, $sql);
                                    while ($dados = mysqli_fetch_array($rs)) {
                                ?>
                                    <option value="<?php echo $dados['id'];?>"><?php echo $dados['descricao'];?></option>
                                <?php
                                    }
                                ?>
                            </select>
                          </div>
                        </div><br>
                        <div class="row">
                        <div class="col-sm-6">
                              <label class="form-label">Condições de Pagamento</label><br>
                              
                              <select class="form-select condicoes" aria-label="Default select example" id="select" style="width: 100%;padding: 5px 0;">
                              <?php 
                                    $sql = "SELECT * FROM condicao_pagamento";
                                    $rs = mysqli_query($db, $sql);
                                    while ($dados = mysqli_fetch_array($rs)) {
                                ?>
                                    <option value="<?php echo $dados['id'];?>"><?php echo $dados['descricao'];?></option>
                                <?php
                                    }
                                ?>
                            </select>
                            </div>
                            <div class="col-sm-6">
                            <label class="form-label">Numero da Apolice</label>
                            <input type="text" class="form-control apolice" id="apolice" placeholder="Opcional">
                          </div>
                        </div><br>
                        <div class="row">
                          <div class="col-sm-4">
                            <label class="form-label">Codigo de Autorizacao 1</label>
                            <input type="text" class="form-control codigo1" id="codigo1" placeholder="Opcional">
                          </div>
                          <div class="col-sm-4">
                            <label class="form-label">Codigo de Autorizacao 2</label>
                            <input type="text" class="form-control codigo2" id="codigo2" placeholder="Opcional">
                          </div>
                          <div class="col-sm-4">
                            <label class="form-label">Codigo de Autorizacao 3</label>
                            <input type="text" class="form-control codigo3" id="codigo3" placeholder="Opcional">
                          </div>
                        </div>
                            
                          </div>
                          <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Fechar</button>
                            <button type="button" class="btn btn-primary btn_criar">Efetuar Pagamento</button>
                          </div>
                        </div>
                      </div>
              </div>

        <div class="container-fluid">
            <div class="row sticky-header">
                <div class="col-sm-1 text-center p-1" style="background: #31B3D0;color: #fff;">
                    <img src="iConewhite.png" style="max-width: 100%; width: 40%;">
                </div>
                <div class="col-sm-7" style="background: #38D0ED;color:#fff;display:flex;flex-direction:row;justify-content:space-between;">

                </div>
                <div class="col-sm-4" style="background: #fff;">
                    <ul class="list-unstyled mt-2 listou" style="display:flex;flex-direction:row;justify-content:flex-end;width: 100%;">
                        <li class="col-sm-12">
                              <input type="text" class="form-control" placeholder="QR Code aqui" id="qrcode">
                        </li>
                    </ul>
                </div>
            </div>
            <div class="row">

        
                <!-- Segunda Coluna -->
                <div class="col-sm-8 segunda1 table-responsive" style="background:#fff;display: flex;flex-direction: row;overflow: auto;height:90vh;color: #333;justify-content: center;padding-top: 1%;">
                    <table id="example" style="height: 86%;width: 100%;">
                        <thead>
                            <th>#</th>
                            <th>Familia</th>
                            <th>Descricao</th>
                            <th>Preco</th>
                            <th>Lote</th>
                            <th>Stock Disponivel</th>
                            <th>Validade</th>
                        </thead>
                        <tbody>
                            <?php
                            $sql = "
                                SELECT 
                                    p.idproduto, 
                                    p.nomeproduto, 
                                    p.precos, 
                                    (SELECT descricao FROM familia_artigos as g WHERE g.id = p.familia) as g,
                                    s.lote,
                                    s.quantidade,
                                    s.prazo,
                                    s.quantidade_inicial
                                FROM produto as p
                                LEFT JOIN stock as s ON s.produto_id = p.idproduto 
                                    AND s.prazo = (
                                        SELECT MIN(s2.prazo)
                                        FROM stock as s2
                                        WHERE s2.produto_id = p.idproduto
                                        AND s2.quantidade > 0
                                        AND s2.prazo >= CURDATE()
                                        AND s2.estado = 'ativo'
                                    )
                                ORDER BY p.nomeproduto
                            ";

                            $rs = mysqli_query($db, $sql);

                            while ($dados = mysqli_fetch_array($rs)) {
                                // Calcular porcentagem de estoque restante (apenas se o estoque inicial existir)
                                $percentual_estoque = isset($dados['quantidade_inicial']) && $dados['quantidade_inicial'] > 0
                                    ? ($dados['quantidade'] / $dados['quantidade_inicial']) * 100
                                    : 0;

                                // Verificar se o prazo está a menos de 30 dias da data atual
                                $hoje = date('Y-m-d');
                                $validade_proxima = isset($dados['prazo']) && $dados['prazo'] != null
                                    ? (strtotime($dados['prazo']) - strtotime($hoje)) / (60 * 60 * 24)
                                    : null;

                                // Definir classes de estilo com base nas condições
                                $classe_estoque = '';
                                $classe_validade = '';

                                if ($dados['quantidade'] > 0 && ($percentual_estoque <= 5 || $dados['quantidade'] <= 10)) {
                                    $classe_estoque = 'estoque-baixo';  // classe CSS para estoque baixo
                                }

                                if ($validade_proxima !== null && $validade_proxima <= 30) {
                                    $classe_validade = 'validade-proxima';  // classe CSS para validade próxima
                                }

                                // Combinar as classes
                                $classe_linha = trim($classe_estoque . ' ' . $classe_validade);
                            ?>
                            <tr class="<?php echo $classe_linha; ?>" data-idproduto="<?php echo $dados['idproduto']; ?>">
                                <td><?php echo $dados['idproduto']; ?></td>
                                <td><?php echo $dados['g']; ?></td>
                                <td><?php echo $dados['nomeproduto']; ?></td>
                                <td><?php echo $dados['precos']; ?></td>
                                <td><?php echo $dados['lote'] ?: '-'; ?></td> <!-- Mostrar '-' se não houver lote -->
                                <td><?php echo isset($dados['quantidade']) ? $dados['quantidade'] : '0'; ?></td> <!-- Mostrar '0' se não houver stock -->
                                <td><?php echo $dados['prazo'] ?: '-'; ?></td> <!-- Mostrar '-' se não houver prazo -->
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                    <!-- Defina as classes CSS para as cores -->
                    <style>
                        .estoque-baixo {
                            background-color: #ffcccc;  /* Vermelho claro para estoque baixo */
                        }
                        .validade-proxima {
                            background-color: #fff3cd;  /* Amarelo claro para validade próxima */
                        }
                    </style>
                </div>
        
                <!-- Terceira Coluna -->
                <div class="col-sm-4 sticky-right" style="padding: 0;background: #eee;">
                    <div class="col-sm-12 text-center p-2" style="display: flex;flex-direction: row;justify-content: center">
                        <h3 id="nrpedido" style="font-size: 14pt;"></h3>
                    </div>
                    <div class="col-sm-12 p-2" style="background:#fff;height:70vh;overflow:auto;" id="poptempart">
                        
                    </div>
                    <div class="col-sm-12 text-center" style="display:flex; flex-direction:row;justify-content: space-between;background:#38D0ED;height:13vh;color:#fff;">
                        <div id="cancelar" class="col-sm-6" style="display:flex; flex-direction:column;justify-content: center;align-items: center;cursor:pointer;">
                            <h4>Cancelar</h4>
                        </div>
                        <div class="col-sm-6" style="display:flex; flex-direction:column;justify-content: center;align-items: center;border-left: 1px solid #fff;cursor:pointer;" data-toggle="modal" data-target="#exampleModal3">
                            <h4>Pagar</h4>
                            <h2 class="ttl"></h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>






    <script src="jquery-3.5.1.js"></script>
    <script src="bootstrap.js"></script>
    <script src="bootstrap.min.js"></script>
    <link rel="stylesheet" href="select2.min.css">
    <script src="select2.min.js"></script>
    <script src="datatables.min.js"></script>
    <script>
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
        $(function(){
            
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
            if (!window.location.pathname.endsWith('facturas.php')) {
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
            setInterval(nrpedido, 1000);

            function nrpedido(){
              $.ajax({
                  url: 'fas/nrpedido.php',
                  type: 'GET',
                  success: function(data) {
                    $("#nrpedido").html(data);
                  },
                  error: function() {
                    $("#nrpedido").html("Ocorreu um erro ao popular o numero da fatura!");
                  }
              });
            }
      
            popprodtable();
            showtot();
            qrcodefocus();

            function popprodtable(){
                $.ajax({
                    url: 'fas/popprodtable.php',
                    type: 'GET',
                    success: function(data){
                        $("#poptempart").html(data);
                        $(".btn_diminuir").click(function() {
                            var idProduto = $(this).data("idproduto");
                            decreaseQuantity(idProduto);
                        });
                        $(".btn_aumentar").click(function() {
                            var idProduto = $(this).data("idproduto");
                            increaseQuantity(idProduto);
                        });
                        $(".qtd").change(function() {
                            var idProduto = $(this).data("idproduto");
                            var novoValor = $(this).val();
                            updateQuantity(idProduto, novoValor);
                        });
                        $(".btnremove").click(function() {
                            var idProduto = $(this).data("idproduto");
                            btnremover(idProduto);
                        });
                    }
                });
            }
            
            function decreaseQuantity(idProduto) {
                $.ajax({
                    url: 'fas/qtd_decrease.php',
                    type: 'POST',
                    data: {
                            id: idProduto
                    },
                    success: function(data){
                        popprodtable();
                        showtot();
                        qrcodefocus()
                    }
                });
            }
            
            function increaseQuantity(idProduto) {
                $.ajax({
                    url: 'fas/qtd_increase.php',
                    type: 'POST',
                    data: {
                            id: idProduto
                    },
                    success: function(data){
                        popprodtable();
                        showtot();
                        qrcodefocus()
                    }
                });
            }
            
            function updateQuantity(idProduto, novoValor) {
                $.ajax({
                    url: 'fas/qtd_update.php',
                    type: 'POST',
                    data: {
                            id: idProduto,
                            novoValor: novoValor
                    },
                    success: function(data){
                        popprodtable();
                        showtot();
                        qrcodefocus()
                    }
                });
            }
            
            function showtot() {
                $.ajax({
                    url: 'fas/show_tot.php',
                    type: 'GET',
                    success: function(data){
                        $(".ttl").html(data);
                    }
                });
            }
            function qrcodefocus() {
                $("#qrcode").focus();
            }
            
            $("#qrcode").on('change', function(){
                var codbar = $(this).val(); // Obt¨¦m o valor do input dentro da div clicada
                $.ajax({
                    type: "POST",
                    url: "vds/addarttempbarcode.php", // Especifique o arquivo PHP desejado
                    data: { codbar: codbar }, // Passa o valor do input como um par0‰9metro
                    success: function(response){
                        if(response == 1){
                            alert("O stock deste artigo e inferior ou igual a quantidade solicitada.");
                        } else if(response == 2){
                            alert("Nao foi encontrado nenhum produto com este id");
                        } else if(response == 3){
                            popprodtable();
                            showtot();
                            location.reload();
                        } else if(response == 31){
                            alert("Ocorreu um erro ao adicionar o artigo! Contacte o administrador do sistema.");
                        } else if(response == 40){
                            alert("Nao foram enviados parametros para a devida requisicao.");
                        } else if(response == 10){
                            alert("Nao foi possivel encontrar um artigo com este id.");
                        }
                        console.log(response);
                    }
                });
            
            });
            $("#example tbody tr").click(handleClick);
            function handleClick() {
                var idProduto = this.getAttribute('data-idproduto'); // Obt¨¦m o valor do input dentro da div clicada
                $.ajax({
                    type: "POST",
                    url: "fas/addarttemp.php", // Especifique o arquivo PHP desejado
                    data: { idProduto: idProduto }, // Passa o valor do input como um par0‰9metro
                    success: function(response){
                        if(response == 1){
                            alert("O stock deste artigo e inferior ou igual a quantidade solicitada.");
                        } else if(response == 2){
                            alert("O stock deste artigo e inferior ou igual a quantidade solicitada");
                        } else if(response == 3){
                            popprodtable();
                            showtot();
                            qrcodefocus();
                        } else if(response == 31){
                            alert("Ocorreu um erro ao adicionar o artigo! Contacte o administrador do sistema.");
                        } else if(response == 40){
                            alert("Nao foram enviados parametros para a devida requisicao.");
                        } else if(response == 10){
                            alert("Nao foi possivel encontrar um artigo com este id.");
                        }else if(response == 7){
                            alert("Artigo fora de estoque ou expirado.");
                        }
                        console.log(response);
                    }
                });
            }
            
            $(".btn_criar").click(function(){
                criarpedido();
            });
            //processamento para criar o pedido
            function criarpedido() {
                if (confirm("Tem certeza de que deseja efetuar o pagamento?")) {
                    var cliente = $(".cliente").val();
                    if(cliente == ""){
                        alert("Informe algum cliente!");
                    }else{
                       //alert(cliente+":cliente modo:"+modo+" valor:"+valor+" mesa:"+mesa);
                        $.ajax({
                            type: "POST",
                            url: "fas/criarpedido.php", // Especifique o arquivo PHP desejado
                            data: {
                              cliente: cliente,
                              utente: $(".utente").val(),
                              prazo: $(".prazo").val(),
                              metodo: $(".metodo").val(),
                              condicoes: $(".condicoes").val(),
                              apolice: $(".apolice").val(),
                              codigo1: $(".codigo1").val(),
                              codigo2: $(".codigo2").val(),
                              codigo3: $(".codigo3").val()
                            },
                            success: function(data){
                                if (data == 1) {
                                  alert("Informe o cliente por favor!");
                                }else if(data == 2){
                                  alert('Nao e possivel criar um documento para uma serie anterior ou posterior! Por favor atualize o numero de serie para o ano atual.');
                                }else{
                                  window.open("fa_pdf.php?id_fatura="+data+"");
                                  location.reload();
                                }
                            },
                            error: function(){
                                alert("Ocorreu um erro com a requisicao ajax");
                            }
                        }); 
                    }
                }
            }
        
            // Atribua a fun0Š40Š0o ao manipulador de evento de clique
            

            
            $('.js-example-basic-single').select2();
            $('.js-example-basic-single1').select2();
            
            $("#cancelar").click(function() {
              if (confirm("Tem certeza de que deseja remover estes items?")){
                $.ajax({
                        url: 'fas/artremoveall.php', // Seu arquivo PHP para remover o item
                        method: 'POST',
                        success: function(response) {
                            popprodtable();
                            showtot();
                            qrcodefocus();
                            console.log(response); // Exemplo de sa¨ªda de resposta do servidor
                        },
                        error: function(xhr, status, error) {
                            // Lidar com erros de requisi0Š40Š0o Ajax, se necess¨¢rio
                            console.error(xhr.responseText);
                        }
                    });
              }
            });
            function btnremover(idProduto){
                // Exiba uma caixa de di¨¢logo de confirma0Š40Š0o
                if (confirm("Tem certeza de que deseja remover este item?")) {
                    // Obtenha o ID do produto associado a este bot0Š0o
                    var idProduto = idProduto;
                    
                    // Enviar requisi0Š40Š0o Ajax para remover o item
                    $.ajax({
                        url: 'fas/artremove.php', // Seu arquivo PHP para remover o item
                        method: 'POST',
                        data: { idProduto: idProduto },
                        success: function(response) {
                            popprodtable();
                            showtot();
                            qrcodefocus();
                            console.log(response); // Exemplo de sa¨ªda de resposta do servidor
                        },
                        error: function(xhr, status, error) {
                            // Lidar com erros de requisi0Š40Š0o Ajax, se necess¨¢rio
                            console.error(xhr.responseText);
                        }
                    });
                }
            }
            
            $('#example').DataTable();
        });
    </script>
    </body>
</html>