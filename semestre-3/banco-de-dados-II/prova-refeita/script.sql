SELECT *
FROM Procedimento
WHERE Preco > 100 AND Duracao > 60 AND ID_Requisito IS NULL;

SELECT *
FROM Pacote
WHERE Preco_Total < 300 OR Nome LIKE '%Relax%'
ORDER BY Preco_Total ASC;

SELECT SUM(Valor_Pago)
FROM Pagamento
WHERE Status_Pagamento = ‘Pago’;

SELECT ID_Procedimento
FROM Agenda
GROUP BY ID_Procedimento
HAVING COUNT(*) > 3;

SELECT *
FROM Cliente
WHERE ID_Cliente NOT IN (SELECT DISTINCT ID_Cliente FROM Contratacao_Pacote);

SELECT p.Nome
FROM Pacote_Procedimento as pp
INNER JOIN Pacote as p
ON pp.ID_Pacote = p.ID_Pacote
INNER JOIN Procedimento as pr
ON pp.ID_Procedimento = pr.ID_Procedimento
WHERE Preco_Total BETWEEN 200 AND 800 OR p.Nome IN ('Pacote verão', 'Pacote verão+', 'Pacote básico');

SELECT p.Nome, p.Preco, pr.Nome as Procedimento_Requisito
FROM Procedimento as p
INNER JOIN Procedimento AS pr
ON p.ID_Requisito = pr.ID_Procedimento;

SELECT c.Nome, SUM(p.Valor_Pago) AS valor_total
FROM Agenda AS a
INNER JOIN Cliente AS c
ON a.ID_Cliente = c.ID_Cliente
INNER JOIN Pagamento as p
ON a.ID_Agenda = p.ID_Agenda
GROUP BY a.ID_Cliente
HAVING SUM(p.Valor_Pago) > 500;

SELECT *
FROM Agenda
WHERE ID_Agenda in (SELECT ID_Agenda FROM Pagamento WHERE Status_Pagamento =! 'Pago');

SELECT COUNT(*), (SELECT DISTINCT Nome FROM Procedimento WHERE
ID_Procedimento = a.ID_Procedimento)
FROM Agenda a
GROUP BY ID_Procedimento;