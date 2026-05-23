# Análise Completa - Gestão de Stock

## 📊 Estrutura Atual do Sistema

### **Tabelas Principais**

#### 1. **`stock`** (Prateleiras de Venda)
- Representa o stock físico disponível para venda
- Campos principais:
  - `produto_id`
  - `quantidade`
  - `lote`
  - `prazo` (validade)
  - `preco_custo`
  - `fornecedor`
  - `estado` (ativo/inativo)
  - `data_entrada`
  - `usuario_entrada`

#### 2. **`armazem`** (Armazéns)
- Gestão de múltiplos armazéns
- Campos: `id`, `nome`, `descricao`, `endereco`, `responsavel`, `estado`

#### 3. **`armazem_stock`** (Stock em Armazém)
- Stock armazenado antes de ir para prateleiras
- Campos principais:
  - `armazem_id`
  - `produto_id`
  - `quantidade`
  - `quantidade_inicial`
  - `lote`
  - `prazo`
  - `preco_custo`
  - `fornecedor`
  - `estado`

#### 4. **`movimentacao_stock`** (Histórico de Movimentações)
- Registra todas as transferências
- Tipos: `entrada_armazem`, `saida_armazem`, `transferencia`
- Campos: origem, destino, produto, lote, quantidade, observação

#### 5. **`entrada_stock`** (Documento de Entrada)
- Documento que registra entradas diretas
- Campos: `id`, `serie`, `descricao`, `data`, `user`

#### 6. **`saida_stock`** (Documento de Saída)
- Documento que registra saídas
- Campos: `id`, `serie`, `solicitante`, `motivo`, `data`, `user`

---

## 🔄 Fluxos de Stock Atuais

### **Fluxo 1: Entrada Direta → Stock (Prateleiras)**
```
Entrada Stock → Tabela `stock` (direto)
```
**Arquivos envolvidos:**
- `admin/entrada_stock.php` - Interface
- `admin/rel_entrada_stock.php` - Criar entrada
- `estk/criarestock.php` - Processar entrada

**Problema:** Não passa pelo armazém, vai direto para prateleiras.

---

### **Fluxo 2: Entrada Armazém → Transferência → Stock**
```
Entrada Armazém → `armazem_stock` → Transferência → `stock`
```
**Arquivos envolvidos:**
- `admin/armazem_stock.php` - Gestão de armazém
- `admin/ajax/armazem_entrada_stock.php` - Entrada no armazém
- `admin/ajax/armazem_transferir_stock.php` - Transferência individual
- `admin/ajax/armazem_transferir_multiplos.php` - Transferência múltipla
- `admin/ajax/listar_armazem_stock.php` - Listar stock do armazém
- `admin/armazem_movimentos.php` - Histórico de movimentações

**Vantagens:** Controle completo, rastreabilidade, histórico.

---

### **Fluxo 3: Saída de Stock**
```
`stock` → Saída Stock → Dedução
```
**Arquivos envolvidos:**
- `saida_stocks.php` - Interface de saída
- `sstk/criarsstock.php` - Processar saída
- `admin/saida_stock.php` - Visualizar saídas

---

### **Fluxo 4: Vendas (Dedução Automática)**
```
Venda → Dedução de `stock` (por lote FIFO)
```
**Arquivos envolvidos:**
- `vds/criarpedido.php` - Processar venda
- `vds/addarttemp.php` - Validação de stock

---

## 📋 Funcionalidades Existentes

### ✅ **Implementadas**
1. **Entrada de Stock Direta** (`entrada_stock.php`)
2. **Saída de Stock** (`saida_stocks.php`)
3. **Gestão de Armazéns** (`armazem_stock.php`)
4. **Transferência Armazém → Prateleiras** (individual e múltipla)
5. **Histórico de Movimentações** (`armazem_movimentos.php`)
6. **Inventário** (`inventario.php`) - Mostra stock da tabela `stock`
7. **Stock Mínimo** (`stockmin_artigos.php`)
8. **Relatórios de Entrada/Saída** (`rel_entrada_stock.php`, `rel_saida_stock.php`)

### ❌ **Problemas Identificados**

#### 1. **Entrada Direta sem Armazém**
- `entrada_stock.php` insere direto na tabela `stock`
- **Deveria:** Sempre passar pelo armazém primeiro
- **Impacto:** Perde rastreabilidade e controle

#### 2. **Falta Histórico Completo de Stock por Produto**
- Não existe relatório consolidado de movimentações por produto
- **Necessário:** Histórico com:
  - Entradas (armazém + diretas)
  - Transferências (armazém → prateleiras)
  - Saídas (vendas + saídas manuais)
  - Saldo atual

