use TMOrebirth
go
CREATE PROCEDURE spFavorito
    @op TINYINT,
    @idUsuario INT = 0,
    @idManga INT = 0
AS
BEGIN

    -- =========================
    -- READ (ver favoritos)
    -- =========================
    IF @op = 1
    BEGIN
        SELECT *
        FROM Favorito
        WHERE idUsuario = @idUsuario
    END

    -- =========================
    -- CREATE (agregar favorito)
    -- =========================
    IF @op = 2
    BEGIN
        IF NOT EXISTS (
            SELECT * 
            FROM Favorito 
            WHERE idUsuario = @idUsuario 
            AND idManga = @idManga
        )
        BEGIN
            INSERT INTO Favorito (idUsuario, idManga)
            VALUES (@idUsuario, @idManga)
        END
    END

    -- =========================
    -- DELETE (quitar favorito)
    -- =========================
    IF @op = 3
    BEGIN
        DELETE FROM Favorito
        WHERE idUsuario = @idUsuario
        AND idManga = @idManga
    END

END
GO
EXEC spFavorito 2, 2, 10
select * from Favorito