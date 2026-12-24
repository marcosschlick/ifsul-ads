-- Criação do banco de dados
CREATE DATABASE IF NOT EXISTS charcutaria;
USE charcutaria;


-- Criação das tabelas
CREATE TABLE categoria (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(50) NOT NULL
);

CREATE TABLE fornecedor (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    cnpj VARCHAR(18) NOT NULL UNIQUE,
    telefone VARCHAR(20) NOT NULL,
    email VARCHAR(100) NOT NULL
);

CREATE TABLE materia_prima (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    fornecedor_id INT NOT NULL,
    custo_kg DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (fornecedor_id) REFERENCES fornecedor(id)
);

CREATE TABLE tipo_produto (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    categoria_id INT NOT NULL,
    custo_kg DECIMAL(10,2) NOT NULL,
    preco_kg DECIMAL(10,2) NOT NULL,
    tempo_validade INT NOT NULL,
    estoque_minimo DECIMAL(10,3) NOT NULL DEFAULT 0,
    FOREIGN KEY (categoria_id) REFERENCES categoria(id)
);

CREATE TABLE produto (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tipo_id INT NOT NULL,
    peso DECIMAL(10,3) NOT NULL,
    data_fabricacao DATE NOT NULL,
    data_vencimento DATE NOT NULL,
    FOREIGN KEY (tipo_id) REFERENCES tipo_produto(id)
);

CREATE TABLE estoque_materia_prima (
    materia_prima_id INT PRIMARY KEY,
    quantidade DECIMAL(10,3) NOT NULL DEFAULT 0,
    ultima_atualizacao DATE NOT NULL,
    FOREIGN KEY (materia_prima_id) REFERENCES materia_prima(id)
);

CREATE TABLE tipo_produto_materia_prima (
    tipo_produto_id INT NOT NULL,
    materia_prima_id INT NOT NULL,
    quantidade_kg DECIMAL(10,3) NOT NULL, 
    PRIMARY KEY (tipo_produto_id, materia_prima_id),
    FOREIGN KEY (tipo_produto_id) REFERENCES tipo_produto(id),
    FOREIGN KEY (materia_prima_id) REFERENCES materia_prima(id)
);

CREATE TABLE estoque_produto (
    produto_id INT PRIMARY KEY,
    quantidade DECIMAL(10,3) NOT NULL DEFAULT 0,
    ultima_atualizacao DATE NOT NULL,
    FOREIGN KEY (produto_id) REFERENCES produto(id)
);

CREATE TABLE cliente (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    telefone VARCHAR(20) NOT NULL,
    cpf VARCHAR(14) NOT NULL UNIQUE
);

CREATE TABLE venda (
    id INT AUTO_INCREMENT PRIMARY KEY,
    data DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    cliente_id INT NOT NULL,
    tipo ENUM('BALCÃO', 'DELIVERY') NOT NULL,
    FOREIGN KEY (cliente_id) REFERENCES cliente(id)
);

CREATE TABLE item_venda (
    id INT AUTO_INCREMENT PRIMARY KEY,
    produto_id INT NOT NULL,
    venda_id INT NOT NULL,
    quantidade DECIMAL(10,3) NOT NULL,
    FOREIGN KEY (produto_id) REFERENCES produto(id),
    FOREIGN KEY (venda_id) REFERENCES venda(id)
);

-- População das tabelas
USE charcutaria;

INSERT INTO categoria (nome) VALUES 
('Linguiças'),
('Defumados'),
('Derivados');

INSERT INTO fornecedor (nome, cnpj, telefone, email) VALUES
('Tony Stark Indústrias', '12.345.678/0001-91', '(55) 9999-6666', 'tony@avengers.com'),
('Fazenda do Capitão América', '98.765.432/0001-21', '(55) 99999-2222', 'steve@avengers.com'),
('Thor Carnes Asgardianas', '55.444.333/0001-65', '(55) 5555-7777', 'thor@avengers.com'),
('Viúva Negra Alimentos', '22.111.000/0001-99', '(55) 3333-8888', 'natasha@avengers.com');

INSERT INTO materia_prima (nome, fornecedor_id, custo_kg) VALUES
('Carne bovina', 1, 32.00),
('Carne suína', 2, 28.00),
('Toucinho', 3, 22.00),
('Barriga suína', 2, 40.00),          
('Costela suína', 2, 35.00),          
('Lombo suíno', 2, 60.00),            
('Pele suíno', 4, 18.00),          
('Temperos especiais', 1, 120.00);

INSERT INTO tipo_produto (nome, categoria_id, custo_kg, preco_kg, tempo_validade, estoque_minimo) VALUES
('Linguiça Mista', 1, 38.00, 45.00, 30, 20),
('Lombo Suíno Defumado', 2, 75.00, 105.00, 60, 15),
('Costela Suína Defumada', 2, 55.00, 80.00, 60, 18),
('Linguiça Suína Defumada', 1, 50.00, 70.00, 30, 25),
('Bacon Artesanal', 2, 60.00, 85.00, 45, 30),
('Banha Suína Tradicional', 3, 18.00, 30.00, 180, 40),
('Torresmo Crocante', 3, 45.00, 95.00, 90, 50); 