#### 3. **Falta Histórico de Stock em Armazém**
- `armazem_stock` não tem histórico de movimentações
- **Necessário:** Ver histórico de entradas/saídas por armazém

#### 4. **Inventário Limitado**
- Mostra apenas stock atual da tabela `stock`
- **Necessário:** 
  - Inventário por armazém
  - Inventário consolidado (armazém + prateleiras)
  - Comparação físico vs sistema

#### 5. **Falta Filtros Avançados**
- Não é possível filtrar por:
  - Período
  - Fornecedor
  - Lote
  - Produto específico
  - Tipo de movimentação

---

## 🎯 Melhorias Propostas

### **1. Unificar Entrada de Stock**
**Objetivo:** Toda entrada deve passar pelo armazém primeiro.

**Mudanças:**
- Refatorar `entrada_stock.php` para inserir em `armazem_stock`
- Criar fluxo de transferência automática ou manual para `stock`
- Manter `entrada_stock` como documento, mas dados vão para armazém

**Arquivos a modificar:**
- `admin/entrada_stock.php`
- `admin/rel_entrada_stock.php`
- `estk/criarestock.php`

---

### **2. Criar Histórico Completo de Stock por Produto**
**Objetivo:** Consultar todas as movimentações de um produto.

**Nova funcionalidade:**
- `admin/historico_stock_produto.php`
- Filtros:
  - Produto (individual ou todos)
  - Período (data início/fim)
  - Tipo de movimentação (entrada, saída, transferência, venda)
  - Armazém
  - Fornecedor
  - Lote

**Dados a mostrar:**
- Data/Hora
- Tipo de movimentação
- Origem/Destino
- Quantidade
- Saldo anterior
- Saldo atual
- Usuário
- Documento relacionado

**Tabelas envolvidas:**
- `movimentacao_stock` (transferências)
- `entrada_stock` + `es_artigos` (entradas)
- `saida_stock` + `ss_artigos` (saídas)
- `factura` + `fa_artigos` (vendas)
- `nota_debito` + `nd_artigos` (devoluções)

---

### **3. Criar Histórico de Stock em Armazém**
**Objetivo:** Ver movimentações específicas de cada armazém.

**Nova funcionalidade:**
- `admin/historico_armazem.php`
- Filtros:
  - Armazém específico
  - Produto
  - Período
  - Tipo (entrada/saída/transferência)

**Dados a mostrar:**
- Data/Hora
- Produto
- Lote
- Quantidade entrada/saída
- Saldo
- Destino (se transferência)
- Usuário

---

### **4. Melhorar Inventário**
**Objetivo:** Inventário completo e comparativo.

**Melhorias em `inventario.php`:**
- **Aba 1:** Inventário de Prateleiras (atual)
- **Aba 2:** Inventário de Armazéns
- **Aba 3:** Inventário Consolidado (armazém + prateleiras)
- **Aba 4:** Comparação Físico vs Sistema

**Filtros:**
- Produto/Grupo
- Armazém
- Lote
- Validade (produtos vencidos/próximos ao vencimento)
- Stock mínimo (produtos abaixo do mínimo)

---

### **5. Dashboard de Gestão de Stock**
**Objetivo:** Visão geral rápida.

**Nova funcionalidade:**
- `admin/dashboard_stock.php`

**Widgets:**
- Total em Armazéns
- Total em Prateleiras
- Total Consolidado
- Produtos abaixo do mínimo
- Produtos próximos ao vencimento
- Movimentações do dia/semana/mês
- Valor total do stock
- Gráficos de entrada/saída

---

### **6. Relatórios Avançados**
**Objetivo:** Relatórios detalhados e exportáveis.

**Novos relatórios:**
- `admin/relatorio_movimentacao_stock.php` - Todas as movimentações
- `admin/relatorio_stock_valor.php` - Valor do stock (custo)
- `admin/relatorio_stock_rotatividade.php` - Produtos mais/menos vendidos
- `admin/relatorio_stock_vencimento.php` - Produtos vencidos/a vencer
- `admin/relatorio_stock_fornecedor.php` - Stock por fornecedor

**Formatos:**
- PDF
- Excel
- CSV

---

## 🗂️ Estrutura de Menu Proposta

