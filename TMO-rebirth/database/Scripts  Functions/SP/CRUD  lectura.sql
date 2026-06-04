use TMOrebirth
go
ALTER PROCEDURE spLectura
    @op TINYINT,
    @idUsuario INT = 0,
    @idManga INT = 0,
    @idCapitulo INT = 0
AS
BEGIN

    -- =========================
    -- READ (ver progreso)
    -- =========================
    IF @op = 1
    BEGIN
        SELECT *
        FROM Lectura
        WHERE idUsuario = @idUsuario 
    END

    -- =========================
    -- CREATE / UPDATE (upsert)
    -- =========================
    IF @op = 2
    BEGIN
        IF NOT EXISTS (
            SELECT * 
            FROM Lectura
            WHERE idUsuario = @idUsuario
            AND idManga = @idManga
        )
        BEGIN
            INSERT INTO Lectura (idUsuario, idManga, idCapitulo, fechaActualizacion)
            VALUES (@idUsuario, @idManga, @idCapitulo, GETDATE())
        END
        ELSE
        BEGIN
            UPDATE Lectura
            SET idCapitulo = @idCapitulo,
                fechaActualizacion = GETDATE()
            WHERE idUsuario = @idUsuario
            AND idManga = @idManga
        END
    END

    -- =========================
    -- DELETE (opcional)
    -- =========================
    IF @op = 3
    BEGIN
        DELETE FROM Lectura
        WHERE idUsuario = @idUsuario
        AND idManga = @idManga
    END

END
GO
EXEC spLectura 1,1
select * from Lectura