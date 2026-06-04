use TMOrebirth
go
CREATE VIEW vwMangasMasGustados
AS
SELECT 
    m.idManga,
    m.nombre,
    COUNT(f.idUsuario) AS TotalFavoritos

FROM Manga m
INNER JOIN Favorito f ON f.idManga = m.idManga
GROUP BY m.idManga, m.nombre;
GO

--muestra los mangas con mas favs para un top
SELECT *
FROM vwMangasMasGustados
ORDER BY TotalFavoritos DESC;