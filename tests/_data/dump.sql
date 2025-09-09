-- Dados de teste para a aplicação

-- Inserir categorias de teste
INSERT INTO `categorias` (`id`, `nome`, `created_at`) VALUES
(1, 'alimentação', NOW()),
(2, 'transporte', NOW()),
(3, 'lazer', NOW());

-- Inserir usuário de teste
INSERT INTO `usuarios` (`id`, `email`, `senha_hash`, `auth_key`, `created_at`, `updated_at`) VALUES
(1, 'test@exemplo.com', '$2y$13$eHvV38bwl5.UT55vaHqecOIbmpThnPYcJ1cJ9E9g53rzkwjv5Dnma', 'test-auth-key', NOW(), NOW());

-- Inserir algumas despesas de teste
INSERT INTO `despesas` (`id`, `usuario_id`, `categoria_id`, `descricao`, `valor`, `data_despesa`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'Almoço de teste', 25.50, '2024-12-20', NOW(), NOW()),
(2, 1, 2, 'Uber de teste', 15.80, '2024-12-20', NOW(), NOW()),
(3, 1, 3, 'Cinema de teste', 30.00, '2024-12-19', NOW(), NOW());
