-- Consultas úteis para estudar a base de dados da NovaLens Store (MySQL/MariaDB).
USE novalens;

-- 1. Produtos com stock baixo (usa o índice products_category_created_index para o filtro por categoria)
SELECT p.name, c.name AS categoria, p.stock
FROM products p JOIN categories c ON c.id = p.category_id
WHERE p.stock <= 5
ORDER BY p.stock, p.name;

-- 2. Faturação por estado da encomenda
SELECT status, COUNT(*) AS encomendas, SUM(total) AS total
FROM orders
GROUP BY status;

-- 3. Produtos mais vendidos (exclui encomendas canceladas)
SELECT oi.name, SUM(oi.quantity) AS unidades, SUM(oi.quantity * oi.unit_price) AS valor
FROM order_items oi JOIN orders o ON o.id = oi.order_id
WHERE o.status <> 'cancelada'
GROUP BY oi.name
ORDER BY unidades DESC
LIMIT 10;

-- 4. Vendas por mês
SELECT DATE_FORMAT(created_at, '%Y-%m') AS mes, COUNT(*) AS encomendas, SUM(total) AS total
FROM orders
WHERE status <> 'cancelada'
GROUP BY mes
ORDER BY mes;

-- 5. Pedidos de reparação em aberto por tipo de serviço
SELECT service_type, COUNT(*) AS pedidos
FROM repair_requests
WHERE status NOT IN ('concluido', 'cancelado')
GROUP BY service_type;

-- 6. Ver os índices e as regras CHECK criados pelas migrations
SHOW INDEX FROM orders;
SELECT TABLE_NAME, CONSTRAINT_NAME, CHECK_CLAUSE
FROM information_schema.CHECK_CONSTRAINTS
WHERE CONSTRAINT_SCHEMA = 'novalens';
