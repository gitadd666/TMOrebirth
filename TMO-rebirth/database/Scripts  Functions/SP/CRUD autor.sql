USE TMOrebirth
GO

CREATE PROCEDURE sp_autor
@op TINYINT,
@idAutor INT = 0,
@nombre VARCHAR(100) = NULL,
@apellidoMaterno VARCHAR(100) = NULL,
@apellidoPaterno VARCHAR(100) = NULL
AS
BEGIN

    IF @op = 1
    BEGIN
        SELECT *
        FROM dbo.Autor
        WHERE idAutor = @idAutor
    END

    IF @op = 2
    BEGIN

        IF NOT EXISTS (
            SELECT *
            FROM dbo.Autor
            WHERE idAutor = @idAutor
        )
        BEGIN

            DECLARE @maxid INT =
            (
                SELECT ISNULL(MAX(idAutor),0) + 1
                FROM dbo.Autor
            )

            INSERT INTO dbo.Autor
            VALUES
            (
                @maxid,
                @nombre,
                @apellidoMaterno,
                @apellidoPaterno
            )

        END
        ELSE
        BEGIN

            UPDATE dbo.Autor
            SET nombre = @nombre,
                apellidoMaterno = @apellidoMaterno,
                apellidoPaterno = @apellidoPaterno
            WHERE idAutor = @idAutor

        END
    END

    IF @op = 3
    BEGIN
        DELETE dbo.Autor
        WHERE idAutor = @idAutor
    END

END
GO