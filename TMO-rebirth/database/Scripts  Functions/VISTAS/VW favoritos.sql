use TMOrebirth
go
CREATE VIEW vwFavoritos
AS
SELECT 
    f.idUsuario,
    m.idManga,
    m.nombre,
    m.rutaPortada

FROM Favorito f
INNER JOIN Manga m ON m.idManga = f.idManga;
GO

--muestra todos los mangas que x user marco con fav, para front end segun yo
SELECT *
FROM vwFavoritos
WHERE idUsuario = 1;