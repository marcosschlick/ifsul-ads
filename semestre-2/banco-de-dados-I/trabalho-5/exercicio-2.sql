-- 2. Exercicios de SQL em MySQL
-- Esquema:
-- empregado (nome_empregado, rua, cidade)
-- trabalha (nome_empregado, nome_companhia, salário)
-- companhia (nome_companhia, cidade)
-- gerente (nome_empregado, nome_gerente)

-- a) Encontre os nomes de todos os empregados que trabalham para a XYZ Ltda.
SELECT nome_empregado
FROM trabalha
WHERE nome_companhia = 'XYZ Ltda';

-- b) Encontre todos os nomes das cidades dos empregados que trabalham na XYZ Ltda.
SELECT DISTINCT cidade
FROM empregado
WHERE nome_empregado IN (
    SELECT nome_empregado
    FROM trabalha
    WHERE nome_companhia = 'XYZ Ltda'
);

-- c) Encontre os nomes, endereco e cidade da residencia de todos os empregados da XYZ Ltda.
-- que ganham mais de dez mil dolares.
SELECT nome_empregado, rua, cidade
FROM empregado
WHERE nome_empregado IN (
    SELECT nome_empregado
    FROM trabalha
    WHERE nome_companhia = 'XYZ Ltda' AND salário > 10000
);

-- d) Encontre os nomes de todos os empregados que moram na mesma cidade da companhia em que trabalham.
SELECT nome_empregado
FROM empregado
WHERE cidade IN (
    SELECT cidade
    FROM companhia
    WHERE nome_companhia IN (
        SELECT nome_companhia
        FROM trabalha
        WHERE trabalha.nome_empregado = empregado.nome_empregado
    )
);

-- e) Encontre os nomes de todos os empregados que moram na mesma cidade e na mesma rua de seu gerente.
SELECT nome_empregado
FROM empregado
WHERE cidade IN (
    SELECT cidade
    FROM empregado
    WHERE nome_empregado IN (
        SELECT nome_gerente
        FROM gerente
        WHERE gerente.nome_empregado = empregado.nome_empregado
    )
) AND rua IN (
    SELECT rua
    FROM empregado
    WHERE nome_empregado IN (
        SELECT nome_gerente
        FROM gerente
        WHERE gerente.nome_empregado = empregado.nome_empregado
    )
);

-- f) Encontre os nomes de todos os empregados que nao trabalham para a XYZ Ltda.
SELECT nome_empregado
FROM trabalha
WHERE nome_companhia != 'XYZ Ltda';

-- g) Encontre os nomes de todos os empregados que ganham mais que os empregados da Byte Corporation.
SELECT nome_empregado
FROM trabalha
WHERE salário > (
    SELECT MAX(salário)
    FROM trabalha
    WHERE nome_companhia = 'Byte Corporation'
);

-- h) Assuma que as companhias possam estar localizadas em diversas cidades.
-- Encontre todas as companhias localizadas em todas as cidades onde haja unidades da Small Bank Corporation.
SELECT nome_companhia
FROM companhia
WHERE NOT EXISTS (
    SELECT cidade
    FROM companhia
    WHERE nome_companhia = 'Small Bank Corporation'
    AND cidade NOT IN (
        SELECT cidade
        FROM companhia
        WHERE companhia.nome_companhia = nome_companhia
    )
);
