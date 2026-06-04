use TMOrebirth
go
CREATE VIEW vwMangaCategoria
AS
SELECT 
    m.idManga,
    m.nombre,
    c.nombre AS Categoria

FROM Manga m
INNER JOIN DetalleManCat dmc ON dmc.idManga = m.idManga
INNER JOIN Categoria c ON c.idCategoria = dmc.idCategoria;
GO

--busca mangas por categoria
SELECT *
FROM vwMangaCategoria
WHERE Categoria = 'Aventura'

select * from Categoria
select * from DetalleManCat

