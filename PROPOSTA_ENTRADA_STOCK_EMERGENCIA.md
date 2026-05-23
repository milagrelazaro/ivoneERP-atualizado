# Proposta: Entrada de Stock de Emergência

## 🎯 Conceito

**Entrada de Stock** = Funcionalidade de **emergência** para situações onde:
- Não há acesso físico ao armazém
- Compra urgente externa
- Necessidade de continuar operando

**Acesso:** Apenas **Admin** e **Gerente**

---

## 🔄 Fluxo Proposto

### **Entrada de Stock de Emergência:**
```
Compra Urgente → Entrada Stock (emergência)
                      ↓
        ┌─────────────┴─────────────┐
        ↓                           ↓
  armazem_stock              stock (prateleiras)
  (registro virtual)         (disponível para venda)
        ↓
  Flag: origem='entrada_emergencia'
```

### **Diferença dos Fluxos:**

#### **Fluxo Normal (Armazém):**
```
Compra → Armazém Físico → armazem_stock → Transferência → stock
```

#### **Fluxo Emergência:**
```
Compra Urgente → Entrada Stock → armazem_stock + stock (simultâneo)
                                  ↓
                            Flag: origem='emergencia'
```

---

## 📋 Implementação Técnica

### **1. Modificar Tabela `armazem_stock`**

Adicionar campo para identificar origem:

```sql
ALTER TABLE `armazem_stock` 
ADD COLUMN `origem` ENUM('entrada_normal', 'entrada_emergencia', 'transferencia') 
DEFAULT 'entrada_normal' AFTER `estado`;

ALTER TABLE `armazem_stock`
ADD COLUMN `sincronizado_prateleira` TINYINT(1) DEFAULT 0 
COMMENT 'Se 1, já foi para prateleiras automaticamente';
```

### **2. Modificar Tabela `entrada_stock`**

Adicionar campo para vincular ao armazém:

```sql
ALTER TABLE `entrada_stock`
ADD COLUMN `armazem_id` INT(11) NULL AFTER `user`,
ADD COLUMN `tipo` ENUM('normal', 'emergencia') DEFAULT 'emergencia' AFTER `armazem_id`,
ADD CONSTRAINT `entrada_stock_armazem_fk` 
FOREIGN KEY (`armazem_id`) REFERENCES `armazem` (`id`) ON DELETE SET NULL;
```

### **3. Modificar Tabela `stock`**

Adicionar rastreabilidade:

```sql
ALTER TABLE `stock`
ADD COLUMN `origem` ENUM('armazem', 'entrada_emergencia') DEFAULT 'armazem' AFTER `estado`,
ADD COLUMN `entrada_stock_id` INT(11) NULL AFTER `origem`,
ADD CONSTRAINT `stock_entrada_fk` 
FOREIGN KEY (`entrada_stock_id`) REFERENCES `entrada_stock` (`id`) ON DELETE SET NULL;
```

---

## 🔧 Refatoração do Código

### **Arquivo: `estk/criarestock.php`**

**Lógica Atual:**
```php
// Insere direto em stock
INSERT INTO stock (produto_id, quantidade, lote, prazo, ...)
```

**Nova Lógica:**
```php
// 1. Criar documento entrada_stock
$sql = "INSERT INTO entrada_stock (serie, user, armazem_id, tipo, data) 
        VALUES (?, ?, ?, 'emergencia', NOW())";

// 2. Para cada produto:
foreach ($produtos as $produto) {
    // 2a. Inserir em armazem_stock (registro virtual)
    $sql = "INSERT INTO armazem_stock 
            (armazem_id, produto_id, quantidade, lote, prazo, preco_custo, 
             fornecedor, usuario_entrada, origem, sincronizado_prateleira, estado)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'entrada_emergencia', 1, 'ativo')";
    
    // 2b. Inserir em stock (prateleiras - disponível imediatamente)
    $sql = "INSERT INTO stock 
            (produto_id, quantidade, lote, prazo, preco_custo, fornecedor, 
             usuario_entrada, origem, entrada_stock_id, estado)
            VALUES (?, ?, ?, ?, ?, ?, ?, 'entrada_emergencia', ?, 'ativo')";
    
    // 2c. Registrar movimentação
    $sql = "INSERT INTO movimentacao_stock 
            (tipo, armazem_origem_id, produto_id, lote, quantidade, 
             usuario_id, observacao, data_movimentacao)
            VALUES ('entrada_armazem', ?, ?, ?, ?, ?, 
                    'Entrada de emergência - Direto para prateleiras', NOW())";
}
```

