<?php

class Capitulo
{
    public static function obtenerPorManga($conn, $idManga)
    {
        $sql = 'SELECT idCapitulo, numero, titulo, fechaPublicacion, idManga
                FROM dbo.Capitulo
                WHERE idManga = ?
                ORDER BY numero ASC';

        $stmt = sqlsrv_query($conn, $sql, [$idManga]);

        if ($stmt === false) {
            throw new RuntimeException('No se pudieron consultar los capitulos.');
        }

        $capitulos = [];

        while ($capitulo = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
            $capitulos[] = $capitulo;
        }

        return $capitulos;
    }
}
