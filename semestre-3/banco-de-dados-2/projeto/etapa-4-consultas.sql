-- Lista produtos que vencem em até 7 dias com detalhes do tipo e estoque
SELECT 
    p.id AS produto_id,
    tp.nome AS produto,
    p.data_vencimento,
    ep.quantidade AS estoque_atual
FROM produto p
JOIN tipo_produto tp ON p.tipo_id = tp.id
JOIN estoque_produto ep ON p.id = ep.produto_id
WHERE p.data_vencimento BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY);

-- Identifica produtos com estoque total abaixo do mínimo definido
SELECT 
    tp.id AS tipo_id,
    tp.nome AS produto,
    tp.estoque_minimo,
    SUM(ep.quantidade) AS estoque_atual
FROM tipo_produto tp
JOIN produto p ON tp.id = p.tipo_id
JOIN estoque_produto ep ON p.id = ep.produto_id
GROUP BY tp.id, tp.nome, tp.estoque_minimo
HAVING estoque_atual < tp.estoque_minimo;

-- Top 5 produtos mais vendidos no último mês
SELECT 
    tp.id AS tipo_id,
    tp.nome AS produto,
    SUM(iv.quantidade) AS total_vendido
FROM item_venda iv
JOIN venda v ON iv.venda_id = v.id
JOIN produto p ON iv.produto_id = p.id
JOIN tipo_produto tp ON p.tipo_id = tp.id
WHERE v.data >= DATE_SUB(CURDATE(), INTERVAL 1 MONTH)
GROUP BY tp.id, tp.nome
ORDER BY total_vendido DESC
LIMIT 5;

-- Calcula lucro agregado e margem percentual por categoria
SELECT 
    c.nome AS categoria,
    SUM(tp.preco_kg - tp.custo_kg) AS lucro_total_kg,
    ROUND(AVG((tp.preco_kg - tp.custo_kg) / tp.custo_kg * 100), 2) AS margem_percentual
FROM tipo_produto tp
JOIN categoria c ON tp.categoria_id = c.id
GROUP BY c.nome;

-- Lista vendas com detalhes de clientes e tipo de venda
SELECT 
    v.id AS venda_id,
    v.data,
    c.nome AS cliente,
    v.tipo AS tipo_venda,
    COUNT(iv.id) AS total_itens
FROM venda v
JOIN cliente c ON v.cliente_id = c.id
JOIN item_venda iv ON v.id = iv.venda_id
GROUP BY v.id, v.data, c.nome, v.tipo;

-- Lista matérias-primas com seus fornecedores e estoque
SELECT 
    mp.nome AS materia_prima,
    f.nome AS fornecedor,
    mp.custo_kg,
    emp.quantidade AS estoque_atual
FROM materia_prima mp
JOIN fornecedor f ON mp.fornecedor_id = f.id
JOIN estoque_materia_prima emp ON mp.id = emp.materia_prima_id;

-- Exibe matérias-primas usadas na Linguiça Mista (ID 1)
SELECT 
    mp.nome AS materia_prima,
    tmp.quantidade_kg AS kg_por_kg_produto
FROM tipo_produto_materia_prima tmp
JOIN materia_prima mp ON tmp.materia_prima_id = mp.id
WHERE tmp.tipo_produto_id = 1;

-- Total de matérias-primas compradas por fornecedor
SELECT 
    f.nome AS fornecedor,
    COUNT(mp.id) AS tipos_materia_prima,
    SUM(emp.quantidade) AS total_estoque
FROM fornecedor f
JOIN materia_prima mp ON f.id = mp.fornecedor_id
JOIN estoque_materia_prima emp ON mp.id = emp.materia_prima_id
GROUP BY f.nome;

-- Comparativo de vendas por tipo de entrega
SELECT 
    v.tipo AS tipo_venda,
    COUNT(v.id) AS total_vendas,
    SUM(iv.quantidade * tp.preco_kg) AS faturamento
FROM venda v
JOIN item_venda iv ON v.id = iv.venda_id
JOIN produto p ON iv.produto_id = p.id
JOIN tipo_produto tp ON p.tipo_id = tp.id
GROUP BY v.tipo;

-- Calcula custo total de produção por kg do produto
SELECT 
    tp.nome AS produto,
    SUM(tmp.quantidade_kg * mp.custo_kg) AS custo_producao_kg
FROM tipo_produto tp
JOIN tipo_produto_materia_prima tmp ON tp.id = tmp.tipo_produto_id
JOIN materia_prima mp ON tmp.materia_prima_id = mp.id
GROUP BY tp.nome;