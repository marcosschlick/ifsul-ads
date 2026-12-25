CREATE DATABASE Bens;
	
USE Bens;

-- criação 
CREATE TABLE Funcionario (
    ID INT AUTO_INCREMENT PRIMARY KEY,
    Matricula INT UNIQUE NOT NULL,
    Nome VARCHAR(255) NOT NULL,
    Email VARCHAR(50) NOT NULL,
    Telefone VARCHAR(50) NOT NULL,
    SetorQuePertence INT 
);

CREATE TABLE Setor (
    ID INT AUTO_INCREMENT PRIMARY KEY,
    CodigoSetor INT UNIQUE NOT NULL,
    Nome VARCHAR(100) NOT NULL,
    Responsavel INT
);

ALTER TABLE Funcionario
ADD CONSTRAINT FK_Funcionario_Setor
FOREIGN KEY (SetorQuePertence) REFERENCES Setor(CodigoSetor);

ALTER TABLE Setor
ADD CONSTRAINT FK_Setor_Responsavel
FOREIGN KEY (Responsavel) REFERENCES Funcionario(ID);

CREATE TABLE Tipo (
    ID INT AUTO_INCREMENT PRIMARY KEY,
    Nome VARCHAR(50) NOT NULL
);

CREATE TABLE Movel (
    ID INT AUTO_INCREMENT PRIMARY KEY,
    CodigoPatrimonial INT UNIQUE NOT NULL,
    Descricao VARCHAR(255),
    IDTipo INT NOT NULL,
    DataAquisicao DATE NOT NULL,
    Valor DECIMAL(10, 2) NOT NULL,
    Estado ENUM('ATIVO', 'EM_MANUTENCAO', 'DANIFICADO', 'INATIVO', 'BAIXADO') NOT NULL,
    IDSetor INT NOT NULL,
    FOREIGN KEY (IDTipo) REFERENCES Tipo(ID),
    FOREIGN KEY (IDSetor) REFERENCES Setor(ID)
);

CREATE TABLE Movimentacao (
    ID INT AUTO_INCREMENT PRIMARY KEY,
    DataMovimentacao DATE NOT NULL,
    IDMovel INT NOT NULL,
    IDSetorOrigem INT NOT NULL,
    IDSetorDestino INT NOT NULL,
    IDResponsavel INT NOT NULL,
    FOREIGN KEY (IDMovel) REFERENCES Movel(ID),
    FOREIGN KEY (IDSetorOrigem) REFERENCES Setor(ID),
    FOREIGN KEY (IDSetorDestino) REFERENCES Setor(ID),
    FOREIGN KEY (IDResponsavel) REFERENCES Funcionario(ID)
);

CREATE TABLE Baixa (
    ID INT AUTO_INCREMENT PRIMARY KEY,
    IDMovel INT NOT NULL,
    Motivo VARCHAR(255) NOT NULL,
    DataBaixa DATE NOT NULL,
    FOREIGN KEY (IDMovel) REFERENCES Movel(ID)
);

-- Inserindo os tipos padrão na tabela Tipo
INSERT INTO Tipo (Nome) VALUES 
('MESA'), 
('CADEIRA'), 
('COMPUTADOR'), 
('ROTEADOR'), 
('MONITOR'), 
('MOUSE'), 
('TECLADO'), 
('IMPRESSORA'), 
('ARMARIO'), 
('PROJETOR'), 
('OUTRO');

-- inserts
INSERT INTO Setor (CodigoSetor, Nome, Responsavel) VALUES
(101, 'Recursos Humanos', NULL),
(102, 'Financeiro', NULL),
(103, 'TI', NULL),
(104, 'Marketing', NULL),
(105, 'Vendas', NULL),
(106, 'Logística', NULL),
(107, 'Engenharia', NULL),
(108, 'Jurídico', NULL),
(109, 'Compras', NULL),
(110, 'Pesquisa e Desenvolvimento', NULL);

INSERT INTO Funcionario (Matricula, Nome, Email, Telefone, SetorQuePertence) VALUES
(1001, 'Ana Silva', 'ana.silva@example.com', '123456789', 101),
(1002, 'Carlos Souza', 'carlos.souza@example.com', '987654321', 102),
(1003, 'Maria Oliveira', 'maria.oliveira@example.com', '123123123', 103),
(1004, 'João Pereira', 'joao.pereira@example.com', '321321321', 104),
(1005, 'Lucia Costa', 'lucia.costa@example.com', '456456456', 105),
(1006, 'Pedro Lima', 'pedro.lima@example.com', '789789789', 106),
(1007, 'Fernanda Almeida', 'fernanda.almeida@example.com', '654654654', 107),
(1008, 'Roberto Tavares', 'roberto.tavares@example.com', '456123789', 108),
(1009, 'Juliana Mendes', 'juliana.mendes@example.com', '852963741', 109),
(1010, 'Gabriel Torres', 'gabriel.torres@example.com', '963852741', 110);

-- Atualização na tabela Setor para definir os responsáveis
UPDATE Setor SET Responsavel = 1 WHERE CodigoSetor = 101;
UPDATE Setor SET Responsavel = 2 WHERE CodigoSetor = 102;
UPDATE Setor SET Responsavel = 3 WHERE CodigoSetor = 103;
UPDATE Setor SET Responsavel = 4 WHERE CodigoSetor = 104;
UPDATE Setor SET Responsavel = 5 WHERE CodigoSetor = 105;
UPDATE Setor SET Responsavel = 6 WHERE CodigoSetor = 106;
UPDATE Setor SET Responsavel = 7 WHERE CodigoSetor = 107;
UPDATE Setor SET Responsavel = 8 WHERE CodigoSetor = 108;
UPDATE Setor SET Responsavel = 9 WHERE CodigoSetor = 109;
UPDATE Setor SET Responsavel = 10 WHERE CodigoSetor = 110;