---

## 🔐 Controle de Acesso

### **1. Criar Níveis de Usuário**

**Tabela `users`** - Adicionar campo:
```sql
ALTER TABLE `users`
ADD COLUMN `nivel_acesso` ENUM('usuario', 'gerente', 'admin') DEFAULT 'usuario';
```

### **2. Middleware de Verificação**

**Arquivo: `admin/entrada_stock.php`**

```php
<?php
session_start();
include_once '../conexao/index.php';

// Verificar se usuário tem permissão
$userID = $_SESSION['idUsuario'];
$sql = "SELECT nivel_acesso, categoria FROM users WHERE id = ?";
$stmt = mysqli_prepare($db, $sql);
mysqli_stmt_bind_param($stmt, "i", $userID);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

// Apenas Admin ou Gerente
if (!in_array($user['nivel_acesso'], ['admin', 'gerente']) && 
    !in_array($user['categoria'], ['Admin', 'Gerente'])) {
    header("Location: dashboard.php?error=acesso_negado");
    exit;
}
?>
```

### **3. Menu Lateral Condicional**

**Arquivo: `admin/includes/sidebar.php`**

```php
<?php
// Verificar nível de acesso
$userID = $_SESSION['idUsuario'];
$sql = "SELECT nivel_acesso, categoria FROM users WHERE id = ?";
$stmt = mysqli_prepare($db, $sql);
mysqli_stmt_bind_param($stmt, "i", $userID);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

$isAdminOrGerente = in_array($user['nivel_acesso'], ['admin', 'gerente']) || 
                    in_array($user['categoria'], ['Admin', 'Gerente']);
?>

<!-- Menu Gestão de Stock -->
<li class="submenu">
    <a href="#"><i class="la la-cube"></i> <span>Gestão de Stock</span> <span class="menu-arrow"></span></a>
    <ul style="display: none;">
        <li><a href="dashboard_stock.php">Dashboard</a></li>
        
        <!-- Entrada de Stock - APENAS Admin/Gerente -->
        <?php if ($isAdminOrGerente): ?>
        <li class="submenu">
            <a href="#"><i class="la la-download"></i> Entrada de Stock</a>
            <ul>
                <li><a href="entrada_stock.php">
                    <i class="fa fa-exclamation-triangle text-warning"></i> 
                    Entrada Emergência
                </a></li>
                <li><a href="rel_entrada_stock.php">Histórico</a></li>
            </ul>
        </li>
        <?php endif; ?>
        
        <!-- Armazéns - Todos -->
        <li class="submenu">
            <a href="#"><i class="la la-warehouse"></i> Armazéns</a>
            <ul>
                <li><a href="armazem_stock.php">Entrada Normal</a></li>
                <li><a href="armazem_detalhes.php">Stock em Armazém</a></li>
                <li><a href="armazem_movimentos.php">Transferências</a></li>
            </ul>
        </li>
        
        <!-- Saída de Stock - Todos -->
        <li><a href="saida_stock.php">Saída de Stock</a></li>
        
        <!-- Inventário - Todos -->
        <li class="submenu">
            <a href="#"><i class="la la-clipboard-list"></i> Inventário</a>
            <ul>
                <li><a href="inventario.php?tipo=prateleiras">Prateleiras</a></li>
                <li><a href="inventario.php?tipo=armazem">Armazéns</a></li>
                <li><a href="inventario.php?tipo=consolidado">Consolidado</a></li>
            </ul>
        </li>
        
        <!-- Histórico - Todos -->
        <li class="submenu">
            <a href="#"><i class="la la-history"></i> Histórico</a>
            <ul>
                <li><a href="historico_stock_produto.php">Por Produto</a></li>
                <li><a href="historico_armazem.php">Por Armazém</a></li>
                <li><a href="historico_geral.php">Geral</a></li>
            </ul>
        </li>
        
        <!-- Relatórios - Admin/Gerente -->
        <?php if ($isAdminOrGerente): ?>
        <li class="submenu">
            <a href="#"><i class="la la-file-pdf"></i> Relatórios</a>
            <ul>
                <li><a href="relatorio_movimentacao.php">Movimentações</a></li>
                <li><a href="relatorio_valor_stock.php">Valor do Stock</a></li>
                <li><a href="relatorio_rotatividade.php">Rotatividade</a></li>
            </ul>
        </li>
        <?php endif; ?>
    </ul>
</li>
```

