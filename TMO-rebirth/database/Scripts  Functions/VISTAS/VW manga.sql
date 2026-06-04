use TMOrebirth
go
CREATE VIEW vwMangaDetalle
AS
SELECT 
    m.idManga,
    m.nombre,
    m.sinopsis,
    m.rutaPortada,
    m.fechaPublicacion,

    a.nombre AS Autor,
    e.nombre AS Estado,
    d.nombre AS Demografia

FROM Manga m
INNER JOIN Autor a ON a.idAutor = m.idAutor
INNER JOIN Estado e ON e.idEstado = m.idEstado
INNER JOIN Demografia d ON d.idDemografia = m.idDemografia;
GO

--Filtro por nombre
SELECT *
FROM vwMangaDetalle
WHERE nombre LIKE '%One piece%'

--Filtro por autor
SELECT *
FROM vwMangaDetalle
WHERE Autor = 'gege'

