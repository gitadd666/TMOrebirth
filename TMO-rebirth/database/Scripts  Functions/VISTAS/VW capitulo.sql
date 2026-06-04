use TMOrebirth
go
CREATE VIEW vwCapitulos
AS
SELECT 
    c.idCapitulo,
    c.numero,
    c.titulo,
    c.idManga,
    m.nombre AS Manga

FROM Capitulo c
INNER JOIN Manga m ON m.idManga = c.idManga;
GO

--busca todos los caps de un manga ty los muestra ordenados
SELECT *
FROM vwCapitulos
WHERE idManga = 1
ORDER BY numero;