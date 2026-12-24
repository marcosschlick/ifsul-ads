/* ===== FUNÇÕES ===== */
-- Calcula dias restantes até o vencimento de um produto
DELIMITER //
CREATE FUNCTION fn_dias_restantes_vencimento(produto_id INT) 
RETURNS INT DETERMINISTIC
BEGIN
    RETURN (SELECT DATEDIFF(data_vencimento, CURDATE()) 
            FROM produto WHERE id = produto_id);
END //
DELIMITER ;

-- Verifica se estoque está abaixo do mínimo para um tipo de produto
DELIMITER //
CREATE FUNCTION fn_estoque_abaixo_minimo(tipo_produto_id INT) 
RETURNS BOOLEAN DETERMINISTIC
BEGIN
    RETURN (
        SELECT SUM(ep.quantidade) < tp.estoque_minimo 
        FROM estoque_produto ep
        JOIN produto p ON ep.produto_id = p.id
        JOIN tipo_produto tp ON p.tipo_id = tp.id
        WHERE tp.id = tipo_produto_id
    );
END //
DELIMITER ;

-- Calcula margem de lucro percentual para um tipo de produto
DELIMITER //
CREATE FUNCTION fn_margem_lucro(tipo_produto_id INT) 
RETURNS DECIMAL(10,2) DETERMINISTIC
BEGIN
    RETURN (
        SELECT ROUND((preco_kg - custo_kg) / custo_kg * 100, 2)
        FROM tipo_produto 
        WHERE id = tipo_produto_id
    );
END //
DELIMITER ;

-- Calcula total de vendas realizadas por um cliente
DELIMITER //
CREATE FUNCTION fn_total_vendas_cliente(cliente_id INT) 
RETURNS INT DETERMINISTIC
BEGIN
    RETURN (SELECT COUNT(id) FROM venda WHERE cliente_id = cliente_id);
END //
DELIMITER ;

-- Calcula custo total de uma venda
DELIMITER //
CREATE FUNCTION fn_custo_venda(venda_id INT) 
RETURNS DECIMAL(10,2) DETERMINISTIC
BEGIN
    RETURN (
        SELECT SUM(iv.quantidade * tp.custo_kg)
        FROM item_venda iv
        JOIN produto p ON iv.produto_id = p.id
        JOIN tipo_produto tp ON p.tipo_id = tp.id
        WHERE iv.venda_id = venda_id
    );
END //
DELIMITER ;

/* ===== PROCEDIMENTOS ===== */
-- Repõe estoque de matéria-prima
DELIMITER //
CREATE PROCEDURE sp_repor_estoque_materia(IN materia_id INT, IN qtd DECIMAL(10,3))
BEGIN
    UPDATE estoque_materia_prima 
    SET quantidade = quantidade + qtd 
    WHERE materia_prima_id = materia_id;
END //
DELIMITER ;

-- Gera relatório de produtos com validade próxima
DELIMITER //
CREATE PROCEDURE sp_relatorio_validade(IN dias INT)
BEGIN
    SELECT p.*, tp.nome AS tipo_produto
    FROM produto p
    JOIN tipo_produto tp ON p.tipo_id = tp.id
    WHERE p.data_vencimento <= DATE_ADD(CURDATE(), INTERVAL dias DAY);
END //
DELIMITER ;

-- Atualiza preço de venda de um tipo de produto
DELIMITER //
CREATE PROCEDURE sp_atualizar_preco(IN tipo_id INT, IN novo_preco DECIMAL(10,2))
BEGIN
    UPDATE tipo_produto SET preco_kg = novo_preco WHERE id = tipo_id;
END //
DELIMITER ;

-- Gera alertas consolidados de estoque
DELIMITER //
CREATE PROCEDURE sp_alertas_estoque()
BEGIN
    -- Produtos perto de vencer
    SELECT 'VALIDADE' AS tipo, p.id, p.data_vencimento, tp.nome
    FROM produto p
    JOIN tipo_produto tp ON p.tipo_id = tp.id
    WHERE fn_dias_restantes_vencimento(p.id) <= 7;
    
    -- Produtos com estoque abaixo do mínimo
    SELECT 'ESTOQUE' AS tipo, tp.id, tp.nome, tp.estoque_minimo, COALESCE(SUM(ep.quantidade),0) AS estoque_atual
    FROM tipo_produto tp
    LEFT JOIN produto p ON tp.id = p.tipo_id
    LEFT JOIN estoque_produto ep ON p.id = ep.produto_id
    GROUP BY tp.id
    HAVING estoque_atual < tp.estoque_minimo;
END //
DELIMITER ;

-- Calcula lucratividade por categoria
DELIMITER //
CREATE PROCEDURE sp_lucratividade_categoria()
BEGIN
    SELECT 
        c.nome AS categoria,
        SUM(tp.preco_kg - tp.custo_kg) AS lucro_total,
        ROUND(AVG((tp.preco_kg - tp.custo_kg) / tp.custo_kg * 100), 2) AS margem_media
    FROM tipo_produto tp
    JOIN categoria c ON tp.categoria_id = c.id
    GROUP BY c.nome;
END //
DELIMITER ;

/* ===== GATILHOS ===== */
-- Atualiza estoque após venda
DELIMITER //
CREATE TRIGGER tg_baixa_estoque_venda
AFTER INSERT ON item_venda
FOR EACH ROW
BEGIN
    UPDATE estoque_produto 
    SET quantidade = quantidade - NEW.quantidade 
    WHERE produto_id = NEW.produto_id;
END //
DELIMITER ;

-- Calcula data de vencimento ao inserir novo produto
DELIMITER //
CREATE TRIGGER tg_calcular_vencimento
BEFORE INSERT ON produto
FOR EACH ROW
BEGIN
    SET NEW.data_vencimento = DATE_ADD(
        NEW.data_fabricacao, 
        INTERVAL (SELECT tempo_validade FROM tipo_produto WHERE id = NEW.tipo_id) DAY
    );
END //
DELIMITER ;

-- Valida formato do CNPJ ao inserir fornecedor
DELIMITER //
CREATE TRIGGER tg_validar_cnpj
BEFORE INSERT ON fornecedor
FOR EACH ROW
BEGIN
    IF NEW.cnpj NOT REGEXP '^[0-9]{2}\.[0-9]{3}\.[0-9]{3}/[0-9]{4}-[0-9]{2}$' THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Formato de CNPJ inválido!';
    END IF;
END //
DELIMITER ;

-- Atualiza data de modificação ao alterar estoque
DELIMITER //
CREATE TRIGGER tg_atualizar_data_estoque_produto
BEFORE UPDATE ON estoque_produto
FOR EACH ROW
BEGIN
    SET NEW.ultima_atualizacao = CURDATE();
END //
DELIMITER ;

-- Impede exclusão de fornecedor com matérias-primas ativas
DELIMITER //
CREATE TRIGGER tg_proteger_fornecedor
BEFORE DELETE ON fornecedor
FOR EACH ROW
BEGIN
    IF EXISTS (SELECT 1 FROM materia_prima WHERE fornecedor_id = OLD.id) THEN
        SIGNAL SQLSTATE '45000' 
        SET MESSAGE_TEXT = 'Fornecedor possui matérias-primas associadas!';
    END IF;
END //
DELIMITER ;