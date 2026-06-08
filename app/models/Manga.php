<?php

class Manga
{
    public static function obtenerTodos($conn)
    {
        $sql = 'SELECT idManga, nombre, rutaPortada
                FROM dbo.Manga
                ORDER BY fechaRegistro DESC, idManga DESC';

        $stmt = sqlsrv_query($conn, $sql);

        if ($stmt === false) {
            throw new RuntimeException('No se pudieron consultar los mangas.');
        }

        return self::leerFilas($stmt);
    }

    public static function buscarPorId($conn, $idManga)
    {
        $sql = 'EXEC dbo.sp_manga @op = ?, @idManga = ?';
        $stmt = sqlsrv_query($conn, $sql, [1, $idManga]);

        if ($stmt === false) {
            throw new RuntimeException('No se pudo consultar el manga.');
        }

        return sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC) ?: null;
    }

    public static function buscarDetallePorId($conn, $idManga)
    {
        $sql = 'SELECT
                    m.idManga,
                    m.nombre,
                    m.sinopsis,
                    m.rutaPortada,
                    m.fechaPublicacion,
                    a.nombre AS autorNombre,
                    a.apellidoPaterno AS autorApellidoPaterno,
                    a.apellidoMaterno AS autorApellidoMaterno,
                    e.nombre AS estado,
                    d.nombre AS demografia
                FROM dbo.Manga m
                INNER JOIN dbo.Autor a ON a.idAutor = m.idAutor
                INNER JOIN dbo.Estado e ON e.idEstado = m.idEstado
                INNER JOIN dbo.Demografia d ON d.idDemografia = m.idDemografia
                WHERE m.idManga = ?';

        $stmt = sqlsrv_query($conn, $sql, [$idManga]);

        if ($stmt === false) {
            throw new RuntimeException('No se pudo consultar el detalle del manga.');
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

    public static function obtenerRutaPortadaWeb($rutaPortada)
    {
        $rutaPortada = trim((string) $rutaPortada);

        if ($rutaPortada === '') {
            return '';
        }

        $rutaNormalizada = str_replace('\\', '/', $rutaPortada);
        $marcadorPublico = 'TMO-rebirth/public/';
        $posicionPublico = stripos($rutaNormalizada, $marcadorPublico);

        if ($posicionPublico !== false) {
            return '/' . substr($rutaNormalizada, $posicionPublico);
        }

        if (strpos($rutaNormalizada, '/TMO-rebirth/') === 0) {
            return $rutaNormalizada;
        }

        if (strpos($rutaNormalizada, 'public/') === 0) {
            return '/TMO-rebirth/' . $rutaNormalizada;
        }

        if (strpos($rutaNormalizada, '/public/') === 0) {
            return '/TMO-rebirth' . $rutaNormalizada;
        }

        return $rutaNormalizada;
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