---

## 📊 Interface da Entrada de Emergência

### **Arquivo: `admin/entrada_stock.php`**

Adicionar **alerta visual** indicando que é emergência:

```html
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title">
                <i class="fa fa-exclamation-triangle text-warning"></i>
                Entrada de Stock de Emergência
            </h3>
            <div class="alert alert-warning mt-3">
                <i class="fa fa-info-circle"></i>
                <strong>Atenção:</strong> Esta funcionalidade é para situações de emergência. 
                Os produtos serão registrados no armazém e disponibilizados imediatamente nas prateleiras.
                <br>
                <small>Para entradas normais, use: <a href="armazem_stock.php">Entrada Normal (Armazém)</a></small>
            </div>
        </div>
    </div>
</div>

<!-- Formulário -->
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Dados da Entrada</h4>
                
                <!-- Selecionar Armazém (obrigatório) -->
                <div class="form-group">
                    <label>Armazém de Registro <span class="text-danger">*</span></label>
                    <select class="form-control select2" name="armazem_id" required>
                        <option value="">Selecione o armazém...</option>
                        <?php
                        $sql = "SELECT id, nome FROM armazem WHERE estado = 'ativo'";
                        $rs = mysqli_query($db, $sql);
                        while ($arm = mysqli_fetch_array($rs)) {
                            echo "<option value='{$arm['id']}'>{$arm['nome']}</option>";
                        }
                        ?>
                    </select>
                    <small class="form-text text-muted">
                        Os produtos serão registrados neste armazém e transferidos automaticamente para as prateleiras.
                    </small>
                </div>
                
                <!-- Resto do formulário... -->
            </div>
        </div>
    </div>
</div>
```

---

## 📈 Visualização no Histórico

### **Arquivo: `admin/historico_stock_produto.php`**

Diferenciar visualmente entradas de emergência:

```php
<?php while ($mov = mysqli_fetch_array($result)) { ?>
<tr class="<?php echo $mov['origem'] == 'entrada_emergencia' ? 'table-warning' : ''; ?>">
    <td><?php echo $mov['data']; ?></td>
    <td>
        <?php if ($mov['origem'] == 'entrada_emergencia'): ?>
            <span class="badge badge-warning">
                <i class="fa fa-exclamation-triangle"></i> Entrada Emergência
            </span>
        <?php else: ?>
            <?php echo $mov['tipo']; ?>
        <?php endif; ?>
    </td>
    <td><?php echo $mov['quantidade']; ?></td>
    <td><?php echo $mov['lote']; ?></td>
    <td><?php echo $mov['usuario']; ?></td>
</tr>
<?php } ?>
```

---

## 🎨 Badge Visual

Criar badge para identificar produtos de emergência:

```css
.badge-emergencia {
    background-color: #ff9800;
    color: white;
    padding: 3px 8px;
    border-radius: 3px;
    font-size: 10px;
}

.table-warning {
    background-color: #fff3cd !important;
}
```

---

## ✅ Vantagens desta Abordagem

1. **Rastreabilidade Total**
   - Tudo registrado em `armazem_stock` (mesmo que virtual)
   - Flag `origem='entrada_emergencia'` identifica claramente
   - Vínculo com documento `entrada_stock`

2. **Controle de Acesso**
   - Apenas Admin/Gerente
   - Menu condicional
   - Middleware de verificação

3. **Transparência**
   - Alertas visuais
   - Badges identificadores
   - Histórico diferenciado

4. **Flexibilidade**
   - Permite operação em emergências
   - Não quebra o fluxo normal
   - Mantém integridade dos dados

5. **Auditoria**
   - Todas as entradas de emergência ficam marcadas
   - Relatórios podem filtrar por tipo
   - Fácil identificar uso indevido

---

## 🚀 Implementação

**Ordem de execução:**

1. ✅ Criar migrations SQL (adicionar campos)
2. ✅ Refatorar `estk/criarestock.php`
3. ✅ Adicionar controle de acesso
4. ✅ Atualizar interface `entrada_stock.php`
5. ✅ Modificar sidebar com menu condicional
6. ✅ Atualizar histórico para mostrar origem

**Quer que eu comece a implementar?**
