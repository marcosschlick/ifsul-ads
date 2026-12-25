-- 1. Exercicios de SQL em MySQL (questoes praticas 19 a 26)

-- 19) Crie um banco de dados com o nome Teste.
CREATE DATABASE Teste;

-- 20) Crie uma tabela com o nome Funcionarios com os campos:
-- codFun, nomeFun, endFun, foneFun, dptoFun, funcaoFun, salarioFun (chave primaria codFun).
CREATE TABLE Funcionarios (
    codFun INT PRIMARY KEY,
    nomeFun VARCHAR(100),
    endFun VARCHAR(255),
    foneFun VARCHAR(20),
    dptoFun VARCHAR(50),
    funcaoFun VARCHAR(50),
    salarioFun DECIMAL(10,2)
);

-- 21) Faca uma listagem dos nomes e funcoes de todos os funcionarios.
SELECT nomeFun, funcaoFun FROM Funcionarios;

-- 22) Faca uma listagem dos codigos, nomes, funcoes e departamentos de todos os funcionarios.
SELECT codFun, nomeFun, funcaoFun, dptoFun FROM Funcionarios;

-- 23) Faca uma listagem de todos os campos da tabela funcionario.
SELECT * FROM Funcionarios;

-- 24) Liste os nomes dos funcionarios que ocupam o cargo de vendedor.
SELECT nomeFun FROM Funcionarios WHERE funcaoFun = 'Vendedor';

-- 25) Liste os salarios dos funcionarios do departamento 3.
SELECT salarioFun FROM Funcionarios WHERE dptoFun = '3';

-- 26) Liste todos os nomes dos funcionarios em ordem crescente.
SELECT nomeFun FROM Funcionarios ORDER BY nomeFun ASC;
