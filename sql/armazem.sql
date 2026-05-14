-- Estrutura de tabelas para gestão de armazéns

-- Tabela para armazenar os armazéns
CREATE TABLE IF NOT EXISTS `armazem` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) NOT NULL,
  `descricao` text DEFAULT NULL,
  `endereco` varchar(255) DEFAULT NULL,
  `responsavel` int(11) DEFAULT NULL,
  `data_criacao` datetime DEFAULT CURRENT_TIMESTAMP,
  `estado` enum('ativo','inativo') DEFAULT 'ativo',
  PRIMARY KEY (`id`),
  KEY `responsavel` (`responsavel`),
  CONSTRAINT `armazem_usuario_fk` FOREIGN KEY (`responsavel`) REFERENCES `usuario` (`idusuario`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Tabela para armazenar os itens em armazém
CREATE TABLE IF NOT EXISTS `armazem_stock` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `armazem_id` int(11) NOT NULL,
  `produto_id` int(11) NOT NULL,
  `quantidade` int(11) NOT NULL DEFAULT 0,
  `quantidade_inicial` int(11) NOT NULL DEFAULT 0,
  `lote` varchar(50) DEFAULT NULL,
  `prazo` date DEFAULT NULL,
  `data_entrada` datetime DEFAULT CURRENT_TIMESTAMP,
  `preco_custo` decimal(10,2) DEFAULT NULL,
  `fornecedor` int(11) DEFAULT NULL,
  `usuario_entrada` int(11) DEFAULT NULL,
  `estado` enum('ativo','inativo') DEFAULT 'ativo',
  PRIMARY KEY (`id`),
  KEY `armazem_id` (`armazem_id`),
  KEY `produto_id` (`produto_id`),
  KEY `fornecedor` (`fornecedor`),
  KEY `usuario_entrada` (`usuario_entrada`),
  CONSTRAINT `armazem_stock_armazem_fk` FOREIGN KEY (`armazem_id`) REFERENCES `armazem` (`id`) ON DELETE CASCADE,
  CONSTRAINT `armazem_stock_produto_fk` FOREIGN KEY (`produto_id`) REFERENCES `produto` (`idproduto`) ON DELETE CASCADE,
  CONSTRAINT `armazem_stock_fornecedor_fk` FOREIGN KEY (`fornecedor`) REFERENCES `fornecedor` (`idfornecedor`) ON DELETE SET NULL,
  CONSTRAINT `armazem_stock_usuario_fk` FOREIGN KEY (`usuario_entrada`) REFERENCES `usuario` (`idusuario`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Tabela para registrar as movimentações entre armazém e prateleiras
CREATE TABLE IF NOT EXISTS `movimentacao_stock` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tipo` enum('entrada_armazem','saida_armazem','transferencia') NOT NULL,
  `armazem_origem_id` int(11) DEFAULT NULL,
  `armazem_destino_id` int(11) DEFAULT NULL,
  `produto_id` int(11) NOT NULL,
  `lote` varchar(50) DEFAULT NULL,
  `quantidade` int(11) NOT NULL,
  `armazem_stock_id` int(11) DEFAULT NULL,
  `stock_id` int(11) DEFAULT NULL,
  `usuario_id` int(11) NOT NULL,
  `data_movimentacao` datetime DEFAULT CURRENT_TIMESTAMP,
  `observacao` text DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `armazem_origem_id` (`armazem_origem_id`),
  KEY `armazem_destino_id` (`armazem_destino_id`),
  KEY `produto_id` (`produto_id`),
  KEY `armazem_stock_id` (`armazem_stock_id`),
  KEY `stock_id` (`stock_id`),
  KEY `usuario_id` (`usuario_id`),
  CONSTRAINT `movimentacao_armazem_origem_fk` FOREIGN KEY (`armazem_origem_id`) REFERENCES `armazem` (`id`) ON DELETE SET NULL,
  CONSTRAINT `movimentacao_armazem_destino_fk` FOREIGN KEY (`armazem_destino_id`) REFERENCES `armazem` (`id`) ON DELETE SET NULL,
  CONSTRAINT `movimentacao_produto_fk` FOREIGN KEY (`produto_id`) REFERENCES `produto` (`idproduto`) ON DELETE CASCADE,
  CONSTRAINT `movimentacao_armazem_stock_fk` FOREIGN KEY (`armazem_stock_id`) REFERENCES `armazem_stock` (`id`) ON DELETE SET NULL,
  CONSTRAINT `movimentacao_stock_fk` FOREIGN KEY (`stock_id`) REFERENCES `stock` (`id`) ON DELETE SET NULL,
  CONSTRAINT `movimentacao_usuario_fk` FOREIGN KEY (`usuario_id`) REFERENCES `usuario` (`idusuario`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