### **Gestão de Stock**
```
📦 Gestão de Stock
├── 📊 Dashboard
├── 📥 Entrada de Stock
│   ├── Nova Entrada (armazém)
│   ├── Histórico de Entradas
│   └── Entrada Direta (prateleiras) [deprecar]
├── 📤 Saída de Stock
│   ├── Nova Saída
│   └── Histórico de Saídas
├── 🏢 Armazéns
│   ├── Gestão de Armazéns
│   ├── Stock em Armazém
│   ├── Transferir para Prateleiras
│   └── Histórico de Movimentações
├── 📋 Inventário
│   ├── Prateleiras
│   ├── Armazéns
│   ├── Consolidado
│   └── Comparação Físico vs Sistema
├── 📈 Histórico & Consultas
│   ├── Histórico por Produto
│   ├── Histórico por Armazém
│   ├── Histórico Geral
│   └── Movimentações do Dia
├── 📊 Relatórios
│   ├── Movimentações
│   ├── Valor do Stock
│   ├── Rotatividade
│   ├── Vencimento
│   └── Por Fornecedor
└── ⚙️ Configurações
    ├── Stock Mínimo
    ├── Alertas
    └── Parâmetros
```

---

## 🚀 Prioridades de Implementação

### **Fase 1 - Crítico** (Imediato)
1. ✅ Refatorar Entrada de Stock para usar armazém
2. ✅ Criar Histórico de Stock por Produto
3. ✅ Melhorar Inventário (abas múltiplas)

### **Fase 2 - Importante** (Curto prazo)
4. ✅ Criar Dashboard de Stock
5. ✅ Criar Histórico de Armazém
6. ✅ Adicionar filtros avançados

### **Fase 3 - Desejável** (Médio prazo)
7. ✅ Relatórios avançados
8. ✅ Exportação Excel/CSV
9. ✅ Alertas automáticos (vencimento, mínimo)

---

## 📝 Notas Técnicas

### **Queries Importantes**

#### Histórico Completo de um Produto
```sql
-- Entradas em armazém
SELECT 'Entrada Armazém' as tipo, a.nome as origem, '-' as destino, 
       asa.quantidade, asa.lote, asa.data_entrada as data, u.nome as usuario
FROM armazem_stock asa
JOIN armazem a ON a.id = asa.armazem_id
JOIN users u ON u.id = asa.usuario_entrada
WHERE asa.produto_id = ?

UNION ALL

-- Transferências armazém → prateleiras
SELECT 'Transferência' as tipo, 
       (SELECT nome FROM armazem WHERE id = ms.armazem_origem_id) as origem,
       'Prateleiras' as destino,
       ms.quantidade, ms.lote, ms.data_movimentacao as data, u.nome as usuario
FROM movimentacao_stock ms
JOIN users u ON u.id = ms.usuario_id
WHERE ms.produto_id = ? AND ms.tipo = 'transferencia'

UNION ALL

-- Saídas manuais
SELECT 'Saída Manual' as tipo, 'Prateleiras' as origem, ss.solicitante as destino,
       ssa.qtd as quantidade, '-' as lote, ss.data, u.nome as usuario
FROM ss_artigos ssa
JOIN saida_stock ss ON ss.id = ssa.ss
JOIN users u ON u.id = ss.user
WHERE ssa.artigo = ?

UNION ALL

-- Vendas
SELECT 'Venda' as tipo, 'Prateleiras' as origem, c.nome as destino,
       fa.qtd as quantidade, '-' as lote, f.data, u.nome as usuario
FROM fa_artigos fa
JOIN factura f ON f.id = fa.factura
JOIN clientes c ON c.id = f.cliente
JOIN users u ON u.id = f.usuario
WHERE fa.artigo = ?

ORDER BY data DESC
```

#### Stock Consolidado (Armazém + Prateleiras)
```sql
SELECT p.idproduto, p.nomeproduto,
       COALESCE(SUM(asa.quantidade), 0) as qtd_armazem,
       COALESCE(SUM(s.quantidade), 0) as qtd_prateleiras,
       COALESCE(SUM(asa.quantidade), 0) + COALESCE(SUM(s.quantidade), 0) as qtd_total
FROM produto p
LEFT JOIN armazem_stock asa ON asa.produto_id = p.idproduto AND asa.estado = 'ativo'
LEFT JOIN stock s ON s.produto_id = p.idproduto AND s.estado = 'ativo'
GROUP BY p.idproduto
```

---

## ✅ Conclusão

O sistema atual tem uma **boa base** com armazéns e movimentações, mas precisa:

1. **Unificar fluxo** - Toda entrada via armazém
2. **Histórico completo** - Rastreabilidade total
3. **Inventário robusto** - Visão consolidada
4. **Filtros avançados** - Consultas flexíveis
5. **Dashboard** - Visão gerencial

**Próximo passo:** Implementar Fase 1 (Crítico)
