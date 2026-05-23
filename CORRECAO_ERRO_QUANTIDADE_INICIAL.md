# 🔧 Correção: Erro "Unknown column 'quantidade_inicial'"

## ❌ Problema
Ao criar entrada de stock, aparece o erro:
```
Erro ao finalizar: Unknown column 'quantidade_inicial' in 'field list'
```

## ✅ Solução Implementada

### **1. Arquivos Criados:**

#### **a) `sql/fix_stock_tables.sql`**
Script SQL para adicionar as colunas faltantes nas tabelas.

#### **b) `views/estk/table_helper.php`**
Funções auxiliares que verificam se as colunas existem antes de usá-las.

#### **c) `views/estk/criarestock.php` (Atualizado)**
Agora usa as funções auxiliares para adaptar os INSERTs dinamicamente.

---

## 📋 Passos para Corrigir

### **Opção 1: Executar SQL (Recomendado)**

1. Acesse o **phpMyAdmin**
2. Selecione seu banco de dados
3. Vá em **SQL**
4. Execute o conteúdo do arquivo: `sql/fix_stock_tables.sql`

```sql
-- Adicionar campos na tabela stock
ALTER TABLE `stock` 
ADD COLUMN `quantidade_inicial` INT(11) NOT NULL DEFAULT 0 AFTER `quantidade`,
ADD COLUMN `usuario_entrada` INT(11) NULL AFTER `prazo`,
ADD COLUMN `origem` ENUM('armazem', 'entrada_emergencia') DEFAULT 'armazem' AFTER `estado`,
ADD COLUMN `entrada_stock_id` INT(11) NULL AFTER `origem`,
ADD COLUMN `data_entrada` DATETIME DEFAULT CURRENT_TIMESTAMP AFTER `entrada_stock_id`;

-- Adicionar campos na tabela armazem_stock
ALTER TABLE `armazem_stock`
ADD COLUMN `origem` ENUM('entrada_normal', 'entrada_emergencia', 'transferencia') DEFAULT 'entrada_normal' AFTER `estado`,
ADD COLUMN `sincronizado_prateleira` TINYINT(1) DEFAULT 0 AFTER `origem`;

-- Adicionar campos na tabela entrada_stock
ALTER TABLE `entrada_stock`
ADD COLUMN `armazem_id` INT(11) NULL AFTER `user`,
ADD COLUMN `tipo` ENUM('normal', 'emergencia') DEFAULT 'emergencia' AFTER `armazem_id`;

-- Atualizar quantidade_inicial
UPDATE `stock` SET `quantidade_inicial` = `quantidade` WHERE `quantidade_inicial` = 0;
```

5. Clique em **Executar**

---

### **Opção 2: Sistema Adaptativo (Já Implementado)**

Se você **não puder** executar o SQL agora, o sistema já está adaptado:

✅ O arquivo `table_helper.php` verifica quais colunas existem  
✅ O `criarestock.php` usa apenas as colunas disponíveis  
✅ O sistema funciona mesmo sem as colunas extras  

**Limitação:** Sem as colunas extras, você perde:
- Rastreabilidade de origem (emergência vs normal)
- Vínculo com documento de entrada
- Histórico completo

---

## 🔍 Verificar se Funcionou

Após executar o SQL, teste:

1. Acesse: `entrada_stocks.php`
2. Selecione um armazém
3. Adicione produtos
4. Finalize a entrada

**Resultado esperado:**
- ✅ Entrada criada com sucesso
- ✅ PDF gerado
- ✅ Produtos disponíveis nas prateleiras
- ✅ Registrados no armazém

---

## 📊 Estrutura das Tabelas Após Correção

### **Tabela: `stock`**
```
- id
- produto_id
- quantidade
- quantidade_inicial ← NOVO
- lote
- prazo
- usuario_entrada ← NOVO
- estado
- origem ← NOVO (armazem | entrada_emergencia)
- entrada_stock_id ← NOVO
- data_entrada ← NOVO
```

### **Tabela: `armazem_stock`**
```
- id
- armazem_id
- produto_id
- quantidade
- quantidade_inicial
- lote
- prazo
- usuario_entrada
- estado
- origem ← NOVO (entrada_normal | entrada_emergencia | transferencia)
- sincronizado_prateleira ← NOVO (0 | 1)
- data_entrada
```

### **Tabela: `entrada_stock`**
```
- id
- n_doc
- serie
- user
- lote
- prazo
- armazem_id ← NOVO
- tipo ← NOVO (normal | emergencia)
- data
```

---

## ⚠️ Notas Importantes

1. **Backup:** Sempre faça backup antes de alterar estrutura de tabelas
2. **Produção:** Se estiver em produção, teste primeiro em desenvolvimento
3. **Dados Existentes:** O UPDATE preenche `quantidade_inicial` com valores atuais

---

## ✅ Status

- ✅ Arquivos criados e atualizados
- ⏳ Aguardando execução do SQL no banco
- ✅ Sistema adaptativo funcionando

Execute o SQL para ter funcionalidade completa!