INSERT INTO produto (tipo_id, peso, data_fabricacao, data_vencimento) VALUES
(1, 1.200, '2025-06-10', '2025-07-10'),
(1, 0.900, '2025-06-15', '2025-07-15'),
(1, 1.100, '2025-06-20', '2025-07-20'),
(2, 2.500, '2025-06-05', '2025-08-04'),
(2, 1.800, '2025-06-12', '2025-08-11'),
(3, 1.500, '2025-06-08', '2025-08-07'),
(3, 1.200, '2025-06-15', '2025-08-14'),
(3, 1.700, '2025-06-22', '2025-08-21'),
(4, 0.950, '2025-06-12', '2025-07-12'),
(4, 1.050, '2025-06-18', '2025-07-18'),
(5, 0.800, '2025-06-20', '2025-08-04'),
(5, 1.100, '2025-06-25', '2025-08-09'),
(5, 0.900, '2025-06-28', '2025-08-12'),
(6, 1.000, '2025-05-25', '2025-11-21'), 
(6, 1.000, '2025-06-05', '2025-12-02'),
(6, 0.500, '2025-06-15', '2025-12-12'),
(7, 0.180, '2025-06-18', '2025-09-16'),
(7, 0.180, '2025-06-22', '2025-09-20'),
(7, 0.180, '2025-06-25', '2025-09-23');

INSERT INTO estoque_materia_prima (materia_prima_id, quantidade, ultima_atualizacao) VALUES
(1, 120.0, '2025-07-01'),
(2, 180.0, '2025-07-01'),
(3, 90.0, '2025-07-01'),
(4, 250.0, '2025-07-01'),
(5, 40.0, '2025-07-01'),
(6, 75.0, '2025-07-01'),
(7, 65.0, '2025-07-01'),
(8, 50.0, '2025-07-01');

INSERT INTO tipo_produto_materia_prima (tipo_produto_id, materia_prima_id, quantidade_kg) VALUES
-- Linguiça Mista
(1, 1, 0.4),   -- Carne bovina
(1, 2, 0.4),   -- Carne suína
(1, 3, 0.2),   -- Toucinho
(1, 8, 0.05),  -- Temperos especiais
-- Lombo Suíno Defumado 
(2, 6, 0.9),   -- Lombo suíno
(2, 8, 0.1),   -- Temperos especiais
-- Costela Suína Defumada (ID 3)
(3, 5, 0.95),  -- Costela suína
(3, 8, 0.05),  -- Temperos especiais
-- Linguiça Suína Defumada 
(4, 2, 0.7),   -- Carne suína
(4, 3, 0.3),   -- Toucinho
(4, 8, 0.05),  -- Temperos especiais
-- Bacon 
(5, 4, 0.95),  -- Barriga suína
(5, 8, 0.05),  -- Temperos especiais
-- Banha Suína
(6, 2, 1.0),   -- Carne suína 
-- Torresmo
(7, 7, 0.85),  -- Pele suína
(7, 3, 0.15),  -- Toucinho
(7, 8, 0.02);  -- Temperos especiais

INSERT INTO estoque_produto (produto_id, quantidade, ultima_atualizacao) VALUES
(1, 1, '2025-07-01'),
(2, 1, '2025-07-01'),
(3, 1, '2025-07-01'),
(4, 1, '2025-07-01'),
(5, 1, '2025-07-01'),
(6, 1, '2025-07-01'),
(7, 1, '2025-07-01'),
(8, 1, '2025-07-01'),
(9, 1, '2025-07-01'),
(10, 1, '2025-07-01'),
(11, 1, '2025-07-01'),
(12, 1, '2025-07-01'),
(13, 1, '2025-07-01'),
(14, 1, '2025-07-01'),
(15, 1, '2025-07-01'),
(16, 1, '2025-07-01'),
(17, 1, '2025-07-01'),
(18, 1, '2025-07-01');

INSERT INTO cliente (nome, email, telefone, cpf) VALUES
('Peter Parker', 'peter@avengers.com', '(55) 99999-1111', '111.222.333-44'),
('Steve Rogers', 'steve@avengers.com', '(55) 99999-2222', '222.333.444-55'),
('Wanda Maximoff', 'wanda@avengers.com', '(55) 99999-3333', '333.444.555-66'),
('Bruce Banner', 'bruce@avengers.com', '(55) 99999-4444', '444.555.666-77'),
('Scott Lang', 'scott@avengers.com', '(55) 99999-5555', '555.666.777-88');

INSERT INTO venda (data, cliente_id, tipo) VALUES
('2025-06-27 14:30:00', 1, 'BALCÃO'),    
('2025-06-29 18:15:00', 2, 'DELIVERY'),  
('2025-07-01 10:45:00', 3, 'BALCÃO');     

INSERT INTO item_venda (produto_id, venda_id, quantidade) VALUES
(1, 1, 1),   
(16, 1, 1), 
(6, 1, 1),   
(19, 2, 3),  
(9, 3, 1),   
(12, 3, 1),  
(14, 3, 1); 