use TMOrebirth
go
CREATE VIEW vwMangasMasLeidos
AS
SELECT 
    m.idManga,
    m.nombre,
    COUNT(l.idUsuario) AS TotalLecturas

FROM Manga m
INNER JOIN Lectura l ON l.idManga = m.idManga
GROUP BY m.idManga, m.nombre;
GO

--muestra los mangas mas leidos, tomando como leido que un user haya leido un cap una ves, asi que sirve mas como tendencias
SELECT *
FROM vwMangasMasLeidos
ORDER BY TotalLecturas DESC;