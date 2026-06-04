<?php

class Manga
{
    public static function buscarPorId($conn, $idManga)
    {
        $sql = 'EXEC dbo.sp_manga @op = ?, @idManga = ?';
        $stmt = sqlsrv_query($conn, $sql, [1, $idManga]);

        if ($stmt === false) {
            throw new RuntimeException('No se pudo consultar el manga.');
        }

        return sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC) ?: null;
    }

    public static function buscarPorNombre($conn, $nombre)
    {
        $sql = 'SELECT TOP 1 *
                FROM dbo.Manga
                WHERE nombre = ?';

        $stmt = sqlsrv_query($conn, $sql, [$nombre]);

        if ($stmt === false) {
            throw new RuntimeException('No se pudo consultar el manga por nombre.');
        }

        return sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC) ?: null;
    }

    public static function guardar($conn, $datos)
    {
        $sql = 'EXEC dbo.sp_manga
                @op = ?,
                @idManga = ?,
                @nombre = ?,
                @sinopsis = ?,
                @rutaPortada = ?,
                @fechaPublicacion = ?,
                @idEstado = ?,
                @idAutor = ?,
                @idDemografia = ?';

        $params = [
            2,
            $datos['idManga'],
            $datos['nombre'],
            $datos['sinopsis'],
            '',
            $datos['fechaPublicacion'],
            $datos['idEstado'],
            $datos['idAutor'],
            $datos['idDemografia']
        ];

        $stmt = sqlsrv_query($conn, $sql, $params);

        if ($stmt === false) {
            throw new RuntimeException('No se pudo guardar el manga.');
        }
    }

    public static function eliminar($conn, $idManga)
    {
        $sql = 'EXEC dbo.sp_manga @op = ?, @idManga = ?';
        $stmt = sqlsrv_query($conn, $sql, [3, $idManga]);

        if ($stmt === false) {
            throw new RuntimeException('No se pudo eliminar el manga.');
        }
    }

    public static function obtenerEstados($conn)
    {
        $stmt = sqlsrv_query($conn, 'SELECT idEstado, nombre FROM dbo.Estado ORDER BY nombre');

        if ($stmt === false) {
            throw new RuntimeException('No se pudieron cargar los estados.');
        }

        return self::leerFilas($stmt);
    }

    public static function obtenerDemografias($conn)
    {
        $stmt = sqlsrv_query($conn, 'SELECT idDemografia, nombre FROM dbo.Demografia ORDER BY nombre');

        if ($stmt === false) {
            throw new RuntimeException('No se pudieron cargar las demografias.');
        }

        return self::leerFilas($stmt);
    }

    public static function obtenerRutaPortada($nombre)
    {
        return 'C:\\xampp\\htdocs\\TMO-rebirth\\public\\images\\mangas\\' . str_replace(' ', '_', $nombre) . '.jpg';
    }

    private static function leerFilas($stmt)
    {
        $filas = [];

        while ($fila = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
            $filas[] = $fila;
        }

        return $filas;
    }
}
