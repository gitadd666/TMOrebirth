<?php

class Autor
{
    public static function buscarPorNombreCompleto($conn, $nombre, $apellidoPaterno, $apellidoMaterno)
    {
        $sql = "SELECT idAutor
                FROM dbo.Autor
                WHERE nombre = ?
                AND apellidoPaterno = ?
                AND ISNULL(apellidoMaterno, '') = ?";

        $stmt = sqlsrv_query($conn, $sql, [$nombre, $apellidoPaterno, $apellidoMaterno]);

        if ($stmt === false) {
            throw new RuntimeException('No se pudo buscar el autor.');
        }

        $autor = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
        return $autor ? (int) $autor['idAutor'] : null;
    }

    public static function buscarPorId($conn, $idAutor)
    {
        $sql = 'SELECT idAutor, nombre, apellidoPaterno, apellidoMaterno
                FROM dbo.Autor
                WHERE idAutor = ?';

        $stmt = sqlsrv_query($conn, $sql, [$idAutor]);

        if ($stmt === false) {
            throw new RuntimeException('No se pudo consultar el autor.');
        }

        return sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC) ?: null;
    }

    public static function guardar($conn, $nombre, $apellidoPaterno, $apellidoMaterno)
    {
        $sql = 'EXEC dbo.sp_autor
                @op = ?,
                @idAutor = ?,
                @nombre = ?,
                @apellidoMaterno = ?,
                @apellidoPaterno = ?';

        $params = [
            2,
            0,
            $nombre,
            $apellidoMaterno === '' ? null : $apellidoMaterno,
            $apellidoPaterno
        ];

        $stmt = sqlsrv_query($conn, $sql, $params);

        if ($stmt === false) {
            throw new RuntimeException('No se pudo guardar el autor.');
        }
    }

    public static function obtenerOCrear($conn, $nombre, $apellidoPaterno, $apellidoMaterno)
    {
        $idAutor = self::buscarPorNombreCompleto($conn, $nombre, $apellidoPaterno, $apellidoMaterno);

        if ($idAutor !== null) {
            return $idAutor;
        }

        self::guardar($conn, $nombre, $apellidoPaterno, $apellidoMaterno);

        $idAutor = self::buscarPorNombreCompleto($conn, $nombre, $apellidoPaterno, $apellidoMaterno);

        if ($idAutor === null) {
            throw new RuntimeException('El autor fue guardado, pero no se pudo recuperar su id.');
        }

        return $idAutor;
    }
}