-- Inserção na tabela Movel
INSERT INTO Movel (CodigoPatrimonial, Descricao, IDTipo, DataAquisicao, Valor, Estado, IDSetor) VALUES
(10001, 'Mesa de reunião', 1, '2021-05-15', 1200.00, 'ATIVO', 1),
(10002, 'Cadeira ergonômica', 2, '2020-08-10', 600.00, 'ATIVO', 2),
(10003, 'Computador desktop', 3, '2022-01-20', 3500.00, 'ATIVO', 3),
(10004, 'Roteador Wi-Fi', 4, '2023-03-10', 450.00, 'EM_MANUTENCAO', 4),
(10005, 'Monitor 24 polegadas', 5, '2021-12-15', 900.00, 'DANIFICADO', 5),
(10006, 'Teclado mecânico', 7, '2022-06-01', 300.00, 'ATIVO', 6),
(10007, 'Impressora multifuncional', 8, '2020-02-10', 1500.00, 'ATIVO', 7),
(10008, 'Armário de aço', 9, '2023-11-25', 800.00, 'ATIVO', 8),
(10009, 'Projetor 4K', 10, '2019-09-13', 2000.00, 'INATIVO', 9),
(10010, 'Mouse sem fio', 6, '2021-04-22', 150.00, 'ATIVO', 10);

INSERT INTO Movimentacao (DataMovimentacao, IDMovel, IDSetorOrigem, IDSetorDestino, IDResponsavel) VALUES
('2024-01-10', 1, 1, 2, 1),
('2024-02-15', 2, 2, 3, 2),
('2024-03-20', 3, 3, 4, 3),
('2024-04-25', 4, 4, 5, 4),
('2024-05-30', 5, 5, 6, 5),
('2024-06-10', 6, 6, 7, 6),
('2024-07-15', 7, 7, 8, 7),
('2024-08-20', 8, 8, 9, 8),
('2024-09-25', 9, 9, 10, 9),
('2024-10-30', 10, 10, 1, 10);

INSERT INTO Baixa (IDMovel, Motivo, DataBaixa) VALUES
(5, 'Equipamento danificado sem reparo viável', '2024-06-10'),
(4, 'Obsolescência técnica', '2024-07-15'),
(3, 'Desativação devido à substituição', '2024-08-20'),
(9, 'Fora de uso após upgrade', '2024-09-01'),
(10, 'Substituído por modelo mais eficiente', '2024-10-05');

-- update 
UPDATE Setor SET Nome = 'RH e Treinamento' WHERE CodigoSetor = 101;
UPDATE Setor SET Responsavel = NULL WHERE ID = 5;

UPDATE Funcionario SET Telefone = '999999999' WHERE Matricula = 1001;
UPDATE Funcionario SET SetorQuePertence = NULL WHERE Matricula = 1005;

UPDATE Movel SET Estado = 'EM_MANUTENCAO' WHERE CodigoPatrimonial = 10001;
UPDATE Movel SET Valor = Valor * 0.9 WHERE Estado = 'DANIFICADO';

UPDATE Movimentacao SET IDSetorDestino = 3 WHERE IDMovel = 1;
UPDATE Movimentacao SET IDResponsavel = 4 WHERE ID = 1;

UPDATE Baixa SET Motivo = 'Desgaste natural' WHERE ID = 1;
UPDATE Baixa SET DataBaixa = '2024-12-01' WHERE IDMovel = 1;

-- deletes
DELETE FROM Movimentacao WHERE ID = 1;

DELETE FROM Movimentacao WHERE ID = 2;

DELETE FROM Baixa WHERE ID = 1;

DELETE FROM Baixa WHERE ID = 2;


-- selects
SELECT * FROM Setor;

SELECT Nome FROM Setor WHERE Responsavel IS NOT NULL;

SELECT COUNT(*) AS TotalSetores FROM Setor;

SELECT * FROM Funcionario;

SELECT Nome, Email FROM Funcionario WHERE SetorQuePertence = 103;

SELECT AVG(Valor) AS MediaValor FROM Movel;

SELECT * FROM Movel;

SELECT Descricao, Valor FROM Movel WHERE Estado = 'ATIVO';

SELECT MAX(Valor) AS MaiorValor FROM Movel;

SELECT * FROM Movimentacao;

SELECT DataMovimentacao, IDMovel FROM Movimentacao WHERE IDSetorOrigem = 2;

SELECT COUNT(*) AS TotalMovimentacoes FROM Movimentacao;

SELECT * FROM Baixa;

SELECT IDMovel, Motivo FROM Baixa WHERE Motivo LIKE '%desgaste%';

SELECT MIN(DataBaixa) AS DataMaisAntiga FROM Baixa;

-- selects com junção de tabelas 
SELECT Funcionario.Nome, Setor.Nome AS Setor 
FROM Funcionario 
JOIN Setor ON Funcionario.SetorQuePertence = Setor.CodigoSetor
WHERE Funcionario.Nome LIKE 'M%';

SELECT Movel.Descricao, Movel.Valor, Setor.Nome AS Setor 
FROM Movel 
JOIN Setor ON Movel.IDSetor = Setor.ID
ORDER BY Movel.Valor DESC;

SELECT Setor.Nome, COUNT(*) AS TotalMoveis 
FROM Movel 
JOIN Setor ON Movel.IDSetor = Setor.ID
GROUP BY Setor.Nome
HAVING COUNT(*) > 2;

SELECT Setor.Nome AS Setor, SUM(Movel.Valor) AS ValorTotal 
FROM Movel 
JOIN Setor ON Movel.IDSetor = Setor.ID
GROUP BY Setor.Nome;












